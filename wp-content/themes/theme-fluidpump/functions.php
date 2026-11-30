<?php
/**
 * FluidPump theme setup and assets.
 *
 * @package FluidPump
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fluidpump_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	register_nav_menus(
		array(
			'primary' => __( 'Menú principal', 'fluidpump' ),
		)
	);
}
add_action( 'after_setup_theme', 'fluidpump_setup' );

function fluidpump_register_sidebars() {
	register_sidebar(
		array(
			'name'          => __( 'Filtros de la tienda', 'fluidpump' ),
			'id'            => 'shop-filters',
			'description'   => __( 'Widgets mostrados en la barra lateral del catálogo.', 'fluidpump' ),
			'before_widget' => '<section id="%1$s" class="widget mb-3 %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'fluidpump_register_sidebars' );

/** URLs Used by both PHP templates and scripts.js. */
function fluidpump_shop_url() {
	$url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : false;
	return $url ? $url : home_url( '/tienda/' );
}

function fluidpump_cart_url() {
	$url = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : false;
	return $url ? $url : home_url( '/carrito/' );
}

function fluidpump_checkout_url() {
	$url = function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : false;
	return $url ? $url : home_url( '/finalizar-compra/' );
}

function fluidpump_page_url( $slug ) {
	$page = get_page_by_path( sanitize_title( $slug ) );
	return $page ? get_permalink( $page ) : home_url( '/' . sanitize_title( $slug ) . '/' );
}

/** Cart link markup, shared by the header and the WooCommerce fragments. */
function fluidpump_cart_link() {
	$count = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
	$label = sprintf(
		/* translators: %d: number of products in the cart. */
		esc_attr__( 'Carrito de compras, %d productos', 'fluidpump' ),
		$count
	);

	return '<a class="nav-link nav-cart" href="' . esc_url( fluidpump_cart_url() ) . '" aria-label="' . $label . '" aria-describedby="fluidpump-cart-label">'
		. '<i class="fas fa-cart-shopping" aria-hidden="true"></i>'
		. '<span class="cart-count">' . esc_html( $count ) . '</span>'
		. '<span class="visually-hidden" id="fluidpump-cart-label">' . esc_html__( 'Ver carrito', 'fluidpump' ) . '</span>'
		. '</a>';
}

/** Keeps the navbar counter in sync after AJAX add-to-cart. */
function fluidpump_cart_fragments( $fragments ) {
	$fragments['a.nav-cart'] = fluidpump_cart_link();
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'fluidpump_cart_fragments' );

