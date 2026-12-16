<?php
/**
 * (15.11.2026 owner) AI tools in the creator's Add Product form (free Cloudflare Workers AI, key in WooCommerce -> Solid Sound AI):
 *  - "✨ Write with AI" next to Description: an English description from the facts in the form (name, format, genre, BPM, key,
 *    Live version, plugins, mood). The model is told to use only these facts. The creator edits the text before sending.
 *  - "✨ Make a cover with AI": a background from genre + mood (FLUX schnell), the product name and "Produced by …" are drawn on top
 *    in the browser (1200×1200 JPG) and put into the form as the cover. "Try again" / "Use this cover".
 * Daily limits per creator: 20 descriptions, 10 covers (the free plan is shared by everyone).
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function ss_aic_left( $kind, $use = false ) {
	$max = 'desc' === $kind ? 60 : 30; /* 16.11: each click asks for 3 variants (owner: let them choose) */
	$uid = get_current_user_id();
	$c = get_user_meta( $uid, 'ss_ai_count', true );
	$d = current_time( 'Y-m-d' );
	if ( ! is_array( $c ) || ( $c['d'] ?? '' ) !== $d ) $c = array( 'd' => $d, 'desc' => 0, 'img' => 0 );
	if ( $use ) { $c[ $kind ]++; update_user_meta( $uid, 'ss_ai_count', $c ); }
	return $max - (int) $c[ $kind ];
}
function ss_aic_guard( $kind ) {
	check_ajax_referer( 'ss_aic', 'n' );
	if ( ! function_exists( 'ss_cp_can' ) || ! ss_cp_can() ) wp_send_json_error( array( 'm' => 'Please log in as a creator.' ), 403 );
	if ( ! function_exists( 'ss_cf_ai' ) ) wp_send_json_error( array( 'm' => 'AI is not available.' ), 500 );
	if ( ss_aic_left( $kind ) <= 0 ) wp_send_json_error( array( 'm' => 'Daily AI limit reached — try again tomorrow.' ), 429 );
}
function ss_aic_facts() {
	$f = isset( $_POST['f'] ) ? json_decode( wp_unslash( (string) $_POST['f'] ), true ) : array();
	$out = array();
	foreach ( (array) $f as $k => $v ) {
		$k = sanitize_key( $k ); if ( ! $k ) continue;
		$v = is_array( $v ) ? implode( ', ', array_map( 'sanitize_text_field', array_slice( $v, 0, 12 ) ) ) : sanitize_text_field( (string) $v );
		if ( '' !== $v ) $out[ $k ] = mb_substr( $v, 0, 300 );
	}
	return $out;
}

/* 19.11 owner («в начале файлы… подключай все аи инструменты»): from what we read in the files (DAW, BPM, key, plugins,
   length, sound of the preview) pick genres / moods / tags ONLY from the site's own lists. */
add_action( 'wp_ajax_ss_aic_tags', function () {
	ss_aic_guard( 'desc' );
	$f = ss_aic_facts();
	$opt = isset( $_POST['o'] ) ? json_decode( wp_unslash( (string) $_POST['o'] ), true ) : array();
	$lists = array();
	foreach ( array( 'genre', 'mood', 'tag' ) as $k ) {
		$lists[ $k ] = array_values( array_unique( array_filter( array_map( function ( $x ) { return mb_substr( sanitize_text_field( (string) $x ), 0, 40 ); }, array_slice( (array) ( $opt[ $k ] ?? array() ), 0, 80 ) ) ) ) );
	}
	if ( ! $lists['genre'] && ! $lists['mood'] ) wp_send_json_error( array( 'm' => 'No lists.' ), 400 );
	$facts = ''; foreach ( $f as $k => $v ) $facts .= ucfirst( str_replace( '_', ' ', $k ) ) . ': ' . $v . "\n";
	$sys = "You tag products for Solid Sound, a marketplace for music producers. From the facts, choose the best matching items ONLY from the allowed lists (copy them exactly). "
		. "Genres: 1-3. Moods: 1-3. Tags: up to 6 (only if a tag list is given). Use tempo, key, plugins, file names, length and sound features. If unsure, choose fewer. "
		. "Reply with JSON only: {\"genre\":[],\"mood\":[],\"tag\":[]}";
	$user = "Facts:\n" . $facts . "\nAllowed genres: " . implode( ' | ', $lists['genre'] ) . "\nAllowed moods: " . implode( ' | ', $lists['mood'] ) . ( $lists['tag'] ? "\nAllowed tags: " . implode( ' | ', $lists['tag'] ) : '' );
	$r = ss_cf_ai( '@cf/meta/llama-3.1-8b-instruct', array( 'messages' => array( array( 'role' => 'system', 'content' => $sys ), array( 'role' => 'user', 'content' => $user ) ), 'max_tokens' => 200, 'temperature' => 0.2 ), 20 );
	if ( is_wp_error( $r ) ) wp_send_json_error( array( 'm' => 'AI is busy — please try again in a minute.' ), 502 );
	$t = is_array( $r['response'] ?? null ) ? wp_json_encode( $r['response'] ) : (string) ( $r['response'] ?? '' );
	if ( ! preg_match( '/\{.*\}/s', $t, $m ) ) wp_send_json_error( array( 'm' => 'Empty answer — please try again.' ), 502 );
	$j = json_decode( $m[0], true ); $out = array();
	foreach ( array( 'genre' => 3, 'mood' => 3, 'tag' => 6 ) as $k => $max ) {
		$ok = array(); $low = array_map( 'mb_strtolower', $lists[ $k ] );
		foreach ( (array) ( $j[ $k ] ?? array() ) as $x ) { $i = array_search( mb_strtolower( trim( (string) $x ) ), $low, true ); if ( false !== $i ) $ok[] = $lists[ $k ][ $i ]; }
		$out[ $k ] = array_slice( array_values( array_unique( $ok ) ), 0, $max );
	}
	ss_aic_left( 'desc', true );
	wp_send_json_success( $out );
} );

