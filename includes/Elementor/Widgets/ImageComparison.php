<?php
namespace Karyalokart\Addons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Image_Size;

defined( 'ABSPATH' ) || exit;

/**
 * Two photos of the same view with a divider. A native range input does the work, so mouse,
 * touch and keyboard all move it. Without the script both photos are shown one after the other.
 */
class ImageComparison extends Base {

	public function get_name(): string {
		return 'kla-image-comparison';
	}

	public function get_title(): string {
		return esc_html__( 'Image Comparison', 'karyalokart-addons' );
	}

	public function get_icon(): string {
		return 'kla-icon kla-icon-image-comparison';
	}

	public function get_keywords(): array {
		return array( 'before', 'after', 'compare', 'comparison', 'slider', 'image', 'karyalokart' );
	}

	public function get_style_depends(): array {
		return array( 'kla-image-comparison' );
	}

	public function get_script_depends(): array {
		return array( 'kla-image-comparison' );
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'section_images',
			array(
				'label' => esc_html__( 'Images', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		foreach ( array(
			'first'  => array( esc_html__( 'First image (left)', 'karyalokart-addons' ), esc_html__( 'Before', 'karyalokart-addons' ) ),
			'second' => array( esc_html__( 'Second image (right)', 'karyalokart-addons' ), esc_html__( 'After', 'karyalokart-addons' ) ),
		) as $key => $labels ) {
			$this->add_control(
				$key . '_image',
				array(
					'label'     => $labels[0],
					'type'      => Controls_Manager::MEDIA,
					'dynamic'   => array( 'active' => true ),
					'separator' => 'first' === $key ? 'none' : 'before',
				)
			);
			$this->add_control(
				$key . '_alt',
				array(
					'label'       => esc_html__( 'Alt text', 'karyalokart-addons' ),
					'type'        => Controls_Manager::TEXT,
					'label_block' => true,
					'description' => esc_html__( 'Leave empty to use the alt text from the Media Library.', 'karyalokart-addons' ),
				)
			);
			$this->add_control(
				$key . '_label',
				array(
					'label'       => esc_html__( 'Label on the image (optional)', 'karyalokart-addons' ),
					'type'        => Controls_Manager::TEXT,
					'default'     => $labels[1],
					'description' => esc_html__( 'Also used as the name of the slider for screen readers.', 'karyalokart-addons' ),
				)
			);
		}

		$this->add_group_control(
			Group_Control_Image_Size::get_type(),
			array(
				'name'      => 'image',
				'default'   => 'large',
				'exclude'   => array( 'custom' ),
				'separator' => 'before',
			)
		);

		$this->add_control(
			'start',
			array(
				'label'   => esc_html__( 'Divider start position (%)', 'karyalokart-addons' ),
				'type'    => Controls_Manager::SLIDER,
				'range'   => array(
					'%' => array(
						'min' => 0,
						'max' => 100,
					),
				),
				'default' => array(
					'unit' => '%',
					'size' => 50,
				),
			)
		);

		$this->add_control(
			'same_size_note',
			array(
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Use two photos with the same width and height, taken from the same spot. The frame takes the shape of the first image.', 'karyalokart-addons' ),
				'content_classes' => 'elementor-descriptor',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_divider',
			array(
				'label' => esc_html__( 'Divider', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'divider_color',
			array(
				'label'     => esc_html__( 'Divider and handle color', 'karyalokart-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .kla-compare' => '--kla-divider: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'handle_icon_color',
			array(
				'label'     => esc_html__( 'Arrow color in the handle', 'karyalokart-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .kla-compare' => '--kla-divider-ink: {{VALUE}};' ),
			)
		);

		$this->end_controls_section();

		$this->register_text_styles(
			'section_style_labels',
			array(
				'tag' => array( esc_html__( 'Labels', 'karyalokart-addons' ), '.kla-compare__label' ),
			),
			esc_html__( 'Labels', 'karyalokart-addons' )
		);
	}

	protected function render(): void {
		$s      = $this->get_settings_for_display();
		$size   = is_string( $s['image_size'] ?? null ) && '' !== $s['image_size'] ? $s['image_size'] : 'large';
		$first  = self::image_html( $s['first_image'] ?? null, $s['first_alt'] ?? '', $size, array( 'class' => 'kla-compare__img' ) );
		$second = self::image_html( $s['second_image'] ?? null, $s['second_alt'] ?? '', $size, array( 'class' => 'kla-compare__img' ) );

		if ( '' === $first || '' === $second ) {
			self::editor_hint( __( 'Image Comparison: choose both images in the Content tab. Nothing is shown on the live page until you do.', 'karyalokart-addons' ) );
			return;
		}

		$start        = isset( $s['start']['size'] ) && is_numeric( $s['start']['size'] ) ? (int) round( (float) $s['start']['size'] ) : 50;
		$start        = max( 0, min( 100, $start ) );
		$first_label  = self::text( $s['first_label'] ?? '' );
		$second_label = self::text( $s['second_label'] ?? '' );
		$range_label  = __( 'Divider between the two images', 'karyalokart-addons' );
		if ( '' !== $first_label && '' !== $second_label ) {
			/* translators: 1: label of the first image, 2: label of the second image */
			$range_label = sprintf( __( 'Divider between %1$s and %2$s', 'karyalokart-addons' ), $first_label, $second_label );
		}
		/* translators: %s: share of the frame showing the first image, such as 40% */
		$value_text = __( '%s of the first image shown', 'karyalokart-addons' );
		?>
		<figure class="kla-compare" style="--kla-pos: <?php echo esc_attr( $start ); ?>%;" data-kla-valuetext="<?php echo esc_attr( $value_text ); ?>">
			<div class="kla-compare__frame">
				<div class="kla-compare__pane kla-compare__pane--first">
					<?php echo $first; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built by wp_get_attachment_image or escaped in Base::image_html(). ?>
					<?php if ( '' !== $first_label ) : ?>
						<span class="kla-compare__label kla-compare__label--first" aria-hidden="true"><?php echo esc_html( $first_label ); ?></span>
					<?php endif; ?>
				</div>
				<div class="kla-compare__pane kla-compare__pane--second">
					<?php echo $second; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built by wp_get_attachment_image or escaped in Base::image_html(). ?>
					<?php if ( '' !== $second_label ) : ?>
						<span class="kla-compare__label kla-compare__label--second" aria-hidden="true"><?php echo esc_html( $second_label ); ?></span>
					<?php endif; ?>
				</div>
				<input class="kla-compare__range" type="range" min="0" max="100" step="1" value="<?php echo esc_attr( $start ); ?>" aria-label="<?php echo esc_attr( $range_label ); ?>" hidden>
				<span class="kla-compare__handle" aria-hidden="true"></span>
			</div>
		</figure>
		<?php
	}
}
