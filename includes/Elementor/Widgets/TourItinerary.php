<?php
namespace Karyalokart\Addons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

/**
 * Activities are a single text field per day: nested repeaters are not used (see readme, Known limitations).
 */
class TourItinerary extends Base {

	public function get_name(): string {
		return 'kla-tour-itinerary';
	}

	public function get_title(): string {
		return esc_html__( 'Tour Itinerary', 'karyalokart-addons' );
	}

	public function get_icon(): string {
		return 'kla-icon kla-icon-tour-itinerary';
	}

	public function get_keywords(): array {
		return array( 'itinerary', 'days', 'schedule', 'timeline', 'trip', 'tour', 'karyalokart' );
	}

	public function get_style_depends(): array {
		return array( 'kla-tour-itinerary' );
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'section_days',
			array(
				'label' => esc_html__( 'Days', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'day_label',
			array(
				'label'       => esc_html__( 'Day label', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXT,
				'description' => esc_html__( 'Leave empty to number the days automatically (Day 1, Day 2...).', 'karyalokart-addons' ),
			)
		);
		$repeater->add_control(
			'day_title',
			array(
				'label'       => esc_html__( 'Day title', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
			)
		);
		$repeater->add_control(
			'location',
			array(
				'label'   => esc_html__( 'Location', 'karyalokart-addons' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic' => array( 'active' => true ),
			)
		);
		$repeater->add_control(
			'summary',
			array(
				'label'       => esc_html__( 'Time or activity summary', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'placeholder' => esc_html__( 'e.g. Morning hike, afternoon free', 'karyalokart-addons' ),
			)
		);
		$repeater->add_control(
			'description',
			array(
				'label'   => esc_html__( 'Description', 'karyalokart-addons' ),
				'type'    => Controls_Manager::WYSIWYG,
				'dynamic' => array( 'active' => true ),
			)
		);
		$repeater->add_control(
			'image',
			array(
				'label'   => esc_html__( 'Image (optional)', 'karyalokart-addons' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => array( 'url' => '' ),
			)
		);
		$repeater->add_control(
			'image_alt',
			array(
				'label'       => esc_html__( 'Image alternative text', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXT,
				'description' => esc_html__( 'Leave empty to use the alt text from the Media Library.', 'karyalokart-addons' ),
			)
		);

		$this->add_control(
			'days',
			array(
				'label'       => esc_html__( 'Days', 'karyalokart-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array( array() ),
				'title_field' => '{{{ day_title || day_label || "' . esc_js( __( 'Untitled day', 'karyalokart-addons' ) ) . '" }}}',
				'description' => esc_html__( 'Days appear in the order of this list. Drag to reorder.', 'karyalokart-addons' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_layout',
			array(
				'label' => esc_html__( 'Layout', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'presentation',
			array(
				'label'   => esc_html__( 'Presentation', 'karyalokart-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'timeline',
				'options' => array(
					'timeline'  => esc_html__( 'Vertical timeline', 'karyalokart-addons' ),
					'stacked'   => esc_html__( 'Stacked day sections', 'karyalokart-addons' ),
					'accordion' => esc_html__( 'Accordion (days open and close)', 'karyalokart-addons' ),
				),
			)
		);

		$this->add_control(
			'open_first',
			array(
				'label'        => esc_html__( 'Open the first day', 'karyalokart-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'condition'    => array( 'presentation' => 'accordion' ),
			)
		);

		$this->add_control(
			'title_tag',
			array(
				'label'     => esc_html__( 'Day title HTML tag', 'karyalokart-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'h3',
				'options'   => array_combine( self::TITLE_TAGS, self::TITLE_TAGS ),
				'condition' => array( 'presentation!' => 'accordion' ),
			)
		);

		$this->add_control(
			'image_size',
			array(
				'label'   => esc_html__( 'Image resolution', 'karyalokart-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'medium_large',
				'options' => \Karyalokart\Addons\Elementor\Tour::image_size_options(),
			)
		);

		$this->end_controls_section();

		$this->register_style_controls();
	}

	private function register_style_controls(): void {
		$this->start_controls_section(
			'section_style_layout',
			array(
				'label' => esc_html__( 'Days', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'day_spacing',
			array(
				'label'      => esc_html__( 'Space between days', 'karyalokart-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array( '{{WRAPPER}} .kla-itinerary' => '--kla-day-space: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'rule_color',
			array(
				'label'       => esc_html__( 'Line color', 'karyalokart-addons' ),
				'type'        => Controls_Manager::COLOR,
				'description' => esc_html__( 'The timeline spine and the lines between days.', 'karyalokart-addons' ),
				'selectors'   => array( '{{WRAPPER}} .kla-itinerary' => '--kla-rule-color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'summary_background',
			array(
				'label'     => esc_html__( 'Accordion header background', 'karyalokart-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .kla-itinerary__summary' => 'background-color: {{VALUE}};' ),
				'condition' => array( 'presentation' => 'accordion' ),
			)
		);

		$this->add_responsive_control(
			'image_ratio',
			array(
				'label'     => esc_html__( 'Image aspect ratio', 'karyalokart-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '16 / 9',
				'options'   => array(
					'16 / 9' => '16:9',
					'3 / 2'  => '3:2',
					'4 / 3'  => '4:3',
					'1 / 1'  => '1:1',
					'auto'   => esc_html__( 'Original', 'karyalokart-addons' ),
				),
				'selectors' => array( '{{WRAPPER}} .kla-itinerary__media' => 'aspect-ratio: {{VALUE}};' ),
			)
		);

		$this->add_responsive_control(
			'image_max_width',
			array(
				'label'      => esc_html__( 'Image maximum width', 'karyalokart-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array(
					'px' => array(
						'min' => 120,
						'max' => 1200,
					),
				),
				'selectors'  => array( '{{WRAPPER}} .kla-itinerary__media' => 'max-width: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_text',
			array(
				'label' => esc_html__( 'Text', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$parts = array(
			'marker'      => array( esc_html__( 'Day label', 'karyalokart-addons' ), '.kla-itinerary__marker' ),
			'title'       => array( esc_html__( 'Day title', 'karyalokart-addons' ), '.kla-itinerary__title' ),
			'meta'        => array( esc_html__( 'Location and summary', 'karyalokart-addons' ), '.kla-itinerary__meta' ),
			'description' => array( esc_html__( 'Description', 'karyalokart-addons' ), '.kla-itinerary__description' ),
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

	private static function day_is_empty( array $day ): bool {
		foreach ( array( 'day_title', 'location', 'summary', 'description' ) as $key ) {
			if ( '' !== trim( wp_strip_all_tags( self::text( $day[ $key ] ?? '' ) ) ) ) {
				return false;
			}
		}
		return empty( $day['image']['url'] );
	}

	protected function render(): void {
		$s    = $this->get_settings_for_display();
		$days = array_values(
			array_filter(
				is_array( $s['days'] ?? null ) ? $s['days'] : array(),
				static function ( $day ) {
					return is_array( $day ) && ! self::day_is_empty( $day );
				}
			)
		);

		if ( ! $days ) {
			self::editor_hint( __( 'Tour Itinerary: open a day in the Days list and add a title or description. Nothing is shown on the live page until you do.', 'karyalokart-addons' ) );
			return;
		}

		$mode = in_array( $s['presentation'] ?? '', array( 'timeline', 'stacked', 'accordion' ), true ) ? $s['presentation'] : 'timeline';
		$tag  = self::title_tag( $s['title_tag'] ?? 'h3' );
		$size = is_string( $s['image_size'] ?? null ) ? $s['image_size'] : 'medium_large';
		?>
		<ol class="kla-itinerary kla-itinerary--<?php echo esc_attr( $mode ); ?>" role="list">
			<?php
			foreach ( $days as $index => $day ) {
				$number = $index + 1;
				$custom = self::text( $day['day_label'] ?? '' );
				/* translators: %d: day number in the itinerary */
				$label = '' !== $custom ? $custom : sprintf( __( 'Day %d', 'karyalokart-addons' ), $number );

				if ( 'accordion' === $mode ) {
					$this->render_accordion_day( $day, $label, $custom, $number, $size, 0 === $index && 'yes' === ( $s['open_first'] ?? '' ) );
				} else {
					$this->render_day( $day, $label, $custom, $number, $size, $tag );
				}
			}
			?>
		</ol>
		<?php
	}

	private function render_marker( string $custom, int $number ): void {
		if ( '' !== $custom ) {
			printf( '<span class="kla-itinerary__marker kla-itinerary__marker--custom" aria-hidden="true">%s</span>', esc_html( $custom ) );
			return;
		}
		printf(
			'<span class="kla-itinerary__marker" aria-hidden="true"><span class="kla-itinerary__marker-word">%1$s</span> <span class="kla-itinerary__marker-number">%2$s</span></span>',
			esc_html__( 'Day', 'karyalokart-addons' ),
			esc_html( number_format_i18n( $number ) )
		);
	}

	private function render_meta( array $day ): void {
		$location = self::text( $day['location'] ?? '' );
		$summary  = self::text( $day['summary'] ?? '' );
		if ( '' === $location && '' === $summary ) {
			return;
		}
		echo '<p class="kla-itinerary__meta">';
		if ( '' !== $location ) {
			printf( '<span>%s</span>', esc_html( $location ) );
		}
		if ( '' !== $location && '' !== $summary ) {
			echo '<span class="kla-itinerary__dot" aria-hidden="true">&middot;</span>';
		}
		if ( '' !== $summary ) {
			printf( '<span>%s</span>', esc_html( $summary ) );
		}
		echo '</p>';
	}

	private function render_details( array $day, string $size ): void {
		$description = self::text( $day['description'] ?? '' );
		if ( '' !== trim( wp_strip_all_tags( $description ) ) ) {
			printf( '<div class="kla-itinerary__description">%s</div>', wp_kses_post( wpautop( $description ) ) );
		}
		$image = self::image_html( $day['image'] ?? null, $day['image_alt'] ?? '', $size );
		if ( '' !== $image ) {
			printf( '<div class="kla-itinerary__media">%s</div>', $image ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built by wp_get_attachment_image() or escaped in Base::image_html().
		}
	}

	private function render_day( array $day, string $label, string $custom, int $number, string $size, string $tag ): void {
		$title = self::text( $day['day_title'] ?? '' );
		?>
		<li class="kla-itinerary__day">
			<?php $this->render_marker( $custom, $number ); ?>
			<div class="kla-itinerary__content">
				<<?php echo esc_html( $tag ); ?> class="kla-itinerary__title">
					<span class="kla-sr-only"><?php echo esc_html( $label ); ?><?php echo '' !== $title ? ': ' : ''; ?></span><?php echo esc_html( $title ); ?>
				</<?php echo esc_html( $tag ); ?>>
				<?php
				$this->render_meta( $day );
				$this->render_details( $day, $size );
				?>
			</div>
		</li>
		<?php
	}

	private function render_accordion_day( array $day, string $label, string $custom, int $number, string $size, bool $open ): void {
		$title = self::text( $day['day_title'] ?? '' );
		?>
		<li class="kla-itinerary__day">
			<details class="kla-itinerary__details"<?php echo $open ? ' open' : ''; ?>>
				<summary class="kla-itinerary__summary">
					<?php $this->render_marker( $custom, $number ); ?>
					<span class="kla-itinerary__title">
						<span class="kla-sr-only"><?php echo esc_html( $label ); ?><?php echo '' !== $title ? ': ' : ''; ?></span><?php echo esc_html( $title ); ?>
					</span>
					<span class="kla-itinerary__toggle" aria-hidden="true"></span>
				</summary>
				<div class="kla-itinerary__content">
					<?php
					$this->render_meta( $day );
					$this->render_details( $day, $size );
					?>
				</div>
			</details>
		</li>
		<?php
	}
}
