<?php
/**
 * Demo loudness match in the site's players (16.12.2026 owner: «громкость как у наших шаблонов — везде громкая, одинаковая»;
 * «Задачи»: target −9 LUFS / −1 dBTP for all, old demos — gain in the player, the files are not touched).
 * Each product with a measured demo loudness (_ss_lufs: the 9 demos of 16.12 by ffmpeg loudnorm; new demos from the creator's
 * browser, see files-first.php) gets   gain = target − LUFS   (−12…+9 dB) when ANY player on the page starts that file:
 * HTMLMediaElement.play() is wrapped (the players use new Audio() outside the page) + a capturing «play» listener for native controls; Web Audio (MediaElementSource → Gain → limiter at −1.5 dB) is built only on the
 * first play of a matched file, same-origin files only. 0 requests, nothing runs until a person presses ▶.
 * The target is the option ss_demo_lufs (default −9). Off: option ss_demo_level_off = 1.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

/* { «file.mp3»: LUFS } of published products, cached for 12 h (cleared when a demo loudness is saved) */
function ss_demo_level_map() {
	$m = get_transient( 'ss_demo_lufs_map' );
	if ( is_array( $m ) ) return $m;
	$m = array();
	$ids = get_posts( array( 'post_type' => 'product', 'post_status' => 'publish', 'numberposts' => 300, 'fields' => 'ids', 'meta_key' => '_ss_lufs' ) );
	foreach ( $ids as $id ) {
		$lu = (float) get_post_meta( $id, '_ss_lufs', true );
		$mp3 = function_exists( 'ss_product_mp3' ) ? ss_product_mp3( $id ) : '';
		if ( $mp3 && $lu < 0 && $lu > -60 ) $m[ rawurldecode( basename( (string) wp_parse_url( $mp3, PHP_URL_PATH ) ) ) ] = number_format( $lu, 1, '.', '' ); /* a string: no 17-digit floats in the page */
	}
	/* 18.12 the old files (still on the server, may still be linked somewhere) keep their own level */
	foreach ( (array) get_option( 'ss_demo_norm_backup', array() ) as $b ) if ( ! empty( $b['old'] ) && is_numeric( $b['old_lufs'] ?? '' ) && ! isset( $m[ $b['old'] ] ) ) $m[ $b['old'] ] = number_format( (float) $b['old_lufs'], 1, '.', '' );
	set_transient( 'ss_demo_lufs_map', $m, 12 * HOUR_IN_SECONDS );
	return $m;
}
add_action( 'updated_post_meta', function ( $mid, $pid, $key ) { if ( '_ss_lufs' === $key ) delete_transient( 'ss_demo_lufs_map' ); }, 10, 3 );
add_action( 'added_post_meta', function ( $mid, $pid, $key ) { if ( '_ss_lufs' === $key ) delete_transient( 'ss_demo_lufs_map' ); }, 10, 3 );

/* once: the loudness of the 9 demos measured on 16.12.2026 (ffmpeg loudnorm, integrated LUFS) */
add_action( 'init', function () {
	if ( get_option( 'ss_demo_lufs_seed' ) ) return;
	foreach ( array( 2792 => -17.9, 1541 => -12.0, 1102 => -12.1, 752 => -6.8, 341 => -8.6, 340 => -7.7, 338 => -8.3, 61 => -7.2, 60 => -9.1 ) as $id => $lu ) {
		if ( 'product' === get_post_type( $id ) && '' === (string) get_post_meta( $id, '_ss_lufs', true ) ) update_post_meta( $id, '_ss_lufs', $lu );
	}
	update_option( 'ss_demo_lufs_seed', 1, false );
	delete_transient( 'ss_demo_lufs_map' );
} );

add_action( 'wp_footer', function () {
	if ( is_admin() || get_option( 'ss_demo_level_off' ) ) return;
	$m = ss_demo_level_map(); if ( ! $m ) return;
	?>
<script id="ss-dlv">(function(){var M=<?php echo wp_json_encode( $m ); ?>,T=<?php echo wp_json_encode( (float) get_option( 'ss_demo_lufs', -9 ) ); ?>,C=null,W=window.WeakMap?new WeakMap():null;if(!W)return;
/* 16.12 iPhone / iPad: audio routed through Web Audio stops when the screen locks and leaves the lock-screen controls (Media Session —
   the wiki read-aloud, the site player) — there the files play as they are */
if(/iP(hone|ad|od)/.test(navigator.userAgent)||(navigator.platform==='MacIntel'&&navigator.maxTouchPoints>1))return;
function nm(u){try{return decodeURIComponent(String(u||'').split(/[?#]/)[0].split('/').pop())}catch(e){return ''}}
function same(u){try{return new URL(u,location.href).origin===location.origin}catch(e){return false}}
function hook(el){if(!el||el.tagName!=='AUDIO')return;var u=el.currentSrc||el.src,z=M[nm(u)],n=W.get(el);if(z!=null)z=+z;if(z==null&&!n)return;if(!n&&!same(u))return;
 try{if(!C){var AC=window.AudioContext||window.webkitAudioContext;if(!AC)return;C=new AC()}if(C.state==='suspended')C.resume();
  if(!n){var s=C.createMediaElementSource(el),g=C.createGain(),l=C.createDynamicsCompressor();l.threshold.value=-1.5;l.knee.value=0;l.ratio.value=20;l.attack.value=0.002;l.release.value=0.08;s.connect(g);g.connect(l);l.connect(C.destination);n={g:g};W.set(el,n)}
  var db=z==null?0:Math.max(-12,Math.min(9,T-z));n.g.gain.value=Math.pow(10,db/20)}catch(x){}}
/* the site players use new Audio() outside the page (no «play» event reaches the document): hook play() itself, plus native controls */
var P=HTMLMediaElement.prototype,op=P.play;if(op&&!op.__ssdl){P.play=function(){hook(this);return op.apply(this,arguments)};P.play.__ssdl=1}
document.addEventListener('play',function(e){hook(e.target)},true);})();</script>
	<?php
}, 90 );
