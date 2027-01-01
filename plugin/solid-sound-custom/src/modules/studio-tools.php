<?php
/**
 * Solid Studio Tools — free in-browser tools for DJs and producers (30.12.2026, owner via «Задачи»: «бесплатные инструменты прямо
 * в браузере — трафик из Google + лид-магнит»; our own set, names, texts and look; no chord / MIDI / drum generators).
 * /en/studio-tools/ = all five; /en/studio-tools/<tool>/ = the same page opened on one tool with its own title, description and FAQ:
 *   bpm-delay-calculator · camelot-wheel · lufs-targets · eq-frequency-chart · audio-file-size-calculator
 * Everything runs in the browser: plain JS printed only on these pages, no server requests, nothing per visitor beyond the page.
 * The page is cacheable (no personal data). Next to each tool — our lead magnet (free review / mastering demo / templates).
 * html.ss-lite: no animations / shadows. Off: option ss_tools_off = 1 (normal 404).
 * 01.01.2027 (owner via «Задачи»: more calculators, sorted by who uses them): the hub is a directory of sections with «for whom»
 * (acoustics · mixing & mastering · DJ · producers & arrangers); each tool page renders only its tool and prints only its own JS.
 * Section tools live in studio-tools-<section>.php (our own formulas from open physics / EBU Tech 3276 / ITU-R BS.1116; own texts).
 */
if ( ! defined( 'ABSPATH' ) ) exit;
require_once __DIR__ . '/studio-tools-acoustics.php';
require_once __DIR__ . '/studio-tools-more.php';

