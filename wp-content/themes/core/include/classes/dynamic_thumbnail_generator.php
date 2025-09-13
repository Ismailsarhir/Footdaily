<?php
class Dynamic_thumbnail_generator {

    private $post_id;
    private $post;
    private $upload_dir;
    private $image_path;
    private $img;

    // Parameters
    private $path_logo;
    private $add_logo;
    private $color_text; // RGB array for text color
    private $add_text;
    private $add_background;
    private $font_size;
    private $color_background; // RGB array for background color
    private $dont_use_categoryThumbnails = false;
    
    public function __construct($post, $params = []) {
        global $current_screen;
        if(empty($current_screen) || $current_screen->base != 'post'){
            return;
        }
        if(is_int($post)){
            $post = get_post($post);
        }
        if(!is_object($post)){
            return;
        }else{
            global $post_types_supported;
            if(!in_array($post->post_type,$post_types_supported)){
                return;
            }
        }
        
        $this->post_id = $post->ID;
        $this->post = $post;
        $this->upload_dir = wp_upload_dir();

        // Set parameters
        $this->path_logo = $params['path_logo'] ?? get_stylesheet_directory() . '/assets/images/horizontal-logo-w.png';
        $this->add_logo = $params['add_logo'] ?? true;
        $this->color_text = $params['color_text'] ?? [255, 255, 255]; // Default white text
        $this->add_text = $params['add_text'] ?? true;
        $this->add_background = $params['add_background'] ?? true;
        $this->font_size = $params['font_size'] ?? 30;
        $this->color_background = $params['color_background'] ?? [12, 49, 72, 64]; // Default blue with opacity
        $this->dont_use_categoryThumbnails = $params['dont_use_categoryThumbnails'] ?? false;
    }

    public function generate() {
        if ($this->shouldSkipGeneration()) {
            return;
        }
        $thumb_ids = $image_from = '';
        if(has_post_thumbnail($this->post_id)){
            $thumb_ids = $this->getPostThumbnail();
            if (empty($thumb_ids)) {
                return;
            }
            $image_from = 'post';
        }elseif(!$this->dont_use_categoryThumbnails){
            $thumb_ids = $this->getCategoryThumbnails();
            if (empty($thumb_ids)) {
                return;
            }
            $image_from = 'cat';
        }

        if(!$this->loadImage($thumb_ids)){
            return;
        }

        if ($this->add_background) {
            $this->prepareBackground();
        }

        if ($this->add_logo) {
            $this->prepareLogo();
        }

        if ($this->add_text) {
            $this->prepareText();
        }

        $this->saveAndAttachImage();

        // Remove atttachent if geting from post
        if ($image_from === 'post') { #TODO , IF IMAGE USED ?
            wp_delete_attachment(reset($thumb_ids),true);
        }
    }

    private function shouldSkipGeneration() {
        if (empty($this->post_id) || empty($this->post) || defined('DOING_AUTOSAVE') && DOING_AUTOSAVE || wp_is_post_revision($this->post_id) || !in_array($this->post->post_status, ['publish','future'])) {
            return true;
        }

        $disable_auto_thumbnail = get_post_meta($this->post_id, 'disable_auto_thumbnail', true);
        if (!empty($disable_auto_thumbnail) && $disable_auto_thumbnail == 'on') {
            return true;
        }

        return false;
    }

    private function getPostThumbnail() {
        $thumb_id = get_post_thumbnail_id($this->post);
        if(empty($thumb_id)) {
            return [];
        }
        $image_modified = get_post_meta($thumb_id, 'logo_image_and_text_added', true);
        if (!empty($image_modified)) {
            return [];
        }
        return [$thumb_id];
    }

    private function getCategoryThumbnails() {
        $categories = get_the_category($this->post_id);
        if (empty($categories)) {
            return [];
        }

        $cat_thumb_ids = [];
        foreach ($categories as $category) {
            $cat_thumb_id = $this->getValidThumbnail($category, 'thumbnail_id', 'cat_image_valide');
            if ($cat_thumb_id) {
                $cat_thumb_ids[] = $cat_thumb_id;
            }

            $cat_thumb_id_2 = $this->getValidThumbnail($category, 'thumbnail_id_2', 'cat_image_2_valide');
            if ($cat_thumb_id_2) {
                $cat_thumb_ids[] = $cat_thumb_id_2;
            }
        }

        return $cat_thumb_ids;
    }

    private function getValidThumbnail($category, $thumbnail_meta, $validation_meta) {
        $cat_thumb_id = get_term_meta($category->term_id, $thumbnail_meta, true);
        if (!empty($cat_thumb_id)) {
            $cat_image_valide = get_term_meta($category->term_id, $validation_meta, true);
            if (!empty($cat_image_valide) && $cat_image_valide == 'yes') {
                return $cat_thumb_id;
            }
        }
        return false;
    }

