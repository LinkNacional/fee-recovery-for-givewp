<?php
/**
 * Feature: assets do formulário 3.0 na página do formulário.
 *
 * O JS que troca o ## pela taxa e soma o valor no resumo vive no
 * fee-recovery-for-givewp-new-form.js. Ele precisa ser enfileirado na página
 * em que o formulário é renderizado; quando não é, o doador vê "##" cru no
 * checkbox.
 *
 * @package FeeRecoveryForGivewp
 */

class Test_New_Form_Assets extends WP_UnitTestCase {
    private $admin_public;

    public function set_up(): void {
        parent::set_up();

        // O estado de scripts persiste entre os testes desta suite; sem reset
        // um enqueue do teste anterior vaza como falso positivo/negativo.
        $GLOBALS['wp_scripts'] = new WP_Scripts();

        if (! class_exists('Fee_Recovery_For_Givewp_Public')) {
            require_once dirname(__DIR__, 2) . '/public/class-fee-recovery-for-givewp-public.php';
        }

        $this->admin_public = new Fee_Recovery_For_Givewp_Public('fee-recovery-for-givewp', '1.3.2');
    }

    /**
     * Coloca a requisição numa página de formulário do GiveWP.
     */
    private function ir_para_formulario(): int {
        $form_id = self::factory()->post->create(array(
            'post_type' => 'give_forms',
            'post_status' => 'publish',
        ));

        $this->go_to(get_permalink($form_id));

        return $form_id;
    }

    public function test_form_3_0_carrega_seu_proprio_script(): void {
        $this->ir_para_formulario();

        give_update_option('lkn_fee_recovery_vfb', 'enabled');
        give_update_option('lkn_fee_recovery_setting_field', 'global');
        give_update_option('lkn_fee_recovery_setting_field_description', 'Cobrir a taxa de ##?');

        $this->admin_public->enqueue_scripts();

        $this->assertTrue(
            wp_script_is('lkn-fee-recovery-new-form', 'enqueued'),
            'O JS da Form 3.0 nao foi enfileirado na pagina do formulario.'
        );
    }

    public function test_script_da_form_3_0_recebe_a_descricao_com_o_marcador(): void {
        $this->ir_para_formulario();

        give_update_option('lkn_fee_recovery_vfb', 'enabled');
        give_update_option('lkn_fee_recovery_setting_field', 'global');
        give_update_option('lkn_fee_recovery_setting_field_description', 'Cobrir a taxa de ##?');
        give_update_option('lkn_fee_recovery_setting_field_fixed', '1.99');
        give_update_option('lkn_fee_recovery_setting_field_percent', '2');

        $this->admin_public->enqueue_scripts();

        $registrado = wp_scripts()->registered['lkn-fee-recovery-new-form'] ?? null;
        $this->assertNotNull($registrado, 'Handle do script nao registrado.');

        $data = $registrado->extra['data'] ?? '';

        // O JS depende exatamente destes campos.
        $this->assertStringContainsString('varsPhp', $data);
        $this->assertStringContainsString('description', $data);
        $this->assertStringContainsString('feeValue', $data);
        $this->assertStringContainsString('feeValuePercent', $data);

        // A descricao vai crua (com ##) e o JS troca pelo valor.
        $this->assertStringContainsString('Cobrir a taxa de ##?', $data);
    }

    /**
     * O formulario 3.0 e renderizado dentro de um iframe servido pela rota
     * givewp-route=donation-form-view. Nessa requisicao is_singular('give_forms')
     * eh falso, entao os scripts precisam entrar pelo hook que o proprio Give
     * dispara ao montar o documento do iframe.
     */
    public function test_script_carregado_na_rota_do_iframe_do_formulario(): void {
        give_update_option('lkn_fee_recovery_vfb', 'enabled');

        do_action('givewp_donation_form_enqueue_scripts');

        $this->assertTrue(
            wp_script_is('lkn-fee-recovery-new-form', 'enqueued'),
            'O JS da Form 3.0 nao foi enfileirado na rota do iframe do formulario.'
        );

        $registrado = wp_scripts()->registered['lkn-fee-recovery-new-form'] ?? null;
        $this->assertNotNull($registrado, 'Handle do script nao registrado no iframe.');
        $this->assertStringContainsString('varsPhp', $registrado->extra['data'] ?? '');
    }

    public function test_form_3_0_desabilitado_nao_carrega_o_script(): void {
        $this->ir_para_formulario();

        give_update_option('lkn_fee_recovery_vfb', 'disabled');
        give_update_option('lkn_fee_recovery_setting_field', 'global');

        $this->admin_public->enqueue_scripts();

        $this->assertFalse(wp_script_is('lkn-fee-recovery-new-form', 'enqueued'));
    }

    public function tear_down(): void {
        give_delete_option('lkn_fee_recovery_vfb');
        give_delete_option('lkn_fee_recovery_setting_field');
        give_delete_option('lkn_fee_recovery_setting_field_description');
        give_delete_option('lkn_fee_recovery_setting_field_fixed');
        give_delete_option('lkn_fee_recovery_setting_field_percent');

        parent::tear_down();
    }
}
