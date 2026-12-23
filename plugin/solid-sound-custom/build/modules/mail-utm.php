<?php
/**
 * UTM on links in the site's own e-mails to people (23.12.2026, marketing plan from 23.12 p.1, «Задачи» → Разработчик).
 * GA4 then shows «email / <which letter>» instead of «direct» when someone comes back from an order / welcome / drip e-mail.
 * Only links to solid-sound.net that have no utm_ yet; never on links that carry a key or a one-time action (downloads,
 * password reset, payment, unsubscribe, login) — those stay byte-for-byte as WooCommerce / WordPress made them.
 * Letters to the shop owner (admin e-mail) are left alone. Brevo campaigns tag their own links (modules/brevo-utm.php).
 * Off: option ss_mail_utm_off = 1.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

add_filter( 'wp_mail', function ( $a ) {
	if ( ! is_array( $a ) || get_option( 'ss_mail_utm_off' ) || empty( $a['message'] ) || ! is_string( $a['message'] ) ) return $a;
	$to = is_array( $a['to'] ) ? implode( ',', $a['to'] ) : (string) $a['to'];
	if ( '' === $to || false !== stripos( $to, (string) get_option( 'admin_email' ) ) ) return $a;
	$camp = substr( sanitize_title( wp_strip_all_tags( (string) ( $a['subject'] ?? 'mail' ) ) ), 0, 40 ) ?: 'mail';
	$tag = function ( $u ) use ( $camp ) {
		$u = html_entity_decode( $u, ENT_QUOTES );
		if ( preg_match( '/utm_|[?&](key|token|nonce|_wpnonce|action|download_file|pay_for_order|unsubscribe|login|rp|ss_kd_off|k)=|wp-login|lostpassword|reset|unsubscribe/i', $u ) ) return null;
		return add_query_arg( array( 'utm_source' => 'site-email', 'utm_medium' => 'email', 'utm_campaign' => $camp ), $u );
	};
	$host = preg_quote( (string) wp_parse_url( home_url(), PHP_URL_HOST ), '#' );
	$a['message'] = preg_replace_callback( '#(href=["\'])(https?://(?:www\.)?' . $host . '[^"\'\s<>]*)#i', function ( $m ) use ( $tag ) {
		$n = $tag( $m[2] ); return $n ? $m[1] . esc_url( $n ) : $m[0];
	}, $a['message'] );
	if ( false === stripos( $a['message'], '<a ' ) ) { /* plain-text letters: bare links */
		$a['message'] = preg_replace_callback( '#(?<![="\'])\bhttps?://(?:www\.)?' . $host . '[^\s<>"\')]*#i', function ( $m ) use ( $tag ) {
			$n = $tag( rtrim( $m[0], '.,;:!?' ) ); return $n ? $n . substr( $m[0], strlen( rtrim( $m[0], '.,;:!?' ) ) ) : $m[0];
		}, $a['message'] );
	}
	return $a;
}, 20 );
