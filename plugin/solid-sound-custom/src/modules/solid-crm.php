<?php
/**
 * Solid CRM (28.12.2026, owner: «диджеи на раскрутку, кто просит разбор трека, лейблы, конторы по раскрутке — должно сортироваться
 * и записываться в нашу базу данных, которая должна быть хорошо защищена»).
 * One list «Contacts» in WP admin: type, name, genre, city/country, link, e-mail, source page + utm_source, status, notes, reply-by date.
 *  - visible ONLY to administrators (manage_options): every capability of the post type is manage_options;
 *  - not public: no URL, not in REST API, not in search, not in the sitemap (public=false, show_in_rest=false, no query var / rewrite);
 *  - new Get Heard sets (ss_set), form requests (ss_req) and chat questions (ss_lead) are COPIED here automatically (status new);
 *    the old ones are copied once by the «Import existing» button — nothing is deleted or changed in the old lists;
 *  - filters by type / status / genre / country, search (name, e-mail, genre, city, link), CSV export (admin + nonce);
 *  - change log per contact (who, when, which field; personal values are not written into the log);
 *  - counts only for the morning summary (REST ss/v1/crm-summary, admin only) — no names, no e-mails.
 * Nothing runs for visitors except a tiny copy step when one of those forms is sent. Off: option ss_crm_off = 1.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function ss_crm_types() { return array( 'dj' => 'DJ (Get Heard)', 'feedback' => 'Track feedback', 'demo' => 'Demo review', 'custom' => 'Custom production', 'chat' => 'Chat question', 'label' => 'Label', 'promo' => 'Promo agency / competitor', 'venue' => 'Club / festival manager', 'other' => 'Other' ); }
function ss_crm_statuses() { return array( 'new' => 'New', 'replied' => 'Replied', 'work' => 'In work', 'done' => 'Done', 'na' => 'Not relevant' ); }
function ss_crm_fields() { return array( 'type' => 'Type', 'status' => 'Status', 'genre' => 'Genre', 'geo' => 'City / country', 'link' => 'Link (set / site / socials)', 'email' => 'E-mail', 'src' => 'From (page)', 'utm' => 'utm_source', 'reply_by' => 'Reply by (YYYY-MM-DD)', 'notes' => 'Notes' ); }
function ss_crm_private_fields() { return array( 'email', 'link', 'notes' ); } /* never written into the log values */

add_action( 'init', function () {
	if ( get_option( 'ss_crm_off' ) ) return;
	$cap = 'manage_options';
	register_post_type( 'ss_contact', array(
		'labels' => array( 'name' => 'Solid CRM', 'singular_name' => 'Contact', 'menu_name' => 'Solid CRM', 'all_items' => 'Contacts', 'add_new' => 'Add contact', 'add_new_item' => 'Add contact', 'edit_item' => 'Contact', 'search_items' => 'Search contacts', 'not_found' => 'No contacts' ),
		'public' => false, 'publicly_queryable' => false, 'exclude_from_search' => true, 'show_in_rest' => false, 'show_in_nav_menus' => false,
		'show_ui' => true, 'show_in_menu' => true, 'menu_position' => 25, 'menu_icon' => 'dashicons-groups', 'query_var' => false, 'rewrite' => false, 'has_archive' => false,
		'supports' => array( 'title' ), 'map_meta_cap' => false, 'capability_type' => 'ss_contact',
		'capabilities' => array(
			'edit_post' => $cap, 'read_post' => $cap, 'delete_post' => $cap, 'edit_posts' => $cap, 'edit_others_posts' => $cap, 'delete_posts' => $cap,
			'publish_posts' => $cap, 'read_private_posts' => $cap, 'create_posts' => $cap, 'delete_others_posts' => $cap, 'delete_private_posts' => $cap,
			'edit_private_posts' => $cap, 'delete_published_posts' => $cap, 'edit_published_posts' => $cap, 'read' => $cap,
		),
	) );
} );
/* never in the WordPress sitemap, never in a front-end query */
add_filter( 'wp_sitemaps_post_types', function ( $t ) { unset( $t['ss_contact'] ); return $t; } );
add_action( 'pre_get_posts', function ( $q ) { if ( ! is_admin() && 'ss_contact' === $q->get( 'post_type' ) && ! current_user_can( 'manage_options' ) ) $q->set( 'post__in', array( 0 ) ); } );

