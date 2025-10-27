<?php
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
    ],
    [
        'rank' => 3,
        'club' => 'Barcelona',
        'played' => $played = rand(0, 10),
        'win' => $win = rand(0, $played),
        'draw' => $draw = rand(0, $played - $win),
        'lose' => $played - $win - $draw,
        'goals_for' => $gf = rand(0, 20),
        'goals_against' => $ga = rand(0, 20),
        'diff' => $gf - $ga,
        'points' => $win * 3 + $draw,
        'logo' => 'https://upload.wikimedia.org/wikipedia/en/4/47/FC_Barcelona_%28crest%29.svg'
    ],
    [
        'rank' => 4,
        'club' => 'Bayern Munich',
        'played' => $played = rand(0, 10),
        'win' => $win = rand(0, $played),
        'draw' => $draw = rand(0, $played - $win),
        'lose' => $played - $win - $draw,
        'goals_for' => $gf = rand(0, 20),
        'goals_against' => $ga = rand(0, 20),
        'diff' => $gf - $ga,
        'points' => $win * 3 + $draw,
        'logo' => 'https://upload.wikimedia.org/wikipedia/fr/thumb/8/8d/FC_Bayern_M%C3%BCnchen_logo_%282024%29.svg/langfr-330px-FC_Bayern_M%C3%BCnchen_logo_%282024%29.svg.png'
    ],
    [
        'rank' => 5,
        'club' => 'Chelsea',
        'played' => $played = rand(0, 10),
        'win' => $win = rand(0, $played),
        'draw' => $draw = rand(0, $played - $win),
        'lose' => $played - $win - $draw,
        'goals_for' => $gf = rand(0, 20),
        'goals_against' => $ga = rand(0, 20),
        'diff' => $gf - $ga,
        'points' => $win * 3 + $draw,
        'logo' => 'https://upload.wikimedia.org/wikipedia/en/c/cc/Chelsea_FC.svg'
    ],
    [
        'rank' => 6,
        'club' => 'Juventus',
        'played' => $played = rand(0, 10),
        'win' => $win = rand(0, $played),
        'draw' => $draw = rand(0, $played - $win),
        'lose' => $played - $win - $draw,
        'goals_for' => $gf = rand(0, 20),
        'goals_against' => $ga = rand(0, 20),
        'diff' => $gf - $ga,
        'points' => $win * 3 + $draw,
        'logo' => 'https://upload.wikimedia.org/wikipedia/fr/thumb/c/c5/Logo_Juventus_FC_2020.svg/langfr-250px-Logo_Juventus_FC_2020.svg.png'
    ],
    [
        'rank' => 7,
        'club' => 'Manchester City',
        'played' => $played = rand(0, 10),
        'win' => $win = rand(0, $played),
        'draw' => $draw = rand(0, $played - $win),
        'lose' => $played - $win - $draw,
        'goals_for' => $gf = rand(0, 20),
        'goals_against' => $ga = rand(0, 20),
        'diff' => $gf - $ga,
        'points' => $win * 3 + $draw,
        'logo' => 'https://upload.wikimedia.org/wikipedia/en/e/eb/Manchester_City_FC_badge.svg'
    ],
    [
        'rank' => 8,
        'club' => 'Paris Saint-Germain',
        'played' => $played = rand(0, 10),
        'win' => $win = rand(0, $played),
        'draw' => $draw = rand(0, $played - $win),
        'lose' => $played - $win - $draw,
        'goals_for' => $gf = rand(0, 20),
        'goals_against' => $ga = rand(0, 20),
        'diff' => $gf - $ga,
        'points' => $win * 3 + $draw,
        'logo' => 'https://upload.wikimedia.org/wikipedia/en/a/a7/Paris_Saint-Germain_F.C..svg'
    ],
    [
        'rank' => 9,
        'club' => 'Atletico Madrid',
        'played' => $played = rand(0, 10),
        'win' => $win = rand(0, $played),
        'draw' => $draw = rand(0, $played - $win),
        'lose' => $played - $win - $draw,
        'goals_for' => $gf = rand(0, 20),
        'goals_against' => $ga = rand(0, 20),
        'diff' => $gf - $ga,
        'points' => $win * 3 + $draw,
        'logo' => 'https://upload.wikimedia.org/wikipedia/fr/thumb/f/fc/Logo_ATM_2024.svg/langfr-330px-Logo_ATM_2024.svg.png'
    ],
    [
        'rank' => 10,
        'club' => 'Inter Milan',
        'played' => $played = rand(0, 10),
        'win' => $win = rand(0, $played),
        'draw' => $draw = rand(0, $played - $win),
        'lose' => $played - $win - $draw,
        'goals_for' => $gf = rand(0, 20),
        'goals_against' => $ga = rand(0, 20),
        'diff' => $gf - $ga,
        'points' => $win * 3 + $draw,
        'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/0/05/FC_Internazionale_Milano_2021.svg/langfr-330px-FC_Internazionale_Milano_2021.svg.png'
    ],
    [
        'rank' => 11,
        'club' => 'Borussia Dortmund',
        'played' => $played = rand(0, 10),
        'win' => $win = rand(0, $played),
        'draw' => $draw = rand(0, $played - $win),
        'lose' => $played - $win - $draw,
        'goals_for' => $gf = rand(0, 20),
        'goals_against' => $ga = rand(0, 20),
        'diff' => $gf - $ga,
        'points' => $win * 3 + $draw,
        'logo' => 'https://upload.wikimedia.org/wikipedia/commons/6/67/Borussia_Dortmund_logo.svg'
    ],
    [
        'rank' => 12,
        'club' => 'AC Milan',
        'played' => $played = rand(0, 10),
        'win' => $win = rand(0, $played),
        'draw' => $draw = rand(0, $played - $win),
        'lose' => $played - $win - $draw,
        'goals_for' => $gf = rand(0, 20),
        'goals_against' => $ga = rand(0, 20),
        'diff' => $gf - $ga,
        'points' => $win * 3 + $draw,
        'logo' => 'https://upload.wikimedia.org/wikipedia/commons/d/d0/Logo_of_AC_Milan.svg'
    ],
    [
        'rank' => 13,
        'club' => 'Napoli',
        'played' => $played = rand(0, 10),
        'win' => $win = rand(0, $played),
        'draw' => $draw = rand(0, $played - $win),
        'lose' => $played - $win - $draw,
        'goals_for' => $gf = rand(0, 20),
        'goals_against' => $ga = rand(0, 20),
        'diff' => $gf - $ga,
        'points' => $win * 3 + $draw,
        'logo' => 'http://footdaily.env/wp-content/uploads/footdaily/2025/10/113.png'
    ],
    [
        'rank' => 14,
        'club' => 'Benfica',
        'played' => $played = rand(0, 10),
        'win' => $win = rand(0, $played),
        'draw' => $draw = rand(0, $played - $win),
        'lose' => $played - $win - $draw,
        'goals_for' => $gf = rand(0, 20),
        'goals_against' => $ga = rand(0, 20),
        'diff' => $gf - $ga,
        'points' => $win * 3 + $draw,
        'logo' => 'https://upload.wikimedia.org/wikipedia/fr/thumb/3/3f/Logo_SL_Benfica_%283_Stars%29.svg/langfr-330px-Logo_SL_Benfica_%283_Stars%29.svg.png'
    ],
];
?>



<h2 class="default-title small">Standings</h2>
<div class="team-table">
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Club</th>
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
            <?php foreach($teams as $team): ?>
                <tr>
                    <td><?php echo $team['rank']; ?></td>
                    <td class="team">
                        <img src="<?php echo $team['logo']; ?>" alt="<?php echo $team['club']; ?> logo">
                        <?php echo $team['club']; ?>
                    </td>
                    <td><?php echo $team['points']; ?></td>
                    <td><?php echo $team['played']; ?></td>
                    <td><?php echo $team['win']; ?></td>
                    <td><?php echo $team['draw']; ?></td>
                    <td><?php echo $team['lose']; ?></td>
                    <td><?php echo $team['goals_for']; ?></td>
                    <td><?php echo $team['goals_against']; ?></td>
                    <td><?php echo $team['diff']; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
