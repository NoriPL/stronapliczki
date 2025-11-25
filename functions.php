<?php
add_action('after_setup_theme', function(){
  register_nav_menus(['primary'=>'Primary Menu']);
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
});

add_action('wp_enqueue_scripts', function(){
  wp_enqueue_style('tugente-style', get_stylesheet_uri(), [], '1.0');
  wp_enqueue_script('tugente-main', get_template_directory_uri().'/assets/js/main.js', [], '1.0', true);
});
