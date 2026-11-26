<?php
/**
 * Static page (including the generated legal pages).
 *
 * @package AutoJobs_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	$autojobs_is_contact = has_shortcode( (string) get_post_field( 'post_content', get_the_ID() ), 'autojobs_contact_form' );
	?>
	<div class="autojobs-page-head autojobs-page-head--simple">
		<div class="autojobs-container">
			<?php autojobs_breadcrumbs(); ?>
			<h1 class="autojobs-page-head__title"><?php echo esc_html( autojobs_title( get_the_ID() ) ); ?></h1>
		</div>
	</div>

	<div class="autojobs-container autojobs-page">
		<?php if ( $autojobs_is_contact ) : ?>
			<div class="autojobs-with-sidebar">
				<div class="autojobs-with-sidebar__main">
					<article <?php post_class( 'autojobs-content autojobs-content--page' ); ?>>
						<?php the_content(); ?>
					</article>
				</div>
				<?php get_sidebar(); ?>
			</div>
		<?php else : ?>
			<article <?php post_class( 'autojobs-content autojobs-content--page autojobs-content--narrow' ); ?>>
				<?php the_content(); ?>
			</article>
		<?php endif; ?>
	</div>
	<?php
endwhile;

get_footer();
