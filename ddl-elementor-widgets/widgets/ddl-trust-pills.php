<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Trust Pills — ddp-trust-pills / ddp-pill
 * Horizontal row of credential pills (no tick; the theme's tick is hidden by the ddl-flat style).
 */
class DDL_Widget_Trust_Pills extends DDL_Widget_Base {

	public function get_name()  { return 'ddl-trust-pills'; }
	public function get_title() { return __( 'DDL Trust Pills', 'ddl-widgets' ); }
	public function get_icon()  { return 'eicon-tags'; }

	protected function register_controls() {
		$CM = \Elementor\Controls_Manager::class;

		$this->start_controls_section( 'sec_items', [ 'label' => 'Pills' ] );
			$rep = new \Elementor\Repeater();
			$rep->add_control( 'text', [ 'label' => 'Pill Text', 'type' => $CM::TEXT, 'default' => 'ACNC Registered Charity' ] );
			$this->add_control( 'items', [
				'label'       => 'Pills',
				'type'        => $CM::REPEATER,
				'fields'      => $rep->get_controls(),
				'default'     => [],
				'title_field' => '{{{ text }}}',
			] );
			$this->add_control( 'justify', [ 'label' => 'Justify', 'type' => $CM::SELECT, 'default' => 'flex-start', 'options' => [
				'flex-start' => 'Left',
				'center'     => 'Centre',
				'flex-end'   => 'Right',
			] ] );
		$this->end_controls_section();

		$this->start_controls_section( 'style_pills', [ 'label' => 'Style', 'tab' => \Elementor\Controls_Manager::TAB_STYLE ] );
			$this->add_control( 'pill_bg',    [ 'label' => 'Pill Background', 'type' => $CM::COLOR ] );
			$this->add_control( 'pill_color', [ 'label' => 'Pill Text',       'type' => $CM::COLOR ] );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();

		$this->ddl_style( [
			'.ddp-pill'        => [
				'background' => $s['pill_bg'] ?: '',
				'color'      => $s['pill_color'] ?: '',
			],
		] );

		$justify = esc_attr( $s['justify'] ?: 'flex-start' );
		?>
		<div class="ddp-trust-pills" style="justify-content:<?php echo $justify; ?>;">
			<?php foreach ( $s['items'] as $item ) : ?>
				<span class="ddp-pill"><?php echo esc_html( $item['text'] ); ?></span>
			<?php endforeach; ?>
		</div>
		<?php
	}
}
