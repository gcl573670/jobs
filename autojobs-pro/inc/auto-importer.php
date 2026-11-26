<?php
/**
 * Automated feed importer, WP-Cron, cover-image generator and admin screen.
 *
 * @package AutoJobs_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Stored feeds.
 *
 * @return array<int,array<string,mixed>>
 */
function autojobs_get_feeds() {
	$feeds = get_option( 'autojobs_feeds', array() );

	return is_array( $feeds ) ? $feeds : array();
}

/**
 * Import frequency in hours.
 *
 * @return int
 */
function autojobs_import_frequency() {
	$hours = (int) get_option( 'autojobs_importer_frequency', 6 );

	return in_array( $hours, array( 1, 3, 6, 12 ), true ) ? $hours : 6;
}

/**
 * Content language of the site itself (not the visitor cookie).
 *
 * @return string ar|en
 */
function autojobs_site_content_language() {
	return 0 === strpos( (string) get_locale(), 'ar' ) ? 'ar' : 'en';
}

/**
 * Which content language the importer should keep.
 *
 * @return string ar|en|all
 */
function autojobs_import_wanted_language() {
	$mode = (string) get_theme_mod( 'autojobs_import_language', 'site' );

	// "site" keeps all sources and localises the listing structure; strict
	// language filters are explicit choices so an Arabic site is never empty.
	if ( 'site' === $mode ) {
		return 'all';
	}

	return in_array( $mode, array( 'ar', 'en', 'all' ), true ) ? $mode : 'all';
}

/**
 * Ready-to-use default feeds.
 *
 * @return array<int,array<string,string|int>>
 */
function autojobs_default_feeds() {
	$feeds = array(
		array(
			'url'      => 'https://jobicy.com/?feed=job_feed',
			'name'     => 'Jobicy',
			'category' => 'remote-work',
			'location' => 'remote',
			'type'     => 'full-time',
			'enabled'  => 1,
		),
		array(
			'url'      => 'https://weworkremotely.com/categories/remote-programming-jobs.rss',
			'name'     => 'We Work Remotely — Programming',
			'category' => 'it-software',
			'location' => 'remote',
			'type'     => 'full-time',
			'enabled'  => 1,
		),
		array(
			'url'      => 'https://weworkremotely.com/categories/remote-customer-support-jobs.rss',
			'name'     => 'We Work Remotely — Customer Support',
			'category' => 'admin-secretarial',
			'location' => 'remote',
			'type'     => 'full-time',
			'enabled'  => 1,
		),
		array(
			'url'      => 'https://weworkremotely.com/categories/remote-sales-and-marketing-jobs.rss',
			'name'     => 'We Work Remotely — Sales & Marketing',
			'category' => 'sales-marketing',
			'location' => 'remote',
			'type'     => 'full-time',
			'enabled'  => 1,
		),
		array(
			'url'      => 'https://weworkremotely.com/categories/remote-management-and-finance-jobs.rss',
			'name'     => 'We Work Remotely — Management & Finance',
			'category' => 'accounting-finance',
			'location' => 'remote',
			'type'     => 'full-time',
			'enabled'  => 1,
		),
		array(
			'url'      => 'https://remotive.com/remote-jobs/feed?category=software-dev',
			'name'     => 'Remotive — Software',
			'category' => 'it-software',
			'location' => 'remote',
			'type'     => 'full-time',
			'enabled'  => 1,
		),
		array(
			'url'      => 'https://remotive.com/remote-jobs/feed?category=marketing',
			'name'     => 'Remotive — Marketing',
			'category' => 'sales-marketing',
			'location' => 'remote',
			'type'     => 'full-time',
			'enabled'  => 1,
		),
		array(
			'url'      => 'https://remotive.com/remote-jobs/feed?category=design',
			'name'     => 'Remotive — Design',
			'category' => 'design-creative',
			'location' => 'remote',
			'type'     => 'full-time',
			'enabled'  => 1,
		),
		array(
			'url'      => 'https://www.tanitjobs.com/rss',
			'name'     => 'TanitJobs — تونس',
			'category' => 'engineering',
			'location' => 'tunisia',
			'type'     => 'full-time',
			'enabled'  => 1,
		),
		array(
			'url'      => 'https://larajobs.com/feed',
			'name'     => 'LaraJobs',
			'category' => 'it-software',
			'location' => 'remote',
			'type'     => 'full-time',
			'enabled'  => 1,
		),
		array(
			'url'      => 'https://jobspresso.co/?feed=job_feed',
			'name'     => 'Jobspresso',
			'category' => 'remote-work',
			'location' => 'remote',
			'type'     => 'full-time',
			'enabled'  => 1,
		),
		array(
			'url'      => 'https://weworkremotely.com/remote-jobs.rss',
			'name'     => 'We Work Remotely',
			'category' => 'remote-work',
			'location' => 'remote',
			'type'     => 'full-time',
			'enabled'  => 1,
		),
		array(
			'url'      => 'https://himalayas.app/jobs/rss',
			'name'     => 'Himalayas',
			'category' => 'remote-work',
			'location' => 'remote',
			'type'     => 'full-time',
			'enabled'  => 1,
		),
		array(
			'url'      => 'https://jobs.wordpress.net/feed/',
			'name'     => 'WordPress Jobs',
			'category' => 'it-software',
			'location' => 'remote',
			'type'     => 'full-time',
			'enabled'  => 1,
		),
		array(
			'url'      => 'https://weworkremotely.com/categories/remote-design-jobs.rss',
			'name'     => 'We Work Remotely — Design',
			'category' => 'design-creative',
			'location' => 'remote',
			'type'     => 'full-time',
			'enabled'  => 1,
		),
		array(
			'url'      => 'https://nodesk.co/remote-jobs/index.xml',
			'name'     => 'NoDesk',
			'category' => 'remote-work',
			'location' => 'remote',
			'type'     => 'full-time',
			'enabled'  => 1,
		),
		array(
			'url'      => 'https://euremotejobs.com/feed/',
			'name'     => 'EU Remote Jobs',
			'category' => 'remote-work',
			'location' => 'remote',
			'type'     => 'full-time',
			'enabled'  => 1,
		),
		array(
			'url'      => 'https://remotive.com/remote-jobs/feed',
			'name'     => 'Remotive — كل التخصصات',
			'category' => 'remote-work',
			'location' => 'remote',
			'type'     => 'full-time',
			'enabled'  => 1,
		),
		array(
			'url'      => 'https://www.mozilla.org/en-US/careers/feed/',
			'name'     => 'Mozilla — وظائف الشركة',
			'category' => 'it-software',
			'location' => 'remote',
			'type'     => 'full-time',
			'enabled'  => 1,
		),
	);

	foreach ( $feeds as $index => $feed ) {
		$feeds[ $index ]['lang'] = 'https://www.tanitjobs.com/rss' === $feed['url'] ? 'ar' : 'en';
	}

	return $feeds;
}

/**
 * Curated group for a bundled source, used by the ready-made presets.
 *
 * @param string $url Feed URL.
 * @return string global|arabic|companies
 */
function autojobs_source_group_of( $url ) {
	$url = untrailingslashit( (string) $url );

	if ( 'https://www.tanitjobs.com/rss' === $url ) {
		return 'arabic';
	}

	if ( in_array( $url, array( 'https://www.mozilla.org/en-US/careers/feed', 'https://jobs.wordpress.net/feed' ), true ) ) {
		return 'companies';
	}

	return 'global';
}

/**
 * Add every bundled source of one group, without duplicating existing feeds.
 *
 * @param string $group global|arabic|companies|all.
 * @return int Number of feeds added.
 */
function autojobs_add_feeds_group( $group ) {
	$feeds    = autojobs_get_feeds();
	$existing = array();
	$added    = 0;

	foreach ( $feeds as $feed ) {
		if ( ! empty( $feed['url'] ) ) {
			$existing[] = untrailingslashit( (string) $feed['url'] );
		}
	}

	foreach ( autojobs_default_feeds() as $default ) {
		if ( 'all' !== $group && autojobs_source_group_of( $default['url'] ) !== $group ) {
			continue;
		}

		if ( in_array( untrailingslashit( $default['url'] ), $existing, true ) ) {
			continue;
		}

		$cat  = get_term_by( 'slug', $default['category'], 'job_category' );
		$loc  = get_term_by( 'slug', $default['location'], 'job_location' );
		$type = get_term_by( 'slug', $default['type'], 'job_type' );

		$feeds[] = array(
			'url'      => $default['url'],
			'name'     => $default['name'],
			'category' => $cat instanceof WP_Term ? (int) $cat->term_id : 0,
			'location' => $loc instanceof WP_Term ? (int) $loc->term_id : 0,
			'type'     => $type instanceof WP_Term ? (int) $type->term_id : 0,
			'lang'     => isset( $default['lang'] ) ? (string) $default['lang'] : '',
			'enabled'  => 1,
		);

		$existing[] = untrailingslashit( $default['url'] );
		$added++;
	}

	if ( $added ) {
		update_option( 'autojobs_feeds', $feeds );
	}

	return $added;
}

