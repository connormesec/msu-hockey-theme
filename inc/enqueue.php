<?php
/**
 * Enqueue fonts, styles, and scripts
 */

function ch_enqueue_assets() {
    // Google Fonts
    wp_enqueue_style(
        'ch-google-fonts',
        'https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow+Condensed:wght@400;600;700;800&family=Barlow:wght@400;500;600&display=swap',
        array(),
        null
    );

    // Feature stylesheets — load after Divi
    $css_files = array(
        'ch-reset'      => 'css/reset.css',
        'ch-typography'  => 'css/typography.css',
        'ch-header'     => 'css/header.css',
        'ch-hero'       => 'css/hero.css',
        'ch-page-hero'   => 'css/page-hero.css',
        'ch-quick-links' => 'css/quick-links.css',
        'ch-cards'       => 'css/cards.css',
        'ch-roster'           => 'css/roster.css',
        'ch-featured-roster'  => 'css/featured-roster.css',
        'ch-stat-leaders'     => 'css/stat-leaders.css',
        'ch-footer'           => 'css/footer.css',
        'ch-explore'    => 'css/explore.css',
        'ch-responsive' => 'css/responsive.css',
    );

    foreach ( $css_files as $handle => $file ) {
        $path = get_stylesheet_directory() . '/' . $file;
        if ( file_exists( $path ) ) {
            wp_enqueue_style(
                $handle,
                get_stylesheet_directory_uri() . '/' . $file,
                array( 'divi-style' ),
                filemtime( $path )
            );
        }
    }

    // Scripts
    $nav_path = get_stylesheet_directory() . '/js/mobile-nav.js';
    if ( file_exists( $nav_path ) ) {
        wp_enqueue_script(
            'ch-mobile-nav',
            get_stylesheet_directory_uri() . '/js/mobile-nav.js',
            array(),
            filemtime( $nav_path ),
            true
        );
    }

    $sponsors_path = get_stylesheet_directory() . '/js/sponsors-slider.js';
    if ( file_exists( $sponsors_path ) ) {
        wp_enqueue_script(
            'ch-sponsors-slider',
            get_stylesheet_directory_uri() . '/js/sponsors-slider.js',
            array(),
            filemtime( $sponsors_path ),
            true
        );
    }

    // BlueFrame Watch Live player — global CSS/JS required by <blueframe-app>
    wp_enqueue_style( 'blueframe', '//web-app.blueframetech.com/css/app.css' );
    wp_enqueue_script( 'blueframe', '//web-app.blueframetech.com/js/app.js', array(), null, true );
}
add_action( 'wp_enqueue_scripts', 'ch_enqueue_assets', 20 );
