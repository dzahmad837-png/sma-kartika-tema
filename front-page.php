<?php get_header(); ?>
<section class="hero" id="beranda">
  <div class="hero-bg" id="heroBg" aria-hidden="true"><img id="heroImg" src="<?php echo kartika_asset('foto/hero-sekolah.jpg'); ?>" alt=""></div>
  <div class="hero-shade" aria-hidden="true"></div>
  <div class="sun" aria-hidden="true"></div><i class="cloud c1" aria-hidden="true"></i><i class="cloud c2" aria-hidden="true"></i><i class="cloud c3" aria-hidden="true"></i>
  <div class="hero-fade" aria-hidden="true"></div>
  <div class="hero-in">
    <div class="hero-copy" id="heroCopy">
      <img class="hero-logo" src="<?php echo kartika_asset('png/logo.png'); ?>" alt="Logo SMA KARTIKA IV-2 JEMBER">
      <h1 id="heroTitle" class="split"></h1>
      <p id="heroText" class="lead"></p>
      <div class="actions">
        <a class="btn magnet" id="heroBtn" href="#spmb"></a>
        <a class="btn ghost" href="#unggulan">Kenali Tunas Kartika</a>
      </div>
    </div>
  </div>
  <a class="scroll" href="#tentang" aria-label="Gulir ke bawah"><i></i></a>
</section>
<section class="stats" id="angka"><div class="wrap grid4" id="angkaGrid"></div></section>
<section class="sec nilai" id="nilai"><div class="wrap">
  <img class="nilai-banner rv" src="<?php echo kartika_asset('png/5nk-banner.png'); ?>" alt="5 Nilai Kartika">
  <p class="sub center-sub rv" id="nilaiTeks"></p>
  <div class="nilai-grid" id="nilaiGrid"></div>
</div></section>
<section class="sec why" id="tentang"><div class="wrap">
  <div class="why-head">
    <h2 class="why-title rv" id="whyTitle"><span class="why-pre" id="whyPre"></span><span class="why-name" id="whyName"></span></h2>
    <p class="sub rv" id="whySub"></p>
  </div>
  <div class="why-grid" id="keunggulan"></div>
</div></section>
<section class="sec tunas" id="unggulan"><div class="wrap">
  <div class="pu-head rv" id="unggulanHead">
    <span class="pu-orn" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 3l2.6 5.6 6.1.7-4.5 4.2 1.2 6L12 16.5 6.6 19.5l1.2-6L3.3 9.3l6.1-.7z"/></svg></span>
    <i class="pu-sp s1" aria-hidden="true"></i><i class="pu-sp s2" aria-hidden="true"></i><i class="pu-sp s3" aria-hidden="true"></i>
    <h2 class="pu-title" id="unggulanJudul"></h2>
    <span class="pu-line" aria-hidden="true"><i></i></span>
    <p class="sub" id="unggulanTeks"></p>
  </div>
  <div class="split2">
  <div class="rv">
    <h3 class="big" id="tunasJudul"></h3>
    <p class="sub" id="tunasTeks"></p>
    <ul class="ticks" id="tunasPoin"></ul>
    <a class="btn" href="#spmb"><?php echo esc_html(kartika_tg()['tombol']); ?></a>
  </div>
  <div class="tunas-art rv" id="tunasArt"><div class="frame tilt"><img src="<?php echo kartika_asset('png/logo.png'); ?>" alt="" class="wm"></div></div>
  </div>
</div></section>
<?php $ag = kartika_ag(); ?>
<section class="sec" id="data"><div class="wrap">
  <h2 class="rv"><?php echo esc_html($ag['judul']); ?></h2>
  <p class="sub rv"><?php echo esc_html($ag['sub']); ?></p>
  <div class="charts">
    <div class="glass chart rv" id="cSiswa"></div>
    <div class="glass chart rv" id="cEkskul"></div>
    <div class="glass chart wide rv" id="cPrestasi"></div>
  </div>
