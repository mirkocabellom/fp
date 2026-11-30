<?php
/** Front page template. @package FluidPump */
defined( 'ABSPATH' ) || exit;

get_header();

$theme_uri      = get_template_directory_uri();
$shop_url       = fluidpump_shop_url();
$soluciones_url = fluidpump_page_url( 'soluciones' );
$categorias_url = fluidpump_page_url( 'categorias' );
$cotizacion_url = fluidpump_page_url( 'cotizacion' );

$brand_logos = array(
	'pedrollo-logo-chile-removebg-preview.png'         => 'Pedrollo',
	'Logo_Bestflow-removebg-preview.png'               => 'Bestflow',
	'LOGO-VAREM-removebg-preview.png'                  => 'Varem',
	'Logo_Ebara-removebg-preview.png'                  => 'Ebara',
	'Logo-rainbird.png'                                => 'Rain Bird',
	'Logo_Zenit-removebg-preview.png'                  => 'Zenit',
	'Logo_Nastec-removebg-preview.png'                 => 'Nastec',
	'Logo_Emaux-removebg-preview-1.png'                => 'Emaux',
	'Logo_Flowmak-removebg-preview.png'                => 'Flowmak',
	'Logo_Meudy-removebg-preview.png'                  => 'Meudy',
	'Logo_PM-removebg-preview.png'                     => 'PM',
	'Logo_Subline-removebg-preview.png'                => 'Subline',
	'Logo_Ulmax-removebg-preview.png'                  => 'Ulmax',
	'PS-LOGO-elentek-removebg-preview.png'             => 'Elentek',
	'Seko_Logo-removebg-preview.png'                   => 'Seko',
	'aquasystem1067-removebg-preview.png'              => 'Aquasystem',
	'bombas_cnp-removebg-preview.png'                  => 'CNP',
	'descarga-removebg-preview.png'                    => 'Marca de bombeo',
	'descarga__1_-removebg-preview.png'                => 'Marca de bombeo',
	'images__1_-removebg-preview.png'                  => 'Marca de bombeo',
	'LOGO-LEO-WEB-removebg-preview.png'                => 'LEO',
	'Logo-removebg-preview.png'                        => 'Marca asociada',
	'Bomba-Sumergible-Franklin-2-removebg-preview-1.png' => 'Franklin Electric',
	'reggiopuntobombas-01-01-1.png'                    => 'Reggio Punto Bombas',
);

