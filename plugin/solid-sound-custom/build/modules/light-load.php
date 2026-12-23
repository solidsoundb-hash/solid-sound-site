<?php
/**
 * Light server (owner 08.12.2026 after two 508 «resource limit» errors: «Нам нужен быстрый, лёгенький сайт… чтобы не сразу
 * подгружался и не постоянно работал»; «оптимизируй всё максимально»).
 *  1) Our daily / weekly background jobs ran at whatever time of day they were first scheduled (often daytime, on a
 *     visitor's request). They are moved once to the night (01:00–04:00 UTC = 02:00–05:00 Paris), one every 20 min.
 *  2) WooCommerce Action Scheduler: one batch at a time, smaller batches, and no extra background request started
 *     from visitors' page views (the queue still runs by WP-cron).
 *  3) WordPress Heartbeat (an AJAX call every 15–60 s per open tab): off on the shop front; in the creator space and
 *     wp-admin every 120 s.
 *  4) robots.txt: SEO-tool crawlers that only load the server (Ahrefs, Semrush, Majestic, DotBot, Petal, Bytespider…)
 *     are told not to crawl. Google, Bing, Yandex, DuckDuckGo and AI assistants (GPTBot, ClaudeBot, PerplexityBot) are
 *     not blocked — they bring visitors; AI assistants get Crawl-delay 10.
 * Off: option ss_light_off = 1 (each part has its own check below).
 */
if ( ! defined( 'ABSPATH' ) ) exit;

/* (08.12 evening) checks on every request must cost nothing: «is it off?» is read from the options WordPress has already loaded,
   and all one-off «done / tried at» marks live in ONE autoloaded option (separate options/transients were 10+ DB queries per request). */
function ss_light_on() { $a = wp_load_alloptions(); return empty( $a['ss_light_off'] ); }
function ss_ll( $k, $v = null ) {
	static $s = null;
	if ( null === $s ) { $s = get_option( 'ss_light_st' ); if ( ! is_array( $s ) ) $s = array(); }
	if ( null !== $v ) { $s[ $k ] = $v; update_option( 'ss_light_st', $s, true ); }
	return isset( $s[ $k ] ) ? $s[ $k ] : 0;
}

/* ---------- 1) our jobs → night ---------- */
add_action( 'init', function () {
	if ( ! ss_light_on() || (int) ss_ll( 'night' ) > time() ) return;
	ss_ll( 'night', time() + DAY_IN_SECONDS );
	$jobs = array( 'ss_media_janitor', 'ss_rk_daily', 'ss_leads_gc', 'ss_ssx_daily', 'ss_health_daily', 'ss_kd_weekly', 'ss_pe_week' );
	$slot = 0;
	foreach ( $jobs as $hook ) {
		$next = wp_next_scheduled( $hook );
		$slot++;
		if ( ! $next ) continue;
		$h = (int) gmdate( 'G', $next );
		if ( $h >= 1 && $h < 4 ) continue; /* already at night */
		$ev = wp_get_scheduled_event( $hook );
		if ( ! $ev || ! $ev->schedule ) continue; /* one-off events stay as they are */
		/* same day of the week for weekly jobs, the next night for daily ones */
		$base = strtotime( gmdate( 'Y-m-d', $next ) . ' 01:00:00 UTC' ) + $slot * 20 * MINUTE_IN_SECONDS;
		if ( $base <= time() ) $base += DAY_IN_SECONDS * ( 'weekly' === $ev->schedule ? 7 : 1 );
		wp_unschedule_event( $next, $hook, $ev->args );
		wp_schedule_event( $base, $ev->schedule, $hook, $ev->args );
	}
} , 99 );

/* ---------- 2) Action Scheduler ---------- */
add_filter( 'action_scheduler_queue_runner_concurrent_batches', function ( $n ) { return ss_light_on() ? 1 : $n; } );
add_filter( 'action_scheduler_queue_runner_batch_size', function ( $n ) { return ss_light_on() ? min( (int) $n, 10 ) : $n; } );
add_filter( 'action_scheduler_allow_async_request_runner', function ( $on ) { return ss_light_on() && ! is_admin() ? false : $on; } );

