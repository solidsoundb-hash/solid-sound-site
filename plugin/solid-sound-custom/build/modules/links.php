<?php
/* 29.12 designer, task from «Задачи» (owner: «переделать ссылку с Инсты — свой Taplink»):
   /en/links/ (the address in the Instagram profile; /links/ and /link/ already redirect here) — the «link in bio» page, redone in place of the old WP page. One light page: no site header/footer, no theme CSS/JS,
   HTML built once and kept in a transient (cleared when a product is saved), browser/CDN cache 10 min.
   0 extra requests per visitor: the demo audio loads only when the ▶ button is pressed.
   Every link carries utm_source/utm_medium from the visit (default instagram/bio) + utm_content=<button>.
   Off: option ss_links_off = 1 (normal 404 again). */
if ( ! defined( 'ABSPATH' ) ) exit;

function ss_links_route() {
	$p = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/' );
	return (bool) preg_match( '#^en/links$#', $p );
}

function ss_links_ico( $n ) {
	$p = array(
		'phones' => '<path d="M4 15v-3a8 8 0 0 1 16 0v3"/><rect x="3" y="14" width="4" height="7" rx="1.5"/><rect x="17" y="14" width="4" height="7" rx="1.5"/>',
		'mix'    => '<path d="M4 21v-7M4 10V3M12 21v-9M12 8V3M20 21v-5M20 12V3M2 14h4M10 8h4M18 16h4"/>',
		'tpl'    => '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 8h18M7 12h5M7 16h9M15 12h2"/>',
		'gift'   => '<rect x="3" y="8" width="18" height="4" rx="1"/><path d="M5 12v9h14v-9M12 8v13M12 8S10.5 3 8 4.5 9 8 12 8zm0 0s1.5-5 4-3.5S15 8 12 8z"/>',
		'mic'    => '<rect x="9" y="3" width="6" height="11" rx="3"/><path d="M5 11a7 7 0 0 0 14 0M12 18v3"/>',
		'book'   => '<path d="M4 5a2 2 0 0 1 2-2h13v16H6a2 2 0 0 0-2 2z"/><path d="M4 21V5M8 7h7"/>',
		'mail'   => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
		'arrow'  => '<path d="M9 6l6 6-6 6"/>',
		'play'   => '<path d="M8 5.5v13l10.5-6.5z"/>',
	);
	return '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $p[ $n ] . '</svg>';
}

