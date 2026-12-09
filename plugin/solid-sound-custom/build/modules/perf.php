<?php
/**
 * Speed (owner 12.11.2026): plugins load their files only where they are used.
 * Measured on /product/infinity/ and /en/faq/ (mobile): ~400 KB of scripts/styles that those pages never use.
 *  - WCFM (author dashboard plugin): core script, icon font CSS, styles, its jQuery UI + datepicker — only on the
 *    dashboard, vendor store pages, cart and checkout.
 *  - WordPress' old audio player (mediaelement, ~170 KB): our player builds on the plain <audio> tag.
 *  - Brevo plugin front script: our forms send to Brevo on the server; kept only where a Brevo form shortcode is used.
 * Admins see everything as before when they add ?ss_perf=0 to a URL (quick check if something looks broken).
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function ss_perf_on() {
	if ( is_admin() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) return false;
	if ( isset( $_GET['ss_perf'] ) && '0' === $_GET['ss_perf'] ) return false;
	return true;
}
function ss_perf_wcfm_needed() {
	if ( function_exists( 'is_wcfm_page' ) && is_wcfm_page() ) return true;
	if ( function_exists( 'wcfmmp_is_store_page' ) && wcfmmp_is_store_page() ) return true;
	if ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() ) ) return true;
	$p = isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '';
	return (bool) preg_match( '#/(store-manager|add-product|vendor-register|store/|sell)#', $p );
}

/* WordPress audio shortcode: plain <audio> (our player replaces it) — no mediaelement library */
add_filter( 'wp_audio_shortcode_library', function ( $lib ) { return ss_perf_on() ? 'none' : $lib; } );

add_action( 'wp_enqueue_scripts', function () {
	if ( ! ss_perf_on() ) return;
	$wcfm = ss_perf_wcfm_needed();
	$brevo = false;
	if ( is_singular() ) { $c = (string) get_post_field( 'post_content', get_queried_object_id() ); $brevo = false !== strpos( $c, '[sibwp_form' ) || false !== strpos( $c, 'sib-form' ); }
	foreach ( array( wp_scripts(), wp_styles() ) as $reg ) {
		foreach ( (array) $reg->queue as $h ) {
			$src = isset( $reg->registered[ $h ] ) ? (string) $reg->registered[ $h ]->src : '';
			$drop = false;
			if ( ! $wcfm && preg_match( '#/plugins/(wc-frontend-manager|wc-multivendor-marketplace|wc-multivendor-membership)/#', $src ) ) $drop = true;
			if ( ! $wcfm && in_array( $h, array( 'jquery-ui-datepicker', 'jquery-ui-style', 'wcfm_jquery_ui_css' ), true ) ) $drop = true;
			if ( ! $wcfm && false !== strpos( $src, 'jquery-ui' ) && false !== strpos( $src, '.css' ) ) $drop = true;
			if ( ! $brevo && false !== strpos( $src, '/plugins/mailin/' ) ) $drop = true;
			if ( in_array( $h, array( 'wp-mediaelement', 'mediaelement' ), true ) ) $drop = true;
			if ( $drop ) { $reg instanceof WP_Scripts ? wp_dequeue_script( $h ) : wp_dequeue_style( $h ); }
		}
	}
}, 9999 );

/* (01.12, п.22 «кэш и _fbp», решение владельца) «Meta pixel for WordPress» (ParamBuilder::server_setup) put _fbp/_fbc
   into EVERY server response — such a page can never be served from a page cache (everyone would share one _fbp).
   For guests the server no longer sends them; the Meta pixel in the browser sets the same first-party cookies itself,
   and the next request carries them to the server as before (Conversions API still reads them). Off: option ss_fbp_srv_on=1. */
function ss_guest_cookie_strip() {
	if ( is_user_logged_in() || get_option( 'ss_fbp_srv_on' ) || headers_sent() ) return;
	/* п.22 шаг 3: pll_language too (language is already in the URL) — only on pages that will be cached; cart/checkout/
	   account and wc-ajax keep it, because wc-ajax goes to «/» and Polylang reads the language there from the cookie.
	   Off: option ss_pll_cookie_on=1. */
	$pll = ! get_option( 'ss_pll_cookie_on' ) && ! isset( $_GET['wc-ajax'] ) && ! wp_doing_ajax()
		&& ! preg_match( '#/(cart|checkout|my-account|store-manager|add-product)(/|$)#', (string) strtok( $_SERVER['REQUEST_URI'] ?? '', '?' ) );
	$keep = array(); $drop = 0;
	foreach ( headers_list() as $h ) {
		if ( 0 !== stripos( $h, 'Set-Cookie:' ) ) continue;
		if ( preg_match( '/^Set-Cookie:\s*_fb[pc]=/i', $h ) ) { $drop++; continue; }
		if ( $pll && preg_match( '/^Set-Cookie:\s*pll_language=/i', $h ) ) { $drop++; continue; }
		$keep[] = $h;
	}
	if ( ! $drop ) return;
	header_remove( 'Set-Cookie' );
	foreach ( $keep as $h ) header( $h, false );
}
add_action( 'send_headers', 'ss_guest_cookie_strip', 99 );
/* Polylang sets pll_language later (on «wp»), so strip again right before the page is printed */
add_action( 'template_redirect', 'ss_guest_cookie_strip', PHP_INT_MAX );

/* (01.12, п.22 / «Задачи») WP Super Cache settings once leaked into the public repo — new random values are made ONCE,
   here on the server (they never appear in the repo or logs): the cache-bypass secret and the debug-log file name.
   Done = option ss_wpsc_secret_0112 holds the date. */
add_action( 'init', function () {
	if ( get_option( 'ss_wpsc_secret_0112' ) ) return;
	$f = WP_CONTENT_DIR . '/wp-cache-config.php';
	if ( ! is_file( $f ) || ! is_writable( $f ) ) return;
	$c = (string) file_get_contents( $f );
	$n = preg_replace( '/^\$cache_page_secret\s*=\s*\'[^\']*\';/m', '$cache_page_secret = \'' . bin2hex( random_bytes( 16 ) ) . '\';', $c, 1, $a );
	$n = preg_replace( '/^\$wp_cache_debug_username\s*=\s*\'[^\']*\';/m', '$wp_cache_debug_username = \'' . bin2hex( random_bytes( 16 ) ) . '\';', (string) $n, 1, $b );
	if ( 1 === $a && $n && false !== file_put_contents( $f, $n, LOCK_EX ) ) update_option( 'ss_wpsc_secret_0112', gmdate( 'c' ) . ( $b ? ' +debug' : '' ), false );
}, 99 );
