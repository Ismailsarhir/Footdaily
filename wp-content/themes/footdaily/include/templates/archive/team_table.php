<?php
if(empty($args['term_id'])){
    return;
}
$standings = get_term_meta($args['term_id'],'standings',true);
if(empty($standings['table'])){
    return;
}

require_once(PATH_TEMPLATE_CORE.'/include/classes/football/api.php');
$football_api = football_api::get_instance();

$teams = [
    [
        'rank' => 1,
        'club' => 'Liverpool',
        'played' => $played = rand(0, 10),
        'win' => $win = rand(0, $played),
        'draw' => $draw = rand(0, $played - $win),
        'lose' => $played - $win - $draw,
        'goals_for' => $gf = rand(0, 20),
        'goals_against' => $ga = rand(0, 20),
        'diff' => $gf - $ga,
        'points' => $win * 3 + $draw,
        'logo' => 'https://upload.wikimedia.org/wikipedia/fr/thumb/e/ef/Logo_Liverpool_FC_2012.svg/langfr-250px-Logo_Liverpool_FC_2012.svg.png'
    ],
    [
        'rank' => 2,
        'club' => 'Real Madrid',
        'played' => $played = rand(0, 10),
        'win' => $win = rand(0, $played),
        'draw' => $draw = rand(0, $played - $win),
        'lose' => $played - $win - $draw,
        'goals_for' => $gf = rand(0, 20),
        'goals_against' => $ga = rand(0, 20),
        'diff' => $gf - $ga,
        'points' => $win * 3 + $draw,
        'logo' => 'https://upload.wikimedia.org/wikipedia/en/5/56/Real_Madrid_CF.svg'
    ]
];
?>



<h2 class="default-title small">Standings</h2>
<div class="team-table">
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th class="team-head">Club</th>
                <th>Points</th>
                <th>Played</th>
                <th>W</th>
                <th>D</th>
                <th>L</th>
                <th>Goals +</th>
                <th>Goals -</th>
                <th>Diff</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($standings['table'] as $table): 
                $term_id = $football_api->insert_or_get_team($table['team']);
                if(empty($term_id)){
                    continue;
                }
                $logo = get_thumbnail_by_term($term_id);
                $name = get_term_meta($term_id,'tla',true);
                ?>
                <tr>
                    <td><?= $table['position']; ?></td>
                    <td class="team">
                        <img src="<?= $logo; ?>" alt="<?= $name; ?> logo">
                        <?= $name; ?>
                    </td>
                    <td><?= $table['points']; ?></td>
                    <td><?= $table['playedGames']; ?></td>
                    <td><?= $table['won']; ?></td>
                    <td><?= $table['draw']; ?></td>
                    <td><?= $table['lost']; ?></td>
                    <td><?= $table['goalsFor']; ?></td>
                    <td><?= $table['goalsAgainst']; ?></td>
                    <td><?= $table['goalDifference']; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
