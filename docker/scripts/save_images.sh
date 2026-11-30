#!/bin/bash
set -euo pipefail

# ==========================================================================
# Сохранение Docker-образов для офлайн-переноса
# ==========================================================================
#
# Скрипт формирует переносимый комплект образов в каталоге data/artifacts:
# проверяет наличие каждой позиции списка в локальном хранилище Docker,
# при необходимости загружает её из реестра, сохраняет в отдельный архив,
# копирует список образов и фиксирует контрольные суммы. Комплект содержит
# только данные (архивы, список, суммы); скрипты загрузки живут отдельно
# в дереве проекта и не включаются в состав артефактов.
#
# Использование:
#   ./save_images.sh [список_образов] [каталог_комплекта]
#
# Переменные окружения:
#   PULL_MISSING=true|false       загрузка отсутствующих образов (по
# умолчанию true)
#   FORCE_PULL=true|false         принудительное обновление из реестра (по
# умолчанию false)
#   COMPRESS=gzip|none            сжатие архивов (по умолчанию gzip)
#   PULL_RETRIES=<N>              число попыток скачать образ из реестра (по
# умолчанию 3)
#   PULL_RETRY_DELAY=<сек>        базовая пауза между попытками (по
# умолчанию 3)
#   AUTO_COMPOSE_BUILD=true|false собрать кастомные образы через compose
# перед сохранением
#                                 (по умолчанию true; требует compose-файла
# в корне проекта)
#   AUTO_CLEAN=true|false          автоматически очистить непустой каталог
# комплекта;
#                                 по умолчанию false — запросить
# подтверждение
#
# Код возврата: 0 — все позиции обработаны, 1 — встречены ошибки.



# --------------------------------------------------------------------------
# Служба протоколирования
# --------------------------------------------------------------------------
#
# Формат журнала совпадает с точкой входа контейнеров: единая временная
# метка упрощает сопоставление событий разных компонентов.

# Общий формат временных меток связывает события разных скриптов.
record_log_entry() {
    printf '[%s] %s\n' "$(date '+%Y-%m-%d %H:%M:%S')" "$1"
}


# --------------------------------------------------------------------------
# Разбор параметров и привязка путей
# --------------------------------------------------------------------------
#
# Скрипт находится в docker/scripts/. От него отсчитываются два разных
# корня: корень докер-поддерева (для данных и скриптов) и корень проекта
# (для compose-файла, который живёт на уровень выше). Смешивать их в одну
# переменную нельзя: данные лежат в docker/data, а compose — в корне.
# Позиционные аргументы трактуются относительно текущего каталога —
# как принято в консольных командах.

SCRIPT_DIR="$(cd "$(dirname "$0")" && pwd -P)"
DOCKER_ROOT="$(cd "$SCRIPT_DIR/.." && pwd -P)"
PROJECT_ROOT="$(cd "$SCRIPT_DIR/../.." && pwd -P)"

LIST_FILE="${1:-$DOCKER_ROOT/data/artifacts/images.txt}"
BUNDLE_DIR="${2:-$DOCKER_ROOT/data/artifacts}"

PULL_MISSING="${PULL_MISSING:-true}"
FORCE_PULL="${FORCE_PULL:-false}"
COMPRESS="${COMPRESS:-gzip}"
PULL_RETRIES="${PULL_RETRIES:-3}"
PULL_RETRY_DELAY="${PULL_RETRY_DELAY:-3}"
AUTO_COMPOSE_BUILD="${AUTO_COMPOSE_BUILD:-true}"
AUTO_CLEAN="${AUTO_CLEAN:-false}"


# --------------------------------------------------------------------------
# Проверка окружения и конфигурации
# --------------------------------------------------------------------------
#
# Наличие исполняемого файла docker не гарантирует доступность демона,
# поэтому дополнительно выполняется запрос docker info. Некорректные
# значения переключателей отвергаются сразу: молчаливое превращение
# опечатки в false скрывало бы ошибку конфигурации.

# Опечатка в переключателе не должна молча отключать проверку.
require_boolean() {
    case "$2" in
        true|false) ;;
        *)
            record_log_entry "ОШИБКА: переменная $1 допускает только true или false, получено: $2"
            exit 1
            ;;
    esac
}


