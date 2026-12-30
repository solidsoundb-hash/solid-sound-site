<?php
/**
 * Solid CRM — intake for the Analyst's lead radar (30.12.2026, owner: «потенциальные клиенты со всех мест должны попадать в CRM»,
 * «сразу сортировать и для каждой группы предложения»). tools/bots/lead-radar.js (GitHub, at night) sends public posts where people
 * ask for mixing / mastering / ghost production / templates… :
 *   POST /wp-json/ss/v1/radar   Authorization: Bearer <key>   {"items":[{uid,name,link,platform,category,looking,genre,date,source}]}
 *   → {"ok":true,"added":N,"dup":M}. Max 50 items a request. The key lives only in option ss_crm_radar_key (the owner puts the same
 *   value into GitHub Secrets as RADAR_TOKEN); no key / wrong key → 401. The route only writes; it never returns contacts.
 * Each item → a «Potential» contact: status New, group (mixing / mastering / mixmaster / remake / ghost / templates / presets /
 * music-video / feedback / other — from the robot's category or the post text), next step «reply to the post by hand», a ready reply
 * for that group (radar-replies below; the Copywriter's docs/marketing/radar-replies.md replaces the drafts), duplicates dropped by uid
 * and by link. No e-mail, no letters, nothing to Brevo — these people never gave consent.
 * Brevo: when a person later leaves their e-mail WITH consent in a site form, and the visit came from utm_campaign=radar-<group> or the
 * request text shows the group, they go to the Brevo list «CRM · <group>» (the e-mail sequence runs there). Off: ss_crm_radar_off = 1.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function ss_radar_groups() { return array( 'mixing' => 'Сведение', 'mastering' => 'Мастеринг', 'mixmaster' => 'Сведение + мастеринг', 'remake' => 'Ремейк', 'ghost' => 'Гост-продакшн', 'templates' => 'Шаблоны', 'presets' => 'Пресеты', 'music-video' => 'Музыка для видео', 'feedback' => 'Разбор трека', 'other' => 'Другое' ); }
/* the group from the text (EN keywords); the robot's own category wins when it is one of ours */
function ss_radar_group( $text, $cat = '' ) {
	$map = array( 'video' => 'music-video', 'mix' => 'mixing' );
	$cat = strtolower( trim( (string) $cat ) ); $cat = $map[ $cat ] ?? $cat;
	$t = mb_strtolower( (string) $text );
	$mix = (bool) preg_match( '~\bmix(ing|ed|er|down)?\b|\bmix engineer~', $t ); $mas = (bool) preg_match( '~\bmaster(ing|ed)?\b~', $t );
	if ( $mix && $mas ) return 'mixmaster';
	$fb = ( isset( ss_radar_groups()[ $cat ] ) && 'other' !== $cat ) ? $cat : 'other'; /* the robot's category = fallback, the text decides */
	if ( preg_match( '~ghost ?(produc|writ)|ghost-produc|produce (a|my|the) track for me~', $t ) ) return 'ghost';
	if ( preg_match( '~\bremake|recreat|re-?produce|sound ?alike|flip (this|a) track~', $t ) ) return 'remake';
	if ( preg_match( '~\btemplate|ableton project|\.als\b|project file~', $t ) ) return 'templates';
	if ( preg_match( '~\bpresets?\b|serum|vital patch|sound ?bank~', $t ) ) return 'presets';
	if ( preg_match( '~(music|track|song) for (my |a |our )?(video|youtube|reel|ad|film|game|podcast)|royalty[- ]free|background music~', $t ) ) return 'music-video';
	if ( preg_match( '~feedback|critique|rate my|thoughts on my (track|mix)~', $t ) ) return 'feedback';
	if ( $mas ) return 'mastering';
	if ( $mix ) return 'mixing';
	return $fb;
}
/* ready replies per group — DRAFTS until the Copywriter's docs/marketing/radar-replies.md (then copy those texts here).
   {name} {genre} {link} are filled in; {link} carries utm_source=radar&utm_campaign=radar-<group>. */
