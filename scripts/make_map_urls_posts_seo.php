<?php
/*
clear && php make_map_urls_posts_seo.php --host=tawdife.env 
*/
require(dirname(__FILE__) . '/init_script.php');

global $post_types_supported;
$offset = 0;
$limit = 50;
$total = 0;
$args = [
    'post_type'      => ["news"],
    'post_status'    => 'publish',
    'posts_per_page' => $limit,
    'fields'         => 'ids',
];
$path_file_redirects =  dirname(__FILE__) . "/temp/" . "redirects_posts.txt";
$nginx_map = 'map $uri $tawdife_redirection_url {' . "\n";
$nginx_map .= "default ''; \n";
$home_url = home_url();
do {
    $args["offset"] = $offset;
    $posts = get_posts($args);
    $count_posts = count($posts);

    if ($count_posts) {
        foreach ($posts as $post_id) {
            $permalink = get_permalink($post_id);
            if ($permalink) {
                $seo_old_path = get_post_meta($post_id,"_seo_old_path_",true);
                if(empty($seo_old_path)){
                    $seo_old_path = str_replace($home_url,"",$permalink);
                    update_post_meta($post_id,"_seo_old_path_",$seo_old_path);
                    $total++;
                }
                $nginx_map .= "$seo_old_path '" . $permalink . "'; \n";
            }
        }
    }

    $offset += $limit;
} while ($count_posts >= $limit);

$nginx_map .= '}';
$nginx_map = " \n --- " . date("Y-m-d h:i:sa") . " --- \n\n" . $nginx_map;
// write in file
$redirects_file = fopen($path_file_redirects, "a");
fwrite($redirects_file, $nginx_map);
fclose($redirects_file);

print("new metas : $total \n");