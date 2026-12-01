<?php
/**
 * Bootstrap do PHPUnit — Fee Recovery for GiveWP.
 *
 * Executado apenas pela CLI do PHPUnit; nunca via requisicao HTTP.
 */
if (! defined('ABSPATH') && 'cli' !== PHP_SAPI) {
    exit;
}

/**
 * Carrega o WordPress de teste reaproveitando o que ja existe na maquina:
 *   - wp-phpunit e PHPUnit do vendor do repo payment-pix-for-woocommerce
 *   - core do WordPress do site LocalWP ambiente-dev
 *   - GiveWP (plugin real) + o proprio plugin
 *
 * Nao cria ambiente do zero: usa o WordPress instalado.
 *
 * @package FeeRecoveryForGivewp
 */

$wp_phpunit_dir = '/home/linknacional/repos/payment-pix-for-woocommerce/vendor/wp-phpunit/wp-phpunit';

if (! file_exists($wp_phpunit_dir . '/includes/functions.php')) {
    // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fwrite -- STDERR e o canal da CLI do PHPUnit, antes do WP carregar.
    fwrite(STDERR, "[bootstrap] ERRO: wp-phpunit nao encontrado em {$wp_phpunit_dir}\n");
    exit(1);
}

register_shutdown_function(function (): void {
    if (function_exists('gc_collect_cycles')) {
        gc_collect_cycles();
    }
});

// Autoloader do Composer do repo vizinho: fornece PHPUnit polyfills e o
// proprio PHPUnit que o wp-phpunit espera.
require_once '/home/linknacional/repos/payment-pix-for-woocommerce/vendor/autoload.php';

require_once $wp_phpunit_dir . '/includes/functions.php';

tests_add_filter('muplugins_loaded', function (): void {
    $plugin_dir = '/home/linknacional/Local Sites/ambiente-dev/app/public/wp-content/plugins';

    // GiveWP precisa subir antes: o fee depende das APIs dele.
    $give = $plugin_dir . '/give/give.php';

    if (file_exists($give)) {
        require_once $give;
    } else {
        // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fwrite -- STDERR e o canal da CLI do PHPUnit, antes do WP carregar.
    fwrite(STDERR, "[bootstrap] AVISO: GiveWP nao encontrado em {$give}\n");
    }

    // O plugin sob teste.
    $fee = dirname(__DIR__) . '/fee-recovery-for-givewp.php';

    if (! file_exists($fee)) {
        // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fwrite -- STDERR e o canal da CLI do PHPUnit, antes do WP carregar.
    fwrite(STDERR, "[bootstrap] ERRO: plugin nao encontrado em {$fee}\n");

        return;
    }

    require_once $fee;
});

require_once $wp_phpunit_dir . '/includes/bootstrap.php';
