<?php
/* 15.12.2026 SEO/GEO (owner: «SEO и GEO адаптация из того, что уже есть»): a short direct answer + FAQ at the end of key
   EN pages, with FAQPage markup — so ChatGPT / Perplexity / Google AI can quote a fact-based answer.
   Texts: Copywriter (docs/copy/geo-*.md, branch copy/geo-1215), facts checked by SEO against the live pages 15.12.
   No JS, no requests, ~1 KB CSS only on these pages. English only for now (translations later via dictionaries).
   Off: option ss_geo_faq_off. */
if ( ! defined( 'ABSPATH' ) ) exit;

function ss_geo_faq_data() {
	$prices = 'https://solid-sound.net/en/services-prices/';
	$lic    = 'https://solid-sound.net/en/license/';
	return array(
		/* services: no own block — the 5 new questions go into the page's existing «Questions & answers» (.pr-faq), and
		   FAQPage covers old + new questions */
		'services-prices' => array(
			'',
			array(
				array( 'How much does mixing and mastering cost online?', 'At Solid Sound, mixing starts from €69 for 2–8 tracks, and that price already includes stereo mastering. Mastering a finished mix on its own starts from €35. The Mix + Master bundle starts from €99 and adds stem mastering, streaming and club masters, and a 30-minute call with the engineer. Bigger projects cost more; the calculator shows your exact price.' ),
				array( 'Is mastering included in mixing?', 'Yes. Every Solid Sound mixing package (Start, Pro and Ultra) includes Stereo Mastering Pro at no extra cost. Want stem mastering, separate streaming and club masters, and the stems back? Choose a Mix + Master bundle instead.' ),
				array( 'How much does album mastering cost per track?', 'Stereo Mastering Pro is €35 per track, and Stem Mastering is €59. Send an album or EP of 5 or more songs and every song is 20% off, mastered for one consistent sound across the record. The album calculator adds it up for you.' ),
				array( 'How many revisions do I get?', 'Each package says how many. Mixing comes with 3, 5 or 10 revisions depending on its size, and stereo mastering with 2. One revision is one list of changes sent in a single message. Need more? Extra revisions can be added at any time.' ),
				array( 'How long does mixing and mastering take?', 'Stereo mastering takes 24–48 hours. Mixing takes 2–3 days for 2–8 tracks, 5–7 days for 9–31 tracks and 7–9 days for 32–52 tracks. Need it sooner? Rush delivery is +€30.' ),
			),
		),
		'free-demo-feedback' => array(
			'Solid Sound gives free feedback on your track. Send a link, your email and genre, and our engineers reply by email with honest notes on the arrangement, the mix and the master. It\'s free, with no payment and no obligation. If you then want the fixes done for you, mixing starts from €69.',
			array(
				array( 'Can I get free feedback on my track online?', 'Yes. Solid Sound\'s engineers listen to your track for free and send their notes by email. Paste a link to the track, add your email and genre, and tell us what to focus on: the drop, the vocal, the low end, the loudness. There\'s nothing to pay and no account to create.' ),
				array( 'What do I get in the feedback?', 'Written notes on three things: the arrangement, the mix and the master. Where does the energy drop? Do the kick and bass fight and muddy the low end? Why does the track sound quieter than others on streaming? Each note says what to try first, so you can fix it yourself in your own project.' ),
				array( 'Is it really free? What\'s the catch?', 'It\'s free, with no strings attached. You don\'t pay, and you don\'t have to order anything afterwards. The form has a box for our free packs and news, at most 2 emails a month. It\'s unticked by default, and you can unsubscribe anytime.' ),
				array( 'What link should I send?', 'Any link we can open and play straight away, to your finished stereo mix, not separate stems. A private streaming link or a file-sharing link both work. If there\'s one part you\'re unsure about, say so in "What should we focus on?". A specific question gets a specific answer.' ),
				array( 'What if my track needs mixing after the feedback?', 'Then Solid Sound can do it, but only if you want. Mixing starts from €69 with stereo mastering included, and mastering on its own from €35. If the arrangement needs work, Project Rework starts from €190. Current prices are on the <a href="' . $prices . '">services page</a>.' ),
			),
		),
		'free' => array(
			'Solid Sound\'s free zone has two things. Free Ableton templates, presets and samples go to subscribers by email as each pack drops; the first one is on its way. Free track feedback from our engineers is open right now. One short form gets you in: at most 2 emails a month, and you can unsubscribe anytime.',
			array(
				array( 'Where can I download free Ableton templates?', 'On the Solid Sound free zone. Fill in one short form, and every free pack (Ableton templates, presets, samples) comes straight to your inbox as it drops. The first drop is still being prepared, so subscribing now means you get it before anyone else.' ),
				array( 'Do I need an account to get the free packs?', 'No. You don\'t create an account or set a password. Just your name, your email and what you do: producer, DJ, learning production, content creator or artist. That\'s all we need to send you the packs.' ),
				array( 'How many emails will I get?', 'Two a month at most: free packs, new releases and the occasional offer. You can unsubscribe anytime, and you stop getting them.' ),
				array( 'Can I get feedback on my track for free too?', 'Yes, and you don\'t have to wait for anything. The same page has a free feedback form. Send a link to your track, and Solid Sound\'s engineers reply by email with honest notes on the arrangement, the mix and the master.' ),
			),
		),
		'templates' => array(
			'Solid Sound sells full Ableton Live techno and dark techno projects. Each one is a finished track you can open, take apart and learn from. All six run on Ableton\'s own devices with no external plugins, at 128–130 BPM, made in Live 10 or 11. Change the main melodies and you can release your track.',
			array(
				array( 'Where can I buy techno Ableton project files?', 'Solid Sound sells six full techno projects for Ableton Live: Pitch, Mutualism, Intricate, Infinity, Kratos and Protos. Each is a complete arranged track, from the first kick to the outro, so you see exactly how the drums, bass, automation and mixdown were built. Current prices are on each product page.' ),
				array( 'Do the templates need third-party plugins?', 'No. All six Solid Sound templates are marked "No External Plugins". They open and play with Ableton Live\'s own instruments and effects, so nothing goes missing when you load the project.' ),
				array( 'Which Ableton version do I need?', 'It depends on the project. Kratos and Protos were made in Ableton Live 10 and open in Live 10 or newer. Pitch, Mutualism, Intricate and Infinity were made in Live 11, so you need Live 11 or newer.' ),
				array( 'Can I release a track made from a template?', 'Yes, if you change all the main melodies. Then you can release it on a label or on Spotify, and use it in videos, ads or games. Rendering the template as it is and releasing it is not allowed. Samples, presets and processing racks from the project are free to use in your own tracks. Details are in the <a href="' . $lic . '">License Agreement</a>.' ),
				array( 'What\'s the difference between the techno and dark techno templates?', 'Five of the six (Mutualism, Intricate, Infinity, Kratos and Protos) are tagged both techno and dark techno. Pitch is straight techno at 130 BPM in B minor. To find a project in your key, filter by BPM and root key in the catalog.' ),
			),
		),
	);
}

