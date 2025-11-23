<?php
/**
 * Get cached menu items by menu name
 * @param string|array $menu_name Menu name (as set in WordPress dashboard) or array with menu parameters
 * @param array $additional_args Additional arguments for wp_nav_menu
 * @return string Menu HTML
 */
function get_cached_nav_menu($menu_name = '', $additional_args = array()) {
    // If first parameter is an array, treat it as full args (backward compatibility)
    if (is_array($menu_name) && empty($additional_args)) {
        $args = $menu_name;
    } else {
        // Use menu name as primary identifier
        $args = array_merge(array(
            'menu' => $menu_name,
            'container' => false,
            'menu_class' => '',
            'fallback_cb' => false,
        ), $additional_args);
    }
    
    // Create cache key based on menu name/ID
    $cache_key = 'nav_menu_v1_' . md5(serialize($args));
    
    $menu_html = get_data_from_cache($cache_key, 'menu_items', TIME_CACHE_MENU_ITEMS, function() use($args) {
        ob_start();
        wp_nav_menu($args);
        return ob_get_clean();
    });
    
    return $menu_html;
}

/**
 * Clear menu cache when menu is updated
 */
function clear_menu_cache_on_update($menu_id) {
    // Clear all menu caches by deleting the cache group
    // This is simpler than tracking individual menu cache keys
    global $wp_object_cache;
    if (function_exists('wp_cache_flush_group')) {
        wp_cache_flush_group('menu_items');
    }
}
add_action('wp_update_nav_menu', 'clear_menu_cache_on_update', 10, 1);
add_action('wp_delete_nav_menu', 'clear_menu_cache_on_update', 10, 1);

function get_thumbnail_by_term($term_id,$size = 'full'){

  $thumb_url = '';
  $thumb_id = get_term_meta($term_id, 'thumbnail_id', true);
  if(!empty($thumb_id)){
    $thumb_url = wp_get_attachment_image_url($thumb_id, 'full');
  }

  if(empty($thumb_url)){
    // TODOO 
    // NEED TO ADD PLACEHOLDER IF THUMB IS NULL
  }
  return $thumb_url;
}

function get_thumbnail_by_post($post = null, $size = 'post-thumbnail'){
  global $placeholders;
  
  // Get post object
  if (is_null($post)) {
    global $post;
  } elseif (is_numeric($post)) {
    $post = get_post($post);
  } elseif (is_object($post) && isset($post->ID)) {
    // Already a post object, use as is
    // No conversion needed
  } else {
    $post = null;
  }
  
  if (!$post || !isset($post->ID)) {
    return !empty($placeholders[$size]) ? $placeholders[$size] : '';
  }
  
  // Get thumbnail URL
  $thumb_url = get_the_post_thumbnail_url($post->ID, $size);
  
  // If no thumbnail, use placeholder
  if (empty($thumb_url)) {
    $thumb_url = !empty($placeholders[$size]) ? $placeholders[$size] : '';
  }
  
  return $thumb_url;
}

function get_categories_by_matche( $match_id ,$just_parent = false) {
    $competitions = wp_get_post_terms( $match_id, 'competitions' );

    if ( is_wp_error( $competitions ) || empty( $competitions ) ) {
        return array();
    }

    $data = [];
    foreach($competitions as $competition){
      if($competition->parent == 0){
        $competition->logo = get_thumbnail_by_term($competition->term_id);
        $permalink = get_term_link($competition,'competitions');
        $competition->permalink = is_wp_error($permalink) || empty($permalink) ? '' : $permalink;
        $data['competition'] = $competition;
        if($just_parent){
          break;
        }
      }elseif(strpos($competition->parent,'Match Day') !== false){
        $data['matchday'] = $competition;
      }else{
        $data['season'] = $competition;
      }
    }
    return $data;
}

