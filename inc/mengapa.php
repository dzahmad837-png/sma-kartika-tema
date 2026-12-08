<?php
if (!defined('ABSPATH')) exit;

/* ===== Bagian "Mengapa SMA KARTIKA IV-2 JEMBER?" di beranda — kalimat pengantar + 5 poin (kartu), dikelola dari wp-admin (menu "Mengapa Kami").
   Ikon dan tujuan klik tiap kartu tetap; yang diedit: teks. Kolom dikosongkan = kembali ke teks bawaan. ===== */

function kartika_mg_default(): array {
    return [
        'pra' => 'Mengapa',
        'sub' => 'Karakter kuat, prestasi nyata, dan jalan menuju cita-cita. Inilah yang membuat kami berbeda.',
        'k' => [
            ['judul' => 'Tunas Kartika', 'teks' => 'Pembinaan khusus bagi siswa yang bercita-cita menjadi prajurit TNI AD.', 'label' => 'Lihat program'],
            ['judul' => 'Program 5 Nilai Kartika (5NK)', 'teks' => 'Program Yayasan Kartika Jaya untuk membentuk generasi Kartika yang utuh.', 'label' => 'Kenali nilai kami'],
            ['judul' => 'Naungan Yayasan Kartika Jaya', 'teks' => 'Dibina yayasan dengan nilai disiplin dan kebangsaan.', 'label' => 'Profil sekolah'],
            ['judul' => 'Ekstrakurikuler Beragam', 'teks' => 'Wadah bakat dan minat siswa di luar jam pelajaran.', 'label' => 'Lihat ekskul'],
            ['judul' => 'SPMB Mudah', 'teks' => 'Daftar online, panitia kami mendampingi setiap langkah.', 'label' => 'Daftar sekarang'],
        ],
    ];
}

/* nilai tersimpan (kosong -> bawaan) */
function kartika_mg(): array {
    $d = kartika_mg_default();
    $o = get_option('kartika_mg', []);
    if (!is_array($o)) $o = [];
    $r = ['pra' => trim($o['pra'] ?? '') !== '' ? $o['pra'] : $d['pra'], 'sub' => trim($o['sub'] ?? '') !== '' ? $o['sub'] : $d['sub'], 'k' => []];
    foreach ($d['k'] as $i => $dk) {
        foreach ($dk as $f => $dv) {
            $v = $o['k'][$i][$f] ?? '';
            $r['k'][$i][$f] = trim((string)$v) !== '' ? $v : $dv;
        }
    }
    return $r;
}

add_action('wp_enqueue_scripts', function () {
    if (!is_front_page()) return;
    $m = kartika_mg();
    $js = 'window.KONTEN.mengapa={pra:' . wp_json_encode($m['pra']) . ',sub:' . wp_json_encode($m['sub']) . '};'
        . '(function(m){window.KONTEN.keunggulan.forEach(function(k,i){if(m[i]){k.judul=m[i].judul;k.teks=m[i].teks;k.label=m[i].label}})})(' . wp_json_encode($m['k']) . ');';
    wp_add_inline_script('kartika-konten', $js, 'after');
}, 20);

add_action('admin_menu', function () {
    add_menu_page('Mengapa Kami', 'Mengapa Kami', 'edit_pages', 'kartika_mg', function () {
        if (isset($_POST['kartika_mg_n']) && wp_verify_nonce($_POST['kartika_mg_n'], 'kartika_mg')) {
            $in = wp_unslash($_POST['mg'] ?? []);
            $o = ['pra' => sanitize_text_field($in['pra'] ?? ''), 'sub' => sanitize_textarea_field($in['sub'] ?? ''), 'k' => []];
            for ($i = 0; $i < 5; $i++) foreach (['judul', 'label'] as $f) $o['k'][$i][$f] = sanitize_text_field($in['k'][$i][$f] ?? '');
            for ($i = 0; $i < 5; $i++) $o['k'][$i]['teks'] = sanitize_textarea_field($in['k'][$i]['teks'] ?? '');
            update_option('kartika_mg', $o, false);
            echo '<div class="notice notice-success is-dismissible"><p>Tersimpan. <a href="' . esc_url(home_url('/')) . '#tentang" target="_blank">Lihat di beranda</a></p></div>';
        }
        $m = kartika_mg();
        echo '<div class="wrap"><h1>Mengapa Kami</h1><p>Teks bagian <strong>“Mengapa SMA KARTIKA IV-2 JEMBER?”</strong> di beranda: kalimat pengantar dan 5 poin (kartu). Kosongkan satu kolom untuk kembali ke teks bawaan. Ikon dan tujuan klik tiap kartu tidak berubah.</p><form method="post">';
        wp_nonce_field('kartika_mg', 'kartika_mg_n');
        echo '<h2>Kalimat pengantar</h2><table class="form-table"><tr><th><label>Kata pembuka</label></th><td><input name="mg[pra]" class="regular-text" value="' . esc_attr($m['pra']) . '"> <span class="description">Tampil sebagai “<em>Mengapa</em> SMA KARTIKA IV-2 JEMBER?” (nama sekolah otomatis)</span></td></tr>';
        echo '<tr><th><label>Kalimat di bawah judul</label></th><td><textarea name="mg[sub]" rows="3" class="large-text">' . esc_textarea($m['sub']) . '</textarea></td></tr></table>';
        foreach ($m['k'] as $i => $k) {
            $n = $i + 1;
            echo '<h2>Poin ' . $n . '</h2><table class="form-table">';
            echo '<tr><th>Judul</th><td><input name="mg[k][' . $i . '][judul]" class="large-text" value="' . esc_attr($k['judul']) . '"></td></tr>';
            echo '<tr><th>Keterangan</th><td><textarea name="mg[k][' . $i . '][teks]" rows="2" class="large-text">' . esc_textarea($k['teks']) . '</textarea></td></tr>';
            echo '<tr><th>Tulisan tombol</th><td><input name="mg[k][' . $i . '][label]" class="regular-text" value="' . esc_attr($k['label']) . '"></td></tr></table>';
        }
        submit_button('Simpan');
        echo '</form></div>';
    }, 'dashicons-star-filled', 25);
});
