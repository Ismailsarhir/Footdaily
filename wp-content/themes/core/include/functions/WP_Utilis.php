<?php



class WP_UTILIS {
    public static $core_wp_is_mobile = null;
    public static $thumbnail = [];

    public static function core_wp_is_mobile(){
        if(is_null(self::$core_wp_is_mobile)){
            self::$core_wp_is_mobile = wp_is_mobile();
            /*
            self::$core_wp_is_mobile = defined('MOBILE_MODE') && MOBILE_MODE;
            if(!$return){
                self::$core_wp_is_mobile = core_wp_is_tablet();
            }
            */
        }
        return self::$core_wp_is_mobile;
    }
    
    public static function core_get_the_post_thumbnail_url($post, $size){
        $post_id = is_object($post) ? $post->ID : $post;
        if(is_numeric($post_id) && !empty(self::$core_wp_is_mobile[$post_id][$size])){
            return self::$core_wp_is_mobile[$post_id][$size];
        }
        return get_the_post_thumbnail_url($post, $size);
    }
}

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
        return WP_UTILIS::core_wp_is_mobile();
    }
}

if (!function_exists('core_wp_is_tablet')) {
    function core_wp_is_tablet()
    {
        return defined('DEVICE_TYPE') && DEVICE_TYPE == 'Tablet';
    }
}


function mini_text($text, $max, $fin = ' ...')
{
    $text = trim($text);
    $text = str_replace('&nbsp;&raquo;', '"', $text);
    $text = str_replace('&laquo;&nbsp;', '"', $text);
    $text = html_entity_decode($text, ENT_QUOTES, 'utf-8');
    $text = trim($text);
    $return = '';
    if ($text != '') {
        $words = explode(' ', $text);
        foreach ($words as $word) {
            if (strlen($return . ' ' . $word) > $max) {
                return $return . $fin;
            }
            $return .= ' ' . $word;
        }
    }
    return $return;
}

function clear_text_for_mata($text)
{
    $text = strip_tags($text);
    $text = strip_shortcodes($text);
    $text = str_replace(array('"', "'", '<br>', '</br>', '\n'), '', $text);
    return $text;
}

/**
 * Purge given URL
 */
function purge_url($url)
{
    if (!IS_PROD) {
        return;
    }
    if (defined('PURGE_BY_CRON')) {
        $option_data = ['url' => $url];
        $option_suffix = md5(json_encode($option_data));
        update_option('purge_nginx_' . $option_suffix, $option_data, false);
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

    // purge cache object
    if(strpos($url,'/feed') === false && strpos($url,'.xml') === false){
        purge_objetc_cache_by_url($url);
    }
    
    return $purge_done;
}


function seo_link($tag_a, $force_blank = false)
{
    $check = false;
    $tag_a = preg_replace('/\s*(rel|target)\s*=\s*([\'"])[^\'"]*\2/', '', $tag_a);
    if (strpos($tag_a, DOMAIN_NAME) === false) {
        $tag_a = str_replace('<a', '<a rel="nofollow" target="_blank" ', $tag_a);
        $check = true;
    }
    if (!$check && $force_blank) {
        $tag_a = str_replace('<a', '<a target="_blank" ', $tag_a);
    }
    return $tag_a;
}

function get_related_posts_by_post_id($post)
{
    global $web_config;
    if(!empty($web_config['content_is_arabic'])){
        $bloc_title = 'مقالات مشابهة';
    }else{
        $bloc_title = 'Related articles';
    }
    $post_terms = $post->post_type == 'tutorial' ? wp_get_post_terms($post->ID, 'tutorial_category', ['fields' => 'all']) : wp_get_post_categories($post->ID, ['fields' => 'all']);
    $post_terms_ids = [];
    $post_parent_terms_ids = [];

    // term ids
    if (!empty($post_terms)) {
        foreach ($post_terms as $post_term) {
            $post_terms_ids[] = $post_term->term_id;
            if (!empty($post_term->parent)) {
                $post_parent_terms_ids[] = $post_term->parent;
            }
        }
    }

    $args = [
        'post_status'    => ['publish'],
        'posts_per_page' => core_wp_is_mobile() ? 4 : 6,
        'post__not_in'   => [$post->ID],
    ];

    // post type
    if ($post->post_type == 'jobs' || $post->post_type == 'post') {
        $args['post_type'] = ['jobs', 'post'];
    } else {
        $args['post_type'] = [$post->post_type];
    }

    // taxonomy
    if ($post->post_type == 'tutorial') {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'tutorial_category',
                'field'    => 'id',
                'terms'    => $post_terms_ids,
                'operator' => 'IN',
            )
        );
    } else {
        $args['category'] = $post_terms_ids;
    }


    $cache_key = 'related_posts_v1_by_post_id_'.md5(serialize($args));
    $posts = get_data_from_cache($cache_key, 'list_posts',TIME_CACHE_SINGLE_BLOCS , function() use($args){
        $posts = get_posts($args);
        return $posts;
    });

    if (empty($posts) && !empty($post_parent_terms_ids)) {
        if ($post->post_type == 'tutorial') {
            $args['tax_query'][0]['terms'] = $post_parent_terms_ids;
        } else {
            $args['category'] = $post_parent_terms_ids;
        }
        $cache_key = 'related_posts_v2_by_post_id_'.md5(serialize($args));
        $posts = get_data_from_cache($cache_key, 'list_posts',TIME_CACHE_SINGLE_BLOCS , function() use($args){
            $posts = get_posts($args);
            return $posts;
        });
    
    }

    if (empty($posts)) {
        if(!empty($web_config['content_is_arabic'])){
            $bloc_title = 'مقالات اخرى';
        }else{
            $bloc_title = 'Other Articles';
        }
        unset($args['category']);
        $cache_key = 'related_posts_v3_by_post_id_'.md5(serialize($args));
        $posts = get_data_from_cache($cache_key, 'list_posts',TIME_CACHE_SINGLE_BLOCS , function() use($args){
            $posts = get_posts($args);
            return $posts;
        });
    }

    return ['posts' => $posts, 'bloc_title' => $bloc_title];
}

