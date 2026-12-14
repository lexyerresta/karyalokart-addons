<?php
namespace Karyalokart\Addons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Icons_Manager;
use Karyalokart\Addons\Elementor\Button;

defined( 'ABSPATH' ) || exit;

class WhatsAppCTA extends Base {

	public function get_name(): string {
		return 'kla-whatsapp-cta';
	}

	public function get_title(): string {
		return esc_html__( 'WhatsApp CTA', 'karyalokart-addons' );
	}

	public function get_icon(): string {
		return 'kla-icon kla-icon-whatsapp-cta';
	}

	public function get_keywords(): array {
		return array( 'whatsapp', 'chat', 'contact', 'button', 'enquiry', 'cta', 'karyalokart' );
	}

	public function get_style_depends(): array {
		return array( 'kla-whatsapp-cta' );
	}

	/**
	 * Returns the number as digits only (country code first), or null if it cannot be a valid
	 * international number. E.164 allows at most 15 digits; 8 is the shortest real-world length.
	 */
	public static function normalize_phone( $raw ): ?string {
		if ( ! is_string( $raw ) ) {
			return null;
		}
		$raw = trim( $raw );
		if ( '' === $raw || ! preg_match( '/^\+?[0-9\s().\-]+$/', $raw ) ) {
			return null;
		}

		$digits = preg_replace( '/\D+/', '', $raw );
		if ( '+' !== $raw[0] && 0 === strpos( $digits, '00' ) ) {
			$digits = substr( $digits, 2 );
		}

		// A leading 0 is a local trunk prefix, so the country code is missing.
		if ( '' === $digits || '0' === $digits[0] ) {
			return null;
		}

		$length = strlen( $digits );
		return ( $length >= 8 && $length <= 15 ) ? $digits : null;
	}

