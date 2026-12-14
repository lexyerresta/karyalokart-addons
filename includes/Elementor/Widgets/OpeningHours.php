<?php
namespace Karyalokart\Addons\Elementor\Widgets;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

/**
 * Opening hours per weekday. Day names come from WordPress, so they follow the site language, and the week
 * starts on the site's "Week starts on" day. "Open now" and today's row are worked out in the browser
 * against the site time zone, so a cached page never shows a stale status.
 */
class OpeningHours extends Base {

	const TIME = '/^([01]?\d|2[0-4])[:.]([0-5]\d)$/';

	public function get_name(): string {
		return 'kla-opening-hours';
	}

	public function get_title(): string {
		return esc_html__( 'Opening Hours', 'karyalokart-addons' );
	}

	public function get_icon(): string {
		return 'kla-icon kla-icon-opening-hours';
	}

	public function get_keywords(): array {
		return array( 'hours', 'opening', 'schedule', 'open', 'business', 'karyalokart' );
	}

	public function get_style_depends(): array {
		return array( 'kla-opening-hours' );
	}

	public function get_script_depends(): array {
		return array( 'kla-opening-hours' );
	}

	protected function register_controls(): void {
		global $wp_locale;

		$this->start_controls_section(
			'section_days',
			array(
				'label' => esc_html__( 'Hours', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'hours_help',
			array(
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Type times as 08:00 and 17:00 (24-hour). Leave a day empty to leave it out; switch on Closed to list it as closed. A closing time earlier than the opening time means past midnight.', 'karyalokart-addons' ),
				'content_classes' => 'elementor-descriptor',
			)
		);

		foreach ( range( 1, 7 ) as $n ) {
			$day = $n % 7;
			$this->add_control(
				'day_' . $day . '_heading',
				array(
					'label'     => $wp_locale ? $wp_locale->get_weekday( $day ) : (string) $day,
					'type'      => Controls_Manager::HEADING,
					'separator' => 'before',
				)
			);
			$this->add_control(
				'day_' . $day . '_closed',
				array(
					'label'        => esc_html__( 'Closed', 'karyalokart-addons' ),
					'type'         => Controls_Manager::SWITCHER,
					'return_value' => 'yes',
				)
			);
			$this->add_control(
				'day_' . $day . '_open',
				array(
					'label'       => esc_html__( 'Opens', 'karyalokart-addons' ),
					'type'        => Controls_Manager::TEXT,
					'placeholder' => '08:00',
					'condition'   => array( 'day_' . $day . '_closed!' => 'yes' ),
				)
			);
			$this->add_control(
				'day_' . $day . '_close',
				array(
					'label'       => esc_html__( 'Closes', 'karyalokart-addons' ),
					'type'        => Controls_Manager::TEXT,
					'placeholder' => '17:00',
					'condition'   => array( 'day_' . $day . '_closed!' => 'yes' ),
				)
			);
		}
		$this->end_controls_section();

		$this->start_controls_section(
			'section_options',
			array(
				'label' => esc_html__( 'Options', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);
		$this->add_control(
			'show_status',
			array(
				'label'        => esc_html__( 'Show "Open now" or "Closed now"', 'karyalokart-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);
		$this->add_control(
			'open_text',
			array(
				'label'       => esc_html__( 'Open now text', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'Open now', 'karyalokart-addons' ),
				'condition'   => array( 'show_status' => 'yes' ),
			)
		);
		$this->add_control(
			'closed_now_text',
			array(
				'label'       => esc_html__( 'Closed now text', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'Closed now', 'karyalokart-addons' ),
				'condition'   => array( 'show_status' => 'yes' ),
			)
		);
		$this->add_control(
			'closed_text',
			array(
				'label'       => esc_html__( 'Closed day text', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'Closed', 'karyalokart-addons' ),
			)
		);
		$this->add_control(
			'note',
			array(
				'label'       => esc_html__( 'Note below', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'Public holidays may differ.', 'karyalokart-addons' ),
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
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
		$this->add_rule_color_control( '{{WRAPPER}} .kla-hours' );
		$this->add_control(
			'today_bg',
			array(
				'label'     => esc_html__( 'Today background', 'karyalokart-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .kla-hours' => '--kla-today-bg: {{VALUE}};' ),
			)
		);
		$this->end_controls_section();

		$this->register_text_styles(
			'section_style_text',
			array(
				'day'    => array( esc_html__( 'Days', 'karyalokart-addons' ), '.kla-hours__day' ),
				'time'   => array( esc_html__( 'Times', 'karyalokart-addons' ), '.kla-hours__time' ),
				'status' => array( esc_html__( 'Open now', 'karyalokart-addons' ), '.kla-hours__status' ),
			)
		);
	}

	/**
	 * Minutes after midnight for "08:00" or "8.00"; null when it is not a time.
	 */
	private static function minutes( $value ): ?int {
		if ( ! preg_match( self::TIME, self::text( $value ), $m ) ) {
			return null;
		}
		$total = (int) $m[1] * 60 + (int) $m[2];
		return $total <= 1440 ? $total : null;
	}

	protected function render(): void {
		global $wp_locale;

		$s     = $this->get_settings_for_display();
		$start = (int) get_option( 'start_of_week', 1 );
		$rows  = array();
		for ( $i = 0; $i < 7; $i++ ) {
			$day    = ( $start + $i ) % 7;
			$closed = 'yes' === ( $s[ 'day_' . $day . '_closed' ] ?? '' );
			$open   = self::minutes( $s[ 'day_' . $day . '_open' ] ?? '' );
			$close  = self::minutes( $s[ 'day_' . $day . '_close' ] ?? '' );
			if ( $closed || ( null !== $open && null !== $close ) ) {
				$rows[] = array( $day, $closed, $open, $close );
			}
		}

		if ( ! $rows ) {
			self::editor_hint( __( 'Opening Hours: fill in the opening and closing time for at least one day, or mark it Closed. Nothing is shown on the live page until you do.', 'karyalokart-addons' ) );
			return;
		}

		$closed_text = self::text( $s['closed_text'] ?? '' );
		$closed_text = '' !== $closed_text ? $closed_text : __( 'Closed', 'karyalokart-addons' );
		$open_now    = self::text( $s['open_text'] ?? '' );
		$closed_now  = self::text( $s['closed_now_text'] ?? '' );
		$note        = self::text( $s['note'] ?? '' );
		$offset      = (int) round( wp_timezone()->getOffset( date_create_immutable( 'now' ) ) / 60 );
		$fmt         = static function ( int $minutes ): string {
			return sprintf( '%02d:%02d', intdiv( $minutes, 60 ) % 24 + ( 1440 === $minutes ? 24 : 0 ), $minutes % 60 );
		};
		?>
		<div class="kla-hours" data-kla-offset="<?php echo esc_attr( (string) $offset ); ?>">
			<?php if ( 'yes' === ( $s['show_status'] ?? '' ) ) : ?>
				<p class="kla-hours__status" hidden data-kla-open="<?php echo esc_attr( '' !== $open_now ? $open_now : __( 'Open now', 'karyalokart-addons' ) ); ?>" data-kla-closed="<?php echo esc_attr( '' !== $closed_now ? $closed_now : __( 'Closed now', 'karyalokart-addons' ) ); ?>"></p>
			<?php endif; ?>
			<dl class="kla-hours__list">
				<?php foreach ( $rows as $row ) : ?>
					<div class="kla-hours__row" data-kla-day="<?php echo esc_attr( (string) $row[0] ); ?>"<?php echo $row[1] ? '' : ' data-kla-from="' . esc_attr( (string) $row[2] ) . '" data-kla-to="' . esc_attr( (string) $row[3] ) . '"'; ?>>
						<dt class="kla-hours__day"><?php echo esc_html( $wp_locale ? $wp_locale->get_weekday( $row[0] ) : (string) $row[0] ); ?></dt>
						<dd class="kla-hours__time"><?php echo esc_html( $row[1] ? $closed_text : $fmt( $row[2] ) . "\u{2013}" . $fmt( $row[3] ) ); ?></dd>
					</div>
				<?php endforeach; ?>
			</dl>
			<?php if ( '' !== $note ) : ?>
				<p class="kla-hours__note"><?php echo esc_html( $note ); ?></p>
			<?php endif; ?>
		</div>
		<?php
	}
}
