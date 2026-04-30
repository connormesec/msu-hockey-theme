<?php
/**
 * Latest News Card
 * [ch_latest_news] shortcode — shows recent Instagram posts and Game Recaps.
 */

function ch_latest_news_shortcode( $atts ) {
    $atts = shortcode_atts( array(
        'count' => 3,
    ), $atts );

    $posts = get_posts( array(
        'post_type'      => array( 'pp_insta_post', 'pp_game_summary' ),
        'post_status'    => 'publish',
        'posts_per_page' => (int) $atts['count'],
        'orderby'        => 'date',
        'order'          => 'DESC',
    ) );

    if ( empty( $posts ) ) {
        return '';
    }

    $type_labels = array(
        'pp_insta_post'   => 'Instagram',
        'pp_game_summary' => 'Game Recap',
    );

    ob_start();
    ?>
    <div class="ch-card">
        <div class="ch-card-header">
            <span class="ch-card-header-title">Latest News</span>
            <a href="/blog/" class="ch-card-header-link">All News &rarr;</a>
        </div>
        <div class="ch-card-body">
            <?php foreach ( $posts as $post ) :
                $date      = get_the_date( 'M j, Y', $post );
                $type      = $type_labels[ $post->post_type ] ?? 'News';
                $title     = get_the_title( $post );
                $permalink = get_permalink( $post );
                $excerpt   = wp_trim_words( $post->post_content, 30, '&hellip;' );
                ?>
                <div class="ch-news-item">
                    <div class="ch-news-meta"><?php echo esc_html( $date ); ?> &bull; <?php echo esc_html( $type ); ?></div>
                    <h3 class="ch-news-title"><a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( $title ); ?></a></h3>
                    <p class="ch-news-excerpt"><?php echo esc_html( $excerpt ); ?></p>
                    <a href="<?php echo esc_url( $permalink ); ?>" class="ch-news-read-more">Read More &rarr;</a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode( 'ch_latest_news', 'ch_latest_news_shortcode' );