function get_metaches_by_filters($args = [],$just_matches = false) {
    // Default values
    $date = !empty($args['date']) ? $args['date'] : '';
    $matchweek_id = !empty($args['matchweek_id']) ? intval($args['matchweek_id']) : 0;
    $team_id = !empty($args['team_id']) ? intval($args['team_id']) : 0;
    $matches_args = !empty($args['matches_args']) && is_array($args['matches_args']) ? $args['matches_args'] : [];
    
    $leagues = $matches = [];
    $query_args = array(
        'post_type'   => 'matche',
        'post_status' => ['publish','private','future'],
        'numberposts' => -1,
        'meta_key' => 'utc_date',
        'orderby'  => 'meta_value',
        'order'    => 'ASC',
    );
    
    // Build tax_query if needed
    $tax_queries = [];
    if(!empty($matchweek_id)){
      $tax_queries[] = array(
          'taxonomy'         => 'competitions',
          'field'            => 'term_id',
          'terms'            => $matchweek_id,
          'include_children' => true,
      );
    }
    if(!empty($team_id)){
      $tax_queries[] = array(
          'taxonomy'         => 'team',
          'field'            => 'term_id',
          'terms'            => $team_id,
      );
    }
    if(!empty($tax_queries)){
        if(count($tax_queries) > 1){
            $query_args['tax_query'] = array(
                'relation' => 'AND'
            );
            $query_args['tax_query'] = array_merge($query_args['tax_query'], $tax_queries);
        } else {
            $query_args['tax_query'] = $tax_queries;
        }
    }
    
    // Build meta_query
    $meta_queries = [];
    if(!empty($date)){
      $meta_queries[] = array(
          'key'         => 'utc_date',
          'value'       => $date,
          'compare' => 'LIKE',
      );
    }

    if(!empty($matches_args['include_status'])){
      $meta_queries[] = array(
          'key'         => 'match_status',
          'value'       => $matches_args['include_status'],
          'compare' => '=',
      );
    }

    if(!empty($matches_args['exclude_status'])){
      $meta_queries[] = array(
          'key'         => 'match_status',
          'value'       => $matches_args['exclude_status'],
          'compare' => '!=',
      );
    }
    
    if(!empty($meta_queries)){
        if(count($meta_queries) > 1){
            $query_args['meta_query'] = array(
                'relation' => 'AND'
            );
            $query_args['meta_query'] = array_merge($query_args['meta_query'], $meta_queries);
        } else {
            $query_args['meta_query'] = $meta_queries;
        }
    }

  
    $matches_data = get_posts($query_args);
 
    if (!empty($matches_data)) {
        foreach ($matches_data as $matche) {
            $score_home = $score_away = 0;
            $score_data =  $matche->score_data;
            if(!empty($score_data) && is_array($score_data) && $score_data['full_time']){
              $score_home = !empty($score_data['full_time']['home']) ? $score_data['full_time']['home'] : '0';
              $score_away = !empty($score_data['full_time']['away']) ? $score_data['full_time']['away'] : '0';
            }
            $away_team_id = $matche->away_team ?? 0;
            $home_team_id = $matche->home_team ?? 0;
            $away_team = $home_team = false;
            if ($away_team_id && $home_team_id) {
              $away_team = get_term($away_team_id, 'team');
              $home_team = get_term($home_team_id, 'team');
              if (is_null($away_team) || is_null($home_team) || is_wp_error($away_team) || is_wp_error($home_team)) {
                continue;
              }
            }else{
              continue;
            }
            
            // permalink / status
            $permalink = $matche->post_status == 'publish' ? get_permalink($matche) : '';
            $status = get_match_status($matche->match_status);

            $m = [
                'matche_id' => $matche->ID,
                'home_id' => $home_team_id,
                'home_team' => $home_team->name,
                'home_logo' => get_thumbnail_by_term($home_team_id),
                'away_id' => $away_team_id,
                'away_team' => $away_team->name,
                'away_logo' => get_thumbnail_by_term($away_team_id),
                'score' => $score_home . ' - ' . $score_away,
                'status' => $status,
                'permalink' => $permalink,
            ];

            // TODO 
            // need cache function get_categories_by_matche
            if(!$just_matches){
              $categories = get_categories_by_matche($matche->ID,true);
              if(!empty($categories)){
                $m['league'] = !empty($categories['competition']) ? $categories['competition']->name : '';
                $m['league_permalink'] = !empty($categories['competition']) ? $categories['competition']->permalink : '';
                $m['league_id'] = !empty($categories['competition']) ? $categories['competition']->term_id : 0;
                $m['league_logo'] = !empty($categories['competition']) ? $categories['competition']->logo : '';
              }
            }

            // Match live
            $time = get_post_meta($matche->ID,'utc_date',true);
            if(!empty($time)){
              $m['utc_date'] = $time;
            }
            if($just_matches){
              $matches[] = $m;
            }else{
              if(isset($leagues[$m['league']])){
                  $leagues[$m['league']]['matches'][] = $m;
              }else{
                  $leagues[$m['league']]['logo'] = $m['league_logo'];
                  $leagues[$m['league']]['league_id'] = $m['league_id'];
                  $leagues[$m['league']]['term'] = $categories['competition'];
                  $leagues[$m['league']]['primary_color'] = get_term_meta($m['league_id'], 'primary-color', true);
                  $leagues[$m['league']]['secondary_color'] = get_term_meta($m['league_id'], 'secondary-color', true);
                  $leagues[$m['league']]['matches'] = [$m];
              }
            }

        }
    }
    return $just_matches ? ['matches' => $matches] : ['leagues' => $leagues];
}