/* which block for the current request: EN page with one of the slugs above */
function ss_geo_faq_key() {
	static $k = null;
	if ( null !== $k ) return $k;
	$k = '';
	if ( get_option( 'ss_geo_faq_off' ) || ! is_page() ) return $k;
	if ( function_exists( 'pll_current_language' ) && 'en' !== pll_current_language() ) return $k;
	if ( function_exists( 'ss_vp_lang' ) && ss_vp_lang() ) return $k; /* virtual DE/FR/ES pages */
	$slug = (string) get_post_field( 'post_name', get_queried_object_id() );
	$d = ss_geo_faq_data();
	if ( isset( $d[ $slug ] ) ) $k = $slug;
	return $k;
}

add_filter( 'the_content', function ( $c ) {
	static $done = false;
	/* only in the page body (after <head>: excerpts built for meta tags also run the_content) */
	if ( $done || ! did_action( 'wp_head' ) || doing_action( 'wp_footer' ) ) return $c;
	$k = ss_geo_faq_key();
	if ( ! $k || get_the_ID() !== get_queried_object_id() ) return $c;
	$done = true;
	$d = ss_geo_faq_data()[ $k ];
	$allow = array( 'a' => array( 'href' => array() ) );
	if ( '' === $d[0] ) { /* inject into the page's own FAQ */
		$p = strpos( $c, '<section class="pr-faq">' );
		$e = false === $p ? false : strpos( $c, '</section>', $p );
		if ( false === $e ) return $c;
		$add = '';
		foreach ( $d[1] as $q ) $add .= '<details><summary>' . esc_html( $q[0] ) . '</summary><p>' . wp_kses( $q[1], $allow ) . '</p></details>';
		$c = substr_replace( $c, $add, $e, 0 );
		$ld = array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array() );
		if ( preg_match_all( '#<details><summary>(.*?)</summary><p>(.*?)</p></details>#s', substr( $c, $p, $e - $p + strlen( $add ) ), $m, PREG_SET_ORDER ) ) {
			foreach ( $m as $x ) $ld['mainEntity'][] = array( '@type' => 'Question', 'name' => html_entity_decode( wp_strip_all_tags( $x[1] ), ENT_QUOTES, 'UTF-8' ), 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => html_entity_decode( wp_strip_all_tags( $x[2] ), ENT_QUOTES, 'UTF-8' ) ) );
		}
		return $c . '<script type="application/ld+json">' . wp_json_encode( $ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>';
	}
	$h = '<section class="ss-geo" aria-labelledby="ss-geo-h"><h2 id="ss-geo-h">Quick answers</h2><p class="ss-geo-a">' . esc_html( $d[0] ) . '</p>';
	$ld = array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array() );
	foreach ( $d[1] as $q ) {
		$h .= '<details><summary>' . esc_html( $q[0] ) . '</summary><p>' . wp_kses( $q[1], $allow ) . '</p></details>';
		$ld['mainEntity'][] = array( '@type' => 'Question', 'name' => $q[0], 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => wp_strip_all_tags( $q[1] ) ) );
	}
	$h .= '</section>';
	$h .= '<style>.ss-geo{max-width:860px;margin:48px auto 32px;padding:0 16px;font-size:15px;line-height:1.6}.ss-geo h2{font-size:clamp(20px,2.4vw,26px)!important;margin:0 0 10px!important}.ss-geo-a{margin:0 0 16px;opacity:.9}.ss-geo details{border-top:1px solid rgba(255,255,255,.12);padding:10px 0}.ss-geo details:last-child{border-bottom:1px solid rgba(255,255,255,.12)}.ss-geo summary{cursor:pointer;font-weight:600;list-style-position:outside}.ss-geo details p{margin:8px 0 0;opacity:.85}.ss-geo a{text-decoration:underline}</style>';
	$h .= '<script type="application/ld+json">' . wp_json_encode( $ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>';
	return $c . $h;
}, 20 );

