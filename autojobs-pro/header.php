<?php
/**
 * Site header with instant AR | EN switcher.
 *
 * @package AutoJobs_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$autojobs_dir = autojobs_is_rtl() ? 'rtl' : 'ltr';
?>
<!DOCTYPE html>
<html lang="<?php echo esc_attr( autojobs_lang() ); ?>" dir="<?php echo esc_attr( $autojobs_dir ); ?>">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#4f46e5">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<?php if ( is_front_page() && autojobs_option_enabled( 'autojobs_show_hero', true ) ) : ?>
<link rel="preload" as="image" href="<?php echo esc_url( AJ_URL . 'assets/images/hero-bg.jpg' ); ?>" fetchpriority="high">
<?php endif; ?>
<script>(function(){try{var t=localStorage.getItem('autojobs-theme');if(t==='dark'||t==='light'){var r=document.documentElement;if(t==='dark'){r.setAttribute('data-theme','dark');}else{r.removeAttribute('data-theme');}}}catch(e){}})();</script>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="autojobs-skip" href="#autojobs-main"><?php echo esc_html( autojobs_t( 'skip_content' ) ); ?></a>

<header class="autojobs-header" id="autojobs-header">
	<?php if ( autojobs_option_enabled( 'autojobs_show_topbar', true ) ) : ?>
	<div class="autojobs-topbar">
		<div class="autojobs-container autojobs-topbar__inner">
			<span class="autojobs-topbar__tagline">
				<?php echo autojobs_icon( 'rss', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span><?php echo esc_html( autojobs_t( 'hero_badge' ) ); ?></span>
			</span>
			<div class="autojobs-topbar__actions">
				<a class="autojobs-topbar__link" href="<?php echo esc_url( autojobs_legal_url( 'contact' ) ); ?>"><?php echo esc_html( autojobs_t( 'nav_contact' ) ); ?></a>
				<?php if ( autojobs_option_enabled( 'autojobs_show_lang_switch', true ) ) : ?>
					<span class="autojobs-topbar__divider" aria-hidden="true"></span>
					<?php autojobs_language_switch(); ?>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<?php endif; ?>

	<div class="autojobs-header__main">
		<div class="autojobs-container autojobs-header__inner">
			<div class="autojobs-brand">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<a class="autojobs-brand__link" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
						<span class="autojobs-brand__mark" aria-hidden="true"><?php echo autojobs_icon( 'briefcase', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span class="autojobs-brand__text">
							<span class="autojobs-brand__name"><?php echo esc_html( autojobs_site_name() ); ?></span>
							<?php $autojobs_tagline = autojobs_site_tagline(); ?>
							<?php if ( $autojobs_tagline ) : ?>
								<span class="autojobs-brand__tagline"><?php echo esc_html( $autojobs_tagline ); ?></span>
							<?php endif; ?>
						</span>
					</a>
				<?php endif; ?>
			</div>

			<nav class="autojobs-nav" aria-label="<?php echo esc_attr( autojobs_t( 'main_menu' ) ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'autojobs-nav__list',
						'depth'          => 1,
						'fallback_cb'    => 'autojobs_primary_menu_fallback',
					)
				);
				?>
			</nav>

			<div class="autojobs-header__actions">
				<?php if ( autojobs_option_enabled( 'autojobs_dark_mode', true ) ) : ?>
					<button type="button" class="autojobs-icon-btn autojobs-theme-toggle" data-autojobs-theme-toggle aria-label="<?php echo esc_attr( autojobs_t( 'toggle_theme' ) ); ?>" aria-pressed="false">
						<span class="autojobs-theme-toggle__sun"><?php echo autojobs_icon( 'sun', 19 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span class="autojobs-theme-toggle__moon"><?php echo autojobs_icon( 'moon', 19 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					</button>
				<?php endif; ?>

				<?php if ( autojobs_option_enabled( 'autojobs_show_header_cta', true ) ) : ?>
					<a class="autojobs-btn autojobs-btn--primary autojobs-header__cta" href="<?php echo esc_url( get_post_type_archive_link( 'job' ) ); ?>">
						<?php echo esc_html( autojobs_section_text( 'header_cta_text', 'browse_latest_jobs' ) ); ?>
						<?php echo autojobs_icon( 'arrow-left', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
				<?php endif; ?>

				<button type="button" class="autojobs-icon-btn autojobs-menu-toggle" data-autojobs-menu-open aria-controls="autojobs-drawer" aria-expanded="false" aria-label="<?php echo esc_attr( autojobs_t( 'open_menu' ) ); ?>">
					<?php echo autojobs_icon( 'menu', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</button>
			</div>
		</div>
	</div>
</header>

<div class="autojobs-drawer" id="autojobs-drawer" role="dialog" aria-modal="true" aria-label="<?php echo esc_attr( autojobs_t( 'mobile_menu' ) ); ?>" aria-hidden="true">
	<div class="autojobs-drawer__head">
		<span class="autojobs-brand__name"><?php echo esc_html( autojobs_site_name() ); ?></span>
		<button type="button" class="autojobs-icon-btn" data-autojobs-menu-close aria-label="<?php echo esc_attr( autojobs_t( 'close_menu' ) ); ?>">
			<?php echo autojobs_icon( 'close', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</button>
	</div>

	<?php if ( autojobs_option_enabled( 'autojobs_show_lang_switch', true ) ) : ?>
		<div class="autojobs-drawer__lang"><?php autojobs_language_switch(); ?></div>
	<?php endif; ?>

	<nav class="autojobs-drawer__nav" aria-label="<?php echo esc_attr( autojobs_t( 'mobile_menu' ) ); ?>">
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'autojobs-drawer__list',
				'menu_id'        => 'autojobs-drawer-menu',
				'depth'          => 1,
				'fallback_cb'    => 'autojobs_primary_menu_fallback',
			)
		);
		?>
	</nav>

	<a class="autojobs-btn autojobs-btn--primary autojobs-drawer__cta" href="<?php echo esc_url( get_post_type_archive_link( 'job' ) ); ?>">
		<?php echo esc_html( autojobs_t( 'browse_latest_jobs' ) ); ?>
		<?php echo autojobs_icon( 'arrow-left', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</a>

	<div class="autojobs-drawer__legal">
		<?php autojobs_legal_links_list(); ?>
	</div>
</div>

<div class="autojobs-overlay" data-autojobs-overlay></div>

<?php if ( trim( (string) autojobs_get_option( 'autojobs_ads_header', '' ) ) ) : ?>
	<div class="autojobs-container autojobs-ad-wrap"><?php autojobs_ad( 'header' ); ?></div>
<?php endif; ?>

<main id="autojobs-main" class="autojobs-main">
