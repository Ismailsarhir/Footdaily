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

    foreach ($articles as $article):

        $article->permalink = get_permalink($article);

        $image_size = 'post-thumbnail';
        $image_url = get_the_post_thumbnail_url($article,$image_size);
        $article->image_url = $image_url ? $image_url : $placeholders[$image_size];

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
                        src="<?= $image_url ?>"
                        alt="<?= $article->post_title; ?>"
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