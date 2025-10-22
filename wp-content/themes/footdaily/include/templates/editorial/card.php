<?php
$article = $args['article'] ?? null;
if(!empty($article)){ ?>
    <a class="article-card card-link" href="<?= esc_url($article->permalink) ?>" role="article">
        <div class="card-body">
            <h3 class="card-title"><?= esc_html($article->post_title) ?></h3>
        </div>
        <figure class="card-media">
            <img 
                src="<?= esc_url($article->image_url) ?>" 
                alt="<?= esc_attr($article->post_title) ?>" 
                loading="lazy" 
                decoding="async">
            <span data-href=<?= esc_attr($article->category_link) ?> class="tag"><?= esc_html($article->category_name) ?></span>
        </figure>
    </a>
<?php } ?>