    private function loadImage($thumb_ids) {

        if (empty($thumb_ids)) {
            return false;
        }

        $random_img = array_rand($thumb_ids);
        $thumb_id = $thumb_ids[$random_img];
        $thumb_url = wp_get_attachment_url($thumb_id);

        if (empty($thumb_url)) {
            return false;
        }

        // Check if the file exists on the server
        $thumb_path = parse_url( $thumb_url, PHP_URL_PATH );
        $full_path = ABSPATH . ltrim($thumb_path,'/'); 
        if ( !file_exists( $full_path ) ) {
            return false;
        }

        $this->image_path = str_replace($this->upload_dir['baseurl'], $this->upload_dir['basedir'], $thumb_url);

        if (!file_exists($this->image_path)) {
            return false;
        }

        $image_contents = file_get_contents($this->image_path);
    
        if ($image_contents === false) {
            return false;
        }

        $this->img = imagecreatefromstring($image_contents);
        if (!$this->img) {
            return false;
        }
        return true;
    }

    private function prepareBackground() {
        // Allocate background color
        $background_color = imagecolorallocatealpha(
            $this->img,
            $this->color_background[0], // Red
            $this->color_background[1], // Green
            $this->color_background[2], // Blue
            $this->color_background[3]  // Alpha (opacity)
        );
        imagefilledrectangle($this->img, 0, 0, imagesx($this->img), imagesy($this->img), $background_color);
    }

    private function prepareLogo() {
        if (file_exists($this->path_logo)) {
            $logo = imagecreatefrompng($this->path_logo);
            if ($logo) {
                $logo_width = imagesx($logo);
                $logo_height = imagesy($logo);
                $img_width = imagesx($this->img);
                $img_height = imagesy($this->img);
    
                // Logo size as percentage of image width (adjust as needed)
                $logo_size_percentage = 0.3; // 30% of image width
                
                // Calculate new logo dimensions (maintain aspect ratio)
                $new_logo_width = $img_width * $logo_size_percentage;
                $new_logo_height = ($logo_height / $logo_width) * $new_logo_width;
    
                // Create resized logo
                $resized_logo = imagecreatetruecolor((int)$new_logo_width, (int)$new_logo_height);
                imagealphablending($resized_logo, false);
                imagesavealpha($resized_logo, true);
                imagecopyresampled(
                    $resized_logo, $logo, 
                    0, 0, 0, 0, 
                    $new_logo_width, $new_logo_height, 
                    $logo_width, $logo_height
                );
    
                // Position logo:
                // - Horizontally centered (50% - half of logo width)
                // - 5% from top
                $logo_x = ($img_width - $new_logo_width) / 2;
                $logo_y = $img_height - $new_logo_height - ($img_height * 0.05);

                // Merge logo onto image
                imagecopy(
                    $this->img, $resized_logo, 
                    (int)$logo_x, (int)$logo_y, 
                    0, 0, 
                    $new_logo_width, $new_logo_height
                );
    
                // Free memory
                imagedestroy($logo);
                imagedestroy($resized_logo);
            }
        }
    }
    private function fix_spcail_caracters_in_title($title){
        $title = str_replace([''.'','“','”','-','"',"'",'/','\\'],'', $title);
        return $title;
    }

