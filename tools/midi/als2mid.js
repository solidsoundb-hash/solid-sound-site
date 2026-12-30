#!/usr/bin/env node
/* MIDI packs from our Ableton templates (30.12.2026, owner via «Задачи»). Runs ONLY in the GitHub Action «MIDI packs» — never on the
 * hosting (CPU limit) and never with artifacts: the repository is public and the templates are paid, so nothing is uploaded as an
 * artifact and no file content is printed. Flow:
 *   1. FTP: get each template zip from solid-sound.net/ss-paid-files (outside the web root) — list in tools/midi/products.json;
 *   2. unzip the .als (gzip XML), read the tempo and every MIDI track except drums; one .mid per part with the arrangement clips
 *      in place: «<Template> — <Part> — <Key> — <BPM> BPM.mid»;
 *   3. a pack per template + one free sampler (1–2 parts from each template), README inside;
 *   4. FTP: upload to ss-paid-files/midi/ (still outside the web root) + packs.json for the site (modules/midi-packs.php makes DRAFT
 *      products from it — no price; the owner sets prices and publishes).
 * Usage: node tools/midi/als2mid.js [--local <dir with zips>]   (env FTP_HOST / FTP_USER / FTP_PASS for the FTP mode)
 */
'use strict';
const fs = require('fs'), path = require('path'), zlib = require('zlib'), os = require('os'), cp = require('child_process');
const CFG = JSON.parse(fs.readFileSync(path.join(__dirname, 'products.json'), 'utf8'));
const WORK = fs.mkdtempSync(path.join(os.tmpdir(), 'midi-'));
const OUT = path.join(WORK, 'out'); fs.mkdirSync(OUT);
const local = (() => { const i = process.argv.indexOf('--local'); return i > 0 ? process.argv[i + 1] : ''; })();
const sh = (cmd, args, opt) => cp.execFileSync(cmd, args, Object.assign({ stdio: ['ignore', 'pipe', 'pipe'], maxBuffer: 1 << 30 }, opt || {}));
const ftp = (op, a, b) => sh('python3', [path.join(__dirname, '..', 'ftp_sync.py'), op, a, b].filter(Boolean), { env: process.env });

