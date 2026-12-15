<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * DDL Hero Centered
 *
 * Single-column, centred hero/CTA band (badge → H1 → body → buttons → trust
 * pills) with an optional background image and an adjustable dark-green
 * overlay. Reuses the exact same .ddp-hero-content / .ddp-hero-h1 /
 * .ddp-hero-body / .ddp-cta-row classes the split hero widgets use, buttons
 * via the universal .ddp-brw-btn base + style/size/pill modifiers (same
 * system as ddl-hero-clean / ddl-hero-slider / ddl-button-row), and does
 * its own full-bleed viewport breakout (same technique as ddl-hero-slider)
 * so it always stretches edge-to-edge on mobile regardless of the parent
 * container's padding.
 */
class DDL_Widget_Hero_Centered extends DDL_Widget_Base {

	public function get_name()  { return 'ddl-hero-centered'; }
	public function get_title() { return __( 'DDL Hero Centered', 'ddl-widgets' ); }
	public function get_icon()  { return 'eicon-header'; }

	protected function register_controls() {
		$CM = \Elementor\Controls_Manager::class;

		// ── Content ──────────────────────────────────────────────────────────
		$this->start_controls_section( 'sec_heading', [ 'label' => 'Heading & Body' ] );
			$this->add_control( 'show_tag', [ 'label' => 'Show Eyebrow Badge', 'type' => $CM::SWITCHER, 'default' => 'yes' ] );
			$this->add_control( 'tag_text', [ 'label' => 'Badge Text', 'type' => $CM::TEXT, 'default' => '', 'placeholder' => 'Contact Us', 'condition' => [ 'show_tag' => 'yes' ] ] );
			$this->add_control( 'h1_text',  [ 'label' => 'Heading (H1)', 'type' => $CM::TEXTAREA, 'default' => '', 'placeholder' => 'Connect with Diversity Dreams' ] );
			$this->add_control( 'body',     [ 'label' => 'Body Text',    'type' => $CM::TEXTAREA, 'default' => '' ] );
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

		$this->start_controls_section( 'sec_background', [ 'label' => 'Background' ] );
			$this->add_control( 'bg_image', [ 'label' => 'Background Image', 'type' => $CM::MEDIA ] );
			$this->add_control( 'bg_position', [
				'label'   => 'Image Position',
				'type'    => $CM::SELECT,
				'default' => 'center center',
				'options' => [
					'center center' => 'Centre',
					'center top'    => 'Top',
					'center bottom' => 'Bottom',
				],
			] );
			$this->add_control( 'overlay_color', [
				'label'   => 'Overlay Colour',
				'type'    => $CM::COLOR,
				'default' => '#042F46',
			] );
			$this->add_control( 'overlay_opacity', [
				'label'       => 'Overlay Darkness (0 = image only · 100 = solid colour)',
				'type'        => $CM::NUMBER,
				'default'     => 78,
				'min'         => 0,
				'max'         => 100,
				'description' => 'Blends the overlay colour over the background image.',
			] );
			$this->add_control( 'min_height', [ 'label' => 'Min Height Desktop (px)', 'type' => $CM::NUMBER, 'default' => 460, 'min' => 200 ] );
			$this->add_control( 'min_height_mobile', [ 'label' => 'Min Height Mobile (px)', 'type' => $CM::NUMBER, 'default' => 420, 'min' => 200 ] );
		$this->end_controls_section();

		// ── Style ─────────────────────────────────────────────────────────────
		$this->start_controls_section( 'style_text', [ 'label' => 'Text Colours', 'tab' => $CM::TAB_STYLE ] );
			$this->add_control( 'h1_color',   [ 'label' => 'Heading Colour', 'type' => $CM::COLOR ] );
			$this->add_control( 'body_color', [ 'label' => 'Body Colour',    'type' => $CM::COLOR ] );
			$this->add_control( 'tag_bg',     [ 'label' => 'Badge Background', 'type' => $CM::COLOR, 'condition' => [ 'show_tag' => 'yes' ] ] );
			$this->add_control( 'tag_color',  [ 'label' => 'Badge Text',       'type' => $CM::COLOR, 'condition' => [ 'show_tag' => 'yes' ] ] );
		$this->end_controls_section();

		$this->start_controls_section( 'style_pill', [ 'label' => 'Trust Pills', 'tab' => $CM::TAB_STYLE ] );
			$this->add_control( 'pill_bg',    [ 'label' => 'Pill Background', 'type' => $CM::COLOR ] );
			$this->add_control( 'pill_color', [ 'label' => 'Pill Text',       'type' => $CM::COLOR ] );
		$this->end_controls_section();
	}

