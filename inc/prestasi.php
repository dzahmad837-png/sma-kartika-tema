<?php
if (!defined('ABSPATH')) exit;

/* ===== Berita Prestasi =====
   Berita berkategori "Prestasi" tampil di halaman /prestasi/. Saat pertama kali admin membuka wp-admin,
   kategori dibuat dan berita capaian yang sudah ada dimasukkan (sekali saja; kategori lama tidak dilepas). */
add_action('admin_init', function () {
    if (wp_doing_ajax() || !current_user_can('manage_categories') || get_option('kartika_prestasi_awal')) return;
    $term = get_term_by('slug', 'prestasi', 'category');
    if (!$term) {
        $baru = wp_insert_term('Prestasi', 'category', ['slug' => 'prestasi']);
        if (is_wp_error($baru)) return;
        $id_kategori = (int) $baru['term_id'];
    } else $id_kategori = (int) $term->term_id;

    /* ID berita => kata yang harus ada di judul (pengaman: ID yang sama di situs lain tidak ikut terpilih) */
    $daftar = [6432 => 'Medali', 6404 => 'Juara', 6398 => 'sabuk hitam', 6389 => 'penghargaan', 6386 => 'Prajurit',
               6364 => 'PRESTASI', 2948 => 'Juara', 2923 => 'Juara', 2871 => 'Juara'];
    foreach ($daftar as $id => $kata) {
        $p = get_post($id);
        if ($p && $p->post_type === 'post' && mb_stripos($p->post_title, $kata) !== false)
            wp_set_post_categories($id, [$id_kategori], true);
    }
    update_option('kartika_prestasi_awal', 1, false);
});

/* Artikel lama yang menumpang di halaman Prestasi dipindah menjadi berita (sekali saja).
   Isi halaman dicadangkan di meta "_kartika_cadangan" dan di riwayat revisi. */
add_action('admin_init', function () {
    if (wp_doing_ajax() || !current_user_can('manage_options') || get_option('kartika_babinsa_pindah')) return;
    $hal = get_page_by_path('prestasi');
    if (!$hal || mb_stripos($hal->post_content, 'Babinsa') === false) return;

    $isi = preg_replace('#<(style|script)\b[^>]*>.*?</\1>#is', '', $hal->post_content);
    $isi = wp_kses($isi, ['p' => [], 'br' => [], 'h2' => [], 'h3' => [], 'strong' => [], 'b' => [], 'em' => [], 'i' => [], 'ul' => [], 'ol' => [], 'li' => [],
        'a' => ['href' => []], 'img' => ['src' => [], 'alt' => [], 'width' => [], 'height' => [], 'class' => []]]);
    $isi = trim(preg_replace("/[ \t]*\n\s*/", "\n\n", $isi));
    /* judul = heading pertama di artikel */
    $judul = 'Pelda Iwan Abdillah Terima Penghargaan Babinsa Inspiratif Brawijaya Awards';
    if (preg_match('#<h[23]>(.*?)</h[23]>#is', $isi, $m) && mb_stripos($m[1], 'Babinsa') !== false) {
        $judul = trim(preg_replace('/\s+/u', ' ', html_entity_decode(wp_strip_all_tags(preg_replace('#<br\s*/?>#i', ' ', $m[1])), ENT_QUOTES, 'UTF-8')));
        $isi = trim(str_replace($m[0], '', $isi));
    }
    $baru = wp_insert_post(wp_slash(['post_type' => 'post', 'post_status' => 'publish', 'post_title' => $judul, 'post_content' => $isi,
        'post_date' => $hal->post_date, 'post_author' => $hal->post_author]), true);
    if (is_wp_error($baru)) return;
    if (preg_match('#<img[^>]+src="([^"]+)"#i', $isi, $g) && ($foto = attachment_url_to_postid(preg_replace('/-\d+x\d+(?=\.\w+$)/', '', $g[1]))))
        set_post_thumbnail($baru, $foto);

    update_post_meta($hal->ID, '_kartika_cadangan', wp_slash($hal->post_content));
    delete_post_meta($hal->ID, '_elementor_edit_mode');   // agar Elementor tidak menampilkan lagi isi lamanya
    wp_update_post(['ID' => $hal->ID, 'post_content' => '']);
    update_option('kartika_babinsa_pindah', 1, false);
});
