#!/usr/bin/env python3
"""«Каждый товар во всех своих местах» (19.12.2026, владелец через «Задачи»: трека WavaChop не было во вкладке Music на главной).
Только чтение, только HTML/JSON по curl-подобным запросам, без браузера, ~20 запросов, пауза 2 с между ними, ?nc= мимо кэша.
Места для каждого опубликованного товара:
  home  — вкладка главной по формату (Music / Templates / Presets): первые 4 карточки этого формата в window.SS_CATALOG;
  fmt   — страница формата: /en/music/, /en/templates/, /en/presets/;
  all   — /en/all-products/;
  new   — слайдер «What's new» на /en/all-products/ (только для N самых новых товаров, N = число слайдов);
  find  — поиск по названию /?s=<название>&post_type=product;
  store — страница автора /store/<автор>/ (только товары авторов, не владельца).
Отчёт: reports/authors/placements.md. Код выхода 1, если есть хоть одно ❌ (сводка daily-digest покажет ❌).
"""
import html, json, os, re, sys, time, urllib.error, urllib.parse, urllib.request

SITE = os.environ.get('SITE', 'https://solid-sound.net').rstrip('/')
OUT = os.environ.get('OUT', 'reports/authors')
OWNER_IDS = {int(x) for x in os.environ.get('OWNER_IDS', '1,6,7').split(',') if x.strip()}
UA = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Safari/537.36 SolidSoundQA/1.0'
NREQ = [0]


def get(path):
    url = path if path.startswith('http') else SITE + path
    url += ('&' if '?' in url else '?') + 'nc=' + str(int(time.time() * 1000) % 10 ** 9)
    for i in range(3):
        NREQ[0] += 1
        time.sleep(2)
        try:
            req = urllib.request.Request(urllib.parse.quote(url, safe=':/?&=%#+,;@~'), headers={'User-Agent': UA})
            with urllib.request.urlopen(req, timeout=60) as r:
                return r.status, r.read().decode('utf8', 'ignore')
        except urllib.error.HTTPError as e:
            if e.code in (429, 502, 503) and i < 2:
                time.sleep(15 * (i + 1)); continue
            return e.code, ''
        except Exception:
            if i < 2:
                time.sleep(10); continue
            return 0, ''
    return 0, ''


def js(body):
    """JSON from a REST answer, even if PHP printed a warning before it."""
    i = min([x for x in (body.find('['), body.find('{')) if x >= 0] or [0])
    return json.loads(body[i:])


def group(fmt_slugs):
    return 'presets' if 'presets' in fmt_slugs else ('music' if 'music' in fmt_slugs else 'templates')


def main():
    os.makedirs(OUT, exist_ok=True)
    st, b = get('/wp-json/wp/v2/product?per_page=100&status=publish&_fields=id,slug,link,author,date,title,product-format')
    st2, b2 = get('/wp-json/wp/v2/product-format?per_page=100&_fields=id,slug')
    try:
        prods = js(b); fmts = {t['id']: t['slug'] for t in js(b2)}
    except Exception:
        open(f'{OUT}/placements.md', 'w').write(f'# Товары по местам\n\n❌ Сайт не отдал список товаров (коды {st}/{st2}).\n')
        print('rest failed', st, st2); return 1
    for p in prods:
        p['name'] = html.unescape(re.sub('<[^>]+>', '', (p.get('title') or {}).get('rendered', '')))
        p['g'] = group([fmts.get(x, '') for x in p.get('product-format') or []])
        p['path'] = '/product/' + p['slug'] + '/'

    # home: the catalog the page renders tabs from
    _, home = get('/en/')
    m = re.search(r'window\.SS_CATALOG=(\[.*?\]);</script>', home)
    cat = json.loads(m.group(1)) if m else []
    tabs = {}
    for c in cat:
        tabs.setdefault(c.get('t'), [])
        if len(tabs[c['t']]) < 4:
            tabs[c['t']].append(int(c.get('pid') or 0))
    pages = {g: get('/en/' + g + '/')[1] for g in ('music', 'templates', 'presets')}
    _, allp = get('/en/all-products/')
    m2 = re.search(r'id="ssn".*?(?=<section|<footer|$)', allp, re.S)
    ssn = m2.group(0) if m2 else ''
    nm = re.search(r'ssn-n">1 / (\d+)', allp)
    n_new = int(nm.group(1)) if nm else 0
    newest = {p['id'] for p in sorted(prods, key=lambda p: p.get('date', ''), reverse=True)[:n_new]}
    stores = {}
    for a in {p['author'] for p in prods if p.get('author') not in OWNER_IDS}:
        _, ub = get(f'/wp-json/wp/v2/users/{a}?_fields=link')
        try:
            link = js(ub).get('link', '')
        except Exception:
            link = ''
        stores[a] = (link, get(link)[1] if link else '')

    cols = ['home', 'fmt', 'all', 'new', 'find', 'store']
    rows, bad = [], 0
    for p in prods:
        has = lambda h: bool(h) and (p['path'] in h or p['path'].replace('/', '\\/') in h)
        r = {'home': '✅' if p['id'] in tabs.get(p['g'], []) else '❌',
             'fmt': '✅' if has(pages[p['g']]) else '❌',
             'all': '✅' if has(allp) else '❌',
             'new': ('✅' if has(ssn) else '❌') if p['id'] in newest else '—'}
        _, sb = get('/?s=' + urllib.parse.quote(p['name']) + '&post_type=product')
        r['find'] = '✅' if has(sb) else '❌'
        if p.get('author') in OWNER_IDS:
            r['store'] = '—'
        else:
            link, h = stores.get(p['author'], ('', ''))
            r['store'] = ('✅' if has(h) else '❌') if link else '❌ нет страницы'
        # a format with more than 4 products cannot show them all in its home tab — not an error
        if r['home'] == '❌' and sum(1 for q in prods if q['g'] == p['g']) > 4:
            r['home'] = '— (в формате > 4)'
        bad += sum(1 for c in cols if r[c].startswith('❌'))
        rows.append((p, r))
    L = [f'# Товары по местам ({time.strftime("%Y-%m-%d %H:%M UTC", time.gmtime())})', '',
         f'Товаров: {len(prods)} · запросов: {NREQ[0]} · ❌: {bad}', '',
         'home — вкладка главной по формату · fmt — /music/ /templates/ /presets/ · all — /all-products/ · '
         'new — «What\'s new» (только самые новые) · find — поиск по названию · store — страница автора', '',
         '| Товар | Формат | ' + ' | '.join(cols) + ' |', '|---|---|' + '---|' * len(cols)]
    for p, r in sorted(rows, key=lambda x: -sum(1 for c in cols if x[1][c].startswith('❌'))):
        L.append(f"| [{p['name']}]({p['link']}) | {p['g']} | " + ' | '.join(r[c] for c in cols) + ' |')
    open(f'{OUT}/placements.md', 'w', encoding='utf8').write('\n'.join(L) + '\n')
    print('\n'.join(L))
    return 1 if bad else 0


if __name__ == '__main__':
    sys.exit(main())
