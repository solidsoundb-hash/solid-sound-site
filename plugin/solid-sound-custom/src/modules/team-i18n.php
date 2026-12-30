<?php
/**
 * Language switch for the team pages /team/crm/ and /team/money/ (30.12.2026, owner via «Задачи»): RU (default) / UA / FR / EN in the
 * header; the choice is kept (localStorage + cookie ss_team_lang, a year). The pages are written in Russian; this small script swaps
 * the texts on the page with ss_team_dict() (team-i18n-dict.php), longest phrases first, and keeps doing it for parts the page adds
 * later (MutationObserver, no timers). People's own data (names, notes typed in fields) is not touched: inputs / textareas are skipped.
 * Admin-only pages, so nothing here reaches visitors.
 */
if ( ! defined( 'ABSPATH' ) ) exit;
require_once __DIR__ . '/team-i18n-dict.php';
function ss_team_lang() { $l = isset( $_COOKIE['ss_team_lang'] ) ? sanitize_key( wp_unslash( $_COOKIE['ss_team_lang'] ) ) : ''; return in_array( $l, array( 'ru', 'ua', 'fr', 'en' ), true ) ? $l : 'ru'; }
function ss_team_i18n() {
	$d = ss_team_dict(); uksort( $d, function ( $a, $b ) { return mb_strlen( $b ) - mb_strlen( $a ); } );
	$pairs = array(); foreach ( $d as $k => $v ) $pairs[] = array( $k, $v[0], $v[1], $v[2] );
	ob_start(); ?>
<style>.tl{display:inline-flex;gap:2px;padding:2px;border:1px solid #333;border-radius:9px;background:#0f0f0f}.tl button{font:700 11.5px Jura,Roboto,sans-serif;letter-spacing:.04em;min-width:30px;height:26px;border:0;border-radius:7px;background:none;color:#a8a29b;cursor:pointer;padding:0 6px}.tl button.on{background:#E09900;color:#000}</style>
<script>(function(){var P=<?php echo wp_json_encode( $pairs, JSON_UNESCAPED_UNICODE ); ?>,I={ua:1,fr:2,en:3},L='ru',orig=new WeakMap(),oa=new WeakMap(),busy=0,C='А-Яа-яЁёЄєІіЇї';
try{L=(document.cookie.match(/(?:^|; )ss_team_lang=(\w+)/)||[])[1]||localStorage.getItem('ss_team_lang')||'ru'}catch(e){}if(!I[L])L='ru';
var R=P.map(function(p){var k=p[0];return k.replace(/[^А-Яа-яЁёЄєІіЇї]/g,'').length<=3?null:new RegExp('(^|[^'+C+'])'+k.replace(/[.*+?^${}()|[\]\\]/g,'\\$&')+'(?![' + C + '])','g')});
function tr(s){if(L==='ru'||!/[А-Яа-яЁё]/.test(s))return s;var t=s.trim(),i,j=I[L];for(i=0;i<P.length;i++)if(P[i][0]===t)return s.replace(t,P[i][j]);for(i=0;i<P.length;i++)if(R[i]&&s.indexOf(P[i][0])>-1){var v=P[i][j];s=s.replace(R[i],function(m,a){return a+v})}return s.replace(/(\d)\s?дн(?![А-Яа-яЁё])/g,'$1 '+{ua:'дн',fr:'j',en:'d'}[L])}
function skip(n){var e=n.parentNode;return !e||/^(SCRIPT|STYLE|TEXTAREA|INPUT)$/.test(e.nodeName)||(e.closest&&e.closest('[data-noi18n]'))}
function node(n){if(n.nodeType===3){if(skip(n))return;if(!orig.has(n))orig.set(n,n.nodeValue);var o=orig.get(n),t=tr(o);if(n.nodeValue!==t)n.nodeValue=t;return}
 if(n.nodeType!==1||/^(SCRIPT|STYLE|TEXTAREA)$/.test(n.nodeName))return;['placeholder','title','aria-label'].forEach(function(a){if(n.hasAttribute&&n.hasAttribute(a)){var m=oa.get(n)||{};if(!(a in m))m[a]=n.getAttribute(a);oa.set(n,m);var t=tr(m[a]);if(n.getAttribute(a)!==t)n.setAttribute(a,t)}});
 if(n.nodeName==='INPUT'&&/^(button|submit)$/.test(n.type)){var m2=oa.get(n)||{};if(!('value' in m2))m2.value=n.value;oa.set(n,m2);n.value=tr(m2.value)}
 for(var c=n.firstChild;c;c=c.nextSibling)node(c)}
function all(){busy=1;node(document.body);busy=0;document.documentElement.lang=L==='ua'?'uk':L;[].forEach.call(document.querySelectorAll('.tl button'),function(b){b.classList.toggle('on',b.dataset.l===L)})}
/* keep the page's own confirm / alert texts in the chosen language too */
var ca=window.alert,cc=window.confirm;window.alert=function(m){return ca.call(window,tr(String(m)))};window.confirm=function(m){return cc.call(window,tr(String(m)))};
function sw(){var h=document.querySelector('.top-in');if(!h||h.querySelector('.tl'))return;var w=document.createElement('div');w.className='tl';w.setAttribute('data-noi18n','');w.setAttribute('role','group');w.setAttribute('aria-label','Language');
 ['ru','ua','fr','en'].forEach(function(l){var b=document.createElement('button');b.type='button';b.dataset.l=l;b.textContent=l.toUpperCase();b.onclick=function(){L=l;try{localStorage.setItem('ss_team_lang',l)}catch(e){}document.cookie='ss_team_lang='+l+';path=/;max-age=31536000;samesite=lax';all()};w.appendChild(b)});
 var h1=h.querySelector('h1');h1&&h1.nextSibling?h.insertBefore(w,h1.nextSibling):h.appendChild(w)}
function go(){sw();all();new MutationObserver(function(ms){if(busy||L==='ru')return;busy=1;ms.forEach(function(m){if(m.type==='characterData'){if(orig.has(m.target)&&m.target.nodeValue!==tr(orig.get(m.target))){orig.set(m.target,m.target.nodeValue);m.target.nodeValue=tr(m.target.nodeValue)}}else m.addedNodes.forEach(function(x){if(x.nodeType===3)orig.delete(x);node(x)})});busy=0}).observe(document.body,{childList:true,subtree:true,characterData:true})}
document.readyState==='loading'?document.addEventListener('DOMContentLoaded',go):go()})();</script>
	<?php return ob_get_clean();
}
