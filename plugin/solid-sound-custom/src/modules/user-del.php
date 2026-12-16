<?php
/**
 * Spam-account removal tool for «Задачи» (owner 16.12.2026: «Создай такой инструмент что бы можно было удалять тебе самому при необходимости»).
 * How: set the option ss_user_del = 'go:2911,2913,...' (IDs). On the next request the accounts are deleted and the option becomes
 * 'done:<n>:<date>[:skip=ID:reason,...]'. One run at a time (lock), so parallel requests do not split the list.
 * NEVER deleted (skipped): our own accounts ID 1, 7 Test, 11 WavaChop (owner 16.12: «своих не трогаем»), staff (ss_is_staff / manage_options / edit_others_posts), any role other than wcfm_vendor /
 * customer / subscriber, accounts with orders, authors of a published product. Log: uploads/ss-logs/user-del.log.
 * Visitors cost nothing: one autoloaded option read.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'init', function () {
	$o = get_option( 'ss_user_del' );
	if ( ! is_string( $o ) || strpos( $o, 'go:' ) !== 0 ) return;
	if ( ! add_option( 'ss_user_del_lock', time(), '', 'no' ) ) { if ( time() - (int) get_option( 'ss_user_del_lock' ) < 300 ) return; update_option( 'ss_user_del_lock', time(), false ); }
	require_once ABSPATH . 'wp-admin/includes/user.php';
	$ids = array_unique( array_filter( array_map( 'intval', explode( ',', substr( $o, 3 ) ) ) ) );
	$ok_roles = array( 'wcfm_vendor', 'customer', 'subscriber' );
	$done = 0; $skip = array(); $gone = array();
	foreach ( array_slice( $ids, 0, 200 ) as $id ) {
		$u = get_userdata( $id );
		if ( ! $u ) { $skip[] = $id . ':gone'; continue; }
		if ( in_array( $id, array( 1, 7, 11 ), true ) || user_can( $u, 'manage_options' ) || user_can( $u, 'edit_others_posts' ) || ( function_exists( 'ss_is_staff' ) && ss_is_staff( $id ) ) ) { $skip[] = $id . ':staff'; continue; }
		if ( array_diff( (array) $u->roles, $ok_roles ) ) { $skip[] = $id . ':role'; continue; }
		if ( function_exists( 'wc_get_orders' ) && wc_get_orders( array( 'customer_id' => $id, 'limit' => 1, 'return' => 'ids' ) ) ) { $skip[] = $id . ':orders'; continue; }
		if ( get_posts( array( 'post_type' => 'product', 'author' => $id, 'post_status' => 'publish', 'numberposts' => 1, 'fields' => 'ids' ) ) ) { $skip[] = $id . ':product'; continue; }
		$login = $u->user_login;
		if ( wp_delete_user( $id ) ) { $done++; $gone[] = $id . ':' . $login; } else $skip[] = $id . ':fail';
	}
	$res = 'done:' . $done . ':' . gmdate( 'Y-m-d H:i' ) . ( $skip ? ':skip=' . implode( ',', $skip ) : '' );
	update_option( 'ss_user_del', $res, false );
	$dir = wp_upload_dir()['basedir'] . '/ss-logs'; if ( ! is_dir( $dir ) ) wp_mkdir_p( $dir );
	@file_put_contents( $dir . '/user-del.log', gmdate( 'c' ) . ' ' . $res . ' deleted=' . implode( ',', $gone ) . "\n", FILE_APPEND );
	delete_option( 'ss_user_del_lock' );
}, 99 );
