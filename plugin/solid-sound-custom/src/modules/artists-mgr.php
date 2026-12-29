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
 *  - 29.12 owner: «треки артистов в виде плеера без ссылок, чтобы нельзя было понять, кто артист». The card is anonymous:
 *    «Artist #<submission id>», no name, photo, links or SoundCloud / YouTube / Mixcloud embeds; «about» is cleaned of links,
 *    @handles, e-mails and the name (mgr-preview.php ss_mgrp_clean). Sound = our site player with a short tagged MP3 preview
 *    made by the GitHub Action (mgr-preview.php); no preview yet → «Audio on request».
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
function ss_mgr_shown( $id ) { return get_post_meta( $id, '_ss_mgr_ok', true ) && 'hide' !== get_post_meta( $id, '_ss_mgr_show', true ) && ( '' !== (string) get_post_meta( $id, '_ss_link', true ) || '' !== (string) get_post_meta( $id, '_ss_file', true ) || '' !== (string) get_post_meta( $id, '_ss_dl', true ) ); }
function ss_mgr_artists() {
	$q = get_posts( array( 'post_type' => 'ss_set', 'post_status' => array( 'private', 'publish' ), 'numberposts' => 60, 'orderby' => 'date', 'order' => 'DESC',
		'meta_query' => array( array( 'key' => '_ss_mgr_ok', 'value' => '1' ), array( 'relation' => 'OR', array( 'key' => '_ss_mgr_show', 'compare' => 'NOT EXISTS' ), array( 'key' => '_ss_mgr_show', 'value' => 'hide', 'compare' => '!=' ) ), array( 'relation' => 'OR', array( 'key' => '_ss_link', 'value' => '', 'compare' => '!=' ), array( 'key' => '_ss_file', 'value' => '', 'compare' => '!=' ), array( 'key' => '_ss_dl', 'value' => '', 'compare' => '!=' ) ) ) ) );
	$out = array();
	foreach ( $q as $p ) {
		$m = function ( $k ) use ( $p ) { return (string) get_post_meta( $p->ID, $k, true ); };
		$about = $m( '_ss_about' ) ?: wp_trim_words( $p->post_content, 40, '…' );
		if ( function_exists( 'ss_mgrp_clean' ) ) $about = ss_mgrp_clean( $about, $p->post_title );
		$geo = $m( '_ss_country' ) ?: $m( '_ss_city' ); $geo = trim( (string) preg_replace( '~^.*,\s*~', '', $geo ) ); /* country only — a small city can give the artist away */
		$out[] = array( 'id' => $p->ID, 'name' => 'Artist #' . $p->ID, 'genre' => $m( '_ss_genre' ), 'bpm' => $m( '_ss_bpm' ), 'country' => $geo,
			'about' => $about, 'prev' => function_exists( 'ss_mgrp_preview' ) ? ss_mgrp_preview( $p->ID ) : '' );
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
	if ( ! $p || 'ss_set' !== $p->post_type || ! ss_mgr_shown( $aid ) ) $go( 'err' );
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
		. '.ssmg .nm{font:700 18px "Exo 2",sans-serif;color:#fff;margin:0;padding:0}.ssmg .pv{min-height:46px;min-width:0;max-width:100%;overflow:hidden}.ssmg .ca{min-width:0}.ssmg .pv .ssw-add{display:none!important}.ssmg .pn{margin:-4px 0 0;font-size:12px;color:#64748B}.ssmg .na{display:flex;align-items:center;gap:10px;min-height:46px;padding:0 12px;color:#94A3B8;font:600 14px Roboto,sans-serif}.ssmg .na i{opacity:.35}.ssmg .mt{font-size:13px;color:#94A3B8}'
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
		. '@media(max-width:600px){.ssmg h1{font-size:24px}.ssmg .gr{grid-template-columns:minmax(0,1fr);gap:12px}.ssmg .ph{width:52px;height:52px}}'
		. 'html.ss-lite .ssmg *{transition:none!important;box-shadow:none!important}';
}
function ss_mgr_html() {
	$a = ss_mgr_artists(); $tag = ss_mgr_tag();
	$o = '<div class="ssmg"><h1>Artists for managers &amp; bookers</h1>'
		. '<p class="lead">DJs and producers our sound engineer listened to and recommends. Press ▶ to hear a short preview. To book an artist or hear the full set, press «Request this artist» — we introduce you personally.</p>';
	if ( isset( $_GET['sent'] ) ) $o .= '<div class="msg ok" role="status"><b>Thank you!</b> We got your request and will get back to you soon.</div>';
	if ( isset( $_GET['err'] ) ) $o .= '<div class="msg er" role="alert">Something went wrong — please try again or write to info@solid-sound.net.</div>';
	if ( ! $a ) return $o . '<p class="no">New artists are coming soon.</p></div>';
	$genres = array(); foreach ( $a as $x ) if ( $x['genre'] ) $genres[ strtolower( $x['genre'] ) ] = $x['genre'];
	if ( count( $genres ) > 1 ) { $o .= '<div class="gf" role="group" aria-label="Genre"><button type="button" class="on" data-g="">All</button>'; foreach ( $genres as $k => $g ) $o .= '<button type="button" data-g="' . esc_attr( $k ) . '">' . esc_html( $g ) . '</button>'; $o .= '</div>'; }
	$o .= '<div class="gr">';
	foreach ( $a as $x ) {
		$meta = implode( ' · ', array_filter( array( $x['genre'], $x['bpm'] ? $x['bpm'] . ' BPM' : '', $x['country'] ) ) );
		$o .= '<article class="ca" id="a' . (int) $x['id'] . '" data-g="' . esc_attr( strtolower( $x['genre'] ) ) . '"><div class="hd">'
			. '<span class="ph" aria-hidden="true"><svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M3 12h2M7 8v8M11 5v14M15 9v6M19 11v2"/></svg></span>'
			. '<div><h3 class="nm">' . esc_html( $x['name'] ) . '</h3><div class="mt">' . esc_html( $meta ) . '</div></div></div>'
			. ( $x['about'] ? '<p class="ab">' . esc_html( $x['about'] ) . '</p>' : '' )
			. ( $x['prev'] ? '<div class="pv"><audio class="wp-audio-shortcode" preload="none" src="' . esc_url( $x['prev'] ) . '"></audio></div><p class="pn">Preview, 2–3 min. Full set on request.</p>' : '<div class="pl"><span class="na"><i></i>Audio on request</span></div>' )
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
