<?php
/**
 * Single job view.
 *
 * @package AutoJobs_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	$autojobs_id      = get_the_ID();
	$autojobs_meta    = autojobs_job_meta( $autojobs_id );
	$autojobs_expired = autojobs_job_is_expired( $autojobs_id );
	$autojobs_company = $autojobs_meta['company'] ? $autojobs_meta['company'] : autojobs_t( 'company_unknown' );
	$autojobs_logo    = autojobs_job_logo_url( $autojobs_id );
	$autojobs_cover   = autojobs_job_image_url( $autojobs_id );
	$autojobs_apply   = $autojobs_meta['apply'];
	$autojobs_gate    = autojobs_option_enabled( 'autojobs_apply_gate', false ) && $autojobs_apply;
	$autojobs_seconds = max( 3, (int) autojobs_get_option( 'autojobs_apply_countdown', 20 ) );
	?>
	<div class="autojobs-container autojobs-single">
		<?php autojobs_breadcrumbs(); ?>

		<div class="autojobs-with-sidebar">
			<div class="autojobs-with-sidebar__main">
				<article class="autojobs-job" <?php post_class( 'autojobs-job' ); ?>>
					<?php if ( $autojobs_expired ) : ?>
						<div class="autojobs-notice autojobs-notice--warning">
							<?php echo autojobs_icon( 'clock', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<p><strong><?php echo esc_html( autojobs_t( 'apply_expired_title' ) ); ?></strong> <?php echo esc_html( autojobs_t( 'apply_expired_text' ) ); ?></p>
						</div>
					<?php endif; ?>

					<header class="autojobs-job__header">
						<div class="autojobs-job__brand">
							<span class="autojobs-job__logo">
								<?php echo autojobs_job_avatar( $autojobs_id, 76 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</span>
							<div>
								<p class="autojobs-job__eyebrow" data-aj-tr><?php echo esc_html( $autojobs_company ); ?></p>
								<h1 class="autojobs-job__title" data-aj-tr><?php echo esc_html( autojobs_title( $autojobs_id ) ); ?></h1>
								<div class="autojobs-job__badges">
									<?php if ( autojobs_job_terms( 'job_location', $autojobs_id ) ) : ?>
										<span class="autojobs-badge autojobs-badge--location"><?php echo autojobs_icon( 'map-pin', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span data-aj-tr><?php echo esc_html( autojobs_job_terms( 'job_location', $autojobs_id ) ); ?></span></span>
									<?php endif; ?>
									<?php if ( autojobs_job_terms( 'job_type', $autojobs_id ) ) : ?>
										<span class="autojobs-badge autojobs-badge--type"><?php echo autojobs_icon( 'clock', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span data-aj-tr><?php echo esc_html( autojobs_job_terms( 'job_type', $autojobs_id ) ); ?></span></span>
									<?php endif; ?>
									<?php if ( autojobs_job_terms( 'job_category', $autojobs_id ) ) : ?>
										<span class="autojobs-badge autojobs-badge--category"><?php echo autojobs_icon( 'briefcase', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span data-aj-tr><?php echo esc_html( autojobs_job_terms( 'job_category', $autojobs_id ) ); ?></span></span>
									<?php endif; ?>
								</div>
							</div>
						</div>

						<div class="autojobs-job__meta-line">
							<p class="autojobs-job__posted"><?php echo esc_html( sprintf( autojobs_t( 'published_on' ), autojobs_date( get_post_time( 'U', false, $autojobs_id ) ) ) ); ?></p>
							<?php if ( $autojobs_meta['source'] && $autojobs_meta['source_name'] ) : ?>
								<a class="autojobs-job__source" href="<?php echo esc_url( $autojobs_meta['source'] ); ?>" target="_blank" rel="nofollow noopener">
									<?php echo autojobs_icon( 'shield', 13 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<span><?php echo esc_html( sprintf( autojobs_t( 'source_label' ), $autojobs_meta['source_name'] ) ); ?></span>
								</a>
							<?php endif; ?>
						</div>
					</header>

						<figure class="autojobs-job__cover">
							<?php echo autojobs_job_visual( $autojobs_id ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</figure>

					<div class="autojobs-facts">
						<div class="autojobs-fact">
							<span class="autojobs-fact__icon"><?php echo autojobs_icon( 'building', 19 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<span class="autojobs-fact__body">
								<span class="autojobs-fact__label"><?php echo esc_html( autojobs_t( 'company' ) ); ?></span>
								<strong class="autojobs-fact__value" data-aj-tr><?php echo esc_html( $autojobs_company ); ?></strong>
							</span>
						</div>
						<div class="autojobs-fact">
							<span class="autojobs-fact__icon"><?php echo autojobs_icon( 'money', 19 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<span class="autojobs-fact__body">
								<span class="autojobs-fact__label"><?php echo esc_html( autojobs_t( 'salary' ) ); ?></span>
								<strong class="autojobs-fact__value" data-aj-tr><?php echo esc_html( $autojobs_meta['salary'] ? $autojobs_meta['salary'] : autojobs_t( 'salary_negotiable' ) ); ?></strong>
							</span>
						</div>
						<div class="autojobs-fact">
							<span class="autojobs-fact__icon"><?php echo autojobs_icon( 'map-pin', 19 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<span class="autojobs-fact__body">
								<span class="autojobs-fact__label"><?php echo esc_html( autojobs_t( 'location' ) ); ?></span>
								<strong class="autojobs-fact__value" data-aj-tr><?php echo esc_html( autojobs_job_terms( 'job_location', $autojobs_id ) ? autojobs_job_terms( 'job_location', $autojobs_id ) : autojobs_t( 'not_specified' ) ); ?></strong>
							</span>
						</div>
						<div class="autojobs-fact">
							<span class="autojobs-fact__icon"><?php echo autojobs_icon( 'calendar', 19 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<span class="autojobs-fact__body">
								<span class="autojobs-fact__label"><?php echo esc_html( autojobs_t( 'deadline' ) ); ?></span>
								<strong class="autojobs-fact__value" data-aj-tr><?php echo esc_html( $autojobs_meta['expiry'] ? autojobs_date( strtotime( $autojobs_meta['expiry'] ) ) : autojobs_t( 'not_specified' ) ); ?></strong>
							</span>
						</div>
					</div>

					<div class="autojobs-job__content autojobs-content" data-aj-post="<?php echo esc_attr( (string) $autojobs_id ); ?>">
						<?php the_content(); ?>
					</div>

					<?php autojobs_share_buttons( get_permalink( $autojobs_id ), autojobs_title( $autojobs_id ) ); ?>

					<div class="autojobs-apply" id="autojobs-apply">
						<?php if ( trim( (string) autojobs_get_option( 'autojobs_ads_before_apply', '' ) ) ) : ?>
							<?php autojobs_ad( 'apply' ); ?>
						<?php endif; ?>

						<div class="autojobs-apply__box">
							<div class="autojobs-apply__head">
								<h2 class="autojobs-apply__title"><?php echo esc_html( $autojobs_expired ? autojobs_t( 'apply_expired_title' ) : autojobs_t( 'apply_title' ) ); ?></h2>
								<p class="autojobs-apply__text"><?php echo esc_html( $autojobs_expired ? autojobs_t( 'apply_expired_text' ) : autojobs_t( 'apply_text' ) ); ?></p>
							</div>

							<?php if ( $autojobs_apply && ! $autojobs_expired ) : ?>
								<div class="autojobs-apply__actions"
									data-autojobs-apply
									data-url="<?php echo esc_url( $autojobs_apply ); ?>"
									data-gate="<?php echo $autojobs_gate ? '1' : '0'; ?>"
									data-seconds="<?php echo esc_attr( (string) $autojobs_seconds ); ?>"
									data-label="<?php echo esc_attr( autojobs_t( 'apply_now' ) ); ?>"
									data-preparing="<?php echo esc_attr( autojobs_t( 'apply_preparing' ) ); ?>">
									<?php if ( $autojobs_gate ) : ?>
										<button type="button" class="autojobs-btn autojobs-btn--primary autojobs-btn--lg" data-autojobs-apply-start>
											<?php echo autojobs_icon( 'external', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
											<span><?php echo esc_html( autojobs_t( 'get_apply_link' ) ); ?></span>
										</button>
										<p class="autojobs-apply__hint" data-autojobs-apply-hint><?php echo esc_html( autojobs_t( 'apply_hint' ) ); ?></p>
									<?php endif; ?>

									<a class="autojobs-btn autojobs-btn--primary autojobs-btn--lg autojobs-btn--apply" href="<?php echo esc_url( $autojobs_apply ); ?>" target="_blank" rel="noopener nofollow" data-autojobs-apply-final <?php echo $autojobs_gate ? 'hidden' : ''; ?>>
										<?php echo autojobs_icon( 'external', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										<span><?php echo esc_html( autojobs_t( 'apply_now' ) ); ?></span>
									</a>

									<button type="button" class="autojobs-btn autojobs-btn--ghost autojobs-btn--sm" data-autojobs-copy="<?php echo esc_url( $autojobs_apply ); ?>">
										<?php echo autojobs_icon( 'link', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										<span data-autojobs-copy-label><?php echo esc_html( autojobs_t( 'copy_apply_link' ) ); ?></span>
									</button>

									<span class="autojobs-apply__status" role="status" aria-live="polite" data-autojobs-apply-status></span>
								</div>
								<p class="autojobs-apply__secure"><?php echo autojobs_icon( 'shield', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( autojobs_t( 'apply_secure' ) ); ?> — <?php echo esc_html( autojobs_t( 'apply_note' ) ); ?></span></p>
							<?php elseif ( $autojobs_expired ) : ?>
								<div class="autojobs-apply__actions">
									<?php if ( $autojobs_meta['source'] ) : ?>
										<a class="autojobs-btn autojobs-btn--outline" href="<?php echo esc_url( $autojobs_meta['source'] ); ?>" target="_blank" rel="noopener nofollow"><?php echo esc_html( autojobs_t( 'view_original' ) ); ?></a>
									<?php endif; ?>
									<a class="autojobs-btn autojobs-btn--primary" href="<?php echo esc_url( get_post_type_archive_link( 'job' ) ); ?>"><?php echo esc_html( autojobs_t( 'browse_other_jobs' ) ); ?></a>
								</div>
							<?php else : ?>
								<div class="autojobs-apply__actions">
									<p class="autojobs-apply__hint"><?php echo esc_html( autojobs_t( 'no_apply_text' ) ); ?></p>
									<?php if ( $autojobs_meta['source'] ) : ?>
										<a class="autojobs-btn autojobs-btn--primary" href="<?php echo esc_url( $autojobs_meta['source'] ); ?>" target="_blank" rel="noopener nofollow"><?php echo esc_html( autojobs_t( 'visit_source' ) ); ?></a>
									<?php endif; ?>
								</div>
							<?php endif; ?>

							<p class="autojobs-apply__warning"><?php echo autojobs_icon( 'shield', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( autojobs_t( 'apply_safety' ) ); ?></p>
						</div>
					</div>
				</article>

				<?php autojobs_related_jobs( $autojobs_id, 3 ); ?>
			</div>

			<?php get_sidebar(); ?>
		</div>
	</div>
	<?php
endwhile;

get_footer();