	/** Same universal button class builder as ddl-hero-clean / ddl-hero-slider. */
	private function hero_btn_class( array $s, string $prefix ): string {
		$cls = 'ddp-brw-btn ' . ( $s[ "{$prefix}_style" ] ?: 'ddp-btn-p' );
		if ( ! empty( $s[ "{$prefix}_size" ] ) )          $cls .= ' ' . $s[ "{$prefix}_size" ];
		if ( 'yes' === ( $s[ "{$prefix}_pill" ] ?? '' ) ) $cls .= ' ddp-btn-pill';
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
		$s   = $this->get_settings_for_display();
		$id  = $this->get_id();
		$uid = 'ddp-hero-c-' . $id;

		$bg_url    = ! empty( $s['bg_image']['url'] ) ? esc_url( $s['bg_image']['url'] ) : '';
		$bg_pos    = $s['bg_position'] ?: 'center center';
		$ov_color  = $s['overlay_color'] ?: '#042F46';
		$ov_opac   = isset( $s['overlay_opacity'] ) ? ( intval( $s['overlay_opacity'] ) / 100 ) : 0.78;
		$min_h     = max( 200, intval( $s['min_height'] ?: 460 ) );
		$min_h_mob = max( 200, intval( $s['min_height_mobile'] ?: 420 ) );

		$this->ddl_style( [
			'.ddp-hero-h1'   => [ 'color' => $s['h1_color'] ?: '' ],
			'.ddp-hero-body' => [ 'color' => $s['body_color'] ?: '' ],
			'.ddp-tag'       => [ 'background' => $s['tag_bg'] ?: '', 'color' => $s['tag_color'] ?: '' ],
			'.ddp-pill'      => [ 'background' => $s['pill_bg'] ?: '', 'color' => $s['pill_color'] ?: '' ],
		] );
		?>
		<style>
		/* ── Full-bleed breakout (all sides) — same technique as ddl-hero-slider ── */

		/* 1. Widget container itself */
		.elementor-element-<?php echo esc_attr( $id ); ?> > .elementor-widget-container{padding:0 !important;margin:0 !important;}

		/* 2. Walk up the Elementor v3 tree (section → container → column → widget-wrap) */
		.elementor-section:has(.elementor-element-<?php echo esc_attr( $id ); ?>){padding-top:0 !important;padding-bottom:0 !important;}
		.elementor-column:has(.elementor-element-<?php echo esc_attr( $id ); ?>) > .elementor-widget-wrap{padding:0 !important;}

		/* 3. Elementor v4 / Flexbox containers (e-con) */
		.e-con:has(.elementor-element-<?php echo esc_attr( $id ); ?>){padding-top:0 !important;padding-bottom:0 !important;}
		.e-con-inner:has(.elementor-element-<?php echo esc_attr( $id ); ?>){padding:0 !important;}

		/* 4. Horizontal viewport-width breakout (compensates for any leftover left/right padding on ancestors, incl. mobile) */
		#<?php echo esc_attr( $uid ); ?>{
			position:relative;overflow:hidden;
			width:100vw;
			left:50%;
			margin-left:-50vw;
		}

		/* ── Hero shell ───────────────────────────────────────────────────── */
		#<?php echo esc_attr( $uid ); ?> .ddp-hero-centered{
			position:relative;overflow:hidden;
			background-position:<?php echo esc_attr( $bg_pos ); ?>;background-size:cover;background-repeat:no-repeat;
			min-height:<?php echo $min_h; ?>px;
			display:flex;align-items:center;justify-content:center;
			padding:60px 24px;
			box-sizing:border-box;
		}
		#<?php echo esc_attr( $uid ); ?> .ddp-hero-centered-overlay{
			position:absolute;inset:0;pointer-events:none;
			background:<?php echo esc_attr( $ov_color ); ?>;opacity:<?php echo esc_attr( $ov_opac ); ?>;
		}
		#<?php echo esc_attr( $uid ); ?> .ddp-hero-centered-inner{position:relative;z-index:2;width:100%;max-width:720px;margin:0 auto;box-sizing:border-box;}
		#<?php echo esc_attr( $uid ); ?> .ddp-hero-content{align-items:center;text-align:center;}
		#<?php echo esc_attr( $uid ); ?> .ddp-tag{display:inline-block !important;max-width:fit-content !important;margin-bottom:20px;}
		#<?php echo esc_attr( $uid ); ?> .ddp-hero-h1{font-size:clamp(2rem,5vw,3.4rem);margin-bottom:18px;}
		#<?php echo esc_attr( $uid ); ?> .ddp-hero-body{max-width:560px;margin:0 auto 32px;}
		#<?php echo esc_attr( $uid ); ?> .ddp-cta-row{justify-content:center;margin-bottom:28px;}
		#<?php echo esc_attr( $uid ); ?> .ddp-trust-pills{justify-content:center;}

		/* ── Mobile ───────────────────────────────────────────────────────── */
		@media(max-width:768px){
			#<?php echo esc_attr( $uid ); ?> .ddp-hero-centered{min-height:<?php echo $min_h_mob; ?>px;padding:50px 20px;}
			#<?php echo esc_attr( $uid ); ?> .ddp-cta-row{flex-direction:column !important;align-items:stretch !important;gap:12px !important;}
			#<?php echo esc_attr( $uid ); ?> .ddp-cta-row .ddp-brw-btn{width:100% !important;text-align:center !important;box-sizing:border-box;}
		}
		</style>
		<div id="<?php echo esc_attr( $uid ); ?>">
			<div class="ddp-hero-centered"<?php echo $bg_url ? ' style="background-image:url(\'' . $bg_url . '\');"' : ''; ?>>
				<div class="ddp-hero-centered-overlay"></div>
				<div class="ddp-hero-centered-inner">
					<div class="ddp-hero-content">
						<?php if ( 'yes' === $s['show_tag'] && $s['tag_text'] ) : ?>
							<span class="ddp-tag"><?php echo esc_html( $s['tag_text'] ); ?></span>
						<?php endif; ?>
						<?php if ( $s['h1_text'] ) : ?><h1 class="ddp-hero-h1"><?php echo wp_kses_post( $s['h1_text'] ); ?></h1><?php endif; ?>
						<?php if ( $s['body'] ) : ?>
							<p class="ddp-hero-body"><?php echo esc_html( $s['body'] ); ?></p>
						<?php endif; ?>
						<div class="ddp-cta-row">
							<?php
							echo $this->ddl_btn( $s['btn1_text'], $s['btn1_url'], $this->hero_btn_class( $s, 'btn1' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
							echo $this->ddl_btn( $s['btn2_text'], $s['btn2_url'], $this->hero_btn_class( $s, 'btn2' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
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
				</div>
			</div>
		</div>
		<?php
	}
}
