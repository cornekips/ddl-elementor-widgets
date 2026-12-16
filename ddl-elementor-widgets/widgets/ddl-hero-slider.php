<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * DDL Hero Slider
 * Full-width background-image hero carousel.
 * Each slide has its own background image + configurable dark overlay.
 * Vanilla JS — no external dependencies.
 */
class DDL_Widget_Hero_Slider extends DDL_Widget_Base {

	public function get_name()  { return 'ddl-hero-slider'; }
	public function get_title() { return __( 'DDL Hero Slider', 'ddl-widgets' ); }
	public function get_icon()  { return 'eicon-slider-full-screen'; }

	protected function register_controls() {
		$CM = \Elementor\Controls_Manager::class;

		// ── Slides repeater ───────────────────────────────────────────────────
		$this->start_controls_section( 'sec_slides', [ 'label' => 'Slides' ] );

		$rep = new \Elementor\Repeater();

		$rep->add_control( 'slide_label', [ 'label' => 'Slide Label (admin only)', 'type' => $CM::TEXT, 'default' => 'Slide' ] );

		$rep->add_control( 'bg_image', [ 'label' => 'Background Image', 'type' => $CM::MEDIA ] );

		$rep->add_control( 'bg_pos_y', [
			'label'       => 'Image Vertical Position',
			'type'        => $CM::SLIDER,
			'size_units'  => [ '%' ],
			'range'       => [
				'%' => [ 'min' => 0, 'max' => 100 ],
			],
			'default'     => [ 'unit' => '%', 'size' => 50 ],
			'description' => 'Drag to move the image up or down (0% = top of image, 100% = bottom).',
		] );

		$rep->add_control( 'overlay_opacity', [
			'label'   => 'Overlay Darkness (0 = none · 100 = black)',
			'type'    => $CM::NUMBER,
			'default' => 50,
			'min'     => 0,
			'max'     => 100,
		] );

		$rep->add_control( 'overlay_color', [
			'label'   => 'Overlay Colour',
			'type'    => $CM::COLOR,
			'default' => '#000000',
		] );

		$rep->add_control( 'show_tag', [
			'label'   => 'Show Eyebrow Badge',
			'type'    => $CM::SWITCHER,
			'default' => 'yes',
		] );

		$rep->add_control( 'tag_text', [
			'label'     => 'Badge Text',
			'type'      => $CM::TEXT,
			'default'   => 'Diversity Dreams',
			'condition' => [ 'show_tag' => 'yes' ],
		] );

		$rep->add_control( 'heading', [
			'label'   => 'Heading',
			'type'    => $CM::TEXTAREA,
			'default' => 'Support starts<br>with connection',
		] );

		$rep->add_control( 'subtitle', [
			'label'   => 'Subtitle',
			'type'    => $CM::TEXT,
			'default' => 'Empowering Communities',
		] );

		$rep->add_control( 'body', [
			'label'   => 'Body Text',
			'type'    => $CM::TEXTAREA,
			'default' => 'Diversity Dreams is a NSW charity helping people find community resources and developing welcoming ways for families to connect.',
		] );

		$rep->add_control( 'btn1_text',  [ 'label' => 'Button 1 Text',  'type' => $CM::TEXT,   'default' => 'Find Support' ] );
		$rep->add_control( 'btn1_url',   [ 'label' => 'Button 1 URL',   'type' => $CM::URL,    'default' => [ 'url' => '/find-support/' ] ] );
		$rep->add_control( 'btn1_style', [ 'label' => 'Button 1 Style', 'type' => $CM::SELECT, 'default' => 'ddp-btn-p',  'options' => $this->btn_styles() ] );
		$rep->add_control( 'btn1_size',  [ 'label' => 'Button 1 Size',  'type' => $CM::SELECT, 'default' => 'ddp-btn-sm', 'options' => $this->btn_sizes() ] );
		$rep->add_control( 'btn1_pill',  [ 'label' => 'Button 1 Pill Shape', 'type' => $CM::SWITCHER, 'default' => '' ] );
		$rep->add_control( 'btn2_text',  [ 'label' => 'Button 2 Text',  'type' => $CM::TEXT,   'default' => 'Get Involved' ] );
		$rep->add_control( 'btn2_url',   [ 'label' => 'Button 2 URL',   'type' => $CM::URL,    'default' => [ 'url' => '/get-involved/' ] ] );
		$rep->add_control( 'btn2_style', [ 'label' => 'Button 2 Style', 'type' => $CM::SELECT, 'default' => 'ddp-btn-g',  'options' => $this->btn_styles() ] );
		$rep->add_control( 'btn2_size',  [ 'label' => 'Button 2 Size',  'type' => $CM::SELECT, 'default' => 'ddp-btn-sm', 'options' => $this->btn_sizes() ] );
		$rep->add_control( 'btn2_pill',  [ 'label' => 'Button 2 Pill Shape', 'type' => $CM::SWITCHER, 'default' => '' ] );

		$this->add_control( 'slides', [
			'label'       => 'Slides',
			'type'        => $CM::REPEATER,
			'fields'      => $rep->get_controls(),
			'default'     => [
				[
					'slide_label'     => 'Slide 1',
					'heading'         => 'Support starts<br>with connection',
					'subtitle'        => 'Empowering Communities',
					'body'            => 'Diversity Dreams is a NSW charity helping people find community resources and developing welcoming ways for families to connect.',
					'tag_text'        => 'Diversity Dreams',
					'show_tag'        => 'yes',
					'overlay_opacity' => 50,
					'overlay_color'   => '#000000',
					'btn1_text'       => 'Find Support',
					'btn2_text'       => 'Get Involved',
				],
				[
					'slide_label'     => 'Slide 2',
					'heading'         => 'Little adventures.<br>New connections.',
					'subtitle'        => 'Mobile Nature and Play',
					'body'            => 'A proposed free outdoor playgroup in Cumberland for families with children aged 0 to 5.',
					'tag_text'        => 'Proposed pilot',
					'show_tag'        => 'yes',
					'overlay_opacity' => 50,
					'overlay_color'   => '#000000',
					'btn1_text'       => 'See the Pilot Plan',
					'btn2_text'       => 'Contact Us',
				],
			],
			'title_field' => '{{{ slide_label }}}',
		] );

		$this->end_controls_section();

		// ── Slider settings ───────────────────────────────────────────────────
		$this->start_controls_section( 'sec_slider', [ 'label' => 'Slider Settings' ] );

		$this->add_control( 'transition', [
			'label'   => 'Transition Effect',
			'type'    => $CM::SELECT,
			'default' => 'fade',
			'options' => [
				'fade'  => 'Fade',
				'slide' => 'Slide',
			],
		] );

		$this->add_control( 'autoplay', [
			'label'   => 'Auto Play',
			'type'    => $CM::SWITCHER,
			'default' => 'yes',
		] );

		$this->add_control( 'autoplay_delay', [
			'label'     => 'Auto Play Delay (ms)',
			'type'      => $CM::NUMBER,
			'default'   => 5000,
			'min'       => 1000,
			'max'       => 15000,
			'condition' => [ 'autoplay' => 'yes' ],
		] );

		$this->add_control( 'min_height', [
			'label'   => 'Min Height Desktop (px)',
			'type'    => $CM::NUMBER,
			'default' => 620,
			'min'     => 200,
		] );

		$this->add_control( 'min_height_mobile', [
			'label'   => 'Min Height Mobile (px)',
			'type'    => $CM::NUMBER,
			'default' => 480,
			'min'     => 200,
		] );

		$this->add_control( 'first_heading_h1', [
			'label'       => 'First Slide Heading as H1',
			'type'        => $CM::SWITCHER,
			'default'     => '',
			'description' => 'Turn on when this slider is the top of the page and the page has no other H1. Only the first slide becomes H1; the other slides stay H2.',
		] );

		$this->add_control( 'content_align', [
			'label'   => 'Content Alignment',
			'type'    => $CM::SELECT,
			'default' => 'left',
			'options' => [
				'left'   => 'Left',
				'center' => 'Centre',
			],
		] );

		$this->add_control( 'show_arrows', [
			'label'   => 'Show Arrows',
			'type'    => $CM::SWITCHER,
			'default' => 'yes',
		] );

		$this->add_control( 'show_dots', [
			'label'   => 'Show Dots',
			'type'    => $CM::SWITCHER,
			'default' => 'yes',
		] );

		$this->end_controls_section();

		// ── Style: Text ───────────────────────────────────────────────────────
		$this->start_controls_section( 'style_text', [ 'label' => 'Text Colours', 'tab' => $CM::TAB_STYLE ] );

		$this->add_control( 'h1_color', [
			'label'   => 'Heading Colour',
			'type'    => $CM::COLOR,
			'default' => '#ffffff',
		] );

		$this->add_control( 'subtitle_color', [
			'label'   => 'Subtitle Colour',
			'type'    => $CM::COLOR,
			'default' => '#FCB615',
		] );

		$this->add_control( 'body_color', [
			'label'   => 'Body Colour',
			'type'    => $CM::COLOR,
			'default' => 'rgba(255,255,255,0.88)',
		] );

		$this->add_control( 'tag_bg', [
			'label' => 'Badge Background',
			'type'  => $CM::COLOR,
		] );

		$this->add_control( 'tag_color', [
			'label' => 'Badge Text Colour',
			'type'  => $CM::COLOR,
		] );

		$this->end_controls_section();

		// ── Style: Navigation ─────────────────────────────────────────────────
		$this->start_controls_section( 'style_nav', [ 'label' => 'Navigation', 'tab' => $CM::TAB_STYLE ] );

		$this->add_control( 'arrow_bg', [
			'label'   => 'Arrow Button Background',
			'type'    => $CM::COLOR,
			'default' => 'rgba(255,255,255,0.15)',
		] );

		$this->add_control( 'arrow_color', [
			'label'   => 'Arrow Icon Colour',
			'type'    => $CM::COLOR,
			'default' => '#ffffff',
		] );

		$this->add_control( 'dot_color', [
			'label'   => 'Dot Colour (inactive)',
			'type'    => $CM::COLOR,
			'default' => 'rgba(255,255,255,0.45)',
		] );

		$this->add_control( 'dot_active_color', [
			'label'   => 'Dot Colour (active)',
			'type'    => $CM::COLOR,
			'default' => '#1C768C',
		] );

		$this->end_controls_section();
	}

