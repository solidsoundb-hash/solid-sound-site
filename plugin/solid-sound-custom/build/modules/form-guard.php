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

/* ═══ 02.12.2026 «Задачи»: sign-up + forum guard. Bots signed up as creators through /sell/ (WCFM's own AJAX form,
   controller wcfm-memberships-registration — it creates the user with wp_insert_user, so the honeypot check on the
   Woo / WP sign-up forms never ran there) and then got «Hi, I'm …» intro topics. Same light approach as above:
   honeypot + signed fill-time stamp + junk names + Gmail «dot trick» addresses (b.r.emda.le…: 3+ dots or «..»
   in the part before @ — one inbox, endless «new» accounts). Strict (no stamp = bot) only with ss_fg_reg_strict = 1,
   switched on after a probe saw the real form send the stamp. ═══ */
function ss_fg_dotmail( $email ) {
	$l = strtolower( (string) strstr( (string) $email, '@', true ) );
	return '' !== $l && ( false !== strpos( $l, '..' ) || substr_count( $l, '.' ) >= 3 );
}
function ss_fg_count( $why ) {
	$st = (array) get_option( 'ss_fg_stats', array() );
	$st['count'] = (int) ( $st['count'] ?? 0 ) + 1; $st['last'] = gmdate( 'c' ); $st['why'] = $why;
	$st['by'][ $why ] = (int) ( $st['by'][ $why ] ?? 0 ) + 1;
	update_option( 'ss_fg_stats', $st, false );
}
function ss_fg_fields() {
	return '<div aria-hidden="true" style="position:absolute!important;left:-10000px;top:auto;width:1px;height:1px;overflow:hidden">'
		. '<input type="text" name="ss_hp" value="" tabindex="-1" autocomplete="off"></div>'
		. '<input type="hidden" name="ss_ft" value="' . esc_attr( ss_fg_stamp( time() ) ) . '">';
}
/* the creator form on /sell/ ([wcfm_vendor_registration] inside [ss_sell]) */
add_filter( 'do_shortcode_tag', function ( $out, $tag ) {
	if ( 'wcfm_vendor_registration' !== $tag || is_admin() || get_option( 'ss_fg_off' ) || false === strpos( $out, '</form>' ) ) return $out;
	return preg_replace( '~</form>~', ss_fg_fields() . '</form>', $out, 1 );
}, 20, 2 );
/* reason a sign-up looks like a bot, or '' */
function ss_fg_reg_why( $d, $email ) {
	if ( ( isset( $d['ss_hp'] ) && '' !== trim( (string) $d['ss_hp'] ) ) || ! empty( $d['ss_h'] ) ) return 'reg honeypot';
	if ( isset( $d['ss_ft'] ) ) {
		$a = explode( '.', (string) $d['ss_ft'] );
		if ( 2 !== count( $a ) || ! hash_equals( ss_fg_stamp( (int) $a[0] ), (string) $d['ss_ft'] ) ) return 'reg bad stamp';
		if ( time() - (int) $a[0] < 3 ) return 'reg too fast';
	} elseif ( get_option( 'ss_fg_reg_strict' ) ) return 'reg no stamp';
	if ( ss_fg_dotmail( $email ) ) return 'reg dot mail';
	$f = (string) ( $d['first_name'] ?? '' ); $l = (string) ( $d['last_name'] ?? '' );
	if ( ss_fg_junk( $f ) && ( '' === $l || ss_fg_junk( $l ) ) ) return 'reg junk name';
	return '';
}
function ss_fg_reg_msg( $why ) {
	return 'reg dot mail' === $why ? 'Please sign up with your main e-mail address (without extra dots).' : 'Something went wrong. Please refresh the page and try again.';
}
function ss_fg_wcfm_reg() {
	if ( get_option( 'ss_fg_off' ) || 'wcfm-memberships-registration' !== ( $_POST['controller'] ?? '' ) ) return;
	$d = array(); parse_str( (string) wp_unslash( $_POST['wcfm_membership_registration_form'] ?? '' ), $d );
	$email = (string) ( $d['user_email'] ?? '' );
	if ( '' === $email && is_user_logged_in() ) $email = (string) wp_get_current_user()->user_email;
	$why = ss_fg_reg_why( $d, $email );
	if ( ! $why ) return;
	ss_fg_count( $why );
	wp_send_json( array( 'status' => false, 'message' => ss_fg_reg_msg( $why ) ) );
}
add_action( 'wp_ajax_nopriv_wcfm_ajax_controller', 'ss_fg_wcfm_reg', 0 );
/* 16.12 (39 spam «creators» from before 02.12): «become a creator» from an account that is already logged in went through
   wp_ajax_ (not _nopriv_), so the same check never ran there. Staff are never checked. */