/* ---------- 3) Heartbeat ---------- */
add_action( 'wp_enqueue_scripts', function () {
	if ( ! ss_light_on() || ( function_exists( 'is_wcfm_page' ) && is_wcfm_page() ) ) return;
	wp_deregister_script( 'heartbeat' );
}, 100 );
add_filter( 'heartbeat_settings', function ( $s ) {
	if ( ss_light_on() ) $s['interval'] = 120;
	return $s;
} );

/* ---------- 4) robots.txt ---------- */
add_filter( 'robots_txt', function ( $txt, $public ) {
	if ( ! ss_light_on() || ! $public || false !== strpos( (string) $txt, 'AhrefsBot' ) ) return $txt;
	$bad = array( 'AhrefsBot', 'SemrushBot', 'MJ12bot', 'DotBot', 'PetalBot', 'Bytespider', 'BLEXBot', 'DataForSeoBot', 'serpstatbot', 'SeekportBot', 'Barkrowler', 'MegaIndex', 'AwarioBot', 'ImagesiftBot' );
	/* 22.12 (mem.log: 1 238 crawler hits on forum member profiles in 3 days, ~180 MB of PHP each) — member pages are not for search */
	$txt = preg_replace( '/(User-agent:\s*\*\s*\n)/i', "$1Disallow: /participant/\nDisallow: /participants/\nDisallow: /*/participant/\nDisallow: /*/participants/\n", (string) $txt, 1 );
	$out = "\n# Solid Sound: SEO-tool crawlers load the server and bring no visitors\n";
	foreach ( $bad as $b ) $out .= "User-agent: {$b}\nDisallow: /\n\n";
	/* AI assistants: welcome (visibility in AI search), only slower; their own group must repeat the «*» rules */
	$star = preg_match( '/User-agent:\s*\*\s*\n((?:(?:Allow|Disallow):[^\n]*\n?)+)/i', (string) $txt, $m ) ? trim( $m[1] ) . "\n" : "Disallow: /wp-admin/\nAllow: /wp-admin/admin-ajax.php\n";
	$out .= "# AI search assistants: welcome, just slower\nUser-agent: GPTBot\nUser-agent: OAI-SearchBot\nUser-agent: ClaudeBot\nUser-agent: PerplexityBot\n" . $star . "Crawl-delay: 10\n";
	return rtrim( (string) $txt ) . "\n" . $out;
}, 99, 2 );

/* ---------- 5) robots.txt as a real file ---------- */
/* (08.12.2026) robots.txt was answered by WordPress (whole PHP start-up for every crawler hit) and got 508 while cached pages
   were fine. Once, robots.txt is written as a plain file in the site root from the same rules (WordPress + the filter above),
   so the web server sends it without PHP. Rebuilt when SS_ROBOTS_VER changes; delete the file (or option ss_light_off)
   to go back to the WordPress one. A robots.txt that someone else put there is never overwritten. */
const SS_ROBOTS_VER = 2; /* 22.12: forum member pages closed */
add_action( 'init', function () {
	if ( ! ss_light_on() || (int) ss_ll( 'robots' ) >= SS_ROBOTS_VER || (int) ss_ll( 'robots_try' ) > time() || ! get_option( 'blog_public' ) ) return;
	ss_ll( 'robots_try', time() + DAY_IN_SECONDS );
	$f = ABSPATH . 'robots.txt';
	if ( file_exists( $f ) && false === strpos( (string) @file_get_contents( $f ), '# Solid Sound robots' ) ) return;
	$site = wp_parse_url( site_url() );
	$path = ! empty( $site['path'] ) ? $site['path'] : '';
	$txt  = "User-agent: *\nDisallow: $path/wp-admin/\nAllow: $path/wp-admin/admin-ajax.php\n";
	$txt  = apply_filters( 'robots_txt', $txt, '1' );
	if ( false === strpos( $txt, 'Disallow' ) ) return;
	if ( false !== @file_put_contents( $f, "# Solid Sound robots (written by solid-sound-custom/light-load.php, v" . SS_ROBOTS_VER . ")\n" . $txt ) ) ss_ll( 'robots', SS_ROBOTS_VER );
}, 99 );
add_action( 'update_option_ss_light_off', function ( $old, $new ) {
	$f = ABSPATH . 'robots.txt';
	if ( $new && file_exists( $f ) && false !== strpos( (string) @file_get_contents( $f ), '# Solid Sound robots' ) ) { @unlink( $f ); ss_ll( 'robots', 0 ); }
}, 10, 2 );

