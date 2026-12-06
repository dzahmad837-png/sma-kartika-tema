/* Interaksi tema WordPress: lightbox, filter & tab galeri, muat lebih banyak */
(function () {
  'use strict';
  var $ = function (s, r) { return (r || document).querySelector(s); }, $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var esc = function (s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]; }); };
  var lb = $('#lb');
  function openLb(src, cap, href) {
    $('#lbImg').src = src;
    $('#lbCap').innerHTML = (cap ? '<span>' + esc(cap) + '</span>' : '') + (href ? '<a href="' + esc(href) + '">Baca beritanya →</a>' : '');
    lb.hidden = false;
  }
  if (lb) lb.onclick = function (e) { if (e.target.tagName !== 'A') lb.hidden = true; };
  document.addEventListener('click', function (e) {
    var f = e.target.closest('figure[data-src]'); if (!f) return;
    e.preventDefault(); openLb(f.dataset.src, f.dataset.cap, f.dataset.href);
  });

  var gf = $('#gFoto'); if (!gf) return;
  var st = { t: 'foto', c: '', n: 24 };
  function draw() {
    var box = st.t === 'foto' ? gf : $('#gVideo'), items = $$(st.t === 'foto' ? 'figure' : '.v', box), shown = 0, match = 0;
    gf.hidden = st.t !== 'foto'; $('#gVideo').hidden = st.t !== 'video';
    items.forEach(function (el) {
      var ok = !st.c || el.dataset.cat === st.c; if (ok) match++;
      var show = ok && shown < st.n; if (show) { shown++; el.classList.add('in'); }
      el.style.display = show ? '' : 'none';
    });
    $('#galEmpty').hidden = match > 0; $('#galMore').hidden = match <= st.n;
  }
  $$('#tabs button').forEach(function (b) { b.onclick = function () { st.t = b.dataset.t; st.n = 24; $$('#tabs button').forEach(function (x) { x.classList.toggle('on', x === b); }); draw(); }; });
  $('#gchips').onclick = function (e) { var b = e.target.closest('button'); if (!b) return; st.c = b.dataset.c; st.n = 24; $$('#gchips button').forEach(function (x) { x.classList.toggle('on', x === b); }); draw(); };
  $('#galMore').onclick = function () { st.n += 24; draw(); };
  draw();
})();

/* halaman Guru & Staf: filter + profil lengkap */
(function () {
  var grid = document.getElementById('gtGrid'); if (!grid) return;
  var cards = [].slice.call(grid.querySelectorAll('.gt'));
  document.getElementById('gtChips').onclick = function (e) {
    var b = e.target.closest('button'); if (!b) return;
    [].forEach.call(this.querySelectorAll('button'), function (x) { x.classList.toggle('on', x === b); });
    cards.forEach(function (c) { c.style.display = !b.dataset.c || c.dataset.jab === b.dataset.c ? '' : 'none'; });
  };
  var m = document.getElementById('gtModal'), box = m.querySelector('.box');
  function open(c) {
    box.querySelector('img').src = c.querySelector('img').src;
    box.querySelector('h3').textContent = c.querySelector('h3').textContent;
    box.querySelector('.role').textContent = c.querySelector('.role').textContent;
    var t = box.querySelector('.txt'); t.innerHTML = '';
    c.dataset.bio.split(/\n\s*\n/).forEach(function (s) { if (!s.trim()) return; var p = document.createElement('p'); p.textContent = s; t.appendChild(p); });
    m.hidden = false; document.body.style.overflow = 'hidden';
  }
  function close() { m.hidden = true; document.body.style.overflow = ''; }
  cards.forEach(function (c) {
    if (!c.dataset.bio) return;
    c.onclick = function () { open(c); };
    c.onkeydown = function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); open(c); } };
  });
  m.onclick = function (e) { if (e.target === m || e.target.className === 'x') close(); };
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(); });
})();
