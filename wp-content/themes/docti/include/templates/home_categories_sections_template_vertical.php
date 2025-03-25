<div class="home-category-section-vertical row">
    <div class="home-cat-header-vertical col-xs-12">
        <span class="h-line left"></span>
        <?php if(isset($categorie->name)) echo $categorie->name; ?>
        <span class="h-line right"></span>
    </div>
     <div class="home-cat-body col-xs-12">
        <div class="row">
            <?php
                if(!empty($posts)){
                    foreach ($posts as $post) {
                        include(locate_template('include/templates/post_item_vertical.php'));
                    }
                }
            ?>
        </div>
     </div>
     <div class="show-more col-xs-12">
        <a href="<?php echo !empty($categorie->category_link) ?  $categorie->category_link : get_category_link($categorie->term_id) ?>">
            <?php 
                if(isset($categorie->name)){
                    echo "عرض المزيد من $categorie->name";
                }
            ?>
        </a>
     </div>
</div>