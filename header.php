<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="progress" id="progress"></div><canvas id="fx" aria-hidden="true"></canvas><div class="spot" id="spot" aria-hidden="true"></div>
<header class="nav" id="nav">
  <a class="brand" href="<?php echo esc_url(home_url('/')); ?>"><img src="<?php echo kartika_asset('png/logo.png'); ?>" alt="Logo SMA Kartika"><span id="brandName">SMA Kartika IV-2</span></a>
  <button class="burger" id="burger" aria-label="Buka menu" aria-expanded="false"><i></i><i></i><i></i></button>
  <nav id="menu" aria-label="Menu utama"><?php echo kartika_render_menu(); // phpcs:ignore ?></nav>
</header>
<main>