function ss_crm_get( $id, $k ) { return (string) get_post_meta( $id, '_crm_' . $k, true ); }
/* searchable text (default admin search looks in the excerpt) */
function ss_crm_index( $id ) {
	$t = array( get_the_title( $id ) ); foreach ( array( 'email', 'genre', 'geo', 'link', 'utm' ) as $k ) $t[] = ss_crm_get( $id, $k );
	remove_action( 'save_post_ss_contact', 'ss_crm_save', 10 );
	wp_update_post( array( 'ID' => $id, 'post_excerpt' => mb_substr( implode( ' · ', array_filter( $t ) ), 0, 1000 ) ) );
	add_action( 'save_post_ss_contact', 'ss_crm_save', 10, 2 );
}
function ss_crm_log( $id, $msg ) {
	$l = get_post_meta( $id, '_crm_log', true ); $l = is_array( $l ) ? $l : array();
	$u = wp_get_current_user(); $who = ( $u && $u->ID ) ? $u->user_login : 'site';
	$l[] = array( 't' => gmdate( 'Y-m-d H:i' ), 'u' => $who, 'm' => mb_substr( $msg, 0, 300 ) );
	update_post_meta( $id, '_crm_log', array_slice( $l, -100 ) );
}

/* create (from a form or the import); $src = 'ss_set:123' — one contact per source */
function ss_crm_add( $d, $src = '' ) {
	if ( get_option( 'ss_crm_off' ) || ! post_type_exists( 'ss_contact' ) ) return 0;
	if ( $src ) { $ex = get_posts( array( 'post_type' => 'ss_contact', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => '_crm_srcid', 'meta_value' => $src, 'suppress_filters' => true ) ); if ( $ex ) return (int) $ex[0]; }
	$id = wp_insert_post( array( 'post_type' => 'ss_contact', 'post_status' => 'private', 'post_title' => mb_substr( $d['name'] ?? '' ?: '(no name)', 0, 120 ), 'post_date' => $d['date'] ?? current_time( 'mysql' ) ), true );
	if ( ! $id || is_wp_error( $id ) ) return 0;
	foreach ( ss_crm_fields() as $k => $lab ) if ( isset( $d[ $k ] ) && '' !== (string) $d[ $k ] ) update_post_meta( $id, '_crm_' . $k, mb_substr( (string) $d[ $k ], 0, 'notes' === $k ? 5000 : 300 ) );
	if ( ! ss_crm_get( $id, 'status' ) ) update_post_meta( $id, '_crm_status', 'new' );
	if ( ! ss_crm_get( $id, 'reply_by' ) && 'new' === ss_crm_get( $id, 'status' ) ) update_post_meta( $id, '_crm_reply_by', gmdate( 'Y-m-d', strtotime( ( $d['date'] ?? 'now' ) . ' +2 days' ) ) );
	if ( $src ) update_post_meta( $id, '_crm_srcid', $src );
	ss_crm_log( $id, 'created' . ( $src ? ' from ' . strtok( $src, ':' ) : '' ) );
	ss_crm_index( $id );
	return (int) $id;
}
function ss_crm_utm( $url ) { $q = (string) wp_parse_url( (string) $url, PHP_URL_QUERY ); if ( ! $q ) return ''; parse_str( $q, $a ); return isset( $a['utm_source'] ) ? sanitize_text_field( $a['utm_source'] ) : ''; }
/* one source post → contact fields */
function ss_crm_from( $p ) {
	$id = $p->ID; $m = function ( $k ) use ( $id ) { return (string) get_post_meta( $id, $k, true ); };
	if ( 'ss_set' === $p->post_type ) {
		return array( 'type' => 'dj', 'name' => $p->post_title, 'genre' => $m( '_ss_genre' ), 'geo' => $m( '_ss_city' ), 'link' => trim( $m( '_ss_link' ) . ' ' . $m( '_ss_social' ) ), 'email' => $m( '_ss_email' ), 'src' => '/get-heard/', 'notes' => trim( 'Looking for: ' . $m( '_ss_goals' ) . "\n" . $p->post_content ), 'date' => $p->post_date );
	}
	if ( 'ss_lead' === $p->post_type ) {
		return array( 'type' => 'chat', 'name' => $m( 'ss_name' ) ?: $m( 'ss_email' ), 'email' => $m( 'ss_email' ), 'src' => (string) wp_parse_url( $m( 'ss_page' ), PHP_URL_PATH ), 'utm' => ss_crm_utm( $m( 'ss_page' ) ), 'notes' => mb_substr( $p->post_content, 0, 3000 ), 'date' => $p->post_date );
	}
	if ( 'ss_req' === $p->post_type ) {
		$f = $m( '_ss_form' ); if ( $m( '_ss_test' ) || preg_match( '~^\[TEST\]~', $p->post_title ) ) return null;
		if ( 'Get your set heard' === $f || 'Chat' === $f ) return null; /* already copied from ss_set / ss_lead */
		$type = preg_match( '~free feedback~i', $f ) ? 'feedback' : ( preg_match( '~demo~i', $f ) ? 'demo' : ( preg_match( '~studio|mix|master|album|exclusive|licen~i', $f ) ? 'custom' : 'other' ) );
		return array( 'type' => $type, 'name' => $m( '_ss_name' ) ?: $m( '_ss_email' ), 'email' => $m( '_ss_email' ), 'src' => (string) wp_parse_url( $m( '_ss_page' ), PHP_URL_PATH ), 'utm' => ss_crm_utm( $m( '_ss_page' ) ), 'notes' => trim( $f . "\n" . mb_substr( $p->post_content, 0, 3000 ) ), 'date' => $p->post_date );
	}
	return null;
}
/* new submissions: their meta is written right after wp_insert_post, so copy at the end of that request */
add_action( 'wp_insert_post', function ( $id, $p, $update ) {
	if ( $update || get_option( 'ss_crm_off' ) || ! in_array( $p->post_type, array( 'ss_set', 'ss_req', 'ss_lead' ), true ) ) return;
	$GLOBALS['ss_crm_q'][] = (int) $id;
	if ( empty( $GLOBALS['ss_crm_sd'] ) ) { $GLOBALS['ss_crm_sd'] = 1; register_shutdown_function( function () {
		foreach ( (array) ( $GLOBALS['ss_crm_q'] ?? array() ) as $sid ) { $sp = get_post( $sid ); if ( ! $sp ) continue; $d = ss_crm_from( $sp ); if ( $d ) ss_crm_add( $d, $sp->post_type . ':' . $sid ); }
	} ); }
}, 20, 3 );

