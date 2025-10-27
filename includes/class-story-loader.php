<?php

class Story_Loader {

    public function run() {
        // Register post type
        add_action('init', array($this, 'register_story_post_type'));

        // Enqueue frontend styles and scripts
        add_action('wp_enqueue_scripts', array($this, 'enqueue_assets'));

        // Shortcode for displaying stories
        add_shortcode('stories', array($this, 'render_stories_shortcode'));
    }

    public function register_story_post_type() {
        register_post_type('story',
            array(
                'labels' => array(
                    'name' => __('Stories'),
                    'singular_name' => __('Story'),
                ),
                'public' => true,
                'has_archive' => false,
                'supports' => array('title', 'editor', 'thumbnail'),
            )
        );
    }

    public function enqueue_assets() {
        wp_enqueue_style('stories-css', STORIES_PLUGIN_URL . 'assets/stories.css', array(), STORIES_VERSION);
        wp_enqueue_script('stories-js', STORIES_PLUGIN_URL . 'assets/stories.js', array('jquery'), STORIES_VERSION, true);
    }

   public function render_stories_shortcode($atts) {
    ob_start();

    $query = new WP_Query(array(
        'post_type' => 'story',
        'posts_per_page' => 10,
    ));

    include STORIES_PLUGIN_DIR . 'templates/story-slider.php';

    return ob_get_clean();
}

}
