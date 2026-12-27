<?php
/**
 * (22.11.2026 owner: «делаем сейчас, переводы и тексты»; «Копирайтер») Pages on the way to a purchase in the visitor's language
 * WITHOUT copies of the pages: /de/services-prices/ shows the same English page (one source — edits to the English page show up
 * in every language at once), and the server swaps the visible texts by a dictionary before sending the HTML (no flash of English,
 * nothing extra for weak phones). Texts printed later by scripts (calculator, filters, header) are swapped by a small walker
 * (MutationObserver + requestAnimationFrame, no timers) with the same dictionary.
 *  - routing: custom.php (ss_lang_url block) strips /de/ and forces the language, like /de/product/…;
 *  - dictionaries: modules/i18n-dict-<lang>.php (JSON inside: "English text": "translation"); only languages listed in
 *    ss_vp_langs() are switched on — others keep going to the English page;
 *  - SEO: hreflang to every switched-on language + canonical to itself.
 * Prices, product names and brands are never in the dictionaries.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

/* (15.12 owner: «переводы глючат — кликаешь, перекидывает на другую страницу»; new texts only EN + UA) ua is served like de/fr/es:
   with its dictionary when there is one, else the English page under /ua/ with a small «🇬🇧 English version» note (no SEO duplicate:
   canonical → English, no hreflang). Languages that are not here (it, pt) are simply not offered on these pages — never the home page. */
function ss_vp_langs() { return array( 'de', 'fr', 'es', 'ua', 'it', 'pt' ); } /* 28.12: + it, pt (owner 27.12: 7 languages, purchase path translated; Copywriter's dictionaries) */
/* 28.12: IT / PT dictionaries cover the purchase path only — of the dictionary pages they get just the catalogue (no half-English copies of
   services / FAQ / legal pages under /it/ and /pt/); products, cart, checkout and account work in every language anyway */
function ss_vp_lang_ok( $l, $path ) { return ! in_array( $l, array( 'it', 'pt' ), true ) || (bool) preg_match( '#^/(all-products|cart|checkout|my-account)(/|\?|$)#', (string) $path ); }
/* languages that really have a dictionary (hreflang / canonical only for these) */
function ss_vp_dict_langs() { return array_values( array_filter( ss_vp_langs(), function ( $l ) { return (bool) ss_vp_dict( $l ); } ) ); }
function ss_vp_slugs() { return 'all-products|services-prices|studio-calculator|services-calculator|mastering-album-calculator|free|sell|faq|why-solid-sound|get-heard|free-demo-feedback|terms|refund_returns|license|privacy-policy|legal-notice|about|creator-terms'; }
/* the English pages behind the slugs (for links printed by WordPress: get_permalink → /de/…) */
function ss_vp_page_ids() { return array( 2, 1947, 1260, 1498, 2108, 1970, 567, 1709, 2169, 35, 385, 3, 2170, 2617, 1972 ); }
function ss_vp_lang() { return empty( $GLOBALS['ss_vp'] ) ? '' : (string) $GLOBALS['ss_vp']; }
function ss_vp_is_page() { return '' !== ss_vp_lang(); }
/* language switcher URL on a translated page: the same page in that language, English, or the language's home page */
function ss_vp_url( $slug, $path ) {
	if ( ! ss_vp_is_page() ) return null;
	$home = untrailingslashit( get_option( 'home' ) );
	if ( 'en' === $slug ) return $home . ( 0 === strpos( $path, '/studio-calculator' ) ? '' : '/en' ) . $path; /* the calculator's English address has no /en/ */
	if ( in_array( $slug, ss_vp_langs(), true ) && ss_vp_lang_ok( $slug, $path ) ) return ( function_exists( 'ss_ls2_vp_ok' ) && ! ss_ls2_vp_ok( $slug, $path ) ) ? false : $home . '/' . $slug . $path; /* 24.12 language scheme step 2 */
	return false; /* 15.12: no copy in this language → not offered (was the language's home page) */
}
function ss_vp_dict( $l ) {
	static $c = array();
	if ( ! isset( $c[ $l ] ) ) { $f = __DIR__ . '/i18n-dict-' . preg_replace( '/[^a-z]/', '', $l ) . '.php'; $c[ $l ] = is_readable( $f ) ? (array) include $f : array(); }
	return $c[ $l ];
}

