<?php 

$args =  array(
    'meta_query' => array(
        array(
            'key'     => 'show_category_in_hp',
            'value'   => 'yes',
            'compare' => '=',
        )
    )
);

$child_categories = get_categories($args);


