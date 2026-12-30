<?php
/**
 * Solid CRM (28.12.2026, owner: «диджеи на раскрутку, кто просит разбор трека, лейблы, конторы по раскрутке — должно сортироваться
 * и записываться в нашу базу данных, которая должна быть хорошо защищена»; «одна страница с авторами, разбитая по категориям,
 * с доступами в виде ссылок»).
 * ONE admin page (Solid CRM → table): tabs by category, one row per person (merged by e-mail; every request = a line in the history),
 * set/track link, socials, e-mail, what they look for, where from, date, status (changed right in the row), next step, consent.
 *  - ONLY administrators (manage_options): the page, the AJAX actions, the post type (every capability = manage_options);
 *  - not public: no URL, not in REST (only counts for the morning summary), not in search, not in the sitemap;
 *  - Get Heard sets (ss_set), form requests (ss_req) and chat questions (ss_lead) are COPIED in automatically; the old ones once by
 *    «Import existing» — nothing in the old lists is changed or deleted; CSV import (paste) and CSV export for the admin;
 *  - managers showcase (/artists-for-managers/): «show on the showcase» right in a DJ row (only if the artist agreed); a manager's
 *    request becomes a «Club / festival manager» contact with «asked for artist X» in the history, and the DJ row counts requests;
 *  - change log per contact (who, when, which field — personal values are not written into the log).
 * Visitors: only a tiny copy step when one of those forms is sent. Off: option ss_crm_off = 1.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function ss_crm_types() { return array( 'dj' => 'DJs (Get Heard)', 'feedback' => 'Track feedback', 'demo' => 'Demo review', 'custom' => 'Custom production', 'client' => 'Clients', 'potential' => 'Potential', 'label' => 'Labels', 'promo' => 'Promo agencies', 'venue' => 'Clubs / festivals', 'chat' => 'Chat', 'other' => 'Other' ); }
function ss_crm_statuses() { return array( 'new' => 'New', 'replied' => 'Replied', 'work' => 'In work', 'done' => 'Done', 'na' => 'Not relevant' ); }
function ss_crm_fields() { return array( 'type' => 'Category', 'status' => 'Status', 'genre' => 'Genre', 'geo' => 'City / country', 'link' => 'Set / track link', 'instagram' => 'Instagram', 'telegram' => 'Telegram', 'socials' => 'Other socials / site', 'email' => 'E-mail', 'looking' => 'Looking for', 'bought' => 'Bought / ordered', 'amount' => 'Amount', 'src' => 'From (page)', 'utm' => 'utm_source', 'consent' => 'May get newsletters', 'reply_by' => 'Reply by', 'next' => 'Next step (empty = suggested)', 'notes' => 'Notes', 'group' => 'Group (radar: mixing / mastering / mixmaster / remake / ghost / templates / presets / music-video / feedback / other)' ); }
function ss_crm_private_fields() { return array( 'email', 'link', 'instagram', 'telegram', 'socials', 'notes', 'amount' ); } /* never written into the log values */
function ss_crm_get( $id, $k ) { return (string) get_post_meta( $id, '_crm_' . $k, true ); }
function ss_crm_admin() { return current_user_can( 'manage_options' ) || current_user_can( 'manage_woocommerce' ); } /* 30.12 owner: the whole team (admins + shop managers), never clients or creators */

add_action( 'init', function () {
	if ( get_option( 'ss_crm_off' ) ) return;
	$cap = 'manage_options';
	register_post_type( 'ss_contact', array(
		'labels' => array( 'name' => 'CRM records', 'singular_name' => 'Contact', 'menu_name' => 'CRM records', 'all_items' => 'All records', 'add_new' => 'Add contact', 'add_new_item' => 'Add contact', 'edit_item' => 'Contact', 'search_items' => 'Search', 'not_found' => 'No contacts' ),
		'public' => false, 'publicly_queryable' => false, 'exclude_from_search' => true, 'show_in_rest' => false, 'show_in_nav_menus' => false,
		'show_ui' => true, 'show_in_menu' => 'ss-crm', 'query_var' => false, 'rewrite' => false, 'has_archive' => false,
		'supports' => array( 'title' ), 'map_meta_cap' => false, 'capability_type' => 'ss_contact',
		'capabilities' => array( 'edit_post' => $cap, 'read_post' => $cap, 'delete_post' => $cap, 'edit_posts' => $cap, 'edit_others_posts' => $cap, 'delete_posts' => $cap, 'publish_posts' => $cap, 'read_private_posts' => $cap, 'create_posts' => $cap, 'delete_others_posts' => $cap, 'delete_private_posts' => $cap, 'edit_private_posts' => $cap, 'delete_published_posts' => $cap, 'edit_published_posts' => $cap ),
	) );
} );
add_filter( 'wp_sitemaps_post_types', function ( $t ) { unset( $t['ss_contact'] ); return $t; } );
add_action( 'pre_get_posts', function ( $q ) { if ( ! is_admin() && 'ss_contact' === $q->get( 'post_type' ) && ! ss_crm_admin() ) $q->set( 'post__in', array( 0 ) ); } );

