<?php
namespace Karyalokart\Addons\Elementor\Widgets;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

/**
 * Twelve-month strip. Each month the editor rates is drawn with a fill pattern and named in text,
 * so the rating never depends on color.
 */
class BestTime extends Base {

	const STATUSES = array( 'best', 'good', 'poor' );

	public function get_name(): string {
		return 'kla-best-time';
	}

	public function get_title(): string {
		return esc_html__( 'Best Time to Visit', 'karyalokart-addons' );
	}

	public function get_icon(): string {
		return 'kla-icon kla-icon-best-time';
	}

	public function get_keywords(): array {
		return array( 'season', 'month', 'weather', 'best time', 'calendar', 'climate', 'karyalokart' );
	}

	public function get_style_depends(): array {
		return array( 'kla-best-time' );
	}

	/**
	 * @return array<string, string> Status key => label typed in the widget, or its default.
	 */
	private static function status_labels( array $s ): array {
		$defaults = array(
			'best' => __( 'Best', 'karyalokart-addons' ),
			'good' => __( 'Good', 'karyalokart-addons' ),
			'poor' => __( 'Not recommended', 'karyalokart-addons' ),
		);
		$labels   = array();
		foreach ( $defaults as $key => $default ) {
			$typed          = self::text( $s[ 'label_' . $key ] ?? '' );
			$labels[ $key ] = '' !== $typed ? $typed : $default;
		}
		return $labels;
	}

