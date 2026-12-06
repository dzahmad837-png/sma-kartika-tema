<?php
if (!defined('ABSPATH')) exit;

/* ===== Guru & Staf: dikelola dari wp-admin (menu "Guru & Staf") ===== */
const KARTIKA_JAB = ['Kepala Sekolah' => 'Kepala Sekolah', 'Guru' => 'Guru', 'Tendik' => 'Tenaga Kependidikan'];

add_action('init', function () {
    register_post_type('kartika_guru', [
        'labels' => ['name' => 'Guru & Staf', 'singular_name' => 'Guru/Staf', 'add_new' => 'Tambah baru', 'add_new_item' => 'Tambah guru/staf', 'edit_item' => 'Ubah guru/staf', 'all_items' => 'Semua guru & staf', 'menu_name' => 'Guru & Staf', 'featured_image' => 'Foto', 'set_featured_image' => 'Pilih foto', 'remove_featured_image' => 'Hapus foto', 'use_featured_image' => 'Pakai sebagai foto'],
        'public' => false, 'show_ui' => true, 'show_in_menu' => true, 'menu_icon' => 'dashicons-groups', 'menu_position' => 21,
        'supports' => ['title', 'editor', 'thumbnail', 'page-attributes'], 'show_in_rest' => false,
    ]);
});
add_filter('use_block_editor_for_post_type', fn($u, $t) => $t === 'kartika_guru' ? false : $u, 10, 2);
add_filter('enter_title_here', fn($t, $p) => $p->post_type === 'kartika_guru' ? 'Nama lengkap beserta gelar' : $t, 10, 2);

add_action('add_meta_boxes', function () {
    add_meta_box('kartika_guru_m', 'Jabatan', function ($p) {
        wp_nonce_field('kartika_guru', 'kartika_guru_n');
        $j = get_post_meta($p->ID, 'kartika_jab', true) ?: 'Guru'; if ($j === 'Karyawan') $j = 'Tendik';
        echo '<p><label><strong>Kelompok</strong> (untuk tombol filter)</label><br><select name="kartika_jab" style="width:100%">';
        foreach (KARTIKA_JAB as $k => $l) echo '<option value="' . esc_attr($k) . '"' . selected($j, $k, false) . '>' . esc_html($l) . '</option>';
        echo '</select></p><p><label><strong>Jabatan / mata pelajaran</strong></label><br><input type="text" name="kartika_peran" style="width:100%" value="' . esc_attr(get_post_meta($p->ID, 'kartika_peran', true)) . '" placeholder="Contoh: Guru Matematika"></p>';
        echo '<p><label><strong>Kutipan</strong> (opsional)</label><br><textarea name="kartika_kutipan" rows="3" style="width:100%">' . esc_textarea(get_post_meta($p->ID, 'kartika_kutipan', true)) . '</textarea></p>';
        echo '<p class="description">Urutan tampil: atur lewat kotak "Urutan" di kanan (angka kecil tampil lebih dulu). Isi kolom teks utama di atas bila ingin ada profil lengkap yang terbuka saat kartu diklik.</p>';
    }, 'kartika_guru', 'normal', 'high');
});
add_action('save_post_kartika_guru', function ($id) {
    if (!isset($_POST['kartika_guru_n']) || !wp_verify_nonce($_POST['kartika_guru_n'], 'kartika_guru') || !current_user_can('edit_post', $id) || (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE)) return;
    $j = $_POST['kartika_jab'] ?? 'Guru';
    update_post_meta($id, 'kartika_jab', isset(KARTIKA_JAB[$j]) ? $j : 'Guru');
    update_post_meta($id, 'kartika_peran', sanitize_text_field($_POST['kartika_peran'] ?? ''));
    update_post_meta($id, 'kartika_kutipan', sanitize_textarea_field($_POST['kartika_kutipan'] ?? ''));
    delete_transient('kartika_guru_v1');
});
add_action('deleted_post', fn() => delete_transient('kartika_guru_v1'));

/* data untuk halaman /guru/ : dari wp-admin; bila belum ada isinya, pakai data bawaan */
function kartika_guru() {
    $ps = get_posts(['post_type' => 'kartika_guru', 'numberposts' => -1, 'post_status' => 'publish', 'orderby' => ['menu_order' => 'ASC', 'ID' => 'ASC']]);
    if (!$ps) return kartika_guru_default();
    $out = ['kepsek' => null, 'daftar' => []];
    foreach ($ps as $p) {
        $foto = get_the_post_thumbnail_url($p->ID, 'large') ?: '';
        $bio = trim(preg_replace('/\n\s*\n+/', "\n\n", wp_strip_all_tags(strip_shortcodes($p->post_content))));
        $o = ['nama' => get_the_title($p), 'jab' => str_replace('Karyawan', 'Tendik', get_post_meta($p->ID, 'kartika_jab', true) ?: 'Guru'), 'peran' => get_post_meta($p->ID, 'kartika_peran', true), 'foto' => $foto, 'kutipan' => get_post_meta($p->ID, 'kartika_kutipan', true), 'bio' => $bio];
        if ($o['jab'] === 'Kepala Sekolah' && !$out['kepsek']) { $o['jab'] = 'Kepala Sekolah'; $out['kepsek'] = $o; }
        else $out['daftar'][] = $o;
    }
    if (!$out['kepsek']) $out['kepsek'] = kartika_guru_default()['kepsek'];
    return $out;
}

