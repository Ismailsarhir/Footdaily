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
define('TIME_CACHE_MENU_ITEMS', 60*60*24*3); // 3 days for menu items
define('TIME_BLOC_HP', 60*60);




## includes
global $ldjson_breadcrumbs;

require_once PATH_TEMPLATE_CORE . '/include/functions/performance.php';
require_once PATH_TEMPLATE_CORE . '/include/classes/web_ads.php';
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
$post_types_supported = apply_filters('post_types_supported',['post', 'jobs', 'news','tutorial','faq','reviews','stories','tips','biographies','quiz','projects','sport','games','movies']);
$taxonomy_supported = apply_filters('taxonomy_supported',['category','post_tag','tutorial_category','story_category','faq_category','projects_category','quiz_category','review_category','sport_category','tips_category','biography_category','games_category']);


add_theme_support('post-thumbnails');
register_nav_menu('primary-header-menu', __('Header Menu'));
register_nav_menu('primary-footer-menu', __('Footer Menu'));
register_nav_menu('primary-footer-menu-2', __('Footer Menu 2'));

// images size 
thumbnails_costom_sizes();

## filters
if(defined('IS_LOCAL') && IS_LOCAL){
  add_filter('authenticate', 'skip_password_check_on_login', 99, 3);
}

## actions
add_action('admin_enqueue_scripts', 'core_admin_scripts');
add_action('admin_enqueue_scripts', 'add_global_ajax_object');
add_action('admin_menu', 'my_custom_admin_page');
add_action( 'save_post', 'purge_pages_after_save_post', 999, 2 );
add_action('admin_init', 'social_media_fields');
add_action('pre_get_posts', 'pre_get_posts_page_search_and_tax');
add_filter('the_content', 'for_each_link_in_content');


## Filters
add_filter('post_thumbnail_html', 'custom_get_post_thumbnail', 10, 5);
add_filter('get_pagenum_link', 'set_pagination_args',11);


## AJAX


## packs

if (!empty($web_config['use_BO_shareText_and_imagedDownload'])) {
  foreach ($post_types_supported as $post_type_supported) {
    add_filter('manage_edit-' . $post_type_supported . '_sortable_columns',  'make_columns_share_text');
    add_filter('manage_' . $post_type_supported . '_posts_columns', 'make_columns_share_text');
    add_action('manage_' . $post_type_supported . '_posts_custom_column', 'populate_columns_share_text', 10, 2);
  }
  add_action('wp_ajax_get_data_share_post', 'ajax_share_text_post');
}


## callbacks

function thumbnails_costom_sizes()
{
  add_image_size("thumbnail_365_200", 365, 200, true);
  add_image_size("thumbnail_142_78", 142, 78, true);
}


function for_each_link_in_content($content){
    $pattern = '/<a.*?>.*?<\/a>/';
    preg_match_all($pattern, $content, $tags_a);
    if (!empty($tags_a[0])) {
        foreach ($tags_a[0] as $tag_a) {
            $new_tag_a = apply_filters('the_content_each_link',$tag_a);
            if ($new_tag_a != $tag_a) {
                $content = str_replace($tag_a, $new_tag_a, $content);
            }
        }
    }
    return $content;
}

