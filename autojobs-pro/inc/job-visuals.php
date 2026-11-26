<?php
/**
 * Symbolic job visuals: a category-aware icon set (briefcase by default) used
 * for every job avatar and for generated cover art on cards and single jobs.
 *
 * @package AutoJobs_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Icon keys, stroke paths and gradient palettes.
 *
 * @return array<string,array{path:string,colors:array<int,string>}>
 */
function autojobs_job_icon_library() {
	return array(
		'briefcase'  => array(
			'path'   => '<rect x="2.6" y="7" width="18.8" height="13" rx="2.6"/><path d="M8.6 7V5.6A2.6 2.6 0 0 1 11.2 3h1.6a2.6 2.6 0 0 1 2.6 2.6V7"/><path d="M2.6 12.6h18.8"/><path d="M10.2 12.6v2.2h3.6v-2.2"/>',
			'colors' => array( '#312e81', '#4f46e5', '#7c3aed' ),
		),
		'code'       => array(
			'path'   => '<path d="m8.4 8-4.2 4 4.2 4"/><path d="m15.6 8 4.2 4-4.2 4"/><path d="M13.6 5.4 10.4 18.6"/>',
			'colors' => array( '#0f172a', '#4338ca', '#7c3aed' ),
		),
		'gear'       => array(
			'path'   => '<circle cx="12" cy="12" r="3.3"/><path d="M12 2.6v2.4M12 19v2.4M4.6 4.6l1.7 1.7M17.7 17.7l1.7 1.7M2.6 12h2.4M19 12h2.4M4.6 19.4l1.7-1.7M17.7 6.3l1.7-1.7"/>',
			'colors' => array( '#0f766e', '#0891b2', '#1d4ed8' ),
		),
		'calculator' => array(
			'path'   => '<rect x="4.6" y="2.8" width="14.8" height="18.4" rx="2.4"/><path d="M8.2 7.2h7.6"/><path d="M8.8 11.6h.01M12 11.6h.01M15.2 11.6h.01M8.8 15.4h.01M12 15.4h.01M15.2 15.4h.01M8.8 19.2h.01M12 19.2h.01M15.2 19.2h.01"/>',
			'colors' => array( '#14532d', '#15803d', '#0d9488' ),
		),
		'megaphone'  => array(
			'path'   => '<path d="M3.6 10.4v3.2A1.6 1.6 0 0 0 5.2 15.2h1.9l6.9 4.2V5.1L7.1 9.3H5.2a1.6 1.6 0 0 0-1.6 1.1Z"/><path d="M17.6 8.9a4.2 4.2 0 0 1 0 6.2"/><path d="M20.2 6.6a7.6 7.6 0 0 1 0 10.8"/>',
			'colors' => array( '#7c2d12', '#ea580c', '#db2777' ),
		),
		'palette'    => array(
			'path'   => '<path d="M12 3.2a8.8 8.8 0 0 0 0 17.6c1.3 0 2-.9 2-1.9 0-.5-.2-.9-.5-1.3-.3-.3-.5-.7-.5-1.2 0-1 .9-1.8 1.9-1.8h1.4a4.3 4.3 0 0 0 4.3-4.3c0-3.9-3.9-7.1-8.6-7.1Z"/><circle cx="7.8" cy="10.2" r="1.1"/><circle cx="12" cy="7.4" r="1.1"/><circle cx="16.2" cy="10.2" r="1.1"/>',
			'colors' => array( '#4c1d95', '#9333ea', '#db2777' ),
		),
		'graduation' => array(
			'path'   => '<path d="M2.6 8.6 12 4l9.4 4.6L12 13.2Z"/><path d="M6.6 10.9v4.7c0 1.4 2.4 2.6 5.4 2.6s5.4-1.2 5.4-2.6v-4.7"/><path d="M21.4 8.6v6.2"/>',
			'colors' => array( '#1e3a8a', '#2563eb', '#0891b2' ),
		),
		'health'     => array(
			'path'   => '<path d="M12 20.4S4.4 15.8 4.4 11.1A4.4 4.4 0 0 1 12 8a4.4 4.4 0 0 1 7.6 3.1c0 4.7-7.6 9.3-7.6 9.3Z"/><path d="M12 10.6v4M10 12.6h4"/>',
			'colors' => array( '#831843', '#be123c', '#f43f5e' ),
		),
		'globe'      => array(
			'path'   => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18"/><path d="M12 3a14.5 14.5 0 0 1 0 18 14.5 14.5 0 0 1 0-18Z"/>',
			'colors' => array( '#0c4a6e', '#0284c7', '#6366f1' ),
		),
		'clipboard'  => array(
			'path'   => '<rect x="5" y="4.4" width="14" height="16.8" rx="2.3"/><path d="M9 4.4V3.2h6v1.2"/><path d="M9 10h6M9 13.6h6M9 17.2h3.4"/>',
			'colors' => array( '#374151', '#4f46e5', '#7c3aed' ),
		),
		'landmark'   => array(
			'path'   => '<path d="M12 3 3 8.2v1.4h18V8.2Z"/><path d="M5.2 9.6v9.2M9.7 9.6v9.2M14.3 9.6v9.2M18.8 9.6v9.2"/><path d="M3 20.6h18"/>',
			'colors' => array( '#422006', '#b45309', '#a16207' ),
		),
	);
}

