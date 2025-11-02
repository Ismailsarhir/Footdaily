<?php
// Récupère le terme courant (compétition) de l'archive
$term = !empty($args['term']) ? $args['term'] : false;
$matchweek_id = !empty($args['matchweek_id']) ? $args['matchweek_id'] : 0;

if($matchweek_id == 0 && !empty($term)){
    $term_id   = (int) $term->term_id;
    $seasons = get_terms([
    'taxonomy'   => 'competitions',
    'parent'     => $term->term_id,
    ]);
    $seasons = end($seasons);

    if(empty($seasons)){
        return;
    }

    $matchweeks = get_terms([
        'taxonomy'   => 'competitions',
        'parent'     => $seasons->term_id,
        'hide_empty' => false,
        'orderby'    => 'term_id',
        'order'      => 'ASC',
        'number'     => 1,
        'fields'     => 'ids',
    ]);
    $matchweek_id = end($matchweeks);
}


$matches = [];
if(!empty($matchweek_id)){
    $leagues = get_metaches_by_filters('',$matchweek_id);
    if(count($leagues['leagues']) && !empty(end($leagues['leagues'])['matches'])){
        $matches = end($leagues['leagues'])['matches'];
    }
}
        
?>
<?php if(!empty($matches)) : ?>
    <div class="matches-container">
        <?php foreach ($matches as $match) : ?>
            <?php include locate_template('include/templates/editorial/card_match.php'); ?>
        <?php endforeach; ?>
    </div>
<?php endif; ?>