function get_match_status($status){
    if($status == 'FINISHED'){
        $status = 'FINISHED';
    }elseif(in_array($status, ['LIVE', 'IN_PLAY', 'PAUSED'])){
        $status = 'LIVE';
    }elseif(in_array($status, ['TIMED', 'SCHEDULED'])){
        $status = 'TIMED';
    }
    return $status;
}

 // Get coach data
function get_coach_data($term_id){
    $coach_data = [];
    $coach = get_term_meta($term_id, 'coach', true);
    if (!empty($coach) && is_array($coach)) {
        $coach_data = array(
            'id' => !empty($coach['id']) ? $coach['id'] : '',
            'name' => !empty($coach['name']) ? $coach['name'] : '',
            'first_name' => !empty($coach['firstName']) ? $coach['firstName'] : '',
            'last_name' => !empty($coach['lastName']) ? $coach['lastName'] : '',
            'date_of_birth' => !empty($coach['dateOfBirth']) ? $coach['dateOfBirth'] : '',
            'nationality' => !empty($coach['nationality']) ? $coach['nationality'] : '',
        );
    }
    return $coach_data;
}

function get_squad_data($term_id){
    $squad_data = [];
    $squad = get_term_meta($term_id, 'squad', true);
    if (!empty($squad) && is_array($squad)) {
     $squad_by_position = array();
     foreach ($squad as $player) {
         if (empty($player['position']) || empty($player['name'])) {
             continue;
         }
         $position = $player['position'];
         if (!isset($squad_by_position[$position])) {
             $squad_by_position[$position] = array();
         }
         $squad_by_position[$position][] = array(
             'id' => !empty($player['id']) ? $player['id'] : '',
             'name' => !empty($player['name']) ? $player['name'] : '',
             'position' => $position,
             'date_of_birth' => !empty($player['dateOfBirth']) ? $player['dateOfBirth'] : '',
             'nationality' => !empty($player['nationality']) ? $player['nationality'] : '',
             'shirt_number' => !empty($player['shirtNumber']) ? $player['shirtNumber'] : '',
         );
     }
     $squad_data['squad'] = $squad_by_position;
     $squad_data['squad_raw'] = $squad;
    }
    return $squad_data;
}

