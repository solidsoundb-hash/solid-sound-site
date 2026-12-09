<?php
/**
 * Solid Wiki articles (owner 13.11.2026): "headings in a clear order, easy to read, icons — everything intuitive";
 * the before/after audio in the vocal article sounded bad → removed.
 * Works on every wiki article built with <article class="ssa"> (the text stays in WordPress, this only changes how
 * it is shown): icon on every section heading, contents as icon cards, "the rules at a glance" strip from
 * "Rule N: …" headings, check icons in checklists, +/− on FAQ. ?ss_wiki=0 shows the article as before (admins).
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function ss_wiki_icon( $name ) {
	$p = array(
		'bulb'   => 'M9 18h6M10 21h4M12 3a6 6 0 0 0-4 10.5c.7.7 1 1.5 1 2.5h6c0-1 .3-1.8 1-2.5A6 6 0 0 0 12 3z',
		'ruler'  => 'M3 17L17 3l4 4L7 21zM7 13l2 2M10 10l2 2M13 7l2 2',
		'angle'  => 'M4 20h16M4 20L16 6M9 20a6 6 0 0 0-1.6-4.1',
		'lock'   => 'M6 11h12v10H6zM8 11V7a4 4 0 0 1 8 0v4M12 15v2',
		'mic'    => 'M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3zM19 10v2a7 7 0 0 1-14 0v-2M12 19v3M8 22h8',
		'home'   => 'M3 11l9-8 9 8M5 10v10h14V10M10 20v-6h4v6',
		'sliders'=> 'M4 21v-7M4 10V3M12 21v-9M12 8V3M20 21v-5M20 12V3M1 14h6M9 8h6M17 16h6',
		'check'  => 'M4 4h16v16H4zM8 12l3 3 5-6',
		'flag'   => 'M5 21V4M5 4h11l-2 4 2 4H5',
		'help'   => 'M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18zM9.5 9a2.5 2.5 0 1 1 3.5 2.3c-.6.3-1 .9-1 1.6V14M12 17h.01',
		'wave'   => 'M2 12h2M6 8v8M10 5v14M14 8v8M18 10v4M22 12h-2',
		'book'   => 'M4 4h6a2 2 0 0 1 2 2v14a2 2 0 0 0-2-2H4zM20 4h-6a2 2 0 0 0-2 2v14a2 2 0 0 1 2-2h6z',
		'bolt'   => 'M13 2L4 14h7l-1 8 9-12h-7z',
		'phones' => 'M3 18v-6a9 9 0 0 1 18 0v6M21 19a2 2 0 0 1-2 2h-1v-6h3zM3 19a2 2 0 0 0 2 2h1v-6H3z',
		'plug'   => 'M9 2v6M15 2v6M6 8h12v4a6 6 0 0 1-12 0zM12 18v4',
		'clock'  => 'M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18zM12 7v5l3 2',
		'star'   => 'M12 3l2.8 5.7 6.2.9-4.5 4.4 1 6.2L12 17.3 6.5 20.2l1-6.2L3 9.6l6.2-.9z',
		'alert'  => 'M12 3l10 18H2zM12 10v5M12 18h.01',
		'usb'    => 'M12 2v14M9 5l3-3 3 3M8 10v3l4 3M16 8v3l-4 3M12 16a2 2 0 1 0 0 4 2 2 0 0 0 0-4z',
		'shield' => 'M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z',
		'box'    => 'M3 7h18v10H3zM7 12h.01M11 12h.01M15 10v4M18 10v4',
		'ear'    => 'M7 10a5 5 0 0 1 10 0c0 3-3 4-3 7a3 3 0 0 1-6 0M10 10a2 2 0 0 1 4 0',
		'dot'    => 'M12 12m-3 0a3 3 0 1 0 6 0a3 3 0 1 0-6 0',
	);
	$d = isset( $p[ $name ] ) ? $p[ $name ] : $p['dot'];
	return '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="' . $d . '"/></svg>';
}
/* which icon fits a heading: by its id first, then by words in it */
function ss_wiki_pick( $id, $text ) {
	$by_id = array( 'why' => 'bulb', 'distance' => 'ruler', 'angle' => 'angle', 'consistency' => 'lock', 'microphone' => 'mic', 'mic' => 'mic',
		'room' => 'home', 'mix' => 'sliders', 'checklist' => 'check', 'faq' => 'help', 'summary' => 'flag' );
	if ( $id && isset( $by_id[ $id ] ) ) return $by_id[ $id ];
	$t = mb_strtolower( wp_strip_all_tags( $text ) );
	$words = array( 'fee ladder' => 'star', 'moves you up' => 'bolt', 'agree before' => 'check', 'calling card' => 'flag', 'be seen' => 'star', 'ask for gigs' => 'bolt',
		'who actually books' => 'star', 'when to reach out' => 'clock', 'gets answered' => 'bolt', 'before you hit send' => 'check', 'checklist' => 'check', 'bottom line' => 'flag', 'faq' => 'help', 'question' => 'help', 'summary' => 'flag', 'conclusion' => 'flag',
		'respected' => 'star', 'standards' => 'star', 'quality' => 'star', 'trust' => 'star', 'how long' => 'ruler', 'care' => 'shield', 'keep them' => 'shield',
		'impedance' => 'bolt', '48v' => 'bolt', 'phantom' => 'bolt', 'one-ear' => 'ear', 'latency' => 'clock', 'sample rate' => 'wave', 'bit depth' => 'wave',
		'driver' => 'usb', 'usb' => 'usb', 'bleed' => 'alert', 'hum' => 'alert', 'ground loop' => 'alert', 'noise' => 'alert',
		'preamp' => 'sliders', 'gain' => 'sliders', 'click track' => 'phones', 'monitoring' => 'phones',
		'headphone' => 'phones', 'closed-back' => 'phones', 'open-back' => 'phones', 'fit, pads' => 'phones', 'comfort' => 'phones',
		'xlr' => 'plug', 'trs' => 'plug', 'cable' => 'plug', 'balanced' => 'plug', 'interface' => 'box',
		'why' => 'bulb', 'distance' => 'ruler', 'angle' => 'angle', 'consisten' => 'lock', 'microphone' => 'mic', 'mic ' => 'mic', 'vocal' => 'mic',
		'room' => 'home', 'acoustic' => 'home', 'mix' => 'sliders', 'eq' => 'sliders', 'compress' => 'sliders', 'master' => 'sliders',
		'sound' => 'wave', 'step' => 'bolt', 'quick' => 'bolt', 'learn' => 'book', 'guide' => 'book' );
	foreach ( $words as $w => $ic ) if ( false !== mb_strpos( $t, $w ) ) return $ic;
	return 'dot';
}

