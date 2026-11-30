#!/bin/bash
set -euo pipefail

# ==========================================================================
# Проверка хранилищ перед запуском приложения
# ==========================================================================
#
# Изолированные bind-mount имитируют пустой архив, заполненное хранилище
# и старые сессии. Рабочие тома проекта не используются. Проверка
# запускается
# на Docker-хосте после сборки образа приложения.

image="${STORM_APPLICATION_IMAGE:-storm-legacy/application/php:5.6-apache}"
test_root="$(mktemp -d /tmp/storm-entrypoint-XXXXXX)"


# Закрытые каталоги UID PHP удаляются через отдельный тестовый контейнер.
cleanup() {
    docker run --rm --network none --entrypoint sh \
        --mount "type=bind,src=$test_root,dst=/test" "$image" \
        -c 'rm -rf /test/*' >/dev/null
    rmdir "$test_root"
}

trap cleanup EXIT
mkdir "$test_root/empty" "$test_root/populated" "$test_root/denied"
mkdir "$test_root/runtime-main"
chmod 755 "$test_root/empty" "$test_root/denied"
chmod 777 "$test_root/populated"
printf original > "$test_root/populated/marker"
printf original > "$test_root/denied/marker"
runtime_mount="type=bind,src=$test_root/runtime-main"
runtime_mount+=",dst=/var/www/html/data/runtime"


# Все успешные сценарии получают явный постоянный рабочий том.
run_archive() {
    docker run --rm --network none --mount "$runtime_mount" \
        --mount "type=bind,src=$test_root/$1,dst=/var/www/html/data/artifacts${2:-}" \
        "$image" true
}


# Отказ должен быть связан с архивом, а не с ошибкой тестового окружения.
expect_archive_failure() {
    if "$@" > "$test_root/error.log" 2>&1; then
        printf '%s\n' 'Ожидался отказ запуска из-за архива' >&2
        exit 1
    fi

    grep -q 'Ошибка архива документов' "$test_root/error.log"
}


# --------------------------------------------------------------------------
# Архив и сохранность документов
# --------------------------------------------------------------------------

run_archive empty
php_uid="$(docker run --rm --entrypoint id "$image" -u www-data)"
[ "$(stat -c %u "$test_root/empty")" = "$php_uid" ]
run_archive populated
[ "$(stat -c %u "$test_root/populated/marker")" = "$(id -u)" ]
[ "$(cat "$test_root/populated/marker")" = original ]
expect_archive_failure run_archive denied
[ "$(stat -c %u "$test_root/denied")" = "$(id -u)" ]
expect_archive_failure run_archive populated ,readonly
expect_archive_failure docker run --rm --network none \
    --mount "$runtime_mount" "$image" true
expect_archive_failure docker run --rm --network none \
    --mount "$runtime_mount" \
    --mount "type=bind,src=$test_root/populated,dst=/var/www/html/data/artifacts" \
    -e APPLICATION__STORAGE__ARTIFACTS__PATH=/tmp "$image" true

# Документ должен пережить удаление контейнера, который его создал.
docker run --rm --network none --mount "$runtime_mount" \
    --mount "type=bind,src=$test_root/empty,dst=/var/www/html/data/artifacts" \
    "$image" su -s /bin/bash -c '
        set -euo pipefail
        mkdir -p /var/www/html/data/artifacts/digest/2026
        printf persistent > /var/www/html/data/artifacts/digest/2026/test.rtf
    ' www-data

run_archive empty
[ "$(cat "$test_root/empty/digest/2026/test.rtf")" = persistent ]
printf '%s\n' 'Архив: пустой, заполненный, постоянный и недоступный проверены'

# Без рабочего тома сессии не должны попадать внутрь слоя контейнера.
if docker run --rm --network none \
    --mount "type=bind,src=$test_root/empty,dst=/var/www/html/data/artifacts" \
    "$image" true > "$test_root/error.log" 2>&1; then
    printf '%s\n' 'Отсутствующий рабочий том не остановил запуск' >&2
    exit 1
fi

grep -q 'application-runtime не смонтирован' "$test_root/error.log"



# --------------------------------------------------------------------------
# Исправление владельца и сохранность сессий
# --------------------------------------------------------------------------

mkdir -p "$test_root/runtime/sessions"
docker run --rm --network none --user 0 --entrypoint bash \
    --mount "type=bind,src=$test_root/runtime,dst=/runtime" "$image" -c '
        set -euo pipefail
        printf '\''probe|s:9:"preserved";'\'' > /runtime/sessions/sess_existing
        chown 0:0 /runtime/sessions /runtime/sessions/sess_existing
        chmod 0700 /runtime/sessions
        chmod 0600 /runtime/sessions/sess_existing
    '

docker run --rm --network none \
    --mount "type=bind,src=$test_root/empty,dst=/var/www/html/data/artifacts" \
    --mount "type=bind,src=$test_root/runtime,dst=/var/www/html/data/runtime" \
    "$image" true

for pass in первый повторный; do
    printf 'Запуск проверки сессии: %s\n' "$pass"
    docker run --rm --network none --user www-data --entrypoint php \
        --mount "type=bind,src=$test_root/runtime,dst=/var/www/html/data/runtime" \
        "$image" -d session.save_path=/var/www/html/data/runtime/sessions -r '
            session_id("existing");
            if (!session_start() || $_SESSION["probe"] !== "preserved") exit(1);
            session_write_close();
        '
done

if docker run --rm --network none \
    --mount "type=bind,src=$test_root/empty,dst=/var/www/html/data/artifacts" \
    --mount "type=bind,src=$test_root/runtime,dst=/var/www/html/data/runtime,readonly" \
    "$image" true > "$test_root/error.log" 2>&1; then
    printf '%s\n' 'Каталог сессий только для чтения не остановил запуск' >&2
    exit 1
fi

grep -q 'Ошибка хранилища сессий' "$test_root/error.log"
printf '%s\n' 'Сессии: владелец исправлен, содержимое сохранено, отказ проверен'
