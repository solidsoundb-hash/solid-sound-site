<?php
/**
 * Contact form guard (02.12.2026, «Задачи» after «Продажи и поддержка»): the theme's contact form (Impreza us_cform,
 * AJAX action us_ajax_cform) got ~40 junk messages via Tor in 5 days — name and text made of random letters
 * («NjLgwPwIJeSHujBCqCz»), strangers' real e-mails. No outside service, nothing extra loaded on the page:
 *  1) honeypot — a hidden field people never see; bots fill every field;
 *  2) fill time — the form carries a signed time stamp; sent faster than 3 s after the page was made = bot
 *     (an old stamp from a cached page only makes it older, so people are never blocked by it);
 *  3) junk text — name AND message are one 10–40 letter «word» with random upper/lower case.
 * A blocked message gets the normal «sent» answer (bots don't retry), no e-mail goes out, nothing is stored;
 * the counter is in option ss_fg_stats (count, last reason, last date — no personal data).
 * Strict mode (option ss_fg_strict = 1): also block posts WITHOUT the time stamp (direct scripted posts) — switch on
 * only after a probe confirmed the theme's script sends our hidden fields.
 * Off completely: option ss_fg_off = 1.
 * Also: ss_fg_lead_spam() marks junk in «Requests» — /wp-json/ss/v1/leads gives spam:true (site-leads.php).
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function ss_fg_junk( $s ) {
	$s = trim( (string) $s );
	if ( ! preg_match( '~^[A-Za-z]{10,40}$~', $s ) ) return false;
	return preg_match_all( '~[a-z][A-Z]|[A-Z][a-z]~', $s ) >= 5; /* «JohnSmith» = 2 switches, «NjLgwPwIJeSHujBCqCz» = 9 */
}

function ss_fg_stamp( $t ) { return $t . '.' . substr( hash_hmac( 'sha256', 'ss_fg' . $t, wp_salt( 'nonce' ) ), 0, 16 ); }

/* hidden fields inside the theme form */
add_filter( 'do_shortcode_tag', function ( $out, $tag ) {
	if ( 'us_cform' !== $tag || is_admin() || get_option( 'ss_fg_off' ) || false === strpos( $out, '</form>' ) ) return $out;
	$f = '<div aria-hidden="true" style="position:absolute!important;left:-10000px;top:auto;width:1px;height:1px;overflow:hidden">'
		. '<input type="text" name="ss_hp" value="" tabindex="-1" autocomplete="off"></div>'
		. '<input type="hidden" name="ss_ft" value="' . esc_attr( ss_fg_stamp( time() ) ) . '">';
	return str_replace( '</form>', $f . '</form>', $out );
}, 20, 2 );

function ss_fg_check() {
	if ( get_option( 'ss_fg_off' ) ) return;
	$p = wp_unslash( $_POST );
	$why = '';
	if ( isset( $p['ss_hp'] ) && '' !== trim( (string) $p['ss_hp'] ) ) $why = 'honeypot';
	if ( ! $why && isset( $p['ss_ft'] ) ) {
		$a = explode( '.', (string) $p['ss_ft'] );
		if ( 2 !== count( $a ) || ! hash_equals( ss_fg_stamp( (int) $a[0] ), (string) $p['ss_ft'] ) ) $why = 'bad stamp';
		elseif ( time() - (int) $a[0] < 3 ) $why = 'too fast';
	}
	if ( ! $why && ! isset( $p['ss_ft'] ) && get_option( 'ss_fg_strict' ) ) $why = 'no stamp';
	if ( ! $why ) {
		$names = array(); $texts = array();
		foreach ( $p as $k => $v ) {
			if ( ! is_string( $v ) ) continue;
			if ( preg_match( '~_text_\d+$~', $k ) ) $names[] = $v;
			elseif ( preg_match( '~_textarea_\d+$~', $k ) ) $texts[] = $v;
		}
		$nj = $names && count( array_filter( $names, 'ss_fg_junk' ) ) === count( $names );
		$tj = $texts && count( array_filter( $texts, 'ss_fg_junk' ) ) === count( $texts );
		if ( $nj && $tj ) $why = 'junk text';
	}
	if ( ! $why ) return;
	$st = (array) get_option( 'ss_fg_stats', array() );
	$st['count'] = (int) ( $st['count'] ?? 0 ) + 1; $st['last'] = gmdate( 'c' ); $st['why'] = $why;
	$st['by'][ $why ] = (int) ( $st['by'][ $why ] ?? 0 ) + 1;
	update_option( 'ss_fg_stats', $st, false );
	wp_send_json_success( 'Thank you! Your message was sent.' );
}
add_action( 'wp_ajax_nopriv_us_ajax_cform', 'ss_fg_check', 0 );
add_action( 'wp_ajax_us_ajax_cform', 'ss_fg_check', 0 );

/* «Requests»: junk = name is a junk word, or at least two lines of the message are junk words */
function ss_fg_lead_spam( $name, $body ) {
	if ( ss_fg_junk( $name ) ) return true;
	/* the theme's mail body comes as one line («…Solid SoundName:XyzEmail:…Message:…») — split before the labels */
	$body = preg_replace( '~(Name|E-?mail|Message|Phone|Subject)\s*:~', "\n$1:", (string) $body );
	if ( preg_match( '~^Name:\s*(\S+)\s*$~m', $body, $m ) && ss_fg_junk( $m[1] ) ) return true;
	$n = 0;
	foreach ( preg_split( '~\r?\n~', (string) $body ) as $line ) {
		$line = trim( preg_replace( '~^[^:]{1,30}:\s*~', '', $line ) ); /* «Name: Xyz» → «Xyz» */
		if ( ss_fg_junk( $line ) && ++$n >= 2 ) return true;
	}
	return false;
}
