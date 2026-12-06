</main>
<footer class="foot">
  <img src="<?php echo kartika_asset('png/jargon.png'); ?>" alt="Semangat Untuk Bangkit">
  <p id="footTxt"><?php echo esc_html(get_bloginfo('name')); ?> · © <?php echo esc_html(date('Y')); ?></p>
</footer>
<button class="anim-toggle" id="animToggle" type="button"></button>
<div class="lb" id="lb" hidden><button aria-label="Tutup" id="lbX">×</button><img alt="" id="lbImg"><div class="lb-cap" id="lbCap"></div></div>
<?php wp_footer(); ?>
</body>
</html>
