<?php
/* 01.12 (owner «да», via «Задачи»): paid files had public URLs (nginx ignores woocommerce_uploads/.htaccess — anyone with the link
 * could download a template). One-time move: every paid file of the shop products goes to a folder with NO web address
 * (one level above the site root; if the server does not allow that — a folder with a random name inside woocommerce_uploads).
 * Product «Downloadable files» get the new absolute path, the download ids stay the same, so past buyers keep their links.
 * Delivery method «force» reads the file from disk. Old public URLs → 404.
 * Nothing secret in the repo: the folder name and the log live only in the site database (options ss_dl_*).
 * Backup: option ss_dl_backup (old meta) + ss_dl_map (old → new path). Rollback: set option ss_dl_rollback = 1 (files move back, meta restored).
 * The Time Goes Fast watermark preview is not moved (the product page uses it for listening). */
if ( ! defined( 'ABSPATH' ) ) exit;

function ss_dl_products() { return array( 1541, 1102, 752, 341, 340, 338, 61, 60, 2701 ); }

function ss_dl_url2path( $f ) {
	$up = wp_get_upload_dir();
	$rel = preg_replace( '#^https?://(www\.)?solid-sound\.net/wp-content/uploads/#i', '', (string) $f, 1, $n );
	return $n ? wp_normalize_path( $up['basedir'] . '/' . rawurldecode( $rel ) ) : '';
}

function ss_dl_pick_dir( &$log ) {
	$parent = dirname( untrailingslashit( ABSPATH ) );
	$d = $parent . '/ss-paid-files';
	if ( ( is_dir( $d ) || @mkdir( $d, 0750 ) ) && @file_put_contents( $d . '/.t', '1' ) ) { @unlink( $d . '/.t' ); $log['mode'] = 'above-root'; return wp_normalize_path( $d ); }
	$up = wp_get_upload_dir();
	$d = $up['basedir'] . '/woocommerce_uploads/' . bin2hex( random_bytes( 16 ) );
	if ( @wp_mkdir_p( $d ) ) { @file_put_contents( $d . '/index.html', '' ); $log['mode'] = 'random-dir'; return wp_normalize_path( $d ); }
	return '';
}

function ss_dl_approve( $dir, &$log ) {
	$c = '\Automattic\WooCommerce\Internal\ProductDownloads\ApprovedDirectories\Register';
	if ( ! function_exists( 'wc_get_container' ) || ! class_exists( $c ) ) { $log['adir'] = 'no-class'; return; }
	try {
		$r = wc_get_container()->get( $c );
		$log['adir_mode'] = method_exists( $r, 'get_mode' ) ? $r->get_mode() : '?';
		foreach ( array( 'file://' . $dir . '/', $dir . '/' ) as $u ) {
			try { $r->add_approved_directory( $u ); $log['adir'] = 'added'; return; } catch ( \Throwable $e ) { $log['adir_err'][] = $e->getMessage(); }
		}
	} catch ( \Throwable $e ) { $log['adir_err'][] = $e->getMessage(); }
}

