<?php
if (!defined('ABSPATH')) exit;

/* ===== Bagian "Program Unggulan — Tunas Kartika" di beranda, dikelola dari wp-admin (menu "Program Unggulan").
   Teks bisa diedit; foto kegiatan (dari Pustaka Media) menggantikan logo bila dipilih. Kolom kosong = teks bawaan. ===== */

function kartika_tg_default(): array {
    return [
        'judul_bagian' => 'Program Unggulan',
        'teks_bagian'  => 'Pembinaan khusus yang membentuk generasi tangguh dan berkarakter.',
        'judul'  => 'Tunas Kartika',
        'teks'   => 'Wadah pembinaan bagi siswa yang ingin mengabdi sebagai prajurit TNI AD.',
        'poin'   => "Kedisiplinan & baris-berbaris\nKebugaran jasmani\nWawasan kebangsaan\nMental dan kepemimpinan",
        'tombol' => 'Gabung Tunas Kartika',
    ];
}

function kartika_tg(): array {
    $o = get_option('kartika_tg', []);
    if (!is_array($o)) $o = [];
    $r = [];
    foreach (kartika_tg_default() as $k => $d) $r[$k] = trim((string)($o[$k] ?? '')) !== '' ? $o[$k] : $d;
    $r['poin_list'] = array_values(array_filter(array_map('trim', preg_split('/\R/', $r['poin']))));
    $id = (int)($o['foto'] ?? 0);
    $r['foto_id'] = $id;
    $r['foto'] = $id ? (string)wp_get_attachment_image_url($id, 'large') : '';
    return $r;
}

add_action('wp_enqueue_scripts', function () {
    if (!is_front_page()) return;
    $t = kartika_tg();
    $js = 'window.KONTEN.unggulan={judul:' . wp_json_encode($t['judul_bagian']) . ',teks:' . wp_json_encode($t['teks_bagian']) . '};'
        . 'window.KONTEN.tunas={judul:' . wp_json_encode($t['judul']) . ',teks:' . wp_json_encode($t['teks']) . ',poin:' . wp_json_encode($t['poin_list']) . ',foto:' . wp_json_encode($t['foto']) . '};';
    wp_add_inline_script('kartika-konten', $js, 'after');
}, 20);

add_action('admin_menu', function () {
    $hook = add_menu_page('Program Unggulan', 'Program Unggulan', 'edit_pages', 'kartika_tg', function () {
        if (isset($_POST['kartika_tg_n']) && wp_verify_nonce($_POST['kartika_tg_n'], 'kartika_tg')) {
            $in = wp_unslash($_POST['tg'] ?? []);
            $o = [];
            foreach (['judul_bagian', 'judul', 'tombol'] as $k) $o[$k] = sanitize_text_field($in[$k] ?? '');
            foreach (['teks_bagian', 'teks', 'poin'] as $k) $o[$k] = sanitize_textarea_field($in[$k] ?? '');
            $id = (int)($in['foto'] ?? 0);
            $o['foto'] = ($id && wp_attachment_is_image($id)) ? $id : 0;
            update_option('kartika_tg', $o, false);
            echo '<div class="notice notice-success is-dismissible"><p>Tersimpan. <a href="' . esc_url(home_url('/')) . '#unggulan" target="_blank">Lihat di beranda</a></p></div>';
        }
        $t = kartika_tg();
        $row = fn($lbl, $html) => '<tr><th>' . $lbl . '</th><td>' . $html . '</td></tr>';
        echo '<div class="wrap"><h1>Program Unggulan — Tunas Kartika</h1><p>Teks dan foto bagian <strong>Program Unggulan</strong> di beranda. Kosongkan kolom teks untuk kembali ke teks bawaan.</p><form method="post">';
        wp_nonce_field('kartika_tg', 'kartika_tg_n');
        echo '<h2>Judul bagian</h2><table class="form-table">'
            . $row('Judul', '<input name="tg[judul_bagian]" class="regular-text" value="' . esc_attr($t['judul_bagian']) . '">')
            . $row('Keterangan', '<textarea name="tg[teks_bagian]" rows="2" class="large-text">' . esc_textarea($t['teks_bagian']) . '</textarea>') . '</table>';
        echo '<h2>Kartu Tunas Kartika</h2><table class="form-table">'
            . $row('Judul', '<input name="tg[judul]" class="regular-text" value="' . esc_attr($t['judul']) . '">')
            . $row('Keterangan', '<textarea name="tg[teks]" rows="3" class="large-text">' . esc_textarea($t['teks']) . '</textarea>')
            . $row('Poin-poin', '<textarea name="tg[poin]" rows="6" class="large-text">' . esc_textarea(implode("\n", $t['poin_list'])) . '</textarea><p class="description">Satu poin per baris. Menambah atau menghapus baris langsung mengubah daftar.</p>')
            . $row('Tulisan tombol', '<input name="tg[tombol]" class="regular-text" value="' . esc_attr($t['tombol']) . '">')
            . $row('Foto kegiatan', '<input type="hidden" id="tgfoto" name="tg[foto]" value="' . (int)$t['foto_id'] . '"><div id="tgprev" style="margin-bottom:10px">' . ($t['foto'] ? '<img src="' . esc_url($t['foto']) . '" style="max-width:360px;height:auto;border-radius:8px">' : '<em>Belum ada foto, yang tampil adalah logo sekolah.</em>') . '</div><button type="button" class="button" id="tgpilih">Pilih / unggah foto</button> <button type="button" class="button" id="tghapus"' . ($t['foto'] ? '' : ' style="display:none"') . '>Hapus foto (kembali ke logo)</button><p class="description">Disarankan foto mendatar (rasio 4:3), lebar minimal 1000 px. Foto dipotong otomatis agar pas di kartu.</p>')
            . '</table>';
        submit_button('Simpan');
        echo '</form></div>';
        echo '<script>jQuery(function($){var f;$("#tgpilih").on("click",function(e){e.preventDefault();if(!f)f=wp.media({title:"Pilih foto kegiatan",button:{text:"Gunakan foto ini"},library:{type:"image"},multiple:false});f.off("select").on("select",function(){var a=f.state().get("selection").first().toJSON(),u=(a.sizes&&a.sizes.large)?a.sizes.large.url:a.url;$("#tgfoto").val(a.id);$("#tgprev").html($("<img>").attr("src",u).css({maxWidth:"360px",height:"auto",borderRadius:"8px"}));$("#tghapus").show()});f.open()});$("#tghapus").on("click",function(){$("#tgfoto").val(0);$("#tgprev").html("<em>Belum ada foto, yang tampil adalah logo sekolah.</em>");$(this).hide()})});</script>';
    }, 'dashicons-awards', 26);
    add_action('admin_enqueue_scripts', function ($h) use ($hook) { if ($h === $hook) wp_enqueue_media(); });
});
