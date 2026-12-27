<?php
/**
 * Mini cart on hover (owner 22.11.2026: «сделай аджакс: когда на корзину наводишь — чтобы видно было, что там, и крестик,
 * как у магазина типа Rozetka»). Desktop (mouse) only: hovering «Cart» in the header opens a panel with the items
 * (cover, name, price, × remove without reload), the total and «View cart» / «Checkout». Phones keep the tap → cart page.
 * Data: WooCommerce Store API (/wp-json/wc/store/v1/cart), loaded only on the first hover.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'wp_footer', function () {
	if ( is_admin() || ! function_exists( 'wc_get_cart_url' ) ) return;
	if ( ( function_exists( 'is_cart' ) && is_cart() ) || ( function_exists( 'is_checkout' ) && is_checkout() ) ) return;
	$api = home_url( '/wp-json/wc/store/v1/cart' );
	$all = get_page_by_path( 'all-products' ); ?>
<style id="ss-mc-css">
.ss-dd{position:fixed;z-index:100001;width:380px;max-width:calc(100vw - 24px);box-sizing:border-box;border-radius:14px;background:#111827;border:1px solid rgba(255,255,255,.12);box-shadow:0 18px 50px rgba(0,0,0,.55);color:#E2E8F0;font:400 14px/1.4 Roboto,sans-serif;opacity:0;transform:translateY(-6px);transition:opacity .12s,transform .12s;pointer-events:none}
.ss-dd.on{opacity:1;transform:none;pointer-events:auto}.ss-dd:before{content:'';position:absolute;top:-7px;right:var(--ar,40px);width:12px;height:12px;background:#111827;border-left:1px solid rgba(255,255,255,.12);border-top:1px solid rgba(255,255,255,.12);transform:rotate(45deg)}
.ss-dd .h{display:flex;justify-content:space-between;align-items:baseline;padding:14px 16px 10px;font:700 16px "Exo 2",sans-serif;color:#fff}.ss-dd .h small{color:#94A3B8;font:500 13px Roboto,sans-serif}
.ss-dd ul{list-style:none;margin:0!important;padding:0 8px!important;max-height:min(360px,55vh);overflow-y:auto}
.ss-dd li{display:grid;grid-template-columns:56px minmax(0,1fr) auto 28px;align-items:center;gap:10px;margin:0!important;padding:8px!important;border-radius:10px;transition:background .15s,opacity .25s}.ss-dd li:before{display:none!important}.ss-dd li:hover{background:rgba(255,255,255,.04)}
.ss-dd li img{width:56px;height:56px;border-radius:8px;object-fit:cover;display:block;background:#1f2937}
.ss-dd li a.n{color:#F1F5F9!important;font-weight:600;text-decoration:none!important;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}.ss-dd li a.n:hover{color:#F59E0B!important}.ss-dd li .q{display:block;color:#94A3B8;font-size:12.5px;margin-top:2px}
.ss-dd li .p{font:700 15px "Exo 2",sans-serif;color:#F59E0B;white-space:nowrap}.ss-dd li .p del{display:block;color:#64748B;font:500 12px Roboto,sans-serif;text-align:right}
.ss-dd li .x{width:28px;height:28px;border-radius:8px;border:0;background:none;color:#94A3B8;font:400 20px/1 sans-serif;cursor:pointer;padding:0}.ss-dd li .x:hover{background:rgba(239,68,68,.15);color:#F87171}
.ss-dd li.out{opacity:0}.ss-dd .t{display:flex;justify-content:space-between;align-items:center;margin:6px 16px 0;padding:12px 0;border-top:1px solid rgba(255,255,255,.1);font:600 15px Roboto,sans-serif}.ss-dd .t b{font:800 20px "Exo 2",sans-serif;color:#fff}
.ss-dd .f{display:grid;grid-template-columns:1fr 1fr;gap:8px;padding:0 16px 16px}.ss-dd .f a{height:44px;display:flex;align-items:center;justify-content:center;border-radius:8px;font:700 15px "Exo 2",sans-serif;text-decoration:none!important}
.ss-dd .f .v{border:1px solid rgba(255,255,255,.2);color:#fff!important}.ss-dd .f .v:hover{border-color:#F59E0B;color:#F59E0B!important}.ss-dd .f .c{background:#F59E0B;color:#111!important}.ss-dd .f .c:hover{background:#FBBF24}
.ss-dd .e{padding:26px 16px 20px;text-align:center;color:#94A3B8}.ss-dd .e a{display:inline-block;margin-top:12px;padding:10px 18px;border-radius:8px;background:#F59E0B;color:#111!important;font:700 14px "Exo 2",sans-serif;text-decoration:none!important}
.ss-dd .ld{padding:28px;text-align:center;color:#94A3B8}

.ss-dd .ad{height:32px;padding:0 12px;border:0;border-radius:8px;background:#F59E0B;color:#111;font:700 13px "Exo 2",sans-serif;cursor:pointer;white-space:nowrap}.ss-dd .ad:hover{background:#FBBF24}.ss-dd .ad.ok{background:#16a34a;color:#fff}
#ss-fv li{grid-template-columns:56px minmax(0,1fr) auto 28px}#ss-fv li .p{display:block;margin-top:2px;font-size:13.5px;white-space:normal}#ss-fv li>div{min-width:0}@media(max-width:700px){#ss-fv li .p del{display:block!important}.ss-dd .ad{padding:0 10px}}
.ss-fvn{position:absolute;top:-4px;right:-8px;min-width:18px;height:18px;padding:0 5px;box-sizing:border-box;border-radius:9px;background:#F59E0B;color:#111;font:700 11px/18px Roboto,sans-serif;text-align:center}
@media(max-width:700px),(hover:none){.ss-dd{left:8px!important;right:8px;top:auto!important;bottom:76px;width:auto;max-width:none}.ss-dd:before{display:none}}
</style>
<style id="ss-cd-css">
/* 25.12 v2 (owner: «панель корзины НЕ на весь экран… компактная карточка под значком, растёт по содержимому») */
#ss-mc.ss-cd{position:fixed;top:var(--cd-top,64px)!important;right:8px;left:auto!important;bottom:auto!important;width:380px;max-width:calc(100vw - 16px);max-height:calc(100vh - var(--cd-top,64px) - 84px);border-radius:14px;display:flex;flex-direction:column;opacity:0;transform:translateY(-6px);pointer-events:none;transition:opacity .14s,transform .14s;z-index:100002}
#ss-mc.ss-cd.on{opacity:1;transform:none;pointer-events:auto}#ss-mc.ss-cd:before{display:block;right:var(--ar,40px)}
#ss-mc.ss-cd .hd{display:flex;align-items:center;justify-content:space-between;padding:10px 8px 6px 16px;font:700 16px "Exo 2",sans-serif;color:#fff}
#ss-mc.ss-cd .hd small{color:#94A3B8;font:500 13px Roboto,sans-serif;margin-left:8px}#ss-mc.ss-cd .cl{width:34px;height:34px;border:0;border-radius:9px;background:rgba(255,255,255,.06);color:#fff;font:400 22px/1 sans-serif;cursor:pointer}
#ss-mc.ss-cd .bd{flex:0 1 auto;min-height:0;overflow-y:auto;padding:0 8px}#ss-mc.ss-cd ul{max-height:none;padding:0!important}
#ss-mc.ss-cd li img{width:52px;height:52px}#ss-mc.ss-cd li{grid-template-columns:52px minmax(0,1fr) auto 28px;padding:6px!important}
#ss-mc.ss-cd li.more{display:none}#ss-mc.ss-cd.all li.more{display:grid}
#ss-mc.ss-cd .sa{display:block;width:calc(100% - 16px);margin:2px 8px 0;height:34px;border:1px dashed rgba(245,158,11,.5);border-radius:9px;background:none;color:#F59E0B;font:700 13px Roboto,sans-serif;cursor:pointer}
#ss-mc.ss-cd.all .sa{display:none}
#ss-mc.ss-cd .ft{flex:none;padding:0 0 12px}#ss-mc.ss-cd .t{margin:4px 16px 0}
.ss-cd-sk i{display:block;height:12px;border-radius:6px;background:rgba(255,255,255,.08);margin:6px 0}.ss-cd-sk b{display:block;width:52px;height:52px;border-radius:8px;background:rgba(255,255,255,.08)}
#ss-cd-bg{position:fixed;inset:0;z-index:100001;background:rgba(0,0,0,.3);opacity:0;pointer-events:none;transition:opacity .14s}#ss-cd-bg.on{opacity:1;pointer-events:auto}
@media(max-width:600px){#ss-mc.ss-cd{left:8px!important;right:8px;width:auto;max-width:none}}
html.ss-lite #ss-mc.ss-cd,html.ss-lite #ss-cd-bg{transition:none}
@media(prefers-reduced-motion:reduce){#ss-mc.ss-cd,#ss-cd-bg{transition:none}}
html:has(#ss-mc.ss-cd.on) #ssb,html:has(#ss-mc.ss-cd.on) .ss-cc{display:none!important}
</style>
<script id="ss-mc-js">(function(){
/* 25.12 (owner: «Переходит очень долго… когда я жму на корзину — это был ajax») a tap on any cart link opens the cart drawer:
   one Store API read only on that tap (skeleton until it answers), × remove via Store API, totals and badge update at once.
   Nothing is loaded in advance (the old hover prefetch is gone). Ctrl/⌘-click or long-press still opens the cart page. */
if(!window.fetch)return;
var API=<?php echo wp_json_encode( $api ); ?>,CART=<?php echo wp_json_encode( wc_get_cart_url() ); ?>,CO=<?php echo wp_json_encode( wc_get_checkout_url() ); ?>,SHOP=<?php echo wp_json_encode( $all ? get_permalink( $all ) : home_url( '/all-products/' ) ); ?>;
var T=<?php echo wp_json_encode( array( 'cart' => __( 'Cart', 'woocommerce' ), 'total' => __( 'Total', 'woocommerce' ), 'view' => __( 'View cart', 'woocommerce' ), 'co' => __( 'Checkout', 'woocommerce' ), 'empty' => __( 'Your cart is currently empty.', 'woocommerce' ), 'shop' => __( 'Return to shop', 'woocommerce' ), 'close' => __( 'Close', 'woocommerce' ), 'rm' => __( 'Remove this item', 'woocommerce' ), 'all' => __( 'View all', 'woocommerce' ), 'one' => _n( '%d item', '%d items', 1, 'woocommerce' ), 'many' => _n( '%d item', '%d items', 5, 'woocommerce' ) ) ); ?>; /* 28.12: labels from WooCommerce's own translations — the drawer speaks the page language */
function cnt(n){return (n===1?T.one:T.many).replace('%d',n)}
var P,BG,nonce='',busy,C=null,lastFocus,anchor;try{nonce=sessionStorage.getItem('ss_sn')||''}catch(e){}
function hash(){var m=document.cookie.match(/(?:^|;\s*)woocommerce_cart_hash=([^;]*)/);return m?m[1]:''}
function slim(c){return{items_count:c.items_count,totals:c.totals,items:(c.items||[]).map(function(it){return{key:it.key,id:it.id,name:it.name,permalink:it.permalink,quantity:it.quantity,prices:it.prices,images:it.images&&it.images[0]?[{thumbnail:it.images[0].thumbnail||it.images[0].src}]:[]}})}}
function keep(c){try{sessionStorage.setItem('ss_cart_last',JSON.stringify({h:hash(),c:slim(c)}))}catch(e){}}
function known(){try{var o=JSON.parse(sessionStorage.getItem('ss_cart_last')||'null');return o&&o.c?o:null}catch(e){return null}}
function setNonce(n){if(n){nonce=n;try{sessionStorage.setItem('ss_sn',n)}catch(e){}}}
function esc(s){return String(s==null?'':s).replace(/[&<>"']/g,function(c){return{'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]})}
function dec(s){var d=document.createElement('textarea');d.innerHTML=String(s||'').replace(/<[^>]+>/g,'');return d.value}
function money(v,c){var m=+(c.currency_minor_unit||2),n=(+v)/Math.pow(10,m),s=n%1?n.toFixed(m):String(Math.round(n));return (c.currency_prefix||'')+s+(c.currency_suffix||'')}
function save(c){keep(c);try{var n=c.items_count||0,hm=document.cookie.match(/(?:^|;\s*)woocommerce_cart_hash=([^;]*)/);localStorage.setItem('ss_cart_n',String(n));localStorage.setItem('ss_cart_h',hm?hm[1]:'');sessionStorage.removeItem('ss_cart_ids')}catch(e){}if(window.ssCartPaint)ssCartPaint(c.items_count||0);if(window.ssCartInit)setTimeout(window.ssCartInit,0)}
function panel(){if(P)return P;BG=document.createElement('div');BG.id='ss-cd-bg';document.body.appendChild(BG);P=document.createElement('div');P.id='ss-mc';P.className='ss-dd ss-cd';P.setAttribute('role','dialog');P.setAttribute('aria-modal','true');P.setAttribute('aria-label',T.cart);P.tabIndex=-1;document.body.appendChild(P);
 BG.addEventListener('click',close);P.addEventListener('click',function(e){if(e.target.closest('.sa')){P.classList.add('all')}});
 P.addEventListener('click',function(e){if(e.target.closest('.cl')){close();return}var x=e.target.closest('.x');if(x){e.preventDefault();remove(x.closest('li'))}});
 var sx=0,sy=0;P.addEventListener('touchstart',function(e){var t=e.touches[0];sx=t.clientX;sy=t.clientY},{passive:true});P.addEventListener('touchend',function(e){var t=e.changedTouches[0];if(t.clientX-sx>80&&Math.abs(t.clientY-sy)<60)close()},{passive:true});
 return P}
function head(n){return '<div class="hd"><span>'+esc(T.cart)+(n!=null?'<small>'+esc(cnt(n))+'</small>':'')+'</span><button type="button" class="cl" aria-label="'+esc(T.close)+'">×</button></div>'}
function skel(){P.innerHTML=head(null)+'<div class="bd ss-cd-sk"><ul><li><b></b><div><i style="width:80%"></i><i style="width:40%"></i></div></li><li><b></b><div><i style="width:70%"></i><i style="width:35%"></i></div></li></ul></div>'}
function paint(c){C=c;if(!P)return;var items=(c.items||[]),n=c.items_count||0;save(c);
 if(!items.length){P.innerHTML=head(0)+'<div class="bd"><div class="e">'+esc(T.empty)+'<br><a href="'+esc(SHOP)+'">'+esc(T.shop)+'</a></div></div>';return}
 var h=head(n)+'<div class="bd"><ul>';
 items.forEach(function(it,ix){var pr=it.prices||{},img=(it.images&&it.images[0])?(it.images[0].thumbnail||it.images[0].src):'',reg=+pr.regular_price,now=+pr.price;
  h+='<li data-k="'+esc(it.key)+'"'+(ix>=4?' class="more"':'')+'>'+(img?'<img src="'+esc(img)+'" alt="" width="52" height="52" loading="lazy">':'<img alt="">')+'<div><a class="n" href="'+esc(it.permalink)+'">'+esc(dec(it.name))+'</a>'+(it.quantity>1?'<span class="q">× '+it.quantity+'</span>':'')+'</div><span class="p">'+(reg>now?'<del>'+money(reg*it.quantity,pr)+'</del>':'')+money(now*it.quantity,pr)+'</span><button type="button" class="x" aria-label="'+esc(T.rm)+': '+esc(dec(it.name))+'">×</button></li>'});
 var t=c.totals||{};h+='</ul>'+(items.length>4?'<button type="button" class="sa">'+esc(T.all)+' ('+items.length+')</button>':'')+'</div><div class="ft"><div class="t"><span>'+esc(T.total)+'</span><b>'+money(t.total_price,t)+'</b></div><div class="f"><a class="v" href="'+esc(CART)+'">'+esc(T.view)+'</a><a class="c" href="'+esc(CO)+'">'+esc(T.co)+'</a></div></div>';
 P.innerHTML=h}
function load(){return fetch(API,{credentials:'include',cache:'no-store',headers:{Accept:'application/json'}}).then(function(r){setNonce(r.headers.get('Nonce')||r.headers.get('X-WC-Store-API-Nonce'));return r.json()})}
function remove(li){if(!li||busy)return;busy=1;li.classList.add('out');
 fetch(API+'/remove-item',{method:'POST',credentials:'include',cache:'no-store',headers:{'Content-Type':'application/json',Accept:'application/json',Nonce:nonce},body:JSON.stringify({key:li.getAttribute('data-k')})})
 .then(function(r){setNonce(r.headers.get('Nonce'));return r.json()}).then(function(c){busy=0;if(c&&c.items){paint(c);return}return load().then(function(c2){if(c2&&c2.items)paint(c2)})})
 .catch(function(){busy=0;li.classList.remove('out')})}
function place(){if(!P)return;var r=anchor&&anchor.getBoundingClientRect(),hd=[].filter.call(document.querySelectorAll('header,#ssg'),function(x){var q=x.getBoundingClientRect();return q.height>0&&q.top<=1})[0],top=r&&r.top<120&&r.bottom>0?r.bottom+8:(hd?hd.getBoundingClientRect().bottom+8:64);P.style.setProperty('--cd-top',Math.round(top)+'px');var w=P.offsetWidth||380,left=innerWidth-8-w;if(r)P.style.setProperty('--ar',Math.max(16,Math.min(w-28,r.left+r.width/2-left-6))+'px')}
function open(a){panel();anchor=a||null;lastFocus=document.activeElement;P.classList.remove('all');document.querySelectorAll('.ss-dd.on').forEach(function(o){if(o!==P)o.classList.remove('on')});
 if(!/(?:^|;\s*)woocommerce_items_in_cart=1/.test(document.cookie))paint({items:[],items_count:0});else{var k=known();if(C)paint(C);else if(k)paint(k.c);else skel();if(!k||k.h!==hash()||!C&&!k)load().then(function(c){if(c&&c.items)paint(c)}).catch(function(){if(!k&&!C)location.href=CART})}
 place();BG.classList.add('on');P.classList.add('on');setTimeout(function(){try{P.focus({preventScroll:true})}catch(e){}},30)}
function close(){if(!P)return;P.classList.remove('on');BG.classList.remove('on');if(lastFocus&&lastFocus.focus)try{lastFocus.focus({preventScroll:true})}catch(e){}}
function isCart(a){if(!a||a.closest('#ss-mc'))return false;var h=a.getAttribute('href')||'';if(!h||h.charAt(0)==='#')return false;try{var u=new URL(h,location.href);return u.origin===location.origin&&/\/cart\/?$/.test(u.pathname)&&!u.search}catch(e){return false}}
window.addEventListener('click',function(e){if(e.defaultPrevented||e.button>0||e.metaKey||e.ctrlKey||e.shiftKey||e.altKey)return;var a=e.target.closest&&e.target.closest('a[href]');if(!isCart(a))return;e.preventDefault();e.stopImmediatePropagation();open(a)},true);addEventListener('resize',function(){if(P&&P.classList.contains('on'))place()});
document.addEventListener('keydown',function(e){if(e.key==='Escape'&&P&&P.classList.contains('on'))close()});
if(window.jQuery)jQuery(document.body).on('added_to_cart removed_from_cart',function(){C=null});window.ssCartKnown=function(c){if(c&&c.items){C=null;keep(c)}};
})();</script>
<script id="ss-fv-js">(function(){
if(!window.fetch)return;var API=<?php echo wp_json_encode( home_url( '/wp-json/wc/store/v1' ) ); ?>,AJ=<?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>,ACC=<?php echo wp_json_encode( is_user_logged_in() && function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) . '#favourites' : '' ); ?>,SHOP=<?php echo wp_json_encode( $all ? get_permalink( $all ) : home_url( '/all-products/' ) ); ?>;
var hoverOk=window.matchMedia?matchMedia('(hover:hover) and (pointer:fine)').matches:false,P,anchor,hideT,nonce='';
function ids(){try{return JSON.parse(localStorage.getItem('ss_liked')||'[]').map(String).filter(function(x){return /^[0-9]+$/.test(x)})}catch(e){return []}}
function setIds(a){try{localStorage.setItem('ss_liked',JSON.stringify(a))}catch(e){}badge()}
function esc(s){return String(s==null?'':s).replace(/[&<>"']/g,function(c){return{'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]})}
function dec(s){var d=document.createElement('textarea');d.innerHTML=String(s||'').replace(/<[^>]+>/g,'');return d.value}
function money(v,c){var m=+(c.currency_minor_unit||2),n=(+v)/Math.pow(10,m);return (c.currency_prefix||'')+(n%1?n.toFixed(m):String(Math.round(n)))+(c.currency_suffix||'')}
function favItem(){var it=document.querySelector('#ssg .g-r-fav')||[].slice.call(document.querySelectorAll('#ssg .g-r-it')).filter(function(x){var l=x.querySelector('.g-l');return l?/favou?rites/i.test(l.textContent):false})[0];return it||null}
function badge(){var it=favItem(),n=ids().length;if(!it)return;var a=it.querySelector('.g-a')||it,b=a.querySelector('.ss-fvn');if(!b){if(!n)return;b=document.createElement('span');b.className='ss-fvn';a.style.position='relative';a.appendChild(b)}b.textContent=n;b.style.display=n?'':'none'}
function panel(){if(P)return P;P=document.createElement('div');P.id='ss-fv';P.className='ss-dd';P.setAttribute('role','dialog');P.setAttribute('aria-label','Favorites');document.body.appendChild(P);
 P.addEventListener('mouseenter',function(){clearTimeout(hideT)});P.addEventListener('mouseleave',function(){if(hoverOk)hide()});
 P.addEventListener('click',function(e){var x=e.target.closest('.x');if(x){e.preventDefault();unlike(x.closest('li'));return}var ad=e.target.closest('.ad');if(ad){e.preventDefault();add(ad)}});return P}
function place(){if(!P)return;if(!hoverOk||!anchor){P.style.top='';return}var r=anchor.getBoundingClientRect(),w=P.offsetWidth||380,left=Math.min(innerWidth-w-12,Math.max(12,r.right-w+20));P.style.top=(r.bottom+10)+'px';P.style.left=left+'px';P.style.setProperty('--ar',Math.max(16,Math.min(w-28,r.left+r.width/2-left-6))+'px')}
function paint(list){var n=list.length;
 if(!n){P.innerHTML='<div class="e">No favorites yet.<br>Tap ♡ on any product to save it here.<br><a href="'+esc(SHOP)+'">Browse products</a></div>';place();return}
 var h='<div class="h">Favorites <small>'+n+(n===1?' item':' items')+'</small></div><ul>';
 list.forEach(function(p){var pr=p.prices||{},img=(p.images&&p.images[0])?(p.images[0].thumbnail||p.images[0].src):'',reg=+pr.regular_price,now=+pr.price;
  h+='<li data-id="'+p.id+'">'+(img?'<img src="'+esc(img)+'" alt="" width="56" height="56" loading="lazy">':'<img alt="">')+'<div><a class="n" href="'+esc(p.permalink)+'">'+esc(dec(p.name))+'</a><span class="p">'+(reg>now?'<del style="display:inline;margin-right:4px">'+money(reg,pr)+'</del>':'')+money(now,pr)+'</span></div>'+(p.is_purchasable!==false?'<button type="button" class="ad" data-id="'+p.id+'">Add to cart</button>':'<span></span>')+'<button type="button" class="x" aria-label="Remove from favorites" title="Remove">×</button></li>'});
 h+='</ul>'+(ACC?'<div class="f" style="grid-template-columns:1fr;padding-top:12px"><a class="v" href="'+esc(ACC)+'">Open in my account</a></div>':'<div style="height:10px"></div>');P.innerHTML=h;place()}
var FL=null,FK='';function load(){var a=ids();if(!a.length){FL=[];FK='';if(P)paint([]);return Promise.resolve()}var k=a.join(',');return fetch(API+'/products?per_page=50&include='+k,{credentials:'include',headers:{Accept:'application/json'}}).then(function(r){return r.json()}).then(function(l){l=Array.isArray(l)?l:[];l.sort(function(x,y){return a.indexOf(String(y.id))-a.indexOf(String(x.id))});FL=l;FK=k;if(P)paint(l)})}
function unlike(li){if(!li)return;var id=li.getAttribute('data-id'),a=ids().filter(function(x){return x!==id});setIds(a);li.classList.add('out');
 document.querySelectorAll('.ss-like[data-pid="'+id+'"]').forEach(function(b){b.classList.remove('is-liked')});
 var f=new FormData();f.append('action','ss_rt_like');f.append('pid',id);fetch(AJ,{method:'POST',body:f,credentials:'same-origin'}).then(function(r){return r.json()}).then(function(r){if(r&&r.success&&r.data.liked){var f2=new FormData();f2.append('action','ss_rt_like');f2.append('pid',id);fetch(AJ,{method:'POST',body:f2,credentials:'same-origin'})}}).catch(function(){});
 setTimeout(function(){li.remove();if(!P.querySelector('li'))paint([]);else{var s=P.querySelector('.h small'),n=P.querySelectorAll('li').length;if(s)s.textContent=n+(n===1?' item':' items')}},260)}
function add(b){if(b.classList.contains('ok'))return;b.textContent='…';
 fetch(API+'/cart',{credentials:'include',headers:{Accept:'application/json'}}).then(function(r){nonce=r.headers.get('Nonce')||nonce;return r.json()})
 .then(function(){return fetch(API+'/cart/add-item',{method:'POST',credentials:'include',headers:{'Content-Type':'application/json',Accept:'application/json',Nonce:nonce},body:JSON.stringify({id:+b.getAttribute('data-id'),quantity:1})})})
 .then(function(r){return r.json()}).then(function(c){b.textContent='Added ✓';b.classList.add('ok');if(c&&c.items_count!=null){if(window.ssCartPaint)ssCartPaint(c.items_count)}if(window.jQuery)jQuery(document.body).trigger('wc_fragment_refresh')})
 .catch(function(){b.textContent='Add to cart'})}
function show(a){clearTimeout(hideT);anchor=a;panel();document.querySelectorAll('.ss-dd.on').forEach(function(o){if(o!==P)o.classList.remove('on')});if(!P.classList.contains('on')){var a2=ids();if(!a2.length)paint([]);else if(FL?FK===a2.join(','):false)paint(FL);else{P.innerHTML='<div class="ld">Loading…</div>';place()}P.classList.add('on');load().catch(function(){if(!FL)paint([])})}else place()}
function pre(){if(hoverOk?ids().length:0)setTimeout(function(){if(!FL)load().catch(function(){})},1500)}if(document.readyState==='complete')pre();else addEventListener('load',pre);
function hide(){clearTimeout(hideT);hideT=setTimeout(function(){if(P)P.classList.remove('on')},160)}
function isFav(t){var it=t.closest?t.closest('#ssg .g-r-it'):null;if(it){if(it.classList.contains('g-r-fav'))return it;var l=it.querySelector('.g-l');if(l?/favou?rites/i.test(l.textContent):false)return it}var bl=t.closest?t.closest('#ssg-bar a'):null;if(bl?(bl.classList.contains('gsaved')||/saved/i.test(bl.textContent)):false)return bl;return null}
if(hoverOk){document.addEventListener('mouseover',function(e){var a=isFav(e.target);if(a)show(a)});document.addEventListener('mouseout',function(e){var a=isFav(e.target);if(!a)return;var to=e.relatedTarget;if(to?(a.contains(to)||(P?P.contains(to):false)):false)return;hide()})}
/* a tap / click on Favorites opens the list here (guests used to land on the login page) */
document.addEventListener('click',function(e){var a=isFav(e.target);if(!a)return;if(e.metaKey||e.ctrlKey)return;e.preventDefault();if(hoverOk){show(a);return}if(P?P.classList.contains('on'):false){P.classList.remove('on');return}anchor=null;show(null)},true);
document.addEventListener('click',function(e){if(!P||!P.classList.contains('on'))return;if(P.contains(e.target)||isFav(e.target))return;P.classList.remove('on')});
document.addEventListener('keydown',function(e){if(e.key==='Escape'?P:false)P.classList.remove('on')});
addEventListener('scroll',function(){if(P?P.classList.contains('on'):false)place()},{passive:true});
document.addEventListener('click',function(e){if(e.target.closest?e.target.closest('.ss-like[data-pid]'):null)setTimeout(badge,50)});
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',function(){setTimeout(badge,300)});else setTimeout(badge,300);
})();</script>
	<?php
}, 70 );
