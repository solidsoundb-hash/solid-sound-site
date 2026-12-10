<?php
/**
 * Add Product: «Track check» — is the demo well mixed and mastered (owner 09.12.2026: «анализатор, хорошо ли сведён и сделан
 * трек или плохо, например АЧХ, клиппинг и т.д.»).
 * Runs in the browser on the audio the creator just dropped (decoded once by key-detect.php, shared with the «ss:audio» event),
 * with our SS Audio (src/audio/ss-audio.js → SSAudio.quality). 0 requests to the server. Traffic lights 🟢🟡🔴 + one line «what to do»,
 * a 0–100 score and the 3 main tips. A hint, not a ban: only real clipping asks once before sending.
 * The score goes with the form (hidden ss_qa) and is kept in the product meta ss_qa_score / ss_qa for the authors manager.
 * html.ss-lite (weak phones): no true-peak oversampling, fewer spectrum frames. Off: option ss_track_check_off.
 * Customer-facing texts in English.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'save_post_product', function ( $pid ) {
	if ( wp_is_post_revision( $pid ) || empty( $_POST['ss_qa'] ) || ! current_user_can( 'edit_post', $pid ) ) return;
	$q = json_decode( wp_unslash( (string) $_POST['ss_qa'] ), true );
	if ( ! is_array( $q ) || ! isset( $q['score'] ) ) return;
	$keep = array( 'score' => max( 0, min( 100, (int) $q['score'] ) ), 'at' => time() );
	foreach ( array( 'lufs', 'tp', 'plr', 'corr' ) as $k ) if ( isset( $q[ $k ] ) && is_numeric( $q[ $k ] ) ) $keep[ $k ] = round( (float) $q[ $k ], 1 );
	if ( isset( $q['items'] ) && is_array( $q['items'] ) ) foreach ( array_slice( $q['items'], 0, 12 ) as $it ) {
		if ( is_array( $it ) && isset( $it['l'], $it['t'] ) ) $keep['items'][] = array( 'l' => substr( sanitize_key( $it['l'] ), 0, 6 ), 't' => sanitize_text_field( substr( (string) $it['t'], 0, 160 ) ) );
	}
	update_post_meta( $pid, 'ss_qa_score', $keep['score'] );
	update_post_meta( $pid, 'ss_qa', $keep );
}, 20 );

add_action( 'wp_footer', function () {
	if ( get_option( 'ss_track_check_off' ) ) return;
	if ( ! is_user_logged_in() || ! function_exists( 'is_wcfm_page' ) || ! is_wcfm_page() ) return;
	global $wp; if ( ! array_key_exists( 'wcfm-ss-add-product', (array) $wp->query_vars ) ) return;
	if ( ! function_exists( 'ss_asset_has' ) || ! ss_asset_has( 'ss-audio' ) ) return;
	$fix = home_url( '/studio-calculator/?s=mixing&utm_source=track-check&utm_medium=add-product' );
	$mix = function_exists( 'ss_mix_addon_price' ) ? (int) ss_mix_addon_price() : 0; /* «Add mixing» = Mixing Start (currency.php) */
	?>
