<?php
/*
clear && php purge_cache_nginx_posts.php --host=tawdife.env 
*/
require(dirname(__FILE__) . '/init_script.php');

global $post_types_supported;
$offset = 0;
$limit = 50;
$total = 0;
$args = [
    'post_type'      => $post_types_supported,
    'post_status'    => 'publish',
    'posts_per_page' => $limit,
    'fields'         => 'ids',
];
do {
    $args["offset"] = $offset;
    $posts = get_posts($args);
    $count_posts = count($posts);

    if ($count_posts) {
        foreach ($posts as $post_id) {
            $permalink = get_permalink($post_id);
            if ($permalink) {
                $total++;
                purge_url($permalink);
                print("Done purge pust has ID : $post_id \n");
                sleep(0.5);
            }
        }
    }

    $offset += $limit;
} while ($count_posts >= $limit);

print("Done purge $total Posts \n");