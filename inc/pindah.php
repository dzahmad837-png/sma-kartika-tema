<?php
if (!defined('ABSPATH')) exit;

/* ===== Pindah Data: ekspor dari situs uji, impor ke situs utama =====
   Yang dipindah: pengaturan tema (opsi kartika_*), daftar Guru & Staf beserta foto, foto Program Unggulan.
   Yang TIDAK disentuh: berita, halaman, pengguna, plugin, dan data pendaftar SPMB. */

function kartika_pindah_opsi_ok(string $n): bool {
    return (bool)preg_match('/^kartika_[a-z0-9_]+$/', $n) && !in_array($n, ['kartika_rw'], true);
}
function kartika_pindah_bersih($v, int $d = 0) {
    if ($d > 6) return null;
    if (is_array($v)) { $o = []; foreach ($v as $k => $x) { if (is_string($k) || is_int($k)) $o[$k] = kartika_pindah_bersih($x, $d + 1); } return $o; }
    return (is_scalar($v) || $v === null) ? $v : null;
}

add_action('admin_menu', function () {
    add_management_page('Pindah Data Kartika', 'Pindah Data Kartika', 'manage_options', 'kartika_pindah', 'kartika_pindah_halaman');
});

function kartika_pindah_halaman() {
    $hasil = get_transient('kartika_pindah_hasil_' . get_current_user_id());
    if ($hasil) delete_transient('kartika_pindah_hasil_' . get_current_user_id());
    echo '<div class="wrap"><h1>Pindah Data Kartika</h1>';
    if ($hasil) echo '<div class="notice notice-' . esc_attr($hasil['t']) . '"><p>' . wp_kses_post($hasil['m']) . '</p></div>';
    echo '<p>Alat ini memindahkan <strong>pengaturan tema</strong>, <strong>daftar Guru &amp; Staf (beserta foto)</strong>, dan <strong>foto Program Unggulan</strong> dari satu situs ke situs lain. Berita, halaman, pengguna, dan data pendaftar SPMB <strong>tidak</strong> ikut dan tidak diubah.</p>';
    echo '<h2>1. Ekspor (di situs asal)</h2><p><a class="button button-primary" href="' . esc_url(wp_nonce_url(admin_url('admin-post.php?action=kartika_pindah_ekspor'), 'kartika_pindah_ekspor')) . '">Unduh berkas data</a></p>';
    echo '<h2>2. Impor (di situs tujuan)</h2><form method="post" enctype="multipart/form-data" action="' . esc_url(admin_url('admin-post.php')) . '">';
    echo '<input type="hidden" name="action" value="kartika_pindah_impor">'; wp_nonce_field('kartika_pindah_impor');
    echo '<p><input type="file" name="berkas" accept=".json,application/json" required></p>';
    echo '<p><button class="button button-primary" onclick="return confirm(\'Pengaturan tema dan data Guru & Staf di situs ini akan ditimpa. Lanjut?\')">Impor sekarang</button></p>';
    echo '<p class="description">Foto diunduh dari situs asal, jadi situs asal harus masih bisa dibuka saat impor. Mengimpor dua kali aman: data yang sama diperbarui, bukan digandakan.</p></form></div>';
}

function kartika_pindah_url_foto(int $id): string {
    return ($id && wp_attachment_is_image($id)) ? (string)wp_get_attachment_url($id) : '';
}

add_action('admin_post_kartika_pindah_ekspor', function () {
    if (!current_user_can('manage_options')) wp_die('Tidak diizinkan');
    check_admin_referer('kartika_pindah_ekspor');
    global $wpdb;
    $nama = $wpdb->get_col("SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE 'kartika\\_%'");
    $opsi = [];
    foreach ($nama as $n) if (kartika_pindah_opsi_ok($n)) $opsi[$n] = get_option($n);
    $tg = $opsi['kartika_tg'] ?? [];
    $tunas_foto = is_array($tg) ? kartika_pindah_url_foto((int)($tg['foto'] ?? 0)) : '';
    $guru = [];
    foreach (get_posts(['post_type' => 'kartika_guru', 'numberposts' => -1, 'post_status' => ['publish', 'draft', 'private'], 'orderby' => ['menu_order' => 'ASC', 'ID' => 'ASC']]) as $p) {
        $guru[] = [
            'judul' => $p->post_title, 'isi' => $p->post_content, 'urutan' => (int)$p->menu_order, 'status' => $p->post_status,
            'jab' => get_post_meta($p->ID, 'kartika_jab', true), 'peran' => get_post_meta($p->ID, 'kartika_peran', true), 'kutipan' => get_post_meta($p->ID, 'kartika_kutipan', true),
            'foto' => kartika_pindah_url_foto((int)get_post_thumbnail_id($p->ID)),
        ];
    }
    $out = ['kartika_pindah' => 1, 'asal' => home_url(), 'waktu' => gmdate('c'), 'opsi' => $opsi, 'tunas_foto' => $tunas_foto, 'guru' => $guru];
    nocache_headers();
    header('Content-Type: application/json; charset=utf-8');
    header('Content-Disposition: attachment; filename="kartika-data-' . gmdate('Ymd-His') . '.json"');
    echo wp_json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    exit;
});

