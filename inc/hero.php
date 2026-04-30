<?php
/**
 * Hero Banner System
 * Custom post type with scheduling and [ch_hero] shortcode
 */

// Register Custom Post Type
function ch_register_hero_cpt() {
    register_post_type( 'ch_hero', array(
        'labels' => array(
            'name'               => 'Hero Banners',
            'singular_name'      => 'Hero Banner',
            'add_new'            => 'Add New Banner',
            'add_new_item'       => 'Add New Hero Banner',
            'edit_item'          => 'Edit Hero Banner',
            'all_items'          => 'All Banners',
            'menu_name'          => 'Hero Banners',
        ),
        'public'       => false,
        'show_ui'      => true,
        'show_in_menu' => true,
        'menu_icon'    => 'dashicons-format-image',
        'supports'     => array( 'title' ),
    ) );
}
add_action( 'init', 'ch_register_hero_cpt' );

// Add meta boxes
function ch_hero_meta_boxes() {
    add_meta_box( 'ch_hero_fields', 'Banner Settings', 'ch_hero_fields_html', 'ch_hero', 'normal', 'high' );
    add_meta_box( 'ch_hero_schedule', 'Schedule', 'ch_hero_schedule_html', 'ch_hero', 'side', 'high' );
    add_meta_box( 'ch_hero_usage', 'How to Use', 'ch_hero_usage_html', 'ch_hero', 'side', 'default' );
}
add_action( 'add_meta_boxes', 'ch_hero_meta_boxes' );

