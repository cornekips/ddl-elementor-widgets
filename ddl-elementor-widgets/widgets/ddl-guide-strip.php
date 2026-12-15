<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Guide Strip — ddp-guide-strip
 * Light green gradient CTA strip with heading, description, and button row.
 */
class DDL_Widget_Guide_Strip extends DDL_Widget_Base {

	public function get_name()  { return 'ddl-guide-strip'; }
	public function get_title() { return __( 'DDL Guide Strip (Light CTA)', 'ddl-widgets' ); }
	public function get_icon()  { return 'eicon-banner'; }

	protected function register_controls() {
		$CM = \Elementor\Controls_Manager::class;

		$this->start_controls_section( 'sec_content', [ 'label' => 'Content' ] );
			$this->add_control( 'heading', [ 'label' => 'Heading',     'type' => $CM::TEXTAREA, 'default' => '', 'placeholder' => 'Not sure where to start?' ] );
			$this->add_control( 'desc',    [ 'label' => 'Description', 'type' => $CM::TEXTAREA, 'default' => '' ] );
			$rep = new \Elementor\Repeater();
			$rep->add_control( 'text',  [ 'label' => 'Button Text',  'type' => $CM::TEXT,   'default' => 'Get in Touch' ] );
			$rep->add_control( 'url',   [ 'label' => 'Button URL',   'type' => $CM::URL,    'default' => [ 'url' => '/contact-us/' ] ] );
			$rep->add_control( 'style', [ 'label' => 'Button Style', 'type' => $CM::SELECT, 'default' => 'ddp-btn-dk', 'options' => [
				'ddp-btn-dk' => 'Navy',
				'ddp-btn-p'  => 'Primary teal',
				'ddp-btn-ol' => 'Outline',
				'ddp-btn-lt' => 'Soft sky',
			] ] );
			$this->add_control( 'buttons', [
				'label'       => 'Buttons',
				'type'        => $CM::REPEATER,
				'fields'      => $rep->get_controls(),
				'default'     => [],
				'title_field' => '{{{ text }}}',
			] );
		$this->end_controls_section();

		$this->start_controls_section( 'style_guide', [ 'label' => 'Style', 'tab' => \Elementor\Controls_Manager::TAB_STYLE ] );
			$this->add_control( 'bg_start',     [ 'label' => 'Gradient Start', 'type' => $CM::COLOR, 'description' => 'Leave empty for the default light sky.' ] );
			$this->add_control( 'bg_end',       [ 'label' => 'Gradient End',   'type' => $CM::COLOR ] );
			$this->add_control( 'heading_color',[ 'label' => 'Heading Colour', 'type' => $CM::COLOR ] );
			$this->add_control( 'desc_color',   [ 'label' => 'Description',    'type' => $CM::COLOR ] );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();

		$bg = '';
		if ( $s['bg_start'] || $s['bg_end'] ) {
			$start = $s['bg_start'] ?: '#EAF6FB';
			$end   = $s['bg_end']   ?: '#CFE8F5';
			$bg    = 'linear-gradient(135deg,' . $start . ',' . $end . ')';
		}

		$this->ddl_style( [
			// Always 16px corners; an edge to edge banner gets a 16px gap each side so they show (see DDL_Tokens::BANNER_GUTTER).
			// 16px under the banner so stacked banners never touch (DDL_Tokens::BANNER_SPACE).
			'.ddp-guide-strip'    => [ 'background' => $bg, 'border-radius' => DDL_Tokens::BANNER_RADIUS, 'margin-left' => DDL_Tokens::BANNER_GUTTER, 'margin-right' => DDL_Tokens::BANNER_GUTTER, 'margin-bottom' => DDL_Tokens::BANNER_SPACE ],
			'.ddp-guide-strip h2' => [ 'color' => $s['heading_color'] ?: '' ],
			'.ddp-guide-strip p'  => [ 'color' => $s['desc_color'] ?: '' ],
		] );
		?>
		<div class="ddp-guide-strip">
			<div class="ddp-section" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:24px;">
				<div>
					<?php if ( $s['heading'] ) : ?>
						<h2><?php echo wp_kses_post( $s['heading'] ); ?></h2>
					<?php endif; ?>
					<?php if ( $s['desc'] ) : ?>
						<p><?php echo wp_kses_post( $s['desc'] ); ?></p>
					<?php endif; ?>
				</div>
				<?php if ( ! empty( $s['buttons'] ) ) : ?>
					<div class="ddp-guide-btns">
						<?php foreach ( $s['buttons'] as $btn ) :
							echo $this->ddl_btn( $btn['text'], $btn['url'], $this->ddl_brw_class( $btn['style'] ?? '', 'ddp-btn-dk' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
						endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}
}
