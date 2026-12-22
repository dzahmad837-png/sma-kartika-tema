<?php [$cn, $cu] = kartika_cat(); ?>
<a class="news-card rv" href="<?php the_permalink(); ?>">
  <div class="nc-img">
    <?php $gd = kartika_gambar_depan(); if ($gd) echo '<img loading="lazy" src="' . esc_url($gd['th']) . '" alt="">'; else echo '<img class="ph-logo" src="' . kartika_asset('png/logo.png') . '" alt="">'; ?>
    <span class="nc-cat"><?php echo esc_html($cn); ?></span>
  </div>
  <div class="nc-body"><time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo kartika_tgl(); ?></time>
    <h3><?php the_title(); ?></h3>
    <p><?php echo esc_html(wp_trim_words(wp_strip_all_tags(get_the_excerpt()), 28, '…')); ?></p>
    <span class="go">Baca selengkapnya <i>→</i></span></div>
</a>
