<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
  <?php
  get_template_part('includes/meta');
  wp_head();
  ?>
  <title><?php echo get_bloginfo('name');
          wp_title('|', true); ?></title>
</head>

<?php
// $logoID = get_field('logo', 'options')['id'];
?>

<body>
  <!-- Put your header here -->