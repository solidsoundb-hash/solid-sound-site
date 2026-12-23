<?php
/* 23.12.2026 владелец: ярлык на телефоне — золотой логотип на тёмно-синем круге. Вкладка браузера (32 px) остаётся старой (site_icon 353).
   Меняем только ссылки 180/192 в <head>: статичные файлы, без запросов к серверу. Откат: опция ss_icon_old=1 (или убрать этот файл). */
if ( ! defined( 'ABSPATH' ) ) exit;
add_filter( 'site_icon_meta_tags', function ( $tags ) {
	if ( get_option( 'ss_icon_old' ) ) return $tags;
	$u = content_url( '/uploads/' );
	foreach ( (array) $tags as $i => $t ) {
		if ( strpos( $t, 'apple-touch-icon' ) !== false ) $tags[ $i ] = '<link rel="apple-touch-icon" href="' . esc_url( $u . 'ss-icon-navy2-apple-180.png' ) . '" />';
		elseif ( strpos( $t, 'sizes="192x192"' ) !== false ) $tags[ $i ] = '<link rel="icon" href="' . esc_url( $u . 'ss-icon-navy2-192.png' ) . '" sizes="192x192" />';
		elseif ( strpos( $t, 'msapplication-TileImage' ) !== false ) $tags[ $i ] = '<meta name="msapplication-TileImage" content="' . esc_url( $u . 'ss-icon-navy2-512.png' ) . '" />';
	}
	return $tags;
} );
