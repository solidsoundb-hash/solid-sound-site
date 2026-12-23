<?php
/* 23.12.2026 владелец: иконка — оригинальный золотой логотип, но без серой чёрточки справа.
   Чёрточку давали полупрозрачные серые точки у левого края fav.png (40×40): при уменьшении до 16 px они «перетекали» на правый край.
   fav-clean.png — та же картинка без этих точек; ss-fav-32.png — она же, заранее уменьшенная до 32 px (браузеру не нужно сжимать).
   Только ссылки в <head>, статичные файлы, без запросов к серверу. Откат: опция ss_icon_old=1. */
if ( ! defined( 'ABSPATH' ) ) exit;
add_filter( 'site_icon_meta_tags', function ( $tags ) {
	if ( get_option( 'ss_icon_old' ) ) return $tags;
	$u = content_url( '/uploads/' );
	foreach ( (array) $tags as $i => $t ) {
		if ( strpos( $t, 'apple-touch-icon' ) !== false ) $tags[ $i ] = '<link rel="apple-touch-icon" href="' . esc_url( $u . 'ss-fav2-40.png' ) . '" />';
		elseif ( strpos( $t, 'sizes="192x192"' ) !== false ) $tags[ $i ] = '<link rel="icon" href="' . esc_url( $u . 'ss-fav2-40.png' ) . '" sizes="192x192" />';
		elseif ( strpos( $t, 'sizes="32x32"' ) !== false ) $tags[ $i ] = '<link rel="icon" href="' . esc_url( $u . 'ss-fav2-32.png' ) . '" sizes="32x32" />';
		elseif ( strpos( $t, 'msapplication-TileImage' ) !== false ) $tags[ $i ] = '<meta name="msapplication-TileImage" content="' . esc_url( $u . 'ss-fav2-40.png' ) . '" />';
	}
	return $tags;
} );
