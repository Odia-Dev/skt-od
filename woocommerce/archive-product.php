<?php
/**
 * Product archive template.
 *
 * @package SKT_OD
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );
?>
<section class="section">
	<div class="container">
		<header class="hero">
			<h1 class="hero__title"><?php woocommerce_page_title(); ?></h1>
			<?php do_action( 'woocommerce_archive_description' ); ?>
		</header>

		<?php if ( woocommerce_product_loop() ) : ?>
			<?php do_action( 'woocommerce_before_shop_loop' ); ?>
			<div class="product-grid">
				<?php while ( have_posts() ) : ?>
					<?php the_post(); ?>
					<?php global $product; ?>
					<article <?php wc_product_class( 'product-card' ); ?>>
						<a href="<?php the_permalink(); ?>">
							<?php echo wp_get_attachment_image( get_post_thumbnail_id(), 'medium', false, array( 'loading' => 'lazy' ) ); ?>
							<h2><?php the_title(); ?></h2>
						</a>
						<span class="product-card__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
						<a class="button" href="<?php echo esc_url( $product->add_to_cart_url() ); ?>">
							<?php esc_html_e( 'Add to cart', 'skt-od' ); ?>
						</a>
					</article>
				<?php endwhile; ?>
			</div>
			<?php do_action( 'woocommerce_after_shop_loop' ); ?>
		<?php else : ?>
			<?php do_action( 'woocommerce_no_products_found' ); ?>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer( 'shop' );
