<?php
/**
 * Stat Leaders Widget
 * [ch_stat_leaders] shortcode — top stat leaders per category from Puck Press.
 *
 * Attributes:
 *   season      — label shown in header (default 'auto' = derive from date; '' = hide)
 *   skater_cats — comma-separated skater stat fields (default: goals,assists,points,pim)
 *   goalie_cats — comma-separated goalie stat fields (default: wins,goals_against_average,save_percentage)
 */

function ch_stat_leaders_shortcode( $atts ) {
    $atts = shortcode_atts( array(
        'season'      => 'auto',
        'skater_cats' => 'goals,assists,points,pim',
        'goalie_cats' => 'wins,goals_against_average,save_percentage',
    ), $atts );

    $cache_key = 'ch_stat_leaders_' . md5( serialize( $atts ) );
    $html      = get_transient( $cache_key );
    if ( $html !== false ) {
        return $html;
    }

    $html = ch_build_stat_leaders( $atts );
    if ( $html ) {
        set_transient( $cache_key, $html, 5 * MINUTE_IN_SECONDS );
    }
    return $html;
}
add_shortcode( 'ch_stat_leaders', 'ch_stat_leaders_shortcode' );

function ch_build_stat_leaders( $atts ) {
    $registry_file = WP_PLUGIN_DIR . '/puck-press/includes/roster/class-puck-press-roster-registry-wpdb-utils.php';
    $stats_file    = WP_PLUGIN_DIR . '/puck-press/includes/stats/class-puck-press-stats-wpdb-utils.php';

    if ( ! class_exists( 'Puck_Press_Roster_Registry_Wpdb_Utils' ) ) {
        if ( file_exists( $registry_file ) ) {
            require_once $registry_file;
        } else {
            return ch_stat_leaders_null_state();
        }
    }
    if ( ! class_exists( 'Puck_Press_Stats_Wpdb_Utils' ) ) {
        if ( file_exists( $stats_file ) ) {
            require_once $stats_file;
        } else {
            return ch_stat_leaders_null_state();
        }
    }

    $roster_id = function_exists( 'ch_get_main_roster_id_cached' ) ? ch_get_main_roster_id_cached() : 0;
    if ( ! $roster_id ) {
        return ch_stat_leaders_null_state();
    }

    $registry = new Puck_Press_Roster_Registry_Wpdb_Utils();
    $stats    = new Puck_Press_Stats_Wpdb_Utils();

    $team_ids = $registry->get_roster_team_ids( $roster_id );
    if ( empty( $team_ids ) ) {
        return ch_stat_leaders_null_state();
    }

    $players      = $registry->get_roster_players_display( $roster_id );
    $skater_stats = $stats->get_skater_stats( $team_ids );
    $goalie_stats = $stats->get_goalie_stats( $team_ids );

    if ( empty( $players ) ) {
        return ch_stat_leaders_null_state();
    }

    // Index stats by player_id:team_id (mirrors roster.php convention)
    $skater_map = array();
    foreach ( $skater_stats as $s ) {
        $skater_map[ $s['player_id'] . ':' . $s['team_id'] ] = $s;
    }
    $goalie_map = array();
    foreach ( $goalie_stats as $g ) {
        $goalie_map[ $g['player_id'] . ':' . $g['team_id'] ] = $g;
    }

    // Merge stats onto players, split into skaters vs goalies
    $skaters = array();
    $goalies  = array();
    foreach ( $players as $p ) {
        $key = $p['player_id'] . ':' . $p['team_id'];
        if ( strtoupper( trim( $p['pos'] ?? '' ) ) === 'G' ) {
            if ( isset( $goalie_map[ $key ] ) ) {
                $p['_st'] = $goalie_map[ $key ];
                $goalies[] = $p;
            }
        } else {
            if ( isset( $skater_map[ $key ] ) ) {
                $p['_st'] = $skater_map[ $key ];
                $skaters[] = $p;
            }
        }
    }

    $skater_cats = array_values( array_filter( array_map( 'trim', explode( ',', $atts['skater_cats'] ) ) ) );
    $goalie_cats  = array_values( array_filter( array_map( 'trim', explode( ',', $atts['goalie_cats'] ) ) ) );

    $skater_rows = ch_sl_build_rows( $skaters, $skater_cats );
    $goalie_rows  = ch_sl_build_rows( $goalies, $goalie_cats );

    if ( empty( $skater_rows ) && empty( $goalie_rows ) ) {
        return ch_stat_leaders_null_state();
    }

    // Season label
    $season = $atts['season'];
    if ( $season === 'auto' ) {
        $month  = (int) date( 'n' );
        $year   = (int) date( 'Y' );
        $season = ( $month >= 9 )
            ? $year . '-' . substr( $year + 1, -2 )
            : ( $year - 1 ) . '-' . substr( $year, -2 );
    }

    $uid      = 'ch-sl-' . wp_unique_id();
    $has_tabs = ! empty( $skater_rows ) && ! empty( $goalie_rows );

    ob_start();
    ?>
    <div class="ch-stat-leaders" id="<?php echo esc_attr( $uid ); ?>">

        <div class="ch-sl-header">
            <span class="ch-sl-title">Stat Leaders</span>
            <a href="<?php echo esc_url( home_url( '/stats/' ) ); ?>" class="ch-sl-season">More Stats →</a>
        </div>

        <?php if ( $has_tabs ) : ?>
        <div class="ch-sl-tabs">
            <button class="ch-sl-tab ch-sl-tab--active" data-panel="skaters" onclick="chSlSwitch(this,'<?php echo esc_js( $uid ); ?>')">Skaters</button>
            <button class="ch-sl-tab" data-panel="goalies" onclick="chSlSwitch(this,'<?php echo esc_js( $uid ); ?>')">Goalies</button>
        </div>
        <?php endif; ?>

        <?php if ( ! empty( $skater_rows ) ) : ?>
        <div class="ch-sl-panel<?php echo ( ! $has_tabs || true ) ? ' ch-sl-panel--active' : ''; ?>" data-panel="skaters">
            <?php foreach ( $skater_rows as $row ) : ?>
            <div class="ch-sl-row">
                <span class="ch-sl-cat"><?php echo esc_html( $row['label'] ); ?></span>
                <div class="ch-sl-player">
                    <div class="ch-sl-name"><?php echo esc_html( $row['name'] ); ?></div>
                    <?php if ( $row['meta'] ) : ?>
                        <div class="ch-sl-meta"><?php echo esc_html( $row['meta'] ); ?></div>
                    <?php endif; ?>
                </div>
                <span class="ch-sl-value"><?php echo esc_html( $row['value'] ); ?></span>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if ( ! empty( $goalie_rows ) ) : ?>
        <div class="ch-sl-panel<?php echo $has_tabs ? '' : ' ch-sl-panel--active'; ?>" data-panel="goalies">
            <?php foreach ( $goalie_rows as $row ) : ?>
            <div class="ch-sl-row">
                <span class="ch-sl-cat"><?php echo esc_html( $row['label'] ); ?></span>
                <div class="ch-sl-player">
                    <div class="ch-sl-name"><?php echo esc_html( $row['name'] ); ?></div>
                    <?php if ( $row['meta'] ) : ?>
                        <div class="ch-sl-meta"><?php echo esc_html( $row['meta'] ); ?></div>
                    <?php endif; ?>
                </div>
                <span class="ch-sl-value"><?php echo esc_html( $row['value'] ); ?></span>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

    </div>
    <?php if ( $has_tabs ) : ?>
    <script>
    if (!window.chSlSwitch) {
        window.chSlSwitch = function(btn, id) {
            var el = document.getElementById(id);
            var panel = btn.getAttribute('data-panel');
            el.querySelectorAll('.ch-sl-tab').forEach(function(t) { t.classList.remove('ch-sl-tab--active'); });
            el.querySelectorAll('.ch-sl-panel').forEach(function(p) { p.classList.remove('ch-sl-panel--active'); });
            btn.classList.add('ch-sl-tab--active');
            var target = el.querySelector('.ch-sl-panel[data-panel="' + panel + '"]');
            if (target) target.classList.add('ch-sl-panel--active');
        };
    }
    </script>
    <?php endif; ?>
    <?php
    return ob_get_clean();
}

