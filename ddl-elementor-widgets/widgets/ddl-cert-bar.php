<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Cert Bar — ddp-cert-row / ddp-cert-logos
 * Accreditation / logo bar — text on the left, partner logos on the right.
 */
class DDL_Widget_Cert_Bar extends DDL_Widget_Base {

	public function get_name()  { return 'ddl-cert-bar'; }
	public function get_title() { return __( 'DDL Cert / Logo Bar', 'ddl-widgets' ); }
	public function get_icon()  { return 'eicon-logo'; }

	protected function register_controls() {
		$CM = \Elementor\Controls_Manager::class;

		$this->start_controls_section( 'sec_content', [ 'label' => 'Text' ] );
			$this->add_control( 'heading', [ 'label' => 'Heading',     'type' => $CM::TEXT,    'default' => '', 'placeholder' => 'Registered and accountable' ] );
			$this->add_control( 'desc',    [ 'label' => 'Description', 'type' => $CM::TEXTAREA,'default' => '' ] );
		$this->end_controls_section();

		$this->start_controls_section( 'sec_logos', [ 'label' => 'Logos' ] );
			$rep = new \Elementor\Repeater();
			$rep->add_control( 'image',  [ 'label' => 'Logo Image', 'type' => $CM::MEDIA ] );
			$rep->add_control( 'alt',    [ 'label' => 'Alt Text',   'type' => $CM::TEXT ] );
			$rep->add_control( 'url',    [ 'label' => 'Link URL',   'type' => $CM::URL ] );
			$rep->add_control( 'height', [ 'label' => 'Height (px)','type' => $CM::NUMBER, 'default' => 44, 'min' => 20, 'max' => 120 ] );
			$this->add_control( 'logos', [
				'label'       => 'Logos',
				'type'        => $CM::REPEATER,
				'fields'      => $rep->get_controls(),
				'title_field' => '{{{ alt }}}',
			] );
			$this->add_control( 'logo_gap', [
				'label'   => 'Gap Between Logos (px)',
				'type'    => $CM::NUMBER,
				'default' => 28,
				'min'     => 8,
				'max'     => 64,
			] );
			$this->add_control( 'logos_align', [
				'label'   => 'Logo Alignment',
				'type'    => $CM::SELECT,
				'default' => 'center',
				'options' => [ 'flex-start' => 'Left', 'center' => 'Centre', 'flex-end' => 'Right' ],
			] );
			$this->add_control( 'mobile_logo_height', [
				'label'       => 'Max Logo Height on Mobile (px)',
				'description' => 'Caps logo height on small screens to prevent overflow.',
				'type'        => $CM::NUMBER,
				'default'     => 36,
				'min'         => 16,
				'max'         => 80,
			] );
		$this->end_controls_section();

		$this->start_controls_section( 'style_cert', [ 'label' => 'Style', 'tab' => \Elementor\Controls_Manager::TAB_STYLE ] );
			$this->add_control( 'section_bg',    [ 'label' => 'Background',   'type' => $CM::COLOR ] );
			$this->add_control( 'heading_color', [ 'label' => 'Heading',      'type' => $CM::COLOR ] );
			$this->add_control( 'desc_color',    [ 'label' => 'Description',  'type' => $CM::COLOR ] );
		$this->end_controls_section();
	}

	protected function render() {
		$s   = $this->get_settings_for_display();
		$id  = $this->get_id();
		$gap = absint( $s['logo_gap']          ?: 28 ) . 'px';
		$mh  = absint( $s['mobile_logo_height'] ?: 36 ) . 'px';
		$aln = esc_attr( $s['logos_align'] ?: 'center' );

		$this->ddl_style( [
			'.ddp-cert-row'    => [ 'background' => $s['section_bg'] ?: '' ],
			'.ddp-cert-row h3' => [ 'color' => $s['heading_color'] ?: '' ],
			'.ddp-cert-row p'  => [ 'color' => $s['desc_color'] ?: '' ],
		] );
		?>
		<style>
		/* Layout: two columns on desktop, stacked on mobile */
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-cert-row{display:flex;align-items:center;gap:32px;flex-wrap:wrap;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-cert-row>div:first-child{flex:1 1 260px;min-width:0;}
		/* Logo strip */
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-cert-logos{display:flex;flex-wrap:wrap;align-items:center;justify-content:<?php echo $aln; ?>;gap:16px <?php echo esc_attr( $gap ); ?>;flex:1 1 260px;min-width:0;}
		/* Constrain images — override any inline height on mobile */
		@media(max-width:768px){
			.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-cert-row{flex-direction:column;align-items:flex-start;gap:20px;}
			.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-cert-row>div:first-child{flex:none;width:100%;}
			.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-cert-logos{flex:none;width:100%;justify-content:center;gap:12px 20px;}
			.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-cert-logos img,
			.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-cert-logos a img{height:auto !important;max-height:<?php echo esc_attr( $mh ); ?>;max-width:120px;width:auto;}
		}
		</style>
		<div class="ddp-cert-row">
			<div>
				<?php if ( $s['heading'] ) : ?>
					<h3><?php echo esc_html( $s['heading'] ); ?></h3>
				<?php endif; ?>
				<?php if ( $s['desc'] ) : ?>
					<p><?php echo esc_html( $s['desc'] ); ?></p>
				<?php endif; ?>
			</div>
			<?php if ( ! empty( $s['logos'] ) ) : ?>
				<div class="ddp-cert-logos">
					<?php foreach ( $s['logos'] as $logo ) :
						if ( empty( $logo['image']['url'] ) ) continue;
						$height   = ! empty( $logo['height'] ) ? (int) $logo['height'] : 44;
						$img      = '<img src="' . esc_url( $logo['image']['url'] ) . '" alt="' . esc_attr( $logo['alt'] ) . '" style="height:' . $height . 'px;width:auto;object-fit:contain;">';
						$has_link = ! empty( $logo['url']['url'] );
					?>
						<?php if ( $has_link ) : ?>
							<a href="<?php echo esc_url( $logo['url']['url'] ); ?>"<?php echo ! empty( $logo['url']['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>><?php echo $img; // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
						<?php else : ?>
							<?php echo $img; // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<?php endif; ?>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}
}
