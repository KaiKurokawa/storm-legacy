#!/bin/bash
set -euo pipefail

# ==========================================================================
# Готовность базы данных приложения
# ==========================================================================
#
# Временный сервер импорта слушает только сокет. TCP появляется после SQL,
# но доступный порт сам по себе не гарантирует наличие данных приложения.
# Проверка разрешает запуск зависимых сервисов после чтения нужных таблиц
# и проверки всех обязательных буферов.
export MYSQL_PWD="${MYSQL_PASSWORD-}"
result=$(mysql --protocol=TCP --host=127.0.0.1 --port=3306 \
    --connect-timeout=3 --user="$MYSQL_USER" --database="$MYSQL_DATABASE" \
    --batch --skip-column-names <<'SQL'
SELECT 1 FROM users LIMIT 0;
SELECT 1 FROM contacts LIMIT 0;
SELECT 1 FROM informations LIMIT 0;
SELECT 1 FROM warning_active LIMIT 0;
SELECT 1 FROM bulletin_revision LIMIT 0;
SELECT 1 FROM bulletin_message LIMIT 0;
SELECT COUNT(*) FROM bulletin_buffer
WHERE JSON_VALID(data_json) AND buffer_key IN (
  'MapLegend', 'norma-skfo', 'norma-ufo', 'signature',
  'skfo', 'skfotest', 'table-skfo', 'table-ufo', 'ufo', 'ufotest', 'warning',
  'xml_parts/skfo_agro', 'xml_parts/skfo_envwaste',
  'xml_parts/skfo_regions', 'xml_parts/skfo_rivers',
  'xml_parts/skfo_sea', 'xml_parts/skfo_synoptic',
  'xml_parts/ufo_agro', 'xml_parts/ufo_envwaste',
  'xml_parts/ufo_regions', 'xml_parts/ufo_rivers',
  'xml_parts/ufo_sea', 'xml_parts/ufo_synoptic'
);
SQL
)
[ "$result" = 23 ]
