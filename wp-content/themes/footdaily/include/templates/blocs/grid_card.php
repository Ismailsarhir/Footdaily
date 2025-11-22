<?php
global $wp_query,$placeholders;

$articles = $wp_query->posts;

if(!empty($articles)){     
    $desktop_size = 'thumbnail_610_350';
    $mobile_size = 'thumbnail_460_260';
    $size = core_wp_is_mobile() ? $mobile_size : $desktop_size;
    ?> 
    <div class="row">
        <?php foreach ($articles as $article): 
                $article->permalink = get_permalink($article);
                $article->image_url = get_thumbnail_by_post($article, $size);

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