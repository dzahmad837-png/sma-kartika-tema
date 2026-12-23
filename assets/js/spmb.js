/* Formulir SPMB: kirim data + berkas lewat website (AJAX).
   - Berkas bisa difoto langsung dengan kamera atau dipilih dari galeri.
   - Foto diperiksa otomatis (buram / gelap / ukuran kecil) SEBELUM dikirim, agar pendaftar bisa memperbaikinya sendiri.
   - Foto besar diperkecil dulu agar cepat diunggah. PDF dikirim apa adanya. */
(function () {
  'use strict';
  var f = document.getElementById('spmbForm'); if (!f || !f.elements.nama || !window.KARTIKA_SPMB) return;
  var C = window.KARTIKA_SPMB, MODE = C.cek || 'peringatan';
  var err = document.getElementById('formErr'), done = document.getElementById('spDone'), btn = document.getElementById('spKirim'), tog = document.getElementById('spToggle');
  var esc = function (s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]; }); };
  var mb = function (b) { return (b / 1048576).toFixed(b >= 10485760 ? 0 : 1).replace('.', ',') + ' MB'; };
  var tipeOk = /\.(pdf|jpe?g|png)$/i, susul = false;

  /* ---------- pemeriksaan kejelasan foto ---------- */
  var BATAS = { dok: { R: 0.95, gelap: 90, sisi: 1000 }, foto: { R: 0.57, gelap: 40, sisi: 600 } };   // R = rasio ketajaman tepi (hasil uji coba; foto wajah memang lebih lembut)
  var TIPS = {
    buram: 'Tampak kurang tajam. Tahan HP dengan stabil (bersandar pada meja), tunggu fokus, lalu foto lagi.',
    gelap: 'Terlalu gelap. Foto di tempat yang lebih terang, atau dekat jendela, tanpa bayangan HP.',
    resolusi: 'Ukuran gambar terlalu kecil. Foto langsung dengan kamera, jangan memakai gambar kiriman WhatsApp yang sudah diperkecil.',
    kosong: 'Gambar tampak kosong. Pastikan berkas terlihat penuh dan menghadap kamera.'
  };
  function ukur(bm) {
    var L = 1000, r = Math.min(1, L / Math.max(bm.width, bm.height)), w = Math.max(8, Math.round(bm.width * r)), h = Math.max(8, Math.round(bm.height * r));
    var cv = document.createElement('canvas'); cv.width = w; cv.height = h;
    var cx = cv.getContext('2d', { willReadFrequently: true }); cx.drawImage(bm, 0, 0, w, h);
    var d = cx.getImageData(0, 0, w, h).data, g = new Float32Array(w * h), sum = 0, i, j;
    for (i = 0, j = 0; i < d.length; i += 4, j++) { var v = .299 * d[i] + .587 * d[i + 1] + .114 * d[i + 2]; g[j] = v; sum += v; }
    var mean = sum / (w * h), sq = 0; for (j = 0; j < g.length; j++) sq += (g[j] - mean) * (g[j] - mean);
    var grad = function (a, W, H) { var m = new Float32Array(W * H), x, y, k, gx, gy; for (y = 1; y < H - 1; y++) for (x = 1; x < W - 1; x++) { k = y * W + x; gx = a[k + 1] - a[k - 1]; gy = a[k + W] - a[k - W]; m[k] = Math.sqrt(gx * gx + gy * gy); } return m; };
    var top = function (m, fr) { var s = []; for (var q = 0; q < m.length; q++) if (m[q] > 0) s.push(m[q]); s.sort(function (a, b) { return b - a; }); var n = Math.max(1, Math.floor(s.length * fr)), t = 0; for (var z = 0; z < n; z++) t += s[z]; return t / n; };
    var w2 = w >> 1, h2 = h >> 1, g2 = new Float32Array(w2 * h2), x2, y2;
    for (y2 = 0; y2 < h2; y2++) for (x2 = 0; x2 < w2; x2++) g2[y2 * w2 + x2] = (g[2 * y2 * w + 2 * x2] + g[2 * y2 * w + 2 * x2 + 1] + g[(2 * y2 + 1) * w + 2 * x2] + g[(2 * y2 + 1) * w + 2 * x2 + 1]) / 4;
    var t1 = top(grad(g, w, h), .03), t2 = top(grad(g2, w2, h2), .03);
    /* tepi yang tajam tetap curam saat gambar diperkecil (rasio ~1); tepi buram menjadi lebih landai saat diperkecil (rasio < 1) */
    return { mean: mean, sd: Math.sqrt(sq / g.length), R: t2 > 0 ? t1 / t2 : 0 };
  }
  /* -> Promise<[kode masalah]> ; PDF / gagal dibaca = tidak diperiksa */
  function periksa(file, jenis) {
    if (MODE === 'mati' || !/^image\//.test(file.type) || !window.createImageBitmap) return Promise.resolve([]);
    return createImageBitmap(file, { imageOrientation: 'from-image' }).then(function (bm) {
      var B = BATAS[jenis] || BATAS.dok, m = [], u = ukur(bm);
      if (Math.max(bm.width, bm.height) < B.sisi) m.push('resolusi');
      if (u.sd < 8) m.push('kosong');
      else { if (u.R < B.R) m.push('buram'); if (u.mean < B.gelap) m.push('gelap'); }
      return m;
    }).catch(function () { return []; });
  }
  window.__kartikaPeriksa = periksa;   // untuk pengujian

  /* ---------- kotak berkas ---------- */
  var slots = [].slice.call(f.querySelectorAll('.sp-file')).map(function (el) {
    var S = { el: el, i: el.dataset.i, jenis: el.dataset.jenis, nama: el.dataset.nama, file: null, masalah: [], lanjut: false, url: '' };
    var q = function (s) { return el.querySelector(s); }, pick = q('.sp-in-pick'), cam = q('.sp-in-cam');
    q('.sp-pick').onclick = function () { pick.value = ''; pick.click(); };
    q('.sp-cam').onclick = function () { cam.value = ''; cam.click(); };
    q('.sp-del').onclick = function () { atur(S, null); };
    [pick, cam].forEach(function (inp) { inp.addEventListener('change', function () { if (inp.files[0]) atur(S, inp.files[0]); }); });
    return S;
  });

  function atur(S, fl) {
    var q = function (s) { return S.el.querySelector(s); }, pv = q('.sp-pv'), im = pv.querySelector('img'), pdf = pv.querySelector('.sp-pdf'), st = q('.sp-st');
    err.textContent = '';
    if (S.url) { URL.revokeObjectURL(S.url); S.url = ''; }
    S.file = null; S.masalah = []; S.lanjut = false; S.el.classList.remove('ada', 'warn', 'ok');
    st.hidden = true; st.innerHTML = ''; pv.hidden = true; q('.sp-del').hidden = true; q('.sp-fn').textContent = 'Belum ada berkas';
    if (!fl) return;
    if (!tipeOk.test(fl.name) && !/^image\/(jpeg|png)$/.test(fl.type)) {
      err.textContent = /\.hei[cf]$/i.test(fl.name) ? 'Foto berformat HEIC belum didukung. Mohon pilih foto JPG, atau foto langsung dengan tombol kamera.' : 'Berkas “' + fl.name + '” harus berformat PDF, JPG, atau PNG.';
      return;
    }
    S.file = fl; q('.sp-fn').textContent = fl.name + ' (' + mb(fl.size) + ')'; q('.sp-del').hidden = false; S.el.classList.add('ada');
    var gambar = /^image\//.test(fl.type); pv.hidden = false; im.hidden = !gambar; pdf.hidden = gambar;
    if (gambar) { S.url = URL.createObjectURL(fl); im.src = S.url; }
    st.hidden = false; st.className = 'sp-st'; st.textContent = gambar ? 'Memeriksa kejelasan foto…' : 'PDF diterima.';
    if (!gambar) { S.el.classList.add('ok'); st.className = 'sp-st ok'; return; }
    periksa(fl, S.jenis).then(function (m) {
      if (S.file !== fl) return;     // sudah diganti saat masih diperiksa
      S.masalah = m; tampilStatus(S);
    });
  }

  function tampilStatus(S) {
    var st = S.el.querySelector('.sp-st'); S.el.classList.remove('warn', 'ok');
    if (!S.masalah.length) { S.el.classList.add('ok'); st.className = 'sp-st ok'; st.innerHTML = '<b>Foto jelas</b> &mdash; siap dikirim.'; return; }
    if (MODE !== 'ketat' && S.lanjut) { S.el.classList.add('ok'); st.className = 'sp-st lanjut'; st.innerHTML = 'Akan dikirim apa adanya. <button type="button" class="sp-lnk">Ganti foto</button>'; st.querySelector('.sp-lnk').onclick = function () { S.el.querySelector('.sp-cam').click(); }; return; }
    S.el.classList.add('warn'); st.className = 'sp-st warn';
    st.innerHTML = '<b>Foto kurang jelas</b><ul>' + S.masalah.map(function (k) { return '<li>' + esc(TIPS[k]) + '</li>'; }).join('') + '</ul>' +
      '<div class="sp-sb"><button type="button" class="sp-b sp-ulang">Foto ulang</button>' + (MODE === 'ketat' ? '' : '<button type="button" class="sp-b sp-terus">Tetap kirim berkas ini</button>') + '</div>';
    st.querySelector('.sp-ulang').onclick = function () { S.el.querySelector('.sp-cam').click(); };
    var t = st.querySelector('.sp-terus'); if (t) t.onclick = function () { S.lanjut = true; tampilStatus(S); };
  }

  /* ---------- mode susulan (sudah mendaftar, melengkapi / memperbaiki berkas) ---------- */
  var susulBox = f.querySelector('.sp-susul'), dataBox = f.querySelector('.sp-data'), okBox = f.querySelector('.sp-ok'), judul = f.querySelector('.sp-fh h3'), cat = f.querySelector('.sp-fh p');
  var tJudul = judul.textContent, tCat = cat.textContent;
  tog.onclick = function () {
    susul = !susul; err.textContent = '';
    susulBox.hidden = !susul; dataBox.hidden = susul; okBox.hidden = susul;
    judul.textContent = susul ? 'Lengkapi atau Perbaiki Berkas' : tJudul; cat.textContent = susul ? 'Pilih hanya berkas yang ingin dikirim ulang atau disusulkan. Berkas lama untuk bagian yang sama akan diganti.' : tCat;
    btn.textContent = susul ? 'Kirim Berkas' : 'Kirim Pendaftaran'; tog.textContent = susul ? 'Kembali ke formulir pendaftaran' : 'Sudah mendaftar? Lengkapi atau perbaiki berkas';
    f.scrollIntoView({ behavior: 'smooth', block: 'start' });
  };

  /* foto > 1,2 MB diperkecil (sisi terpanjang 2000 px, JPEG); PDF tidak diubah */
  function kecilkan(file) {
    return new Promise(function (ok) {
      if (!/^image\/(jpeg|png)$/.test(file.type) || file.size < 1258291 || !window.createImageBitmap) return ok(file);
      createImageBitmap(file, { imageOrientation: 'from-image' }).then(function (bm) {
        var r = Math.min(1, 2000 / Math.max(bm.width, bm.height)), cv = document.createElement('canvas');
        cv.width = Math.round(bm.width * r); cv.height = Math.round(bm.height * r);
        var cx = cv.getContext('2d'); cx.fillStyle = '#fff'; cx.fillRect(0, 0, cv.width, cv.height); cx.drawImage(bm, 0, 0, cv.width, cv.height);
        cv.toBlob(function (b) { ok(b && b.size < file.size ? new File([b], file.name.replace(/\.\w+$/, '') + '.jpg', { type: 'image/jpeg' }) : file); }, 'image/jpeg', .87);
      }).catch(function () { ok(file); });
    });
  }

  var t0 = Date.now();
  f.addEventListener('submit', function (e) {
    e.preventDefault(); if (btn.disabled) return;
    var v = function (n) { return f.elements[n].value.trim(); }, adaBerkas = slots.filter(function (s) { return s.file; });
    if (susul) {
      if (v('kode').length < 4 || !/^(\+62|62|0)8\d{7,12}$/.test(v('hp2').replace(/[\s-]/g, ''))) { err.textContent = 'Mohon isi kode pendaftaran dan nomor WhatsApp yang dipakai saat mendaftar.'; return; }
      if (!adaBerkas.length) { err.textContent = 'Mohon pilih minimal satu berkas yang ingin dikirim.'; return; }
    } else {
      if (v('nama').length < 3 || v('asal').length < 3) { err.textContent = 'Mohon lengkapi nama calon siswa dan asal sekolah.'; return; }
      if (!/^(\+62|62|0)8\d{7,12}$/.test(v('hp').replace(/[\s-]/g, ''))) { err.textContent = 'Mohon periksa nomor WhatsApp (contoh: 081234567890).'; return; }
      if (!f.elements.setuju.checked) { err.textContent = 'Mohon centang persetujuan penggunaan data dan berkas.'; return; }
    }
    var buruk = adaBerkas.filter(function (s) { return s.masalah.length && (MODE === 'ketat' || !s.lanjut); });
    if (buruk.length) {
      err.innerHTML = 'Mohon perbaiki dulu: <b>' + buruk.map(function (s) { return esc(s.nama); }).join(', ') + '</b> masih kurang jelas. Silakan foto ulang' + (MODE === 'ketat' ? '.' : ', atau pilih “Tetap kirim berkas ini” bila menurut Anda sudah jelas.');
      buruk[0].el.scrollIntoView({ behavior: 'smooth', block: 'center' }); return;
    }
    err.textContent = ''; btn.disabled = true; var teksBtn = btn.textContent; btn.textContent = 'Mengirim… mohon tunggu';
    var fd = new FormData();
    if (susul) { fd.append('action', 'kartika_spmb_susulan'); fd.append('kode', v('kode')); fd.append('hp', v('hp2')); }
    else { fd.append('action', 'kartika_spmb_kirim'); ['nama', 'asal', 'ortu', 'hp', 'email', 'minat'].forEach(function (n) { fd.append(n, f.elements[n].value); }); fd.append('setuju', '1'); }
    fd.append('situs', f.elements.situs.value); fd.append('t', String(Date.now() - t0));
    Promise.all(adaBerkas.map(function (s) {
      return kecilkan(s.file).then(function (x) { fd.append('berkas[' + s.i + ']', x, x.name); if (s.masalah.length && s.lanjut) fd.append('cek[' + s.i + ']', s.masalah.join(',')); });
    })).then(function () { return fetch(C.ajax, { method: 'POST', body: fd, credentials: 'same-origin' }); })
      .then(function (r) { return r.text().then(function (t) {
        /* tahan terhadap teks liar (mis. peringatan plugin lain) yang tercetak sebelum JSON */
        var i = t.indexOf('{"ok"'); if (i < 0) i = t.indexOf('{');
        try { return JSON.parse(i > 0 ? t.slice(i) : t); } catch (e) { return { ok: false, pesan: 'Maaf, terjadi kendala. Mohon coba lagi, atau hubungi panitia lewat WhatsApp.' }; }
      }); })
      .then(function (j) {
        btn.disabled = false; btn.textContent = teksBtn;
        if (!j.ok) { err.textContent = j.pesan || 'Maaf, terjadi kendala. Mohon coba lagi.'; return; }
        done.innerHTML = susul
          ? '<h4>Terima kasih, berkas sudah kami terima</h4><p>Berkas berikut sudah tersimpan: <b>' + esc((j.berkas || []).join(', ')) + '</b>. Panitia akan memeriksanya kembali dan menghubungi lewat WhatsApp bila masih ada yang perlu dilengkapi.</p>'
          : '<h4>Terima kasih, pendaftaran Ananda sudah kami terima</h4><p>Data dan berkas sudah tersimpan di panitia. Simpan kode pendaftaran ini:</p><p class="sp-kode">' + esc(j.kode) + '</p><p>Kode ini dipakai bila nanti ada berkas yang perlu dilengkapi atau diperbaiki. Saat daftar ulang di sekolah, mohon tetap membawa berkas asli. Kami akan menghubungi lewat WhatsApp bila ada yang perlu dilengkapi.</p>' + (j.wa ? '<a class="btn" target="_blank" rel="noopener" href="' + esc(j.wa) + '">Konfirmasi lewat WhatsApp</a>' : '');
        done.hidden = false;
        f.querySelectorAll('.sp-fh,.sp-susul,.sp-data,.sp-up,.sp-hint,.sp-files,.sp-ok,#spKirim,.sp-toggle-w').forEach(function (x) { x.hidden = true; });
        done.scrollIntoView({ behavior: 'smooth', block: 'center' });
      }).catch(function () {
        btn.disabled = false; btn.textContent = teksBtn;
        err.textContent = 'Koneksi terputus saat mengirim. Mohon periksa sinyal lalu coba lagi, atau hubungi panitia lewat WhatsApp.';
      });
  });
})();