function ss_radar_replies() {
	return array(
		'mixing' => "Hi {name}! I'm a mixing engineer at Solid Sound — we mix {genre} tracks every week. Happy to do a free test on 30 seconds of your track so you can hear the difference before deciding: {link}",
		'mastering' => "Hi {name}! We master {genre} at Solid Sound — loud, clean and club-ready. You can get a free mastering demo of your track first and only pay if you like it: {link}",
		'mixmaster' => "Hi {name}! Mixing + mastering is exactly what we do at Solid Sound, with timed comments on every version. Start with a free demo of your track: {link}",
		'remake' => "Hi {name}! We do remakes / sound-alike productions in Ableton and deliver the full project file, so you can learn from it and edit it. Details and prices: {link}",
		'ghost' => "Hi {name}! We produce tracks to order (ghost production) — {genre} is our home turf, full rights stay with you and you get the Ableton project. Here's how it works: {link}",
		'templates' => "Hi {name}! We make Ableton templates — full projects you can open, learn from and finish (stock devices only on many of them). Have a look: {link}",
		'presets' => "Hi {name}! We have Serum presets made for {genre} — the same sounds we use in our own productions. You can find them here: {link}",
		'music-video' => "Hi {name}! We have royalty-free tracks you can use in videos, ads and games — pay once, use forever. You can listen here: {link}",
		'feedback' => "Hi {name}! Our engineer gives free, honest feedback on arrangement, mix and master — send us a link here: {link}",
		'other' => "Hi {name}! We're Solid Sound — mixing, mastering and custom production for electronic music. If it helps, here's what we do: {link}",
	);
}
function ss_radar_link( $g ) {
	$to = array( 'mixing' => '/en/studio-calculator/?s=mixing', 'mastering' => '/en/studio-calculator/?s=mastering', 'mixmaster' => '/en/services-prices/', 'remake' => '/en/services-prices/', 'ghost' => '/en/services-prices/', 'templates' => '/en/all-products/', 'presets' => '/en/all-products/', 'music-video' => '/en/all-products/', 'feedback' => '/en/free-demo-feedback/', 'other' => '/en/' );
	return add_query_arg( array( 'utm_source' => 'radar', 'utm_medium' => 'reply', 'utm_campaign' => 'radar-' . $g ), home_url( $to[ $g ] ?? '/en/' ) );
}
function ss_radar_reply( $id ) {
	$g = (string) get_post_meta( $id, '_crm_group', true ); if ( ! $g || ! get_post_meta( $id, '_crm_radar_uid', true ) ) return '';
	$r = ss_radar_replies(); $t = $r[ $g ] ?? $r['other'];
	$name = preg_replace( '~^(u/|@)~', '', (string) get_the_title( $id ) ); $name = preg_replace( '~@.*$~', '', $name );
	$genre = trim( (string) ss_crm_get( $id, 'genre' ) ) ?: 'electronic';
	return strtr( $t, array( '{name}' => $name ?: 'there', '{genre}' => $genre, '{link}' => ss_radar_link( $g ) ) );
}

/* the key: made once on the site, shown only to admins on /team/crm/ (copy it into GitHub Secrets → RADAR_TOKEN) */
function ss_radar_key() { $k = (string) get_option( 'ss_crm_radar_key' ); if ( strlen( $k ) < 20 ) { $k = wp_generate_password( 40, false ); update_option( 'ss_crm_radar_key', $k, false ); } return $k; }
function ss_radar_key_box() {
	if ( ! function_exists( 'ss_crm_admin' ) || ! ss_crm_admin() ) return '';
	return '<details class="rk" data-noi18n style="margin:0 0 12px;font-size:13px;color:var(--mut)"><summary style="cursor:pointer">Радар заявок: ' . esc_html( (string) get_option( 'ss_crm_radar_last', 'ещё ничего не приходило' ) ) . ' · ключ для робота</summary>'
		. '<p style="margin:8px 0 4px">GitHub → Settings → Secrets → Actions → <b>RADAR_TOKEN</b> = этот ключ (никому не пересылать):</p><input readonly onclick="this.select()" value="' . esc_attr( ss_radar_key() ) . '" style="width:100%;max-width:520px;font-family:monospace;background:#0f0f0f;border:1px solid #333;border-radius:8px;color:#F4EFE8;padding:8px"></details>';
}

