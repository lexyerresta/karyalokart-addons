<?php
namespace Karyalokart\Addons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

/**
 * Reasons to book or buy: icon, title and a line of text per item, in a grid. Any icon from Elementor's
 * picker works, including the Karyalokart icon library.
 */
class FeatureGrid extends Base {

	public function get_name(): string {
		return 'kla-feature-grid';
	}

	public function get_title(): string {
		return esc_html__( 'Feature Grid', 'karyalokart-addons' );
	}

	public function get_icon(): string {
		return 'kla-icon kla-icon-feature-grid';
	}

	public function get_keywords(): array {
		return array( 'features', 'benefits', 'icon', 'grid', 'why us', 'karyalokart' );
	}

	public function get_style_depends(): array {
		return array( 'kla-feature-grid' );
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'section_items',
			array(
				'label' => esc_html__( 'Features', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new Repeater();
		$repeater->add_control(
			'icon',
			array(
				'label'   => esc_html__( 'Icon', 'karyalokart-addons' ),
				'type'    => Controls_Manager::ICONS,
				'default' => array(
					'value'   => 'kli kli-check-circle',
					'library' => 'karyalokart',
				),
			)
		);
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
			'link',
			array(
				'label'       => esc_html__( 'Link', 'karyalokart-addons' ),
				'type'        => Controls_Manager::URL,
				'description' => esc_html__( 'Optional. The title becomes the link.', 'karyalokart-addons' ),
				'dynamic'     => array( 'active' => true ),
			)
		);

		$this->add_control(
			'items',
			array(
				'label'       => esc_html__( 'Features', 'karyalokart-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array( array() ),
				'title_field' => '{{{ title || "' . esc_js( __( 'New feature', 'karyalokart-addons' ) ) . '" }}}',
				'description' => esc_html__( 'A feature is shown only when the title is filled in.', 'karyalokart-addons' ),
			)
		);

		$this->add_columns_control( '{{WRAPPER}} .kla-features' );

		$this->add_control(
			'icon_style',
			array(
				'label'   => esc_html__( 'Icon style', 'karyalokart-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'tile',
				'options' => array(
					'tile'  => esc_html__( 'On a tile', 'karyalokart-addons' ),
					'plain' => esc_html__( 'Plain', 'karyalokart-addons' ),
				),
			)
		);
		$this->add_responsive_control(
			'align',
			array(
				'label'     => esc_html__( 'Alignment', 'karyalokart-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'start'  => array(
						'title' => esc_html__( 'Left', 'karyalokart-addons' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center' => array(
						'title' => esc_html__( 'Center', 'karyalokart-addons' ),
						'icon'  => 'eicon-text-align-center',
					),
				),
				'selectors' => array( '{{WRAPPER}} .kla-features' => '--kla-align: {{VALUE}};' ),
			)
		);
		$this->add_title_tag_control( esc_html__( 'Title HTML tag', 'karyalokart-addons' ) );

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_icon',
			array(
				'label' => esc_html__( 'Icon', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);
		$this->add_control(
			'icon_color',
			array(
				'label'     => esc_html__( 'Color', 'karyalokart-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .kla-features' => '--kla-icon-color: {{VALUE}};' ),
			)
		);
		$this->add_control(
			'icon_bg',
			array(
				'label'     => esc_html__( 'Tile color', 'karyalokart-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .kla-features' => '--kla-icon-bg: {{VALUE}};' ),
				'condition' => array( 'icon_style' => 'tile' ),
			)
		);
		$this->add_responsive_control(
			'icon_size',
			array(
				'label'      => esc_html__( 'Size', 'karyalokart-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 16,
						'max' => 80,
					),
				),
				'selectors'  => array( '{{WRAPPER}} .kla-features' => '--kla-icon-size: {{SIZE}}{{UNIT}};' ),
			)
		);
		$this->end_controls_section();

		$this->register_text_styles(
			'section_style_text',
			array(
				'title' => array( esc_html__( 'Titles', 'karyalokart-addons' ), '.kla-features__title' ),
				'text'  => array( esc_html__( 'Text', 'karyalokart-addons' ), '.kla-features__text' ),
			)
		);
	}

	protected function render(): void {
		$s     = $this->get_settings_for_display();
		$items = array_filter(
			is_array( $s['items'] ?? null ) ? $s['items'] : array(),
			static function ( $row ) {
				return is_array( $row ) && '' !== self::text( $row['title'] ?? '' );
			}
		);

		if ( ! $items ) {
			self::editor_hint( __( 'Feature Grid: add a feature with a title in the Content tab. Nothing is shown on the live page until you do.', 'karyalokart-addons' ) );
			return;
		}

		$tag   = self::title_tag( $s['title_tag'] ?? '' );
		$style = 'plain' === ( $s['icon_style'] ?? '' ) ? 'plain' : 'tile';
		?>
		<ul class="kla-features kla-features--<?php echo esc_attr( $style ); ?>">
			<?php foreach ( $items as $row ) : ?>
				<?php
				$icon = self::icon_html( $row['icon'] ?? null );
				$text = self::text( $row['text'] ?? '' );
				$link = self::link( $row['link'] ?? null );
				?>
				<li class="kla-features__item">
					<?php if ( '' !== $icon ) : ?>
						<span class="kla-features__icon"><?php echo $icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor icon markup. ?></span>
					<?php endif; ?>
					<<?php echo esc_html( $tag ); ?> class="kla-features__title">
						<?php if ( $link ) : ?>
							<a<?php echo $link['attrs']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in link(). ?>><?php echo esc_html( self::text( $row['title'] ) ); ?><?php echo $link['new_tab'] ? self::new_tab_note() : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
						<?php else : ?>
							<?php echo esc_html( self::text( $row['title'] ) ); ?>
						<?php endif; ?>
					</<?php echo esc_html( $tag ); ?>>
					<?php if ( '' !== $text ) : ?>
						<p class="kla-features__text"><?php echo esc_html( $text ); ?></p>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
		<?php
	}
}