/* ---------- 6) bad bots stopped by the web server, before PHP (08.12.2026, «Задачи»/owner after 508) ---------- */
/* A block at the TOP of .htaccess (WordPress rules come later, so they would never reach ours): scripts with no or a tool
   user agent (HeadlessChrome, python-requests, Go-http-client, axios, Scrapy…) get 403; crawlers (bot/crawl/spider in the
   user agent) get 403 on links that only cost server work: ?add-to-cart=, ?orderby=, ?filter_…, ?s=, ?wc-ajax=.
   People and our robots (normal Chrome user agent) are not touched. The old .htaccess is kept as .htaccess.ss-bak.
   Rebuilt when SS_BOTS_VER changes; off: option ss_light_off (the block is removed). */
const SS_BOTS_VER = 1;
function ss_bots_rules() {
	return array(
		'<IfModule mod_rewrite.c>',
		'RewriteEngine On',
		'RewriteCond %{REQUEST_URI} !^/(wp-json|wp-admin|wp-cron\\.php|wp-login\\.php|xmlrpc\\.php) [NC]', /* payment / mail webhooks, cron, logins */
		'RewriteCond %{QUERY_STRING} !(^|&)(wc-api|rest_route)= [NC]',
		'RewriteCond %{HTTP_USER_AGENT} ^-?$ [OR]',
		'RewriteCond %{HTTP_USER_AGENT} (HeadlessChrome|python-requests|python-urllib|aiohttp|Go-http-client|axios|Scrapy|libwww-perl|okhttp|Java/) [NC]',
		'RewriteRule .* - [F,L]',
		'RewriteCond %{HTTP_USER_AGENT} (bot|crawl|spider|slurp) [NC]',
		'RewriteCond %{QUERY_STRING} (^|&)(add-to-cart|orderby|filter_[a-z0-9_-]+|s|wc-ajax)= [NC]',
		'RewriteRule .* - [F,L]',
		'</IfModule>',
	);
}
function ss_bots_write( $on ) {
	$f = ABSPATH . '.htaccess';
	if ( ! is_writable( $f ) ) return false;
	$old = (string) @file_get_contents( $f );
	if ( '' === trim( $old ) ) return false; /* never write a .htaccess that was not there */
	$clean = preg_replace( '/# BEGIN SolidSoundBots.*?# END SolidSoundBots\R*/s', '', $old );
	$new = $on ? "# BEGIN SolidSoundBots\n" . implode( "\n", ss_bots_rules() ) . "\n# END SolidSoundBots\n\n" . $clean : $clean;
	if ( $new === $old ) return true;
	if ( ! file_exists( $f . '.ss-bak' ) ) @file_put_contents( $f . '.ss-bak', $old );
	return false !== @file_put_contents( $f, $new, LOCK_EX );
}
add_action( 'init', function () {
	if ( ! ss_light_on() || (int) ss_ll( 'bots' ) >= SS_BOTS_VER || (int) ss_ll( 'bots_try' ) > time() ) return;
	ss_ll( 'bots_try', time() + DAY_IN_SECONDS );
	if ( ss_bots_write( true ) ) ss_ll( 'bots', SS_BOTS_VER );
}, 99 );
add_action( 'update_option_ss_light_off', function ( $old, $new ) { if ( $new ) { ss_bots_write( false ); ss_ll( 'bots', 0 ); } }, 10, 2 );

/* ---------- 7) every-minute background jobs → every 15 min (08.12.2026, «Задачи»: cron each minute = PHP on a visitor's request) ---------- */
/* AI Engine's internal task runner ran every minute; Jetpack Sync (used by WooPayments' Jetpack connection — not switched off)
   every few minutes. Both now every 15 min. Action Scheduler (WooCommerce) stays as it is. */
