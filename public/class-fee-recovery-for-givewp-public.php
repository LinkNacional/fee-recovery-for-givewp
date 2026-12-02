<?php

/**
 * The public-facing functionality of the plugin.
 *
 * @see       https://www.linknacional.com
 * @since      1.0.0
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the public-facing stylesheet and JavaScript.
 *
 * @author     Link Nacional <contato@seenacional.com>
 */
final class Fee_Recovery_For_Givewp_Public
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
     * @param string $plugin_name the name of the plugin
     * @param string $version     the version of this plugin
     */
    public function __construct($plugin_name, $version)
    {
        $this->plugin_name = $plugin_name;
        $this->version = $version;

        // add_action('give_fields_before_donation_levels', array($this, 'load_page'), 10, 2); // Give\Framework\FieldsAPI\Group and form_id
        add_action('give_after_donation_levels', array($this, 'load_page'), 10, 2); // form_id and array with form args

        // Documento do iframe da Form 3.0 (rota donation-form-view).
        add_action('givewp_donation_form_enqueue_scripts', array($this, 'enqueue_new_form_script'));
    }

    /**
     * Register the stylesheets for the public-facing side of the site.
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
        wp_register_style($this->plugin_name, plugin_dir_url(__FILE__) . 'css/fee-recovery-for-givewp-public.css', array(), $this->version, 'all');

        $enabledFee = give_get_option('lkn_fee_recovery_setting_field', 'disabled');

        if ('global' === $enabledFee) {
            wp_enqueue_style($this->plugin_name);
        }
    }

    /**
     * Register the JavaScript for the public-facing side of the site.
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

        if (is_singular('give_forms')) {

            $enabledFeeNewForm = give_get_option('lkn_fee_recovery_vfb', 'disabled');
            $enabledFeeLegacyForm = give_get_option('lkn_fee_recovery_vfb_legacy', 'enabled');


            wp_register_script($this->plugin_name, plugin_dir_url(__FILE__) . 'js/fee-recovery-for-givewp-public.js', array('jquery'), $this->version, false);

            $feeValue = (float) give_get_option('lkn_fee_recovery_setting_field_fixed', 0);
            $feeValuePercent = (float) give_get_option('lkn_fee_recovery_setting_field_percent', 0) / 100;

            wp_localize_script(
                $this->plugin_name,
                'lknRecoveryFeeGlobals',
                array(
                    'css_path' => plugin_dir_url(__FILE__) . 'css/fee-recovery-for-givewp-public.css',
                    'currency' => give_get_currency(),
                    'decimal_separator' => give_get_price_decimal_separator(),
                    'thousand_separator' => give_get_price_thousand_separator(),
                    'decimal_qtd' => give_get_price_decimals(),
                    'feeValue' => $feeValue,
                    'feeValuePercent' => $feeValuePercent,
                    'currency_symbol' => give_currency_symbol(give_get_currency())
                )
            );

            $enabledFee = give_get_option('lkn_fee_recovery_setting_field', 'disabled');

            // Tambem enfileirado no hook da rota do iframe da Form 3.0 (ver
            // enqueue_new_form_script). Aqui cobre o formulario renderizado
            // inline, sem iframe.
            $this->enqueue_new_form_script();

            if ('global' === $enabledFee) {
                $form_id = get_the_ID();
                $is_legacy_form = give_get_meta($form_id, '_give_form_template', 'newForm');

                if (('legacy' === $is_legacy_form || 'sequoia' === $is_legacy_form) && $enabledFeeLegacyForm === 'enabled') {
                    wp_enqueue_script($this->plugin_name);
                } elseif ('legacy' !== $is_legacy_form && 'sequoia' !== $is_legacy_form && $enabledFeeNewForm === 'enabled') {
                    wp_enqueue_script($this->plugin_name);
                }
            }


        }
    }

    /**
     * Enfileira o JS da Form 3.0 e entrega as variaveis que ele usa.
     *
     * A Form 3.0 roda dentro de um iframe servido pela rota
     * givewp-route=donation-form-view, onde is_singular('give_forms') eh falso e
     * o hook wp_enqueue_scripts nao enxerga o documento. O Give dispara
     * givewp_donation_form_enqueue_scripts dentro da renderizacao desse iframe,
     * que eh o ponto correto.
     *
     * @since 1.0.1
     */
    public function enqueue_new_form_script(): void
    {
        if ('disabled' === give_get_option('lkn_fee_recovery_vfb', 'disabled')) {
            return;
        }

        wp_enqueue_script(
            'lkn-fee-recovery-new-form',
            plugin_dir_url(__FILE__) . 'js/fee-recovery-for-givewp-new-form.js',
            array(),
            $this->version,
            true
        );

        wp_localize_script('lkn-fee-recovery-new-form', 'varsPhp', array(
            'description' => give_get_option('lkn_fee_recovery_setting_field_description', __('Cover the payment fee?', 'fee-recovery-for-givewp')),
            'feeValue' => (float) give_get_option('lkn_fee_recovery_setting_field_fixed', 0),
            'feeValuePercent' => (float) give_get_option('lkn_fee_recovery_setting_field_percent', 0) / 100,
            'enabledFee' => give_get_option('lkn_fee_recovery_vfb', 'disabled'),
            'currency' => give_currency_symbol(give_get_currency()),
        ));
    }

    /**
     * Load the global HTML template checkbox
     *
     * @since 1.0.0
     *
     * @param  string $form_id
     * @param  array  $args
     *
     * @return void
     */
    public function load_page($form_id, $args): void
    {
        $enabledFee = give_get_option('lkn_fee_recovery_setting_field', 'disabled');
        $enabledFeeMeta = apply_filters('fee_recovery_load_page_enabled', $enabledFee, $form_id);
        $enabledFeeLegacyForm = give_get_option('lkn_fee_recovery_vfb_legacy', 'enabled');

        if ('global' === $enabledFee && 'global' === $enabledFeeMeta && $enabledFeeLegacyForm === 'enabled') {
            $description = give_get_option('lkn_fee_recovery_setting_field_description', __('Cover the payment fee?', 'fee-recovery-for-givewp'));
            $feeValue = (float) give_get_option('lkn_fee_recovery_setting_field_fixed', 0);
            $feeValuePercent = (float) give_get_option('lkn_fee_recovery_setting_field_percent', 0) / 100;

            load_template(
                plugin_dir_path(__FILE__) . 'partials/fee-recovery-for-givewp-public-display.php',
                true,
                array(
                    'description' => $description,
                    'feeValue' => $feeValue,
                    'feeValuePercent' => $feeValuePercent,
                    'feeEnabled' => $enabledFee,
                )
            );
        }
    }
}
