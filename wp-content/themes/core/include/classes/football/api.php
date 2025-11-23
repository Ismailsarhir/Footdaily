<?php

class football_api {

    public static int $pos = 0;
    public bool $force_update = false;
    public array $teams_ids = [];
    public array $matche_ids = [];
    public array $competition_ids = [];
    public array $referees_ids = [];
    public array $matche_day_ids = [];
    public static array $competition_codes_has_change_status = [];
    public static bool $find_competitions_has_change_status = false;
    

    public const API_KEYS_PRIMARY = [
        '9d270c7ca39446738a154a6ef9924658',
    ];

    public const API_KEYS_FREE = [
        '13287a41bd9448e5ab639147b2b4a368',
        '9d270c7ca39446738a154a6ef9924658',
    ];

    public const API_URL = "https://api.football-data.org/v4";
    public static $_instance;

    public static function  get_api_key($user_premium = false){
        $keys = $user_premium ? self::API_KEYS_PRIMARY : self::API_KEYS_FREE;
        $key = "";
        if(isset($keys[self::$pos])){
            $key = $keys[self::$pos];
            self::$pos++;
        }else{
            self::$pos = 0;
            $key = $keys[self::$pos];
        }
        return $key;
    }

    public function is_live_now(){
        global $wpdb;
        $utc = new DateTimeZone('UTC');
        $now = new DateTime('now', $utc);

        $before_3h = clone $now;
        $before_3h->modify('-3 hours');
        $after_1h = clone $now;
        $after_1h->modify('+1 hours');

        $now_before_3h = $before_3h->format('Y-m-d\TH:i:s\Z');
        $now_after_1h  = $after_1h->format('Y-m-d\TH:i:s\Z');


        $sql = $wpdb->prepare("
            SELECT meta_value
            FROM {$wpdb->postmeta}
            WHERE meta_key = 'utc_date'
            AND meta_value BETWEEN %s AND %s
            LIMIT 1
        ", $now_before_3h, $now_after_1h);

        $is_live = $wpdb->get_var($sql);

        return is_null($is_live) ? false : $is_live;
    }

    public static function get_instance(){
        if(is_null(self::$_instance)){
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    public function curl_exec($url, $user_premium = false){
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'X-Auth-Token: ' . self::get_api_key($user_premium),
                'Accept: application/json'
            ],
            CURLOPT_TIMEOUT => 10,
            CURLOPT_FOLLOWLOCATION => true,
        ]);

        $response = curl_exec($ch);
        $errno = curl_errno($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if (!empty($errno) || $httpCode != 200) {
            return false;
        }
        $data = json_decode($response, true);
        if (json_last_error() !== JSON_ERROR_NONE || empty($data)) {
            return false;
        }
        return $data;
    }

    public function get_competitions_by_code($code){
        $api_url = self::API_URL . '/competitions/'.$code;
        $data = $this->curl_exec($api_url);
        return $data;
    }

    public function get_team_data_by_id($id){
        $api_url = self::API_URL . '/teams/'.$id;
        $data = $this->curl_exec($api_url);
        return $data;
    }

    public function get_matches_by_competition($code){
        $api_url = self::API_URL . '/competitions/'.$code.'/matches';
        $data = $this->curl_exec($api_url,true);
        return $data;
    }

    public function get_matches_by_filters($code = false,$status = false,$date = false){
        $api_url = self::API_URL;
        $query_params = [];

        if($code){
            $api_url .= '/competitions/'.$code;
        }

        $api_url .= '/matches';
        
        if($date){
            $query_params[] = 'date='.$date;
        }
        if($status){
            $query_params[] = 'status='.$status;
        }
        if(!empty($query_params)){
            $api_url .= '?'.implode('&', $query_params);
        }
        $data = $this->curl_exec($api_url,true);
        return $data;
    }

    function get_competitions_by_old_id($old_id,$meta_key){
        // TODO 
        // ADD varible cache  
        // AND get/insert
        $terms = get_terms(array(
            'taxonomy'   => 'competitions',
            'hide_empty' => false,
            'fields'     => 'ids',
            'meta_query' => array(
                array(
                    'key'     => $meta_key,
                    'value'   => $old_id,
                    'compare' => '='
                )
            )
        ));
        if (!is_wp_error($terms) && !empty($terms)) {
            return $terms[0]; // return term_id
        }
        return false; // not found
    }

    function get_referees_by_old_id($old_id) {
        $terms = get_terms(array(
            'taxonomy'   => 'referees',
            'hide_empty' => false,
            'fields'     => 'ids',
            'meta_query' => array(
                array(
                    'key'     => 'fb_v4_referees_id',
                    'value'   => $old_id,
                    'compare' => '='
                )
            )
        ));

        if (!is_wp_error($terms) && !empty($terms)) {
            return $terms[0]; // return term_id
        }
        return false; // not found
    }

    function insert_or_get_referees($data){
        if(!empty($this->referees_ids[$data['id']])){
            return $this->referees_ids[$data['id']];
        }
        $term_id = $this->get_referees_by_old_id($data['id']);
        $is_new = false;
        if(empty($term_id)){
            $is_new = true;
            $term = wp_insert_term(
                $data['name'],
                'referees',
                array(
                    'slug' => sanitize_title($data['name'])
                )
            );
            if (!is_wp_error($term)) {
                $term_id = $term['term_id'];
            }
        }
        
        // Save extra metadata
        if(!empty($term_id) && is_numeric($term_id) && ($is_new || $this->force_update)){
            update_term_meta($term_id, 'fb_v4_referees_id', $data['id']);
            update_term_meta($term_id, 'nationality', $data['nationality']);
            update_term_meta($term_id, 'type', $data['type']);
            update_term_meta($term_id, '_no_index', '1');       
            $this->referees_ids[$data['id']] = $term_id;
        }
        return $term_id;
    }

    function insert_or_get_competition($data){
        if(!empty($this->competition_ids[$data['id']])){
            return $this->competition_ids[$data['id']];
        }
        $term_id = $this->get_competitions_by_old_id($data['id'],'fb_v4_matche_category_id');
        $is_new = false;
        if(empty($term_id)){
            $is_new = true;
            $slug = !empty($data['name']) ? $data['name'] : $data['code'];
            $term = wp_insert_term(
                $data['name'],
                'competitions',
                array(
                    'slug' => sanitize_title($slug)
                )
            );
            if (!is_wp_error($term)) {
                $term_id = $term['term_id'];
            }
        }
        
        // Save extra metadata
        if(!empty($term_id) && is_numeric($term_id) && ($is_new || $this->force_update)){
            update_term_meta($term_id, 'fb_v4_matche_category_id', $data['id']);
            update_term_meta($term_id, 'code', $data['code']);
            update_term_meta($term_id, 'type', $data['type']);
            if(!empty($data['emblem']) && $emblem_id = $this->upload_image_from_url($data['emblem'],['alt' => $data['name']])){
                update_term_meta($term_id, 'thumbnail_id', $emblem_id);
            }
            if(!empty($data['area']['flag']) && $flag_id = $this->upload_image_from_url($data['area']['flag'])){
                update_term_meta($term_id, 'emblem', $flag_id);
            }
            $this->competition_ids[$data['id']] = $term_id;
        }
        return $term_id;
    }

    public function insert_competitions_data($data) {
        $competition_id = $this->insert_or_get_competition($data);
        if (!empty($data['seasons']) && !empty($matche_category_id)) {
            $season = !empty($data['currentSeason']) ? $data['currentSeason'] : $data['seasons'][0];
            $term_id = $this->get_competitions_by_old_id($season['id'],'fb_v4_seasons_id');
            $is_new = false;
            if(empty($term_id)){
                $is_new = true;
                $startDate_Y = date('Y', strtotime($season['startDate']));
                $endDate_Y = date('Y', strtotime($season['endDate']));
                if($startDate_Y == $endDate_Y){
                    $name = 'season '.$startDate_Y;
                }else{
                    $name = 'season '.$startDate_Y.'/'.$endDate_Y;
                }
                $term = wp_insert_term(
                    $name,
                    'competitions',
                    array(
                        'slug' => sanitize_title($name),
                        'parent' => $competition_id,
                    )
                );
                if (!is_wp_error($term)) {
                    $term_id = $term['term_id'];
                }
            }

            // Save extra metadata
            if(!empty($term_id) && is_numeric($term_id)){
                if(($is_new || $this->force_update)){
                    update_term_meta($term_id, 'fb_v4_seasons_id', $season['id']);
                    update_term_meta($term_id, 'start_date', $season['startDate']);
                    update_term_meta($term_id, 'end_date', $season['endDate']);
                    update_term_meta($term_id, '_no_indix', '1');
                    update_term_meta($term_id, '_to_term_id', $competition_id);
                }
                update_term_meta($term_id, 'current_matchday', $season['currentMatchday']);
            }

            if(!empty($season['winner']) && $season['winner'] != 'NULL'){
                $team_id = $this->insert_or_get_team($season['winner']);
                if(!empty($team_id)){
                    update_term_meta($term_id, 'winner_team_id', $team_id);
                }
            }
            
            return $term_id;
        }
    }

    public function get_matche_by_old_id($id){
        if(!empty($this->matche_ids[$id])){
            return $this->matche_ids[$id];
        }
        $args = array(
            'post_type'  => 'matche',
            'meta_key'   => 'fb_v4_matche_id',
            'meta_value' => $id,
            'fields'     => 'ids',
            'post_status' => ['private','publish','future','draft']
        );
        $post = get_posts( $args );
        if(!empty($post)){
            $this->matche_ids[$id] = $post[0];
            return $post[0];
        }
        return false;
    }

    public function insert_matches($data){
        foreach($data['matches'] as $match){
            $this->insert_match($match);
        }
    }

    public function prepare_post_status_and_date($utcDate){
        $utc = new DateTimeZone('UTC');
        $match_date = new DateTime($utcDate, $utc);
        $now = new DateTime('now', $utc);
        
        // Calculate the cutoff date (10 days ago)
        $cutoff_date = clone $now;
        $cutoff_date->modify('-10 days');

        // Compare match date with now and cutoff
        if ($match_date > $now) {
            // Match is in the future - schedule it 10 days before the match date
            $scheduled_date = clone $match_date;
            $scheduled_date->modify('-10 days');
            return [
                'post_status' => 'future',
                'post_date'   => $scheduled_date->format('Y-m-d H:i:s')
            ];
        } elseif ($match_date >= $cutoff_date) {
            // Match is between (now - 10 days) and now -> publish
            return [
                'post_status' => 'publish',
                'post_date'   => $match_date->format('Y-m-d H:i:s')
            ];
        } else {
            // Match is older than (now - 10 days) -> private
            return [
                'post_status' => 'private',
                'post_date'   => $match_date->format('Y-m-d H:i:s')
            ];
        }
    }

    public function lock_api($type,$key){
        if(empty($type) || empty($key)){
            return true;
        }
        $time = time();
        $is_lecked = false;
        $lockDuration = 60;
        if($type == 'standings'){
            $lockDuration = 600;
        }
        $transient_key = $type.'_lock_' . $key;
        $lastRequestTime = get_transient($transient_key);
        if ($lastRequestTime && ($time - $lastRequestTime < $lockDuration)) {
            $remaining = $lockDuration - ($time - $lastRequestTime);
            log_with_time("Skipping API request for {$type} {$key}. Next allowed in {$remaining}s.");
            return false;
        }
        set_transient($transient_key, $time, $lockDuration);
        log_with_time("API request executed for {$type} {$key}. Next allowed after 10 minutes.");
        return true;
    }
    
    public function get_competition_standings_by_code($code){
        $data = [];
        if($this->lock_api('standings',$code)){
            $api_url = self::API_URL . '/competitions/'.$code.'/standings';
            $data = $this->curl_exec($api_url,true);
        }
        return $data;
    }
        
    public function get_competition_scorers_by_code($code){
        $data = [];
        if($this->lock_api('scorers',$code)){
            $api_url = self::API_URL . '/competitions/'.$code.'/scorers?limit=10';
            $data = $this->curl_exec($api_url,true);
        }
        return $data;
    }

    public function update_standings_by_competition($data,$competition_id = 0){
        if(empty($data['competition']['id']) || empty($data['standings'][0])){
            return;
        }
        $competition_id = $competition_id != 0 ? $competition_id : $this->get_competitions_by_old_id($data['competition']['id'],'fb_v4_matche_category_id') ;
        if(empty($competition_id)){
            return;
        }
        update_term_meta($competition_id,'standings',$data['standings'][0]);
    }

    public function update_scorers_by_competition($data,$competition_id = 0){
        if(empty($data['scorers']) || !is_array($data['scorers'])){
            return;
        }

        if(empty($competition_id) && !empty($data['competition']['id'])){
            $competition_id = $this->get_competitions_by_old_id($data['competition']['id'],'fb_v4_matche_category_id');
        }
        if(empty($competition_id)){
            return;
        }

        $scorers = [];
        $key_top_assists = $key_top_goals = 0;
        $max_goals = 0;
        $max_assists = 0;
        
        foreach($data['scorers'] as $key => $scorer){
            $player_goals = !empty($scorer['goals']) && $scorer['goals'] != 'null' ? (int)$scorer['goals'] : 0;
            if($player_goals > $max_goals){
                $max_goals = $player_goals;
                $key_top_goals = $key;
            }

            $player_assists = !empty($scorer['assists']) && $scorer['assists'] != 'null' ? (int)$scorer['assists'] : 0;
            if($player_assists > $max_assists){
                $max_assists = $player_assists;
                $key_top_assists = $key;
            }
        }
        
        // Only process if we have valid indices
        if(isset($data['scorers'][$key_top_assists]) && isset($data['scorers'][$key_top_goals])){
            foreach(['assists' => $data['scorers'][$key_top_assists],'goals' => $data['scorers'][$key_top_goals]] as $key => $scorer){
                if(!empty($scorer['player']) && !empty($scorer['team'])){
                    $scorers[$key] = [
                        'player_name' => !empty($scorer['player']['name']) ? $scorer['player']['name'] : '',
                        'player_dateofbirth' => !empty($scorer['player']['dateOfBirth']) ? $scorer['player']['dateOfBirth'] : '',
                        'player_nationality' => !empty($scorer['player']['nationality']) ? $scorer['player']['nationality'] : '',
                        'player_goals' => !empty($scorer['goals']) && $scorer['goals'] != 'null' ? (int)$scorer['goals'] : 0,
                        'player_assists' => !empty($scorer['assists']) && $scorer['assists'] != 'null' ? (int)$scorer['assists'] : 0,
                        'player_penalties' => !empty($scorer['penalties']) && $scorer['penalties'] != 'null' ? (int)$scorer['penalties'] : 0,
                        'player_team_id' => $this->insert_or_get_team($scorer['team']),
                    ];
                }
            }
        }
        
        if(!empty($scorers)){
            update_term_meta($competition_id,'scorers',$scorers);
        }
    }
    

    public function insert_match($match) {
        $home = $match['homeTeam']['name'];
        $away = $match['awayTeam']['name'];
        if(empty($home) || empty($away) || $home == 'null' || $away == 'null' || empty($match['utcDate']) ){
            return 0;
        }
        $is_new = false;
        $post_id = $this->get_matche_by_old_id($match['id']);

        if(empty($post_id)){
            $is_new = true;
            // Prepare post data

            $post_status_and_date = $this->prepare_post_status_and_date($match['utcDate']);

            $post_data = array(
                'post_title'   => $home . ' vs ' . $away,
                'post_type'    => 'matche',
                'post_status'  => $post_status_and_date['post_status'],
                'post_date'  => $post_status_and_date['post_date'],
            );

            // Insert post
            $post_id = wp_insert_post($post_data);
            if(is_wp_error($post_id)){
                log_with_time("Failed to insert match post for match ID {$match['id']}");
                return false;
            }else{
                log_with_time('*** START INSERT MATCH  ***');
                log_with_time("Inserted new match post: '{$post_data['post_title']}' (ID: $post_id)");
            }
            
        }else{
            log_with_time('*** START INSERT MATCH  ***');
        }

        if($is_new || $this->force_update){
            // fields
            update_post_meta($post_id, 'fb_v4_matche_id', $match['id']);

            // Competition taxonomy #1
            $season_id = $competition_id = $matche_day_id = false;
            if(!empty($match['competition'])){
                $matche_category_ids = [];
                $competition_id = $this->get_competitions_by_old_id($match['competition']['id'],'fb_v4_matche_category_id');
                if(!empty($competition_id)){
                    $matche_category_ids[] = $competition_id;
                }

                // season #2
                if(!empty($match['season']) && !empty($competition_id)){
                    $season_id = $this->get_competitions_by_old_id($match['season']['id'],'fb_v4_seasons_id');
                    if(!empty($season_id)){
                        $matche_category_ids[] = $season_id;
                        // Match day #3
                        if(!empty($match['matchday'])){
                            $startDate_Y = date('Y', strtotime($match['season']['startDate']));
                            $endDate_Y = date('Y', strtotime($match['season']['endDate']));
                            if($startDate_Y == $endDate_Y){
                               $slug = $match['competition']['code'] .'-'. $startDate_Y .'-match-day-'.$match['matchday'];
                            }else{
                               $slug = $match['competition']['code'] .'-'. $startDate_Y .'-'.$endDate_Y.'-match-day-'.$match['matchday'];
                            }
                            $match_day_data = [
                                'parent' => $season_id,
                                'name'  => 'Gameweek '.$match['matchday'],
                                'old_id' => $match['season']['id'].'_day_'.$match['matchday'],
                                'matchday' => $match['matchday'],
                                'slug' => $slug,
                                'competition_id' => $competition_id,
                            ];
                            $matche_day_id = $this->insert_or_get_matche_day($match_day_data);
                            if(!empty($matche_day_id)){
                                $matche_category_ids[] = $matche_day_id;
                            }
                        }
                    }
                }
                wp_set_object_terms($post_id, $matche_category_ids, 'competitions', false);
            }

            // Team
            $team_ids = [];
            $team_id_1 = $this->insert_or_get_team($match['homeTeam'],$competition_id);
            if(!empty($team_id_1)){
                $team_ids[] = $team_id_1;
                update_post_meta($post_id, 'home_team', $team_id_1);
            }
            $team_id_2 = $this->insert_or_get_team($match['awayTeam'],$competition_id);
            if(!empty($team_id_2)){
                $team_ids[] = $team_id_2;
                update_post_meta($post_id, 'away_team', $team_id_2);
            }
            wp_set_object_terms($post_id, $team_ids, 'team', false);

            // referees
            $referees_ids = [];
            if(!empty($match['referees'])){
                foreach($match['referees'] as $refere)
                $term_id = $this->insert_or_get_referees($refere);
                if(!empty($term_id)){
                    $referees_ids[] = $term_id;
                }
            }
            wp_set_object_terms($post_id, $referees_ids, 'referees', false);

            // Keywords
            update_post_meta($post_id, 'keywords_meta', $this->generate_keywords($match));

            log_with_time("Updated competitions/season/Team/matchday/Keywords/referees to post ID $post_id");
        }

        $this->update_meta_match_status($post_id,$match['status'],$match['competition']['id']);

        // ---- Meta fields ----
        
        update_post_meta($post_id, 'utc_date',  $match['utcDate']);

        // ---- Score data ----
        $this->update_score_matche($match,$post_id);
        log_with_time('*** END INSERT MATCH ***');
        return $post_id;
    }

    public function update_meta_match_status($post_id,$new_status,$competition_old_id){
        $old_status = get_post_meta($post_id, 'match_status',true);
        if($old_status != $new_status){
            update_post_meta($post_id, 'match_status',$new_status);
            if((self::$find_competitions_has_change_status || $this->force_update) && $new_status == 'FINISHED'){
                $competition_id = $this->get_competitions_by_old_id($competition_old_id,'fb_v4_matche_category_id');
                if(!empty($competition_id) && empty(self::$competition_codes_has_change_status[$competition_id])){
                    $code = get_term_meta($competition_id,'code',true);
                    self::$competition_codes_has_change_status[$competition_id] = $code;
                }
            }
        }
    }

    function insert_or_get_matche_day($data){
        if(!empty($this->matche_day_ids[$data['old_id']])){
            return $this->matche_day_ids[$data['old_id']];
        }
        $term_id = $this->get_competitions_by_old_id($data['old_id'],'old_id');
        $is_new = false;
        if(empty($term_id)){
            $is_new = true;
            $term = wp_insert_term(
                $data['name'],
                'competitions',
                array(
                    'slug' => sanitize_title($data['slug']),
                    'parent' => $data['parent']
                )
            );
            if (!is_wp_error($term)) {
                $term_id = $term['term_id'];
            }
        }
        
        // Save extra metadata
        if(!empty($term_id) && is_numeric($term_id) && ($is_new || $this->force_update)){
            update_term_meta($term_id, 'old_id', $data['old_id']);
            update_term_meta($term_id, 'matchday', $data['matchday']);
            update_term_meta($term_id, '_no_indix', '1');
            update_term_meta($term_id, '_to_term_id', $data['competition_id']);
            $this->matche_day_ids[$data['old_id']] = $term_id;
        }
        return $term_id;
    }


    function update_score_matche($match,$post_id){
        if(!empty($match['score'])){
            if(!empty($match['score']['winner']) && $match['score']['winner'] != 'NULL'){
                $winner_team_id = 0;
                if($match['score']['winner'] == 'HOME_TEAM'){
                    $winner_team_id = !empty($team_id_1) ? $team_id_1 : $this->insert_or_get_team($match['homeTeam']);
                }elseif($match['score']['winner'] == 'AWAY_TEAM'){
                    $winner_team_id = !empty($team_id_2) ? $team_id_2 : $this->insert_or_get_team($match['awayTeam']);
                }elseif($match['score']['winner'] == 'DRAW'){
                    $winner_team_id = -1;
                }
                if(!empty($winner_team_id)){
                    update_post_meta($post_id, 'winner',  $winner_team_id);
                }
            }

            $duration = !empty($match['score']['duration']) ? $match['score']['duration'] : "";
            $score = [
                "half_time" => !empty($match['score']['halfTime']) ? $match['score']['halfTime'] : 0,
                "full_time" => !empty($match['score']['fullTime']) ? $match['score']['fullTime'] : 0,
            ];

            update_post_meta($post_id, 'score_data', $score);
            update_post_meta($post_id, 'duration', $duration);
            log_with_time("Score updated for post ID $post_id");
        }
    }

    function generate_keywords($match){
        $keywords_meta = [$match['homeTeam']['name'] . ' vs ' . $match['awayTeam']['name']];
        $keywords_meta[] = $match['homeTeam']['name'] . ' vs ' . $match['awayTeam']['name'].' live';
        $keywords_meta[] = $match['homeTeam']['name'] . ' vs ' . $match['awayTeam']['name'].' online';
        $keywords_meta[] = $match['homeTeam']['shortName'] . ' vs ' . $match['awayTeam']['shortName'];
        
        $keywords_meta[] = 'football ' . $match['homeTeam']['shortName'];
        $keywords_meta[] =  'match ' . $match['homeTeam']['shortName'];
        $keywords_meta[] =  'match ' . $match['homeTeam']['shortName'].' live';

        $keywords_meta[] = 'football ' . $match['awayTeam']['shortName'];
        $keywords_meta[] =  'match ' . $match['awayTeam']['shortName'];
        $keywords_meta[] =  'match ' . $match['awayTeam']['shortName'].' live';
        return implode(',', $keywords_meta);
    }

    function get_team_by_old_id($old_id) {
        $terms = get_terms(array(
            'taxonomy'   => 'team',
            'hide_empty' => false,
            'fields'     => 'ids',
            'meta_query' => array(
                array(
                    'key'     => 'fb_v4_team_id',
                    'value'   => $old_id,
                    'compare' => '='
                )
            )
        ));

        if (!is_wp_error($terms) && !empty($terms)) {
            return $terms[0]; // return term_id
        }
        return false; // not found
    }

    function update_taem_data($team_data,$term_id){
        $lastUpdated = get_term_meta($term_id, 'last_updated', true);
        if($lastUpdated == $team_data['lastUpdated'] && !$this->force_update){
            return false;
        }

        update_term_meta($term_id, 'last_updated', $team_data['lastUpdated']);
        
        if(!empty($team_data['clubColors'])){
            update_term_meta($term_id, 'club_colors', $team_data['clubColors']);
        }

        $competition_ids = [];
        if(!empty($team_data['runningCompetitions'])){
            foreach($team_data['runningCompetitions'] as $competition){
                $competition_ids[] = $competition['id'];
            }
        }

        unset($team_data['coach']['contract']);
        update_term_meta($term_id, 'coach', $team_data['coach']);

        update_term_meta($term_id, 'squad', $team_data['squad']);
        
        return true;
    }

    function insert_or_get_team($team_data,$competition_id = 0){
        if(!empty($this->teams_ids[$team_data['id']])){
            return $this->teams_ids[$team_data['id']];
        }
        $is_new = false;
        $term_id = $this->get_team_by_old_id($team_data['id']);
        if(empty($term_id)){
            $is_new = true;
            $slug = !empty($team_data['shortName']) ? $team_data['shortName'] : $team_data['name'];
            $term = wp_insert_term(
                $team_data['name'],
                'team',
                array(
                    'slug' => sanitize_title($slug)
                )
            );
            if (!is_wp_error($term)) {
                $term_id = $term['term_id'];
            }
        }
        
        // Save extra metadata
        if(!empty($term_id) && is_numeric($term_id) && ($is_new || $this->force_update)){
            update_term_meta($term_id, 'fb_v4_team_id', $team_data['id']);
            update_term_meta($term_id, 'short_name', $team_data['shortName']);
            update_term_meta($term_id, 'tla', $team_data['tla']);
            if(!empty($team_data['crest']) && $thumbnail_id = $this->upload_image_from_url($team_data['crest'],['alt' => $team_data['shortName']])){
                update_term_meta($term_id, 'thumbnail_id', $thumbnail_id);
            }
            $this->teams_ids[$team_data['id']] = $term_id;
            if(!empty($competition_id)){
                $meta_competition_ids = get_term_meta($term_id, 'competition_ids',true);
                if(is_array($meta_competition_ids) && !in_array($competition_id,$meta_competition_ids)){
                    $meta_competition_ids[] = $competition_id;
                    update_term_meta($term_id, 'competition_ids', $meta_competition_ids);
                }elseif(empty($meta_competition_ids)){
                    $meta_competition_ids = [$competition_id];
                    update_term_meta($term_id, 'competition_ids', $meta_competition_ids);
                }
            }
        }
        return $term_id;
    }
    
    function get_attachment_by_image_url($image_url){
        $args = array(
            'post_type'      => 'attachment',
            'meta_key'       => 'image_url',
            'meta_value'     => $image_url,
            'fields'     => 'ids',
        );
        $post = get_posts( $args );
        if(!empty($post)){
            $this->matche_ids[$post[0]] = $post[0];
            return $post[0];
        }
        return 0;
    }
    

    function upload_image_from_url($image_url,$args = []) {
        if($id = $this->get_attachment_by_image_url($image_url)){
            return $id;
        }

        require_once(ABSPATH . 'wp-admin/includes/file.php');
        require_once(ABSPATH . 'wp-admin/includes/media.php');
        require_once(ABSPATH . 'wp-admin/includes/image.php');

        $tmp = download_url($image_url);
        if (is_wp_error($tmp)) {
            return 0;
        }

        // Get the filename
        $file_array = array(
            'name' => basename($image_url),
            'tmp_name' => $tmp
        );

        // Do the sideload (upload to media library)
        if(!empty($args['alt'])){
            $args['post_title'] = $args['alt'];
        }
        $id = media_handle_sideload($file_array, 0,null,$args);

        // Check for errors
        if (is_wp_error($id) || empty($id)) {
            @unlink($file_array['tmp_name']);
            return 0;
        }

        update_post_meta($id,"image_url",$image_url);
        if(!empty($args['alt'])){
            update_post_meta($id,"_wp_attachment_image_alt",$args['alt']);
        }

        usleep(500000);
        return $id;
    }


} 