add_filter( 'cron_schedules', function ( $s ) { $s['ss_15min'] = array( 'interval' => 15 * MINUTE_IN_SECONDS, 'display' => 'Every 15 minutes (Solid Sound)' ); return $s; } );
add_filter( 'jetpack_sync_incremental_sync_interval', function ( $i ) { return ss_light_on() ? 'ss_15min' : $i; } );
add_filter( 'jetpack_sync_full_sync_interval', function ( $i ) { return ss_light_on() ? 'ss_15min' : $i; } );
add_action( 'init', function () {
	if ( ! ss_light_on() || (int) ss_ll( 'j15' ) > time() ) return;
	ss_ll( 'j15', time() + 6 * HOUR_IN_SECONDS );
	foreach ( array( 'mwai_tasks_internal_run', 'jetpack_sync_cron', 'jetpack_sync_full_cron' ) as $hook ) {
		$ev = wp_get_scheduled_event( $hook );
		if ( ! $ev || 'ss_15min' === $ev->schedule || ! $ev->schedule ) continue;
		wp_unschedule_event( $ev->timestamp, $hook, $ev->args );
		wp_schedule_event( time() + 15 * MINUTE_IN_SECONDS, 'ss_15min', $hook, $ev->args );
	}
}, 99 );

/* ---------- 8) why guests do not get the page cache: a one-off look inside WP Super Cache ---------- */
/* Writes the facts to the option ss_wpsc_diag (read it with wp_get_option); no secrets (the cache secret is never stored). */
/* 23.12 (Оптимизатор #1): this ran once a day on a VISITOR's request (folder walk + file reads + DB write) — now only on demand:
   set option ss_wpsc_diag_req = 1 (MCP), the next request writes ss_wpsc_diag and clears the request. */
add_action( 'init', function () {
	$al = wp_load_alloptions();
	if ( empty( $al['ss_wpsc_diag_req'] ) ) return;
	delete_option( 'ss_wpsc_diag_req' );
	$g = function ( $k ) { return isset( $GLOBALS[ $k ] ) ? $GLOBALS[ $k ] : null; };
	$dir = WP_CONTENT_DIR . '/cache/supercache/';
	$n = 0; $sample = array();
	if ( is_dir( $dir ) ) {
		$it = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $dir, FilesystemIterator::SKIP_DOTS ) );
		foreach ( $it as $f ) { if ( ++$n <= 8 ) $sample[] = substr( str_replace( $dir, '', $f->getPathname() ), 0, 90 ) . ' ' . gmdate( 'm-d H:i', $f->getMTime() ); if ( $n > 3000 ) break; }
	}
	$ht = (string) @file_get_contents( ABSPATH . '.htaccess' );
	update_option( 'ss_wpsc_diag', array(
		'time' => gmdate( 'c' ), 'WP_CACHE' => defined( 'WP_CACHE' ) ? WP_CACHE : 'undefined',
		'advanced_cache' => file_exists( WP_CONTENT_DIR . '/advanced-cache.php' ) ? substr( (string) @file_get_contents( WP_CONTENT_DIR . '/advanced-cache.php', false, null, 0, 300 ), 0, 300 ) : 'missing',
		'cache_enabled' => $g( 'cache_enabled' ), 'super_cache_enabled' => $g( 'super_cache_enabled' ), 'wp_cache_mod_rewrite' => $g( 'wp_cache_mod_rewrite' ),
		'wp_cache_mobile_enabled' => $g( 'wp_cache_mobile_enabled' ), 'wp_cache_not_logged_in' => $g( 'wp_cache_not_logged_in' ), 'wp_cache_no_cache_for_get' => $g( 'wp_cache_no_cache_for_get' ),
		'cache_rejected_uri' => $g( 'cache_rejected_uri' ), 'cache_rejected_user_agent' => $g( 'cache_rejected_user_agent' ), 'wpsc_rejected_cookies' => $g( 'wpsc_rejected_cookies' ),
		'cache_max_time' => $g( 'cache_max_time' ), 'wp_cache_preload_on' => $g( 'wp_cache_preload_on' ),
		'supercache_files' => $n, 'sample' => $sample, 'htaccess_has_wpsc' => false !== strpos( $ht, 'WPSuperCache' ),
		'plugin_active' => function_exists( 'wp_cache_is_enabled' ) || function_exists( 'wp_super_cache_init' ) || defined( 'WPCACHEHOME' ),
	), false );
}, 100 );