/* ---------- storage helpers ---------- */
function ss_crm_log( $id, $msg ) {
	$l = get_post_meta( $id, '_crm_log', true ); $l = is_array( $l ) ? $l : array();
	$u = wp_get_current_user(); $l[] = array( 't' => gmdate( 'Y-m-d H:i' ), 'u' => ( $u && $u->ID ) ? $u->user_login : 'site', 'm' => mb_substr( $msg, 0, 300 ) );
	update_post_meta( $id, '_crm_log', array_slice( $l, -100 ) );
}
function ss_crm_hist( $id, $kind, $text, $date = '' ) {
	$h = get_post_meta( $id, '_crm_hist', true ); $h = is_array( $h ) ? $h : array();
	$h[] = array( 'd' => $date ? substr( $date, 0, 16 ) : current_time( 'Y-m-d H:i' ), 'k' => mb_substr( $kind, 0, 40 ), 't' => mb_substr( $text, 0, 1500 ) );
	usort( $h, function ( $a, $b ) { return strcmp( $a['d'], $b['d'] ); } );
	update_post_meta( $id, '_crm_hist', array_slice( $h, -60 ) );
}
function ss_crm_set( $id, $k, $v ) { update_post_meta( $id, '_crm_' . $k, mb_substr( (string) $v, 0, 'notes' === $k ? 5000 : 400 ) ); if ( 'email' === $k ) update_post_meta( $id, '_crm_emailkey', strtolower( trim( (string) $v ) ) ); }
function ss_crm_index( $id ) {
	$t = array( get_the_title( $id ) ); foreach ( array( 'email', 'genre', 'geo', 'link', 'instagram', 'telegram', 'socials', 'looking', 'bought' ) as $k ) $t[] = ss_crm_get( $id, $k );
	update_post_meta( $id, '_crm_search', mb_strtolower( mb_substr( implode( ' ', array_filter( $t ) ), 0, 1500 ) ) );
}
function ss_crm_by_email( $email ) {
	$e = strtolower( trim( (string) $email ) ); if ( ! is_email( $e ) ) return 0;
	$ex = get_posts( array( 'post_type' => 'ss_contact', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => '_crm_emailkey', 'meta_value' => $e, 'suppress_filters' => true ) );
	return $ex ? (int) $ex[0] : 0;
}
/* add a request: same e-mail → the same person (one row), the request goes into the history; $src = 'ss_set:123' (each source once) */
function ss_crm_merge( $d, $src = '', $kind = '' ) {
	if ( get_option( 'ss_crm_off' ) || ! post_type_exists( 'ss_contact' ) ) return 0;
	if ( $src ) { $seen = get_posts( array( 'post_type' => 'ss_contact', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => '_crm_src_' . md5( $src ), 'meta_value' => '1', 'suppress_filters' => true ) ); if ( $seen ) return (int) $seen[0]; }
	$id = ss_crm_by_email( $d['email'] ?? '' ); $new = ! $id;
	if ( $new ) {
		$id = wp_insert_post( array( 'post_type' => 'ss_contact', 'post_status' => 'private', 'post_title' => mb_substr( ( $d['name'] ?? '' ) ?: ( $d['email'] ?? '' ) ?: '(no name)', 0, 120 ), 'post_date' => $d['date'] ?? current_time( 'mysql' ) ), true );
		if ( ! $id || is_wp_error( $id ) ) return 0;
	}
	foreach ( array_keys( ss_crm_fields() ) as $k ) {
		if ( ! isset( $d[ $k ] ) || '' === (string) $d[ $k ] || in_array( $k, array( 'status', 'notes', 'next' ), true ) ) continue;
		if ( $new || '' === ss_crm_get( $id, $k ) ) ss_crm_set( $id, $k, $d[ $k ] );
	}
	if ( $new ) { ss_crm_set( $id, 'status', $d['status'] ?? 'new' ); if ( ! empty( $d['notes'] ) ) ss_crm_set( $id, 'notes', $d['notes'] ); }
	elseif ( empty( $d['status'] ) || 'new' === $d['status'] ) ss_crm_set( $id, 'status', 'new' ); /* a new request re-opens the person */
	if ( ( $d['status'] ?? 'new' ) === 'new' ) ss_crm_set( $id, 'reply_by', gmdate( 'Y-m-d', strtotime( substr( (string) ( $d['date'] ?? 'now' ), 0, 10 ) . ' +2 days' ) ) );
	if ( $kind || ! empty( $d['hist'] ) ) ss_crm_hist( $id, $kind ?: 'request', (string) ( $d['hist'] ?? '' ), (string) ( $d['date'] ?? '' ) );
	if ( $src ) update_post_meta( $id, '_crm_src_' . md5( $src ), '1' );
	if ( $src && 0 === strpos( $src, 'ss_set:' ) ) update_post_meta( $id, '_crm_set', (int) substr( $src, 7 ) );
	ss_crm_log( $id, ( $new ? 'created' : 'new request' ) . ( $src ? ' (' . strtok( $src, ':' ) . ')' : '' ) );
	ss_crm_index( $id );
	do_action( 'ss_crm_merged', (int) $id, $d ); /* 30.12: crm-radar.php — a consented person to the Brevo list of their group */
	return (int) $id;
}
function ss_crm_utm( $url ) { $q = (string) wp_parse_url( (string) $url, PHP_URL_QUERY ); if ( ! $q ) return ''; parse_str( $q, $a ); return isset( $a['utm_source'] ) ? sanitize_text_field( $a['utm_source'] ) : ''; }
function ss_crm_socials( $s ) { /* split a free «socials» text into instagram / telegram / other */
	$o = array( 'instagram' => '', 'telegram' => '', 'socials' => '' ); $s = trim( (string) $s ); if ( '' === $s ) return $o;
	foreach ( preg_split( '/[\s,;]+/', $s ) as $w ) {
		if ( preg_match( '~instagram\.com/([^/?#\s]+)~i', $w, $m ) || preg_match( '~^@?ig:?@?([a-z0-9._]+)$~i', $w, $m ) ) $o['instagram'] = $o['instagram'] ?: 'https://instagram.com/' . $m[1];
		elseif ( preg_match( '~(?:t\.me|telegram\.me)/([^/?#\s]+)~i', $w, $m ) ) $o['telegram'] = $o['telegram'] ?: 'https://t.me/' . $m[1];
		else $o['socials'] = trim( $o['socials'] . ' ' . $w );
	}
	return $o;
}
/* one source post → contact data */
function ss_crm_from( $p ) {
	$id = $p->ID; $m = function ( $k ) use ( $id ) { return (string) get_post_meta( $id, $k, true ); };
	/* 28.12 (Задачи): bot junk (random-letter names / texts, the Tor wave of 28.11–02.12) never enters the CRM — form-guard.php decides */
	/* 28.12: the real «Free track feedback» form (custom.php ss_fb) saves to ss_chat with ss_kind=feedback; other chats stay out */
	if ( 'ss_chat' === $p->post_type && 'feedback' !== $m( 'ss_kind' ) ) return null;
	if ( function_exists( 'ss_fg_lead_spam' ) && ss_fg_lead_spam( 'ss_set' === $p->post_type ? $p->post_title : ( in_array( $p->post_type, array( 'ss_lead', 'ss_chat' ), true ) ? $m( 'ss_name' ) : $m( '_ss_name' ) ), 'ss_chat' === $p->post_type ? $m( 'ss_link' ) : $p->post_content ) ) return null;
	if ( 'ss_chat' === $p->post_type ) {
		$ms = get_post_meta( $id, 'ss_msgs', true ); $first = ( is_array( $ms ) && $ms ) ? (string) ( $ms[0]['t'] ?? '' ) : '';
		$g = preg_match( '~^Genre:\s*(.+)$~mi', $first, $gm ) ? trim( $gm[1] ) : '';
		return array( 'type' => 'feedback', 'name' => $m( 'ss_name' ) ?: $m( 'ss_email' ), 'email' => $m( 'ss_email' ), 'genre' => $g, 'link' => $m( 'ss_link' ), 'looking' => 'Free track feedback', 'src' => (string) wp_parse_url( $m( 'ss_page' ), PHP_URL_PATH ), 'utm' => ss_crm_utm( $m( 'ss_page' ) ), 'page' => $m( 'ss_page' ), 'date' => $p->post_date, 'hist' => 'Free feedback: ' . mb_substr( preg_replace( '~^🎧 FREE FEEDBACK REQUEST\n~u', '', $first ), 0, 1200 ) );
	}
	if ( function_exists( 'ss_fg_junk' ) && 'ss_set' === $p->post_type && ss_fg_junk( $p->post_title ) ) return null;
	if ( 'ss_set' === $p->post_type ) {
		return array_merge( ss_crm_socials( $m( '_ss_social' ) ), array( 'type' => 'dj', 'name' => $p->post_title, 'genre' => $m( '_ss_genre' ), 'geo' => $m( '_ss_country' ) ?: $m( '_ss_city' ), 'link' => $m( '_ss_link' ), 'email' => $m( '_ss_email' ), 'looking' => $m( '_ss_goals' ), 'src' => '/get-heard/', 'date' => $p->post_date, 'hist' => trim( 'Get Heard: ' . $m( '_ss_link' ) . ( $m( '_ss_goals' ) ? ' · looking for: ' . $m( '_ss_goals' ) : '' ) . implode( '', array_map( function ( $k ) use ( $m ) { $v = $m( '_ss_' . $k ); return $v ? ' · ' . ( 'fee' === $k ? 'fee from €' : ( 'len' === $k ? 'set ' : '' ) ) . $v . ( 'len' === $k ? ' min' : '' ) : ''; }, array( 'type', 'len', 'travel', 'fee' ) ) ) . ( $p->post_content ? "\n" . $p->post_content : '' ) ) ) );
	}
	if ( 'ss_lead' === $p->post_type ) {
		return array( 'type' => 'chat', 'name' => $m( 'ss_name' ) ?: $m( 'ss_email' ), 'email' => $m( 'ss_email' ), 'src' => (string) wp_parse_url( $m( 'ss_page' ), PHP_URL_PATH ), 'utm' => ss_crm_utm( $m( 'ss_page' ) ), 'page' => $m( 'ss_page' ), 'date' => $p->post_date, 'hist' => 'Chat: ' . mb_substr( $p->post_content, 0, 1200 ) );
	}
	if ( 'ss_req' === $p->post_type ) {
		$f = $m( '_ss_form' ); if ( $m( '_ss_test' ) || preg_match( '~^\[TEST\]~', $p->post_title ) ) return null;
		if ( 'Get your set heard' === $f || 'Chat' === $f || 'Free feedback' === $f ) return null; /* the same person comes from ss_set / ss_lead / ss_chat */
		$type = preg_match( '~free feedback~i', $f ) ? 'feedback' : ( ( preg_match( '~demo~i', $f ) || ( preg_match( '~master~i', $f ) && preg_match( '~\b(free\s+)?(mastering\s+)?demo\b~i', $p->post_content ) ) ) ? 'demo' : ( preg_match( '~studio|mix|master|album|exclusive|licen|cancel~i', $f ) ? 'custom' : 'other' ) );
		return array( 'type' => $type, 'name' => $m( '_ss_name' ) ?: $m( '_ss_email' ), 'email' => $m( '_ss_email' ), 'looking' => $f, 'src' => (string) wp_parse_url( $m( '_ss_page' ), PHP_URL_PATH ), 'utm' => ss_crm_utm( $m( '_ss_page' ) ), 'page' => $m( '_ss_page' ), 'date' => $p->post_date, 'hist' => $f . ': ' . mb_substr( $p->post_content, 0, 1200 ) );
	}
	return null;
}
/* new submissions: their meta is written right after wp_insert_post → copy at the end of that request */
add_action( 'wp_insert_post', function ( $id, $p, $update ) {
	if ( $update || get_option( 'ss_crm_off' ) || ! in_array( $p->post_type, array( 'ss_set', 'ss_req', 'ss_lead', 'ss_chat' ), true ) ) return;
	$GLOBALS['ss_crm_q'][] = (int) $id;
	if ( empty( $GLOBALS['ss_crm_sd'] ) ) { $GLOBALS['ss_crm_sd'] = 1; register_shutdown_function( function () {
		foreach ( (array) ( $GLOBALS['ss_crm_q'] ?? array() ) as $sid ) { $sp = get_post( $sid ); if ( ! $sp ) continue; $d = ss_crm_from( $sp ); if ( $d ) ss_crm_merge( $d, $sp->post_type . ':' . $sid, strtok( (string) ( $d['hist'] ?? 'request' ), ':' ) ); }
	} ); }
}, 20, 3 );
/* managers showcase: a manager's request → «Clubs / festivals» contact + a line in the DJ's history */
add_action( 'updated_post_meta', 'ss_crm_mgr_req', 10, 4 );
add_action( 'added_post_meta', 'ss_crm_mgr_req', 10, 4 );
function ss_crm_mgr_req( $mid, $aid, $key, $val ) {
	if ( '_ss_mgr_reqs' !== $key || get_option( 'ss_crm_off' ) || ! is_array( $val ) || ! $val ) return;
	$r = end( $val ); if ( ! is_array( $r ) || empty( $r['name'] ) ) return;
	$r['m'] = (string) ( $r['m'] ?? '' ); $artist = get_the_title( $aid ); $c = (string) ( $r['contact'] ?? '' ); $email = is_email( $c ) ? $c : '';
	if ( ! empty( $GLOBALS['ss_mgr_cid'] ) && 'ss_contact' === get_post_type( (int) $GLOBALS['ss_mgr_cid'] ) ) { /* 29.12: a manager with access — one CRM card, not a new one per artist */
		$cid = (int) $GLOBALS['ss_mgr_cid']; ss_crm_hist( $cid, 'Manager request', 'Asked for artist ' . $artist . ( ! empty( $r['msg'] ) ? ' — ' . $r['msg'] : '' ) ); ss_crm_set( $cid, 'status', 'new' );
		$dj = get_posts( array( 'post_type' => 'ss_contact', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => '_crm_set', 'meta_value' => (int) $aid, 'suppress_filters' => true ) );
		if ( $dj ) ss_crm_hist( (int) $dj[0], 'Manager request', 'Requested by ' . get_the_title( $cid ) );
		return;
	}
	$d = array( 'type' => 'venue', 'name' => $r['name'] . ( $r['m'] ? ' (' . $r['m'] . ')' : '' ), 'email' => $email, 'socials' => $email ? '' : $c, 'looking' => 'Artist: ' . $artist, 'src' => '/artists-for-managers/' . ( $r['m'] ? '?m=' . $r['m'] : '' ), 'date' => current_time( 'mysql' ), 'hist' => 'Asked for artist ' . $artist . ( ! empty( $r['msg'] ) ? ' — ' . $r['msg'] : '' ) );
	ss_crm_merge( $d, 'mgr:' . $aid . ':' . md5( wp_json_encode( $r ) ), 'Manager request' );
	$dj = get_posts( array( 'post_type' => 'ss_contact', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => '_crm_set', 'meta_value' => (int) $aid, 'suppress_filters' => true ) );
	if ( $dj ) ss_crm_hist( (int) $dj[0], 'Manager request', 'Requested by ' . $r['name'] . ( $r['m'] ? ' (' . $r['m'] . ')' : '' ) );
}

