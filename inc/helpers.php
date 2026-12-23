<?php
if (!defined('ABSPATH')) exit;

function kartika_asset(string $p): string { return esc_url(get_template_directory_uri() . '/assets/' . ltrim($p, '/')); }

/* alamat halaman virtual Berita & Galeri */
function kartika_url(string $which): string {
    $pretty = get_option('permalink_structure');
    return $pretty ? home_url('/' . $which . '/') : add_query_arg('kartika', $which, home_url('/'));
}

/* alamat halaman yang sudah ada (cari lewat slug, lalu judul) */
function kartika_page_url(array $kunci): string {
    foreach ($kunci as $k) {
        $p = get_page_by_path($k);
        if (!$p) { $q = get_posts(['post_type' => 'page', 'title' => $k, 'numberposts' => 1, 'post_status' => 'publish']); $p = $q[0] ?? null; }
        if ($p) return get_permalink($p);
    }
    return '';
}

/* nama kategori yang ditampilkan di kartu (lewati kategori umum) */
function kartika_cat($post = null): array {
    foreach (get_the_category($post) as $c) {
        if ($c->slug === 'uncategorized' || preg_match('/(jember|my-id)$/i', $c->slug)) continue;
        return [$c->name, get_category_link($c)];
    }
    return ['Berita', kartika_url('berita')];
}

function kartika_attr(string $tag, string $a): string {
    return preg_match('/\b' . preg_quote($a, '/') . '\s*=\s*("([^"]*)"|\'([^\']*)\')/i', $tag, $m) ? html_entity_decode($m[2] !== '' ? $m[2] : ($m[3] ?? ''), ENT_QUOTES) : '';
}
function kartika_key(string $u): string {
    $b = preg_replace('/\.[a-z0-9]+$/i', '', basename(strtok($u, '?')));
    return preg_replace(['/-\d+x\d+$/', '/-scaled$/'], '', $b);
}

/* semua gambar di HTML -> [['file','th','alt','key'], ...] */
function kartika_images(string $html): array {
    $out = [];
    /* foto di dalam galeri ([gallery ids="..."]) ikut terbaca untuk kartu berita dan halaman Galeri */
    if (preg_match_all('/\[gallery\b[^\]]*\bids=["\']?([\d,\s]+)/i', $html, $g))
        foreach (explode(',', implode(',', $g[1])) as $aid)
            if (($aid = (int) $aid) && ($l = wp_get_attachment_image_src($aid, 'large'))) {
                $html .= '<img class="wp-image-' . $aid . '" src="' . esc_url($l[0]) . '" alt="">';
            }
    if (!preg_match_all('/<img\b[^>]*>/i', $html, $m)) return $out;
    foreach ($m[0] as $tag) {
        $src = kartika_attr($tag, 'src') ?: kartika_attr($tag, 'data-src');
        if (!$src || preg_match('~emoji|gravatar|/avatar~i', $src)) continue;
        $file = $th = $src;
        if (preg_match('/wp-image-(\d+)/', $tag, $id) && ($l = wp_get_attachment_image_src((int)$id[1], 'large'))) {
            $file = $l[0]; $t = wp_get_attachment_image_src((int)$id[1], 'medium_large'); $th = $t ? $t[0] : $file;
        } elseif ($ss = kartika_attr($tag, 'srcset')) {
            $c = [];
            foreach (explode(',', $ss) as $part) { $p = preg_split('/\s+/', trim($part)); if (!empty($p[0])) $c[] = ['u' => $p[0], 'w' => (int)($p[1] ?? 0)]; }
            usort($c, fn($a, $b) => $a['w'] <=> $b['w']);
            $big = array_values(array_filter($c, fn($x) => $x['w'] <= 1600)); $small = array_values(array_filter($c, fn($x) => $x['w'] >= 400));
            if ($c) { $file = $big ? end($big)['u'] : end($c)['u']; $th = $small ? $small[0]['u'] : end($c)['u']; }
        }
        $out[] = ['file' => $file, 'th' => $th, 'alt' => kartika_attr($tag, 'alt'), 'key' => kartika_key($file)];
    }
    return $out;
}

/* gambar sampul untuk kartu/galeri: gambar unggulan; bila tidak ada, foto pertama di isi berita */
function kartika_gambar_depan($post = null): array {
    $p = get_post($post); if (!$p) return [];
    if ($tid = get_post_thumbnail_id($p)) {
        $l = wp_get_attachment_image_src($tid, 'large'); $t = wp_get_attachment_image_src($tid, 'medium_large');
        if ($l) return ['file' => $l[0], 'th' => $t ? $t[0] : $l[0]];
    }
    $im = kartika_images($p->post_content);
    return $im ? ['file' => $im[0]['file'], 'th' => $im[0]['th']] : [];
}

/* gambar unggulan + gambar di isi + video YouTube milik satu tulisan (dibaca dari isi mentah: cepat) */
function kartika_post_media(WP_Post $p): array {
    $foto = []; $seen = [];
    if ($tid = get_post_thumbnail_id($p)) {
        $l = wp_get_attachment_image_src($tid, 'large'); $t = wp_get_attachment_image_src($tid, 'medium_large');
        if ($l) { $foto[] = ['file' => $l[0], 'th' => $t ? $t[0] : $l[0], 'alt' => '']; $seen[kartika_key($l[0])] = 1; }
    }
    foreach (kartika_images($p->post_content) as $im) {
        if (isset($seen[$im['key']])) continue;
        $seen[$im['key']] = 1; $foto[] = $im;
    }
    $video = [];
    if (preg_match_all('~(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([\w-]{11})~', $p->post_content, $m)) $video = array_values(array_unique($m[1]));
    return ['foto' => $foto, 'video' => $video];
}

/* tubuh berita: buang gambar (dipindah ke galeri foto di bawah) */
function kartika_split(string $html): array {
    $imgs = kartika_images($html);
    $html = preg_replace_callback('~<figure\b[^>]*>.*?</figure>~is', fn($m) => stripos($m[0], '<img') !== false ? '' : $m[0], $html);
    $html = preg_replace('~<a\b[^>]*>\s*(<img\b[^>]*>)\s*</a>~i', '$1', $html);
    $html = preg_replace('~<img\b[^>]*>~i', '', $html);
    $html = preg_replace('~<p>(\s|&nbsp;|<br\s*/?>)*</p>~i', '', $html);
    return [$html, $imgs];
}

/* data galeri seluruh situs (di-cache 1 jam, dihapus otomatis saat tulisan berubah) */
function kartika_galeri(): array {
    $c = get_transient('kartika_galeri_v1');
    if (is_array($c)) return $c;
    $foto = []; $video = []; $cats = [];
    foreach (get_posts(['numberposts' => 80, 'post_status' => 'publish', 'orderby' => 'date', 'order' => 'DESC']) as $p) {
        [$cn] = kartika_cat($p);
        $info = ['judul' => get_the_title($p), 'url' => get_permalink($p), 'cat' => $cn];
        $m = kartika_post_media($p);
        foreach ($m['foto'] as $f) $foto[] = $f + $info;
        foreach ($m['video'] as $id) $video[] = ['id' => $id] + $info;
        if ($m['foto'] || $m['video']) $cats[$cn] = 1;
    }
    $d = ['foto' => $foto, 'video' => $video, 'cats' => array_keys($cats)];
    set_transient('kartika_galeri_v1', $d, HOUR_IN_SECONDS);
    return $d;
}

function kartika_tgl($post = null): string { return esc_html(get_the_date('j F Y', $post)); }
