<?php
function theme_styles()
{
  //compiled styles
  wp_enqueue_style('style', get_template_directory_uri() . '/assets/css/main.css', array());

  //additional styles
  wp_enqueue_style('add-style', get_template_directory_uri() . '/style.css', array());
}
add_action('wp_enqueue_scripts', 'theme_styles');

function register_scripts()
{
  //libs
  wp_enqueue_script('swiper', get_template_directory_uri() . '/assets/libs/swiper/swiper-bundle.min.js', array(), true);
  wp_enqueue_script('aos', get_template_directory_uri() . '/assets/libs/aos/aos.js', array(), true);

  //custom scripts
  wp_enqueue_script('main', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), true);
}

add_action('wp_footer', 'register_scripts');
