<?php

/* ====================================================================== */
/* Общие настройки приложения                                             */
/* ====================================================================== */
/*
 * Окружение читается один раз за запрос. Docker переопределяет те же
 * параметры, для которых сохранены значения автономного запуска.
 * Подключения к БД и другие действия выполняет общая инициализация.
 */

function configurationValue($name, $fallback, $allowEmpty = false)
{
    $value = getenv($name);

    return $value === false || (!$allowEmpty && $value === '')
        ? $fallback : $value;
}


function appConfig($section, $key = null)
{
    static $configuration = null;

    if ($configuration === null) {
        $configuration = array(
            'database' => array(
                'host' => configurationValue(
                    'DATABASE__INTERFACE__HOSTNAME', 'localhost'
                ),

                'name' => configurationValue(
                    'DATABASE__GENERAL__NAME', 'synop'
                ),

                'user' => configurationValue(
                    'DATABASE__CREDENTIALS__DEFAULT__USERNAME', 'admin'
                ),

                'password' => configurationValue(
                    'DATABASE__CREDENTIALS__DEFAULT__PASSWORD',
                    'ro345@in',
                    true
                ),

                'socket' => configurationValue('DATABASE_SOCKET', ''),
            ),

            'paths' => array(
                'root' => __DIR__,
                'application' => dirname(__DIR__),
                'artifacts' => rtrim(
                    configurationValue(
                        'APPLICATION__STORAGE__ARTIFACTS__PATH',
                        '/u01/shared/SKGMC/site/public/'
                    ),

                    '/\\'
                ) . '/',

                'network_artifacts' => configurationValue(
                    'COMMON__STORAGE__ARTIFACTS__NETWORK_PATH',
                    '\\\\NS\common\SKGMC\site\public\\'
                ),

                'legacy_buffers' => configurationValue(
                    'LEGACY_BUFFER_PATH', ''
                ),
            ),

            'artifact_suffixes' => array(
                'archive' => 'archive/',
                'aspd' => 'aspd/',
                'digest' => 'digest/',
                'mail_report' => 'mail_report/',
                'nmu' => 'NMU/',
                'donesenie' => 'DONESENIE/',
            ),

            'mail' => array(
                'host' => configurationValue(
                    'MAIL_SERVER__INTERFACE__HOSTNAME', 'mail-server'
                ),
                'port' => (int) configurationValue(
                    'MAIL_SERVER__INTERFACE__PORT__CONTAINER', '1025'
                ),
                'sender' => configurationValue(
                    'MAIL_SERVER__IDENTITY__DEFAULT_SENDER',
                    'oper-ugms@yugmeteo.donpac.ru'
                ),
                'username' => configurationValue(
                    'MAIL_SERVER__INTERFACE__CREDENTIALS__USERNAME', '', true
                ),
                'password' => configurationValue(
                    'MAIL_SERVER__INTERFACE__CREDENTIALS__PASSWORD', '', true
                ),
                'tls' => filter_var(
                    configurationValue(
                        'MAIL_SERVER__INTERFACE__CONNECTION__TLS__ENABLED',
                        'False'
                    ),
                    FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE
                ),
                'ssl' => filter_var(
                    configurationValue(
                        'MAIL_SERVER__INTERFACE__CONNECTION__SSL__ENABLED',
                        'False'
                    ),
                    FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE
                ),
                'timeout' => (int) configurationValue(
                    'MAIL_SERVER__CONNECTION__TIMEOUT', '30'
                ),
            ),

            'aspd' => array(
                'api_url' => rtrim(
                    configurationValue(
                        'APPLICATION__INTEGRATION__ASPD__API_URL',
                        'http://10.168.10.57:3630/api/v1'
                    ),

                    '/'
                ),

                'outgoing_email' => configurationValue(
                    'APPLICATION__INTEGRATION__ASPD__OUTGOING_EMAIL', ''
                ),
            ),

            'session' => array(
                'lifetime' => (int) configurationValue(
                    'APPLICATION__SESSION__LIFETIME', '31536000'
                ),

                'storage_path' => configurationValue(
                    'APPLICATION__SESSION__STORAGE_PATH',
                    __DIR__ . '/data/runtime/sessions'
                ),
            ),

            'timezones' => array(
                'local' => configurationValue(
                    'COMMON__TIME_ZONE', 'Europe/Moscow'
                ),

                'utc' => 'UTC',
            ),

            'locales' => array(
                'utf8' => 'ru_RU.utf-8',
                'windows' => 'ru_RU.windows-1251',
                'cp1251' => 'ru_RU.cp1251',
                'plain' => 'utf-8',
            ),
        );
    }

    if (!isset($configuration[$section])
        || ($key !== null
            && !array_key_exists($key, $configuration[$section]))) {
        throw new InvalidArgumentException('Неизвестная настройка.');
    }

    return $key === null
        ? $configuration[$section] : $configuration[$section][$key];
}