// Banner Settings meta box
function ch_hero_fields_html( $post ) {
    wp_nonce_field( 'ch_hero_save', 'ch_hero_nonce' );
    $fields = array(
        'season_label'  => get_post_meta( $post->ID, '_ch_hero_season_label', true ),
        'title_line_1'  => get_post_meta( $post->ID, '_ch_hero_title_line_1', true ),
        'title_line_2'  => get_post_meta( $post->ID, '_ch_hero_title_line_2', true ),
        'subtitle'      => get_post_meta( $post->ID, '_ch_hero_subtitle', true ),
        'btn1_text'     => get_post_meta( $post->ID, '_ch_hero_btn1_text', true ),
        'btn1_url'      => get_post_meta( $post->ID, '_ch_hero_btn1_url', true ),
        'btn2_text'     => get_post_meta( $post->ID, '_ch_hero_btn2_text', true ),
        'btn2_url'      => get_post_meta( $post->ID, '_ch_hero_btn2_url', true ),
        'btn3_text'     => get_post_meta( $post->ID, '_ch_hero_btn3_text', true ),
        'btn3_url'      => get_post_meta( $post->ID, '_ch_hero_btn3_url', true ),
        'ranking'       => get_post_meta( $post->ID, '_ch_hero_ranking', true ),
        'ranking_label' => get_post_meta( $post->ID, '_ch_hero_ranking_label', true ),
        'bg_image'      => get_post_meta( $post->ID, '_ch_hero_bg_image', true ),
        'snow_enabled'  => get_post_meta( $post->ID, '_ch_hero_snow_enabled', true ),
    );
    ?>
    <table class="form-table">
        <tr>
            <th><label for="ch_hero_season_label">Season Badge</label></th>
            <td>
                <input type="text" id="ch_hero_season_label" name="ch_hero_season_label" value="<?php echo esc_attr( $fields['season_label'] ); ?>" class="regular-text" placeholder="e.g. 2025–26 ACHA D1 Season">
                <p class="description">Small badge above the title with a pulsing dot.</p>
            </td>
        </tr>
        <tr>
            <th><label for="ch_hero_title_line_1">Title Line 1 (outline)</label></th>
            <td>
                <input type="text" id="ch_hero_title_line_1" name="ch_hero_title_line_1" value="<?php echo esc_attr( $fields['title_line_1'] ); ?>" class="regular-text" placeholder="e.g. BOBCAT">
                <p class="description">Renders as a gold-outlined transparent stroke.</p>
            </td>
        </tr>
        <tr>
            <th><label for="ch_hero_title_line_2">Title Line 2 (solid gold)</label></th>
            <td>
                <input type="text" id="ch_hero_title_line_2" name="ch_hero_title_line_2" value="<?php echo esc_attr( $fields['title_line_2'] ); ?>" class="regular-text" placeholder="e.g. HOCKEY">
                <p class="description">Renders as solid bright gold fill.</p>
            </td>
        </tr>
        <tr>
            <th><label for="ch_hero_subtitle">Subtitle</label></th>
            <td><input type="text" id="ch_hero_subtitle" name="ch_hero_subtitle" value="<?php echo esc_attr( $fields['subtitle'] ); ?>" class="regular-text" placeholder="e.g. Montana State University · Bozeman, MT · Est. 1973"></td>
        </tr>
        <tr>
            <th><label for="ch_hero_btn1_text">Button 1 — Primary (gold)</label></th>
            <td>
                <input type="text" id="ch_hero_btn1_text" name="ch_hero_btn1_text" value="<?php echo esc_attr( $fields['btn1_text'] ); ?>" class="regular-text" placeholder="e.g. View Schedule" style="margin-bottom:4px;">
                <input type="text" id="ch_hero_btn1_url" name="ch_hero_btn1_url" value="<?php echo esc_attr( $fields['btn1_url'] ); ?>" class="regular-text" placeholder="/schedule/ or https://example.com">
            </td>
        </tr>
        <tr>
            <th><label for="ch_hero_btn2_text">Button 2 — Ghost</label></th>
            <td>
                <input type="text" id="ch_hero_btn2_text" name="ch_hero_btn2_text" value="<?php echo esc_attr( $fields['btn2_text'] ); ?>" class="regular-text" placeholder="e.g. Meet the Team" style="margin-bottom:4px;">
                <input type="text" id="ch_hero_btn2_url" name="ch_hero_btn2_url" value="<?php echo esc_attr( $fields['btn2_url'] ); ?>" class="regular-text" placeholder="/roster/ or https://example.com">
            </td>
        </tr>
        <tr>
            <th><label for="ch_hero_btn3_text">Button 3 — Ghost</label></th>
            <td>
                <input type="text" id="ch_hero_btn3_text" name="ch_hero_btn3_text" value="<?php echo esc_attr( $fields['btn3_text'] ); ?>" class="regular-text" placeholder="e.g. Watch Live" style="margin-bottom:4px;">
                <input type="text" id="ch_hero_btn3_url" name="ch_hero_btn3_url" value="<?php echo esc_attr( $fields['btn3_url'] ); ?>" class="regular-text" placeholder="/watch/ or https://example.com">
            </td>
        </tr>
        <tr>
            <th><label for="ch_hero_ranking">Ranking</label></th>
            <td>
                <input type="text" id="ch_hero_ranking" name="ch_hero_ranking" value="<?php echo esc_attr( $fields['ranking'] ); ?>" class="small-text" placeholder="#4">
                <input type="text" id="ch_hero_ranking_label" name="ch_hero_ranking_label" value="<?php echo esc_attr( $fields['ranking_label'] ); ?>" class="regular-text" placeholder="ACHA D1" style="margin-left:8px;">
                <p class="description">Optional ranking stat shown in the right panel. Wins/losses are pulled automatically from Puck Press.</p>
            </td>
        </tr>
        <tr>
            <th><label>Background Image</label></th>
            <td>
                <input type="hidden" id="ch_hero_bg_image" name="ch_hero_bg_image" value="<?php echo esc_attr( $fields['bg_image'] ); ?>">
                <div id="ch-hero-bg-preview" style="margin-bottom:8px;">
                    <?php if ( $fields['bg_image'] ) : ?>
                        <img src="<?php echo esc_url( $fields['bg_image'] ); ?>" style="max-width:300px;height:auto;">
                    <?php endif; ?>
                </div>
                <button type="button" class="button" id="ch-hero-bg-upload">Choose Image</button>
                <button type="button" class="button" id="ch-hero-bg-remove" <?php echo $fields['bg_image'] ? '' : 'style="display:none"'; ?>>Remove</button>
                <p class="description">Full-bleed background image. The navy gradient overlays on top for text contrast.</p>
            </td>
        </tr>
        <tr>
            <th><label for="ch_hero_snow_enabled">Snow Effect</label></th>
            <td>
                <label>
                    <input type="checkbox" id="ch_hero_snow_enabled" name="ch_hero_snow_enabled" value="1" <?php checked( $fields['snow_enabled'], '1' ); ?>>
                    Enable falling snow animation
                </label>
                <p class="description">Disabled automatically on mobile. Best used with a winter/outdoor background image.</p>
            </td>
        </tr>
    </table>
    <script>
    jQuery(function($){
        var frame;
        $('#ch-hero-bg-upload').on('click', function(e){
            e.preventDefault();
            if (frame) { frame.open(); return; }
            frame = wp.media({ title: 'Select Background Image', multiple: false });
            frame.on('select', function(){
                var url = frame.state().get('selection').first().toJSON().url;
                $('#ch_hero_bg_image').val(url);
                $('#ch-hero-bg-preview').html('<img src="'+url+'" style="max-width:300px;height:auto;">');
                $('#ch-hero-bg-remove').show();
            });
            frame.open();
        });
        $('#ch-hero-bg-remove').on('click', function(){
            $('#ch_hero_bg_image').val('');
            $('#ch-hero-bg-preview').html('');
            $(this).hide();
        });
    });
    </script>
    <?php
}