# Число попыток и задержка должны быть положительными.
require_positive_integer() {
    case "$2" in
        ''|*[!0-9]*|0*)
            record_log_entry "ОШИБКА: переменная $1 должна быть положительным целым, получено: $2"
            exit 1
            ;;
    esac
}

require_boolean PULL_MISSING "$PULL_MISSING"
require_boolean FORCE_PULL "$FORCE_PULL"
require_boolean AUTO_COMPOSE_BUILD "$AUTO_COMPOSE_BUILD"
require_boolean AUTO_CLEAN "$AUTO_CLEAN"
require_positive_integer PULL_RETRIES "$PULL_RETRIES"
require_positive_integer PULL_RETRY_DELAY "$PULL_RETRY_DELAY"

case "$COMPRESS" in
    gzip|none) ;;
    *)
        record_log_entry "ОШИБКА: переменная COMPRESS допускает только gzip или none, получено: $COMPRESS"
        exit 1
        ;;
esac

if [ ! -f "$LIST_FILE" ]; then
    record_log_entry "ОШИБКА: файл списка не найден: $LIST_FILE"
    exit 1
fi

if ! command -v docker >/dev/null 2>&1; then
    record_log_entry "ОШИБКА: исполняемый файл docker не найден в PATH"
    exit 1
fi

if ! docker info >/dev/null 2>&1; then
    record_log_entry "ОШИБКА: демон Docker недоступен: служба не запущена или не хватает прав"
    exit 1
fi

mkdir -p "$BUNDLE_DIR"
BUNDLE_DIR="$(cd "$BUNDLE_DIR" && pwd -P)"

# Не позволяем ошибочной настройке очистить корни проекта или каталог
# скриптов.
case "$BUNDLE_DIR" in
    /|"$PROJECT_ROOT"|"$DOCKER_ROOT"|"$SCRIPT_DIR")
        record_log_entry "ОШИБКА: небезопасный каталог комплекта для очистки: $BUNDLE_DIR"
        exit 1
        ;;
esac
case "$PROJECT_ROOT/" in
    "$BUNDLE_DIR/"*)
        record_log_entry "ОШИБКА: каталог комплекта не может быть родительским каталогом проекта: $BUNDLE_DIR"
        exit 1
        ;;
esac

# Временные файлы удаляются и при штатном завершении, и при ошибке.
name_registry=""
# Реестры и копия списка удаляются при любом исходе запуска.
cleanup_temporary_files() {
    if [ -n "${staged_list_file:-}" ]; then
        rm -f "$staged_list_file"
    fi
    if [ -n "${name_registry:-}" ]; then
        rm -f "$name_registry"
    fi
}
trap cleanup_temporary_files EXIT
trap 'exit 130' INT
trap 'exit 143' TERM

# Список может находиться внутри каталога комплекта (в том числе по
# умолчанию).
# Сначала сохраняем его во временный файл, чтобы очистка назначения не
# удалила источник.
staged_list_file="$(mktemp)"
cp "$LIST_FILE" "$staged_list_file"
LIST_FILE="$staged_list_file"

