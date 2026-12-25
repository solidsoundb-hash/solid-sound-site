#!/usr/bin/env python3
"""Черновик вики (docs/wiki-drafts/*.md) -> HTML страницы вики в формате .ssa + JSON-LD.

python3 tools/wiki-md2html.py <draft.md> <lang en|ua|de> <slug> "<kick label>" <out.html> [date]
Стиль берётся из site-content/wiki-mixing-vs-mastering/draft-en.html (блок <style>).
Ссылки на товары/услуги получают UTM (campaign = slug), внешние — rel=nofollow.
"""
import html, json, re, sys
import markdown

src, lang, slug, kick, out = sys.argv[1:6]
date = sys.argv[6] if len(sys.argv) > 6 else '2026-12-25'
BASE = {'en': '/en/wiki/', 'ua': '/ua/wiki-ua/', 'de': '/de/wiki-de/'}[lang]
URL = 'https://solid-sound.net' + BASE + slug + '/'
SHORT = {'en': 'Short answer:', 'ua': 'Коротко:', 'de': 'Kurze Antwort:'}[lang]
FAQ_H = re.compile(r'^## (FAQ|Häufige Fragen|Часті питання|Поширені питання)\s*$', re.M)
SRC_P = re.compile(r'^(?:---\s*$|\**(Sources|Quellen|Джерела)\b[^:\n]*:)', re.M)  # источники: строка Sources:/Quellen… или блок после ---

raw = open(src, encoding='utf-8').read()
head = re.search(r'<!--(.*?)-->', raw, re.S).group(1)
body = re.sub(r'<!--.*?-->', '', raw, count=1, flags=re.S).strip()
desc = re.search(r'Description \(≤155\):\s*(.+)', head).group(1).strip()
title = re.search(r'Title \(≤60\):\s*(.+)', head).group(1).strip()
assert '[check]' not in body and '[link' not in body, 'в тексте остались [check]/[link]'

h1 = re.search(r'^# (.+)$', body, re.M).group(1).strip()
body = re.sub(r'^# .+\n', '', body, count=1, flags=re.M).strip()

# Sources
srcline = ''
m = SRC_P.search(body)
if m:
    srcline = re.sub(r'^---\s*', '', body[m.start():]).strip()
    body = body[:m.start()].strip()

# FAQ
faq = []
m = FAQ_H.search(body)
faq_title = 'FAQ'
if m:
    faq_title = m.group(1)
    ftxt = body[m.end():].strip()
    body = body[:m.start()].strip()
    if re.search(r'^### ', ftxt, re.M):
        for part in re.split(r'^### ', ftxt, flags=re.M)[1:]:
            q, _, a = part.partition('\n')
            faq.append((q.strip(), a.strip()))
    else:
        for blk in re.split(r'\n\s*\n', ftxt):
            mm = re.match(r'\*\*(.+?)\*\*\s*\n(.+)', blk.strip(), re.S)
            if mm:
                faq.append((mm.group(1).strip(), mm.group(2).strip()))
    assert len(faq) >= 3, 'FAQ не распознан'

md = markdown.Markdown(extensions=['tables'])
def lists_fix(t):  # список сразу после строки текста -> пустая строка перед ним
    return re.sub(r'(?m)^([^\n\-*|#\d][^\n]*)\n(?=(?:- |\* |\d+\. ))', r'\1\n\n', t)
body = lists_fix(body)
def conv(t):
    md.reset()
    return md.convert(t)

def plain(t):
    t = re.sub(r'\[([^\]]+)\]\([^)]+\)', r'\1', t)
    t = re.sub(r'\*\*?([^*]+)\*\*?', r'\1', t)
    t = re.sub(r'`([^`]+)`', r'\1', t)
    return re.sub(r'\s+', ' ', t).strip()

COMMERCIAL = re.compile(r'^/(?:[a-z]{2}/)?(product/|free/|free-demo-feedback/|services-prices/|studio-calculator/|all-products/)')
def fix_links(h, content='inline'):
    def rep(mm):
        href = html.unescape(mm.group(1))
        if href.startswith('https://solid-sound.net'):
            href = href[len('https://solid-sound.net'):] or '/'
            if COMMERCIAL.match(href) and 'utm_' not in href:
                sep = '&' if '?' in href else '?'
                href += f'{sep}utm_source=wiki&utm_medium=article&utm_campaign={slug}&utm_content={content}'
            return f'<a href="{html.escape(href)}">'
        if href.startswith('http'):
            return f'<a href="{html.escape(href)}" rel="nofollow noopener">'
        return f'<a href="{html.escape(href)}">'
    return re.sub(r'<a href="([^"]+)">', rep, h)

