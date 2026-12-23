<?php
/**
 * Sold file + demo switch after the «Track master» robot, stage 2 (23.12.2026, owner «ок» a)+b) via «Задачи», first: Time Goes Fast).
 * The robot (.github/workflows/track-master.yml, mode=apply) puts NEXT to the old files:
 *   ss-paid-files/<sold>-tp.zip  — the same master, only the true peak at −1 dBTP;
 *   uploads/<demo>-sold.mp3      — the demo at the sold file's loudness («demo = purchase»);
 *   uploads/ss-master-<pid>.json — the switch.
 * Runs ONCE per product, by itself, on the next request after the JSON appears:
 *  - the download keeps its id (buyers' download links keep working), only its file path changes to the -tp.zip,
 *    and only if the current file is the zip_old of the JSON and the new zip is on the disk (> 1 MB);
 *  - the demo link (excerpt / content / ACF preview) changes from the current demo to the -sold.mp3 (> 100 KB on disk);
 *    _ss_lufs, _ss_peaks, _ss_dur, _ss_peaks_src from the JSON; caches cleared;
 *  - everything old is kept in the option ss_master_backup_<pid>; old files are never deleted.
 * Undo: option ss_master_undo = <pid> → the product gets its old download path, texts and meta back; flag «undone».
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function ss_tm_flush() {
	if ( function_exists( 'ss_rt_flush' ) ) ss_rt_flush();
	foreach ( array( 'ss_demo_lufs_map', 'ss_rk_home' ) as $t ) delete_transient( $t );
}

add_action( 'init', function () {
	$al = wp_load_alloptions();
	if ( ! empty( $al['ss_master_undo'] ) ) { ss_tm_undo( (int) $al['ss_master_undo'] ); return; }
	if ( (int) ( $al['ss_tm_next'] ?? 0 ) > time() ) return; /* look for the robot's JSON at most every 10 min — no file scan per visitor */
	update_option( 'ss_tm_next', time() + 600, true );
	$up = wp_upload_dir( null, false ); if ( ! empty( $up['error'] ) ) return;
	foreach ( (array) glob( trailingslashit( $up['basedir'] ) . 'ss-master-*.json' ) as $json ) {
		if ( ! preg_match( '/ss-master-(\d+)\.json$/', (string) $json, $m ) ) continue;
		$pid = (int) $m[1];
		if ( ! empty( $al[ 'ss_master_done_' . $pid ] ) || get_transient( 'ss_master_lock_' . $pid ) ) continue;
		set_transient( 'ss_master_lock_' . $pid, 1, 120 );
		ss_tm_apply( $pid, json_decode( (string) file_get_contents( $json ), true ), $up );
	}
}, 31 );