function get_single_match_data($matche) {
    if ( ! $matche || $matche->post_type !== 'matche' ) {
        return null;
    }

    $utc_date = isset( $matche->utc_date ) ? $matche->utc_date : get_post_meta( $matche->ID, 'utc_date', true );
    $score_data = isset( $matche->score_data ) ? $matche->score_data : get_post_meta( $matche->ID, 'score_data', true );
    $away_team_id = isset( $matche->away_team ) ? intval( $matche->away_team ) : intval( get_post_meta( $matche->ID, 'away_team', true ) );
    $home_team_id = isset( $matche->home_team ) ? intval( $matche->home_team ) : intval( get_post_meta( $matche->ID, 'home_team', true ) );
    $match_status_raw = isset( $matche->match_status ) ? $matche->match_status : get_post_meta( $matche->ID, 'match_status', true );

    // teams terms
    if ( ! $home_team_id || ! $away_team_id ) {
        return null; // on ne peut pas construire l'élément
    }
    $home_team = get_term( $home_team_id, 'team' );
    $away_team = get_term( $away_team_id, 'team' );
    if ( ! $home_team || ! $away_team || is_wp_error( $home_team ) || is_wp_error( $away_team ) ) {
        return null;
    }

    // score parsing
    $score_home = '0';
    $score_away = '0';
    if ( ! empty( $score_data ) && is_array( $score_data ) && ! empty( $score_data['full_time'] ) ) {
        $score_home = isset( $score_data['full_time']['home'] ) ? (string) $score_data['full_time']['home'] : '0';
        $score_away = isset( $score_data['full_time']['away'] ) ? (string) $score_data['full_time']['away'] : '0';
    }


    // categories / competition
    $categories = function_exists( 'get_categories_by_matche' ) ? get_categories_by_matche( $matche->ID, true ) : [];
    $competition = ! empty( $categories['competition'] ) ? $categories['competition'] : null;

    // permalink and human status
    $permalink = $matche->post_status === 'publish' ? get_permalink( $matche ) : '';
    $status = get_match_status( $match_status_raw );

    // build payload
    $m = [
        'id' => $matche->ID,
        'home_id' => $home_team_id,
        'home_team' => $home_team->name,
        'home_logo' => function_exists( 'get_thumbnail_by_term' ) ? get_thumbnail_by_term( $home_team_id ) : '',
        'away_id' => $away_team_id,
        'away_team' => $away_team->name,
        'away_logo' => function_exists( 'get_thumbnail_by_term' ) ? get_thumbnail_by_term( $away_team_id ) : '',
        'score' => $score_home . ' - ' . $score_away,
        'status' => $status,
        'league' => $competition ? ( isset( $competition->name ) ? $competition->name : '' ) : '',
        'league_permalink' => $competition ? ( isset( $competition->permalink ) ? $competition->permalink : '' ) : '',
        'league_id' => $competition ? ( isset( $competition->term_id ) ? intval( $competition->term_id ) : 0 ) : 0,
        'league_logo' => $competition ? ( isset( $competition->logo ) ? $competition->logo : '' ) : '',
        'permalink' => $permalink,
        'utc_date' => $utc_date,
        'primary_color' => '',
        'secondary_color' => '',
    ];

    // add term meta colors if competition exists
    if ( $m['league_id'] ) {
        $m['primary_color'] = get_term_meta( $m['league_id'], 'primary-color', true );
        $m['secondary_color'] = get_term_meta( $m['league_id'], 'secondary-color', true );
    }

    return $m;
}

function ly_get_parent_competitions() {
    // Cache get_terms query for performance
    $cache_key = 'ly_get_parent_competitions_v1';
    
    $competitions = get_data_from_cache($cache_key, 'list_terms', TIME_CACHE_OBJECTS_TAX, function() {
        $terms = get_terms([
            'taxonomy'   => 'competitions',
            'hide_empty' => false,
            'parent'     => 0,
            'exclude'    => [3360, 3363]
        ]);

        if (is_wp_error($terms) || empty($terms)) {
            return [];
        }

        $competitions = [];

        foreach ($terms as $term) {
            $logo = get_thumbnail_by_term($term->term_id);
            $permalink = get_term_link($term);

            $competitions[] = [
                'id'        => $term->term_id,
                'name'      => $term->name,
                'slug'      => $term->slug,
                'logo'      => !empty($logo) ? $logo : '',
                'permalink' => !is_wp_error($permalink) ? $permalink : '',
            ];
        }

        return $competitions;
    });

    return $competitions;
}