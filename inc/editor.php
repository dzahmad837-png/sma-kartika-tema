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

/* berita buatan Elementor: tampilan lama dipertahankan */
function kartika_berita_lama($id = null): bool {
    return get_post_meta($id ?: get_the_ID(), '_elementor_edit_mode', true) === 'builder';
}

/* ===== Peran "Jurnalis Siswa": boleh menulis & mengunggah foto, tetapi terbit menunggu persetujuan guru ===== */
function kartika_peran_jurnalis() {
    if (get_role('jurnalis_siswa')) return;
    add_role('jurnalis_siswa', 'Jurnalis Siswa', ['read' => true, 'edit_posts' => true, 'delete_posts' => true, 'upload_files' => true]);
}
add_action('after_switch_theme', 'kartika_peran_jurnalis');
add_action('init', 'kartika_peran_jurnalis');

/* ===== Video/posting Instagram: cukup tempel tautannya di satu baris sendiri =====
   Memakai bingkai sematan resmi Instagram (/embed/), tanpa token dan tanpa skrip tambahan.
   Hanya untuk posting dari akun publik. */
add_action('init', function () {
    wp_embed_register_handler('kartika_instagram', '#^https?://(?:www\.)?instagram\.com/(?:[\w.]+/)?(p|reel|reels|tv)/([\w-]+)[^\s"<]*$#i', 'kartika_embed_instagram');
});
function kartika_embed_instagram($m): string {
    $jenis = strtolower($m[1]) === 'reels' ? 'reel' : strtolower($m[1]);
    $alamat = 'https://www.instagram.com/' . $jenis . '/' . $m[2] . '/';
    return '<div class="ig-embed"><iframe src="' . esc_url($alamat . 'embed/') . '" title="Video Instagram" loading="lazy" allow="autoplay; encrypted-media; picture-in-picture; fullscreen" allowfullscreen></iframe>'
        . '<a href="' . esc_url($alamat) . '" target="_blank" rel="noopener">Buka di Instagram ↗</a></div>';
}
