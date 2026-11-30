#!/bin/bash
set -euo pipefail

# ==========================================================================
# Логическое резервное копирование MariaDB
# ==========================================================================
#
# Завершённый дамп появляется в каталоге архивов только после успешного
# чтения базы и сжатия. Ошибка не должна оставлять файл, похожий на готовую
# резервную копию, или запускать ротацию старых исправных копий.

archive_dir="${DATABASE_ARCHIVER__STORAGE__ARTIFACTS_PATH:?Не задан каталог архивов}"
archive_prefix="${DATABASE_ARCHIVE_PREFIX:-${DATABASE__GENERAL__NAME}}"
retention_days="${DATABASE_ARCHIVER__SCHEDULE__RETENTION_DAYS:-30}"
current_timestamp="$(date '+%Y%m%d_%H%M%S')"
file_path="$archive_dir/${archive_prefix}_${current_timestamp}.sql.gz"
partial_path="${file_path}.partial"


# --------------------------------------------------------------------------
# Журнал и жизненный цикл временной копии
# --------------------------------------------------------------------------

# Общая временная метка связывает события резервного копирования.
record_log_entry() {
    printf '[%s] %s\n' "$(date '+%Y-%m-%d %H:%M:%S')" "$1"
}


# Незавершённый дамп не должен восприниматься как исправная резервная копия.
cleanup_partial_archive() {
    rm -f "$partial_path"
}


# Удаляются только завершённые дампы с префиксом этого экземпляра базы.
purge_obsolete_archives() {
    record_log_entry "Очистка архивов старше $retention_days дней"

    find "$archive_dir" -type f -name "${archive_prefix}_*.sql.gz" \
        -mtime +"$retention_days" -delete
}

trap cleanup_partial_archive EXIT
mkdir -p "$archive_dir"


# --------------------------------------------------------------------------
# Выгрузка и публикация завершённого дампа
# --------------------------------------------------------------------------

record_log_entry 'Начало резервного копирования базы данных'
export MYSQL_PWD="${DATABASE__CREDENTIALS__DEFAULT__PASSWORD-}"

dump_args=(
    --host="$DATABASE__INTERFACE__HOSTNAME"
    --user="$DATABASE__CREDENTIALS__DEFAULT__USERNAME"
    --single-transaction
    --routines
    --triggers
    "$DATABASE__GENERAL__NAME"
)

mysqldump "${dump_args[@]}" | gzip > "$partial_path"
mv "$partial_path" "$file_path"
record_log_entry "Резервная копия создана: $file_path"
purge_obsolete_archives
record_log_entry 'Резервное копирование завершено'
