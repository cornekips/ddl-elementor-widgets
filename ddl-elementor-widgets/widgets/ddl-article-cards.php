<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class DDL_Widget_Article_Cards extends DDL_Widget_Base {

	public function get_name()  { return 'ddl-article-cards'; }
	public function get_title() { return __( 'DDL Article Cards', 'ddl-widgets' ); }
	public function get_icon()  { return 'eicon-posts-grid'; }

	protected function register_controls() {
		$CM = \Elementor\Controls_Manager::class;

		$this->start_controls_section( 'sec_content', [ 'label' => 'Content' ] );

		$rep = new \Elementor\Repeater();
		$rep->add_control( 'image',      [ 'label' => 'Image',       'type' => $CM::MEDIA ] );
		$rep->add_control( 'image_alt',  [ 'label' => 'Image Alt',   'type' => $CM::TEXT ] );
		$rep->add_control( 'badge_text', [ 'label' => 'Badge Label', 'type' => $CM::TEXT ] );
		$rep->add_control( 'badge_bg',   [ 'label' => 'Badge Background', 'type' => $CM::COLOR, 'default' => '#EAF6FB' ] );
		$rep->add_control( 'badge_color',[ 'label' => 'Badge Text Colour', 'type' => $CM::COLOR, 'default' => '#1C768C' ] );
		$rep->add_control( 'title',      [ 'label' => 'Title',       'type' => $CM::TEXT, 'default' => 'Article Title' ] );
		$rep->add_control( 'desc',       [ 'label' => 'Excerpt',     'type' => $CM::TEXTAREA ] );
		$rep->add_control( 'link',       [ 'label' => 'Link',        'type' => $CM::URL ] );
		$rep->add_control( 'link_label', [ 'label' => 'Link Label',  'type' => $CM::TEXT, 'default' => 'Read more' ] );

		$this->add_control( 'items', [
			'label'       => 'Articles',
			'type'        => $CM::REPEATER,
			'fields'      => $rep->get_controls(),
			'default'     => [],
			'title_field' => '{{{ title }}}',
		] );

		$this->add_control( 'img_height',  [ 'label' => 'Image Height (px)',  'type' => $CM::NUMBER, 'default' => 220, 'min' => 100, 'max' => 480 ] );
		$this->add_control( 'columns',     [ 'label' => 'Columns (Desktop)',  'type' => $CM::SELECT, 'default' => '3', 'options' => [ '1' => '1', '2' => '2', '3' => '3', '4' => '4' ] ] );
		$this->add_control( 'cols_tablet', [ 'label' => 'Columns (Tablet)',   'type' => $CM::SELECT, 'default' => '2', 'options' => [ '1' => '1', '2' => '2', '3' => '3' ] ] );
		$this->add_control( 'cols_mobile', [ 'label' => 'Columns (Mobile)',   'type' => $CM::SELECT, 'default' => '1', 'options' => [ '1' => '1', '2' => '2' ] ] );
		$this->end_controls_section();

		$this->start_controls_section( 'style_sec', [ 'label' => 'Style', 'tab' => $CM::TAB_STYLE ] );
		$this->add_control( 'card_bg',     [ 'label' => 'Card Background', 'type' => $CM::COLOR, 'default' => '#ffffff' ] );
		$this->add_control( 'card_radius', [ 'label' => 'Card Radius (px)', 'type' => $CM::NUMBER, 'default' => 16, 'min' => 0, 'max' => 32 ] );
		$this->add_control( 'title_color', [ 'label' => 'Title Colour',    'type' => $CM::COLOR, 'default' => '#042F46' ] );
		$this->add_control( 'desc_color',  [ 'label' => 'Excerpt Colour',  'type' => $CM::COLOR ] );
		$this->add_control( 'link_color',  [ 'label' => 'Link Colour',     'type' => $CM::COLOR, 'default' => '#1C768C' ] );
		$this->end_controls_section();
	}

	protected function render() {
		$s      = $this->get_settings_for_display();
		$id     = $this->get_id();
		$radius = absint( $s['card_radius'] ?: 16 ) . 'px';
		$imgH   = absint( $s['img_height']  ?: 220 ) . 'px';

		$this->ddl_style( [
			'.ddp-arc-card'         => [ 'background' => $s['card_bg'] ?: '', 'border-radius' => $radius ],
			'.ddp-arc-card-body h3' => [ 'color' => $s['title_color'] ?: '' ],
			'.ddp-arc-card-body p'  => [ 'color' => $s['desc_color']  ?: '' ],
			'.ddp-arc-link'         => [ 'color' => $s['link_color']  ?: '' ],
		] );

		$this->ddl_grid_style( '.ddp-arc-grid', $s['columns'] ?: 3, $s['cols_tablet'] ?: 2, $s['cols_mobile'] ?: 1 );
		?>
		<style>
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-arc-grid{display:grid;gap:24px;align-items:stretch;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-arc-card{border-radius:<?php echo esc_attr( $radius ); ?>;overflow:hidden;display:flex;flex-direction:column;box-shadow:0 2px 16px rgba(4,47,70,0.08);transition:transform 0.22s ease,box-shadow 0.22s ease;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-arc-card:hover{transform:translateY(-5px);box-shadow:0 10px 36px rgba(4,47,70,0.14);}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-arc-img{width:100%;height:<?php echo esc_attr( $imgH ); ?>;overflow:hidden;flex-shrink:0;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-arc-img img{width:100%;height:100%;object-fit:cover;display:block;transition:transform 0.4s ease;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-arc-card:hover .ddp-arc-img img{transform:scale(1.07);}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-arc-img-ph{width:100%;height:<?php echo esc_attr( $imgH ); ?>;background:#D3E6EF;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-arc-card-body{padding:20px 22px 24px;flex:1;display:flex;flex-direction:column;gap:10px;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-arc-badge{display:inline-block;font-size:11px;font-weight:700;letter-spacing:1px;text-transform:uppercase;padding:4px 12px;border-radius:30px;font-family:'Open Sans',sans-serif;width:fit-content;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-arc-card-body h3{font-size:1.25rem;font-weight:800;margin:0;line-height:1.3;letter-spacing:-0.01em;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-arc-card-body p{font-size:.875rem;line-height:1.65;margin:0;flex:1;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-arc-link{font-size:.875rem;font-weight:600;text-decoration:underline;text-underline-offset:3px;text-decoration-thickness:1px;display:inline-block;margin-top:4px;transition:opacity 0.18s;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-arc-link:hover{opacity:.7;}
		@media(max-width:640px){
			.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-arc-grid{gap:16px;}
		}
		</style>
		<div class="ddp-arc-grid">
			<?php foreach ( $s['items'] as $item ) :
				$img_url   = ! empty( $item['image']['url'] ) ? esc_url( $item['image']['url'] ) : '';
				$img_alt   = esc_attr( $item['image_alt'] ?: $item['title'] );
				$href      = ! empty( $item['link']['url'] ) ? esc_url( $item['link']['url'] ) : '';
				$target    = ( $href && ! empty( $item['link']['is_external'] ) ) ? ' target="_blank" rel="noopener noreferrer"' : '';
				$lbl       = $item['link_label'] ?: 'Read more';
				$badge     = $item['badge_text'] ?? '';
				$badge_bg  = $item['badge_bg']    ?: '#EAF6FB';
				$badge_clr = $item['badge_color'] ?: '#1C768C';
			?>
			<div class="ddp-arc-card">
				<div class="ddp-arc-img">
					<?php if ( $img_url ) : ?>
						<img src="<?php echo $img_url; ?>" alt="<?php echo $img_alt; ?>">
					<?php else : ?>
						<div class="ddp-arc-img-ph"></div>
					<?php endif; ?>
				</div>
				<div class="ddp-arc-card-body">
					<?php if ( $badge ) : ?>
						<span class="ddp-arc-badge" style="background:<?php echo esc_attr( $badge_bg ); ?>;color:<?php echo esc_attr( $badge_clr ); ?>;"><?php echo esc_html( $badge ); ?></span>
					<?php endif; ?>
					<?php if ( $item['title'] ) : ?>
						<h3><?php echo wp_kses_post( $item['title'] ); ?></h3>
					<?php endif; ?>
					<?php if ( $item['desc'] ) : ?>
						<p><?php echo wp_kses_post( $item['desc'] ); ?></p>
					<?php endif; ?>
					<?php if ( $href ) : ?>
						<a class="ddp-arc-link" href="<?php echo $href; ?>"<?php echo $target; ?>><?php echo esc_html( $lbl ); ?></a>
					<?php else : ?>
						<span class="ddp-arc-link"><?php echo esc_html( $lbl ); ?></span>
					<?php endif; ?>
				</div>
			</div>
			<?php endforeach; ?>
		</div>
		<?php
	}
}
