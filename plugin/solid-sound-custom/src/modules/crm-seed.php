<?php
/**
 * Solid CRM — one-time seed (29.12.2026, «Задачи» + «Маркетолог»: docs/marketing/crm-import/labels.csv, promo.csv).
 * Public company names and websites only, no personal e-mails. Runs once on the first request after the deploy
 * (lock = add_option ss_crm_seed1), each row once (source key seed1:<name>). Status «new» without a reply-by date.
 */
if ( ! defined( 'ABSPATH' ) ) exit;
add_action( 'init', function () {
	if ( get_option( 'ss_crm_seed1' ) || get_option( 'ss_crm_off' ) || ! function_exists( 'ss_crm_merge' ) || ! post_type_exists( 'ss_contact' ) ) return;
	if ( ! add_option( 'ss_crm_seed1', 'running ' . gmdate( 'Y-m-d H:i' ), '', 'no' ) ) return;
	$rows = array(
		array( 'type' => 'label', 'name' => 'Drumcode', 'genre' => 'techno', 'geo' => 'Sweden', 'looking' => 'Demo: LabelRadar / label email (sources differ)', 'notes' => 'fast techno ~136-145 BPM; finished tracks only · checked on label site: no · source: https://labelsbase.net/drumcode', 'src' => 'Marketer list 28.12' ),
		array( 'type' => 'label', 'name' => 'Afterlife', 'genre' => 'melodic techno', 'geo' => 'Italy', 'looking' => 'Demo: label email (address not in sources)', 'notes' => 'signs debut artists · checked on label site: no · source: https://growyour.music/blog/top-melodic-techno-labels-accepting-demos-2026', 'src' => 'Marketer list 28.12' ),
		array( 'type' => 'label', 'name' => 'Diynamic', 'genre' => 'melodic house / techno', 'geo' => 'Germany', 'looking' => 'Demo: label demo email', 'notes' => ' · checked on label site: no · source: https://growyour.music/blog/top-melodic-techno-labels-accepting-demos-2026', 'src' => 'Marketer list 28.12' ),
		array( 'type' => 'label', 'name' => 'Toolroom', 'genre' => 'tech house / techno', 'geo' => 'United Kingdom', 'looking' => 'Demo: LabelRadar', 'notes' => ' · checked on label site: no · source: https://www.edmsauce.com/2026/03/28/top-edm-and-electronic-record-labels-accepting-demos-in-2026/', 'src' => 'Marketer list 28.12' ),
		array( 'type' => 'label', 'name' => 'Anjunabeats', 'genre' => 'trance / progressive / melodic techno', 'geo' => 'United Kingdom', 'looking' => 'Demo: LabelRadar', 'notes' => ' · checked on label site: no · source: https://www.edmsauce.com/2026/03/28/top-edm-and-electronic-record-labels-accepting-demos-in-2026/', 'src' => 'Marketer list 28.12' ),
		array( 'type' => 'label', 'name' => 'Steyoyoke', 'genre' => 'melodic techno', 'geo' => 'Germany', 'looking' => 'Demo: accepts demos (lists)', 'notes' => ' · checked on label site: no · source: https://growyour.music/blog/top-melodic-techno-labels-accepting-demos-2026', 'src' => 'Marketer list 28.12' ),
		array( 'type' => 'label', 'name' => 'Truesoul', 'genre' => 'techno', 'geo' => 'Sweden', 'looking' => 'Demo: channel not found', 'notes' => 'slower techno ~124-132 BPM · checked on label site: no · source: ', 'src' => 'Marketer list 28.12' ),
		array( 'type' => 'label', 'name' => 'Hotflush', 'genre' => 'techno / house', 'geo' => 'United Kingdom', 'looking' => 'Demo: website form', 'notes' => ' · checked on label site: no · source: https://upsound.org/en/directories/indie-record-labels/electronic/', 'src' => 'Marketer list 28.12' ),
		array( 'type' => 'label', 'name' => 'Defected', 'genre' => 'house / tech house', 'geo' => 'United Kingdom', 'looking' => 'Demo: accepts demos (lists)', 'notes' => ' · checked on label site: no · source: https://growyour.music/blog', 'src' => 'Marketer list 28.12' ),
		array( 'type' => 'label', 'name' => 'Hot Creations', 'genre' => 'tech house', 'geo' => 'United Kingdom', 'looking' => 'Demo: accepts demos (lists)', 'notes' => ' · checked on label site: no · source: https://growyour.music/blog', 'src' => 'Marketer list 28.12' ),
		array( 'type' => 'label', 'name' => 'Dirtybird', 'genre' => 'tech house', 'geo' => 'United States', 'looking' => 'Demo: accepts demos (lists)', 'notes' => ' · checked on label site: no · source: https://growyour.music/blog', 'src' => 'Marketer list 28.12' ),
		array( 'type' => 'label', 'name' => 'Solid Grooves', 'genre' => 'tech house', 'geo' => 'United Kingdom / Ibiza', 'looking' => 'Demo: accepts demos (lists)', 'notes' => ' · checked on label site: no · source: https://growyour.music/blog', 'src' => 'Marketer list 28.12' ),
		array( 'type' => 'promo', 'name' => 'LabelRadar', 'looking' => 'demo submission platform to labels', 'socials' => 'https://www.labelradar.com/', 'notes' => 'Promo agency / competitor · price: free tier (check)', 'src' => 'Marketer list 28.12' ),
		array( 'type' => 'promo', 'name' => 'Groover', 'looking' => 'pitching to curators, blogs, radio, labels; credits back if no reply in 7 days', 'socials' => 'https://groover.co/', 'notes' => 'Promo agency / competitor · price: ~EUR 2 per contact; top curators 2-6 Grooviz', 'src' => 'Marketer list 28.12' ),
		array( 'type' => 'promo', 'name' => 'SubmitHub', 'looking' => 'pitching to blogs, playlists, channels; credit back if no reply', 'socials' => 'https://www.submithub.com/', 'notes' => 'Promo agency / competitor · price: premium ~USD 1/credit; 100 credits ~USD 80', 'src' => 'Marketer list 28.12' ),
		array( 'type' => 'promo', 'name' => 'Inflyte', 'looking' => 'promo delivery to DJs and radio with feedback reports', 'socials' => 'https://inflyte.com/', 'notes' => 'Promo agency / competitor · price: paid plans (check)', 'src' => 'Marketer list 28.12' ),
		array( 'type' => 'promo', 'name' => 'DropTrack', 'looking' => 'track promo to DJs', 'socials' => 'https://www.droptrack.com/', 'notes' => 'Promo agency / competitor · price: check', 'src' => 'Marketer list 28.12' ),
		array( 'type' => 'promo', 'name' => 'growyour.music', 'looking' => 'paid demo submission to labels + label directory', 'socials' => 'https://growyour.music/', 'notes' => 'Promo agency / competitor · price: paid', 'src' => 'Marketer list 28.12' ),
	);
	$n = 0;
	foreach ( $rows as $d ) {
		$d['status'] = 'new'; $d['hist'] = 'Added from the marketer list (' . $d['src'] . ')';
		$id = ss_crm_merge( $d, 'seed1:' . $d['type'] . ':' . $d['name'], 'Import' );
		if ( $id ) { ss_crm_set( $id, 'reply_by', '' ); $n++; }
	}
	update_option( 'ss_crm_seed1', gmdate( 'Y-m-d H:i' ) . ' (' . $n . ' rows)', false );
}, 30 );