function add_preload_thumbnail_single()
{
    if (is_single()) {
        global $post;
        if (has_post_thumbnail($post->ID)) {
            $thumb_url = core_get_the_post_thumbnail_url($post->ID, 'full');
            $thumb_extension = pathinfo($thumb_url, PATHINFO_EXTENSION); // Get the image extension
            if ($thumb_url) {
                echo '<link rel="preload" as="image" href="' . esc_url($thumb_url) . '" type="image/' . esc_attr($thumb_extension) . '">';
            }
        }
    }
}

function get_data_share_post($post_id, $force_no_shorturl = false)
{

    if (empty($post_id)) {
        return array('status' => 404, 'error' => 'post not found.');
    }

    $post = is_object($post_id) ? $post_id :  get_post($post_id);
    if (! $post) {
        return array('status' => 404, 'error' => 'post not found.');
    }

    global $web_config;

    $post_excerpt = $post->post_excerpt;
    if(!empty($web_config['content_is_arabic'])){
        $text_shorturl = $post->post_type == 'jobs' ? 'التفاصيل الكاملة وطريقة التقديم عبر الرابط' : 'التفاصيل الكاملة عبر الرابط';
    }else{
        $text_shorturl = $post->post_type == 'jobs' ? 'Full details and how to apply via the link' : 'Full details via the link';
    }
    $is_shorturl = false;
    $permalink = get_permalink($post_id);
    if (!$force_no_shorturl) {
        $shorturl = generate_shorturl($permalink, $post->post_title);
        if ($shorturl['status']) {
            $permalink = $shorturl['url'];
            $is_shorturl = true;
        }
    }

    $text = $post_excerpt . '\n' . $text_shorturl . ' : ' . $permalink . '\n';
    $text = apply_filters('filter_share_text', $text, $post_excerpt, $text_shorturl, $permalink);
    return  array('status' => 200, 'message' => $text, 'shorturl' => $permalink, 'is_shorturl' => $is_shorturl);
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
    return ['url' => $shorturl, 'status' => $done];
}


