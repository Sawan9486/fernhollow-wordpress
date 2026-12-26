<?php
/**
 * Where requests are kept, and how they go away again.
 *
 * @package Fernhollow_Clinic
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const FERNHOLLOW_CLINIC_TYPE      = 'fernhollow_request';
const FERNHOLLOW_CLINIC_KEEP_DAYS = 30;

/**
 * What a request can be, in the order the front desk works.
 *
 * @return array Labels by status.
 */
function fernhollow_clinic_statuses() {
	return array(
		'new'       => __( 'New', 'fernhollow-clinic' ),
		'contacted' => __( 'Contacted', 'fernhollow-clinic' ),
		'booked'    => __( 'Booked', 'fernhollow-clinic' ),
		'closed'    => __( 'Closed', 'fernhollow-clinic' ),
	);
}

/**
 * Registers the request type. Nothing about it is public: no address, no search,
 * no REST route, no feed. Only people who may edit everyone's pages (editors and
 * administrators) can see requests.
 *
 * @return void
 */
function fernhollow_clinic_register_type() {
	$who = 'edit_others_pages';

	register_post_type(
		FERNHOLLOW_CLINIC_TYPE,
		array(
			'labels'              => array(
				'name'               => __( 'Requests', 'fernhollow-clinic' ),
				'singular_name'      => __( 'Request', 'fernhollow-clinic' ),
				'edit_item'          => __( 'Request', 'fernhollow-clinic' ),
				'search_items'       => __( 'Search by name', 'fernhollow-clinic' ),
				'not_found'          => __( 'No requests yet.', 'fernhollow-clinic' ),
				'not_found_in_trash' => __( 'No requests in the bin.', 'fernhollow-clinic' ),
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_rest'        => false,
			'exclude_from_search' => true,
			'can_export'          => false,
			'rewrite'             => false,
			'query_var'           => false,
			'supports'            => false,
			'menu_icon'           => 'dashicons-calendar-alt',
			'menu_position'       => 25,
			'map_meta_cap'        => true,
			'capability_type'     => FERNHOLLOW_CLINIC_TYPE,
			'capabilities'        => array(
				'create_posts'           => 'do_not_allow',
				'edit_posts'             => $who,
				'edit_others_posts'      => $who,
				'edit_private_posts'     => $who,
				'edit_published_posts'   => $who,
				'publish_posts'          => $who,
				'read_private_posts'     => $who,
				'delete_posts'           => $who,
				'delete_others_posts'    => $who,
				'delete_private_posts'   => $who,
				'delete_published_posts' => $who,
			),
		)
	);
}
add_action( 'init', 'fernhollow_clinic_register_type' );

/**
 * Keeps one request.
 *
 * @param array $answers Checked answers from the form.
 * @return bool Whether it was saved.
 */
function fernhollow_clinic_save_request( $answers ) {
	$id = wp_insert_post(
		wp_slash(
			array(
				'post_type'   => FERNHOLLOW_CLINIC_TYPE,
				'post_status' => 'private',
				'post_title'  => $answers['name'],
				'post_name'   => 'request-' . strtolower( wp_generate_password( 12, false ) ),
				'meta_input'  => array(
					'_fernhollow_answers' => $answers,
					'_fernhollow_status'  => 'new',
				),
			)
		),
		true
	);
	return ! is_wp_error( $id );
}

/**
 * Deletes requests that are past their time, the ones in the bin too.
 *
 * It doesn't use WordPress's scheduler, which some sites switch off. Instead any
 * request to the site, a page view or a server's cron job, does the work when an
 * hour has gone by since the last time.
 *
 * @return void
 */
function fernhollow_clinic_clean_up() {
	if ( time() < (int) get_option( 'fernhollow_clinic_next_clean_up', 0 ) ) {
		return;
	}
	update_option( 'fernhollow_clinic_next_clean_up', time() + HOUR_IN_SECONDS, true );

	$old = get_posts(
		array(
			'post_type'   => FERNHOLLOW_CLINIC_TYPE,
			'post_status' => array_keys( get_post_stati() ),
			'numberposts' => 100,
			'fields'      => 'ids',
			'date_query'  => array(
				array(
					'column' => 'post_date_gmt',
					'before' => gmdate( 'Y-m-d H:i:s', time() - FERNHOLLOW_CLINIC_KEEP_DAYS * DAY_IN_SECONDS ),
				),
			),
		)
	);
	foreach ( $old as $id ) {
		wp_delete_post( $id, true );
	}
	if ( 100 === count( $old ) ) {
		// There may be more. The next visit goes on.
		update_option( 'fernhollow_clinic_next_clean_up', 0, true );
	}

	fernhollow_clinic_forget_old_counts();
}
add_action( 'init', 'fernhollow_clinic_clean_up', 20 );
