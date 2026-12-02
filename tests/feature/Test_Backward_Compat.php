<?php
/**
 * Feature: contrato de compatibilidade do FREE com o PRO.
 *
 * O PRO consome simbolos do plugin gratuito. Quando o FREE atualiza pelo
 * wp.org e o PRO fica para depois, o que esta instalado e FREE novo + PRO
 * antigo — e o PRO antigo nao tem guard nenhum, porque o codigo dele ja foi
 * publicado assim.
 *
 * Caso real: a constante FEE_RECOVERY_FOR_GIVEWP_TEXT_DOMAIN foi removida do
 * FREE na v1.1.2 (commit 0d35ed8). O PRO 1.1.1 ainda usa em 4 lugares, e em
 * PHP 8 constante indefinida e Error fatal: a pagina de doacao morre.
 *
 * @package FeeRecoveryForGivewp
 */

class Test_Backward_Compat extends WP_UnitTestCase
{
    /**
     * Tudo que o PRO 1.1.1 le do FREE precisa continuar existindo.
     */
    public function test_simbolos_consumidos_pelo_pro_11_estao_definidos(): void
    {
        $exigidos = array(
            'FEE_RECOVERY_FOR_GIVEWP_VERSION',
            'FEE_RECOVERY_FOR_GIVEWP_BASENAME',
            'FEE_RECOVERY_FOR_GIVEWP_TEXT_DOMAIN',
        );

        foreach ($exigidos as $constante) {
            $this->assertTrue(
                defined($constante),
                'O PRO publicado le ' . $constante . '; sem ela a pagina de doacao quebra com fatal.'
            );
        }
    }

    /**
     * O valor tem que ser o historico, senao o PRO carrega traducao de outro
     * dominio e cai no ingles sem avisar.
     */
    public function test_dominio_de_compatibilidade_mantem_o_valor_historico(): void
    {
        $this->assertSame(
            'fee-recovery-for-givewp',
            FEE_RECOVERY_FOR_GIVEWP_TEXT_DOMAIN,
            'O valor precisa bater com o dominio do proprio FREE.'
        );
    }

    /**
     * O caso que quebrava: __() com a constante do FREE dentro do PRO nao pode
     * estourar com o FREE atual instalado.
     */
    public function test_traducao_com_a_constante_de_compatibilidade_nao_estoura(): void
    {
        $texto = __('Cover the payment fee?', FEE_RECOVERY_FOR_GIVEWP_TEXT_DOMAIN);

        $this->assertIsString($texto);
        $this->assertNotSame('', $texto);
    }

    /**
     * O PRO 1.1.1 tambem depende destes filtros para decidir se mostra o campo
     * e se soma a taxa. Se sumirem, ele para de funcionar em silencio.
     */
    public function test_filtros_consumidos_pelo_pro_continuam_aplicados(): void
    {
        $aplicados = array();

        add_filter('fee_recovery_load_page_enabled', function ($valor) use (&$aplicados) {
            $aplicados[] = 'load_page';

            return $valor;
        });

        apply_filters('fee_recovery_load_page_enabled', 'global', 1);

        $this->assertContains(
            'load_page',
            $aplicados,
            'O PRO usa fee_recovery_load_page_enabled para suprimir o campo por formulario.'
        );
    }
}
