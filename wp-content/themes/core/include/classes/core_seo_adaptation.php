<?php

class Core_seo_adaptation
{
    protected $default_description = "";
    protected $site_name = "";
    protected $domain_name = "";
    protected $classification = [];
    protected $author = "";
    
    public $home_url = "";
    public $p404_url = "";
    public $license_url = "";
    public $current_category = null;
    public function __construct()
    {
        global $web_config;
        $this->home_url = home_url("/");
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
        add_filter("wpseo_disable_adjacent_rel_links", "__return_false");
        add_filter('wpseo_next_rel_link', '__return_false');
        add_filter('wpseo_prev_rel_link', '__return_false');
        add_filter('wp_head', array($this, 'link_next_prev_for_all_pages'));

        ### add rol nofollow all links for articles
        add_filter('the_content', array($this, 'add_rol_nofollow_all_link_in_content'));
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

        ### sitemap plugin 
        add_filter('xmlsf_news_post_types',[$this,'custom_news_sitemap_post_types']);
        if(!empty($web_config["content_is_arabic"])){
            add_filter('xmlsf_news_language', [$this, 'change_news_sitemap_language_to_AR']);
        }else{
            add_filter('xmlsf_news_language', [$this, 'change_news_sitemap_language_to_EN']);
        }

        ### more metas
        add_action('wp_head', [$this, 'add_more_metas']);

        ### performance

        
        // reindex
        add_action('save_post', [$this, 'reindex_og_and_canonical_on_publish'], 10, 3);

        ### LD+JSON
        add_filter('wpseo_json_ld_output', [$this,'remove_web_page_ldJson_for_jobs'], 10, 1);
        add_action('wp_head',  [$this,'add_custom_job_json_ld']);
        add_action('wp_head', [$this,'add_news_article_json_ld']);
        add_action('wp_footer',  [$this,'generate_breadcrumb_json_ld']);
        ### correct arabic permalinks   
        if(!empty($web_config["content_is_arabic"])){
            add_action( 'admin_init', [$this,'increase_post_name_column_length']);
        }     

    }

    function add_rol_nofollow_all_link_to_menu_items($items){
        if(is_string($items)){
            $items = explode("</a>",$items);
            foreach($items as $key => $item){
                if(strpos($item,DOMAIN_NAME) === false && strpos($item,"href='/") !== false && strpos($item,'href="/') !== false  ){
                    $items[$key] = str_replace("<a","<a target='_blank' ",$item);
                }
            }
            $items = implode("</a>",$items);
        }
        return $items;


    }

    function generate_news_json_ld($post){    
        global $web_config;
        $thumb_url = core_get_the_post_thumbnail_url($post->ID, 'full');
        $width = 800;
        $height = 600;
        if(!$thumb_url){
            if( !core_wp_is_mobile() ){
                $thumb_url =  TEMPLATE_DIRECTORY_URI . "/assets/images/placeholder.png";
                $width = 788;
                $height = 500;
            }else{
                $thumb_url =  TEMPLATE_DIRECTORY_URI . "/assets/images/placeholder_small.png";
                $width = 195;
                $height = 125;
            }
        
        }
        
        $news_article_json_ld = [
            "@context" => "https://schema.org",
            "@type" => "NewsArticle",
            "headline" => esc_html($post->post_title),
            "description" => esc_html(get_the_excerpt($post)),
            "author" => [
                "@type" => "Person",
                "name" =>  !empty($this->author) ? $this->author : "Sanaa",

            ],
            "publisher" => [
                "@type" => "Organization",
                "name" => esc_html($this->site_name),
                "logo" => [
                    "@type" => "ImageObject",
                    "url" => $web_config["logo_url"]
                ]
            ],
            "datePublished" => get_the_date('c', $post),
            "dateModified" => get_the_modified_date('c', $post),
            "mainEntityOfPage" => [
                "@type" => "WebPage",
                "@id" => esc_url(get_permalink($post))
            ],
            "image" => [
                "@type" => "ImageObject",
                "url" => $thumb_url,
                "width" => $width,
                "height" => $height
            ]
        ];
        $keywords_list = $this->generate_keywords_meta($post);
        if (!empty($keywords_list)) {
            $news_article_json_ld["keywords"] = esc_html($keywords_list);
        }
        return $news_article_json_ld;
    }

