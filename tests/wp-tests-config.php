<?php
if (! defined('ABSPATH') && 'cli' !== PHP_SAPI) {
    exit;
}

/**
 * Config do PHPUnit para o Fee Recovery.
 *
 * Aponta para o WordPress que JA EXISTE no LocalWP (ambiente-dev) em vez de
 * baixar/montar um ambiente novo. O banco da suite e o `local_tests`, nunca o
 * `local` de producao local.
 *
 * Reaproveita o wp-phpunit/PHPUnit ja instalados no repo do PIX (vendor).
 */

define('ABSPATH', '/home/linknacional/Local Sites/ambiente-dev/app/public/');

define('DB_NAME', 'local_tests');
define('DB_USER', 'root');
define('DB_PASSWORD', 'root');
define('DB_HOST', 'localhost:/home/linknacional/.config/Local/run/uurWgWx2i/mysql/mysqld.sock');
define('DB_CHARSET', 'utf8');
define('DB_COLLATE', '');

define('WP_TESTS_DOMAIN', 'example.org');
define('WP_TESTS_EMAIL', 'admin@example.org');
define('WP_TESTS_TITLE', 'Fee Recovery Test Suite');
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
define('SAVEQUERIES', false);

define('WP_PHP_BINARY', '/home/linknacional/coverage-dashboard/bin/php-local-site');

// Mesmas constantes de caminho do site real: os plugins do LocalWP ficam
// disponiveis para a suite (Give precisa existir).
define('WP_CONTENT_DIR', '/home/linknacional/Local Sites/ambiente-dev/app/public/wp-content');
define('WP_CONTENT_URL', 'https://example.org/wp-content');
define('WP_PLUGIN_DIR', '/home/linknacional/Local Sites/ambiente-dev/app/public/wp-content/plugins');
define('WP_PLUGIN_URL', 'https://example.org/wp-content/plugins');

foreach (['AUTH_KEY', 'SECURE_AUTH_KEY', 'LOGGED_IN_KEY', 'NONCE_KEY', 'AUTH_SALT', 'SECURE_AUTH_SALT', 'LOGGED_IN_SALT', 'NONCE_SALT'] as $k) {
    define($k, 'fee-recovery-test-salt');
}
