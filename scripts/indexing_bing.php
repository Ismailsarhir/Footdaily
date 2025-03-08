<?php
require (dirname(__FILE__) . '/init_script.php');
define('BING_INDEXNOW_ENDPOINT', 'https://www.bing.com/indexnow');
$api_key = 'e5a4fd3927344d80a06849808c27cdba';
$msvalidate = "F3BA4146571D5DDD6C45E276E22B2B6C";
get_posts_from_wordpress($api_key,$msvalidate);

// Configure logging
function log_message($level, $message) {
    $timestamp = date('Y-m-d H:i:s');
    echo "[$timestamp] [$level] $message\n";
}

// IndexNow configuration parameters

function get_posts_from_wordpress($api_key,$msvalidate) {
    $offset = 0;
    $limit = 50;
    $totla = 0;
    
    do{
        $args = [
            'post_type'      => ['post','news','jobs'],
            'post_status'    => 'publish',
            'posts_per_page' => $limit,
            'fields' => 'ids',
        ];

        $posts = get_posts($args);
        $count_posts = count($posts);
        if($count_posts){
            foreach ($posts as $post_id) {
                $permalink = get_permalink($post_id);
                if ($permalink) {
                    index_url($permalink,$api_key,$msvalidate);
                    $totla++;
                }
            }
        }
        $offset += $limit;
    } while ($count_posts >= $limit);

    log_message('INFO', 'Found ' . $totla . ' posts in WordPress.');
}

function index_url($permalink,$api_key,$msvalidate) {
    $permalink = "https://tawdife.net/%D8%AC%D9%85%D9%8A%D8%B9-%D8%A7%D9%84%D9%88%D8%B8%D8%A7%D8%A6%D9%81/%d8%aa%d9%88%d8%b8%d9%8a%d9%81-%d8%aa%d9%82%d9%86%d9%8a%d9%8a%d9%86-%d9%85%d9%86-%d8%a7%d9%84%d8%af%d8%b1%d8%ac%d8%a9-%d8%a7%d9%84%d8%ab%d8%a7%d9%84%d8%ab%d8%a9-%d8%a8%d8%a7%d9%84%d9%88%d9%83%d8%a7/";
    $params = [
        'url' => $permalink,
        'key' => $api_key,
    ];

    $query_string = http_build_query($params);
    $full_url = BING_INDEXNOW_ENDPOINT . '?' . $query_string;

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $full_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);

    $response = curl_exec($ch);
    var_dump($response);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($http_code == 200) {
        log_message('INFO', 'Successfully indexed URL: ' . $permalink);
    } else {
        log_message('ERROR', 'Failed to index URL: ' . $permalink . '. Response: ' . $http_code . ' - ' . $response);
    }
    die;
}