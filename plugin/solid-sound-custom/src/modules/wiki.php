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
	/* 24.12: no bare dot any more — numbered fixes/steps get a tick, anything else a book */
	return preg_match( '#^\s*(fix|step|rule|tip|mistake)\s*\d#u', $t ) ? 'check' : 'book';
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
/* 09.12.2026 (owner: «пока что пишем только на англ и укр»): wiki UI strings in Ukrainian on /ua/ */
function ss_wiki_uk() { return function_exists( 'pll_current_language' ) && 'uk' === pll_current_language(); }
function ss_wiki_t( $s ) {
	if ( ! ss_wiki_uk() ) return $s;
	static $T = array(
		'For Producers: Ableton Live' => 'Продюсерам: Ableton Live', 'Sound design, arrangement and workflow in Ableton Live.' => 'Саунд-дизайн, аранжування і робота в Ableton Live.',
		'Mixing & Mastering' => 'Зведення і мастеринг', 'Balance, EQ, compression, loudness — and when to ask an engineer.' => 'Баланс, еквалайзер, компресія, гучність — і коли звернутися до інженера.',
		'Recording & Gear' => 'Запис і обладнання', 'Record clean vocals at home: interface, cables, headphones, mic technique.' => 'Чистий вокал удома: інтерфейс, кабелі, навушники, робота з мікрофоном.',
		'Promotion & DJ Gigs' => 'Просування і DJ-виступи', 'Get heard: labels, demos, gigs and what DJs get paid.' => 'Як вас почують: лейбли, демо, виступи і гонорари діджеїв.',
		'min read' => 'хв читання', 'min' => 'хв', 'Read →' => 'Читати →', 'New' => 'Нове', 'Start here for producers' => 'Почніть звідси, продюсерам',
		'Set up Ableton' => 'Налаштувати Ableton', 'Kick & bass' => 'Бочка і бас', 'Compression' => 'Компресія', 'Master loudness' => 'Гучність мастера',
		'Search the wiki: latency, LUFS, vocals…' => 'Пошук у вікі: затримка, LUFS, вокал…', 'Search the wiki' => 'Пошук у вікі', 'No article yet — ' => 'Статті ще немає — ',
		'ask in the forum →' => 'запитайте на форумі →', 'New in the wiki' => 'Нове у вікі', 'Related articles' => 'Схожі статті', 'All wiki articles →' => 'Усі статті вікі →',
		'Solid Sound studio' => 'Студія Solid Sound', 'updated' => 'оновлено', 'From our studio' => 'З нашої студії', 'Play demo' => 'Слухати демо', 'Pause demo' => 'Пауза',
		'See it →' => 'Детальніше →', 'Listen' => 'Слухати', 'Pause' => 'Пауза', 'min' => 'хв',
		'Listen from here' => 'Слухати звідси', 'Back to text' => 'Назад до тексту', 'Continue from' => 'Продовжити з',
	);
	return isset( $T[ $s ] ) ? $T[ $s ] : $s;
}
function ss_wiki_topics() {
	return array(
		'producers' => array( ss_wiki_t( 'For Producers: Ableton Live' ), 'sliders', ss_wiki_t( 'Sound design, arrangement and workflow in Ableton Live.' ), '/ableton|rumble|kick|bass|synth|cpu|latency|routing|arrang|sound design|serum|groove|sidechain|template|drum|sampl|warp|синт|бочк|бас|затрим|процесор|аранж|семпл/u' ),
		'mixing'    => array( ss_wiki_t( 'Mixing & Mastering' ), 'wave', ss_wiki_t( 'Balance, EQ, compression, loudness — and when to ask an engineer.' ), '/mix|master|lufs|loud|eq\b|equaliz|compress|limit|stem|reference|зведен|мікс|мастер|гучн|компрес|еквал|ревер/u' ),
		'recording' => array( ss_wiki_t( 'Recording & Gear' ), 'mic', ss_wiki_t( 'Record clean vocals at home: interface, cables, headphones, mic technique.' ), '/record|vocal|mic\b|micro|interface|cable|xlr|trs|headphone|monitor|acoustic|gear|запис|вокал|мікрофон|інтерфейс|кабел|навушник|монітор/u' ),
		'promotion' => array( ss_wiki_t( 'Promotion & DJ Gigs' ), 'flag', ss_wiki_t( 'Get heard: labels, demos, gigs and what DJs get paid.' ), '/\bdjs?\b|promot|booked|\bgigs?\b|\blabels?\b|\bdemos?\b|release|spotify|playlist|press kit|діджей|просуван|лейбл|демо|реліз|виступ|гонорар/u' ),
	);
}
function ss_wiki_topic_of( $id, $title, $slug ) {
	$t = (string) get_post_meta( $id, 'ss_wiki_topic', true );
	$T = ss_wiki_topics();
	if ( isset( $T[ $t ] ) ) return $t;
	$h = function_exists( 'mb_strtolower' ) ? mb_strtolower( $title . ' ' . str_replace( '-', ' ', $slug ), 'UTF-8' ) : strtolower( $title . ' ' . str_replace( '-', ' ', $slug ) );
	foreach ( array( 'mixing', 'recording', 'promotion', 'producers' ) as $k ) if ( preg_match( $T[ $k ][3], $h ) ) return $k;
	return 'producers';
}
/* 22.12 Copywriter (docs/copy/wiki-cards-short.md): short card title ≤ 40 and one-line description ≤ 55 for the wiki lists.
   slug (EN page) => [title EN, description EN, title UA, description UA]. Article H1/title/SEO stay as they are. */
