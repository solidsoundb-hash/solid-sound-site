<?php
/**
 * /en/links/ (page 1058) — «ссылка в профиле» для соцсетей, свой Taplink (владелец 28.12.2026: «посадочная страница-хаб, которую я вставляю в соцсетях»).
 * Отдельная лёгкая страница без шапки/подвала темы: логотип, крупные кнопки со значками, последний релиз, соцсети.
 * Каждая кнопка несёт UTM (utm_content = кнопка), источник берётся из адреса страницы (?utm_source=instagram|tiktok|youtube…), по умолчанию «social».
 * Кэшируется WP Super Cache (одна копия на адрес); на посетителя — только наш маячок статистики после действия человека. Откат: опция ss_links_hub_off = 1.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function ss_links_render() {
	if ( get_option( 'ss_links_hub_off' ) || ! is_page( 1058 ) ) return;
	$src = isset( $_GET['utm_source'] ) ? sanitize_key( $_GET['utm_source'] ) : 'social';
	$med = isset( $_GET['utm_medium'] ) ? sanitize_key( $_GET['utm_medium'] ) : 'bio';
	$u = function ( $path, $key ) use ( $src, $med ) {
		$url = ( 0 === strpos( $path, 'http' ) ) ? $path : home_url( $path );
		$sep = ( false === strpos( $url, '?' ) ) ? '?' : '&';
		$hash = '';
		if ( false !== ( $p = strpos( $url, '#' ) ) ) { $hash = substr( $url, $p ); $url = substr( $url, 0, $p ); $sep = ( false === strpos( $url, '?' ) ) ? '?' : '&'; }
		return esc_url( $url . $sep . 'utm_source=' . rawurlencode( $src ) . '&utm_medium=' . rawurlencode( $med ) . '&utm_campaign=links&utm_content=' . rawurlencode( $key ) . $hash );
	};
	$ico = function ( $n ) {
		$set = array();
		if ( function_exists( 'ss_ico_set' ) ) $set = ss_ico_set();
		if ( function_exists( 'ss_icx_set' ) ) $set = array_merge( $set, ss_icx_set() );
		$set['menu'] = '<path d="M4 7h16M4 12h16M4 17h16"/>';
		if ( ! isset( $set['user'] ) ) $set['user'] = '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>';
		if ( ! isset( $set['home'] ) ) $set['home'] = '<path d="M3 11l9-8 9 8M5 10v10h14V10"/>';
		if ( ! isset( $set['license'] ) ) $set['license'] = '<path d="M7 3h7l5 5v13H7z"/><path d="M14 3v5h5M10 13h6M10 17h6"/>';
		if ( ! isset( $set['refresh'] ) ) $set['refresh'] = '<path d="M20 11a8 8 0 1 0-2.3 5.7M20 4v7h-7"/>';
		if ( ! isset( $set['audio'] ) ) $set['audio'] = '<path d="M4 10v4M8 7v10M12 4v16M16 8v8M20 11v2"/>';
		if ( ! isset( $set['heart'] ) ) $set['heart'] = '<path d="M12 20s-7-4.5-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.5-7 10-7 10z"/>';
		if ( ! isset( $set['euro'] ) ) $set['euro'] = '<path d="M17 6a7 7 0 1 0 0 12M4 10h9M4 14h9"/>';
		if ( ! isset( $set['shield'] ) ) $set['shield'] = '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/><path d="M9 12l2 2 4-4"/>';
		if ( ! isset( $set['clock'] ) ) $set['clock'] = '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>';
		if ( ! isset( $set['card'] ) ) $set['card'] = '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18"/>';
		$set['calc'] = '<rect x="5" y="3" width="14" height="18" rx="2"/><path d="M8 7h8M8 11h2M12 11h2M8 15h2M12 15h2M16 11v4"/>';
		$p = isset( $set[ $n ] ) ? $set[ $n ] : '<circle cx="12" cy="12" r="9"/>';
		return '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $p . '</svg>';
	};
	/* 28.12 владелец: «покажи всё сразу, сгруппируй: чат, форум, услуги, товары, примеры». Сверху — бесплатный разбор (главный крючок), дальше группы плиток 2 в ряд. */
	$hot = array( 'ear', 'Free track feedback', 'An engineer tells you what to fix first', '/en/free-demo-feedback/', 'feedback' );
	$groups = array(
		'Services' => array(
			array( 'mix', 'Mixing & Mastering', 'from 35 €', '/en/services-prices/', 'services' ),
			array( 'calc', 'Price calculator', 'Your price in 30 s', '/studio-calculator/?s=mixing', 'calc' ),
			array( 'master', 'Album mastering', 'EP / album price', '/studio-calculator/?s=mastering', 'album' ),
			array( 'mic', 'Get your set heard', 'For DJs', '/en/get-heard/', 'get-heard' ),
		),
		'Shop' => array(
			array( 'template', 'Ableton templates', 'Royalty-free', '/templates', 'templates' ),
			array( 'preset', 'Presets', 'Serum, Vital…', '/presets', 'presets' ),
			array( 'music', 'Music', 'Tracks to license', '/music', 'music' ),
			array( 'gift', 'Free packs', 'Download free', '/en/free/', 'free' ),
			array( 'calc', 'Studio Tools', 'Acoustics, mixing, DJ — free', '/en/studio-tools/', 'studio-tools' ), /* 30.12 owner */
		),
		'Examples' => array(
			array( 'ear', 'Before / after', 'Hear our mixes', '/en/#examples', 'examples' ),
			array( 'star', 'Reviews', 'What artists say', '/en/#reviews', 'reviews' ),
		),
		'Community' => array(
			array( 'chat', 'Chat with us', 'We reply fast', '/en/contacts/', 'chat' ),
			array( 'users', 'Forum', 'Ask producers', '/en/forum/', 'forum' ),
			array( 'book', 'Solid Wiki', 'Short guides', '/en/wiki/', 'wiki' ),
			array( 'info', 'About us', 'Who we are', '/en/about/', 'about' ),
		),
	);
	$rel = '';
	if ( function_exists( 'wc_get_products' ) ) {
		$ps = wc_get_products( array( 'limit' => 1, 'status' => 'publish', 'orderby' => 'date', 'order' => 'DESC' ) );
		if ( $ps ) {
			$pr = $ps[0]; $img = wp_get_attachment_image_url( $pr->get_image_id(), 'woocommerce_thumbnail' );
			$rel = '<a class="rel" href="' . $u( get_permalink( $pr->get_id() ), 'latest' ) . '">' . ( $img ? '<img src="' . esc_url( $img ) . '" alt="" width="64" height="64" loading="lazy">' : '' )
				. '<span><small>Latest release</small><b>' . esc_html( $pr->get_name() ) . '</b></span><i>' . $ico( 'play' ) . '</i></a>';
		}
	}
	$soc = array( 'Instagram' => 'https://www.instagram.com/solid.sound.studio', 'YouTube' => 'https://www.youtube.com/channel/UCeU2yrebmva2mZE4cME4-pg', 'TikTok' => 'https://www.tiktok.com/@solid.sound.studio', 'Facebook' => 'https://www.facebook.com/SolidSoundStudio1' );
	if ( ! empty( $GLOBALS['ss_links_alone'] ) ) { nocache_headers(); header_remove( 'Cache-Control' ); header( 'Content-Type: text/html; charset=utf-8' ); }
	$ajax = esc_url( admin_url( 'admin-ajax.php' ) );
	?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title>Solid Sound — links</title><meta name="description" content="Solid Sound: free track feedback, mixing & mastering, Ableton templates & presets, free packs, Get your set heard.">
