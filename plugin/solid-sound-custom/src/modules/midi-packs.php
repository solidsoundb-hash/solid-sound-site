<?php
/**
 * MIDI packs → DRAFT products (30.12.2026, owner via «Задачи»). The GitHub Action «MIDI packs» (tools/midi/als2mid.js) puts the zips
 * and packs.json into ss-paid-files/midi/ — outside the web root, like the template files themselves. When that packs.json changes,
 * this makes (once) for each of our templates a draft «<Template> — MIDI Pack»: virtual + downloadable (the zip, served by Woo only
 * after purchase), NO price (the owner sets it and publishes), the template's cover and MP3 preview, the list of parts; and a draft
 * «Solid Sound MIDI Sampler (free)» (price 0 — for the e-mail form with consent once published). Nothing is published here; existing
 * drafts are only updated (same file / parts), never duplicated. Off: option ss_midi_off = 1.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function ss_midi_dir() { return dirname( untrailingslashit( ABSPATH ) ) . '/ss-paid-files/midi'; }
add_action( 'init', function () {
	if ( get_option( 'ss_midi_off' ) || ! function_exists( 'wc_get_product' ) ) return;
	$f = ss_midi_dir() . '/packs.json'; if ( ! @is_readable( $f ) ) return;
	$v = (string) @filemtime( $f ) . ':' . (string) @filesize( $f ) . ':v2'; if ( get_option( 'ss_midi_done' ) === $v ) return;
	if ( get_transient( 'ss_midi_lock' ) ) return; set_transient( 'ss_midi_lock', 1, 120 );
	$d = json_decode( (string) file_get_contents( $f ), true ); if ( ! is_array( $d ) ) return;
	$n = 0;
	foreach ( (array) ( $d['items'] ?? array() ) as $tid => $p ) { if ( ss_midi_product( (int) $tid, $p, false ) ) $n++; }
	if ( ! empty( $d['sampler']['file'] ) ) { if ( ss_midi_product( 0, $d['sampler'], true ) ) $n++; }
	update_option( 'ss_midi_done', $v, false ); update_option( 'ss_midi_last', gmdate( 'Y-m-d H:i' ) . ' UTC · ' . $n . ' drafts', false );
	delete_transient( 'ss_midi_lock' );
}, 50 );

function ss_midi_product( $tid, $p, $free ) {
	$file = ss_midi_dir() . '/' . basename( (string) ( $p['file'] ?? '' ) ); if ( ! @is_readable( $file ) ) return 0;
	$src = $free ? 'sampler' : (string) $tid;
	$ex = get_posts( array( 'post_type' => 'product', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => '_ss_midi_src', 'meta_value' => $src, 'suppress_filters' => true ) );
	$tpl = $tid ? wc_get_product( $tid ) : null; if ( ! $free && ! $tpl ) return 0;
	$name = $free ? 'Solid Sound MIDI Sampler (free)' : $tpl->get_name() . ' — MIDI Pack';
	$parts = array_map( 'sanitize_text_field', (array) ( $p['parts'] ?? array() ) );
	/* the real part types («Pitch — Bass 2 — …» → bass), so the text never promises chords that are not there */
	$ty = array(); foreach ( $parts as $x ) if ( preg_match( '~—\s*(Melody|Bass|Chords|Arp|Stabs)~u', $x, $tm ) ) $ty[ strtolower( 'Melody' === $tm[1] ? 'melodies' : ( 'Bass' === $tm[1] ? 'bass' : ( 'Chords' === $tm[1] ? 'chords' : ( 'Arp' === $tm[1] ? 'arps' : 'stabs' ) ) ) ) ] = 1;
	$ty = array_keys( $ty ); $tyt = $ty ? ( count( $ty ) > 1 ? implode( ', ', array_slice( $ty, 0, -1 ) ) . ' and ' . end( $ty ) : $ty[0] ) : 'melodic parts';
	$list = '<ul>' . implode( '', array_map( function ( $x ) { return '<li>' . esc_html( $x ) . '</li>'; }, $parts ) ) . '</ul>';
	if ( $free ) {
		$short = 'Free MIDI parts from our Ableton templates — ' . count( $parts ) . ' .mid files to drag into any DAW. Royalty-free in your own music.';
		$desc = '<p>' . esc_html( $short ) . '</p>' . $list . '<p>Full MIDI packs and the complete Ableton projects are in the <a href="/en/all-products/">catalogue</a>.</p>';
	} else {
		$prev = '';
		if ( preg_match( '~\[audio[^\]]*mp3="([^"]+)"~', (string) get_post_field( 'post_excerpt', $tid ) . (string) get_post_field( 'post_content', $tid ), $m ) ) $prev = '[audio mp3="' . esc_url_raw( $m[1] ) . '"][/audio]';
		$short = $prev . ' ' . count( $parts ) . ' MIDI parts from the ' . $tpl->get_name() . ' Ableton template' . ( ! empty( $p['bpm'] ) ? ', ' . (int) $p['bpm'] . ' BPM' : '' ) . ( ! empty( $p['key'] ) ? ', ' . sanitize_text_field( $p['key'] ) : '' ) . ': ' . $tyt . ' as .mid files for any DAW. Royalty-free in your own music.';
		$desc = '<p>The melodic parts of <a href="' . esc_url( get_permalink( $tid ) ) . '">' . esc_html( $tpl->get_name() ) . '</a> as standard MIDI files — no drums, no audio. Drag a file onto your own synth and build from there.</p>' . $list . '<p>Want the whole track with sounds, effects and arrangement? Get the full <a href="' . esc_url( get_permalink( $tid ) ) . '">Ableton template</a>.</p>';
	}
	$pr = $ex ? wc_get_product( (int) $ex[0] ) : new WC_Product_Simple();
	if ( ! $pr ) return 0;
	if ( $ex && 'draft' !== $pr->get_status() ) return 0; /* the owner already published it — don't touch a live product */
	if ( ! $ex ) { $pr->set_name( $name ); $pr->set_status( 'draft' ); $pr->set_regular_price( $free ? '0' : '' ); $pr->set_sold_individually( true ); }
	$pr->set_short_description( trim( $short ) ); $pr->set_description( $desc ); /* drafts follow the latest pack */
	$pr->set_virtual( true ); $pr->set_downloadable( true );
	$dl = new WC_Product_Download(); $dl->set_name( basename( $file, '.zip' ) ); $dl->set_file( $file ); $dl->set_id( md5( $file ) );
	$pr->set_downloads( array( $dl ) ); $pr->set_download_limit( -1 ); $pr->set_download_expiry( -1 );
	if ( $tpl ) { if ( $tpl->get_image_id() ) $pr->set_image_id( $tpl->get_image_id() ); $pr->set_category_ids( $tpl->get_category_ids() ); }
	$id = $pr->save(); if ( ! $id ) return 0;
	update_post_meta( $id, '_ss_midi_src', $src ); update_post_meta( $id, '_ss_midi_parts', count( $parts ) );
	return $id;
}

