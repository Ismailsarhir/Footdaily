<?php
$matches = [
    [
        'home_team' => 'Liverpool',
        'home_logo' => 'https://upload.wikimedia.org/wikipedia/fr/thumb/e/ef/Logo_Liverpool_FC_2012.svg/langfr-250px-Logo_Liverpool_FC_2012.svg.png',
        'away_team' => 'Real Madrid',
        'away_logo' => 'https://upload.wikimedia.org/wikipedia/en/5/56/Real_Madrid_CF.svg',
        'time' => '20H00',
        'score' => '',
        'status' => 'upcoming',
        'league' => 'Champions League',
        'league_slug' => 'champions-league',
        'league_logo' => 'https://cdn.sportfeeds.io/sdl/images/competition/badge/medium/5mta1l2z8wl9ymn3.png',
    ],
    [
        'home_team' => 'Barcelona',
        'home_logo' => 'https://upload.wikimedia.org/wikipedia/en/4/47/FC_Barcelona_%28crest%29.svg',
        'away_team' => 'Bayern Munich',
        'away_logo' => 'https://upload.wikimedia.org/wikipedia/fr/thumb/8/8d/FC_Bayern_M%C3%BCnchen_logo_%282024%29.svg/langfr-330px-FC_Bayern_M%C3%BCnchen_logo_%282024%29.svg.png',
        'time' => '21H00',
        'score' => '',
        'status' => 'upcoming',
        'league' => 'Champions League',
        'league_slug' => 'champions-league',
        'league_logo' => 'https://cdn.sportfeeds.io/sdl/images/competition/badge/medium/5mta1l2z8wl9ymn3.png',
    ],
    [
        'home_team' => 'Chelsea',
        'home_logo' => 'https://upload.wikimedia.org/wikipedia/en/c/cc/Chelsea_FC.svg',
        'away_team' => 'Juventus',
        'away_logo' => 'https://upload.wikimedia.org/wikipedia/fr/thumb/c/c5/Logo_Juventus_FC_2020.svg/langfr-250px-Logo_Juventus_FC_2020.svg.png',
        'time' => '19H45',
        'score' => '',
        'status' => 'upcoming',
        'league' => 'Champions League',
        'league_slug' => 'champions-league',
        'league_logo' => 'https://cdn.sportfeeds.io/sdl/images/competition/badge/medium/5mta1l2z8wl9ymn3.png',
    ],
    [
        'home_team' => 'Manchester City',
        'home_logo' => 'https://upload.wikimedia.org/wikipedia/en/e/eb/Manchester_City_FC_badge.svg',
        'away_team' => 'Paris Saint-Germain',
        'away_logo' => 'https://upload.wikimedia.org/wikipedia/en/a/a7/Paris_Saint-Germain_F.C..svg',
        'time' => '22H00',
        'score' => '',
        'status' => 'upcoming',
        'league' => 'Champions League',
        'league_slug' => 'champions-league',
        'league_logo' => 'https://cdn.sportfeeds.io/sdl/images/competition/badge/medium/5mta1l2z8wl9ymn3.png',
    ],
    [
        'home_team' => 'Atletico Madrid',
        'home_logo' => 'https://upload.wikimedia.org/wikipedia/fr/thumb/f/fc/Logo_ATM_2024.svg/langfr-330px-Logo_ATM_2024.svg.png',
        'away_team' => 'Inter Milan',
        'away_logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/0/05/FC_Internazionale_Milano_2021.svg/langfr-330px-FC_Internazionale_Milano_2021.svg.png',
        'time' => '20H45',
        'score' => '',
        'status' => 'upcoming',
        'league' => 'Champions League',
        'league_slug' => 'champions-league',
        'league_logo' => 'https://cdn.sportfeeds.io/sdl/images/competition/badge/medium/5mta1l2z8wl9ymn3.png',
    ],
    [
        'home_team' => 'Borussia Dortmund',
        'home_logo' => 'https://upload.wikimedia.org/wikipedia/commons/6/67/Borussia_Dortmund_logo.svg',
        'away_team' => 'AC Milan',
        'away_logo' => 'https://upload.wikimedia.org/wikipedia/commons/d/d0/Logo_of_AC_Milan.svg',
        'time' => '19H00',
        'score' => '',
        'status' => 'upcoming',
        'league' => 'Champions League',
        'league_slug' => 'champions-league',
        'league_logo' => 'https://cdn.sportfeeds.io/sdl/images/competition/badge/medium/5mta1l2z8wl9ymn3.png',
    ],
    [
        'home_team' => 'Napoli',
        'home_logo' => 'http://footdaily.env/wp-content/uploads/footdaily/2025/10/113.png',
        'away_team' => 'Benfica',
        'away_logo' => 'https://upload.wikimedia.org/wikipedia/fr/thumb/3/3f/Logo_SL_Benfica_%283_Stars%29.svg/langfr-330px-Logo_SL_Benfica_%283_Stars%29.svg.png',
        'time' => '21H30',
        'score' => '',
        'status' => 'upcoming',
        'league' => 'Champions League',
        'league_slug' => 'champions-league',
        'league_logo' => 'https://cdn.sportfeeds.io/sdl/images/competition/badge/medium/5mta1l2z8wl9ymn3.png',
    ],
];


// Filter matches only for Champions League
$champions_league_matches = array_filter($matches, function($match) {
    return $match['league_slug'] === 'champions-league';
});

// Group matches by league
$leagues = [];
foreach ($champions_league_matches as $match) {
    $leagues[$match['league']]['logo'] = $match['league_logo'];
    $leagues[$match['league']]['slug'] = $match['league_slug'];
    $leagues[$match['league']]['matches'][] = $match;
}
?>

<?php foreach ($leagues as $league_name => $league_data) : 
    $term = get_term_by('slug', $league_data['slug'], 'competitions');
    $primary_color = $term ? get_term_meta($term->term_id, 'primary-color', true) : '';
    $secondary_color = $term ? get_term_meta($term->term_id, 'secondary-color', true) : '';
?>
    <div class="matches-container" 
         style="<?php 
            if ($primary_color) echo '--primary-color:' . esc_attr($primary_color) . ';'; 
            if ($secondary_color) echo '--secondary-color:' . esc_attr($secondary_color) . ';'; 
         ?>">

        <!-- Matches of this league -->
        <?php foreach ($league_data['matches'] as $match) : ?>
            <?php include locate_template('include/templates/editorial/card_match.php'); ?>
        <?php endforeach; ?>
    </div>
<?php endforeach; ?>
