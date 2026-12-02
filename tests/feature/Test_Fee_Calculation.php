<?php
/**
 * Feature: calculo da taxa de recuperacao no formulario legado.
 *
 * Exercita Fee_Recovery_For_Givewp::update_amount(), que roda no filtro
 * give_donation_data_before_gateway. A conta do plugin e:
 *   total = price * (1 + percent/100) + fixed
 *
 * @package FeeRecoveryForGivewp
 */

class Test_Fee_Calculation extends WP_UnitTestCase
{
    private $plugin;

    public function set_up(): void
    {
        parent::set_up();

        give_update_option('lkn_fee_recovery_setting_field', 'global');
        give_update_option('lkn_fee_recovery_setting_field_fixed', '1.99');
        give_update_option('lkn_fee_recovery_setting_field_percent', '2');

        $this->plugin = new Fee_Recovery_For_Givewp();
    }

    public function tear_down(): void
    {
        give_delete_option('lkn_fee_recovery_setting_field');
        give_delete_option('lkn_fee_recovery_setting_field_fixed');
        give_delete_option('lkn_fee_recovery_setting_field_percent');

        parent::tear_down();
    }

    /**
     * Monta o array que o Give entrega ao filtro.
     */
    private function donation_data(float $price, string $checked = 'yes'): array
    {
        return array(
            'price' => $price,
            'post_data' => array('lkn-fee-recovery' => $checked),
        );
    }

    public function test_aplica_taxa_fixa_e_percentual(): void
    {
        $result = $this->plugin->update_amount($this->donation_data(100.0), array());

        // 100 * 1.02 + 1.99 = 103.99
        $this->assertEqualsWithDelta(103.99, $result['price'], 0.001);
    }

    public function test_nao_cobra_taxa_quando_o_doador_nao_marca(): void
    {
        $result = $this->plugin->update_amount($this->donation_data(100.0, 'no'), array());

        $this->assertEqualsWithDelta(100.0, $result['price'], 0.001);
    }

    public function test_nao_cobra_taxa_quando_o_modo_esta_desabilitado(): void
    {
        give_update_option('lkn_fee_recovery_setting_field', 'disabled');

        $result = $this->plugin->update_amount($this->donation_data(100.0), array());

        $this->assertEqualsWithDelta(100.0, $result['price'], 0.001);
    }

    public function test_percentual_zero_aplica_apenas_a_taxa_fixa(): void
    {
        give_update_option('lkn_fee_recovery_setting_field_percent', '0');

        $result = $this->plugin->update_amount($this->donation_data(50.0), array());

        // 50 + 1.99 = 51.99
        $this->assertEqualsWithDelta(51.99, $result['price'], 0.001);
    }

    public function test_taxa_fixa_zero_aplica_apenas_o_percentual(): void
    {
        give_update_option('lkn_fee_recovery_setting_field_fixed', '0');

        $result = $this->plugin->update_amount($this->donation_data(200.0), array());

        // 200 * 1.02 = 204
        $this->assertEqualsWithDelta(204.0, $result['price'], 0.001);
    }
}
