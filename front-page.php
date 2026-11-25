<?php
/**
 * One-page home – used for / (German) and /en/ /ar/ /tr/
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$c = alsalam_config();
get_header();
?>

<section class="hero" style="--hero-image:url('<?php echo esc_url( $c['hero_image'] ); ?>')">
	<h1><?php echo esc_html( alsalam_t( 'hero_title' ) ); ?></h1>
	<p><?php echo esc_html( alsalam_t( 'hero_text' ) ); ?></p>
</section>

<section id="about" class="section-container">
	<h2 class="section-title"><?php echo esc_html( alsalam_t( 'about_title' ) ); ?></h2>
	<div class="about-content">
		<div class="about-text">
			<h3><?php echo esc_html( alsalam_t( 'mission_title' ) ); ?></h3>
			<p><?php echo esc_html( alsalam_t( 'mission_text' ) ); ?></p>
			<p class="mt">
				<strong><?php echo esc_html( alsalam_t( 'tax_label' ) ); ?>:</strong> <span dir="ltr"><?php echo esc_html( $c['tax_no'] ); ?></span><br>
				<strong><?php echo esc_html( alsalam_t( 'register_label' ) ); ?>:</strong> <span dir="ltr"><?php echo esc_html( $c['register_no'] ); ?></span>
			</p>
		</div>
		<div class="about-text">
			<h3><?php echo esc_html( alsalam_t( 'values_title' ) ); ?></h3>
			<p><?php echo esc_html( alsalam_t( 'values_text' ) ); ?></p>
		</div>
	</div>
</section>

<section id="activities" class="section-container alt-bg">
	<h2 class="section-title"><?php echo esc_html( alsalam_t( 'act_title' ) ); ?></h2>
	<div class="activities-grid">
		<?php for ( $i = 1; $i <= 3; $i++ ) : ?>
			<article class="activity-card">
				<h3><?php echo esc_html( alsalam_t( "act{$i}_title" ) ); ?></h3>
				<p><?php echo esc_html( alsalam_t( "act{$i}_text" ) ); ?></p>
			</article>
		<?php endfor; ?>
	</div>
</section>

<section id="donate" class="section-container">
	<h2 class="section-title"><?php echo esc_html( alsalam_t( 'donate_title' ) ); ?></h2>
	<div class="donation-box">
		<p><?php echo esc_html( alsalam_t( 'donate_text' ) ); ?></p>
		<div class="donation-details">
			<strong><?php echo esc_html( $c['org_name'] ); ?></strong>
		</div>
		<a class="btn-paypal" href="<?php echo esc_url( $c['paypal_url'] ); ?>" target="_blank" rel="noopener noreferrer">
			<?php echo esc_html( alsalam_t( 'donate_paypal' ) ); ?>
		</a>
	</div>
</section>

<?php get_footer(); ?>
