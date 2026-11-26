<?php
/**
 * Job post type, bilingual taxonomies and meta boxes.
 *
 * @package AutoJobs_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the `job` post type.
 *
 * @return void
 */
function autojobs_register_job_cpt() {
	register_post_type(
		'job',
		array(
			'labels'             => array(
				'name'               => autojobs_text( 'الوظائف', 'Jobs' ),
				'singular_name'      => autojobs_text( 'وظيفة', 'Job' ),
				'menu_name'          => autojobs_text( 'الوظائف', 'Jobs' ),
				'add_new'            => autojobs_text( 'إضافة وظيفة', 'Add job' ),
				'add_new_item'       => autojobs_text( 'إضافة وظيفة جديدة', 'Add new job' ),
				'edit_item'          => autojobs_text( 'تعديل الوظيفة', 'Edit job' ),
				'new_item'           => autojobs_text( 'وظيفة جديدة', 'New job' ),
				'view_item'          => autojobs_text( 'عرض الوظيفة', 'View job' ),
				'search_items'       => autojobs_text( 'بحث في الوظائف', 'Search jobs' ),
				'not_found'          => autojobs_text( 'لا توجد وظائف', 'No jobs found' ),
				'not_found_in_trash' => autojobs_text( 'لا توجد وظائف في المهملات', 'No jobs in trash' ),
				'all_items'          => autojobs_text( 'كل الوظائف', 'All jobs' ),
			),
			'public'             => true,
			'has_archive'        => 'jobs',
			'rewrite'            => array(
				'slug'       => 'jobs',
				'with_front' => false,
			),
			'menu_icon'          => 'dashicons-businessman',
			'menu_position'      => 25,
			'supports'           => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
			'show_in_rest'       => true,
			'publicly_queryable' => true,
			'capability_type'    => 'post',
			'map_meta_cap'       => true,
		)
	);
}
add_action( 'init', 'autojobs_register_job_cpt' );

/**
 * Register job taxonomies.
 *
 * @return void
 */
function autojobs_register_job_taxonomies() {
	register_taxonomy(
		'job_category',
		array( 'job' ),
		array(
			'labels'            => array(
				'name'          => autojobs_text( 'تصنيفات الوظائف', 'Job Categories' ),
				'singular_name' => autojobs_text( 'تصنيف الوظيفة', 'Job Category' ),
				'search_items'  => autojobs_text( 'بحث في التصنيفات', 'Search categories' ),
				'all_items'     => autojobs_text( 'كل التصنيفات', 'All categories' ),
				'edit_item'     => autojobs_text( 'تعديل التصنيف', 'Edit category' ),
				'add_new_item'  => autojobs_text( 'إضافة تصنيف', 'Add category' ),
				'menu_name'     => autojobs_text( 'التصنيفات', 'Categories' ),
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'       => 'job-category',
				'with_front' => false,
			),
		)
	);

	register_taxonomy(
		'job_location',
		array( 'job' ),
		array(
			'labels'            => array(
				'name'          => autojobs_text( 'الدول والمدن', 'Countries & Cities' ),
				'singular_name' => autojobs_text( 'الموقع', 'Location' ),
				'all_items'     => autojobs_text( 'كل المواقع', 'All locations' ),
				'edit_item'     => autojobs_text( 'تعديل الموقع', 'Edit location' ),
				'add_new_item'  => autojobs_text( 'إضافة موقع', 'Add location' ),
				'menu_name'     => autojobs_text( 'المواقع', 'Locations' ),
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'       => 'job-location',
				'with_front' => false,
			),
		)
	);

	register_taxonomy(
		'job_type',
		array( 'job' ),
		array(
			'labels'            => array(
				'name'          => autojobs_text( 'أنواع الدوام', 'Employment Types' ),
				'singular_name' => autojobs_text( 'نوع الدوام', 'Employment Type' ),
				'all_items'     => autojobs_text( 'كل الأنواع', 'All types' ),
				'edit_item'     => autojobs_text( 'تعديل النوع', 'Edit type' ),
				'add_new_item'  => autojobs_text( 'إضافة نوع دوام', 'Add employment type' ),
				'menu_name'     => autojobs_text( 'أنواع الدوام', 'Employment Types' ),
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'       => 'job-type',
				'with_front' => false,
			),
		)
	);
}
add_action( 'init', 'autojobs_register_job_taxonomies' );

