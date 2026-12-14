<?php
namespace Karyalokart\Addons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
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

	/**
	 * Adds a Style section with a color and typography control per text part.
	 *
	 * @param array<string, array{0:string, 1:string}> $parts key => [label, selector relative to the wrapper].
	 */
	protected function register_text_styles( string $section_id, array $parts, string $label = '' ): void {
		$this->start_controls_section(
			$section_id,
			array(
				'label' => '' !== $label ? $label : esc_html__( 'Text', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$first = true;
		foreach ( $parts as $key => $part ) {
			$this->add_control(
				'heading_' . $key,
				array(
					'label'     => $part[0],
					'type'      => Controls_Manager::HEADING,
					'separator' => $first ? 'none' : 'before',
				)
			);
			$this->add_control(
				$key . '_color',
				array(
					'label'     => esc_html__( 'Color', 'karyalokart-addons' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => array( '{{WRAPPER}} ' . $part[1] => 'color: {{VALUE}};' ),
				)
			);
			$this->add_group_control(
				Group_Control_Typography::get_type(),
				array(
					'name'     => $key . '_typography',
					'selector' => '{{WRAPPER}} ' . $part[1],
				)
			);
			$first = false;
		}

		$this->end_controls_section();
	}

	protected function add_title_tag_control( string $label, string $default = 'h3', array $extra = array() ): void {
		$this->add_control(
			'title_tag',
			array_merge(
				array(
					'label'   => $label,
					'type'    => Controls_Manager::SELECT,
					'default' => $default,
					'options' => array_combine( self::TITLE_TAGS, self::TITLE_TAGS ),
				),
				$extra
			)
		);
	}

	/**
	 * Non-empty lines of a textarea value.
	 *
	 * @return string[]
	 */
	public static function lines( $value ): array {
		if ( ! is_string( $value ) ) {
			return array();
		}
		return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $value ) ), 'strlen' ) );
	}

	/**
	 * Repeater rows that have at least one non-empty value among $keys.
	 */
	public static function filled_rows( $rows, array $keys ): array {
		if ( ! is_array( $rows ) ) {
			return array();
		}
		return array_values(
			array_filter(
				$rows,
				static function ( $row ) use ( $keys ) {
					if ( ! is_array( $row ) ) {
						return false;
					}
					foreach ( $keys as $key ) {
						$value = $row[ $key ] ?? '';
						if ( is_array( $value ) ? ! empty( $value['url'] ) : '' !== trim( wp_strip_all_tags( (string) $value ) ) ) {
							return true;
						}
					}
					return false;
				}
			)
		);
	}

	/**
	 * Check (yes) or dash (no) mark. Shape carries the meaning, so it holds up without color.
	 */
	public static function mark( bool $yes, string $class ): string {
		$path = $yes ? 'M2.5 8.5l3.5 3.5 7.5-8' : 'M3.5 8h9';
		return sprintf(
			'<svg class="%s" viewBox="0 0 16 16" width="16" height="16" aria-hidden="true" focusable="false"><path d="%s" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square"/></svg>',
			esc_attr( $class ),
			$path
		);
	}

	/**
	 * Responsive column count, exposed as --kla-columns on $selector.
	 */
	protected function add_columns_control( string $selector, string $default = '3', string $tablet = '2', string $mobile = '1', int $max = 4 ): void {
		$options = array();
		for ( $i = 1; $i <= $max; $i++ ) {
			$options[ (string) $i ] = (string) $i;
		}
		$this->add_responsive_control(
			'columns',
			array(
				'label'          => esc_html__( 'Columns', 'karyalokart-addons' ),
				'type'           => Controls_Manager::SELECT,
				'options'        => $options,
				'default'        => $default,
				'tablet_default' => $tablet,
				'mobile_default' => $mobile,
				'selectors'      => array( $selector => '--kla-columns: {{VALUE}};' ),
			)
		);
	}

	/**
	 * Markup for an Elementor ICONS value, or '' when no icon is chosen.
	 *
	 * @param mixed $icon
	 */
	public static function icon_html( $icon, array $attributes = array( 'aria-hidden' => 'true' ) ): string {
		if ( ! is_array( $icon ) || empty( $icon['value'] ) || ! class_exists( Icons_Manager::class ) ) {
			return '';
		}
		ob_start();
		Icons_Manager::render_icon( $icon, $attributes );
		return (string) ob_get_clean();
	}

	/**
	 * Color of the hairlines a widget draws, exposed as --kla-rule-color on $selector.
	 */
	protected function add_rule_color_control( string $selector, string $label = '' ): void {
		$this->add_control(
			'rule_color',
			array(
				'label'     => '' !== $label ? $label : esc_html__( 'Line color', 'karyalokart-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( $selector => '--kla-rule-color: {{VALUE}};' ),
			)
		);
	}
}
