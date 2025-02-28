<?php

add_theme_support('post-thumbnails');
register_nav_menu('primary-header-menu', __('Header Menu'));
register_nav_menu('primary-footer-menu', __('Footer Menu'));


// filters
add_filter('the_content', 'insert_ads_in_post_content');


// actions


// callbacks

function insert_ads_in_post_content($content)
{
  if (is_active_sidebar('after-each-paragraph-or-990-characters')) {
    ob_start();
    dynamic_sidebar('after-each-paragraph-or-990-characters');
    $ads_code = ob_get_clean();
    $characters_threshold = 990;
    $paragraphs = preg_split('/<\/p>/', $content);
    $char_count = 0;
    $content_with_ads = '';
    $total_paragraphs = count($paragraphs);
    foreach ($paragraphs as $index => $paragraph) {
      if ($index === $total_paragraphs - 1) {
        $content_with_ads .= $paragraph . '</p>';
      } else {
        $char_count += strlen(strip_tags($paragraph));
        $content_with_ads .= $paragraph . '</p>';
        if ($char_count >= $characters_threshold) {
          $content_with_ads .= $ads_code;
          $char_count = 0;
        }
      }
    }

    $content = $content_with_ads;
  }
  if (is_active_sidebar('below-content') && !core_wp_is_mobile()) {
    ob_start();
    dynamic_sidebar('below-content');
    $ads_code = ob_get_clean();
    $content .= $ads_code;
  }
  if (is_active_sidebar('below-mobile-content') && core_wp_is_mobile()) {
    ob_start();
    dynamic_sidebar('below-mobile-content');
    $ads_code = ob_get_clean();
    $content .= $ads_code;
  }
  return $content;
}