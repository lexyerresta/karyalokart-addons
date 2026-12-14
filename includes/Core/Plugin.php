<?php
namespace Karyalokart\Addons\Core;

use Karyalokart\Addons\Admin\Settings;
use Karyalokart\Addons\Elementor\Category;
use Karyalokart\Addons\Elementor\WidgetManager;

defined( 'ABSPATH' ) || exit;

final class Plugin {

	private static $booted = false;

	public static function activate(): void {
		$problems = Compatibility::blocking_problems();
		if ( $problems ) {
			deactivate_plugins( plugin_basename( KARYALOKART_ADDONS_FILE ) );
			wp_die(
				esc_html( implode( ' ', $problems ) ),
				esc_html__( 'Plugin not activated', 'karyalokart-addons' ),
				array( 'back_link' => true )
			);
		}
		// add_option never overwrites, so choices survive deactivate/reactivate.
		add_option( Settings::OPTION, array() );
	}

	public static function deactivate(): void {
		self::flush_elementor_cache();
	}

	public static function flush_elementor_cache(): void {
		if ( class_exists( '\\Elementor\\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
			\Elementor\Plugin::$instance->files_manager->clear_cache();
		}
	}

	public static function boot(): void {
		if ( self::$booted ) {
			return;
		}
		self::$booted = true;

		add_action( 'init', array( __CLASS__, 'load_textdomain' ) );
		// Widgets declare static content, so Elementor caches their HTML; a changed widget list must drop it.
		add_action( 'add_option_' . Settings::OPTION, array( __CLASS__, 'flush_elementor_cache' ) );
		add_action( 'update_option_' . Settings::OPTION, array( __CLASS__, 'flush_elementor_cache' ) );

		if ( ! Compatibility::php_ok() || ! Compatibility::wp_ok() ) {
			self::notice( array( Compatibility::class, 'blocking_problems' ) );
			return;
		}

		if ( is_admin() ) {
			Settings::init();
		}

		if ( ! Compatibility::elementor_ok() ) {
			self::notice(
				static function () {
					return array( Compatibility::elementor_problem() );
				}
			);
			return;
		}

		Assets::init();
		Category::init();
		WidgetManager::init();
	}

	public static function load_textdomain(): void {
		load_plugin_textdomain( 'karyalokart-addons', false, dirname( plugin_basename( KARYALOKART_ADDONS_FILE ) ) . '/languages' );
	}

	/**
	 * @param callable $messages Returns string[]; called late so translations are loaded.
	 */
	private static function notice( callable $messages ): void {
		add_action(
			'admin_notices',
			static function () use ( $messages ) {
				if ( ! current_user_can( 'activate_plugins' ) ) {
					return;
				}
				// The settings screen shows the same message in context.
				$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
				if ( $screen && Settings::SCREEN_ID === $screen->id ) {
					return;
				}
				foreach ( array_filter( call_user_func( $messages ) ) as $message ) {
					printf( '<div class="notice notice-warning"><p>%s</p></div>', esc_html( $message ) );
				}
			}
		);
	}
}
