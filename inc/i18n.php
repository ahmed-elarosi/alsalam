<?php
/**
 * Languages, URL handling and translation strings (DE / EN / AR / TR).
 * German = root URL (/), others = /en/, /ar/, /tr/
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function alsalam_languages() {
	return array(
		'de' => array( 'label' => 'Deutsch', 'short' => 'DE', 'locale' => 'de_DE', 'og' => 'de_DE', 'dir' => 'ltr' ),
		'en' => array( 'label' => 'English', 'short' => 'EN', 'locale' => 'en', 'og' => 'en_US', 'dir' => 'ltr' ),
		'ar' => array( 'label' => 'العربية', 'short' => 'AR', 'locale' => 'ar', 'og' => 'ar_AR', 'dir' => 'rtl' ),
		'tr' => array( 'label' => 'Türkçe', 'short' => 'TR', 'locale' => 'tr', 'og' => 'tr_TR', 'dir' => 'ltr' ),
	);
}

/* ---- Rewrite rules: /en/ /ar/ /tr/ ---- */
function alsalam_register_rewrites() {
	add_rewrite_tag( '%al_lang%', '(en|ar|tr)' );
	add_rewrite_rule( '^(en|ar|tr)/?$', 'index.php?al_lang=$matches[1]', 'top' );
}
add_action( 'init', 'alsalam_register_rewrites' );

function alsalam_flush_rewrites() {
	alsalam_register_rewrites();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'alsalam_flush_rewrites' );

/* ---- Current language ---- */
function alsalam_lang() {
	static $lang = null;
	if ( null !== $lang ) {
		return $lang;
	}
	$q    = get_query_var( 'al_lang' );
	$lang = ( $q && isset( alsalam_languages()[ $q ] ) ) ? $q : 'de';
	return $lang;
}

function alsalam_dir() {
	return alsalam_languages()[ alsalam_lang() ]['dir'];
}

function alsalam_home_url( $lang = null ) {
	$lang = $lang ? $lang : alsalam_lang();
	return ( 'de' === $lang ) ? home_url( '/' ) : home_url( '/' . $lang . '/' );
}

/* Show the one-page layout on the front page and on /en/ /ar/ /tr/ */
add_filter(
	'template_include',
	function ( $template ) {
		if ( get_query_var( 'al_lang' ) ) {
			$front = locate_template( 'front-page.php' );
			if ( $front ) {
				status_header( 200 );
				return $front;
			}
		}
		return $template;
	}
);

/* <html lang dir> */
add_filter(
	'language_attributes',
	function () {
		$l    = alsalam_lang();
		$code = ( 'de' === $l ) ? 'de-DE' : $l;
		return 'lang="' . esc_attr( $code ) . '" dir="' . esc_attr( alsalam_dir() ) . '"';
	}
);

/* Make WordPress' own locale follow the page language (affects wp_head output, screen reader texts etc.) */
add_filter(
	'locale',
	function ( $locale ) {
		if ( is_admin() ) {
			return $locale;
		}
		$l = get_query_var( 'al_lang' );
		if ( $l && isset( alsalam_languages()[ $l ] ) ) {
			return alsalam_languages()[ $l ]['locale'];
		}
		return $locale;
	}
);