/* next step: what to do with this person now (suggested by category + status; the owner can write his own) */
function ss_crm_next( $id ) {
	$own = ss_crm_get( $id, 'next' ); if ( '' !== $own ) return $own;
	$t = ss_crm_get( $id, 'type' ); $s = ss_crm_get( $id, 'status' );
	if ( in_array( $s, array( 'done', 'na' ), true ) ) return '—';
	$map = array(
		'dj' => array( 'new' => 'Reply with template Г (get-heard-replies) + offer set mastering, discount for new clients', 'replied' => 'Wait for «yes»; then decide: showcase for managers', 'work' => 'Show to managers / follow up' ),
		'feedback' => array( 'new' => 'Send the review + counter-offer: mixing / mastering', 'replied' => 'Follow up in 5 days with the offer', 'work' => 'Finish the review' ),
		'demo' => array( 'new' => 'Listen; reply with notes + offer (mix / master / release)', 'replied' => 'Follow up', 'work' => 'Finish the review' ),
		'custom' => array( 'new' => 'Reply with price and terms (50 % to start)', 'replied' => 'Follow up on the quote', 'work' => 'Do the work; deadline' ),
		'client' => array( 'new' => 'Thank; offer the next service / new templates', 'replied' => '—', 'work' => 'Deliver the order' ),
		'potential' => array( 'new' => 'First contact: short personal message + relevant offer', 'replied' => 'Follow up', 'work' => 'Prepare an offer' ),
		'label' => array( 'new' => 'Pitch our tracks / templates', 'replied' => 'Follow up in a week', 'work' => 'Send the demo pack' ),
		'promo' => array( 'new' => 'Offer cooperation (partner / cross-promo)', 'replied' => 'Follow up', 'work' => 'Agree terms' ),
		'venue' => array( 'new' => 'Answer the manager; connect with the artist (through us)', 'replied' => 'Confirm date / fee', 'work' => 'Booking in progress' ),
		'chat' => array( 'new' => 'Answer the question; suggest the matching product / service', 'replied' => '—', 'work' => 'Answer' ),
	);
	return $map[ $t ][ $s ] ?? ( 'new' === $s ? 'Reply' : '—' );
}

