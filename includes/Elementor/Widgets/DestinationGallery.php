<?php
namespace Karyalokart\Addons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Karyalokart\Addons\Elementor\Tour;

defined( 'ABSPATH' ) || exit;

class DestinationGallery extends Base {

	public function get_name(): string {
		return 'kla-destination-gallery';
	}

	public function get_title(): string {
		return esc_html__( 'Destination Gallery', 'karyalokart-addons' );
	}

	public function get_icon(): string {
		return 'kla-icon kla-icon-destination-gallery';
	}

	public function get_keywords(): array {
		return array( 'gallery', 'photos', 'images', 'destination', 'lightbox', 'karyalokart' );
	}

	public function get_style_depends(): array {
		return array( 'kla-destination-gallery' );
	}

	public function get_script_depends(): array {
		return array( 'kla-destination-gallery' );
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'section_images',
			array(
				'label' => esc_html__( 'Images', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'images',
			array(
				'label'       => esc_html__( 'Images', 'karyalokart-addons' ),
				'type'        => Controls_Manager::GALLERY,
				'default'     => array(),
				'description' => esc_html__( 'Alt text and captions come from each image in the Media Library. Edit them there so they stay the same wherever the image is used.', 'karyalokart-addons' ),
			)
		);

		$this->add_control(
			'show_captions',
			array(
				'label'        => esc_html__( 'Show captions', 'karyalokart-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'description'  => esc_html__( 'Only images that have a caption show one.', 'karyalokart-addons' ),
			)
		);

		$this->add_control(
			'link_to',
			array(
				'label'   => esc_html__( 'When an image is selected', 'karyalokart-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'lightbox',
				'options' => array(
					'lightbox' => esc_html__( 'Open a larger view on this page', 'karyalokart-addons' ),
					'file'     => esc_html__( 'Open the image file', 'karyalokart-addons' ),
					'none'     => esc_html__( 'Do nothing (images are not links)', 'karyalokart-addons' ),
				),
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
			'layout',
			array(
				'label'   => esc_html__( 'Arrangement', 'karyalokart-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'uniform',
				'options' => array(
					'uniform' => esc_html__( 'Even grid', 'karyalokart-addons' ),
					'lead'    => esc_html__( 'First image across the full width', 'karyalokart-addons' ),
				),
			)
		);

		$this->add_responsive_control(
			'columns',
			array(
				'label'          => esc_html__( 'Columns', 'karyalokart-addons' ),
				'type'           => Controls_Manager::SELECT,
				'options'        => array(
					'1' => '1',
					'2' => '2',
					'3' => '3',
					'4' => '4',
					'5' => '5',
				),
				'default'        => '3',
				'tablet_default' => '2',
				'mobile_default' => '1',
				'selectors'      => array( '{{WRAPPER}} .kla-gallery' => '--kla-columns: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'image_size',
			array(
				'label'   => esc_html__( 'Image resolution in the grid', 'karyalokart-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'large',
				'options' => Tour::image_size_options(),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_images',
			array(
				'label' => esc_html__( 'Images', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'column_gap',
			array(
				'label'      => esc_html__( 'Column gap', 'karyalokart-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array( '{{WRAPPER}} .kla-gallery' => 'column-gap: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'row_gap',
			array(
				'label'      => esc_html__( 'Row gap', 'karyalokart-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array( '{{WRAPPER}} .kla-gallery' => 'row-gap: {{SIZE}}{{UNIT}};' ),
			)
		);

		$ratios = array(
			'4 / 3'  => '4:3',
			'3 / 2'  => '3:2',
			'1 / 1'  => '1:1',
			'4 / 5'  => '4:5',
			'16 / 9' => '16:9',
			'21 / 9' => '21:9',
			'auto'   => esc_html__( 'Original', 'karyalokart-addons' ),
		);

		$this->add_responsive_control(
			'ratio',
			array(
				'label'     => esc_html__( 'Aspect ratio', 'karyalokart-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '4 / 3',
				'options'   => $ratios,
				'selectors' => array( '{{WRAPPER}} .kla-gallery__frame' => 'aspect-ratio: {{VALUE}};' ),
			)
		);

		$this->add_responsive_control(
			'lead_ratio',
			array(
				'label'     => esc_html__( 'First image aspect ratio', 'karyalokart-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '21 / 9',
				'options'   => $ratios,
				'selectors' => array( '{{WRAPPER}} .kla-gallery--lead > .kla-gallery__item:first-child .kla-gallery__frame' => 'aspect-ratio: {{VALUE}};' ),
				'condition' => array( 'layout' => 'lead' ),
			)
		);

		$this->add_control(
			'fit',
			array(
				'label'     => esc_html__( 'Image fit', 'karyalokart-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'cover',
				'options'   => array(
					'cover'   => esc_html__( 'Fill and crop', 'karyalokart-addons' ),
					'contain' => esc_html__( 'Show whole image', 'karyalokart-addons' ),
				),
				'selectors' => array( '{{WRAPPER}} .kla-gallery__frame img' => 'object-fit: {{VALUE}};' ),
			)
		);

		$this->add_responsive_control(
			'radius',
			array(
				'label'      => esc_html__( 'Corner radius', 'karyalokart-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em' ),
				'selectors'  => array( '{{WRAPPER}} .kla-gallery__frame' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_captions',
			array(
				'label'     => esc_html__( 'Captions', 'karyalokart-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array( 'show_captions' => 'yes' ),
			)
		);

		$this->add_control(
			'caption_color',
			array(
				'label'     => esc_html__( 'Color', 'karyalokart-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .kla-gallery__caption' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'caption_typography',
				'selector' => '{{WRAPPER}} .kla-gallery__caption',
			)
		);

		$this->add_responsive_control(
			'caption_spacing',
			array(
				'label'      => esc_html__( 'Space above caption', 'karyalokart-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array( '{{WRAPPER}} .kla-gallery__caption' => 'margin-top: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$s      = $this->get_settings_for_display();
		$images = array();
		foreach ( is_array( $s['images'] ?? null ) ? $s['images'] : array() as $image ) {
			$id = isset( $image['id'] ) ? absint( $image['id'] ) : 0;
			if ( $id && wp_attachment_is_image( $id ) ) {
				$images[] = $id;
			}
		}

		if ( ! $images ) {
			self::editor_hint( __( 'Destination Gallery: choose images from the Media Library in the Content tab. Nothing is shown on the live page until you do.', 'karyalokart-addons' ) );
			return;
		}

		$link_to  = in_array( $s['link_to'] ?? '', array( 'lightbox', 'file', 'none' ), true ) ? $s['link_to'] : 'lightbox';
		$size     = is_string( $s['image_size'] ?? null ) ? $s['image_size'] : 'large';
		$captions = 'yes' === ( $s['show_captions'] ?? '' );
		$lead     = 'lead' === ( $s['layout'] ?? '' ) && count( $images ) > 1;

		$attrs = array( 'class' => 'kla-gallery' . ( $lead ? ' kla-gallery--lead' : '' ) );
		if ( 'lightbox' === $link_to ) {
			$attrs['data-kla-lightbox'] = wp_json_encode(
				array(
					'dialog'  => __( 'Image viewer', 'karyalokart-addons' ),
					'close'   => __( 'Close', 'karyalokart-addons' ),
					'prev'    => __( 'Previous', 'karyalokart-addons' ),
					'next'    => __( 'Next', 'karyalokart-addons' ),
					/* translators: 1: current image number, 2: total number of images */
					'counter' => __( 'Image %1$s of %2$s', 'karyalokart-addons' ),
					'loading' => __( 'Loading image...', 'karyalokart-addons' ),
					'error'   => __( 'This image could not be loaded. Close the viewer to return to the gallery.', 'karyalokart-addons' ),
				)
			);
		}

		echo '<ul role="list"';
		foreach ( $attrs as $name => $value ) {
			printf( ' %s="%s"', esc_attr( $name ), esc_attr( $value ) );
		}
		echo '>';

		foreach ( $images as $index => $id ) {
			$alt     = trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) );
			$caption = $captions ? trim( (string) wp_get_attachment_caption( $id ) ) : '';
			$img     = wp_get_attachment_image(
				$id,
				$size,
				false,
				array(
					'alt'     => $alt,
					'loading' => ( $lead && 0 === $index ) ? 'eager' : 'lazy',
				)
			);
			if ( ! $img ) {
				continue;
			}

			echo '<li class="kla-gallery__item"><figure class="kla-gallery__figure">';

			if ( 'none' === $link_to ) {
				printf( '<div class="kla-gallery__frame">%s</div>', $img ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image() output.
			} else {
				$full = wp_get_attachment_image_url( $id, 'full' );
				if ( '' !== $alt ) {
					$name = __( 'View larger', 'karyalokart-addons' );
				} else {
					/* translators: %d: image position in the gallery */
					$name = sprintf( __( 'View image %d larger', 'karyalokart-addons' ), $index + 1 );
				}
				printf(
					'<a class="kla-gallery__frame kla-gallery__link" href="%1$s" data-elementor-open-lightbox="no" data-kla-alt="%2$s" data-kla-caption="%3$s">%4$s<span class="kla-sr-only">%5$s</span></a>',
					esc_url( $full ? $full : '' ),
					esc_attr( $alt ),
					esc_attr( trim( (string) wp_get_attachment_caption( $id ) ) ),
					$img, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image() output.
					esc_html( ( '' !== $alt ? ', ' : '' ) . $name )
				);
			}

			if ( '' !== $caption ) {
				printf( '<figcaption class="kla-gallery__caption">%s</figcaption>', esc_html( $caption ) );
			}

			echo '</figure></li>';
		}

		echo '</ul>';
	}
}