# short answer = first paragraph
paras = body.split('\n\n', 1)
first = paras[0].strip()
rest = paras[1] if len(paras) > 1 else ''
first = re.sub(r'^\*\*[^*]+:\*\*\s*', '', first)
short_html = conv(first)[3:-4]  # strip <p></p>
short_plain = plain(first)

main_html = conv(rest)
main_html = main_html.replace('<table>', '<table class="fix">')
def step_text(t):  # шаг одной строкой: вся секция без таблиц, не длиннее ~320 знаков
    blocks = [b.strip() for b in re.split(r'\n\s*\n', t.strip()) if b.strip()]
    out = []
    for i, b in enumerate(blocks):
        if b.startswith('|'): continue
        nxt = blocks[i+1] if i+1 < len(blocks) else ''
        if b.endswith(':') and (nxt.startswith('|') or not nxt):
            b = re.sub(r'(?:^|(?<=[.!?] ))[^.!?]*:$', '', b).strip()
            if not b: continue
        b = re.sub(r'^\*\*[^*]+[.!]\*\*\s*', '', b)  # подзаголовок-абзац «**Start with…**» в шаг не берём
        out.append(plain(re.sub(r'(?m)^(?:[-*]|\d+\.) ', '', b)))
    t = ' '.join(out)
    if len(t) > 320:
        cut = t[:320]  # граница предложения, но не после сокращений (ca., z. B., e.g.)
        ends = [m.end() - 1 for m in re.finditer(r'(?<!\bca)(?<!\bz)(?<!\bB)(?<!\bg)(?<!\bi\.e)(?<!\bvs)(?<!\busw)[.!?] ', cut)]
        i = ends[-1] - 1 if ends else -1
        t = cut[:i+1] if i > 80 else cut.rsplit(' ', 1)[0] + '…'
    while True:  # не заканчивать вопросом или подводкой с двоеточием
        m = re.search(r'(?<=[.!]) [^.!?]*[?:]$', t)
        if not m or m.start() < 80: break
        t = t[:m.start()]
    return t
# HowTo steps: H3 that look like steps
steps = []
for mm in re.finditer(r'^### ([^\n]+)\n+(.+?)(?=\n#{2,3} |\Z)', rest, re.M | re.S):
    name = mm.group(1).strip()
    if re.match(r'(\d+\.|Step \d+:|Schritt \d+:|Крок \d+)', name):
        steps.append({'@type': 'HowToStep', 'name': plain(re.sub(r'^(\d+\.|Step \d+:|Schritt \d+:|Крок \d+[.:])\s*', '', name)), 'text': step_text(mm.group(2))})

faq_html = ''
if faq:
    faq_html = f'<h2 id="faq">{html.escape(faq_title)}</h2>\n' + '\n'.join(
        f'<details><summary>{html.escape(q)}</summary>{conv(a)}</details>' for q, a in faq)
src_html = ''
if srcline:
    src_html = '\n'.join(conv(l).strip().replace('<p>', '<p class="src">', 1) for l in srcline.split('\n') if l.strip())

style = re.search(r'<style>.*?</style>', open('site-content/wiki-mixing-vs-mastering/draft-en.html', encoding='utf-8').read(), re.S).group(0)
art = (f'<article class="ssa">\n<span class="kick">{html.escape(kick)}</span>\n<h1>{html.escape(h1)}</h1>\n'
       f'<div class="box or"><b>{SHORT}</b> {short_html}</div>\n{main_html}\n{faq_html}\n{src_html}\n</article>')
art = fix_links(art)

graph = [{'@type': 'Article', 'headline': h1, 'author': {'@type': 'Organization', 'name': 'Solid Sound', 'url': 'https://solid-sound.net/'},
          'publisher': {'@type': 'Organization', 'name': 'Solid Sound'}, 'inLanguage': {'ua': 'uk'}.get(lang, lang), 'description': desc,
          'datePublished': date, 'dateModified': date, 'mainEntityOfPage': URL}]
if faq:
    graph.append({'@type': 'FAQPage', 'mainEntity': [{'@type': 'Question', 'name': q, 'acceptedAnswer': {'@type': 'Answer', 'text': plain(a)}} for q, a in faq]})
if len(steps) >= 3:
    graph.append({'@type': 'HowTo', 'name': h1, 'step': steps})
ld = '<script type="application/ld+json">' + json.dumps({'@context': 'https://schema.org', '@graph': graph}, ensure_ascii=False) + '</script>'
open(out, 'w', encoding='utf-8').write(style + '\n' + art + ld)
json.dump({'title': title, 'description': desc, 'h1': h1, 'url': URL, 'faq': len(faq), 'steps': len(steps), 'short_words': len(short_plain.split()), 'bytes': len((style + art + ld).encode())},
          sys.stdout, ensure_ascii=False)
print()
