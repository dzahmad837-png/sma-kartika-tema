<?php
if (!defined('ABSPATH')) exit;

/* berita capaian yang sudah ada: ID => [kata yang harus ada di judul (pengaman), jumlah penghargaan awal].
   6364: 3, karena M. Rendy Hasan sudah dihitung di berita 6386. 6398 (sabuk hitam): tampil, tidak dihitung. */
function kartika_prestasi_berita_lama(): array {
    return [6432 => ['Medali', 6], 6404 => ['Juara', 3], 6398 => ['sabuk hitam', 0], 6389 => ['penghargaan', 4], 6386 => ['Prajurit', 1],
            6364 => ['PRESTASI', 3], 2948 => ['Juara', 1], 2923 => ['Juara', 2], 2871 => ['Juara', 1]];
}
function kartika_prestasi_cocok(int $id, string $kata): bool {
    $p = get_post($id);
    return $p && $p->post_type === 'post' && mb_stripos($p->post_title, $kata) !== false;
}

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

    foreach (kartika_prestasi_berita_lama() as $id => [$kata]) {
        if (kartika_prestasi_cocok($id, $kata)) wp_set_post_categories($id, [$id_kategori], true);
    }
    update_option('kartika_prestasi_awal', 1, false);
});

/* hasil pemindahan ditampilkan kepada administrator */
function kartika_pindah_pesan(string $pesan): void {
    add_action('admin_notices', function () use ($pesan) {
        echo '<div class="notice notice-info"><p><strong>Pemindahan artikel Babinsa</strong> ' . esc_html($pesan) . '</p></div>';
    });
}

/* ambil judul, teks, dan foto dari data Elementor, sesuai urutan tampil */
function kartika_elementor_html(int $id): string {
    $data = json_decode((string) get_post_meta($id, '_elementor_data', true), true);
    if (!is_array($data)) return '';
    $h = '';
    $jalan = function (array $els) use (&$jalan, &$h) {
        foreach ($els as $el) {
            $w = $el['widgetType'] ?? ''; $set = $el['settings'] ?? [];
            if ($w === 'heading' && !empty($set['title'])) $h .= '<h2>' . $set['title'] . "</h2>\n";
            elseif ($w === 'text-editor' && !empty($set['editor'])) $h .= wpautop($set['editor']) . "\n";
            elseif ($w === 'image' && !empty($set['image']['url'])) {
                $aid = (int) ($set['image']['id'] ?? 0);
                $src = $aid ? wp_get_attachment_image_url($aid, 'large') : '';
                $h .= '<p><img class="aligncenter size-large' . ($aid ? ' wp-image-' . $aid : '') . '" src="' . esc_url($src ?: $set['image']['url']) . '" alt=""></p>' . "\n";
            }
            if (!empty($el['elements'])) $jalan($el['elements']);
        }
    };
    $jalan($data);
    return $h;
}

/* Artikel lama yang menumpang di halaman Prestasi dipindah menjadi berita (sekali saja).
   Isi halaman dicadangkan di meta "_kartika_cadangan" dan di riwayat revisi. */
add_action('admin_init', function () {
    if (wp_doing_ajax() || !current_user_can('manage_options') || get_option('kartika_babinsa_pindah')) return;
    $hal = get_page_by_path('prestasi');
    if (!$hal) { kartika_pindah_pesan('gagal: halaman dengan alamat /prestasi/ tidak ditemukan.'); return; }
    /* tiga sumber isi, dipakai yang pertama memuat artikelnya */
    $data = kartika_elementor_html($hal->ID);
    $sumber = '';
    if (mb_stripos($data, 'Babinsa') !== false) $sumber = $data;
    elseif (mb_stripos($hal->post_content, 'Babinsa') !== false) $sumber = $hal->post_content;
    elseif (class_exists('\\Elementor\\Plugin')) {
        $tampil = (string) \Elementor\Plugin::instance()->frontend->get_builder_content($hal->ID);
        if (mb_stripos($tampil, 'Babinsa') !== false) $sumber = $tampil;
    }
    if ($sumber === '') {
        if (trim($hal->post_content) !== '' || $data !== '')
            kartika_pindah_pesan('dilewati: artikel tidak terbaca (halaman ' . $hal->ID . ', data Elementor ' . strlen($data) . ' karakter, isi biasa ' . strlen($hal->post_content) . ' karakter).');
        return;
    }

    $isi = preg_replace('#<(style|script)\b[^>]*>.*?</\1>#is', '', $sumber);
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
    if (is_wp_error($baru)) { kartika_pindah_pesan('gagal: ' . $baru->get_error_message()); return; }
    if (preg_match('/wp-image-(\d+)/', $isi, $g) && wp_attachment_is_image((int) $g[1])) set_post_thumbnail($baru, (int) $g[1]);

    update_post_meta($hal->ID, '_kartika_cadangan', wp_slash($hal->post_content));
    delete_post_meta($hal->ID, '_elementor_edit_mode');   // agar Elementor tidak menampilkan lagi isi lamanya
    wp_update_post(['ID' => $hal->ID, 'post_content' => '']);
    update_option('kartika_babinsa_pindah', 1, false);
    kartika_pindah_pesan('berhasil. Artikel sekarang ada di menu Pos.');
});

