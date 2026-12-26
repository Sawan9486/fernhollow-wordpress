<?php
/**
 * Limits on how many requests one visitor, and everyone together, can send.
 *
 * @package Fernhollow_Clinic
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const FERNHOLLOW_CLINIC_COUNT = '_fernhollow_count_';

/**
 * Adds one to a counter and says where it stands.
 *
 * The database does the adding in a single step, so a thousand requests at the same
 * moment are counted as a thousand. Reading, adding and writing back would lose some.
 *
 * @param string $what    What is counted.
 * @param int    $seconds How long a count lasts.
 * @return int The count, this one included.
 */
function fernhollow_clinic_count( $what, $seconds ) {
	global $wpdb;

	// The name starts with the moment the count ends, so old ones are easy to find.
	$ends = ( intdiv( time(), $seconds ) + 1 ) * $seconds;
	$name = FERNHOLLOW_CLINIC_COUNT . $ends . '_' . $what;

	// phpcs:disable WordPress.DB.DirectDatabaseQuery -- Options functions can't add in one step, and a cached count would be wrong.
	$wpdb->query(
		$wpdb->prepare(
			"INSERT INTO {$wpdb->options} (option_name, option_value, autoload) VALUES (%s, '1', 'off') ON DUPLICATE KEY UPDATE option_value = option_value + 1",
			$name
		)
	);
	$count = $wpdb->get_var( $wpdb->prepare( "SELECT option_value FROM {$wpdb->options} WHERE option_name = %s", $name ) );
	// phpcs:enable

	// If counting fails, nobody gets through.
	return null === $count ? PHP_INT_MAX : (int) $count;
}

/**
 * Deletes counters whose time is over.
 *
 * @return void
 */
function fernhollow_clinic_forget_old_counts() {
	global $wpdb;

	// phpcs:ignore WordPress.DB.DirectDatabaseQuery -- There is no function for deleting options by name pattern.
	$wpdb->query(
		$wpdb->prepare(
			"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s AND option_name < %s",
			$wpdb->esc_like( FERNHOLLOW_CLINIC_COUNT ) . '%',
			FERNHOLLOW_CLINIC_COUNT . time()
		)
	);
}

/**
 * A code for the visitor that can't be turned back into their address.
 *
 * @return string Code.
 */
function fernhollow_clinic_visitor() {
	$address = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';

	// One home or phone has a whole block of IPv6 addresses: the first half names it.
	if ( filter_var( $address, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6 ) ) {
		$address = bin2hex( substr( inet_pton( $address ), 0, 8 ) );
	}

	/**
	 * Filters the address a visitor is counted by.
	 *
	 * Behind a proxy every visitor seems to have the proxy's address. Return the real
	 * one here, but only from a header your own proxy sets: visitors can fake the rest.
	 *
	 * @param string $address Address of the visitor.
	 */
	$address = (string) apply_filters( 'fernhollow_clinic_visitor_address', $address );

	return substr( wp_hash( $address, 'nonce' ), 0, 20 );
}

/**
 * Counts a request and says whether there is still room for it.
 *
 * @return bool Whether it may go through.
 */
function fernhollow_clinic_has_room() {
	$visitor = fernhollow_clinic_visitor();

	return fernhollow_clinic_count( "ten_{$visitor}", 10 * MINUTE_IN_SECONDS ) <= 5
		&& fernhollow_clinic_count( "day_{$visitor}", DAY_IN_SECONDS ) <= 20
		&& fernhollow_clinic_count( 'day_everyone', DAY_IN_SECONDS ) <= 200;
}
