<?php
/**
 * Deletes everything the plugin kept.
 *
 * @package Fernhollow_Clinic
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

$fernhollow_clinic_requests = get_posts(
	array(
		'post_type'   => 'fernhollow_request',
		'post_status' => array_keys( get_post_stati() ),
		'numberposts' => -1,
		'fields'      => 'ids',
	)
);
foreach ( $fernhollow_clinic_requests as $fernhollow_clinic_request ) {
	wp_delete_post( $fernhollow_clinic_request, true );
}
delete_option( 'fernhollow_clinic_next_clean_up' );

global $wpdb;
// phpcs:ignore WordPress.DB.DirectDatabaseQuery -- There is no function for deleting options by name pattern.
$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s", $wpdb->esc_like( '_fernhollow_count_' ) . '%' ) );
