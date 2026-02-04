<?php
/**
 * Checkout rules.
 *
 * @package SKT_OD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get cart total for checkout rules.
 *
 * @return float
 */
function skt_od_get_cart_total() {
	if ( ! WC()->cart ) {
		return 0.0;
	}

	return (float) WC()->cart->get_total( 'edit' );
}

/**
 * Filter COD availability based on order total.
 *
 * @param array $gateways Payment gateways.
 * @return array
 */
function skt_od_filter_cod_gateway( $gateways ) {
	if ( ! is_checkout() || ! WC()->cart ) {
		return $gateways;
	}

	$total = skt_od_get_cart_total();

	if ( $total < 399 || $total > 3000 ) {
		unset( $gateways['cod'] );
	}

	return $gateways;
}
add_filter( 'woocommerce_available_payment_gateways', 'skt_od_filter_cod_gateway', 20 );

/**
 * Apply COD fee and prepaid discount.
 *
 * @param WC_Cart $cart Cart object.
 */
function skt_od_apply_checkout_fees( $cart ) {
	if ( is_admin() && ! defined( 'DOING_AJAX' ) ) {
		return;
	}

	if ( ! WC()->session || ! WC()->cart ) {
		return;
	}

	$total          = skt_od_get_cart_total();
	$chosen_method  = WC()->session->get( 'chosen_payment_method' );
	$cod_is_allowed = ( $total >= 399 && $total <= 3000 );

	if ( 'cod' === $chosen_method && $cod_is_allowed ) {
		$cart->add_fee( __( 'Cash on Delivery fee', 'skt-od' ), 40, false );
		return;
	}

	if ( $total >= 1500 ) {
		$discount = round( $total * 0.10, wc_get_price_decimals() );
		$cart->add_fee( __( 'Prepaid discount (10%)', 'skt-od' ), -$discount, false );
	}
}
add_action( 'woocommerce_cart_calculate_fees', 'skt_od_apply_checkout_fees' );

/**
 * Enforce flat shipping and remove free shipping.
 *
 * @param array $rates Shipping rates.
 * @return array
 */
function skt_od_flat_rate_shipping( $rates ) {
	foreach ( $rates as $rate_id => $rate ) {
		if ( 'free_shipping' === $rate->method_id ) {
			unset( $rates[ $rate_id ] );
			continue;
		}

		$rate->set_cost( 59 );
		$rate->set_taxes( array() );
	}

	return $rates;
}
add_filter( 'woocommerce_package_rates', 'skt_od_flat_rate_shipping', 20 );
