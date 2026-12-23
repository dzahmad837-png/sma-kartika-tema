<?php
/* Tema SMA Kartika IV-2 Jember */
if (!defined('ABSPATH')) exit;
define('KARTIKA_VER', '1.18.1');

require __DIR__ . '/inc/helpers.php';
require __DIR__ . '/inc/guru.php';
require __DIR__ . '/inc/guru-admin.php';
require __DIR__ . '/inc/profil.php';
require __DIR__ . '/inc/visimisi.php';
require __DIR__ . '/inc/angka.php';
require __DIR__ . '/inc/mengapa.php';
require __DIR__ . '/inc/tunas.php';
require __DIR__ . '/inc/spmb.php';
require __DIR__ . '/inc/spmb-kirim.php';
require __DIR__ . '/inc/pindah.php';
require __DIR__ . '/inc/editor.php';
require __DIR__ . '/inc/prestasi.php';
require __DIR__ . '/inc/menu.php';
require __DIR__ . '/inc/routes.php';

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);
    add_theme_support('responsive-embeds');
    register_nav_menus(['utama' => 'Menu utama (kosongkan untuk memakai menu bawaan tema)']);
    add_image_size('kartika-kartu', 800, 500, true);
});

add_action('wp_enqueue_scripts', function () {
    $d = get_template_directory(); $u = get_template_directory_uri();
    $v = fn($f) => filemtime($d . $f) ?: KARTIKA_VER;
    wp_enqueue_style('kartika', $u . '/assets/css/style.css', [], $v('/assets/css/style.css'));
    wp_enqueue_style('kartika-wp', $u . '/assets/css/wp.css', ['kartika'], $v('/assets/css/wp.css'));
    wp_enqueue_script('kartika-konten', $u . '/assets/js/konten.js', [], $v('/assets/js/konten.js'), true);
    wp_enqueue_script('kartika-app', $u . '/assets/js/app.js', ['kartika-konten'], $v('/assets/js/app.js'), true);
    wp_enqueue_script('kartika-wp', $u . '/assets/js/wp.js', ['kartika-app'], $v('/assets/js/wp.js'), true);
    if (is_front_page()) {
        wp_enqueue_script('kartika-spmb', $u . '/assets/js/spmb.js', ['kartika-app'], $v('/assets/js/spmb.js'), true);
        wp_localize_script('kartika-spmb', 'KARTIKA_SPMB', ['ajax' => admin_url('admin-ajax.php'), 'maks' => kartika_spmb_maks(), 'cek' => kartika_sp()['cek']]);
    }
});

/* kelas tambahan di <body>: halaman selain beranda memakai menu berlatar solid */
add_filter('body_class', function ($c) {
    if (!is_front_page()) $c[] = 'subpg';
    return $c;
});

add_action('wp_head', function () {
    if (!has_site_icon()) echo '<link rel="icon" href="' . esc_url(get_template_directory_uri() . '/assets/png/logo.png') . '">' . "\n";
    echo '<meta name="theme-color" content="#030a1f">' . "\n";
    echo '<script>try{var _p=localStorage.getItem("kartika_anim"),_o=matchMedia("(prefers-reduced-motion: reduce)").matches;if(_p==="off"||(_p!=="on"&&_o))document.documentElement.classList.add("rm");var _q=/[?&]lite=([01])/.exec(location.search);if(_q){localStorage.setItem("kartika_lite",_q[1]);sessionStorage.setItem("kartika_lite",_q[1])}if(localStorage.getItem("kartika_lite")==="1"||sessionStorage.getItem("kartika_lite")==="1")document.documentElement.classList.add("lite")}catch(e){}</script>' . "\n";
}, 1);

/* hapus cache galeri saat ada tulisan diubah */
add_action('save_post', fn() => delete_transient('kartika_galeri_v1'));
add_action('deleted_post', fn() => delete_transient('kartika_galeri_v1'));
add_action('after_switch_theme', function () { delete_transient('kartika_galeri_v1'); flush_rewrite_rules(); });
add_action('switch_theme', fn() => flush_rewrite_rules());

/* konten.js memerlukan alamat dasar tema untuk gambar */
add_action('wp_head', function () {
    echo '<script>window.KARTIKA_BASE=' . wp_json_encode(trailingslashit(get_template_directory_uri())) . ';</script>' . "\n";
}, 2);

/* ===== Situs uji (alamat berawalan "baru."): matikan pembaruan otomatis di latar belakang (inti WordPress, plugin, tema, terjemahan),
   agar situs tidak mendadak masuk mode pemeliharaan saat sedang dicoba. Situs utama TIDAK terpengaruh (tetap menerima pembaruan keamanan).
   Pembaruan manual dari wp-admin tetap bisa dilakukan. ===== */
function kartika_situs_uji(): bool {
    $h = (string)wp_parse_url(home_url(), PHP_URL_HOST);
    return strpos($h, 'baru.') === 0;
}
if (kartika_situs_uji()) {
    add_filter('automatic_updater_disabled', '__return_true');
    foreach (['auto_update_core', 'auto_update_plugin', 'auto_update_theme', 'auto_update_translation', 'allow_minor_auto_core_updates', 'allow_major_auto_core_updates', 'allow_dev_auto_core_updates'] as $f) add_filter($f, '__return_false');
}

/* ===== Pengerasan keamanan ringan ===== */
remove_action('wp_head', 'wp_generator');
add_filter('the_generator', '__return_empty_string');
add_action('send_headers', function () {
    if (headers_sent() || is_admin()) return;
    $sudah = array_map('strtolower', array_map(fn($h) => strtolower(strtok($h, ':')), headers_list()));
    $set = [
        'X-Content-Type-Options' => 'nosniff',
        'X-Frame-Options' => 'SAMEORIGIN',
        'Referrer-Policy' => 'strict-origin-when-cross-origin',
        'Permissions-Policy' => 'camera=(self), microphone=(), geolocation=(), payment=()',
    ];
    foreach ($set as $k => $v) if (!in_array(strtolower($k), $sudah, true)) header($k . ': ' . $v);
});
