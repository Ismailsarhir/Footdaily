<?php

if (!function_exists('is_wp_home')) {
    function is_wp_home()
    {
        global $wp_query;
        return is_home() && empty($wp_query->query);
    }
}

if (!function_exists('core_wp_is_mobile')) {
    function core_wp_is_mobile()
    {
        $return = wp_is_mobile();
        /*
        $return = defined('MOBILE_MODE') && MOBILE_MODE;
        if(!$return){
            $return = core_wp_is_tablet();
        }
        */
        return $return;
    }
}

if (!function_exists('core_wp_is_tablet')) {
    function core_wp_is_tablet()
    {
        return defined('DEVICE_TYPE') && DEVICE_TYPE == 'Tablet';
    }
}


function mini_text($text, $max, $fin = " ...")
{
    $text = trim($text);
    $text = str_replace('&nbsp;&raquo;', '"', $text);
    $text = str_replace('&laquo;&nbsp;', '"', $text);
    $text = html_entity_decode($text, ENT_QUOTES, "utf-8");
    $text = trim($text);
    $return = "";
    if ($text != "") {
        $words = explode(" ", $text);
        foreach ($words as $word) {
            if (strlen($return . " " . $word) > $max) {
                return $return . $fin;
            }
            $return .= " " . $word;
        }
    }
    return $return;
}

function clear_text_for_mata($text)
{
    $text = strip_tags($text);
    $text = strip_shortcodes($text);
    $text = str_replace(array("\"", "'", "<br>", "</br>", "\n"), "", $text);
    return $text;
}

/**
 * Purge given URL
 */
function purge_url($url)
{
    if(!IS_PROD){
        return;
    }
    if (defined('PURGE_BY_CRON')) {
        $option_data = ["url" => $url];
        $option_suffix = md5(json_encode($option_data));
        update_option("purge_nginx_" . $option_suffix, $option_data, false);
        return;
    }
    $purge_done = true;
    $parse_url = parse_url($url);
    $home_url = $parse_url['scheme'] . '://' . $parse_url['host'] . '/';
    $url_to_purge = str_replace($home_url, $home_url . 'purge/', $url);

    $args['headers']  = array('Authorization' => 'Basic ' . base64_encode('ayoub:ayoub'));

    // desktop
    $args['user-agent'] = 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.82 Safari/537.36';
    $r = wp_remote_get($url_to_purge, $args);
    if (is_wp_error($r)) {
        $purge_done = false;
    }

    // mobile
    $args['user-agent'] = 'Mozilla/5.0 (Linux; Android 6.0.1; Moto G (4)) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.82 Mobile Safari/537.36';
    $r = wp_remote_get($url_to_purge, $args);
    if (is_wp_error($r)) {
        $purge_done = false;
    }

    // tablet
    $args['user-agent'] = 'Mozilla/5.0 (Linux; Android 10; Tablet; rv:78.0) Gecko/78.0 Firefox/78.0';
    $r = wp_remote_get($url_to_purge, $args);
    if (is_wp_error($r)) {
        $purge_done = false;
    }
    return $purge_done;
}


function seo_link($tag_a, $force_blank = false)
{
    $check = false;
    $tag_a = preg_replace('/\s*(rel|target)\s*=\s*([\'"])[^\'"]*\2/', '', $tag_a);
    if (strpos($tag_a, DOMAIN_NAME) === false) {
        $tag_a = str_replace("<a", "<a rel='nofollow' target='_blank' ", $tag_a);
        $check = true;
    }
    if (!$check && $force_blank) {
        $tag_a = str_replace("<a", "<a target='_blank' ", $tag_a);
    }
    return $tag_a;
}

function get_related_posts_by_post_id($post_id)
{
    $bloc_title = "مقالات مشابهة";
    $post_categories = wp_get_post_categories($post_id, ["fields" => "all"]);
    $post_categories_ids = [];
    $post_parent_categories_ids = [];

    if (!empty($post_categories)) {
        foreach ($post_categories as $category) {
            $post_categories_ids[] = $category->term_id;
            if (!empty($category->parent)) {
                $post_parent_categories_ids[] = $category->parent;
            }
        }
    }

    $args = [
        'post_type' => ['post', 'jobs'],
        'post_status'    => ['publish'],
        'posts_per_page' => core_wp_is_mobile() ? 4 : 6,
        'category'       => $post_categories_ids,
        'post__not_in'   => [$post_id],
    ];

    $posts = get_posts($args);

    if (empty($posts) && !empty($post_parent_categories_ids)) {
        $args['category'] = $post_parent_categories_ids;
        $posts = get_posts($args);
    }

    if (empty($posts)) {
        $bloc_title = "مقالات اخرى";
        unset($args['category']);
        $posts = get_posts($args);
    }

    return ['posts' => $posts, 'bloc_title' => $bloc_title];
}

function add_preload_thumbnail_single()
{
    if (is_single()) {
        global $post;
        if (has_post_thumbnail($post->ID)) {
            $thumb_url = get_the_post_thumbnail_url($post->ID, 'full');
            $thumb_extension = pathinfo($thumb_url, PATHINFO_EXTENSION); // Get the image extension
            if ($thumb_url) {
                echo '<link rel="preload" as="image" href="' . esc_url($thumb_url) . '" type="image/' . esc_attr($thumb_extension) . '">';
            }
        }
    }
}

