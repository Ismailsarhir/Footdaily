<?php

define('PATH_TEMPLATE_CORE' , get_theme_root() . '/core');


global $tawdifnet_widgets,$categories_custom_fields,$seo_adaptation;

require_once PATH_TEMPLATE_CORE . '/include/functions/WP_Utilis.php';
require_once PATH_TEMPLATE_CORE . '/include/functions/core_shortcodes.php';
require_once PATH_TEMPLATE_CORE . '/include/classes/core_seo_adaptation.php';
require_once PATH_TEMPLATE_CORE . '/include/classes/posts_custom_fields.php';
require_once PATH_TEMPLATE_CORE . '/include/classes/categories_custom_fields.php';
require_once PATH_TEMPLATE_CORE . '/include/classes/core_widgets.php';
require_once PATH_TEMPLATE_CORE . '/include/classes/core_google_tag_manager.php';


require('include/functions/shortcodes.php');

require_once('include/classes/widgets.php');

require_once('include/classes/seo_adaptation.php');

require_once('include/classes/google_tag_manager.php');

require_once('include/classes/jobs.php');


$tawdifnet_widgets = Tawdifnet_widgets::get_instance();
$categories_custom_fields = Categories_custom_fields::get_instance();
$seo_adaptation = Seo_adaptation::get_instance();
$google_tag_manager = Google_tag_manager::get_instance();
$jobs = Jobs::get_instance();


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
add_action('wp_enqueue_scripts', 'core_enqueue_css_js', 9);
add_action('admin_init', 'social_media_fields');
add_action('admin_enqueue_scripts', 'my_admin_scripts');
add_action('home_body', 'add_home_categories_sections');
add_action('home_top_posts', 'include_home_top_posts');
add_action('admin_init', 'shortcodes_fields');
add_action('display_footer', 'display_template_footer');
add_action('after_post_content', 'add_in_same_category_block');
add_action( 'save_post', 'purge_pages_after_save_post', 10, 2 );
add_action('page_breadcrumbs', 'add_page_breadcrumbs');
add_action('pre_get_posts', 'pre_get_posts_in_pages');
add_action('pre_get_posts', 'include_jobs_in_categories_and_search');
add_action('wp_head', 'add_preload_thumbnail_single');
add_action('admin_init', 'image_header_taxonomy_meta_boxes');
add_action( 'save_post', 'generate_dynamic_thumbnail',9, 2 );
add_action('admin_init', 'image_valide_taxonomy_meta_boxes');

add_filter('template_nav_menu', 'change_template_nav_menu');
add_filter('excerpt_length', 'custom_excerpt_length', 999);
add_filter('the_excerpt', 'edit_the_post_excerpt', 999);
add_filter('post_thumbnail_html', 'custom_get_post_thumbnail', 10, 5);
add_filter('the_content', 'insert_ads_in_post_content');
add_filter('show_widget_wraper', 'remove_widget_text_wrapper', 3, 10);
add_filter('template_include', 'redirect_page_to_single_template');

add_config_auto_thumbnail_to_post();


function enqueue_theme_styles()
{
  $style_path = get_template_directory_uri();
  wp_enqueue_style('global_css', $style_path . "/assets/stylesheets/global.css");
  if (is_home()) {
    wp_enqueue_style('home_css', $style_path . "/assets/stylesheets/home.css");
  } elseif (is_single()) {
    wp_enqueue_style('single_css', $style_path . "/assets/stylesheets/single.css");
  }elseif (is_page()) {
    wp_enqueue_style('page_css', $style_path . "/assets/stylesheets/page.css");
  }elseif (is_archive()) {
    wp_enqueue_style('archive_css', $style_path . "/assets/stylesheets/archive.css");
  } elseif (is_search()) {
    wp_enqueue_style('search_css', $style_path . "/assets/stylesheets/search.css");
  } elseif (is_404()) {
    wp_enqueue_style('404_css', $style_path . "/assets/stylesheets/404.css");
  }
}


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

