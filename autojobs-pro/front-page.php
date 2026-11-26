<?php
/**
 * Zero-config homepage: every section is populated from live data and can be
 * switched on or off, retitled and reworded from the Arabic Customizer.
 *
 * @package AutoJobs_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$autojobs_jobs_total = autojobs_jobs_count();
$autojobs_categories = get_terms( array( 'taxonomy' => 'job_category', 'hide_empty' => false ) );
$autojobs_categories = is_wp_error( $autojobs_categories ) ? array() : $autojobs_categories;
$autojobs_locations  = get_terms( array( 'taxonomy' => 'job_location', 'hide_empty' => false ) );
$autojobs_locations  = is_wp_error( $autojobs_locations ) ? array() : $autojobs_locations;

$autojobs_hero_title    = autojobs_localized_text( autojobs_get_option( 'autojobs_hero_title', '' ), 'hero_title' );
$autojobs_hero_subtitle = autojobs_localized_text( autojobs_get_option( 'autojobs_hero_subtitle', '' ), 'hero_subtitle' );
$autojobs_hero_badge    = autojobs_localized_text( autojobs_get_option( 'autojobs_hero_badge', '' ), 'hero_badge' );

$autojobs_show_hero   = autojobs_option_enabled( 'autojobs_show_hero', true );
$autojobs_show_stats  = autojobs_option_enabled( 'autojobs_show_hero_stats', true );
$autojobs_per_page    = max( 3, min( 36, (int) autojobs_get_option( 'autojobs_jobs_per_page', 12 ) ) );
$autojobs_blog_count  = max( 3, min( 12, (int) autojobs_get_option( 'autojobs_blog_count', 6 ) ) );

$autojobs_featured = new WP_Query(
	array(
		'post_type'           => 'job',
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
		'meta_query'          => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
			'relation' => 'AND',
			array(
				'key'   => '_job_featured',
				'value' => '1',
			),
			autojobs_live_expiry_meta_query(),
		),
	)
);

if ( ! $autojobs_featured->have_posts() ) {
	$autojobs_featured = new WP_Query(
		array(
			'post_type'           => 'job',
			'posts_per_page'      => 3,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
			'meta_query'          => array( autojobs_live_expiry_meta_query() ), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
		)
	);
}

$autojobs_latest = new WP_Query(
	array(
		'post_type'           => 'job',
		'post_status'         => 'publish',
		'posts_per_page'      => $autojobs_per_page,
		'ignore_sticky_posts' => true,
		'meta_query'          => array( autojobs_live_expiry_meta_query() ), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
	)
);

$autojobs_tips = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => $autojobs_blog_count,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);

/* Auto-built employer strip: no manual configuration, derived from live jobs. */
$autojobs_company_jobs = new WP_Query(
	array(
		'post_type'           => 'job',
		'post_status'         => 'publish',
		'posts_per_page'      => 30,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
		'meta_query'          => array( autojobs_live_expiry_meta_query() ), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
	)
);

$autojobs_companies  = array();
$autojobs_feed_names = array();

foreach ( (array) get_option( 'autojobs_feeds', array() ) as $autojobs_feed_entry ) {
	if ( ! empty( $autojobs_feed_entry['name'] ) ) {
		$autojobs_feed_names[] = mb_strtolower( trim( (string) $autojobs_feed_entry['name'] ), 'UTF-8' );
	}
}

if ( $autojobs_company_jobs->have_posts() ) {
	foreach ( $autojobs_company_jobs->posts as $autojobs_company_post ) {
		$autojobs_name = trim( autojobs_company( $autojobs_company_post->ID ) );

		if ( '' === $autojobs_name ) {
			continue;
		}

		if ( in_array( mb_strtolower( $autojobs_name, 'UTF-8' ), $autojobs_feed_names, true ) ) {
			continue;
		}

		$autojobs_key = mb_strtolower( $autojobs_name, 'UTF-8' );

		if ( ! isset( $autojobs_companies[ $autojobs_key ] ) ) {
			$autojobs_companies[ $autojobs_key ] = array(
				'name'  => $autojobs_name,
				'logo'  => (string) get_post_meta( $autojobs_company_post->ID, '_job_company_logo', true ),
				'count' => 0,
			);
		}

		$autojobs_companies[ $autojobs_key ]['count']++;
	}
}

