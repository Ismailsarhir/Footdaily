<?php
$term = get_queried_object();

if ($term && !is_wp_error($term)) {
    $term_id = $term->term_id;

    // Fetch your meta values
    $thumb_url = get_thumbnail_by_term($term_id, 'full');

    if($term->taxonomy == 'competitions'){
        $primary_color = get_term_meta($term_id, 'primary-color', true);
        $secondary_color = get_term_meta($term_id, 'secondary-color', true);
    }else{
        $primary_color = get_term_meta($term_id, 'primary_color', true);
        $secondary_color = get_term_meta($term_id, 'secondary_color', true);
    }
}
?>

<div class="archive-banner" 
    style="
        <?php if ($primary_color) echo '--primary-color:' . esc_attr($primary_color) . ';'; ?>
        <?php if ($secondary_color) echo '--secondary-color:' . esc_attr($secondary_color) . ';'; ?>
    ">
    <div class="archive-banner_content">
        <?php if(!empty($thumb_url)): ?>
            <img src="<?php echo esc_url($thumb_url); ?>" alt="<?php echo esc_attr($term->name); ?>" class="archive-banner_image">
        <?php endif; ?>

        <h1 class="archive-banner_title"><?php echo esc_html($term->name); ?></h1>
    </div>
</div>
