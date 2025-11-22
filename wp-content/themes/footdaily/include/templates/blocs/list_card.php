<?php
global $wp_query,$placeholders;

$articles = $wp_query->posts;

if(empty($articles)){
    return;
}

?>
<h2 class="default-title small">Articles</h2>
<div class="row">
    <?php
    $desktop_size = 'thumbnail_610_350';
    $mobile_size = 'thumbnail_460_260';
    $size = core_wp_is_mobile() ? $mobile_size : $desktop_size;

    foreach ($articles as $article):

        $article->permalink = get_permalink($article);

        $image_url = get_thumbnail_by_post($article, $size);
        $article->image_url = $image_url;

        $cats = get_the_category($article->ID);
        if(!empty($cats)){
            $article->category_name = $cats[0]->name;
            $article->category_link = get_category_link($cats[0]);
        }
    ?>
        <div class="col-xs-12 col-md-6">
            <a class="article-list" href="<?= $article->permalink; ?>" role="article">
                <div class="list-body">
                    <h3 class="list-title"><?= $article->post_title; ?></h3>
                </div>
                <figure class="list-media">
                    <img
                        src="<?= esc_url($image_url) ?>"
                        alt="<?= esc_attr($article->post_title); ?>"
                        loading="lazy"
                        decoding="async">
                    <?php if(!empty( $article->category_link) && !empty( $article->category_name)){ ?>
                        <span data-href="<?= $article->category_link ?>" class="tag"><?= $article->category_name; ?></span>
                    <?php } ?>
                </figure>
            </a>
        </div>
    <?php endforeach; ?>
</div>