<?php
class Test_Admin_Field_Descriptions extends WP_UnitTestCase
{
    private $admin;

    public function set_up(): void
    {
        parent::set_up();
        $give_settings_fns = WP_PLUGIN_DIR . '/give/includes/admin/setting-page-functions.php';
        if (file_exists($give_settings_fns) && ! function_exists('give_get_current_setting_section')) {
            require_once $give_settings_fns;
        }
        if (! class_exists('Fee_Recovery_For_Givewp_Admin')) {
            require_once dirname(__DIR__, 2) . '/admin/class-fee-recovery-for-givewp-admin.php';
        }
        $this->admin = new Fee_Recovery_For_Givewp_Admin('fee-recovery-for-givewp', '1.3.2');
    }

    private function campos(): array
    {
        give_update_option('lkn_fee_recovery_setting_field', 'global');
        $_GET['tab'] = 'general'; $_GET['section'] = 'lkn-fee-recovery';
        $_REQUEST['tab'] = 'general'; $_REQUEST['section'] = 'lkn-fee-recovery';

        $por_id = array();
        foreach ($this->admin->add_settings_into_section(array()) as $s) {
            if (isset($s['id'])) { $por_id[$s['id']] = $s; }
        }
        return $por_id;
    }

    public function test_todo_campo_tem_block_description(): void
    {
        $esperados = array(
            'lkn_fee_recovery_setting_field',
            'lkn_fee_recovery_setting_field_fixed',
            'lkn_fee_recovery_setting_field_percent',
            'lkn_fee_recovery_setting_field_description',
            'lkn_fee_recovery_vfb',
            'lkn_fee_recovery_vfb_legacy',
        );

        $campos = $this->campos();
        $faltando = array();

        foreach ($esperados as $id) {
            $this->assertArrayHasKey($id, $campos);
            if (! isset($campos[$id]['attributes']['block_description']) || '' === trim($campos[$id]['attributes']['block_description'])) {
                $faltando[] = $id;
            }
        }

        $this->assertSame(array(), $faltando, 'Campos sem block_description: ' . implode(', ', $faltando));
    }

    public function tear_down(): void
    {
        give_delete_option('lkn_fee_recovery_setting_field');
        unset($_GET['tab'], $_GET['section'], $_REQUEST['tab'], $_REQUEST['section']);
        parent::tear_down();
    }
}