add_action( 'init', function () {
	/* rollback */
	if ( get_option( 'ss_dl_rollback' ) && get_option( 'ss_dl_backup' ) && add_option( 'ss_dl_lock_rb', time(), '', 'no' ) ) {
		$map = (array) get_option( 'ss_dl_map', array() ); $n = 0;
		foreach ( $map as $old => $new ) if ( is_file( $new ) && ! is_file( $old ) && @rename( $new, $old ) ) $n++;
		foreach ( (array) get_option( 'ss_dl_backup' ) as $pid => $meta ) { update_post_meta( (int) $pid, '_downloadable_files', $meta ); if ( function_exists( 'wc_delete_product_transients' ) ) wc_delete_product_transients( (int) $pid ); }
		update_option( 'ss_dl_log_rb', array( 'at' => gmdate( 'c' ), 'files_back' => $n ), false );
		delete_option( 'ss_dl_rollback' ); delete_option( 'ss_dl_backup' ); delete_option( 'ss_dl_private_0112' ); delete_option( 'ss_dl_lock' ); delete_option( 'ss_dl_lock_rb' );
		return;
	}
	if ( get_option( 'ss_dl_private_0112' ) || ! add_option( 'ss_dl_lock', time(), '', 'no' ) ) return;
	$log = array( 'at' => gmdate( 'c' ), 'moved' => 0, 'kept' => 0, 'err' => array() );
	$dir = ss_dl_pick_dir( $log );
	if ( ! $dir ) { $log['err'][] = 'no dir'; update_option( 'ss_dl_log', $log, false ); update_option( 'ss_dl_private_0112', 'fail', false ); return; }
	update_option( 'ss_dl_dir', $dir, false );
	ss_dl_approve( $dir, $log );
	$map = array(); $backup = array();
	foreach ( ss_dl_products() as $pid ) {
		$files = get_post_meta( $pid, '_downloadable_files', true );
		if ( ! is_array( $files ) || ! $files ) continue;
		$backup[ $pid ] = $files; $ch = 0;
		foreach ( $files as $k => $f ) {
			$file = is_array( $f ) ? (string) ( $f['file'] ?? '' ) : '';
			if ( false !== stripos( $file, 'watermark' ) ) { $log['kept']++; continue; }
			$old = ss_dl_url2path( $file );
			if ( ! $old ) { if ( 0 === strpos( wp_normalize_path( $file ), $dir ) ) $log['kept']++; else $log['err'][] = $pid . ': not local'; continue; }
			if ( ! isset( $map[ $old ] ) ) {
				if ( ! is_file( $old ) ) { $log['err'][] = $pid . ': missing'; continue; }
				$new = $dir . '/' . basename( $old );
				for ( $i = 2; file_exists( $new ); $i++ ) $new = $dir . '/' . $i . '-' . basename( $old );
				if ( ! @rename( $old, $new ) ) { $log['err'][] = $pid . ': rename failed'; continue; }
				$map[ $old ] = $new; $log['moved']++;
			}
			$files[ $k ]['file'] = $map[ $old ]; $ch++;
		}
		if ( $ch ) { update_post_meta( $pid, '_downloadable_files', $files ); if ( function_exists( 'wc_delete_product_transients' ) ) wc_delete_product_transients( $pid ); }
	}
	update_option( 'ss_dl_backup', $backup, false );
	update_option( 'ss_dl_map', $map, false );
	/* Time Goes Fast: what clean audio exists on the server (for the owner's «WAV + MP3» request) */
	$up = wp_get_upload_dir(); $tg = array();
	foreach ( array( '/*', '/*/*', '/*/*/*' ) as $g ) foreach ( (array) glob( $up['basedir'] . $g . '[Tt]ime*[Gg]oes*' ) as $x ) $tg[] = str_replace( $up['basedir'], '', $x ) . ' ' . (int) @filesize( $x );
	$log['tgf_files'] = array_slice( $tg, 0, 40 );
	foreach ( $map as $new ) {
		if ( false === stripos( basename( $new ), 'time-goes' ) || ! class_exists( 'ZipArchive' ) ) continue;
		$z = new ZipArchive(); if ( true === $z->open( $new ) ) { for ( $i = 0; $i < min( 40, $z->numFiles ); $i++ ) $log['tgf_zip'][] = $z->getNameIndex( $i ); $z->close(); }
	}
	update_option( 'ss_dl_log', $log, false );
	update_option( 'ss_dl_private_0112', gmdate( 'c' ), false );
}, 99 );

/* One-time report for the owner: past orders with Kratos (61) / Protos (60) — number, date, status, whether the item had a download
 * permission. No names or emails. Read via option ss_dl_orders_kp. */
add_action( 'init', function () {
	if ( get_option( 'ss_dl_orders_kp' ) || ! function_exists( 'wc_get_orders' ) || ! add_option( 'ss_dl_lock_kp', time(), '', 'no' ) ) return;
	global $wpdb; $out = array();
	$ids = $wpdb->get_col( "SELECT DISTINCT oi.order_id FROM {$wpdb->prefix}woocommerce_order_items oi JOIN {$wpdb->prefix}woocommerce_order_itemmeta m ON m.order_item_id = oi.order_item_id AND m.meta_key = '_product_id' AND m.meta_value IN ('60','61') ORDER BY oi.order_id" );
	foreach ( (array) $ids as $oid ) {
		$o = wc_get_order( (int) $oid ); if ( ! $o ) continue;
		$p = array(); foreach ( $o->get_items() as $it ) if ( in_array( (int) $it->get_product_id(), array( 60, 61 ), true ) ) $p[] = 61 === (int) $it->get_product_id() ? 'Kratos' : 'Protos';
		$perm = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->prefix}woocommerce_downloadable_product_permissions WHERE order_id = %d AND product_id IN (60,61)", $oid ) );
		$out[] = '#' . $o->get_order_number() . ' ' . ( $o->get_date_created() ? $o->get_date_created()->date( 'Y-m-d' ) : '?' ) . ' ' . $o->get_status() . ' ' . implode( '+', $p ) . ' perm=' . $perm . ' ' . $o->get_total() . ' ' . $o->get_currency();
	}
	update_option( 'ss_dl_orders_kp', $out ? $out : array( 'none' ), false );
}, 100 );