    function add_news_article_json_ld() {
        global $post;
        if (!is_singular("news") && !has_category("news",$post)) {
            return;
        }
        global $post;
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE || $post->post_status != "publish") return;


        $cache_key = "ld_json_news_post_id_".$post->ID;
        $ld_json = get_data_from_cache($cache_key, 'ld_json',TIME_SINGLE_DATA_STATIC , function() use ($post){
            return $this->generate_news_json_ld($post);
        });
        $ld_json = $this->convert_array_to_script_LD_JSON($ld_json);
        echo $ld_json;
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

    function increase_post_name_column_length() {
        
        if(get_option("correct_post_name_column_length")){
            return;
        }
        global $wpdb;
    
        // Check if the column already exists with the required length
        $column_length = $wpdb->get_row( "SHOW COLUMNS FROM {$wpdb->posts} LIKE 'post_name'" );
        
        if ( isset( $column_length->Type ) && strpos( $column_length->Type, 'varchar(500)' ) === false ) {
            // Alter the table to modify the column length
            $wpdb->query(
                "ALTER TABLE {$wpdb->posts} MODIFY post_name VARCHAR(500);"
            );
        }
        update_option("correct_post_name_column_length",1);
    }

    function remove_web_page_ldJson_for_jobs($return){
        if(is_singular("jobs")){
            $return = [];
        }
        return $return;
    }

    function generate_keywords_meta($post){
        $keywords = $this->get_keywords_for_article($post);
        
        if(!empty($keywords)){
            update_post_meta($post->ID, '_keywords_meta', $keywords);
        }
        return $keywords;
    }

