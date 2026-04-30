<?php
/**
 * Page Hero Banner
 * [ch_page_hero] shortcode — dark navy banner with breadcrumbs, catchphrase title, and subtitle.
 *
 * Usage:
 *   [ch_page_hero]
 *   [ch_page_hero catchphrase="Meet the|*Bobcats*" subtitle="2025–26 Players & Staff"]
 *   [ch_page_hero catchphrase="2025–26|*Schedule*" subtitle="ACHA Division II · MWCHL" bg="https://example.com/arena.jpg"]
 *
 * catchphrase: main h1 text. Use *word* for gold, | for line break.
 * subtitle: small text below h1. Omit to hide.
 * title: overrides the page title used in ghost text and breadcrumb last item.
 */

function ch_parse_catchphrase( $text ) {
    $text = str_replace( '|', '<br>', $text );
    $text = preg_replace( '/\*([^*]+)\*/', '<em>$1</em>', $text );
    return $text;
}

function ch_page_hero_shortcode( $atts ) {
    $atts = shortcode_atts( array(
        'title'       => '',
        'catchphrase' => '',
        'subtitle'    => '',
        'bg'          => '',
        'snow'        => '0',
        'home_label'  => 'Home',
        'home_url'    => '/',
    ), $atts );

    $page_id    = get_queried_object_id();
    $post_obj   = $page_id ? get_post( $page_id ) : get_post();
    $page_title = ! empty( $atts['title'] ) ? $atts['title'] : get_the_title( $page_id );

    // Build breadcrumbs — prefer Main Nav structure, fall back to post hierarchy
    $crumbs   = array();
    $crumbs[] = array( 'label' => $atts['home_label'], 'url' => $atts['home_url'] );

    $menu_ancestors = function_exists( 'ch_get_menu_ancestors' ) ? ch_get_menu_ancestors() : array();

    if ( ! empty( $menu_ancestors ) ) {
        foreach ( $menu_ancestors as $ancestor ) {
            $crumbs[] = array( 'label' => $ancestor['title'], 'url' => $ancestor['url'] );
        }
    } elseif ( $post_obj ) {
        $post_type = get_post_type( $post_obj );

        if ( $post_type && ! in_array( $post_type, array( 'page', 'post' ), true ) ) {
            $cpt_slugs = ch_config( 'cpt_slugs', array() );
            if ( in_array( $post_type, $cpt_slugs, true ) ) {
                $crumbs[] = array(
                    'label' => 'News',
                    'url'   => home_url( ch_config( 'news_slug', '/news/' ) ),
                );
            } else {
                $type_obj = get_post_type_object( $post_type );
                if ( $type_obj ) {
                    $crumbs[] = array(
                        'label' => $type_obj->labels->name,
                        'url'   => get_post_type_archive_link( $post_type ),
                    );
                }
            }
        }

        $ancestors = get_post_ancestors( $post_obj );
        if ( ! empty( $ancestors ) ) {
            foreach ( array_reverse( $ancestors ) as $ancestor_id ) {
                $crumbs[] = array(
                    'label' => get_the_title( $ancestor_id ),
                    'url'   => get_permalink( $ancestor_id ),
                );
            }
        }
    }

    // Truncate current page label if too long for breadcrumbs
    $crumb_label = $page_title;
    if ( str_word_count( $crumb_label ) > 4 ) {
        $words       = explode( ' ', $crumb_label );
        $crumb_label = implode( ' ', array_slice( $words, 0, 4 ) ) . '…';
    }
    $crumbs[] = array( 'label' => $crumb_label, 'url' => '' );

    $bg_url      = ! empty( $atts['bg'] ) ? esc_url( $atts['bg'] ) : '';
    $bg_style    = $bg_url ? ' style="background-image:url(' . $bg_url . ')"' : '';
    $wrapper_cls = 'ch-ph-main' . ( $bg_url ? ' ch-ph-has-bg' : '' );

    $catchphrase_html = ! empty( $atts['catchphrase'] )
        ? ch_parse_catchphrase( $atts['catchphrase'] )
        : esc_html( $page_title );

    ob_start();
    ?>
    <div class="<?php echo esc_attr( $wrapper_cls ); ?>"<?php echo $bg_style; ?>>
        <?php if ( ! empty( $atts['snow'] ) && $atts['snow'] !== '0' ) : ?>
        <canvas class="ch-ph-snow" aria-hidden="true"></canvas>
        <?php endif; ?>
        <div class="ch-ph-inner">
            <nav class="ch-ph-breadcrumb" aria-label="Breadcrumb">
                <?php foreach ( $crumbs as $i => $crumb ) : ?>
                    <?php if ( $i > 0 ) : ?>
                        <span class="sep">›</span>
                    <?php endif; ?>
                    <?php if ( ! empty( $crumb['url'] ) ) : ?>
                        <a href="<?php echo esc_url( $crumb['url'] ); ?>"><?php echo esc_html( $crumb['label'] ); ?></a>
                    <?php else : ?>
                        <span class="current"><?php echo esc_html( $crumb['label'] ); ?></span>
                    <?php endif; ?>
                <?php endforeach; ?>
            </nav>
            <h1 class="ch-ph-title"><?php echo wp_kses( $catchphrase_html, array( 'em' => array(), 'br' => array() ) ); ?></h1>
            <?php if ( ! empty( $atts['subtitle'] ) ) : ?>
                <p class="ch-ph-sub"><?php echo esc_html( $atts['subtitle'] ); ?></p>
            <?php endif; ?>
        </div>
    </div>
    <?php if ( ! empty( $atts['snow'] ) && $atts['snow'] !== '0' ) : ?>
    <script>
    (function(){
        var cs = document.currentScript;
        function init() {
            if (window.innerWidth <= 820) return;
            var hero = cs ? cs.previousElementSibling : document.querySelector('.ch-ph-main');
            var canvas = hero ? hero.querySelector('.ch-ph-snow') : null;
            if (!canvas || !canvas.getContext) return;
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
    <?php
    return ob_get_clean();
}
add_shortcode( 'ch_page_hero', 'ch_page_hero_shortcode' );
