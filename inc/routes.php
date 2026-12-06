<?php
if (!defined('ABSPATH')) exit;

/* halaman virtual: /berita/ (daftar semua berita) dan /galeri/ — tanpa membuat halaman di database */
add_action('init', function () {
    add_rewrite_tag('%kartika%', '(berita|galeri|guru|profil|visi-dan-misi)');
    add_rewrite_rule('^berita/page/([0-9]+)/?$', 'index.php?kartika=berita&paged=$matches[1]', 'top');
    add_rewrite_rule('^berita/?$', 'index.php?kartika=berita', 'top');
    add_rewrite_rule('^profil/?$', 'index.php?kartika=profil', 'top');
    add_rewrite_rule('^visi-dan-misi/?$', 'index.php?kartika=visi-dan-misi', 'top');
    add_rewrite_rule('^guru/?$', 'index.php?kartika=guru', 'top');
    add_rewrite_rule('^galeri/?$', 'index.php?kartika=galeri', 'top');
    if (get_option('kartika_rw') !== KARTIKA_VER) { flush_rewrite_rules(false); update_option('kartika_rw', KARTIKA_VER, false); }
});

add_action('pre_get_posts', function (WP_Query $q) {
    if (!$q->is_main_query() || is_admin()) return;
    if ($q->get('kartika') === 'berita') { $q->set('post_type', 'post'); $q->set('posts_per_page', 9); $q->set('ignore_sticky_posts', true); }
    elseif (in_array($q->get('kartika'), ['galeri', 'guru', 'profil', 'visi-dan-misi'], true)) { $q->set('posts_per_page', 1); }
    elseif ($q->is_home() || $q->is_category() || $q->is_search()) { $q->set('posts_per_page', 9); }
    if ($q->is_search() && !$q->get('kartika')) $q->set('post_type', 'post');
});

add_filter('template_include', function ($t) {
    $k = get_query_var('kartika');
    if ($k === 'galeri') return get_template_directory() . '/galeri.php';
    if ($k === 'visi-dan-misi') { status_header(200); return get_template_directory() . '/visimisi.php'; }
    if ($k === 'profil') { status_header(200); return get_template_directory() . '/profil.php'; }
    if ($k === 'guru') { status_header(200); return get_template_directory() . '/guru.php'; }
    if ($k === 'berita') { status_header(200); return get_template_directory() . '/index.php'; }
    return $t;
});

add_filter('pre_get_document_title', function ($t) {
    $k = get_query_var('kartika');
    if ($k === 'berita') return 'Berita — ' . get_bloginfo('name');
    if ($k === 'visi-dan-misi') return 'Visi & Misi — ' . get_bloginfo('name');
    if ($k === 'profil') return 'Profil Sekolah — ' . get_bloginfo('name');
    if ($k === 'guru') return 'Guru & Staf — ' . get_bloginfo('name');
    if ($k === 'galeri') return 'Galeri — ' . get_bloginfo('name');
    return $t;
});

/* ?kartika=... jangan diarahkan ke beranda statis */
add_filter('redirect_canonical', function ($r) { return get_query_var('kartika') ? false : $r; });
