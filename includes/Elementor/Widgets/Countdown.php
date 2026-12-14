<?php
namespace Karyalokart\Addons\Elementor\Widgets;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

/**
 * Days, hours, minutes and seconds to a date and time in the site's time zone. The server renders the
 * current values and the end date in text, so the widget still says something true without JavaScript;
 * the script keeps the numbers running and switches to the end message when time is up.
 */
class Countdown extends Base {

	public function get_name(): string {
		return 'kla-countdown';
	}

	public function get_title(): string {
		return esc_html__( 'Countdown', 'karyalokart-addons' );
	}

	public function get_icon(): string {
		return 'kla-icon kla-icon-countdown';
	}

	public function get_keywords(): array {
		return array( 'countdown', 'timer', 'promo', 'deadline', 'departure', 'karyalokart' );
	}

	// The numbers depend on the time of the request, so Elementor must not cache this widget's HTML.
	protected function is_dynamic_content(): bool {
		return true;
	}

	public function get_style_depends(): array {
		return array( 'kla-countdown' );
	}

	public function get_script_depends(): array {
		return array( 'kla-countdown' );
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'section_content',
			array(
				'label' => esc_html__( 'Countdown', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'end',
			array(
				'label'       => esc_html__( 'Ends at', 'karyalokart-addons' ),
				'type'        => Controls_Manager::DATE_TIME,
				'description' => sprintf(
					/* translators: %s: time zone name such as Asia/Jakarta */
					esc_html__( 'In the site time zone (%s), set under Settings > General.', 'karyalokart-addons' ),
					esc_html( wp_timezone_string() )
				),
			)
		);
		$this->add_control(
			'label',
			array(
				'label'       => esc_html__( 'Text above', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'Early-bird price ends in', 'karyalokart-addons' ),
				'dynamic'     => array( 'active' => true ),
			)
		);
		$this->add_control(
			'show_seconds',
			array(
				'label'        => esc_html__( 'Show seconds', 'karyalokart-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);
		$this->add_control(
			'show_date',
			array(
				'label'        => esc_html__( 'Show the end date in text', 'karyalokart-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'description'  => esc_html__( 'Screen readers always get the end date.', 'karyalokart-addons' ),
			)
		);
		$this->add_control(
			'date_label',
			array(
				'label'       => esc_html__( 'Word before the end date', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'Ends', 'karyalokart-addons' ),
			)
		);
		$this->add_control(
			'after',
			array(
				'label'     => esc_html__( 'When time is up', 'karyalokart-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'message',
				'options'   => array(
					'message' => esc_html__( 'Show a message', 'karyalokart-addons' ),
					'hide'    => esc_html__( 'Hide the widget', 'karyalokart-addons' ),
				),
				'separator' => 'before',
			)
		);
		$this->add_control(
			'end_message',
			array(
				'label'       => esc_html__( 'Message', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'This offer has ended.', 'karyalokart-addons' ),
				'condition'   => array( 'after' => 'message' ),
				'dynamic'     => array( 'active' => true ),
			)
		);

		$this->add_control(
			'heading_units',
			array(
				'label'     => esc_html__( 'Unit names', 'karyalokart-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);
		foreach ( self::units() as $key => $default ) {
			$this->add_control(
				'unit_' . $key,
				array(
					'label'       => $default,
					'type'        => Controls_Manager::TEXT,
					'placeholder' => $default,
				)
			);
		}
		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_boxes',
			array(
				'label' => esc_html__( 'Number boxes', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);
		$this->add_control(
			'box_bg',
			array(
				'label'     => esc_html__( 'Background', 'karyalokart-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .kla-countdown' => '--kla-box-bg: {{VALUE}};' ),
			)
		);
		$this->add_rule_color_control( '{{WRAPPER}} .kla-countdown', esc_html__( 'Border color', 'karyalokart-addons' ) );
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
				'selectors' => array( '{{WRAPPER}} .kla-countdown' => '--kla-align: {{VALUE}};' ),
			)
		);
		$this->end_controls_section();

		$this->register_text_styles(
			'section_style_text',
			array(
				'label'  => array( esc_html__( 'Text above', 'karyalokart-addons' ), '.kla-countdown__label' ),
				'number' => array( esc_html__( 'Numbers', 'karyalokart-addons' ), '.kla-countdown__value' ),
				'unit'   => array( esc_html__( 'Unit names', 'karyalokart-addons' ), '.kla-countdown__name' ),
			)
		);
	}

	/**
	 * @return array<string, string> Unit key => default (translated) name.
	 */
	private static function units(): array {
		return array(
			'd' => __( 'Days', 'karyalokart-addons' ),
			'h' => __( 'Hours', 'karyalokart-addons' ),
			'm' => __( 'Minutes', 'karyalokart-addons' ),
			's' => __( 'Seconds', 'karyalokart-addons' ),
		);
	}

	protected function render(): void {
		$s   = $this->get_settings_for_display();
		$raw = self::text( $s['end'] ?? '' );
		$end = '' !== $raw ? date_create_immutable( $raw, wp_timezone() ) : false;

		if ( ! $end ) {
			self::editor_hint( __( 'Countdown: pick the end date and time in the Content tab. Nothing is shown on the live page until you do.', 'karyalokart-addons' ) );
			return;
		}

		$left    = $end->getTimestamp() - time();
		$hide    = 'hide' === ( $s['after'] ?? '' );
		$message = self::text( $s['end_message'] ?? '' );
		$message = '' !== $message ? $message : __( 'This offer has ended.', 'karyalokart-addons' );

		if ( $left <= 0 && $hide ) {
			self::editor_hint( __( 'Countdown: the end time has passed, so the widget is hidden on the live page.', 'karyalokart-addons' ) );
			return;
		}

		$seconds = 'yes' === ( $s['show_seconds'] ?? '' );
		$values  = array(
			'd' => intdiv( max( 0, $left ), DAY_IN_SECONDS ),
			'h' => intdiv( max( 0, $left ) % DAY_IN_SECONDS, HOUR_IN_SECONDS ),
			'm' => intdiv( max( 0, $left ) % HOUR_IN_SECONDS, MINUTE_IN_SECONDS ),
			's' => max( 0, $left ) % MINUTE_IN_SECONDS,
		);
		$date    = wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), $end->getTimestamp() );
		$label   = self::text( $s['label'] ?? '' );
		$word    = self::text( $s['date_label'] ?? '' );
		/* translators: %s: date and time */
		$ends_on = '' !== $word ? $word . ' ' . $date : sprintf( __( 'Ends %s', 'karyalokart-addons' ), $date );
		?>
		<div class="kla-countdown" data-kla-end="<?php echo esc_attr( (string) ( $end->getTimestamp() * 1000 ) ); ?>" data-kla-after="<?php echo $hide ? 'hide' : 'message'; ?>">
			<?php if ( '' !== $label ) : ?>
				<p class="kla-countdown__label"><?php echo esc_html( $label ); ?></p>
			<?php endif; ?>
			<div class="kla-countdown__units" role="timer"<?php echo $left <= 0 ? ' hidden' : ''; ?>>
				<?php
				foreach ( self::units() as $key => $default ) :
					if ( 's' === $key && ! $seconds ) {
						continue;
					}
					$name = self::text( $s[ 'unit_' . $key ] ?? '' );
					?>
					<span class="kla-countdown__unit">
						<span class="kla-countdown__value" data-kla-unit="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( 'd' === $key ? (string) $values[ $key ] : sprintf( '%02d', $values[ $key ] ) ); ?></span>
						<span class="kla-countdown__name"><?php echo esc_html( '' !== $name ? $name : $default ); ?></span>
					</span>
				<?php endforeach; ?>
			</div>
			<p class="kla-countdown__date<?php echo 'yes' === ( $s['show_date'] ?? '' ) ? '' : ' kla-sr-only'; ?>"<?php echo $left <= 0 ? ' hidden' : ''; ?>><?php echo esc_html( $ends_on ); ?></p>
			<p class="kla-countdown__end"<?php echo $left > 0 ? ' hidden' : ''; ?>><?php echo esc_html( $message ); ?></p>
		</div>
		<?php
	}
}