function get_breadcrumb($hp_text = 'الرئيسية')
{
    global $ldjson_breadcrumbs,$web_config;
    $breadcrumb = array();
    $breadcrumb_items = array();
    $home_url = home_url('/');
    if (!empty($home_url)) {
        $breadcrumb_items[] = array(
            $hp_text,
            $home_url
        );
    }
    $ctn_count = 1;
    $breadcrumb[] = '<li class="parent" itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
    <a href="' . $home_url . '" itemprop="item"><span itemprop="name">' . $hp_text . '</span></a>
    <meta itemprop="position" content="' . $ctn_count . '" /></li>';
    $ldjson_breadcrumbs[] = array(
        '@type' => 'ListItem',
        'position' => $ctn_count,
        'name' => $hp_text,
        'item' => $home_url
    );


    $cat_object = false;
    $is_category_link = false; // Flag to determine if category should have a link
    
    if (is_single() || is_page()) {
        global $post;
        
        // For post type "matche", use competitions taxonomy
        if ($post->post_type == 'matche') {
            $competitions = get_the_terms($post->ID, 'competitions');
            if (!empty($competitions) && !is_wp_error($competitions)) {
                foreach($competitions as $competition){
                    if($competition->parent == 0){
                        $cat_object = $competition;
                        $is_category_link = true;
                        break;
                    }
                }
                if(!$cat_object){
                    $cat_object = $competitions[0];
                    $is_category_link = false; // No link for taxonomy terms
                }
            }
        }elseif ($post->post_type == 'post') {
            $primary_category_id = get_post_meta($post->ID, '_yoast_wpseo_primary_category', true);
            $cat_object = !empty($primary_category_id) ? get_category($primary_category_id) : false;

            // If no primary category is set, fall back to the first category
            if (!$cat_object) {
                $categories = get_the_category($post->ID);
                if (!empty($categories)) {
                    $cat_object = $categories[0];
                }
            }
            
            // If category has a parent, use parent instead
            if ($cat_object && $cat_object->parent != 0) {
                $parent_category = get_category($cat_object->parent);
                if (!empty($parent_category) && !is_wp_error($parent_category)) {
                    $cat_object = $parent_category;
                }
            }
            
            $is_category_link = true; // Categories should have links
        }
    } elseif (is_tax() || is_category()) {
        global $wp_query;
        $cat_object = $wp_query->queried_object;
        $is_category_link = false; // No link for taxonomy terms
    } else {
        // For other post types (like tutorial)
        global $post;
        if (!empty($post)) {
            $post_id = $post->ID;
            if ($post->post_type == 'tutorial') {
                $tutorial_categories = get_the_terms($post, 'tutorial_category');
                if (!empty($tutorial_categories)) {
                    $cat_object = $tutorial_categories[0];
                    $is_category_link = false; // No link for taxonomy terms
                }
            } else {
                $primary_category_id = get_post_meta($post_id, '_yoast_wpseo_primary_category', true);
                $cat_object = !empty($primary_category_id) ? get_category($primary_category_id) : false;

                // If no primary category is set, fall back to the first category
                if (!$cat_object) {
                    $categories = get_the_category($post_id);
                    if (!empty($categories)) {
                        $cat_object = $categories[0];
                    }
                }
                $is_category_link = true; // Categories should have links
            }
        }
    }

    if (!empty($cat_object)) {
        // Determine taxonomy or category
        // WordPress categories don't have 'taxonomy' property, custom taxonomies do
        $taxonomy = isset($cat_object->taxonomy) ? $cat_object->taxonomy : 'category';
        $is_wp_category = ($taxonomy == 'category' || !isset($cat_object->taxonomy));
        
        // Handle current term
        $ctn_count++;
        $term_id = isset($cat_object->term_id) ? $cat_object->term_id : (isset($cat_object->cat_ID) ? $cat_object->cat_ID : 0);
        $term_url = $is_wp_category ? get_category_link($term_id) : get_term_link($cat_object, $taxonomy);
        if (!is_wp_error($term_url)) {
            // Use link for categories, text only for taxonomies
            if ($is_category_link) {
                $breadcrumb[] = '<li class="' . ((isset($cat_object->parent) && $cat_object->parent == 0) ? "parent" : "") . '" itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
                <a href="' . esc_url($term_url) . '" itemprop="item"><span itemprop="name">' . esc_html($cat_object->name) . '</span></a>
                <meta itemprop="position" content="' . $ctn_count . '" /></li>';
            } else {
                $breadcrumb[] = '<li class="' . ((isset($cat_object->parent) && $cat_object->parent == 0) ? "parent" : "") . '" itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
                <span itemprop="name">' . esc_html($cat_object->name) . '</span>
                <meta itemprop="position" content="' . $ctn_count . '" /></li>';
            }
            $ldjson_breadcrumbs[] = array(
                '@type' => 'ListItem',
                'position' => $ctn_count,
                'name' => $cat_object->name,
                'item' => $term_url
            );
        }
    }

    // Add article title (text only, no link) for singles and pages
    if (is_single() || is_page()) {
        global $post;
        $ctn_count++;
        $article_title = get_the_title($post->ID);
        $breadcrumb[] = '<li class="current" itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
        <span itemprop="name">' . esc_html($article_title) . '</span>
        <meta itemprop="position" content="' . $ctn_count . '" /></li>';
        $ldjson_breadcrumbs[] = array(
            '@type' => 'ListItem',
            'position' => $ctn_count,
            'name' => $article_title,
            'item' => get_permalink($post->ID)
        );
    }

    echo '<div id="breadcrumbs" class="breadcrumbs" ><ul class="breadcrumbs-list list-inline" >' . implode('<span class="separator">></span>', $breadcrumb) . '</ul></div>';
}

