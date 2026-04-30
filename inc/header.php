<?php
/**
 * Custom Global Header
 */

// Disable Divi default header
function ch_disable_divi_header() {
    remove_action( 'et_header_top', 'et_add_mobile_navigation' );
}
add_action( 'init', 'ch_disable_divi_header' );

// Render custom header: dark banner with oversized logo + sticky nav bar
function ch_custom_header() {
    // Guard against double-rendering on Divi Theme Builder pages. The custom header
    // is hooked to both `et_theme_builder_template_before_header` (renders above the
    // TB hero) and `et_before_main_content` (for non-TB pages). On TB pages with a
    // TB header, `et_before_main_content` still fires later from theme-after-header.php
    // — skip that pass if the TB hook has already rendered us.
    //
    // A static flag can't be used here: Divi buffers and discards header.php during
    // its TB override, and `et_before_main_content` fires during that buffered run.
    // The flag would latch to true before the real (visible) render has a chance.
    if ( 'et_before_main_content' === current_action()
         && did_action( 'et_theme_builder_template_before_header' ) > 0 ) {
        return;
    }

    $logo_url    = ch_config( 'logo_url' );
    $team_name   = ch_config( 'team_name', 'Club Hockey' );
    $banner_name = ch_config( 'banner_name', $team_name );
    $hashtag       = ch_config( 'hashtag', '' );
    $tickets_url   = ch_config( 'tickets_url', '' );
    $org_name      = ch_config( 'org_name', '' );
    $instagram_url = ch_config( 'instagram_url', '' );
    $facebook_url  = ch_config( 'facebook_url', '' );

    // Split banner_name at first space for two-tone coloring (word1=white, rest=gold)
    $banner_parts = explode( ' ', $banner_name, 2 );
    $word1 = $banner_parts[0];
    $word2 = isset( $banner_parts[1] ) ? $banner_parts[1] : '';
    ?>

    <!-- HEADER BANNER: dark navy bar with oversized logo, two-tone title, subtitle, hashtag -->
    <div class="ch-header-banner">
        <div class="ch-header-banner-inner">

            <?php if ( $logo_url ) : ?>
            <div class="ch-banner-logo-col">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="ch-banner-logo-link" tabindex="-1" aria-hidden="true">
                    <img src="<?php echo esc_url( $logo_url ); ?>"
                         alt="<?php echo esc_attr( $team_name ); ?>"
                         class="ch-banner-logo">
                </a>
            </div>
            <?php endif; ?>

            <div class="ch-banner-content">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="ch-banner-title-link">
                    <span class="ch-banner-word-1"><?php echo esc_html( $word1 ); ?></span>
                    <?php if ( $word2 ) : ?>
                    <span class="ch-banner-word-2"><?php echo esc_html( $word2 ); ?></span>
                    <?php endif; ?>
                </a>

                <?php if ( $hashtag ) : ?>
                <span class="ch-banner-dot ch-banner-dot--tag" aria-hidden="true">·</span>
                <span class="ch-banner-hashtag"><?php echo esc_html( $hashtag ); ?></span>
                <?php endif; ?>

                <?php if ( $facebook_url || $instagram_url ) : ?>
                <div class="ch-banner-social">
                    <?php if ( $facebook_url ) : ?>
                    <a href="<?php echo esc_url( $facebook_url ); ?>" class="ch-banner-social-link" target="_blank" rel="noopener">
                        <svg viewBox="0 0 10 20" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M6.5 7V5c0-.8.4-1 1-1H9V1H6.5C4 1 3 2.8 3 5v2H1v3h2v9h3.5v-9H9l.5-3H6.5z"/></svg>
                        <span>Facebook</span>
                    </a>
                    <?php endif; ?>
                    <?php if ( $instagram_url ) : ?>
                    <a href="<?php echo esc_url( $instagram_url ); ?>" class="ch-banner-social-link" target="_blank" rel="noopener">
                        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" ry="5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg>
                        <span>Instagram</span>
                    </a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>

        </div>
    </div>

    <!-- SENTINEL: IntersectionObserver watches this to detect when nav has become sticky -->
    <div id="ch-header-sentinel" aria-hidden="true"></div>

    <!-- STICKY NAV BAR -->
    <header id="ch-header" class="ch-header">
        <div class="ch-header-inner">

            <!-- Small logo: hidden on desktop until scrolled, always visible on mobile -->
            <?php if ( $logo_url ) : ?>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="ch-sticky-logo-link" aria-label="<?php echo esc_attr( $team_name ); ?> home">
                <img src="<?php echo esc_url( $logo_url ); ?>"
                     alt="<?php echo esc_attr( $team_name ); ?>"
                     class="ch-sticky-logo">
            </a>
            <?php endif; ?>

            <!-- Mobile-only team name (desktop uses banner) -->
            <span class="ch-header-mobile-name"><?php echo esc_html( $team_name ); ?></span>

            <nav class="ch-nav" id="ch-mainnav" aria-label="Primary Navigation">
                <div class="ch-nav-ink" id="ch-nav-ink"></div>
                <?php wp_nav_menu( array(
                    'menu'        => 'Main Nav',
                    'container'   => false,
                    'menu_class'  => 'ch-nav-list',
                    'fallback_cb' => false,
                ) ); ?>
            </nav>

            <?php if ( $tickets_url ) : ?>
            <a href="<?php echo esc_url( $tickets_url ); ?>" class="ch-btn-tickets" target="_blank" rel="noopener">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.5 6c-2.61.7-5.67 1-8.5 1s-5.89-.3-8.5-1L3 8c1.86.5 2 1 2 2v8c0 1 0 1.5-2 2l.5 2c2.61-.7 5.67-1 8.5-1s5.89.3 8.5 1l.5-2c-2-.5-2-1-2-2v-8c0-1 .14-1.5 2-2l-.5-2zM12 15c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2z"/></svg>
                Buy Tickets
            </a>
            <?php endif; ?>

            <button class="ch-menu-toggle" aria-label="Toggle Menu" aria-expanded="false">
                <span class="ch-hamburger"></span>
            </button>

        </div>
    </header>
    <?php
}
add_action( 'et_before_main_content', 'ch_custom_header', 1 );
// On Divi Theme Builder pages, render above the TB header layout (et-l--header)
// so the custom nav sits on top of any TB hero. The static guard in ch_custom_header
// prevents the later et_before_main_content from rendering it a second time.
add_action( 'et_theme_builder_template_before_header', 'ch_custom_header', 1 );

// Add body class for CSS targeting
function ch_body_class( $classes ) {
    $classes[] = 'ch-custom-header';
    return $classes;
}
add_filter( 'body_class', 'ch_body_class' );
