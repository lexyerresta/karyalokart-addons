<?php
namespace Karyalokart\Addons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Karyalokart\Addons\Elementor\Button;
use Karyalokart\Addons\Elementor\Price;

defined( 'ABSPATH' ) || exit;

/**
 * One plan per widget. Place several side by side in an Elementor container to compare them.
 */
class PricingTable extends Base {

	public function get_name(): string {
		return 'kla-pricing-table';
	}

	public function get_title(): string {
		return esc_html__( 'Pricing Table', 'karyalokart-addons' );
	}

	public function get_icon(): string {
		return 'kla-icon kla-icon-pricing-table';
	}

	public function get_keywords(): array {
		return array( 'pricing', 'price', 'plan', 'package', 'table', 'compare', 'karyalokart' );
	}

	public function get_style_depends(): array {
		return array( 'kla-pricing-table' );
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'section_plan',
			array(
				'label' => esc_html__( 'Plan', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'plan_name',
			array(
				'label'       => esc_html__( 'Plan name', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$this->add_control(
			'title_tag',
			array(
				'label'   => esc_html__( 'Plan name HTML tag', 'karyalokart-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h3',
				'options' => array_combine( self::TITLE_TAGS, self::TITLE_TAGS ),
			)
		);

		$this->add_control(
			'description',
			array(
				'label'   => esc_html__( 'Short description', 'karyalokart-addons' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 3,
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->add_control(
			'price',
			array(
				'label'       => esc_html__( 'Price', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXT,
				'description' => esc_html__( 'Type the number as you want it shown.', 'karyalokart-addons' ),
				'dynamic'     => array( 'active' => true ),
				'separator'   => 'before',
			)
		);

		$this->add_control(
			'currency',
			array(
				'label'       => esc_html__( 'Currency symbol or code', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'e.g. IDR', 'karyalokart-addons' ),
			)
		);

		$this->add_control(
			'currency_place',
			array(
				'label'   => esc_html__( 'Currency position', 'karyalokart-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'before',
				'options' => array(
					'before' => esc_html__( 'Before the price', 'karyalokart-addons' ),
					'after'  => esc_html__( 'After the price', 'karyalokart-addons' ),
				),
			)
		);

		$this->add_control(
			'period',
			array(
				'label'       => esc_html__( 'Billing period or price qualifier', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'e.g. per person', 'karyalokart-addons' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_features',
			array(
				'label' => esc_html__( 'What is included', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new Repeater();
		$repeater->add_control(
			'text',
			array(
				'label'       => esc_html__( 'Item', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
			)
		);
		$repeater->add_control(
			'included',
			array(
				'label'        => esc_html__( 'Included in this plan', 'karyalokart-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'description'  => esc_html__( 'Turn off to list it as not included, which helps when comparing plans.', 'karyalokart-addons' ),
			)
		);

		$this->add_control(
			'features',
			array(
				'label'       => esc_html__( 'Items', 'karyalokart-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array( array() ),
				'title_field' => '{{{ text || "' . esc_js( __( 'Empty item', 'karyalokart-addons' ) ) . '" }}}',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_action',
			array(
				'label' => esc_html__( 'Button and note', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'cta_label',
			array(
				'label'   => esc_html__( 'Button text', 'karyalokart-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Choose this package', 'karyalokart-addons' ),
			)
		);

		$this->add_control(
			'cta_link',
			array(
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
			)
		);

		$this->add_control(
			'note',
			array(
				'label'       => esc_html__( 'Note below the button (optional)', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'placeholder' => esc_html__( 'e.g. Prices for travel between June and August', 'karyalokart-addons' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_highlight',
			array(
				'label' => esc_html__( 'Highlight', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'highlight',
			array(
				'label'        => esc_html__( 'Highlight this plan', 'karyalokart-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'description'  => esc_html__( 'Gives the plan a heavier border so it stands out next to other plans.', 'karyalokart-addons' ),
			)
		);

		$this->add_control(
			'highlight_label',
			array(
				'label'       => esc_html__( 'Highlight label (optional)', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXT,
				'description' => esc_html__( 'Shown above the plan name only if you type it. Use a statement you can stand behind, such as who the plan suits.', 'karyalokart-addons' ),
				'condition'   => array( 'highlight' => 'yes' ),
			)
		);

		$this->end_controls_section();

		$this->register_style_controls();
	}

	private function register_style_controls(): void {
		$plan = '{{WRAPPER}} .kla-plan';

		$this->start_controls_section(
			'section_style_plan',
			array(
				'label' => esc_html__( 'Plan', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'align',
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
				),
				'selectors' => array( $plan => '--kla-align: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'plan_background',
			array(
				'label'     => esc_html__( 'Background color', 'karyalokart-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( $plan => 'background-color: {{VALUE}};' ),
			)
		);

		$this->add_responsive_control(
			'plan_padding',
			array(
				'label'      => esc_html__( 'Padding', 'karyalokart-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array( $plan => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'plan_border',
				'selector' => $plan,
			)
		);

		$this->add_responsive_control(
			'plan_radius',
			array(
				'label'      => esc_html__( 'Corner radius', 'karyalokart-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array( $plan => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'plan_shadow',
				'selector' => $plan,
			)
		);

		$this->add_control(
			'highlight_border_color',
			array(
				'label'       => esc_html__( 'Highlight border color', 'karyalokart-addons' ),
				'type'        => Controls_Manager::COLOR,
				'description' => esc_html__( 'Used only when the plan is highlighted.', 'karyalokart-addons' ),
				'selectors'   => array( '{{WRAPPER}} .kla-plan--highlight' => 'border-color: {{VALUE}};' ),
				'separator'   => 'before',
			)
		);

		$this->add_control(
			'rule_color',
			array(
				'label'     => esc_html__( 'Line color between items', 'karyalokart-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( $plan => '--kla-rule-color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'mark_yes_color',
			array(
				'label'     => esc_html__( 'Included mark color', 'karyalokart-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .kla-plan__feature--yes .kla-plan__mark' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'mark_no_color',
			array(
				'label'     => esc_html__( 'Not included mark color', 'karyalokart-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .kla-plan__feature--no .kla-plan__mark' => 'color: {{VALUE}};' ),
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
			'flag'        => array( esc_html__( 'Highlight label', 'karyalokart-addons' ), '.kla-plan__flag' ),
			'name'        => array( esc_html__( 'Plan name', 'karyalokart-addons' ), '.kla-plan__name' ),
			'price'       => array( esc_html__( 'Price', 'karyalokart-addons' ), '.kla-price__amount' ),
			'period'      => array( esc_html__( 'Billing period', 'karyalokart-addons' ), '.kla-price__period' ),
			'description' => array( esc_html__( 'Description', 'karyalokart-addons' ), '.kla-plan__description' ),
			'feature'     => array( esc_html__( 'Items', 'karyalokart-addons' ), '.kla-plan__feature' ),
			'note'        => array( esc_html__( 'Note', 'karyalokart-addons' ), '.kla-plan__note' ),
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

		Button::register_style_controls( $this, 'cta' );
	}

	protected function render(): void {
		$s        = $this->get_settings_for_display();
		$name     = self::text( $s['plan_name'] ?? '' );
		$price    = self::text( $s['price'] ?? '' );
		$desc     = self::text( $s['description'] ?? '' );
		$note     = self::text( $s['note'] ?? '' );
		$features = array();
		foreach ( is_array( $s['features'] ?? null ) ? $s['features'] : array() as $feature ) {
			$text = self::text( $feature['text'] ?? '' );
			if ( '' !== $text ) {
				$features[] = array( $text, 'yes' === ( $feature['included'] ?? '' ) );
			}
		}

		if ( '' === $name && '' === $price && ! $features ) {
			self::editor_hint( __( 'Pricing Table: add a plan name, price or included items in the Content tab. Nothing is shown on the live page until you do.', 'karyalokart-addons' ) );
			return;
		}

		$highlight = 'yes' === ( $s['highlight'] ?? '' );
		$flag      = $highlight ? self::text( $s['highlight_label'] ?? '' ) : '';
		$tag       = self::title_tag( $s['title_tag'] ?? 'h3' );
		$link      = self::link( $s['cta_link'] ?? null );
		$cta_label = self::text( $s['cta_label'] ?? '' );
		?>
		<article class="kla-plan<?php echo $highlight ? ' kla-plan--highlight' : ''; ?>">
			<?php if ( '' !== $flag ) : ?>
				<p class="kla-plan__flag"><?php echo esc_html( $flag ); ?></p>
			<?php endif; ?>

			<?php if ( '' !== $name ) : ?>
				<<?php echo esc_html( $tag ); ?> class="kla-plan__name"><?php echo esc_html( $name ); ?></<?php echo esc_html( $tag ); ?>>
			<?php endif; ?>

			<?php
			Price::render(
				array(
					'amount'   => $price,
					'currency' => $s['currency'] ?? '',
					'place'    => $s['currency_place'] ?? 'before',
					'period'   => $s['period'] ?? '',
				)
			);
			?>

			<?php if ( '' !== $desc ) : ?>
				<p class="kla-plan__description"><?php echo nl2br( esc_html( $desc ) ); ?></p>
			<?php endif; ?>

			<?php if ( $features ) : ?>
				<ul class="kla-plan__features" role="list">
					<?php foreach ( $features as $feature ) : ?>
						<li class="kla-plan__feature kla-plan__feature--<?php echo $feature[1] ? 'yes' : 'no'; ?>">
							<?php echo $feature[1] ? self::mark_yes() : self::mark_no(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
							<span>
								<span class="kla-sr-only"><?php echo $feature[1] ? esc_html__( 'Included:', 'karyalokart-addons' ) : esc_html__( 'Not included:', 'karyalokart-addons' ); ?> </span><?php echo esc_html( $feature[0] ); ?>
							</span>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<?php if ( $link && '' !== $cta_label ) : ?>
				<a class="kla-button kla-plan__cta"<?php echo $link['attrs']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in Base::link(). ?>>
					<?php echo esc_html( $cta_label ); ?>
					<?php if ( '' !== $name ) : ?>
						<span class="kla-sr-only">: <?php echo esc_html( $name ); ?></span>
					<?php endif; ?>
					<?php
					if ( $link['new_tab'] ) {
						echo self::new_tab_note(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in Base::new_tab_note().
					}
					?>
				</a>
			<?php endif; ?>

			<?php if ( '' !== $note ) : ?>
				<p class="kla-plan__note"><?php echo esc_html( $note ); ?></p>
			<?php endif; ?>
		</article>
		<?php
	}

	private static function mark_yes(): string {
		return '<svg class="kla-plan__mark" viewBox="0 0 16 16" width="16" height="16" aria-hidden="true" focusable="false"><path d="M2.5 8.5l3.5 3.5 7.5-8" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square"/></svg>';
	}

	private static function mark_no(): string {
		return '<svg class="kla-plan__mark" viewBox="0 0 16 16" width="16" height="16" aria-hidden="true" focusable="false"><path d="M3.5 8h9" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square"/></svg>';
	}
}
