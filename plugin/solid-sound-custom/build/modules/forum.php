<?php
/**
 * (16.11.2026 owner: «Делай сейчас, мы должны создать очень сильное комьюнити!», «выкладывай форум»)
 * Community forum on wpForo (already installed, was hidden on 12.11):
 *  1. sections people come for (created once): Rate my track, Ableton help, Sound design & presets,
 *     Collabs & vocals, Releasing & promo, Lounge — next to the existing Ideas & Suggestions;
 *  2. no language barrier: everyone writes in their own language and reads in theirs. Posts are translated on demand
 *     in the browser (page loads instantly with the original), once per post + language, cached; music terms are kept
 *     (sidechain, drop, BPM, Serum…); "Show original" under every translated post. Free Cloudflare AI (ss_cf_ai);
 *  3. e-mails and phone numbers are hidden in posts (nicknames stay — owner 16.11), so deals stay on the site;
 *  4. dark look in the site's style.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function ss_fr_ok() { return function_exists( 'WPF' ); }

/* ---------- 1. sections (once) ---------- */
add_action( 'wp_loaded', function () {
	if ( ! ss_fr_ok() || get_option( 'ss_forum_setup_v1' ) || get_transient( 'ss_forum_setup_lock' ) ) return;
	set_transient( 'ss_forum_setup_lock', 1, 120 );
	try {
		$t   = WPF()->tables->forums;
		$cat = (int) WPF()->db->get_var( "SELECT `forumid` FROM {$t} WHERE `is_cat` = 1 ORDER BY `forumid` LIMIT 1" );
		if ( ! $cat ) return;
		$have = array_map( 'strtolower', (array) WPF()->db->get_col( "SELECT `title` FROM {$t}" ) );
		$list = array(
			array( 'Rate my track', 'Post your track or a work in progress and get honest feedback from producers. Give feedback, get feedback.', 'fas fa-headphones' ),
			array( 'Ableton help', 'Stuck in Ableton Live? Routing, devices, workflow, crashes — ask here, someone has solved it.', 'fas fa-sliders-h' ),
			array( 'Sound design & presets', 'Synths, Serum, Vital, resampling, drums, FX. Share tricks and ask how a sound is made.', 'fas fa-wave-square' ),
			array( 'Collabs & vocals', 'Looking for a vocalist, a remix, a collab or a co-producer? Find each other here.', 'fas fa-handshake' ),
			array( 'Releasing & promo', 'Mixing, mastering, labels, distribution, playlists and promo — get your music out.', 'fas fa-rocket' ),
			array( 'Lounge', 'Say hi, introduce yourself, share your setup and talk about anything music.', 'fas fa-mug-hot' ),
		);
		$o = 1;
		foreach ( $list as $f ) {
			if ( in_array( strtolower( $f[0] ), $have, true ) ) continue;
			WPF()->forum->add( array( 'title' => $f[0], 'description' => $f[1], 'parentid' => $cat, 'icon' => $f[2], 'order' => $o++, 'is_cat' => 0 ), false );
		}
		update_option( 'ss_forum_setup_v1', 1, false );
	} catch ( \Throwable $e ) { error_log( 'ss forum setup: ' . $e->getMessage() ); }
}, 30 );

/* v2: the category shows its sections (layout 1 = extended forum list, it was 4 = recent threads only) and gets a real name */
add_action( 'wp_loaded', function () {
	if ( ! ss_fr_ok() || ! get_option( 'ss_forum_setup_v1' ) || get_option( 'ss_forum_setup_v2' ) ) return;
	try {
		$t   = WPF()->tables->forums;
		$cat = (int) WPF()->db->get_var( "SELECT `forumid` FROM {$t} WHERE `is_cat` = 1 ORDER BY `forumid` LIMIT 1" );
		if ( $cat ) {
			WPF()->db->update( $t, array( 'layout' => 1, 'title' => 'Solid Sound Community', 'description' => 'Producers, DJs and creators from all over the world — write in your language, read in yours.' ), array( 'forumid' => $cat ) );
			WPF()->db->query( "UPDATE {$t} SET `layout` = 1 WHERE `parentid` = {$cat}" );
			if ( function_exists( 'wpforo_clean_cache' ) ) wpforo_clean_cache();
		}
		update_option( 'ss_forum_setup_v2', 1, false );
	} catch ( \Throwable $e ) { error_log( 'ss forum setup v2: ' . $e->getMessage() ); }
}, 31 );

/* v3: the old default forum gets a clear name (it holds the Ideas & Suggestions topic) */
add_action( 'wp_loaded', function () {
	if ( ! ss_fr_ok() || ! get_option( 'ss_forum_setup_v2' ) || get_option( 'ss_forum_setup_v3' ) ) return;
	try {
		$t = WPF()->tables->forums;
		WPF()->db->query( "UPDATE {$t} SET `title` = 'Ideas & feedback', `description` = 'What should Solid Sound add or improve? New products, features, anything — we read everything.', `icon` = 'fas fa-lightbulb' WHERE `is_cat` = 0 AND `title` = 'Main Forum'" );
		if ( function_exists( 'wpforo_clean_cache' ) ) wpforo_clean_cache();
		update_option( 'ss_forum_setup_v3', 1, false );
	} catch ( \Throwable $e ) { error_log( 'ss forum setup v3: ' . $e->getMessage() ); }
}, 32 );

/* v4 (18.12.2026, owner via «Задачи»: «уберём Say hi и всё такое, очень лаконично, только самые актуальные темы»; plan «ок»)
   8 sections → 4. The existing sections are renamed (same id, topics stay); the rest are HIDDEN, never deleted:
   wpForo access «no_access» for every user group except admins (group 1). Old rows → option ss_forum_v4_backup.
   Undo: option ss_forum_v4_undo = 1 → rows restored, ss_forum_v4 = 'undone'. Old addresses → 301 (below). */
