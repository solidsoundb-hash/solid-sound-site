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
	$keep = array_filter( array_intersect_key( $g, array_flip( array( 'tab', 'st', 'q' ) ) ) );
	$c = ss_crm_counts(); $types = ss_crm_types(); $sts = ss_crm_statuses();
	$cnt = array( '' => count( get_posts( ss_crm_query( array(), true ) ) ) );
	foreach ( $types as $k => $l ) $cnt[ $k ] = count( get_posts( ss_crm_query( array( 'tab' => $k ), true ) ) );
	$ids = get_posts( array_merge( ss_crm_query( array_merge( $g, array( 'tab' => $tab ) ) ), array( 'fields' => 'ids' ) ) );
	$today = gmdate( 'Y-m-d' ); $nonce = wp_create_nonce( 'ss_crm_ajax' );
	status_header( 200 ); header( 'Content-Type: text/html; charset=utf-8' );
	?><!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>Solid CRM</title>
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Jura:wght@400;600&family=Sora:wght@600;700&display=swap">
<style>
:root{--bg:#0b0b0b;--card:#141414;--line:#262626;--tx:#F4EFE8;--mut:#a8a29b;--acc:#E09900;--cta:#F59E0B}
*{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--tx);font:15px/1.45 Jura,Roboto,sans-serif}
a{color:inherit;text-decoration:none}.i{width:16px;height:16px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round;flex:none;vertical-align:-3px}
.top{position:sticky;top:0;z-index:5;background:rgba(11,11,11,.94);border-bottom:1px solid var(--line);padding:12px 20px}
.top-in{max-width:1280px;margin:0 auto;display:flex;flex-wrap:wrap;gap:10px 18px;align-items:center}
h1{font:700 20px/1 Sora,sans-serif;margin:0;letter-spacing:-.3px}h1 b{color:var(--acc)}
.sum{color:var(--mut);font-size:13px;display:flex;gap:14px;flex-wrap:wrap}.sum b{color:var(--tx)}.sum .late b{color:#ef4444}
.top form{margin-left:auto;display:flex;gap:6px;align-items:center;flex:1 1 260px;max-width:420px}
.top input,.top select{background:#0f0f0f;border:1px solid #333;border-radius:8px;color:var(--tx);padding:8px 10px;font:14px Jura,sans-serif;min-width:0}
.top input{flex:1}.top input:focus,.top select:focus{outline:none;border-color:var(--acc)}
.adm{color:var(--mut);font-size:12.5px}
.wrap{max-width:1280px;margin:0 auto;padding:16px 20px 60px}
.tabs{display:flex;gap:8px;overflow-x:auto;padding:2px 0 12px;scrollbar-width:none}.tabs::-webkit-scrollbar{display:none}
.tabs a{flex:none;border:1px solid var(--line);background:var(--card);border-radius:12px;padding:8px 12px;font-size:13px;color:var(--mut);display:flex;gap:8px;align-items:center}
.tabs a b{font:700 16px/1 Sora,sans-serif;color:var(--tx)}.tabs a.on{border-color:var(--acc);color:var(--tx);background:#1d1606}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(330px,1fr));gap:12px}
.c{background:var(--card);border:1px solid var(--line);border-radius:14px;padding:14px;display:flex;flex-direction:column;gap:9px;transition:border-color .2s}
.c.saved{border-color:#22c55e}.hd{display:flex;gap:10px;align-items:center}
.av{width:40px;height:40px;border-radius:50%;display:grid;place-items:center;font:700 17px Sora,sans-serif;color:#000;flex:none}
.nm{min-width:0;flex:1}.nm b{display:block;font:600 15.5px/1.25 Sora,sans-serif;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.nm small{color:var(--mut);font-size:12px}.tp{font-size:11px;border:1px solid #333;border-radius:999px;padding:2px 8px;color:var(--mut);white-space:nowrap}
.meta{display:flex;flex-wrap:wrap;gap:6px 14px;color:var(--mut);font-size:13px}.meta span{display:flex;gap:5px;align-items:center}
.lk{display:flex;flex-wrap:wrap;gap:6px}.lk a{display:flex;gap:6px;align-items:center;border:1px solid #333;border-radius:8px;padding:5px 9px;font-size:13px}
.lk a:hover{border-color:var(--acc)}.lk a.pl{background:var(--cta);border-color:var(--cta);color:#000;font-weight:600}
.lf{font-size:13px;color:#cfc9c2}.nx{font-size:13px;display:flex;gap:6px;color:var(--acc)}.nx .i{margin-top:2px}
.st{display:flex;flex-wrap:wrap;gap:5px}.st button{font:12.5px Jura,sans-serif;border:1px solid #333;background:#0f0f0f;color:var(--mut);border-radius:999px;padding:5px 10px;cursor:pointer;min-height:30px}
.st button.on[data-s=new]{background:#1e3a8a;border-color:#3b82f6;color:#fff}.st button.on[data-s=replied]{background:#3b2a05;border-color:var(--acc);color:#fff}
.st button.on[data-s=work]{background:#4c1d95;border-color:#8b5cf6;color:#fff}.st button.on[data-s=done]{background:#14532d;border-color:#22c55e;color:#fff}.st button.on[data-s=na]{background:#262626;border-color:#525252;color:#d4d4d4}
.ft{display:flex;justify-content:space-between;align-items:center;gap:8px;font-size:12px;color:var(--mut)}.late{color:#ef4444;font-weight:600}
.sh{display:flex;gap:6px;align-items:center;font-size:12.5px;color:var(--tx)}.sh input{accent-color:var(--acc);width:17px;height:17px}.mgr{color:#a78bfa}
.empty{color:var(--mut);padding:40px 0;text-align:center}.more{display:flex;gap:8px;justify-content:center;margin-top:18px}.more a{border:1px solid #333;border-radius:8px;padding:8px 14px}
@media(max-width:600px){.top{padding:10px 12px}.top form{order:3}.adm{margin-left:auto}.wrap{padding:12px 12px 40px}.grid{grid-template-columns:1fr;gap:10px}.top form{max-width:none;flex-basis:100%}.sum{font-size:12px;gap:10px}h1{font-size:18px}}
</style></head><body>
<header class="top"><div class="top-in"><h1>Solid <b>CRM</b></h1>
<div class="sum"><span>New 24 h <b><?php echo (int) $c['new_24h']; ?></b></span><span>Waiting <b><?php echo (int) $c['waiting']; ?></b></span><span class="late">Overdue <b><?php echo (int) $c['overdue']; ?></b></span></div>
<form method="get" action="<?php echo esc_url( $base ); ?>"><?php if ( $tab ) echo '<input type="hidden" name="tab" value="' . esc_attr( $tab ) . '">'; ?>
<input type="search" name="q" placeholder="Search name, e-mail, link…" value="<?php echo esc_attr( $g['q'] ?? '' ); ?>"><select name="st" onchange="this.form.submit()"><option value="">All statuses</option><?php foreach ( $sts as $k => $l ) echo '<option value="' . esc_attr( $k ) . '"' . selected( $g['st'] ?? '', $k, false ) . '>' . esc_html( $l ) . '</option>'; ?></select></form>
<a class="adm" href="<?php echo esc_url( admin_url( 'admin.php?page=ss-crm' ) ); ?>">Admin table →</a></div></header>
<main class="wrap"><nav class="tabs">
<a href="<?php echo esc_url( add_query_arg( array_diff_key( $keep, array( 'tab' => 1 ) ), $base ) ); ?>"<?php echo '' === $tab ? ' class="on"' : ''; ?>><b><?php echo (int) $cnt['']; ?></b>All</a>
<?php foreach ( $types as $k => $l ) { if ( ! $cnt[ $k ] && in_array( $k, array( 'chat', 'other' ), true ) ) continue; echo '<a href="' . esc_url( add_query_arg( array_merge( $keep, array( 'tab' => $k ) ), $base ) ) . '"' . ( $tab === $k ? ' class="on"' : '' ) . '><b>' . (int) $cnt[ $k ] . '</b>' . esc_html( $l ) . '</a>'; } ?>
</nav><div class="grid">
<?php
	if ( ! $ids ) echo '<p class="empty">No contacts here yet.</p>';
	$pal = array( '#F59E0B', '#60a5fa', '#a78bfa', '#34d399', '#f472b6', '#fb923c', '#22d3ee', '#facc15' );
	foreach ( $ids as $id ) {
		$v = function ( $k ) use ( $id ) { return ss_crm_get( $id, $k ); }; $st = $v( 'status' ) ?: 'new'; $type = $v( 'type' );
		$name = get_the_title( $id ); $letter = mb_strtoupper( mb_substr( preg_replace( '~[^\p{L}\p{N}]~u', '', $name ) ?: '?', 0, 1 ) );
		$col = $pal[ abs( crc32( $name ) ) % count( $pal ) ];
		$lk = array(); $link = strtok( $v( 'link' ), ' ' );
		if ( $link && preg_match( '#^https?://#i', $link ) ) $lk[] = '<a class="pl" href="' . esc_url( $link ) . '" target="_blank" rel="noopener noreferrer">' . ss_tcrm_ico( 'play' ) . 'Listen</a>';
		if ( preg_match( '#^https?://#i', $v( 'instagram' ) ) ) $lk[] = '<a href="' . esc_url( $v( 'instagram' ) ) . '" target="_blank" rel="noopener noreferrer" title="Instagram">' . ss_tcrm_ico( 'ig' ) . 'Instagram</a>';
		if ( preg_match( '#^https?://#i', $v( 'telegram' ) ) ) $lk[] = '<a href="' . esc_url( $v( 'telegram' ) ) . '" target="_blank" rel="noopener noreferrer" title="Telegram">' . ss_tcrm_ico( 'tg' ) . 'Telegram</a>';
		foreach ( array_slice( preg_split( '/\s+/', $v( 'socials' ) ), 0, 3 ) as $w ) if ( preg_match( '#^https?://#i', $w ) ) $lk[] = '<a href="' . esc_url( $w ) . '" target="_blank" rel="noopener noreferrer">' . ss_tcrm_ico( 'link' ) . esc_html( preg_replace( '#^https?://(www\.)?([^/]+).*#', '$2', $w ) ) . '</a>';
		if ( is_email( $v( 'email' ) ) ) $lk[] = '<a href="mailto:' . esc_attr( $v( 'email' ) ) . '" title="' . esc_attr( $v( 'email' ) ) . '">' . ss_tcrm_ico( 'mail' ) . 'E-mail</a>';
		$h = get_post_meta( $id, '_crm_hist', true ); $hn = is_array( $h ) ? count( $h ) : 0;
		$set = (int) get_post_meta( $id, '_crm_set', true ); $show = '';
		if ( 'dj' === $type && $set ) { $ok = (bool) get_post_meta( $set, '_ss_mgr_ok', true ); $on = (bool) get_post_meta( $set, '_ss_mgr_show', true ); $rq = array_filter( (array) get_post_meta( $set, '_ss_mgr_reqs', true ) );
			$show = '<label class="sh" title="' . ( $ok ? 'Show on /artists-for-managers/' : 'The artist did not agree to be shown' ) . '"><input type="checkbox" data-set="' . $set . '"' . checked( $on, true, false ) . disabled( ! $ok, true, false ) . '> Showcase for managers</label>' . ( $rq ? '<span class="mgr">' . count( $rq ) . ' manager req.</span>' : '' ); }
		$late = $v( 'reply_by' ) && $v( 'reply_by' ) < $today && in_array( $st, array( 'new', 'work' ), true );
		echo '<article class="c" data-id="' . (int) $id . '"><div class="hd"><span class="av" style="background:' . esc_attr( $col ) . '">' . esc_html( $letter ) . '</span><div class="nm"><b>' . esc_html( $name ) . ( 'yes' === $v( 'consent' ) ? ' <span title="Newsletter consent">✉✓</span>' : '' ) . '</b><small>' . esc_html( get_the_date( 'd M Y', $id ) ) . ( $hn > 1 ? ' · ' . $hn . ' requests' : '' ) . ( $v( 'src' ) ? ' · ' . esc_html( $v( 'src' ) ) : '' ) . '</small></div>' . ( '' === $tab ? '<span class="tp">' . esc_html( $types[ $type ] ?? $type ) . '</span>' : '' ) . '</div>';
		$meta = ( $v( 'genre' ) ? '<span>' . ss_tcrm_ico( 'genre' ) . esc_html( $v( 'genre' ) ) . '</span>' : '' ) . ( $v( 'geo' ) ? '<span>' . ss_tcrm_ico( 'pin' ) . esc_html( $v( 'geo' ) ) . '</span>' : '' ) . ( $v( 'bought' ) ? '<span>🛒 ' . esc_html( $v( 'bought' ) ) . '</span>' : '' );
		if ( $meta ) echo '<div class="meta">' . $meta . '</div>';
		if ( $v( 'looking' ) ) echo '<div class="lf">' . esc_html( mb_substr( $v( 'looking' ), 0, 160 ) ) . '</div>';
		if ( $lk ) echo '<div class="lk">' . implode( '', $lk ) . '</div>';
		echo '<div class="nx">' . ss_tcrm_ico( 'next' ) . '<span>' . esc_html( ss_crm_next( $id ) ) . '</span></div><div class="st">';
		foreach ( $sts as $k => $l ) echo '<button type="button" data-s="' . esc_attr( $k ) . '"' . ( $st === $k ? ' class="on"' : '' ) . '>' . esc_html( $l ) . '</button>';
		echo '</div>' . ( $show ? '<div class="ft">' . $show . '</div>' : '' ) . '<div class="ft"><span' . ( $late ? ' class="late"' : '' ) . '>' . ( $v( 'reply_by' ) ? ss_tcrm_ico( 'clock' ) . ' Reply by ' . esc_html( $v( 'reply_by' ) ) : '' ) . '</span><a href="' . esc_url( get_edit_post_link( $id, 'raw' ) ) . '">' . ss_tcrm_ico( 'edit' ) . ' Edit</a></div></article>';
	}
	echo '</div>';
	$pg = (int) ( $g['pg'] ?? 0 ); if ( count( $ids ) >= 100 || $pg ) echo '<div class="more">' . ( $pg ? '<a href="' . esc_url( add_query_arg( array_merge( $keep, array( 'pg' => $pg - 1 ) ), $base ) ) . '">← Previous</a>' : '' ) . ( count( $ids ) >= 100 ? '<a href="' . esc_url( add_query_arg( array_merge( $keep, array( 'pg' => $pg + 1 ) ), $base ) ) . '">Next 100 →</a>' : '' ) . '</div>';
	?>
</main>
<script>(function(){var N=<?php echo wp_json_encode( $nonce ); ?>,A=<?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>;
function post(d,ok,bad){var f=new FormData();for(var k in d)f.append(k,d[k]);f.append('_n',N);fetch(A,{method:'POST',credentials:'same-origin',body:f}).then(function(r){return r.json()}).then(function(j){if(j&&j.success)ok(j.data);else bad()}).catch(bad)}
function flash(c){c.classList.add('saved');setTimeout(function(){c.classList.remove('saved')},900)}
document.addEventListener('click',function(e){var b=e.target.closest('.st button');if(!b||b.classList.contains('on'))return;var c=b.closest('.c'),was=c.querySelector('.st .on');
 if(was)was.classList.remove('on');b.classList.add('on');
 post({action:'ss_crm_status',id:c.getAttribute('data-id'),status:b.getAttribute('data-s')},function(d){c.querySelector('.nx span').textContent=d.next;flash(c)},function(){b.classList.remove('on');if(was)was.classList.add('on');alert('Not saved')})});
document.addEventListener('change',function(e){var s=e.target;if(!s.matches('.sh input'))return;var c=s.closest('.c');
 post({action:'ss_crm_show',set:s.getAttribute('data-set'),on:s.checked?1:0},function(){flash(c)},function(){s.checked=!s.checked;alert('Not saved')})});})();</script>
</body></html>
<?php
}