/* 20.11 owner («описание придумывает того, чего нет»): the AI writes ONLY the prose, «What's inside» is built here from the facts,
   and every number / key / count the AI writes is checked against the facts — one rewrite, then invented sentences are cut. */
/* 16.12 (Copywriter, docs/copy/ai-music-desc.md; WavaChop's journey п.5) a finished track: the buyer is a video maker / podcaster /
   business, not a producer — own prompt, scenes only from the mood table (fact «Fits»), only what the music license allows */
function ss_aic_is_music( $f ) { $x = (string) ( $f['format'] ?? '' ); return (bool) preg_match( '/\bmusic\b/i', $x ) && ! preg_match( '/production|template|preset|sample/i', $x ); }
function ss_aic_fits( $mood ) {
	$T = array(
		'/driving|energetic|uplifting|upbeat/i'          => array( 'a fast montage', 'a product reveal', 'a sports or workout clip', 'an intro' ),
		'/hypnotic|dark|deep/i'                          => array( 'a night-city sequence', 'a tech or gaming video', 'a teaser' ),
		'/calm|reflective|serene|peaceful/i'             => array( 'documentary narration', 'an interview background', 'a slow travel sequence' ),
		'/hopeful|inspiring|emotional/i'                 => array( 'a brand story', 'a charity or explainer video', 'a closing scene' ),
		'/happy|playful|fun/i'                           => array( 'a vlog', 'a social media ad', 'a tutorial' ),
		'/epic|cinematic|dramatic/i'                     => array( 'a trailer', 'a title sequence', 'a reveal' ),
	);
	$out = array(); $rows = array(); /* the first two DIFFERENT rows of the table */
	foreach ( array_map( 'trim', explode( ',', (string) $mood ) ) as $m ) {
		if ( '' === $m || count( $rows ) >= 2 ) continue;
		foreach ( $T as $re => $sc ) if ( preg_match( $re, $m ) ) { if ( ! isset( $rows[ $re ] ) ) { $rows[ $re ] = 1; $out = array_merge( $out, $sc ); } break; }
	}
	$out = array_slice( array_values( array_unique( $out ) ), 0, 5 );
	return $out ? $out : array( 'a YouTube video', 'a podcast intro', 'a presentation' );
}
function ss_aic_banned( $t ) {
	$re = "/\\b(distinct|unique) sound|one-of-a-kind|high[- ]quality|top-notch|premium quality|professional[- ]grade|studio[- ]quality|versatile|perfect for any|wide range of|(audio|music) asset|ready-to-use audio|captivating|mesmeri[sz]ing|stunning|breathtaking|masterpiece|sonic (journey|landscape)|immerse|elevate|unleash|next level|game[- ]changer|ultimate|cutting[- ]edge|state[- ]of[- ]the[- ]art|look no further|whether you'?re|in today'?s world|producers?\\b|beatmakers?|copyright[- ]free|no copyright|content id|monetiz|unlimited use|free to use anywhere|as your own|dj set|twitch|game soundtrack|^this track is|^it has a/im";
	return preg_match_all( $re, $t, $m ) ? array_values( array_unique( array_map( 'strtolower', $m[0] ) ) ) : array();
}
function ss_aic_inside( $f ) {
	$L = array();
	if ( ss_aic_is_music( $f ) ) {
		if ( ! empty( $f['length'] ) ) $L[] = 'Full-length track, ' . $f['length'];
		$tk = array(); if ( ! empty( $f['bpm'] ) ) $tk[] = preg_replace( '/\s*bpm$/i', '', $f['bpm'] ) . ' BPM'; if ( ! empty( $f['key'] ) ) $tk[] = 'key ' . $f['key'];
		if ( $tk ) $L[] = implode( ', ', $tk );
		$au = array_values( array_intersect( array( 'WAV', 'MP3' ), array_map( 'trim', explode( ',', strtoupper( (string) ( $f['audio'] ?? '' ) ) ) ) ) );
		if ( $au ) $L[] = ( count( $au ) > 1 ? 'Audio files: ' : 'Audio file: ' ) . implode( ' and ', $au );
		$L[] = 'Royalty-free license for videos, podcasts and business projects';
		$L[] = 'Personal license certificate after purchase';
		return "What's inside:\n- " . implode( "\n- ", $L );
	}
	$fmt = $f['format'] ?? ''; $daw = trim( ( $f['daw'] ?? '' ) . ( ! empty( $f['daw_version'] ) && false === stripos( $f['daw'] ?? '', $f['daw_version'] ) ? ' (' . $f['daw_version'] . ')' : '' ) );
	if ( $fmt || $daw ) $L[] = trim( $fmt . ( $daw ? ' for ' . $daw : '' ) );
	$tk = array(); if ( ! empty( $f['bpm'] ) ) $tk[] = preg_replace( '/\s*bpm$/i', '', $f['bpm'] ) . ' BPM'; if ( ! empty( $f['key'] ) ) $tk[] = 'key ' . $f['key']; if ( ! empty( $f['length'] ) ) $tk[] = 'length ' . $f['length'];
	if ( $tk ) $L[] = ucfirst( implode( ', ', $tk ) );
	if ( ! empty( $f['plugins'] ) ) $L[] = ( preg_match( '/no external|stock|none/i', $f['plugins'] ) ? 'No external plugins — stock devices only' : 'Plugins used: ' . $f['plugins'] );
	foreach ( array( 'inside', 'download_include', 'dl', 'files' ) as $k ) if ( ! empty( $f[ $k ] ) ) { $L[] = 'Included: ' . $f[ $k ]; break; }
	return $L ? "What's inside:\n- " . implode( "\n- ", $L ) : '';
}
function ss_aic_invented( $t, $f ) {
	$all = strtolower( implode( ' ', $f ) ); $bad = array();
	/* every number in the text must be in the facts (BPM, length, version, counts…) */
	if ( preg_match_all( '/\b\d+(?:[.:]\d+)?\b/', $t, $m ) ) foreach ( $m[0] as $n ) { if ( ! preg_match( '/(?<![\d.:])' . preg_quote( $n, '/' ) . '(?![\d])/', $all ) ) $bad[] = $n; }
	/* every key name in the text must be the product's key */
	if ( preg_match_all( '/\b([A-G](?:#|b|♯|♭)?)\s?(major|minor|maj|min|m)\b/', $t, $m ) ) foreach ( $m[0] as $k ) { $kk = strtolower( preg_replace( '/\s+/', '', $k ) ); $fk = strtolower( preg_replace( '/\s+/', '', $f['key'] ?? '' ) ); $fk2 = str_replace( array( 'minor', 'major' ), array( 'm', '' ), $fk ); $k2 = str_replace( array( 'minor', 'min', 'major', 'maj' ), array( 'm', 'm', '', '' ), $kk ); if ( ! $fk || ( $k2 !== $fk2 && $kk !== $fk ) ) $bad[] = $k; }
	return array_values( array_unique( $bad ) );
}
add_action( 'wp_ajax_ss_aic_desc', function () {
	ss_aic_guard( 'desc' );
	$f = ss_aic_facts();
	if ( empty( $f['name'] ) ) wp_send_json_error( array( 'm' => 'Add the product name first.' ), 400 );
	if ( count( $f ) < 4 ) wp_send_json_error( array( 'm' => 'AI writes only from your data — first fill in the type, genre, BPM and key (and the DAW).' ), 400 );
	$facts = ''; foreach ( $f as $k => $v ) $facts .= ucfirst( str_replace( '_', ' ', $k ) ) . ': ' . $v . "\n";
	$style = isset( $_POST['style'] ) ? sanitize_key( $_POST['style'] ) : 'detailed';
	$shape = array(
		'short'    => "Write ONE short paragraph, 30-50 words: what it is, the sound, who it is for.",
		'detailed' => "Write TWO short paragraphs, 60-90 words in total: what it is and how it sounds, then who it is for and what they get from it.",
		'story'    => "Write 50-80 words in a warm producer-to-producer voice: the vibe and where it works (club, festival, late night), then what the buyer gets.",
	);
	$music = ss_aic_is_music( $f );
	if ( $music ) { $facts .= 'Fits: ' . implode( '; ', ss_aic_fits( $f['mood'] ?? '' ) ) . "\nLicensed for: videos, documentaries, storytelling; ads, presentations, business projects; YouTube, podcasts, social media\n"; }
	$sys = $music ? "You write the description of ONE royalty-free music track for Solid Sound.\n"
		. "The buyer is a video maker, podcaster or business that needs music under their pictures or voice — NOT a music producer. Never use the word \"producer\".\n"
		. "Write 2-4 short sentences, 35-70 words in total, prose only:\n"
		. "1) How it sounds: genre and the mood words from the facts, plus the tempo (the BPM from the facts or a plain word like \"steady\", \"slow\", \"fast\").\n"
		. "2) Where it works: name 2-3 concrete scenes, chosen ONLY from \"Fits\" in the facts.\n"
		. "3) Optional: one practical reason it is easy to use (it stays under a voice, steady energy for cutting to the beat) — only if the mood supports it.\n"
		. "STRICT RULES:\n- Use ONLY the facts. Do not describe intro, drop, breakdown, build-up, outro, instruments or vocals unless the facts name them.\n"
		. "- No numbers except the BPM and the length exactly as in the facts.\n"
		. "- Do not mention DJ sets, live performance, streaming platforms, games, releasing the track, monetisation or Content ID.\n"
		. "- Do not repeat the track title. Do not write \"royalty-free\", \"high-quality\", \"unique\", \"distinct\", \"versatile\", \"asset\", \"perfect for any project\".\n"
		. "- No emojis, hashtags, headings or lists. Output only the description text."
		: "You write product descriptions for Solid Sound, a marketplace of Ableton Live templates, synth presets, sample packs and royalty-free music.\n"
		. ( $shape[ $style ] ?? $shape['detailed'] ) . "\n"
		. "STRICT RULES:\n- Use ONLY the facts given. Never invent anything.\n- Do NOT write any number, BPM, BPM range, key, version, track length, channel count or number of files/templates/tracks unless it appears exactly in the facts. If unsure, leave it out.\n- It is ONE product (one template / one pack), not several, unless the facts say otherwise.\n- No list, no 'What's inside' section, no headings — prose only.\n"
		. "- Plain, confident producer language. No emojis, hashtags, or words like ultimate, game-changer, unleash, elevate, next level. Output only the description text.";
	$ask = function ( $extra ) use ( $sys, $facts ) {
		$r = ss_cf_ai( '@cf/meta/llama-3.3-70b-instruct-fp8-fast', array( 'messages' => array( array( 'role' => 'system', 'content' => $sys ), array( 'role' => 'user', 'content' => "Facts:\n" . $facts . $extra ) ), 'max_tokens' => 360, 'temperature' => 0.4 ) );
		if ( is_wp_error( $r ) ) $r = ss_cf_ai( '@cf/meta/llama-3.1-8b-instruct', array( 'messages' => array( array( 'role' => 'system', 'content' => $sys ), array( 'role' => 'user', 'content' => "Facts:\n" . $facts . $extra ) ), 'max_tokens' => 360, 'temperature' => 0.3 ) );
		if ( is_wp_error( $r ) ) return null;
		$t = trim( (string) ( $r['response'] ?? '' ) );
		$t = preg_replace( '/^(here is|here\'s)[^\n]*\n+/i', '', $t );
		return trim( preg_replace( "/\n*what'?s inside:?[\s\S]*$/i", '', $t ) );
	};
	$t = $ask( '' );
	if ( null === $t ) wp_send_json_error( array( 'm' => 'AI is busy — please try again in a minute.' ), 502 );
	$bad = ss_aic_invented( $t, $f );
	if ( $bad ) { $t2 = $ask( "\nYour last draft invented: " . implode( ', ', $bad ) . ". These are NOT in the facts — write it again without them." ); if ( $t2 ) { $t = $t2; $bad = ss_aic_invented( $t, $f ); } }
	if ( $bad ) { /* still inventing: drop the sentences that carry an invented detail */
		$sent = preg_split( '/(?<=[.!?])\s+/', $t ); $keep = array();
		foreach ( $sent as $sx ) { $hit = false; foreach ( $bad as $b ) if ( false !== stripos( $sx, $b ) ) { $hit = true; break; } if ( ! $hit ) $keep[] = $sx; }
		$t = trim( implode( ' ', $keep ) );
	}
	if ( $music && '' !== $t ) { /* banned phrases (Copywriter's list): one rewrite, then the sentences that still carry them are cut */
		$bn = ss_aic_banned( $t );
		if ( $bn ) { $t2 = $ask( "\nYour last draft used banned phrases: " . implode( ', ', $bn ) . ". Write it again without them." ); if ( $t2 && ! ss_aic_invented( $t2, $f ) ) { $t = $t2; $bn = ss_aic_banned( $t ); } }
		if ( $bn ) { $keep = array(); foreach ( preg_split( '/(?<=[.!?])\s+/', $t ) as $sx ) if ( ! ss_aic_banned( $sx ) ) $keep[] = $sx; $t = trim( implode( ' ', $keep ) ); }
	}
	if ( '' === $t ) wp_send_json_error( array( 'm' => 'Empty answer — please try again.' ), 502 );
	$in = ss_aic_inside( $f ); if ( $in ) $t .= "\n\n" . $in;
	ss_aic_left( 'desc', true );
	wp_send_json_success( array( 'text' => $t, 'left' => ss_aic_left( 'desc' ) ) );
} );

