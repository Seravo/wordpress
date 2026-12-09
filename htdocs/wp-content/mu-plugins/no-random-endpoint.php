<?php
/**
 * Plugin Name:       Disable Random Content Redirect
 * Description:       Disables the WordPress 7.2+ /random endpoint, rewrite rules, permalink field, and query variable.
 * Version:           1.0.0
 * Requires at least: 7.2
 * Requires PHP:      7.4
 * Author:            Seravo Oy <help@seravo.com>
 * License:           GPL-2.0-or-later
 */

// Prevent direct file access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
// See: <https://make.wordpress.org/core/2026/11/05/your-content-is-going-to-get-more-random/>
add_filter( 'wp_enable_random_content_redirect', '__return_false' );