	public static function build_url( string $digits, $message ): string {
		$url     = 'https://wa.me/' . $digits;
		$message = is_string( $message ) ? trim( $message ) : '';
		if ( '' !== $message ) {
			$url .= '?text=' . rawurlencode( $message );
		}
		return $url;
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'section_whatsapp',
			array(
				'label' => esc_html__( 'WhatsApp', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'phone',
			array(
				'label'       => esc_html__( 'WhatsApp number with country code', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'placeholder' => '+62 812 0000 0000',
				'description' => esc_html__( 'Start with the country code and drop the leading 0 of the local number. Spaces, dashes and brackets are removed for you.', 'karyalokart-addons' ),
			)
		);

		$this->add_control(
			'message',
			array(
				'label'       => esc_html__( 'Pre-filled message (optional)', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 3,
				'description' => esc_html__( 'Appears in the visitor\'s chat box. Nothing is sent until they press send.', 'karyalokart-addons' ),
			)
		);

		$this->add_control(
			'label',
			array(
				'label'     => esc_html__( 'Button text', 'karyalokart-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Chat with us on WhatsApp', 'karyalokart-addons' ),
				'separator' => 'before',
			)
		);

		$this->add_control(
			'icon',
			array(
				'label'   => esc_html__( 'Icon', 'karyalokart-addons' ),
				'type'    => Controls_Manager::ICONS,
				'default' => array(
					'value'   => 'fab fa-whatsapp',
					'library' => 'fa-brands',
				),
				'skin'    => 'inline',
			)
		);

		$this->add_control(
			'icon_position',
			array(
				'label'   => esc_html__( 'Icon position', 'karyalokart-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'before',
				'options' => array(
					'before' => esc_html__( 'Before the text', 'karyalokart-addons' ),
					'after'  => esc_html__( 'After the text', 'karyalokart-addons' ),
				),
			)
		);

		$this->add_control(
			'new_tab',
			array(
				'label'        => esc_html__( 'Open in a new tab', 'karyalokart-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'description'  => esc_html__( 'On computers WhatsApp opens in the browser or desktop app; a new tab keeps your page open.', 'karyalokart-addons' ),
			)
		);

		$this->add_responsive_control(
			'align',
			array(
				'label'                => esc_html__( 'Alignment', 'karyalokart-addons' ),
				'type'                 => Controls_Manager::CHOOSE,
				'options'              => array(
					'start'   => array(
						'title' => esc_html__( 'Start', 'karyalokart-addons' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center'  => array(
						'title' => esc_html__( 'Center', 'karyalokart-addons' ),
						'icon'  => 'eicon-text-align-center',
					),
					'end'     => array(
						'title' => esc_html__( 'End', 'karyalokart-addons' ),
						'icon'  => 'eicon-text-align-right',
					),
					'stretch' => array(
						'title' => esc_html__( 'Full width', 'karyalokart-addons' ),
						'icon'  => 'eicon-text-align-justify',
					),
				),
				'selectors_dictionary' => array(
					'start'   => 'justify-content: flex-start;',
					'center'  => 'justify-content: center;',
					'end'     => 'justify-content: flex-end;',
					'stretch' => '--kla-wa-width: 100%;',
				),
				'selectors'            => array( '{{WRAPPER}} .kla-whatsapp' => '{{VALUE}}' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_icon',
			array(
				'label' => esc_html__( 'Icon', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'icon_size',
			array(
				'label'      => esc_html__( 'Size', 'karyalokart-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em' ),
				'range'      => array(
					'px' => array(
						'min' => 10,
						'max' => 64,
					),
				),
				'selectors'  => array( '{{WRAPPER}} .kla-whatsapp__icon' => 'font-size: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'icon_gap',
			array(
				'label'      => esc_html__( 'Space between icon and text', 'karyalokart-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array( '{{WRAPPER}} .kla-button' => 'gap: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->end_controls_section();

		Button::register_style_controls( $this, 'button' );
	}

	protected function render(): void {
		$s      = $this->get_settings_for_display();
		$digits = self::normalize_phone( $s['phone'] ?? '' );

		if ( null === $digits ) {
			$entered = self::text( $s['phone'] ?? '' );
			self::editor_hint(
				'' === $entered
					? __( 'WhatsApp CTA: enter your WhatsApp number with the country code. The button stays hidden on the live page until the number is valid.', 'karyalokart-addons' )
					: __( 'WhatsApp CTA: this number cannot be used. Start with the country code (for Indonesia, 62), drop the leading 0, and use 8 to 15 digits. The button stays hidden on the live page until it is fixed.', 'karyalokart-addons' )
			);
			return;
		}

		$label   = self::text( $s['label'] ?? '' );
		$new_tab = 'yes' === ( $s['new_tab'] ?? '' );
		$after   = 'after' === ( $s['icon_position'] ?? 'before' );
		$icon    = '';
		if ( ! empty( $s['icon']['value'] ) ) {
			ob_start();
			Icons_Manager::render_icon( $s['icon'], array( 'aria-hidden' => 'true' ) );
			$icon = '<span class="kla-whatsapp__icon">' . ob_get_clean() . '</span>';
		}

		$aria = '';
		if ( '' === $label ) {
			$name = __( 'Chat on WhatsApp', 'karyalokart-addons' );
			if ( $new_tab ) {
				$name .= ' ' . __( '(opens in a new tab)', 'karyalokart-addons' );
			}
			$aria = sprintf( ' aria-label="%s"', esc_attr( $name ) );
		}
		?>
		<div class="kla-whatsapp">
			<a class="kla-button kla-whatsapp__button" href="<?php echo esc_url( self::build_url( $digits, $s['message'] ?? '' ) ); ?>"<?php echo $new_tab ? ' target="_blank" rel="noopener"' : ''; ?><?php echo $aria; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>>
				<?php
				if ( ! $after ) {
					echo $icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor icon markup.
				}
				if ( '' !== $label ) {
					printf( '<span class="kla-whatsapp__label">%s</span>', esc_html( $label ) );
				}
				if ( $after ) {
					echo $icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor icon markup.
				}
				if ( $new_tab ) {
					echo self::new_tab_note(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in Base::new_tab_note().
				}
				?>
			</a>
		</div>
		<?php
	}
}
