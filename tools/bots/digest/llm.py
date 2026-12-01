# Meaning part of the digest by a LOCAL free model in GitHub Actions (Analyst, 01.12.2026; owner: no Claude limits on digests).
# Ollama on CPU + Qwen2.5-3B-Instruct (Q4). Fixed prompt, strict JSON schema -> tmp/digest-llm.json. Max 10 videos a day, time-boxed.
# Facts (speech, on-screen text, cuts, tempo, numbers) come from transcribe.py — pure code. Node (digest.js render) validates the JSON
# and falls back to rules if the answer is bad.
import json, os, re, sys, time, urllib.request

ROOT = os.path.join(os.path.dirname(__file__), '..', '..', '..')
TMP = os.path.join(ROOT, 'tmp')
MODEL = os.environ.get('LLM_MODEL', 'qwen2.5:3b')
URL = 'http://127.0.0.1:11434/api/chat'
DEADLINE = time.time() + 15 * 60
queue = json.load(open(os.path.join(TMP, 'digest-queue.json')))[:10]
text = json.load(open(os.path.join(TMP, 'digest-text.json'))) if os.path.exists(os.path.join(TMP, 'digest-text.json')) else {}

SYSTEM = """You analyse short music videos (Reels/Shorts) for Solid Sound, a studio whose clients are ARTISTS and DJs
(topics: record labels and demos, releases, promo, bookings, first track, money and royalties, scams and contracts, DJs who produce, DJ sets, label-ready mixes).
Given FACTS about someone else's video, answer ONLY with JSON matching the schema:
- technique: in Russian, 1 sentence: the hook technique of the first 3 seconds (question, number, comparison A/B, warning, POV, secret, result first...).
- why: in Russian, 1-2 sentences: why it holds attention (use the facts: length, cuts, tempo, numbers).
- topic: OUR new video for artists/DJs in English, format of our reference "Why labels ignore your demo — 3 mistakes":
  title (short, "Why ... — 3 mistakes" / "3 signs ..." style, NEW, about artists/DJs, not about the original video),
  points: exactly 3 short points (max 8 words each), hook: first 2 seconds line using the SAME technique as the original but our own words.
Never copy phrases from the original. Never use the word "template". No prices."""

SCHEMA = {"type": "object", "required": ["technique", "why", "topic"], "properties": {
  "technique": {"type": "string"}, "why": {"type": "string"},
  "topic": {"type": "object", "required": ["title", "points", "hook"], "properties": {
    "title": {"type": "string"}, "points": {"type": "array", "items": {"type": "string"}, "minItems": 3, "maxItems": 3}, "hook": {"type": "string"}}}}}

def words(s, n): return ' '.join(str(s or '').split()[:n])

def facts(c, t):
    segs = t.get('segments') or []
    if t.get('vtt') and os.path.exists(t['vtt']):
        segs = [{'s': 0, 't': re.sub(r'<[^>]+>', '', l)} for l in open(t['vtt'], encoding='utf8').read().split('\n') if l and '-->' not in l and not l.startswith(('WEBVTT', 'Kind:', 'Language:'))]
    frames = t.get('frames') or []
    return '\n'.join([
        f"Title: {words(c.get('title'), 25)}",
        f"Description: {words(c.get('desc'), 40)}",
        f"Length: {t.get('dur') or c.get('dur') or 'unknown'} s; cuts: {t.get('cuts', 'unknown')}",
        f"Numbers: views {c.get('views', 'n/a')}, views/day {c.get('perDay', 'n/a')}, likes {c.get('likes')}, comments {c.get('comments')}",
        f"Speech first 3 s: {words(' '.join(s['t'] for s in segs if s.get('s', 0) < 3), 20) or 'none'}",
        f"On screen first 3 s: {words(' '.join(f['text'] for f in frames if f['s'] < 3 and f.get('text')), 15) or 'none'}",
        f"Speech (start): {words(' '.join(s['t'] for s in segs), 80) or 'none'}",
        f"On screen (all): {words(' / '.join(dict.fromkeys(f['text'] for f in frames if f.get('text'))), 40) or 'none'}",
    ])

out = {}
for c in queue:
    if time.time() > DEADLINE: print('time limit reached', file=sys.stderr); break
    body = json.dumps({'model': MODEL, 'stream': False, 'format': SCHEMA, 'options': {'temperature': 0.3, 'num_ctx': 4096},
                       'messages': [{'role': 'system', 'content': SYSTEM}, {'role': 'user', 'content': 'FACTS:\n' + facts(c, text.get(c['id'], {}))}]}).encode()
    try:
        r = urllib.request.urlopen(urllib.request.Request(URL, body, {'Content-Type': 'application/json'}), timeout=300)
        out[c['id']] = json.loads(json.loads(r.read())['message']['content'])
    except Exception as e:
        out[c['id']] = {'error': str(e)[:120]}
    print(c['id'], 'ok' if 'error' not in out[c['id']] else out[c['id']]['error'], file=sys.stderr)

json.dump(out, open(os.path.join(TMP, 'digest-llm.json'), 'w'), ensure_ascii=False, indent=1)
print('llm:', len(out))