<style id="ss-tc-css">#ss-tc{margin:12px 0 0;padding:14px;border-radius:12px;border:1px solid #1A2540;background:#0d1424;color:#E2E8F0;font:400 14px/1.45 "Exo 2",sans-serif}
#ss-tc.wt:before{content:"";display:inline-block;width:11px;height:11px;margin-right:8px;border:2px solid #334155;border-top-color:#F59E0B;border-radius:50%;animation:sstc 1s linear infinite;vertical-align:-1px}@keyframes sstc{to{transform:rotate(360deg)}}
#ss-tc .tc-h{display:flex;align-items:center;gap:12px;margin-bottom:10px}#ss-tc .tc-s{flex:none;width:52px;height:52px;border-radius:50%;display:flex;align-items:center;justify-content:center;font:800 18px "Exo 2",sans-serif;color:#111}
#ss-tc .tc-h b{display:block;color:#fff;font-size:16px}#ss-tc .tc-h small{color:#94A3B8;font-size:12.5px}
#ss-tc ul{list-style:none;margin:0;padding:0}#ss-tc li{display:flex;gap:10px;padding:7px 0;border-top:1px solid rgba(255,255,255,.06)}#ss-tc li i{flex:none;font-style:normal;width:18px}
#ss-tc li b{color:#fff;font-weight:600}#ss-tc li span{color:#CBD5E1}#ss-tc .tc-top{margin:10px 0 0;padding:10px 12px;border-radius:10px;background:rgba(245,158,11,.08);border:1px solid rgba(245,158,11,.3)}
#ss-tc .tc-top ol{margin:4px 0 0 18px;padding:0}#ss-tc a.tc-fix{display:inline-block;margin-top:10px;padding:8px 14px;border-radius:10px;background:#F59E0B;color:#111;font-weight:700;text-decoration:none}
#ss-tc details{margin-top:8px;color:#94A3B8;font-size:12.5px}html.ss-lite #ss-tc.wt:before{animation:none}</style>
<script id="ss-tc-js">(function(){
var FIX=<?php echo wp_json_encode( $fix ); ?>,MIX=window.SSMIX||<?php echo (int) $mix; ?>,form,res=null;
function money(v){return window.ssMoney?window.ssMoney(v):'€'+v} /* visitor's currency (SSCUR) like mix-upsell.php */
/* reference tonal balance (band level vs the mean of six bands, dB) — measured on Solid Sound's own demos, 09.12.2026 */
var REF={techno:{sub:9,low:7.8,lowmid:-1.2,mid:-3.7,presence:-6.7,air:-5.2},melodic:{sub:9.9,low:8.7,lowmid:0,mid:-4.1,presence:-7.8,air:-6.6}};
var LU={techno:[-9,-7],melodic:[-11,-8],ambient:[-16,-12]};
var BN={sub:['Lots of sub (20–60 Hz)','Not much sub (20–60 Hz)'],low:['Heavy low end (60–250 Hz)','Thin low end (60–250 Hz)'],lowmid:['Muddy low-mids (250–800 Hz)','Hollow low-mids (250–800 Hz)'],mid:['Boxy mids (0.8–3 kHz)','Scooped mids (0.8–3 kHz)'],presence:['Harsh at 3–6 kHz','Dull at 3–6 kHz'],air:['Bright, hissy top (6–16 kHz)','Not much air (6–16 kHz)']};
function genre(){var t='';[].forEach.call(form.querySelectorAll('.ss-ap-genre select option:checked,.ss-ap-genre input:checked,.ss-ap-genre .select2-selection__choice,.ss-ap-genre .select2-selection__rendered'),function(x){t+=' '+(x.textContent||x.value||'')});t=t.toLowerCase();
 return /ambient|cinematic|piano|film|documentary|orchestral|chill/.test(t)?'ambient':/melodic|progressive|indie|afro|organic|deep/.test(t)?'melodic':'techno'}
function box(){var b=document.getElementById('ss-tc');if(!b){b=document.createElement('div');b.id='ss-tc';b.setAttribute('aria-live','polite');var w=form.querySelector('.ss-ff-c1')||form.querySelector('.ss-wm-drop')||form.querySelector('.ss-ap-key');if(!w)return null;w.appendChild(b)}return b}
function f1(v){return (v>0?'+':'')+(+v).toFixed(1)}
function rate(r,file){var g=genre(),it=[],lossy=/\.(mp3|m4a|ogg|aac)$/i.test(file.name||''),kb=r.duration?Math.round(file.size*8/r.duration/1000):0;
 function add(l,t,s){it.push({l:l,t:t,s:s})}
 /* 1. clipping / true peak */
 /* browsers clamp decoded MP3 to ±1, so flat tops in a lossy file only mean «hot», not proven clipping */
 if(r.clips>0&&lossy)add('yel','Hot master','Peaks hit full scale in '+r.clips+' place'+(r.clips>1?'s':'')+' — it may be clipping. Set the limiter ceiling to −1 dBTP (and check the WAV).');
 else if(r.clips>0)add('red','Clipping','The audio is cut flat at full scale in '+r.clips+' place'+(r.clips>1?'s':'')+'. Lower the master (or the limiter input) until it stops.');
 else if(r.tp_db>0)add('yel','Hot master',f1(r.tp_db)+' dBTP'+(lossy?' after MP3 decoding':'')+' — it can distort on phones and streaming. Set the limiter ceiling to −1 dBTP.');
 else if(r.tp_db>-1)add('yel','True peak '+f1(r.tp_db)+' dBTP','Keep it at −1 dBTP or lower for streaming.');
 else add('ok','No clipping','True peak '+f1(r.tp_db)+' dBTP.');
 /* 2. loudness */
 var t=LU[g];if(r.lufs<t[0]-1)add('yel','Quiet: '+r.lufs+' LUFS','For '+g+' demos '+t[0]+'…'+t[1]+' LUFS is usual — it will sound weaker next to other tracks.');
 else if(r.lufs>t[1]+1)add('yel','Very loud: '+r.lufs+' LUFS','Above '+t[1]+' LUFS the kick and drops lose punch. Ease the limiter a little.');
 else add('ok','Loudness '+r.lufs+' LUFS','Right for '+g+' (short-term max '+r.st_max+' LUFS).');
 /* 3. dynamics */
 if(r.plr<4)add('red','Over-compressed (PLR '+r.plr+' dB)','The peaks are crushed — back off the limiter / clipper by 2–3 dB.');
 else if(r.plr<6)add('yel','Squashed (PLR '+r.plr+' dB)','Little punch left between peaks and loudness. Try 1–2 dB less limiting.');
 else if(g!=='ambient'&&r.plr>16)add('yel','Very dynamic (PLR '+r.plr+' dB)','Sounds unmastered for '+g+'. A gentle master will make it hold up.');
 else add('ok','Dynamics fine','PLR '+r.plr+' dB, crest '+r.crest_db+' dB.');
 /* 4. tonal balance */
 var ref=REF[g],bad=[];if(ref)Object.keys(BN).forEach(function(k){var d=r.bands[k]-ref[k];if(Math.abs(d)>4)bad.push([Math.abs(d),BN[k][d>0?0:1]+' ('+f1(d)+' dB)'])});
 bad.sort(function(a,b){return b[0]-a[0]});
 if(!ref)add('ok','Tonal balance','Not compared — ambient and cinematic music varies too much.');else if(bad.length)add('yel','Tonal balance',bad.slice(0,2).map(function(x){return x[1]}).join('; ')+' — compared with well-mixed '+g+' tracks.');else add('ok','Tonal balance','Close to well-mixed '+g+' tracks.');
 /* 5. stereo */
 if(r.channels<2||r.side_db<-60)add('yel','Mono','Both channels are the same — fine for a demo, but a stereo master sounds wider.');
 else if(r.corr<0)add('red','Phase problem (correlation '+r.corr+')','Parts cancel in mono (club systems, phones). Check stereo wideners and flipped polarity.');
 else if(r.low_corr<0.8)add('yel','Stereo low end','Below 120 Hz the left and right differ — make the bass and kick mono there.');
 else if(r.corr<0.3)add('yel','Very wide','Correlation '+r.corr+' — check how it sounds in mono.');
 else if(r.side_db<-25)add('yel','Almost mono','Very narrow stereo image (side '+r.side_db+' dB). Pads and FX can go wider.');
 else add('ok','Stereo fine','Correlation '+r.corr+', bass mono-safe.');
 /* 6. other */
 var o=[];if(r.dc>0.003)o.push('DC offset — add a high-pass at 20–30 Hz');if(r.sil_start>2)o.push(r.sil_start+' s of silence at the start');if(r.sil_end>2)o.push(r.sil_end+' s of silence at the end');
 if(r.end_db>-25)o.push('ends abruptly — add a short fade out');if(r.duration<30)o.push('very short demo ('+Math.round(r.duration)+' s)');if(r.sr<44100)o.push('sample rate '+r.sr+' Hz — use 44.1 kHz or more');
 if(lossy&&kb&&kb<192)o.push('MP3 at ~'+kb+' kbps — export 320 kbps or WAV');
 if(o.length)add('yel','File',o.join('; ')+'.');else add('ok','File fine',Math.round(r.duration/60*10)/10+' min, '+(r.sr/1000)+' kHz'+(lossy&&kb?', ~'+kb+' kbps':'')+'.');
 var red=it.filter(function(x){return x.l==='red'}).length,yel=it.filter(function(x){return x.l==='yel'}).length,score=Math.max(0,100-25*red-8*yel);
 return {g:g,items:it,score:score,red:red,clip:r.clips>0&&!lossy}}
function show(q,r){var b=box();if(!b)return;b.className='';var col=q.score>=85?'#22c55e':q.score>=60?'#F59E0B':'#ef4444',ic={ok:'🟢',yel:'🟡',red:'🔴'};
 var top=q.items.filter(function(x){return x.l!=='ok'}).sort(function(a,b){return (a.l==='red'?0:1)-(b.l==='red'?0:1)}).slice(0,3);
 b.innerHTML='<div class="tc-h"><span class="tc-s" style="background:'+col+'">'+q.score+'</span><span><b>Track check: '+(q.score>=85?'sounds ready':q.score>=60?'good, a few things to polish':'needs work before release')+'</b><small>Measured in your browser · compared with '+q.g+' masters · a hint, not a rule</small></span></div>'
  +'<ul>'+q.items.map(function(x){return '<li><i>'+ic[x.l]+'</i><span><b>'+x.t+'</b> — '+x.s+'</span></li>'}).join('')+'</ul>'
  +(top.length?'<div class="tc-top"><b>Top tips</b><ol>'+top.map(function(x){return '<li>'+x.s+'</li>'}).join('')+'</ol></div>':'')
  +(q.red?'<a class="tc-fix" href="'+FIX+'" target="_blank" rel="noopener">Fix it with our mixing &amp; mastering'+(MIX?' (+'+money(MIX)+')':'')+' →</a>':'')
  +'<details><summary>Numbers</summary>LUFS '+r.lufs+' · short-term max '+r.st_max+' · true peak '+r.tp_db+' dBTP · PLR '+r.plr+' · crest '+r.crest_db+(r.channels>1?' · correlation '+r.corr+' · low-end correlation '+r.low_corr:'')+' · bands '+Object.keys(r.bands).map(function(k){return k+' '+r.bands[k]}).join(', ')+'</details>';
 var h=form.querySelector('input[name=ss_qa]');if(!h){h=document.createElement('input');h.type='hidden';h.name='ss_qa';form.appendChild(h)}
 h.value=JSON.stringify({score:q.score,lufs:r.lufs,tp:r.tp_db,plr:r.plr,corr:r.corr,items:q.items.map(function(x){return {l:x.l,t:x.t}})});res=q}
function run(buf,file){var b=box();if(!b||!window.SSAudio||!SSAudio.quality)return;b.className='wt';b.textContent='Checking your mix…';
 setTimeout(function(){var chs=[];for(var c=0;c<Math.min(2,buf.numberOfChannels);c++)chs.push(buf.getChannelData(c));var r;
  try{r=SSAudio.quality(chs,buf.sampleRate,{lite:document.documentElement.classList.contains('ss-lite')})}catch(e){b.className='';b.textContent='';return}
  show(rate(r,file),r)},80)}
function init(){form=document.getElementById('solid-sound-upload-form');if(!form||form.dataset.tc)return !!form;form.dataset.tc=1;
 document.addEventListener('ss:audio',function(e){if(e.detail)run(e.detail.buf,e.detail.file)});
 /* real clipping: ask once before sending (a hint, not a ban) */
 form.addEventListener('submit',function(e){if(!res||!res.clip||form.dataset.tcok)return;if(window.confirm('Your demo clips (the audio is cut flat at full scale). Customers will hear the distortion.\n\nSend it anyway?')){form.dataset.tcok=1}else{e.preventDefault();e.stopImmediatePropagation();var b=box();if(b)b.scrollIntoView({block:'center'})}},true);
 return true}
if(!init()){var mo=new MutationObserver(function(){requestAnimationFrame(function(){if(init())mo.disconnect()})});mo.observe(document.body,{childList:true,subtree:true});setTimeout(function(){mo.disconnect()},20000)}
})();</script>
	<?php
}, 61 );
