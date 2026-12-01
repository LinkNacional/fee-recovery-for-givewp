<?php

/**
 * Card lateral da tela de configuração do Fee Recovery.
 *
 * Adaptado do card do Payment Gateway Pix for GiveWP (logo, links, avaliação
 * e contatos), com as URLs do Fee Recovery.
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
?>
<div class="lkn-fee-card-container">
    <div id="lknFeeSideCard">
        <div class="lkn-fee-card-logo-row">
            <img src="<?php echo esc_url($plugin_url . 'admin/images/linkNacionalLogo.webp'); ?>"
                 alt="<?php echo esc_attr__('Link Nacional', 'fee-recovery-for-givewp'); ?>"
                 class="lkn-fee-card-logo">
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
</div>
