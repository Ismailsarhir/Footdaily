<?php 
$matches = [
    [
        'home_team' => 'FC Lorient',
        'home_logo' => 'https://s3.eu-west-1.amazonaws.com/image.mpg/assets/clubs/logo/2023_1_7_128x128_3d6b3608abb5b1dfa14a5e0c138c6c9d.png',
        'away_team' => 'Brest',
        'away_logo' => 'https://s3.eu-west-1.amazonaws.com/image.mpg/assets/clubs/logo/2023_1_44_128x128_6e80f6db6cec2117be34cd65ab9edbd1.png',
        'time' => '16H15',
        'score' => '2 - 1',
        'status' => 'finished',
        'league' => 'Ligue 1',
        'league_slug' => 'ligue-1',
        'league_logo' => 'https://cdn.sportfeeds.io/sdl/images/competition/badge/medium/dm5ka0os1e3dxcp3vh05kmp33.png',
    ],
    [
        'home_team' => 'PSG',
        'home_logo' => 'https://s3.eu-west-1.amazonaws.com/image.mpg/assets/clubs/logo/2023_1_13_128x128_71452974055596a4cdae24a2112ead57.png',
        'away_team' => 'Marseille',
        'away_logo' => 'https://s3.eu-west-1.amazonaws.com/image.mpg/assets/clubs/logo/2023_1_1_128x128_b5e66d77018d1ffd71d40119a10769d9.png',
        'time' => '21H00',
        'score' => '1 - 0',
        'status' => 'live',
        'league' => 'Ligue 1',
        'league_slug' => 'ligue-1',
        'league_logo' => 'https://cdn.sportfeeds.io/sdl/images/competition/badge/medium/dm5ka0os1e3dxcp3vh05kmp33.png',
    ],
    [
        'home_team' => 'Liverpool',
        'home_logo' => 'https://upload.wikimedia.org/wikipedia/fr/thumb/e/ef/Logo_Liverpool_FC_2012.svg/langfr-250px-Logo_Liverpool_FC_2012.svg.png',
        'away_team' => 'Man City',
        'away_logo' => 'https://upload.wikimedia.org/wikipedia/en/e/eb/Manchester_City_FC_badge.svg',
        'time' => '18H30',
        'score' => '',
        'status' => 'upcoming',
        'league' => 'Premier League',
        'league_slug' => 'premier-league',
        'league_logo' => 'https://cdn.sportfeeds.io/sdl/images/competition/badge/medium/2kwbbcootiqqgmrzs6o5inle5.png',
    ],
];

// Group matches by league
$leagues = [];
foreach ($matches as $match) {
    $leagues[$match['league']]['logo'] = $match['league_logo'];
    $leagues[$match['league']]['slug'] = $match['league_slug'];
    $leagues[$match['league']]['matches'][] = $match;
}
?>

<?php foreach ($leagues as $league_name => $league_data) : 
    // Get the term object by slug
    $term = get_term_by('slug', $league_data['slug'], 'competitions');
    $primary_color = $term ? get_term_meta($term->term_id, 'primary-color', true) : '';
    $secondary_color = $term ? get_term_meta($term->term_id, 'secondary-color', true) : '';
?>
    <div class="matches-container" 
         style="<?php 
            if ($primary_color) echo '--primary-color:' . esc_attr($primary_color) . ';'; 
            if ($secondary_color) echo '--secondary-color:' . esc_attr($secondary_color) . ';'; 
         ?>">
        <!-- League Header -->
        <div class="league-header <?php echo esc_attr($league_data['slug']); ?>">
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
