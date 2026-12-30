<?php
/**
 * MIDI packs → DRAFT products (30.12.2026, owner via «Задачи»). The GitHub Action «MIDI packs» (tools/midi/als2mid.js) puts the zips
 * and packs.json into ss-paid-files/midi/ — outside the web root, like the template files themselves. When that packs.json changes,
 * this makes (once) for each of our templates a draft «<Template> — MIDI Pack»: virtual + downloadable (the zip, served by Woo only
 * after purchase), NO price (the owner sets it and publishes), the template's cover and MP3 preview, the list of parts; and a draft
 * «Solid Sound MIDI Sampler (free)» (price 0 — for the e-mail form with consent once published). Nothing is published here; existing
 * drafts are only updated (same file / parts), never duplicated. Off: option ss_midi_off = 1.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function ss_midi_dir() { return dirname( untrailingslashit( ABSPATH ) ) . '/ss-paid-files/midi'; }
add_action( 'init', function () {
	if ( get_option( 'ss_midi_off' ) || ! function_exists( 'wc_get_product' ) ) return;
	$f = ss_midi_dir() . '/packs.json'; if ( ! @is_readable( $f ) ) return;
	$v = (string) @filemtime( $f ) . ':' . (string) @filesize( $f ) . ':v3'; if ( get_option( 'ss_midi_done' ) === $v ) return;
	if ( get_transient( 'ss_midi_lock' ) ) return; set_transient( 'ss_midi_lock', 1, 120 );
	$d = json_decode( (string) file_get_contents( $f ), true ); if ( ! is_array( $d ) ) return;
	$n = 0;
	foreach ( (array) ( $d['items'] ?? array() ) as $tid => $p ) { if ( ss_midi_product( (int) $tid, $p, false ) ) $n++; }
	if ( ! empty( $d['sampler']['file'] ) ) { if ( ss_midi_product( 0, $d['sampler'], true ) ) $n++; }
	update_option( 'ss_midi_done', $v, false ); update_option( 'ss_midi_last', gmdate( 'Y-m-d H:i' ) . ' UTC · ' . $n . ' drafts', false );
	delete_transient( 'ss_midi_lock' );
}, 50 );

function ss_midi_product( $tid, $p, $free ) {
	$file = ss_midi_dir() . '/' . basename( (string) ( $p['file'] ?? '' ) ); if ( ! @is_readable( $file ) ) return 0;
	$src = $free ? 'sampler' : (string) $tid;
	$ex = get_posts( array( 'post_type' => 'product', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => '_ss_midi_src', 'meta_value' => $src, 'suppress_filters' => true ) );
	$tpl = $tid ? wc_get_product( $tid ) : null; if ( ! $free && ! $tpl ) return 0;
	$name = $free ? 'Solid Sound MIDI Sampler (free)' : $tpl->get_name() . ' — MIDI Pack';
	$parts = array_map( 'sanitize_text_field', (array) ( $p['parts'] ?? array() ) );
	/* the real part types («Pitch — Bass 2 — …» → bass), so the text never promises chords that are not there */
	$ty = array(); foreach ( $parts as $x ) if ( preg_match( '~—\s*(Melody|Bass|Chords|Arp|Stabs)~u', $x, $tm ) ) $ty[ strtolower( 'Melody' === $tm[1] ? 'melodies' : ( 'Bass' === $tm[1] ? 'bass' : ( 'Chords' === $tm[1] ? 'chords' : ( 'Arp' === $tm[1] ? 'arps' : 'stabs' ) ) ) ) ] = 1;
	$ty = array_keys( $ty ); $tyt = $ty ? ( count( $ty ) > 1 ? implode( ', ', array_slice( $ty, 0, -1 ) ) . ' and ' . end( $ty ) : $ty[0] ) : 'melodic parts';
	$list = '<ul>' . implode( '', array_map( function ( $x ) { return '<li>' . esc_html( $x ) . '</li>'; }, $parts ) ) . '</ul>';
	if ( $free ) {
		$short = 'Free MIDI parts from our Ableton templates — ' . count( $parts ) . ' .mid files to drag into any DAW. Royalty-free in your own music.';
		$desc = '<p>' . esc_html( $short ) . '</p>' . $list . '<p>Full MIDI packs and the complete Ableton projects are in the <a href="/en/all-products/">catalogue</a>.</p>';
	} else {
		$prev = '';
		if ( preg_match( '~\[audio[^\]]*mp3="([^"]+)"~', (string) get_post_field( 'post_excerpt', $tid ) . (string) get_post_field( 'post_content', $tid ), $m ) ) $prev = '[audio mp3="' . esc_url_raw( $m[1] ) . '"][/audio]';
		$short = $prev . ' ' . count( $parts ) . ' MIDI parts from the ' . $tpl->get_name() . ' Ableton template' . ( ! empty( $p['bpm'] ) ? ', ' . (int) $p['bpm'] . ' BPM' : '' ) . ( ! empty( $p['key'] ) ? ', ' . sanitize_text_field( $p['key'] ) : '' ) . ': ' . $tyt . ' as .mid files for any DAW. Royalty-free in your own music.';
		$desc = '<p>The melodic parts of <a href="' . esc_url( get_permalink( $tid ) ) . '">' . esc_html( $tpl->get_name() ) . '</a> as standard MIDI files — no drums, no audio. Drag a file onto your own synth and build from there.</p>' . $list . '<p>Want the whole track with sounds, effects and arrangement? Get the full <a href="' . esc_url( get_permalink( $tid ) ) . '">Ableton template</a>.</p>';
	}
	$pr = $ex ? wc_get_product( (int) $ex[0] ) : new WC_Product_Simple();
	if ( ! $pr ) return 0;
	if ( $ex && 'draft' !== $pr->get_status() ) return 0; /* the owner already published it — don't touch a live product */
	if ( ! $ex ) { $pr->set_name( $name ); $pr->set_status( 'draft' ); $pr->set_regular_price( $free ? '0' : '' ); $pr->set_sold_individually( true ); }
	$pr->set_short_description( trim( $short ) ); $pr->set_description( $desc ); /* drafts follow the latest pack */
	$pr->set_virtual( true ); $pr->set_downloadable( true );
	$dl = new WC_Product_Download(); $dl->set_name( basename( $file, '.zip' ) ); $dl->set_file( $file ); $dl->set_id( md5( $file ) );
	$pr->set_downloads( array( $dl ) ); $pr->set_download_limit( -1 ); $pr->set_download_expiry( -1 );
	if ( $tpl ) { if ( $tpl->get_image_id() ) $pr->set_image_id( $tpl->get_image_id() ); $pr->set_category_ids( $tpl->get_category_ids() ); }
	$id = $pr->save(); if ( ! $id ) return 0;
	update_post_meta( $id, '_ss_midi_src', $src ); update_post_meta( $id, '_ss_midi_parts', count( $parts ) );
	return $id;
}