/**
 * Create the default feeds with resolved taxonomy IDs.
 *
 * @return void
 */
function autojobs_seed_default_feeds() {
	$existing = get_option( 'autojobs_feeds', array() );
	$feeds    = is_array( $existing ) ? $existing : array();
	$have     = array();

	foreach ( $feeds as $feed ) {
		if ( isset( $feed['url'] ) ) {
			$have[] = untrailingslashit( (string) $feed['url'] );
		}
	}

	foreach ( autojobs_default_feeds() as $default ) {
		if ( in_array( untrailingslashit( $default['url'] ), $have, true ) ) {
			continue;
		}

		$cat  = get_term_by( 'slug', $default['category'], 'job_category' );
		$loc  = get_term_by( 'slug', $default['location'], 'job_location' );
		$type = get_term_by( 'slug', $default['type'], 'job_type' );

		$feeds[] = array(
			'url'      => $default['url'],
			'name'     => $default['name'],
			'category' => $cat instanceof WP_Term ? (int) $cat->term_id : 0,
			'location' => $loc instanceof WP_Term ? (int) $loc->term_id : 0,
			'type'     => $type instanceof WP_Term ? (int) $type->term_id : 0,
			'lang'     => isset( $default['lang'] ) ? (string) $default['lang'] : '',
			'enabled'  => (int) $default['enabled'],
		);
	}

	if ( '5' !== get_option( 'autojobs_feeds_defaults_version' ) ) {
		$defaults = array();

		foreach ( autojobs_default_feeds() as $default ) {
			$defaults[ untrailingslashit( $default['url'] ) ] = $default;
		}

		foreach ( $feeds as $index => $feed ) {
			$key = untrailingslashit( (string) $feed['url'] );

			if ( isset( $defaults[ $key ] ) && ! empty( $defaults[ $key ]['lang'] ) ) {
				$feeds[ $index ]['lang'] = (string) $defaults[ $key ]['lang'];
			}
		}

		update_option( 'autojobs_feeds_defaults_version', '5' );
	}

	update_option( 'autojobs_feeds', $feeds );
}

/**
 * Cron schedule for the importer.
 *
 * @param array $schedules Schedules.
 * @return array
 */
function autojobs_cron_schedules( $schedules ) {
	$schedules['autojobs_interval'] = array(
		'interval' => autojobs_import_frequency() * HOUR_IN_SECONDS,
		'display'  => sprintf( autojobs_t( 'admin_every_hours' ), autojobs_import_frequency() ),
	);

	return $schedules;
}
add_filter( 'cron_schedules', 'autojobs_cron_schedules' );

/**
 * (Re)schedule the importer.
 *
 * @return void
 */
function autojobs_schedule_importer() {
	$timestamp = wp_next_scheduled( 'autojobs_importer_cron' );

	if ( $timestamp ) {
		wp_unschedule_event( $timestamp, 'autojobs_importer_cron' );
	}

	wp_schedule_event( time() + 5 * MINUTE_IN_SECONDS, 'autojobs_interval', 'autojobs_importer_cron' );

	if ( ! wp_next_scheduled( 'autojobs_cover_sweep' ) ) {
		wp_schedule_event( time() + 10 * MINUTE_IN_SECONDS, 'hourly', 'autojobs_cover_sweep' );
	}

	if ( ! wp_next_scheduled( 'autojobs_source_image_sweep' ) ) {
		wp_schedule_event( time() + 20 * MINUTE_IN_SECONDS, 'hourly', 'autojobs_source_image_sweep' );
	}

	if ( ! wp_next_scheduled( 'autojobs_topup_cron' ) ) {
		wp_schedule_event( time() + 15 * MINUTE_IN_SECONDS, 'hourly', 'autojobs_topup_cron' );
	}
}

/**
 * Target number of published jobs the site keeps topped up automatically.
 *
 * @return int
 */
function autojobs_import_target() {
	$target = (int) get_theme_mod( 'autojobs_import_target', 240 );

	return max( 0, min( 5000, $target ) );
}

/**
 * Hourly top-up: pull more listings whenever the published job count is below
 * the target, so the archive keeps growing from the enabled sources.
 *
 * @return void
 */
function autojobs_topup_import() {
	if ( ! get_theme_mod( 'autojobs_import_enabled', true ) ) {
		return;
	}

	if ( get_transient( 'autojobs_importer_lock' ) ) {
		return;
	}

	$target = autojobs_import_target();

	if ( $target < 1 || autojobs_jobs_count() >= $target ) {
		return;
	}

	autojobs_run_importer();
}
add_action( 'autojobs_topup_cron', 'autojobs_topup_import' );

/**
 * Guarantee the recurring importer and top-up events exist, even on sites that
 * were configured before this version.
 *
 * @return void
 */
function autojobs_ensure_cron() {
	if ( ! wp_next_scheduled( 'autojobs_importer_cron' ) ) {
		autojobs_schedule_importer();

		return;
	}

	if ( ! wp_next_scheduled( 'autojobs_topup_cron' ) ) {
		wp_schedule_event( time() + 15 * MINUTE_IN_SECONDS, 'hourly', 'autojobs_topup_cron' );
	}
}
add_action( 'init', 'autojobs_ensure_cron', 20 );
add_action( 'autojobs_importer_cron', 'autojobs_run_importer' );

/**
 * Register the importer admin page.
 *
 * @return void
 */
function autojobs_importer_menu() {
	add_submenu_page(
		'edit.php?post_type=job',
		autojobs_t( 'admin_import_title' ),
		autojobs_t( 'admin_import_title' ),
		'manage_options',
		'autojobs-importer',
		'autojobs_importer_page'
	);
}
add_action( 'admin_menu', 'autojobs_importer_menu' );

/**
 * Save feed settings.
 *
 * @return void
 */
function autojobs_save_feeds() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html( autojobs_t( 'admin_access_denied' ) ) );
	}

	check_admin_referer( 'autojobs_save_feeds' );

	$posted = isset( $_POST['feeds'] ) && is_array( $_POST['feeds'] ) ? wp_unslash( $_POST['feeds'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$feeds  = array();
	$langs  = array();

	foreach ( autojobs_get_feeds() as $current_feed ) {
		if ( ! empty( $current_feed['url'] ) ) {
			$langs[ untrailingslashit( (string) $current_feed['url'] ) ] = isset( $current_feed['lang'] ) ? (string) $current_feed['lang'] : '';
		}
	}

	foreach ( $posted as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}

		$url = isset( $row['url'] ) ? esc_url_raw( trim( (string) $row['url'] ) ) : '';

		if ( '' === $url || ! empty( $row['delete'] ) ) {
			continue;
		}

		$feeds[] = array(
			'url'      => $url,
			'name'     => isset( $row['name'] ) ? sanitize_text_field( (string) $row['name'] ) : '',
			'category' => isset( $row['category'] ) ? absint( $row['category'] ) : 0,
			'location' => isset( $row['location'] ) ? absint( $row['location'] ) : 0,
			'type'     => isset( $row['type'] ) ? absint( $row['type'] ) : 0,
			'lang'     => isset( $langs[ untrailingslashit( $url ) ] ) ? $langs[ untrailingslashit( $url ) ] : '',
			'enabled'  => empty( $row['enabled'] ) ? 0 : 1,
		);
	}

	update_option( 'autojobs_feeds', $feeds );

	$frequency = isset( $_POST['frequency'] ) ? absint( $_POST['frequency'] ) : 6;
	$frequency = in_array( $frequency, array( 1, 3, 6, 12 ), true ) ? $frequency : 6;
	update_option( 'autojobs_importer_frequency', $frequency );

	autojobs_schedule_importer();

	wp_safe_redirect(
		add_query_arg(
			array(
				'page'     => 'autojobs-importer',
				'aj_saved' => '1',
			),
			admin_url( 'edit.php?post_type=job' )
		)
	);
	exit;
}
add_action( 'admin_post_autojobs_save_feeds', 'autojobs_save_feeds' );

/**
 * AJAX "Run now".
 *
 * @return void
 */
function autojobs_run_import_now() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'message' => autojobs_t( 'admin_access_denied' ) ), 403 );
	}

	check_ajax_referer( 'autojobs_import_run', 'nonce' );

	wp_send_json_success( autojobs_run_importer() );
}
add_action( 'wp_ajax_autojobs_run_import', 'autojobs_run_import_now' );

/**
 * Render a taxonomy select for a feed row.
 *
 * @param string $taxonomy  Taxonomy.
 * @param string $name      Field name.
 * @param int    $selected  Selected term ID.
 * @param string $no_option Empty option label.
 * @return void
 */
