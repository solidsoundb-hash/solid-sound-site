<?php
/**
 * Icons, part 2 («Задачи», 24.12.2026, owner: «и так абсолютно всё на сайте должно быть»).
 * Same system as icons.php (class .ssi, outline, 24-grid, stroke 1.8, colour = text colour, symbols printed once at the end of the page).
 * Here: services & prices, Free, Get Heard, Sell, wiki, footer. ss_icx( 'name' ) = ss_ico() for names icons.php already has,
 * otherwise a symbol from this file. Undo: option ss_icons_off = 1 (same switch as icons.php).
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function ss_icx_set() {
	return array(
		'remix'   => '<path d="M17 2l4 4-4 4"/><path d="M3 11V9a3 3 0 013-3h15"/><path d="M7 22l-4-4 4-4"/><path d="M21 13v2a3 3 0 01-3 3H3"/>', /* loop arrows */
		'remake'  => '<path d="M3 12a9 9 0 109-9"/><path d="M3 4v5h5"/>',                                                    /* redo from scratch */
		'mic'     => '<rect x="9" y="3" width="6" height="11" rx="3"/><path d="M5 11a7 7 0 0014 0M12 18v3M9 21h6"/>',        /* custom production */
		'users'   => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0113 0"/><path d="M16 4.6a3.5 3.5 0 010 6.8M18 14a6.5 6.5 0 013.5 6"/>', /* working together */
		'film'    => '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 4v16M17 4v16M3 9h4M3 15h4M17 9h4M17 15h4"/>', /* video / post production */
		'rocket'  => '<path d="M5 15c-1.5 1.3-2 4-2 6 2 0 4.7-.5 6-2"/><path d="M9 15l-3-3 2.5-5.5C11 2 16 2 21 3c1 5 1 10-3.5 12.5L12 18z"/><circle cx="15" cy="9" r="1.6"/>', /* release */
		'bundle'  => '<circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/>',                                             /* mix + master */
		'refresh' => '<path d="M20 11a8 8 0 00-14.3-4.9L4 8"/><path d="M4 3v5h5"/><path d="M4 13a8 8 0 0014.3 4.9L20 16"/><path d="M20 21v-5h-5"/>', /* revisions included */
		'euro'    => '<path d="M17 6.5A7 7 0 007 12a7 7 0 0010 5.5"/><path d="M4 10h9M4 14h9"/>',                             /* prices in EUR */
		'card'    => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18M7 15h4"/>',                          /* payment */
		'help'    => '<circle cx="12" cy="12" r="9"/><path d="M9.5 9.5a2.5 2.5 0 015 .3c0 1.7-2.5 2.2-2.5 4"/><path d="M12 17h.01"/>', /* questions */
		'gift'    => '<rect x="3" y="8" width="18" height="4"/><path d="M5 12v9h14v-9M12 8v13"/><path d="M12 8C9 8 7 4 9.5 4S12 8 12 8zM12 8c3 0 5-4 2.5-4S12 8 12 8z"/>', /* free */
		'upload'  => '<path d="M12 15V3"/><path d="M7 8l5-5 5 5"/><path d="M5 21h14"/>',                                       /* sell / send */
		'book'    => '<path d="M4 4h6a2 2 0 012 2v14a2 2 0 00-2-2H4z"/><path d="M20 4h-6a2 2 0 00-2 2v14a2 2 0 012-2h6z"/>', /* wiki / guides */
		'mail'    => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',                             /* contact */
		'chat'    => '<path d="M4 5h16v11H9l-5 4z"/>',                                                                         /* forum / message */
		'star'    => '<path d="M12 3l2.8 5.7 6.2.9-4.5 4.4 1.1 6.2L12 17.3 6.4 20.2l1.1-6.2L3 9.6l6.2-.9z"/>',             /* reviews */
		'ear'     => '<path d="M7 9a5 5 0 0110 0c0 3-3 4-3 7a3 3 0 01-6 0"/><path d="M10 9a2 2 0 014 0"/>',                 /* get heard / listening */
	);
}
function ss_icx( $n, $cls = '' ) {
	if ( function_exists( 'ss_ico_on' ) && ! ss_ico_on() ) return '';
	if ( function_exists( 'ss_ico_set' ) ) { $a = ss_ico_set(); if ( isset( $a[ $n ] ) ) return ss_ico( $n, $cls ); }
	$set = ss_icx_set(); if ( ! isset( $set[ $n ] ) ) return function_exists( 'ss_ico' ) ? ss_ico( 'file', $cls ) : '';
	$GLOBALS['ss_icx_used'][ $n ] = 1;
	return '<svg class="ssi' . ( $cls ? ' ' . esc_attr( $cls ) : '' ) . '" width="16" height="16" aria-hidden="true" focusable="false"><use href="#ssi-' . $n . '"/></svg>';
}
add_action( 'wp_footer', function () {
	if ( empty( $GLOBALS['ss_icx_used'] ) ) return;
	$set = ss_icx_set(); $o = '';
	foreach ( array_keys( $GLOBALS['ss_icx_used'] ) as $n ) $o .= '<symbol id="ssi-' . $n . '" viewBox="0 0 24 24">' . $set[ $n ] . '</symbol>';
	echo '<svg width="0" height="0" style="position:absolute" aria-hidden="true">' . $o . '</svg>';
}, 99 );

