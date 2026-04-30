<?php
// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;

// BEGIN ENQUEUE PARENT ACTION
// AUTO GENERATED - Do not modify or remove comment markers above or below:

if ( !function_exists( 'chld_thm_cfg_locale_css' ) ):
    function chld_thm_cfg_locale_css( $uri ){
        if ( empty( $uri ) && is_rtl() && file_exists( get_template_directory() . '/rtl.css' ) )
            $uri = get_template_directory_uri() . '/rtl.css';
        return $uri;
    }
endif;
add_filter( 'locale_stylesheet_uri', 'chld_thm_cfg_locale_css' );

// END ENQUEUE PARENT ACTION

// Load team configuration
$GLOBALS['ch_config'] = require get_stylesheet_directory() . '/config.php';

/**
 * Helper to read config values.
 */
function ch_config( $key, $default = '' ) {
    return $GLOBALS['ch_config'][ $key ] ?? $default;
}

// Load feature modules
require_once get_stylesheet_directory() . '/inc/enqueue.php';
require_once get_stylesheet_directory() . '/inc/header.php';
require_once get_stylesheet_directory() . '/inc/hero.php';
require_once get_stylesheet_directory() . '/inc/footer.php';
require_once get_stylesheet_directory() . '/inc/page-hero.php';
require_once get_stylesheet_directory() . '/inc/quick-links.php';
require_once get_stylesheet_directory() . '/inc/roster.php';
require_once get_stylesheet_directory() . '/inc/featured-roster.php';
require_once get_stylesheet_directory() . '/inc/stat-leaders.php';
require_once get_stylesheet_directory() . '/inc/latest-news.php';
require_once get_stylesheet_directory() . '/inc/breadcrumbs.php';
require_once get_stylesheet_directory() . '/inc/loader.php';
require_once get_stylesheet_directory() . '/inc/blog-post-types.php';
require_once get_stylesheet_directory() . '/inc/sponsors-admin.php';
