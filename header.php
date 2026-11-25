<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$home  = alsalam_home_url();
$langs = alsalam_languages();
$cur   = alsalam_lang();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php echo esc_html( alsalam_t( 'skip' ) ); ?></a>

<header class="site-header">
	<a class="logo-area" href="<?php echo esc_url( $home ); ?>">
		<?php if ( has_custom_logo() ) : ?>
			<?php echo wp_kses_post( get_custom_logo() ); ?>
		<?php else : ?>
			<span class="logo-circle" aria-hidden="true">LOGO</span>
		<?php endif; ?>
		<span class="site-title"><?php echo esc_html( get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'Al Salam Verein' ); ?></span>
	</a>

	<nav class="main-nav" aria-label="Main">
		<ul>
			<li><a href="<?php echo esc_url( $home . '#about' ); ?>"><?php echo esc_html( alsalam_t( 'nav_about' ) ); ?></a></li>
			<li>
				<button type="button" class="nav-link-btn" data-open-prayer aria-haspopup="dialog" aria-controls="prayerModal">
					<?php echo esc_html( alsalam_t( 'nav_prayer' ) ); ?>
				</button>
			</li>
			<li><a href="<?php echo esc_url( $home . '#activities' ); ?>"><?php echo esc_html( alsalam_t( 'nav_activities' ) ); ?></a></li>
			<li><a class="nav-donate" href="<?php echo esc_url( $home . '#donate' ); ?>"><?php echo esc_html( alsalam_t( 'nav_donate' ) ); ?></a></li>
		</ul>

		<ul class="lang-switch" aria-label="<?php echo esc_attr( alsalam_t( 'lang_aria' ) ); ?>">
			<?php foreach ( $langs as $code => $l ) : ?>
				<li>
					<a href="<?php echo esc_url( alsalam_home_url( $code ) ); ?>"
						hreflang="<?php echo esc_attr( $code ); ?>"
						lang="<?php echo esc_attr( $code ); ?>"
						title="<?php echo esc_attr( $l['label'] ); ?>"
						<?php echo ( $code === $cur ) ? 'aria-current="true" class="is-active"' : ''; ?>>
						<?php echo esc_html( $l['short'] ); ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>

		<button type="button" class="theme-toggle-btn" id="themeToggle"
			aria-label="<?php echo esc_attr( alsalam_t( 'theme_aria' ) ); ?>"
			data-label-light="<?php echo esc_attr( alsalam_t( 'theme_light' ) ); ?>"
			data-label-dark="<?php echo esc_attr( alsalam_t( 'theme_dark' ) ); ?>">
			<span id="themeIcon" aria-hidden="true">☀️</span>
			<span id="themeText"><?php echo esc_html( alsalam_t( 'theme_light' ) ); ?></span>
		</button>
	</nav>
</header>
<main id="main">
