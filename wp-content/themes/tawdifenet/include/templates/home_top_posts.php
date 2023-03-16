<?php
    global $posts_exclude ;
    $posts_exclude = array();
    $args = array(
        'orderby'=> 'post_date', 
        'order' => 'DESC',
        'posts_per_page' => wp_is_mobile() ? 3 : 5 
    );
    $posts = get_posts($args);
    
    if(empty($posts)){
        return;
    }
    
    $home_last_posts = '<div class="home-last-posts row" dir="rtl">';
    $home_last_posts .= '<div class="last-posts-header col-lx-12"><span class="h-line right"></span>';
    $home_last_posts .= 'اخر الوضائف<span class="h-line left"></span></div>';
    $home_last_posts .=  '<div class="last-posts-body">';
    $index = 0;
    foreach ($posts as $post) {
        $posts_exclude[] = $post->ID;
        $post_item_class = $index > 2 ? 'col-lg-6':'col-lg-4';
        $home_last_posts .= '<div class="post-item col-sm-6 col-md-6 '.$post_item_class.'">';
        $home_last_posts .= '<a class="post-link" href="'.get_permalink($post).'" >';
        $home_last_posts .= '<div class="post-item-img">';
        $thumbnail_url  = get_the_post_thumbnail_url($post->ID , 'thumbnail_365_200');
        $home_last_posts .=  '<img src="'.$thumbnail_url.'" alt="'.$post->post_title.'" srcset=""></div>';
        $home_last_posts .= '<div class="post-item-title">'.$post->post_title.'</div>';
        $home_last_posts .= '<div class="post-item-shadow"></div></a></div>';
        $index++;
    }

    $home_last_posts .= '</div></div>';
    
    echo $home_last_posts;
?>