/* language of any page that is one of ours: /de/<slug>/ (virtual) */
add_filter( 'pll_check_canonical_url', function ( $u ) { return ss_vp_keep_lang() ? false : $u; }, 99 );
add_filter( 'redirect_canonical', function ( $u ) { return ss_vp_keep_lang() ? false : $u; }, 99 );
/* (24.11, live check: /de/services-prices/ → 301 /en/ «x-redirect-by: Polylang») Polylang compares the page language (en) with the
   current one (de) on 'wp' and redirects — pages are translatable, products are not, so /de/product/ never hit it. Off for our pages. */
/* Same for /de/cart/, /de/checkout/, /de/my-account/ (WooCommerce pages are translatable pages too → they went to /en/). */
function ss_vp_keep_lang() {
	if ( ss_vp_is_page() ) return true;
	$f = (string) ( $GLOBALS['ss_forced_lang'] ?? '' );
	return '' !== $f && in_array( $f, ss_vp_langs(), true ) && preg_match( '#^/(cart|checkout|my-account|store-manager)(/|\?|$)#', (string) ( $GLOBALS['ss_req_path'] ?? '' ) );
}
add_action( 'wp', function () {
	if ( ! ss_vp_keep_lang() || ! function_exists( 'PLL' ) ) return;
	$p = PLL();
	if ( isset( $p->choose_lang ) && is_object( $p->choose_lang ) ) { remove_action( 'wp', array( $p->choose_lang, 'check_language_code_in_url' ) ); remove_action( 'template_redirect', array( $p->choose_lang, 'check_language_code_in_url' ) ); }
}, 1 );

/* SEO: the page in every switched-on language */
function ss_vp_path() { return preg_replace( '#\?.*$#', '', preg_replace( '#^/(en|' . implode( '|', ss_vp_langs() ) . ')(?=/)#', '', (string) ( $_SERVER['REQUEST_URI'] ?? '/' ) ) ); }
function ss_vp_en_page() {
	if ( ss_vp_is_page() ) return true;
	if ( function_exists( 'ss_gh_route' ) && ss_gh_route() ) return true; /* Get heard / Why Solid Sound: routes, not pages */
	return is_page() && in_array( (int) get_queried_object_id(), ss_vp_page_ids(), true ) && ( ! function_exists( 'pll_current_language' ) || 'en' === pll_current_language() );
}
add_filter( 'pll_rel_hreflang_attributes', function ( $h ) { return ( ss_vp_en_page() && ! is_front_page() ) ? array() : $h; }, 100 );
add_action( 'wp_head', function () {
	if ( is_front_page() || ! ss_vp_en_page() ) return;
	$home = untrailingslashit( get_option( 'home' ) ); $p = ss_vp_path();
	$loc = array( 'de' => 'de', 'fr' => 'fr', 'es' => 'es', 'ua' => 'uk', 'it' => 'it', 'pt' => 'pt' );
	echo '<link rel="alternate" hreflang="en" href="' . esc_url( $home . '/en' . $p ) . "\" />\n";
	foreach ( ss_vp_dict_langs() as $l ) { if ( ! ss_vp_lang_ok( $l, $p ) || ( function_exists( 'ss_ls2_vp_ok' ) && ! ss_ls2_vp_ok( $l, $p ) ) ) continue; echo '<link rel="alternate" hreflang="' . esc_attr( $loc[ $l ] ?? $l ) . '" href="' . esc_url( $home . '/' . $l . $p ) . "\" />\n"; }
	echo '<link rel="alternate" hreflang="x-default" href="' . esc_url( $home . '/en' . $p ) . "\" />\n";
}, 2 );
function ss_vp_canonical() { return untrailingslashit( get_option( 'home' ) ) . '/' . ( ss_vp_dict( ss_vp_lang() ) ? ss_vp_lang() : 'en' ) . ss_vp_path(); } /* no dictionary yet → the English page is the original */
add_filter( 'get_canonical_url', function ( $u ) { return ss_vp_is_page() ? ss_vp_canonical() : $u; }, 99 );
add_filter( 'wpseo_canonical', function ( $u ) { return ss_vp_is_page() ? ss_vp_canonical() : $u; }, 99 );
/* the language has no dictionary yet: English text + a small note on top (no extra request) */
add_action( 'wp_body_open', function () {
	if ( ! ss_vp_is_page() || ss_vp_dict( ss_vp_lang() ) ) return;
	$t = 'ua' === ss_vp_lang() ? '🇬🇧 English version — українська версія готується' : '🇬🇧 English version';
	echo '<div class="ss-vp-en" style="background:#131B2E;color:#CBD5E1;text-align:center;font:600 13px/1.4 system-ui,sans-serif;padding:6px 12px;border-bottom:1px solid rgba(255,255,255,.08)">' . esc_html( $t ) . '</div>';
}, 1 );

