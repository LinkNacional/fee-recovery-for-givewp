<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @see       https://www.linknacional.com
 * @since      1.0.0
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @author     Link Nacional <contato@seenacional.com>
 */
final class Fee_Recovery_For_Givewp_Admin
{
    /**
     * The ID of this plugin.
     *
     * @since    1.0.0
     *
     * @var string the ID of this plugin
     */
    private $plugin_name;

    /**
     * The version of this plugin.
     *
     * @since    1.0.0
     *
     * @var string the current version of this plugin
     */
    private $version;

    /**
     * Initialize the class and set its properties.
     *
     * @since    1.0.0
     *
     * @param string $plugin_name the name of this plugin
     * @param string $version     the version of this plugin
     */
    public function __construct($plugin_name, $version)
    {
        $this->plugin_name = $plugin_name;
        $this->version = $version;

        add_filter('give_get_sections_general', array($this, 'add_new_setting_section'));
        add_filter('give_get_settings_general', array($this, 'add_settings_into_section'));
    }

    /**
     * Versao do asset para cache-busting.
     *
     * A versao do plugin so muda em release, entao editar apenas o CSS/JS
     * deixava o navegador servindo o arquivo antigo (o ?ver continuava igual).
     * Usar o filemtime garante que qualquer alteracao chegue na hora.
     *
     * @since 1.3.2
     * @param string $relative_path Caminho do asset relativo ao diretorio admin.
     * @return string
     */
    private function asset_version(string $relative_path): string
    {
        $file = plugin_dir_path(__FILE__) . ltrim($relative_path, '/');

        if (is_readable($file)) {
            return $this->version . '.' . filemtime($file);
        }

        return $this->version;
    }

    /**
     * Register the stylesheets for the admin area.
     *
     * @since    1.0.0
     */
    public function enqueue_styles(): void
    {
        /*
         * This function is provided for demonstration purposes only.
         *
         * An instance of this class should be passed to the run() function
         * defined in Fee_Recovery_For_Givewp_Loader as all of the hooks are defined
         * in that particular class.
         *
         * The Fee_Recovery_For_Givewp_Loader will then create the relationship
         * between the defined hooks and the functions defined in this
         * class.
         */

        if (! $this->is_fee_recovery_settings_page()) {
            return;
        }

        wp_enqueue_style($this->plugin_name, plugin_dir_url(__FILE__) . 'css/fee-recovery-for-givewp-admin.css', array(), $this->asset_version('css/fee-recovery-for-givewp-admin.css'), 'all');
    }

    /**
     * Register the JavaScript for the admin area.
     *
     * @since    1.0.0
     */
    public function enqueue_scripts(): void
    {
        /*
         * This function is provided for demonstration purposes only.
         *
         * An instance of this class should be passed to the run() function
         * defined in Fee_Recovery_For_Givewp_Loader as all of the hooks are defined
         * in that particular class.
         *
         * The Fee_Recovery_For_Givewp_Loader will then create the relationship
         * between the defined hooks and the functions defined in this
         * class.
         */

        if (! $this->is_fee_recovery_settings_page()) {
            return;
        }

        wp_enqueue_script($this->plugin_name, plugin_dir_url(__FILE__) . 'js/fee-recovery-for-givewp-admin.js', array('jquery'), $this->asset_version('js/fee-recovery-for-givewp-admin.js'), true);
        wp_localize_script($this->plugin_name, 'lknRecoveryFeeAdmin', array(
            'notice' => esc_html__('Get new features with', 'fee-recovery-for-givewp'),
            'sidebarCard' => $this->get_sidebar_card_html(),
        ));
    }

    /**
     * Add new section into GiveWP admin page
     *
     * @since 1.0.0
     *
     * @param  array $sections
     *
     * @return array
     */
    public function add_new_setting_section($sections): array
    {
        $sections['lkn-fee-recovery'] = __('Fee recovery', 'fee-recovery-for-givewp');

        return $sections;
    }

