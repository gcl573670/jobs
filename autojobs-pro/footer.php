<?php
/**
 * Site footer.
 *
 * @package AutoJobs_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$autojobs_categories = get_terms(
	array(
		'taxonomy'   => 'job_category',
		'hide_empty' => false,
		'number'     => 6,
	)
);

$autojobs_footer_text = trim( (string) autojobs_get_option( 'autojobs_footer_text', '' ) );

if ( 'en' === autojobs_lang() && autojobs_has_arabic( $autojobs_footer_text ) ) {
	$autojobs_footer_text = trim( (string) autojobs_get_option( 'autojobs_footer_text_en', '' ) );
}

$autojobs_footer_text = $autojobs_footer_text ? $autojobs_footer_text : autojobs_t( 'footer_about' );
$autojobs_email       = antispambot( (string) autojobs_get_option( 'autojobs_contact_email', get_option( 'admin_email' ) ) );
?>
</main>

<footer class="autojobs-footer">
	<div class="autojobs-container">
		<div class="autojobs-footer__grid">
			<div class="autojobs-footer__col autojobs-footer__col--brand">
				<a class="autojobs-brand__link" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<span class="autojobs-brand__mark" aria-hidden="true"><?php echo autojobs_icon( 'briefcase', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span class="autojobs-brand__text">
						<span class="autojobs-brand__name"><?php echo esc_html( autojobs_site_name() ); ?></span>
					</span>
				</a>
				<p class="autojobs-footer__about"><?php echo esc_html( $autojobs_footer_text ); ?></p>
				<a class="autojobs-footer__email" href="mailto:<?php echo esc_attr( $autojobs_email ); ?>">
					<?php echo autojobs_icon( 'mail', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php echo esc_html( $autojobs_email ); ?></span>
				</a>
			</div>

			<div class="autojobs-footer__col">
				<h2 class="autojobs-footer__title"><?php echo esc_html( autojobs_t( 'quick_links' ) ); ?></h2>
				<ul class="autojobs-footer__list">
					<li><a href="<?php echo esc_url( get_post_type_archive_link( 'job' ) ); ?>"><?php echo esc_html( autojobs_t( 'all_jobs' ) ); ?></a></li>
					<li><a href="<?php echo esc_url( autojobs_blog_url() ); ?>"><?php echo esc_html( autojobs_t( 'nav_blog' ) ); ?></a></li>
					<li><a href="<?php echo esc_url( autojobs_legal_url( 'about' ) ); ?>"><?php echo esc_html( autojobs_t( 'nav_about' ) ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/?s=' ) ); ?>"><?php echo esc_html( autojobs_t( 'search_site' ) ); ?></a></li>
				</ul>
			</div>

			<div class="autojobs-footer__col">
				<h2 class="autojobs-footer__title"><?php echo esc_html( autojobs_t( 'categories' ) ); ?></h2>
				<ul class="autojobs-footer__list">
					<?php if ( ! is_wp_error( $autojobs_categories ) && $autojobs_categories ) : ?>
						<?php foreach ( $autojobs_categories as $autojobs_category ) : ?>
							<li><a href="<?php echo esc_url( get_term_link( $autojobs_category ) ); ?>"><?php echo esc_html( autojobs_term_name( $autojobs_category ) ); ?></a></li>
						<?php endforeach; ?>
					<?php else : ?>
						<li><a href="<?php echo esc_url( admin_url( 'edit-tags.php?taxonomy=job_category&post_type=job' ) ); ?>"><?php echo esc_html( autojobs_text( 'أضف تصنيفات الوظائف', 'Add job categories' ) ); ?></a></li>
					<?php endif; ?>
				</ul>
			</div>

			<div class="autojobs-footer__col">
				<h2 class="autojobs-footer__title"><?php echo esc_html( autojobs_t( 'site_links' ) ); ?></h2>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer_legal',
						'container'      => false,
						'menu_class'     => 'autojobs-footer__list',
						'depth'          => 1,
						'fallback_cb'    => 'autojobs_footer_pages_fallback',
					)
				);
				?>
			</div>
		</div>

		<div class="autojobs-footer__bottom">
			<p><?php echo esc_html( sprintf( autojobs_t( 'all_rights' ), wp_date( 'Y' ), autojobs_site_name() ) ); ?></p>
			<p class="autojobs-footer__note"><?php echo esc_html( autojobs_t( 'footer_note' ) ); ?></p>
		</div>
	</div>
</footer>

<?php if ( autojobs_option_enabled( 'autojobs_show_back_top', true ) ) : ?>
	<button type="button" class="autojobs-to-top" data-autojobs-to-top aria-label="<?php echo esc_attr( autojobs_t( 'back_top' ) ); ?>">
		<?php echo autojobs_icon( 'arrow-up', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</button>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
