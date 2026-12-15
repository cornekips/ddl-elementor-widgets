<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Mobile Menu — accordion drawer.
 * Nav items are managed via an Elementor repeater with a URL search picker.
 * CSS/JS uses plain #dmob-* IDs (single-instance header widget).
 */
class DDL_Widget_Mobile_Menu extends DDL_Widget_Base {

	public function get_name()  { return 'ddl-mobile-menu'; }
	public function get_title() { return __( 'DDL Mobile Menu', 'ddl-widgets' ); }
	public function get_icon()  { return 'eicon-nav-menu'; }

	protected function register_controls() {
		$CM = \Elementor\Controls_Manager::class;

		// ── Logo ─────────────────────────────────────────────────────────────────
		$this->start_controls_section( 'sec_logo', [ 'label' => 'Logo' ] );
			$this->add_control( 'logo_src', [
				'label'   => 'Bar Logo (colour)',
				'type'    => $CM::MEDIA,
				'default' => [ 'url' => 'https://staging.ddl.com.au/wp-content/uploads/2025/02/DDL-Logo-Original.webp' ],
			] );
			$this->add_control( 'logo_white_src', [
				'label'   => 'Drawer Logo (white)',
				'type'    => $CM::MEDIA,
				'default' => [ 'url' => 'https://staging.ddl.com.au/wp-content/uploads/2024/10/DDL_Logo-white-01.png' ],
			] );
		$this->end_controls_section();

		// ── Menu Items ────────────────────────────────────────────────────────────
		$this->start_controls_section( 'sec_items', [ 'label' => 'Menu Items' ] );

			$rep = new \Elementor\Repeater();

			$rep->add_control( 'item_type', [
				'label'   => 'Type',
				'type'    => $CM::SELECT,
				'default' => 'nav',
				'options' => [
					'nav'   => '■  Top-level Link',
					'group' => '▸  Sub-group Heading (no URL)',
					'sub'   => '↳  Sub-link',
				],
			] );

			$rep->add_control( 'item_label', [
				'label'       => 'Label',
				'type'        => $CM::TEXT,
				'label_block' => true,
				'placeholder' => 'e.g. Programs',
			] );

			$rep->add_control( 'item_url', [
				'label'       => 'URL  (search by page name)',
				'type'        => $CM::URL,
				'placeholder' => 'Search or paste URL…',
				'show_external' => true,
				'condition'   => [ 'item_type' => [ 'nav', 'sub' ] ],
			] );

			$rep->add_control( 'item_desc', [
				'label'       => 'Description (small text below link)',
				'type'        => $CM::TEXT,
				'label_block' => true,
				'placeholder' => 'e.g. Proposed Cumberland pilot',
				'condition'   => [ 'item_type' => 'sub' ],
			] );

			$this->add_control( 'nav_items', [
				'label'       => 'Items',
				'type'        => $CM::REPEATER,
				'fields'      => $rep->get_controls(),
				'title_field' => '{{{ item_type === "nav" ? "■" : item_type === "group" ? "▸" : "↳" }}} {{{ item_label }}}',
				'default'     => [
					// HOME
					[ 'item_type' => 'nav',   'item_label' => 'Home',               'item_url' => [ 'url' => '/' ] ],
					// About
					[ 'item_type' => 'nav',   'item_label' => 'About Us',           'item_url' => [ 'url' => '/about-us/' ] ],
					[ 'item_type' => 'sub',   'item_label' => 'Governance and Safety', 'item_url' => [ 'url' => '/governance/' ] ],
					// Programs
					[ 'item_type' => 'nav',   'item_label' => 'Programs',           'item_url' => [ 'url' => '/programs/' ] ],
					[ 'item_type' => 'sub',   'item_label' => 'Mobile Nature and Play',  'item_url' => [ 'url' => '/nature-and-play/' ] ],
					[ 'item_type' => 'sub',   'item_label' => 'Planning Ahead Together', 'item_url' => [ 'url' => '/planning-ahead-together/' ] ],
					[ 'item_type' => 'sub',   'item_label' => 'Community Activities',    'item_url' => [ 'url' => '/community-activities/' ] ],
					// Support
					[ 'item_type' => 'nav',   'item_label' => 'Find Support',       'item_url' => [ 'url' => '/find-support/' ] ],
					[ 'item_type' => 'sub',   'item_label' => 'Resources',          'item_url' => [ 'url' => '/resources/' ] ],
					[ 'item_type' => 'sub',   'item_label' => 'Referral Information', 'item_url' => [ 'url' => '/referrals/' ] ],
					// Get involved
					[ 'item_type' => 'nav',   'item_label' => 'Get Involved',       'item_url' => [ 'url' => '/get-involved/' ] ],
					[ 'item_type' => 'sub',   'item_label' => 'Volunteering',       'item_url' => [ 'url' => '/volunteering/' ] ],
					[ 'item_type' => 'sub',   'item_label' => 'Workforce',          'item_url' => [ 'url' => '/workforce/' ] ],
					[ 'item_type' => 'sub',   'item_label' => 'Partner With Us',    'item_url' => [ 'url' => '/partner-with-us/' ] ],
					[ 'item_type' => 'sub',   'item_label' => 'Funding and Tenders', 'item_url' => [ 'url' => '/funding-and-tenders/' ] ],
					// Standalone
					[ 'item_type' => 'nav', 'item_label' => 'Donate',          'item_url' => [ 'url' => '/donate/' ] ],
					[ 'item_type' => 'nav', 'item_label' => 'Contact Us',      'item_url' => [ 'url' => '/contact-us/' ] ],
				],
			] );

		$this->end_controls_section();

		// ── CTAs ─────────────────────────────────────────────────────────────────
		$this->start_controls_section( 'sec_cta', [ 'label' => 'CTA Buttons' ] );
			$this->add_control( 'cta_primary_icon', [
				'label'   => 'Primary button icon',
				'type'    => $CM::ICONS,
				'default' => [ 'value' => 'fas fa-arrow-right', 'library' => 'fa-solid' ],
			] );
			$this->add_control( 'cta_primary_text', [
				'label'   => 'Primary text',
				'type'    => $CM::TEXT,
				'default' => 'Find Support',
			] );
			$this->add_control( 'cta_primary_url', [
				'label'   => 'Primary URL',
				'type'    => $CM::URL,
				'default' => [ 'url' => '/find-support/' ],
			] );
			$this->add_control( 'cta_ghost_icon', [
				'label'   => 'Ghost button icon',
				'type'    => $CM::ICONS,
				'default' => [ 'value' => 'fas fa-phone', 'library' => 'fa-solid' ],
			] );
			$this->add_control( 'cta_ghost_text', [
				'label'   => 'Ghost text',
				'type'    => $CM::TEXT,
				'default' => 'Donate',
			] );
			$this->add_control( 'cta_ghost_url', [
				'label'   => 'Ghost URL',
				'type'    => $CM::URL,
				'default' => [ 'url' => '/donate/' ],
			] );
		$this->end_controls_section();

		// ── Footer Links ──────────────────────────────────────────────────────────
		$this->start_controls_section( 'sec_footer', [ 'label' => 'Footer Links' ] );
			$frep = new \Elementor\Repeater();
			$frep->add_control( 'f_label', [ 'label' => 'Text', 'type' => $CM::TEXT ] );
			$frep->add_control( 'f_url',   [ 'label' => 'URL',  'type' => $CM::URL  ] );
			$this->add_control( 'footer_links', [
				'label'       => 'Links',
				'type'        => $CM::REPEATER,
				'fields'      => $frep->get_controls(),
				'title_field' => '{{{ f_label }}}',
				'default'     => [
					[ 'f_label' => 'Privacy Policy',  'f_url' => [ 'url' => '/privacy-policy/' ] ],
					[ 'f_label' => 'Partner With Us', 'f_url' => [ 'url' => '/partner-with-us/' ] ],
				],
			] );
		$this->end_controls_section();

		// ── Style ─────────────────────────────────────────────────────────────────
		$this->start_controls_section( 'sec_style', [
			'label' => 'Style',
			'tab'   => $CM::TAB_STYLE,
		] );
			$this->add_control( 'bar_bg',         [ 'label' => 'Bar background',   'type' => $CM::COLOR, 'default' => '#FFF8E8' ] );
			$this->add_control( 'drawer_head_bg', [ 'label' => 'Drawer header BG', 'type' => $CM::COLOR, 'default' => '#042F46' ] );
			$this->add_control( 'accent',         [ 'label' => 'Accent teal',     'type' => $CM::COLOR, 'default' => '#1C768C' ] );
			$this->add_control( 'nav_color',      [ 'label' => 'Nav link colour',  'type' => $CM::COLOR, 'default' => '#042F46' ] );
		$this->end_controls_section();
	}