/* ---------- admin: menu, the one-page table ---------- */
add_action( 'admin_menu', function () {
	if ( get_option( 'ss_crm_off' ) ) return;
	add_menu_page( 'Solid CRM', 'Solid CRM', 'manage_options', 'ss-crm', 'ss_crm_page', 'dashicons-groups', 25 );
	add_submenu_page( 'ss-crm', 'Solid CRM', 'Table', 'manage_options', 'ss-crm', 'ss_crm_page' );
} );
function ss_crm_query( $g, $count_only = false ) {
	$mq = array();
	if ( ! empty( $g['tab'] ) && isset( ss_crm_types()[ $g['tab'] ] ) ) $mq[] = array( 'key' => '_crm_type', 'value' => $g['tab'] );
	if ( ! empty( $g['st'] ) && isset( ss_crm_statuses()[ $g['st'] ] ) ) $mq[] = array( 'key' => '_crm_status', 'value' => $g['st'] );
	if ( ! empty( $g['consent'] ) ) $mq[] = array( 'key' => '_crm_consent', 'value' => 'yes' );
	foreach ( array( 'genre', 'geo' ) as $k ) if ( ! empty( $g[ $k ] ) ) $mq[] = array( 'key' => '_crm_' . $k, 'value' => sanitize_text_field( $g[ $k ] ), 'compare' => 'LIKE' );
	if ( ! empty( $g['q'] ) ) $mq[] = array( 'key' => '_crm_search', 'value' => mb_strtolower( sanitize_text_field( $g['q'] ) ), 'compare' => 'LIKE' );
	$a = array( 'post_type' => 'ss_contact', 'post_status' => array( 'private', 'publish', 'draft' ), 'suppress_filters' => true, 'meta_query' => $mq );
	if ( $count_only ) { $a['numberposts'] = -1; $a['fields'] = 'ids'; return $a; }
	$ob = $g['ob'] ?? 'date'; $or = ( $g['or'] ?? '' ) === 'asc' ? 'ASC' : 'DESC';
	if ( 'name' === $ob ) { $a['orderby'] = 'title'; } elseif ( in_array( $ob, array( 'status', 'genre', 'geo', 'reply_by', 'type' ), true ) ) { $a['meta_key'] = '_crm_' . $ob; $a['orderby'] = 'meta_value'; } else { $a['orderby'] = 'date'; }
	$a['order'] = $or; $a['numberposts'] = 100; $a['offset'] = max( 0, (int) ( $g['pg'] ?? 0 ) ) * 100;
	return $a;
}
function ss_crm_link( $u, $label ) { $u = trim( (string) $u ); if ( '' === $u ) return ''; if ( ! preg_match( '#^https?://#i', $u ) ) return esc_html( $u ); return '<a href="' . esc_url( $u ) . '" target="_blank" rel="noopener noreferrer">' . $label . '</a>'; }
function ss_crm_page() {
	if ( ! ss_crm_admin() ) wp_die( 'No access', 403 );
	$g = array_map( function ( $v ) { return is_string( $v ) ? sanitize_text_field( $v ) : ''; }, wp_unslash( $_GET ) );
	$base = admin_url( 'admin.php?page=ss-crm' ); $keep = array_intersect_key( $g, array_flip( array( 'tab', 'st', 'genre', 'geo', 'q', 'consent', 'ob', 'or' ) ) );
	$tab = $g['tab'] ?? ''; $nonce = wp_create_nonce( 'ss_crm_ajax' );
	echo '<div class="wrap ss-crm"><h1 class="wp-heading-inline">Solid CRM</h1> <a class="page-title-action" href="' . esc_url( admin_url( 'post-new.php?post_type=ss_contact' ) ) . '">Add contact</a>';
	$c = ss_crm_counts(); echo '<p class="ss-crm-sum">New in 24 h: <b>' . (int) $c['new_24h'] . '</b> · Waiting for a reply: <b>' . (int) $c['waiting'] . '</b> · Overdue: <b class="late">' . (int) $c['overdue'] . '</b></p>';
	if ( isset( $_GET['done'] ) ) echo '<div class="notice notice-success"><p>' . esc_html( sanitize_text_field( wp_unslash( $_GET['done'] ) ) ) . '</p></div>';
	/* tabs with counts */
	echo '<nav class="nav-tab-wrapper">'; $all = count( get_posts( ss_crm_query( array(), true ) ) );
	echo '<a class="nav-tab' . ( '' === $tab ? ' nav-tab-active' : '' ) . '" href="' . esc_url( $base ) . '">All <span class="count">' . $all . '</span></a>';
	foreach ( ss_crm_types() as $k => $l ) { $n = count( get_posts( ss_crm_query( array( 'tab' => $k ), true ) ) ); if ( ! $n && ! in_array( $k, array( 'dj', 'feedback', 'demo', 'custom', 'client', 'potential', 'label', 'promo', 'venue' ), true ) ) continue; echo '<a class="nav-tab' . ( $tab === $k ? ' nav-tab-active' : '' ) . '" href="' . esc_url( add_query_arg( 'tab', $k, $base ) ) . '">' . esc_html( $l ) . ' <span class="count">' . $n . '</span></a>'; }
	echo '</nav>';
	/* filters */
	echo '<form method="get" class="ss-crm-f"><input type="hidden" name="page" value="ss-crm">' . ( $tab ? '<input type="hidden" name="tab" value="' . esc_attr( $tab ) . '">' : '' );
	echo '<input type="search" name="q" placeholder="Search name, e-mail, link…" value="' . esc_attr( $g['q'] ?? '' ) . '"> <select name="st"><option value="">All statuses</option>'; foreach ( ss_crm_statuses() as $k => $l ) echo '<option value="' . esc_attr( $k ) . '"' . selected( $g['st'] ?? '', $k, false ) . '>' . esc_html( $l ) . '</option>'; echo '</select>';
	echo ' <input name="genre" placeholder="Genre" value="' . esc_attr( $g['genre'] ?? '' ) . '" style="width:110px"> <input name="geo" placeholder="City / country" value="' . esc_attr( $g['geo'] ?? '' ) . '" style="width:120px"> <label><input type="checkbox" name="consent" value="1"' . checked( ! empty( $g['consent'] ), true, false ) . '> newsletter consent</label> <button class="button">Filter</button>';
	echo ' <a class="button" href="' . esc_url( wp_nonce_url( add_query_arg( array_merge( array( 'action' => 'ss_crm_csv' ), $keep ), admin_url( 'admin-post.php' ) ), 'ss_crm_csv' ) ) . '">Export CSV</a></form>';
	/* table */
	$ids = get_posts( array_merge( ss_crm_query( $g ), array( 'fields' => 'ids' ) ) );
	$sort = function ( $k, $l ) use ( $base, $keep, $g ) { $or = ( ( $g['ob'] ?? 'date' ) === $k && ( $g['or'] ?? '' ) !== 'asc' ) ? 'asc' : 'desc'; return '<a href="' . esc_url( add_query_arg( array_merge( $keep, array( 'ob' => $k, 'or' => $or ) ), $base ) ) . '">' . esc_html( $l ) . ( ( $g['ob'] ?? 'date' ) === $k ? ( 'asc' === ( $g['or'] ?? '' ) ? ' ▲' : ' ▼' ) : '' ) . '</a>'; };
	echo '<table class="widefat striped ss-crm-t"><thead><tr><th>' . $sort( 'name', 'Name' ) . '</th>' . ( '' === $tab ? '<th>' . $sort( 'type', 'Category' ) . '</th>' : '' ) . '<th>' . $sort( 'genre', 'Genre' ) . '</th><th>' . $sort( 'geo', 'City / country' ) . '</th><th>Set / track</th><th>Socials</th><th>E-mail</th><th>Looking for</th><th>From</th><th>' . $sort( 'date', 'Date' ) . '</th><th>' . $sort( 'status', 'Status' ) . '</th><th>Next step</th><th>' . $sort( 'reply_by', 'Reply by' ) . '</th></tr></thead><tbody>';
	if ( ! $ids ) echo '<tr><td colspan="13">No contacts' . ( get_option( 'ss_crm_imported' ) ? '' : ' yet — press «Import existing» below' ) . '.</td></tr>';
	$today = gmdate( 'Y-m-d' );
	foreach ( $ids as $id ) {
		$v = function ( $k ) use ( $id ) { return ss_crm_get( $id, $k ); }; $st = $v( 'status' ) ?: 'new'; $type = $v( 'type' );
		$soc = array_filter( array( ss_crm_link( $v( 'instagram' ), 'Instagram' ), ss_crm_link( $v( 'telegram' ), 'Telegram' ) ) );
		foreach ( preg_split( '/\s+/', $v( 'socials' ) ) as $w ) if ( $w ) $soc[] = ss_crm_link( $w, esc_html( preg_replace( '#^https?://(www\.)?#', '', mb_substr( $w, 0, 28 ) ) ) );
		$h = get_post_meta( $id, '_crm_hist', true ); $hn = is_array( $h ) ? count( $h ) : 0;
		$set = (int) get_post_meta( $id, '_crm_set', true ); $show = '';
		if ( 'dj' === $type && $set ) { $ok = (bool) get_post_meta( $set, '_ss_mgr_ok', true ); $on = $ok && 'hide' !== get_post_meta( $set, '_ss_mgr_show', true ); $rq = array_filter( (array) get_post_meta( $set, '_ss_mgr_reqs', true ) );
			$show = '<label class="ss-show" title="' . ( $ok ? 'Show this artist on /artists-for-managers/' : 'The artist did not agree to be shown' ) . '"><input type="checkbox" data-set="' . $set . '"' . checked( $on, true, false ) . disabled( ! $ok, true, false ) . '> showcase</label>' . ( $rq ? ' <b class="mgr">' . count( $rq ) . ' manager req.</b>' : '' ); }
		$late = $v( 'reply_by' ) && $v( 'reply_by' ) < $today && in_array( $st, array( 'new', 'work' ), true );
		echo '<tr data-id="' . (int) $id . '"><td data-l="Name"><b><a href="' . esc_url( get_edit_post_link( $id ) ) . '">' . esc_html( get_the_title( $id ) ) . '</a></b>' . ( 'yes' === $v( 'consent' ) ? ' <span title="May get newsletters">✉✓</span>' : '' ) . ( $hn > 1 ? ' <small>' . $hn . ' requests</small>' : '' ) . ( $v( 'bought' ) ? '<br><small>' . esc_html( $v( 'bought' ) ) . ( $v( 'amount' ) ? ' · ' . esc_html( $v( 'amount' ) ) : '' ) . '</small>' : '' ) . ( $show ? '<br>' . $show : '' ) . '</td>';
		if ( '' === $tab ) echo '<td data-l="Category">' . esc_html( ss_crm_types()[ $type ] ?? $type ) . '</td>';
		echo '<td data-l="Genre">' . esc_html( $v( 'genre' ) ) . '</td><td data-l="City">' . esc_html( $v( 'geo' ) ) . '</td><td data-l="Set">' . ss_crm_link( strtok( $v( 'link' ), ' ' ) ?: '', '▶ listen' ) . '</td><td data-l="Socials">' . implode( ' · ', $soc ) . '</td>';
		echo '<td data-l="E-mail">' . ( $v( 'email' ) ? '<a href="mailto:' . esc_attr( $v( 'email' ) ) . '">' . esc_html( $v( 'email' ) ) . '</a>' : '' ) . '</td><td data-l="Looking for">' . esc_html( $v( 'looking' ) ) . '</td><td data-l="From">' . esc_html( $v( 'src' ) ) . ( $v( 'utm' ) ? ' <small>utm: ' . esc_html( $v( 'utm' ) ) . '</small>' : '' ) . '</td><td data-l="Date">' . esc_html( get_the_date( 'Y-m-d', $id ) ) . '</td>';
		echo '<td data-l="Status"><select class="ss-st" data-id="' . (int) $id . '">'; foreach ( ss_crm_statuses() as $k => $l ) echo '<option value="' . esc_attr( $k ) . '"' . selected( $st, $k, false ) . '>' . esc_html( $l ) . '</option>'; echo '</select></td>';
		echo '<td data-l="Next step" class="nx">' . esc_html( ss_crm_next( $id ) ) . '</td><td data-l="Reply by"' . ( $late ? ' class="late"' : '' ) . '>' . esc_html( $v( 'reply_by' ) ) . '</td></tr>';
	}
	echo '</tbody></table>';
	$pg = (int) ( $g['pg'] ?? 0 ); if ( count( $ids ) >= 100 || $pg ) echo '<p>' . ( $pg ? '<a class="button" href="' . esc_url( add_query_arg( array_merge( $keep, array( 'pg' => $pg - 1 ) ), $base ) ) . '">← Previous</a> ' : '' ) . ( count( $ids ) >= 100 ? '<a class="button" href="' . esc_url( add_query_arg( array_merge( $keep, array( 'pg' => $pg + 1 ) ), $base ) ) . '">Next 100 →</a>' : '' ) . '</p>';
	/* import tools */
	echo '<details class="ss-crm-tools"><summary>Import</summary>';
	if ( ! get_option( 'ss_crm_imported' ) ) echo '<p><a class="button button-primary" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=ss_crm_import' ), 'ss_crm_import' ) ) . '">Import existing (Set submissions, Requests, Chat questions — copies; old lists stay as they are)</a></p>';
	else echo '<p>Old lists imported: ' . esc_html( (string) get_option( 'ss_crm_imported' ) ) . '.</p>';
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="ss_crm_csvin">' . wp_nonce_field( 'ss_crm_csvin', '_wpnonce', true, false );
	echo '<p>Paste CSV (first line = column names; known: name, category, genre, city/country, link, instagram, telegram, socials, email, looking for, bought, amount, from, status, consent, notes). Same e-mail = the same person (merged).</p><p><select name="def_type"><option value="">Category if the CSV has none…</option>'; foreach ( ss_crm_types() as $k => $l ) echo '<option value="' . esc_attr( $k ) . '">' . esc_html( $l ) . '</option>'; echo '</select></p><textarea name="csv" rows="6" class="large-text code"></textarea><p><button class="button button-primary">Import CSV</button></p></form></details></div>';
	?>
