<?php
/**
 * Getting ready for monobank card payments (owner 09.12.2026: «очень серьёзный вопрос»; docs/legal/mono-pidkliuchennia-2026-12-09.md §3, §6).
 * NOTHING here switches payments on or off, and prices are not changed.
 *  1) /ua/ pages: next to the euro price a hint in hryvnias, «≈ 1 100 грн». The NBU EUR rate is fetched ONCE a day at night
 *     (WP-cron, one request to bank.gov.ua) and kept in the option ss_uah_eur; visitors cause no requests — the hint is printed
 *     in the page HTML. Rounded to 10 грн.
 *  2) Card payment only for OUR products (the acquiring contract allows our own goods only): switch ss_mono_vendor_block
 *     (OFF until mono is on). When ON, products of other creators (author is not an administrator) show «Card payment coming
 *     soon», and the card gateways listed in ss_mono_card_gw are removed at checkout if such a product is in the cart.
 * Off: option ss_uah_off = 1 (the hint).
 */
if ( ! defined( 'ABSPATH' ) ) exit;

/* ---------- 1) NBU rate, once a day at night ---------- */
add_action( 'init', function () {
	if ( empty( wp_load_alloptions()['ss_uah_eur'] ) && ! wp_next_scheduled( 'ss_uah_rate_now' ) && ! get_transient( 'ss_uah_try' ) ) { set_transient( 'ss_uah_try', 1, DAY_IN_SECONDS ); wp_schedule_single_event( time() + 60, 'ss_uah_rate_now' ); } /* first rate right after the deploy, once */
	if ( wp_next_scheduled( 'ss_uah_rate' ) ) return;
	$t = strtotime( gmdate( 'Y-m-d' ) . ' 02:40:00 UTC' ); if ( $t <= time() ) $t += DAY_IN_SECONDS;
	wp_schedule_event( $t, 'daily', 'ss_uah_rate' );
}, 99 );
function ss_uah_fetch() {
	$r = wp_remote_get( 'https://bank.gov.ua/NBUStatService/v1/statdirectory/exchange?valcode=EUR&json', array( 'timeout' => 10 ) );
	if ( is_wp_error( $r ) || 200 !== (int) wp_remote_retrieve_response_code( $r ) ) { if ( ! get_option( 'ss_uah_eur' ) ) update_option( 'ss_uah_eur', array( 'rate' => 0, 'fail' => gmdate( 'c' ) ), true ); return false; } /* no hint until a good rate; retried nightly */
	$j = json_decode( wp_remote_retrieve_body( $r ), true );
	$rate = isset( $j[0]['rate'] ) ? (float) $j[0]['rate'] : 0;
	if ( $rate < 10 || $rate > 200 ) return false; /* sanity: EUR in UAH */
	update_option( 'ss_uah_eur', array( 'rate' => $rate, 'date' => isset( $j[0]['exchangedate'] ) ? (string) $j[0]['exchangedate'] : gmdate( 'd.m.Y' ) ), true );
	return $rate;
}
add_action( 'ss_uah_rate', 'ss_uah_fetch' );
add_action( 'ss_uah_rate_now', 'ss_uah_fetch' );

function ss_uah_rate() { $a = wp_load_alloptions(); if ( ! empty( $a['ss_uah_off'] ) || empty( $a['ss_uah_eur'] ) ) return 0; $o = maybe_unserialize( $a['ss_uah_eur'] ); return is_array( $o ) && ! empty( $o['rate'] ) ? (float) $o['rate'] : 0; }
function ss_uah_is_ua() { return function_exists( 'pll_current_language' ) && in_array( pll_current_language(), array( 'ua', 'uk' ), true ); } /* our Polylang slug is «ua» (/ua/) */
function ss_uah_fmt( $eur ) { $r = ss_uah_rate(); if ( ! $r || $eur <= 0 ) return ''; $u = (int) ( round( $eur * $r / 10 ) * 10 ); return '≈ ' . number_format( $u, 0, '', "\u{202F}" ) . ' грн'; }

