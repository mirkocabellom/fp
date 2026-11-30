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

<header class="site-header">
<nav class="navbar navbar-expand-xl navbar-main">
	<div class="container site-container">
		<a class="navbar-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'FluidPump, inicio', 'fluidpump' ); ?>">
			<img src="<?php echo esc_url( get_template_directory_uri() . '/LOGO.png' ); ?>" alt="" class="brand-icon">
			<span class="brand-wordmark">Fluid<span>Pump</span></span>
		</a>

		<button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="<?php esc_attr_e( 'Abrir menú', 'fluidpump' ); ?>">
			<i class="fas fa-bars" style="font-size:1.3rem;color:var(--primary-dark);"></i>
		</button>

		<div class="collapse navbar-collapse justify-content-end" id="navbarNav">
			<ul class="navbar-nav align-items-lg-center">
				<li class="nav-item"><a class="nav-link<?php echo is_front_page() ? ' active' : ''; ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Inicio', 'fluidpump' ); ?></a></li>
				<li class="nav-item"><a class="nav-link" href="<?php echo esc_url( home_url( '/#tienda-banner' ) ); ?>"><?php esc_html_e( 'Catálogo', 'fluidpump' ); ?></a></li>
				<li class="nav-item"><a class="nav-link" href="<?php echo esc_url( home_url( '/#servicios' ) ); ?>"><?php esc_html_e( 'Ingeniería y Servicios', 'fluidpump' ); ?></a></li>
				<li class="nav-item"><a class="nav-link" href="<?php echo esc_url( home_url( '/#industrias' ) ); ?>"><?php esc_html_e( 'Industrias', 'fluidpump' ); ?></a></li>
				<li class="nav-item"><a class="nav-link" href="<?php echo esc_url( home_url( '/#contacto' ) ); ?>"><?php esc_html_e( 'Cotizar', 'fluidpump' ); ?></a></li>
				<li class="nav-item ms-lg-2"><a class="nav-link btn-cta-nav" href="https://wa.me/56912345678"><i class="fas fa-bolt me-1"></i> Emergencia 24/7</a></li>
				<li class="nav-item ms-lg-2"><button class="header-search-toggle" type="button" aria-expanded="false" aria-controls="header-search-modal" aria-label="<?php esc_attr_e( 'Buscar productos', 'fluidpump' ); ?>"><i class="fas fa-search" aria-hidden="true"></i></button></li>
				<li class="nav-item ms-lg-2"><?php echo fluidpump_cart_link(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Markup is escaped by the helper. ?></li>
			</ul>
		</div>
	</div>
</nav>
</header>

<div class="header-search-modal" id="header-search-modal" role="dialog" aria-modal="true" aria-labelledby="header-search-title" hidden>
	<div class="header-search-dialog">
		<div class="header-search-modal-header">
			<h2 id="header-search-title"><?php esc_html_e( 'Buscar en el catálogo', 'fluidpump' ); ?></h2>
			<button class="header-search-close" type="button" aria-label="<?php esc_attr_e( 'Cerrar buscador', 'fluidpump' ); ?>"><span aria-hidden="true">&times;</span></button>
		</div>
		<form class="header-search-form" action="<?php echo esc_url( fluidpump_shop_url() ); ?>" method="get" role="search">
			<label class="visually-hidden" for="headerProductSearch"><?php esc_html_e( 'Buscar productos en el catálogo', 'fluidpump' ); ?></label>
			<div class="header-search-input-group">
				<input id="headerProductSearch" type="search" name="s" placeholder="<?php esc_attr_e( 'Buscar bombas, tableros, repuestos o modelos...', 'fluidpump' ); ?>" autocomplete="off">
				<button type="submit"><?php esc_html_e( 'Buscar', 'fluidpump' ); ?></button>
			</div>
			<input type="hidden" name="post_type" value="product">
		</form>
	</div>
</div>
