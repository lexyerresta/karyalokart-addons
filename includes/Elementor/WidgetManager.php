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
			'trip-facts'          => array(
				'class'   => Widgets\TripFacts::class,
				'group'   => self::GROUP_TRAVEL,
				'title'   => __( 'Trip Facts', 'karyalokart-addons' ),
				'purpose' => __( 'Key trip details such as duration, group size and pickup, shown only when filled in.', 'karyalokart-addons' ),
				'styles'  => array( 'kla-trip-facts' => 'trip-facts.css' ),
				'scripts' => array(),
			),
			'inclusions'          => array(
				'class'   => Widgets\Inclusions::class,
				'group'   => self::GROUP_TRAVEL,
				'title'   => __( 'Inclusions / Exclusions', 'karyalokart-addons' ),
				'purpose' => __( 'What the price covers and what it does not, as two marked lists.', 'karyalokart-addons' ),
				'styles'  => array( 'kla-inclusions' => 'inclusions.css' ),
				'scripts' => array(),
			),
			'best-time'           => array(
				'class'   => Widgets\BestTime::class,
				'group'   => self::GROUP_TRAVEL,
				'title'   => __( 'Best Time to Visit', 'karyalokart-addons' ),
				'purpose' => __( 'Twelve-month strip rated with patterns and text, plus notes per month.', 'karyalokart-addons' ),
				'styles'  => array( 'kla-best-time' => 'best-time.css' ),
				'scripts' => array(),
			),
			'route-stops'         => array(
				'class'   => Widgets\RouteStops::class,
				'group'   => self::GROUP_TRAVEL,
				'title'   => __( 'Route Stops', 'karyalokart-addons' ),
				'purpose' => __( 'Stops in order with travel time between them. Text only, no map.', 'karyalokart-addons' ),
				'styles'  => array( 'kla-route-stops' => 'route-stops.css' ),
				'scripts' => array(),
			),
			'departure-dates'     => array(
				'class'   => Widgets\DepartureDates::class,
				'group'   => self::GROUP_TRAVEL,
				'title'   => __( 'Departure Dates', 'karyalokart-addons' ),
				'purpose' => __( 'Dates, price and a status you type, with optional booking links. Past dates can hide themselves.', 'karyalokart-addons' ),
				'styles'  => array( 'kla-departure-dates' => 'departure-dates.css' ),
				'scripts' => array(),
			),
			'packing-checklist'   => array(
				'class'   => Widgets\PackingChecklist::class,
				'group'   => self::GROUP_TRAVEL,
				'title'   => __( 'Packing Checklist', 'karyalokart-addons' ),
				'purpose' => __( 'A list visitors can tick off in their open page. Nothing is saved or sent.', 'karyalokart-addons' ),
				'styles'  => array( 'kla-packing-checklist' => 'packing-checklist.css' ),
				'scripts' => array(),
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
			'image-comparison'    => array(
				'class'   => Widgets\ImageComparison::class,
				'group'   => self::GROUP_BUSINESS,
				'title'   => __( 'Image Comparison', 'karyalokart-addons' ),
				'purpose' => __( 'Two photos with a divider moved by mouse, touch or keyboard.', 'karyalokart-addons' ),
				'styles'  => array( 'kla-image-comparison' => 'image-comparison.css' ),
				'scripts' => array( 'kla-image-comparison' => 'image-comparison.js' ),
			),
			'faq-accordion'       => array(
				'class'   => Widgets\FAQAccordion::class,
				'group'   => self::GROUP_BUSINESS,
				'title'   => __( 'FAQ Accordion', 'karyalokart-addons' ),
				'purpose' => __( 'Questions and answers that open and close, with optional FAQ structured data.', 'karyalokart-addons' ),
				'styles'  => array( 'kla-faq-accordion' => 'faq-accordion.css' ),
				'scripts' => array(),
			),
			'testimonials'        => array(
				'class'   => Widgets\Testimonials::class,
				'group'   => self::GROUP_BUSINESS,
				'title'   => __( 'Testimonials', 'karyalokart-addons' ),
				'purpose' => __( 'Customer quotes with name, trip or product, photo and an optional star rating.', 'karyalokart-addons' ),
				'styles'  => array( 'kla-testimonials' => 'testimonials.css' ),
				'scripts' => array(),
			),
			'countdown'           => array(
				'class'   => Widgets\Countdown::class,
				'group'   => self::GROUP_BUSINESS,
				'title'   => __( 'Countdown', 'karyalokart-addons' ),
				'purpose' => __( 'Days, hours, minutes and seconds to a promo end or departure, in the site time zone.', 'karyalokart-addons' ),
				'styles'  => array( 'kla-countdown' => 'countdown.css' ),
				'scripts' => array( 'kla-countdown' => 'countdown.js' ),
			),
			'team-cards'          => array(
				'class'   => Widgets\TeamCards::class,
				'group'   => self::GROUP_BUSINESS,
				'title'   => __( 'Team Cards', 'karyalokart-addons' ),
				'purpose' => __( 'Guides or staff with photo, role, a short bio and one contact link.', 'karyalokart-addons' ),
				'styles'  => array( 'kla-team-cards' => 'team-cards.css' ),
				'scripts' => array(),
			),
			'process-steps'       => array(
				'class'   => Widgets\ProcessSteps::class,
				'group'   => self::GROUP_BUSINESS,
				'title'   => __( 'Process Steps', 'karyalokart-addons' ),
				'purpose' => __( 'How to book or order, as numbered steps in a row or a column, with optional icons.', 'karyalokart-addons' ),
				'styles'  => array( 'kla-process-steps' => 'process-steps.css' ),
				'scripts' => array(),
			),
			'opening-hours'       => array(
				'class'   => Widgets\OpeningHours::class,
				'group'   => self::GROUP_BUSINESS,
				'title'   => __( 'Opening Hours', 'karyalokart-addons' ),
				'purpose' => __( 'Hours per weekday with an "Open now" status worked out in the site time zone.', 'karyalokart-addons' ),
				'styles'  => array( 'kla-opening-hours' => 'opening-hours.css' ),
				'scripts' => array( 'kla-opening-hours' => 'opening-hours.js' ),
			),
			'feature-grid'        => array(
				'class'   => Widgets\FeatureGrid::class,
				'group'   => self::GROUP_BUSINESS,
				'title'   => __( 'Feature Grid', 'karyalokart-addons' ),
				'purpose' => __( 'Reasons to choose you: icon, title and text in a grid. Works with the Karyalokart icons.', 'karyalokart-addons' ),
				'styles'  => array( 'kla-feature-grid' => 'feature-grid.css' ),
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
