<?php
/**
 * (16.12.2026 owner via «Задачи»: «создадим страницу на сайте для таких менеджеров, я им просто эту страницу буду скидывать,
 * распределено по жанрам») A closed showcase of Get heard artists for club / festival managers and bookers.
 *  - /artists-for-managers/ (+ /en/…): noindex (meta + header), not in menus or sitemaps, never page-cached.
 *  - 29.12 owner: «никаких галочек и отметок — артист должен автоматом попадать». Every submission where the artist ticked
 *    «show my set to partner managers» (_ss_mgr_ok) and left a set link is shown automatically; _ss_mgr_show = 'hide' hides one (rare).
 *  - Card: name, photo (featured image), genre, BPM, country, 2–3 lines, set player. The player loads only when a person
 *    presses ▶ (SoundCloud / YouTube / Mixcloud embed, else the link opens in a new tab). Genre filter: JS on the page.
 *  - No artist contacts (owner: «контакты артистов через меня»): «Request this artist» → name, contact, message →
 *    Telegram + e-mail to the owner, stored on the submission (_ss_mgr_reqs). ?m=<name> in the link the owner sends
 *    is kept with the request, so he sees which manager asked.
 * Off: option ss_mgr_off = 1 (the page is a normal 404).
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function ss_mgr_route() {
	$p = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/' );
	return (bool) preg_match( '#^(en/)?artists-for-managers$#', $p );
}
function ss_mgr_tag() { return isset( $_GET['m'] ) ? mb_substr( preg_replace( '/[^\p{L}\p{N} ._@-]+/u', '', wp_unslash( (string) $_GET['m'] ) ), 0, 40 ) : ''; }

/* ---------- WP admin: photo, the switch and the card fields on each submission ---------- */
add_action( 'init', function () { add_post_type_support( 'ss_set', 'thumbnail' ); }, 20 );
add_action( 'add_meta_boxes_ss_set', function () {
	add_meta_box( 'ss_mgr', 'Managers page', function ( $post ) {
		$ok = (bool) get_post_meta( $post->ID, '_ss_mgr_ok', true );
		$v = function ( $k ) use ( $post ) { return (string) get_post_meta( $post->ID, $k, true ); };
		wp_nonce_field( 'ss_mgr_box', 'ss_mgr_nonce' );
		echo '<p>' . ( $ok ? '✅ The artist agreed to be shown to managers.' : '⛔ The artist did not agree — this submission cannot be shown.' ) . '</p>';
		echo '<p><label><input type="checkbox" name="ss_mgr_show" value="1"' . checked( 'hide' !== $v( '_ss_mgr_show' ), true, false ) . disabled( ! $ok, true, false ) . '> <b>Show on managers page</b></label></p>';
		echo '<p><label>BPM<br><input type="number" name="ss_mgr_bpm" min="60" max="200" value="' . esc_attr( $v( '_ss_bpm' ) ) . '" style="width:90px"></label></p>';
		echo '<p><label>Country<br><input type="text" name="ss_mgr_country" maxlength="60" value="' . esc_attr( $v( '_ss_country' ) ?: $v( '_ss_city' ) ) . '" style="width:100%"></label></p>';
		echo '<p><label>About (2–3 lines, English)<br><textarea name="ss_mgr_about" rows="3" maxlength="300" style="width:100%">' . esc_textarea( $v( '_ss_about' ) ) . '</textarea></label></p>';
		echo '<p class="description">Photo = «Featured image» of this submission. Page: <a href="' . esc_url( home_url( '/en/artists-for-managers/' ) ) . '" target="_blank" rel="noopener">/en/artists-for-managers/</a></p>';
		$reqs = (array) get_post_meta( $post->ID, '_ss_mgr_reqs', true );
		if ( array_filter( $reqs ) ) { echo '<p><b>Requests from managers</b></p><ul>'; foreach ( array_reverse( array_filter( $reqs ) ) as $r ) echo '<li>' . esc_html( ( $r['at'] ?? '' ) . ' · ' . ( $r['name'] ?? '' ) . ' · ' . ( $r['contact'] ?? '' ) . ( ! empty( $r['m'] ) ? ' · link: ' . $r['m'] : '' ) ) . '</li>'; echo '</ul>'; }
	}, 'ss_set', 'side' );
} );
add_action( 'save_post_ss_set', function ( $id ) {
	if ( ! isset( $_POST['ss_mgr_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['ss_mgr_nonce'] ), 'ss_mgr_box' ) || ! current_user_can( 'edit_post', $id ) ) return;
	$ok = (bool) get_post_meta( $id, '_ss_mgr_ok', true );
	update_post_meta( $id, '_ss_mgr_show', ! empty( $_POST['ss_mgr_show'] ) ? '1' : 'hide' );
	$bpm = (int) ( $_POST['ss_mgr_bpm'] ?? 0 );
	update_post_meta( $id, '_ss_bpm', $bpm >= 60 && $bpm <= 200 ? (string) $bpm : '' );
	update_post_meta( $id, '_ss_country', mb_substr( sanitize_text_field( wp_unslash( $_POST['ss_mgr_country'] ?? '' ) ), 0, 60 ) );
	update_post_meta( $id, '_ss_about', mb_substr( sanitize_textarea_field( wp_unslash( $_POST['ss_mgr_about'] ?? '' ) ), 0, 300 ) );
} );
add_filter( 'manage_ss_set_posts_columns', function ( $c ) { $c['ss_mgr'] = 'Managers'; return $c; }, 20 );
add_action( 'manage_ss_set_posts_custom_column', function ( $col, $id ) {
	if ( 'ss_mgr' !== $col ) return;
	echo ss_mgr_shown( $id ) ? '✅ shown' : ( get_post_meta( $id, '_ss_mgr_ok', true ) ? 'agreed' : '—' );
	$n = count( array_filter( (array) get_post_meta( $id, '_ss_mgr_reqs', true ) ) ); if ( $n ) echo ' · ' . (int) $n . ' req.';
}, 10, 2 );

/* ---------- the artists to show ---------- */
function ss_mgr_shown( $id ) { return get_post_meta( $id, '_ss_mgr_ok', true ) && 'hide' !== get_post_meta( $id, '_ss_mgr_show', true ) && '' !== (string) get_post_meta( $id, '_ss_link', true ); }
function ss_mgr_artists() {
	$q = get_posts( array( 'post_type' => 'ss_set', 'post_status' => array( 'private', 'publish' ), 'numberposts' => 60, 'orderby' => 'date', 'order' => 'DESC',
		'meta_query' => array( array( 'key' => '_ss_mgr_ok', 'value' => '1' ), array( 'relation' => 'OR', array( 'key' => '_ss_mgr_show', 'compare' => 'NOT EXISTS' ), array( 'key' => '_ss_mgr_show', 'value' => 'hide', 'compare' => '!=' ) ), array( 'key' => '_ss_link', 'value' => '', 'compare' => '!=' ) ) ) );
	$out = array();
	foreach ( $q as $p ) {
		$m = function ( $k ) use ( $p ) { return (string) get_post_meta( $p->ID, $k, true ); };
		$about = $m( '_ss_about' ) ?: wp_trim_words( $p->post_content, 40, '…' );
		$out[] = array( 'id' => $p->ID, 'name' => $p->post_title, 'genre' => $m( '_ss_genre' ), 'bpm' => $m( '_ss_bpm' ), 'country' => $m( '_ss_country' ) ?: $m( '_ss_city' ),
			'about' => $about, 'link' => $m( '_ss_link' ), 'img' => get_the_post_thumbnail_url( $p->ID, 'medium' ) );
	}
	return $out;
}
/* a set link → an embed URL (loaded only on ▶), or '' = open the link */
function ss_mgr_embed( $u ) {
	if ( preg_match( '#^https?://(www\.|m\.)?soundcloud\.com/#i', $u ) ) return 'https://w.soundcloud.com/player/?url=' . rawurlencode( $u ) . '&color=%23f59e0b&auto_play=true&visual=false&show_comments=false';
	if ( preg_match( '#(?:youtube\.com/watch\?(?:.*&)?v=|youtu\.be/|youtube\.com/live/)([\w-]{11})#i', $u, $mm ) ) return 'https://www.youtube-nocookie.com/embed/' . $mm[1] . '?autoplay=1';
	if ( preg_match( '~^https?://(www\.)?mixcloud\.com(/[^?#]+)~i', $u, $mm ) ) return 'https://player-widget.mixcloud.com/widget/iframe/?hide_cover=1&autoplay=1&feed=' . rawurlencode( $mm[2] );
	return '';
}

/* ---------- a manager asks for an artist ---------- */
add_action( 'admin_post_nopriv_ss_mgr_req', 'ss_mgr_req' );
add_action( 'admin_post_ss_mgr_req', 'ss_mgr_req' );
function ss_mgr_req() {
	$aid = absint( $_POST['aid'] ?? 0 );
	$tag = isset( $_POST['m'] ) ? mb_substr( preg_replace( '/[^\p{L}\p{N} ._@-]+/u', '', wp_unslash( (string) $_POST['m'] ) ), 0, 40 ) : '';
	$back = add_query_arg( array_filter( array( 'm' => $tag ) ), home_url( '/en/artists-for-managers/' ) );
	$go = function ( $k ) use ( $back, $aid ) { wp_safe_redirect( add_query_arg( $k, '1', $back ) . ( $aid ? '#a' . $aid : '' ) ); exit; };
	if ( get_option( 'ss_mgr_off' ) ) $go( 'err' );
	if ( ! empty( $_POST['website'] ) || (int) ( $_POST['el'] ?? 99 ) < 3 ) $go( 'sent' ); /* bots: honeypot / faster than a human */
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$rk = 'ss_mgr_rl_' . md5( $ip );
	if ( (int) get_transient( $rk ) >= 6 ) $go( 'err' );
	$p = get_post( $aid );
	if ( ! $p || 'ss_set' !== $p->post_type || ! ss_mgr_shown( $aid ) || ( function_exists( 'ss_mgr_has_access' ) && ! ss_mgr_has_access() ) ) $go( 'err' );
	$name    = mb_substr( sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) ), 0, 80 );
	$contact = mb_substr( sanitize_text_field( wp_unslash( $_POST['contact'] ?? '' ) ), 0, 120 );
	$msg     = mb_substr( sanitize_textarea_field( wp_unslash( $_POST['msg'] ?? '' ) ), 0, 1000 );
	if ( '' === $name || '' === $contact ) $go( 'err' );
	set_transient( $rk, (int) get_transient( $rk ) + 1, HOUR_IN_SECONDS );
	$r = (array) get_post_meta( $aid, '_ss_mgr_reqs', true ); $r = array_values( array_filter( $r ) );
	$r[] = array( 'at' => current_time( 'Y-m-d H:i' ), 'name' => $name, 'contact' => $contact, 'msg' => $msg, 'm' => $tag );
	update_post_meta( $aid, '_ss_mgr_reqs', array_slice( $r, -50 ) );
	$txt = "🎟 Manager request — {$p->post_title}\n\nFrom: {$name}\nContact: {$contact}\n" . ( $tag ? "Link: ?m={$tag}\n" : "Link: (no ?m= label)\n" )
		. ( $msg ? "\n{$msg}\n" : '' ) . "\nArtist set: " . get_post_meta( $aid, '_ss_link', true ) . "\nSubmission: " . admin_url( 'post.php?post=' . $aid . '&action=edit' );
	if ( function_exists( 'ss_tg_send' ) ) ss_tg_send( $txt );
	wp_mail( get_option( 'admin_email' ), 'Manager request: ' . $p->post_title . ( $tag ? ' (' . $tag . ')' : '' ), $txt );
	$go( 'sent' );
}

/* ---------- the page ---------- */
add_action( 'template_redirect', function () {
	if ( ! ss_mgr_route() || get_option( 'ss_mgr_off' ) ) return;
	if ( ! defined( 'DONOTCACHEPAGE' ) ) define( 'DONOTCACHEPAGE', true ); /* page cache off: the ?m= label and fresh cards */
	global $wp_query; $wp_query->is_404 = false; status_header( 200 );
	header( 'X-Robots-Tag: noindex, nofollow, noarchive', true );
	nocache_headers();
	add_filter( 'pre_get_document_title', function () { return 'Artists for managers & bookers | Solid Sound'; } );
	add_filter( 'wpseo_robots', function () { return 'noindex, nofollow'; } );
	add_filter( 'wp_robots', function () { return array( 'noindex' => true, 'nofollow' => true, 'noarchive' => true ); }, 99 );
	add_action( 'wp_head', function () { echo '<style>' . ss_mgr_css() . '</style>'; }, 1 );
	get_header();
	echo '<main id="page-content" class="l-main"><section class="l-section"><div class="l-section-h">' . ss_mgr_html() . '</div></section></main>';
	get_footer();
	exit;
}, 1 );

function ss_mgr_css() {
	return '.ssmg{max-width:1100px;margin:0 auto;padding:8px 0 40px;color:#E2E8F0;font-family:Roboto,system-ui,sans-serif}'
		. '.ssmg h1{font-size:30px;line-height:1.2;margin:0 0 8px;color:#fff}.ssmg .lead{color:#94A3B8;margin:0 0 18px;max-width:760px}'
		. '.ssmg .gf{display:flex;flex-wrap:wrap;gap:8px;margin:0 0 18px}.ssmg .gf button{min-height:38px;padding:0 14px;border-radius:10px;border:1px solid rgba(255,255,255,.14);background:rgba(255,255,255,.03);color:#CBD5E1;font:500 14px Roboto,sans-serif;cursor:pointer}'
		. '.ssmg .gf button.on{border-color:#F59E0B;background:rgba(245,158,11,.12);color:#fff}'
		. '.ssmg .gr{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:16px}'
		. '.ssmg .ca{background:#131B2E;border:1px solid rgba(255,255,255,.08);border-radius:14px;padding:14px;display:flex;flex-direction:column;gap:10px}'
		. '.ssmg .hd{display:flex;gap:12px;align-items:center}.ssmg .ph{width:64px;height:64px;border-radius:50%;object-fit:cover;background:#0B1220;flex:none;display:flex;align-items:center;justify-content:center;font:700 24px "Exo 2",sans-serif;color:#F59E0B}'
		. '.ssmg .nm{font:700 18px "Exo 2",sans-serif;color:#fff;margin:0}.ssmg .mt{font-size:13px;color:#94A3B8}'
		. '.ssmg .ab{font-size:14px;line-height:1.5;color:#CBD5E1;margin:0;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden}'
		. '.ssmg .pl{position:relative;border-radius:10px;background:#0B1220;min-height:46px;display:flex;align-items:center}'
		. '.ssmg .pl button,.ssmg .pl a{display:flex;align-items:center;gap:10px;width:100%;min-height:46px;padding:0 12px;border:0;background:none;color:#E2E8F0;font:600 14px Roboto,sans-serif;cursor:pointer;text-decoration:none}'
		. '.ssmg .pl i{width:30px;height:30px;border-radius:50%;background:#F59E0B;flex:none;position:relative}.ssmg .pl i:after{content:"";position:absolute;left:11px;top:8px;border-left:11px solid #111;border-top:7px solid transparent;border-bottom:7px solid transparent}'
		. '.ssmg .pl iframe{width:100%;height:166px;border:0;border-radius:10px}'
		. '.ssmg .rq{min-height:44px;border-radius:10px;border:0;background:#F59E0B;color:#111;font:800 15px Roboto,sans-serif;cursor:pointer}'
		. '.ssmg .no{color:#94A3B8;padding:30px 0}.ssmg .msg{padding:10px 14px;border-radius:10px;margin:0 0 14px}.ssmg .msg.ok{background:rgba(52,211,153,.12);color:#6EE7B7}.ssmg .msg.er{background:rgba(239,68,68,.12);color:#FCA5A5}'
		. '.ssmg .md{position:fixed;inset:0;z-index:99990;background:rgba(0,0,0,.6);display:flex;align-items:center;justify-content:center;padding:12px}.ssmg .md[hidden]{display:none}'
		. '.ssmg .md form{background:#131B2E;border:1px solid rgba(255,255,255,.1);border-radius:14px;padding:18px;width:min(460px,100%);display:flex;flex-direction:column;gap:10px}'
		. '.ssmg .md h2{margin:0;font-size:20px;color:#fff}.ssmg .md input,.ssmg .md textarea{font-family:inherit;width:100%;box-sizing:border-box;background:#0B1220;border:1px solid rgba(255,255,255,.14);border-radius:9px;color:#fff;padding:10px;font-size:15px}'
		. '.ssmg .md .hp{position:absolute;left:-9999px}.ssmg .md .x{align-self:flex-end;background:none;border:0;color:#94A3B8;font-size:22px;cursor:pointer;margin:-8px -6px -6px 0}'
		. '@media(max-width:600px){.ssmg h1{font-size:24px}.ssmg .gr{grid-template-columns:1fr;gap:12px}.ssmg .ph{width:52px;height:52px}}'
		. 'html.ss-lite .ssmg *{transition:none!important;box-shadow:none!important}'
		/* 29.12 access screen */
		. '.ssmg-gate{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.05fr);gap:28px;align-items:start;padding-top:20px}'
		. '.ssmg-gate .kk{display:inline-block;font:700 12px Roboto,sans-serif;letter-spacing:.08em;text-transform:uppercase;color:#F59E0B;background:rgba(245,158,11,.12);border-radius:999px;padding:5px 10px;margin:0 0 12px}'
		. '.ssmg-gate h1{font-size:34px}.ssmg-gate .pt{list-style:none;margin:0;padding:0;display:grid;gap:10px}.ssmg-gate .pt li{position:relative;padding-left:28px;color:#CBD5E1}'
		. '.ssmg-gate .pt li:before{content:"";position:absolute;left:0;top:3px;width:18px;height:18px;border-radius:50%;background:rgba(245,158,11,.15)}.ssmg-gate .pt li:after{content:"";position:absolute;left:6px;top:7px;width:6px;height:9px;border:solid #F59E0B;border-width:0 2px 2px 0;transform:rotate(45deg)}'
		. '.ssmg .jf{background:#131B2E;border:1px solid rgba(255,255,255,.1);border-radius:16px;padding:20px;display:flex;flex-direction:column;gap:10px}.ssmg .jf h2{margin:0 0 4px;font:700 22px "Exo 2",sans-serif;color:#fff}'
		. '.ssmg .jf .ea{align-self:flex-start;font:700 12px Roboto,sans-serif;letter-spacing:.06em;text-transform:uppercase;color:#111;background:#F59E0B;border-radius:999px;padding:5px 11px}'
		. '.ssmg .jf .r2{display:grid;grid-template-columns:1fr 1fr;gap:10px}.ssmg .jf input,.ssmg .jf textarea,.ssmg .jf select{font-family:inherit;width:100%;box-sizing:border-box;background:#0B1220;border:1px solid rgba(255,255,255,.14);border-radius:10px;color:#fff;padding:11px 12px;font-size:15px;min-height:44px;margin:0}'
		. '.ssmg .jf input:not([type=checkbox]),.ssmg .jf select{height:46px!important;line-height:1.2!important;padding-top:0!important;padding-bottom:0!important}.ssmg .jf textarea{height:72px!important;min-height:0!important}'
		. '.ssmg .jf input:focus,.ssmg .jf textarea:focus,.ssmg .jf select:focus{outline:2px solid #F59E0B;outline-offset:1px}.ssmg .jf .ck{display:flex;gap:10px;align-items:flex-start;font-size:13.5px;color:#CBD5E1;cursor:pointer}'
		. '.ssmg .jf .ck input{flex:none;width:20px;min-height:0;height:20px;margin:1px 0 0;accent-color:#F59E0B}.ssmg .jf .ck a{color:#F59E0B}.ssmg .jf .hp{position:absolute;left:-9999px}.ssmg .jf .sm{margin:0;font-size:12.5px;color:#94A3B8}'
		. '@media(max-width:860px){.ssmg-gate{grid-template-columns:1fr;gap:18px;padding-top:8px}.ssmg-gate h1{font-size:26px}}@media(max-width:480px){.ssmg .jf .r2{grid-template-columns:1fr}.ssmg .jf{padding:16px}}';
}
function ss_mgr_html() {
	$a = ss_mgr_artists(); $tag = ss_mgr_tag();
	if ( ! ss_mgr_has_access() ) return ss_mgr_gate_html( count( $a ) ); /* 29.12: the artists are not in the HTML for guests */
	$o = '<div class="ssmg"><h1>Artists for managers &amp; bookers</h1>'
		. '<p class="lead">DJs and producers our sound engineer listened to and recommends. Press ▶ to hear a set. To book an artist, press «Request this artist» — we introduce you personally.</p>';
	if ( isset( $_GET['joined'] ) ) $o .= '<div class="msg ok" role="status"><b>Welcome!</b> Your access is open. We also sent you a personal link for your other devices.</div>';
	if ( isset( $_GET['sent'] ) ) $o .= '<div class="msg ok" role="status"><b>Thank you!</b> We got your request and will get back to you soon.</div>';
	if ( isset( $_GET['err'] ) ) $o .= '<div class="msg er" role="alert">Something went wrong — please try again or write to info@solid-sound.net.</div>';
	if ( ! $a ) return $o . '<p class="no">New artists are coming soon.</p></div>';
	$genres = array(); foreach ( $a as $x ) if ( $x['genre'] ) $genres[ strtolower( $x['genre'] ) ] = $x['genre'];
	if ( count( $genres ) > 1 ) { $o .= '<div class="gf" role="group" aria-label="Genre"><button type="button" class="on" data-g="">All</button>'; foreach ( $genres as $k => $g ) $o .= '<button type="button" data-g="' . esc_attr( $k ) . '">' . esc_html( $g ) . '</button>'; $o .= '</div>'; }
	$o .= '<div class="gr">';
	foreach ( $a as $x ) {
		$meta = implode( ' · ', array_filter( array( $x['genre'], $x['bpm'] ? $x['bpm'] . ' BPM' : '', $x['country'] ) ) );
		$emb = ss_mgr_embed( $x['link'] );
		$o .= '<article class="ca" id="a' . (int) $x['id'] . '" data-g="' . esc_attr( strtolower( $x['genre'] ) ) . '"><div class="hd">'
			. ( $x['img'] ? '<img class="ph" src="' . esc_url( $x['img'] ) . '" alt="" loading="lazy" decoding="async" width="64" height="64">' : '<span class="ph" aria-hidden="true">' . esc_html( mb_strtoupper( mb_substr( $x['name'], 0, 1 ) ) ) . '</span>' )
			. '<div><p class="nm">' . esc_html( $x['name'] ) . '</p><div class="mt">' . esc_html( $meta ) . '</div></div></div>'
			. ( $x['about'] ? '<p class="ab">' . esc_html( $x['about'] ) . '</p>' : '' )
			. '<div class="pl">' . ( $emb ? '<button type="button" data-e="' . esc_attr( $emb ) . '"><i></i>Listen to the set</button>' : '<a href="' . esc_url( $x['link'] ) . '" target="_blank" rel="noopener nofollow"><i></i>Listen to the set ↗</a>' ) . '</div>'
			. '<button type="button" class="rq" data-a="' . (int) $x['id'] . '" data-n="' . esc_attr( $x['name'] ) . '">Request this artist</button></article>';
	}
	$o .= '</div><div class="md" id="ssmg-md" hidden role="dialog" aria-modal="true" aria-labelledby="ssmg-t"><form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">'
		. '<button type="button" class="x" aria-label="Close">×</button><h2 id="ssmg-t">Request</h2>'
		. '<input type="hidden" name="action" value="ss_mgr_req"><input type="hidden" name="aid" value=""><input type="hidden" name="el" value="0"><input type="hidden" name="m" value="' . esc_attr( $tag ) . '">'
		. '<div class="hp" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>'
		. '<input type="text" name="name" required maxlength="80" placeholder="Your name and venue / agency" autocomplete="name">'
		. '<input type="text" name="contact" required maxlength="120" placeholder="E-mail, phone or Instagram">'
		. '<textarea name="msg" rows="3" maxlength="1000" placeholder="Date, city, set length… (optional)"></textarea>'
		. '<button type="submit" class="rq">Send request</button></form></div></div>';
	$o .= '<script>(function(){var r=document.querySelector(".ssmg");if(!r)return;var md=document.getElementById("ssmg-md"),f=md&&md.querySelector("form"),t0=0;'
		. 'r.addEventListener("click",function(e){var b=e.target.closest("button");if(!b)return;'
		. 'if(b.dataset.e){var fr=document.createElement("iframe");fr.src=b.dataset.e;fr.allow="autoplay; encrypted-media";fr.title="Set";b.parentNode.replaceChild(fr,b);return}'
		. 'if(b.dataset.g!==undefined&&b.parentNode.classList.contains("gf")){[].forEach.call(b.parentNode.children,function(x){x.classList.toggle("on",x===b)});[].forEach.call(r.querySelectorAll(".ca"),function(c){c.hidden=!!b.dataset.g&&c.dataset.g!==b.dataset.g});return}'
		. 'if(b.dataset.a){f.aid.value=b.dataset.a;document.getElementById("ssmg-t").textContent="Request: "+b.dataset.n;md.hidden=false;t0=Date.now();f.elements["name"].focus();return}'
		. 'if(b.classList.contains("x"))md.hidden=true});'
		. 'md.addEventListener("click",function(e){if(e.target===md)md.hidden=true});document.addEventListener("keydown",function(e){if(e.key==="Escape")md.hidden=true});'
		. 'f.addEventListener("submit",function(){f.el.value=Math.round((Date.now()-t0)/1000)})})();</script>';
	return $o;
}

/* ---------- 29.12 owner: «делаем всё открыто, но страница закрытая — только через подписку» ----------
 * Access form for managers (free; no payment): name, company, e-mail, phone, socials, city/country, venues / festivals, role,
 * privacy consent (required) + newsletter consent (optional). Access right away: a cookie for a year + an access link by e-mail
 * for other devices. Each manager → Solid CRM, «Clubs / festivals», source «Managers access», status New. In the CRM an admin can
 * close one manager's access («Close access» → _crm_acc = off). Guests without access see only the access screen — the artists
 * are not in the HTML. The page stays noindex and uncached (see template_redirect above). Off: option ss_mgr_gate_off = 1. */
function ss_mgr_acc_ok( $raw ) {
	if ( ! preg_match( '/^(\d+)\.([A-Za-z0-9]{20,64})$/', (string) $raw, $m ) ) return 0;
	$id = (int) $m[1]; if ( 'ss_contact' !== get_post_type( $id ) || 'off' === get_post_meta( $id, '_crm_acc', true ) ) return 0;
	$h = (string) get_post_meta( $id, '_crm_acc_tok', true );
	return ( $h && hash_equals( $h, hash( 'sha256', $m[2] ) ) ) ? $id : 0;
}
function ss_mgr_has_access() {
	if ( get_option( 'ss_mgr_gate_off' ) || current_user_can( 'manage_options' ) ) return true;
	return (bool) ss_mgr_acc_ok( isset( $_COOKIE['ss_mgr_acc'] ) ? sanitize_text_field( wp_unslash( $_COOKIE['ss_mgr_acc'] ) ) : '' );
}
function ss_mgr_set_cookie( $v ) { setcookie( 'ss_mgr_acc', $v, array( 'expires' => time() + YEAR_IN_SECONDS, 'path' => '/', 'secure' => is_ssl(), 'httponly' => true, 'samesite' => 'Lax' ) ); }
/* the access link from the e-mail: /en/artists-for-managers/?acc=<id>.<token> → cookie → clean address */
add_action( 'template_redirect', function () {
	if ( ! ss_mgr_route() || empty( $_GET['acc'] ) ) return;
	$raw = sanitize_text_field( wp_unslash( $_GET['acc'] ) );
	if ( ss_mgr_acc_ok( $raw ) ) ss_mgr_set_cookie( $raw );
	nocache_headers(); wp_safe_redirect( remove_query_arg( 'acc' ) ); exit;
}, 0 );
add_action( 'admin_post_nopriv_ss_mgr_join', 'ss_mgr_join' );
add_action( 'admin_post_ss_mgr_join', 'ss_mgr_join' );
function ss_mgr_join() {
	$tag = isset( $_POST['m'] ) ? mb_substr( preg_replace( '/[^\p{L}\p{N} ._@-]+/u', '', wp_unslash( (string) $_POST['m'] ) ), 0, 40 ) : '';
	$back = add_query_arg( array_filter( array( 'm' => $tag ) ), home_url( '/en/artists-for-managers/' ) );
	$go = function ( $k ) use ( $back ) { wp_safe_redirect( add_query_arg( $k, '1', $back ) . '#ssmg-join' ); exit; };
	if ( ! empty( $_POST['website'] ) || (int) ( $_POST['el'] ?? 99 ) < 4 ) $go( 'joined' ); /* bots: honeypot / faster than a human */
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$rk = 'ss_mgr_jl_' . md5( $ip ); if ( (int) get_transient( $rk ) >= 5 ) $go( 'jerr' );
	$f = function ( $n, $max = 160 ) { return isset( $_POST[ $n ] ) ? mb_substr( trim( sanitize_text_field( wp_unslash( $_POST[ $n ] ) ) ), 0, $max ) : ''; };
	$d = array( 'name' => $f( 'name', 80 ), 'company' => $f( 'company', 120 ), 'email' => sanitize_email( wp_unslash( $_POST['email'] ?? '' ) ), 'phone' => $f( 'phone', 40 ),
		'social' => $f( 'social', 200 ), 'geo' => $f( 'geo', 100 ), 'venues' => mb_substr( sanitize_textarea_field( wp_unslash( $_POST['venues'] ?? '' ) ), 0, 600 ), 'role' => $f( 'role', 40 ) );
	$roles = array( 'Booker', 'Promoter', 'Club manager', 'Festival', 'Agency', 'Other' );
	if ( in_array( '', $d, true ) || ! is_email( $d['email'] ) || ! in_array( $d['role'], $roles, true ) || empty( $_POST['privacy'] ) ) $go( 'jerr' );
	if ( function_exists( 'ss_fg_junk' ) && ( ss_fg_junk( $d['name'] ) || ss_fg_junk( $d['company'] ) ) ) $go( 'joined' );
	set_transient( $rk, (int) get_transient( $rk ) + 1, HOUR_IN_SECONDS );
	$news = ! empty( $_POST['news'] );
	$soc = function_exists( 'ss_crm_socials' ) ? ss_crm_socials( $d['social'] ) : array( 'socials' => $d['social'] );
	$cid = function_exists( 'ss_crm_merge' ) ? ss_crm_merge( array_merge( $soc, array( 'type' => 'venue', 'name' => $d['name'] . ' (' . $d['company'] . ')', 'email' => $d['email'], 'geo' => $d['geo'],
		'looking' => $d['role'] . ' · ' . $d['venues'], 'src' => 'Managers access' . ( $tag ? ' ?m=' . $tag : '' ), 'consent' => $news ? 'yes' : '', 'status' => 'new', 'date' => current_time( 'mysql' ),
		'notes' => "Company: {$d['company']}\nRole: {$d['role']}\nPhone: {$d['phone']}\nVenues / festivals: {$d['venues']}\nPrivacy policy: accepted " . current_time( 'Y-m-d H:i' ) . "\nNewsletter: " . ( $news ? 'yes' : 'no' ),
		'hist' => 'Asked for access to the artists page — ' . $d['role'] . ', ' . $d['company'] ) ), 'mgr-join:' . strtolower( $d['email'] ) . ':' . gmdate( 'YmdHi' ), 'Managers access' ) : 0;
	if ( ! $cid ) $go( 'jerr' );
	if ( function_exists( 'ss_crm_set' ) ) { ss_crm_set( $cid, 'next', 'Check the manager, say hello' ); if ( $news ) ss_crm_set( $cid, 'consent', 'yes' ); }
	if ( 'off' === get_post_meta( $cid, '_crm_acc', true ) ) $go( 'jerr' ); /* access was closed by the owner */
	$tok = wp_generate_password( 32, false ); update_post_meta( $cid, '_crm_acc_tok', hash( 'sha256', $tok ) ); update_post_meta( $cid, '_crm_acc', 'on' );
	$raw = $cid . '.' . $tok; ss_mgr_set_cookie( $raw );
	$link = add_query_arg( 'acc', $raw, home_url( '/en/artists-for-managers/' ) );
	wp_mail( $d['email'], 'Your access to Solid Sound artists', "Hi {$d['name']},\n\nThanks for joining. Here is your personal link to the artists page — open it on any device:\n{$link}\n\nTo book an artist, press «Request this artist» on their card and we'll introduce you personally.\n\nThe Solid Sound team\nwww.solid-sound.net", array( 'Reply-To: ' . get_option( 'admin_email' ) ) );
	if ( function_exists( 'ss_tg_send' ) ) ss_tg_send( "🎟 New manager on the artists page\n\n{$d['name']} · {$d['company']} · {$d['role']}\n{$d['geo']}\nVenues: {$d['venues']}\n\nSolid CRM: " . home_url( '/team/crm/?tab=venue' ) );
	$go( 'joined' );
}
function ss_mgr_gate_html( $n ) {
	$tag = ss_mgr_tag(); $err = isset( $_GET['jerr'] );
	$in = function ( $name, $ph, $type = 'text', $max = 120, $ac = '' ) { return '<input type="' . $type . '" name="' . $name . '" required maxlength="' . $max . '" placeholder="' . esc_attr( $ph ) . '"' . ( $ac ? ' autocomplete="' . $ac . '"' : '' ) . '>'; };
	$o = '<div class="ssmg ssmg-gate"><div class="gh"><span class="kk">For club &amp; festival bookers</span><h1>Artists for club bookers — get access</h1>'
		. '<p class="lead">DJs and producers our sound engineer listened to and recommends' . ( $n ? ' — <b>' . (int) $n . ' artists</b> right now' : '' ) . '. Listen to their sets and ask us for an introduction. Free access for venue managers, bookers and promoters.</p>'
		. '<ul class="pt"><li>Hand-picked sets, sorted by genre</li><li>Listen straight on the page</li><li>One tap to request an artist — we introduce you personally</li></ul></div>'
		. '<form id="ssmg-join" class="jf" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><span class="ea">Free early access</span><h2>Get access</h2><p class="sm" style="margin-top:-4px">Free for now. It may become paid later — managers who join now keep free access.</p>'
		. ( $err ? '<div class="msg er" role="alert">Please fill in all fields and accept the privacy policy.</div>' : '' )
		. '<input type="hidden" name="action" value="ss_mgr_join"><input type="hidden" name="el" value="0"><input type="hidden" name="m" value="' . esc_attr( $tag ) . '">'
		. '<div class="hp" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>'
		. '<div class="r2">' . $in( 'name', 'Your name', 'text', 80, 'name' ) . $in( 'company', 'Company / agency / venue', 'text', 120, 'organization' ) . '</div>'
		. '<div class="r2">' . $in( 'email', 'E-mail', 'email', 120, 'email' ) . $in( 'phone', 'Phone', 'tel', 40, 'tel' ) . '</div>'
		. '<div class="r2">' . $in( 'social', 'Instagram or website', 'text', 200 ) . $in( 'geo', 'City, country', 'text', 100, 'address-level2' ) . '</div>'
		. '<textarea name="venues" required maxlength="600" rows="2" placeholder="Clubs and festivals you work with"></textarea>'
		. '<select name="role" required><option value="">Your role…</option>';
	foreach ( array( 'Booker', 'Promoter', 'Club manager', 'Festival', 'Agency', 'Other' ) as $r ) $o .= '<option>' . esc_html( $r ) . '</option>';
	$o .= '</select><label class="ck"><input type="checkbox" name="privacy" value="1" required><span>I agree to the <a href="' . esc_url( home_url( '/privacy-policy/' ) ) . '" target="_blank" rel="noopener">privacy policy</a>: Solid Sound keeps these details to give me access and to introduce artists.</span></label>'
		. '<label class="ck"><input type="checkbox" name="news" value="1"><span>Send me new artists by e-mail (max 2 a month, unsubscribe anytime).</span></label>'
		. '<button type="submit" class="rq">Get access →</button><p class="sm">Access opens right away. We also e-mail you a personal link for your other devices.</p></form>'
		. '<script>(function(){var f=document.getElementById("ssmg-join");if(!f)return;var t=Date.now();f.addEventListener("submit",function(){f.el.value=Math.round((Date.now()-t)/1000)})})();</script></div>';
	return $o;
}
