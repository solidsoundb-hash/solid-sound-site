<?php
/**
 * Where a lead came from (11.12.2026, «Задачи»: the chat already keeps ss_page / ss_utm — that is how the owner saw request #2780
 * came from chatgpt.com; Get heard and the other forms did not).
 * Browser: a tiny inline script (no request) keeps the FIRST page of the visit and the outside referrer in localStorage
 * (ss_src, 30 days) and puts them into every form as hidden ss_land / ss_ref on focus and on submit — normal and AJAX forms.
 * Server, on the lead forms only (Get heard, studio calculator, exclusive license, contacts, Become a vendor, Try it free):
 * the source = utm_source → outside referrer host → «direct»; the line «Source: …» is added to the admin e-mail and the
 * Telegram card (ss_tg_send), and kept in meta: ss_page / ss_ref / ss_utm / ss_source (post for Get heard, user for sign-ups).
 * Off: option ss_lead_src_off.
 */
if ( ! defined( 'ABSPATH' ) ) exit;
if ( get_option( 'ss_lead_src_off' ) ) return;

add_action( 'wp_head', function () {
	if ( is_admin() ) return;
	?><script id="ss-src">(function(){try{var k="ss_src",o=JSON.parse(localStorage.getItem(k)||"null"),now=Date.now(),r=document.referrer||"",h=location.host;
var ext=r?(r.indexOf("//"+h)<0?r:""):"",utm=/[?&]utm_source=/.test(location.search);
if(!o||now-o.t>2592e6||ext||utm){o={l:location.href.slice(0,500),r:ext.slice(0,300),t:now};localStorage.setItem(k,JSON.stringify(o))} /* a new visit: outside referrer, campaign link, or nothing kept */
window.ssLeadSrc=function(){return o||{l:"",r:""}};function put(f){if(!f||f.tagName!=="FORM")return;[["ss_land",o.l],["ss_ref",o.r]].forEach(function(x){var i=f.querySelector("input[name="+x[0]+"]");if(!i){i=document.createElement("input");i.type="hidden";i.name=x[0];f.appendChild(i)}i.value=x[1]||""})}
document.addEventListener("focusin",function(e){if(e.target.form)put(e.target.form)},true);document.addEventListener("submit",function(e){put(e.target)},true)}catch(e){}})();</script><?php
}, 2 );

/* the data of this request: hidden fields (or the WCFM registration string), else the page the form was sent from */
function ss_lead_src() {
	static $c = null; if ( null !== $c ) return $c;
	$p = wp_unslash( $_POST );
	if ( empty( $p['ss_land'] ) && ! empty( $p['wcfm_membership_registration_form'] ) ) { $d = array(); parse_str( (string) $p['wcfm_membership_registration_form'], $d ); $p = $d + $p; }
	$land = esc_url_raw( mb_substr( (string) ( $p['ss_land'] ?? '' ), 0, 500 ) );
	$ref  = esc_url_raw( mb_substr( (string) ( $p['ss_ref'] ?? '' ), 0, 300 ) );
	if ( '' === $land ) $land = esc_url_raw( (string) wp_get_referer() );
	$utm = array();
	parse_str( (string) wp_parse_url( $land, PHP_URL_QUERY ), $q );
	foreach ( array( 'source', 'medium', 'campaign' ) as $k ) if ( ! empty( $q[ 'utm_' . $k ] ) && is_string( $q[ 'utm_' . $k ] ) ) $utm[ $k ] = mb_substr( sanitize_text_field( $q[ 'utm_' . $k ] ), 0, 100 );
	$host = $ref ? preg_replace( '/^www\./', '', (string) wp_parse_url( $ref, PHP_URL_HOST ) ) : '';
	if ( ! empty( $utm['source'] ) ) $src = $utm['source'];
	elseif ( $host ) $src = preg_match( '/(^|\.)google\./', $host ) ? 'google' : ( preg_match( '/(^|\.)bing\./', $host ) ? 'bing' : $host );
	else $src = 'direct';
	return $c = array( 'land' => $land, 'ref' => $ref, 'utm' => $utm, 'src' => sanitize_text_field( $src ) );
}
function ss_lead_line() {
	$s = ss_lead_src(); $l = $s['land'] ? wp_parse_url( $s['land'], PHP_URL_PATH ) . ( wp_parse_url( $s['land'], PHP_URL_QUERY ) ? '?' . wp_parse_url( $s['land'], PHP_URL_QUERY ) : '' ) : '';
	return 'Source: ' . $s['src'] . ( $l ? ' · landing ' . mb_substr( $l, 0, 160 ) : '' );
}
function ss_lead_keep_post( $id ) {
	$s = ss_lead_src();
	update_post_meta( $id, 'ss_source', $s['src'] );
	if ( $s['land'] ) update_post_meta( $id, 'ss_page', $s['land'] );
	if ( $s['ref'] ) update_post_meta( $id, 'ss_ref', $s['ref'] );
	if ( $s['utm'] ) update_post_meta( $id, 'ss_utm', $s['utm'] );
}
function ss_lead_keep_user( $uid ) {
	$s = ss_lead_src();
	if ( ! get_user_meta( $uid, 'ss_source', true ) ) update_user_meta( $uid, 'ss_source', $s['src'] );
	if ( $s['land'] && ! get_user_meta( $uid, 'ss_page', true ) ) update_user_meta( $uid, 'ss_page', $s['land'] );
	if ( $s['ref'] && ! get_user_meta( $uid, 'ss_ref', true ) ) update_user_meta( $uid, 'ss_ref', $s['ref'] );
	if ( $s['utm'] && ! get_user_meta( $uid, 'ss_utm', true ) ) update_user_meta( $uid, 'ss_utm', $s['utm'] ); /* first campaign wins, like brevo-utm.php */
}

