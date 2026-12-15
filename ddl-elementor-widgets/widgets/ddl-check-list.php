<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Check List — ddp-check-list / ddp-list-lbl
 * Green tick checklist with optional "What's Included:" label.
 */
class DDL_Widget_Check_List extends DDL_Widget_Base {

	public function get_name()  { return 'ddl-check-list'; }
	public function get_title() { return __( 'DDL Check List', 'ddl-widgets' ); }
	public function get_icon()  { return 'eicon-check-circle-o'; }

	protected function register_controls() {
		$CM = \Elementor\Controls_Manager::class;

		$this->start_controls_section( 'sec_items', [ 'label' => 'List Items' ] );
			$this->add_control( 'show_label',  [ 'label' => 'Show Label',  'type' => $CM::SWITCHER, 'default' => '' ] );
			$this->add_control( 'label_text',  [ 'label' => 'Label Text',  'type' => $CM::TEXT, 'default' => "What's Included:", 'condition' => [ 'show_label' => 'yes' ] ] );
			$rep = new \Elementor\Repeater();
			$rep->add_control( 'text', [ 'label' => 'Item Text', 'type' => $CM::TEXT, 'default' => 'List item' ] );
			$this->add_control( 'items', [
				'label'       => 'Items',
				'type'        => $CM::REPEATER,
				'fields'      => $rep->get_controls(),
				'default'     => [],
				'title_field' => '{{{ text }}}',
			] );
		$this->end_controls_section();

		$this->start_controls_section( 'style_list', [ 'label' => 'Style', 'tab' => \Elementor\Controls_Manager::TAB_STYLE ] );
			$this->add_control( 'tick_color',  [ 'label' => 'Tick Colour',  'type' => $CM::COLOR ] );
			$this->add_control( 'item_color',  [ 'label' => 'Item Text',    'type' => $CM::COLOR ] );
			$this->add_control( 'label_color', [ 'label' => 'Label Colour', 'type' => $CM::COLOR ] );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();

		$this->ddl_style( [
			'.ddp-check-list li::before' => [ 'color' => $s['tick_color'] ?: '' ],
			'.ddp-check-list li'         => [ 'color' => $s['item_color'] ?: '' ],
			'.ddp-list-lbl'              => [ 'color' => $s['label_color'] ?: '' ],
		] );
		?>
		<?php if ( 'yes' === $s['show_label'] && $s['label_text'] ) : ?>
			<div class="ddp-list-lbl"><?php echo esc_html( $s['label_text'] ); ?></div>
		<?php endif; ?>
		<ul class="ddp-check-list">
			<?php foreach ( $s['items'] as $item ) : ?>
				<li><?php echo esc_html( $item['text'] ); ?></li>
			<?php endforeach; ?>
		</ul>
		<?php
	}
}