function ss_wiki_short() {
	return array(
		'ableton-cpu-latency-routing' => array( 'CPU overload and latency: 9 fixes', 'Stop crackles and CPU spikes in Ableton.', 'Перевантаження CPU і затримка: 9 рішень', 'Без тріску і стрибків процесора в Ableton.' ),
		'techno-rumble-kick-ableton' => array( 'Techno rumble kick in Ableton', 'A deep rumble with stock devices, in 6 steps.', 'Румбл-бочка для техно в Ableton', 'Глибокий румбл на штатних пристроях за 6 кроків.' ),
		'compression-sidechain-explained' => array( 'Compression and sidechain explained', 'Attack, release, ratio, and kick vs bass.', 'Компресія і сайдчейн простими словами', 'Атака, відновлення, ratio і бочка проти баса.' ),
		'how-loud-should-techno-master-be' => array( 'How loud should a techno master be?', '−14 LUFS for streaming, −9 to −6 for the club.', 'Якою гучною має бути техно-мастер?', '−14 LUFS для стримінгу, від −9 до −6 для клубу.' ),
		'how-to-recreate-a-sound-synth' => array( 'Recreate any sound on a synth', '5 steps from reference to patch, Serum or Ableton.', 'Як відтворити будь-який звук на синті', '5 кроків від референсу до пресета: Serum чи Ableton.' ),
		'reverb-width-stereo-depth' => array( 'Reverb, width and depth', 'Place sounds front to back and left to right.', 'Реверб, ширина і глибина', 'Розставте звуки вперед-назад і вліво-вправо.' ),
		'how-much-does-mixing-and-mastering-cost' => array( 'Mixing and mastering prices in 2026', 'Real prices per song and what each tier gets you.', 'Ціни на зведення і мастеринг у 2026', 'Реальні ціни за трек і що дає кожен рівень.' ),
		'mixing-vs-mastering' => array( 'Mixing vs mastering: which do you need?', 'What each step fixes and what to send.', 'Зведення чи мастеринг: що вам потрібно?', 'Що виправляє кожен етап і що надсилати.' ),
		'audio-interface-for-vocals' => array( 'Audio interface for vocals', 'Gain, 48V and latency: set it up once, right.', 'Аудіоінтерфейс для запису вокалу', 'Гейн, 48V і затримка: налаштуйте раз і правильно.' ),
		'balanced-vs-unbalanced-cables' => array( 'Balanced vs unbalanced cables', 'XLR, TRS or TS: what goes where, and no hum.', 'Балансні і небалансні кабелі', 'XLR, TRS чи TS: що куди і як прибрати фон.' ),
		'closed-back-headphones-for-recording' => array( 'Closed-back headphones for vocals', 'Stop bleed: models, fit, levels, click track.', 'Закриті навушники для запису вокалу', 'Без протікання: моделі, посадка, рівні, клік.' ),
		'record-clean-vocals-at-home' => array( 'Record clean vocals at home', '6 free steps, no vocal booth.', 'Чистий вокал удома', '6 безкоштовних кроків без вокальної кабіни.' ),
		'how-much-do-djs-get-paid' => array( 'How much DJs get paid', 'Fees from bar gigs to festivals, and what moves you up.', 'Скільки заробляють діджеї', 'Гонорари від бару до фестивалю і що піднімає ціну.' ),
		'how-to-promote-yourself-as-a-dj' => array( 'Promote yourself as a DJ: 90 days', 'One set, one press kit, your first gigs.', 'Просування діджея: перші 90 днів', 'Один сет, один прес-кит, перші виступи.' ),
		'how-to-get-booked-as-a-dj' => array( 'Get booked at clubs and festivals', 'Who books, when to write, and a message that works.', 'Як потрапити в лайнап клубу', 'Хто бронює, коли писати і лист, на який відповідають.' ),
		'why-labels-ignore-your-techno-demo' => array( 'Why labels ignore your demo', '3 mistakes, an email template and a checklist.', 'Чому лейбли ігнорують ваше демо', '3 помилки, шаблон листа і чек-лист.' ),
	);
}
function ss_wiki_auto( $hub ) {
	$key = 'ss_wiki_hub2_' . (int) $hub; /* 22.12: short titles */
	$c = get_transient( $key );
	if ( is_array( $c ) ) return $c;
	$C = ss_wiki_cards(); $SH = ss_wiki_short();
	$by = array_fill_keys( array_keys( ss_wiki_topics() ), array() );
	foreach ( get_pages( array( 'parent' => (int) $hub, 'post_status' => 'publish', 'sort_column' => 'menu_order,post_date', 'sort_order' => 'ASC' ) ) as $p ) {
		$slug = $p->post_name; $title = get_the_title( $p );
		$k = isset( $C[ $slug ] ) ? $C[ $slug ] : null;
		$txt = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( strip_shortcodes( $p->post_excerpt ? $p->post_excerpt : $p->post_content ) ) ) );
		$sum = $k && $k[1] ? $k[1] : ( $p->post_excerpt ? wp_trim_words( $txt, 18, '…' ) : '' );
		$min = $k && $k[2] ? (int) $k[2] : max( 2, (int) round( str_word_count( wp_strip_all_tags( $p->post_content ) ) / 220 ) );
		$topic = ss_wiki_topic_of( $p->ID, $title, $slug );
		$en = function_exists( 'pll_get_post' ) ? (int) pll_get_post( $p->ID, 'en' ) : 0; $eslug = $en ? (string) get_post_field( 'post_name', $en ) : $slug;
		if ( isset( $SH[ $eslug ] ) ) { $u = ss_wiki_uk(); $title = $SH[ $eslug ][ $u ? 2 : 0 ]; $sum = $SH[ $eslug ][ $u ? 3 : 1 ]; }
		$by[ $topic ][] = array( 'u' => get_permalink( $p ), 't' => $title, 's' => $sum, 'm' => $min, 'i' => $k ? $k[0] : ss_wiki_pick( '', $title ),
			'st' => $k ? (int) $k[3] : 0, 'new' => ( time() - strtotime( $p->post_date_gmt . ' UTC' ) ) < 14 * DAY_IN_SECONDS );
	}
	set_transient( $key, $by, 12 * HOUR_IN_SECONDS );
	return $by;
}
add_action( 'save_post_page', function ( $id, $post ) {
	foreach ( array( $id, (int) $post->post_parent ) as $h ) if ( $h ) delete_transient( 'ss_wiki_hub2_' . $h );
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
			$cards .= '<a class="card wc t-' . $k . '" href="' . esc_url( $it['u'] ) . '" data-step="' . (int) $it['st'] . '"><span class="wcv"><span class="wi">' . ss_wiki_icon( 'dot' === $it['i'] && isset( ss_wiki_topics()[ $k ] ) ? ss_wiki_topics()[ $k ][1] : $it['i'] ) /* 24.12: no bare dot — topic icon */ . '</span></span><b>' . esc_html( $it['t'] ) . ( $it['new'] ? ' <em class="wn">' . ss_wiki_t( 'New' ) . '</em>' : '' ) . '</b>'
				. ( $it['s'] ? '<span class="ws">' . esc_html( $it['s'] ) . '</span>' : '' ) . '<span class="wm">' . (int) $it['m'] . ' ' . ss_wiki_t( 'min' ) . '</span></a>'; /* 22.12 mock: «N min», no «Read →» */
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
			. ( $c[1] ? '<span class="ws">' . esc_html( $c[1] ) . '</span>' : '' ) . ( $c[2] ? '<span class="wm">' . (int) $c[2] . ' min</span>' : '' ) . '</a>' /* 22.12 mock: «N min», no «Read →» */;
	}, $html );
	/* cards inside a topic in the order of the learning path */
	$html = preg_replace_callback( '#<div class="grid">((?:(?!</div>|</section>).)*)</div>#s', function ( $m ) {
		preg_match_all( '#<a class="card wc"[^>]*data-step="(\d+)".*?</a>#s', $m[1], $all, PREG_SET_ORDER );
		if ( count( $all ) < 2 ) return $m[0];
		usort( $all, function ( $a, $b ) { return (int) $a[1] - (int) $b[1]; } );
		return '<div class="grid">' . implode( '', array_map( function ( $x ) { return $x[0]; }, $all ) ) . '</div>';
	}, $html );
	/* 09.12.2026: start here FOR PRODUCERS (4 guides) + search box + «New» row. Search filters the cards already on the page — no server requests */
	$steps = ''; $i = 0;
	foreach ( array( 'ableton-cpu-latency-routing' => array( 'bolt', 'Set up Ableton' ), 'techno-rumble-kick-ableton' => array( 'wave', 'Kick & bass' ),
		'compression-sidechain-explained' => array( 'sliders', 'Compression' ), 'how-loud-should-techno-master-be' => array( 'ear', 'Master loudness' ) ) as $slug => $c ) {
		$u = home_url( '/en/wiki/' . $slug . '/' );
		if ( ss_wiki_uk() ) { /* the Ukrainian translation of the same guide, if there is one */
			$en = get_page_by_path( 'wiki/' . $slug ); $tr = $en ? pll_get_post( $en->ID, 'uk' ) : 0;
			if ( ! $tr || 'publish' !== get_post_status( $tr ) ) continue;
			$u = get_permalink( $tr );
		}
		$steps .= '<a class="st" href="' . esc_url( $u ) . '"><span class="sn">' . ( ++$i ) . '</span><span class="wi">' . ss_wiki_icon( $c[0] ) . '</span><span class="sx">' . esc_html( ss_wiki_t( $c[1] ) ) . '</span></a>';
	}
	$new = '';
	if ( ! ( isset( $_GET['ss_wiki_auto'] ) && '0' === $_GET['ss_wiki_auto'] ) ) {
		$n = 0;
		foreach ( ss_wiki_auto( (int) get_queried_object_id() ) as $k => $items ) foreach ( $items as $it ) {
			if ( empty( $it['new'] ) || $n >= 4 ) continue; $n++;
			$new .= '<a class="wnw t-' . $k . '" href="' . esc_url( $it['u'] ) . '"><span class="wi">' . ss_wiki_icon( 'dot' === $it['i'] && isset( ss_wiki_topics()[ $k ] ) ? ss_wiki_topics()[ $k ][1] : $it['i'] ) /* 24.12: no bare dot — topic icon */ . '</span><span><b>' . esc_html( $it['t'] ) . '</b><em>' . (int) $it['m'] . ' ' . ss_wiki_t( 'min read' ) . '</em></span></a>';
		}
	}
	$path = '<div class="wsrch"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg>'
		. '<input type="search" id="ssw-q" placeholder="' . esc_attr( ss_wiki_t( 'Search the wiki: latency, LUFS, vocals…' ) ) . '" aria-label="' . esc_attr( ss_wiki_t( 'Search the wiki' ) ) . '" autocomplete="off"><span class="wsn" hidden>' . esc_html( ss_wiki_t( 'No article yet — ' ) ) . '<a href="' . esc_url( home_url( '/en/forum/' ) ) . '">' . esc_html( ss_wiki_t( 'ask in the forum →' ) ) . '</a></span></div>'
		. ( $steps ? '<div class="wpath"><b class="wp-t">' . esc_html( ss_wiki_t( 'Start here for producers' ) ) . '</b><div class="wp-s">' . $steps . '</div></div>' : '' )
		. ( $new ? '<div class="wnew"><b class="wp-t">' . esc_html( ss_wiki_t( 'New in the wiki' ) ) . '</b><div class="wnr">' . $new . '</div></div>' : '' );
	$sjs = '<script>(function(){var q=document.getElementById("ssw-q");if(!q)return;var raf=0;function run(){raf=0;var w=q.closest(".ssw"),v=q.value.toLowerCase().trim(),ws=v?v.split(/\\s+/):[],any=false;'
		. '[].forEach.call(w.querySelectorAll(".wc"),function(c){var t=c.textContent.toLowerCase(),ok=ws.every(function(x){return t.indexOf(x)>-1});c.classList.toggle("hid",!ok);if(ok)any=true});'
		. '[].forEach.call(w.querySelectorAll("section"),function(s){s.classList.toggle("hid",!s.querySelector(".wc:not(.hid)"))});'
		. '[].forEach.call(w.querySelectorAll(".wpath,.wnew"),function(x){x.classList.toggle("hid",!!v)});w.querySelector(".wsn").hidden=any;dispatchEvent(new Event("scroll"))}'
		. 'q.addEventListener("input",function(){if(!raf)raf=requestAnimationFrame(run)})})()</script>';
	$html = str_replace( 'Pick a topic below: recording at home, studio gear, mixing and mastering, or music production for producers.', 'Ableton production, mixing and mastering, recording at home, promotion and DJ gigs — short, practical guides.', $html );
	/* 02.12.2026, owner chose mock B (docs/design/wiki-nav/): sticky topic menu + one-row card sliders.
	   The menu leaves .hero so it can stick for the whole page; links stay plain <a> in HTML (SEO). Off: ?ss_wiki_nav=0 */
	$nav_b = ! ( isset( $_GET['ss_wiki_nav'] ) && '0' === $_GET['ss_wiki_nav'] );
	if ( $nav_b ) $html = preg_replace( '#(<nav class="toc"[^>]*>.*?</nav>)\s*</div>#s', '</div>$1' . $path, $html, 1, $moved );
	/* 24.12 owner: «оно липкое, но изначально выглядит нелепо — сразу приклей»: the topic bar is the FIRST thing in the wiki box,
	   right under the site header from the start (not in the middle under the intro). Off: ?ss_wiki_d2=0 */
	if ( ! empty( $moved ) && ! ( isset( $_GET['ss_wiki_d2'] ) && '0' === $_GET['ss_wiki_d2'] ) && preg_match( '#<nav class="toc"[^>]*>.*?</nav>#s', $html, $nm ) ) {
		$tmp = str_replace( $nm[0], '', $html );
		$tmp = preg_replace( '#(<div class="ssw"[^>]*>)#', '$1' . $nm[0], $tmp, 1, $top );
		if ( $top ) $html = $tmp;
	}
	if ( empty( $moved ) ) { $nav_b = false; $html = preg_replace( '#(</nav>\s*</div>)#', '$1' . $path, $html, 1 ); }
	$css = '<style id="ss-wiki-home">.ssw .wc{display:flex;flex-direction:column;gap:8px}.ssw .wc .wi,.ssw .st .wi{flex:none;display:inline-flex;align-items:center;justify-content:center;width:38px;height:38px;border-radius:10px;background:rgba(224,153,0,.12);border:1px solid rgba(224,153,0,.3);color:#e09900}'
		. '.ssw .wc .ws{color:#bdb8b1;font-size:14.5px;line-height:1.4}.ssw .wc .wm{margin-top:auto;color:#e09900;font-weight:700;font-size:14px}'
		. '.ssw .wpath{margin:22px 0 8px;padding:16px;border-radius:14px;background:#1c1a18;border:1px solid rgba(224,153,0,.28)}.ssw .wp-t{display:block;color:#fff;font-size:17px;margin-bottom:12px}'
		. '.ssw .wp-s{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:8px;counter-reset:none}.ssw .st{display:flex;align-items:center;gap:10px;padding:10px;border-radius:12px;background:#131210;border:1px solid rgba(255,255,255,.08);color:#e6e2dc;text-decoration:none;min-width:0}'
		. '.ssw .st:hover{border-color:#e09900}.ssw .sn{flex:none;width:24px;height:24px;border-radius:50%;background:#e09900;color:#111;font-weight:800;font-size:13px;display:flex;align-items:center;justify-content:center}.ssw .sx{font-weight:700;font-size:14.5px;line-height:1.25}'
		. '.ssw .sh{display:flex;align-items:center;gap:12px}.ssw .sh .ic{flex:none;display:inline-flex;align-items:center;justify-content:center;width:42px;height:42px;border-radius:12px;background:rgba(224,153,0,.12);border:1px solid rgba(224,153,0,.3);color:#e09900}.ssw .sh .ic svg{width:22px;height:22px;fill:none;stroke:currentColor;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}'
		. '@media(max-width:767px){.ssw .wp-s{grid-template-columns:1fr 1fr}}@media(max-width:420px){.ssw .wp-s{grid-template-columns:1fr}}</style>';
	if ( ! $nav_b ) return $css . $html . $sjs;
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
		/* 09.12: search, «New» row, CSS covers (gradient + wave lines by topic, no images) */
		. '.ssw .wsrch{position:relative;display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin:18px 0 0}.ssw .wsrch svg{position:absolute;left:14px;top:14px;color:#8b95a8}'
		. '.ssw .wsrch input{flex:1 1 100%;box-sizing:border-box;height:46px;padding:0 14px 0 42px;border-radius:12px;border:1px solid #1A2540;background:#090E17;color:#e6e2dc;font:inherit;font-size:16px}.ssw .wsrch input:focus{outline:0;border-color:#F59E0B}'
		. '.ssw .wsn{color:#bdb8b1;font-size:14px}.ssw .wsn a{color:#F59E0B}.ssw .wc.hid,.ssw section.hid,.ssw .wpath.hid,.ssw .wnew.hid{display:none!important}'
		. '.ssw .wnew{margin:12px 0 0;padding:16px;border-radius:14px;background:#131B2E;border:1px solid #1A2540}.ssw .wnr{display:grid;grid-template-columns:repeat(auto-fill,minmax(min(100%,260px),1fr));gap:8px}'
		. '.ssw .wnw{display:flex;align-items:center;gap:10px;padding:10px;border-radius:12px;background:#090E17;border:1px solid #1A2540;color:#e6e2dc;text-decoration:none}.ssw .wnw:hover{border-color:#F59E0B}'
		. '.ssw .wnw b{display:block;font-size:14.5px;line-height:1.3;color:#fff}.ssw .wnw em{font-style:normal;font-size:12.5px;color:#F59E0B}.ssw .wnw .wi{flex:none;display:inline-flex;align-items:center;justify-content:center;width:34px;height:34px;border-radius:10px;background:rgba(224,153,0,.12);border:1px solid rgba(224,153,0,.3);color:#e09900}'
		. '.ssw .wc .wcv{display:flex;align-items:flex-end;height:64px;margin:-4px -4px 4px;padding:10px;border-radius:10px;background:var(--cv) ,linear-gradient(135deg,var(--c1),var(--c2))}'
		. '.ssw .wc .wcv .wi{background:rgba(9,14,23,.55);border-color:rgba(255,255,255,.18);color:#fff}'
		. '.ssw .t-producers{--c1:#3b2a0a;--c2:#7a4b06}.ssw .t-mixing{--c1:#10284a;--c2:#1f5f8b}.ssw .t-recording{--c1:#2a1440;--c2:#5b2a7a}.ssw .t-promotion{--c1:#3a1220;--c2:#8a2b3e}'
		. '.ssw .wc{--cv:url("data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%27240%27 height=%2764%27%3E%3Cpath d=%27M0 40 Q30 10 60 40 T120 40 T180 40 T240 40%27 fill=%27none%27 stroke=%27%23ffffff%27 stroke-opacity=%27.16%27 stroke-width=%272%27/%3E%3Cpath d=%27M0 50 Q30 26 60 50 T120 50 T180 50 T240 50%27 fill=%27none%27 stroke=%27%23ffffff%27 stroke-opacity=%27.09%27 stroke-width=%272%27/%3E%3C/svg%3E") right center/240px 64px no-repeat}'
		. 'html.ss-lite .ssw .wc .wcv{height:48px}'
		. '@media(max-width:767px){.ssw>nav.toc{padding:8px 16px}.ssw>nav.toc a{padding:6px 12px!important;font-size:13px!important}.ssw .wp-s{display:flex!important;overflow-x:auto;scroll-snap-type:x mandatory;scrollbar-width:none}.ssw .wp-s .st{flex:0 0 64%;scroll-snap-align:start}.ssw .wnr{display:flex!important;overflow-x:auto;scroll-snap-type:x mandatory;scrollbar-width:none}.ssw .wnr .wnw{flex:0 0 78%;scroll-snap-align:start}.ssw div.grid .card.wc{flex-basis:78%}.ssw .sh h2{font-size:22px}.ssw section{margin-top:22px!important}}</style>' /* 22.12 Designer's mock (reports/designer/forum-wiki/): each topic = one calm list, a row per guide — icon, title, the whole
		   one-line description, minutes on the right; no covers, no «Start here» / «New in the wiki» blocks (the «New» badge stays) */
		. '<style id="ss-wiki-mock">.ssw .wnew{display:none!important}'
		/* 22.12 designer: «Start here» stays — one compact line (entry for beginners) */
		. '.ssw .wpath{display:flex!important;flex-wrap:wrap;align-items:center;gap:8px;margin:12px 0 4px!important;padding:0!important;background:transparent!important;border:0!important}.ssw .wpath .wp-t{display:inline!important;margin:0 4px 0 0!important;font:700 13px "Exo 2",Roboto,sans-serif!important;color:#93a0b4!important}'
		. '.ssw .wpath .wp-s{display:flex!important;flex-wrap:wrap;gap:6px;overflow:visible!important}.ssw .wpath .st{flex:none!important;gap:6px!important;height:34px;padding:0 10px 0 6px!important;border-radius:6px!important;background:#0d121d!important;border:1px solid #1f2838!important}.ssw .wpath .st .wi{display:none!important}.ssw .wpath .sn{width:20px!important;height:20px!important;font-size:11px!important}.ssw .wpath .sx{font:600 13px "Exo 2",Roboto,sans-serif!important}'
		. '@media(max-width:640px){.ssw .wpath{flex-wrap:nowrap;overflow-x:auto;scrollbar-width:none}.ssw .wpath .wp-s{flex-wrap:nowrap}}'
		. '.ssw div.grid,.ssw div.grid.few{display:block!important;overflow:visible!important;border:1px solid #1f2838;border-radius:8px;background:#0d121d;padding:0!important}'
		. '.ssw div.grid .card.wc{display:grid!important;grid-template-columns:36px minmax(0,1fr) auto;column-gap:14px;row-gap:3px;align-items:start;padding:14px 16px!important;margin:0!important;border:0!important;border-top:1px solid #1f2838!important;border-radius:0!important;background:transparent!important;box-shadow:none!important;min-height:0;flex:none!important}'
		. '.ssw div.grid .card.wc:first-child{border-top:0!important}.ssw div.grid .card.wc:hover{background:#121927!important}'
		. '.ssw .wc .wcv{display:contents}.ssw .wc .wi{grid-column:1;grid-row:1/3;width:36px!important;height:36px!important;border-radius:6px!important;background:rgba(245,158,11,.12)!important;border:0!important;color:#f59e0b!important}'
		. '.ssw .wc>b{grid-column:2;grid-row:1;font:700 17px/1.3 "Exo 2",Roboto,sans-serif;color:#e6eaf1}'
		. '.ssw div.grid .card .ws{grid-column:2;grid-row:2;display:block!important;-webkit-line-clamp:unset;overflow:visible;color:#93a0b4!important;font-size:14.5px!important;line-height:1.5}'
		. '.ssw .wc .wm{grid-column:3;grid-row:1;margin:0!important;color:#93a0b4!important;font-weight:400!important;font-size:13px!important;white-space:nowrap}'
		. '@media(max-width:640px){.ssw div.grid .card.wc{grid-template-columns:32px minmax(0,1fr);padding:12px!important;column-gap:10px}.ssw .wc .wi{width:32px!important;height:32px!important;grid-row:1/4}.ssw .wc>b{font-size:16px}.ssw .wc .wm{grid-column:2;grid-row:3}}</style>';
	/* 24.12 Designer (owner, iPhone screenshot: «значками, адаптируй, липкое содержание, по приоритетам»): topic tabs = icon + short name
	   in one scrolling row (full name stays in title/aria-label); «Start here» = its own line with a flag icon, steps full width; cards: icon
	   top-left, one-line description, clock before the minutes. CSS only + markup of the tabs, no requests. Off: ?ss_wiki_d2=0 */
	if ( ! ( isset( $_GET['ss_wiki_d2'] ) && '0' === $_GET['ss_wiki_d2'] ) ) {
		$short = array( 'producers' => array( 'sliders', 'Ableton' ), 'mixing' => array( 'wave', 'Mixing' ), 'recording' => array( 'mic', 'Recording' ), 'promotion' => array( 'flag', 'Promotion & DJ' ) );
		$html = preg_replace_callback( '#(<nav class="toc"[^>]*>)(.*?)(</nav>)#s', function ( $m ) use ( $short ) {
			return $m[1] . preg_replace_callback( '#<a([^>]*href="[^"]*\#(producers|mixing|recording|promotion)"[^>]*)>(.*?)</a>#s', function ( $a ) use ( $short ) {
				$full = trim( wp_strip_all_tags( $a[3] ) ); $sh = $short[ $a[2] ];
				return '<a' . $a[1] . ' title="' . esc_attr( $full ) . '" aria-label="' . esc_attr( $full ) . '"><span class="ti">' . ss_wiki_icon( $sh[0] ) . '</span>' . esc_html( ss_wiki_t( $sh[1] ) ) . '</a>';
			}, $m[2] ) . $m[3];
		}, $html, 1 );
		$html = str_replace( '<b class="wp-t">', '<b class="wp-t"><span class="ti">' . ss_wiki_icon( 'flag' ) . '</span>', $html );
		$css .= '<style id="ss-wiki-d2">'
			. '.ssw>nav.toc{display:flex;gap:6px;overflow-x:auto;scrollbar-width:none}.ssw>nav.toc::-webkit-scrollbar{display:none}'
			. '.ssw>nav.toc a{display:inline-flex!important;align-items:center;gap:7px;white-space:nowrap;height:38px;padding:0 13px!important;border-radius:6px!important}'
			. '.ssw .ti{display:inline-flex;width:18px;height:18px;flex:none}.ssw .ti svg{width:18px;height:18px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}'
			. '.ssw>nav.toc a .ti{color:#F59E0B}.ssw>nav.toc a.on .ti{color:#090E17}'
			/* «Start here»: label line + steps full width (4 on PC, 2 per row on phones) */
			. '.ssw .wpath{display:block!important;margin:14px 0 6px!important;overflow:visible!important}'
			. '.ssw .wpath .wp-t{display:flex!important;align-items:center;gap:8px;margin:0 0 8px!important;font:700 15px "Exo 2",Roboto,sans-serif!important;color:#e6eaf1!important}.ssw .wpath .wp-t .ti{color:#F59E0B}'
			. '.ssw .wpath .wp-s{display:grid!important;grid-template-columns:repeat(4,minmax(0,1fr));gap:8px!important;overflow:visible!important}'
			. '.ssw .wpath .st{height:auto!important;min-height:44px;padding:8px 10px!important;width:auto!important}.ssw .wpath .sx{white-space:normal;line-height:1.25}'
			. '@media(max-width:767px){.ssw .wpath .wp-s{grid-template-columns:1fr 1fr!important;display:grid!important}.ssw .wpath .st{flex:none!important}}'
			/* cards: icon pinned top-left, one-line description, clock icon before minutes */
			. '.ssw .wc .wi{align-self:start!important;margin:2px 0 0!important}.ssw div.grid .card .ws{white-space:nowrap;overflow:hidden!important;text-overflow:ellipsis}'
			. '.ssw .wc .wm{display:inline-flex!important;align-items:center;gap:5px}.ssw .wc .wm:before{content:"";width:14px;height:14px;flex:none;background:currentColor;'
			. '-webkit-mask:url("data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 24 24%27 fill=%27none%27 stroke=%27%23000%27 stroke-width=%272%27 stroke-linecap=%27round%27%3E%3Ccircle cx=%2712%27 cy=%2712%27 r=%279%27/%3E%3Cpath d=%27M12 7v5l3 2%27/%3E%3C/svg%3E") center/contain no-repeat;'
			. 'mask:url("data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 24 24%27 fill=%27none%27 stroke=%27%23000%27 stroke-width=%272%27 stroke-linecap=%27round%27%3E%3Ccircle cx=%2712%27 cy=%2712%27 r=%279%27/%3E%3Cpath d=%27M12 7v5l3 2%27/%3E%3C/svg%3E") center/contain no-repeat}'
			/* headings: one H2 size for topics */
			. '.ssw section .sh h2{font:800 22px/1.2 "Exo 2",Roboto,sans-serif!important;margin:0!important}@media(max-width:640px){.ssw section .sh h2{font-size:19px!important}.ssw section .sh .ic{width:36px;height:36px}}'
			/* topic bar on top of the wiki box: PC — top edge of the card; phones — full width right under the header, one 44 px row */
			. '.ssw>nav.toc:first-child{margin:-36px 0 18px!important;border-radius:30px 30px 0 0;padding:10px 24px!important}'
			/* phones (owner: «отступы большие… с A31 чтобы нормально выглядело»): no outer card, 12 px side margins, tighter blocks */
			. '@media(max-width:600px){.l-section:has(.ssw){padding:0 12px 20px!important}html body div.ssw{border:0!important;background:none!important;border-radius:0!important;padding:0 0 20px!important;box-shadow:none!important}' /* html body: the wiki page has its own .ssw{padding…!important} later in the content */
			. '.ssw>nav.toc:first-child{margin:0 -12px 10px!important;border-radius:0;padding:6px 12px!important;min-height:44px;box-sizing:border-box;align-items:center}.ssw>nav.toc a{height:32px}'
			. '.ssw .hero{padding:0 0 10px!important;margin:0 0 10px!important}.ssw .hero .kick{font-size:11px;margin-bottom:2px}.ssw .hero h1{font-size:24px!important;padding-top:2px!important;margin-bottom:4px!important}'
			. '.ssw .hero .lead{font-size:15px!important;line-height:1.45!important;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden}'
			. '.ssw .wsrch{margin-top:10px!important}.ssw .wsrch input{height:42px}.ssw .wpath{margin:10px 0 4px!important}.ssw section{margin-bottom:16px!important;padding-top:4px}'
			. '.ssw section .sh{margin-bottom:6px}.ssw section .cd{font-size:14px!important;line-height:1.45;margin:0 0 8px!important}.ssw section .soon{padding:10px 12px!important;margin:0 0 10px!important;font-size:14px}'
			. '.ssw div.grid .card.wc{padding:12px!important}}'
			. '</style>';
	}
	/* highlight the current topic: IntersectionObserver + rAF, no timers; no ampersands (wptexturize). 09.12: the menu sticks under the header's BOTTOM edge (admin bar for logged-in people was ignored) */
	$js = '<script>(function(){function go(){var w=document.querySelector(".ssw"),n=w?w.querySelector(".ssw>nav.toc"):null;if(!n||!window.IntersectionObserver)return;'
		. 'var H=document.getElementById("ssg"),hb=H?Math.max(0,Math.round(H.getBoundingClientRect().bottom)):0;w.style.setProperty("--ssw-top",hb+"px");'
		. 'var L=[].slice.call(n.querySelectorAll("a")),m={},cur,raf=0;L.forEach(function(a){m[a.hash.slice(1)]=a});'
		/* 09.12: the active topic = the last section whose top has passed under the menu; none while the hero is on screen
		   (on load the LAST item was lit and the phone menu scrolled to its end) */
		. 'var S=[].slice.call(w.querySelectorAll("section[id]")),last=null;n.scrollLeft=0;function pick(){raf=0;var G=document.getElementById("ssg"),band=Math.max((G?Math.max(0,G.getBoundingClientRect().bottom):0)+n.offsetHeight+24,innerHeight*.35),a=null;'
		. 'if(G)w.style.setProperty("--ssw-top",Math.max(0,Math.round(G.getBoundingClientRect().bottom))+"px");S.forEach(function(s){if(s.offsetHeight>0?s.getBoundingClientRect().top<=band:false)a=m[s.id]});'
		. 'if(a===last)return;last=a;L.forEach(function(x){x.classList.toggle("on",x===a)});n.scrollTo({left:a?Math.max(0,a.offsetLeft-16):0})}'
		. 'var io=new IntersectionObserver(function(){if(!raf)raf=requestAnimationFrame(pick)},{threshold:[0,1]});S.forEach(function(s){io.observe(s)});addEventListener("scroll",function(){if(!raf)raf=requestAnimationFrame(pick)},{passive:true})}'
		. 'if(document.readyState==="complete")go();else addEventListener("load",go)})()</script>';
	return $css . $html . $js . $sjs;
}
add_filter( 'the_content', function ( $html ) {
	if ( is_admin() || false === strpos( $html, '<div class="ssw">' ) || false === strpos( $html, 'class="card"' ) ) return $html;
	if ( isset( $_GET['ss_wiki'] ) && '0' === $_GET['ss_wiki'] ) return $html;
	return ss_wiki_index( $html );
}, 50 );