/* ---------- the intake ---------- */
add_action( 'rest_api_init', function () {
	foreach ( array( '/radar', '/crm-lead' ) as $r ) register_rest_route( 'ss/v1', $r, array( 'methods' => 'POST', 'callback' => 'ss_radar_take', 'permission_callback' => 'ss_radar_auth' ) );
} );
function ss_radar_auth( $req ) {
	if ( get_option( 'ss_crm_off' ) || get_option( 'ss_crm_radar_off' ) ) return false;
	$key = ss_radar_key(); if ( strlen( $key ) < 20 ) return false;
	$h = (string) $req->get_header( 'authorization' );
	return (bool) preg_match( '/^Bearer\s+(\S+)$/i', $h, $m ) && hash_equals( $key, $m[1] );
}
function ss_radar_take( $req ) {
	$items = $req->get_json_params()['items'] ?? null;
	if ( ! is_array( $items ) ) return new WP_Error( 'bad', 'items[] expected', array( 'status' => 400 ) );
	if ( count( $items ) > 50 ) return new WP_Error( 'too_many', 'max 50 items', array( 'status' => 413 ) );
	$added = 0; $dup = 0; $bad = 0;
	foreach ( $items as $it ) {
		if ( ! is_array( $it ) ) { $bad++; continue; }
		$c = function ( $k, $max = 300 ) use ( $it ) { return mb_substr( sanitize_text_field( (string) ( $it[ $k ] ?? '' ) ), 0, $max ); };
		$uid = preg_replace( '/[^A-Za-z0-9_.:-]/', '', $c( 'uid', 80 ) ); $link = esc_url_raw( (string) ( $it['link'] ?? $it['url'] ?? '' ) );
		if ( ! $uid && $link ) $uid = 'url-' . md5( $link );
		if ( ! $uid || ! preg_match( '#^https?://#i', $link ) ) { $bad++; continue; }
		$seen = get_posts( array( 'post_type' => 'ss_contact', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => '_crm_radar_uid', 'meta_value' => $uid, 'suppress_filters' => true ) );
		if ( $seen ) { $dup++; continue; }
		$looking = $c( 'looking', 300 ); $grp = ss_radar_group( $looking, $c( 'category', 30 ) );
		$date = preg_match( '/^\d{4}-\d{2}-\d{2}/', $c( 'date', 20 ) ) ? substr( $c( 'date', 20 ), 0, 10 ) . ' 12:00:00' : current_time( 'mysql' );
		$src = $c( 'source', 120 ) ?: 'Radar · ' . $c( 'platform', 30 );
		$before = $added;
		$id = ss_crm_merge( array( 'type' => 'potential', 'name' => $c( 'name', 100 ) ?: ( $c( 'platform', 30 ) . ' post' ), 'socials' => $link, 'looking' => $looking, 'genre' => $c( 'genre', 60 ), 'src' => $src, 'status' => 'new', 'date' => $date,
			'hist' => 'Radar: ' . $grp . ' — ' . $looking ), 'radar:' . md5( $link ), 'Radar' );
		if ( ! $id ) { $bad++; continue; }
		if ( get_post_meta( $id, '_crm_radar_uid', true ) ) { $dup++; continue; } /* the same link came under another uid */
		update_post_meta( $id, '_crm_radar_uid', $uid ); update_post_meta( $id, '_crm_group', $grp ); update_post_meta( $id, '_crm_post', $link );
		ss_crm_set( $id, 'next', 'Ответить на пост вручную — готовый ответ в карточке' ); ss_crm_set( $id, 'reply_by', gmdate( 'Y-m-d', time() + DAY_IN_SECONDS ) );
		$added++;
	}
	if ( $added ) update_option( 'ss_crm_radar_last', gmdate( 'Y-m-d H:i' ) . ' UTC · +' . $added, false );
	return array( 'ok' => true, 'added' => $added, 'dup' => $dup, 'bad' => $bad );
}

/* ---------- Brevo: a person who came from a radar reply (or whose request shows the group) and gave consent ---------- */
add_action( 'ss_crm_merged', 'ss_radar_brevo_group', 10, 2 );
function ss_radar_brevo_group( $id, $d ) {
	if ( get_option( 'ss_crm_radar_off' ) || ! function_exists( 'ss_crmb_on' ) || ! ss_crmb_on() ) return;
	if ( 'yes' !== ss_crm_get( $id, 'consent' ) || ! is_email( ss_crm_get( $id, 'email' ) ) || get_post_meta( $id, '_crm_radar_uid', true ) ) return;
	$page = (string) ( $d['page'] ?? '' ) . ' ' . ( isset( $_POST['ss_land'] ) ? sanitize_text_field( wp_unslash( $_POST['ss_land'] ) ) : '' ); $g = ''; /* lead-source.php puts the landing URL (with utm) into the forms */
	if ( preg_match( '~utm_campaign=radar-([a-z-]+)~', $page . ' ' . ( $d['src'] ?? '' ), $m ) && isset( ss_radar_groups()[ $m[1] ] ) ) $g = $m[1];
	if ( ! $g ) { $x = ss_radar_group( ( $d['looking'] ?? '' ) . ' ' . ( $d['hist'] ?? '' ) ); if ( 'other' !== $x ) $g = $x; }
	if ( ! $g || get_post_meta( $id, '_crm_brevo_grp', true ) === $g ) return;
	update_post_meta( $id, '_crm_group', get_post_meta( $id, '_crm_group', true ) ?: $g );
	$GLOBALS['ss_radar_bq'][ $id ] = $g; /* talk to Brevo after the page is sent */
	if ( empty( $GLOBALS['ss_radar_bsd'] ) ) { $GLOBALS['ss_radar_bsd'] = 1; register_shutdown_function( function () {
		if ( function_exists( 'fastcgi_finish_request' ) ) @fastcgi_finish_request();
		foreach ( (array) ( $GLOBALS['ss_radar_bq'] ?? array() ) as $cid => $grp ) {
			$list = ss_radar_brevo_list( $grp ); $email = strtolower( ss_crm_get( $cid, 'email' ) ); if ( ! $list || ! $email ) continue;
			$g = ss_brevo_api( 'GET', 'contacts/' . rawurlencode( $email ) ); if ( 200 === $g['code'] && ! empty( $g['body']['emailBlacklisted'] ) ) continue; /* unsubscribed: never re-add */
			$r = ss_brevo_api( 'POST', 'contacts', array( 'email' => $email, 'listIds' => array( $list ), 'updateEnabled' => true ) );
			if ( $r['code'] >= 200 && $r['code'] < 300 ) { update_post_meta( $cid, '_crm_brevo_grp', $grp ); update_post_meta( $cid, '_crm_brevo', 'in' ); ss_crm_log( $cid, 'Brevo: list «CRM · ' . $grp . '»' ); }
		}
	} ); }
}
function ss_radar_brevo_list( $g ) {
	$map = (array) get_option( 'ss_crmb_grp_lists', array() ); if ( ! empty( $map[ $g ] ) ) return (int) $map[ $g ];
	$fid = (int) get_option( 'ss_crmb_folder', 0 );
	if ( ! $fid && function_exists( 'ss_brevo_free_list' ) && ( $fl = ss_brevo_free_list() ) ) { $r = ss_brevo_api( 'GET', 'contacts/lists/' . (int) $fl ); $fid = (int) ( $r['body']['folderId'] ?? 0 ); if ( $fid ) update_option( 'ss_crmb_folder', $fid, false ); }
	if ( ! $fid ) return 0;
	$r = ss_brevo_api( 'POST', 'contacts/lists', array( 'name' => 'CRM · ' . $g, 'folderId' => $fid ) ); $lid = (int) ( $r['body']['id'] ?? 0 );
	if ( $lid ) { $map[ $g ] = $lid; update_option( 'ss_crmb_grp_lists', $map, false ); }
	return $lid;
}

