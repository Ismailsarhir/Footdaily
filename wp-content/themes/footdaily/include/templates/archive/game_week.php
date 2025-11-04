<?php
if (empty($args['term'])) {
    return;
}

$seasons = get_terms([
    'taxonomy'   => 'competitions',
    'parent'     => $args['term']->term_id,
]);
$seasons = end($seasons);

if (empty($seasons)) {
    return;
}

$current_matchday = get_term_meta($seasons->term_id, 'current_matchday', true);
$current_matchday = !empty($current_matchday) ? $current_matchday : 1;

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
        Gameweek <?= $current_matchday ?>
    </label>

    <ul id="game-week-dropdown" class="hiddenb game-week-dropdown">
        <?php
        $week_number = 0;
        foreach ($matchweeks as $matchweek) :
            $week_number = $week_number + 1; ?>
            <li data-week="<?= $week_number ?>" data-term-id="<?= $matchweek->term_id ?>" class="<?= $current_matchday == $week_number ? 'active' : '' ?>">
                <span class="checkbox"><svg viewBox="0 0 24 24" width="16" height="16" fill="none">
                        <path d="M18.7099 7.20998C18.617 7.11625 18.5064 7.04186 18.3845 6.99109C18.2627 6.94032 18.132 6.91418 17.9999 6.91418C17.8679 6.91418 17.7372 6.94032 17.6154 6.99109C17.4935 7.04186 17.3829 7.11625 17.29 7.20998L9.83995 14.67L6.70995 11.53C6.61343 11.4367 6.49949 11.3634 6.37463 11.3142C6.24978 11.265 6.11645 11.2409 5.98227 11.2432C5.84809 11.2455 5.71568 11.2743 5.5926 11.3278C5.46953 11.3812 5.35819 11.4585 5.26495 11.555C5.17171 11.6515 5.0984 11.7654 5.04919 11.8903C4.99999 12.0152 4.97586 12.1485 4.97818 12.2827C4.9805 12.4168 5.00923 12.5493 5.06272 12.6723C5.11622 12.7954 5.19343 12.9067 5.28995 13L9.12995 16.84C9.22291 16.9337 9.33351 17.0081 9.45537 17.0589C9.57723 17.1096 9.70794 17.1358 9.83995 17.1358C9.97196 17.1358 10.1027 17.1096 10.2245 17.0589C10.3464 17.0081 10.457 16.9337 10.55 16.84L18.7099 8.67998C18.8115 8.58634 18.8925 8.47269 18.9479 8.34619C19.0033 8.21969 19.0319 8.08308 19.0319 7.94498C19.0319 7.80688 19.0033 7.67028 18.9479 7.54378C18.8925 7.41728 18.8115 7.30363 18.7099 7.20998Z" fill="#262624"></path>
                    </svg></span>
                <?= esc_html(str_replace("Match Day", "Gameweek", $matchweek->name)) ?>
            </li>
        <?php endforeach; ?>
    </ul>
    <button type="button" id="next-week" class="p-1">
        <svg viewBox="0 0 448 512" height="16" width="16">
            <path fill="#262624" d="M440.6 273.4c4.7-4.5 7.4-10.8 7.4-17.4s-2.7-12.8-7.4-17.4l-176-168c-9.6-9.2-24.8-8.8-33.9 .8s-8.8 24.8 .8 33.9L364.1 232 24 232c-13.3 0-24 10.7-24 24s10.7 24 24 24l340.1 0L231.4 406.6c-9.6 9.2-9.9 24.3-.8 33.9s24.3 9.9 33.9 .8l176-168z"></path>
        </svg>
    </button>
</div>