/* ---------- 09.12.2026 wiki article: author line, product with cover + demo play, Related articles ----------
   No new requests per visitor: hub data and product data come from 12 h transients; the demo loads only on a click
   (site player SSP, fallback new Audio). Off: ?ss_wiki_art=0 */
function ss_wiki_product( $slug ) {
	$key = 'ss_wiki_p_' . md5( $slug );
	$c = get_transient( $key );
	if ( is_array( $c ) ) return $c;
	$c = array();
	$p = get_page_by_path( $slug, OBJECT, 'product' );
	if ( $p && 'publish' === $p->post_status && function_exists( 'wc_get_product' ) && ( $w = wc_get_product( $p->ID ) ) ) {
		$mp3 = function_exists( 'ss_product_mp3' ) ? ss_product_mp3( $p->ID, $p->post_excerpt . ' ' . $p->post_content ) : '';
		$fmt = wp_get_post_terms( $p->ID, 'product-format', array( 'fields' => 'names' ) );
		$c = array( 'id' => $p->ID, 't' => get_the_title( $p ), 'u' => get_permalink( $p ), 'img' => (string) get_the_post_thumbnail_url( $p->ID, 'woocommerce_thumbnail' ),
			'th' => (string) get_the_post_thumbnail_url( $p->ID, 'thumbnail' ), 'mp3' => $mp3, 'pr' => trim( html_entity_decode( wp_strip_all_tags( $w->get_price_html() ), ENT_QUOTES, 'UTF-8' ) ),
			'f' => is_wp_error( $fmt ) || ! $fmt ? '' : (string) $fmt[0] );
	}
	set_transient( $key, $c, 12 * HOUR_IN_SECONDS );
	return $c;
}
/* ---------- 09.12.2026 automatic voicing (owner: «озвучка автоматическая … при добавлении новой статьи») ----------
   The Copywriter puts a spoken «podcast» text in the page meta ss_tts_script. On save of a published wiki article the site only
   stores ss_tts_need = short hash of that text (no outside requests, no heavy work). The robot .github/workflows/wiki-voice.yml
   reads /wp-json/ss/v1/tts-queue once a night (one light request), voices what changed and uploads the mp3 + index.json by FTP.
   No ss_tts_script → the article is not voiced. */