/* ---------- 9) WP-cron is not started by visitors' page views (08.12.2026, «Задачи» after the evening 508) ---------- */
/* WordPress starts its background jobs from a visitor's request (an extra PHP request each time jobs are due).
   Now a GitHub robot calls /wp-cron.php every 15 min (.github/workflows/wp-cron.yml) and visitors never start it.
   Safety: if no cron run was seen for 30 min (the robot stopped), visitors start it again as before. */
add_action( 'wp_loaded', function () {
	if ( defined( 'DOING_CRON' ) && DOING_CRON ) { if ( time() - (int) ss_ll( 'cron' ) > 60 ) ss_ll( 'cron', time() ); return; }
	if ( ! ss_light_on() || is_admin() ) return;
	if ( time() - (int) ss_ll( 'cron' ) < 30 * MINUTE_IN_SECONDS ) remove_action( 'wp_loaded', '_wp_cron', 20 );
}, 1 );

/* ---------- 10) /favicon.ico as a real file ---------- */
/* Every browser asks for /favicon.ico; it went through WordPress (a redirect to the site icon, ~1 s of PHP). Once, the site
   icon (or our logo) is copied to /favicon.ico so the web server answers it without PHP. Never overwrites someone's file. */
add_action( 'init', function () {
	if ( ! ss_light_on() || ss_ll( 'fav' ) || (int) ss_ll( 'fav_try' ) > time() ) return;
	ss_ll( 'fav_try', time() + DAY_IN_SECONDS );
	$dst = ABSPATH . 'favicon.ico';
	if ( file_exists( $dst ) ) { ss_ll( 'fav', 'exists' ); return; }
	$id = (int) get_option( 'site_icon' );
	$src = $id ? get_attached_file( $id ) : '';
	if ( $id && function_exists( 'image_get_intermediate_size' ) ) { $m = image_get_intermediate_size( $id, array( 64, 64 ) ); if ( ! empty( $m['path'] ) ) $src = path_join( wp_get_upload_dir()['basedir'], $m['path'] ); }
	if ( ! $src || ! is_readable( $src ) || filesize( $src ) > 200 * 1024 ) return;
	if ( @copy( $src, $dst ) ) ss_ll( 'fav', gmdate( 'c' ) );
}, 99 );

/* ---------- WooCommerce «cart fragments» off on ordinary pages (08.12.2026 night, CPU limit) ---------- */
/* wc-cart-fragments sent POST ?wc-ajax=get_refreshed_fragments (uncached PHP) on every page view of every guest. Our header
   shows the cart count itself (ss-global.js: from the WooCommerce cart cookie, Store API only when the cart changed), so the
   script is kept only on the cart and checkout pages. */
add_action( 'wp_enqueue_scripts', function () {
	if ( ! ss_light_on() || ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() ) ) ) return;
	wp_dequeue_script( 'wc-cart-fragments' );
}, 99 );

/* ---------- 23.12 (Оптимизатор #3) one-off: done-flags of old migrations → autoloaded ----------
   These flags were saved with autoload = no, so every request asked the database for each of them (~20 extra SQL queries
   per visitor) just to learn «already done». Once, they are switched to autoload (values unchanged, code unchanged). */
add_action( 'init', function () {
	$al = wp_load_alloptions();
	if ( ! empty( $al['ss_autoload_flags_v1'] ) || ! function_exists( 'wp_set_option_autoload_values' ) ) return;
	$keys = array( 'ss_brevo_resync', 'ss_cancel_page', 'ss_forest_spirits_removed', 'ss_test_reviews_removed', 'ss_daw_terms_v1', 'ss_demo_lufs_seed',
		'ss_dl_orders_kp', 'ss_dl_check_0112', 'ss_dl_tgf_0112', 'ss_dl_testorder', 'ss_forum_setup_v1', 'ss_forum_setup_v2', 'ss_forum_v4',
		'ss_forum_cleanup_0212', 'ss_forum_cleanup_0212b', 'ss_forum_cleanup_0212c', 'ss_wpsc_secret_0112', 'ss_sale_state', 'ss_user_audit_v' );
	wp_set_option_autoload_values( array_fill_keys( $keys, true ) );
	update_option( 'ss_autoload_flags_v1', gmdate( 'c' ), true );
}, 0 );