uasort(
	$autojobs_companies,
	static function ( $a, $b ) {
		return $b['count'] <=> $a['count'];
	}
);

$autojobs_companies = array_slice( $autojobs_companies, 0, 8 );

$autojobs_icons = array(
	'it-software'        => 'briefcase',
	'engineering'        => 'building',
	'accounting-finance' => 'money',
	'sales-marketing'    => 'sparkles',
	'design-creative'    => 'sparkles',
	'healthcare'         => 'shield',
	'education'          => 'user',
	'government-jobs'    => 'building',
	'remote-work'        => 'globe',
	'hospitality-tourism'=> 'map-pin',
	'transport-logistics'=> 'clock',
);
?>

<?php if ( $autojobs_show_hero ) : ?>
<section class="autojobs-hero">
	<div class="autojobs-hero__bg" aria-hidden="true"></div>
	<div class="autojobs-container autojobs-hero__inner">
		<div class="autojobs-hero__content">
			<span class="autojobs-hero__badge">
				<?php echo autojobs_icon( 'sparkles', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span><?php echo esc_html( $autojobs_hero_badge ); ?></span>
			</span>

			<h1 class="autojobs-hero__title"><?php echo esc_html( $autojobs_hero_title ); ?></h1>
			<p class="autojobs-hero__subtitle"><?php echo esc_html( $autojobs_hero_subtitle ); ?></p>

			<span class="autojobs-hero__count">
				<?php echo autojobs_icon( 'briefcase', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span><?php echo esc_html( sprintf( autojobs_t( 'hero_count_badge' ), number_format_i18n( max( $autojobs_jobs_total, 1 ) ) ) ); ?></span>
			</span>

			<?php
			$autojobs_last_run = get_option( 'autojobs_importer_last_run', array() );
			$autojobs_last_run = is_array( $autojobs_last_run ) && ! empty( $autojobs_last_run['time'] ) ? (int) $autojobs_last_run['time'] : 0;
			?>
			<?php if ( $autojobs_last_run ) : ?>
				<span class="autojobs-hero__updated">
					<?php echo autojobs_icon( 'refresh', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php echo esc_html( sprintf( autojobs_t( 'last_update' ), autojobs_time_since( $autojobs_last_run ) ) ); ?></span>
				</span>
			<?php endif; ?>
		</div>

		<div class="autojobs-hero__search">
			<?php autojobs_filter_bar(); ?>
		</div>

		<?php if ( $autojobs_show_stats ) : ?>
			<ul class="autojobs-hero__stats">
				<li>
					<strong><?php echo esc_html( number_format_i18n( $autojobs_jobs_total ) ); ?></strong>
					<span><?php echo esc_html( autojobs_t( 'hero_stat_jobs' ) ); ?></span>
				</li>
				<li>
					<strong><?php echo esc_html( number_format_i18n( count( $autojobs_categories ) ) ); ?></strong>
					<span><?php echo esc_html( autojobs_t( 'hero_stat_categories' ) ); ?></span>
				</li>
				<li>
					<strong><?php echo esc_html( number_format_i18n( count( $autojobs_locations ) ) ); ?></strong>
					<span><?php echo esc_html( autojobs_t( 'hero_stat_countries' ) ); ?></span>
				</li>
			</ul>
		<?php endif; ?>
	</div>
</section>
<?php endif; ?>

<?php if ( trim( (string) autojobs_get_option( 'autojobs_ads_below_hero', '' ) ) ) : ?>
	<div class="autojobs-container autojobs-ad-wrap"><?php autojobs_ad( 'hero' ); ?></div>
<?php endif; ?>

<?php if ( $autojobs_categories && autojobs_option_enabled( 'autojobs_show_categories', true ) ) : ?>
	<section class="autojobs-section autojobs-section--categories">
		<div class="autojobs-container">
			<header class="autojobs-section__head autojobs-section__head--center">
				<div>
					<h2 class="autojobs-section__title"><?php echo esc_html( autojobs_section_text( 'categories_title', 'explore_categories' ) ); ?></h2>
					<p class="autojobs-section__sub"><?php echo esc_html( autojobs_section_text( 'categories_sub', 'explore_categories_sub' ) ); ?></p>
				</div>
			</header>

			<div class="autojobs-cat-grid">
				<?php foreach ( $autojobs_categories as $autojobs_category ) : ?>
					<?php $autojobs_icon_name = isset( $autojobs_icons[ $autojobs_category->slug ] ) ? $autojobs_icons[ $autojobs_category->slug ] : 'tag'; ?>
					<a class="autojobs-cat-card" href="<?php echo esc_url( get_term_link( $autojobs_category ) ); ?>">
						<span class="autojobs-cat-card__icon"><?php echo autojobs_icon( $autojobs_icon_name, 24 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span class="autojobs-cat-card__name" data-aj-tr><?php echo esc_html( autojobs_term_name( $autojobs_category ) ); ?></span>
						<span class="autojobs-cat-card__count"><?php echo esc_html( sprintf( autojobs_t( 'category_jobs_count' ), number_format_i18n( $autojobs_category->count ) ) ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php if ( $autojobs_featured->have_posts() && autojobs_option_enabled( 'autojobs_show_featured', true ) ) : ?>
	<section class="autojobs-section autojobs-section--featured">
		<div class="autojobs-container">
			<header class="autojobs-section__head">
				<div>
					<h2 class="autojobs-section__title"><?php echo esc_html( autojobs_section_text( 'featured_title', 'featured_jobs' ) ); ?></h2>
					<p class="autojobs-section__sub"><?php echo esc_html( autojobs_section_text( 'featured_sub', 'featured_jobs_sub' ) ); ?></p>
				</div>
				<a class="autojobs-section__more" href="<?php echo esc_url( get_post_type_archive_link( 'job' ) ); ?>">
					<?php echo esc_html( autojobs_t( 'view_all_jobs' ) ); ?>
					<?php echo autojobs_icon( 'arrow-left', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			</header>

			<div class="autojobs-grid autojobs-grid--featured">
				<?php
				while ( $autojobs_featured->have_posts() ) {
					$autojobs_featured->the_post();
					autojobs_render_job_card( get_the_ID() );
				}
				wp_reset_postdata();
				?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php if ( $autojobs_companies && autojobs_option_enabled( 'autojobs_show_companies', true ) ) : ?>
	<section class="autojobs-section autojobs-section--companies">
		<div class="autojobs-container">
			<header class="autojobs-section__head">
				<div>
					<h2 class="autojobs-section__title"><?php echo esc_html( autojobs_section_text( 'companies_title', 'companies_hiring' ) ); ?></h2>
					<p class="autojobs-section__sub"><?php echo esc_html( autojobs_section_text( 'companies_sub', 'companies_hiring_sub' ) ); ?></p>
				</div>
			</header>

			<div class="autojobs-companies<?php echo count( $autojobs_companies ) <= 6 ? ' autojobs-companies--few' : ''; ?>">
				<?php foreach ( $autojobs_companies as $autojobs_company_item ) : ?>
					<a class="autojobs-company" href="<?php echo esc_url( add_query_arg( 's', $autojobs_company_item['name'], get_post_type_archive_link( 'job' ) ) ); ?>">
						<span class="autojobs-company__logo">
							<?php if ( $autojobs_company_item['logo'] ) : ?>
								<img src="<?php echo esc_url( $autojobs_company_item['logo'] ); ?>" alt="" width="48" height="48" loading="lazy" decoding="async">
							<?php else : ?>
								<span aria-hidden="true"><?php echo esc_html( autojobs_company_initials( $autojobs_company_item['name'] ) ); ?></span>
							<?php endif; ?>
						</span>
						<span class="autojobs-company__body">
							<strong class="autojobs-company__name" data-aj-tr><?php echo esc_html( $autojobs_company_item['name'] ); ?></strong>
							<span class="autojobs-company__count"><?php echo esc_html( sprintf( autojobs_t( 'category_jobs_count' ), number_format_i18n( $autojobs_company_item['count'] ) ) ); ?></span>
						</span>
						<?php echo autojobs_icon( 'arrow-left', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php if ( autojobs_option_enabled( 'autojobs_show_latest', true ) ) : ?>
<section class="autojobs-section autojobs-section--latest" id="autojobs-latest">
	<div class="autojobs-container">
		<div class="autojobs-with-sidebar">
			<div class="autojobs-with-sidebar__main">
				<header class="autojobs-section__head">
					<div>
						<h2 class="autojobs-section__title"><?php echo esc_html( autojobs_section_text( 'latest_title', 'latest_jobs' ) ); ?></h2>
						<p class="autojobs-section__sub"><?php echo esc_html( autojobs_section_text( 'latest_sub', 'latest_jobs_sub' ) ); ?></p>
					</div>
				</header>

				<?php
				$autojobs_feed_option = get_option( 'autojobs_feeds', array() );
				$autojobs_source_names = array();

				if ( is_array( $autojobs_feed_option ) ) {
					foreach ( $autojobs_feed_option as $autojobs_feed ) {
						if ( ! empty( $autojobs_feed['enabled'] ) && ! empty( $autojobs_feed['name'] ) ) {
							$autojobs_source_names[] = $autojobs_feed['name'];
						}
					}
				}

				$autojobs_source_names = array_slice( array_unique( $autojobs_source_names ), 0, 6 );
				?>
				<?php if ( $autojobs_source_names ) : ?>
					<div class="autojobs-sources">
						<span class="autojobs-sources__label"><?php echo autojobs_icon( 'shield', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( autojobs_t( 'trusted_sources' ) ); ?></span>
						<?php foreach ( $autojobs_source_names as $autojobs_source_name ) : ?>
							<span class="autojobs-sources__chip"><?php echo esc_html( $autojobs_source_name ); ?></span>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<p class="autojobs-results-count" data-autojobs-count aria-live="polite">
					<?php
					echo esc_html(
						sprintf(
							autojobs_t( 'showing_x_of_y' ),
							number_format_i18n( min( $autojobs_per_page, (int) $autojobs_latest->found_posts ) ),
							number_format_i18n( (int) $autojobs_latest->found_posts )
						)
					);
					?>
				</p>

				<div class="autojobs-grid" data-autojobs-results>
					<?php
					if ( $autojobs_latest->have_posts() ) {
						while ( $autojobs_latest->have_posts() ) {
							$autojobs_latest->the_post();
							autojobs_render_job_card( get_the_ID() );
						}
						wp_reset_postdata();
					} else {
						echo '<div class="autojobs-empty"><span class="autojobs-empty__icon">' . autojobs_icon( 'briefcase', 30 ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						echo '<h3 class="autojobs-empty__title">' . esc_html( autojobs_t( 'no_jobs_title' ) ) . '</h3>';
						echo '<p class="autojobs-empty__text">' . esc_html( autojobs_t( 'no_jobs_text' ) ) . '</p>';
						echo '<a class="autojobs-btn autojobs-btn--ghost" href="' . esc_url( get_post_type_archive_link( 'job' ) ) . '">' . esc_html( autojobs_t( 'view_all_jobs_btn' ) ) . '</a></div>';
					}
					?>
				</div>

				<?php if ( $autojobs_latest->max_num_pages > 1 ) : ?>
					<div class="autojobs-loadmore">
						<button type="button" class="autojobs-btn autojobs-btn--outline autojobs-btn--lg" data-autojobs-more data-max="<?php echo esc_attr( (int) $autojobs_latest->max_num_pages ); ?>">
							<?php echo autojobs_icon( 'refresh', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span data-autojobs-more-label><?php echo esc_html( autojobs_t( 'load_more' ) ); ?></span>
						</button>
					</div>
				<?php endif; ?>
			</div>

			<?php get_sidebar(); ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( $autojobs_tips->have_posts() && autojobs_option_enabled( 'autojobs_show_tips', true ) ) : ?>
	<section class="autojobs-section autojobs-section--tips">
		<div class="autojobs-container">
			<header class="autojobs-section__head">
				<div>
					<h2 class="autojobs-section__title"><?php echo esc_html( autojobs_section_text( 'tips_title', 'career_advice' ) ); ?></h2>
					<p class="autojobs-section__sub"><?php echo esc_html( autojobs_section_text( 'tips_sub', 'career_advice_sub' ) ); ?></p>
				</div>
				<a class="autojobs-section__more" href="<?php echo esc_url( autojobs_blog_url() ); ?>">
					<?php echo esc_html( autojobs_t( 'all_articles' ) ); ?>
					<?php echo autojobs_icon( 'arrow-left', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			</header>

			<div class="autojobs-tips-grid">
				<?php
				while ( $autojobs_tips->have_posts() ) {
					$autojobs_tips->the_post();
					$autojobs_tip_image = autojobs_post_image_url( get_the_ID() );
					?>
					<article class="autojobs-tip">
						<a class="autojobs-tip__thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
							<?php if ( $autojobs_tip_image ) : ?>
								<img src="<?php echo esc_url( $autojobs_tip_image ); ?>" alt="" width="600" height="315" loading="lazy" decoding="async">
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
							<h3 class="autojobs-tip__title"><a href="<?php the_permalink(); ?>" data-aj-tr><?php echo esc_html( autojobs_title( get_the_ID() ) ); ?></a></h3>
							<p class="autojobs-tip__excerpt" data-aj-tr><?php echo esc_html( wp_trim_words( wp_strip_all_tags( get_the_excerpt() ), 18, '…' ) ); ?></p>
							<a class="autojobs-tip__link" href="<?php the_permalink(); ?>"><?php echo esc_html( autojobs_t( 'read_article' ) ); ?><?php echo autojobs_icon( 'arrow-left', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
						</div>
					</article>
					<?php
				}
				wp_reset_postdata();
				?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php if ( autojobs_option_enabled( 'autojobs_show_steps', true ) ) : ?>
<section class="autojobs-section autojobs-section--steps">
	<div class="autojobs-container">
		<header class="autojobs-section__head autojobs-section__head--center">
			<div>
				<h2 class="autojobs-section__title"><?php echo esc_html( autojobs_section_text( 'steps_title', 'how_it_works' ) ); ?></h2>
				<p class="autojobs-section__sub"><?php echo esc_html( autojobs_section_text( 'steps_sub', 'how_it_works_sub' ) ); ?></p>
			</div>
		</header>

		<div class="autojobs-steps">
			<?php
			$autojobs_steps = array(
				array( 'num' => '01', 'icon' => 'search', 'title' => autojobs_section_text( 'step1_title', 'step1_title' ), 'text' => autojobs_section_text( 'step1_text', 'step1_text' ) ),
				array( 'num' => '02', 'icon' => 'sliders', 'title' => autojobs_section_text( 'step2_title', 'step2_title' ), 'text' => autojobs_section_text( 'step2_text', 'step2_text' ) ),
				array( 'num' => '03', 'icon' => 'shield', 'title' => autojobs_section_text( 'step3_title', 'step3_title' ), 'text' => autojobs_section_text( 'step3_text', 'step3_text' ) ),
			);

			foreach ( $autojobs_steps as $autojobs_step ) :
				?>
				<div class="autojobs-step">
					<span class="autojobs-step__num" aria-hidden="true"><?php echo esc_html( $autojobs_step['num'] ); ?></span>
					<span class="autojobs-step__icon"><?php echo autojobs_icon( $autojobs_step['icon'], 26 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<h3 class="autojobs-step__title"><?php echo esc_html( $autojobs_step['title'] ); ?></h3>
					<p class="autojobs-step__text"><?php echo esc_html( $autojobs_step['text'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( autojobs_option_enabled( 'autojobs_show_cta', true ) ) : ?>
<section class="autojobs-cta">
	<div class="autojobs-container">
		<div class="autojobs-cta__box">
			<div class="autojobs-cta__content">
				<h2 class="autojobs-cta__title"><?php echo esc_html( autojobs_section_text( 'cta_title', 'cta_title' ) ); ?></h2>
				<p class="autojobs-cta__text"><?php echo esc_html( autojobs_section_text( 'cta_text', 'cta_text' ) ); ?></p>
			</div>
			<a class="autojobs-btn autojobs-btn--light autojobs-btn--lg" href="<?php echo esc_url( get_post_type_archive_link( 'job' ) ); ?>">
				<span><?php echo esc_html( autojobs_section_text( 'cta_btn', 'start_browsing' ) ); ?></span>
				<?php echo autojobs_icon( 'arrow-left', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		</div>
	</div>
</section>
<?php endif; ?>

<?php
get_footer();
