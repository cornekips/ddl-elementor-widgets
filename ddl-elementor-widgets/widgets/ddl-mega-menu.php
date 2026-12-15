<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Mega Menu Panel — ddl-mega-menu
 * Left promo column + 1–4 configurable link sections.
 * Button styles match ddl-button-row (ddp-btn-* classes).
 */
class DDL_Widget_Mega_Menu extends DDL_Widget_Base {

	public function get_name()  { return 'ddl-mega-menu'; }
	public function get_title() { return __( 'DDL Mega Menu', 'ddl-widgets' ); }
	public function get_icon()  { return 'eicon-nav-menu'; }

	protected function register_controls() {
		$CM = \Elementor\Controls_Manager::class;

		// ── LEFT PANEL ──────────────────────────────────────────────────────
		$this->start_controls_section( 'sec_left', [ 'label' => 'Left Panel' ] );

			$this->add_control( 'cat_text', [
				'label'   => 'Category Label',
				'type'    => $CM::TEXT,
				'default' => 'Diversity Dreams',
			] );
			$this->add_control( 'menu_title', [
				'label'   => 'Title',
				'type'    => $CM::TEXT,
				'default' => 'Practical Ways to Connect',
			] );
			$this->add_control( 'menu_desc', [
				'label'   => 'Description',
				'type'    => $CM::TEXTAREA,
				'rows'    => 4,
				'default' => 'A NSW charity helping people with disability, families and carers in Western Sydney find community resources and connect.',
			] );

			$this->add_control( 'btn1_text', [ 'label' => 'Button 1 Text', 'type' => $CM::TEXT, 'default' => 'Explore Programs ›' ] );
			$this->add_control( 'btn1_url',  [ 'label' => 'Button 1 URL',  'type' => $CM::URL,  'default' => [ 'url' => '/programs/' ] ] );
			$this->add_control( 'btn1_style', [
				'label'   => 'Button 1 Style',
				'type'    => $CM::SELECT,
				'default' => 'ddp-btn-p',
				'options' => $this->_btn_style_options(),
			] );
			$this->add_control( 'btn1_size', [
				'label'   => 'Button 1 Size',
				'type'    => $CM::SELECT,
				'default' => 'ddp-btn-sm',
				'options' => $this->_btn_size_options(),
			] );
			$this->add_control( 'btn1_pill', [ 'label' => 'Button 1 Pill Shape', 'type' => $CM::SWITCHER, 'default' => '' ] );

			$this->add_control( 'btn2_text', [ 'label' => 'Button 2 Text', 'type' => $CM::TEXT, 'default' => 'Find Support' ] );
			$this->add_control( 'btn2_url',  [ 'label' => 'Button 2 URL',  'type' => $CM::URL,  'default' => [ 'url' => '/find-support/' ] ] );
			$this->add_control( 'btn2_style', [
				'label'   => 'Button 2 Style',
				'type'    => $CM::SELECT,
				'default' => 'ddp-btn-ol',
				'options' => $this->_btn_style_options(),
			] );
			$this->add_control( 'btn2_size', [
				'label'   => 'Button 2 Size',
				'type'    => $CM::SELECT,
				'default' => 'ddp-btn-sm',
				'options' => $this->_btn_size_options(),
			] );
			$this->add_control( 'btn2_pill', [ 'label' => 'Button 2 Pill Shape', 'type' => $CM::SWITCHER, 'default' => '' ] );

		$this->end_controls_section();

		// ── NUMBER OF SECTIONS ──────────────────────────────────────────────
		$this->start_controls_section( 'sec_cols_config', [ 'label' => 'Sections' ] );
			$this->add_control( 'sections_count', [
				'label'   => 'Number of Sections',
				'type'    => $CM::SELECT,
				'default' => '3',
				'options' => [ '1' => '1', '2' => '2', '3' => '3', '4' => '4' ],
				'description' => 'Add or remove link sections (columns) in the menu panel.',
			] );
		$this->end_controls_section();

		// ── SECTION 1 ───────────────────────────────────────────────────────
		$this->start_controls_section( 'sec_col1', [ 'label' => 'Section 1 — Links' ] );
			$this->add_control( 'col1_heading', [ 'label' => 'Heading', 'type' => $CM::TEXT, 'default' => 'Programs' ] );
			$this->add_control( 'col1_links', $this->_links_repeater( $CM, [
				[ 'text' => 'All Programs',            'url' => [ 'url' => '/programs/' ] ],
				[ 'text' => 'Mobile Nature and Play',  'url' => [ 'url' => '/nature-and-play/' ] ],
				[ 'text' => 'Planning Ahead Together', 'url' => [ 'url' => '/planning-ahead-together/' ] ],
				[ 'text' => 'Community Activities',    'url' => [ 'url' => '/community-activities/' ] ],
				[ 'text' => 'Resources',               'url' => [ 'url' => '/resources/' ] ],
			] ) );
		$this->end_controls_section();

		// ── SECTION 2 ───────────────────────────────────────────────────────
		$this->start_controls_section( 'sec_col2', [
			'label'     => 'Section 2 — Links',
			'condition' => [ 'sections_count' => [ '2', '3', '4' ] ],
		] );
			$this->add_control( 'col2_heading', [ 'label' => 'Heading', 'type' => $CM::TEXT, 'default' => 'About' ] );
			$this->add_control( 'col2_links', $this->_links_repeater( $CM, [
				[ 'text' => 'About Us',              'url' => [ 'url' => '/about-us/' ] ],
				[ 'text' => 'Governance and Safety', 'url' => [ 'url' => '/governance/' ] ],
				[ 'text' => 'Workforce',             'url' => [ 'url' => '/workforce/' ] ],
				[ 'text' => 'Funding and Tenders',   'url' => [ 'url' => '/funding-and-tenders/' ] ],
			] ) );
		$this->end_controls_section();

		// ── SECTION 3 ───────────────────────────────────────────────────────
		$this->start_controls_section( 'sec_col3', [
			'label'     => 'Section 3 — Links',
			'condition' => [ 'sections_count' => [ '3', '4' ] ],
		] );
			$this->add_control( 'col3_heading', [ 'label' => 'Heading', 'type' => $CM::TEXT, 'default' => 'Get Involved' ] );
			$this->add_control( 'col3_links', $this->_links_repeater( $CM, [
				[ 'text' => 'Find Support',    'url' => [ 'url' => '/find-support/' ] ],
				[ 'text' => 'Volunteering',    'url' => [ 'url' => '/volunteering/' ] ],
				[ 'text' => 'Partner With Us', 'url' => [ 'url' => '/partner-with-us/' ] ],
				[ 'text' => 'Donate',          'url' => [ 'url' => '/donate/' ] ],
				[ 'text' => 'Contact Us',      'url' => [ 'url' => '/contact-us/' ] ],
			] ) );
		$this->end_controls_section();

		// ── SECTION 4 ───────────────────────────────────────────────────────
		$this->start_controls_section( 'sec_col4', [
			'label'     => 'Section 4 — Links',
			'condition' => [ 'sections_count' => '4' ],
		] );
			$this->add_control( 'col4_heading', [ 'label' => 'Heading', 'type' => $CM::TEXT, 'default' => 'Section 4' ] );
			$this->add_control( 'col4_links', $this->_links_repeater( $CM, [] ) );
		$this->end_controls_section();

		// ── STYLE ────────────────────────────────────────────────────────────
		$this->start_controls_section( 'sec_style', [ 'label' => 'Style', 'tab' => $CM::TAB_STYLE ] );
			$this->add_control( 'left_bg', [
				'label'   => 'Left Panel Background',
				'type'    => $CM::COLOR,
				'default' => '#EAF6FB',
			] );
			$this->add_control( 'accent_color', [
				'label'   => 'Accent / Link Colour',
				'type'    => $CM::COLOR,
				'default' => '#1C768C',
			] );
			$this->add_control( 'dark_color', [
				'label'   => 'Dark Text Colour',
				'type'    => $CM::COLOR,
				'default' => '#042F46',
			] );
			$this->add_control( 'desc_color', [
				'label'   => 'Description Text Colour',
				'type'    => $CM::COLOR,
				'default' => '',
				'description' => 'Leave blank to use a muted version of the dark text colour.',
			] );
			$this->add_control( 'panel_width', [
				'label'   => 'Left Panel Width (px)',
				'type'    => $CM::NUMBER,
				'default' => 230,
				'min'     => 160,
				'max'     => 360,
			] );
			$this->add_control( 'min_height', [
				'label'   => 'Minimum Height (px)',
				'type'    => $CM::NUMBER,
				'default' => 340,
				'min'     => 200,
				'max'     => 600,
			] );
		$this->end_controls_section();
	}