/* swap the texts in the finished HTML (only on /de/<slug>/ and on /de/ shop pages: product, cart, checkout, account) */
function ss_vp_on() {
	if ( is_admin() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || is_front_page() || is_feed() ) return ''; /* the home app has its own translations */
	$l = ss_vp_lang();
	if ( ! $l && ! empty( $GLOBALS['ss_forced_lang'] ) && in_array( $GLOBALS['ss_forced_lang'], ss_vp_langs(), true ) ) $l = $GLOBALS['ss_forced_lang'];
	if ( ! $l && function_exists( 'pll_current_language' ) && in_array( pll_current_language(), ss_vp_langs(), true ) ) $l = pll_current_language();
	return $l && ss_vp_dict( $l ) ? $l : '';
}
/* "@prefix:from ": "ab " (needs a number after it) and "@start:Add to cart: " (any text after it) — texts like "from €60" / "from 12 €" (a number after the word, printed by scripts with the visitor's currency) */
function ss_vp_prefix( $t, $D ) {
	static $P = null;
	if ( null === $P ) { $P = array(); foreach ( $D as $k => $v ) { if ( 0 === strpos( $k, '@prefix:' ) ) $P[] = array( substr( $k, 8 ), $v, 1 ); elseif ( 0 === strpos( $k, '@start:' ) ) $P[] = array( substr( $k, 7 ), $v, 0 ); } }
	foreach ( $P as $x ) {
		if ( 0 === strpos( $t, $x[0] ) && ( ! $x[2] || preg_match( '/\d/', substr( $t, strlen( $x[0] ) ) ) ) ) return $x[1] . substr( $t, strlen( $x[0] ) );
	}
	return null;
}
function ss_vp_tr_html( $html, $l ) {
	$D = ss_vp_dict( $l ); if ( ! $D || strlen( $html ) < 200 ) return $html;
	$look = function ( $raw ) use ( $D ) {
		$t = trim( preg_replace( '/\s+/u', ' ', html_entity_decode( $raw, ENT_QUOTES | ENT_HTML5, 'UTF-8' ) ) );
		if ( '' === $t ) return null;
		if ( isset( $D[ $t ] ) ) return $D[ $t ];
		$r = ss_vp_prefix( $t, $D ); if ( null !== $r ) return $r;
		/* German/French WordPress prints „…“ « … » ‘ ’: dictionary keys use plain quotes (26.11, Copywriter) */
		$q = preg_replace( array( '/«[\s\x{00A0}\x{202F}]*/u', '/[\s\x{00A0}\x{202F}]*»/u' ), '"', $t );
		$q = str_replace( array( '„', '“', '”', '‚', '‘', '’', "\u{00A0}" ), array( '"', '"', '"', "'", "'", "'", ' ' ), $q );
		return ( $q !== $t && isset( $D[ $q ] ) ) ? $D[ $q ] : null;
	};
	/* keep scripts, styles and form text areas as they are */
	$parts = preg_split( '#(<(script|style|textarea|noscript)\b[^>]*>.*?</\2>)#is', $html, -1, PREG_SPLIT_DELIM_CAPTURE );
	if ( ! is_array( $parts ) ) return $html; /* regex limit hit: send the page as it is (English) rather than break it */
	$out = '';
	for ( $i = 0, $n = count( $parts ); $i < $n; $i++ ) {
		$s = $parts[ $i ];
		if ( preg_match( '#^<(script|style|textarea|noscript)\b#i', $s ) ) { $out .= $s; $i++; continue; } /* skip the captured tag name */
		/* text between tags */
		$s = preg_replace_callback( '/>([^<>]*[A-Za-z][^<>]*)</u', function ( $m ) use ( $look ) {
			$r = $look( $m[1] ); if ( null === $r ) return $m[0];
			preg_match( '/^\s*/u', $m[1], $a ); preg_match( '/\s*$/u', $m[1], $b );
			return '>' . $a[0] . esc_html( $r ) . $b[0] . '<';
		}, $s );
		/* inside tags: attributes people read (placeholder, aria-label, title, alt; value of buttons only; meta description / og
		   texts) and links to the English versions of the translated pages → this language (not the language switcher: hreflang) */
		$s = preg_replace_callback( '/<(a|link|input|button|img|meta|textarea|select|span|div|i|svg|label|form)\b[^>]*>/i', function ( $m ) use ( $look, $l ) {
			$tag = $m[0]; $name = strtolower( $m[1] );
			$attrs = 'placeholder|aria-label|title|alt';
			if ( 'input' === $name && preg_match( '/\btype=["\']?(submit|button)/i', $tag ) ) $attrs .= '|value';
			if ( 'meta' === $name ) { if ( ! preg_match( '/\b(name|property)=["\'](description|og:title|og:description|twitter:title|twitter:description)["\']/i', $tag ) ) return $tag; $attrs = 'content'; }
			$tag = preg_replace_callback( '/\s(' . $attrs . ')="([^"]*[A-Za-z][^"]*)"/u', function ( $a ) use ( $look ) {
				$r = $look( $a[2] ); return null === $r ? $a[0] : ' ' . $a[1] . '="' . esc_attr( $r ) . '"';
			}, $tag );
			if ( ( 'a' === $name || 'form' === $name ) && false === stripos( $tag, 'hreflang' ) ) {
				$tag = preg_replace( '#((?:href|action)=["\'])(https?://solid-sound\.net)?/(?:en/)?(' . ss_vp_slugs() . ')(?=[/?\#"\'])#', '$1$2/' . $l . '/$3', $tag );
			}
			return $tag;
		}, $s );
		if ( ! is_string( $s ) ) return $html;
		$out .= $s;
	}
	return $out;
}
$ss_vp_ob = function () {
	if ( ! empty( $GLOBALS['ss_vp_ob'] ) ) return;
	$l = ss_vp_on(); if ( ! $l ) return;
	$GLOBALS['ss_vp_ob'] = 1;
	ob_start( function ( $html ) use ( $l ) { return ss_vp_tr_html( $html, $l ); } );
};
add_action( 'template_redirect', $ss_vp_ob, 9999 );
add_action( 'template_redirect', function () use ( $ss_vp_ob ) { if ( function_exists( 'ss_gh_route' ) && ss_gh_route() ) $ss_vp_ob(); }, 0 ); /* Get heard / Why render at priority 1 and exit */

