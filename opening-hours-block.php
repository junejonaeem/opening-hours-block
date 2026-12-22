<?php
/**
 * Plugin Name:       Opening Hours Block
 * Description:       A block that shows weekly opening hours and whether the business is open right now.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Author:            Naeem Junejo
 * Author URI:        https://insidetechstudio.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       opening-hours-block
 *
 * @package OpeningHoursBlock
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/includes/class-opening-hours.php';

add_action(
	'init',
	static function () {
		register_block_type( __DIR__ . '/build' );
	}
);