<style>
.ss-crm .count{display:inline-block;min-width:18px;padding:0 6px;border-radius:9px;background:#dcdcde;font-size:11px;line-height:18px;text-align:center}.ss-crm .nav-tab-active .count{background:#2271b1;color:#fff}
.ss-crm-f{margin:12px 0;display:flex;flex-wrap:wrap;gap:6px;align-items:center}.ss-crm-t td,.ss-crm-t th{vertical-align:top;font-size:13px}.ss-crm-t td.nx{max-width:220px;color:#50575e}.ss-crm .late{color:#d63638;font-weight:700}.ss-crm .mgr{color:#7c3aed}
.ss-crm-t select.ss-st{min-width:110px}.ss-crm-t tr.saved td{background:#edfaef!important}.ss-crm-tools{margin-top:18px}.ss-crm-tools summary{cursor:pointer;font-weight:600}
@media(max-width:782px){.ss-crm-t thead{display:none}.ss-crm-t,.ss-crm-t tbody,.ss-crm-t tr,.ss-crm-t td{display:block;width:100%}.ss-crm-t tr{margin:0 0 10px;border:1px solid #dcdcde;border-radius:8px;background:#fff;padding:6px 10px}.ss-crm-t td{padding:3px 0!important;border:0}.ss-crm-t td:empty{display:none}.ss-crm-t td[data-l]:not([data-l=Name]):before{content:attr(data-l) ": ";color:#787c82;font-size:12px}.ss-crm-t td.nx{max-width:none}}
</style>
<script>(function(){var N=<?php echo wp_json_encode( $nonce ); ?>,A=<?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>;
function post(d,ok){var f=new FormData();for(var k in d)f.append(k,d[k]);f.append('_n',N);fetch(A,{method:'POST',credentials:'same-origin',body:f}).then(function(r){return r.json()}).then(function(j){if(j&&j.success)ok(j.data);else alert('Not saved')}).catch(function(){alert('Not saved')})}
document.addEventListener('change',function(e){var s=e.target;if(s.classList.contains('ss-st')){var tr=s.closest('tr');post({action:'ss_crm_status',id:s.getAttribute('data-id'),status:s.value},function(d){var nx=tr.querySelector('.nx');if(nx)nx.textContent=d.next;tr.classList.add('saved');setTimeout(function(){tr.classList.remove('saved')},900)})}
 if(s.matches('.ss-show input')){var t2=s.closest('tr');post({action:'ss_crm_show',set:s.getAttribute('data-set'),on:s.checked?1:0},function(){t2.classList.add('saved');setTimeout(function(){t2.classList.remove('saved')},900)})}});})();</script>
	<?php
}
add_action( 'wp_ajax_ss_crm_status', function () {
	if ( ! ss_crm_admin() || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_n'] ?? '' ) ), 'ss_crm_ajax' ) ) wp_send_json_error( null, 403 );
	$id = absint( $_POST['id'] ?? 0 ); $s = sanitize_key( wp_unslash( $_POST['status'] ?? '' ) );
	if ( 'ss_contact' !== get_post_type( $id ) || ! isset( ss_crm_statuses()[ $s ] ) ) wp_send_json_error( null, 400 );
	$old = ss_crm_get( $id, 'status' ); ss_crm_set( $id, 'status', $s ); if ( $old !== $s ) ss_crm_log( $id, 'status: ' . ( $old ?: '—' ) . ' → ' . $s );
	$nx = ss_crm_next( $id ); wp_send_json_success( array( 'next' => $nx, 'next_ru' => function_exists( 'ss_tcrm_ru' ) ? ss_tcrm_ru( $nx ) : $nx ) );
} );
add_action( 'wp_ajax_ss_crm_show', function () {
	if ( ! ss_crm_admin() || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_n'] ?? '' ) ), 'ss_crm_ajax' ) ) wp_send_json_error( null, 403 );
	$set = absint( $_POST['set'] ?? 0 ); if ( 'ss_set' !== get_post_type( $set ) ) wp_send_json_error( null, 400 );
	$ok = (bool) get_post_meta( $set, '_ss_mgr_ok', true ); $on = $ok && ! empty( $_POST['on'] );
	update_post_meta( $set, '_ss_mgr_show', $on ? '1' : 'hide' );
	$c = get_posts( array( 'post_type' => 'ss_contact', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => '_crm_set', 'meta_value' => $set, 'suppress_filters' => true ) );
	if ( $c ) ss_crm_log( (int) $c[0], 'showcase: ' . ( $on ? 'on' : 'off' ) );
	wp_send_json_success( array( 'on' => $on ) );
} );

/* ---------- edit form (all fields + history + change log) ---------- */
add_action( 'add_meta_boxes_ss_contact', function () {
	add_meta_box( 'ss_crm_box', 'Contact', function ( $post ) {
		wp_nonce_field( 'ss_crm_save', 'ss_crm_n' ); echo '<p><a href="' . esc_url( admin_url( 'admin.php?page=ss-crm' ) ) . '">← Back to the table</a></p><table class="form-table">';
		foreach ( ss_crm_fields() as $k => $lab ) {
			$v = ss_crm_get( $post->ID, $k ); echo '<tr><th><label for="crm_' . esc_attr( $k ) . '">' . esc_html( $lab ) . '</label></th><td>';
			if ( in_array( $k, array( 'type', 'status', 'consent' ), true ) ) { $opts = 'type' === $k ? ss_crm_types() : ( 'status' === $k ? ss_crm_statuses() : array( 'no' => 'No — only replies to their own request', 'yes' => 'Yes — they ticked / subscribed themselves' ) ); echo '<select id="crm_' . $k . '" name="crm[' . $k . ']">'; foreach ( $opts as $o => $ol ) echo '<option value="' . esc_attr( $o ) . '"' . selected( $v ?: array( 'type' => 'other', 'status' => 'new', 'consent' => 'no' )[ $k ], $o, false ) . '>' . esc_html( $ol ) . '</option>'; echo '</select>'; }
			elseif ( 'notes' === $k ) echo '<textarea id="crm_notes" name="crm[notes]" rows="5" class="large-text">' . esc_textarea( $v ) . '</textarea>';
			else echo '<input id="crm_' . $k . '" name="crm[' . $k . ']" value="' . esc_attr( $v ) . '" class="regular-text"' . ( 'reply_by' === $k ? ' type="date"' : '' ) . ( 'next' === $k ? ' placeholder="' . esc_attr( ss_crm_next( $post->ID ) ) . '"' : '' ) . '>';
			echo '</td></tr>';
		}
		echo '</table>';
	}, 'ss_contact', 'normal', 'high' );
	add_meta_box( 'ss_crm_hist', 'Requests (history)', function ( $post ) { $h = get_post_meta( $post->ID, '_crm_hist', true ); $h = is_array( $h ) ? array_reverse( $h ) : array(); if ( ! $h ) { echo '<p>—</p>'; return; } echo '<ul>'; foreach ( $h as $e ) echo '<li><code>' . esc_html( $e['d'] ) . '</code> <b>' . esc_html( $e['k'] ) . '</b><br>' . nl2br( esc_html( $e['t'] ) ) . '</li>'; echo '</ul>'; }, 'ss_contact', 'normal' );
	add_meta_box( 'ss_crm_logbox', 'Change log', function ( $post ) { $l = get_post_meta( $post->ID, '_crm_log', true ); $l = is_array( $l ) ? array_reverse( $l ) : array(); if ( ! $l ) { echo '<p>—</p>'; return; } echo '<ul style="max-height:260px;overflow:auto">'; foreach ( $l as $e ) echo '<li><code>' . esc_html( $e['t'] ) . '</code> ' . esc_html( $e['u'] ) . ': ' . esc_html( $e['m'] ) . '</li>'; echo '</ul>'; }, 'ss_contact', 'side' );
} );
function ss_crm_save( $id, $post ) {
	if ( ! isset( $_POST['ss_crm_n'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ss_crm_n'] ) ), 'ss_crm_save' ) || ! ss_crm_admin() || wp_is_post_revision( $id ) ) return;
	$in = isset( $_POST['crm'] ) && is_array( $_POST['crm'] ) ? wp_unslash( $_POST['crm'] ) : array(); $ch = array();
	foreach ( ss_crm_fields() as $k => $lab ) {
		if ( ! array_key_exists( $k, $in ) ) continue;
		$v = 'notes' === $k ? sanitize_textarea_field( $in[ $k ] ) : ( 'email' === $k ? sanitize_email( $in[ $k ] ) : sanitize_text_field( $in[ $k ] ) );
		if ( ( 'type' === $k && ! isset( ss_crm_types()[ $v ] ) ) || ( 'status' === $k && ! isset( ss_crm_statuses()[ $v ] ) ) || ( 'consent' === $k && ! in_array( $v, array( 'yes', 'no' ), true ) ) || ( 'reply_by' === $k && '' !== $v && ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $v ) ) ) continue;
		$old = ss_crm_get( $id, $k ); if ( $old === $v ) continue;
		ss_crm_set( $id, $k, $v ); $ch[] = in_array( $k, ss_crm_private_fields(), true ) ? $k . ' changed' : $k . ': ' . ( '' === $old ? '—' : $old ) . ' → ' . ( '' === $v ? '—' : $v );
	}
	if ( 'private' !== $post->post_status && 'trash' !== $post->post_status ) { remove_action( 'save_post_ss_contact', 'ss_crm_save', 10 ); wp_update_post( array( 'ID' => $id, 'post_status' => 'private' ) ); add_action( 'save_post_ss_contact', 'ss_crm_save', 10, 2 ); }
	if ( ! ss_crm_get( $id, 'status' ) ) ss_crm_set( $id, 'status', 'new' );
	if ( $ch ) ss_crm_log( $id, implode( '; ', $ch ) );
	ss_crm_index( $id );
}
add_action( 'save_post_ss_contact', 'ss_crm_save', 10, 2 );
add_filter( 'redirect_post_location', function ( $loc, $id ) { return 'ss_contact' === get_post_type( $id ) ? admin_url( 'admin.php?page=ss-crm&done=' . rawurlencode( 'Saved: ' . get_the_title( $id ) ) ) : $loc; }, 10, 2 );

/* ---------- import (old lists, CSV) / export ---------- */
add_action( 'admin_post_ss_crm_import', function () {
	if ( ! ss_crm_admin() || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ?? '' ) ), 'ss_crm_import' ) ) wp_die( 'No access', 403 );
	@set_time_limit( 120 ); $n = 0;
	foreach ( array( 'ss_set', 'ss_req', 'ss_lead', 'ss_chat' ) as $pt ) {
		if ( ! post_type_exists( $pt ) ) continue;
		foreach ( get_posts( array( 'post_type' => $pt, 'post_status' => array( 'private', 'publish', 'draft', 'pending' ), 'numberposts' => 1000, 'orderby' => 'date', 'order' => 'ASC', 'suppress_filters' => true ) ) as $p ) {
			$d = ss_crm_from( $p ); if ( ! $d ) continue; $d['status'] = 'replied'; /* old ones were answered by mail — re-open what needs work */
			if ( ss_crm_merge( $d, $pt . ':' . $p->ID, strtok( (string) $d['hist'], ':' ) ) ) $n++;
		}
	}
	update_option( 'ss_crm_imported', gmdate( 'Y-m-d H:i' ) . ' (' . $n . ' requests)', false );
	wp_safe_redirect( admin_url( 'admin.php?page=ss-crm&done=' . rawurlencode( 'Imported requests: ' . $n ) ) ); exit;
} );
add_action( 'admin_post_ss_crm_csvin', function () {
	if ( ! ss_crm_admin() || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ?? '' ) ), 'ss_crm_csvin' ) ) wp_die( 'No access', 403 );
	$raw = (string) wp_unslash( $_POST['csv'] ?? '' ); $def = sanitize_key( wp_unslash( $_POST['def_type'] ?? '' ) );
	$lines = array_values( array_filter( preg_split( "/\r\n|\n|\r/", $raw ), 'strlen' ) ); if ( count( $lines ) < 2 ) { wp_safe_redirect( admin_url( 'admin.php?page=ss-crm&done=' . rawurlencode( 'CSV: nothing to import' ) ) ); exit; }
	$sep = substr_count( $lines[0], ';' ) > substr_count( $lines[0], ',' ) ? ';' : ( false !== strpos( $lines[0], "\t" ) ? "\t" : ',' );
	$head = array_map( function ( $h ) { return mb_strtolower( trim( $h, " \t\"'\xEF\xBB\xBF" ) ); }, str_getcsv( $lines[0], $sep ) );
	$alias = array( 'name' => 'name', 'имя' => 'name', 'dj/artist' => 'name', 'artist' => 'name', 'category' => 'type', 'type' => 'type', 'категория' => 'type', 'genre' => 'genre', 'жанр' => 'genre', 'city' => 'geo', 'country' => 'geo', 'city / country' => 'geo', 'город/страна' => 'geo', 'link' => 'link', 'set' => 'link', 'ссылка на сет/трек' => 'link', 'instagram' => 'instagram', 'telegram' => 'telegram', 'socials' => 'socials', 'соцсети' => 'socials', 'site' => 'socials', 'email' => 'email', 'e-mail' => 'email', 'looking for' => 'looking', 'что ищет' => 'looking', 'services' => 'bought', 'products' => 'bought', 'bought' => 'bought', 'что покупал' => 'bought', 'amount' => 'amount', 'сумма' => 'amount', 'from' => 'src', 'откуда пришёл' => 'src', 'status' => 'status', 'статус' => 'status', 'consent' => 'consent', 'согласие на рассылку' => 'consent', 'notes' => 'notes', 'заметки' => 'notes', 'producer' => 'notes' );
	$tmap = array_flip( array_map( 'mb_strtolower', ss_crm_types() ) ) + array( 'client' => 'client', 'clients' => 'client', 'клиенты' => 'client', 'dj' => 'dj', 'label' => 'label', 'promo' => 'promo', 'venue' => 'venue', 'potential' => 'potential' );
	$n = 0;
	foreach ( array_slice( $lines, 1, 2000 ) as $ln ) {
		$row = str_getcsv( $ln, $sep ); $d = array( 'date' => current_time( 'mysql' ) );
		foreach ( $head as $i => $h ) { if ( ! isset( $alias[ $h ], $row[ $i ] ) ) continue; $k = $alias[ $h ]; $val = trim( (string) $row[ $i ] ); if ( '' === $val ) continue; $d[ $k ] = isset( $d[ $k ] ) && in_array( $k, array( 'bought', 'notes' ), true ) ? $d[ $k ] . '; ' . $val : $val; }
		if ( empty( $d['name'] ) && empty( $d['email'] ) ) continue;
		$d = array_map( function ( $x ) { return is_string( $x ) ? sanitize_text_field( $x ) : $x; }, $d ); if ( ! empty( $d['email'] ) ) $d['email'] = sanitize_email( $d['email'] );
		foreach ( array( 'instagram' => 'https://instagram.com/', 'telegram' => 'https://t.me/' ) as $k => $pre ) if ( ! empty( $d[ $k ] ) && ! preg_match( '#^https?://#i', $d[ $k ] ) ) $d[ $k ] = $pre . ltrim( $d[ $k ], '@' );
		$t = mb_strtolower( (string) ( $d['type'] ?? '' ) ); $d['type'] = $tmap[ $t ] ?? ( isset( ss_crm_types()[ $t ] ) ? $t : ( $def && isset( ss_crm_types()[ $def ] ) ? $def : 'other' ) );
		$s = mb_strtolower( (string) ( $d['status'] ?? '' ) ); $d['status'] = isset( ss_crm_statuses()[ $s ] ) ? $s : ( 'client' === $d['type'] ? 'done' : 'new' );
		$d['consent'] = preg_match( '/^(yes|да|1|true)$/i', (string) ( $d['consent'] ?? '' ) ) ? 'yes' : 'no';
		$d['hist'] = 'CSV import' . ( ! empty( $d['bought'] ) ? ': ' . $d['bought'] : '' );
		if ( ss_crm_merge( $d, '', 'Import' ) ) $n++;
	}
	wp_safe_redirect( admin_url( 'admin.php?page=ss-crm&done=' . rawurlencode( 'CSV rows imported: ' . $n ) ) ); exit;
} );
add_action( 'admin_post_ss_crm_csv', function () {
	if ( ! ss_crm_admin() || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ?? '' ) ), 'ss_crm_csv' ) ) wp_die( 'No access', 403 );
	$g = array_map( function ( $v ) { return is_string( $v ) ? sanitize_text_field( $v ) : ''; }, wp_unslash( $_GET ) );
	$ids = get_posts( ss_crm_query( $g, true ) );
	nocache_headers(); header( 'Content-Type: text/csv; charset=utf-8' ); header( 'Content-Disposition: attachment; filename="solid-crm-' . gmdate( 'Y-m-d' ) . '.csv"' );
	$o = fopen( 'php://output', 'w' ); fwrite( $o, "\xEF\xBB\xBF" ); fputcsv( $o, array_merge( array( 'Name', 'Date' ), array_values( ss_crm_fields() ) ) );
	foreach ( $ids as $id ) { $r = array( get_the_title( $id ), get_the_date( 'Y-m-d', $id ) ); foreach ( array_keys( ss_crm_fields() ) as $k ) $r[] = preg_replace( '/^[=+\-@]/', "'$0", 'next' === $k ? ss_crm_next( $id ) : ss_crm_get( $id, $k ) ); fputcsv( $o, $r ); }
	fclose( $o ); $u = wp_get_current_user(); $lg = get_option( 'ss_crm_exports', array() ); $lg = is_array( $lg ) ? $lg : array(); $lg[] = gmdate( 'Y-m-d H:i' ) . ' ' . $u->user_login . ' ' . count( $ids ); update_option( 'ss_crm_exports', array_slice( $lg, -50 ), false );
	exit;
} );