/* icon for one checklist item: by meaning (owner 13.11.2026: icons, not identical ticks) */
function ss_wiki_item_icon( $text ) {
	$t = mb_strtolower( wp_strip_all_tags( $text ) );
	$map = array( 'xlr' => 'plug', 'trs' => 'plug', 'cable' => 'plug', 'usb' => 'usb', 'driver' => 'usb', '48v' => 'bolt', 'phantom' => 'bolt', 'headphone' => 'phones', 'closed-back' => 'phones', 'latency' => 'clock', 'buffer' => 'clock', 'sample rate' => 'wave', 'bit' => 'wave', 'hum' => 'alert', 'ground' => 'alert', 'impedance' => 'bolt', 'volume' => 'sliders', 'click' => 'phones',
		'same position' => 'lock', 'every take' => 'lock', 'spot' => 'lock', 'floor' => 'lock', 'shock mount' => 'lock', 'tight' => 'lock',
		'°' => 'angle', 'turn' => 'angle', 'angle' => 'angle', 'beside' => 'angle', 'lip level' => 'angle',
		'back of the mic' => 'mic', 'pop filter' => 'mic',
		'gain' => 'sliders', 'peak' => 'sliders', 'dbfs' => 'sliders', 'level' => 'sliders', 'eq' => 'sliders', 'compress' => 'sliders',
		'cm' => 'ruler', 'distance' => 'ruler', 'close' => 'ruler',
		'room' => 'home', 'soft' => 'home', 'behind you' => 'home', 'noise' => 'home', 'blanket' => 'home',
		'mic' => 'mic', 'microphone' => 'mic',
		'headphone' => 'wave', 'listen' => 'wave', 'monitor' => 'wave', 'reference' => 'wave', 'export' => 'bolt', 'save' => 'bolt', 'backup' => 'bolt' );
	foreach ( $map as $w => $ic ) if ( false !== mb_strpos( $t, $w ) ) return $ic;
	return 'check';
}

