<?php
$GLOBALS['INDEX_REGISTRY'] = [
  'course'  => [],
  'service' => [],
];

function display_social_links($links, ...$classes)
{
  $classes = implode(' ', $classes);
  $general_social = get_field('social_links', 'options');
  $social = isset($links) && !empty($links)
    ? $links
    : $general_social;

  $social_icons = array(
    '<i class="icon social-03"></i>',
    '<i class="icon social-fb"></i>',
    '<i class="icon social-ig"></i>',
  );

  $html = '<div class="social ' . $classes . '">';

  foreach ($social as $index => $network) {
    $platform = isset($network['platform']) ? $network['platform'] : null;
    $url = isset($network['url']) ? $network['url'] : null;
    $title = isset($network['title']) ? $network['title'] : 'Social link';
    $mark_link = isset($network['mark_link']) && $network['mark_link'] ? ' _mark' : '';
    if (isset($url) && !empty($url)) {
      $html .= '<a href="' . esc_url($url) . '" class="social__link' . $mark_link . '" 
      target="_blank" rel="noopener noreferrer" title="' . $title . '"
      aria-label="Link to social media">' .
        $social_icons[$platform] .
        '</a>';
    }
  }

  $html .= '</div>';

  echo $html;
}

function display_langs()
{
  $languages = pll_the_languages(array('raw' => 1));
  $short = [
    'en' => 'Eng',
    'uk' => 'Укр',
    'ru' => 'Рус',
  ];

  if ($languages) {
    echo '<ul class="lang-switcher">';
    foreach ($languages as $lang) {
      echo '<li>
                <a href="' . esc_url($lang['url']) . '">'
        . $short[esc_html($lang['slug'])] . '
                </a>
              </li>';
    }
    echo '</ul>';
  }
}

function display_button($button, ...$classes)
{
  if (!empty($button)) {
    $url = isset($button['url']) && $button['url'] ? $button['url'] : '';
    $title = isset($button['title']) && $button['title'] ? $button['title'] : __('<Назва відсутня>', 'chitko');
    $target = isset($button['target']) && $button['target'] ? $button['target'] : '_self';
    $classes = implode(' ', $classes);
    $download = isset($button['download']) && $button['download'] ? ' download' : '';
  }
  if (!empty($url)) {
    echo sprintf(
      '<a href="%s" target="%s" class="button %s" %s>%s</a>',
      $url,
      $target,
      $classes,
      $download,
      $title
    );
  }
}


function register_entity_for_index($type, $post_id)
{
  if (empty($post_id) || empty($type)) return;
  $GLOBALS['INDEX_REGISTRY'][$type][(int)$post_id] = true;
}

/** Формуємо дані для попапів обраних постів
 * 
 */
function save_index()
{
  if (empty($GLOBALS['INDEX_REGISTRY'])) return;

  $registry = $GLOBALS['INDEX_REGISTRY'];

  $courses_ids  = array_keys($registry['course'] ?? []);
  $services_ids = array_keys($registry['service'] ?? []);

  if (!$courses_ids && !$services_ids) return;

  $payload = [
    'course'        => [],
    'service'       => [],
  ];

  foreach ($courses_ids as $course_id) {
    $payload['course'][$course_id] = [
      'image'    => get_the_post_thumbnail_url($course_id, 'full'),
      'title'    => get_the_title($course_id) ?: __('<Назву не задано>', 'chitko'),
      'excerpt'  => get_the_excerpt($course_id),
      'price'    => get_field('price', $course_id),
      'description' => apply_filters('the_content', get_the_content(null, false, $course_id)),
    ];
  }

  foreach ($services_ids as $service_id) {
    $payload['service'][$service_id] = [
      'image'   => get_the_post_thumbnail_url($service_id, 'full'),
      'title'   => get_the_title($service_id) ?: __('<Назву не задано>', 'chitko'),
      'excerpt' => get_the_excerpt($service_id),
      'price'   => get_field('service_price', $service_id),
      'description' => apply_filters(
        'the_content',
        get_the_content(null, false, $service_id)
      ),
    ];
  }

  wp_add_inline_script(
    'main',
    'window.popupsData = ' . wp_json_encode(['popupsIndex' => $payload]) . ';',
    'before'
  );
}
add_action('wp_print_footer_scripts', 'save_index', 5);
