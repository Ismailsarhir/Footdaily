<?php

define('PATH_TEMPLATE_CORE' , get_theme_root() . '/core');
define('PATH_URI_TEMPLATE_CORE', get_theme_root_uri() . '/core');


global $tawdifnet_widgets,$categories_custom_fields,$seo_adaptation,$object_jobs,$object_news,$object_schole,$object_tutorial;

require_once PATH_TEMPLATE_CORE . '/core_functions.php';
require_once PATH_TEMPLATE_CORE . '/include/classes/feed_posts_importer.php';
require_once PATH_TEMPLATE_CORE . '/include/classes/AI_ollama_posts_importer.php';
require_once PATH_TEMPLATE_CORE . '/include/classes/dynamic_thumbnail_generator.php';

require('include/functions/shortcodes.php');

require_once('include/classes/widgets.php');

require_once('include/classes/seo_adaptation.php');

require_once('include/classes/google_tag_manager.php');

require_once('include/classes/jobs.php');

require_once('include/classes/news.php');

// require_once('include/classes/schole.php');

require_once('include/classes/tutorial.php');

require_once('include/classes/Feed_and_IA_posts_adaptation.php');

require_once('include/classes/facebook_post_sharer.php');


$tawdifnet_widgets = Tawdifnet_widgets::get_instance();
$categories_custom_fields = Categories_custom_fields::get_instance();
$seo_adaptation = Seo_adaptation::get_instance();
$google_tag_manager = Google_tag_manager::get_instance();
$object_jobs = Jobs::get_instance();
$object_news = News::get_instance();
$feed_and_IA_posts = Feed_and_IA_posts::get_instance();
$facebook_post_sharer = Facebook_post_sharer::get_instance();
// $object_schole = Schole::get_instance();
$object_tutorial = Tutorial::get_instance();


add_action('wp_enqueue_scripts', 'enqueue_theme_styles');
add_action('wp_enqueue_scripts', 'core_enqueue_css_js', 9);
add_action('admin_enqueue_scripts', 'my_admin_scripts');
add_action('home_body', 'add_home_categories_sections');
add_action('home_top_posts', 'include_home_top_posts');
add_action('admin_init', 'shortcodes_fields');
add_action('display_footer', 'display_template_footer');
add_action('after_post_content', 'add_in_same_category_block');
add_action('page_breadcrumbs', 'add_page_breadcrumbs');
add_action('pre_get_posts', 'pre_get_posts_in_pages');
add_action('pre_get_posts', 'include_jobs_in_categories_and_search');
add_action('admin_init', 'image_header_taxonomy_meta_boxes');
add_action('admin_init', 'image_valide_taxonomy_meta_boxes');
add_action('wp_after_insert_post', 'generate_dynamic_thumbnail', 9, 2);
if(IS_PROD){
  add_action("wp_head",[$this,"add_script_gtag_to_head"]);
}


add_filter('template_nav_menu', 'change_template_nav_menu');
add_filter('excerpt_length', 'custom_excerpt_length', 999);
add_filter('the_excerpt', 'edit_the_post_excerpt', 999);
add_filter('post_thumbnail_html', 'custom_get_post_thumbnail', 10, 5);
add_filter('show_widget_wraper', 'remove_widget_text_wrapper', 10,3);
add_filter('template_include', 'redirect_page_to_single_template');
add_filter('filter_share_text', 'filter_share_text_socail_media',10,4);

add_config_auto_thumbnail_to_post("tutorial");
add_config_auto_thumbnail_to_post("post");
add_config_auto_thumbnail_to_post("news");


function enqueue_theme_styles()
{
  wp_enqueue_style('global_css', TEMPLATE_DIRECTORY_URI . "/assets/stylesheets/global.css");
  if (is_home()) {
    wp_enqueue_style('home_css', TEMPLATE_DIRECTORY_URI . "/assets/stylesheets/home.css");
  } elseif (is_single()) {
    wp_enqueue_style('single_css', TEMPLATE_DIRECTORY_URI . "/assets/stylesheets/single.css");
  }elseif (is_page()) {
    wp_enqueue_style('page_css', TEMPLATE_DIRECTORY_URI . "/assets/stylesheets/page.css");
  }elseif (is_archive()) {
    wp_enqueue_style('archive_css', TEMPLATE_DIRECTORY_URI . "/assets/stylesheets/archive.css");
  } elseif (is_search()) {
    wp_enqueue_style('search_css', TEMPLATE_DIRECTORY_URI . "/assets/stylesheets/search.css");
  } elseif (is_404()) {
    wp_enqueue_style('404_css', TEMPLATE_DIRECTORY_URI . "/assets/stylesheets/404.css");
  }
}


