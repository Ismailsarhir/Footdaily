<?php
get_header();

global $post;

// Récupérer les données du match via ta fonction
$single = get_match_by_id( $post->ID );

if ( ! $single ) :
?>
    <div class="match-not-found">
        <h1><?php esc_html_e( 'Match introuvable', 'your-textdomain' ); ?></h1>
        <p><?php esc_html_e( 'Impossible de récupérer les informations du match.', 'your-textdomain' ); ?></p>
    </div>
<?php
else :
    $single['home_team'] = get_term_meta( $single['home_id'], 'short_name', true ) ?: $single['home_team'];
    $single['away_team'] = get_term_meta( $single['away_id'], 'short_name', true ) ?: $single['away_team'];

    // valeurs principales
    $match_title      = get_the_title( $single['id'] );
    $competition_name = ! empty( $single['league'] ) ? $single['league'] : '';
    $display_date     = ! empty( $single['utc_date'] ) ? date_i18n( 'j F Y', strtotime( $single['utc_date'] ) ) : '';
    
    $home_name   = $single['home_team'];
    $away_name   = $single['away_team'];
    $home_logo   = $single['home_logo'];
    $away_logo   = $single['away_logo'];
    $home_url    = get_term_link( intval( $single['home_id'] ), 'team' );
    $away_url    = get_term_link( intval( $single['away_id'] ), 'team' );

    $kickoff_text = $single['time'] ?: ( ! empty( $single['utc_date'] ) ? date( 'H:i', strtotime( $single['utc_date'] ) ) : '' );
    $status_text  = function_exists('get_match_status') ? get_match_status($single['status']) : $single['status'];

    // Score parsing
    $home_score = '0';
    $away_score = '0';
    if ( isset( $single['score'] ) && strpos( $single['score'], '-' ) !== false ) {
        $parts = array_map( 'trim', explode( '-', $single['score'], 2 ) );
        $home_score = $parts[0] ?? '0';
        $away_score = $parts[1] ?? '0';
    }

    $primary_color   = $single['primary_color'] ?? '';
    $secondary_color = $single['secondary_color'] ?? '';
    $league_link     = $single['league_permalink'] ?? '';
?>

<section class="section">
    <main class="container">

        <?php if ( function_exists( 'get_breadcrumb' ) ) { get_breadcrumb( 'Footdaily' ); } ?>

        <div class="match-info" <?php if ( $primary_color ) : ?>style="border-left:4px solid <?php echo esc_attr( $primary_color ); ?>; padding-left:12px"<?php endif; ?>>
            <h1 id="match-title"><?php echo esc_html( $match_title ); ?></h1>
            <?php if ( $display_date ) : ?><p class="match-date"><?php echo esc_html( $display_date ); ?></p><?php endif; ?>
            <?php if ( $competition_name ) : ?>
                <p class="competition">
                    <?php if ( $league_link ) : ?><a href="<?php echo esc_url( $league_link ); ?>"><?php endif; ?>
                        <?php echo esc_html( $competition_name ); ?>
                    <?php if ( $league_link ) : ?></a><?php endif; ?>
                </p>
            <?php endif; ?>
        </div>

        <div class="score" role="region" aria-labelledby="match-title" style="<?php echo $secondary_color ? 'background: linear-gradient(90deg,'.esc_attr($secondary_color).'22, transparent); padding:12px; border-radius:8px;' : ''; ?>">
            
            <!-- Home team -->
            <article class="team team-home" aria-labelledby="team-home-name">
                <a href="<?php echo esc_url( $home_url ); ?>">
                    <figure>
                        <img src="<?php echo esc_url( $home_logo ); ?>" alt="<?php echo esc_attr( $home_name ); ?> logo" width="80" height="80">
                        <figcaption id="team-home-name"><?php echo esc_html( $home_name ); ?></figcaption>
                    </figure>
                </a>
            </article>

            <!-- Status / Score -->
            <div class="center-score" role="status" aria-live="polite" style="text-align:center; padding:8px;">
                <?php if ( $status_text === 'TIMED' && !empty($single['utc_date']) ) : ?>
                    <span class="match-date" data-utcdate="<?php echo esc_attr($single['utc_date']); ?>"><?php echo esc_html( $kickoff_text ?: '00:00' ); ?></span>
                <?php elseif ( $status_text === 'LIVE' ) : ?>
                    <span class="match-score live"><?php echo esc_html( $single['score'] ); ?></span>
                <?php elseif ( $status_text === 'FINISHED' ) : ?>
                    <span class="match-score"><?php echo esc_html( $single['score'] ); ?></span>
                <?php endif; ?>
            </div>

            <!-- Away team -->
            <article class="team team-away" aria-labelledby="team-away-name">
                <a href="<?php echo esc_url( $away_url ); ?>">
                    <figure>
                        <img src="<?php echo esc_url( $away_logo ); ?>" alt="<?php echo esc_attr( $away_name ); ?> logo" width="80" height="80">
                        <figcaption id="team-away-name"><?php echo esc_html( $away_name ); ?></figcaption>
                    </figure>
                </a>
            </article>

        </div>

        <div class="match-content" style="margin-top:16px;">
            <?php
            $post_content = get_post_field( 'post_content', $single['id'] );
            if ( $post_content ) {
                echo apply_filters( 'the_content', $post_content );
            } else {
                echo '<p><strong>' . esc_html__('Résumé :', 'your-textdomain') . '</strong> ' . esc_html__('Aucun contenu disponible pour ce match.', 'your-textdomain') . '</p>';
            }
            ?>
        </div>

    </main>
</section>

<?php endif; ?>
<?php get_footer(); ?>
