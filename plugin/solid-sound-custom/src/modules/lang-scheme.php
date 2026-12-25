<?php
/**
 * Language scheme (docs/analysis/languages-2026-12.md, owner 23.12: «Схема языков да»). Step 1: Italian and Portuguese go.
 * 1 visit / 0 visits, 0 requests, 0 Google impressions, no dictionary — half-translated pages hurt trust.
 *  - out of hreflang (and so out of the header language switcher, which is built from the hreflang links — ss-global.js);
 *  - out of the sitemaps (the IT/PT lists come back empty);
 *  - every /it/… and /pt/… address → 301 to the English version of the same page (Polylang translation), else the English home.
 * The IT/PT posts themselves stay in the database (nothing deleted). Off: option ss_lang_itpt_off = 1.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function ss_ls_gone() { return array( 'it', 'pt' ); }
function ss_ls_on() { return ! get_option( 'ss_lang_itpt_off' ); }

add_filter( 'pll_rel_hreflang_attributes', function ( $h ) {
	if ( ! ss_ls_on() || ! is_array( $h ) ) return $h;
	foreach ( array_keys( $h ) as $k ) if ( in_array( strtolower( substr( (string) $k, 0, 2 ) ), ss_ls_gone(), true ) ) unset( $h[ $k ] );
	return $h;
}, 110 );

foreach ( array( 'wp_sitemaps_posts_query_args', 'wp_sitemaps_taxonomies_query_args' ) as $ss_h ) {
	add_filter( $ss_h, function ( $a ) {
		if ( ss_ls_on() && isset( $a['lang'] ) && in_array( (string) $a['lang'], ss_ls_gone(), true ) ) { $a['post__in'] = array( 0 ); $a['include'] = array( 0 ); }
		return $a;
	}, 99 );
}

add_action( 'template_redirect', function () {
	if ( ! ss_ls_on() || is_admin() ) return;
	$path = (string) parse_url( (string) ( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_PATH );
	if ( ! preg_match( '#^/(it|pt)(/|$)#', $path ) ) return;
	$to = '';
	$id = (int) get_queried_object_id();
	if ( $id && function_exists( 'pll_get_post' ) && ( is_singular() || is_page() ) ) { $en = (int) pll_get_post( $id, 'en' ); if ( $en && 'publish' === get_post_status( $en ) ) $to = get_permalink( $en ); }
	if ( ! $to && $id && function_exists( 'pll_get_term' ) && ( is_tax() || is_category() || is_tag() ) ) { $t = get_queried_object(); $en = $t ? (int) pll_get_term( $t->term_id, 'en' ) : 0; if ( $en ) { $l = get_term_link( $en ); if ( ! is_wp_error( $l ) ) $to = $l; } }
	if ( ! $to && is_singular( 'product' ) ) $to = get_permalink( $id ); /* products: the same address without the language prefix */
	if ( ! $to ) $to = home_url( '/en/' );
	if ( preg_match( '#^https?://[^/]+/(it|pt)(/|$)#', $to ) ) $to = home_url( '/en/' ); /* never redirect into IT/PT again */
	wp_safe_redirect( $to, 301 );
	exit;
}, 0 );

/* ---------- Step 2 (same scheme): DE = the 14 main pages, FR/ES = shop only, UA/EN = everything ----------
   Shop everywhere: home, catalogue, categories, products, cart, checkout, account. DE also: services & prices, calculators,
   free + free demo feedback, FAQ, Get heard, Why Solid Sound, legal pages, and one article («how much mixing and mastering cost»).
   Any other page in DE/FR/ES → 301 to its English version; hreflang and the language switcher stop offering those copies.
   Off: option ss_lang_step2_off = 1. */
function ss_ls2_on() { return ss_ls_on() && ! get_option( 'ss_lang_step2_off' ); }
function ss_ls2_vp_ok( $lang, $path ) { /* virtual pages /de/<slug>/ (modules/i18n-pages.php) */
	if ( ! in_array( $lang, array( 'de', 'fr', 'es' ), true ) || ! ss_ls2_on() ) return true;
	$slug = trim( strtok( (string) $path, '?' ), '/' ); $slug = explode( '/', $slug )[0];
	if ( in_array( $slug, array( '', 'all-products', 'cart', 'checkout', 'my-account' ), true ) ) return true;
	if ( 'de' !== $lang ) return false;
	return in_array( $slug, array( 'services-prices', 'studio-calculator', 'services-calculator', 'mastering-album-calculator', 'free', 'free-demo-feedback', 'faq',
		'get-heard', 'why-solid-sound', 'terms', 'license', 'refund_returns', 'privacy-policy', 'legal-notice' ), true );
}
function ss_ls2_page_ok( $lang ) { /* Polylang pages (wiki articles, forum, about …) in the current request */
	if ( ! in_array( $lang, array( 'de', 'fr', 'es' ), true ) || ! ss_ls2_on() ) return true;
	if ( is_front_page() || is_home() ) return true;
	if ( function_exists( 'is_woocommerce' ) && ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) ) return true;
	if ( is_singular( 'product' ) || is_tax() ) return true;
	if ( 'de' === $lang && is_singular() ) { /* checked DE wiki articles (25.12 + mixing-vs-mastering 2718, how-loud-should-techno-master-be 2665 — copywriter, owner: publish checked articles) */
		$id = (int) get_queried_object_id(); $en = function_exists( 'pll_get_post' ) ? (int) pll_get_post( $id, 'en' ) : $id;
		if ( $en && in_array( get_post_field( 'post_name', $en ), array( 'how-much-does-mixing-and-mastering-cost', 'mixing-vs-mastering', 'how-loud-should-techno-master-be' ), true ) ) return true;
	}
	return ! is_singular() && ! is_page(); /* archives etc. stay */
}
add_action( 'template_redirect', function () {
	if ( ! ss_ls2_on() || is_admin() ) return;
	if ( function_exists( 'ss_vp_is_page' ) && ss_vp_is_page() ) {
		$l = ss_vp_lang(); $p = ss_vp_path();
		if ( ! ss_ls2_vp_ok( $l, $p ) ) { wp_safe_redirect( untrailingslashit( get_option( 'home' ) ) . ( 0 === strpos( $p, '/studio-calculator' ) ? '' : '/en' ) . $p, 301 ); exit; }
		return;
	}
	$l = function_exists( 'pll_current_language' ) ? (string) pll_current_language() : 'en';
	if ( ss_ls2_page_ok( $l ) ) return;
	$id = (int) get_queried_object_id(); $en = $id && function_exists( 'pll_get_post' ) ? (int) pll_get_post( $id, 'en' ) : 0;
	wp_safe_redirect( ( $en && 'publish' === get_post_status( $en ) ) ? get_permalink( $en ) : home_url( '/en/' ), 301 );
	exit;
}, 1 );
add_filter( 'pll_rel_hreflang_attributes', function ( $h ) {
	if ( ! ss_ls2_on() || ! is_array( $h ) ) return $h;
	foreach ( array_keys( $h ) as $k ) { $l = strtolower( substr( (string) $k, 0, 2 ) ); if ( in_array( $l, array( 'de', 'fr', 'es' ), true ) && ! ss_ls2_page_ok( $l ) ) unset( $h[ $k ] ); }
	return $h;
}, 111 );
