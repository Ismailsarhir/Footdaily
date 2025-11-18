<?php
/*
clear && php purge_cache_nginx_cats.php --host=tawdife.env 
*/
require(dirname(__FILE__) . '/init_script.php');

// Get all registered taxonomies
$taxonomies = ['competitions','team','category'];
$total = 0;
$limit = 50;

foreach ($taxonomies as $taxonomy) {
    $offset = 0;
    $taxonomy_total = 0;
    
    print("Processing taxonomy: $taxonomy\n");
    
    $args = [
        'taxonomy'       => $taxonomy,
        'number'         => $limit,
        'offset'         => $offset,
        'fields'         => 'ids',
        'hide_empty'     => false,
    ];
    if($taxonomy == 'competitions'){
        $args['parent'] = 0;
    }
    
    do {
        $args["offset"] = $offset;
        
        $terms = get_terms($args);
        $count_terms = count($terms);
        
        if ($count_terms) {
            foreach ($terms as $term_id) {
                $term_link = get_term_link($term_id);
                if ($term_link && !is_wp_error($term_link)) {
                    $total++;
                    $taxonomy_total++;
                    purge_url($term_link);
                    print("Done purge term ID: $term_id from taxonomy: $taxonomy\n");
                }
            }
        }
        
        $offset += $limit;
    } while ($count_terms >= $limit);
    
    print("Done purge $taxonomy_total terms from taxonomy: $taxonomy\n\n");
}

print("Done purge $total terms from all taxonomies\n");