// Schedule meta box
function ch_hero_schedule_html( $post ) {
    $start = get_post_meta( $post->ID, '_ch_hero_start_date', true );
    $end   = get_post_meta( $post->ID, '_ch_hero_end_date', true );
    $is_default = get_post_meta( $post->ID, '_ch_hero_is_default', true );
    ?>
    <p>
        <label><input type="checkbox" name="ch_hero_is_default" value="1" <?php checked( $is_default, '1' ); ?>> <strong>Default Banner</strong></label>
        <br><span class="description">Shows when no scheduled banner is active.</span>
    </p>
    <p>
        <label for="ch_hero_start_date"><strong>Start Date</strong></label><br>
        <input type="date" id="ch_hero_start_date" name="ch_hero_start_date" value="<?php echo esc_attr( $start ); ?>">
    </p>
    <p>
        <label for="ch_hero_end_date"><strong>End Date</strong></label><br>
        <input type="date" id="ch_hero_end_date" name="ch_hero_end_date" value="<?php echo esc_attr( $end ); ?>">
    </p>
    <p class="description">Leave dates empty for the default banner. Scheduled banners override the default between these dates.</p>
    <?php
}

// Usage docs meta box
function ch_hero_usage_html() {
    ?>
    <p><strong>Shortcode:</strong></p>
    <code style="display:block;padding:8px;background:#f0f0f1;margin-bottom:12px;font-size:13px;">[ch_hero]</code>
    <p>Paste this into a <strong>Divi Code Module</strong> or <strong>Text Module</strong> on any page.</p>
    <hr>
    <p><strong>How scheduling works:</strong></p>
    <ol style="margin-left:16px;">
        <li>Create a banner and check <strong>Default Banner</strong> — this is your fallback.</li>
        <li>For events (tryouts, camps, etc.), create a new banner with <strong>Start/End Dates</strong>.</li>
        <li>The scheduled banner automatically takes over between those dates, then reverts to the default.</li>
    </ol>
    <hr>
    <p><strong>Tips:</strong></p>
    <ul style="margin-left:16px;">
        <li>Only one banner can be the default.</li>
        <li>If multiple scheduled banners overlap, the most recent start date wins.</li>
        <li>Leave the background image empty for the dark blue gradient.</li>
    </ul>
    <?php
}

