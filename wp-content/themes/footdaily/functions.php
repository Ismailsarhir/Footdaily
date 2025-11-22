<?php
define('PATH_TEMPLATE_CORE' , get_theme_root() . '/core');
define('PATH_URI_TEMPLATE_CORE', get_theme_root_uri() . '/core');
define('TEMPLATE_DIRECTORY_URI_CDN', str_replace('//www.footdaily.com/wp-content','//file.footdaily.com/wp-content',get_template_directory_uri()));

global $footdaily_widgets,$categories_custom_fields,$seo_adaptation,$placeholders;

$placeholders = [
  'full' => TEMPLATE_DIRECTORY_URI_CDN . "/assets/images/placeholders/post-thumnail.png",
  'post-thumbnail' => TEMPLATE_DIRECTORY_URI_CDN . "/assets/images/placeholders/post-thumnail.png",
  'thumbnail_460_260' =>  TEMPLATE_DIRECTORY_URI_CDN . "/assets/images/placeholders/thumbnail_460_260.png", // cards home mobile && single mobile
  'thumbnail_610_350' => TEMPLATE_DIRECTORY_URI_CDN . "/assets/images/placeholders/thumbnail_610_350.png", // cards home desktop
  'thumbnail_720_420' => TEMPLATE_DIRECTORY_URI_CDN . "/assets/images/placeholders/thumbnail_720_420.png", // single desktop
];

require_once PATH_TEMPLATE_CORE . '/core_functions.php';


require('include/functions/common-functions.php');

require('include/functions/shortcodes.php');

require_once('include/classes/widgets.php');

require_once('include/classes/seo_adaptation.php');

require_once('include/classes/google_tag_manager.php');

require_once(PATH_TEMPLATE_CORE.'/include/classes/post_types/football/matches.php');


$footdaily_widgets = footdaily_widgets::get_instance();
$categories_custom_fields = Categories_custom_fields::get_instance();
$seo_adaptation = Seo_adaptation::get_instance();
$google_tag_manager = Google_tag_manager::get_instance();
$class_matches = core_matches::get_instance();

add_action('after_setup_theme', 'footdaily_register_image_sizes');
add_action('wp_enqueue_scripts', 'enqueue_theme_styles');
add_action('wp_enqueue_scripts', 'core_enqueue_css_js', 9);
add_action('admin_init', 'shortcodes_fields');
add_action('page_breadcrumbs', 'add_page_breadcrumbs');
add_action('pre_get_posts', 'pre_get_posts_in_pages');
add_action('admin_init', 'image_header_taxonomy_meta_boxes');
add_action('competitions_edit_form_fields', 'competition_add_color_fields');
add_action('edited_competitions', 'competition_save_color_fields');
add_action('display_footer', function() {
  require get_template_directory() . '/include/templates/template_footer.php';
});
add_action('init', 'ajax_get_data_calendar_by_day');
add_action('team_edit_form_fields', 'footdaily_add_team_color_field');
add_action('edited_team', 'footdaily_save_team_color_meta');
add_action('wp_enqueue_scripts', 'matches_calendar_enqueue');


add_filter('excerpt_length', 'custom_excerpt_length', 999);
add_filter('the_excerpt', 'edit_the_post_excerpt', 999);
add_filter('show_widget_wraper', 'remove_widget_text_wrapper', 3, 10);
add_filter('template_include', 'redirect_page_to_single_template');
add_filter('wp_get_attachment_url', 'cdn_images_links');
add_filter('the_content_each_link', 'use_cdn_file_in_images_content');
add_filter('wp_get_attachment_image_attributes', 'add_lazy_loading_to_attachment_images', 10, 3);
add_filter('the_content', 'add_lazy_loading_to_content_images', 999);



function cdn_file_footdaily($url){
  if(!is_admin() && IS_PROD){
    $url = str_replace('//www.footdaily.com/wp-content/uploads', '//file.footdaily.com/wp-content/uploads', $url);
  }
  return $url;
}

function use_cdn_file_in_images_content($tag_a)
{
    return cdn_file_footdaily($tag_a);
}

function cdn_images_links($url) {
  return cdn_file_footdaily($url);
}

/**
 * Add lazy loading to WordPress attachment images
 */
function add_lazy_loading_to_attachment_images($attr, $attachment, $size) {
  // Only add lazy loading if not already set
  if (!isset($attr['loading'])) {
    $attr['loading'] = 'lazy';
  }
  return $attr;
}

/**
 * Add lazy loading to images in post content
 */
