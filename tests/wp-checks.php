<?php
/**
 * Server-side checks. Run inside a WordPress install with Elementor active:
 *   wp eval-file tests/wp-checks.php
 * Prints PASS/FAIL per check and exits 1 if anything fails. Not shipped in the plugin ZIP.
 */

use Karyalokart\Addons\Admin\Settings;
use Karyalokart\Addons\Elementor\WidgetManager;
use Karyalokart\Addons\Elementor\Widgets\Base;
use Karyalokart\Addons\Elementor\Widgets\WhatsAppCTA;

$failed = 0;
$check  = static function ( string $name, bool $ok, string $note = '' ) use ( &$failed ) {
	if ( ! $ok ) {
		$failed++;
	}
	echo ( $ok ? 'PASS ' : 'FAIL ' ) . $name . ( '' !== $note ? " ($note)" : '' ) . "\n";
};

$phones = array(
	'+62 812 3456 7890'   => '6281234567890',
	'+62 (812) 3456-7890' => '6281234567890',
	'0062 812 3456 7890'  => '6281234567890',
	'62.812.3456.7890'    => '6281234567890',
	'0812 3456 7890'      => null,
	'+62 abc'             => null,
	'12345'               => null,
	'+1234567890123456'   => null,
	'62+81234567'         => null,
	''                    => null,
);
foreach ( $phones as $in => $expected ) {
	$out = WhatsAppCTA::normalize_phone( $in );
	$check( "normalize_phone('$in')", $out === $expected, var_export( $out, true ) );
}
$check( 'normalize_phone(non-string)', null === WhatsAppCTA::normalize_phone( array( '62812' ) ) );

$url = WhatsAppCTA::build_url( '6281234567890', "Halo & tanya? 100%\nbaris 2" );
$check( 'build_url encodes message', 'https://wa.me/6281234567890?text=Halo%20%26%20tanya%3F%20100%25%0Abaris%202' === $url, $url );
$check( 'build_url without message', 'https://wa.me/6281234567890' === WhatsAppCTA::build_url( '6281234567890', '  ' ) );

$all = array_keys( WidgetManager::all() );
$check( 'fourteen widgets declared', 14 === count( $all ) );
foreach ( WidgetManager::all() as $slug => $widget ) {
	$check( "$slug class exists", class_exists( $widget['class'] ) );
	foreach ( $widget['styles'] as $file ) {
		$check( "$slug style file $file exists", is_readable( KARYALOKART_ADDONS_PATH . 'assets/css/' . $file ) );
	}
	foreach ( $widget['scripts'] as $file ) {
		$check( "$slug script file $file exists", is_readable( KARYALOKART_ADDONS_PATH . 'assets/js/' . $file ) );
	}
	$icon = ( new $widget['class']() )->get_icon();
	$check( "$slug uses its own panel icon", 'kla-icon kla-icon-' . $slug === $icon, $icon );
}
$editor_css = (string) file_get_contents( KARYALOKART_ADDONS_PATH . 'assets/css/editor.css' );
$missing    = array_filter(
	$all,
	static function ( $slug ) use ( $editor_css ) {
		return false === strpos( $editor_css, '.kla-icon-' . $slug . ' {' );
	}
);
$check( 'editor.css defines an icon for every widget', ! $missing, implode( ', ', $missing ) );

$check( 'lines(): trims and drops blank lines', array( 'a', 'b c' ) === Base::lines( "  a \r\n\n b c\r  \n" ) );
$check( 'lines(): non-string gives empty', array() === Base::lines( array( 'a' ) ) );
$check( 'filled_rows(): keeps rows with any value', 1 === count( Base::filled_rows( array( array( 'name' => '' ), array( 'name' => ' x ' ), 'junk' ), array( 'name' ) ) ) );
$check( 'sanitize: form with all checked disables none', array() === Settings::sanitize( array( 'submitted' => '1', 'enabled' => $all ) ) );
$check( 'sanitize: form with none checked disables all', $all === Settings::sanitize( array( 'submitted' => '1' ) ) );
$check( 'sanitize: unknown slugs dropped', array( 'tour-card' ) === Settings::sanitize( array( 'tour-card', 'evil<script>', 'nope' ) ) );
$check( 'sanitize: non-array becomes empty', array() === Settings::sanitize( 'tour-card' ) );
$check(
	'sanitize: submitted form ignores unknown enabled slugs',
	array_values( array_diff( $all, array( 'tour-grid' ) ) ) === Settings::sanitize(
		array(
			'submitted' => '1',
			'enabled'   => array( 'tour-grid', 'bogus' ),
		)
	)
);

$elementor = \Elementor\Plugin::$instance;
$cats      = $elementor->elements_manager->get_categories();
$check( 'Karyalokart category registered', isset( $cats['karyalokart'] ) );

$types    = $elementor->widgets_manager->get_widget_types();
$disabled = Settings::disabled();
foreach ( WidgetManager::all() as $slug => $widget ) {
	$name       = 'kla-' . $slug;
	$registered = isset( $types[ $name ] );
	if ( in_array( $slug, $disabled, true ) ) {
		$check( "$name not registered while disabled", ! $registered );
	} else {
		$check( "$name registered", $registered );
		$check( "$name in Karyalokart category", $registered && array( 'karyalokart' ) === $types[ $name ]->get_categories() );
	}
}

$check( 'settings page needs manage_options', 'manage_options' === Settings::capability() );

exit( $failed ? 1 : 0 );
