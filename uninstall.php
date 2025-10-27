<?php
// If uninstall not called from WordPress, exit
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

// Delete all 'story' posts
$stories = get_posts(array(
    'post_type' => 'story',
    'numberposts' => -1,
    'post_status' => 'any'
));

foreach ($stories as $story) {
    wp_delete_post($story->ID, true);
}
