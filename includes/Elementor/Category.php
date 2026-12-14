<?php
namespace Karyalokart\Addons\Elementor;

defined( 'ABSPATH' ) || exit;

final class Category {

	const SLUG = 'karyalokart';

	public static function init(): void {
		add_action( 'elementor/elements/categories_registered', array( __CLASS__, 'register' ) );
	}

	/**
	 * @param \Elementor\Elements_Manager $elements_manager
	 */
	public static function register( $elements_manager ): void {
		$elements_manager->add_category(
			self::SLUG,
			array(
				'title' => esc_html__( 'Karyalokart', 'karyalokart-addons' ),
				'icon'  => 'eicon-apps',
			)
		);
	}
}
