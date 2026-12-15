<?php
/**
 * Plugin Name:       Karyalokart Addons for Elementor
 * Plugin URI:        https://addons.karyalokart.com/en/
 * Description:       Twenty Elementor widgets and an icon library for travel and small-business sites: tours, itineraries, departure dates, pricing, testimonials, countdowns, opening hours and more.
 * Version:           1.2.0
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Requires Plugins:  elementor
 * Author:            Karyalokart
 * Author URI:        https://karyalokart.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       karyalokart-addons
 * Domain Path:       /languages
 * Elementor tested up to: 4.4.3
 * Elementor requires at least: 3.20.0
 *
 * @package Karyalokart\Addons
 */

defined( 'ABSPATH' ) || exit;

define( 'KARYALOKART_ADDONS_VERSION', '1.2.0' );
define( 'KARYALOKART_ADDONS_FILE', __FILE__ );
define( 'KARYALOKART_ADDONS_PATH', plugin_dir_path( __FILE__ ) );
define( 'KARYALOKART_ADDONS_URL', plugin_dir_url( __FILE__ ) );
define( 'KARYALOKART_ADDONS_MIN_PHP', '7.4' );
define( 'KARYALOKART_ADDONS_MIN_WP', '6.5' );
define( 'KARYALOKART_ADDONS_MIN_ELEMENTOR', '3.20.0' );

spl_autoload_register(
	static function ( $class ) {
		$prefix = 'Karyalokart\\Addons\\';
		if ( 0 !== strpos( $class, $prefix ) ) {
			return;
		}
		$relative = substr( $class, strlen( $prefix ) );
		$file     = KARYALOKART_ADDONS_PATH . 'includes/' . str_replace( '\\', '/', $relative ) . '.php';
		if ( is_readable( $file ) ) {
			require $file;
		}
	}
);

register_activation_hook( __FILE__, array( 'Karyalokart\\Addons\\Core\\Plugin', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'Karyalokart\\Addons\\Core\\Plugin', 'deactivate' ) );

add_action( 'plugins_loaded', array( 'Karyalokart\\Addons\\Core\\Plugin', 'boot' ) );
