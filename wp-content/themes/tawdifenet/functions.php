<?php


require('include/functions/WP_Utilis.php');

require('include/functions/shortcodes.php');

require_once('include/classes/widgets.php');
new Tawdifnet_widgets();

require_once('include/classes/posts_custom_fields.php');
new Posts_custom_fields();

require_once('include/classes/categories_custom_fields.php');
new Categories_custom_fields();

require_once('include/classes/seo_adaptation.php');
new Seo_adaptation();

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
  } elseif (is_single() || is_page()) {
    wp_enqueue_style('single_css', $style_path . "/assets/stylesheets/single.css");
  } elseif (is_archive()) {
    wp_enqueue_style('archive_css', $style_path . "/assets/stylesheets/archive.css");
  } elseif (is_search()) {
    wp_enqueue_style('search_css', $style_path . "/assets/stylesheets/search.css");
  } elseif (is_404()) {
    wp_enqueue_style('404_css', $style_path . "/assets/stylesheets/404.css");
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

add_action('admin_enqueue_scripts', 'my_admin_scripts');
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
        'posts_per_page'   => $index % 2 == 0 ? 4 : 3,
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

add_action('page_breadcrumbs', 'add_page_breadcrumbs');

function add_page_breadcrumbs()
{
  get_breadcrumb();
}


function get_breadcrumb()
{
  global $post;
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
  echo '<div id="breadcrumbs" class="breadcrumbs" ><ul class="breadcrumbs-list list-inline" >' . implode('<span class="separator">></span>', $breadcrumb) . '</ul></div>';
}

add_action('after_post_content', 'add_in_same_category_block');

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
add_filter('excerpt_length', 'custom_excerpt_length', 999);


add_filter('the_excerpt', 'edit_the_post_excerpt', 999);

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

  $placeholder_src = !wp_is_mobile() ? TEMPLATE_DIRECTORY_URI . "/assets/images/placeholder.png" : TEMPLATE_DIRECTORY_URI . "/assets/images/placeholder_small.png";

  $attr['src'] = $placeholder_src;
  $attr['data-src'] = $thumbnail_url ? $thumbnail_url : $placeholder_src;

  $modified_html = '<img';
  foreach ($attr as $name => $value) {
    $modified_html .= ' ' . $name . '="' . esc_attr($value) . '"';
  }
  $modified_html .= '>';

  return $modified_html;
}
add_filter('post_thumbnail_html', 'custom_get_post_thumbnail', 10, 5);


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
  if (is_active_sidebar('below-content') && !wp_is_mobile()) {
    ob_start();
    dynamic_sidebar('below-content');
    $ads_code = ob_get_clean();
    $content .= $ads_code;
  }
  if (is_active_sidebar('below-mobile-content') && wp_is_mobile()) {
    ob_start();
    dynamic_sidebar('below-mobile-content');
    $ads_code = ob_get_clean();
    $content .= $ads_code;
  }
  return $content;
}
add_filter('the_content', 'insert_ads_in_post_content');

function remove_widget_text_wrapper($is_visible, $args, $instance)
{
  if (isset($args['id']) && $args['id'] == 'in-header') {
    $is_visible = false;
  }
  return $is_visible;
}
add_filter('show_widget_wraper', 'remove_widget_text_wrapper', 3, 10);


function redirect_page_to_single_template($template) {
  if (is_page()) {
      $template = locate_template('single.php');
  }
  return $template;
}
add_filter('template_include', 'redirect_page_to_single_template');

add_action("wp_head","add_script_gtm_to_head");
add_action("wp_head","add_script_gtag_to_head");
add_action("init_body","add_script_gtm_to_body");

function add_script_gtm_to_head(){
  $script_gtm = <<<GTM
  <!-- Google Tag Manager -->
  <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
  new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
  j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
  'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
  })(window,document,'script','dataLayer','GTM-PCSZXCGT');</script>
  <!-- End Google Tag Manager -->
GTM;
  echo $script_gtm;
}

function add_script_gtm_to_body(){
  $script_gtm = <<<GTM
  <!-- Google Tag Manager (noscript) -->
  <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PCSZXCGT"
  height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
  <!-- End Google Tag Manager (noscript) -->
  GTM;
  echo $script_gtm;
}

function add_script_gtag_to_head(){
  $script_gtm = <<<GTA
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-X03WSRPERY"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'G-X03WSRPERY');
    </script>
    GTA;
  echo $script_gtm;
}

add_action( 'save_post', 'purge_pages_after_save_post', 10, 2 );
function purge_pages_after_save_post( $post_id, $post ) {
  $now = time() ;
  $post_time = strtotime($post->post_date);
  if( in_array($post->post_status, ['publish','future']) &&  $now - $post_time < 60*60*24*7 ){
    $post_types = ["post","page"];
    if(in_array($post->post_type, $post_types)){
        $home_url = home_url('/');
        $post_url = get_permalink($post);

     //   purge_url($post_url);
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