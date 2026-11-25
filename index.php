<?php
/**
 * Fallback template for posts / pages (Impressum, Datenschutz, etc.)
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<div class="section-container content-page">
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class( 'entry' ); ?>>
				<h1 class="section-title"><?php the_title(); ?></h1>
				<div class="entry-content"><?php the_content(); ?></div>
			</article>
		<?php endwhile; ?>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<h1 class="section-title">404</h1>
		<p style="text-align:center"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">&larr; <?php echo esc_html( alsalam_t( 'home' ) ); ?></a></p>
	<?php endif; ?>
</div>
<?php get_footer(); ?>