function ss_wiki_transform( $html ) {
	/* 1. the simulated before/after audio (sounded bad) — whole block with its note */
	$html = preg_replace( '#<h3>\s*Hear the difference\s*</h3>\s*<div class="ab">.*?</div>\s*</div>\s*(<p class="ab-note">.*?</p>)?#s', '', $html );
	/* 2. icon on every h2 */
	$rules = array();
	$html = preg_replace_callback( '#<h2(\s+id="([^"]*)")?([^>]*)>(.*?)</h2>#s', function ( $m ) use ( &$rules ) {
		$id = $m[2]; $text = $m[4];
		if ( preg_match( '#^\s*Rule\s+(\d+):\s*(.+?)\s+[—–-]\s+(.+)$#u', wp_strip_all_tags( $text ), $r ) ) $rules[] = array( $r[1], $r[2], $r[3], $id, ss_wiki_pick( $id, $text ) );
		$ic = ss_wiki_pick( $id, $text );
		return '<h2' . $m[1] . $m[3] . ' class="wh"><span class="wi">' . ss_wiki_icon( $ic ) . '</span><span class="wt">' . $text . '</span></h2>';
	}, $html );
	/* 2b. checklist: a meaningful icon on every item */
	$html = preg_replace_callback( '#<ul class="check">(.*?)</ul>#s', function ( $m ) {
		return '<ul class="check check-ic">' . preg_replace_callback( '#<li>(.*?)</li>#s', function ( $l ) {
			return '<li><span class="wi">' . ss_wiki_icon( ss_wiki_item_icon( $l[1] ) ) . '</span><span class="ct">' . $l[1] . '</span></li>';
		}, $m[1] ) . '</ul>';
	}, $html );
	/* 3. contents: icon cards */
	$html = preg_replace_callback( '#<nav class="toc">(.*?)</nav>#s', function ( $m ) {
		$inner = preg_replace_callback( '#<li><a href="\#([^"]*)">(.*?)</a></li>#s', function ( $l ) {
			return '<li><a href="#' . $l[1] . '"><span class="wi">' . ss_wiki_icon( ss_wiki_pick( $l[1], $l[2] ) ) . '</span><span>' . $l[2] . '</span></a></li>';
		}, $m[1] );
		return '<nav class="toc toc-ic" aria-label="In this article">' . $inner . '</nav>';
	}, $html );
	/* 4. "the rules at a glance" right after the quick answer */
	if ( count( $rules ) >= 2 ) {
		$cards = '';
		foreach ( $rules as $r ) {
			$cards .= '<a class="rg" href="#' . esc_attr( $r[3] ) . '"><span class="wi">' . ss_wiki_icon( $r[4] ) . '</span><span class="rn">Rule ' . esc_html( $r[0] ) . '</span><b>' . esc_html( $r[1] ) . '</b><span class="rs">' . esc_html( $r[2] ) . '</span></a>';
		}
		$strip = '<div class="rules-glance" aria-label="The rules at a glance">' . $cards . '</div>';
		$c = 0;
		$html = preg_replace( '#(<div class="box or">.*?</div>)#s', '$1' . $strip, $html, 1, $c );
		if ( ! $c ) $html = preg_replace( '#(<nav class="toc)#', $strip . '$1', $html, 1 );
	}
	return $html;
}

