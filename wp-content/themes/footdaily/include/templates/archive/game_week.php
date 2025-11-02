<?php
if(empty($args['term'])){
    return;
}

$seasons = get_terms([
    'taxonomy'   => 'competitions',
    'parent'     => $args['term']->term_id,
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
]);



?>
<div class="game-week-wrapper">
    <button type="button" id="prev-week" class="p-1">
        <svg viewBox="0 0 448 512" height="16" width="16">
            <path fill="#262624" d="M7.4 273.4C2.7 268.8 0 262.6 0 256s2.7-12.8 7.4-17.4l176-168c9.6-9.2 24.8-8.8 33.9 .8s8.8 24.8-.8 33.9L83.9 232 424 232c13.3 0 24 10.7 24 24s-10.7 24-24 24L83.9 280 216.6 406.6c9.6 9.2 9.9 24.3 .8 33.9s-24.3 9.9-33.9 .8l-176-168z"></path>
        </svg>
    </button>

    <label id="game-week-toggle">
        Match Day <?= $args['current_matchday'] ?>
    </label>

    <ul id="game-week-dropdown" class="hiddenb game-week-dropdown">
        <?php
        $week_number = 0; 
        foreach ($matchweeks as $matchweek) : 
            $week_number = $week_number + 1; ?>
            <li data-week="<?= $week_number ?>" data-term-id="<?= $matchweek->term_id ?>" class="<?= $args['current_matchday'] == $week_number ? 'active' : '' ?>">
                <span class="checkbox">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none">
                        <path d="M18.7099 7.20998C18.617 ..."></path>
                    </svg>
                </span>
                <?= esc_html($matchweek->name) ?>
            </li>
        <?php endforeach; ?>
    </ul>
    <button type="button" id="next-week" class="p-1">
        <svg viewBox="0 0 448 512" height="16" width="16">
            <path fill="#262624" d="M440.6 273.4c4.7-4.5 7.4-10.8 7.4-17.4s-2.7-12.8-7.4-17.4l-176-168c-9.6-9.2-24.8-8.8-33.9 .8s-8.8 24.8 .8 33.9L364.1 232 24 232c-13.3 0-24 10.7-24 24s10.7 24 24 24l340.1 0L231.4 406.6c-9.6 9.2-9.9 24.3-.8 33.9s24.3 9.9 33.9 .8l176-168z"></path>
        </svg>
    </button>
</div>