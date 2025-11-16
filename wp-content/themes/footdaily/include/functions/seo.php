<?php


// add_action('init', 'exclude_taxonomies_from_yoast_indexing');

function exclude_taxonomies_from_yoast_indexing() {
    $excluded_taxonomies = array('referees', 'competitions', 'team');
    
    foreach ($excluded_taxonomies as $taxonomy) {
        // Exclude from sitemap
        add_filter('wpseo_sitemap_exclude_taxonomy', function($excluded, $tax) use ($taxonomy) {
            if ($tax === $taxonomy) {
                return true;
            }
            return $excluded;
        }, 10, 2);
        
        // Set noindex for Yoast
        add_filter('wpseo_robots', function($robots) use ($taxonomy) {
            if (is_tax($taxonomy)) {
                return 'noindex, nofollow';
            }
            return $robots;
        }, 10, 1);
    }
}

