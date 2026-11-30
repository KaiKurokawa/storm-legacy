# Перенос XML-буферов на старом сервере

Разовая команда запускается **на старом сервере**, рядом с его MySQL и исходными XML. Docker и доступ к MySQL по сети не нужны. Нужен PHP CLI с расширениями `pdo_mysql` и `dom`, а также право пользователя БД создавать таблицы в существующей схеме.

Скопируйте на сервер репозиторий или весь [каталог исходного кода](../codebase), сохранив структуру: импорт использует общую конфигурацию, инициализацию, хранилище и [существующий SQL](../codebase/data/migrations/02_bulletin_buffers.sql). Исходные XML оставьте на месте до проверки результата. Путь для импорта — каталог **самих** XML-файлов (например `/var/www/html/xml`, внутри которого есть `ufotest.xml` и `xml_parts/ufo_agro.xml`), не его родитель.

Перед миграцией остановите запись в старое приложение и сделайте резервную копию базы. Например, при доступе через MySQL CLI:

```bash
mysqldump -u DB_USER -p --single-transaction DB_NAME > storm-before-buffer-migration.sql
```

Проверьте расширения и список XML без записи в БД:

```bash
php -m | grep -Ei 'pdo_mysql|dom'
php application/codebase/tools/import_buffers.php /var/www/html/xml
```

Затем задайте параметры локального MySQL и запустите перенос. Пароль вводится без отображения и без сохранения в истории команд:

```bash
export DATABASE__INTERFACE__HOSTNAME=localhost DATABASE__GENERAL__NAME=DB_NAME DATABASE__CREDENTIALS__DEFAULT__USERNAME=DB_USER
read -rsp 'Пароль MySQL: ' DATABASE__CREDENTIALS__DEFAULT__PASSWORD; echo
export DATABASE__CREDENTIALS__DEFAULT__PASSWORD
php application/codebase/tools/import_buffers.php --apply /var/www/html/xml
unset DATABASE__CREDENTIALS__DEFAULT__PASSWORD
```

Если MySQL использует нестандартный Unix-сокет, вместо `DATABASE__INTERFACE__HOSTNAME` можно задать `DATABASE_SOCKET=/путь/к/mysql.sock`. Скрипт создаёт только отсутствующие `bulletin_buffer`, `bulletin_revision`, `bulletin_message`, переносит XML в JSON-буферы и проверяет 23 обязательных ключа. Существующие строки не перезаписываются; повторный запуск допустим. При ошибке или сообщении о недостающих ключах не переключайте приложение, пока не выясните причину. XML и резервную копию пока не удаляйте.

Это **не миграция всей старой базы**. Новые страницы по-прежнему используют старые таблицы пользователей, контактов, донесений, НМУ и др. Для нового Docker-сервера нужен дамп исходной базы с этими таблицами: пустая MySQL-база сама по себе не достаточна. При инициализации нового пустого тома Docker применяет `02_20261130_buffers.sql` и затем `03_bulletin_buffers_seed.sql`; это создаёт новые буферы, но не заменяет дамп остальных таблиц. Инициализационные SQL-файлы Docker не применяются повторно к уже существующему тому.