/**
 * Icon key for a job, derived from its category then its title keywords.
 *
 * @param int $post_id Job ID.
 * @return string
 */
function autojobs_job_icon_key( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();

	if ( ! $post_id ) {
		return 'briefcase';
	}

	$category_map = array(
		'it-software'        => 'code',
		'engineering'        => 'gear',
		'accounting-finance' => 'calculator',
		'sales-marketing'    => 'megaphone',
		'design-creative'    => 'palette',
		'education-training' => 'graduation',
		'healthcare'         => 'health',
		'remote-work'        => 'globe',
		'admin-secretarial'  => 'clipboard',
		'government-jobs'    => 'landmark',
	);

	$category_key = '';
	$terms        = get_the_terms( $post_id, 'job_category' );

	if ( is_array( $terms ) ) {
		foreach ( $terms as $term ) {
			if ( isset( $category_map[ $term->slug ] ) ) {
				$category_key = $category_map[ $term->slug ];
				break;
			}
		}
	}

	// "Remote work" describes where the job is, not what it is, so a specific
	// title keyword (developer, nurse, accountant…) wins over the globe icon.
	if ( '' !== $category_key && 'globe' !== $category_key ) {
		return $category_key;
	}

	$haystack = autojobs_title( $post_id ) . ' ' . autojobs_company( $post_id );

	$rules = array(
		'code'       => '/\b(developer|programmer|software|engineer(ing)? (backend|frontend|web)|php|laravel|symfony|react|vue|angular|node|python|java|\.net|devops|sre|qa|tester|data (analyst|scientist|engineer)|machine learning|wordpress|full.?stack|frontend|backend)\b|مبرمج|مطور|ديفوبس|مهندس برمجيات|محلل بيانات|عالم بيانات|قواعد بيانات|واجهات|تطبيقات/iu',
		'gear'       => '/\b(civil|mechanical|electrical|industrial|site engineer|maintenance|technician|hse|safety)\b|مهندس مدني|مهندس ميكانيكا|مهندس كهرباء|مهندس صناعي|فني صيانة|سلامة/iu',
		'calculator' => '/\b(accountant|accounting|finance|financial|auditor|audit|bookkeep|tax|payroll|treasury)\b|محاسب|محاسبة|مالية|محلل مالي|مراجع|تدقيق|ضرائب|رواتب/iu',
		'megaphone'  => '/\b(sales|marketing|business development|account manager|seo|social media|brand|growth|content|copywriter|ecommerce)\b|مبيعات|تسويق|مندوب|تطوير أعمال|سوشيال|محتوى|كتابة إعلانية|علامة تجارية/iu',
		'palette'    => '/\b(designer|design|ux|ui|graphic|motion|illustrator|art director|video editor|photographer)\b|مصمم|تصميم|جرافيك|واجهة المستخدم|مونتاج|فيديو|رسام/iu',
		'graduation' => '/\b(teacher|tutor|instructor|lecturer|trainer|education|academic|professor)\b|مدرس|معلم|مدرب|أستاذ|تعليم|محاضر/iu',
		'health'     => '/\b(nurse|doctor|physician|pharmacist|dentist|therapist|medical|clinical|radiolog)\b|ممرض|ممرضة|طبيب|صيدلي|أسنان|علاج|طبي|مستشفى/iu',
		'globe'      => '/\b(remote|work from home|anywhere|worldwide)\b|عن بعد|عن بُعد|عمل حر|عن بعد/iu',
		'clipboard'  => '/\b(admin|secretary|receptionist|hr|human resources|recruiter|project manager|coordinator|office manager|operations|customer support|call center)\b|سكرتير|إداري|موارد بشرية|توظيف|مدير مشروع|منسق|خدمة عملاء|دعم فني|دعم عملاء|استقبال/iu',
		'landmark'   => '/\b(government|ministry|municipality|public sector|civil service)\b|حكومي|وزارة|بلدية|قطاع عام/iu',
	);

	foreach ( $rules as $key => $pattern ) {
		if ( 'globe' === $key ) {
			continue;
		}

		if ( preg_match( $pattern, $haystack ) ) {
			return $key;
		}
	}

	return '' !== $category_key ? $category_key : 'briefcase';
}

