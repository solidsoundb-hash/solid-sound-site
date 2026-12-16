<?php
/* 15.12.2026 SEO/GEO: texts for /llms.txt and /llms-full.txt (llmstxt.org format). Loaded ONLY on those two addresses
   (see seo.php) — no cost for normal visitors. Facts only; prices are «from» and the live page is the source of truth.
   Edit here, rebuild, deploy. Off: option ss_llms_off. */
if ( ! defined( 'ABSPATH' ) ) exit;

function ss_llms_text( $full = false ) {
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

## Start here
- [Free track feedback](https://solid-sound.net/en/free-demo-feedback/): free pro notes on your track (arrangement, mix, master)
- [Free downloads](https://solid-sound.net/en/free/): free Ableton templates, presets and samples
- [Services & prices](https://solid-sound.net/en/services-prices/): mixing, mastering, remix, custom production — packages and prices
- [Studio price calculator](https://solid-sound.net/studio-calculator/): price for your exact project
- [Get heard](https://solid-sound.net/en/get-heard/): send your DJ set or track to be heard

## Products
- [All products](https://solid-sound.net/en/all-products/)
- [Ableton Live templates](https://solid-sound.net/en/templates/): techno and dark techno project files
- [Presets](https://solid-sound.net/en/presets/): Serum presets for melodic techno
- [Music](https://solid-sound.net/en/music/): royalty-free music for video
- [Pitch](https://solid-sound.net/product/pitch/), [Mutualism](https://solid-sound.net/product/mutualism/), [Intricate](https://solid-sound.net/product/intricate/), [Infinity](https://solid-sound.net/product/infinity/), [Kratos](https://solid-sound.net/product/kratos/), [Protos](https://solid-sound.net/product/protos/): techno / dark techno Ableton templates
- [Melodic Techno Presets](https://solid-sound.net/product/melodic-techno-presets/): Serum preset pack
- [Time Goes Fast — Documentary Piano](https://solid-sound.net/product/time-goes-fast-documentary-piano/): royalty-free piano track for video

## Guides (wiki)
- [How much does mixing and mastering cost](https://solid-sound.net/en/wiki/how-much-does-mixing-and-mastering-cost/)
- [Mixing vs mastering](https://solid-sound.net/en/wiki/mixing-vs-mastering/)
- [How loud should a techno master be](https://solid-sound.net/en/wiki/how-loud-should-techno-master-be/)
- [Techno rumble kick in Ableton](https://solid-sound.net/en/wiki/techno-rumble-kick-ableton/)
- [Why labels ignore your techno demo](https://solid-sound.net/en/wiki/why-labels-ignore-your-techno-demo/)
- [Compression and sidechain explained](https://solid-sound.net/en/wiki/compression-sidechain-explained/)
- [Reverb, width and depth](https://solid-sound.net/en/wiki/reverb-width-stereo-depth/)
- [How to recreate any sound on a synth](https://solid-sound.net/en/wiki/how-to-recreate-a-sound-synth/)
- [Ableton CPU overload and latency](https://solid-sound.net/en/wiki/ableton-cpu-latency-routing/)
- [How to get booked as a DJ](https://solid-sound.net/en/wiki/how-to-get-booked-as-a-dj/)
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
	if ( ! $full ) return $s;
	$s .= "\n\n" . <<<'TXT'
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
	return $s;
}