function add_lazy_loading_to_content_images($content) {
  // Skip if in admin or if content is empty
  if (is_admin() || empty($content)) {
    return $content;
  }
  
  // Pattern to match img tags that don't already have loading attribute
  $pattern = '/<img((?![^>]*loading=)[^>]*)>/i';
  
  $content = preg_replace_callback($pattern, function($matches) {
    $img_tag = $matches[0];
    // Check if loading attribute already exists
    if (stripos($img_tag, 'loading=') === false) {
      // Add loading="lazy" before the closing >
      $img_tag = str_replace('>', ' loading="lazy">', $img_tag);
    }
    return $img_tag;
  }, $content);
  
  return $content;
}



textboxes_metas_seo('post');

/**
 * Register custom image sizes for the theme
 */
function footdaily_register_image_sizes() {
  // Cards home desktop
  add_image_size('thumbnail_460_260', 460, 260, true);
  
  // Single desktop
  add_image_size('thumbnail_610_350', 610, 350, true);
  
  // Single mobile & cards home mobile
  add_image_size('thumbnail_720_420', 720, 420, true);
}

function enqueue_theme_styles()
{
  wp_enqueue_style('global_css', TEMPLATE_DIRECTORY_URI_CDN . "/assets/css/global.css");
  wp_enqueue_script('slick-js', TEMPLATE_DIRECTORY_URI_CDN.'/assets/libraries/slick/slick.min.js', array('jquery'), null, true);
  $has_flatpickr = false;
  if (is_home()) {
   $has_flatpickr = true;
   wp_enqueue_style('home_css', TEMPLATE_DIRECTORY_URI_CDN . "/assets/css/home.css", ["global_css"]);   
  }elseif (! is_admin() && is_singular( 'matche' )) {
    wp_enqueue_style('single_css', TEMPLATE_DIRECTORY_URI_CDN . "/assets/css/single-matche.css", ["global_css"]);
  } elseif (is_single()) {
    wp_enqueue_style('single_css', TEMPLATE_DIRECTORY_URI_CDN . "/assets/css/single.css");
  }elseif (is_page()) {
  //  wp_enqueue_style('page_css', TEMPLATE_DIRECTORY_URI_CDN . "/assets/stylesheets/page.css");
  }elseif (is_archive()) {
    wp_enqueue_style('archive_css', TEMPLATE_DIRECTORY_URI_CDN . "/assets/css/archive.css", ["global_css"]);
   if(is_tax(['team','competitions'])){
      $has_flatpickr = true;
      if(is_tax('team')){
        wp_enqueue_style('archive-team_css', TEMPLATE_DIRECTORY_URI_CDN . "/assets/css/archive-team.css", ["global_css", "archive_css"]);
        wp_enqueue_script('archive-team-js', TEMPLATE_DIRECTORY_URI_CDN.'/assets/javascripts/archive_team.js', array('jquery'), null, true);
      }
   }
  } elseif (is_search()) {
  //  wp_enqueue_style('search_css', TEMPLATE_DIRECTORY_URI . "/assets/stylesheets/search.css");
  } elseif (is_404()) {
   wp_enqueue_style('404_css', TEMPLATE_DIRECTORY_URI_CDN . "/assets/css/404.css");
  }

  if($has_flatpickr){
   wp_enqueue_script('flatpickr', TEMPLATE_DIRECTORY_URI_CDN.'/assets/libraries/flatpickr/flatpickr.js', [], null, true);
   wp_enqueue_style('flatpickr-css', TEMPLATE_DIRECTORY_URI_CDN.'/assets/libraries/flatpickr/flatpickr.min.css');
  }
}


function core_enqueue_css_js(): void
{
  wp_enqueue_script('footdaily-lazyloading', TEMPLATE_DIRECTORY_URI_CDN . '/assets/javascripts/lazyload.min.js', array('jquery'), CACHE_VERSION_CDN, true);
  wp_enqueue_script('core_main_js', TEMPLATE_DIRECTORY_URI_CDN . '/assets/javascripts/main.js', array('jquery'), CACHE_VERSION_CDN, true);
}