function autojobs_render_term_select( $taxonomy, $name, $selected, $no_option ) {
	$terms = get_terms(
		array(
			'taxonomy'   => $taxonomy,
			'hide_empty' => false,
			'number'     => 200,
		)
	);

	echo '<select name="' . esc_attr( $name ) . '" class="autojobs-select">';
	echo '<option value="0">' . esc_html( $no_option ) . '</option>';

	if ( ! is_wp_error( $terms ) ) {
		foreach ( $terms as $term ) {
			printf(
				'<option value="%1$d"%3$s>%2$s</option>',
				absint( $term->term_id ),
				esc_html( autojobs_term_name( $term ) ),
				selected( (int) $selected, (int) $term->term_id, false )
			);
		}
	}

	echo '</select>';
}

/**
 * Importer admin screen.
 *
 * @return void
 */
function autojobs_importer_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$feeds     = autojobs_get_feeds();
	$frequency = autojobs_import_frequency();
	$last_run  = get_option( 'autojobs_importer_last_run', array() );
	$next_run  = wp_next_scheduled( 'autojobs_importer_cron' );
	$rows      = $feeds;
	$rows[]    = array(
		'url'      => '',
		'name'     => '',
		'category' => 0,
		'location' => 0,
		'type'     => 0,
		'enabled'  => 1,
	);
	?>
	<div class="wrap autojobs-admin">
		<h1><?php echo esc_html( autojobs_t( 'admin_import_title' ) ); ?></h1>

		<?php if ( isset( $_GET['aj_saved'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
			<div class="notice notice-success is-dismissible"><p><?php echo esc_html( autojobs_t( 'admin_saved' ) ); ?></p></div>
		<?php endif; ?>

		<div class="autojobs-admin-cards">
			<div class="autojobs-admin-card">
				<h2><?php echo esc_html( autojobs_t( 'admin_automation' ) ); ?></h2>
				<p><?php echo esc_html( sprintf( autojobs_t( 'admin_cycle' ), $frequency ) ); ?></p>
				<p>
					<?php
					echo $next_run
						? esc_html( sprintf( autojobs_t( 'admin_next_run' ), wp_date( 'Y-m-d H:i', $next_run ) ) )
						: esc_html( autojobs_t( 'admin_no_schedule' ) );
					?>
				</p>

				<?php if ( ! empty( $last_run['time'] ) ) : ?>
					<p>
						<?php
						echo esc_html(
							sprintf(
								autojobs_t( 'admin_last_run' ),
								wp_date( 'Y-m-d H:i', (int) $last_run['time'] ),
								(int) $last_run['imported'],
								(int) $last_run['skipped']
							)
						);
						?>
					</p>
				<?php endif; ?>

				<p>
					<button type="button" class="button button-primary" id="autojobs-run-import">
						<?php echo esc_html( autojobs_t( 'admin_run_now' ) ); ?>
					</button>
					<span class="spinner" id="autojobs-run-spinner" style="float:none;margin:0 6px;"></span>
				</p>
				<div id="autojobs-run-result" class="autojobs-admin-result" role="status" aria-live="polite"></div>
			</div>

			<div class="autojobs-admin-card">
				<h2><?php echo esc_html( autojobs_t( 'admin_how' ) ); ?></h2>
				<ol>
					<li><?php echo esc_html( autojobs_t( 'admin_how_1' ) ); ?></li>
					<li><?php echo esc_html( autojobs_t( 'admin_how_2' ) ); ?></li>
					<li><?php echo esc_html( autojobs_t( 'admin_how_3' ) ); ?></li>
					<li><?php echo esc_html( autojobs_t( 'admin_how_4' ) ); ?></li>
				</ol>
			</div>
		</div>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="autojobs_save_feeds">
			<?php wp_nonce_field( 'autojobs_save_feeds' ); ?>

			<h2><?php echo esc_html( autojobs_t( 'admin_frequency' ) ); ?></h2>
			<p>
				<label for="autojobs-frequency"><strong><?php echo esc_html( autojobs_t( 'admin_frequency' ) ); ?></strong></label><br>
				<select name="frequency" id="autojobs-frequency" class="autojobs-select">
					<?php foreach ( array( 1, 3, 6, 12 ) as $hours ) : ?>
						<option value="<?php echo esc_attr( $hours ); ?>" <?php selected( $frequency, $hours ); ?>>
							<?php echo esc_html( sprintf( autojobs_t( 'admin_every_hours' ), (int) $hours ) ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</p>

			<h2><?php echo esc_html( autojobs_t( 'admin_sources' ) ); ?></h2>
			<table class="widefat striped autojobs-feeds-table">
				<thead>
					<tr>
						<th><?php echo esc_html( autojobs_t( 'admin_feed_url' ) ); ?></th>
						<th><?php echo esc_html( autojobs_t( 'admin_feed_name' ) ); ?></th>
						<th><?php echo esc_html( autojobs_t( 'admin_category' ) ); ?></th>
						<th><?php echo esc_html( autojobs_t( 'admin_location' ) ); ?></th>
						<th><?php echo esc_html( autojobs_t( 'admin_type' ) ); ?></th>
						<th><?php echo esc_html( autojobs_t( 'admin_enabled' ) ); ?></th>
						<th><?php echo esc_html( autojobs_t( 'admin_delete' ) ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $rows as $index => $feed ) : ?>
						<tr>
							<td><input type="url" class="widefat" name="feeds[<?php echo esc_attr( $index ); ?>][url]" value="<?php echo esc_attr( $feed['url'] ); ?>" placeholder="https://example.com/jobs/feed"></td>
							<td><input type="text" class="widefat" name="feeds[<?php echo esc_attr( $index ); ?>][name]" value="<?php echo esc_attr( $feed['name'] ); ?>" placeholder="Example Jobs"></td>
							<td><?php autojobs_render_term_select( 'job_category', 'feeds[' . $index . '][category]', $feed['category'], autojobs_t( 'admin_no_taxonomy' ) ); ?></td>
							<td><?php autojobs_render_term_select( 'job_location', 'feeds[' . $index . '][location]', $feed['location'], autojobs_t( 'admin_no_location' ) ); ?></td>
							<td><?php autojobs_render_term_select( 'job_type', 'feeds[' . $index . '][type]', $feed['type'], autojobs_t( 'admin_no_location' ) ); ?></td>
							<td><input type="checkbox" name="feeds[<?php echo esc_attr( $index ); ?>][enabled]" value="1" <?php checked( ! empty( $feed['enabled'] ) ); ?>></td>
							<td><input type="checkbox" name="feeds[<?php echo esc_attr( $index ); ?>][delete]" value="1"></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>

			<p class="description"><?php echo esc_html( autojobs_t( 'admin_empty_row_hint' ) ); ?></p>

			<?php submit_button( autojobs_t( 'admin_save_settings' ) ); ?>
		</form>
	</div>

	<script>
	( function () {
		var button = document.getElementById( 'autojobs-run-import' );
		var spinner = document.getElementById( 'autojobs-run-spinner' );
		var result = document.getElementById( 'autojobs-run-result' );

		if ( ! button ) {
			return;
		}

		button.addEventListener( 'click', function () {
			button.disabled = true;
			spinner.classList.add( 'is-active' );
			result.textContent = '<?php echo esc_js( autojobs_t( 'admin_running' ) ); ?>';

			var body = new URLSearchParams();
			body.append( 'action', 'autojobs_run_import' );
			body.append( 'nonce', '<?php echo esc_js( wp_create_nonce( 'autojobs_import_run' ) ); ?>' );

			fetch( ajaxurl, { method: 'POST', credentials: 'same-origin', body: body } )
				.then( function ( response ) { return response.json(); } )
				.then( function ( payload ) {
					if ( ! payload.success ) {
						result.textContent = payload.data && payload.data.message ? payload.data.message : 'Error';
						return;
					}

					var data = payload.data;
					var lines = [
						'<?php echo esc_js( autojobs_t( 'admin_new_jobs' ) ); ?>'.replace( '%s', data.imported ),
						'<?php echo esc_js( autojobs_t( 'admin_duplicates' ) ); ?>'.replace( '%s', data.skipped )
					];

					if ( data.errors && data.errors.length ) {
						lines.push( '<?php echo esc_js( autojobs_t( 'admin_alerts' ) ); ?>' );
						data.errors.forEach( function ( message ) {
							lines.push( '• ' + message );
						} );
					}

					result.innerHTML = '';
					lines.forEach( function ( line ) {
						var p = document.createElement( 'p' );
						p.textContent = line;
						result.appendChild( p );
					} );
				} )
				.catch( function () {
					result.textContent = '<?php echo esc_js( autojobs_t( 'admin_connection_error' ) ); ?>';
				} )
				.finally( function () {
					button.disabled = false;
					spinner.classList.remove( 'is-active' );
				} );
		} );
	}() );
	</script>
	<?php
}

/**
 * Admin styles for theme screens.
 *
 * @return void
 */
function autojobs_admin_styles() {
	$screen = get_current_screen();

	if ( ! $screen || false === strpos( (string) $screen->id, 'autojobs' ) ) {
		return;
	}
	?>
	<style>
		.autojobs-admin-cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:16px;margin:16px 0 24px}
		.autojobs-admin-card{background:#fff;border:1px solid #dcdcde;border-radius:8px;padding:8px 18px}
		.autojobs-admin-card h2{margin-top:10px;font-size:15px}
		.autojobs-feeds-table input[type=text],.autojobs-feeds-table input[type=url]{min-width:170px}
		.autojobs-feeds-table .autojobs-select{max-width:160px}
		.autojobs-admin-result{margin-top:10px;font-size:13px;line-height:1.7}
		.autojobs-admin-field{margin-bottom:16px}
		.autojobs-admin-field label{display:block;margin-bottom:5px}
		.autojobs-admin-field .description{display:block;margin-top:4px}
		.autojobs-admin-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:0 24px}
		.autojobs-admin-list{margin:0 0 14px;padding-inline-start:18px}
		.autojobs-admin-list li{margin-bottom:4px}
		.autojobs-badge-ok{display:inline-block;background:#d1fae5;color:#047857;border-radius:999px;padding:0 8px;font-size:11px;margin-inline-start:6px}
	</style>
	<?php
}
add_action( 'admin_head', 'autojobs_admin_styles' );

/**
 * Normalise imported text.
 *
 * @param string $html Raw HTML.
 * @return string
 */
function autojobs_clean_imported_text( $html ) {
	$html = preg_replace( '#<(script|style|noscript)[^>]*>.*?</\1>#is', ' ', (string) $html );
	$text = wp_strip_all_tags( $html );
	$text = html_entity_decode( $text, ENT_QUOTES, 'UTF-8' );
	$text = preg_replace( '/[\x{00A0}\t ]+/u', ' ', $text );
	$text = preg_replace( "/\r\n|\r/", "\n", $text );
	$text = preg_replace( "/\n{2,}/", "\n", $text );

	return trim( (string) $text );
}

/**
 * Split text into sentences.
 *
 * @param string $text Text.
 * @return array<int,string>
 */
function autojobs_split_sentences( $text ) {
	$sentences = preg_split( '/(?<=[.!؟?])\s+/u', (string) $text, -1, PREG_SPLIT_NO_EMPTY );

	return is_array( $sentences ) ? $sentences : array( (string) $text );
}

/**
 * Whether a string contains Arabic characters.
 *
 * @param string $text Text.
 * @return bool
 */
function autojobs_is_arabic( $text ) {
	return (bool) preg_match( '/\p{Arabic}/u', (string) $text );
}

/**
 * Best-effort employer name from a feed item.
 *
 * @param SimplePie_Item $item Feed item.
 * @param string         $raw  Raw item HTML.
 * @return string
 */
function autojobs_feed_company( $item, $raw ) {
	$plain = trim(
		preg_replace(
			'/\s+/u',
			' ',
			wp_strip_all_tags( html_entity_decode( (string) $raw, ENT_QUOTES, 'UTF-8' ) )
		)
	);

	$patterns = array(
		'/<job:company[^>]*>(.*?)<\/job:company>/is',
		'/(?:Company|Employer|Hiring organization|Organisation)\s*[:\-]\s*([^\n\r<]{2,80})/i',
		'/(?:الشركة|جهة العمل|المؤسسة|صاحب العمل)\s*[:\-]\s*([^\n\r<]{2,80})/u',
	);

	foreach ( $patterns as $pattern ) {
		if ( preg_match( $pattern, (string) $raw, $match ) ) {
			$company = trim( wp_strip_all_tags( html_entity_decode( $match[1], ENT_QUOTES, 'UTF-8' ) ) );

			if ( mb_strlen( $company, 'UTF-8' ) >= 2 && mb_strlen( $company, 'UTF-8' ) <= 80 ) {
				return $company;
			}
		}

		if ( preg_match( $pattern, $plain, $match ) ) {
			$company = trim( $match[1] );

			if ( mb_strlen( $company, 'UTF-8' ) >= 2 && mb_strlen( $company, 'UTF-8' ) <= 80 ) {
				return $company;
			}
		}
	}

	return '';
}

/**
 * First image in raw HTML.
 *
 * @param string $html HTML.
 * @return string
 */
function autojobs_first_image_url( $html ) {
	if ( preg_match( '/<img[^>]+(?:data-src|src)=["\']([^"\']+)["\']/i', (string) $html, $matches ) ) {
		$url = esc_url_raw( html_entity_decode( $matches[1], ENT_QUOTES, 'UTF-8' ) );

		if ( $url ) {
			return $url;
		}
	}

	return '';
}

/**
 * Image URL from media:content or enclosure elements.
 *
 * @param SimplePie_Item $item Feed item.
 * @return string
 */
function autojobs_feed_media_url( $item ) {
	foreach ( array( 'media:content', 'media:thumbnail', 'enclosure' ) as $tag ) {
		$elements = $item->get_item_tags( 'http://search.yahoo.com/mrss/', $tag );

		if ( empty( $elements ) && 'enclosure' === $tag ) {
			$elements = $item->get_enclosures();
		}

		if ( empty( $elements ) ) {
			continue;
		}

		foreach ( $elements as $element ) {
			$url = '';

			if ( is_array( $element ) && isset( $element['attribs']['']['url'] ) ) {
				$url = $element['attribs']['']['url'];
			} elseif ( is_object( $element ) && method_exists( $element, 'get_link' ) ) {
				$url = $element->get_link();
			}

			$url = esc_url_raw( $url );

			if ( $url ) {
				return $url;
			}
		}
	}

	return '';
}

/**
 * Build the structured post body for an imported job.
 *
 * @param string $title    Job title.
 * @param string $text     Cleaned text.
 * @param array  $taxonomy Localized term names.
 * @param bool   $is_ar    Whether to build Arabic sections.
 * @return string
 */
function autojobs_build_imported_content( $title, $text, $taxonomy, $is_ar ) {
	$text      = mb_substr( (string) $text, 0, 6000, 'UTF-8' );
	$sentences = autojobs_split_sentences( $text );
	$intro     = implode( ' ', array_slice( $sentences, 0, 2 ) );

	$labels = $is_ar
		? array(
			'summary'      => 'ملخص الوظيفة',
			'role'         => 'المسمى الوظيفي',
			'field'        => 'التخصص',
			'place'        => 'مقر العمل',
			'type'         => 'نوع الدوام',
			'apply'        => 'طريقة التقديم',
			'apply_value'  => 'عبر رابط المصدر الرسمي المرفق في نهاية الإعلان.',
			'description'  => 'وصف الوظيفة',
			'unknown'      => 'غير محدد',
		)
		: array(
			'summary'      => 'Job Summary',
			'role'         => 'Role',
			'field'        => 'Category',
			'place'        => 'Location',
			'type'         => 'Employment type',
			'apply'        => 'How to apply',
			'apply_value'  => 'Through the official source link at the end of this listing.',
			'description'  => 'Job Description',
			'unknown'      => 'Not specified',
		);

	$html  = '<p>' . esc_html( $intro ) . '</p>';
	$html .= '<h2>' . esc_html( $labels['summary'] ) . '</h2>';
	$html .= '<ul class="autojobs-job-facts">';
	$html .= '<li><strong>' . esc_html( $labels['role'] ) . ':</strong> ' . esc_html( $title ) . '</li>';
	$html .= '<li><strong>' . esc_html( $labels['field'] ) . ':</strong> ' . esc_html( ! empty( $taxonomy['job_category'] ) ? $taxonomy['job_category'] : $labels['unknown'] ) . '</li>';
	$html .= '<li><strong>' . esc_html( $labels['place'] ) . ':</strong> ' . esc_html( ! empty( $taxonomy['job_location'] ) ? $taxonomy['job_location'] : $labels['unknown'] ) . '</li>';
	$html .= '<li><strong>' . esc_html( $labels['type'] ) . ':</strong> ' . esc_html( ! empty( $taxonomy['job_type'] ) ? $taxonomy['job_type'] : $labels['unknown'] ) . '</li>';
	$html .= '<li><strong>' . esc_html( $labels['apply'] ) . ':</strong> ' . esc_html( $labels['apply_value'] ) . '</li>';
	$html .= '</ul>';
	$html .= '<h2>' . esc_html( $labels['description'] ) . '</h2>';

	$chunks = array_chunk( array_slice( $sentences, 2 ), 3 );

	foreach ( $chunks as $chunk ) {
		$paragraph = trim( implode( ' ', $chunk ) );

		if ( '' !== $paragraph ) {
			$html .= '<p>' . esc_html( $paragraph ) . '</p>';
		}
	}

	return $html;
}

/**
 * Whether a job already exists (source URL or title hash).
 *
 * @param string $source_url Source URL.
 * @param string $title_hash Title hash.
 * @return bool
 */
function autojobs_find_existing_job( $source_url, $title_hash ) {
	$meta_query = array( 'relation' => 'OR' );

	if ( $source_url ) {
		$meta_query[] = array(
			'key'   => '_job_source_url',
			'value' => $source_url,
		);
	}

	$meta_query[] = array(
		'key'   => '_job_title_hash',
		'value' => $title_hash,
	);

	$existing = new WP_Query(
		array(
			'post_type'              => 'job',
			'post_status'            => array( 'publish', 'draft', 'pending', 'future', 'private' ),
			'posts_per_page'         => 1,
			'fields'                 => 'ids',
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
			'meta_query'             => $meta_query, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
		)
	);

	return ! empty( $existing->posts ) ? (int) $existing->posts[0] : 0;
}

/**
 * Try to read the social preview image (og:image / twitter:image) of a job page.
 *
 * @param string $url Source page URL.
 * @return string
 */
function autojobs_source_og_image( $url ) {
	$url = esc_url_raw( (string) $url );

	if ( ! $url || ! wp_http_validate_url( $url ) ) {
		return '';
	}

	$response = wp_safe_remote_get(
		$url,
		array(
			'timeout'             => 8,
			'redirection'         => 3,
			'limit_response_size' => 512000,
			'user-agent'          => 'Mozilla/5.0 (compatible; AutoJobsPro/1.0; +' . home_url( '/' ) . ')',
		)
	);

	if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
		return '';
	}

	$html = (string) wp_remote_retrieve_body( $response );

	if ( '' === $html ) {
		return '';
	}

	$patterns = array(
		'/<meta[^>]+(?:property|name)=["\'](?:og:image:secure_url|og:image|twitter:image:src|twitter:image)["\'][^>]+content=["\']([^"\']+)["\']/i',
		'/<meta[^>]+content=["\']([^"\']+)["\'][^>]+(?:property|name)=["\'](?:og:image:secure_url|og:image|twitter:image:src|twitter:image)["\']/i',
	);

	foreach ( $patterns as $pattern ) {
		if ( ! preg_match( $pattern, $html, $match ) ) {
			continue;
		}

		$image = html_entity_decode( trim( $match[1] ), ENT_QUOTES, 'UTF-8' );

		if ( 0 === strpos( $image, '//' ) ) {
			$image = ( is_ssl() ? 'https:' : 'http:' ) . $image;
		}

		$image = esc_url_raw( $image );

		if ( $image && wp_http_validate_url( $image ) ) {
			return $image;
		}
	}

	return '';
}

/**
 * Sideload a remote image and set it as the featured image.
 *
 * @param int    $post_id Post ID.
 * @param string $url     Image URL.
 * @return bool
 */
function autojobs_sideload_image( $post_id, $url ) {
	if ( ! $url || ! wp_http_validate_url( $url ) ) {
		return false;
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$tmp = download_url( $url, 10 );

	if ( is_wp_error( $tmp ) ) {
		return false;
	}

	$path = wp_parse_url( $url, PHP_URL_PATH );
	$name = $path ? basename( $path ) : '';

	if ( '' === $name || '.' === $name[0] || ! preg_match( '/\.(jpe?g|png|webp|gif)$/i', $name ) ) {
		$name = 'job-image.jpg';
	}

	$attachment_id = media_handle_sideload(
		array(
			'name'     => sanitize_file_name( $name ),
			'tmp_name' => $tmp,
		),
		$post_id,
		autojobs_title( $post_id )
	);

	if ( is_wp_error( $attachment_id ) ) {
		if ( file_exists( $tmp ) ) {
			wp_delete_file( $tmp );
		}

		return false;
	}

	set_post_thumbnail( $post_id, $attachment_id );

	return true;
}

/**
 * Wrap a string into SVG-friendly lines.
 *
 * @param string $text      Text.
 * @param int    $max_chars Characters per line.
 * @param int    $max_lines Maximum lines.
 * @return array<int,string>
 */
function autojobs_wrap_cover_text( $text, $max_chars = 30, $max_lines = 3 ) {
	$words = preg_split( '/\s+/u', trim( (string) $text ) );
	$lines = array();
	$line  = '';

	foreach ( $words as $word ) {
		$candidate = '' === $line ? $word : $line . ' ' . $word;

		if ( mb_strlen( $candidate ) > $max_chars && '' !== $line ) {
			$lines[] = $line;
			$line    = $word;
		} else {
			$line = $candidate;
		}

		if ( count( $lines ) >= $max_lines ) {
			break;
		}
	}

	if ( '' !== $line && count( $lines ) < $max_lines ) {
		$lines[] = $line;
	}

	return $lines;
}

/**
 * Generate a branded 1200x630 SVG cover for a post.
 *
 * @param int $post_id Post ID.
 * @return string Cover URL or empty string.
 */
function autojobs_generate_cover( $post_id ) {
	$post_id = (int) $post_id;

	if ( ! $post_id ) {
		return '';
	}

	$title    = autojobs_title( $post_id );
	$company  = autojobs_company( $post_id );
	$location = get_post_type( $post_id ) === 'job' ? autojobs_job_terms( 'job_location', $post_id ) : '';

	$is_ar = autojobs_is_arabic( $title . ' ' . $company . ' ' . $location );
	$site  = get_bloginfo( 'name' );
	$label = $is_ar ? 'وظائف محدَّثة تلقائيًا' : 'AUTO-UPDATED JOBS';

	$palettes = array(
		array( '#312e81', '#4f46e5', '#7c3aed' ),
		array( '#4c1d95', '#7c3aed', '#c026d3' ),
		array( '#1e3a8a', '#2563eb', '#6d28d9' ),
		array( '#7c2d12', '#ea580c', '#9333ea' ),
		array( '#0f766e', '#0e7490', '#4338ca' ),
	);

	$palette = $palettes[ $post_id % count( $palettes ) ];

	$letter = '';

	foreach ( array( $company, $title ) as $source_text ) {
		$source_text = trim( wp_strip_all_tags( (string) $source_text ) );

		if ( '' !== $source_text ) {
			$letter = mb_substr( $source_text, 0, 1, 'UTF-8' );
			break;
		}
	}

	if ( '' === $letter ) {
		$letter = 'J';
	}

	$esc = static function ( $value ) {
		return htmlspecialchars( (string) $value, ENT_QUOTES | ENT_XML1, 'UTF-8' );
	};

	$version = '4';
	$svg     = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
	$svg    .= '<svg xmlns="http://www.w3.org/2000/svg" width="1200" height="630" viewBox="0 0 1200 630" role="img" aria-label="' . $esc( $title ) . '">';
	$svg    .= '<defs>';
	$svg    .= '<linearGradient id="ajbg" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="' . $esc( $palette[0] ) . '"/><stop offset="0.58" stop-color="' . $esc( $palette[1] ) . '"/><stop offset="1" stop-color="' . $esc( $palette[2] ) . '"/></linearGradient>';
	$svg    .= '<pattern id="ajdots" width="34" height="34" patternUnits="userSpaceOnUse"><circle cx="2" cy="2" r="1.6" fill="#ffffff" opacity="0.13"/></pattern>';
	$svg    .= '</defs>';
	$svg    .= '<rect width="1200" height="630" fill="url(#ajbg)"/>';
	$svg    .= '<rect width="1200" height="630" fill="url(#ajdots)"/>';
	$svg    .= '<circle cx="1035" cy="95" r="300" fill="#ffffff" opacity="0.08"/>';
	$svg    .= '<circle cx="135" cy="600" r="330" fill="#000000" opacity="0.13"/>';
	$svg    .= '<rect x="40" y="40" width="1120" height="550" rx="28" fill="none" stroke="#ffffff" stroke-opacity="0.14" stroke-width="2"/>';
	$svg    .= '<g font-family="Cairo, Tajawal, Segoe UI, Tahoma, Arial, sans-serif">';
	$svg    .= '<text x="' . ( $is_ar ? 1120 : 80 ) . '" y="106" text-anchor="' . ( $is_ar ? 'end' : 'start' ) . '" font-size="24" font-weight="700" fill="#ffffff" opacity="0.92">' . $esc( $site ) . '</text>';
	$svg    .= '<text x="' . ( $is_ar ? 300 : 900 ) . '" y="400" text-anchor="middle" font-size="330" font-weight="800" fill="#ffffff" opacity="0.11">' . $esc( $letter ) . '</text>';
	$svg    .= '<text x="' . ( $is_ar ? 1120 : 80 ) . '" y="556" text-anchor="' . ( $is_ar ? 'end' : 'start' ) . '" font-size="19" font-weight="600" letter-spacing="3" fill="#ffffff" opacity="0.7">' . $esc( $label ) . '</text>';
	$svg    .= '</g>';
	$svg    .= '</svg>';

	$uploads = wp_upload_dir();

	if ( ! empty( $uploads['error'] ) ) {
		return '';
	}

	$dir = trailingslashit( $uploads['basedir'] ) . 'autojobs-covers';

	if ( ! wp_mkdir_p( $dir ) ) {
		return '';
	}

	$filename = 'cover-' . $post_id . '.svg';
	$file     = trailingslashit( $dir ) . $filename;

	$stored_version = (string) get_post_meta( $post_id, '_aj_cover_version', true );

	if ( ( ! file_exists( $file ) || $version !== $stored_version ) && false === file_put_contents( $file, $svg ) ) { // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
		return '';
	}

	$url = trailingslashit( $uploads['baseurl'] ) . 'autojobs-covers/' . $filename;

	update_post_meta( $post_id, '_aj_cover_image', $url );
	update_post_meta( $post_id, '_aj_cover_version', $version );

	return $url;
}

/**
 * Topic-specific article image filename.
 *
 * @param int    $post_id    Post ID (optional).
 * @param string $slug       Post slug (optional).
 * @param array  $categories Category slugs (optional).
 * @return string
 */
function autojobs_article_cover_file( $post_id = 0, $slug = '', $categories = array() ) {
	$slug_map = array(
		'salary-negotiation'     => 'salary.jpg',
		'linkedin-profile-guide' => 'linkedin.jpg',
		'cover-letter-guide'     => 'cover-letter.jpg',
		'first-job-90-days'      => 'first-job.jpg',
		'ats-cv-guide'           => 'cv-ats.jpg',
		'job-interview-questions' => 'interview.jpg',
		'skills-2026'            => 'growth.jpg',
		'remote-work-guide'      => 'remote.jpg',
	);

	if ( '' === $slug && $post_id ) {
		$slug = (string) get_post_field( 'post_name', $post_id );
	}

	if ( isset( $slug_map[ $slug ] ) ) {
		return $slug_map[ $slug ];
	}

	$category_map = array(
		'cv-writing'    => 'cv-ats.jpg',
		'interviews'    => 'interview.jpg',
		'career-growth' => 'growth.jpg',
		'remote-work'   => 'remote.jpg',
		'salary'        => 'salary.jpg',
		'job-search'    => 'first-job.jpg',
		'linkedin'      => 'linkedin.jpg',
	);

	if ( empty( $categories ) && $post_id ) {
		$terms = get_the_category( $post_id );

		foreach ( $terms as $term ) {
			$categories[] = $term->slug;
		}
	}

	foreach ( (array) $categories as $category ) {
		if ( isset( $category_map[ $category ] ) ) {
			return $category_map[ $category ];
		}
	}

	return '';
}

/**
 * Topic-specific article cover URL, if the file exists.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function autojobs_article_cover_url( $post_id ) {
	$file = autojobs_article_cover_file( (int) $post_id );

	if ( '' === $file ) {
		return '';
	}

	$path = get_template_directory() . '/assets/images/articles/' . $file;

	if ( ! file_exists( $path ) ) {
		return '';
	}

	return get_template_directory_uri() . '/assets/images/articles/' . $file;
}

/**
 * Bundled editorial cover art, chosen deterministically per post.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function autojobs_art_cover( $post_id ) {
	$post_id = (int) $post_id;

	if ( $post_id && 'post' === get_post_type( $post_id ) ) {
		$article = autojobs_article_cover_url( $post_id );

		if ( $article ) {
			return $article;
		}
	}

	$dir = get_template_directory() . '/assets/images/covers';

	if ( ! $post_id || ! is_dir( $dir ) ) {
		return '';
	}

	$files = glob( $dir . '/cover-*.{jpg,jpeg,png,webp}', GLOB_BRACE );

	if ( empty( $files ) ) {
		return '';
	}

	sort( $files );

	$file = $files[ $post_id % count( $files ) ];

	return get_template_directory_uri() . '/assets/images/covers/' . basename( $file );
}

/**
 * Cover URL for any post.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function autojobs_cover_url( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();

	$art = autojobs_art_cover( $post_id );

	if ( $art ) {
		return $art;
	}

	$url     = (string) get_post_meta( $post_id, '_aj_cover_image', true );
	$version = (string) get_post_meta( $post_id, '_aj_cover_version', true );

	if ( $url && '4' === $version && file_exists( str_replace( wp_upload_dir()['baseurl'], wp_upload_dir()['basedir'], $url ) ) ) {
		return $url;
	}

	return autojobs_generate_cover( $post_id );
}

/**
 * Image for blog cards and single posts.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function autojobs_post_image_url( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();

	if ( has_post_thumbnail( $post_id ) ) {
		return (string) get_the_post_thumbnail_url( $post_id, 'autojobs-card' );
	}

	return autojobs_cover_url( $post_id );
}

/**
 * Generate covers for newly saved posts.
 *
 * @param int     $post_id Post ID.
 * @param WP_Post $post    Post.
 * @return void
 */
function autojobs_maybe_generate_cover( $post_id, $post ) {
	if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return;
	}

	if ( ! in_array( $post->post_type, array( 'job', 'post' ), true ) || 'publish' !== $post->post_status ) {
		return;
	}

	if ( get_post_meta( $post_id, '_aj_cover_image', true ) ) {
		return;
	}

	autojobs_generate_cover( $post_id );
}
add_action( 'save_post', 'autojobs_maybe_generate_cover', 20, 2 );

/**
 * Automatic sweep: give every published job and article a fresh cover image,
 * including content created before the current cover design.
 *
 * @return void
 */
function autojobs_cover_sweep() {
	$ids = get_posts(
		array(
			'post_type'      => array( 'job', 'post' ),
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				'relation' => 'OR',
				array(
					'key'     => '_aj_cover_version',
					'compare' => 'NOT EXISTS',
				),
				array(
					'key'     => '_aj_cover_version',
					'value'   => '4',
					'compare' => '!=',
				),
			),
		)
	);

	foreach ( $ids as $id ) {
		autojobs_generate_cover( $id );
	}
}
add_action( 'autojobs_cover_sweep', 'autojobs_cover_sweep' );

/**
 * Gradually attach the source page's social image to imported jobs that have
 * no featured image yet. Runs a few jobs per hour to stay polite.
 *
 * @return void
 */
function autojobs_source_image_sweep() {
	$ids = get_posts(
		array(
			'post_type'      => 'job',
			'post_status'    => 'publish',
			'posts_per_page' => 6,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				'relation' => 'AND',
				array(
					'key'   => '_job_imported',
					'value' => '1',
				),
				array(
					'key'     => '_aj_og_tried',
					'compare' => 'NOT EXISTS',
				),
				array(
					'key'     => '_thumbnail_id',
					'compare' => 'NOT EXISTS',
				),
			),
		)
	);

	foreach ( $ids as $id ) {
		update_post_meta( $id, '_aj_og_tried', '1' );

		$source = (string) get_post_meta( $id, '_job_source_url', true );

		if ( ! $source ) {
			continue;
		}

		$image = autojobs_source_og_image( $source );

		if ( ! $image ) {
			continue;
		}

		update_post_meta( $id, '_job_source_image', $image );
		autojobs_sideload_image( $id, $image );
	}
}
add_action( 'autojobs_source_image_sweep', 'autojobs_source_image_sweep' );

