<?php
/**
 * Add Product: «Track check» — is the demo well mixed and mastered (owner 09.12.2026: «анализатор, хорошо ли сведён и сделан
 * трек или плохо, например АЧХ, клиппинг и т.д.»).
 * Runs in the browser on the audio the creator just dropped (decoded once by key-detect.php, shared with the «ss:audio» event),
 * with our SS Audio (src/audio/ss-audio.js → SSAudio.quality). 0 requests to the server. Traffic lights 🟢🟡🔴 + one line «what to do»,
 * a 0–100 score and the 3 main tips. A hint, not a ban: only real clipping asks once before sending.
 * The score goes with the form (hidden ss_qa) and is kept in the product meta ss_qa_score / ss_qa for the authors manager.
 * html.ss-lite (weak phones): no true-peak oversampling, fewer spectrum frames. Off: option ss_track_check_off.
 * Customer-facing texts in English.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'save_post_product', function ( $pid ) {
	if ( wp_is_post_revision( $pid ) || empty( $_POST['ss_qa'] ) || ! current_user_can( 'edit_post', $pid ) ) return;
	$q = json_decode( wp_unslash( (string) $_POST['ss_qa'] ), true );
	if ( ! is_array( $q ) || ! isset( $q['score'] ) ) return;
	$keep = array( 'score' => max( 0, min( 100, (int) $q['score'] ) ), 'at' => time() );
	foreach ( array( 'lufs', 'tp', 'plr', 'corr', 'dur', 'kbps', 'clips', 'sr', 'bits' ) as $k ) if ( isset( $q[ $k ] ) && is_numeric( $q[ $k ] ) ) $keep[ $k ] = round( (float) $q[ $k ], 1 );
	if ( isset( $q['items'] ) && is_array( $q['items'] ) ) foreach ( array_slice( $q['items'], 0, 12 ) as $it ) {
		if ( is_array( $it ) && isset( $it['l'], $it['t'] ) ) $keep['items'][] = array( 'l' => substr( sanitize_key( $it['l'] ), 0, 6 ), 't' => sanitize_text_field( substr( (string) $it['t'], 0, 160 ) ) );
	}
	update_post_meta( $pid, 'ss_qa_score', $keep['score'] );
	update_post_meta( $pid, 'ss_qa', $keep );
}, 20 );

/* ---------- 10.12.2026 QA gate — the FIRST FILTER (owner: «отсеять полный шлак … если алгоритм сомневается — сразу присылает мне») ----------
   Three outcomes from the browser measurements sent with the form (ss_qa), thresholds in ONE option ss_qa_thresholds:
   🟥 reject — obvious junk: the product is not created, the creator sees why and «fix and send again» (no «send anyway»);
   🟩 ok     — score ≥ ok and no 🔴: the usual way (review, or trusted creator);
   🟨 doubt  — everything between, or the analyser could not measure: goes to review even for a trusted creator, and the owner
               gets the Telegram card at once marked «🤖 алгоритм сомневается» with the score and 3 main points.
   Every decision: product meta _ss_qa_verdict + one line in uploads/ss-logs/qa-gate.log (to improve the algorithm on real cases). */