add_action( 'wp_ajax_wcfm_ajax_controller', function () { if ( ! ( function_exists( 'ss_is_staff' ) && ss_is_staff() ) ) ss_fg_wcfm_reg(); }, 0 );
/* Woo «My account» and wpForo / WP sign-up already have the JS token + honeypot (custom.php ss_spam_check); add the dot-trick + junk name */
function ss_fg_reg_err( $err, $email ) {
	if ( get_option( 'ss_fg_off' ) || ! is_wp_error( $err ) ) return $err;
	$p = wp_unslash( $_POST ); $d = array( 'first_name' => $p['ss_first_name'] ?? ( $p['first_name'] ?? '' ), 'last_name' => $p['ss_last_name'] ?? ( $p['last_name'] ?? '' ) );
	$why = ss_fg_dotmail( $email ) ? 'reg dot mail' : ( ss_fg_junk( $d['first_name'] ) && ( '' === $d['last_name'] || ss_fg_junk( $d['last_name'] ) ) ? 'reg junk name' : '' );
	if ( $why ) { ss_fg_count( $why ); $err->add( 'ss_fg', ss_fg_reg_msg( $why ) ); }
	return $err;
}
add_filter( 'woocommerce_process_registration_errors', function ( $err, $u = '', $pw = '', $email = '' ) { return ss_fg_reg_err( $err, $email ); }, 6, 4 );
add_filter( 'registration_errors', function ( $err, $u = '', $email = '' ) { return ss_fg_reg_err( $err, $email ); }, 6, 3 );

/* 18.12 («Задачи»: forum members 2 472) wpForo's own sign-up page /community/sign-up/ was open (its form posts to itself,
   not through the guarded Woo / WP sign-up). One door only: GET and POST there go to «My account → Join» (honeypot,
   JS token, dot-trick check). Nothing is created from a POST to the old page. */
add_action( 'init', function () {
	if ( get_option( 'ss_fg_off' ) || is_admin() || wp_doing_ajax() || ! preg_match( '#/community/sign-?up/?(\?|$)#', (string) ( $_SERVER['REQUEST_URI'] ?? '' ) ) ) return;
	if ( 'POST' === ( $_SERVER['REQUEST_METHOD'] ?? '' ) ) ss_fg_count( 'forum signup page' );
	$acc = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/my-account/' );
	wp_safe_redirect( add_query_arg( 'ss_tab', 'reg', $acc ), 'POST' === ( $_SERVER['REQUEST_METHOD'] ?? '' ) ? 303 : 302 );
	exit;
}, 0 );

/* forum: accounts made by bots before this guard (dot-trick mail, no product, no order) can't open topics or post.
   The site's own robots (ss_kd_as for intros / host replies) are untouched: they pass real creators/buyers only. */
function ss_fg_forum_bot( $uid ) {
	$u = $uid ? get_userdata( $uid ) : null;
	if ( ! $u || user_can( $u, 'moderate_comments' ) || ! ss_fg_dotmail( $u->user_email ) ) return false;
	if ( count_user_posts( $uid, 'product', true ) > 0 ) return false;
	return ! ( function_exists( 'wc_get_customer_order_count' ) && wc_get_customer_order_count( $uid ) > 0 );
}
foreach ( array( 'wpforo_add_topic_data_filter', 'wpforo_add_post_data_filter' ) as $h ) {
	add_filter( $h, function ( $a ) {
		if ( get_option( 'ss_fg_off' ) || ! is_array( $a ) || ! ss_fg_forum_bot( (int) ( $a['userid'] ?? get_current_user_id() ) ) ) return $a;
		ss_fg_count( 'forum bot' );
		return array();
	}, 5 );
}