/**
 * Gradient colours for an icon key.
 *
 * @param string $key Icon key.
 * @return array<int,string>
 */
function autojobs_job_icon_colors( $key ) {
	$library = autojobs_job_icon_library();

	return isset( $library[ $key ] ) ? $library[ $key ]['colors'] : $library['briefcase']['colors'];
}

/**
 * Inline icon markup (stroke style) for a job.
 *
 * @param int    $post_id Job ID.
 * @param int    $size    Pixel size.
 * @param string $class   Extra class.
 * @return string
 */
function autojobs_job_icon_svg( $post_id = 0, $size = 24, $class = '' ) {
	$key     = autojobs_job_icon_key( $post_id );
	$library = autojobs_job_icon_library();
	$paths   = isset( $library[ $key ] ) ? $library[ $key ]['path'] : $library['briefcase']['path'];
	$class   = 'autojobs-job-icon' . ( $class ? ' ' . $class : '' );

	return '<svg class="' . esc_attr( $class ) . '" width="' . absint( $size ) . '" height="' . absint( $size ) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths . '</svg>';
}

/**
 * Symbolic avatar tile for a job (briefcase by default, category icon when
 * known). Replaces the initials avatar everywhere.
 *
 * @param int    $post_id Job ID.
 * @param int    $size    Pixel size.
 * @param string $class   Extra class.
 * @return string
 */
function autojobs_job_avatar( $post_id = 0, $size = 52, $class = '' ) {
	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();
	$key     = autojobs_job_icon_key( $post_id );
	$colors  = autojobs_job_icon_colors( $key );
	$library = autojobs_job_icon_library();
	$paths   = isset( $library[ $key ] ) ? $library[ $key ]['path'] : $library['briefcase']['path'];
	$size    = max( 24, (int) $size );
	$style   = sprintf(
		'width:%1$dpx;height:%1$dpx;background:linear-gradient(135deg,%2$s 0%%,%3$s 55%%,%4$s 100%%)',
		$size,
		$colors[0],
		$colors[1],
		$colors[2]
	);

	return '<span class="autojobs-job-avatar ' . esc_attr( $class ) . '" style="' . esc_attr( $style ) . '">'
		. '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths . '</svg>'
		. '</span>';
}

/**
 * Split a string into centred SVG lines.
 *
 * @param string $text      Text.
 * @param int    $max_chars Characters per line.
 * @param int    $max_lines Maximum lines.
 * @return array<int,string>
 */
