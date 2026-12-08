/* Formulir SPMB: kirim data + berkas lewat website (AJAX). Foto besar diperkecil dulu agar cepat diunggah. */
(function () {
  'use strict';
  var f = document.getElementById('spmbForm'); if (!f || !f.elements.nama || !window.KARTIKA_SPMB) return;
  var C = window.KARTIKA_SPMB, err = document.getElementById('formErr'), done = document.getElementById('spDone'), btn = document.getElementById('spKirim');
  var esc = function (s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]; }); };
  var mb = function (b) { return (b / 1048576).toFixed(b >= 10485760 ? 0 : 1).replace('.', ',') + ' MB'; };
  var t0 = Date.now(), tipeOk = /\.(pdf|jpe?g|png)$/i;

  /* nama berkas yang dipilih tampil di kotaknya */
  f.querySelectorAll('.sp-file input[type=file]').forEach(function (inp) {
    inp.addEventListener('change', function () {
      var em = inp.parentNode.querySelector('em'), fl = inp.files[0];
      inp.parentNode.classList.toggle('ada', !!fl); err.textContent = '';
      if (!fl) { em.textContent = 'Pilih berkas…'; return; }
      if (!tipeOk.test(fl.name) && !/^image\//.test(fl.type)) { err.textContent = 'Berkas “' + fl.name + '” harus berformat PDF, JPG, atau PNG.'; inp.value = ''; em.textContent = 'Pilih berkas…'; inp.parentNode.classList.remove('ada'); return; }
      em.textContent = fl.name + ' (' + mb(fl.size) + ')';
    });
  });

  /* foto > 1,2 MB diperkecil (sisi terpanjang 2000 px, JPEG); PDF tidak diubah */
  function kecilkan(file) {
    return new Promise(function (ok) {
      if (!/^image\/(jpeg|png)$/.test(file.type) || file.size < 1258291 || !window.createImageBitmap) return ok(file);
      createImageBitmap(file).then(function (bm) {
        var r = Math.min(1, 2000 / Math.max(bm.width, bm.height)), cv = document.createElement('canvas');
        cv.width = Math.round(bm.width * r); cv.height = Math.round(bm.height * r);
        var cx = cv.getContext('2d'); cx.fillStyle = '#fff'; cx.fillRect(0, 0, cv.width, cv.height); cx.drawImage(bm, 0, 0, cv.width, cv.height);
        cv.toBlob(function (b) { ok(b && b.size < file.size ? new File([b], file.name.replace(/\.\w+$/, '') + '.jpg', { type: 'image/jpeg' }) : file); }, 'image/jpeg', .85);
      }).catch(function () { ok(file); });
    });
  }

  f.addEventListener('submit', function (e) {
    e.preventDefault(); if (btn.disabled) return;
    var v = function (n) { return f.elements[n].value.trim(); };
    if (v('nama').length < 3 || v('asal').length < 3) { err.textContent = 'Mohon lengkapi nama calon siswa dan asal sekolah.'; return; }
    if (!/^(\+62|62|0)8\d{7,12}$/.test(v('hp').replace(/[\s-]/g, ''))) { err.textContent = 'Mohon periksa nomor WhatsApp (contoh: 081234567890).'; return; }
    if (!f.elements.setuju.checked) { err.textContent = 'Mohon centang persetujuan penggunaan data dan berkas.'; return; }
    var files = [].slice.call(f.querySelectorAll('.sp-file input[type=file]'));
    err.textContent = ''; btn.disabled = true; btn.textContent = 'Mengirim… mohon tunggu';
    var fd = new FormData(); fd.append('action', 'kartika_spmb_kirim');
    ['nama', 'asal', 'ortu', 'hp', 'email', 'minat', 'situs'].forEach(function (n) { fd.append(n, f.elements[n].value); });
    fd.append('setuju', '1'); fd.append('t', String(Date.now() - t0));
    Promise.all(files.map(function (inp, i) {
      var fl = inp.files[0]; if (!fl) return null;
      return kecilkan(fl).then(function (x) { fd.append('berkas[' + i + ']', x, x.name); return x; });
    })).then(function () {
      return fetch(C.ajax, { method: 'POST', body: fd, credentials: 'same-origin' });
    }).then(function (r) { return r.json().catch(function () { return { ok: false, pesan: 'Maaf, terjadi kendala. Mohon coba lagi, atau hubungi panitia lewat WhatsApp.' }; }); })
      .then(function (j) {
        btn.disabled = false; btn.textContent = 'Kirim Pendaftaran';
        if (!j.ok) { err.textContent = j.pesan || 'Maaf, terjadi kendala. Mohon coba lagi.'; return; }
        done.innerHTML = '<h4>Terima kasih, pendaftaran Ananda sudah kami terima</h4><p>Data dan berkas sudah tersimpan di panitia. Simpan kode pendaftaran ini:</p><p class="sp-kode">' + esc(j.kode) + '</p><p>Saat daftar ulang di sekolah, mohon tetap membawa berkas asli. Kami akan menghubungi lewat WhatsApp bila ada yang perlu dilengkapi.</p>' + (j.wa ? '<a class="btn" target="_blank" rel="noopener" href="' + esc(j.wa) + '">Konfirmasi lewat WhatsApp</a>' : '');
        done.hidden = false; f.querySelectorAll('.sp-fh,.sp-grid,.sp-up,.sp-hint,.sp-files,.sp-ok,#spKirim').forEach(function (x) { x.hidden = true; });
        done.scrollIntoView({ behavior: 'smooth', block: 'center' });
      }).catch(function () {
        btn.disabled = false; btn.textContent = 'Kirim Pendaftaran';
        err.textContent = 'Koneksi terputus saat mengirim. Mohon periksa sinyal lalu coba lagi, atau hubungi panitia lewat WhatsApp.';
      });
  });
})();
