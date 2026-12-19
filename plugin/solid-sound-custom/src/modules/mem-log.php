<?php
/**
 * Memory journal (19.12.2026, «Задачи» + Claude B: the host hits its 1.5 GB memory limit every day and refuses requests,
 * docs/tasks/memory-spikes-2026-12-19.md). Diagnostic only, no wp-config change.
 * Ordinary visitors pay one shutdown callback and two numbers: a line is written ONLY when a request peaks above 256 MB,
 * runs longer than 10 s, or dies of «Allowed memory size». File: uploads/ss-logs/mem.log (closed to the web), rotated at 512 KB.
 * Line: UTC time · kind (front/admin/ajax/rest/cron/cli) · method + path (no query except action=) · peak MB · seconds ·
 *       cron hooks that were due · last Action Scheduler hook · fatal.
 * Off: option ss_memlog_off = 1. Remove the module after the diagnosis.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$GLOBALS['ss_ml_as'] = '';
add_action( 'action_scheduler_begin_execute', function ( $id ) {
	if ( class_exists( 'ActionScheduler' ) ) {
		try { $a = ActionScheduler::store()->fetch_action( $id ); $GLOBALS['ss_ml_as'] = $a ? $a->get_hook() : ''; } catch ( \Throwable $e ) {} // phpcs:ignore
	}
} );

register_shutdown_function( function () {
	$peak = memory_get_peak_usage( true );
	$secs = microtime( true ) - ( isset( $_SERVER['REQUEST_TIME_FLOAT'] ) ? (float) $_SERVER['REQUEST_TIME_FLOAT'] : microtime( true ) );
	$err  = error_get_last();
	$oom  = $err && false !== strpos( (string) $err['message'], 'Allowed memory size' );
	if ( $peak < 256 * 1048576 && $secs < 10 && ! $oom ) return;
	if ( function_exists( 'get_option' ) && get_option( 'ss_memlog_off' ) ) return;
	$kind = defined( 'WP_CLI' ) ? 'cli' : ( defined( 'DOING_CRON' ) && DOING_CRON ? 'cron' : ( defined( 'REST_REQUEST' ) ? 'rest' : ( function_exists( 'wp_doing_ajax' ) && wp_doing_ajax() ? 'ajax' : ( function_exists( 'is_admin' ) && is_admin() ? 'admin' : 'front' ) ) ) );
	$path = (string) parse_url( (string) ( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_PATH );
	$act  = isset( $_REQUEST['action'] ) ? preg_replace( '/[^a-z0-9_\-]/i', '', (string) $_REQUEST['action'] ) : '';
	$due  = '';
	if ( 'cron' === $kind && function_exists( '_get_cron_array' ) ) {
		$h = array(); $now = time();
		foreach ( (array) _get_cron_array() as $ts => $hooks ) { if ( $ts > $now ) break; foreach ( array_keys( (array) $hooks ) as $k ) $h[ $k ] = 1; }
		$due = implode( ',', array_slice( array_keys( $h ), 0, 12 ) );
	}
	$line = gmdate( 'Y-m-d H:i:s' ) . "\t" . $kind . "\t" . ( $_SERVER['REQUEST_METHOD'] ?? '-' ) . ' ' . substr( $path, 0, 160 ) . ( $act ? '?action=' . $act : '' )
		. "\t" . round( $peak / 1048576 ) . 'MB' . "\t" . round( $secs, 1 ) . 's'
		. "\t" . ( $due ? 'due=' . $due : '' ) . "\t" . ( $GLOBALS['ss_ml_as'] ? 'as=' . $GLOBALS['ss_ml_as'] : '' )
		. "\t" . ( $oom ? 'OOM ' . basename( (string) $err['file'] ) . ':' . (int) $err['line'] : '' ) . "\n";
	$dir = WP_CONTENT_DIR . '/uploads/ss-logs';
	if ( ! is_dir( $dir ) ) {
		@mkdir( $dir, 0755, true ); // phpcs:ignore
		@file_put_contents( $dir . '/.htaccess', "Require all denied\nDeny from all\n" ); // phpcs:ignore
		@file_put_contents( $dir . '/index.html', '' ); // phpcs:ignore
	}
	$f = $dir . '/mem.log';
	if ( @filesize( $f ) > 524288 ) @rename( $f, $f . '.1' ); // phpcs:ignore
	@file_put_contents( $f, $line, FILE_APPEND | LOCK_EX ); // phpcs:ignore
	/* last 40 lines also in option ss_memlog_tail — readable with MCP wp_get_option, no FTP needed (skipped after OOM: no memory left) */
	if ( ! $oom && function_exists( 'update_option' ) ) {
		try { $t = (array) get_option( 'ss_memlog_tail', array() ); $t[] = rtrim( $line ); update_option( 'ss_memlog_tail', array_slice( $t, -40 ), false ); } catch ( \Throwable $e ) {} // phpcs:ignore
	}
} );
