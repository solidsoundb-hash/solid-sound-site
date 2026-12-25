<?php
/**
 * One sound at a time (24.12.2026, owner: «нажимаешь плей — какой-то не становится на паузу и играет всё вперемешку»).
 * Every player on the site (bottom player, slider/card players, product demo, home picks, wiki, examples before/after, AI search)
 * plays through HTMLMediaElement.play(): the moment any of them starts, every other audio/video element that is playing gets
 * paused — their own «pause» handlers then flip their ▶/⏸ icons. Works for new Audio() outside the page too (play() is wrapped)
 * and for native controls (capturing «play» listener). Inline, ~0.4 KB, no request, no timer. Off: option ss_one_sound_off = 1.
 */
if ( ! defined( 'ABSPATH' ) ) exit;
add_action( 'wp_head', function () {
	if ( is_admin() || get_option( 'ss_one_sound_off' ) ) return;
	echo '<script id="ss-one-sound">(function(){if(!window.HTMLMediaElement||window.__ss1)return;window.__ss1=1;var P=HTMLMediaElement.prototype,op=P.play,L=[];'
		. 'function claim(m){if(!m||m.muted)return;if(L.indexOf(m)<0)L.push(m);for(var i=0;i<L.length;i++){var x=L[i];if(x!==m&&!x.paused){try{x.pause()}catch(e){}}}}'
		. 'P.play=function(){claim(this);return op.apply(this,arguments)};'
		. 'document.addEventListener("play",function(e){claim(e.target)},true);})();</script>' . "\n";
	/* 25.12 (owner: «когда обновляешь страницу — перекидывает вниз») on a RELOAD without #anchor the page opens at the top:
	   the browser no longer restores the old scroll position there. Back/forward keeps its position; links with #anchor still jump. Off: ss_reload_top_off = 1 */
	if ( ! get_option( 'ss_reload_top_off' ) ) echo '<script id="ss-reload-top">(function(){try{var n=performance.getEntriesByType&&performance.getEntriesByType("navigation")[0];if(!n||n.type!=="reload"||location.hash||!("scrollRestoration" in history))return;history.scrollRestoration="manual";var t=function(){window.scrollTo(0,0)};t();window.addEventListener("DOMContentLoaded",t);window.addEventListener("load",function(){t();setTimeout(function(){history.scrollRestoration="auto"},0)})}catch(e){}})();</script>' . "\n";
	/* 25.12 (owner: the cart badge ran into the orange sign-in button) the count sits inside the cart button, with a gap before sign-in */
	echo '<style id="ss-cart-badge">#ssg .g-r-cart{margin-right:6px}#ssg .g-r-cart .g-cnt{top:3px!important;right:5px!important}#ss-app .ss-mh-cart{margin-right:6px!important}#ss-app .ss-mh-cart .ss-mh-n{top:2px!important;right:2px!important}</style>' . "\n";
}, 1 );