/* 15.12 GEO: product-specific questions (Copywriter, facts from the product pages and /license/ 15.12) go first in the
   product's own FAQ card (.ss-faq3, custom.php, woocommerce_after_single_product_summary @7); numbers re-counted;
   one FAQPage for the whole card. EN only. Price is left out on purpose (Offer markup carries it). */
function ss_geo_product_faq() {
	$rel = 'Yes, once you have changed all the main melodies. That\'s the minimum the Solid Sound license asks; you can keep the drum samples, patterns, structure, effects and processing. Releasing the template rendered as is isn\'t allowed. Its samples, presets and racks are royalty-free in your own tracks. Want it only for you? Request an exclusive license and we reply with the price within 24 hours.';
	return array(
		'mutualism' => array(
			array( 'What is the Mutualism Ableton template?', 'Mutualism is a dark techno Ableton Live template by Solid Sound: a full 6:06 track at 128 BPM in G, built only with Ableton\'s built-in devices, so it opens in Live 11 or later on PC and Mac without third-party plugins. Inside are 15 MIDI, 3 audio and 2 return tracks. Instant download.' ),
			array( 'What is inside the Mutualism project?', 'A ZIP with the Ableton Live project and all the samples it uses. The set has 15 MIDI tracks, 3 audio tracks and 2 return tracks, with a full arrangement from intro to breakdown and drop. Because the parts are MIDI, you can solo any track and see how the kick, the bass and the percussion lock together.' ),
			array( 'What tempo, key and style is Mutualism?', '128 BPM, in G, 6:06 long. It\'s hypnotic dark techno inspired by Adam Beyer and Vitaly Mc\'lay: driving drums, a deep bass line and sharp percussive shots. It uses few elements, so the project stays easy to read while still showing a full club arrangement.' ),
			array( 'Can I release a track made from Mutualism?', $rel ),
		),
		'pitch' => array(
			array( 'What is the Pitch Ableton template?', 'Pitch is a techno Ableton Live template by Solid Sound: a 7:30 club track at 130 BPM in B minor, inspired by Dino Maggiorana. It\'s built with Ableton\'s stock devices, so it opens in Live 11 or later on PC and Mac with no third-party plugins. Inside are 17 MIDI, 3 audio and 2 return tracks. Instant download.' ),
			array( 'What is inside the Pitch project?', 'A ZIP with the Ableton Live project and all the samples it uses. The set has 17 MIDI tracks, 3 audio tracks and 2 return tracks, arranged as a full 7:30 club track rather than a short loop. You can solo each part and see how the groove is layered, how tension builds into the drop and how the low end stays tight.' ),
			array( 'What tempo, key and style is Pitch?', '130 BPM, in B minor, 7:30 long. It\'s energetic, hypnotic techno inspired by the driving style of Dino Maggiorana. It suits producers who already know the basics of Ableton and want to study a professional techno arrangement from start to finish.' ),
			array( 'Can I release a track made from Pitch?', $rel ),
		),
	);
}
function ss_geo_product_key() {
	if ( get_option( 'ss_geo_faq_off' ) || ! function_exists( 'is_product' ) || ! is_product() ) return '';
	if ( function_exists( 'pll_current_language' ) && 'en' !== pll_current_language() ) return '';
	if ( function_exists( 'ss_vp_lang' ) && ss_vp_lang() ) return '';
	$slug = (string) get_post_field( 'post_name', get_queried_object_id() );
	return isset( ss_geo_product_faq()[ $slug ] ) ? $slug : '';
}
add_action( 'woocommerce_after_single_product_summary', function () { if ( ss_geo_product_key() ) ob_start(); }, 6 );
add_action( 'woocommerce_after_single_product_summary', function () {
	$k = ss_geo_product_key(); if ( ! $k ) return;
	echo ss_geo_product_inject( (string) ob_get_clean(), ss_geo_product_faq()[ $k ] );
}, 8 );
function ss_geo_product_inject( $h, $qs ) {
	$p = strpos( $h, '<div class="ss-faq3-in">' );
	if ( false === $p ) return $h;
	$add = '';
	foreach ( $qs as $q ) $add .= '<details><summary><b>00</b>' . esc_html( $q[0] ) . '<i></i></summary><p>' . wp_kses( $q[1], array( 'a' => array( 'href' => array() ) ) ) . '</p></details>';
	$p += strlen( '<div class="ss-faq3-in">' );
	/* the general «Can I release music made with it?» is replaced by the product's own answer — no duplicate */
	$h = preg_replace( '#<details><summary><b>\d\d</b>Can I release music made with it\?<i></i></summary>.*?</details>#s', '', $h, 1 );
	$h = substr_replace( $h, $add, $p, 0 );
	$n = 0;
	$h = preg_replace_callback( '#<summary><b>\d\d</b>#', function () use ( &$n ) { return '<summary><b>' . sprintf( '%02d', ++$n ) . '</b>'; }, $h );
	$e = strpos( $h, '</section>', $p );
	$ld = array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array() );
	if ( false !== $e && preg_match_all( '#<summary><b>\d\d</b>(.*?)<i></i></summary><p>(.*?)</p></details>#s', substr( $h, $p, $e - $p ), $m, PREG_SET_ORDER ) ) {
		foreach ( $m as $x ) $ld['mainEntity'][] = array( '@type' => 'Question', 'name' => html_entity_decode( wp_strip_all_tags( $x[1] ), ENT_QUOTES, 'UTF-8' ), 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => trim( html_entity_decode( wp_strip_all_tags( $x[2] ), ENT_QUOTES, 'UTF-8' ), " →" ) ) );
	}
	return $h . '<script type="application/ld+json">' . wp_json_encode( $ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>';
}