/**
 * Minimal feed item adapter for JSON job APIs (Arbeitnow, Remote OK, Jobicy,
 * Himalayas) so they behave like SimplePie items inside the importer.
 */
class AutoJobs_JSON_Item {
	/** @var string */
	public $aj_company = '';

	/** @var string */
	public $aj_logo = '';

	/** @var string */
	public $aj_location = '';

	/** @var bool */
	public $aj_json = true;

	private $title;
	private $link;
	private $content;
	private $date;

	/**
	 * @param array<string,mixed> $row Normalised row.
	 */
	public function __construct( $row ) {
		$this->title       = (string) ( $row['title'] ?? '' );
		$this->link        = (string) ( $row['link'] ?? '' );
		$this->content     = (string) ( $row['content'] ?? '' );
		$this->date        = $row['date'] ?? '';
		$this->aj_company  = (string) ( $row['company'] ?? '' );
		$this->aj_logo     = (string) ( $row['logo'] ?? '' );
		$this->aj_location = (string) ( $row['location'] ?? '' );
	}

	/** @return string */
	public function get_title() {
		return $this->title;
	}

	/** @return string */
	public function get_permalink() {
		return $this->link;
	}

	/** @return string */
	public function get_link() {
		return $this->link;
	}

	/** @return string */
	public function get_description() {
		return $this->content;
	}

