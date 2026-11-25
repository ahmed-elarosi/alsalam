<?php
/**
 * Al Salam Verein theme bootstrap.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ALSALAM_VERSION', '1.0.0' );

require_once get_template_directory() . '/inc/config.php';
require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/seo.php';

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'html5', array( 'style', 'script', 'search-form', 'comment-form', 'gallery', 'caption' ) );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'custom-logo', array( 'height' => 120, 'width' => 120, 'flex-width' => true, 'flex-height' => true ) );
	}
);

/* Assets */
add_action(
	'wp_enqueue_scripts',
	function () {
		$fonts = 'https://fonts.googleapis.com/css2?family=Merriweather:wght@300;400;700&family=Open+Sans:wght@300;400;600&display=swap';
		if ( 'ar' === alsalam_lang() ) {
			$fonts = 'https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&family=Merriweather:wght@400;700&display=swap';
		}
		// NOTE: for GDPR, consider self-hosting these fonts (see README).
		wp_enqueue_style( 'alsalam-fonts', $fonts, array(), null );
		wp_enqueue_style( 'alsalam-main', get_template_directory_uri() . '/assets/css/main.css', array(), ALSALAM_VERSION );
		wp_enqueue_style( 'alsalam-style', get_stylesheet_uri(), array( 'alsalam-main' ), ALSALAM_VERSION );
		wp_enqueue_script( 'alsalam-main', get_template_directory_uri() . '/assets/js/main.js', array(), ALSALAM_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	}
);

/* Preconnect for Google Fonts */
add_filter(
	'wp_resource_hints',
	function ( $urls, $relation ) {
		if ( 'preconnect' === $relation ) {
			$urls[] = 'https://fonts.googleapis.com';
			$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' => 'anonymous' );
		}
		return $urls;
	},
	10,
	2
);

/* Apply saved theme before first paint (avoids dark/light flash) */
add_action(
	'wp_head',
	function () {
		echo "<script>try{var t=localStorage.getItem('alsalam-theme');if(t){document.documentElement.setAttribute('data-theme',t);}}catch(e){}</script>\n";
	},
	0
);

/* Helper: social icon links */
function alsalam_social_links() {
	$c = alsalam_config();
	return array(
		array( 'url' => $c['facebook'], 'label' => 'Facebook', 'text' => 'f' ),
		array( 'url' => $c['x'], 'label' => 'X', 'text' => 'X' ),
		array( 'url' => $c['youtube'], 'label' => 'YouTube', 'text' => '▶' ),
	);
}
