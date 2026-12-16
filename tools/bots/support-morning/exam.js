// Exam for support-morning (docs/team/bots.md): privacy scrub, which orders are urgent, which forum topics are questions.
// node tools/bots/support-morning/exam.js
'use strict';
const f = require('../support-morning.js');
const E = require('./exam.json');
const bad = E.filter(c => JSON.stringify(f[c.f](c.in)) !== JSON.stringify(c.want));
console.log(`Экзамен support-morning: ${E.length - bad.length}/${E.length}`);
bad.forEach(c => console.log(`  ✗ ${c.f}(${JSON.stringify(c.in)}) = ${JSON.stringify(f[c.f](c.in))}, нужно ${JSON.stringify(c.want)}`));
if (bad.length) process.exit(1);
// Get heard: days left to the 14-day promise (now fixed = 2026-12-16 06:00 UTC)
const now = Date.parse('2026-12-16T06:00:00Z');
const gh = f.ghWaiting([
  { id: 1, date: '2026-12-11T10:00:00', form: 'Get your set heard' },
  { id: 2, date: '2026-12-15T10:00:00', form: 'Get your set heard' },
  { id: 3, date: '2026-12-01T10:00:00', form: 'Get your set heard' },
  { id: 4, date: '2026-12-14T10:00:00', form: 'Get your set heard', spam: true },
  { id: 5, date: '2026-12-14T10:00:00', form: 'Studio calculator' },
  { id: 6, date: '2026-12-12T10:00:00', form: 'Get your set heard' }], [6], now);
const want = [{ id: 3, date: '2026-12-01', left: -1, warn: true }, { id: 1, date: '2026-12-11', left: 9, warn: false }, { id: 2, date: '2026-12-15', left: 13, warn: false }];
if (JSON.stringify(gh) !== JSON.stringify(want)) { console.log('  ✗ ghWaiting =', JSON.stringify(gh)); process.exit(1); }
console.log('Экзамен Get heard: ok');
