<?php
/**
 * Feature: checkbox de recuperacao de taxa no formulario legado.
 *
 * Exercita Fee_Recovery_For_Givewp_Public::load_page(), que injeta o template
 * no hook give_after_donation_levels. Cobre:
 *   - renderizacao do checkbox com a descricao configurada
 *   - os valores (fixo e percentual) que o JS consome
 *   - as condicoes em que o campo NAO deve aparecer
 *
 * @package FeeRecoveryForGivewp
 */

class Test_Public_Checkbox extends WP_UnitTestCase
{
    private $public;

    public function set_up(): void
    {
        parent::set_up();

        if (! class_exists('Fee_Recovery_For_Givewp_Public')) {
            require_once dirname(__DIR__, 2) . '/public/class-fee-recovery-for-givewp-public.php';
        }

        $this->public = new Fee_Recovery_For_Givewp_Public('fee-recovery-for-givewp', '1.3.2');

        give_update_option('lkn_fee_recovery_setting_field', 'global');
        give_update_option('lkn_fee_recovery_vfb_legacy', 'enabled');
        give_update_option('lkn_fee_recovery_setting_field_fixed', '1.99');
        give_update_option('lkn_fee_recovery_setting_field_percent', '2');
        give_update_option('lkn_fee_recovery_setting_field_description', 'Cobrir a taxa?');
    }

    public function tear_down(): void
    {
        foreach ([
            'lkn_fee_recovery_setting_field',
            'lkn_fee_recovery_vfb_legacy',
            'lkn_fee_recovery_setting_field_fixed',
            'lkn_fee_recovery_setting_field_percent',
            'lkn_fee_recovery_setting_field_description',
        ] as $option) {
            give_delete_option($option);
        }

        parent::tear_down();
    }

    /**
     * Executa load_page e devolve o HTML gerado.
     */
    private function render(): string
    {
        ob_start();
        $this->public->load_page(1, array());

        return (string) ob_get_clean();
    }

    /**
     * load_template($file, true) usa require_once: o partial so renderiza uma
     * vez por processo. Sem processo separado, o segundo teste recebe string
     * vazia por limitacao do harness, nao por comportamento do plugin.
     *
     * @runInSeparateProcess
     * @preserveGlobalState disabled
     */
public function test_renderiza_checkbox_com_a_descricao_configurada(): void
    {
        $html = $this->render();

        $this->assertStringContainsString('id="lkn-fee-recovery-input"', $html);
        $this->assertStringContainsString('name="lkn-fee-recovery"', $html);
        $this->assertStringContainsString('Cobrir a taxa?', $html);
    }

    /**
     * load_template($file, true) usa require_once: o partial so renderiza uma
     * vez por processo. Sem processo separado, o segundo teste recebe string
     * vazia por limitacao do harness, nao por comportamento do plugin.
     *
     * @runInSeparateProcess
     * @preserveGlobalState disabled
     */
public function test_checkbox_vem_desmarcado_com_valor_no(): void
    {
        $html = $this->render();

        // O doador precisa optar por pagar a taxa; o padrao nao pode ser "sim".
        $this->assertStringContainsString('value="no"', $html);
        $this->assertStringNotContainsString('checked', $html);
    }

    /**
     * load_template($file, true) usa require_once: o partial so renderiza uma
     * vez por processo. Sem processo separado, o segundo teste recebe string
     * vazia por limitacao do harness, nao por comportamento do plugin.
     *
     * @runInSeparateProcess
     * @preserveGlobalState disabled
     */
public function test_expoe_valor_fixo_e_percentual_em_campos_hidden(): void
    {
        $html = $this->render();

        $this->assertStringContainsString('id="lkn-fee-recovery-value"', $html);
        $this->assertStringContainsString('id="lkn-fee-recovery-percent"', $html);
        $this->assertMatchesRegularExpression('/id="lkn-fee-recovery-value"\s+value="1\.99"/', $html);
        // percent e enviado como fracao (2% -> 0.02)
        $this->assertMatchesRegularExpression('/id="lkn-fee-recovery-percent"\s+value="0\.02"/', $html);
    }

    public function test_nao_renderiza_quando_o_modo_esta_desabilitado(): void
    {
        give_update_option('lkn_fee_recovery_setting_field', 'disabled');

        $this->assertSame('', trim($this->render()));
    }

    public function test_nao_renderiza_quando_o_form_legado_esta_desligado(): void
    {
        give_update_option('lkn_fee_recovery_vfb_legacy', 'disabled');

        $this->assertSame('', trim($this->render()));
    }

    public function test_filtro_do_pro_pode_suprimir_o_campo(): void
    {
        add_filter('fee_recovery_load_page_enabled', '__return_false');

        $this->assertSame('', trim($this->render()));

        remove_filter('fee_recovery_load_page_enabled', '__return_false');
    }
}
