<?php
/**
 * Soluciones por industria (página con slug "soluciones").
 *
 * @package FluidPump
 */
defined( 'ABSPATH' ) || exit;

get_header();

$theme_uri      = get_template_directory_uri();
$shop_url       = fluidpump_shop_url();
$soluciones_url = fluidpump_page_url( 'soluciones' );
?>

<main id="industrySolution" data-industry="edificios">
	<header class="solution-hero" id="solutionHero" style="--solution-image:url('<?php echo esc_url( $theme_uri . '/assets/img/pexels-1.jpg' ); ?>')">
		<div class="container site-container solution-hero-content">
			<nav aria-label="<?php esc_attr_e( 'Ruta de navegación', 'fluidpump' ); ?>">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Inicio</a></li>
					<li class="breadcrumb-item"><a href="<?php echo esc_url( $soluciones_url ); ?>">Soluciones</a></li>
					<li class="breadcrumb-item active" id="solutionBreadcrumb" aria-current="page">Edificios y Condominios</li>
				</ol>
			</nav>
			<span class="section-eyebrow">Soluciones por industria</span>
			<h1 id="solutionTitle">Edificios y Condominios</h1>
			<p id="solutionIntro">Venta y dimensionamiento de equipos para sistemas de impulsión, con instalación y mantención para asegurar la continuidad del suministro.</p>
			<a id="solutionPrimaryCta" href="<?php echo esc_url( add_query_arg( 'categoria', 'estanques', $shop_url ) ); ?>" class="btn-hero-primary"><i class="fas fa-boxes-stacked"></i> Ver equipos relacionados</a>
		</div>
	</header>

	<nav class="industry-switcher" aria-label="<?php esc_attr_e( 'Seleccionar industria', 'fluidpump' ); ?>">
		<div class="container site-container">
			<a href="<?php echo esc_url( add_query_arg( 'industria', 'edificios', $soluciones_url ) ); ?>" data-industry-tab="edificios"><i class="fas fa-building"></i> Edificios y Condominios</a>
			<a href="<?php echo esc_url( add_query_arg( 'industria', 'agricultura', $soluciones_url ) ); ?>" data-industry-tab="agricultura"><i class="fas fa-tractor"></i> Sector Agrícola</a>
			<a href="<?php echo esc_url( add_query_arg( 'industria', 'industrias', $soluciones_url ) ); ?>" data-industry-tab="industrias"><i class="fas fa-industry"></i> Industrias y Plantas</a>
		</div>
	</nav>

	<section class="solution-overview section-padding">
		<div class="container site-container">
			<div class="row g-5">
				<div class="col-lg-6">
					<span class="section-eyebrow">Desafíos operativos</span>
					<h2 id="challengeTitle">Continuidad, presión y eficiencia en cada edificio</h2>
					<p id="challengeCopy">Las variaciones de demanda, las fallas inesperadas y la falta de mantención pueden interrumpir el suministro y afectar a toda una comunidad.</p>
					<ul class="solution-checklist" id="challengeList">
						<li><i class="fas fa-check"></i><span>Presión estable en todos los pisos y horarios.</span></li>
						<li><i class="fas fa-check"></i><span>Menos detenciones imprevistas y costos de emergencia.</span></li>
						<li><i class="fas fa-check"></i><span>Equipos dimensionados para la demanda real del edificio.</span></li>
					</ul>
				</div>
				<div class="col-lg-6">
					<div class="solution-panel">
						<span class="section-eyebrow">Respuesta FluidPump</span>
						<h2 id="responseTitle">Equipos, ingeniería e instalación</h2>
						<p id="responseCopy">Dimensionamos proyectos de impulsión, preparamos planimetría y suministramos equipos; la instalación y mantención en terreno respaldan cada solución.</p>
						<div class="solution-service-list" id="serviceList">
							<div><i class="fas fa-gauge-high"></i><span>Dimensionamiento y planimetría</span></div>
							<div><i class="fas fa-screwdriver-wrench"></i><span>Venta, instalación y puesta en marcha</span></div>
							<div><i class="fas fa-calendar-check"></i><span>Contratos de mantención preventiva</span></div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="solution-context" aria-label="<?php esc_attr_e( 'Trabajo técnico en sistema de bombeo', 'fluidpump' ); ?>">
		<div class="container site-container solution-context-inner">
			<img src="<?php echo esc_url( $theme_uri . '/assets/img/pexels-1.jpg' ); ?>" alt="<?php echo esc_attr__( 'Técnico inspeccionando una instalación de bombeo y tuberías hidráulicas', 'fluidpump' ); ?>" width="1200" height="800" loading="lazy" decoding="async">
			<div>
				<span class="section-eyebrow">Operación y respaldo técnico</span>
				<h2>Equipos confiables, sistemas inspeccionados</h2>
				<p>Diseñamos sistemas hidráulicos y de impulsión según cada aplicación, incluyendo planimetría y alternativas con energías renovables. La instalación y mantención preventiva apoyan su continuidad operacional.</p>
			</div>
		</div>
	</section>

	<section class="application-assistant" aria-labelledby="applicationAssistantTitle">
		<div class="container site-container application-assistant-inner">
			<div>
				<span class="section-eyebrow">Asistente rápido</span>
				<h2 id="applicationAssistantTitle">¿Qué necesitas mover?</h2>
				<p id="applicationSuggestion" aria-live="polite">Elige una aplicación y te llevamos a la categoría recomendada.</p>
			</div>
			<label class="visually-hidden" for="applicationType"><?php esc_html_e( 'Aplicación de bombeo', 'fluidpump' ); ?></label>
			<select id="applicationType" class="application-select">
				<option value="">Selecciona una aplicación</option>
				<option value="estanques">Edificio / Presurización</option>
				<option value="pozo">Pozo Profundo / Riego</option>
				<option value="achique">Achique / Industria</option>
			</select>
			<a class="application-go" id="applicationGo" href="<?php echo esc_url( $shop_url ); ?>" aria-disabled="true">Ver recomendación <i class="fas fa-arrow-right"></i></a>
		</div>
	</section>

	<section class="solution-products section-padding">
		<div class="container site-container">
			<div class="section-title"><h2>Productos relacionados</h2><p id="productsIntro">Categorías y equipos para implementar esta solución.</p></div>
			<div class="solution-product-grid" id="solutionProducts">
				<a class="solution-product-card" href="<?php echo esc_url( add_query_arg( 'categoria', 'estanques', $shop_url ) ); ?>"><span class="solution-product-icon"><i class="fas fa-water"></i></span><strong>Estanques y presurización</strong><span>Sistemas hidroneumáticos, estanques y accesorios de presión.</span><em>Ver categoría <i class="fas fa-arrow-right"></i></em></a>
				<a class="solution-product-card" href="<?php echo esc_url( add_query_arg( 'categoria', 'tableros', $shop_url ) ); ?>"><span class="solution-product-icon"><i class="fas fa-sliders"></i></span><strong>Tableros y control</strong><span>Protección y automatización para equipos de presión.</span><em>Ver categoría <i class="fas fa-arrow-right"></i></em></a>
				<a class="solution-product-card" href="<?php echo esc_url( add_query_arg( 'categoria', 'superficie', $shop_url ) ); ?>"><span class="solution-product-icon"><i class="fas fa-gears"></i></span><strong>Bombas de superficie</strong><span>Alternativas para redes de abastecimiento y refuerzo.</span><em>Ver categoría <i class="fas fa-arrow-right"></i></em></a>
			</div>
			<div class="solution-bottom-cta">
				<div>
					<h2>¿Necesitas dimensionar tu sistema?</h2>
					<p>Cuéntanos sobre tu proyecto y te orientamos con una alternativa adecuada.</p>
				</div>
				<a id="solutionCatalogCta" href="<?php echo esc_url( add_query_arg( 'categoria', 'estanques', $shop_url ) ); ?>" class="btn-hero-primary">Explorar catálogo <i class="fas fa-arrow-right"></i></a>
				<a href="https://wa.me/56912345678?text=Hola%2C%20necesito%20asesor%C3%ADa%20para%20una%20soluci%C3%B3n%20industrial" class="solution-whatsapp" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp"></i> Solicitar asesoría</a>
			</div>
		</div>
	</section>
</main>

<?php get_footer();