/* impor data awal sekali klik (foto dicari di Media berdasarkan nama berkas) */
function kartika_guru_impor() {
    $d = kartika_guru_default();
    $semua = array_merge([array_merge($d['kepsek'], ['peran' => 'Kepala Sekolah', 'jab' => 'Kepala Sekolah'])], $d['daftar']);
    global $wpdb; $n = 0;
    foreach ($semua as $i => $o) {
        $id = wp_insert_post(['post_type' => 'kartika_guru', 'post_status' => 'publish', 'post_title' => $o['nama'], 'post_content' => $o['bio'] ?? '', 'menu_order' => $i]);
        if (!$id || is_wp_error($id)) continue;
        update_post_meta($id, 'kartika_jab', $o['jab']); update_post_meta($id, 'kartika_peran', $o['peran'] ?? ''); update_post_meta($id, 'kartika_kutipan', $o['kutipan'] ?? '');
        $file = basename(wp_parse_url($o['foto'], PHP_URL_PATH));
        $att = $wpdb->get_var($wpdb->prepare("SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key='_wp_attached_file' AND meta_value LIKE %s LIMIT 1", '%/' . $wpdb->esc_like($file)));
        if ($att) set_post_thumbnail($id, (int)$att);
        $n++;
    }
    return $n;
}
add_action('admin_post_kartika_guru_impor', function () {
    if (!current_user_can('manage_options')) wp_die('Tidak diizinkan');
    check_admin_referer('kartika_guru_impor');
    if (!get_posts(['post_type' => 'kartika_guru', 'numberposts' => 1, 'post_status' => 'any'])) kartika_guru_impor();
    wp_safe_redirect(admin_url('edit.php?post_type=kartika_guru')); exit;
});
add_action('admin_notices', function () {
    $s = get_current_screen();
    if (!$s || $s->post_type !== 'kartika_guru' || $s->base !== 'edit') return;
    if (get_posts(['post_type' => 'kartika_guru', 'numberposts' => 1, 'post_status' => 'any'])) return;
    echo '<div class="notice notice-info"><p><strong>Belum ada data.</strong> Halaman /guru/ sementara memakai data bawaan tema. Klik tombol di bawah untuk memindahkannya ke sini agar bisa Anda ubah sendiri (foto otomatis diambil dari Media).</p><p><a class="button button-primary" href="' . esc_url(wp_nonce_url(admin_url('admin-post.php?action=kartika_guru_impor'), 'kartika_guru_impor')) . '">Impor data awal</a></p></div>';
});

/* teks judul & keterangan halaman /guru/ : menu Guru & Staf > Teks halaman */
function kartika_guru_teks(): array {
    return [
        'judul' => get_option('kartika_guru_judul', 'Guru & Staf'),
        'sub'   => get_option('kartika_guru_sub', 'Para pendidik dan Tenaga Kependidikan'),
    ];
}
add_action('admin_menu', function () {
    add_submenu_page('edit.php?post_type=kartika_guru', 'Teks halaman Guru & Staf', 'Teks halaman', 'edit_pages', 'kartika_guru_teks', function () {
        if (isset($_POST['kartika_gt_n']) && wp_verify_nonce($_POST['kartika_gt_n'], 'kartika_gt')) {
            update_option('kartika_guru_judul', sanitize_text_field(wp_unslash($_POST['judul'] ?? '')));
            update_option('kartika_guru_sub', sanitize_textarea_field(wp_unslash($_POST['sub'] ?? '')));
            echo '<div class="notice notice-success is-dismissible"><p>Tersimpan.</p></div>';
        }
        $t = kartika_guru_teks();
        echo '<div class="wrap"><h1>Teks halaman Guru &amp; Staf</h1><form method="post">';
        wp_nonce_field('kartika_gt', 'kartika_gt_n');
        echo '<table class="form-table"><tr><th><label for="judul">Judul halaman</label></th><td><input id="judul" name="judul" class="large-text" value="' . esc_attr($t['judul']) . '"></td></tr>';
        echo '<tr><th><label for="sub">Keterangan di bawah judul</label></th><td><textarea id="sub" name="sub" rows="3" class="large-text">' . esc_textarea($t['sub']) . '</textarea></td></tr></table>';
        submit_button('Simpan');
        echo '</form></div>';
    });
});
