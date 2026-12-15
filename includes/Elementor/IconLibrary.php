<?php
namespace Karyalokart\Addons\Elementor;

defined( 'ABSPATH' ) || exit;

/**
 * Adds a "Karyalokart" tab to Elementor's icon picker, so any widget with an icon control (Icon, Icon Box,
 * Icon List, Button and the Karyalokart widgets) can use these icons. The picker and editor preview draw
 * them with CSS masks; the live page gets inline SVG from render(), so no icon font or stylesheet loads there.
 */
final class IconLibrary {

	const NAME   = 'karyalokart';
	const PREFIX = 'kli-';
	const STYLE  = 'elementor-icons-karyalokart';

	/**
	 * Names from early 1.2.0 builds that were later redrawn or renamed, mapped to the closest current icon so pages
	 * that already use them keep an icon.
	 */
	const ALIASES = array(
		'chat-call'      => 'message',
		'cat-suitcase'   => 'suitcase',
		'sun-smile'      => 'sun',
		'cloud-smile'    => 'cloud',
		'turtle-snorkel' => 'turtle',
		'coffee-smile'   => 'coffee',
		'pin-smile'      => 'map-pin',
		'star-smile'     => 'star',
		'heart-smile'    => 'heart',
		'coconut'        => 'palm-tree',
		'fish-smile'     => 'fish',
	);

	/** @var array<string, string>|null */
	private static $svgs = null;

	public static function init(): void {
		add_filter( 'elementor/icons_manager/additional_tabs', array( __CLASS__, 'add_tab' ) );
		add_action( 'elementor/editor/after_enqueue_styles', array( __CLASS__, 'enqueue_style' ) );
		add_action( 'elementor/preview/enqueue_styles', array( __CLASS__, 'enqueue_style' ) );
		add_filter( 'style_loader_tag', array( __CLASS__, 'skip_on_live_page' ), 10, 2 );
	}

	/**
	 * Elementor enqueues a library's stylesheet wherever one of its icons is used. The live page already has
	 * inline SVG, so the mask stylesheet is only printed in the editor and its preview.
	 */
	public static function skip_on_live_page( $tag, $handle ) {
		if ( self::STYLE !== $handle || is_admin() ) {
			return $tag;
		}
		$elementor = class_exists( '\\Elementor\\Plugin' ) ? \Elementor\Plugin::$instance : null;
		$preview   = $elementor && isset( $elementor->preview ) && $elementor->preview->is_preview_mode();
		return $preview ? $tag : '';
	}

	public static function add_tab( $tabs ): array {
		$tabs                = is_array( $tabs ) ? $tabs : array();
		$tabs[ self::NAME ] = array(
			'name'            => self::NAME,
			'label'           => esc_html__( 'Karyalokart', 'karyalokart-addons' ),
			'url'             => self::css_url(),
			'enqueue'         => array(),
			'prefix'          => self::PREFIX,
			'displayPrefix'   => 'kli',
			'labelIcon'       => 'kli kli-sparkle',
			'ver'             => KARYALOKART_ADDONS_VERSION,
			'fetchJson'       => KARYALOKART_ADDONS_URL . 'assets/icons/karyalokart-icons.json',
			'native'          => false,
			'render_callback' => array( __CLASS__, 'render' ),
		);
		return $tabs;
	}

	public static function enqueue_style(): void {
		wp_enqueue_style( self::STYLE, self::css_url(), array(), KARYALOKART_ADDONS_VERSION );
	}

	/**
	 * @return array<string, string[]> Group key (travel, business, interface) => icon names.
	 */
	public static function groups(): array {
		$file = KARYALOKART_ADDONS_PATH . 'assets/icons/karyalokart-icons.json';
		$data = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local file.
		return is_array( $data ) && isset( $data['groups'] ) && is_array( $data['groups'] ) ? $data['groups'] : array();
	}

	/**
	 * @return array<string, string> Icon name => inner SVG markup.
	 */
	public static function svgs(): array {
		if ( null === self::$svgs ) {
			$svgs       = require __DIR__ . '/icon-library.php';
			self::$svgs = is_array( $svgs ) ? $svgs : array();
		}
		return self::$svgs;
	}

	/**
	 * Elementor's render_callback for this library: inline SVG sized 1em in currentColor, so the Icon widget's
	 * size and color controls apply to it like a font icon.
	 *
	 * @param array  $icon       Elementor icon value: value ("kli kli-plane"), library.
	 * @param array  $attributes Attributes Elementor wants on the icon element.
	 * @param string $tag        Unused; the icon is always an <svg>.
	 */
	public static function render( $icon, $attributes = array(), $tag = 'i' ): string {
		$value = is_array( $icon ) && isset( $icon['value'] ) && is_string( $icon['value'] ) ? $icon['value'] : '';
		$name  = preg_match( '/(?:^|\s)kli-([a-z0-9-]+)/', $value, $m ) ? $m[1] : '';
		$svgs  = self::svgs();
		if ( ! isset( $svgs[ $name ] ) && isset( self::ALIASES[ $name ] ) ) {
			$name = self::ALIASES[ $name ];
		}
		if ( '' === $name || ! isset( $svgs[ $name ] ) ) {
			return '';
		}

		$attributes = is_array( $attributes ) ? $attributes : array();
		$classes    = isset( $attributes['class'] ) ? (array) $attributes['class'] : array();
		$classes[]  = 'kli-svg';
		$classes[]  = 'kli-svg-' . $name;
		unset( $attributes['class'] );

		$html = sprintf( '<svg class="%s" viewBox="0 0 24 24" width="1em" height="1em" xmlns="http://www.w3.org/2000/svg"', esc_attr( implode( ' ', array_filter( array_map( 'strval', $classes ) ) ) ) );
		if ( ! isset( $attributes['aria-hidden'] ) && ! isset( $attributes['aria-label'] ) ) {
			$attributes['aria-hidden'] = 'true';
		}
		foreach ( $attributes as $key => $val ) {
			if ( is_scalar( $val ) && preg_match( '/^[a-z][a-z0-9_:-]*$/i', (string) $key ) ) {
				$html .= sprintf( ' %s="%s"', esc_attr( $key ), esc_attr( (string) $val ) );
			}
		}
		// The markup comes from the plugin's own generated file, not from user input.
		return $html . ' focusable="false">' . $svgs[ $name ] . '</svg>';
	}

	private static function css_url(): string {
		return KARYALOKART_ADDONS_URL . 'assets/css/icon-library.css';
	}
}