/**
 * Build row data for a set of merged players and stat categories.
 */
function ch_sl_build_rows( $players, $categories ) {
    $label_map = array(
        'goals'                 => 'Goals',
        'assists'               => 'Assists',
        'points'                => 'Points',
        'pim'                   => 'PIM',
        'games_played'          => 'GP',
        'plus_minus'            => '+/-',
        'wins'                  => 'Wins',
        'losses'                => 'Losses',
        'goals_against_average' => 'GAA',
        'save_percentage'       => 'SV%',
        'shutouts'              => 'SO',
    );
    $ascending_cats = array( 'goals_against_average' );

    $rows = array();
    foreach ( $categories as $cat ) {
        $ascending = in_array( $cat, $ascending_cats, true );
        $leader    = ch_sl_find_leader( $players, $cat, $ascending );
        if ( ! $leader ) {
            continue;
        }
        $rows[] = array(
            'label' => $label_map[ $cat ] ?? strtoupper( $cat ),
            'name'  => ch_sl_abbreviate_name( $leader['name'] ?? '' ),
            'meta'  => ch_sl_player_meta( $leader ),
            'value' => ch_sl_format_value( $leader['_st'][ $cat ] ?? null, $cat ),
        );
    }
    return $rows;
}

/**
 * Find the player with the highest (or lowest) value for a stat.
 */