    /**
     * Add new setting into GiveWP admin section
     *
     * @since 1.0.0
     *
     * @param  array $settings
     *
     * @return array
     */
    public function add_settings_into_section($settings): array
    {
        $currentSection = give_get_current_setting_section();

        if ('lkn-fee-recovery' === $currentSection) {
            $pluginEnabled = give_get_option('lkn_fee_recovery_setting_field', 'disabled');

            $settings[] = array(
                'type' => 'title',
                'id' => 'lkn_fee_recovery',
            );

            $settings[] = array(
                'name' => __('Fee recovery', 'fee-recovery-for-givewp'),
                'id' => 'lkn_fee_recovery_setting_field',
                'attributes' => array(
                    'block_title' => __('Recovery mode', 'fee-recovery-for-givewp'),
                    'block_sub_title' => __('Choose how the fee option will be offered to donors.', 'fee-recovery-for-givewp'),
                    'block_description' => __('Global applies the fee to every donation form. The options by payment method and by form require the PRO version.', 'fee-recovery-for-givewp'),
                ),
                'desc' => __('Enable or disable the option to add the payment fee amount for the donor.', 'fee-recovery-for-givewp'),
                'type' => 'radio',
                'default' => 'disabled',
                'options' => array(
                    'global' => __('Global', 'fee-recovery-for-givewp'),
                    'gateway' => __('By payment method', 'fee-recovery-for-givewp'),
                    'form' => __('By form', 'fee-recovery-for-givewp'),
                    'disabled' => __('Disable', 'fee-recovery-for-givewp'),
                ),
            );

            $settings = apply_filters('fee_recovery_for_givewp_settings_menu', $settings);

            if ('global' === $pluginEnabled) {
                $settings[] = array(
                    'name' => __('Fixed fee', 'fee-recovery-for-givewp'),
                    'id' => 'lkn_fee_recovery_setting_field_fixed',
                    'attributes' => array(
                        'block_title' => __('Fixed amount', 'fee-recovery-for-givewp'),
                        'block_sub_title' => __('Amount in the store currency, for example 1.99.', 'fee-recovery-for-givewp'),
                        'block_description' => __('Use a dot (.) for decimals. Set to 0 to disable the fixed fee.', 'fee-recovery-for-givewp'),
                    ),
                    'desc' => __('Fixed fee to be added per donation.', 'fee-recovery-for-givewp'),
                    'type' => 'number',
                    'default' => 0,
                );

                $settings[] = array(
                    'name' => __('Percentage fee', 'fee-recovery-for-givewp'),
                    'id' => 'lkn_fee_recovery_setting_field_percent',
                    'attributes' => array(
                        'block_title' => __('Percentage', 'fee-recovery-for-givewp'),
                        'block_sub_title' => __('Percentage applied over the donation amount, for example 2.', 'fee-recovery-for-givewp'),
                        'block_description' => __('Use a dot (.) for decimals. Set to 0 to disable the percentage fee.', 'fee-recovery-for-givewp'),
                    ),
                    'desc' => __('Percentage fee to be added per donation.', 'fee-recovery-for-givewp'),
                    'type' => 'number',
                    'default' => 0,
                );
            }

            $settings[] = array(
                'name' => __('Rate field description', 'fee-recovery-for-givewp'),
                'id' => 'lkn_fee_recovery_setting_field_description',
                'attributes' => array(
                    'block_title' => __('Field text', 'fee-recovery-for-givewp'),
                    'block_sub_title' => __('Use ## where the fee amount should appear.', 'fee-recovery-for-givewp'),
                    'block_description' => __('Example: Cover the payment fee of ##. The donor sees this text on the donation form.', 'fee-recovery-for-givewp'),
                ),
                'desc' => __('This description appears on the donation form, use "##" to add the fee amount.', 'fee-recovery-for-givewp'),
                'type' => 'text',
                'default' => __('Cover the payment fee?', 'fee-recovery-for-givewp'),
            );
            $settings[] = array(
                'type' => 'title',
                'id' => 'lkn_fee_recovery',
            );
            $settings[] = array(
                'name' => __('Visual Form Builder', 'fee-recovery-for-givewp'),
                'id' => 'lkn_fee_recovery_vfb',
                'attributes' => array(
                    'block_title' => __('Form 3.0', 'fee-recovery-for-givewp'),
                    'block_sub_title' => __('Applies to the new donation form (Form 3.0).', 'fee-recovery-for-givewp'),
                    'block_description' => __('The fee is added to the donation total only after the donor opts in.', 'fee-recovery-for-givewp'),
                ),
                'desc' => __('Enable or disable the option to add the payment fee amount to the donation amount in Form 3.0.', 'fee-recovery-for-givewp'),
                'type' => 'radio',
                'default' => 'disabled',
                'options' => array(
                    'enabled' => __('Enabled', 'fee-recovery-for-givewp'),
                    'disabled' => __('Disabled', 'fee-recovery-for-givewp'),
                ),
            );

            $settings[] = array(
                'name' => __('Legacy Form Builder', 'fee-recovery-for-givewp'),
                'id' => 'lkn_fee_recovery_vfb_legacy',
                'attributes' => array(
                    'block_title' => __('Legacy form', 'fee-recovery-for-givewp'),
                    'block_sub_title' => __('Applies to the legacy donation form.', 'fee-recovery-for-givewp'),
                    'block_description' => __('Does not affect Form 3.0 forms. Disable it if your site only uses the new form.', 'fee-recovery-for-givewp'),
                ),
                'desc' => __('Enable or disable the option to add the payment fee amount to the donation amount in Legacy Form.', 'fee-recovery-for-givewp'),
                'type' => 'radio',
                'default' => 'enabled',
                'options' => array(
                    'enabled' => __('Enabled', 'fee-recovery-for-givewp'),
                    'disabled' => __('Disabled', 'fee-recovery-for-givewp'),
                ),
            );

            $settings[] = array(
                'id' => 'lkn_fee_recovery',
                'type' => 'sectionend',
            );
        }

        return $settings;
    }

    /**
     * A tela de configuracao do Fee Recovery (aba General, secao lkn-fee-recovery).
     */
    private function is_fee_recovery_settings_page(): bool
    {
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- leitura read-only para decidir enqueue.
        $page = isset($_GET['page']) ? sanitize_key(wp_unslash($_GET['page'])) : '';
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- idem acima.
        $section = isset($_GET['section']) ? sanitize_key(wp_unslash($_GET['section'])) : '';

        return 'give-settings' === $page && 'lkn-fee-recovery' === $section;
    }

    /**
     * HTML do card lateral, enviado ao JS via wp_localize_script.
     */
    private function get_sidebar_card_html(): string
    {
        ob_start();
        include plugin_dir_path(__FILE__) . 'partials/fee-recovery-for-givewp-admin-sidebar-card.php';

        return (string) ob_get_clean();
    }
}
