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