/* Check after the move: every download of the shop products is a readable file (no names in the result, only product / ok / size). */
add_action( 'init', function () {
	if ( get_option( 'ss_dl_check_0112' ) || ! add_option( 'ss_dl_lock_ck', time(), '', 'no' ) ) return;
	$r = array();
	foreach ( ss_dl_products() as $pid ) {
		$files = get_post_meta( $pid, '_downloadable_files', true ); $s = array();
		foreach ( (array) $files as $f ) { $p = is_array( $f ) ? (string) ( $f['file'] ?? '' ) : ''; $s[] = ( is_readable( $p ) ? 'ok ' . round( filesize( $p ) / 1048576 ) . 'MB' : 'NOT-READABLE' ); }
		$r[ $pid ] = implode( ', ', $s );
	}
	update_option( 'ss_dl_check_0112', $r, false );
}, 101 );

/* 01.12 owner: Time Goes Fast buyers get WAV + MP3 in one zip named like the other products. The zip in the private folder
 * already holds both → only the file name changes; the check (both files inside) goes to option ss_dl_tgf_0112. */
add_action( 'init', function () {
	if ( get_option( 'ss_dl_tgf_0112' ) || ! add_option( 'ss_dl_lock_tgf', time(), '', 'no' ) ) return;
	$files = get_post_meta( 1541, '_downloadable_files', true ); $res = array();
	foreach ( (array) $files as $k => $f ) {
		$old = is_array( $f ) ? (string) ( $f['file'] ?? '' ) : '';
		if ( ! is_file( $old ) || '.zip' !== strtolower( substr( $old, -4 ) ) ) continue;
		$new = dirname( $old ) . '/TimeGoesFast_Masters_Wav_Mp3.zip';
		if ( $old !== $new && ! file_exists( $new ) && @rename( $old, $new ) ) {
			$map = (array) get_option( 'ss_dl_map', array() ); foreach ( $map as $a => $b ) if ( $b === $old ) $map[ $a ] = $new; update_option( 'ss_dl_map', $map, false );
			$files[ $k ]['file'] = $new; update_post_meta( 1541, '_downloadable_files', $files ); if ( function_exists( 'wc_delete_product_transients' ) ) wc_delete_product_transients( 1541 );
		}
		$p = $files[ $k ]['file'];
		if ( class_exists( 'ZipArchive' ) ) { $z = new ZipArchive(); if ( true === $z->open( $p ) ) { for ( $i = 0; $i < $z->numFiles; $i++ ) { $s = $z->statIndex( $i ); if ( false === strpos( $s['name'], '__MACOSX' ) ) $res[] = $s['name'] . ' ' . round( $s['size'] / 1048576, 1 ) . 'MB'; } $z->close(); } else $res[] = 'zip does not open'; }
		$res[] = 'name=' . basename( $p ) . ' readable=' . ( is_readable( $p ) ? 1 : 0 );
	}
	update_option( 'ss_dl_tgf_0112', $res ? $res : array( 'no zip' ), false );
}, 102 );

/* 01.12 «Задачи» (owner «2 — да»): ONE free test order from admin, status Completed, guest with a reserved example.com address,
 * no payment, no customer e-mails. Runs only when option ss_dl_testorder = 'go' (set by hand); result → ss_dl_testorder_res
 * (order id + download links, database only). Afterwards the order goes to the trash. */
add_action( 'init', function () {
	if ( 'go' !== get_option( 'ss_dl_testorder' ) || ! function_exists( 'wc_create_order' ) || ! add_option( 'ss_dl_lock_to', time(), '', 'no' ) ) return;
	update_option( 'ss_dl_testorder', 'done', false );
	foreach ( array( 'customer_completed_order', 'customer_processing_order', 'customer_on_hold_order', 'customer_invoice', 'new_order' ) as $e ) add_filter( 'woocommerce_email_enabled_' . $e, '__return_false', 99 );
	$res = array();
	try {
		$o = wc_create_order( array( 'customer_id' => 0, 'created_via' => 'admin' ) );
		foreach ( ss_dl_products() as $pid ) { $pr = wc_get_product( $pid ); if ( $pr ) $o->add_product( $pr, 1, array( 'subtotal' => 0, 'total' => 0 ) ); }
		$o->set_billing_first_name( '[TEST]' ); $o->set_billing_last_name( 'Download check' ); $o->set_billing_email( 'download-check@example.com' );
		$o->add_order_note( '[TEST] 01.12 download check after moving paid files (no payment, no e-mails). Goes to trash after the check.' );
		$o->calculate_totals( false ); $o->save();
		$o->update_status( 'completed', '[TEST] ' );
		wc_downloadable_product_permissions( $o->get_id(), true );
		$o = wc_get_order( $o->get_id() );
		$res['order'] = $o->get_id(); $res['total'] = $o->get_total();
		foreach ( $o->get_downloadable_items() as $d ) $res['dl'][] = array( 'p' => $d['product_id'], 'url' => $d['download_url'], 'size' => ( is_readable( $d['file']['file'] ?? '' ) ? filesize( $d['file']['file'] ) : -1 ) );
	} catch ( \Throwable $e ) { $res['err'] = $e->getMessage(); }
	update_option( 'ss_dl_testorder_res', $res, false );
}, 103 );
