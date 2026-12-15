<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class DDL_Widget_Nav_Card_Strip extends DDL_Widget_Base {

	public function get_name()  { return 'ddl-nav-card-strip'; }
	public function get_title() { return __( 'DDL Nav Card Strip', 'ddl-widgets' ); }
	public function get_icon()  { return 'eicon-nav-menu'; }

	protected function register_controls() {
		$CM = \Elementor\Controls_Manager::class;

		$this->start_controls_section( 'sec_content', [ 'label' => 'Content' ] );
		$this->add_control( 'heading', [
			'label'   => 'Heading',
			'type'    => $CM::TEXT,
			'default' => '', 'placeholder' => 'Explore our programs',
		] );
		$this->add_control( 'intro', [
			'label'   => 'Intro Text',
			'type'    => $CM::TEXTAREA,
			'default' => '', 'placeholder' => 'Find a program, activity or resource that suits you and your family.',
		] );

		$rep = new \Elementor\Repeater();
		$rep->add_control( 'icon', [
			'label'   => 'Icon',
			'type'    => $CM::ICONS,
			'default' => [ 'value' => 'fas fa-hand-holding-heart', 'library' => 'fa-solid' ],
		] );
		$rep->add_control( 'title', [
			'label'   => 'Card Title',
			'type'    => $CM::TEXT,
			'default' => 'Service Name',
		] );
		$rep->add_control( 'link', [
			'label' => 'Link',
			'type'  => $CM::URL,
		] );

		$this->add_control( 'items', [
			'label'       => 'Cards',
			'type'        => $CM::REPEATER,
			'fields'      => $rep->get_controls(),
			'default'     => [],
			'title_field' => '{{{ title }}}',
		] );
		$this->end_controls_section();

		$this->start_controls_section( 'style_sec', [ 'label' => 'Style', 'tab' => $CM::TAB_STYLE ] );
		$this->add_control( 'section_bg',    [ 'label' => 'Section Background', 'type' => $CM::COLOR, 'default' => '#EAF6FB' ] );
		$this->add_control( 'heading_color', [ 'label' => 'Heading Colour',     'type' => $CM::COLOR ] );
		$this->add_control( 'intro_color',   [ 'label' => 'Intro Colour',       'type' => $CM::COLOR ] );
		$this->add_control( 'card_bg',       [ 'label' => 'Card Background',    'type' => $CM::COLOR, 'default' => '#ffffff' ] );
		$this->add_control( 'card_border',   [ 'label' => 'Card Border',        'type' => $CM::COLOR, 'default' => '#CFE8F5' ] );
		$this->add_control( 'icon_color',    [ 'label' => 'Icon Colour',        'type' => $CM::COLOR ] );
		$this->add_control( 'title_color',   [ 'label' => 'Title Colour',       'type' => $CM::COLOR ] );
		$this->add_control( 'hover_border',  [ 'label' => 'Hover Border Colour','type' => $CM::COLOR, 'default' => '#1C768C' ] );
		$this->end_controls_section();
	}

	protected function render() {
		$s  = $this->get_settings_for_display();
		$id = $this->get_id();
		$hb = esc_attr( $s['hover_border'] ?: '#1C768C' );

		$this->ddl_style( [
			// Always 16px corners; a strip that runs edge to edge gets a 16px gap each side so they show (see DDL_Tokens::BANNER_GUTTER).
			'.ddp-ncs-wrap'        => [ 'background' => $s['section_bg'] ?: '', 'border-radius' => DDL_Tokens::BANNER_RADIUS, 'margin-left' => DDL_Tokens::BANNER_GUTTER, 'margin-right' => DDL_Tokens::BANNER_GUTTER ],
			'.ddp-ncs h2'          => [ 'color' => $s['heading_color'] ?: '' ],
			'.ddp-ncs-intro'       => [ 'color' => $s['intro_color'] ?: '' ],
			'.ddp-ncs-card'        => [ 'background' => $s['card_bg'] ?: '', 'border-color' => $s['card_border'] ?: '' ],
			'.ddp-ncs-card-ic i'   => [ 'color' => $s['icon_color'] ?: '' ],
			'.ddp-ncs-card-ic svg' => [ 'fill' => $s['icon_color'] ?: '', 'color' => $s['icon_color'] ?: '' ],
			'.ddp-ncs-card-title'  => [ 'color' => $s['title_color'] ?: '' ],
		] );
		?>
		<style>
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-ncs-wrap{padding:56px 24px;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-ncs{max-width:1200px;margin:0 auto;text-align:center;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-ncs h2{font-size:clamp(1.5rem,2.5vw,2rem);margin:0 0 12px;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-ncs-intro{margin:0 auto 36px;max-width:680px;line-height:1.6;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-ncs-cards{display:flex;flex-wrap:wrap;gap:12px;justify-content:center;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-ncs-card{display:flex;align-items:center;gap:12px;padding:14px 18px;border:1px solid <?php echo esc_attr( $s['card_border'] ?: '#CFE8F5' ); ?>;border-radius:10px;text-decoration:none;flex:1 1 170px;max-width:240px;transition:box-shadow .2s,border-color .2s;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-ncs-card:hover{box-shadow:0 4px 20px rgba(0,0,0,.1);border-color:<?php echo $hb; ?>;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-ncs-card-ic{flex-shrink:0;width:36px;height:36px;display:flex;align-items:center;justify-content:center;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-ncs-card-ic i,.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-ncs-card-ic svg{font-size:20px;width:20px;height:20px;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-ncs-card-title{font-weight:600;font-size:.9rem;text-align:left;flex:1;line-height:1.3;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-ncs-card-arrow{flex-shrink:0;font-size:18px;opacity:.45;font-weight:300;line-height:1;}
		@media(max-width:1024px){.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-ncs-card{flex:1 1 200px;}}
		@media(max-width:640px){
			.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-ncs-wrap{padding:40px 16px;}
			.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-ncs-cards{flex-direction:column;}
			.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-ncs-card{max-width:100%;flex:none;}
		}
		</style>
		<div class="ddp-ncs-wrap">
			<div class="ddp-ncs">
				<?php if ( $s['heading'] ) : ?>
					<h2><?php echo wp_kses_post( $s['heading'] ); ?></h2>
				<?php endif; ?>
				<?php if ( $s['intro'] ) : ?>
					<p class="ddp-ncs-intro"><?php echo wp_kses_post( $s['intro'] ); ?></p>
				<?php endif; ?>
				<div class="ddp-ncs-cards">
					<?php foreach ( $s['items'] as $item ) :
						$has_link  = ! empty( $item['link']['url'] );
						$href      = $has_link ? esc_url( $item['link']['url'] ) : '';
						$target    = ( $has_link && ! empty( $item['link']['is_external'] ) ) ? ' target="_blank" rel="noopener noreferrer"' : '';
						$tag       = $has_link ? 'a' : 'div';
						$href_attr = $has_link ? ' href="' . $href . '"' . $target : '';
					?>
					<<?php echo $tag; ?> class="ddp-ncs-card"<?php echo $href_attr; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
						<div class="ddp-ncs-card-ic"><?php echo $this->ddl_icon( $item['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
						<span class="ddp-ncs-card-title"><?php echo esc_html( $item['title'] ); ?></span>
						<span class="ddp-ncs-card-arrow">&#x203A;</span>
					</<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
		<?php
	}
}
