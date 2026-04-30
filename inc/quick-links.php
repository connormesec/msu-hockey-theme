<?php
/**
 * Quick Links Grid
 * [ch_quick_links] wrapper with [ch_quick_link] items.
 *
 * Usage (paste into a Divi Code Module):
 *
 * [ch_quick_links]
 * [ch_quick_link image="https://your-site.com/wp-content/uploads/photo.jpg" url="/roster/" subtitle="Explore" label="Team Roster"]
 * [ch_quick_link image="https://your-site.com/wp-content/uploads/photo.jpg" url="/schedule/" subtitle="View" label="Game Schedule"]
 * [ch_quick_link image="https://your-site.com/wp-content/uploads/photo.jpg" url="/prospects/" subtitle="Discover" label="Prospects"]
 * [ch_quick_link image="https://your-site.com/wp-content/uploads/photo.jpg" url="/recruitment/" subtitle="Join Us" label="Recruitment"]
 * [/ch_quick_links]
 */

function ch_quick_links_shortcode( $atts, $content = '' ) {
    return '<div class="ch-quick-links">' . do_shortcode( $content ) . '</div>';
}
add_shortcode( 'ch_quick_links', 'ch_quick_links_shortcode' );

function ch_quick_link_shortcode( $atts ) {
    $atts = shortcode_atts( array(
        'image'    => '',
        'url'      => '#',
        'label'    => '',
        'subtitle' => '',
    ), $atts );

    $image    = esc_url( $atts['image'] );
    $url      = esc_url( $atts['url'] );
    $label    = esc_html( $atts['label'] );
    $subtitle = esc_html( $atts['subtitle'] );

    ob_start();
    ?>
    <a href="<?php echo $url; ?>" class="ch-quick-link">
        <?php if ( $image ) : ?>
            <img src="<?php echo $image; ?>" alt="<?php echo $label; ?>" loading="lazy">
        <?php endif; ?>
        <div class="ch-quick-link-label">
            <?php if ( $subtitle ) : ?>
                <span class="ch-quick-link-sub"><?php echo $subtitle; ?></span>
            <?php endif; ?>
            <?php echo $label; ?>
        </div>
    </a>
    <?php
    return ob_get_clean();
}
add_shortcode( 'ch_quick_link', 'ch_quick_link_shortcode' );
