<?php
get_header();
$g = kartika_galeri();
?>
<section class="page-hero"><div class="wrap"><h1 class="rv">Galeri Kegiatan</h1><p class="sub rv">Foto dan video dari setiap kegiatan. Tiap dokumentasi terhubung ke beritanya.</p></div></section>
<section class="sec" style="padding-top:10px"><div class="wrap">
  <div class="filters rv"><div class="tabs" id="tabs"><button class="on" data-t="foto">Foto</button><button data-t="video">Video</button></div>
    <div class="chips" id="gchips"><button type="button" class="on" data-c="">Semua</button><?php foreach ($g['cats'] as $c) echo '<button type="button" data-c="' . esc_attr($c) . '">' . esc_html($c) . '</button>'; ?></div></div>
  <div class="masonry" id="gFoto">
    <?php foreach ($g['foto'] as $f) : ?>
      <figure class="rv" data-cat="<?php echo esc_attr($f['cat']); ?>" data-src="<?php echo esc_url($f['file']); ?>" data-cap="<?php echo esc_attr($f['judul']); ?>" data-href="<?php echo esc_url($f['url']); ?>"><img loading="lazy" src="<?php echo esc_url($f['th']); ?>" alt="<?php echo esc_attr($f['alt'] ?: $f['judul']); ?>"><figcaption><?php echo esc_html($f['judul']); ?></figcaption></figure>
    <?php endforeach; ?>
  </div>
  <div class="vids" id="gVideo" hidden>
    <?php foreach ($g['video'] as $v) : ?>
      <div class="v rv" data-cat="<?php echo esc_attr($v['cat']); ?>"><iframe src="https://www.youtube.com/embed/<?php echo esc_attr($v['id']); ?>" title="<?php echo esc_attr($v['judul']); ?>" allowfullscreen loading="lazy"></iframe><p><?php echo esc_html($v['judul']); ?> · <a href="<?php echo esc_url($v['url']); ?>">berita</a></p></div>
    <?php endforeach; ?>
  </div>
  <p class="empty" id="galEmpty" hidden>Belum ada dokumentasi.</p>
  <div class="more"><button class="btn ghost" id="galMore" hidden>Muat lebih banyak</button></div>
</div></section>
<?php get_footer();
