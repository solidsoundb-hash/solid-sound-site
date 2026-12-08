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

function ss_light_on() { return ! get_option( 'ss_light_off' ); }

/* ---------- 1) our jobs → night ---------- */
add_action( 'init', function () {
	if ( ! ss_light_on() || get_transient( 'ss_light_night' ) ) return;
	set_transient( 'ss_light_night', 1, DAY_IN_SECONDS );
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
const SS_ROBOTS_VER = 1;
add_action( 'init', function () {
	if ( ! ss_light_on() || (int) get_option( 'ss_robots_file' ) >= SS_ROBOTS_VER || ! get_option( 'blog_public' ) ) return;
	if ( get_transient( 'ss_robots_try' ) ) return;
	set_transient( 'ss_robots_try', 1, HOUR_IN_SECONDS );
	$f = ABSPATH . 'robots.txt';
	if ( file_exists( $f ) && false === strpos( (string) @file_get_contents( $f ), '# Solid Sound robots' ) ) return;
	$site = wp_parse_url( site_url() );
	$path = ! empty( $site['path'] ) ? $site['path'] : '';
	$txt  = "User-agent: *\nDisallow: $path/wp-admin/\nAllow: $path/wp-admin/admin-ajax.php\n";
	$txt  = apply_filters( 'robots_txt', $txt, '1' );
	if ( false === strpos( $txt, 'Disallow' ) ) return;
	if ( false !== @file_put_contents( $f, "# Solid Sound robots (written by solid-sound-custom/light-load.php, v" . SS_ROBOTS_VER . ")\n" . $txt ) ) update_option( 'ss_robots_file', SS_ROBOTS_VER, false );
}, 99 );
add_action( 'update_option_ss_light_off', function ( $old, $new ) {
	$f = ABSPATH . 'robots.txt';
	if ( $new && file_exists( $f ) && false !== strpos( (string) @file_get_contents( $f ), '# Solid Sound robots' ) ) { @unlink( $f ); delete_option( 'ss_robots_file' ); }
}, 10, 2 );