function my_admin_scripts()
{
  $style_path = get_template_directory_uri();
  wp_enqueue_script('admin_js', $style_path . '/assets/javascripts/admin.js', array('jquery'), CACHE_VERSION_CDN, true);
}


function get_cache_version_cdn()
{
  $cache_version_cdn = get_option('cache_version_cdn', DEFAULT_CACHE_VERSION_CDN);
  return ($cache_version_cdn >  DEFAULT_CACHE_VERSION_CDN) ? $cache_version_cdn : DEFAULT_CACHE_VERSION_CDN;
}


function include_home_top_posts()
{
  $home_top_post_template = apply_filters('home_last_post_template', 'include/templates/home_top_posts.php');
  include(locate_template($home_top_post_template));
}


function add_home_categories_sections()
{
  global $posts_exclude;
  $html = "";
  $args =  array(
    'meta_key' => 'category_order',
    'orderby' => 'meta_value_num',
    'order' => 'ASC',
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
    $html .= '<div class="page-content home-categories-sections col-xs-12 col-sm-12 col-md-8 col-lg-8 pull-right">';
    foreach ($categories as $categorie) {
      $index++;
      $args = array(
        'post_type' => ['post','jobs'],
        'posts_per_page'   => 4,
        'category'         => $categorie->term_id,
        'orderby'          => 'date',
        'order'            => 'DESC',
        'exclude' => $posts_exclude,
      );
      $posts = get_posts($args);
      if (!empty($posts)) {
        ob_start();
        if ($index % 2 == 0) {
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

  register_setting('general', 'facebook', 'esc_attr');
  register_setting('general', 'paypal', 'esc_attr');
  register_setting('general', 'telegram', 'esc_attr');
  register_setting('general', 'youtube', 'esc_attr');
  register_setting('general', 'instagram', 'esc_attr');
  register_setting('general', 'linkedin', 'esc_attr');
  register_setting('general', 'twitter', 'esc_attr');
  register_setting('general', 'whatsapp', 'esc_attr');
}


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



function display_template_footer()
{
  include(locate_template('include/templates/footer_template.php'));
}


function change_template_nav_menu($path)
{
  if (core_wp_is_mobile()) {
    $path = '/include/templates/template_mobile_nav_menu.php';
  }
  return $path;
}


function add_page_breadcrumbs()
{
  get_breadcrumb();
}


function get_breadcrumb()
{
  $breadcrumb = array();
  $breadcrumb_items = array();
  $home_url = home_url();
  if (!empty($home_url)) {
    $breadcrumb_items[] = array(
      "الرئيسية",
      $home_url
    );
  }

  $breadcrumb[] = '<li class="" itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
  <a href="' . home_url() . '" itemprop="item"><span itemprop="name">الرئيسية</span></a>
  <meta itemprop="position" content="CNT_COUNT" /></li>';

  $current_post_id = get_the_ID();
  $current_post_permalink = get_permalink($current_post_id);
  $page_url = rawurldecode($current_post_permalink);
  $link_current_page = str_replace(get_site_url() . '/', '', $page_url);
  $link_current_page = explode('/', $link_current_page);
  for ($i = 0; $i < count($link_current_page) - 1; $i++) {
    $link_part = $link_current_page[$i];
    $cat_object = get_category_by_slug($link_part);
    if (is_object($cat_object)) {
      $cat_id = $cat_object->term_id;
      $breadcrumb[] = '<li class="' . (($cat_object->parent == 0) ? "parent" : "") . '" itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
      <a href="' . get_category_link($cat_id) . '" itemprop="item"><span itemprop="name">' . get_cat_name($cat_id) . '</span></a>
      <meta itemprop="position" content="CNT_COUNT" /></li>';
    }
  }

  if(is_category() && count($breadcrumb) == 1){
    $current_category = get_queried_object();
    $breadcrumb[] = "<li><span>" .$current_category->name. "</span></li>";
  }
  
  echo '<div id="breadcrumbs" class="breadcrumbs" ><ul class="breadcrumbs-list list-inline" >' . implode('<span class="separator">></span>', $breadcrumb) . '</ul></div>';
}



function add_in_same_category_block()
{
  if(!is_page()){
    $html = "";
    $projects_template = apply_filters('in_same_category_template', 'include/templates/in_same_category_block.php');
    ob_start();
    include(locate_template($projects_template));
    $html = ob_get_clean();
    echo $html;
  }
}



function custom_excerpt_length($length)
{
  return 30;
}

function edit_the_post_excerpt($excerpt)
{
  global $post;
  if (isset($post->ID)) {
    $custom_excerpt = get_post_meta($post->ID, '_custom_excerpt', true);
    if (!empty($custom_excerpt)) {
      $excerpt = $custom_excerpt;
    }
  }
  return strip_tags($excerpt);
}

function arabic_pagination()
{
  global $wp_query;

  $big = 999999999; // need an unlikely integer

  $paginate_links = paginate_links(array(
    'base' => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
    'format' => '?paged=%#%',
    'current' => max(1, get_query_var('paged')),
    'type' => 'list',
    'prev_next' => false,
    'show_all' => false,
  ));

  $prev_link = get_previous_posts_link(__('', 'tawdifenet'));
  $next_link = get_next_posts_link(__('', 'tawdifenet'));

  if ($prev_link) {
    $prev_button = '<li class="pagination-btn prev-btn page-item enabled">' . $prev_link . '</li>';
  } else {
    $prev_button = '<li class="pagination-btn prev-btn page-item disabled"></li>';
  }

  if ($next_link) {
    $next_button = '<li class="pagination-btn next-btn page-item enabled">' . $next_link . '</li>';
  } else {
    $next_button = '<li class="pagination-btn next-btn page-item disabled"></li>';
  }

  $paginate_links = str_replace("<ul class='page-numbers'>", '<ul class="pagination">' . $prev_button, $paginate_links);
  $paginate_links = str_replace("<li>", '<li class="page-item">', $paginate_links);
  $paginate_links = str_replace("<span class='page-numbers current'>", '<li class="page-item active"><a class="page-link" href="#">', $paginate_links);
  $paginate_links = str_replace("<a class='page-numbers'", '<li class="page-item"><a class="page-link" href"', $paginate_links);
  $paginate_links = str_replace('</a>', '</a></li>', $paginate_links);
  $paginate_links = str_replace('</span>', '</a></li>', $paginate_links);
  $paginate_links = str_replace("</ul>", $next_button . "</ul>", $paginate_links);

  echo $paginate_links;
}


function custom_get_post_thumbnail($html, $post_id, $post_thumbnail_id, $size, $attr)
{

  $thumbnail_url = wp_get_attachment_image_url($post_thumbnail_id, $size);

  $placeholder_src = !core_wp_is_mobile() ? TEMPLATE_DIRECTORY_URI . "/assets/images/placeholder.png" : TEMPLATE_DIRECTORY_URI . "/assets/images/placeholder_small.png";

  $attr['src'] = $placeholder_src;
  $attr['data-src'] = $thumbnail_url ? $thumbnail_url : $placeholder_src;

  $modified_html = '<img';
  foreach ($attr as $name => $value) {
    $modified_html .= ' ' . $name . '="' . esc_attr($value) . '"';
  }
  $modified_html .= '>';

  return $modified_html;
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

function remove_widget_text_wrapper($is_visible, $args, $instance)
{
  if (isset($args['id']) && $args['id'] == 'in-header') {
    $is_visible = false;
  }
  return $is_visible;
}


function redirect_page_to_single_template($template) {
  if (is_page()) {
    $template = locate_template('single.php');
  }
  return $template;
}

function purge_pages_after_save_post( $post_id, $post ) {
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
      //purge_url($home_url . 'sitemap-news.xml');
      //purge_url($home_url . 'sitemap.xml');
      
      $count_posts = wp_count_posts();
      $published_posts = $count_posts->publish;
      $total_pages = ceil($published_posts / 1000);
      
      $post_url = ($total_pages == 1) ? $home_url . 'post-sitemap.xml' : $home_url . 'post-sitemap'.$total_pages.'.xml';
      
      $categories = get_the_category();
      foreach($categories as $category){
        $link = get_category_link($category) ;
        purge_url($link);
        if($category->category_parent){
          $link = get_category_link($category->category_parent);
          purge_url($link);
          # TODO
        }
      }
    }
  }
}


function pre_get_posts_in_pages($query){
  if (!is_admin() && is_wp_home() && $query->is_main_query()) {
    $query->set('post_type',["post","jobs"]);
    $posts_per_page = core_wp_is_mobile() ? 4 : 3;
    $query->set('posts_per_page', $posts_per_page);
    $query->set('orderby', 'post_date');
    $query->set('order', 'DESC');
    
    // supported cats in slid HP
    $parent_category_slugs = ['الهجرة', 'أخبار','الوظيفة']; 

    $parent_category_ids = [];

    // Get the category IDs from slugs
    foreach ( $parent_category_slugs as $slug ) {
        $category = get_term_by('slug', $slug, 'category');
        if ( $category ) {
            $parent_category_ids[] = $category->term_id;
        }
    }

    if ( empty($parent_category_ids) ) {
        return;
    }

    $query->set('tax_query', [
        [
            'taxonomy'         => 'category',
            'field'           => 'term_id',
            'terms'           => $parent_category_ids,
            'operator'        => 'IN',
            'include_children' => true,
        ]
    ]);
  }
}

function include_jobs_in_categories_and_search($query) {
  // Check if we're on the main query and not in the admin dashboard
  if ($query->is_main_query() && !is_admin()) {

      // Include 'jobs' post type in search and category archives
      if ($query->is_search || $query->is_category()) {
          $query->set('post_type', array('post', 'jobs')); // Add 'jobs' to post types
      }
  }
}

function image_header_taxonomy_meta_boxes() {
    if (!class_exists('RW_Taxonomy_Meta')) {
      return;
    }
    $taxonomies = array('category'); 
      $meta_section = array('title' => 'Illustration Header', // section title
        'taxonomies' => $taxonomies,
        'id' => 'custom-header-image',
        'fields' => array(
          array(
          'name' => 'Image 1',
          'desc' => '',
          'id' => 'custom-header-image',
          'type' => 'image',
          'std' => '',
          ),
          array(
            'name' => 'Image 2',
            'desc' => '',
            'id' => 'custom-header-image-2',
            'type' => 'image',
            'std' => '',
          )
      )
    );
    new RW_Taxonomy_Meta($meta_section);
}

function image_valide_taxonomy_meta_boxes() {
  if (!class_exists('RW_Taxonomy_Meta')) {
    return;
  }
  $taxonomies = array('category'); 
  $meta_section = array(
    'title' => 'Images Validation',
    'taxonomies' => $taxonomies,
    'id' => 'cat_image_valide',
    'fields' => array(
      array(
        'name' => 'Image 1',
        'desc' => '',
        'id' => 'cat_image_valide',
        'type' => 'select',
        'options' => array(     
          'no' => 'No',
          'yes' => 'Yes'
        ),
        'std' => '',
      ),
      array(
        'name' => 'Image 2',
        'desc' => '',
        'id' => 'cat_image_2_valide',
        'type' => 'select',
        'options' => array(     
          'no' => 'No',
          'yes' => 'Yes'
        ),
        'std' => '',
      )
    )
  );
  new RW_Taxonomy_Meta($meta_section);
}



function generate_dynamic_thumbnail($post_id,$post) {
  if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE || wp_is_post_revision($post_id) || has_post_thumbnail($post_id) || !in_array($post->post_status, ['publish','future'])) {
      return;
  }

  $disable_auto_thumbnail = get_post_meta($post_id, 'disable_auto_thumbnail', true);
  if (!empty($disable_auto_thumbnail) && $disable_auto_thumbnail == "on") {
      return;
  }
  
  $categories = get_the_category($post_id);
  if (empty($categories)) {
      return;
  }

  // GET thumbnail from posts categories
  $cat_thumb_ids = [];
  foreach ($categories as $category) {

      // img 1
      $cat_thumb_id = get_term_meta($category->term_id, 'thumbnail_id', true);
      if (!empty($cat_thumb_id)) {
          $cat_image_valide = get_term_meta($category->term_id, 'cat_image_valide', true);
          if (!empty($cat_image_valide) && $cat_image_valide == "yes") {
            $cat_thumb_ids[] = $cat_thumb_id;
          }        
      }

      // img 2
      $cat_thumb_id_2 = get_term_meta($category->term_id, 'thumbnail_id_2', true);
      if (!empty($cat_thumb_id_2)) {
        $cat_image_valide = get_term_meta($category->term_id, 'cat_image_2_valide', true);
        if (!empty($cat_image_valide) && $cat_image_valide == "yes") {
          $cat_thumb_ids[] = $cat_thumb_id_2;
        }        
    }
  }

  if (empty($cat_thumb_ids)) {
      return;
  }
  
  $random_img = array_rand($cat_thumb_ids);
  $cat_thumb_id = $cat_thumb_ids[$random_img];


  $cat_thumb_url = wp_get_attachment_url($cat_thumb_id);

  if (empty($cat_thumb_url)) {
      return;
  }

  // Convert URL to file path.
  $upload_dir = wp_upload_dir();
  $base_dir   = $upload_dir['basedir'];
  $image_path = str_replace($upload_dir['baseurl'], $base_dir, $cat_thumb_url);

  if (!file_exists($image_path)) {
      return;
  }

  // Load the category image.
  $image_contents = file_get_contents($image_path);
  if ($image_contents === false) {
      return;
  }

  $img = imagecreatefromstring($image_contents);
  if (!$img) {
      return;
  }

  // Get image dimensions
  $img_width  = imagesx($img);
  $img_height = imagesy($img);

  $blue = imagecolorallocatealpha($img, 12, 49, 72, 64); // RGB for #0C3148 with 50% opacity (Alpha value = 64)
  imagefilledrectangle($img, 0, 0, imagesx($img), imagesy($img), $blue);

  /*** ADDING LOGO ***/
  $logo_path = get_stylesheet_directory() . '/assets/images/horizontal-logo-w.png';

  if (file_exists($logo_path)) {
      $logo = imagecreatefrompng($logo_path);
      if ($logo) {
          $logo_width = imagesx($logo);
          $logo_height = imagesy($logo);
          
          // Resize logo if necessary
          $new_logo_width = $img_width * 0.3; // 30% of thumbnail width
          $new_logo_height = ($logo_height / $logo_width) * $new_logo_width; // Maintain aspect ratio
          
          $resized_logo = imagecreatetruecolor($new_logo_width, $new_logo_height);
          imagealphablending($resized_logo, false);
          imagesavealpha($resized_logo, true);
          imagecopyresampled($resized_logo, $logo, 0, 0, 0, 0, $new_logo_width, $new_logo_height, $logo_width, $logo_height);
          
          // Define logo position (center horizontally and 10% from the bottom)
          $logo_x = ($img_width - $new_logo_width) / 2; // Center horizontally
          $logo_y = $img_height * 0.9 - $new_logo_height; // 10% from the bottom
          
          // Merge the logo onto the image
          imagecopy($img, $resized_logo, $logo_x, $logo_y, 0, 0, $new_logo_width, $new_logo_height);
          
          // Free memory
          imagedestroy($logo);
          imagedestroy($resized_logo);
      }
  }

  /*** ADDING TEXT (ARABIC SUPPORT) ***/
  require_once get_template_directory() . '/vendor/ar-php/ar-php/I18N/Arabic.php';
  $Arabic = new I18N_Arabic('Glyphs');
  $post_title = get_post_meta($post_id, "short_title", true);
  $post_title = !empty($post_title) ? $post_title : get_the_title($post_id);
  $post_title = str_replace(".","",$post_title);
  $post_title = str_replace("-","",$post_title);
  $post_title = $Arabic->utf8Glyphs($post_title);
  $arabicNumbers = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];
  $frenchNumbers = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
  $post_title = str_replace($arabicNumbers, $frenchNumbers, $post_title);

  $font_path  = get_stylesheet_directory() . '/assets/stylesheets/fonts/IBMPlexSansArabic-Bold.ttf';
  if (file_exists($font_path)) {
      $font_size = 60;
      $angle = 0;
  
      // Allocate white color for text.
      $text_color = imagecolorallocate($img, 255, 255, 255);
  
      // Split text into lines (assuming lines are separated by \n)
      $lines = explode("\n", $post_title);
      $line_height = $font_size * 1.2; // Adjust line height as needed
  
      // Calculate total text height
      $total_text_height = count($lines) * $line_height;
  
      // Calculate starting Y position (35% from the bottom)
      $start_y = $img_height * 0.65 - ($total_text_height / 2); // 35% from the bottom
  
      // Loop through each line and render it
      foreach ($lines as $line) {
          // Calculate bounding box for the current line
          $bbox = imagettfbbox($font_size, $angle, $font_path, $line);
          if ($bbox) {
              // Calculate text width and height for the current line
              $text_width = abs($bbox[2] - $bbox[0]); // Width of the text
              $text_height = abs($bbox[7] - $bbox[1]); // Height of the text

              // Ensure text width does not exceed 80% of the image width
              $max_text_width = $img_width * 0.8;
              if ($text_width > $max_text_width) {
                  // Reduce font size proportionally
                  $font_size = $font_size * ($max_text_width / $text_width);
                  $line_height = $font_size * 1.8; // Adjust line height for new font size

                  // Recalculate bounding box with new font size
                  $bbox = imagettfbbox($font_size, $angle, $font_path, $line);
                  $text_width = abs($bbox[2] - $bbox[0]); // Update text width
                  $text_height = abs($bbox[7] - $bbox[1]); // Update text height
              }

              // Center horizontally
              $x = ($img_width - $text_width) / 2;
  
              // Add the text
              imagettftext($img, $font_size, $angle, $x, $start_y, $text_color, $font_path, $line);
  
              // Move Y position down for the next line
              $start_y += $line_height;
          }
      }
  }

  /*** SAVE THE NEW IMAGE ***/
  $new_filename = 'post-thumbnail-' . $post_id . '-' . wp_rand() . '.jpg';
  $new_filepath = trailingslashit($upload_dir['path']) . $new_filename;
  imagejpeg($img, $new_filepath, 90); // 90 is the JPEG quality.
  imagedestroy($img);

  /*** ATTACH NEW IMAGE TO POST ***/
  $wp_filetype = wp_check_filetype($new_filename, null);
  $attachment = array(
      'guid'           => trailingslashit($upload_dir['url']) . $new_filename,
      'post_mime_type' => $wp_filetype['type'],
      'post_title'     => sanitize_file_name($new_filename),
      'post_content'   => '',
      'post_status'    => 'inherit',
  );
  
  $attach_id = wp_insert_attachment($attachment, $new_filepath, $post_id);
  if (is_wp_error($attach_id)) {
      return;
  }
  
  require_once(ABSPATH . 'wp-admin/includes/image.php');
  $attach_data = wp_generate_attachment_metadata($attach_id, $new_filepath);
  wp_update_attachment_metadata($attach_id, $attach_data);

  // Set the generated image as the featured image.
  set_post_thumbnail($post_id, $attach_id);
}



function add_config_auto_thumbnail_to_post(){
  $config_thumbnail = [
      "disable_auto_thumbnail" => array(
        'label' => 'Disable Auto thumbnail',
        'key' => "disable_auto_thumbnail",
        'type' => 'select',
        "options" => [
            "off" => "No",
            "on" =>  "Yes",
        ],
        'placeholder' => 'Disable thumbnail thumbnail',
    ),
    "short_title" => array(
        'label' => 'Short title',
        'key' => "short_title",
        'type' => 'input_text',
        'placeholder' => 'Title',
    ),
  ];
  $auto_thumbnail = new Posts_custom_fields($config_thumbnail,"post","Thumbnail");
  $auto_thumbnail->run();
}