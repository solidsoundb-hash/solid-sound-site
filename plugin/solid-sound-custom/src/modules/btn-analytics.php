<?php
/**
 * Button analytics (16.12.2026 owner: «давай аналитику кнопок тоже сделаем»; list 1–18 approved by «Задачи»).
 * ONE delegated click / change / submit listener on the document → GA4 events through window.ssTrack (custom.php ss-ga4),
 * only when GA4 is configured AND the visitor accepted cookies (ss_consent=yes). No timers, no requests to our server.
 * Already sent elsewhere and not repeated here: view_item, play_demo (now with «place»), add_to_cart, begin_checkout, purchase,
 * generate_lead, search, ai_search_toggle, reference_match, select_task; our own funnel in site-stats.php stays as it is.
 * Every event has page (type of page) and, where it makes sense, place (where on the page) and item_id. No personal data.
 * Off: option ss_btn_ga_off = 1.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'wp_footer', function () {
	if ( is_admin() || get_option( 'ss_btn_ga_off' ) || ! function_exists( 'ss_ga4_id' ) || ! ss_ga4_id() ) return;
	?>
<script id="ss-btn-ga">(function(){if(window.__ssBtnGa)return;window.__ssBtnGa=1;var d=document,B=d.body;
function ok(){return !!window.ssTrack&&/(?:^|;\s*)ss_consent=yes/.test(d.cookie)}
function page(){var p=location.pathname.replace(/^\/(en|ua|de|fr|es|it|pt)(?=\/)/,''),c=B.classList;
 if(c.contains('ss-newhome')||c.contains('home')||p==='/'||p==='')return 'home';if(c.contains('single-product'))return 'product';if(c.contains('woocommerce-cart'))return 'cart';
 if(c.contains('woocommerce-order-received'))return 'thanks';if(c.contains('woocommerce-checkout'))return 'checkout';if(/^\/store-manager/.test(p))return 'cabinet';if(/^\/my-account/.test(p))return 'account';
 var m=/^\/(all-products|templates|presets|music|free|sell|wiki|get-heard|artists-for-managers|services-prices|faq|forum|community)\b/.exec(p);return m?(m[1]==='templates'||m[1]==='presets'||m[1]==='music'?'catalog':m[1].replace(/-/g,'_')):'other'}
function place(el){if(el.closest('#ssg-bar'))return 'bottom_bar';if(el.closest('.s-p,#ssg-sheet'))return 'menu';if(el.closest('#ssg,.l-header'))return 'header';if(el.closest('footer,.l-footer,.ss-ft'))return 'footer';
 if(el.closest('[role=dialog],.ss-pop,.ssmg .md'))return 'modal';if(el.closest('.ssn,.ss-slider,.ssn-slider,.hero'))return 'home_slider';
 if(el.closest('.ssh-card,.w-grid-item,li.product,.ssw-card,.ss-sim,.ssmg .ca'))return 'card';if(el.closest('.summary,.ss-pd,.product-template-default .l-main'))return 'product';return 'page'}
function pid(el){var x=el.closest('[data-pid],[data-product_id],[data-a]');if(x)return x.getAttribute('data-pid')||x.getAttribute('data-product_id')||x.getAttribute('data-a')||'';var c=el.closest('[class*="post-"]');var m=c&&/\bpost-(\d+)\b/.exec(c.className);return m?m[1]:''}
function tx(el){return (el.getAttribute('aria-label')||el.textContent||el.value||'').replace(/\s+/g,' ').trim().slice(0,40)}
function send(n,el,extra){if(!ok())return;var p={page:page()};if(el){p.place=place(el);var i=pid(el);if(i)p.item_id=String(i)}for(var k in extra||{})if(extra[k]!==''&&extra[k]!=null)p[k]=extra[k];try{window.ssTrack(n,p)}catch(e){}}
/* ▶: where the play came from, for the existing play_demo event (custom.php reads window.ssPlace) */
d.addEventListener('pointerdown',function(e){var b=e.target.closest&&e.target.closest('button,a,[role=button],.ssw,.ssh-card');if(b)window.ssPlace=place(b)},true);
d.addEventListener('click',function(e){var el=e.target.closest&&e.target.closest('a,button,[role=button],input[type=submit],label');if(!el)return;var h=(el.getAttribute('href')||'').toLowerCase(),t=tx(el),pg=page();
 if(el.id==='place_order'){var pm=d.querySelector('input[name=payment_method]:checked');send('place_order_click',el,{payment_method:pm?pm.value:''});return}
 if(el.matches('a.remove,.product-remove a,[data-ss-rm],.mini_cart_item a.remove'))return send('remove_from_cart',el);
 if(el.matches('a.checkout-button,.wc-proceed-to-checkout a')||(/\/checkout\/?(\?|$)/.test(h)&&pg!=='checkout'))return send('checkout_click',el);
 if(/\/cart\/?(\?|$)/.test(h)&&pg!=='cart'&&el.closest('#ssg,#ssg-bar,.l-header,.s-p'))return send('cart_open',el);
 if(el.matches('a[hreflang]')&&el.closest('#ssg,.ss-flags,.s-p,.lang-item'))return send('lang_switch',el,{from:(d.documentElement.lang||'').slice(0,2),to:el.getAttribute('hreflang')});
 if(el.hasAttribute('data-cur'))return send('currency_switch',el,{to:el.getAttribute('data-cur')});
 if(el.matches('.w-filter-opener'))return send('filter_use',el,{filter:t.toLowerCase(),value:'open'});
 if(el.matches('.ssmg .rq[data-a]'))return send('request_artist',el);
 if(el.matches('.ss-gsi-btn')||el.closest('.ss-gsi-btn'))return send('login_click',el,{method:'google'});
 if(/ss_tab=login|\/my-account\/?$/.test(h)&&/log ?in|sign ?in|account/i.test(t)&&el.closest('#ssg,#ssg-bar,.s-p,.l-header,.ss-pop'))return send('login_click',el,{method:'link'});
 if(/\/sell\/?(\?|#|$)|ss_tab=sell|vendor-register/.test(h))return send('sell_start',el);
 if(el.closest('.ss-aic-b,.ss-aic-c,.ss-aic-pick')||/write with ai|ai cover|ai name/i.test(t))return send('ap_ai',el,{tool:t.toLowerCase()});
 if(/fav|wish|saved/i.test((el.className&&el.className.baseVal!==undefined?el.className.baseVal:el.className)+' '+(el.getAttribute('aria-label')||''))&&!el.closest('#ssg-bar'))return send('favorite',el,{on:el.getAttribute('aria-pressed')==='true'||el.classList.contains('on')?'off':'on'});
 if(pg==='free'&&/download|get (it|the|free)|free pack/i.test(t))return send('free_pack',el);
 if(el.closest('#ssg-bar,.s-p')||(el.closest('#ssg')&&el.tagName==='A'))return send('menu_click',el,{label:t.toLowerCase()})},true);
d.addEventListener('change',function(e){var el=e.target;if(!el||!el.closest)return;
 if(el.closest('.ss-mixup')&&el.type==='checkbox')return send('upsell_mixing',el,{on:el.checked?'on':'off'});
 if(el.closest('.w-filter')&&(el.type==='checkbox'||el.type==='radio'||el.tagName==='SELECT')){var w=el.closest('.w-filter-item'),ti=w&&w.querySelector('.w-filter-item-title');send('filter_use',el,{filter:ti?tx(ti).toLowerCase():'',value:(el.tagName==='SELECT'?el.value:(el.closest('label')?tx(el.closest('label')):el.value)).slice(0,40)})}},true);
d.addEventListener('submit',function(e){var f=e.target;if(!f||!f.matches)return;
 if(f.id==='ssgh-form')return send('get_heard_submit',f,{mgr_ok:f.querySelector('input[name=mgr_ok]:checked')?'yes':'no'});
 if(f.closest('#ssmg-md'))return send('request_artist_sent',f);
 if(f.id==='solid-sound-upload-form'){var q=f.querySelector('input[name=ss_qa]'),s='';try{s=q?String(JSON.parse(q.value).score||''):''}catch(x){}var fm=f.querySelector('.ss-ap-format input:checked');send('ap_send',f,{format:fm&&fm.closest('label')?tx(fm.closest('label')).toLowerCase():'',qa_score:s})}},true);
})();</script>
	<?php
}, 95 );