/* ---------- admin: edit box ---------- */
add_action( 'add_meta_boxes_ss_contact', function () {
	add_meta_box( 'ss_crm_box', 'Contact', function ( $post ) {
		wp_nonce_field( 'ss_crm_save', 'ss_crm_n' );
		echo '<table class="form-table">';
		foreach ( ss_crm_fields() as $k => $lab ) {
			$v = ss_crm_get( $post->ID, $k );
			echo '<tr><th><label for="crm_' . esc_attr( $k ) . '">' . esc_html( $lab ) . '</label></th><td>';
			if ( 'type' === $k || 'status' === $k ) { echo '<select id="crm_' . $k . '" name="crm[' . $k . ']">'; foreach ( ( 'type' === $k ? ss_crm_types() : ss_crm_statuses() ) as $o => $ol ) echo '<option value="' . esc_attr( $o ) . '"' . selected( $v ?: ( 'status' === $k ? 'new' : 'other' ), $o, false ) . '>' . esc_html( $ol ) . '</option>'; echo '</select>'; }
			elseif ( 'notes' === $k ) echo '<textarea id="crm_notes" name="crm[notes]" rows="6" class="large-text">' . esc_textarea( $v ) . '</textarea>';
			else echo '<input id="crm_' . $k . '" name="crm[' . $k . ']" value="' . esc_attr( $v ) . '" class="regular-text"' . ( 'reply_by' === $k ? ' type="date"' : '' ) . '>' . ( 'email' === $k && $v ? ' <a href="mailto:' . esc_attr( $v ) . '">write</a>' : '' ) . ( 'link' === $k && $v && preg_match( '#^https?://#', $v ) ? ' <a href="' . esc_url( strtok( $v, ' ' ) ) . '" target="_blank" rel="noopener noreferrer">open ↗</a>' : '' );
			echo '</td></tr>';
		}
		echo '</table>';
	}, 'ss_contact', 'normal', 'high' );
	add_meta_box( 'ss_crm_logbox', 'Change log', function ( $post ) {
		$l = get_post_meta( $post->ID, '_crm_log', true ); $l = is_array( $l ) ? array_reverse( $l ) : array();
		if ( ! $l ) { echo '<p>—</p>'; return; }
		echo '<ul style="margin:0;max-height:260px;overflow:auto">'; foreach ( $l as $e ) echo '<li><code>' . esc_html( $e['t'] ) . '</code> ' . esc_html( $e['u'] ) . ': ' . esc_html( $e['m'] ) . '</li>'; echo '</ul>';
	}, 'ss_contact', 'side' );
} );
function ss_crm_save( $id, $post ) {
	if ( ! isset( $_POST['ss_crm_n'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ss_crm_n'] ) ), 'ss_crm_save' ) || ! current_user_can( 'manage_options' ) || wp_is_post_revision( $id ) ) return;
	$in = isset( $_POST['crm'] ) && is_array( $_POST['crm'] ) ? wp_unslash( $_POST['crm'] ) : array(); $ch = array();
	foreach ( ss_crm_fields() as $k => $lab ) {
		if ( ! array_key_exists( $k, $in ) ) continue;
		$v = 'notes' === $k ? sanitize_textarea_field( $in[ $k ] ) : ( 'email' === $k ? sanitize_email( $in[ $k ] ) : sanitize_text_field( $in[ $k ] ) );
		if ( 'type' === $k && ! isset( ss_crm_types()[ $v ] ) ) continue; if ( 'status' === $k && ! isset( ss_crm_statuses()[ $v ] ) ) continue;
		if ( 'reply_by' === $k && '' !== $v && ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $v ) ) continue;
		$old = ss_crm_get( $id, $k ); if ( $old === $v ) continue;
		update_post_meta( $id, '_crm_' . $k, mb_substr( $v, 0, 'notes' === $k ? 5000 : 300 ) );
		$ch[] = in_array( $k, ss_crm_private_fields(), true ) ? $k . ' changed' : $k . ': ' . ( '' === $old ? '—' : $old ) . ' → ' . ( '' === $v ? '—' : $v );
	}
	if ( 'private' !== $post->post_status && 'trash' !== $post->post_status ) { remove_action( 'save_post_ss_contact', 'ss_crm_save', 10 ); wp_update_post( array( 'ID' => $id, 'post_status' => 'private' ) ); add_action( 'save_post_ss_contact', 'ss_crm_save', 10, 2 ); }
	if ( ! ss_crm_get( $id, 'status' ) ) update_post_meta( $id, '_crm_status', 'new' );
	if ( $ch ) ss_crm_log( $id, implode( '; ', $ch ) );
	ss_crm_index( $id );
}
add_action( 'save_post_ss_contact', 'ss_crm_save', 10, 2 );
add_action( 'before_delete_post', function ( $id ) { if ( 'ss_contact' === get_post_type( $id ) ) { $c = (int) get_option( 'ss_crm_deleted', 0 ); update_option( 'ss_crm_deleted', $c + 1, false ); } } );

/* ---------- admin: list, filters, sorting, export, import ---------- */
add_filter( 'manage_ss_contact_posts_columns', function () {
	return array( 'cb' => '<input type="checkbox">', 'title' => 'Name', 'crm_type' => 'Type', 'crm_status' => 'Status', 'crm_genre' => 'Genre', 'crm_geo' => 'City / country', 'crm_email' => 'E-mail', 'crm_src' => 'From', 'crm_reply_by' => 'Reply by', 'date' => 'Date' );
} );
add_action( 'manage_ss_contact_posts_custom_column', function ( $c, $id ) {
	$k = substr( $c, 4 ); $v = ss_crm_get( $id, $k );
	if ( 'type' === $k ) echo esc_html( ss_crm_types()[ $v ] ?? $v );
	elseif ( 'status' === $k ) { $col = array( 'new' => '#b45309', 'replied' => '#2563eb', 'work' => '#7c3aed', 'done' => '#16a34a', 'na' => '#64748b' ); echo '<b style="color:' . esc_attr( $col[ $v ] ?? '#000' ) . '">' . esc_html( ss_crm_statuses()[ $v ] ?? $v ) . '</b>'; }
	elseif ( 'email' === $k ) echo $v ? '<a href="mailto:' . esc_attr( $v ) . '">' . esc_html( $v ) . '</a>' : '';
	elseif ( 'reply_by' === $k ) { $late = $v && $v < gmdate( 'Y-m-d' ) && in_array( ss_crm_get( $id, 'status' ), array( 'new', 'work' ), true ); echo $late ? '<b style="color:#dc2626">' . esc_html( $v ) . '</b>' : esc_html( $v ); }
	elseif ( 'src' === $k ) echo esc_html( $v ) . ( ss_crm_get( $id, 'utm' ) ? ' <small>utm: ' . esc_html( ss_crm_get( $id, 'utm' ) ) . '</small>' : '' );
	else echo esc_html( $v );
}, 10, 2 );
add_filter( 'manage_edit-ss_contact_sortable_columns', function ( $c ) { foreach ( array( 'type', 'status', 'genre', 'geo', 'reply_by' ) as $k ) $c[ 'crm_' . $k ] = 'crm_' . $k; return $c; } );
function ss_crm_list_args( $get ) { /* filters from the list URL → meta_query (also used by the CSV export) */
	$mq = array();
	foreach ( array( 'type', 'status' ) as $k ) if ( ! empty( $get[ 'crm_' . $k ] ) ) $mq[] = array( 'key' => '_crm_' . $k, 'value' => sanitize_key( $get[ 'crm_' . $k ] ) );
	foreach ( array( 'genre', 'geo' ) as $k ) if ( ! empty( $get[ 'crm_' . $k ] ) ) $mq[] = array( 'key' => '_crm_' . $k, 'value' => sanitize_text_field( $get[ 'crm_' . $k ] ), 'compare' => 'LIKE' );
	return $mq;
}
add_action( 'pre_get_posts', function ( $q ) {
	if ( ! is_admin() || ! $q->is_main_query() || 'ss_contact' !== $q->get( 'post_type' ) ) return;
	$mq = ss_crm_list_args( wp_unslash( $_GET ) ); if ( $mq ) $q->set( 'meta_query', $mq );
	$ob = (string) $q->get( 'orderby' ); if ( 0 === strpos( $ob, 'crm_' ) ) { $q->set( 'meta_key', '_' . $ob ); $q->set( 'orderby', 'meta_value' ); }
} );
add_action( 'restrict_manage_posts', function ( $pt ) {
	if ( 'ss_contact' !== $pt ) return;
	foreach ( array( 'type' => ss_crm_types(), 'status' => ss_crm_statuses() ) as $k => $opts ) {
		$cur = isset( $_GET[ 'crm_' . $k ] ) ? sanitize_key( wp_unslash( $_GET[ 'crm_' . $k ] ) ) : '';
		echo '<select name="crm_' . $k . '"><option value="">All ' . ( 'type' === $k ? 'types' : 'statuses' ) . '</option>'; foreach ( $opts as $o => $l ) echo '<option value="' . esc_attr( $o ) . '"' . selected( $cur, $o, false ) . '>' . esc_html( $l ) . '</option>'; echo '</select>';
	}
	foreach ( array( 'genre' => 'Genre', 'geo' => 'City / country' ) as $k => $l ) echo '<input type="search" name="crm_' . $k . '" placeholder="' . esc_attr( $l ) . '" value="' . esc_attr( isset( $_GET[ 'crm_' . $k ] ) ? sanitize_text_field( wp_unslash( $_GET[ 'crm_' . $k ] ) ) : '' ) . '" style="width:130px">';
} );
/* buttons over the list: CSV export (current filters) and the one-time import of the old lists */
add_action( 'admin_notices', function () {
	$s = function_exists( 'get_current_screen' ) ? get_current_screen() : null; if ( ! $s || 'edit-ss_contact' !== $s->id || ! current_user_can( 'manage_options' ) ) return;
	$q = array_intersect_key( wp_unslash( $_GET ), array_flip( array( 'crm_type', 'crm_status', 'crm_genre', 'crm_geo', 's' ) ) );
	$exp = wp_nonce_url( add_query_arg( array_merge( array( 'action' => 'ss_crm_csv' ), $q ), admin_url( 'admin-post.php' ) ), 'ss_crm_csv' );
	echo '<div class="notice notice-info"><p><a class="button" href="' . esc_url( $exp ) . '">Export CSV (current filter)</a> ';
	if ( ! get_option( 'ss_crm_imported' ) ) echo '<a class="button button-primary" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=ss_crm_import' ), 'ss_crm_import' ) ) . '">Import existing (Set submissions, Requests, Chat questions — copies)</a>';
	else echo '<span>Old lists imported: ' . esc_html( (string) get_option( 'ss_crm_imported' ) ) . '.</span>';
	if ( isset( $_GET['ss_crm_done'] ) ) echo ' <b>Imported: ' . (int) $_GET['ss_crm_done'] . '</b>';
	echo '</p></div>';
} );
add_action( 'admin_post_ss_crm_csv', function () {
	if ( ! current_user_can( 'manage_options' ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ?? '' ) ), 'ss_crm_csv' ) ) wp_die( 'No access', 403 );
	$args = array( 'post_type' => 'ss_contact', 'post_status' => 'any', 'numberposts' => 5000, 'orderby' => 'date', 'order' => 'DESC', 'suppress_filters' => true, 'meta_query' => ss_crm_list_args( wp_unslash( $_GET ) ) );
	if ( ! empty( $_GET['s'] ) ) $args['s'] = sanitize_text_field( wp_unslash( $_GET['s'] ) );
	$ids = get_posts( array_merge( $args, array( 'fields' => 'ids' ) ) );
	nocache_headers(); header( 'Content-Type: text/csv; charset=utf-8' ); header( 'Content-Disposition: attachment; filename="solid-crm-' . gmdate( 'Y-m-d' ) . '.csv"' );
	$o = fopen( 'php://output', 'w' ); fwrite( $o, "\xEF\xBB\xBF" );
	fputcsv( $o, array_merge( array( 'Name', 'Date' ), array_values( ss_crm_fields() ) ) );
	foreach ( $ids as $id ) { $r = array( get_the_title( $id ), get_the_date( 'Y-m-d', $id ) ); foreach ( array_keys( ss_crm_fields() ) as $k ) $r[] = preg_replace( '/^[=+\-@]/', "'$0", ss_crm_get( $id, $k ) ); fputcsv( $o, $r ); } /* no formula injection in Excel */
	fclose( $o );
	$u = wp_get_current_user(); $lg = get_option( 'ss_crm_exports', array() ); $lg = is_array( $lg ) ? $lg : array(); $lg[] = gmdate( 'Y-m-d H:i' ) . ' ' . $u->user_login . ' ' . count( $ids ); update_option( 'ss_crm_exports', array_slice( $lg, -50 ), false );
	exit;
} );
add_action( 'admin_post_ss_crm_import', function () {
	if ( ! current_user_can( 'manage_options' ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ?? '' ) ), 'ss_crm_import' ) ) wp_die( 'No access', 403 );
	$n = 0;
	foreach ( array( 'ss_set', 'ss_req', 'ss_lead' ) as $pt ) {
		if ( ! post_type_exists( $pt ) ) continue;
		foreach ( get_posts( array( 'post_type' => $pt, 'post_status' => array( 'private', 'publish', 'draft', 'pending' ), 'numberposts' => 1000, 'orderby' => 'date', 'order' => 'ASC', 'suppress_filters' => true ) ) as $p ) {
			$d = ss_crm_from( $p ); if ( ! $d ) continue;
			$d['status'] = 'replied'; $d['reply_by'] = ''; /* old ones: already handled by mail — the owner re-opens what needs work */
			if ( ss_crm_add( $d, $pt . ':' . $p->ID ) ) $n++;
		}
	}
	update_option( 'ss_crm_imported', gmdate( 'Y-m-d H:i' ) . ' (' . $n . ')', false );
	wp_safe_redirect( admin_url( 'edit.php?post_type=ss_contact&ss_crm_done=' . $n ) ); exit;
} );

