<?php
namespace Karyalokart\Addons\Elementor;

use Karyalokart\Addons\Admin\Settings;

defined( 'ABSPATH' ) || exit;

/**
 * Single list of widgets. Admin screen, asset registration and Elementor registration all read it.
 */
final class WidgetManager {

	const GROUP_TRAVEL   = 'travel';
	const GROUP_BUSINESS = 'business';

	public static function init(): void {
		add_action( 'elementor/widgets/register', array( __CLASS__, 'register' ) );
	}

	/**
	 * @return array<string, string> Group key => translated label.
	 */
	public static function groups(): array {
		return array(
			self::GROUP_TRAVEL   => __( 'Travel and tourism', 'karyalokart-addons' ),
			self::GROUP_BUSINESS => __( 'Business and marketing', 'karyalokart-addons' ),
		);
	}

	/**
	 * A method rather than a constant so labels are translated when read.
	 *
	 * @return array<string, array{class:string, group:string, title:string, purpose:string, styles:array, scripts:array}>
	 */
	public static function all(): array {
		return array(
			'tour-card'           => array(
				'class'   => Widgets\TourCard::class,
				'group'   => self::GROUP_TRAVEL,
				'title'   => __( 'Tour Card', 'karyalokart-addons' ),
				'purpose' => __( 'One tour with photo, destination, duration, price and a link.', 'karyalokart-addons' ),
				'styles'  => array( 'kla-tour-card' => 'tour-card.css' ),
				'scripts' => array(),
			),
			'tour-grid'           => array(
				'class'   => Widgets\TourGrid::class,
				'group'   => self::GROUP_TRAVEL,
				'title'   => __( 'Tour Grid', 'karyalokart-addons' ),
				'purpose' => __( 'A catalogue of tours you enter by hand, in a responsive grid.', 'karyalokart-addons' ),
				'styles'  => array(
					'kla-tour-card' => 'tour-card.css',
					'kla-tour-grid' => 'tour-grid.css',
				),
				'scripts' => array(),
			),
			'tour-itinerary'      => array(
				'class'   => Widgets\TourItinerary::class,
				'group'   => self::GROUP_TRAVEL,
				'title'   => __( 'Tour Itinerary', 'karyalokart-addons' ),
				'purpose' => __( 'Day-by-day trip plan as a timeline, stacked sections or accordion.', 'karyalokart-addons' ),
				'styles'  => array( 'kla-tour-itinerary' => 'tour-itinerary.css' ),
				'scripts' => array(),
			),
			'destination-gallery' => array(
				'class'   => Widgets\DestinationGallery::class,
				'group'   => self::GROUP_TRAVEL,
				'title'   => __( 'Destination Gallery', 'karyalokart-addons' ),
				'purpose' => __( 'Photo grid from your Media Library, with an optional keyboard-friendly lightbox.', 'karyalokart-addons' ),
				'styles'  => array( 'kla-destination-gallery' => 'destination-gallery.css' ),
				'scripts' => array( 'kla-destination-gallery' => 'destination-gallery.js' ),
			),
			'pricing-table'       => array(
				'class'   => Widgets\PricingTable::class,
				'group'   => self::GROUP_BUSINESS,
				'title'   => __( 'Pricing Table', 'karyalokart-addons' ),
				'purpose' => __( 'One package or plan with price and an included/not included list.', 'karyalokart-addons' ),
				'styles'  => array( 'kla-pricing-table' => 'pricing-table.css' ),
				'scripts' => array(),
			),
			'whatsapp-cta'        => array(
				'class'   => Widgets\WhatsAppCTA::class,
				'group'   => self::GROUP_BUSINESS,
				'title'   => __( 'WhatsApp CTA', 'karyalokart-addons' ),
				'purpose' => __( 'A button that opens a WhatsApp chat with your number and a pre-filled message.', 'karyalokart-addons' ),
				'styles'  => array( 'kla-whatsapp-cta' => 'whatsapp-cta.css' ),
				'scripts' => array(),
			),
		);
	}

	public static function is_enabled( string $slug ): bool {
		return ! in_array( $slug, Settings::disabled(), true );
	}

	public static function enabled(): array {
		return array_filter(
			self::all(),
			static function ( $slug ) {
				return self::is_enabled( $slug );
			},
			ARRAY_FILTER_USE_KEY
		);
	}

	/**
	 * @param \Elementor\Widgets_Manager $widgets_manager
	 */
	public static function register( $widgets_manager ): void {
		foreach ( self::enabled() as $widget ) {
			$widgets_manager->register( new $widget['class']() );
		}
	}
}