// Enqueue media uploader on hero edit screen
function ch_hero_admin_scripts( $hook ) {
    global $post_type;
    if ( $post_type === 'ch_hero' && in_array( $hook, array( 'post.php', 'post-new.php' ) ) ) {
        wp_enqueue_media();
    }
}
add_action( 'admin_enqueue_scripts', 'ch_hero_admin_scripts' );

// Save meta
function ch_hero_save_meta( $post_id ) {
    if ( ! isset( $_POST['ch_hero_nonce'] ) || ! wp_verify_nonce( $_POST['ch_hero_nonce'], 'ch_hero_save' ) ) return;
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    $text_fields = array(
        'ch_hero_season_label'  => '_ch_hero_season_label',
        'ch_hero_title_line_1'  => '_ch_hero_title_line_1',
        'ch_hero_title_line_2'  => '_ch_hero_title_line_2',
        'ch_hero_subtitle'      => '_ch_hero_subtitle',
        'ch_hero_btn1_text'     => '_ch_hero_btn1_text',
        'ch_hero_btn2_text'     => '_ch_hero_btn2_text',
        'ch_hero_btn3_text'     => '_ch_hero_btn3_text',
        'ch_hero_ranking'       => '_ch_hero_ranking',
        'ch_hero_ranking_label' => '_ch_hero_ranking_label',
        'ch_hero_start_date'    => '_ch_hero_start_date',
        'ch_hero_end_date'      => '_ch_hero_end_date',
    );

    foreach ( $text_fields as $input => $meta_key ) {
        $value = isset( $_POST[ $input ] ) ? sanitize_text_field( $_POST[ $input ] ) : '';
        update_post_meta( $post_id, $meta_key, $value );
    }

    $url_fields = array(
        'ch_hero_btn1_url' => '_ch_hero_btn1_url',
        'ch_hero_btn2_url' => '_ch_hero_btn2_url',
        'ch_hero_btn3_url' => '_ch_hero_btn3_url',
        'ch_hero_bg_image' => '_ch_hero_bg_image',
    );
    foreach ( $url_fields as $input => $meta_key ) {
        $value = isset( $_POST[ $input ] ) ? esc_url_raw( $_POST[ $input ] ) : '';
        update_post_meta( $post_id, $meta_key, $value );
    }

    // Snow checkbox
    update_post_meta( $post_id, '_ch_hero_snow_enabled', isset( $_POST['ch_hero_snow_enabled'] ) ? '1' : '' );

    // Default checkbox — only one banner can be default
    $is_default = isset( $_POST['ch_hero_is_default'] ) ? '1' : '';
    if ( $is_default ) {
        $others = get_posts( array(
            'post_type'   => 'ch_hero',
            'numberposts' => -1,
            'exclude'     => array( $post_id ),
            'meta_key'    => '_ch_hero_is_default',
            'meta_value'  => '1',
        ) );
        foreach ( $others as $other ) {
            update_post_meta( $other->ID, '_ch_hero_is_default', '' );
        }
    }
    update_post_meta( $post_id, '_ch_hero_is_default', $is_default );
}
add_action( 'save_post_ch_hero', 'ch_hero_save_meta' );

// Get the active hero banner
function ch_get_active_hero() {
    $today = current_time( 'Y-m-d' );

    // Look for a scheduled banner active today
    $scheduled = get_posts( array(
        'post_type'   => 'ch_hero',
        'numberposts' => 1,
        'post_status' => 'publish',
        'meta_query'  => array(
            'relation' => 'AND',
            array( 'key' => '_ch_hero_start_date', 'value' => $today, 'compare' => '<=', 'type' => 'DATE' ),
            array( 'key' => '_ch_hero_end_date',   'value' => $today, 'compare' => '>=', 'type' => 'DATE' ),
        ),
        'orderby'  => 'meta_value',
        'meta_key' => '_ch_hero_start_date',
        'order'    => 'DESC',
    ) );

    if ( $scheduled ) return $scheduled[0];

    // Fall back to default banner
    $default = get_posts( array(
        'post_type'   => 'ch_hero',
        'numberposts' => 1,
        'post_status' => 'publish',
        'meta_key'    => '_ch_hero_is_default',
        'meta_value'  => '1',
    ) );

    return $default ? $default[0] : null;
}

