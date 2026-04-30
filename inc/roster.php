<?php
/**
 * Roster Page
 * [ch_roster] shortcode — dynamic roster from Puck Press data.
 */

/**
 * Get the main Puck Press roster ID. Cached for 1 hour.
 */
function ch_get_main_roster_id_cached() {
    $cached = get_transient( 'ch_main_roster_id' );
    if ( $cached !== false && (int) $cached > 0 ) {
        return (int) $cached;
    }

    $registry_file = WP_PLUGIN_DIR . '/puck-press/includes/roster/class-puck-press-roster-registry-wpdb-utils.php';
    if ( ! class_exists( 'Puck_Press_Roster_Registry_Wpdb_Utils' ) ) {
        if ( file_exists( $registry_file ) ) {
            require_once $registry_file;
        } else {
            return 0;
        }
    }

    $registry = new Puck_Press_Roster_Registry_Wpdb_Utils();
    $id       = $registry->get_main_roster_id();

    // Fall back to first available roster
    if ( ! $id ) {
        global $wpdb;
        $id = $wpdb->get_var( "SELECT id FROM {$wpdb->prefix}pp_rosters ORDER BY id ASC LIMIT 1" );
    }

    $id = $id ? (int) $id : 0;

    // Only cache valid IDs so failures don't stick for an hour
    if ( $id > 0 ) {
        set_transient( 'ch_main_roster_id', $id, HOUR_IN_SECONDS );
    }
    return $id;
}

/**
 * [ch_roster] shortcode handler.
 */
function ch_roster_shortcode( $atts ) {
    $atts = shortcode_atts( array( 'id' => '' ), $atts );

    $roster_id = $atts['id'] ? (int) $atts['id'] : ch_get_main_roster_id_cached();
    if ( ! $roster_id ) {
        return '';
    }

    // Enqueue filter JS only on pages with this shortcode
    $js_path = get_stylesheet_directory() . '/js/roster-filter.js';
    if ( file_exists( $js_path ) ) {
        wp_enqueue_script( 'ch-roster-filter', get_stylesheet_directory_uri() . '/js/roster-filter.js', array(), filemtime( $js_path ), true );
    }

    // Cached HTML
    $cache_key = 'ch_roster_html_' . $roster_id;
    $html      = get_transient( $cache_key );
    if ( $html !== false ) {
        return $html;
    }

    $html = ch_build_roster_html( $roster_id );
    if ( $html ) {
        set_transient( $cache_key, $html, 5 * MINUTE_IN_SECONDS );
    }
    return $html;
}
add_shortcode( 'ch_roster', 'ch_roster_shortcode' );

/**
 * Build the full roster HTML.
 */
