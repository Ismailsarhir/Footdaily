<?php

class Core_seo_adaptation
{
    protected $default_description = '';
    protected $site_name = '';
    protected $domain_name = '';
    protected $classification = [];
    protected $author = '';
    
    public $home_url = '';
    public $p404_url = '';
    public $license_url = '';
    public $current_category = null;
    public function __construct()
    {
        $this->home_url = home_url('/');
        $this->license_url = get_privacy_policy_url();
        
        ### title / desc
        add_filter('wp_title_rss', array($this, 'adapter_content_meta_title'));
        add_filter('wp_head', array($this, 'add_og_image_alt_tag'));
        add_filter('wpseo_metadesc', array($this, 'adapter_content_meta_description'));
        add_filter('wpseo_og_description', array($this, 'adapter_content_meta_description'));
        add_filter('wpseo_opengraph_desc', array($this, 'adapter_content_meta_description'));

        ### meta robots
        add_filter('wpseo_robots', array($this, 'custom_meta_robots_for_all_pages'));

        ### next and previous
        add_filter('wpseo_disable_adjacent_rel_links', '__return_false');
        add_filter('wpseo_next_rel_link', '__return_false');
        add_filter('wpseo_prev_rel_link', '__return_false');
        add_filter('wp_head', array($this, 'link_next_prev_for_all_pages'));

        ### add rol nofollow all links for articles
        add_filter('the_content_each_link', array($this, 'add_rol_nofollow_all_link_in_content'));
        add_filter('wp_nav_menu_items', array($this, 'add_rol_nofollow_all_link_to_menu_items'));


        ### canonical
        add_filter('wpseo_canonical',  array($this, 'custom_rewrite_page_canonical_url'), 11);
        add_filter('wpseo_opengraph_url',  array($this, 'custom_rewrite_page_canonical_url'));

        ### images
        add_filter('wpseo_opengraph_image',  array($this, 'custom_wpseo_image_url'), 11);
        add_filter('wpseo_twitter_image',  array($this, 'custom_yoast_twitter_image'));

        add_filter('wpseo_locale', array($this, 'custom_wpseo_locale'));
        add_filter('wpseo_opengraph_type', array($this, 'custom_wpseo_opengraph_type'));
        add_filter('wpseo_twitter_metatags', array($this, 'custom_wpseo_twitter_metatags'));

        ### preload
        add_action('wp_head', [$this, 'add_preload_thumbnail_single']);

        ### more metas
        add_action('wp_head', [$this, 'add_more_metas']);

        ### performance

        
        // reindex
        add_action('save_post', [$this, 'reindex_og_and_canonical_on_publish'], 10, 3);

        ### LD+JSON
        add_action('wp_footer',  [$this,'generate_breadcrumb_json_ld']);
        
        ### Football Schema (for footdaily project)
        add_action('init', [$this, 'disable_yoast_schema'], 1);
        add_action('wp_head', [$this, 'output_football_schema_markup'], 5);
        add_action('save_post', [$this, 'clear_schema_cache_on_save'], 10, 1);
        add_action('edit_post', [$this, 'clear_schema_cache_on_save'], 10, 1);
        add_action('updated_post_meta', [$this, 'clear_schema_cache_on_meta_update'], 10, 4);
        add_action('added_post_meta', [$this, 'clear_schema_cache_on_meta_update'], 10, 4);
        add_action('edited_term', [$this, 'clear_team_schema_cache_on_term_update'], 10, 2);
        add_action('created_term', [$this, 'clear_team_schema_cache_on_term_update'], 10, 2);
        add_action('updated_term_meta', [$this, 'clear_team_schema_cache_on_term_meta_update'], 10, 4);
        add_action('added_term_meta', [$this, 'clear_team_schema_cache_on_term_meta_update'], 10, 4);
        
        // Clear global schema cache when site settings change
        add_action('update_option_blogname', [$this, 'clear_global_schema_cache'], 10, 2);
        add_action('update_option_blogdescription', [$this, 'clear_global_schema_cache'], 10, 2);
        add_action('update_option_site_icon', [$this, 'clear_global_schema_cache'], 10, 2);
        add_action('customize_save_after', [$this, 'clear_global_schema_cache_on_customize_save']);
        
        // Redirect terms with _no_index meta to _to_term_id
        add_action('template_redirect', [$this, 'redirect_no_index_terms'], 1);
        
        // Exclude terms with _no_index meta from Yoast SEO sitemaps
        add_filter('wpseo_sitemap_entry', [$this, 'exclude_no_index_terms_from_sitemap'], 10, 3);
        
        # FEED
        add_filter( 'bloginfo_rss', [$this,'custom_feed_link' ],10,2);
    }

    function custom_feed_link($text,$type) {
        if($type == 'url'){
            $text = get_bloginfo('url') ;
        }elseif($type == 'language'){
            $text = "en";
        }
        return $text;
    }

    function add_rol_nofollow_all_link_to_menu_items($items){
        if(is_string($items)){
            $items = explode('</a>',$items);
            foreach($items as $key => $item){
                if(strpos($item,DOMAIN_NAME) === false && strpos($item,"href='/") !== false && strpos($item,'href="/') !== false  ){
                    $items[$key] = str_replace('<a',"<a target='_blank' ",$item);
                }
            }
            $items = implode('</a>',$items);
        }
        return $items;


    }


    function generate_breadcrumb_json_ld() {
        if (!is_single() && !is_page() && !is_category()) {
            return;
        }
        global $ldjson_breadcrumbs;
                
        if(!empty($ldjson_breadcrumbs)){
            $json_ld = array(
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => $ldjson_breadcrumbs
            );
            echo $this->convert_array_to_script_LD_JSON($json_ld);
        }

    }