// Pull W/L record from Puck Press, cached for 5 minutes.
function ch_hero_get_record() {
    $cached = get_transient( 'ch_hero_record' );
    if ( $cached !== false ) return $cached;

    $class_file = WP_PLUGIN_DIR . '/puck-press/includes/shortcodes/class-puck-press-data-shortcodes.php';
    if ( ! class_exists( 'Puck_Press_Data_Shortcodes' ) ) {
        if ( file_exists( $class_file ) ) {
            require_once $class_file;
        } else {
            return array( 'W' => 0, 'L' => 0 );
        }
    }

    global $wpdb;
    $table       = $wpdb->prefix . 'pp_schedules';
    $schedule_id = (int) $wpdb->get_var( "SELECT id FROM $table WHERE is_main = 1 LIMIT 1" );
    if ( ! $schedule_id ) {
        $schedule_id = (int) $wpdb->get_var( "SELECT id FROM $table ORDER BY id ASC LIMIT 1" );
    }
    if ( ! $schedule_id ) {
        return array( 'W' => 0, 'L' => 0 );
    }

    $data   = new Puck_Press_Data_Shortcodes();
    $games  = $data->get_completed_games( $schedule_id );
    $wins   = 0;
    $losses = 0;

    foreach ( $games as $game ) {
        $result = $data->derive_result( $game );
        if ( $result === 'W' )                 $wins++;
        elseif ( $result === 'L' || $result === 'OTL' ) $losses++;
    }

    $record = array( 'W' => $wins, 'L' => $losses );
    set_transient( 'ch_hero_record', $record, 5 * MINUTE_IN_SECONDS );
    return $record;
}

