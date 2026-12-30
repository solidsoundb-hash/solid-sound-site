<?php
/**
 * SEO fallbacks (13.11.2026, QA bot: pages with no meta description / no H1).
 * Only fills the gaps — never overrides a description that ss_seo_current() already prints.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'wp_head', function () {
	if ( is_admin() ) return;
	/* ss_seo_current() already printed a description for mapped pages/products — don't duplicate */
	$has = function_exists( 'ss_seo_current' ) ? ss_seo_current() : null;
	if ( $has && ! empty( $has[1] ) ) return;
	/* 16.12 SEO: the studio calculator (studio-calc.php) prints its own description — the brand default was a second one */
	/* 30.12: /studio-tools/ (studio-tools.php) prints its own description per tool */
	/* 23.12 SEO-сторож: /get-heard/ and /why-solid-sound/ (get-heard.php) print their own description too */
	if ( preg_match( '#/(studio-calculator|get-heard|why-solid-sound|studio-tools)(/|$)#', (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? $_SERVER['REQUEST_URI'] : '', PHP_URL_PATH ) ) ) return;

	$d = '';
	if ( function_exists( 'is_cart' ) && is_cart() ) {
		$d = 'Your cart at Solid Sound: royalty-free Ableton templates, Serum presets and music. Instant download after a secure checkout.';
	} elseif ( function_exists( 'is_checkout' ) && is_checkout() ) {
		$d = 'Secure checkout at Solid Sound. Pay by card; get your files instantly after purchase. Royalty-free for your releases.';
	} elseif ( function_exists( 'is_account_page' ) && is_account_page() ) {
		$d = 'Your Solid Sound account: orders, downloads and studio projects in one place.';
	} elseif ( is_singular() ) {
		$id  = get_queried_object_id();
		$raw = get_post_field( 'post_excerpt', $id );
		if ( ! $raw ) $raw = get_post_field( 'post_content', $id );
		$raw = preg_replace( '/\[[^\]]*\]/', ' ', (string) $raw );   /* drop [vc_row], [shortcodes] and page-builder markup */
		$d   = wp_strip_all_tags( strip_shortcodes( $raw ) );
		if ( mb_strlen( trim( $d ) ) < 40 ) $d = '';                 /* builder page with no real text -> brand default */
	}
	if ( ! $d ) $d = 'Solid Sound — royalty-free Ableton Live templates, Serum presets, music for video, and online mixing & mastering by our engineers.';
	$d = trim( preg_replace( '/\s+/', ' ', $d ) );
	if ( mb_strlen( $d ) > 160 ) $d = mb_substr( $d, 0, 157 ) . '…';
	echo '<meta name="description" content="' . esc_attr( $d ) . '">' . "\n";
	$GLOBALS['ss_desc_done'] = true; /* 23.12: Impreza (us_meta_tags, custom.php) then drops its own copy */
}, 3 );

/* 19.11.2026 (analytics report): the prices page and the studio calculator had no structured data, so Google and AI search
   could not read the studio offer. Service markup with the same "from" prices the page itself shows (60 € mixing, 15 € mastering). */
