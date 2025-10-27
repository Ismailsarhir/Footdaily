<?php
$articles = [
    [
        'permalink'     => 'https://example.com/article-1',
        'post_title'    => 'Les arbitres de la 10e journée de Ligue 1 McDonald\'s',
        'image_url'     => 'http://footdaily.env/wp-content/uploads/footdaily/2025/10/wp_dummy_content_generator_9888.jpg',
        'category_link' => 'https://example.com/category/travel',
        'category_name' => 'Travel'
    ],
    [
        'permalink'     => 'https://example.com/article-2',
        'post_title'    => 'Retrouvez votre rendez-vous Fantasy Ligue 1 avec le podcast Mon Petit Débrief qui revient sur la 9e journée de Ligue 1 McDonald\'s.',
        'image_url'     => 'http://footdaily.env/wp-content/uploads/footdaily/2025/10/wp_dummy_content_generator_9878.jpg',
        'category_link' => 'https://example.com/category/food',
        'category_name' => 'Food'
    ],
    [
        'permalink'     => 'https://example.com/article-3',
        'post_title'    => 'Rongier, Hateboer, Weah... Incollable sur les jokers ?',
        'image_url'     => 'http://footdaily.env/wp-content/uploads/footdaily/2025/10/wp_dummy_content_generator_9864.jpg',
        'category_link' => 'https://example.com/category/technology',
        'category_name' => 'Technology'
    ],
    [
        'permalink'     => 'https://example.com/article-1',
        'post_title'    => 'Les arbitres de la 10e journée de Ligue 1 McDonald\'s',
        'image_url'     => 'http://footdaily.env/wp-content/uploads/footdaily/2025/10/wp_dummy_content_generator_9888.jpg',
        'category_link' => 'https://example.com/category/travel',
        'category_name' => 'Travel'
    ],
];
?>
<h2 class="default-title small">Articles</h2>
<div class="row">
    <?php

    // Loop through articles to render cards
    foreach ($articles as $article):
        $permalink     = esc_url($article['permalink']);
        $title         = esc_html($article['post_title']);
        $image_url     = esc_url($article['image_url']);
        $category_link = esc_attr($article['category_link']);
        $category_name = esc_html($article['category_name']);
    ?>
        <div class="col-xs-12 col-md-6">
            <a class="article-list" href="<?= $permalink ?>" role="article">
                <div class="list-body">
                    <h3 class="list-title"><?= $title ?></h3>
                </div>
                <figure class="list-media">
                    <img
                        src="<?= $image_url ?>"
                        alt="<?= $title ?>"
                        loading="lazy"
                        decoding="async">
                    <span data-href="<?= $category_link ?>" class="tag"><?= $category_name ?></span>
                </figure>
            </a>
        </div>
    <?php endforeach; ?>
</div>