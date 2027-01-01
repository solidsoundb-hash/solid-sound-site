<?php
/**
 * Footer on all pages except the home app = the same footer as the home page (owner 11.11.2026).
 * Before: the theme footer (page block 52) + scripts that appended legal links and "Cookie settings"
 * to every paragraph -> duplicated links and stray "Cookie settings" lines.
 * Now: the theme footer is hidden and this footer is printed by the server. It carries
 * a.ss-cc-open and [data-ss-legal] so the old scripts see it and add nothing.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

/* 24.12 Designer (owner via «Задачи»: icons all over the site). One helper for my zones (footer, wiki, forum, menu, cabinets):
   shared set first — ss_icx() (icons-zone.php) then ss_ico() (icons.php); the few icons neither has yet are drawn here in the same
   style (24-grid outline, stroke 1.8) and should move into ss_icx_set later. Undo: option ss_icons_off (ss_ico_on). */
if ( ! function_exists( 'ss_icd' ) ) {
	function ss_icd( $n, $cls = '' ) {
		if ( function_exists( 'ss_ico_on' ) && ! ss_ico_on() ) return '';
		if ( function_exists( 'ss_icx' ) ) { $r = ss_icx( $n, $cls ); if ( $r ) return $r; }
		if ( function_exists( 'ss_ico_set' ) && isset( ss_ico_set()[ $n ] ) ) return ss_ico( $n, $cls );
		static $x = array(
			'gift'  => '<rect x="3" y="8" width="18" height="4" rx="1"/><path d="M5 12v9h14v-9M12 8v13M12 8c-1.5-4-6-4-5-1 .6 1.6 5 1 5 1zM12 8c1.5-4 6-4 5-1-.6 1.6-5 1-5 1z"/>',
			'chat'  => '<path d="M4 5h16v11H9l-5 4z"/><path d="M8 9h8M8 12h5"/>',
			'book'  => '<path d="M4 5a2 2 0 0 1 2-2h13v16H6a2 2 0 0 0-2 2z"/><path d="M4 21V5M8 7h7"/>',
			'info'  => '<circle cx="12" cy="12" r="9"/><path d="M12 11v6M12 7.5v.5"/>',
			'help'  => '<circle cx="12" cy="12" r="9"/><path d="M9.5 9.5a2.5 2.5 0 1 1 3.5 2.3c-.7.3-1 .9-1 1.7M12 17v.5"/>',
			'mail'  => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
			'star'  => '<path d="M12 3l2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1-4.4-4.3 6.1-.9z"/>',
			'mic'   => '<rect x="9" y="3" width="6" height="11" rx="3"/><path d="M5 11a7 7 0 0 0 14 0M12 18v3"/>',
			'calc'  => '<rect x="5" y="3" width="14" height="18" rx="2"/><path d="M8 7h8M8 11h2M12 11h2M8 15h2M12 15h2M16 11v4"/>',
			'store' => '<path d="M4 9l1.5-5h13L20 9M4 9v11h16V9M4 9h16M9 20v-6h6v6"/>',
			'user'  => '<circle cx="12" cy="8" r="4"/><path d="M4 21c1-4 4.5-6 8-6s7 2 8 6"/>',
			'home'  => '<path d="M3 11l9-7 9 7M5 9.5V21h14V9.5M10 21v-6h4v6"/>',
			'list'  => '<path d="M8 6h13M8 12h13M8 18h13M3.5 6h.01M3.5 12h.01M3.5 18h.01"/>',
			'arrow' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		);
		if ( ! isset( $x[ $n ] ) ) return '';
		return '<svg class="ssi' . ( $cls ? ' ' . esc_attr( $cls ) : '' ) . '" width="16" height="16" viewBox="0 0 24 24" aria-hidden="true" focusable="false">' . $x[ $n ] . '</svg>';
	}
}

function ss_footer_enabled() {
	if ( is_admin() ) return false;
	/* printed on the home page too (hidden there by CSS): the player switches pages without reload, so it must exist when leaving home */
	return true;
}

