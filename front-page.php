<?php get_header();
//Template name: Home
?>

<main class="content">
  <?php
  $sections = get_field('home_content');

  if ($sections) :
    foreach ($sections as $section) :
      $template = str_replace('_', '-', $section['acf_fc_layout']);
      get_template_part('sections/' . $template, '', $section);
    endforeach;
  endif;
  ?>
</main>

<?php get_footer(); ?>