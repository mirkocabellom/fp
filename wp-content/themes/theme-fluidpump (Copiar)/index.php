<?php
/** Main fallback template. @package FluidPump */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<main class="container py-5">
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class( 'mb-5' ); ?>>
				<h1><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
				<?php if ( has_post_thumbnail() ) : ?><a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'large', array( 'class' => 'img-fluid mb-3' ) ); ?></a><?php endif; ?>
				<div><?php the_excerpt(); ?></div>
			</article>
		<?php endwhile; ?>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<h1><?php esc_html_e( 'No se encontraron contenidos', 'fluidpump' ); ?></h1>
	<?php endif; ?>
</main>
<?php get_footer();
