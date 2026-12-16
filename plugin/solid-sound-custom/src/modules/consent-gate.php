<?php
/**
 * (22.11.2026 owner via «Задачи»: «Meta — оставить Facebook for WooCommerce, второй убрать»; «Brevo — трекер только после Accept»)
 * 1) Brevo web tracker (cdn.brevo.com sdk-loader + Brevo.push init → sibautomation sa.js): printed as type="text/plain"
 *    data-ss-consent — the browser does not run it; the consent script (custom.php ss_consent_*) runs it only when the
 *    visitor has ss_consent=yes or presses «Accept all». Page cache is fine: the HTML is the same for everyone.
 * 2) «Official Facebook Pixel» (Meta pixel for WordPress) — a second copy of Meta next to Facebook for WooCommerce: its
 *    code is removed from the page (one pixel, no double PageView). To remove it for good: WP admin → Plugins → deactivate.
 * Off: option ss_consent_gate_off = 1 (everything prints as before).
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function ss_cg_filter( $h ) {
	if ( false === stripos( $h, '</html>' ) ) return $h;
	/* 1) Brevo: freeze until consent */
	$h = preg_replace( '#<script\b(?=[^>]*\bsrc=["\']https://cdn\.brevo\.com/js/sdk-loader\.js)([^>]*?)\btype=["\']text/javascript["\']#i', '<script$1type="text/plain" data-ss-consent="1"', $h );
	$h = preg_replace( '#<script\b(?![^>]*type=)(?=[^>]*\bsrc=["\']https://cdn\.brevo\.com/js/sdk-loader\.js)#i', '<script type="text/plain" data-ss-consent="1"', $h );
	$h = preg_replace( '#<script type=["\']text/javascript["\']>(\s*window\.Brevo\s*=\s*window\.Brevo\s*\|\|)#', '<script type="text/plain" data-ss-consent="1">$1', $h );
	/* 2) Official Facebook Pixel plugin: its signal script, its own base code and its PageView */
	$h = preg_replace( '#<script id="facebook-signal-js-extra">.*?</script>\s*#s', '', $h );
	$h = preg_replace( '#<script id="facebook-signal-js"[^>]*></script>\s*#', '', $h );
	$h = preg_replace( "#<script type='text/javascript'>\s*!function\(f,b,e,v,n,t,s\)\{if\(f\.fbq\)return;.*?fbevents\.js'\);\s*</script>\s*#s", '', $h );
	$h = preg_replace( "#<script type='text/javascript'>\s*fbq\('track', 'PageView', \[\]\);\s*</script>\s*#", '', $h );
	$h = preg_replace( '#<noscript>\s*<img[^>]+facebook\.com/tr\?id=[^>]+>\s*</noscript>\s*#i', '', $h );
	/* its FacebookSignal.init/initPixel call (24.11: left alone it threw «FacebookSignal is not defined» — the library is removed above) */
	$h = preg_replace( "#<script type='text/javascript'>\s*FacebookSignal\.init\(.*?</script>\s*#s", '', $h );
	return ss_media_lazy( $h );
}
/**
 * 3) (15.12 «Задачи» + SEO: /en/free-demo-feedback/ pulled 72–89 MB while scrolling — 7 before/after videos with
 *    preload="metadata", whose mp4s the browser fetched almost whole) every <video>/<audio> in the page HTML gets
 *    preload="none": nothing is downloaded until a person presses ▶ (the existing click handlers call play(), which
 *    loads the file then). Only HTML outside <script>; players built by JS set preload="none" themselves.
 *    A black .video-box gets a ▶ mark so it does not look empty. Off: option ss_media_lazy_off = 1.
 */
function ss_media_lazy( $h ) {
	if ( get_option( 'ss_media_lazy_off' ) || ( false === stripos( $h, '<video' ) && false === stripos( $h, '<audio' ) ) ) return $h;
	$parts = preg_split( '#(<script\b.*?</script>)#is', $h, -1, PREG_SPLIT_DELIM_CAPTURE );
	foreach ( $parts as $i => $p ) {
		if ( 1 === $i % 2 || ( false === stripos( $p, '<video' ) && false === stripos( $p, '<audio' ) ) ) continue;
		$parts[ $i ] = preg_replace_callback( '#<(video|audio)\b([^>]*)>#i', function ( $m ) {
			if ( preg_match( '#\bpreload\s*=\s*["\']?none|\bautoplay\b#i', $m[2] ) ) return $m[0]; /* autoplay = a background loop that must play */
			$a = preg_replace( '#\s+preload(\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]*))?#i', '', $m[2] );
			return '<' . $m[1] . ' preload="none"' . $a . '>';
		}, $p );
	}
	$h = implode( '', $parts );
	if ( false !== strpos( $h, 'video-box' ) && false === strpos( $h, 'id="ss-vbox"' ) ) {
		$css = '<style id="ss-vbox">.video-box:not(.playing)::after{content:"";position:absolute;left:50%;top:50%;width:60px;height:60px;margin:-30px 0 0 -30px;border-radius:50%;background:#f5a400 url("data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 24 24%27%3E%3Cpath d=%27M8 5v14l11-7z%27 fill=%27%23111%27/%3E%3C/svg%3E") 55% 50%/26px no-repeat;pointer-events:none;box-shadow:0 4px 14px rgba(0,0,0,.4)}</style>';
		$h = preg_replace( '#</body>#i', $css . '</body>', $h, 1 );
	}
	return $h;
}
add_action( 'template_redirect', function () {
	if ( is_admin() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || get_option( 'ss_consent_gate_off' ) ) return;
	if ( isset( $_SERVER['REQUEST_METHOD'] ) && 'GET' !== $_SERVER['REQUEST_METHOD'] ) return;
	ob_start( 'ss_cg_filter' );
}, 1 );
