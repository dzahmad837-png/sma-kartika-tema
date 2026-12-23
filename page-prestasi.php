<?php get_header(); while (have_posts()) : the_post(); ?>
<section class="page-hero"><div class="wrap"><h1 class="rv"><?php the_title(); ?></h1><p class="sub rv">Capaian siswa, guru, dan sekolah.</p></div></section>
<?php $pr = new WP_Query(['category_name' => 'prestasi', 'posts_per_page' => 60, 'ignore_sticky_posts' => true]); ?>
<section class="sec" style="padding-top:10px"><div class="wrap">
  <?php if ($pr->have_posts()) : ?>
    <div class="news-grid"><?php while ($pr->have_posts()) { $pr->the_post(); get_template_part('parts/card'); } wp_reset_postdata(); ?></div>
  <?php else : ?>
    <p class="empty">Belum ada berita prestasi.</p>
  <?php endif; ?>
</div></section>
<?php if (trim(get_the_content()) !== '') : ?>
<section class="sec"><div class="wrap narrow-lg"><div class="entry paper rv"><?php the_content(); ?></div></div></section>
<?php endif; endwhile; get_footer();
