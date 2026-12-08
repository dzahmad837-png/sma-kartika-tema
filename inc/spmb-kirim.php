<?php
if (!defined('ABSPATH')) exit;

/* ===== Pendaftaran SPMB lewat website: data + berkas (PDF/JPG/PNG) disimpan di server, TIDAK bisa diakses publik,
   dilihat & diunduh dari wp-admin → "Pendaftar SPMB". Pemberitahuan dikirim ke email panitia. ===== */

const KARTIKA_SPMB_EXT  = ['pdf' => 'application/pdf', 'jpg|jpeg' => 'image/jpeg', 'png' => 'image/png'];
const KARTIKA_SPMB_STAT = ['baru' => 'Baru masuk', 'periksa' => 'Sedang diperiksa', 'lengkap' => 'Berkas lengkap', 'kurang' => 'Perlu dilengkapi'];

function kartika_spmb_maks(): int { return min(5 * MB_IN_BYTES, wp_max_upload_size() ?: 5 * MB_IN_BYTES); }

function kartika_spmb_dir(): string {
    /* utamakan folder DI LUAR folder web (tidak mungkin dibuka lewat alamat situs); bila tidak bisa, pakai folder uploads yang dikunci .htaccess */
    $luar = dirname(untrailingslashit(ABSPATH)) . '/spmb-private';
    $u = wp_upload_dir(); $dalam = trailingslashit($u['basedir']) . 'spmb-private';
    $d = $dalam;
    if (is_dir($luar) || (@is_writable(dirname($luar)) && @mkdir($luar, 0750))) { if (is_dir($luar) && is_writable($luar)) $d = $luar; }
    if (!is_dir($d)) wp_mkdir_p($d);
    if (!is_file($d . '/.htaccess')) {
        @file_put_contents($d . '/.htaccess', "# berkas pendaftar: tidak boleh diakses langsung\n<IfModule mod_authz_core.c>\nRequire all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\nOrder allow,deny\nDeny from all\n</IfModule>\n");
        @file_put_contents($d . '/index.php', "<?php // diam\n");
    }
    return $d;
}

/* cari berkas di lokasi sekarang, atau di lokasi cadangan (bila hosting berubah) */
function kartika_spmb_cari(string $rel): string {
    if ($rel === '' || strpos($rel, '..') !== false) return '';
    $u = wp_upload_dir();
    foreach ([kartika_spmb_dir(), dirname(untrailingslashit(ABSPATH)) . '/spmb-private', trailingslashit($u['basedir']) . 'spmb-private'] as $d) if (is_file($d . '/' . $rel)) return $d . '/' . $rel;
    return '';
}

add_action('init', function () {
    register_post_type('kartika_spmb', [
        'labels' => ['name' => 'Pendaftar SPMB', 'singular_name' => 'Pendaftar', 'menu_name' => 'Pendaftar SPMB', 'edit_item' => 'Data pendaftar', 'search_items' => 'Cari pendaftar', 'not_found' => 'Belum ada pendaftar.', 'all_items' => 'Semua pendaftar'],
        'public' => false, 'show_ui' => true, 'show_in_menu' => true, 'menu_icon' => 'dashicons-groups', 'menu_position' => 28,
        'supports' => ['title'], 'capability_type' => 'page', 'map_meta_cap' => true,
        'capabilities' => ['create_posts' => 'do_not_allow'],
    ]);
});

/* ---------- penerimaan formulir (AJAX) ---------- */
add_action('wp_ajax_nopriv_kartika_spmb_kirim', 'kartika_spmb_kirim');
add_action('wp_ajax_kartika_spmb_kirim', 'kartika_spmb_kirim');

function kartika_spmb_gagal(string $pesan, int $kode = 400) { wp_send_json(['ok' => false, 'pesan' => $pesan], $kode); }