/**
 * Default bilingual terms.
 *
 * @return array<string,array<int,array<string,string>>>
 */
function autojobs_default_terms() {
	return array(
		'job_category' => array(
			array( 'slug' => 'government-jobs', 'ar' => 'وظائف حكومية', 'en' => 'Government Jobs' ),
			array( 'slug' => 'it-software', 'ar' => 'برمجة وتقنية', 'en' => 'IT & Software' ),
			array( 'slug' => 'engineering', 'ar' => 'هندسة', 'en' => 'Engineering' ),
			array( 'slug' => 'accounting-finance', 'ar' => 'محاسبة ومالية', 'en' => 'Accounting & Finance' ),
			array( 'slug' => 'sales-marketing', 'ar' => 'مبيعات وتسويق', 'en' => 'Sales & Marketing' ),
			array( 'slug' => 'design-creative', 'ar' => 'تصميم وإبداع', 'en' => 'Design & Creative' ),
			array( 'slug' => 'education-training', 'ar' => 'تعليم وتدريب', 'en' => 'Education & Training' ),
			array( 'slug' => 'healthcare', 'ar' => 'صحة وطب', 'en' => 'Healthcare' ),
			array( 'slug' => 'remote-work', 'ar' => 'عمل عن بعد', 'en' => 'Remote Work' ),
			array( 'slug' => 'admin-secretarial', 'ar' => 'إدارة وسكرتارية', 'en' => 'Admin & Secretarial' ),
			array( 'slug' => 'hospitality-tourism', 'ar' => 'الضيافة والسياحة', 'en' => 'Hospitality & Tourism' ),
			array( 'slug' => 'transport-logistics', 'ar' => 'النقل واللوجستيات', 'en' => 'Transport & Logistics' ),
		),
		'job_location' => array(
			array( 'slug' => 'egypt', 'ar' => 'مصر', 'en' => 'Egypt' ),
			array( 'slug' => 'saudi-arabia', 'ar' => 'السعودية', 'en' => 'Saudi Arabia' ),
			array( 'slug' => 'uae', 'ar' => 'الإمارات', 'en' => 'UAE' ),
			array( 'slug' => 'kuwait', 'ar' => 'الكويت', 'en' => 'Kuwait' ),
			array( 'slug' => 'qatar', 'ar' => 'قطر', 'en' => 'Qatar' ),
			array( 'slug' => 'bahrain', 'ar' => 'البحرين', 'en' => 'Bahrain' ),
			array( 'slug' => 'oman', 'ar' => 'عمان', 'en' => 'Oman' ),
			array( 'slug' => 'jordan', 'ar' => 'الأردن', 'en' => 'Jordan' ),
			array( 'slug' => 'morocco', 'ar' => 'المغرب', 'en' => 'Morocco' ),
			array( 'slug' => 'tunisia', 'ar' => 'تونس', 'en' => 'Tunisia' ),
			array( 'slug' => 'algeria', 'ar' => 'الجزائر', 'en' => 'Algeria' ),
			array( 'slug' => 'remote', 'ar' => 'العمل عن بعد', 'en' => 'Remote' ),
		),
		'job_type' => array(
			array( 'slug' => 'full-time', 'ar' => 'دوام كامل', 'en' => 'Full-time' ),
			array( 'slug' => 'part-time', 'ar' => 'دوام جزئي', 'en' => 'Part-time' ),
			array( 'slug' => 'freelance', 'ar' => 'عمل حر', 'en' => 'Freelance' ),
			array( 'slug' => 'internship', 'ar' => 'تدريب', 'en' => 'Internship' ),
		),
	);
}

/**
 * Create default terms and bilingual names.
 *
 * @return void
 */
