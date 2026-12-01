<?php

/**
 * Card lateral e cards de destaque da tela de configuração do Fee Recovery.
 *
 * Adaptado do admin do Payment Gateway Pix for GiveWP: card escuro com logo,
 * versão, links e contatos; avisos de recursos em cards verdes; e card
 * promocional roxo. As URLs e os textos são os do Fee Recovery.
 *
 * @package    Fee_Recovery_For_Givewp
 * @subpackage Fee_Recovery_For_Givewp/admin/partials
 */

if (! defined('ABSPATH')) {
    exit;
}

$plugin_url = defined('FEE_RECOVERY_FOR_GIVEWP_URL')
    ? FEE_RECOVERY_FOR_GIVEWP_URL
    : plugin_dir_url(dirname(__DIR__));

$version = 'Fee Recovery v' . (defined('FEE_RECOVERY_FOR_GIVEWP_VERSION') ? FEE_RECOVERY_FOR_GIVEWP_VERSION : '');

if (defined('LKN_FEE_RECOVERY_PRO_VERSION')) {
    $version .= ' | PRO v' . constant('LKN_FEE_RECOVERY_PRO_VERSION');
}

if (defined('GIVE_VERSION')) {
    $version .= ' | GiveWP v' . GIVE_VERSION;
}

$feature_messages = array(
    array(
        'strong' => __('NOVO:', 'fee-recovery-for-givewp'),
        'text'   => __('Taxa por formulário e por método de pagamento, exclusivo da versão PRO.', 'fee-recovery-for-givewp'),
    ),
    array(
        'strong' => __('NOVO:', 'fee-recovery-for-givewp'),
        'text'   => __('Compatível com o novo formulário de doação 3.0 do GiveWP.', 'fee-recovery-for-givewp'),
    ),
    array(
        'strong' => __('ATUALIZADO:', 'fee-recovery-for-givewp'),
        'text'   => __('Cálculo da taxa corrigido nos formulários legacy, com suporte a valores decimais e qualquer moeda.', 'fee-recovery-for-givewp'),
    ),
);
?>
<div class="lkn-fee-card-container">
    <div id="lknFeeSideCard">
        <div class="lkn-fee-card-logo-row">
            <div class="lkn-fee-card-logo-wrap">
                <img src="<?php echo esc_url($plugin_url . 'admin/images/linkNacionalLogo.webp'); ?>"
                     alt="<?php echo esc_attr__('Link Nacional', 'fee-recovery-for-givewp'); ?>"
                     class="lkn-fee-card-logo">
            </div>
            <p class="lkn-fee-card-version"><?php echo esc_html($version); ?></p>
        </div>

        <div class="lkn-fee-card-links">
            <div class="lkn-fee-link-column">
                <a target="_blank" rel="noopener noreferrer" href="https://www.linknacional.com.br/wordpress/givewp/?utm=plugin">
                    <b class="lkn-fee-bullet">•</b> <?php echo esc_html__('Documentação', 'fee-recovery-for-givewp'); ?>
                </a>
                <a target="_blank" rel="noopener noreferrer" href="https://www.linknacional.com.br/wordpress/">
                    <b class="lkn-fee-bullet">•</b> <?php echo esc_html__('Hospedagem', 'fee-recovery-for-givewp'); ?>
                </a>
            </div>
            <div class="lkn-fee-link-column">
                <a target="_blank" rel="noopener noreferrer" href="https://www.linknacional.com.br/wordpress/plugins/">
                    <b class="lkn-fee-bullet">•</b> <?php echo esc_html__('Plugins WP', 'fee-recovery-for-givewp'); ?>
                </a>
                <a target="_blank" rel="noopener noreferrer" href="https://www.linknacional.com.br/wordpress/suporte/">
                    <b class="lkn-fee-bullet">•</b> <?php echo esc_html__('Suporte WP', 'fee-recovery-for-givewp'); ?>
                </a>
            </div>
        </div>

        <div class="lkn-fee-card-footer">
            <a target="_blank" rel="noopener noreferrer"
               href="https://wordpress.org/plugins/fee-recovery-for-givewp/#reviews"
               class="lkn-fee-stars-link">
                <span><?php echo esc_html__('Avaliar o plugin', 'fee-recovery-for-givewp'); ?></span>
                <span class="lkn-fee-stars">
                    <span class="dashicons dashicons-star-filled lkn-fee-star"></span>
                    <span class="dashicons dashicons-star-filled lkn-fee-star"></span>
                    <span class="dashicons dashicons-star-filled lkn-fee-star"></span>
                    <span class="dashicons dashicons-star-filled lkn-fee-star"></span>
                    <span class="dashicons dashicons-star-filled lkn-fee-star"></span>
                </span>
            </a>

            <div class="lkn-fee-contact-links">
                <a href="https://www.linknacional.com.br/assets/whatsapp-grupo-wordpress" target="_blank" rel="noopener noreferrer">
                    <img src="<?php echo esc_url($plugin_url . 'admin/images/whatsapp-icon.svg'); ?>"
                         alt="WhatsApp" class="lkn-fee-contact-icon">
                </a>
                <a href="https://t.me/wpprobr" target="_blank" rel="noopener noreferrer">
                    <img src="<?php echo esc_url($plugin_url . 'admin/images/telegram-icon.svg'); ?>"
                         alt="Telegram" class="lkn-fee-contact-icon">
                </a>
            </div>
        </div>
    </div>

    <?php foreach ($feature_messages as $message) : ?>
        <div class="lkn-fee-feature-message">
            <span class="lkn-fee-feature-icon" aria-hidden="true">✔️</span>
            <div class="lkn-fee-feature-text-container">
                <span class="lkn-fee-feature-text-line">
                    <strong><?php echo esc_html($message['strong']); ?></strong>
                    <?php echo esc_html($message['text']); ?>
                </span>
            </div>
        </div>
    <?php endforeach; ?>

    <div class="lkn-fee-promo-card">
        <div class="lkn-fee-promo-decor" aria-hidden="true"></div>
        <div class="lkn-fee-promo-content">
            <h3 class="lkn-fee-promo-title"><?php echo esc_html__('Turbine o GiveWP com Plugins', 'fee-recovery-for-givewp'); ?></h3>
            <hr class="lkn-fee-promo-divider">
            <p class="lkn-fee-promo-description">
                <?php echo esc_html__('Leve suas doações para o próximo nível com soluções completas. Aceite PagSeguro, Mercado Pago, Criptomoedas e PIX. Ofereça suporte a multimoedas e muito mais, tudo integrado diretamente ao seu WordPress!', 'fee-recovery-for-givewp'); ?>
            </p>
            <div class="lkn-fee-promo-buttons">
                <a class="lkn-fee-promo-button lkn-fee-promo-button-install"
                   href="https://www.linknacional.com.br/wordpress/"
                   target="_blank" rel="noopener noreferrer">
                    <?php echo esc_html__('Suporte', 'fee-recovery-for-givewp'); ?>
                </a>
                <a class="lkn-fee-promo-button lkn-fee-promo-button-learn"
                   href="https://www.linknacional.com.br/wordpress/givewp/"
                   target="_blank" rel="noopener noreferrer">
                    <?php echo esc_html__('Saiba mais', 'fee-recovery-for-givewp'); ?>
                </a>
            </div>
        </div>
    </div>
</div>
