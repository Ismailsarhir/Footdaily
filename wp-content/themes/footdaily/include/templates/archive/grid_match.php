<?php
// Récupère le terme courant (compétition) de l'archive
$term = get_queried_object();
if (! $term || is_wp_error($term)) {
    return;
}

$term_id   = (int) $term->term_id;
$term_slug = $term->slug;
$term_name = $term->name;

$today = gmdate('Y-m-d');
$today = "2025-11-01";

// Prépare la requête : récupère tous les matches attachés à cette compétition
$args = array(
    'post_type'      => 'matche',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'tax_query'      => array(
        array(
            'taxonomy'         => 'competitions',
            'field'            => 'term_id',
            'terms'            => $term_id,
            'include_children' => true,
        ),
    ),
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

// Exécute la requête
$matches_query = new WP_Query($args);
$matches = [];

if ($matches_query->have_posts()) {
    while ($matches_query->have_posts()) {
        $matches_query->the_post();
        $post_id = get_the_ID();

        // Récupère la date UTC
        $utc_date_meta = get_post_meta($post_id, 'utc_date', true);
        if (empty($utc_date_meta)) {
            $time = '';
        } else {
            $dt = DateTime::createFromFormat('Y-m-d H:i:s', $utc_date_meta, new DateTimeZone('UTC'));
            if (!$dt) {
                try {
                    $dt = new DateTime($utc_date_meta, new DateTimeZone('UTC'));
                } catch (Exception $e) {
                    $dt = null;
                }
            }
            $time = $dt ? $dt->format('H:i') : '';
        }

        // Scores
        $score_home = get_post_meta($post_id, 'score_home', true);
        $score_away = get_post_meta($post_id, 'score_away', true);
        $score_home = ($score_home !== '' && $score_home !== null) ? $score_home : '';
        $score_away = ($score_away !== '' && $score_away !== null) ? $score_away : '';

        // Équipes
        $away_team_id = (int) get_post_meta($post_id, 'away_team', true);
        $home_team_id = (int) get_post_meta($post_id, 'home_team', true);

        $away_team = $away_team_id ? get_term($away_team_id, 'team') : false;
        $home_team = $home_team_id ? get_term($home_team_id, 'team') : false;

        $home_name = $home_team && !is_wp_error($home_team) ? $home_team->name : (get_post_meta($post_id, 'home_name', true) ?: 'Home');
        $away_name = $away_team && !is_wp_error($away_team) ? $away_team->name : (get_post_meta($post_id, 'away_name', true) ?: 'Away');

        // Logos (si helper dispo)
        $home_logo = $home_team_id ? get_thumbnail_by_term($home_team_id) : '';
        $away_logo = $away_team_id ? get_thumbnail_by_term($away_team_id) : '';

        // Statut
        $status = get_post_meta($post_id, 'match_status', true) ?: 'upcoming';

        // Ajout du match
        $matches[] = [
            'home_team'   => $home_name,
            'home_logo'   => $home_logo,
            'away_team'   => $away_name,
            'away_logo'   => $away_logo,
            'time'        => $time,
            'score'       => ($score_home !== '' || $score_away !== '') ? ($score_home . ' - ' . $score_away) : '',
            'status'      => $status,
            'league'      => $term_name,
            'league_slug' => $term_slug,
            'post_id'     => $post_id,
            'permalink'   => get_permalink($post_id),
        ];
    }
    wp_reset_postdata();
}
?>

<div class="matches-container">
    <?php foreach ($matches as $match) : ?>
        <?php include locate_template('include/templates/editorial/card_match.php'); ?>
    <?php endforeach; ?>
</div>