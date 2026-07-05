<?php
/**
 * Theme bootstrap: Speaker Directory (Task 1) + Filtering & Booking (Task 2)
 *
 * Naming convention: every function/hook is prefixed with `sd_` (Speaker Directory)
 * to avoid collisions, as required by the requirment.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // no direct access
}

/* ------------------------------------------------------------------------
 * 0. Theme setup
 * ---------------------------------------------------------------------- */
function sd_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' ); // needed for the speaker portrait
}
add_action( 'after_setup_theme', 'sd_theme_setup' );

/* ------------------------------------------------------------------------
 * 1. Custom Post Type: speaker
 * ---------------------------------------------------------------------- */
function sd_register_speaker_cpt() {
	$labels = array(
		'name'          => 'Speakers',
		'singular_name' => 'Speaker',
		'add_new_item'  => 'Add New Speaker',
		'edit_item'     => 'Edit Speaker',
		'all_items'     => 'All Speakers',
		'menu_name'     => 'Speakers',
	);

	register_post_type(
		'speaker',
		array(
			'labels'       => $labels,
			'public'       => true,
			'show_in_menu' => true,
			'menu_icon'    => 'dashicons-groups',
			'supports'     => array( 'title', 'thumbnail' ),
			'has_archive'  => false,
			'rewrite'      => array( 'slug' => 'speaker' ),
			'show_in_rest' => false,
		)
	);
}
add_action( 'init', 'sd_register_speaker_cpt' );

/* ------------------------------------------------------------------------
 * 2. Custom fields: Job Title + Organization (native meta box, no ACF)
 * ---------------------------------------------------------------------- */
function sd_add_speaker_meta_box() {
	add_meta_box(
		'sd_speaker_details',
		'Speaker Details',
		'sd_render_speaker_meta_box',
		'speaker',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'sd_add_speaker_meta_box' );

function sd_render_speaker_meta_box( $post ) {
	wp_nonce_field( 'sd_save_speaker_meta', 'sd_speaker_meta_nonce' );

	$job_title    = get_post_meta( $post->ID, '_sd_job_title', true );
	$organization = get_post_meta( $post->ID, '_sd_organization', true );
	?>
	<p>
		<label for="sd_job_title"><strong>Job Title</strong></label><br>
		<input type="text" id="sd_job_title" name="sd_job_title"
			value="<?php echo esc_attr( $job_title ); ?>" class="widefat">
	</p>
	<p>
		<label for="sd_organization"><strong>Organization</strong></label><br>
		<input type="text" id="sd_organization" name="sd_organization"
			value="<?php echo esc_attr( $organization ); ?>" class="widefat">
	</p>
	<?php
}

function sd_save_speaker_meta( $post_id ) {
	// Nonce check
	if ( ! isset( $_POST['sd_speaker_meta_nonce'] ) ||
		! wp_verify_nonce( $_POST['sd_speaker_meta_nonce'], 'sd_save_speaker_meta' ) ) {
		return;
	}
	// Autosave / permissions check
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['sd_job_title'] ) ) {
		update_post_meta( $post_id, '_sd_job_title', sanitize_text_field( wp_unslash( $_POST['sd_job_title'] ) ) );
	}
	if ( isset( $_POST['sd_organization'] ) ) {
		update_post_meta( $post_id, '_sd_organization', sanitize_text_field( wp_unslash( $_POST['sd_organization'] ) ) );
	}
}
add_action( 'save_post_speaker', 'sd_save_speaker_meta' );

/* ------------------------------------------------------------------------
 * 3. Custom Post Type: booking (Task 2 storage choice: CPT, not a custom
 *    table — see NOTES.md for reasoning)
 * ---------------------------------------------------------------------- */
function sd_register_booking_cpt() {
	register_post_type(
		'sd_booking',
		array(
			'label'           => 'Bookings',
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'menu_icon'       => 'dashicons-calendar-alt',
			'supports'        => array(), // title/date not used; we render custom columns instead
			'capability_type' => 'post',
		)
	);
}
add_action( 'init', 'sd_register_booking_cpt' );

