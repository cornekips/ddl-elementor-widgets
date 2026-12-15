<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * DDL FAQ. Five layouts (default: mint cards). The existing theme accordion FAQs are drawn
 * with the same markup by includes/class-ddl-faq-compat.php.
 */
class DDL_Widget_FAQ extends DDL_Widget_Base {

	public function get_name()  { return 'ddl-faq'; }
	public function get_title() { return __( 'DDL FAQ', 'ddl-widgets' ); }
	public function get_icon()  { return 'eicon-help-o'; }
	public function get_keywords() { return [ 'faq', 'questions', 'accordion', 'help' ]; }

	protected function register_controls() {
		$CM = \Elementor\Controls_Manager::class;

		$this->start_controls_section( 'sec_layout', [ 'label' => 'Layout' ] );
			$this->add_control( 'layout', [
				'label'   => 'Layout',
				'type'    => $CM::SELECT,
				'default' => DDL_FAQ_Renderer::DEFAULT_LAYOUT,
				'options' => DDL_FAQ_Renderer::LAYOUTS,
			] );
			$this->add_control( 'open_first', [
				'label'     => 'Open the first question',
				'type'      => $CM::SWITCHER,
				'default'   => 'yes',
				'condition' => [ 'layout!' => 'card-grid' ],
			] );
		$this->end_controls_section();

		$this->start_controls_section( 'sec_content', [ 'label' => 'Content' ] );
			// The FAQ standard heading is the one piece of standard copy the site uses on every FAQ.
			$this->add_control( 'badge_text', [ 'label' => 'Badge', 'type' => $CM::TEXT, 'default' => 'FAQs' ] );
			$this->add_control( 'heading', [ 'label' => 'Heading', 'type' => $CM::TEXTAREA, 'default' => 'Frequently Asked Questions' ] );
			$this->add_control( 'heading_tag', [ 'label' => 'Heading Tag', 'type' => $CM::SELECT, 'default' => 'h2', 'options' => [ 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4' ] ] );
			$this->ddl_text_control( 'intro', 'Intro Text', 'One short sentence under the heading (optional)', true );

			$rep = new \Elementor\Repeater();
			$rep->add_control( 'question', [ 'label' => 'Question', 'type' => $CM::TEXT, 'default' => '', 'label_block' => true ] );
			$rep->add_control( 'answer',   [ 'label' => 'Answer',   'type' => $CM::WYSIWYG, 'default' => '' ] );
			$this->add_control( 'items', [
				'label'       => 'Questions',
				'type'        => $CM::REPEATER,
				'fields'      => $rep->get_controls(),
				'default'     => [],
				'title_field' => '{{{ question }}}',
			] );
		$this->end_controls_section();

		$this->start_controls_section( 'sec_contact', [ 'label' => 'Contact and button', 'condition' => [ 'layout' => [ 'numbered-list', 'split-contact', 'card-grid' ] ] ] );
			$this->ddl_text_control( 'lead_text', 'Lead text', 'Still have a question? Contact Diversity Dreams (card grid) or Talk to our team (split)' );
			$this->add_control( 'show_phone', [ 'label' => 'Show phone number (split layout)', 'type' => $CM::SWITCHER, 'default' => 'yes', 'condition' => [ 'layout' => 'split-contact' ] ] );
			$this->ddl_text_control( 'hours_text', 'Opening hours line', 'Mon to Fri, 8 AM to 5 PM AEST', false );
			$this->add_control( 'btn_text', [ 'label' => 'Button text', 'type' => $CM::TEXT, 'default' => '' ] );
			$this->add_control( 'btn_url', [ 'label' => 'Button link', 'type' => $CM::URL, 'default' => [ 'url' => DDL_Tokens::CONTACT_URL ] ] );
			$this->add_control( 'btn_style', [ 'label' => 'Button style', 'type' => $CM::SELECT, 'default' => 'ddp-btn-p', 'options' => [
				'ddp-btn-p'  => 'Primary teal',
				'ddp-btn-dk' => 'Navy',
				'ddp-btn-ol' => 'Outline',
				'ddp-btn-lt' => 'Soft sky',
			] ] );
			$this->add_control( 'btn_size', [ 'label' => 'Button size', 'type' => $CM::SELECT, 'default' => 'ddp-btn-sm', 'options' => [
				'ddp-btn-sm' => 'Small',
				''           => 'Medium',
				'ddp-btn-lg' => 'Large',
			] ] );
			$this->add_control( 'btn_icon', [ 'label' => 'Button icon (optional, upload an SVG if you like)', 'type' => $CM::ICONS, 'skin' => 'inline', 'label_block' => false ] );
			$this->add_control( 'btn_icon_after', [ 'label' => 'Icon after the text', 'type' => $CM::SWITCHER, 'default' => 'yes', 'condition' => [ 'btn_icon[value]!' => '' ] ] );
		$this->end_controls_section();

		$this->start_controls_section( 'sec_icon', [ 'label' => 'Question icon', 'condition' => [ 'layout' => 'card-grid' ] ] );
			$this->add_control( 'card_icon', [
				'label'   => 'Icon on each card (choose any icon or upload an SVG)',
				'type'    => $CM::ICONS,
				'default' => [ 'value' => 'fas fa-question-circle', 'library' => 'fa-solid' ],
			] );
		$this->end_controls_section();

		$this->start_controls_section( 'style_sec', [ 'label' => 'Style', 'tab' => $CM::TAB_STYLE ] );
			$this->add_control( 'bg_color',       [ 'label' => 'Section background (blank: none, so it takes the colour of the section it sits in)', 'type' => $CM::COLOR ] );
			$this->add_control( 'heading_color',  [ 'label' => 'Heading colour',  'type' => $CM::COLOR ] );
			$this->add_control( 'question_color', [ 'label' => 'Question colour', 'type' => $CM::COLOR ] );
			$this->add_control( 'answer_color',   [ 'label' => 'Answer colour',   'type' => $CM::COLOR ] );
			$this->add_control( 'accent_color',   [ 'label' => 'Accent colour (icons and open borders)', 'type' => $CM::COLOR ] );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();

		$items = [];
		foreach ( (array) ( $s['items'] ?? [] ) as $it ) {
			if ( ! empty( $it['question'] ) ) {
				$items[] = [ $it['question'], $it['answer'] ?? '' ];
			}
		}
		if ( ! $items ) {
			if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
				echo '<div style="padding:24px;border:1px dashed #CFE8F5;border-radius:12px;color:#042F46;font:600 14px sans-serif;text-align:center;">Add your questions in the panel on the left.</div>';
			}
			return;
		}

		$btn_icon = ! empty( $s['btn_icon']['value'] ) ? $this->ddl_icon( $s['btn_icon'] ) : '';
		$phone    = ( 'split-contact' === $s['layout'] && 'yes' === ( $s['show_phone'] ?? '' ) ) ? DDL_Tokens::PHONE_DISPLAY : '';
		$btn_cls  = trim( $this->ddl_brw_class( $s['btn_style'] ?: 'ddp-btn-p', 'ddp-btn-p', $s['btn_size'] ?? 'ddp-btn-sm' ) );

		echo DDL_FAQ_Renderer::render( [ // phpcs:ignore WordPress.Security.EscapeOutput
			'layout'      => $s['layout'],
			'id'          => $this->get_id(),
			'badge'       => $s['badge_text'],
			'heading'     => $s['heading'],
			'heading_tag' => $s['heading_tag'],
			'intro'       => $s['intro'],
			'items'       => $items,
			'open_first'  => 'yes' === ( $s['open_first'] ?? '' ),
			'colours'     => [
				'bg'       => $s['bg_color'],
				'heading'  => $s['heading_color'],
				'question' => $s['question_color'],
				'answer'   => $s['answer_color'],
				'accent'   => $s['accent_color'],
			],
			'contact'     => [
				'lead'           => $s['lead_text'],
				'phone'          => $phone,
				'phone_tel'      => $phone ? DDL_Tokens::PHONE_TEL : '',
				'hours'          => $s['hours_text'],
				'btn_text'       => $s['btn_text'],
				'btn_url'        => $s['btn_url']['url'] ?? '',
				'btn_new_tab'    => ! empty( $s['btn_url']['is_external'] ),
				'btn_class'      => $btn_cls,
				'btn_icon_html'  => $btn_icon,
				'btn_icon_after' => 'yes' === ( $s['btn_icon_after'] ?? '' ),
			],
			'card_icon_html' => ! empty( $s['card_icon']['value'] ) ? $this->ddl_icon( $s['card_icon'] ) : '',
		] );
	}
}