function kartika_spmb_kirim() {
    $sp = kartika_sp();
    if (!$sp['buka']) kartika_spmb_gagal('Mohon maaf, pendaftaran sedang ditutup.');
    if (!empty($_POST['situs'])) wp_send_json(['ok' => true, 'kode' => 'OK']);                       // jebakan bot: sengaja dibuat seolah berhasil
    $ip = md5($_SERVER['REMOTE_ADDR'] ?? ''); $kunci = 'kartika_spmb_rl_' . $ip; $n = (int)get_transient($kunci);
    if ($n >= 6) kartika_spmb_gagal('Pengiriman terlalu sering. Mohon coba lagi sekitar satu jam lagi, atau hubungi panitia lewat WhatsApp.', 429);

    $nama = sanitize_text_field(wp_unslash($_POST['nama'] ?? '')); $asal = sanitize_text_field(wp_unslash($_POST['asal'] ?? ''));
    $ortu = sanitize_text_field(wp_unslash($_POST['ortu'] ?? '')); $hp = preg_replace('/[\s\-]/', '', sanitize_text_field(wp_unslash($_POST['hp'] ?? '')));
    $email = sanitize_email(wp_unslash($_POST['email'] ?? '')); $minat = sanitize_text_field(wp_unslash($_POST['minat'] ?? ''));
    if (mb_strlen($nama) < 3 || mb_strlen($asal) < 3) kartika_spmb_gagal('Mohon lengkapi nama calon siswa dan asal sekolah.');
    if (!preg_match('/^(\+62|62|0)8\d{7,12}$/', $hp)) kartika_spmb_gagal('Mohon periksa nomor WhatsApp (contoh: 081234567890).');
    if ($email !== '' && !is_email($email)) kartika_spmb_gagal('Alamat email tampaknya belum tepat.');
    if (empty($_POST['setuju'])) kartika_spmb_gagal('Mohon centang persetujuan penggunaan data dan berkas.');
    if (!in_array($minat, $sp['minat'], true)) $minat = $sp['minat'][0] ?? '';

    /* berkas */
    $berkas = []; $total = 0; $maks = kartika_spmb_maks();
    if (!empty($_FILES['berkas']['name']) && is_array($_FILES['berkas']['name'])) {
        foreach ($_FILES['berkas']['name'] as $i => $asli) {
            $err = $_FILES['berkas']['error'][$i];
            if ($err === UPLOAD_ERR_NO_FILE) continue;
            $label = $sp['syarat'][$i] ?? ('Berkas ' . ($i + 1));
            if ($err !== UPLOAD_ERR_OK) kartika_spmb_gagal('Berkas “' . $label . '” belum berhasil diunggah (mungkin terlalu besar). Ukuran maksimal ' . size_format($maks) . ' per berkas.');
            $sz = (int)$_FILES['berkas']['size'][$i]; $tmp = $_FILES['berkas']['tmp_name'][$i];
            if ($sz > $maks) kartika_spmb_gagal('Berkas “' . $label . '” terlalu besar. Ukuran maksimal ' . size_format($maks) . ' per berkas.');
            $tipe = wp_check_filetype_and_ext($tmp, sanitize_file_name($asli), KARTIKA_SPMB_EXT);
            if (empty($tipe['ext'])) kartika_spmb_gagal('Berkas “' . $label . '” harus berformat PDF, JPG, atau PNG.');
            $total += $sz; $berkas[] = ['i' => (int)$i, 'label' => $label, 'tmp' => $tmp, 'ext' => $tipe['ext'], 'size' => $sz];
        }
    }
    if ($total > 25 * MB_IN_BYTES) kartika_spmb_gagal('Total ukuran berkas terlalu besar (maksimal 25 MB). Mohon perkecil ukurannya.');

    /* simpan */
    $kode = 'SPMB-' . strtoupper(wp_generate_password(6, false, false));
    $pid = wp_insert_post(['post_type' => 'kartika_spmb', 'post_status' => 'publish', 'post_title' => $nama . ' — ' . $kode], true);
    if (is_wp_error($pid)) kartika_spmb_gagal('Maaf, terjadi kendala di sistem kami. Mohon coba lagi atau hubungi panitia lewat WhatsApp.', 500);
    $simpan = [];
    if ($berkas) {
        $dir = kartika_spmb_dir() . '/' . wp_generate_password(20, false, false); wp_mkdir_p($dir);
        foreach ($berkas as $b) {
            $nm = sanitize_title($b['label']) . '-' . $b['i'] . '.' . $b['ext'];
            if (@move_uploaded_file($b['tmp'], $dir . '/' . $nm)) $simpan[] = ['label' => $b['label'], 'rel' => basename($dir) . '/' . $nm, 'size' => $b['size']];
        }
        if (count($simpan) !== count($berkas)) { wp_delete_post($pid, true); kartika_spmb_gagal('Maaf, berkas belum berhasil disimpan. Mohon coba lagi atau hubungi panitia lewat WhatsApp.', 500); }
    }
    update_post_meta($pid, 'k_data', ['kode' => $kode, 'nama' => $nama, 'asal' => $asal, 'ortu' => $ortu, 'hp' => $hp, 'email' => $email, 'minat' => $minat, 'tahun' => $sp['tahun'], 'berkas' => $simpan]);
    update_post_meta($pid, 'k_status', 'baru');
    set_transient($kunci, $n + 1, HOUR_IN_SECONDS);

    /* email ke panitia (gagal kirim tidak mengganggu: data tetap tersimpan di wp-admin) */
    $tujuan = $sp['email'] ?: get_option('admin_email');
    $isi = "Ada pendaftar SPMB {$sp['tahun']} baru lewat website.\n\nKode: $kode\nNama: $nama\nAsal sekolah: $asal\nOrang tua/wali: " . ($ortu ?: '-') . "\nWhatsApp: $hp\nEmail: " . ($email ?: '-') . "\nMinat: $minat\nBerkas diunggah: " . count($simpan) . "\n\nLihat & unduh berkas:\n" . admin_url('post.php?post=' . $pid . '&action=edit') . "\n";
    @wp_mail($tujuan, '[SPMB] ' . $nama . ' (' . $kode . ')', $isi);

    $wa = '';
    if ($sp['wa'] !== '') $wa = 'https://wa.me/' . $sp['wa'] . '?text=' . rawurlencode("Assalamu'alaikum, saya sudah mengirim berkas SPMB lewat website SMA Kartika IV-2 Jember.\nKode: $kode\nNama calon siswa: $nama");
    wp_send_json(['ok' => true, 'kode' => $kode, 'wa' => $wa]);
}

