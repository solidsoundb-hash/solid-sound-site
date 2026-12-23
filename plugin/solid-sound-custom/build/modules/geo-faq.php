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
		'music' => array( '', array(
			array( 'Can I use this music in YouTube videos and podcasts?', 'Yes. The tracks are licensed royalty-free for videos, podcasts and business projects, including YouTube and social media. You buy the license once and don\'t pay per view or per stream. After purchase you get a personal license certificate for your records.' ),
			array( 'What files do I get?', 'A full-length track, ready for any video editor or DAW; Time Goes Fast comes as WAV and MP3. The download is available right after purchase on the order page, by email and in your account.' ),
			array( 'Can I share or resell the music file?', 'No. You can use the track in your own projects, but you may not resell or share the file itself, on its own or in a music library. Not sure your project fits? Ask through the Questions link on the product page before you buy.' ),
		), '<p>Find music by the feeling you need, not by genre. Every track here is licensed royalty-free for videos, podcasts and business projects: you buy the license once and use the track without paying per view or per stream, and you get a personal license certificate after purchase. Each one is a full-length track, ready for any video editor.</p><h3>Royalty-free documentary piano music</h3><p>Time Goes Fast is a solo piano piece in A minor, 2:49 long, slow and gentle. It suits documentaries, life stories, interviews and quiet podcast intros, and leaves room for a voice-over. If you need calm cinematic piano music for video, peaceful and emotional without getting in the way of the story, start here.</p><h3>Upbeat royalty-free music for video</h3><p>Techno Christmas Synthwave by WavaChop is a melodic techno track at 130 BPM in D, 3:18 long, with a driving, festive feel for montages, product shots, intros and ads.</p><p>Listen to the full demo on each product page to check the mood against your footage before you buy. New tracks from our authors are added to this page as they are released.</p>', 'Royalty-free music for video, by mood' ),
		'presets' => array( '', array(), '<p>Melodic Techno Presets is a pack of 4 Serum presets for uplifting, emotional leads, melodic layers and hooks. Load one into your project and start writing, or open it to see how the sound is built: oscillators, filters, modulation and effects. Every preset stays fully editable, so you can change the wavetables and effects and save the result as your own sound.</p><p>The pack works in Serum by Xfer Records, version 1.363 or later, on PC and Mac, as .fxp files (1 MB in total). The presets are royalty-free in your own music, including tracks you release; the preset files themselves can\'t be resold or shared.</p>', 'Melodic techno presets for Serum' ),
		'templates' => array(
			'Solid Sound sells full Ableton Live techno and dark techno projects. Each one is a finished track you can open, take apart and learn from. All six run on Ableton\'s own devices with no external plugins, at 128–130 BPM, made in Live 10 or 11. Change the main melodies and you can release your track.',
			array(
				array( 'Where can I buy techno Ableton project files?', 'Solid Sound sells six full techno projects for Ableton Live: Pitch, Mutualism, Intricate, Infinity, Kratos and Protos. Each is a complete arranged track, from the first kick to the outro, so you see exactly how the drums, bass, automation and mixdown were built. Current prices are on each product page.' ),
				array( 'Do the templates need third-party plugins?', 'No. All six Solid Sound templates are marked "No External Plugins". They open and play with Ableton Live\'s own instruments and effects, so nothing goes missing when you load the project.' ),
				array( 'Which Ableton version do I need?', 'It depends on the project. Kratos and Protos were made in Ableton Live 10 and open in Live 10 or newer. Pitch, Mutualism, Intricate and Infinity were made in Live 11, so you need Live 11 or newer.' ),
				array( 'Can I release a track made from a template?', 'Yes, if you change all the main melodies. Then you can release it on a label or on Spotify, and use it in videos, ads or games. Rendering the template as it is and releasing it is not allowed. Samples, presets and processing racks from the project are free to use in your own tracks. Details are in the <a href="' . $lic . '">License Agreement</a>.' ),
				array( 'What\'s the difference between the techno and dark techno templates?', 'Five of the six (Mutualism, Intricate, Infinity, Kratos and Protos) are tagged both techno and dark techno. Pitch is straight techno at 130 BPM in B minor. To find a project in your key, filter by BPM and root key in the catalog.' ),
			),
			'<p><strong>Dark techno Ableton templates.</strong></p><p>Five full dark techno tracks as open Ableton Live projects, built with stock devices only, so nothing is missing when you open them on PC or Mac. Play the arrangement, solo any channel and see how the kick, the grooves and the build-ups are made. They are royalty-free: change the main melodies and you can release your track.</p><ul><li><strong>Intricate</strong> — 130 BPM, G, 7:34. Kick and hi-hats made with FM synthesis, 31 MIDI tracks. Live 11+.</li><li><strong>Kratos</strong> — 128 BPM, 6:46. The most detailed: 34 MIDI and 4 audio tracks. Live 10+.</li><li><strong>Mutualism</strong> — 128 BPM, G, 6:06. A hypnotic groove with few elements; the easiest to read. Live 11+.</li><li><strong>Infinity</strong> — 130 BPM, A minor, 5:21. Polyrhythmic, syncopated grooves. Live 11+.</li><li><strong>Protos</strong> — 128 BPM, B minor, 3:49. A compact structure from intro to outro. Live 10+.</li></ul>',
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
	if ( 'services-prices' === $k ) { /* inject into the page's own FAQ */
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
	/* 24.12: optional [2] = extra text (allowed: p, ul, li, strong, a) before the questions, [3] = heading */
	$h = '<section class="ss-geo" aria-labelledby="ss-geo-h"><h2 id="ss-geo-h">' . esc_html( isset( $d[3] ) ? $d[3] : 'Quick answers' ) . '</h2>' . ( '' !== $d[0] ? '<p class="ss-geo-a">' . esc_html( $d[0] ) . '</p>' : '' )
		. ( ! empty( $d[2] ) ? wp_kses( $d[2], array( 'p' => array(), 'h3' => array(), 'ul' => array(), 'li' => array(), 'strong' => array(), 'a' => array( 'href' => array() ) ) ) : '' );
	$ld = array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array() );
	foreach ( $d[1] as $q ) {
		$h .= '<details><summary>' . esc_html( $q[0] ) . '</summary><p>' . wp_kses( $q[1], $allow ) . '</p></details>';
		$ld['mainEntity'][] = array( '@type' => 'Question', 'name' => $q[0], 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => wp_strip_all_tags( $q[1] ) ) );
	}
	$h .= '</section>';
	$h .= '<style>.ss-geo{max-width:860px;margin:48px auto 32px;padding:0 16px;font-size:15px;line-height:1.6}.ss-geo h2{font-size:clamp(20px,2.4vw,26px)!important;margin:0 0 10px!important}.ss-geo ul{margin:0 0 14px;padding-left:20px}.ss-geo h3{font-size:18px!important;margin:16px 0 6px!important}.ss-geo li{margin:4px 0}.ss-geo-a{margin:0 0 16px;opacity:.9}.ss-geo details{border-top:1px solid rgba(255,255,255,.12);padding:10px 0}.ss-geo details:last-child{border-bottom:1px solid rgba(255,255,255,.12)}.ss-geo summary{cursor:pointer;font-weight:600;list-style-position:inside}.ss-geo details p{margin:8px 0 0;opacity:.85}.ss-geo a{text-decoration:underline}</style>';
	if ( $ld['mainEntity'] ) $h .= '<script type="application/ld+json">' . wp_json_encode( $ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>'; /* 24.12: a text-only block (presets) has no FAQPage */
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
		'infinity' => array(
			array( 'What is the Infinity Ableton template?', 'Infinity is a techno Ableton Live template by Solid Sound, produced by Grenør: a complete 5:21 track at 130 BPM in A minor, built around polyrhythmic, syncopated grooves. Every sound comes from Ableton\'s own instruments and effects, so it opens in Live 11 or later on PC and Mac with no external plugins.' ),
			array( 'What is inside the Infinity project, and what do I need to open it?', 'A ZIP with the Ableton Live project and the samples it uses: 14 MIDI tracks and 2 return tracks. You need Ableton Live 11 or later on Windows or macOS, and nothing else, because no external plugins are used. A project saved in Live 11 won\'t open in Live 10 or older.' ),
			array( 'What tempo, key and style is Infinity?', '130 BPM, in A minor, 5:21 long. It\'s driving, energetic techno where the percussion layers play against each other instead of just repeating. A good study piece if you want to see how the bass locks to the kick and how small changes keep a long groove interesting.' ),
			array( 'Can I release a track made from Infinity?', 'Yes, once you have changed all the main melodies. That\'s the minimum the Solid Sound license asks; you can keep the drum samples, patterns, structure, effects and processing. Releasing the template rendered as is isn\'t allowed. Its samples, presets and racks are royalty-free in your own tracks. Want it only for you? Request an exclusive license and we reply with the price within 24 hours.' ),
		),
		'intricate' => array(
			array( 'What is the Intricate Ableton template?', 'Intricate is a dark techno Ableton Live template by Solid Sound, produced by Grenør: a full-length 7:34 track at 130 BPM in G. Its kick and hi-hats are made with FM synthesis inside Ableton\'s stock devices, so you can see how a punchy techno drum kit is built without samples or third-party plugins.' ),
			array( 'What is inside the Intricate project, and what do I need to open it?', 'A ZIP with the Ableton Live project and the samples it uses: 31 MIDI tracks, 3 audio tracks and 2 return tracks. You need Ableton Live 11 or later on Windows or macOS; no external plugins are used. Open the devices to read the FM settings behind the drums.' ),
			array( 'What tempo, key and style is Intricate?', '130 BPM, in G, 7:34 long. It\'s dark, hypnotic techno with a detailed modern arrangement, enough layers to follow how every part is built. It suits producers who are curious about sound design as much as arrangement: change the patterns, recreate the sound in your own style or reshape it into a new track.' ),
			array( 'Can I release a track made from Intricate?', 'Yes, once you have changed all the main melodies. That\'s the minimum the Solid Sound license asks; you can keep the drum samples, patterns, structure, effects and processing. Releasing the template rendered as is isn\'t allowed. Its samples, presets and racks are royalty-free in your own tracks. Want it only for you? Request an exclusive license and we reply with the price within 24 hours.' ),
		),
		'kratos' => array(
			array( 'What is the Kratos Ableton template?', 'Kratos is a dark techno Ableton Live template by Solid Sound, produced by Grenør: a full-length 6:46 track at 128 BPM. With 34 MIDI, 4 audio and 2 return tracks it\'s one of the most detailed projects in the catalogue, and it uses only Ableton\'s stock devices, so it opens in Live 10 or newer.' ),
			array( 'What is inside the Kratos project, and what do I need to open it?', 'A ZIP with the Ableton Live project and the samples it uses: 34 MIDI tracks, 4 audio tracks and 2 return tracks. You need Ableton Live 10 or newer on Windows or macOS. No external plugins are used, so nothing is missing when you open it.' ),
			array( 'What tempo and style is Kratos?', '128 BPM, 6:46 long. It\'s dark, energetic techno with a dense arrangement. Study how the low end, the percussion and the other layers share the space and stay clear, then reshape any part or cut it down to a DJ-friendly edit.' ),
			array( 'Can I release a track made from Kratos?', 'Yes, once you have changed all the main melodies. That\'s the minimum the Solid Sound license asks; you can keep the drum samples, patterns, structure, effects and processing. Releasing the template rendered as is isn\'t allowed. Its samples, presets and racks are royalty-free in your own tracks. Want it only for you? Request an exclusive license and we reply with the price within 24 hours.' ),
		),
		'protos' => array(
			array( 'What is the Protos Ableton template?', 'Protos is a techno Ableton Live template by Solid Sound, produced by Grenør: a complete 3:49 track at 128 BPM in B minor, packed with samples and syncopated, polyrhythmic grooves. It uses only Ableton\'s stock devices, so it opens in Live 10 or newer, and its compact length makes the whole structure easy to follow.' ),
			array( 'What is inside the Protos project, and what do I need to open it?', 'A ZIP with the Ableton Live project and the samples it uses: 16 MIDI tracks, 4 audio tracks and 3 return tracks. You need Ableton Live 10 or newer on Windows or macOS. No external plugins are used, so it sounds like the demo as soon as you open it. All parts are MIDI, so you can change the samples, reprogram the grooves or extend the arrangement.' ),
			array( 'What tempo, key and style is Protos?', '128 BPM, in B minor, 3:49 long. It\'s driving, energetic techno made for the dance floor. Because the track is short, you can follow it from intro to outro: how the drums are programmed, how the return tracks shape the space and how each section hands over to the next.' ),
			array( 'Can I release a track made from Protos?', 'Yes, once you have changed all the main melodies. That\'s the minimum the Solid Sound license asks; you can keep the drum samples, patterns, structure, effects and processing. Releasing the template rendered as is isn\'t allowed. Its samples, presets and racks are royalty-free in your own tracks. Want it only for you? Request an exclusive license and we reply with the price within 24 hours.' ),
		),
		'melodic-techno-presets' => array(
			array( 'What are the Solid Sound Melodic Techno Presets?', 'Melodic Techno Presets is a pack of 4 Serum presets (.fxp) by Solid Sound, designed for melodic techno: uplifting, emotional sounds for leads, melodic layers and hooks. Each one is a finished, mix-ready starting point that stays fully editable. They work in Serum by Xfer Records on PC and Mac, and the pack is 1 MB.' ),
			array( 'Which version of Serum do I need?', 'Serum by Xfer Records, version 1.363 or later, on Windows or macOS. The presets are regular Serum patches, so you load them like any other preset and can change the wavetables, filters and effects, or transform the sounds completely and save them as your own.' ),
			array( 'What style of music are they for?', 'Melodic techno first, and also progressive or any emotional electronic track that needs a lead, a melodic layer or a hook. Drop a preset into your project and start writing, or open it to see how the sound is built: oscillators, filters, modulation and effects.' ),
			array( 'Can I use these presets in music I release?', 'Yes. The presets are royalty-free in your own music, including tracks you release commercially. What you can\'t do is resell or share the preset files themselves, alone or in a pack of your own. Every buyer gets a royalty-free licence to use the product in their own music, plus a personal license certificate after purchase.' ),
		),
		'techno-christmas-synthwave' => array(
			array( 'What is Techno Christmas Synthwave?', 'Techno Christmas Synthwave is a royalty-free melodic techno track by WavaChop, sold on Solid Sound: 3:18 long, 130 BPM, in D, with a driving, energetic, hypnotic feel. It comes as a full-length, ready-to-use audio track that drops straight into any DAW or video editor, made for creators who need festive, upbeat music for videos, podcasts and business projects.' ),
			array( 'What can I use this track for?', 'It\'s licensed royalty-free for videos, podcasts and business projects. The product page lists videos, documentaries and storytelling; ads, presentations and business projects; YouTube, podcasts and social media. You get a personal license certificate after purchase, and the download is available right away on the order page, by email and in your account.' ),
			array( 'What tempo, key and length is it?', '130 BPM, in D, 3:18 long. It\'s driving, energetic melodic techno: steady and driving, so it carries montage, product shots or an intro without getting in the way of speech. Listen to the demo on the product page to check the mood before you buy.' ),
			array( 'Can I resell or share the music file?', 'No. You can use the track in your own projects, but you may not resell or share the file itself, on its own or as part of a music library, and you may not upload it for others to download. Not sure your project fits? Ask us through the Questions link on the product page before you buy.' ),
		),
		'time-goes-fast-documentary-piano' => array(
			array( 'What is Time Goes Fast — Documentary Piano?', 'Time Goes Fast is a royalty-free solo piano piece from Solid Sound: 2:49 long, in A minor, calm, cinematic and emotional. Its gentle melody is about the fleeting nature of time, made for documentaries, storytelling, films about people\'s lives and moments of memory and reflection. It comes as a full-length audio track for any editor.' ),
			array( 'What can I use this track for?', 'It\'s licensed royalty-free for videos, podcasts and business projects: documentaries and storytelling, ads and presentations, YouTube and social media. You buy the license once and use the track without paying per view or per stream, and you get a personal license certificate after purchase.' ),
			array( 'Does it work under a voice-over or interview?', 'Yes. The calm pace leaves space for a voice, so it sits under interviews and narration as well as on its own. Simple piano and a slow build make it easy to edit around cuts and fades. Listen to the full demo on the product page to check it under your footage before you buy.' ),
			array( 'Can I resell or share the music file?', 'No. You can use the track in your own projects, but you may not resell or share the file itself, on its own or as part of a music library, and you may not upload it for others to download. Not sure your project fits? Ask us through the Questions link on the product page before you buy.' ),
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
	/* presets and music: the general «What can I do with it?» / «What exactly do I get?» are written for templates
	   (main melodies, Ableton project) — wrong there; the product's own questions cover both */
	$drop = in_array( $k, array( 'melodic-techno-presets', 'techno-christmas-synthwave', 'time-goes-fast-documentary-piano' ), true ) ? array( 'What can I do with it?', 'What exactly do I get?' ) : array();
	echo ss_geo_product_inject( (string) ob_get_clean(), ss_geo_product_faq()[ $k ], $drop );
}, 8 );
function ss_geo_product_inject( $h, $qs, $drop = array() ) {
	$p = strpos( $h, '<div class="ss-faq3-in">' );
	if ( false === $p ) return $h;
	$add = '';
	foreach ( $qs as $q ) $add .= '<details><summary><b>00</b>' . esc_html( $q[0] ) . '<i></i></summary><p>' . wp_kses( $q[1], array( 'a' => array( 'href' => array() ) ) ) . '</p></details>';
	$p += strlen( '<div class="ss-faq3-in">' );
	/* the general «Can I release music made with it?» is replaced by the product's own answer — no duplicate */
	$h = preg_replace( '#<details><summary><b>\d\d</b>Can I release music made with it\?<i></i></summary>.*?</details>#s', '', $h, 1 );
	foreach ( $drop as $dq ) $h = preg_replace( '#<details><summary><b>\d\d</b>' . preg_quote( esc_html( $dq ), '#' ) . '<i></i></summary>.*?</details>#s', '', $h, 1 );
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

/* 16.12 GEO: /en/faq/ (page 567, rewritten by the Copywriter 16.12, vc_toggle items): FAQPage built from the page's own
   questions, so the markup always matches what visitors see. EN only. */
add_filter( 'the_content', function ( $c ) {
	static $done = false;
	if ( $done || get_option( 'ss_geo_faq_off' ) || ! did_action( 'wp_head' ) || ! is_page() ) return $c;
	if ( function_exists( 'pll_current_language' ) && 'en' !== pll_current_language() ) return $c;
	if ( function_exists( 'ss_vp_lang' ) && ss_vp_lang() ) return $c;
	if ( 'faq' !== (string) get_post_field( 'post_name', get_queried_object_id() ) || get_the_ID() !== get_queried_object_id() ) return $c;
	if ( ! preg_match_all( '#<div class="vc_toggle_title">\s*<h\d[^>]*>(.*?)</h\d>.*?<div class="vc_toggle_content">(.*?)</div>\s*</div>#s', $c, $m, PREG_SET_ORDER ) ) return $c;
	$done = true;
	$ld = array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array() );
	foreach ( $m as $x ) {
		$q = trim( html_entity_decode( wp_strip_all_tags( $x[1] ), ENT_QUOTES, 'UTF-8' ) );
		$a = trim( preg_replace( '/\s+/', ' ', html_entity_decode( wp_strip_all_tags( $x[2] ), ENT_QUOTES, 'UTF-8' ) ) );
		if ( $q && $a ) $ld['mainEntity'][] = array( '@type' => 'Question', 'name' => $q, 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $a ) );
	}
	return $c . '<script type="application/ld+json">' . wp_json_encode( $ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>';
}, 20 );

