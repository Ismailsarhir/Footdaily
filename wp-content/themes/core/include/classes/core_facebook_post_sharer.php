<?php
class Core_facebook_post_sharer
{
    public $accessToken;
    public $pageId;
    public $appId;
    public $appSecret;

    public function init()
    {
        add_filter('manage_edit-post_sortable_columns', [$this, 'make_columns_share_fb']);
        add_filter('manage_post_posts_columns',  [$this, 'make_columns_share_fb']);
        add_action('manage_post_posts_custom_column', [$this, 'populate_columns_share_fb'], 10, 2);
        add_action('wp_ajax_share_post_to_fb', [$this, 'ajax_share_post_to_fb']);
        add_action('admin_enqueue_scripts', [$this,'enqueue_script_btn_share_post_to_fb']);
    }

    function enqueue_script_btn_share_post_to_fb()
    {
        $screen = get_current_screen();
        if (!empty($screen->base) && $screen->base == 'edit') {
            wp_enqueue_script('core_bo_share_fb', PATH_URI_TEMPLATE_CORE . '/assets/javascripts/admin/bo_share_fb.js', array('jquery'), CACHE_VERSION_CDN, true);
        }
    }

    function ajax_share_post_to_fb()
    {
        if ($_POST['post_id']) {
            $data = $this->sharePost($_POST['post_id']);
            if ($data['status'] == 200) {
                wp_send_json($data);
            } else {
                wp_send_json_error($data);
            }
        }
    }

    function populate_columns_share_fb($column, $post_id)
    {
        if ($column === 'share_fb') {
            $btn_share_text = "<input type='button' class='button' onclick='click_btn_share_fb($post_id)' value='Share FB'>";
            echo $btn_share_text;
        }
    }

    public function make_columns_share_fb($columns)
    {
        $columns['share_fb'] = 'share FB';
        return $columns;
    }

    function getAppAccessToken() {
        $appId = $this->appId;
        $appSecret = $this->appSecret;
        $url = "https://graph.facebook.com/v12.0/oauth/access_token?client_id=$appId&client_secret=$appSecret&grant_type=client_credentials";
        
        $response = file_get_contents($url);
        
        $data = json_decode($response, true);

        if(isset($data['access_token'])) {
            return $data['access_token'];
        } 
        return false;
    }


    
    function getFacebookPageAccessToken() {
        $pageId = $this->pageId;
        $accessToken = $this->accessToken;
        $url = "https://graph.facebook.com/v22.0/{$pageId}?fields=access_token&access_token=$accessToken";
    
        $response = file_get_contents($url);
        $data = json_decode($response, true);
    
        if(isset($data['access_token'])) {
            return $data['access_token'];
        } 
        return false;
    }
    
    function getUserPages($userId, $userAccessToken) {
        $url = "https://graph.facebook.com/v22.0/{$userId}/accounts?access_token={$userAccessToken}";
    
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Disable SSL verification (optional)
        curl_setopt($ch, CURLOPT_HTTPGET, true); // Explicitly set GET request
    
        $response = curl_exec($ch);
    
        if (curl_errno($ch)) {
            echo 'cURL Error: ' . curl_error($ch);
        }
    
        curl_close($ch);
    
        return json_decode($response, true);
    }
    

    public function sharePost($postId)
    {
        $post = get_post($postId);
        if (empty($post)) {
            return array('status' => 500, 'message' => 'Invalid post id');
        }

        $facebook_post_id = get_post_meta($postId, '_facebook_post_id', true);
        if (!empty($facebook_post_id)) {
            return array('status' => 200, 'message' => "Post already published: Fb id $facebook_post_id");
        }

        $postLink =  get_permalink($postId);
        $message = $post->post_excerpt;
        
        $app_token = $this->getAppAccessToken();
        $data = $this->getUserPages(1883893665749753,$app_token);
        var_dump($data);
        die;
   //     $access_token = $this->getFacebookPageAccessToken();

        $url = "https://graph.facebook.com/{$this->pageId}/feed";
        $params = [
            'message' => $message,
            'link' => $postLink,
            'access_token' => $access_token,
        ];


        $response = wp_remote_post($url, ['body' => $params]);

        if (is_wp_error($response)) {
            return array('status' => 500, 'message' => $response->get_error_message());
        }

        $body = json_decode(wp_remote_retrieve_body($response), true);
        var_dump($params);
        var_dump($body);
        if (!empty($body['id'])) {
            update_post_meta($postId, '_facebook_post_id', $body['id']);
            return array('status' => 200, 'message' => "Done, post published successfully: Fb id {$body['id']}");
        }

        return array('status' => 500, 'message' => 'Error publishing post');
    }
}