add_action( 'wp_ajax_ss_aic_names', function () {
	ss_aic_guard( 'desc' );
	$f = ss_aic_facts();
	$facts = ''; foreach ( $f as $k => $v ) if ( 'price' !== $k ) $facts .= ucfirst( $k ) . ': ' . $v . "\n";
	if ( '' === trim( $facts ) ) wp_send_json_error( array( 'm' => 'Pick the format and genre first (or type a working name).' ), 400 );
	$sys = "You suggest product names for a marketplace of Ableton Live templates, presets, sample packs and music. Give exactly 5 short names (2-5 words each), one per line, no numbering, no quotes, no emojis. "
		. "Mix styles: clear genre + type (e.g. 'Melodic Techno Template'), evocative track-like titles, mood + genre, a short brandable name. English only. Never invent artist names. Output only the 5 lines.";
	$r = ss_cf_ai( '@cf/meta/llama-3.1-8b-instruct', array( 'messages' => array( array( 'role' => 'system', 'content' => $sys ), array( 'role' => 'user', 'content' => "Facts:\n" . $facts ) ), 'max_tokens' => 120, 'temperature' => 0.9 ) );
	if ( is_wp_error( $r ) ) wp_send_json_error( array( 'm' => 'AI is busy — please try again in a minute.' ), 502 );
	$out = array();
	foreach ( preg_split( '/\r?\n/', (string) ( $r['response'] ?? '' ) ) as $l ) {
		$l = trim( preg_replace( '/^\s*(\d+[.)]|[-*•])\s*/u', '', $l ), " \t\"'" );
		if ( '' !== $l && mb_strlen( $l ) <= 60 && ! preg_match( '/^(here|sure|names?:)/i', $l ) ) $out[] = sanitize_text_field( $l );
	}
	$out = array_slice( array_values( array_unique( $out ) ), 0, 5 );
	if ( ! $out ) wp_send_json_error( array( 'm' => 'Empty answer — please try again.' ), 502 );
	ss_aic_left( 'desc', true );
	wp_send_json_success( array( 'names' => $out, 'left' => ss_aic_left( 'desc' ) ) );
} );

