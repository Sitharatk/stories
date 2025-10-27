<?php if ( $query->have_posts() ) : ?>
    <div class="story-slider">
        <?php while ( $query->have_posts() ) : $query->the_post(); ?>
            <div class="story-item" data-content="<?php echo esc_attr( wp_strip_all_tags( get_the_content() ) ); ?>">
                <div class="story-thumbnail">
                    <?php
                    $image_url = get_the_post_thumbnail_url(get_the_ID(), 'thumbnail');
                    if ( $image_url ) {
                        ?>
                        <img src="<?php echo esc_url($image_url); ?>" alt="">
                        <?php
                    } else {
                        ?>
                        <img src="<?php echo esc_url( plugins_url( 'assets/default-thumbnail.jpg', dirname(__FILE__, 2) ) ); ?>" alt="">
                        <?php
                    }
                    ?>
                </div>
                <div class="story-title">
                    <h3><?php the_title(); ?></h3></div>
            </div>
        <?php endwhile; ?>
        <?php wp_reset_postdata(); ?>
    </div>
    <!-- Story Modal -->
<div id="story-modal" style="display: none;">
  <span class="story-modal-close">&times;</span>
  <div class="story-modal-content">
    <img id="story-modal-image" src="" alt="">
    <div id="story-modal-text"></div>
  </div>
</div>

<?php else : ?>
    <p><?php _e('No stories found.', 'stories'); ?></p>
<?php endif; ?>
