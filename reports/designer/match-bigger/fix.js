/* 01.12.2026 (2) #top PC: covers of the «templates match» box sit in ONE row; when they overflow (3+ matches) arrows ‹ › appear.
   Also tells CSS the exact covers-box height (--dw-mh) so the buttons sit right under it. No setInterval: MutationObserver + rAF.
   Arrows stop the click so the box itself (role=button) and the slider swipe do not react. Rollback: delete this block + CSS «01.12.2026 (2)». */
(function () {
  if (!matchMedia('(min-width: 1001px)').matches) return;
  function setup(cv) {
    if (cv.dwDone) return; cv.dwDone = 1;
    var box = cv.closest('.ssw-match'), left = box && box.parentElement; if (!box || !left) return;
    var p = document.createElement('button'), n = document.createElement('button');
    p.type = n.type = 'button'; p.className = 'dw-arr p'; n.className = 'dw-arr n'; p.textContent = '‹'; n.textContent = '›';
    p.setAttribute('aria-label', 'Previous templates'); n.setAttribute('aria-label', 'Next templates');
    function step(d) { var m = cv.querySelector('.mx'); cv.scrollBy({ left: d * ((m ? m.offsetWidth : 120) + 10), behavior: 'smooth' }); }
    [p, n].forEach(function (b, i) {
      ['pointerdown', 'mousedown', 'touchstart'].forEach(function (t) { b.addEventListener(t, function (e) { e.stopPropagation(); }, { passive: true }); });
      b.addEventListener('click', function (e) { e.preventDefault(); e.stopPropagation(); step(i ? 1 : -1); });
      box.appendChild(b);
    });
    var raf = 0;
    function upd() { raf = 0;
      var over = cv.scrollWidth > cv.clientWidth + 2, top = cv.offsetTop + cv.offsetHeight / 2 - 15;
      [p, n].forEach(function (b) { b.style.display = over ? '' : 'none'; b.style.top = top + 'px'; });
      p.disabled = cv.scrollLeft < 4; n.disabled = cv.scrollLeft + cv.clientWidth > cv.scrollWidth - 4;
      left.style.setProperty('--dw-mh', (box.offsetHeight + 10) + 'px');
    }
    function later() { if (!raf) raf = requestAnimationFrame(upd); }
    cv.addEventListener('scroll', later, { passive: true });
    new MutationObserver(function () { cv.scrollLeft = 0; later(); }).observe(box, { childList: true, subtree: true, characterData: true });
    addEventListener('resize', later); later();
  }
  (window.ssOnDom || function (f) { f(); })(function () { [].forEach.call(document.querySelectorAll('#top .ssx .ssw-match .cv'), setup); });
})();