function ss_fr_v4_plan() {
	return array(
		'releasing-promo'      => array( 'Mixing & Mastering Q&A', 'mixing-mastering', 'Mix too muddy, master too quiet, low end out of control? Ask here — producers and engineers answer.', 'fas fa-sliders-h', 1 ),
		'ableton-help'         => array( 'Templates & Presets help', 'templates-presets-help', 'Questions about a Solid Sound template or preset pack, Ableton Live, routing or synths — ask here.', 'fas fa-folder-open', 2 ),
		'rate-my-track'        => array( 'Share your track / feedback', 'share-your-track', 'Post your track or a work in progress and get honest feedback. Give feedback, get feedback.', 'fas fa-headphones', 3 ),
		'main-forum'           => array( 'Ideas for the site', 'ideas', 'What should Solid Sound add or improve? New products, features, anything — we read everything.', 'fas fa-lightbulb', 4 ),
		'say-hi'               => null,
		'sound-design-presets' => null,
		'collabs-vocals'       => null,
		'lounge'               => null,
	);
}
function ss_fr_v4_redirects() {
	return array( 'releasing-promo' => 'mixing-mastering', 'ableton-help' => 'templates-presets-help', 'sound-design-presets' => 'templates-presets-help', 'rate-my-track' => 'share-your-track', 'main-forum' => 'ideas', 'say-hi' => '', 'collabs-vocals' => '', 'lounge' => '' );
}
add_action( 'wp_loaded', function () {
	/* 19.12: return before touching wpForo — on REST/AJAX requests WPF()->tables has no ->forums yet and the PHP warning
	   was printed into every /wp-json/ answer */
	$undo = get_option( 'ss_forum_v4_undo' ) && 1 === (int) get_option( 'ss_forum_v4' );
	if ( ( get_option( 'ss_forum_v4' ) && ! $undo ) || ! ss_fr_ok() || get_transient( 'ss_forum_v4_lock' ) ) return;
	$tb = WPF()->tables ?? null;
	if ( ! is_object( $tb ) || empty( $tb->forums ) ) return;
	$t = $tb->forums;
	if ( get_option( 'ss_forum_v4_undo' ) && 1 === (int) get_option( 'ss_forum_v4' ) ) {
		set_transient( 'ss_forum_v4_lock', 1, 120 );
		foreach ( (array) get_option( 'ss_forum_v4_backup', array() ) as $row ) {
			$id = (int) $row['forumid']; unset( $row['forumid'] );
			WPF()->db->update( $t, $row, array( 'forumid' => $id ) );
		}
		update_option( 'ss_forum_v4', 'undone', false ); delete_option( 'ss_forum_v4_undo' );
		if ( function_exists( 'wpforo_clean_cache' ) ) wpforo_clean_cache();
		return;
	}
	if ( get_option( 'ss_forum_v4' ) ) return;
	set_transient( 'ss_forum_v4_lock', 1, 120 );
	try {
		$backup = array(); $log = array();
		foreach ( ss_fr_v4_plan() as $slug => $to ) {
			$row = WPF()->db->get_row( WPF()->db->prepare( "SELECT `forumid`,`title`,`slug`,`description`,`icon`,`order`,`permissions` FROM {$t} WHERE `slug` = %s AND `is_cat` = 0 LIMIT 1", $slug ), ARRAY_A );
			if ( ! $row ) { $log[] = "$slug: not found"; continue; }
			$backup[] = $row;
			if ( $to ) {
				WPF()->db->update( $t, array( 'title' => $to[0], 'slug' => $to[1], 'description' => $to[2], 'icon' => $to[3], 'order' => $to[4] ), array( 'forumid' => (int) $row['forumid'] ) );
				$log[] = "$slug → {$to[1]}";
			} else {
				$p = maybe_unserialize( $row['permissions'] ); $p = is_array( $p ) ? $p : array();
				foreach ( array( 2, 3, 4, 5 ) as $g ) if ( ! isset( $p[ $g ] ) ) $p[ $g ] = 'no_access'; /* moderator, registered, guest, customer */
				foreach ( array_keys( $p ) as $g ) if ( 1 !== (int) $g ) $p[ $g ] = 'no_access';
				WPF()->db->update( $t, array( 'permissions' => serialize( $p ), 'order' => 90 ), array( 'forumid' => (int) $row['forumid'] ) );
				$log[] = "$slug hidden";
			}
		}
		update_option( 'ss_forum_v4_backup', $backup, false );
		update_option( 'ss_forum_v4_log', $log, false );
		update_option( 'ss_forum_v4', 1, false );
		if ( function_exists( 'wpforo_clean_cache' ) ) wpforo_clean_cache();
	} catch ( \Throwable $e ) { error_log( 'ss forum v4: ' . $e->getMessage() ); }
}, 33 );
/* 22.12 (mem.log: crawlers walk ~2 500 member profiles, mostly spam sign-ups — 1 238 hits in 3 days at ~180 MB each)
   member profiles and the member list are for signed-in people only; guests and crawlers go to the forum (one cheap redirect,
   nothing rendered). robots.txt closes them too (light-load.php). */
