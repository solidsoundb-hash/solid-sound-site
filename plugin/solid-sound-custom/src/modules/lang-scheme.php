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