function arabic_pagination($text_prev_link = '',$text_next_link = '')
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

  $prev_link = get_previous_posts_link($text_prev_link);
  $next_link = get_next_posts_link($text_next_link);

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
  if(!empty($paginate_links)){
    $paginate_links = str_replace("<ul class='page-numbers'>", '<ul class="pagination">' . $prev_button, $paginate_links);
    $paginate_links = str_replace('<li>', '<li class="page-item">', $paginate_links);
    $paginate_links = str_replace("<span class='page-numbers current'>", '<li class="page-item active"><a class="page-link" href="#">', $paginate_links);
    $paginate_links = str_replace("<a class='page-numbers'", '<li class="page-item"><a class="page-link" href"', $paginate_links);
    $paginate_links = str_replace('</a>', '</a></li>', $paginate_links);
    $paginate_links = str_replace('</span>', '</a></li>', $paginate_links);
    $paginate_links = str_replace('</ul>', $next_button . '</ul>', $paginate_links);
  }


  echo $paginate_links;
}

function add_config_auto_thumbnail_to_post($type){
    $config_thumbnail = [
        'disable_auto_thumbnail' => array(
          'label' => 'Disable Auto thumbnail',
          'key' => 'disable_auto_thumbnail',
          'type' => 'select',
          'options' => [
              'off' => 'No',
              'on' =>  'Yes',
          ],
          'placeholder' => 'Disable thumbnail thumbnail',
      ),
      'short_title' => array(
          'label' => 'Short title',
          'key' => 'short_title',
          'type' => 'input_text',
          'placeholder' => 'Title',
      ),
    ];
    $auto_thumbnail = new Posts_custom_fields($config_thumbnail,$type,'Thumbnail');
    $auto_thumbnail->run();
  }

function core_get_the_post_thumbnail_url($post, $size = 'post-thumbnail'){
    return WP_UTILIS::core_get_the_post_thumbnail_url($post, $size );
}

  


function purge_objetc_cache_by_url( $url){
    $url_to_purge = add_query_arg(['disable_cache' => rand(), 'newcdn' => rand()] , $url ) ;
    wp_remote_get($url_to_purge, array(
        'user-agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.82 Safari/537.36'
    ));
    wp_remote_get($url_to_purge, array(
        'user-agent' => 'Mozilla/5.0 (Linux; Android 6.0.1; Moto G (4)) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.82 Mobile Safari/537.36'
    ));
}


function get_the_post_thumbnail_core( $post = null, $size = 'post-thumbnail', $attr = '' ) {
    if(is_single()){
        global $post;
        if(!empty($post) && $post->ID == get_the_ID()){
            $size = core_wp_is_mobile() ? 'thumbnail_365_200' : 'full';
            if(is_array($attr)){
                $attr['loading'] = false;
            }else{
                $attr = ['loading' => false];
            }
        }
    }
    return get_the_post_thumbnail($post,$size,$attr);
}


function log_with_time($message) {
    $time = date('Y-m-d H:i:s');
    print("[$time] $message\n");
}