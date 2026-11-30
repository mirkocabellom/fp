<?php
/** Site footer. @package FluidPump */
?>
<footer class="footer">
	<div class="container site-container">
		<div class="row g-4">
			<div class="col-lg-4">
				<div class="mb-3">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/LOGO.png' ); ?>" alt="FluidPump" class="footer-logo">
				</div>
				<p>Soluciones integrales en equipos de bombeo y mantención industrial. Más de 8 años de experiencia respaldando a edificios, parcelas e industrias en Chile.</p>
				<div class="social-links">
					<a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
					<a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
					<a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
				</div>
			</div>
			<div class="col-lg-2 col-md-4">
				<h5>Enlaces</h5>
				<ul>
					<li><a href="<?php echo esc_url( home_url( '/#inicio' ) ); ?>"><i class="fas fa-chevron-right"></i> Inicio</a></li>
					<li><a href="<?php echo esc_url( home_url( '/#nosotros' ) ); ?>"><i class="fas fa-chevron-right"></i> Nosotros</a></li>
					<li><a href="<?php echo esc_url( home_url( '/#servicios' ) ); ?>"><i class="fas fa-chevron-right"></i> Servicios</a></li>
					<li><a href="<?php echo esc_url( fluidpump_shop_url() ); ?>"><i class="fas fa-chevron-right"></i> Productos</a></li>
					<li><a href="<?php echo esc_url( home_url( '/#testimonios' ) ); ?>"><i class="fas fa-chevron-right"></i> Casos de Éxito</a></li>
				</ul>
			</div>
			<div class="col-lg-3 col-md-4">
				<h5>Servicios</h5>
				<ul>
					<li><i class="fas fa-wrench"></i> Mantención Preventiva</li>
					<li><i class="fas fa-tools"></i> Servicio Técnico</li>
					<li><i class="fas fa-water"></i> Pozos Profundos</li>
					<li><i class="fas fa-bolt"></i> Tableros Eléctricos</li>
					<li><i class="fas fa-solar-panel"></i> Equipos Solares</li>
				</ul>
			</div>
			<div class="col-lg-3 col-md-4">
				<h5>Contacto</h5>
				<ul>
					<li><i class="fas fa-map-marker-alt"></i> Santiago, Chile</li>
					<li><i class="fas fa-phone-alt"></i> +56 9 1234 5678</li>
					<li><i class="fab fa-whatsapp"></i> WhatsApp 24/7</li>
					<li><i class="fas fa-envelope"></i> ventas@fluidpump.cl</li>
					<li><i class="fas fa-clock"></i> Lun - Vie: 8:00 - 18:00</li>
				</ul>
			</div>
		</div>
		<div class="footer-bottom">
			<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> FluidPump. Todos los derechos reservados. | Soluciones en Bombeo para Chile.</p>
		</div>
	</div>
</footer>

<a href="https://wa.me/56912345678?text=Hola%2C%20necesito%20informaci%C3%B3n%20sobre%20servicios%20de%20bombeo" class="whatsapp-fab" target="_blank" rel="noopener noreferrer" title="Chatea con nosotros por WhatsApp" aria-label="Chatea con nosotros por WhatsApp">
	<i class="fab fa-whatsapp"></i>
</a>

<?php wp_footer(); ?>
</body>
</html>
