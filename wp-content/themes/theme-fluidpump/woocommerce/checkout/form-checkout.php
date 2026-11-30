<?php
/** Checkout form wrapper with the standard WooCommerce extension hooks. */
defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_checkout_form', $checkout );

if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) {
	echo esc_html( apply_filters( 'woocommerce_checkout_must_be_logged_in_message', __( 'Debes iniciar sesión para finalizar tu compra.', 'woocommerce' ) ) );
	return;
}
?>
<section class="checkout-page section-padding">
	<div class="container site-container">
		<div class="checkout-header">
			<nav class="checkout-breadcrumb" aria-label="<?php esc_attr_e( 'Ruta de navegación', 'fluidpump' ); ?>">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Inicio</a></li>
					<li class="breadcrumb-item"><a href="<?php echo esc_url( fluidpump_shop_url() ); ?>">Tienda</a></li>
					<li class="breadcrumb-item active" aria-current="page">Finalizar Compra</li>
				</ol>
			</nav>
			<h1><i class="fas fa-lock me-2" aria-hidden="true"></i><?php esc_html_e( 'Proceso de Pago Seguro', 'fluidpump' ); ?></h1>
		</div>

<form name="checkout" method="post" class="checkout woocommerce-checkout" action="<?php echo esc_url( wc_get_checkout_url() ); ?>" enctype="multipart/form-data" aria-label="<?php esc_attr_e( 'Finalizar compra', 'woocommerce' ); ?>">
	<?php if ( $checkout->get_checkout_fields() ) : ?>
		<?php do_action( 'woocommerce_checkout_before_customer_details' ); ?>
		<div class="row g-4" id="customer_details">
			<div class="col-lg-7">
				<div class="checkout-form-card">
					<div class="block-title"><span class="block-num">1</span> <?php esc_html_e( 'Datos de Contacto', 'fluidpump' ); ?></div>
					<?php do_action( 'woocommerce_checkout_billing' ); ?>
				</div>
				<div class="checkout-form-card mt-4">
					<div class="block-title"><span class="block-num">2</span> <?php esc_html_e( 'Dirección de Despacho / Entrega y Método de Envío', 'fluidpump' ); ?></div>
					<?php do_action( 'woocommerce_checkout_shipping' ); ?>
				</div>
			</div>
			<div class="col-lg-5">
				<div class="order-summary checkout-form-card">
					<h2 class="block-title"><span class="block-num">3</span> <?php esc_html_e( 'Resumen de la Orden y Pago', 'fluidpump' ); ?></h2>
					<?php do_action( 'woocommerce_checkout_before_order_review_heading' ); ?>
					<div id="order_review" class="woocommerce-checkout-review-order"><?php do_action( 'woocommerce_checkout_order_review' ); ?></div>
				</div>
			</div>
		</div>
		<?php do_action( 'woocommerce_checkout_after_customer_details' ); ?>
	<?php else : ?>
		<div id="order_review" class="woocommerce-checkout-review-order"><?php do_action( 'woocommerce_checkout_order_review' ); ?></div>
	<?php endif; ?>
</form>
	</div>
</section>
<?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>
