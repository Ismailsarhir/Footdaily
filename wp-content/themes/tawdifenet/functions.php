<?php

require_once('include/classes/posts_custom_fields.php');
new Posts_custom_fields();

require_once('include/classes/categories_custom_fields.php');
new Categories_custom_fields();

if (!defined('DEFAULT_CACHE_VERSION_CDN')) {
  define('DEFAULT_CACHE_VERSION_CDN', 200);
}

if (!defined('TEMPLATE_DIRECTORY_URI')) {
  define('TEMPLATE_DIRECTORY_URI', get_template_directory_uri());
}


if (!defined('CACHE_VERSION_CDN')) {
  define('CACHE_VERSION_CDN', get_cache_version_cdn());
}

add_theme_support('post-thumbnails');

register_nav_menu('primary-header-menu', __('Header Menu'));
register_nav_menu('primary-footer-menu', __('Footer Menu'));

add_action('wp_enqueue_scripts', 'enqueue_theme_styles');
function enqueue_theme_styles()
{
  $style_path = get_template_directory_uri();
  wp_enqueue_style('global_css', $style_path . "/assets/stylesheets/global.css");
  if (is_home()) {
    wp_enqueue_style('home_css', $style_path . "/assets/stylesheets/home.css");
  }elseif(is_single()){
    wp_enqueue_style('single_css', $style_path . "/assets/stylesheets/single.css");
  }
}

add_action('wp_enqueue_scripts', 'core_enqueue_css_js', 9);

function core_enqueue_css_js(): void
{
  $style_path = get_template_directory_uri();
  if (is_single()) {
    wp_enqueue_script('clipboard_js', $style_path . '/assets/javascripts/clipboard.min.js', array('jquery'), CACHE_VERSION_CDN, true);
  }
  wp_enqueue_script('bootstrap_js', $style_path . '/assets/javascripts/bootstrap.min.js', array('jquery'), CACHE_VERSION_CDN, true);
  wp_enqueue_script('slick_carousel', $style_path . '/assets/javascripts/slick.min.js', array('jquery'), CACHE_VERSION_CDN, true);
  wp_enqueue_script('tawdifenet-lazyloading', $style_path . '/assets/javascripts/lazyload.min.js', array('jquery'), CACHE_VERSION_CDN, true);
  wp_enqueue_style('slick_css', $style_path . '/assets/global-css/slick.css', array(), CACHE_VERSION_CDN);
  wp_enqueue_script('core_main_js', $style_path . '/assets/javascripts/main.js', array('jquery'), CACHE_VERSION_CDN, true);
}

function get_cache_version_cdn()
{
  $cache_version_cdn = get_option('cache_version_cdn', DEFAULT_CACHE_VERSION_CDN);
  return ($cache_version_cdn >  DEFAULT_CACHE_VERSION_CDN) ? $cache_version_cdn : DEFAULT_CACHE_VERSION_CDN;
}

add_action('home_top_posts', 'include_home_top_posts');

function include_home_top_posts()
{
  $home_top_post_template = apply_filters('home_last_post_template', 'include/templates/home_top_posts.php');
  include(locate_template($home_top_post_template));
}

add_action('home_body', 'add_home_categories_sections');

function add_home_categories_sections()
{
  global $posts_exclude;
  $html = "";
  $args =  array(
    'meta_key'=> 'category_order',
    'orderby' => 'meta_value_num',
    'order'=> 'ASC',
    'meta_query' => array(
      array(
        'key'     => 'show_category_in_hp',
        'value'   => 'yes',
        'compare' => '=',
      )
    )
  );

  $categories = get_categories($args);
  $index = 0;
  if (!empty($categories)) {
    $html .= '<div class="home-categories-sections col-xs-12 col-sm-12 col-md-8 col-lg-8 pull-right">';
    foreach ($categories as $categorie) {
      $index++;
      $args = array(
        'posts_per_page'   => $index%2 == 0 ? 4 : 3,
        'category'         => $categorie->term_id,
        'orderby'          => 'date',
        'order'            => 'DESC',
        'exclude' => $posts_exclude,
      );
      $posts = get_posts($args);
      if (!empty($posts)) {
        ob_start();
        if ($index%2 == 0 ) {
          include(locate_template('include/templates/home_categories_sections_template_vertical.php'));
        } else {
          include(locate_template('include/templates/home_categories_sections_template.php'));
        }
        $html .= ob_get_clean();
      }
      if ($index == 3) {
        ob_start();
        include(locate_template('include/templates/follow_and_newsletter_box.php'));
        $html .= ob_get_clean();
      }
    }
    $html .= "</div>";
  }
  echo $html;
}