</div></section>
<section class="sec" id="berita"><div class="wrap">
  <div class="sec-head rv"><div><h2>Berita Terbaru</h2><p class="sub">Kabar dan kegiatan terbaru dari SMA KARTIKA IV-2 JEMBER.</p></div><a class="btn ghost" href="<?php echo esc_url(kartika_url('berita')); ?>">Semua berita</a></div>
  <div class="news-grid" id="newsHome">
    <?php $q = new WP_Query(['post_type' => 'post', 'posts_per_page' => 3, 'ignore_sticky_posts' => true]);
    if ($q->have_posts()) { while ($q->have_posts()) { $q->the_post(); get_template_part('parts/card'); } wp_reset_postdata(); }
    else echo '<p class="empty">Belum ada berita.</p>'; ?>
  </div>
</div></section>

<section class="sec" id="galeri"><div class="wrap">
  <div class="sec-head rv"><div><h2>Galeri Kegiatan</h2><p class="sub">Dokumentasi dari setiap kegiatan, otomatis dari berita.</p></div><a class="btn ghost" href="<?php echo esc_url(kartika_url('galeri')); ?>">Buka galeri</a></div>
  <div class="masonry" id="galHome">
    <?php $gq = new WP_Query(['post_type' => 'post', 'posts_per_page' => 6, 'ignore_sticky_posts' => true, 'meta_key' => '_thumbnail_id']);
    while ($gq->have_posts()) { $gq->the_post(); $im = wp_get_attachment_image_src(get_post_thumbnail_id(), 'large'); $th = wp_get_attachment_image_src(get_post_thumbnail_id(), 'medium_large'); if (!$im) continue; ?>
      <figure class="rv" data-src="<?php echo esc_url($im[0]); ?>" data-cap="<?php echo esc_attr(get_the_title()); ?>" data-href="<?php the_permalink(); ?>"><img loading="lazy" src="<?php echo esc_url($th ? $th[0] : $im[0]); ?>" alt="<?php echo esc_attr(get_the_title()); ?>"><figcaption><?php the_title(); ?></figcaption></figure>
    <?php } wp_reset_postdata(); ?>
  </div>
</div></section>
<section class="sec spmb" id="spmb"><div class="wrap">
  <h2 class="rv">SPMB <span id="spmbTahun"></span></h2>
  <p class="sub rv">Daftar sekarang, panitia kami siap membantu setiap langkahnya.</p>
  <ol class="steps" id="alur"></ol>
  <div class="split2 top">
    <form class="glass form rv" id="spmbForm" novalidate>
      <h3>Formulir Pendaftaran</h3>
      <label>Nama calon siswa<input name="nama" required autocomplete="name"></label>
      <label>Asal SMP/MTs<input name="asal" required></label>
      <label>No. WhatsApp<input name="hp" required inputmode="tel" autocomplete="tel"></label>
      <label>Minat<select name="minat" id="minat"></select></label>
      <button class="btn block" type="submit">Kirim lewat WhatsApp</button>
      <p class="err" id="formErr" role="alert"></p>
    </form>
    <div class="rv">
      <div class="glass box"><h3>Jadwal</h3><ul class="rows" id="jadwal"></ul></div>
      <div class="glass box"><h3>Berkas</h3><ul class="ticks" id="syarat"></ul></div>
    </div>
  </div>
</div></section>
<section class="sec contact" id="kontak"><div class="wrap">
  <h2 class="rv">Hubungi Kami</h2>
  <p class="sub rv">Kami senang menjawab pertanyaan Anda seputar sekolah dan SPMB.</p>
  <div class="split2 top">
    <div class="rv">
      <ul class="info" id="info"></ul>
      <div class="socials" id="socials"></div>
      <a class="btn" id="waBtn" href="#spmb">Chat via WhatsApp</a>
    </div>
    <div class="map rv"><iframe id="map" title="Peta lokasi SMA Kartika" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div>
  </div>
</div></section>
<?php get_footer();
