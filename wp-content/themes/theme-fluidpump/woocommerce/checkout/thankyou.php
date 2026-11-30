<?php
/** Order confirmation template; payment gateways can add their response through WooCommerce hooks. */
defined( 'ABSPATH' ) || exit;
?>
<div class="gracias-page"><div class="container"><section class="gracias-header">
	<div class="gracias-icon" aria-hidden="true"><i class="fas fa-check"></i></div>
	<h1><?php echo $order ? esc_html__( '¡Gracias por tu compra!', 'woocommerce' ) : esc_html__( 'Tu pedido', 'woocommerce' ); ?></h1>
	<?php if ( $order ) : ?>
		<p class="order-num"><?php esc_html_e( 'Pedido', 'woocommerce' ); ?> <strong>#<?php echo esc_html( $order->get_order_number() ); ?></strong><?php if ( $order->get_payment_method_title() ) : ?> · <?php echo esc_html( $order->get_payment_method_title() ); ?><?php endif; ?></p>
	<?php endif; ?>
</section>
	<div class="py-4">
	<?php if ( $order ) : ?>
		<?php wc_get_template( 'checkout/order-received.php', array( 'order' => $order ) ); ?>
		<?php do_action( 'woocommerce_thankyou_' . $order->get_payment_method(), $order->get_id() ); ?>
		<?php do_action( 'woocommerce_thankyou', $order->get_id() ); ?>
		<?php if ( $order->get_customer_note() ) : ?>
			<section class="woocommerce-customer-details mt-4"><h2><?php esc_html_e( 'Nota del pedido', 'woocommerce' ); ?></h2><p><?php echo wp_kses_post( nl2br( $order->get_customer_note() ) ); ?></p></section>
		<?php endif; ?>
	<?php else : ?>
		<p><?php esc_html_e( 'No pudimos cargar los detalles del pedido. Revisa el correo de confirmación o contacta a nuestro equipo.', 'fluidpump' ); ?></p>
	<?php endif; ?>
	<p class="mt-4"><a class="btn btn-primary" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Volver a la tienda', 'fluidpump' ); ?></a></p>
</div></div>
