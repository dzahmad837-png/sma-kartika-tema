<?php
if (!defined('ABSPATH')) exit;

/* ===== "Kartika dalam Angka" di beranda — angka ringkas + 3 grafik, dikelola dari wp-admin (menu "Angka Sekolah").
   Satu data per baris: "Label | Nilai". Grafik otomatis mengikuti angka yang diisi. ===== */

function kartika_ag_default(): array {
    return [
        'judul' => 'Kartika dalam Angka',
        'sub'   => 'Perkembangan siswa, minat, dan prestasi dari tahun ke tahun.',
        'ringkas' => "Siswa aktif | 450\nGuru & staf | 38\nEkstrakurikuler | 12\nAlumni | 2500 | +",
        'g1_judul' => 'Jumlah siswa per tahun',
        'g1' => "2021 | 380\n2022 | 405\n2023 | 420\n2024 | 440\n2025 | 450",
        'g2_judul' => 'Peminat ekstrakurikuler',
        'g2' => "Tunas Kartika | 90\nPramuka | 70\nOlahraga | 80\nSeni | 50\nLainnya | 40",
        'g3_judul' => 'Prestasi per tahun',
        'g3' => "2021 | 4\n2022 | 7\n2023 | 9\n2024 | 12\n2025 | 15",
        'g3m' => '',   // angka prestasi yang diketik sendiri: menimpa hitungan otomatis per tahun
    ];
}

function kartika_ag_nilai($s) {
    $s = str_replace([' ', "\xC2\xA0"], '', trim((string)$s));
    if (preg_match('/^\d{1,3}(\.\d{3})+$/', $s)) $s = str_replace('.', '', $s);   // 2.500 -> 2500
    $s = str_replace(',', '.', $s);
    return is_numeric($s) ? $s + 0 : null;
}

/* teks -> [['label'=>..,'nilai'=>..,'akhiran'=>..], ...] ; baris tanpa angka yang valid dilewati */
function kartika_ag_baris(string $t): array {
    $o = [];
    foreach (preg_split('/\R/', $t) as $ln) {
        $p = array_map('trim', explode('|', $ln));
        if (count($p) < 2 || $p[0] === '') continue;
        $n = kartika_ag_nilai($p[1]);
        if ($n === null || $n < 0) continue;
        $o[] = ['label' => $p[0], 'nilai' => $n, 'akhiran' => $p[2] ?? ''];
    }
    return $o;
}

function kartika_ag_teks(): array {
    $o = [];
    foreach (kartika_ag_default() as $k => $d) {
        $x = get_option('kartika_ag_' . $k, '');
        $o[$k] = trim((string)$x) !== '' ? $x : $d;
    }
    return $o;
}

/* data siap pakai; bila isian tidak valid/kosong, kembali ke bawaan */
function kartika_ag(): array {
    $t = kartika_ag_teks(); $d = kartika_ag_default();
    $r = ['judul' => $t['judul'], 'sub' => $t['sub']];
    $rg = kartika_ag_baris($t['ringkas']); if (!$rg) $rg = kartika_ag_baris($d['ringkas']);
    $r['ringkas'] = array_slice($rg, 0, 4);
    foreach (['g1', 'g2', 'g3'] as $g) {
        $b = kartika_ag_baris($t[$g]); if (!$b) $b = kartika_ag_baris($d[$g]);
        $b = array_slice($b, 0, 12);
        $r[$g] = ['judul' => $t[$g . '_judul'], 'label' => array_column($b, 'label'), 'nilai' => array_column($b, 'nilai')];
    }
    return $r;
}

/* timpa KONTEN.angka & KONTEN.grafik di beranda */
add_action('wp_enqueue_scripts', function () {
    if (!is_front_page()) return;
    $a = kartika_ag();
    $a['g3'] = kartika_prestasi_grafik($a['g3'], kartika_ag_baris(kartika_ag_teks()['g3m']));   // dari berita, kecuali tahun yang diisi manual
    $js = 'window.KONTEN.angka=' . wp_json_encode($a['ringkas']) . ';window.KONTEN.grafik={siswa:' . wp_json_encode($a['g1']) . ',ekskul:' . wp_json_encode($a['g2']) . ',prestasi:' . wp_json_encode($a['g3']) . '};';
    wp_add_inline_script('kartika-konten', $js, 'after');
}, 20);

