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

$cache_key = "home_categories_section_".md5(serialize($args));
$child_categories = get_data_from_cache($cache_key, 'list_tax',TIME_BLOC_HR , function() use($args){
  $child_categories = get_categories($args);
  return $child_categories;
});
