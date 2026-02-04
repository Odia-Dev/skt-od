<?php
/**
 * Front page template.
 *
 * @package SKT_OD
 */

get_header();
?>
<section class="hero">
	<div class="container">
		<h1 class="hero__title"><?php esc_html_e( 'Premium essentials for modern living.', 'skt-od' ); ?></h1>
		<p class="hero__subtitle"><?php esc_html_e( 'Minimal design. Maximum performance. Crafted for conversion.', 'skt-od' ); ?></p>
		<a class="button" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">
			<?php esc_html_e( 'Shop the collection', 'skt-od' ); ?>
		</a>
	</div>
</section>

<section class="section">
	<div class="container">
		<h2><?php esc_html_e( 'Featured products', 'skt-od' ); ?></h2>
		<div class="product-grid">
			<?php
			$featured_query = new WP_Query(
				array(
					'post_type'      => 'product',
					'posts_per_page' => 4,
					'tax_query'      => array(
						array(
							'taxonomy' => 'product_visibility',
							'field'    => 'name',
							'terms'    => 'featured',
						),
					),
				)
			);
			if ( $featured_query->have_posts() ) :
				while ( $featured_query->have_posts() ) :
					$featured_query->the_post();
					global $product;
					?>
					<article <?php post_class( 'product-card' ); ?>>
						<a href="<?php the_permalink(); ?>">
							<?php echo wp_get_attachment_image( get_post_thumbnail_id(), 'medium', false, array( 'loading' => 'lazy' ) ); ?>
							<h3><?php the_title(); ?></h3>
						</a>
						<span class="product-card__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
						<a class="button" href="<?php echo esc_url( $product->add_to_cart_url() ); ?>">
							<?php esc_html_e( 'Add to cart', 'skt-od' ); ?>
						</a>
					</article>
				<?php endwhile; ?>
				<?php wp_reset_postdata(); ?>
			<?php else : ?>
				<p><?php esc_html_e( 'No featured products available yet.', 'skt-od' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>
<?php
get_footer();