/* 16.11: price hint from published products of the same format (no AI). The creator taps a price or types their own. */
add_action( 'wp_ajax_ss_aic_price', function () {
	check_ajax_referer( 'ss_aic', 'n' );
	if ( ! function_exists( 'ss_cp_can' ) || ! ss_cp_can() ) wp_send_json_error( array(), 403 );
	$fmt = isset( $_POST['fmt'] ) ? absint( $_POST['fmt'] ) : 0;
	$key = 'ss_aic_price_' . $fmt; $res = get_transient( $key );
	if ( false === $res ) {
		$args = array( 'post_type' => 'product', 'post_status' => 'publish', 'posts_per_page' => 300, 'fields' => 'ids', 'no_found_rows' => true );
		if ( $fmt ) $args['tax_query'] = array( array( 'taxonomy' => 'product-format', 'field' => 'term_id', 'terms' => $fmt ) );
		$p = array();
		foreach ( get_posts( $args ) as $id ) { $v = (float) get_post_meta( $id, '_regular_price', true ); if ( $v > 0 ) $p[] = $v; }
		sort( $p ); $n = count( $p );
		$q = function ( $x ) use ( $p, $n ) { return $n ? $p[ min( $n - 1, (int) floor( $x * ( $n - 1 ) ) ) ] : 0; };
		$res = $n >= 3 ? array( 'n' => $n, 'low' => $q( .25 ), 'mid' => $q( .5 ), 'high' => $q( .75 ) ) : array( 'n' => $n );
		set_transient( $key, $res, 6 * HOUR_IN_SECONDS );
	}
	wp_send_json_success( $res );
} );


