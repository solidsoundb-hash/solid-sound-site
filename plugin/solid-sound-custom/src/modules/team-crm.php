<?php
/**
 * Solid CRM — front page /team/crm/ (28.12.2026, «Задачи»: «отдельную страницу на сайте в нашем стиле … вход только для
 * администратора, гостям и остальным — 404 … noindex, не в карте сайта, НЕ кэшировать … без REST»).
 * The same data as wp-admin → Solid CRM (that table stays as the backup). One self-contained page: no theme, no wp_head,
 * nothing loaded for visitors — the check runs only when the address is /team/crm/.
 *  - manage_options only; everyone else gets the normal site 404 (no login redirect, nothing tells that the page exists);
 *  - DONOTCACHEPAGE + no-cache headers + X-Robots-Tag noindex; not a WP page → never in the sitemap; no REST route;
 *  - status change and showcase toggle reuse the admin AJAX (ss_crm_status / ss_crm_show, nonce ss_crm_ajax).
 * Off: option ss_team_crm_off = 1 (or the whole CRM: ss_crm_off).
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function ss_tcrm_is() {
	$p = (string) wp_parse_url( (string) ( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_PATH );
	return (bool) preg_match( '#^/(?:en/)?team/crm/?$#', $p );
}
add_action( 'init', function () {
	if ( is_admin() || wp_doing_ajax() || ! ss_tcrm_is() ) return;
	if ( ! defined( 'DONOTCACHEPAGE' ) ) define( 'DONOTCACHEPAGE', true );
	nocache_headers(); header( 'X-Robots-Tag: noindex, nofollow', true );
	if ( get_option( 'ss_crm_off' ) || get_option( 'ss_team_crm_off' ) || ! function_exists( 'ss_crm_admin' ) || ! ss_crm_admin() ) {
		/* 29.12 owner hit «Page not found» on his phone (not signed in there): guests go to the login and come back here; signed-in non-admins still get the usual 404 */
		if ( ! is_user_logged_in() && ! get_option( 'ss_crm_off' ) && ! get_option( 'ss_team_crm_off' ) ) { wp_safe_redirect( home_url( '/en/my-account/?ss_next=crm' ) ); exit; }
		/* not an admin: let WordPress answer with its usual 404 for an unknown address */
		add_filter( 'redirect_canonical', '__return_false' );
		return;
	}
	ss_tcrm_render();
	exit;
}, 99 );

function ss_tcrm_ico( $n ) {
	$I = array(
		'play' => '<path d="M8 5v14l11-7z" fill="currentColor" stroke="none"/>',
		'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
		'ig'   => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".8" fill="currentColor"/>',
		'tg'   => '<path d="M21 4L3 11l6 2 2 6 3-4 5 4z"/><path d="M9 13l8-6"/>',
		'link' => '<path d="M10 14a4 4 0 005.7 0l3-3a4 4 0 00-5.7-5.7l-1 1"/><path d="M14 10a4 4 0 00-5.7 0l-3 3a4 4 0 005.7 5.7l1-1"/>',
		'pin'  => '<path d="M12 21s-7-6.2-7-11.5a7 7 0 0114 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
		'genre'=> '<path d="M4 20V10M9 20V4M14 20v-8M19 20V7"/>',
		'next' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'edit' => '<path d="M4 20h4L19 9l-4-4L4 16z"/>',
		'search'=> '<circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/>',
		'clock'=> '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
	);
	return '<svg class="i" viewBox="0 0 24 24" aria-hidden="true">' . ( $I[ $n ] ?? '' ) . '</svg>';
}