/* ---------- 30.12 publish (owner → «Задачи»: «цены ты ставишь на основе анализа»; owner-preferences 30.12) ----------
 * one pack €7 · bundle «All Solid Sound MIDI Packs» (all 6) €19, was €42 · sampler free for an e-mail with consent.
 * Runs once per decision version; a product the owner later edits by hand is left alone (price / status changed → not reset). */
function ss_midi_publish() {
	$ver = 'p1'; if ( get_option( 'ss_midi_pub' ) === $ver || get_transient( 'ss_midi_lock' ) ) return;
	$ids = get_posts( array( 'post_type' => 'product', 'post_status' => array( 'draft', 'publish' ), 'numberposts' => 20, 'fields' => 'ids', 'meta_key' => '_ss_midi_src', 'suppress_filters' => true ) );
	$packs = array(); $sampler = 0;
	foreach ( $ids as $id ) { $s = (string) get_post_meta( $id, '_ss_midi_src', true ); if ( 'sampler' === $s ) $sampler = $id; elseif ( ctype_digit( $s ) ) $packs[ (int) $s ] = $id; }
	if ( count( $packs ) < 6 || ! $sampler ) return;
	foreach ( $packs as $id ) { $p = wc_get_product( $id ); if ( ! $p || 'draft' !== $p->get_status() ) continue; $p->set_regular_price( '7' ); $p->set_sale_price( '' ); $p->set_status( 'publish' ); $p->save(); }
	$s = wc_get_product( $sampler ); if ( $s && 'draft' === $s->get_status() ) { $s->set_regular_price( '0' ); $s->set_status( 'publish' ); $s->set_catalog_visibility( 'visible' ); $s->save(); }
	/* the bundle: all six zips in one product */
	$b = get_posts( array( 'post_type' => 'product', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => '_ss_midi_src', 'meta_value' => 'bundle', 'suppress_filters' => true ) );
	if ( ! $b ) {
		$bp = new WC_Product_Simple(); $dls = array(); $names = array(); $img = 0; $cats = array();
		foreach ( $packs as $tid => $id ) { $p = wc_get_product( $id ); if ( ! $p ) continue; foreach ( $p->get_downloads() as $d ) { $n = new WC_Product_Download(); $n->set_name( $d->get_name() ); $n->set_file( $d->get_file() ); $n->set_id( md5( $d->get_file() . 'b' ) ); $dls[ $n->get_id() ] = $n; } $names[] = '<li><a href="' . esc_url( get_permalink( $id ) ) . '">' . esc_html( $p->get_name() ) . '</a> — ' . (int) get_post_meta( $id, '_ss_midi_parts', true ) . ' parts</li>'; if ( ! $img ) $img = $p->get_image_id(); if ( ! $cats ) $cats = $p->get_category_ids(); }
		$bp->set_name( 'All Solid Sound MIDI Packs' ); $bp->set_regular_price( '42' ); $bp->set_sale_price( '19' ); $bp->set_virtual( true ); $bp->set_downloadable( true ); $bp->set_downloads( $dls ); $bp->set_download_limit( -1 ); $bp->set_download_expiry( -1 ); $bp->set_sold_individually( true );
		$bp->set_short_description( 'All six Solid Sound MIDI packs in one download — melodies, bass and chords from Infinity, Intricate, Kratos, Mutualism, Pitch and Protos as .mid files for any DAW. Royalty-free in your own music.' );
		$bp->set_description( '<p>Every MIDI pack made from our Ableton templates, in one bundle:</p><ul>' . implode( '', $names ) . '</ul><p>Want the full tracks with sounds and arrangement? See the <a href="/en/all-products/">Ableton templates</a>.</p>' );
		if ( $img ) $bp->set_image_id( $img ); if ( $cats ) $bp->set_category_ids( $cats ); $bp->set_status( 'publish' );
		$bid = $bp->save(); if ( $bid ) update_post_meta( $bid, '_ss_midi_src', 'bundle' );
	}
	update_option( 'ss_midi_pub', $ver, false );
}
add_action( 'init', function () { if ( ! get_option( 'ss_midi_off' ) && function_exists( 'wc_get_product' ) && get_option( 'ss_midi_done' ) && false !== strpos( (string) get_option( 'ss_midi_done' ), ':v3' ) ) ss_midi_publish(); }, 60 );

