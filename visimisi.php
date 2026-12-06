<?php
get_header();
$vm = kartika_vm();
$ik = [
  '<path d="M12 21s-7-4.6-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 11c0 5.4-7 10-7 10z"/>',
  '<circle cx="9" cy="8" r="3"/><circle cx="17" cy="9" r="2.5"/><path d="M3 20a6 6 0 0 1 12 0M15 14.5a5 5 0 0 1 6 5.5"/>',
  '<rect x="6" y="6" width="12" height="12" rx="2"/><path d="M9 2v4M15 2v4M9 18v4M15 18v4M2 9h4M2 15h4M18 9h4M18 15h4"/>',
  '<path d="M9 18h6M10 21h4M12 3a6 6 0 0 0-3.5 10.9c.6.5 1 1.2 1 2.1h5c0-.9.4-1.6 1-2.1A6 6 0 0 0 12 3z"/>',
  '<path d="M7 4h10v5a5 5 0 0 1-10 0V4zM7 6H4v1a3 3 0 0 0 3 3M17 6h3v1a3 3 0 0 1-3 3M12 14v4M8 21h8M10 18h4"/>',
  '<path d="M12 3l8 3v6c0 4.5-3.2 8-8 9-4.8-1-8-4.5-8-9V6l8-3z"/><path d="M8.5 12l2.5 2.5L16 9.5"/>',
  '<path d="M5 21V4M5 4h12l-2.5 4L17 12H5"/>',
];
?>
<section class="page-hero"><div class="wrap"><h1 class="rv">Visi &amp; Misi</h1><p class="sub rv">Arah dan komitmen SMA Kartika IV-2 Jember dalam membentuk generasi yang berakhlak, cerdas, dan tangguh.</p></div></section>

<section class="sec" style="padding-top:20px"><div class="wrap">
  <div class="vm-title rv"><img src="<?php echo kartika_asset('png/logo.png'); ?>" alt="Logo SMA Kartika IV-2"><div><span class="role">Cita-cita kami</span><h2>Visi</h2></div></div>
  <div class="vm-visi">
    <?php foreach ($vm['visi'] as $i => $t) : ?>
      <article class="card vm-v rv<?php echo $i === 0 ? ' vm-first' : ''; ?>" style="--d:<?php echo min($i, 6) * .06; ?>s">
        <span class="vm-n"><?php echo sprintf('%02d', $i + 1); ?></span>
        <div class="ic"><svg viewBox="0 0 24 24" aria-hidden="true"><?php echo $ik[$i % count($ik)]; // phpcs:ignore ?></svg></div>
        <p><?php echo esc_html($t); ?></p>
      </article>
    <?php endforeach; ?>
  </div>
</div></section>

<section class="sec"><div class="wrap">
  <div class="vm-title vm-title-c rv"><div><span class="role">Langkah nyata</span><h2>Misi</h2></div></div>
  <ol class="vm-misi">
    <?php foreach ($vm['misi'] as $i => $t) : ?>
      <li class="rv"><span class="vm-dot"><?php echo $i + 1; ?></span><div class="glass"><p><?php echo esc_html($t); ?></p></div></li>
    <?php endforeach; ?>
  </ol>
</div></section>

<section class="sec" style="padding-top:10px"><div class="wrap">
  <div class="pf-quote glass rv"><p style="font:400 clamp(1.6rem,4vw,2.6rem)/1.2 'Gloock',Georgia,serif;margin-bottom:10px">Semangat Untuk Bangkit</p><p style="font-size:1rem;color:var(--mut)">Visi dan misi ini kami wujudkan bersama setiap hari, bersama Tunas Kartika.</p>
    <div class="pf-cta"><a class="btn" href="<?php echo esc_url(kartika_url('profil')); ?>">Profil Sekolah</a> <a class="btn ghost" href="<?php echo esc_url(home_url('/#spmb')); ?>">Daftar SPMB</a></div></div>
</div></section>
<?php get_footer();
