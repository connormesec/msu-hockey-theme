<?php
/**
 * Custom Global Footer
 */

function ch_custom_footer() {
    $logo_url       = ch_config( 'logo_url' );
    $team_name      = ch_config( 'team_full_name', 'Club Hockey' );
    $league         = ch_config( 'league', '' );
    $division       = ch_config( 'division', '' );
    $conference     = ch_config( 'conference', '' );
    $league_url     = ch_config( 'league_url', '' );
    $league_logo    = ch_config( 'league_logo_url', '' );
    $instagram_url  = ch_config( 'instagram_url', '' );
    $facebook_url   = ch_config( 'facebook_url', '' );
    $twitter_url    = ch_config( 'twitter_url', '' );
    $credit          = ch_config( 'footer_credit', '' );
    $footer_tagline  = ch_config( 'footer_tagline', '' );
    $footer_location = ch_config( 'footer_location', '' );
    $privacy_slug    = ch_config( 'privacy_slug', '' );
    $sponsors_slug   = ch_config( 'sponsors_slug', '/sponsors/' );
    $watch_slug      = ch_config( 'watch_slug', '/watch/' );
    $athletics_url   = ch_config( 'athletics_url', '' );

    $league_tag_parts = array_filter( array( $league, $division, $conference ) );
    $league_tag = implode( ' · ', $league_tag_parts );

    $schedule_slug   = ch_config( 'schedule_slug', '/schedule/' );
    $roster_slug     = ch_config( 'roster_slug', '/roster/' );
    $stats_slug      = ch_config( 'stats_slug', '/statistics/' );
    $news_slug       = ch_config( 'news_slug', '/news/' );
    $recruitment_slug = ch_config( 'recruitment_slug', '/recruitment/' );
    $contact_slug    = ch_config( 'contact_slug', '/contact-us/' );
    ?>

    <footer class="ch-ft" role="contentinfo">

        <?php
        $sponsors = get_option( 'ch_sponsors', array() );
        if ( ! empty( $sponsors ) ) : ?>
        <div class="ch-ft-sponsors">
            <div class="ch-ft-sponsors-inner">
                <span class="ch-ft-sponsors-label">Our Sponsors</span>
                <div class="ch-ft-sponsors-slider" data-ch-sponsors-slider data-interval="3000">
                    <div class="ch-ft-sponsors-viewport">
                        <div class="ch-ft-sponsors-track">
                            <?php foreach ( $sponsors as $sponsor ) :
                                $logo = isset( $sponsor['logo_url'] ) ? $sponsor['logo_url'] : '';
                                $link = isset( $sponsor['link_url'] ) ? $sponsor['link_url'] : '';
                                $name = isset( $sponsor['name'] )     ? $sponsor['name']     : '';
                                if ( ! $logo ) continue;
                            ?>
                            <?php if ( $link ) : ?>
                                <a href="<?php echo esc_url( $link ); ?>" class="ch-ft-sponsor-frame" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $name ); ?>">
                            <?php else : ?>
                                <div class="ch-ft-sponsor-frame">
                            <?php endif; ?>
                                    <img src="<?php echo esc_url( $logo ); ?>" alt="<?php echo esc_attr( $name ); ?>">
                            <?php echo $link ? '</a>' : '</div>'; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="ch-ft-sponsors-nav">
                        <button type="button" class="ch-ft-sponsors-arrow ch-ft-sponsors-prev" data-ch-sponsors-prev aria-label="Previous sponsors">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"></polyline></svg>
                        </button>
                        <button type="button" class="ch-ft-sponsors-arrow ch-ft-sponsors-next" data-ch-sponsors-next aria-label="Next sponsors">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Main Footer -->
        <div class="ch-ft-main">
            <div class="ch-ft-ghost" aria-hidden="true">#ROLLCATS</div>

            <div class="ch-ft-wrap">

                <!-- Brand + Nav Grid -->
                <div class="ch-ft-grid">

                    <!-- Brand block -->
                    <div class="ch-ft-brand">
                        <div class="ch-ft-logos">
                            <?php if ( $logo_url ) : ?>
                                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="ch-ft-logo">
                                    <img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
                                </a>
                            <?php endif; ?>
                            <?php if ( $league_url && $league_logo ) : ?>
                                <div class="logo-divider"></div>
                                <a href="<?php echo esc_url( $league_url ); ?>" class="ch-ft-logo ch-ft-logo-acha" target="_blank" rel="noopener">
                                    <img src="<?php echo esc_url( $league_logo ); ?>" alt="<?php echo esc_attr( ch_config( 'league_name', 'League' ) ); ?>">
                                </a>
                            <?php endif; ?>
                        </div>
                        <div class="ch-ft-brand-info">
                            <span class="ch-ft-team-name"><?php echo esc_html( $team_name ); ?></span>
                            <?php if ( $league_tag ) : ?>
                                <span class="ch-ft-league-tag"><?php echo esc_html( $league_tag ); ?></span>
                            <?php endif; ?>
                        </div>
                        <?php if ( $footer_tagline ) : ?>
                        <div class="ch-ft-tagline"><?php echo esc_html( $footer_tagline ); ?></div>
                        <?php endif; ?>
                        <div class="ch-ft-social">
                            <?php if ( $instagram_url ) : ?>
                                <a href="<?php echo esc_url( $instagram_url ); ?>" target="_blank" rel="noopener" aria-label="Instagram">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                                </a>
                            <?php endif; ?>
                            <?php if ( $facebook_url ) : ?>
                                <a href="<?php echo esc_url( $facebook_url ); ?>" target="_blank" rel="noopener" aria-label="Facebook">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                                </a>
                            <?php endif; ?>
                            <?php if ( $twitter_url ) : ?>
                                <a href="<?php echo esc_url( $twitter_url ); ?>" target="_blank" rel="noopener" aria-label="Twitter">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Nav columns -->
                    <nav class="ch-ft-nav" aria-label="Footer Navigation">
                        <div class="ch-ft-col">
                            <h4>Quick Links</h4>
                            <a href="<?php echo esc_url( $schedule_slug ); ?>">Schedule</a>
                            <a href="<?php echo esc_url( $roster_slug ); ?>">Roster</a>
                            <a href="<?php echo esc_url( $stats_slug ); ?>">Stats</a>
                            <a href="<?php echo esc_url( $news_slug ); ?>">News</a>
                        </div>
                        <div class="ch-ft-col">
                            <h4>Team</h4>
                            <a href="<?php echo esc_url( $recruitment_slug ); ?>">Recruitment</a>
                            <a href="<?php echo esc_url( $contact_slug ); ?>">Contact Us</a>
                            <?php if ( $sponsors_slug ) : ?>
                                <a href="<?php echo esc_url( $sponsors_slug ); ?>">Sponsors</a>
                            <?php endif; ?>
                            <?php if ( $watch_slug ) : ?>
                                <a href="<?php echo esc_url( $watch_slug ); ?>">Watch Live</a>
                            <?php endif; ?>
                        </div>
                        <div class="ch-ft-col">
                            <h4>Follow</h4>
                            <?php if ( $instagram_url ) : ?>
                                <a href="<?php echo esc_url( $instagram_url ); ?>" target="_blank" rel="noopener">Instagram</a>
                            <?php endif; ?>
                            <?php if ( $facebook_url ) : ?>
                                <a href="<?php echo esc_url( $facebook_url ); ?>" target="_blank" rel="noopener">Facebook</a>
                            <?php endif; ?>
                            <?php if ( $league_url ) : ?>
                                <a href="<?php echo esc_url( $league_url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( ch_config( 'league_name', 'League' ) ); ?></a>
                            <?php endif; ?>
                            <?php if ( $athletics_url ) : ?>
                                <a href="<?php echo esc_url( $athletics_url ); ?>" target="_blank" rel="noopener">Montana State</a>
                            <?php endif; ?>
                        </div>
                    </nav>

                </div>

                <!-- Bottom Bar -->
                <div class="ch-ft-bottom">
                    <span class="ch-ft-copy">&copy; <?php echo date( 'Y' ); ?> <?php echo esc_html( $team_name ); ?><?php if ( $footer_location ) : ?> &nbsp;&middot;&nbsp; <?php echo esc_html( $footer_location ); ?><?php endif; ?></span>
                    <div class="ch-ft-bottom-links">
                        <a href="/home/">Home</a>
                        <a href="<?php echo esc_url( $contact_slug ); ?>">Contact</a>
                    </div>
                    <span class="ch-ft-hashtag">Created By Connor Mesec</span>
                </div>

            </div>
        </div>

    </footer>
    <?php
}
add_action( 'et_after_main_content', 'ch_custom_footer' );