function ss_wiki_css() {
	return '<style id="ss-wiki">'
		. '.ssa h2.wh{display:flex;align-items:center;gap:12px;scroll-margin-top:120px;border-left:0;padding-left:0}.ssa h2.wh::before{display:none!important;content:none!important}'
		. '.ssa .wi{flex:none;display:inline-flex;align-items:center;justify-content:center;width:38px;height:38px;border-radius:10px;background:rgba(224,153,0,.12);border:1px solid rgba(224,153,0,.3);color:#e09900}'
		. '.ssa .toc-ic ol{list-style:none;padding:0;margin:12px 0 0;display:grid;grid-template-columns:repeat(auto-fill,minmax(230px,1fr));gap:8px}'
		. '.ssa .toc-ic li{margin:0}.ssa .toc-ic a{display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:12px;background:#1c1a18;border:1px solid rgba(255,255,255,.08);color:#e6e2dc;text-decoration:none;font-size:15px;line-height:1.3;height:100%;box-sizing:border-box}'
		. '.ssa .toc-ic a:hover{border-color:#e09900}.ssa .toc-ic .wi{width:32px;height:32px}'
		. '.ssa .rules-glance{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;margin:18px 0 22px}'
		. '.ssa .rg{display:flex;flex-direction:column;gap:4px;padding:14px;border-radius:14px;background:#1c1a18;border:1px solid rgba(224,153,0,.28);text-decoration:none;color:#e6e2dc}'
		. '.ssa .rg:hover{border-color:#e09900}.ssa .rg .wi{margin-bottom:6px}.ssa .rg .rn{font-size:12px;letter-spacing:.08em;text-transform:uppercase;color:#e09900;font-weight:700}.ssa .rg b{color:#fff;font-size:17px}.ssa .rg .rs{font-size:14px;color:#bdb8b1;line-height:1.35}'
		. '.ssa ul.check-ic{list-style:none;padding:0}.ssa ul.check-ic li{display:flex;align-items:center;gap:12px;padding:10px 12px;margin-left:0;border-bottom:1px solid rgba(255,255,255,.06)}.ssa ul.check-ic li::before{display:none!important;content:none!important}.ssa ul.check-ic .wi{width:34px;height:34px}'
		. '.ssa details summary{list-style:none;display:flex;justify-content:space-between;align-items:center;gap:12px}.ssa details summary::-webkit-details-marker{display:none}'
		. '.ssa details summary::after{content:"+";flex:none;width:26px;height:26px;border-radius:8px;display:flex;align-items:center;justify-content:center;background:rgba(224,153,0,.14);color:#e09900;font-size:20px;line-height:1}'
		. '.ssa details[open] summary::after{content:"−"}'
		. '@media(max-width:700px){.ssa .rules-glance{grid-template-columns:1fr}.ssa .rg{flex-direction:row;flex-wrap:wrap;align-items:center;column-gap:10px}.ssa .rg .wi{margin:0}.ssa .rg .rs{flex-basis:100%}.ssa h2.wh{gap:10px}.ssa .wi{width:34px;height:34px}.ssa .toc-ic ol{grid-template-columns:1fr}}'
		. '</style>';
}

add_filter( 'the_content', function ( $html ) {
	if ( is_admin() || false === strpos( $html, 'class="ssa"' ) ) return $html;
	if ( isset( $_GET['ss_wiki'] ) && '0' === $_GET['ss_wiki'] ) return $html;
	return ss_wiki_css() . ss_wiki_transform( $html );
}, 50 );

/* ---------- wiki home (/en/wiki/): icon, one-line summary and reading time on every card; "start here" path ---------- */
function ss_wiki_cards() {
	/* slug => [icon, summary, minutes, step in the home-recording path] */
	return array(
		'audio-interface-for-vocals'          => array( 'box', 'Preamps, 48V, gain staging and latency — set it up once, right.', 9, 1 ),
		'balanced-vs-unbalanced-cables'       => array( 'plug', 'XLR, TRS or TS: which cable goes where, and how to kill hum.', 9, 2 ),
		'closed-back-headphones-for-recording'=> array( 'phones', 'Stop headphone bleed: models, fit, levels and the click track.', 8, 3 ),
		'record-clean-vocals-at-home'         => array( 'mic', 'Six free steps: distance, angle, gain and one spot for every take.', 7, 4 ),
		/* (19.11.2026) Promotion & DJ gigs — not part of the 4-step recording path (step 0) */
		'how-to-promote-yourself-as-a-dj'     => array( 'flag', 'The first 90 days: your set, your press kit, your first gigs.', 6, 0 ),
		'how-much-do-djs-get-paid'            => array( 'star', 'Rough fees from bar gigs to festival stages, and what moves you up.', 5, 0 ),
		'how-to-get-booked-as-a-dj'           => array( 'bolt', 'Who books, when they book, and the message that gets answered.', 6, 0 ),
		/* (28.11.2026) Mixing & Mastering */
		'how-much-does-mixing-and-mastering-cost' => array( 'sliders', 'Real 2026 prices per song, what each tier gets you, and the hidden extras.', 7, 0 ),
	);
}