function autojobs_visual_wrap( $text, $max_chars = 32, $max_lines = 2 ) {
	$words = preg_split( '/\s+/u', trim( wp_strip_all_tags( (string) $text ) ) );
	$lines = array();
	$line  = '';

	foreach ( (array) $words as $word ) {
		$candidate = '' === $line ? $word : $line . ' ' . $word;

		if ( mb_strlen( $candidate, 'UTF-8' ) > $max_chars && '' !== $line ) {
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
 * Symbolic 1200x630 cover art for a job: gradient, category icon, category
 * name, employer and an auto-updated label. Returned as inline SVG so the
 * image is always available without extra files or HTTP requests.
 *
 * @param int  $post_id Job ID.
 * @param bool $compact Smaller text for card thumbnails.
 * @return string
 */
function autojobs_job_visual( $post_id = 0, $compact = false ) {
	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();

	if ( ! $post_id ) {
		return '';
	}

	$key     = autojobs_job_icon_key( $post_id );
	$colors  = autojobs_job_icon_colors( $key );
	$library = autojobs_job_icon_library();
	$paths   = isset( $library[ $key ] ) ? $library[ $key ]['path'] : $library['briefcase']['path'];
	$label   = autojobs_job_terms( 'job_category', $post_id );
	$label   = $label ? $label : autojobs_t( 'nav_jobs' );
	$company = autojobs_company( $post_id );
	$company = $company ? $company : autojobs_t( 'company_unknown' );

	// The same job can be rendered more than once on a page (featured + latest),
	// so gradient ids need a per-render suffix to stay unique and valid HTML.
	static $visual_index = 0;
	++$visual_index;
	$uid = 'ajv' . $post_id . '-' . $visual_index;

	$lines = autojobs_visual_wrap( $label, 34, 1 );
	$label = isset( $lines[0] ) ? $lines[0] : $label;
	$comp  = autojobs_visual_wrap( $company, 40, 1 );
	$comp  = isset( $comp[0] ) ? $comp[0] : $company;

	$foot = 'ar' === autojobs_lang()
		? 'وظائف محدَّثة تلقائيًا — ' . get_bloginfo( 'name' )
		: 'AUTO-UPDATED JOBS — ' . get_bloginfo( 'name' );

	$esc = static function ( $value ) {
		return htmlspecialchars( (string) $value, ENT_QUOTES | ENT_XML1, 'UTF-8' );
	};

	$svg  = '<svg class="autojobs-job-visual' . ( $compact ? ' autojobs-job-visual--compact' : '' ) . '" viewBox="0 0 1200 630" role="img" aria-label="' . esc_attr( $label . ' — ' . $comp ) . '" preserveAspectRatio="xMidYMid slice">';
	$svg .= '<defs>';
	$svg .= '<linearGradient id="' . $uid . 'bg" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="' . $esc( $colors[0] ) . '"/><stop offset="0.55" stop-color="' . $esc( $colors[1] ) . '"/><stop offset="1" stop-color="' . $esc( $colors[2] ) . '"/></linearGradient>';
	$svg .= '<pattern id="' . $uid . 'dots" width="36" height="36" patternUnits="userSpaceOnUse"><circle cx="2.4" cy="2.4" r="1.7" fill="#ffffff" opacity="0.14"/></pattern>';
	$svg .= '</defs>';
	$svg .= '<rect width="1200" height="630" fill="url(#' . $uid . 'bg)"/>';
	$svg .= '<rect width="1200" height="630" fill="url(#' . $uid . 'dots)"/>';
	$svg .= '<circle cx="1070" cy="80" r="300" fill="#ffffff" opacity="0.09"/>';
	$svg .= '<circle cx="120" cy="620" r="280" fill="#000000" opacity="0.12"/>';
	$svg .= '<rect x="42" y="42" width="1116" height="546" rx="30" fill="none" stroke="#ffffff" stroke-opacity="0.16" stroke-width="2"/>';
	$svg .= '<rect x="468" y="104" width="264" height="264" rx="70" fill="#ffffff" fill-opacity="0.16" stroke="#ffffff" stroke-opacity="0.3" stroke-width="2"/>';
	$svg .= '<g transform="translate(535 171) scale(5.45)" fill="none" stroke="#ffffff" stroke-width="1.55" stroke-linecap="round" stroke-linejoin="round" opacity="0.98">' . $paths . '</g>';
	$svg .= '<g font-family="Cairo, Tajawal, Segoe UI, Tahoma, Arial, sans-serif" text-anchor="middle">';
	$svg .= '<text x="600" y="452" font-size="42" font-weight="800" fill="#ffffff">' . $esc( $label ) . '</text>';
	$svg .= '<text x="600" y="500" font-size="23" font-weight="600" fill="#ffffff" opacity="0.82">' . $esc( $comp ) . '</text>';
	$svg .= '<text x="600" y="574" font-size="17" font-weight="600" letter-spacing="2.4" fill="#ffffff" opacity="0.62">' . $esc( $foot ) . '</text>';
	$svg .= '</g>';
	$svg .= '</svg>';

	return $svg;
}