add_action( 'wp_head', function () {
	if ( ! ss_footer_enabled() ) return;
	echo '<style id="ss-foot-css">.l-footer{display:none!important}body.ss-newhome:not(.ss-one) .ssf{display:none!important}'
		. '.ssf{display:block;width:100%;box-sizing:border-box;clear:both;background:#131B2E;border-top:1px solid rgba(255,255,255,.08);padding:24px 0 28px;color:#E5E7EB;font-family:"Exo 2",system-ui,sans-serif;font-size:14px;line-height:1.4}'
		. '.ssf .w{max-width:1200px;margin:0 auto;padding:0 24px;box-sizing:border-box}'
		. '.ssf .cols{display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:18px}'
		. '.ssf .cols>div{display:flex;flex-direction:column;gap:6px}.ssf b{color:#fff;display:flex;align-items:center;gap:8px}.ssf b .ssi{color:#F59E0B}'
		. '.ssf .cols a{display:inline-flex;align-items:flex-start;gap:8px}.ssf .cols a .ssi{color:#64748B;width:15px;height:15px;margin-top:2px}.ssf .cols a:hover .ssi{color:#F59E0B}'
		. '.ssf .cols a{color:#94A3B8!important;text-decoration:none!important}.ssf .cols a:hover{color:#F59E0B!important}'
		. '.ssf .note{color:#94A3B8;font-size:13px}.ssf .pay{display:flex;flex-wrap:wrap;gap:6px}'
		. '.ssf .pay span{font-size:11px;font-weight:700;padding:4px 8px;border-radius:6px;border:1px solid rgba(255,255,255,.08);color:#CBD5E1}'
		. '.ssf .soc{margin-top:20px;display:flex;flex-wrap:wrap;align-items:center;gap:10px}'
		. '.ssf .soc a{width:40px;height:40px;box-sizing:border-box;border-radius:10px;border:1px solid rgba(255,255,255,.08);background:#1A2540;display:flex;align-items:center;justify-content:center}'
		. '.ssf .soc svg{display:block}'
		. '.ssf .legal{margin-top:18px;display:flex;flex-wrap:wrap;gap:6px 14px;color:#7C8BA1;font-size:13px}'
		. '.ssf .legal a{color:#7C8BA1!important;text-decoration:underline}.ssf .legal a:hover{color:#F59E0B!important}'
		. '@media (max-width:760px){.ssf .w{padding:0 16px}.ssf{padding-bottom:calc(90px + env(safe-area-inset-bottom))}}'
		. '</style>';
}, 50 );

