<?php

$today = gmdate('Y-m-d');
$matches = [];
$args = array(
    'post_type'   => 'matche',
    'post_status' => 'publish',
    'numberposts' => -1,
    'meta_query'  => array(
        array(
            'key'     => 'utc_date',
            'value'   => $today,
            'compare' => 'LIKE',
        ),
    ),
    'meta_key' => 'utc_date',
    'orderby'  => 'meta_value',
    'order'    => 'ASC',
);
$matches_data = get_posts($args);
if (!empty($matches_data)) {
    foreach ($matches_data as $matche) {
        $time = new DateTime($matche->utc_date);
        $time = $time->format('H:i');
        $score_home = $matche->score_home ?? '0';
        $score_away = $matche->score_away ?? '0';
        $away_team_id = $matche->away_team ?? 0;
        $home_team_id = $matche->home_team ?? 0;
        $away_team = $home_team = false;
        $match_status =  $matche->match_status;
        if ($away_team_id && $home_team_id) {
            $away_team = get_term($away_team_id, 'team');
            $home_team = get_term($home_team_id, 'team');
            if (is_null($away_team) || is_null($home_team) || is_wp_error($away_team) || is_wp_error($home_team)) {
                continue;
            }
        }
        $categories = get_categories_by_matche($matche->ID);
        $matches[] = [
            'home_team' => $home_team->name,
            'home_logo' => get_thumbnail_by_term($home_team_id),
            'away_team' => $away_team->name,
            'away_logo' => get_thumbnail_by_term($away_team_id),
            'time' => $time,
            'score' => $score_home . ' - ' . $score_away,
            'status' => $match_status,
            'league' => !empty($categories['competition']) ? $categories['competition']->name : '',
            'league_permalink' => !empty($categories['competition']) ? $categories['competition']->permalink : '',
            'league_id' => !empty($categories['competition']) ? $categories['competition']->term_id : 0,
            'league_logo' => !empty($categories['competition']) ? $categories['competition']->logo : '',
            'permalink' => get_permalink($matche),
        ];
    }
}

// Group matches by league
$leagues = [];
foreach ($matches as $match) {
    $leagues[$match['league']]['logo'] = $match['league_logo'];
    $leagues[$match['league']]['league_id'] = $match['league_id'];
    $leagues[$match['league']]['matches'][] = $match;
}
?>

<?php foreach ($leagues as $league_name => $league_data) :
    // Get the term object by ID
    $term = get_term_by('id', $league_data['league_id'], 'competitions');
    $primary_color = $term ? get_term_meta($term->term_id, 'primary-color', true) : '';
    $secondary_color = $term ? get_term_meta($term->term_id, 'secondary-color', true) : '';
?>
    <div class="matches-container"
        style="<?php
                if ($primary_color) echo '--primary-color:' . esc_attr($primary_color) . ';';
                if ($secondary_color) echo '--secondary-color:' . esc_attr($secondary_color) . ';';
                ?>">
        <!-- League Header -->
        <div class="league-header <?php echo esc_attr($term->slug); ?>">
            <div class="league-logo">
                <img src="<?php echo esc_url($league_data['logo']); ?>" alt="<?php echo esc_attr($league_name); ?> Logo">
            </div>
            <span class="league-name"><?php echo esc_html($league_name); ?></span>
        </div>

        <!-- Matches of this league -->
        <?php foreach ($league_data['matches'] as $match) : ?>
            <?php include locate_template('include/templates/editorial/card_match.php'); ?>
        <?php endforeach; ?>
    </div>
<?php endforeach; ?>