/* texts printed by scripts after load (header, calculator, filters, cart drawer): same dictionary */
add_action( 'wp_footer', function () {
	$l = ss_vp_on(); if ( ! $l ) return;
	$D = ss_vp_dict( $l ); $js = array();
	foreach ( $D as $k => $v ) if ( mb_strlen( $k ) <= 160 ) $js[ $k ] = $v;
	?>
<script id="ss-vp-js">window.ssVPL=<?php echo wp_json_encode( ss_vp_langs() ); ?>;(function(){var D=<?php echo wp_json_encode( $js, JSON_UNESCAPED_UNICODE ); ?>,SK={SCRIPT:1,STYLE:1,TEXTAREA:1,NOSCRIPT:1,CODE:1},A=['placeholder','aria-label','title'];
var P=[];Object.keys(D).forEach(function(k){if(k.indexOf('@prefix:')===0)P.push([k.slice(8),D[k],1]);else if(k.indexOf('@start:')===0)P.push([k.slice(7),D[k],0])});
function f(k){if(D[k])return D[k];var q=k.replace(/«[\s\u00A0\u202F]*|[\s\u00A0\u202F]*»/g,'"').replace(/[„“”]/g,'"').replace(/[‚‘’]/g,"'").replace(/\u00A0/g,' ');if(q!==k&&D[q])return D[q];for(var i=0;i<P.length;i++)if(k.indexOf(P[i][0])===0&&(!P[i][2]||/\d/.test(k.slice(P[i][0].length))))return P[i][1]+k.slice(P[i][0].length);return ''}
window.ssVPT=function(k){return f(k)||k};
function t(n){var p=n.parentNode;if(!p||SK[p.nodeName])return;var v=n.nodeValue,k=v.replace(/\s+/g,' ').trim(),r=k&&f(k);if(r&&r!==k)n.nodeValue=v.replace(v.trim(),r)}
function at(e){for(var i=0;i<A.length;i++){var x=e.getAttribute(A[i]);if(x){x=x.trim();if(D[x]&&D[x]!==x)e.setAttribute(A[i],D[x])}}if(e.tagName==='INPUT'&&(e.type==='submit'||e.type==='button')&&D[e.value]&&D[e.value]!==e.value)e.value=D[e.value]}
function walk(r){if(!r)return;if(r.nodeType===3){t(r);return}if(r.nodeType!==1||SK[r.nodeName])return;var w=document.createTreeWalker(r,NodeFilter.SHOW_TEXT),n;while(n=w.nextNode())t(n);at(r);[].forEach.call(r.querySelectorAll('[placeholder],[aria-label],[title],input[type=submit],input[type=button]'),at)}
var q=[],busy=0;function run(){busy=0;var a=q;q=[];a.forEach(walk)}
walk(document.body);new MutationObserver(function(ms){ms.forEach(function(m){if(m.type==='characterData')q.push(m.target);else [].forEach.call(m.addedNodes,function(n){q.push(n)})});if(!busy){busy=1;/* one pass per frame, before paint (no English flash) */requestAnimationFrame(run)}}).observe(document.body,{childList:true,subtree:true,characterData:true});
})();</script>
	<?php
}, 100 );

