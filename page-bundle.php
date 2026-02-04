<?php
/**
 * Template Name: Bundle Products
 *
 * @package SKT_OD
 */

get_header();
?>
<section class="section">
	<div class="container">
		<h1><?php the_title(); ?></h1>
		<p class="hero__subtitle"><?php esc_html_e( 'Save more with curated bundles and checkout instantly.', 'skt-od' ); ?></p>
		<div class="product-grid">
			<?php
			$bundle_query = new WP_Query(
				array(
					'post_type'      => 'product',
					'posts_per_page' => 6,
					'tax_query'      => array(
						array(
							'taxonomy' => 'product_cat',
							'field'    => 'slug',
							'terms'    => 'bundles',
						),
					),
				)
			);
			if ( $bundle_query->have_posts() ) :
				while ( $bundle_query->have_posts() ) :
					$bundle_query->the_post();
					global $product;
					$regular_price = $product->get_regular_price();
					$current_price = $product->get_price();
					$savings       = $regular_price && $current_price ? ( (float) $regular_price - (float) $current_price ) : 0;
					?>
					<article <?php post_class( 'product-card' ); ?>>
						<a href="<?php the_permalink(); ?>">
							<?php echo wp_get_attachment_image( get_post_thumbnail_id(), 'medium', false, array( 'loading' => 'lazy' ) ); ?>
							<h3><?php the_title(); ?></h3>
						</a>
						<div class="bundle-highlight">
							<span class="product-card__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
							<?php if ( $savings > 0 ) : ?>
								<p><?php printf( esc_html__( 'Save ₹%s today', 'skt-od' ), esc_html( wc_format_decimal( $savings ) ) ); ?></p>
							<?php endif; ?>
						</div>
						<a class="button" href="<?php echo esc_url( $product->add_to_cart_url() ); ?>">
							<?php esc_html_e( 'One-click add to cart', 'skt-od' ); ?>
						</a>
						<a class="button" href="<?php echo esc_url( add_query_arg( 'add-to-cart', $product->get_id(), wc_get_checkout_url() ) ); ?>">
							<?php esc_html_e( 'Buy now', 'skt-od' ); ?>
						</a>
					</article>
				<?php endwhile; ?>
				<?php wp_reset_postdata(); ?>
			<?php else : ?>
				<p><?php esc_html_e( 'No bundles found yet.', 'skt-od' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>
<?php
get_footer();