	/** @return string */
	public function get_content() {
		return $this->content;
	}

	/**
	 * @param string $format Date format.
	 * @return string
	 */
	public function get_date( $format = '' ) {
		$timestamp = is_numeric( $this->date ) ? (int) $this->date : strtotime( (string) $this->date );
		$timestamp = $timestamp ? $timestamp : time();

		return '' !== $format ? gmdate( $format, $timestamp ) : gmdate( 'Y-m-d H:i:s', $timestamp );
	}

	/** @return array<int,mixed> */
	public function get_item_tags() {
		return array();
	}

	/** @return array<int,mixed> */
	public function get_enclosures() {
		return array();
	}
}

/**
 * Minimal feed adapter for JSON APIs.
 */
class AutoJobs_JSON_Feed {
	private $items;

	/**
	 * @param array<int,AutoJobs_JSON_Item> $items Items.
	 */
	public function __construct( $items ) {
		$this->items = $items;
	}

	/** @return string */
	public function get_title() {
		return '';
	}

	/**
	 * @param int $number Requested quantity.
	 * @return int
	 */
	public function get_item_quantity( $number = 0 ) {
		return $number > 0 ? min( (int) $number, count( $this->items ) ) : count( $this->items );
	}

	/**
	 * @param int      $start Start offset.
	 * @param int|null $count Number of items.
	 * @return array<int,AutoJobs_JSON_Item>
	 */
	public function get_items( $start = 0, $count = null ) {
		return array_slice( $this->items, (int) $start, null === $count ? null : (int) $count );
	}
}

