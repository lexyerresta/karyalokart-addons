<?php
namespace Karyalokart\Addons\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Environment checks. The *_ok() methods are safe before init; the *_problem() methods translate,
 * so call them only when output is being rendered.
 */
final class Compatibility {

	public static function php_ok(): bool {
		return version_compare( PHP_VERSION, KARYALOKART_ADDONS_MIN_PHP, '>=' );
	}

	public static function wp_ok(): bool {
		global $wp_version;
		return version_compare( $wp_version, KARYALOKART_ADDONS_MIN_WP, '>=' );
	}

	public static function elementor_ok(): bool {
		return did_action( 'elementor/loaded' )
			&& defined( 'ELEMENTOR_VERSION' )
			&& version_compare( ELEMENTOR_VERSION, KARYALOKART_ADDONS_MIN_ELEMENTOR, '>=' );
	}

	public static function php_problem(): ?string {
		if ( self::php_ok() ) {
			return null;
		}
		return sprintf(
			/* translators: 1: required PHP version, 2: current PHP version */
			__( 'Karyalokart Addons needs PHP %1$s or newer. This site runs PHP %2$s.', 'karyalokart-addons' ),
			KARYALOKART_ADDONS_MIN_PHP,
			PHP_VERSION
		);
	}

	public static function wp_problem(): ?string {
		global $wp_version;
		if ( self::wp_ok() ) {
			return null;
		}
		return sprintf(
			/* translators: 1: required WordPress version, 2: current WordPress version */
			__( 'Karyalokart Addons needs WordPress %1$s or newer. This site runs WordPress %2$s.', 'karyalokart-addons' ),
			KARYALOKART_ADDONS_MIN_WP,
			$wp_version
		);
	}

	public static function elementor_problem(): ?string {
		if ( ! did_action( 'elementor/loaded' ) ) {
			return __( 'Karyalokart Addons needs Elementor. Install and activate the free Elementor plugin to use the widgets.', 'karyalokart-addons' );
		}
		if ( ! defined( 'ELEMENTOR_VERSION' ) || version_compare( ELEMENTOR_VERSION, KARYALOKART_ADDONS_MIN_ELEMENTOR, '<' ) ) {
			return sprintf(
				/* translators: %s: required Elementor version */
				__( 'Karyalokart Addons needs Elementor %s or newer. Update Elementor to use the widgets.', 'karyalokart-addons' ),
				KARYALOKART_ADDONS_MIN_ELEMENTOR
			);
		}
		return null;
	}

	/**
	 * Problems that stop the plugin from loading at all.
	 *
	 * @return string[]
	 */
	public static function blocking_problems(): array {
		return array_values( array_filter( array( self::php_problem(), self::wp_problem() ) ) );
	}
}
