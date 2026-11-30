#!/bin/bash
set -euo pipefail

# ==========================================================================
# Подготовка постоянных хранилищ приложения
# ==========================================================================
#
# Сессии должны переживать пересоздание контейнера, а документы — попадать
# во внешний архив. До запуска Apache проверяем оба хранилища от имени PHP.
# Отсутствующий том не заменяется каталогом внутри файловой системы образа.

runtime_dir=/var/www/html/data/runtime
session_dir="${APPLICATION__SESSION__STORAGE_PATH:-$runtime_dir/sessions}"
session_user="${APACHE_RUN_USER:-www-data}"
session_group="${APACHE_RUN_GROUP:-www-data}"
archive_dir="${APPLICATION__STORAGE__ARTIFACTS__PATH:-/var/www/html/data/artifacts}"
archive_dir="${archive_dir%/}"


# --------------------------------------------------------------------------
# Диагностика и проверка доступа
# --------------------------------------------------------------------------

# Отказ до запуска Apache предотвращает каскад ошибок в браузере.
session_error() {
    printf 'Ошибка хранилища сессий (%s): %s Запуск отменён.\n' \
        "$session_dir" "$*" >&2
    exit 1
}


# Ошибка архива требует исправления источника тома на хосте.
archive_error() {
    printf 'Ошибка архива документов (%s): %s Запуск отменён.\n' \
        "$archive_dir" "$*" >&2
    printf '%s\n' \
        'Проверьте внешний путь COMMON__STORAGE__ARTIFACTS__HOST_PATH' \
        'и точку монтирования APPLICATION__STORAGE__ARTIFACTS__PATH.' >&2
    exit 1
}


# Проверка выполняется с теми же правами, с которыми PHP сохраняет данные.
probe_directory() {
    STORM_PROBE_DIR="$1" timeout 15 su -s /bin/bash -c '
        set -euo pipefail
        probe=$(mktemp -d "$STORM_PROBE_DIR/.storm-check-XXXXXX")
        trap '\''rm -f "$probe/file"; rmdir "$probe"'\'' EXIT
        printf storage-check > "$probe/file"
        [ "$(cat "$probe/file")" = storage-check ]
        rm "$probe/file"
        rmdir "$probe"
        trap - EXIT
    ' "$session_user"
}


# --------------------------------------------------------------------------
# Рабочий том и пользовательские сессии
# --------------------------------------------------------------------------

case "$session_dir" in
    /*) [ "$session_dir" != / ] || session_error 'Нельзя использовать корень.' ;;
    *) session_error 'Нужен абсолютный путь.' ;;
esac

timeout 15 mountpoint -q -- "$runtime_dir" \
    || session_error 'Рабочий том application-runtime не смонтирован.'

[ ! -L "$session_dir" ] || session_error 'Каталог является ссылкой.'

# Резервная копия служит только источником однократного переноса в том.
if [ "$session_dir" = "$runtime_dir/sessions" ] \
    && [ ! -e "$session_dir" ] && [ -d /initial-runtime/sessions ]; then
    cp -a /initial-runtime/sessions "$session_dir" \
        || session_error 'Не удалось перенести существующие сессии.'
fi

mkdir -p "$session_dir" || session_error 'Не удалось создать каталог.'

if [ "$(id -u)" = 0 ]; then
    chown "$session_user:$session_group" "$runtime_dir" "$session_dir" \
        && chmod 0750 "$runtime_dir" && chmod 0700 "$session_dir" \
        || session_error 'Не удалось назначить права каталогов.'

    # Владельцы исправляются только у файлов PHP-сессий, включая старые
    # root.
    session_files_args=(
        "$session_dir" -maxdepth 1 -type f -name 'sess_*'
        -exec chown "$session_user:$session_group" '{}' +
        -exec chmod 0600 '{}' +
    )

    find "${session_files_args[@]}" \
        || session_error 'Не удалось исправить права файлов сессий.'
fi

probe_directory "$session_dir" \
    || session_error 'PHP не может читать и записывать сессии.'

printf 'Хранилище сессий доступно для %s: %s\n' \
    "$session_user" "$session_dir"


# --------------------------------------------------------------------------
# Внешний архив документов
# --------------------------------------------------------------------------

case "$archive_dir" in
    /*) [ "$archive_dir" != / ] || archive_error 'Нельзя использовать корень.' ;;
    *) archive_error 'Нужен абсолютный путь к смонтированному каталогу.' ;;
esac

timeout 15 mountpoint -q -- "$archive_dir" \
    || archive_error 'Каталог не смонтирован или недоступен.'

if ! probe_directory "$archive_dir" 2>/dev/null; then
    # Владельцы заполненного архива и существующих документов сохраняются.
    if [ "$(id -u)" = 0 ]; then
        entries=$(timeout 15 find "$archive_dir" -mindepth 1 -maxdepth 1 \
            ! -name .gitkeep -print -quit) \
            || archive_error 'Не удалось прочитать содержимое каталога.'

        if [ -z "$entries" ]; then
            timeout 15 chown "$session_user:$session_group" "$archive_dir" \
                && timeout 15 chmod u+rwx "$archive_dir" \
                || archive_error 'Не удалось предоставить PHP доступ к архиву.'
        fi
    fi

    probe_directory "$archive_dir" \
        || archive_error 'PHP не может создавать, читать и удалять файлы.'
fi

printf 'Архив документов доступен для %s: %s\n' "$session_user" "$archive_dir"
exec docker-php-entrypoint "$@"