function populate_columns_share_text($column, $post_id)
{
  if(get_post_status($post_id) != 'publish'){
    return;
  }
  if ($column === 'share_text') {
    $btn_share_text = "<input type='button' class='button' onclick='click_btn_share_text($post_id)' value='Share text'>";
    echo $btn_share_text;

    $thumbnail_url = core_get_the_post_thumbnail_url($post_id, 'full');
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
  $columns['share_text'] = 'Share text';
  return $columns;
}

function core_admin_scripts($hook)
{
  $screen = get_current_screen();
  global $web_config;
  if (!empty($screen->base)) {
    if ($screen->base == 'edit' && !empty($web_config['use_BO_shareText_and_imagedDownload'])) {
      wp_enqueue_script('core_bo_shareText_and_imagedDownload', PATH_URI_TEMPLATE_CORE . '/assets/javascripts/admin/bo_shareText_and_imagedDownload.js', array('jquery'), CACHE_VERSION_CDN, true);
    } elseif ($screen->base == 'toplevel_page_site-options') {
      wp_enqueue_script('core_bo_site_options', PATH_URI_TEMPLATE_CORE . '/assets/javascripts/admin/core_bo_site_options.js', array('jquery'), CACHE_VERSION_CDN, true);
    }
  }
  if ($hook === 'post.php' || $hook === 'post-new.php') {
      wp_enqueue_script('publish-validation', PATH_URI_TEMPLATE_CORE . '/assets/javascripts/admin/publish-validation.js', array('jquery','wp-data'), CACHE_VERSION_CDN, true);
  }
}

function add_global_ajax_object()
{
  $script = "var custom_ajax = { ajax_url: '" . admin_url('admin-ajax.php') . "' };";
  wp_add_inline_script('jquery', $script, 'before');
}




function ajax_share_text_post()
{
  if ($_POST['post_id']) {
    $data = get_data_share_post($_POST['post_id']);
    if ($data['status'] == 200) {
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
  <div class='wrap'>
    <h1>Welcome to Custom options</h1>
    <button onclick="click_btn_run_job()" class="button button-primary">Run Cron</button>
  </div>
<?php
}


function purge_pages_after_save_post( $post_id, $post ) {
  global $post_types_supported,$taxonomy_supported;
  if(!IS_PROD){
    return;
  }
  $now = time() ;
  $post_time = strtotime($post->post_date);
  if( in_array($post->post_status, ['publish','future']) &&  $now - $post_time < 60*60*24*7 ){
    if(in_array($post->post_type, $post_types_supported)){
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

      foreach($taxonomy_supported as $taxonomy){
        $terms = get_the_terms($post,$taxonomy);
        if(!empty($terms) && is_array($terms)){
          foreach($terms as $term){
            $link = get_term_link($term,$taxonomy);
            purge_url($link);
            if(!empty($term->parent)){
              $link = get_term_link($term->parent,$taxonomy);
              purge_url($link);
              # TODO
            }
          }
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


function custom_get_post_thumbnail($html, $post_id, $post_thumbnail_id, $size, $attr)
{
  global $post;
  $thumbnail_url = wp_get_attachment_image_url($post_thumbnail_id, $size);

  $attr = is_array($attr) ? $attr : [];
  if((!isset($attr['loading']) || $attr['loading'] === false) && !empty($thumbnail_url)){
    $attr['src'] = $thumbnail_url;
  }elseif(!empty($thumbnail_url)){
    $placeholder_src = !core_wp_is_mobile() ? TEMPLATE_DIRECTORY_URI . "/assets/images/placeholder.png" : TEMPLATE_DIRECTORY_URI . "/assets/images/placeholder_small.png";
    $attr['src'] = $placeholder_src;
    $attr['data-src'] = $thumbnail_url ? $thumbnail_url : $placeholder_src;
  }else{
    $attr['src'] = !core_wp_is_mobile() ? TEMPLATE_DIRECTORY_URI . "/assets/images/placeholder.png" : TEMPLATE_DIRECTORY_URI . "/assets/images/placeholder_small.png";
  }

  // SEO
  if(!empty($attr['alt'])){
    $attr['title'] = $attr['alt'];
  }elseif(!empty($attr['title'])){
    $attr['alt'] = $attr['title'];
  }else{
    $attr['alt'] = $attr['title'] = $post->post_title;
  }

  // perf 
  if($size == 'thumbnail_365_200'){
    $attr['height'] = '200';
  }elseif($size == 'thumbnail_142_78'){
    $attr['height'] = '78';
  }elseif($size == 'full'){
    $attr['height'] = !core_wp_is_mobile() ? '432' : '247';
  }

  if(!empty($attr['height'])){
      $attr['style'] = 'height:'.$attr['height'].'px;';
  }

  // build tag image
  $modified_html = '<img';
  foreach ($attr as $name => $value) {
    $modified_html .= ' ' . $name . '="' . esc_attr($value) . '"';
  }
  $modified_html .= '>';

  return $modified_html;
}

function textboxes_metas_seo($type){
      $config = [
        'keywords_meta' => array(
          'label' => 'Tags SEO',
          'key' => '_keywords_meta',
          'type' => 'textarea',
      ),
    ];
    $custom_fields = new Posts_custom_fields($config,$type,'SEO');
    $custom_fields->run();
}

function set_pagination_args($url){
    if (is_admin()) {
        return $url;
    }

    // Parse query
    $query = [];
    $parsed = wp_parse_url($url);
    if (!empty($parsed['query'])) {
        wp_parse_str($parsed['query'], $query);
    }

    // Keep only "s"
    $keep = [];
    if (!empty($query['s'])) {
        $keep['s'] = $query['s'];
    }

    // Base URL
    $base = $parsed['scheme'] . '://' . $parsed['host'] . ($parsed['path'] ?? '');

    // Add query if needed
    return !empty($keep) ? add_query_arg($keep, $base) : $base;
}