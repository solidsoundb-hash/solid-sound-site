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
