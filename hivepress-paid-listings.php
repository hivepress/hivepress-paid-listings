<?php
/**
 * Plugin Name: HivePress Paid Listings
 * Description: Charge users for adding, featuring and renewing listings.
 * Requires at least: 5.7
 * Requires PHP: 7.4
 * Version: 1.1.11
 * Author: HivePress
 * Author URI: https://hivepress.io/
 * License: GPLv3
 * License URI: https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain: hivepress-paid-listings
 * Domain Path: /languages/
 *
 * @package HivePress
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

// Register extension directory.
add_filter(
	'hivepress/v1/extensions',
	function ( $extensions ) {
		$extensions[] = __DIR__;

		return $extensions;
	}
);
