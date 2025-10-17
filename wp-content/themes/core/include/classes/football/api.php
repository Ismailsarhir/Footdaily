<?php

class football_api {

    public static int $pos = 0;
    public bool $force_update = false;
    public array $teams_ids = [];
    public array $matche_ids = [];
    public array $matche_category_ids = [];

    public const API_KEYS = [
        '9d270c7ca39446738a154a6ef9924658',
        '13287a41bd9448e5ab639147b2b4a368'
    ];
    public const API_URL = "https://api.football-data.org/v4";
    public static $_instance;

    public static function  get_api_key(){
        $key = "";
        if(isset(self::API_KEYS[self::$pos])){
            $key = self::API_KEYS[self::$pos];
            self::$pos++;
        }else{
            self::$pos = 0;
            $key = self::API_KEYS[self::$pos];
        }
        return $key;
    }

    public static function get_instance(){
        if(is_null(self::$_instance)){
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    public function curl_exec($url){
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'X-Auth-Token: ' . self::get_api_key(),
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

    public function get_matches_by_competition($code){
        $api_url = self::API_URL . '/competitions/'.$code.'/matches';
        $data = $this->curl_exec($api_url);
        return $data;
    }

    function get_matche_category_old_id($old_id,$meta_key){
        $terms = get_terms(array(
            'taxonomy'   => 'matche_category',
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

    function insert_or_get_matche_category($data){
        if(!empty($this->matche_category_ids[$data['id']])){
            return $this->matche_category_ids[$data['id']];
        }
        $term_id = $this->get_matche_category_old_id($data['id'],'fb_v4_matche_category_id');
        $is_new = false;
        if(empty($term)){
            $is_new = true;
            $slug = !empty($data['name']) ? $data['name'] : $data['code'];
            $term = wp_insert_term(
                $data['name'],
                'matche_category',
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
            update_term_meta($term_id, '_code', $data['code']);
            update_term_meta($term_id, '_type', $data['type']);
            update_term_meta($term_id, '_emblem', $data['emblem']);
        }
        $this->matche_category_ids[$data['id']] = $term_id;
        return $term_id;
    }

    public function insert_competitions($data) {
        $matche_category_id = $this->insert_or_get_matche_category($data);
        if (!empty($data['seasons']) && !empty($matche_category_id)) {
            $season = !empty($data['currentSeason']) ? $data['currentSeason'] : $data['seasons'][0];
            $term = $this->get_matche_category_old_id($season['id'],'fb_v4_seasons_id');
            if(empty($term)){
                $name = 'seasons '.$season['startDate'].' To '.$season['endDate'];
                $term = wp_insert_term(
                    $name,
                    'matche_category',
                    array(
                        'slug' => sanitize_title($name),
                        'parent' => $matche_category_id,
                    )
                );
                if (!is_wp_error($term)) {
                    $term_id = $term['term_id'];
                }
            }
            
            // Save extra metadata
            if(!empty($term_id) && is_numeric($term_id)){
                update_term_meta($term_id, 'fb_v4_seasons_id', $season['id']);
                update_term_meta($term_id, 'start_date', $season['startDate']);
                update_term_meta($term_id, 'end_date', $season['endDate']);
                update_term_meta($term_id, 'current_matchday', $season['currentMatchday']);

                if(!empty($season['winner']) && $season['winner'] != 'NULL'){
                    $team_id = $this->insert_or_get_team($season['winner']);
                    if(!empty($team_id)){
                        update_term_meta($post_id, 'winner_team_id', $team_id);
                    }
                }
            }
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

    public function insert_match($match) {
        $is_new = false;
        $post_id = $this->get_matche_by_old_id($match['id']);
        $home = $match['homeTeam']['name'];
        $away = $match['awayTeam']['name'];
        if(empty($post_id)){
            $is_new = true;
            // Prepare post data

            $post_data = array(
                'post_title'   => $home . ' vs ' . $away,
                'post_type'    => 'matche',
                'post_status'  => 'publish',
            );

            // Insert post
            $post_id = wp_insert_post($post_data);
        }

        if (is_wp_error($post_id) && empty($post_id)) {
            return false;
        }

        $status = $match['status'];
        $utc_date = $match['utcDate'];
        $score_home = $match['score']['fullTime']['home'];
        $score_away = $match['score']['fullTime']['away'];
        $winner = $match['score']['winner'];

        if($is_new || $this->force_update){
            // fields
            update_post_meta($post_id, 'fb_v4_matche_id', $match['id']);
            update_post_meta($post_id, 'home_team', $home);
            update_post_meta($post_id, 'away_team', $away);
            // Teams taxonomy
            if(!empty($match['season'])){
                $term_id = $this->get_matche_category_old_id($match['season']['id'],'fb_v4_seasons_id');
                if(!empty($term_id)){
                    wp_set_object_terms($post_id, $term_id, 'matche_category', true);
                }
            }
            // Competition taxonomy (matche_category)
            if(!empty($match['competition'])){
                $term_id = $this->get_matche_category_old_id($match['competition']['id'],'fb_v4_matche_category_id');
                if(!empty($term_id)){
                    wp_set_object_terms($post_id, $term_id, 'matche_category', true);
                }
            }
            // Team 
            $team_id_1 = $this->insert_or_get_team($match['homeTeam']);
            if(!empty($team_id_1)){
                wp_set_object_terms($post_id, $team_id_1, 'team', true);
            }
            $team_id_2 = $this->insert_or_get_team($match['awayTeam']);
            if(!empty($team_id_2)){
                wp_set_object_terms($post_id, $team_id_2, 'team', true);
            }

            // Keywords
            update_post_meta($post_id, 'keywords_meta', $this->generate_keywords($match));

        }

        // ---- Meta fields ----
        update_post_meta($post_id, 'match_status', $status);
        update_post_meta($post_id, 'utc_date', $utc_date);
        update_post_meta($post_id, 'score_home', $score_home);
        update_post_meta($post_id, 'score_away', $score_away);
        update_post_meta($post_id, 'winner', $winner);

        return $post_id;
    }
    function generate_keywords($match){
        $keywords_meta = [$match['homeTeam']['name'] . ' vs ' . $match['awayTeam']['name']];
        $keywords_meta[] = $match['homeTeam']['home'] . ' vs ' . $match['awayTeam']['name'].' live';
        $keywords_meta[] = $match['homeTeam']['home'] . ' vs ' . $match['awayTeam']['name'].' online';
        $keywords_meta[] = $match['homeTeam']['shortName'] . ' vs ' . $match['awayTeam']['shortName'];
        
        $keywords_meta[] = 'football ' . $match['homeTeam']['shortName'];
        $keywords_meta[] =  'match ' . $match['homeTeam']['shortName'];
        $keywords_meta[] =  'match ' . $match['homeTeam']['shortName'].' live';

        $keywords_meta[] = 'football ' . $match['awayTeam']['shortName'];
        $keywords_meta[] =  'match ' . $match['awayTeam']['shortName'];
        $keywords_meta[] =  'match ' . $match['awayTeam']['shortName'].' live';
        $keywords_meta = implode(',', $keywords_meta);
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

    function insert_or_get_team($team_data){
        if(!empty($this->teams_ids[$team_data['id']])){
            return $this->teams_ids[$team_data['id']];
        }
        $is_new = false;
        $term_id = $this->get_team_by_old_id($team_data['id']);
        if(empty($term)){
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
            update_term_meta($term_id, '_short_name', $team_data['shortName']);
            update_term_meta($term_id, '_tla', $team_data['tla']);
            update_term_meta($term_id, '_crest', $team_data['crest']);
        }
        $this->teams_ids[$team_data['id']] = $term_id;
        return $term_id;
    }
}