<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class DDL_Widget_Choose_Grid extends DDL_Widget_Base {

	public function get_name()  { return 'ddl-choose-grid'; }
	public function get_title() { return __( 'DDL Choose Grid', 'ddl-widgets' ); }
	public function get_icon()  { return 'eicon-column'; }

	protected function register_controls() {
		$CM = \Elementor\Controls_Manager::class;

		$this->start_controls_section( 'sec_items', [ 'label' => 'Cards' ] );
			$rep = new \Elementor\Repeater();
			$rep->add_control( 'title', [ 'label' => 'Title',       'type' => $CM::TEXT,    'default' => 'Who Can Refer' ] );
			$rep->add_control( 'desc',  [ 'label' => 'Description', 'type' => $CM::TEXTAREA ] );
			$this->add_control( 'items', [
				'label'       => 'Cards',
				'type'        => $CM::REPEATER,
				'fields'      => $rep->get_controls(),
				'default'     => [],
				'title_field' => '{{{ title }}}',
			] );
			$this->add_control( 'columns',     [ 'label' => 'Columns',              'type' => $CM::SELECT, 'default' => '3', 'options' => [ '1'=>'1','2'=>'2','3'=>'3','4'=>'4' ] ] );
			$this->add_control( 'cols_tablet', [ 'label' => 'Columns (tablet ≤1024px)', 'type' => $CM::SELECT, 'default' => '2', 'options' => [ '1'=>'1','2'=>'2','3'=>'3' ] ] );
			$this->add_control( 'cols_mobile', [ 'label' => 'Columns (mobile ≤640px)',  'type' => $CM::SELECT, 'default' => '1', 'options' => [ '1'=>'1','2'=>'2' ] ] );
		$this->end_controls_section();

		$this->start_controls_section( 'style_choose', [ 'label' => 'Style', 'tab' => \Elementor\Controls_Manager::TAB_STYLE ] );
			$this->add_control( 'card_bg',    [ 'label' => 'Card Background', 'type' => $CM::COLOR ] );
			$this->add_control( 'dot_color',  [ 'label' => 'Dot Colour',      'type' => $CM::COLOR ] );
			$this->add_control( 'title_color',[ 'label' => 'Title Colour',    'type' => $CM::COLOR ] );
			$this->add_control( 'desc_color', [ 'label' => 'Description',     'type' => $CM::COLOR ] );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();

		$this->ddl_style( [
			'.ddp-choose-card'            => [ 'background' => $s['card_bg'] ?: '' ],
			// The dot beside each title is switched off (too busy), so the Dot Colour control no longer has anything to colour.
			'.ddp-choose-card h3::before' => [ 'display' => 'none' ],
			'.ddp-choose-card h3'         => [ 'color' => $s['title_color'] ?: '' ],
			'.ddp-choose-card p'          => [ 'color' => $s['desc_color'] ?: '' ],
		] );

		$this->ddl_grid_style( '.ddp-choose-grid', $s['columns'] ?: 3, $s['cols_tablet'] ?: 2, $s['cols_mobile'] ?: 1 );
		?>
		<div class="ddp-choose-grid">
			<?php foreach ( $s['items'] as $item ) : ?>
				<div class="ddp-choose-card">
					<h3><?php echo esc_html( $item['title'] ); ?></h3>
					<p><?php echo esc_html( $item['desc'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
		<?php
	}
}
