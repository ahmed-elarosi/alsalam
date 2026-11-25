<?php
/**
 * Basic on-page SEO: title, description, canonical, hreflang, Open Graph, JSON-LD.
 * Skipped automatically if Yoast SEO / Rank Math / AIOSEO is active (they handle it).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function alsalam_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' );
}

function alsalam_is_onepager() {
	return (bool) get_query_var( 'al_lang' ) || is_front_page() || is_home();
}

add_filter(
	'pre_get_document_title',
	function ( $title ) {
		if ( alsalam_is_onepager() && ! alsalam_seo_plugin_active() ) {
			return alsalam_t( 'meta_title' );
		}
		return $title;
	}
);

add_action(
	'wp_head',
	function () {
		if ( alsalam_seo_plugin_active() || ! alsalam_is_onepager() ) {
			return;
		}
		$cfg   = alsalam_config();
		$langs = alsalam_languages();
		$lang  = alsalam_lang();
		$url   = alsalam_home_url();
		$title = alsalam_t( 'meta_title' );
		$desc  = alsalam_t( 'meta_desc' );
		$img   = $cfg['hero_image'];

		echo "\n<!-- Al Salam SEO -->\n";
		echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
		echo '<meta name="robots" content="index,follow,max-image-preview:large">' . "\n";
		echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";

		foreach ( $langs as $code => $l ) {
			echo '<link rel="alternate" hreflang="' . esc_attr( $code ) . '" href="' . esc_url( alsalam_home_url( $code ) ) . '">' . "\n";
		}
		echo '<link rel="alternate" hreflang="x-default" href="' . esc_url( alsalam_home_url( 'de' ) ) . '">' . "\n";

		echo '<meta property="og:type" content="website">' . "\n";
		echo '<meta property="og:site_name" content="' . esc_attr( $cfg['org_name'] ) . '">' . "\n";
		echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
		echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
		echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
		echo '<meta property="og:locale" content="' . esc_attr( $langs[ $lang ]['og'] ) . '">' . "\n";
		foreach ( $langs as $code => $l ) {
			if ( $code !== $lang ) {
				echo '<meta property="og:locale:alternate" content="' . esc_attr( $l['og'] ) . '">' . "\n";
			}
		}
		if ( $img ) {
			echo '<meta property="og:image" content="' . esc_url( $img ) . '">' . "\n";
		}
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
		echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '">' . "\n";
		echo '<meta name="twitter:description" content="' . esc_attr( $desc ) . '">' . "\n";

		$schema = array(
			'@context'    => 'https://schema.org',
			'@type'       => array( 'Mosque', 'NGO' ),
			'name'        => $cfg['org_name'],
			'url'         => alsalam_home_url( 'de' ),
			'description' => $desc,
			'telephone'   => $cfg['phone'],
			'email'       => $cfg['email'],
			'image'       => $img,
			'address'     => array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => $cfg['street'],
				'postalCode'      => $cfg['zip'],
				'addressLocality' => $cfg['city'],
				'addressCountry'  => 'DE',
			),
			'inLanguage'  => array_keys( $langs ),
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . "</script>\n";
		echo "<!-- /Al Salam SEO -->\n";
	},
	1
);

/* Core's wp_robots / canonical would duplicate ours on the one-pager */
add_action(
	'wp',
	function () {
		if ( get_query_var( 'al_lang' ) && ! alsalam_seo_plugin_active() ) {
			remove_action( 'wp_head', 'rel_canonical' );
		}
	}
);
