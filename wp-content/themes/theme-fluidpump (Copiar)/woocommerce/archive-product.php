<?php
/** Product archive template. @package FluidPump */
defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

$shop_url = fluidpump_shop_url();

$filter_categories = array(
	'cat-pozo'       => __( 'Pozo Profundo', 'fluidpump' ),
	'cat-superficie' => __( 'Superficie', 'fluidpump' ),
	'cat-achique'    => __( 'Achique', 'fluidpump' ),
	'cat-tableros'   => __( 'Tableros y Control', 'fluidpump' ),
	'cat-estanques'  => __( 'Estanques y Presurización', 'fluidpump' ),
	'cat-accesorios' => __( 'Accesorios e Insumos', 'fluidpump' ),
);
?>

<section class="tienda-header">
	<div class="container site-container">
		<nav class="tienda-breadcrumb" aria-label="<?php esc_attr_e( 'Ruta de navegación', 'fluidpump' ); ?>">
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Inicio</a></li>
				<li class="breadcrumb-item"><a href="<?php echo esc_url( $shop_url ); ?>">Tienda</a></li>
				<li class="breadcrumb-item active" aria-current="page"><?php woocommerce_page_title(); ?></li>
			</ol>
		</nav>
		<h1><?php woocommerce_page_title(); ?></h1>
		<p><?php esc_html_e( 'Filtra por especificaciones técnicas y encuentra el equipo exacto para tu proyecto.', 'fluidpump' ); ?></p>
		<?php do_action( 'woocommerce_archive_description' ); ?>
	</div>
</section>

<section class="tienda-page section-padding">
	<div class="container site-container">
		<div class="row g-4">
			<div class="col-lg-3">
				<button class="btn-filtros-movil mb-3" type="button" onclick="openFiltros()">
					<i class="fas fa-sliders"></i> <?php esc_html_e( 'Filtros', 'fluidpump' ); ?>
				</button>
				<div class="filtros-overlay" id="filtrosOverlay" onclick="closeFiltros()"></div>

				<aside class="filtros-sidebar" id="filtrosSidebar">
					<button class="btn-close-filtros d-lg-none" type="button" onclick="closeFiltros()" aria-label="<?php esc_attr_e( 'Cerrar filtros', 'fluidpump' ); ?>"><i class="fas fa-times"></i></button>
					<div class="filter-title"><i class="fas fa-sliders"></i> <?php esc_html_e( 'Filtros de Búsqueda', 'fluidpump' ); ?></div>

					<div class="search-box">
						<i class="fas fa-search"></i>
						<input type="search" id="catalogSearch" placeholder="<?php esc_attr_e( 'Buscar por modelo, marca o SKU...', 'fluidpump' ); ?>" aria-label="<?php esc_attr_e( 'Buscar productos', 'fluidpump' ); ?>">
					</div>

					<div class="filter-group">
						<span class="filter-group-label"><?php esc_html_e( 'Categorías', 'fluidpump' ); ?></span>
						<div class="filter-check">
							<input type="checkbox" id="cat-bombas" checked>
							<label for="cat-bombas"><?php esc_html_e( 'Equipos de Bombeo', 'fluidpump' ); ?></label>
						</div>
						<?php foreach ( $filter_categories as $id => $label ) : ?>
							<div class="filter-check">
								<input type="checkbox" id="<?php echo esc_attr( $id ); ?>">
								<label for="<?php echo esc_attr( $id ); ?>">&nbsp;&nbsp;<?php echo esc_html( $label ); ?></label>
							</div>
						<?php endforeach; ?>
					</div>

					<div class="filter-group">
						<span class="filter-group-label"><?php esc_html_e( 'Potencia (HP)', 'fluidpump' ); ?></span>
						<div class="filter-check"><input type="checkbox" id="hp-1"><label for="hp-1">0.5 HP - 1.0 HP</label></div>
						<div class="filter-check"><input type="checkbox" id="hp-2"><label for="hp-2">1.5 HP - 3.0 HP</label></div>
						<div class="filter-check"><input type="checkbox" id="hp-3"><label for="hp-3">5.0 HP o más</label></div>
					</div>

					<div class="filter-group">
						<span class="filter-group-label"><?php esc_html_e( 'Voltaje', 'fluidpump' ); ?></span>
						<div class="filter-check"><input type="checkbox" id="v-220"><label for="v-220">220V Monofásico</label></div>
						<div class="filter-check"><input type="checkbox" id="v-380"><label for="v-380">380V Trifásico</label></div>
					</div>

					<div class="filter-group">
						<span class="filter-group-label"><?php esc_html_e( 'Marca', 'fluidpump' ); ?></span>
						<div class="filter-check"><input type="checkbox" id="mk-pedrollo"><label for="mk-pedrollo">Pedrollo</label></div>
						<div class="filter-check"><input type="checkbox" id="mk-bestflow"><label for="mk-bestflow">Bestflow</label></div>
						<div class="filter-check"><input type="checkbox" id="mk-varem"><label for="mk-varem">Varem</label></div>
						<div class="filter-check"><input type="checkbox" id="mk-arven"><label for="mk-arven">Arven</label></div>
					</div>

					<button class="btn-clear-filters" type="button" onclick="clearFilters()"><i class="fas fa-times me-1"></i> <?php esc_html_e( 'Limpiar Filtros', 'fluidpump' ); ?></button>
					<button class="btn-clear-filters mt-2 d-lg-none" type="button" onclick="closeFiltros()"><i class="fas fa-times me-1"></i> <?php esc_html_e( 'Cerrar', 'fluidpump' ); ?></button>

					<?php if ( shortcode_exists( 'woof' ) ) : ?>
						<div class="filter-shortcode"><?php echo do_shortcode( '[woof]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Shortcode renders its own markup. ?></div>
					<?php endif; ?>
					<?php if ( is_active_sidebar( 'shop-filters' ) ) : ?>
						<?php dynamic_sidebar( 'shop-filters' ); ?>
					<?php endif; ?>
				</aside>
			</div>

			<div class="col-lg-9">
				<?php if ( woocommerce_product_loop() ) : ?>
					<div class="tienda-toolbar">
						<div class="result-count"><?php woocommerce_result_count(); ?></div>
						<?php woocommerce_catalog_ordering(); ?>
					</div>

					<?php woocommerce_product_loop_start(); ?>

					<?php if ( wc_get_loop_prop( 'total' ) ) : ?>
						<?php while ( have_posts() ) : ?>
							<?php the_post(); ?>
							<?php wc_get_template_part( 'content', 'product' ); ?>
						<?php endwhile; ?>
					<?php endif; ?>

					<?php woocommerce_product_loop_end(); ?>
					<?php do_action( 'woocommerce_after_shop_loop' ); ?>
				<?php else : ?>
					<?php do_action( 'woocommerce_no_products_found' ); ?>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>

<?php get_footer( 'shop' );
