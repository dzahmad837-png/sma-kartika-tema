(function () {
  'use strict';
  var K = window.KONTEN;
  try { var o = JSON.parse(localStorage.getItem('kartika_konten') || 'null'); if (o) K = Object.assign({}, K, o); } catch (e) {}
  /* pada halaman yang tidak memuat suatu bagian, $ mengembalikan elemen kosong agar kode lain tetap aman */
  var $ = function (s, r) { return (r || document).querySelector(s) || document.createElement('div'); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var esc = function (s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]; }); };
  var osReduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  var reduce = document.documentElement.classList.contains('rm');
  var tgl = document.getElementById('animToggle');
  if (reduce || osReduce) {
    tgl.textContent = reduce ? '✨ Nyalakan animasi' : 'Matikan animasi';
    tgl.classList.add('show');
    tgl.onclick = function () {
      try { localStorage.setItem('kartika_anim', reduce ? 'on' : 'off'); location.reload(); }
      catch (e) { document.documentElement.classList.toggle('rm'); tgl.classList.remove('show'); }
    };
  }
  var S = K.sekolah;
  var A = function (p) { return /^(https?:)?\/\/|^\//.test(p || '') ? p : (window.KARTIKA_BASE || '') + p; };  // jalur gambar relatif -> alamat tema WordPress

  /* ---------- ikon ---------- */
  var IC = {
    shield: '<path d="M12 3l7 3v5c0 5-3 8-7 10-4-2-7-5-7-10V6z"/><path d="M9 12l2 2 4-4"/>',
    star:   '<path d="M12 3l2.6 5.6 6.1.7-4.5 4.2 1.2 6L12 16.5 6.6 19.5l1.2-6L3.3 9.3l6.1-.7z"/>',
    bolt:   '<path d="M13 2L4 14h7l-1 8 9-12h-7z"/>',
    users:  '<circle cx="9" cy="8" r="3.2"/><path d="M3 20c0-3.5 2.7-6 6-6s6 2.5 6 6"/><circle cx="17" cy="9" r="2.4"/><path d="M17 14c2.6 0 4 2 4 5"/>',
    pen:    '<path d="M4 20l4-1 10-10-3-3L5 16z"/><path d="M14 6l3 3"/>',
    pin:    '<path d="M12 21s7-6 7-11a7 7 0 10-14 0c0 5 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/>',
    phone:  '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 005 5L15 13l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2z"/>',
    mail:   '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
    ig:     '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".6"/>',
    yt:     '<rect x="2.5" y="5" width="19" height="14" rx="4"/><path d="M10 9l5 3-5 3z"/>',
    fb:     '<path d="M14 8h3V4h-3a4 4 0 00-4 4v3H7v4h3v6h4v-6h3l1-4h-4V8.5c0-.3.2-.5.5-.5z"/>',
    tt:     '<path d="M14 3v12.5a3.5 3.5 0 11-3.5-3.5"/><path d="M14 3c.4 2.6 2 4.2 5 4.5"/>',
    web:    '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18"/>'
  };
  var svg = function (n) { return '<svg viewBox="0 0 24 24" aria-hidden="true">' + IC[n] + '</svg>'; };

  /* ---------- isi teks ---------- */
  $('#brandName').textContent = S.nama.replace(/ JEMBER$/i, '');
  $('#heroText').textContent = K.hero.teks;
  if (K.hero.foto) $('#heroImg').src = A(K.hero.foto);
  $('#heroBtn').textContent = K.hero.tombol;
  var h1 = $('#heroTitle');
  h1.setAttribute('aria-label', K.hero.judul);
  h1.innerHTML = K.hero.judul.split(' ').map(function (w, i) { return '<span class="w" aria-hidden="true" style="animation-delay:' + (1.0 + i * 0.12) + 's">' + esc(w) + '</span> '; }).join('');

  $('#angkaGrid').innerHTML = K.angka.map(function (a, i) {
    return '<div class="rv" style="--d:' + i * .08 + 's"><b data-n="' + (+a.nilai || 0) + '" data-s="' + esc(a.akhiran || '') + '">0</b><span>' + esc(a.label) + '</span></div>';
  }).join('');
  var M = K.mengapa || { pra: 'Mengapa', sub: '' };
  $('#whyPre').textContent = M.pra;
  $('#whyName').innerHTML = esc(S.nama) + '<b>?</b>';
  $('#whySub').textContent = M.sub;
  $('#keunggulan').innerHTML = K.keunggulan.map(function (k, i) {
    var nk = '', isNk = !!k.nk || k.link === '#nilai';
    if (isNk && K.nilai && K.nilai.item) nk = '<ul class="nk">' + K.nilai.item.map(function (n, j) { return '<li><b>' + (j + 1) + '</b>' + esc(n.judul) + '</li>'; }).join('') + '</ul>';
    return '<a class="card why-card big rv' + (isNk ? ' wide' : '') + '" href="' + esc(k.link || '#spmb') + '" style="--d:' + i * .1 + 's"><span class="no">0' + (i + 1) + '</span><div class="ic">' + svg(k.ikon in IC ? k.ikon : 'star') + '</div><h3>' + esc(k.judul) + '</h3><p>' + esc(k.teks) + '</p>' + nk + '<span class="go">' + esc(k.label || 'Selengkapnya') + ' <i>\u2192</i></span></a>';
  }).join('');
  var U = K.unggulan || { judul: 'Program Unggulan', teks: '' };
  var uj = $('#unggulanJudul'); uj.setAttribute('aria-label', U.judul); uj.innerHTML = String(U.judul).split(' ').map(function (w, i) { return '<span class="pw" aria-hidden="true" style="--i:' + i + '">' + esc(w) + '</span> '; }).join(''); $('#unggulanTeks').textContent = U.teks;
  var N = K.nilai || { teks: '', item: [] };
  $('#nilaiTeks').textContent = N.teks; $('#nilaiTeks').hidden = !N.teks;
  $('#nilaiGrid').innerHTML = N.item.map(function (n, i) {
    return '<div class="nilai-card rv" style="--d:' + i * .1 + 's"><img src="' + esc(A(n.gambar)) + '" alt="' + esc(n.judul) + '" loading="lazy"><p>' + esc(n.teks) + '</p></div>';
  }).join('');
  $('#tunasJudul').textContent = K.tunas.judul;
  $('#tunasTeks').textContent = K.tunas.teks;
  $('#tunasPoin').innerHTML = K.tunas.poin.map(function (p) { return '<li>' + esc(p) + '</li>'; }).join('');
  if (K.tunas.foto) { $('.frame').insertAdjacentHTML('afterbegin', '<img src="' + esc(A(K.tunas.foto)) + '" alt="' + esc(K.tunas.judul) + '">'); var wm = $('.frame .wm'); if (wm.parentNode) wm.parentNode.removeChild(wm); }  // foto menggantikan logo

  var sp = K.spmb;
  $('#spmbTahun').textContent = sp.tahun;
  $('#alur').innerHTML = sp.alur.map(function (a, i) { return '<li class="rv" style="--d:' + i * .1 + 's"><b>' + esc(a.judul) + '</b><span>' + esc(a.teks) + '</span></li>'; }).join('');
  $('#jadwal').innerHTML = sp.jadwal.map(function (j) { return '<li>' + esc(j.kegiatan) + '<span>' + esc(j.tanggal) + '</span></li>'; }).join('');
  $('#syarat').innerHTML = sp.syarat.map(function (s) { return '<li>' + esc(s) + '</li>'; }).join('');
  $('#minat').innerHTML = sp.minat.map(function (m) { return '<option>' + esc(m) + '</option>'; }).join('');
  if (!sp.buka) { $('#spmbForm').innerHTML = '<h3>Pendaftaran ditutup</h3><p>Pantau kabar terbaru melalui media sosial kami.</p>'; }

  $('#sambutan').textContent = K.profil.sambutan;
  $('#kepsek').textContent = K.profil.kepsek + ' — Kepala Sekolah';
  $('#visi').textContent = K.profil.visi;
  $('#misi').innerHTML = K.profil.misi.map(function (m) { return '<li>' + esc(m) + '</li>'; }).join('');

  var info = [['pin', S.alamat], S.telepon && ['phone', S.telepon], S.email && ['mail', S.email]].filter(Boolean);
  $('#info').innerHTML = info.map(function (i) { return '<li>' + svg(i[0]) + '<span>' + esc(i[1]) + '</span></li>'; }).join('');
  var so = K.sosial, sn = [['ig','Instagram','instagram'],['yt','YouTube','youtube'],['tt','TikTok','tiktok'],['fb','Facebook','facebook'],['web','Website','web']];
  $('#socials').innerHTML = sn.filter(function (s) { return so[s[2]]; }).map(function (s) {
    return '<a href="' + esc(so[s[2]]) + '" target="_blank" rel="noopener">' + svg(s[0]) + s[1] + '</a>';
  }).join('');
  $('#waBtn').href = S.whatsapp ? 'https://wa.me/' + S.whatsapp.replace(/\D/g, '') : '#spmb';
  $('#map').src = 'https://www.google.com/maps?q=' + encodeURIComponent(S.peta) + '&output=embed';
  $('#footTxt').textContent = S.yayasan + ' · ' + S.alamat + ' · © ' + new Date().getFullYear();

  $('#ekskulList').innerHTML = (K.ekskul || []).map(function (x, i) {
    return '<div class="card rv" style="--d:' + i * .08 + 's"><div class="ic">' + svg('star') + '</div><h3>' + esc(x.nama) + '</h3><p>' + esc(x.deskripsi) + '</p></div>';
  }).join('');
  $('#guruList').innerHTML = (K.guru || []).map(function (g, i) {
    var ini = String(g.nama).split(/\s+/).map(function (w) { return w[0] || ''; }).join('').slice(0, 2).toUpperCase();
    return '<div class="card rv" style="--d:' + i * .08 + 's"><div class="ic" style="font-weight:800">' + esc(ini) + '</div><h3>' + esc(g.nama) + '</h3><p>' + esc(g.jabatan) + '</p></div>';
  }).join('');

  var closeLb = function () { $('#lb').hidden = true; };
  $('#lb').onclick = closeLb; document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeLb(); });

  /* ---------- grafik (SVG murni) ---------- */
  var PAL = ['#0c54f0', '#3484f6', '#5cc8ff', '#e6c887', '#9fc4ff', '#7b5cff'];
  var nice = function (m) { var p = Math.pow(10, Math.floor(Math.log10(m || 1))), n = m / p; return (n <= 1 ? 1 : n <= 2 ? 2 : n <= 5 ? 5 : 10) * p; };
  function barChart(el, d, Hx) {
    var W = 520, H = Hx || 290, L = 38, B = 36, T = 24, n = d.nilai.length, mx = nice(Math.max.apply(null, d.nilai)), bw = (W - L) / n, h = H - B - T, s = '';
    for (var g = 0; g <= 4; g++) { var y = T + h - h * g / 4; s += '<line x1="' + L + '" x2="' + W + '" y1="' + y + '" y2="' + y + '" stroke="rgba(120,170,255,.14)"/><text x="' + (L - 8) + '" y="' + (y + 4) + '" text-anchor="end">' + Math.round(mx * g / 4) + '</text>'; }
    d.nilai.forEach(function (v, i) {
      var bh = h * v / mx, x = L + i * bw + bw * .2, w = bw * .6;
      s += '<rect class="bar" style="transition-delay:' + i * .1 + 's" x="' + x + '" y="' + (T + h - bh) + '" width="' + w + '" height="' + bh + '" rx="8" fill="url(#bg' + el.id + ')"><title>' + esc(d.label[i]) + ': ' + v + '</title></rect>' +
           '<text class="val" x="' + (x + w / 2) + '" y="' + (T + h - bh - 8) + '" text-anchor="middle">' + v + '</text><text x="' + (x + w / 2) + '" y="' + (H - 12) + '" text-anchor="middle">' + esc(d.label[i]) + '</text>';
    });
    el.innerHTML = '<h3>' + esc(d.judul) + '</h3><svg viewBox="0 0 ' + W + ' ' + H + '"><defs><linearGradient id="bg' + el.id + '" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#5cc8ff"/><stop offset="1" stop-color="#0c54f0"/></linearGradient></defs>' + s + '</svg>';
  }
  function donutChart(el, d) {
    var tot = d.nilai.reduce(function (a, b) { return a + b; }, 0) || 1, acc = 0, s = '', lg = '';
    d.nilai.forEach(function (v, i) {
      var p = v / tot * 100, c = PAL[i % PAL.length];
      s += '<circle class="dn" pathLength="100" cx="80" cy="80" r="58" fill="none" stroke="' + c + '" stroke-width="20" stroke-dasharray="' + Math.max(p - 1.2, .1) + ' 100" style="--len:' + p + ';transition-delay:' + i * .12 + 's" transform="rotate(' + (acc * 3.6 - 90) + ' 80 80)"><title>' + esc(d.label[i]) + ': ' + v + '</title></circle>';
      lg += '<li><i style="background:' + c + '"></i>' + esc(d.label[i]) + '<b>' + Math.round(p) + '%</b></li>'; acc += p;
    });
    el.innerHTML = '<h3>' + esc(d.judul) + '</h3><div class="donut"><svg viewBox="0 0 160 160">' + s + '<text class="val" x="80" y="78" text-anchor="middle" style="font-size:24px">' + tot + '</text><text x="80" y="96" text-anchor="middle">total</text></svg><ul class="leg">' + lg + '</ul></div>';
  }
  function lineChart(el, d) {
    var W = 1000, H = 300, L = 40, B = 36, T = 24, n = d.nilai.length, mx = nice(Math.max.apply(null, d.nilai)), h = H - B - T, R = 30, st = (W - L - 10 - R) / Math.max(n - 1, 1), s = '';   // R: ruang kanan agar tahun terakhir tidak terpotong
    var P = d.nilai.map(function (v, i) { return [L + 10 + i * st, T + h - h * v / mx]; });
    for (var g = 0; g <= 4; g++) { var y = T + h - h * g / 4; s += '<line x1="' + L + '" x2="' + W + '" y1="' + y + '" y2="' + y + '" stroke="rgba(120,170,255,.14)"/><text x="' + (L - 8) + '" y="' + (y + 4) + '" text-anchor="end">' + Math.round(mx * g / 4) + '</text>'; }
    var path = P.map(function (p, i) { if (!i) return 'M' + p[0] + ' ' + p[1]; var q = P[i - 1], cx = (q[0] + p[0]) / 2; return 'C' + cx + ' ' + q[1] + ' ' + cx + ' ' + p[1] + ' ' + p[0] + ' ' + p[1]; }).join(' ');
    s += '<path class="ar" d="' + path + ' L' + P[n - 1][0] + ' ' + (T + h) + ' L' + P[0][0] + ' ' + (T + h) + 'Z" fill="url(#lg' + el.id + ')"/><path class="ln" pathLength="1" d="' + path + '" fill="none" stroke="#5cc8ff" stroke-width="3.5" stroke-linecap="round"/>';
    P.forEach(function (p, i) { s += '<g class="pt"><circle cx="' + p[0] + '" cy="' + p[1] + '" r="6" fill="#030a1f" stroke="#e6c887" stroke-width="3"><title>' + esc(d.label[i]) + ': ' + d.nilai[i] + '</title></circle><text class="val" x="' + p[0] + '" y="' + (p[1] - 14) + '" text-anchor="middle">' + d.nilai[i] + '</text></g><text x="' + p[0] + '" y="' + (H - 12) + '" text-anchor="middle">' + esc(d.label[i]) + '</text>'; });
    el.innerHTML = '<h3>' + esc(d.judul) + '</h3><svg viewBox="0 0 ' + W + ' ' + H + '"><defs><linearGradient id="lg' + el.id + '" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#3484f6" stop-opacity=".45"/><stop offset="1" stop-color="#3484f6" stop-opacity="0"/></linearGradient></defs>' + s + '</svg>';
  }
  /* peminat ekskul: satu siswa boleh ikut lebih dari satu ekskul, jadi tiap batang dibandingkan dengan jumlah siswa tahun terbaru (data terakhir grafik batang), bukan dengan jumlah semua peminat */
  function ekskulChart(el, d, tot, thn) {
    var s = '';
    d.nilai.forEach(function (v, i) {
      var p = tot ? v / tot * 100 : 0, c = PAL[i % PAL.length];
      s += '<li><div class="hb-top"><span>' + esc(d.label[i]) + '</span><b>' + v + ' siswa<em>' + (tot ? Math.round(p) + '%' : '') + '</em></b></div><div class="hb-track"><i class="hb-bar" style="width:' + Math.min(p, 100) + '%;background:' + c + ';transition-delay:' + i * .1 + 's" title="' + esc(d.label[i]) + ': ' + v + ' siswa"></i></div></li>';
    });
    el.innerHTML = '<h3>' + esc(d.judul) + (thn ? ' <small>' + esc(thn) + '</small>' : '') + '</h3><ul class="hb">' + s + '</ul>' + (tot ? '<p class="hb-note">Persen dari ' + tot + ' siswa' + (thn ? ' tahun ' + esc(thn) : '') + '. Satu siswa bisa mengikuti lebih dari satu ekskul.</p>' : '');
  }
  var gs = K.grafik.siswa, tot = gs.nilai.length ? gs.nilai[gs.nilai.length - 1] : 0, thn = gs.label.length ? gs.label[gs.label.length - 1] : '';
  ekskulChart($('#cEkskul'), K.grafik.ekskul, tot, thn);
  /* grafik batang dibuat setinggi kartu peminat ekskul di sebelahnya, agar bagian bawahnya tidak kosong (tata letak 2 kolom saja) */
  function pasBatang() {
    var c = $('#cSiswa'), e = $('#cEkskul');
    barChart(c, K.grafik.siswa);
    if (innerWidth <= 860 || !c.clientWidth) return;
    var kid = e.lastElementChild; if (!kid) return;
    var E = kid.getBoundingClientRect().bottom - e.getBoundingClientRect().top + 24;   // tinggi alami kartu ekskul (tanpa tertarik grid)
    var lebar = c.clientWidth - 48, h3 = c.querySelector('h3');
    var H = Math.round(520 * (E - 48 - (h3 ? h3.offsetHeight + 16 : 40)) / lebar);
    if (H <= 290) return;
    barChart(c, K.grafik.siswa, Math.min(H, 560));
    var sv = c.querySelector('svg'), kurang = (E - 24) - (sv.getBoundingClientRect().bottom - c.getBoundingClientRect().top);   // koreksi sisa ruang
    if (Math.abs(kurang) > 3) barChart(c, K.grafik.siswa, Math.max(290, Math.min(Math.round(H + 520 * kurang / lebar), 560)));
  }
  pasBatang();
  addEventListener('load', pasBatang);
  var tpb; addEventListener('resize', function () { clearTimeout(tpb); tpb = setTimeout(pasBatang, 150); }); lineChart($('#cPrestasi'), K.grafik.prestasi);

  /* ---------- reveal, counter ---------- */
  var count = function (b) {
    var to = +b.dataset.n, suf = b.dataset.s, t0 = performance.now(), dur = reduce ? 0 : 1600;
    (function f(t) { var p = dur ? Math.min((t - t0) / dur, 1) : 1, e = p === 1 ? 1 : 1 - Math.pow(2, -10 * p); b.textContent = Math.round(to * e).toLocaleString('id-ID') + suf; if (p < 1) requestAnimationFrame(f); })(t0);
  };
  var io = new IntersectionObserver(function (es) {
    es.forEach(function (e) { if (!e.isIntersecting) return; e.target.classList.add('in'); $$('b[data-n]', e.target).forEach(count); io.unobserve(e.target); });
  }, { threshold: .15 });
  $$('.rv').forEach(function (e) { io.observe(e); });

  /* ---------- nav, progress ---------- */
  var nav = $('#nav'), pr = $('#progress'), subPage = document.body.classList.contains('subpg');
  nav.classList.toggle('solid', subPage);
  addEventListener('scroll', function () {
    nav.classList.toggle('solid', subPage || scrollY > 30);
    pr.style.width = (scrollY / (document.documentElement.scrollHeight - innerHeight) * 100) + '%';
  }, { passive: true });
  $('#burger').onclick = function () { var o = $('#menu').classList.toggle('open'); this.setAttribute('aria-expanded', o); };
  $$('#menu a').forEach(function (a) { a.onclick = function () { $('#menu').classList.remove('open'); }; });
  /* menu HP: ketuk di luar panel atau tekan Esc untuk menutup */
  var tutupMenu = function () { $('#menu').classList.remove('open'); $('#burger').setAttribute('aria-expanded', 'false'); };
  document.addEventListener('click', function (e) { if ($('#menu').classList.contains('open') && !e.target.closest('#menu') && !e.target.closest('#burger')) tutupMenu(); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') tutupMenu(); });

  /* layar sentuh besar (IFP/PID): ketukan pertama pada menu berisi submenu membuka submenu, ketukan kedua baru pindah halaman */
  var sentuh = false, koarse = matchMedia('(hover: none), (pointer: coarse)');
  document.addEventListener('pointerdown', function (e) { sentuh = e.pointerType === 'touch' || e.pointerType === 'pen'; document.documentElement.classList.toggle('touch', sentuh); }, { passive: true, capture: true });   // kelas .touch: submenu dikendalikan ketukan, bukan hover/fokus
  var tutupDd = function () { $$('.has-dd.buka').forEach(function (x) { x.classList.remove('buka'); }); };
  $$('.has-dd > a').forEach(function (a) {
    a.addEventListener('click', function (e) {
      if (innerWidth <= 1260 || !(sentuh || koarse.matches)) return;      // di HP menu sudah berupa daftar terbuka; mouse memakai hover
      var dd = a.parentNode; if (dd.classList.contains('buka')) return;   // ketukan kedua: ikuti tautan
      e.preventDefault(); tutupDd(); dd.classList.add('buka');
    });
  });
  document.addEventListener('click', function (e) { if (!e.target.closest('.has-dd')) tutupDd(); });

  if (reduce) return;
  /* ---------- masuk ke halaman sekolah ---------- */
  var isHome = !!document.getElementById('beranda');
  var hb = $('#heroBg'), hero = $('#beranda'), hc = $('#heroCopy'), mx = 0, my = 0, tx = 0, ty = 0, hh = 1;
  var ukurHero = function () { hh = hero.offsetHeight || 1; }; ukurHero(); addEventListener('resize', ukurHero); addEventListener('load', ukurHero);   // tinggi hero disimpan, tidak dibaca tiap frame
  addEventListener('pointermove', function (e) { mx = e.clientX / innerWidth - .5; my = e.clientY / innerHeight - .5; }, { passive: true });
  if (isHome) (function dolly() {
    var h = hh, p = Math.min(Math.max(scrollY / h, 0), 1);
    tx += (mx - tx) * .06; ty += (my - ty) * .06;
    if (p < 1) {
      hb.style.transform = 'translate3d(' + (-tx * 28).toFixed(1) + 'px,' + (-ty * 18 - p * 50).toFixed(1) + 'px,0) scale(' + (1.08 + p * .55).toFixed(3) + ')';
      hero.style.setProperty('--fade', Math.max(0, (p - .2) / .8).toFixed(3));
      hc.style.transform = 'translateY(' + (-p * 70).toFixed(1) + 'px)'; hc.style.opacity = Math.max(0, 1 - p * 1.35).toFixed(3);
    }
    requestAnimationFrame(dolly);
  })();

  /* ---------- efek pointer ---------- */
  var spot = $('#spot');
  addEventListener('pointermove', function (e) { spot.style.left = e.clientX + 'px'; spot.style.top = e.clientY + 'px'; }, { passive: true });
  $$('.card').forEach(function (c) { c.addEventListener('pointermove', function (e) { var r = c.getBoundingClientRect(); c.style.setProperty('--mx', e.clientX - r.left + 'px'); c.style.setProperty('--my', e.clientY - r.top + 'px'); }); });
  $$('.tilt').forEach(function (t) {
    var host = t.parentElement;
    host.addEventListener('pointermove', function (e) { var r = host.getBoundingClientRect(), x = (e.clientX - r.left) / r.width - .5, y = (e.clientY - r.top) / r.height - .5; t.style.animation = 'none'; t.style.transform = 'perspective(800px) rotateY(' + x * 14 + 'deg) rotateX(' + -y * 14 + 'deg) scale(1.04)'; });
    host.addEventListener('pointerleave', function () { t.style.transform = ''; t.style.animation = ''; });
  });
  $$('.magnet').forEach(function (b) {
    b.addEventListener('pointermove', function (e) { var r = b.getBoundingClientRect(); b.style.transform = 'translate(' + (e.clientX - r.left - r.width / 2) * .18 + 'px,' + (e.clientY - r.top - r.height / 2) * .3 + 'px)'; });
    b.addEventListener('pointerleave', function () { b.style.transform = ''; });
  });

  /* ---------- partikel ---------- */
  var cv = $('#fx'), cx = cv.getContext('2d'), W, H, pts = [], mouse = { x: -999, y: -999 }, sk = 1;
  function size() { sk = Math.min(1, 1280 / innerWidth); W = cv.width = Math.round(innerWidth * sk); H = cv.height = Math.round(innerHeight * sk); var n = Math.min(70, Math.floor(W * H / 22000)); pts = []; for (var i = 0; i < n; i++) pts.push({ x: Math.random() * W, y: Math.random() * H, vx: (Math.random() - .5) * .35, vy: (Math.random() - .5) * .35 }); }
  size(); addEventListener('resize', size);
  addEventListener('pointermove', function (e) { mouse.x = e.clientX * sk; mouse.y = e.clientY * sk; }, { passive: true });
  /* uji kelancaran: bila < ~22 fps pada 2,5 detik pertama, nyalakan mode ringan (tanpa kanvas & efek kaca) dan ingat pilihannya */
  var probe = !document.documentElement.classList.contains('lite'), fr = 0, t0f = 0, lite = !probe;
  function ringan(on) { lite = on; document.documentElement.classList.toggle('lite', on); try { sessionStorage.setItem('kartika_lite', on ? '1' : '0'); } catch (x) {} }   // otomatis: hanya untuk sesi ini; permanen hanya lewat ?lite=1
  (function tick() {
    if (probe) {
      if (document.hidden || document.readyState !== 'complete') { fr = 0; t0f = 0; }   // tab di latar belakang / halaman masih memuat tidak dihitung
      else { fr++; var tn = performance.now(); if (!t0f) t0f = tn; if (tn - t0f > 2500) { probe = false; if (fr / ((tn - t0f) / 1000) < 22) ringan(true); } }
    }
    if (lite) { cv.style.display = 'none'; return; }
    cx.clearRect(0, 0, W, H);
    for (var i = 0; i < pts.length; i++) {
      var p = pts[i]; p.x += p.vx; p.y += p.vy; if (p.x < 0 || p.x > W) p.vx *= -1; if (p.y < 0 || p.y > H) p.vy *= -1;
      cx.fillStyle = 'rgba(120,190,255,.8)'; cx.beginPath(); cx.arc(p.x, p.y, 1.5, 0, 6.3); cx.fill();
      for (var j = i + 1; j < pts.length; j++) { var q = pts[j], d = Math.hypot(p.x - q.x, p.y - q.y); if (d < 130) { cx.strokeStyle = 'rgba(80,150,255,' + (1 - d / 130) * .35 + ')'; cx.beginPath(); cx.moveTo(p.x, p.y); cx.lineTo(q.x, q.y); cx.stroke(); } }
      var m = Math.hypot(p.x - mouse.x, p.y - mouse.y); if (m < 160) { cx.strokeStyle = 'rgba(92,200,255,' + (1 - m / 160) * .6 + ')'; cx.beginPath(); cx.moveTo(p.x, p.y); cx.lineTo(mouse.x, mouse.y); cx.stroke(); }
    }
    if (!document.hidden) requestAnimationFrame(tick); else setTimeout(tick, 400);
  })();
})();

/* Tautan langsung ke bagian beranda (mis. /#spmb dari microsite/barcode): foto dan isi di atasnya dimuat belakangan
   sehingga posisi bergeser. Posisi dibetulkan sampai halaman tenang; berhenti begitu pengunjung menyentuh layar. */
(function () {
  if (location.hash.length < 2) return;
  var el = document.getElementById(location.hash.slice(1));
  if (!el) return;
  var batal = false, n = 0;
  ['wheel', 'touchstart', 'mousedown', 'keydown'].forEach(function (e) { addEventListener(e, function () { batal = true; }, { passive: true }); });
  var t = setInterval(function () {
    if (batal || ++n > 60) return clearInterval(t);
    var geser = el.getBoundingClientRect().top - 64;   // 64 px: tinggi menu atas
    if (Math.abs(geser) > 4) window.scrollTo({ top: scrollY + geser, behavior: 'instant' });
  }, 200);
})();