/* the page body, without utm (added per visit in ss_links_utm) */
function ss_links_build() {
	$h = function ( $p ) { return home_url( $p ); };
	$btn = array(
		array( 'phones', 'Free track feedback', 'A sound engineer listens to your track', $h( '/en/free/' ) . '#free-feedback', 'feedback', 'pri' ),
		array( 'mix', 'Mixing & Mastering', 'Prices and how it works', $h( '/en/services-prices/' ), 'mixing', '' ),
		array( 'tpl', 'Templates & presets', 'Ableton templates, presets, music', $h( '/en/all-products/' ), 'templates', '' ),
		array( 'gift', 'Free packs', 'Download free, no card', $h( '/en/free/' ), 'free', '' ),
		array( 'mic', 'Get your set heard', 'We pass the best sets to clubs', $h( '/en/get-heard/' ), 'get-heard', '' ),
		array( 'book', 'Solid Wiki', 'Ableton, mixing, recording guides', $h( '/en/wiki/' ), 'wiki', '' ),
		array( 'mail', 'Contact', 'Questions — we answer', $h( '/en/contacts/' ), 'contact', '' ),
	);
	$o = '';
	foreach ( $btn as $b ) {
		$o .= '<a class="b ' . $b[5] . '" href="' . esc_url( $b[3] ) . '" data-u="' . esc_attr( $b[4] ) . '"><i>' . ss_links_ico( $b[0] ) . '</i><span><b>' . esc_html( $b[1] ) . '</b><small>' . esc_html( $b[2] ) . '</small></span>' . ss_links_ico( 'arrow' ) . '</a>';
	}
	/* latest release: the newest published product */
	$rel = '';
	if ( function_exists( 'wc_get_products' ) ) {
		$ps = wc_get_products( array( 'status' => 'publish', 'limit' => 1, 'orderby' => 'date', 'order' => 'DESC', 'visibility' => 'catalog' ) );
		if ( $ps ) {
			$pr  = $ps[0];
			$img = wp_get_attachment_image_url( $pr->get_image_id(), 'woocommerce_thumbnail' );
			$mp3 = (string) get_post_meta( $pr->get_id(), 'mp3_file_128kbps:_prewiev_for_play_on_site', true );
			if ( ctype_digit( $mp3 ) ) $mp3 = (string) wp_get_attachment_url( (int) $mp3 );
			$rel = '<div class="r"><p class="rl">Latest release</p><div class="rc">'
				. ( $img ? '<img src="' . esc_url( $img ) . '" alt="" width="72" height="72" decoding="async">' : '' )
				. '<a class="rt" href="' . esc_url( get_permalink( $pr->get_id() ) ) . '" data-u="latest"><b>' . esc_html( $pr->get_name() ) . '</b><small>Open the product</small></a>'
				. ( $mp3 ? '<button type="button" class="pl" data-src="' . esc_url( $mp3 ) . '" aria-label="Play 30-second demo">' . ss_links_ico( 'play' ) . '</button>' : '' )
				. '</div></div>';
		}
	}
	$logo = function_exists( 'get_site_icon_url' ) ? get_site_icon_url( 192 ) : '';
	return '<main>'
		. ( $logo ? '<img class="lg" src="' . esc_url( $logo ) . '" alt="Solid Sound" width="76" height="76">' : '' )
		. '<h1>Solid Sound</h1><p class="tg">Ableton templates · Mixing &amp; Mastering · Get your set heard</p>'
		. '<nav>' . $o . '</nav>' . $rel
		. '<p class="ft"><a href="' . esc_url( $h( '/en/' ) ) . '" data-u="home">solid-sound.net</a></p></main>';
}

function ss_links_css() {
	return '*{box-sizing:border-box}html{background:#0b1222}body{margin:0;min-height:100vh;color:#e2e8f0;font:15px/1.4 -apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;background:radial-gradient(120% 60% at 50% 0,rgba(245,158,11,.14),transparent 60%),#0b1222;-webkit-tap-highlight-color:transparent}'
		. 'main{max-width:480px;margin:0 auto;padding:28px 16px 32px;text-align:center}'
		. '.lg{display:block;margin:0 auto 10px;border-radius:18px}h1{margin:0;color:#fff;font-size:24px;font-weight:800;letter-spacing:.2px}'
		. '.tg{margin:6px 0 20px;color:#94a3b8;font-size:13.5px}'
		. 'nav{display:grid;gap:10px}'
		. '.b{display:flex;align-items:center;gap:12px;min-height:60px;padding:10px 14px;border-radius:12px;border:1px solid rgba(255,255,255,.10);background:#131b2e;color:#fff;text-decoration:none;text-align:left}'
		. '.b:active{transform:scale(.99)}.b:hover{border-color:rgba(245,158,11,.55)}'
		. '.b i{display:grid;place-items:center;flex:0 0 40px;height:40px;border-radius:10px;background:rgba(245,158,11,.12);color:#f59e0b}'
		. '.b span{flex:1;min-width:0}.b b{display:block;font-size:16px;font-weight:700}.b small{display:block;color:#94a3b8;font-size:13px;margin-top:1px}'
		. '.b>svg{flex:0 0 18px;width:18px;color:#64748b}'
		. '.b.pri{background:#f59e0b;border-color:#f59e0b;color:#111}.b.pri i{background:rgba(0,0,0,.12);color:#111}.b.pri small{color:#3b2a06}.b.pri>svg{color:#111}'
		. '.r{margin-top:20px;text-align:left}.rl{margin:0 0 8px;color:#94a3b8;font-size:12px;font-weight:700;letter-spacing:.08em;text-transform:uppercase}'
		. '.rc{display:flex;align-items:center;gap:12px;padding:10px;border-radius:12px;border:1px solid rgba(255,255,255,.10);background:#131b2e}'
		. '.rc img{flex:0 0 72px;border-radius:8px;object-fit:cover;background:#0b1222}'
		. '.rt{flex:1;min-width:0;color:#fff;text-decoration:none}.rt b{display:block;font-size:15.5px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}.rt small{color:#94a3b8;font-size:13px}'
		. '.pl{flex:0 0 48px;height:48px;border:0;border-radius:50%;background:#f59e0b;color:#111;display:grid;place-items:center;cursor:pointer}.pl svg{fill:currentColor;stroke:none}.pl.on svg{opacity:.5}'
		. '.ft{margin:24px 0 0;font-size:13px}.ft a{color:#64748b;text-decoration:none}'
		. '@media(max-width:360px){.b{min-height:56px}.b b{font-size:15px}}';
}