/* ===== Jumlah penghargaan per berita =====
   Diisi di kotak "Prestasi" pada editor. Diisi 1 atau lebih: berita otomatis masuk kategori Prestasi
   dan angkanya dijumlahkan ke grafik "Prestasi per tahun" (mulai KARTIKA_PRESTASI_OTOMATIS). */
const KARTIKA_PRESTASI_OTOMATIS = 2026;

add_action('admin_init', function () {
    if (wp_doing_ajax() || !current_user_can('manage_categories') || get_option('kartika_penghargaan_awal')) return;
    foreach (kartika_prestasi_berita_lama() as $id => [$kata, $jumlah]) {
        if ($jumlah > 0 && kartika_prestasi_cocok($id, $kata) && !metadata_exists('post', $id, '_kartika_penghargaan'))
            add_post_meta($id, '_kartika_penghargaan', $jumlah, true);
    }
    update_option('kartika_penghargaan_awal', 1, false);
}, 20);

add_action('add_meta_boxes_post', function () {
    add_meta_box('kartika_prestasi', 'Prestasi', function ($post) {
        $n = (int) get_post_meta($post->ID, '_kartika_penghargaan', true);
        wp_nonce_field('kartika_penghargaan', 'kartika_penghargaan_n');
        echo '<p><label for="kartika_penghargaan"><strong>Jumlah penghargaan di berita ini</strong></label></p>'
           . '<input type="number" min="0" max="500" step="1" id="kartika_penghargaan" name="kartika_penghargaan" value="' . ($n ?: '') . '" style="width:100%">'
           . '<p class="description">Kosongkan bila bukan berita prestasi. Jika diisi, berita otomatis masuk menu Prestasi. Capaian yang sudah dihitung di berita lain jangan diisi lagi.</p>'
           . '<p id="kartika_pengingat" style="display:none;color:#9a6700;font-weight:600">Judulnya menyebut juara/medali. Sudah diisi jumlahnya?</p>'
           . "<script>(function(){var j=document.getElementById('title'),n=document.getElementById('kartika_penghargaan'),h=document.getElementById('kartika_pengingat');"
           . "function c(){if(j)h.style.display=(/juara|medali/i.test(j.value)&&!n.value)?'block':'none'}if(j)j.addEventListener('input',c);n.addEventListener('input',c);setTimeout(c,500)})();</script>";
    }, 'post', 'side', 'high');
});

add_action('save_post_post', function ($id) {
    if (!isset($_POST['kartika_penghargaan_n']) || !wp_verify_nonce($_POST['kartika_penghargaan_n'], 'kartika_penghargaan')) return;
    if ((defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) || !current_user_can('edit_post', $id)) return;
    $n = min(500, max(0, (int) ($_POST['kartika_penghargaan'] ?? 0)));
    if (!$n) { delete_post_meta($id, '_kartika_penghargaan'); return; }
    update_post_meta($id, '_kartika_penghargaan', $n);
    $term = get_term_by('slug', 'prestasi', 'category');
    if (!$term) { $baru = wp_insert_term('Prestasi', 'category', ['slug' => 'prestasi']); if (is_wp_error($baru)) return; $tid = (int) $baru['term_id']; }
    else $tid = (int) $term->term_id;
    wp_set_post_categories($id, [$tid], true);
});

/* jumlah penghargaan berita terbit, per tahun terbit */
function kartika_prestasi_per_tahun(): array {
    $o = [];
    $q = get_posts(['post_type' => 'post', 'post_status' => 'publish', 'numberposts' => -1, 'meta_key' => '_kartika_penghargaan',
        'date_query' => [['after' => (KARTIKA_PRESTASI_OTOMATIS - 1) . '-12-31 23:59:59']]]);
    foreach ($q as $p) { $th = get_the_date('Y', $p); $o[$th] = ($o[$th] ?? 0) + (int) get_post_meta($p->ID, '_kartika_penghargaan', true); }
    return $o;
}

/* gabungkan ke grafik: tahun lama tetap angka manual, tahun otomatis memakai jumlah dari berita */
function kartika_prestasi_grafik(array $g): array {
    $data = [];
    foreach ($g['label'] as $i => $label) $data[(string) $label] = $g['nilai'][$i];
    $auto = kartika_prestasi_per_tahun();
    if (!$auto) return $g;
    foreach ($auto as $th => $n) $data[(string) $th] = $n;
    ksort($data, SORT_NATURAL);
    $data = array_slice($data, -12, null, true);
    $g['label'] = array_map('strval', array_keys($data)); $g['nilai'] = array_values($data);
    return $g;
}
