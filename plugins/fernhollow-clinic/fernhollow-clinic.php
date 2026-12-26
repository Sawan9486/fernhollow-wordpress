<?php
/**
 * Plugin Name: Fernhollow Clinic
 * Description: An appointment request form for a small clinic, as a block. Requests are kept in WordPress for 30 days and then deleted. It sends no email. Also adds page descriptions and sharing pictures.
 * Version: 0.1.0
 * Requires at least: 7.2
 * Requires PHP: 7.4
 * Author: Fernhollow demo project
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: fernhollow-clinic
 *
 * @package Fernhollow_Clinic
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FERNHOLLOW_CLINIC_VERSION', '0.1.0' );
define( 'FERNHOLLOW_CLINIC_FILE', __FILE__ );

require_once __DIR__ . '/includes/entries.php';
require_once __DIR__ . '/includes/limits.php';
require_once __DIR__ . '/includes/form.php';
require_once __DIR__ . '/includes/page-details.php';

if ( is_admin() ) {
	require_once __DIR__ . '/includes/admin.php';
}
