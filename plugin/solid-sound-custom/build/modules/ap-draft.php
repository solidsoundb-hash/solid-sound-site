<?php
/**
 * Add Product draft (owner 08.12.2026 «делаем всё», item 1): what the creator types is kept in THIS browser (localStorage) —
 * a closed tab, a crash or a lost connection does not lose the form. No server requests at all.
 *  - saved 0.8 s after the last change: text fields, description, price, every select / checkbox / radio (ACF too); files can not
 *    be kept by a browser, so only their names are saved and shown («add these files again»);
 *  - on the next visit with an empty form: a bar «Restore your draft from <time>» [Restore] [Discard];
 *  - on «Send»: the draft is moved aside; if sending failed, the bar offers «Restore the form you sent last».
 * Off: option ss_ap_draft_off = 1.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'wp_footer', function () {
	if ( ! is_user_logged_in() || ! function_exists( 'is_wcfm_page' ) || ! is_wcfm_page() ) return;
	global $wp; if ( ! array_key_exists( 'wcfm-ss-add-product', (array) $wp->query_vars ) ) return;
	if ( ! empty( wp_load_alloptions()['ss_ap_draft_off'] ) ) return;
	$key = 'ss_ap_draft_' . get_current_user_id();
	?>
<style id="ss-apd-css">#ss-apd{display:flex;flex-wrap:wrap;align-items:center;gap:8px 12px;margin:0 0 10px;padding:10px 12px;border-radius:12px;border:1px solid rgba(245,158,11,.4);background:rgba(245,158,11,.08);color:#E2E8F0;font:500 14px/1.4 Roboto,sans-serif}
#ss-apd b{color:#fff}#ss-apd small{flex-basis:100%;color:#CBD5E1}#ss-apd button{height:32px;padding:0 12px;border-radius:8px;border:1px solid #F59E0B;background:#F59E0B;color:#111;font-weight:700;cursor:pointer}#ss-apd button.x{background:transparent;color:#E2E8F0;border-color:rgba(148,163,184,.5)}
#ss-apd-st{margin:4px 0 0;color:#64748B;font:12.5px Roboto,sans-serif;min-height:16px}</style>
<script id="ss-apd-js">(function(){var K=<?php echo wp_json_encode( $key ); ?>,KP=K+'_sent';
function get(k){try{return JSON.parse(localStorage.getItem(k)||'null')}catch(e){return null}}function put(k,v){try{v?localStorage.setItem(k,JSON.stringify(v)):localStorage.removeItem(k)}catch(e){}}
function fields(f){return [].filter.call(f.elements,function(e){return e.name&&!/^(solid_sound_nonce|_wp_http_referer|action)$/.test(e.name)&&e.type!=='hidden'&&e.type!=='file'&&e.type!=='submit'&&e.type!=='button'})}
function snap(f){var d={t:Date.now(),v:{},c:{},files:[]};fields(f).forEach(function(e){if(e.type==='checkbox'||e.type==='radio'){if(e.checked)(d.c[e.name]=d.c[e.name]||[]).push(e.value)}else if(e.multiple){d.v[e.name]=[].filter.call(e.options,function(o){return o.selected}).map(function(o){return o.value})}else if(e.value!=='')d.v[e.name]=e.value});
 if(window.tinymce)tinymce.editors.forEach(function(ed){var ta=document.getElementById(ed.id);if(ta&&ta.name&&f.contains(ta))d.v[ta.name]=ed.getContent()});
 [].forEach.call(f.querySelectorAll('input[type=file]'),function(i){[].forEach.call(i.files||[],function(x){d.files.push(x.name)})});
 var any=Object.keys(d.v).length||Object.keys(d.c).length;return any?d:null}
function fill(f,d){fields(f).forEach(function(e){if(e.type==='checkbox'||e.type==='radio'){var on=(d.c[e.name]||[]).indexOf(e.value)>-1;if(e.checked!==on){e.checked=on;e.dispatchEvent(new Event('change',{bubbles:true}))}}else if(d.v[e.name]!==undefined){if(e.multiple)[].forEach.call(e.options,function(o){o.selected=d.v[e.name].indexOf(o.value)>-1});else e.value=d.v[e.name];e.dispatchEvent(new Event('input',{bubbles:true}));e.dispatchEvent(new Event('change',{bubbles:true}))}});
 if(window.tinymce)tinymce.editors.forEach(function(ed){var ta=document.getElementById(ed.id);if(ta&&d.v[ta.name]!==undefined)ed.setContent(d.v[ta.name])})}
function empty(f){var d=snap(f);return !d||Object.keys(d.v).filter(function(k){return k!=='product_price'}).length===0&&!Object.keys(d.c).length}
function when(t){var m=Math.round((Date.now()-t)/60000);return m<1?'just now':m<60?m+' min ago':m<1440?Math.round(m/60)+' h ago':new Date(t).toLocaleDateString()}
function init(){var f=document.getElementById('solid-sound-upload-form');if(!f||f.dataset.apd)return !!f;f.dataset.apd=1;
 var st=document.createElement('div');st.id='ss-apd-st';var send=f.querySelector('[type=submit]');(send&&send.parentNode||f).appendChild(st);
 var d=get(K),sent=get(KP);if(sent&&Date.now()-sent.t>30*60000){put(KP,null);sent=null} /* «sent» form offered only for 30 min */
 if(empty(f)&&(d||sent)){var use=d||sent,bar=document.createElement('div');bar.id='ss-apd';
  bar.innerHTML='<span><b></b></span><button type="button">Restore</button><button type="button" class="x">Discard</button>'+(use.files&&use.files.length?'<small></small>':'');
  bar.querySelector('b').textContent=(d?'You have a draft from ':'Restore the form you sent ')+when(use.t)+(d?'':' (if sending failed)');
  if(use.files&&use.files.length)bar.querySelector('small').textContent='Files are not kept by the browser — add them again: '+use.files.join(', ');
  var bs=bar.querySelectorAll('button');bs[0].onclick=function(){fill(f,use);bar.remove();st.textContent='Draft restored · add the files again'};bs[1].onclick=function(){put(K,null);put(KP,null);bar.remove()};
  f.insertBefore(bar,f.firstChild)}
 var tm=0;function save(){clearTimeout(tm);tm=setTimeout(function(){var s=snap(f);if(s){put(K,s);st.textContent='Draft saved in this browser · '+new Date(s.t).toLocaleTimeString([],{hour:'2-digit',minute:'2-digit'})}},800)}
 f.addEventListener('input',save,true);f.addEventListener('change',save,true);
 if(window.tinymce&&tinymce.on)tinymce.on('AddEditor',function(e){e.editor.on('change keyup',save)});
 f.addEventListener('submit',function(){var s=snap(f);if(s)put(KP,s);put(K,null)},true);
 return true}
if(!init()){var mo=new MutationObserver(function(){requestAnimationFrame(function(){if(init())mo.disconnect()})});mo.observe(document.documentElement,{childList:true,subtree:true});setTimeout(function(){mo.disconnect()},15000)}
})();</script>
	<?php
}, 75 );