$industries = array(
	array(
		'key'         => 'edificios',
		'image'       => 'pexels-1.jpg',
		'kicker'      => 'Edificación',
		'title'       => 'Edificios y Condominios',
		'intro'       => 'Salas de bombas, presurización y mantención.',
		'detail_title' => 'Sistemas confiables para cada comunidad',
		'detail'      => 'Suministro y dimensionamiento de equipos, presurización y contratos de mantención para asegurar el servicio en cada comunidad.',
		'action'      => 'Explorar soluciones',
	),
	array(
		'key'         => 'agricultura',
		'image'       => 'pexels-2.jpg',
		'kicker'      => 'Agua y riego',
		'title'       => 'Sector Agrícola',
		'intro'       => 'Riego tecnificado, pozos profundos y bombeo solar.',
		'detail_title' => 'Agua donde tu proyecto la necesita',
		'detail'      => 'Dimensionamiento y suministro de equipos para riego tecnificado, pozos profundos y proyectos de bombeo solar agrícola.',
		'action'      => 'Explorar soluciones',
	),
	array(
		'key'         => 'industrias',
		'image'       => 'pexels-3.jpg',
		'kicker'      => 'Operación industrial',
		'title'       => 'Industrias y Plantas',
		'intro'       => 'Suministro, dimensionamiento y control.',
		'detail_title' => 'Equipos y proyectos para operaciones exigentes',
		'detail'      => 'Apoyo en licitaciones, dimensionamiento, suministro de equipos y control para sistemas hidráulicos industriales.',
		'action'      => 'Ver equipos y control',
	),
);
?>

	<!-- HERO -->
	<section class="hero" id="inicio">
		<div class="hero-media" aria-hidden="true"></div>
		<div class="container site-container hero-content">
			<div class="row align-items-center">
				<div class="col-lg-7">
					<div class="hero-badge">
						<i class="fas fa-industry"></i> Tienda Industrial · Equipos y Proyectos en Todo Chile
					</div>
					<h1>Equipamiento de Bombeo y Soluciones Integrales en Sistemas de Impulsión</h1>
					<p class="lead">Dimensionamiento de proyectos, venta de equipos, instalación y contratos de mantención de salas de bombas. Red industrial, agrícola y domiciliaria en todo Chile, con respuesta inmediata ante emergencias.</p>
					<div class="hero-buttons">
						<a href="<?php echo esc_url( $shop_url ); ?>" class="btn-hero-primary">
							<i class="fas fa-boxes-stacked"></i> Explorar Catálogo de Equipos
						</a>
						<a href="https://wa.me/56912345678?text=Hola%2C%20quiero%20cotizar%20un%20proyecto%20o%20solicitar%20asesor%C3%ADa" class="btn-hero-outline" target="_blank" rel="noopener noreferrer">
							<i class="fab fa-whatsapp"></i> Cotizar Proyecto o Asesoría
						</a>
					</div>
				</div>
			</div>
		</div>
		<div class="hero-floating-card d-none d-lg-block">
			<div class="card-icon"><i class="fab fa-whatsapp"></i></div>
			<h5>Cotiza tu Equipo</h5>
			<p>Te ayudamos a seleccionar el equipo adecuado y coordinamos despacho a todo Chile.</p>
			<a href="https://wa.me/56912345678?text=Hola%2C%20quiero%20cotizar%20un%20equipo%20o%20proyecto%20de%20bombeo" class="btn-whatsapp" target="_blank" rel="noopener noreferrer">
				<i class="fab fa-whatsapp"></i> Cotizar por WhatsApp
			</a>
			<a class="hero-email-link" href="<?php echo esc_url( $cotizacion_url ); ?>">Completa el formulario de cotización</a>
		</div>
	</section>

	<!-- TRUST BAND -->
	<section class="trust-band section-padding" id="confianza">
		<div class="container site-container">
			<div class="row g-4">
				<div class="col-6 col-lg-3">
					<div class="trust-card reveal">
						<div class="trust-icon"><i class="fas fa-award"></i></div>
						<h3 class="counter" data-target="8">0</h3>
						<p>8+ Años de Experiencia</p>
					</div>
				</div>
				<div class="col-6 col-lg-3">
					<div class="trust-card reveal">
						<div class="trust-icon"><i class="fas fa-truck-fast"></i></div>
						<h3>100%</h3>
						<p>Despacho a Todo Chile</p>
					</div>
				</div>
				<div class="col-6 col-lg-3">
					<div class="trust-card reveal">
						<div class="trust-icon"><i class="fas fa-user-gear"></i></div>
						<h3>24/7</h3>
						<p>Atención Especializada</p>
					</div>
				</div>
				<div class="col-6 col-lg-3">
					<div class="trust-card reveal">
						<div class="trust-icon"><i class="fas fa-certificate"></i></div>
						<h3>100%</h3>
						<p>Garantía de Servicio</p>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- TIENDA BANNER -->
	<section class="tienda-banner section-padding" id="tienda-banner">
		<svg class="hydraulic-wave dark-section-wave catalog-wave" viewBox="0 0 1440 72" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 H1440 V26 C1260,58 1130,60 960,38 C770,13 650,10 470,38 C300,64 150,58 0,28 Z"></path></svg>
		<div class="container site-container">
			<div class="row align-items-center g-5">
				<div class="col-lg-7">
					<span class="banner-badge">TIENDA ONLINE &amp; CATÁLOGO</span>
					<h2>Tienda Industrial de Equipos de Bombeo y Sistemas de Impulsión</h2>
					<p class="banner-desc">Explora un catálogo de 500–580 equipos, repuestos y soluciones para proyectos industriales, agrícolas y domiciliarios. Nuestro equipo te apoya con selección técnica y despacho a todo Chile.</p>
					<ul class="category-tags">
						<li><a href="<?php echo esc_url( add_query_arg( 'categoria', 'pozo', $shop_url ) ); ?>"><i class="fas fa-water"></i> Bombas de Pozo Profundo</a></li>
						<li><a href="<?php echo esc_url( add_query_arg( 'categoria', 'superficie', $shop_url ) ); ?>"><i class="fas fa-gears"></i> Bombas de Superficie</a></li>
						<li><a href="<?php echo esc_url( add_query_arg( 'categoria', 'achique', $shop_url ) ); ?>"><i class="fas fa-droplet"></i> Achique y Drenaje</a></li>
						<li><a href="<?php echo esc_url( add_query_arg( 'categoria', 'tableros', $shop_url ) ); ?>"><i class="fas fa-microchip"></i> Tableros y Control</a></li>
						<li><a href="<?php echo esc_url( add_query_arg( 'categoria', 'estanques', $shop_url ) ); ?>"><i class="fas fa-gauge-high"></i> Estanques y Presurización</a></li>
						<li><a href="<?php echo esc_url( add_query_arg( 'q', 'solar', $shop_url ) ); ?>"><i class="fas fa-solar-panel"></i> Bombeo Solar</a></li>
						<li><a href="<?php echo esc_url( add_query_arg( 'categoria', 'accesorios', $shop_url ) ); ?>"><i class="fas fa-screwdriver-wrench"></i> Accesorios e Insumos</a></li>
					</ul>
					<a href="<?php echo esc_url( $shop_url ); ?>" class="btn-tienda">Ir a la Tienda Completa <i class="fas fa-arrow-right"></i></a>
					<a href="<?php echo esc_url( $categorias_url ); ?>" class="btn-hero-outline">Explorar por Categorías <i class="fas fa-arrow-right"></i></a>
				</div>
				<div class="col-lg-5">
					<div class="banner-image">
						<img src="<?php echo esc_url( $theme_uri . '/assets/img/pexels-3.jpg' ); ?>" alt="Sala de bombas industrial moderna con equipo técnico de acero inoxidable" class="img-fluid">
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- SERVICES -->
	<section class="services-section section-padding" id="servicios">
		<div class="container site-container">
			<div class="section-title reveal">
				<h2>Ingeniería, Proyectos y Respaldo en Terreno</h2>
				<p>El plus técnico que acompaña cada equipo: desde la planimetría y el dimensionamiento hasta la instalación y mantención preventiva. Solicita cotizaciones formales y proyectos de energías renovables mediante el <a href="<?php echo esc_url( $cotizacion_url ); ?>">formulario de cotización</a> o por <a href="https://wa.me/56912345678?text=Hola%2C%20quiero%20cotizar%20un%20proyecto%20de%20bombeo" target="_blank" rel="noopener noreferrer">WhatsApp</a>.</p>
			</div>
			<div class="row g-4">
				<div class="col-md-6 col-lg-3">
					<div class="service-card reveal">
						<div class="card-top"></div>
						<div class="card-body">
							<div class="icon-wrap"><i class="fas fa-wrench"></i></div>
							<h5>Dimensionamiento y Planimetría de Proyectos</h5>
							<p>Cálculo hidráulico, planimetría técnica y selección de equipos para proyectos de impulsión industriales, agrícolas y domiciliarios.</p>
							<a href="https://wa.me/56912345678?text=Hola%2C%20quiero%20cotizar%20un%20proyecto%20de%20impulsi%C3%B3n" class="btn-more" target="_blank" rel="noopener noreferrer">Cotizar Ahora <i class="fas fa-arrow-right"></i></a>
						</div>
					</div>
				</div>
				<div class="col-md-6 col-lg-3">
					<div class="service-card reveal">
						<div class="card-top"></div>
						<div class="card-body">
							<div class="icon-wrap"><i class="fas fa-tools"></i></div>
							<h5>Proyectos de Energías Renovables y Bombeo Solar</h5>
							<p>Diseño y suministro de sistemas de bombeo solar fotovoltaico y soluciones de eficiencia energética para una operación continua.</p>
							<a href="https://wa.me/56912345678?text=Hola%2C%20quiero%20cotizar%20un%20proyecto%20de%20bombeo%20solar" class="btn-more" target="_blank" rel="noopener noreferrer">Cotizar Ahora <i class="fas fa-arrow-right"></i></a>
						</div>
					</div>
				</div>
				<div class="col-md-6 col-lg-3">
					<div class="service-card reveal">
						<div class="card-top"></div>
						<div class="card-body">
							<div class="icon-wrap"><i class="fas fa-water"></i></div>
							<h5>Contratos de Mantención de Salas de Bombas</h5>
							<p>Mantenciones preventivas en salas de bombas y sistemas de impulsión para evitar detenciones y extender la vida útil de los equipos.</p>
							<a href="https://wa.me/56912345678?text=Hola%2C%20quiero%20cotizar%20un%20contrato%20de%20mantenci%C3%B3n" class="btn-more" target="_blank" rel="noopener noreferrer">Cotizar Ahora <i class="fas fa-arrow-right"></i></a>
						</div>
					</div>
				</div>
				<div class="col-md-6 col-lg-3">
					<div class="service-card reveal">
						<div class="card-top"></div>
						<div class="card-body">
							<div class="icon-wrap"><i class="fas fa-bolt"></i></div>
							<h5>Instalación, Sistemas Hidráulicos y Servicio Técnico</h5>
							<p>Montaje en terreno, tableros eléctricos de control, pozos profundos y servicio técnico de bombas con respuesta ante emergencias.</p>
							<a href="https://wa.me/56912345678?text=Hola%2C%20quiero%20cotizar%20instalaci%C3%B3n%20y%20servicio%20t%C3%A9cnico%20de%20bombas" class="btn-more" target="_blank" rel="noopener noreferrer">Cotizar Ahora <i class="fas fa-arrow-right"></i></a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- MARCAS ALIADAS -->
	<section class="brand-strip section-padding" id="marcas" aria-labelledby="brand-strip-title">
		<div class="container site-container">
			<div class="section-title reveal">
				<h2 id="brand-strip-title">Marcas que respaldan cada solución</h2>
				<p>Equipos y componentes de fabricantes reconocidos para cada proyecto.</p>
			</div>
			<div class="brand-logos" aria-label="<?php esc_attr_e( 'Marcas y equipos representados en el catálogo', 'fluidpump' ); ?>">
				<?php foreach ( $brand_logos as $file => $alt ) : ?>
					<div class="brand-logo"><img src="<?php echo esc_url( $theme_uri . '/assets/img/emp/' . $file ); ?>" alt="<?php echo esc_attr( $alt ); ?>" loading="lazy"></div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- SOLUCIONES POR INDUSTRIA -->
	<section class="industry-section section-padding" id="industrias">
		<div class="container site-container">
			<div class="section-heading text-center">
				<span class="section-eyebrow">Experiencia para cada proyecto</span>
				<h2>Soluciones por Industria</h2>
				<p>Equipos, dimensionamiento y control para cada aplicación, con suministro y respaldo técnico en terreno.</p>
			</div>
			<div class="industry-grid">
				<?php foreach ( $industries as $industry ) : ?>
					<a class="industry-card" href="<?php echo esc_url( add_query_arg( 'industria', $industry['key'], $soluciones_url ) ); ?>" style="--industry-image:url('<?php echo esc_url( $theme_uri . '/assets/img/' . $industry['image'] ); ?>')">
						<span class="industry-base">
							<span class="industry-kicker"><?php echo esc_html( $industry['kicker'] ); ?></span>
							<strong><?php echo esc_html( $industry['title'] ); ?></strong>
							<span><?php echo esc_html( $industry['intro'] ); ?></span>
						</span>
						<span class="industry-detail">
							<strong><?php echo esc_html( $industry['detail_title'] ); ?></strong>
							<span><?php echo esc_html( $industry['detail'] ); ?></span>
							<span class="industry-action"><?php echo esc_html( $industry['action'] ); ?> <i class="fas fa-arrow-right"></i></span>
						</span>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- WHY US -->
	<section class="why-section section-padding" id="nosotros">
		<div class="container site-container">
			<div class="section-title reveal">
				<h2>¿Por Qué Elegirnos?</h2>
				<p>8+ Años de Experiencia: compras el equipo correcto, respaldado por ingenieros y técnicos que lo dimensionan, instalan y mantienen en terreno.</p>
			</div>
			<div class="why-content">
				<div class="row g-5 align-items-center">
					<div class="col-lg-6">
						<div class="why-image reveal">
							<img src="https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=700&amp;h=500&amp;fit=crop" alt="<?php echo esc_attr__( 'Técnico FluidPump', 'fluidpump' ); ?>">
							<div class="experience-badge">
								<span class="number">8+</span>
								<span class="label">Años de<br>Experiencia</span>
							</div>
						</div>
					</div>
					<div class="col-lg-6">
						<div class="why-list reveal">
							<div class="why-item">
								<div class="check-icon"><i class="fas fa-check"></i></div>
								<div>
									<h6>El Equipo Correcto para tu Proyecto</h6>
									<p>Nuestro equipo técnico dimensiona y selecciona los equipos según caudal, presión y condiciones de operación.</p>
								</div>
							</div>
							<div class="why-item">
								<div class="check-icon"><i class="fas fa-check"></i></div>
								<div>
									<h6>Ingeniería que Acompaña la Venta</h6>
									<p>Apoyamos proyectos con dimensionamiento hidráulico, planimetría y alternativas de energías renovables.</p>
								</div>
							</div>
							<div class="why-item">
								<div class="check-icon"><i class="fas fa-check"></i></div>
								<div>
									<h6>Instalación y Mantención en Terreno</h6>
									<p>Instalamos los sistemas y ofrecemos contratos de mantención preventiva para salas de bombas e impulsión.</p>
								</div>
							</div>
							<div class="why-item">
								<div class="check-icon"><i class="fas fa-check"></i></div>
								<div>
									<h6>Soporte para tu Operación</h6>
									<p>Servicio técnico de bombas y respuesta ante emergencias en redes industriales, agrícolas y domiciliarias.</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- TESTIMONIALS -->
	<section class="testimonials-section section-padding" id="testimonios">
		<div class="container site-container">
			<div class="section-title reveal">
				<h2>Casos de Éxito</h2>
				<p>La confianza de nuestros clientes es nuestro mayor respaldo</p>
			</div>
			<div class="row g-4">
				<div class="col-md-4">
					<div class="testimonial-card reveal">
						<div class="quote-icon"><i class="fas fa-quote-left"></i></div>
						<div class="stars">
							<i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
						</div>
						<p>"FluidPump salvó nuestra sala de bombas de un edificio de 120 departamentos. Llegaron en menos de una hora y solucionaron el problema el mismo día."</p>
						<div class="author">
							<div class="author-avatar">CR</div>
							<div class="author-info">
								<h6>Claudia Rojas</h6>
								<span>Administradora - Edif. Los Alerces, Las Condes</span>
							</div>
						</div>
					</div>
				</div>
				<div class="col-md-4">
					<div class="testimonial-card reveal">
						<div class="quote-icon"><i class="fas fa-quote-left"></i></div>
						<div class="stars">
							<i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
						</div>
						<p>"Instalaron el sistema de bombeo solar en nuestro campo agrícola en Viña del Mar. Mejoró la continuidad del riego y el equipo mantiene un funcionamiento estable."</p>
						<div class="author">
							<div class="author-avatar">MG</div>
							<div class="author-info">
								<h6>Miguel González</h6>
								<span>Productor agrícola - Viña del Mar</span>
							</div>
						</div>
					</div>
				</div>
				<div class="col-md-4">
					<div class="testimonial-card reveal">
						<div class="quote-icon"><i class="fas fa-quote-left"></i></div>
						<div class="stars">
							<i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
						</div>
						<p>"Llevan más de 3 años haciendo la mantención de nuestra planta industrial. Cero fallas, cero sorpresas. Son el partner técnico ideal para nosotros."</p>
						<div class="author">
							<div class="author-avatar">PS</div>
							<div class="author-info">
								<h6>Pablo Soto</h6>
								<span>Jefe de Planta - Ind. Alimenticias Sur</span>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- CTA EMERGENCY -->
	<section class="cta-emergency section-padding" id="contacto">
		<svg class="hydraulic-wave dark-section-wave emergency-wave" viewBox="0 0 1440 72" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 H1440 V28 C1260,58 1100,54 930,34 C750,14 600,12 420,38 C270,60 120,56 0,30 Z"></path></svg>
		<div class="container site-container position-relative" style="z-index:2;">
			<div class="row align-items-center">
				<div class="col-lg-7 mb-4 mb-lg-0">
					<h2 class="mb-3">Cotiza equipos, desarrolla proyectos y asegura su operación</h2>
					<p>Solicita una cotización de equipos, desarrolla un proyecto industrial o consulta por contratos de mantención de salas de bombas.</p>
				</div>
				<div class="col-lg-5 text-lg-end">
					<div class="contact-actions">
						<a href="<?php echo esc_url( $cotizacion_url ); ?>" class="btn-contact-email">
							<i class="fas fa-file-lines"></i> Formulario de Cotización
						</a>
						<a href="https://wa.me/56912345678?text=Hola%2C%20quiero%20cotizar%20equipos%2C%20desarrollar%20un%20proyecto%20o%20consultar%20mantenci%C3%B3n" class="btn-emergency" target="_blank" rel="noopener noreferrer">
							<div class="emergency-pulse"></div>
							<i class="fab fa-whatsapp"></i> Cotizar por WhatsApp
						</a>
					</div>
				</div>
			</div>
		</div>
	</section>

<?php get_footer();