/* ---------- wp-admin ---------- */
add_filter('manage_kartika_spmb_posts_columns', function () {
    return ['cb' => '<input type="checkbox">', 'title' => 'Pendaftar', 'asal' => 'Asal sekolah', 'minat' => 'Minat', 'hp' => 'WhatsApp', 'berkas' => 'Berkas', 'status' => 'Status', 'date' => 'Masuk'];
});
add_action('manage_kartika_spmb_posts_custom_column', function ($c, $id) {
    $d = get_post_meta($id, 'k_data', true) ?: [];
    if ($c === 'asal') echo esc_html($d['asal'] ?? '');
    if ($c === 'minat') echo esc_html($d['minat'] ?? '');
    if ($c === 'hp') echo esc_html($d['hp'] ?? '');
    if ($c === 'berkas') echo count($d['berkas'] ?? []);
    if ($c === 'status') echo esc_html(KARTIKA_SPMB_STAT[get_post_meta($id, 'k_status', true)] ?? 'Baru masuk');
}, 10, 2);

add_action('add_meta_boxes_kartika_spmb', function () {
    add_meta_box('k_spmb', 'Data & berkas pendaftar', function ($p) {
        $d = get_post_meta($p->ID, 'k_data', true) ?: []; $st = get_post_meta($p->ID, 'k_status', true) ?: 'baru';
        wp_nonce_field('k_spmb', 'k_spmb_n');
        $b = fn($l, $v) => '<tr><th style="text-align:left;padding:4px 14px 4px 0">' . $l . '</th><td>' . ($v !== '' ? esc_html($v) : '-') . '</td></tr>';
        echo '<table>' . $b('Kode', $d['kode'] ?? '') . $b('Nama calon siswa', $d['nama'] ?? '') . $b('Asal sekolah', $d['asal'] ?? '') . $b('Orang tua / wali', $d['ortu'] ?? '') . $b('Email', $d['email'] ?? '') . $b('Minat', $d['minat'] ?? '') . $b('SPMB', $d['tahun'] ?? '');
        $hp = $d['hp'] ?? ''; $wa = preg_replace('/^0/', '62', preg_replace('/\D/', '', $hp));
        echo '<tr><th style="text-align:left;padding:4px 14px 4px 0">WhatsApp</th><td>' . esc_html($hp) . ($wa ? ' &nbsp;<a class="button button-small" target="_blank" rel="noopener" href="https://wa.me/' . esc_attr($wa) . '">Hubungi lewat WhatsApp</a>' : '') . '</td></tr></table>';
        echo '<h4>Berkas</h4>';
        if (empty($d['berkas'])) echo '<p><em>Tidak ada berkas diunggah (mungkin akan menyusul).</em></p>';
        else { echo '<ul>'; foreach ($d['berkas'] as $i => $f) echo '<li>' . esc_html($f['label']) . ' — <a href="' . esc_url(wp_nonce_url(admin_url('admin-post.php?action=kartika_spmb_unduh&id=' . $p->ID . '&i=' . $i), 'unduh_' . $p->ID . '_' . $i)) . '">Unduh</a> (' . esc_html(size_format($f['size'])) . ')</li>'; echo '</ul>'; if (class_exists('ZipArchive')) echo '<p><a class="button" href="' . esc_url(wp_nonce_url(admin_url('admin-post.php?action=kartika_spmb_zip&id=' . $p->ID), 'zip_' . $p->ID)) . '">Unduh semua berkas (ZIP) untuk arsip</a></p>'; }
        echo '<h4>Status</h4><select name="k_status">'; foreach (KARTIKA_SPMB_STAT as $k => $l) echo '<option value="' . $k . '"' . selected($st, $k, false) . '>' . esc_html($l) . '</option>'; echo '</select>';
    }, 'kartika_spmb', 'normal', 'high');
});
add_action('save_post_kartika_spmb', function ($id) {
    if (!isset($_POST['k_spmb_n']) || !wp_verify_nonce($_POST['k_spmb_n'], 'k_spmb') || !current_user_can('edit_post', $id)) return;
    $s = sanitize_key($_POST['k_status'] ?? 'baru'); if (isset(KARTIKA_SPMB_STAT[$s])) update_post_meta($id, 'k_status', $s);
});

