<?php
/**
 * Add Product: file format hints (16.12.2026 owner via «Задачи»: «если формат не совпадает, нужно выводить сообщение с подсказками»).
 * As soon as a file is chosen or dropped, it is checked HERE, in the browser, against «File requirements» (ap-req):
 *  type (WAV / AIFF / FLAC / MP3 / ZIP / JPG / PNG), WAV/AIFF bit depth + sample rate (file header), MP3 bitrate (first frame),
 *  demo length (audio metadata), cover size, ZIP without a project or audio (the «ss:zip» event of files-first.php).
 * Every mismatch = one line «what is wrong — how to fix it». 🔴 red = the file does not fit at all (an M4A, a video, a PDF…):
 * «Send for review» is held until it is replaced. 🟡 yellow = it works, but better otherwise — the QA gate decides.
 * Texts in the creator's language through the site dictionary (window.ssVPT). 0 requests to the server. Off: option ss_ap_format_off = 1.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'wp_footer', function () {
	if ( ! is_user_logged_in() || ! function_exists( 'is_wcfm_page' ) || ! is_wcfm_page() ) return;
	global $wp; if ( ! array_key_exists( 'wcfm-ss-add-product', (array) $wp->query_vars ) ) return;
	if ( ! empty( wp_load_alloptions()['ss_ap_format_off'] ) ) return;
	$min = function_exists( 'ss_qa_thr' ) ? (int) ( ss_qa_thr()['min_len'] ?? 20 ) : 20;
	?>
<style id="ss-apf-css">#ss-apf{margin:10px 0 0;display:flex;flex-direction:column;gap:6px}#ss-apf[hidden]{display:none}
#ss-apf div{display:flex;gap:8px;align-items:flex-start;padding:9px 12px;border-radius:10px;font:14px/1.45 Roboto,system-ui,sans-serif;color:#E2E8F0;background:rgba(245,158,11,.08);border:1px solid rgba(245,158,11,.35)}
#ss-apf div.r{background:rgba(239,68,68,.1);border-color:rgba(239,68,68,.5)}#ss-apf b{color:#fff;font-weight:600}#ss-apf i{font-style:normal;flex:none}
html.ss-lite #ss-apf div{transition:none}</style>
<script id="ss-apf-js">(function(){
var MIN=<?php echo (int) $min; ?>,form,box,msgs={},order=[];
function L(t,v){var s=window.ssVPT?window.ssVPT(t):t;return s.replace(/\{(\w+)\}/g,function(m,k){return v&&v[k]!=null?v[k]:m})}
function esc(t){return String(t).replace(/[&<>"]/g,function(c){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]})}
function ext(n){var m=/\.([a-z0-9]+)$/i.exec(n||'');return m?m[1].toLowerCase():''}
/* type of a file: '' = fine, else [level, message] */
var BAD={m4a:'M4A',aac:'AAC',ogg:'OGG',opus:'OPUS',wma:'WMA',alac:'ALAC',caf:'CAF'};
function typeOf(f){var e=ext(f.name);
 if(/^(wav|aif|aiff|flac|mp3|zip|jpg|jpeg|png)$/.test(e))return '';
 if(BAD[e])return ['r',L('This is {t} — export MP3 or WAV in your DAW (File → Export Audio).',{t:BAD[e]})];
 if(/^(mp4|mov|avi|mkv|webm)$/.test(e))return ['r',L('This is a video file — upload the audio as WAV or MP3.')];
 if(/^(als|alp|flp|logicx|cpr|song|bwproject|reason)$/.test(e))return ['r',L('This is only the project file — in Ableton use File → Collect All and Save, then ZIP the whole project folder and upload the ZIP.')];
 if(/^(rar|7z)$/.test(e))return ['y',L('{t} can’t be checked here — a ZIP is better (right-click the folder → Compress / Send to → ZIP).',{t:e.toUpperCase()})];
 if(/^(mid|midi)$/.test(e))return ['y',L('A MIDI file on its own — put it into the ZIP together with the project.')];
 if(/^(webp|gif|heic|tif|tiff|bmp)$/.test(e))return ['r',L('The cover must be JPG or PNG — save it as JPG (1000×1000 or larger).')];
 return ['r',L('This file type ({t}) is not accepted — use WAV / AIFF / FLAC / MP3 for audio, ZIP for the project, JPG / PNG for the cover.',{t:e?e.toUpperCase():'?'})]}