<link rel="canonical" href="<?php echo esc_url( home_url( '/en/links/' ) ); ?>"><link rel="icon" href="<?php echo esc_url( content_url( '/uploads/ss-fav-32.png' ) ); ?>" sizes="32x32">
<meta property="og:title" content="Solid Sound"><meta property="og:description" content="Free track feedback · Mixing & Mastering · Ableton templates"><meta name="theme-color" content="#0b1020">
<style>*{box-sizing:border-box}html,body{margin:0}body{min-height:100vh;background:radial-gradient(120% 70% at 50% -10%,#1e2a5a 0%,#0b1020 55%,#07090f 100%);color:#e8ecf4;font:15px/1.4 system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;display:flex;justify-content:center;padding:28px 16px calc(24px + env(safe-area-inset-bottom))}
.w{width:100%;max-width:440px}.hd{text-align:center;margin-bottom:16px}.hd svg{width:84px;height:auto;display:block;margin:0 auto 10px}.hd h1{margin:0;font-size:22px;letter-spacing:.3px}.hd p{margin:6px 0 0;color:#9aa6bd;font-size:13.5px}
a{color:inherit;text-decoration:none}.b{display:flex;align-items:center;gap:14px;padding:14px 16px;margin:0 0 10px;border-radius:14px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.09);transition:transform .15s,border-color .15s,background .15s}
.b:active{transform:scale(.98)}.b:hover{border-color:rgba(245,164,0,.55);background:rgba(245,164,0,.07)}.b .i{flex:none;display:flex;align-items:center;justify-content:center;width:42px;height:42px;border-radius:11px;background:rgba(245,164,0,.13);color:#f5a400}
.b b{display:block;font-size:16px}.b small{display:block;color:#9aa6bd;font-size:12.5px;margin-top:2px}.b.hot{background:linear-gradient(135deg,#f5a400,#e08a00);border-color:transparent;color:#111}.b.hot .i{background:rgba(0,0,0,.14);color:#111}.b.hot small{color:#3a2a00}
.rel{display:flex;align-items:center;gap:12px;padding:10px;margin:0 0 4px;border-radius:14px;background:rgba(255,255,255,.04);border:1px dashed rgba(245,164,0,.45)}.rel img{width:64px;height:64px;border-radius:10px;object-fit:cover}.rel span{flex:1;min-width:0}.rel small{color:#f5a400;font-size:11.5px;text-transform:uppercase;letter-spacing:.8px}.rel b{display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}.rel i{color:#f5a400;display:flex}
.tb{display:flex;align-items:center;justify-content:space-between;gap:10px;margin:0 0 12px;position:relative}.lg{display:flex;align-items:center;gap:8px}.lg svg{width:34px;height:auto}.lg b{font-size:15px;letter-spacing:.2px}
.mn summary{list-style:none;display:flex;align-items:center;gap:6px;padding:8px 12px;border-radius:11px;border:1px solid rgba(255,255,255,.12);background:rgba(255,255,255,.05);cursor:pointer;font-size:14px;font-weight:600}.mn summary::-webkit-details-marker{display:none}.mn summary svg{width:18px;height:18px}
.mn nav{position:absolute;right:0;top:calc(100% + 6px);z-index:5;width:230px;padding:6px;border-radius:14px;background:#111827;border:1px solid rgba(255,255,255,.12);box-shadow:0 12px 30px rgba(0,0,0,.5);display:flex;flex-direction:column}.mn nav a{display:flex;align-items:center;gap:10px;padding:10px;border-radius:9px;font-size:14.5px}.mn nav a:hover{background:rgba(245,164,0,.1)}.mn nav svg{width:18px;height:18px;color:#f5a400}
.pl{list-style:none;margin:0 0 14px;padding:0;display:grid;grid-template-columns:1fr 1fr;gap:6px 10px}.pl li{display:flex;align-items:center;gap:7px;font-size:13px;color:#d6dcea}.pl svg{width:16px;height:16px;color:#f5a400;flex:none}
.b.sm{padding:10px 12px;gap:11px;margin:0 0 8px;border-radius:12px}.b.sm .i{width:34px;height:34px;border-radius:9px}.b.sm .i svg{width:18px;height:18px}.b.sm b{font-size:15px}.b.sm small{font-size:12px;margin-top:1px}
h2.h0{margin-top:2px}.pt{margin:10px 2px 6px;font-size:12.5px;font-weight:700;color:#e8ecf4}.pl{list-style:none;margin:0 0 4px;padding:0;display:grid;grid-template-columns:1fr 1fr;gap:5px 10px}.pl li{display:flex;align-items:center;gap:6px;font-size:12.5px;line-height:1.25;color:#c9d1e0}.pl svg{width:14px;height:14px;color:#f5a400;flex:none}
h2{margin:18px 2px 8px;font-size:11.5px;letter-spacing:1.2px;text-transform:uppercase;color:#f5a400;font-weight:700}.g{display:grid;grid-template-columns:1fr 1fr;gap:8px}
.t{display:flex;flex-direction:column;gap:2px;padding:11px 12px;border-radius:13px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.09);min-width:0}.t:active{transform:scale(.98)}.t:hover{border-color:rgba(245,164,0,.55)}
.t .i{display:flex;width:32px;height:32px;border-radius:9px;align-items:center;justify-content:center;background:rgba(245,164,0,.13);color:#f5a400;margin-bottom:5px}.t .i svg{width:18px;height:18px}.t b{font-size:14px;line-height:1.2}.t small{color:#9aa6bd;font-size:11.5px}
@media (max-width:360px){.t b{font-size:13px}}
.so{display:flex;justify-content:center;gap:14px;margin:20px 0 8px}.so a{width:44px;height:44px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);font-size:12px;font-weight:700;color:#cfd6e4}
.ft{text-align:center;color:#6b7690;font-size:12px;margin-top:10px}.ft a{color:#9aa6bd;text-decoration:underline}html.lite .b{transition:none}@media (prefers-reduced-motion:reduce){.b{transition:none}}</style></head>
<body><main class="w"><header class="tb"><a class="lg" href="<?php echo $u( '/en/', 'logo' ); ?>" aria-label="Solid Sound — home"><svg viewBox="0 0 341 230" aria-hidden="true"><path fill="#F59E0B" fill-rule="evenodd" d="M169 2L168 225L170 226L339 120L340 113L338 111L172 2ZM201 60L287 113L287 117L287 121L284 123L200 172L199 164L199 62ZM153 3L140 3L130 19L127 21L120 15L110 10L92 2L83 1L55 2L48 4L34 11L26 18L16 28L11 39L7 53L6 76L12 94L18 104L26 112L34 118L45 123L66 130L109 141L120 146L128 154L132 162L133 181L130 188L126 196L120 203L110 209L104 211L91 213L70 211L62 208L52 202L46 198L37 188L26 170L17 147L4 146L2 148L2 224L4 226L15 226L27 210L30 207L50 219L67 225L100 226L109 225L129 217L141 208L152 197L158 185L163 170L163 139L156 123L148 114L140 108L126 100L102 92L68 84L53 79L46 74L40 66L36 59L35 46L36 38L41 30L47 24L54 20L62 16L72 14L88 16L104 24L110 28L120 38L129 53L138 74L140 78L152 79L153 78Z"/></svg><b>Solid Sound</b></a>
<details class="mn"><summary aria-label="Menu"><?php echo $ico( 'menu' ); ?><span>Menu</span></summary><nav><?php foreach ( array( array( 'Home', '/en/', 'home' ), array( 'Shop', '/en/all-products/', 'template' ), array( 'Services & prices', '/en/services-prices/', 'mix' ), array( 'Free', '/en/free/', 'gift' ), array( 'Solid Wiki', '/en/wiki/', 'book' ), array( 'Forum', '/en/forum/', 'users' ), array( 'Contact', '/en/contacts/', 'mail' ), array( 'My account', '/en/my-account/', 'user' ) ) as $mi ) echo '<a href="' . $u( $mi[1], 'menu-' . sanitize_key( $mi[0] ) ) . '">' . $ico( $mi[2] ) . esc_html( $mi[0] ) . '</a>'; ?></nav></details></header>


<h2 class="h0">Free</h2><?php /* 29.12 owner: big lead-magnet buttons right at the top, like «Free track feedback» */
foreach ( array( $hot, array( 'master', 'Free mastering demo', 'Hear your track mastered before you pay', '/en/services-prices/', 'free-master' ), array( 'gift', 'Free Ableton projects & presets', 'Download free starter packs', '/en/free/', 'free-packs' ) ) as $hb ) echo '<a class="b hot sm" href="' . $u( $hb[3], $hb[4] ) . '"><span class="i">' . $ico( $hb[0] ) . '</span><span><b>' . esc_html( $hb[1] ) . '</b><small>' . esc_html( $hb[2] ) . '</small></span></a>'; ?>

<?php /* 30.12 owner: advantages removed — only the buttons */ ?>
<?php echo $rel;
foreach ( $groups as $gt => $items ) { echo '<h2>' . esc_html( $gt ) . '</h2><div class="g">'; foreach ( $items as $b ) echo '<a class="t" href="' . $u( $b[3], $b[4] ) . '"><span class="i">' . $ico( $b[0] ) . '</span><b>' . esc_html( $b[1] ) . '</b><small>' . esc_html( $b[2] ) . '</small></a>'; echo '</div>'; } ?>
<nav class="so" aria-label="Social"><?php foreach ( $soc as $n => $l ) echo '<a href="' . esc_url( $l ) . '" target="_blank" rel="noopener" aria-label="' . esc_attr( $n ) . '">' . esc_html( substr( $n, 0, 2 ) ) . '</a>'; ?></nav>
<p class="ft">© <?php echo esc_html( gmdate( 'Y' ) ); ?> Solid Sound · <a href="<?php echo $u( '/en/', 'home' ); ?>">solid-sound.net</a></p></main>
<script>(function(){if(navigator.webdriver||!navigator.sendBeacon)return;var D=document,H=0;function go(){if(H)return;H=1;try{var q=new URLSearchParams(location.search),f=new FormData(),U=navigator.userAgent;f.append("action","ss_hit");f.append("p",location.pathname);f.append("n",sessionStorage.getItem("ssS")?"0":"1");sessionStorage.setItem("ssS","1");f.append("r",D.referrer||"");f.append("u",q.get("utm_source")||"");f.append("m",/Mobi|Android|iPhone/.test(U)?"1":"0");f.append("lg",navigator.language||"");f.append("tz",(Intl.DateTimeFormat().resolvedOptions().timeZone)||"");var ap=/Instagram/.test(U)?"Instagram":/FBAN|FBAV|FB_IAB/.test(U)?"Facebook":/musical_ly|TikTok|Bytedance/.test(U)?"TikTok":/Telegram/.test(U)?"Telegram":"";if(ap)f.append("ap",ap);navigator.sendBeacon("<?php echo $ajax; ?>",f)}catch(e){}}
["pointerdown","touchstart","keydown","scroll"].forEach(function(e){addEventListener(e,go,{once:true,passive:true})});setTimeout(function(){if(D.visibilityState==="visible")go()},8000)})();</script></body></html><?php
}


/* 29.12 owner: «шапку нормальную тоже сюда поставь» — the page now shows inside the theme (normal site header, menu, bottom bar);
 * our hub is the page content. Option ss_links_standalone = 1 brings back the bare standalone page. */
add_action( 'template_redirect', function () {
	if ( get_option( 'ss_links_hub_off' ) || ! is_page( 1058 ) ) return;
	if ( get_option( 'ss_links_standalone' ) ) { $GLOBALS['ss_links_alone'] = 1; ss_links_render(); exit; }
	add_filter( 'the_content', function ( $c ) {
		if ( ! in_the_loop() || ! is_main_query() || 1058 !== get_the_ID() ) return $c;
		return ss_links_embed();
	}, 999 );
	add_filter( 'body_class', function ( $b ) { $b[] = 'ss-links-page'; return $b; } );
}, 1 );
function ss_links_scope( $css ) {
	$css = str_replace( array( '*{box-sizing:border-box}', 'html,body{margin:0}' ), array( '.ssl,.ssl *{box-sizing:border-box}', '' ), $css );
	return preg_replace_callback( '/(^|[{}])\s*([^{}@]+)\{/', function ( $m ) {
		$sel = array_map( function ( $x ) {
			$x = trim( $x );
			if ( 'body' === $x ) return '.ssl';
			if ( 0 === strpos( $x, '.ssl' ) ) return $x;
			if ( 0 === strpos( $x, 'html.lite ' ) ) return 'html.lite .ssl ' . substr( $x, 10 );
			return '.ssl ' . $x;
		}, explode( ',', $m[2] ) );
		return $m[1] . implode( ',', $sel ) . '{';
	}, $css );
}
function ss_links_embed() {
	ob_start(); ss_links_render(); $h = ob_get_clean();
	$css = preg_match( '~<style>(.*?)</style>~s', $h, $m ) ? $m[1] : '';
	$main = preg_match( '~<main class="w">(.*?)</main>~s', $h, $m ) ? $m[1] : '';
	$main = preg_replace( '~<header class="tb">.*?</header>~s', '', $main ); $main = preg_replace( array( '~<nav class="so".*?</nav>~s', '~<p class="ft">.*?</p>~s' ), '', $main ); /* the site footer has the socials */ /* the theme header has the logo and the menu */
	return '<style>' . ss_links_scope( $css ) . '.ssl{min-height:0;display:block;border-radius:18px;padding:18px 14px 20px;margin:0 auto;max-width:480px}.ssl .w{margin:0 auto}.ssl h2{margin:18px 2px 8px!important;font-size:11.5px!important;letter-spacing:1.2px!important;text-transform:uppercase!important;color:#f5a400!important;font-weight:700!important;line-height:1.3!important}.ssl .rel b,.ssl .t b,.ssl .b b{color:inherit!important}.ssl .t,.ssl .rel{color:#e8ecf4!important}.ssl .b.hot{color:#111!important}'
		. '/* 30.12 owner: compact, minimal */.ssl{background:none!important;padding:8px 0 10px!important;max-width:460px!important}.ssl h2{margin:16px 2px 6px!important;font-size:11px!important;letter-spacing:1.4px!important;color:#8b95a8!important}.ssl h2.h0{margin-top:0!important}.ssl .b.sm{padding:9px 12px!important;margin:0 0 6px!important;gap:10px!important;border-radius:11px!important}.ssl .b.sm .i{width:28px!important;height:28px!important;background:rgba(0,0,0,.12)!important}.ssl .b.sm .i svg{width:16px!important;height:16px!important}.ssl .b.sm b{font-size:14.5px!important}.ssl .b.sm small{font-size:11.5px!important;opacity:.8}.ssl .pt{margin:8px 2px 4px!important;font-size:11.5px!important;color:#9aa6bd!important;font-weight:600!important}.ssl .pl{display:flex!important;flex-wrap:wrap!important;gap:4px 6px!important;margin:0!important}.ssl .pl li{font-size:11.5px!important;padding:3px 8px 3px 6px;border:1px solid rgba(255,255,255,.08);border-radius:999px;color:#c3cad8!important;gap:4px!important}.ssl .pl svg{width:12px!important;height:12px!important}.ssl .rel{margin:14px 0 0!important;padding:6px!important;border:1px solid rgba(255,255,255,.08)!important;border-radius:12px!important}.ssl .rel img{width:44px!important;height:44px!important;border-radius:8px!important}.ssl .rel small{font-size:10.5px!important}.ssl .rel b{font-size:14px!important}.ssl .g{gap:6px!important}.ssl .t{flex-direction:row!important;align-items:center!important;gap:9px!important;padding:9px 10px!important;border-radius:11px!important;background:rgba(255,255,255,.035)!important}.ssl .t .i{width:26px!important;height:26px!important;margin:0!important;flex:none;background:none!important}.ssl .t .i svg{width:17px!important;height:17px!important}.ssl .t b{font-size:13.5px!important;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}.ssl .t small{display:none!important}.ssl .t b{white-space:normal!important;font-size:13px!important;line-height:1.2}body.ss-links-page .l-titlebar,body.ss-links-page .page-title,body.ss-links-page h1.entry-title{display:none}</style><div class="ssl"><div class="w">' . $main . '</div></div>';
}