# Проверка учитывает обычные, скрытые файлы и символические ссылки.
directory_has_contents() {
    for entry in "$1"/* "$1"/.[!.]* "$1"/..?*; do
        if [ -e "$entry" ] || [ -L "$entry" ]; then
            return 0
        fi
    done
    return 1
}


# Удаляется содержимое каталога, сам каталог назначения сохраняется.
clear_directory_contents() {
    for entry in "$1"/* "$1"/.[!.]* "$1"/..?*; do
        if [ -e "$entry" ] || [ -L "$entry" ]; then
            if ! rm -rf "$entry"; then
                record_log_entry "ОШИБКА: не удалось удалить: $entry"
                return 1
            fi
        fi
    done
}

if directory_has_contents "$BUNDLE_DIR"; then
    if [ "$AUTO_CLEAN" = "true" ]; then
        record_log_entry "AUTO_CLEAN=true: очистка содержимого каталога комплекта: $BUNDLE_DIR"

    else
        record_log_entry "Каталог комплекта не пуст: $BUNDLE_DIR"
        if [ ! -t 0 ]; then
            record_log_entry "ОШИБКА: нет интерактивного терминала для подтверждения очистки"
            record_log_entry "         Для автоматического удаления содержимого задайте AUTO_CLEAN=true"
            exit 1
        fi
        printf 'Удалить всё содержимое каталога "%s"? [y/N] ' "$BUNDLE_DIR" >&2
        IFS= read -r cleanup_answer || cleanup_answer=""
        case "$cleanup_answer" in
            y|Y|yes|YES|д|Д|да|ДА)
                record_log_entry "Очистка каталога комплекта подтверждена"
                ;;
            *)
                record_log_entry "Очистка отменена; каталог назначения не изменён"
                exit 1
                ;;
        esac
    fi

    if ! clear_directory_contents "$BUNDLE_DIR"; then
        exit 1
    fi
    record_log_entry "Каталог комплекта очищен"
fi

# Подпапка для архивов и контрольных сумм создаётся после очистки
# назначения.
ARCHIVES_DIR="$BUNDLE_DIR/archives"
mkdir -p "$ARCHIVES_DIR"

# Возвращаем список в комплект до сборки и скачивания: он сохранится даже,
# если последующая операция завершится ошибкой.
cp "$LIST_FILE" "$BUNDLE_DIR/images.txt"


# --------------------------------------------------------------------------
# Поиск команды compose
# --------------------------------------------------------------------------
#
# В современных системах compose доступен как субкоманда docker (v2),
# в старых — как отдельный бинарник docker-compose (v1). Проверка идёт
# по обоим именам; первая найденная команда сохраняется и используется
# далее. Функция возвращает успех, только если хотя бы один вариант
# найден и отвечает на запрос версии.

compose_command=""
compose_available=false

if docker compose version >/dev/null 2>&1; then
    compose_command="docker compose"
    compose_available=true

elif command -v docker-compose >/dev/null 2>&1; then
    if docker-compose version >/dev/null 2>&1; then
        compose_command="docker-compose"
        compose_available=true
    fi
fi


# --------------------------------------------------------------------------
# Сборка кастомных образов через compose
# --------------------------------------------------------------------------
#
# Образы проекта (кастомные сборки) должны существовать локально до
# сохранения: их нет в публичных реестрах, поэтому pull для них невозможен.
# Сборка через compose — единственный правильный путь: compose знает
# структуру проекта, контексты, зависимости и не требует хардкода
# Dockerfile'ов в скрипте сохранения.
#
# При AUTO_COMPOSE_BUILD=true скрипт пытается собрать все образы через
# compose до основного цикла. Если compose-файл не найден — это не ошибка
# само по себе: возможно, пользователь собрал образы вручную (через
# docker build) или в проекте нет compose. В этом случае скрипт переходит
# к основному циклу и честно жалуется на те образы, которых всё равно
# не хватает. Прерывание происходит только при падении самой сборки —
# тогда сохранение без собранных образов не имеет смысла.

if [ "$AUTO_COMPOSE_BUILD" = "true" ]; then
    compose_file_found=false
    for candidate in "$PROJECT_ROOT"/docker-compose.yml \
                     "$PROJECT_ROOT"/docker-compose.yaml \
                     "$PROJECT_ROOT"/compose.yml \
                     "$PROJECT_ROOT"/compose.yaml; do
        if [ -f "$candidate" ]; then
            compose_file_found=true
            break
        fi
    done

    if [ "$compose_available" = "false" ]; then
        record_log_entry "ПРЕДУПРЕЖДЕНИЕ: AUTO_COMPOSE_BUILD=true, но команда compose не найдена; сборка пропущена"

    elif [ "$compose_file_found" = "false" ]; then
        record_log_entry "ПРЕДУПРЕЖДЕНИЕ: AUTO_COMPOSE_BUILD=true, но compose-файл не найден в корне проекта; сборка пропущена"

    else
        record_log_entry "Сборка кастомных образов через $compose_command..."
        (
            cd "$PROJECT_ROOT"
            if ! $compose_command build; then
                record_log_entry "ОШИБКА: сборка через compose не удалась"
                exit 1
            fi
        )
        if [ "$?" -ne 0 ]; then
            exit 1
        fi
        record_log_entry "Сборка завершена"
    fi

elif [ "$compose_available" = "false" ]; then
    record_log_entry "ПРЕДУПРЕЖДЕНИЕ: AUTO_COMPOSE_BUILD=false, команда compose не найдена; ожидаются готовые образы"
fi


# --------------------------------------------------------------------------
# Журнал соответствий «образ — имя архива»
# --------------------------------------------------------------------------
#
# Преобразование ссылки в имя файла необратимо: все символы, кроме
# латинских букв, цифр, точки и подчёркивания, заменяются подчёркиванием.
# В том числе заменяются /, : и -. Разные ссылки способны дать одинаковое
# имя (foo/bar:1.0 и foo_bar:1.0). Журнал фиксирует выданные имена:
# повторы списка пропускаются, коллизии разводятся числовым суффиксом.
#
# Подлинность имён и тегов обеспечивают метаданные архива (manifest.json):
# при загрузке Docker восстанавливает их самостоятельно, имя файла служит
# лишь ярлыком. Журнал временный и удаляется при любом завершении.

name_registry="$(mktemp)"


# --------------------------------------------------------------------------
# Вспомогательные операции
# --------------------------------------------------------------------------

# Удаление краевых пробелов; заодно отсекается CR из файлов с CRLF.
trim_whitespace() {
    printf '%s' "$1" | sed 's/^[[:space:]]*//; s/[[:space:]]*$//'
}