/* utm on every link, by the visit's own source (instagram/bio by default); demo plays on tap only, stops at 30 s */
function ss_links_js() {
	return '(function(){var q=new URLSearchParams(location.search),s=q.get("utm_source")||"instagram",m=q.get("utm_medium")||"bio",c=q.get("utm_campaign");'
		. '[].forEach.call(document.querySelectorAll("a[data-u]"),function(a){var u=new URL(a.href);u.searchParams.set("utm_source",s);u.searchParams.set("utm_medium",m);if(c)u.searchParams.set("utm_campaign",c);u.searchParams.set("utm_content",a.getAttribute("data-u"));a.href=u.toString()});'
		. 'var p=document.querySelector(".pl"),au;if(p)p.addEventListener("click",function(){if(!au){au=new Audio(p.getAttribute("data-src"));au.addEventListener("timeupdate",function(){if(au.currentTime>=30){au.pause();au.currentTime=0;p.classList.remove("on")}});au.addEventListener("ended",function(){p.classList.remove("on")})}'
		. 'if(au.paused){au.play();p.classList.add("on")}else{au.pause();p.classList.remove("on")}})})();';
}

add_action( 'template_redirect', function () {
	if ( '1' === (string) get_option( 'ss_links_off', '0' ) || ! ss_links_route() ) return;
	$body = get_transient( 'ss_links_v1' );
	if ( false === $body ) { $body = ss_links_build(); set_transient( 'ss_links_v1', $body, 12 * HOUR_IN_SECONDS ); }
	global $wp_query;
	if ( $wp_query ) $wp_query->is_404 = false;
	status_header( 200 );
	header( 'Content-Type: text/html; charset=utf-8' );
	header( 'Cache-Control: public, max-age=600' );
	$t = 'Solid Sound — Ableton templates, Mixing & Mastering, free feedback';
	$d = 'Free track feedback, mixing & mastering, Ableton templates and presets, free packs and guides — all Solid Sound links in one place.';
	$icon = function_exists( 'get_site_icon_url' ) ? get_site_icon_url( 32 ) : '';
	echo '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">'
		. '<title>' . esc_html( $t ) . '</title><meta name="description" content="' . esc_attr( $d ) . '">'
		. '<link rel="canonical" href="' . esc_url( home_url( '/en/links/' ) ) . '"><meta name="theme-color" content="#0b1222">'
		. '<meta property="og:title" content="' . esc_attr( $t ) . '"><meta property="og:description" content="' . esc_attr( $d ) . '"><meta property="og:url" content="' . esc_url( home_url( '/en/links/' ) ) . '">'
		. ( $icon ? '<link rel="icon" href="' . esc_url( $icon ) . '">' : '' )
		. '<style>' . ss_links_css() . '</style></head><body>' . $body . '<script>' . ss_links_js() . '</script></body></html>';
	exit;
}, 0 );

/* a new or changed product → the «Latest release» block is rebuilt on the next visit */
add_action( 'save_post_product', function () { delete_transient( 'ss_links_v1' ); } );
