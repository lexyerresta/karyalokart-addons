<?php
namespace Karyalokart\Addons\Elementor\Widgets;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

/**
 * What the price covers and what it does not, as two lists. One item per line keeps entry fast.
 */
class Inclusions extends Base {

	public function get_name(): string {
		return 'kla-inclusions';
	}

	public function get_title(): string {
		return esc_html__( 'Inclusions / Exclusions', 'karyalokart-addons' );
	}

	public function get_icon(): string {
		return 'kla-icon kla-icon-inclusions';
	}

	public function get_keywords(): array {
		return array( 'included', 'excluded', 'inclusions', 'exclusions', 'list', 'price', 'karyalokart' );
	}

	public function get_style_depends(): array {
		return array( 'kla-inclusions' );
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'section_lists',
			array(
				'label' => esc_html__( 'Lists', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'included_heading',
			array(
				'label'       => esc_html__( 'Included: heading', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => esc_html__( 'Included', 'karyalokart-addons' ),
			)
		);

		$this->add_control(
			'included_items',
			array(
				'label'       => esc_html__( 'Included: items', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 6,
				'description' => esc_html__( 'One item per line.', 'karyalokart-addons' ),
				'dynamic'     => array( 'active' => true ),
			)
		);

		$this->add_control(
			'excluded_heading',
			array(
				'label'       => esc_html__( 'Not included: heading', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => esc_html__( 'Not included', 'karyalokart-addons' ),
				'separator'   => 'before',
			)
		);

		$this->add_control(
			'excluded_items',
			array(
				'label'       => esc_html__( 'Not included: items', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 6,
				'description' => esc_html__( 'One item per line. A list with no items is not shown.', 'karyalokart-addons' ),
				'dynamic'     => array( 'active' => true ),
			)
		);

		$this->add_title_tag_control(
			esc_html__( 'Heading HTML tag', 'karyalokart-addons' ),
			'h3',
			array( 'separator' => 'before' )
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_lists',
			array(
				'label' => esc_html__( 'Lists', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'column_gap',
			array(
				'label'      => esc_html__( 'Space between lists', 'karyalokart-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em' ),
				'range'      => array( 'px' => array( 'max' => 120 ) ),
				'selectors'  => array( '{{WRAPPER}} .kla-inclusions' => '--kla-gap: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_rule_color_control( '{{WRAPPER}} .kla-inclusions' );

		$this->add_control(
			'mark_yes_color',
			array(
				'label'     => esc_html__( 'Included mark color', 'karyalokart-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .kla-inclusions__list--yes .kla-inclusions__mark' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'mark_no_color',
			array(
				'label'     => esc_html__( 'Not included mark color', 'karyalokart-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .kla-inclusions__list--no .kla-inclusions__mark' => 'color: {{VALUE}};' ),
			)
		);

		$this->end_controls_section();

		$this->register_text_styles(
			'section_style_text',
			array(
				'heading' => array( esc_html__( 'Headings', 'karyalokart-addons' ), '.kla-inclusions__heading' ),
				'item'    => array( esc_html__( 'Items', 'karyalokart-addons' ), '.kla-inclusions__item' ),
			)
		);
	}

	protected function render(): void {
		$s     = $this->get_settings_for_display();
		$lists = array();
		foreach ( array( 'included' => true, 'excluded' => false ) as $key => $yes ) {
			$items = self::lines( $s[ $key . '_items' ] ?? '' );
			if ( $items ) {
				$lists[] = array( $yes, self::text( $s[ $key . '_heading' ] ?? '' ), $items );
			}
		}

		if ( ! $lists ) {
			self::editor_hint( __( 'Inclusions / Exclusions: type items in the Content tab, one per line. Nothing is shown on the live page until you do.', 'karyalokart-addons' ) );
			return;
		}

		$tag = self::title_tag( $s['title_tag'] ?? 'h3' );
		?>
		<div class="kla-inclusions">
			<?php foreach ( $lists as $list ) : ?>
				<?php $variant = $list[0] ? 'yes' : 'no'; ?>
				<div class="kla-inclusions__column">
					<?php if ( '' !== $list[1] ) : ?>
						<<?php echo esc_html( $tag ); ?> class="kla-inclusions__heading"><?php echo esc_html( $list[1] ); ?></<?php echo esc_html( $tag ); ?>>
					<?php endif; ?>
					<ul class="kla-inclusions__list kla-inclusions__list--<?php echo esc_attr( $variant ); ?>" role="list">
						<?php foreach ( $list[2] as $item ) : ?>
							<li class="kla-inclusions__item">
								<?php echo self::mark( $list[0], 'kla-inclusions__mark' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
								<span><span class="kla-sr-only"><?php echo $list[0] ? esc_html__( 'Included:', 'karyalokart-addons' ) : esc_html__( 'Not included:', 'karyalokart-addons' ); ?> </span><?php echo esc_html( $item ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endforeach; ?>
		</div>
		<?php
	}
}
