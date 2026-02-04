<?php
/**
 * Footer.
 *
 * @package SKT_OD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
</main>
<footer class="site-footer" role="contentinfo">
	<div class="container footer-grid">
		<div>
			<h3><?php esc_html_e( 'About', 'skt-od' ); ?></h3>
			<p><?php esc_html_e( 'Crafted for premium commerce experiences with a focus on clarity and conversion.', 'skt-od' ); ?></p>
		</div>
		<div>
			<h3><?php esc_html_e( 'Shop', 'skt-od' ); ?></h3>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'footer-nav',
					'fallback_cb'    => false,
				)
			);
			?>
		</div>
		<div>
			<h3><?php esc_html_e( 'Need help?', 'skt-od' ); ?></h3>
			<p><?php esc_html_e( 'Email support@skt-od.com', 'skt-od' ); ?></p>
			<p><?php esc_html_e( 'Mon-Sat, 9 AM - 7 PM', 'skt-od' ); ?></p>
		</div>
		<?php if ( is_active_sidebar( 'footer-widgets' ) ) : ?>
			<div>
				<?php dynamic_sidebar( 'footer-widgets' ); ?>
			</div>
		<?php endif; ?>
	</div>
	<div class="container">
		<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></p>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