# Проверка факта обработки образа в текущем запуске.
is_registered_image() {
    awk -F '\t' -v image="$1" '$1 == image { found = 1 } END { exit !found }' "$name_registry"
}


# Подбор свободного имени архива с регистрацией результата.
resolve_archive_name() {
    base_name="$(printf '%s' "$1" | LC_ALL=C sed 's/[^A-Za-z0-9._]/_/g')"
    candidate="$base_name"
    sequence=1
    while awk -F '\t' -v name="$candidate" '$2 == name { found = 1 } END { exit !found }' "$name_registry"; do
        sequence=$((sequence + 1))
        candidate="${base_name}_${sequence}"
    done
    printf '%s\t%s\n' "$1" "$candidate" >> "$name_registry"
    printf '%s' "$candidate"
}


# --------------------------------------------------------------------------
# Обработка списка образов
# --------------------------------------------------------------------------
#
# Каждая позиция проходит одинаковый путь: очистка строки, проверка
# наличия, загрузка из реестра, сохранение, сжатие. Ошибка отдельной
# позиции не прерывает остальные; неполнота отражается кодом возврата.
# Текст после символа # считается комментарием, пустые строки игнорируются.
#
# Скачивание из реестра выполняется с повторами: при нестабильной связи
# первый сбой не означает провал позиции. Пауза между попытками растёт
# линейно (PULL_RETRY_DELAY * номер попытки), чтобы дать время на
# восстановление канала.

pulled_count=0
saved_count=0
skipped_count=0
failed_count=0

record_log_entry "Формирование комплекта в каталоге: $BUNDLE_DIR"

