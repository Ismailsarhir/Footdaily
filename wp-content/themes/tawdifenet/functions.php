<?php 

if (!defined('DEFAULT_CACHE_VERSION_CDN')) {
  define('DEFAULT_CACHE_VERSION_CDN', 200);
}

if (!defined('CACHE_VERSION_CDN')) {
  define('CACHE_VERSION_CDN', get_cache_version_cdn() );
}
add_action('wp_enqueue_scripts', 'enqueue_theme_styles');
function enqueue_theme_styles()
{
    $style_path = get_template_directory_uri();
    wp_enqueue_style('global_css', $style_path . "/assets/stylesheets/global.css");
    // if (is_single()) {
    //     wp_enqueue_style('single_css', $style_path . "/assets/stylesheets/single.css");
    // }
}

add_action('wp_enqueue_scripts', 'core_enqueue_css_js', 9);

function core_enqueue_css_js():void {
    $style_path = get_template_directory_uri();
	if (is_single()){
		wp_enqueue_script( 'clipboard_js', $style_path . '/assets/javascripts/clipboard.min.js', array( 'jquery' ), CACHE_VERSION_CDN,true );
	}
	wp_enqueue_script('bootstrap_js', $style_path.'/assets/javascripts/bootstrap.min.js', array('jquery'), CACHE_VERSION_CDN, true);
	wp_enqueue_script('slick_carousel', $style_path.'/assets/javascripts/slick.min.js', array('jquery'), CACHE_VERSION_CDN, true);
	wp_enqueue_script('tawdifenet-lazyloading', $style_path.'/assets/javascripts/lazyload.min.js', array('jquery'), CACHE_VERSION_CDN, true);
	wp_enqueue_style( 'slick_css', $style_path.'/assets/global-css/slick.css', array(), CACHE_VERSION_CDN);
  wp_enqueue_script('core_main_js', $style_path.'/assets/javascripts/main.js', array('jquery'), CACHE_VERSION_CDN, true );
}

function get_cache_version_cdn() {
  $cache_version_cdn = get_option('cache_version_cdn', DEFAULT_CACHE_VERSION_CDN) ;
  return ($cache_version_cdn >  DEFAULT_CACHE_VERSION_CDN)? $cache_version_cdn : DEFAULT_CACHE_VERSION_CDN ;
}