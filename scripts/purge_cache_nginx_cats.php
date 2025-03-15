<?php
/*
clear && php purge_cache_nginx_cats.php --host=tawdife.env 
*/
require(dirname(__FILE__) . '/init_script.php');
$offset = 0;
$limit = 50;
$total = 0;
$args = [
    'number'         => $limit,
    'offset'         => $offset,
    'fields'         => 'ids',
];
do {
    $args["offset"] = $offset;

    $terms = get_terms($args);
    $count_terms = count($terms);

    if ($count_terms) {
        foreach ($terms as $term_id) {
            $term_link = get_term_link($term_id);
            if ($term_link) {
                $total++;
                purge_url($term_link);
                print("Done purge category has ID : $term_id \n");
            }
        }
    }

    $offset += $limit;
} while ($count_terms >= $limit);

print("Done purge $total Categories \n");