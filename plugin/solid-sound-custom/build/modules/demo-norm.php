<?php
/**
 * Switch the 9 old demos to their −9 LUFS files (18.12.2026 owner «да», option (a); files made by the «Demo loudness files» robot,
 * .github/workflows/demo-norm.yml → uploads/<name>-norm.mp3 + uploads/ss-demo-norm.json). Runs ONCE, by itself, after the robot:
 *  - only products listed in the JSON, only when the new file is really on the disk (> 100 KB);
 *  - in each product only the demo link changes: excerpt / content / ACF «mp3 preview» (old file name → new file name);
 *    then _ss_lufs, _ss_peaks, _ss_dur, _ss_peaks_src are set from the JSON (measured on the new file), caches cleared;
 *  - the old values are kept in the option ss_demo_norm_backup; old files are not deleted.
 * Undo: option ss_demo_norm_undo = 1 → every product gets its old texts and meta back (on the next page view), the flag is cleared.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function ss_demo_norm_fields() { return array( 'mp3_file_128kbps:_prewiev_for_play_on_site' ); }
function ss_demo_norm_flush() {
	if ( function_exists( 'ss_rt_flush' ) ) ss_rt_flush();
	foreach ( array( 'ss_demo_lufs_map', 'ss_rk_home' ) as $t ) delete_transient( $t );
}

add_action( 'init', function () {
	$al = wp_load_alloptions();
	if ( ! empty( $al['ss_demo_norm_undo'] ) ) { ss_demo_norm_undo(); return; }
	if ( ! empty( $al['ss_demo_norm_done'] ) ) return;
	$up = wp_upload_dir( null, false ); if ( ! empty( $up['error'] ) ) return;
	$json = trailingslashit( $up['basedir'] ) . 'ss-demo-norm.json';
	if ( ! is_readable( $json ) ) return;
	if ( get_transient( 'ss_demo_norm_lock' ) ) return; set_transient( 'ss_demo_norm_lock', 1, 120 );
	$map = json_decode( (string) file_get_contents( $json ), true );
	if ( ! is_array( $map ) || ! $map ) return;
	global $wpdb; $bak = array(); $log = array();
	foreach ( $map as $pid => $x ) {
		$pid = (int) $pid; $old = (string) ( $x['old'] ?? '' ); $new = (string) ( $x['new'] ?? '' );
		if ( ! $pid || 'product' !== get_post_type( $pid ) || ! preg_match( '/^[\w.\-]+\.mp3$/', $old ) || ! preg_match( '/^[\w.\-]+-norm\.mp3$/', $new ) ) { $log[] = "$pid skip: bad entry"; continue; }
		$f = trailingslashit( $up['basedir'] ) . $new;
		if ( ! is_file( $f ) || filesize( $f ) < 102400 ) { $log[] = "$pid skip: $new not on disk"; continue; }
		$p = get_post( $pid );
		$b = array( 'post_excerpt' => $p->post_excerpt, 'post_content' => $p->post_content, 'meta' => array() );
		foreach ( array_merge( ss_demo_norm_fields(), array( '_ss_lufs', '_ss_peaks', '_ss_dur', '_ss_peaks_src' ) ) as $k ) $b['meta'][ $k ] = get_post_meta( $pid, $k, true );
		$b['old'] = $old; $b['old_lufs'] = $b['meta']['_ss_lufs'];
		$bak[ $pid ] = $b;
		$ex = str_replace( $old, $new, $p->post_excerpt ); $co = str_replace( $old, $new, $p->post_content );
		if ( $ex !== $p->post_excerpt || $co !== $p->post_content ) { $wpdb->update( $wpdb->posts, array( 'post_excerpt' => $ex, 'post_content' => $co ), array( 'ID' => $pid ) ); clean_post_cache( $pid ); }
		foreach ( ss_demo_norm_fields() as $k ) { $v = get_post_meta( $pid, $k, true ); if ( is_string( $v ) && false !== strpos( $v, $old ) ) update_post_meta( $pid, $k, str_replace( $old, $new, $v ) ); }
		if ( isset( $x['lufs'] ) ) update_post_meta( $pid, '_ss_lufs', round( (float) $x['lufs'], 1 ) );
		if ( ! empty( $x['peaks'] ) && preg_match( '/^[0-9a-z]{50,400}$/', $x['peaks'] ) ) { update_post_meta( $pid, '_ss_peaks', $x['peaks'] ); update_post_meta( $pid, '_ss_dur', round( (float) $x['dur'], 1 ) ); update_post_meta( $pid, '_ss_peaks_src', $new ); }
		$log[] = "$pid $old → $new (" . ( $x['lufs'] ?? '?' ) . ' LUFS)';
	}
	update_option( 'ss_demo_norm_backup', $bak, false );
	update_option( 'ss_demo_norm_log', array( gmdate( 'c' ), $log ), false );
	update_option( 'ss_demo_norm_done', 1, true );
	ss_demo_norm_flush();
}, 30 );

function ss_demo_norm_undo() {
	global $wpdb; $bak = (array) get_option( 'ss_demo_norm_backup', array() );
	foreach ( $bak as $pid => $b ) {
		$wpdb->update( $wpdb->posts, array( 'post_excerpt' => $b['post_excerpt'], 'post_content' => $b['post_content'] ), array( 'ID' => (int) $pid ) ); clean_post_cache( (int) $pid );
		foreach ( (array) $b['meta'] as $k => $v ) { if ( '' === $v || null === $v ) delete_post_meta( (int) $pid, $k ); else update_post_meta( (int) $pid, $k, $v ); }
	}
	update_option( 'ss_demo_norm_log', array( gmdate( 'c' ), array( 'undone: ' . count( $bak ) . ' products' ) ), false );
	delete_option( 'ss_demo_norm_undo' ); update_option( 'ss_demo_norm_done', 'undone', true ); /* «undone»: not applied again by itself */
	ss_demo_norm_flush();
}
