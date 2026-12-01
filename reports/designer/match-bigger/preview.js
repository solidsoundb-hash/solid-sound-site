/* Designer 01.12.2026 preview: chip lists in the home block #top that do NOT fit one row fold to 3 + selected + «+N». No logic change: the site's own
   click handler only reacts to «.chips span», the «+N» is a <button>, so matching/selection work exactly as before. */
(function () {
  function fold(ch) {
    var items = [].filter.call(ch.children, function (x) { return x.tagName === 'SPAN'; });
    if (items.length <= 3 || ch.querySelector('.dw-more')) return;
    var vis = items.filter(function (x) { return x.offsetParent; }); if (!vis.length || vis[vis.length - 1].offsetTop === vis[0].offsetTop) return; // fits one row → leave as is (PC genres, Key)
    if (ch.querySelector('.ss-more')) return; // the site already folds this list itself (Your style: em.ss-more «+3 more»)
    ch.classList.add('dw-fold');
    var b = document.createElement('button'); b.type = 'button'; b.className = 'dw-more';
    function upd() { var hid = items.filter(function (x, i) { return i >= 3 && !x.classList.contains('on'); }).length;
      b.textContent = ch.classList.contains('dw-open') ? '−' : '+' + hid; b.style.display = hid || ch.classList.contains('dw-open') ? '' : 'none';
      b.setAttribute('aria-expanded', ch.classList.contains('dw-open')); b.setAttribute('aria-label', ch.classList.contains('dw-open') ? 'Show less' : 'Show ' + hid + ' more'); }
    b.addEventListener('click', function (e) { e.stopPropagation(); ch.classList.toggle('dw-open'); upd(); });
    ch.addEventListener('click', function () { requestAnimationFrame(upd); });
    ch.appendChild(b); upd();
  }
  [].forEach.call(document.querySelectorAll('#top .ssx .chips:not(.fixed)'), fold);
})();