// Custom admin columns for bookings: speaker, visitor name, email, date
function sd_booking_columns( $columns ) {
	$columns = array(
		'cb'          => $columns['cb'],
		'speaker'     => 'Speaker',
		'visitor'     => 'Visitor Name',
		'email'       => 'Email',
		'booked_date' => 'Date',
	);
	return $columns;
}
add_filter( 'manage_sd_booking_posts_columns', 'sd_booking_columns' );

function sd_booking_column_content( $column, $post_id ) {
	switch ( $column ) {
		case 'speaker':
			$speaker_id = (int) get_post_meta( $post_id, '_sd_speaker_id', true );
			echo $speaker_id ? esc_html( get_the_title( $speaker_id ) ) : '&mdash;';
			break;
		case 'visitor':
			echo esc_html( get_post_meta( $post_id, '_sd_visitor_name', true ) );
			break;
		case 'email':
			echo esc_html( get_post_meta( $post_id, '_sd_visitor_email', true ) );
			break;
		case 'booked_date':
			echo esc_html( get_the_date( 'Y-m-d H:i', $post_id ) );
			break;
	}
}
add_action( 'manage_sd_booking_posts_custom_column', 'sd_booking_column_content', 10, 2 );

/* ------------------------------------------------------------------------
 * 4. Enqueue CSS/JS (never hard-coded <link>/<script> in templates)
 * ---------------------------------------------------------------------- */
