<?php
/**
 * Breadcrumbs Shortcode — [ch_breadcrumbs]
 * Builds path from WordPress page hierarchy (parent/child relationships).
 */

function ch_breadcrumbs_shortcode() {
    if ( is_front_page() ) return '';

    $crumbs = array();
    $crumbs[] = '<a href="' . esc_url( home_url( '/' ) ) . '">Home</a>';

    // Try to build breadcrumbs from the Main Nav menu structure
    $menu_ancestors = ch_get_menu_ancestors();

    if ( $menu_ancestors ) {
        foreach ( $menu_ancestors as $ancestor ) {
            $crumbs[] = '<a href="' . esc_url( $ancestor['url'] ) . '">' . esc_html( $ancestor['title'] ) . '</a>';
        }
        $crumbs[] = '<span class="ch-crumb-current">' . esc_html( get_the_title() ) . '</span>';
    } elseif ( is_page() ) {
        global $post;
        $ancestors = array_reverse( get_post_ancestors( $post ) );
        foreach ( $ancestors as $ancestor_id ) {
            $crumbs[] = '<a href="' . esc_url( get_permalink( $ancestor_id ) ) . '">' . esc_html( get_the_title( $ancestor_id ) ) . '</a>';
        }
        $crumbs[] = '<span class="ch-crumb-current">' . esc_html( get_the_title() ) . '</span>';
    } elseif ( is_single() ) {
        $categories = get_the_category();
        if ( $categories ) {
            $cat = $categories[0];
            $crumbs[] = '<a href="' . esc_url( get_category_link( $cat->term_id ) ) . '">' . esc_html( $cat->name ) . '</a>';
        }
        $crumbs[] = '<span class="ch-crumb-current">' . esc_html( get_the_title() ) . '</span>';
    } elseif ( is_category() ) {
        $crumbs[] = '<span class="ch-crumb-current">' . esc_html( single_cat_title( '', false ) ) . '</span>';
    } elseif ( is_search() ) {
        $crumbs[] = '<span class="ch-crumb-current">Search Results</span>';
    } elseif ( is_404() ) {
        $crumbs[] = '<span class="ch-crumb-current">Not Found</span>';
    }

    return '<nav class="ch-breadcrumbs" aria-label="Breadcrumb"><span class="ch-crumb-trail">' . implode( ' <span class="ch-crumb-sep" aria-hidden="true">›</span> ', $crumbs ) . '</span></nav>';
}

/**
 * Walk the "Main Nav" menu tree to find ancestors of the current page.
 * Returns array of [ 'title' => ..., 'url' => ... ] from top-level down,
 * or empty array if the current page isn't in the menu.
 */
function ch_get_menu_ancestors() {
    $locations = get_nav_menu_locations();
    $menu_id   = false;

    // Try to find by menu location first, fall back to menu name
    if ( isset( $locations['primary-menu'] ) ) {
        $menu_id = $locations['primary-menu'];
    } elseif ( isset( $locations['primary'] ) ) {
        $menu_id = $locations['primary'];
    }
    if ( ! $menu_id ) {
        $menu_obj = wp_get_nav_menu_object( 'Main Nav' );
        if ( $menu_obj ) $menu_id = $menu_obj->term_id;
    }
    if ( ! $menu_id ) return array();

    $items = wp_get_nav_menu_items( $menu_id );
    if ( ! $items ) return array();

    // Find the menu item that matches the current page
    $current_url = trailingslashit( get_permalink() );
    $current_id  = get_queried_object_id();
    $match       = null;

    foreach ( $items as $item ) {
        if ( (int) $item->object_id === $current_id && $item->object === 'page' ) {
            $match = $item;
            break;
        }
        if ( trailingslashit( $item->url ) === $current_url ) {
            $match = $item;
            break;
        }
    }

    if ( ! $match ) return array();

    // Build parent chain
    $items_by_id = array();
    foreach ( $items as $item ) {
        $items_by_id[ $item->ID ] = $item;
    }

    $ancestors = array();
    $parent_id = (int) $match->menu_item_parent;
    while ( $parent_id && isset( $items_by_id[ $parent_id ] ) ) {
        $parent = $items_by_id[ $parent_id ];
        $ancestors[] = array(
            'title' => $parent->title,
            'url'   => $parent->url,
        );
        $parent_id = (int) $parent->menu_item_parent;
    }

    return array_reverse( $ancestors );
}
add_shortcode( 'ch_breadcrumbs', 'ch_breadcrumbs_shortcode' );
