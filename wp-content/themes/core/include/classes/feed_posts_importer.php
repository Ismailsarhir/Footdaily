<?php

class RSSFeedImporter {
    private $feed_url;
    private $max_pages;
    private $category_id;
    private $author_id;
    private $from_feed;
    private $AI_prompt = true;
    private $get_thumbnail;
    private $ollama;
    
    public function __construct($feed_data) {
        $this->feed_url = $feed_data["feed_url"];
        $this->max_pages = $feed_data["max_pages"];
        $this->category_id = $feed_data["category_id"];
        $this->author_id = $feed_data["author_id"];
        $this->from_feed = $feed_data["from_feed"];
        $this->AI_prompt = $feed_data["AI_prompt"] ?? false;
        $this->get_thumbnail = $feed_data["get_thumbnail"] ?? false;
        if(!empty($this->AI_prompt)){
            $this->ollama = new OllamaRewriter($this->AI_prompt); // Use AI class
        }
    }

    public function import() {
        for ($page = 1; $page <= $this->max_pages; $page++) {
            $paged_feed_url = $this->feed_url . '?paged=' . $page;
            $rss = simplexml_load_file($paged_feed_url);

            if (!$rss) {
                error_log("Failed to fetch RSS feed: $paged_feed_url");
                continue;
            }

            foreach ($rss->channel->item as $item) {
                $this->import_article($item);
                die;
            }
        }
    }

    private function import_article($item) {
        $post_link = (string) $item->link;

        // Check if post already exists using feed_old_post_url
        $existing_post = get_posts([
            'meta_key'   => 'feed_old_post_url',
            'meta_value' => $post_link,
            'post_type'  => 'post',
            'post_status'=> 'any',
            'numberposts'=> 1
        ]);

        if (!empty($existing_post)) {
         //   return; // Skip if post exists
        }

        $post_title = (string) $item->title;
        $post_title = str_replace('"',"",$post_title);
        $post_title = str_replace("'","",$post_title);

        $post_description = (string) $item->description;
        $post_description = strip_tags($post_description,["p","h2","h3","h4","h5","h6"]);
        $post_description = str_replace("'",'"',$post_description);

        $post_content = (string) $item->children('content', true)->encoded;
        $post_content = strip_tags($post_content,["p","h2","h3","h4","h5","h6"]);
        $post_content = str_replace('"','"',$post_content);
       
        if(!empty($this->AI_prompt)){
            $post_content_IA = $this->ollama->rewrite_content($post_content);
            if($post_content_IA["success"]){
                $post_content = $post_content_IA["response"];
            }

            $post_title_IA = $this->ollama->rewrite_content($post_title);
            if($post_title_IA["success"]){
                $post_title = $post_title_IA["response"];
            }

            $post_description_IA = $this->ollama->rewrite_content($post_description);
            if($post_description_IA["success"]){
                $post_description = $post_description_IA["response"];
            }
            
        }

        // Create new post as draft
        $new_post = array(
            'post_excerpt'  => $post_description,
            'post_title'    => $post_title,
            'post_content'  => $post_content,
            'post_status'   => 'draft', // Insert as draft
            'post_author'   => $this->author_id,
            'post_category' => array($this->category_id) // Assign to given category
        );

        $post_id = wp_insert_post($new_post);

        if ($post_id && $this->get_thumbnail) {
            // Add meta fields
            update_post_meta($post_id, 'from_feed', $this->from_feed);
            update_post_meta($post_id, 'feed_old_post_url', $post_link);
            // Set featured image if available
            $image_url = '';
            if (isset($item->children('media', true)->content)) {
                $image_url = (string) $item->children('media', true)->content->attributes()->url;
            }
            if (!empty($image_url)) {
                $this->set_post_thumbnail_from_url($post_id, $image_url,$post_title);
            }
        }
        var_dump($post_id);
    }

    private function set_post_thumbnail_from_url($post_id, $image_url, $post_title) {

        if (empty($image_url)) {
            return false;
        }

        $upload_dir = wp_upload_dir();
        $filename = basename(parse_url($image_url, PHP_URL_PATH)); // Extract filename safely
        $file_path = $upload_dir['path'] . '/' . $filename;
        
        if (!file_exists($upload_dir['path'])) {
            wp_mkdir_p($upload_dir['path']);
        }
    
        $image_data = file_get_contents($image_url);
        if (!$image_data) {
            error_log("Failed to download image: $image_url");
            return false;
        }
    
        file_put_contents($file_path, $image_data);
    
        $wp_filetype = wp_check_filetype($filename, null);
        if (!$wp_filetype['type']) {
            error_log("Invalid image file type: $filename");
            return false;
        }
    
        $attachment = array(
            'post_mime_type' => $wp_filetype['type'],
            'post_title'     => sanitize_file_name($post_title),
            'post_content'   => '',
            'post_status'    => 'inherit'
        );
    
        $attach_id = wp_insert_attachment($attachment, $file_path, $post_id);
        if (!$attach_id) {
            error_log("Failed to insert attachment for: $filename");
            return false;
        }
    
        require_once(ABSPATH . 'wp-admin/includes/image.php');
        $attach_data = wp_generate_attachment_metadata($attach_id, $file_path);
        wp_update_attachment_metadata($attach_id, $attach_data);
    
        set_post_thumbnail($post_id, $attach_id);
    
        return true;
    }
}