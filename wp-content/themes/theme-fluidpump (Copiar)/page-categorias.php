<?php
/**
 * Catálogo de categorías (página con slug "categorias").
 *
 * @package FluidPump
 */
defined( 'ABSPATH' ) || exit;

get_header();

$theme_uri = get_template_directory_uri();
$shop_url  = fluidpump_shop_url();

$categories = array(
	array(
		'slug'  => 'pozo',
		'title' => 'Pozo Profundo',
		'desc'  => 'Bombas sumergibles para extracción y abastecimiento de agua.',
		'image' => 'pexels-1.jpg',
		'alt'   => 'Bomba y tuberías en instalación hidráulica',
	),
	array(
		'slug'  => 'superficie',
		'title' => 'Bombas de Superficie',
		'desc'  => 'Presión y caudal para riego, vivienda y aplicaciones industriales.',
		'image' => 'pexels-2.jpg',
		'alt'   => 'Mantención de conexiones y tubería industrial',
	),
	array(
		'slug'  => 'achique',
		'title' => 'Achique',
		'desc'  => 'Soluciones para drenaje, evacuación y aguas residuales.',
		'image' => 'pexels-3.jpg',
		'alt'   => 'Bomba y componentes para drenaje industrial',
	),
	array(
		'slug'  => 'tableros',
		'title' => 'Tableros y Control',
		'desc'  => 'Protección, automatización y control de sistemas de bombeo.',
		'image' => 'pexels-3.jpg',
		'alt'   => 'Tableros y equipos eléctricos de bombeo',
	),
	array(
		'slug'  => 'estanques',
		'title' => 'Estanques y Presurización',
		'desc'  => 'Presión constante y almacenamiento para redes de agua.',
		'image' => 'pexels-2.jpg',
		'alt'   => 'Mantención técnica de conexiones hidráulicas',
	),
	array(
		'slug'  => 'accesorios',
		'title' => 'Accesorios e Insumos',
		'desc'  => 'Componentes, conexiones y repuestos para tus equipos.',
		'image' => 'pexels-1.jpg',
		'alt'   => 'Tuberías, válvulas y conjunto de bombeo',
	),
);
?>

<main>
	<header class="catalog-categories-hero">
		<div class="container site-container">
			<nav aria-label="<?php esc_attr_e( 'Ruta de navegación', 'fluidpump' ); ?>">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Inicio</a></li>
					<li class="breadcrumb-item active" aria-current="page">Categorías</li>
				</ol>
			</nav>
			<span class="section-eyebrow">Catálogo FluidPump</span>
			<h1>Encuentra el equipo para tu proyecto</h1>
			<p>Explora por aplicación o entra al catálogo completo para revisar todas las alternativas.</p>
		</div>
	</header>

	<section class="catalog-categories section-padding">
		<div class="container site-container">
			<div class="catalog-category-grid">
				<a class="catalog-category-card catalog-category-all" href="<?php echo esc_url( $shop_url ); ?>" style="--category-image:url('<?php echo esc_url( $theme_uri . '/assets/img/pexels-1.jpg' ); ?>')">
					<img class="catalog-category-image" src="<?php echo esc_url( $theme_uri . '/assets/img/pexels-1.jpg' ); ?>" alt="<?php echo esc_attr__( 'Técnico junto a tuberías y equipo de bombeo industrial', 'fluidpump' ); ?>" width="1200" height="800" loading="lazy" decoding="async">
					<span class="catalog-category-icon"><i class="fas fa-layer-group"></i></span>
					<span class="catalog-category-copy"><strong>Todo</strong><span>Ver todos los productos disponibles en el catálogo.</span></span>
					<span class="catalog-category-arrow"><i class="fas fa-arrow-right"></i></span>
				</a>

				<?php foreach ( $categories as $category ) : ?>
					<?php $image_url = esc_url( $theme_uri . '/assets/img/' . $category['image'] ); ?>
					<a class="catalog-category-card" href="<?php echo esc_url( add_query_arg( 'categoria', $category['slug'], $shop_url ) ); ?>" style="--category-image:url('<?php echo $image_url; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?>')">
						<img class="catalog-category-image" src="<?php echo $image_url; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?>" alt="<?php echo esc_attr( $category['alt'] ); ?>" width="1200" height="800" loading="lazy" decoding="async">
						<span class="catalog-category-copy"><strong><?php echo esc_html( $category['title'] ); ?></strong><span><?php echo esc_html( $category['desc'] ); ?></span></span>
						<span class="catalog-category-arrow"><i class="fas fa-arrow-right"></i></span>
					</a>
				<?php endforeach; ?>
			</div>
			<div class="category-help">
				<span>¿No sabes qué categoría elegir?</span>
				<a href="https://wa.me/56912345678?text=Hola%2C%20necesito%20ayuda%20para%20elegir%20un%20equipo" class="btn-hero-primary" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp"></i> Habla con un especialista</a>
			</div>
		</div>
	</section>
</main>

<?php get_footer();
