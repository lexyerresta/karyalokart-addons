<?php
namespace Karyalokart\Addons\Elementor;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Karyalokart\Addons\Elementor\Widgets\Base;

defined( 'ABSPATH' ) || exit;

/**
 * Fields, style controls and markup shared by Tour Card (one tour) and Tour Grid (repeater of tours).
 */
final class Tour {

	/**
	 * Content fields for one tour, usable on a widget or on a Repeater.
	 *
	 * @return array<string, array>
	 */
	public static function fields(): array {
		return array(
			'image'          => array(
				'label'   => esc_html__( 'Image', 'karyalokart-addons' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => array( 'url' => '' ),
				'dynamic' => array( 'active' => true ),
			),
			'image_alt'      => array(
				'label'       => esc_html__( 'Image alternative text', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXT,
				'description' => esc_html__( 'Describe the photo for people who cannot see it. Leave empty to use the alt text from the Media Library.', 'karyalokart-addons' ),
			),
			'title'          => array(
				'label'       => esc_html__( 'Tour title', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
			),
			'location'       => array(
				'label'   => esc_html__( 'Destination or location', 'karyalokart-addons' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic' => array( 'active' => true ),
			),
			'duration'       => array(
				'label'       => esc_html__( 'Duration', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'e.g. 5 days, 4 nights', 'karyalokart-addons' ),
				'dynamic'     => array( 'active' => true ),
			),
			'label'          => array(
				'label'       => esc_html__( 'Label (optional)', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXT,
				'description' => esc_html__( 'A short fact shown above the title, such as the trip style. Leave empty to hide it.', 'karyalokart-addons' ),
			),
			'description'    => array(
				'label'   => esc_html__( 'Short description', 'karyalokart-addons' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 4,
				'dynamic' => array( 'active' => true ),
			),
			'price_prefix'   => array(
				'label'   => esc_html__( 'Price prefix', 'karyalokart-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'From', 'karyalokart-addons' ),
			),
			'price'          => array(
				'label'       => esc_html__( 'Starting price', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXT,
				'description' => esc_html__( 'Type the number as you want it shown, with your own thousands separator.', 'karyalokart-addons' ),
				'dynamic'     => array( 'active' => true ),
			),
			'currency'       => array(
				'label'       => esc_html__( 'Currency symbol or code', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'e.g. IDR', 'karyalokart-addons' ),
			),
			'currency_place' => array(
				'label'   => esc_html__( 'Currency position', 'karyalokart-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'before',
				'options' => array(
					'before' => esc_html__( 'Before the price', 'karyalokart-addons' ),
					'after'  => esc_html__( 'After the price', 'karyalokart-addons' ),
				),
			),
			'original_price' => array(
				'label'       => esc_html__( 'Original price (optional)', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXT,
				'description' => esc_html__( 'Shown struck through next to the price. Only use it for a real, previous price.', 'karyalokart-addons' ),
			),
			'cta_label'      => array(
				'label'   => esc_html__( 'Button text', 'karyalokart-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'View tour', 'karyalokart-addons' ),
			),
			'cta_link'       => array(
				'label'       => esc_html__( 'Button link', 'karyalokart-addons' ),
				'type'        => Controls_Manager::URL,
				'placeholder' => 'https://',
				'options'     => array( 'url', 'is_external', 'nofollow' ),
				'default'     => array(
					'url'         => '',
					'is_external' => false,
					'nofollow'    => false,
				),
				'dynamic'     => array( 'active' => true ),
				'description' => esc_html__( 'The button is hidden until a valid link is set.', 'karyalokart-addons' ),
			),
		);
	}

	public static function is_empty( array $tour ): bool {
		foreach ( array( 'title', 'location', 'duration', 'description', 'price' ) as $key ) {
			if ( '' !== Base::text( $tour[ $key ] ?? '' ) ) {
				return false;
			}
		}
		return empty( $tour['image']['url'] );
	}

	public static function image_size_options(): array {
		$options = array();
		foreach ( get_intermediate_image_sizes() as $size ) {
			$options[ $size ] = $size;
		}
		$options['full'] = esc_html__( 'Full size', 'karyalokart-addons' );
		return $options;
	}

	/**
	 * @param \Elementor\Widget_Base $widget
	 */
	public static function register_layout_controls( $widget ): void {
		$widget->add_control(
			'layout',
			array(
				'label'       => esc_html__( 'Card layout', 'karyalokart-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'stacked',
				'options'     => array(
					'stacked' => esc_html__( 'Image above text', 'karyalokart-addons' ),
					'side'    => esc_html__( 'Image beside text', 'karyalokart-addons' ),
				),
				'description' => esc_html__( 'The image moves above the text when the card is too narrow to keep the text at least 320px wide.', 'karyalokart-addons' ),
			)
		);

		$widget->add_control(
			'title_tag',
			array(
				'label'   => esc_html__( 'Title HTML tag', 'karyalokart-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h3',
				'options' => array_combine( Base::TITLE_TAGS, Base::TITLE_TAGS ),
			)
		);

		$widget->add_control(
			'image_size',
			array(
				'label'   => esc_html__( 'Image resolution', 'karyalokart-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'large',
				'options' => self::image_size_options(),
			)
		);
	}

	/**
	 * @param \Elementor\Widget_Base $widget
	 */
	public static function register_style_controls( $widget ): void {
		$card  = '{{WRAPPER}} .kla-tour-card';
		$media = '{{WRAPPER}} .kla-tour-card__media';

		$widget->start_controls_section(
			'section_style_image',
			array(
				'label' => esc_html__( 'Image', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$widget->add_responsive_control(
			'image_ratio',
			array(
				'label'     => esc_html__( 'Aspect ratio', 'karyalokart-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '3 / 2',
				'options'   => array(
					'3 / 2'  => '3:2',
					'4 / 3'  => '4:3',
					'1 / 1'  => '1:1',
					'4 / 5'  => '4:5',
					'16 / 9' => '16:9',
					'auto'   => esc_html__( 'Original', 'karyalokart-addons' ),
				),
				'selectors' => array( $media => 'aspect-ratio: {{VALUE}};' ),
			)
		);

		$widget->add_responsive_control(
			'image_side_width',
			array(
				'label'      => esc_html__( 'Image width (beside text)', 'karyalokart-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( '%' ),
				'range'      => array(
					'%' => array(
						'min' => 25,
						'max' => 70,
					),
				),
				'selectors'  => array( $card => '--kla-side-media: {{SIZE}}%;' ),
				'condition'  => array( 'layout' => 'side' ),
			)
		);

		$widget->add_control(
			'image_fit',
			array(
				'label'     => esc_html__( 'Image fit', 'karyalokart-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'cover',
				'options'   => array(
					'cover'   => esc_html__( 'Fill and crop', 'karyalokart-addons' ),
					'contain' => esc_html__( 'Show whole image', 'karyalokart-addons' ),
				),
				'selectors' => array( $media . ' img' => 'object-fit: {{VALUE}};' ),
			)
		);

		$widget->add_responsive_control(
			'image_radius',
			array(
				'label'      => esc_html__( 'Corner radius', 'karyalokart-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em' ),
				'selectors'  => array( $media => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
			)
		);

		$widget->add_responsive_control(
			'image_gap',
			array(
				'label'      => esc_html__( 'Space between image and text', 'karyalokart-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array( $card => '--kla-media-gap: {{SIZE}}{{UNIT}};' ),
			)
		);

		$widget->end_controls_section();

		$widget->start_controls_section(
			'section_style_card',
			array(
				'label' => esc_html__( 'Card', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$widget->add_responsive_control(
			'content_align',
			array(
				'label'     => esc_html__( 'Text alignment', 'karyalokart-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'start'  => array(
						'title' => esc_html__( 'Start', 'karyalokart-addons' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center' => array(
						'title' => esc_html__( 'Center', 'karyalokart-addons' ),
						'icon'  => 'eicon-text-align-center',
					),
					'end'    => array(
						'title' => esc_html__( 'End', 'karyalokart-addons' ),
						'icon'  => 'eicon-text-align-right',
					),
				),
				'selectors_dictionary' => array(
					'start'  => '--kla-align: start; --kla-justify: space-between;',
					'center' => '--kla-align: center; --kla-justify: center;',
					'end'    => '--kla-align: end; --kla-justify: space-between;',
				),
				'selectors' => array( $card => '{{VALUE}}' ),
			)
		);

		$widget->add_control(
			'card_background',
			array(
				'label'     => esc_html__( 'Background color', 'karyalokart-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( $card => 'background-color: {{VALUE}};' ),
			)
		);

		$widget->add_responsive_control(
			'card_padding',
			array(
				'label'      => esc_html__( 'Text padding', 'karyalokart-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array( '{{WRAPPER}} .kla-tour-card__body' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
			)
		);

		$widget->add_responsive_control(
			'card_spacing',
			array(
				'label'      => esc_html__( 'Space between text items', 'karyalokart-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array( $card => '--kla-stack: {{SIZE}}{{UNIT}};' ),
			)
		);

		$widget->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'card_border',
				'selector' => $card,
			)
		);

		$widget->add_responsive_control(
			'card_radius',
			array(
				'label'      => esc_html__( 'Card corner radius', 'karyalokart-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em' ),
				'selectors'  => array( $card => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; overflow: hidden;' ),
			)
		);

		$widget->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'card_shadow',
				'selector' => $card,
			)
		);

		$widget->add_control(
			'ledger_line',
			array(
				'label'        => esc_html__( 'Line above price', 'karyalokart-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'separator'    => 'before',
			)
		);

		$widget->add_control(
			'ledger_color',
			array(
				'label'     => esc_html__( 'Line color', 'karyalokart-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( $card => '--kla-rule-color: {{VALUE}};' ),
				'condition' => array( 'ledger_line' => 'yes' ),
			)
		);

		$widget->end_controls_section();

		$widget->start_controls_section(
			'section_style_text',
			array(
				'label' => esc_html__( 'Text', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$parts = array(
			'label'       => array( esc_html__( 'Label', 'karyalokart-addons' ), '.kla-tour-card__label' ),
			'meta'        => array( esc_html__( 'Location and duration', 'karyalokart-addons' ), '.kla-tour-card__meta' ),
			'title'       => array( esc_html__( 'Title', 'karyalokart-addons' ), '.kla-tour-card__title' ),
			'description' => array( esc_html__( 'Description', 'karyalokart-addons' ), '.kla-tour-card__description' ),
			'price'       => array( esc_html__( 'Price', 'karyalokart-addons' ), '.kla-price__amount' ),
			'price_extra' => array( esc_html__( 'Price prefix and original price', 'karyalokart-addons' ), '.kla-price__prefix, {{WRAPPER}} .kla-price__original' ),
		);

		$first = true;
		foreach ( $parts as $key => $part ) {
			$widget->add_control(
				'heading_' . $key,
				array(
					'label'     => $part[0],
					'type'      => Controls_Manager::HEADING,
					'separator' => $first ? 'none' : 'before',
				)
			);
			$widget->add_control(
				$key . '_color',
				array(
					'label'     => esc_html__( 'Color', 'karyalokart-addons' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => array( '{{WRAPPER}} ' . $part[1] => 'color: {{VALUE}};' ),
				)
			);
			$widget->add_group_control(
				Group_Control_Typography::get_type(),
				array(
					'name'     => $key . '_typography',
					'selector' => '{{WRAPPER}} ' . $part[1],
				)
			);
			$first = false;
		}

		$widget->end_controls_section();

		Button::register_style_controls( $widget, 'cta' );
	}

	/**
	 * @param array $tour Values from fields().
	 * @param array $opts layout, title_tag, image_size, ledger_line, extra_class.
	 */
	public static function render( array $tour, array $opts ): void {
		$title       = Base::text( $tour['title'] ?? '' );
		$location    = Base::text( $tour['location'] ?? '' );
		$duration    = Base::text( $tour['duration'] ?? '' );
		$label       = Base::text( $tour['label'] ?? '' );
		$description = Base::text( $tour['description'] ?? '' );
		$price       = Base::text( $tour['price'] ?? '' );
		$original    = Base::text( $tour['original_price'] ?? '' );
		$cta_label   = Base::text( $tour['cta_label'] ?? '' );
		$link        = Base::link( $tour['cta_link'] ?? null );
		$tag         = Base::title_tag( $opts['title_tag'] ?? 'h3' );

		$classes = array( 'kla-tour-card', 'kla-tour-card--' . ( 'side' === ( $opts['layout'] ?? '' ) ? 'side' : 'stacked' ) );
		if ( 'yes' === ( $opts['ledger_line'] ?? 'yes' ) ) {
			$classes[] = 'kla-tour-card--ruled';
		}
		if ( ! empty( $opts['extra_class'] ) ) {
			$classes[] = $opts['extra_class'];
		}

		$image_html = Base::image_html( $tour['image'] ?? null, $tour['image_alt'] ?? '', $opts['image_size'] ?? 'large' );
		$has_cta    = $link && '' !== $cta_label;
		?>
		<article class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>">
			<div class="kla-tour-card__inner">
				<?php if ( '' !== $image_html ) : ?>
					<div class="kla-tour-card__media"><?php echo $image_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built by wp_get_attachment_image() or escaped in Base::image_html(). ?></div>
				<?php endif; ?>
				<div class="kla-tour-card__body">
					<?php if ( '' !== $label ) : ?>
						<p class="kla-tour-card__label"><?php echo esc_html( $label ); ?></p>
					<?php endif; ?>

					<?php if ( '' !== $location || '' !== $duration ) : ?>
						<p class="kla-tour-card__meta">
							<?php if ( '' !== $location ) : ?>
								<span><?php echo esc_html( $location ); ?></span>
							<?php endif; ?>
							<?php if ( '' !== $location && '' !== $duration ) : ?>
								<span class="kla-tour-card__dot" aria-hidden="true">&middot;</span>
							<?php endif; ?>
							<?php if ( '' !== $duration ) : ?>
								<span><?php echo esc_html( $duration ); ?></span>
							<?php endif; ?>
						</p>
					<?php endif; ?>

					<?php if ( '' !== $title ) : ?>
						<<?php echo esc_html( $tag ); ?> class="kla-tour-card__title"><?php echo esc_html( $title ); ?></<?php echo esc_html( $tag ); ?>>
					<?php endif; ?>

					<?php if ( '' !== $description ) : ?>
						<p class="kla-tour-card__description"><?php echo nl2br( esc_html( $description ) ); ?></p>
					<?php endif; ?>

					<?php if ( '' !== $price || $has_cta ) : ?>
						<div class="kla-tour-card__footer">
							<?php
							if ( '' !== $price ) {
								Price::render(
									array(
										'prefix'   => $tour['price_prefix'] ?? '',
										'amount'   => $price,
										'currency' => $tour['currency'] ?? '',
										'place'    => $tour['currency_place'] ?? 'before',
										'original' => $original,
									)
								);
							}
							?>
							<?php if ( $has_cta ) : ?>
								<a class="kla-button kla-tour-card__cta"<?php echo $link['attrs']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in Base::link(). ?>>
									<?php echo esc_html( $cta_label ); ?>
									<?php if ( '' !== $title ) : ?>
										<span class="kla-sr-only">: <?php echo esc_html( $title ); ?></span>
									<?php endif; ?>
									<?php
									if ( $link['new_tab'] ) {
										echo Base::new_tab_note(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in Base::new_tab_note().
									}
									?>
								</a>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</article>
		<?php
	}
}