function set(k,lv,t,name){if(!t){delete msgs[k];order=order.filter(function(x){return x!==k})}else{if(!msgs[k])order.push(k);msgs[k]={l:lv,t:t,n:name}}draw()}
function draw(){if(!box)return;var h='';order.forEach(function(k){var m=msgs[k];h+='<div class="'+(m.l==='r'?'r':'y')+'"><i>'+(m.l==='r'?'🔴':'🟡')+'</i><span><b>'+esc(m.n)+'</b> — '+esc(m.t)+'</span></div>'});box.innerHTML=h;box.hidden=!h}
/* WAV / AIFF header: bit depth + sample rate */
function wavHdr(f){return f.slice(0,65536).arrayBuffer().then(function(ab){var d=new DataView(ab),n=ab.byteLength,id=function(o){return String.fromCharCode(d.getUint8(o),d.getUint8(o+1),d.getUint8(o+2),d.getUint8(o+3))},o=12,sz;if(n<12)return null;
 if(id(0)==='RIFF'&&id(8)==='WAVE'){while(o+8<=n){sz=d.getUint32(o+4,true);if(id(o)==='fmt '&&o+24<=n){var fm=d.getUint16(o+8,true);if(fm===65534&&o+34<=n)fm=d.getUint16(o+32,true);return {sr:d.getUint32(o+12,true),bits:d.getUint16(o+22,true),fl:fm===3}}o+=8+sz+(sz&1)}}
 else if(id(0)==='FORM'&&/^AIF[FC]$/.test(id(8))){while(o+8<=n){sz=d.getUint32(o+4);if(id(o)==='COMM'&&o+26<=n){var ex=d.getUint16(o+16)&0x7fff,hi=d.getUint32(o+18);return {sr:Math.round(hi*Math.pow(2,ex-16383-31)),bits:d.getUint16(o+14),fl:false}}o+=8+sz+(sz&1)}}
 return null}).catch(function(){return null})}
/* MP3: bitrate of the first frame (MPEG-1/2 Layer III), after an ID3 tag */
function mp3Kbps(f){return f.slice(0,131072).arrayBuffer().then(function(ab){var b=new Uint8Array(ab),o=0;if(b[0]===73&&b[1]===68&&b[2]===51)o=10+((b[6]&127)<<21|(b[7]&127)<<14|(b[8]&127)<<7|(b[9]&127));
 var T1=[0,32,40,48,56,64,80,96,112,128,160,192,224,256,320],T2=[0,8,16,24,32,40,48,56,64,80,96,112,128,144,160];
 for(var i=o;i<b.length-4;i++)if(b[i]===255&&(b[i+1]&0xE0)===0xE0&&(b[i+1]&6)===2){var v=(b[i+1]>>3)&3,bi=b[i+2]>>4;if(bi>0&&bi<15&&v!==1)return (v===3?T1:T2)[bi]}return 0}).catch(function(){return 0})}