	private function slide_btn_class( array $slide, string $prefix ): string {
		$cls = 'ddp-brw-btn ' . ( $slide[ "{$prefix}_style" ] ?: 'ddp-btn-p' );
		if ( ! empty( $slide[ "{$prefix}_size" ] ) )          $cls .= ' ' . $slide[ "{$prefix}_size" ];
		if ( 'yes' === ( $slide[ "{$prefix}_pill" ] ?? '' ) ) $cls .= ' ddp-btn-pill';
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
		$uid = 'ddp-slider-' . $id;

		$slides      = $s['slides'] ?? [];
		$transition  = $s['transition'] === 'slide' ? 'slide' : 'fade';
		$autoplay    = $s['autoplay'] === 'yes';
		$delay       = max( 1000, intval( $s['autoplay_delay'] ?: 5000 ) );
		$min_h       = max( 200, intval( $s['min_height'] ?: 620 ) );
		$min_h_mob   = max( 200, intval( $s['min_height_mobile'] ?: 480 ) );
		$align       = $s['content_align'] === 'center' ? 'center' : 'left';
		$show_arrows = 'yes' === $s['show_arrows'];
		$show_dots   = 'yes' === $s['show_dots'];

		$h1_col  = $s['h1_color'] ?: '#ffffff';
		$sub_col = $s['subtitle_color'] ?: '#FCB615';
		$bod_col = $s['body_color'] ?: 'rgba(255,255,255,0.88)';
		$tag_bg  = $s['tag_bg'] ?: '';
		$tag_col = $s['tag_color'] ?: '';
		$arr_bg  = $s['arrow_bg'] ?: 'rgba(255,255,255,0.15)';
		$arr_col = $s['arrow_color'] ?: '#ffffff';
		$dot_col = $s['dot_color'] ?: 'rgba(255,255,255,0.45)';
		$dot_act = $s['dot_active_color'] ?: '#1C768C';

		if ( empty( $slides ) ) {
			return;
		}
		?>
		<style>
		/* ── Full-bleed breakout (all sides) ─────────────────────────────── */

		/* 1. Widget container itself */
		.elementor-element-<?php echo esc_attr( $id ); ?> > .elementor-widget-container{padding:0 !important;margin:0 !important;}

		/* 2. Walk up the Elementor v3 tree (section → container → column → widget-wrap) */
		.elementor-section:has(.elementor-element-<?php echo esc_attr( $id ); ?>){padding-top:0 !important;padding-bottom:0 !important;}
		.elementor-column:has(.elementor-element-<?php echo esc_attr( $id ); ?>) > .elementor-widget-wrap{padding:0 !important;}

		/* 3. Elementor v4 / Flexbox containers (e-con) */
		.e-con:has(.elementor-element-<?php echo esc_attr( $id ); ?>){padding-top:0 !important;padding-bottom:0 !important;}
		.e-con-inner:has(.elementor-element-<?php echo esc_attr( $id ); ?>){padding:0 !important;}

		/* 3b. Theme's #ddl-header-offset rule (sticky/transparent header spacer) adds a
		   130px top padding to the page's first section/container unless the body carries
		   a "ddl-has-hero" class. Pages using this slider don't get that class, so we
		   neutralise the exact same selector here — matching its specificity — for the
		   specific section/container that holds this slider. */
		@media(min-width:1025px){
			body:not(.ddl-has-hero) .elementor[data-elementor-type="wp-page"] > .elementor-section:first-child:has(#<?php echo esc_attr( $uid ); ?>),
			body:not(.ddl-has-hero) .elementor[data-elementor-type="wp-page"] > .e-con:first-child:has(#<?php echo esc_attr( $uid ); ?>){
				padding-top:0 !important;
			}
		}

		/* 4. Horizontal viewport-width breakout (compensates for any leftover left/right padding) */
		#<?php echo esc_attr( $uid ); ?>{
			position:relative;overflow:hidden;
			width:100vw;
			left:50%;
			margin-left:-50vw;
		}
		/* ── Slider shell ─────────────────────────────────────────────────── */
		/* CSS-grid stack — all slides occupy the same cell so height is natural */
		#<?php echo esc_attr( $uid ); ?> .ddp-slider-track{display:grid;overflow:hidden;}
		#<?php echo esc_attr( $uid ); ?> .ddp-slide{
			grid-column:1;grid-row:1;
			min-height:<?php echo $min_h; ?>px;
			background-size:cover;background-position:center center;background-repeat:no-repeat;
			display:flex;align-items:center;
		}

