<?php
$article = $args['article'] ?? null;
?>

<a class="article-card card-link" href="<?= esc_url($article['link']) ?>" role="article">
    <div class="card-body">
        <h3 class="card-title"><?= esc_html($article['title']) ?></h3>
    </div>
    <figure class="card-media">
        <img 
            src="<?= esc_url($article['image']) ?>" 
            alt="<?= esc_attr($article['title']) ?>" 
            loading="lazy" 
            decoding="async">
        <span class="tag"><?= esc_html($article['tag']) ?></span>
    </figure>
</a>
