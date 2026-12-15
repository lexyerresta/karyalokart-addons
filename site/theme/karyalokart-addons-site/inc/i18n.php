<?php
/**
 * Two languages: Indonesian at the site root, English under /en/.
 *
 * The language comes from the URL, so a page needs no extra setting. site/build-site.php sets
 * $GLOBALS['kls_lang'] while it builds the pages of one language.
 *
 * @package Karyalokart\AddonsSite
 */

defined( 'ABSPATH' ) || exit;

/**
 * Request path relative to the site root, with leading and trailing slash: "/", "/en/widgets/faq-accordion/".
 */
function kls_request_path(): string {
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_parse_url( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ), PHP_URL_PATH ) : '/';
	$base = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );
	if ( $base && '/' !== $base && 0 === strpos( $uri, $base ) ) {
		$uri = '/' . substr( $uri, strlen( $base ) );
	}
	return '/' . trim( $uri, '/' ) . ( '/' === $uri || '' === trim( $uri, '/' ) ? '' : '/' );
}

/**
 * A whole number in the page language: 1.011 in Indonesian, 1,011 in English.
 */
function kls_num( int $n ): string {
	return 'en' === kls_lang() ? number_format( $n ) : number_format( $n, 0, ',', '.' );
}

function kls_lang(): string {
	if ( ! empty( $GLOBALS['kls_lang'] ) ) {
		return $GLOBALS['kls_lang'];
	}
	$path = kls_request_path();
	return ( '/en/' === $path || 0 === strpos( $path, '/en/' ) ) ? 'en' : 'id';
}

/**
 * Pick the Indonesian or English text for the current page.
 */
function kls_t( string $id, string $en ): string {
	return 'en' === kls_lang() ? $en : $id;
}

/**
 * URL of a site path in the current (or given) language. Paths are written in their Indonesian form:
 * kls_url( '/widget/faq-accordion/' ) gives /en/widgets/faq-accordion/ on English pages.
 */
function kls_url( string $path = '/', string $lang = '' ): string {
	$lang = $lang ? $lang : kls_lang();
	if ( 'en' === $lang ) {
		$path = '/en' . preg_replace( array( '#^/widget/#', '#^/panduan-pasang/#', '#^/ikon/#', '#^/template/#' ), array( '/widgets/', '/install-guide/', '/icons/', '/templates/' ), $path );
	}
	return home_url( $path );
}

/**
 * The same page in the other language.
 */
function kls_alt_url(): string {
	$path = kls_request_path();
	if ( 'en' === kls_lang() ) {
		$path = preg_replace( '#^/en(/|$)#', '/', $path );
		$path = preg_replace( array( '#^/widgets/#', '#^/install-guide/#', '#^/icons/#', '#^/templates/#' ), array( '/widget/', '/panduan-pasang/', '/ikon/', '/template/' ), $path );
		return kls_url( $path, 'id' );
	}
	return kls_url( $path, 'en' );
}

// English pages render with the en_US locale, so month names and WordPress strings follow. The theme loads after
// WordPress has set up the site locale, so switch it here rather than through the 'locale' filter.
add_action(
	'after_setup_theme',
	static function () {
		if ( is_admin() || wp_doing_ajax() || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
			return;
		}
		if ( 'en' === kls_lang() ) {
			switch_to_locale( 'en_US' );
		}
	},
	0
);

add_filter(
	'language_attributes',
	static function ( $output ) {
		$lang = 'en' === kls_lang() ? 'en' : 'id';
		return preg_replace( '/lang="[^"]*"/', 'lang="' . $lang . '"', $output );
	}
);

add_action(
	'wp_head',
	static function () {
		if ( is_404() ) {
			return;
		}
		$here  = kls_lang();
		$other = 'en' === $here ? 'id' : 'en';
		$self  = home_url( kls_request_path() );
		printf( '<link rel="alternate" hreflang="%1$s" href="%2$s">' . "\n", esc_attr( $here ), esc_url( $self ) );
		printf( '<link rel="alternate" hreflang="%1$s" href="%2$s">' . "\n", esc_attr( $other ), esc_url( kls_alt_url() ) );
		printf( '<link rel="alternate" hreflang="x-default" href="%s">' . "\n", esc_url( 'id' === $here ? $self : kls_alt_url() ) );
	},
	2
);

/**
 * The plugin ships without an Indonesian translation, so the one plugin string that shows up on the Indonesian
 * demo pages (the date range in Departure Dates) is translated here.
 */
add_filter(
	'gettext_karyalokart-addons',
	static function ( $translation, $text ) {
		if ( '%1$s to %2$s' === $text && 'id' === kls_lang() ) {
			return '%1$s sampai %2$s';
		}
		return $translation;
	},
	10,
	2
);
