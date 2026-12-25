<?php
/**
 * Plugin Name: VN Story Card
 * Plugin URI: https://github.com/vannamhh/vn-story-card
 * Description: Custom story card shortcode for Flatsome theme - displays success stories with post selection
 * Version: 1.0.3
 * Author: Hoang Nam
 * Author URI: https://github.com/vannamhh
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
 * Text Domain: vn-story-card
 * Domain Path: /languages
 *
 * @package vn-story-card
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Initialize plugin.
 *
 * @return void
 */
function vnsc_init() {
	require_once plugin_dir_path( __FILE__ ) . 'inc/class-vn-story-card-plugin.php';
	new VN_Story_Card_Plugin();
}
add_action( 'after_setup_theme', 'vnsc_init' );