function dur(f){return new Promise(function(ok){var a=document.createElement('audio'),u=URL.createObjectURL(f),t=setTimeout(function(){ok(0)},8000);a.preload='metadata';a.onloadedmetadata=function(){clearTimeout(t);URL.revokeObjectURL(u);ok(isFinite(a.duration)?a.duration:0)};a.onerror=function(){clearTimeout(t);ok(0)};a.src=u})}
function img(f){return new Promise(function(ok){var i=new Image(),u=URL.createObjectURL(f);i.onload=function(){URL.revokeObjectURL(u);ok([i.naturalWidth,i.naturalHeight])};i.onerror=function(){ok(null)};i.src=u})}
function check(f){if(!f||f._ssGen||/-(wm|demo|preview)\.mp3$/i.test(f.name))return;var k='f:'+f.name,t=typeOf(f),e=ext(f.name);
 if(t){set(k,t[0],t[1],f.name);return}set(k,null,null);
 if(/^(wav|aif|aiff)$/.test(e))wavHdr(f).then(function(h){if(!h)return;var o=[];if(h.bits<16)o.push(L('{n}-bit — export 16 or 24 bit.',{n:h.bits}));else if(h.fl||h.bits>24)o.push(L('32-bit float is fine in a project, but export the track as 24-bit WAV.'));
  if(h.sr!==44100&&h.sr!==48000)o.push(L('Sample rate {n} kHz — export at 44.1 or 48 kHz (File → Export Audio → Sample Rate).',{n:h.sr/1000}));if(o.length)set(k,'y',o.join(' '),f.name)});
 if(e==='mp3')mp3Kbps(f).then(function(kb){if(kb&&kb<128)set(k,'y',L('MP3 at {n} kbps sounds dull — export 320 kbps MP3 or WAV.',{n:kb}),f.name)});
 if(/^(wav|aif|aiff|flac|mp3)$/.test(e))dur(f).then(function(d){if(d&&d<MIN)set('d:'+f.name,'y',L('Only {n} s long — the demo must be at least {m} s.',{n:Math.round(d),m:MIN}),f.name)});
 if(/^(jpg|jpeg|png)$/.test(e))img(f).then(function(s){if(!s)return;var o=[];if(Math.min(s[0],s[1])<1000)o.push(L('Cover is {w}×{h} — use at least 1000×1000.',{w:s[0],h:s[1]}));if(Math.abs(s[0]-s[1])>Math.max(s[0],s[1])*0.05)o.push(L('Not square — it will be cropped to a square on the site.'));if(o.length)set(k,'y',o.join(' '),f.name)})}
function files(list){[].forEach.call(list||[],check)}
function init(){form=document.getElementById('solid-sound-upload-form');if(!form||form.dataset.apf)return !!form;var drop=form.querySelector('.ss-wm-drop');if(!drop)return false;form.dataset.apf=1;
 box=document.createElement('div');box.id='ss-apf';box.hidden=true;box.setAttribute('aria-live','polite');drop.insertAdjacentElement('afterend',box);
 /* window capture: before files-first.php reroutes the files */
 window.addEventListener('change',function(e){var t=e.target;if(t&&t.type==='file'&&form.contains(t)&&!t._ssff)files(t.files)},true);
 window.addEventListener('drop',function(e){if(e.target.closest&&e.target.closest('#solid-sound-upload-form')&&e.dataTransfer)files(e.dataTransfer.files)},true);
 document.addEventListener('ss:zip',function(e){var x=e.detail||{},ns=(x.entries||[]).map(function(z){return z.name.toLowerCase()}).filter(function(n){return !/__macosx|(^|\/)\._/.test(n)}),k='z:'+(x.file||'zip');
  if(!ns.length)return;var proj=ns.some(function(n){return /\.(als|flp|cpr|song|bwproject|reason)$|\.logicx(\/|$)/.test(n)}),aud=ns.some(function(n){return /\.(wav|aif|aiff|flac|mp3)$/.test(n)}),pre=ns.some(function(n){return /\.(fxp|fxb|serumpreset|vital|nmsv|h2p|adg|adv|vstpreset|aupreset|ksd|spf|syx)$/.test(n)});
  set(k,!proj&&!aud&&!pre?'y':null,!proj&&!aud&&!pre?L('The ZIP has no project, audio or presets — check you zipped the right folder (Ableton: File → Collect All and Save, then ZIP the folder).'):null,x.file||'ZIP')});
 /* only «not this format at all» holds the form; everything else is for the QA gate */
 form.addEventListener('submit',function(e){var red=[];[].forEach.call(form.querySelectorAll('input[type=file]'),function(i){[].forEach.call(i.files||[],function(f){var t=typeOf(f);if(t&&t[0]==='r')red.push(f.name)})});
  if(red.length){e.preventDefault();e.stopImmediatePropagation();box.hidden=false;box.scrollIntoView({block:'center'});alert(L('Replace this file first: {f}',{f:red.join(', ')}))}},true);
 return true}
if(!init()){var mo=new MutationObserver(function(){requestAnimationFrame(function(){if(init())mo.disconnect()})});mo.observe(document.documentElement,{childList:true,subtree:true});setTimeout(function(){mo.disconnect()},15000)}
})();</script>
	<?php
}, 72 );