	protected function register_controls(): void {
		global $wp_locale;

		$this->start_controls_section(
			'section_intro',
			array(
				'label' => esc_html__( 'Heading', 'karyalokart-addons' ),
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

		$this->end_controls_section();

		$this->start_controls_section(
			'section_months',
			array(
				'label' => esc_html__( 'Months', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'months_note',
			array(
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Rate the months you know about. Months left on "Not set" show an empty cell. A note appears in a list below the strip.', 'karyalokart-addons' ),
				'content_classes' => 'elementor-descriptor',
			)
		);

		$options = array(
			''     => esc_html__( 'Not set', 'karyalokart-addons' ),
			'best' => esc_html__( 'Best', 'karyalokart-addons' ),
			'good' => esc_html__( 'Good', 'karyalokart-addons' ),
			'poor' => esc_html__( 'Not recommended', 'karyalokart-addons' ),
		);

		for ( $m = 1; $m <= 12; $m++ ) {
			$this->add_control(
				'month_' . $m,
				array(
					'label'     => $wp_locale ? esc_html( $wp_locale->get_month( $m ) ) : (string) $m,
					'type'      => Controls_Manager::SELECT,
					'default'   => '',
					'options'   => $options,
					'separator' => 1 === $m ? 'none' : 'before',
				)
			);
			$this->add_control(
				'note_' . $m,
				array(
					'label'       => esc_html__( 'Note (optional)', 'karyalokart-addons' ),
					'type'        => Controls_Manager::TEXT,
					'label_block' => true,
					'placeholder' => esc_html__( 'e.g. Dry season, busy trails', 'karyalokart-addons' ),
				)
			);
		}

		$this->end_controls_section();

		$this->start_controls_section(
			'section_labels',
			array(
				'label' => esc_html__( 'Rating names', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		foreach ( $options as $key => $label ) {
			if ( '' === $key ) {
				continue;
			}
			$this->add_control(
				'label_' . $key,
				array(
					'label'       => $label,
					'type'        => Controls_Manager::TEXT,
					'placeholder' => $label,
					'description' => 'best' === $key ? esc_html__( 'Shown in the key below the strip and read out by screen readers.', 'karyalokart-addons' ) : '',
				)
			);
		}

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
				'label'          => esc_html__( 'Months per row', 'karyalokart-addons' ),
				'type'           => Controls_Manager::SELECT,
				'default'        => '12',
				'tablet_default' => '6',
				'mobile_default' => '4',
				'options'        => array(
					'12' => '12',
					'6'  => '6',
					'4'  => '4',
					'3'  => '3',
				),
				'selectors'      => array( '{{WRAPPER}} .kla-season' => '--kla-columns: {{VALUE}};' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_strip',
			array(
				'label' => esc_html__( 'Strip', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'bar_color',
			array(
				'label'       => esc_html__( 'Pattern color', 'karyalokart-addons' ),
				'type'        => Controls_Manager::COLOR,
				'description' => esc_html__( 'One color for all ratings: the patterns tell them apart.', 'karyalokart-addons' ),
				'selectors'   => array( '{{WRAPPER}} .kla-season' => '--kla-bar-color: {{VALUE}};' ),
			)
		);

		$this->add_responsive_control(
			'bar_height',
			array(
				'label'      => esc_html__( 'Bar height', 'karyalokart-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em' ),
				'range'      => array( 'px' => array( 'min' => 8, 'max' => 64 ) ),
				'selectors'  => array( '{{WRAPPER}} .kla-season' => '--kla-bar-height: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_rule_color_control( '{{WRAPPER}} .kla-season' );

		$this->end_controls_section();

		$this->register_text_styles(
			'section_style_text',
			array(
				'heading' => array( esc_html__( 'Heading', 'karyalokart-addons' ), '.kla-season__heading' ),
				'month'   => array( esc_html__( 'Month names', 'karyalokart-addons' ), '.kla-season__month' ),
				'key'     => array( esc_html__( 'Key', 'karyalokart-addons' ), '.kla-season__key' ),
				'note'    => array( esc_html__( 'Notes', 'karyalokart-addons' ), '.kla-season__notes' ),
			)
		);
	}

	protected function render(): void {
		global $wp_locale;

		$s      = $this->get_settings_for_display();
		$labels = self::status_labels( $s );
		$months = array();
		$used   = array();
		$notes  = array();

		for ( $m = 1; $m <= 12; $m++ ) {
			$status = in_array( $s[ 'month_' . $m ] ?? '', self::STATUSES, true ) ? $s[ 'month_' . $m ] : '';
			$note   = self::text( $s[ 'note_' . $m ] ?? '' );
			$name   = $wp_locale ? $wp_locale->get_month( $m ) : (string) $m;
			$abbrev = $wp_locale ? $wp_locale->get_month_abbrev( $name ) : (string) $m;

			$months[ $m ] = array( $name, $abbrev, $status );
			if ( '' !== $status ) {
				$used[ $status ] = true;
			}
			if ( '' !== $note ) {
				$notes[ $m ] = $note;
			}
		}

		if ( ! $used && ! $notes ) {
			self::editor_hint( __( 'Best Time to Visit: rate at least one month in the Content tab. Nothing is shown on the live page until you do.', 'karyalokart-addons' ) );
			return;
		}

		$heading = self::text( $s['heading'] ?? '' );
		$tag     = self::title_tag( $s['title_tag'] ?? 'h3' );
		?>
		<div class="kla-season">
			<?php if ( '' !== $heading ) : ?>
				<<?php echo esc_html( $tag ); ?> class="kla-season__heading"><?php echo esc_html( $heading ); ?></<?php echo esc_html( $tag ); ?>>
			<?php endif; ?>

			<ol class="kla-season__months" role="list">
				<?php foreach ( $months as $month ) : ?>
					<li class="kla-season__cell">
						<span class="kla-season__month" aria-hidden="true"><?php echo esc_html( $month[1] ); ?></span>
						<span class="kla-season__bar kla-season__bar--<?php echo esc_attr( '' !== $month[2] ? $month[2] : 'unset' ); ?>" aria-hidden="true"></span>
						<?php
						$spoken = $month[0];
						if ( '' !== $month[2] ) {
							/* translators: 1: month name, 2: rating such as Best */
							$spoken = sprintf( __( '%1$s: %2$s', 'karyalokart-addons' ), $month[0], $labels[ $month[2] ] );
						}
						?>
						<span class="kla-sr-only"><?php echo esc_html( $spoken ); ?></span>
					</li>
				<?php endforeach; ?>
			</ol>

			<?php if ( $used ) : ?>
				<ul class="kla-season__key" role="list" aria-hidden="true">
					<?php foreach ( self::STATUSES as $status ) : ?>
						<?php if ( isset( $used[ $status ] ) ) : ?>
							<li class="kla-season__key-item">
								<span class="kla-season__swatch kla-season__bar--<?php echo esc_attr( $status ); ?>"></span>
								<?php echo esc_html( $labels[ $status ] ); ?>
							</li>
						<?php endif; ?>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<?php if ( $notes ) : ?>
				<dl class="kla-season__notes">
					<?php foreach ( $notes as $m => $note ) : ?>
						<div class="kla-season__note">
							<dt><?php echo esc_html( $months[ $m ][0] ); ?></dt>
							<dd><?php echo esc_html( $note ); ?></dd>
						</div>
					<?php endforeach; ?>
				</dl>
			<?php endif; ?>
		</div>
		<?php
	}
}
