<?php
namespace Karyalokart\Addons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Karyalokart\Addons\Elementor\Tour;

defined( 'ABSPATH' ) || exit;

class TourGrid extends Base {

	public function get_name(): string {
		return 'kla-tour-grid';
	}

	public function get_title(): string {
		return esc_html__( 'Tour Grid', 'karyalokart-addons' );
	}

	public function get_icon(): string {
		return 'kla-icon kla-icon-tour-grid';
	}

	public function get_keywords(): array {
		return array( 'tour', 'travel', 'grid', 'catalogue', 'catalog', 'packages', 'karyalokart' );
	}

	public function get_style_depends(): array {
		return array( 'kla-tour-card', 'kla-tour-grid' );
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'section_tours',
			array(
				'label' => esc_html__( 'Tours', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new Repeater();
		foreach ( Tour::fields() as $name => $args ) {
			$repeater->add_control( $name, $args );
		}

		$this->add_control(
			'tours',
			array(
				'label'       => esc_html__( 'Tours', 'karyalokart-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array( array() ),
				'title_field' => '{{{ title || "' . esc_js( __( 'Untitled tour', 'karyalokart-addons' ) ) . '" }}}',
				'description' => esc_html__( 'Drag items to change their order on the page. Empty items are skipped.', 'karyalokart-addons' ),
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

		$this->add_responsive_control(
			'columns',
			array(
				'label'           => esc_html__( 'Columns', 'karyalokart-addons' ),
				'type'            => Controls_Manager::SELECT,
				'options'         => array(
					'1' => '1',
					'2' => '2',
					'3' => '3',
					'4' => '4',
				),
				'default'         => '3',
				'tablet_default'  => '2',
				'mobile_default'  => '1',
				'selectors'       => array( '{{WRAPPER}} .kla-tour-grid' => '--kla-columns: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'lead',
			array(
				'label'        => esc_html__( 'Feature the first tour', 'karyalokart-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'description'  => esc_html__( 'The first tour spans the full row with its image beside the text. Use it for the tour you want people to see first.', 'karyalokart-addons' ),
			)
		);

		$this->add_control(
			'equal_height',
			array(
				'label'        => esc_html__( 'Equal card height', 'karyalokart-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'description'  => esc_html__( 'Cards in a row share one height and their prices line up.', 'karyalokart-addons' ),
			)
		);

		Tour::register_layout_controls( $this );

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_grid',
			array(
				'label' => esc_html__( 'Grid', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'column_gap',
			array(
				'label'      => esc_html__( 'Column gap', 'karyalokart-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array( '{{WRAPPER}} .kla-tour-grid' => 'column-gap: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'row_gap',
			array(
				'label'      => esc_html__( 'Row gap', 'karyalokart-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array( '{{WRAPPER}} .kla-tour-grid' => 'row-gap: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'grid_align',
			array(
				'label'     => esc_html__( 'Card vertical alignment', 'karyalokart-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'start',
				'options'   => array(
					'start'  => esc_html__( 'Top', 'karyalokart-addons' ),
					'center' => esc_html__( 'Middle', 'karyalokart-addons' ),
					'end'    => esc_html__( 'Bottom', 'karyalokart-addons' ),
				),
				'selectors' => array( '{{WRAPPER}} .kla-tour-grid' => 'align-items: {{VALUE}};' ),
				'condition' => array( 'equal_height!' => 'yes' ),
			)
		);

		$this->end_controls_section();

		Tour::register_style_controls( $this );
	}

	protected function render(): void {
		$s     = $this->get_settings_for_display();
		$tours = array_values(
			array_filter(
				is_array( $s['tours'] ?? null ) ? $s['tours'] : array(),
				static function ( $tour ) {
					return is_array( $tour ) && ! Tour::is_empty( $tour );
				}
			)
		);

		if ( ! $tours ) {
			self::editor_hint( __( 'Tour Grid: open a tour in the Tours list and add a title, image or price. Nothing is shown on the live page until you do.', 'karyalokart-addons' ) );
			return;
		}

		$lead    = 'yes' === ( $s['lead'] ?? '' ) && count( $tours ) > 1;
		$classes = array( 'kla-tour-grid' );
		if ( $lead ) {
			$classes[] = 'kla-tour-grid--lead';
		}
		if ( 'yes' === ( $s['equal_height'] ?? '' ) ) {
			$classes[] = 'kla-tour-grid--equal';
		}
		?>
		<ul class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" role="list">
			<?php foreach ( $tours as $index => $tour ) : ?>
				<li class="kla-tour-grid__item">
					<?php
					$is_lead = $lead && 0 === $index;
					Tour::render(
						$tour,
						array(
							'layout'      => $is_lead ? 'side' : ( $s['layout'] ?? 'stacked' ),
							'title_tag'   => $s['title_tag'] ?? 'h3',
							'image_size'  => $s['image_size'] ?? 'large',
							'ledger_line' => $s['ledger_line'] ?? 'yes',
							'extra_class' => $is_lead ? 'kla-tour-card--lead' : '',
						)
					);
					?>
				</li>
			<?php endforeach; ?>
		</ul>
		<?php
	}
}
