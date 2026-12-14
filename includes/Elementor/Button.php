<?php
namespace Karyalokart\Addons\Elementor;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;

defined( 'ABSPATH' ) || exit;

final class Button {

	/**
	 * @param \Elementor\Widget_Base $widget
	 * @param string                 $prefix  Control id prefix, unique per widget.
	 * @param array                  $section Extra start_controls_section args (label, condition).
	 */
	public static function register_style_controls( $widget, string $prefix, array $section = array() ): void {
		$button = '{{WRAPPER}} .kla-button';

		$widget->start_controls_section(
			'section_style_' . $prefix . '_button',
			array_merge(
				array(
					'label' => esc_html__( 'Button', 'karyalokart-addons' ),
					'tab'   => Controls_Manager::TAB_STYLE,
				),
				$section
			)
		);

		$widget->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => $prefix . '_typography',
				'selector' => $button,
			)
		);

		$widget->add_responsive_control(
			$prefix . '_padding',
			array(
				'label'      => esc_html__( 'Padding', 'karyalokart-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array( $button => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
			)
		);

		$widget->add_control(
			$prefix . '_border_width',
			array(
				'label'      => esc_html__( 'Border width', 'karyalokart-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 6,
					),
				),
				'selectors'  => array( $button => 'border-width: {{SIZE}}{{UNIT}};' ),
			)
		);

		$widget->add_responsive_control(
			$prefix . '_radius',
			array(
				'label'      => esc_html__( 'Corner radius', 'karyalokart-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array( $button => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
			)
		);

		$widget->start_controls_tabs( $prefix . '_tabs' );

		foreach ( array(
			'normal' => array( esc_html__( 'Normal', 'karyalokart-addons' ), '' ),
			'hover'  => array( esc_html__( 'Hover and focus', 'karyalokart-addons' ), '-hover' ),
		) as $state => $def ) {
			$widget->start_controls_tab( $prefix . '_tab_' . $state, array( 'label' => $def[0] ) );

			foreach ( array(
				'color'        => array( esc_html__( 'Text color', 'karyalokart-addons' ), '--kla-btn-text' ),
				'background'   => array( esc_html__( 'Background color', 'karyalokart-addons' ), '--kla-btn-bg' ),
				'border_color' => array( esc_html__( 'Border color', 'karyalokart-addons' ), '--kla-btn-border' ),
			) as $key => $prop ) {
				$widget->add_control(
					$prefix . '_' . $key . '_' . $state,
					array(
						'label'     => $prop[0],
						'type'      => Controls_Manager::COLOR,
						'selectors' => array( '{{WRAPPER}}' => $prop[1] . $def[1] . ': {{VALUE}};' ),
					)
				);
			}

			$widget->end_controls_tab();
		}

		$widget->end_controls_tabs();

		$widget->end_controls_section();
	}
}
