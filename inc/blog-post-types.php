<?php
/**
 * Include custom post types in Divi Blog module queries.
 *
 * Works with both Divi 4 (legacy Blog module) and Divi 5 (block-based Blog module) —
 * D5 retained the `et_builder_blog_query` filter in its frontend render path.
 *
 * CPT slugs are defined in config.php under 'cpt_slugs'.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Frontend render path (Divi 4 + Divi 5).
 */
function ch_divi_blog_multi_types( $query, $attrs ) {
    $cpt_slugs = ch_config( 'cpt_slugs', array() );
    if ( empty( $cpt_slugs ) ) {
        return $query;
    }

    $types = array_merge( array( 'post' ), $cpt_slugs );
    $query->set( 'post_type', $types );
    $query->query( $query->query_vars );
    return $query;
}
add_filter( 'et_builder_blog_query', 'ch_divi_blog_multi_types', 10, 2 );

/**
 * Visual Builder preview path (Divi 5 REST endpoint).
 *
 * The D5 Blog REST controller builds its own WP_Query without applying
 * `et_builder_blog_query`, so the builder preview would otherwise only show
 * the single post_type selected in the module. We scope a `pre_get_posts`
 * hook to the D5 module-library REST route so the preview matches frontend.
 */
function ch_divi_blog_multi_types_rest( $query ) {
    if ( ! defined( 'REST_REQUEST' ) || ! REST_REQUEST ) {
        return;
    }

    $route = isset( $GLOBALS['wp']->query_vars['rest_route'] ) ? $GLOBALS['wp']->query_vars['rest_route'] : '';
    if ( false === strpos( $route, '/module-data/blog/posts' ) ) {
        return;
    }

    $cpt_slugs = ch_config( 'cpt_slugs', array() );
    if ( empty( $cpt_slugs ) ) {
        return;
    }

    $types = array_merge( array( 'post' ), $cpt_slugs );
    $query->set( 'post_type', $types );
}
add_action( 'pre_get_posts', 'ch_divi_blog_multi_types_rest' );
