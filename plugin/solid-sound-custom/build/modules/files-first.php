<?php
/**
 * (19.11.2026 owner: «в начале файлы грузить — с них возьмём всю информацию и на основе неё предложим что делать;
 *  подключай все AI инструменты»; «наша задача — упростить задачу авторам»)
 * Add Product, step 1 = drop the files. The existing drop zone (ZIP → project, MP3 → demo, JPG → cover) moves to the top.
 * Then everything we can learn is read and put into the form:
 *  - ZIP: the project type (Ableton .als / FL .flp / Logic / Cubase / Studio One / Bitwig / Reason) → format + DAW (+ version
 *    and tempo for Ableton and FL), presets / samples inside → format; Ableton details come from creator-autofill.php;
 *  - MP3 (read in the browser, never sent anywhere): length, tempo and the character of the sound (key only from the
 *    Ableton project: from audio it was right 1 time of 5 on our own previews, so we do not guess it);
 *  - AI (Cloudflare, ai-creator.php): genres, moods and tags chosen ONLY from the site's lists, then the description
 *    (the existing 3-version writer) if it is still empty.
 * Then description (the «Detailed» AI version), price (the middle of similar products) and, with no cover, an AI cover are
 * filled too — owner: «чтобы автор мог сделать всё в два клика». Filled fields get a small "auto" mark; the creator checks and changes anything. Nothing is sent before "Send for review".
 */
if ( ! defined( 'ABSPATH' ) ) exit;

/* 16.12 («Задачи», WavaChop's journey п.6) a finished track gets the category «Royalty-Free Music», not WooCommerce's default
   «Music Production»: when the format is Music and the product has only the default category (or none). Others are left alone. */
function ss_music_cat( $pid ) {
	if ( 'product' !== get_post_type( $pid ) || ! has_term( 'music', 'product-format', $pid ) ) return;
	$t = get_term_by( 'slug', 'royalty-free-music', 'product_cat' ); if ( ! $t ) return;
	$cur = wp_get_post_terms( $pid, 'product_cat', array( 'fields' => 'ids' ) ); if ( is_wp_error( $cur ) ) return;
	$def = (int) get_option( 'default_product_cat' );
	/* 18.12: ADDED next to «Music Production», not instead — the /music/ grid asks for product_cat «sound» + format «music» (it went empty) */
	if ( ! in_array( (int) $t->term_id, array_map( 'intval', (array) $cur ), true ) ) wp_set_post_terms( $pid, array( (int) $t->term_id ), 'product_cat', true );
}
add_action( 'acf/save_post', function ( $pid ) { if ( is_numeric( $pid ) ) ss_music_cat( (int) $pid ); }, 40 );
add_action( 'save_post_product', function ( $pid ) { if ( ! wp_is_post_revision( $pid ) ) ss_music_cat( (int) $pid ); }, 99 );
/* 16.12 the demo's waveform, drawn in the creator's browser (ss_peaks / ss_pdur, see demoPeaks), is saved with the product once
   its ACF fields (the demo MP3) are in: same meta as the site player's own (_ss_peaks / _ss_dur / _ss_peaks_src) */
add_action( 'acf/save_post', function ( $pid ) {
	if ( ! is_numeric( $pid ) || 'product' !== get_post_type( $pid ) || empty( $_POST['ss_peaks'] ) || ! current_user_can( 'edit_post', $pid ) ) return;
	$p = preg_replace( '/[^0-9a-z]/', '', strtolower( (string) wp_unslash( $_POST['ss_peaks'] ) ) );
	$d = round( (float) ( $_POST['ss_pdur'] ?? 0 ), 1 );
	$mp3 = function_exists( 'ss_product_mp3' ) ? ss_product_mp3( (int) $pid ) : '';
	if ( strlen( $p ) < 50 || strlen( $p ) > 400 || $d <= 0 || '' === $mp3 ) return;
	update_post_meta( $pid, '_ss_peaks', $p );
	update_post_meta( $pid, '_ss_dur', $d );
	update_post_meta( $pid, '_ss_peaks_src', basename( (string) wp_parse_url( $mp3, PHP_URL_PATH ) ) );
	$lu = isset( $_POST['ss_lufs'] ) && '' !== $_POST['ss_lufs'] ? (float) $_POST['ss_lufs'] : null; /* 16.12 demo loudness for the player's level match */
	if ( null !== $lu && $lu < 0 && $lu > -60 ) update_post_meta( $pid, '_ss_lufs', round( $lu, 1 ) );
	if ( function_exists( 'ss_rt_flush' ) ) ss_rt_flush();
}, 30 );