/* ---------- counts for the morning summary (no names, no e-mails) ---------- */
function ss_crm_counts() {
	$c = function ( $mq, $after = '' ) { $a = array( 'post_type' => 'ss_contact', 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids', 'suppress_filters' => true, 'meta_query' => $mq ); if ( $after ) $a['date_query'] = array( array( 'after' => $after ) ); return count( get_posts( $a ) ); };
	$today = gmdate( 'Y-m-d' ); $out = array( 'new_24h' => $c( array(), '24 hours ago' ), 'waiting' => $c( array( array( 'key' => '_crm_status', 'value' => array( 'new', 'work' ), 'compare' => 'IN' ) ) ), 'overdue' => $c( array( array( 'key' => '_crm_status', 'value' => array( 'new', 'work' ), 'compare' => 'IN' ), array( 'key' => '_crm_reply_by', 'value' => $today, 'compare' => '<', 'type' => 'CHAR' ), array( 'key' => '_crm_reply_by', 'value' => '', 'compare' => '!=' ) ) ), 'by_type' => array() );
	foreach ( array_keys( ss_crm_types() ) as $t ) { $n = $c( array( array( 'key' => '_crm_type', 'value' => $t ), array( 'key' => '_crm_status', 'value' => array( 'new', 'work' ), 'compare' => 'IN' ) ) ); if ( $n ) $out['by_type'][ $t ] = $n; }
	return $out;
}
add_action( 'rest_api_init', function () {
	register_rest_route( 'ss/v1', '/crm-summary', array( 'methods' => 'GET', 'permission_callback' => function () { return current_user_can( 'manage_options' ); }, 'callback' => function () { return ss_crm_counts(); } ) );
} );
add_action( 'wp_dashboard_setup', function () {
	if ( ! current_user_can( 'manage_options' ) ) return;
	wp_add_dashboard_widget( 'ss_crm_dash', 'Solid CRM', function () { $c = ss_crm_counts(); echo '<p>New (24 h): <b>' . (int) $c['new_24h'] . '</b> · Waiting for a reply: <b>' . (int) $c['waiting'] . '</b> · Overdue: <b style="color:#dc2626">' . (int) $c['overdue'] . '</b></p><p><a href="' . esc_url( admin_url( 'edit.php?post_type=ss_contact&crm_status=new' ) ) . '">Open new contacts →</a></p>'; } );
} );
