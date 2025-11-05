<?php
/*
clear && php import_all_matches.php --host=footdaily.env
*/

require(dirname(__FILE__) . '../../init_script.php');

log_with_time("Start Script to import all matches \n");
try {
    require_once(PATH_TEMPLATE_CORE.'/include/classes/football/api.php');


    $football_api = football_api::get_instance();
    foreach (['PL', 'CL', 'PPL', 'DED', 'BL1', 'FL1', 'EC', 'WC', 'BSA', 'ELC', 'PD', 'SA'] as $code) {
        log_with_time("Start Import matches by competition $code \n");
        
        $matches = $football_api->get_matches_by_competition($code);
        $football_api->insert_matches($matches);

        log_with_time("End competition $code \n");
        print("\n\n");
        sleep(10);
    }

}
catch(Exception $e)
{
    log_with_time("Error: ".$e->getMessage()."\n");
}

if(defined('LOCK_FILE') && !empty(LOCK_FILE ) && file_exists(LOCK_FILE ) ){
    unlink(LOCK_FILE );
}
log_with_time("All Done \n");