function get_arabic_date(String $post_date)
{

  if (empty($post_date)) {
    return;
  }

  $arabic_date_format = "";

  list($day, $month, $day_num, $year) = explode("-", $post_date);
  $days = array(
    "Sat" => "السبت", "Sun" => "الأحد", "Mon" => "الإثنين", "Tue" => "الثلاثاء",
    "Wed" => "الأربعاء", "Thu" => "الخميس", "Fri" => "الجمعة"
  );
  $arr_day = "";
  foreach ($days as $key => $value) {
    if ($key == $day) {
      $arr_day =  $value;
      break;
    }
  }

  $months = array(
    "Jan" => "يناير", "Feb" => "فبراير", "Mar" => "مارس", "Apr" => "أبريل",
    "May" => "مايو", "Jun" => "يونيو", "Jul" => "يوليو", "Aug" => "أغسطس",
    "Sep" => "سبتمبر", "Oct" => "أكتوبر", "Nov" => "نوفمبر", "Dec" => "ديسمبر"
  );

  $arr_month = "";
  foreach ($months as $key => $value) {
    if ($key == $month) {
      $arr_month =  $value;
      break;
    }
  }

  if (!empty($arr_month) && !empty($arr_day)) {

    $arabic_date_format = "$arr_day $day_num $arr_month $year";
  }
  return $arabic_date_format;
}



function thumbnails_costom_sizes()
{
  add_image_size("thumbnail_365_200", 365, 200, true);
  add_image_size("thumbnail_142_78", 142, 78, true);
}
thumbnails_costom_sizes();


add_action('admin_init', 'social_media_fields');
function social_media_fields()
{
  add_settings_section(
    'social_media_fields', // Section ID 
    'Social media fields', // Section Title
    null, // Callback
    'general' // What Page?  This makes the section show up on the General Settings Page
  );

  add_settings_field( // Option
    'facebook', // Option ID
    'Facebook', // Label
    'social_media_textbox_callback', // !important - This is where the args go!
    'general', // Page it will be displayed (General Settings)
    'social_media_fields', // Name of our section
    array( // The $args
      'facebook' // Should match Option ID
    )
  );

  add_settings_field('instagram', 'Instagram', 'social_media_textbox_callback', 'general', 'social_media_fields', array('instagram'));

  add_settings_field('twitter', 'Twitter', 'social_media_textbox_callback', 'general', 'social_media_fields', array('twitter'));

  add_settings_field('Linkedin', 'linkedin', 'social_media_textbox_callback', 'general', 'social_media_fields', array('linkedin'));

  register_setting('general', 'facebook', 'esc_attr');
  register_setting('general', 'instagram', 'esc_attr');
  register_setting('general', 'linkedin', 'esc_attr');
  register_setting('general', 'twitter', 'esc_attr');
}

add_action('admin_init', 'shortcodes_fields');
function shortcodes_fields()
{

  add_settings_section('shortcodes_fields', 'shortcodes fields', null, 'general');

  add_settings_field('newslatter', 'Newslatter', 'social_media_textbox_callback', 'general', 'shortcodes_fields', array('newslatter'));

  register_setting('general', 'newslatter', 'esc_attr');
}


function social_media_textbox_callback($args)
{
  $option = get_option($args[0]);
  echo '<input type="text" id="' . $args[0] . '" name="' . $args[0] . '" value="' . $option . '" class="regular-text ltr" placeholder="' . $args[0] . ' URL" />';
}


add_action('posts_most_popular', 'get_posts_most_popular');

function get_posts_most_popular()
{

  $mp_autput = "";

  $args = array(
    'orderby'        => 'meta_value',
    'meta_key'       => 'post_views_count',
    'order'          => 'DESC',
    'posts_per_page' => 5,
  );

  $posts = get_posts($args);

  if (!empty($posts)) {
    foreach ($posts as $post) {
      $mp_autput .= '<div class="mp-item"><div class="mp-right">';
      $post_url =  get_post_permalink($post);
      $mp_autput .= '<a target="_self" title="' . $post->post_title . '" href="' . $post_url . '">';
      $post_thumbnail = get_the_post_thumbnail_url($post->ID, 'thumbnail_142_78');
      $mp_autput .= '<img width="142" height="78" src="' . $post_thumbnail . '" class="mp-item-thumbnail" alt="' . $post->post_title . '"></a></div>';
      $mp_autput .= '<div class="mp-body">';
      $mp_autput .= '<a target="_self" title="' . $post->post_title . '" href="' . $post_url . '" class="mp-item-title">' . $post->post_title . '</a></div></div>';
    }
  }

  echo $mp_autput;
}


function set_post_views($postID)
{
  $countKey = 'post_views_count';
  $count = get_post_meta($postID, $countKey, true);
  if ($count == '') {
    $count = 0;
    delete_post_meta($postID, $countKey);
    add_post_meta($postID, $countKey, '0');
  } else {
    $count++;
    update_post_meta($postID, $countKey, $count);
  }
}


add_action('display_footer', 'display_template_footer');
function display_template_footer()
{
  include(locate_template('include/templates/footer_template.php'));
}

add_filter('template_nav_menu', 'change_template_nav_menu');


function change_template_nav_menu($path)
{
  if (wp_is_mobile()) {
    $path = '/include/templates/template_mobile_nav_menu.php';
  }
  return $path;
}

add_action('before_page_content', 'add_header_pub_in_single');

function add_header_pub_in_single(){
  
}