/* unduh foto ke Pustaka Media; kalau URL yang sama sudah pernah diimpor, pakai yang ada */
function kartika_pindah_foto(string $url): int {
    if (!preg_match('#^https?://#i', $url)) return 0;
    $ada = get_posts(['post_type' => 'attachment', 'post_status' => 'inherit', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => '_kartika_sumber', 'meta_value' => $url]);
    if ($ada) return (int)$ada[0];
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';
    $tmp = download_url($url, 60);
    if (is_wp_error($tmp)) return 0;
    $id = media_handle_sideload(['name' => sanitize_file_name(basename(wp_parse_url($url, PHP_URL_PATH))), 'tmp_name' => $tmp], 0);
    if (is_wp_error($id)) { @unlink($tmp); return 0; }
    update_post_meta($id, '_kartika_sumber', esc_url_raw($url));
    return (int)$id;
}

add_action('admin_post_kartika_pindah_impor', function () {
    if (!current_user_can('manage_options')) wp_die('Tidak diizinkan');
    check_admin_referer('kartika_pindah_impor');
    @set_time_limit(300);
    $balik = function (string $t, string $m) {
        set_transient('kartika_pindah_hasil_' . get_current_user_id(), ['t' => $t, 'm' => $m], 300);
        wp_safe_redirect(admin_url('tools.php?page=kartika_pindah')); exit;
    };
    $f = $_FILES['berkas'] ?? null;
    if (!$f || ($f['error'] ?? 1) !== UPLOAD_ERR_OK || $f['size'] > 5 * MB_IN_BYTES) $balik('error', 'Berkas gagal diunggah atau lebih dari 5 MB.');
    $d = json_decode((string)file_get_contents($f['tmp_name']), true);
    if (!is_array($d) || empty($d['kartika_pindah']) || !isset($d['opsi']) || !is_array($d['opsi'])) $balik('error', 'Berkas ini bukan berkas data dari Pindah Data Kartika.');

    $nOpsi = 0;
    foreach ($d['opsi'] as $n => $v) {
        if (!is_string($n) || !kartika_pindah_opsi_ok($n)) continue;
        $v = kartika_pindah_bersih($v);
        if ($n === 'kartika_tg' && is_array($v)) {
            $v['foto'] = !empty($d['tunas_foto']) ? kartika_pindah_foto((string)$d['tunas_foto']) : 0;
        }
        update_option($n, $v); $nOpsi++;
    }

    $nGuru = 0; $gagalFoto = 0;
    foreach ((array)($d['guru'] ?? []) as $g) {
        if (!is_array($g) || empty($g['judul'])) continue;
        $judul = sanitize_text_field((string)$g['judul']);
        $ada = get_posts(['post_type' => 'kartika_guru', 'title' => $judul, 'numberposts' => 1, 'post_status' => 'any', 'fields' => 'ids']);
        $st = in_array($g['status'] ?? '', ['publish', 'draft', 'private'], true) ? $g['status'] : 'publish';
        $arg = ['post_type' => 'kartika_guru', 'post_title' => $judul, 'post_content' => wp_kses_post((string)($g['isi'] ?? '')), 'menu_order' => (int)($g['urutan'] ?? 0), 'post_status' => $st];
        if ($ada) { $arg['ID'] = (int)$ada[0]; $id = wp_update_post($arg, true); } else { $id = wp_insert_post($arg, true); }
        if (!$id || is_wp_error($id)) continue;
        $jab = (string)($g['jab'] ?? 'Guru'); if (!isset(KARTIKA_JAB[$jab])) $jab = 'Guru';
        update_post_meta($id, 'kartika_jab', $jab);
        update_post_meta($id, 'kartika_peran', sanitize_text_field((string)($g['peran'] ?? '')));
        update_post_meta($id, 'kartika_kutipan', sanitize_textarea_field((string)($g['kutipan'] ?? '')));
        if (!empty($g['foto'])) { $a = kartika_pindah_foto((string)$g['foto']); if ($a) set_post_thumbnail($id, $a); else $gagalFoto++; }
        $nGuru++;
    }
    delete_transient('kartika_guru_v1');
    $pesan = "Selesai: <strong>$nOpsi</strong> pengaturan dan <strong>$nGuru</strong> data guru/staf diimpor.";
    if ($gagalFoto) $pesan .= " <strong>$gagalFoto foto gagal diunduh</strong> (cek apakah situs asal bisa dibuka), lalu impor ulang.";
    $balik($gagalFoto ? 'warning' : 'success', $pesan);
});