function ss_tm_apply( $pid, $x, $up ) {
	$log = array(); $done = function ( $v ) use ( $pid, &$log ) { update_option( 'ss_master_log_' . $pid, array( gmdate( 'c' ), $log ), false ); update_option( 'ss_master_done_' . $pid, $v, true ); };
	if ( ! is_array( $x ) || (int) ( $x['pid'] ?? 0 ) !== $pid || 'product' !== get_post_type( $pid ) ) { $log[] = 'bad json'; $done( 'error' ); return; }
	$zo = (string) ( $x['zip_old'] ?? '' ); $zn = (string) ( $x['zip_new'] ?? '' ); $d = (array) ( $x['demo'] ?? array() ); $dn = (string) ( $d['new'] ?? '' );
	if ( ! preg_match( '/^[\w.\-]+\.zip$/', $zo ) || ! preg_match( '/^[\w.\-]+-tp\.zip$/', $zn ) || ! preg_match( '/^[\w.\-]+-sold\.mp3$/', $dn ) ) { $log[] = 'bad names'; $done( 'error' ); return; }
	$b = array( 'downloads' => get_post_meta( $pid, '_downloadable_files', true ), 'post_excerpt' => get_post_field( 'post_excerpt', $pid ), 'post_content' => get_post_field( 'post_content', $pid ), 'meta' => array() );
	foreach ( array( 'mp3_file_128kbps:_prewiev_for_play_on_site', '_ss_lufs', '_ss_peaks', '_ss_dur', '_ss_peaks_src' ) as $k ) $b['meta'][ $k ] = get_post_meta( $pid, $k, true );
	/* a) the sold file */
	$dl = is_array( $b['downloads'] ) ? $b['downloads'] : array(); $sw = 0;
	foreach ( $dl as $id => $f ) {
		$path = (string) ( $f['file'] ?? '' );
		if ( basename( $path ) !== $zo ) continue;
		$np = trailingslashit( dirname( $path ) ) . $zn;
		if ( ! is_file( $np ) || filesize( $np ) < 1048576 ) { $log[] = "sold: $zn not on disk — kept $zo"; continue; }
		$dl[ $id ]['file'] = $np; $sw++;
	}
	/* b) the demo */
	$f = trailingslashit( $up['basedir'] ) . $dn; $cur = function_exists( 'ss_product_mp3' ) ? basename( (string) ss_product_mp3( $pid ) ) : '';
	$demo_ok = is_file( $f ) && filesize( $f ) > 102400 && preg_match( '/^[\w.\-]+\.mp3$/', $cur );
	if ( ! $sw && ! $demo_ok ) { $log[] = 'nothing to switch (files missing)'; update_option( 'ss_master_log_' . $pid, array( gmdate( 'c' ), $log ), false ); return; } /* tried again in 10 min */
	update_option( 'ss_master_backup_' . $pid, $b, false );
	if ( $sw ) { update_post_meta( $pid, '_downloadable_files', $dl ); $log[] = "sold: $zo → $zn"; }
	if ( $demo_ok ) {
		global $wpdb;
		$ex = str_replace( $cur, $dn, (string) $b['post_excerpt'] ); $co = str_replace( $cur, $dn, (string) $b['post_content'] );
		if ( $ex !== $b['post_excerpt'] || $co !== $b['post_content'] ) { $wpdb->update( $wpdb->posts, array( 'post_excerpt' => $ex, 'post_content' => $co ), array( 'ID' => $pid ) ); clean_post_cache( $pid ); }
		$k = 'mp3_file_128kbps:_prewiev_for_play_on_site'; $v = $b['meta'][ $k ];
		if ( is_string( $v ) && false !== strpos( $v, $cur ) ) update_post_meta( $pid, $k, str_replace( $cur, $dn, $v ) );
		if ( isset( $d['lufs'] ) ) update_post_meta( $pid, '_ss_lufs', round( (float) $d['lufs'], 1 ) );
		if ( ! empty( $d['peaks'] ) && preg_match( '/^[0-9a-z]{50,400}$/', (string) $d['peaks'] ) ) { update_post_meta( $pid, '_ss_peaks', $d['peaks'] ); update_post_meta( $pid, '_ss_dur', round( (float) $d['dur'], 1 ) ); update_post_meta( $pid, '_ss_peaks_src', $dn ); }
		$log[] = "demo: $cur → $dn (" . ( $d['lufs'] ?? '?' ) . ' LUFS)';
	} else $log[] = "demo: $dn not on disk or no current demo — kept";
	$done( 1 );
	ss_tm_flush();
}

function ss_tm_undo( $pid ) {
	$b = get_option( 'ss_master_backup_' . $pid );
	if ( is_array( $b ) ) {
		global $wpdb;
		if ( is_array( $b['downloads'] ) ) update_post_meta( $pid, '_downloadable_files', $b['downloads'] );
		$wpdb->update( $wpdb->posts, array( 'post_excerpt' => $b['post_excerpt'], 'post_content' => $b['post_content'] ), array( 'ID' => $pid ) ); clean_post_cache( $pid );
		foreach ( (array) $b['meta'] as $k => $v ) { if ( '' === $v || null === $v ) delete_post_meta( $pid, $k ); else update_post_meta( $pid, $k, $v ); }
	}
	delete_option( 'ss_master_undo' ); update_option( 'ss_master_done_' . $pid, 'undone', true ); /* not applied again by itself */
	update_option( 'ss_master_log_' . $pid, array( gmdate( 'c' ), array( is_array( $b ) ? 'undone' : 'undo: no backup' ) ), false );
	ss_tm_flush();
}
