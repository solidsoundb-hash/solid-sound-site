<?php
/**
 * Add to cart without leaving the page (owner 17.11.2026: «когда товар добавляешь в корзину — не перекидывало на страницу,
 * а просто появлялось количество в корзине сверху»).
 *  - catalog / grids: WooCommerce's own AJAX buttons; the "go to cart after adding" setting is switched off (option);
 *  - product page: the BUY form is sent in the background (Store API), the header cart count goes up, the button says "Added".
 *    Variable products and "Add mixing" (it continues in the calculator on purpose) keep their old behaviour.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

/* belt and braces: even if the option is switched back on, never jump to the cart after adding */
add_filter( 'option_woocommerce_cart_redirect_after_add', function () { return 'no'; } );

add_action( 'wp_footer', function () {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) return;
	?>
<style id="ss-acart-css">.single_add_to_cart_button.ss-acart-busy{opacity:.75;pointer-events:none}.single_add_to_cart_button.ss-acart-ok{background:#16a34a!important;border-color:#16a34a!important;color:#fff!important}
@keyframes ss-acart-pop{0%{transform:scale(1)}40%{transform:scale(1.35)}100%{transform:scale(1)}}.ss-acart-pop{animation:ss-acart-pop .5s ease}</style>
<script id="ss-acart">(function(){
var API=<?php echo wp_json_encode( home_url( '/wp-json/wc/store/v1/cart' ) ); ?>,nonce=null;
function getNonce(){return fetch(API,{credentials:'include',headers:{Accept:'application/json'}}).then(function(r){nonce=r.headers.get('Nonce')||r.headers.get('X-WC-Store-API-Nonce')||nonce;try{if(nonce)sessionStorage.setItem('ss_sn',JSON.stringify([nonce,Date.now()]))}catch(e){}return r.json()})}
/* (08.12.2026 «Задачи»/owner: «В корзину» 3.7–4.3 s — the click first fetched the Store API key, then added: two slow server trips.
   Now the key is fetched ahead (first touch / scroll / pointer over the button) and kept 20 min for this tab; a stale key is retried below.) */
try{var sn=JSON.parse(sessionStorage.getItem('ss_sn')||'null');if(sn&&Date.now()-sn[1]<12e5)nonce=sn[0]}catch(e){}
var P=null,pre=0,PE=['pointerdown','touchstart','scroll','keydown','wheel'];function prefetch(){if(pre)return;pre=1;PE.forEach(function(n){removeEventListener(n,prefetch,true)});if(!nonce)P=getNonce().catch(function(){pre=0;P=null})}
/* 08.12 (508): no Store API request on any scroll/touch of every visitor (bots too) — only when a finger/mouse is on the cart button */document.addEventListener('pointerover',function(e){if(e.target.closest&&e.target.closest('.single_add_to_cart_button'))prefetch()},{passive:true});
function add(id,q){return fetch(API+'/add-item',{method:'POST',credentials:'include',headers:{'Content-Type':'application/json',Accept:'application/json',Nonce:nonce||''},body:JSON.stringify({id:+id,quantity:q})}).then(function(r){return r.json()})}
function paint(n){try{localStorage.setItem('ss_cart_n',String(n))}catch(e){}if(window.ssCartPaint)ssCartPaint(n);
  document.querySelectorAll('.ss-cart-n,.ss-mh-n,.w-cart-quantity,[class*=cart] [class*=badge]').forEach(function(b){b.classList.remove('ss-acart-pop');void b.offsetWidth;b.classList.add('ss-acart-pop')})}
function plain(f,id){if(!f.querySelector('input[name=add-to-cart]')){var h=document.createElement('input');h.type='hidden';h.name='add-to-cart';h.value=id;f.appendChild(h)}f.submit()} /* the old way, with the product id the button used to send */
function label(btn,t){var tn=[].filter.call(btn.childNodes,function(n){return n.nodeType===3&&n.nodeValue.trim()}).pop();if(tn)tn.nodeValue=t;else btn.textContent=t}
document.addEventListener('submit',function(e){
  var f=e.target;if(!f.matches||!f.matches('form.cart')||f.classList.contains('variations_form')||f.classList.contains('grouped_form'))return;
  if(e.defaultPrevented)return; /* "Add mixing" took it */
  var btn=f.querySelector('.single_add_to_cart_button'),id=(f.querySelector('[name=add-to-cart]')||btn||{}).value;if(!id||!window.fetch)return;
  e.preventDefault();if(btn.classList.contains('ss-acart-busy'))return;
  var q=Math.max(1,+((f.querySelector('input.qty')||{}).value||1)),old=btn.innerHTML;btn.classList.add('ss-acart-busy');
  var back=function(){btn.classList.remove('ss-acart-busy','ss-acart-ok');btn.innerHTML=old};
  (nonce?Promise.resolve():(P||getNonce())).then(function(){return add(id,q)}).then(function(j){
    if(j&&j.code&&!/already/i.test((j.code||'')+(j.message||'')))return getNonce().then(function(){return add(id,q)});return j}).then(function(j){
    if(j&&j.code&&!/already/i.test((j.code||'')+(j.message||''))){back();plain(f,id);return} /* real error: the normal way shows WooCommerce's message */
    var n=j&&typeof j.items_count==='number'?j.items_count:null;
    if(n===null)getNonce().then(function(c){if(c&&typeof c.items_count==='number')paint(c.items_count)});else paint(n);
    btn.classList.remove('ss-acart-busy');btn.classList.add('ss-acart-ok');label(btn,/already/i.test(JSON.stringify(j||{}))?'Already in cart ✓':'Added to cart ✓');
    if(window.jQuery)try{jQuery(document.body).trigger('wc_fragment_refresh')}catch(x){}
    setTimeout(back,2200);
  }).catch(function(){back();plain(f,id)});
},false);
})();</script>
	<?php
}, 45 );

