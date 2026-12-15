<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class DDL_Widget_Footer extends DDL_Widget_Base {

	public function get_name()  { return 'ddl-footer'; }
	public function get_title() { return __( 'DDL Footer', 'ddl-widgets' ); }
	public function get_icon()  { return 'eicon-footer'; }

	protected function register_controls() {
		$CM = \Elementor\Controls_Manager::class;

		// ── Logo ───────────────────────────────────────────────────────────────
		$this->start_controls_section( 'sec_logo', [ 'label' => 'Logo' ] );
		$this->add_control( 'logo', [ 'label' => 'Logo Image', 'type' => $CM::MEDIA, 'description' => 'Leave empty to use the white Diversity Dreams logo that ships with the plugin.' ] );
		$this->add_control( 'logo_alt', [ 'label' => 'Logo Alt Text', 'type' => $CM::TEXT, 'default' => 'Diversity Dreams' ] );
		$this->add_control( 'logo_height', [ 'label' => 'Logo Height (px)', 'type' => $CM::NUMBER, 'default' => 46, 'min' => 24, 'max' => 100 ] );
		$this->end_controls_section();

		// ── CTA Links ──────────────────────────────────────────────────────────
		$this->start_controls_section( 'sec_cta', [ 'label' => 'CTA Links (Top Bar)' ] );
		$rep = new \Elementor\Repeater();
		$rep->add_control( 'icon',  [ 'label' => 'Icon Image', 'type' => $CM::MEDIA ] );
		$rep->add_control( 'label', [ 'label' => 'Label', 'type' => $CM::TEXT, 'default' => 'Link' ] );
		$rep->add_control( 'url',   [ 'label' => 'URL', 'type' => $CM::URL, 'default' => [ 'url' => '/' ] ] );
		$this->add_control( 'cta_links', [
			'label'       => 'CTA Links',
			'type'        => $CM::REPEATER,
			'fields'      => $rep->get_controls(),
			'default'     => [
				[ 'label' => 'Find Support', 'url' => [ 'url' => '/find-support/' ] ],
				[ 'label' => 'Get Involved', 'url' => [ 'url' => '/get-involved/' ] ],
				[ 'label' => 'Partner With Us', 'url' => [ 'url' => '/partner-with-us/' ] ],
				[ 'label' => 'Donate', 'url' => [ 'url' => '/donate/' ] ],
			],
			'title_field' => '{{{ label }}}',
		] );
		$this->end_controls_section();

		// ── Service Nav ────────────────────────────────────────────────────────
		$this->start_controls_section( 'sec_nav', [ 'label' => 'Program Navigation' ] );
		$rep2 = new \Elementor\Repeater();
		$rep2->add_control( 'label', [ 'label' => 'Label', 'type' => $CM::TEXT, 'default' => 'Service' ] );
		$rep2->add_control( 'url',   [ 'label' => 'URL', 'type' => $CM::URL, 'default' => [ 'url' => '/' ] ] );
		$this->add_control( 'nav_links', [
			'label'       => 'Nav Links',
			'type'        => $CM::REPEATER,
			'fields'      => $rep2->get_controls(),
			'default'     => [
				[ 'label' => 'Programs', 'url' => [ 'url' => '/programs/' ] ],
				[ 'label' => 'Nature and Play', 'url' => [ 'url' => '/nature-and-play/' ] ],
				[ 'label' => 'Planning Ahead Together', 'url' => [ 'url' => '/planning-ahead-together/' ] ],
				[ 'label' => 'Community Activities', 'url' => [ 'url' => '/community-activities/' ] ],
				[ 'label' => 'Resources', 'url' => [ 'url' => '/resources/' ] ],
			],
			'title_field' => '{{{ label }}}',
		] );
		$this->end_controls_section();

		// ── Offices ────────────────────────────────────────────────────────────
		$this->start_controls_section( 'sec_offices', [ 'label' => 'Offices Column' ] );
		$this->add_control( 'offices_heading', [ 'label' => 'Column Heading', 'type' => $CM::TEXT, 'default' => 'Where We Work' ] );
		$rep3 = new \Elementor\Repeater();
		$rep3->add_control( 'name', [ 'label' => 'Office Name', 'type' => $CM::TEXT, 'default' => '' ] );
		$rep3->add_control( 'url',  [ 'label' => 'Map URL (optional)', 'type' => $CM::URL ] );
		$this->add_control( 'offices', [
			'label'       => 'Locations',
			'type'        => $CM::REPEATER,
			'fields'      => $rep3->get_controls(),
			'default'     => [
				[ 'name' => 'Western Sydney, NSW' ],
			],
			'title_field' => '{{{ name }}}',
		] );
		$this->add_control( 'email', [ 'label' => 'Email Address', 'type' => $CM::TEXT, 'default' => '', 'placeholder' => 'Add once the public email is confirmed' ] );
		$this->add_control( 'abn',   [ 'label' => 'ABN', 'type' => $CM::TEXT, 'default' => 'ABN 23 688 629 156' ] );
		$this->add_control( 'social_fb',  [ 'label' => 'Facebook URL',  'type' => $CM::URL ] );
		$this->add_control( 'social_ig',  [ 'label' => 'Instagram URL', 'type' => $CM::URL ] );
		$this->add_control( 'social_li',  [ 'label' => 'LinkedIn URL',  'type' => $CM::URL ] );
		$this->end_controls_section();

		// ── Quick Links ────────────────────────────────────────────────────────
		$this->start_controls_section( 'sec_quick', [ 'label' => 'Quick Links Column' ] );
		$this->add_control( 'quick_heading', [ 'label' => 'Column Heading', 'type' => $CM::TEXT, 'default' => 'Quick Links' ] );
		$rep4 = new \Elementor\Repeater();
		$rep4->add_control( 'label', [ 'label' => 'Label', 'type' => $CM::TEXT, 'default' => 'Page' ] );
		$rep4->add_control( 'url',   [ 'label' => 'URL', 'type' => $CM::URL, 'default' => [ 'url' => '/' ] ] );
		$this->add_control( 'quick_links', [
			'label'       => 'Links',
			'type'        => $CM::REPEATER,
			'fields'      => $rep4->get_controls(),
			'default'     => [
				[ 'label' => 'About Us', 'url' => [ 'url' => '/about-us/' ] ],
				[ 'label' => 'Volunteering', 'url' => [ 'url' => '/volunteering/' ] ],
				[ 'label' => 'Workforce', 'url' => [ 'url' => '/workforce/' ] ],
				[ 'label' => 'Funding and Tenders', 'url' => [ 'url' => '/funding-and-tenders/' ] ],
				[ 'label' => 'Contact Us', 'url' => [ 'url' => '/contact-us/' ] ],
			],
			'title_field' => '{{{ label }}}',
		] );
		$this->end_controls_section();

		// ── Policies ───────────────────────────────────────────────────────────
		$this->start_controls_section( 'sec_policies', [ 'label' => 'Policies Column' ] );
		$this->add_control( 'policies_heading', [ 'label' => 'Column Heading', 'type' => $CM::TEXT, 'default' => 'Policies' ] );
		$rep5 = new \Elementor\Repeater();
		$rep5->add_control( 'label', [ 'label' => 'Label', 'type' => $CM::TEXT, 'default' => 'Policy' ] );
		$rep5->add_control( 'url',   [ 'label' => 'URL', 'type' => $CM::URL, 'default' => [ 'url' => '/' ] ] );
		$this->add_control( 'policy_links', [
			'label'       => 'Links',
			'type'        => $CM::REPEATER,
			'fields'      => $rep5->get_controls(),
			'default'     => [
				[ 'label' => 'Privacy and Feedback', 'url' => [ 'url' => '/governance/' ] ],
				[ 'label' => 'ABN Lookup', 'url' => [ 'url' => 'https://abr.business.gov.au/ABN/View?id=23688629156', 'is_external' => true ] ],
			],
			'title_field' => '{{{ label }}}',
		] );
		$this->end_controls_section();

		// ── Acknowledgement ────────────────────────────────────────────────────
		$this->start_controls_section( 'sec_ack', [ 'label' => 'Acknowledgement of Country' ] );
		$this->add_control( 'ack_icon',    [ 'label' => 'Icon Image', 'type' => $CM::MEDIA ] );
		$this->add_control( 'ack_heading', [ 'label' => 'Heading', 'type' => $CM::TEXT, 'default' => 'Acknowledgement of Country' ] );
		$this->add_control( 'ack_text',    [
			'label'   => 'Acknowledgement Text',
			'type'    => $CM::TEXTAREA,
			'rows'    => 6,
			'default' => 'Diversity Dreams acknowledges the Traditional Custodians of the lands across Western Sydney and New South Wales where we live and work. We pay our respects to Elders past and present, and recognise the continuing connection of Aboriginal and Torres Strait Islander peoples to Country, culture and community.',
		] );
		$this->end_controls_section();

		// ── Bottom Bar ─────────────────────────────────────────────────────────
		$this->start_controls_section( 'sec_bottom', [ 'label' => 'Bottom Bar' ] );
		$this->add_control( 'company_name', [ 'label' => 'Company Name (for copyright)', 'type' => $CM::TEXT, 'default' => 'Diversity Dreams Limited' ] );
		$rep6 = new \Elementor\Repeater();
		$rep6->add_control( 'label', [ 'label' => 'Label', 'type' => $CM::TEXT, 'default' => 'Privacy Policy' ] );
		$rep6->add_control( 'url',   [ 'label' => 'URL', 'type' => $CM::URL, 'default' => [ 'url' => '/' ] ] );
		$this->add_control( 'legal_links', [
			'label'       => 'Legal Links',
			'type'        => $CM::REPEATER,
			'fields'      => $rep6->get_controls(),
			'default'     => [
				[ 'label' => 'Privacy and Feedback', 'url' => [ 'url' => '/governance/' ] ],
				[ 'label' => 'ABN Lookup', 'url' => [ 'url' => 'https://abr.business.gov.au/ABN/View?id=23688629156', 'is_external' => true ] ],
			],
			'title_field' => '{{{ label }}}',
		] );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();

		$logo_url    = esc_url( ! empty( $s['logo']['url'] ) ? $s['logo']['url'] : DDL_Tokens::asset( 'logos/ddl-logo-horizontal-tagline-white.svg' ) );
		$logo_alt    = esc_attr( $s['logo_alt'] ?: 'Diversity Dreams' );
		$logo_h      = absint( $s['logo_height'] ?: 46 );
		$ack_icon    = ! empty( $s['ack_icon']['url'] ) ? esc_url( $s['ack_icon']['url'] ) : '';
		$company     = esc_html( $s['company_name'] ?: 'Diversity Dreams' );

		// Flat look: no borders on the top link buttons (Find Support, Get Involved, Partner With Us, Donate), the social icon boxes or the Acknowledgement of Country card.
		$this->ddl_style( [
			'.ddf-cta-a'     => [ 'border' => '0' ],
			'.ddf-social a'  => [ 'border' => '0' ],
			'.ddf-ack'       => [ 'border' => '0' ],
		] );

		// Social URLs
		$fb = ! empty( $s['social_fb']['url'] ) ? esc_url( $s['social_fb']['url'] ) : '';
		$ig = ! empty( $s['social_ig']['url'] ) ? esc_url( $s['social_ig']['url'] ) : '';
		$li = ! empty( $s['social_li']['url'] ) ? esc_url( $s['social_li']['url'] ) : '';
		?>
		<div class="ddf-wrap">

		<!-- CTA Top Strip -->
		<div class="ddf-top">
			<div class="ddf-top-in">
				<div class="ddf-logo">
					<?php if ( $logo_url ) : ?>
						<img src="<?php echo $logo_url; ?>" alt="<?php echo $logo_alt; ?>" style="height:<?php echo $logo_h; ?>px;width:auto;">
					<?php endif; ?>
				</div>
				<div class="ddf-cta-links">
					<?php foreach ( (array) $s['cta_links'] as $item ) :
						$href    = ! empty( $item['url']['url'] ) ? esc_url( $item['url']['url'] ) : '#';
						$ext     = ! empty( $item['url']['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
						$ico_url = ! empty( $item['icon']['url'] ) ? esc_url( $item['icon']['url'] ) : '';
					?>
					<a href="<?php echo $href; ?>" class="ddf-cta-a"<?php echo $ext; ?>>
						<?php if ( $ico_url ) : ?>
							<img src="<?php echo $ico_url; ?>" alt="<?php echo esc_attr( $item['label'] ); ?>">
						<?php endif; ?>
						<?php echo esc_html( $item['label'] ); ?>
					</a>
					<?php endforeach; ?>
				</div>
			</div>
		</div>

		<!-- Service Navigation -->
		<div class="ddf-nav">
			<div class="ddf-nav-in">
				<?php foreach ( (array) $s['nav_links'] as $item ) :
					$href = ! empty( $item['url']['url'] ) ? esc_url( $item['url']['url'] ) : '#';
					$ext  = ! empty( $item['url']['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
				?>
				<a href="<?php echo $href; ?>" class="ddf-nav-a"<?php echo $ext; ?>><?php echo esc_html( $item['label'] ); ?></a>
				<?php endforeach; ?>
			</div>
		</div>

		<!-- Main Grid -->
		<div class="ddf-main">
			<div class="ddf-main-in">

				<!-- Offices -->
				<div>
					<?php if ( $s['offices_heading'] ) : ?>
						<div class="ddf-col-h"><?php echo esc_html( $s['offices_heading'] ); ?></div>
					<?php endif; ?>
					<?php foreach ( (array) $s['offices'] as $loc ) :
						$map_url = ! empty( $loc['url']['url'] ) ? esc_url( $loc['url']['url'] ) : '';
					?>
					<?php if ( $map_url ) : ?>
						<a href="<?php echo $map_url; ?>" class="ddf-place ddf-place-a" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $loc['name'] ); ?></a>
					<?php else : ?>
						<div class="ddf-place"><?php echo esc_html( $loc['name'] ); ?></div>
					<?php endif; ?>
					<?php endforeach; ?>
					<?php if ( $s['email'] ) : ?>
						<div class="ddf-contact"><a href="mailto:<?php echo esc_attr( $s['email'] ); ?>"><?php echo esc_html( $s['email'] ); ?></a></div>
					<?php endif; ?>
					<?php if ( $s['abn'] ) : ?>
						<div class="ddf-abn"><?php echo esc_html( $s['abn'] ); ?></div>
					<?php endif; ?>
					<div class="ddf-social">
						<?php if ( $fb ) : ?>
							<a href="<?php echo $fb; ?>" aria-label="Facebook" target="_blank" rel="noopener noreferrer"><i class="flaticon flaticon-facebook"></i></a>
						<?php endif; ?>
						<?php if ( $ig ) : ?>
							<a href="<?php echo $ig; ?>" aria-label="Instagram" target="_blank" rel="noopener noreferrer"><i class="flaticon flaticon-instagram"></i></a>
						<?php endif; ?>
						<?php if ( $li ) : ?>
							<a href="<?php echo $li; ?>" aria-label="LinkedIn" target="_blank" rel="noopener noreferrer"><i class="flaticon flaticon-linkedin"></i></a>
						<?php endif; ?>
					</div>
				</div>

				<!-- Quick Links -->
				<div>
					<?php if ( $s['quick_heading'] ) : ?>
						<div class="ddf-col-h"><?php echo esc_html( $s['quick_heading'] ); ?></div>
					<?php endif; ?>
					<?php foreach ( (array) $s['quick_links'] as $item ) :
						$href = ! empty( $item['url']['url'] ) ? esc_url( $item['url']['url'] ) : '#';
						$ext  = ! empty( $item['url']['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
					?>
					<a href="<?php echo $href; ?>" class="ddf-link-a"<?php echo $ext; ?>><?php echo esc_html( $item['label'] ); ?></a>
					<?php endforeach; ?>
				</div>

				<!-- Policies -->
				<div>
					<?php if ( $s['policies_heading'] ) : ?>
						<div class="ddf-col-h"><?php echo esc_html( $s['policies_heading'] ); ?></div>
					<?php endif; ?>
					<?php foreach ( (array) $s['policy_links'] as $item ) :
						$href = ! empty( $item['url']['url'] ) ? esc_url( $item['url']['url'] ) : '#';
						$ext  = ! empty( $item['url']['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
					?>
					<a href="<?php echo $href; ?>" class="ddf-link-a"<?php echo $ext; ?>><?php echo esc_html( $item['label'] ); ?></a>
					<?php endforeach; ?>
				</div>

				<!-- Acknowledgement of Country -->
				<div class="ddf-ack">
					<div class="ddf-ack-head">
						<?php if ( $ack_icon ) : ?>
							<img src="<?php echo $ack_icon; ?>" alt="Acknowledgement of Country">
						<?php endif; ?>
						<?php if ( $s['ack_heading'] ) : ?>
							<strong><?php echo esc_html( $s['ack_heading'] ); ?></strong>
						<?php endif; ?>
					</div>
					<?php if ( $s['ack_text'] ) : ?>
						<p><?php echo wp_kses_post( $s['ack_text'] ); ?></p>
					<?php endif; ?>
				</div>

			</div>
		</div>

		<!-- Bottom Bar -->
		<div class="ddf-bot">
			<div class="ddf-bot-in">
				<div class="ddf-copy">&copy; <span class="ddf-year"></span> <?php echo $company; ?>. All rights reserved.</div>
				<div class="ddf-legal">
					<?php $legal = (array) $s['legal_links']; $count = count( $legal );
					foreach ( $legal as $i => $item ) :
						$href = ! empty( $item['url']['url'] ) ? esc_url( $item['url']['url'] ) : '#';
					?>
					<a href="<?php echo $href; ?>"><?php echo esc_html( $item['label'] ); ?></a>
					<?php if ( $i < $count - 1 ) : ?><div class="ddf-legal-div"></div><?php endif; ?>
					<?php endforeach; ?>
				</div>
			</div>
		</div>

		</div><!-- /.ddf-wrap -->
		<script>
		(function(){
			var els=document.querySelectorAll('.ddf-year');
			var y=new Date().getFullYear();
			els.forEach(function(el){el.textContent=y;});
		})();
		</script>
		<?php
	}
}