/**
 * Whether a feed URL points at a JSON API instead of RSS/Atom.
 *
 * @param string $url Feed URL.
 * @return bool
 */
function autojobs_is_json_feed_url( $url ) {
	$host = strtolower( (string) wp_parse_url( $url, PHP_URL_HOST ) );
	$path = (string) wp_parse_url( $url, PHP_URL_PATH );

	if ( false !== strpos( $host, 'remoteok.com' ) || false !== strpos( $host, 'jobicy.com' ) ) {
		return true;
	}

	return false !== strpos( $path, '/api' ) || '.json' === substr( $path, -5 );
}

/**
 * Normalise any supported JSON job API into feed items.
 *
 * @param mixed $data Decoded payload.
 * @return array<int,AutoJobs_JSON_Item>
 */
function autojobs_json_feed_items( $data ) {
	$rows = array();

	if ( is_array( $data ) ) {
		if ( isset( $data['data'] ) && is_array( $data['data'] ) ) {
			$rows = $data['data'];
		} elseif ( isset( $data['jobs'] ) && is_array( $data['jobs'] ) ) {
			$rows = $data['jobs'];
		} else {
			$rows = $data;
		}
	}

	$items = array();

	foreach ( $rows as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}

		// Remote OK prefixes the list with a legal notice row.
		if ( isset( $row['legal'] ) || isset( $row['last_updated'] ) ) {
			continue;
		}

		$location = $row['location'] ?? ( $row['jobGeo'] ?? ( $row['locationRestrictions'] ?? '' ) );

		if ( is_array( $location ) ) {
			$location = implode( ', ', array_map( 'strval', $location ) );
		}

		$items[] = new AutoJobs_JSON_Item(
			array(
				'title'    => $row['title'] ?? ( $row['position'] ?? ( $row['jobTitle'] ?? '' ) ),
				'link'     => $row['url'] ?? ( $row['applicationLink'] ?? ( $row['guid'] ?? '' ) ),
				'content'  => $row['description'] ?? ( $row['jobDescription'] ?? ( $row['excerpt'] ?? '' ) ),
				'date'     => $row['created_at'] ?? ( $row['date'] ?? ( $row['pubDate'] ?? '' ) ),
				'company'  => $row['company_name'] ?? ( $row['company'] ?? ( $row['companyName'] ?? '' ) ),
				'logo'     => $row['companyLogo'] ?? ( $row['logo'] ?? '' ),
				'location' => $location,
			)
		);
	}

	return $items;
}

