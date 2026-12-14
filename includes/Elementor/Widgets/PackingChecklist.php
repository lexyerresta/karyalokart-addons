<?php
namespace Karyalokart\Addons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

/**
 * A packing list visitors can tick off. Native checkboxes in a form with no action: ticks live
 * only in the open page, nothing is stored or sent, and the reset button clears them without JS.
 */
class PackingChecklist extends Base {

	public function get_name(): string {
		return 'kla-packing-checklist';
	}

	public function get_title(): string {
		return esc_html__( 'Packing Checklist', 'karyalokart-addons' );
	}

	public function get_icon(): string {
		return 'kla-icon kla-icon-packing-checklist';
	}

	public function get_keywords(): array {
		return array( 'packing', 'checklist', 'what to bring', 'gear', 'list', 'karyalokart' );
	}

	public function get_style_depends(): array {
		return array( 'kla-packing-checklist' );
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'section_list',
			array(
				'label' => esc_html__( 'Checklist', 'karyalokart-addons' ),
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
			'group',
			array(
				'label'       => esc_html__( 'Group name (optional)', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'placeholder' => esc_html__( 'e.g. Clothing', 'karyalokart-addons' ),
			)
		);
		$repeater->add_control(
			'items',
			array(
				'label'       => esc_html__( 'Items', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 6,
				'description' => esc_html__( 'One item per line.', 'karyalokart-addons' ),
			)
		);

		$this->add_control(
			'groups',
			array(
				'label'       => esc_html__( 'Groups', 'karyalokart-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array( array() ),
				'title_field' => '{{{ group || "' . esc_js( __( 'Items', 'karyalokart-addons' ) ) . '" }}}',
				'separator'   => 'before',
			)
		);

		$this->add_control(
			'reset_label',
			array(
				'label'       => esc_html__( 'Clear button text', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Clear all ticks', 'karyalokart-addons' ),
				'description' => esc_html__( 'Leave empty to hide the button.', 'karyalokart-addons' ),
				'separator'   => 'before',
			)
		);

		$this->add_control(
			'privacy_note',
			array(
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Ticks stay only in the visitor\'s open page. Nothing is saved or sent, and reloading the page clears them.', 'karyalokart-addons' ),
				'content_classes' => 'elementor-descriptor',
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
				'label'          => esc_html__( 'Groups per row', 'karyalokart-addons' ),
				'type'           => Controls_Manager::SELECT,
				'default'        => '2',
				'tablet_default' => '2',
				'mobile_default' => '1',
				'options'        => array_combine( array( '1', '2', '3', '4' ), array( '1', '2', '3', '4' ) ),
				'selectors'      => array( '{{WRAPPER}} .kla-packing' => '--kla-columns: {{VALUE}};' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_list',
			array(
				'label' => esc_html__( 'Checklist', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'box_color',
			array(
				'label'     => esc_html__( 'Checkbox color', 'karyalokart-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .kla-packing' => '--kla-box-color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'strike',
			array(
				'label'        => esc_html__( 'Strike through ticked items', 'karyalokart-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'prefix_class' => 'kla-packing-strike-',
			)
		);

		$this->add_rule_color_control( '{{WRAPPER}} .kla-packing' );

		$this->end_controls_section();

		$this->register_text_styles(
			'section_style_text',
			array(
				'heading' => array( esc_html__( 'Heading', 'karyalokart-addons' ), '.kla-packing__heading' ),
				'group'   => array( esc_html__( 'Group names', 'karyalokart-addons' ), '.kla-packing__group-name' ),
				'item'    => array( esc_html__( 'Items', 'karyalokart-addons' ), '.kla-packing__item' ),
			)
		);
	}

	protected function render(): void {
		$s      = $this->get_settings_for_display();
		$groups = array();
		foreach ( is_array( $s['groups'] ?? null ) ? $s['groups'] : array() as $row ) {
			$items = self::lines( $row['items'] ?? '' );
			if ( $items ) {
				$groups[] = array( self::text( $row['group'] ?? '' ), $items );
			}
		}

		if ( ! $groups ) {
			self::editor_hint( __( 'Packing Checklist: type items in the Content tab, one per line. Nothing is shown on the live page until you do.', 'karyalokart-addons' ) );
			return;
		}

		$heading = self::text( $s['heading'] ?? '' );
		$tag     = self::title_tag( $s['title_tag'] ?? 'h3' );
		$reset   = self::text( $s['reset_label'] ?? '' );
		$id      = 'kla-packing-' . $this->get_id();
		$n       = 0;
		?>
		<form class="kla-packing"<?php echo '' !== $heading ? ' aria-labelledby="' . esc_attr( $id ) . '"' : ''; ?>>
			<?php if ( '' !== $heading ) : ?>
				<<?php echo esc_html( $tag ); ?> class="kla-packing__heading" id="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $heading ); ?></<?php echo esc_html( $tag ); ?>>
			<?php endif; ?>
			<div class="kla-packing__groups">
				<?php foreach ( $groups as $group ) : ?>
					<fieldset class="kla-packing__group">
						<?php if ( '' !== $group[0] ) : ?>
							<legend class="kla-packing__group-name"><?php echo esc_html( $group[0] ); ?></legend>
						<?php endif; ?>
						<ul class="kla-packing__list" role="list">
							<?php foreach ( $group[1] as $item ) : ?>
								<?php $n++; ?>
								<li>
									<label class="kla-packing__item" for="<?php echo esc_attr( $id . '-' . $n ); ?>">
										<input class="kla-packing__box" type="checkbox" id="<?php echo esc_attr( $id . '-' . $n ); ?>">
										<span class="kla-packing__text"><?php echo esc_html( $item ); ?></span>
									</label>
								</li>
							<?php endforeach; ?>
						</ul>
					</fieldset>
				<?php endforeach; ?>
			</div>
			<?php if ( '' !== $reset ) : ?>
				<button class="kla-button kla-packing__reset" type="reset"><?php echo esc_html( $reset ); ?></button>
			<?php endif; ?>
		</form>
		<?php
	}
}
