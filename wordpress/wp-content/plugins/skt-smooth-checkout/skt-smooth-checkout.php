<?php
/**
 * Plugin Name: SKT Smooth Checkout
 * Description: WooCommerce checkout enhancements for faster completion and better conversion.
 * Version: 1.0.0
 * Author: SKT
 */

if (! defined('ABSPATH')) {
    exit;
}

final class SKT_Smooth_Checkout {
    public function __construct() {
        add_action('plugins_loaded', [$this, 'boot']);
    }

    public function boot() {
        if (! class_exists('WooCommerce')) {
            return;
        }

        add_filter('woocommerce_checkout_registration_required', '__return_false');
        add_filter('woocommerce_enable_order_notes_field', '__return_false');
        add_filter('woocommerce_checkout_fields', [$this, 'customize_checkout_fields']);
        add_action('wp_enqueue_scripts', [$this, 'enqueue_assets']);
        add_action('woocommerce_review_order_before_submit', [$this, 'render_checkout_reassurance']);
        add_action('woocommerce_before_checkout_form', [$this, 'render_feature_highlights'], 9);
        add_action('woocommerce_before_cart', [$this, 'render_free_shipping_notice']);
        add_action('woocommerce_review_order_before_order_total', [$this, 'render_free_shipping_row']);
    }

    public function customize_checkout_fields($fields) {
        if (isset($fields['billing']['billing_company'])) {
            unset($fields['billing']['billing_company']);
        }

        if (isset($fields['billing']['billing_address_2'])) {
            unset($fields['billing']['billing_address_2']);
        }

        $fields['billing']['billing_phone']['required'] = true;
        $fields['billing']['billing_phone']['priority'] = 35;
        $fields['billing']['billing_phone']['placeholder'] = __('Mobile number', 'skt-smooth-checkout');

        $fields['billing']['billing_email']['priority'] = 30;
        $fields['billing']['billing_email']['placeholder'] = __('Email for order updates', 'skt-smooth-checkout');

        $fields['billing']['billing_first_name']['priority'] = 10;
        $fields['billing']['billing_last_name']['priority'] = 20;

        return $fields;
    }

    public function enqueue_assets() {
        if (! is_checkout()) {
            return;
        }

        wp_enqueue_script(
            'skt-smooth-checkout',
            plugin_dir_url(__FILE__) . 'assets/checkout.js',
            ['jquery', 'wc-checkout'],
            '1.0.0',
            true
        );
    }

    public function render_checkout_reassurance() {
        echo '<div class="skt-checkout-trust">';
        echo '<p><strong>' . esc_html__('Secure checkout', 'skt-smooth-checkout') . '</strong></p>';
        echo '<ul>';
        echo '<li>' . esc_html__('256-bit SSL encryption', 'skt-smooth-checkout') . '</li>';
        echo '<li>' . esc_html__('30-day money-back guarantee', 'skt-smooth-checkout') . '</li>';
        echo '<li>' . esc_html__('Fast support response', 'skt-smooth-checkout') . '</li>';
        echo '</ul>';
        echo '</div>';
    }

    public function render_feature_highlights() {
        if (! is_checkout()) {
            return;
        }

        echo '<div class="woocommerce-info">';
        echo esc_html__('Express checkout enabled: fewer fields, faster completion, and instant totals refresh.', 'skt-smooth-checkout');
        echo '</div>';
    }

    public function render_free_shipping_notice() {
        if (! function_exists('WC')) {
            return;
        }

        $threshold = 100;
        $subtotal = (float) WC()->cart->get_displayed_subtotal();

        if ($subtotal >= $threshold) {
            wc_print_notice(__('You unlocked free shipping!', 'skt-smooth-checkout'), 'success');
            return;
        }

        $remaining = wc_price($threshold - $subtotal);
        wc_print_notice(
            sprintf(__('Add %s more to unlock free shipping.', 'skt-smooth-checkout'), $remaining),
            'notice'
        );
    }

    public function render_free_shipping_row() {
        if (! function_exists('WC')) {
            return;
        }

        $threshold = 100;
        $subtotal = (float) WC()->cart->get_displayed_subtotal();
        $remaining = max(0, $threshold - $subtotal);

        echo '<tr class="skt-free-shipping-row"><th>' . esc_html__('Free shipping progress', 'skt-smooth-checkout') . '</th><td>';

        if ($remaining <= 0) {
            echo esc_html__('Unlocked', 'skt-smooth-checkout');
        } else {
            echo wp_kses_post(sprintf(__('Only %s left.', 'skt-smooth-checkout'), wc_price($remaining)));
        }

        echo '</td></tr>';
    }
}

new SKT_Smooth_Checkout();