function autojobs_seed_terms() {
	$preferred = 'ar' === autojobs_lang() ? 'ar' : 'en';

	foreach ( autojobs_default_terms() as $taxonomy => $terms ) {
		if ( ! taxonomy_exists( $taxonomy ) ) {
			continue;
		}

		foreach ( $terms as $term ) {
			$existing = get_term_by( 'slug', $term['slug'], $taxonomy );

			if ( $existing instanceof WP_Term ) {
				$term_id = (int) $existing->term_id;
			} else {
				$inserted = wp_insert_term(
					$term[ $preferred ],
					$taxonomy,
					array( 'slug' => $term['slug'] )
				);

				if ( is_wp_error( $inserted ) ) {
					$found = get_term_by( 'name', $term[ $preferred ], $taxonomy );

					if ( ! $found instanceof WP_Term ) {
						continue;
					}

					$term_id = (int) $found->term_id;
				} else {
					$term_id = (int) $inserted['term_id'];
				}
			}

			update_term_meta( $term_id, '_aj_name_ar', $term['ar'] );
			update_term_meta( $term_id, '_aj_name_en', $term['en'] );
		}
	}
}

/**
 * Bilingual name fields: add term screen.
 *
 * @return void
 */
function autojobs_term_add_fields() {
	?>
	<div class="form-field">
		<label for="aj-name-ar"><?php esc_html_e( 'Arabic name', 'autojobs-pro' ); ?></label>
		<input type="text" name="aj_name_ar" id="aj-name-ar" value="">
		<p><?php esc_html_e( 'Shown when the site interface is Arabic.', 'autojobs-pro' ); ?></p>
	</div>
	<div class="form-field">
		<label for="aj-name-en"><?php esc_html_e( 'English name', 'autojobs-pro' ); ?></label>
		<input type="text" name="aj_name_en" id="aj-name-en" value="">
		<p><?php esc_html_e( 'Shown when the site interface is English.', 'autojobs-pro' ); ?></p>
	</div>
	<?php
}
add_action( 'job_category_add_form_fields', 'autojobs_term_add_fields' );
add_action( 'job_location_add_form_fields', 'autojobs_term_add_fields' );
add_action( 'job_type_add_form_fields', 'autojobs_term_add_fields' );

/**
 * Bilingual name fields: edit term screen.
 *
 * @param WP_Term $term Term.
 * @return void
 */
function autojobs_term_edit_fields( $term ) {
	$ar = (string) get_term_meta( $term->term_id, '_aj_name_ar', true );
	$en = (string) get_term_meta( $term->term_id, '_aj_name_en', true );
	?>
	<tr class="form-field">
		<th scope="row"><label for="aj-name-ar"><?php esc_html_e( 'Arabic name', 'autojobs-pro' ); ?></label></th>
		<td><input type="text" name="aj_name_ar" id="aj-name-ar" value="<?php echo esc_attr( $ar ); ?>"></td>
	</tr>
	<tr class="form-field">
		<th scope="row"><label for="aj-name-en"><?php esc_html_e( 'English name', 'autojobs-pro' ); ?></label></th>
		<td><input type="text" name="aj_name_en" id="aj-name-en" value="<?php echo esc_attr( $en ); ?>"></td>
	</tr>
	<?php
}
add_action( 'job_category_edit_form_fields', 'autojobs_term_edit_fields' );
add_action( 'job_location_edit_form_fields', 'autojobs_term_edit_fields' );
add_action( 'job_type_edit_form_fields', 'autojobs_term_edit_fields' );

/**
 * Save bilingual term names.
 *
 * @param int $term_id Term ID.
 * @return void
 */
