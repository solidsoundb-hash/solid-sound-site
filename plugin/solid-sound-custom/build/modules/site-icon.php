<?php
/* 23.12.2026 владелец: во вкладке и на ярлыке — тёмно-синий квадрат со скруглёнными углами, по центру логотип шапки.
   Меняем ссылки 32/192/180 и плитку Windows в <head>: статичные файлы, без запросов к серверу. Откат: опция ss_icon_old=1 (вернёт site_icon 353). */
if ( ! defined( 'ABSPATH' ) ) exit;
add_filter( 'site_icon_meta_tags', function ( $tags ) {
	if ( get_option( 'ss_icon_old' ) ) return $tags;
	$u = content_url( '/uploads/' );
	foreach ( (array) $tags as $i => $t ) {
		if ( strpos( $t, 'apple-touch-icon' ) !== false ) $tags[ $i ] = '<link rel="apple-touch-icon" href="' . esc_url( $u . 'ss-icon4-apple-180.png' ) . '" />';
		elseif ( strpos( $t, 'sizes="192x192"' ) !== false ) $tags[ $i ] = '<link rel="icon" href="' . esc_url( $u . 'ss-icon4-192.png' ) . '" sizes="192x192" />';
		elseif ( strpos( $t, 'sizes="32x32"' ) !== false ) $tags[ $i ] = '<link rel="icon" href="' . esc_url( $u . 'ss-icon4-32.png' ) . '" sizes="32x32" />';
		elseif ( strpos( $t, 'msapplication-TileImage' ) !== false ) $tags[ $i ] = '<meta name="msapplication-TileImage" content="' . esc_url( $u . 'ss-icon4-512.png' ) . '" />';
	}
	return $tags;
} );