/* Cart page: removing an item takes the server 4–7 s and showed nothing (owner 18.11: «исправь»).
   Now the row fades at once with "Removing…", and the header count follows as soon as WooCommerce answers. */
add_action( 'wp_footer', function () {
	if ( ! function_exists( 'is_cart' ) || ! is_cart() ) return;
	?>
<style id="ss-crm-css">.woocommerce-cart-form tr.ss-removing{opacity:.45;pointer-events:none;transition:opacity .2s}
.woocommerce-cart-form tr.ss-removing td.product-name:after{content:"Removing…";display:block;margin-top:4px;color:#F59E0B;font-weight:700;font-size:13px}
.woocommerce-cart-form tr.ss-removing a.remove{animation:ss-crm-spin .8s linear infinite}@keyframes ss-crm-spin{to{transform:rotate(360deg)}}
/* (25.11, Analyst «19 корзин → 1 оформление»): phones only — total + «Proceed to checkout» right under the item.
   «Update cart» hidden (digital items, quantity is always 1), coupon folded into a «Have a coupon?» link,
   the cookie banner sits at the top on this page so it never covers the button. Computer unchanged. */
.ss-cpn-link{display:none}
@media(max-width:600px){
body.woocommerce-cart .woocommerce-cart-form button[name=update_cart]{display:none!important}
body.woocommerce-cart .woocommerce-cart-form td.actions{padding:6px 10px!important;text-align:left}
body.woocommerce-cart .woocommerce-cart-form td.actions .coupon{display:none!important}
body.woocommerce-cart .woocommerce-cart-form td.actions.ss-cpn-on .coupon{display:flex!important;flex-wrap:wrap;gap:8px;margin:6px 0 4px}
body.woocommerce-cart .woocommerce-cart-form td.actions.ss-cpn-on .coupon>*{margin:0!important}
body.woocommerce-cart .woocommerce-cart-form td.actions.ss-cpn-on .coupon input{flex:1 1 150px;min-width:0}
.ss-cpn-link{display:inline-block;padding:6px 2px;color:#F59E0B!important;font-weight:600;font-size:14px;text-decoration:underline!important;background:none;border:0;cursor:pointer}
td.actions.ss-cpn-on .ss-cpn-link{display:none}
body.woocommerce-cart .woocommerce-cart-form{margin-bottom:10px!important}
body.woocommerce-cart .cart-collaterals{margin-top:0!important;padding-top:0!important}
body.woocommerce-cart .cart_totals{margin-top:0!important;padding-top:12px!important;padding-bottom:12px!important}
body.woocommerce-cart .cart_totals>h2{display:none}
body.woocommerce-cart .cart_totals tr.cart-subtotal{display:none}
body.woocommerce-cart .cart_totals th,body.woocommerce-cart .cart_totals td{padding-top:6px!important;padding-bottom:6px!important}
body.woocommerce-cart .wc-proceed-to-checkout{padding:8px 0 0!important;margin:0!important}
body.woocommerce-cart .wc-proceed-to-checkout .checkout-button{display:flex!important;align-items:center;justify-content:center;width:100%;min-height:46px;margin:0!important;box-sizing:border-box;font-size:16px!important}
body.woocommerce-cart .ss-cc{top:8px;bottom:auto!important}
}</style>
<script id="ss-crm">(function(){
document.addEventListener('click',function(e){var a=e.target.closest&&e.target.closest('.woocommerce-cart-form a.remove');if(!a)return;var tr=a.closest('tr');if(tr)tr.classList.add('ss-removing')},true);
/* 25.12: the count comes from the updated cart form itself (no extra Store API read after every change; one debounced paint) */
var syT=0;function sync(){clearTimeout(syT);syT=setTimeout(function(){var f=document.querySelector('.woocommerce-cart-form'),n=0;if(f){[].forEach.call(f.querySelectorAll('tr.cart_item'),function(tr){var q=tr.querySelector('input.qty');n+=q?(+q.value||1):1})}try{localStorage.setItem('ss_cart_n',String(n));var hm=document.cookie.match(/(?:^|;\s*)woocommerce_cart_hash=([^;]*)/);localStorage.setItem('ss_cart_h',hm?hm[1]:'')}catch(x){}if(window.ssCartPaint)ssCartPaint(n)},120)}
if(window.jQuery)jQuery(document.body).on('updated_cart_totals removed_from_cart updated_wc_div',sync);sync();
/* «Have a coupon?» link (phones: the coupon box is folded; CSS shows the link only ≤600px) */
var CPN=<?php echo wp_json_encode( __( 'Have a coupon?', 'woocommerce' ) ); ?>;
function cpn(){var td=document.querySelector('.woocommerce-cart-form td.actions');if(!td||!td.querySelector('.coupon')||td.querySelector('.ss-cpn-link'))return;
var a=document.createElement('button');a.type='button';a.className='ss-cpn-link';a.textContent=CPN;td.insertBefore(a,td.firstChild);
var i=td.querySelector('#coupon_code');if((i&&i.value)||document.querySelector('.woocommerce-error'))td.classList.add('ss-cpn-on');
a.addEventListener('click',function(){td.classList.add('ss-cpn-on');if(i)i.focus()})}
cpn();if(window.jQuery)jQuery(document.body).on('updated_wc_div updated_cart_totals',cpn);
})();</script>
	<?php
}, 46 );

/* (25.11, Analyst «19 корзин → 1 оформление», п. в): checkout on phones (≤600px) — the four blocks above the form
   (Google, bonus, «Returning customer?», «Have a coupon?») become thin rows, so «Billing details» starts on the first screen;
   the cookie banner sits at the top here too, so it never covers the fields or «Place order». Computer unchanged. */
add_action( 'wp_footer', function () {
	if ( ! function_exists( 'is_checkout' ) || ! is_checkout() || ( function_exists( 'is_order_received_page' ) && is_order_received_page() ) ) return;
	?>
<style id="ss-co-m">@media(max-width:600px){
body.woocommerce-checkout .ss-gsi-co{padding:8px 10px!important;margin:0 0 8px!important}
body.woocommerce-checkout .ss-gsi-co>p{display:none}
body.woocommerce-checkout .ss-gsi-co .ss-gsi-btn{min-height:40px}
body.woocommerce-checkout .ss-bonus{padding:8px 12px!important;margin:0 0 6px!important;font-size:13px!important;line-height:1.35}
body.woocommerce-checkout .woocommerce-form-login-toggle,body.woocommerce-checkout .woocommerce-form-coupon-toggle{margin:0!important}
body.woocommerce-checkout .woocommerce-form-login-toggle .woocommerce-info,body.woocommerce-checkout .woocommerce-form-coupon-toggle .woocommerce-info{background:none!important;border:0!important;box-shadow:none!important;padding:5px 2px!important;margin:0!important;min-height:0!important;font-size:13.5px!important;line-height:1.35}
body.woocommerce-checkout .woocommerce-form-login-toggle .woocommerce-info:before,body.woocommerce-checkout .woocommerce-form-coupon-toggle .woocommerce-info:before{display:none!important}
body.woocommerce-checkout form.checkout{margin-top:8px!important}
body.woocommerce-checkout .woocommerce-billing-fields>h3{margin:4px 0 8px!important;font-size:20px!important}
body.woocommerce-checkout .ss-cc{top:8px;bottom:auto!important}
}</style>
	<?php
}, 46 );
