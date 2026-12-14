<?php
namespace Karyalokart\Addons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Karyalokart\Addons\Elementor\Tour;

defined( 'ABSPATH' ) || exit;

class TourCard extends Base {

	public function get_name(): string {
		return 'kla-tour-card';
	}

	public function get_title(): string {
		return esc_html__( 'Tour Card', 'karyalokart-addons' );
	}

	public function get_icon(): string {
		return 'kla-icon kla-icon-tour-card';
	}

	public function get_keywords(): array {
		return array( 'tour', 'travel', 'trip', 'package', 'card', 'karyalokart' );
	}

	public function get_style_depends(): array {
		return array( 'kla-tour-card' );
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'section_tour',
			array(
				'label' => esc_html__( 'Tour', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		foreach ( Tour::fields() as $name => $args ) {
			$this->add_control( $name, $args );
		}

		$this->end_controls_section();

		$this->start_controls_section(
			'section_layout',
			array(
				'label' => esc_html__( 'Layout', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		Tour::register_layout_controls( $this );

		$this->end_controls_section();

		Tour::register_style_controls( $this );
	}

	protected function render(): void {
		$s = $this->get_settings_for_display();

		if ( Tour::is_empty( $s ) ) {
			self::editor_hint( __( 'Tour Card: add a title, image or price in the Content tab. Nothing is shown on the live page until you do.', 'karyalokart-addons' ) );
			return;
		}

		Tour::render(
			$s,
			array(
				'layout'      => $s['layout'] ?? 'stacked',
				'title_tag'   => $s['title_tag'] ?? 'h3',
				'image_size'  => $s['image_size'] ?? 'large',
				'ledger_line' => $s['ledger_line'] ?? 'yes',
			)
		);
	}
}