/* 19.12 GEO («Задачи»: all lead magnets and services visible to AI): JSON-LD helpers.
   ss_geo_ld( key, faq ) prints FAQPage (from the same array the page shows) and, for the free lead magnets, a Service with
   a free Offer. Called from wp_head of the page (get-heard.php, studio-calc.php) or below for /free-demo-feedback/. */
function ss_geo_services() {
	$org = array( '@type' => 'Organization', 'name' => 'Solid Sound', 'url' => home_url( '/' ) );
	return array(
		'get-heard' => array( '@context' => 'https://schema.org', '@type' => 'Service', 'name' => 'Get your DJ set heard', 'serviceType' => 'DJ set review and introduction to club and festival managers',
			'description' => 'Send your best DJ set or original track. A sound engineer listens to every submission, and the ones that stand out go to club and festival managers we work with. Free; no bookings are promised.',
			'url' => home_url( '/en/get-heard/' ), 'provider' => $org, 'areaServed' => 'Worldwide', 'audience' => array( '@type' => 'Audience', 'audienceType' => 'DJs and electronic music producers' ),
			'offers' => array( '@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'EUR', 'availability' => 'https://schema.org/InStock' ) ),
		'free-demo-feedback' => array( '@context' => 'https://schema.org', '@type' => 'Service', 'name' => 'Free track feedback', 'serviceType' => 'Music production feedback (arrangement, mix, master)',
			'description' => 'Send a link to your track, your email and genre; our engineers reply by email with honest notes on the arrangement, the mix and the master. Free, no payment and no obligation.',
			'url' => home_url( '/en/free-demo-feedback/' ), 'provider' => $org, 'areaServed' => 'Worldwide', 'audience' => array( '@type' => 'Audience', 'audienceType' => 'Music producers and DJs' ),
			'offers' => array( '@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'EUR', 'availability' => 'https://schema.org/InStock' ) ),
	);
}
function ss_geo_ld( $key, $faq = array() ) {
	if ( get_option( 'ss_geo_faq_off' ) ) return;
	$f = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE;
	$sv = ss_geo_services();
	if ( isset( $sv[ $key ] ) ) echo '<script type="application/ld+json">' . wp_json_encode( $sv[ $key ], $f ) . '</script>' . "\n";
	if ( $faq ) {
		$ld = array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array() );
		foreach ( $faq as $q ) $ld['mainEntity'][] = array( '@type' => 'Question', 'name' => html_entity_decode( wp_strip_all_tags( $q[0] ), ENT_QUOTES, 'UTF-8' ), 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => html_entity_decode( wp_strip_all_tags( $q[1] ), ENT_QUOTES, 'UTF-8' ) ) );
		echo '<script type="application/ld+json">' . wp_json_encode( $ld, $f ) . '</script>' . "\n";
	}
}
/* /free-demo-feedback/ is a normal page: its FAQPage comes with the «Quick answers» block; here only the free Service */
add_action( 'wp_head', function () { if ( 'free-demo-feedback' === ss_geo_faq_key() ) ss_geo_ld( 'free-demo-feedback' ); }, 20 );

/* the studio calculator (virtual page, studio-calc.php): a short visible «Quick answers» block + FAQPage, English only.
   Facts: the calculator page itself (50/50, reply in 24 h, no payment on request, WAV 24-bit + MP3 320, notes in the dashboard). */
function ss_geo_calc_faq() {
	return array(
		array( 'How does the studio price calculator work?', 'Pick a service, the size of your project and any extras: the calculator shows the price, how many revisions are included and when it\'s ready. Send the request and Solid Sound replies within 24 hours to confirm the price and the date.' ),
		array( 'Do I pay when I send the request?', 'No. Sending a request is free. We confirm the price and the date first; then you pay 50% to start and the second half only after you approve the result.' ),
		array( 'What files do I get?', 'WAV 24-bit and MP3 320. While we work, you can leave notes on any second of every version in your client dashboard.' ),
		array( 'Is there a discount for an album or EP?', 'Yes. Albums and EPs of 5 or more songs get 20% off mastering per song. All packages are on the <a href="https://solid-sound.net/en/services-prices/">Services & Prices</a> page.' ),
	);
}
function ss_geo_calc_block() {
	if ( get_option( 'ss_geo_faq_off' ) ) return '';
	$h = '<section class="ss-geo" aria-labelledby="ss-geo-h"><h2 id="ss-geo-h">Quick answers</h2>';
	foreach ( ss_geo_calc_faq() as $q ) $h .= '<details><summary>' . esc_html( $q[0] ) . '</summary><p>' . wp_kses( $q[1], array( 'a' => array( 'href' => array() ) ) ) . '</p></details>';
	return $h . '</section><style>.ss-geo{max-width:860px;margin:40px auto 32px;padding:0 16px;font-size:15px;line-height:1.6}.ss-geo h2{font-size:clamp(20px,2.4vw,26px)!important;margin:0 0 10px!important}.ss-geo details{border-top:1px solid rgba(255,255,255,.12);padding:10px 0}.ss-geo details:last-child{border-bottom:1px solid rgba(255,255,255,.12)}.ss-geo summary{cursor:pointer;font-weight:600;list-style-position:inside}.ss-geo details p{margin:8px 0 0;opacity:.85}.ss-geo a{text-decoration:underline}</style>';
}
