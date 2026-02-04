<?php
/**
 * Thank you page template.
 *
 * @package SKT_OD
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="section">
	<div class="container">
		<div class="card">
			<h1><?php esc_html_e( 'Thank you for your order!', 'skt-od' ); ?></h1>
			<?php if ( $order ) : ?>
				<p><?php esc_html_e( 'Your order details are below.', 'skt-od' ); ?></p>
				<ul>
					<li><?php printf( esc_html__( 'Order number: %s', 'skt-od' ), esc_html( $order->get_order_number() ) ); ?></li>
					<li><?php printf( esc_html__( 'Date: %s', 'skt-od' ), esc_html( wc_format_datetime( $order->get_date_created() ) ) ); ?></li>
					<li><?php printf( esc_html__( 'Total: %s', 'skt-od' ), wp_kses_post( $order->get_formatted_order_total() ) ); ?></li>
				</ul>
			<?php else : ?>
				<p><?php esc_html_e( 'We are processing your order.', 'skt-od' ); ?></p>
			<?php endif; ?>
			<a class="button" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">
				<?php esc_html_e( 'Continue shopping', 'skt-od' ); ?>
			</a>
		</div>
	</div>
</section>