function get_data_share_post($post_id,$force_no_shorturl = false)
{

    if (empty($post_id)) {
        return array("status" => 404, 'error' => 'post not found.');
    }

    $post = is_object($post_id) ? $post_id :  get_post($post_id);
    if (! $post) {
        return array("status" => 404, 'error' => 'post not found.');
    }

    $post_excerpt = $post->post_excerpt;
    $text_shorturl = $post->post_type == "jobs" ? "التفاصيل الكاملة وطريقة التقديم عبر الرابط" : "التفاصيل الكاملة عبر الرابط";

    $is_shorturl = false;
    $permalink = get_permalink($post_id);
    if(!$force_no_shorturl){
        $shorturl = generate_shorturl($permalink, $post->post_title);
        if ($shorturl["status"]) {
            $permalink = $shorturl["url"];
            $is_shorturl = true;
        }
    }

    $text = $post_excerpt . "\n" . $text_shorturl . " : " . $permalink . "\n";
    $text = apply_filters("filter_share_text",$text,$post_excerpt,$text_shorturl,$permalink);
    return  array("status" => 200, 'message' => $text, "shorturl" => $permalink , "is_shorturl" => $is_shorturl);
}

function generate_shorturl($shorturl, $name)
{
    $done = false;
    if (class_exists('PrliLink') && method_exists('PrliLink', 'get_or_create_pretty_link_for_target_url')) {
        $prli_link = new PrliLink();
        $pretty_link = $prli_link->get_or_create_pretty_link_for_target_url($shorturl, 0, $name);
        if ($pretty_link && isset($pretty_link->slug)) {
            $shorturl = home_url('/' . $pretty_link->slug);
            $done = true;
        }
    }
    return ["url" => $shorturl, "status" => $done];
}


function get_breadcrumb($hp_text = "الرئيسية")
{
  global $web_config; 
  $breadcrumb = array();
  $breadcrumb_items = array();
  $home_url = home_url();
  if (!empty($home_url)) {
    $breadcrumb_items[] = array(
      $hp_text,
      $home_url
    );
  }

  $breadcrumb[] = '<li class="" itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
  <a href="' . home_url() . '" itemprop="item"><span itemprop="name">'.$hp_text.'</span></a>
  <meta itemprop="position" content="CNT_COUNT" /></li>';

  $primary_category_id = false;
  if(is_single()){
        global $post;
        $post_id = $post->ID;
        // Get the post categories
        $primary_category_id = get_post_meta($post_id, '_yoast_wpseo_primary_category', true);

        // If no primary category is set, fall back to the first category
        if (!$primary_category_id) {
            $categories = get_the_category($post_id);
            if (!empty($categories)) {
                $primary_category_id = $categories[0]->term_id;
            }
        }
    }elseif(is_category()){
        $primary_category_id = get_the_ID();

    }

    if(!empty($primary_category_id)){
        global $wp_query;
        $cat_object = is_category() ? $wp_query->queried_object : get_category($primary_category_id);
        if(!empty($cat_object)){
            if($cat_object->parent != 0){
                $breadcrumb[] = '<li class="parent"  itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
                <a href="' . get_category_link($cat_object->parent) . '" itemprop="item"><span itemprop="name">' . get_cat_name($cat_object->parent) . '</span></a>
                <meta itemprop="position" content="CNT_COUNT" /></li>';
            }
            $breadcrumb[] = '<li class="' . (($cat_object->parent == 0) ? "parent" : "") . '" itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
            <a href="' . get_category_link($cat_object) . '" itemprop="item"><span itemprop="name">' . $cat_object->name . '</span></a>
            <meta itemprop="position" content="CNT_COUNT" /></li>';
        }
    }else{
        $current_post_id = get_the_ID();
        $current_post_permalink = get_permalink($current_post_id);
        $page_url = rawurldecode($current_post_permalink);
        $link_current_page = str_replace(get_site_url() . '/', '', $page_url);
        $link_current_page = explode('/', $link_current_page);
      
        if(!empty($link_current_page)){
          if(!empty($web_config["content_is_arabic"])){
              $link_current_page = array_reverse($link_current_page);
          }
          for ($i = 0; $i < count($link_current_page) - 1; $i++) {
              $link_part = $link_current_page[$i];
              if(empty($link_part)){
                  continue;
              }
              $cat_object = get_category_by_slug($link_part);
              if (is_object($cat_object)) {
                if($cat_object->parent != 0){
                    $breadcrumb[] = '<li class="parent"  itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
                    <a href="' . get_category_link($cat_object->parent) . '" itemprop="item"><span itemprop="name">' . get_cat_name($cat_object->parent) . '</span></a>
                    <meta itemprop="position" content="CNT_COUNT" /></li>';
                }
                $cat_id = $cat_object->term_id;
                $breadcrumb[] = '<li class="' . (($cat_object->parent == 0) ? "parent" : "") . '" itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
                <a href="' . get_category_link($cat_id) . '" itemprop="item"><span itemprop="name">' . $cat_object->name . '</span></a>
                <meta itemprop="position" content="CNT_COUNT" /></li>';
              }
            }
        }
    }
        

  echo '<div id="breadcrumbs" class="breadcrumbs" ><ul class="breadcrumbs-list list-inline" >' . implode('<span class="separator">></span>', $breadcrumb) . '</ul></div>';
}