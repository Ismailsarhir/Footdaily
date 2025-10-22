<?php
global $wp_query,$placeholders;

$articles = $wp_query->posts;

if(!empty($articles)){     
    ?> 
    <div class="row">
        <?php foreach ($articles as $article): 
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
                <?php get_template_part('include/templates/editorial/card', null, ['article' => $article]); ?>
            </div>
        <?php endforeach; ?>
    </div>
<?php } ?>