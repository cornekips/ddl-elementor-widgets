<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Image Card — ddp-hero-img + ddp-img-badge
 * Hero image card with optional floating stat badge.
 * Drop into the right column of a hero container.
 */
class DDL_Widget_Image_Card extends DDL_Widget_Base {

	public function get_name()  { return 'ddl-image-card'; }
	public function get_title() { return __( 'DDL Image Card', 'ddl-widgets' ); }
	public function get_icon()  { return 'eicon-image'; }

	protected function register_controls() {
		$CM = \Elementor\Controls_Manager::class;

		$this->start_controls_section( 'sec_image', [ 'label' => 'Image' ] );
			$this->add_control( 'image',     [ 'label' => 'Image',    'type' => $CM::MEDIA ] );
			$this->add_control( 'image_alt', [ 'label' => 'Alt Text', 'type' => $CM::TEXT,   'default' => '', 'placeholder' => 'Families taking part in a community activity' ] );
			$this->add_control( 'match_height', [
				'label'        => 'Match height of the content beside it',
				'description'  => 'On desktop and tablet the image stretches to the same height as the text next to it. Switch off to use the fixed height below.',
				'type'         => $CM::SWITCHER,
				'label_on'     => 'On',
				'label_off'    => 'Off',
				'return_value' => 'yes',
				'default'      => 'yes',
			] );
			$this->add_control( 'img_height',[ 'label' => 'Image Height (px) - the minimum when matching', 'type' => $CM::NUMBER, 'default' => 340, 'min' => 150, 'max' => 600 ] );
		$this->end_controls_section();

		$this->start_controls_section( 'sec_badge', [ 'label' => 'Floating Badge' ] );
			$this->add_control( 'badge_show', [ 'label' => 'Show Badge', 'type' => $CM::SWITCHER, 'default' => '' ] );
			$this->add_control( 'badge_num',  [ 'label' => 'Badge Stat',  'type' => $CM::TEXT, 'default' => '',               'condition' => [ 'badge_show' => 'yes' ] ] );
			$this->add_control( 'badge_txt',  [ 'label' => 'Badge Label', 'type' => $CM::TEXT, 'default' => '','condition' => [ 'badge_show' => 'yes' ] ] );
			$this->add_control( 'badge_pos',  [ 'label' => 'Badge Position', 'type' => $CM::SELECT, 'default' => 'bottom-left', 'options' => [
				'bottom-left'  => 'Bottom Left',
				'bottom-right' => 'Bottom Right',
				'top-left'     => 'Top Left',
				'top-right'    => 'Top Right',
			], 'condition' => [ 'badge_show' => 'yes' ] ] );
		$this->end_controls_section();

		$this->start_controls_section( 'style_img', [ 'label' => 'Style', 'tab' => \Elementor\Controls_Manager::TAB_STYLE ] );
			$this->add_control( 'card_radius', [ 'label' => 'Card Radius (px)', 'type' => $CM::NUMBER, 'default' => 20, 'min' => 0, 'max' => 40 ] );
			$this->add_control( 'badge_bg',    [ 'label' => 'Badge Background',  'type' => $CM::COLOR ] );
			$this->add_control( 'num_color',   [ 'label' => 'Stat Number Colour','type' => $CM::COLOR ] );
			$this->add_control( 'txt_color',   [ 'label' => 'Stat Label Colour', 'type' => $CM::COLOR ] );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		if ( empty( $s['image']['url'] ) ) {
			echo '<div style="background:#EAF6FB;border-radius:20px;height:300px;display:flex;align-items:center;justify-content:center;color:#1C768C;font-weight:700;">Add an image in the panel →</div>';
			return;
		}

		$radius   = (int) ( $s['card_radius'] ?: 20 );
		$height   = (int) ( $s['img_height'] ?: 340 );
		$badge_bg = $s['badge_bg'] ?: '#fff';
		$num_col  = $s['num_color'] ?: '#1C768C';
		$txt_col  = $s['txt_color'] ?: '#042F46';

		// Badge position CSS
		$pos_map = [
			'bottom-left'  => 'bottom:-16px;left:16px;',
			'bottom-right' => 'bottom:-16px;right:16px;',
			'top-left'     => 'top:16px;left:16px;',
			'top-right'    => 'top:16px;right:16px;',
		];
		$badge_pos_css = $pos_map[ $s['badge_pos'] ?? 'bottom-left' ] ?? $pos_map['bottom-left'];
		?>
		<?php
		$has_badge = 'yes' === $s['badge_show'];
		if ( 'yes' === ( $s['match_height'] ?? 'yes' ) ) {
			// From tablet up, make the column holding this widget as tall as its row and let the image fill it,
			// so the image and the text beside it end at the same height. The image sits absolutely inside its
			// box, so its own size never pushes the row taller: the text sets the height, with the Image Height
			// setting as the minimum. On phones the columns stack, so the fixed height is used.
			$sel = '.elementor-element-' . $this->get_id();
			echo '<style>@media(min-width:768px){'
				. '.e-con:has(>' . $sel . '){align-self:stretch!important}'
				. $sel . '{flex:1 1 auto;display:flex;flex-direction:column}'
				. $sel . '>.elementor-widget-container{flex:1 1 auto;display:flex;flex-direction:column}'
				. $sel . ' .ddp-hero-img{flex:1 1 auto;min-height:' . $height . 'px}'
				. $sel . ' .ddl-ic-card{position:absolute;top:0;left:0;right:0;bottom:' . ( $has_badge ? 24 : 0 ) . 'px}'
				. $sel . ' .ddl-ic-card img{height:100%!important}'
				. '}</style>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		?>
		<div class="ddp-hero-img" style="position:relative;<?php echo $has_badge ? 'padding-bottom:24px;' : ''; ?>">
			<div class="ddl-ic-card" style="background:#fff;border-radius:<?php echo $radius; ?>px;overflow:hidden;">
				<img src="<?php echo esc_url( $s['image']['url'] ); ?>"
				     alt="<?php echo esc_attr( $s['image_alt'] ); ?>"
				     style="width:100%;height:<?php echo $height; ?>px;object-fit:cover;display:block;">
			</div>
			<?php if ( 'yes' === $s['badge_show'] && $s['badge_num'] ) : ?>
				<div style="position:absolute;<?php echo esc_attr( $badge_pos_css ); ?>background:<?php echo esc_attr( $badge_bg ); ?>;border-radius:12px;padding:10px 16px;box-shadow:0 4px 24px rgba(0,0,0,0.12);display:flex;align-items:center;gap:10px;">
					<span class="ddp-img-badge-num" style="color:<?php echo esc_attr( $num_col ); ?>;"><?php echo esc_html( $s['badge_num'] ); ?></span>
					<span class="ddp-img-badge-txt" style="color:<?php echo esc_attr( $txt_col ); ?>;"><?php echo esc_html( $s['badge_txt'] ); ?></span>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}
}