function get_cache_version_cdn()
{
  $cache_version_cdn = get_option('cache_version_cdn', DEFAULT_CACHE_VERSION_CDN);
  return ($cache_version_cdn >  DEFAULT_CACHE_VERSION_CDN) ? $cache_version_cdn : DEFAULT_CACHE_VERSION_CDN;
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


function add_page_breadcrumbs()
{
  get_breadcrumb();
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
  if (!is_admin() && $query->is_main_query()) {
    if(is_wp_home()){
      $query->set('post_type',["post"]);
      $posts_per_page = 4;
      $query->set('posts_per_page', $posts_per_page);
      $query->set('orderby', 'post_date');
      $query->set('order', 'DESC');
    }elseif(is_tax('team')){
      $team = get_queried_object();
      $team_id = $team->term_id;
      $query->set('post_type',["matche"]);
    }
  }
}

function image_header_taxonomy_meta_boxes() {
    if (!class_exists('WP_Taxonomy_Meta')) {
      return;
    }
    $taxonomies = array('team','competitions'); 
      $meta_section = array('title' => 'Illustration Header',
        'taxonomies' => $taxonomies,
        'id' => 'custom-header-image',
        'fields' => array(
          array(
          'name' => 'Logo',
          'desc' => '',
          'id' => 'custom-header-image',
          'type' => 'image',
          'std' => '',
      ))
    );
    new WP_Taxonomy_Meta($meta_section);
}


// Add fields to taxonomy edit form
function competition_add_color_fields($term) {
    $primary_color = get_term_meta($term->term_id, 'primary-color', true);
    $secondary_color = get_term_meta($term->term_id, 'secondary-color', true);
    ?>
    <tr class="form-field">
        <th scope="row"><label for="primary-color">Primary Color</label></th>
        <td>
            <input type="color" name="primary-color" id="primary-color" value="<?php echo esc_attr($primary_color); ?>" />
            <p class="description">Select the primary color for this competition.</p>
        </td>
    </tr>

    <tr class="form-field">
      <th scope="row"><label for="secondary-color">Secondary Color</label></th>
      <td>
        <input type="color" name="secondary-color" id="secondary-color" value="<?php echo esc_attr($secondary_color); ?>" />
        <p class="description">Select the secondary color for this competition.</p>
      </td>
    </tr>
    <?php
}


// Save color meta fields
function competition_save_color_fields($term_id) {
  if (isset($_POST['primary-color'])) {
    update_term_meta($term_id, 'primary-color', sanitize_hex_color($_POST['primary-color']));
  }
  if (isset($_POST['secondary-color'])) {
    update_term_meta($term_id, 'secondary-color', sanitize_hex_color($_POST['secondary-color']));
  }
}

function matches_calendar_enqueue() {
    if(is_wp_home() || is_tax(['team','competitions'])){
      wp_enqueue_script('matches_calendar-script', TEMPLATE_DIRECTORY_URI_CDN. '/assets/javascripts/matches_calendar.js', array('jquery'), CACHE_VERSION_CDN, true);
      // Capture output of your placeholder template
      ob_start();
      get_template_part('include/templates/blocs/grid_match_placeholder');
      $placeholder_html = ob_get_clean();
      
      // Pass it safely to JS
      wp_localize_script('matches_calendar-script', 'matches_data', [
        'placeholder_html' => $placeholder_html,
      ]);
    }
  }
  

function ajax_get_data_calendar_by_day(){
  if(!isset($_POST['action']) || $_POST['action'] != 'get_data_calendar_by_day'){
    return;
  }
  $date = !empty($_POST['date']) ? $_POST['date'] : gmdate('Y-m-d');
  $term_id = !empty($_POST['term_id']) ? $_POST['term_id'] : 0;
  ob_start();
  if($term_id){
    get_template_part('include/templates/archive/grid_match', null, ['date' => $date,'matchweek_id' => $term_id,'date_type' => 'full']);
  }else{
    get_template_part('include/templates/blocs/grid_match', null, ['date' => $date,'date_type' => 'day_name']);
  }
  $html = ob_get_clean();
  wp_send_json_success(array(
      'html' => $html,
  ));
}

// Add Primary Color field to Team taxonomy edit screen
function footdaily_add_team_color_field($term) {
    $color = get_term_meta($term->term_id, 'primary_color', true);
    ?>
    <tr class="form-field">
        <th scope="row" valign="top">
            <label for="primary_color"><?php _e('Primary Color', 'textdomain'); ?></label>
        </th>
        <td>
            <input type="color" name="primary_color" id="primary_color" value="<?php echo esc_attr($color); ?>" />
            <p class="description"><?php _e('Select the team’s primary color.', 'textdomain'); ?></p>
        </td>
    </tr>
    <?php
}

// Save Primary Color when updated
function footdaily_save_team_color_meta($term_id) {
    if (isset($_POST['primary_color'])) {
        update_term_meta($term_id, 'primary_color', sanitize_hex_color($_POST['primary_color']));
    }
}

