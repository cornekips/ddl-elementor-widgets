<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class DDL_Widget_Promo_Split extends DDL_Widget_Base {

	public function get_name()  { return 'ddl-promo-split'; }
	public function get_title() { return __( 'DDL Promo Split', 'ddl-widgets' ); }
	public function get_icon()  { return 'eicon-image-rollover'; }

	protected function register_controls() {
		$CM = \Elementor\Controls_Manager::class;

		$this->start_controls_section( 'sec_content', [ 'label' => 'Content' ] );

		$this->add_control( 'image',      [ 'label' => 'Image',            'type' => $CM::MEDIA ] );
		$this->add_control( 'image_alt',  [ 'label' => 'Image Alt Text',   'type' => $CM::TEXT ] );
		$this->add_control( 'img_radius', [ 'label' => 'Image Radius (px)','type' => $CM::NUMBER, 'default' => 16, 'min' => 0, 'max' => 48 ] );
		$this->add_control( 'img_side',   [
			'label'   => 'Image Position',
			'type'    => $CM::SELECT,
			'default' => 'left',
			'options' => [ 'left' => 'Left', 'right' => 'Right' ],
		] );

		$this->add_control( 'heading', [
			'label'   => 'Heading',
			'type'    => $CM::TEXT,
			'default' => '', 'placeholder' => 'Help bring Nature and Play to Cumberland',
		] );
		$this->add_control( 'desc', [
			'label'   => 'Description',
			'type'    => $CM::TEXTAREA,
			'default' => '',
		] );
		$this->add_control( 'btn_text',  [ 'label' => 'Button Text',  'type' => $CM::TEXT, 'default' => '', 'placeholder' => 'Partner With Us' ] );
		$this->add_control( 'btn_url',   [ 'label' => 'Button URL',   'type' => $CM::URL ] );
		$this->add_control( 'btn_style', [
			'label'   => 'Button Style',
			'type'    => $CM::SELECT,
			'default' => 'ddp-btn-dk',
			'options' => [
				'ddp-btn-p'  => 'Primary Teal (filled)',
				'ddp-btn-dk' => 'Navy (filled)',
				'ddp-btn-g'  => 'Ghost (white outline)',
				'ddp-btn-ol' => 'Outline (light bg)',
				'ddp-btn-lt' => 'Soft Sky (light fill)',
			],
		] );
		$this->add_control( 'disclaimer', [
			'label'       => 'Disclaimer / Small Text',
			'type'        => $CM::TEXTAREA,
			'description' => 'Shown below the button. Supports basic HTML (links, <strong>, etc.).',
		] );

		$this->end_controls_section();

		$this->start_controls_section( 'style_sec', [ 'label' => 'Style', 'tab' => $CM::TAB_STYLE ] );
		$this->add_control( 'section_bg',    [ 'label' => 'Section Background', 'type' => $CM::COLOR, 'default' => '#FFF8E8' ] );
		$this->add_control( 'heading_color', [ 'label' => 'Heading Colour',     'type' => $CM::COLOR ] );
		$this->add_control( 'desc_color',    [ 'label' => 'Description Colour', 'type' => $CM::COLOR ] );
		$this->add_control( 'disc_color',    [ 'label' => 'Disclaimer Colour',  'type' => $CM::COLOR ] );
		$this->end_controls_section();
	}

	protected function render() {
		$s      = $this->get_settings_for_display();
		$id     = $this->get_id();
		$radius = absint( $s['img_radius'] ?: 16 ) . 'px';
		$reverse = ( 'right' === ( $s['img_side'] ?: 'left' ) ) ? 'row-reverse' : 'row';

		$this->ddl_style( [
			'.ddp-psp-wrap'       => [ 'background' => $s['section_bg'] ?: '' ],
			'.ddp-psp-content h2' => [ 'color' => $s['heading_color'] ?: '' ],
			'.ddp-psp-desc'       => [ 'color' => $s['desc_color'] ?: '' ],
			'.ddp-psp-disc'       => [ 'color' => $s['disc_color'] ?: '' ],
		] );

		$img_url = ! empty( $s['image']['url'] ) ? esc_url( $s['image']['url'] ) : '';
		$img_alt = esc_attr( $s['image_alt'] ?: '' );
		?>
		<style>
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-psp-wrap{padding:56px 24px;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-psp{max-width:1100px;margin:0 auto;display:flex;flex-direction:<?php echo esc_attr( $reverse ); ?>;align-items:center;gap:48px;flex-wrap:wrap;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-psp-img-col{flex:0 0 44%;max-width:44%;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-psp-img-col img{width:100%;height:auto;border-radius:<?php echo esc_attr( $radius ); ?>;display:block;object-fit:cover;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-psp-img-ph{width:100%;height:340px;background:#D3E6EF;border-radius:<?php echo esc_attr( $radius ); ?>;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-psp-content{flex:1 1 300px;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-psp-content h2{font-size:28px;margin:0 0 14px;line-height:1.2;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-psp-desc{margin:0 0 24px;line-height:1.65;font-size:.95rem;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-psp-disc{font-size:.8rem;margin:12px 0 0;line-height:1.55;opacity:.65;}
		@media(max-width:768px){
			.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-psp{flex-direction:column;gap:28px;}
			.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-psp-img-col{flex:none;max-width:100%;width:100%;}
			.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-psp-wrap{padding:40px 16px;}
		}
		</style>
		<div class="ddp-psp-wrap">
			<div class="ddp-psp">
				<div class="ddp-psp-img-col">
					<?php if ( $img_url ) : ?>
						<img src="<?php echo $img_url; ?>" alt="<?php echo $img_alt; ?>">
					<?php else : ?>
						<div class="ddp-psp-img-ph"></div>
					<?php endif; ?>
				</div>
				<div class="ddp-psp-content">
					<?php if ( $s['heading'] ) : ?>
						<h2><?php echo wp_kses_post( $s['heading'] ); ?></h2>
					<?php endif; ?>
					<?php if ( $s['desc'] ) : ?>
						<p class="ddp-psp-desc"><?php echo wp_kses_post( $s['desc'] ); ?></p>
					<?php endif; ?>
					<?php echo $this->ddl_btn( $s['btn_text'], $s['btn_url'], $this->ddl_brw_class( $s['btn_style'], 'ddp-btn-dk' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<?php if ( $s['disclaimer'] ) : ?>
						<p class="ddp-psp-disc"><?php echo wp_kses_post( $s['disclaimer'] ); ?></p>
					<?php endif; ?>
				</div>
			</div>
		</div>
		<?php
	}
}
