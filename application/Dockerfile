# -------------------------------------------------------------------------
# Среда выполнения для архивного веб-приложения
# -------------------------------------------------------------------------
# Данный файл формирует изолированное окружение на базе связки
# веб-сервера Apache 2.4 и интерпретатора PHP 5.6.
# Основная задача — обеспечить стабильную работу устаревшего программного
# кода в современных условиях без внесения в него правок.

FROM php:5.6-apache


# -------------------------------------------------------------------------
# Настройка временной зоны
# -------------------------------------------------------------------------
# Переменная позволяет установить региональное время внутри контейнера,
# чтобы логи и функции даты в приложении работали корректно.

ARG TIME_ZONE


# -------------------------------------------------------------------------
# Системные компоненты
# -------------------------------------------------------------------------
# Поскольку поддержка данной версии операционной системы прекращена,
# сначала выполняется перенаправление на архивные репозитории.
#
# Устанавливаемые библиотеки:
# - libpng-dev:        необходима для создания и обработки чертежей
#                      и изображений в формате PNG
# - libjpeg-dev:       используется для работы с фотографиями в формате JPEG
# - libfreetype6-dev:  позволяет серверу отрисовывать текстовые шрифты
#                      на изображениях (например, для защитных кодов)

RUN sed -i 's/deb.debian.org/archive.debian.org/g' /etc/apt/sources.list \
    && sed -i 's|security.debian.org/debian-security|archive.debian.org/debian-security|g' /etc/apt/sources.list \
    && sed -i '/stretch-updates/d' /etc/apt/sources.list \
    && apt-get update -o Acquire::Check-Valid-Until=false \
    && apt-get install -y --allow-unauthenticated --allow-downgrades \
        libpng-dev \
        libjpeg-dev \
        libfreetype6-dev \
    && rm -rf /var/lib/apt/lists/*


# -------------------------------------------------------------------------
# Расширения языка PHP и модули сервера
# -------------------------------------------------------------------------
# Здесь подключаются инструменты, которые позволяют PHP взаимодействовать
# с базами данных и графикой:
#
# - mysql:           обеспечивает связь с очень старыми базами данных
# - mysqli:          улучшенный способ обмена данными с сервером MySQL
# - pdo_mysql:       универсальный механизм для работы с базами данных
# - gd:              графическая библиотека для изменения размеров картинок
# - a2enmod rewrite: включает механизм преобразования адресов для
#                    создания понятных и красивых ссылок

RUN docker-php-ext-configure gd \
        --with-freetype-dir=/usr/include/ \
        --with-jpeg-dir=/usr/include/ \
    && docker-php-ext-install \
        mysql \
        mysqli \
        pdo_mysql \
        gd \
    && a2enmod rewrite


# -------------------------------------------------------------------------
# Тонкая настройка PHP (слой совместимости)
# -------------------------------------------------------------------------
# Настройки подобраны так, чтобы старый код не вызывал ошибок при запуске:
#
# - charset / mbstring: устанавливают единый стандарт кодировки текста (UTF-8)
# - short_open_tag:     разрешает использовать краткую форму записи кода (<? вместо <?php)
# - log_errors:         направляет ошибки PHP в журнал Apache
# - memory_limit:       выделяет достаточный объем оперативной памяти (256 МБ)
# - session.save_path:  определяет место хранения временных данных пользователей

RUN echo 'default_charset = "UTF-8"' > /usr/local/etc/php/conf.d/charset.ini \
    && echo 'mbstring.internal_encoding = UTF-8' >> /usr/local/etc/php/conf.d/charset.ini \
    && echo 'mbstring.func_overload = 0' >> /usr/local/etc/php/conf.d/charset.ini \
    && echo 'short_open_tag = On' > /usr/local/etc/php/conf.d/legacy.ini \
    && echo 'display_errors = Off' >> /usr/local/etc/php/conf.d/legacy.ini \
    && echo 'display_startup_errors = Off' >> /usr/local/etc/php/conf.d/legacy.ini \
    && echo 'error_reporting = E_ERROR | E_WARNING | E_PARSE' >> /usr/local/etc/php/conf.d/legacy.ini \
    && echo 'log_errors = On' >> /usr/local/etc/php/conf.d/legacy.ini \
    && echo 'memory_limit = 256M' >> /usr/local/etc/php/conf.d/legacy.ini \
    && echo 'max_execution_time = 60' >> /usr/local/etc/php/conf.d/legacy.ini \
    && echo 'max_input_time = 60' >> /usr/local/etc/php/conf.d/legacy.ini \
    && echo 'session.save_path = "/tmp"' >> /usr/local/etc/php/conf.d/legacy.ini \
    && echo 'mysql.connect_timeout = 60' >> /usr/local/etc/php/conf.d/legacy.ini \
    && echo "date.timezone = ${TIME_ZONE}" > /usr/local/etc/php/conf.d/timezone.ini


# -------------------------------------------------------------------------
# Настройка правил доступа сервера
# -------------------------------------------------------------------------
# Изменение конфигурации, чтобы веб-сервер учитывал инструкции из файлов
# настроек внутри каталогов самого приложения (файлы .htaccess).

RUN sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf


# -------------------------------------------------------------------------
# Размещение приложения
# -------------------------------------------------------------------------
# Рабочая область, где будут находиться файлы веб-приложения.

WORKDIR /var/www/html

# Права внешнего каталога задаются после подключения томов, при запуске.
COPY scripts/entrypoint.sh /usr/local/bin/storm-entrypoint
RUN sed -i 's/\r$//' /usr/local/bin/storm-entrypoint \
    && chmod 0755 /usr/local/bin/storm-entrypoint
ENTRYPOINT ["storm-entrypoint"]
CMD ["apache2-foreground"]