function ss_wiki_hubs() {
	$h = array( 2133 );
	if ( function_exists( 'pll_get_post_translations' ) ) $h = array_values( array_unique( array_map( 'intval', array_merge( $h, (array) pll_get_post_translations( 2133 ) ) ) ) );
	return $h;
}
/* 10.12 fix: the queue computes the hash itself, so a save / meta change only clears the cached queue. Called directly — the earlier
   do_action( 'save_post_page', 2 args ) broke WooCommerce's own 3-argument save_post_page hook (fatal on an MCP meta update). */
function ss_tts_touch( $id ) {
	$p = get_post( (int) $id );
	if ( $p && in_array( (int) $p->post_parent, ss_wiki_hubs(), true ) ) delete_transient( 'ss_tts_queue3' );
}
add_action( 'save_post_page', function ( $id ) { ss_tts_touch( $id ); }, 30, 1 );
foreach ( array( 'updated_post_meta', 'added_post_meta', 'deleted_post_meta' ) as $ss_h ) {
	add_action( $ss_h, function ( $mid, $id, $key ) { if ( 'ss_tts_script' === $key ) ss_tts_touch( $id ); }, 10, 3 );
}
add_action( 'rest_api_init', function () {
	/* open endpoint (bots may call it): answer from a 12 h transient, cleared when any wiki page is saved; only PUBLISHED
	   children of the wiki hubs (EN 2133 + its translations) that have a spoken script */
	register_rest_route( 'ss/v1', '/tts-queue', array( 'methods' => 'GET', 'permission_callback' => '__return_true', 'callback' => function () {
		$out = get_transient( 'ss_tts_queue3' );
		if ( ! is_array( $out ) ) {
			$out = array();
			foreach ( get_posts( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_parent__in' => ss_wiki_hubs(), 'posts_per_page' => 300, 'meta_key' => 'ss_tts_script', 'no_found_rows' => true ) ) as $p ) {
				/* 10.12: hash computed here from the script itself — no dependence on when the page was saved */
				$sc = trim( (string) get_post_meta( $p->ID, 'ss_tts_script', true ) ); if ( '' === $sc ) continue;
				$out[] = array( 'id' => $p->ID, 'slug' => $p->post_name, 'lang' => function_exists( 'pll_get_post_language' ) ? (string) pll_get_post_language( $p->ID ) : 'en',
					'title' => get_the_title( $p ), 'hash' => substr( md5( $sc ), 0, 10 ), 'script' => $sc,
					'anchors' => preg_match_all( '#<h[23][^>]*\sid="([A-Za-z0-9_-]+)"#', (string) $p->post_content, $hm ) ? array_values( array_unique( $hm[1] ) ) : array() ); /* read-along: section ids in order */
			}
			set_transient( 'ss_tts_queue3', $out, 12 * HOUR_IN_SECONDS );
		}
		$r = new WP_REST_Response( $out ); $r->header( 'Cache-Control', 'public, max-age=600' ); return $r;
	} ) );
} );
function ss_wiki_audio() {
	static $a = null;
	if ( null !== $a ) return $a;
	$f = WP_CONTENT_DIR . '/uploads/wiki-audio/index.json'; /* {"<post id>": {"f": "<slug>-<hash>.mp3", "s": seconds, "h": hash}} — written by the robot over FTP */
	$a = is_readable( $f ) ? (array) json_decode( (string) file_get_contents( $f ), true ) : array();
	return $a;
}
function ss_wiki_article_extra( $html ) {
	if ( isset( $_GET['ss_wiki_art'] ) && '0' === $_GET['ss_wiki_art'] ) return $html;
	if ( function_exists( 'pll_current_language' ) && ! in_array( pll_current_language(), array( 'en', 'uk' ), true ) ) return $html;
	$id = (int) get_queried_object_id(); $post = $id ? get_post( $id ) : null;
	if ( ! $post || ! $post->post_parent || false === strpos( $html, '<article class="ssa"' ) ) return $html;
	$me = get_permalink( $post ); $by = ss_wiki_auto( $post->post_parent ); $T = ss_wiki_topics();
	$mine = ''; $min = 0;
	foreach ( $by as $k => $items ) foreach ( $items as $it ) if ( $it['u'] === $me ) { $mine = $k; $min = (int) $it['m']; }
	if ( ! $min ) $min = max( 2, (int) round( str_word_count( wp_strip_all_tags( $post->post_content ) ) / 220 ) );
	/* 1. author line under the lead */
	$line = '<p class="wa"><span class="wav">S</span><span><b>' . esc_html( ss_wiki_t( 'Solid Sound studio' ) ) . '</b> · ' . esc_html( ss_wiki_t( 'updated' ) ) . ' ' . esc_html( get_the_modified_date( ss_wiki_uk() ? 'd.m.Y' : 'M j, Y', $post ) ) . ' · ' . $min . ' ' . esc_html( ss_wiki_t( 'min read' ) ) . '</span></p>';
	/* «Listen to article»: mp3 made at night by the robot .github/workflows/wiki-voice.yml (static file, read only on a click) */
	$A = ss_wiki_audio(); $k = (string) $post->ID; $listen = '';
	if ( isset( $A[ $k ]['f'], $A[ $k ]['s'] ) ) {
		$lm = max( 1, (int) ceil( $A[ $k ]['s'] / 60 ) ); $ico = (string) get_site_icon_url( 192 );
		$src = content_url( 'uploads/wiki-audio/' . basename( (string) $A[ $k ]['f'] ) );
		$listen = '<p class="wlp"><button type="button" class="wls" data-src="' . esc_url( $src ) . '" data-t="' . esc_attr( get_the_title( $post ) ) . '" data-i="' . esc_url( $ico ) . '" data-u="' . esc_url( $me ) . '"'
			. ' data-l="' . esc_attr( ss_wiki_t( 'Listen' ) . ' · ' . $lm . ' ' . ss_wiki_t( 'min' ) ) . '" data-p="' . esc_attr( ss_wiki_t( 'Pause' ) ) . '"'
			. ' data-id="' . (int) $post->ID . '" data-map="' . ( empty( $A[ $k ]['m'] ) ? '' : esc_url( content_url( 'uploads/wiki-audio/' . basename( (string) $A[ $k ]['m'] ) ) ) ) . '"'
			. ' data-lf="' . esc_attr( ss_wiki_t( 'Listen from here' ) ) . '" data-bt="' . esc_attr( ss_wiki_t( 'Back to text' ) ) . '" data-cf="' . esc_attr( ss_wiki_t( 'Continue from' ) ) . '"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 14v-2a8 8 0 0 1 16 0v2"/><rect x="3" y="14" width="4" height="6" rx="1.5"/><rect x="17" y="14" width="4" height="6" rx="1.5"/></svg>' . esc_html( ss_wiki_t( 'Listen' ) . ' · ' . $lm . ' ' . ss_wiki_t( 'min' ) ) . '</button></p>';
		$line .= $listen;
	}
	$c = 0; $html = preg_replace( '#(<p class="lead">.*?</p>)#s', '$1' . $line, $html, 1, $c );
	if ( ! $c ) $html = preg_replace( '#(</h1>)#', '$1' . $line, $html, 1 );
	/* 2. product block after the first call to action (product named in the article, else Kratos) */
	$slug = preg_match( '#href="[^"]*/product/([a-z0-9-]+)/#', $html, $m ) ? $m[1] : 'kratos';
	$P = ss_wiki_product( $slug );
	if ( $P ) {
		$tr = ' data-src="' . esc_url( $P['mp3'] ) . '" data-t="' . esc_attr( $P['t'] ) . '" data-i="' . esc_url( $P['th'] ) . '" data-u="' . esc_url( $P['u'] ) . '" data-pid="' . (int) $P['id'] . '"';
		$card = '<div class="wpc">' . ( $P['img'] ? '<a class="wpi" href="' . esc_url( $P['u'] ) . '"><img src="' . esc_url( $P['img'] ) . '" alt="' . esc_attr( $P['t'] ) . '" width="300" height="300" loading="lazy" decoding="async"></a>' : '' )
			. '<div class="wpt"><span class="wpk">' . esc_html( $P['f'] ? $P['f'] : ss_wiki_t( 'From our studio' ) ) . '</span><a class="wpn" href="' . esc_url( $P['u'] ) . '">' . esc_html( $P['t'] ) . '</a>'
			. ( $P['pr'] ? '<span class="wpr">' . esc_html( $P['pr'] ) . '</span>' : '' ) . '<span class="wpb">'
			. ( $P['mp3'] ? '<button type="button" class="wpp"' . $tr . ' data-l="' . esc_attr( ss_wiki_t( 'Play demo' ) ) . '" data-p="' . esc_attr( ss_wiki_t( 'Pause demo' ) ) . '" aria-label="' . esc_attr( ss_wiki_t( 'Play demo' ) . ': ' . $P['t'] ) . '"><i></i>' . esc_html( ss_wiki_t( 'Play demo' ) ) . '</button>' : '' )
			. '<a class="wpg" href="' . esc_url( add_query_arg( array( 'utm_source' => 'wiki', 'utm_medium' => 'article', 'utm_content' => 'product-card' ), $P['u'] ) ) . '">' . esc_html( ss_wiki_t( 'See it →' ) ) . '</a></span></div></div>';
		$c = 0; $html = preg_replace( '#(<div class="cta">.*?</div>)#s', '$1' . $card, $html, 1, $c );
		if ( ! $c ) $html = preg_replace( '#(<h2[^>]*id="faq")#', $card . '$1', $html, 1, $c );
		if ( ! $c ) $html = str_replace( '</article>', $card . '</article>', $html );
	}
	/* 3. Related articles: same topic first, then the rest */
	$pool = $mine ? $by[ $mine ] : array();
	foreach ( $T as $k => $t ) if ( $k !== $mine ) $pool = array_merge( $pool, $by[ $k ] );
	$rel = ''; $n = 0;
	foreach ( $pool as $it ) {
		if ( $it['u'] === $me || $n >= 3 ) continue; $n++;
		$rel .= '<a class="wrc" href="' . esc_url( $it['u'] ) . '"><span class="wi">' . ss_wiki_icon( 'dot' === $it['i'] ? 'book' : $it['i'] ) /* 24.12: no bare dot */ . '</span><b>' . esc_html( $it['t'] ) . '</b><span class="wm">' . (int) $it['m'] . ' ' . esc_html( ss_wiki_t( 'min read' ) ) . '</span></a>';
	}
	if ( $rel ) $html = preg_replace( '#</article>#', '<section class="wrel"><h2>' . esc_html( ss_wiki_t( 'Related articles' ) ) . '</h2><div class="wrg">' . $rel . '</div><p class="wall"><a href="' . esc_url( get_permalink( $post->post_parent ) ) . '">' . esc_html( ss_wiki_t( 'All wiki articles →' ) ) . '</a></p></section></article>', $html, 1 );
	$css = '<style id="ss-wiki-art">'
		. '.ssa .wa{display:flex;align-items:center;gap:10px;margin:6px 0 18px;font-size:14px;color:#a9a39b}.ssa .wa b{color:#e6e2dc;font-weight:600}'
		. '.ssa .wav{flex:none;width:30px;height:30px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;background:#e09900;color:#111;font-weight:800;font-size:14px}'
		. '.ssa .wpc{display:flex;gap:16px;align-items:center;margin:16px 0 26px;padding:14px;border-radius:16px;background:#1c1a18;border:1px solid rgba(224,153,0,.3)}'
		. '.ssa .wpi{flex:none;width:120px;height:120px;border-radius:12px;overflow:hidden;background:#111}.ssa .wpi img{width:100%;height:100%;object-fit:cover;display:block;margin:0}'
		. '.ssa .wpt{display:flex;flex-direction:column;gap:4px;min-width:0}.ssa .wpk{font-size:12px;letter-spacing:.08em;text-transform:uppercase;color:#e09900;font-weight:700}'
		. '.ssa a.wpn{color:#fff;font-size:19px;font-weight:700;text-decoration:none}.ssa .wpr{color:#d6d1ca;font-size:15px}'
		. '.ssa .wpb{display:flex;flex-wrap:wrap;gap:10px;margin-top:6px;align-items:center}'
		. '.ssa .wpp{display:inline-flex;align-items:center;gap:8px;padding:9px 14px;border-radius:999px;border:0;background:#e09900;color:#111;font:inherit;font-size:15px;font-weight:700;cursor:pointer}'
		. '.ssa .wpp i{width:0;height:0;border-left:10px solid #111;border-top:6px solid transparent;border-bottom:6px solid transparent}'
		. '.ssa .wpp.on i{width:10px;height:12px;border:0;border-left:3px solid #111;border-right:3px solid #111;box-sizing:border-box}'
		. '.ssa a.wpg{color:#e09900;font-weight:600;text-decoration:none}'
		. '.ssa .wlp{margin:-6px 0 18px}.ssa .wls{display:inline-flex;align-items:center;gap:8px;padding:9px 16px;border-radius:999px;border:1px solid rgba(224,153,0,.55);background:rgba(224,153,0,.1);color:#f3b33d;font:inherit;font-size:15px;font-weight:700;cursor:pointer}'
		. '.ssa .wls:hover,.ssa .wls.on{background:#e09900;color:#111;border-color:#e09900}'
		/* 10.12 read-along: sticky bar above the bottom menu / player, highlighted section */
		. '.wlb{position:fixed;left:50%;transform:translateX(-50%);bottom:var(--wlb-b,16px);z-index:60;display:flex;gap:6px;padding:5px;border-radius:999px;background:rgba(17,24,39,.94);border:1px solid rgba(224,153,0,.5);box-shadow:0 8px 24px rgba(0,0,0,.35);max-width:calc(100vw - 24px)}'
		. '.wlb[hidden]{display:none}.wlb button{border:0;border-radius:999px;padding:9px 14px;font:700 14px/1 inherit;font-family:inherit;cursor:pointer;white-space:nowrap}.wlb .wlb-p{background:#e09900;color:#111;min-width:44px}.wlb .wlb-b{background:transparent;color:#f3b33d}.wlb button[hidden]{display:none}'
		. '.ssa .wl-now{background:rgba(224,153,0,.10);box-shadow:-10px 0 0 rgba(224,153,0,.10),inset 3px 0 0 #e09900;border-radius:8px;transition:background .3s}'
		. '@media(max-width:700px){.wlb button{padding:8px 12px;font-size:13px}}html.ss-lite .wlb{box-shadow:none;background:#111827}html.ss-lite .ssa .wl-now{transition:none}'
		. '.ssa .wrel{margin-top:34px;padding-top:22px;border-top:1px solid rgba(255,255,255,.08)}.ssa .wrel h2{margin:0 0 14px}'
		. '.ssa .wrg{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px}'
		. '.ssa .wrc{display:flex;flex-direction:column;gap:8px;padding:14px;border-radius:14px;background:#1c1a18;border:1px solid rgba(255,255,255,.08);text-decoration:none;color:#e6e2dc}'
		. '.ssa .wrc:hover{border-color:#e09900}.ssa .wrc b{color:#fff;font-size:16px;line-height:1.3}.ssa .wrc .wm{font-size:13px;color:#e09900}.ssa .wall{margin:14px 0 0}.ssa .wall a{color:#e09900}'
		. '@media(max-width:700px){.ssa .wrg{grid-template-columns:1fr}.ssa .wrc{flex-direction:row;align-items:center;gap:12px}.ssa .wrc .wm{display:none}.ssa .wpi{width:92px;height:92px}.ssa .wpc{gap:12px;padding:12px}.ssa a.wpn{font-size:17px}}'
		. '</style>';
	/* one small script for «Play demo» and «Listen»: site player SSP (Media Session comes from it), fallback new Audio; label from data-l / data-p */
	$js = ( $P && $P['mp3'] ) || $listen ? '<script>(function(){var au,ab;function tr(b){return{pid:b.getAttribute("data-pid"),src:b.getAttribute("data-src"),t:b.getAttribute("data-t"),a:"Solid Sound",i:b.getAttribute("data-i"),u:b.getAttribute("data-u")}}'
		. 'function cur(){var s=window.SSP?SSP.state:null;return s?(s.cur?String(s.cur.src):""):""}'
		. 'function paint(){var pl=document.querySelector(".ssp.is-playing"),c=cur();[].forEach.call(document.querySelectorAll(".ssa .wpp,.ssa .wls"),function(b){var on=au?(ab===b?!au.paused:false):(pl?b.getAttribute("data-src")===c:false);b.classList.toggle("on",on);b.lastChild.nodeValue=b.getAttribute(on?"data-p":"data-l")})}'
		. 'document.addEventListener("click",function(e){var b=e.target.closest?e.target.closest(".ssa .wpp,.ssa .wls"):null;if(!b)return;e.preventDefault();'
		. 'if(window.SSP){try{if(cur()===b.getAttribute("data-src")){if(SSP.toggle)SSP.toggle()}else SSP.play(tr(b),[tr(b)],null)}catch(x){}return}'
		. 'if(!au){au=new Audio();au.preload="none";au.addEventListener("play",paint);au.addEventListener("pause",paint)}if(ab===b){if(au.paused)au.play();else au.pause();return}ab=b;au.src=b.getAttribute("data-src");au.play()});'
		. 'document.addEventListener("ssp:state",paint)})()</script>' : '';
	if ( $listen ) $js .= ss_wiki_readalong_js();
	/* 24.12 Designer (owner: «липкое содержание»): sticky «Contents» in every wiki article, built in the browser from the article's own
	   H2 ids (no server work). Phones: one 44 px bar right under the header — «Contents · current section», tap = list. PC with room on the
	   right: the same list as a sticky column next to the text. Current section lit by IntersectionObserver, no timers. Off: ?ss_wiki_toc=0 */
	if ( ! ( isset( $_GET['ss_wiki_toc'] ) && '0' === $_GET['ss_wiki_toc'] ) ) {
		$css .= '<style id="ss-wiki-toc">.sswt{position:sticky;top:var(--sswt-top,0px);z-index:45;margin:0 0 14px;background:#090E17;border-bottom:1px solid #1A2540;font-family:"Exo 2",Roboto,sans-serif}'
			. '.sswt>button{display:flex;align-items:center;gap:8px;width:100%;min-height:44px;padding:0 14px;border:0;background:none;color:#e6eaf1;font:700 14px "Exo 2",Roboto,sans-serif;text-align:left;cursor:pointer}'
			. '.sswt>button svg{flex:none;width:18px;height:18px;fill:none;stroke:#F59E0B;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}'
			. '.sswt>button .cur{flex:1;min-width:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;color:#93a0b4;font-weight:600}.sswt>button .ch{transition:transform .15s}.sswt.open>button .ch{transform:rotate(180deg)}'
			. '.sswt ol{display:none;margin:0;padding:4px 0 10px;list-style:none;max-height:60vh;overflow:auto;counter-reset:t}.sswt.open ol{display:block}'
			. '.sswt li a{display:block;padding:9px 14px 9px 40px;color:#cbd3df;text-decoration:none;font:600 14.5px/1.35 "Exo 2",Roboto,sans-serif;position:relative}'
			. '.sswt li a:before{counter-increment:t;content:counter(t);position:absolute;left:14px;top:9px;width:18px;text-align:right;color:#64748B;font-size:12.5px}'
			. '.sswt li a.on{color:#F59E0B}.sswt li a.on:before{color:#F59E0B}'
			. '.sswt.side{width:240px!important}@media(max-width:600px){article.ssa h1{font-size:26px!important;line-height:1.2!important}}'
			. 'article.ssa h2[id]{scroll-margin-top:calc(var(--sswt-top,0px) + 60px)}'
			/* PC with room on the right: fixed column next to the article, list always open */
			. '.sswt.side{position:fixed;margin:0;width:240px;border:1px solid #1A2540;border-radius:8px;background:#0d121d}.sswt.side>button{pointer-events:none}.sswt.side>button .ch,.sswt.side>button .cur{display:none}.sswt.side ol{display:block;max-height:calc(100vh - var(--sswt-top,0px) - 90px)}'
			. 'html.ss-lite .sswt>button .ch{transition:none}</style>';
		$js .= '<script>(function(){var A=document.querySelector("article.ssa");if(!A||!window.IntersectionObserver)return;'
			. 'var H=[].slice.call(A.querySelectorAll("h2[id]")).filter(function(h){return h.offsetParent&&h.textContent.trim()});if(H.length<3)return;'
			. 'var B=document.createElement("nav");B.className="sswt";B.setAttribute("aria-label","Contents");'
			. 'B.innerHTML="<button type=button aria-expanded=false><svg viewBox=\"0 0 24 24\"><path d=\"M8 6h13M8 12h13M8 18h13M3.5 6h.01M3.5 12h.01M3.5 18h.01\"/></svg>Contents<span class=cur></span><svg class=ch viewBox=\"0 0 24 24\"><path d=\"M6 9l6 6 6-6\"/></svg></button><ol></ol>";'
			. 'var O=B.querySelector("ol"),btn=B.querySelector("button"),cur=B.querySelector(".cur"),L=[];'
			. 'H.forEach(function(h){var li=document.createElement("li"),a=document.createElement("a");a.href="#"+h.id;a.textContent=h.textContent.trim();li.appendChild(a);O.appendChild(li);L.push(a)});'
			. 'A.insertBefore(B,A.firstChild);'
			. 'btn.addEventListener("click",function(){var o=B.classList.toggle("open");btn.setAttribute("aria-expanded",o)});'
			. 'O.addEventListener("click",function(e){if(e.target.closest("a")&&!B.classList.contains("side")){B.classList.remove("open");btn.setAttribute("aria-expanded",false)}});'
			. 'var raf=0;function place(){raf=0;var G=document.getElementById("ssg"),t=G?Math.max(0,Math.round(G.getBoundingClientRect().bottom)):0;document.documentElement.style.setProperty("--sswt-top",t+"px");'
			. 'var T=A.querySelector("p.lead")||H[0],r=T.getBoundingClientRect(),room=innerWidth-r.right;if(innerWidth>=1200&&room>=280){B.classList.add("side");B.style.width="";B.style.marginLeft="";B.style.marginTop="";delete B.dataset.g;B.style.left=Math.round(r.right+24)+"px";B.style.top=(t+16)+"px"}else{B.classList.remove("side");B.style.left="";B.style.top="";B.style.marginLeft="0";B.style.width=innerWidth+"px";B.style.marginLeft=(-Math.round(B.getBoundingClientRect().left))+"px";B.style.marginRight="0";if(!B.dataset.g){B.style.marginTop="0";var g=Math.round(B.getBoundingClientRect().top+scrollY-t);if(g>0&&g<140)B.style.marginTop=(-g)+"px";B.dataset.g=1}}}'
			. 'function later(){if(!raf)raf=requestAnimationFrame(place)}addEventListener("resize",later);addEventListener("load",later);later();'
			. 'var vis={};var io=new IntersectionObserver(function(es){es.forEach(function(e){vis[e.target.id]=e.isIntersecting});var on=null;'
			. 'for(var i=0;i<H.length;i++){if(H[i].getBoundingClientRect().top<innerHeight*.3)on=i}L.forEach(function(a,i){a.classList.toggle("on",i===on)});cur.textContent=on===null?"":"· "+L[on].textContent},{rootMargin:"0px 0px -60% 0px"});'
			. 'H.forEach(function(h){io.observe(h)});addEventListener("scroll",function(){if(!raf)raf=requestAnimationFrame(function(){raf=0;var on=null;for(var i=0;i<H.length;i++){if(H[i].getBoundingClientRect().top<innerHeight*.3)on=i}L.forEach(function(a,i){a.classList.toggle("on",i===on)});cur.textContent=on===null?"":"· "+L[on].textContent})},{passive:true})})()</script>';
	}
	return $css . $html . $js;
}
/* 10.12.2026 read-along (owner: like ElevenReader / Speechify): «▶ Listen from here» plays from the section on screen, «📖 Back to text» scrolls
   to the section being read and lights it. All in the browser: the time map (<mp3>.json, written by the voice robot) is fetched only on the
   first press; highlight follows the player's timeupdate (no timers); the position is kept in localStorage («Continue from 2:15»). */
function ss_wiki_readalong_js() {
	return '<script>(function(){var B=document.querySelector(".ssa .wls");if(!B)return;var A=B.closest(".ssa"),src=B.getAttribute("data-src"),mapU=B.getAttribute("data-map"),key="ss_wl_"+B.getAttribute("data-id"),map=null,now=null,lastS=0,vis=false,'
		. 'H=[].slice.call(A.querySelectorAll("h2[id],h3[id]")),bar=document.createElement("div");bar.className="wlb";bar.hidden=true;'
		. 'bar.innerHTML="<button type=\"button\" class=\"wlb-p\"></button><button type=\"button\" class=\"wlb-b\"></button>";document.body.appendChild(bar);var P=bar.firstChild,Bk=bar.lastChild;'
		. 'function mine(){var s=window.SSP?SSP.state:null;return s?(s.cur?String(s.cur.src)===src:false):false}'
		. 'function playing(){return document.querySelector(".ssp.is-playing")?mine():false}'
		. 'function T(){return window.SSP?(SSP.time?SSP.time():0):0}'
		. 'function fmt(t){t=Math.floor(t);return Math.floor(t/60)+":"+("0"+t%60).slice(-2)}'
		. 'function saved(){try{return +localStorage.getItem(key)||0}catch(e){return 0}}function save(t){try{localStorage.setItem(key,String(Math.floor(t)))}catch(e){}}'
		. 'function loadMap(){if(map)return Promise.resolve(map);if(!mapU){map=[];return Promise.resolve(map)}return fetch(mapU).then(function(r){return r.json()}).then(function(j){map=j?(j.m||[]):[];return map}).catch(function(){map=[];return map})}'
		. 'function onScreen(){var y=innerHeight*0.4,c=null;H.forEach(function(h){if(h.getBoundingClientRect().top<y)c=h});return c}'
		. 'function tOf(h){if(!h)return 0;for(var i=H.indexOf(h);i>=0;i--){for(var j=0;j<map.length;j++)if(map[j].a===H[i].id)return map[j].t}return 0}'
		. 'function aAt(t){var a=null;map.forEach(function(m){if(m.t<=t+0.3)a=m.a});return a}'
		. 'function mark(id){if(now===id)return;var o=now?document.getElementById(now):null;if(o)o.classList.remove("wl-now");now=id;var n=id?document.getElementById(id):null;if(n)n.classList.add("wl-now")}'
		. 'function trk(){return{pid:"",src:src,t:B.getAttribute("data-t"),a:"Solid Sound",i:B.getAttribute("data-i"),u:B.getAttribute("data-u")}}'
		. 'function start(t){if(!window.SSP)return;if(!mine())SSP.play(trk(),[trk()],null);else if(!playing())SSP.toggle();if(SSP.seek)SSP.seek(t)}'
		. 'function place(){var b=innerHeight;[document.getElementById("ssg-bar"),document.querySelector(".ssp")].forEach(function(x){if(!x)return;var r=x.getBoundingClientRect();if(r.height){if(r.top<b)b=r.top}});bar.style.setProperty("--wlb-b",Math.max(12,innerHeight-b+10)+"px")}'
		. 'function paint(){var pl=playing(),sv=saved();P.textContent=pl?"⏸":"▶ "+B.getAttribute("data-lf");Bk.textContent=pl?"📖 "+B.getAttribute("data-bt"):B.getAttribute("data-cf")+" "+fmt(sv);Bk.hidden=pl?false:sv<10;bar.hidden=pl?false:!vis;if(!bar.hidden)place()}'
		. 'P.addEventListener("click",function(){if(playing()){SSP.toggle();return}loadMap().then(function(){start(tOf(onScreen()))})});'
		. 'Bk.addEventListener("click",function(){if(!playing()){var sv=saved();loadMap().then(function(){start(sv)});return}loadMap().then(function(){var a=aAt(T()),el=a?document.getElementById(a):A,G=document.getElementById("ssg"),off=(G?G.getBoundingClientRect().bottom:0)+16;'
		. 'window.scrollTo({top:el.getBoundingClientRect().top+scrollY-off,behavior:document.documentElement.classList.contains("ss-lite")?"auto":"smooth"});mark(a)})});'
		. 'if(window.IntersectionObserver)new IntersectionObserver(function(e){vis=!e[0].isIntersecting;if(vis)vis=e[0].boundingClientRect.top<0;paint()}).observe(B);'
		. 'document.addEventListener("ssp:state",function(){paint();if(!mine())mark(null)});'
		. 'function hook(){if(!window.SSP)return false;if(!SSP.el)return true;SSP.el.addEventListener("timeupdate",function(){if(!mine())return;var t=T();if(Math.abs(t-lastS)>=5){lastS=t;save(t)}if(map)mark(aAt(t))});SSP.el.addEventListener("pause",function(){if(mine())save(T())});SSP.el.addEventListener("ended",function(){if(mine()){save(0);mark(null)}});return true}'
		. 'if(!hook())addEventListener("load",hook);addEventListener("resize",function(){if(!bar.hidden)place()},{passive:true});paint()})()</script>';
}
add_filter( 'the_content', function ( $html ) {
	if ( is_admin() || ! is_page() || false === strpos( $html, '<article class="ssa"' ) ) return $html;
	return ss_wiki_article_extra( $html );
}, 60 );

/* 23.12 («Задачи»: /ua/wiki/ opened the English wiki) the language hubs live at /ua/wiki-ua/, /de/wiki-de/ … (Polylang slugs);
   /ua/wiki/ is a guessed address and WordPress sent it to /en/wiki/. Send /xx/wiki/… to that language's hub instead. */
add_action( 'init', function () {
	$path = (string) parse_url( (string) ( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_PATH );
	if ( ! preg_match( '#^/(ua|de|fr|pt|es|it)/wiki/?$#', $path, $m ) ) return;
	wp_safe_redirect( home_url( '/' . $m[1] . '/wiki-' . $m[1] . '/' ), 301 );
	exit;
}, 1 );