add_filter( 'woocommerce_get_price_html', function ( $html, $product ) {
	if ( is_admin() || ! ss_uah_is_ua() || ! $product ) return $html;
	$t = ss_uah_fmt( (float) $product->get_price() );
	return $t ? $html . ' <span class="ss-uah" style="display:block;white-space:nowrap;color:#94A3B8;font-size:12.5px;line-height:1.3;font-weight:500;letter-spacing:0">' . esc_html( $t ) . '</span>' : $html;
}, 20, 2 );
/* the same hint for prices drawn by our scripts (home app, cards): window.ssUAH = rate, only on /ua/ */
add_action( 'wp_head', function () { if ( ss_uah_is_ua() && ( $r = ss_uah_rate() ) ) echo '<script>window.ssUAH=' . wp_json_encode( round( $r, 4 ) ) . ';</script>' . "\n"; }, 2 );

/* ---------- 2) card payment only for our own products (switch OFF until mono) ---------- */
function ss_mono_block_on() { $a = wp_load_alloptions(); return ! empty( $a['ss_mono_vendor_block'] ); }
/* ours = the author is an administrator, or listed in option ss_mono_own_authors (user IDs — e.g. the owner's second account) */
function ss_mono_is_ours( $pid ) { $a = (int) get_post_field( 'post_author', (int) $pid ); if ( ! $a ) return false; $own = array_map( 'intval', (array) get_option( 'ss_mono_own_authors', array() ) ); return in_array( $a, $own, true ) || user_can( $a, 'manage_options' ); }
function ss_mono_card_gws() { $g = get_option( 'ss_mono_card_gw' ); return is_array( $g ) && $g ? $g : array( 'monopay', 'mono_gateway', 'monobank', 'plata_by_mono', 'morkva_monopay' ); }

add_filter( 'woocommerce_available_payment_gateways', function ( $gws ) {
	if ( ! ss_mono_block_on() || is_admin() || ! function_exists( 'WC' ) || ! WC()->cart ) return $gws;
	$foreign = false;
	foreach ( WC()->cart->get_cart() as $it ) { if ( ! ss_mono_is_ours( $it['product_id'] ) ) { $foreign = true; break; } }
	if ( $foreign ) foreach ( ss_mono_card_gws() as $id ) unset( $gws[ $id ] );
	return $gws;
} );
add_action( 'woocommerce_single_product_summary', function () {
	if ( ! ss_mono_block_on() || ss_mono_is_ours( get_the_ID() ) ) return;
	echo '<p class="ss-mono-soon" style="margin:8px 0;color:#94A3B8;font-size:14px">' . esc_html( ss_uah_is_ua() ? 'Оплата карткою — незабаром' : 'Card payment coming soon' ) . '</p>';
}, 31 );

/* ---------- 3) Ukrainian offer in the checkout «I agree» link (Lawyer, 09.12) ---------- */
/* On /ua/ the terms checkbox linked to /en/terms/. Now it links to the Ukrainian offer (page 2763, option ss_ua_terms_page) —
   only while that page is PUBLISHED; a draft is never linked. */
add_filter( 'woocommerce_get_terms_page_id', function ( $id ) {
	if ( ! ss_uah_is_ua() ) return $id;
	$ua = (int) get_option( 'ss_ua_terms_page', 2763 );
	return ( $ua && 'publish' === get_post_status( $ua ) ) ? $ua : $id;
} );

/* ---------- 4) FOP phone on the contacts page (Lawyer, 09.12) ---------- */
/* The owner types the number in the option ss_fop_phone (wp-admin or MCP; never in chat / the repository). Empty = nothing shown.
   Shown at the end of the contacts page (slug «contacts», any language) and anywhere with the shortcode [ss_fop_phone]. */
function ss_fop_phone_html() {
	$p = trim( (string) get_option( 'ss_fop_phone', '' ) );
	if ( '' === $p ) return '';
	$tel = preg_replace( '/[^\d+]/', '', $p );
	$lab = ss_uah_is_ua() ? 'Телефон' : 'Phone';
	return '<p class="ss-fop-phone" style="margin:12px 0"><b>' . esc_html( $lab ) . ':</b> <a href="tel:' . esc_attr( $tel ) . '" style="color:#F59E0B">' . esc_html( $p ) . '</a></p>';
}
add_shortcode( 'ss_fop_phone', 'ss_fop_phone_html' );
add_filter( 'the_content', function ( $c ) {
	if ( is_admin() || ! is_page() || false !== strpos( $c, 'ss-fop-phone' ) ) return $c;
	$slug = (string) get_post_field( 'post_name', get_queried_object_id() );
	if ( 0 !== strpos( $slug, 'contact' ) && 0 !== strpos( $slug, 'kontakt' ) ) return $c;
	return $c . ss_fop_phone_html();
}, 30 );
