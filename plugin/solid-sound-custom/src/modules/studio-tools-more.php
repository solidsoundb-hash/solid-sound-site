<?php
/**
 * Solid Studio Tools — sections «Mixing & mastering», «DJ tools», «Producers & arrangers» (01.01.2027, owner via «Задачи»).
 * Our own calculators and texts: reverb and compressor times by tempo, dB / voltage converter, mic & sub delay alignment,
 * frequency ↔ note, pitch % ↔ BPM ↔ key, DJ set planner, arrangement timer, time-stretch, scale & chord reference (no MIDI generator).
 * Plain JS in the browser, no server requests. Used by studio-tools.php: ss_tools_b_list / _faq / _ico / _body / _js.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function ss_tools_b_list() {
	return array(
		'reverb-time-calculator' => array( 'Reverb pre-delay & decay by tempo', 'Reverb settings that end right on the grid: pre-delay and decay for hall, room, plate and tight ambience at your BPM.', 'Reverb Pre-delay & Decay Calculator by BPM | Solid Studio Tools', 'Calculate reverb pre-delay and decay time in ms from your track tempo, so the tail ends on the beat — hall, plate, room and short ambience settings. Free, in your browser.', 'mixing' ),
		'compressor-timing-calculator' => array( 'Compressor attack & release by tempo', 'Release times that breathe with the groove, sidechain pumping that lands on the beat, and attack starting points for every source.', 'Compressor Attack & Release Calculator by BPM | Solid Studio Tools', 'Tempo-synced compressor release times in ms, sidechain pump timing and attack starting points for kick, snare, vocals, bass, drum bus and mix bus.', 'mixing' ),
		'db-converter' => array( 'dB, dBu, dBV & volts converter', 'Convert dBFS ↔ dBu ↔ dBV ↔ volts with your interface calibration, see your headroom, and turn dB into gain ratios.', 'dB Converter — dBFS, dBu, dBV & Volts + Headroom | Solid Studio Tools', 'Convert between dBFS, dBu, dBV and volts RMS with EBU or SMPTE calibration, check headroom above +4 dBu, and convert dB to amplitude and power ratios.', 'mixing' ),
		'mic-delay-calculator' => array( 'Mic & sub delay alignment', 'Distance ↔ milliseconds ↔ samples: line up two mics, a DI and an amp, or a subwoofer — and see where the comb filter hits.', 'Mic Phase Alignment & Sub Delay Calculator — Distance to ms & Samples | Solid Studio Tools', 'Convert distance to delay in ms and samples (with temperature) to time-align microphones, DI and amp, or a subwoofer, and find comb-filter notch frequencies.', 'mixing' ),
		'frequency-to-note' => array( 'Frequency ↔ note converter', 'Turn Hz into a note with cents and back — and tune your kick and bass to the key of the track.', 'Frequency to Note Converter — Hz to Note, Cents & Kick Tuning | Solid Studio Tools', 'Convert any frequency to the nearest musical note with cents and MIDI number, notes to Hz (A4 = 440, 432, 442), and find the right kick and bass frequencies for your key.', 'mixing' ),
		'pitch-bpm-calculator' => array( 'Pitch % ↔ BPM ↔ key shift', 'How much to move the pitch fader to match two tracks — and which key a track lands in without key lock.', 'DJ Pitch Calculator — Pitch %, BPM & Key Shift Without Key Lock | Solid Studio Tools', 'Calculate the pitch fader percentage to beatmatch two tracks, the semitone shift without key lock, and the new Camelot key. Free tool for DJs.', 'dj' ),
		'dj-set-planner' => array( 'DJ set planner', 'Set length, tracks you need, a BPM path from warm-up to peak and an energy plan — with start times for every track.', 'DJ Set Planner — How Many Tracks, BPM Path & Energy Curve | Solid Studio Tools', 'Plan a DJ set: how many tracks for your set length, a BPM path from warm-up to peak, the energy curve and start time of every track. Free, in your browser.', 'dj' ),
		'arrangement-timer' => array( 'Arrangement timer', 'Bars ↔ time at your tempo, plus a track structure — intro, build, drop, break, outro — with the start time of every section.', 'Song Arrangement Calculator — Bars to Time & Track Structure | Solid Studio Tools', 'Convert bars to minutes at any BPM and plan your track structure: intro, build, drop, break and outro with start times and total length. House, techno, trance and pop presets.', 'producers' ),
		'time-stretch-calculator' => array( 'Time-stretch & tempo change', 'Change a loop, sample or track from one BPM to another: stretch ratio, new length, and the pitch shift if you resample.', 'Time Stretch Calculator — BPM Change, New Length & Pitch Shift | Solid Studio Tools', 'Calculate the time-stretch ratio between two tempos, the new length of a sample or track, and the pitch shift in semitones when you resample (varispeed).', 'producers' ),
		'scale-chord-reference' => array( 'Scale & chord reference', 'Notes of any scale, its chords with Roman numerals, the Camelot code and common progressions — on a keyboard.', 'Scale & Chord Finder — Notes, Chords, Camelot & Progressions | Solid Studio Tools', 'Pick a key and scale to see its notes on a keyboard, the diatonic triads and seventh chords, Roman numerals, Camelot code and common chord progressions.', 'producers' ),
	);
}
function ss_tools_b_faq() {
	return array(
		'reverb-time-calculator' => array( array( 'How do I time reverb to the tempo?', 'Pick a note length for the whole reverb (for example one bar for a big room), set a short pre-delay (1/64 or 1/32 note) and make the decay the note length minus the pre-delay. The tail then dies right before the next beat it belongs to.' ), array( 'What does pre-delay do?', 'It delays the start of the reverb so the dry sound — a vocal or snare — stays clear in front before the room follows. 10–40 ms is typical; longer feels like a bigger space.' ) ),
		'compressor-timing-calculator' => array( array( 'How fast should compressor release be?', 'Set it so the gain reduction recovers before the next hit — synced to the groove, often a 1/8 or 1/16 note. Too slow and the compressor never lets go; too fast and it distorts bass.' ), array( 'What attack keeps drums punchy?', 'A slower attack (about 10–30 ms) lets the transient through before the compressor grabs, so the kick and snare keep their snap.' ) ),
		'db-converter' => array( array( 'What is the difference between dBu and dBV?', 'Both measure voltage. 0 dBu = 0.775 V, 0 dBV = 1 V, so dBu is 2.2 dB higher for the same voltage. Pro gear is usually +4 dBu, consumer gear −10 dBV.' ), array( 'How does dBFS relate to dBu?', 'It depends on the converter calibration. With the EBU standard −18 dBFS = 0 dBu (0 dBFS = +18 dBu); with SMPTE −20 dBFS = +4 dBu (0 dBFS = +24 dBu).' ) ),
		'mic-delay-calculator' => array( array( 'How much delay per metre?', 'Sound travels about 343 m per second at 20 °C, so about 2.9 ms per metre — about 140 samples at 48 kHz.' ), array( 'Why do two mics sound thin together?', 'One arrives later than the other, and summed they cancel at a series of frequencies (a comb filter). Delay the closer mic by the distance difference, or flip polarity if that sounds fuller.' ) ),
		'frequency-to-note' => array( array( 'What note is 55 Hz?', 'A1 (with A4 = 440 Hz). 110 Hz is A2 and 220 Hz is A3 — each octave doubles the frequency.' ), array( 'Should I tune my kick to the key?', 'Often yes: a kick whose fundamental sits on the root or fifth of the key blends with the bass instead of clashing. Tune the tail, not the click.' ) ),
		'pitch-bpm-calculator' => array( array( 'How much pitch to go from 124 to 128 BPM?', '+3.23 %. Without key lock that also raises the key by about 0.55 semitones — usually fine; above about ±3 % (half a semitone) the key change starts to matter for harmonic mixing.' ), array( 'Does key lock change the sound?', 'Key lock (master tempo) keeps the key while changing tempo, with slight artefacts at big changes. Small changes sound clean.' ) ),
		'dj-set-planner' => array( array( 'How many tracks for a 1-hour set?', 'With long blends about 12–16 tracks (each plays 4–5 minutes); with quick mixing 20 or more. Bring 50–100 % more than you plan, so you can read the room.' ), array( 'How fast can I raise the BPM?', 'Step by 1–2 BPM per mix, or up to about 3 %, so the crowd does not feel a jump. Bigger changes work after a breakdown or with a deliberate switch.' ) ),
		'arrangement-timer' => array( array( 'How long is 16 bars at 128 BPM?', '16 bars of 4/4 = 64 beats = 30 seconds at 128 BPM. One bar is 60 ÷ BPM × 4 seconds.' ), array( 'How long should a club track intro be?', 'DJ-friendly tracks often have 16–32 bars of intro and outro with mostly drums, so DJs can blend them in and out.' ) ),
		'time-stretch-calculator' => array( array( 'How do I change a sample from 120 to 128 BPM?', 'Stretch it by 120 ÷ 128 = 93.75 % of its length. Resampling it instead (faster playback) also raises the pitch by about 1.12 semitones.' ), array( 'Time-stretch or resample?', 'Time-stretch keeps the pitch (use a good algorithm for full mixes); resampling is clean but shifts the pitch — often nice for drums and vintage character.' ) ),
		'scale-chord-reference' => array( array( 'What chords are in A minor?', 'Am, B°, C, Dm, Em, F and G (natural minor). Popular progressions are Am–F–C–G and Am–Dm–Em.' ), array( 'How do I find the Camelot code of a key?', 'Major keys are B codes, minor keys are A codes: C major = 8B, A minor = 8A. Modes share the code of their parent major key.' ) ),
	);
}
function ss_tools_b_ico() {
	return array(
		'reverb-time-calculator' => 'M3 12h3M8 8v8M12 5v14M16 8v8M20 11v2',
		'compressor-timing-calculator' => 'M3 18c4 0 5-12 9-12s5 8 9 8M3 21h18',
		'db-converter' => 'M4 7h6M7 4v6M14 17h6M4 20 20 4',
		'mic-delay-calculator' => 'M9 3h6v8a3 3 0 0 1-6 0zM12 14v4M8 21h8M18 7h3M18 11h3',
		'frequency-to-note' => 'M9 18a3 3 0 1 1-3-3h3V4l10-2v12M19 14a3 3 0 1 1-3-3h3',
		'pitch-bpm-calculator' => 'M12 3v18M8 7h8M7 12h10M8 17h8',
		'dj-set-planner' => 'M3 20 8 13l4 3 5-8 4 3M3 4v16h18',
		'arrangement-timer' => 'M3 6h5v4H3zM9 6h7v4H9zM17 6h4v4h-4zM3 14h18M7 14v6M13 14v6',
		'time-stretch-calculator' => 'M4 12h16M7 8l-4 4 4 4M17 8l4 4-4 4',
		'scale-chord-reference' => 'M3 4h18v16H3zM7.5 4v10M12 4v10M16.5 4v10M6 14h3M10.5 14h3M15 14h3',
	);
}
function ss_tools_b_keys() { /* Camelot options, shared by the DJ tools */
	$MIN = array( 'A♭m', 'E♭m', 'B♭m', 'Fm', 'Cm', 'Gm', 'Dm', 'Am', 'Em', 'Bm', 'F♯m', 'D♭m' ); $MAJ = array( 'B', 'F♯', 'D♭', 'A♭', 'E♭', 'B♭', 'F', 'C', 'G', 'D', 'A', 'E' );
	$o = '<option value="">— not needed —</option>'; for ( $i = 1; $i <= 12; $i++ ) { $o .= '<option value="' . $i . 'A">' . $i . 'A · ' . $MIN[ $i - 1 ] . '</option><option value="' . $i . 'B">' . $i . 'B · ' . $MAJ[ $i - 1 ] . '</option>'; }
	return $o;
}
function ss_tools_b_body( $k ) {
	$bpm = function ( $id, $v = '128' ) { return '<label class="f" style="flex:0 1 160px">Tempo, BPM<input type="number" id="' . $id . '" min="20" max="300" step="0.1" value="' . $v . '" inputmode="decimal"></label>'; };
	switch ( $k ) {
		case 'reverb-time-calculator':
			return '<div class="row">' . $bpm( 'rv-b' ) . '</div><div class="mt" id="rv-s"></div><div class="tw"><table><thead><tr><th>Style</th><th>Whole reverb</th><th>Pre-delay</th><th>Decay</th></tr></thead><tbody id="rv-t"></tbody></table></div>'
				. '<p class="hint">Decay = the time the tail takes to fade (the “decay” or “RT60” knob on most reverbs). It is the note length minus the pre-delay, so the whole reverb ends on the grid. Shorten it if the mix gets washy; a high-pass on the reverb (~200–400 Hz) keeps the low end clean.</p>';
		case 'compressor-timing-calculator':
			return '<div class="row">' . $bpm( 'cp-b' ) . '</div><div class="tw"><table><thead><tr><th>Release</th><th>ms</th><th>Good for</th></tr></thead><tbody id="cp-t"></tbody></table></div>'
				. '<h3>Attack — starting points</h3><div class="tw"><table class="wr"><thead><tr><th>Source</th><th>Attack</th><th>Release</th><th>Why</th></tr></thead><tbody id="cp-a"></tbody></table></div><p class="hint" id="cp-h"></p>';
		case 'db-converter':
			return '<div class="row"><label class="f">Value<input type="number" id="db-v" step="0.1" value="-18" inputmode="decimal"></label><label class="f">Unit<select id="db-u"><option value="dbfs" selected>dBFS</option><option value="dbu">dBu</option><option value="dbv">dBV</option><option value="v">volts RMS</option></select></label>'
				. '<label class="f">Calibration (0 dBFS =)<select id="db-c"><option value="18">+18 dBu (EBU R68)</option><option value="24">+24 dBu (SMPTE)</option><option value="22">+22 dBu</option><option value="20">+20 dBu</option></select></label></div><div class="mt" id="db-s"></div>'
				. '<h3>dB ↔ ratio</h3><div class="row"><label class="f">Gain, dB<input type="number" id="db-g" step="0.1" value="6" inputmode="decimal"></label><label class="f">Amplitude ratio (×)<input type="number" id="db-r" step="0.01" min="0" value="2" inputmode="decimal"></label></div><p class="hint" id="db-rr"></p>';
		case 'mic-delay-calculator':
			return '<div class="row"><label class="f">Distance<input type="number" id="md-d" min="0" step="0.1" value="30" inputmode="decimal"></label><label class="f">Unit<select id="md-u"><option value="0.01" selected>cm</option><option value="1">m</option><option value="0.0254">inches</option><option value="0.3048">feet</option></select></label>'
				. '<label class="f">Temperature, °C<input type="number" id="md-t" step="1" value="20" inputmode="decimal"></label><label class="f">Sample rate<select id="md-sr"><option value="44100">44.1 kHz</option><option value="48000" selected>48 kHz</option><option value="96000">96 kHz</option></select></label></div>'
				. '<div class="mt" id="md-s"></div><h3>Milliseconds → distance</h3><div class="row"><label class="f" style="flex:0 1 200px">Delay, ms<input type="number" id="md-ms" min="0" step="0.01" value="5" inputmode="decimal"></label></div><p class="hint" id="md-r"></p>'
				. '<ul class="ck"><li class="o">Two mics on one source: delay the closer mic by the difference in distance (or nudge the track in your DAW by the samples shown).</li><li class="o">Subwoofer: delay whichever is closer — sub or mains — by the difference in distance to the listening spot, then fine-tune by ear with polarity.</li></ul>';
		case 'frequency-to-note':
			$n = ''; foreach ( array( 'C', 'C♯', 'D', 'D♯', 'E', 'F', 'F♯', 'G', 'G♯', 'A', 'A♯', 'B' ) as $i => $x ) $n .= '<option value="' . $i . '"' . ( 9 === $i ? ' selected' : '' ) . '>' . $x . '</option>';
			return '<div class="row"><label class="f" style="flex:0 1 170px">Tuning, A4 =<select id="fn-a"><option>440</option><option>432</option><option>442</option><option>443</option></select></label><label class="f">Frequency, Hz<input type="number" id="fn-f" min="8" max="20000" step="0.01" value="55" inputmode="decimal"></label></div><div class="mt" id="fn-s"></div>'
				. '<h3>Note → Hz and kick / bass tuning</h3><div class="row"><label class="f">Key / root note<select id="fn-n">' . $n . '</select></label></div><div class="tw"><table><thead><tr><th>Octave</th><th>Root</th><th>Fifth</th><th>Where</th></tr></thead><tbody id="fn-t"></tbody></table></div>'
				. '<p class="hint">Kick fundamentals usually sit around 40–70 Hz: pick the root or the fifth in octave 1 and tune the kick tail there. Check the bass with a spectrum analyser — its lowest note should not fight the kick.</p>';
		case 'pitch-bpm-calculator':
			return '<div class="row"><label class="f">Track BPM<input type="number" id="pb-o" min="20" max="300" step="0.01" value="124" inputmode="decimal"></label><label class="f">Target BPM<input type="number" id="pb-t" min="20" max="300" step="0.01" value="128" inputmode="decimal"></label><label class="f">Track key (optional)<select id="pb-k">' . ss_tools_b_keys() . '</select></label></div>'
				. '<div class="mt" id="pb-s"></div><ul class="ck" id="pb-x"></ul><h3>Pitch fader → BPM</h3><div class="row"><label class="f" style="flex:0 1 200px">Pitch fader, %<input type="number" id="pb-p" step="0.01" value="3" inputmode="decimal"></label></div><p class="hint" id="pb-r"></p>';
		case 'dj-set-planner':
			return '<div class="row"><label class="f">Set length, minutes<input type="number" id="ds-l" min="10" max="720" step="5" value="90" inputmode="numeric"></label><label class="f">Each track plays, minutes<input type="number" id="ds-a" min="1" max="15" step="0.5" value="4.5" inputmode="decimal"></label><label class="f">Shape<select id="ds-sh"><option value="1">Steady build (warm-up)</option><option value="0.75" selected>Build, peak at ¾, land</option><option value="0.5">Peak in the middle</option></select></label></div>'
				. '<div class="row"><label class="f">Start BPM<input type="number" id="ds-b0" min="60" max="200" step="0.5" value="122" inputmode="decimal"></label><label class="f">Peak BPM<input type="number" id="ds-b1" min="60" max="200" step="0.5" value="130" inputmode="decimal"></label><label class="f">End BPM<input type="number" id="ds-b2" min="60" max="200" step="0.5" value="126" inputmode="decimal"></label></div>'
				. '<div class="mt" id="ds-s"></div><svg class="ch" id="ds-c" viewBox="0 0 640 150" role="img" aria-label="BPM and energy over the set"></svg><div class="tw"><table><thead><tr><th>#</th><th>Starts</th><th>BPM</th><th>Energy</th></tr></thead><tbody id="ds-t"></tbody></table></div>'
				. '<p class="hint">Bring 50–100 % more tracks than planned and read the room — the plan is a map, not a script. Check keys with the Camelot wheel.</p>';
		case 'arrangement-timer':
			return '<div class="row">' . $bpm( 'ar-b' ) . '<label class="f" style="flex:0 1 150px">Beats per bar<select id="ar-m"><option>3</option><option selected>4</option><option>5</option><option>6</option><option>7</option></select></label><label class="f">Preset<select id="ar-p"><option value="club">Club (house / techno, DJ-friendly)</option><option value="trance">Trance / progressive</option><option value="pop">Pop / radio song</option><option value="dnb">Drum & bass</option></select></label></div>'
				. '<div class="mt" id="ar-s"></div><svg class="ch" id="ar-c" viewBox="0 0 640 56" role="img" aria-label="Track structure"></svg><div class="tw"><table><thead><tr><th>Section</th><th>Bars</th><th>Starts</th><th>Length</th><th></th></tr></thead><tbody id="ar-t"></tbody></table></div>'
				. '<div class="row" style="margin-top:10px"><button type="button" class="btn gh" id="ar-add" style="flex:0 0 auto">+ Add section</button></div><h3>Quick convert</h3><div class="row"><label class="f">Bars<input type="number" id="ar-q" min="0" step="1" value="16" inputmode="numeric"></label><label class="f">Seconds<input type="number" id="ar-qs" min="0" step="0.1" value="30" inputmode="decimal"></label></div><p class="hint" id="ar-qr"></p>';
		case 'time-stretch-calculator':
			return '<div class="row"><label class="f">Original BPM<input type="number" id="ts-o" min="20" max="300" step="0.01" value="120" inputmode="decimal"></label><label class="f">New BPM<input type="number" id="ts-n" min="20" max="300" step="0.01" value="128" inputmode="decimal"></label><label class="f">Length — minutes<input type="number" id="ts-m" min="0" step="1" value="0" inputmode="numeric"></label><label class="f">seconds<input type="number" id="ts-s" min="0" step="0.01" value="8" inputmode="decimal"></label></div>'
				. '<div class="mt" id="ts-r"></div><ul class="ck"><li class="o">Time-stretch (warp) keeps the pitch: in Ableton use Beats for drums, Complex / Complex Pro for full mixes and vocals.</li><li class="o">Resample (Re-Pitch, varispeed, turntable speed) keeps the sound clean but moves the pitch by the semitones shown.</li><li class="o">Over about ±10 % the artefacts of stretching become audible — consider resampling or re-recording.</li></ul>';
		case 'scale-chord-reference':
			$r = ''; foreach ( array( 'C', 'C♯ / D♭', 'D', 'D♯ / E♭', 'E', 'F', 'F♯ / G♭', 'G', 'G♯ / A♭', 'A', 'A♯ / B♭', 'B' ) as $i => $x ) $r .= '<option value="' . $i . '"' . ( 9 === $i ? ' selected' : '' ) . '>' . $x . '</option>';
			return '<div class="row"><label class="f">Root<select id="sc-r">' . $r . '</select></label><label class="f">Scale<select id="sc-s"><option value="aeo" selected>Natural minor (Aeolian)</option><option value="ion">Major (Ionian)</option><option value="hmin">Harmonic minor</option><option value="mmin">Melodic minor</option><option value="dor">Dorian</option><option value="phr">Phrygian</option><option value="lyd">Lydian</option><option value="mix">Mixolydian</option><option value="loc">Locrian</option><option value="pmin">Minor pentatonic</option><option value="pmaj">Major pentatonic</option><option value="blu">Blues</option></select></label></div>'
				. '<div class="mt" id="sc-m"></div><svg class="ch" id="sc-k" viewBox="0 0 640 130" role="img" aria-label="Keyboard with the scale notes"></svg><div id="sc-c"></div>';
	}
	return '';
}
function ss_tools_b_js() {
	$J = array();
	$J['reverb-time-calculator'] = <<<'JS'
(function(){if(!$('rv-b'))return;function ms(x){return x>=1000?(x/1000).toFixed(2)+' s':Math.round(x)+' ms'}
function draw(){var b=num('rv-b');if(!(b>0))return;var q=60000/b,R=[['Hall / long tail','2 bars',8,'1/16',.25],['Large room / plate','1 bar',4,'1/32',.125],['Small room','1/2 note',2,'1/64',.0625],['Tight ambience','1/4 note',1,'1/128',.03125]];
$('rv-s').innerHTML='<div><small>1 beat</small><b>'+ms(q)+'</b></div><div><small>1 bar</small><b>'+ms(q*4)+'</b></div><div><small>1/64 note</small><b>'+ms(q/16)+'</b></div><div><small>1/32 note</small><b>'+ms(q/8)+'</b></div>';
$('rv-t').innerHTML=R.map(function(r){var t=q*r[2],p=q*r[4];return'<tr><td><b>'+r[0]+'</b></td><td>'+r[1]+' · '+ms(t)+'</td><td>'+ms(p)+' ('+r[3]+')</td><td><b>'+ms(t-p)+'</b></td></tr>'}).join('')}
on(['rv-b'],draw)})();
JS;
	$J['compressor-timing-calculator'] = <<<'JS'
(function(){if(!$('cp-b'))return;function ms(x){return x>=100?Math.round(x)+' ms':(Math.round(x*10)/10)+' ms'}
var U=[['1/4 note',1,'Slow bus glue that breathes once per beat'],['1/8 note',.5,'Sidechain pumping, drum bus'],['1/16 note',.25,'Punchy drums, fast groove'],['1/32 note',.125,'Fast levelling — vocals, percussion']];
var A=[['Kick / snare','10–30 ms','1/16 note','Let the transient through, keep the snap'],['Drum bus glue','10–30 ms','1/8 note or auto','Glue without killing the punch'],['Vocals','3–10 ms','40–120 ms','Catch peaks, keep it natural'],['Bass','5–20 ms','1/16 note','Even level; too fast a release distorts lows'],['Mix bus','10–30 ms','100–300 ms or auto','1–2 dB of gain reduction, no more'],['Sidechain duck (kick → bass / pads)','0.1–1 ms','1/8 note','Duck instantly, recover before the next kick']];
function draw(){var b=num('cp-b');if(!(b>0))return;var q=60000/b;$('cp-t').innerHTML=U.map(function(u){return'<tr><td><b>'+u[0]+'</b></td><td>'+ms(q*u[1])+'</td><td>'+u[2]+'</td></tr>'}).join('');
$('cp-a').innerHTML=A.map(function(a){return'<tr><td><b>'+a[0]+'</b></td><td>'+a[1]+'</td><td>'+a[2].replace(/1\/(\d+) note/,function(m,n){return m+' ('+ms(q*4/+n)+')'})+'</td><td>'+a[3]+'</td></tr>'}).join('');
$('cp-h').textContent='Rule of thumb: the gain-reduction meter should return to zero just before the next hit. At '+b+' BPM a 1/8-note release is '+ms(q/2)+'.'}
on(['cp-b'],draw)})();
JS;
	$J['db-converter'] = <<<'JS'
(function(){if(!$('db-v'))return;var f=function(v,d){return isFinite(v)?v.toFixed(d===undefined?2:d):'—'};
function draw(){var v=num('db-v'),u=$('db-u').value,cal=+$('db-c').value;if(isNaN(v))return;var V;if(u==='dbu')V=.7746*Math.pow(10,v/20);else if(u==='dbv')V=Math.pow(10,v/20);else if(u==='v')V=v;else V=.7746*Math.pow(10,(v+cal)/20);
var du=20*Math.log10(V/.7746),dv=20*Math.log10(V),dfs=du-cal;
$('db-s').innerHTML='<div><small>dBFS</small><b>'+f(dfs,1)+'</b></div><div><small>dBu</small><b>'+f(du,1)+'</b></div><div><small>dBV</small><b>'+f(dv,1)+'</b></div><div><small>Volts RMS</small><b>'+(V>=1?f(V,2):f(V*1000,1)+' m')+'</b>V</div><div><small>Volts peak</small><b>'+(V*1.4142>=1?f(V*1.4142,2):f(V*1414.2,1)+' m')+'</b>V</div><div><small>Headroom above +4 dBu</small><b>'+f(cal-4,0)+'</b> dB</div>'+(dfs>0?'<div><small>Warning</small><b style="font-size:14px;color:#FCA5A5">Above 0 dBFS — the converter clips</b></div>':'')}
function rg(){var g=num('db-g');if(isNaN(g))return;$('db-r').value=Math.pow(10,g/20).toFixed(3);rr()}function ra(){var r=num('db-r');if(!(r>0))return;$('db-g').value=(20*Math.log10(r)).toFixed(2);rr()}
function rr(){var g=num('db-g');$('db-rr').innerHTML=g+' dB = <b>×'+Math.pow(10,g/20).toFixed(3)+'</b> in amplitude (voltage) and <b>×'+Math.pow(10,g/10).toFixed(3)+'</b> in power. +6 dB ≈ double amplitude; +10 dB ≈ twice as loud to the ear.'}
on(['db-v','db-u','db-c'],draw);$('db-g').addEventListener('input',rg);$('db-r').addEventListener('input',ra);rr()})();
JS;
	$J['mic-delay-calculator'] = <<<'JS'
(function(){if(!$('md-d'))return;function c(){var t=num('md-t');return 331.3+.606*(isNaN(t)?20:t)}
function hz(x){return x>=1000?(x/1000).toFixed(2)+' kHz':Math.round(x)+' Hz'}
function draw(){var d=num('md-d')*+$('md-u').value,sr=+$('md-sr').value,s=c();if(!(d>=0))return;var t=d/s;
$('md-s').innerHTML='<div><small>Delay</small><b>'+(t*1000).toFixed(2)+'</b> ms</div><div><small>Samples @ '+(sr/1000)+' kHz</small><b>'+Math.round(t*sr)+'</b></div><div><small>First comb notch</small><b>'+(t>0?hz(1/(2*t)):'—')+'</b></div><div><small>Then every</small><b>'+(t>0?hz(1/t):'—')+'</b></div><div><small>Speed of sound</small><b>'+s.toFixed(1)+'</b> m/s</div>';
var m=num('md-ms');if(m>=0){var dd=s*m/1000;$('md-r').innerHTML=m+' ms = <b>'+(dd*100).toFixed(1)+' cm</b> ('+(dd/.3048).toFixed(2)+' ft) = '+Math.round(m/1000*sr)+' samples'}}
on(['md-d','md-u','md-t','md-sr','md-ms'],draw)})();
JS;
	$J['frequency-to-note'] = <<<'JS'
(function(){if(!$('fn-f'))return;var N=['C','C♯','D','D♯','E','F','F♯','G','G♯','A','A♯','B'];
function draw(){var A=+$('fn-a').value,f=num('fn-f');if(f>0){var x=12*Math.log2(f/A)+69,m=Math.round(x),ct=Math.round((x-m)*100),nf=A*Math.pow(2,(m-69)/12);
$('fn-s').innerHTML='<div><small>Nearest note</small><b>'+N[(m%12+12)%12]+(Math.floor(m/12)-1)+'</b></div><div><small>Off by</small><b>'+(ct>0?'+':'')+ct+'</b> cents</div><div><small>Exact note frequency</small><b>'+nf.toFixed(2)+'</b> Hz</div><div><small>MIDI note</small><b>'+m+'</b></div><div><small>Wavelength</small><b>'+(C/f).toFixed(2)+'</b> m</div>'}
var r=+$('fn-n').value,W=['Sub / kick fundamental','Kick & bass body','Bass notes','Low mids'];$('fn-t').innerHTML=[0,1,2,3].map(function(o){var mr=12*(o+1)+r,fr=A*Math.pow(2,(mr-69)/12),ff=fr*Math.pow(2,7/12);return'<tr><td><b>'+o+'</b></td><td>'+N[r]+o+' · '+fr.toFixed(1)+' Hz</td><td>'+N[(r+7)%12]+(r+7>11?o+1:o)+' · '+ff.toFixed(1)+' Hz</td><td>'+W[o]+'</td></tr>'}).join('')}
on(['fn-a','fn-f','fn-n'],draw)})();
JS;
	$J['pitch-bpm-calculator'] = <<<'JS'
(function(){if(!$('pb-o'))return;var MIN=['A♭m','E♭m','B♭m','Fm','Cm','Gm','Dm','Am','Em','Bm','F♯m','D♭m'],MAJ=['B','F♯','D♭','A♭','E♭','B♭','F','C','G','D','A','E'];
function shift(c,s){var n=+c.slice(0,-1),l=c.slice(-1),m=((n-1+7*s)%12+12)%12+1;return m+l}function nm(c){var n=+c.slice(0,-1);return(c.slice(-1)==='A'?MIN:MAJ)[n-1]}
function draw(){var o=num('pb-o'),t=num('pb-t'),k=$('pb-k').value;if(!(o>0&&t>0))return;var p=(t/o-1)*100,s=12*Math.log2(t/o),r=Math.round(s),x=[];
$('pb-s').innerHTML='<div><small>Pitch fader</small><b>'+(p>0?'+':'')+p.toFixed(2)+'</b> %</div><div><small>Key shift without key lock</small><b>'+(s>0?'+':'')+s.toFixed(2)+'</b> semitones</div><div><small>In cents</small><b>'+Math.round(s*100)+'</b></div>'+(k?'<div><small>Key after (no key lock)</small><b>'+(Math.abs(s-r)>.3?'between keys':shift(k,r)+' · '+nm(shift(k,r)))+'</b></div>':'');
if(Math.abs(p)>8)x.push('<li class="n">More than ±8 % — beyond the default range of most turntables and CDJs; switch the range to ±16 % or use key lock.</li>');
if(Math.abs(s)>=.3&&Math.abs(s)<.7)x.push('<li class="o">About half a semitone off — without key lock the two tracks will sound slightly out of tune together. Turn key lock on.</li>');else if(Math.abs(s)<.3)x.push('<li class="y">Under ~0.3 semitones — the key change is barely audible; key lock is optional.</li>');else if(k)x.push('<li class="o">Without key lock the track moves to '+shift(k,r)+' ('+nm(shift(k,r))+') on the Camelot wheel — check it against the next track.</li>');
$('pb-x').innerHTML=x.join('');var pp=num('pb-p');if(!isNaN(pp))$('pb-r').innerHTML='At '+(pp>0?'+':'')+pp+' % a '+o+' BPM track plays at <b>'+(o*(1+pp/100)).toFixed(2)+' BPM</b>.'}
on(['pb-o','pb-t','pb-k','pb-p'],draw)})();
JS;
	$J['dj-set-planner'] = <<<'JS'
(function(){if(!$('ds-l'))return;function tm(m){var h=Math.floor(m/60),mm=Math.floor(m%60),ss=Math.round((m*60)%60);if(ss===60){ss=0;mm++}return(h?h+':'+(mm<10?'0':''):'')+mm+':'+(ss<10?'0':'')+ss}
function draw(){var L=num('ds-l'),a=num('ds-a'),pk=+$('ds-sh').value,b0=num('ds-b0'),b1=num('ds-b1'),b2=num('ds-b2');if(!(L>0&&a>0&&b0>0&&b1>0&&b2>0))return;var n=Math.max(2,Math.round(L/a)),R=[],lo=Math.min(b0,b2,b1),hi=Math.max(b0,b1,b2),mx=0;
for(var i=0;i<n;i++){var x=i/(n-1),b=x<=pk?b0+(b1-b0)*(pk?x/pk:1):b1+(b2-b1)*((x-pk)/(1-pk));b=Math.round(b*2)/2;var e=hi>lo?3+Math.round(7*(b-lo)/(hi-lo)):5;R.push([i+1,tm(i*L/n),b,e]);if(i)mx=Math.max(mx,Math.abs(b-R[i-1][2]))}
$('ds-s').innerHTML='<div><small>Tracks to play</small><b>'+n+'</b></div><div><small>Bring at least</small><b>'+Math.ceil(n*1.5)+'</b></div><div><small>Biggest BPM step</small><b>'+mx.toFixed(1)+'</b> BPM</div><div><small>BPM range</small><b style="font-size:16px">'+lo+'–'+hi+'</b></div>';
$('ds-t').innerHTML=R.map(function(r){return'<tr><td><b>'+r[0]+'</b></td><td>'+r[1]+'</td><td>'+r[2]+'</td><td><span style="display:inline-block;height:8px;border-radius:4px;background:#F59E0B;width:'+(r[3]*9)+'px;vertical-align:1px"></span> '+r[3]+'</td></tr>'}).join('');
var X=function(i){return 30+i/(n-1)*590},Y=function(b){return 125-(hi>lo?(b-lo)/(hi-lo):.5)*100},h='<text x="30" y="144">start</text><text x="620" y="144" text-anchor="end">'+tm(L)+'</text><text x="4" y="'+(Y(hi)+4)+'">'+hi+'</text><text x="4" y="'+(Y(lo)+4)+'">'+lo+'</text>';
h+='<polyline fill="none" stroke="#F59E0B" stroke-width="3" points="'+R.map(function(r,i){return X(i)+','+Y(r[2])}).join(' ')+'"/>';$('ds-c').innerHTML=h}
on(['ds-l','ds-a','ds-sh','ds-b0','ds-b1','ds-b2'],draw)})();
JS;
	$J['arrangement-timer'] = <<<'JS'
(function(){if(!$('ar-b'))return;var P={club:[['Intro',32],['Build',16],['Drop',32],['Break',16],['Build',8],['Drop',32],['Outro',32]],trance:[['Intro',32],['Build',16],['Drop 1',16],['Breakdown',32],['Build',16],['Drop 2',32],['Outro',32]],pop:[['Intro',4],['Verse',16],['Pre-chorus',8],['Chorus',8],['Verse',16],['Pre-chorus',8],['Chorus',8],['Bridge',8],['Chorus',16],['Outro',4]],dnb:[['Intro',32],['Build',16],['Drop',32],['Break',32],['Build',16],['Drop',32],['Outro',32]]},S=P.club.map(function(x){return x.slice()});
var CL={Intro:'#64748B',Outro:'#64748B',Build:'#60A5FA',Drop:'#F59E0B',Chorus:'#F59E0B',Break:'#A78BFA',Breakdown:'#A78BFA',Bridge:'#A78BFA'};function col(n){for(var k in CL)if(n.indexOf(k)===0)return CL[k];return'#94A3B8'}
function tm(s){var m=Math.floor(s/60),x=s-m*60;return m+':'+(x<10?'0':'')+x.toFixed(1).replace(/\.0$/,'')}
function esc(s){return String(s).replace(/[&<>"]/g,function(c){return{'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]})}
function rows(){$('ar-t').innerHTML=S.map(function(s,i){return'<tr><td><input type="text" data-i="'+i+'" data-f="0" value="'+esc(s[0])+'" style="height:36px!important;font-size:14px;min-width:110px"></td><td><input type="number" min="0" step="1" data-i="'+i+'" data-f="1" value="'+s[1]+'" inputmode="numeric" style="height:36px!important;font-size:14px;width:80px"></td><td class="st"></td><td class="ln"></td><td><button type="button" class="btn gh" data-x="'+i+'" aria-label="Remove" style="min-height:32px;padding:0 10px">×</button></td></tr>'}).join('');draw()}
function draw(){var b=num('ar-b'),m=+$('ar-m').value;if(!(b>0))return;var bar=60/b*m,t=0,tot=S.reduce(function(a,s){return a+(+s[1]||0)},0),h='',x=10,tr=$('ar-t').children;
S.forEach(function(s,i){var n=+s[1]||0;if(tr[i]){tr[i].querySelector('.st').textContent=tm(t);tr[i].querySelector('.ln').textContent=tm(n*bar)}var w=tot?n/tot*620:0;if(w>0)h+='<rect x="'+x+'" y="8" width="'+Math.max(w-2,1)+'" height="40" rx="5" fill="'+col(s[0])+'"><ti'+'tle>'+esc(s[0])+'</ti'+'tle></rect>'+(w>46?'<text x="'+(x+6)+'" y="32" style="fill:#0B1220;font-weight:700">'+esc(s[0]).slice(0,10)+'</text>':'');x+=w;t+=n*bar});
$('ar-c').innerHTML=h;$('ar-s').innerHTML='<div><small>Total length</small><b>'+tm(tot*bar)+'</b></div><div><small>Bars</small><b>'+tot+'</b></div><div><small>1 bar</small><b>'+bar.toFixed(2)+'</b> s</div><div><small>8 bars</small><b>'+tm(8*bar)+'</b></div>';
var q=num('ar-q'),qs=num('ar-qs');$('ar-qr').innerHTML=(q>=0?q+' bars = <b>'+tm(q*bar)+'</b>':'')+(qs>=0?' · '+qs+' s = <b>'+(qs/bar).toFixed(2)+' bars</b>':'')}
$('ar-t').addEventListener('input',function(e){var i=e.target.dataset.i;if(i===undefined)return;S[+i][+e.target.dataset.f]=e.target.dataset.f==='1'?+e.target.value:e.target.value;draw()});
$('ar-t').addEventListener('click',function(e){var x=e.target.dataset&&e.target.dataset.x;if(x===undefined)return;S.splice(+x,1);rows()});
$('ar-add').onclick=function(){S.push(['Section',8]);rows()};$('ar-p').onchange=function(){S=P[this.value].map(function(x){return x.slice()});if(this.value==='trance')$('ar-b').value=138;else if(this.value==='pop')$('ar-b').value=110;else if(this.value==='dnb')$('ar-b').value=174;else $('ar-b').value=126;rows()};
on(['ar-b','ar-m','ar-q','ar-qs'],draw);rows()})();
JS;
	$J['time-stretch-calculator'] = <<<'JS'
(function(){if(!$('ts-o'))return;function tm(s){var m=Math.floor(s/60),x=s-m*60;return(m?m+' min ':'')+x.toFixed(2)+' s'}
function draw(){var o=num('ts-o'),n=num('ts-n'),L=(num('ts-m')||0)*60+(num('ts-s')||0);if(!(o>0&&n>0))return;var r=o/n,st=12*Math.log2(n/o);
$('ts-r').innerHTML='<div><small>New length</small><b>'+(L?tm(L*r):'—')+'</b></div><div><small>Stretch to</small><b>'+(r*100).toFixed(2)+'</b> % of the length</div><div><small>Speed change</small><b>'+(n>o?'+':'')+((n/o-1)*100).toFixed(2)+'</b> %</div><div><small>Pitch if resampled</small><b>'+(st>0?'+':'')+st.toFixed(2)+'</b> st</div>'+(L?'<div><small>Original length</small><b>'+tm(L)+'</b></div><div><small>Bars at new tempo (4/4)</small><b>'+(L*r/(240/n)).toFixed(2)+'</b></div>':'')}
on(['ts-o','ts-n','ts-m','ts-s'],draw)})();
JS;
	$J['scale-chord-reference'] = <<<'JS'
(function(){if(!$('sc-r'))return;var LT=['C','D','E','F','G','A','B'],LP=[0,2,4,5,7,9,11],SH=['C','D♭','D','E♭','E','F','F♯','G','A♭','A','B♭','B'],SM=['C','C♯','D','E♭','E','F','F♯','G','G♯','A','B♭','B'],AC={0:'',1:'♯',2:'𝄪',11:'♭',10:'𝄫'},SHP=['C','C♯','D','D♯','E','F','F♯','G','G♯','A','A♯','B'],FLT=['C','D♭','D','E♭','E','F','G♭','G','A♭','A','B♭','B'];
var S={ion:['Major',[0,2,4,5,7,9,11],0,1],dor:['Dorian',[0,2,3,5,7,9,10],2,0],phr:['Phrygian',[0,1,3,5,7,8,10],4,0],lyd:['Lydian',[0,2,4,6,7,9,11],5,1],mix:['Mixolydian',[0,2,4,5,7,9,10],7,1],aeo:['Natural minor',[0,2,3,5,7,8,10],9,0],loc:['Locrian',[0,1,3,5,6,8,10],11,0],hmin:['Harmonic minor',[0,2,3,5,7,8,11],-1,0],mmin:['Melodic minor',[0,2,3,5,7,9,11],-1,0],pmin:['Minor pentatonic',[0,3,5,7,10],-1,0,[0,2,3,4,6]],pmaj:['Major pentatonic',[0,2,4,7,9],-1,1,[0,1,2,4,5]],blu:['Blues',[0,3,5,6,7,10],-1,0,[0,2,3,4,4,6]]};
function cam(pc,maj){var n=((pc+(maj?0:3))*7%12+7)%12+1;return n+(maj?'B':'A')}
function draw(){var r=+$('sc-r').value,k=$('sc-s').value,s=S[k],iv=s[1],maj=s[3],rn=(maj?SH:SM)[r],rl=LT.indexOf(rn[0]),dg=s[4]||[0,1,2,3,4,5,6];
var nm=iv.map(function(v,i){var L=(rl+dg[i])%7,pc=(r+v)%12,d=((pc-LP[L])%12+12)%12;return LT[L]+(AC[d]!==undefined?AC[d]:'?')}),pcs=iv.map(function(v){return(r+v)%12});
var cc='';if(k==='ion')cc=cam(r,1);else if(k==='aeo')cc=cam(r,0);else if(s[2]>=0)cc=cam((r-s[2]+12)%12,1)+' (parent major)';else cc=cam(r,maj)+' (closest '+(maj?'major':'minor')+')';
$('sc-m').innerHTML='<div><small>Notes</small><b style="font-size:17px">'+nm.join(' ')+'</b></div><div><small>Camelot</small><b style="font-size:17px">'+cc+'</b></div><div><small>Relative key</small><b style="font-size:17px">'+(k==='ion'?([7,2,9,4,11,6].indexOf(r)>=0?SHP:SM)[(r+9)%12]+' minor':k==='aeo'?([2,7,0,5,10,3].indexOf(r)>=0?FLT:SH)[(r+3)%12]+' major':'—')+'</b></div><div><small>Formula (semitones)</small><b style="font-size:15px">'+iv.join(' ')+'</b></div>';
var W=[0,2,4,5,7,9,11],B=[[1,1],[3,2],[6,4],[8,5],[10,6]],h='',ww=640/14;for(var o=0;o<2;o++){W.forEach(function(p,i){var x=(o*7+i)*ww,on=pcs.indexOf(p)>=0,rt=p===r;h+='<rect x="'+(x+1)+'" y="4" width="'+(ww-2)+'" height="120" rx="4" fill="'+(rt?'#F59E0B':on?'#FCD34D':'#E2E8F0')+'"/>';if(on)h+='<text x="'+(x+ww/2)+'" y="114" text-anchor="middle" style="fill:#0B1220;font-weight:700">'+nm[pcs.indexOf(p)]+'</text>'});
B.forEach(function(b){var p=b[0],x=(o*7+b[1])*ww-ww*.3,on=pcs.indexOf(p)>=0,rt=p===r;h+='<rect x="'+x+'" y="4" width="'+(ww*.6)+'" height="74" rx="3" fill="'+(rt?'#F59E0B':on?'#D97706':'#1E293B')+'"/>';if(on)h+='<text x="'+(x+ww*.3)+'" y="70" text-anchor="middle" style="fill:#fff;font-weight:700;font-size:14px">'+nm[pcs.indexOf(p)]+'</text>'})}$('sc-k').innerHTML=h;
var out='';if(iv.length===7){var RM=['I','II','III','IV','V','VI','VII'],tri=[],T='<h3>Chords in '+rn+' '+s[0].toLowerCase()+'</h3><div class="tw"><table><thead><tr><th></th><th>Triad</th><th>Seventh chord</th></tr></thead><tbody>';
for(var i=0;i<7;i++){var a=iv[i],t3=(iv[(i+2)%7]-a+12)%12,t5=(iv[(i+4)%7]-a+12)%12,t7=(iv[(i+6)%7]-a+12)%12,q=t3===4&&t5===7?'':t3===3&&t5===7?'m':t3===3&&t5===6?'°':t3===4&&t5===8?'+':'?',R=q===''||q==='+'?RM[i]:RM[i].toLowerCase(),sv;
 if(q==='')sv=t7===11?'maj7':'7';else if(q==='m')sv=t7===10?'m7':'m(maj7)';else if(q==='°')sv=t7===10?'m7♭5':'°7';else sv='+maj7';tri.push(nm[i]+q);T+='<tr><td><b>'+R+(q==='°'?'°':q==='+'?'+':'')+'</b></td><td>'+nm[i]+q+'</td><td>'+nm[i]+sv+'</td></tr>'}
out=T+'</tbody></table></div>';var PR=maj||k==='lyd'||k==='mix'?[[0,4,5,3],[0,5,3,4],[1,4,0],[0,3,4,3]]:[[0,5,2,6],[0,3,4],[0,6,5,6],[0,5,3,4]];
if(k==='ion'||k==='aeo')out+='<h3>Common progressions</h3><ul class="ck">'+PR.map(function(p){return'<li class="o">'+p.map(function(d){return tri[d]}).join(' – ')+'</li>'}).join('')+'</ul>'}else out='<p class="hint">Pentatonic and blues scales are for melodies and solos: play them over the chords of the '+(maj?'major':'minor')+' key with the same root.</p>';
$('sc-c').innerHTML=out}
on(['sc-r','sc-s'],draw)})();
JS;
	return $J;
}