/**
 * Fetch a JSON job API.
 *
 * @param string $url Endpoint.
 * @return AutoJobs_JSON_Feed|WP_Error
 */
function autojobs_fetch_json_feed( $url ) {
	$response = wp_remote_get(
		$url,
		array(
			'timeout'    => 25,
			'headers'    => array( 'Accept' => 'application/json' ),
			'user-agent' => 'Mozilla/5.0 (compatible; AutoJobsPro/' . AJ_VERSION . ')',
		)
	);

	if ( is_wp_error( $response ) ) {
		return $response;
	}

	if ( 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
		return new WP_Error( 'autojobs_json_feed', 'HTTP ' . (int) wp_remote_retrieve_response_code( $response ) );
	}

	$data = json_decode( (string) wp_remote_retrieve_body( $response ), true );

	if ( ! is_array( $data ) ) {
		return new WP_Error( 'autojobs_json_feed', 'Invalid JSON' );
	}

	return new AutoJobs_JSON_Feed( autojobs_json_feed_items( $data ) );
}

/**
 * Fetch either an RSS/Atom feed or a JSON job API.
 *
 * @param string $url Feed URL.
 * @return SimplePie|AutoJobs_JSON_Feed|WP_Error
 */
function autojobs_fetch_feed_source( $url ) {
	if ( autojobs_is_json_feed_url( $url ) ) {
		return autojobs_fetch_json_feed( $url );
	}

	return fetch_feed( $url );
}

/**
 * Detect the country term from free text (job title, description, location).
 *
 * @param string $text Text to scan.
 * @return int Term ID or 0.
 */
function autojobs_country_term_id( $text ) {
	$text = mb_strtolower( wp_strip_all_tags( (string) $text ), 'UTF-8' );

	if ( '' === $text ) {
		return 0;
	}

	$map = array(
		'saudi-arabia' => array( 'saudi arabia', 'saudi', 'ksa', 'riyadh', 'jeddah', 'dammam', 'khobar', 'makkah', 'medina', 'السعودية', 'الرياض', 'جدة', 'الدمام', 'الخبر', 'مكة' ),
		'uae'          => array( 'united arab emirates', 'uae', 'dubai', 'abu dhabi', 'sharjah', 'ajman', 'الإمارات', 'الامارات', 'دبي', 'أبوظبي', 'ابوظبي', 'الشارقة' ),
		'egypt'        => array( 'egypt', 'cairo', 'alexandria', 'giza', 'مصر', 'القاهرة', 'الإسكندرية', 'الاسكندرية', 'الجيزة' ),
		'qatar'        => array( 'qatar', 'doha', 'قطر', 'الدوحة' ),
		'kuwait'       => array( 'kuwait', 'kuwait city', 'الكويت' ),
		'bahrain'      => array( 'bahrain', 'manama', 'البحرين', 'المنامة' ),
		'oman'         => array( 'oman', 'muscat', 'عُمان', 'عمان', 'مسقط' ),
		'jordan'       => array( 'jordan', 'amman', 'الأردن', 'الاردن', 'عمّان' ),
		'morocco'      => array( 'morocco', 'casablanca', 'rabat', 'marrakech', 'tanger', 'المغرب', 'الدار البيضاء', 'الرباط', 'مراكش' ),
		'algeria'      => array( 'algeria', 'algiers', 'oran', 'constantine', 'الجزائر', 'وهران', 'قسنطينة' ),
		'tunisia'      => array( 'tunisia', 'tunis', 'sfax', 'sousse', 'تونس', 'صفاقس', 'سوسة' ),
	);

	foreach ( $map as $slug => $words ) {
		foreach ( $words as $word ) {
			if ( preg_match( '/[\x{0600}-\x{06FF}]/u', $word ) ) {
				$found = false !== mb_strpos( $text, $word, 0, 'UTF-8' );
			} else {
				$found = (bool) preg_match( '/\b' . preg_quote( $word, '/' ) . '\b/iu', $text );
			}

			if ( $found ) {
				$term = get_term_by( 'slug', $slug, 'job_location' );

				return $term instanceof WP_Term ? (int) $term->term_id : 0;
			}
		}
	}

	return 0;
}

/**
 * Run the importer.
 *
 * @param int $limit_per_feed Items per feed.
 * @return array<string,mixed>
 */
