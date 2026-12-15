<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class DDL_Widget_Hero_Split extends DDL_Widget_Base {

	public function get_name()  { return 'ddl-hero-split'; }
	public function get_title() { return __( 'DDL Hero Split', 'ddl-widgets' ); }
	public function get_icon()  { return 'eicon-header'; }

	protected function register_controls() {
		$CM = \Elementor\Controls_Manager::class;

		// ── Content ──────────────────────────────────────────────────────────
		$this->start_controls_section( 'sec_badge', [ 'label' => 'Badge & Heading' ] );
			$this->add_control( 'tag_text', [ 'label' => 'Eyebrow Badge', 'type' => $CM::TEXT, 'default' => '', 'placeholder' => 'Western Sydney, NSW' ] );
			$this->add_control( 'h1_text',  [ 'label' => 'Heading (H1)',  'type' => $CM::TEXTAREA, 'default' => '', 'placeholder' => 'Support starts<br>with connection' ] );
			$this->add_control( 'subtitle', [ 'label' => 'Subtitle (accent)', 'type' => $CM::TEXT, 'default' => '', 'placeholder' => 'Empowering Communities' ] );
			$this->add_control( 'body',     [ 'label' => 'Body Text', 'type' => $CM::TEXTAREA, 'default' => '' ] );
		$this->end_controls_section();

		$this->start_controls_section( 'sec_buttons', [ 'label' => 'Buttons' ] );
			$this->add_control( 'btn1_text',  [ 'label' => 'Button 1 Text',  'type' => $CM::TEXT,   'default' => 'Find Support' ] );
			$this->add_control( 'btn1_url',   [ 'label' => 'Button 1 URL',   'type' => $CM::URL,    'default' => [ 'url' => '/find-support/' ] ] );
			$this->add_control( 'btn1_style', [ 'label' => 'Button 1 Style', 'type' => $CM::SELECT, 'default' => 'ddp-btn-p',  'options' => $this->btn_styles() ] );
			$this->add_control( 'btn1_size',  [ 'label' => 'Button 1 Size',  'type' => $CM::SELECT, 'default' => 'ddp-btn-sm', 'options' => $this->btn_sizes() ] );
			$this->add_control( 'btn1_pill',  [ 'label' => 'Button 1 Pill Shape', 'type' => $CM::SWITCHER, 'default' => '' ] );
			$this->add_control( 'btn2_text',  [ 'label' => 'Button 2 Text',  'type' => $CM::TEXT,   'default' => 'Get Involved' ] );
			$this->add_control( 'btn2_url',   [ 'label' => 'Button 2 URL',   'type' => $CM::URL,    'default' => [ 'url' => '/get-involved/' ] ] );
			$this->add_control( 'btn2_style', [ 'label' => 'Button 2 Style', 'type' => $CM::SELECT, 'default' => 'ddp-btn-g',  'options' => $this->btn_styles() ] );
			$this->add_control( 'btn2_size',  [ 'label' => 'Button 2 Size',  'type' => $CM::SELECT, 'default' => 'ddp-btn-sm', 'options' => $this->btn_sizes() ] );
			$this->add_control( 'btn2_pill',  [ 'label' => 'Button 2 Pill Shape', 'type' => $CM::SWITCHER, 'default' => '' ] );
		$this->end_controls_section();

		$this->start_controls_section( 'sec_pills', [ 'label' => 'Trust Pills' ] );
			$rep = new \Elementor\Repeater();
			$rep->add_control( 'text', [ 'label' => 'Pill Text', 'type' => $CM::TEXT, 'default' => 'ACNC Registered Charity' ] );
			$this->add_control( 'pills', [ 'label' => 'Pills', 'type' => $CM::REPEATER, 'fields' => $rep->get_controls(), 'default' => [], 'title_field' => '{{{ text }}}' ] );
		$this->end_controls_section();

		$this->start_controls_section( 'sec_image', [ 'label' => 'Hero Image & Badge' ] );
			$this->add_control( 'image',     [ 'label' => 'Hero Image', 'type' => $CM::MEDIA ] );
			$this->add_control( 'image_alt', [ 'label' => 'Image Alt Text', 'type' => $CM::TEXT, 'default' => '', 'placeholder' => 'Families taking part in a community activity' ] );
			$this->add_control( 'match_height', [
				'label'        => 'Match height of the text beside it',
				'description'  => 'On desktop the image stretches to the same height as the text block next to it (320px is the minimum). Switch off to use a fixed 320px image.',
				'type'         => $CM::SWITCHER,
				'label_on'     => 'On',
				'label_off'    => 'Off',
				'return_value' => 'yes',
				'default'      => 'yes',
			] );
			$this->add_control( 'badge_show', [ 'label' => 'Show Floating Badge', 'type' => $CM::SWITCHER, 'default' => '' ] );
			$this->add_control( 'badge_num',  [ 'label' => 'Badge Number/Stat', 'type' => $CM::TEXT, 'default' => '', 'condition' => [ 'badge_show' => 'yes' ] ] );
			$this->add_control( 'badge_txt',  [ 'label' => 'Badge Text', 'type' => $CM::TEXT, 'default' => '', 'condition' => [ 'badge_show' => 'yes' ] ] );
		$this->end_controls_section();

		// ── Style ─────────────────────────────────────────────────────────────
		$this->start_controls_section( 'style_bg', [ 'label' => 'Background', 'tab' => $CM::TAB_STYLE ] );
			$this->add_control( 'bg_start', [
				'label'       => 'Gradient Start Colour',
				'type'        => $CM::COLOR,
				'description' => 'Leave both empty to use the default gradient.',
			] );
			$this->add_control( 'bg_end', [
				'label' => 'Gradient End Colour',
				'type'  => $CM::COLOR,
			] );
			$this->add_control( 'bg_angle', [
				'label'   => 'Gradient Direction',
				'type'    => $CM::SELECT,
				'default' => '135deg',
				'options' => [
					'to right'       => 'Left → Right',
					'to bottom'      => 'Top → Bottom',
					'135deg'         => 'Diagonal (↘)',
					'to bottom left' => 'Diagonal (↙)',
				],
			] );
		$this->end_controls_section();

		$this->start_controls_section( 'style_text', [ 'label' => 'Text Colours', 'tab' => $CM::TAB_STYLE ] );
			$this->add_control( 'h1_color',       [ 'label' => 'Heading Colour',  'type' => $CM::COLOR ] );
			$this->add_control( 'subtitle_color',  [ 'label' => 'Subtitle Colour', 'type' => $CM::COLOR ] );
			$this->add_control( 'body_color',      [ 'label' => 'Body Colour',     'type' => $CM::COLOR ] );
			$this->add_control( 'tag_bg',          [ 'label' => 'Badge BG',        'type' => $CM::COLOR ] );
			$this->add_control( 'tag_color',       [ 'label' => 'Badge Text',      'type' => $CM::COLOR ] );
		$this->end_controls_section();

		$this->start_controls_section( 'style_pill', [ 'label' => 'Trust Pills', 'tab' => $CM::TAB_STYLE ] );
			$this->add_control( 'pill_bg',    [ 'label' => 'Pill Background', 'type' => $CM::COLOR ] );
			$this->add_control( 'pill_color', [ 'label' => 'Pill Text',       'type' => $CM::COLOR ] );
		$this->end_controls_section();
	}

	private function hero_btn_class( array $s, string $prefix ): string {
		$cls = 'ddp-brw-btn ' . ( $s[ "{$prefix}_style" ] ?: 'ddp-btn-p' );
		if ( ! empty( $s[ "{$prefix}_size" ] ) )           $cls .= ' ' . $s[ "{$prefix}_size" ];
		if ( 'yes' === ( $s[ "{$prefix}_pill" ] ?? '' ) )  $cls .= ' ddp-btn-pill';
		return $cls;
	}

	private function btn_styles() {
		return [
			'ddp-btn-p'  => 'Primary teal',
			'ddp-btn-g'  => 'Ghost (white outline)',
			'ddp-btn-dk' => 'Navy',
			'ddp-btn-ol' => 'Outline (light)',
			'ddp-btn-lt' => 'Soft sky',
		];
	}

	private function btn_sizes() {
		return [
			''           => 'Default',
			'ddp-btn-sm' => 'Small',
			'ddp-btn-lg' => 'Large',
		];
	}

	protected function render() {
		$s  = $this->get_settings_for_display();
		$id = $this->get_id();

		// Build gradient only when at least one colour is set
		$bg = '';
		if ( $s['bg_start'] || $s['bg_end'] ) {
			$start = $s['bg_start'] ?: $s['bg_end'];
			$end   = $s['bg_end']   ?: $s['bg_start'];
			$angle = $s['bg_angle'] ?: '135deg';
			$bg    = 'linear-gradient(' . esc_attr( $angle ) . ',' . esc_attr( $start ) . ',' . esc_attr( $end ) . ')';
		}

		$this->ddl_style( [
			'.ddp-hero-grad'     => [ 'background' => $bg ],
			'.ddp-hero-h1'       => [ 'color' => $s['h1_color'] ?: '' ],
			'.ddp-hero-subtitle' => [ 'color' => $s['subtitle_color'] ?: '' ],
			'.ddp-hero-body'     => [ 'color' => $s['body_color'] ?: '' ],
			'.ddp-tag'           => [ 'background' => $s['tag_bg'] ?: '', 'color' => $s['tag_color'] ?: '' ],
			'.ddp-pill'          => [ 'background' => $s['pill_bg'] ?: '', 'color' => $s['pill_color'] ?: '' ],
			// Flat look: no shadow on the floating figure badge over the image.
			'.ddp-img-badge'     => [ 'box-shadow' => 'none' ],
			// The theme also puts a large drop shadow behind the hero image.
			'.ddp-hero-img img'  => [ 'filter' => 'none' ],
		] );
		?>
		<style>
		<?php if ( 'yes' === ( $s['match_height'] ?? 'yes' ) ) : ?>
		/* Desktop (two columns, above 1024px): the image cell stretches to the row height set by the text, and the
		   image fills it. The image sits absolutely in its box, so its own size never makes the row taller. */
		@media(min-width:1025px){
			.elementor-element-<?php echo esc_attr( $id ); ?> .ddl-hs-imgcell{align-self:stretch;}
			.elementor-element-<?php echo esc_attr( $id ); ?> .ddl-hs-imgcell .ddp-hero-img{height:100%;min-height:320px;}
			.elementor-element-<?php echo esc_attr( $id ); ?> .ddl-hs-card{position:absolute;top:0;left:0;right:0;bottom:0;}
			.elementor-element-<?php echo esc_attr( $id ); ?> .ddl-hs-card img{height:100% !important;}
		}
		<?php endif; ?>
		/* Desktop: line the hero text up with the page content below. The sections use a 1200px box with 40px side padding,
		   so the hero uses a 1280px box with 40px side padding (the theme's 60px made the hero text sit 60px further in). */
		@media(min-width:1025px){
			.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-hero-split{max-width:1280px;padding-left:40px;padding-right:40px;}
		}
		/* Badge: shrink-wrap to text width — overrides any theme display:block */
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-tag{display:inline-block !important;max-width:fit-content !important;}
		/* Mobile: stack buttons full-width, centred text */
		@media(max-width:768px){
			.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-cta-row{flex-direction:column !important;align-items:stretch !important;gap:12px !important;}
			.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-cta-row .ddp-brw-btn{width:100% !important;text-align:center !important;box-sizing:border-box;}
		}
		</style>
		<div class="ddp-hero-grad">
			<div class="ddp-hero-split">
				<div class="ddp-hero-content">
					<?php if ( $s['tag_text'] ) : ?>
						<span class="ddp-tag"><?php echo esc_html( $s['tag_text'] ); ?></span>
					<?php endif; ?>
					<?php if ( $s['h1_text'] ) : ?><h1 class="ddp-hero-h1"><?php echo wp_kses_post( $s['h1_text'] ); ?></h1><?php endif; ?>
					<?php if ( $s['subtitle'] ) : ?>
						<div class="ddp-hero-subtitle"><?php echo esc_html( $s['subtitle'] ); ?></div>
					<?php endif; ?>
					<?php if ( $s['body'] ) : ?>
						<p class="ddp-hero-body"><?php echo esc_html( $s['body'] ); ?></p>
					<?php endif; ?>
					<div class="ddp-cta-row">
						<?php
						echo $this->ddl_btn( $s['btn1_text'], $s['btn1_url'], $this->hero_btn_class( $s, 'btn1' ) );
						echo $this->ddl_btn( $s['btn2_text'], $s['btn2_url'], $this->hero_btn_class( $s, 'btn2' ) );
						?>
					</div>
					<?php if ( ! empty( $s['pills'] ) ) : ?>
						<div class="ddp-trust-pills">
							<?php foreach ( $s['pills'] as $pill ) : ?>
								<span class="ddp-pill"><?php echo esc_html( $pill['text'] ); ?></span>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
				<div class="ddl-hs-imgcell">
					<?php if ( ! empty( $s['image']['url'] ) ) : ?>
						<div class="ddp-hero-img" style="position:relative;">
							<div class="ddl-hs-card" style="background:#fff;border-radius:20px;overflow:hidden;">
								<img src="<?php echo esc_url( $s['image']['url'] ); ?>"
								     alt="<?php echo esc_attr( $s['image_alt'] ); ?>"
								     style="width:100%;height:320px;object-fit:cover;display:block;">
							</div>
							<?php if ( 'yes' === $s['badge_show'] && $s['badge_num'] ) : ?>
								<div class="ddp-img-badge">
									<span class="ddp-img-badge-num"><?php echo esc_html( $s['badge_num'] ); ?></span>
									<span class="ddp-img-badge-txt"><?php echo esc_html( $s['badge_txt'] ); ?></span>
								</div>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
		<?php
	}
}
