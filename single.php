<?php
get_header();
while (have_posts()) : the_post();
  [$cn, $cu] = kartika_cat();
  $lama = kartika_berita_lama();                                   // berita buatan Elementor: foto dipindah ke galeri di bawah
  $isi = apply_filters('the_content', get_the_content(null, false));
  if ($lama) { [$body, $imgs] = kartika_split($isi); } else { $body = $isi; $imgs = []; }   // berita baru: foto tetap di tempat yang diatur penulis
  $hero = has_post_thumbnail() ? wp_get_attachment_image_src(get_post_thumbnail_id(), 'large') : null;
  $heroSrc = $hero ? $hero[0] : ($imgs[0]['file'] ?? '');
  $seen = [kartika_key($heroSrc) => 1]; $gal = [];
  foreach ($imgs as $im) { if (isset($seen[$im['key']])) continue; $seen[$im['key']] = 1; $gal[] = $im; }
  $share = rawurlencode(get_the_title() . ' ' . get_permalink());
  $rel = new WP_Query(['post_type' => 'post', 'posts_per_page' => 3, 'post__not_in' => [get_the_ID()], 'ignore_sticky_posts' => true]);
?>
<article class="sec post" style="padding-top:130px"><div class="wrap narrow">
  <a class="back" href="<?php echo esc_url(kartika_url('berita')); ?>">← Semua berita</a>
  <div class="meta"><a class="nc-cat static" href="<?php echo esc_url($cu); ?>"><?php echo esc_html($cn); ?></a> <time><?php echo kartika_tgl(); ?></time></div>
  <h1><?php the_title(); ?></h1>
  <?php if ($heroSrc) : ?><figure class="hero-img" data-src="<?php echo esc_url($heroSrc); ?>" data-cap="<?php echo esc_attr(get_the_title()); ?>"><img src="<?php echo esc_url($heroSrc); ?>" alt="<?php echo esc_attr(get_the_title()); ?>"></figure><?php endif; ?>
  <div class="body<?php echo !$lama && kartika_berita_elementor() ? ' el-susunan' : ''; ?>"><?php echo $body; // phpcs:ignore ?></div>
  <?php if ($gal) : ?><h2 class="h3">Dokumentasi Foto</h2><div class="masonry"><?php foreach ($gal as $im) { ?>
    <figure class="rv" data-src="<?php echo esc_url($im['file']); ?>" data-cap="<?php echo esc_attr($im['alt']); ?>"><img loading="lazy" src="<?php echo esc_url($im['th']); ?>" alt="<?php echo esc_attr($im['alt'] ?: 'Foto kegiatan'); ?>"></figure>
  <?php } ?></div><?php endif; ?>
  <div class="share"><span>Bagikan:</span><a class="btn sm" target="_blank" rel="noopener" href="https://wa.me/?text=<?php echo $share; ?>">WhatsApp</a><a class="btn sm ghost" target="_blank" rel="noopener" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo rawurlencode(get_permalink()); ?>">Facebook</a></div>
  <?php if ($rel->have_posts()) : ?><h2 class="h3">Berita Lainnya</h2><div class="news-grid"><?php while ($rel->have_posts()) { $rel->the_post(); get_template_part('parts/card'); } wp_reset_postdata(); ?></div><?php endif; ?>
</div></article>
<?php endwhile; get_footer();
