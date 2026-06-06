<?php
get_header();
?>

<main id="primary" class="main inner-page">
  <section class="section">
    <div class="container">
      <header class="section-head">
        <h2 class="section__title _center">
          <?php the_title() ?>
        </h2>
      </header>

      <article class="text-content">
        <?php the_content() ?>
      </article>
    </div>
  </section>
</main>

<?php
get_footer();