/* ---------- 09.12.2026 (owner: «выглядит сыро»): the wiki home is built AUTOMATICALLY ----------
   Every published child page of the wiki home (this language) becomes a card; the topic comes from the page meta ss_wiki_topic
   (producers | mixing | recording | promotion) or, without it, from words in the title / address. New articles appear by
   themselves. Kept 12 h in a transient, cleared when any wiki page is saved. Hero text of the page stays as written. Off: ?ss_wiki_auto=0 */
function ss_wiki_topics() {
	return array(
		'producers' => array( 'For Producers: Ableton Live', 'sliders', 'Sound design, arrangement and workflow in Ableton Live.', '/ableton|rumble|kick|bass|synth|cpu|latency|routing|arrang|sound design|serum|groove|sidechain|template|drum|sampl|warp/' ),
		'mixing'    => array( 'Mixing & Mastering', 'wave', 'Balance, EQ, compression, loudness — and when to ask an engineer.', '/mix|master|lufs|loud|eq\b|equaliz|compress|limit|stem|reference/' ),
		'recording' => array( 'Recording & Gear', 'mic', 'Record clean vocals at home: interface, cables, headphones, mic technique.', '/record|vocal|mic\b|micro|interface|cable|xlr|trs|headphone|monitor|acoustic|gear/' ),
		'promotion' => array( 'Promotion & DJ Gigs', 'flag', 'Get heard: labels, demos, gigs and what DJs get paid.', '/\bdjs?\b|promot|booked|\bgigs?\b|\blabels?\b|\bdemos?\b|release|spotify|playlist|press kit/' ),
	);
}
function ss_wiki_topic_of( $id, $title, $slug ) {
	$t = (string) get_post_meta( $id, 'ss_wiki_topic', true );
	$T = ss_wiki_topics();
	if ( isset( $T[ $t ] ) ) return $t;
	$h = strtolower( $title . ' ' . str_replace( '-', ' ', $slug ) );
	foreach ( array( 'mixing', 'recording', 'promotion', 'producers' ) as $k ) if ( preg_match( $T[ $k ][3], $h ) ) return $k;
	return 'producers';
}
function ss_wiki_auto( $hub ) {
	$key = 'ss_wiki_hub_' . (int) $hub;
	$c = get_transient( $key );
	if ( is_array( $c ) ) return $c;
	$C = ss_wiki_cards();
	$by = array_fill_keys( array_keys( ss_wiki_topics() ), array() );
	foreach ( get_pages( array( 'parent' => (int) $hub, 'post_status' => 'publish', 'sort_column' => 'menu_order,post_date', 'sort_order' => 'ASC' ) ) as $p ) {
		$slug = $p->post_name; $title = get_the_title( $p );
		$k = isset( $C[ $slug ] ) ? $C[ $slug ] : null;
		$txt = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( strip_shortcodes( $p->post_excerpt ? $p->post_excerpt : $p->post_content ) ) ) );
		$sum = $k && $k[1] ? $k[1] : ( $p->post_excerpt ? wp_trim_words( $txt, 18, '…' ) : '' );
		$min = $k && $k[2] ? (int) $k[2] : max( 2, (int) round( str_word_count( wp_strip_all_tags( $p->post_content ) ) / 220 ) );
		$by[ ss_wiki_topic_of( $p->ID, $title, $slug ) ][] = array( 'u' => get_permalink( $p ), 't' => $title, 's' => $sum, 'm' => $min, 'i' => $k ? $k[0] : ss_wiki_pick( '', $title ),
			'st' => $k ? (int) $k[3] : 0, 'new' => ( time() - strtotime( $p->post_date_gmt . ' UTC' ) ) < 14 * DAY_IN_SECONDS );
	}
	set_transient( $key, $by, 12 * HOUR_IN_SECONDS );
	return $by;
}
add_action( 'save_post_page', function ( $id, $post ) {
	foreach ( array( $id, (int) $post->post_parent ) as $h ) if ( $h ) delete_transient( 'ss_wiki_hub_' . $h );
}, 10, 2 );
function ss_wiki_auto_html( $html ) {
	if ( isset( $_GET['ss_wiki_auto'] ) && '0' === $_GET['ss_wiki_auto'] ) return $html;
	$hub = (int) get_queried_object_id(); if ( ! $hub ) return $html;
	$by = ss_wiki_auto( $hub ); $T = ss_wiki_topics();
	if ( ! array_filter( $by ) ) return $html;
	$en = ! function_exists( 'pll_current_language' ) || 'en' === pll_current_language();
	$cta = $en ? array(
		'producers' => '<p class="soon">Learn from finished projects: <a href="' . esc_url( home_url( '/templates' ) ) . '">Ableton templates →</a></p>',
		'mixing'    => '<p class="soon">Need it done now? <a href="' . esc_url( home_url( '/en/services-prices/' ) ) . '">See mixing & mastering →</a></p>',
		'promotion' => '<p class="soon">Want an introduction? <a href="' . esc_url( home_url( '/en/get-heard/' ) ) . '">Send us your set →</a></p>',
	) : array();
	$nav = ''; $sec = '';
	foreach ( $T as $k => $t ) {
		$items = $by[ $k ];
		if ( ! $items ) continue;
		usort( $items, function ( $a, $b ) { return ( $a['st'] && $b['st'] ) ? $a['st'] - $b['st'] : 0; } );
		$cards = '';
		foreach ( $items as $it ) {
			$cards .= '<a class="card wc" href="' . esc_url( $it['u'] ) . '" data-step="' . (int) $it['st'] . '"><span class="wi">' . ss_wiki_icon( $it['i'] ) . '</span><b>' . esc_html( $it['t'] ) . ( $it['new'] ? ' <em class="wn">New</em>' : '' ) . '</b>'
				. ( $it['s'] ? '<span class="ws">' . esc_html( $it['s'] ) . '</span>' : '' ) . '<span class="wm">' . (int) $it['m'] . ' min read · Read →</span></a>';
		}
		$nav .= '<a href="#' . $k . '">' . esc_html( $t[0] ) . '</a>';
		$sec .= '<section id="' . $k . '"><div class="sh"><span class="ic">' . ss_wiki_icon( $t[1] ) . '</span><h2>' . esc_html( $t[0] ) . '</h2></div><p class="cd">' . esc_html( $t[2] ) . '</p>'
			. ( isset( $cta[ $k ] ) ? $cta[ $k ] : '' ) . '<div class="grid' . ( count( $items ) < 3 ? ' few' : '' ) . '">' . $cards . '</div></section>';
	}
	$html = preg_replace_callback( '#(<nav class="toc"[^>]*>).*?(</nav>)#s', function ( $m ) use ( $nav ) { return $m[1] . $nav . $m[2]; }, $html, 1 );
	$a = strpos( $html, '<section' ); $b = strrpos( $html, '</section>' );
	if ( false !== $a && false !== $b ) $html = substr( $html, 0, $a ) . $sec . substr( $html, $b + 10 );
	return $html;
}
function ss_wiki_index( $html ) {
	$html = ss_wiki_auto_html( $html ); /* 09.12: cards come from the wiki pages themselves */
	$C = ss_wiki_cards();
	$html = preg_replace_callback( '#<a class="card" href="([^"]*/wiki/([^/"]+)/?)"><b>(.*?)</b><span>Read →</span></a>#s', function ( $m ) use ( $C ) {
		$c = isset( $C[ $m[2] ] ) ? $C[ $m[2] ] : array( ss_wiki_pick( '', $m[3] ), '', 0, 0 );
		return '<a class="card wc" href="' . esc_url( $m[1] ) . '" data-step="' . (int) $c[3] . '"><span class="wi">' . ss_wiki_icon( $c[0] ) . '</span><b>' . $m[3] . '</b>'
			. ( $c[1] ? '<span class="ws">' . esc_html( $c[1] ) . '</span>' : '' ) . '<span class="wm">' . ( $c[2] ? (int) $c[2] . ' min read · ' : '' ) . 'Read →</span></a>';
	}, $html );
	/* cards inside a topic in the order of the learning path */
	$html = preg_replace_callback( '#<div class="grid">((?:(?!</div>|</section>).)*)</div>#s', function ( $m ) {
		preg_match_all( '#<a class="card wc"[^>]*data-step="(\d+)".*?</a>#s', $m[1], $all, PREG_SET_ORDER );
		if ( count( $all ) < 2 ) return $m[0];
		usort( $all, function ( $a, $b ) { return (int) $a[1] - (int) $b[1]; } );
		return '<div class="grid">' . implode( '', array_map( function ( $x ) { return $x[0]; }, $all ) ) . '</div>';
	}, $html );
	/* start here: the 4 steps to record at home */
	$steps = '';
	foreach ( $C as $slug => $c ) {
		if ( (int) $c[3] < 1 ) continue; /* not a recording step */
		$steps .= '<a class="st" href="' . esc_url( home_url( '/en/wiki/' . $slug . '/' ) ) . '"><span class="sn">' . (int) $c[3] . '</span><span class="wi">' . ss_wiki_icon( $c[0] ) . '</span><span class="sx">' . esc_html( array( 1 => 'Audio interface', 2 => 'Cables', 3 => 'Headphones', 4 => 'Mic technique' )[ $c[3] ] ) . '</span></a>';
	}
	$path = '<div class="wpath"><b class="wp-t">Start here: record at home in 4 steps</b><div class="wp-s">' . $steps . '</div></div>';
	/* 02.12.2026, owner chose mock B (docs/design/wiki-nav/): sticky topic menu + one-row card sliders.
	   The menu leaves .hero so it can stick for the whole page; links stay plain <a> in HTML (SEO). Off: ?ss_wiki_nav=0 */
	$nav_b = ! ( isset( $_GET['ss_wiki_nav'] ) && '0' === $_GET['ss_wiki_nav'] );
	if ( $nav_b ) $html = preg_replace( '#(<nav class="toc"[^>]*>.*?</nav>)\s*</div>#s', '</div>$1' . $path, $html, 1, $moved );
	if ( empty( $moved ) ) { $nav_b = false; $html = preg_replace( '#(</nav>\s*</div>)#', '$1' . $path, $html, 1 ); }
	$css = '<style id="ss-wiki-home">.ssw .wc{display:flex;flex-direction:column;gap:8px}.ssw .wc .wi,.ssw .st .wi{flex:none;display:inline-flex;align-items:center;justify-content:center;width:38px;height:38px;border-radius:10px;background:rgba(224,153,0,.12);border:1px solid rgba(224,153,0,.3);color:#e09900}'
		. '.ssw .wc .ws{color:#bdb8b1;font-size:14.5px;line-height:1.4}.ssw .wc .wm{margin-top:auto;color:#e09900;font-weight:700;font-size:14px}'
		. '.ssw .wpath{margin:22px 0 8px;padding:16px;border-radius:14px;background:#1c1a18;border:1px solid rgba(224,153,0,.28)}.ssw .wp-t{display:block;color:#fff;font-size:17px;margin-bottom:12px}'
		. '.ssw .wp-s{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:8px;counter-reset:none}.ssw .st{display:flex;align-items:center;gap:10px;padding:10px;border-radius:12px;background:#131210;border:1px solid rgba(255,255,255,.08);color:#e6e2dc;text-decoration:none;min-width:0}'
		. '.ssw .st:hover{border-color:#e09900}.ssw .sn{flex:none;width:24px;height:24px;border-radius:50%;background:#e09900;color:#111;font-weight:800;font-size:13px;display:flex;align-items:center;justify-content:center}.ssw .sx{font-weight:700;font-size:14.5px;line-height:1.25}'
		. '.ssw .sh{display:flex;align-items:center;gap:12px}.ssw .sh .ic{flex:none;display:inline-flex;align-items:center;justify-content:center;width:42px;height:42px;border-radius:12px;background:rgba(224,153,0,.12);border:1px solid rgba(224,153,0,.3);color:#e09900}.ssw .sh .ic svg{width:22px;height:22px;fill:none;stroke:currentColor;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}'
		. '@media(max-width:767px){.ssw .wp-s{grid-template-columns:1fr 1fr}}@media(max-width:420px){.ssw .wp-s{grid-template-columns:1fr}}</style>';
	if ( ! $nav_b ) return $css . $html;
	$css .= '<style id="ss-wiki-nav">.ssw .wpath{background:#131B2E!important;border-color:#1A2540!important}.ssw .st{background:#090E17!important;border-color:#1A2540!important}'
		. '.ssw>nav.toc{position:sticky;top:var(--ssw-top,0px);z-index:40;flex-wrap:nowrap;scroll-snap-type:x proximity;padding:10px 16px;background:#090E17;border-bottom:1px solid #1A2540}'
		. '.ssw>nav.toc a{flex:none;scroll-snap-align:start}.ssw>nav.toc a.on{background:#F59E0B!important;color:#090E17!important;border-color:#F59E0B!important}'
		. '.ssw section{scroll-margin-top:calc(var(--ssw-top,0px) + 64px)}'
		. '.ssw div.grid{display:flex!important;gap:12px;overflow-x:auto;scroll-snap-type:x mandatory;-webkit-overflow-scrolling:touch;scrollbar-width:thin;padding-bottom:8px;grid-template-columns:none!important}'
		. '.ssw div.grid .card.wc{flex:0 0 280px;scroll-snap-align:start;min-height:0;background:#131B2E;border-color:#1A2540}'
		. '.ssw div.grid .card .ws{display:-webkit-box;-webkit-line-clamp:1;-webkit-box-orient:vertical;overflow:hidden}'
		/* 09.12: 1–2 cards = a plain list (a lonely card in a slider looked empty); «New» badge (14 days) */
		. '.ssw div.grid.few{display:grid!important;grid-template-columns:repeat(auto-fill,minmax(min(100%,280px),1fr))!important;overflow:visible}.ssw div.grid.few .card.wc{flex:none}'
		. '.ssw .wn{display:inline-block;margin-left:6px;padding:1px 7px;border-radius:6px;background:#F59E0B;color:#090E17;font:800 11px/1.5 Roboto,sans-serif;font-style:normal;vertical-align:2px;letter-spacing:.03em}'
		. '@media(max-width:767px){.ssw>nav.toc{padding:8px 16px}.ssw>nav.toc a{padding:6px 12px!important;font-size:13px!important}.ssw .wp-s{display:flex!important;overflow-x:auto;scroll-snap-type:x mandatory;scrollbar-width:none}.ssw .wp-s .st{flex:0 0 64%;scroll-snap-align:start}.ssw div.grid .card.wc{flex-basis:78%}.ssw .sh h2{font-size:22px}.ssw section{margin-top:22px!important}}</style>';
	/* highlight the current topic: IntersectionObserver + rAF, no timers; no ampersands (wptexturize). 09.12: the menu sticks under the header's BOTTOM edge (admin bar for logged-in people was ignored) */
	$js = '<script>(function(){function go(){var w=document.querySelector(".ssw"),n=w?w.querySelector(".ssw>nav.toc"):null;if(!n||!window.IntersectionObserver)return;'
		. 'var H=document.getElementById("ssg"),hb=H?Math.max(0,Math.round(H.getBoundingClientRect().bottom)):0;w.style.setProperty("--ssw-top",hb+"px");'
		. 'var L=[].slice.call(n.querySelectorAll("a")),m={},cur,raf=0;L.forEach(function(a){m[a.hash.slice(1)]=a});'
		/* 09.12: the active topic = the last section whose top has passed under the menu; none while the hero is on screen
		   (on load the LAST item was lit and the phone menu scrolled to its end) */
		. 'var S=[].slice.call(w.querySelectorAll("section[id]")),last=null;n.scrollLeft=0;function pick(){raf=0;var G=document.getElementById("ssg"),band=Math.max((G?Math.max(0,G.getBoundingClientRect().bottom):0)+n.offsetHeight+24,innerHeight*.35),a=null;'
		. 'if(G)w.style.setProperty("--ssw-top",Math.max(0,Math.round(G.getBoundingClientRect().bottom))+"px");S.forEach(function(s){if(s.getBoundingClientRect().top<=band)a=m[s.id]});'
		. 'if(a===last)return;last=a;L.forEach(function(x){x.classList.toggle("on",x===a)});n.scrollTo({left:a?Math.max(0,a.offsetLeft-16):0})}'
		. 'var io=new IntersectionObserver(function(){if(!raf)raf=requestAnimationFrame(pick)},{threshold:[0,1]});S.forEach(function(s){io.observe(s)});addEventListener("scroll",function(){if(!raf)raf=requestAnimationFrame(pick)},{passive:true})}'
		. 'if(document.readyState==="complete")go();else addEventListener("load",go)})()</script>';
	return $css . $html . $js;
}
add_filter( 'the_content', function ( $html ) {
	if ( is_admin() || false === strpos( $html, '<div class="ssw">' ) || false === strpos( $html, 'class="card"' ) ) return $html;
	if ( isset( $_GET['ss_wiki'] ) && '0' === $_GET['ss_wiki'] ) return $html;
	return ss_wiki_index( $html );
}, 50 );
