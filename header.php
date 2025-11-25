<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<header class="site-header site-header--glass">
  <div class="container navbar">
    <a class="brand-pill" href="<?php echo esc_url(home_url('/')); ?>">TUGENTE</a>
    <nav>
      <?php wp_nav_menu(['theme_location'=>'primary','container'=>false,'menu_class'=>'menu-pills']); ?>
    </nav>
    <a class="btn btn-rounded" href="<?php echo esc_url(site_url('/oferta-dla-kandydatow')); ?>">Oferty pracy</a>
  </div>
</header>
<main>
