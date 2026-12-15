<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class DDL_Widget_Feature_Grid extends DDL_Widget_Base {

	public function get_name()  { return 'ddl-feature-grid'; }
	public function get_title() { return __( 'DDL Feature Cards', 'ddl-widgets' ); }
	public function get_icon()  { return 'eicon-text-field'; }

	protected function register_controls() {
		$CM = \Elementor\Controls_Manager::class;

		$this->start_controls_section( 'sec_items', [ 'label' => 'Features' ] );
			$rep = new \Elementor\Repeater();
			$rep->add_control( 'icon',  [ 'label' => 'Icon',        'type' => $CM::ICONS, 'default' => [ 'value' => 'fas fa-check', 'library' => 'fa-solid' ] ] );
			$rep->add_control( 'title', [ 'label' => 'Title',       'type' => $CM::TEXT,  'default' => 'Feature Title' ] );
			$rep->add_control( 'desc',  [ 'label' => 'Description', 'type' => $CM::TEXTAREA ] );
			$this->add_control( 'items', [
				'label'       => 'Features',
				'type'        => $CM::REPEATER,
				'fields'      => $rep->get_controls(),
				'default'     => [],
				'title_field' => '{{{ title }}}',
			] );
			$this->add_control( 'columns',     [ 'label' => 'Columns',              'type' => $CM::SELECT, 'default' => '2', 'options' => [ '1'=>'1','2'=>'2','3'=>'3' ] ] );
			$this->add_control( 'cols_tablet', [ 'label' => 'Columns (tablet ≤1024px)', 'type' => $CM::SELECT, 'default' => '2', 'options' => [ '1'=>'1','2'=>'2','3'=>'3' ] ] );
			$this->add_control( 'cols_mobile', [ 'label' => 'Columns (mobile ≤640px)',  'type' => $CM::SELECT, 'default' => '1', 'options' => [ '1'=>'1','2'=>'2' ] ] );
		$this->end_controls_section();

		$this->start_controls_section( 'style_feat', [ 'label' => 'Style', 'tab' => \Elementor\Controls_Manager::TAB_STYLE ] );
			$this->add_control( 'card_bg',    [ 'label' => 'Card Background', 'type' => $CM::COLOR ] );
			$this->add_control( 'icon_bg',    [ 'label' => 'Icon Background', 'type' => $CM::COLOR ] );
			$this->add_control( 'icon_color', [ 'label' => 'Icon Colour',     'type' => $CM::COLOR ] );
			$this->add_control( 'title_color',[ 'label' => 'Title Colour',    'type' => $CM::COLOR ] );
			$this->add_control( 'desc_color', [ 'label' => 'Description',     'type' => $CM::COLOR ] );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();

		$this->ddl_style( [
			'.ddp-feat-card'                  => [ 'background' => $s['card_bg'] ?: '' ],
			'.ddp-feat-ic'                    => [ 'background' => $s['icon_bg'] ?: '' ],
			'.ddp-feat-ic i,.ddp-feat-ic svg' => [ 'color' => $s['icon_color'] ?: '' ],
			'.ddp-feat-card h4'               => [ 'color' => $s['title_color'] ?: '' ],
			'.ddp-feat-card p'                => [ 'color' => $s['desc_color'] ?: '' ],
		] );

		$this->ddl_grid_style( '.ddp-feat-grid', $s['columns'] ?: 2, $s['cols_tablet'] ?: 2, $s['cols_mobile'] ?: 1 );
		?>
		<div class="ddp-feat-grid">
			<?php foreach ( $s['items'] as $item ) : ?>
				<div class="ddp-feat-card">
					<div class="ddp-feat-ic"><?php echo $this->ddl_icon( $item['icon'] ); ?></div>
					<div>
						<h4><?php echo esc_html( $item['title'] ); ?></h4>
						<p><?php echo esc_html( $item['desc'] ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
		<?php
	}
}