/* (19.11 owner: «мейк кавер не работает») the real reason of an AI failure: a short line for the creator, the full one for the
   site admin, and the last error in uploads/ss-prof/ai-last-error.json (no keys or personal data inside) for checking. */
function ss_aic_err( $what, $m ) {
	$d = WP_CONTENT_DIR . '/uploads/ss-prof'; if ( ! is_dir( $d ) ) @mkdir( $d, 0755, true );
	@file_put_contents( $d . '/ai-last-error.json', wp_json_encode( array( 'time' => gmdate( 'c' ), 'what' => $what, 'error' => mb_substr( (string) $m, 0, 400 ) ), JSON_PRETTY_PRINT ) );
}
function ss_aic_msg( $m ) {
	$m = (string) $m;
	if ( preg_match( '/limit|quota|neuron|429|exceed/i', $m ) ) $t = 'The free AI limit for today is used up — please try again tomorrow, or drop your own cover.';
	elseif ( preg_match( '/timed? ?out|cURL error 28/i', $m ) ) $t = 'The AI took too long — please press the button again.';
	elseif ( preg_match( '/auth|token|10000|permission|forbidden|401|403/i', $m ) ) $t = 'AI is not connected right now — the site owner has been told. You can drop your own cover.';
	else $t = 'AI is busy — please try again in a minute.';
	return current_user_can( 'manage_options' ) ? $t . ' [admin: ' . mb_substr( $m, 0, 200 ) . ']' : $t;
}

add_action( 'wp_ajax_ss_aic_cover', function () {
	ss_aic_guard( 'img' );
	@set_time_limit( 90 ); /* the picture can take up to a minute; a shorter PHP limit cut it off silently */
	$f = ss_aic_facts();
	$g = $f['genre'] ?? ''; $m = $f['mood'] ?? ''; $fmt = $f['format'] ?? '';
	$style = array( 'abstract', 'minimal geometric', 'cinematic', 'textured', 'neon' );
	$p = 'Album cover artwork background for ' . ( $g ? $g . ' ' : 'electronic ' ) . 'music' . ( $m ? ', mood: ' . $m : '' ) . ( $fmt ? ', ' . $fmt : '' )
		. ', ' . $style[ wp_rand( 0, count( $style ) - 1 ) ] . ' style, dramatic lighting, deep contrast, rich colors, square composition, empty space in the lower third for a title. No text, no letters, no words, no logos, no watermark, no people faces.';
	$r = ss_cf_ai( '@cf/black-forest-labs/flux-1-schnell', array( 'prompt' => $p . ' Variation ' . wp_rand( 1000, 9999 ) . '.', 'steps' => 6 ) /* 19.11: the model no longer accepts «seed» (Bad input) — a random word keeps the 3 pictures different */, 60 );
	if ( is_wp_error( $r ) ) { ss_aic_err( 'cover', $r->get_error_message() ); wp_send_json_error( array( 'm' => ss_aic_msg( $r->get_error_message() ) ), 502 ); }
	$img = isset( $r['image'] ) ? (string) $r['image'] : '';
	if ( isset( $r['type'] ) ) $img = base64_encode( $img ); /* raw bytes answer */
	if ( strlen( $img ) < 1000 ) { ss_aic_err( 'cover', 'no image: ' . substr( wp_json_encode( $r ), 0, 300 ) ); wp_send_json_error( array( 'm' => 'No image came back — please try again.' ), 502 ); }
	ss_aic_left( 'img', true );
	wp_send_json_success( array( 'img' => 'data:image/jpeg;base64,' . $img, 'left' => ss_aic_left( 'img' ) ) );
} );