add_action('admin_menu', function () {
    add_menu_page('Angka Sekolah', 'Angka Sekolah', 'edit_pages', 'kartika_ag', function () {
        $d = kartika_ag_default();
        if (isset($_POST['kartika_ag_n']) && wp_verify_nonce($_POST['kartika_ag_n'], 'kartika_ag')) {
            foreach ($d as $k => $_) {
                if (!isset($_POST[$k])) continue;   // isian yang tidak ada di formulir dibiarkan
                $v = sanitize_textarea_field(wp_unslash($_POST[$k] ?? ''));
                update_option('kartika_ag_' . $k, $v, false);
            }
            echo '<div class="notice notice-success is-dismissible"><p>Tersimpan. <a href="' . esc_url(home_url('/')) . '#data" target="_blank">Lihat di beranda</a></p></div>';
        }
        $t = kartika_ag_teks();
        $f = function ($k, $r, $judul) use ($t) {
            return '<tr><th><label for="' . $k . '">' . $judul . '</label></th><td><textarea id="' . $k . '" name="' . $k . '" rows="' . $r . '" class="large-text code">' . esc_textarea($t[$k]) . '</textarea></td></tr>';
        };
        $i = fn($k, $judul) => '<tr><th><label for="' . $k . '">' . $judul . '</label></th><td><input id="' . $k . '" name="' . $k . '" type="text" class="regular-text" value="' . esc_attr($t[$k]) . '"></td></tr>';
        echo '<div class="wrap"><h1>Angka Sekolah</h1>';
        echo '<p>Bagian <strong>“Kartika dalam Angka”</strong> di beranda. Tulis <strong>satu data per baris</strong> dengan format <code>Label | Nilai</code>. Grafik otomatis mengikuti angka yang Anda isi; menambah atau menghapus baris langsung mengubah grafiknya.</p>';
        echo '<p><strong>Catatan:</strong> tulis angka tanpa titik pemisah ribuan (contoh <code>2500</code>). Kolom yang dikosongkan kembali ke isi bawaan (angka contoh), jadi pastikan diganti dengan data sekolah yang sebenarnya.</p>';
        echo '<form method="post">'; wp_nonce_field('kartika_ag', 'kartika_ag_n');
        echo '<h2>Judul bagian</h2><table class="form-table">' . $i('judul', 'Judul') . $i('sub', 'Keterangan') . '</table>';
        echo '<h2>Angka ringkas (4 kotak)</h2><table class="form-table">' . $f('ringkas', 5, 'Label | Nilai | Akhiran') . '</table><p class="description">Akhiran boleh dikosongkan; contoh <code>Alumni | 2500 | +</code> menampilkan “2.500+”. Maksimal 4 baris.</p>';
        echo '<h2>Grafik batang (jumlah siswa per tahun)</h2><table class="form-table">' . $i('g1_judul', 'Judul') . $f('g1', 7, 'Data') . '</table>';
        echo '<h2>Peminat ekstrakurikuler</h2><p class="description">Isi dengan <strong>jumlah siswa peminat tiap ekskul</strong> (satu siswa boleh mengikuti lebih dari satu ekskul, jadi jumlahnya tidak harus sama dengan total siswa). Persentase dihitung dari <strong>jumlah siswa tahun terbaru</strong>, yaitu data paling bawah di grafik batang, dan tahunnya ikut tampil otomatis.</p><table class="form-table">' . $i('g2_judul', 'Judul') . $f('g2', 7, 'Data') . '</table>';
        $hitung = kartika_prestasi_per_tahun(); ksort($hitung);
        $ringkas = $hitung ? implode(', ', array_map(fn($th, $n) => $th . ' = ' . $n, array_keys($hitung), $hitung)) : 'belum ada';
        echo '<h2>Grafik garis (prestasi)</h2><p class="description">Angka dihitung otomatis dari kotak "Prestasi" di tiap berita, menurut tahun terbitnya.<br><strong>Hitungan otomatis saat ini:</strong> ' . esc_html($ringkas) . '.</p>';
        echo '<table class="form-table">' . $i('g3_judul', 'Judul') . $f('g3m', 7, 'Angka manual (boleh kosong)') . '</table>';
        echo '<p class="description">Format <code>Tahun | Angka</code>, contoh <code>2025 | 12</code>. Tahun yang ditulis di sini memakai angka Anda; tahun lain tetap otomatis. Hapus barisnya untuk kembali ke otomatis. Selama sebuah tahun diisi manual, berita baru tahun itu tidak menambah angkanya.</p>';
        submit_button('Simpan');
        echo '</form></div>';
    }, 'dashicons-chart-bar', 24);
});