    private function prepareText() {
        global $web_config;
    
        $post_title = get_post_meta($this->post_id, 'short_title', true);
        $post_title = !empty($post_title) ? $post_title : get_the_title($this->post_id);
        $post_title = $this->fix_spcail_caracters_in_title($post_title);
        
        if(!empty($web_config['content_is_arabic'])){
            $font_path = get_stylesheet_directory() . '/assets/stylesheets/fonts/IBMPlexSansArabic-Bold.ttf';
            $is_rtl = true;
        }else{
            $font_path = PATH_TEMPLATE_CORE . '/assets/stylesheets/fonts/Roboto/Roboto_Condensed-Bold.ttf';
            $is_rtl = false;
        }
    
        if (file_exists($font_path)) {
            $angle = 0;
            $img_width = imagesx($this->img);
            $img_height = imagesy($this->img);
            
            // Dynamic positioning configuration (like CSS percentages)
            $position_from_bottom = 0.30; // 30% from bottom (equivalent to bottom: 30%)
            $vertical_padding = 0.05; // 5% padding from edges
            
            // Allocate text color
            $text_color = imagecolorallocate(
                $this->img,
                $this->color_text[0],
                $this->color_text[1],
                $this->color_text[2]
            );
    
            // Calculate maximum width (with horizontal padding)
            $horizontal_padding = 0.05; // 5% padding from sides
            $max_width = $img_width * (1 - (2 * $horizontal_padding));
    
            // Calculate font size
            $diagonal = sqrt(pow($img_width, 2) + pow($img_height, 2));
            $font_size = $diagonal * 0.03;
            $aspect_ratio = $img_width / $img_height;
            $font_size *= min(1, 1 / ($aspect_ratio * 0.5));
            $font_size = max(16, min(120, $font_size));
    
            // Split text into wrapped lines
            $lines = $this->wrapText($post_title, $font_path, $font_size, $max_width, $is_rtl);
            $line_height = $font_size * 1.8;
    
            // Calculate total text height
            $total_text_height = count($lines) * $line_height;
    
            // Calculate dynamic Y position
            // position_from_bottom is the percentage from the bottom (0.0 to 1.0)
            // vertical_padding is minimum space from edges (percentage)
            $min_y = $img_height * $vertical_padding;
            $max_y = $img_height * (1 - $vertical_padding) - $total_text_height;
            
            // Base Y position (from bottom)
            $base_y = $img_height * (1 - $position_from_bottom);
            
            // Ensure text stays within padded area
            $start_y = max($min_y, min($max_y, $base_y - ($total_text_height / 2)));
    
            // Loop through each line and render it
            foreach ($lines as $line) {
                $bbox = imagettfbbox($font_size, $angle, $font_path, $line);
                if ($bbox) {
                    $text_width = abs($bbox[2] - $bbox[0]);
                    $text_height = abs($bbox[7] - $bbox[1]);
    
                    // Center horizontally (with horizontal padding)
                    $x = ($img_width - $text_width) / 2;
    
                    // Add the text
                    imagettftext($this->img, (int)$font_size, (int)$angle, (int)$x, (int)$start_y, $text_color, $font_path, $line);
    
                    // Move Y position down for the next line
                    $start_y += $line_height;
                }
            }
        }
    }
    
    /**
     * Wrap text into multiple lines based on maximum width
     */
    private function wrapText($text, $font_path, $font_size, $max_width, $is_rtl = false) {
        $words = explode(' ', $text);
        $lines = [];
        $current_line = '';
        
        // For RTL languages, we need to process words in reverse order
        if ($is_rtl) {
            $words = array_reverse($words);
        }
        
        foreach ($words as $word) {
            // Test if adding the word exceeds the width
            $test_line = $current_line ? $current_line . ' ' . $word : $word;
            $bbox = imagettfbbox($font_size, 0, $font_path, $test_line);
            $test_width = abs($bbox[2] - $bbox[0]);
            
            if ($test_width <= $max_width) {
                $current_line = $test_line;
            } else {
                if ($current_line !== '') {
                    $lines[] = $current_line;
                }
                $current_line = $word;
            }
        }
        
        if ($current_line !== '') {
            $lines[] = $current_line;
        }
        
        // For RTL, we need to reverse the lines and the words in each line
        if ($is_rtl) {
            foreach ($lines as &$line) {
                $line_words = explode(' ', $line);
                $line_words = array_reverse($line_words);
                $line = implode(' ', $line_words);
            }
            $lines = array_reverse($lines);
        }
        
        return $lines;
    }

    private function saveAndAttachImage() {
        $new_filename = 'post-thumbnail-' . $this->post_id . '-' . wp_rand() . '.jpg';
        $new_filepath = trailingslashit($this->upload_dir['path']) . $new_filename;
        imagejpeg($this->img, $new_filepath, 90); // 90 is the JPEG quality.
        imagedestroy($this->img);

        $wp_filetype = wp_check_filetype($new_filename, null);
        $attachment = [
            'guid'           => trailingslashit($this->upload_dir['url']) . $new_filename,
            'post_mime_type' => $wp_filetype['type'],
            'post_title'     => sanitize_file_name($new_filename),
            'post_content'   => '',
            'post_status'    => 'inherit',
        ];

        $attach_id = wp_insert_attachment($attachment, $new_filepath, $this->post_id);
        if (is_wp_error($attach_id)) {
            return;
        }

        require_once(ABSPATH . 'wp-admin/includes/image.php');
        $attach_data = wp_generate_attachment_metadata($attach_id, $new_filepath);
        wp_update_attachment_metadata($attach_id, $attach_data);

        // Set the generated image as the featured image.
        set_post_thumbnail($this->post_id, $attach_id);

        // add meta to the attachment
        update_post_meta($attach_id, 'logo_image_and_text_added', 'yes');
    }
}