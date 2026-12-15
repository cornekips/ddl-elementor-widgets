<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class DDL_Widget_Step_Grid extends DDL_Widget_Base {

	public function get_name()  { return 'ddl-step-grid'; }
	public function get_title() { return __( 'DDL Step Cards', 'ddl-widgets' ); }
	public function get_icon()  { return 'eicon-number-field'; }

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
			$this->add_control( 'columns',     [ 'label' => 'Columns',              'type' => $CM::SELECT, 'default' => '4', 'options' => [ '1'=>'1','2'=>'2','3'=>'3','4'=>'4' ] ] );
			$this->add_control( 'cols_tablet', [ 'label' => 'Columns (tablet ≤1024px)', 'type' => $CM::SELECT, 'default' => '2', 'options' => [ '1'=>'1','2'=>'2','3'=>'3' ] ] );
			$this->add_control( 'cols_mobile', [ 'label' => 'Columns (mobile ≤640px)',  'type' => $CM::SELECT, 'default' => '1', 'options' => [ '1'=>'1','2'=>'2' ] ] );
		$this->end_controls_section();

		$this->start_controls_section( 'style_steps', [ 'label' => 'Style', 'tab' => \Elementor\Controls_Manager::TAB_STYLE ] );
			$this->add_control( 'num_bg',     [ 'label' => 'Number Background', 'type' => $CM::COLOR ] );
			$this->add_control( 'num_color',  [ 'label' => 'Number Colour',     'type' => $CM::COLOR ] );
			$this->add_control( 'title_color',[ 'label' => 'Title Colour',      'type' => $CM::COLOR ] );
			$this->add_control( 'desc_color', [ 'label' => 'Description',       'type' => $CM::COLOR ] );
			$this->add_control( 'card_bg',    [ 'label' => 'Card Background',   'type' => $CM::COLOR ] );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();

		$this->ddl_style( [
			// The theme draws a 4px green bar down the left of each card; it read as too loud, so it is switched off here.
			'.ddp-step'     => [ 'background' => $s['card_bg'] ?: '', 'border-left' => '0' ],
			'.ddp-step-num' => [
				'background' => $s['num_bg'] ?: '',
				'color'      => $s['num_color'] ?: '',
			],
			'.ddp-step h4'  => [ 'color' => $s['title_color'] ?: '' ],
			'.ddp-step p'   => [ 'color' => $s['desc_color'] ?: '' ],
		] );

		$this->ddl_grid_style( '.ddp-step-grid', $s['columns'] ?: 4, $s['cols_tablet'] ?: 2, $s['cols_mobile'] ?: 1 );
		?>
		<div class="ddp-step-grid">
			<?php foreach ( $s['items'] as $i => $item ) : ?>
				<div class="ddp-step">
					<div class="ddp-step-num"><?php echo ( $i + 1 ); ?></div>
					<h4><?php echo esc_html( $item['title'] ); ?></h4>
					<p><?php echo esc_html( $item['desc'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
		<?php
	}
}
