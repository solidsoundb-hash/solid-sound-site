<?php
/**
 * Fixes from the night QA report (owner 23.11.2026: «исправь что можешь»).
 *  1) Customer account sub-pages (/my-account/orders/, /edit-account/…): canonical pointed to /my-account/ — now to the page
 *     itself; they are private pages, so also kept out of Google (noindex, follow).
 *  2) Services & Prices, «Examples · before / after»: the ▶ button turned into ⏸ only by its card's class; the button itself
 *     now also says what it does (aria-label Play ↔ Pause, aria-pressed) — screen readers and the QA robot see the change.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function ss_qf_account_sub() {
	return function_exists( 'is_account_page' ) && is_account_page() && function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url();
}
function ss_qf_self_url() {
	$p = (string) wp_parse_url( (string) ( $_SERVER['REQUEST_URI'] ?? '/' ), PHP_URL_PATH );
	return set_url_scheme( untrailingslashit( home_url() ) . ( '' !== $p ? $p : '/' ), 'https' );
}
add_filter( 'get_canonical_url', function ( $u ) { return ss_qf_account_sub() ? ss_qf_self_url() : $u; }, 100 );
add_filter( 'wpseo_canonical', function ( $u ) { return ss_qf_account_sub() ? ss_qf_self_url() : $u; }, 100 );
add_filter( 'wp_robots', function ( $r ) { if ( ss_qf_account_sub() ) { $r['noindex'] = true; $r['follow'] = true; } return $r; } );

add_action( 'wp_footer', function () {
	if ( ! is_page( 1947 ) ) return; ?>
<script>(function(){function sync(c){var b=c.querySelector('.sab-p');if(!b)return;var on=c.classList.contains('on'),t=(b.getAttribute('aria-label')||'').replace(/^(Play|Pause)\s+/,'');b.setAttribute('aria-label',(on?'Pause ':'Play ')+t);b.setAttribute('aria-pressed',on?'true':'false')}
function go(){var p=document.getElementById('examples');if(!p)return false;new MutationObserver(function(ms){ms.forEach(function(m){if(m.target.classList&&m.target.classList.contains('sab'))sync(m.target)})}).observe(p,{subtree:true,attributes:true,attributeFilter:['class']});return true}
if(!go())document.addEventListener('DOMContentLoaded',go)})();</script>
<?php }, 100 );

/* 3) Guest opens a draft preview link (?preview=true, e.g. shared from the editor): WordPress showed a 404.
 *    Now: to the login page with a short note; after login the visitor comes back to the same preview (owner 01.12, п.21). */
add_action( 'template_redirect', function () {
	if ( is_user_logged_in() || empty( $_GET['preview'] ) || is_admin() ) return;
	$h = untrailingslashit( (string) get_option( 'home' ) ); /* not home_url(): Polylang adds the language to it */
	$back = $h . (string) ( $_SERVER['REQUEST_URI'] ?? '/' );
	wp_safe_redirect( add_query_arg( array( 'ss_pv' => 1, 'redirect_to' => rawurlencode( $back ) ), $h . '/en/my-account/' ), 302 );
	exit;
}, 1 );
add_action( 'woocommerce_before_customer_login_form', function () {
	/* WooCommerce itself sends the visitor back (redirect_to). The header popup has a second login form — the note is hidden there */
	if ( empty( $_GET['ss_pv'] ) ) return;
	static $css = 0; if ( ! $css++ ) echo '<style>.w-popup .ss-pv-note{display:none}</style>';
	echo '<div class="woocommerce-info ss-pv-note" role="status">Please log in to view this preview.</div>';
} );

/* 4) Product page (probe pdgap2: the block also had a fixed 64 px height around a 29 px iframe): the Klarna line (Stripe #payment-method-message) had 0.8em padding around a ~29 px iframe — ~25 px of empty space
 *    above «Black Month» (SEO 01.12, probe pdgap). Keep 4 px. */
add_action( 'wp_head', function () {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) return;
	echo '<style>.single-product .summary #payment-method-message{padding-top:4px!important;padding-bottom:4px!important;min-height:0!important;height:auto!important}</style>' . "\n";
}, 20 );