function sd_enqueue_assets() {
	wp_enqueue_style(
		'sd-google-fonts',
		'https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Source+Sans+3:wght@400;500&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'sd-style',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get( 'Version' )
	);

	wp_enqueue_script(
		'sd-directory',
		get_template_directory_uri() . '/assets/js/speaker-directory.js',
		array(),
		'1.0.0',
		true
	);

	// Data + nonces for the front-end JS (AJAX pattern)
	wp_localize_script(
		'sd-directory',
		'sdData',
		array(
			'ajaxUrl'      => admin_url( 'admin-ajax.php' ),
			'filterNonce'  => wp_create_nonce( 'sd_filter_speakers' ),
			'bookingNonce' => wp_create_nonce( 'sd_book_meeting' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'sd_enqueue_assets' );

/* ------------------------------------------------------------------------
 * 5. Helpers: fetch distinct organizations + render a speaker card
 * ---------------------------------------------------------------------- */
function sd_get_distinct_organizations() {
	global $wpdb;

	$organizations = $wpdb->get_col(
		$wpdb->prepare(
			"SELECT DISTINCT pm.meta_value
			 FROM {$wpdb->postmeta} pm
			 INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id
			 WHERE pm.meta_key = %s
			   AND p.post_type = 'speaker'
			   AND p.post_status = 'publish'
			   AND pm.meta_value != ''
			 ORDER BY pm.meta_value ASC",
			'_sd_organization'
		)
	);

	return $organizations ? $organizations : array();
}

/**
 * Renders one speaker card. Shared between the initial PHP render
 * and the AJAX filter response, so markup never drifts out of sync.
 */
function sd_render_speaker_card( $post_id ) {
	$job_title    = get_post_meta( $post_id, '_sd_job_title', true );
	$organization = get_post_meta( $post_id, '_sd_organization', true );
	$has_image    = has_post_thumbnail( $post_id );
	?>
	<article class="sd-card">
		<div class="sd-card__portrait">
			<?php if ( $has_image ) : ?>
				<?php echo get_the_post_thumbnail( $post_id, 'medium', array( 'alt' => esc_attr( get_the_title( $post_id ) ) ) ); ?>
			<?php else : ?>
				<div class="sd-card__portrait-placeholder" aria-hidden="true">
					<span><?php echo esc_html( mb_substr( get_the_title( $post_id ), 0, 1 ) ); ?></span>
				</div>
			<?php endif; ?>
		</div>
		<div class="sd-card__body">
			<h3 class="sd-card__name"><?php echo esc_html( get_the_title( $post_id ) ); ?></h3>
			<?php if ( $job_title ) : ?>
				<p class="sd-card__title"><?php echo esc_html( $job_title ); ?></p>
			<?php endif; ?>
			<?php if ( $organization ) : ?>
				<p class="sd-card__org"><?php echo esc_html( $organization ); ?></p>
			<?php endif; ?>
			<button type="button" class="sd-card__book-btn"
				data-speaker-id="<?php echo esc_attr( $post_id ); ?>"
				data-speaker-name="<?php echo esc_attr( get_the_title( $post_id ) ); ?>">
				Book a Meeting
			</button>
		</div>
	</article>
	<?php
}

/**
 * Query speakers, optionally filtered by organization, and return the
 * rendered HTML for the grid. Used both on first page load and by AJAX.
 */
function sd_get_speaker_grid_html( $organization = '' ) {
	$args = array(
		'post_type'      => 'speaker',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'orderby'        => 'title',
		'order'          => 'ASC',
	);

	if ( ! empty( $organization ) ) {
		$args['meta_query'] = array(
			array(
				'key'     => '_sd_organization',
				'value'   => $organization,
				'compare' => '=',
			),
		);
	}

	$query = new WP_Query( $args );

	ob_start();

	if ( $query->have_posts() ) {
		echo '<div class="sd-grid">';
		while ( $query->have_posts() ) {
			$query->the_post();
			sd_render_speaker_card( get_the_ID() );
		}
		echo '</div>';
		wp_reset_postdata();
	} else {
		echo '<p class="sd-empty">No speakers found' . ( $organization ? ' for this organization.' : ' yet.' ) . '</p>';
	}

	return ob_get_clean();
}

/* ------------------------------------------------------------------------
 * 6. Feature A — AJAX Organization Filter (admin-ajax.php pattern)
 * ---------------------------------------------------------------------- */
function sd_ajax_filter_speakers() {
	check_ajax_referer( 'sd_filter_speakers', 'nonce' );

	$organization = isset( $_POST['organization'] ) ? sanitize_text_field( wp_unslash( $_POST['organization'] ) ) : '';

	wp_send_json_success(
		array(
			'html' => sd_get_speaker_grid_html( $organization ),
		)
	);
}
add_action( 'wp_ajax_sd_filter_speakers', 'sd_ajax_filter_speakers' );
add_action( 'wp_ajax_nopriv_sd_filter_speakers', 'sd_ajax_filter_speakers' ); // public-facing page

/* ------------------------------------------------------------------------
 * 7. Feature B — "Book a Meeting" form submission
 * ---------------------------------------------------------------------- */
function sd_ajax_submit_booking() {
	check_ajax_referer( 'sd_book_meeting', 'nonce' );

	$speaker_id = isset( $_POST['speaker_id'] ) ? absint( $_POST['speaker_id'] ) : 0;
	$name       = isset( $_POST['visitor_name'] ) ? sanitize_text_field( wp_unslash( $_POST['visitor_name'] ) ) : '';
	$email      = isset( $_POST['visitor_email'] ) ? sanitize_email( wp_unslash( $_POST['visitor_email'] ) ) : '';

	// Server-side validation — never trust the HTML5 type="email" attribute alone
	if ( ! $speaker_id || get_post_type( $speaker_id ) !== 'speaker' ) {
		wp_send_json_error( array( 'message' => 'Invalid speaker.' ), 400 );
	}
	if ( empty( $name ) ) {
		wp_send_json_error( array( 'message' => 'Please enter your name.' ), 400 );
	}
	if ( empty( $email ) || ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => 'Please enter a valid email address.' ), 400 );
	}

	$booking_id = wp_insert_post(
		array(
			'post_type'   => 'sd_booking',
			'post_status' => 'publish',
			'post_title'  => sprintf( 'Booking: %s / %s', $name, get_the_title( $speaker_id ) ),
		),
		true
	);

	if ( is_wp_error( $booking_id ) ) {
		wp_send_json_error( array( 'message' => 'Could not save booking. Please try again.' ), 500 );
	}

	update_post_meta( $booking_id, '_sd_speaker_id', $speaker_id );
	update_post_meta( $booking_id, '_sd_visitor_name', $name );
	update_post_meta( $booking_id, '_sd_visitor_email', $email );

	wp_send_json_success( array( 'message' => 'Thanks! Your meeting request has been sent.' ) );
}
add_action( 'wp_ajax_sd_submit_booking', 'sd_ajax_submit_booking' );
add_action( 'wp_ajax_nopriv_sd_submit_booking', 'sd_ajax_submit_booking' ); // visitors are not logged in
