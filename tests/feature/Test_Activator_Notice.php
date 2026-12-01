<?php
/**
 * Feature: aviso quando o GiveWP nao esta ativo.
 *
 * O plugin depende do Give para funcionar. Se o Give nao estiver ativo, o
 * activator desativa o proprio Fee Recovery e registra um aviso no admin
 * explicando o motivo. Sem isso o usuario ve erro fatal ou plugin inerte.
 *
 * @package FeeRecoveryForGivewp
 */

class Test_Activator_Notice extends WP_UnitTestCase
{
    public function set_up(): void
    {
        parent::set_up();

        if (! class_exists('Fee_Recovery_For_Givewp_Activator')) {
            require_once dirname(__DIR__, 2) . '/includes/class-fee-recovery-for-givewp-activator.php';
        }
    }

    public function test_aviso_explica_que_o_givewp_e_necessario(): void
    {
        ob_start();
        Fee_Recovery_For_Givewp_Activator::inactive_notice();
        $html = (string) ob_get_clean();

        $this->assertStringContainsString('notice-error', $html);
        $this->assertStringContainsString('GiveWP', $html);
        // O aviso aponta para onde instalar o Give.
        $this->assertStringContainsString('wordpress.org/plugins/give', $html);
    }

    public function test_aviso_e_escapado(): void
    {
        ob_start();
        Fee_Recovery_For_Givewp_Activator::inactive_notice();
        $html = (string) ob_get_clean();

        // wp_kses_post preserva <strong> e <a>, mas nao deixa script passar.
        $this->assertStringContainsString('<strong>', $html);
        $this->assertStringNotContainsString('<script', $html);
    }
}
