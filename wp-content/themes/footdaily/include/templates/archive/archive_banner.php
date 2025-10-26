<?php
$term = get_queried_object();

if ($term && !is_wp_error($term)) {
    $term_id = $term->term_id;

    // Fetch your meta values
    $thumb_id = get_term_meta($term_id, 'thumbnail_id', true);
    $primary_color = get_term_meta($term_id, 'primary-color', true);
    $secondary_color = get_term_meta($term_id, 'secondary-color', true);
}
?>

<div class="archive-banner" 
    style="
        <?php if ($primary_color) echo '--primary-color:' . esc_attr($primary_color) . ';'; ?>
        <?php if ($secondary_color) echo '--secondary-color:' . esc_attr($secondary_color) . ';'; ?>
    ">
    <div class="archive-banner_content">
        <?php if ($thumb_id): 
            $thumb_url = wp_get_attachment_image_url($thumb_id, 'full');
        ?>
            <img src="<?php echo esc_url($thumb_url); ?>" alt="<?php echo esc_attr($term->name); ?>" class="archive-banner_image">
        <?php endif; ?>

        <h1 class="archive-banner_title"><?php echo esc_html($term->name); ?></h1>
    </div>
</div>
