<?php
/** Product card template. @package FluidPump */
defined( 'ABSPATH' ) || exit;

global $product;

if ( ! $product instanceof WC_Product || ! $product->is_visible() ) {
	return;
}

$marca = $product->get_attribute( 'pa_marca' );
if ( '' === $marca ) {
	$marca = $product->get_attribute( 'marca' );
}

$terms     = get_the_terms( $product->get_id(), 'product_cat' );
$cat_slug  = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->slug : '';
$cat_name  = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
$cat_label = $cat_name ? $cat_name : wp_strip_all_tags( wc_get_product_category_list( $product->get_id(), ', ' ) );

$specs = array();
foreach ( array( 'potencia', 'voltaje' ) as $attribute ) {
	$value = $product->get_attribute( $attribute );
	if ( '' !== $value ) {
		$specs[] = $value;
	}
}
?>
<li <?php wc_product_class( 'col-sm-6 col-xl-4', $product ); ?> data-category="<?php echo esc_attr( $cat_slug ); ?>">
	<div class="tienda-product-card">
		<div class="card-img-wrap">
			<div class="card-badges">
				<?php if ( '' !== $marca ) : ?>
					<span class="badge-marca"><?php echo esc_html( $marca ); ?></span>
				<?php endif; ?>
				<?php if ( $product->is_in_stock() ) : ?>
					<span class="badge-stock"><?php esc_html_e( 'En Stock', 'fluidpump' ); ?></span>
				<?php endif; ?>
			</div>
			<a href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( $product->get_name() ); ?>">
				<?php echo woocommerce_get_product_thumbnail(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WooCommerce returns the escaped product image markup. ?>
			</a>
		</div>
		<div class="card-body">
			<?php if ( $cat_label ) : ?>
				<div class="card-category"><?php echo esc_html( $cat_label ); ?></div>
			<?php endif; ?>
			<h6><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h6>
			<?php if ( $product->get_sku() ) : ?>
				<div class="card-sku">SKU: <?php echo esc_html( $product->get_sku() ); ?></div>
			<?php endif; ?>
			<?php if ( $specs ) : ?>
				<div class="card-specs"><?php foreach ( $specs as $spec ) : ?><span><?php echo esc_html( $spec ); ?></span><?php endforeach; ?></div>
			<?php endif; ?>
			<div class="card-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
			<div class="card-actions">
				<a href="<?php the_permalink(); ?>" class="btn-ver-producto"><i class="fas fa-eye"></i> <?php esc_html_e( 'Ver Producto', 'fluidpump' ); ?></a>
				<?php if ( $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock() ) : ?>
					<a href="<?php echo esc_url( $product->add_to_cart_url() ); ?>" data-quantity="1" data-product_id="<?php echo esc_attr( $product->get_id() ); ?>" data-product_sku="<?php echo esc_attr( $product->get_sku() ); ?>" class="btn-add-card add_to_cart_button ajax_add_to_cart" aria-label="<?php echo esc_attr( sprintf( __( 'Agregar %s al carrito', 'fluidpump' ), $product->get_name() ) ); ?>" rel="nofollow"><i class="fas fa-cart-plus"></i><span><?php esc_html_e( 'Agregar', 'fluidpump' ); ?></span></a>
				<?php endif; ?>
				<a href="<?php echo esc_url( 'https://wa.me/56912345678?text=' . rawurlencode( 'Hola, quiero información de ' . $product->get_name() ) ); ?>" class="btn-wa-quick" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( sprintf( __( 'Consultar por WhatsApp: %s', 'fluidpump' ), $product->get_name() ) ); ?>"><i class="fab fa-whatsapp"></i></a>
			</div>
		</div>
	</div>
</li>
