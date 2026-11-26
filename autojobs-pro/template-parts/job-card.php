<?php
/**
 * Job card.
 *
 * @package AutoJobs_Pro
 *
 * @var array $args Template args.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$autojobs_id      = isset( $args['post_id'] ) ? (int) $args['post_id'] : get_the_ID();
$autojobs_meta    = autojobs_job_meta( $autojobs_id );
$autojobs_link    = get_permalink( $autojobs_id );
$autojobs_type    = autojobs_job_terms( 'job_type', $autojobs_id );
$autojobs_loc     = autojobs_job_terms( 'job_location', $autojobs_id );
$autojobs_cat     = autojobs_job_terms( 'job_category', $autojobs_id );
$autojobs_expired = autojobs_job_is_expired( $autojobs_id );
$autojobs_visual  = function_exists( 'autojobs_job_visual' ) ? autojobs_job_visual( $autojobs_id, true ) : '';
$autojobs_excerpt = wp_trim_words( wp_strip_all_tags( (string) get_the_excerpt( $autojobs_id ) ), 24, '…' );

if ( '' === trim( (string) $autojobs_excerpt ) ) {
	$autojobs_excerpt = wp_trim_words( wp_strip_all_tags( (string) autojobs_job_description( $autojobs_id ) ), 24, '…' );
}

$autojobs_source  = (string) get_post_meta( $autojobs_id, '_job_source_name', true );
$autojobs_company = $autojobs_meta['company'];
$autojobs_company_label = $autojobs_company;

if ( '' === $autojobs_company_label ) {
	$autojobs_company_label = $autojobs_source ? sprintf( autojobs_t( 'via_source' ), $autojobs_source ) : autojobs_t( 'company_unknown' );
}
?>
<article class="autojobs-job-card<?php echo $autojobs_expired ? ' is-expired' : ''; ?>">
	<?php if ( $autojobs_visual ) : ?>
		<a class="autojobs-job-card__cover" href="<?php echo esc_url( $autojobs_link ); ?>" tabindex="-1" aria-hidden="true">
			<?php echo $autojobs_visual; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</a>
	<?php endif; ?>

	<?php if ( $autojobs_expired ) : ?>
		<span class="autojobs-job-card__ribbon"><?php echo esc_html( autojobs_t( 'expired' ) ); ?></span>
	<?php endif; ?>

	<div class="autojobs-job-card__body">
		<div class="autojobs-job-card__top">
			<div class="autojobs-job-card__logo">
				<?php echo autojobs_job_avatar( $autojobs_id, 52 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>

			<div class="autojobs-job-card__head">
				<h3 class="autojobs-job-card__title">
					<a href="<?php echo esc_url( $autojobs_link ); ?>" data-aj-tr><?php echo esc_html( autojobs_title( $autojobs_id ) ); ?></a>
				</h3>
				<p class="autojobs-job-card__company">
					<?php echo autojobs_icon( 'building', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span data-aj-tr><?php echo esc_html( $autojobs_company_label ); ?></span>
				</p>
			</div>
		</div>

		<div class="autojobs-job-card__badges">
			<?php if ( $autojobs_loc ) : ?>
				<span class="autojobs-badge autojobs-badge--location"><?php echo autojobs_icon( 'map-pin', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span data-aj-tr><?php echo esc_html( $autojobs_loc ); ?></span></span>
			<?php endif; ?>
			<?php if ( $autojobs_type ) : ?>
				<span class="autojobs-badge autojobs-badge--type"><?php echo autojobs_icon( 'clock', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span data-aj-tr><?php echo esc_html( $autojobs_type ); ?></span></span>
			<?php endif; ?>
			<?php if ( $autojobs_meta['salary'] ) : ?>
				<span class="autojobs-badge autojobs-badge--salary"><?php echo autojobs_icon( 'money', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span data-aj-tr><?php echo esc_html( $autojobs_meta['salary'] ); ?></span></span>
			<?php endif; ?>
		</div>

		<?php if ( $autojobs_excerpt ) : ?>
			<p class="autojobs-job-card__excerpt" data-aj-tr><?php echo esc_html( $autojobs_excerpt ); ?></p>
		<?php elseif ( $autojobs_cat ) : ?>
			<p class="autojobs-job-card__excerpt"><?php echo esc_html( $autojobs_cat ); ?></p>
		<?php endif; ?>

		<div class="autojobs-job-card__footer">
			<span class="autojobs-job-card__time">
				<?php echo autojobs_icon( 'clock', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span><?php echo esc_html( sprintf( autojobs_t( 'posted_ago' ), autojobs_time_ago( $autojobs_id ) ) ); ?></span>
			</span>
			<a class="autojobs-btn autojobs-btn--sm autojobs-btn--outline" href="<?php echo esc_url( $autojobs_link ); ?>">
				<span><?php echo esc_html( autojobs_t( 'details' ) ); ?></span>
				<?php echo autojobs_icon( 'arrow-left', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		</div>
	</div>
</article>