function ch_build_roster_html( $roster_id ) {
    // Load plugin classes
    $registry_file = WP_PLUGIN_DIR . '/puck-press/includes/roster/class-puck-press-roster-registry-wpdb-utils.php';
    $stats_file    = WP_PLUGIN_DIR . '/puck-press/includes/stats/class-puck-press-stats-wpdb-utils.php';

    if ( ! class_exists( 'Puck_Press_Roster_Registry_Wpdb_Utils' ) ) {
        if ( file_exists( $registry_file ) ) {
            require_once $registry_file;
        } else {
            return '';
        }
    }
    if ( ! class_exists( 'Puck_Press_Stats_Wpdb_Utils' ) ) {
        if ( file_exists( $stats_file ) ) {
            require_once $stats_file;
        } else {
            return '';
        }
    }

    $registry = new Puck_Press_Roster_Registry_Wpdb_Utils();
    $stats    = new Puck_Press_Stats_Wpdb_Utils();

    // Fetch data
    $team_ids = $registry->get_roster_team_ids( $roster_id );
    if ( empty( $team_ids ) ) {
        return '';
    }

    $players       = $registry->get_roster_players_display( $roster_id );
    $skater_stats  = $stats->get_skater_stats( $team_ids );
    $goalie_stats  = $stats->get_goalie_stats( $team_ids );

    if ( empty( $players ) ) {
        return '';
    }

    // Index stats by player_id:team_id
    $skater_map = array();
    foreach ( $skater_stats as $s ) {
        $skater_map[ $s['player_id'] . ':' . $s['team_id'] ] = $s;
    }
    $goalie_map = array();
    foreach ( $goalie_stats as $g ) {
        $goalie_map[ $g['player_id'] . ':' . $g['team_id'] ] = $g;
    }

    // Merge stats onto players and group by position
    $forward_pos  = array( 'C', 'LW', 'RW', 'F' );
    $defense_pos  = array( 'D', 'LD', 'RD' );

    $groups = array(
        'forwards'    => array(),
        'defensemen'  => array(),
        'goaltenders' => array(),
        'skaters'     => array(),
    );

    foreach ( $players as $p ) {
        $key = $p['player_id'] . ':' . $p['team_id'];
        $pos = strtoupper( trim( $p['pos'] ?? '' ) );

        if ( $pos === 'G' ) {
            $p['_stats']    = $goalie_map[ $key ] ?? null;
            $p['_is_goalie'] = true;
            $groups['goaltenders'][] = $p;
        } elseif ( in_array( $pos, $forward_pos, true ) ) {
            $p['_stats']    = $skater_map[ $key ] ?? null;
            $p['_is_goalie'] = false;
            $groups['forwards'][] = $p;
        } elseif ( in_array( $pos, $defense_pos, true ) ) {
            $p['_stats']    = $skater_map[ $key ] ?? null;
            $p['_is_goalie'] = false;
            $groups['defensemen'][] = $p;
        } else {
            $p['_stats']    = $skater_map[ $key ] ?? null;
            $p['_is_goalie'] = false;
            $groups['skaters'][] = $p;
        }
    }

    // Sort each group
    $sort_skaters = function ( $a, $b ) {
        $ap = (int) ( $a['_stats']['points'] ?? 0 );
        $bp = (int) ( $b['_stats']['points'] ?? 0 );
        if ( $ap !== $bp ) return $bp - $ap;
        $ag = (int) ( $a['_stats']['goals'] ?? 0 );
        $bg = (int) ( $b['_stats']['goals'] ?? 0 );
        if ( $ag !== $bg ) return $bg - $ag;
        return strcasecmp( $a['name'] ?? '', $b['name'] ?? '' );
    };
    $sort_goalies = function ( $a, $b ) {
        $ag = (int) ( $a['_stats']['games_played'] ?? 0 );
        $bg = (int) ( $b['_stats']['games_played'] ?? 0 );
        if ( $ag !== $bg ) return $bg - $ag;
        return strcasecmp( $a['name'] ?? '', $b['name'] ?? '' );
    };

    usort( $groups['forwards'], $sort_skaters );
    usort( $groups['defensemen'], $sort_skaters );
    usort( $groups['skaters'], $sort_skaters );
    usort( $groups['goaltenders'], $sort_goalies );

    // Build HTML
    $group_config = array(
        'forwards'    => array( 'label' => 'Forwards',    'filter_label' => 'Forwards' ),
        'defensemen'  => array( 'label' => 'Defensemen',  'filter_label' => 'Defensemen' ),
        'goaltenders' => array( 'label' => 'Goaltenders', 'filter_label' => 'Goaltenders' ),
        'skaters'     => array( 'label' => 'Skaters',     'filter_label' => 'Skaters' ),
    );

    ob_start();
    ?>
    <div class="ch-roster">
        <div class="ch-roster-filters-wrap">
            <div class="ch-roster-filters">
                <button class="ch-roster-filter active" data-filter="all">All Players</button>
                <?php foreach ( $group_config as $key => $cfg ) : ?>
                    <?php if ( ! empty( $groups[ $key ] ) ) : ?>
                        <button class="ch-roster-filter" data-filter="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $cfg['filter_label'] ); ?></button>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="ch-roster-content">
        <?php foreach ( $group_config as $key => $cfg ) : ?>
            <?php if ( ! empty( $groups[ $key ] ) ) : ?>
                <?php $is_goalie = ( $key === 'goaltenders' ); ?>
                <div class="ch-roster-group" data-position="<?php echo esc_attr( $key ); ?>">
                    <div class="ch-roster-group-label"><?php echo esc_html( $cfg['label'] ); ?></div>

                    <div class="ch-roster-header">
                        <div class="ch-roster-header-cell ch-col-player">Player</div>
                        <div class="ch-roster-header-cell ch-col-hometown">Hometown</div>
                        <?php if ( $is_goalie ) : ?>
                            <div class="ch-roster-header-cell ch-col-stat">GP</div>
                            <div class="ch-roster-header-cell ch-col-stat">GAA</div>
                            <div class="ch-roster-header-cell ch-col-stat">SV%</div>
                        <?php else : ?>
                            <div class="ch-roster-header-cell ch-col-stat">GP</div>
                            <div class="ch-roster-header-cell ch-col-stat">G</div>
                            <div class="ch-roster-header-cell ch-col-stat">A</div>
                        <?php endif; ?>
                    </div>

                    <?php foreach ( $groups[ $key ] as $player ) :
                        $st = $player['_stats'];
                        $detail_parts = array();
                        $pos_display = trim( $player['pos'] ?? '' );
                        if ( $pos_display ) $detail_parts[] = $pos_display;

                        $ht = trim( $player['ht'] ?? '' );
                        $wt = trim( $player['wt'] ?? '' );
                        if ( $ht && $wt ) {
                            $detail_parts[] = $ht . ' / ' . $wt . ' lbs';
                        } elseif ( $ht ) {
                            $detail_parts[] = $ht;
                        } elseif ( $wt ) {
                            $detail_parts[] = $wt . ' lbs';
                        }

                        $year = trim( $player['year_in_school'] ?? '' );
                        if ( $year ) $detail_parts[] = $year;

                        $detail_line  = implode( ' &bull; ', $detail_parts );
                        $player_slug  = sanitize_title( $player['name'] ?? '' );
                        $player_url   = home_url( '/player/' . $player_slug . '/' );
                        ?>
                        <a href="<?php echo esc_url( $player_url ); ?>" class="ch-roster-row">
                            <div class="ch-roster-number"><?php echo esc_html( $player['number'] ?? '' ); ?></div>
                            <div class="ch-roster-player">
                                <div class="ch-roster-player-name"><?php echo esc_html( $player['name'] ?? '' ); ?></div>
                                <?php if ( $detail_line ) : ?>
                                    <div class="ch-roster-player-detail"><?php echo $detail_line; ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="ch-roster-hometown"><?php echo esc_html( $player['hometown'] ?? '' ); ?></div>
                            <?php if ( $is_goalie ) : ?>
                                <div class="ch-roster-stat"><div class="ch-roster-stat-val"><?php echo $st ? esc_html( $st['games_played'] ?? '' ) : '--'; ?></div><div class="ch-roster-stat-lbl">GP</div></div>
                                <div class="ch-roster-stat"><div class="ch-roster-stat-val"><?php echo $st && ( $st['goals_against_average'] ?? null ) !== null ? esc_html( number_format( (float) $st['goals_against_average'], 2 ) ) : '--'; ?></div><div class="ch-roster-stat-lbl">GAA</div></div>
                                <div class="ch-roster-stat"><div class="ch-roster-stat-val"><?php echo $st && ( $st['save_percentage'] ?? null ) !== null ? esc_html( (float) $st['save_percentage'] >= 1 ? number_format( (float) $st['save_percentage'], 3 ) : substr( number_format( (float) $st['save_percentage'], 3 ), 1 ) ) : '--'; ?></div><div class="ch-roster-stat-lbl">SV%</div></div>
                            <?php else : ?>
                                <div class="ch-roster-stat"><div class="ch-roster-stat-val"><?php echo $st ? esc_html( $st['games_played'] ?? '' ) : '--'; ?></div><div class="ch-roster-stat-lbl">GP</div></div>
                                <div class="ch-roster-stat"><div class="ch-roster-stat-val"><?php echo $st ? esc_html( $st['goals'] ?? '' ) : '--'; ?></div><div class="ch-roster-stat-lbl">G</div></div>
                                <div class="ch-roster-stat"><div class="ch-roster-stat-val"><?php echo $st ? esc_html( $st['assists'] ?? '' ) : '--'; ?></div><div class="ch-roster-stat-lbl">A</div></div>
                            <?php endif; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