// [ch_hero] shortcode
function ch_hero_shortcode() {
    $hero = ch_get_active_hero();
    if ( ! $hero ) return '';

    $id            = $hero->ID;
    $season_label  = get_post_meta( $id, '_ch_hero_season_label', true );
    if ( ! $season_label ) {
        $season_label = get_post_meta( $id, '_ch_hero_pre_title', true ); // legacy fallback
    }
    $line1         = get_post_meta( $id, '_ch_hero_title_line_1', true );
    $line2         = get_post_meta( $id, '_ch_hero_title_line_2', true );
    $subtitle      = get_post_meta( $id, '_ch_hero_subtitle', true );
    $btn1_t        = get_post_meta( $id, '_ch_hero_btn1_text', true );
    $btn1_u        = get_post_meta( $id, '_ch_hero_btn1_url', true );
    $btn2_t        = get_post_meta( $id, '_ch_hero_btn2_text', true );
    $btn2_u        = get_post_meta( $id, '_ch_hero_btn2_url', true );
    $btn3_t        = get_post_meta( $id, '_ch_hero_btn3_text', true );
    $btn3_u        = get_post_meta( $id, '_ch_hero_btn3_url', true );
    $ranking       = get_post_meta( $id, '_ch_hero_ranking', true );
    $ranking_label = get_post_meta( $id, '_ch_hero_ranking_label', true );
    $bg_image      = get_post_meta( $id, '_ch_hero_bg_image', true );
    $snow_enabled  = get_post_meta( $id, '_ch_hero_snow_enabled', true );

    $record = ch_hero_get_record();
    $wins   = $record['W'];
    $losses = $record['L'];

    $section_class = 'ch-hero' . ( $bg_image ? ' ch-hero-has-image' : '' );

    ob_start();
    ?>
    <section class="<?php echo esc_attr( $section_class ); ?>">

        <?php if ( $bg_image ) : ?>
        <div class="ch-hero-bg-img" style="background-image:url('<?php echo esc_url( $bg_image ); ?>');" aria-hidden="true"></div>
        <?php endif; ?>

        <?php if ( $snow_enabled ) : ?>
        <canvas class="ch-hero-snow" aria-hidden="true"></canvas>
        <?php endif; ?>
        <div class="ch-hero-overlay" aria-hidden="true"></div>
        <?php if ( $snow_enabled ) : ?>
        <script>
        (function(){
            var cs = document.currentScript;
            function init() {
                if (window.innerWidth <= 820) return;
                var canvas = cs ? cs.previousElementSibling.previousElementSibling : document.querySelector('.ch-hero-snow');
                if (!canvas || !canvas.getContext) return;
                var hero = canvas.closest('.ch-hero');
                if (!hero) return;
                canvas.width  = hero.offsetWidth;
                canvas.height = hero.offsetHeight;
                var ctx = canvas.getContext('2d');
                var flakes = [];
                var count = Math.round(Math.max(300, Math.min(3000, (canvas.width / 1920) * 3000)));
                for (var i = 0; i < count; i++) {
                    flakes.push({
                        x:       Math.random() * canvas.width,
                        y:       Math.random() * canvas.height,
                        r:       Math.random() * 1.0 + 0.3,
                        speed:   Math.random() * 1.2 + 0.6,
                        drift:   (Math.random() - 0.5) * 0.4,
                        opacity: Math.random() * 0.45 + 0.35
                    });
                }
                var raf;
                function draw() {
                    ctx.clearRect(0, 0, canvas.width, canvas.height);
                    for (var j = 0; j < flakes.length; j++) {
                        var f = flakes[j];
                        ctx.beginPath();
                        ctx.arc(f.x, f.y, f.r, 0, Math.PI * 2);
                        var yFade = f.y < canvas.height * 0.5 ? 1 : Math.max(0, 1 - (f.y - canvas.height * 0.5) / (canvas.height * 0.5));
                        ctx.fillStyle = 'rgba(255,255,255,' + (f.opacity * yFade) + ')';
                        ctx.fill();
                        f.y += f.speed;
                        f.x += f.drift;
                        if (f.y > canvas.height + 2) { f.y = -2; f.x = Math.random() * canvas.width; }
                        if (f.x > canvas.width  + 2) { f.x = -2; }
                        if (f.x < -2)                { f.x = canvas.width + 2; }
                    }
                    raf = requestAnimationFrame(draw);
                }
                draw();
                window.addEventListener('resize', function(){
                    cancelAnimationFrame(raf);
                    canvas.width  = hero.offsetWidth;
                    canvas.height = hero.offsetHeight;
                    draw();
                });
            }
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', init);
            } else {
                init();
            }
        })();
        </script>
        <?php endif; ?>

        <div class="ch-hero-inner">

            <div class="ch-hero-left">

                <?php if ( $season_label ) : ?>
                <div class="ch-hero-badge">
                    <?php echo esc_html( $season_label ); ?>
                </div>
                <?php endif; ?>

                <?php if ( $line1 || $line2 ) : ?>
                <h1 class="ch-hero-title">
                    <?php if ( $line1 ) : ?>
                    <span class="ch-hero-title-outline"><?php echo esc_html( $line1 ); ?></span>
                    <?php endif; ?>
                    <?php if ( $line2 ) : ?>
                    <span class="ch-hero-title-solid"><?php echo esc_html( $line2 ); ?></span>
                    <?php endif; ?>
                </h1>
                <?php endif; ?>

                <?php if ( $subtitle ) : ?>
                <p class="ch-hero-subtitle"><?php echo esc_html( $subtitle ); ?></p>
                <?php endif; ?>

                <div class="ch-hero-rule"></div>

                <?php if ( $btn1_t || $btn2_t || $btn3_t ) : ?>
                <div class="ch-hero-buttons">
                    <?php if ( $btn1_t ) : ?>
                    <a href="<?php echo esc_url( $btn1_u ); ?>" class="ch-btn-primary"><?php echo esc_html( $btn1_t ); ?></a>
                    <?php endif; ?>
                    <?php if ( $btn2_t ) : ?>
                    <a href="<?php echo esc_url( $btn2_u ); ?>" class="ch-btn-ghost"><?php echo esc_html( $btn2_t ); ?></a>
                    <?php endif; ?>
                    <?php if ( $btn3_t ) : ?>
                    <a href="<?php echo esc_url( $btn3_u ); ?>" class="ch-btn-ghost"><?php echo esc_html( $btn3_t ); ?></a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

            </div>

            <?php if ( $wins > 0 ) : ?>
            <div class="ch-hero-stats" aria-label="Season record">
                <div class="ch-hero-stat">
                    <span class="ch-stat-num"><?php echo esc_html( $wins ); ?></span>
                    <span class="ch-stat-label">WINS</span>
                </div>
                <div class="ch-hero-stat">
                    <span class="ch-stat-num"><?php echo esc_html( $losses ); ?></span>
                    <span class="ch-stat-label">LOSSES</span>
                </div>
                <?php if ( $ranking ) : ?>
                <div class="ch-hero-stat">
                    <span class="ch-stat-num"><?php echo esc_html( $ranking ); ?></span>
                    <span class="ch-stat-label"><?php echo esc_html( $ranking_label ? $ranking_label : 'RANKING' ); ?></span>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>

        </div>
    </section>
    <?php
    return ob_get_clean();
}
add_shortcode( 'ch_hero', 'ch_hero_shortcode' );

