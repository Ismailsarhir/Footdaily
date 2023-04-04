<?php

class Seo_adaptation
{
    public function __construct()
    {   
        add_action('wpseo_do_sitemap_index', array($this, 'custom_sitemap_index' ));
        add_filter('wp_title_rss', array($this, 'remove_date_from_wp_title_rss'));
        add_filter('wpseo_metadesc', array($this, 'adapter_content_meta_description'));
        add_filter('wpseo_og_description', array($this, 'adapter_content_meta_description'));
        add_filter('wpseo_opengraph_desc', array($this, 'adapter_content_meta_description'));
    }

    function remove_date_from_wp_title_rss($title)
    {
        $title = bloginfo('name');
        if (is_category()) {
            $current_category = get_queried_object();
            if ($current_category instanceof WP_Term) {
                $category_name = $current_category->name;
                $title = bloginfo('name');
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
            }
            if (empty($description)) {
                $description = get_bloginfo('description');
            }
        }
        return $description;
    }

    function custom_sitemap_index() {
        require_once WPSEO_PATH . 'classes/sitemaps/class-sitemaps.php';
        $yoast_sitemaps = new WPSEO_Sitemaps();
        $sitemaps = $sitemap_index->get_sitemap_entries();

    // Do your modifications to $sitemaps here
    var_dump($sitemaps);die;
    // Update the sitemap index
    $sitemap_index->set_sitemap_entries($sitemaps);
    $sitemap_index->build();
    $sitemap_index->save();
    }

}
