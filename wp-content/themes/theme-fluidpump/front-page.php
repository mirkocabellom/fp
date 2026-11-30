<?php
/** Front page template. @package FluidPump */
defined( 'ABSPATH' ) || exit;

get_header();

$theme_uri      = get_template_directory_uri();
$shop_url       = fluidpump_shop_url();
$soluciones_url = fluidpump_page_url( 'soluciones' );
$categorias_url = fluidpump_page_url( 'categorias' );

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
		'intro'       => 'Presurización y continuidad de servicio.',
		'detail_title' => 'Sistemas confiables para cada comunidad',
		'detail'      => 'Salas de bombas, equipos de presión constante y mantención preventiva para reducir fallas y asegurar el suministro.',
		'action'      => 'Explorar soluciones',
	),
	array(
		'key'         => 'agricultura',
		'image'       => 'pexels-2.jpg',
		'kicker'      => 'Agua y riego',
		'title'       => 'Agricultura y Parcelas',
		'intro'       => 'Captación, bombeo y eficiencia hídrica.',
		'detail_title' => 'Agua donde tu proyecto la necesita',
		'detail'      => 'Pozos profundos, bombeo solar y soluciones de riego dimensionadas para parcelas y faenas agrícolas.',
		'action'      => 'Explorar soluciones',
	),
	array(
		'key'         => 'industrias',
		'image'       => 'pexels-3.jpg',
		'kicker'      => 'Operación industrial',
		'title'       => 'Industrias y Plantas',
		'intro'       => 'Control, potencia y soporte técnico.',
		'detail_title' => 'Respaldo técnico para operaciones exigentes',
		'detail'      => 'Sistemas hidráulicos, tableros eléctricos y servicio técnico 24/7 para mantener tus procesos en marcha.',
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
						<i class="fas fa-shield-alt"></i> Servicio Técnico Certificado en Chile
					</div>
					<h1>Soluciones Integrales en <span>Equipos de Bombeo</span> y Mantención Industrial</h1>
					<p class="lead">Venta, instalación y servicio técnico especializado para edificios, parcelas e industrias en todo Chile. Respuesta inmediata ante emergencias.</p>
					<div class="hero-buttons">
						<a href="<?php echo esc_url( home_url( '/#servicios' ) ); ?>" class="btn-hero-primary">
							<i class="fas fa-cogs"></i> Ver Servicios y Mantención
						</a>
						<a href="<?php echo esc_url( $shop_url ); ?>" class="btn-hero-outline">
							<i class="fas fa-boxes-stacked"></i> Explorar Catálogo
						</a>
					</div>
				</div>
			</div>
		</div>
		<div class="hero-floating-card d-none d-lg-block">
			<div class="card-icon"><i class="fab fa-whatsapp"></i></div>
			<h5>Soporte Técnico Inmediato</h5>
			<p>Resolvemos tu emergencia en minutos. Atención directa por WhatsApp.</p>
			<a href="https://wa.me/56912345678?text=Necesito%20ayuda%20con%20una%20bomba" class="btn-whatsapp" target="_blank" rel="noopener noreferrer">
				<i class="fab fa-whatsapp"></i> Chat Ahora
			</a>
		</div>
	</section>

	<!-- TRUST BAND -->
	<section class="trust-band section-padding">
		<div class="container site-container">
			<div class="row g-4">
				<div class="col-6 col-lg-3">
					<div class="trust-card reveal">
						<div class="trust-icon"><i class="fas fa-award"></i></div>
						<h3 class="counter" data-target="8">0</h3>
						<p>+8 Años de Experiencia</p>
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

	<!-- SERVICES -->
	<section class="services-section section-padding" id="servicios">
		<div class="container site-container">
			<div class="section-title reveal">
				<h2>Nuestros Servicios</h2>
				<p>Soluciones especializadas para cada necesidad de bombeo y mantención industrial</p>
			</div>
			<div class="row g-4">
				<div class="col-md-6 col-lg-3">
					<div class="service-card reveal">
						<div class="card-top"></div>
						<div class="card-body">
							<div class="icon-wrap"><i class="fas fa-wrench"></i></div>
							<h5>Mantención Preventiva de Salas de Bombas</h5>
							<p>Servicio completo de mantención para edificios y condominios. Evitamos fallas costosas con revisiones programadas.</p>
							<a href="https://wa.me/56912345678?text=Quiero%20cotizar%20mantenci%C3%B3n" class="btn-more" target="_blank" rel="noopener noreferrer">Cotizar Ahora <i class="fas fa-arrow-right"></i></a>
						</div>
					</div>
				</div>
				<div class="col-md-6 col-lg-3">
					<div class="service-card reveal">
						<div class="card-top"></div>
						<div class="card-body">
							<div class="icon-wrap"><i class="fas fa-tools"></i></div>
							<h5>Reparación y Servicio Técnico</h5>
							<p>Diagnóstico preciso y reparación de todo tipo de bombas. Repuestos originales con garantía total.</p>
							<a href="https://wa.me/56912345678?text=Necesito%20reparaci%C3%B3n" class="btn-more" target="_blank" rel="noopener noreferrer">Cotizar Ahora <i class="fas fa-arrow-right"></i></a>
						</div>
					</div>
				</div>
				<div class="col-md-6 col-lg-3">
					<div class="service-card reveal">
						<div class="card-top"></div>
						<div class="card-body">
							<div class="icon-wrap"><i class="fas fa-water"></i></div>
							<h5>Instalación de Pozos Profundos</h5>
							<p>Instalación de bombas sumergibles y pozos profundos para sectores agrícolas, parcelas e industrias.</p>
							<a href="https://wa.me/56912345678?text=Quiero%20instalar%20pozo" class="btn-more" target="_blank" rel="noopener noreferrer">Cotizar Ahora <i class="fas fa-arrow-right"></i></a>
						</div>
					</div>
				</div>
				<div class="col-md-6 col-lg-3">
					<div class="service-card reveal">
						<div class="card-top"></div>
						<div class="card-body">
							<div class="icon-wrap"><i class="fas fa-bolt"></i></div>
							<h5>Sistemas Hidráulicos y Tableros</h5>
							<p>Diseño, instalación y mantención de sistemas hidráulicos y tableros eléctricos de control.</p>
							<a href="https://wa.me/56912345678?text=Necesito%20tablero" class="btn-more" target="_blank" rel="noopener noreferrer">Cotizar Ahora <i class="fas fa-arrow-right"></i></a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- MARCAS ALIADAS -->
	<section class="brand-strip section-padding" aria-labelledby="brand-strip-title">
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
				<p>Explora soluciones diseñadas para las necesidades de tu operación.</p>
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

	<!-- TIENDA BANNER -->
	<section class="tienda-banner section-padding" id="tienda-banner">
		<svg class="hydraulic-wave dark-section-wave catalog-wave" viewBox="0 0 1440 72" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 H1440 V26 C1260,58 1130,60 960,38 C770,13 650,10 470,38 C300,64 150,58 0,28 Z"></path></svg>
		<div class="container site-container">
			<div class="row align-items-center g-5">
				<div class="col-lg-7">
					<span class="banner-badge">TIENDA ONLINE &amp; CATÁLOGO</span>
					<h2>Encuentra Equipos de Bombeo y Repuestos Técnicos</h2>
					<p class="banner-desc">Catálogo profesional con las mejores marcas: bombas sumergibles, tableros eléctricos, variadores de frecuencia, equipos solares y más. Envíos a todo Chile y asesoría técnica garantizada.</p>
					<ul class="category-tags">
						<li><a href="<?php echo esc_url( add_query_arg( 'categoria', 'pozo', $shop_url ) ); ?>"><i class="fas fa-water"></i> Bombas de Pozo Profundo</a></li>
						<li><a href="<?php echo esc_url( add_query_arg( 'categoria', 'tableros', $shop_url ) ); ?>"><i class="fas fa-microchip"></i> Tableros y Control</a></li>
						<li><a href="<?php echo esc_url( add_query_arg( 'q', 'solar', $shop_url ) ); ?>"><i class="fas fa-solar-panel"></i> Equipos Solares</a></li>
						<li><a href="<?php echo esc_url( add_query_arg( 'q', 'piscina', $shop_url ) ); ?>"><i class="fas fa-swimming-pool"></i> Sistemas de Piscina</a></li>
					</ul>
					<a href="<?php echo esc_url( $categorias_url ); ?>" class="btn-tienda">Explorar Catálogo Completo <i class="fas fa-arrow-right"></i></a>
				</div>
				<div class="col-lg-5">
					<div class="banner-image">
						<img src="<?php echo esc_url( $theme_uri . '/assets/img/pexels-3.jpg' ); ?>" alt="Sala de bombas industrial moderna con equipo técnico de acero inoxidable" class="img-fluid">
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- WHY US -->
	<section class="why-section section-padding" id="nosotros">
		<div class="container site-container">
			<div class="section-title reveal">
				<h2>¿Por Qué Elegirnos?</h2>
				<p>Más de 8 años respaldando la confianza de administradores y agricultores en todo Chile</p>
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
									<h6>Diagnóstico Certero</h6>
									<p>Utilizamos tecnología de última generación para identificar el problema real de tu sistema de bombeo.</p>
								</div>
							</div>
							<div class="why-item">
								<div class="check-icon"><i class="fas fa-check"></i></div>
								<div>
									<h6>Repuestos Originales</h6>
									<p>Trabajamos exclusivamente con repuestos y equipos originales que garantizan la más larga duración.</p>
								</div>
							</div>
							<div class="why-item">
								<div class="check-icon"><i class="fas fa-check"></i></div>
								<div>
									<h6>Técnicos Certificados</h6>
									<p>Nuestro equipo cuenta con certificaciones manufactureras y capacitación continua.</p>
								</div>
							</div>
							<div class="why-item">
								<div class="check-icon"><i class="fas fa-check"></i></div>
								<div>
									<h6>Respuesta Rápida ante Emergencias</h6>
									<p>Estamos disponibles 24/7 para resolver situaciones urgentes en menos de 2 horas.</p>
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
						<p>"Instalaron el sistema de bombeo solar en nuestra parcela de Viña del Mar. Excelente atención y el equipo funciona perfecto. Totalmente recomendados."</p>
						<div class="author">
							<div class="author-avatar">MG</div>
							<div class="author-info">
								<h6>Miguel González</h6>
								<span>Agricultor - Viña del Mar</span>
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
					<h2 class="mb-3">¿Tienes un problema urgente con la bomba de tu edificio?</h2>
					<p>No esperes más. Nuestro equipo técnico está disponible 24/7 para resolver tu emergencia al instante.</p>
				</div>
				<div class="col-lg-5 text-lg-end">
					<a href="https://wa.me/56912345678?text=URGENTE%3A%20Necesito%20ayuda%20con%20bomba%20de%20edificio" class="btn-emergency" target="_blank" rel="noopener noreferrer">
						<div class="emergency-pulse"></div>
						<i class="fab fa-whatsapp"></i> Hablar con un Asesor Ahora
					</a>
				</div>
			</div>
		</div>
	</section>

<?php get_footer();
