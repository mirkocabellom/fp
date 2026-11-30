<?php
/**
 * Template Name: Contacto y Cotización
 * Template Post Type: page
 *
 * @package FluidPump
 */
defined( 'ABSPATH' ) || exit;

get_header();

$contact_status = isset( $_GET['estado'] ) && is_string( $_GET['estado'] ) ? sanitize_key( wp_unslash( $_GET['estado'] ) ) : '';
$form_action    = admin_url( 'admin-post.php' );
?>

<main class="quotation-page section-padding">
	<div class="container site-container">
		<header class="quotation-heading">
			<span class="section-eyebrow"><?php esc_html_e( 'Contacto comercial', 'fluidpump' ); ?></span>
			<h1><?php esc_html_e( 'Cuéntanos sobre tu equipo o proyecto', 'fluidpump' ); ?></h1>
			<p><?php esc_html_e( 'Solicita cotizaciones de equipos, dimensionamiento y planimetría, proyectos de energías renovables o contratos de mantención en terreno.', 'fluidpump' ); ?></p>
		</header>

		<div class="quotation-layout">
			<section class="quotation-form-card" aria-labelledby="quotation-form-title">
				<h2 id="quotation-form-title"><?php esc_html_e( 'Enviar solicitud', 'fluidpump' ); ?></h2>

				<?php if ( 'enviado' === $contact_status ) : ?>
					<div class="quotation-notice quotation-notice-success" role="status"><?php esc_html_e( 'Recibimos tu solicitud. El equipo comercial se pondrá en contacto contigo.', 'fluidpump' ); ?></div>
				<?php elseif ( 'error' === $contact_status ) : ?>
					<div class="quotation-notice quotation-notice-error" role="alert"><?php esc_html_e( 'Revisa los campos obligatorios y vuelve a enviar tu solicitud.', 'fluidpump' ); ?></div>
				<?php elseif ( 'envio' === $contact_status ) : ?>
					<div class="quotation-notice quotation-notice-error" role="alert"><?php esc_html_e( 'No pudimos enviar la solicitud en este momento. Inténtalo nuevamente o contáctanos por WhatsApp.', 'fluidpump' ); ?></div>
				<?php endif; ?>

				<form class="quotation-form" action="<?php echo esc_url( $form_action ); ?>" method="post">
					<input type="hidden" name="action" value="fluidpump_cotizacion">
					<?php wp_nonce_field( 'fluidpump_cotizacion', 'fluidpump_cotizacion_nonce' ); ?>

					<div class="quotation-fields-grid">
						<div class="quotation-field">
							<label for="quotationName"><?php esc_html_e( 'Nombre completo', 'fluidpump' ); ?> <span aria-hidden="true">*</span></label>
							<input id="quotationName" name="nombre" type="text" autocomplete="name" required>
						</div>
						<div class="quotation-field">
							<label for="quotationCompany"><?php esc_html_e( 'Empresa / Organización / Campo', 'fluidpump' ); ?></label>
							<input id="quotationCompany" name="empresa" type="text" autocomplete="organization">
						</div>
						<div class="quotation-field">
							<label for="quotationEmail"><?php esc_html_e( 'Correo electrónico', 'fluidpump' ); ?> <span aria-hidden="true">*</span></label>
							<input id="quotationEmail" name="correo" type="email" autocomplete="email" required>
						</div>
						<div class="quotation-field">
							<label for="quotationPhone"><?php esc_html_e( 'Teléfono', 'fluidpump' ); ?></label>
							<input id="quotationPhone" name="telefono" type="tel" autocomplete="tel">
						</div>
						<div class="quotation-field">
							<label for="quotationSector"><?php esc_html_e( 'Sector', 'fluidpump' ); ?> <span aria-hidden="true">*</span></label>
							<select id="quotationSector" name="sector" required>
								<option value="" selected disabled><?php esc_html_e( 'Selecciona un sector', 'fluidpump' ); ?></option>
								<option value="Industrias y Plantas"><?php esc_html_e( 'Industrias y Plantas', 'fluidpump' ); ?></option>
								<option value="Sector Agrícola"><?php esc_html_e( 'Sector Agrícola', 'fluidpump' ); ?></option>
								<option value="Edificios y Condominios"><?php esc_html_e( 'Edificios y Condominios', 'fluidpump' ); ?></option>
								<option value="Otro"><?php esc_html_e( 'Otro', 'fluidpump' ); ?></option>
							</select>
						</div>
						<div class="quotation-field">
							<label for="quotationType"><?php esc_html_e( 'Tipo de solicitud', 'fluidpump' ); ?> <span aria-hidden="true">*</span></label>
							<select id="quotationType" name="tipo_solicitud" required>
								<option value="" selected disabled><?php esc_html_e( 'Selecciona una solicitud', 'fluidpump' ); ?></option>
								<option value="Cotización de Equipos"><?php esc_html_e( 'Cotización de Equipos', 'fluidpump' ); ?></option>
								<option value="Dimensionamiento y Planimetría"><?php esc_html_e( 'Dimensionamiento y Planimetría', 'fluidpump' ); ?></option>
								<option value="Proyecto de Energías Renovables"><?php esc_html_e( 'Proyecto de Energías Renovables', 'fluidpump' ); ?></option>
								<option value="Contrato de Mantención / Terreno"><?php esc_html_e( 'Contrato de Mantención / Terreno', 'fluidpump' ); ?></option>
								<option value="Consulta General"><?php esc_html_e( 'Consulta General', 'fluidpump' ); ?></option>
							</select>
						</div>
						<div class="quotation-field quotation-field-wide">
							<label for="quotationDetails"><?php esc_html_e( 'Detalles del proyecto o requerimiento', 'fluidpump' ); ?> <span aria-hidden="true">*</span></label>
							<textarea id="quotationDetails" name="detalles" rows="6" placeholder="<?php esc_attr_e( 'Indica caudal, altura manométrica, potencia, planos disponibles o equipos de interés.', 'fluidpump' ); ?>" required></textarea>
						</div>
					</div>

					<button class="quotation-submit" type="submit"><i class="fas fa-paper-plane" aria-hidden="true"></i> <?php esc_html_e( 'Enviar solicitud de cotización', 'fluidpump' ); ?></button>
				</form>
			</section>

			<aside class="quotation-contact-card" aria-labelledby="quotation-contact-title">
				<span class="section-eyebrow"><?php esc_html_e( 'Atención comercial', 'fluidpump' ); ?></span>
				<h2 id="quotation-contact-title"><?php esc_html_e( 'Hablemos de tu proyecto', 'fluidpump' ); ?></h2>
				<p><?php esc_html_e( 'Para cotizaciones formales, planimetría y proyectos, envía tu solicitud desde el formulario. También puedes escribirnos directamente para una consulta ágil.', 'fluidpump' ); ?></p>
				<div class="quotation-contact-detail">
					<i class="fas fa-envelope" aria-hidden="true"></i>
					<div><strong><?php esc_html_e( 'Correo comercial', 'fluidpump' ); ?></strong><span><?php esc_html_e( 'ventas@fluidpump.cl', 'fluidpump' ); ?></span></div>
				</div>
				<div class="quotation-contact-detail">
					<i class="fas fa-map-marker-alt" aria-hidden="true"></i>
					<div><strong><?php esc_html_e( 'Cobertura', 'fluidpump' ); ?></strong><span><?php esc_html_e( 'Proyectos y despachos en todo Chile', 'fluidpump' ); ?></span></div>
				</div>
				<div class="quotation-contact-detail">
					<i class="fas fa-clock" aria-hidden="true"></i>
					<div><strong><?php esc_html_e( 'Horario comercial', 'fluidpump' ); ?></strong><span><?php esc_html_e( 'Lunes a viernes, 8:00–18:00', 'fluidpump' ); ?></span></div>
				</div>
				<a class="quotation-whatsapp" href="https://wa.me/56912345678?text=Hola%2C%20quiero%20consultar%20por%20equipos%20o%20un%20proyecto" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp" aria-hidden="true"></i> <?php esc_html_e( 'Consulta rápida por WhatsApp', 'fluidpump' ); ?></a>
			</aside>
		</div>
	</div>
</main>

<?php get_footer();
