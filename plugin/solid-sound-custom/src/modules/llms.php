<?php
/* 15.12.2026 SEO/GEO: texts for /llms.txt and /llms-full.txt (llmstxt.org format). Loaded ONLY on those two addresses
   (see seo.php) — no cost for normal visitors. Facts only; prices are «from» and the live page is the source of truth.
   Edit here, rebuild, deploy. Off: option ss_llms_off. */
if ( ! defined( 'ABSPATH' ) ) exit;

function ss_llms_text( $full = false ) {
	/* 19.12 («Задачи»): products and wiki guides are listed automatically (published ones); the whole text is cached
	   for a day (transient) — the file is fetched rarely, and never on a visitor's page. */
	$ck = 'ss_llms_v2_' . ( $full ? 'full' : 'short' );
	$c = get_transient( $ck );
	if ( is_string( $c ) && $c ) return $c;
	$s = <<<'TXT'
# Solid Sound

> Solid Sound (solid-sound.net) is an online music production studio and marketplace for electronic music producers, DJs and artists. We sell royalty-free Ableton Live templates (techno and dark techno), Serum presets and music for video, and we offer online mixing, mastering, remix, custom production and free track feedback. Operated by Sølid Søund Studio, Cannes, France. Since 2018. Prices in EUR.

Key facts:
- Free track feedback: send a link to your track and get honest notes on arrangement, mix and master by email. Free, no payment needed.
- Free downloads: Ableton templates, presets and samples for subscribers (one form, max 2 emails a month).
- Ableton Live templates: full techno / dark techno projects for Ableton Live 10 or 11, no external plugins needed, royalty-free under our License Agreement.
- Studio services (from): mixing €69 (stereo mastering included), mastering €35, mix + master €99, remix €190, remake €120, custom production €350, post production €90, release kit €49. First project review is free. Pay 50% to start, the rest after you approve. Revisions included, WAV 24-bit + MP3 320, full rights stay with the client.
- Sell your sounds: free to list, non-exclusive, creators keep 75% of the net sale price for the first 12 months, then 50%.
- Languages: English, German, French, Spanish, Italian, Portuguese, Ukrainian.

## Free for artists
- [Get heard](https://solid-sound.net/en/get-heard/): for DJs and producers — send your best DJ set or track; a sound engineer listens to every one and passes the standouts to club and festival managers. Free, no bookings promised.
- [Free track feedback](https://solid-sound.net/en/free-demo-feedback/): for producers with a finished or nearly finished track — honest notes on arrangement, mix and master by email. Free, no obligation.
- [Free packs](https://solid-sound.net/en/free/): for beginners and producers — free Ableton templates, presets and samples by email (max 2 emails a month).

## Studio services
- [Services & prices](https://solid-sound.net/en/services-prices/): mixing, mastering, remix, remake, custom production, project rework, post production, release — packages and prices
- [Studio price calculator](https://solid-sound.net/studio-calculator/): price, revisions and delivery date for your exact project

## Products
- [All products](https://solid-sound.net/en/all-products/)
- [Ableton Live templates](https://solid-sound.net/en/templates/): techno and dark techno project files
- [Presets](https://solid-sound.net/en/presets/): Serum presets
- [Music](https://solid-sound.net/en/music/): music for video
{{PRODUCTS}}

## Guides (wiki)
{{WIKI}}
- [All guides](https://solid-sound.net/en/wiki/)

## For creators
- [Sell your sounds](https://solid-sound.net/en/sell/): templates, presets, sample packs, music — 75% for 12 months, then 50%, non-exclusive
- [Creator terms](https://solid-sound.net/en/creator-terms/)

## Policies
- [License Agreement](https://solid-sound.net/en/license/): what you can do with templates and template-based music
- [Terms of Sale](https://solid-sound.net/en/terms/)
- [Refund policy](https://solid-sound.net/en/refund_returns/)
- [FAQ](https://solid-sound.net/en/faq/)
- [About](https://solid-sound.net/en/about/)
- [Contacts](https://solid-sound.net/en/contacts/)

## Optional
- [Full version of this file](https://solid-sound.net/llms-full.txt): services, license and FAQ in detail
TXT;
	$s = str_replace( array( '{{PRODUCTS}}', '{{WIKI}}' ), array( ss_llms_products(), ss_llms_wiki() ), $s );
	if ( $full ) $s .= "\n\n" . <<<'TXT'
# Details

## Studio services (prices from, EUR; current prices on the services page)
- Mixing — Start €69 (2–8 tracks, 3 revisions, 2–3 days), Pro €129 (9–31 tracks, 5 revisions, 5–7 days), Ultra €279 (32–52 tracks, 10 revisions, 7–9 days). Every mixing package includes Stereo Mastering Pro.
- Mastering — stereo from €35, stem mastering from €59; album/EP (5+ songs) −20% per song. Free mastering demo.
- Mix + Master bundles — from €99.
- Remix — from €190. Remake — from €120.
- Custom production (track made around your idea or vocal) — from €350.
- Project rework — first review free.
- Post production (video, film, ads) — from €90. Release kit (cover, Canvas, clips) — from €49.
- How it works: 1) choose and pay 50%; 2) send stems or the DAW project; 3) review and comment on your private page; 4) approve, pay the balance, download every file.
- Delivery: WAV 24-bit 44.1 kHz + MP3 320 kbps. Rights stay with the client. Prices in EUR; payment methods are shown at checkout.

## License (summary — the License Agreement is the binding text)
- Templates can be used to learn, practise, play live and in clubs, and their samples, presets and racks can be used in your own commercial productions.
- To release template-based music commercially (labels, Spotify, YouTube, ads, film, games) you must change all the main melodies; drums, structure, effects and presets may stay.
- Not allowed: re-selling or sharing the project or its samples/presets, claiming exclusive authorship without changing the melodies, making sample libraries or royalty-free music from it.
- Digital products: the 14-day withdrawal right ends once the download is available (EU law). Studio services: 14 days to withdraw.

## Free track feedback — what you get
- Send a link to your track, your email and genre; optionally what to focus on.
- We reply by email with notes on arrangement, mix and master. Free, no strings attached.
- If the track needs work, mixing/mastering/rework is available, but there is no obligation.

## Selling on Solid Sound
- Free to list, no membership fee, non-exclusive (keep selling anywhere).
- Revenue share: 75% of the net sale price for the first 12 months, then 50%. The creator sets the price.
- Every product is checked before it goes live; demos get a watermark automatically.
- Payouts start once the payment setup for creators is live; creators are informed by email.
- Creator perk: 20% off mixing and mastering.
TXT;
	set_transient( $ck, $s, DAY_IN_SECONDS );
	return $s;
}

/* published products (English URLs only — /product/…, not the /pt/ copies), with their category and format */
function ss_llms_products() {
	$out = array();
	foreach ( get_posts( array( 'post_type' => 'product', 'post_status' => 'publish', 'numberposts' => 200, 'orderby' => 'menu_order title', 'order' => 'ASC', 'suppress_filters' => true ) ) as $p ) {
		$u = get_permalink( $p );
		if ( ! preg_match( '#^https?://[^/]+/product/#', (string) $u ) ) continue;
		$t = array();
		foreach ( array( 'product_cat', 'product-format' ) as $tax ) {
			$terms = taxonomy_exists( $tax ) ? get_the_terms( $p, $tax ) : false;
			if ( $terms && ! is_wp_error( $terms ) ) foreach ( $terms as $x ) if ( ! in_array( strtolower( $x->name ), array( 'uncategorized', 'free' ), true ) ) $t[] = $x->name;
		}
		$t = array_values( array_unique( $t ) );
		$out[] = '- [' . html_entity_decode( wp_strip_all_tags( $p->post_title ), ENT_QUOTES, 'UTF-8' ) . '](' . $u . ')' . ( $t ? ': ' . implode( ', ', array_slice( $t, 0, 4 ) ) : '' );
	}
	return implode( "\n", $out );
}
/* published English wiki guides: the children of the Solid Wiki page (/en/wiki/) */
function ss_llms_wiki() {
	$hub = get_page_by_path( 'wiki' );
	if ( ! $hub ) return '';
	$out = array();
	foreach ( get_pages( array( 'child_of' => $hub->ID, 'post_status' => 'publish', 'sort_column' => 'post_title' ) ) as $p ) {
		$u = get_permalink( $p );
		if ( false === strpos( (string) $u, '/en/wiki/' ) ) continue;
		$out[] = '- [' . html_entity_decode( wp_strip_all_tags( $p->post_title ), ENT_QUOTES, 'UTF-8' ) . '](' . $u . ')';
	}
	return implode( "\n", $out );
}
