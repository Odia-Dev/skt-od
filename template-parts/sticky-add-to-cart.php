<?php
/**
 * Sticky add to cart bar.
 *
 * @package SKT_OD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $product;

if ( ! $product ) {
	return;
}
?>
<div class="sticky-add-to-cart" role="region" aria-label="<?php esc_attr_e( 'Sticky add to cart', 'skt-od' ); ?>">
	<div>
		<strong><?php echo esc_html( $product->get_name() ); ?></strong>
		<span class="product-card__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
	</div>
	<a class="button" href="<?php echo esc_url( $product->add_to_cart_url() ); ?>" data-quantity="1">
		<?php esc_html_e( 'Add to cart', 'skt-od' ); ?>
	</a>
</div>