	// ── Convert flat repeater list → nested nav array ─────────────────────────

	private function build_nav( array $items ) {
		$nav = [];
		foreach ( $items as $item ) {
			$type = $item['item_type'] ?? 'nav';

			if ( $type === 'nav' ) {
				$nav[] = [
					'label'    => $item['item_label'] ?? '',
					'url'      => $item['item_url']['url'] ?? '/',
					'external' => ! empty( $item['item_url']['is_external'] ),
					'groups'   => [],
				];

			} elseif ( $type === 'group' ) {
				if ( empty( $nav ) ) continue;
				$nav[ count( $nav ) - 1 ]['groups'][] = [
					'title' => $item['item_label'] ?? '',
					'links' => [],
				];

			} elseif ( $type === 'sub' ) {
				if ( empty( $nav ) ) continue;
				$ni =& $nav[ count( $nav ) - 1 ];
				if ( empty( $ni['groups'] ) ) {
					$ni['groups'][] = [ 'title' => '', 'links' => [] ];
				}
				$gi = count( $ni['groups'] ) - 1;
				$ni['groups'][ $gi ]['links'][] = [
					'url'      => $item['item_url']['url'] ?? '#',
					'text'     => $item['item_label'] ?? '',
					'desc'     => $item['item_desc'] ?? '',
					'external' => ! empty( $item['item_url']['is_external'] ),
				];
				unset( $ni );
			}
		}
		return $nav;
	}