    function add_more_metas(){
        global $web_config;
        if(!empty($web_config["content_is_arabic"])){
            echo '<meta http-equiv="content-language" content="ar" />';
        }else{
            echo '<meta http-equiv="content-language" content="en" />';
        }
        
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
                $classification = implode(", ", $classification);
                echo "<meta name='classification' content='$classification' />";
            }
        }


        if(is_single()){
            global $post;
            if ($post->post_status == "publish"){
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
        $keywords_string = "";
        $tags = get_the_tags($post);
        if (!empty($tags)) {
            $keywords = [];
            foreach ($tags as $tag) {
                $keywords[] = $tag->name;
            }
            $keywords_string = implode(", ", $keywords);
        }
        return $keywords_string;
    }

    function custom_news_sitemap_post_types($post_types) {
        global $post_types_supported;
        $post_types = $post_types_supported;
        return $post_types;
    }

    function change_news_sitemap_language_to_AR($language) {
        $language = 'ar';
        return $language;
    }

    function change_news_sitemap_language_to_EN(){
        $language = 'en';
        return $language;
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
                $thumb_url = core_get_the_post_thumbnail_url($post->ID, 'full');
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
        if(!empty($web_config["content_is_arabic"])){
            return 'ar_AR';
        }else{
            return 'en_US';
        }
    }

    function custom_wpseo_opengraph_type($type)
    {

        if (is_wp_home()) {
            return 'blog';
        }elseif (is_singular('jobs')) {
            return 'profile';
        }elseif (is_search() || is_category() || is_tag() || is_archive() || is_single()) {
            return 'article';
        }


        return 'website';
    }

    function custom_wpseo_twitter_metatags($twitter_metatags)
    {
        global $web_config;
        if(!empty($web_config["content_is_arabic"])){
            $twitter_metatags['twitter:label1'] = 'وقت القراءة المتوقع';
            $twitter_metatags['twitter:data1'] = '3 دقائق';
        }else{
            $twitter_metatags['twitter:label1'] = 'Estimated Reading Time';
            $twitter_metatags['twitter:data1'] = '3 minutes';
        }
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
        global $wp,$web_config;
        $canonical = home_url($wp->request);
        if(!empty($web_config["is_tawdife"])){
            $canonical = rtrim($canonical, "/");
            $canonical = $canonical."/";
    
            $canonical = urldecode($canonical);
            $canonical = rtrim($canonical,"/")."/";
        }else{
            $canonical = rtrim($canonical, "/");
        }
        return $canonical;
    }

    function add_rol_nofollow_all_link_in_content($content)
    {
        $pattern = '/<a.*?>.*?<\/a>/';
        preg_match_all($pattern, $content, $tags_a);
        if (!empty($tags_a[0])) {
            foreach ($tags_a[0] as $tag_a) {
                $new_tag_a = seo_link($tag_a);
                if ($new_tag_a != $tag_a) {
                    $content = str_replace($tag_a, $new_tag_a, $content);
                }
            }
        }
        return $content;
    }


    function adapter_content_meta_title($title = "")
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
                if(!empty($web_config["content_is_arabic"])){
                    $title .= ' | ' . __(' نتائج البحث عن ' . $search_query, $this->site_name);
                }else{
                    $title .= ' | ' . __('Search results for ' . $search_query, $this->site_name);
                }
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
                $desc = str_replace("\n", "", $desc);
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
            $paged = !empty(get_query_var('paged')) && is_numeric(get_query_var('paged')) ? get_query_var('paged')  : 1;
            if ($paged > 1) {
                $tag_to_add = ['index', 'nofollow'];
                $tag_to_remove = ['noindex', 'follow'];
            }
        } elseif (is_search() || is_author() || is_404()) {
            $tag_to_add = ['noindex', 'nofollow'];
            $tag_to_remove = ['index', 'follow'];
        } else {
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
            $max_page = !empty($wp_query->max_num_pages) ? $wp_query->max_num_pages : 1;
            if ($max_page > 1) {
                $paged = !empty(get_query_var('paged')) && is_numeric(get_query_var('paged')) ? get_query_var('paged')  : 1;
                $base_url = get_pagenum_link(1);
                // meta previous
                if ($paged >= 2) {
                    $link = $base_url . 'page/' . ((int)$paged - 1)."/";
                    echo '<link rel="prev"  href="' . $link . '" />';
                }
                // meta next
                if ($max_page >=  ((int)$paged + 1)) {
                    $link = $paged == 2 ? $base_url :  $base_url . 'page/' . ((int)$paged + 1)."/";
                    echo '<link rel="next"  href="' . $link . '" />';
                }
            }
        }
    }

    function generate_job_json_ld($post){
        global $object_jobs,$web_config;
        $cache_data = $object_jobs->get_job_post_data($post->ID);
        // Get post deails
        $post_id = $post->ID;
        $post_title = $post->post_title;
        $post_url = get_permalink($post);
        $post_date_published = get_the_date('c');
        $site_url = get_bloginfo('url');
        $is_telecommute_or_international  = !empty($web_config["is_tawdife"])  ? has_category(["الوظائف-عن-بُعد","وظائف-دولية"],$post) : has_category(["remote-jobs","international-jobs"],$post);
        // Get meta values
        $metas_key = ["estimated_salary","job_level","job_end_date","job_start_date","job_place_city","job_place_country"];
        foreach($metas_key as $meta_key){
            if(isset($cache_data[$meta_key])){
                $$meta_key = $cache_data[$meta_key];
            }else{
                $$meta_key = get_post_meta($post_id, $meta_key, true);
            }
            if($meta_key == "job_level"){
                $job_level_key = $$meta_key;
                $$meta_key = !empty($object_jobs->job_custom_fields["job_level"]["options"][$$meta_key]) ? $object_jobs->job_custom_fields["job_level"]["options"][$$meta_key] : false;
            }
        }

        // Build JSON-LD schema
        $json_ld = array(
            "@context" => "https://schema.org",
            "@type" => "JobPosting",
            "title" => $post_title,
            "url" => $post_url,
            "datePosted" => $post_date_published,
            "description" => $post->post_excerpt,
            "hiringOrganization" => array(
                "@type" => "Organization",
                "name" => $this->site_name,
                "sameAs" => $site_url,
            ),
            "mainEntityOfPage" => array(
                "@type" => "WebPage",
                "@id" => $post_url // Add mainEntityOfPage
            )
        );

        if($is_telecommute_or_international){
            $estimated_salary = empty($web_config["is_tawdife"]) ? 1200 : 12000;
            $json_ld["jobLocation"] = array(
                "@type" => "Place",
                "name" => "Remote"
            );
            $json_ld["jobLocationType"] = "TELECOMMUTE";
        }else{
            if(!empty($web_config["is_tawdife"])){
                $json_ld["jobLocation"] = array(
                    "@type" => "Place",
                    "address" => array(
                        "streetAddress" => "Avenue Mohammed V",
                        "addressRegion" => "Rabat-Salé-Kénitra",
                        "@type" => "PostalAddress",
                        "addressCountry" => "Morocco", // Set country to Morocco
                        "postalCode" => "10000",
                        "addressLocality" => "Rabat",
                    )
                );
            }elseif(!empty($job_place_country) || !empty($job_place_city)){
                $json_ld["jobLocation"] = array(
                    "@type" => "Place"
                );
                if(!empty($job_place_country)){
                    $json_ld["jobLocation"]["address"]["addressCountry"] = $job_place_country;
                }
                if(!empty($job_place_city)){
                    $json_ld["jobLocation"]["address"]["addressLocality"] = $job_place_city;
                }
            }

        }

        
        $json_ld["employmentType"] = "FULL_TIME";
        if (!empty($job_level)) {
            $json_ld["relevantOccupation"] = array(
                "@type" => "Occupation",
                "name" => $job_level,
            );
            if(!empty($web_config["is_tawdife"])){
                $json_ld["relevantOccupation"]["occupationLocation"] = array(
                    "@type" => "City",
                    "name" => "Morocco"
                );
            }elseif(!empty($job_place_city)){
                $json_ld["relevantOccupation"]["occupationLocation"] = array(
                    "@type" => "City",
                    "name" => $job_place_city
                );
            }
        }

        $job_level_key = !empty($job_level_key) ? $job_level_key : "DEFAULT";
        
            if(!empty($web_config["is_tawdife"])){
                $estimated_salary = !empty($estimated_salary) ? $estimated_salary : $object_jobs->get_estimated_salary($job_level_key);
                if(!empty($estimated_salary)){
                    $json_ld["estimatedSalary"] = array( // Add estimatedSalary directly under JobPosting
                        "@type" => "MonetaryAmount",
                        "currency" => "MAD", // Moroccan Dirham
                        "value" => array(
                            "@type" => "QuantitativeValue",
                            "value" => $estimated_salary, // Use estimatedSalary meta
                            "unitText" => "MONTH" // Adjust unit (YEAR, MONTH, HOUR, etc.)
                        )
                    );
                    $json_ld["baseSalary"] = array( // Add estimatedSalary directly under JobPosting
                        "@type" => "MonetaryAmount",
                        "currency" => "MAD", // Moroccan Dirham
                        "value" => array(
                            "@type" => "QuantitativeValue",
                            "value" => $estimated_salary - 1500, // Use estimatedSalary meta
                            "unitText" => "MONTH" // Adjust unit (YEAR, MONTH, HOUR, etc.)
                        )
                    );
                }
            }elseif(!empty($estimated_salary)){
                $json_ld["estimatedSalary"] = array( // Add estimatedSalary directly under JobPosting
                    "@type" => "MonetaryAmount",
                    "currency" => "USD", // US Dollar
                    "value" => array(
                        "@type" => "QuantitativeValue",
                        "value" => $estimated_salary, // Use estimatedSalary meta
                        "unitText" => "MONTH" // Adjust unit (YEAR, MONTH, HOUR, etc.)
                    )
                );
                $json_ld["baseSalary"] = array( // Add baseSalary directly under JobPosting
                    "@type" => "MonetaryAmount",
                    "currency" => "USD", // US Dollar
                    "value" => array(
                        "@type" => "QuantitativeValue",
                        "value" => $estimated_salary - 150, // Adjust base salary
                        "unitText" => "MONTH" // Adjust unit (YEAR, MONTH, HOUR, etc.)
                    )
                );
            }

        
        

        
        $json_ld["validThrough"] = !empty($job_end_date) ? $job_end_date : $post->post_date;
        
        if (!empty($job_start_date)) {
            $json_ld["jobStartDate"] = $job_start_date;
        }

        return $json_ld;

        // Output the JSON-LD
    }

    function convert_array_to_script_LD_JSON($json_ld){
        // Output the JSON-LD
        global $web_config;

        if(!empty($web_config["content_is_arabic"])){
            return '<script type="application/ld+json">' . json_encode($json_ld, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . '</script>';
        }
        return '<script type="application/ld+json">' . json_encode($json_ld, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . '</script>';
    }

    function add_custom_job_json_ld() {
        if (is_singular('jobs')) {
            global $post;
            if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE || $post->post_status != "publish") return;

            $cache_key = "ld_json_job_post_id_".$post->ID;
            $ld_json = get_data_from_cache($cache_key, 'ld_json',TIME_SINGLE_DATA_STATIC ,function() use($post){
                return $this->generate_job_json_ld($post);
            });
            $ld_json = $this->convert_array_to_script_LD_JSON($ld_json);
            echo $ld_json;
        }
    }
}