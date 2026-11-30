<?php
/** Site header. @package FluidPump */
defined( 'ABSPATH' ) || exit;
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="scroll-flow" id="scrollFlow" role="progressbar" aria-label="<?php esc_attr_e( 'Progreso de desplazamiento', 'fluidpump' ); ?>" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
	<span class="scroll-flow-track"><span class="scroll-flow-fill" id="scrollFlowFill"></span></span>
</div>

<nav class="navbar navbar-expand-lg navbar-main sticky-top">
	<div class="container site-container">
		<a class="navbar-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'FluidPump, inicio', 'fluidpump' ); ?>">
			<img src="<?php echo esc_url( get_template_directory_uri() . '/LOGO.png' ); ?>" alt="" class="brand-icon">
			<span class="brand-wordmark">Fluid<span>Pump</span></span>
		</a>

		<form class="navbar-search" action="<?php echo esc_url( fluidpump_shop_url() ); ?>" method="get" role="search">
			<label class="visually-hidden" for="navSearch"><?php esc_html_e( 'Buscar en el catálogo', 'fluidpump' ); ?></label>
			<i class="fas fa-search" aria-hidden="true"></i>
			<input id="navSearch" type="search" name="s" placeholder="<?php esc_attr_e( 'Buscar bombas, modelos o SKU...', 'fluidpump' ); ?>">
			<input type="hidden" name="post_type" value="product">
			<button type="submit" aria-label="<?php esc_attr_e( 'Buscar', 'fluidpump' ); ?>"><i class="fas fa-arrow-right"></i></button>
		</form>

		<button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="<?php esc_attr_e( 'Abrir menú', 'fluidpump' ); ?>">
			<i class="fas fa-bars" style="font-size:1.3rem;color:var(--primary-dark);"></i>
		</button>

		<div class="collapse navbar-collapse justify-content-end" id="navbarNav">
			<ul class="navbar-nav align-items-lg-center">
				<li class="nav-item"><a class="nav-link<?php echo is_front_page() ? ' active' : ''; ?>" href="<?php echo esc_url( home_url( '/#inicio' ) ); ?>">Inicio</a></li>
				<li class="nav-item"><a class="nav-link<?php echo is_page( 'soluciones' ) ? ' active' : ''; ?>" href="<?php echo esc_url( fluidpump_page_url( 'soluciones' ) ); ?>">Soluciones</a></li>
				<li class="nav-item"><a class="nav-link<?php echo is_page( 'categorias' ) ? ' active' : ''; ?>" href="<?php echo esc_url( fluidpump_page_url( 'categorias' ) ); ?>">Catálogo</a></li>
				<li class="nav-item"><a class="nav-link" href="<?php echo esc_url( home_url( '/#servicios' ) ); ?>">Servicios</a></li>
				<li class="nav-item"><a class="nav-link" href="<?php echo esc_url( home_url( '/#contacto' ) ); ?>">Contacto</a></li>
				<li class="nav-item ms-lg-2"><a class="nav-link btn-cta-nav" href="https://wa.me/56912345678"><i class="fas fa-bolt me-1"></i> Emergencia 24/7</a></li>
				<li class="nav-item ms-lg-2"><?php echo fluidpump_cart_link(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Markup is escaped by the helper. ?></li>
			</ul>
		</div>
	</div>
</nav>