function core_enqueue_css_js(): void
{
  if (is_single()) {
    wp_enqueue_script('clipboard_js', TEMPLATE_DIRECTORY_URI . '/assets/javascripts/clipboard.min.js', array('jquery'), CACHE_VERSION_CDN, true);
  }
  wp_enqueue_script('bootstrap_js', TEMPLATE_DIRECTORY_URI . '/assets/javascripts/bootstrap.min.js', array('jquery'), CACHE_VERSION_CDN, true);
  wp_enqueue_script('slick_carousel', TEMPLATE_DIRECTORY_URI . '/assets/javascripts/slick.min.js', array('jquery'), CACHE_VERSION_CDN, true);
  wp_enqueue_script('tawdifenet-lazyloading', TEMPLATE_DIRECTORY_URI . '/assets/javascripts/lazyload.min.js', array('jquery'), CACHE_VERSION_CDN, true);
  wp_enqueue_style('slick_css', TEMPLATE_DIRECTORY_URI . '/assets/global-css/slick.css', array(), CACHE_VERSION_CDN);
  wp_enqueue_script('core_main_js', TEMPLATE_DIRECTORY_URI . '/assets/javascripts/main.js', array('jquery'), CACHE_VERSION_CDN, true);
}

function my_admin_scripts()
{
  wp_enqueue_script('admin_js', TEMPLATE_DIRECTORY_URI . '/assets/javascripts/admin.js', array('jquery'), CACHE_VERSION_CDN, true);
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
      $posts_per_page = 4;
      if(!core_wp_is_mobile() && $index % 2 != 0){
        $posts_per_page = 6;
      }
      $args = array(
        'post_type' => ['post','jobs','news'],
        'posts_per_page'   => $posts_per_page,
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


function pre_get_posts_in_pages($query){
  if (!is_admin() && is_wp_home() && $query->is_main_query()) {
    $query->set('post_type',["post","jobs"]);
    $posts_per_page = core_wp_is_mobile() ? 4 : 3;
    $query->set('posts_per_page', $posts_per_page);
    $query->set('orderby', 'post_date');
    $query->set('order', 'DESC');
    
    // supported cats in slid HP
    $parent_category_slugs = ['الهجرة','الوظيفة']; 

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
          $query->set('post_type', array('post', 'jobs','news'));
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

function add_config_auto_thumbnail_to_post($type){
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
  $auto_thumbnail = new Posts_custom_fields($config_thumbnail,$type,"Thumbnail");
  $auto_thumbnail->run();
}

function generate_dynamic_thumbnail($post_id, $post) {
    // Define your parameters
    $params = [
        'path_logo' => get_stylesheet_directory() . '/assets/images/horizontal-logo-w.png',
        'add_logo' => true,
        'color_text' => [255, 255, 255],
        'add_text' => true,
        'add_background' => true,
        'color_background' => [12, 49, 72, 64],
    ];

    // Instantiate and generate the thumbnail
    $thumbnail_generator = new Dynamic_thumbnail_generator($post, $params);
    $thumbnail_generator->generate();
}

function filter_share_text_socail_media($text,$post_excerpt,$text_shorturl,$permalink){
  $text = $post_excerpt . "\n التفاصيل في اول تعليق \n" . $text_shorturl . " : " . $permalink . "\n";
  return $text;
}

function add_script_clarity_to_head(){
  $script_Clarity = <<<CLARITY
  <!-- Clarity tracking code for https://tawdife.net/ -->
    <script>
        (function(c,l,a,r,i,t,y){
            c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
            t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i+"?ref=bwt";
            y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
        })(window, document, "clarity", "script", "qpxou4f5if");
    </script>
  CLARITY;
  echo $script_Clarity;
}