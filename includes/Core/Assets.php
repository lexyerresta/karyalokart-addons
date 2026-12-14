<?php
namespace Karyalokart\Addons\Core;

use Karyalokart\Addons\Elementor\WidgetManager;

defined( 'ABSPATH' ) || exit;

/**
 * Registers (never enqueues) widget assets. Elementor enqueues a handle only when a widget that
 * lists it in get_style_depends()/get_script_depends() is rendered. The panel marker CSS is
 * enqueued in the editor only.
 */
final class Assets {

	const COMMON_STYLE = 'kla-common';

	public static function init(): void {
		add_action( 'elementor/frontend/after_register_styles', array( __CLASS__, 'register_styles' ) );
		add_action( 'elementor/frontend/after_register_scripts', array( __CLASS__, 'register_scripts' ) );
		add_action( 'elementor/editor/after_enqueue_styles', array( __CLASS__, 'enqueue_editor_style' ) );
	}

	public static function enqueue_editor_style(): void {
		wp_enqueue_style( 'kla-editor', self::url( 'css/editor.css' ), array(), KARYALOKART_ADDONS_VERSION );
	}

	public static function register_styles(): void {
		wp_register_style( self::COMMON_STYLE, self::url( 'css/common.css' ), array(), KARYALOKART_ADDONS_VERSION );

		foreach ( WidgetManager::enabled() as $widget ) {
			foreach ( $widget['styles'] as $handle => $file ) {
				wp_register_style( $handle, self::url( 'css/' . $file ), array( self::COMMON_STYLE ), KARYALOKART_ADDONS_VERSION );
			}
		}
	}

	public static function register_scripts(): void {
		foreach ( WidgetManager::enabled() as $widget ) {
			foreach ( $widget['scripts'] as $handle => $file ) {
				wp_register_script(
					$handle,
					self::url( 'js/' . $file ),
					array(),
					KARYALOKART_ADDONS_VERSION,
					array(
						'in_footer' => true,
						'strategy'  => 'defer',
					)
				);
			}
		}
	}

	private static function url( string $path ): string {
		return KARYALOKART_ADDONS_URL . 'assets/' . $path;
	}
}
