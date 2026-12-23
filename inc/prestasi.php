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
