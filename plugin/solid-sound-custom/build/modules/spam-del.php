<?php
/**
 * One-off: delete the 39 spam creator accounts (owner 16.12.2026: «Удали их сам»).
 * They signed up through /sell/ before form-guard (02.12). Fixed list of IDs, nothing else is touched.
 * Runs only when the option ss_spam_del = 'go' (set by «Задачи»), then writes 'done:<n>:<date>' and never runs again.
 * Safety: each user must still be in the list, have ONLY the wcfm_vendor role and no orders; otherwise skipped.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'init', function () {
	if ( get_option( 'ss_spam_del' ) !== 'go' ) return;
	update_option( 'ss_spam_del', 'running', false );
	require_once ABSPATH . 'wp-admin/includes/user.php';
	$ids = array( 2911, 2913, 2914, 2915, 2917, 2918, 2919, 2920, 2921, 2922, 2923, 2925, 2926, 2927, 2928, 2929, 2930, 2931, 2932, 2933, 2934, 2935, 2936, 2937, 2938, 2939, 2941, 2942, 2943, 2944, 2945, 2946, 2947, 2948, 2949, 2950, 2951, 2953, 2954 );
	$done = 0; $skip = array();
	foreach ( $ids as $id ) {
		$u = get_userdata( $id );
		if ( ! $u ) { $skip[] = $id . ':gone'; continue; }
		if ( array_values( (array) $u->roles ) !== array( 'wcfm_vendor' ) ) { $skip[] = $id . ':role'; continue; }
		if ( function_exists( 'wc_get_orders' ) && wc_get_orders( array( 'customer_id' => $id, 'limit' => 1, 'return' => 'ids' ) ) ) { $skip[] = $id . ':orders'; continue; }
		if ( wp_delete_user( $id ) ) $done++; else $skip[] = $id . ':fail';
	}
	update_option( 'ss_spam_del', 'done:' . $done . ':' . gmdate( 'Y-m-d H:i' ) . ( $skip ? ':skip=' . implode( ',', $skip ) : '' ), false );
}, 99 );
