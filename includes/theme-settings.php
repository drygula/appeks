<?php

/** Ховаємо в меню "Записи"
 * 
 */
add_action('admin_init', function () {
  global $pagenow;
  $hidden_menu = ['edit.php', 'edit-comments.php'];
  remove_menu_page('edit.php');
  remove_menu_page('edit-comments.php');
  remove_post_type_support('post', 'comments');
  remove_post_type_support('post', 'trackbacks');
  if (in_array($pagenow, $hidden_menu) && isset($_GET['post_type']) === false) {
    wp_safe_redirect(admin_url());
    exit;
  }
});

function disable_default_dashboard_widgets()
{
  global $wp_meta_boxes;
  // wp
  unset($wp_meta_boxes['dashboard']['normal']['core']['dashboard_site_health']);
  unset($wp_meta_boxes['dashboard']['normal']['core']['dashboard_activity']);
  unset($wp_meta_boxes['dashboard']['normal']['core']['dashboard_right_now']);
  unset($wp_meta_boxes['dashboard']['normal']['core']['dashboard_recent_comments']);
  unset($wp_meta_boxes['dashboard']['normal']['core']['dashboard_incoming_links']);
  unset($wp_meta_boxes['dashboard']['normal']['core']['dashboard_plugins']);
  unset($wp_meta_boxes['dashboard']['side']['core']['dashboard_primary']);
  unset($wp_meta_boxes['dashboard']['side']['core']['dashboard_secondary']);
  unset($wp_meta_boxes['dashboard']['side']['core']['dashboard_quick_press']);
  unset($wp_meta_boxes['dashboard']['side']['core']['dashboard_recent_drafts']);
  // bbpress
  unset($wp_meta_boxes['dashboard']['normal']['core']['bbp-dashboard-right-now']);
  // yoast seo
  unset($wp_meta_boxes['dashboard']['normal']['core']['wpseo-dashboard-overview']);
  unset($wp_meta_boxes['dashboard']['normal']['core']['wpseo-wincher-dashboard-overview']);
  // gravity forms
  unset($wp_meta_boxes['dashboard']['normal']['core']['rg_forms_dashboard']);
}
add_action('wp_dashboard_setup', 'disable_default_dashboard_widgets', 999);

if (function_exists('acf_add_options_page')) {
  $page = acf_add_options_page(array(
    'page_title' => 'General Information',
    'menu_title' => 'General',
    'menu_slug' => 'theme-general-settings',
    'capability' => 'edit_posts',
    'redirect' => false,
    'position' => 10
  ));
}

function cc_mime_types($mimes)
{
  $mimes['svg'] = 'image/svg+xml';
  return $mimes;
}
add_filter('upload_mimes', 'cc_mime_types');

add_theme_support('post-thumbnails');

add_theme_support('menus');

function embed_google_maps_api($args)
{
  $args['key'] = 'AIzaSyDbnVXMQ0_uRjPNs8rxCOMSE3pz4E_Niq4';
  return $args;
}

add_filter('acf/fields/google_map/api', 'embed_google_maps_api');

function my_acf_init()
{
  acf_update_setting('google_api_key', 'AIzaSyDbnVXMQ0_uRjPNs8rxCOMSE3pz4E_Niq4');
}
add_action('acf/init', 'my_acf_init');

register_nav_menus(array(
  'main_menu' => 'Main Menu',
  'footer_menu_1' => 'Footer Menu 1',
  'footer_menu_2' => 'Footer Menu 2',
));

add_action('after_setup_theme', 'remove_plugin_image_sizes');

function remove_plugin_image_sizes()
{
  remove_image_size('2048x2048');
  remove_image_size('1536x1536');
  remove_image_size('medium_large');
}

add_filter('use_block_editor_for_post', 'my_disable_gutenberg', 10, 2);
function my_disable_gutenberg($can_edit, $post)
{
  if ($post->post_type == 'post') {
    return true;
  }
  return false;
}

add_action('after_setup_theme', 'lang_localization');
function lang_localization()
{
  load_theme_textdomain('_NAME_', get_template_directory());
}

add_filter('wpcf7_load_css', '__return_false', 999);
add_filter('wpcf7_autop_or_not', '__return_false');