/* 5) Checkout on a phone (owner п.18): a bottom bar «Place order · €12.00» while the real button is still below the screen.
 *    Tap = click on the real #place_order, so WooCommerce validation and payment work as before. Hidden while typing
 *    (keyboard open) and once the real button is on screen or scrolled past. Sits above the site's bottom menu if it is shown. */
add_action( 'wp_footer', function () {
	if ( ! function_exists( 'is_checkout' ) || ! is_checkout() || is_order_received_page() || is_checkout_pay_page() ) return;
	?>
<style>#ss-pob{display:none}@media(max-width:767px){#ss-pob:not([hidden]){display:block;position:fixed;left:12px;right:12px;bottom:calc(var(--ss-pob-b,12px) + env(safe-area-inset-bottom,0px));z-index:9990;height:48px;padding:0 12px;border:0;border-radius:12px;background:#F59E0B;color:#111;font-weight:700;font-size:16px;line-height:48px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;box-shadow:0 4px 14px rgba(0,0,0,.35)}html.ss-lite #ss-pob{box-shadow:none}}</style>
<button type="button" id="ss-pob" hidden></button>
<script>(function(){var b=document.getElementById('ss-pob'),io,cur,low=0,typing=0;if(!b||!('IntersectionObserver' in window))return;
function po(){return document.getElementById('place_order')}
function lab(){var p=po(),t=document.querySelector('.order-total .woocommerce-Price-amount');if(!p)return;var s=(p.textContent||p.value||'').trim();b.textContent=s+(t?' · '+t.textContent.trim():'')}
function show(){var v=window.visualViewport,kb=v&&v.height<innerHeight*.75;b.hidden=!(low&&!typing&&!kb&&po())}
function pos(){var n=document.getElementById('ssg-bar'),h=0;if(n){var r=n.getBoundingClientRect();if(r.height&&r.top<innerHeight&&getComputedStyle(n).display!=='none')h=innerHeight-r.top}b.style.setProperty('--ss-pob-b',(h?h+8:12)+'px')}
function watch(){var p=po();if(!p||p===cur)return;cur=p;io.disconnect();io.observe(p)}
io=new IntersectionObserver(function(e){var x=e[e.length-1];low=!x.isIntersecting&&x.boundingClientRect.top>0;show()});
function upd(){watch();lab();requestAnimationFrame(pos);show()}
b.addEventListener('click',function(){var p=po();if(p&&!p.disabled)p.click()});
document.addEventListener('focusin',function(e){if(/^(INPUT|SELECT|TEXTAREA)$/.test(e.target.tagName)){typing=1;show()}});
document.addEventListener('focusout',function(){typing=0;setTimeout(show,150)});
addEventListener('resize',function(){requestAnimationFrame(pos)},{passive:true});if(window.visualViewport)visualViewport.addEventListener('resize',show,{passive:true});
if(window.jQuery)jQuery(document.body).on('updated_checkout',upd);upd();})();</script>
	<?php
}, 50 );

/* 6) Paid files out of the web root (01.12) — one-time move, see the file */
require_once __DIR__ . '/dl-private.php';

/* 3) (08.12.2026, Tester via «Задачи») /my-account/ had two sign-in forms: the page and the header «Sign in» window (Impreza popup
   with the same [woocommerce_my_account]) → id="username"/"password" twice. On the account page the header window shows a short
   note instead of a second form (not rendered at all). Off: option ss_qf_one_form_off. */
add_filter( 'pre_do_shortcode_tag', function ( $out, $tag ) {
	if ( 'woocommerce_my_account' !== $tag || false !== $out || is_admin() || get_option( 'ss_qf_one_form_off' ) || is_user_logged_in() ) return $out;
	if ( ! function_exists( 'is_account_page' ) || ! is_account_page() || doing_filter( 'the_content' ) || in_the_loop() ) return $out; /* the page's own form is in the loop / the_content — kept */
	return '<p class="ss-qf-here" style="margin:0;padding:8px 4px;color:#CBD5E1">You are on the sign-in page — the form is right below.</p>';
}, 10, 2 );