function autojobs_run_importer( $limit_per_feed = 20 ) {
	$feeds  = autojobs_get_feeds();
	$report = array(
		'imported' => 0,
		'skipped'  => 0,
		'errors'   => array(),
	);

	if ( ! get_theme_mod( 'autojobs_import_enabled', true ) ) {
		$report['errors'][] = autojobs_text( 'السحب التلقائي متوقف من إعدادات التخصيص.', 'Automatic import is disabled in the Customizer.' );

		return $report;
	}

	$limit_per_feed = max( 1, min( 50, (int) get_theme_mod( 'autojobs_import_limit', $limit_per_feed ) ) );
	$mode           = (string) get_theme_mod( 'autojobs_import_language', 'site' );
	$wanted         = autojobs_import_wanted_language();
	$site_ar        = 'ar' === autojobs_site_content_language();

	if ( get_transient( 'autojobs_importer_lock' ) ) {
		$report['errors'][] = autojobs_t( 'admin_locked' );

		return $report;
	}

	set_transient( 'autojobs_importer_lock', 1, 5 * MINUTE_IN_SECONDS );

	if ( ! function_exists( 'fetch_feed' ) ) {
		require_once ABSPATH . WPINC . '/feed.php';
	}

	$has_enabled = false;
	$processed   = 0;
	$max_per_run = max( 50, (int) apply_filters( 'autojobs_import_max_per_run', 120 ) );

	$enabled_feeds = array_values(
		array_filter(
			$feeds,
			function ( $item ) {
				return ! empty( $item['enabled'] );
			}
		)
	);
	$total_feeds = count( $enabled_feeds );
	$pointer     = $total_feeds ? ( (int) get_option( 'autojobs_feed_pointer', 0 ) % $total_feeds ) : 0;
	$ordered     = array_merge( array_slice( $enabled_feeds, $pointer ), array_slice( $enabled_feeds, 0, $pointer ) );
	$handled     = 0;

	foreach ( $ordered as $feed ) {
		if ( $processed >= $max_per_run ) {
			break;
		}

		$has_enabled = true;
		$handled++;

		$taxonomy_names = array(
			'job_category' => '',
			'job_location' => '',
			'job_type'     => '',
		);
		$term_map = array();

		foreach ( array( 'category' => 'job_category', 'location' => 'job_location', 'type' => 'job_type' ) as $field => $taxonomy ) {
			$term_id = isset( $feed[ $field ] ) ? (int) $feed[ $field ] : 0;
			$term    = $term_id ? get_term( $term_id, $taxonomy ) : null;

			if ( $term instanceof WP_Term ) {
				$term_map[ $taxonomy ]        = (int) $term->term_id;
				$taxonomy_names[ $taxonomy ] = autojobs_term_name( $term );
			}
		}

		$rss = autojobs_fetch_feed_source( $feed['url'] );

		if ( is_wp_error( $rss ) ) {
			$report['errors'][] = sprintf( autojobs_t( 'admin_feed_error' ), $feed['url'], $rss->get_error_message() );
			continue;
		}

		$feed_title = ! empty( $feed['name'] ) ? $feed['name'] : $rss->get_title();
		$feed_title = $feed_title ? $feed_title : get_bloginfo( 'name' );
		$items      = $rss->get_items( 0, $rss->get_item_quantity( $limit_per_feed ) );

		foreach ( $items as $item ) {
			if ( $processed >= $max_per_run ) {
				break;
			}

			$link  = esc_url_raw( $item->get_permalink() );
			$title = trim( wp_strip_all_tags( html_entity_decode( (string) $item->get_title(), ENT_QUOTES, 'UTF-8' ) ) );

			if ( '' === $title ) {
				continue;
			}

			$company_name = '';

			if ( preg_match( '/^([^:]{2,60}):\s+(.{3,})$/', $title, $title_parts ) ) {
				$company_name = trim( $title_parts[1] );
				$title        = trim( $title_parts[2] );
			}


			$title_hash = md5( mb_strtolower( $title, 'UTF-8' ) );
			$existing   = autojobs_find_existing_job( $link, $title_hash );

			if ( $existing ) {
				update_post_meta( $existing, '_job_expiry_date', gmdate( 'Y-m-d', time() + 120 * DAY_IN_SECONDS ) );
				update_post_meta( $existing, '_job_last_seen', time() );

				$existing_company = (string) get_post_meta( $existing, '_job_company_name', true );
				$existing_source  = (string) get_post_meta( $existing, '_job_source_name', true );

				if ( '' !== $existing_company && '' !== $existing_source && $existing_company === $existing_source ) {
					delete_post_meta( $existing, '_job_company_name' );
					delete_post_meta( $existing, '_job_company_name_ar' );
					delete_post_meta( $existing, '_job_company_name_en' );
				}

				$existing_title = get_the_title( $existing );
				$clean_title    = html_entity_decode( $existing_title, ENT_QUOTES, 'UTF-8' );

				if ( $clean_title !== $existing_title ) {
					wp_update_post(
						array(
							'ID'         => $existing,
							'post_title' => $clean_title,
						)
					);
				}

				$report['skipped']++;
				continue;
			}

			$published_ts = (int) $item->get_date( 'U' );

			if ( $published_ts && $published_ts < time() - 60 * DAY_IN_SECONDS ) {
				$report['skipped']++;
				continue;
			}

			$raw = method_exists( $item, 'get_content' ) ? (string) $item->get_content() : '';

			if ( '' === trim( $raw ) ) {
				$raw = (string) $item->get_description();
			}

			$media_url = ! empty( $item->aj_logo ) ? esc_url_raw( $item->aj_logo ) : autojobs_feed_media_url( $item );
			$img_url   = $media_url ? $media_url : autojobs_first_image_url( $raw );
			$text      = autojobs_clean_imported_text( $raw );
			$is_ar     = autojobs_is_arabic( $title . ' ' . $text );

			if ( ! $img_url && empty( $item->aj_json ) ) {
				$img_url = autojobs_source_og_image( $link );
			}

			if ( '' === $company_name ) {
				$company_name = ! empty( $item->aj_company ) ? trim( (string) $item->aj_company ) : autojobs_feed_company( $item, $raw );
			}

			if ( mb_strlen( $text, 'UTF-8' ) < 80 ) {
				$text .= $is_ar
					? ' وظيفة شاغرة بمسمى ' . $title . '، يُرجى مراجعة صفحة المصدر الأصلية للاطلاع على كامل التفاصيل وشروط التقديم.'
					: ' We are hiring for the role of ' . $title . '. Please review the original source page for full details and application requirements.';
			}

			$item_lang = $is_ar ? 'ar' : 'en';

			if ( 'all' !== $wanted && $item_lang !== $wanted ) {
				$report['skipped']++;
				continue;
			}

			if ( 'site' === $mode ) {
				$build_ar = $site_ar;
			} elseif ( 'ar' === $mode ) {
				$build_ar = true;
			} elseif ( 'en' === $mode ) {
				$build_ar = false;
			} else {
				$build_ar = $is_ar;
			}

			$description = autojobs_build_imported_content( $title, $text, $taxonomy_names, $build_ar );
			$excerpt     = wp_trim_words( $text, 60, '…' );

			$post_date = $item->get_date( 'Y-m-d H:i:s' );

			if ( ! $post_date || strtotime( $post_date ) > time() ) {
				$post_date = current_time( 'mysql' );
			}

			$post_id = wp_insert_post(
				array(
					'post_type'    => 'job',
					'post_status'  => 'publish',
					'post_title'   => mb_substr( $title, 0, 160, 'UTF-8' ),
					'post_content' => $description,
					'post_excerpt' => $excerpt,
					'post_date'    => $post_date,
				),
				true
			);

			if ( is_wp_error( $post_id ) || ! $post_id ) {
				$report['errors'][] = sprintf( autojobs_t( 'admin_post_error' ), $title );
				continue;
			}

			update_post_meta( $post_id, '_job_title_hash', $title_hash );
			update_post_meta( $post_id, '_job_source_url', $link );
			update_post_meta( $post_id, '_job_source_name', sanitize_text_field( (string) $feed_title ) );
			update_post_meta( $post_id, '_job_company_name', sanitize_text_field( (string) $company_name ) );
			update_post_meta( $post_id, '_job_company_name_en', sanitize_text_field( (string) $company_name ) );
			update_post_meta( $post_id, '_job_company_name_ar', sanitize_text_field( (string) $company_name ) );
			update_post_meta( $post_id, '_job_apply_url', $link );
			update_post_meta( $post_id, '_job_imported', 1 );
			update_post_meta( $post_id, '_job_last_seen', time() );
			update_post_meta( $post_id, '_job_expiry_date', gmdate( 'Y-m-d', time() + 120 * DAY_IN_SECONDS ) );
			update_post_meta( $post_id, '_job_content_lang', $item_lang );

			if ( $is_ar ) {
				update_post_meta( $post_id, '_job_title_ar', $title );
			} else {
				update_post_meta( $post_id, '_job_title_en', $title );
				update_post_meta( $post_id, '_aj_title_en', $title );
				update_post_meta( $post_id, '_job_content_en', $description );
				update_post_meta( $post_id, '_job_excerpt_en', $excerpt );
			}

			if ( $img_url ) {
				update_post_meta( $post_id, '_job_company_logo', $img_url );
				update_post_meta( $post_id, '_job_source_image', $img_url );
				autojobs_sideload_image( $post_id, $img_url );
			}

			if ( ! has_post_thumbnail( $post_id ) ) {
				autojobs_generate_cover( $post_id );
			}

			$detected_location = autojobs_country_term_id( $title . ' ' . $text . ' ' . ( $item->aj_location ?? '' ) );

			foreach ( $term_map as $taxonomy => $term_id ) {
				if ( 'job_location' === $taxonomy && $detected_location ) {
					$term_id = $detected_location;
				}

				if ( $term_id ) {
					wp_set_object_terms( $post_id, array( (int) $term_id ), $taxonomy, false );
				}
			}

			$report['imported']++;
			$processed++;
		}
	}

	if ( $total_feeds ) {
		update_option( 'autojobs_feed_pointer', ( $pointer + max( 1, $handled ) ) % $total_feeds );
	}

	if ( ! $has_enabled ) {
		$report['errors'][] = autojobs_t( 'admin_no_feeds' );
	}

	delete_transient( 'autojobs_importer_lock' );

	$report['time'] = time();

	update_option( 'autojobs_importer_last_run', $report );

	return $report;
}
