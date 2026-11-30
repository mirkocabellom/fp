<?php
/** Not found template. @package FluidPump */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="primary" class="container py-5 text-center">
	<h1><?php esc_html_e( 'No encontramos esa página', 'fluidpump' ); ?></h1>
	<p><?php esc_html_e( 'Puede que el enlace haya cambiado o que la página ya no exista.', 'fluidpump' ); ?></p>
	<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Volver al inicio', 'fluidpump' ); ?></a>
	<?php get_search_form(); ?>
</main>
<?php get_footer();
