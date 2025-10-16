<?php

class football_api {

    public static int $pos = 0;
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
        $term_id = $this->get_matche_category_old_id($data['id'],'fb_v4_matche_category_id');
        if(empty($term)){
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
        if(!empty($term_id) && is_numeric($term_id)){
            update_term_meta($term_id, 'fb_v4_matche_category_id', $data['id']);
            update_term_meta($term_id, '_code', $data['code']);
            update_term_meta($term_id, '_type', $data['type']);
            update_term_meta($term_id, '_emblem', $data['emblem']);
        }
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

    public function get_matche_by_old_id($match){
        $args = array(
            'post_type'  => 'match',
            'meta_key'   => 'fb_v4_matche_id',
            'meta_value' => $match['id'],
            'fields'     => 'ids',
        );
        $post = get_post( $args );
        if(!empty($post)){
            return $post[0];
        }
        return false;
    }

    public function insert_match($match,$matche_category_id) {
        $post_id = $this->get_matche_by_old_id($match['id']);
        if(empty($post_id)){
            // Prepare post data
            $post_data = array(
                'post_title'   => $match['homeTeam']['name'] . ' vs ' . $match['awayTeam']['name'],
                'post_type'    => 'match',
                'post_status'  => 'publish',
            );

            // Insert post
            $post_id = wp_insert_post($post_data);
        }

        if (is_wp_error($post_id) && empty($post_id)) {
            return false;
        }

        // ---- Taxonomies ----
        // Teams taxonomy
        if(!empty($match['winner']) && $match['winner'] != 'NULL'){
            $term_id = $this->insert_or_get_team($match['winner']);
            if(!empty($term_id)){
                update_post_meta($post_id, 'winner_team_id', $term_id);
            }
        }

        // Competition taxonomy (matche_category)
        wp_set_object_terms($post_id, $matche_category_id, 'matche_category', true);

        // ---- Meta fields ----


        return $post_id;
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

    function insert_or_get_team($data){
        $term_id = $this->get_team_by_old_id($team_data['id']);
        if(empty($term)){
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
        if(!empty($term_id) && is_numeric($term_id)){
            update_term_meta($term_id, 'fb_v4_team_id', $team_data['id']);
            update_term_meta($term_id, '_short_name', $team_data['shortName']);
            update_term_meta($term_id, '_tla', $team_data['tla']);
            update_term_meta($term_id, '_crest', $team_data['crest']);
            update_term_meta($term_id, '_venue', $team_data['venue']);
        }
        return $term_id;
    }
}