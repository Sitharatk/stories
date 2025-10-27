<?php
/*
Plugin Name: Stories
Description: Add Instagram-like stories to your site.
Version: 1.0
Author: Fathima Sithara
Text Domain: stories
*/

if ( ! defined('ABSPATH') ) {
    exit;
}

// Define plugin constants
define('STORIES_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('STORIES_PLUGIN_URL', plugin_dir_url(__FILE__));
define('STORIES_VERSION', '1.0.0');

// Include the loader class
require_once STORIES_PLUGIN_DIR . 'includes/class-story-loader.php';

// Initialize the plugin
function stories_run() {
    $loader = new Story_Loader();
    $loader->run();
}
stories_run();


// Activation hook
function stories_activate() {
    stories_run(); // Register CPTs before flushing
    flush_rewrite_rules(); // Ensures CPT permalinks work
}
register_activation_hook(__FILE__, 'stories_activate');

// Deactivation hook
function stories_deactivate() {
    flush_rewrite_rules(); // Clean up rewrites
}
register_deactivation_hook(__FILE__, 'stories_deactivate');
