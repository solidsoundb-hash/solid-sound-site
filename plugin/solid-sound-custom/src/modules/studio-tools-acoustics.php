<?php
/**
 * Solid Studio Tools — section «Studio acoustics» (01.01.2027, owner via «Задачи»). Our own calculators and texts; formulas from open
 * physics and standards: room modes (Rayleigh), Schroeder frequency, EBU Tech 3276 / ITU-R BS.1116 room-ratio rule, Bonello criterion,
 * Sabine / Eyring reverb time, membrane absorber f0 = 600/√(m·d) (500 with wool), Helmholtz resonator, quadratic-residue diffuser,
 * equilateral triangle + 38 % rule + mirror-image first reflections. Plain JS in the browser, no server requests.
 * Used by studio-tools.php: ss_tools_a_list / _faq / _ico / _body / _js.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function ss_tools_a_list() {
	return array(
		'room-ratio-calculator' => array( 'Room ratio check', 'Type your room size and see if its proportions are good for listening — with the EBU rule, the Bonello test and classic “golden” ratios.', 'Room Ratio Calculator — Are Your Studio Dimensions Good? | Solid Studio Tools', 'Check your studio or listening room proportions: EBU / ITU room-ratio rule, Bonello criterion, near-multiple dimensions and the closest classic ratio (Bolt, Louden, Sepmeyer). Free.', 'acoustics' ),
		'room-modes-calculator' => array( 'Room modes calculator', 'Find the bass frequencies your room boosts or swallows — axial, tangential and oblique modes, the notes they hit and the Schroeder frequency.', 'Room Modes Calculator — Axial, Tangential & Oblique + Schroeder | Solid Studio Tools', 'Calculate room modes up to 300 Hz with a chart, the musical notes they hit, problem clusters and gaps, and the Schroeder frequency of your room. Free, in your browser.', 'acoustics' ),
		'rt60-calculator' => array( 'RT60 reverb time calculator', 'Estimate how long your room rings (Sabine and Eyring), compare it with a target for mixing, vocals or rehearsal — and how much treatment you need.', 'RT60 Calculator — Reverb Time of Your Room (Sabine & Eyring) | Solid Studio Tools', 'Estimate RT60 per octave band from room size and surface materials, compare with targets for control rooms, vocal booths and rehearsal rooms, and see how many absorber panels you need.', 'acoustics' ),
		'bass-trap-calculator' => array( 'Membrane bass trap calculator', 'Design a panel (membrane) bass trap: pick the panel and air gap, get the frequency it absorbs — or the gap you need for a problem note.', 'Membrane Bass Trap Calculator — Panel Absorber Frequency | Solid Studio Tools', 'Calculate the resonant frequency of a DIY membrane (panel) bass trap from panel mass and air gap, with or without mineral wool, or the gap needed to target a room mode.', 'acoustics' ),
		'helmholtz-resonator-calculator' => array( 'Helmholtz & slot absorber calculator', 'Tune a perforated-panel or slat (slot) absorber: holes or slots, panel thickness and cavity depth give the frequency it absorbs.', 'Helmholtz Resonator & Slot Absorber Calculator | Solid Studio Tools', 'Calculate the tuning frequency of perforated panel and slotted (slat) Helmholtz absorbers from hole size, spacing, slot width, panel thickness and cavity depth.', 'acoustics' ),
		'qrd-diffuser-calculator' => array( 'QRD diffuser calculator', 'Build a quadratic-residue diffuser: choose the prime and the lowest frequency, get every well depth, the total width and the working range.', 'QRD Diffuser Calculator — Well Depths for Quadratic Residue Diffusers | Solid Studio Tools', 'Calculate well depths of a 1D quadratic residue diffuser (QRD) for primes 7–23: sequence, depths, total width, lowest and highest working frequency, with a side view.', 'acoustics' ),
		'speaker-placement-calculator' => array( 'Speaker & listening position', 'Place monitors and your chair: equilateral triangle, the 38 % rule, first reflection points on the walls and ceiling, and front-wall cancellation.', 'Studio Monitor Placement Calculator — 38% Rule & First Reflections | Solid Studio Tools', 'Find the listening position (38% rule), monitor positions (equilateral triangle), first reflection points on side walls, ceiling and floor, and the front-wall cancellation frequency.', 'acoustics' ),
	);
}
function ss_tools_a_faq() {
	return array(
		'room-ratio-calculator' => array( array( 'What is a good room ratio for a studio?', 'A room whose three dimensions are not multiples of each other, so bass modes spread out instead of piling up on the same notes. Ratios like 1 : 1.4 : 1.9 (height : width : length) are a classic starting point; the EBU rule and the Bonello test tell you if your exact room is fine.' ), array( 'My room has bad proportions — what now?', 'You cannot change the walls, but you can control the result: put the listening position away from the middle of the room (the 38 % rule), add thick bass traps in the corners and check the problem notes in the room modes calculator.' ) ),
		'room-modes-calculator' => array( array( 'What are room modes?', 'Standing waves between the walls. At these frequencies the bass gets much louder in some spots and almost disappears in others. Axial modes (between two opposite surfaces) are the strongest, tangential modes (four surfaces) are weaker and oblique modes (all six) are the weakest.' ), array( 'What is the Schroeder frequency?', 'The frequency above which modes overlap so densely that the room behaves evenly. Below it single modes dominate — that is where bass traps and the listening position matter most. It is about 2000 × √(RT60 ÷ volume).' ) ),
		'rt60-calculator' => array( array( 'What RT60 should a home studio have?', 'For a small control room around 0.2–0.4 seconds, fairly even across the spectrum. The EBU formula gives 0.25 × (volume ÷ 100 m³)^(1/3) seconds. Vocal booths are drier; rehearsal rooms can ring a little longer.' ), array( 'Sabine or Eyring — which is right?', 'Sabine works well for lively rooms; Eyring is more accurate when there is a lot of absorption (a treated studio). Both are estimates for an empty, evenly treated room — a measurement with a mic tells the real story.' ) ),
		'bass-trap-calculator' => array( array( 'How does a membrane bass trap work?', 'A thin sealed panel (plywood, MDF, hardboard) in front of a closed air gap vibrates at one resonant frequency and turns that bass energy into heat. f₀ ≈ 600 ÷ √(mass in kg/m² × gap in cm); with mineral wool in the gap use 500 instead of 600.' ), array( 'Which is better — membrane trap or thick porous trap?', 'Thick porous traps (mineral wool, 10–30 cm) work over a wide range and are easy to build. A membrane trap targets one problem mode in a small depth. Many studios use both.' ) ),
		'helmholtz-resonator-calculator' => array( array( 'What is a slot (slat) absorber?', 'Wooden slats with gaps over a closed cavity, usually with mineral wool inside. The air in the gaps acts like a mass on the spring of the cavity air, so the panel absorbs around one tuned frequency while looking like a wooden wall.' ), array( 'How do I lower the tuning frequency?', 'Make the cavity deeper, use thicker slats or a thicker panel, or make the holes or gaps smaller (less open area).' ) ),
		'qrd-diffuser-calculator' => array( array( 'What does a QRD diffuser do?', 'It scatters sound evenly instead of absorbing it, so the room stays lively but without strong echoes and flutter. Each well depth follows the sequence n² mod N for a prime N.' ), array( 'What well width should I use?', 'The well width sets the highest frequency that is diffused well: about c ÷ (2 × width). 5 cm works up to about 3.4 kHz. The deepest well sets the lowest frequency.' ) ),
		'speaker-placement-calculator' => array( array( 'Where should I sit in my studio?', 'A good start is 38 % of the room length from the front wall — away from the middle, where bass modes cancel. Speakers and your head form an equilateral triangle, with tweeters at ear height.' ), array( 'Where do I put absorbers for first reflections?', 'On the side walls, ceiling and floor at the points where sound from each speaker bounces to your ears — the calculator shows them. Classic trick: sit in the chair while a friend slides a mirror along the wall; wherever you see a speaker, put a panel.' ) ),
	);
}
function ss_tools_a_ico() {
	return array(
		'room-ratio-calculator' => 'M3 7l9-4 9 4v10l-9 4-9-4zM3 7l9 4 9-4M12 11v10',
		'room-modes-calculator' => 'M2 12c2-7 4-7 6 0s4 7 6 0 4-7 6 0M2 20h20',
		'rt60-calculator' => 'M3 20h18M5 20V6M9 20V9M13 20v-7M17 20v-4',
		'bass-trap-calculator' => 'M4 4h16v16H4zM4 4l6 6M20 4l-6 6M4 20l6-6M20 20l-6-6M10 10h4v4h-4z',
		'helmholtz-resonator-calculator' => 'M10 3h4v4l3 4v10H7V11l3-4zM7 14h10',
		'qrd-diffuser-calculator' => 'M2 21h20M4 21V15M8 21V7M12 21v-9M16 21V4M20 21v-8',
		'speaker-placement-calculator' => 'M12 20 5 8h14zM4 3h3v4H4zM17 3h3v4h-3zM12 20v1',
	);
}
function ss_tools_a_units( $id ) {
	return '<label class="f" style="flex:0 1 110px">Units<select id="' . $id . '"><option value="m">metres</option><option value="ft">feet</option></select></label>';
}
function ss_tools_a_dims( $p, $l = '5', $w = '3.6', $h = '2.6' ) {
	return '<div class="row">' . ss_tools_a_units( $p . '-u' ) . '<label class="f">Length<input type="number" id="' . $p . '-l" min="0" step="0.01" value="' . $l . '" inputmode="decimal"></label><label class="f">Width<input type="number" id="' . $p . '-w" min="0" step="0.01" value="' . $w . '" inputmode="decimal"></label><label class="f">Height<input type="number" id="' . $p . '-h" min="0" step="0.01" value="' . $h . '" inputmode="decimal"></label></div>';
}
function ss_tools_a_link( $k, $t ) { return '<a href="' . esc_url( home_url( '/en/studio-tools/' . $k . '/' ) ) . '" data-dims="' . esc_attr( $k ) . '" style="color:#F59E0B">' . esc_html( $t ) . ' →</a>'; }
function ss_tools_a_mats() {
	/* typical absorption coefficients, octave bands 125 · 250 · 500 · 1k · 2k · 4k Hz (common textbook values) */
	return array(
		'concrete' => array( 'Concrete / painted block', array( .01, .01, .02, .02, .02, .03 ) ),
		'plaster' => array( 'Plaster on brick', array( .013, .015, .02, .03, .04, .05 ) ),
		'brick' => array( 'Bare brick', array( .03, .03, .03, .04, .05, .07 ) ),
		'drywall' => array( 'Drywall on studs', array( .29, .10, .05, .04, .07, .09 ) ),
		'woodpanel' => array( 'Thin wood panelling', array( .28, .22, .17, .09, .10, .11 ) ),
		'woodfloor' => array( 'Wooden floor', array( .15, .11, .10, .07, .06, .07 ) ),
		'vinyl' => array( 'Tiles / vinyl / laminate', array( .02, .03, .03, .03, .03, .02 ) ),
		'carpet' => array( 'Carpet on concrete', array( .02, .06, .14, .37, .60, .65 ) ),
		'carpetpad' => array( 'Thick carpet on underlay', array( .08, .24, .57, .69, .71, .73 ) ),
		'tiles' => array( 'Acoustic ceiling tiles', array( .70, .66, .72, .92, .88, .75 ) ),
	);
}
function ss_tools_a_body( $k ) {
	switch ( $k ) {
		case 'room-ratio-calculator':
			return ss_tools_a_dims( 'ra' ) . '<div class="verd" id="ra-v"></div><svg class="ch" id="ra-c" viewBox="0 0 640 250" role="img" aria-label="Your room in 3D with a traffic light"></svg><ul class="ck" id="ra-ck"></ul><h3>Compared with classic ratios (height = 1)</h3><div class="tw"><table><thead><tr><th>Ratio</th><th>H : W : L</th><th>Your room at this height</th><th>Distance</th></tr></thead><tbody id="ra-t"></tbody></table></div>'
				. '<p class="hint">Proportions only decide how evenly the bass modes are spread. Next: ' . ss_tools_a_link( 'room-modes-calculator', 'see the modes of this room' ) . '</p>';
		case 'room-modes-calculator':
			return ss_tools_a_dims( 'mo' ) . '<div class="row"><label class="f">RT60, seconds<input type="number" id="mo-t" min="0.05" step="0.05" value="0.4" inputmode="decimal"></label><label class="f">Show up to<select id="mo-f"><option value="200">200 Hz</option><option value="300" selected>300 Hz</option></select></label></div>'
				. '<div class="mt" id="mo-s"></div><div class="lg"><span><i style="background:#F59E0B"></i>Axial (strongest)</span><span><i style="background:#60A5FA"></i>Tangential</span><span><i style="background:#64748B"></i>Oblique</span><span><i style="background:#F87171"></i>Schroeder frequency</span></div>'
				. '<svg class="ch" id="mo-c" viewBox="0 0 640 170" role="img" aria-label="Room modes chart"></svg><svg class="ch" id="mo-k" viewBox="0 0 640 118" role="img" aria-label="Notes your room boosts, on a keyboard"></svg><div class="lg"><span><i style="background:#F59E0B"></i>Note boosted by an axial mode</span><span><i style="background:#F87171"></i>Stacked modes — booms</span></div><ul class="ck" id="mo-x"></ul><h3>Axial modes — the notes your room boosts</h3><div class="tw"><table><thead><tr><th>Hz</th><th>Note</th><th>Between</th><th>Order</th></tr></thead><tbody id="mo-a"></tbody></table></div>';
		case 'rt60-calculator':
			$o = ''; foreach ( ss_tools_a_mats() as $m => $x ) $o .= '<option value="' . $m . '">' . esc_html( $x[0] ) . '</option>';
			$sel = function ( $id, $def ) use ( $o ) { return str_replace( 'value="' . $def . '"', 'value="' . $def . '" selected', '<select id="' . $id . '">' . $o . '</select>' ); };
			return ss_tools_a_dims( 'rt', '4.5', '3.5', '2.6' ) . '<div class="row"><label class="f">Floor' . $sel( 'rt-fl', 'woodfloor' ) . '</label><label class="f">Ceiling' . $sel( 'rt-ce', 'plaster' ) . '</label><label class="f">Walls' . $sel( 'rt-wa', 'plaster' ) . '</label></div>'
				. '<div class="row"><label class="f">Windows / glass, <span class="rt-a">m²</span><input type="number" id="rt-gl" min="0" step="0.1" value="2" inputmode="decimal"></label><label class="f">Absorber panels on walls, <span class="rt-a">m²</span><input type="number" id="rt-pa" min="0" step="0.1" value="0" inputmode="decimal"></label><label class="f">Panel type<select id="rt-pt"><option value="5">5 cm mineral wool</option><option value="10" selected>10 cm mineral wool</option><option value="cur">Heavy curtain</option></select></label></div>'
				. '<div class="row"><label class="f">Furniture<select id="rt-fu"><option value="0">Empty room</option><option value="1" selected>Some (desk, chair, shelves)</option><option value="2">Furnished (sofa, bed, bookcases)</option></select></label><label class="f">Room is for<select id="rt-use"><option value="ctl">Mixing / control room</option><option value="booth">Vocal booth</option><option value="live">Recording / live room</option><option value="reh">Rehearsal room</option></select></label></div>'
				. '<div class="mt" id="rt-s"></div><svg class="ch" id="rt-c" viewBox="0 0 640 230" role="img" aria-label="Reverb time now and the target, per band"></svg><div class="lg"><span><i style="background:#F87171"></i>Too long</span><span><i style="background:#4ADE80"></i>On target</span><span><i style="background:#60A5FA"></i>Too short</span><span><i style="background:rgba(74,222,128,.25);border:1px solid #4ADE80"></i>Target range</span></div><div class="tw"><table><thead><tr><th>Band</th><th>125</th><th>250</th><th>500</th><th>1k</th><th>2k</th><th>4k Hz</th></tr></thead><tbody id="rt-t"></tbody></table></div><ul class="ck" id="rt-x"></ul>'
				. '<p class="hint">An estimate with evenly spread materials — furniture is counted roughly. A measurement with a mic (e.g. free REW) tells the real story. Bass ringing long? ' . ss_tools_a_link( 'bass-trap-calculator', 'Design a bass trap' ) . '</p>';
		case 'bass-trap-calculator':
			return '<div class="row"><label class="f">Panel<select id="bt-m"><option value="600">Plywood</option><option value="750" selected>MDF</option><option value="950">Hardboard</option><option value="800">Gypsum board</option><option value="0">Other — type kg/m²</option></select></label><label class="f" id="bt-tl">Panel thickness, mm<input type="number" id="bt-t" min="1" step="0.5" value="4" inputmode="decimal"></label><label class="f" id="bt-kl" hidden>Panel mass, kg/m²<input type="number" id="bt-k" min="0.5" step="0.1" value="3" inputmode="decimal"></label></div>'
				. '<div class="row"><label class="f">Air gap (cavity depth), cm<input type="number" id="bt-d" min="1" step="0.5" value="12" inputmode="decimal"></label><label class="cb"><input type="checkbox" id="bt-w" checked> Mineral wool in the gap (recommended)</label></div>'
				. '<div class="mt" id="bt-s"></div><svg class="ch" id="bt-c" viewBox="0 0 640 230" role="img" aria-label="Cross-section of the bass trap"></svg><h3>Aim at a problem note</h3><div class="row"><label class="f" style="flex:0 1 220px">Target frequency, Hz<input type="number" id="bt-f" min="20" max="400" step="1" value="60" inputmode="decimal"></label></div><p class="hint" id="bt-r"></p><ul class="ck" id="bt-x"></ul>'
				. '<p class="hint">The panel must be sealed airtight around the edges and free to vibrate (do not glue it to the wool). Find your problem notes with the ' . ss_tools_a_link( 'room-modes-calculator', 'room modes calculator' ) . '</p>';
		case 'helmholtz-resonator-calculator':
			return '<div class="chips" id="hr-ty"><button type="button" data-k="h" class="on">Perforated panel (holes)</button><button type="button" data-k="s">Slats with gaps (slots)</button></div>'
				. '<div class="row hr-h"><label class="f">Hole diameter, mm<input type="number" id="hr-dh" min="1" step="0.5" value="8" inputmode="decimal"></label><label class="f">Hole spacing (centre to centre), mm<input type="number" id="hr-sp" min="2" step="1" value="32" inputmode="decimal"></label></div>'
				. '<div class="row hr-s" hidden><label class="f">Gap between slats, mm<input type="number" id="hr-r" min="1" step="0.5" value="6" inputmode="decimal"></label><label class="f">Slat width, mm<input type="number" id="hr-sw" min="5" step="1" value="45" inputmode="decimal"></label></div>'
				. '<div class="row"><label class="f">Panel / slat thickness, mm<input type="number" id="hr-t" min="1" step="0.5" value="12" inputmode="decimal"></label><label class="f">Cavity depth, mm<input type="number" id="hr-d" min="10" step="5" value="100" inputmode="decimal"></label></div>'
				. '<div class="mt" id="hr-s"></div><svg class="ch" id="hr-c" viewBox="0 0 640 230" role="img" aria-label="Cross-section of the absorber"></svg><h3>Same panel at other depths</h3><div class="tw"><table><thead><tr><th>Cavity depth</th><th>Tuned to</th><th>Note</th></tr></thead><tbody id="hr-tb"></tbody></table></div>'
				. '<p class="hint">Put mineral wool in the cavity, right behind the panel: it widens the absorption band. The result is an estimate ± 10–15 %; a measurement after building tells the real tuning.</p>';
		case 'qrd-diffuser-calculator':
			return '<div class="row"><label class="f">Prime N (wells per period)<select id="qd-n"><option>7</option><option selected>11</option><option>13</option><option>17</option><option>19</option><option>23</option></select></label><label class="f">Lowest frequency, Hz<input type="number" id="qd-f" min="100" max="2000" step="10" value="500" inputmode="decimal"></label></div>'
				. '<div class="row"><label class="f">Well width, cm<input type="number" id="qd-w" min="1" step="0.5" value="5" inputmode="decimal"></label><label class="f">Divider (fin) thickness, mm<input type="number" id="qd-fin" min="0" step="1" value="6" inputmode="decimal"></label></div>'
				. '<div class="mt" id="qd-s"></div><svg class="ch" id="qd-c" viewBox="0 0 640 215" role="img" aria-label="Diffuser side view"></svg><div class="tw"><table><thead><tr><th>Well</th><th>n² mod N</th><th>Depth</th></tr></thead><tbody id="qd-t"></tbody></table></div>'
				. '<p class="hint">Build at least two periods side by side for even scattering. Well zero has no depth (flat). Keep the dividers rigid and the bottoms sealed.</p>';
		case 'speaker-placement-calculator':
			return '<div class="row">' . ss_tools_a_units( 'sp-u' ) . '<label class="f">Room length (front → back)<input type="number" id="sp-l" min="0" step="0.01" value="5" inputmode="decimal"></label><label class="f">Room width<input type="number" id="sp-w" min="0" step="0.01" value="3.6" inputmode="decimal"></label><label class="f">Ceiling height<input type="number" id="sp-h" min="0" step="0.01" value="2.6" inputmode="decimal"></label></div>'
				. '<div class="row"><label class="f">Distance between speakers<input type="number" id="sp-s" min="0" step="0.01" value="1.5" inputmode="decimal"></label><label class="f">Ear height (seated)<input type="number" id="sp-e" min="0" step="0.01" value="1.2" inputmode="decimal"></label><label class="f">Tweeter height<input type="number" id="sp-t" min="0" step="0.01" value="1.2" inputmode="decimal"></label></div>'
				. '<div class="mt" id="sp-m"></div><div class="lg"><span><i style="background:#F59E0B"></i>Speakers</span><span><i style="background:#fff;border-radius:50%"></i>Your head</span><span><i style="background:#60A5FA"></i>Side-wall reflections</span><span><i style="background:#A78BFA"></i>Ceiling / floor</span></div>'
				. '<svg class="ch" id="sp-c" viewBox="0 0 640 400" role="img" aria-label="Room plan from above"></svg><h3>Where to put absorbers</h3><div class="tw"><table class="wr"><thead><tr><th>Surface</th><th>Reflection point</th></tr></thead><tbody id="sp-r"></tbody></table></div><ul class="ck" id="sp-x"></ul>';
	}
	return '';
}
function ss_tools_a_js() {
	$mats = array(); foreach ( ss_tools_a_mats() as $k => $x ) $mats[ $k ] = $x[1];
	$J = array();
	/* room ratio */
	$J['room-ratio-calculator'] = <<<'JS'
(function(){if(!$('ra-l'))return;pre({l:'ra-l',w:'ra-w',h:'ra-h',u:'ra-u'});
var R=[['Sepmeyer A',1.14,1.39],['Sepmeyer B',1.28,1.54],['Sepmeyer C',1.6,2.33],['Louden',1.4,1.9],['Bolt',1.5,2.5],['Golden ratio',1.618,2.618]];
function modes(L,W,H,fm){var a=[];for(var x=0;x<16;x++)for(var y=0;y<16;y++)for(var z=0;z<16;z++){if(!x&&!y&&!z)continue;var f=C/2*Math.sqrt(x*x/(L*L)+y*y/(W*W)+z*z/(H*H));if(f<=fm)a.push(f)}return a}
function draw(){var k=uk('ra-u'),d=[num('ra-l'),num('ra-w'),num('ra-h')];if(d.some(function(v){return!(v>0)}))return;d=d.map(function(v){return v*k}).sort(function(a,b){return b-a});
var L=d[0],W=d[1],H=d[2],l=L/H,w=W/H,ok=[],no=[],nt=[],u=k===1?'m':'ft',f1=function(v){return(v/k).toFixed(2)+' '+u};
var e=l>=1.1*w&&l<=4.5*w-4&&l<3&&w<3;(e?ok:no).push((e?'Inside':'Outside')+' the EBU / ITU listening-room rule: 1.1·W/H ≤ L/H ≤ 4.5·W/H − 4 (here '+(1.1*w).toFixed(2)+' ≤ '+l.toFixed(2)+' ≤ '+(4.5*w-4).toFixed(2)+')');
var mul=[];[[L,W,'length / width'],[L,H,'length / height'],[W,H,'width / height']].forEach(function(p){var r=p[0]/p[1],n=Math.round(r);if(n>=1&&Math.abs(r-n)/n<.05)mul.push(p[2]+' ≈ '+n+'×')});
mul.length?no.push('Near multiples: '+mul.join(', ')+' — their modes land on the same notes and that bass booms'):ok.push('No dimension is a near multiple of another (± 5 %)');
var m=modes(L,W,H,330),b=[],dec=[];for(var i=0;i<11;i++){var lo=20*Math.pow(2,i/3),hi=lo*Math.pow(2,1/3);b.push(m.filter(function(f){return f>=lo&&f<hi}).length)}
var st=0;while(st<b.length&&!b[st])st++;for(var j=st+1;j<b.length;j++)if(b[j]<b[j-1])dec.push(Math.round(20*Math.pow(2,j/3)));
dec.length?no.push('Bonello test: mode count drops in the third-octave band'+(dec.length>1?'s':'')+' from '+dec.join(', ')+' Hz — uneven bass there'):ok.push('Bonello test passed: every third-octave band from 20 to 250 Hz has at least as many modes as the one below');
var A=L*W;A<20?nt.push('Floor area '+(A/(k*k)).toFixed(1)+' '+u+'² — a small room: few, widely spaced bass modes. Thick corner bass traps matter more than perfect proportions.'):A>60&&nt.push('Floor area '+(A/(k*k)).toFixed(1)+' '+u+'² — larger than a typical listening room (20–60 m²); modes are denser, proportions matter less.');
var v=$('ra-v'),s=no.length?no.length>1?'b':'m':'g';v.className='verd '+s;v.innerHTML='<b>'+(s==='g'?'Good proportions':s==='m'?'OK, with one weak spot':'Problem proportions')+'</b><br>H : W : L = 1 : '+w.toFixed(2)+' : '+l.toFixed(2);
$('ra-ck').innerHTML=ok.map(function(t){return'<li class="y">'+t+'</li>'}).join('')+no.map(function(t){return'<li class="n">'+t+'</li>'}).join('')+nt.map(function(t){return'<li class="o">'+t+'</li>'}).join('');
var rs=R.map(function(r){return[r,Math.sqrt(Math.pow(w-r[1],2)+Math.pow(l-r[2],2))]}).sort(function(a,b){return a[1]-b[1]});
$('ra-t').innerHTML=rs.map(function(x,i){var r=x[0];return'<tr><td><b>'+r[0]+'</b>'+(i?'':' · closest')+'</td><td>1 : '+r[1]+' : '+r[2]+'</td><td>'+f1(H*r[1])+' × '+f1(H*r[2])+'</td><td>'+x[1].toFixed(2)+'</td></tr>'}).join('');
var c=$('ra-c'),K=s==='g'?'#4ADE80':s==='m'?'#FCD34D':'#F87171',sc=Math.min(390/((L+W)*.866),190/(H+(L+W)*.5)),ox=135+W*.866*sc,oy=30+H*sc,P=function(x,y,z){return[ox+(x-z)*.866*sc,oy+(x+z)*.5*sc-y*sc]},pg=function(a,fo){return'<polygon points="'+a.map(function(p){return p.join(',')}).join(' ')+'" fill="'+K+'" fill-opacity="'+fo+'" stroke="'+K+'" stroke-width="2" stroke-linejoin="round"/>'},
mid=function(a,b,dx,dy,t,an){return'<text x="'+((a[0]+b[0])/2+dx)+'" y="'+((a[1]+b[1])/2+dy)+'" text-anchor="'+(an||'middle')+'" class="tl" style="fill:#fff;font-weight:700">'+t+'</text>'};
var h=pg([P(0,H,0),P(L,H,0),P(L,H,W),P(0,H,W)],.12)+pg([P(L,0,0),P(L,0,W),P(L,H,W),P(L,H,0)],.22)+pg([P(0,0,W),P(L,0,W),P(L,H,W),P(0,H,W)],.32);
h+=mid(P(0,0,W),P(L,0,W),0,26,'L '+f1(L))+mid(P(L,0,0),P(L,0,W),14,22,'W '+f1(W),'start')+mid(P(0,0,W),P(0,H,W),-10,0,'H '+f1(H),'end');
var on=function(q,col){return s===q?col:'#1E293B'};h+='<rect x="540" y="28" width="64" height="184" rx="16" fill="#0B1220" stroke="#334155"/><circle cx="572" cy="66" r="22" fill="'+on('b','#F87171')+'"/><circle cx="572" cy="120" r="22" fill="'+on('m','#FCD34D')+'"/><circle cx="572" cy="174" r="22" fill="'+on('g','#4ADE80')+'"/>';c.innerHTML=h}
on(['ra-u','ra-l','ra-w','ra-h'],draw)})();
JS;
	/* room modes */
	$J['room-modes-calculator'] = <<<'JS'
(function(){if(!$('mo-l'))return;pre({l:'mo-l',w:'mo-w',h:'mo-h',u:'mo-u'});var sv='http://www.w3.org/2000/svg';
function draw(){var k=uk('mo-u'),L=num('mo-l')*k,W=num('mo-w')*k,H=num('mo-h')*k,T=num('mo-t'),F=+$('mo-f').value;if(!(L>0&&W>0&&H>0))return;
var M=[];for(var x=0;x<20;x++)for(var y=0;y<20;y++)for(var z=0;z<20;z++){var n=(x>0)+(y>0)+(z>0);if(!n)continue;var f=C/2*Math.sqrt(x*x/(L*L)+y*y/(W*W)+z*z/(H*H));if(f<=F)M.push({f:f,t:n,o:[x,y,z]})}M.sort(function(a,b){return a.f-b.f});
var V=L*W*H,fs=T>0?2000*Math.sqrt(T/V):0,ax=M.filter(function(m){return m.t===1});
$('mo-s').innerHTML='<div><small>Volume</small><b>'+(V/(k*k*k)).toFixed(1)+'</b> '+(k===1?'m³':'ft³')+'</div><div><small>Schroeder frequency</small><b>'+(fs?Math.round(fs):'—')+'</b> Hz</div><div><small>Lowest mode</small><b>'+(M[0]?M[0].f.toFixed(1):'—')+'</b> Hz '+(M[0]?nn(M[0].f):'')+'</div><div><small>Modes shown</small><b>'+M.length+'</b></div>';
var c=$('mo-c'),X=function(f){return 30+(f-15)/(F-15)*600},h='';for(var g=50;g<=F;g+=50)h+='<line x1="'+X(g)+'" x2="'+X(g)+'" y1="10" y2="148" stroke="rgba(255,255,255,.07)"/><text x="'+Math.min(X(g),632)+'" y="164" text-anchor="'+(X(g)>600?'end':'middle')+'">'+g+' Hz</text>';
M.slice().reverse().forEach(function(m){var y=m.t===1?20:m.t===2?70:110;h+='<line x1="'+X(m.f)+'" x2="'+X(m.f)+'" y1="'+y+'" y2="148" stroke="'+(m.t===1?'#F59E0B':m.t===2?'#60A5FA':'#64748B')+'" stroke-width="'+(m.t===1?2.5:1.5)+'"><ti'+'tle>'+m.f.toFixed(1)+' Hz · '+nn(m.f)+' · '+m.o.join(',')+'</ti'+'tle></line>'});
if(fs&&fs<F)h+='<line x1="'+X(fs)+'" x2="'+X(fs)+'" y1="8" y2="148" stroke="#F87171" stroke-dasharray="5 4" stroke-width="2"/>';c.innerHTML=h;
var nm=['length','width','height'];$('mo-a').innerHTML=ax.map(function(m){var i=m.o[0]?0:m.o[1]?1:2;return'<tr><td><b>'+m.f.toFixed(1)+'</b></td><td>'+nn(m.f)+'</td><td>'+nm[i]+'</td><td>'+m.o[i]+'</td></tr>'}).join('');
var w=[],lo=ax.filter(function(m){return m.f<200}),di=function(m){return m.o[0]?0:m.o[1]?1:2};for(var i=0;i<lo.length;i++)for(var j=i+1;j<lo.length;j++){var a=lo[i],b=lo[j];if(di(a)!==di(b)&&Math.abs(a.f-b.f)/a.f<.03)w.push(a.f.toFixed(0)+' & '+b.f.toFixed(0)+' Hz ('+nn(a.f)+')')}
w=w.filter(function(v,i,s){return s.indexOf(v)===i});if(w.length)w=['<li class="n">Axial modes from different walls stack up at '+w.join(', ')+' — these notes will boom.</li>'];
var all=M.filter(function(m){return m.f<Math.min(fs||150,150)}),gp=[];for(var q=1;q<all.length;q++)if(all[q].f-all[q-1].f>18)gp.push(Math.round(all[q-1].f)+'–'+Math.round(all[q].f)+' Hz');
if(gp.length)w.push('<li class="n">Gaps with no modes: '+gp.join(', ')+' — bass notes there sound thin at the listening spot.</li>');
if(!w.length)w.push('<li class="y">No stacked axial modes below 200 Hz and no big gaps — an even bass spread for this size.</li>');
w.push('<li class="o">Below '+(fs?Math.round(fs)+' Hz':'the Schroeder frequency')+' single modes rule: sit away from the middle of the room and put thick bass traps in the corners.</li>');$('mo-x').innerHTML=w.join('');
var mk={},cnt={};ax.forEach(function(m){var n=Math.round(12*Math.log2(m.f/440)+69);if(n>=24&&n<=59)cnt[n]=(cnt[n]||0)+1});for(var n in cnt)mk[n]=[cnt[n]>1?'#F87171':'#F59E0B'];KB($('mo-k'),24,59,mk)}
on(['mo-u','mo-l','mo-w','mo-h','mo-t','mo-f'],draw)})();
JS;
	/* RT60 */
	$J['rt60-calculator'] = 'var MAT=' . wp_json_encode( $mats ) . ';' . <<<'JS'
(function(){if(!$('rt-l'))return;pre({l:'rt-l',w:'rt-w',h:'rt-h',u:'rt-u'});var P={'5':[.25,.65,.95,.99,.99,.99],'10':[.6,.95,.99,.99,.99,.99],'cur':[.14,.35,.55,.72,.7,.65]},B=['125','250','500','1k','2k','4k'];
function draw(){var k=uk('rt-u'),u2=k===1?'m²':'ft²';[].forEach.call(document.querySelectorAll('.rt-a'),function(e){e.textContent=u2});
var L=num('rt-l')*k,W=num('rt-w')*k,H=num('rt-h')*k;if(!(L>0&&W>0&&H>0))return;var gl=Math.max(0,num('rt-gl')||0)*k*k,pa=Math.max(0,num('rt-pa')||0)*k*k;
var V=L*W*H,Sf=L*W,Sw=2*(L+W)*H,wall=Math.max(0,Sw-gl-pa),S=2*Sf+Sw,G=[.35,.25,.18,.12,.07,.04],pt=P[$('rt-pt').value],fl=MAT[$('rt-fl').value],ce=MAT[$('rt-ce').value],wa=MAT[$('rt-wa').value];
var FU=[[0,0,0,0,0,0],[.5,1,1.5,2,2,2],[1.5,2.5,3.5,4,4,4]][+$('rt-fu').value],A=[],TS=[],TE=[];for(var i=0;i<6;i++){var a=Sf*fl[i]+Sf*ce[i]+wall*wa[i]+Math.min(gl,Sw)*G[i]+Math.min(pa,Sw)*pt[i]+FU[i];A.push(a);TS.push(.161*V/a);var am=Math.min(a/S,.99);TE.push(.161*V/(-S*Math.log(1-am)))}
var use=$('rt-use').value,tg,tl;if(use==='ctl'){var tm=.25*Math.pow(V/100,1/3);tg=[tm-.05,tm+.05];tl='≈ '+tm.toFixed(2)+' s ± 0.05 (EBU Tech 3276 formula)'}else if(use==='booth'){tg=[.15,.25];tl='0.15–0.25 s'}else if(use==='live'){tg=[.3,.6];tl='0.3–0.6 s'}else{tg=[.3,.5];tl='0.3–0.5 s'}
var mid=(TE[2]+TE[3])/2,mS=(TS[2]+TS[3])/2,f=function(v){return v.toFixed(2)};
$('rt-s').innerHTML='<div><small>RT60 mid (Eyring)</small><b>'+f(mid)+'</b> s</div><div><small>RT60 mid (Sabine)</small><b>'+f(mS)+'</b> s</div><div><small>Target</small><b class="tl">'+tl+'</b></div><div><small>Volume</small><b>'+(V/(k*k*k)).toFixed(1)+'</b> '+(k===1?'m³':'ft³')+'</div>';
var row=function(n,a){return'<tr><td><b>'+n+'</b></td>'+a.map(function(v){var c=v>tg[1]*1.15?'#FCA5A5':v<tg[0]*.85?'#93C5FD':'#fff';return'<td style="color:'+c+'">'+f(v)+' s</td>'}).join('')+'</tr>'};
$('rt-t').innerHTML=row('Eyring',TE)+row('Sabine',TS);
var w=[],need=.161*V/((tg[0]+tg[1])/2)-A[2];if(mid>tg[1]){var ar=need/pt[2];w.push('<li class="n">Too live in the mids: add about <b>'+(ar/(k*k)).toFixed(1)+' '+u2+'</b> of the chosen panels to reach the target at 500 Hz.</li>')}else if(mid<tg[0])w.push('<li class="o">Drier than the target in the mids — do not add more thin foam or curtains; treat the bass instead, or add diffusion.</li>');else w.push('<li class="y">Mid frequencies are on target.</li>');
if(TE[0]>mid*1.4)w.push('<li class="n">Bass rings '+(TE[0]/mid).toFixed(1)+'× longer than the mids (125 Hz: '+f(TE[0])+' s) — add thick corner traps or membrane traps.</li>');if(TE[5]<mid*.6)w.push('<li class="o">Highs die much faster than mids — the room may sound dull; use thicker absorbers instead of thin foam.</li>');$('rt-x').innerHTML=w.join('');
var mxT=Math.max(tg[1]*1.6,Math.max.apply(null,TE))*1.08,Y=function(v){return 190-v/mxT*150},h='<rect x="40" y="'+Y(tg[1])+'" width="590" height="'+(Y(tg[0])-Y(tg[1]))+'" fill="rgba(74,222,128,.18)" stroke="#4ADE80" stroke-dasharray="5 4"/>'';
TE.forEach(function(v,i){var x=58+i*97,c2=v>tg[1]*1.15?'#F87171':v<tg[0]*.85?'#60A5FA':'#4ADE80',y=Y(v);h+='<rect x="'+x+'" y="'+y+'" width="62" height="'+(190-y)+'" rx="5" fill="'+c2+'"/><text x="'+(x+31)+'" y="'+(y-7)+'" text-anchor="middle" class="tl" style="fill:#fff;font-weight:700">'+v.toFixed(1)+'</text><text x="'+(x+31)+'" y="214" text-anchor="middle" class="tl">'+B[i]+'</text>'});
$('rt-c').innerHTML=h+'<line x1="40" x2="630" y1="190" y2="190" stroke="#334155"/><text x="40" y="20" class="tl" style="fill:#4ADE80">target '+f(tg[0])+'–'+f(tg[1])+' s (dashed band)</text>'}
on(['rt-u','rt-l','rt-w','rt-h','rt-fl','rt-ce','rt-wa','rt-gl','rt-pa','rt-pt','rt-fu','rt-use'],draw)})();
JS;
	/* membrane bass trap */
	$J['bass-trap-calculator'] = <<<'JS'
(function(){if(!$('bt-m'))return;
function draw(){var rho=+$('bt-m').value,cu=!rho;$('bt-tl').hidden=cu;$('bt-kl').hidden=!cu;var m=cu?num('bt-k'):rho*num('bt-t')/1000,d=num('bt-d'),K=$('bt-w').checked?500:600,tf=num('bt-f');if(!(m>0&&d>0))return;
var f=K/Math.sqrt(m*d);$('bt-s').innerHTML='<div><small>Absorbs around</small><b>'+f.toFixed(0)+'</b> Hz</div><div><small>Note</small><b>'+nn(f)+'</b></div><div><small>Panel mass</small><b>'+m.toFixed(1)+'</b> kg/m²</div><div><small>Useful band (≈ 1 octave)</small><b class="tl">'+Math.round(f/1.41)+'–'+Math.round(f*1.41)+' Hz</b></div>';
var x=[];if(tf>0){var dn=Math.pow(K/tf,2)/m;$('bt-r').innerHTML='For <b>'+tf+' Hz</b> ('+nn(tf)+') with this panel you need an air gap of <b>'+dn.toFixed(1)+' cm</b>.'+(dn>40?' That is very deep — use a heavier panel.':dn<4?' That is very shallow — use a lighter panel.':'')}
if(d<5)x.push('<li class="n">A gap under 5 cm makes the trap work poorly — go deeper or use a heavier panel.</li>');if(m>15)x.push('<li class="o">A very heavy panel vibrates little — absorption gets narrow. 2–8 kg/m² is typical.</li>');if(f>250)x.push('<li class="o">Above ~250 Hz a simple porous panel (mineral wool) does the job more easily.</li>');if(f<35)x.push('<li class="o">Below ~35 Hz few monitors play and a trap gets huge — check the real problem note first.</li>');
$('bt-x').innerHTML=x.join('');
var px=Math.min(12,380/Math.max(d,5)),gw=d*px,x0=90,pt=Math.max(6,Math.min(18,(cu?m/.8:num('bt-t'))*1.6)),wl=$('bt-w').checked,h='<defs><pattern id="bth" width="10" height="10" patternUnits="userSpaceOnUse" patternTransform="rotate(45)"><line x1="0" y1="0" x2="0" y2="10" stroke="#475569" stroke-width="3"/></pattern></defs>';
h+='<rect x="30" y="20" width="'+(x0-30)+'" height="170" fill="url(#bth)"/><text x="60" y="212" text-anchor="middle" class="tl">wall</text><rect x="'+x0+'" y="20" width="'+gw+'" height="8" fill="#64748B"/><rect x="'+x0+'" y="182" width="'+gw+'" height="8" fill="#64748B"/>';
if(wl)h+='<rect x="'+(x0+2)+'" y="30" width="'+Math.max(gw*.5,8)+'" height="150" fill="#FCD34D" fill-opacity=".35" stroke="#FCD34D" stroke-dasharray="3 3"/><text x="'+(x0+Math.max(gw*.25,4))+'" y="110" text-anchor="middle" class="tl" style="fill:#FCD34D">wool</text>';
h+='<rect x="'+(x0+gw)+'" y="20" width="'+pt+'" height="170" fill="#F59E0B"/><line x1="'+x0+'" x2="'+(x0+gw)+'" y1="205" y2="205" stroke="#fff" stroke-width="1.5"/><text x="'+(x0+gw/2)+'" y="226" text-anchor="middle" class="tl" style="fill:#fff;font-weight:700">gap '+d+' cm</text>';
var tx=Math.min(x0+gw+pt+14,430);h+='<text x="'+tx+'" y="60" class="tl" style="fill:#F59E0B;font-weight:700">panel '+m.toFixed(1)+' kg/m²</text><text x="'+tx+'" y="100" class="tv" style="fill:#fff;font-weight:700">≈ '+f.toFixed(0)+' Hz</text><text x="'+tx+'" y="128" class="tl" style="fill:#CBD5E1">'+nn(f)+' · bass in ←</text>';$('bt-c').innerHTML=h}
on(['bt-m','bt-t','bt-k','bt-d','bt-w','bt-f'],draw)})();
JS;
	/* Helmholtz / slot */
	$J['helmholtz-resonator-calculator'] = <<<'JS'
(function(){if(!$('hr-ty'))return;var ty='h';
function P(){if(ty==='h'){var dh=num('hr-dh')/1000,s=num('hr-sp')/1000;return{p:Math.min(.9,Math.PI*dh*dh/(4*s*s)),te:num('hr-t')/1000+.8*dh}}var r=num('hr-r'),w=num('hr-sw');return{p:r/(r+w),te:1.2*num('hr-t')/1000}}
function f0(p,te,D){return C/(2*Math.PI)*Math.sqrt(p/(D*te))}
function draw(){[].forEach.call(document.querySelectorAll('.hr-h'),function(e){e.hidden=ty!=='h'});[].forEach.call(document.querySelectorAll('.hr-s'),function(e){e.hidden=ty!=='s'});
var q=P(),D=num('hr-d')/1000;if(!(q.p>0&&q.te>0&&D>0))return;var f=f0(q.p,q.te,D);
$('hr-s').innerHTML='<div><small>Tuned to</small><b>'+f.toFixed(0)+'</b> Hz</div><div><small>Note</small><b>'+nn(f)+'</b></div><div><small>Open area</small><b>'+(q.p*100).toFixed(1)+'</b> %</div>'+(q.p>.2?'<div><small>Note</small><b class="tl" style="color:#FCD34D">Over 20 % open — acts more like a plain porous panel</b></div>':'');
$('hr-tb').innerHTML=[50,75,100,150,200,300].map(function(mm){var g=f0(q.p,q.te,mm/1000);return'<tr><td><b>'+mm+' mm</b></td><td>'+g.toFixed(0)+' Hz</td><td>'+nn(g)+'</td></tr>'}).join('');
var Dm=num('hr-d'),px=Math.min(1.6,330/Math.max(Dm,50)),gw=Dm*px,x0=90,tp=Math.max(8,Math.min(24,num('hr-t')*1.2)),h='<defs><pattern id="hrh" width="10" height="10" patternUnits="userSpaceOnUse" patternTransform="rotate(45)"><line x1="0" y1="0" x2="0" y2="10" stroke="#475569" stroke-width="3"/></pattern></defs><rect x="30" y="20" width="60" height="170" fill="url(#hrh)"/><text x="60" y="212" text-anchor="middle" class="tl">wall</text>';
h+='<rect x="'+(x0+gw*.45)+'" y="24" width="'+(gw*.55)+'" height="162" fill="#FCD34D" fill-opacity=".3" stroke="#FCD34D" stroke-dasharray="3 3"/><text x="'+(x0+gw*.72)+'" y="110" text-anchor="middle" class="tl" style="fill:#FCD34D">wool</text>';
var n=ty==='h'?9:6,seg=170/n,op=Math.max(3,Math.min(seg*.6,seg*q.p*3));for(var i=0;i<n;i++)h+='<rect x="'+(x0+gw)+'" y="'+(20+i*seg)+'" width="'+tp+'" height="'+(seg-op)+'" fill="#F59E0B"/>';
h+='<line x1="'+x0+'" x2="'+(x0+gw)+'" y1="205" y2="205" stroke="#fff" stroke-width="1.5"/><text x="'+(x0+gw/2)+'" y="226" text-anchor="middle" class="tl" style="fill:#fff;font-weight:700">cavity '+Dm+' mm</text>';
var tx=Math.min(x0+gw+tp+16,380);h+='<text x="'+tx+'" y="60" class="tl" style="fill:#F59E0B;font-weight:700">'+(ty==='h'?'holes':'slots')+' · '+(q.p*100).toFixed(1)+' % open</text><text x="'+tx+'" y="100" class="tv" style="fill:#fff;font-weight:700">≈ '+f.toFixed(0)+' Hz</text><text x="'+tx+'" y="128" class="tl" style="fill:#CBD5E1">'+nn(f)+'</text>';$('hr-c').innerHTML=h}
$('hr-ty').addEventListener('click',function(e){var k=e.target.dataset&&e.target.dataset.k;if(!k)return;ty=k;[].forEach.call(this.children,function(b){b.classList.toggle('on',b.dataset.k===k)});draw()});
on(['hr-dh','hr-sp','hr-r','hr-sw','hr-t','hr-d'],draw)})();
JS;
	/* QRD */
	$J['qrd-diffuser-calculator'] = <<<'JS'
(function(){if(!$('qd-n'))return;
function draw(){var N=+$('qd-n').value,f=num('qd-f'),w=num('qd-w')/100,fin=(num('qd-fin')||0)/1000;if(!(f>0&&w>0))return;var lam=C/f,s=[],d=[];for(var n=0;n<N;n++){s.push(n*n%N);d.push(s[n]*lam/(2*N))}
var mx=Math.max.apply(null,d),tw=N*w+(N+1)*fin,fh=C/(2*w);
$('qd-s').innerHTML='<div><small>Deepest well</small><b>'+(mx*100).toFixed(1)+'</b> cm</div><div><small>Width of one period</small><b>'+(tw*100).toFixed(1)+'</b> cm</div><div><small>Works from</small><b>'+Math.round(f)+'</b> Hz</div><div><small>Up to about</small><b>'+(fh>=1000?(fh/1000).toFixed(1)+'k':Math.round(fh))+'</b> Hz</div>';
$('qd-t').innerHTML=d.map(function(v,i){return'<tr><td><b>'+(i+1)+'</b></td><td>'+s[i]+'</td><td>'+(v*100).toFixed(1)+' cm · '+Math.round(v*1000)+' mm</td></tr>'}).join('');
var c=$('qd-c'),bw=600/N,sc=150/Math.max(mx,.01),h='<rect x="20" y="15" width="600" height="'+(mx*sc+4)+'" fill="#1E293B"/>';d.forEach(function(v,i){h+='<rect x="'+(20+i*bw+1)+'" y="15" width="'+(bw-2)+'" height="'+(v*sc)+'" fill="#0B1220"/><text x="'+(20+i*bw+bw/2)+'" y="'+(Math.max(v*sc,0)+30)+'" text-anchor="middle" style="fill:#F59E0B">'+(v*100).toFixed(0)+'</text>'});
h+='<text x="20" y="210">depth in cm · room side at the top</text>';c.innerHTML=h;if(mx>.4)$('qd-s').insertAdjacentHTML('beforeend','<div><small>Heads-up</small><b class="tl" style="color:#FCD34D">Over 40 cm deep — raise the lowest frequency or pick a smaller prime</b></div>')}
on(['qd-n','qd-f','qd-w','qd-fin'],draw)})();
JS;
	/* speaker placement */
	$J['speaker-placement-calculator'] = <<<'JS'
(function(){if(!$('sp-l'))return;pre({l:'sp-l',w:'sp-w',h:'sp-h',u:'sp-u'});
function draw(){var k=uk('sp-u'),u=k===1?'m':'ft',L=num('sp-l')*k,W=num('sp-w')*k,H=num('sp-h')*k,s=num('sp-s')*k,he=num('sp-e')*k,ht=num('sp-t')*k;if(!(L>0&&W>0&&H>0&&s>0))return;
var g=function(v){return(v/k).toFixed(2)+' '+u},yl=.38*L,xl=W/2,ys=yl-s*Math.sqrt(3)/2,S=[[W/2-s/2,ys],[W/2+s/2,ys]],R=[],pts=[];
S.forEach(function(p,i){var nm=i?'Right':'Left';var a=p[0],b=xl,y1=p[1]+a/(a+b)*(yl-p[1]);var a2=W-p[0],b2=W-xl,y2=p[1]+a2/(a2+b2)*(yl-p[1]);
 R.push([nm+' speaker → left wall',g(y1)+' from the front wall']);R.push([nm+' speaker → right wall',g(y2)+' from the front wall']);pts.push([0,y1,'#60A5FA'],[W,y2,'#60A5FA']);
 if(H>ht&&H>he){var r=(H-ht)/((H-ht)+(H-he)),cx=p[0]+r*(xl-p[0]),cy=p[1]+r*(yl-p[1]);R.push([nm+' speaker → ceiling',g(cy)+' from the front wall, '+g(cx)+' from the left wall']);pts.push([cx,cy,'#A78BFA'])}
 var r2=ht/(ht+he),fx=p[0]+r2*(xl-p[0]),fy=p[1]+r2*(yl-p[1]);R.push([nm+' speaker → floor',g(fy)+' from the front wall (a rug helps)']);pts.push([fx,fy,'#A78BFA'])});
var fw=ys>0?C/(4*ys):0,sw=C/(4*(W/2-s/2));
$('sp-m').innerHTML='<div><small>Your head from the front wall (38 %)</small><b>'+g(yl)+'</b></div><div><small>Speakers from the front wall</small><b>'+g(ys)+'</b></div><div><small>Speakers from the side walls</small><b>'+g(W/2-s/2)+'</b></div><div><small>Speaker → ear distance</small><b>'+g(s)+'</b></div>';
$('sp-r').innerHTML=R.map(function(r){return'<tr><td><b>'+r[0]+'</b></td><td>'+r[1]+'</td></tr>'}).join('');
var x=[];if(ys<.2)x.push('<li class="n">The speakers would touch the front wall — use a smaller speaker distance, or sit further back.</li>');else x.push('<li class="o">Front-wall cancellation (SBIR): the bounce off the wall behind the speakers cuts around <b>'+Math.round(fw)+' Hz</b>. Move the speakers closer to the wall (under ~0.6 m pushes it higher) or put thick absorption behind them.</li>');
x.push('<li class="o">Side-wall cancellation around <b>'+Math.round(sw)+' Hz</b>. Keep left and right distances equal for a solid centre image.</li>');if(Math.abs(ht-he)>.15*k)x.push('<li class="n">Tweeters are not at ear height — tilt the speakers toward your ears.</li>');x.push('<li class="o">Toe the speakers in so they point at your head (or just behind it).</li>');$('sp-x').innerHTML=x.join('');
var c=$('sp-c'),sc=Math.min(560/W,340/L),ox=(640-W*sc)/2,oy=30,X=function(v){return ox+v*sc},Y=function(v){return oy+v*sc},h='<rect x="'+X(0)+'" y="'+Y(0)+'" width="'+W*sc+'" height="'+L*sc+'" fill="#131B2E" stroke="#334155" stroke-width="3"/><text x="320" y="20" text-anchor="middle">front wall</text>';
h+='<polygon points="'+X(S[0][0])+','+Y(S[0][1])+' '+X(S[1][0])+','+Y(S[1][1])+' '+X(xl)+','+Y(yl)+'" fill="rgba(245,158,11,.08)" stroke="#F59E0B" stroke-dasharray="4 4"/>';
pts.forEach(function(p){h+='<circle cx="'+X(p[0])+'" cy="'+Y(p[1])+'" r="6" fill="'+p[2]+'"/>'});S.forEach(function(p){h+='<rect x="'+(X(p[0])-9)+'" y="'+(Y(p[1])-9)+'" width="18" height="18" rx="3" fill="#F59E0B"/>'});
h+='<circle cx="'+X(xl)+'" cy="'+Y(yl)+'" r="9" fill="#fff"/><line x1="'+X(0)+'" x2="'+X(W)+'" y1="'+Y(L/2)+'" y2="'+Y(L/2)+'" stroke="rgba(248,113,113,.5)" stroke-dasharray="3 5"/><text x="'+(X(W)-4)+'" y="'+(Y(L/2)-5)+'" text-anchor="end">room middle — avoid</text>';
c.setAttribute('viewBox','0 0 640 '+Math.ceil(Y(L)+14));c.innerHTML=h}
on(['sp-u','sp-l','sp-w','sp-h','sp-s','sp-e','sp-t'],draw)})();
JS;
	return $J;
}
