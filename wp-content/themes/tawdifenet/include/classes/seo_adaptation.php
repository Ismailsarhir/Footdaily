<?php

class Seo_adaptation
{
    private static $instance;

	public static function get_instance()
	{
		if (is_null(self::$instance)) {
			self::$instance = new self();
		}
		return self::$instance;
	}
    
    public function __construct()
    {   
        // title / desc
        add_filter('wp_title_rss', array($this, 'remove_date_from_wp_title_rss'));
        add_filter('wpseo_metadesc', array($this, 'adapter_content_meta_description'));
        add_filter('wpseo_og_description', array($this, 'adapter_content_meta_description'));
        add_filter('wpseo_opengraph_desc', array($this, 'adapter_content_meta_description'));

        // meta robots
        add_filter('wpseo_robots', array($this, 'custom_meta_robots_for_all_pages'));

        // next and previous
        add_filter("wpseo_disable_adjacent_rel_links", "__return_false");
        add_filter('wpseo_next_rel_link', '__return_false');
        add_filter('wpseo_prev_rel_link', '__return_false');
        add_filter('wp_head', array($this, 'link_next_prev_for_all_pages'));

        // add rol nofollow all links for articles
        add_filter('the_content', array($this, 'add_rol_nofollow_all_link_in_content'));


        // canonical
        add_filter( 'wpseo_canonical',  array($this,'custom_rewrite_page_canonical_url'), 11);
        add_filter( 'wpseo_opengraph_url',  array($this,'custom_rewrite_page_canonical_url'));
        add_filter('wpseo_canonical', array($this,'fix_wpseo_canonical_url'));

        // images
        add_filter( 'wpseo_opengraph_image',  array($this,'custom_wpseo_image_url'), 11);
        add_filter( 'wpseo_twitter_image',  array($this,'custom_yoast_twitter_image') );

        add_filter('wpseo_locale', array($this,'custom_wpseo_locale'));
        add_filter('wpseo_opengraph_type', array($this,'custom_wpseo_opengraph_type'));
        add_filter('wpseo_twitter_metatags', array($this,'custom_wpseo_twitter_metatags'));


        // job
        #TODO
      //  add_action('wp_head', 'custom_job_posting_schema');


    }

    function fix_wpseo_canonical_url($canonical) {
        return urldecode($canonical);
    }

    function custom_job_posting_schema() {
        if (is_singular('jobs')) {
            $job_title = get_the_title();
            $company_name = 'الحكومة المغربية';
            $job_location = 'المغرب';
            
            $schema = array(
                '@context' => 'https://schema.org',
                '@type' => 'JobPosting',
                'title' => $job_title,
                'hiringOrganization' => array(
                    '@type' => 'Organization',
                    'name' => $company_name,
                ),
                'jobLocation' => array(
                    '@type' => 'Place',
                    'address' => array(
                        '@type' => 'PostalAddress',
                        'addressLocality' => $job_location,
                    ),
                ),
            );
            echo '<script type="application/ld+json">' . json_encode($schema) . '</script>';
        }
    }
    
    function custom_wpseo_locale($locale) {
        return 'ar_AR';
    }
    
    function custom_wpseo_opengraph_type($type) {

        if (is_search() || is_category() || is_tag() || is_archive() || is_singular('post')) {
            return 'article';
        }
    
        if (is_singular('jobs')) {
            return 'profile';
        }
    
        return 'website';
    }
    
    function custom_wpseo_twitter_metatags($twitter_metatags) {
        if (isset($twitter_metatags['twitter:label1'])) {
            $twitter_metatags['twitter:label1'] = 'وقت القراءة المتوقع'; // Arabic for "Est. reading time"
        }
        return $twitter_metatags;
    }

    function custom_yoast_twitter_image( $twitter_image ) {
    
        if (is_single()) {
            global $post;
            $post_thumb = get_the_post_thumbnail_url(  $post->ID );
            if (!empty($post_thumb)) {
                $twitter_image = $post_thumb;
            }   
        }elseif (is_category()) {
            $current_category = get_queried_object();
            $cat_thumb_id = get_term_meta($current_category->term_id, 'thumbnail_id', true);
            $cat_thumb_url = wp_get_attachment_url($cat_thumb_id);
            if (!empty($cat_thumb_url)) {
                $twitter_image = $cat_thumb_url;
            }
        }
        
        return $twitter_image;
    }
    

    function custom_wpseo_image_url($image_url) {
    
        if (is_category()) {
            $current_category = get_queried_object();
            $cat_thumb_id = get_term_meta($current_category->term_id, 'thumbnail_id', true);
            $cat_thumb_url = wp_get_attachment_url($cat_thumb_id);
            if (!empty($cat_thumb_url)) {
                $image_url = $cat_thumb_url;
            }
        }

        return $image_url;
    }

    function custom_rewrite_page_canonical_url($canonical) {

        $page_name = get_query_var('page_name');    
        if(!empty($page_name)) {
            global $wp;
            $canonical = home_url($wp->request);
        }
    
        $page = get_query_var('paged');
        if (!empty($page) && $page > 1) {
            $canonical = rtrim($canonical,"/");
            $canonical .= '/page/'. $page."/";
        }
    
        return $canonical;
    }

    function add_rol_nofollow_all_link_in_content($content)
    {
        $pattern = '/<a.*?>.*?<\/a>/';
        preg_match_all($pattern, $content, $tags_a);
        if(!empty($tags_a[0])){
            foreach ($tags_a[0] as $tag_a) {
                $new_tag_a = seo_link($tag_a);
                if($new_tag_a != $tag_a){
                    $content = str_replace($tag_a, $new_tag_a, $content);
                }
            }
        }
        return $content;
    }


    function remove_date_from_wp_title_rss($title)
    {
        $title = bloginfo('name');
        if (is_category()) {
            $current_category = get_queried_object();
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
                $title .= ' | ' . __(' نتائج البحث عن ' . $search_query, 'tawdifenet');
            }
        }
        return $title;
    }


    function adapter_content_meta_description($description)
    {
        if (empty($description)) {
            $default_description = "توفر منصة توظيف نت أفضل الفرص في المغرب للباحثين عن عمل وللطلبة الراغبين في الالتحاق بالمدارس والمعاهد. اكتشف وظائف جديدة، وفرص تعليمية، وكل ما تحتاجه لتحقيق أهدافك المهنية والتعليمية في مكان واحد";
            if (is_single()) {
                global $post;
                $desc = !empty($post->post_excerpt) ? $post->post_excerpt : $post->post_content;
                $desc = strip_tags($desc);
                $desc = strip_shortcodes($desc);
                $desc = substr($desc, 0, 230);
                $desc = str_replace("\n", "", $desc);
                $description = $desc;
            } elseif (is_category()) {
                $description = strip_tags(category_description());
            }elseif(is_wp_home()){
               $description = $default_description;
            }
            if (empty($description)) {
                $description = get_bloginfo('description');
            }
            if (empty($description)) {
                $description = $default_description;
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
        } elseif (is_category()) {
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
        } else{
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
                    $link = $base_url . 'page/' . ((int)$paged - 1);
                    echo '<link rel="prev"  href="' . $link . '" />';
                }
                // meta next
                if ($max_page >=  ((int)$paged + 1)) {
                    $link = $paged == 2 ? $base_url :  $base_url . 'page/' . ((int)$paged + 1);
                    echo '<link rel="next"  href="' . $link . '" />';
                }
            }
        }
    }

}
