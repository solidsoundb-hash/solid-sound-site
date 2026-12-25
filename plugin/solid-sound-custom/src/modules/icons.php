<?php
/**
 * One icon system for the whole site (24.12.2026, owner via «Задачи»: «всё должно быть обозначено значками, понятными, логичными»;
 * «и так абсолютно всё на сайте должно быть»). One meaning = one icon everywhere: sliders, catalogue, product page, filters, cart…
 * Table «meaning → icon»: reports/designer/icons-slider/README.md.
 * How: ss_ico( 'bpm' ) prints <svg><use href="#ssi-bpm"/></svg>; the symbols themselves are printed ONCE at the end of the page,
 * and only those that the page used — no icon font, no library, no extra request, a few hundred bytes (gzip).
 * Style: outline, 24-grid, stroke 1.8, colour = text colour (CSS decides: orange accent in specs, green for perks).
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function ss_ico_set() {
	return array(
		/* product parameters */
		'bpm'      => '<path d="M8.5 21h7L13 4h-2z"/><path d="M12 15l5-8"/><path d="M9.6 17.5h4.8"/>',                                         /* metronome */
		'key'      => '<path d="M12.5 21c-1.6.4-3-.6-3-2s1.5-2.1 2.6-1.6c1 .5.9 2.1-.3 3.6"/><path d="M12 17V4.5c0-1.7 2.6-1.9 2.6.2 0 2.6-5.6 4.4-5.6 8.4 0 2.6 2.1 3.9 4 3.9s3.4-1.3 3.4-3-1.4-2.8-3-2.8-3 1.1-3 2.8"/>', /* treble clef */
		'len'      => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',                                                         /* clock */
		'genre'    => '<path d="M4 20V10M9 20V4M14 20v-8M19 20V7"/>',                                                                  /* equaliser */
		'mood'     => '<path d="M3 12h4l2-5 4 10 2-5h6"/>',                                                                              /* pulse */
		'music'    => '<path d="M9 18V5l11-2v13"/><circle cx="6.5" cy="18" r="2.5"/><circle cx="17.5" cy="16" r="2.5"/>',              /* note: format «music» */
		'template' => '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 8h18M7 12h5M7 16h9M15 12h2"/>',                     /* DAW window: format «template» */
		'preset'   => '<path d="M6.3 18.7a8 8 0 1111.4 0"/><circle cx="12" cy="13" r="4"/><path d="M12 13l2-2.5"/>',               /* synth knob: format «preset» */
		'daw'      => '<path d="M6 3h8l4 4v14H6z"/><path d="M14 3v4h4"/><path d="M9 13v4M12 11v6M15 14v3"/>',                            /* project file (Ableton / DAW) */
		'plug'     => '<path d="M9 3v5M15 3v5M7 8h10v3a5 5 0 01-10 0zM12 16v5"/>',                                                      /* plugins */
		'os'       => '<rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/>',                                   /* works on (computer) */
		'audio'    => '<path d="M3 12h2M7 8v8M11 5v14M15 9v6M19 11v2"/>',                                                               /* audio stems */
		'midi'     => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M8 5v8M12 5v8M16 5v8"/>',                              /* MIDI / keys */
		'send'     => '<path d="M9 14l-5-5 5-5"/><path d="M4 9h10a6 6 0 010 12h-2"/>',                                                  /* sends / returns */
		'size'     => '<path d="M4 7h16v10H4z"/><path d="M8 11h1M12 11h1"/>',                                                           /* file size / drive */
		'layers'   => '<path d="M12 3l9 5-9 5-9-5z"/><path d="M3 13l9 5 9-5"/>',                                                         /* number of presets */
		'license'  => '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/><path d="M8.5 12l2.5 2.5 4.5-5"/>',                        /* shield + check: royalty-free */
		'folder'   => '<path d="M3 7h6l2 2h10v10H3z"/>',                                                                                /* categories */
		'tag'      => '<path d="M5 9h14M5 15h14M10 4L8 20M16 4l-2 16"/>',                                                              /* # tags */
		'download' => '<path d="M12 3v12"/><path d="M7 10l5 5 5-5"/><path d="M5 21h14"/>',                                               /* instant download */
		'file'     => '<path d="M6 3h8l4 4v14H6z"/><path d="M14 3v4h4"/>',                                                              /* anything else */
		/* actions */
		'play'     => '<path d="M8 5v14l11-7z"/>',
		'cart'     => '<path d="M3 4h2l2.4 11.2a2 2 0 002 1.6h7.7a2 2 0 002-1.5L21 8H6"/><circle cx="10" cy="20" r="1.2"/><circle cx="17" cy="20" r="1.2"/>',
		'heart'    => '<path d="M12 20.5s-7.5-4.6-7.5-10.2A4.3 4.3 0 0112 7.6a4.3 4.3 0 017.5 2.7c0 5.6-7.5 10.2-7.5 10.2z"/>',
		'lock'     => '<rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 018 0v3"/>',                            /* secure payment */
		'mix'      => '<path d="M4 21v-7M4 10V3M12 21v-9M12 8V3M20 21v-5M20 12V3M2 14h4M10 8h4M18 16h4"/>',                            /* mixing (faders) */
		'master'   => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="3"/>',                                                 /* mastering (record) */
		'time'     => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',                                                         /* turnaround */
		'check'    => '<path d="M20 6L9 17l-5-5"/>',
		'help'     => '<circle cx="12" cy="12" r="9"/><path d="M9.5 9.5a2.5 2.5 0 015 0c0 1.7-2.5 2-2.5 4M12 17h.01"/>',                       /* FAQ */
		'mic'      => '<rect x="9" y="3" width="6" height="11" rx="3"/><path d="M5 11a7 7 0 0014 0M12 18v3M9 21h6"/>',                     /* studio / custom production */
		'price'    => '<path d="M3 12V4h8l10 10-8 8z"/><circle cx="7.5" cy="8.5" r="1.5"/>',                                          /* price / quote */
		'release'  => '<path d="M22 2L11 13"/><path d="M22 2l-7 20-4-9-9-4z"/>',                                                         /* release / send out */
		'info'     => '<circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/>',                                                      /* how it works */
		'alert'    => '<path d="M12 3l10 18H2z"/><path d="M12 10v4M12 17h.01"/>',                                                          /* what is wrong now */
	);
}
/* meaning → icon name for product specs labels (any language label is mapped in English before translation) */
function ss_ico_for_label( $label ) {
	$l = strtolower( trim( wp_strip_all_tags( (string) $label ) ) );
	$m = array( 'bpm' => 'bpm', 'tempo' => 'bpm', 'key' => 'key', 'root key' => 'key', 'length' => 'len', 'duration' => 'len', 'genre' => 'genre', 'genres' => 'genre',
		'product genres' => 'genre', 'mood' => 'mood', 'format' => 'file', 'product format' => 'file', 'daw' => 'daw', 'ableton' => 'daw', 'version' => 'daw',
		'plugins' => 'plug', 'synth' => 'preset', 'works on' => 'os', 'size' => 'size', 'presets' => 'layers', 'license' => 'license',
		'product categories' => 'folder', 'categories' => 'folder', 'product tags' => 'tag', 'tags' => 'tag' );
	return $m[ $l ] ?? '';
}
/* undo in one setting: option ss_icons_off = 1 → no icons anywhere (pages look as before 24.12) */
function ss_ico_on() { static $on = null; if ( null === $on ) $on = ! get_option( 'ss_icons_off' ); return $on; }
function ss_ico( $n, $cls = '' ) {
	$set = ss_ico_set(); if ( ! isset( $set[ $n ] ) ) $n = 'file';
	$GLOBALS['ss_ico_used'][ $n ] = 1;
	return '<svg class="ssi' . ( $cls ? ' ' . esc_attr( $cls ) : '' ) . '" width="16" height="16" aria-hidden="true" focusable="false"><use href="#ssi-' . $n . '"/></svg>';
}
add_action( 'wp_footer', function () {
	if ( empty( $GLOBALS['ss_ico_used'] ) ) return;
	$set = ss_ico_set(); $o = '';
	foreach ( array_keys( $GLOBALS['ss_ico_used'] ) as $n ) $o .= '<symbol id="ssi-' . $n . '" viewBox="0 0 24 24">' . $set[ $n ] . '</symbol>';
	echo '<svg width="0" height="0" style="position:absolute" aria-hidden="true">' . $o . '</svg>';
}, 99 );
add_action( 'wp_head', function () { if ( ! ss_ico_on() ) { echo '<style id="ss-ico">.ssi{display:none!important}</style>'; return; } echo '<style id="ss-ico">.ssi{flex:none;display:inline-block;vertical-align:-3px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}</style>'; }, 5 );
