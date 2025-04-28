<?php


## defined

if (!defined('DEFAULT_CACHE_VERSION_CDN')) {
  define('DEFAULT_CACHE_VERSION_CDN', 200);
}

if (!defined('TEMPLATE_DIRECTORY_URI')) {
  define('TEMPLATE_DIRECTORY_URI', get_template_directory_uri());
}


if (!defined('CACHE_VERSION_CDN')) {
  define('CACHE_VERSION_CDN', get_cache_version_cdn());
}


// TIMES CACHE DATA
define('TIME_SINGLE_DATA_STATIC', 60*60*24*15); // Like ld+json
define('TIME_BLOC_SITE_STATIC', 60*60*24*10);
define('TIME_BLOC_SITE', 60*60*24*7);
define('TIME_BLOC_HR', 60*60*24*2);
define('TIME_CACHE_SINGLE_BLOCS', 60*60*24*2);
define('TIME_CACHE_OBJECTS_TAX', 60*60*24*3);
define('TIME_CACHE_OBJECTS_POST', 60*60*24);
define('TIME_CACHE_OBJECTS_NEWS', 60*60*12);
define('TIME_CACHE_OBJECTS_JOBS', 60*60*6);
define('TIME_BLOC_HP', 60*60);




## includes
global $ldjson_breadcrumbs;

require_once PATH_TEMPLATE_CORE . '/include/functions/WP_Utilis.php';
require_once PATH_TEMPLATE_CORE . '/include/functions/core_shortcodes.php';
require_once PATH_TEMPLATE_CORE . '/include/classes/core_seo_adaptation.php';
require_once PATH_TEMPLATE_CORE . '/include/classes/posts_custom_fields.php';
require_once PATH_TEMPLATE_CORE . '/include/classes/categories_custom_fields.php';
require_once PATH_TEMPLATE_CORE . '/include/classes/core_widgets.php';
require_once PATH_TEMPLATE_CORE . '/include/classes/core_google_tag_manager.php';
require_once PATH_TEMPLATE_CORE . '/include/classes/core_facebook_post_sharer.php';

// web-config
global $web_config;
$web_config_path = get_template_directory() . '/include/web-config.php';
if (file_exists($web_config_path)) {
  include_once $web_config_path;
}
$web_config = $web_config ?? [];

# Globals 
global $social_media;
$social_media = ['facebook','instagram','linkedin','twitter','threads','whatsapp','tiktok','youtube','telegram','paypal'];





# support themes
global $post_types_supported,$taxonomy_supported;
$post_types_supported = ["post", "jobs", "news","tutorial","faq","reviews","stories","tips","biographies","quiz","projects","sport","games","movies"];
$taxonomy_supported = ["category","post_tag","tutorial_category","story_category","faq_category","projects_category","quiz_category","review_category","sport_category","tips_category","biography_category","games_category"];

add_theme_support('post-thumbnails');
register_nav_menu('primary-header-menu', __('Header Menu'));
register_nav_menu('primary-footer-menu', __('Footer Menu'));
register_nav_menu('primary-footer-menu-2', __('Footer Menu 2'));


## filters
add_filter('the_content', 'insert_ads_in_post_content');
if(defined("IS_LOCAL") && IS_LOCAL){
  add_filter('authenticate', 'skip_password_check_on_login', 99, 3);
}

## actions
add_action('admin_enqueue_scripts', 'core_admin_scripts');
add_action('admin_enqueue_scripts', 'add_global_ajax_object');
add_action('admin_menu', 'my_custom_admin_page');
add_action( 'save_post', 'purge_pages_after_save_post', 10, 2 );
add_action('admin_init', 'social_media_fields');
add_action('pre_get_posts', 'pre_get_posts_page_search_and_tax');



## AJAX


## packs

if (!empty($web_config["use_BO_shareText_and_imagedDownload"])) {
  foreach ($post_types_supported as $post_type_supported) {
    add_filter("manage_edit-" . $post_type_supported . "_sortable_columns",  'make_columns_share_text');
    add_filter("manage_" . $post_type_supported . "_posts_columns", 'make_columns_share_text');
    add_action("manage_" . $post_type_supported . "_posts_custom_column", 'populate_columns_share_text', 10, 2);
  }
  add_action('wp_ajax_get_data_share_post', 'ajax_share_text_post');
}


## callbacks

function populate_columns_share_text($column, $post_id)
{
  if(get_post_status($post_id) != "publish"){
    return;
  }
  if ($column === "share_text") {
    $btn_share_text = "<input type='button' class='button' onclick='click_btn_share_text($post_id)' value='Share text'>";
    echo $btn_share_text;

    $thumbnail_url = core_get_the_post_thumbnail_url($post_id, "full");
    if (!empty($thumbnail_url)) {
      $thumbnail_url = esc_url($thumbnail_url);
      $btn_thumb = "<input style='margin-top:5px' type='button' class='button' onclick='click_btn_download_thumb_post(\"{$thumbnail_url}\", {$post_id})' value='Download Image'>";
      echo $btn_thumb;
    }
  }
}

function pre_get_posts_page_search_and_tax($query) {
  // Check if we're on the main query and not in the admin dashboard
  if ($query->is_main_query() && !is_admin() && ($query->is_search || $query->is_category() || is_tax())) {
    global $post_types_supported;
    $query->set('post_type', $post_types_supported);
  }
}