/* ---------- 30.12 «закрой дыры»: two site channels that did not reach the CRM ---------- */
/* 1) the FREE zone sign-up (/en/free/, ss_free_join writes user meta ss_free_optin; the form requires the consent tick) */
add_action( 'added_user_meta', 'ss_crm_free_optin', 10, 4 );
add_action( 'updated_user_meta', 'ss_crm_free_optin', 10, 4 );
function ss_crm_free_optin( $mid, $uid, $key, $val ) {
	if ( 'ss_free_optin' !== $key || get_option( 'ss_crm_off' ) || ! function_exists( 'ss_crm_merge' ) ) return;
	$u = get_userdata( $uid ); if ( ! $u || ! is_email( $u->user_email ) ) return;
	$page = isset( $_POST['page'] ) ? esc_url_raw( wp_unslash( $_POST['page'] ) ) : '';
	ss_crm_merge( array( 'type' => 'potential', 'name' => $u->display_name ?: $u->user_email, 'email' => $u->user_email, 'consent' => 'yes', 'looking' => 'Free zone: ' . (string) get_user_meta( $uid, 'ss_who', true ), 'src' => (string) wp_parse_url( $page, PHP_URL_PATH ) ?: '/free/', 'utm' => function_exists( 'ss_crm_utm' ) ? ss_crm_utm( $page ) : '', 'page' => $page, 'status' => 'new', 'date' => current_time( 'mysql' ), 'hist' => 'Free zone sign-up (newsletter consent)' ), 'free-optin:' . $uid . ':' . substr( (string) $val, 0, 10 ), 'Free zone' );
}
/* 2) a free product sent by e-mail (free-demo.php, «get it free» on a product) */
add_action( 'ss_fd_requested', function ( $uid, $pid, $email ) {
	if ( get_option( 'ss_crm_off' ) || ! function_exists( 'ss_crm_merge' ) || ! is_email( $email ) ) return;
	$land = isset( $_POST['ss_land'] ) ? esc_url_raw( wp_unslash( $_POST['ss_land'] ) ) : '';
	ss_crm_merge( array( 'type' => 'potential', 'name' => $email, 'email' => $email, 'consent' => ! empty( $_POST['consent'] ) ? 'yes' : '', 'looking' => 'Free download: ' . get_the_title( $pid ), 'src' => (string) wp_parse_url( (string) get_permalink( $pid ), PHP_URL_PATH ), 'utm' => function_exists( 'ss_crm_utm' ) ? ss_crm_utm( $land ) : '', 'page' => $land, 'status' => 'new', 'date' => current_time( 'mysql' ), 'hist' => 'Free download: ' . get_the_title( $pid ) ), 'free-dl:' . md5( strtolower( $email ) . '|' . $pid ), 'Free download' );
}, 10, 3 );
