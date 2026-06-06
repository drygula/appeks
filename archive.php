<?php
get_header();
?>

<main id="primary" class="main inner-page">
  <section class="section">
    <div class="container">
      <header class="section-head">
        <h2 class="section__title _center">
          <?php the_archive_title() ?>
        </h2>
      </header>

      <?php if (have_posts()) : ?>
        <div class="cards__list">
          <?php
          while (have_posts()) {
            the_post();

            get_template_part('template-parts/card', null, array(
              'post_id' => get_the_ID()
            ));
          } ?>
        </div>
      <?php endif ?>
    </div>
  </section>
</main>

<?php
get_footer();
