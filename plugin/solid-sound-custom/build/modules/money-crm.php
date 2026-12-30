<?php
/**
 * Solid CRM · Finances — /team/money/ (29.12.2026, owner: «у меня была гугл-таблица с финансами … курсы валют и т. д., добавим это тоже в CRM»).
 * Same idea as his sheet «Бізнес Дохід/Витрати»: one line = one operation (prepayment / payment / expense), amount in ₴, $ or €,
 * service, track, client, executor, days, executor's share; totals in ₴ / $ / € at today's rate.
 *  - Admins only (others: guests → sign-in, signed-in non-admins → the usual 404). noindex, never cached.
 *  - Data: option ss_money (array of rows, not autoloaded). Client names link to Solid CRM contacts (by name).
 *  - Rates: National Bank of Ukraine, fetched at most once a day when an admin opens the page (transient) — no cron, no per-visitor load.
 * Off: option ss_money_off = 1.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function ss_money_is() {
	$p = (string) wp_parse_url( (string) ( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_PATH );
	return (bool) preg_match( '#^/(?:en/)?team/money/?$#', $p );
}
function ss_money_rows() { $r = get_option( 'ss_money', array() ); return is_array( $r ) ? $r : array(); }
function ss_money_types() { return array( 'pre' => 'Предоплата', 'pay' => 'Оплата', 'exp' => 'Расход' ); }

/* UAH per 1 USD / EUR from the National Bank of Ukraine, cached for a day; last good value kept if the bank does not answer */
function ss_money_rates() {
	$r = get_transient( 'ss_money_rates' );
	if ( is_array( $r ) ) return $r;
	$r = get_option( 'ss_money_rates_last', array( 'USD' => 41.5, 'EUR' => 44.5, 'd' => '' ) );
	$res = wp_remote_get( 'https://bank.gov.ua/NBUStatService/v1/statdirectory/exchange?json', array( 'timeout' => 6 ) );
	if ( ! is_wp_error( $res ) && 200 === wp_remote_retrieve_response_code( $res ) ) {
		$j = json_decode( wp_remote_retrieve_body( $res ), true );
		if ( is_array( $j ) ) {
			foreach ( $j as $x ) if ( isset( $x['cc'], $x['rate'] ) && in_array( $x['cc'], array( 'USD', 'EUR' ), true ) ) { $r[ $x['cc'] ] = (float) $x['rate']; $r['d'] = (string) ( $x['exchangedate'] ?? '' ); }
			update_option( 'ss_money_rates_last', $r, false );
		}
	}
	set_transient( 'ss_money_rates', $r, 12 * HOUR_IN_SECONDS );
	return $r;
}
function ss_money_uah( $amt, $cur, $r ) { return (float) $amt * ( 'USD' === $cur ? $r['USD'] : ( 'EUR' === $cur ? $r['EUR'] : 1 ) ); }

add_action( 'init', function () {
	if ( is_admin() || wp_doing_ajax() || ! ss_money_is() ) return;
	if ( ! defined( 'DONOTCACHEPAGE' ) ) define( 'DONOTCACHEPAGE', true );
	nocache_headers(); header( 'X-Robots-Tag: noindex, nofollow', true );
	if ( get_option( 'ss_money_off' ) || ! current_user_can( 'manage_options' ) ) {
		if ( ! is_user_logged_in() && ! get_option( 'ss_money_off' ) ) { wp_safe_redirect( home_url( '/en/my-account/?ss_next=crm' ) ); exit; }
		add_filter( 'redirect_canonical', '__return_false' );
		return;
	}
	ss_money_render();
	exit;
}, 99 );

