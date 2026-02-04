<?php
/**
 * Single product template.
 *
 * @package SKT_OD
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );
?>
<section class="section">
	<div class="container">
		<?php while ( have_posts() ) : ?>
			<?php the_post(); ?>
			<?php global $product; ?>
			<article <?php wc_product_class( 'product-detail' ); ?>>
				<?php get_template_part( 'template-parts/product', 'gallery' ); ?>
				<div class="product-detail__summary">
					<h1><?php the_title(); ?></h1>
					<p class="product-card__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></p>
					<?php woocommerce_template_single_excerpt(); ?>
					<?php woocommerce_template_single_add_to_cart(); ?>
					<?php get_template_part( 'template-parts/trust', 'badges' ); ?>
					<div class="card">
						<h2><?php esc_html_e( 'Product details', 'skt-od' ); ?></h2>
						<?php woocommerce_output_product_data_tabs(); ?>
					</div>
				</div>
			</article>

			<section class="section">
				<h2><?php esc_html_e( 'You may also like', 'skt-od' ); ?></h2>
				<?php woocommerce_upsell_display( 4, 4 ); ?>
				<?php woocommerce_cross_sell_display( 4, 4 ); ?>
			</section>
			<?php get_template_part( 'template-parts/sticky', 'add-to-cart' ); ?>
		<?php endwhile; ?>
	</div>
</section>
<?php
get_footer( 'shop' );
