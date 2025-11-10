<?php
/*
clear && php import_data_tames.php --host=footdaily.env
*/

require(dirname(__FILE__) . '../../init_script.php');

log_with_time("Start Script to update tame data \n");
try {
    require_once(PATH_TEMPLATE_CORE.'/include/classes/football/api.php');
    $football_api = football_api::get_instance();

    $offset = 0;
    $limit = 50;
    $total = 0;
    $args = [
        'number'         => $limit,
        'offset'         => $offset,
        'fields'         => 'ids',
        'taxonomy' => 'team',
	    'hide_empty' => false
    ];
    do {
        $args["offset"] = $offset;

        $terms = get_terms($args);
        $count_terms = count($terms);

        if ($count_terms) {
            foreach ($terms as $term_id) {
                log_with_time("Start team by ID $term_id \n");
                $old_id = get_term_meta($term_id,'fb_v4_team_id',true);
                if(!empty($old_id)){
                    $data = $football_api->get_team_data_by_id($old_id);
                    if (!empty($data)) {
                        $data = $football_api->update_taem_data($data,$term_id);
                    }
                }

                log_with_time("End team \n");
                sleep(10);
            }
        }

        $offset += $limit;
    } while ($count_terms >= $limit);

}
catch(Exception $e)
{
    log_with_time("Error: ".$e->getMessage()."\n");
}

if(defined('LOCK_FILE') && !empty(LOCK_FILE ) && file_exists(LOCK_FILE ) ){
    unlink(LOCK_FILE );
}
log_with_time("All Done \n");

