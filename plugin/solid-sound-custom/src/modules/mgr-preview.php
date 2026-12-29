<?php
/**
 * Managers showcase — anonymous audio previews (29.12.2026, owner via «Задачи»: «треки артистов в виде плеера без ссылок, чтобы
 * нельзя было понять, кто артист»). The server does NOT cut audio (100 CPU-min/day limit): it only keeps a queue file and
 * reads a map. The GitHub Action «Manager previews» (.github/workflows/mgr-previews.yml + tools/mgr_previews.py, ffmpeg) takes the
 * queue over FTP, downloads the artist's file, cuts ~2.5 min, lays a «Solid Sound» voice tag every ~30 s, 128 kbps MP3, uploads it
 * as wp-content/uploads/ss-prev/<random>.mp3 and updates ss-prev/map.json ({"<submission id>": "<file>.mp3"}).
 *  - sources: a file uploaded in the Get heard form (ss-prev/src/<random>.<ext>, _ss_file) or a download link (_ss_dl);
 *    a plain set link that is a direct file / Dropbox / Google Drive also works. SoundCloud / YouTube / Mixcloud are never
 *    downloaded (their rules) → the card says «audio on request».
 *  - the queue file has a random name (option ss_mgrp_q) and the folder refuses listing; nothing here runs per visitor except
 *    reading the small map.json on the showcase page.
 * Off: option ss_mgrp_off = 1 (the showcase then shows «audio on request» everywhere).
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function ss_mgrp_dir( $sub = '' ) {
	$u = wp_upload_dir( null, false ); $d = trailingslashit( $u['basedir'] ) . 'ss-prev' . ( $sub ? '/' . $sub : '' );
	if ( ! is_dir( $d ) ) { wp_mkdir_p( $d ); @file_put_contents( $d . '/index.php', "<?php\n// Silence." ); @file_put_contents( $d . '/.htaccess', "Options -Indexes\n<FilesMatch \"^q-.*\\.json$\">\nRequire all denied\n</FilesMatch>\n" ); }
	return $d;
}
function ss_mgrp_url( $file ) { $u = wp_upload_dir( null, false ); return trailingslashit( $u['baseurl'] ) . 'ss-prev/' . rawurlencode( $file ); }
/* where the Action can take the audio from ('' = nothing we may download) */
function ss_mgrp_src( $id ) {
	$f = (string) get_post_meta( $id, '_ss_file', true ); if ( $f ) return 'ftp:src/' . basename( $f );
	foreach ( array( (string) get_post_meta( $id, '_ss_dl', true ), (string) get_post_meta( $id, '_ss_link', true ) ) as $u ) {
		if ( ! $u || preg_match( '#(soundcloud\.com|youtu\.?be|mixcloud\.com|spotify\.com|instagram\.com|on\.soundcloud)#i', $u ) ) continue;
		if ( preg_match( '#(dropbox\.com|drive\.google\.com|docs\.google\.com|\.(mp3|wav|aiff?|flac|m4a)(\?|$))#i', $u ) ) return $u;
		if ( $u === (string) get_post_meta( $id, '_ss_dl', true ) ) return $u; /* the artist called it a download link — try it */
	}
	return '';
}
function ss_mgrp_map() {
	static $m = null; if ( null !== $m ) return $m;
	$f = ss_mgrp_dir() . '/map.json'; $m = is_readable( $f ) ? (array) json_decode( (string) file_get_contents( $f ), true ) : array();
	return $m;
}
function ss_mgrp_preview( $id ) { if ( get_option( 'ss_mgrp_off' ) ) return ''; $m = ss_mgrp_map(); return ! empty( $m[ (string) $id ] ) && preg_match( '/^[a-f0-9]{16,40}\.mp3$/', $m[ (string) $id ] ) ? ss_mgrp_url( $m[ (string) $id ] ) : ''; }
/* rewrite the queue: agreed artists with a usable source and no preview yet */
function ss_mgrp_queue() {
	if ( get_option( 'ss_mgrp_off' ) ) return;
	$tok = (string) get_option( 'ss_mgrp_q' ); if ( ! $tok ) { $tok = wp_generate_password( 24, false ); update_option( 'ss_mgrp_q', $tok, false ); }
	$map = ss_mgrp_map(); $q = array();
	foreach ( get_posts( array( 'post_type' => 'ss_set', 'post_status' => array( 'private', 'publish' ), 'numberposts' => 200, 'fields' => 'ids', 'suppress_filters' => true, 'meta_key' => '_ss_mgr_ok', 'meta_value' => '1' ) ) as $id ) {
		if ( ! empty( $map[ (string) $id ] ) || 'hide' === get_post_meta( $id, '_ss_mgr_show', true ) ) continue;
		$s = ss_mgrp_src( $id ); if ( $s ) $q[] = array( 'id' => (int) $id, 'src' => $s );
	}
	$dir = ss_mgrp_dir();
	foreach ( (array) glob( $dir . '/q-*.json' ) as $old ) if ( basename( $old ) !== 'q-' . $tok . '.json' ) @unlink( $old );
	@file_put_contents( $dir . '/q-' . $tok . '.json', wp_json_encode( $q ) );
}
/* new submission (meta is written right after insert) or an admin save → refresh the queue at the end of that request */
add_action( 'wp_insert_post', function ( $id, $p ) { if ( 'ss_set' === $p->post_type && empty( $GLOBALS['ss_mgrp_sd'] ) ) { $GLOBALS['ss_mgrp_sd'] = 1; register_shutdown_function( 'ss_mgrp_queue' ); } }, 30, 2 );
/* the Get heard form: an optional audio file (kept under a random name, only the Action reads it) */
function ss_mgrp_take_upload() {
	if ( empty( $_FILES['audio']['name'] ) || ! empty( $_FILES['audio']['error'] ) ) return '';
	$name = (string) $_FILES['audio']['name']; $ext = strtolower( pathinfo( $name, PATHINFO_EXTENSION ) );
	if ( ! in_array( $ext, array( 'mp3', 'wav', 'aif', 'aiff', 'flac', 'm4a' ), true ) ) return '';
	if ( (int) $_FILES['audio']['size'] < 100000 || (int) $_FILES['audio']['size'] > ss_mgrp_max_mb() * 1048576 ) return ''; /* not a set / over the limit */
	$fh = @fopen( $_FILES['audio']['tmp_name'], 'rb' ); $head = $fh ? (string) fread( $fh, 12 ) : ''; if ( $fh ) fclose( $fh );
	if ( ! preg_match( '/^(ID3|\xFF[\xE0-\xFF]|RIFF|FORM|fLaC|....ftyp)/s', $head ) ) return ''; /* audio signatures only */
	$file = bin2hex( random_bytes( 16 ) ) . '.' . $ext; $to = ss_mgrp_dir( 'src' ) . '/' . $file;
	if ( ! @move_uploaded_file( $_FILES['audio']['tmp_name'], $to ) ) return '';
	@chmod( $to, 0644 ); return $file;
}
function ss_mgrp_max_mb() { return max( 1, min( 150, (int) floor( wp_max_upload_size() / 1048576 ) ) ); } /* owner: «до ~150 МБ» */
/* the showcase «about»: no links, @handles, e-mails, phone numbers or the artist's own name */
function ss_mgrp_clean( $text, $name ) {
	$t = preg_replace( array( '~https?://\S+~i', '~www\.\S+~i', '~\b\S+@\S+\.\w+\b~', '~@[\w.]+~u', '~\+?\d[\d\s().-]{7,}\d~', '~\b[\w-]+\.(com|net|org|io|fm|me|de|fr|ru|ua|co|uk|es|it)\b~i' ), ' ', (string) $text );
	$parts = array_filter( array_merge( array( $name ), preg_split( '~[\s/&|,+]+~u', (string) $name ) ), function ( $w ) { return mb_strlen( $w ) >= 3 && ! preg_match( '~^(dj|the|and|feat|mc)$~i', $w ); } );
	foreach ( $parts as $w ) $t = preg_replace( '~' . preg_quote( $w, '~' ) . '~iu', '', $t );
	/* «I'm Liam Partridge, manager of …» — a person's name right after the intro words goes too */
	$t = preg_replace( '~\b(I[\'’]?m|I am|My name is|This is|Hi,? I[\'’]?m)\s+((?:[\p{Lu}][\p{L}\'’-]+\s*){1,3})~u', '$1 ', $t );
	$t = preg_replace( array( '~\b(I[\'’]?m|I am|My name is|This is|we are)\s*~iu', '~\b(the\s+)?manager of\s*[,.]?~iu', '~\(\s*\)~', '~\s+([,.!?])~', '~([,.])\1+~', '~\s{2,}~', '~^[\s,.\-–—:]+~u' ), array( '', '', '', '$1', '$1', ' ', '' ), $t );
	$t = trim( (string) preg_replace( '~\b(follow|check out|listen on)\s*[.!]?$~i', '', trim( $t ) ) );
	return wp_trim_words( mb_strtoupper( mb_substr( $t, 0, 1 ) ) . mb_substr( $t, 1 ), 34, '…' );
}
/* first run after the deploy: create the folder, token and queue once */
add_action( 'init', function () { if ( ! get_option( 'ss_mgrp_q' ) && ! get_option( 'ss_mgrp_off' ) ) ss_mgrp_queue(); }, 40 );
