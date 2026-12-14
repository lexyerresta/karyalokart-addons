<?php
namespace Karyalokart\Addons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

/**
 * Questions and answers on native details/summary: keyboard support and open state come from
 * the browser, and every answer stays in the page for search and find-in-page.
 */
class FAQAccordion extends Base {

	public function get_name(): string {
		return 'kla-faq-accordion';
	}

	public function get_title(): string {
		return esc_html__( 'FAQ Accordion', 'karyalokart-addons' );
	}

	public function get_icon(): string {
		return 'kla-icon kla-icon-faq-accordion';
	}

	public function get_keywords(): array {
		return array( 'faq', 'questions', 'answers', 'accordion', 'toggle', 'karyalokart' );
	}

	public function get_style_depends(): array {
		return array( 'kla-faq-accordion' );
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'section_items',
			array(
				'label' => esc_html__( 'Questions', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new Repeater();
		$repeater->add_control(
			'question',
			array(
				'label'       => esc_html__( 'Question', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
			)
		);
		$repeater->add_control(
			'answer',
			array(
				'label'   => esc_html__( 'Answer', 'karyalokart-addons' ),
				'type'    => Controls_Manager::WYSIWYG,
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->add_control(
			'items',
			array(
				'label'       => esc_html__( 'Questions and answers', 'karyalokart-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array( array() ),
				'title_field' => '{{{ question || "' . esc_js( __( 'New question', 'karyalokart-addons' ) ) . '" }}}',
				'description' => esc_html__( 'A question is shown only when both the question and the answer are filled in.', 'karyalokart-addons' ),
			)
		);

		$this->add_control(
			'question_tag',
			array(
				'label'       => esc_html__( 'Question HTML tag', 'karyalokart-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'h3',
				'options'     => array_merge(
					array_combine( array( 'h2', 'h3', 'h4', 'h5', 'h6' ), array( 'h2', 'h3', 'h4', 'h5', 'h6' ) ),
					array( 'span' => esc_html__( 'None (plain text)', 'karyalokart-addons' ) )
				),
				'description' => esc_html__( 'A heading tag lets screen reader users jump between questions.', 'karyalokart-addons' ),
				'separator'   => 'before',
			)
		);

		$this->add_control(
			'open_first',
			array(
				'label'        => esc_html__( 'First answer open on load', 'karyalokart-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
			)
		);

		$this->add_control(
			'exclusive',
			array(
				'label'        => esc_html__( 'Only one answer open at a time', 'karyalokart-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'description'  => esc_html__( 'Opening a question closes the others. Older browsers ignore this and let several stay open.', 'karyalokart-addons' ),
			)
		);

		$this->add_control(
			'schema',
			array(
				'label'        => esc_html__( 'Add FAQ structured data', 'karyalokart-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'description'  => esc_html__( 'Adds schema.org FAQPage markup for search engines. Turn it on for one FAQ widget per page only.', 'karyalokart-addons' ),
				'separator'    => 'before',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_items',
			array(
				'label' => esc_html__( 'Questions', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_rule_color_control( '{{WRAPPER}} .kla-faq' );

		$this->add_control(
			'toggle_color',
			array(
				'label'     => esc_html__( 'Plus and minus color', 'karyalokart-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .kla-faq__toggle' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_responsive_control(
			'question_padding',
			array(
				'label'      => esc_html__( 'Question row height', 'karyalokart-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em' ),
				'range'      => array( 'px' => array( 'max' => 48 ) ),
				'selectors'  => array( '{{WRAPPER}} .kla-faq' => '--kla-row-space: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->end_controls_section();

		$this->register_text_styles(
			'section_style_text',
			array(
				'question' => array( esc_html__( 'Questions', 'karyalokart-addons' ), '.kla-faq__question' ),
				'answer'   => array( esc_html__( 'Answers', 'karyalokart-addons' ), '.kla-faq__answer' ),
			)
		);
	}

	protected function render(): void {
		$s     = $this->get_settings_for_display();
		$items = array();
		foreach ( is_array( $s['items'] ?? null ) ? $s['items'] : array() as $row ) {
			$question = self::text( $row['question'] ?? '' );
			$answer   = is_string( $row['answer'] ?? null ) ? trim( $row['answer'] ) : '';
			if ( '' !== $question && '' !== trim( wp_strip_all_tags( $answer ) ) ) {
				$items[] = array( $question, $answer );
			}
		}

		if ( ! $items ) {
			self::editor_hint( __( 'FAQ Accordion: add a question with its answer in the Content tab. Nothing is shown on the live page until you do.', 'karyalokart-addons' ) );
			return;
		}

		$tag  = in_array( $s['question_tag'] ?? '', array( 'h2', 'h3', 'h4', 'h5', 'h6', 'span' ), true ) ? $s['question_tag'] : 'h3';
		$name = 'yes' === ( $s['exclusive'] ?? '' ) ? 'kla-faq-' . $this->get_id() : '';
		?>
		<div class="kla-faq">
			<?php foreach ( $items as $i => $item ) : ?>
				<details class="kla-faq__item"<?php echo 0 === $i && 'yes' === ( $s['open_first'] ?? '' ) ? ' open' : ''; ?><?php echo '' !== $name ? ' name="' . esc_attr( $name ) . '"' : ''; ?>>
					<summary class="kla-faq__summary">
						<<?php echo esc_html( $tag ); ?> class="kla-faq__question"><?php echo esc_html( $item[0] ); ?></<?php echo esc_html( $tag ); ?>>
						<span class="kla-faq__toggle" aria-hidden="true"></span>
					</summary>
					<div class="kla-faq__answer"><?php echo wp_kses_post( wpautop( $item[1] ) ); ?></div>
				</details>
			<?php endforeach; ?>
		</div>
		<?php
		if ( 'yes' === ( $s['schema'] ?? '' ) ) {
			self::render_schema( $items );
		}
	}

	private static function render_schema( array $items ): void {
		$data = array(
			'@context'   => 'https://schema.org',
			'@type'      => 'FAQPage',
			'mainEntity' => array_map(
				static function ( $item ) {
					return array(
						'@type'          => 'Question',
						'name'           => $item[0],
						'acceptedAnswer' => array(
							'@type' => 'Answer',
							'text'  => trim( wp_strip_all_tags( $item[1] ) ),
						),
					);
				},
				$items
			),
		);
		printf(
			'<script type="application/ld+json">%s</script>',
			wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP )
		);
	}
}