/* add / delete one operation (admin, same nonce as the CRM page) */
add_action( 'wp_ajax_ss_money', function () {
	if ( ! current_user_can( 'manage_options' ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_n'] ?? '' ) ), 'ss_money' ) ) wp_send_json_error( null, 403 );
	$rows = ss_money_rows();
	if ( ! empty( $_POST['del'] ) ) {
		$del = sanitize_key( wp_unslash( $_POST['del'] ) );
		$rows = array_values( array_filter( $rows, function ( $x ) use ( $del ) { return ( $x['id'] ?? '' ) !== $del; } ) );
		update_option( 'ss_money', $rows, false ); wp_send_json_success();
	}
	$g = function ( $k, $n = 200 ) { return mb_substr( sanitize_text_field( wp_unslash( $_POST[ $k ] ?? '' ) ), 0, $n ); };
	$t = $g( 't' ); $cur = $g( 'cur' ); $d = $g( 'd' );
	if ( ! isset( ss_money_types()[ $t ] ) || ! in_array( $cur, array( 'UAH', 'USD', 'EUR' ), true ) || ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $d ) ) wp_send_json_error( 'bad', 400 );
	$amt = abs( (float) str_replace( ',', '.', $g( 'amt' ) ) ); if ( 'exp' === $t ) $amt = -$amt;
	$row = array( 'id' => strtolower( wp_generate_password( 8, false ) ), 'd' => $d, 't' => $t, 'name' => $g( 'name' ), 'svc' => $g( 'svc' ), 'client' => $g( 'client' ), 'cur' => $cur, 'amt' => $amt,
		'who' => $g( 'who', 60 ), 'days' => (int) $g( 'days', 4 ), 'who_amt' => abs( (float) str_replace( ',', '.', $g( 'who_amt' ) ) ), 'note' => $g( 'note', 300 ) );
	/* owner 29.12: the employee gets 50 % of the projects he does — empty share = percent of the amount (default 50) */
	$pct = '' === $g( 'pct' ) ? 50 : max( 0, min( 100, (float) $g( 'pct' ) ) );
	if ( 'exp' !== $t && '' !== $row['who'] && ! $row['who_amt'] ) $row['who_amt'] = round( abs( $amt ) * $pct / 100, 2 );
	$row['pct'] = $pct;
	$rows[] = $row; update_option( 'ss_money', $rows, false );
	wp_send_json_success( $row );
} );

function ss_money_render() {
	$rows = ss_money_rows(); usort( $rows, function ( $a, $b ) { return strcmp( $b['d'], $a['d'] ); } );
	$r = ss_money_rates(); $types = ss_money_types();
	$names = get_posts( array( 'post_type' => 'ss_contact', 'post_status' => array( 'private', 'publish', 'draft' ), 'numberposts' => 500, 'fields' => 'ids', 'suppress_filters' => true ) );
	$cl = array(); foreach ( $names as $id ) $cl[ (string) get_post_field( 'post_title', $id ) ] = (int) $id;
	status_header( 200 ); header( 'Content-Type: text/html; charset=utf-8' );
	?><!DOCTYPE html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>Solid CRM · Финансы</title>
<style>
:root{--bg:#0b0b0b;--card:#141414;--line:#262626;--tx:#F4EFE8;--mut:#a8a29b;--acc:#E09900;--cta:#F59E0B;--grn:#22c55e;--red:#ef4444}
*{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--tx);font:15px/1.45 system-ui,-apple-system,"Segoe UI",Roboto,sans-serif}a{color:inherit;text-decoration:none}[hidden]{display:none!important}
.top{position:sticky;top:0;z-index:5;background:rgba(11,11,11,.94);border-bottom:1px solid var(--line);padding:12px 20px}.top-in{max-width:1180px;margin:0 auto;display:flex;flex-wrap:wrap;gap:8px 14px;align-items:center}
h1{font:700 20px/1 system-ui,sans-serif;margin:0}h1 b{color:var(--acc)}.back{color:var(--mut);font-size:13.5px;border:1px solid #333;border-radius:9px;padding:6px 10px}.rate{margin-left:auto;color:var(--mut);font-size:13px}
.wrap{max-width:1180px;margin:0 auto;padding:16px 20px 60px}
.help{padding:12px 14px;border-radius:14px;background:linear-gradient(180deg,#1d1606,#141414);border:1px solid rgba(224,153,0,.35);font-size:13.5px;color:#e7e2da;margin:0 0 14px}
.bar{display:flex;flex-wrap:wrap;gap:6px;align-items:center;margin:0 0 12px}.bar button{font:600 12.5px system-ui,sans-serif;border:1px solid #333;background:#101010;color:var(--mut);border-radius:999px;padding:6px 12px;cursor:pointer;min-height:32px}.bar button.on{border-color:var(--acc);background:#1d1606;color:var(--tx)}.bar b{font-size:12px;color:var(--mut);text-transform:uppercase;letter-spacing:.06em;margin-right:2px}
.kpi{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin:0 0 14px}.k{padding:12px 14px;border-radius:14px;background:var(--card);border:1px solid var(--line)}.k small{color:var(--mut);font-size:12.5px;display:block}.k b{display:block;font:700 24px/1.2 system-ui,sans-serif;margin-top:4px}.k.g b{color:#86efac}.k.r b{color:#fca5a5}.k.a b{color:var(--cta)}
.add{background:var(--card);border:1px solid var(--line);border-radius:14px;padding:12px;margin:0 0 14px}.add summary{cursor:pointer;font-weight:700;color:var(--cta);list-style:none}.add summary::-webkit-details-marker{display:none}
.f{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin-top:12px}.f label{font-size:12px;color:var(--mut)}.f input,.f select{width:100%;margin-top:4px;background:#0b0b0b;border:1px solid #333;border-radius:10px;color:var(--tx);padding:9px 10px;font:14px system-ui,sans-serif}.f .w2{grid-column:span 2}
.sv{margin-top:12px;background:var(--cta);border:0;color:#000;font-weight:700;border-radius:10px;padding:11px 18px;cursor:pointer;font-size:14px}
.ls{display:flex;flex-direction:column;gap:6px}.op{display:grid;grid-template-columns:92px 1fr auto 28px;gap:4px 12px;align-items:center;padding:10px 12px;border-radius:12px;background:var(--card);border:1px solid var(--line);border-left:4px solid var(--grn)}.op.exp{border-left-color:var(--red)}.op.pre{border-left-color:var(--cta)}
.op .dt{color:var(--mut);font-size:13px}.op .mn b{display:block;font-size:14.5px}.op .mn small{color:var(--mut);font-size:12.5px}.op .sm{text-align:right;font-weight:700;white-space:nowrap}.op .sm small{display:block;color:var(--mut);font-weight:400;font-size:12px}.op.exp .sm{color:#fca5a5}
.op .x{background:none;border:0;color:#666;font-size:18px;cursor:pointer}.op .x:hover{color:#fca5a5}.tg{font-size:11.5px;border-radius:6px;padding:2px 7px;background:#1f1f1f;color:#d6d3d1;margin-right:4px}
.empty{color:var(--mut);text-align:center;padding:30px}
@media(max-width:700px){.top{padding:10px 12px}.wrap{padding:12px}.kpi{grid-template-columns:1fr 1fr}.k b{font-size:19px}.f{grid-template-columns:1fr 1fr}.op{grid-template-columns:1fr auto 24px}.op .dt{grid-column:1/-1}}
</style></head><body>
<header class="top"><div class="top-in"><h1>Solid <b>CRM</b> · Финансы</h1><a class="back" href="<?php echo esc_url( home_url( '/team/crm/' ) ); ?>">← Клиенты</a>
<span class="rate">Курс НБУ<?php echo $r['d'] ? ' на ' . esc_html( $r['d'] ) : ''; ?>: $ <?php echo esc_html( number_format( $r['USD'], 2, ',', ' ' ) ); ?> ₴ · € <?php echo esc_html( number_format( $r['EUR'], 2, ',', ' ' ) ); ?> ₴</span></div></header>
<main class="wrap">
<p class="help">Доходы — оплаты и предоплаты, расходы — всё, что потратили. Если указать исполнителя, ему сразу считается 50 % (долю можно поменять у операции), и это вычитается из того, что остаётся нам. Как в твоей таблице: одна строка = одна операция. Нажми «＋ Добавить операцию», выбери предоплату, оплату или расход, впиши сумму в ₴, $ или € — итоги ниже сами пересчитаются по сегодняшнему курсу. Заказчик подтягивается из базы клиентов.</p>
<div class="bar" id="mon"><b>Месяц:</b></div>
<div class="bar" id="cur"><b>Показывать в:</b><button type="button" data-c="EUR" class="on">€</button><button type="button" data-c="USD">$</button><button type="button" data-c="UAH">₴</button></div>
<div class="bar" id="ded"><b>Прибыль:</b><button type="button" data-x="1" class="on">С вычетом сотрудника</button><button type="button" data-x="0">Без вычета</button></div>
<p id="whob" class="help" style="margin:0 0 14px" hidden></p>
<section class="kpi"><div class="k g"><small>Доходы (оплаты + предоплаты)</small><b id="kin">0</b></div><div class="k r"><small>Расходы</small><b id="kex">0</b></div><div class="k"><small>Сотруднику к выплате</small><b id="kwho">0</b></div><div class="k a"><small id="knl">Прибыль</small><b id="knet">0</b></div></section>
<details class="add"><summary>＋ Добавить операцию</summary><form id="af" autocomplete="off"><div class="f">
<label>Дата<input type="date" name="d" required value="<?php echo esc_attr( current_time( 'Y-m-d' ) ); ?>"></label>
<label>Вид<select name="t"><?php foreach ( $types as $k => $l ) echo '<option value="' . esc_attr( $k ) . '"' . selected( 'pay', $k, false ) . '>' . esc_html( $l ) . '</option>'; ?></select></label>
<label>Сумма<input name="amt" inputmode="decimal" required placeholder="0"></label>
<label>Валюта<select name="cur"><option value="EUR">€ евро</option><option value="USD">$ доллар</option><option value="UAH">₴ гривна</option></select></label>
<label class="w2">Услуга<input name="svc" list="svcs" placeholder="Ghost, Mixing, Install Ableton…"></label>
<label class="w2">Название / трек<input name="name" placeholder="Rainbow"></label>
<label class="w2">Заказчик<input name="client" list="cls" placeholder="Начни вводить имя"></label>
<label>Исполнитель<input name="who" list="whos" placeholder="Євген"></label>
<label>Дней<input name="days" inputmode="numeric"></label>
<label>Доля исполнителя, %<input name="pct" inputmode="decimal" value="50"></label>
<label>Или сумма исполнителю<input name="who_amt" inputmode="decimal" placeholder="пусто = по доле"></label>
<label class="w2" style="grid-column:span 4">Заметка<input name="note" maxlength="300"></label></div>
<button class="sv" type="submit">Сохранить</button> <span id="am" style="color:var(--mut);font-size:13px"></span></form></details>
<datalist id="cls"><?php foreach ( array_keys( $cl ) as $n ) echo '<option value="' . esc_attr( $n ) . '">'; ?></datalist>
<datalist id="svcs"><?php foreach ( array( 'Ghost', 'Mixing', 'Mastering', 'Mix + Master', 'Remake', 'Remix', 'Install Ableton 12', 'Таргет', 'Хостинг', 'Домен' ) as $n ) echo '<option value="' . esc_attr( $n ) . '">'; ?></datalist>
<datalist id="whos"><option value="Євген"></datalist>
<div class="ls" id="ls"></div>
</main>
<script>(function(){var R=<?php echo wp_json_encode( array( 'USD' => $r['USD'], 'EUR' => $r['EUR'], 'UAH' => 1 ) ); ?>,ROWS=<?php echo wp_json_encode( array_values( $rows ) ); ?>,CL=<?php echo wp_json_encode( $cl ); ?>,CRM=<?php echo wp_json_encode( home_url( '/team/crm/' ) ); ?>,
A=<?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>,N=<?php echo wp_json_encode( wp_create_nonce( 'ss_money' ) ); ?>,T=<?php echo wp_json_encode( $types ); ?>,SY={EUR:'€',USD:'$',UAH:'₴'},cur=localStorage.getItem('ss_money_cur')||'EUR',mon='',ded=localStorage.getItem('ss_money_ded')!=='0';
function uah(a,c){return(+a||0)*R[c||'UAH']}function fm(v,c){return(v<0?'−':'')+SY[c]+' '+Math.abs(v).toLocaleString('ru-RU',{maximumFractionDigits:c==='UAH'?0:2})}
function esc(t){return String(t||'').replace(/[&<>"]/g,function(c){return{'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]})}
function months(){var m={};ROWS.forEach(function(r){m[r.d.slice(0,7)]=1});var b=document.getElementById('mon'),k=Object.keys(m).sort().reverse(),nm=['','Январь','Февраль','Март','Апрель','Май','Июнь','Июль','Август','Сентябрь','Октябрь','Ноябрь','Декабрь'];
 b.innerHTML='<b>Месяц:</b><button type="button" data-m="" class="'+(mon?'':'on')+'">Все</button>'+k.map(function(x){return'<button type="button" data-m="'+x+'" class="'+(mon===x?'on':'')+'">'+nm[+x.slice(5)]+' '+x.slice(0,4)+'</button>'}).join('')}
function draw(){var L=ROWS.filter(function(r){return!mon||r.d.slice(0,7)===mon}).sort(function(a,b){return a.d<b.d?1:-1}),inn=0,ex=0,who=0;
 L.forEach(function(r){var u=uah(r.amt,r.cur);if(r.t==='exp')ex+=u;else inn+=u;who+=uah(r.who_amt,r.cur)});
 var c=function(u){return fm(u/R[cur],cur)};document.getElementById('kin').textContent=c(inn);document.getElementById('kex').textContent=c(ex);document.getElementById('kwho').textContent=c(who);document.getElementById('knet').textContent=c(inn+ex-(ded?who:0));document.getElementById('knl').textContent=ded?'Прибыль (доходы − расходы − сотруднику)':'Прибыль без вычета (доходы − расходы)';
 [].forEach.call(document.querySelectorAll('#ded button'),function(b){b.classList.toggle('on',(b.dataset.x==='1')===ded)});
 var per={},pn={},nm=['','январь','февраль','март','апрель','май','июнь','июль','август','сентябрь','октябрь','ноябрь','декабрь'];L.forEach(function(r){if(r.who&&+r.who_amt){per[r.who]=(per[r.who]||0)+uah(r.who_amt,r.cur);pn[r.who]=(pn[r.who]||0)+1}});var pk=Object.keys(per),wb=document.getElementById('whob');wb.hidden=!pk.length;
 wb.innerHTML=pk.map(function(k){return'<b style="font-size:16px">'+esc(k)+'</b> '+(mon?'за '+nm[+mon.slice(5)]+' '+mon.slice(0,4):'за всё время')+': к выплате <b style="color:var(--cta);font-size:16px">'+c(per[k])+'</b> · проектов: '+pn[k]}).join('<br>')+(mon?'':'<br><span style="color:var(--mut)">Выбери месяц сверху — покажу сумму за месяц.</span>');
 document.getElementById('ls').innerHTML=L.map(function(r){var cl=r.client?(CL[r.client]?'<a href="'+CRM+'?q='+encodeURIComponent(r.client)+'" style="color:var(--cta)">'+esc(r.client)+'</a>':esc(r.client)):'';
  return'<div class="op '+r.t+'"><span class="dt">'+r.d.split('-').reverse().join('.')+'</span><div class="mn"><b><span class="tg">'+esc(T[r.t])+'</span>'+esc(r.svc||'')+(r.name?' · '+esc(r.name):'')+'</b><small>'+[cl,r.who?('исполнитель '+esc(r.who)+(r.days?' · '+r.days+' дн.':'')+(r.who_amt?' · '+fm(+r.who_amt,r.cur):'')):'',esc(r.note)].filter(Boolean).join(' · ')+'</small></div><div class="sm">'+fm(+r.amt,r.cur)+(r.cur!==cur?'<small>≈ '+c(uah(r.amt,r.cur))+'</small>':'')+'</div><button type="button" class="x" data-del="'+esc(r.id)+'" title="Удалить">×</button></div>'}).join('')||'<p class="empty">Операций пока нет</p>';
 [].forEach.call(document.querySelectorAll('#cur button'),function(b){b.classList.toggle('on',b.dataset.c===cur)})}
function post(d,ok){var f=new FormData();for(var k in d)f.append(k,d[k]);f.append('action','ss_money');f.append('_n',N);return fetch(A,{method:'POST',credentials:'same-origin',body:f}).then(function(r){return r.json()}).then(function(j){if(!j||!j.success)throw 0;ok(j.data)})}
document.addEventListener('click',function(e){var b=e.target.closest('[data-m]');if(b){mon=b.dataset.m;months();draw();return}
 b=e.target.closest('[data-x]');if(b){ded=b.dataset.x==='1';localStorage.setItem('ss_money_ded',ded?'1':'0');draw();return}
 b=e.target.closest('[data-c]');if(b){cur=b.dataset.c;localStorage.setItem('ss_money_cur',cur);draw();return}
 b=e.target.closest('[data-del]');if(b&&confirm('Удалить эту операцию?')){var id=b.dataset.del;post({del:id},function(){ROWS=ROWS.filter(function(r){return r.id!==id});months();draw()}).catch(function(){alert('Не удалилось, попробуй ещё раз')})}});
document.getElementById('af').addEventListener('submit',function(e){e.preventDefault();var f=e.target,d={};[].forEach.call(f.elements,function(x){if(x.name)d[x.name]=x.value});var m=document.getElementById('am');m.textContent='Сохраняю…';
 post(d,function(row){ROWS.push(row);f.amt.value='';f.name.value='';f.note.value='';f.who_amt.value='';f.days.value='';m.textContent='Сохранено ✓';months();draw()}).catch(function(){m.textContent='Не сохранилось — проверь дату и сумму'})});
months();draw()})();</script>
<?php echo function_exists( 'ss_team_i18n' ) ? ss_team_i18n() : ''; /* 30.12: RU / UA / FR / EN */ ?>
</body></html>
<?php
}
