<?php
/**
 * Featured Roster
 * [featured_roster] shortcode — randomly selected player cards with headshots.
 */

function ch_featured_roster_shortcode( $atts ) {
    $atts = shortcode_atts( array(
        'id'    => '',
        'count' => 4,
    ), $atts );

    $roster_id = $atts['id'] ? (int) $atts['id'] : ch_get_main_roster_id_cached();
    if ( ! $roster_id ) {
        return '';
    }

    $count = max( 1, (int) $atts['count'] );

    $js_path = get_stylesheet_directory() . '/js/featured-roster-lazy.js';
    if ( file_exists( $js_path ) ) {
        wp_enqueue_script(
            'ch-featured-roster-lazy',
            get_stylesheet_directory_uri() . '/js/featured-roster-lazy.js',
            array(),
            filemtime( $js_path ),
            true
        );
    }

    // Eligible player pool cached 1 hour; random selection is fresh each load
    $cache_key = 'ch_featured_roster_pool_' . $roster_id;
    $pool      = get_transient( $cache_key );
    if ( $pool === false ) {
        $pool = ch_build_featured_roster_pool( $roster_id );
        if ( ! empty( $pool ) ) {
            set_transient( $cache_key, $pool, HOUR_IN_SECONDS );
        }
    }

    if ( empty( $pool ) ) {
        return '';
    }

    shuffle( $pool );
    $selected = array_slice( $pool, 0, $count );

    ob_start();
    ?>
    <div class="ch-featured-roster">
        <?php foreach ( $selected as $player ) :
            $name      = $player['name'] ?? '';
            $number    = $player['number'] ?? '';
            $pos       = $player['pos'] ?? '';
            $hometown  = $player['hometown'] ?? '';
            $headshot  = $player['headshot_link'] ?? '';
            $is_goalie = $player['_is_goalie'] ?? false;
            $st        = $player['_stats'] ?? null;
            $url       = home_url( '/player/' . sanitize_title( $name ) . '/' );
        ?>
            <a class="ch-featured-player-card" href="<?php echo esc_url( $url ); ?>" data-headshot="<?php echo esc_url( $headshot ); ?>">
                <div class="ch-frp-number"><?php echo $number ? '#' . esc_html( $number ) : ''; ?></div>
                <div class="ch-frp-body">
                    <div class="ch-frp-meta">
                        <span class="ch-frp-pos"><?php echo esc_html( $pos ); ?></span>
                        <?php if ( $hometown ) : ?>
                            <span class="ch-frp-detail"><?php echo esc_html( $hometown ); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="ch-frp-name"><?php echo esc_html( $name ); ?></div>
                    <div class="ch-frp-stats">
                        <?php if ( $is_goalie ) : ?>
                            <div class="ch-frp-stat">
                                <span class="ch-frp-stat-val"><?php echo $st && isset( $st['goals_against_average'] ) ? esc_html( number_format( (float) $st['goals_against_average'], 2 ) ) : '--'; ?></span>
                                <span class="ch-frp-stat-lbl">GAA</span>
                            </div>
                            <div class="ch-frp-stat ch-frp-stat--highlight">
                                <span class="ch-frp-stat-val"><?php
                                    if ( $st && isset( $st['save_percentage'] ) ) {
                                        $sv = (float) $st['save_percentage'];
                                        echo esc_html( $sv >= 1 ? number_format( $sv, 3 ) : substr( number_format( $sv, 3 ), 1 ) );
                                    } else {
                                        echo '--';
                                    }
                                ?></span>
                                <span class="ch-frp-stat-lbl">SV%</span>
                            </div>
                            <div class="ch-frp-stat">
                                <span class="ch-frp-stat-val"><?php echo $st ? esc_html( $st['games_played'] ?? '--' ) : '--'; ?></span>
                                <span class="ch-frp-stat-lbl">GP</span>
                            </div>
                        <?php else : ?>
                            <div class="ch-frp-stat">
                                <span class="ch-frp-stat-val"><?php echo $st ? esc_html( $st['goals'] ?? '--' ) : '--'; ?></span>
                                <span class="ch-frp-stat-lbl">G</span>
                            </div>
                            <div class="ch-frp-stat ch-frp-stat--highlight">
                                <span class="ch-frp-stat-val"><?php echo $st ? esc_html( $st['points'] ?? '--' ) : '--'; ?></span>
                                <span class="ch-frp-stat-lbl">PTS</span>
                            </div>
                            <div class="ch-frp-stat">
                                <span class="ch-frp-stat-val"><?php echo $st ? esc_html( $st['assists'] ?? '--' ) : '--'; ?></span>
                                <span class="ch-frp-stat-lbl">A</span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode( 'featured_roster', 'ch_featured_roster_shortcode' );

/**
 * Build the pool of eligible players (those with a headshot) with stats merged.
 * Result is safe to cache — random selection happens at render time.
 */
function ch_build_featured_roster_pool( $roster_id ) {
    $registry_file = WP_PLUGIN_DIR . '/puck-press/includes/roster/class-puck-press-roster-registry-wpdb-utils.php';
    $stats_file    = WP_PLUGIN_DIR . '/puck-press/includes/stats/class-puck-press-stats-wpdb-utils.php';

    if ( ! class_exists( 'Puck_Press_Roster_Registry_Wpdb_Utils' ) ) {
        if ( file_exists( $registry_file ) ) {
            require_once $registry_file;
        } else {
            return array();
        }
    }
    if ( ! class_exists( 'Puck_Press_Stats_Wpdb_Utils' ) ) {
        if ( file_exists( $stats_file ) ) {
            require_once $stats_file;
        } else {
            return array();
        }
    }

    $registry = new Puck_Press_Roster_Registry_Wpdb_Utils();
    $stats    = new Puck_Press_Stats_Wpdb_Utils();

    $team_ids = $registry->get_roster_team_ids( $roster_id );
    if ( empty( $team_ids ) ) {
        return array();
    }

    $players      = $registry->get_roster_players_display( $roster_id );
    $skater_stats = $stats->get_skater_stats( $team_ids );
    $goalie_stats = $stats->get_goalie_stats( $team_ids );

    if ( empty( $players ) ) {
        return array();
    }

    $skater_map = array();
    foreach ( $skater_stats as $s ) {
        $skater_map[ $s['player_id'] . ':' . $s['team_id'] ] = $s;
    }
    $goalie_map = array();
    foreach ( $goalie_stats as $g ) {
        $goalie_map[ $g['player_id'] . ':' . $g['team_id'] ] = $g;
    }

    $pool = array();
    foreach ( $players as $p ) {
        if ( empty( trim( $p['headshot_link'] ?? '' ) ) ) {
            continue;
        }

        $key       = $p['player_id'] . ':' . $p['team_id'];
        $is_goalie = strtoupper( trim( $p['pos'] ?? '' ) ) === 'G';

        $p['_is_goalie'] = $is_goalie;
        $p['_stats']     = $is_goalie ? ( $goalie_map[ $key ] ?? null ) : ( $skater_map[ $key ] ?? null );

        $pool[] = $p;
    }

    return $pool;
}
