<?php
/**
 * Product page on phones ≤600px (25.12.2026, owner: «карточку товара сделать компактней… вынести в начало в виде кнопок всю инфу,
 * которая внизу… кнопки с заголовками разделов — клацнул, и тебя прокрутило вниз. Содержание типа сделать»).
 * 1) first screen: cover ~44% on the left, title · price · Buy next to it (no big orange band);
 * 2) tags under it as one row of icons (genre · DAW · plugins · BPM · key), like the catalogue cards;
 * 3) «contents»: a row of chips with icons for the sections that really exist below (labels from their headings),
 *    sticky under the header, smooth scroll, the current section lit (IntersectionObserver, no timers).
 * Desktop untouched. Inline CSS+JS only on product pages (~3 KB), no request. Off: option ss_pd_toc_off = 1.
 */
if ( ! defined( 'ABSPATH' ) ) exit;
add_action( 'wp_footer', function () {
	if ( is_admin() || get_option( 'ss_pd_toc_off' ) || ! function_exists( 'is_product' ) || ! is_product() ) return;
	if ( function_exists( 'ss_ico_on' ) && ss_ico_on() ) foreach ( array( 'layers', 'file', 'folder', 'music', 'info', 'help', 'heart', 'play', 'check', 'genre', 'daw', 'plug', 'bpm', 'key', 'license' ) as $n ) $GLOBALS['ss_ico_used'][ $n ] = 1;
	$P = 'html body.single-product div.product';
	?>
<style id="ss-pd-toc">@media(max-width:600px){
<?php echo $P; ?>:before{display:none!important}
<?php echo $P; ?>{display:grid!important;grid-template-columns:44% minmax(0,1fr)!important;column-gap:12px!important;align-items:start!important}
<?php echo $P; ?>>*,<?php echo $P; ?>>.summary>*,<?php echo $P; ?> .summary>.ss-buyrow>*{grid-column:1/-1;min-width:0}
<?php echo $P; ?>>.summary{display:contents!important}
<?php echo $P; ?> .summary>.woocommerce-breadcrumb{display:none!important}
<?php echo $P; ?>>.woocommerce-product-gallery{grid-column:1!important;grid-row:1/span 3!important;width:100%!important;margin:0!important;float:none!important}
<?php echo $P; ?>>.woocommerce-product-gallery img{border-radius:12px!important;box-shadow:0 8px 20px rgba(0,0,0,.4)!important}
<?php echo $P; ?> .summary>h1.product_title{grid-column:2!important;grid-row:1!important;font-size:19px!important;line-height:1.2!important;margin:0!important;padding:0!important}
<?php echo $P; ?> .summary>h1 .ss-h1-sub{display:block;font-size:12px!important;line-height:1.3!important;margin-top:4px!important}
<?php echo $P; ?> .summary>.ss-buyrow{display:contents!important}
<?php echo $P; ?> .ss-buyrow>p.price{grid-column:2!important;grid-row:2!important;margin:6px 0 0!important;font-size:22px!important;line-height:1.2!important}
<?php echo $P; ?> .ss-buyrow>form.cart{grid-column:2!important;grid-row:3!important;margin:6px 0 0!important;width:100%!important}
<?php echo $P; ?> .ss-buyrow>form.cart .single_add_to_cart_button{width:100%!important;height:44px!important;min-height:44px!important;padding:0 10px!important;font-size:14px!important}
<?php echo $P; ?> .summary>.ss-chips{grid-row:4!important;display:flex!important;flex-wrap:nowrap!important;overflow-x:auto;scrollbar-width:none;gap:12px!important;margin:12px 0 0!important;-webkit-mask-image:linear-gradient(90deg,#000 88%,transparent);mask-image:linear-gradient(90deg,#000 88%,transparent)}
<?php echo $P; ?> .summary>.ss-chips::-webkit-scrollbar{display:none}
<?php echo $P; ?> .summary>.ss-chips .ss-chip{flex:none!important;background:none!important;border:0!important;padding:0!important;height:auto!important;font:600 13px/1.3 Roboto,sans-serif!important;color:#E2DCD4!important;display:inline-flex!important;align-items:center;gap:5px;white-space:nowrap}
<?php echo $P; ?> .summary>.ss-chips .ss-chip .ssi{color:#E09900;width:14px;height:14px}
<?php echo $P; ?> .summary>.woocommerce-product-details__short-description{grid-row:5!important;margin:10px 0 0!important}
<?php echo $P; ?> .summary>.ss-mixup{grid-row:6!important;margin:6px 0 0!important}
<?php echo $P; ?>>.ss-toc{grid-row:7!important;position:sticky!important;z-index:20!important}
<?php echo $P; ?> .ss-buyrow>.ss-trust{grid-row:8!important;margin:10px 0 0!important}
.ss-toc{position:sticky;top:57px!important;z-index:20;display:flex;gap:6px;overflow-x:auto;scrollbar-width:none;margin:12px -12px 6px;padding:8px 12px;background:rgba(7,10,18,.94);border-bottom:1px solid rgba(255,255,255,.08);-webkit-mask-image:linear-gradient(90deg,#000 90%,transparent);mask-image:linear-gradient(90deg,#000 90%,transparent)}
.ss-toc::-webkit-scrollbar{display:none}
.ss-toc a{flex:none;display:inline-flex;align-items:center;gap:5px;height:32px;padding:0 11px;border-radius:999px;border:1px solid rgba(255,255,255,.14);background:#131B2E;color:#CBD5E1!important;font:600 13px Roboto,sans-serif;text-decoration:none!important;white-space:nowrap}
.ss-toc a .ssi{width:14px;height:14px;color:#E09900}
.ss-toc a.on{border-color:#E09900;color:#fff!important;background:rgba(224,153,0,.14)}
body.single-product:has(#ssp.is-open) #ssb{display:none!important}
}
@media(max-width:600px){html.ss-lite .ss-toc{background:#070a12}}</style>
<script id="ss-pd-toc-js">(function(){if(!window.matchMedia||!matchMedia('(max-width:600px)').matches)return;var pr=document.querySelector('div.product');if(!pr||pr.querySelector('.ss-toc'))return;
function I(n){return '<svg class="ssi" width="14" height="14" aria-hidden="true"><use href="#ssi-'+n+'"></use></svg>'}
[].forEach.call(pr.querySelectorAll('.summary>.ss-chips .ss-chip'),function(c){if(c.querySelector('.ssi'))return;var t=c.textContent.trim(),n=/bpm/i.test(t)?'bpm':/ableton|live \d|daw|fl studio|logic/i.test(t)?'daw':/plugin|serum|vital|native/i.test(t)?'plug':/^[A-G][#b♯♭]?\s?(m|min|maj|minor|major)?$/i.test(t)?'key':'genre';c.insertAdjacentHTML('afterbegin',I(n))});
var L=[],M=[[/tech spec|spec/i,'Specs','layers'],[/description|about/i,'About','file'],[/inside/i,'What’s inside','folder'],[/how you can use|use it/i,'Use it','music'],[/how it works/i,'How it works','info'],[/faq|questions/i,'FAQ','help'],[/review/i,'Reviews','check'],[/similar|you may like|related/i,'Similar','heart']];
function add(el,t){if(!el||!t)return;for(var i=0;i<M.length;i++)if(M[i][0].test(t)){L.push([el,M[i][1],M[i][2]]);return}L.push([el,t.split(/\s+/).slice(0,2).join(' '),'check'])}
[].forEach.call(pr.children,function(el){if(el.matches('.summary,.woocommerce-product-gallery,script,style')||!el.offsetHeight)return;var h=el.querySelector('h2,p.h');if(!h)return;add(el,h.textContent.trim());var v=el.querySelector('.ss-inside-video');if(v&&v.offsetHeight)L.push([v,'Video','play'])});
var rel=document.querySelector('section.related');if(rel&&rel.offsetHeight&&!pr.contains(rel))add(rel,'Similar');
if(L.length<2)return;var nav=document.createElement('nav');nav.className='ss-toc';nav.setAttribute('aria-label','On this page');
nav.innerHTML=L.map(function(x,i){return '<a href="#" data-k="'+i+'">'+I(x[2])+x[1].replace(/[<&]/g,'')+'</a>'}).join('');
var sm=pr.querySelector('.summary');if(sm&&sm.nextSibling)pr.insertBefore(nav,sm.nextSibling);else pr.appendChild(nav);
var top=function(){var h=[].filter.call(document.querySelectorAll('header'),function(x){var r=x.getBoundingClientRect();return r.height>0&&r.top<=1&&/sticky|fixed/.test(getComputedStyle(x).position)})[0];return h?Math.round(h.getBoundingClientRect().bottom):57};var setTop=function(){nav.style.setProperty('top',top()+'px','important')};setTop();window.addEventListener('scroll',setTop,{passive:true,once:true});
nav.addEventListener('click',function(e){var a=e.target.closest('a[data-k]');if(!a)return;e.preventDefault();var el=L[+a.getAttribute('data-k')][0];el.style.scrollMarginTop=(top()+nav.offsetHeight+8)+'px';el.scrollIntoView({behavior:document.documentElement.classList.contains('ss-lite')?'auto':'smooth',block:'start'})});
if(!window.IntersectionObserver)return;var A=nav.querySelectorAll('a'),cur=-1;function on(k){if(k===cur)return;cur=k;[].forEach.call(A,function(a,i){a.classList.toggle('on',i===k)});var a=A[k];if(a)nav.scrollTo({left:a.offsetLeft-12,behavior:'smooth'})}
var io=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){for(var i=0;i<L.length;i++)if(L[i][0]===e.target){on(i);break}}})},{rootMargin:'-'+(top()+60)+'px 0px -55% 0px'});L.forEach(function(x){io.observe(x[0])})})();</script>
	<?php
}, 30 );
