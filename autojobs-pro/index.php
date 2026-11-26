<?php
/**
 * Blog index / fallback template.
 *
 * @package AutoJobs_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<div class="autojobs-page-head">
	<div class="autojobs-container">
		<?php autojobs_breadcrumbs(); ?>
		<h1 class="autojobs-page-head__title"><?php echo is_home() && ! is_front_page() ? esc_html( autojobs_title( (int) get_option( 'page_for_posts' ) ) ) : esc_html( autojobs_t( 'nav_blog' ) ); ?></h1>
		<p class="autojobs-page-head__text"><?php echo esc_html( autojobs_t( 'career_advice_sub' ) ); ?></p>
	</div>
</div>

<div class="autojobs-container autojobs-archive">
	<div class="autojobs-with-sidebar">
		<div class="autojobs-with-sidebar__main">
			<?php if ( have_posts() ) : ?>
				<div class="autojobs-tips-grid autojobs-tips-grid--wide">
					<?php
					while ( have_posts() ) {
						the_post();
						$autojobs_thumb = autojobs_post_image_url( get_the_ID() );
						?>
						<article <?php post_class( 'autojobs-tip' ); ?>>
							<a class="autojobs-tip__thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
								<?php if ( $autojobs_thumb ) : ?>
									<img src="<?php echo esc_url( $autojobs_thumb ); ?>" alt="" width="600" height="315" loading="lazy" decoding="async">
								<?php endif; ?>
							</a>
							<div class="autojobs-tip__body">
								<span class="autojobs-tip__meta">
									<?php $autojobs_tip_cats = get_the_category(); ?>
									<?php if ( $autojobs_tip_cats ) : ?>
										<span class="autojobs-tip__cat"><?php echo esc_html( autojobs_term_name( $autojobs_tip_cats[0] ) ); ?></span>
									<?php endif; ?>
									<?php echo esc_html( autojobs_date( get_post_time( 'U', false, get_the_ID() ) ) ); ?>
									<span aria-hidden="true">·</span>
									<?php echo esc_html( autojobs_reading_time( get_the_ID() ) ); ?>
								</span>
								<h2 class="autojobs-tip__title"><a href="<?php the_permalink(); ?>"><?php echo esc_html( autojobs_title( get_the_ID() ) ); ?></a></h2>
								<p class="autojobs-tip__excerpt"><?php echo esc_html( wp_trim_words( wp_strip_all_tags( get_the_excerpt() ), 22, '…' ) ); ?></p>
								<a class="autojobs-tip__link" href="<?php the_permalink(); ?>"><?php echo esc_html( autojobs_t( 'read_article' ) ); ?><?php echo autojobs_icon( 'arrow-left', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
							</div>
						</article>
						<?php
					}
					?>
				</div>

				<?php
				the_posts_pagination(
					array(
						'mid_size'  => 1,
						'prev_text' => autojobs_t( 'prev_page' ),
						'next_text' => autojobs_t( 'next_page' ),
						'class'     => 'autojobs-pagination',
					)
				);
				?>
			<?php else : ?>
				<div class="autojobs-empty">
					<span class="autojobs-empty__icon"><?php echo autojobs_icon( 'sparkles', 30 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<h2 class="autojobs-empty__title"><?php echo esc_html( autojobs_t( 'search_title' ) ); ?></h2>
					<p class="autojobs-empty__text"><?php echo esc_html( autojobs_t( 'career_advice_sub' ) ); ?></p>
				</div>
			<?php endif; ?>
		</div>

		<?php get_sidebar(); ?>
	</div>
</div>
<?php
get_footer();