/* 25.11 owner «Исправь»: terms §3 said prices are in US dollars, but the store currency is EUR since 21.11 (modules/currency.php).
 * The page text lives in the database; this swaps the sentence on output (page and the checkout terms box). Undo: delete this block. */
function ss_terms_eur( $c ) {
	return ( is_string( $c ) && false !== strpos( $c, 'Prices are set in US dollars' ) ) ? str_replace( 'Prices are set in US dollars', 'Prices are set in euros (EUR)', $c ) : $c;
}
add_filter( 'the_content', 'ss_terms_eur', 99 );
add_filter( 'woocommerce_format_content', 'ss_terms_eur', 99 );

/* 15.12 language switcher link (header flags → the menu of ss-global.js reads them): the same page in that language, never the
   language's home page. Translation → it; a page we serve under /<lang>/ (dictionary pages, shop pages) → there; else → null =
   the language is not offered on this page (it / pt on pages without a copy). */
function ss_lang_item_url( $l ) {
	$slug = (string) $l['slug']; $untr = function_exists( 'ss_untr_ctx' ) && ss_untr_ctx();
	if ( ! empty( $l['current_lang'] ) ) return $untr ? ss_lang_url( $slug ) : $l['url'];
	if ( $untr ) {
		/* products and shop lists exist in every language (prefix + forced language) */
		if ( is_singular( 'product' ) || ( function_exists( 'is_product_taxonomy' ) && is_product_taxonomy() ) || ( function_exists( 'is_shop' ) && is_shop() ) ) return ss_lang_url( $slug );
		/* dictionary pages and cart / checkout / account: only the languages served there */
		if ( 'en' !== $slug && ! in_array( $slug, ss_vp_langs(), true ) ) return null;
		if ( ! ss_vp_lang_ok( $slug, ss_vp_path() ) ) return null;
		if ( function_exists( 'is_wcfm_page' ) && is_wcfm_page() && ! in_array( $slug, array( 'en', 'ua' ), true ) ) return null; /* 16.12 cabinet: EN / UA */
		$u = ss_lang_url( $slug );
		return $u ? $u : null;
	}
	if ( empty( $l['no_translation'] ) || is_front_page() ) return $l['url'];
	if ( ss_vp_en_page() && in_array( $slug, ss_vp_langs(), true ) && ss_vp_lang_ok( $slug, ss_vp_path() ) ) return untrailingslashit( get_option( 'home' ) ) . '/' . $slug . ss_vp_path();
	return null;
}
/* the same rule for Polylang's own switcher (null = the language is hidden) */
add_filter( 'pll_the_language_link', function ( $url, $slug ) {
	if ( is_admin() || is_front_page() || ! $url || ( function_exists( 'pll_current_language' ) && pll_current_language() === $slug ) ) return $url;
	$home = function_exists( 'pll_home_url' ) ? untrailingslashit( pll_home_url( $slug ) ) : '';
	$u = ss_lang_item_url( array( 'slug' => $slug, 'url' => $url, 'no_translation' => $home && untrailingslashit( $url ) === $home ) );
	return $u ? $u : null;
}, 20, 2 );

