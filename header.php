<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$home  = alsalam_home_url();
$langs = alsalam_languages();
$cur   = alsalam_lang();
$cur_l = $langs[ $cur ];
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="icon" href="<?php echo esc_url( get_template_directory_uri() . '/assets/favicon_io/favicon.ico' ); ?>" sizes="any">
	<link rel="icon" type="image/png" sizes="32x32" href="<?php echo esc_url( get_template_directory_uri() . '/assets/favicon_io/favicon-32x32.png' ); ?>">
	<link rel="icon" type="image/png" sizes="16x16" href="<?php echo esc_url( get_template_directory_uri() . '/assets/favicon_io/favicon-16x16.png' ); ?>">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php echo esc_html( alsalam_t( 'skip' ) ); ?></a>

<header class="site-header">
	<a class="logo-area" href="<?php echo esc_url( $home ); ?>">
		<img class="site-logo" src="<?php echo esc_url( get_template_directory_uri() . '/assets/logo.png' ); ?>" width="60" height="60" alt="">
		<span class="site-title"><?php echo esc_html( get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'Al Salam Verein' ); ?></span>
	</a>

	<button type="button" class="nav-toggle" id="navToggle"
		aria-controls="mainNav" aria-expanded="false"
		aria-label="<?php echo esc_attr( alsalam_t( 'menu_aria' ) ); ?>">
		<span class="nav-toggle__bar" aria-hidden="true"></span>
		<span class="nav-toggle__bar" aria-hidden="true"></span>
		<span class="nav-toggle__bar" aria-hidden="true"></span>
	</button>

	<nav class="main-nav" id="mainNav" aria-label="Main">
		<ul class="nav-links">
			<li><a href="<?php echo esc_url( $home . '#about' ); ?>"><?php echo esc_html( alsalam_t( 'nav_about' ) ); ?></a></li>
			<li>
				<button type="button" class="nav-link-btn" data-open-prayer aria-haspopup="dialog" aria-controls="prayerModal">
					<?php echo esc_html( alsalam_t( 'nav_prayer' ) ); ?>
				</button>
			</li>
			<li><a href="<?php echo esc_url( $home . '#activities' ); ?>"><?php echo esc_html( alsalam_t( 'nav_activities' ) ); ?></a></li>
			<li><a class="nav-donate" href="<?php echo esc_url( $home . '#donate' ); ?>"><?php echo esc_html( alsalam_t( 'nav_donate' ) ); ?></a></li>
		</ul>

		<div class="lang-dropdown" id="langDropdown">
			<button type="button" class="lang-dropdown__btn" id="langToggle"
				aria-haspopup="listbox" aria-expanded="false"
				aria-controls="langMenu"
				aria-label="<?php echo esc_attr( alsalam_t( 'lang_aria' ) ); ?>">
				<span class="lang-dropdown__flag" aria-hidden="true"><?php echo esc_html( $cur_l['flag'] ); ?></span>
				<span class="lang-dropdown__label"><?php echo esc_html( $cur_l['label'] ); ?></span>
				<span class="lang-dropdown__chevron" aria-hidden="true"></span>
			</button>
			<ul class="lang-dropdown__menu" id="langMenu" role="listbox" hidden>
				<?php foreach ( $langs as $code => $l ) : ?>
					<li role="option" <?php echo ( $code === $cur ) ? 'aria-selected="true"' : 'aria-selected="false"'; ?>>
						<a href="<?php echo esc_url( alsalam_home_url( $code ) ); ?>"
							hreflang="<?php echo esc_attr( $code ); ?>"
							lang="<?php echo esc_attr( $code ); ?>"
							<?php echo ( $code === $cur ) ? 'aria-current="true" class="is-active"' : ''; ?>>
							<span class="lang-dropdown__flag" aria-hidden="true"><?php echo esc_html( $l['flag'] ); ?></span>
							<span><?php echo esc_html( $l['label'] ); ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>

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