function ss_qa_thr() {
	$d = array( 'reject_score' => 35, 'ok_score' => 70, 'min_len' => 20, 'min_kbps' => 96, 'silent_lufs' => -45, 'clip_per_min' => 60 );
	$o = get_option( 'ss_qa_thresholds' );
	return is_array( $o ) ? array_merge( $d, array_intersect_key( array_map( 'floatval', $o ), $d ) ) : $d;
}
function ss_qa_in() {
	if ( empty( $_POST['ss_qa'] ) ) return null;
	$q = json_decode( wp_unslash( (string) $_POST['ss_qa'] ), true );
	return is_array( $q ) ? $q : null;
}
/* → array( verdict, reasons[] ) */
function ss_qa_verdict( $q ) {
	$t = ss_qa_thr();
	if ( ! $q || ! empty( $q['err'] ) || ! isset( $q['score'] ) ) return array( 'doubt', array( 'The analyser could not measure the demo' ) );
	$r = array(); $n = function ( $k ) use ( $q ) { return isset( $q[ $k ] ) && is_numeric( $q[ $k ] ) ? (float) $q[ $k ] : null; };
	$lufs = $n( 'lufs' ); $dur = $n( 'dur' ); $kbps = $n( 'kbps' ); $clips = $n( 'clips' ); $lossy = ! empty( $q['lossy'] );
	if ( null !== $lufs && $lufs <= $t['silent_lufs'] ) $r[] = 'The demo is silent or almost silent (' . $lufs . ' LUFS).';
	if ( null !== $dur && $dur < $t['min_len'] ) $r[] = 'The demo is too short (' . round( $dur ) . ' s) — at least ' . (int) $t['min_len'] . ' s.';
	if ( $lossy && $kbps && $kbps < $t['min_kbps'] ) $r[] = 'The MP3 quality is too low (~' . (int) $kbps . ' kbps) — export 320 kbps MP3 or WAV.';
	if ( ! $lossy && $clips && $dur && $clips / max( 1, $dur / 60 ) >= $t['clip_per_min'] ) $r[] = 'The audio is clipped all the way through (' . (int) $clips . ' clipped places) — lower the master until it stops.';
	if ( (float) $q['score'] < $t['reject_score'] ) $r[] = 'The mix check score is ' . (int) $q['score'] . '/100 — see the tips under your audio.';
	if ( $r ) return array( 'reject', $r );
	$red = false; foreach ( (array) ( $q['items'] ?? array() ) as $it ) if ( is_array( $it ) && 'red' === ( $it['l'] ?? '' ) ) $red = true;
	if ( (float) $q['score'] >= $t['ok_score'] && ! $red ) return array( 'ok', array() );
	return array( 'doubt', array( 'Score ' . (int) $q['score'] . '/100' . ( $red ? ', has 🔴' : '' ) ) );
}
function ss_qa_log( $line ) {
	$u = wp_upload_dir(); $d = trailingslashit( $u['basedir'] ) . 'ss-logs';
	if ( ! is_dir( $d ) ) { wp_mkdir_p( $d ); @file_put_contents( $d . '/.htaccess', "Require all denied\nDeny from all\n" ); }
	@file_put_contents( $d . '/qa-gate.log', gmdate( 'Y-m-d H:i:s' ) . "\t" . $line . "\n", FILE_APPEND | LOCK_EX );
}
/* 16.12 the reject page in the creator's language (the form posts to admin-post.php, so the language comes from the page it was
   sent from: /ua/store-manager/…). Reasons with numbers are matched to whole-sentence templates, then the numbers go back in.
   The log and Telegram keep the English text. Returns escaped HTML. */
