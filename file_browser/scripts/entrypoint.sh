#!/bin/sh
set -euo pipefail

# ==========================================================================
# Подготовка рабочего тома файлового браузера
# ==========================================================================
#
# База и настройки хранятся в file-browser-runtime, документы — во внешнем
# архиве. После проверки прав процесс получает UID PHP для общего доступа
# к документам. Образ содержит BusyBox ash с поддержкой pipefail.

# Ошибка хранилища останавливает запуск до открытия веб-интерфейса.
storage_error() {
    echo "Ошибка хранилища Filebrowser: $* Запуск отменён." >&2
    exit 1
}


# BusyBox mountpoint не видит вложенные bind-mount на одном устройстве.
is_mounted() {
    awk -v target="$1" '$5 == target { found=1 } END { exit !found }' \
        /proc/self/mountinfo
}


# База и конфигурация живут в постоянном томе. Старые данные
# копируются только в пустое хранилище при первом переходе на эту схему.
for directory in /database /config; do
    is_mounted "$directory" || storage_error "$directory не смонтирован."
    chown 33:33 "$directory" && chmod 0700 "$directory" \
        || storage_error "не удалось подготовить $directory."
done
if [ ! -e /database/filebrowser.db ] && [ -f /initial-runtime/filebrowser.db ]; then
    cp /initial-runtime/filebrowser.db /database/filebrowser.db \
        || storage_error 'не удалось перенести существующую базу.'
    echo 'Filebrowser: существующая база перенесена в постоянный том.'
fi
if [ ! -f /config/settings.json ]; then
    if [ -f /initial-runtime/settings.json ]; then
        cp /initial-runtime/settings.json /config/settings.json

    else
        cp /defaults/settings.json /config/settings.json
    fi
fi
for file in /database/filebrowser.db /config/settings.json; do
    if [ -e "$file" ]; then
        [ ! -L "$file" ] || storage_error "$file является ссылкой."
        chown 33:33 "$file" && chmod 0600 "$file" \
            || storage_error "не удалось подготовить $file."
    fi
done
# Меняем только корень собственного каталога, не документы во внешних томах.
chown 33:33 /srv || storage_error 'недоступен корневой каталог /srv.'

archive=/srv/meteo-documents
is_mounted "$archive" || storage_error 'архив документов не смонтирован.'
# Проверка под UID 33 обнаруживает недоступный для записи архив.
probe_archive() {
    timeout 15 su -s /bin/sh -c '
        set -euo pipefail
        probe=$(mktemp -d /srv/meteo-documents/.filebrowser-check-XXXXXX)
        trap '\''rm -f "$probe/file"; rmdir "$probe"'\'' EXIT
        printf archive-check > "$probe/file"
        [ "$(cat "$probe/file")" = archive-check ]
        rm "$probe/file"
        rmdir "$probe"
        trap - EXIT
    ' www-data
}
if ! probe_archive 2>/dev/null; then
    entries=$(timeout 15 find "$archive" -mindepth 1 -maxdepth 1 \
        ! -name .gitkeep -print -quit) || storage_error 'архив недоступен.'
    if [ -z "$entries" ]; then
        chown 33:33 "$archive" && chmod u+rwx "$archive" \
            || storage_error 'не удалось подготовить пустой архив.'
    fi
    probe_archive || storage_error 'архив недоступен для чтения и записи UID 33.'
fi

# Тот же UID, что у PHP: документы доступны обоим сервисам без chmod 777.
echo 'Filebrowser: хранилища готовы, запуск под UID 33.'
exec su -s /bin/sh -c 'exec /init.sh "$@"' -- www-data sh "$@"