	// ── Render ────────────────────────────────────────────────────────────────

	protected function render() {
		$s   = $this->get_settings_for_display();
		$eid = esc_attr( $this->get_id() );
		$w   = '.elementor-element-' . $eid;

		$bar_bg  = esc_attr( $s['bar_bg']         ?: '#FFF8E8' );
		$drh_bg  = esc_attr( $s['drawer_head_bg'] ?: '#042F46' );
		$accent  = esc_attr( $s['accent']          ?: '#1C768C' );
		$nav_col = esc_attr( $s['nav_color']       ?: '#042F46' );

		$logo_src   = esc_url( ! empty( $s['logo_src']['url'] ) ? $s['logo_src']['url'] : DDL_Tokens::asset( 'logos/ddl-logo-horizontal.svg' ) );
		$logo_white = esc_url( ! empty( $s['logo_white_src']['url'] ) ? $s['logo_white_src']['url'] : DDL_Tokens::asset( 'logos/ddl-logo-horizontal-white.svg' ) );

		$cta_p_text = esc_html( $s['cta_primary_text'] ?: 'Find Support' );
		$cta_p_href = esc_url( ! empty( $s['cta_primary_url']['url'] ) ? $s['cta_primary_url']['url'] : '/find-support/' );
		$cta_g_text = esc_html( $s['cta_ghost_text']   ?: 'Donate' );
		$cta_g_href = esc_url( ! empty( $s['cta_ghost_url']['url'] )  ? $s['cta_ghost_url']['url']  : '/donate/' );

		$nav = $this->build_nav( (array) ( $s['nav_items'] ?? [] ) );
		?>
<style>
/* ── Strip Elementor wrapper padding ── */
<?php echo $w; ?>,<?php echo $w; ?> .elementor-widget-container{padding:0!important;margin:0!important;line-height:normal;}
.e-con:has(>.elementor-element-<?php echo $eid; ?>),
.elementor-column:has(.elementor-element-<?php echo $eid; ?>),
.elementor-column:has(.elementor-element-<?php echo $eid; ?>) > .elementor-widget-wrap{padding:0!important;}
.elementor-section:has(.elementor-element-<?php echo $eid; ?>){padding:0!important;}
.elementor-section:has(.elementor-element-<?php echo $eid; ?>) > .elementor-container{padding:0!important;max-width:100%!important;width:100%!important;}

/* ── Hide theme mobile nav ── */
@media(max-width:1200px){
  .pxl-header-hidden-sidebar,.pxl-hidden-template-1,.pxl-header-menu{display:none!important;}
  .elementor-element-c3ef01d{display:none!important;}
}

/* ── Base ── */
#dmob{font-family:"Open Sans",sans-serif;}
#dmob *{box-sizing:border-box;}

/* ── Bar ── */
#dmob-bar{display:flex;align-items:center;justify-content:space-between;padding:8px 16px;background:<?php echo $bar_bg; ?>;}
#dmob-logo img{height:50px;width:auto;display:block;}
#dmob-bar-right{display:flex;align-items:center;gap:12px;}
#dmob-gt{display:flex;align-items:center;margin-left:auto;margin-right:12px;}
#dmob-gt .gt_switcher-popup{display:flex;align-items:center;gap:6px;font-size:12.5px;font-weight:600;color:<?php echo $nav_col; ?>!important;text-decoration:none!important;padding:6px 10px;border-radius:6px;border:1px solid rgba(4,47,70,0.15);background:#fff;transition:all .2s;}
#dmob-gt .gt_switcher-popup:hover{border-color:<?php echo $accent; ?>;color:<?php echo $accent; ?>!important;}
#dmob-gt .gt_switcher-popup img{height:16px;width:22px;object-fit:cover;border-radius:2px;}
#dmob-gt .gt_switcher{position:relative;}
#dmob-gt select.gt_selector{font-size:12px;padding:4px 8px;border:1px solid rgba(4,47,70,0.15);border-radius:6px;color:<?php echo $nav_col; ?>;background:#fff;}
#dmob-hamburger{width:36px;height:50px;background:none;border:none;cursor:pointer;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:5px;padding:4px;}
#dmob-hamburger span{display:block;width:24px;height:2px;background:<?php echo $nav_col; ?>;border-radius:2px;transition:all .3s;}

/* ── Overlay ── */
#dmob-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.45);z-index:9998;}
#dmob-overlay.active{display:block;}

/* ── Drawer ── */
#dmob-drawer{position:fixed;top:0;right:-100%;width:100%;width:100vw;height:100%;height:100dvh;background:#fff;z-index:9999;overflow-y:auto;transition:right .3s cubic-bezier(.4,0,.2,1);display:flex;flex-direction:column;box-shadow:-4px 0 24px rgba(0,0,0,0.15);}
#dmob-drawer.open{right:0;}
#dmob-drawer-head{display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1px solid #E3EEF3;flex-shrink:0;background:<?php echo $drh_bg; ?>;}
#dmob-drawer-head img{height:32px;width:auto;}
#dmob-close{width:36px;height:36px;background:rgba(255,255,255,0.1);border:none;border-radius:50%;cursor:pointer;display:flex;align-items:center;justify-content:center;color:#fff;font-size:18px;font-weight:300;transition:background .2s;}
#dmob-close:hover{background:rgba(255,255,255,0.2);}

/* ── Nav ── */
#dmob-nav{flex:1;overflow-y:auto;padding:8px 0;}
.dmob-item{border-bottom:1px solid rgba(4,47,70,0.08);}
.dmob-item-head{display:flex;align-items:center;justify-content:space-between;padding:0;}
.dmob-item-link{display:block;flex:1;padding:20px 24px;font-size:15px;font-weight:700;color:<?php echo $nav_col; ?>!important;text-decoration:none!important;font-family:'Poppins',sans-serif;transition:color .15s;}
.dmob-item-link:hover,.dmob-item-link.active{color:<?php echo $accent; ?>!important;}
.dmob-toggle{width:52px;height:52px;background:none;border:none;border-left:1px solid rgba(4,47,70,0.1);cursor:pointer;display:flex;align-items:center;justify-content:center;flex-shrink:0;transition:background .15s;margin-right:20px;}
.dmob-toggle:hover{background:rgba(4,47,70,0.05);}
.dmob-toggle svg{width:30px;height:30px;transition:transform .25s;color:<?php echo $nav_col; ?>;opacity:0.55;}
.dmob-item.open .dmob-toggle svg{transform:rotate(180deg);color:<?php echo $accent; ?>;opacity:1;}

/* ── Sub-panel ── */
.dmob-sub{display:none;background:#F8FAFC;border-top:1px solid rgba(4,47,70,0.06);}
.dmob-item.open .dmob-sub{display:block;}
.dmob-sub-group{padding:12px 0;}
.dmob-sub-group-title{font-size:9.5px;font-weight:700;letter-spacing:1.3px;text-transform:uppercase;color:<?php echo $accent; ?>;padding:8px 20px 4px 20px;display:block;}
.dmob-sub-link{display:flex;align-items:center;gap:8px;padding:10px 20px 10px 28px;font-size:13.5px;font-weight:600;color:<?php echo $nav_col; ?>!important;text-decoration:none!important;transition:color .15s,padding-left .15s;border-bottom:1px solid rgba(4,47,70,0.04);}
.dmob-sub-link:last-child{border-bottom:none;}
.dmob-sub-link::before{content:"\203a";color:<?php echo $accent; ?>;font-size:14px;line-height:1;flex-shrink:0;}
.dmob-sub-link:hover{color:<?php echo $accent; ?>!important;padding-left:32px;}
.dmob-sub-desc{font-size:11px;font-weight:400;color:rgba(4,47,70,0.45);display:block;}

/* ── CTAs ── */
#dmob-cta{padding:20px;border-top:1px solid #E3EEF3;flex-shrink:0;display:flex;flex-direction:column;gap:10px;}
.dmob-cta-btn{display:flex;align-items:center;justify-content:center;gap:8px;text-align:center;padding:13px 20px;border-radius:30px;font-size:14px;font-weight:700;text-decoration:none!important;transition:all .2s;font-family:'Poppins',sans-serif;}
.dmob-cta-btn i,.dmob-cta-btn svg{font-size:14px;width:14px;flex-shrink:0;}
.dmob-cta-p{background:<?php echo $accent; ?>;color:#fff!important;box-shadow:0 4px 14px rgba(38,158,187,0.3);}
.dmob-cta-p:hover{background:<?php echo $nav_col; ?>!important;}
.dmob-cta-g{color:<?php echo $nav_col; ?>!important;border:1.5px solid rgba(4,47,70,0.2);}
.dmob-cta-g:hover{border-color:<?php echo $accent; ?>!important;color:<?php echo $accent; ?>!important;}

/* ── Footer ── */
#dmob-footer{padding:12px 20px;text-align:center;border-top:1px solid #E3EEF3;}
#dmob-footer a{font-size:12px;color:rgba(4,47,70,0.45)!important;text-decoration:none!important;}
</style>

<div id="dmob">

<div id="dmob-bar">
  <a href="/" id="dmob-logo"><?php if ( $logo_src ) : ?><img src="<?php echo $logo_src; ?>" alt="Diversity Dreams"><?php endif; ?></a>
  <div id="dmob-gt"></div>
  <div id="dmob-bar-right">
    <button id="dmob-hamburger" aria-label="Open menu">
      <span></span><span></span><span></span>
    </button>
  </div>
</div>

<div id="dmob-overlay"></div>

<div id="dmob-drawer">
  <div id="dmob-drawer-head">
    <?php if ( $logo_white ) : ?><img src="<?php echo $logo_white; ?>" alt="Diversity Dreams"><?php endif; ?>
    <button id="dmob-close" aria-label="Close menu">&#x2715;</button>
  </div>

  <nav id="dmob-nav">
  <?php foreach ( $nav as $ni ) :
    $has_sub = ! empty( $ni['groups'] );
    $href    = esc_url( $ni['url'] );
    $target  = $ni['external'] ? ' target="_blank" rel="noopener noreferrer"' : '';
  ?>
    <div class="dmob-item">
      <div class="dmob-item-head">
        <a href="<?php echo $href; ?>"<?php echo $target; ?> class="dmob-item-link"><?php echo esc_html( $ni['label'] ); ?></a>
        <?php if ( $has_sub ) : ?>
          <button class="dmob-toggle" aria-label="Expand">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
        <?php endif; ?>
      </div>
      <?php if ( $has_sub ) : ?>
        <div class="dmob-sub">
          <?php foreach ( $ni['groups'] as $group ) : ?>
            <div class="dmob-sub-group">
              <?php if ( $group['title'] ) : ?>
                <span class="dmob-sub-group-title"><?php echo esc_html( $group['title'] ); ?></span>
              <?php endif; ?>
              <?php foreach ( $group['links'] as $link ) :
                $lhref = esc_url( $link['url'] );
                $ltgt  = $link['external'] ? ' target="_blank" rel="noopener noreferrer"' : '';
              ?>
                <a href="<?php echo $lhref; ?>"<?php echo $ltgt; ?> class="dmob-sub-link">
                  <?php echo esc_html( $link['text'] ); ?>
                  <?php if ( $link['desc'] ) : ?>
                    <span class="dmob-sub-desc"><?php echo esc_html( $link['desc'] ); ?></span>
                  <?php endif; ?>
                </a>
              <?php endforeach; ?>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
  </nav>

  <div id="dmob-cta">
    <a href="<?php echo $cta_p_href; ?>" class="dmob-cta-btn dmob-cta-p">
      <?php if ( ! empty( $s['cta_primary_icon']['value'] ) ) : ?>
        <?php \Elementor\Icons_Manager::render_icon( $s['cta_primary_icon'], [ 'aria-hidden' => 'true' ] ); ?>
      <?php endif; ?>
      <?php echo $cta_p_text; ?>
    </a>
    <a href="<?php echo $cta_g_href; ?>" class="dmob-cta-btn dmob-cta-g">
      <?php if ( ! empty( $s['cta_ghost_icon']['value'] ) ) : ?>
        <?php \Elementor\Icons_Manager::render_icon( $s['cta_ghost_icon'], [ 'aria-hidden' => 'true' ] ); ?>
      <?php endif; ?>
      <?php echo $cta_g_text; ?>
    </a>
  </div>

  <?php
  $footer_links = $s['footer_links'] ?? [];
  if ( ! empty( $footer_links ) ) : ?>
    <div id="dmob-footer">
      <?php foreach ( $footer_links as $i => $fl ) :
        $fhref = esc_url( $fl['f_url']['url'] ?? '#' );
        if ( $i > 0 ) echo ' &nbsp;&bull;&nbsp; ';
      ?>
        <a href="<?php echo $fhref; ?>"><?php echo esc_html( $fl['f_label'] ); ?></a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

</div><!-- #dmob-drawer -->
</div><!-- #dmob -->

<script>
(function(){
  var ham=document.getElementById("dmob-hamburger");
  var drawer=document.getElementById("dmob-drawer");
  var overlay=document.getElementById("dmob-overlay");
  var closeBtn=document.getElementById("dmob-close");

  function openDrawer(){drawer.classList.add("open");overlay.classList.add("active");document.body.style.overflow="hidden";}
  function closeDrawer(){drawer.classList.remove("open");overlay.classList.remove("active");document.body.style.overflow="";}

  if(ham)      ham.addEventListener("click",openDrawer);
  if(closeBtn) closeBtn.addEventListener("click",closeDrawer);
  if(overlay)  overlay.addEventListener("click",closeDrawer);

  document.querySelectorAll(".dmob-toggle").forEach(function(btn){
    btn.addEventListener("click",function(e){
      e.preventDefault();
      var item=btn.closest(".dmob-item");
      var wasOpen=item.classList.contains("open");
      document.querySelectorAll(".dmob-item.open").forEach(function(i){i.classList.remove("open");});
      if(!wasOpen) item.classList.add("open");
    });
  });

  (function injectGT(){
    var src=document.querySelector(".gtranslate_wrapper");
    var dest=document.getElementById("dmob-gt");
    if(src&&dest&&!dest.hasChildNodes()){dest.appendChild(src.cloneNode(true));}
    else if(!src){setTimeout(injectGT,300);}
  })();

  document.addEventListener("keydown",function(e){if(e.key==="Escape")closeDrawer();});
})();
</script>
<?php
	}
}