function ss_qa_tr( $en ) {
	static $d = null;
	if ( null === $d ) { $l = preg_match( '#^https?://[^/]+/(ua|de|fr|es)/#', (string) wp_get_referer(), $m ) ? $m[1] : ''; $d = ( $l && function_exists( 'ss_vp_dict' ) ) ? ss_vp_dict( $l ) : array(); }
	$T = array(
		'#^The demo is silent or almost silent \((-?[\d.]+) LUFS\)\.$#' => 'The demo is silent or almost silent ({n} LUFS).',
		'#^The demo is too short \((\d+) s\) — at least (\d+) s\.$#' => 'The demo is too short ({n} s) — at least {m} s.',
		'#^The MP3 quality is too low \(~(\d+) kbps\) — export 320 kbps MP3 or WAV\.$#' => 'The MP3 quality is too low (~{n} kbps) — export 320 kbps MP3 or WAV.',
		'#^The audio is clipped all the way through \((\d+) clipped places\) — lower the master until it stops\.$#' => 'The audio is clipped all the way through ({n} clipped places) — lower the master until it stops.',
		'#^The mix check score is (\d+)/100 — see the tips under your audio\.$#' => 'The mix check score is {n}/100 — see the tips under your audio.',
	);
	foreach ( $T as $re => $tpl ) if ( preg_match( $re, $en, $m ) ) {
		$t = isset( $d[ $tpl ] ) && is_string( $d[ $tpl ] ) ? $d[ $tpl ] : $tpl;
		return esc_html( strtr( $t, array( '{n}' => $m[1], '{m}' => $m[2] ?? '' ) ) );
	}
	return esc_html( isset( $d[ $en ] ) && is_string( $d[ $en ] ) ? $d[ $en ] : $en );
}
/* before the product is created (custom.php creates it at priority 10; creators.php checks at 0) */
add_action( 'admin_post_solid_sound_add_product', function () {
	if ( get_option( 'ss_qa_gate_off' ) || ! is_user_logged_in() || ( function_exists( 'ss_is_staff' ) && ss_is_staff() ) ) return; /* 15.12: vendors have manage_woocommerce */
	$q = ss_qa_in(); list( $v, $why ) = ss_qa_verdict( $q );
	$GLOBALS['ss_qa_gate'] = array( 'v' => $v, 'why' => $why, 'q' => $q );
	$uid = get_current_user_id(); $title = isset( $_POST['product_name'] ) ? sanitize_text_field( wp_unslash( $_POST['product_name'] ) ) : '';
	if ( 'reject' !== $v ) { set_transient( 'ss_qa_gate_' . $uid, $GLOBALS['ss_qa_gate'], HOUR_IN_SECONDS ); return; }
	ss_qa_log( "reject\tuser {$uid}\t" . ( $q['score'] ?? '-' ) . "\t{$title}\t" . implode( ' | ', $why ) );
	$h = '<style>body{background:#070A12!important;color:#E5E7EB;font-family:system-ui,sans-serif}#error-page{background:#131B2E!important;border:1px solid rgba(255,255,255,.1);border-radius:16px;max-width:720px;box-shadow:none}h1{color:#fff;font-size:22px}li{margin:6px 0}a{color:#F59E0B}</style>'
		. '<h1>' . ss_qa_tr( 'Your demo did not pass the quality check' ) . '</h1><p>' . ss_qa_tr( 'Fix this and send the product again — your files were not saved:' ) . '</p><ol>';
	foreach ( $why as $w ) $h .= '<li>' . ss_qa_tr( $w ) . '</li>';
	$h .= '</ol><p><a href="javascript:history.back()">&larr; ' . ss_qa_tr( 'Back to the form' ) . '</a> · <a href="' . esc_url( home_url( '/studio-calculator/?s=mixing' ) ) . '">' . ss_qa_tr( 'Get it mixed and mastered by our studio' ) . '</a></p>';
	wp_die( $h, 'Please fix your demo', array( 'response' => 200 ) ); // phpcs:ignore -- built from escaped strings
}, 1 );
/* the product exists (pending): keep the decision; doubt → no auto-publish for trusted creators (trusted.php sets it at priority 5) */
add_action( 'transition_post_status', function ( $new, $old, $post ) {
	if ( 'pending' !== $new || 'pending' === $old || 'product' !== $post->post_type ) return;
	$g = isset( $GLOBALS['ss_qa_gate'] ) ? $GLOBALS['ss_qa_gate'] : get_transient( 'ss_qa_gate_' . (int) $post->post_author );
	if ( ! $g ) return;
	delete_transient( 'ss_qa_gate_' . (int) $post->post_author );
	update_post_meta( $post->ID, '_ss_qa_verdict', $g['v'] );
	if ( $g['why'] ) update_post_meta( $post->ID, '_ss_qa_why', implode( ' | ', $g['why'] ) );
	if ( 'doubt' === $g['v'] ) unset( $GLOBALS['ss_tr_pub'][ $post->ID ] );
	ss_qa_log( $g['v'] . "\tproduct {$post->ID}\t" . ( $g['q']['score'] ?? '-' ) . "\t" . $post->post_title . "\t" . implode( ' | ', $g['why'] ) );
}, 6, 3 );
/* for the Telegram card (creators.php) */
/* 15.12 («Задачи»: owner decides faster) one line after «Robot: passed»: score + the 2 main 🟡/🔴 points */
function ss_qa_tg_short( $pid ) {
	$g = isset( $GLOBALS['ss_qa_gate'] ) ? $GLOBALS['ss_qa_gate'] : null;
	$q = $g && is_array( $g['q'] ) ? $g['q'] : get_post_meta( $pid, 'ss_qa', true );
	if ( ! is_array( $q ) || ! isset( $q['score'] ) ) return '';
	$s = (int) $q['score'] . '/100'; $n = 0;
	foreach ( (array) ( $q['items'] ?? array() ) as $it ) { if ( ! is_array( $it ) || 'ok' === ( $it['l'] ?? 'ok' ) || $n >= 2 ) continue; $n++; $s .= ' · ' . ( 'red' === $it['l'] ? '🔴 ' : '' ) . $it['t']; }
	return $s;
}
function ss_qa_tg_lines( $pid ) {
	$g = isset( $GLOBALS['ss_qa_gate'] ) ? $GLOBALS['ss_qa_gate'] : null; /* the card is sent before save_post stores the meta */
	$v = $g ? $g['v'] : get_post_meta( $pid, '_ss_qa_verdict', true ); $q = $g && is_array( $g['q'] ) ? $g['q'] : get_post_meta( $pid, 'ss_qa', true );
	if ( 'doubt' !== $v ) return '';
	$s = "🤖 Алгоритм сомневается" . ( is_array( $q ) && isset( $q['score'] ) ? ' · оценка ' . (int) $q['score'] . '/100' : '' );
	$n = 0;
	if ( is_array( $q ) && ! empty( $q['items'] ) ) foreach ( $q['items'] as $it ) { if ( ( $it['l'] ?? '' ) === 'ok' || $n >= 3 ) continue; $n++; $s .= "\n• " . ( 'red' === $it['l'] ? '🔴 ' : '🟡 ' ) . $it['t']; }
	elseif ( $w = get_post_meta( $pid, '_ss_qa_why', true ) ) $s .= "\n• " . $w;
	return $s;
}

