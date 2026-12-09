<?php
/**
 * Add Product: upload progress (owner 08.12.2026 «делаем всё», item 2). A big project ZIP took minutes with a frozen page.
 * «Send» now sends the SAME form in the background (XMLHttpRequest, the same single request) and shows a bar:
 * percent, MB of MB, time left, [Cancel]. When the server answers, the page goes where the server sent it (the usual
 * «product uploaded» page), or shows the server's answer (an error page) as before. No extra requests while filling the form.
 * Old browsers / anything unusual: the normal submit. Off: option ss_ap_upload_off = 1.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'wp_footer', function () {
	if ( ! is_user_logged_in() || ! function_exists( 'is_wcfm_page' ) || ! is_wcfm_page() ) return;
	global $wp; if ( ! array_key_exists( 'wcfm-ss-add-product', (array) $wp->query_vars ) ) return;
	if ( ! empty( wp_load_alloptions()['ss_ap_upload_off'] ) ) return;
	?>
<style id="ss-apu-css">#ss-apu-box{position:fixed;left:50%;bottom:calc(16px + env(safe-area-inset-bottom));transform:translateX(-50%);z-index:99990;width:min(520px,calc(100vw - 24px));padding:14px 16px;border-radius:14px;background:#131B2E;border:1px solid #1A2540;color:#E2E8F0;font:500 14px/1.4 Roboto,sans-serif;box-shadow:0 12px 40px rgba(0,0,0,.5)}
#ss-apu-box .t{display:flex;justify-content:space-between;gap:10px;margin-bottom:8px}#ss-apu-box b{color:#fff}#ss-apu-box .bar{height:10px;border-radius:6px;background:#090E17;overflow:hidden}
#ss-apu-box .bar i{display:block;height:100%;width:0;background:#F59E0B;transition:width .25s}#ss-apu-box .m{display:flex;justify-content:space-between;gap:10px;margin-top:8px;color:#94A3B8;font-size:13px}
#ss-apu-box button{height:30px;padding:0 12px;border-radius:8px;border:1px solid rgba(148,163,184,.5);background:transparent;color:#E2E8F0;cursor:pointer}
@media(max-width:900px){#ss-apu-box{bottom:calc(76px + env(safe-area-inset-bottom))}}
html.ss-lite #ss-apu-box{box-shadow:none}html.ss-lite #ss-apu-box .bar i{transition:none}</style>
<script id="ss-apu">(function(){
function mb(n){return (n/1048576).toFixed(n<10485760?1:0)+' MB'}function tm(s){s=Math.max(0,Math.round(s));return s<60?s+' s':Math.floor(s/60)+' min '+('0'+s%60).slice(-2)+' s'}
function init(){var f=document.getElementById('solid-sound-upload-form');if(!f||f.dataset.apu)return !!f;f.dataset.apu=1;
 /* on the document, so it runs after the form's own checks (they may stop the submit) */
 document.addEventListener('submit',function(e){
  if(e.target!==f||e.defaultPrevented||!window.FormData||!window.XMLHttpRequest)return;
  var fd=new FormData(f),size=0;[].forEach.call(f.querySelectorAll('input[type=file]'),function(i){[].forEach.call(i.files||[],function(x){size+=x.size})});
  if(size<1048576)return; /* small files: the normal submit is quick enough */
  e.preventDefault();var sb=e.submitter;if(sb&&sb.name)fd.append(sb.name,sb.value);
  var box=document.createElement('div');box.id='ss-apu-box';box.setAttribute('role','status');
  box.innerHTML='<div class="t"><b>Uploading your files…</b><span class="p">0 %</span></div><div class="bar"><i></i></div><div class="m"><span class="s">0 of '+mb(size)+'</span><span class="e">estimating…</span><button type="button">Cancel</button></div>';
  document.body.appendChild(box);var bi=box.querySelector('.bar i'),bp=box.querySelector('.p'),bs=box.querySelector('.s'),be=box.querySelector('.e');
  [].forEach.call(f.querySelectorAll('[type=submit]'),function(b){b.disabled=true});
  var x=new XMLHttpRequest(),t0=Date.now(),done=false;x.open('POST',f.getAttribute('action')||location.href,true);
  x.upload.onprogress=function(ev){if(!ev.lengthComputable)return;var p=ev.loaded/ev.total,el=(Date.now()-t0)/1000;bi.style.width=(p*100).toFixed(1)+'%';bp.textContent=Math.floor(p*100)+' %';bs.textContent=mb(ev.loaded)+' of '+mb(ev.total);
   if(el>2&&p>0.01)be.textContent='about '+tm(el*(1-p)/p)+' left';if(p>=1){box.querySelector('b').textContent='Checking your product…';be.textContent='almost done'}};
  x.onload=function(){done=true;var u=x.responseURL||'';
   if(u&&u.split('#')[0]!==location.href.split('#')[0]){location.replace(u);return} /* the server sent us on (the usual «uploaded» page) */
   document.open();document.write(x.responseText);document.close()};
  x.onerror=function(){if(done)return;box.querySelector('b').textContent='Upload failed — check your internet and press Send again.';be.textContent='';[].forEach.call(f.querySelectorAll('[type=submit]'),function(b){b.disabled=false})};
  box.querySelector('button').onclick=function(){x.abort();box.remove();[].forEach.call(f.querySelectorAll('[type=submit]'),function(b){b.disabled=false})};
  x.send(fd)},false);
 return true}
if(!init()){var mo=new MutationObserver(function(){requestAnimationFrame(function(){if(init())mo.disconnect()})});mo.observe(document.documentElement,{childList:true,subtree:true});setTimeout(function(){mo.disconnect()},15000)}
})();</script>
	<?php
}, 76 );