function ss_tools_list() {
	return array(
		'bpm-delay-calculator' => array( 'BPM & delay calculator', 'Tap tempo, then get delay and reverb times in ms for every note value — straight, dotted and triplet.', 'BPM to ms Delay & Reverb Calculator + Tap Tempo | Solid Studio Tools', 'Free tap tempo and BPM to milliseconds calculator: delay and reverb times for 1/4, 1/8, 1/16, dotted and triplet notes. Works in your browser.', 'mixing' ),
		'camelot-wheel' => array( 'Camelot wheel for DJs', 'Pick a key and see which keys mix in harmonically — next door, relative, and the energy boost.', 'Camelot Wheel — Harmonic Mixing Key Chart for DJs | Solid Studio Tools', 'Interactive Camelot wheel: choose a key and see every compatible key for harmonic mixing (+1, −1, relative, energy boost). Free, in your browser.', 'dj' ),
		'lufs-targets' => array( 'LUFS targets by platform', 'How loud Spotify, Apple Music, YouTube, SoundCloud and clubs play your master — and how much they turn it down.', 'LUFS Targets for Spotify, Apple Music, YouTube & Clubs (2026) | Solid Studio Tools', 'Loudness targets and true-peak limits for Spotify, Apple Music, YouTube, Tidal, SoundCloud, Beatport and club play. Enter your LUFS to see the gain change.', 'mixing' ),
		'eq-frequency-chart' => array( 'EQ frequency chart', 'Where kick, bass, vocals, hats and synths live — and where to cut mud or add air.', 'EQ Frequency Chart — Where to Cut & Boost Kick, Bass, Vocals | Solid Studio Tools', 'Interactive EQ cheat sheet for mixing: frequency ranges of kick, bass, snare, hi-hats, vocals, synths and pads, with where to cut and boost.', 'mixing' ),
		'audio-file-size-calculator' => array( 'Audio file size calculator', 'How big a WAV, AIFF or MP3 will be — by bit depth, sample rate, channels and length.', 'Audio File Size Calculator — WAV, AIFF & MP3 | Solid Studio Tools', 'Calculate the size of WAV, AIFF and MP3 files from bit depth, sample rate, channels, bitrate and length. Free and instant, in your browser.', 'producers' ),
	) + ss_tools_a_list() + ss_tools_b_list();
}
function ss_tools_groups() {
	return array(
		'acoustics' => array( 'Studio acoustics', 'For home studios and sound engineers — room shape, bass modes, reverb time and DIY treatment you can build.' ),
		'mixing' => array( 'Mixing & mastering', 'For mix and mastering engineers — delay, reverb and compressor times, levels, phase alignment, tuning and loudness targets.' ),
		'dj' => array( 'DJ tools', 'For DJs — keys that mix, pitch and tempo changes, and a plan for your set.' ),
		'producers' => array( 'Producers & arrangers', 'For producers and arrangers — track structure, tempo changes, scales and chords, file sizes.' ),
	);
}
function ss_tools_route() {
	$p = trim( (string) wp_parse_url( (string) ( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_PATH ), '/' );
	if ( ! preg_match( '#^(?:en/)?studio-tools(?:/([a-z0-9-]+))?$#', $p, $m ) ) return false;
	$t = $m[1] ?? ''; if ( $t && ! isset( ss_tools_list()[ $t ] ) ) return false;
	return array( 'tool' => $t, 'en' => 0 === strpos( $p, 'en/' ) );
}
function ss_tools_faq( $t ) {
	$F = array(
		'' => array( array( 'Are these studio tools free?', 'Yes. All tools run in your browser, need no sign-up and send nothing to a server.' ), array( 'Do I need to upload my track?', 'No. The tools work with numbers you type in — tempo, key, loudness or length. Nothing is uploaded.' ) ),
		'bpm-delay-calculator' => array( array( 'How do I convert BPM to milliseconds?', 'One beat (a quarter note) lasts 60 000 ÷ BPM milliseconds. At 128 BPM that is 468.75 ms; an eighth note is half of it, a dotted note is 1.5 times, a triplet is two thirds.' ), array( 'What delay time should I use?', 'For a groove that sits in the mix, start with a dotted 1/8 or 1/4 synced to the track tempo, then shorten the feedback until the repeats stop masking the vocal or lead.' ) ),
		'camelot-wheel' => array( array( 'What is the Camelot wheel?', 'A key chart for DJs: each musical key gets a number (1–12) and a letter (A = minor, B = major). Keys next to each other mix smoothly.' ), array( 'Which keys can I mix with 8A?', '8A mixes with 8A, 7A, 9A and its relative major 8B. 10A gives a noticeable energy lift.' ) ),
		'lufs-targets' => array( array( 'What LUFS should I master to for Spotify?', 'Spotify normalises to about −14 LUFS integrated, so a louder master is turned down. Keep true peaks around −1 dBTP to avoid distortion after encoding.' ), array( 'How loud should a club master be?', 'Clubs and DJ platforms like Beatport do not normalise, so dance music is often mastered around −9 to −6 LUFS — as long as the kick and bass still punch.' ) ),
		'eq-frequency-chart' => array( array( 'Where is the mud in a mix?', 'Usually between 200 and 500 Hz, where kick, bass, pads and vocals all overlap. A gentle cut there on the parts that do not need body often clears the mix.' ), array( 'Where do I boost for vocal clarity?', 'Presence lives around 2–5 kHz and air above 10 kHz. Small boosts there, or cutting the same range in competing instruments, bring a vocal forward.' ) ),
		'audio-file-size-calculator' => array( array( 'How big is a 3-minute WAV file?', 'A stereo 16-bit 44.1 kHz WAV is about 10 MB per minute, so 3 minutes is roughly 30 MB. At 24-bit 48 kHz it is about 16.5 MB per minute.' ), array( 'How big is a 320 kbps MP3?', 'About 2.4 MB per minute, so a 6-minute track is around 14 MB.' ) ),
	) + ss_tools_a_faq() + ss_tools_b_faq();
	return $F[ $t ] ?? $F[''];
}
add_action( 'template_redirect', function () {
	if ( get_option( 'ss_tools_off' ) ) return;
	$r = ss_tools_route(); if ( ! $r ) return;
	$L = ss_tools_list(); $t = $r['tool'];
	if ( ! $r['en'] ) { wp_safe_redirect( home_url( '/en/studio-tools/' . ( $t ? $t . '/' : '' ) ), 301 ); exit; }
	global $wp_query; $wp_query->is_404 = false; status_header( 200 );
	$title = $t ? $L[ $t ][2] : 'Solid Studio Tools — free acoustics, mixing, DJ & production calculators';
	$desc  = $t ? $L[ $t ][3] : 'Free in-browser calculators for home studios, engineers, DJs and producers: room modes, RT60, bass traps, diffusers, speaker placement, delay times, LUFS targets, Camelot wheel and more.';
	$url = home_url( '/en/studio-tools/' . ( $t ? $t . '/' : '' ) );
	add_filter( 'pre_get_document_title', function () use ( $title ) { return $title; }, 99 );
	add_filter( 'wpseo_title', function () use ( $title ) { return $title; }, 99 );
	add_filter( 'wpseo_metadesc', function () use ( $desc ) { return $desc; }, 99 );
	add_filter( 'wpseo_canonical', function () use ( $url ) { return $url; }, 99 );
	add_action( 'wp_head', function () use ( $desc, $url, $title, $t ) {
		if ( ! defined( 'WPSEO_VERSION' ) ) echo '<meta name="description" content="' . esc_attr( $desc ) . '"><link rel="canonical" href="' . esc_url( $url ) . '"><meta property="og:title" content="' . esc_attr( $title ) . '"><meta property="og:description" content="' . esc_attr( $desc ) . '">'; /* with Yoast its own tags carry the values (filters above) */
		$GLOBALS['ss_desc_done'] = true; /* Impreza then skips its own description (custom.php us_meta_tags) */
		$faq = array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map( function ( $q ) { return array( '@type' => 'Question', 'name' => $q[0], 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $q[1] ) ); }, ss_tools_faq( $t ) ) );
		$app = array( '@context' => 'https://schema.org', '@type' => 'WebApplication', 'name' => $t ? ss_tools_list()[ $t ][0] : 'Solid Studio Tools', 'url' => $url, 'applicationCategory' => 'MultimediaApplication', 'operatingSystem' => 'Any (web browser)', 'offers' => array( '@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'EUR' ), 'publisher' => array( '@type' => 'Organization', 'name' => 'Solid Sound', 'url' => home_url( '/' ) ) );
		echo '<script type="application/ld+json">' . wp_json_encode( $faq, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script><script type="application/ld+json">' . wp_json_encode( $app, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>';
		echo '<style>' . ss_tools_css() . '</style>';
	}, 2 );
	add_action( 'wp_footer', 'ss_tools_js', 99 );
	get_header();
	echo '<main id="page-content" class="l-main"><section class="l-section"><div class="l-section-h">' . ss_tools_html( $t ) . '</div></section></main>';
	get_footer();
	exit;
}, 2 );

function ss_tools_css() {
	return '.sst{max-width:1100px;margin:0 auto;padding:10px 0 50px;color:#E2E8F0;font-family:Roboto,system-ui,sans-serif}.sst *{box-sizing:border-box}'
		. '.sst .kk{display:inline-block;font:700 12px Roboto,sans-serif;letter-spacing:.08em;text-transform:uppercase;color:#F59E0B;background:rgba(245,158,11,.12);border-radius:999px;padding:5px 10px}'
		. '.sst h1{font:800 34px/1.15 "Exo 2",sans-serif;color:#fff;margin:12px 0 8px}.sst .lead{color:#94A3B8;max-width:760px;margin:0 0 16px;font-size:16px}'
		. '.sst .nav{display:flex;gap:8px;overflow-x:auto;scrollbar-width:none;padding:2px 0 14px;position:sticky;top:var(--sst-top,72px);z-index:5;background:linear-gradient(#0B1220 70%,rgba(11,18,32,0))}.sst .nav::-webkit-scrollbar{display:none}'
		. '.sst .nav a{flex:none;display:flex;align-items:center;gap:7px;min-height:40px;padding:0 13px;border-radius:10px;border:1px solid rgba(255,255,255,.12);background:#131B2E;color:#CBD5E1;font:600 14px Roboto,sans-serif;text-decoration:none!important;white-space:nowrap}'
		. '.sst .nav a.on{border-color:#F59E0B;color:#fff;background:#1d1606}.sst .i{width:17px;height:17px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round;flex:none}.sst .nav .i{color:#F59E0B}'
		. '.sst .tool{display:grid;grid-template-columns:minmax(0,1fr) 300px;gap:18px;margin:0 0 22px;scroll-margin-top:130px}.sst .box{background:#131B2E;border:1px solid rgba(255,255,255,.08);border-radius:16px;padding:20px;min-width:0}'
		. '.sst h2{font:700 22px "Exo 2",sans-serif;color:#fff;margin:0 0 4px;display:flex;align-items:center;gap:10px}.sst h2 .i{width:22px;height:22px;color:#F59E0B}.sst h2 a{color:inherit;text-decoration:none}.sst .sub{color:#94A3B8;margin:0 0 14px;font-size:14px}'
		. '.sst label.f{display:flex;flex-direction:column;gap:5px;font-size:12.5px;color:#94A3B8;margin:0}.sst input,.sst select{font:600 16px Roboto,sans-serif;height:44px!important;min-height:0;border-radius:10px;border:1px solid rgba(255,255,255,.14);background:#0B1220!important;color:#fff;padding:0 12px!important;margin:0;width:100%}'
		. '.sst input:focus,.sst select:focus{outline:2px solid #F59E0B;outline-offset:1px}.sst .row{display:flex;flex-wrap:wrap;gap:10px;align-items:flex-end;margin:0 0 14px}.sst .row>*{flex:1 1 120px}'
		. '.sst .btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:44px;padding:0 18px;border-radius:10px;border:0;background:#F59E0B;color:#111;font:800 15px Roboto,sans-serif;cursor:pointer;text-decoration:none!important}.sst .btn.gh{background:none;border:1px solid rgba(255,255,255,.18);color:#E2E8F0}'
		. '.sst .tap{min-height:64px;font-size:18px;flex:1 1 200px;touch-action:manipulation;user-select:none;-webkit-user-select:none}.sst .tap.hit{background:#fbbf24}'
		. '.sst table{width:100%;border-collapse:collapse;font-size:14px}.sst th,.sst td{padding:8px 10px;border-bottom:1px solid rgba(255,255,255,.07);text-align:left;white-space:nowrap}.sst th{color:#94A3B8;font-weight:600;font-size:12.5px}.sst td b{color:#fff}.sst .tw{overflow-x:auto}.sst table.wr td{white-space:normal}'
		. '.sst .num{font:800 40px/1 "Exo 2",sans-serif;color:#F59E0B}.sst .hint{font-size:13px;color:#94A3B8;margin:10px 0 0}.sst .cta{background:linear-gradient(160deg,#1d1606,#131B2E 60%);border:1px solid rgba(245,158,11,.35);border-radius:16px;padding:18px;display:flex;flex-direction:column;gap:10px;align-self:start;position:sticky;top:140px}'
		. '.sst .cta b{font:700 17px "Exo 2",sans-serif;color:#fff}.sst .cta p{margin:0;color:#CBD5E1;font-size:14px;line-height:1.5}.sst .cta .t{font:700 11px Roboto,sans-serif;letter-spacing:.08em;text-transform:uppercase;color:#F59E0B}'
		. '.sst .wheel{display:grid;grid-template-columns:minmax(0,320px) minmax(0,1fr);gap:18px;align-items:center}.sst svg.cw{width:100%;height:auto;display:block}.sst svg.cw path{cursor:pointer;stroke:#0B1220;stroke-width:2}.sst svg.cw text{pointer-events:none;font:700 12px Roboto,sans-serif;fill:#0B1220}'
		. '.sst .mt{display:grid;grid-template-columns:repeat(auto-fill,minmax(130px,1fr));gap:8px}.sst .mt div{background:#0B1220;border:1px solid rgba(255,255,255,.08);border-radius:10px;padding:9px 11px}.sst .mt small{display:block;color:#94A3B8;font-size:12px}.sst .mt b{font:800 18px "Exo 2",sans-serif;color:#fff}'
		. '.sst .eqb{position:relative;height:150px;border-radius:12px;background:#0B1220;border:1px solid rgba(255,255,255,.08);margin:0 0 8px;overflow:hidden}.sst .eqb .bd{position:absolute;top:0;bottom:22px;border-radius:6px;opacity:.85}.sst .eqb .bd span{position:absolute;left:6px;top:6px;font:700 11px Roboto,sans-serif;color:#0B1220;white-space:nowrap}'
		. '.sst .eqb .ax{position:absolute;bottom:4px;font-size:10.5px;color:#64748B;transform:translateX(-50%)}.sst .eqb .gl{position:absolute;top:0;bottom:20px;width:1px;background:rgba(255,255,255,.06)}.sst .chips{display:flex;flex-wrap:wrap;gap:6px;margin:0 0 12px}'
		. '.sst .chips button{min-height:36px;padding:0 12px;border-radius:9px;border:1px solid rgba(255,255,255,.14);background:rgba(255,255,255,.03);color:#CBD5E1;font:600 13.5px Roboto,sans-serif;cursor:pointer}.sst .chips button.on{border-color:#F59E0B;background:rgba(245,158,11,.12);color:#fff}'
		. '.sst .tips{margin:0;padding:0;list-style:none;display:grid;gap:6px}.sst .tips li{font-size:14px;color:#CBD5E1;padding-left:16px;position:relative}.sst .tips li:before{content:"";position:absolute;left:0;top:7px;width:7px;height:7px;border-radius:2px;background:var(--c,#F59E0B)}'
		. '.sst .faq{margin:26px 0 0}.sst .faq h2{margin-bottom:10px}.sst details{background:#131B2E;border:1px solid rgba(255,255,255,.08);border-radius:12px;padding:12px 16px;margin:0 0 8px}.sst summary{cursor:pointer;font-weight:700;color:#fff}.sst details p{margin:8px 0 0;color:#CBD5E1}'
		. '@media(max-width:900px){.sst .tool{grid-template-columns:1fr}.sst .cta{position:static}.sst .wheel{grid-template-columns:1fr}.sst svg.cw{max-width:320px;margin:0 auto}}'
		. '@media(max-width:600px){.sst h1{font-size:26px}.sst .box{padding:14px}.sst h2{font-size:19px}.sst .num{font-size:32px}.sst .nav{top:var(--sst-top,60px)}.sst th,.sst td{padding:7px 6px;font-size:13px}}'
		. '.sst .bc{font-size:13px;color:#64748B;margin:0 0 4px}.sst .bc a{color:#94A3B8;text-decoration:none}.sst .bc a:hover{color:#F59E0B}'
		. '.sst .grp{margin:8px 0 26px;scroll-margin-top:130px}.sst .grp h2{margin-bottom:2px}.sst .cards{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:10px}'
		. '.sst .card{display:grid;grid-template-columns:auto 1fr;gap:4px 12px;align-items:start;align-content:start;background:#131B2E;border:1px solid rgba(255,255,255,.08);border-radius:14px;padding:14px 16px;text-decoration:none!important;color:#E2E8F0}'
		. '.sst .card:hover{border-color:rgba(245,158,11,.55)}.sst .card .i{width:24px;height:24px;color:#F59E0B;grid-row:span 2;margin-top:2px}.sst .card b{font:700 16px "Exo 2",sans-serif;color:#fff}.sst .card small{font-size:13px;line-height:1.45;color:#94A3B8}'
		. '.sst .more{display:flex;flex-wrap:wrap;gap:6px 14px;font-size:14px;color:#94A3B8;margin:0 0 6px}.sst .more a{color:#F59E0B;text-decoration:none}'
		. '.sst .verd{border-radius:12px;padding:12px 14px;margin:0 0 12px;background:#0B1220;border:1px solid rgba(255,255,255,.1)}.sst .verd b{font:800 20px "Exo 2",sans-serif}.sst .verd.g b{color:#4ADE80}.sst .verd.m b{color:#FCD34D}.sst .verd.b b{color:#F87171}'
		. '.sst .ck{margin:0 0 12px;padding:0;list-style:none;display:grid;gap:6px}.sst .ck li{font-size:14px;color:#CBD5E1;padding-left:22px;position:relative}.sst .ck li:before{position:absolute;left:0;top:0;font-weight:800}.sst .ck .y:before{content:"✓";color:#4ADE80}.sst .ck .n:before{content:"✗";color:#F87171}.sst .ck .o:before{content:"•";color:#F59E0B}'
		. '.sst svg.ch{width:100%;height:auto;display:block;background:#0B1220;border:1px solid rgba(255,255,255,.08);border-radius:12px;margin:0 0 10px}.sst svg.ch text{font:11px Roboto,sans-serif;fill:#64748B}.sst svg.ch text.tl{font-size:15px}.sst svg.ch text.tv{font-size:22px}'
		. '.sst .lg{display:flex;flex-wrap:wrap;gap:12px;font-size:12.5px;color:#94A3B8;margin:0 0 10px}.sst .lg i{display:inline-block;width:10px;height:10px;border-radius:2px;margin-right:5px;vertical-align:-1px}'
		. '.sst h3{font:700 16px "Exo 2",sans-serif;color:#fff;margin:16px 0 8px}.sst label.cb{display:flex;align-items:center;gap:8px;font-size:14px;color:#CBD5E1;min-height:44px}.sst label.cb input{width:20px;height:20px!important;padding:0!important;flex:none;accent-color:#F59E0B}'
		. '@media(max-width:600px){.sst svg.ch text{font-size:19px}.sst svg.ch text.tl{font-size:23px}.sst svg.ch text.tv{font-size:32px}.sst .cards{grid-template-columns:1fr}.sst .card{padding:12px 14px}}'
		. 'html.ss-lite .sst *{transition:none!important;animation:none!important;box-shadow:none!important}';
}
function ss_tools_ico( $k ) {
	$I = array( 'bpm-delay-calculator' => 'M8.5 21h7L13 4h-2zM12 15l5-8M9.6 17.5h4.8', 'camelot-wheel' => 'M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18zM12 3v18M3 12h18M5.6 5.6l12.8 12.8M18.4 5.6 5.6 18.4', 'lufs-targets' => 'M4 20V10M9 20V4M14 20v-8M19 20V7', 'eq-frequency-chart' => 'M4 21v-7M4 10V3M12 21v-9M12 8V3M20 21v-5M20 12V3M2 14h4M10 8h4M18 16h4', 'audio-file-size-calculator' => 'M6 3h8l4 4v14H6zM14 3v4h4M9 13v4M12 11v6M15 14v3' );
	$I += ss_tools_a_ico() + ss_tools_b_ico();
	return '<svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="' . ( $I[ $k ] ?? '' ) . '"/></svg>';
}
function ss_tools_cta( $k ) {
	$C = array(
		'bpm-delay-calculator' => array( 'Free for producers', 'Is your groove really sitting right?', 'Send us your track — an engineer listens and tells you what to fix first in the mix and arrangement. The first review is free.', 'Get free feedback', '/en/free-demo-feedback/' ),
		'camelot-wheel' => array( 'For DJs', 'Get your set heard by bookers', 'Send your best mix — we listen to every set and pass the ones that stand out to club and festival managers we work with.', 'Send your set', '/en/get-heard/' ),
		'lufs-targets' => array( 'Free mastering demo', 'Hear your track mastered first', 'Loud, clean and ready for streaming or the club. Try a free mastering demo before you decide; mastering from €35 per track.', 'See mastering', '/en/services-prices/' ),
		'eq-frequency-chart' => array( 'Free for producers', 'Mix sounds muddy?', 'An engineer listens to your track and points out exactly which frequencies clash. The first review is free.', 'Get free feedback', '/en/free-demo-feedback/' ),
		'audio-file-size-calculator' => array( 'Ableton templates', 'Learn from full projects', 'Open a finished track in Ableton, solo every part and see how it is built — royalty-free templates by working producers.', 'Browse templates', '/en/all-products/' ),
	);
	$G = array(
		'acoustics' => array( 'Free for producers', 'Is your room lying to you?', 'Send a track you mixed in this room — an engineer tells you what the room hides: boomy bass, dull highs, a weak centre. The first review is free.', 'Get free feedback', '/en/free-demo-feedback/' ),
		'mixing' => $C['lufs-targets'], 'dj' => $C['camelot-wheel'],
		'producers' => array( 'Ableton templates & MIDI', 'Start from a finished track', 'Royalty-free Ableton templates and MIDI packs from our releases — open them, solo every part, make them yours.', 'Browse templates', '/en/all-products/' ),
	);
	$c = $C[ $k ] ?? $G[ ss_tools_list()[ $k ][4] ?? 'mixing' ]; $u = add_query_arg( array( 'utm_source' => 'studio-tools', 'utm_medium' => 'tool', 'utm_campaign' => $k ), home_url( $c[4] ) );
	return '<aside class="cta"><span class="t">' . esc_html( $c[0] ) . '</span><b>' . esc_html( $c[1] ) . '</b><p>' . esc_html( $c[2] ) . '</p><a class="btn" href="' . esc_url( $u ) . '">' . esc_html( $c[3] ) . ' →</a></aside>';
}
function ss_tools_html( $cur ) {
	$L = ss_tools_list(); $G = ss_tools_groups(); $u = function ( $k ) { return esc_url( home_url( '/en/studio-tools/' . $k . ( $k ? '/' : '' ) ) ); };
	$card = function ( $k ) use ( $L, $u ) { return '<a class="card" href="' . $u( $k ) . '">' . ss_tools_ico( $k ) . '<b>' . esc_html( $L[ $k ][0] ) . '</b><small>' . esc_html( $L[ $k ][1] ) . '</small></a>'; };
	if ( ! $cur ) { /* hub: directory of sections */
		$o = '<div class="sst"><span class="kk">Free · no sign-up · nothing uploaded</span><h1>Solid Studio Tools</h1><p class="lead">Calculators for home studios, sound engineers, DJs and producers — room acoustics, mixing, harmonic mixing and track planning. Everything runs in your browser.</p><nav class="nav" aria-label="Sections">';
		foreach ( $G as $g => $x ) $o .= '<a href="#g-' . $g . '">' . esc_html( $x[0] ) . '</a>';
		$o .= '</nav>';
		foreach ( $G as $g => $x ) {
			$ks = array_keys( array_filter( $L, function ( $t ) use ( $g ) { return ( $t[4] ?? '' ) === $g; } ) ); if ( ! $ks ) continue;
			$o .= '<section class="grp" id="g-' . $g . '"><h2>' . esc_html( $x[0] ) . '</h2><p class="sub">' . esc_html( $x[1] ) . '</p><div class="cards">' . implode( '', array_map( $card, $ks ) ) . '</div></section>';
		}
	} else { /* one tool + the other tools of its section */
		$g = $L[ $cur ][4] ?? 'mixing';
		$o = '<div class="sst"><nav class="bc" aria-label="Breadcrumb"><a href="' . $u( '' ) . '">Studio Tools</a> › <a href="' . $u( '' ) . '#g-' . $g . '">' . esc_html( $G[ $g ][0] ) . '</a></nav><h1>' . esc_html( $L[ $cur ][0] ) . '</h1><p class="lead">' . esc_html( $L[ $cur ][1] ) . '</p>';
		$sib = array_keys( array_filter( $L, function ( $t ) use ( $g ) { return ( $t[4] ?? '' ) === $g; } ) );
		if ( count( $sib ) > 1 ) { $o .= '<nav class="nav" aria-label="' . esc_attr( $G[ $g ][0] ) . '">'; foreach ( $sib as $k ) $o .= '<a href="' . $u( $k ) . '"' . ( $cur === $k ? ' class="on" aria-current="page"' : '' ) . '>' . ss_tools_ico( $k ) . esc_html( $L[ $k ][0] ) . '</a>'; $o .= '</nav>'; }
		$o .= '<section class="tool" id="' . esc_attr( $cur ) . '"><div class="box">' . ss_tools_body( $cur ) . '</div>' . ss_tools_cta( $cur ) . '</section>';
		$o .= '<p class="more">More free tools: '; foreach ( $G as $k => $x ) $o .= '<a href="' . $u( '' ) . '#g-' . $k . '">' . esc_html( $x[0] ) . '</a>'; $o .= '</p>';
	}
	$o .= '<section class="faq"><h2>Questions</h2>';
	foreach ( ss_tools_faq( $cur ) as $q ) $o .= '<details><summary>' . esc_html( $q[0] ) . '</summary><p>' . esc_html( $q[1] ) . '</p></details>';
	return $o . '</section></div>';
}
function ss_tools_body( $k ) {
	switch ( $k ) {
		case 'bpm-delay-calculator':
			return '<div class="row"><button type="button" class="btn tap" id="st-tap">Tap here to the beat</button><label class="f" style="flex:0 1 140px">BPM<input type="number" id="st-bpm" min="20" max="300" step="0.1" value="128" inputmode="decimal"></label><button type="button" class="btn gh" id="st-rst" style="flex:0 0 auto">Reset</button></div>'
				. '<p class="hint" id="st-taps">Tap 4+ times, or type the tempo. Space bar works too.</p><svg class="ch" id="st-grid" viewBox="0 0 640 232" role="img" aria-label="Note lengths across one bar"></svg><div class="tw"><table><thead><tr><th>Note</th><th>Straight</th><th>Dotted</th><th>Triplet</th><th>Hz</th></tr></thead><tbody id="st-ms"></tbody></table></div>'
				. '<p class="hint">Reverb: pre-delay ≈ <b id="st-pre"></b> (1/64), decay to fit the groove ≈ <b id="st-dec"></b> (1/2 note). One bar ≈ <b id="st-bar"></b>.</p>';
		case 'camelot-wheel':
			return '<div class="wheel"><svg class="cw" id="st-cw" viewBox="0 0 320 320" role="img" aria-label="Camelot wheel"></svg><div><div class="row"><label class="f">Your key<select id="st-key"></select></label></div><div class="mt" id="st-mt"></div><p class="hint">Same number = same key or its relative (A = minor, B = major). ±1 on the wheel mixes smoothly; +2 (or +7 semitones on the inner ring) gives an energy lift — use it for a peak moment, not every mix.</p></div></div>';
		case 'lufs-targets':
			return '<div class="row"><label class="f" style="flex:0 1 220px">Your master, integrated LUFS<input type="number" id="st-lufs" step="0.1" value="-8" inputmode="decimal"></label><label class="f" style="flex:0 1 220px">True peak, dBTP<input type="number" id="st-tp" step="0.1" value="-0.3" inputmode="decimal"></label></div>'
				. '<svg class="ch" id="st-lm" viewBox="0 0 640 150" role="img" aria-label="Loudness meter with platform targets"></svg><div class="tw"><table><thead><tr><th>Where</th><th>Plays at</th><th>Peak limit</th><th>Your track</th></tr></thead><tbody id="st-lt"></tbody></table></div><p class="hint">Reference values commonly used by platforms (normalisation on by default); they can change. Clubs and DJ stores do not normalise — loudness there is your choice, punch matters more than numbers.</p>';
		case 'eq-frequency-chart':
			return '<div class="chips" id="st-eqc"></div><div class="eqb" id="st-eqb"></div><ul class="tips" id="st-eqt"></ul>';
		case 'audio-file-size-calculator':
			return '<div class="row"><label class="f">Format<select id="st-fmt"><option value="pcm">WAV / AIFF</option><option value="mp3">MP3 / AAC</option></select></label><label class="f st-pcm">Bit depth<select id="st-bd"><option>16</option><option selected>24</option><option value="32">32 float</option></select></label>'
				. '<label class="f st-pcm">Sample rate<select id="st-sr"><option value="44100">44.1 kHz</option><option value="48000" selected>48 kHz</option><option value="88200">88.2 kHz</option><option value="96000">96 kHz</option></select></label><label class="f st-mp3" hidden>Bitrate<select id="st-br"><option>128</option><option>192</option><option>256</option><option selected>320</option></select></label>'
				. '<label class="f">Channels<select id="st-ch"><option value="2">Stereo</option><option value="1">Mono</option></select></label></div><div class="row"><label class="f">Minutes<input type="number" id="st-min" min="0" value="6" inputmode="numeric"></label><label class="f">Seconds<input type="number" id="st-sec" min="0" max="59" value="30" inputmode="numeric"></label><label class="f">Tracks / stems<input type="number" id="st-n" min="1" value="1" inputmode="numeric"></label></div>'
				. '<div class="num" id="st-size">—</div><svg class="ch" id="st-fs" viewBox="0 0 640 214" role="img" aria-label="Size by format" style="margin-top:10px"></svg><p class="hint" id="st-size2"></p>';
	}
	$h = ss_tools_a_body( $k ); return '' !== $h ? $h : ss_tools_b_body( $k );
}
function ss_tools_js() {
	$r = ss_tools_route(); $t = $r ? $r['tool'] : '';
	$J = array(
		'bpm-delay-calculator' => <<<'JS'
(function(){var b=$('st-bpm');if(!b)return;var T=[],N=[['1/1',4],['1/2',2],['1/4',1],['1/8',.5],['1/16',.25],['1/32',.125]];
function ms(x){return x>=1000?(x/1000).toFixed(2)+' s':(Math.round(x*100)/100)+' ms'}
function draw(){var v=parseFloat(b.value);if(!(v>0))return;var q=60000/v,h='';N.forEach(function(n){var t=q*n[1];h+='<tr><td><b>'+n[0]+'</b></td><td>'+ms(t)+'</td><td>'+ms(t*1.5)+'</td><td>'+ms(t*2/3)+'</td><td>'+(1000/t).toFixed(2)+'</td></tr>'});$('st-ms').innerHTML=h;$('st-pre').textContent=ms(q/16);$('st-dec').textContent=ms(q*2);$('st-bar').textContent=ms(q*4);
var R=[['1/4',1],['1/8',.5],['1/8.',.75],['1/8T',1/3],['1/16',.25]],X0=200,BW=430,h='';for(var i=0;i<=4;i++)h+='<line x1="'+(X0+i*BW/4)+'" x2="'+(X0+i*BW/4)+'" y1="4" y2="'+(12+R.length*36)+'" stroke="rgba(255,255,255,'+(i%4?'.14':'.35')+')"/>';
R.forEach(function(r,j){var y=10+j*36,w=BW/4*r[1],k=0;for(var x=0;x+w<=BW+.5;x+=w,k++)h+='<rect x="'+(X0+x+1)+'" y="'+y+'" width="'+Math.max(w-2,1)+'" height="28" rx="4" fill="'+(k%2?'#FCD34D':'#F59E0B')+'"/>';h+='<text x="'+(X0-10)+'" y="'+(y+21)+'" text-anchor="end" class="tl" style="fill:#fff">'+r[0]+' '+Math.round(q*r[1])+' ms</text>'});
$('st-grid').innerHTML=h+'<text x="'+X0+'" y="'+(36+R.length*36)+'" class="tl">one bar · . dotted · T triplet</text>'}
function tap(){var n=performance.now();if(T.length&&n-T[T.length-1]>2500)T=[];T.push(n);if(T.length>12)T.shift();var t=$('st-tap');t.classList.add('hit');setTimeout(function(){t.classList.remove('hit')},90);
 if(T.length>1){var bpm=60000/((T[T.length-1]-T[0])/(T.length-1));b.value=bpm.toFixed(1);draw()}$('st-taps').textContent=T.length<4?'Keep tapping… ('+T.length+')':'Based on '+T.length+' taps'}
$('st-tap').addEventListener('pointerdown',function(e){e.preventDefault();tap()});document.addEventListener('keydown',function(e){if(e.code==='Space'&&!/INPUT|SELECT|TEXTAREA|BUTTON/.test(e.target.tagName)){var r=$('bpm-delay-calculator').getBoundingClientRect();if(r.top<innerHeight&&r.bottom>0){e.preventDefault();tap()}}});
$('st-rst').onclick=function(){T=[];$('st-taps').textContent='Tap 4+ times, or type the tempo. Space bar works too.'};b.addEventListener('input',draw);draw()})();
JS
		,
		'camelot-wheel' => <<<'JS'
(function(){var s=$('st-cw');if(!s)return;var MIN=['A♭m','E♭m','B♭m','Fm','Cm','Gm','Dm','Am','Em','Bm','F♯m','D♭m'],MAJ=['B','F♯','D♭','A♭','E♭','B♭','F','C','G','D','A','E'];
function nm(c){var n=+c.slice(0,-1),l=c.slice(-1);return(l==='A'?MIN:MAJ)[n-1]}function wrap(n){return((n-1+12)%12)+1}
var cur='8A',ns='http://www.w3.org/2000/svg',cx=160,cy=160;function arc(r0,r1,a0,a1){var p=function(r,a){return[cx+r*Math.sin(a),cy-r*Math.cos(a)]},A=p(r1,a0),B=p(r1,a1),C=p(r0,a1),D=p(r0,a0);return'M'+A+' A'+r1+' '+r1+' 0 0 1 '+B+' L'+C+' A'+r0+' '+r0+' 0 0 0 '+D+'Z'}
var segs={},tx={};for(var i=1;i<=12;i++){['A','B'].forEach(function(l){var a0=(i-1.5)*Math.PI/6,a1=(i-.5)*Math.PI/6,r0=l==='A'?62:112,r1=l==='A'?110:156,el=document.createElementNS(ns,'path');el.setAttribute('d',arc(r0,r1,a0,a1));el.dataset.k=i+l;s.appendChild(el);segs[i+l]=el;
 var am=(i-1)*Math.PI/6,rm=(r0+r1)/2,t=document.createElementNS(ns,'text');t.setAttribute('x',cx+rm*Math.sin(am));t.setAttribute('y',cy-rm*Math.cos(am)+4);t.setAttribute('text-anchor','middle');t.textContent=i+l;s.appendChild(t);tx[i+l]=t})}
var sel=$('st-key'),o='';for(var j=1;j<=12;j++)['A','B'].forEach(function(l){o+='<option value="'+j+l+'">'+j+l+' · '+nm(j+l)+'</option>'});sel.innerHTML=o;
function draw(){var n=+cur.slice(0,-1),l=cur.slice(-1),o2=l==='A'?'B':'A',M=[['Same key',cur],['−1 (smooth)',wrap(n-1)+l],['+1 (smooth)',wrap(n+1)+l],['Relative '+(l==='A'?'major':'minor'),n+o2],['Energy lift +2',wrap(n+2)+l],['Mood switch',wrap(n+(l==='A'?3:-3))+o2]];
 var good={};M.forEach(function(m,i){good[m[1]]=i<4?2:1});for(var k in segs){var g=good[k];segs[k].setAttribute('fill',k===cur?'#F59E0B':g===2?'#FCD34D':g===1?'#64748B':'#1E293B');tx[k].style.fill=(k===cur||g===2)?'#0B1220':'#CBD5E1'}
 $('st-mt').innerHTML=M.map(function(m){return'<div><small>'+m[0]+'</small><b>'+m[1]+'</b> '+nm(m[1])+'</div>'}).join('');sel.value=cur}
s.addEventListener('click',function(e){var k=e.target.dataset&&e.target.dataset.k;if(k){cur=k;draw()}});sel.onchange=function(){cur=sel.value;draw()};draw()})();
JS
		,
		'lufs-targets' => <<<'JS'
(function(){var i=$('st-lufs');if(!i)return;var P=[['Spotify',-14,-1],['Apple Music',-16,-1],['YouTube',-14,-1],['Tidal',-14,-1],['Amazon Music',-14,-2],['Deezer',-15,-1],['SoundCloud',null,-1,'no normalisation'],['Beatport / DJ stores',null,-0.3,'no normalisation'],['Club system',null,-0.3,'−9 to −6 LUFS typical']];
function draw(){var v=parseFloat(i.value),tp=parseFloat($('st-tp').value);$('st-lt').innerHTML=P.map(function(p){var c='';if(p[1]===null)c=p[3];else if(!isNaN(v)){var d=p[1]-v;c=Math.abs(d)<.3?'≈ as is':(d<0?'turned down '+(-d).toFixed(1)+' dB':'turned up '+d.toFixed(1)+' dB')}
 var pk=(!isNaN(tp)&&tp>p[2])?' <span style="color:#FCA5A5">peaks over</span>':'';return'<tr><td><b>'+p[0]+'</b></td><td>'+(p[1]===null?'—':p[1]+' LUFS')+'</td><td>'+p[2]+' dBTP</td><td>'+c+pk+'</td></tr>'}).join('');
var lo=-24,hi=-4,X=function(x){return 30+(Math.min(hi,Math.max(lo,x))-lo)/(hi-lo)*580},h='<defs><linearGradient id="lmg"><stop offset="0" stop-color="#60A5FA"/><stop offset=".45" stop-color="#4ADE80"/><stop offset=".75" stop-color="#FCD34D"/><stop offset="1" stop-color="#F87171"/></linearGradient></defs><rect x="30" y="66" width="580" height="24" rx="12" fill="url(#lmg)" opacity=".85"/>';
[-24,-20,-16,-12,-8,-4].forEach(function(t){h+='<text x="'+X(t)+'" y="114" text-anchor="middle" class="tl">'+t+'</text>'});
[[-16,'Apple',50,'end'],[-15,'Deezer',26,'middle'],[-14,'Spotify/YT',50,'start']].forEach(function(m){h+='<line x1="'+X(m[0])+'" x2="'+X(m[0])+'" y1="'+(m[1]===-15?32:56)+'" y2="90" stroke="#fff" stroke-width="2"/><text x="'+(X(m[0])+(m[3]==='end'?-4:m[3]==='start'?4:0))+'" y="'+m[2]+'" text-anchor="'+m[3]+'" class="tl" style="fill:#fff">'+m[1]+'</text>'});
h+='<rect x="'+X(-9)+'" y="62" width="'+(X(-6)-X(-9))+'" height="32" rx="6" fill="none" stroke="#fff" stroke-dasharray="4 3"/><text x="'+X(-7.5)+'" y="26" text-anchor="middle" class="tl" style="fill:#fff">clubs</text>';
if(!isNaN(v)){var xv=X(v);h+='<line x1="'+xv+'" x2="'+xv+'" y1="58" y2="98" stroke="#0B1220" stroke-width="7"/><line x1="'+xv+'" x2="'+xv+'" y1="58" y2="98" stroke="#F59E0B" stroke-width="4"/><text x="'+Math.min(560,Math.max(70,xv))+'" y="142" text-anchor="middle" class="tl" style="fill:#F59E0B;font-weight:700">your master '+v+'</text>'}$('st-lm').innerHTML=h}
i.addEventListener('input',draw);$('st-tp').addEventListener('input',draw);draw()})();
JS
		,
		'eq-frequency-chart' => <<<'JS'
(function(){var b=$('st-eqb');if(!b)return;var lg=function(f){return(Math.log10(f)-Math.log10(20))/(Math.log10(20000)-Math.log10(20))*100};
[50,100,200,500,1000,2000,5000,10000].forEach(function(f){b.insertAdjacentHTML('beforeend','<span class="gl" style="left:'+lg(f)+'%"></span><span class="ax" style="left:'+lg(f)+'%">'+(f>=1000?f/1000+'k':f)+'</span>')});
var D={'Kick':[['Sub weight',40,70,'#F59E0B'],['Body / boom',80,120,'#FBBF24'],['Box / mud — cut',200,400,'#F87171'],['Click / beater',2000,5000,'#60A5FA']],
'Bass':[['Sub',30,60,'#F59E0B'],['Fundamental',60,250,'#FBBF24'],['Mud — cut',250,500,'#F87171'],['Growl / definition',700,2500,'#60A5FA']],
'Snare / clap':[['Body',150,250,'#FBBF24'],['Boxy — cut',400,800,'#F87171'],['Crack',2000,5000,'#60A5FA'],['Air',8000,12000,'#A78BFA']],
'Hi-hats':[['Low end — cut',20,300,'#F87171'],['Body',3000,6000,'#60A5FA'],['Shimmer / air',8000,16000,'#A78BFA']],
'Vocals':[['Rumble — cut',20,90,'#F87171'],['Warmth',120,300,'#FBBF24'],['Nasal — cut',800,1500,'#F87171'],['Presence',2000,5000,'#60A5FA'],['Sibilance — tame',5000,8000,'#F87171'],['Air',10000,16000,'#A78BFA']],
'Synth lead':[['Body',200,800,'#FBBF24'],['Harsh — tame',2500,4500,'#F87171'],['Bite / presence',1000,3000,'#60A5FA'],['Air',8000,14000,'#A78BFA']],
'Pads':[['Low end — cut',20,200,'#F87171'],['Warmth',200,600,'#FBBF24'],['Width / shine',4000,12000,'#A78BFA']]};
var T={'Kick':['High-pass the bass or the kick so only one owns the 40–60 Hz sub.','A narrow cut around 250–400 Hz removes cardboard boxiness.','Lift 2–5 kHz a little if the kick disappears on phone speakers.'],
'Bass':['Keep the sub mono below ~120 Hz.','Duck the bass under the kick (sidechain or dynamic EQ) where they overlap.','Saturation adds 700 Hz–2.5 kHz harmonics so the bass reads on small speakers.'],
'Snare / clap':['Cut 400–800 Hz if it sounds like a cardboard box.','Body around 200 Hz, crack at 2–5 kHz.','A high shelf above 8 kHz adds air — careful with hats fighting it.'],
'Hi-hats':['High-pass up to 300 Hz or more; hats need no low end.','Tame harshness around 5–8 kHz before adding air.','Pan a little off-centre to open the middle for vocals.'],
'Vocals':['High-pass around 80–100 Hz.','Cut nasal 800 Hz–1.5 kHz with a narrow band if needed.','Presence at 2–5 kHz; de-ess 5–8 kHz; air shelf above 10 kHz.'],
'Synth lead':['Make room for vocals by cutting 2–4 kHz in the lead when they play together.','High-pass to stay out of the bass.','Harsh 2.5–4.5 kHz? A dynamic EQ is gentler than a static cut.'],
'Pads':['High-pass pads hard — 150–200 Hz is common.','Cut 300–500 Hz to stop mud under the kick and bass.','Widen and lift highs, keep the low mids clean.']};
var ks=Object.keys(D),cur=ks[0];$('st-eqc').innerHTML=ks.map(function(k){return'<button type="button" data-k="'+k+'">'+k+'</button>'}).join('');
function draw(){[].forEach.call(b.querySelectorAll('.bd'),function(x){x.remove()});var rows=D[cur],h=Math.max(1,rows.length);rows.forEach(function(r,i){var l=lg(r[1]),w=Math.max(3,lg(r[2])-l),top=6+i*(118/h),hh=118/h-6;
 b.insertAdjacentHTML('beforeend','<div class="bd" style="left:'+l+'%;width:'+w+'%;top:'+top+'px;height:'+hh+'px;bottom:auto;background:'+r[3]+'" title="'+r[0]+': '+r[1]+'–'+r[2]+' Hz"><span>'+r[0]+'</span></div>')});
 $('st-eqt').innerHTML=rows.map(function(r){return'<li style="--c:'+r[3]+'"><b>'+r[0]+'</b>: '+(r[1]>=1000?r[1]/1000+'k':r[1])+'–'+(r[2]>=1000?r[2]/1000+'k':r[2])+' Hz</li>'}).join('')+T[cur].map(function(t){return'<li>'+t+'</li>'}).join('');
 [].forEach.call($('st-eqc').children,function(x){x.classList.toggle('on',x.dataset.k===cur)})}
$('st-eqc').addEventListener('click',function(e){var k=e.target.dataset&&e.target.dataset.k;if(k){cur=k;draw()}});draw()})();
JS
		,
		'audio-file-size-calculator' => <<<'JS'
(function(){var f=$('st-fmt');if(!f)return;function draw(){var mp=f.value==='mp3';[].forEach.call(document.querySelectorAll('.st-pcm'),function(x){x.hidden=mp});[].forEach.call(document.querySelectorAll('.st-mp3'),function(x){x.hidden=!mp});
 var s=(+$('st-min').value||0)*60+(+$('st-sec').value||0),n=Math.max(1,+$('st-n').value||1),ch=+$('st-ch').value,bytes;
 if(mp)bytes=(+$('st-br').value)*1000/8*s;else bytes=(+$('st-sr').value)*(+$('st-bd').value/8)*ch*s;bytes*=n;
 var mb=bytes/1048576;$('st-size').textContent=mb>=1024?(mb/1024).toFixed(2)+' GB':mb.toFixed(1)+' MB';var pm=s?mb/n/(s/60):0;$('st-size2').textContent=s?'≈ '+pm.toFixed(1)+' MB per minute per track'+(n>1?' · '+n+' tracks':''):'';
var F=[['WAV 16/44.1',44100*4],['WAV 24/48',48000*6],['WAV 24/96',96000*6],['WAV 32f/48',48000*8],['MP3 320',40000],['MP3 128',16000]],cb=mp?(+$('st-br').value)*125:(+$('st-sr').value)*(+$('st-bd').value/8)*2,mb=function(b){return b*s*n/1048576},mx=Math.max(mb(cb),mb(96000*6)),h='';
F.forEach(function(x,i){var y=8+i*34,v=mb(x[1]),w=mx?v/mx*280:0,me=Math.abs(x[1]-cb)<1&&ch===2;h+='<text x="150" y="'+(y+21)+'" text-anchor="end" class="tl" style="fill:'+(me?'#F59E0B':'#CBD5E1')+'">'+x[0]+'</text><rect x="160" y="'+y+'" width="'+Math.max(w,2)+'" height="26" rx="5" fill="'+(me?'#F59E0B':'#334155')+'"/><text x="'+(168+w)+'" y="'+(y+21)+'" class="tl" style="fill:#fff">'+(v>=1024?(v/1024).toFixed(2)+' GB':v.toFixed(1)+' MB')+'</text>'});$('st-fs').innerHTML=s?h:''}
['st-fmt','st-bd','st-sr','st-br','st-ch','st-min','st-sec','st-n'].forEach(function(i){$(i).addEventListener('input',draw);$(i).addEventListener('change',draw)});draw()})();
JS
		,
	) + ss_tools_a_js() + ss_tools_b_js();
	/* shared helpers: $ · C = speed of sound · nn = note name · num = number from a field · uk = m/ft factor · on = redraw on input · pre = prefill from ?l=&w=&h= */
	echo '<script>(function(){var $=function(i){return document.getElementById(i)},C=343,NN=["C","C♯","D","D♯","E","F","F♯","G","G♯","A","A♯","B"];'
		. 'function nn(f){var m=Math.round(12*Math.log2(f/440)+69);return NN[(m%12+12)%12]+(Math.floor(m/12)-1)}function num(i){var e=$(i);if(!e)return NaN;var v=parseFloat(String(e.value).replace(",","."));return isNaN(v)?NaN:v}'
		. 'function uk(i){return $(i)&&$(i).value==="ft"?.3048:1}function on(a,f){a.forEach(function(i){var e=$(i);if(e){e.addEventListener("input",f);e.addEventListener("change",f)}});f()}'
		. 'function KB(s,lo,hi,mk){var W=[0,2,4,5,7,9,11],n=0,m,x=0,bx=[],h="";for(m=lo;m<=hi;m++)if(W.indexOf(m%12)>=0)n++;var ww=640/n;for(m=lo;m<=hi;m++){var pc=m%12,k=mk[m];if(W.indexOf(pc)>=0){h+="<rect x=\""+(x+1)+"\" y=\"2\" width=\""+(ww-2)+"\" height=\"112\" rx=\"3\" fill=\""+(k?k[0]:"#E2E8F0")+"\"/>";if(k&&k[1])h+="<text x=\""+(x+ww/2)+"\" y=\"104\" text-anchor=\"middle\" class=\"tl\" style=\"fill:#0B1220;font-weight:700\">"+k[1]+"</text>";else if(pc===0)h+="<text x=\""+(x+ww/2)+"\" y=\"104\" text-anchor=\"middle\" class=\"tl\" style=\"fill:#64748B\">C"+(Math.floor(m/12)-1)+"</text>";x+=ww}else bx.push([m,x,k])}bx.forEach(function(b){h+="<rect x=\""+(b[1]-ww*.32)+"\" y=\"2\" width=\""+(ww*.64)+"\" height=\"68\" rx=\"2\" fill=\""+(b[2]?b[2][0]:"#1E293B")+"\"/>"});s.innerHTML=h}'
		. 'function pre(m){try{var q=new URLSearchParams(location.search);for(var k in m)if(q.get(k)&&$(m[k]))$(m[k]).value=q.get(k)}catch(x){}}'
		. 'document.addEventListener("click",function(e){var a=e.target.closest&&e.target.closest("a[data-dims]"),p=document.querySelector(".sst .box [id$=\'-l\']");if(!a||!p)return;var b=p.id.slice(0,-2),q=[];["l","w","h","u"].forEach(function(x){var el=$(b+"-"+x);if(el)q.push(x+"="+encodeURIComponent(el.value))});a.href=a.href.split("?")[0]+"?"+q.join("&")});'
		. 'var cn=document.querySelector(".sst .nav a.on");if(cn)cn.parentNode.scrollLeft=cn.offsetLeft-cn.parentNode.offsetLeft-16;'
		. 'var hd=document.getElementById("ssg");if(hd)document.documentElement.style.setProperty("--sst-top",hd.offsetHeight+"px");'
		. ( isset( $J[ $t ] ) ? $J[ $t ] : '' ) . '})();</script>';
}
