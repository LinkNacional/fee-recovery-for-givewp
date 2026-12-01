<?php
/**
 * Feature: aplicacao da taxa no formulario 3.0 (Form Builder novo).
 *
 * Exercita Fee_Recovery_For_Givewp::change_amount(), que roda no hook
 * givewp_donation_creating. Diferente do formulario legado, aqui existe
 * nonce e o valor e gravado no proprio Donation.
 *
 * O Give 4.20 trabalha com unidade menor da moeda: Money(10399,'BRL')
 * vale 103.99. Por isso o codigo multiplica por 100 ao montar o Money.
 *
 * @package FeeRecoveryForGivewp
 */

use Give\Donations\Models\Donation;
use Give\Framework\Support\ValueObjects\Money;

class Test_New_Form_Fee extends WP_UnitTestCase
{
    public function set_up(): void
    {
        parent::set_up();

        give_update_option('lkn_fee_recovery_setting_field', 'global');
        give_update_option('lkn_fee_recovery_setting_field_fixed', '1.99');
        give_update_option('lkn_fee_recovery_setting_field_percent', '2');
    }

    public function tear_down(): void
    {
        foreach ([
            'lkn_fee_recovery_setting_field',
            'lkn_fee_recovery_setting_field_fixed',
            'lkn_fee_recovery_setting_field_percent',
        ] as $option) {
            give_delete_option($option);
        }

        unset(
            $_POST['lkn_fee_recovery_enabled'],
            $_POST['fee_recovery_enabled_nonce']
        );

        parent::tear_down();
    }

    /**
     * Cria uma doacao de 100,00 (unidade menor: 10000).
     *
     * O construtor do Model aceita attributes direto. Nao usar
     * Donation::factory(): a factory depende de Faker\Generator no container
     * do Give, que so existe no ambiente de dev do Give, nao numa instalacao
     * normal — e falha de infraestrutura nao pode ser confundida com bug.
     */
    private function doacao(float $valorDecimal = 100.0): Donation
    {
        return new Donation(array(
            'amount' => new Money((int) round($valorDecimal * 100), 'BRL'),
            'formId' => 1,
            'campaignId' => 1,
            'gatewayId' => 'test',
            'donorId' => 1,
            'firstName' => 'Test',
            'lastName' => 'Donor',
            'email' => 'test@example.com',
        ));
    }

    /**
     * Marca o checkbox no POST junto com um nonce valido.
     */
    private function marcarTaxaComNonce(): void
    {
        $_POST['lkn_fee_recovery_enabled'] = 'true';
        $_POST['fee_recovery_enabled_nonce'] = wp_create_nonce('fee_recovery_nonce');
    }

    public function test_soma_taxa_quando_o_doador_marca_com_nonce_valido(): void
    {
        $this->marcarTaxaComNonce();
        $donation = $this->doacao(100.0);

        Fee_Recovery_For_Givewp::change_amount($donation);

        // 100 * 1.02 + 1.99 = 103.99
        $this->assertEqualsWithDelta(103.99, (float) $donation->amount->formatToDecimal(), 0.01);
    }

    public function test_nao_altera_quando_o_doador_nao_marca(): void
    {
        $donation = $this->doacao(100.0);

        Fee_Recovery_For_Givewp::change_amount($donation);

        $this->assertEqualsWithDelta(100.0, (float) $donation->amount->formatToDecimal(), 0.01);
    }

    public function test_nao_altera_sem_nonce_valido(): void
    {
        // POST adulterado: marcou o campo mas nao trouxe nonce.
        $_POST['lkn_fee_recovery_enabled'] = 'true';
        $donation = $this->doacao(100.0);

        Fee_Recovery_For_Givewp::change_amount($donation);

        $this->assertEqualsWithDelta(100.0, (float) $donation->amount->formatToDecimal(), 0.01);
    }

    public function test_nao_altera_com_nonce_invalido(): void
    {
        $_POST['lkn_fee_recovery_enabled'] = 'true';
        $_POST['fee_recovery_enabled_nonce'] = 'nonce-falso';
        $donation = $this->doacao(100.0);

        Fee_Recovery_For_Givewp::change_amount($donation);

        $this->assertEqualsWithDelta(100.0, (float) $donation->amount->formatToDecimal(), 0.01);
    }
}
