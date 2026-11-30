<?php
/** Single product template. @package FluidPump */
defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	global $product;

	if ( ! $product instanceof WC_Product ) {
		$product = wc_get_product( get_the_ID() );
	}
	if ( ! $product ) {
		continue;
	}

	$product_title = get_the_title();
	$product_sku   = $product->get_sku();
	$marca         = $product->get_attribute( 'pa_marca' );
	if ( '' === $marca ) {
		$marca = $product->get_attribute( 'marca' );
	}

	$main_image_id  = $product->get_image_id();
	$main_image_url = $main_image_id ? wp_get_attachment_image_url( $main_image_id, 'woocommerce_single' ) : wc_placeholder_img_src( 'woocommerce_single' );
	$main_image_alt = $main_image_id ? get_post_meta( $main_image_id, '_wp_attachment_image_alt', true ) : $product_title;
	if ( '' === $main_image_alt ) {
		$main_image_alt = $product_title;
	}

	$gallery_image_ids = array_values( array_unique( array_filter( array_merge( $main_image_id ? array( $main_image_id ) : array(), $product->get_gallery_image_ids() ) ) ) );
	$whatsapp_text     = 'Hola, quiero cotizar ' . $product_title . ( $product_sku ? ' (SKU: ' . $product_sku . ')' : '' );
	$whatsapp_url      = 'https://wa.me/56912345678?text=' . rawurlencode( $whatsapp_text );
	?>
	<section class="producto-page">
		<div class="container site-container">
			<?php do_action( 'woocommerce_before_single_product' ); ?>

			<nav class="producto-breadcrumb" aria-label="<?php esc_attr_e( 'Ruta de navegación', 'fluidpump' ); ?>">
				<?php
				woocommerce_breadcrumb(
					array(
						'delimiter'   => '',
						'wrap_before' => '<ol class="breadcrumb">',
						'wrap_after'  => '</ol>',
						'before'      => '<li class="breadcrumb-item">',
						'after'       => '</li>',
					)
				);
				?>
			</nav>

			<div class="row g-4">
				<div class="col-lg-6">
					<?php do_action( 'woocommerce_before_single_product_summary' ); ?>
					<div class="producto-gallery-card">
						<img src="<?php echo esc_url( $main_image_url ); ?>" alt="<?php echo esc_attr( $main_image_alt ); ?>" class="producto-main-img" id="mainImage">
						<?php if ( $gallery_image_ids ) : ?>
							<div class="producto-thumbs">
								<?php foreach ( $gallery_image_ids as $index => $image_id ) : ?>
									<?php
									$thumb_url = wp_get_attachment_image_url( $image_id, 'woocommerce_thumbnail' );
									$full_url  = wp_get_attachment_image_url( $image_id, 'woocommerce_single' );
									$thumb_alt = get_post_meta( $image_id, '_wp_attachment_image_alt', true );
									if ( '' === $thumb_alt ) {
										$thumb_alt = $product_title;
									}
									?>
									<img src="<?php echo esc_url( $thumb_url ); ?>" data-full-src="<?php echo esc_url( $full_url ); ?>" alt="<?php echo esc_attr( $thumb_alt ); ?>" class="<?php echo 0 === $index ? 'active' : ''; ?>" onclick="changeImage(this)">
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</div>
				</div>

				<div class="col-lg-6">
					<div class="producto-info-card">
						<div class="producto-badges">
							<?php if ( '' !== $marca ) : ?>
								<span class="badge-marca"><?php echo esc_html( $marca ); ?></span>
							<?php endif; ?>
							<span class="badge-stock"><?php echo $product->is_in_stock() ? esc_html__( 'En Stock', 'fluidpump' ) : esc_html__( 'Agotado', 'fluidpump' ); ?></span>
						</div>

						<h1 class="producto-title"><?php the_title(); ?></h1>
						<?php if ( $product_sku ) : ?>
							<p class="producto-sku">SKU: <?php echo esc_html( $product_sku ); ?></p>
						<?php endif; ?>

						<div class="producto-precio-block">
							<div class="producto-precio"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
							<p class="producto-financia"><i class="fas fa-credit-card me-1"></i> Opciones de financiamiento disponibles con Transbank</p>
						</div>

						<div class="producto-actions">
							<div class="producto-select-block">
								<?php woocommerce_template_single_add_to_cart(); ?>
							</div>
							<a href="<?php echo esc_url( $whatsapp_url ); ?>" class="btn-whatsapp-prod" target="_blank" rel="noopener noreferrer">
								<i class="fab fa-whatsapp"></i> Cotizar por WhatsApp
							</a>
						</div>

						<div class="trust-strip">
							<div class="trust-strip-item"><i class="fas fa-shield-halved"></i> Garantía oficial de fábrica</div>
							<div class="trust-strip-item"><i class="fas fa-credit-card"></i> Pagos seguros con Transbank Webpay</div>
							<div class="trust-strip-item"><i class="fas fa-truck-fast"></i> Despachos a todo Chile</div>
						</div>
					</div>
				</div>
			</div>

			<div class="producto-tabs-section">
				<ul class="nav nav-tabs" id="productoTabs" role="tablist">
					<li class="nav-item" role="presentation"><button class="nav-link active" id="tab-specs-trigger" data-bs-toggle="tab" data-bs-target="#tab-specs" type="button" role="tab" aria-controls="tab-specs" aria-selected="true">Especificaciones Técnicas</button></li>
					<li class="nav-item" role="presentation"><button class="nav-link" id="tab-docs-trigger" data-bs-toggle="tab" data-bs-target="#tab-docs" type="button" role="tab" aria-controls="tab-docs" aria-selected="false">Documentación Técnica</button></li>
					<li class="nav-item" role="presentation"><button class="nav-link" id="tab-envios-trigger" data-bs-toggle="tab" data-bs-target="#tab-envios" type="button" role="tab" aria-controls="tab-envios" aria-selected="false">Envíos y Garantía</button></li>
				</ul>
				<div class="tab-content pt-4">
					<div class="tab-pane fade show active" id="tab-specs" role="tabpanel" aria-labelledby="tab-specs-trigger" tabindex="0">
						<table class="specs-table">
							<tbody>
								<?php
								$specifications = array(
									'potencia'      => 'Potencia',
									'voltaje'       => 'Voltaje',
									'caudal_maximo' => 'Caudal Máximo',
									'altura_maxima' => 'Altura Máxima',
									'material'      => 'Material',
									'diametro'      => 'Diámetro',
									'peso_neto'     => 'Peso Neto',
									'frecuencia'    => 'Frecuencia',
								);
								foreach ( $specifications as $field_name => $label ) :
									$field_value = function_exists( 'get_field' ) ? get_field( $field_name, $product->get_id() ) : '';
									if ( is_array( $field_value ) ) {
										$field_value = implode( ', ', array_filter( array_map( 'strval', $field_value ) ) );
									}
									if ( '' === trim( (string) $field_value ) ) {
										$field_value = $product->get_attribute( $field_name );
									}
									if ( '' === trim( (string) $field_value ) ) {
										continue;
									}
									?>
									<tr>
										<td><?php echo esc_html( $label ); ?></td>
										<td><?php echo esc_html( $field_value ); ?></td>
									</tr>
									<?php
								endforeach;
								?>
							</tbody>
						</table>
					</div>

					<div class="tab-pane fade" id="tab-docs" role="tabpanel" aria-labelledby="tab-docs-trigger" tabindex="0">
						<?php
						$pdf_file = function_exists( 'get_field' ) ? get_field( 'ficha_tecnica_pdf', $product->get_id() ) : false;
						if ( is_array( $pdf_file ) && ! empty( $pdf_file['url'] ) ) :
							$pdf_id       = ! empty( $pdf_file['ID'] ) ? absint( $pdf_file['ID'] ) : ( ! empty( $pdf_file['id'] ) ? absint( $pdf_file['id'] ) : 0 );
							$pdf_title    = ! empty( $pdf_file['title'] ) ? $pdf_file['title'] : ( ! empty( $pdf_file['filename'] ) ? $pdf_file['filename'] : basename( $pdf_file['url'] ) );
							$pdf_path      = $pdf_id ? get_attached_file( $pdf_id ) : '';
							$pdf_file_size = ! empty( $pdf_file['filesize'] ) ? absint( $pdf_file['filesize'] ) : ( $pdf_path && file_exists( $pdf_path ) ? filesize( $pdf_path ) : 0 );
							?>
							<div class="doc-download-card">
								<div class="doc-icon"><i class="fas fa-file-pdf"></i></div>
								<div class="doc-info">
									<h6><?php echo esc_html( $pdf_title ); ?></h6>
									<p><?php echo esc_html__( 'Documento PDF', 'fluidpump' ); ?><?php if ( $pdf_file_size ) : ?> · <?php echo esc_html( size_format( $pdf_file_size ) ); ?><?php endif; ?></p>
									<a href="<?php echo esc_url( $pdf_file['url'] ); ?>" class="btn-download" download>
										<i class="fas fa-download"></i> Descargar Ficha Técnica PDF
									</a>
								</div>
							</div>
						<?php else : ?>
							<p><?php esc_html_e( 'La ficha técnica está disponible bajo solicitud por WhatsApp.', 'fluidpump' ); ?> <a href="<?php echo esc_url( $whatsapp_url ); ?>" target="_blank" rel="noopener noreferrer">Solicitar ficha técnica</a></p>
						<?php endif; ?>
					</div>

					<div class="tab-pane fade" id="tab-envios" role="tabpanel" aria-labelledby="tab-envios-trigger" tabindex="0">
						<div class="envios-text">
							<p><strong>Envíos:</strong> Realizamos despachos a todo Chile mediante carrier certificado. El tiempo de entrega estimado es de 2 a 5 días hábiles para regiones metropolitanas y de 5 a 8 días hábiles para regiones. El costo de envío se calcula automáticamente al finalizar la compra según la comuna de destino.</p>
							<p><strong>Garantía:</strong> Este producto cuenta con garantía oficial de fábrica de 12 meses contra defectos de fabricación. La garantía cubre repuestos y mano de obra bajo uso normal del equipo. Para activar la garantía se requiere la boleta o factura de compra original.</p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<?php
	$related_ids = array_slice( array_values( array_unique( array_map( 'absint', $product->get_cross_sell_ids() ) ) ), 0, 4 );
	if ( empty( $related_ids ) ) {
		$related_ids = wc_get_related_products( $product->get_id(), 4 );
	}
	$related_products = array_filter( array_map( 'wc_get_product', $related_ids ) );
	if ( $related_products ) :
		?>
		<section class="related-section">
			<div class="container site-container">
				<div class="section-title">
					<h2>Accesorios recomendados para este equipo</h2>
					<p>Complementa tu compra con productos compatibles</p>
				</div>
				<div class="row g-4">
					<?php foreach ( $related_products as $related_product ) : ?>
						<?php
						if ( ! $related_product->is_visible() ) {
							continue;
						}
						$related_categories = wc_get_product_category_list( $related_product->get_id(), ', ' );
						?>
						<div class="col-6 col-lg-3">
							<div class="related-card">
								<div class="card-img-wrap">
									<a href="<?php echo esc_url( get_permalink( $related_product->get_id() ) ); ?>">
										<?php echo wp_kses_post( $related_product->get_image( 'woocommerce_thumbnail', array( 'alt' => $related_product->get_name() ) ) ); ?>
									</a>
								</div>
								<div class="card-body">
									<?php if ( $related_categories ) : ?><div class="card-category"><?php echo wp_kses_post( $related_categories ); ?></div><?php endif; ?>
									<h6><a href="<?php echo esc_url( get_permalink( $related_product->get_id() ) ); ?>"><?php echo esc_html( $related_product->get_name() ); ?></a></h6>
									<div class="card-price"><?php echo wp_kses_post( $related_product->get_price_html() ); ?></div>
									<a href="<?php echo esc_url( $related_product->add_to_cart_url() ); ?>" data-quantity="1" data-product_id="<?php echo esc_attr( $related_product->get_id() ); ?>" data-product_sku="<?php echo esc_attr( $related_product->get_sku() ); ?>" class="btn-add-related add_to_cart_button ajax_add_to_cart" aria-label="<?php echo esc_attr( sprintf( __( 'Agregar %s al carrito', 'fluidpump' ), $related_product->get_name() ) ); ?>" rel="nofollow"><i class="fas fa-cart-plus"></i> Agregar</a>
								</div>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php do_action( 'woocommerce_after_single_product_summary' ); ?>
	<?php do_action( 'woocommerce_after_single_product' ); ?>
<?php endwhile; ?>

<script>
function changeImage(thumb) {
	var mainImage = document.getElementById('mainImage');
	if (!mainImage || !thumb) return;
	mainImage.src = thumb.dataset.fullSrc || thumb.src;
	mainImage.alt = thumb.alt;
	document.querySelectorAll('.producto-thumbs img').forEach(function (image) {
		image.classList.toggle('active', image === thumb);
	});
}

document.addEventListener('DOMContentLoaded', function () {
	document.querySelectorAll('.variations_form select, form.cart select').forEach(function (select) {
		select.classList.add('producto-select');
	});
	document.querySelectorAll('form.cart .single_add_to_cart_button').forEach(function (button) {
		button.classList.add('btn-add-cart');
	});
	document.querySelectorAll('form.cart .quantity').forEach(function (quantity) {
		quantity.classList.add('qty-selector');
	});
});
</script>

<?php get_footer(); ?>
