<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class DDL_Widget_Stats_Bar extends DDL_Widget_Base {

	public function get_name()  { return 'ddl-stats-bar'; }
	public function get_title() { return __( 'DDL Stats Bar', 'ddl-widgets' ); }
	public function get_icon()  { return 'eicon-counter'; }

	protected function register_controls() {
		$CM = \Elementor\Controls_Manager::class;

		$this->start_controls_section( 'sec_items', [ 'label' => 'Stats' ] );
			$rep = new \Elementor\Repeater();
			$rep->add_control( 'number', [ 'label' => 'Number / Stat', 'type' => $CM::TEXT,   'default' => '' ] );
			$rep->add_control( 'num_style', [ 'label' => 'Number Colour', 'type' => $CM::SELECT, 'default' => 'green', 'options' => [ 'green' => 'Primary Teal', 'dark' => 'Navy' ] ] );
			$rep->add_control( 'label',  [ 'label' => 'Label',         'type' => $CM::TEXT,   'default' => '' ] );
			$this->add_control( 'items', [ 'label' => 'Stats', 'type' => $CM::REPEATER, 'fields' => $rep->get_controls(), 'default' => [], 'title_field' => '{{{ number }}} — {{{ label }}}' ] );
		$this->end_controls_section();

		$this->start_controls_section( 'style_stats', [ 'label' => 'Colours', 'tab' => \Elementor\Controls_Manager::TAB_STYLE ] );
			$this->add_control( 'wrap_bg',      [ 'label' => 'Background',        'type' => $CM::COLOR ] );
			$this->add_control( 'color_green',  [ 'label' => 'Number (teal)',     'type' => $CM::COLOR ] );
			$this->add_control( 'color_dark',   [ 'label' => 'Number (dark)',      'type' => $CM::COLOR ] );
			$this->add_control( 'label_color',  [ 'label' => 'Label Colour',       'type' => $CM::COLOR ] );
			$this->add_control( 'divider_color',[ 'label' => 'Divider Colour',     'type' => $CM::COLOR ] );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();

		$this->ddl_style( [
			// Rounded to the site's standard 16px card corner.
			'.ddp-stats-wrap'        => [ 'background' => $s['wrap_bg'] ?: '', 'border-radius' => DDL_Tokens::BANNER_RADIUS, 'overflow' => 'hidden' ],
			'.ddp-stat-num.green'    => [ 'color' => $s['color_green'] ?: '' ],
			'.ddp-stat-num.dark'     => [ 'color' => $s['color_dark'] ?: '' ],
			'.ddp-stat-lbl'          => [ 'color' => $s['label_color'] ?: '' ],
			'.ddp-stat'              => [ 'border-right-color' => $s['divider_color'] ?: '' ],
		] );
		?>
		<div class="ddp-stats-wrap">
			<?php foreach ( $s['items'] as $item ) : ?>
				<div class="ddp-stat">
					<span class="ddp-stat-num <?php echo esc_attr( $item['num_style'] ); ?>"><?php echo esc_html( $item['number'] ); ?></span>
					<span class="ddp-stat-lbl"><?php echo esc_html( $item['label'] ); ?></span>
				</div>
			<?php endforeach; ?>
		</div>
		<?php
	}
}