/** Turns the ?categoria= and ?q= links from the static catalog into real shop queries. */
function fluidpump_shop_query_filters( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! function_exists( 'is_shop' ) || ! is_shop() ) {
		return;
	}

	$categoria = isset( $_GET['categoria'] ) ? sanitize_title( wp_unslash( $_GET['categoria'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Public archive filter.
	if ( '' !== $categoria ) {
		$query->set(
			'tax_query',
			array(
				array(
					'taxonomy'         => 'product_cat',
					'field'            => 'slug',
					'terms'            => $categoria,
					'include_children' => true,
				),
			)
		);
	}

	if ( '' === $query->get( 's' ) && isset( $_GET['q'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Public archive filter.
		$query->set( 's', sanitize_text_field( wp_unslash( $_GET['q'] ) ) );
	}
}
add_action( 'pre_get_posts', 'fluidpump_shop_query_filters' );

function fluidpump_enqueue_assets() {
	$theme_version = wp_get_theme()->get( 'Version' );

	wp_enqueue_style(
		'fluidpump-google-fonts',
		'https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Montserrat:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);
	wp_enqueue_style(
		'bootstrap',
		'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css',
		array(),
		'5.3.3'
	);
	wp_enqueue_style(
		'fontawesome',
		'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
		array(),
		'6.5.1'
	);
	wp_enqueue_style( 'fluidpump-global', get_template_directory_uri() . '/assets/css/styles.css', array( 'bootstrap', 'fontawesome' ), $theme_version );

	if ( function_exists( 'is_shop' ) && ( is_shop() || is_product_category() || is_product_tag() ) ) {
		wp_enqueue_style( 'fluidpump-tienda', get_template_directory_uri() . '/assets/css/tienda.css', array( 'fluidpump-global' ), $theme_version );
	}
	if ( function_exists( 'is_product' ) && is_product() ) {
		wp_enqueue_style( 'fluidpump-producto', get_template_directory_uri() . '/assets/css/producto.css', array( 'fluidpump-global' ), $theme_version );
	}
	if ( function_exists( 'is_checkout' ) && is_checkout() && ! is_order_received_page() ) {
		wp_enqueue_style( 'fluidpump-checkout', get_template_directory_uri() . '/assets/css/checkout.css', array( 'fluidpump-global' ), $theme_version );
	}
	if ( function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url( 'order-received' ) ) {
		wp_enqueue_style( 'fluidpump-gracias', get_template_directory_uri() . '/assets/css/gracias.css', array( 'fluidpump-global' ), $theme_version );
	}

	wp_enqueue_script(
		'bootstrap',
		'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js',
		array(),
		'5.3.3',
		true
	);
	wp_enqueue_script( 'fluidpump-scripts', get_template_directory_uri() . '/assets/js/scripts.js', array( 'bootstrap' ), $theme_version, true );

	$fluidpump_data = array(
		'isWordPress'   => true,
		'themeUrl'      => get_template_directory_uri(),
		'homeUrl'       => home_url( '/' ),
		'shopUrl'       => fluidpump_shop_url(),
		'cartUrl'       => fluidpump_cart_url(),
		'checkoutUrl'   => fluidpump_checkout_url(),
		'categoriesUrl' => fluidpump_page_url( 'categorias' ),
		'solutionsUrl'  => fluidpump_page_url( 'soluciones' ),
	);
	wp_add_inline_script( 'fluidpump-scripts', 'window.fluidpumpData = ' . wp_json_encode( $fluidpump_data ) . ';', 'before' );
}
add_action( 'wp_enqueue_scripts', 'fluidpump_enqueue_assets' );

/** Process the public equipment and project quotation form. */
function fluidpump_handle_cotizacion_submission() {
	check_admin_referer( 'fluidpump_cotizacion', 'fluidpump_cotizacion_nonce' );

	$get_post_value = static function ( $key ) {
		return isset( $_POST[ $key ] ) && is_string( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : '';
	};

	$name        = sanitize_text_field( $get_post_value( 'nombre' ) );
	$company     = sanitize_text_field( $get_post_value( 'empresa' ) );
	$email       = sanitize_email( $get_post_value( 'correo' ) );
	$phone       = sanitize_text_field( $get_post_value( 'telefono' ) );
	$sector      = sanitize_text_field( $get_post_value( 'sector' ) );
	$request     = sanitize_text_field( $get_post_value( 'tipo_solicitud' ) );
	$details     = sanitize_textarea_field( $get_post_value( 'detalles' ) );
	$sectors     = array( 'Industrias y Plantas', 'Sector Agrícola', 'Edificios y Condominios', 'Otro' );
	$requests    = array( 'Cotización de Equipos', 'Dimensionamiento y Planimetría', 'Proyecto de Energías Renovables', 'Contrato de Mantención / Terreno', 'Consulta General' );
	$contact_url = fluidpump_page_url( 'cotizacion' );

	if ( '' === $name || ! is_email( $email ) || '' === $details || ! in_array( $sector, $sectors, true ) || ! in_array( $request, $requests, true ) ) {
		wp_safe_redirect( add_query_arg( 'estado', 'error', $contact_url ) );
		exit;
	}

	$recipient = sanitize_email( get_option( 'admin_email' ) );
	if ( ! is_email( $recipient ) ) {
		$recipient = 'ventas@fluidpump.cl';
	}

	$subject = sprintf(
		/* translators: %s: quotation request type. */
		__( '[FluidPump] Solicitud comercial: %s', 'fluidpump' ),
		$request
	);
	$message = implode(
		"\n",
		array(
			__( 'Nueva solicitud desde el formulario de contacto y cotización:', 'fluidpump' ),
			'',
			sprintf( __( 'Nombre: %s', 'fluidpump' ), $name ),
			sprintf( __( 'Empresa / Organización / Campo: %s', 'fluidpump' ), $company ? $company : __( 'No indicado', 'fluidpump' ) ),
			sprintf( __( 'Correo: %s', 'fluidpump' ), $email ),
			sprintf( __( 'Teléfono: %s', 'fluidpump' ), $phone ? $phone : __( 'No indicado', 'fluidpump' ) ),
			sprintf( __( 'Sector: %s', 'fluidpump' ), $sector ),
			sprintf( __( 'Tipo de solicitud: %s', 'fluidpump' ), $request ),
			'',
			__( 'Detalles del proyecto o requerimiento:', 'fluidpump' ),
			$details,
		)
	);
	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		'Reply-To: ' . $email,
	);

	$sent = wp_mail( $recipient, $subject, $message, $headers );
	$status      = $sent ? 'enviado' : 'envio';
	wp_safe_redirect( add_query_arg( 'estado', $status, $contact_url ) );
	exit;
}
add_action( 'admin_post_nopriv_fluidpump_cotizacion', 'fluidpump_handle_cotizacion_submission' );
add_action( 'admin_post_fluidpump_cotizacion', 'fluidpump_handle_cotizacion_submission' );