/* switch on for the lead requests only */
function ss_lead_on() {
	if ( ! empty( $GLOBALS['ss_lead_on'] ) ) return;
	$GLOBALS['ss_lead_on'] = 1;
	$GLOBALS['ss_lead_line'] = ss_lead_line(); /* read by ss_tg_send (custom.php) */
	add_filter( 'wp_mail', function ( $a ) { /* the mails to us (any receiver — the theme's contact form has its own), never the one to the visitor */
		$to = is_array( $a['to'] ) ? implode( ',', $a['to'] ) : (string) $a['to'];
		$vis = sanitize_email( wp_unslash( (string) ( $_POST['email'] ?? ( $_POST['user_email'] ?? '' ) ) ) );
		$is_html = false !== stripos( (string) $a['message'], '<html' ) || false !== stripos( (string) $a['message'], '<p' );
		if ( ( '' === $vis || false === stripos( $to, $vis ) ) && false === strpos( (string) $a['message'], 'Source: ' ) ) $a['message'] .= ( $is_html ? '<p>' . esc_html( $GLOBALS['ss_lead_line'] ) . '</p>' : "\n\n" . $GLOBALS['ss_lead_line'] );
		return $a;
	} );
	add_action( 'save_post_ss_set', function ( $id ) { ss_lead_keep_post( $id ); } );
	add_action( 'user_register', function ( $uid ) { ss_lead_keep_user( $uid ); } );
}
foreach ( array( 'ss_get_heard', 'ss_studio_request', 'ss_excl_request' ) as $a ) {
	add_action( 'admin_post_nopriv_' . $a, 'ss_lead_on', -1 ); add_action( 'admin_post_' . $a, 'ss_lead_on', -1 );
}
foreach ( array( 'us_ajax_cform', 'ss_fd_get' ) as $a ) {
	add_action( 'wp_ajax_nopriv_' . $a, 'ss_lead_on', -1 ); add_action( 'wp_ajax_' . $a, 'ss_lead_on', -1 );
}
add_action( 'wp_ajax_nopriv_wcfm_ajax_controller', function () { if ( 'wcfm-memberships-registration' === ( $_POST['controller'] ?? '' ) ) ss_lead_on(); }, -1 );
add_action( 'wp_ajax_wcfm_ajax_controller', function () { if ( 'wcfm-memberships-registration' === ( $_POST['controller'] ?? '' ) ) ss_lead_on(); }, -1 );
/* «Try it free» keeps the source on the person too (existing customers: only if they had none) */
add_action( 'wp_ajax_nopriv_ss_fd_get', function () { add_action( 'updated_user_meta', 'ss_lead_fd_user', 10, 4 ); add_action( 'added_user_meta', 'ss_lead_fd_user', 10, 4 ); }, -1 );
function ss_lead_fd_user( $mid, $uid, $key ) { if ( 'ss_fd_got' === $key ) ss_lead_keep_user( $uid ); }
