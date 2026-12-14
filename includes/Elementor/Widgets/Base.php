<?php
namespace Karyalokart\Addons\Elementor\Widgets;

use Elementor\Plugin as Elementor;
use Elementor\Widget_Base;
use Karyalokart\Addons\Elementor\Category;

defined( 'ABSPATH' ) || exit;

abstract class Base extends Widget_Base {

	const TITLE_TAGS = array( 'h2', 'h3', 'h4', 'h5', 'h6', 'p' );

	public function get_categories(): array {
		return array( Category::SLUG );
	}

	public function has_widget_inner_wrapper(): bool {
		return false;
	}

	protected function is_dynamic_content(): bool {
		return false;
	}

	public static function is_edit_mode(): bool {
		return class_exists( Elementor::class )
			&& isset( Elementor::$instance->editor )
			&& Elementor::$instance->editor->is_edit_mode();
	}

	/**
	 * Visible only inside the Elementor editor; the live page renders nothing in its place.
	 */
	public static function editor_hint( string $message ): void {
		if ( self::is_edit_mode() ) {
			printf( '<p class="kla-editor-hint">%s</p>', esc_html( $message ) );
		}
	}

	public static function title_tag( $value, string $fallback = 'h3' ): string {
		return in_array( $value, self::TITLE_TAGS, true ) ? $value : $fallback;
	}

	/**
	 * Builds escaped href/target/rel attributes from an Elementor URL control value.
	 * Returns null when the URL is empty or uses a protocol WordPress does not allow.
	 *
	 * @param mixed $link
	 * @return array{attrs:string, new_tab:bool}|null
	 */
	public static function link( $link ): ?array {
		if ( ! is_array( $link ) || empty( $link['url'] ) || ! is_string( $link['url'] ) ) {
			return null;
		}
		$url = esc_url( trim( $link['url'] ) );
		if ( '' === $url ) {
			return null;
		}

		$new_tab = ! empty( $link['is_external'] );
		$rel     = array();
		if ( $new_tab ) {
			$rel[] = 'noopener';
		}
		if ( ! empty( $link['nofollow'] ) ) {
			$rel[] = 'nofollow';
		}

		$attrs = sprintf( ' href="%s"', $url );
		if ( $new_tab ) {
			$attrs .= ' target="_blank"';
		}
		if ( $rel ) {
			$attrs .= sprintf( ' rel="%s"', esc_attr( implode( ' ', $rel ) ) );
		}

		return array(
			'attrs'   => $attrs,
			'new_tab' => $new_tab,
		);
	}

	public static function new_tab_note(): string {
		return sprintf( '<span class="kla-sr-only"> %s</span>', esc_html__( '(opens in a new tab)', 'karyalokart-addons' ) );
	}

	public static function text( $value ): string {
		return is_string( $value ) ? trim( $value ) : '';
	}

	/**
	 * Image markup from an Elementor MEDIA value. Uses the attachment (srcset, width, height) when
	 * there is one; falls back to a plain escaped <img> for URL-only values.
	 *
	 * @param mixed $image
	 * @param mixed $alt   Custom alt text; empty uses the Media Library alt text.
	 */
	public static function image_html( $image, $alt, string $size, array $attrs = array() ): string {
		if ( ! is_array( $image ) || empty( $image['url'] ) ) {
			return '';
		}

		$alt = self::text( $alt );
		$id  = isset( $image['id'] ) ? absint( $image['id'] ) : 0;

		if ( $id && wp_attachment_is_image( $id ) ) {
			if ( '' === $alt ) {
				$alt = self::text( get_post_meta( $id, '_wp_attachment_image_alt', true ) );
			}
			$html = wp_get_attachment_image( $id, $size, false, array_merge( $attrs, array( 'alt' => $alt ) ) );
			if ( $html ) {
				return $html;
			}
		}

		$url = esc_url( $image['url'] );
		if ( '' === $url ) {
			return '';
		}
		return sprintf( '<img src="%s" alt="%s" loading="lazy" decoding="async">', $url, esc_attr( $alt ) );
	}
}
