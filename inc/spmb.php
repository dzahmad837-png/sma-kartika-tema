<?php
if (!defined('ABSPATH')) exit;

/* ===== Bagian "SPMB" di beranda — dikelola dari wp-admin (menu "SPMB").
   Satu butir per baris. Kolom dikosongkan = kembali ke teks bawaan. ===== */

function kartika_sp_default(): array {
    return [
        'tahun'  => '2026/2027',
        'sub'    => 'Daftar sekarang, panitia kami siap membantu setiap langkahnya.',
        'alur'   => "Isi formulir | Lengkapi data singkat calon siswa.\nHubungi panitia | Kami menindaklanjuti lewat WhatsApp.\nVerifikasi berkas | Serahkan berkas ke sekolah.\nPengumuman | Hasil seleksi diumumkan resmi.",
        'jadwal' => "Pendaftaran gelombang 1 | Isi tanggal resmi\nSeleksi & verifikasi | Isi tanggal resmi\nPengumuman | Isi tanggal resmi\nDaftar ulang | Isi tanggal resmi",
        'syarat' => "Fotokopi ijazah / SKL SMP\nFotokopi Kartu Keluarga\nPas foto terbaru\nFotokopi akta kelahiran",
        'minat'  => "Umum\nTunas Kartika (calon TNI AD)",
        'wa'     => '',
        'email'  => '',
        'cek'    => 'peringatan',
        'catatan' => 'Calon siswa dari luar kota dapat mengirim berkas lebih dulu dari rumah, sehingga saat daftar ulang di sekolah berkas sudah kami siapkan. Berkas asli tetap mohon dibawa saat daftar ulang.',
        'bantuan_judul' => 'Masih bingung atau ada kendala?',
        'bantuan_teks'  => 'Jangan sungkan bertanya, ya. Panitia SPMB kami dengan senang hati membantu Bapak/Ibu dan Ananda melalui WhatsApp.',
    ];
}

function kartika_sp_raw(): array {
    $o = get_option('kartika_sp', []); if (!is_array($o)) $o = [];
    $r = [];
    foreach (kartika_sp_default() as $k => $d) {
        $v = $o[$k] ?? '';
        $r[$k] = ($k === 'wa' || $k === 'email') ? trim((string)$v) : (trim((string)$v) !== '' ? $v : $d);
    }
    $r['buka'] = !isset($o['buka']) || $o['buka'] !== '0';   // bawaan: dibuka
    return $r;
}

function kartika_sp_baris(string $t): array { return array_values(array_filter(array_map('trim', preg_split('/\R/', $t)))); }
function kartika_sp_pasang(string $t, array $kunci): array {
    $o = [];
    foreach (kartika_sp_baris($t) as $ln) { $p = array_map('trim', explode('|', $ln, 2)); $o[] = [$kunci[0] => $p[0], $kunci[1] => $p[1] ?? '']; }
    return $o;
}

function kartika_sp(): array {
    $r = kartika_sp_raw();
    return [
        'tahun' => $r['tahun'], 'sub' => $r['sub'], 'buka' => $r['buka'], 'wa' => $r['wa'], 'email' => $r['email'], 'cek' => $r['cek'], 'catatan' => $r['catatan'], 'bantuan_judul' => $r['bantuan_judul'], 'bantuan_teks' => $r['bantuan_teks'],
        'alur' => kartika_sp_pasang($r['alur'], ['judul', 'teks']),
        'jadwal' => kartika_sp_pasang($r['jadwal'], ['kegiatan', 'tanggal']),
        'syarat' => kartika_sp_baris($r['syarat']),
        'minat' => kartika_sp_baris($r['minat']),
    ];
}

add_action('wp_enqueue_scripts', function () {
    if (!is_front_page()) return;
    $s = kartika_sp();
    $js = 'window.KONTEN.spmb=Object.assign(window.KONTEN.spmb||{},' . wp_json_encode(['tahun' => $s['tahun'], 'buka' => $s['buka'], 'alur' => $s['alur'], 'jadwal' => $s['jadwal'], 'syarat' => $s['syarat'], 'minat' => $s['minat']]) . ');';
    if ($s['wa'] !== '') $js .= 'window.KONTEN.sekolah.whatsapp=' . wp_json_encode($s['wa']) . ';';
    wp_add_inline_script('kartika-konten', $js, 'after');
}, 20);

