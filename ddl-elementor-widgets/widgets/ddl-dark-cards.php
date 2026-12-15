<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class DDL_Widget_Dark_Cards extends DDL_Widget_Base {

	public function get_name()  { return 'ddl-dark-cards'; }
	public function get_title() { return __( 'DDL Dark Section Cards', 'ddl-widgets' ); }
	public function get_icon()  { return 'eicon-dark-mode'; }

	protected function register_controls() {
		$CM = \Elementor\Controls_Manager::class;

		$this->start_controls_section( 'sec_heading', [ 'label' => 'Section Heading' ] );
			$this->add_control( 'heading',    [ 'label' => 'Heading',   'type' => $CM::TEXTAREA, 'default' => '', 'placeholder' => 'What donations could support' ] );
			$this->add_control( 'subheading', [ 'label' => 'Subheading','type' => $CM::TEXTAREA ] );
		$this->end_controls_section();

		$this->start_controls_section( 'sec_items', [ 'label' => 'Cards' ] );
			$rep = new \Elementor\Repeater();
			$rep->add_control( 'label',  [ 'label' => 'Label (small text)', 'type' => $CM::TEXT,    'default' => '' ] );
			$rep->add_control( 'number', [ 'label' => 'Number / Stat',      'type' => $CM::TEXT,    'default' => '' ] );
			$rep->add_control( 'note',   [ 'label' => 'Note / Description', 'type' => $CM::TEXTAREA ] );
			$this->add_control( 'items', [
				'label'       => 'Cards',
				'type'        => $CM::REPEATER,
				'fields'      => $rep->get_controls(),
				'default'     => [],
				'title_field' => '{{{ label }}} — {{{ number }}}',
			] );
			$this->add_control( 'columns',     [ 'label' => 'Columns',              'type' => $CM::SELECT, 'default' => '4', 'options' => [ '1'=>'1','2'=>'2','3'=>'3','4'=>'4' ] ] );
			$this->add_control( 'cols_tablet', [ 'label' => 'Columns (tablet ≤1024px)', 'type' => $CM::SELECT, 'default' => '2', 'options' => [ '1'=>'1','2'=>'2','3'=>'3' ] ] );
			$this->add_control( 'cols_mobile', [ 'label' => 'Columns (mobile ≤640px)',  'type' => $CM::SELECT, 'default' => '2', 'options' => [ '1'=>'1','2'=>'2' ] ] );
		$this->end_controls_section();

		$this->start_controls_section( 'style_dark', [ 'label' => 'Style', 'tab' => \Elementor\Controls_Manager::TAB_STYLE ] );
			$this->add_control( 'sec_bg_start',  [ 'label' => 'BG Gradient Start', 'type' => $CM::COLOR ] );
			$this->add_control( 'sec_bg_end',    [ 'label' => 'BG Gradient End',   'type' => $CM::COLOR ] );
			$this->add_control( 'heading_color', [ 'label' => 'Heading Colour',    'type' => $CM::COLOR ] );
			$this->add_control( 'card_bg',       [ 'label' => 'Card Background',   'type' => $CM::COLOR ] );
			$this->add_control( 'label_color',   [ 'label' => 'Label Colour',      'type' => $CM::COLOR ] );
			$this->add_control( 'num_color',     [ 'label' => 'Number Colour',     'type' => $CM::COLOR ] );
			$this->add_control( 'note_color',    [ 'label' => 'Note Colour',       'type' => $CM::COLOR ] );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();

		$bg = '';
		if ( $s['sec_bg_start'] && $s['sec_bg_end'] ) {
			$bg = 'linear-gradient(135deg,' . $s['sec_bg_start'] . ' 0%,' . $s['sec_bg_end'] . ' 100%)';
		} elseif ( $s['sec_bg_start'] ) {
			$bg = $s['sec_bg_start'];
		}

		$this->ddl_style( [
			'.ddp-dark-sec'       => [ 'background' => $bg ],
			'.ddp-dark-sec h2'    => [ 'color' => $s['heading_color'] ?: '' ],
			'.ddp-dark-card'      => [ 'background' => $s['card_bg'] ?: '' ],
			'.ddp-dark-card-lbl'  => [ 'color' => $s['label_color'] ?: '' ],
			'.ddp-dark-card-num'  => [ 'color' => $s['num_color'] ?: '' ],
			'.ddp-dark-card-note' => [ 'color' => $s['note_color'] ?: '' ],
		] );

		$this->ddl_grid_style( '.ddp-dark-grid', $s['columns'] ?: 4, $s['cols_tablet'] ?: 2, $s['cols_mobile'] ?: 2 );
		?>
		<div class="ddp-dark-sec">
			<div class="ddp-section">
				<?php if ( $s['heading'] || $s['subheading'] ) : ?>
					<div class="ddp-section-hd" style="margin-bottom:48px;">
						<?php if ( $s['heading'] ) : ?>
							<h2 style="color:#fff;"><?php echo wp_kses_post( $s['heading'] ); ?></h2>
						<?php endif; ?>
						<?php if ( $s['subheading'] ) : ?>
							<p style="color:rgba(255,255,255,0.68);"><?php echo wp_kses_post( $s['subheading'] ); ?></p>
						<?php endif; ?>
					</div>
				<?php endif; ?>
				<div class="ddp-dark-grid" style="display:grid;gap:24px;">
					<?php foreach ( $s['items'] as $item ) : ?>
						<div class="ddp-dark-card">
							<?php if ( $item['label'] ) : ?>
								<div class="ddp-dark-card-lbl"><?php echo esc_html( $item['label'] ); ?></div>
							<?php endif; ?>
							<div class="ddp-dark-card-num"><?php echo esc_html( $item['number'] ); ?></div>
							<?php if ( $item['note'] ) : ?>
								<div class="ddp-dark-card-note"><?php echo esc_html( $item['note'] ); ?></div>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
		<?php
	}
}
