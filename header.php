<?php
/**
 * Header.
 *
 * @package SKT_OD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main-content"><?php esc_html_e( 'Skip to content', 'skt-od' ); ?></a>
<header class="site-header" role="banner">
	<div class="notice-bar">
		<div class="container notice-bar__inner">
			<span><?php esc_html_e( 'Free returns within 30 days', 'skt-od' ); ?></span>
			<span><?php esc_html_e( 'Fast shipping across India', 'skt-od' ); ?></span>
		</div>
	</div>
	<div class="container site-header__inner">
		<div class="site-logo">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<?php bloginfo( 'name' ); ?>
				</a>
			<?php endif; ?>
		</div>
		<nav class="primary-nav" aria-label="<?php esc_attr_e( 'Primary menu', 'skt-od' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'primary-nav__list',
					'fallback_cb'    => false,
				)
			);
			?>
		</nav>
		<a class="button" href="<?php echo esc_url( wc_get_cart_url() ); ?>">
			<?php esc_html_e( 'Cart', 'skt-od' ); ?>
		</a>
	</div>
</header>
<main id="main-content" class="site-main" role="main">
