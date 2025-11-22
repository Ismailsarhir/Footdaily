<?php
get_header();

global $post; 

// Récupérer les données du match via ta fonction
$match = get_single_match_data($post );

if ( ! $match ) :
?>
    <div class="match-not-found">
        <h1>Match not found</h1>
        <p>Unable to retrieve match information</p>
    </div>
<?php
else :
    // valeurs principales
    $competition_name = $match['league'];
    $display_date     = date_i18n( 'j F Y', strtotime( $match['utc_date'] ) );
    $home_logo   = $match['home_logo'];
    $away_logo   = $match['away_logo'];
    $meta_key  = core_wp_is_mobile() ? 'tla' : 'short_name';
    $match['home_team'] = get_term_meta($match['home_id'], $meta_key, true);
    $match['away_team'] = get_term_meta($match['away_id'], $meta_key, true);
    $home_url    = get_term_link( intval( $match['home_id'] ), 'team' );
    $away_url    = get_term_link( intval( $match['away_id'] ), 'team' );
    $home_color = get_term_meta($match['home_id'], 'primary_color', true);
    $away_color = get_term_meta($match['away_id'], 'primary_color', true);
?>

    <section class="section">
        <main class="container">

            <?php if (function_exists('get_breadcrumb')) {
                get_breadcrumb('Footdaily');
            } ?>

        <div class="match-info">
            <h1 id="match-title"><?= esc_html( $post->post_title ); ?></h1>
            <?php if ( $competition_name ) : ?>
                <p class="competition">
                    <?php if ( $match['league_permalink'] ) : ?><a href="<?= esc_url( $match['league_permalink'] ); ?>"><?php endif; ?>
                        <?= esc_html( $competition_name ); ?>
                    <?php if ( $match['league_permalink'] ) : ?></a><?php endif; ?>
                </p>
            <?php endif; ?>
            <?php if ( $display_date ) : ?><p class="match-date"><?= esc_html( $display_date ); ?></p><?php endif; ?>
        </div>

        <div class="single-match-banner" role="region" aria-labelledby="match-title">
            
            <!-- Home team -->
            <article class="team team-home" aria-labelledby="team-home-name" style="<?php if ($home_color) echo '--team-color:' . esc_attr($home_color) . ';'; ?>">
                <a href="<?= esc_url( $home_url ); ?>">
                    <figure>
                        <img src="<?= esc_url( $home_logo ); ?>" alt="<?= esc_attr( $match['home_team'] ); ?> logo" width="80" height="80" loading="lazy">
                        <figcaption id="team-home-name"><?= esc_html( $match['home_team'] ); ?></figcaption>
                    </figure>
                </a>
            </article>

            <!-- Status / Score -->
            <div class="center-score" role="status" aria-live="polite">
                <?php if ( $match['status'] === 'TIMED') : ?>
                    <span class="match-date" data-utcdate="<?= esc_attr($match['utc_date']); ?>">00:00</span>
                <?php elseif ( $match['status'] === 'LIVE' ) : ?>
                    <span class="match-score live"><?= esc_html( $match['score'] ); ?></span>
                <?php elseif ( $match['status'] === 'FINISHED' ) : ?>
                    <span class="match-score"><?= esc_html( $match['score'] ); ?></span>
                <?php elseif ( $match['status'] === 'CANCELLED' ) : ?>
                    <span class="match-score"><?= "CANCELLED"; ?></span>
                <?php endif; ?>
                
            </div>

            <!-- Away team -->
            <article class="team team-away" aria-labelledby="team-away-name" style="<?php if ($away_color) echo '--team-color:' . esc_attr($away_color) . ';'; ?>">
                <a href="<?= esc_url( $away_url ); ?>">
                    <figure>
                        <img src="<?= esc_url( $away_logo ); ?>" alt="<?= esc_attr( $match['away_team'] ); ?> logo" width="80" height="80" loading="lazy">
                        <figcaption id="team-away-name"><?= esc_html( $match['away_team'] ); ?></figcaption>
                    </figure>
                </a>
            </article>

            </div>


        <div class="match-content">
            <?php
            if (!empty($post->post_content)) {
                echo $post->post_content;
            } else {
                echo '<p><strong> Summary : </strong> No content available for this match.</p>';
            }
            ?>
        </div>
    </main>
</section>

<?php endif; ?>
<?php get_footer(); ?>