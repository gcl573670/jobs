<?php
/**
 * Theme info screen: developer credit and channel link.
 *
 * @package AutoJobs_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the "About theme" screen.
 *
 * @return void
 */
function autojobs_theme_info_menu() {
	add_theme_page(
		autojobs_text( 'عن القالب', 'About Theme' ),
		autojobs_text( 'عن القالب', 'About Theme' ),
		'manage_options',
		'autojobs-about',
		'autojobs_theme_info_page'
	);
}
add_action( 'admin_menu', 'autojobs_theme_info_menu' );

/**
 * Render the "About theme" screen.
 *
 * @return void
 */
function autojobs_theme_info_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$is_ar      = 'ar' === autojobs_lang();
	$channel    = 'https://www.youtube.com/@elsabagh';
	$dev_name   = $is_ar ? 'مصطفى الصباغ' : 'Mostafa Elsabagh';
	$made_with  = $is_ar ? 'صنع بحب من قناة الصباغ للمعلومات' : 'Made with love by Elsabagh for Information';
	$channel_ln = $is_ar ? 'قناة الصباغ للمعلومات على يوتيوب' : 'Elsabagh for Information on YouTube';
	$version    = defined( 'AJ_VERSION' ) ? AJ_VERSION : '';
	?>
	<div class="wrap">
		<h1><?php echo esc_html( autojobs_text( 'عن القالب', 'About Theme' ) ); ?></h1>

		<div class="card" style="max-width:720px;padding:28px 32px;margin-top:20px;">
			<div style="display:flex;align-items:center;gap:22px;flex-wrap:wrap;">
				<div style="width:74px;height:74px;border-radius:18px;background:linear-gradient(135deg,#4f46e5,#7c3aed);display:flex;align-items:center;justify-content:center;color:#fff;font-size:30px;font-weight:700;flex:0 0 auto;">AJ</div>
				<div>
					<h2 style="margin:0 0 4px;font-size:22px;"><?php echo esc_html( autojobs_site_name() ); ?> — AutoJobs Pro</h2>
					<p style="margin:0;color:#646970;">
						<?php echo esc_html( $is_ar ? 'الإصدار' : 'Version' ); ?> <?php echo esc_html( $version ); ?>
					</p>
				</div>
			</div>

			<hr style="margin:24px 0;">

			<p style="font-size:15px;margin:0 0 6px;color:#646970;">
				<?php echo esc_html( $is_ar ? 'مطوّر القالب' : 'Theme developer' ); ?>
			</p>
			<p style="font-size:20px;font-weight:700;margin:0 0 18px;">
				<?php echo esc_html( $dev_name ); ?>
			</p>

			<p style="font-size:17px;font-weight:600;margin:0 0 14px;">
				<?php echo esc_html( $made_with ); ?>
			</p>

			<a class="button button-primary button-hero" href="<?php echo esc_url( $channel ); ?>" target="_blank" rel="noopener noreferrer">
				<span class="dashicons dashicons-youtube" style="line-height:1.8;"></span>
				<?php echo esc_html( $channel_ln ); ?>
			</a>
			<p style="margin:14px 0 0;color:#646970;direction:ltr;text-align:left;">
				<?php echo esc_html( $channel ); ?>
			</p>
		</div>
	</div>
	<?php
}