function autojobs_save_term_names( $term_id ) {
	foreach ( array( '_aj_name_ar' => 'aj_name_ar', '_aj_name_en' => 'aj_name_en' ) as $meta_key => $field ) {
		if ( isset( $_POST[ $field ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			update_term_meta( $term_id, $meta_key, sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
		}
	}
}
add_action( 'created_term', 'autojobs_save_term_names' );
add_action( 'edited_term', 'autojobs_save_term_names' );

/**
 * Job meta box.
 *
 * @return void
 */
function autojobs_add_meta_boxes() {
	add_meta_box(
		'autojobs_job_details',
		autojobs_text( 'بيانات الوظيفة', 'Job details' ),
		'autojobs_render_job_meta_box',
		'job',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'autojobs_add_meta_boxes' );

/**
 * Job meta fields.
 *
 * @return array<string,array<string,string>>
 */
function autojobs_job_meta_fields() {
	return array(
		'_job_company_name' => array(
			'label'       => autojobs_text( 'اسم الشركة', 'Company name' ),
			'type'        => 'text',
			'placeholder' => autojobs_text( 'مثال: شركة النيل للتقنية', 'e.g. Nile Technology' ),
		),
		'_job_company_logo' => array(
			'label'       => autojobs_text( 'رابط شعار الشركة', 'Company logo URL' ),
			'type'        => 'url',
			'placeholder' => 'https://example.com/logo.png',
			'description' => autojobs_text( 'اختياري. إذا تُرك فارغًا تُستخدم صورة الوظيفة البارزة ثم صورة الغلاف المولّدة.', 'Optional. Falls back to the featured image, then the generated cover.' ),
		),
		'_job_salary'       => array(
			'label'       => autojobs_text( 'الراتب', 'Salary' ),
			'type'        => 'text',
			'placeholder' => autojobs_text( 'مثال: 12,000 - 15,000 جنيه، أو: يُحدد في المقابلة', 'e.g. $2,000 – $3,500 / month' ),
		),
		'_job_apply_url'    => array(
			'label'       => autojobs_text( 'رابط التقديم أو البريد الإلكتروني', 'Application URL or email' ),
			'type'        => 'text',
			'placeholder' => 'https://example.com/apply',
			'description' => autojobs_text( 'يمكن وضع رابط صفحة التقديم أو بريد إلكتروني.', 'Accepts an application URL or an email address.' ),
		),
		'_job_expiry_date'  => array(
			'label'       => autojobs_text( 'تاريخ انتهاء الوظيفة', 'Job expiry date' ),
			'type'        => 'date',
			'description' => autojobs_text( 'بعد هذا التاريخ تظهر الوظيفة كمنتهية ويُخفى زر التقديم.', 'After this date the job is marked expired and the apply button is hidden.' ),
		),
		'_job_source_url'   => array(
			'label'       => autojobs_text( 'رابط المصدر الأصلي', 'Original source URL' ),
			'type'        => 'url',
			'placeholder' => 'https://example.com/original-job',
			'description' => autojobs_text( 'يُستخدم لمنع تكرار الوظائف المستوردة ولإظهار المصدر.', 'Used for deduplication and source attribution.' ),
		),
	);
}

/**
 * Render job meta box.
 *
 * @param WP_Post $post Post.
 * @return void
 */
function autojobs_render_job_meta_box( $post ) {
	wp_nonce_field( 'autojobs_job_meta', 'autojobs_job_meta_nonce' );

	echo '<div class="autojobs-admin-grid">';

	foreach ( autojobs_job_meta_fields() as $key => $field ) {
		$value = get_post_meta( $post->ID, $key, true );
		echo '<p class="autojobs-admin-field">';
		echo '<label for="' . esc_attr( $key ) . '"><strong>' . esc_html( $field['label'] ) . '</strong></label>';
		printf(
			'<input type="%1$s" id="%2$s" name="%2$s" value="%3$s" placeholder="%4$s" class="widefat">',
			esc_attr( $field['type'] ),
			esc_attr( $key ),
			esc_attr( (string) $value ),
			esc_attr( isset( $field['placeholder'] ) ? $field['placeholder'] : '' )
		);
		if ( ! empty( $field['description'] ) ) {
			echo '<span class="description">' . esc_html( $field['description'] ) . '</span>';
		}
		echo '</p>';
	}

	echo '</div>';
}

/**
 * Save job meta.
 *
 * @param int $post_id Post ID.
 * @return void
 */
function autojobs_save_job_meta( $post_id ) {
	if ( ! isset( $_POST['autojobs_job_meta_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['autojobs_job_meta_nonce'] ) );

	if ( ! wp_verify_nonce( $nonce, 'autojobs_job_meta' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	foreach ( autojobs_job_meta_fields() as $key => $field ) {
		if ( ! isset( $_POST[ $key ] ) ) {
			continue;
		}

		$raw = wp_unslash( $_POST[ $key ] );

		switch ( $field['type'] ) {
			case 'url':
				$value = esc_url_raw( trim( (string) $raw ) );
				break;
			case 'date':
				$value = sanitize_text_field( (string) $raw );
				$value = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $value ) ? $value : '';
				break;
			default:
				$value = sanitize_text_field( (string) $raw );
				break;
		}

		if ( '' === $value ) {
			delete_post_meta( $post_id, $key );
		} else {
			update_post_meta( $post_id, $key, $value );
		}
	}
}
add_action( 'save_post_job', 'autojobs_save_job_meta' );

/**
 * Admin columns for jobs.
 *
 * @param array $columns Columns.
 * @return array
 */
function autojobs_job_columns( $columns ) {
	$new = array();

	foreach ( $columns as $key => $label ) {
		$new[ $key ] = $label;

		if ( 'title' === $key ) {
			$new['autojobs_company'] = autojobs_text( 'الشركة', 'Company' );
			$new['autojobs_expiry']  = autojobs_text( 'انتهاء الوظيفة', 'Expires' );
			$new['autojobs_source']  = autojobs_text( 'المصدر', 'Source' );
		}
	}

	return $new;
}
add_filter( 'manage_job_posts_columns', 'autojobs_job_columns' );

/**
 * Render job admin columns.
 *
 * @param string $column  Column.
 * @param int    $post_id Post ID.
 * @return void
 */
function autojobs_job_column_content( $column, $post_id ) {
	switch ( $column ) {
		case 'autojobs_company':
			$company = get_post_meta( $post_id, '_job_company_name', true );
			echo $company ? esc_html( $company ) : '—';
			break;
		case 'autojobs_expiry':
			$expiry = get_post_meta( $post_id, '_job_expiry_date', true );

			if ( ! $expiry ) {
				echo '—';
				break;
			}

			echo autojobs_job_is_expired( $post_id )
				? '<span style="color:#b91c1c;font-weight:600;">' . esc_html( $expiry ) . '</span>'
				: esc_html( $expiry );
			break;
		case 'autojobs_source':
			$source = get_post_meta( $post_id, '_job_source_url', true );

			if ( $source ) {
				echo '<a href="' . esc_url( $source ) . '" target="_blank" rel="noopener">' . esc_html( autojobs_text( 'رابط خارجي', 'External' ) ) . '</a>';
			} else {
				echo esc_html( autojobs_text( 'يدوي', 'Manual' ) );
			}
			break;
	}
}
add_action( 'manage_job_posts_custom_column', 'autojobs_job_column_content', 10, 2 );

/**
 * Hide expired jobs from archives.
 *
 * @param WP_Query $query Query.
 * @return void
 */
function autojobs_exclude_expired_jobs( $query ) {
	if ( is_admin() || ! $query->is_main_query() || $query->is_singular() ) {
		return;
	}

	if ( 'job' !== $query->get( 'post_type' ) && ! $query->is_post_type_archive( 'job' ) && ! $query->is_tax( array( 'job_category', 'job_location', 'job_type' ) ) ) {
		return;
	}

	$meta_query   = (array) $query->get( 'meta_query' );
	$meta_query[] = array(
		'relation' => 'OR',
		array(
			'key'     => '_job_expiry_date',
			'compare' => 'NOT EXISTS',
		),
		array(
			'key'     => '_job_expiry_date',
			'value'   => current_time( 'Y-m-d' ),
			'compare' => '>=',
			'type'    => 'DATE',
		),
		array(
			'key'   => '_job_expiry_date',
			'value' => '',
		),
	);

	$query->set( 'meta_query', $meta_query );
}
add_action( 'pre_get_posts', 'autojobs_exclude_expired_jobs' );
