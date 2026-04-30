<?php
/**
 * Team Configuration — Club Hockey Divi Child Theme
 *
 * Edit the values below to configure the theme for your team.
 * All team-specific settings are centralized here.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

return array(

    // ── Team Identity ──────────────────────────────────────────
    'team_name'       => 'MSU Hockey',                    // Displayed in header nav
    'team_full_name'  => 'Montana State Bobcats Hockey',  // Full name for footer/copyright
    'org_name'        => 'Montana State University',      // University or organization
    'mascot'          => 'Bobcats',                       // Mascot for CTA ("Go [Mascot]")
    'league'          => 'ACHA',                          // League abbreviation
    'division'        => 'Division II',                   // Division
    'conference'      => 'MWCHL',                         // Conference name
    'top_bar_label'   => 'Montana State Club Hockey',     // Top bar text
    'banner_name'     => 'Bobcat Hockey',                 // Large title in header banner
    'hashtag'         => '#RollCats',                     // Right-side banner callout
    'tickets_url'     => '',                              // Buy Tickets CTA (leave empty to hide)

    // ── Logo ───────────────────────────────────────────────────
    // Set to a full URL or a path relative to the child theme.
    // Recommended: upload via Media Library and paste the URL here.
    'logo_url'        => '/wp-content/uploads/2026/04/Montana_State_University-e1565405076961.png',

    // ── League / Organization Badge ────────────────────────────
    'league_name'     => 'ACHA',
    'league_url'      => 'https://www.achahockey.org/',
    'league_logo_url' => 'https://www.achahockey.org/wp-content/uploads/sites/2/2021/06/acha_logo_sm_white_border.png',
    'league_tagline'  => 'Proud Member of the ACHA',  // Top bar right-side text

    // ── Social Media ───────────────────────────────────────────
    'instagram_url'   => 'https://www.instagram.com/msubobcathockey/',  // Full URL, e.g. https://www.instagram.com/msuhockey/
    'facebook_url'    => 'https://www.facebook.com/msuhockey/',
    'twitter_url'     => '',

    // ── Footer ─────────────────────────────────────────────────
    'footer_cta_line' => '#ROLLCATS',                     // CTA text before mascot
    'footer_credit'   => 'Created by Connor Mesec', // Footer credit line (leave empty to hide)
    'footer_tagline'  => 'Representing Montana State University on the ice since 1998. Bozeman, MT.',
    'footer_location' => 'Bozeman, MT',
    'privacy_slug'    => '/privacy-policy/',
    'sponsors_slug'   => '/sponsors/',
    'watch_slug'      => '/livestream/',
    'athletics_url'   => 'https://montana.edu/',

    // ── Puck Press Integration ─────────────────────────────────
    // Custom post type slugs registered by Puck Press.
    // These are included in Divi Blog module queries automatically.
    'cpt_slugs'       => array( 'pp_insta_post', 'pp_game_summary' ),

    // ── Page Slugs ─────────────────────────────────────────────
    // Used for breadcrumbs and footer nav links.
    'news_slug'       => '/news/',
    'schedule_slug'   => '/schedule/',
    'roster_slug'     => '/roster/',
    'stats_slug'      => '/stats/',
    'recruitment_slug' => '/recruiting/',
    'contact_slug'    => '/contact/',
);
