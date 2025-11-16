<?php
get_header();
global $wp_query;
$team = get_queried_object();
?>
<section class="section archive-team">
    <main class="container">
        <?php
        get_breadcrumb('Footdaily');
        ?>
        <?php get_template_part('include/templates/archive/archive_banner'); ?>
        <div id="matches-container" class="archive-team-match">
            <div class="archive-team-status">
                <h2 class="archive-team-status-timed active">TIMED</h2>
                <h2 class="archive-team-status-finished">FINISHED</h2>
            </div>
            <div class="archive-team-match-timed active">
                <!--# include virtual="/grid-match?type=team&exclude_status=FINISHED&team_id=<?= $team->term_id; ?>" -->
            </div>
            <div class="archive-team-match-finished">
                <!--# include virtual="/grid-match?type=team&include_status=FINISHED&team_id=<?= $team->term_id; ?>" -->
            </div>
        </div>
    </main>

    <main class="container">
        <div class="row">
            <div class="col-xs-12 col-md-8">
                <?php
                    $coach = get_coach_data( $team->term_id );
                    $squad = get_squad_data( $team->term_id ); 
                    ?>
                <!-- Teams Details: Coach and Squad -->
                <div class="teams-details">
                    <!-- Home Team Details -->
                    <div class="team-details team-home-details">

                        <?php if ( !empty( $coach ) && !empty( $coach['name'] ) ) : ?>
                        <div class="team-coach">
                            <h3>Coach</h3>
                            <ul>
                                <li><strong>Name:</strong> <?= esc_html( $coach['name'] ); ?></li>
                                <?php if ( !empty( $coach['nationality'] ) ) : ?>
                                <li><strong>Nationality:</strong> <?= esc_html( $coach['nationality'] ); ?></li>
                                <?php endif; ?>
                                <?php if ( !empty( $coach['date_of_birth'] ) ) : ?>
                                <li><strong>Date of Birth:</strong> <?= esc_html( $coach['date_of_birth'] ); ?></li>
                                <?php endif; ?>
                            </ul>
                        </div>
                        <?php endif; ?>

                        <?php if ( !empty( $squad['squad'] ) && is_array( $squad['squad'] ) ) : ?>
                        <div class="team-squad">
                            <h3>Squad</h3>
                            <?php foreach ( $squad['squad'] as $position => $players ) : ?>
                            <div class="squad-position">
                                <h4><?= esc_html( $position ); ?></h4>
                                <ul>
                                    <?php foreach ( $players as $player ) : ?>
                                    <li>
                                        <?php if ( !empty( $player['shirt_number'] ) ) : ?>
                                        <span class="shirt-number"><?= esc_html( $player['shirt_number'] ); ?></span>
                                        <?php endif; ?>
                                        <span class="player-name"><?= esc_html( $player['name'] ); ?></span>
                                        <?php if ( !empty( $player['nationality'] ) ) : ?>
                                        <span
                                            class="player-nationality">(<?= esc_html( $player['nationality'] ); ?>)</span>
                                        <?php endif; ?>
                                    </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        </div>
        <aside class="col-xs-12 col-md-4">
            <?php get_template_part('include/templates/archive/top_performers',null,['term_id' => $team->term_id]); ?>
        </aside>
    </main>

    <main class="container">
        <div class="row">
            <div class="col-xs-12 col-md-12">
                <?php get_template_part('include/templates/blocs/list_card'); ?>
            </div>

        </div>
    </main>

</section>
<?php
do_action('before_footer');
get_footer();
?>