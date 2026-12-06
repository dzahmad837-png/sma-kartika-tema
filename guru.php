<?php
get_header();
$g = kartika_guru();
$k = $g['kepsek'];
$jab = ['Guru', 'Tendik', 'Karyawan'];
?>
<section class="page-hero"><div class="wrap"><h1 class="rv">Guru &amp; Staf</h1><p class="sub rv">Para pendidik dan tenaga kependidikan yang mendampingi Tunas Kartika setiap hari.</p></div></section>
<section class="sec" style="padding-top:10px"><div class="wrap">
  <article class="kepsek glass rv">
    <img src="<?php echo esc_url($k['foto'] ?: kartika_asset('png/logo.png')); ?>" alt="<?php echo esc_attr($k['nama']); ?>" loading="lazy">
    <div><span class="role"><?php echo esc_html($k['jab']); ?></span><h2><?php echo esc_html($k['nama']); ?></h2>
    <blockquote><?php echo esc_html($k['kutipan']); ?></blockquote></div>
  </article>
  <div class="filters rv"><div class="chips" id="gtChips"><button type="button" class="on" data-c="">Semua</button><?php foreach ($jab as $j) echo '<button type="button" data-c="' . esc_attr($j) . '">' . esc_html($j === 'Tendik' ? 'Tenaga Kependidikan' : $j) . '</button>'; ?></div></div>
  <div class="gtgrid" id="gtGrid">
    <?php foreach ($g['daftar'] as $i => $o) : ?>
      <article class="gt card rv" data-jab="<?php echo esc_attr($o['jab']); ?>" <?php if ($o['bio']) echo 'data-bio="' . esc_attr($o['bio']) . '" tabindex="0" role="button"'; ?> data-i="<?php echo (int)$i; ?>">
        <div class="gtph"><img src="<?php echo esc_url($o['foto'] ?: kartika_asset('png/logo.png')); ?>" alt="<?php echo esc_attr($o['nama']); ?>" loading="lazy"></div>
        <h3><?php echo esc_html($o['nama']); ?></h3>
        <span class="role"><?php echo esc_html($o['peran']); ?></span>
        <?php if ($o['kutipan']) : ?><p>&ldquo;<?php echo esc_html($o['kutipan']); ?>&rdquo;</p><?php endif; ?>
        <?php if ($o['bio']) : ?><em class="more-bio">Baca profil &rarr;</em><?php endif; ?>
      </article>
    <?php endforeach; ?>
  </div>
</div></section>
<div class="gtmodal" id="gtModal" hidden><div class="box glass"><button type="button" class="x" aria-label="Tutup">&times;</button><img alt=""><h3></h3><span class="role"></span><div class="txt"></div></div></div>
<?php get_footer();
