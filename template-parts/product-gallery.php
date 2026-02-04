<?php
/**
 * Product gallery.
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

$main_image_id = $product->get_image_id();
$gallery_ids   = $product->get_gallery_image_ids();
?>
<div class="product-detail__media">
	<?php if ( $main_image_id ) : ?>
		<div class="product-gallery__main">
			<?php echo wp_get_attachment_image( $main_image_id, 'large', false, array( 'loading' => 'lazy' ) ); ?>
		</div>
	<?php endif; ?>

	<?php if ( $gallery_ids ) : ?>
		<div class="product-gallery__thumbs">
			<?php foreach ( $gallery_ids as $gallery_id ) : ?>
				<div class="product-gallery__thumb">
					<?php echo wp_get_attachment_image( $gallery_id, 'thumbnail', false, array( 'loading' => 'lazy' ) ); ?>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</div>
