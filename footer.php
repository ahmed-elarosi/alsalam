<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$c    = alsalam_config();
$home = alsalam_home_url();
?>
</main>

<div class="al-modal" id="prayerModal" role="dialog" aria-modal="true" aria-labelledby="prayerModalTitle" hidden>
	<div class="al-modal__backdrop" data-close-prayer></div>
	<div class="al-modal__panel">
		<button type="button" class="al-modal__close" data-close-prayer aria-label="<?php echo esc_attr( alsalam_t( 'modal_close' ) ); ?>">&times;</button>
		<h2 id="prayerModalTitle" class="al-modal__title"><?php echo esc_html( alsalam_t( 'modal_title' ) ); ?></h2>
		<div class="mawaqit-container">
			<iframe
				data-src="<?php echo esc_url( $c['mawaqit_url'] ); ?>"
				title="<?php echo esc_attr( $c['org_name'] . ' – ' . alsalam_t( 'modal_title' ) ); ?>"
				scrolling="no"
				referrerpolicy="no-referrer-when-downgrade"></iframe>
		</div>
		<p class="al-modal__fallback">
			<a href="<?php echo esc_url( $c['mawaqit_page'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( alsalam_t( 'modal_fallback' ) ); ?></a>
		</p>
	</div>
</div>

<footer class="site-footer">
	<div class="footer-grid">
		<div class="footer-col">
			<img class="site-logo" src="<?php echo esc_url( get_template_directory_uri() . '/assets/logo.png' ); ?>" width="60" height="60" alt="Al-Salam Verein e.V. VS-Schwenningen">
			<p><?php echo esc_html( alsalam_t( 'footer_tagline' ) ); ?></p>
			<div class="social-icons">
				<?php foreach ( alsalam_social_links() as $s ) : ?>
					<a href="<?php echo esc_url( $s['url'] ); ?>" aria-label="<?php echo esc_attr( $s['label'] ); ?>" rel="noopener"><?php echo esc_html( $s['text'] ); ?></a>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="footer-col">
			<h3 class="footer-heading"><?php echo esc_html( alsalam_t( 'footer_about' ) ); ?></h3>
			<address>
				<p><?php echo esc_html( $c['street'] ); ?><br><?php echo esc_html( $c['zip'] . ' ' . $c['city'] ); ?></p>
				<p><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $c['phone'] ) ); ?>" dir="ltr"><?php echo esc_html( $c['phone'] ); ?></a></p>
				<p><a href="mailto:<?php echo esc_attr( $c['email'] ); ?>"><?php echo esc_html( $c['email'] ); ?></a></p>
			</address>
			<p><?php echo esc_html( alsalam_t( 'tax_label' ) ); ?>: <span dir="ltr"><?php echo esc_html( $c['tax_no'] ); ?></span></p>
			<p><?php echo esc_html( alsalam_t( 'register_label' ) ); ?>: <span dir="ltr"><?php echo esc_html( $c['register_no'] ); ?></span></p>
		</div>

		<div class="footer-col">
			<h3 class="footer-heading"><?php echo esc_html( alsalam_t( 'footer_donate' ) ); ?></h3>
			<p><?php echo esc_html( $c['org_name'] ); ?></p>
			<a class="btn-paypal" href="<?php echo esc_url( $c['paypal_url'] ); ?>" target="_blank" rel="noopener noreferrer">
				<?php echo esc_html( alsalam_t( 'donate_paypal' ) ); ?>
			</a>
			<p class="mt"><?php echo esc_html( alsalam_t( 'footer_donate_text' ) ); ?></p>
		</div>

		<div class="footer-col">
			<h3 class="footer-heading"><?php echo esc_html( alsalam_t( 'footer_pages' ) ); ?></h3>
			<a href="<?php echo esc_url( $home ); ?>"><?php echo esc_html( alsalam_t( 'home' ) ); ?></a>
			<a href="<?php echo esc_url( $home . '#about' ); ?>"><?php echo esc_html( alsalam_t( 'nav_about' ) ); ?></a>
			<a href="<?php echo esc_url( $c['mawaqit_page'] ); ?>" data-open-prayer><?php echo esc_html( alsalam_t( 'nav_prayer' ) ); ?></a>
			<a href="<?php echo esc_url( $home . '#activities' ); ?>"><?php echo esc_html( alsalam_t( 'nav_activities' ) ); ?></a>
			<a href="<?php echo esc_url( $home . '#donate' ); ?>"><?php echo esc_html( alsalam_t( 'nav_donate' ) ); ?></a>
			<a href="mailto:<?php echo esc_attr( $c['email'] ); ?>"><?php echo esc_html( alsalam_t( 'contact' ) ); ?></a>
		</div>
	</div>

	<div class="footer-bottom">
		<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( $c['org_name'] ); ?> – <?php echo esc_html( alsalam_t( 'register_label' ) ); ?> <span dir="ltr"><?php echo esc_html( $c['register_no'] ); ?></span></p>
		<p>
			<a href="<?php echo esc_url( home_url( '/' . $c['imprint_slug'] . '/' ) ); ?>"><?php echo esc_html( alsalam_t( 'imprint' ) ); ?></a>
			&middot;
			<a href="<?php echo esc_url( home_url( '/' . $c['privacy_slug'] . '/' ) ); ?>"><?php echo esc_html( alsalam_t( 'privacy' ) ); ?></a>
		</p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