function ch_sl_find_leader( $players, $cat, $ascending = false ) {
    $best     = null;
    $best_val = null;
    foreach ( $players as $p ) {
        $val = $p['_st'][ $cat ] ?? null;
        if ( $val === null || $val === '' ) {
            continue;
        }
        $val = (float) $val;
        if ( $best_val === null
            || ( $ascending && $val < $best_val )
            || ( ! $ascending && $val > $best_val )
        ) {
            $best     = $p;
            $best_val = $val;
        }
    }
    return $best;
}

/** "John Morrison" → "J. Morrison" */
function ch_sl_abbreviate_name( $full_name ) {
    $parts = explode( ' ', trim( $full_name ), 2 );
    if ( count( $parts ) === 2 && $parts[0] !== '' ) {
        return strtoupper( substr( $parts[0], 0, 1 ) ) . '. ' . $parts[1];
    }
    return $full_name;
}

/** "C · #24" */
function ch_sl_player_meta( $player ) {
    $parts = array();
    $pos   = trim( $player['pos'] ?? '' );
    $num   = trim( $player['number'] ?? '' );
    if ( $pos ) $parts[] = $pos;
    if ( $num ) $parts[] = '#' . $num;
    return implode( ' · ', $parts );
}

function ch_sl_format_value( $value, $cat ) {
    if ( $value === null || $value === '' ) {
        return '—';
    }
    if ( $cat === 'goals_against_average' ) {
        return number_format( (float) $value, 2 );
    }
    if ( $cat === 'save_percentage' ) {
        $sv = (float) $value;
        return $sv >= 1 ? number_format( $sv, 3 ) : substr( number_format( $sv, 3 ), 1 );
    }
    return (string) (int) $value;
}

function ch_stat_leaders_null_state() {
    return '<div class="ch-stat-leaders ch-stat-leaders--empty">'
        . '<div class="ch-sl-header"><span class="ch-sl-title">Stat Leaders</span></div>'
        . '<div class="ch-sl-null">Stats not available yet.</div>'
        . '</div>';
}
