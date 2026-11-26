<?php
/**
 * Single blog post.
 *
 * @package AutoJobs_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	$autojobs_id    = get_the_ID();
	$autojobs_cover = autojobs_post_image_url( $autojobs_id );
	$autojobs_cats  = get_the_category();
	?>
	<div class="autojobs-container autojobs-single">
		<?php autojobs_breadcrumbs(); ?>

		<div class="autojobs-with-sidebar">
			<div class="autojobs-with-sidebar__main">
				<article <?php post_class( 'autojobs-post' ); ?>>
					<header class="autojobs-post__header">
						<?php if ( $autojobs_cats ) : ?>
							<a class="autojobs-post__cat" href="<?php echo esc_url( get_category_link( $autojobs_cats[0] ) ); ?>"><?php echo esc_html( $autojobs_cats[0]->name ); ?></a>
						<?php endif; ?>
						<h1 class="autojobs-post__title"><?php echo esc_html( autojobs_title( $autojobs_id ) ); ?></h1>
						<div class="autojobs-post__meta">
							<?php $autojobs_post_cats = get_the_category( $autojobs_id ); ?>
							<?php if ( $autojobs_post_cats ) : ?>
								<a class="autojobs-post__cat" href="<?php echo esc_url( get_category_link( $autojobs_post_cats[0] ) ); ?>"><?php echo esc_html( autojobs_term_name( $autojobs_post_cats[0] ) ); ?></a>
							<?php endif; ?>
							<span><?php echo autojobs_icon( 'calendar', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( autojobs_date( get_post_time( 'U', false, $autojobs_id ) ) ); ?></span>
							<span><?php echo autojobs_icon( 'clock', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( autojobs_reading_time( $autojobs_id ) ); ?></span>
						</div>
					</header>

					<?php if ( $autojobs_cover ) : ?>
						<figure class="autojobs-post__cover">
							<img src="<?php echo esc_url( $autojobs_cover ); ?>" alt="" width="1200" height="630" decoding="async">
						</figure>
					<?php endif; ?>

					<div class="autojobs-content">
						<?php the_content(); ?>
					</div>

					<?php autojobs_share_buttons( get_permalink( $autojobs_id ), autojobs_title( $autojobs_id ) ); ?>

					<nav class="autojobs-post__nav" aria-label="<?php echo esc_attr( autojobs_t( 'nav_blog' ) ); ?>">
						<?php
						$autojobs_prev = get_previous_post_link( '%link', '%title', false );
						$autojobs_next = get_next_post_link( '%link', '%title', false );
						?>
						<?php if ( $autojobs_prev ) : ?>
							<div class="autojobs-post__nav-item"><?php echo wp_kses_post( $autojobs_prev ); ?></div>
						<?php endif; ?>
						<?php if ( $autojobs_next ) : ?>
							<div class="autojobs-post__nav-item autojobs-post__nav-item--next"><?php echo wp_kses_post( $autojobs_next ); ?></div>
						<?php endif; ?>
					</nav>

					<div class="autojobs-post__cta">
						<h2><?php echo esc_html( autojobs_t( 'cta_title' ) ); ?></h2>
						<a class="autojobs-btn autojobs-btn--primary" href="<?php echo esc_url( get_post_type_archive_link( 'job' ) ); ?>"><?php echo esc_html( autojobs_t( 'browse_latest_jobs' ) ); ?></a>
					</div>
				</article>
			</div>

			<?php get_sidebar(); ?>
		</div>
	</div>
	<?php
endwhile;

get_footer();
