<?php
/**
 * 18.12.2026 («Задачи», owner: forum shows 2 472 members) — READ-ONLY account audit, runs ONCE after deploy.
 * Nothing is deleted or changed. Result: option ss_user_audit (numbers only + 20 sample logins, no addresses),
 * readable with MCP wp_get_option. Run again: delete option ss_user_audit_v.
 * Answers: roles; who did something (orders, forum posts, reviews, active in 90 days); spam signs (Gmail dot-trick,
 * random logins, sign-up waves by day); sign-up source traces (Google sign-in, "try it free" lead, checkout billing,
 * vendor); and how many the existing spam rule (antispam.php ss_as_ids) would remove, staff 1/7/11 excluded.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'wp_loaded', function () {
	if ( '1' === get_option( 'ss_user_audit_v' ) || get_transient( 'ss_user_audit_lock' ) ) return;
	set_transient( 'ss_user_audit_lock', 1, 300 );
	update_option( 'ss_user_audit_v', '1', false );
	global $wpdb;
	$u = $wpdb->users; $m = $wpdb->usermeta; $cap = $wpdb->prefix . 'capabilities';
	$has = function ( $t ) use ( $wpdb ) { return $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $t ) ) === $t; };
	$r = array( 'at' => current_time( 'mysql' ) );
	$r['total'] = (int) $wpdb->get_var( "SELECT COUNT(*) FROM $u" );
	$cu = count_users(); $r['roles'] = $cu['avail_roles'];

	/* traces of real activity */
	$buyers = array_map( 'intval', (array) $wpdb->get_col( "SELECT DISTINCT meta_value FROM {$wpdb->postmeta} WHERE meta_key='_customer_user' AND meta_value>0" ) );
	if ( $has( $wpdb->prefix . 'wc_orders' ) ) $buyers = array_merge( $buyers, array_map( 'intval', (array) $wpdb->get_col( "SELECT DISTINCT customer_id FROM {$wpdb->prefix}wc_orders WHERE customer_id>0" ) ) );
	$buyers = array_unique( $buyers ); $r['with_orders'] = count( $buyers );
	$posters = array();
	foreach ( array( 'wpforo_posts', 'wpforo_topics' ) as $tb ) if ( $has( $wpdb->prefix . $tb ) ) $posters = array_merge( $posters, array_map( 'intval', (array) $wpdb->get_col( "SELECT DISTINCT userid FROM {$wpdb->prefix}$tb WHERE userid>0" ) ) );
	$posters = array_unique( $posters ); $r['forum_posters'] = count( $posters );
	$r['reviewers'] = (int) $wpdb->get_var( "SELECT COUNT(DISTINCT user_id) FROM {$wpdb->comments} WHERE user_id>0" );
	$since = time() - 90 * DAY_IN_SECONDS;
	$r['active_90d_wc'] = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(DISTINCT user_id) FROM $m WHERE meta_key='wc_last_active' AND CAST(meta_value AS UNSIGNED) > %d", $since ) );
	if ( $has( $wpdb->prefix . 'wpforo_profiles' ) ) $r['active_90d_forum'] = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->prefix}wpforo_profiles WHERE online_time > %d", $since ) );
	$r['sessions_now'] = (int) $wpdb->get_var( "SELECT COUNT(*) FROM $m WHERE meta_key='session_tokens' AND meta_value<>'' AND meta_value<>'a:0:{}'" );

	/* sign-up source traces */
	foreach ( array( 'ss_google_sub' => 'google', 'ss_signup_source' => 'free_lead', 'billing_address_1' => 'checkout_billing', 'ss_terms_accepted' => 'terms_accepted', '_wcfm_vendor' => 'vendor' ) as $k => $n )
		$r['source'][ $n ] = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(DISTINCT user_id) FROM $m WHERE meta_key=%s AND meta_value<>''", $k ) );

	/* spam signs — counted, addresses never stored */
	$rows = $wpdb->get_results( "SELECT ID, user_login, user_email, user_registered FROM $u" );
	$dot = 0; $rnd = 0; $dom = array(); $day = array(); $mon = array();
	foreach ( $rows as $x ) {
		$parts = explode( '@', strtolower( $x->user_email ) );
		$d = isset( $parts[1] ) ? $parts[1] : '';
		$dom[ $d ] = isset( $dom[ $d ] ) ? $dom[ $d ] + 1 : 1;
		if ( in_array( $d, array( 'gmail.com', 'googlemail.com' ), true ) && substr_count( $parts[0], '.' ) >= 2 ) $dot++;
		if ( function_exists( 'ss_fg_junk' ) ? ss_fg_junk( $x->user_login ) : preg_match( '~^[A-Za-z]{10,}$~', $x->user_login ) && preg_match_all( '~[a-z][A-Z]|[A-Z][a-z]~', $x->user_login ) >= 5 ) $rnd++;
		$dy = substr( $x->user_registered, 0, 10 ); $day[ $dy ] = isset( $day[ $dy ] ) ? $day[ $dy ] + 1 : 1;
		$mo = substr( $x->user_registered, 0, 7 ); $mon[ $mo ] = isset( $mon[ $mo ] ) ? $mon[ $mo ] + 1 : 1;
	}
	arsort( $dom ); arsort( $day ); ksort( $mon );
	$r['gmail_dot_trick'] = $dot; $r['random_logins'] = $rnd;
	$r['top_domains'] = array_slice( $dom, 0, 10, true );
	$r['by_month'] = $mon;
	$r['top_days'] = array_slice( $day, 0, 10, true );
	$r['last_7d'] = (int) $wpdb->get_var( "SELECT COUNT(*) FROM $u WHERE user_registered > DATE_SUB(NOW(), INTERVAL 7 DAY)" );
	$r['last_30d'] = (int) $wpdb->get_var( "SELECT COUNT(*) FROM $u WHERE user_registered > DATE_SUB(NOW(), INTERVAL 30 DAY)" );

	/* what the existing delete tool would take (antispam.php) — staff and anyone with a trace excluded */
	$cand = function_exists( 'ss_as_ids' ) ? ss_as_ids() : array();
	$cand = array_values( array_diff( $cand, array( 1, 7, 11 ), $buyers, $posters ) );
	$r['delete_candidates'] = count( $cand );
	$r['sample_candidates'] = $cand ? $wpdb->get_col( 'SELECT user_login FROM ' . $u . ' WHERE ID IN (' . implode( ',', array_map( 'intval', array_slice( $cand, 0, 20 ) ) ) . ')' ) : array();
	$r['keep'] = $r['total'] - count( $cand );
	update_option( 'ss_user_audit', $r, false );
	delete_transient( 'ss_user_audit_lock' );
}, 99 );