    function generate_keywords_meta($post){
        $keywords = $this->get_keywords_for_article($post);
        
        if(!empty($keywords)){
            update_post_meta($post->ID, '_keywords_meta', $keywords);
        }
        return $keywords;
    }

    function add_more_metas(){
        echo '<meta http-equiv="content-language" content="en" />';
        
        echo "<meta content='blogger' name='generator'/>";
        echo "<meta content='text/html; charset=UTF-8' http-equiv='Content-Type'/>";
        echo "<meta content='{$this->home_url}' name='twitter:domain'/>";
        echo "<link href='{$this->license_url}' rel='license'/>";
        echo '<meta http-equiv="x-dns-prefetch-control" content="off" />';
        echo '<meta http-equiv="Cache-Control" content="max-age=31536000, must-revalidate" />';
        echo '<meta name="loading" content="lazy" />';
        echo "<meta name='copyright' content='© 2025 {$this->domain_name}' />";
        echo '<meta name="rating" content="safe for kids" />';
        echo '<link rel="dns-prefetch" href="//fonts.googleapis.com">';
        echo '<meta http-equiv="X-Frame-Options" content="DENY">';
        echo '<meta http-equiv="X-XSS-Protection" content="1; mode=block">';
        echo '<meta name="HandheldFriendly" content="true" />';
        echo '<meta name="mobile-web-app-capable" content="yes" />';
        echo '<meta name="apple-mobile-web-app-capable" content="yes" />';
        echo "<meta name='publisher' content='{$this->domain_name}' />";
        if(!empty($this->author)){
            echo "<meta name='author' content='{$this->author}' />";
        }
        // echo "<meta http-equiv='refresh' content='0; url={$this->p404_url}'>"; #TODO
        if(!empty($this->classification)){
            foreach($this->classification as $classification){
                if(empty($classification)){
                    continue;
                }
                $classification = implode(', ', $classification);
                echo "<meta name='classification' content='$classification' />";
            }
        }


        if(is_single()){
            global $post;
            if ($post->post_status == 'publish'){
                $keywords = $this->get_keywords_post($post);
                if(!empty($keywords)){
                   echo "<meta name='keywords' content='{$keywords}' />";
                }
            }
            echo "<meta content='article' property='og:type'/>";
            echo "<meta content='{$post->post_title}' name='twitter:title'/>";
            echo "<meta property='article:published_time' content='".get_the_date('c')."' />";
            echo "<meta property='article:modified_time' content='" . get_the_modified_date('c') . "' />";

        }elseif(is_category()  || is_tax()){
            $current_category = $this->get_current_category();
            if(!empty($current_category)){
                echo "<meta content='{$current_category->name}' name='twitter:title'/>";
            }
        }
    }

    function get_keywords_post($post){
        $keywords = get_post_meta($post->ID, '_keywords_meta', true);
        if(empty($keywords)){
            $keywords = $this->generate_keywords_meta($post);
        }
        return $keywords;

    }

    function get_keywords_for_article($post) {
        $keywords_string = '';
        $tags = get_the_tags($post);
        if (!empty($tags)) {
            $keywords = [];
            foreach ($tags as $tag) {
                $keywords[] = $tag->name;
            }
            $keywords_string = implode(', ', $keywords);
        }
        return $keywords_string;
    }

    
    function add_og_image_alt_tag(){
        $image_alt = $this->adapter_content_meta_title();
        echo '<meta property="og:image:alt" content="' . esc_attr($image_alt) . '" />' . "\n";

    }

    function add_preload_thumbnail_single()
    {
        if (is_single()) {
            global $post;
            if (has_post_thumbnail($post->ID)) {
                $size = core_wp_is_mobile() ? 'thumbnail_365_200' : 'full';
                $thumb_url = core_get_the_post_thumbnail_url($post->ID, $size);
                $thumb_extension = pathinfo($thumb_url, PATHINFO_EXTENSION); // Get the image extension
                if ($thumb_url) {
                    echo '<link rel="preload" as="image" href="' . esc_url($thumb_url) . '" type="image/' . esc_attr($thumb_extension) . '">';
                }
            }
        }
    }

    function reindex_og_and_canonical_on_publish($post_id, $post, $update)
    {
        // Check if it's a valid post and not an autosave or revision
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }

        // If the post is being updated, only proceed if it is published
        if ($update && get_post_status($post_id) !== 'publish') {
            return;
        }