		/* ── Fade transition ──────────────────────────────────────────────── */
		<?php if ( $transition === 'fade' ) : ?>
		#<?php echo esc_attr( $uid ); ?> .ddp-slide{opacity:0;transition:opacity 0.75s ease;pointer-events:none;}
		#<?php echo esc_attr( $uid ); ?> .ddp-slide.ddp-active{opacity:1;pointer-events:auto;}
		<?php endif; ?>

		/* ── Slide (translateX) transition ────────────────────────────────── */
		<?php if ( $transition === 'slide' ) : ?>
		#<?php echo esc_attr( $uid ); ?> .ddp-slide{
			opacity:0;pointer-events:none;
			transform:translateX(100%);
			transition:transform 0.65s cubic-bezier(0.25,0.46,0.45,0.94), opacity 0s 0.65s;
		}
		#<?php echo esc_attr( $uid ); ?> .ddp-slide.ddp-active{
			opacity:1;pointer-events:auto;
			transform:translateX(0);
			transition:transform 0.65s cubic-bezier(0.25,0.46,0.45,0.94), opacity 0s;
		}
		#<?php echo esc_attr( $uid ); ?> .ddp-slide.ddp-leaving-left{transform:translateX(-100%);}
		#<?php echo esc_attr( $uid ); ?> .ddp-slide.ddp-leaving-right{transform:translateX(100%);}
		<?php endif; ?>

		/* ── Overlay ──────────────────────────────────────────────────────── */
		#<?php echo esc_attr( $uid ); ?> .ddp-slide-overlay{position:absolute;inset:0;pointer-events:none;}

		/* ── Content ──────────────────────────────────────────────────────── */
		#<?php echo esc_attr( $uid ); ?> .ddp-slide-inner{
			position:relative;z-index:2;width:100%;
			max-width:1200px;margin:0 auto;
			padding:140px 60px 100px;
			text-align:<?php echo esc_attr( $align ); ?>;
			box-sizing:border-box;
		}
		#<?php echo esc_attr( $uid ); ?> .ddp-hero-content{
			max-width:<?php echo $align === 'center' ? '740' : '600'; ?>px;
			<?php echo $align === 'center' ? 'margin:0 auto;' : ''; ?>
		}
		#<?php echo esc_attr( $uid ); ?> .ddp-tag{
			display:inline-block !important;
			max-width:fit-content !important;
			<?php echo $tag_bg  ? 'background:' . esc_attr( $tag_bg )  . ' !important;' : ''; ?>
			<?php echo $tag_col ? 'color:'      . esc_attr( $tag_col ) . ' !important;' : ''; ?>
		}
		#<?php echo esc_attr( $uid ); ?> .ddp-hero-h1{color:<?php echo esc_attr( $h1_col ); ?>;}
		/* The theme forces every h1 to 28.8px / 700 with !important. When the first
		   slide heading is an h1, match it to the h2 slides so all slides look the same. */
		#<?php echo esc_attr( $uid ); ?> h1.ddp-hero-h1{font-size:clamp(1.9rem,3.5vw,2.9rem) !important;line-height:1.15 !important;font-weight:600 !important;}
		@media (max-width:767px){#<?php echo esc_attr( $uid ); ?> h1.ddp-hero-h1{font-size:1.9rem !important;}}
		#<?php echo esc_attr( $uid ); ?> .ddp-hero-subtitle{color:<?php echo esc_attr( $sub_col ); ?>;}
		#<?php echo esc_attr( $uid ); ?> .ddp-hero-body{color:<?php echo esc_attr( $bod_col ); ?>;}

		/* ── Navigation bar ───────────────────────────────────────────────── */
		#<?php echo esc_attr( $uid ); ?> .ddp-slider-nav{
			position:absolute;bottom:32px;left:0;right:0;z-index:10;
			display:flex;align-items:center;justify-content:center;gap:14px;
		}
		#<?php echo esc_attr( $uid ); ?> .ddp-slider-arrow{
			background:<?php echo esc_attr( $arr_bg ); ?>;
			border:1px solid rgba(255,255,255,0.25);
			color:<?php echo esc_attr( $arr_col ); ?>;
			width:42px;height:42px;border-radius:50%;
			cursor:pointer;display:flex;align-items:center;justify-content:center;
			font-size:22px;line-height:1;
			transition:background 0.2s,transform 0.15s;
			padding:0;
		}
		#<?php echo esc_attr( $uid ); ?> .ddp-slider-arrow:hover{
			background:rgba(255,255,255,0.3);
			transform:scale(1.08);
		}
		#<?php echo esc_attr( $uid ); ?> .ddp-slider-dots{display:flex;gap:8px;align-items:center;}
		#<?php echo esc_attr( $uid ); ?> .ddp-slider-dot{
			width:8px;height:8px;border-radius:50%;
			cursor:pointer;transition:all 0.3s ease;
			background:<?php echo esc_attr( $dot_col ); ?>;
		}
		#<?php echo esc_attr( $uid ); ?> .ddp-slider-dot.ddp-active{
			background:<?php echo esc_attr( $dot_act ); ?>;
			width:26px;border-radius:4px;
		}

		/* ── Mobile ───────────────────────────────────────────────────────── */
		@media(max-width:768px){
			#<?php echo esc_attr( $uid ); ?> .ddp-slide{min-height:<?php echo $min_h_mob; ?>px;}
			#<?php echo esc_attr( $uid ); ?> .ddp-slide-inner{padding:100px 20px 90px;}
			#<?php echo esc_attr( $uid ); ?> .ddp-cta-row{flex-direction:column !important;align-items:stretch !important;gap:12px !important;}
			#<?php echo esc_attr( $uid ); ?> .ddp-cta-row .ddp-brw-btn{width:100% !important;text-align:center !important;box-sizing:border-box;}
			#<?php echo esc_attr( $uid ); ?> .ddp-slider-nav{bottom:18px;}
		}
		</style>

		<div id="<?php echo esc_attr( $uid ); ?>" data-transition="<?php echo esc_attr( $transition ); ?>">

			<div class="ddp-slider-track">
				<?php foreach ( $slides as $i => $slide ) :
					$bg_url  = ! empty( $slide['bg_image']['url'] ) ? esc_url( $slide['bg_image']['url'] ) : '';
					$pos_y   = isset( $slide['bg_pos_y']['size'] ) && $slide['bg_pos_y']['size'] !== '' ? floatval( $slide['bg_pos_y']['size'] ) : 50;
					$opacity = isset( $slide['overlay_opacity'] ) ? ( intval( $slide['overlay_opacity'] ) / 100 ) : 0.5;
					$ov_col  = ! empty( $slide['overlay_color'] ) ? $slide['overlay_color'] : '#000000';
					$active  = $i === 0 ? ' ddp-active' : '';
				?>
				<div class="ddp-slide<?php echo $active; ?>"<?php echo $bg_url ? ' style="background-image:url(\'' . $bg_url . '\');background-position:center ' . esc_attr( $pos_y ) . '%;"' : ''; ?>>
					<div class="ddp-slide-overlay" style="background:<?php echo esc_attr( $ov_col ); ?>;opacity:<?php echo esc_attr( $opacity ); ?>;"></div>
					<div class="ddp-slide-inner">
						<div class="ddp-hero-content">
							<?php if ( 'yes' === ( $slide['show_tag'] ?? '' ) && ! empty( $slide['tag_text'] ) ) : ?>
								<span class="ddp-tag"><?php echo esc_html( $slide['tag_text'] ); ?></span>
							<?php endif; ?>
							<?php if ( ! empty( $slide['heading'] ) ) : ?>
								<?php $h_tag = ( 0 === $i && 'yes' === ( $s['first_heading_h1'] ?? '' ) ) ? 'h1' : 'h2'; ?>
								<<?php echo $h_tag; ?> class="ddp-hero-h1"><?php echo wp_kses_post( $slide['heading'] ); ?></<?php echo $h_tag; ?>>
							<?php endif; ?>
							<?php if ( ! empty( $slide['subtitle'] ) ) : ?>
								<div class="ddp-hero-subtitle"><?php echo esc_html( $slide['subtitle'] ); ?></div>
							<?php endif; ?>
							<?php if ( ! empty( $slide['body'] ) ) : ?>
								<p class="ddp-hero-body"><?php echo esc_html( $slide['body'] ); ?></p>
							<?php endif; ?>
							<?php
							$b1 = $this->ddl_btn( $slide['btn1_text'] ?? '', $slide['btn1_url'] ?? [], $this->slide_btn_class( $slide, 'btn1' ) );
							$b2 = $this->ddl_btn( $slide['btn2_text'] ?? '', $slide['btn2_url'] ?? [], $this->slide_btn_class( $slide, 'btn2' ) );
							if ( $b1 || $b2 ) :
							?>
								<div class="ddp-cta-row"><?php echo $b1 . $b2; // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
							<?php endif; ?>
						</div>
					</div>
				</div>
				<?php endforeach; ?>
			</div>

			<?php if ( ( $show_arrows || $show_dots ) && count( $slides ) > 1 ) : ?>
			<div class="ddp-slider-nav" role="group" aria-label="Slider navigation">
				<?php if ( $show_arrows ) : ?>
				<button class="ddp-slider-arrow ddp-slider-prev" aria-label="Previous slide">&#8249;</button>
				<?php endif; ?>
				<?php if ( $show_dots ) : ?>
				<div class="ddp-slider-dots" role="tablist">
					<?php foreach ( $slides as $i => $slide ) : ?>
					<span class="ddp-slider-dot<?php echo $i === 0 ? ' ddp-active' : ''; ?>"
					      role="tab" tabindex="0" aria-label="Go to slide <?php echo $i + 1; ?>"
					      data-index="<?php echo $i; ?>"></span>
					<?php endforeach; ?>
				</div>
				<?php endif; ?>
				<?php if ( $show_arrows ) : ?>
				<button class="ddp-slider-arrow ddp-slider-next" aria-label="Next slide">&#8250;</button>
				<?php endif; ?>
			</div>
			<?php endif; ?>

		</div>

		<script>
		(function(){
			var uid        = <?php echo wp_json_encode( $uid ); ?>;
			var transition = <?php echo wp_json_encode( $transition ); ?>;
			var autoplay   = <?php echo $autoplay ? 'true' : 'false'; ?>;
			var delay      = <?php echo $delay; ?>;

			var wrap    = document.getElementById( uid );
			if ( ! wrap ) return;

			var slides  = Array.prototype.slice.call( wrap.querySelectorAll( '.ddp-slide' ) );
			var dots    = Array.prototype.slice.call( wrap.querySelectorAll( '.ddp-slider-dot' ) );
			var btnPrev = wrap.querySelector( '.ddp-slider-prev' );
			var btnNext = wrap.querySelector( '.ddp-slider-next' );
			var total   = slides.length;
			var current = 0;
			var timer   = null;
			var busy    = false;

			if ( total < 2 ) return;

			function activate( next, dir ) {
				if ( busy || next === current ) return;
				busy = true;

				var prev = current;
				current  = ( next + total ) % total;

				if ( dots[ prev ] )    dots[ prev ].classList.remove( 'ddp-active' );
				if ( dots[ current ] ) dots[ current ].classList.add( 'ddp-active' );

				if ( transition === 'fade' ) {
					slides[ prev ].classList.remove( 'ddp-active' );
					slides[ current ].classList.add( 'ddp-active' );
					setTimeout( function(){ busy = false; }, 800 );

				} else {
					/* Slide transition — position incoming off-screen then animate */
					var enterFrom = dir > 0 ? 'translateX(100%)' : 'translateX(-100%)';
					var exitTo    = dir > 0 ? 'translateX(-100%)' : 'translateX(100%)';

					/* Prepare incoming slide */
					slides[ current ].style.transition = 'none';
					slides[ current ].style.transform  = enterFrom;
					slides[ current ].style.opacity    = '1';
					slides[ current ].style.pointerEvents = 'none';

					requestAnimationFrame( function(){
						requestAnimationFrame( function(){
							var dur = '0.65s cubic-bezier(0.25,0.46,0.45,0.94)';
							slides[ current ].style.transition = 'transform ' + dur;
							slides[ current ].style.transform  = 'translateX(0)';

							slides[ prev ].style.transition = 'transform ' + dur;
							slides[ prev ].style.transform  = exitTo;

							setTimeout( function(){
								slides[ prev ].classList.remove( 'ddp-active' );
								slides[ prev ].style.transform  = '';
								slides[ prev ].style.transition = '';
								slides[ prev ].style.opacity    = '';
								slides[ prev ].style.pointerEvents = '';

								slides[ current ].classList.add( 'ddp-active' );
								slides[ current ].style.transition = '';
								slides[ current ].style.transform  = '';
								slides[ current ].style.pointerEvents = '';

								busy = false;
							}, 680 );
						} );
					} );
				}
			}

			function goNext() { activate( current + 1, 1 ); }
			function goPrev() { activate( current - 1, -1 ); }

			function resetTimer() {
				clearInterval( timer );
				if ( autoplay ) timer = setInterval( goNext, delay );
			}

			if ( btnNext ) btnNext.addEventListener( 'click', function(){ goNext(); resetTimer(); } );
			if ( btnPrev ) btnPrev.addEventListener( 'click', function(){ goPrev(); resetTimer(); } );

			dots.forEach( function( dot ) {
				dot.addEventListener( 'click', function(){
					var idx = parseInt( this.getAttribute( 'data-index' ), 10 );
					activate( idx, idx > current ? 1 : -1 );
					resetTimer();
				} );
				dot.addEventListener( 'keydown', function( e ){
					if ( e.key === 'Enter' || e.key === ' ' ) { this.click(); e.preventDefault(); }
				} );
			} );

			/* Pause on hover / focus */
			wrap.addEventListener( 'mouseenter', function(){ clearInterval( timer ); } );
			wrap.addEventListener( 'mouseleave', resetTimer );
			wrap.addEventListener( 'focusin',    function(){ clearInterval( timer ); } );
			wrap.addEventListener( 'focusout',   resetTimer );

			/* Touch swipe */
			var touchX = 0;
			wrap.addEventListener( 'touchstart', function( e ){ touchX = e.touches[0].clientX; }, { passive: true } );
			wrap.addEventListener( 'touchend',   function( e ){
				var dx = e.changedTouches[0].clientX - touchX;
				if ( Math.abs( dx ) > 48 ) {
					if ( dx < 0 ) goNext(); else goPrev();
					resetTimer();
				}
			}, { passive: true } );

			if ( autoplay ) timer = setInterval( goNext, delay );
		})();
		</script>
		<?php
	}
}