add_action( 'wp_head', function () {
	if ( is_admin() || ! is_page() ) return;
	$slug = strtolower( (string) get_post_field( 'post_name', get_queried_object_id() ) );
	if ( ! in_array( $slug, array( 'services-prices', 'studio-calculator' ), true ) ) return;
	$url = get_permalink();
	$offer = function ( $name, $from ) use ( $url ) {
		return array( '@type' => 'Offer', 'name' => $name, 'url' => $url, 'priceCurrency' => 'EUR',
			'priceSpecification' => array( '@type' => 'PriceSpecification', 'minPrice' => $from, 'priceCurrency' => 'EUR' ) );
	};
	$data = array(
		'@context' => 'https://schema.org', '@type' => 'Service',
		'name' => 'Online mixing & mastering', 'serviceType' => 'Audio mixing and mastering',
		'provider' => array( '@type' => 'Organization', 'name' => 'Solid Sound', 'url' => home_url( '/' ) ),
		'areaServed' => 'Worldwide', 'url' => $url, 'availableLanguage' => array( 'English', 'German', 'French', 'Spanish', 'Italian', 'Portuguese', 'Ukrainian' ),
		'hasOfferCatalog' => array( '@type' => 'OfferCatalog', 'name' => 'Studio services',
			/* 21.11: the current «from» prices of the page tabs (mid-segment prices of 21.11) */
			'itemListElement' => array( $offer( 'Online mixing', 69 ), $offer( 'Mastering', 35 ), $offer( 'Mix + master bundle', 99 ), $offer( 'Remix', 190 ), $offer( 'Remake', 120 ), $offer( 'Custom production', 350 ), $offer( 'Post production (voice, ads, film)', 90 ), $offer( 'Release: cover art & distribution', 49 ) ) ),
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}, 4 );

/* 21.11.2026 owner «поработать над SEO-выдачей»: breadcrumbs for Google (helps it see the sections → sitelinks, and shows
   «solid-sound.net › All products › …» instead of a bare URL). Products: Home › All products › product; pages/posts: Home › page. */
add_action( 'wp_head', function () {
	if ( is_admin() || is_front_page() || is_404() || is_search() ) return;
	if ( function_exists( 'is_wpforo_page' ) && is_wpforo_page() ) return;
	$home  = function_exists( 'pll_home_url' ) ? pll_home_url() : home_url( '/' );
	$items = array( array( 'Solid Sound', $home ) );
	if ( function_exists( 'is_product' ) && is_product() ) {
		return; /* WooCommerce already prints a better one: Home › Templates › product */
	} elseif ( is_singular() ) {
		$id = get_queried_object_id();
		foreach ( array_reverse( get_post_ancestors( $id ) ) as $a ) $items[] = array( wp_strip_all_tags( get_the_title( $a ) ), get_permalink( $a ) );
		$items[] = array( wp_strip_all_tags( get_the_title( $id ) ), get_permalink( $id ) );
	} elseif ( is_tax() || is_category() || is_tag() ) {
		$t = get_queried_object(); if ( ! $t || empty( $t->name ) ) return;
		$l = get_term_link( $t ); if ( is_wp_error( $l ) ) return;
		$items[] = array( $t->name, $l );
	} else {
		return;
	}
	$list = array();
	foreach ( $items as $it ) if ( '' !== trim( (string) $it[0] ) ) $list[] = array( '@type' => 'ListItem', 'position' => count( $list ) + 1, 'name' => $it[0], 'item' => $it[1] );
	if ( count( $list ) < 2 ) return;
	echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $list ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}, 5 );

/* 23.12 SEO-сторож: virtual pages (no WP post) were missing from the sitemap — /en/get-heard/, /en/why-solid-sound/
   (get-heard.php) and /studio-calculator/ (studio-calc.php). Added to the English page sitemap, page 1. Off: ss_seo_sitemap_virtual_off. */
add_filter( 'wp_sitemaps_posts_pre_url_list', function ( $list, $type, $page ) {
	static $busy = false;
	if ( 'page' !== $type || 1 !== (int) $page || $busy || get_option( 'ss_seo_sitemap_virtual_off' ) || ! class_exists( 'WP_Sitemaps_Posts' ) ) return $list;
	if ( ! preg_match( '#^/en/wp-sitemap#', (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? $_SERVER['REQUEST_URI'] : '', PHP_URL_PATH ) ) ) return $list;
	if ( null === $list ) { $busy = true; $sp = new WP_Sitemaps_Posts(); $list = $sp->get_url_list( $page, $type ); $busy = false; }
	if ( ! is_array( $list ) ) return $list;
	$add = array( '/studio-calculator/' );
	if ( ! function_exists( 'ss_gh_live' ) || ss_gh_live() ) { $add[] = '/en/get-heard/'; $add[] = '/en/why-solid-sound/'; }
	$have = wp_list_pluck( $list, 'loc' );
	$home = untrailingslashit( get_option( 'home' ) ); /* not home_url(): Polylang may add a language */
	foreach ( $add as $p ) { $u = $home . $p; if ( ! in_array( $u, $have, true ) ) $list[] = array( 'loc' => $u ); }
	return $list;
}, 20, 3 );

/* 25.11 SEO audit: language copies of products (/de/product/pitch/ … — same post, language prefix, see ss_add_prefix in custom.php)
   were not in the sitemap (51 addresses). Add them next to the English address. Off: option ss_seo_sitemap_lang_off. */
add_filter( 'wp_sitemaps_posts_pre_url_list', function ( $list, $type, $page ) {
	static $busy = false;
	if ( null !== $list || 'product' !== $type || $busy || get_option( 'ss_seo_sitemap_lang_off' ) || ! class_exists( 'WP_Sitemaps_Posts' ) ) return $list;
	$busy = true;
	$p = new WP_Sitemaps_Posts();
	$base = $p->get_url_list( $page, $type );
	$busy = false;
	$langs = array( 'ua', 'de', 'fr', 'pt', 'es', 'it' );
	if ( ! $base || count( $base ) * ( 1 + count( $langs ) ) > 2000 ) return $base;
	$home = untrailingslashit( get_option( 'home' ) );
	$out = array();
	foreach ( $base as $e ) {
		$out[] = $e;
		if ( empty( $e['loc'] ) || 0 !== strpos( $e['loc'], $home . '/product/' ) ) continue;
		$path = substr( $e['loc'], strlen( $home ) );
		foreach ( $langs as $l ) { $x = $e; $x['loc'] = $home . '/' . $l . $path; $out[] = $x; }
	}
	return $out;
}, 10, 3 );

/* 25.11 SEO audit п.8: images with an empty alt that are not decorative — the header logo (Impreza header image, file
   «Монтажная-область-0_3.png») and the payment icons (pay-visa.svg, pay-mastercard.svg …). Decorative lines and pictures
   next to their own text keep alt="" on purpose. Off: option ss_seo_alt_off. */
add_filter( 'wp_get_attachment_image_attributes', function ( $attr, $att ) {
	if ( ! empty( $attr['alt'] ) || is_admin() || get_option( 'ss_seo_alt_off' ) || ! $att ) return $attr;
	$f = (string) get_post_meta( $att->ID, '_wp_attached_file', true );
	$b = strtolower( pathinfo( $f, PATHINFO_FILENAME ) );
	if ( false !== strpos( $f, 'Монтажная-область-0_3' ) ) $attr['alt'] = 'Solid Sound';
	elseif ( preg_match( '/^pay-([a-z0-9-]+)$/', $b, $m ) ) {
		$names = array( 'visa' => 'Visa', 'mastercard' => 'Mastercard', 'paypal' => 'PayPal', 'applepay' => 'Apple Pay', 'apple-pay' => 'Apple Pay', 'googlepay' => 'Google Pay', 'google-pay' => 'Google Pay', 'amex' => 'American Express', 'maestro' => 'Maestro' );
		$attr['alt'] = isset( $names[ $m[1] ] ) ? $names[ $m[1] ] : ucwords( str_replace( '-', ' ', $m[1] ) );
	}
	return $attr;
}, 20, 2 );

/* 25.11 SEO audit: wiki articles without Article markup (seo bot: /en/wiki/how-much-do-djs-get-paid/ and 2 more).
   Only on /…/wiki/<article>/ pages whose content has no Article/BlogPosting of its own. Off: option ss_seo_article_off. */
add_action( 'wp_head', function () {
	if ( is_admin() || ! is_singular() || get_option( 'ss_seo_article_off' ) ) return;
	$path = (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? $_SERVER['REQUEST_URI'] : '', PHP_URL_PATH );
	if ( ! preg_match( '#/wiki(?:-[a-z]{2})?/[^/]+/?$#', $path ) ) return;
	$id = get_queried_object_id(); $c = (string) get_post_field( 'post_content', $id );
	if ( preg_match( '/"@type"\s*:\s*"(Article|BlogPosting|NewsArticle)"/', $c ) ) return;
	$home = home_url( '/' );
	$a = array(
		'@context' => 'https://schema.org',
		'@type' => 'Article',
		'headline' => mb_substr( wp_strip_all_tags( get_the_title( $id ) ), 0, 110 ),
		'datePublished' => get_post_time( 'c', true, $id ),
		'dateModified' => get_post_modified_time( 'c', true, $id ),
		'mainEntityOfPage' => get_permalink( $id ),
		'author' => array( '@type' => 'Organization', 'name' => 'Solid Sound', 'url' => $home ),
		'publisher' => array( '@type' => 'Organization', 'name' => 'Solid Sound', 'url' => $home ),
		'inLanguage' => str_replace( '_', '-', get_locale() ),
	);
	$img = get_the_post_thumbnail_url( $id, 'large' );
	if ( $img ) $a['image'] = $img;
	$logo = get_site_icon_url( 512 );
	if ( $logo ) $a['publisher']['logo'] = array( '@type' => 'ImageObject', 'url' => $logo );
	echo '<script type="application/ld+json">' . wp_json_encode( $a, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}, 6 );

/* 28.11 SEO: IndexNow (Bing, Yandex, Seznam…) — the key is public by design (the protocol checks that the site serves it).
   The robot tools/seo/indexnow.js sends the sitemap addresses. Off: option ss_indexnow_off. */
if ( ! defined( 'SS_INDEXNOW_KEY' ) ) define( 'SS_INDEXNOW_KEY', '7e6856bc252d7ea66e6b2ac06afd1b4c' );
add_action( 'init', function () {
	if ( get_option( 'ss_indexnow_off' ) ) return;
	$p = (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? $_SERVER['REQUEST_URI'] : '', PHP_URL_PATH );
	if ( '/' . SS_INDEXNOW_KEY . '.txt' !== $p ) return;
	status_header( 200 ); header( 'Content-Type: text/plain; charset=utf-8' ); echo SS_INDEXNOW_KEY; exit;
}, 0 );

/* 15.12 SEO/GEO: /llms.txt and /llms-full.txt for AI assistants (texts in llms.php, loaded only here).
   Cached by browsers/proxies for a day. Off: option ss_llms_off. */
add_action( 'wp_loaded', function () { /* 19.12: wp_loaded, not init — product/page permalinks for the automatic lists need the post types registered */
	$p = (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? $_SERVER['REQUEST_URI'] : '', PHP_URL_PATH );
	if ( '/llms.txt' !== $p && '/llms-full.txt' !== $p ) return;
	if ( get_option( 'ss_llms_off' ) ) return;
	require_once __DIR__ . '/llms.php';
	status_header( 200 );
	header( 'Content-Type: text/plain; charset=utf-8' );
	header( 'Cache-Control: public, max-age=86400' );
	header( 'X-Robots-Tag: noindex' );
	echo ss_llms_text( '/llms-full.txt' === $p );
	exit;
}, 0 );

/* 29.11 (SEO → Tester): unique «About …» paragraphs in product descriptions are English only for now — wrapped in
   <div class="ss-about">. On other languages the block is left out until the Copywriter adds its translation
   (then: put the translated block in ss_about_tr below, keyed by product ID and language). */
function ss_about_lang( $c, $id = 0 ) {
	if ( false === strpos( $c, 'ss-about' ) || ! function_exists( 'pll_current_language' ) ) return $c;
	$l = pll_current_language(); if ( ! $l || 'en' === $l ) return $c;
	$tr = apply_filters( 'ss_about_tr', array() ); $id = $id ? $id : get_the_ID();
	return preg_replace_callback( '#<div class="ss-about">.*?</div>#s', function () use ( $tr, $id, $l ) { return isset( $tr[ $id ][ $l ] ) ? '<div class="ss-about">' . $tr[ $id ][ $l ] . '</div>' : ''; }, $c );
}
add_filter( 'the_content', 'ss_about_lang', 9 );
/* 01.12: the product page shows the long description in its own «Description» card (custom.php, ss-desc3), not via the_content */
add_filter( 'ss_pd_long', 'ss_about_lang', 10, 2 );
/* 01.12 (SEO): the theme's old long-description block (wcz-product-long-desc) is only hidden by CSS — leave the About text out of it,
   so the HTML carries it once (in the ss-desc3 card above, which reads post_content itself, not via the_content) */
add_filter( 'the_content', function ( $c ) { return ( false !== strpos( $c, 'ss-about' ) && is_singular( 'product' ) && in_the_loop() ) ? preg_replace( '#<div class="ss-about">.*?</div>#s', '', $c ) : $c; }, 11 );
/* 01.12 Копирайтер: DE/FR/ES переводы блоков About — в about-tr.php, файл читается только когда нужен перевод */
add_filter( 'ss_about_tr', function ( $t ) { static $a; if ( null === $a ) $a = require __DIR__ . '/about-tr.php'; return $t + $a; } );

/* 01.12 owner decision №6 («да»): genre + type under the product name, inside the H1 (keyword in H1):
   «Pitch» + small grey «Techno Ableton Live Template». Text = the localized label of the page title (ss_seo_current/ss_seo_ml),
   so every language gets its own words. Scripts that read the product name use the first text node of .product_title.
   Off: option ss_h1_sub_off. */
add_action( 'woocommerce_single_product_summary', function () { $GLOBALS['ss_h1_sub_on'] = 1; }, 4 );
add_action( 'woocommerce_single_product_summary', function () { $GLOBALS['ss_h1_sub_on'] = 0; }, 6 );
add_filter( 'the_title', function ( $t, $id = 0 ) {
	if ( empty( $GLOBALS['ss_h1_sub_on'] ) || get_option( 'ss_h1_sub_off' ) || (int) $id !== (int) get_queried_object_id() || ! function_exists( 'ss_seo_current' ) ) return $t;
	static $in = 0; if ( $in ) return $t; /* 01.12: ss_seo_current() reads the title again — without this guard: endless loop, 512 MB fatal (run 426) */
	$in = 1; $s = ss_seo_current(); $in = 0;
	if ( ! $s || empty( $s[0] ) || ! preg_match( '/ – (.+?)(?: \| Solid Sound)?$/u', $s[0], $m ) ) return $t;
	return $t . '<span class="ss-h1-sub">' . esc_html( $m[1] ) . '</span>';
}, 20, 2 );
add_action( 'wp_head', function () {
	if ( ! function_exists( 'is_product' ) || ! is_product() || get_option( 'ss_h1_sub_off' ) ) return;
	echo '<style>.single-product .product_title .ss-h1-sub{display:block;margin-top:4px;font-size:14px!important;line-height:1.35;font-weight:500;letter-spacing:0;color:#a8a29e}</style>' . "\n";
}, 20 );

/* 02.12 (owner via «Задачи»: «в Google — список наших товаров и услуг»). Off: option ss_rich_off.
   1) Catalog and category pages (All products, Templates, Presets, Music — on every language, the same page IDs) get an
      ItemList of the product URLs: Google's «summary page» format for product lists.
   2) Every product Offer gets shippingDetails (digital download: free, delivered at once) and hasMerchantReturnPolicy —
      MerchantReturnNotPermitted, as in the Terms §5: the 14-day withdrawal right ends once the download is available
      (Art. 16(m) Directive 2011/83/EU); faulty files are repaired, replaced or refunded under the legal guarantee (§6).
   No aggregateRating/review: there are no real reviews yet — never invent them. */
add_action( 'wp_head', function () {
	if ( is_admin() || ! is_page() || get_option( 'ss_rich_off' ) || ! post_type_exists( 'product' ) ) return;
	$slug = strtolower( (string) get_post_field( 'post_name', get_queried_object_id() ) );
	$fmt = array( 'all-products' => '', 'templates' => 'templates', 'presets' => 'presets', 'music' => 'music' );
	$src = function_exists( 'pll_get_post' ) ? (int) pll_get_post( get_queried_object_id(), 'en' ) : 0;
	if ( $src && $src !== get_queried_object_id() ) $slug = strtolower( (string) get_post_field( 'post_name', $src ) );
	if ( ! isset( $fmt[ $slug ] ) ) return;
	$args = array( 'post_type' => 'product', 'post_status' => 'publish', 'posts_per_page' => 60, 'orderby' => 'date', 'order' => 'DESC', 'fields' => 'ids', 'no_found_rows' => true,
		'tax_query' => array( array( 'taxonomy' => 'product_visibility', 'field' => 'name', 'terms' => array( 'exclude-from-catalog' ), 'operator' => 'NOT IN' ) ) );
	if ( $fmt[ $slug ] ) $args['tax_query'][] = array( 'taxonomy' => 'product-format', 'field' => 'slug', 'terms' => array( $fmt[ $slug ] ) );
	$ids = get_posts( $args );
	if ( ! $ids ) return;
	$items = array(); $i = 0;
	foreach ( $ids as $pid ) $items[] = array( '@type' => 'ListItem', 'position' => ++$i, 'url' => get_permalink( $pid ) );
	echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'ItemList', 'itemListElement' => $items ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}, 6 );
add_filter( 'woocommerce_structured_data_product', function ( $markup ) {
	if ( get_option( 'ss_rich_off' ) || empty( $markup['offers'] ) || ! is_array( $markup['offers'] ) ) return $markup;
	$countries = array( 'FR', 'DE', 'ES', 'IT', 'PT', 'NL', 'BE', 'AT', 'PL', 'UA', 'GB', 'US', 'CA' );
	$ship = array( '@type' => 'OfferShippingDetails',
		'shippingRate' => array( '@type' => 'MonetaryAmount', 'value' => 0, 'currency' => 'EUR' ),
		'shippingDestination' => array( '@type' => 'DefinedRegion', 'addressCountry' => $countries ),
		'deliveryTime' => array( '@type' => 'ShippingDeliveryTime',
			'handlingTime' => array( '@type' => 'QuantitativeValue', 'minValue' => 0, 'maxValue' => 0, 'unitCode' => 'DAY' ),
			'transitTime' => array( '@type' => 'QuantitativeValue', 'minValue' => 0, 'maxValue' => 0, 'unitCode' => 'DAY' ) ) );
	$ret = array( '@type' => 'MerchantReturnPolicy', 'applicableCountry' => $countries,
		'returnPolicyCategory' => 'https://schema.org/MerchantReturnNotPermitted' );
	foreach ( $markup['offers'] as $k => $o ) {
		if ( ! is_array( $o ) ) continue;
		if ( empty( $o['shippingDetails'] ) ) $markup['offers'][ $k ]['shippingDetails'] = $ship;
		if ( empty( $o['hasMerchantReturnPolicy'] ) ) $markup['offers'][ $k ]['hasMerchantReturnPolicy'] = $ret;
	}
	return $markup;
}, 20 );
