<?php
$meta_key  = core_wp_is_mobile() ? 'tla' : 'short_name';

$match['home_team'] = get_term_meta($match['home_id'], $meta_key, true);
$match['away_team'] = get_term_meta($match['away_id'], $meta_key, true);
?>
<div class="match-card">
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
        <?php if ($match['status'] == 'SCHEDULED' || $match['status'] == 'TIMED') : ?>
            <span class="match-date"><?php echo esc_html($match['time']); ?></span>

        <?php elseif ($match['status'] == 'LIVE' || $match['status'] == 'IN_PLAY' ||  $match['status'] == 'PAUSED') : ?>
            <span class="match-score live"><?php echo esc_html($match['score']); ?></span>

        <?php elseif ($match['status'] == 'FINISHED') : ?>
            <span class="match-score"><?php echo esc_html($match['score']); ?></span>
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
    <?php if ($match['status'] == 'LIVE' || $match['status'] == 'IN_PLAY') : ?>
        <div class="match-time" data-utcdate="<?= $match['utcDate']; ?>" >
            <span> 43+2'</span>
        </div>
    <?php endif; ?>
</div>