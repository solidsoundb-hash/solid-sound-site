<?php
/**
 * Memory/slow-request log (19.12.2026, «Задачи»; docs/tasks/memory-spikes-2026-12-19.md).
 * The host hits its 1.5 GB memory limit a few times a day and refuses requests; its error log is empty.
 * At the end of every request we compare two numbers PHP already knows (peak memory, elapsed time) — no DB, no file
 * access unless the request was heavy. Only heavy ones (peak ≥ 128 MB or ≥ 8 s) get one line in
 * uploads/ss-logs/mem.log: UTC time, peak MB, seconds, type (cron / ajax / rest / admin / page), method, URL path,
 * ajax action, cron hooks that were due, and the last few slow hooks. The file is capped at 1 MB (old half dropped).
 * Off: option ss_memlog_off = 1. Remove after the diagnosis.
 */
if ( ! defined( 'ABSPATH' ) ) exit;
if ( get_option( 'ss_memlog_off' ) ) return;

$GLOBALS['ss_ml_t0'] = isset( $_SERVER['REQUEST_TIME_FLOAT'] ) ? (float) $_SERVER['REQUEST_TIME_FLOAT'] : microtime( true );

/* cron: remember which hooks were due (only in a cron request — cheap there) */
add_action( 'init', function () {
	if ( ! wp_doing_cron() || ! function_exists( 'wp_get_ready_cron_jobs' ) ) return;
	$h = array();
	foreach ( (array) wp_get_ready_cron_jobs() as $ts => $hooks ) foreach ( (array) $hooks as $hook => $x ) $h[ $hook ] = 1;
	$GLOBALS['ss_ml_cron'] = array_keys( $h );
}, 1 );

register_shutdown_function( function () {
	$peak = memory_get_peak_usage( true ) / 1048576;
	$sec  = microtime( true ) - $GLOBALS['ss_ml_t0'];
	$err  = error_get_last();
	$fatal = $err && in_array( $err['type'], array( E_ERROR, E_CORE_ERROR, E_COMPILE_ERROR ), true );
	if ( $peak < 128 && $sec < 8 && ! $fatal ) return;
	$type = wp_doing_cron() ? 'cron' : ( wp_doing_ajax() ? 'ajax' : ( ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ? 'rest' : ( is_admin() ? 'admin' : 'page' ) ) );
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? strtok( (string) $_SERVER['REQUEST_URI'], '?' ) : '-';
	$act  = isset( $_REQUEST['action'] ) ? preg_replace( '/[^\w\-]/', '', (string) $_REQUEST['action'] ) : '';
	$line = gmdate( 'Y-m-d H:i:s' ) . sprintf( ' %dMB %.1fs ', $peak, $sec ) . $type . ' ' . ( isset( $_SERVER['REQUEST_METHOD'] ) ? $_SERVER['REQUEST_METHOD'] : '-' ) . ' ' . substr( $uri, 0, 160 )
		. ( $act ? ' action=' . substr( $act, 0, 60 ) : '' )
		. ( ! empty( $GLOBALS['ss_ml_cron'] ) ? ' cron=' . substr( implode( ',', $GLOBALS['ss_ml_cron'] ), 0, 300 ) : '' )
		. ( $fatal ? ' FATAL=' . substr( preg_replace( '/\s+/', ' ', $err['message'] ), 0, 200 ) . ' @' . basename( $err['file'] ) . ':' . $err['line'] : '' )
		. ' limit=' . ini_get( 'memory_limit' ) . "\n";
	$up = function_exists( 'wp_upload_dir' ) ? wp_upload_dir( null, false ) : null;
	$dir = ( $up && ! empty( $up['basedir'] ) ? $up['basedir'] : WP_CONTENT_DIR . '/uploads' ) . '/ss-logs';
	if ( ! is_dir( $dir ) ) @mkdir( $dir, 0755, true );
	if ( ! file_exists( $dir . '/.htaccess' ) ) { @file_put_contents( $dir . '/.htaccess', "Require all denied\nDeny from all\n" ); @file_put_contents( $dir . '/index.html', '' ); } /* logs are private */
	$f = $dir . '/mem.log';
	if ( @filesize( $f ) > 1048576 ) { $old = @file_get_contents( $f ); @file_put_contents( $f, substr( $old, (int) ( strlen( $old ) / 2 ) ) ); }
	@file_put_contents( $f, $line, FILE_APPEND | LOCK_EX );
} );