        // Ensure Yoast SEO is installed and the required class is available
        if (class_exists('WPSEO_Frontend')) {
            // Get the post permalink
            $post_url = get_permalink($post_id);

            // Apply the filters for canonical and OpenGraph URLs
            // Force Yoast SEO to update these URLs
            add_filter('wpseo_canonical', function () use ($post_url) {
                return $post_url;
            });

            add_filter('wpseo_opengraph_url', function () use ($post_url) {
                return $post_url;
            });

            // Optional: Clear cache or update metadata if required
            // This ensures Yoast SEO recalculates any associated meta tags
            wpseo_replace_vars('', '', $post_id); // Clear and update Yoast metadata
        }
    }
    function custom_wpseo_locale($locale)
    {
        return 'en_US';
    }

    function custom_wpseo_opengraph_type($type)
    {
        if (is_wp_home()) {
            return 'blog';
        }elseif (is_search() || is_category() || is_tag() || is_archive() || is_single()) {
            return 'article';
        }

        return 'website';
    }

    function custom_wpseo_twitter_metatags($twitter_metatags)
    {
        $twitter_metatags['twitter:label1'] = 'Estimated Reading Time';
        $twitter_metatags['twitter:data1'] = '3 minutes';
        return $twitter_metatags;
    }

    public function get_current_category(){
        if($this->current_category !== null){
            return $this->current_category;
        }
        $this->current_category = get_queried_object();
        return $this->current_category;
    }

    function custom_yoast_twitter_image($twitter_image)
    {

        if (is_single()) {
            global $post;
            $post_thumb = core_get_the_post_thumbnail_url($post->ID);
            if (!empty($post_thumb)) {
                $twitter_image = $post_thumb;
            }
        } elseif (is_category()  || is_tax()) {
            $current_category = $this->get_current_category();
            if(!empty($current_category)){
                $cat_thumb_id = get_term_meta($current_category->term_id, 'thumbnail_id', true);
                $cat_thumb_url = wp_get_attachment_url($cat_thumb_id);
                if (!empty($cat_thumb_url)) {
                    $twitter_image = $cat_thumb_url;
                }
            }
        }

        return $twitter_image;
    }


    function custom_wpseo_image_url($image_url)
    {

        if (is_category()  || is_tax()) {
            $current_category = $this->get_current_category();
            if(!empty($current_category)){
                $cat_thumb_id = get_term_meta($current_category->term_id, 'thumbnail_id', true);
                $cat_thumb_url = wp_get_attachment_url($cat_thumb_id);
                if (!empty($cat_thumb_url)) {
                    $image_url = $cat_thumb_url;
                }
            }
        }

        return $image_url;
    }

    function custom_rewrite_page_canonical_url($canonical)
    {
        global $wp;
        $canonical = home_url($wp->request);
        $canonical = rtrim($canonical, '/');
        return $canonical;
    }

    function add_rol_nofollow_all_link_in_content($tag_a)
    {
        return seo_link($tag_a);
    }


    function adapter_content_meta_title($title = '')
    {
        $title = get_bloginfo('name');
        if(empty($title)){
            $title = $this->site_name;
        }
        if (is_category()  || is_tax()) {
            $current_category = $this->get_current_category();
            if ($current_category instanceof WP_Term) {
                $category_name = $current_category->name;
                if (!empty($category_name)) {
                    $title .= ' | ' . $category_name;
                }
            }
        } elseif (is_single()) {
            $current_post = get_post();
            $current_post_title = $current_post->post_title;
            if (!empty($current_post_title)) {
                $title .= ' | ' . $current_post_title;
            }
        } elseif (is_search()) {
            $search_query  = get_search_query();
            if (!empty($search_query)) {
                $title .= ' | ' . __('Search results for ' . $search_query, $this->site_name);
            }
        }
        return $title;
    }


    function adapter_content_meta_description($description)
    {
        if (empty($description)) {
            if (is_single()) {
                global $post;
                $desc = !empty($post->post_excerpt) ? $post->post_excerpt : $post->post_content;
                $desc = strip_tags($desc);
                $desc = strip_shortcodes($desc);
                $desc = substr($desc, 0, 230);
                $desc = str_replace('\n', '', $desc);
                $description = $desc;
            } elseif (is_category() || is_tax()) {
                $description = strip_tags(category_description());
            } elseif (is_wp_home()) {
                $description = $this->default_description;
            }
            if (empty($description)) {
                $description = get_bloginfo('description');
            }
            if (empty($description)) {
                $description = $this->default_description;
            }
        }
        return $description;
    }


    function custom_meta_robots_for_all_pages($robots)
    {
        $tag_to_add = [];
        $tag_to_remove = [];
        if (is_single() || is_wp_home() || is_page()) {
            $tag_to_add = ['index', 'follow'];
            $tag_to_remove = ['noindex', 'nofollow'];
        } elseif (is_category() || is_tax()) {
            $tag_to_add = ['index', 'follow'];
            $tag_to_remove = ['noindex', 'nofollow'];
            if(is_tax('competitions')){
                $competition = get_queried_object();
                if(!empty($competition->parent)){
                    $tag_to_add = ['noindex', 'nofollow'];
                    $tag_to_remove = ['index', 'follow'];
                }
            }elseif(is_tax('referees')){
                $tag_to_add = ['noindex', 'nofollow'];
                $tag_to_remove = ['index', 'follow'];
            }
        } elseif (is_search() || is_author() || is_404()) {
            $tag_to_add = ['noindex', 'nofollow'];
            $tag_to_remove = ['index', 'follow'];
        } else {
            $tag_to_add = ['noindex', 'nofollow'];
            $tag_to_remove = ['index', 'follow'];
        }
        $paged = get_query_var('paged');
        $paged = !empty($paged) && is_numeric($paged) ? $paged  : 1;
        if ($paged > 1) {
            $tag_to_add = ['noindex', 'nofollow'];
            $tag_to_remove = ['index', 'follow'];
        }

        $tag_list = explode(',', $robots);
        $tag_list = array_map(function ($item) {
            return trim($item);
        }, $tag_list);

        // add tag_to_add
        foreach ($tag_to_add as $tag) {
            if (!in_array($tag, $tag_list)) {
                array_push($tag_list, $tag);
            }
        }

        // remove tag_to_remove
        foreach ($tag_to_remove as $tag) {
            $pos = array_search($tag, $tag_list);
            if ($pos !== false) {
                unset($tag_list[$pos]);
            }
        }

        $robots = implode(', ', $tag_list);
        return $robots;
    }

    function link_next_prev_for_all_pages()
    {
        if (is_archive()) {
            global $wp_query;
            $current_cat = $wp_query->queried_object;
            if(empty($current_cat)){
                return;
            }
            $paged = get_query_var('paged');
            $paged = !empty($paged) && is_numeric($paged) ? $paged  : 1;
            if ($paged > 1) {
                $base_url = get_pagenum_link(1);
                // meta previous
                $link = $base_url . 'page/' . ((int)$paged - 1);
                echo '<link rel="prev"  href="' . $link . '" />';
            }
        }
    }


    function convert_array_to_script_LD_JSON($json_ld){
        // Output the JSON-LD
        return '<script type="application/ld+json">' . json_encode($json_ld, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . '</script>';
    }


    /**
     * Disable Yoast SEO Schema output (for footdaily project)
     */
    public function disable_yoast_schema() {
        // Disable Yoast's JSON-LD output entirely
        add_filter('wpseo_json_ld_output', '__return_false', 99);
        
        // Disable specific schema pieces
        add_filter('wpseo_schema_needs_article', '__return_false', 99);
        add_filter('wpseo_schema_needs_webpage', '__return_false', 99);
        add_filter('wpseo_schema_needs_organization', '__return_false', 99);
        add_filter('wpseo_schema_needs_website', '__return_false', 99);
        add_filter('wpseo_schema_needs_person', '__return_false', 99);
        add_filter('wpseo_schema_needs_breadcrumb', '__return_false', 99);
        add_filter('wpseo_schema_needs_main_image', '__return_false', 99);
        add_filter('wpseo_schema_needs_author', '__return_false', 99);
    }

    /**
     * Output Schema.org structured data for football website
     */
    public function output_football_schema_markup() {
        $schemas = array();
        
        // Organization Schema (cached in options)
        $schemas[] = $this->get_organization_schema_cached();
        
        // WebSite Schema with SearchAction (cached in options)
        $schemas[] = $this->get_website_schema_cached();
        
        // Context-specific schemas (with caching)
        if (is_single()) {
            global $post;
            
            if ($post->post_type === 'matche') {
                // SportsEvent Schema for matches (with cache)
                $match_schema = $this->get_sportsevent_schema_cached($post);
                if ($match_schema) {
                    $schemas[] = $match_schema;
                }
            } elseif ($post->post_type === 'post') {
                // Article Schema for blog posts (with cache)
                $article_schema = $this->get_article_schema_cached($post);
                if ($article_schema) {
                    $schemas[] = $article_schema;
                }
            }
        } elseif (is_tax('team')) {
            // SportsTeam Schema for team taxonomy pages (with cache)
            $team_schema = $this->get_sportsteam_schema_cached();
            if ($team_schema) {
                $schemas[] = $team_schema;
            }
        }
        
        // Output all schemas
        if (!empty($schemas)) {
            $schema_data = array(
                '@context' => 'https://schema.org',
                '@graph' => $schemas
            );
            
            echo '<script type="application/ld+json">' . "\n";
            echo wp_json_encode($schema_data, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            echo "\n" . '</script>' . "\n";
        }
    }

    /**
     * Get cached schema or generate and cache it
     */
    protected function get_cached_schema($post_id, $cache_key, $generator_function, $args = array()) {
        // Check cache
        $cached_schema = get_post_meta($post_id, $cache_key, true);
        
        // If cache exists and is valid, return it
        if (!empty($cached_schema) && is_array($cached_schema)) {
            // Check if cache version matches current post modified time
            $cache_version = get_post_meta($post_id, $cache_key . '_version', true);
            $current_version = get_post_modified_time('U', false, $post_id);
            
            if ($cache_version == $current_version) {
                return $cached_schema;
            }
        }
        
        // Generate new schema
        $schema = call_user_func_array(array($this, $generator_function), $args);
        
        // Cache the schema
        if (!empty($schema) && is_array($schema)) {
            update_post_meta($post_id, $cache_key, $schema);
            update_post_meta($post_id, $cache_key . '_version', get_post_modified_time('U', false, $post_id));
        }
        
        return $schema;
    }

    /**
     * Get cached schema for taxonomy (stored in term meta)
     */
    protected function get_cached_term_schema($term_id, $cache_key, $generator_function, $args = array()) {
        // Check cache
        $cached_schema = get_term_meta($term_id, $cache_key, true);
        
        // If cache exists and is valid, return it
        if (!empty($cached_schema) && is_array($cached_schema)) {
            // For terms, we use a simple timestamp check
            $cache_timestamp = get_term_meta($term_id, $cache_key . '_timestamp', true);
            // Cache valid for 24 hours
            if ($cache_timestamp && (time() - $cache_timestamp) < 86400) {
                return $cached_schema;
            }
        }
        
        // Generate new schema
        $schema = call_user_func_array(array($this, $generator_function), $args);
        
        // Cache the schema
        if (!empty($schema) && is_array($schema)) {
            update_term_meta($term_id, $cache_key, $schema);
            update_term_meta($term_id, $cache_key . '_timestamp', time());
        }
        
        return $schema;
    }

    /**
     * Get cached schema from WordPress options (for global schemas)
     */
    protected function get_cached_option_schema($option_key, $generator_function, $args = array()) {
        // Check cache
        $cached_schema = get_option($option_key, false);
        
        // If cache exists and is valid, return it
        if (!empty($cached_schema) && is_array($cached_schema)) {
            // Check cache version - compare with site settings that affect schema
            $cache_version = get_option($option_key . '_version', 0);
            $current_version = $this->get_site_schema_version();
            
            if ($cache_version == $current_version) {
                return $cached_schema;
            }
        }
        
        // Generate new schema
        $schema = call_user_func_array(array($this, $generator_function), $args);
        
        // Cache the schema
        if (!empty($schema) && is_array($schema)) {
            update_option($option_key, $schema);
            update_option($option_key . '_version', $this->get_site_schema_version());
        }
        
        return $schema;
    }

    /**
     * Get version hash for site settings that affect global schemas
     * This version changes when site name, description, logo, or URL changes
     */
    protected function get_site_schema_version() {
        $site_name = get_bloginfo('name');
        $site_url = home_url('/');
        $site_description = get_bloginfo('description');
        $custom_logo_id = get_theme_mod('custom_logo');
        $site_icon_id = get_option('site_icon');
        
        // Create a hash of all settings that affect global schemas
        $version_string = $site_name . $site_url . $site_description . $custom_logo_id . $site_icon_id;
        return md5($version_string);
    }

    /**
     * Clear global schema cache (Organization and WebSite) stored in options
     */
    public function clear_global_schema_cache($old_value = null, $value = null) {
        delete_option('_footdaily_organization_schema');
        delete_option('_footdaily_organization_schema_version');
        delete_option('_footdaily_website_schema');
        delete_option('_footdaily_website_schema_version');
    }

    /**
     * Clear global schema cache when customizer settings are saved
     */
    public function clear_global_schema_cache_on_customize_save() {
        $this->clear_global_schema_cache();
    }

    /**
     * Exclude terms with _no_index meta from Yoast SEO sitemaps
     * Also exclude child terms from competitions taxonomy (only include parents)
     */
    public function exclude_no_index_terms_from_sitemap($url, $type, $object) {
        // Only process term entries
        if ($type !== 'term' || !isset($object->term_id)) {
            return $url;
        }

        // For competitions taxonomy, exclude child terms (only include parent terms)
        if (isset($object->taxonomy) && $object->taxonomy === 'competitions') {
            // If term has a parent, it's a child term - exclude it
            if (!empty($object->parent) && $object->parent > 0) {
                // Return empty array to exclude from sitemap
                return array();
            }
        }

        // Check if this term has _no_index meta
        $no_index = get_term_meta($object->term_id, '_no_index', true);
        
        if (!empty($no_index)) {
            // Return empty array to exclude from sitemap
            return array();
        }

        return $url;
    }

    /**
     * Redirect terms with _no_index meta to _to_term_id (301 redirect)
     * Only works for taxonomy archive pages (competitions and team)
     */
    public function redirect_no_index_terms() {
        // Skip in admin
        if (is_admin()) {
            return;
        }

        // Only check taxonomy archive pages
        if (!is_tax('competitions')) {
            return;
        }

        $term = get_queried_object();
        
        if (!$term || !isset($term->term_id)) {
            return;
        }

        // For competitions taxonomy, handle child terms specially
        if(is_tax('competitions')){
            // If term has a parent (it's a child term)
            if(!empty($term->parent)){
                // First check if _to_term_id meta is explicitly set
                $to_term_id = get_term_meta($term->term_id, '_to_term_id', true);
                if(!empty($to_term_id)){
                    $to_term = get_term($to_term_id);
                    $taxonomy = isset($to_term->taxonomy) ? $to_term->taxonomy : 'competitions';
                    $redirect_url = get_term_link($to_term_id, $taxonomy);
                } else {
                    // If _to_term_id is not set, redirect to immediate parent (not grandparent)
                    $to_term_id = intval($term->parent);
                    $redirect_url = get_term_link($to_term_id, 'competitions');
                }
                
                // Perform redirect if URL is valid
                if (!empty($redirect_url) && !is_wp_error($redirect_url)) {
                    wp_redirect($redirect_url, 301);
                    exit;
                }
            }
        }
    }

    /**
     * Clear schema cache for a post
     */
    protected function clear_schema_cache($post_id) {
        delete_post_meta($post_id, '_footdaily_sportsevent_schema');
        delete_post_meta($post_id, '_footdaily_sportsevent_schema_version');
        delete_post_meta($post_id, '_footdaily_article_schema');
        delete_post_meta($post_id, '_footdaily_article_schema_version');
    }

    /**
     * Clear schema cache when post is updated
     */
    public function clear_schema_cache_on_save($post_id) {
        
        // Skip autosaves and revisions
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }
        if (wp_is_post_revision($post_id)) {
            return;
        }
        
        $this->clear_schema_cache($post_id);
    }

    /**
     * Clear schema cache when post meta is updated (for matches)
     */
    public function clear_schema_cache_on_meta_update($meta_id, $post_id, $meta_key, $meta_value) {
        // Clear cache when important match meta is updated
        $important_keys = array('utc_date', 'score_data', 'match_status', 'home_team', 'away_team');
        if (in_array($meta_key, $important_keys)) {
            $this->clear_schema_cache($post_id);
        }
    }

    /**
     * Clear team schema cache when team term is updated
     */
    public function clear_team_schema_cache_on_term_update($term_id, $taxonomy) {
        if ($taxonomy === 'team') {
            delete_term_meta($term_id, '_footdaily_sportsteam_schema');
            delete_term_meta($term_id, '_footdaily_sportsteam_schema_timestamp');
        }
    }

    /**
     * Clear team schema cache when team term meta is updated
     */
    public function clear_team_schema_cache_on_term_meta_update($meta_id, $term_id, $meta_key, $meta_value) {
        // Clear cache when important team meta is updated (coach, squad, etc.)
        $important_keys = array('coach', 'squad', 'thumbnail_id');
        if (in_array($meta_key, $important_keys)) {
            $term = get_term($term_id);
            if ($term && !is_wp_error($term) && $term->taxonomy === 'team') {
                delete_term_meta($term_id, '_footdaily_sportsteam_schema');
                delete_term_meta($term_id, '_footdaily_sportsteam_schema_timestamp');
            }
        }
    }

    /**
     * Get SportsEvent Schema with caching
     */
    protected function get_sportsevent_schema_cached($post) {
        return $this->get_cached_schema(
            $post->ID,
            '_footdaily_sportsevent_schema',
            'get_sportsevent_schema',
            array($post)
        );
    }

    /**
     * Get Article Schema with caching
     */
    protected function get_article_schema_cached($post) {
        return $this->get_cached_schema(
            $post->ID,
            '_footdaily_article_schema',
            'get_article_schema',
            array($post)
        );
    }

    /**
     * Get SportsTeam Schema with caching (for taxonomy pages)
     */
    protected function get_sportsteam_schema_cached() {
        if (!is_tax('team')) {
            return null;
        }
        
        $team = get_queried_object();
        if (!$team || is_wp_error($team)) {
            return null;
        }
        
        return $this->get_cached_term_schema(
            $team->term_id,
            '_footdaily_sportsteam_schema',
            'get_sportsteam_schema',
            array()
        );
    }

    /**
     * Get Organization Schema with caching (from options)
     */
    protected function get_organization_schema_cached() {
        return $this->get_cached_option_schema(
            '_footdaily_organization_schema',
            'get_organization_schema',
            array()
        );
    }

    /**
     * Get WebSite Schema with caching (from options)
     */
    protected function get_website_schema_cached() {
        return $this->get_cached_option_schema(
            '_footdaily_website_schema',
            'get_website_schema',
            array()
        );
    }

    /**
     * Get Organization Schema
     */
    protected function get_organization_schema() {
        $site_name = !empty($this->site_name) ? $this->site_name : get_bloginfo('name');
        $site_url = $this->home_url;
        $site_description = get_bloginfo('description');
        
        // Try to get logo from customizer or theme
        $logo_url = '';
        $custom_logo_id = get_theme_mod('custom_logo');
        if ($custom_logo_id) {
            $logo_url = wp_get_attachment_image_url($custom_logo_id, 'full');
        }
        
        // Fallback to site icon
        if (empty($logo_url)) {
            $site_icon_id = get_option('site_icon');
            if ($site_icon_id) {
                $logo_url = wp_get_attachment_image_url($site_icon_id, 'full');
            }
        }
        
        $organization = array(
            '@type' => 'Organization',
            '@id' => $site_url . '#organization',
            'name' => $site_name,
            'url' => $site_url,
        );
        
        if (!empty($site_description)) {
            $organization['description'] = $site_description;
        }
        
        if (!empty($logo_url)) {
            $organization['logo'] = array(
                '@type' => 'ImageObject',
                'url' => $logo_url,
            );
        }
        
        return $organization;
    }

    /**
     * Get WebSite Schema with SearchAction
     */
    protected function get_website_schema() {
        $site_name = !empty($this->site_name) ? $this->site_name : get_bloginfo('name');
        $site_url = $this->home_url;
        
        $website = array(
            '@type' => 'WebSite',
            '@id' => $site_url . '#website',
            'url' => $site_url,
            'name' => $site_name,
            'publisher' => array(
                '@id' => $site_url . '#organization'
            ),
            'potentialAction' => array(
                '@type' => 'SearchAction',
                'target' => array(
                    '@type' => 'EntryPoint',
                    'urlTemplate' => $site_url . '?s={search_term_string}'
                ),
                'query-input' => 'required name=search_term_string'
            )
        );
        
        return $website;
    }

    /**
     * Get SportsEvent Schema for a match
     */
    protected function get_sportsevent_schema($post) {
        if (!function_exists('get_single_match_data')) {
            return null;
        }
        
        $match_data = get_single_match_data($post);
        if (empty($match_data)) {
            return null;
        }
        
        $match_url = get_permalink($post->ID);
        $utc_date = !empty($match_data['utc_date']) ? $match_data['utc_date'] : '';
        
        // Parse UTC date - try multiple formats
        $start_date = '';
        $date_obj = null;
        if (!empty($utc_date)) {
            // Try ISO 8601 format with Z timezone
            $date_obj = DateTime::createFromFormat('Y-m-d\TH:i:s\Z', $utc_date);
            // Try ISO 8601 format with timezone offset
            if (!$date_obj) {
                $date_obj = DateTime::createFromFormat('Y-m-d\TH:i:sP', $utc_date);
            }
            // Try standard datetime format
            if (!$date_obj) {
                $date_obj = DateTime::createFromFormat('Y-m-d H:i:s', $utc_date);
            }
            // Try date only format
            if (!$date_obj) {
                $date_obj = DateTime::createFromFormat('Y-m-d', $utc_date);
            }
            // Try strtotime as last resort
            if (!$date_obj) {
                $timestamp = strtotime($utc_date);
                if ($timestamp !== false) {
                    $date_obj = new DateTime();
                    $date_obj->setTimestamp($timestamp);
                }
            }
            
            if ($date_obj) {
                $start_date = $date_obj->format('c'); // ISO 8601 format
            } elseif (!empty($utc_date)) {
                // If all parsing fails but we have a date string, try one more time with DateTime constructor
                try {
                    $date_obj = new DateTime($utc_date);
                    $start_date = $date_obj->format('c'); // ISO 8601 format
                } catch (Exception $e) {
                    // Last resort: use raw date (better than missing startDate)
                    $start_date = $utc_date;
                }
            }
        }
        
        // Get home and away teams
        $home_team_id = !empty($match_data['home_id']) ? intval($match_data['home_id']) : 0;
        $away_team_id = !empty($match_data['away_id']) ? intval($match_data['away_id']) : 0;
        
        if (!$home_team_id || !$away_team_id) {
            return null;
        }
        
        $home_team = get_term($home_team_id, 'team');
        $away_team = get_term($away_team_id, 'team');
        
        if (!$home_team || !$away_team || is_wp_error($home_team) || is_wp_error($away_team)) {
            return null;
        }
        
        // Build SportsEvent schema
        $sportsevent = array(
            '@type' => 'SportsEvent',
            '@id' => $match_url . '#sportsevent',
            'name' => get_the_title($post->ID),
            'url' => $match_url,
            'sport' => 'Football',
            'homeTeam' => $this->get_sportsteam_schema_item($home_team_id, $home_team),
            'awayTeam' => $this->get_sportsteam_schema_item($away_team_id, $away_team),
        );
        
        // startDate is REQUIRED for Events schema - always add it if we have date data
        if (!empty($start_date)) {
            $sportsevent['startDate'] = $start_date;
        } elseif (!empty($utc_date)) {
            // Fallback: use raw date string if parsing failed
            $sportsevent['startDate'] = $utc_date;
        }
        
        // Add competition/league
        if (!empty($match_data['league'])) {
            $sportsevent['league'] = array(
                '@type' => 'SportsLeague',
                'name' => $match_data['league'],
            );
            
            if (!empty($match_data['league_permalink'])) {
                $sportsevent['league']['url'] = $match_data['league_permalink'];
            }
        }
        
        // Add score if match is finished or live
        $match_status = !empty($match_data['status']) ? $match_data['status'] : '';
        if (in_array($match_status, array('FINISHED', 'LIVE'))) {
            $score = !empty($match_data['score']) ? $match_data['score'] : '';
            if (!empty($score)) {
                // Parse score (format: "2 - 1")
                $score_parts = explode(' - ', $score);
                if (count($score_parts) === 2) {
                    $sportsevent['homeScore'] = trim($score_parts[0]);
                    $sportsevent['awayScore'] = trim($score_parts[1]);
                }
            }
        }
        
        // Add event status
        if ($match_status === 'LIVE') {
            $sportsevent['eventStatus'] = 'https://schema.org/EventLive';
        } elseif ($match_status === 'FINISHED') {
            $sportsevent['eventStatus'] = 'https://schema.org/EventScheduled'; // EventScheduled means completed
        } elseif (in_array($match_status, array('TIMED', 'SCHEDULED'))) {
            $sportsevent['eventStatus'] = 'https://schema.org/EventScheduled';
        }
        
        // Add location (CRITICAL - Required for Events schema)
        // Use home team's venue or create a generic venue
        $venue_name = $home_team->name . ' Stadium';
        $sportsevent['location'] = array(
            '@type' => 'Place',
            'name' => $venue_name,
        );
        
        // Try to get venue data from home team meta if available
        $venue_address = get_term_meta($home_team_id, 'venue_address', true);
        $venue_city = get_term_meta($home_team_id, 'venue_city', true);
        $venue_country = get_term_meta($home_team_id, 'venue_country', true);
        
        if (!empty($venue_address) || !empty($venue_city) || !empty($venue_country)) {
            $address_parts = array();
            if (!empty($venue_address)) {
                $address_parts[] = $venue_address;
            }
            if (!empty($venue_city)) {
                $address_parts[] = $venue_city;
            }
            if (!empty($venue_country)) {
                $address_parts[] = $venue_country;
            }
            
            $sportsevent['location']['address'] = array(
                '@type' => 'PostalAddress',
                'streetAddress' => !empty($venue_address) ? $venue_address : '',
                'addressLocality' => !empty($venue_city) ? $venue_city : '',
                'addressCountry' => !empty($venue_country) ? $venue_country : '',
            );
        }
        
        // Add endDate (non-critical but recommended)
        if (!empty($start_date) && !empty($date_obj)) {
            // Football matches typically last ~2 hours (90 minutes + extra time + breaks)
            $end_date_obj = clone $date_obj;
            $end_date_obj->modify('+2 hours');
            $sportsevent['endDate'] = $end_date_obj->format('c');
        }
        
        // Add description (non-critical but recommended)
        $description = '';
        if (!empty($post->post_excerpt)) {
            $description = wp_strip_all_tags($post->post_excerpt);
        } elseif (!empty($post->post_content)) {
            $description = wp_trim_words(wp_strip_all_tags($post->post_content), 30);
        } else {
            // Generate description from match data
            $home_team_name = $home_team->name;
            $away_team_name = $away_team->name;
            $league_name = !empty($match_data['league']) ? $match_data['league'] : 'Football';
            $description = sprintf('%s vs %s - %s match', $home_team_name, $away_team_name, $league_name);
        }
        if (!empty($description)) {
            $sportsevent['description'] = $description;
        }
        
        // Add image (non-critical but recommended)
        $image_url = '';
        // Try featured image first
        if (has_post_thumbnail($post->ID)) {
            $image_id = get_post_thumbnail_id($post->ID);
            $image_url = wp_get_attachment_image_url($image_id, 'full');
        }
        // Fallback to home team logo
        if (empty($image_url) && !empty($match_data['home_logo'])) {
            $image_url = $match_data['home_logo'];
        }
        // Fallback to away team logo
        if (empty($image_url) && !empty($match_data['away_logo'])) {
            $image_url = $match_data['away_logo'];
        }
        if (!empty($image_url)) {
            $sportsevent['image'] = array(
                '@type' => 'ImageObject',
                'url' => $image_url,
            );
        }
        
        // Add performer (non-critical but recommended)
        // Teams can be performers in the context of a sports event
        $sportsevent['performer'] = array(
            array(
                '@type' => 'SportsTeam',
                'name' => $home_team->name,
            ),
            array(
                '@type' => 'SportsTeam',
                'name' => $away_team->name,
            ),
        );
        
        // Add offers (non-critical but recommended)
        // For a football match, we can offer free viewing (online coverage)
        $sportsevent['offers'] = array(
            '@type' => 'Offer',
            'url' => $match_url,
            'price' => '0',
            'priceCurrency' => 'USD',
            'availability' => 'https://schema.org/InStock',
            'validFrom' => !empty($start_date) ? $start_date : date('c'),
        );
        
        return $sportsevent;
    }

    /**
     * Get SportsTeam Schema item (simplified for SportsEvent)
     */
    protected function get_sportsteam_schema_item($team_id, $team_term) {
        $team_url = get_term_link($team_id, 'team');
        $team_logo = function_exists('get_thumbnail_by_term') ? get_thumbnail_by_term($team_id) : '';
        
        $team_schema = array(
            '@type' => 'SportsTeam',
            'name' => $team_term->name,
        );
        
        if (!is_wp_error($team_url)) {
            $team_schema['url'] = $team_url;
        }
        
        if (!empty($team_logo)) {
            $team_schema['logo'] = array(
                '@type' => 'ImageObject',
                'url' => $team_logo,
            );
        }
        
        return $team_schema;
    }

    /**
     * Get SportsTeam Schema for team taxonomy page
     */
    protected function get_sportsteam_schema() {
        if (!is_tax('team')) {
            return null;
        }
        
        $team = get_queried_object();
        if (!$team || is_wp_error($team)) {
            return null;
        }
        
        $team_id = $team->term_id;
        $team_url = get_term_link($team_id, 'team');
        $team_logo = function_exists('get_thumbnail_by_term') ? get_thumbnail_by_term($team_id) : '';
        
        $sportsteam = array(
            '@type' => 'SportsTeam',
            '@id' => (!is_wp_error($team_url) ? $team_url : $this->home_url) . '#sportsteam',
            'name' => $team->name,
            'sport' => 'Football',
        );
        
        if (!is_wp_error($team_url)) {
            $sportsteam['url'] = $team_url;
        }
        
        if (!empty($team_logo)) {
            $sportsteam['logo'] = array(
                '@type' => 'ImageObject',
                'url' => $team_logo,
            );
        }
        
        // Add coach if available
        if (function_exists('get_coach_data')) {
            $coach_data = get_coach_data($team_id);
            if (!empty($coach_data) && !empty($coach_data['name'])) {
                $sportsteam['coach'] = array(
                    '@type' => 'Person',
                    'name' => $coach_data['name'],
                );
                
                if (!empty($coach_data['first_name'])) {
                    $sportsteam['coach']['givenName'] = $coach_data['first_name'];
                }
                if (!empty($coach_data['last_name'])) {
                    $sportsteam['coach']['familyName'] = $coach_data['last_name'];
                }
                if (!empty($coach_data['nationality'])) {
                    $sportsteam['coach']['nationality'] = $coach_data['nationality'];
                }
            }
        }
        
        // Add squad/players if available
        if (function_exists('get_squad_data')) {
            $squad_data = get_squad_data($team_id);
            if (!empty($squad_data['squad'])) {
                $players = array();
                foreach ($squad_data['squad'] as $position => $position_players) {
                    foreach ($position_players as $player) {
                        if (!empty($player['name'])) {
                            $player_schema = array(
                                '@type' => 'Person',
                                'name' => $player['name'],
                            );
                            
                            if (!empty($player['position'])) {
                                $player_schema['jobTitle'] = $player['position'];
                            }
                            if (!empty($player['nationality'])) {
                                $player_schema['nationality'] = $player['nationality'];
                            }
                            if (!empty($player['shirt_number'])) {
                                $player_schema['identifier'] = array(
                                    '@type' => 'PropertyValue',
                                    'name' => 'Jersey Number',
                                    'value' => $player['shirt_number'],
                                );
                            }
                            
                            $players[] = $player_schema;
                        }
                    }
                }
                
                if (!empty($players)) {
                    $sportsteam['athlete'] = $players;
                }
            }
        }
        
        return $sportsteam;
    }

    /**
     * Get Article Schema for blog posts
     */
    protected function get_article_schema($post) {
        if (empty($post) || !isset($post->ID)) {
            return null;
        }
        
        $post_url = get_permalink($post->ID);
        $post_title = get_the_title($post->ID);
        $post_excerpt = get_the_excerpt($post->ID);
        $post_date = get_the_date('c', $post->ID);
        $modified_date = get_the_modified_date('c', $post->ID);
        
        // Get featured image
        $featured_image = '';
        if (has_post_thumbnail($post->ID)) {
            $featured_image = get_the_post_thumbnail_url($post->ID, 'full');
        }
        
        // Get author
        $author_id = get_the_author_meta('ID', $post->post_author);
        $author_name = get_the_author_meta('display_name', $post->post_author);
        $author_url = get_author_posts_url($post->post_author);
        
        // Get category
        $categories = get_the_category($post->ID);
        $category_name = !empty($categories) ? $categories[0]->name : '';
        
        $article = array(
            '@type' => 'Article',
            '@id' => $post_url . '#article',
            'headline' => $post_title,
            'url' => $post_url,
            'datePublished' => $post_date,
            'dateModified' => $modified_date,
            'author' => array(
                '@type' => 'Person',
                'name' => $author_name,
                'url' => $author_url,
            ),
            'publisher' => array(
                '@id' => $this->home_url . '#organization'
            ),
        );
        
        if (!empty($post_excerpt)) {
            $article['description'] = wp_strip_all_tags($post_excerpt);
        }
        
        if (!empty($featured_image)) {
            $article['image'] = array(
                '@type' => 'ImageObject',
                'url' => $featured_image,
            );
        }
        
        if (!empty($category_name)) {
            $article['articleSection'] = $category_name;
        }
        
        return $article;
    }
}