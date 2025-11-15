<?php
$date = !empty($args['date']) ? $args['date'] : gmdate('Y-m-d');
$date_type = !empty($args['date_type']) ? $args['date_type'] : '';
$leagues = get_metaches_by_filters($date)['leagues'];
if(!empty($leagues)) :
    foreach ($leagues as $league_name => $league_data) : ?>
        <div  class="matches-container"
            style="<?php
                    if ($league_data['primary_color']) echo '--primary-color:' . esc_attr($league_data['primary_color']) . ';';
                    if ($league_data['secondary_color']) echo '--secondary-color:' . esc_attr($league_data['secondary_color']) . ';';
                    ?>">
            <!-- League Header -->
            <div class="league-header <?php echo esc_attr($league_data['term']->slug); ?>">
                <div class="league-logo">
                    <img src="<?php echo esc_url($league_data['logo']); ?>" alt="<?php echo esc_attr($league_name); ?> Logo">
                </div>
                <a href="<?php echo esc_attr($league_data['term']->permalink); ?>">
                    <span class="league-name"><?php echo esc_html($league_name); ?></span>
                </a>
            </div>

            <!-- Matches of this league -->
            <?php foreach ($league_data['matches'] as $match) : ?>
                <?php include locate_template('include/templates/editorial/card_match.php'); ?>
            <?php endforeach; ?>
        </div>
    <?php endforeach; 
else :
    ?>
    <div class="no-data">No matches scheduled for this day.</div>
    <?php
endif;
?>