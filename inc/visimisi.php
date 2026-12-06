<?php
if (!defined('ABSPATH')) exit;

/* ===== Halaman /visi-dan-misi/ — dikelola dari wp-admin (menu "Visi & Misi"), satu butir per baris ===== */
function kartika_vm_default(): array {
    return [
        'visi' => "Memiliki budi pekerti dan akhlak yang mulia\nMemiliki rasa solidaritas, toleransi serta mampu menjaga keharmonisan secara personal dan sosial.\nMenguasai Ilmu Pengetahuan dan Teknologi sehingga mampu bersaing dalam perkembangan era global.\nMemiliki sikap kritis, kreatif, apresiatif dan mandiri.\nMampu berprestasi di bidang IPTEK, olah raga dan seni.\nMemiliki karakter jujur, bertanggungjawab, kooperatif, percaya diri dan demokratis.\nMemiliki dan memelihara rasa cinta terhadap NKRI",
        'misi' => "Menanamkan keimanan dan ketaqwaan melalui kebiasaan tertib beribadah dan kajian agama rutin.\nMengembangkan rasa solidaritas dan toleransi melalui kegiatan intrakurikuler dan ekstrakurikuler.\nMeningkatkan profesionalisme dalam proses pembelajaran dengan memanfaatkan kemajuan teknologi\nMenumbuhkan sikap kritis, kreatif, apresiatif dan mandiri melalui kegiatan intrakurikuler dan projek Profil Pelajar Pancasila.\nMenerapkan model pembelajaran aktif, inovatif, kreatif, efektif dan menyenangkan untuk meningkatkan kompetensi peserta didik secara optimal\nMengembangkan potensi diri dan menumbuhkan motivasi belajar untuk berpacu memperoleh prestasi yang makin meningkat.\nMenanamkan karakter jujur, bertanggungjawab, kooperatif, percaya diri dan demokratis melalui internalisasi nilai nilai yang terkandung di semua bidang mata pelajaran.\nMemberikan wawasan kebangsaan dan menanamkan jiwa Nasionalisme melalui kegiatan intrakurikuler dan ekstrakurikuler.",
    ];
}
function kartika_vm(): array {
    $o = [];
    foreach (kartika_vm_default() as $k => $d) {
        $x = get_option('kartika_vm_' . $k, '');
        $t = trim((string)$x) !== '' ? $x : $d;
        $o[$k] = array_values(array_filter(array_map('trim', preg_split('/\R/', $t))));
    }
    return $o;
}

add_action('admin_menu', function () {
    add_menu_page('Visi & Misi', 'Visi & Misi', 'edit_pages', 'kartika_vm', function () {
        if (isset($_POST['kartika_vm_n']) && wp_verify_nonce($_POST['kartika_vm_n'], 'kartika_vm')) {
            foreach (['visi', 'misi'] as $k) update_option('kartika_vm_' . $k, sanitize_textarea_field(wp_unslash($_POST[$k] ?? '')), false);
            echo '<div class="notice notice-success is-dismissible"><p>Tersimpan. <a href="' . esc_url(kartika_url('visi-dan-misi')) . '" target="_blank">Lihat halaman</a></p></div>';
        }
        $v = kartika_vm();
        echo '<div class="wrap"><h1>Visi &amp; Misi</h1><p>Tulis <strong>satu butir per baris</strong>. Menambah atau menghapus baris langsung mengubah jumlah kartu di halaman. Kosongkan kolom untuk kembali ke teks bawaan.</p><form method="post">';
        wp_nonce_field('kartika_vm', 'kartika_vm_n');
        echo '<table class="form-table"><tr><th><label for="visi">Visi</label></th><td><textarea id="visi" name="visi" rows="10" class="large-text">' . esc_textarea(implode("\n", $v['visi'])) . '</textarea></td></tr>';
        echo '<tr><th><label for="misi">Misi</label></th><td><textarea id="misi" name="misi" rows="12" class="large-text">' . esc_textarea(implode("\n", $v['misi'])) . '</textarea></td></tr></table>';
        submit_button('Simpan');
        echo '</form></div>';
    }, 'dashicons-flag', 23);
});