add_action( 'wp_footer', function () {
	if ( ! is_user_logged_in() || ! function_exists( 'is_wcfm_page' ) || ! is_wcfm_page() ) return;
	global $wp; if ( ! array_key_exists( 'wcfm-ss-add-product', (array) $wp->query_vars ) ) return;
	?>
<style id="ss-ff-css">
#solid-sound-upload-form .ss-wm-drop.ss-ff{margin:0 0 6px;padding:26px 18px;border:2px dashed rgba(245,158,11,.55);border-radius:16px;background:linear-gradient(180deg,rgba(245,158,11,.08),rgba(245,158,11,.02))}
#solid-sound-upload-form .ss-wm-drop.ss-ff .ss-ff-step{display:inline-block;margin:0 0 8px;padding:3px 10px;border-radius:999px;background:#F59E0B;color:#111;font:800 12px "Exo 2",sans-serif;letter-spacing:.06em}
#solid-sound-upload-form .ss-wm-drop.ss-ff>b{display:block;font-size:20px!important;color:#fff}
#solid-sound-upload-form .ss-wm-drop.ss-ff>small{display:block;max-width:560px;margin:6px auto 0;color:#CBD5E1;font-size:14.5px;line-height:1.5}
#ss-ff-st{display:none;margin:10px 0 0;padding:12px 14px;border-radius:12px;background:#0b1220;border:1px solid rgba(255,255,255,.08);color:#CBD5E1;font-size:14px}
#ss-ff-st.on{display:block}#ss-ff-st li{list-style:none;margin:3px 0}#ss-ff-st li[data-k=ready]{margin-top:8px;color:#fff;font-weight:700}#ss-ff-st ul{margin:0;padding:0}
#ss-ff-st .ok:before{content:"✓ ";color:#34D399;font-weight:800}#ss-ff-st .wt:before{content:"";display:inline-block;width:12px;height:12px;margin-right:6px;border:2px solid #334155;border-top-color:#F59E0B;border-radius:50%;animation:ssff 1s linear infinite;vertical-align:-2px}
#solid-sound-upload-form .ss-ff-go{animation:ssffgo 1.6s ease-in-out 3}@keyframes ssffgo{50%{box-shadow:0 0 0 6px rgba(245,158,11,.35)}}
#ss-ff-st .warn{color:#FDE68A}#ss-ff-st .warn:before{content:"⚠ ";color:#F59E0B}
html body #solid-sound-upload-form#solid-sound-upload-form .ss-wm-sw{position:relative;display:flex!important;align-items:flex-start;gap:10px;margin:10px 0 10px!important;color:#CBD5E1;font-size:13.5px;line-height:1.45;cursor:pointer}
html body #solid-sound-upload-form#solid-sound-upload-form .ss-wm-sw input#ss-wm-on{position:absolute!important;opacity:0!important;width:1px!important;height:1px!important;margin:0!important;pointer-events:none}
html body #solid-sound-upload-form#solid-sound-upload-form .ss-wm-sw .ss-wm-box{pointer-events:none;flex:none;display:inline-flex;align-items:center;justify-content:center;width:18px;height:18px;margin-top:1px;border:2px solid #F59E0B;border-radius:5px;background:transparent;box-sizing:border-box}
html body #solid-sound-upload-form#solid-sound-upload-form .ss-wm-sw input#ss-wm-on:checked+.ss-wm-box{background:#F59E0B}
html body #solid-sound-upload-form#solid-sound-upload-form .ss-wm-sw input#ss-wm-on:checked+.ss-wm-box::after{content:"";width:5px;height:9px;border:solid #111;border-width:0 2px 2px 0;transform:translateY(-1px) rotate(45deg)}
html body #solid-sound-upload-form#solid-sound-upload-form .ss-wm-sw input#ss-wm-on:focus-visible+.ss-wm-box{outline:2px solid #F59E0B;outline-offset:2px}
html body #solid-sound-upload-form#solid-sound-upload-form .ss-wm-sw.in-row{flex:1 1 100%;grid-column:1/-1;margin:4px 0 0!important;font-size:12.5px;color:#94A3B8}
#solid-sound-upload-form .ss-wm-tag{color:#34D399;font-weight:600}
#ss-ff-pv{display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin:6px 0 0}#ss-ff-pv audio{height:34px;max-width:100%}#ss-ff-pv button{height:32px;padding:0 12px;border-radius:8px;border:1px solid rgba(255,255,255,.18);background:#1A2540;color:#fff;font:600 13px "Exo 2",sans-serif;cursor:pointer}
#ss-ff-st .no:before{content:"– ";color:#64748B}@keyframes ssff{to{transform:rotate(360deg)}}
#solid-sound-upload-form .ss-ff-auto>.acf-label label:after,#solid-sound-upload-form p.ss-ff-auto .ss-wm-l:after{content:"auto";margin-left:8px;padding:1px 7px;border-radius:6px;background:rgba(52,211,153,.14);color:#34D399;font:700 11px "Exo 2",sans-serif;vertical-align:2px}

/* 19.11 owner («переделать Add product, грамотно совместить всё»): one flow in 3 cards */
#solid-sound-upload-form .ss-ff-card{margin:0 0 16px;padding:20px;border-radius:16px;background:#0f1729;border:1px solid rgba(255,255,255,.08)}
#solid-sound-upload-form .ss-ff-h{display:flex;align-items:flex-start;gap:12px;margin:0 0 14px}
#solid-sound-upload-form .ss-ff-h[data-n]::before{content:attr(data-n);flex:none;display:flex!important;align-items:center;justify-content:center;width:30px;height:30px;border-radius:50%;background:#F59E0B;color:#111;font:800 15px "Exo 2",sans-serif;visibility:visible!important;opacity:1!important}
#solid-sound-upload-form .ss-ff-h b{display:block;color:#fff;font:800 19px/1.25 "Exo 2",sans-serif}
#solid-sound-upload-form .ss-ff-h small{display:block;margin-top:3px;color:#94A3B8;font-size:14px;line-height:1.45}
#solid-sound-upload-form.ss-ds-nofmt .ss-wm-body>.ss-ff-card.ss-ff-c1,#solid-sound-upload-form.ss-ds-nofmt .ss-wm-body>.ss-ff-card.ss-ff-c2{display:block!important}
/* step by step (owner 19.11 «пункт 2 не показывай без пункта 1»): cards 2–4 appear after the files (or «fill in by hand») */
#solid-sound-upload-form:not(.ss-ff-has):not(.ss-ff-x1):not(.ss-ff-x2) .ss-wm-body>.ss-ff-card.ss-ff-c2,#solid-sound-upload-form:not(.ss-ff-has) .ss-wm-body>.ss-ff-card.ss-ff-c3,#solid-sound-upload-form:not(.ss-ff-has) .ss-wm-body>.ss-ff-card.ss-ff-c4,#solid-sound-upload-form:not(.ss-ff-has) .ss-wm-body>.ss-ff-card.ss-ff-c5,#solid-sound-upload-form:not(.ss-ff-has) .ss-wm-body>.ss-ff-card.ss-ff-c6{display:none!important}
#solid-sound-upload-form .ss-ff-man{display:inline-block;margin:12px 0 0;color:#94A3B8;font-size:14px;cursor:pointer;background:none;border:0;padding:0;text-decoration:underline;text-underline-offset:3px}
#solid-sound-upload-form .ss-ff-man:hover{color:#F59E0B}#solid-sound-upload-form.ss-ff-has .ss-ff-man{display:none}
#solid-sound-upload-form .ss-ff-card.ss-ff-in{animation:ssffin .35s ease}@keyframes ssffin{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:none}}
/* card 2 compact: choices as small chips that do not stretch, the small fields in one tight grid */
#solid-sound-upload-form .ss-ff-c2 .acf-checkbox-list,#solid-sound-upload-form .ss-ff-c2 .acf-radio-list{display:flex!important;flex-wrap:wrap!important;gap:6px!important;grid-template-columns:none!important}
#solid-sound-upload-form .ss-ff-c2 .acf-checkbox-list>li,#solid-sound-upload-form .ss-ff-c2 .acf-radio-list>li{flex:0 0 auto!important;width:auto!important;margin:0!important}
#solid-sound-upload-form .ss-ff-c2 .acf-checkbox-list label,#solid-sound-upload-form .ss-ff-c2 .acf-radio-list label{display:inline-flex!important;align-items:center;gap:6px;width:auto!important;min-height:0!important;padding:6px 11px!important;font-size:14px!important;line-height:1.25!important}
#solid-sound-upload-form .ss-ff-c2>.acf-field{margin:0 0 14px!important;padding:0!important}
#solid-sound-upload-form .ss-ff-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(190px,1fr));gap:10px 14px;margin:0 0 14px}
#solid-sound-upload-form .ss-ff-grid>.ss-wm-row,#solid-sound-upload-form .ss-ff-grid>.ss-wm-row2{display:contents!important}
#solid-sound-upload-form .ss-ff-grid .acf-field{margin:0!important;padding:0!important}
#solid-sound-upload-form .ss-ff-grid .acf-field.ss-ap-off{display:none!important}
#solid-sound-upload-form .ss-ff-grid .acf-checkbox-list,#solid-sound-upload-form .ss-ff-grid .acf-radio-list{max-height:180px;overflow:auto}
/* card 3: cover */
#solid-sound-upload-form .ss-ff-cov{display:flex;align-items:center;gap:16px;flex-wrap:wrap;margin:0 0 14px}
#solid-sound-upload-form .ss-ff-cov .pv{flex:none;width:120px;height:120px;border-radius:12px;border:1px dashed rgba(255,255,255,.18);background:#0b1220;display:flex;align-items:center;justify-content:center;overflow:hidden;color:#64748B;font-size:12.5px;text-align:center}
#solid-sound-upload-form .ss-ff-cov .pv img{width:100%;height:100%;object-fit:cover}
#solid-sound-upload-form .ss-ff-cov .bt{display:flex;flex-wrap:wrap;gap:10px}
#solid-sound-upload-form .ss-ff-up,#solid-sound-upload-form .ss-ff-cov .bt .ss-aic-b{display:inline-flex!important;align-items:center;justify-content:center;min-height:44px;padding:0 18px!important;border-radius:10px!important;font:700 15px "Exo 2",sans-serif!important;cursor:pointer;margin:0!important}
#solid-sound-upload-form .ss-ff-up{border:0;background:#F59E0B;color:#111}
#solid-sound-upload-form .ss-ff-cov .bt .ss-aic-b{border:1px solid #F59E0B!important;background:transparent!important;color:#F59E0B!important}
#solid-sound-upload-form .ss-ff-c6 .ss-wm-ai{margin:6px 0 14px!important}
#solid-sound-upload-form .ss-ff-c6 p.ss-wm-submit{margin:6px 0 0!important}
/* step bar */
#solid-sound-upload-form .ss-ff-steps{position:sticky;top:0;z-index:50;box-shadow:0 8px 20px rgba(0,0,0,.35);display:flex;gap:6px;margin:0 0 14px;padding:8px;border-radius:14px;background:#0b1220;border:1px solid rgba(255,255,255,.06);overflow-x:auto;scrollbar-width:none}
#solid-sound-upload-form .ss-ff-steps::-webkit-scrollbar{display:none}
#solid-sound-upload-form .ss-wm-ai .chips span{cursor:pointer;transition:background .15s,color .15s}#solid-sound-upload-form .ss-wm-ai .chips span:not(.ok):hover{background:rgba(245,158,11,.18)!important;color:#FCD34D!important}
#solid-sound-upload-form .ss-ff-hl{outline:2px solid #F59E0B!important;outline-offset:6px;border-radius:10px;transition:outline-color .4s}
/* 3 steps (owner 20.11): blocks 3–4 join step 2 and block 6 joins step 3 — one card each, thin lines between */
#solid-sound-upload-form .ss-ff-c2,#solid-sound-upload-form .ss-ff-c3,#solid-sound-upload-form .ss-ff-c5{margin-bottom:0!important;border-bottom:0!important;border-bottom-left-radius:0!important;border-bottom-right-radius:0!important}
#solid-sound-upload-form .ss-ff-c3,#solid-sound-upload-form .ss-ff-c4,#solid-sound-upload-form .ss-ff-c6{border-top:1px solid rgba(255,255,255,.05)!important;border-top-left-radius:0!important;border-top-right-radius:0!important;padding-top:16px!important}
#solid-sound-upload-form.ss-ds-nofmt .ss-ff-c2{border-bottom:1px solid rgba(255,255,255,.08)!important;border-radius:16px!important;margin-bottom:16px!important}
#solid-sound-upload-form .ss-ff-h.ss-ff-sub{margin-bottom:10px}
#solid-sound-upload-form .ss-ff-h.ss-ff-sub b{font-size:15px;color:#CBD5E1;text-transform:uppercase;letter-spacing:.06em}
#solid-sound-upload-form .ss-ff-h.ss-ff-sub small{font-size:13px}#solid-sound-upload-form .ss-ff-h.ss-ff-sub small:empty{display:none}
#solid-sound-upload-form .ss-ff-steps .ss-ff-time{flex:none;align-self:center;margin-left:auto;padding:0 10px;color:#34D399;font:600 13.5px "Exo 2",sans-serif;white-space:nowrap}
@media(max-width:700px){#solid-sound-upload-form .ss-ff-steps .t{display:inline!important}#solid-sound-upload-form .ss-ff-steps .ss-ff-time{display:none}}
/* genre / plugins: <li><input><span> without a label — the whole item is the chip */
html body #solid-sound-upload-form#solid-sound-upload-form .acf-taxonomy-field .acf-checkbox-list>li{display:inline-flex!important;align-items:center!important;gap:8px!important;min-height:38px!important;padding:0 14px!important;border:1px solid rgba(255,255,255,.12)!important;border-radius:10px!important;background:rgba(255,255,255,.03)!important;color:#CBD5E1!important;font:500 14px Roboto,sans-serif!important;cursor:pointer;user-select:none;transition:border-color .15s,background .15s}
html body #solid-sound-upload-form#solid-sound-upload-form .acf-taxonomy-field .acf-checkbox-list>li:hover{border-color:rgba(245,158,11,.5)!important}
html body #solid-sound-upload-form#solid-sound-upload-form .acf-taxonomy-field .acf-checkbox-list>li:has(input:checked){border-color:#F59E0B!important;background:rgba(245,158,11,.12)!important;color:#fff!important}
html body #solid-sound-upload-form#solid-sound-upload-form .acf-taxonomy-field .acf-checkbox-list>li>span{color:inherit!important}
/* 16.12 (creator WavaChop: Genre / Plugins chips looked like «a button inside a button») when the item has a <label>, only the label is the
   chip (one frame with its checkbox); the <li> draws nothing, and a parent term's sub-list sits next to it instead of inside its frame */
html body #solid-sound-upload-form#solid-sound-upload-form .acf-taxonomy-field .acf-checkbox-list li:has(>label){display:contents!important;border:0!important;background:none!important;padding:0!important;min-height:0!important}
html body #solid-sound-upload-form#solid-sound-upload-form .acf-taxonomy-field .acf-checkbox-list li>ul{display:contents!important;margin:0!important;padding:0!important;border:0!important}
html.ss-lite body #solid-sound-upload-form#solid-sound-upload-form .acf-field li,html.ss-lite body #solid-sound-upload-form#solid-sound-upload-form .acf-field label{transition:none!important}
/* Add Product «причесать» (owner 20.11 «всё кривовато, кустарно») — one calm style for every field */
#solid-sound-upload-form#solid-sound-upload-form .acf-field{border:0!important;padding:0!important;margin:0 0 20px!important}
#solid-sound-upload-form#solid-sound-upload-form .acf-label{margin:0 0 8px!important}
#solid-sound-upload-form#solid-sound-upload-form .acf-label label{font:600 15px/1.3 "Exo 2",sans-serif!important;color:#F1F5F9!important;margin:0 0 3px!important}
#solid-sound-upload-form#solid-sound-upload-form .acf-label .description,#solid-sound-upload-form#solid-sound-upload-form .acf-label p{font:400 13px/1.45 Roboto,sans-serif!important;color:#94A3B8!important;min-height:0!important;margin:0!important}
/* choices as light chips, no boxes around them */
#solid-sound-upload-form#solid-sound-upload-form :is(.acf-radio-list,.acf-checkbox-list){display:flex!important;flex-wrap:wrap!important;gap:8px!important;border:0!important;padding:0!important;margin:0!important;background:none!important;box-shadow:none!important}
#solid-sound-upload-form#solid-sound-upload-form :is(.acf-radio-list,.acf-checkbox-list)>li{flex:0 0 auto!important;width:auto!important;margin:0!important;padding:0!important;border:0!important;background:none!important}
#solid-sound-upload-form#solid-sound-upload-form :is(.acf-radio-list,.acf-checkbox-list) label{display:inline-flex!important;align-items:center!important;gap:8px!important;min-height:38px!important;height:auto!important;padding:0 14px!important;border:1px solid rgba(255,255,255,.12)!important;border-radius:10px!important;background:rgba(255,255,255,.03)!important;color:#CBD5E1!important;font:500 14px Roboto,sans-serif!important;box-shadow:none!important;cursor:pointer;transition:border-color .15s,background .15s}
#solid-sound-upload-form#solid-sound-upload-form :is(.acf-radio-list,.acf-checkbox-list) label:hover{border-color:rgba(245,158,11,.5)!important}
#solid-sound-upload-form#solid-sound-upload-form :is(.acf-radio-list,.acf-checkbox-list) label:has(input:checked){border-color:#F59E0B!important;background:rgba(245,158,11,.12)!important;color:#fff!important}
#solid-sound-upload-form#solid-sound-upload-form :is(.acf-radio-list,.acf-checkbox-list) input{width:15px!important;height:15px!important;margin:0!important;accent-color:#F59E0B}
/* «+ Add your own» — a small link under the field, not a big dashed pill */
#solid-sound-upload-form#solid-sound-upload-form .acf-input>.acf-actions{order:5!important;margin:8px 0 0!important}
#solid-sound-upload-form#solid-sound-upload-form a.acf-icon[data-name=add]{height:auto!important;padding:0!important;border:0!important;background:none!important;color:#F59E0B!important;font:600 13px Roboto,sans-serif!important;gap:4px!important}
#solid-sound-upload-form#solid-sound-upload-form a.acf-icon[data-name=add]::before{font-size:15px!important}
#solid-sound-upload-form#solid-sound-upload-form a.acf-icon[data-name=add]:hover{text-decoration:underline!important;background:none!important}
/* selects and inputs: one height, one border */
#solid-sound-upload-form#solid-sound-upload-form .select2-container .select2-selection{min-height:42px!important;height:auto!important;border:1px solid rgba(255,255,255,.12)!important;border-radius:10px!important;background:#0B1220!important;box-shadow:none!important}
#solid-sound-upload-form#solid-sound-upload-form .select2-container .select2-selection--multiple{padding:3px 6px!important}
#solid-sound-upload-form#solid-sound-upload-form :is(input[type=text],input[type=number],input[type=email],textarea,select:not([multiple])){border:1px solid rgba(255,255,255,.12)!important;border-radius:10px!important;background:#0B1220!important;min-height:42px;box-shadow:none!important}
#solid-sound-upload-form#solid-sound-upload-form :is(input,textarea,select):focus{border-color:#F59E0B!important;outline:0!important}
/* sub-sections inside a step: a little more air */
#solid-sound-upload-form#solid-sound-upload-form .ss-ff-card{padding:22px 24px!important}
#solid-sound-upload-form#solid-sound-upload-form .ss-ff-grid{gap:18px 24px!important}
#solid-sound-upload-form#solid-sound-upload-form #ss-kd{border-radius:10px!important;padding:8px 12px!important;font-size:13.5px!important}
/* round 2: no frame around the lists (taxonomy lists sit in .categorychecklist-holder), genre/plugin chips like the rest, selects text centred */
html body #solid-sound-upload-form#solid-sound-upload-form .categorychecklist-holder,html body #solid-sound-upload-form#solid-sound-upload-form .acf-input>ul,html body #solid-sound-upload-form#solid-sound-upload-form .acf-input>div:has(>ul){border:0!important;padding:0!important;margin:0!important;background:none!important;box-shadow:none!important;max-height:none!important;overflow:visible!important}
html body #solid-sound-upload-form#solid-sound-upload-form .acf-field ul li label{display:inline-flex!important;align-items:center!important;gap:8px!important;min-height:38px!important;height:auto!important;padding:0 14px!important;border:1px solid rgba(255,255,255,.12)!important;border-radius:10px!important;background:rgba(255,255,255,.03)!important;color:#CBD5E1!important;font:500 14px Roboto,sans-serif!important;box-shadow:none!important}
html body #solid-sound-upload-form#solid-sound-upload-form .acf-field ul li label:has(input:checked){border-color:#F59E0B!important;background:rgba(245,158,11,.12)!important;color:#fff!important}
html body #solid-sound-upload-form#solid-sound-upload-form .acf-field ul{display:flex!important;flex-wrap:wrap!important;gap:8px!important}
html body #solid-sound-upload-form#solid-sound-upload-form .acf-field ul li{margin:0!important;padding:0!important;border:0!important;background:none!important}
html body #solid-sound-upload-form#solid-sound-upload-form .acf-field ul li input[type=checkbox]{appearance:auto!important;-webkit-appearance:checkbox!important;width:15px!important;height:15px!important;accent-color:#F59E0B;background:none!important;border:0!important}
html body #solid-sound-upload-form#solid-sound-upload-form .select2-selection,html body #solid-sound-upload-form#solid-sound-upload-form .select2-selection *{box-shadow:none!important}
html body #solid-sound-upload-form#solid-sound-upload-form .select2-selection--single .select2-selection__rendered{line-height:40px!important;padding-left:12px!important;color:#E2E8F0!important}
html body #solid-sound-upload-form#solid-sound-upload-form .select2-selection--single .select2-selection__arrow{height:40px!important}
html body #solid-sound-upload-form#solid-sound-upload-form .select2-selection--multiple .select2-search__field{margin:6px 0 0 6px!important;height:26px!important}
/* round 3: genre / mood / plugin checkboxes as chips too; selects without the glow; BPM/Key/Plugins fields on one line */
html body #solid-sound-upload-form#solid-sound-upload-form :is(.ss-ap-genre,.ss-ap-mood,.ss-ap-ext,.ss-ap-dl) .acf-input label{display:inline-flex!important;align-items:center!important;gap:8px!important;min-height:38px!important;padding:0 14px!important;margin:0!important;border:1px solid rgba(255,255,255,.12)!important;border-radius:10px!important;background:rgba(255,255,255,.03)!important;color:#CBD5E1!important;font:500 14px Roboto,sans-serif!important}
html body #solid-sound-upload-form#solid-sound-upload-form :is(.ss-ap-genre,.ss-ap-mood,.ss-ap-ext,.ss-ap-dl) .acf-input label:has(input:checked){border-color:#F59E0B!important;background:rgba(245,158,11,.12)!important;color:#fff!important}
html body #solid-sound-upload-form#solid-sound-upload-form .select2-container,html body #solid-sound-upload-form#solid-sound-upload-form .select2-container *{box-shadow:none!important;filter:none!important;outline:0!important}
html body #solid-sound-upload-form#solid-sound-upload-form .select2-selection--multiple{display:flex!important;align-items:center!important;min-height:42px!important}
html body #solid-sound-upload-form#solid-sound-upload-form .select2-selection--multiple .select2-selection__rendered{display:flex!important;flex-wrap:wrap;align-items:center;margin:0!important;padding:0 6px!important}
html body #solid-sound-upload-form#solid-sound-upload-form .select2-selection--multiple .select2-search__field{margin:0!important;line-height:30px!important;height:30px!important}
html body #solid-sound-upload-form#solid-sound-upload-form .ss-ff-grid .acf-label p,html body #solid-sound-upload-form#solid-sound-upload-form .ss-ff-grid .acf-label .description{min-height:2.9em!important}
#solid-sound-upload-form .ss-ff-steps button{flex:1 0 auto;display:flex;align-items:center;justify-content:center;gap:8px;min-height:40px;padding:0 12px;border:0;border-radius:10px;background:transparent;color:#94A3B8;font:600 14px "Exo 2",sans-serif;cursor:pointer;white-space:nowrap}
#solid-sound-upload-form .ss-ff-steps button:hover{background:rgba(255,255,255,.04);color:#fff}
#solid-sound-upload-form .ss-ff-steps .d{display:inline-flex;align-items:center;justify-content:center;width:24px;height:24px;border-radius:50%;border:1.5px solid #334155;font-size:12.5px;font-weight:800}
#solid-sound-upload-form .ss-ff-steps button.ok{color:#E2E8F0}#solid-sound-upload-form .ss-ff-steps button.ok .d{background:#34D399;border-color:#34D399;color:#062}
@media(max-width:700px){#solid-sound-upload-form .ss-ff-steps .t{display:none}#solid-sound-upload-form .ss-ff-steps button{flex:1 1 0;padding:0}}
/* owner 08.12: sticky «what is done» bar — 7 chips + counter; the whole bar turns green when all is done */
#solid-sound-upload-form .ss-ff-steps button{gap:6px;padding:0 10px;font-size:13.5px}#solid-sound-upload-form .ss-ff-steps button:not(.ok) .d{border-color:#F59E0B;color:#FCD34D;font-size:13px}
#solid-sound-upload-form .ss-ff-steps .ss-ff-time{color:#94A3B8}#solid-sound-upload-form .ss-ff-steps .ss-ff-time .n{color:#F59E0B}#solid-sound-upload-form .ss-ff-steps.all{border-color:rgba(52,211,153,.5)}#solid-sound-upload-form .ss-ff-steps.all .ss-ff-time .n{color:#34D399}
@media(max-width:700px){#solid-sound-upload-form .ss-ff-steps{gap:2px;padding:6px;margin-left:-6px;margin-right:-6px;border-radius:12px}#solid-sound-upload-form .ss-ff-steps button{flex:1 0 auto;flex-direction:column;gap:2px;min-height:44px;padding:2px 6px}#solid-sound-upload-form .ss-ff-steps .t{display:block!important;font-size:10.5px;line-height:1}#solid-sound-upload-form .ss-ff-steps .d{width:22px;height:22px}#solid-sound-upload-form .ss-ff-steps .ss-ff-time{display:flex!important;padding:0 6px;font-size:12px}}
html.ss-lite #solid-sound-upload-form .ss-ff-steps{box-shadow:none}
#solid-sound-upload-form .ss-ff-steps.fix{position:fixed!important;z-index:9990;margin:0!important;box-sizing:border-box}
/* owner 08.12: what is uploaded comes first — one row per file with «Replace» and «Remove»; the drop zone gets smaller once there is something */
#solid-sound-upload-form .ss-ff-c1 .ss-wm-files:not(:empty){display:grid;gap:8px;margin:0 0 12px!important}
#solid-sound-upload-form .ss-wm-files .ss-fr{display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin:0!important;padding:10px 12px;border-radius:12px;background:#0b1220;border:1px solid rgba(255,255,255,.08);color:#E2E8F0;font-size:14px}
#solid-sound-upload-form .ss-wm-files .ss-fr .nm{flex:1 1 180px;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}#solid-sound-upload-form .ss-wm-files .ss-fr .nm b{color:#fff;margin-right:6px}
#solid-sound-upload-form .ss-wm-files .ss-fr img{width:48px!important;height:48px!important;margin:0!important}
#solid-sound-upload-form .ss-wm-files .ss-fr button{height:32px;padding:0 12px;border-radius:8px;border:1px solid rgba(255,255,255,.18);background:#1A2540;color:#fff;font:600 13px "Exo 2",sans-serif;cursor:pointer}
#solid-sound-upload-form .ss-wm-files .ss-fr button.rm{border-color:rgba(248,113,113,.35);color:#FCA5A5;background:transparent}
#solid-sound-upload-form .ss-wm-files .ss-fr audio{flex:1 1 100%;max-width:100%;margin:0!important}
#solid-sound-upload-form .ss-ff-c1 .ss-wm-files{min-width:0;max-width:100%}#solid-sound-upload-form .ss-wm-files .ss-fr{box-sizing:border-box;max-width:100%;min-width:0}
@media(max-width:700px){#solid-sound-upload-form .ss-wm-files .ss-fr{display:grid;grid-template-columns:auto 1fr auto auto;gap:8px}#solid-sound-upload-form .ss-wm-files .ss-fr .nm{white-space:nowrap}#solid-sound-upload-form .ss-wm-files .ss-fr button{padding:0 10px;height:34px}#solid-sound-upload-form .ss-wm-files .ss-fr audio{grid-column:1/-1}#solid-sound-upload-form .ss-wm-files .ss-fr .nm b{display:block;margin:0 0 1px}}
#solid-sound-upload-form .ss-wm-files .ss-fr.miss{color:#94A3B8;border-style:dashed}#solid-sound-upload-form .ss-wm-files .ss-fr.miss button{border-color:rgba(245,158,11,.5);color:#FCD34D}
#solid-sound-upload-form .ss-ff-c1:has(.ss-wm-files .ss-fr:not(.miss)) .ss-wm-drop.ss-ff{padding:14px 14px!important}#solid-sound-upload-form .ss-ff-c1:has(.ss-wm-files .ss-fr:not(.miss)) .ss-wm-drop.ss-ff>small{display:none}

#solid-sound-upload-form.ss-ds-nofmt .ss-ff-card.ss-ff-c2>*:not(.ss-ap-format):not(.ss-ff-h){display:none!important}
#solid-sound-upload-form .ss-ds-first,#solid-sound-upload-form .ss-wm-drop.ss-ff .ss-ff-step{display:none!important}
#solid-sound-upload-form .ss-wm-drop.ss-ff{margin:0}
@media(max-width:600px){#solid-sound-upload-form .ss-ff-card{padding:14px;border-radius:14px}#solid-sound-upload-form .ss-ff-h b{font-size:17px}}
</style>
<script id="ss-ff-js">(function(){
var FF3=<?php echo get_option( 'ss_ff3_on' ) ? 'true' : 'false'; ?>,AJAX=<?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>,N=<?php echo wp_json_encode( wp_create_nonce( 'ss_aic' ) ); ?>;
/* (08.12.2026 owner: «водяной знак Solid Sound на треки автоматически») one file on the server — replace it to change the voice; or option ss_wm_url. Off for everyone: option ss_wm_off */
var LT=<?php echo wp_json_encode( (float) get_option( 'ss_demo_lufs', -9 ) ); ?>; /* 16.12 demo loudness target, LUFS (option ss_demo_lufs) */
var WMURL=<?php echo wp_json_encode( get_option( 'ss_wm_off' ) ? '' : ( get_option( 'ss_wm_url' ) ?: content_url( '/plugins/solid-sound-custom/build/media/watermark/ss-watermark.mp3' ) ) ); ?>;
var form,st,facts={},done={zip:false,mp3:false},aiRan=false,lastZipName='';
function q(s,r){return (r||form).querySelector(s)}function qa(s,r){return [].slice.call((r||form).querySelectorAll(s))}
function F(n){return q('.ss-ap-'+n)}
function norm(s){return String(s||'').toLowerCase().replace(/[^a-z0-9#+]+/g,' ').trim()}
function txt(i){var l=i.closest('label');return norm(l?l.textContent:i.value)}
function mark(w){if(w)w.classList.add('ss-ff-auto')}
function pick(n,test,multi){var w=F(n);if(!w||w.classList.contains('ss-ap-off')&&n!=='format')return false;var hit=false;
 qa('input[type=radio],input[type=checkbox]',w).forEach(function(i){if(hit&&!multi)return;if(test(txt(i))){if(!i.checked)i.click();hit=true}});
 if(!hit){var s=q('select',w);if(s)[].forEach.call(s.options,function(o){if((!hit||multi)&&o.value&&test(norm(o.textContent))){o.selected=true;hit=true;s.dispatchEvent(new Event('change',{bubbles:true}));if(window.jQuery)jQuery(s).trigger('change')}})}
 if(hit)mark(w);return hit}
function empty(n){var w=F(n);if(!w)return false;return !qa('input:checked',w).length&&!qa('select option:checked',w).some(function(o){return o.value})&&!qa('input[type=text],input[type=number]',w).some(function(i){return i.value})}
function setText(n,v){var w=F(n);if(!w||w.classList.contains('ss-ap-off'))return false;var i=q('input[type=text],input[type=number],input:not([type])',w);if(i&&!i.value){i.value=v;i.dispatchEvent(new Event('input',{bubbles:true}));i.dispatchEvent(new Event('change',{bubbles:true}));mark(w);return true}
 return pick(n,function(t){return t===norm(v)})}
function line(k,cls,t){var u=q('ul',st);var li=st.querySelector('[data-k='+k+']');if(!li){li=document.createElement('li');li.setAttribute('data-k',k);u.appendChild(li)}li.className=cls;li.textContent=t;st.classList.add('on')}
/* ---------- checks before sending (owner 19.11: «проверка перед отправкой») ---------- */
function chk(k,ok,t){line('chk-'+k,ok?'ok':'warn',t)}
/* ---------- name (owner 19.11: «продукт нейм — автоматом из файлов, с мп3 превью») ---------- */
function cleanName(s){s=String(s||'').replace(/\.(mp3|wav|zip|rar|7z|als|flp)$/i,'').replace(/[_]+/g,' ').replace(/(\w)-(?=\w)/g,'$1 ')
 .replace(/\b\d{2,3}\s?k?bps\b/ig,'').replace(/\b\d{2,3}\s?bpm\b/ig,'').replace(/\b(demo|preview|watermark(ed)?|wm|master(ed)?|final|mixdown|export|copy|snippet|teaser|full track|full version|full|stereo|24bit|16bit|44k|48k|v\d+|\d{2,3})\b/ig,'')
 .replace(/\(\s*\)|\[\s*\]/g,'').replace(/\s{2,}/g,' ').replace(/^[\s\-–—.]+|[\s\-–—.]+$/g,'').trim();
 return s.replace(/\b([a-z])/g,function(a){return a.toUpperCase()})}
function id3title(buf){var d=new DataView(buf);if(buf.byteLength<10||d.getUint8(0)!==73||d.getUint8(1)!==68||d.getUint8(2)!==51)return '';var v=d.getUint8(3),end=10+((d.getUint8(6)&127)<<21|(d.getUint8(7)&127)<<14|(d.getUint8(8)&127)<<7|(d.getUint8(9)&127)),o=10;
 while(o+10<Math.min(end,buf.byteLength)){var id=String.fromCharCode(d.getUint8(o),d.getUint8(o+1),d.getUint8(o+2),d.getUint8(o+3));var sz=v===4?((d.getUint8(o+4)&127)<<21|(d.getUint8(o+5)&127)<<14|(d.getUint8(o+6)&127)<<7|(d.getUint8(o+7)&127)):d.getUint32(o+4);if(!sz||/[^A-Z0-9]/.test(id))break;
  if(id==='TIT2'){var enc=d.getUint8(o+10),bytes=new Uint8Array(buf,o+11,Math.max(0,sz-1)),t='';try{t=new TextDecoder(enc===1?'utf-16':(enc===2?'utf-16be':(enc===3?'utf-8':'latin1'))).decode(bytes)}catch(e){}return t.replace(/\u0000/g,'').trim()}o+=10+sz}return ''}
var names=[],nameAuto='',namePri=0,PRI={tag:3,mp3:2,zip:1};
function offerName(v,src){v=cleanName(v);if(!v||v.length<2||names.some(function(n){return n[0].toLowerCase()===v.toLowerCase()}))return;names.push([v,src]);
 var nm=q('[name=product_name]');if(!nm)return;
 if(!nm.value.trim()||(nm.value===nameAuto&&PRI[src]>namePri)){nm.value=v;nameAuto=v;namePri=PRI[src];nm.dispatchEvent(new Event('input',{bubbles:true}));nm.dispatchEvent(new Event('change',{bubbles:true}));mark(nm.closest('p'))}
 var li=st.querySelector('[data-k=name]');line('name','ok','Name: ');li=st.querySelector('[data-k=name]');li.textContent='Name: ';
 names.forEach(function(n){var b=document.createElement('button');b.type='button';b.textContent=n[0]+(n[1]==='mp3'?' (from MP3)':(n[1]==='tag'?' (MP3 title)':' (from ZIP)'));b.style.cssText='margin:2px 6px 2px 0;padding:3px 10px;border-radius:999px;border:1px solid '+(nm.value===n[0]?'#F59E0B':'rgba(148,163,184,.4)')+';background:'+(nm.value===n[0]?'#F59E0B':'transparent')+';color:'+(nm.value===n[0]?'#111':'#e2e8f0')+';font-size:13px;cursor:pointer';
  b.onclick=function(){nm.value=n[0];nameAuto=n[0];nm.dispatchEvent(new Event('input',{bubbles:true}));offerName.redraw()};li.appendChild(b)})}
offerName.redraw=function(){var keep=names.slice();names=[];keep.forEach(function(n){names.push(n)});var nm=q('[name=product_name]');var li=st.querySelector('[data-k=name]');if(!li)return;[].forEach.call(li.querySelectorAll('button'),function(b){var on=b.textContent.indexOf(nm.value+' (')===0;b.style.background=on?'#F59E0B':'transparent';b.style.color=on?'#111':'#e2e8f0';b.style.borderColor=on?'#F59E0B':'rgba(148,163,184,.4)'})};
/* ---------- MP3: length, tempo, key (in the browser) ---------- */
function tempo(x,sr){var hop=128,win=1024,env=[];for(var i=0;i+win<x.length;i+=hop){var e=0;for(var j=0;j<win;j+=2)e+=x[i+j]*x[i+j];env.push(Math.log(1e-6+e))}
 var on=new Float64Array(env.length);for(var i=1;i<env.length;i++)on[i]=Math.max(0,env[i]-env[i-1]);var m=0;for(var i=0;i<on.length;i++)m+=on[i];m/=on.length;for(var i=0;i<on.length;i++)on[i]=Math.max(0,on[i]-m);
 var fps=sr/hop;function ac(l){var s=0,li=Math.floor(l),fr=l-li;for(var i=0;i+li+1<on.length;i++)s+=on[i]*(on[i+li]*(1-fr)+on[i+li+1]*fr);return s}
 function sc(b){var l=fps*60/b;return ac(l)+0.5*ac(2*l)+0.5*ac(4*l)+0.25*ac(l/2)}
 var res=[];for(var b=80;b<=180;b+=0.25)res.push([b,sc(b)]);res.sort(function(a,c){return c[1]-a[1]});var best=res[0];
 /* prefer the club range 100-150 when the double/half is nearly as strong */
 var alt=[best[0]/2,best[0]*2,best[0]*2/3,best[0]*3/2].filter(function(b){return b>=100&&b<=150});if(best[0]<100||best[0]>150){alt.forEach(function(b){var s=sc(b);if(s>=best[1]*0.7)best=[b,s]})}
 return Math.round(best[0])}
function feel(x){var s=0,z=0;for(var i=1;i<x.length;i+=7){s+=Math.abs(x[i]);if((x[i]>0)!==(x[i-1]>0))z++}var e=s/(x.length/7),b=z/(x.length/7);return (e>0.18?'loud, energetic':(e>0.09?'medium energy':'calm, quiet'))+', '+(b>0.12?'bright':'warm/dark')+' sound'}
function readMp3(f){line('mp3','wt','Listening to '+f.name+'…');
 f.arrayBuffer().then(function(ab){var tt=id3title(ab.slice(0,Math.min(ab.byteLength,262144)));if(tt)offerName(tt,'tag');offerName(f.name,'mp3');var C=window.AudioContext||window.webkitAudioContext;var ctx=new C();return ctx.decodeAudioData(ab).then(function(buf){ctx.close&&ctx.close();return buf})}).then(function(buf){
  var dur=buf.duration,sr=buf.sampleRate,ch0=buf.getChannelData(0),ch1=buf.numberOfChannels>1?buf.getChannelData(1):ch0;
  var a=Math.floor(Math.min(dur*0.25,30)*sr),b=Math.min(ch0.length,a+Math.floor(45*sr)),x=new Float32Array(b-a);for(var i=a;i<b;i++)x[i-a]=(ch0[i]+ch1[i])/2;
  var bpm=tempo(x,sr),k='',mm=Math.floor(dur/60)+':'+('0'+Math.round(dur%60)).slice(-2);
  facts.preview_length=mm;if(!facts.bpm&&bpm)facts.bpm_from_audio=bpm;facts.sound=feel(x);
  var got=['length '+mm];if(setText('length',mm));
  if(bpm&&empty('bpm')&&setText('bpm',String(bpm)))got.push(bpm+' BPM');
  line('mp3','ok','Preview: '+got.join(' · '));
  if(!f._ssGen){var pk=0,lead=-1,th=0.01;for(var i=0;i<ch0.length;i+=2){var v=Math.max(Math.abs(ch0[i]),Math.abs(ch1[i]));if(v>pk)pk=v;if(lead<0&&v>th)lead=i/sr}
   chk('clip',pk<0.995,pk<0.995?'Preview level is fine.':'Preview hits 0 dB — it may crackle on phones. Export it at −1 dB, or drop the WAV and we make a clean preview.');
   chk('sil',lead<1.5,lead<1.5?'Preview starts right away.':'Preview starts with '+lead.toFixed(1)+' s of silence — buyers skip it. Trim the start.');
   var kb=Math.round(f.size*8/dur/1000);chk('rate',kb>=128||!/\.mp3$/i.test(f.name),kb>=128||!/\.mp3$/i.test(f.name)?'Preview quality is fine.':'Preview is '+kb+' kbps — use 192–320 kbps so it sounds pro.');
   if(dur<30)chk('len',false,'Preview is only '+Math.round(dur)+' s — 45–90 s sells better.')}done.mp3=true;ai()}).catch(function(){line('mp3','no','Could not read the MP3 here (it is still attached).');done.mp3=true;ai()})}
/* ---------- preview from the full track (owner 19.11: «превью из полного трека») ---------- */
var LAME='https://cdn.jsdelivr.net/npm/lamejs@1.2.1/lame.min.js',lameP=null;
function lame(){return lameP||(lameP=new Promise(function(ok,no){var sc=document.createElement('script');sc.src=LAME;sc.onload=function(){ok(window.lamejs)};sc.onerror=no;document.head.appendChild(sc)}))}
var full=null;
/* ---------- watermark: the «Solid Sound» voice at 0:05, then every 20 s (voice 0.9, track 0.85 under it) ---------- */
var wmP={};function wmOn(){var c=document.getElementById('ss-wm-on');return !!WMURL&&(!c||c.checked)}
function wmVoice(sr){return wmP[sr]||(wmP[sr]=fetch(WMURL).then(function(r){return r.arrayBuffer()}).then(function(ab){var C=window.AudioContext||window.webkitAudioContext,ctx;try{ctx=new C({sampleRate:sr})}catch(e){ctx=new C()}return ctx.decodeAudioData(ab).then(function(b){ctx.close&&ctx.close();
 var v=b.getChannelData(0),k=b.sampleRate/sr;if(k===1)return v;var o=new Float32Array(Math.floor(v.length/k));for(var i=0;i<o.length;i++)o[i]=v[Math.floor(i*k)];return o})}).catch(function(){wmP[sr]=null;return null}))}
function wmAt(v,t,sr){if(!v)return null;var k=t-5*sr;if(k<0)return null;var i=k%(20*sr);return i<v.length?v[i]:null}
function encMp3(lj,v,sr,n,get,kb){var enc=new lj.Mp3Encoder(2,sr,kb||192),out=[],B=1152,l=new Int16Array(B),r=new Int16Array(B),lr=[0,0];
 for(var p=0;p<n;p+=B){var m=Math.min(B,n-p);if(m<B){l=new Int16Array(m);r=new Int16Array(m)}for(var j=0;j<m;j++){var t=p+j;get(t,lr);var w=wmAt(v,t,sr);if(w!==null){lr[0]=lr[0]*0.85+w*0.9;lr[1]=lr[1]*0.85+w*0.9}l[j]=Math.max(-32768,Math.min(32767,lr[0]*32767));r[j]=Math.max(-32768,Math.min(32767,lr[1]*32767))}var mp=enc.encodeBuffer(l,r);if(mp.length)out.push(new Uint8Array(mp))}
 var end=enc.flush();if(end.length)out.push(new Uint8Array(end));return out}
/* 16.12 (owner: «демка создавалась автоматом и показывалась там, где нужно») the waveform of the demo is drawn here, in the
   creator's browser, from the same samples that go into the MP3 (200 bars, the site player's format) and saved with the product
   (hidden ss_peaks / ss_pdur) — visitors then never download the MP3 just to draw it, and the server computes nothing */
function demoPeaks(n,get,d){var A='0123456789abcdefghijklmnopqrstuvwxyz',N=200,step=n/N,r=[],mx=0,lr=[0,0];
 for(var i=0;i<N;i++){var s=0,c=0,b=Math.floor(i*step),e=Math.floor((i+1)*step);for(var j=b;j<e;j+=4){get(j,lr);s+=lr[0]*lr[0]+lr[1]*lr[1];c+=2}var v=c?Math.sqrt(s/c):0;r.push(v);if(v>mx)mx=v}
 var w=r.map(function(v){return A[Math.max(1,Math.round(Math.max(0,Math.min(1,Math.pow(v/(mx||1),1.6)))*35))]}).join('');
 [['ss_peaks',w],['ss_pdur',String(Math.round(d*10)/10)]].forEach(function(x){var h=form.querySelector('input[name='+x[0]+']');if(!h){h=document.createElement('input');h.type='hidden';h.name=x[0];form.appendChild(h)}h.value=x[1]})}
/* 16.12 (owner: «громкость как у наших шаблонов — везде громкая, одинаковая») every demo is brought to LT LUFS integrated
   (BS.1770, SSAudio.loudness) with a look-ahead limiter at about −1 dBTP: gain up to +12 dB (or down), the limiter sees 5 ms
   ahead (running max over the window) and releases over ~60 ms; the ceiling is −2.2 dBFS so the 160 kbps MP3 stays under −1 dBTP.
   Returns {get, lufs_in}; get(t, lr) must be called with t = 0, 1, 2… in order (that is how encMp3 / demoPeaks read). */
function loudGet(c0,c1,sr){var li=null;try{if(window.SSAudio&&window.SSAudio.loudness)li=window.SSAudio.loudness([c0,c1],sr).lufs}catch(e){}
 var gdb=(li==null||li<=-69)?0:Math.max(-12,Math.min(12,LT-li)),G=Math.pow(10,gdb/20),C=Math.pow(10,-2.2/20),N=c0.length,W=Math.max(1,Math.round(sr*0.005)),rel=1-Math.exp(-1/(sr*0.06)),
  K=W+2;
 function pk(i){return Math.max(Math.abs(c0[i]),Math.abs(c1[i]))*G}
 function make(){var dq=new Int32Array(K),dh=0,dt=0,next=0,g=1;return function(t,lr){var lim=Math.min(N-1,t+W);
  while(next<=lim){var v=pk(next);while(dt>dh&&pk(dq[(dt-1)%K])<=v)dt--;dq[dt%K]=next;dt++;next++}
  while(dt>dh&&dq[dh%K]<t)dh++;var m=dt>dh?pk(dq[dh%K]):0,req=m>C?C/m:1;g=req<g?req:g+(req-g)*rel;
  var a=c0[t]*G*g,b=c1[t]*G*g;lr[0]=a>C?C:(a<-C?-C:a);lr[1]=b>C?C:(b<-C?-C:b)}}
 /* the limiter takes some loudness away: measure the limited result and make it up (4 more passes at most, ±0.3 LU) */
 if(li!=null&&li>-69){var o0=new Float32Array(N),o1=new Float32Array(N),lr=[0,0];
  for(var it=0;it<4;it++){var f=make();for(var t=0;t<N;t++){f(t,lr);o0[t]=lr[0];o1[t]=lr[1]}var lo=null;try{lo=window.SSAudio.loudness([o0,o1],sr).lufs}catch(e){}
   if(lo==null||Math.abs(LT-lo)<0.3)break;var add=Math.max(-6,Math.min(6,LT-lo));if(gdb+add>14)add=14-gdb;if(add<=0.05&&add>=-0.05)break;gdb+=add;G=Math.pow(10,gdb/20)}
  o0=o1=null}
 return {make:make,lufs_in:li,gain_db:gdb}}
/* 16.12 (owner: «пускай длинный трек будет просто с водяным знаком») the demo is the WHOLE track: WAV / AIFF / FLAC / MP3 are decoded
   once here, the «Solid Sound» voice watermark goes on (when the switch is on), and it is encoded as a light 160 kbps MP3. No cutting.
   The same buffer gives tempo, length and the waveform (demoPeaks). An MP3 with the watermark switched off is uploaded as it is. */
function fullDemo(f){var isMp=/\.mp3$/i.test(f.name);line('mp3','wt',(wmOn()?'Adding the Solid Sound watermark to ':'Making the demo from ')+f.name+'…');
 return f.arrayBuffer().then(function(ab){var C=window.AudioContext||window.webkitAudioContext;var ctx=new C();return ctx.decodeAudioData(ab).then(function(b){ctx.close&&ctx.close();return b})}).then(function(buf){
  var sr=buf.sampleRate,c0=buf.getChannelData(0),c1=buf.numberOfChannels>1?buf.getChannelData(1):c0,LG=loudGet(c0,c1,sr);
  full={f:f,buf:buf,start:0};readMp3Buf(buf,f);demoPeaks(c0.length,LG.make(),buf.duration);
  var hl=form.querySelector('input[name=ss_lufs]');if(!hl){hl=document.createElement('input');hl.type='hidden';hl.name='ss_lufs';form.appendChild(hl)}hl.value=String(LT);
  if(isMp&&!wmOn()&&Math.abs(LG.gain_db)<1){hl.value=LG.lufs_in!=null?String(LG.lufs_in):'';line('mp3','ok','Demo: your whole MP3, as it is.');return f}
  return Promise.all([lame(),wmOn()?wmVoice(sr):null]).then(function(a){if(wmOn()&&!a[1]&&isMp)throw 0;var out=encMp3(a[0],a[1],sr,c0.length,LG.make(),160);
   var nm=(cleanName(f.name)||'demo').replace(/[^\w\-]+/g,'-')+(a[1]?'-wm':'-demo')+'.mp3',file=new File(out,nm,{type:'audio/mpeg'});file._ssGen=1;
   var mm=Math.floor(buf.duration/60)+':'+('0'+Math.floor(buf.duration%60)).slice(-2);
   line('mp3','ok','Demo: the whole track ('+mm+')'+(a[1]?', with the «Solid Sound» watermark at 0:05 and every 20 s':'')+(LG.lufs_in!=null?', loudness '+LT+' LUFS like the other demos.':'.'));
   var li=st.querySelector('[data-k=mp3]'),box=document.getElementById('ss-ff-pv');if(li){if(!box){box=document.createElement('div');box.id='ss-ff-pv';li.appendChild(box)}box.innerHTML='';var au=document.createElement('audio');au.controls=true;au.preload='none';au.src=URL.createObjectURL(file);box.appendChild(au)}
   return file})
 }).catch(function(){if(isMp){line('mp3','no','Could not add the watermark here — the demo is uploaded as it is.');return f}line('mp3','no','Could not read this file here — please export an MP3 of the track.');return null})}
function readMp3Buf(buf,f){/* tempo + length from the full track */var dur=buf.duration,sr=buf.sampleRate,ch0=buf.getChannelData(0),ch1=buf.numberOfChannels>1?buf.getChannelData(1):ch0;var a=Math.floor(Math.min(dur*0.25,30)*sr),b=Math.min(ch0.length,a+Math.floor(45*sr)),x=new Float32Array(b-a);for(var i=a;i<b;i++)x[i-a]=(ch0[i]+ch1[i])/2;
 var bpm=tempo(x,sr);facts.track_length=Math.floor(dur/60)+':'+('0'+Math.round(dur%60)).slice(-2);facts.sound=feel(x);if(bpm&&empty('bpm')&&setText('bpm',String(bpm)))facts.bpm_from_audio=bpm;setText('length',facts.track_length);window.__ssFFmp3=1;done.mp3=true;ai()}
/* ---------- ZIP: project type, other DAWs, FL tempo/version ---------- */
var DAW=[[/\.als$/,'Ableton Live',/ableton/],[/\.flp$/,'FL Studio',/fl studio/],[/\.logicx(\/|$)/,'Logic Pro',/logic/],[/\.cpr$/,'Cubase',/cubase/],[/\.song$/,'Studio One',/studio one/],[/\.bwproject$/,'Bitwig Studio',/bitwig/],[/\.reason$/,'Reason',/reason/]];
function flp(buf){var d=new DataView(buf),o=0,r={};if(String.fromCharCode(d.getUint8(0),d.getUint8(1),d.getUint8(2),d.getUint8(3))!=='FLhd')return r;o=8+d.getUint32(4,true);o+=8;
 while(o<buf.byteLength){var id=d.getUint8(o++),v;if(id<64){o+=1}else if(id<128){o+=2}else if(id<192){v=d.getUint32(o,true);o+=4;if(id===156)r.bpm=Math.round(v/1000)}else{var len=0,sh=0,b;do{b=d.getUint8(o++);len|=(b&127)<<sh;sh+=7}while(b&128);if(id===199){var t='';for(var i=0;i<len-1;i++)t+=String.fromCharCode(d.getUint8(o+i));r.ver=t}o+=len}if(r.bpm&&r.ver)break}return r}
document.addEventListener('ss:zip',function(e){var x=e.detail,es=x.entries||[],names=es.map(function(z){return z.name.toLowerCase()}).filter(function(n){return !/__macosx|(^|\/)\._|backup\//.test(n)});
 var daw=null,proj=null;DAW.forEach(function(d){if(daw)return;var n=names.filter(function(nm){return d[0].test(nm)})[0];if(n){daw=d;proj=n}});
 var cnt={wav:0,pre:0,mid:0};names.forEach(function(n){if(/\.(wav|aif|aiff|flac)$/.test(n))cnt.wav++;else if(/\.(fxp|fxb|vital|vitalbank|nmsv|adv|adg|h2p|serumpreset|ksd|nksf)$/.test(n))cnt.pre++;else if(/\.midi?$/.test(n))cnt.mid++});
 var fmt=daw?'template':(cnt.pre>=3?'preset':(cnt.wav>=5?'sample':''));
 facts.files_in_zip=names.length+' files'+(cnt.wav?', '+cnt.wav+' audio':'')+(cnt.pre?', '+cnt.pre+' presets':'')+(cnt.mid?', '+cnt.mid+' MIDI':'');
 if(daw)facts.daw=daw[1];if(x.als){if(x.als.live)facts.daw_version='Ableton Live '+x.als.live;if(x.als.bpm)facts.bpm=x.als.bpm;if(x.als.scale)facts.key=x.als.scale;if(x.als.plugins)facts.plugins=x.als.plugins.length?x.als.plugins.join(', '):'no external plugins'}
 if(x.file)offerName(x.file,'zip');if(x.als&&x.als.alsName)offerName(x.als.alsName,'zip');
 var got=[];
 if(fmt&&!qa('input:checked',F('format')||form).length){if(pick('format',function(t){return fmt==='template'?/^templates?$/.test(t):(fmt==='preset'?/preset/.test(t):/sample/.test(t))}))got.push(fmt==='template'?'Template':(fmt==='preset'?'Presets':'Sample pack'))}
 if(daw&&pick('daw',function(t){return daw[2].test(t)}))got.push(daw[1]);
 if(fmt==='template'||daw)chk('proj',!!proj,proj?'Project file found ('+proj.split('/').pop()+').':'No project file (.als, .flp…) in the ZIP.');
 if(x.als&&x.als.files){var have={};names.forEach(function(n){have[n.split('/').pop()]=1});var miss=x.als.files.filter(function(b){return !have[b.toLowerCase()]});chk('smp',!miss.length,miss.length?miss.length+' sample'+(miss.length>1?'s':'')+' used in the project '+(miss.length>1?'are':'is')+' not in the ZIP ('+miss.slice(0,3).join(', ')+(miss.length>3?'…':'')+'). Buyers would hear silence — in Ableton use File → Collect All and Save, then zip again.':'All samples the project uses are in the ZIP.')}
 if(x.zip&&x.zip.size>1.5e9)chk('size',false,'The ZIP is '+(x.zip.size/1e9).toFixed(1)+' GB — big downloads fail on slow internet. Remove unused samples or backups.');
 var after=function(){
  if(x.box){[].forEach.call(x.box.querySelectorAll('.r'),function(rw){var l=rw.querySelector('.l');if(l&&l.textContent==='Name')rw.remove()}); /* names are offered in our list (MP3 first) */
   var all=x.box.querySelector('.all');var n=x.box.querySelector('.n');if(n)n.textContent='We filled these in from your project — tap a chip to change it. Every field stays editable.';if(all&&!all._auto){all._auto=1;all.click()}}
  line('zip','ok','Project: '+(got.length?got.join(' · '):'read')+(facts.files_in_zip?' · '+facts.files_in_zip:''));done.zip=true;ai()};
 if(daw&&daw[1]==='FL Studio'&&x.zip&&x.readEntry){var en=es.filter(function(z){return /\.flp$/i.test(z.name)})[0];x.readEntry(x.zip,en).then(function(b){var r=flp(b);if(r.bpm){facts.bpm=r.bpm;if(empty('bpm'))setText('bpm',String(r.bpm))&&got.push(r.bpm+' BPM')}if(r.ver){facts.daw_version='FL Studio '+r.ver;var maj=r.ver.split('.')[0];setTimeout(function(){if(pick('version',function(t){return t.indexOf('fl studio '+maj)===0}))got.push('FL Studio '+maj)},60)}setTimeout(after,120)}).catch(after)}
 else setTimeout(after,60)});
/* ---------- AI: genres, moods, tags, then the description ---------- */
function labels(n){var w=F(n);if(!w)return [];var a=qa('input[type=checkbox],input[type=radio]',w).map(function(i){var l=i.closest('label');return (l?l.textContent:'').trim()});var s=q('select',w);if(s)a=a.concat([].map.call(s.options,function(o){return o.value?o.textContent.trim():''}));return a.filter(Boolean)}
function ai(){if(aiRan||!(done.zip||done.mp3))return;if(!done.zip&&lastZipName)return;if(!done.mp3&&window.__ssFFmp3)return;aiRan=true;
 /* (08.12 owner) only a track, no ZIP → it is Music */
 if(!lastZipName&&done.mp3&&!qa('input:checked',F('format')||form).length&&pick('format',function(t){return /music/.test(t)}))line('fmt','ok','Type: Music (a track without a project ZIP).');
 line('ai','wt','AI is choosing genre, mood and tags…');
 var f=window.ssAicFacts?window.ssAicFacts(form):{};for(var k in facts)if(!f[k])f[k]=facts[k];if(lastZipName)f.zip_name=lastZipName;
 var o={genre:labels('genre'),mood:labels('mood'),tag:labels('tag')};var fd=new FormData();fd.append('action','ss_aic_tags');fd.append('n',N);fd.append('f',JSON.stringify(f));fd.append('o',JSON.stringify(o));
 fetch(AJAX,{method:'POST',credentials:'same-origin',body:fd}).then(function(r){return r.json()}).then(function(j){if(!(j&&j.success)){line('ai','no','AI: '+((j&&j.data&&j.data.m)||'not available now')+' — pick genre and mood yourself.');return}
  var d=j.data,got=[];['genre','mood','tag'].forEach(function(n){(d[n]||[]).forEach(function(v){if(pick(n,function(t){return t===norm(v)},true))got.push(v)})});
  line('ai',got.length?'ok':'no',got.length?'AI picked: '+got.join(', '):'AI was not sure — pick genre and mood yourself.');
  autopilot();
 }).catch(function(){line('ai','no','AI is busy — pick genre and mood yourself.');autopilot()})}
/* ---------- «two clicks» (owner 19.11): description, price and cover are filled too; the creator only checks and sends ---------- */
function waitFor(test,ms){return new Promise(function(res){var t0=Date.now();(function tick(){var r=test();if(r)return res(r);if(Date.now()-t0>ms)return res(null);setTimeout(tick,400)})()})}
var auto=false;
function autopilot(){if(auto)return;auto=true;var jobs=[];
 var desc=q('[name=product_description]'),nm=q('[name=product_name]');
 if(desc&&!desc.value.trim()&&nm&&nm.value.trim()){var b=qa('.ss-aic-b').filter(function(x){return /write with ai|new versions/i.test(x.textContent)})[0];if(b){line('desc','wt','AI is writing the description…');b.click();
  jobs.push(waitFor(function(){var u=qa('.ss-aic-pick .ss-aic-card .use:not([disabled])');return u.length>=2||(u.length&&!qa('.ss-aic-pick .ss-aic-card .t').some(function(t){return t.textContent==='…'}))?u:null},45000).then(function(u){if(!u){line('desc','no','Description: AI is slow — write it or press “Write with AI”.');return}if(desc.value.trim())return;var pick=u.filter(function(x){return /detailed/i.test(x.closest('.ss-aic-card').querySelector('b').textContent)})[0]||u[0];pick.click();mark(desc.closest('p'));line('desc','ok','Description written — 2 other versions are under it if you prefer.')}))}}
 var pr=q('[name=product_price]');if(pr&&!pr.value){jobs.push(waitFor(function(){var c=qa('.ss-aic-pr .ss-aic-c');return c.length?c:null},8000).then(function(c){if(!c||pr.value)return;(c[Math.floor((c.length-1)/2)]||c[0]).click();mark(pr.closest('p'));line('price','ok','Price set like similar products: '+pr.value+' — change it if you want.')}))}
 var img=q('[name=product_image]');if(img&&!(img.files&&img.files.length)){var cb=qa('.ss-aic-b').filter(function(x){return /cover with ai/i.test(x.textContent)})[0];if(cb&&nm&&nm.value.trim()){line('cover','wt','No cover yet — AI is painting one (10–30 s)…');cb.click();
  jobs.push(waitFor(function(){var bx=q('.ss-aic-cv.on');return bx&&bx.querySelector('.th .tb')?bx:null},60000).then(function(bx){if(!bx){line('cover','no','Cover: AI is slow — drop your own picture or try again.');return}if(img.files&&img.files.length)return;setTimeout(function(){var u=bx.querySelector('.use');if(u)u.click();line('cover','ok','AI made a cover — 2 more options and your text are above, or drop your own picture.')},700)}))}}
 Promise.all(jobs).then(function(){line('ready','ok','Ready. Check the form and press “Send for review”.');var sb=q('.ss-wm-save');if(sb)sb.classList.add('ss-ff-go')})}
/* ---------- layout: files first ---------- */
function init(){form=document.getElementById('solid-sound-upload-form');if(!form||form.dataset.ff)return !!form;var drop=q('.ss-wm-drop'),files=q('.ss-wm-files'),body=q('.ss-wm-body');if(!drop||!body)return false;form.dataset.ff=1;
 drop.classList.add('ss-ff');drop.querySelector('b').textContent='Drop your files — we fill in the rest';var sm=drop.querySelector('small');if(sm)sm.textContent='Project ZIP, the full track (WAV — we cut the preview) or your MP3 preview, and a cover. We read the DAW, version, tempo, key (Ableton), plugins and length, and AI suggests genre, mood, tags and a description. You check and change anything.';
 var tag=document.createElement('span');tag.className='ss-ff-step';tag.textContent='STEP 1';drop.insertBefore(tag,drop.firstChild);
 st=document.createElement('div');st.id='ss-ff-st';st.innerHTML='<ul></ul>';
 body.insertBefore(drop,body.firstChild);if(files)body.insertBefore(files,drop.nextSibling);body.insertBefore(st,(files||drop).nextSibling);
 var zf=document.getElementById('ss-zf');if(zf)body.insertBefore(zf,st.nextSibling);
 /* six steps, in the order top marketplaces use (owner 20.11 «блоки по логике, как у топовых магазинов, удобно для автора»):
    1 files → 2 what you're selling → 3 sound details → 4 cover → 5 name & description → 6 price & send, with a step bar on top.
    Steps 2–6 open after the files (or «fill it in by hand»); 3–6 after the type is chosen. */
 if(!/[?&]ss_ff4=0/.test(location.search)){
 function card(c,num,t,sub){var d=document.createElement('div');d.className='ss-ff-card '+c;d.innerHTML='<div class="ss-ff-h'+(num?'" data-n="'+num+'"':' ss-ff-sub"')+'><div><b></b><small></small></div></div>';d.querySelector('b').textContent=t;d.querySelector('small').textContent=sub;return d}
 /* owner 20.11 «не пугай людей 6-ю пунктами — всё должно говорить, что быстро и легко»: 3 steps for the eye
    (1 files · 2 check what we filled in = type + sound + cover · 3 name, price & publish); the 6 blocks stay inside */
 var c1=card('ss-ff-c1','1','Drop your files','ZIP, WAV or MP3 and a cover — we fill in the rest for you.'),
     c2=card('ss-ff-c2','2','Check what we filled in','Usually nothing to change — about a minute.'),
     c3=card('ss-ff-c3','','Sound',''),
     c4=card('ss-ff-c4','','Cover','Square, 1000×1000 or larger — yours, or one from AI.'),
     c5=card('ss-ff-c5','3','Name, price & publish','AI wrote the name and text from your files — tweak if you like, set a price, send.'),
     c6=card('ss-ff-c6','','Price','You set the price. You get 75% of each sale for your first 12 months, then 50%.');
 var CS=[c1,c2,c3,c4,c5,c6];CS.forEach(function(c,i){body.insertBefore(c,i?CS[i-1].nextSibling:body.firstChild)});
 [files,drop,st,zf,document.getElementById('ss-az')].forEach(function(x){if(x)c1.appendChild(x)}); /* owner 08.12: what is uploaded — first */
 var man=document.createElement('button');man.type='button';man.className='ss-ff-man';man.textContent='No files yet? Fill it in by hand →';c1.appendChild(man);
 /* owner 08.12: «после загрузки картинки страница уезжает вниз, а я ещё не все файлы подгрузил» — files never scroll the page;
    only «Fill it in by hand» scrolls to step 2 (stay=1 → open the cards, keep the place) */
 function open2(stay){if(form.classList.contains('ss-ff-has'))return;form.classList.add('ss-ff-has');CS.slice(1).forEach(function(c){c.classList.add('ss-ff-in')});if(stay!==1)setTimeout(function(){c2.scrollIntoView({behavior:'smooth',block:'start'})},250);steps()}
 window.__ssFFopen=open2;man.onclick=function(){open2()};
 /* back from a failed send or editing: the form already has data — show everything */
 if((q('[name=product_name]')||{}).value||q('.ss-ap-format input:checked'))form.classList.add('ss-ff-has');
 function P(sel){var e=q(sel);return e?e.closest('p')||e:null}
 [F('format'),F('daw'),F('version')].forEach(function(x){if(x)c2.appendChild(x)});
 var grid=document.createElement('div');grid.className='ss-ff-grid';c3.appendChild(grid);
 [q('.ss-wm-row'),q('.ss-wm-row2')].forEach(function(r){if(r)grid.appendChild(r)}); /* rows stay (other scripts look for them), the grid lays out their fields */
 [F('genre'),F('mood'),F('tag')].forEach(function(x){if(x)c3.appendChild(x)});
 /* step 4: a real «Upload your cover» button (the image goes through the same drop-zone route) + the AI cover button + preview */
 var cv=document.createElement('div');cv.className='ss-ff-cov';cv.innerHTML='<div class="pv" aria-live="polite"><span>No cover yet</span></div><div class="bt"><button type="button" class="ss-ff-up">Upload your cover</button></div>';
 var pick=document.createElement('input');pick.type='file';pick.accept='image/jpeg,image/png,image/webp';pick.hidden=true;cv.appendChild(pick);c4.appendChild(cv);
 cv.querySelector('.ss-ff-up').onclick=function(){pick.click()};
 function prev(f){if(!f||!/^image\//.test(f.type))return;var pv=cv.querySelector('.pv');pv.innerHTML='';var im=new Image();im.alt='Cover';im.src=URL.createObjectURL(f);pv.appendChild(im);cv.querySelector('.ss-ff-up').textContent='Change cover';steps()}
 pick.onchange=function(){var f=pick.files&&pick.files[0],mi=q('input[type=file][multiple]');if(!f)return;prev(f);
  if(mi&&window.DataTransfer){var dt=new DataTransfer();dt.items.add(f);mi.files=dt.files;mi.dispatchEvent(new Event('change',{bubbles:true}))}else{var pi=q('[name=product_image]');if(pi&&window.DataTransfer){var d2=new DataTransfer();d2.items.add(f);pi.files=d2.files;pi.dispatchEvent(new Event('change',{bubbles:true}))}}};
 form.addEventListener('change',function(e){var t=e.target;if(t&&t.name==='product_image'&&t.files&&t.files[0])prev(t.files[0])},true);
 form.addEventListener('drop',function(e){var fl=e.dataTransfer&&e.dataTransfer.files;[].forEach.call(fl||[],function(f){if(/^image\//.test(f.type))prev(f)})},true);
 (function(){var mi=q('input[type=file][multiple]');if(mi)mi.addEventListener('change',function(){[].forEach.call(mi.files||[],function(f){if(/^image\//.test(f.type))prev(f)})})})();
 [P('[name=product_name]'),P('[name=product_description]')].forEach(function(x){if(x)c5.appendChild(x)});
 [P('[name=product_price]'),q('.ss-wm-ai'),q('p.ss-wm-submit')].forEach(function(x){if(x)c6.appendChild(x)});
 /* the AI cover button and its box are added by another script: bring them next to «Upload your cover» */
 var tries=0;(function cov(){var b=qa('.ss-aic-b').filter(function(x){return /cover/i.test(x.textContent)})[0],bx=q('.ss-aic-cv');if(b&&bx){cv.querySelector('.bt').appendChild(b);cv.parentNode.insertBefore(bx,cv.nextSibling);return}if(++tries<25)setTimeout(cov,300)})();
 /* an AI cover that gets chosen lands in the product image: show it too */
 new MutationObserver(function(){var im=q('.ss-aic-cv .on img,.ss-aic-cv img.sel');if(im){var pv=cv.querySelector('.pv');if(!pv.querySelector('img')||pv.querySelector('img').src!==im.src){pv.innerHTML='';var c=im.cloneNode();pv.appendChild(c);steps()}}}).observe(c4,{subtree:true,attributes:true,attributeFilter:['class']});
 /* the step bar (owner 08.12 «полоса прогресса всегда перед собой, липкая; что сделано, что нет; клацнул — перекинуло куда нужно»):
    one chip per thing to do, sticks under the site header, a tap jumps to the field and lights it up */
 var IT=[['cover','🖼','Cover'],['zip','📦','Project'],['mp3','🎵','Demo'],['type','🏷','Type'],['genre','🎚','Genre'],['name','✍','Name & text'],['price','€','Price']],
     nav=document.createElement('nav');nav.className='ss-ff-steps';nav.setAttribute('aria-label','What is done');
 nav.innerHTML=IT.map(function(x){return '<button type="button" data-k="'+x[0]+'"><span class="d">'+x[1]+'</span><span class="t">'+x[2]+'</span></button>'}).join('')+'<span class="ss-ff-time"><b class="n">0</b>/<i class="m">7</i></span>';
 body.parentNode.insertBefore(nav,body);
 function fmtV(){var r=q('.ss-ap-format input:checked');if(r)return r.value;var sl=q('.ss-ap-format select');return sl?sl.value:''}
 function target(k){return k==='cover'?c4:k==='zip'||k==='mp3'?c1:k==='type'?F('format'):k==='genre'?F('genre'):k==='name'?P('[name=product_name]'):P('[name=product_price]')}
 nav.addEventListener('click',function(e){var b=e.target.closest&&e.target.closest('button[data-k]');if(!b)return;var k=b.getAttribute('data-k');if(k!=='zip'&&k!=='mp3'&&k!=='cover')open2(1);else if(k==='cover')open2(1);
  var t=target(k);if(!t||!t.offsetParent){t=F('format')||c1}var y=t.getBoundingClientRect().top+scrollY-(parseFloat(nav.style.top)||0)-nav.offsetHeight-12;scrollTo({top:y,behavior:'smooth'});
  t.classList.add('ss-ff-hl');setTimeout(function(){t.classList.remove('ss-ff-hl')},1800)});
 function has(w){if(!w)return false;if(w.querySelector('input[type=checkbox]:checked,input[type=radio]:checked'))return true;var sl=w.querySelector('select');if(sl&&[].some.call(sl.options,function(o){return o.selected&&o.value}))return true;var t=w.querySelector('input[type=text],input[type=number]');return !!(t&&t.value.trim())}
 function steps(){var nm=q('[name=product_name]'),ds=q('[name=product_description]'),pr=q('[name=product_price]'),pf=q('[name=product_file]'),mp=q('.ss-ap-mp3 textarea'),fl=q('.ss-wm-files'),fv=fmtV();
  var music=fv==='145',ok={cover:!!cv.querySelector('.pv img'),zip:!!(pf&&pf.files&&pf.files.length)||!!(fl&&fl.querySelector('.ss-fr[data-k=z]:not(.miss)')),mp3:/\.mp3/i.test(mp?mp.value:''),type:!!fv,genre:has(F('genre')),name:!!(nm&&nm.value.trim()&&ds&&ds.value.trim().length>20),price:!!(pr&&+pr.value>0)},n=0,m=0;
  [].forEach.call(nav.querySelectorAll('button'),function(b,i){var k=b.getAttribute('data-k'),skip=k==='zip'&&music;b.hidden=skip;if(skip)return;m++;if(ok[k])n++;b.classList.toggle('ok',ok[k]);b.querySelector('.d').textContent=ok[k]?'✓':IT[i][1]});
  nav.querySelector('.n').textContent=n;nav.querySelector('.m').textContent=m;nav.classList.toggle('all',n===m)}
 /* stick right under whatever is fixed at the top (site header, WP admin bar) */
 function stick(){/* 08.12 iPhone: the site header was not found by class — take whatever fixed/sticky box covers the top of the screen */
  /* 09.12 desktop: the WP admin bar (0–32) and the site header under it (32–104) are stacked — look again just below
     each layer found, so the bar sticks under the LOWEST fixed layer, not behind the site header */
  var y=0,seen=[],py=-1;for(var k=0;k<4&&y!==py;k++){py=y;[3,Math.round(innerWidth/2),innerWidth-3].forEach(function(x){(document.elementsFromPoint?document.elementsFromPoint(x,py+2):[document.elementFromPoint(x,py+2)]).forEach(function(e){if(!e||nav.contains(e))return;while(e&&e!==document.body&&e!==document.documentElement){var cs=getComputedStyle(e);if((cs.position==='fixed'||cs.position==='sticky')&&seen.indexOf(e)<0&&!e.contains(nav)){seen.push(e);var r=e.getBoundingClientRect();if(r.top<=py+2&&r.bottom>y&&r.bottom<260)y=r.bottom}e=e.parentElement}})})}
  var ab=document.getElementById('wpadminbar');if(ab){var ar=ab.getBoundingClientRect();if(getComputedStyle(ab).position==='fixed'&&ar.bottom>y)y=ar.bottom}nav.style.top=Math.round(y)+'px'}
 /* (owner 08.12: «на телефоне липкая панель не прилепливается») a parent of the form clips overflow on phones, so
    position:sticky does nothing there — when the bar's place scrolls under the header, the bar becomes position:fixed
    (a placeholder keeps the page from jumping). Browser only, no server requests. */
 var ph=document.createElement('div');ph.className='ss-ff-ph';nav.parentNode.insertBefore(ph,nav);
 function fx(){var t=parseFloat(nav.style.top)||0,r=ph.getBoundingClientRect(),on=r.top<t;if(on!==nav.classList.contains('fix')){var mb=on?parseFloat(getComputedStyle(nav).marginBottom)||0:0;nav.classList.toggle('fix',on);ph.style.height=on?(nav.offsetHeight+mb)+'px':'0' /* 09.12: + the bar's bottom margin, or the page jumps 14 px */}if(on){nav.style.left=r.left+'px';nav.style.width=r.width+'px'}else{nav.style.left='';nav.style.width=''}}
 var tq=0;function tf(){if(tq)return;tq=1;requestAnimationFrame(function(){tq=0;stick();fx()})}addEventListener('scroll',tf,{passive:true});addEventListener("resize",tf);stick();
 form.addEventListener('input',function(){requestAnimationFrame(steps)});form.addEventListener('change',function(){requestAnimationFrame(steps)});
 var fl0=q('.ss-wm-files');if(fl0)new MutationObserver(function(){requestAnimationFrame(steps)}).observe(fl0,{childList:true,subtree:true,characterData:true});
 steps();
 }
 /* (owner 20.11 «в полосе прогресса сделай кнопки кликабельными, чтобы перекидывало автора, если он что-то пропустил»):
    every chip of «Content Completeness» takes the creator to its field and lights it up for a moment */
 (function(){var GO={name:'[name=product_name]',format:'.ss-ap-format',genre:'.ss-ap-genre',bpm:'.ss-ap-bpm',key:'.ss-ap-key',description:'[name=product_description]',price:'[name=product_price]',cover:'.ss-ff-c4',zip:'.ss-ff-c1',mp3:'.ss-ff-c1'};
  form.addEventListener('click',function(e){var c=e.target.closest&&e.target.closest('.ss-wm-ai .chips span');if(!c)return;var k=c.textContent.replace(/[^a-z0-9]/ig,'').toLowerCase(),sel=GO[k];if(!sel)return;
   if(window.__ssFFopen)window.__ssFFopen(1);var t=q(sel);if(!t)return;var box=t.closest('.acf-field')||t.closest('p')||t;
   setTimeout(function(){box.scrollIntoView({behavior:'smooth',block:'center'});box.classList.add('ss-ff-hl');setTimeout(function(){box.classList.remove('ss-ff-hl')},1800);
    var i=/^(INPUT|TEXTAREA|SELECT)$/.test(t.tagName)?t:box.querySelector('input:not([type=hidden]),textarea,select');if(i&&!/radio|checkbox|file/.test(i.type))try{i.focus({preventScroll:true})}catch(x){}},80)});
  [].forEach.call(qa('.ss-wm-ai .chips'),function(ch){ch.setAttribute('title','Tap to go to this field')})})();
 /* genre / plugin items have no <label>: a tap anywhere on the chip ticks it */
 form.addEventListener('click',function(e){var li=e.target.closest&&e.target.closest('.acf-taxonomy-field .acf-checkbox-list>li');if(!li||e.target.tagName==='INPUT')return;var i=li.querySelector('input[type=checkbox],input[type=radio]');if(i){e.preventDefault();i.click()}});
 var hint=q('.ss-ds-first');if(hint)hint.textContent='Step 2: check what you are selling (we pick it from your files).';
 /* grab files before the drop zone routes them (capture phase) */
 function seen(list){if(list&&list.length&&window.__ssFFopen)setTimeout(function(){window.__ssFFopen(1)},600);[].forEach.call(list||[],function(f){var n=f.name.toLowerCase();if(f._ssGen||/-preview\.mp3$/i.test(f.name)&&full)return;if(/\.mp3$/.test(n)||/^audio\//.test(f.type)&&!/\.zip$/.test(n)){window.__ssFFmp3=1;done.mp3=false;aiRan=false;readMp3(f)}else if(/\.(zip|rar|7z)$/.test(n)){lastZipName=f.name;if(!window.__ssFFmp3)line('mp3','no','Add the track (WAV or MP3) — we make the demo for you.');done.zip=false;aiRan=false;line('zip','wt','Reading '+f.name+'…');if(!/\.zip$/.test(n)){line('zip','no','RAR/7z cannot be read here — fill DAW and version yourself.');done.zip=true;ai()}else{setTimeout(function(){if(!done.zip){done.zip=true;line('zip','no','Could not read the ZIP here — fill DAW and version yourself.');ai()}},20000)}}else if(/^image\//.test(f.type)){line('cover','ok','Cover: '+f.name);var im=new Image();im.onload=function(){var w=im.naturalWidth,h=im.naturalHeight;chk('cov',w>=1000&&Math.abs(w-h)<=w*0.02,w>=1000&&Math.abs(w-h)<=w*0.02?'Cover '+w+'×'+h+' — good.':'Cover is '+w+'×'+h+' — use a square image, at least 1000×1000, so it looks sharp in the shop.')};im.src=URL.createObjectURL(f)}})}
 var multi=q('input[type=file][multiple]');
 /* watermark switch under the drop zone: on by default, the creator can turn it off */
 if(WMURL&&drop&&!document.getElementById('ss-wm-on')){var wl=document.createElement('label');wl.className='ss-wm-sw';wl.innerHTML='<input type="checkbox" id="ss-wm-on" checked><span class="ss-wm-box" aria-hidden="true"></span><span>Add the «Solid Sound» voice watermark to the demo (recommended — protects your track from being copied)</span>';drop.insertAdjacentElement('afterend',wl);wl.querySelector('input').checked=true}
 /* (owner 08.12 «все 3 делаем»): the watermark switch lives in the Demo row (with a note when it is on); with no file list yet it stays under the drop zone */
 (function(){var wl=document.querySelector('.ss-wm-sw'),fl=q('.ss-wm-files');if(!wl||!fl)return;var busy=0;
  function place(){if(busy)return;busy=1;var row=fl.querySelector('.ss-fr[data-k=m]'),on=wl.querySelector('input').checked;
   if(row){if(wl.parentNode!==row)row.appendChild(wl);wl.classList.add('in-row');var t=row.querySelector('.nm');if(t&&!row.classList.contains('miss')){var tag=row.querySelector('.ss-wm-tag');if(!tag){tag=document.createElement('span');tag.className='ss-wm-tag';t.appendChild(tag)}tag.textContent=on?' · 🔊 with Solid Sound watermark':' · no watermark'}}
   else if(wl.parentNode!==drop.parentNode){drop.insertAdjacentElement('afterend',wl);wl.classList.remove('in-row')}
   requestAnimationFrame(function(){busy=0})}
  new MutationObserver(place).observe(fl,{childList:true});wl.querySelector('input').addEventListener('change',place);place()})();
 function isFull(f){return /\.(wav|aiff?|flac)$/i.test(f.name)}
 function isMp3(f){return !f._ssGen&&/\.mp3$/i.test(f.name)&&!/-preview\.mp3$/i.test(f.name)}
 function reroute(list,e){var fl=[].filter.call(list,isFull),mp=[].filter.call(list,isMp3);if(!(fl.length||mp.length)||!multi)return false;e.stopPropagation();e.preventDefault();var rest=[].filter.call(list,function(f){return !isFull(f)&&!isMp3(f)});
  var put=function(fs){var dt=new DataTransfer();fs.filter(Boolean).forEach(function(f){dt.items.add(f)});multi._ssff=1;multi.files=dt.files;multi.dispatchEvent(new Event('change',{bubbles:true}));multi._ssff=0};
  var aud=fl.concat(mp);if(window.__ssFFopen)setTimeout(function(){window.__ssFFopen(1)},600);window.__ssFFmp3=1;done.mp3=false;aiRan=false;offerName(aud[0].name,'mp3');
  fullDemo(aud[0]).then(function(file){put(rest.concat([file]))});return true}
 document.addEventListener('change',function(e){var t=e.target;if(!t||t.type!=='file'||!form.contains(t)||t.name==='product_file'||t.name==='product_image')return;if(t._ssff){seen(t.files);return}if(!reroute(t.files,e))seen(t.files)},true);
 document.addEventListener('drop',function(e){if(!e.target.closest||!e.target.closest('.ss-wm-drop')||!e.dataTransfer)return;if(!reroute(e.dataTransfer.files,e))seen(e.dataTransfer.files);else drop.classList.remove('over')},true);
 return true}
if(!init()){var mo=new MutationObserver(function(){requestAnimationFrame(function(){if(init())mo.disconnect()})});mo.observe(document.documentElement,{childList:true,subtree:true});setTimeout(function(){mo.disconnect()},15000)}
})();</script>
	<?php
}, 70 );
