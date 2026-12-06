<?php get_header(); while (have_posts()) : the_post(); ?>
<section class="page-hero"><div class="wrap"><h1 class="rv"><?php the_title(); ?></h1></div></section>
<section class="sec" style="padding-top:10px"><div class="wrap narrow-lg"><div class="entry paper rv"><?php the_content(); ?></div></div></section>
<?php endwhile; get_footer();
