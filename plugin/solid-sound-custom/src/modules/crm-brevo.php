<?php
/**
 * Solid CRM ↔ Brevo (29.12.2026, owner: «у нас Brevo есть, подключи его тоже»; earlier answer «2»: Brevo only for people who
 * agreed to the newsletter). Runs ONLY when an admin presses «Sync with Brevo» on /team/crm/ — nothing per visitor, no cron.
 *  - contacts with consent = yes and a valid e-mail → Brevo list «CRM · <category>» (folder of the «Free Pack» list), upsert;
 *  - back from Brevo: contact id (for «Open in Brevo») and unsubscribed / blacklisted → _crm_brevo = unsub (shown on the card);
 *  - a person who unsubscribed is never put back (Brevo keeps the blacklist; we do not touch it);
 *  - 20 contacts per request, the page repeats the request until done. No e-mails go out from here.
 * Key: ss_brevo_key() (already on the site). Off: option ss_crm_brevo_off = 1.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function ss_crmb_on() { return function_exists( 'ss_brevo_api' ) && function_exists( 'ss_brevo_key' ) && ss_brevo_key() && ! get_option( 'ss_crm_brevo_off' ); }
function ss_crmb_list( $type ) {
	$map = (array) get_option( 'ss_crmb_lists', array() ); if ( ! empty( $map[ $type ] ) ) return (int) $map[ $type ];
	$fid = (int) get_option( 'ss_crmb_folder', 0 );
	if ( ! $fid && function_exists( 'ss_brevo_free_list' ) && ( $fl = ss_brevo_free_list() ) ) { $r = ss_brevo_api( 'GET', 'contacts/lists/' . (int) $fl ); $fid = (int) ( $r['body']['folderId'] ?? 0 ); }
	if ( ! $fid ) return 0; update_option( 'ss_crmb_folder', $fid, false );
	$label = ss_crm_types()[ $type ] ?? ucfirst( $type );
	$r = ss_brevo_api( 'POST', 'contacts/lists', array( 'name' => 'CRM · ' . $label, 'folderId' => $fid ) );
	$id = (int) ( $r['body']['id'] ?? 0 ); if ( ! $id ) return 0;
	$map[ $type ] = $id; update_option( 'ss_crmb_lists', $map, false ); return $id;
}
function ss_crmb_ids( $count_only = false ) {
	return get_posts( array( 'post_type' => 'ss_contact', 'post_status' => array( 'private', 'publish', 'draft' ), 'numberposts' => -1, 'fields' => 'ids', 'orderby' => 'ID', 'order' => 'ASC', 'suppress_filters' => true,
		'meta_query' => array( array( 'key' => '_crm_consent', 'value' => 'yes' ), array( 'key' => '_crm_emailkey', 'value' => '', 'compare' => '!=' ) ) ) );
}
function ss_crmb_one( $id ) {
	$email = strtolower( trim( ss_crm_get( $id, 'email' ) ) ); if ( ! is_email( $email ) ) return 'skip';
	$type = ss_crm_get( $id, 'type' ) ?: 'other'; $list = ss_crmb_list( $type ); if ( ! $list ) return 'nolist';
	$g = ss_brevo_api( 'GET', 'contacts/' . rawurlencode( $email ) );
	if ( 200 === $g['code'] && ! empty( $g['body']['emailBlacklisted'] ) ) { /* unsubscribed in Brevo: note it, never re-add */
		update_post_meta( $id, '_crm_brevo', 'unsub' ); update_post_meta( $id, '_crm_brevo_id', (int) ( $g['body']['id'] ?? 0 ) ); return 'unsub'; }
	$name = get_the_title( $id );
	$r = ss_brevo_api( 'POST', 'contacts', array( 'email' => $email, 'attributes' => array( 'FIRSTNAME' => mb_substr( $name, 0, 60 ) ), 'listIds' => array( $list ), 'updateEnabled' => true ) );
	if ( $r['code'] < 200 || $r['code'] >= 300 ) { $r = ss_brevo_api( 'POST', 'contacts', array( 'email' => $email, 'listIds' => array( $list ), 'updateEnabled' => true ) ); }
	if ( $r['code'] < 200 || $r['code'] >= 300 ) return 'err';
	$bid = (int) ( $r['body']['id'] ?? ( $g['body']['id'] ?? 0 ) );
	if ( ! $bid ) { $g2 = ss_brevo_api( 'GET', 'contacts/' . rawurlencode( $email ) ); $bid = (int) ( $g2['body']['id'] ?? 0 ); }
	update_post_meta( $id, '_crm_brevo', 'in' ); if ( $bid ) update_post_meta( $id, '_crm_brevo_id', $bid );
	if ( function_exists( 'ss_crm_log' ) ) ss_crm_log( $id, 'Brevo: in list «CRM · ' . ( ss_crm_types()[ $type ] ?? $type ) . '»' );
	return 'in';
}
add_action( 'wp_ajax_ss_crm_brevo', function () {
	if ( ! function_exists( 'ss_crm_admin' ) || ! ss_crm_admin() || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_n'] ?? '' ) ), 'ss_crm_ajax' ) ) wp_send_json_error( null, 403 );
	if ( ! ss_crmb_on() ) wp_send_json_error( array( 'm' => 'Brevo key is not set on the site' ), 400 );
	@set_time_limit( 60 );
	$all = ss_crmb_ids(); $off = max( 0, absint( $_POST['off'] ?? 0 ) ); $part = array_slice( $all, $off, 20 ); $n = array( 'in' => 0, 'unsub' => 0, 'err' => 0, 'skip' => 0 );
	foreach ( $part as $id ) { $r = ss_crmb_one( $id ); $n[ isset( $n[ $r ] ) ? $r : 'err' ]++; }
	$next = $off + count( $part ); if ( $next >= count( $all ) ) update_option( 'ss_crmb_last', gmdate( 'Y-m-d H:i' ) . ' UTC · ' . count( $all ) . ' with consent', false );
	wp_send_json_success( array( 'next' => $next, 'total' => count( $all ), 'n' => $n, 'done' => $next >= count( $all ) ) );
} );
function ss_crmb_open( $id ) { $b = (int) get_post_meta( $id, '_crm_brevo_id', true ); return $b ? 'https://app.brevo.com/contact/index/' . $b : ''; }
