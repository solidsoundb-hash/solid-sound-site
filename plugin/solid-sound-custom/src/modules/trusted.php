<?php
/**
 * Trusted creators (owner 08.12.2026): a creator with 20+ approved (published) products publishes new ones without review,
 * up to 10 a calendar month; above that the product goes to the normal review. New creators: everything is reviewed, as before.
 * How: the product still becomes «pending» first (so the robot report, specs and fingerprints are saved as usual), then — if the
 * author is trusted and under the monthly limit — it is published at once and marked _ss_trusted_pub = YYYY-MM. The «new product
 * for review» Telegram card is skipped for it; a short «auto-published» note goes to the same chat instead.
 * Cost: nothing for visitors — runs only when a product is saved, and one count on the creator's Add Product page.
 * Off: option ss_trusted_off = 1.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

const SS_TR_MIN = 20, SS_TR_MONTH = 10;

function ss_tr_on() { $a = wp_load_alloptions(); return empty( $a['ss_trusted_off'] ); }
/* published products of the creator (the one being saved is still pending, so it is not counted) */
function ss_tr_approved( $uid ) { return (int) count_user_posts( (int) $uid, 'product', true ); }
function ss_tr_month_used( $uid ) {
	$q = new WP_Query( array( 'post_type' => 'product', 'post_status' => 'any', 'author' => (int) $uid, 'fields' => 'ids', 'posts_per_page' => SS_TR_MONTH + 1, 'no_found_rows' => true,
		'meta_query' => array( array( 'key' => '_ss_trusted_pub', 'value' => gmdate( 'Y-m' ) ) ) ) );
	return count( $q->posts );
}
function ss_tr_is_creator( $uid ) { $u = get_userdata( (int) $uid ); return $u && in_array( 'wcfm_vendor', (array) $u->roles, true ) && ! user_can( $u, 'manage_options' ); }

add_action( 'transition_post_status', function ( $new, $old, $post ) {
	if ( 'pending' !== $new || 'pending' === $old || 'product' !== $post->post_type || ! ss_tr_on() ) return;
	$uid = (int) $post->post_author;
	if ( ! ss_tr_is_creator( $uid ) || get_post_meta( $post->ID, '_ss_declined', true ) ) return;
	if ( ss_tr_approved( $uid ) < SS_TR_MIN || ss_tr_month_used( $uid ) >= SS_TR_MONTH ) return;
	$GLOBALS['ss_tr_pub'][ $post->ID ] = 1; /* creators.php: no «for review» card for this one */
}, 5, 3 );

/* published at the very end of the request: WCFM / WooCommerce may save the product again (as pending) after this hook */
add_action( 'shutdown', function () {
	if ( empty( $GLOBALS['ss_tr_pub'] ) ) return;
	foreach ( array_keys( $GLOBALS['ss_tr_pub'] ) as $id ) {
	$post = get_post( (int) $id );
	if ( ! $post || 'pending' !== $post->post_status ) continue;
	update_post_meta( $post->ID, '_ss_trusted_pub', gmdate( 'Y-m' ) );
	wp_update_post( array( 'ID' => $post->ID, 'post_status' => 'publish' ) );
	if ( function_exists( 'ss_tg_api' ) && function_exists( 'ss_tg_target' ) ) {
		$t = function_exists( 'ss_tg_mod_target' ) ? ss_tg_mod_target() : ss_tg_target();
		if ( ! empty( $t['chat'] ) ) {
			$u = get_userdata( (int) $post->post_author ); $n = ss_tr_month_used( (int) $post->post_author );
			$a = array( 'chat_id' => $t['chat'], 'text' => "✅ Auto-published (trusted creator, {$n} of " . SS_TR_MONTH . " this month)\n\n" . $post->post_title . "\nby " . ( $u ? $u->display_name : '—' ) . "\n" . get_permalink( $post->ID ), 'disable_web_page_preview' => true );
			if ( ! empty( $t['thread'] ) ) $a['message_thread_id'] = (int) $t['thread'];
			ss_tg_api( 'sendMessage', $a );
		}
	}
	}
}, 1 );

/* Add Product: one line for a trusted creator (one count, only on this page of the creator space) */
add_action( 'wp_footer', function () {
	if ( ! ss_tr_on() || ! is_user_logged_in() || ! function_exists( 'is_wcfm_page' ) || ! is_wcfm_page() ) return;
	global $wp; if ( ! array_key_exists( 'wcfm-ss-add-product', (array) $wp->query_vars ) ) return;
	$uid = get_current_user_id();
	if ( ! ss_tr_is_creator( $uid ) || ss_tr_approved( $uid ) < SS_TR_MIN ) return;
	$used = ss_tr_month_used( $uid );
	$txt = $used < SS_TR_MONTH ? sprintf( 'Trusted creator: publishes instantly · %d of %d this month', $used, SS_TR_MONTH ) : sprintf( 'Trusted creator: %d of %d instant publications used this month — this one goes to a quick review', $used, SS_TR_MONTH );
	?>
<script id="ss-tr">(function(){function go(){var f=document.getElementById('solid-sound-upload-form');if(!f||document.getElementById('ss-tr-line'))return !!f;var d=document.createElement('div');d.id='ss-tr-line';d.textContent=<?php echo wp_json_encode( '✓ ' . $txt ); ?>;d.style.cssText='margin:0 0 10px;padding:8px 12px;border-radius:10px;border:1px solid rgba(52,211,153,.35);background:rgba(52,211,153,.08);color:#A7F3D0;font:600 13.5px/1.4 Roboto,sans-serif';f.insertBefore(d,f.firstChild);return true}
if(!go()){var mo=new MutationObserver(function(){requestAnimationFrame(function(){if(go())mo.disconnect()})});mo.observe(document.documentElement,{childList:true,subtree:true});setTimeout(function(){mo.disconnect()},15000)}})();</script>
	<?php
}, 80 );
