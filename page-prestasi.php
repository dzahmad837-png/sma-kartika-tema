<?php get_header(); while (have_posts()) : the_post(); ?>
<section class="page-hero"><div class="wrap"><h1 class="rv"><?php the_title(); ?></h1><p class="sub rv">Capaian siswa, guru, dan sekolah.</p></div></section>
<?php $pr = new WP_Query(['category_name' => 'prestasi', 'posts_per_page' => 60, 'ignore_sticky_posts' => true, 'no_found_rows' => true]); ?>
<section class="sec" style="padding-top:10px"><div class="wrap">
<?php if ($pr->have_posts()) : $pr->the_post(); $gd = kartika_gambar_depan(); ?>
  <a class="pr-utama rv" href="<?php the_permalink(); ?>">
    <div class="pr-foto"><?php if ($gd) echo '<img src="' . esc_url($gd['file'] ?? $gd['th']) . '" alt="">'; else echo '<img class="ph-logo" src="' . kartika_asset('png/logo.png') . '" alt="">'; ?></div>
    <div class="pr-teks"><span class="nc-cat static">Terbaru</span>
      <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo kartika_tgl(); ?></time>
      <h2><?php the_title(); ?></h2>
      <p><?php echo esc_html(wp_trim_words(wp_strip_all_tags(get_the_excerpt()), 36, '…')); ?></p>
      <span class="go">Baca selengkapnya →</span></div>
  </a>
  <?php $tahun = '';
  while ($pr->have_posts()) : $pr->the_post();
      if (get_the_date('Y') !== $tahun) {
          if ($tahun !== '') echo '</div>';
          $tahun = get_the_date('Y');
          echo '<h2 class="pr-tahun rv"><span>' . esc_html($tahun) . '</span></h2><div class="news-grid">';
      }
      get_template_part('parts/card');
  endwhile;
  if ($tahun !== '') echo '</div>';
  wp_reset_postdata(); ?>
<?php else : ?>
  <p class="empty">Belum ada berita prestasi.</p>
<?php endif; ?>
</div></section>
<?php if (trim(get_the_content()) !== '') : ?>
<section class="sec"><div class="wrap narrow-lg"><div class="entry paper rv"><?php the_content(); ?></div></div></section>
<?php endif; endwhile; get_footer();
