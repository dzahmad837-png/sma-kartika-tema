<?php
if (!defined('ABSPATH')) exit;

/* ===== Editor berita yang mudah (mirip MS Word) =====
   Berita memakai editor klasik: tombol font, ukuran, rata kiri/tengah/kanan/kiri-kanan, tebal/miring/garis bawah,
   dan foto bisa diletakkan di kiri/tengah/kanan teks lewat "Tambah Media". Berita lama buatan Elementor tidak berubah. */

add_filter('use_block_editor_for_post_type', fn($u, $t) => $t === 'post' ? false : $u, 10, 2);
add_filter('use_block_editor_for_post', fn($u, $p) => ($p && $p->post_type === 'post') ? false : $u, 10, 2);

/* semua tombol dalam satu baris (tanpa tombol "alat lainnya") agar tidak membingungkan */
add_filter('mce_buttons', function ($b, $id) {
    if ($id !== 'content') return $b;
    return ['fontselect', 'fontsizeselect', 'formatselect', '|', 'bold', 'italic', 'underline', '|', 'alignleft', 'aligncenter', 'alignright', 'alignjustify', '|', 'bullist', 'numlist', 'outdent', 'indent', 'blockquote', '|', 'link', 'unlink', '|', 'pastetext', 'removeformat', '|', 'undo', 'redo'];
}, 10, 2);
add_filter('mce_buttons_2', fn($b, $id) => $id === 'content' ? [] : $b, 10, 2);
add_filter('tiny_mce_before_init', function ($m, $id) {
    if ($id !== 'content') return $m;
    $m['font_formats'] = 'Bawaan situs=inherit;Arial=arial,helvetica,sans-serif;Verdana=verdana,geneva,sans-serif;Tahoma=tahoma,arial,sans-serif;Trebuchet MS=trebuchet ms,sans-serif;Georgia=georgia,serif;Times New Roman=times new roman,times,serif;Courier New=courier new,courier,monospace';
    $m['fontsize_formats'] = '10pt 11pt 12pt 14pt 16pt 18pt 20pt 24pt 28pt 32pt';
    $m['toolbar_sticky'] = true;
    return $m;
}, 10, 2);
add_action('after_setup_theme', function () { add_editor_style('assets/css/editor.css'); });

/* foto yang ditambahkan: tengah, ukuran besar, tanpa tautan (bisa diubah penulis di jendela media) */
add_filter('pre_option_image_default_align', fn() => 'center');
add_filter('pre_option_image_default_size', fn() => 'large');
add_filter('pre_option_image_default_link_type', fn() => 'none');

/* Berita Elementor LAMA (nomor sampai 6520) tetap tampil seperti dulu: foto dikumpulkan di galeri bawah.
   Berita yang lebih baru mengikuti susunan yang diatur di Elementor. */
const KARTIKA_BERITA_LAMA_SAMPAI = 6520;
function kartika_berita_elementor($id = null): bool {
    return get_post_meta($id ?: get_the_ID(), '_elementor_edit_mode', true) === 'builder';
}
function kartika_berita_lama($id = null): bool {
    $id = $id ?: get_the_ID();
    return $id <= KARTIKA_BERITA_LAMA_SAMPAI && kartika_berita_elementor($id);
}

/* ===== Peran "Jurnalis Siswa": boleh menulis & mengunggah foto, tetapi terbit menunggu persetujuan guru ===== */
function kartika_peran_jurnalis() {
    if (get_role('jurnalis_siswa')) return;
    add_role('jurnalis_siswa', 'Jurnalis Siswa', ['read' => true, 'edit_posts' => true, 'delete_posts' => true, 'upload_files' => true]);
}
add_action('after_switch_theme', 'kartika_peran_jurnalis');
add_action('init', 'kartika_peran_jurnalis');

/* ===== Galeri foto rapi di dalam berita ("Tambah Media" > "Buat galeri") =====
   Foto dibuat seukuran dan sejajar; bila ukuran tidak dipilih, dipakai ukuran besar agar tidak buram. */
add_filter('use_default_gallery_style', '__return_false');
add_filter('shortcode_atts_gallery', function ($out, $pairs, $atts) {
    if (empty($atts['size'])) $out['size'] = 'large';
    if (empty($atts['link'])) $out['link'] = 'file';
    return $out;
}, 10, 3);