// Admin columns to show schedule status
function ch_hero_admin_columns( $columns ) {
    $new = array();
    foreach ( $columns as $key => $val ) {
        $new[ $key ] = $val;
        if ( $key === 'title' ) {
            $new['ch_schedule'] = 'Schedule';
            $new['ch_status']   = 'Status';
        }
    }
    return $new;
}
add_filter( 'manage_ch_hero_posts_columns', 'ch_hero_admin_columns' );

function ch_hero_admin_coluch_data( $column, $post_id ) {
    $today = current_time( 'Y-m-d' );
    if ( $column === 'ch_schedule' ) {
        $is_default = get_post_meta( $post_id, '_ch_hero_is_default', true );
        $start      = get_post_meta( $post_id, '_ch_hero_start_date', true );
        $end        = get_post_meta( $post_id, '_ch_hero_end_date', true );
        if ( $is_default ) {
            echo '<strong>Default</strong>';
        } elseif ( $start && $end ) {
            echo esc_html( $start ) . ' &mdash; ' . esc_html( $end );
        } else {
            echo '&mdash;';
        }
    }
    if ( $column === 'ch_status' ) {
        $is_default = get_post_meta( $post_id, '_ch_hero_is_default', true );
        $start      = get_post_meta( $post_id, '_ch_hero_start_date', true );
        $end        = get_post_meta( $post_id, '_ch_hero_end_date', true );
        if ( $start && $end && $today >= $start && $today <= $end ) {
            echo '<span style="color:#4caf50;font-weight:bold;">Active Now</span>';
        } elseif ( $start && $today < $start ) {
            echo '<span style="color:#ff9800;">Upcoming</span>';
        } elseif ( $end && $today > $end ) {
            echo '<span style="color:#999;">Expired</span>';
        } elseif ( $is_default ) {
            echo '<span style="color:#003DA5;font-weight:bold;">Default (Fallback)</span>';
        } else {
            echo '&mdash;';
        }
    }
}
add_action( 'manage_ch_hero_posts_custom_column', 'ch_hero_admin_coluch_data', 10, 2 );
