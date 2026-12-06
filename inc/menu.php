<?php
if (!defined('ABSPATH')) exit;

/* menu bawaan tema (dipakai bila belum ada menu WordPress yang dipasang di lokasi "Menu utama") */
function kartika_default_menu(): array {
    $home = trailingslashit(home_url('/'));
    $kids = function (array $defs) {
        $o = [];
        foreach ($defs as [$label, $keys]) { $u = kartika_page_url($keys); if ($u) $o[] = ['t' => $label, 'u' => $u, 'k' => []]; }
        return $o;
    };
    $profil = $kids([['Sambutan Kepala Sekolah', ['sambutan-kepala-sekolah']]]);
    $profil[] = ['t' => 'Visi dan Misi', 'u' => kartika_url('visi-dan-misi'), 'k' => [], 'on' => 'visi-dan-misi'];
    array_unshift($profil, ['t' => 'Profil Sekolah', 'u' => kartika_url('profil'), 'k' => [], 'on' => 'profil']);
    $profil[] = ['t' => 'Guru & Staf', 'u' => kartika_url('guru'), 'k' => [], 'on' => 'guru'];
    $info = $kids([['Pengumuman', ['pengumuman']], ['Prestasi', ['prestasi']], ['Agenda', ['Agenda']], ['Informasi', ['informasi']]]);
    return [
        ['t' => 'Profil', 'u' => $profil ? $profil[0]['u'] : $home . '#tentang', 'k' => $profil],
        ['t' => 'Nilai Kartika', 'u' => $home . '#nilai', 'k' => []],
        ['t' => 'Program Unggulan', 'u' => $home . '#unggulan', 'k' => []],
        ['t' => 'Berita', 'u' => kartika_url('berita'), 'k' => $info ? array_merge([['t' => 'Semua Berita', 'u' => kartika_url('berita'), 'k' => []]], $info) : [], 'on' => 'berita'],
        ['t' => 'Galeri', 'u' => kartika_url('galeri'), 'k' => [], 'on' => 'galeri'],
        ['t' => 'Kontak', 'u' => $home . '#kontak', 'k' => []],
        ['t' => 'Daftar SPMB', 'u' => $home . '#spmb', 'k' => [], 'btn' => true],
    ];
}

/* menu dari WordPress (Tampilan > Menu). Beri kelas CSS "tombol" pada satu item agar tampil sebagai tombol. */
function kartika_wp_menu(): ?array {
    $locs = get_nav_menu_locations();
    if (empty($locs['utama'])) return null;
    $items = wp_get_nav_menu_items($locs['utama']);
    if (!$items) return null;
    $by = [];
    foreach ($items as $i) $by[$i->ID] = ['t' => $i->title, 'u' => $i->url, 'k' => [], 'p' => (int)$i->menu_item_parent, 'btn' => in_array('tombol', (array)$i->classes, true)];
    $tree = [];
    foreach ($by as $id => &$n) { if ($n['p'] && isset($by[$n['p']])) $by[$n['p']]['k'][] = &$n; else $tree[] = &$n; }
    return $tree;
}

function kartika_menu_aktif(array $it): bool {
    $on = $it['on'] ?? '';
    if ($on === 'berita') return is_home() || is_category() || is_singular('post') || get_query_var('kartika') === 'berita';
    if (in_array($on, ['galeri', 'profil', 'guru', 'visi-dan-misi'], true)) return get_query_var('kartika') === $on;
    $cur = untrailingslashit(strtok((is_ssl() ? 'https://' : 'http://') . ($_SERVER['HTTP_HOST'] ?? '') . ($_SERVER['REQUEST_URI'] ?? ''), '?'));
    return strpos($it['u'], '#') === false && untrailingslashit($it['u']) === $cur;
}

function kartika_render_menu(): string {
    $items = kartika_wp_menu() ?: kartika_default_menu();
    $a = function (array $it, string $cls = '') {
        $c = trim($cls . (!empty($it['btn']) ? ' btn sm' : '') . (kartika_menu_aktif($it) && empty($it['btn']) ? ' on' : ''));
        return '<a href="' . esc_url($it['u']) . '"' . ($c ? ' class="' . esc_attr($c) . '"' : '') . '>' . esc_html(wp_strip_all_tags($it['t'])) . '</a>';
    };
    $h = '';
    foreach ($items as $it) {
        if (!empty($it['k'])) {
            $h .= '<div class="has-dd">' . $a($it, 'dd-t') . '<div class="dd">';
            foreach ($it['k'] as $k) $h .= $a($k);
            $h .= '</div></div>';
        } else $h .= $a($it);
    }
    return $h;
}