add_action( 'wp_footer', function () {
	if ( ! is_user_logged_in() || ! function_exists( 'ss_cp_can' ) || ! ss_cp_can() ) return;
	if ( ! get_option( 'ss_cf_token' ) ) return;
	global $wp; if ( function_exists( 'is_wcfm_page' ) && is_wcfm_page() && ! array_key_exists( 'wcfm-ss-add-product', (array) $wp->query_vars ) ) return; /* only on Add Product */
	$u = wp_get_current_user();
	$artist = function_exists( 'ss_cp_prof' ) ? ( ss_cp_prof( $u->ID )['store_name'] ?? '' ) : '';
	if ( ! $artist ) $artist = $u->display_name;
	?>
<style id="ss-aic-css">
.ss-aic-b{display:inline-flex;align-items:center;gap:7px;height:36px;padding:0 14px;margin:8px 0 0;border:1px solid rgba(167,139,250,.5);border-radius:9px;background:linear-gradient(135deg,rgba(124,58,237,.25),rgba(245,158,11,.18));color:#fff;font:700 13.5px Roboto,sans-serif;cursor:pointer}
.ss-aic-b:hover{border-color:#a78bfa}.ss-aic-b[disabled]{opacity:.6;cursor:wait}
.ss-aic-n{margin:6px 0 0;color:#94a3b8;font-size:12.5px}.ss-aic-n.bad{color:#f87171}
.ss-aic-cv{display:none;gap:16px;align-items:flex-start;flex-wrap:wrap;margin:10px 0 0;padding:14px;border:1px solid rgba(255,255,255,.1);border-radius:12px;background:#0b1220}
.ss-aic-cv.on{display:flex}.ss-aic-cv canvas{width:240px;height:240px;border-radius:10px;flex:none;max-width:100%}
.ss-aic-cv .c{display:flex;flex-direction:column;gap:8px;min-width:200px;flex:1}
.ss-aic-cv label{font-size:12px;color:#94a3b8}.ss-aic-cv input{height:38px!important;min-height:0!important}
.ss-aic-cv .use{background:#f59e0b;color:#111;border:0;border-radius:9px;height:40px;font-weight:800;cursor:pointer}
.ss-aic-chips{display:flex;flex-wrap:wrap;gap:6px;margin:8px 0 0;align-items:center}.ss-aic-chips .l{color:#94a3b8;font-size:12.5px}
.ss-aic-c{border:1px solid rgba(148,163,184,.4);background:transparent;color:#e2e8f0;border-radius:999px;padding:5px 12px;font-size:13px;cursor:pointer}.ss-aic-c:hover{border-color:#f59e0b}.ss-aic-c.on{background:#f59e0b;border-color:#f59e0b;color:#111;font-weight:700}
.ss-aic-pick{display:none;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;margin:10px 0 0}.ss-aic-pick.on{display:grid}@media(max-width:800px){.ss-aic-pick.on{grid-template-columns:1fr}}
.ss-aic-card{display:flex;flex-direction:column;gap:8px;padding:12px;border:1px solid rgba(255,255,255,.12);border-radius:12px;background:#0b1220;color:#e2e8f0}.ss-aic-card.on{border-color:#f59e0b;box-shadow:0 0 0 1px #f59e0b}.ss-aic-card.bad{opacity:.6}
.ss-aic-card b{font-size:12px;letter-spacing:.06em;text-transform:uppercase;color:#a78bfa}.ss-aic-card .t{white-space:pre-wrap;font-size:13px;line-height:1.45;flex:1;max-height:260px;overflow:auto}
.ss-aic-card .use{background:#f59e0b;color:#111;border:0;border-radius:8px;height:34px;font-weight:800;cursor:pointer}.ss-aic-card .use[disabled]{opacity:.4;cursor:wait}
.ss-aic-cv .th{display:flex;gap:8px}.ss-aic-cv .th .tb{padding:0;border:2px solid transparent;border-radius:8px;background:none;cursor:pointer;width:64px;height:64px;overflow:hidden}.ss-aic-cv .th .tb.on{border-color:#f59e0b}.ss-aic-cv .th img{width:100%;height:100%;object-fit:cover;display:block}
</style>
<script>(function(){
var AJAX=<?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>,N=<?php echo wp_json_encode( wp_create_nonce( 'ss_aic' ) ); ?>,ARTIST=<?php echo wp_json_encode( $artist ); ?>,CUR=<?php echo wp_json_encode( html_entity_decode( function_exists( 'get_woocommerce_currency_symbol' ) ? get_woocommerce_currency_symbol() : '$' ) ); ?>;
function facts(f){var o={},q=function(s){return f.querySelector(s)};
 o.name=(q('[name=product_name]')||{}).value||'';
 function picked(cls){var w=q('.ss-ap-'+cls);if(!w)return '';var a=[];w.querySelectorAll('input:checked').forEach(function(i){var l=i.closest('label');a.push((l?l.textContent:i.value).trim())});w.querySelectorAll('select').forEach(function(s){[].forEach.call(s.selectedOptions||[],function(o){if(o.value)a.push(o.text.trim())})});w.querySelectorAll('input[type=text],input[type=number]').forEach(function(i){if(i.value)a.push(i.value)});return a.join(', ')}
 ['format','genre','daw','version','ext','mood','bpm','key','length','tag','dl'].forEach(function(k){var v=picked(k);if(v)o[k==='ext'?'plugins':(k==='dl'?'download':k)]=v});
 /* 19.11 owner («Аи описание должно учитывать все данные трека»): every other filled field of the form goes in too */
 var seen={};for(var k0 in o)seen[String(o[k0]).toLowerCase()]=1;
 f.querySelectorAll('.acf-field').forEach(function(fl){if(fl.offsetParent===null&&!fl.querySelector('input:checked'))return;var lb=fl.querySelector('.acf-label label');if(!lb)return;var L=lb.textContent.replace(/\*|\(.*?\)/g,'').replace(/\s+/g,' ').trim();if(!L||/descr|price|cover|image|file|zip|mp3|preview|demo|terms|agree/i.test(L))return;
  var a=[];fl.querySelectorAll('input:checked').forEach(function(i){var l=i.closest('label');a.push((l?l.textContent:i.value).trim())});fl.querySelectorAll('select').forEach(function(sl){[].forEach.call(sl.selectedOptions||[],function(op){if(op.value)a.push(op.text.trim())})});fl.querySelectorAll('input[type=text],input[type=number],input[type=url]').forEach(function(i){if(i.value&&i.name!=='product_name')a.push(i.value)});fl.querySelectorAll('textarea').forEach(function(t){if(t.name!=='product_description'&&t.value)a.push(t.value.slice(0,200))});
  var v=a.filter(Boolean).join(', ');if(!v||seen[v.toLowerCase()])return;seen[v.toLowerCase()]=1;var key=L.toLowerCase().replace(/[^a-z0-9]+/g,'_').replace(/^_|_$/g,'').slice(0,40);if(key&&!o[key])o[key]=v});
 var zf=document.getElementById('ss-zf');if(zf){var zt=zf.textContent.replace(/\s+/g,' ').trim();if(zt)o.project_check=zt.slice(0,300)}
 /* 16.12 (Music: «Audio file: MP3 / WAV» in What's inside) the audio formats the buyer gets: the product file itself or what the ZIP check saw */
 var au={},pf=q('[name=product_file]'),pn=(pf&&pf.files&&pf.files[0]?pf.files[0].name:'').toLowerCase(),zt2=zf?zf.textContent:'';if(/\.(wav|aiff?)$/.test(pn)||/\bwav\b/i.test(zt2))au.WAV=1;if(/\.mp3$/.test(pn)||/\bmp3\b/i.test(zt2))au.MP3=1;if(Object.keys(au).length)o.audio=Object.keys(au).join(', ');
 o.price=(q('[name=product_price]')||{}).value||'';return o}
window.ssAicFacts=function(f){return facts(f)}; /* 19.11 files-first.php */
function post(action,f,extra){var fd=new FormData();fd.append('action',action);fd.append('n',N);for(var k in (extra||{}))fd.append(k,extra[k]);fd.append('f',JSON.stringify(facts(f)));return fetch(AJAX,{method:'POST',credentials:'same-origin',body:fd}).then(function(r){return r.json()})}
function note(after,txt,bad){var n=after.nextElementSibling;if(!(n&&n.classList.contains('ss-aic-n'))){n=document.createElement('p');n.className='ss-aic-n';after.parentNode.insertBefore(n,after.nextSibling)}n.textContent=txt;n.classList.toggle('bad',!!bad)}
function wrap(ctx,text,x,y,maxW,lh,maxLines){var w=text.split(/\s+/),line='',lines=[];w.forEach(function(word){var t=line?line+' '+word:word;if(ctx.measureText(t).width>maxW&&line){lines.push(line);line=word}else line=t});if(line)lines.push(line);lines=lines.slice(0,maxLines);lines.forEach(function(l,i){ctx.fillText(l,x,y+i*lh)});return lines.length}
function compose(cv,img,title,sub){var c=cv.getContext('2d'),S=1200;cv.width=S;cv.height=S;c.drawImage(img,0,0,S,S);var g=c.createLinearGradient(0,S*.45,0,S);g.addColorStop(0,'rgba(0,0,0,0)');g.addColorStop(1,'rgba(0,0,0,.82)');c.fillStyle=g;c.fillRect(0,0,S,S);
 c.fillStyle='#fff';c.textAlign='center';c.shadowColor='rgba(0,0,0,.55)';c.shadowBlur=18;var fs=title.length>18?104:132;c.font='800 '+fs+'px Jura, Roboto, sans-serif';var n=wrap(c,title.toUpperCase(),S/2,S-330+(title.length>18?0:30),S-140,fs*1.02,2);
 if(sub){c.font='700 44px Roboto, sans-serif';c.fillStyle='#f5ad12';c.fillText(sub,S/2,S-150)}c.font='600 34px Roboto, sans-serif';c.fillStyle='rgba(255,255,255,.85)';c.fillText('PRODUCED BY: '+ARTIST.toUpperCase(),S/2,S-90)}
function chips(after,cls){var c=after.parentNode.querySelector('.'+cls);if(!c){c=document.createElement('div');c.className='ss-aic-chips '+cls;after.parentNode.insertBefore(c,after.nextSibling)}c.textContent='';return c}
function chipBtn(box,txt,fn){var b=document.createElement('button');b.type='button';b.className='ss-aic-c';b.textContent=txt;b.addEventListener('click',function(){[].forEach.call(box.querySelectorAll('.ss-aic-c.on'),function(o){o.classList.remove('on')});b.classList.add('on');fn()});box.appendChild(b);return b}
function fire(el){el.dispatchEvent(new Event('input',{bubbles:true}));el.dispatchEvent(new Event('change',{bubbles:true}))}
function init(){var f=document.getElementById('solid-sound-upload-form');if(!f||f.dataset.aic)return !!f;f.dataset.aic=1;
 /* name ideas: 5 to choose from (16.11 owner: let them choose, everything editable) */
 var nm=null; /* 19.11 owner: «для имени не нужно аи подсказки» — no name ideas */if(nm){var nb=document.createElement('button');nb.type='button';nb.className='ss-aic-b';nb.textContent='✨ Name ideas';nm.parentNode.insertBefore(nb,nm.nextSibling);
  nb.addEventListener('click',function(){nb.disabled=true;nb.textContent='✨ Thinking…';post('ss_aic_names',f).then(function(j){nb.disabled=false;nb.textContent='✨ More name ideas';if(!(j&&j.success)){note(nb,(j&&j.data&&j.data.m)||'Something went wrong — please try again.',true);return}var c=chips(nb,'ss-aic-nm');j.data.names.forEach(function(n){chipBtn(c,n,function(){nm.value=n;fire(nm);nm.focus()})});note(c,'Tap a name to use it — then edit it as you like.')}).catch(function(){nb.disabled=false;nb.textContent='✨ Name ideas';note(nb,'Network problem — please try again.',true)})})}
 /* description: 3 variants side by side, nothing replaced until "Use this" */
 var desc=f.querySelector('[name=product_description]');if(desc){var b=document.createElement('button');b.type='button';b.className='ss-aic-b';b.textContent='✨ Write with AI (3 versions)';desc.parentNode.insertBefore(b,desc.nextSibling);
  var pk=document.createElement('div');pk.className='ss-aic-pick';b.parentNode.insertBefore(pk,b.nextSibling);
  var ST=[['short','Short'],['detailed','Detailed'],['story','Story']];
  b.addEventListener('click',function(){if(!f.querySelector('[name=product_name]').value.trim()){note(pk,'Add the product name (and genre, BPM, plugins) first — AI uses only what you fill in.',true);return}
   b.disabled=true;b.textContent='✨ Writing 3 versions…';pk.textContent='';pk.classList.add('on');var left=null,done=0;
   ST.forEach(function(s){var card=document.createElement('div');card.className='ss-aic-card';card.innerHTML='<b></b><div class="t">…</div><button type="button" class="use" disabled>Use this</button>';card.querySelector('b').textContent=s[1];pk.appendChild(card);
    post('ss_aic_desc',f,{style:s[0]}).then(function(j){var t=card.querySelector('.t'),u=card.querySelector('.use');if(j&&j.success){t.textContent=j.data.text;left=j.data.left;u.disabled=false;u.onclick=function(){desc.value=j.data.text;fire(desc);[].forEach.call(pk.querySelectorAll('.ss-aic-card'),function(c){c.classList.toggle('on',c===card)});note(pk,'✓ Added to the description — edit it freely before sending.');desc.focus()}}else{t.textContent=(j&&j.data&&j.data.m)||'Could not write this one.';card.classList.add('bad')}})
    .catch(function(){card.querySelector('.t').textContent='Network problem.';card.classList.add('bad')}).then(function(){if(++done===ST.length){b.disabled=false;b.textContent='✨ 3 new versions';note(pk,'Pick the one you like (nothing changes until you tap “Use this”). Check the facts.'+(left!=null?' AI left today: '+left+'.':''))}})})})}
 /* price hint from similar products (no AI): tap a price or type your own */
 var pr=f.querySelector('[name=product_price]');if(pr){var ph=document.createElement('div');ph.className='ss-aic-chips ss-aic-pr';pr.parentNode.insertBefore(ph,pr.nextSibling);var lastF=null;
  function hint(){var r=f.querySelector('.ss-ap-format input[type=radio]:checked'),fm=r?r.value:'0';if(fm===lastF)return;lastF=fm;var fd=new FormData();fd.append('action','ss_aic_price');fd.append('n',N);fd.append('fmt',fm);
   fetch(AJAX,{method:'POST',credentials:'same-origin',body:fd}).then(function(r){return r.json()}).then(function(j){ph.textContent='';if(!(j&&j.success&&j.data.mid))return;var d=j.data,l=document.createElement('span');l.className='l';l.textContent='Similar products: ';ph.appendChild(l);
    [d.low,d.mid,d.high].filter(function(v,i,a){return a.indexOf(v)===i}).forEach(function(v){chipBtn(ph,CUR+(+v).toFixed(0),function(){pr.value=(+v).toFixed(2);fire(pr)})})}).catch(function(){})}
  pr.addEventListener('focus',hint);f.addEventListener('change',function(e){if(e.target.closest&&e.target.closest('.ss-ap-format'))hint()});hint()}
 /* cover: 3 backgrounds to choose from, editable text */
 var drop=f.querySelector('.ss-wm-drop');if(drop){var cb=document.createElement('button');cb.type='button';cb.className='ss-aic-b';cb.textContent='✨ Make a cover with AI (3 options)';drop.parentNode.insertBefore(cb,drop);
  var box=document.createElement('div');box.className='ss-aic-cv';box.innerHTML='<canvas width="1200" height="1200" aria-label="Cover preview"></canvas><div class="c"><div class="th"></div><label for="ss-aic-t">Title on the cover</label><input id="ss-aic-t" type="text"><label for="ss-aic-s">Second line (genre, “No external plugins”…)</label><input id="ss-aic-s" type="text"><button type="button" class="use">Use this cover</button><button type="button" class="ss-aic-b again">↻ 3 new backgrounds</button></div>';cb.parentNode.insertBefore(box,cb.nextSibling);
  var cv=box.querySelector('canvas'),T=box.querySelector('#ss-aic-t'),Sb=box.querySelector('#ss-aic-s'),th=box.querySelector('.th'),bg=null;
  function redraw(){if(bg)compose(cv,bg,T.value||'Untitled',Sb.value)}
  T.addEventListener('input',redraw);Sb.addEventListener('input',redraw);
  function gen(btn){btn.disabled=true;var old=btn.textContent;btn.textContent='✨ Painting 3 options… (10–30 s)';th.textContent='';var got=0,done=0,left=null;
   var why='';for(var i=0;i<3;i++)post('ss_aic_cover',f).then(function(j){if(!(j&&j.success)){if(j&&j.data&&j.data.m)why=j.data.m;return}left=j.data.left;var im=new Image();im.onload=function(){var t=document.createElement('button');t.type='button';t.className='tb';t.appendChild(im);t.addEventListener('click',function(){bg=im;[].forEach.call(th.children,function(x){x.classList.toggle('on',x===t)});redraw()});th.appendChild(t);if(!got++){var fc=facts(f);if(!T.value)T.value=fc.name||'';if(!Sb.value)Sb.value=(fc.genre||'').split(',')[0];box.classList.add('on');t.click()}};im.src=j.data.img}).catch(function(){}).then(function(){if(++done===3){btn.disabled=false;btn.textContent=old;note(cb,got?'Tap a background, edit the text, then “Use this cover”.'+(left!=null?' AI covers left today: '+left+'.':''):(why||'AI is busy — please try again in a minute.'),!got)}})}
  cb.addEventListener('click',function(){gen(cb)}); /* 19.11: no name yet is fine — the title on the cover stays editable */
  box.querySelector('.again').addEventListener('click',function(){gen(this)});
  box.querySelector('.use').addEventListener('click',function(){cv.toBlob(function(bl){if(!bl)return;var file=new File([bl],(T.value||'cover').replace(/[^\w\-]+/g,'-').toLowerCase()+'-cover.jpg',{type:'image/jpeg'});var multi=f.querySelector('input[type=file][multiple]');try{var dt=new DataTransfer();dt.items.add(file);multi.files=dt.files;multi.dispatchEvent(new Event('change',{bubbles:true}));note(cb,'✓ Cover added to the product. You can still drop your own picture instead.')}catch(e){note(cb,'Your browser could not attach it — right-click the picture, save it and drop it into the box.',true)}},'image/jpeg',0.9)})}
 return true}
if(!init()){var mo=new MutationObserver(function(){requestAnimationFrame(function(){if(init())mo.disconnect()})});mo.observe(document.documentElement,{childList:true,subtree:true});setTimeout(function(){mo.disconnect()},12000)}
})();</script>
	<?php
}, 60 );