/* ---------- 30.12 owner: «положи пробник, я проверю» — the free MIDI sampler is the first free file on /en/free/ ----------
 * The Free zone (custom.php ss_free) lists published products in the «free» category and gives the file after the sign-up form
 * (name, e-mail, consent) → CRM (crm-radar.php ss_crm_free_optin) + Brevo. Here only the sampler: category «free», price 0,
 * a template cover, published. The paid packs stay drafts. */
add_action( 'init', function () {
	if ( get_option( 'ss_midi_off' ) || get_option( 'ss_midi_free' ) || ! function_exists( 'wc_get_product' ) ) return;
	$s = get_posts( array( 'post_type' => 'product', 'post_status' => array( 'draft', 'publish' ), 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => '_ss_midi_src', 'meta_value' => 'sampler', 'suppress_filters' => true ) );
	if ( ! $s ) return; $p = wc_get_product( (int) $s[0] ); if ( ! $p || ! $p->get_downloads() ) return;
	$t = term_exists( 'free', 'product_cat' ); if ( ! $t ) $t = wp_insert_term( 'Free', 'product_cat', array( 'slug' => 'free' ) );
	$tid = is_array( $t ) ? (int) $t['term_id'] : (int) $t; if ( ! $tid ) return;
	if ( ! $p->get_image_id() ) { $k = wc_get_product( 61 ); if ( $k && $k->get_image_id() ) $p->set_image_id( $k->get_image_id() ); }
	$p->set_category_ids( array_unique( array_merge( $p->get_category_ids(), array( $tid ) ) ) );
	$p->set_regular_price( '0' ); $p->set_status( 'publish' ); $p->set_catalog_visibility( 'visible' );
	$p->set_short_description( 'Free MIDI parts from our Ableton templates Infinity, Intricate, Kratos, Mutualism, Pitch and Protos — melodies and bass as .mid files for any DAW. Royalty-free in your own music.' );
	if ( $p->save() ) update_option( 'ss_midi_free', gmdate( 'Y-m-d H:i' ), false );
}, 70 );
