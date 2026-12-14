<?php
namespace Karyalokart\Addons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

/**
 * Key facts of a trip as a description list. Rows start with common labels and empty values;
 * a row is shown only once its value is filled in.
 */
class TripFacts extends Base {

	public function get_name(): string {
		return 'kla-trip-facts';
	}

	public function get_title(): string {
		return esc_html__( 'Trip Facts', 'karyalokart-addons' );
	}

	public function get_icon(): string {
		return 'kla-icon kla-icon-trip-facts';
	}

	public function get_keywords(): array {
		return array( 'facts', 'details', 'duration', 'group', 'difficulty', 'trip', 'tour', 'karyalokart' );
	}

	public function get_style_depends(): array {
		return array( 'kla-trip-facts' );
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'section_facts',
			array(
				'label' => esc_html__( 'Facts', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'heading',
			array(
				'label'       => esc_html__( 'Heading (optional)', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$this->add_title_tag_control( esc_html__( 'Heading HTML tag', 'karyalokart-addons' ) );

		$repeater = new Repeater();
		$repeater->add_control(
			'label',
			array(
				'label'       => esc_html__( 'Label', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
			)
		);
		$repeater->add_control(
			'value',
			array(
				'label'       => esc_html__( 'Value', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$this->add_control(
			'facts',
			array(
				'label'       => esc_html__( 'Rows', 'karyalokart-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'description' => esc_html__( 'A row appears on the page only when its value is filled in. Rename, reorder or add rows as you need.', 'karyalokart-addons' ),
				'default'     => array(
					array( 'label' => __( 'Duration', 'karyalokart-addons' ) ),
					array( 'label' => __( 'Group size', 'karyalokart-addons' ) ),
					array( 'label' => __( 'Difficulty', 'karyalokart-addons' ) ),
					array( 'label' => __( 'Pickup', 'karyalokart-addons' ) ),
					array( 'label' => __( 'Guide languages', 'karyalokart-addons' ) ),
				),
				'title_field' => '{{{ label }}}{{{ value ? ": " + value : "" }}}',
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
				'label'          => esc_html__( 'Columns', 'karyalokart-addons' ),
				'type'           => Controls_Manager::SELECT,
				'default'        => '3',
				'tablet_default' => '2',
				'mobile_default' => '1',
				'options'        => array_combine( array( '1', '2', '3', '4', '5', '6' ), array( '1', '2', '3', '4', '5', '6' ) ),
				'selectors'      => array( '{{WRAPPER}} .kla-facts' => '--kla-columns: {{VALUE}};' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_rows',
			array(
				'label' => esc_html__( 'Rows', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'column_gap',
			array(
				'label'      => esc_html__( 'Space between columns', 'karyalokart-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em' ),
				'range'      => array( 'px' => array( 'max' => 80 ) ),
				'selectors'  => array( '{{WRAPPER}} .kla-facts' => '--kla-gap: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_rule_color_control( '{{WRAPPER}} .kla-facts' );

		$this->end_controls_section();

		$this->register_text_styles(
			'section_style_text',
			array(
				'heading' => array( esc_html__( 'Heading', 'karyalokart-addons' ), '.kla-facts__heading' ),
				'label'   => array( esc_html__( 'Labels', 'karyalokart-addons' ), '.kla-facts__label' ),
				'value'   => array( esc_html__( 'Values', 'karyalokart-addons' ), '.kla-facts__value' ),
			)
		);
	}

	protected function render(): void {
		$s     = $this->get_settings_for_display();
		$facts = array();
		foreach ( is_array( $s['facts'] ?? null ) ? $s['facts'] : array() as $row ) {
			$value = self::text( $row['value'] ?? '' );
			if ( '' !== $value ) {
				$facts[] = array( self::text( $row['label'] ?? '' ), $value );
			}
		}

		if ( ! $facts ) {
			self::editor_hint( __( 'Trip Facts: fill in at least one value in the Content tab. Rows without a value are not shown on the live page.', 'karyalokart-addons' ) );
			return;
		}

		$heading = self::text( $s['heading'] ?? '' );
		$tag     = self::title_tag( $s['title_tag'] ?? 'h3' );
		?>
		<div class="kla-facts">
			<?php if ( '' !== $heading ) : ?>
				<<?php echo esc_html( $tag ); ?> class="kla-facts__heading"><?php echo esc_html( $heading ); ?></<?php echo esc_html( $tag ); ?>>
			<?php endif; ?>
			<dl class="kla-facts__list">
				<?php foreach ( $facts as $fact ) : ?>
					<div class="kla-facts__item">
						<dt class="kla-facts__label"><?php echo esc_html( $fact[0] ); ?></dt>
						<dd class="kla-facts__value"><?php echo esc_html( $fact[1] ); ?></dd>
					</div>
				<?php endforeach; ?>
			</dl>
		</div>
		<?php
	}
}
