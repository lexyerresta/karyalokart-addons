<?php
namespace Karyalokart\Addons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Karyalokart\Addons\Elementor\Button;

defined( 'ABSPATH' ) || exit;

/**
 * Scheduled departures as a table. Status is plain text the editor types: no countdowns,
 * no generated seat counts.
 */
class DepartureDates extends Base {

	public function get_name(): string {
		return 'kla-departure-dates';
	}

	public function get_title(): string {
		return esc_html__( 'Departure Dates', 'karyalokart-addons' );
	}

	public function get_icon(): string {
		return 'kla-icon kla-icon-departure-dates';
	}

	public function get_keywords(): array {
		return array( 'departure', 'dates', 'schedule', 'calendar', 'availability', 'booking', 'karyalokart' );
	}

	public function get_style_depends(): array {
		return array( 'kla-departure-dates' );
	}

	/**
	 * Hiding past dates depends on today's date, so the rendered HTML must not be cached.
	 * Elementor also asks the bare widget type (no id, no settings) while building editor config.
	 */
	protected function is_dynamic_content(): bool {
		if ( ! $this->get_id() ) {
			return false;
		}
		return 'yes' === $this->get_settings( 'hide_past' );
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'section_dates',
			array(
				'label' => esc_html__( 'Departures', 'karyalokart-addons' ),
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
			'start',
			array(
				'label'          => esc_html__( 'Departure date', 'karyalokart-addons' ),
				'type'           => Controls_Manager::DATE_TIME,
				'picker_options' => array( 'enableTime' => false ),
			)
		);
		$repeater->add_control(
			'end',
			array(
				'label'          => esc_html__( 'Return date (optional)', 'karyalokart-addons' ),
				'type'           => Controls_Manager::DATE_TIME,
				'picker_options' => array( 'enableTime' => false ),
			)
		);
		$repeater->add_control(
			'price',
			array(
				'label'       => esc_html__( 'Price (optional)', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'e.g. IDR 4,500,000', 'karyalokart-addons' ),
			)
		);
		$repeater->add_control(
			'status',
			array(
				'label'       => esc_html__( 'Status (optional)', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'e.g. Open for booking', 'karyalokart-addons' ),
				'description' => esc_html__( 'Write what is true today. Update it when it changes.', 'karyalokart-addons' ),
			)
		);
		$repeater->add_control(
			'closed',
			array(
				'label'        => esc_html__( 'Booking closed for this date', 'karyalokart-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'description'  => esc_html__( 'Hides the button on this row.', 'karyalokart-addons' ),
			)
		);
		$repeater->add_control(
			'link',
			array(
				'label'       => esc_html__( 'Booking link (optional)', 'karyalokart-addons' ),
				'type'        => Controls_Manager::URL,
				'placeholder' => 'https://',
				'options'     => array( 'url', 'is_external', 'nofollow' ),
				'dynamic'     => array( 'active' => true ),
			)
		);

		$this->add_control(
			'departures',
			array(
				'label'       => esc_html__( 'Dates', 'karyalokart-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array( array() ),
				'title_field' => '{{{ start ? start.slice( 0, 10 ) : "' . esc_js( __( 'No date yet', 'karyalokart-addons' ) ) . '" }}}',
			)
		);

		$this->add_control(
			'hide_past',
			array(
				'label'        => esc_html__( 'Hide dates that have passed', 'karyalokart-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'description'  => esc_html__( 'Uses the return date when there is one, and the site time zone. A page cache plugin may keep showing a passed date until its cache expires.', 'karyalokart-addons' ),
				'separator'    => 'before',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_labels',
			array(
				'label' => esc_html__( 'Column names and button', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'col_date',
			array(
				'label'   => esc_html__( 'Date column', 'karyalokart-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Dates', 'karyalokart-addons' ),
			)
		);
		$this->add_control(
			'col_price',
			array(
				'label'   => esc_html__( 'Price column', 'karyalokart-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Price', 'karyalokart-addons' ),
			)
		);
		$this->add_control(
			'col_status',
			array(
				'label'   => esc_html__( 'Status column', 'karyalokart-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Status', 'karyalokart-addons' ),
			)
		);
		$this->add_control(
			'cta_label',
			array(
				'label'   => esc_html__( 'Button text', 'karyalokart-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Book', 'karyalokart-addons' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_table',
			array(
				'label' => esc_html__( 'Table', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_rule_color_control( '{{WRAPPER}} .kla-departures' );

		$this->add_responsive_control(
			'cell_padding',
			array(
				'label'      => esc_html__( 'Row spacing', 'karyalokart-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em' ),
				'range'      => array( 'px' => array( 'max' => 40 ) ),
				'selectors'  => array( '{{WRAPPER}} .kla-departures' => '--kla-cell-space: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->end_controls_section();

		$this->register_text_styles(
			'section_style_text',
			array(
				'heading' => array( esc_html__( 'Heading', 'karyalokart-addons' ), '.kla-departures__heading' ),
				'head'    => array( esc_html__( 'Column names', 'karyalokart-addons' ), '.kla-departures__table th[scope="col"]' ),
				'date'    => array( esc_html__( 'Dates', 'karyalokart-addons' ), '.kla-departures__date' ),
				'cell'    => array( esc_html__( 'Price and status', 'karyalokart-addons' ), '.kla-departures__cell' ),
			)
		);

		Button::register_style_controls( $this, 'cta' );
	}

	/**
	 * @param mixed $value DATE_TIME control value, such as 2027-03-14 or 2027-03-14 00:00.
	 */
	private static function parse_date( $value ): ?\DateTimeImmutable {
		$value = self::text( $value );
		if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}/', $value ) ) {
			return null;
		}
		$date = \DateTimeImmutable::createFromFormat( '!Y-m-d', substr( $value, 0, 10 ), wp_timezone() );
		return $date ? $date : null;
	}

	private static function format_date( \DateTimeImmutable $date ): string {
		return wp_date( get_option( 'date_format' ), $date->getTimestamp(), wp_timezone() );
	}

	protected function render(): void {
		$s         = $this->get_settings_for_display();
		$hide_past = 'yes' === ( $s['hide_past'] ?? '' );
		$today     = new \DateTimeImmutable( 'today', wp_timezone() );
		$rows      = array();

		foreach ( is_array( $s['departures'] ?? null ) ? $s['departures'] : array() as $row ) {
			$start = self::parse_date( $row['start'] ?? '' );
			if ( ! $start ) {
				continue;
			}
			$end = self::parse_date( $row['end'] ?? '' );
			if ( $end && $end < $start ) {
				$end = null;
			}
			if ( $hide_past && ( $end ? $end : $start ) < $today ) {
				continue;
			}

			$dates = self::format_date( $start );
			if ( $end ) {
				/* translators: 1: departure date, 2: return date */
				$dates = sprintf( __( '%1$s to %2$s', 'karyalokart-addons' ), $dates, self::format_date( $end ) );
			}

			$rows[] = array(
				'sort'     => $start->getTimestamp(),
				'datetime' => $start->format( 'Y-m-d' ),
				'dates'    => $dates,
				'price'    => self::text( $row['price'] ?? '' ),
				'status'   => self::text( $row['status'] ?? '' ),
				'closed'   => 'yes' === ( $row['closed'] ?? '' ),
				'link'     => self::link( $row['link'] ?? null ),
			);
		}

		if ( ! $rows ) {
			self::editor_hint(
				$hide_past
					? __( 'Departure Dates: add a date in the Content tab. Dates that have passed are hidden, so nothing is shown on the live page now.', 'karyalokart-addons' )
					: __( 'Departure Dates: add a date in the Content tab. Nothing is shown on the live page until you do.', 'karyalokart-addons' )
			);
			return;
		}

		usort(
			$rows,
			static function ( $a, $b ) {
				return $a['sort'] <=> $b['sort'];
			}
		);

		$cta_label  = self::text( $s['cta_label'] ?? '' );
		$has_price  = (bool) array_filter( array_column( $rows, 'price' ), 'strlen' );
		$has_status = (bool) array_filter( array_column( $rows, 'status' ), 'strlen' );
		$has_action = '' !== $cta_label && array_filter(
			$rows,
			static function ( $row ) {
				return $row['link'] && ! $row['closed'];
			}
		);
		$heading    = self::text( $s['heading'] ?? '' );
		$tag        = self::title_tag( $s['title_tag'] ?? 'h3' );
		$heading_id = 'kla-departures-' . $this->get_id();
		$col_date   = self::text( $s['col_date'] ?? '' );
		$col_price  = self::text( $s['col_price'] ?? '' );
		$col_status = self::text( $s['col_status'] ?? '' );
		$col_date   = '' !== $col_date ? $col_date : __( 'Dates', 'karyalokart-addons' );
		$col_price  = '' !== $col_price ? $col_price : __( 'Price', 'karyalokart-addons' );
		$col_status = '' !== $col_status ? $col_status : __( 'Status', 'karyalokart-addons' );
		?>
		<div class="kla-departures">
			<?php if ( '' !== $heading ) : ?>
				<<?php echo esc_html( $tag ); ?> class="kla-departures__heading" id="<?php echo esc_attr( $heading_id ); ?>"><?php echo esc_html( $heading ); ?></<?php echo esc_html( $tag ); ?>>
			<?php endif; ?>
			<table class="kla-departures__table" role="table"<?php echo '' !== $heading ? ' aria-labelledby="' . esc_attr( $heading_id ) . '"' : ''; ?>>
				<thead role="rowgroup">
					<tr role="row">
						<th scope="col" role="columnheader"><?php echo esc_html( $col_date ); ?></th>
						<?php if ( $has_price ) : ?>
							<th scope="col" role="columnheader"><?php echo esc_html( $col_price ); ?></th>
						<?php endif; ?>
						<?php if ( $has_status ) : ?>
							<th scope="col" role="columnheader"><?php echo esc_html( $col_status ); ?></th>
						<?php endif; ?>
						<?php if ( $has_action ) : ?>
							<td class="kla-departures__action-head" role="cell"></td>
						<?php endif; ?>
					</tr>
				</thead>
				<tbody role="rowgroup">
					<?php foreach ( $rows as $row ) : ?>
						<tr role="row" class="kla-departures__row<?php echo $row['closed'] ? ' kla-departures__row--closed' : ''; ?>">
							<th scope="row" role="rowheader" class="kla-departures__date"><time datetime="<?php echo esc_attr( $row['datetime'] ); ?>"><?php echo esc_html( $row['dates'] ); ?></time></th>
							<?php if ( $has_price ) : ?>
								<td role="cell" class="kla-departures__cell" data-label="<?php echo esc_attr( $col_price ); ?>"><?php echo esc_html( $row['price'] ); ?></td>
							<?php endif; ?>
							<?php if ( $has_status ) : ?>
								<td role="cell" class="kla-departures__cell" data-label="<?php echo esc_attr( $col_status ); ?>"><?php echo esc_html( $row['status'] ); ?></td>
							<?php endif; ?>
							<?php if ( $has_action ) : ?>
								<?php if ( $row['link'] && ! $row['closed'] ) : ?>
								<td role="cell" class="kla-departures__action">
										<a class="kla-button kla-departures__cta"<?php echo $row['link']['attrs']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in Base::link(). ?>>
											<?php echo esc_html( $cta_label ); ?>
											<span class="kla-sr-only">: <?php echo esc_html( $row['dates'] ); ?></span>
											<?php
											if ( $row['link']['new_tab'] ) {
												echo self::new_tab_note(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in Base::new_tab_note().
											}
											?>
										</a>
								</td>
								<?php else : ?>
								<td role="cell" class="kla-departures__action kla-departures__action--none"></td>
								<?php endif; ?>
							<?php endif; ?>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
		<?php
	}
}