/* 15.12 (Tester: the first H1 on checkout was «Terms of Sale» from the hidden terms box) the terms text inside checkout has no H1 */
add_filter( 'woocommerce_format_content', function ( $c ) {
	return ( function_exists( 'is_checkout' ) && is_checkout() ) ? preg_replace( array( '~<h1(\s|>)~i', '~</h1>~i' ), array( '<h2$1', '</h2>' ), $c ) : $c;
}, 5 );

/* 16.12 (SEO via «Задачи»: /en/refund-policy/ is 404, the page is /refund_returns/) old or guessed address → 301, language kept.
   Only on a 404, so it costs nothing on normal pages. */
add_action( 'template_redirect', function () {
	if ( ! is_404() ) return;
	$p = (string) wp_parse_url( (string) ( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_PATH );
	$f = (string) ( $GLOBALS['ss_forced_lang'] ?? '' );
	if ( ! preg_match( '#^/(?:(en|ua|de|fr|es|it|pt)/)?(?:refund-policy|refund-returns|refunds?|return-policy)/?$#', $f ? '/' . $f . $p : $p, $m ) ) return;
	$l = ! empty( $m[1] ) && 'en' !== $m[1] && in_array( $m[1], ss_vp_langs(), true ) ? $m[1] : 'en';
	wp_safe_redirect( untrailingslashit( get_option( 'home' ) ) . '/' . $l . '/refund_returns/', 301 );
	exit;
}, 1 );