/* ---------- .als → tracks ---------- */
const attr = (s, name) => { const m = s.match(new RegExp('<' + name + '\\s+Value="([^"]*)"')); return m ? m[1] : ''; };
const DRUM = /\b(kick|bd|hat|hh|hihat|hi-hat|clap|snare|sd|perc|drum|ride|crash|cymbal|tom|shaker|rim|fx|riser|noise|impact|sweep|vox|vocal|top|loop|break)\b/i;
function tracksOf(xml) {
  const tempo = parseFloat((xml.match(/<Tempo>[\s\S]*?<Manual Value="([\d.]+)"/) || [])[1]) || 0;
  const out = [];
  const re = /<MidiTrack\b[\s\S]*?<\/MidiTrack>/g; let m;
  while ((m = re.exec(xml))) {
    const t = m[0];
    const name = (t.match(/<EffectiveName Value="([^"]*)"/) || [])[1] || (t.match(/<UserName Value="([^"]+)"/) || [])[1] || 'Part';
    if (/<DrumGroupDevice\b/.test(t) || DRUM.test(name)) continue;               /* drums / fx: not in a MIDI pack */
    const arr = (t.match(/<ArrangerAutomation>[\s\S]*?<\/ArrangerAutomation>/) || [''])[0];
    const clipsXml = arr.match(/<MidiClip\b[\s\S]*?<\/MidiClip>/g) || [];
    let notes = [];
    for (const c of clipsXml) {
      const at = parseFloat((c.match(/<MidiClip[^>]*\sTime="([\d.\-e]+)"/) || [])[1]) || 0;
      const start = parseFloat(attr(c, 'CurrentStart')) || at, end = parseFloat(attr(c, 'CurrentEnd')) || start;
      const ls = parseFloat(attr(c, 'LoopStart')) || 0, le = parseFloat(attr(c, 'LoopEnd')) || 0;
      const loopOn = /<LoopOn Value="true"/.test(c), len = Math.max(0, end - start);
      const raw = notesOf(c);
      if (!raw.length) continue;
      if (loopOn && le > ls) { /* a looped clip repeats its loop region across the clip length */
        const L = le - ls;
        for (let off = 0; off < len - 1e-6; off += L) for (const n of raw) { if (n.t < ls || n.t >= le) continue; const tt = off + (n.t - ls); if (tt >= len) continue; notes.push({ p: n.p, t: start + tt, d: Math.min(n.d, len - tt), v: n.v }); }
      } else for (const n of raw) if (n.t < len) notes.push({ p: n.p, t: start + n.t, d: Math.min(n.d, len - n.t), v: n.v });
    }
    if (!notes.length) { /* no arrangement clips: take the session clip with the most notes */
      const ses = t.match(/<MidiClip\b[\s\S]*?<\/MidiClip>/g) || []; let best = [];
      for (const c of ses) { const n = notesOf(c); if (n.length > best.length) best = n; }
      notes = best;
    }
    if (notes.length < 4) continue;
    out.push({ name: name.trim(), notes });
  }
  return { tempo, tracks: out };
}
function notesOf(clip) {
  const res = [];
  const kt = clip.match(/<KeyTrack\b[\s\S]*?<\/KeyTrack>/g) || [];
  for (const k of kt) {
    const key = parseInt(attr(k, 'MidiKey'), 10); if (!(key >= 0 && key < 128)) continue;
    const ev = k.match(/<MidiNoteEvent\b[^>]*\/>/g) || [];
    for (const e of ev) {
      if (/IsEnabled="false"/.test(e)) continue;
      const g = (a) => parseFloat((e.match(new RegExp('\\s' + a + '="([\\d.\\-e]+)"')) || [])[1]);
      const t = g('Time'), d = g('Duration'), v = g('Velocity');
      if (isNaN(t) || !(d > 0)) continue;
      res.push({ p: key, t, d, v: Math.max(1, Math.min(127, Math.round(isNaN(v) ? 100 : v))) });
    }
  }
  return res.sort((a, b) => a.t - b.t || a.p - b.p);
}

/* ---------- what part is it ---------- */
function partOf(tr) {
  const n = tr.name.toLowerCase();
  if (/\b(bass|sub|808|reese)\b/.test(n)) return 'Bass';
  if (/\barp/.test(n)) return 'Arp';
  if (/\b(chord|pad|keys|piano|organ|string)/.test(n)) return 'Chords';
  if (/\bstab/.test(n)) return 'Stabs';
  if (/\b(lead|melod|hook|pluck|seq|synth|bell|main)/.test(n)) return 'Melody';
  const avg = tr.notes.reduce((s, x) => s + x.p, 0) / tr.notes.length;
  const starts = {}; tr.notes.forEach((x) => { const k = x.t.toFixed(3); starts[k] = (starts[k] || 0) + 1; });
  const poly = tr.notes.length / Object.keys(starts).length;
  if (avg < 48) return 'Bass';
  if (poly >= 2.2) return 'Chords';
  return 'Melody';
}
/* key detection (Krumhansl–Schmuckler) when the product has none */
const NAMES = ['C', 'C#', 'D', 'D#', 'E', 'F', 'F#', 'G', 'G#', 'A', 'A#', 'B'];
const MAJ = [6.35, 2.23, 3.48, 2.33, 4.38, 4.09, 2.52, 5.19, 2.39, 3.66, 2.29, 2.88], MIN = [6.33, 2.68, 3.52, 5.38, 2.6, 3.53, 2.54, 4.75, 3.98, 2.69, 3.34, 3.17];
function keyOf(tracks) {
  const h = new Array(12).fill(0); tracks.forEach((t) => t.notes.forEach((n) => { h[n.p % 12] += n.d; }));
  const corr = (prof, r) => { const x = h, y = prof.map((_, i) => prof[(i - r + 12) % 12]); const mx = x.reduce((a, b) => a + b) / 12, my = y.reduce((a, b) => a + b) / 12; let s = 0, sx = 0, sy = 0; for (let i = 0; i < 12; i++) { s += (x[i] - mx) * (y[i] - my); sx += (x[i] - mx) ** 2; sy += (y[i] - my) ** 2; } return s / Math.sqrt(sx * sy || 1); };
  let best = { k: 'C', s: -2 };
  for (let r = 0; r < 12; r++) { const a = corr(MAJ, r), b = corr(MIN, r); if (a > best.s) best = { k: NAMES[r], s: a }; if (b > best.s) best = { k: NAMES[r] + ' minor', s: b }; }
  return best.k;
}