/* the free sampler: an e-mail form with consent (free-demo.php ss_fd_get sends the signed link) instead of «add to cart» */
add_action( 'woocommerce_single_product_summary', function () {
	$id = get_the_ID(); if ( 'sampler' !== get_post_meta( $id, '_ss_midi_src', true ) ) return;
	echo '<style>.single-product form.cart{display:none!important}.ssmf{margin:14px 0;padding:16px;border:1px solid rgba(245,158,11,.4);border-radius:14px;background:#131B2E;display:flex;flex-direction:column;gap:10px;max-width:460px}.ssmf input[type=email]{height:46px;border-radius:10px;border:1px solid rgba(255,255,255,.15);background:#0B1220;color:#fff;padding:0 12px;font-size:16px}.ssmf label{display:flex;gap:8px;align-items:flex-start;font-size:13.5px;color:#CBD5E1}.ssmf label input{width:18px;height:18px;margin-top:1px;accent-color:#F59E0B}.ssmf button{min-height:46px;border:0;border-radius:10px;background:#F59E0B;color:#111;font:800 15px Roboto,sans-serif;cursor:pointer}.ssmf .m{font-size:14px;color:#6EE7B7}.ssmf .m.er{color:#FCA5A5}.ssmf .hp{position:absolute;left:-9999px}</style>'
		. '<form class="ssmf" id="ssmf"><b style="color:#fff;font-size:17px">Get the free MIDI sampler</b><input type="email" name="email" required placeholder="Your e-mail" autocomplete="email"><input class="hp" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">'
		. '<label><input type="checkbox" name="consent" value="1" required><span>Send me free packs, new releases and offers (max 2 e-mails / month). Unsubscribe anytime. <a href="/privacy-policy/" target="_blank" rel="noopener">Privacy policy</a></span></label><button type="submit">Send me the MIDI files →</button><div class="m" role="status"></div></form>'
		. '<script>(function(){var f=document.getElementById("ssmf");if(!f)return;var t=Date.now();f.addEventListener("submit",function(e){e.preventDefault();var m=f.querySelector(".m"),b=f.querySelector("button"),d=new FormData();d.append("action","ss_fd_get");d.append("pid","' . (int) $id . '");d.append("email",f.email.value);d.append("consent",f.consent.checked?"1":"");d.append("website",f.website.value);d.append("el",String(Math.round((Date.now()-t)/1000)));if(window.ssLeadSrc){var ls=ssLeadSrc();d.append("ss_land",ls.l||"");d.append("ss_ref",ls.r||"")}b.disabled=true;'
		. 'fetch(' . wp_json_encode( admin_url( 'admin-ajax.php' ) ) . ',{method:"POST",credentials:"same-origin",body:d}).then(function(r){return r.json()}).then(function(j){if(j&&j.success){m.className="m";m.textContent="Done! Check your inbox — the download link is on its way.";f.email.disabled=true}else{b.disabled=false;m.className="m er";m.textContent="Please enter a valid e-mail and try again."}}).catch(function(){b.disabled=false;m.className="m er";m.textContent="Something went wrong — please try again."})})})();</script>';
}, 31 );