add_action( 'init', function () {
	if ( is_admin() || wp_doing_ajax() || is_user_logged_in() ) return;
	$path = (string) parse_url( (string) ( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_PATH );
	if ( ! preg_match( '#^(/(?:[a-z]{2}/)?)(?:community/)?(?:participants?|members?)(?:/|$)#', $path, $m ) ) return;
	wp_safe_redirect( home_url( $m[1] . 'community/' ), 301 );
	exit;
}, 2 );
/* old section addresses → the new ones (topic paths keep their tail: /main-forum/ideas-suggestions/ → /ideas/ideas-suggestions/) */
add_action( 'init', function () { /* 22.12: init, not template_redirect — wpForo's «no access» answered hidden sections first with 302 → sign-in */
	if ( 1 !== (int) get_option( 'ss_forum_v4' ) || is_admin() ) return;
	$path = (string) parse_url( (string) ( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_PATH );
	if ( ! preg_match( '#^(/(?:[a-z]{2}/)?community/)([a-z0-9-]+)(/.*)?$#', $path, $m ) ) return;
	$map = ss_fr_v4_redirects();
	if ( ! isset( $map[ $m[2] ] ) ) return;
	$to = $m[1] . ( '' === $map[ $m[2] ] ? '' : $map[ $m[2] ] . ( isset( $m[3] ) ? $m[3] : '/' ) );
	wp_safe_redirect( home_url( $to ), 301 );
	exit;
}, 1 );

/* ---------- 3. hide e-mails and phone numbers (nicknames stay) ---------- */
function ss_fr_mask( $s ) {
	if ( ! is_string( $s ) || '' === $s ) return $s;
	$s = preg_replace( '/[A-Za-z0-9._%+\-]+@[A-Za-z0-9.\-]+\.[A-Za-z]{2,}/', '[e-mail hidden — please talk here]', $s );
	$s = preg_replace_callback( '/(?<![\w\/=#.])\+?\d[\d\s().\-]{7,}\d(?![\w\/])/', function ( $m ) {
		return strlen( preg_replace( '/\D/', '', $m[0] ) ) >= 9 ? '[phone hidden — please talk here]' : $m[0];
	}, $s );
	return $s;
}
foreach ( array( 'wpforo_add_post_data_filter', 'wpforo_edit_post_data_filter', 'wpforo_add_topic_data_filter', 'wpforo_edit_topic_data_filter' ) as $h ) {
	add_filter( $h, function ( $a ) {
		if ( is_array( $a ) ) foreach ( array( 'body', 'title' ) as $k ) if ( isset( $a[ $k ] ) ) $a[ $k ] = ss_fr_mask( $a[ $k ] );
		return $a;
	}, 20 );
}

/* ---------- 2. translation ---------- */
add_filter( 'wpforo_content_after', function ( $content, $post = array() ) {
	$id = is_array( $post ) ? (int) ( $post['postid'] ?? 0 ) : 0;
	return $id ? '<div class="ss-fr" data-pid="' . $id . '">' . $content . '</div>' : $content;
}, 20, 2 );

function ss_fr_lang_name( $l ) {
	$n = array( 'en' => 'English', 'uk' => 'Ukrainian', 'de' => 'German', 'fr' => 'French', 'pt' => 'Portuguese', 'es' => 'Spanish', 'it' => 'Italian', 'pl' => 'Polish', 'nl' => 'Dutch', 'tr' => 'Turkish', 'cs' => 'Czech', 'ro' => 'Romanian', 'ja' => 'Japanese', 'zh' => 'Chinese', 'ko' => 'Korean', 'ar' => 'Arabic', 'he' => 'Hebrew', 'sv' => 'Swedish', 'fi' => 'Finnish', 'el' => 'Greek', 'hu' => 'Hungarian', 'bg' => 'Bulgarian', 'sr' => 'Serbian', 'hr' => 'Croatian', 'lt' => 'Lithuanian', 'lv' => 'Latvian', 'et' => 'Estonian', 'ka' => 'Georgian', 'kk' => 'Kazakh' );
	return $n[ $l ] ?? '';
}
function ss_fr_ajax() {
	$lang = sanitize_key( (string) ( $_POST['lang'] ?? '' ) );
	$name = ss_fr_lang_name( $lang );
	$ids  = array_slice( array_filter( array_map( 'intval', explode( ',', (string) ( $_POST['ids'] ?? '' ) ) ) ), 0, 15 );
	if ( ! $name || ! $ids || ! ss_fr_ok() || ! function_exists( 'ss_cf_ai' ) ) wp_send_json_success( array() );
	$ip = 'ss_fr_rl_' . md5( (string) ( $_SERVER['REMOTE_ADDR'] ?? '' ) );
	$n  = (int) get_transient( $ip );
	$out = array();
	foreach ( $ids as $id ) {
		$p = WPF()->post->get_post( $id );
		if ( empty( $p['body'] ) ) continue;
		$txt = trim( html_entity_decode( wp_strip_all_tags( str_replace( array( '<br>', '<br/>', '<br />', '</p>' ), "\n", (string) $p['body'] ) ), ENT_QUOTES ) );
		if ( mb_strlen( $txt ) < 3 ) continue;
		$key = 'ss_fr_' . md5( $lang . '|' . $txt );
		$c   = get_transient( $key );
		if ( false === $c ) {
			if ( $n >= 120 ) break; /* per visitor per hour — the free AI is shared */
			$sys = "You translate posts of a music production forum (Ableton Live, synths, mixing, DJs) into {$name}.\n"
				. "Keep unchanged: music and studio terms producers use in English (sidechain, drop, kick, groove, BPM, EQ, compressor, reverb, delay, sample, loop, preset, stems, mixdown, master, bus, send, return, warp, clip, arrangement, session), plugin, synth, DAW, brand and artist names (Serum, Vital, Ableton Live 12, Valhalla…), numbers, URLs, @nicknames, emojis.\n"
				. "Keep line breaks. Natural, friendly forum tone; do not add anything. If the text is already in {$name}, reply exactly: SAME. Output only the translation.";
			$r = ss_cf_ai( '@cf/meta/llama-3.1-8b-instruct', array( 'messages' => array( array( 'role' => 'system', 'content' => $sys ), array( 'role' => 'user', 'content' => mb_substr( $txt, 0, 4000 ) ) ), 'max_tokens' => 1200, 'temperature' => 0.2 ) );
			$n++;
			if ( is_wp_error( $r ) ) continue;
			$c = trim( (string) ( $r['response'] ?? '' ) );
			if ( '' === $c ) continue;
			if ( 0 === stripos( $c, 'SAME' ) && mb_strlen( $c ) < 12 ) $c = '=';
			set_transient( $key, $c, 60 * DAY_IN_SECONDS );
		}
		if ( '=' !== $c ) $out[ $id ] = $c;
	}
	set_transient( $ip, $n, HOUR_IN_SECONDS );
	wp_send_json_success( $out );
}
add_action( 'wp_ajax_ss_fr_tr', 'ss_fr_ajax' );
add_action( 'wp_ajax_nopriv_ss_fr_tr', 'ss_fr_ajax' );

/* ---------- 4. look + translation script (forum pages only) ---------- */
function ss_fr_is_page() {
	if ( function_exists( 'is_wpforo_page' ) ) return is_wpforo_page();
	$p = (string) wp_parse_url( (string) ( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_PATH );
	return (bool) preg_match( '#^/([a-z]{2}/)?(forum|community)(/|$)#', $p );
}
add_action( 'wp_head', function () {
	if ( ! ss_fr_ok() || ! ss_fr_is_page() ) return; ?>
<style id="ss-forum-css">
/* 02.12.2026: Ideas & other topic lists — wpForo default blue head + white rows → site palette */
#wpforo #wpforo-wrap .wpforo-topic-head{background:#1A2540!important;color:#94A3B8!important;border:1px solid #1A2540!important}
#wpforo #wpforo-wrap .wpforo-topic-head *{color:#94A3B8!important}
#wpforo #wpforo-wrap .wpforo-topic-head,#wpforo #wpforo-wrap .wpforo-topic-head *{border-bottom-color:#1A2540!important;box-shadow:none!important}
#wpforo #wpforo-wrap .wpforo-topic{background:#131B2E!important;border:1px solid #1A2540!important;border-top:0!important;color:#e2e8f0!important}
#wpforo #wpforo-wrap .wpforo-topic .wpforo-topic-stat-posts,#wpforo #wpforo-wrap .wpforo-topic .wpforo-topic-stat-views,#wpforo #wpforo-wrap .wpforo-topic .wpforo-topic-info{color:#94A3B8!important}
#wpforo #wpforo-wrap .wpforo-topic .fa-file,#wpforo #wpforo-wrap .wpforo-topic .wpforo-topic-status{color:#94A3B8!important}
#wpforo #wpforo-wrap{--fbg:#0b1020;--fcard:#111a2e;--fcard2:#0f1626;--fline:rgba(255,255,255,.09);--ftx:#e2e8f0;--fmut:#94a3b8;--for:#f59e0b;color:var(--ftx);background:transparent!important;font-family:Roboto,system-ui,sans-serif;font-size:15px}
#wpforo #wpforo-wrap a{color:#fbbf24}#wpforo #wpforo-wrap a:hover{color:#fff}
#wpforo #wpforo-wrap .wpforo-main,#wpforo #wpforo-wrap .wpforo-content,#wpforo #wpforo-wrap .wpforo-subtop,#wpforo #wpforo-wrap .wpf-thread-box,#wpforo #wpforo-wrap .wpf-head-bar,#wpforo #wpforo-wrap .wpforo-section,#wpforo #wpforo-wrap .wpforo-category,#wpforo #wpforo-wrap .wpf-cat-forums,#wpforo #wpforo-wrap .wpforo-post,#wpforo #wpforo-wrap .wpf-forum-item,#wpforo #wpforo-wrap .wpf-threads,#wpforo #wpforo-wrap .wpf-stat-item,#wpforo #wpforo-wrap .wpf-head-box,#wpforo #wpforo-wrap .wpforo-footer,#wpforo #wpforo-wrap .wpf-footer-box,#wpforo #wpforo-wrap .wpf-stat{background:transparent!important;color:var(--ftx)!important;border-color:var(--fline)!important}
#wpforo #wpforo-wrap .wpforo-category,#wpforo #wpforo-wrap .wpforo-head,#wpforo #wpforo-wrap .wpf-head-box,#wpforo #wpforo-wrap .wpforo-footer .wpf-footer-title,#wpforo #wpforo-wrap .wpf-footer-box .wpf-head-box{background:linear-gradient(90deg,rgba(245,158,11,.16),rgba(167,139,250,.12))!important;color:#fff!important;border:1px solid rgba(245,158,11,.25)!important;border-radius:14px}
#wpforo #wpforo-wrap .wpforo-category *{color:#fff!important}
#wpforo #wpforo-wrap .wpf-forum-item,#wpforo #wpforo-wrap .wpforo-post,#wpforo #wpforo-wrap .wpf-thread,#wpforo #wpforo-wrap .wpf-topic{background:var(--fcard)!important;border:1px solid var(--fline)!important;border-radius:14px;margin:8px 0!important}
#wpforo #wpforo-wrap .wpf-forum-item:hover,#wpforo #wpforo-wrap .wpf-thread:hover{border-color:rgba(245,158,11,.4)!important}
#wpforo #wpforo-wrap h1,#wpforo #wpforo-wrap h2,#wpforo #wpforo-wrap h3,#wpforo #wpforo-wrap .wpf-forum-title,#wpforo #wpforo-wrap .wpforo-forum-title{color:#fff!important;font-family:"Exo 2",Roboto,sans-serif}
#wpforo #wpforo-wrap .wpf-forum-desc,#wpforo #wpforo-wrap .wpf-stat-label,#wpforo #wpforo-wrap .wpf-thead-status,#wpforo #wpforo-wrap small,#wpforo #wpforo-wrap .wpf-forum-item-stat{color:var(--fmut)!important}
#wpforo #wpforo-wrap .wpf-forum-icon i,#wpforo #wpforo-wrap .wpf-circle i,#wpforo #wpforo-wrap .wpf-forum-item i.fas{color:var(--for)!important}
#wpforo #wpforo-wrap .wpf-button,#wpforo #wpforo-wrap .wpf-button-primary,#wpforo #wpforo-wrap input[type=submit],#wpforo #wpforo-wrap button.wpf-button{background:var(--for)!important;color:#111!important;border:0!important;border-radius:10px!important;font-weight:800!important;box-shadow:none!important}
#wpforo #wpforo-wrap input[type=text],#wpforo #wpforo-wrap input[type=search],#wpforo #wpforo-wrap textarea,#wpforo #wpforo-wrap select{background:#0b1220!important;color:#f8fafc!important;border:1px solid var(--fline)!important;border-radius:10px!important;font-size:16px!important}
#wpforo #wpforo-wrap .wpf-stat-value,#wpforo #wpforo-wrap .wpf-stat-item i{color:#fff!important}
#wpforo #wpforo-wrap #wpforo-menu,#wpforo #wpforo-wrap #wpforo-stat-header,#wpforo #wpforo-wrap #wpforo-stat-body,#wpforo #wpforo-wrap #wpforo-poweredby{background:#0f1626!important;color:#e2e8f0!important;border-color:rgba(255,255,255,.08)!important}
#wpforo #wpforo-wrap #wpforo-stat-header{border-radius:14px 14px 0 0}#wpforo #wpforo-wrap #wpforo-stat-body{border-radius:0 0 14px 14px}
#wpforo #wpforo-wrap #wpforo-stat-body *{color:#cbd5e1!important}#wpforo #wpforo-wrap #wpforo-stat-body a{color:#fbbf24!important}#wpforo #wpforo-wrap #wpforo-menu a,#wpforo #wpforo-wrap #wpforo-menu *{color:#e2e8f0!important}
#wpforo #wpforo-wrap .wpforo-forum{background:#111a2e!important;border-bottom:1px solid rgba(255,255,255,.08)!important;color:#e2e8f0!important}#wpforo #wpforo-wrap .wpforo-forum:hover{background:#15203a!important}#wpforo #wpforo-wrap .wpforo-forum *{color:inherit}#wpforo #wpforo-wrap .wpforo-forum .wpforo-forum-title a,#wpforo #wpforo-wrap .wpforo-forum h3 a{color:#fbbf24!important;font:700 18px "Exo 2",sans-serif}#wpforo #wpforo-wrap .wpforo-forum-description{color:#a3b1c6!important}#wpforo #wpforo-wrap .wpforo-forum .wpforo-forum-icon i,#wpforo #wpforo-wrap .wpforo-forum i.fas{color:#f59e0b!important}
#wpforo #wpforo-wrap .cat-title{color:#fff!important;font:800 18px "Exo 2",sans-serif!important}
#wpforo #wpforo-wrap .wpforo-post-content,#wpforo #wpforo-wrap .wpforo-post-content *{color:var(--ftx)!important;font-size:16px;line-height:1.6}
#wpforo #wpforo-wrap .wpf-breadcrumb .wpf-item-element,#wpforo #wpforo-wrap .wpf-breadcrumb a{background:var(--fcard2)!important;color:var(--ftx)!important;border-color:var(--fline)!important}
#wpforo #wpforo-wrap .wpf-breadcrumb .wpf-item-element:after,#wpforo #wpforo-wrap .wpf-breadcrumb .wpf-item-element:before{display:none!important}
.ss-fr-bar{display:flex;flex-wrap:wrap;gap:8px;align-items:center;margin:10px 0 0;font:600 12.5px Roboto,sans-serif;color:#94a3b8}
.ss-fr-bar b{color:#a78bfa}.ss-fr-bar button{background:none;border:0;padding:0;color:#fbbf24;font:700 12.5px Roboto,sans-serif;cursor:pointer;text-decoration:underline}
.ss-fr-t{white-space:pre-wrap}
.ss-fr-lang{display:flex;gap:8px;align-items:center;justify-content:flex-end;margin:6px 0 10px;font:600 13px Roboto,sans-serif;color:#94a3b8}
.ss-fr-lang select{background:#0b1220;color:#fff;border:1px solid rgba(255,255,255,.15);border-radius:8px;height:32px;padding:0 8px}
</style>
	<?php
}, 30 );

add_action( 'wp_footer', function () {
	if ( ! ss_fr_ok() || ! ss_fr_is_page() ) return;
	$langs = array( 'en' => 'English', 'uk' => 'Українська', 'de' => 'Deutsch', 'fr' => 'Français', 'pt' => 'Português', 'es' => 'Español', 'it' => 'Italiano', 'pl' => 'Polski', 'nl' => 'Nederlands', 'tr' => 'Türkçe' ); ?>
<script id="ss-forum-js">(function(){
var AJAX=<?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>,L=<?php echo wp_json_encode( $langs ); ?>,NAMES={en:'English',uk:'Ukrainian',de:'German',fr:'French',pt:'Portuguese',es:'Spanish',it:'Italian',pl:'Polish',nl:'Dutch',tr:'Turkish'};
function get(k){try{return localStorage.getItem(k)}catch(e){return null}}function set(k,v){try{localStorage.setItem(k,v)}catch(e){}}
/* 02.12.2026 owner: Ukrainian interface on /en/ — the language follows the site URL (/en/ → English), not the browser; another language only if the reader picks it */
var PL=(location.pathname.match(/^[/](ua|uk|de|fr|pt|es|it|pl|nl|tr)(?=[/]|$)/)||[])[1]||'en';if(PL==='ua')PL='uk';
var lang=get('ss_fr_pick')||PL;if(!L[lang])lang='en';
var off=get('ss_fr_off')==='1';
function bar(box,name){var b=document.createElement('div');b.className='ss-fr-bar';b.innerHTML='<span>🌐 Translated to <b></b> by AI</span><button type="button">Show original</button>';b.querySelector('b').textContent=name;b.querySelector('button').onclick=function(){var t=box.querySelector('.ss-fr-t'),o=box.querySelector('.ss-fr-o');var sh=t.style.display!=='none';t.style.display=sh?'none':'';o.style.display=sh?'':'none';this.textContent=sh?'Show translation':'Show original'};return b}
function apply(map){Object.keys(map).forEach(function(id){var box=document.querySelector('.ss-fr[data-pid="'+id+'"]');if(!box||box.dataset.done)return;box.dataset.done=1;var o=document.createElement('div');o.className='ss-fr-o';while(box.firstChild)o.appendChild(box.firstChild);o.style.display='none';var t=document.createElement('div');t.className='ss-fr-t';t.textContent=map[id];box.appendChild(t);box.appendChild(o);box.appendChild(bar(box,NAMES[lang]||lang))})}
function run(){if(off)return;var ids=[].map.call(document.querySelectorAll('.ss-fr[data-pid]:not([data-done]):not([data-asked])'),function(e){e.dataset.asked=1;return e.getAttribute('data-pid')});
 for(var i=0;i<ids.length;i+=15){var fd=new FormData();fd.append('action','ss_fr_tr');fd.append('lang',lang);fd.append('ids',ids.slice(i,i+15).join(','));fetch(AJAX,{method:'POST',body:fd,credentials:'same-origin'}).then(function(r){return r.json()}).then(function(j){if(j&&j.success)apply(j.data)}).catch(function(){})}}
function picker(){var w=document.querySelector('#wpforo #wpforo-wrap');if(!w||document.querySelector('.ss-fr-lang'))return;var d=document.createElement('div');d.className='ss-fr-lang';var opts=Object.keys(L).map(function(k){return '<option value="'+k+'"'+(k===lang?' selected':'')+'>'+L[k]+'</option>'}).join('');d.innerHTML='<span>🌐 Read the forum in</span><select aria-label="Forum language">'+opts+'<option value="off"'+(off?' selected':'')+'>Original (no translation)</option></select>';d.querySelector('select').onchange=function(){if(this.value==='off'){set('ss_fr_off','1')}else{set('ss_fr_off','0');set('ss_fr_pick',this.value)}location.reload()};w.insertBefore(d,w.firstChild)}
var TR=<?php echo wp_json_encode( (array) include __DIR__ . '/forum-i18n.php' ); ?>;
/* interface in the reader's language: exact texts of menus, sections, labels (owner 17.11: «На форуме не работает перевод») */
function ui(){var d=TR[lang];if(!d||off)return;var root=document.getElementById('wpforo');if(!root)return;
 var w=document.createTreeWalker(root,NodeFilter.SHOW_TEXT,null),n,k;while((n=w.nextNode())){k=n.nodeValue.trim();if(k&&d[k])n.nodeValue=n.nodeValue.replace(k,d[k]);}
 root.querySelectorAll('input[placeholder]').forEach(function(i){var t=d[i.placeholder.trim()];if(t)i.placeholder=t;});}
var uiT=0;function uiLater(){if(uiT)return;uiT=requestAnimationFrame(function(){uiT=0;ui();});}
function go(){picker();run();ui();var r=document.getElementById('wpforo');if(r&&window.MutationObserver)new MutationObserver(uiLater).observe(r,{childList:true,subtree:true});}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',go);else go();
})();</script>
	<?php
}, 40 );

/* ---------- 5. (17.11.2026, owner: "делай") page frame + a real menu bar ----------
   - no big empty gap above the forum, side margins like the rest of the site (it touched the screen edge);
   - the wpForo menu bar was empty (no menu assigned) with an almost invisible search: now it has
     Forums · New posts · Sign in / Join (site account) and a clear "Search the forum" field. */
add_action( 'wp_head', function () {
	if ( ! ss_fr_ok() || ! ss_fr_is_page() ) return;
	echo '<style id="ss-forum-frame">'
		. 'html.is_wpforo_page-1 .l-main>.l-section:first-child{padding-top:14px!important}'
		. '#wpforo{max-width:1180px;margin:0 auto!important;padding:0 16px!important;box-sizing:border-box}'
		. '#wpforo #wpforo-wrap #wpforo-menu{display:flex!important;align-items:center;gap:10px;flex-wrap:wrap;padding:8px 10px!important;border-radius:6px!important}'
		. '#wpforo #wpforo-wrap #wpforo-menu .wpf-left{display:flex!important;gap:6px;flex-wrap:wrap;flex:1 1 auto}'
		. '#wpforo #wpforo-wrap #wpforo-menu .ss-fm{display:inline-flex;align-items:center;height:36px;padding:0 12px;border-radius:6px;border:1px solid rgba(255,255,255,.12);background:#131b2e;color:#e2e8f0!important;font:700 14px "Exo 2",Roboto,sans-serif;text-decoration:none}'
		. '#wpforo #wpforo-wrap #wpforo-menu .ss-fm:hover,#wpforo #wpforo-wrap #wpforo-menu .ss-fm.on{border-color:#f59e0b;color:#f59e0b!important}'
		. '#wpforo #wpforo-wrap #wpforo-menu .ss-fm.pri{background:#f59e0b;border-color:#f59e0b;color:#111!important}'
		. '#wpforo #wpforo-wrap #wpforo-menu .wpf-search{flex:0 1 260px;display:flex!important}'
		. '#wpforo #wpforo-wrap #wpforo-menu .wpf-search-form,#wpforo #wpforo-wrap #wpforo-menu .wpf-search-form form{width:100%;position:relative;display:block}'
		. '#wpforo #wpforo-wrap #wpforo-menu .wpf-search-field{width:100%!important;height:36px!important;margin:0!important;padding:0 10px 0 34px!important;border-radius:6px!important}'
		. '#wpforo #wpforo-wrap #wpforo-menu .wpf-search-form i{position:absolute;left:11px;top:50%;transform:translateY(-50%);color:#94a3b8!important;z-index:1}'
		. '.ss-fr-lang{margin:4px 0 8px!important}'
		. '@media(max-width:600px){#wpforo{padding:0 10px!important}#wpforo #wpforo-wrap #wpforo-menu .wpf-search{flex:1 1 100%}}'
		/* 18.12 (owner via «Задачи»: white «No topics were found here» box) — empty states in the site's dark style */
		. '#wpforo #wpforo-wrap .wpf-p-error,#wpforo #wpforo-wrap .wpforo-empty,#wpforo #wpforo-wrap .wpf-no-items{background:#111a2e!important;color:#cbd5e1!important;border:1px dashed rgba(245,158,11,.35)!important;border-radius:14px!important;padding:26px 18px!important;margin:12px 0!important;text-align:center;font:600 16px/1.5 Roboto,sans-serif!important;box-shadow:none!important}'
		. '#wpforo #wpforo-wrap .ss-fe-b{display:inline-flex;align-items:center;height:40px;margin:14px 6px 0;padding:0 18px;border-radius:10px;background:#f59e0b;color:#111!important;font:800 14px "Exo 2",Roboto,sans-serif;text-decoration:none;border:0;cursor:pointer}'
		. '#wpforo #wpforo-wrap .ss-fe-b.o{background:transparent;color:#e2e8f0!important;border:1px solid rgba(255,255,255,.18)}'
		. '#wpforo #wpforo-wrap .wpf-page-message-text{background:transparent!important;color:#cbd5e1!important;padding:0!important}#wpforo #wpforo-wrap .wpf-page-message-wrap{background:#111a2e!important;color:#cbd5e1!important;border-radius:14px!important;text-align:center;font:600 16px/1.5 Roboto,sans-serif!important}#wpforo #wpforo-wrap .wpf-page-message-wrap{border:1px dashed rgba(245,158,11,.35)!important;padding:22px 18px!important;margin:12px 0!important}'
		. '#wpforo #wpforo-wrap .wpfbg-7,#wpforo #wpforo-wrap .wpforo-profile-wrap,#wpforo #wpforo-wrap .wpforo-profile-content,#wpforo #wpforo-wrap .wpforo-search-wrap,#wpforo #wpforo-wrap .wpf-search-bar,#wpforo #wpforo-wrap .wpforo-search-wrap .wpforo-table,#wpforo #wpforo-wrap .wpforo-search-wrap .wpforo-tr,#wpforo #wpforo-wrap .wpforo-search-wrap .wpforo-td,#wpforo #wpforo-wrap .wpforo-search-content table,#wpforo #wpforo-wrap .wpforo-search-content td{background:transparent!important;color:#e2e8f0!important;border-color:rgba(255,255,255,.09)!important}'
		. '#wpforo #wpforo-wrap .wpf-search-bar{background:#111a2e!important;border:1px solid rgba(255,255,255,.09)!important;border-radius:14px;padding:6px 4px}#wpforo #wpforo-wrap .wpf-search-label,#wpforo #wpforo-wrap .wpf-toggle-button,#wpforo #wpforo-wrap #wpforo-search-title{color:#94a3b8!important}'
		. '#wpforo #wpforo-wrap .wpforo-search-content tr.wpf-htr td{background:#1a2540!important;color:#94a3b8!important;font-weight:700}#wpforo #wpforo-wrap .wpforo-search-content tr.wpf-ptr td{padding:0!important}#wpforo #wpforo-wrap .wpforo-search-content .wpf-p-error{margin:0!important;border-radius:0 0 14px 14px!important}#wpforo #wpforo-wrap .wpforo-search-wrap hr{border-color:rgba(255,255,255,.09)!important}'
		. '</style>';
}, 31 );

/* ---------- 22.12 Designer's mock-up (reports/designer/forum-wiki/, approved by «Задачи»): topic = calm dark cards ----------
   author as one line on top (avatar · name · Team · date), 17 px text ≤ 70 characters wide, quotes with an orange bar,
   code in monospace, no blue «Last Post» bar, no white «Please Login» / «Forum Jump» / «Currently viewing» blocks.
   Only CSS (wpForo layout 1 markup stays), no blur and no big shadows (fine for ss-lite). */
add_action( 'wp_head', function () {
	if ( ! ss_fr_ok() || ! ss_fr_is_page() ) return;
	$W = '#wpforo #wpforo-wrap';
	echo '<style id="ss-forum-mock">'
		. "$W{--fp1:#0d121d;--fp2:#121927;--fln:#1f2838;--ftx:#e6eaf1;--fmu:#93a0b4;--fac:#f59e0b}"
		. "$W .wpfl-1 .wpforo-post-head{display:none!important}"
		. "$W .wpfl-1 .wpforo-post{display:block!important;background:var(--fp1)!important;border:1px solid var(--fln)!important;border-radius:8px!important;padding:18px 22px!important;margin:0 0 12px!important;box-shadow:none!important}"
		. "$W .wpfl-1 .wpforo-post .wpf-left{float:none!important;width:auto!important;display:flex!important;align-items:center;gap:10px;margin:0 0 10px!important;padding:0!important;text-align:left!important;background:transparent!important;border:0!important}"
		. "$W .wpfl-1 .wpf-left .author-avatar img{width:34px!important;height:34px!important;border-radius:50%!important;margin:0!important}"
		. "$W .wpfl-1 .wpf-left .author-data{display:flex!important;align-items:center;gap:8px;flex-wrap:wrap}"
		. "$W .wpfl-1 .wpf-left .author-name,$W .wpfl-1 .wpf-left .author-name a{font:700 15px \"Exo 2\",Roboto,sans-serif!important;color:var(--ftx)!important;text-decoration:none!important}"
		. "$W .wpfl-1 .wpf-left .author-title,$W .wpfl-1 .wpf-left .author-joined,$W .wpfl-1 .wpf-left .author-posts,$W .wpfl-1 .wpf-left .author-rating,$W .wpfl-1 .wpf-left .wpforo-memberinfo,$W .wpfl-1 .wpf-left .author-nicename,$W .wpfl-1 .wpf-left .wpf-member-profile-buttons,$W .wpfl-1 .wpf-left .wpf-clear{display:none!important}"
		. "$W .wpfl-1 .wpf-left .author-usergroup,$W .wpfl-1 .wpf-left .wpf-author-usergroup{font:700 11px \"Exo 2\",sans-serif!important;border:1px solid var(--fac)!important;color:var(--fac)!important;border-radius:4px;padding:0 6px!important;background:transparent!important;margin:0!important}"
		. "$W .wpf-left .ss-fr-d{color:var(--fmu)!important;font-size:13px!important;background:transparent!important}$W .wpf-left .ss-fr-d::before{content:\"· \"}"
		. "$W .wpfl-1 .wpforo-post .wpf-right{float:none!important;width:auto!important;margin:0!important;padding:0!important;border:0!important}"
		. "$W .wpfl-1 .wpforo-post-content-top{border:0!important;background:transparent!important;padding:0 0 6px!important;margin:0!important;color:var(--fmu)!important;font-size:13px}"
		. "$W .wpfl-1 .wpforo-post-content-top *{background:transparent!important;color:var(--fmu)!important;border:0!important}"
		. "$W .wpforo-post-content,$W .wpforo-post-content p,$W .wpforo-post-content li{font-size:17px!important;line-height:1.65!important;color:var(--ftx)!important}"
		. "$W .wpforo-post-content{max-width:70ch}$W .wpforo-post-content p{margin:0 0 .8em!important}"
		. "$W .wpforo-post-content blockquote{margin:0 0 .8em!important;border:0!important;border-left:3px solid var(--fac)!important;background:var(--fp2)!important;padding:10px 14px!important;border-radius:0 6px 6px 0;color:#cbd3df!important}"
		. "$W .wpforo-post-content code{font:14.5px/1.5 ui-monospace,Consolas,monospace!important;background:#0a0e17!important;border:1px solid var(--fln);border-radius:4px;padding:1px 5px}"
		. "$W .wpforo-post-content pre{background:#0a0e17!important;border:1px solid var(--fln);border-radius:6px;padding:12px 14px;overflow:auto}$W .wpforo-post-content pre code{border:0;padding:0}"
		. "$W .wpfl-1 .wpforo-post .bottom,$W .wpfl-1 .wpforo-post .bottom *{background:transparent!important;border:0!important;color:var(--fmu)!important;font:600 13px \"Exo 2\",Roboto,sans-serif!important}"
		. "$W .wpfl-1 .wpforo-post>br.wpf-clear{display:none}"
		/* reply: one clear block instead of the white strip */
		. "$W .wpf-please-login{background:var(--fp1)!important;border:1px solid var(--fln)!important;border-radius:8px!important;padding:16px 20px!important;margin:18px 0!important;color:var(--fmu)!important;font-size:16px!important;text-align:left!important;box-shadow:none!important}"
		. "$W .wpf-please-login a{display:inline-flex;align-items:center;height:40px;padding:0 16px;margin:0 6px 0 0;border-radius:6px;font:700 14px \"Exo 2\",Roboto,sans-serif!important;text-decoration:none!important;background:var(--fp2);border:1px solid var(--fln);color:var(--ftx)!important}"
		. "$W .ss-fr-join b{display:block;color:var(--ftx);font:700 18px \"Exo 2\",Roboto,sans-serif;margin:0 0 4px}$W .ss-fr-join>span{display:block;margin:0 0 12px}$W .ss-fr-join .ss-fr-jb{display:flex;gap:8px;flex-wrap:wrap;margin:0}"
		. "$W .wpf-please-login a:first-of-type{background:var(--fac)!important;border-color:var(--fac)!important;color:#111!important}"
		/* bottom: small grey line + dark «Go to section» */
		. "$W .wpf-navi-wrap,$W .wpf-topic-navi,$W .wpf-forum-jump,$W .wpf-viewing-users,$W .wpf-navi-item{background:transparent!important;border:0!important;box-shadow:none!important;color:var(--fmu)!important;font-size:13.5px!important}"
		. "$W .wpf-navi-wrap{display:flex!important;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;border-top:1px solid var(--fln)!important;padding:12px 0 0!important;margin:12px 0 0!important}"
		. "$W .wpf-forum-jump select{height:34px!important;background:var(--fp1)!important;color:var(--ftx)!important;border:1px solid var(--fln)!important;border-radius:6px!important;font:600 13px \"Exo 2\",Roboto,sans-serif!important;padding:0 8px!important;width:auto!important}"
		. "$W .wpf-forum-jump-title i,$W .wpf-viewing-users i{display:none}"
		. "$W .wpf-forum-jump-title{font-size:0!important}$W .wpf-forum-jump-title::after{content:\"Go to section\";font-size:13.5px;margin-right:8px}" /* designer: «Go to section» */
		. "@media(max-width:640px){ $W .wpfl-1 .wpforo-post{padding:14px!important} $W .wpforo-post-content,$W .wpforo-post-content p,$W .wpforo-post-content li{font-size:16.5px!important} $W .wpf-please-login a{flex:1;justify-content:center;margin:8px 6px 0 0} }"
		. '</style>';
}, 32 );
/* 22.12 designer: the reply block for guests = «Sign in to reply» (main) + «Create account», instead of wpForo's «Please Login or Register» */
add_filter( 'wpforo_login_message_in_topic', function ( $html ) {
	$acc = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/my-account/' );
	$back = isset( $_SERVER['REQUEST_URI'] ) ? home_url( strtok( (string) wp_unslash( $_SERVER['REQUEST_URI'] ), '?' ) ) : '';
	return '<div class="wpf-please-login ss-fr-join"><b>Join the conversation</b><span>Sign in to reply — it takes 10 seconds with Google.</span><span class="ss-fr-jb">'
		. '<a href="' . esc_url( add_query_arg( array( 'ss_tab' => 'login', 'redirect_to' => rawurlencode( $back ) ), $acc ) ) . '">Sign in to reply</a>'
		. '<a href="' . esc_url( add_query_arg( 'ss_tab', 'reg', $acc ) ) . '">Create account</a></span></div>';
} );
add_action( 'wp_footer', function () {
	if ( ! ss_fr_ok() || ! ss_fr_is_page() ) return;
	$base = function_exists( 'wpforo_home_url' ) ? wpforo_home_url() : home_url( '/community/' );
	$acc  = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/my-account/' );
	$items = array( array( 'Forums', $base, '' ), array( 'New posts', trailingslashit( $base ) . 'recent/', '' ) );
	if ( is_user_logged_in() ) $items[] = array( 'My account', $acc, '' );
	else { $items[] = array( 'Sign in', add_query_arg( 'ss_tab', 'login', $acc ), '' ); $items[] = array( 'Join the community', add_query_arg( 'ss_tab', 'reg', $acc ), 'pri' ); }
	echo '<script>(function(){var I=' . wp_json_encode( $items ) . ';function go(){var m=document.querySelector("#wpforo #wpforo-menu"),l=m&&m.querySelector(".wpf-left");if(!l||l.querySelector(".ss-fm"))return;var here=location.href.split(/[?#]/)[0].replace(/\/$/,"");I.forEach(function(x){var a=document.createElement("a");a.className="ss-fm"+(x[2]?" "+x[2]:"")+(x[1].split(/[?#]/)[0].replace(/\/$/,"")===here?" on":"");a.href=x[1];a.textContent=x[0];l.appendChild(a)});var s=m.querySelector(".wpf-search-field");if(s&&!s.placeholder)s.placeholder="Search the forum";empty();}'
		/* 18.12 empty states: clear text + one button (Add topic → wpForo's own button if the reader may post, else Sign in; nothing found → All forums). No requests. */
		. 'function dates(){[].forEach.call(document.querySelectorAll("#wpforo .wpfl-1 .wpforo-post"),function(p){var d=p.querySelector(".wpforo-post-content-top .wpf-post-date"),a=p.querySelector(".wpf-left .author-data");if(d&&a&&!a.querySelector(".wpf-post-date")){d.classList.add("ss-fr-d");a.appendChild(d)}})}'
		/* 22.12 designer: the date goes into the author line «avatar · name · badge · date» (moved once on load, no requests) */
		. 'function empty(){var e=document.querySelector("#wpforo .wpf-p-error");if(!e||e.querySelector(".ss-fe-b"))return;var en=!/^\/(ua|uk|de|fr|pt|es|it|pl|nl|tr)(\/|$)/.test(location.pathname),t=e.textContent.trim(),a=document.createElement("a");a.className="ss-fe-b";'
		. 'if(/no topics/i.test(t)){var add=document.querySelector("#wpforo .wpf-head-bar-right .wpf-button,#wpforo .wpf-head-bar-right button,#wpforo .add_wpftopic");if(en)e.textContent=/recent/.test(location.pathname)?"No new posts in the last days. Browse the forums or start a topic.":"No topics here yet. Ask a question or share your track — be the first.";a.textContent="Add topic";if(add){a.href="#";a.onclick=function(v){v.preventDefault();add.click()}}else a.href=' . wp_json_encode( is_user_logged_in() ? $base : add_query_arg( 'ss_tab', 'login', $acc ) ) . ';}'
		. 'else if(/not found|nothing/i.test(t)){if(en)e.textContent="Nothing found. Try other words or browse the forums.";a.textContent="All forums";a.className+=" o";a.href=' . wp_json_encode( $base ) . ';}else return;e.appendChild(document.createElement("br"));e.appendChild(a)}'
		. 'if(document.readyState!=="loading"){go();empty();dates()}else document.addEventListener("DOMContentLoaded",function(){go();empty();dates()});})();</script>';
}, 40 );

/* ---------- 02.12.2026 one-off: hide 32 junk «Hi, I'm …» topics in Say hi (owner: «Выкладывай и удаляй»).
   List: docs/forum-cleanup-2026-12-02.md. Topics + their posts get status 1 (unapproved = hidden, like a trash; users untouched).
   Backup of the rows (id, title, slug, old status) → option ss_forum_cleanup_0212. Undo: set status back from that option. ---------- */
add_action( 'wp_loaded', function () {
	if ( ! ss_fr_ok() || get_option( 'ss_forum_cleanup_0212' ) || get_transient( 'ss_forum_cleanup_lock' ) ) return;
	set_transient( 'ss_forum_cleanup_lock', 1, 120 );
	global $wpdb; $tt = WPF()->tables->topics; $tp = WPF()->tables->posts;
	$slugs = array( 'hi-im-twaz-%f0%9f%91%8b','hi-im-ovhd-%f0%9f%91%8b','hi-im-qwbl-%f0%9f%91%8b','hi-im-bdei-%f0%9f%91%8b','hi-im-zwcrtpo-%f0%9f%91%8b','hi-im-jjjz-%f0%9f%91%8b','hi-im-rfdqxyok-%f0%9f%91%8b','hi-im-kmid-%f0%9f%91%8b','hi-im-pwsu-%f0%9f%91%8b','hi-im-uzrcr-%f0%9f%91%8b','hi-im-lgbaajne-%f0%9f%91%8b','hi-im-dzpu-%f0%9f%91%8b','hi-im-lena-%f0%9f%91%8b-6','hi-im-grbu-%f0%9f%91%8b','hi-im-gtwgf-%f0%9f%91%8b','hi-im-hcdvcmo-%f0%9f%91%8b','hi-im-lasa-%f0%9f%91%8b','hi-im-hvdncbyj-%f0%9f%91%8b','hi-im-yoxd-%f0%9f%91%8b','hi-im-xlemwu-%f0%9f%91%8b','hi-im-jxosdqws-%f0%9f%91%8b','hi-im-pywlrum-%f0%9f%91%8b','hi-im-kkxcq-%f0%9f%91%8b','hi-im-warnxhku-%f0%9f%91%8b','hi-im-lena-%f0%9f%91%8b-4','hi-im-dkhz-%f0%9f%91%8b','hi-im-crmcq-%f0%9f%91%8b','hi-im-oqfroxt-%f0%9f%91%8b','hi-im-lena-%f0%9f%91%8b-3','hi-im-azos-%f0%9f%91%8b','hi-im-lena-%f0%9f%91%8b-2','hi-im-lena-%f0%9f%91%8b' );
	$all = array_unique( array_merge( $slugs, array_map( 'urldecode', $slugs ) ) );
	$in = implode( ',', array_fill( 0, count( $all ), '%s' ) );
	$rows = $wpdb->get_results( $wpdb->prepare( "SELECT topicid, forumid, userid, title, slug, status FROM $tt WHERE title LIKE %s AND slug IN ($in)", array_merge( array( 'Hi, I%' ), $all ) ), ARRAY_A );
	update_option( 'ss_forum_cleanup_0212', array( 'time' => time(), 'found' => count( $rows ), 'rows' => $rows ), false );
	foreach ( $rows as $r ) {
		$wpdb->update( $tt, array( 'status' => 1 ), array( 'topicid' => (int) $r['topicid'] ) );
		$wpdb->update( $tp, array( 'status' => 1 ), array( 'topicid' => (int) $r['topicid'] ) );
	}
	if ( function_exists( 'wpforo_clean_cache' ) ) wpforo_clean_cache();
} );

/* ---------- 02.12.2026 one-off #2: the remaining junk «Hi, I'm …» topics in Say hi from spam sign-ups (user IDs 2911–2953, no products).
   Same as #1: status 1 (hidden), users untouched, backup → option ss_forum_cleanup_0212b. ---------- */
add_action( 'wp_loaded', function () {
	if ( ! ss_fr_ok() || get_option( 'ss_forum_cleanup_0212b' ) || get_transient( 'ss_forum_cleanup_lock_b' ) ) return;
	set_transient( 'ss_forum_cleanup_lock_b', 1, 120 );
	global $wpdb; $tt = WPF()->tables->topics; $tp = WPF()->tables->posts;
	$rows = $wpdb->get_results( $wpdb->prepare( "SELECT topicid, forumid, userid, title, slug, status FROM $tt WHERE forumid = 10 AND status = 0 AND title LIKE %s AND userid BETWEEN 2911 AND 2953", 'Hi, I%' ), ARRAY_A );
	$rows = array_values( array_filter( $rows, function ( $r ) { return 0 === (int) count_user_posts( (int) $r['userid'], 'product', true ); } ) );
	update_option( 'ss_forum_cleanup_0212b', array( 'time' => time(), 'found' => count( $rows ), 'rows' => $rows ), false );
	foreach ( $rows as $r ) {
		$wpdb->update( $tt, array( 'status' => 1 ), array( 'topicid' => (int) $r['topicid'] ) );
		$wpdb->update( $tp, array( 'status' => 1 ), array( 'topicid' => (int) $r['topicid'] ) );
	}
	if ( function_exists( 'wpforo_clean_cache' ) ) wpforo_clean_cache();
} );

/* 02.12.2026 one-off #3: the last «Hi, I'm Lena» topic of our test robot (user 2835). Backup → option ss_forum_cleanup_0212c. */
add_action( 'wp_loaded', function () {
	if ( ! ss_fr_ok() || get_option( 'ss_forum_cleanup_0212c' ) || get_transient( 'ss_forum_cleanup_lock_c' ) ) return;
	set_transient( 'ss_forum_cleanup_lock_c', 1, 120 );
	global $wpdb; $tt = WPF()->tables->topics; $tp = WPF()->tables->posts;
	$rows = $wpdb->get_results( $wpdb->prepare( "SELECT topicid, forumid, userid, title, slug, status FROM $tt WHERE forumid = 10 AND status = 0 AND userid = 2835 AND title LIKE %s", 'Hi, I%' ), ARRAY_A );
	update_option( 'ss_forum_cleanup_0212c', array( 'time' => time(), 'found' => count( $rows ), 'rows' => $rows ), false );
	foreach ( $rows as $r ) { $wpdb->update( $tt, array( 'status' => 1 ), array( 'topicid' => (int) $r['topicid'] ) ); $wpdb->update( $tp, array( 'status' => 1 ), array( 'topicid' => (int) $r['topicid'] ) ); }
	if ( function_exists( 'wpforo_clean_cache' ) ) wpforo_clean_cache();
} );
/* 29.12 designer: forum icons (outline, 24-grid, stroke 1.8, orange) — CSS masks only, no markup, no requests. Off: option ss_icons_off. */
add_action( 'wp_head', function () {
	if ( ! ss_fr_ok() || ! ss_fr_is_page() ) return;
	if ( function_exists( 'ss_ico_on' ) && ! ss_ico_on() ) return;
	$p = array(
		'chat'     => '<path d="M4 5h16v11H9l-5 4z"/><path d="M8 9h8M8 12h5"/>',
		'list'     => '<path d="M8 6h13M8 12h13M8 18h13M3.5 6h.01M3.5 12h.01M3.5 18h.01"/>',
		'user'     => '<circle cx="12" cy="8" r="4"/><path d="M4 21c1-4 4.5-6 8-6s7 2 8 6"/>',
		'help'     => '<circle cx="12" cy="12" r="9"/><path d="M9.5 9.5a2.5 2.5 0 1 1 3.5 2.3c-.7.3-1 .9-1 1.7M12 17v.5"/>',
		'mix'      => '<path d="M4 21v-7M4 10V3M12 21v-9M12 8V3M20 21v-5M20 12V3M2 14h4M10 8h4M18 16h4"/>',
		'template' => '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 8h18M7 12h5M7 16h9M15 12h2"/>',
		'audio'    => '<path d="M3 12h2M7 8v8M11 5v14M15 9v6M19 11v2"/>',
		'bulb'     => '<path d="M9 18h6M10 21h4M12 3a6 6 0 0 0-4 10.5c.7.7 1 1.5 1 2.5h6c0-1 .3-1.8 1-2.5A6 6 0 0 0 12 3z"/>',
	);
	$u = function ( $n ) use ( $p ) {
		return 'url("data:image/svg+xml,' . rawurlencode( '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#000" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">' . $p[ $n ] . '</svg>' ) . '")';
	};
	$m = '#wpforo #wpforo-wrap #wpforo-menu .ss-fm';
	$i = 'content:"";flex:0 0 auto;background:currentColor;-webkit-mask:var(--ssfi) center/contain no-repeat;mask:var(--ssfi) center/contain no-repeat';
	$css = "{$m}::before{{$i};width:16px;height:16px;margin-right:7px;--ssfi:" . $u( 'chat' ) . '}'
		. "{$m}[href*=\"/recent\"]::before{--ssfi:" . $u( 'list' ) . '}'
		. "{$m}[href*=\"ss_tab\"]::before,{$m}[href*=\"my-account\"]::before{--ssfi:" . $u( 'user' ) . '}'
		. '.ss-fh-h b{display:inline-flex;align-items:center;gap:8px}.ss-fh-h b::before{' . $i . ';width:20px;height:20px;color:#f59e0b;--ssfi:' . $u( 'help' ) . '}';
	foreach ( array( 8 => 'mix', 5 => 'template', 4 => 'audio', 2 => 'bulb' ) as $id => $n ) {
		$css .= "#wpforo #wpf-forum-$id h3.wpforo-forum-title{display:flex;align-items:center;gap:8px}#wpforo #wpf-forum-$id h3.wpforo-forum-title::before{{$i};width:20px;height:20px;color:#f59e0b;--ssfi:" . $u( $n ) . '}';
	}
	echo '<style id="ss-forum-ico">' . $css . '</style>';
}, 40 );
