<?php
/** Native page template, including WooCommerce content pages. @package FluidPump */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="primary" class="site-main container py-5">
	<?php while ( have_posts() ) : the_post(); ?>
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<?php if ( ! is_front_page() ) : ?><h1 class="entry-title mb-4"><?php the_title(); ?></h1><?php endif; ?>
			<div class="entry-content">
				<?php the_content(); wp_link_pages( array( 'before' => '<nav class="page-links">' . esc_html__( 'Páginas:', 'fluidpump' ), 'after' => '</nav>' ) ); ?>
			</div>
		</article>
	<?php endwhile; ?>
</main>
<?php get_footer();
