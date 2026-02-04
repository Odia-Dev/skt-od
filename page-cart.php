<?php
/**
 * Cart page template.
 *
 * @package SKT_OD
 */

get_header();
?>
<section class="section">
	<div class="container">
		<h1><?php the_title(); ?></h1>
		<div class="card">
			<?php echo do_shortcode( '[woocommerce_cart]' ); ?>
		</div>
	</div>
</section>
<?php
get_footer();