/* ---------- .mid writer (format 1, 480 ppq) ---------- */
function vlq(n) { const b = [n & 0x7f]; while ((n >>= 7)) b.unshift((n & 0x7f) | 0x80); return b; }
function chunk(id, data) { const h = Buffer.alloc(8); h.write(id, 0, 'ascii'); h.writeUInt32BE(data.length, 4); return Buffer.concat([h, Buffer.from(data)]); }
function midi(notes, bpm, name) {
  const PPQ = 480, us = Math.round(60000000 / (bpm || 120));
  const txt = (type, s) => { const b = Buffer.from(s, 'utf8'); return [0x00, 0xff, type, ...vlq(b.length), ...b]; };
  const t0 = [...txt(0x03, 'Tempo'), 0x00, 0xff, 0x51, 0x03, (us >> 16) & 255, (us >> 8) & 255, us & 255, 0x00, 0xff, 0x58, 0x04, 4, 2, 24, 8, 0x00, 0xff, 0x2f, 0x00];
  const first = Math.floor(Math.min(...notes.map((n) => n.t)) / 4) * 4; /* start on the bar of the first note */
  const ev = [];
  notes.forEach((n) => { const a = Math.round((n.t - first) * PPQ), b = Math.max(a + 1, Math.round((n.t - first + n.d) * PPQ)); ev.push([a, 1, n.p, n.v], [b, 0, n.p, 0]); });
  ev.sort((x, y) => x[0] - y[0] || x[1] - y[1]);
  const t1 = [...txt(0x03, name)]; let last = 0;
  ev.forEach((e) => { t1.push(...vlq(e[0] - last), e[1] ? 0x90 : 0x80, e[2], e[1] ? e[3] : 64); last = e[0]; });
  t1.push(0x00, 0xff, 0x2f, 0x00);
  const hd = Buffer.alloc(6); hd.writeUInt16BE(1, 0); hd.writeUInt16BE(2, 2); hd.writeUInt16BE(PPQ, 4);
  return Buffer.concat([chunk('MThd', hd), chunk('MTrk', t0), chunk('MTrk', t1)]);
}
const safe = (s) => s.replace(/[\\/:*?"<>|]+/g, ' ').replace(/\s+/g, ' ').trim();

/* ---------- main ---------- */
const packs = { made: new Date().toISOString().slice(0, 10), items: {}, sampler: null };
const sampler = [];
for (const it of CFG.items) {
  try {
    const zip = path.join(WORK, 'z-' + it.id + '.zip');
    if (local) fs.copyFileSync(path.join(local, it.zip), zip); else ftp('get', CFG.remote + '/' + it.zip, zip);
    const list = sh('unzip', ['-Z1', zip]).toString().split('\n').filter((f) => /\.als$/i.test(f) && !/__MACOSX|Backup\//i.test(f));
    if (!list.length) { console.log(`${it.name}: no .als in the zip`); continue; }
    list.sort((a, b) => a.length - b.length);
    const als = sh('unzip', ['-p', zip, list[0]]);
    fs.unlinkSync(zip);
    const { tempo, tracks } = tracksOf(zlib.gunzipSync(als).toString('utf8'));
    const bpm = it.bpm || Math.round(tempo) || 120, key = it.key || ''; /* no key on the product → none in the names (a guess could be wrong); keyOf() only logs it */
    if (!it.key) console.log(`${it.name}: key not set on the product (notes suggest ${keyOf(tracks)}) — left out of the names`);
    const dir = path.join(OUT, safe(`${it.name} MIDI Pack (Solid Sound)`)); fs.mkdirSync(dir);
    const used = {}, parts = [];
    for (const tr of tracks) {
      const part = partOf(tr); used[part] = (used[part] || 0) + 1;
      const label = part + (used[part] > 1 ? ' ' + used[part] : '');
      const file = safe([it.name, label, key, bpm + ' BPM'].filter(Boolean).join(' — ')) + '.mid';
      fs.writeFileSync(path.join(dir, file), midi(tr.notes, bpm, `${it.name} ${label}`));
      parts.push({ file, part, notes: tr.notes.length });
    }
    if (!parts.length) { fs.rmSync(dir, { recursive: true }); console.log(`${it.name}: no melodic MIDI parts`); continue; }
    fs.writeFileSync(path.join(dir, 'README.txt'), `${it.name} — MIDI Pack by Solid Sound\n\n${parts.length} MIDI parts from the ${it.name} Ableton template, ${bpm} BPM${key ? ', ' + key : ''}.\nDrag a .mid file onto any instrument in your DAW.\n\nRoyalty-free in your own music under the Solid Sound license (solid-sound.net/en/license/).\nThe files themselves can't be resold or shared.\n`);
    const zipName = safe(`${it.name} MIDI Pack (Solid Sound)`) + '.zip';
    sh('zip', ['-q', '-r', '-X', path.join(OUT, zipName), path.basename(dir)], { cwd: OUT });
    packs.items[it.id] = { name: it.name, file: 'midi/' + zipName, bpm, key, parts: parts.map((p) => p.file.replace(/\.mid$/, '')) };
    /* the sampler: the melody (or first part) and the bass, if any */
    const pick = [parts.find((p) => p.part === 'Melody') || parts[0], parts.find((p) => p.part === 'Bass')].filter((p, i, a) => p && a.indexOf(p) === i).slice(0, 2);
    pick.forEach((p) => sampler.push({ dir, file: p.file }));
    console.log(`${it.name}: ${parts.length} parts (${Object.keys(used).join(', ')}), ${bpm} BPM, ${key}`);
  } catch (e) { console.log(`${it.name}: failed — ${String(e.message || e).split('\n')[0].slice(0, 160)}`); }
}
if (sampler.length) {
  const sd = path.join(OUT, 'Solid Sound MIDI Sampler (free)'); fs.mkdirSync(sd);
  sampler.forEach((s) => fs.copyFileSync(path.join(s.dir, s.file), path.join(sd, s.file)));
  fs.writeFileSync(path.join(sd, 'README.txt'), `Solid Sound MIDI Sampler — free\n\n${sampler.length} MIDI parts from our Ableton templates. Full packs and templates: solid-sound.net/en/all-products/\n\nRoyalty-free in your own music under the Solid Sound license (solid-sound.net/en/license/). Please don't resell or share the files.\n`);
  sh('zip', ['-q', '-r', '-X', path.join(OUT, 'Solid Sound MIDI Sampler (free).zip'), path.basename(sd)], { cwd: OUT });
  packs.sampler = { file: 'midi/Solid Sound MIDI Sampler (free).zip', parts: sampler.map((s) => s.file.replace(/\.mid$/, '')) };
}
fs.writeFileSync(path.join(OUT, 'packs.json'), JSON.stringify(packs, null, 1));
const zips = fs.readdirSync(OUT).filter((f) => /\.zip$/.test(f));
console.log(`packs: ${Object.keys(packs.items).length}, sampler parts: ${sampler.length}, zips: ${zips.length}`);
if (local) { console.log('local mode — output in ' + OUT); process.exit(0); }
for (const f of [...zips, 'packs.json']) ftp('upload', path.join(OUT, f), CFG.remote + '/midi/' + f);
fs.rmSync(WORK, { recursive: true, force: true });
console.log('uploaded to ss-paid-files/midi/');