/* Services & prices (page 1947): icon before every service (tabs + section titles) and before every promise in the trust line. */
function ss_icx_services( $h ) {
	if ( ! function_exists( 'ss_ico_on' ) || ! ss_ico_on() ) return $h;
	$svc = array( 'Mixing' => 'mix', 'Mastering' => 'master', 'Mix + Master' => 'bundle', 'Remix' => 'remix', 'Remake' => 'remake',
		'Custom production' => 'mic', 'Custom Production' => 'mic', 'Project rework' => 'users', 'Project Rework' => 'users',
		'Post production' => 'film', 'Post Production' => 'film', 'Release' => 'rocket' );
	foreach ( $svc as $t => $i ) {
		$ico = ss_icx( $i, 'pr-i' );
		$h = str_replace( '<b>' . $t . '</b>', '<b>' . $ico . $t . '</b>', $h );
		$h = str_replace( '<h2>' . $t . '</h2>', '<h2>' . $ico . $t . '</h2>', $h );
	}
	$trust = array( '✓ Revisions included' => 'refresh', '✓ WAV 24-bit + MP3 320' => 'audio', '✓ Full rights stay with you' => 'license',
		'✓ Prices in EUR' => 'euro', '✓ Pay 50 % now' => 'card', '✓ Free mastering demo' => 'master', '✓ Loyal clients keep their prices' => 'heart' );
	foreach ( $trust as $t => $i ) $h = str_replace( '<li>' . $t, '<li>' . ss_icx( $i, 'pr-i' ) . substr( $t, strlen( '✓ ' ) ), $h );
	$h = str_replace( '<h2>Questions <em>', '<h2>' . ss_icx( 'help', 'pr-i' ) . 'Questions <em>', $h );
	$h = str_replace( '<h2>How it <em>', '<h2>' . ss_icx( 'check', 'pr-i' ) . 'How it <em>', $h );
	return '<style>.pr .pr-i{width:1em;height:1em;margin-right:.4em;color:var(--or,#f5a400);vertical-align:-.12em}.pr-tabs .pr-i{width:15px;height:15px}.pr-tabs a[aria-selected="true"] .pr-i,.pr-tabs a.on .pr-i,.pr-tabs a:hover .pr-i{color:currentColor}.pr-trust .pr-i{width:16px;height:16px;margin-right:6px}html.ss-lite .pr .pr-i{transition:none}</style>' . $h;
}