function make_columns_share_text($columns)
{
  $columns["share_text"] = "Share text";
  return $columns;
}

function core_admin_scripts()
{
  $screen = get_current_screen();
  global $web_config;
  if (!empty($screen->base)) {
    if ($screen->base == 'edit' && !empty($web_config["use_BO_shareText_and_imagedDownload"])) {
      wp_enqueue_script('core_bo_shareText_and_imagedDownload', PATH_URI_TEMPLATE_CORE . '/assets/javascripts/admin/bo_shareText_and_imagedDownload.js', array('jquery'), CACHE_VERSION_CDN, true);
    } elseif ($screen->base == "toplevel_page_site-options") {
      wp_enqueue_script('core_bo_site_options', PATH_URI_TEMPLATE_CORE . '/assets/javascripts/admin/core_bo_site_options.js', array('jquery'), CACHE_VERSION_CDN, true);
    }
  }
}

function add_global_ajax_object()
{
  $script = "var custom_ajax = { ajax_url: '" . admin_url('admin-ajax.php') . "' };";
  wp_add_inline_script('jquery', $script, 'before');
}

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
    $total_paragraphs = is_array($paragraphs) ? count($paragraphs) : 0;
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

function ajax_share_text_post()
{
  if ($_POST["post_id"]) {
    $data = get_data_share_post($_POST["post_id"]);
    if ($data["status"] == 200) {
      wp_send_json($data);
    } else {
      wp_send_json_error($data);
    }
  }
}

function my_custom_admin_page()
{
  add_menu_page(
    'Site options',    // Page Title
    'Site options',       // Menu Title
    'manage_options',    // Capability
    'site-options',    // Menu Slug
    'custom_options_page_content', // Callback Function
    'dashicons-admin-generic', // Icon
    60
  );
}

function custom_options_page_content()
{
?>
  <div class="wrap">
    <h1>Welcome to Custom options</h1>
    <button onclick="click_btn_run_job()" class="button button-primary">Run Cron</button>
  </div>
<?php
}


function purge_pages_after_save_post( $post_id, $post ) {
  global $post_types_supported;
  if(!IS_PROD){
    return;
  }
  $now = time() ;
  $post_time = strtotime($post->post_date);
  if( in_array($post->post_status, ['publish','future']) &&  $now - $post_time < 60*60*24*7 ){
    $post_types = ["post","page"];
    if(in_array($post->post_type, $post_types)){
      $home_url = home_url('/');
      $post_url = get_permalink($post);
      
      purge_url($post_url);
      purge_url($home_url);
      purge_url($home_url . 'feed');
      purge_url($home_url . 'sitemap_index.xml');
      
      # TODO
      purge_url($home_url . 'sitemap-news.xml');
      //purge_url($home_url . 'sitemap.xml');
            
 
      $sitemap_url = $home_url . $post->post_type.'-sitemap.xml';
      purge_url($sitemap_url);
      

      // cats
      $categories = get_the_category();
      foreach($categories as $category){
        $link = get_category_link($category) ;
        purge_url($link);
        if($category->category_parent){
          $link = get_category_link($category->parent);
          purge_url($link);
          # TODO
        }
      }

      // 
      $tutorial_categories = get_the_terms($post,"tutorial_category");
      foreach($tutorial_categories as $term){
        $link = get_term_link($term,"tutorial_category") ;
        purge_url($link);
        if($term->category_parent){
          $link = get_term_link($term->parent);
          purge_url($link);
          # TODO
        }
      }


    }
  }
}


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

  add_settings_field('whatsapp', 'whatsapp', 'social_media_textbox_callback', 'general', 'social_media_fields', array('whatsapp'));
  
  add_settings_field('paypal', 'paypal', 'social_media_textbox_callback', 'general', 'social_media_fields', array('paypal'));
  
  add_settings_field('telegram', 'telegram', 'social_media_textbox_callback', 'general', 'social_media_fields', array('telegram'));
  
  add_settings_field('youtube', 'youtube', 'social_media_textbox_callback', 'general', 'social_media_fields', array('youtube'));

  add_settings_field('tiktok', 'tiktok', 'social_media_textbox_callback', 'general', 'social_media_fields', array('tiktok'));

  add_settings_field('threads', 'threads', 'social_media_textbox_callback', 'general', 'social_media_fields', array('threads'));
  
  register_setting('general', 'tiktok', 'esc_attr');
  register_setting('general', 'threads', 'esc_attr');
  register_setting('general', 'facebook', 'esc_attr');
  register_setting('general', 'paypal', 'esc_attr');
  register_setting('general', 'telegram', 'esc_attr');
  register_setting('general', 'youtube', 'esc_attr');
  register_setting('general', 'instagram', 'esc_attr');
  register_setting('general', 'linkedin', 'esc_attr');
  register_setting('general', 'twitter', 'esc_attr');
  register_setting('general', 'whatsapp', 'esc_attr');
}


function skip_password_check_on_login($user, $username, $password) {
  $user_ = !empty($username) ? get_user_by('login', $username) : false;
  if(!empty($user_)){
    $user = $user_;
  }
  return $user;
}