add_action( 'wp_footer', function () {
	if ( ! ss_footer_enabled() ) return;
	$S = 'https://solid-sound.net';
	/* 24.12 icons: title icon + one icon per link (same meaning = same icon as on the rest of the site) */
	$ico = array( 'Products' => 'cart', 'Services' => 'mix', 'Community' => 'chat', 'Templates' => 'template', 'Presets' => 'preset', 'Music' => 'music', 'Free' => 'gift', 'Studio Tools' => 'calc',
		'Services & Prices' => 'tag', 'Mixing & Mastering Calculator' => 'calc', 'Mastering Album Calculator' => 'master', 'Become a vendor' => 'store',
		'About us' => 'info', 'Why Solid Sound' => 'star', 'Get your set heard' => 'mic', 'Forum' => 'chat', 'Wiki' => 'book', 'FAQ' => 'help', 'Contact us' => 'mail' );
	$col = function ( $title, $links ) use ( $ico ) {
		$h = '<div><b>' . ( isset( $ico[ $title ] ) ? ss_icd( $ico[ $title ] ) : '' ) . esc_html( $title ) . '</b>';
		foreach ( $links as $l ) $h .= '<a href="' . esc_url( $l[1] ) . '">' . ( isset( $ico[ $l[0] ] ) ? ss_icd( $ico[ $l[0] ] ) : '' ) . esc_html( $l[0] ) . '</a>';
		return $h . '</div>';
	};
	$soc = array(
		array( 'Instagram', '#ffffff', 'https://www.instagram.com/solid.sound.studio', 'M7 3h10a4 4 0 0 1 4 4v10a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V7a4 4 0 0 1 4-4zM12 16a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM17.5 6.5h.01' ),
		array( 'YouTube', '#ff3b30', 'https://www.youtube.com/channel/UCeU2yrebmva2mZE4cME4-pg', 'M3 8a3 3 0 0 1 3-3h12a3 3 0 0 1 3 3v8a3 3 0 0 1-3 3H6a3 3 0 0 1-3-3zM10 9l5 3-5 3z' ),
		array( 'TikTok', '#ffffff', 'https://www.tiktok.com/@solid.sound.studio', 'M14 3v11a4 4 0 1 1-4-4M14 3c0 3 2 5 5 5' ),
		array( 'Facebook', '#3b82f6', 'https://www.facebook.com/SolidSoundStudio1', 'M15 3h-2a4 4 0 0 0-4 4v3H7v4h2v7h4v-7h3l1-4h-4V7a1 1 0 0 1 1-1h2z' ),
	);
	$h  = '<footer class="ssf"><div class="w"><div class="cols">';
	$h .= $col( 'Products', array( array( 'Templates', $S . '/templates' ), array( 'Presets', $S . '/presets' ), array( 'Music', $S . '/music' ), array( 'Free', $S . '/en/free/' ), array( 'Studio Tools', $S . '/en/studio-tools/' ) ) );
	$h .= $col( 'Services', array( array( 'Services & Prices', $S . '/en/services-prices/' ), array( 'Mixing & Mastering Calculator', $S . '/studio-calculator/?s=mixing' ), array( 'Mastering Album Calculator', $S . '/studio-calculator/?s=mastering' ), array( 'Become a vendor', $S . '/en/sell/' ) ) );
	$h .= $col( 'Community', array( array( 'About us', $S . '/en/about/' ), array( 'Why Solid Sound', $S . '/en/why-solid-sound/' ), array( 'Get your set heard', $S . '/en/get-heard/' ), array( 'Forum', $S . '/en/forum/' ), array( 'Wiki', $S . '/en/wiki/' ), array( 'FAQ', $S . '/en/faq/' ), array( 'Contact us', $S . '/contacts' ) ) );
	$h .= '<div><b>' . ss_icd( 'lock' ) . 'Secure checkout</b><span class="note">Faulty file? Fix, replacement or refund within 30 days. Services: cancel within 14 days.</span><div class="pay">';
	foreach ( array( 'VISA', 'MASTERCARD', 'APPLE PAY', 'GOOGLE PAY', 'STRIPE' ) as $p ) $h .= '<span>' . $p . '</span>';
	$h .= '</div></div></div>';
	$h .= '<div class="soc"><b style="margin-right:4px">Follow us</b>';
	foreach ( $soc as $s ) {
		$h .= '<a href="' . esc_url( $s[2] ) . '" aria-label="' . esc_attr( $s[0] ) . '" style="color:' . $s[1] . '" target="_blank" rel="noopener"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="' . esc_attr( $s[3] ) . '"></path></svg></a>';
	}
	$h .= '</div><div class="legal"><span>© 2026 Solid Sound</span>';
	$legal = array( array( 'Terms of Sale', $S . '/en/terms/' ), array( 'Privacy Policy', $S . '/privacy-policy/' ), array( 'Refund Policy', $S . '/en/refund_returns/' ), array( 'License Agreement', $S . '/license/' ), array( 'Legal Notice', $S . '/en/legal-notice/' ), array( 'Cancel an order', $S . '/cancel-order/' ) );
	/* 09.12 (Юрист, mono): on /ua/ the legal links go to the Ukrainian pages — only once each one is published (drafts keep the English link) */
	if ( function_exists( 'pll_current_language' ) && 'ua' === pll_current_language() ) {
		$ua = array( array( 'umovy-prodazhu', 'Публічна оферта' ), array( 'konfidentsiinist', 'Політика конфіденційності' ), array( 'povernennia', 'Повернення' ), array( 'litsenziia', 'Ліцензійна угода' ), array( 'pravova-informatsiia', 'Правова інформація' ), array( 'skasuvannia-zamovlennia', 'Скасувати замовлення' ) );
		foreach ( $ua as $i => $u ) {
			$pg = get_page_by_path( $u[0] );
			if ( $pg && 'publish' === $pg->post_status ) $legal[ $i ] = array( $u[1], get_permalink( $pg ) );
		}
	}
	foreach ( $legal as $l ) {
		$h .= '<a data-ss-legal="1" href="' . esc_url( $l[1] ) . '">' . esc_html( $l[0] ) . '</a>';
	}
	$h .= '<a class="ss-cc-open" role="button" tabindex="0" onclick="var b=document.getElementById(\'ss-cc\');if(b)b.hidden=false">Cookie settings</a>';
	$h .= '</div></div></footer>';
	echo $h; // phpcs:ignore -- built from escaped constants above
}, 1 );
