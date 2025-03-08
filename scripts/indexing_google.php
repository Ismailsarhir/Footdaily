<?php
/*
clear && php indexing_google.php --host=tawdife.env 
*/
require(dirname(__FILE__) . '/init_script.php');

// Replace with your actual service account email and private key
$client_email = 'indexing-google-677@projects-web-453111.iam.gserviceaccount.com';
$private_key = "-----BEGIN PRIVATE KEY-----\AIzaSyBMKZuGqcmzE_W69V4iQxgxuMjgjRpC_1c\n-----END PRIVATE KEY-----";

// Call the function to index posts
index_posts_to_google($client_email, $private_key);

function index_posts_to_google($client_email, $private_key) {
    $offset = 0;
    $limit = 50;
    $total = 0;

    do {
        $args = [
            'post_type'      => ['post', 'news', 'jobs'],
            'post_status'    => 'publish',
            'posts_per_page' => $limit,
            'offset'         => $offset,
            'fields'         => 'ids',
        ];

        $posts = get_posts($args);
        $count_posts = count($posts);

        if ($count_posts) {
            foreach ($posts as $post_id) {
                $permalink = get_permalink($post_id);
                if ($permalink) {
                    index_post_to_google($permalink, $client_email, $private_key);
                    $total++;
                }
            }
        }

        $offset += $limit;
    } while ($count_posts >= $limit);

    log_message('INFO', 'Found ' . $total . ' posts in WordPress.');
}

function index_post_to_google($post_url, $client_email, $private_key) {
    $google_indexing_api_url = 'https://indexing.googleapis.com/v3/urlNotifications:publish';

    // Get access token
    $token = get_google_access_token($client_email, $private_key);
    if (!$token) {
        error_log('Failed to get access token');
        return;
    }

    // Prepare request data
    $data = json_encode([
        'url'  => $post_url,
        'type' => 'URL_UPDATED' // Use 'URL_DELETED' to remove URL
    ]);

    // Send request to Google Indexing API
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $google_indexing_api_url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $token
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($http_code == 200) {
        log_message('INFO', 'Successfully indexed: ' . $post_url);
    } else {
        log_message('ERROR', 'Failed to index: ' . $post_url . ' | Response: ' . $response);
    }
}

function base64url_encode($data) {
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function get_google_access_token($client_email, $private_key) {
    $google_oauth_url = 'https://oauth2.googleapis.com/token';

    // Create JWT header and claims
    $jwt_header = base64url_encode(json_encode(['alg' => 'RS256', 'typ' => 'JWT']));

    $now = time();
    $exp = $now + 3600; // Token expires in 1 hour

    $jwt_claims = base64url_encode(json_encode([
        'iss' => $client_email,
        'scope' => 'https://www.googleapis.com/auth/indexing',
        'aud' => $google_oauth_url,
        'exp' => $exp,
        'iat' => $now
    ]));

    // Prepare the JWT signature
    $jwt_unsigned = "$jwt_header.$jwt_claims";
    openssl_sign($jwt_unsigned, $signature, $private_key, OPENSSL_ALGO_SHA256);
    $jwt_signature = base64url_encode($signature);
    $jwt_assertion = "$jwt_unsigned.$jwt_signature";

    // Request access token
    $post_data = http_build_query([
        'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
        'assertion' => $jwt_assertion
    ]);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $google_oauth_url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/x-www-form-urlencoded']);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    curl_close($ch);

    $result = json_decode($response, true);
    return $result['access_token'] ?? null;
}

function log_message($level, $message) {
    $timestamp = date('Y-m-d H:i:s');
    echo "[$timestamp] [$level] $message\n";
}