	// ── RENDER ────────────────────────────────────────────────────────────────

	protected function render() {
		$s = $this->get_settings_for_display();

		// Base CSS — once per page load (prevents duplicate <style> blocks)
		static $base_done = false;
		if ( ! $base_done ) {
			$base_done = true;
			echo $this->_base_css(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}

		// CSS custom properties scoped to this widget instance
		$left_bg    = $s['left_bg']      ?: '#EAF6FB';
		$accent     = $s['accent_color'] ?: '#1C768C';
		$dark       = $s['dark_color']   ?: '#042F46';
		$desc_color = $s['desc_color']   ?: 'rgba(4,47,70,0.62)';
		$pw         = (int) ( $s['panel_width'] ?: 230 );
		$mh         = (int) ( $s['min_height']  ?: 340 );

		$this->ddl_style( [
			'.gmm' => [
				'--dmm-accent'   => $accent,
				'--dmm-dark'     => $dark,
				'--dmm-left-bg'  => $left_bg,
				'--dmm-desc'     => $desc_color,
				'--dmm-pw'       => $pw . 'px',
				'--dmm-mh'       => $mh . 'px',
			],
		] );

		$count = (int) ( $s['sections_count'] ?: 3 );

		$sections = [];
		for ( $i = 1; $i <= $count; $i++ ) {
			$sections[] = [
				'heading' => $s[ "col{$i}_heading" ] ?? '',
				'links'   => $s[ "col{$i}_links" ]   ?? [],
			];
		}
		?>
		<div class="gmm" data-nosnippet>

			<div class="dmm-left">
				<?php if ( $s['cat_text'] ) : ?>
					<div class="dmm-cat"><?php echo esc_html( $s['cat_text'] ); ?></div>
				<?php endif; ?>

				<?php if ( $s['menu_title'] ) : ?>
					<h2 class="dmm-title"><?php echo wp_kses_post( $s['menu_title'] ); ?></h2>
				<?php endif; ?>

				<?php if ( $s['menu_desc'] ) : ?>
					<p class="dmm-desc"><?php echo wp_kses_post( $s['menu_desc'] ); ?></p>
				<?php endif; ?>

				<?php echo $this->_render_left_btn( $s, 'btn1' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php echo $this->_render_left_btn( $s, 'btn2' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>

			<div class="dmm-cols">
				<?php foreach ( $sections as $ci => $section ) : ?>

					<?php if ( $ci > 0 ) : ?>
						<div class="dmm-div"></div>
					<?php endif; ?>

					<div class="dmm-col">
						<?php if ( $section['heading'] ) : ?>
							<div class="dmm-col-h"><?php echo esc_html( $section['heading'] ); ?></div>
						<?php endif; ?>

						<?php foreach ( $section['links'] as $link ) :
							if ( empty( $link['text'] ) ) continue;
							$href     = ! empty( $link['url']['url'] ) ? esc_url( $link['url']['url'] ) : '#';
							$ext      = ! empty( $link['url']['is_external'] );
							$nofollow = ! empty( $link['url']['nofollow'] );
							$rel      = $ext ? 'noopener noreferrer' : ( $nofollow ? 'nofollow' : '' );
						?>
							<a href="<?php echo $href; ?>"
							   class="dmm-link"
							   <?php if ( $ext ) echo 'target="_blank"'; ?>
							   <?php if ( $rel ) echo 'rel="' . esc_attr( $rel ) . '"'; ?>
							>
								<?php echo esc_html( $link['text'] ); ?>
								<?php if ( ! empty( $link['sub'] ) ) : ?>
									<span class="dmm-link-sub"><?php echo esc_html( $link['sub'] ); ?></span>
								<?php endif; ?>
							</a>
						<?php endforeach; ?>
					</div>

				<?php endforeach; ?>
			</div>

		</div>
		<?php
	}

	// ── HELPERS ───────────────────────────────────────────────────────────────

	/** Renders a left-panel button using ddp-btn-* classes (matches Button Row widget). */
	private function _render_left_btn( array $s, string $prefix ): string {
		$text = trim( $s[ "{$prefix}_text" ] ?? '' );
		if ( ! $text ) return '';

		$url_arr  = $s[ "{$prefix}_url" ] ?? [];
		$href     = ! empty( $url_arr['url'] ) ? esc_url( $url_arr['url'] ) : '#';
		$ext      = ! empty( $url_arr['is_external'] );
		$nofollow = ! empty( $url_arr['nofollow'] );
		$rel      = $ext ? 'noopener noreferrer' : ( $nofollow ? 'nofollow' : '' );

		$style   = $s[ "{$prefix}_style" ] ?? 'ddp-btn-p';
		$size    = $s[ "{$prefix}_size" ]  ?? '';
		$pill    = $s[ "{$prefix}_pill" ]  ?? '';

		$classes = 'ddp-brw-btn dmm-left-btn ' . esc_attr( $style );
		if ( $size )           $classes .= ' ' . esc_attr( $size );
		if ( 'yes' === $pill ) $classes .= ' ddp-btn-pill';

		$target_attr = $ext ? ' target="_blank"' : '';
		$rel_attr    = $rel ? ' rel="' . esc_attr( $rel ) . '"' : '';

		return sprintf(
			'<a href="%s" class="%s"%s%s>%s</a>',
			$href,
			esc_attr( $classes ),
			$target_attr,
			$rel_attr,
			esc_html( $text )
		);
	}

	/** Builds the link repeater control args. */
	private function _links_repeater( string $CM, array $defaults ): array {
		$rep = new \Elementor\Repeater();
		$rep->add_control( 'text', [
			'label'       => 'Link Text',
			'type'        => $CM::TEXT,
			'default'     => '',
			'label_block' => true,
		] );
		$rep->add_control( 'url', [
			'label'         => 'URL',
			'type'          => $CM::URL,
			'default'       => [ 'url' => '' ],
			'label_block'   => true,
			'autocomplete'  => true,
		] );
		$rep->add_control( 'sub', [
			'label'       => 'Sub-label (optional)',
			'type'        => $CM::TEXT,
			'default'     => '',
			'label_block' => true,
			'description' => 'Small muted text shown below the link label.',
		] );

		return [
			'label'       => 'Links',
			'type'        => $CM::REPEATER,
			'fields'      => $rep->get_controls(),
			'default'     => $defaults,
			'title_field' => '{{{ text }}}',
		];
	}

	/** Shared button style options — mirrors ddl-button-row.php exactly. */
	private function _btn_style_options(): array {
		return [
			'ddp-btn-p'  => 'Primary teal',
			'ddp-btn-g'  => 'Ghost (white outline)',
			'ddp-btn-dk' => 'Navy',
			'ddp-btn-ol' => 'Outline (light)',
			'ddp-btn-lt' => 'Soft sky',
		];
	}

	/** Shared button size options — mirrors ddl-button-row.php exactly. */
	private function _btn_size_options(): array {
		return [
			''           => 'Default',
			'ddp-btn-sm' => 'Small',
			'ddp-btn-lg' => 'Large',
		];
	}

	/** Base CSS for the dmm-* layout classes. Uses CSS custom properties for theming. */
	private function _base_css(): string {
		return <<<'CSS'
<style id="dmm-base-style">
.gmm {
	--dmm-accent:  #1C768C;
	--dmm-dark:    #042F46;
	--dmm-left-bg: #EAF6FB;
	--dmm-desc:    rgba(4,47,70,0.62);
	--dmm-pw:      230px;
	--dmm-mh:      340px;
	display: flex;
	font-family: "Open Sans", sans-serif;
	min-height: var(--dmm-mh);
	background: #fff;
}
.gmm * { box-sizing: border-box; }

/* Left promo panel */
.dmm-left {
	width: var(--dmm-pw);
	flex-shrink: 0;
	background: var(--dmm-left-bg);
	padding: 28px 22px;
	display: flex;
	flex-direction: column;
	border-right: 1px solid rgba(4,47,70,0.08);
}
.dmm-cat {
	font-size: 10px;
	font-weight: 700;
	letter-spacing: 1.5px;
	text-transform: uppercase;
	color: var(--dmm-accent);
	margin-bottom: 10px;
}
.dmm-title {
	font-family: 'Poppins', 'Poppins', sans-serif;
	font-size: 18px;
	font-weight: 800;
	color: var(--dmm-dark);
	line-height: 1.3;
	margin: 0 0 9px;
}
.dmm-desc {
	font-size: 12px;
	color: var(--dmm-desc);
	line-height: 1.65;
	margin: 0 0 18px;
	flex: 1;
}

/* Left panel buttons — full-width block, spaced apart */
.dmm-left-btn {
	display: block !important;
	width: 100%;
	text-align: center;
	margin-bottom: 8px;
	text-decoration: none !important;
}
.dmm-left-btn:last-child { margin-bottom: 0; }

/* Link columns */
.dmm-cols {
	display: flex;
	flex: 1;
	padding: 24px 28px;
	gap: 0;
}
.dmm-col {
	flex: 1;
	min-width: 0;
	padding: 0 18px;
}
.dmm-col:first-child { padding-left: 0; }
.dmm-col:last-child  { padding-right: 0; }

.dmm-col-h {
	font-size: 10px;
	font-weight: 700;
	letter-spacing: 1.2px;
	text-transform: uppercase;
	color: var(--dmm-dark);
	border-bottom: 2px solid var(--dmm-accent);
	padding-bottom: 7px;
	margin-bottom: 12px;
}
.dmm-link {
	display: flex;
	align-items: flex-start;
	gap: 6px;
	font-size: 13px;
	font-weight: 600;
	color: var(--dmm-dark) !important;
	text-decoration: none !important;
	padding: 6px 0;
	border-bottom: 1px solid rgba(4,47,70,0.06);
	transition: color 0.15s, padding-left 0.15s;
	line-height: 1.3;
}
.dmm-link:last-child  { border-bottom: none; }
.dmm-link:hover       { color: var(--dmm-accent) !important; padding-left: 4px; }
.dmm-link::before     { content: "\203a"; color: var(--dmm-accent); font-size: 14px; flex-shrink: 0; line-height: 1.35; }

.dmm-link-sub {
	font-size: 11px;
	font-weight: 400;
	color: rgba(4,47,70,0.48);
	display: block;
}

/* Column divider */
.dmm-div {
	width: 1px;
	background: rgba(4,47,70,0.07);
	flex-shrink: 0;
}
</style>
CSS;
	}
}