add_action('admin_post_kartika_spmb_unduh', function () {
    $id = (int)($_GET['id'] ?? 0); $i = (int)($_GET['i'] ?? 0);
    if (!current_user_can('edit_post', $id) || !wp_verify_nonce($_GET['_wpnonce'] ?? '', 'unduh_' . $id . '_' . $i)) wp_die('Tidak diizinkan.', 403);
    $d = get_post_meta($id, 'k_data', true); $f = $d['berkas'][$i] ?? null; if (!$f) wp_die('Berkas tidak ditemukan.', 404);
    $path = kartika_spmb_cari($f['rel']); if (!$path) wp_die('Berkas tidak ditemukan.', 404);
    $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION)); $mime = ['pdf' => 'application/pdf', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'][$ext] ?? 'application/octet-stream';
    $nm = sanitize_file_name(($d['nama'] ?? 'pendaftar') . '-' . $f['label'] . '.' . $ext);
    nocache_headers(); header('Content-Type: ' . $mime); header('X-Content-Type-Options: nosniff'); header('Content-Length: ' . filesize($path)); header('Content-Disposition: attachment; filename="' . $nm . '"');
    readfile($path); exit;
});

/* semua berkas satu pendaftar dalam satu ZIP — memudahkan arsip/cadangan ke komputer atau Google Drive sekolah */
add_action('admin_post_kartika_spmb_zip', function () {
    $id = (int)($_GET['id'] ?? 0);
    if (!current_user_can('edit_post', $id) || !wp_verify_nonce($_GET['_wpnonce'] ?? '', 'zip_' . $id) || !class_exists('ZipArchive')) wp_die('Tidak diizinkan.', 403);
    $d = get_post_meta($id, 'k_data', true); if (empty($d['berkas'])) wp_die('Tidak ada berkas.', 404);
    require_once ABSPATH . 'wp-admin/includes/file.php';
    $tmp = wp_tempnam('spmb.zip'); $z = new ZipArchive();
    if ($z->open($tmp, ZipArchive::OVERWRITE) !== true) wp_die('Gagal membuat ZIP.', 500);
    foreach ($d['berkas'] as $f) { $p = kartika_spmb_cari($f['rel']); if ($p) $z->addFile($p, sanitize_file_name($f['label']) . '.' . pathinfo($p, PATHINFO_EXTENSION)); }
    $z->close();
    nocache_headers(); header('Content-Type: application/zip'); header('Content-Length: ' . filesize($tmp));
    header('Content-Disposition: attachment; filename="' . sanitize_file_name(($d['kode'] ?? 'SPMB') . '-' . ($d['nama'] ?? '') . '.zip') . '"');
    readfile($tmp); @unlink($tmp); exit;
});

/* hapus pendaftar → hapus juga berkasnya di server */
add_action('before_delete_post', function ($id) {
    if (get_post_type($id) !== 'kartika_spmb') return;
    $d = get_post_meta($id, 'k_data', true); if (empty($d['berkas'])) return;
    $dirs = [];
    foreach ($d['berkas'] as $f) { $p = kartika_spmb_cari($f['rel']); if ($p) { @unlink($p); $dirs[dirname($p)] = 1; } }
    foreach (array_keys($dirs) as $x) @rmdir($x);
});
