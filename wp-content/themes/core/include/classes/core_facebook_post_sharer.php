<?php
class Core_facebook_post_sharer
{
    public $accessToken;
    public $pageId;
    public $appId;
    public $appSecret;

    public function init()
    {
        add_filter("manage_edit-post_sortable_columns", [$this, 'make_columns_share_fb']);
        add_filter("manage_post_posts_columns",  [$this, 'make_columns_share_fb']);
        add_action("manage_post_posts_custom_column", [$this, 'populate_columns_share_fb'], 10, 2);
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
        if ($_POST["post_id"]) {
            $data = $this->sharePost($_POST["post_id"]);
            if ($data["status"] == 200) {
                wp_send_json($data);
            } else {
                wp_send_json_error($data);
            }
        }
    }

    function populate_columns_share_fb($column, $post_id)
    {
        if ($column === "share_fb") {
            $btn_share_text = "<input type='button' class='button' onclick='click_btn_share_fb($post_id)' value='Share FB'>";
            echo $btn_share_text;
        }
    }

    public function make_columns_share_fb($columns)
    {
        $columns["share_fb"] = "share FB";
        return $columns;
    }

    public function sharePost($postId)
    {
        if (empty($postId)) {
            return array("status" => 500, 'message' => "Invalid post id");
        }

        $facebook_post_id = get_post_meta($postId, "_facebook_post_id", true);
        if (!empty($facebook_post_id)) {
            return array("status" => 200, 'message' => "Post already published: Fb id $facebook_post_id");
        }

        $data = get_data_share_post($postId);
        if ($data["status"] != 200) {
            return ["status" => 500, 'message' => 'Invalid post'];
        }

        $postImage = get_the_post_thumbnail_url($postId, 'full');
        $postLink = $data["shorturl"];
        $message = $data["message"];

        $url = "https://graph.facebook.com/{$this->pageId}/feed";
        $params = [
            'message' => $message,
            'link' => $postLink,
            'access_token' => $this->accessToken
        ];

        if ($postImage) {
            $params['picture'] = $postImage;
        }

    
        $response = wp_remote_post($url, ['body' => $params]);

        if (is_wp_error($response)) {
            return array("status" => 500, 'message' => $response->get_error_message());
        }

        $body = json_decode(wp_remote_retrieve_body($response), true);
        var_dump($params);
        var_dump($body);
        if (!empty($body['id'])) {
            update_post_meta($postId, '_facebook_post_id', $body['id']);
            return array("status" => 200, 'message' => "Done, post published successfully: Fb id {$body['id']}");
        }

        return array("status" => 500, 'message' => "Error publishing post");
    }
}
