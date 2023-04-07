<?php 

/* =========================================================
======================== Shortcodes ========================
========================================================= */
add_shortcode('read_also' , 'read_also_shortcode');
add_shortcode( 'register_link', 'register_link_shortcode' );
add_shortcode( 'concours_example', 'concours_example_shortcode' );

/* =========================================================
==================== Shortcodes callback ===================
========================================================= */

function read_also_shortcode($atts){
    $atts = shortcode_atts( array(
        'title' => 'اقرأ أيضا'
    ), $atts );
    
    global $post;
    $categories = get_the_category( $post->ID );
    
    if ( $categories ) {
        $category_ids = array();
        foreach( $categories as $category ) {
            $category_ids[] = $category->term_id;
        }
        
        $args = array(
            'post__not_in' => array( $post->ID ),
            'posts_per_page' => 1,
            'cat' => $category_ids
        );
        
        $related_posts = new WP_Query( $args );
        
        if ( $related_posts->have_posts() ) {
            $output = '<div class="read-also">';
            $output .= '<h2>' . esc_html( $atts['title'] ) . '</h2>';
            $output .= '<div class="row content" >';
            $output .= '<a href="' . get_permalink() . '">';
            while ( $related_posts->have_posts() ) {
                $related_posts->the_post();
               
                $output .= '<div class="post-thumbnail col-sm-3 col-md-3 col-lg-3" >';
                $thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'thumbnail_365_200', NULL);
                if (!empty($thumbnail_url)) {
                    $output .= '<img src="' . $thumbnail_url . '" alt="' . get_the_title() . '">';                    
                }
                $output .= "</div>";

                $output .= '<div class="post-title col-sm-9 col-md-9 col-lg-9" >';
                $output .= get_the_title();
                $output .= '</div>';
            }
            $output .= '</a></div></div>';
        }
        
        wp_reset_postdata();
        
        return $output;
    }    
}

function register_link_shortcode( $atts ) {
    $atts = shortcode_atts( array(
        'url' => '',
        'text' => 'رابط التسجيل',
        'target' => '_blank'
    ), $atts );

    if ( ! empty( $atts['url'] ) ) {
        return '<div class="register-button" ><a href="' . esc_url( $atts['url'] ) . '" target="' . esc_attr( $atts['target'] ) . '">' . esc_html( $atts['text'] ) . '</a></div>';
    } else {
        return '';
    }
}

function concours_example_shortcode($atts){
    global $post ;
    $output  = "";
    if(isset($atts["images"])){
        $header_title =  isset($atts["header_title"])? $atts["header_title"] : ""; 
        $images = explode(',', $atts["images"]);
        $output .= '<div class="concours-example">';
        $output .= '<h3 class="concours-example-header" >'.$header_title.'</h3>';
        $output .= '<div class="concours-example-body">';
        foreach ($images as $image_id) {
            $image_data = wp_get_attachment_image_src($image_id, 'full');
            if(!empty($image_data)){
                $image_url =  isset($image_data[0])? $image_data[0] : "";
                $image_width =  isset($image_data[1])? $image_data[1] : "";
                $image_height =  isset($image_data[2])? $image_data[2] : "";
                $post_title = isset($post->post_title) ? $post->post_title : "";
                $alt = $header_title . " | ". $post_title;
                $output .= 
                '<a href="'.$image_url.'" target="_blank" ><img class="alignnone size-full" src="'.$image_url.'" alt="'.$alt.'" width="'.$image_width.'" height="'.$image_height.'" /></a>';
            }
        }
        $output .= '</div></div>';
    }
    return $output;
}