/* ---- Strings ---- */
function alsalam_strings() {
	$lorem_s = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.';
	$lorem_m = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation.';

	return array(

		/* ---------- GERMAN ---------- */
		'de' => array(
			'meta_title'    => 'Al Salam Verein e.V. – Islamisches Zentrum, Gebetszeiten & Bildung in VS-Schwenningen',
			'meta_desc'     => 'Al Salam Verein in VS-Schwenningen: Gebetszeiten, Bildungsangebote, soziales Engagement und Spenden für ein islamisches Zentrum – offen für alle.',
			'skip'          => 'Zum Inhalt springen',
			'nav_about'     => 'Über uns',
			'nav_prayer'    => 'Gebetszeiten',
			'nav_activities'=> 'Aktivitäten',
			'nav_donate'    => 'Spenden',
			'theme_light'   => 'Hell',
			'theme_dark'    => 'Dunkel',
			'theme_aria'    => 'Zwischen dunklem und hellem Design wechseln',
			'lang_aria'     => 'Sprache wählen',
			'hero_title'    => 'Gemeinsam für Toleranz und Bildung',
			'hero_text'     => 'Internationaler, religiöser und gemeinnütziger Verein für Toleranz, Bildung und das Gebet in VS-Schwenningen.',
			'about_title'   => 'Über uns',
			'mission_title' => 'Unsere Mission',
			'mission_text'  => 'Wir sind ein engagierter Verein, der sich für das Gemeinwohl einsetzt. Unser Ziel ist es, einen Raum für interkulturellen Austausch, religiöse Bildung und soziales Engagement zu schaffen. Jeder ist bei uns willkommen.',
			'values_title'  => 'Unsere Werte',
			'values_text'   => 'Toleranz, Respekt und Nächstenliebe stehen im Mittelpunkt unserer Arbeit. Wir fördern die Integration und bieten Hilfestellungen für Menschen in Not.',
			'tax_label'     => 'Steuer-Nr.',
			'register_label'=> 'Vereinsregister',
			'act_title'     => 'Unsere Aktivitäten',
			'act1_title'    => 'Gebetszeiten',
			'act1_text'     => 'Regelmäßige Gebete und spirituelle Zusammenkünfte in unserem Zentrum.',
			'act2_title'    => 'Bildungsangebote',
			'act2_text'     => 'Kurse für Kinder und Erwachsene zu Sprache, Kultur und Religion.',
			'act3_title'    => 'Soziales Engagement',
			'act3_text'     => 'Nachbarschaftshilfe und Unterstützung für Bedürftige in der Region.',
			'donate_title'  => 'Spendenkonto',
			'donate_text'   => 'Helfen Sie uns, das islamische Zentrum ohne Zinsen zu gründen. Jede Spende zählt!',
			'footer_tagline'=> 'Internationaler, religiöser und gemeinnütziger Verein für Toleranz, Bildung und das Gebet in VS-Schwenningen.',
			'footer_about'  => 'Alles über unseren Verein',
			'footer_donate' => 'Spendenkonto',
			'footer_donate_text' => 'Hilft uns, das islamische Zentrum ohne Zinsen zu gründen.',
			'footer_pages'  => 'Seiten',
			'home'          => 'Startseite',
			'contact'       => 'Kontakt',
			'imprint'       => 'Impressum',
			'privacy'       => 'Datenschutz',
			'modal_title'   => 'Gebetszeiten',
			'modal_close'   => 'Schließen',
			'modal_fallback'=> 'Gebetszeiten auf Mawaqit öffnen',
		),

		/* ---------- ENGLISH ---------- */
		'en' => array(
			'meta_title'    => 'Al Salam Verein e.V. – Islamic Centre, Prayer Times & Education in VS-Schwenningen',
			'meta_desc'     => 'Al Salam Verein in VS-Schwenningen, Germany: prayer times, educational programmes, community support and donations for an interest-free Islamic centre – open to everyone.',
			'skip'          => 'Skip to content',
			'nav_about'     => 'About us',
			'nav_prayer'    => 'Prayer times',
			'nav_activities'=> 'Activities',
			'nav_donate'    => 'Donate',
			'theme_light'   => 'Light',
			'theme_dark'    => 'Dark',
			'theme_aria'    => 'Switch between dark and light theme',
			'lang_aria'     => 'Choose language',
			'hero_title'    => 'Together for Tolerance and Education',
			'hero_text'     => 'An international, religious and non-profit association for tolerance, education and prayer in VS-Schwenningen.',
			'about_title'   => 'About us',
			'mission_title' => 'Our Mission',
			'mission_text'  => 'We are a dedicated association working for the common good. Our goal is to create a space for intercultural exchange, religious education and social engagement. Everyone is welcome here.',
			'values_title'  => 'Our Values',
			'values_text'   => 'Tolerance, respect and compassion are at the heart of our work. We promote integration and offer help to people in need.',
			'tax_label'     => 'Tax no.',
			'register_label'=> 'Register of associations',
			'act_title'     => 'Our Activities',
			'act1_title'    => 'Prayer times',
			'act1_text'     => 'Regular prayers and spiritual gatherings at our centre.',
			'act2_title'    => 'Educational programmes',
			'act2_text'     => 'Courses for children and adults on language, culture and religion.',
			'act3_title'    => 'Community support',
			'act3_text'     => 'Neighbourhood help and support for people in need in the region.',
			'donate_title'  => 'Donation account',
			'donate_text'   => 'Help us establish the Islamic centre without interest. Every donation counts!',
			'footer_tagline'=> 'An international, religious and non-profit association for tolerance, education and prayer in VS-Schwenningen.',
			'footer_about'  => 'About our association',
			'footer_donate' => 'Donation account',
			'footer_donate_text' => 'Helps us establish the Islamic centre without interest.',
			'footer_pages'  => 'Pages',
			'home'          => 'Home',
			'contact'       => 'Contact',
			'imprint'       => 'Legal notice',
			'privacy'       => 'Privacy policy',
			'modal_title'   => 'Prayer times',
			'modal_close'   => 'Close',
			'modal_fallback'=> 'Open prayer times on Mawaqit',
		),

		/* ---------- ARABIC ---------- */
		'ar' => array(
			'meta_title'    => 'جمعية السلام – مركز إسلامي وأوقات الصلاة والتعليم في فيلنغن-شفيننغن',
			'meta_desc'     => 'جمعية السلام في فيلنغن-شفيننغن بألمانيا: أوقات الصلاة، البرامج التعليمية، العمل الاجتماعي والتبرعات لتأسيس مركز إسلامي بدون فوائد – الجميع مرحّب به.',
			'skip'          => 'تخطَّ إلى المحتوى',
			'nav_about'     => 'من نحن',
			'nav_prayer'    => 'أوقات الصلاة',
			'nav_activities'=> 'الأنشطة',
			'nav_donate'    => 'تبرّع',
			'theme_light'   => 'فاتح',
			'theme_dark'    => 'داكن',
			'theme_aria'    => 'التبديل بين المظهر الداكن والفاتح',
			'lang_aria'     => 'اختر اللغة',
			'hero_title'    => 'معًا من أجل التسامح والتعليم',
			'hero_text'     => 'جمعية دولية دينية غير ربحية تُعنى بالتسامح والتعليم والصلاة في فيلنغن-شفيننغن.',
			'about_title'   => 'من نحن',
			'mission_title' => 'رسالتنا',
			'mission_text'  => 'نحن جمعية ملتزمة تعمل من أجل الصالح العام. هدفنا إنشاء مساحة للتبادل الثقافي والتعليم الديني والعمل الاجتماعي. الجميع مرحّب به لدينا.',
			'values_title'  => 'قيمنا',
			'values_text'   => 'التسامح والاحترام والمحبة في صميم عملنا. نشجّع الاندماج ونقدّم المساعدة للمحتاجين.',
			'tax_label'     => 'الرقم الضريبي',
			'register_label'=> 'سجل الجمعيات',
			'act_title'     => 'أنشطتنا',
			'act1_title'    => 'أوقات الصلاة',
			'act1_text'     => 'صلوات منتظمة ولقاءات روحية في مركزنا.',
			'act2_title'    => 'البرامج التعليمية',
			'act2_text'     => 'دورات للأطفال والكبار في اللغة والثقافة والدين.',
			'act3_title'    => 'العمل الاجتماعي',
			'act3_text'     => 'مساعدة الجيران ودعم المحتاجين في المنطقة.',
			'donate_title'  => 'حساب التبرعات',
			'donate_text'   => 'ساعدونا في تأسيس المركز الإسلامي بدون فوائد. كل تبرّع له قيمته!',
			'footer_tagline'=> 'جمعية دولية دينية غير ربحية تُعنى بالتسامح والتعليم والصلاة في فيلنغن-شفيننغن.',
			'footer_about'  => 'كل شيء عن جمعيتنا',
			'footer_donate' => 'حساب التبرعات',
			'footer_donate_text' => 'يساعدنا على تأسيس المركز الإسلامي بدون فوائد.',
			'footer_pages'  => 'الصفحات',
			'home'          => 'الرئيسية',
			'contact'       => 'اتصل بنا',
			'imprint'       => 'البيانات القانونية',
			'privacy'       => 'سياسة الخصوصية',
			'modal_title'   => 'أوقات الصلاة',
			'modal_close'   => 'إغلاق',
			'modal_fallback'=> 'فتح أوقات الصلاة على Mawaqit',
		),

		/* ---------- TURKISH (placeholder Lorem ipsum – replace when content is ready) ---------- */
		'tr' => array(
			'meta_title'    => 'Lorem ipsum dolor sit amet – Al Salam Verein e.V.',
			'meta_desc'     => $lorem_s,
			'skip'          => 'İçeriğe geç',
			'nav_about'     => 'Lorem',
			'nav_prayer'    => 'Ipsum dolor',
			'nav_activities'=> 'Sit amet',
			'nav_donate'    => 'Consectetur',
			'theme_light'   => 'Aydınlık',
			'theme_dark'    => 'Karanlık',
			'theme_aria'    => 'Koyu ve açık tema arasında geçiş yap',
			'lang_aria'     => 'Dil seçin',
			'hero_title'    => 'Lorem ipsum dolor sit amet',
			'hero_text'     => $lorem_s,
			'about_title'   => 'Lorem ipsum',
			'mission_title' => 'Dolor sit amet',
			'mission_text'  => $lorem_m,
			'values_title'  => 'Consectetur elit',
			'values_text'   => $lorem_s,
			'tax_label'     => 'Lorem ipsum',
			'register_label'=> 'Dolor sit',
			'act_title'     => 'Lorem ipsum dolor',
			'act1_title'    => 'Lorem ipsum',
			'act1_text'     => $lorem_s,
			'act2_title'    => 'Dolor sit amet',
			'act2_text'     => $lorem_s,
			'act3_title'    => 'Consectetur elit',
			'act3_text'     => $lorem_s,
			'donate_title'  => 'Lorem ipsum',
			'donate_text'   => $lorem_s,
			'footer_tagline'=> $lorem_s,
			'footer_about'  => 'Lorem ipsum dolor',
			'footer_donate' => 'Lorem ipsum',
			'footer_donate_text' => $lorem_s,
			'footer_pages'  => 'Sed do',
			'home'          => 'Lorem',
			'contact'       => 'Ipsum',
			'imprint'       => 'Dolor',
			'privacy'       => 'Sit amet',
			'modal_title'   => 'Ipsum dolor',
			'modal_close'   => 'Kapat',
			'modal_fallback'=> 'Lorem ipsum dolor sit amet',
		),
	);
}

/** Translate a key for the current language (falls back to German). */
function alsalam_t( $key ) {
	static $all = null;
	if ( null === $all ) {
		$all = alsalam_strings();
	}
	$lang = alsalam_lang();
	if ( isset( $all[ $lang ][ $key ] ) ) {
		return $all[ $lang ][ $key ];
	}
	return isset( $all['de'][ $key ] ) ? $all['de'][ $key ] : '';
}
