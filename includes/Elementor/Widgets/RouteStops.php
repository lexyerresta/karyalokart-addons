<?php
namespace Karyalokart\Addons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

/**
 * Ordered stops of a route with the travel leg to the next stop. Text only: no map, no API.
 */
class RouteStops extends Base {

	public function get_name(): string {
		return 'kla-route-stops';
	}

	public function get_title(): string {
		return esc_html__( 'Route Stops', 'karyalokart-addons' );
	}

	public function get_icon(): string {
		return 'kla-icon kla-icon-route-stops';
	}

	public function get_keywords(): array {
		return array( 'route', 'stops', 'journey', 'transfer', 'travel time', 'itinerary', 'karyalokart' );
	}

	public function get_style_depends(): array {
		return array( 'kla-route-stops' );
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'section_stops',
			array(
				'label' => esc_html__( 'Stops', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new Repeater();
		$repeater->add_control(
			'name',
			array(
				'label'       => esc_html__( 'Stop name', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
			)
		);
		$repeater->add_control(
			'note',
			array(
				'label'   => esc_html__( 'Short note (optional)', 'karyalokart-addons' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'dynamic' => array( 'active' => true ),
			)
		);
		$repeater->add_control(
			'leg',
			array(
				'label'       => esc_html__( 'Travel to the next stop (optional)', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'placeholder' => esc_html__( 'e.g. 2 h by car, 85 km', 'karyalokart-addons' ),
				'description' => esc_html__( 'Not shown for the last stop.', 'karyalokart-addons' ),
			)
		);

		$this->add_control(
			'stops',
			array(
				'label'       => esc_html__( 'Stops in order', 'karyalokart-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array( array(), array() ),
				'title_field' => '{{{ name || "' . esc_js( __( 'Unnamed stop', 'karyalokart-addons' ) ) . '" }}}',
			)
		);

		$this->add_title_tag_control(
			esc_html__( 'Stop name HTML tag', 'karyalokart-addons' ),
			'h3',
			array( 'separator' => 'before' )
		);

		$this->add_control(
			'direction',
			array(
				'label'       => esc_html__( 'Direction', 'karyalokart-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'vertical',
				'options'     => array(
					'vertical'   => esc_html__( 'Top to bottom', 'karyalokart-addons' ),
					'horizontal' => esc_html__( 'Left to right', 'karyalokart-addons' ),
				),
				'description' => esc_html__( 'Left to right switches to top to bottom on phones, and wraps when stops do not fit.', 'karyalokart-addons' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_route',
			array(
				'label' => esc_html__( 'Route', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'marker_color',
			array(
				'label'     => esc_html__( 'Stop number color', 'karyalokart-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .kla-route__number' => 'color: {{VALUE}}; border-color: {{VALUE}};' ),
			)
		);

		$this->add_rule_color_control( '{{WRAPPER}} .kla-route', esc_html__( 'Route line color', 'karyalokart-addons' ) );

		$this->end_controls_section();

		$this->register_text_styles(
			'section_style_text',
			array(
				'name' => array( esc_html__( 'Stop names', 'karyalokart-addons' ), '.kla-route__name' ),
				'note' => array( esc_html__( 'Notes', 'karyalokart-addons' ), '.kla-route__note' ),
				'leg'  => array( esc_html__( 'Travel between stops', 'karyalokart-addons' ), '.kla-route__leg' ),
			)
		);
	}

	protected function render(): void {
		$s     = $this->get_settings_for_display();
		$stops = array();
		foreach ( self::filled_rows( $s['stops'] ?? null, array( 'name', 'note' ) ) as $row ) {
			$stops[] = array(
				self::text( $row['name'] ?? '' ),
				self::text( $row['note'] ?? '' ),
				self::text( $row['leg'] ?? '' ),
			);
		}

		if ( ! $stops ) {
			self::editor_hint( __( 'Route Stops: add stop names in the Content tab. Nothing is shown on the live page until you do.', 'karyalokart-addons' ) );
			return;
		}

		$tag       = self::title_tag( $s['title_tag'] ?? 'h3' );
		$direction = 'horizontal' === ( $s['direction'] ?? '' ) ? 'horizontal' : 'vertical';
		$last      = count( $stops ) - 1;
		?>
		<ol class="kla-route kla-route--<?php echo esc_attr( $direction ); ?>" role="list">
			<?php foreach ( $stops as $i => $stop ) : ?>
				<li class="kla-route__stop">
					<span class="kla-route__number" aria-hidden="true"><?php echo esc_html( number_format_i18n( $i + 1 ) ); ?></span>
					<div class="kla-route__body">
						<?php if ( '' !== $stop[0] ) : ?>
							<<?php echo esc_html( $tag ); ?> class="kla-route__name"><?php echo esc_html( $stop[0] ); ?></<?php echo esc_html( $tag ); ?>>
						<?php endif; ?>
						<?php if ( '' !== $stop[1] ) : ?>
							<p class="kla-route__note"><?php echo nl2br( esc_html( $stop[1] ) ); ?></p>
						<?php endif; ?>
						<?php if ( '' !== $stop[2] && $i < $last ) : ?>
							<p class="kla-route__leg"><span class="kla-sr-only"><?php esc_html_e( 'To the next stop:', 'karyalokart-addons' ); ?> </span><?php echo esc_html( $stop[2] ); ?></p>
						<?php endif; ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ol>
		<?php
	}
}