function ss_tcrm_render() {
	$g = array_map( function ( $v ) { return is_string( $v ) ? sanitize_text_field( $v ) : ''; }, wp_unslash( $_GET ) );
	$base = home_url( '/team/crm/' ); $tab = isset( ss_crm_types()[ $g['tab'] ?? '' ] ) ? $g['tab'] : '';
	$keep = array_filter( array_intersect_key( $g, array_flip( array( 'tab', 'st', 'q', 'open', 'late' ) ) ) );
	$c = ss_crm_counts(); $types = ss_tcrm_types_ru(); $sts = array( 'new' => 'Новый', 'replied' => 'Ответили', 'work' => 'В работе', 'done' => 'Готово', 'na' => 'Мимо' ); $today = gmdate( 'Y-m-d' );
	$cnt = array( '' => count( get_posts( ss_crm_query( array(), true ) ) ) );
	foreach ( $types as $k => $l ) $cnt[ $k ] = count( get_posts( ss_crm_query( array( 'tab' => $k ), true ) ) );
	$done = count( get_posts( ss_crm_query( array( 'st' => 'done' ), true ) ) );
	/* tabs with someone new in 24 h get a blue badge (designer 29.12) */
	$hot = array(); foreach ( get_posts( array_merge( ss_crm_query( array( 'st' => 'new' ), true ), array( 'date_query' => array( array( 'column' => 'post_date_gmt', 'after' => '24 hours ago' ) ) ) ) ) as $hid ) $hot[ ss_crm_get( $hid, 'type' ) ] = 1;
	$q = ss_crm_query( array_merge( $g, array( 'tab' => $tab ) ) ); $q['fields'] = 'ids';
	$open = array( 'key' => '_crm_status', 'value' => array( 'new', 'work' ), 'compare' => 'IN' );
	if ( ! empty( $g['open'] ) ) $q['meta_query'][] = $open;
	if ( ! empty( $g['late'] ) ) { $q['meta_query'][] = $open; $q['meta_query'][] = array( 'key' => '_crm_reply_by', 'value' => $today, 'compare' => '<' ); $q['meta_query'][] = array( 'key' => '_crm_reply_by', 'value' => '', 'compare' => '!=' ); }
	$q['numberposts'] = 500; $q['offset'] = 0; /* 29.12: all contacts of the tab on one page — filters work in the browser */
	$ids = get_posts( $q ); $nonce = wp_create_nonce( 'ss_crm_ajax' );
	$kl = function ( $a ) use ( $base, $tab ) { return esc_url( add_query_arg( array_merge( $tab ? array( 'tab' => $tab ) : array(), $a ), $base ) ); };
	status_header( 200 ); header( 'Content-Type: text/html; charset=utf-8' );
	?><!DOCTYPE html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>Solid CRM</title>
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Jura:wght@400;600&family=Sora:wght@600;700&display=swap">
<style>
:root{--bg:#0b0b0b;--card:#141414;--line:#262626;--tx:#F4EFE8;--mut:#a8a29b;--acc:#E09900;--cta:#F59E0B;--blue:#3b82f6;--vio:#8b5cf6;--grn:#22c55e;--red:#ef4444}
*{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--tx);font:15px/1.45 Jura,Roboto,sans-serif}a{color:inherit;text-decoration:none}
.i{width:16px;height:16px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round;flex:none;vertical-align:-3px}
/* top bar */
.top{position:sticky;top:0;z-index:5;background:rgba(11,11,11,.94);border-bottom:1px solid var(--line);padding:12px 20px}
.top-in{max-width:1280px;margin:0 auto;display:flex;flex-wrap:wrap;gap:10px 16px;align-items:center}
h1{font:700 20px/1 Sora,sans-serif;margin:0;letter-spacing:-.3px}h1 b{color:var(--acc)}
.top form{margin-left:auto;display:flex;gap:6px;flex:1 1 260px;max-width:440px}
.top input,.top select{background:#0f0f0f;border:1px solid #333;border-radius:10px;color:var(--tx);padding:9px 12px;font:14px Jura,sans-serif;min-width:0}.top input{flex:1}
.adm{color:var(--mut);font-size:12.5px}
.go{display:flex;gap:6px;overflow-x:auto;scrollbar-width:none;order:4;flex-basis:100%}.go a{flex:none;display:flex;gap:6px;align-items:center;border:1px solid #333;border-radius:9px;padding:6px 10px;font-size:13px;color:var(--mut)}.go a:hover{border-color:var(--acc);color:var(--tx)}.go a:first-child{border-color:rgba(167,139,250,.5);color:#c4b5fd}
.wrap{max-width:1280px;margin:0 auto;padding:16px 20px 60px}
/* NEW: counter tiles («плашки-счётчики») — tap = filter */
.kpi{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin:0 0 14px}
.k{display:flex;align-items:center;gap:12px;padding:12px 14px;border-radius:14px;background:var(--card);border:1px solid var(--line);position:relative}
.k .ic{width:38px;height:38px;border-radius:10px;display:grid;place-items:center;flex:none}.k .ic .i{width:20px;height:20px}
.k b{display:block;font:700 26px/1 Sora,sans-serif}.k small{color:var(--mut);font-size:12.5px}
.k.blue .ic{background:rgba(59,130,246,.15);color:#93c5fd}.k.amb .ic{background:rgba(245,158,11,.15);color:var(--cta)}
.k.red{border-color:rgba(239,68,68,.45);background:linear-gradient(180deg,rgba(239,68,68,.10),var(--card))}.k.red .ic{background:rgba(239,68,68,.18);color:#fca5a5}.k.red b{color:#fca5a5}
.k.grn .ic{background:rgba(34,197,94,.15);color:#86efac}
.k .d{position:absolute;top:10px;right:12px;font-size:11.5px;color:#86efac}
/* tabs with count badges */
.tabs{display:flex;gap:8px;overflow-x:auto;padding:2px 0 14px;scrollbar-width:none}
.tabs a{flex:none;border:1px solid var(--line);background:var(--card);border-radius:999px;padding:7px 8px 7px 14px;font-size:13.5px;color:var(--mut);display:flex;gap:8px;align-items:center}
.tabs a em{font:700 12px/1 Sora,sans-serif;font-style:normal;min-width:22px;height:22px;padding:0 7px;border-radius:999px;display:grid;place-items:center;background:#262626;color:var(--tx)}
.tabs a em.hot{background:var(--blue);color:#fff}
.tabs a.on{border-color:var(--acc);color:var(--tx);background:#1d1606}.tabs a.on em{background:var(--cta);color:#000}
/* cards */
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(340px,1fr));gap:12px}
.c{background:var(--card);border:1px solid var(--line);border-left:4px solid var(--blue);border-radius:14px;padding:14px;display:flex;flex-direction:column;gap:10px}
.c[data-s=replied]{border-left-color:var(--cta)}.c[data-s=work]{border-left-color:var(--vio)}.c[data-s=done]{border-left-color:var(--grn);opacity:.8}.c[data-s=na]{border-left-color:#525252;opacity:.7}
.c.late{border-color:rgba(239,68,68,.5);border-left-color:var(--red)}
.hd{display:flex;gap:10px;align-items:center}.av{width:42px;height:42px;border-radius:50%;display:grid;place-items:center;font:700 17px Sora,sans-serif;color:#000;flex:none}
.nm{min-width:0;flex:1}.nm b{display:block;font:600 15.5px/1.25 Sora,sans-serif;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}.nm small{color:var(--mut);font-size:12px}
.tp{font-size:11.5px;border-radius:999px;padding:3px 9px;white-space:nowrap;background:#1f1f1f;color:#d6d3d1}
.badge{font:600 11.5px Jura,sans-serif;border-radius:6px;padding:3px 7px;white-space:nowrap}
.badge.late{background:rgba(239,68,68,.16);color:#fca5a5}.badge.new{background:rgba(59,130,246,.18);color:#93c5fd}
.meta{display:flex;flex-wrap:wrap;gap:6px 14px;color:var(--mut);font-size:13px}.meta span{display:flex;gap:5px;align-items:center}
.lf{font-size:13.5px;color:#d6d3d1;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.lk{display:flex;flex-wrap:wrap;gap:6px}.lk a{display:flex;gap:6px;align-items:center;border:1px solid #333;border-radius:9px;padding:6px 10px;font-size:13px;min-height:34px}
.lk a.pl{background:var(--cta);border-color:var(--cta);color:#000;font-weight:600}
/* next step = the main action, highlighted */
.nx{display:flex;gap:8px;align-items:flex-start;padding:9px 11px;border-radius:10px;background:#1d1606;border:1px solid rgba(224,153,0,.35);font-size:13.5px;color:#fde68a}.nx .i{color:var(--cta);margin-top:2px}
.nx small{display:block;color:var(--mut);font-size:11.5px;text-transform:uppercase;letter-spacing:.06em}
/* status = one segmented control */
.st{display:flex;border:1px solid #333;border-radius:10px;overflow:hidden}
.st button{flex:1;font:600 12.5px Jura,sans-serif;border:0;border-right:1px solid #2a2a2a;background:#0f0f0f;color:var(--mut);padding:8px 4px;min-height:36px;cursor:pointer;white-space:nowrap}.st button:last-child{border-right:0}
.st button.on[data-s=new]{background:#1e3a8a;color:#fff}.st button.on[data-s=replied]{background:#3b2a05;color:#fde68a}.st button.on[data-s=work]{background:#4c1d95;color:#fff}.st button.on[data-s=done]{background:#14532d;color:#fff}.st button.on[data-s=na]{background:#262626;color:#d4d4d4}
.ft{display:flex;justify-content:space-between;align-items:center;gap:8px;font-size:12.5px;color:var(--mut)}.ft span{display:flex;gap:5px;align-items:center}.ft .r{color:#fca5a5;font-weight:600}.ft a{display:flex;gap:5px;align-items:center}
@media(max-width:600px){.grid{grid-template-columns:minmax(0,1fr)!important}.go{order:2}.top{padding:10px 12px}.top form{order:3;max-width:none;flex-basis:100%}.adm{margin-left:auto}.wrap{padding:12px 12px 40px}
 .kpi{grid-template-columns:1fr 1fr;gap:8px}.k{padding:10px;gap:10px}.k .ic{width:32px;height:32px}.k b{font-size:22px}.k .d{display:none}
 .grid{grid-template-columns:1fr;gap:10px}.st button{font-size:12px;padding:8px 2px}h1{font-size:18px}}
@media(max-width:380px){.st button[data-s=na]{display:none}}
.k:hover,.k.on{border-color:var(--acc)}.c.saved{box-shadow:0 0 0 2px var(--grn)}.sh{display:flex;gap:6px;align-items:center;font-size:12.5px;color:var(--tx)}.sh input{accent-color:var(--acc);width:17px;height:17px}.mgr{color:#a78bfa}
.grid>*{min-width:0}.c{min-width:0;overflow:hidden}.hd .tp{max-width:38%;overflow:hidden;text-overflow:ellipsis}.st button{min-width:0;overflow:hidden;text-overflow:ellipsis}.lf,.nx span{overflow-wrap:anywhere}
.brv{display:flex;flex-wrap:wrap;gap:8px 12px;align-items:center;margin:0 0 12px}.brv-go{display:flex;gap:7px;align-items:center;font:600 13.5px Jura,sans-serif;border:1px solid #0b996e;background:#0b2a20;color:#a7f3d0;border-radius:10px;padding:8px 14px;cursor:pointer;min-height:38px}.brv-go[disabled]{opacity:.5;cursor:default}.brv-m{font-size:12.5px;color:var(--mut)}
.acc{font:600 12.5px Jura,sans-serif;border:1px solid #7f1d1d;background:#2a0f0f;color:#fca5a5;border-radius:8px;padding:6px 10px;cursor:pointer;min-height:32px}.acc.off{border-color:#14532d;background:#0b2a17;color:#86efac}
.fb{margin:0 0 14px}.fv{display:flex;gap:6px;overflow-x:auto;scrollbar-width:none;align-items:center;padding-bottom:8px}.fv b{font-size:12px;color:var(--mut);flex:none;text-transform:uppercase;letter-spacing:.06em}
.fv button,.fp button{flex:none;font:600 12.5px Jura,sans-serif;border:1px solid #333;background:#101010;color:var(--mut);border-radius:999px;padding:6px 12px;cursor:pointer;min-height:32px}.fv button.on,.fp button.on{border-color:var(--acc);background:#1d1606;color:var(--tx)}
.fr{display:flex;flex-wrap:wrap;gap:8px;align-items:center}.fbt,.frs{display:flex;gap:6px;align-items:center;font:600 13px Jura,sans-serif;border:1px solid #333;background:var(--card);color:var(--tx);border-radius:10px;padding:7px 12px;cursor:pointer;min-height:36px}.fbt em{font-style:normal;background:var(--cta);color:#000;border-radius:999px;padding:0 7px;font-size:12px}.fbt em:empty{display:none}.frs{color:#fca5a5;border-color:rgba(239,68,68,.4)}
.fs{font-size:13px;color:var(--mut);display:flex;gap:6px;align-items:center}.fs select{background:#0f0f0f;border:1px solid #333;border-radius:10px;color:var(--tx);padding:7px 10px;font:13px Jura,sans-serif}
.fvw{display:flex;border:1px solid #333;border-radius:10px;overflow:hidden}.fvw button{background:#0f0f0f;border:0;color:var(--mut);padding:7px 10px;cursor:pointer;min-height:36px}.fvw button.on{background:#1d1606;color:var(--cta)}.fn{font-size:13px;color:var(--mut);margin-left:auto}
.fp{margin-top:10px;padding:12px;border:1px solid var(--line);border-radius:14px;background:var(--card);display:grid;gap:10px}.fg b{display:block;font-size:11.5px;color:var(--mut);text-transform:uppercase;letter-spacing:.06em;margin:0 0 6px}.fg div{display:flex;flex-wrap:wrap;gap:6px}
.grid.list{grid-template-columns:minmax(0,1fr)!important;gap:6px}.grid.list .c{flex-direction:row;flex-wrap:wrap;align-items:center;padding:8px 12px;gap:6px 12px}.grid.list .c>*:not(.hd):not(.st){display:none}.grid.list .hd{flex:1 1 260px}.grid.list .st{flex:0 1 380px}.grid.list .av{width:32px;height:32px;font-size:14px}
.c.hide{display:none!important}
[hidden]{display:none!important}.help{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin:0 0 14px;padding:12px;border-radius:14px;background:linear-gradient(180deg,#1d1606,#141414);border:1px solid rgba(224,153,0,.35);position:relative}.help div{display:flex;gap:10px;align-items:flex-start;font-size:13.5px}.help i{font-style:normal;flex:none;width:26px;height:26px;border-radius:50%;background:var(--cta);color:#000;display:grid;place-items:center;font:700 13px Sora,sans-serif}.help b{display:block;font-size:14px}.help span{color:var(--mut)}.help button{position:absolute;top:6px;right:8px;background:none;border:0;color:var(--mut);font-size:18px;cursor:pointer}@media(max-width:600px){.help{grid-template-columns:1fr;padding-right:30px}}
.board{display:flex;gap:10px;overflow-x:auto;align-items:flex-start;padding-bottom:10px;scroll-snap-type:x mandatory}.col{flex:0 0 300px;background:#0f0f0f;border:1px solid var(--line);border-radius:14px;padding:8px;display:flex;flex-direction:column;gap:8px;min-height:120px;scroll-snap-align:start}.col.over{border-color:var(--acc)}
.col h3{margin:2px 4px 4px;font:600 13px Sora,sans-serif;display:flex;justify-content:space-between;color:var(--mut)}.col h3 em{font-style:normal;color:var(--tx)}.col .c{cursor:grab}.col .c>.lk,.col .c>.ft,.col .c>.st{display:none}
@media(max-width:600px){.col{flex-basis:86vw}}
.hd .nm b{cursor:pointer}.dw{position:fixed;inset:0;z-index:50;display:flex;justify-content:flex-end;background:rgba(0,0,0,.55)}.dw[hidden]{display:none}.dw-in{width:min(460px,100%);height:100%;overflow-y:auto;background:#111;border-left:1px solid var(--line);padding:16px 16px 40px;display:flex;flex-direction:column;gap:12px}
.dw-h{display:flex;justify-content:space-between;align-items:center;gap:8px}.dw-h b{font:700 18px Sora,sans-serif}.dw-x{background:none;border:1px solid #333;color:var(--tx);border-radius:10px;width:36px;height:36px;font-size:18px;cursor:pointer}
.dw dl{display:grid;grid-template-columns:110px 1fr;gap:6px 10px;margin:0;font-size:13.5px}.dw dt{color:var(--mut)}.dw dd{margin:0;overflow-wrap:anywhere}.dw dd a{color:var(--cta)}
.dw label{display:block;font-size:12px;color:var(--mut);text-transform:uppercase;letter-spacing:.06em}.dw textarea,.dw input{width:100%;margin-top:5px;background:#0b0b0b;border:1px solid #333;border-radius:10px;color:var(--tx);padding:9px 11px;font:14px Jura,sans-serif}
.dw .row{display:flex;flex-wrap:wrap;gap:6px}.dw .row button,.dw .sv{font:600 12.5px Jura,sans-serif;border:1px solid #333;background:#0f0f0f;color:var(--tx);border-radius:999px;padding:7px 12px;cursor:pointer}.dw .sv{background:var(--cta);border-color:var(--cta);color:#000;border-radius:10px;padding:10px 16px}
.dw ol{list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:8px;font-size:13px}.dw li{border-left:2px solid #333;padding:2px 0 2px 10px}.dw li small{color:var(--mut);display:block}
@media(max-width:600px){.fn{flex-basis:100%;margin:0}.grid.list .st{flex-basis:100%}}
.empty{color:var(--mut);padding:40px 0;text-align:center;grid-column:1/-1}.more{display:flex;gap:8px;justify-content:center;margin-top:18px}.more a{border:1px solid #333;border-radius:8px;padding:8px 14px}
</style></head><body>
<header class="top"><div class="top-in"><h1>Solid <b>CRM</b></h1>
<?php /* 29.12 owner: «всё в одном месте, и на страницу для менеджеров тоже можно перейти из CRM» */
$go = array( array( 'Финансы', home_url( '/team/money/' ), 'M12 2v20M17 6H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6' ), array( 'Витрина для менеджеров', home_url( '/en/artists-for-managers/' ), 'M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6' ), array( 'Страница «Get heard»', home_url( '/en/get-heard/' ), 'M12 3a3 3 0 0 0-3 3v6a3 3 0 0 0 6 0V6a3 3 0 0 0-3-3zM5 11a7 7 0 0 0 14 0M12 18v3' ),
	array( 'Заказы', admin_url( 'admin.php?page=wc-orders' ), 'M6 2l-2 4v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V6l-2-4zM4 6h16M16 10a4 4 0 0 1-8 0' ), array( 'Статистика сайта', admin_url( 'tools.php?page=ss-stats' ), 'M4 20V10M10 20V4M16 20v-8M22 20H2' ),
	array( 'Brevo: рассылки', 'https://app.brevo.com/', 'M4 6h16v12H4zM4 7l8 6 8-6' ),
	array( 'Страница ссылок', home_url( '/en/links/' ), 'M10 13a5 5 0 0 0 7 0l3-3a5 5 0 0 0-7-7l-1 1M14 11a5 5 0 0 0-7 0l-3 3a5 5 0 0 0 7 7l1-1' ), array( 'Таблица в админке', admin_url( 'admin.php?page=ss-crm' ), 'M3 5h18v14H3zM3 10h18M9 10v9' ) );
echo '<nav class="go">'; foreach ( $go as $x ) echo '<a href="' . esc_url( $x[1] ) . '" target="_blank" rel="noopener"><svg class="i" viewBox="0 0 24 24"><path d="' . esc_attr( $x[2] ) . '"/></svg>' . esc_html( $x[0] ) . '</a>'; echo '</nav>'; ?>
<form method="get" action="<?php echo esc_url( $base ); ?>"><?php if ( $tab ) echo '<input type="hidden" name="tab" value="' . esc_attr( $tab ) . '">'; ?>
<input type="search" name="q" placeholder="Поиск: имя, почта, ссылка…" value="<?php echo esc_attr( $g['q'] ?? '' ); ?>"><select name="st" onchange="this.form.submit()"><option value="">Все статусы</option><?php foreach ( $sts as $k => $l ) echo '<option value="' . esc_attr( $k ) . '"' . selected( $g['st'] ?? '', $k, false ) . '>' . esc_html( $l ) . '</option>'; ?></select></form>
</div></header>
<main class="wrap"><section class="kpi">
<a class="k blue<?php echo 'new' === ( $g['st'] ?? '' ) ? ' on' : ''; ?>" href="<?php echo $kl( array( 'st' => 'new' ) ); ?>"><span class="ic"><svg class="i" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg></span><span><b><?php echo (int) $c['new_24h']; ?></b><small>Новые за сутки</small></span></a>
<a class="k amb<?php echo ! empty( $g['open'] ) ? ' on' : ''; ?>" href="<?php echo $kl( array( 'open' => 1 ) ); ?>"><span class="ic"><?php echo ss_tcrm_ico( 'clock' ); ?></span><span><b><?php echo (int) $c['waiting']; ?></b><small>Ждут ответа</small></span></a>
<a class="k<?php echo $c['overdue'] ? ' red' : ''; ?><?php echo ! empty( $g['late'] ) ? ' on' : ''; ?>" href="<?php echo $kl( array( 'late' => 1 ) ); ?>"><span class="ic"><svg class="i" viewBox="0 0 24 24"><path d="M12 3l10 18H2z"/><path d="M12 10v4M12 17h.01"/></svg></span><span><b><?php echo (int) $c['overdue']; ?></b><small>Просрочены</small></span></a>
<a class="k grn<?php echo 'done' === ( $g['st'] ?? '' ) ? ' on' : ''; ?>" href="<?php echo $kl( array( 'st' => 'done' ) ); ?>"><span class="ic"><svg class="i" viewBox="0 0 24 24"><path d="M20 6L9 17l-5-5"/></svg></span><span><b><?php echo (int) $done; ?></b><small>Готово</small></span></a>
</section><?php echo function_exists( 'ss_radar_key_box' ) ? ss_radar_key_box() : ''; ?><?php if ( function_exists( 'ss_crmb_on' ) && ss_crmb_on() ) { $bn = count( ss_crmb_ids() ); echo '<div class="brv"><button type="button" class="brv-go"' . ( $bn ? '' : ' disabled' ) . '><svg class="i" viewBox="0 0 24 24"><path d="M4 6h16v12H4zM4 7l8 6 8-6"/></svg>Отправить в Brevo</button><span class="brv-m">' . (int) $bn . ' с согласием на рассылку → списки Brevo «CRM · категория»' . ( get_option( 'ss_crmb_last' ) ? ' · последний раз: ' . esc_html( (string) get_option( 'ss_crmb_last' ) ) : '' ) . '</span></div>'; } ?><nav class="tabs">
<a href="<?php echo esc_url( add_query_arg( array_diff_key( $keep, array( 'tab' => 1 ) ), $base ) ); ?>"<?php echo '' === $tab ? ' class="on"' : ''; ?>>Все<em><?php echo (int) $cnt['']; ?></em></a>
<?php foreach ( $types as $k => $l ) { if ( ! $cnt[ $k ] && in_array( $k, array( 'chat', 'other' ), true ) ) continue; echo '<a href="' . esc_url( add_query_arg( array_merge( $keep, array( 'tab' => $k ) ), $base ) ) . '"' . ( $tab === $k ? ' class="on"' : '' ) . '>' . esc_html( $l ) . '<em' . ( isset( $hot[ $k ] ) && $tab !== $k ? ' class="hot"' : '' ) . '>' . (int) $cnt[ $k ] . '</em></a>'; } ?>
</nav>
<section class="help" id="help"><div><i>1</i><p style="margin:0"><b>Нажми «Ответить сегодня»</b><span>Это все, кому сегодня нужно написать.</span></p></div><div><i>2</i><p style="margin:0"><b>Нажми на имя</b><span>Откроется карточка: контакты, заметки, история. Напиши человеку и нажми «Написал в Инсту» или «Написал на почту».</span></p></div><div><i>3</i><p style="margin:0"><b>Поставь «Связаться до» и статус</b><span>Новый → Ответили → В работе → Готово. «Мимо» — не наш клиент. На доске карточку можно просто перетащить.</span></p></div><button type="button" id="helpx" title="Скрыть подсказку">×</button></section>
<script>if(localStorage.getItem("ss_crm_help")==="0")document.getElementById("help").hidden=true;document.getElementById("helpx").onclick=function(){document.getElementById("help").hidden=true;localStorage.setItem("ss_crm_help","0")};</script>
<section class="fb" id="fb">
<div class="fv"><b>Быстро:</b><button type="button" data-v="today">Ответить сегодня</button><button type="button" data-v="week">Новые за 7 дней</button><button type="button" data-v="mail">Можно написать на почту</button><button type="button" data-v="cons">Согласны на рассылку</button><button type="button" data-v="reg">Постоянные клиенты</button><button type="button" data-v="stale">Без движения 14+ дней</button></div>
<div class="fr"><button type="button" class="fbt" id="fopen"><svg class="i" viewBox="0 0 24 24"><path d="M3 5h18l-7 8v6l-4-2v-4z"/></svg>Фильтры <em id="fcnt"></em></button>
<label class="fs">Сортировка <select id="fsort"><option value="new">Сначала новые</option><option value="old">Сначала старые</option><option value="name">По имени А→Я</option><option value="reply">По сроку ответа</option><option value="status">По статусу</option></select></label>
<span class="fvw"><button type="button" data-w="cards" class="on" title="Карточки"><svg class="i" viewBox="0 0 24 24"><path d="M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z"/></svg></button><button type="button" data-w="board" title="Доска по этапам"><svg class="i" viewBox="0 0 24 24"><path d="M4 4h4v16H4zM10 4h4v10h-4zM16 4h4v13h-4z"/></svg></button><button type="button" data-w="list" title="Список"><svg class="i" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg></button></span>
<span class="fn" id="fnum"></span><button type="button" class="frs" id="freset" hidden>Сбросить всё</button></div>
<div class="fp" id="fpanel" hidden></div>
</section>
<div class="grid">
<?php
	if ( ! $ids ) echo '<p class="empty">Здесь пока никого нет.</p>';
	$pal = array( '#F59E0B', '#60a5fa', '#a78bfa', '#34d399', '#f472b6', '#fb923c', '#22d3ee', '#facc15' );
	foreach ( $ids as $id ) {
		$v = function ( $k ) use ( $id ) { return ss_crm_get( $id, $k ); }; $st = $v( 'status' ) ?: 'new'; $type = $v( 'type' );
		$name = (string) get_post_field( 'post_title', $id ); $letter = mb_strtoupper( mb_substr( preg_replace( '~[^\p{L}\p{N}]~u', '', $name ) ?: '?', 0, 1 ) );
		$col = $pal[ abs( crc32( $name ) ) % count( $pal ) ];
		$lk = array(); $link = strtok( $v( 'link' ), ' ' );
		if ( $link && preg_match( '#^https?://#i', $link ) ) $lk[] = '<a class="pl" href="' . esc_url( $link ) . '" target="_blank" rel="noopener noreferrer">' . ss_tcrm_ico( 'play' ) . 'Слушать</a>';
		if ( preg_match( '#^https?://#i', $v( 'instagram' ) ) ) $lk[] = '<a href="' . esc_url( $v( 'instagram' ) ) . '" target="_blank" rel="noopener noreferrer" title="Instagram">' . ss_tcrm_ico( 'ig' ) . 'Instagram</a>';
		if ( preg_match( '#^https?://#i', $v( 'telegram' ) ) ) $lk[] = '<a href="' . esc_url( $v( 'telegram' ) ) . '" target="_blank" rel="noopener noreferrer" title="Telegram">' . ss_tcrm_ico( 'tg' ) . 'Telegram</a>';
		foreach ( array_slice( preg_split( '/\s+/', $v( 'socials' ) ), 0, 3 ) as $w ) if ( preg_match( '#^https?://#i', $w ) ) $lk[] = '<a href="' . esc_url( $w ) . '" target="_blank" rel="noopener noreferrer">' . ss_tcrm_ico( 'link' ) . esc_html( preg_replace( '#^https?://(www\.)?([^/]+).*#', '$2', $w ) ) . '</a>';
		if ( ( $pu = (string) get_post_meta( $id, '_crm_post', true ) ) && preg_match( '#^https?://#i', $pu ) ) array_unshift( $lk, '<a class="pl" href="' . esc_url( $pu ) . '" target="_blank" rel="noopener noreferrer">' . ss_tcrm_ico( 'link' ) . 'Открыть пост</a>' ); /* 30.12 radar */
		if ( function_exists( 'ss_crmb_open' ) && ( $bu = ss_crmb_open( $id ) ) ) $lk[] = '<a href="' . esc_url( $bu ) . '" target="_blank" rel="noopener" title="Открыть контакт в Brevo">' . ss_tcrm_ico( 'mail' ) . ( 'unsub' === get_post_meta( $id, '_crm_brevo', true ) ? 'Brevo · отписался' : 'Открыть в Brevo' ) . '</a>';
		if ( is_email( $v( 'email' ) ) ) $lk[] = '<a href="mailto:' . esc_attr( $v( 'email' ) ) . '" title="' . esc_attr( $v( 'email' ) ) . '">' . ss_tcrm_ico( 'mail' ) . 'E-mail</a>';
		$h = get_post_meta( $id, '_crm_hist', true ); $hn = is_array( $h ) ? count( $h ) : 0;
		$set = (int) get_post_meta( $id, '_crm_set', true ); $show = '';
		if ( 'dj' === $type && $set ) { $ok = (bool) get_post_meta( $set, '_ss_mgr_ok', true ); $on = $ok && 'hide' !== get_post_meta( $set, '_ss_mgr_show', true ); $rq = array_filter( (array) get_post_meta( $set, '_ss_mgr_reqs', true ) );
			$show = '<label class="sh" title="' . ( $ok ? 'Показать на /artists-for-managers/' : 'Артист не согласился на показ' ) . '"><input type="checkbox" data-set="' . $set . '"' . checked( $on, true, false ) . disabled( ! $ok, true, false ) . '> На витрине для менеджеров</label>' . ( $rq ? '<span class="mgr">' . count( $rq ) . ' запросов менеджеров</span>' : '' ); }
		$acc = (string) get_post_meta( $id, '_crm_acc', true ); /* 29.12: managers' access to /artists-for-managers/ */
		if ( $acc ) $show .= ( $show ? ' ' : '' ) . '<button type="button" class="acc' . ( 'off' === $acc ? ' off' : '' ) . '" data-acc="' . ( 'off' === $acc ? 'on' : 'off' ) . '">' . ( 'off' === $acc ? 'Access closed · open again' : 'Artists page access: open · Close access' ) . '</button>';
		$late = $v( 'reply_by' ) && $v( 'reply_by' ) < $today && in_array( $st, array( 'new', 'work' ), true );
		$days = $late ? (int) floor( ( strtotime( $today ) - strtotime( $v( 'reply_by' ) ) ) / DAY_IN_SECONDS ) : 0;
		$dt = (int) get_post_time( 'U', true, $id ); $fa = array( 'type' => $type, 'genre' => mb_strtolower( trim( $v( 'genre' ) ) ), 'geo' => trim( $v( 'geo' ) ), 'src' => ss_tcrm_src( $v( 'src' ) ), 'em' => is_email( $v( 'email' ) ) ? 1 : 0, 'ig' => $v( 'instagram' ) ? 1 : 0, 'tg' => ( $v( 'telegram' ) || preg_match( '/\+?\d{9,}/', $v( 'notes' ) ) ) ? 1 : 0, 'cs' => 'yes' === $v( 'consent' ) ? 1 : 0, 'dt' => $dt, 'rb' => $v( 'reply_by' ), 'nm' => mb_strtolower( $name ), 'late' => $late ? 1 : 0, 'grp' => (string) get_post_meta( $id, '_crm_group', true ) );
		$hh = get_post_meta( $id, '_crm_hist', true ); $hh = is_array( $hh ) ? array_slice( array_reverse( $hh ), 0, 15 ) : array();
		$fa['j'] = wp_json_encode( array( 'n' => $name, 'notes' => $v( 'notes' ), 'rb' => $v( 'reply_by' ), 'nx' => $v( 'next' ), 'em' => $v( 'email' ), 'ig' => $v( 'instagram' ), 'tg' => $v( 'telegram' ), 'lf' => $v( 'looking' ), 'bo' => $v( 'bought' ), 'geo' => $v( 'geo' ), 'ge' => $v( 'genre' ), 'src' => $v( 'src' ), 'ed' => get_edit_post_link( $id, 'raw' ), 'h' => $hh, 'post' => (string) get_post_meta( $id, '_crm_post', true ), 'rep' => function_exists( 'ss_radar_reply' ) ? ss_radar_reply( $id ) : '' ) );
		$da = ''; foreach ( $fa as $fk => $fv ) $da .= ' data-' . $fk . '="' . esc_attr( (string) $fv ) . '"';
		echo '<article class="c' . ( $late ? ' late' : '' ) . '" data-s="' . esc_attr( $st ) . '" data-id="' . (int) $id . '"' . $da . '><div class="hd"><span class="av" style="background:' . esc_attr( $col ) . '">' . esc_html( $letter ) . '</span><div class="nm"><b>' . esc_html( $name ) . ( 'yes' === $v( 'consent' ) ? ' <span title="Согласен на рассылку">✉✓</span>' : '' ) . '</b><small>' . esc_html( get_the_date( 'd M Y', $id ) ) . ( $hn > 1 ? ' · ' . $hn . ' заявок' : '' ) . ( $v( 'src' ) ? ' · ' . esc_html( $v( 'src' ) ) : '' ) . '</small></div>' . ( $late ? '<span class="badge late">Просрочено ' . max( 1, $days ) . ' дн.</span>' : ( '' === $tab ? '<span class="tp">' . esc_html( $types[ $type ] ?? $type ) . '</span>' : '' ) ) . '</div>';
		$meta = ( $v( 'genre' ) ? '<span>' . ss_tcrm_ico( 'genre' ) . esc_html( $v( 'genre' ) ) . '</span>' : '' ) . ( $v( 'geo' ) ? '<span>' . ss_tcrm_ico( 'pin' ) . esc_html( $v( 'geo' ) ) . '</span>' : '' ) . ( $v( 'bought' ) ? '<span>🛒 ' . esc_html( $v( 'bought' ) ) . '</span>' : '' );
		if ( $meta ) echo '<div class="meta">' . $meta . '</div>';
		if ( $v( 'looking' ) ) echo '<div class="lf">' . esc_html( mb_substr( $v( 'looking' ), 0, 160 ) ) . '</div>';
		if ( $lk ) echo '<div class="lk">' . implode( '', $lk ) . '</div>';
		$nx = ss_crm_next( $id ); if ( '—' !== $nx ) echo '<div class="nx">' . ss_tcrm_ico( 'next' ) . '<div><small>Что сделать</small><span>' . esc_html( ss_tcrm_ru( $nx ) ) . '</span></div></div>'; echo '<div class="st">';
		foreach ( $sts as $k => $l ) echo '<button type="button" data-s="' . esc_attr( $k ) . '"' . ( $st === $k ? ' class="on"' : '' ) . ' title="' . esc_attr( array( 'new' => 'Ещё не отвечали', 'replied' => 'Мы написали, ждём ответа', 'work' => 'Договорились, делаем', 'done' => 'Всё сделано', 'na' => 'Не наш клиент / спам' )[ $k ] ?? $l ) . '">' . esc_html( $l ) . '</button>';
		echo '</div>' . ( $show ? '<div class="ft">' . $show . '</div>' : '' ) . '<div class="ft"><span' . ( $late ? ' class="r"' : '' ) . '>' . ( $v( 'reply_by' ) ? ss_tcrm_ico( 'clock' ) . ' Ответить до ' . esc_html( $v( 'reply_by' ) ) : '' ) . '</span><a href="' . esc_url( get_edit_post_link( $id, 'raw' ) ) . '">' . ss_tcrm_ico( 'edit' ) . ' Открыть</a></div></article>';
	}
	echo '</div>';
	$pg = (int) ( $g['pg'] ?? 0 ); if ( count( $ids ) >= 100 || $pg ) echo '<div class="more">' . ( $pg ? '<a href="' . esc_url( add_query_arg( array_merge( $keep, array( 'pg' => $pg - 1 ) ), $base ) ) . '">← Назад</a>' : '' ) . ( count( $ids ) >= 100 ? '<a href="' . esc_url( add_query_arg( array_merge( $keep, array( 'pg' => $pg + 1 ) ), $base ) ) . '">Ещё 100 →</a>' : '' ) . '</div>';
	?>
</main>
<script>(function(){var N=<?php echo wp_json_encode( $nonce ); ?>,A=<?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>;
function post(d,ok,bad){var f=new FormData();for(var k in d)f.append(k,d[k]);f.append('_n',N);fetch(A,{method:'POST',credentials:'same-origin',body:f}).then(function(r){return r.json()}).then(function(j){if(j&&j.success)ok(j.data);else bad()}).catch(bad)}
function flash(c){c.classList.add('saved');setTimeout(function(){c.classList.remove('saved')},900)}
document.addEventListener('click',function(e){var b=e.target.closest('.st button');if(!b||b.classList.contains('on'))return;var c=b.closest('.c'),was=c.querySelector('.st .on');
 if(was)was.classList.remove('on');b.classList.add('on');
 post({action:'ss_crm_status',id:c.getAttribute('data-id'),status:b.getAttribute('data-s')},function(d){c.setAttribute('data-s',b.getAttribute('data-s'));var x=c.querySelector('.nx span');if(x)x.textContent=d.next_ru||d.next;flash(c)},function(){b.classList.remove('on');if(was)was.classList.add('on');alert('Не сохранилось, попробуй ещё раз')})});
var bg=document.querySelector('.brv-go');if(bg)bg.addEventListener('click',function(){var m=document.querySelector('.brv-m'),t={in:0,unsub:0,err:0};bg.disabled=true;
 (function step(off){post({action:'ss_crm_brevo',off:off},function(d){for(var k in t)t[k]+=d.n[k]||0;m.textContent='Brevo: '+d.next+' / '+d.total+' · в списках '+t.in+' · отписались '+t.unsub+(t.err?' · ошибок '+t.err:'');if(!d.done)step(d.next);else{m.textContent+=' · готово';bg.disabled=false}},function(){m.textContent='Brevo: не отправилось — попробуй ещё раз';bg.disabled=false})})(0)});
document.addEventListener('click',function(e){var b=e.target.closest('.acc');if(!b)return;var c=b.closest('.c'),to=b.getAttribute('data-acc');if(to==='off'&&!confirm('Close this manager\'s access to the artists page?'))return;
 post({action:'ss_crm_acc',id:c.getAttribute('data-id'),acc:to},function(){b.classList.toggle('off',to==='off');b.setAttribute('data-acc',to==='off'?'on':'off');b.textContent=to==='off'?'Access closed · open again':'Artists page access: open · Close access';flash(c)},function(){alert('Not saved')})});
document.addEventListener('change',function(e){var s=e.target;if(!s.matches('.sh input'))return;var c=s.closest('.c');
 post({action:'ss_crm_show',set:s.getAttribute('data-set'),on:s.checked?1:0},function(){flash(c)},function(){s.checked=!s.checked;alert('Не сохранилось, попробуй ещё раз')})});})();</script>
<script>(function(){var G=document.querySelector('.grid'),C=[].slice.call(G.querySelectorAll('.c')),P=document.getElementById('fpanel'),K='ss_crm_f2',now=Date.now()/1000,today=new Date().toISOString().slice(0,10);
var L={type:<?php echo wp_json_encode( ss_tcrm_types_ru() ); ?>,s:{new:'Новый',replied:'Ответили',work:'В работе',done:'Готово',na:'Мимо'},grp:<?php echo wp_json_encode( function_exists( 'ss_radar_groups' ) ? ss_radar_groups() : array() ); ?>,src:{radar:'Радар',site:'С сайта',gh:'Get heard',owner:'Таблица владельца',mkt:'Маркетолог',mgr:'Менеджеры',chat:'Чат',other:'Другое'}};
var S={f:{},v:'',sort:'new',w:'cards'};try{var o=JSON.parse(localStorage.getItem(K)||'{}');for(var k in o)S[k]=o[k]}catch(e){}
function vals(a){var m={};C.forEach(function(c){var x=c.dataset[a];if(x)m[x]=(m[x]||0)+1});return m}
var groups=[['s','Статус'],['type','Категория'],['genre','Жанр'],['geo','Страна / город'],['src','Откуда пришёл'],['grp','Группа'],['has','Есть контакт'],['age','Добавлен']];
function build(){var h='';groups.forEach(function(g){var m,k=g[0],opts=[];
 if(k==='has')opts=[['em','почта'],['ig','Instagram'],['tg','Telegram / телефон'],['cs','согласие на рассылку']];
 else if(k==='age')opts=[['7','за 7 дней'],['30','за 30 дней'],['90','за 90 дней']];
 else{m=vals(k);opts=Object.keys(m).sort(function(a,b){return m[b]-m[a]}).slice(0,24).map(function(x){return[x,((L[k]&&L[k][x])||x)+' · '+m[x]]})}
 if(!opts.length)return;h+='<div class="fg"><b>'+g[1]+'</b><div>'+opts.map(function(o){return'<button type="button" data-g="'+k+'" data-x="'+o[0].replace(/"/g,'&quot;')+'">'+o[1].replace(/</g,'&lt;')+'</button>'}).join('')+'</div></div>'});P.innerHTML=h}
function on(g,x){return S.f[g]&&S.f[g].indexOf(x)>-1}
function ok(c){var d=c.dataset;for(var g in S.f){var a=S.f[g];if(!a||!a.length)continue;
 if(g==='has'){if(!a.every(function(x){return d[x]==='1'}))return false}
 else if(g==='age'){if(now-(+d.dt)>(+a[a.length-1])*86400)return false}
 else if(g==='s'){if(a.indexOf(c.getAttribute('data-s'))<0)return false}
 else if(a.indexOf(d[g])<0)return false}
 var st=c.getAttribute('data-s'),v=S.v;
 if(v==='today'&&!((d.rb&&d.rb<=today&&(st==='new'||st==='work'))||st==='new'))return false;
 if(v==='week'&&now-(+d.dt)>7*86400)return false;
 if(v==='mail'&&d.em!=='1')return false;
 if(v==='cons'&&d.cs!=='1')return false;
 if(v==='reg'&&!(d.type==='client'&&st==='work'))return false;
 if(v==='stale'&&!((st==='new'||st==='replied'||st==='work')&&now-(+d.dt)>14*86400))return false;
 return true}
var ord={new:0,replied:1,work:2,done:3,na:4};
function apply(){var n=0,cnt=0;for(var g in S.f)cnt+=(S.f[g]||[]).length;
 C.forEach(function(c){var y=ok(c);c.classList.toggle('hide',!y);if(y)n++});
 var srt=C.slice().sort(function(a,b){var A=a.dataset,B=b.dataset;switch(S.sort){case'old':return A.dt-B.dt;case'name':return A.nm.localeCompare(B.nm);case'reply':return(A.rb||'9')<(B.rb||'9')?-1:1;case'status':return ord[a.getAttribute('data-s')]-ord[b.getAttribute('data-s')];default:return B.dt-A.dt}});
 srt.forEach(function(c){G.appendChild(c)});
 document.getElementById('fnum').textContent='Найдено: '+n+' из '+C.length;document.getElementById('fcnt').textContent=cnt||'';
 document.getElementById('freset').hidden=!(cnt||S.v);G.classList.toggle('list',S.w==='list');
 [].forEach.call(document.querySelectorAll('.fv button'),function(b){b.classList.toggle('on',b.dataset.v===S.v)});
 [].forEach.call(P.querySelectorAll('button'),function(b){b.classList.toggle('on',on(b.dataset.g,b.dataset.x))});
 [].forEach.call(document.querySelectorAll('.fvw button'),function(b){b.classList.toggle('on',b.dataset.w===S.w)});
 document.getElementById('fsort').value=S.sort;try{localStorage.setItem(K,JSON.stringify(S))}catch(e){}}
build();
document.getElementById('fb').addEventListener('click',function(e){var b=e.target.closest('button');if(!b)return;
 if(b.id==='fopen'){P.hidden=!P.hidden;return}
 if(b.id==='freset'){S.f={};S.v='';apply();return}
 if(b.dataset.v!==undefined){S.v=S.v===b.dataset.v?'':b.dataset.v}
 else if(b.dataset.w){S.w=b.dataset.w}
 else if(b.dataset.g){var g=b.dataset.g,x=b.dataset.x,a=S.f[g]||(S.f[g]=[]);if(g==='age'){S.f[g]=on(g,x)?[]:[x]}else{var i=a.indexOf(x);if(i>-1)a.splice(i,1);else a.push(x)}}
 apply()});
document.getElementById('fsort').addEventListener('change',function(){S.sort=this.value;apply()});
apply();})();</script>
<div class="dw" id="dw" hidden><div class="dw-in"><div class="dw-h"><b id="dwn"></b><button type="button" class="dw-x" id="dwx" aria-label="Закрыть">×</button></div>
<dl id="dwd"></dl>
<div id="dwrp" hidden><label>Готовый ответ</label><textarea id="dwrt" rows="4" readonly data-noi18n></textarea><div class="row" style="margin-top:6px"><button type="button" id="dwrc">Скопировать</button><a id="dwrl" class="sv" style="display:inline-flex;align-items:center;padding:0 12px;text-decoration:none" href="#" target="_blank" rel="noopener noreferrer">Открыть пост</a><button type="button" id="dwra">Ответил</button></div></div>
<div><label>Связаться до</label><input type="date" id="dwrb"><div class="row" style="margin-top:6px"><button type="button" data-d="0">Сегодня</button><button type="button" data-d="1">Завтра</button><button type="button" data-d="3">Через 3 дня</button><button type="button" data-d="7">Через неделю</button><button type="button" data-d="-1">Убрать</button></div></div>
<div><label>Что сделать (своё, пусто = подсказка)</label><input type="text" id="dwnx" maxlength="200"></div>
<div><label>Заметки</label><textarea id="dwno" rows="5"></textarea></div>
<div><label>Отметить в истории</label><div class="row" style="margin-top:6px"><button type="button" data-l="Написал(а) в Instagram">Написал в Инсту</button><button type="button" data-l="Написал(а) на почту">Написал на почту</button><button type="button" data-l="Созвонились">Созвонились</button><button type="button" data-l="Ответил(а) нам">Нам ответили</button></div></div>
<button type="button" class="sv" id="dwsv">Сохранить</button>
<div><label>История</label><ol id="dwh"></ol></div>
<a id="dwed" style="color:var(--mut);font-size:13px" href="#">Все поля в админке →</a></div></div>
<script>(function(){var N=<?php echo wp_json_encode( $nonce ); ?>,A=<?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>,G=document.querySelector('.grid'),D=document.getElementById('dw'),cur=null,J=null;
function $(i){return document.getElementById(i)}function esc(t){return String(t||'').replace(/[&<>"]/g,function(c){return{'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]})}
function lk(u){return /^https?:/i.test(u)?'<a href="'+esc(u)+'" target="_blank" rel="noopener noreferrer">'+esc(u.replace(/^https?:\/\/(www\.)?/,''))+'</a>':esc(u)}
function open(c){cur=c;J=JSON.parse(c.dataset.j||'{}');$('dwn').textContent=J.n||'';var r=[['Почта',J.em?'<a href="mailto:'+esc(J.em)+'">'+esc(J.em)+'</a>':''],['Instagram',J.ig?lk(J.ig):''],['Telegram',J.tg?lk(J.tg):''],['Жанр',esc(J.ge)],['Где',esc(J.geo)],['Ищет',esc(J.lf)],['Купил',esc(J.bo)],['Откуда',esc(J.src)]];
 $('dwd').innerHTML=r.filter(function(x){return x[1]}).map(function(x){return'<dt>'+x[0]+'</dt><dd>'+x[1]+'</dd>'}).join('');
 $('dwrp').hidden=!J.rep;$('dwrt').value=J.rep||'';$('dwrl').href=J.post||'#';$('dwrl').style.display=J.post?'inline-flex':'none';
 $('dwrb').value=J.rb||'';$('dwnx').value=J.nx||'';$('dwno').value=J.notes||'';$('dwed').href=J.ed||'#';
 $('dwh').innerHTML=(J.h||[]).map(function(h){return'<li><small>'+esc(h.d)+' · '+esc(h.k)+'</small>'+esc(h.t)+'</li>'}).join('')||'<li><small>Пока пусто</small></li>';D.hidden=false;document.body.style.overflow='hidden'}
function close(){D.hidden=true;document.body.style.overflow=''}
G.addEventListener('click',function(e){var t=e.target.closest('.hd .nm b, .ft a[href*="post.php"]');if(!t)return;var c=t.closest('.c');if(!c)return;e.preventDefault();open(c)});
$('dwx').onclick=close;D.addEventListener('click',function(e){if(e.target===D)close()});document.addEventListener('keydown',function(e){if(e.key==='Escape')close()});
D.addEventListener('click',function(e){var b=e.target.closest('[data-d]');if(b){var d=+b.dataset.d;if(d<0){$('dwrb').value=''}else{var x=new Date();x.setDate(x.getDate()+d);$('dwrb').value=x.toISOString().slice(0,10)}}
 b=e.target.closest('[data-l]');if(b){save(b.dataset.l)}});
function save(log){var f=new FormData();f.append('action','ss_tcrm_save');f.append('_n',N);f.append('id',cur.dataset.id);f.append('reply_by',$('dwrb').value);f.append('next',$('dwnx').value);f.append('notes',$('dwno').value);if(log)f.append('log',log);
 $('dwsv').textContent='Сохраняю…';fetch(A,{method:'POST',credentials:'same-origin',body:f}).then(function(r){return r.json()}).then(function(j){if(!j||!j.success)throw 0;J.rb=$('dwrb').value;J.nx=$('dwnx').value;J.notes=$('dwno').value;if(j.data.h)J.h=j.data.h;cur.dataset.j=JSON.stringify(J);cur.dataset.rb=J.rb;
  var x=cur.querySelector('.nx span');if(x&&j.data.next)x.textContent=j.data.next;open(cur);$('dwsv').textContent='Сохранено ✓';setTimeout(function(){$('dwsv').textContent='Сохранить'},1200)}).catch(function(){$('dwsv').textContent='Не сохранилось — ещё раз'})}
$('dwsv').onclick=function(){save('')};
/* 30.12 radar: copy the ready reply; «Ответил» = status «Ответили» + a line in the history */
$('dwrc').onclick=function(){var t=$('dwrt');t.select();try{navigator.clipboard.writeText(t.value)}catch(e){document.execCommand('copy')}this.textContent='Скопировано ✓';var b=this;setTimeout(function(){b.textContent='Скопировать'},1200)};
$('dwra').onclick=function(){var c=cur,f=new FormData();f.append('action','ss_crm_status');f.append('_n',N);f.append('id',c.dataset.id);f.append('status','replied');
 fetch(A,{method:'POST',credentials:'same-origin',body:f}).then(function(r){return r.json()}).then(function(j){if(!j||!j.success)throw 0;c.setAttribute('data-s','replied');[].forEach.call(c.querySelectorAll('.st button'),function(x){x.classList.toggle('on',x.dataset.s==='replied')});save('Ответил(а) на пост')}).catch(function(){alert('Не сохранилось, попробуй ещё раз')})};
/* board view (Pipedrive-style): columns by status, drag a card to change it */
var ST=[['new','Новые'],['replied','Ответили'],['work','В работе'],['done','Готово'],['na','Мимо']],B=null;
function board(onb){if(onb&&!B){B=document.createElement('div');B.className='board';ST.forEach(function(s){var c=document.createElement('section');c.className='col';c.dataset.s=s[0];c.innerHTML='<h3>'+s[1]+' <em>0</em></h3>';B.appendChild(c)});G.parentNode.insertBefore(B,G)}
 if(!B)return;B.hidden=!onb;G.hidden=onb;var cs=[].slice.call(document.querySelectorAll('article.c'));
 if(onb){cs.forEach(function(c){var col=B.querySelector('.col[data-s="'+c.getAttribute('data-s')+'"]')||B.lastChild;c.draggable=true;col.appendChild(c)});count()}else{cs.forEach(function(c){c.draggable=false;G.appendChild(c)})}}
function count(){[].forEach.call(B.querySelectorAll('.col'),function(c){c.querySelector('em').textContent=c.querySelectorAll('.c:not(.hide)').length})}
document.addEventListener('dragstart',function(e){var c=e.target.closest&&e.target.closest('.col .c');if(c){e.dataTransfer.setData('text',c.dataset.id)}});
document.addEventListener('dragover',function(e){var col=e.target.closest&&e.target.closest('.col');if(col){e.preventDefault();col.classList.add('over')}});
document.addEventListener('dragleave',function(e){var col=e.target.closest&&e.target.closest('.col');if(col)col.classList.remove('over')});
document.addEventListener('drop',function(e){var col=e.target.closest&&e.target.closest('.col');if(!col)return;e.preventDefault();col.classList.remove('over');var c=document.querySelector('article.c[data-id="'+e.dataTransfer.getData('text')+'"]');if(!c)return;
 var b=c.querySelector('.st button[data-s="'+col.dataset.s+'"]');col.appendChild(c);if(b&&!b.classList.contains('on'))b.click();count()});
function sync(){var on=document.querySelector('.fvw button[data-w="board"].on');board(!!on);if(B)count()}
document.getElementById('fb').addEventListener('click',function(){setTimeout(sync,0)});document.getElementById('fsort').addEventListener('change',function(){setTimeout(sync,0)});sync();
})();</script>
<?php echo function_exists( 'ss_team_i18n' ) ? ss_team_i18n() : ''; /* 30.12: RU / UA / FR / EN */ ?>
</body></html>
<?php
}

/* 29.12 owner: «допили форму входа, чтобы понятно было». Guests opening /team/crm/ land on our normal sign-in (/en/my-account/?ss_next=crm):
 * a clear line on top, and after signing in an admin goes straight to the CRM. Others sign in as usual. */
function ss_tcrm_next() { return isset( $_GET['ss_next'] ) && 'crm' === $_GET['ss_next']; }
add_filter( 'woocommerce_login_redirect', function ( $to, $user ) {
	if ( ss_tcrm_next() && $user && ( user_can( $user, 'manage_options' ) || user_can( $user, 'manage_woocommerce' ) ) ) return home_url( '/team/crm/' );
	return $to;
}, 99, 2 );
add_action( 'template_redirect', function () {
	if ( ! ss_tcrm_next() || ! function_exists( 'is_account_page' ) || ! is_account_page() ) return;
	if ( ! defined( 'DONOTCACHEPAGE' ) ) define( 'DONOTCACHEPAGE', true );
	if ( is_user_logged_in() && ss_crm_admin() ) { wp_safe_redirect( home_url( '/team/crm/' ) ); exit; }
} );
add_action( 'woocommerce_before_customer_login_form', function () {
	if ( ! ss_tcrm_next() ) return;
	echo '<div style="display:flex;align-items:center;gap:12px;margin:0 0 18px;padding:14px 16px;border-radius:14px;background:rgba(245,158,11,.10);border:1px solid rgba(245,158,11,.45);color:inherit">'
		. '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="#F59E0B" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="flex:none"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>'
		. '<div><b style="display:block;font-size:16px">Solid CRM — team only</b><span style="opacity:.8;font-size:14px">Sign in with your admin account below. The CRM opens right after.</span></div></div>';
} );

/* 29.12 owner: «ничего не понятно» — the CRM page speaks Russian to the owner (data stays as entered) */
function ss_tcrm_types_ru() {
	return array( 'dj' => 'Диджеи (Get Heard)', 'feedback' => 'Разбор трека', 'demo' => 'Демо', 'custom' => 'Заказ продакшна', 'client' => 'Клиенты', 'potential' => 'Потенциальные', 'label' => 'Лейблы', 'promo' => 'Промо-агентства', 'venue' => 'Клубы и фестивали', 'chat' => 'Чат', 'other' => 'Другое' );
}
function ss_tcrm_ru( $t ) {
	static $m = array(
		'Reply with template Г (get-heard-replies) + offer set mastering, discount for new clients' => 'Ответить шаблоном Г + предложить мастеринг сета, скидка новым',
		'Wait for «yes»; then decide: showcase for managers' => 'Ждать «да»; потом решить: на витрину для менеджеров',
		'Show to managers / follow up' => 'Показать менеджерам / напомнить',
		'Send the review + counter-offer: mixing / mastering' => 'Отправить разбор + предложить сведение / мастеринг',
		'Follow up in 5 days with the offer' => 'Через 5 дней напомнить о предложении',
		'Finish the review' => 'Доделать разбор',
		'Listen; reply with notes + offer (mix / master / release)' => 'Послушать; ответить с замечаниями + предложение',
		'Follow up' => 'Напомнить о себе',
		'Reply with price and terms (50 % to start)' => 'Ответить: цена и условия (50 % вперёд)',
		'Follow up on the quote' => 'Напомнить про расчёт цены',
		'Do the work; deadline' => 'Сделать работу; срок',
		'Thank; offer the next service / new templates' => 'Поблагодарить; предложить следующую услугу / новые шаблоны',
		'Deliver the order' => 'Сдать заказ',
		'First contact: short personal message + relevant offer' => 'Первый контакт: короткое личное сообщение + предложение',
		'Prepare an offer' => 'Подготовить предложение',
		'Pitch our tracks / templates' => 'Предложить наши треки / шаблоны',
		'Follow up in a week' => 'Напомнить через неделю',
		'Send the demo pack' => 'Отправить демо-пак',
		'Offer cooperation (partner / cross-promo)' => 'Предложить сотрудничество (партнёрство / взаимный промо)',
		'Agree terms' => 'Согласовать условия',
		'Answer the manager; connect with the artist (through us)' => 'Ответить менеджеру; связать с артистом (через нас)',
		'Confirm date / fee' => 'Подтвердить дату / гонорар',
		'Booking in progress' => 'Идёт букинг',
		'Answer the question; suggest the matching product / service' => 'Ответить; предложить подходящий товар / услугу',
		'Answer' => 'Ответить', 'Reply' => 'Ответить',
	);
	return $m[ $t ] ?? $t;
}

/* 29.12: close / reopen a manager's access to /artists-for-managers/ (the cookie and the e-mailed link stop working at once) */
add_action( 'wp_ajax_ss_crm_acc', function () {
	if ( ! function_exists( 'ss_crm_admin' ) || ! ss_crm_admin() || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_n'] ?? '' ) ), 'ss_crm_ajax' ) ) wp_send_json_error( null, 403 );
	$id = absint( $_POST['id'] ?? 0 ); $to = 'off' === ( $_POST['acc'] ?? '' ) ? 'off' : 'on';
	if ( 'ss_contact' !== get_post_type( $id ) || ! get_post_meta( $id, '_crm_acc_tok', true ) ) wp_send_json_error( null, 400 );
	update_post_meta( $id, '_crm_acc', $to ); if ( function_exists( 'ss_crm_log' ) ) ss_crm_log( $id, 'artists page access: ' . $to );
	wp_send_json_success( array( 'acc' => $to ) );
} );

/* 29.12: where a contact came from, in a few plain groups for the filter */
function ss_tcrm_src( $s ) {
	$s = mb_strtolower( (string) $s );
	if ( '' === $s ) return 'other';
	if ( 0 === strpos( $s, 'radar' ) ) return 'radar'; /* 30.12 lead radar */
	if ( false !== strpos( $s, 'owner' ) ) return 'owner';
	if ( false !== strpos( $s, 'marketer' ) ) return 'mkt';
	if ( false !== strpos( $s, 'manager' ) ) return 'mgr';
	if ( false !== strpos( $s, 'get-heard' ) || false !== strpos( $s, 'get heard' ) ) return 'gh';
	if ( false !== strpos( $s, 'chat' ) ) return 'chat';
	if ( false !== strpos( $s, '/' ) ) return 'site';
	return 'other';
}

/* 29.12: the contact panel saves «contact by», own next step, notes, and a quick history line (admin only) */
add_action( 'wp_ajax_ss_tcrm_save', function () {
	if ( ! function_exists( 'ss_crm_admin' ) || ! ss_crm_admin() || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_n'] ?? '' ) ), 'ss_crm_ajax' ) ) wp_send_json_error( null, 403 );
	$id = absint( $_POST['id'] ?? 0 ); if ( 'ss_contact' !== get_post_type( $id ) ) wp_send_json_error( null, 400 );
	$rb = sanitize_text_field( wp_unslash( $_POST['reply_by'] ?? '' ) ); if ( '' !== $rb && ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $rb ) ) $rb = '';
	ss_crm_set( $id, 'reply_by', $rb );
	ss_crm_set( $id, 'next', mb_substr( sanitize_text_field( wp_unslash( $_POST['next'] ?? '' ) ), 0, 200 ) );
	ss_crm_set( $id, 'notes', sanitize_textarea_field( wp_unslash( $_POST['notes'] ?? '' ) ) );
	$log = mb_substr( sanitize_text_field( wp_unslash( $_POST['log'] ?? '' ) ), 0, 120 );
	if ( '' !== $log && function_exists( 'ss_crm_hist' ) ) ss_crm_hist( $id, 'Note', $log );
	if ( function_exists( 'ss_crm_index' ) ) ss_crm_index( $id );
	$h = get_post_meta( $id, '_crm_hist', true ); $h = is_array( $h ) ? array_slice( array_reverse( $h ), 0, 15 ) : array();
	$nx = ss_crm_next( $id );
	wp_send_json_success( array( 'h' => $h, 'next' => '—' === $nx ? '' : ss_tcrm_ru( $nx ) ) );
} );

/* 30.12 owner: «CRM в кабинете, но кнопка видна только команде» — a «CRM» item in My account for admins and shop managers only */
add_filter( 'woocommerce_account_menu_items', function ( $items ) {
	if ( ! function_exists( 'ss_crm_admin' ) || ! ss_crm_admin() || get_option( 'ss_crm_off' ) ) return $items;
	$out = array();
	foreach ( $items as $k => $v ) { if ( 'customer-logout' === $k ) $out['ss-crm'] = 'CRM'; $out[ $k ] = $v; }
	if ( ! isset( $out['ss-crm'] ) ) $out['ss-crm'] = 'CRM';
	return $out;
}, 99 );
add_filter( 'woocommerce_get_endpoint_url', function ( $url, $endpoint ) {
	return 'ss-crm' === $endpoint ? home_url( '/team/crm/' ) : $url;
}, 10, 2 );

/* 30.12 owner: simple links — solid-sound.net/crm → the CRM, solid-sound.net/dj-list → the managers showcase (keeps ?m=name) */
add_action( 'init', function () {
	if ( is_admin() || wp_doing_ajax() ) return;
	$p = trim( (string) wp_parse_url( (string) ( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_PATH ), '/' );
	$to = array( 'crm' => '/team/crm/', 'dj-list' => '/en/artists-for-managers/', 'djlist' => '/en/artists-for-managers/', 'money' => '/team/money/' );
	foreach ( $to as $k => $v ) $to[ 'en/' . $k ] = $v; /* owner: «/en/ как везде» — solid-sound.net/en/crm, /en/dj-list */
	foreach ( array( 'fr', 'ua' ) as $lg ) { /* 30.12 owner: /fr/dj-list, /ua/dj-list → the showcase in that language; /fr/crm, /ua/crm → the CRM in that language */
		$to[ $lg . '/dj-list' ] = $to[ $lg . '/djlist' ] = '/' . $lg . '/artists-for-managers/';
		foreach ( array( 'crm', 'money' ) as $k ) $to[ $lg . '/' . $k ] = '/team/' . $k . '/';
	}
	if ( ! isset( $to[ $p ] ) ) return;
	if ( preg_match( '#^(fr|ua)/(crm|money)$#', $p, $lm ) ) setcookie( 'ss_team_lang', $lm[1], array( 'expires' => time() + YEAR_IN_SECONDS, 'path' => '/', 'secure' => is_ssl(), 'samesite' => 'Lax' ) );
	$q = (string) wp_parse_url( (string) ( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_QUERY );
	wp_safe_redirect( home_url( $to[ $p ] ) . ( $q ? '?' . $q : '' ), 302 ); exit;
}, 1 );
