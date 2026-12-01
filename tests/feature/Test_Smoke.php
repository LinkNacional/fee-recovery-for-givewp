<?php
/**
 * Smoke test do harness.
 *
 * Existe para provar que o bootstrap carrega o WordPress real e o GiveWP.
 * Se este teste falhar, qualquer outro teste do diretorio falha por
 * infraestrutura, nao por comportamento do plugin.
 *
 * @package FeeRecoveryForGivewp
 */

class Test_Smoke extends WP_UnitTestCase
{
    public function test_wordpress_carregou(): void
    {
        $this->assertTrue(function_exists('add_action'), 'WordPress nao carregou');
        $this->assertNotSame('', get_bloginfo('version'));
    }

    public function test_givewp_esta_ativo(): void
    {
        $this->assertTrue(defined('GIVE_VERSION'), 'GiveWP nao foi carregado');
        $this->assertTrue(function_exists('give_get_option'), 'API do GiveWP indisponivel');
    }

    public function test_plugin_sob_teste_carregou(): void
    {
        $this->assertTrue(
            class_exists('Fee_Recovery_For_Givewp'),
            'Classe principal do Fee Recovery nao carregou'
        );
        $this->assertTrue(defined('FEE_RECOVERY_FOR_GIVEWP_VERSION'));
    }
}