add_action('admin_menu', function () {
    add_menu_page('SPMB', 'SPMB', 'edit_pages', 'kartika_sp', function () {
        if (isset($_POST['kartika_sp_n']) && wp_verify_nonce($_POST['kartika_sp_n'], 'kartika_sp')) {
            $in = wp_unslash($_POST['sp'] ?? []);
            $o = ['buka' => empty($in['buka']) ? '0' : '1'];
            foreach (['tahun'] as $k) $o[$k] = sanitize_text_field($in[$k] ?? '');
            $o['wa'] = preg_replace('/\D/', '', (string)($in['wa'] ?? ''));
            $o['catatan'] = sanitize_textarea_field($in['catatan'] ?? '');
            $o['cek'] = in_array($in['cek'] ?? '', ['peringatan', 'ketat', 'mati'], true) ? $in['cek'] : 'peringatan';
            $o['email'] = sanitize_email($in['email'] ?? '');
            $o['bantuan_judul'] = sanitize_text_field($in['bantuan_judul'] ?? '');
            $o['bantuan_teks'] = sanitize_textarea_field($in['bantuan_teks'] ?? '');
            foreach (['sub', 'alur', 'jadwal', 'syarat', 'minat'] as $k) $o[$k] = sanitize_textarea_field($in[$k] ?? '');
            update_option('kartika_sp', $o, false);
            echo '<div class="notice notice-success is-dismissible"><p>Tersimpan. <a href="' . esc_url(home_url('/')) . '#spmb" target="_blank">Lihat di beranda</a></p></div>';
        }
        $r = kartika_sp_raw();
        $ta = fn($k, $rows, $lbl, $ket) => '<tr><th><label for="sp_' . $k . '">' . $lbl . '</label></th><td><textarea id="sp_' . $k . '" name="sp[' . $k . ']" rows="' . $rows . '" class="large-text code">' . esc_textarea($r[$k]) . '</textarea><p class="description">' . $ket . '</p></td></tr>';
        echo '<div class="wrap"><h1>SPMB</h1><p>Teks bagian <strong>SPMB</strong> di beranda: judul, langkah pendaftaran, jadwal, berkas, dan pilihan minat. Tulis <strong>satu butir per baris</strong>; menambah atau menghapus baris langsung mengubah jumlah kartu. Kosongkan kolom untuk kembali ke teks bawaan.</p><form method="post">';
        wp_nonce_field('kartika_sp', 'kartika_sp_n');
        echo '<table class="form-table">';
        echo '<tr><th>Status pendaftaran</th><td><label><input type="checkbox" name="sp[buka]" value="1"' . checked($r['buka'], true, false) . '> Pendaftaran dibuka (formulir tampil)</label><p class="description">Hilangkan centang untuk menutup: formulir diganti pesan “Pendaftaran ditutup”.</p></td></tr>';
        echo '<tr><th><label for="sp_tahun">Tahun ajaran</label></th><td><input id="sp_tahun" name="sp[tahun]" class="regular-text" value="' . esc_attr($r['tahun']) . '"><p class="description">Tampil di judul: “SPMB 2026/2027”.</p></td></tr>';
        echo '<tr><th><label for="sp_sub">Kalimat di bawah judul</label></th><td><textarea id="sp_sub" name="sp[sub]" rows="2" class="large-text">' . esc_textarea($r['sub']) . '</textarea></td></tr>';
        echo $ta('alur', 6, 'Langkah pendaftaran', 'Format: <code>Judul langkah | Keterangan</code>. Nomor 1, 2, 3 dst. otomatis.');
        echo $ta('jadwal', 6, 'Jadwal', 'Format: <code>Kegiatan | Tanggal</code>, contoh <code>Pendaftaran gelombang 1 | 1 Maret – 30 April 2026</code>.');
        echo $ta('syarat', 6, 'Berkas', 'Satu berkas per baris.');
        echo $ta('minat', 3, 'Pilihan minat di formulir', 'Satu pilihan per baris.');
        echo '<tr><th><label for="sp_wa">Nomor WhatsApp panitia</label></th><td><input id="sp_wa" name="sp[wa]" class="regular-text" value="' . esc_attr($r['wa']) . '" placeholder="6281234567890"><p class="description"><strong>Penting:</strong> formulir SPMB mengirim data lewat WhatsApp ke nomor ini, jadi wajib diisi. Format <code>628…</code> tanpa + dan spasi. Nomor yang sama juga dipakai tombol WhatsApp di bagian Kontak.</p></td></tr>';
        echo '<tr><th><label for="sp_cek">Pemeriksaan kejelasan foto</label></th><td><select id="sp_cek" name="sp[cek]">';
        foreach (['peringatan' => 'Beri peringatan, pendaftar boleh tetap mengirim (disarankan)', 'ketat' => 'Wajib lolos: berkas kurang jelas tidak bisa dikirim', 'mati' => 'Nonaktif'] as $k => $l) echo '<option value="' . $k . '"' . selected($r['cek'], $k, false) . '>' . esc_html($l) . '</option>';
        echo '</select><p class="description">Foto yang dipilih diperiksa otomatis di HP/komputer pendaftar sebelum dikirim: buram, terlalu gelap, atau ukuran terlalu kecil. Pemeriksaan ini perkiraan, bisa keliru pada foto tertentu, karena itu mode “peringatan” memberi pendaftar pilihan “Tetap kirim”. Berkas PDF tidak diperiksa. Berkas yang namanya memuat kata “foto” (misal “Pas foto terbaru”) diperiksa dengan ambang lebih longgar.</p></td></tr>';
        echo '<tr><th><label for="sp_cat">Catatan di atas formulir</label></th><td><textarea id="sp_cat" name="sp[catatan]" rows="3" class="large-text">' . esc_textarea($r['catatan']) . '</textarea><p class="description">Penjelasan singkat untuk pendaftar (misalnya yang dari luar kota).</p></td></tr>';
        echo '<tr><th><label for="sp_email">Email penerima pemberitahuan</label></th><td><input id="sp_email" name="sp[email]" type="email" class="regular-text" value="' . esc_attr($r['email']) . '" placeholder="' . esc_attr(get_option('admin_email')) . '"><p class="description">Setiap ada pendaftar baru, pemberitahuan dikirim ke email ini (kosong = email admin situs). Berkas selalu bisa dilihat di menu <strong>Pendaftar SPMB</strong>.</p></td></tr>';
        echo '<tr><th><label for="sp_bj">Kotak bantuan: judul</label></th><td><input id="sp_bj" name="sp[bantuan_judul]" class="large-text" value="' . esc_attr($r['bantuan_judul']) . '"></td></tr>';
        echo '<tr><th><label for="sp_bt">Kotak bantuan: kalimat</label></th><td><textarea id="sp_bt" name="sp[bantuan_teks]" rows="3" class="large-text">' . esc_textarea($r['bantuan_teks']) . '</textarea><p class="description">Tampil di bawah formulir dengan tombol WhatsApp (memakai nomor di atas).</p></td></tr>';
        echo '</table>';
        submit_button('Simpan');
        echo '</form></div>';
    }, 'dashicons-welcome-learn-more', 27);
});
