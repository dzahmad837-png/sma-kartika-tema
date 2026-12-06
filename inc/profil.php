<?php
if (!defined('ABSPATH')) exit;

/* ===== Halaman /profil/ — teks dikelola dari wp-admin (menu "Profil Sekolah") ===== */
function kartika_profil_default(): array {
    return [
        'p1' => 'Berdiri sejak tahun 1966 di Jalan KH. Wahid Hasyim No. 14 Jember, SMA Kartika IV-2 Jember merupakan lembaga pendidikan di bawah naungan Yayasan Kartika Jaya yang senantiasa berkomitmen menghadirkan pendidikan yang tidak hanya berorientasi pada prestasi akademik, tetapi juga pembentukan karakter dan kepribadian peserta didik.',
        'p2' => 'Dengan berlandaskan 5 Nilai Kartika: Berbudi Luhur, Disiplin, Cinta Tanah Air, Cerdas, dan Terampil, SMA Kartika IV-2 Jember berupaya membentuk generasi yang berakhlak mulia, berkarakter kuat, berwawasan luas, serta siap menghadapi tantangan masa depan. Nilai-nilai tersebut tidak sekadar menjadi slogan, tetapi diwujudkan dalam pembiasaan dan apresiasi melalui program penghargaan bagi siswa terbaik dalam lima kategori di setiap kelas.',
        'pe' => 'Berbagai kegiatan pengembangan diri menjadi ruang bagi peserta didik untuk menemukan dan mengembangkan potensinya.',
        'p3' => 'Tunas Kartika adalah program pembinaan bagi siswa yang memiliki minat dan cita-cita menjadi anggota TNI. Melalui pembinaan dan latihan yang terarah, siswa dipersiapkan untuk mengenal kedisiplinan, ketangguhan, dan tanggung jawab. Komitmen ini turut memberikan hasil membanggakan dengan keberhasilan tiga siswa yang lolos menjadi anggota TNI Angkatan Darat.',
        'p4' => 'Marching Band SMA Kartika IV-2 Jember berhasil meraih juara Festival Marching Band kategori Senior Divisi selama dua periode.',
        'p4b' => 'Ekstrakurikuler jurnalistik menorehkan prestasi dalam kompetisi video.',
        'pj' => 'Capaian tersebut menjadi bukti bahwa setiap potensi memiliki kesempatan untuk berkembang dan berprestasi.',
        'p5' => 'Didukung fasilitas pembelajaran berupa laboratorium IPA, laboratorium komputer, musholla, dan lapangan, sekolah terus berupaya menciptakan lingkungan belajar yang mendukung perkembangan akademik, spiritual, keterampilan, dan karakter siswa.',
        'p6' => 'Bagi SMA Kartika IV-2 Jember, setiap anak memiliki potensi, setiap proses memiliki arti, dan setiap keberhasilan layak diapresiasi. Kami percaya bahwa pendidikan bukan sekadar tentang mengantarkan siswa menuju kelulusan, melainkan tentang mendampingi mereka tumbuh menjadi pribadi yang berakhlak, mandiri, disiplin, bertanggung jawab, serta mampu memberikan manfaat bagi lingkungan dan masyarakat.',
        'berdiri' => '1966', 'tni' => '3', 'juara' => '2',
    ];
}
function kartika_profil(): array {
    $d = kartika_profil_default(); $o = [];
    foreach ($d as $k => $v) { $x = get_option('kartika_pf_' . $k, ''); $o[$k] = trim((string)$x) !== '' ? $x : $v; }
    return $o;
}

add_action('admin_menu', function () {
    add_menu_page('Profil Sekolah', 'Profil Sekolah', 'edit_pages', 'kartika_profil', function () {
        $d = kartika_profil_default();
        if (isset($_POST['kartika_pf_n']) && wp_verify_nonce($_POST['kartika_pf_n'], 'kartika_pf')) {
            foreach ($d as $k => $v) {
                $x = wp_unslash($_POST[$k] ?? '');
                update_option('kartika_pf_' . $k, in_array($k, ['berdiri', 'tni', 'juara'], true) ? (string)absint($x) : sanitize_textarea_field($x), false);
            }
            echo '<div class="notice notice-success is-dismissible"><p>Tersimpan. <a href="' . esc_url(kartika_url('profil')) . '" target="_blank">Lihat halaman</a></p></div>';
        }
        $v = kartika_profil();
        $lab = ['p1' => '1. Pembuka (di samping foto sekolah)', 'p2' => '2. 5 Nilai Kartika', 'pe' => '3. Pengantar ekstrakurikuler', 'p3' => '4. Ekstrakurikuler: Tunas Kartika', 'p4' => '5. Ekstrakurikuler: Marching Band', 'p4b' => '6. Ekstrakurikuler: Jurnalistik', 'pj' => '7. Kalimat penutup pencapaian', 'p5' => '8. Fasilitas', 'p6' => '9. Penutup (kutipan besar)'];
        echo '<div class="wrap"><h1>Profil Sekolah</h1><p>Ubah teks halaman <strong>Profil Sekolah</strong>. Kosongkan kolom untuk kembali ke teks bawaan.</p><form method="post">';
        wp_nonce_field('kartika_pf', 'kartika_pf_n');
        echo '<table class="form-table">';
        foreach ($lab as $k => $l) echo '<tr><th><label for="' . $k . '">' . esc_html($l) . '</label></th><td><textarea id="' . $k . '" name="' . $k . '" rows="5" class="large-text">' . esc_textarea($v[$k]) . '</textarea></td></tr>';
        echo '<tr><th>Angka sorotan</th><td>Tahun berdiri <input type="number" name="berdiri" value="' . esc_attr($v['berdiri']) . '" style="width:90px"> &nbsp; Siswa lolos TNI AD <input type="number" name="tni" value="' . esc_attr($v['tni']) . '" style="width:70px"> &nbsp; Periode juara Marching Band <input type="number" name="juara" value="' . esc_attr($v['juara']) . '" style="width:70px"></td></tr></table>';
        submit_button('Simpan');
        echo '</form></div>';
    }, 'dashicons-building', 22);
});
