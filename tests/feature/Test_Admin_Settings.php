<?php
/**
 * Feature: campos de configuracao no painel do GiveWP.
 *
 * Verifica que o plugin registra a secao "lkn-fee-recovery" e que os campos
 * carregam os metadados usados pelos cards do admin (block_title e
 * block_sub_title). Sem eles o card aparece sem titulo.
 *
 * @package FeeRecoveryForGivewp
 */

class Test_Admin_Settings extends WP_UnitTestCase
{
    private $admin;

    public function set_up(): void
    {
        parent::set_up();

        // give_get_current_setting_section() so existe quando o Give carrega o
        // contexto de admin. A suite roda com is_admin() false, entao o arquivo
        // precisa ser incluido explicitamente.
        $give_settings_fns = WP_PLUGIN_DIR . '/give/includes/admin/setting-page-functions.php';

        if (file_exists($give_settings_fns) && ! function_exists('give_get_current_setting_section')) {
            require_once $give_settings_fns;
        }

        if (! class_exists('Fee_Recovery_For_Givewp_Admin')) {
            require_once dirname(__DIR__, 2) . '/admin/class-fee-recovery-for-givewp-admin.php';
        }

        $this->admin = new Fee_Recovery_For_Givewp_Admin('fee-recovery-for-givewp', '1.3.2');
    }

    /**
     * Simula a secao atual que o Give consulta ao montar a tela.
     */
    private function registrar_secao_atual(string $section): void
    {
        // O Give le $_REQUEST['section'] (nao apenas $_GET): em CLI o $_GET nao
        // popula $_REQUEST sozinho, entao os dois precisam ser preenchidos.
        $_GET['tab'] = 'general';
        $_GET['section'] = $section;
        $_REQUEST['tab'] = 'general';
        $_REQUEST['section'] = $section;
    }

    public function test_registra_secao_nas_configuracoes_gerais(): void
    {
        $sections = $this->admin->add_new_setting_section(array());

        $this->assertArrayHasKey('lkn-fee-recovery', $sections);
    }

    public function test_campos_carregam_titulo_e_subtitulo_do_card(): void
    {
        give_update_option('lkn_fee_recovery_setting_field', 'global');
        $this->registrar_secao_atual('lkn-fee-recovery');

        $settings = $this->admin->add_settings_into_section(array());

        $por_id = array();
        foreach ($settings as $setting) {
            if (isset($setting['id'])) {
                $por_id[$setting['id']] = $setting;
            }
        }

        $this->assertArrayHasKey('lkn_fee_recovery_setting_field', $por_id);

        $campo = $por_id['lkn_fee_recovery_setting_field'];
        $this->assertArrayHasKey('attributes', $campo);
        $this->assertArrayHasKey('block_title', $campo['attributes']);
        $this->assertArrayHasKey('block_sub_title', $campo['attributes']);
        $this->assertNotSame('', $campo['attributes']['block_title']);
    }

    public function test_modo_global_expoe_campos_de_valor_e_percentual(): void
    {
        give_update_option('lkn_fee_recovery_setting_field', 'global');
        $this->registrar_secao_atual('lkn-fee-recovery');

        $ids = array_column($this->admin->add_settings_into_section(array()), 'id');

        $this->assertContains('lkn_fee_recovery_setting_field_fixed', $ids);
        $this->assertContains('lkn_fee_recovery_setting_field_percent', $ids);
    }

    public function test_modo_desabilitado_esconde_campos_de_valor(): void
    {
        give_update_option('lkn_fee_recovery_setting_field', 'disabled');
        $this->registrar_secao_atual('lkn-fee-recovery');

        $ids = array_column($this->admin->add_settings_into_section(array()), 'id');

        $this->assertNotContains('lkn_fee_recovery_setting_field_fixed', $ids);
        $this->assertNotContains('lkn_fee_recovery_setting_field_percent', $ids);
    }

    public function test_fora_da_secao_nao_injeta_campos(): void
    {
        $this->registrar_secao_atual('gateways');

        $settings = $this->admin->add_settings_into_section(array());

        $this->assertSame(array(), $settings);
    }

    public function tear_down(): void
    {
        give_delete_option('lkn_fee_recovery_setting_field');
        unset($_GET['tab'], $_GET['section'], $_REQUEST['tab'], $_REQUEST['section']);

        parent::tear_down();
    }
}
