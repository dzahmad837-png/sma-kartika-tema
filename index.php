<?php
/* Daftar berita: dipakai oleh /berita/, arsip kategori, dan hasil pencarian */
get_header();
$kar = get_query_var('kartika');
if (is_category()) { $judul = single_cat_title('', false); $sub = 'Berita dalam kategori ini.'; }
elseif (is_search()) { $judul = 'Hasil Pencarian'; $sub = 'Kata kunci: ' . esc_html(get_search_query()); }
else { $judul = 'Berita & Kegiatan'; $sub = 'Kabar, prestasi, dan pengumuman terbaru dari sekolah kami.'; }
$cats = get_categories(['hide_empty' => true]);
$cur = is_category() ? get_queried_object_id() : 0;
?>
<section class="page-hero"><div class="wrap"><h1 class="rv"><?php echo esc_html($judul); ?></h1><p class="sub rv"><?php echo $sub; // phpcs:ignore ?></p></div></section>
<section class="sec" style="padding-top:10px"><div class="wrap">
  <div class="filters rv">
    <form role="search" method="get" action="<?php echo esc_url(kartika_url('berita')); ?>" class="srch"><input type="search" name="s" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="Cari berita..." aria-label="Cari berita"></form>
    <div class="chips">
      <a href="<?php echo esc_url(kartika_url('berita')); ?>" class="<?php echo !$cur ? 'on' : ''; ?>">Semua</a>
      <?php foreach ($cats as $c) { if ($c->slug === 'uncategorized' || preg_match('/(jember|my-id)$/i', $c->slug)) continue; ?>
        <a href="<?php echo esc_url(get_category_link($c)); ?>" class="<?php echo $cur === $c->term_id ? 'on' : ''; ?>"><?php echo esc_html($c->name); ?></a>
      <?php } ?>
    </div>
  </div>
  <?php if (have_posts()) : ?>
    <div class="news-grid"><?php while (have_posts()) { the_post(); get_template_part('parts/card'); } ?></div>
    <?php $pg = paginate_links(['type' => 'array', 'prev_text' => '←', 'next_text' => '→', 'mid_size' => 1]); if ($pg) echo '<nav class="pager" aria-label="Halaman">' . implode('', $pg) . '</nav>'; ?>
  <?php else : ?>
    <p class="empty">Belum ada berita yang cocok.</p>
  <?php endif; ?>
</div></section>
<?php get_footer();
