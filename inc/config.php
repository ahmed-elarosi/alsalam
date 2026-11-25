<?php
/**
 * Central place for organisation data. Edit the values here (or later move them into the Customizer).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function alsalam_config() {
	return array(
		'org_name'     => 'Al Salam Verein e.V.',
		'street'       => 'Oberdorfstraße 21',
		'zip'          => '78054',
		'city'         => 'VS-Schwenningen',
		'phone'        => '07721-509220',
		'email'        => 'info@al-salam-vs.de',
		'tax_no'       => '000000 / 000000',
		'register_no'  => '000000',
		// Bank details kept for reference; site UI uses PayPal.
		'iban'         => 'DE00 0000 0000 0000 0000 00',
		'bic'          => 'xxxxxxxxx',
		'paypal_url'   => 'https://paypal.me/YourOrg',
		'mawaqit_url'  => 'https://mawaqit.net/de/w/assalam-schwenningen?showNotification=0&showSearchButton=0&showFooter=0&showFlashMessage=1',
		'mawaqit_page' => 'https://mawaqit.net/de/w/assalam-schwenningen',
		// Replace with an image from your media library (best: upload, then paste its URL here).
		'hero_image'   => 'https://images.unsplash.com/photo-1584551246679-0daf3d275d0f?auto=format&fit=crop&w=1920&q=80',
		'facebook'     => '#',
		'x'            => '#',
		'youtube'      => '#',
		'imprint_slug' => 'impressum',
		'privacy_slug' => 'datenschutz',
	);
}
