<?php
namespace Karyalokart\Addons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

/**
 * Numbered steps of how to book or order, in a row or a column, as an ordered list. Each step can show
 * an icon instead of its number; the ordered list still gives screen readers the step number.
 */
class ProcessSteps extends Base {

	public function get_name(): string {
		return 'kla-process-steps';
	}

	public function get_title(): string {
		return esc_html__( 'Process Steps', 'karyalokart-addons' );
	}

	public function get_icon(): string {
		return 'kla-icon kla-icon-process-steps';
	}

	public function get_keywords(): array {
		return array( 'steps', 'process', 'how to', 'booking', 'order', 'timeline', 'karyalokart' );
	}

	public function get_style_depends(): array {
		return array( 'kla-process-steps' );
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'section_items',
			array(
				'label' => esc_html__( 'Steps', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new Repeater();
		$repeater->add_control(
			'title',
			array(
				'label'       => esc_html__( 'Title', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
			)
		);
		$repeater->add_control(
			'text',
			array(
				'label'   => esc_html__( 'Text', 'karyalokart-addons' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 3,
				'dynamic' => array( 'active' => true ),
			)
		);
		$repeater->add_control(
			'icon',
			array(
				'label'       => esc_html__( 'Icon', 'karyalokart-addons' ),
				'type'        => Controls_Manager::ICONS,
				'skin'        => 'inline',
				'label_block' => false,
				'description' => esc_html__( 'Optional. Without an icon the step shows its number.', 'karyalokart-addons' ),
			)
		);

		$this->add_control(
			'items',
			array(
				'label'       => esc_html__( 'Steps', 'karyalokart-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array( array() ),
				'title_field' => '{{{ title || "' . esc_js( __( 'New step', 'karyalokart-addons' ) ) . '" }}}',
				'description' => esc_html__( 'A step is shown only when the title is filled in.', 'karyalokart-addons' ),
			)
		);

		$this->add_control(
			'layout',
			array(
				'label'       => esc_html__( 'Layout', 'karyalokart-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'row',
				'options'     => array(
					'row'    => esc_html__( 'In a row', 'karyalokart-addons' ),
					'column' => esc_html__( 'In a column', 'karyalokart-addons' ),
				),
				'description' => esc_html__( 'A row turns into a column on phones.', 'karyalokart-addons' ),
				'separator'   => 'before',
			)
		);
		$this->add_title_tag_control( esc_html__( 'Title HTML tag', 'karyalokart-addons' ) );

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_marker',
			array(
				'label' => esc_html__( 'Number or icon', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);
		$this->add_control(
			'marker_color',
			array(
				'label'     => esc_html__( 'Color', 'karyalokart-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .kla-process' => '--kla-marker-color: {{VALUE}};' ),
			)
		);
		$this->add_control(
			'marker_bg',
			array(
				'label'     => esc_html__( 'Background', 'karyalokart-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .kla-process' => '--kla-marker-bg: {{VALUE}};' ),
			)
		);
		$this->add_responsive_control(
			'marker_size',
			array(
				'label'      => esc_html__( 'Size', 'karyalokart-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 32,
						'max' => 96,
					),
				),
				'selectors'  => array( '{{WRAPPER}} .kla-process' => '--kla-marker-size: {{SIZE}}{{UNIT}};' ),
			)
		);
		$this->add_rule_color_control( '{{WRAPPER}} .kla-process', esc_html__( 'Connecting line color', 'karyalokart-addons' ) );
		$this->end_controls_section();

		$this->register_text_styles(
			'section_style_text',
			array(
				'title' => array( esc_html__( 'Titles', 'karyalokart-addons' ), '.kla-process__title' ),
				'text'  => array( esc_html__( 'Text', 'karyalokart-addons' ), '.kla-process__text' ),
			)
		);
	}

	protected function render(): void {
		$s     = $this->get_settings_for_display();
		$items = array_values(
			array_filter(
				is_array( $s['items'] ?? null ) ? $s['items'] : array(),
				static function ( $row ) {
					return is_array( $row ) && '' !== self::text( $row['title'] ?? '' );
				}
			)
		);

		if ( ! $items ) {
			self::editor_hint( __( 'Process Steps: add a step with a title in the Content tab. Nothing is shown on the live page until you do.', 'karyalokart-addons' ) );
			return;
		}

		$tag    = self::title_tag( $s['title_tag'] ?? '' );
		$layout = 'column' === ( $s['layout'] ?? '' ) ? 'column' : 'row';
		?>
		<ol class="kla-process kla-process--<?php echo esc_attr( $layout ); ?>" role="list">
			<?php foreach ( $items as $i => $row ) : ?>
				<?php
				$icon = self::icon_html( $row['icon'] ?? null );
				$text = self::text( $row['text'] ?? '' );
				?>
				<li class="kla-process__step">
					<span class="kla-process__marker" aria-hidden="true"><?php echo '' !== $icon ? $icon : esc_html( (string) ( $i + 1 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor icon markup. ?></span>
					<div class="kla-process__body">
						<<?php echo esc_html( $tag ); ?> class="kla-process__title"><?php echo esc_html( self::text( $row['title'] ) ); ?></<?php echo esc_html( $tag ); ?>>
						<?php if ( '' !== $text ) : ?>
							<p class="kla-process__text"><?php echo esc_html( $text ); ?></p>
						<?php endif; ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ol>
		<?php
	}
}
