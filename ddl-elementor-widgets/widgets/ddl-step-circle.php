<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Step Circle — ddp-step-circle-grid / ddp-step-c / ddp-step-c-num
 * 4-column circular numbered steps with a gradient connector line.
 */
class DDL_Widget_Step_Circle extends DDL_Widget_Base {

	public function get_name()  { return 'ddl-step-circle'; }
	public function get_title() { return __( 'DDL Step Circle', 'ddl-widgets' ); }
	public function get_icon()  { return 'eicon-circle'; }

	protected function register_controls() {
		$CM = \Elementor\Controls_Manager::class;

		$this->start_controls_section( 'sec_items', [ 'label' => 'Steps' ] );
			$rep = new \Elementor\Repeater();
			$rep->add_control( 'title', [ 'label' => 'Title',       'type' => $CM::TEXT,    'default' => 'Step Title' ] );
			$rep->add_control( 'desc',  [ 'label' => 'Description', 'type' => $CM::TEXTAREA ] );
			$this->add_control( 'items', [
				'label'       => 'Steps',
				'type'        => $CM::REPEATER,
				'fields'      => $rep->get_controls(),
				'default'     => [],
				'title_field' => '{{{ title }}}',
			] );
		$this->end_controls_section();

		$this->start_controls_section( 'style_circle', [ 'label' => 'Style', 'tab' => \Elementor\Controls_Manager::TAB_STYLE ] );
			$this->add_control( 'num_bg',     [ 'label' => 'Circle Background', 'type' => $CM::COLOR ] );
			$this->add_control( 'num_color',  [ 'label' => 'Number Colour',     'type' => $CM::COLOR ] );
			$this->add_control( 'title_color',[ 'label' => 'Title Colour',      'type' => $CM::COLOR ] );
			$this->add_control( 'desc_color', [ 'label' => 'Description',       'type' => $CM::COLOR ] );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();

		$this->ddl_style( [
			'.ddp-step-c-num'     => [
				'background' => $s['num_bg'] ?: '',
				'color'      => $s['num_color'] ?: '',
			],
			'.ddp-step-c h3'      => [ 'color' => $s['title_color'] ?: '' ],
			'.ddp-step-c p'       => [ 'color' => $s['desc_color'] ?: '' ],
		] );
		?>
		<div class="ddp-step-circle-grid">
			<?php foreach ( $s['items'] as $i => $item ) : ?>
				<div class="ddp-step-c">
					<div class="ddp-step-c-num"><span><?php echo ( $i + 1 ); ?></span></div>
					<h3><?php echo esc_html( $item['title'] ); ?></h3>
					<p><?php echo esc_html( $item['desc'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
		<?php
	}
}