/* ---------- counts for the morning summary / dashboard (no names, no e-mails) ---------- */
function ss_crm_counts() {
	$c = function ( $mq, $after = '' ) { $a = array( 'post_type' => 'ss_contact', 'post_status' => array( 'private', 'publish', 'draft' ), 'numberposts' => -1, 'fields' => 'ids', 'suppress_filters' => true, 'meta_query' => $mq ); if ( $after ) $a['date_query'] = array( array( 'column' => 'post_modified_gmt', 'after' => $after ) ); return count( get_posts( $a ) ); };
	$open = array( 'key' => '_crm_status', 'value' => array( 'new', 'work' ), 'compare' => 'IN' ); $today = gmdate( 'Y-m-d' );
	$out = array( 'new_24h' => $c( array( array( 'key' => '_crm_status', 'value' => 'new' ) ), '24 hours ago' ), 'waiting' => $c( array( $open ) ), 'due_today' => $c( array( $open, array( 'key' => '_crm_reply_by', 'value' => $today, 'compare' => '<=' ), array( 'key' => '_crm_reply_by', 'value' => '', 'compare' => '!=' ) ) ), 'overdue' => $c( array( $open, array( 'key' => '_crm_reply_by', 'value' => $today, 'compare' => '<' ), array( 'key' => '_crm_reply_by', 'value' => '', 'compare' => '!=' ) ) ), 'by_type' => array() );
	foreach ( array_keys( ss_crm_types() ) as $t ) { $n = $c( array( $open, array( 'key' => '_crm_type', 'value' => $t ) ) ); if ( $n ) $out['by_type'][ $t ] = $n; }
	return $out;
}
add_action( 'rest_api_init', function () { register_rest_route( 'ss/v1', '/crm-summary', array( 'methods' => 'GET', 'permission_callback' => 'ss_crm_admin', 'callback' => 'ss_crm_counts' ) ); } );
add_action( 'wp_dashboard_setup', function () { if ( ss_crm_admin() ) wp_add_dashboard_widget( 'ss_crm_dash', 'Solid CRM', function () { $c = ss_crm_counts(); echo '<p>New (24 h): <b>' . (int) $c['new_24h'] . '</b> · To answer today: <b>' . (int) $c['due_today'] . '</b> · Overdue: <b style="color:#d63638">' . (int) $c['overdue'] . '</b></p><p><a class="button" href="' . esc_url( admin_url( 'admin.php?page=ss-crm&st=new' ) ) . '">Open Solid CRM →</a></p>'; } ); } );