while IFS= read -r raw_line || [ -n "$raw_line" ]; do
    image="$(trim_whitespace "${raw_line%%#*}")"

    if [ -z "$image" ]; then
        continue
    fi

    case "$image" in
        *[[:space:]]*)
            record_log_entry "ОШИБКА: ссылка содержит пробелы: $image"
            failed_count=$((failed_count + 1))
            continue
            ;;
    esac

    if is_registered_image "$image"; then
        record_log_entry "Повторная позиция списка, пропуск: $image"
        skipped_count=$((skipped_count + 1))
        continue
    fi

    pull_required=false
    if [ "$FORCE_PULL" = "true" ]; then
        pull_required=true

    elif ! docker image inspect "$image" >/dev/null 2>&1; then
        if [ "$PULL_MISSING" = "true" ]; then
            pull_required=true

        else
            record_log_entry "Пропуск: образ отсутствует локально, PULL_MISSING=false: $image"
            skipped_count=$((skipped_count + 1))
            continue
        fi
    fi

    if [ "$pull_required" = "true" ]; then
        pull_succeeded=false
        attempt=1

        while [ "$attempt" -le "$PULL_RETRIES" ]; do
            if [ "$attempt" -gt 1 ]; then
                delay=$((PULL_RETRY_DELAY * (attempt - 1)))
                record_log_entry "Ожидание ${delay} с перед попыткой $attempt/$PULL_RETRIES..."
                sleep "$delay"
            fi
            record_log_entry "Попытка $attempt/$PULL_RETRIES: загрузка из реестра: $image"
            if docker pull "$image"; then
                pull_succeeded=true
                break
            fi
            attempt=$((attempt + 1))
        done

        if [ "$pull_succeeded" = "false" ]; then
            record_log_entry "ОШИБКА: загрузка из реестра не удалась после $PULL_RETRIES попыток: $image"
            record_log_entry "         Если это кастомная сборка проекта — убедитесь, что AUTO_COMPOSE_BUILD=true"
            record_log_entry "         или соберите образ вручную перед повторным запуском скрипта."
            failed_count=$((failed_count + 1))
            continue
        fi
        pulled_count=$((pulled_count + 1))
    fi

    archive_path="$ARCHIVES_DIR/$(resolve_archive_name "$image").tar"

    record_log_entry "Сохранение: $image -> $archive_path"
    if ! docker save -o "$archive_path" "$image"; then
        record_log_entry "ОШИБКА: сохранение не удалось: $image"
        rm -f "$archive_path"
        failed_count=$((failed_count + 1))
        continue
    fi

    if [ "$COMPRESS" = "gzip" ]; then
        if ! gzip -f "$archive_path"; then
            record_log_entry "ОШИБКА: сжатие не удалось: $archive_path"
            rm -f "$archive_path" "${archive_path}.gz"
            failed_count=$((failed_count + 1))
            continue
        fi
    fi

    saved_count=$((saved_count + 1))
done < "$LIST_FILE"


# --------------------------------------------------------------------------
# Фиксация контрольных сумм
# --------------------------------------------------------------------------
#
# Суммы описывают архивы образов; images.txt в них не входит. Файл
# перегенерируется при каждом запуске, поэтому каталог трактуется как
# единый артефакт; для гарантированно чистого состава подходит пустой
# каталог. Массив имён ограничивает проверку готовыми архивами. Без
# аргументов
# sha256sum читает stdin,
# поэтому вызов допускается только при непустом перечне.

if command -v sha256sum >/dev/null 2>&1; then
    record_log_entry "Вычисление контрольных сумм SHA256"
    (
        cd "$ARCHIVES_DIR"
        archive_names=()
        for entry in *.tar *.tar.gz; do
            if [ -f "$entry" ]; then
                archive_names+=("$entry")
            fi
        done
        if [ "${#archive_names[@]}" -gt 0 ]; then
            sha256sum "${archive_names[@]}" > checksums.sha256
        fi
    )

else
    record_log_entry "ПРЕДУПРЕЖДЕНИЕ: sha256sum недоступен, контрольные суммы не созданы"
fi


# --------------------------------------------------------------------------
# Итоговый отчёт
# --------------------------------------------------------------------------
#
# Пустой результат при отсутствии ошибок также считается провалом:
# комплект без единого архива не подлежит переносу.

record_log_entry "Загружено из реестров: $pulled_count"
record_log_entry "Сохранено архивов:     $saved_count"
record_log_entry "Пропущено позиций:     $skipped_count"
record_log_entry "Ошибок:                $failed_count"
record_log_entry "Архивы сохранены:      $ARCHIVES_DIR"

if [ "$failed_count" -gt 0 ]; then
    record_log_entry "Комплект сформирован не полностью, код возврата 1"
    exit 1
fi

if [ "$saved_count" -eq 0 ]; then
    record_log_entry "ОШИБКА: ни один образ не сохранён, комплект пуст"
    exit 1
fi

record_log_entry "Комплект готов к переносу"
exit 0
