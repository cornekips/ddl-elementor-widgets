<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class DDL_Widget_Arc_Grid extends DDL_Widget_Base {

	public function get_name()  { return 'ddl-arc-grid'; }
	public function get_title() { return __( 'DDL Post Grid', 'ddl-widgets' ); }
	public function get_icon()  { return 'eicon-posts-grid'; }

	protected function register_controls() {
		$CM = \Elementor\Controls_Manager::class;

		// ── Query ──────────────────────────────────────────────────────────────
		$this->start_controls_section( 'sec_query', [ 'label' => 'Query' ] );

		// Build category options from WP terms
		$cat_options = [ '' => __( '— All Categories —', 'ddl-widgets' ) ];
		$terms = get_terms( [ 'taxonomy' => 'category', 'hide_empty' => false ] );
		if ( ! is_wp_error( $terms ) ) {
			foreach ( $terms as $term ) {
				$cat_options[ $term->term_id ] = $term->name;
			}
		}

		$this->add_control( 'category', [
			'label'   => 'Category',
			'type'    => $CM::SELECT,
			'default' => '',
			'options' => $cat_options,
		] );

		$this->add_control( 'posts_per_page', [
			'label'   => 'Number of Posts',
			'type'    => $CM::NUMBER,
			'default' => 3,
			'min'     => 1,
			'max'     => 24,
		] );

		$this->add_control( 'orderby', [
			'label'   => 'Order By',
			'type'    => $CM::SELECT,
			'default' => 'date',
			'options' => [
				'date'  => 'Date (newest first)',
				'title' => 'Title (A → Z)',
				'rand'  => 'Random',
			],
		] );

		$this->add_control( 'exclude_current', [
			'label'   => 'Exclude Current Post',
			'type'    => $CM::SWITCHER,
			'default' => '',
		] );

		$this->end_controls_section();

		// ── Display ────────────────────────────────────────────────────────────
		$this->start_controls_section( 'sec_display', [ 'label' => 'Display' ] );

		$this->add_control( 'img_height', [
			'label'   => 'Image Height (px)',
			'type'    => $CM::NUMBER,
			'default' => 210,
			'min'     => 120,
			'max'     => 480,
		] );

		$this->add_control( 'show_excerpt', [
			'label'   => 'Show Excerpt',
			'type'    => $CM::SWITCHER,
			'default' => 'yes',
		] );

		$this->add_control( 'excerpt_words', [
			'label'     => 'Excerpt Length (words)',
			'type'      => $CM::NUMBER,
			'default'   => 20,
			'min'       => 5,
			'max'       => 60,
			'condition' => [ 'show_excerpt' => 'yes' ],
		] );

		$this->add_control( 'show_read_more', [
			'label'   => 'Show Read More',
			'type'    => $CM::SWITCHER,
			'default' => 'yes',
		] );

		$this->add_control( 'read_more_label', [
			'label'     => 'Read More Label',
			'type'      => $CM::TEXT,
			'default'   => 'Read more',
			'condition' => [ 'show_read_more' => 'yes' ],
		] );

		$this->add_control( 'show_category_badge', [
			'label'   => 'Show Category Badge',
			'type'    => $CM::SWITCHER,
			'default' => 'yes',
		] );

		$this->add_control( 'show_date', [
			'label'   => 'Show Date',
			'type'    => $CM::SWITCHER,
			'default' => 'yes',
		] );

		$this->add_control( 'columns', [
			'label'   => 'Columns (Desktop)',
			'type'    => $CM::SELECT,
			'default' => '3',
			'options' => [ '1' => '1', '2' => '2', '3' => '3', '4' => '4' ],
		] );

		$this->add_control( 'cols_tablet', [
			'label'   => 'Columns (Tablet ≤1024px)',
			'type'    => $CM::SELECT,
			'default' => '2',
			'options' => [ '1' => '1', '2' => '2', '3' => '3' ],
		] );

		$this->add_control( 'cols_mobile', [
			'label'   => 'Columns (Mobile ≤640px)',
			'type'    => $CM::SELECT,
			'default' => '1',
			'options' => [ '1' => '1', '2' => '2' ],
		] );

		$this->add_control( 'card_gap', [
			'label'   => 'Card Gap (px)',
			'type'    => $CM::NUMBER,
			'default' => 24,
			'min'     => 8,
			'max'     => 60,
		] );

		$this->end_controls_section();

		// ── Style ──────────────────────────────────────────────────────────────
		$this->start_controls_section( 'sec_style', [ 'label' => 'Style', 'tab' => $CM::TAB_STYLE ] );

		$this->add_control( 'card_bg', [
			'label'   => 'Card Background',
			'type'    => $CM::COLOR,
			'default' => '#ffffff',
		] );

		$this->add_control( 'card_radius', [
			'label'   => 'Card Radius (px)',
			'type'    => $CM::NUMBER,
			'default' => 16,
			'min'     => 0,
			'max'     => 32,
		] );

		$this->add_control( 'badge_bg', [
			'label'   => 'Badge Background',
			'type'    => $CM::COLOR,
			'default' => '#EAF6FB',
		] );

		$this->add_control( 'badge_color', [
			'label'   => 'Badge Text Colour',
			'type'    => $CM::COLOR,
			'default' => '#1C768C',
		] );

		$this->add_control( 'title_color', [
			'label'   => 'Title Colour',
			'type'    => $CM::COLOR,
			'default' => '#042F46',
		] );

		$this->add_control( 'title_hover_color', [
			'label'   => 'Title Hover Colour',
			'type'    => $CM::COLOR,
			'default' => '#1C768C',
		] );

		$this->add_control( 'date_color', [
			'label'   => 'Date Colour',
			'type'    => $CM::COLOR,
		] );

		$this->add_control( 'excerpt_color', [
			'label'   => 'Excerpt Colour',
			'type'    => $CM::COLOR,
		] );

		$this->add_control( 'read_more_color', [
			'label'   => 'Read More Colour',
			'type'    => $CM::COLOR,
			'default' => '#1C768C',
		] );

		$this->end_controls_section();
	}

	protected function render() {
		$s  = $this->get_settings_for_display();
		$id = $this->get_id();

		$img_h   = absint( $s['img_height']  ?: 210 );
		$radius  = absint( $s['card_radius'] ?: 16 ) . 'px';
		$gap     = absint( $s['card_gap']    ?: 24 );
		$cols_d  = absint( $s['columns']     ?: 3 );
		$cols_t  = absint( $s['cols_tablet'] ?: 2 );
		$cols_m  = absint( $s['cols_mobile'] ?: 1 );

		// Scoped overrides via ddl_style()
		$this->ddl_style( [
			'.ddl-arc-card'             => [
				'background'    => $s['card_bg'] ?: '',
				'border-radius' => $radius,
			],
			'.ddl-arc-badge'            => [
				'background' => $s['badge_bg']    ?: '',
				'color'      => $s['badge_color']  ?: '',
			],
			'.ddl-arc-card-title'       => [ 'color' => $s['title_color']       ?: '' ],
			'.ddl-arc-card-title:hover' => [ 'color' => $s['title_hover_color'] ?: '' ],
			'.ddl-arc-date'             => [ 'color' => $s['date_color']         ?: '' ],
			'.ddl-arc-card-excerpt'     => [ 'color' => $s['excerpt_color']      ?: '' ],
			'.ddl-arc-read-more'        => [ 'color' => $s['read_more_color']    ?: '' ],
		] );

		// Responsive grid columns
		$this->ddl_grid_style( '.ddl-arc-grid', $cols_d, $cols_t, $cols_m );
		?>
		<style>
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddl-arc-grid { gap: <?php echo $gap; ?>px; }
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddl-arc-card-img,
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddl-arc-card-img-ph { height: <?php echo $img_h; ?>px; }
		</style>
		<?php

		// ── Query ──────────────────────────────────────────────────────────────
		$args = [
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => absint( $s['posts_per_page'] ?: 3 ),
			'orderby'        => $s['orderby'] ?: 'date',
			'order'          => ( 'title' === ( $s['orderby'] ?: '' ) ) ? 'ASC' : 'DESC',
			'no_found_rows'  => true,
		];

		if ( ! empty( $s['category'] ) ) {
			$args['cat'] = absint( $s['category'] );
		}

		if ( 'yes' === ( $s['exclude_current'] ?: '' ) && is_singular() ) {
			$args['post__not_in'] = [ get_the_ID() ];
		}

		$query = new WP_Query( $args );

		if ( ! $query->have_posts() ) {
			echo '<p style="color:rgba(4,47,70,0.5);font-size:14px;">No posts found.</p>';
			wp_reset_postdata();
			return;
		}
		?>
		<div class="ddl-arc-grid">
		<?php while ( $query->have_posts() ) : $query->the_post();
			$post_id  = get_the_ID();
			$permalink = get_permalink();
			$title     = get_the_title();
			$has_thumb = has_post_thumbnail();
			$thumb_url = $has_thumb ? get_the_post_thumbnail_url( $post_id, 'large' ) : '';
			$thumb_alt = $has_thumb ? esc_attr( get_post_meta( get_post_thumbnail_id( $post_id ), '_wp_attachment_image_alt', true ) ?: $title ) : '';
			$cats      = get_the_category( $post_id );
			$cat_name  = ! empty( $cats ) ? $cats[0]->name : '';
			$cat_link  = ! empty( $cats ) ? get_category_link( $cats[0]->term_id ) : '';
			$date_fmt  = get_the_date( 'j M Y' );

			// Excerpt
			$excerpt = '';
			if ( 'yes' === ( $s['show_excerpt'] ?: 'yes' ) ) {
				$words   = absint( $s['excerpt_words'] ?: 20 );
				$raw     = has_excerpt() ? get_the_excerpt() : get_the_content();
				$raw     = strip_shortcodes( wp_strip_all_tags( $raw ) );
				$excerpt = wp_trim_words( $raw, $words, '…' );
			}
		?>
			<article class="ddl-arc-card">
				<a href="<?php echo esc_url( $permalink ); ?>" class="ddl-arc-card-img" aria-label="<?php echo esc_attr( $title ); ?>">
					<?php if ( $thumb_url ) : ?>
						<img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php echo $thumb_alt; ?>" loading="lazy">
					<?php else : ?>
						<div class="ddl-arc-card-img-ph"></div>
					<?php endif; ?>
				</a>
				<div class="ddl-arc-card-body">
					<?php if ( ( 'yes' === ( $s['show_category_badge'] ?: 'yes' ) && $cat_name ) || ( 'yes' === ( $s['show_date'] ?: 'yes' ) ) ) : ?>
					<div class="ddl-arc-card-meta">
						<?php if ( 'yes' === ( $s['show_category_badge'] ?: 'yes' ) && $cat_name ) : ?>
							<a href="<?php echo esc_url( $cat_link ); ?>" class="ddl-arc-badge"><?php echo esc_html( $cat_name ); ?></a>
						<?php endif; ?>
						<?php if ( 'yes' === ( $s['show_date'] ?: 'yes' ) ) : ?>
							<span class="ddl-arc-date"><?php echo esc_html( $date_fmt ); ?></span>
						<?php endif; ?>
					</div>
					<?php endif; ?>

					<a href="<?php echo esc_url( $permalink ); ?>" class="ddl-arc-card-title"><?php echo wp_kses_post( $title ); ?></a>

					<?php if ( $excerpt ) : ?>
						<p class="ddl-arc-card-excerpt"><?php echo esc_html( $excerpt ); ?></p>
					<?php endif; ?>

					<?php if ( 'yes' === ( $s['show_read_more'] ?: 'yes' ) ) : ?>
						<a href="<?php echo esc_url( $permalink ); ?>" class="ddl-arc-read-more"><?php echo esc_html( $s['read_more_label'] ?: 'Read more' ); ?></a>
					<?php endif; ?>
				</div>
			</article>
		<?php endwhile; wp_reset_postdata(); ?>
		</div>
		<?php
	}
}