add_action( 'wp_footer', function () {
	if ( get_option( 'ss_track_check_off' ) ) return;
	if ( ! is_user_logged_in() || ! function_exists( 'is_wcfm_page' ) || ! is_wcfm_page() ) return;
	global $wp; if ( ! array_key_exists( 'wcfm-ss-add-product', (array) $wp->query_vars ) ) return;
	if ( ! function_exists( 'ss_asset_has' ) || ! ss_asset_has( 'ss-audio' ) ) return;
	$fix = home_url( '/studio-calculator/?s=mixing&utm_source=track-check&utm_medium=add-product' );
	$mix = function_exists( 'ss_mix_addon_price' ) ? (int) ss_mix_addon_price() : 0; /* «Add mixing» = Mixing Start (currency.php) */
	?>
<style id="ss-tc-css">#ss-tc{margin:12px 0 0;padding:14px;border-radius:12px;border:1px solid #1A2540;background:#0d1424;color:#E2E8F0;font:400 14px/1.45 "Exo 2",sans-serif}
#ss-tc.wt:before{content:"";display:inline-block;width:11px;height:11px;margin-right:8px;border:2px solid #334155;border-top-color:#F59E0B;border-radius:50%;animation:sstc 1s linear infinite;vertical-align:-1px}@keyframes sstc{to{transform:rotate(360deg)}}
#ss-tc .tc-h{display:flex;align-items:center;gap:12px;margin-bottom:10px}#ss-tc .tc-s{flex:none;width:52px;height:52px;border-radius:50%;display:flex;align-items:center;justify-content:center;font:800 18px "Exo 2",sans-serif;color:#111}
#ss-tc .tc-h b{display:block;color:#fff;font-size:16px}#ss-tc .tc-h small{color:#94A3B8;font-size:12.5px}
#ss-tc ul{list-style:none;margin:0;padding:0}#ss-tc li{display:flex;gap:10px;padding:7px 0;border-top:1px solid rgba(255,255,255,.06)}#ss-tc li i{flex:none;font-style:normal;width:18px}
#ss-tc li b{color:#fff;font-weight:600}#ss-tc li span{color:#CBD5E1}#ss-tc .tc-top{margin:10px 0 0;padding:10px 12px;border-radius:10px;background:rgba(245,158,11,.08);border:1px solid rgba(245,158,11,.3)}
#ss-tc .tc-top ol{margin:4px 0 0 18px;padding:0}#ss-tc a.tc-fix{display:inline-block;margin-top:10px;padding:8px 14px;border-radius:10px;background:#F59E0B;color:#111;font-weight:700;text-decoration:none}
#ss-tc .tc-rej{margin:10px 0 0;padding:10px 12px;border-radius:10px;background:rgba(239,68,68,.12);border:1px solid rgba(239,68,68,.5);color:#fecaca}#ss-tc .tc-rej ul{margin:4px 0 0 18px;padding:0}
#ss-tc details{margin-top:8px;color:#94A3B8;font-size:12.5px}html.ss-lite #ss-tc.wt:before{animation:none}</style>
<script id="ss-tc-js">(function(){
var THR=<?php echo wp_json_encode( ss_qa_thr() ); ?>,FIX=<?php echo wp_json_encode( $fix ); ?>,MIX=window.SSMIX||<?php echo (int) $mix; ?>,form,res=null;
function money(v){return window.ssMoney?window.ssMoney(v):'€'+v} /* visitor's currency (SSCUR) like mix-upsell.php */
/* reference tonal balance (band level vs the mean of six bands, dB) — measured on Solid Sound's own demos, 09.12.2026 */
var REF={techno:{sub:9,low:7.8,lowmid:-1.2,mid:-3.7,presence:-6.7,air:-5.2},melodic:{sub:9.9,low:8.7,lowmid:0,mid:-4.1,presence:-7.8,air:-6.6}};
var LU={techno:[-9,-7],melodic:[-11,-8],ambient:[-16,-12]};
var BN={sub:['Lots of sub (20–60 Hz)','Not much sub (20–60 Hz)'],low:['Heavy low end (60–250 Hz)','Thin low end (60–250 Hz)'],lowmid:['Muddy low-mids (250–800 Hz)','Hollow low-mids (250–800 Hz)'],mid:['Boxy mids (0.8–3 kHz)','Scooped mids (0.8–3 kHz)'],presence:['Harsh at 3–6 kHz','Dull at 3–6 kHz'],air:['Bright, hissy top (6–16 kHz)','Not much air (6–16 kHz)']};
/* 16.12 (WavaChop's journey: «Quiet −17.9 LUFS» in yellow for a finished track) the product format: «Music» = a finished track for
   listening / video, judged by streaming loudness, not by club masters */
function isMusic(){var t='';[].forEach.call(form.querySelectorAll('.ss-ap-format input:checked,.ss-ap-format select option:checked'),function(x){var l=x.closest&&x.closest('label');t+=' '+((l&&l.textContent)||x.textContent||x.value||'')});return /\bmusic\b/i.test(t)&&!/production/i.test(t)}
function genre(){var t='';[].forEach.call(form.querySelectorAll('.ss-ap-genre select option:checked,.ss-ap-genre input:checked,.ss-ap-genre .select2-selection__choice,.ss-ap-genre .select2-selection__rendered'),function(x){t+=' '+(x.textContent||x.value||'')});t=t.toLowerCase();
 return /ambient|cinematic|piano|film|documentary|orchestral|chill/.test(t)?'ambient':/melodic|progressive|indie|afro|organic|deep/.test(t)?'melodic':'techno'}
function box(){var b=document.getElementById('ss-tc');if(!b){b=document.createElement('div');b.id='ss-tc';b.setAttribute('aria-live','polite');var w=form.querySelector('.ss-ff-c1')||form.querySelector('.ss-wm-drop')||form.querySelector('.ss-ap-key');if(!w)return null;w.appendChild(b)}return b}
function f1(v){return (v>0?'+':'')+(+v).toFixed(1)}
/* 16.12 (Copywriter: «… in 3 place(s)», «(PLR 12 dB)» were glued from pieces, so the language dictionary never matched them)
   whole sentences with {placeholders}: the dictionary (window.ssVPT, modules/i18n-pages.php) translates the template, then the numbers go in */
function L(t,v){var s=window.ssVPT?window.ssVPT(t):t;return s.replace(/\{(\w+)\}/g,function(m,k){return v&&v[k]!=null?v[k]:m})}
function rate(r,file){var g=genre(),it=[],lossy=/\.(mp3|m4a|ogg|aac)$/i.test(file.name||''),kb=r.duration?Math.round(file.size*8/r.duration/1000):0;
 function add(l,t,s){it.push({l:l,t:t,s:s})}
 /* 1. clipping / true peak */
 /* browsers clamp decoded MP3 to ±1, so flat tops in a lossy file only mean «hot», not proven clipping */
 if(r.clips>0&&lossy)add('yel','Hot master',L(r.clips>1?'Peaks hit full scale in {n} places — it may be clipping. Set the limiter ceiling to −1 dBTP (and check the WAV).':'Peaks hit full scale in 1 place — it may be clipping. Set the limiter ceiling to −1 dBTP (and check the WAV).',{n:r.clips}));
 else if(r.clips>0)add('red','Clipping',L(r.clips>1?'The audio is cut flat at full scale in {n} places. Lower the master (or the limiter input) until it stops.':'The audio is cut flat at full scale in 1 place. Lower the master (or the limiter input) until it stops.',{n:r.clips}));
 else if(r.tp_db>0)add('yel','Hot master',L(lossy?'{v} dBTP after MP3 decoding — it can distort on phones and streaming. Set the limiter ceiling to −1 dBTP.':'{v} dBTP — it can distort on phones and streaming. Set the limiter ceiling to −1 dBTP.',{v:f1(r.tp_db)}));
 else if(r.tp_db>-1)add('yel',L('True peak {v} dBTP',{v:f1(r.tp_db)}),'Keep it at −1 dBTP or lower for streaming.');
 else add('ok','No clipping',L('True peak {v} dBTP.',{v:f1(r.tp_db)}));
 /* 2. loudness */
 var t=LU[g],mus=isMusic();if(mus&&r.lufs>=-18&&r.lufs<t[0]-1)add('ok',L('Loudness {v} LUFS',{v:r.lufs}),L('Fine for streaming and video: Spotify and YouTube play tracks at about −14 LUFS. Club DJs usually play louder masters ({a}…{b} LUFS) — master it louder only if you want it in club sets.',{a:t[0],b:t[1]}));
 else if(mus&&r.lufs<-18)add('yel',L('Quiet: {v} LUFS',{v:r.lufs}),L('Quieter than streaming level (about −14 LUFS): on Spotify, YouTube or in a video it will sound weaker than other tracks. Raise the master by {n} dB.',{n:Math.round(-14-r.lufs)}));
 else if(r.lufs<t[0]-1)add('yel',L('Quiet: {v} LUFS',{v:r.lufs}),L('For {g} demos {a}…{b} LUFS is usual — it will sound weaker next to other tracks.',{g:g,a:t[0],b:t[1]}));
 else if(r.lufs>t[1]+1)add('yel',L('Very loud: {v} LUFS',{v:r.lufs}),L('Above {b} LUFS the kick and drops lose punch. Ease the limiter a little.',{b:t[1]}));
 else add('ok',L('Loudness {v} LUFS',{v:r.lufs}),L('Right for {g} (short-term max {m} LUFS).',{g:g,m:r.st_max}));
 /* 3. dynamics */
 if(r.plr<4)add('red',L('Over-compressed (PLR {v} dB)',{v:r.plr}),'The peaks are crushed — back off the limiter / clipper by 2–3 dB.');
 else if(r.plr<6)add('yel',L('Squashed (PLR {v} dB)',{v:r.plr}),'Little punch left between peaks and loudness. Try 1–2 dB less limiting.');
 else if(g!=='ambient'&&r.plr>16)add('yel',L('Very dynamic (PLR {v} dB)',{v:r.plr}),L('Sounds unmastered for {g}. A gentle master will make it hold up.',{g:g}));
 else add('ok','Dynamics fine',L('PLR {v} dB, crest {c} dB.',{v:r.plr,c:r.crest_db}));
 /* 4. tonal balance */
 var ref=REF[g],bad=[];if(ref)Object.keys(BN).forEach(function(k){var d=r.bands[k]-ref[k];if(Math.abs(d)>4)bad.push([Math.abs(d),L(BN[k][d>0?0:1])+' ('+f1(d)+' dB)'])});
 bad.sort(function(a,b){return b[0]-a[0]});
 if(!ref)add('ok','Tonal balance','Not compared — ambient and cinematic music varies too much.');else if(bad.length&&isMusic())add('yel','Tonal balance',L('{list} — compared with well-mixed {g} tracks. A hint, not a rule: if this is your sound on purpose, it is fine. Check it on headphones and a phone speaker.',{list:bad.slice(0,2).map(function(x){return x[1]}).join('; '),g:g}));else if(bad.length)add('yel','Tonal balance',L('{list} — compared with well-mixed {g} tracks.',{list:bad.slice(0,2).map(function(x){return x[1]}).join('; '),g:g}));else add('ok','Tonal balance',L('Close to well-mixed {g} tracks.',{g:g}));
 /* 5. stereo */
 if(r.channels<2||r.side_db<-60)add('yel','Mono','Both channels are the same — fine for a demo, but a stereo master sounds wider.');
 else if(r.corr<0)add('red',L('Phase problem (correlation {v})',{v:r.corr}),'Parts cancel in mono (club systems, phones). Check stereo wideners and flipped polarity.');
 else if(r.low_corr<0.8)add('yel','Stereo low end','Below 120 Hz the left and right differ — make the bass and kick mono there.');
 else if(r.corr<0.3)add('yel','Very wide',L('Correlation {v} — check how it sounds in mono.',{v:r.corr}));
 else if(r.side_db<-25)add('yel','Almost mono',L('Very narrow stereo image (side {v} dB). Pads and FX can go wider.',{v:r.side_db}));
 else add('ok','Stereo fine',L('Correlation {v}, bass mono-safe.',{v:r.corr}));
 /* 6. other */
 var o=[];if(r.dc>0.003)o.push(L('DC offset — add a high-pass at 20–30 Hz'));if(r.sil_start>2)o.push(L('{n} s of silence at the start',{n:r.sil_start}));if(r.sil_end>2)o.push(L('{n} s of silence at the end',{n:r.sil_end}));
 if(r.end_db>-25)o.push(L('ends abruptly — add a short fade out'));if(r.duration<30)o.push(L('very short demo ({n} s)',{n:Math.round(r.duration)}));var H=r.hdr,SR=H&&H.sr?H.sr:r.sr;if(SR<44100)o.push(L('sample rate {n} Hz — use 44.1 or 48 kHz',{n:SR}));if(H&&H.bits&&H.bits<16)o.push(L('{n}-bit audio — export 16 or 24 bit',{n:H.bits}));
 if(lossy&&kb&&kb<192)o.push(L('MP3 at ~{n} kbps — export 320 kbps or WAV',{n:kb}));
 if(o.length)add('yel','File',o.join('; ')+'.');else add('ok','File fine',[L('{n} min',{n:Math.round(r.duration/60*10)/10})].concat(H&&H.bits?[H.fl?'32-bit float':L('{n}-bit',{n:H.bits})]:[],[L('{n} kHz',{n:SR/1000})],lossy&&kb?['~'+kb+' kbps']:[]).join(', ')+'.');
 var red=it.filter(function(x){return x.l==='red'}).length,yel=it.filter(function(x){return x.l==='yel'}).length,score=Math.max(0,100-25*red-8*yel);
 /* 10.12 gate: the same rules as the server (ss_qa_verdict) — show the creator at once */
 var rej=[];if(r.lufs<=THR.silent_lufs)rej.push('The demo is silent or almost silent.');if(r.duration<THR.min_len)rej.push(L('The demo is too short — at least {n} s.',{n:THR.min_len}));
 if(lossy&&kb&&kb<THR.min_kbps)rej.push(L('The MP3 quality is too low (~{n} kbps) — export 320 kbps MP3 or WAV.',{n:kb}));if(!lossy&&r.clips/Math.max(1,r.duration/60)>=THR.clip_per_min)rej.push('The audio is clipped all the way through.');
 if(score<THR.reject_score)rej.push(L('The mix check score is {n}/100.',{n:score}));
 return {g:g,items:it,score:score,red:red,clip:r.clips>0&&!lossy,lossy:lossy,kb:kb,rej:rej}}
function show(q,r){var b=box();if(!b)return;b.className='';var col=q.score>=85?'#22c55e':q.score>=60?'#F59E0B':'#ef4444',ic={ok:'🟢',yel:'🟡',red:'🔴'};
 var top=q.items.filter(function(x){return x.l!=='ok'}).sort(function(a,b){return (a.l==='red'?0:1)-(b.l==='red'?0:1)}).slice(0,3);
 b.innerHTML='<div class="tc-h"><span class="tc-s" style="background:'+col+'">'+q.score+'</span><span><b>'+L('Track check: {v}',{v:L(q.score>=85?'sounds ready':q.score>=60?'good, a few things to polish':'needs work before release')})+'</b><small>Measured in your browser · compared with '+q.g+' masters · a hint, not a rule</small></span></div>'
  +'<ul>'+q.items.map(function(x){return '<li><i>'+ic[x.l]+'</i><span><b>'+x.t+'</b> — '+x.s+'</span></li>'}).join('')+'</ul>'
  +(top.length?'<div class="tc-top"><b>Top tips</b><ol>'+top.map(function(x){return '<li>'+x.s+'</li>'}).join('')+'</ol></div>':'')
  +(q.red?'<a class="tc-fix" href="'+FIX+'" target="_blank" rel="noopener">Fix it with our mixing &amp; mastering'+(MIX?' (+'+money(MIX)+')':'')+' →</a>':'')
  +(q.rej.length?'<div class="tc-rej"><b>This demo will not be accepted — fix it and send again:</b><ul>'+q.rej.map(function(x){return '<li>'+x+'</li>'}).join('')+'</ul></div>':'')
  +'<details><summary>Numbers</summary>LUFS '+r.lufs+' · short-term max '+r.st_max+' · true peak '+r.tp_db+' dBTP · PLR '+r.plr+' · crest '+r.crest_db+(r.channels>1?' · correlation '+r.corr+' · low-end correlation '+r.low_corr:'')+' · bands '+Object.keys(r.bands).map(function(k){return k+' '+r.bands[k]}).join(', ')+'</details>';
 var h=form.querySelector('input[name=ss_qa]');if(!h){h=document.createElement('input');h.type='hidden';h.name='ss_qa';form.appendChild(h)}
 h.value=JSON.stringify({sr:r.hdr&&r.hdr.sr||undefined,bits:r.hdr&&r.hdr.bits||undefined,score:q.score,lufs:r.lufs,tp:r.tp_db,plr:r.plr,corr:r.corr,dur:Math.round(r.duration),kbps:q.kb,lossy:q.lossy?1:0,clips:r.clips,items:q.items.map(function(x){return {l:x.l,t:x.t}})});res=q}
function fail(){var h=form.querySelector('input[name=ss_qa]');if(!h){h=document.createElement('input');h.type='hidden';h.name='ss_qa';form.appendChild(h)}h.value='{"err":1}';res=null} /* → «doubt»: the owner checks it */
function run(buf,file){var b=box();if(!b||!window.SSAudio||!SSAudio.quality)return;b.className='wt';b.textContent='Checking your mix…';
 setTimeout(function(){var chs=[];for(var c=0;c<Math.min(2,buf.numberOfChannels);c++)chs.push(buf.getChannelData(c));var r;
  try{r=SSAudio.quality(chs,buf.sampleRate,{lite:document.documentElement.classList.contains('ss-lite')})}catch(e){b.className='';b.textContent='';fail();return}
  hdr(file).then(function(h){r.hdr=h;show(rate(r,file),r)})},80)}
/* 15.12 (creator WavaChop: «check bit depth and sample rate for WAV») the decoded buffer has the browser's rate, not the file's:
   read them from the WAV «fmt » / AIFF «COMM» header — the first 64 KB of the file, nothing is sent anywhere */
function hdr(file){if(!file||!/\.(wav|aiff?)$/i.test(file.name||'')||!file.slice||!window.DataView)return Promise.resolve(null);
 return file.slice(0,65536).arrayBuffer().then(function(ab){var d=new DataView(ab),n=ab.byteLength,id=function(o){return String.fromCharCode(d.getUint8(o),d.getUint8(o+1),d.getUint8(o+2),d.getUint8(o+3))};if(n<12)return null;
  var t=id(0),o=12,sz;
  if(t==='RIFF'&&id(8)==='WAVE'){while(o+8<=n){sz=d.getUint32(o+4,true);if(id(o)==='fmt '&&o+24<=n){var fm=d.getUint16(o+8,true);if(fm===65534&&o+34<=n)fm=d.getUint16(o+32,true);return {sr:d.getUint32(o+12,true),bits:d.getUint16(o+22,true),fl:fm===3}}o+=8+sz+(sz&1)}return null}
  if(t==='FORM'&&/^AIF[FC]$/.test(id(8))){while(o+8<=n){sz=d.getUint32(o+4);if(id(o)==='COMM'&&o+26<=n){var ex=d.getUint16(o+16)&0x7fff,hi=d.getUint32(o+18),sr=Math.round(hi*Math.pow(2,ex-16383-31));return {sr:sr,bits:d.getUint16(o+14),fl:false}}o+=8+sz+(sz&1)}return null}
  return null}).catch(function(){return null})}
function init(){form=document.getElementById('solid-sound-upload-form');if(!form||form.dataset.tc)return !!form;form.dataset.tc=1;
 document.addEventListener('ss:audio',function(e){if(e.detail)run(e.detail.buf,e.detail.file)});
 /* real clipping: ask once before sending (a hint, not a ban) */
 form.addEventListener('submit',function(e){
  if(res&&res.rej.length){e.preventDefault();e.stopImmediatePropagation();var bx=box();if(bx)bx.scrollIntoView({block:'center'});return} /* obvious junk: no «send anyway» */
  if(!res||!res.clip||form.dataset.tcok)return;if(window.confirm('Your demo clips (the audio is cut flat at full scale). Customers will hear the distortion.\n\nSend it anyway?')){form.dataset.tcok=1}else{e.preventDefault();e.stopImmediatePropagation();var b=box();if(b)b.scrollIntoView({block:'center'})}},true);
 return true}
if(!init()){var mo=new MutationObserver(function(){requestAnimationFrame(function(){if(init())mo.disconnect()})});mo.observe(document.body,{childList:true,subtree:true});setTimeout(function(){mo.disconnect()},20000)}
})();</script>
	<?php
}, 61 );
