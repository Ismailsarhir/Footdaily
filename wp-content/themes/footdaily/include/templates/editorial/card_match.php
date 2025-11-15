<?php
$meta_key  = core_wp_is_mobile() ? 'tla' : 'short_name';
$match['home_team'] = get_term_meta($match['home_id'], $meta_key, true);
$match['away_team'] = get_term_meta($match['away_id'], $meta_key, true);
$date_type = !empty($date_type) ? $date_type : '';

?>
<div class="match-card" id="<?= 'match_'.$match['matche_id']; ?>">
    <?php if(!empty($match['permalink'])) : ?>
        <a href="<?= $match['permalink'] ?>" class="match-link"></a>
    <?php endif; ?>
    <div class="team team--home">
        <div class="team-info">
            <span class="team-name"><?php echo esc_html($match['home_team']); ?></span>
        </div>
        <div class="team-logo">
            <img src="<?php echo esc_url($match['home_logo']); ?>" alt="<?php echo esc_attr($match['home_team']); ?> Logo">
        </div>
    </div>

    <div class="match-status">
        <?php if ($match['status'] == 'TIMED') : ?>
            <span class="match-date" data-utcdate="<?= $match['utc_date'];?>" >00:00</span>
            <?php if (!empty($date_type) == 'TIMED') :
                echo get_matche_time_by_type($match['utc_date'],$date_type);
            endif; ?>
        <?php elseif ($match['status'] == 'LIVE') : ?>
            <span class="match-score live"><?php echo esc_html($match['score']); ?></span>
        <?php elseif ($match['status'] == 'FINISHED') : ?>
            <span class="match-score"><?php echo esc_html($match['score']); ?></span>
        <?php elseif ( $match['status'] === 'CANCELLED' ) : ?>
            <span class="match-score"><?= "CANCELLED"; ?></span>
        <?php elseif ($match['status'] == 'POSTPONED') : ?>
            <span class="match-score"><?= "POSTPONED"; ?></span>
        <?php endif; ?>
    </div>

    <div class="team team--away">
        <div class="team-logo">
            <img src="<?php echo esc_url($match['away_logo']); ?>" alt="<?php echo esc_attr($match['away_team']); ?> Logo">
        </div>
        <div class="team-info">
            <span class="team-name"><?php echo esc_html($match['away_team']); ?></span>
        </div>
    </div>
    <?php if ($match['status'] == 'LIVE') : ?>
        <div class="match-time" data-utcdate="<?= $match['utc_date']; ?>" >
            <span>00'</span>
        </div>
    <?php endif; ?>
</div>