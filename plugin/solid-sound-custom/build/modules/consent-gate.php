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
	return ss_fa_svg( ss_media_lazy( $h ) );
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

/**
 * 4) (16.12 «Задачи»: the catalog downloaded the whole Font Awesome solid font, 134 KB, for 4 icons — filter, search, cart, sign-in)
 *    those icons become inline SVG with the font's own outlines (same shape and size: 1em high, on the text baseline, current colour),
 *    so the font file is never requested. Other FA icons are left as they are. Off: option ss_fa_svg_off = 1.
 */
function ss_fa_svg( $h ) {
	if ( get_option( 'ss_fa_svg_off' ) || false === strpos( $h, 'class="fas fa-' ) ) return $h;
	static $G = array(
		'filter' => array( 512, 'M489 448Q505 448 511.0 433.0Q517 418 506 407L321 222V-40Q321 -55 308.0 -61.5Q295 -68 283 -60L203 -4Q193 4 193 16V222L8 407Q-3 418 3.0 433.0Q9 448 25 448Z' ),
		'search' => array( 512, 'M505 5Q512 -2 512.0 -12.0Q512 -22 505 -29L477 -57Q470 -64 460.0 -64.0Q450 -64 443 -57L343 43Q336 50 336 60V76Q280 32 208 32Q122 32 61.0 93.0Q0 154 0.0 240.0Q0 326 61.0 387.0Q122 448 208.0 448.0Q294 448 355.0 387.0Q416 326 416 240Q416 168 372 112H388Q398 112 405 105ZM117.5 149.5Q155 112 208.0 112.0Q261 112 298.5 149.5Q336 187 336.0 240.0Q336 293 298.5 330.5Q261 368 208.0 368.0Q155 368 117.5 330.5Q80 293 80.0 240.0Q80 187 117.5 149.5Z' ),
		'shopping-cart' => array( 576, 'M528 147Q524 128 505 128H212L218 96H487Q498 96 505.0 87.0Q512 78 510 67L504 42Q536 27 536 -8Q536 -31 519.5 -47.5Q503 -64 480.0 -64.0Q457 -64 440.5 -47.5Q424 -31 424 -8Q424 16 441 32H231Q248 16 248 -8Q248 -31 231.5 -47.5Q215 -64 192.0 -64.0Q169 -64 152.5 -47.5Q136 -31 136 -8Q136 24 164 41L94 384H24Q14 384 7.0 391.0Q0 398 0 408V424Q0 434 7.0 441.0Q14 448 24 448H127Q135 448 141.5 442.5Q148 437 150 429L159 384H552Q564 384 571.0 375.0Q578 366 575 355Z' ),
		'sign-in' => array( 512, 'M137 338 159 360Q166 367 176.0 367.0Q186 367 193 360L345 209Q352 202 352.0 192.0Q352 182 345 175L193 24Q186 17 176.0 17.0Q166 17 159 24L137 46Q130 54 130.0 64.0Q130 74 138 81L216 152H24Q14 152 7.0 159.0Q0 166 0 176V208Q0 218 7.0 225.0Q14 232 24 232H216L138 303Q130 310 130.0 320.0Q130 330 137 338ZM512 96Q512 56 484.0 28.0Q456 0 416 0H332Q320 0 320 12V52Q320 64 332 64H416Q429 64 438.5 73.5Q448 83 448 96V288Q448 301 438.5 310.5Q429 320 416 320H332Q320 320 320 332V372Q320 384 332 384H416Q456 384 484.0 356.0Q512 328 512 288Z' ),
	);
	$n = 0;
	$h = preg_replace_callback( '#<i class="fas fa-(filter|search|shopping-cart|sign-in)"></i>#', function ( $m ) use ( $G, &$n ) {
		$n++; list( $w, $d ) = $G[ $m[1] ];
		return '<i class="fas fa-' . $m[1] . ' ss-fi"><svg viewBox="0 0 ' . $w . ' 512" style="width:' . round( $w / 512, 4 ) . 'em" aria-hidden="true" focusable="false"><path transform="matrix(1 0 0 -1 0 448)" d="' . $d . '"/></svg></i>';
	}, $h );
	if ( $n ) $h = preg_replace( '#</head>#i', '<style id="ss-fi">.ss-fi::before{content:none!important}.ss-fi svg{display:inline-block;height:1em;vertical-align:-.125em;fill:currentColor;overflow:visible}</style></head>', $h, 1 );
	return $h;
}
