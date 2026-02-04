<?php
/**
 * Theme functions.
 *
 * @package SKT_OD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'skt_od_theme_setup' ) ) {
	/**
	 * Register theme supports and menus.
	 */
	function skt_od_theme_setup() {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'custom-logo', array( 'height' => 40, 'width' => 160, 'flex-width' => true ) );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
		add_theme_support( 'woocommerce' );
		add_theme_support( 'wc-product-gallery-zoom' );
		add_theme_support( 'wc-product-gallery-lightbox' );
		add_theme_support( 'wc-product-gallery-slider' );

		register_nav_menus(
			array(
				'primary' => __( 'Primary Menu', 'skt-od' ),
				'footer'  => __( 'Footer Menu', 'skt-od' ),
			)
		);
	}
}
add_action( 'after_setup_theme', 'skt_od_theme_setup' );

if ( ! function_exists( 'skt_od_enqueue_assets' ) ) {
	/**
	 * Enqueue theme styles and scripts.
	 */
	function skt_od_enqueue_assets() {
		$theme_version = wp_get_theme()->get( 'Version' );
		wp_enqueue_style( 'skt-od-style', get_stylesheet_uri(), array(), $theme_version );
		wp_enqueue_style( 'skt-od-theme', get_template_directory_uri() . '/assets/css/theme.css', array( 'skt-od-style' ), $theme_version );
		wp_enqueue_script( 'skt-od-theme', get_template_directory_uri() . '/assets/js/theme.js', array(), $theme_version, true );
	}
}
add_action( 'wp_enqueue_scripts', 'skt_od_enqueue_assets' );

if ( ! function_exists( 'skt_od_register_sidebars' ) ) {
	/**
	 * Register widget areas.
	 */
	function skt_od_register_sidebars() {
		register_sidebar(
			array(
				'name'          => __( 'Footer Widgets', 'skt-od' ),
				'id'            => 'footer-widgets',
				'before_widget' => '<section class="footer-widget">',
				'after_widget'  => '</section>',
				'before_title'  => '<h3 class="footer-widget__title">',
				'after_title'   => '</h3>',
			)
		);
	}
}
add_action( 'widgets_init', 'skt_od_register_sidebars' );

if ( ! function_exists( 'skt_od_output_product_schema' ) ) {
	/**
	 * Output product schema for single product pages.
	 */
	function skt_od_output_product_schema() {
		if ( ! is_product() ) {
			return;
		}

		$product = wc_get_product( get_the_ID() );
		if ( ! $product ) {
			return;
		}

		$schema = array(
			'@context' => 'https://schema.org',
			'@type'    => 'Product',
			'name'     => $product->get_name(),
			'image'    => wp_get_attachment_url( $product->get_image_id() ),
			'sku'      => $product->get_sku(),
			'offers'   => array(
				'@type'         => 'Offer',
				'price'         => $product->get_price(),
				'priceCurrency' => get_woocommerce_currency(),
				'availability'  => $product->is_in_stock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
				'url'           => get_permalink( $product->get_id() ),
			),
		);

		echo '<script type="application/ld+json">' . wp_json_encode( $schema ) . '</script>';
	}
}
add_action( 'wp_head', 'skt_od_output_product_schema' );

require_once get_template_directory() . '/inc/checkout-rules.php';
