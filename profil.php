<?php
get_header();
$v = kartika_profil();
$thn = max(1, (int)wp_date('Y') - (int)$v['berdiri']);
$nilai = [['Berbudi Luhur', 'nilai-berbudi-luhur.png'], ['Disiplin', 'nilai-disiplin.png'], ['Cinta Tanah Air', 'nilai-cinta-tanah-air.png'], ['Cerdas', 'nilai-cerdas.png'], ['Terampil', 'nilai-terampil.png']];
$fas = [
  ['Laboratorium IPA', '<path d="M9 3h6M10 3v6l-5 9a2 2 0 0 0 1.8 3h10.4A2 2 0 0 0 19 18l-5-9V3"/><path d="M7.5 14h9"/>'],
  ['Laboratorium Komputer', '<rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/>'],
  ['Musholla', '<path d="M4 21V11a8 8 0 0 1 16 0v10M2 21h20M12 3V1"/><path d="M9 21v-5a3 3 0 0 1 6 0v5"/>'],
  ['Lapangan', '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M12 5v14"/><circle cx="12" cy="12" r="2.5"/>'],
];
?>
<section class="page-hero"><div class="wrap"><h1 class="rv">Profil Sekolah</h1><p class="sub rv">Yayasan Kartika Jaya &middot; Jl. KH. Wahid Hasyim No. 14, Jember</p></div></section>

<section class="sec" style="padding-top:20px"><div class="wrap pf-intro">
  <div class="pf-photo rv"><img src="<?php echo kartika_asset('foto/hero-sekolah.jpg'); ?>" alt="SMA Kartika IV-2 Jember"><div class="pf-badge"><b><?php echo esc_html($v['berdiri']); ?></b><span>Sejak</span></div></div>
  <div class="rv"><span class="role">Mengenal Kami</span><h2>Tumbuh bersama karakter, bukan hanya prestasi</h2><p class="pf-lead"><?php echo esc_html($v['p1']); ?></p></div>
</div></section>

<section class="stats"><div class="wrap grid4">
  <div class="rv"><b data-n="<?php echo (int)$thn; ?>" data-s=" th">0</b><span>Mengabdi untuk Negeri</span></div>
  <div class="rv"><b data-n="5" data-s="">0</b><span>Nilai Kartika</span></div>
  <div class="rv"><b data-n="<?php echo (int)$v['tni']; ?>" data-s="">0</b><span>Siswa lolos TNI AD</span></div>
  <div class="rv"><b data-n="<?php echo (int)$v['juara']; ?>" data-s="&times;">0</b><span>Periode juara Marching Band</span></div>
</div></section>

<section class="sec"><div class="wrap">
  <div class="pf-head rv"><span class="role">Landasan Kami</span><h2>Berlandaskan 5 Nilai Kartika</h2><p class="sub"><?php echo esc_html($v['p2']); ?></p></div>
  <div class="pf-nilai">
    <?php foreach ($nilai as $i => [$n, $img]) : ?>
      <div class="card rv" style="--d:<?php echo $i * .08; ?>s"><img src="<?php echo kartika_asset('png/' . $img); ?>" alt="" loading="lazy"><b>0<?php echo $i + 1; ?></b><h3><?php echo esc_html($n); ?></h3></div>
    <?php endforeach; ?>
  </div>
</div></section>

<section class="sec"><div class="wrap">
  <div class="pf-head rv"><span class="role">Ekstrakurikuler &amp; Prestasi</span><h2>Potensi yang tumbuh menjadi prestasi</h2><p class="sub"><?php echo esc_html($v['pe']); ?></p></div>
  <div class="pf-ach">
    <article class="glass pf-big rv"><div class="pf-num"><?php echo (int)$v['tni']; ?></div><span class="role">Ekstrakurikuler</span><h3>Tunas Kartika</h3><span class="pf-chip">Siswa lolos TNI Angkatan Darat</span><p><?php echo esc_html($v['p3']); ?></p></article>
    <article class="glass pf-big rv" style="--d:.1s"><div class="pf-num"><?php echo (int)$v['juara']; ?>&times;</div><span class="role">Ekstrakurikuler</span><h3>Marching Band</h3><span class="pf-chip">Juara Festival, Senior Divisi</span><p><?php echo esc_html($v['p4']); ?></p></article>
    <article class="glass pf-big rv" style="--d:.2s"><div class="pf-num pf-ico"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="2.5" y="5" width="14" height="14" rx="2.5"/><path d="M16.5 10.5l5-3v9l-5-3z"/></svg></div><span class="role">Ekstrakurikuler</span><h3>Jurnalistik</h3><span class="pf-chip">Prestasi kompetisi video</span><p><?php echo esc_html($v['p4b']); ?></p></article>
  </div>
  <p class="pf-note rv"><?php echo esc_html($v['pj']); ?></p>
</div></section>

<section class="sec"><div class="wrap">
  <div class="pf-head rv"><span class="role">Fasilitas</span><h2>Lingkungan belajar yang mendukung</h2><p class="sub"><?php echo esc_html($v['p5']); ?></p></div>
  <div class="grid4">
    <?php foreach ($fas as $i => [$n, $svg]) : ?>
      <div class="card rv" style="--d:<?php echo $i * .08; ?>s"><div class="ic"><svg viewBox="0 0 24 24"><?php echo $svg; // phpcs:ignore ?></svg></div><h3><?php echo esc_html($n); ?></h3></div>
    <?php endforeach; ?>
  </div>
</div></section>

<section class="sec" style="padding-top:20px"><div class="wrap">
  <blockquote class="pf-quote glass rv"><span class="q" aria-hidden="true">&ldquo;</span><p><?php echo esc_html($v['p6']); ?></p>
    <div class="pf-cta"><a class="btn" href="<?php echo esc_url(home_url('/#spmb')); ?>">Daftar SPMB</a> <a class="btn ghost" href="<?php echo esc_url(kartika_url('galeri')); ?>">Lihat Galeri</a></div></blockquote>
</div></section>
<?php get_footer();
