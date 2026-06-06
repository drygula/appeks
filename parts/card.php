<?php
$post_id = !empty($args['post_id']) ? $args['post_id'] : null;

if (!get_post_status($post_id)) {
  return;
}

register_entity_for_index('course', $post_id);

$image = get_the_post_thumbnail($post_id, 'full', ['class' => 'card__image']) ?: null;
$title = get_the_title($post_id) ?: __('<Назву не задано>', 'chitko');
$excerpt = get_the_excerpt($post_id);
$price = get_field('price', $post_id);
?>

<article class="card" data-id="<?php echo $course_id ?>">
  <?php if (!empty($image)): ?>
    <div class="card__image-wrap" aria-hidden="true">
      <?php echo $image ?>
    </div>
  <?php endif ?>

  <?php if (!empty($title)): ?>
    <h3 class="card__title">
      <?php echo $title ?>
    </h3>
  <?php endif ?>

  <?php if (!empty($excerpt)): ?>
    <p class="card__text">
      <?php echo $excerpt ?>
    </p>
  <?php endif ?>

  <div class="course-card__meta">
    <div class="course-card__meta-row">
      <span class="course-card__price">
        <?php echo $price ?>
      </span>
    </div>
    <button class="button _simple js-open-popup">
      <?php _e('Детальніше', 'chitko') ?>
    </button>
  </div>
</article>