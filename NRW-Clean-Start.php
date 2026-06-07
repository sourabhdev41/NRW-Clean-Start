<?php
/**
 * Plugin Name: NRW Clean Start
 * Plugin URI: https://wp.nrwone.in
 * Description: Automatically removes Akismet and Hello Dolly plugins and sets WordPress permalinks to Post Name structure after activation.
 * Version: 1.0.0
 * Author: NRW India
 * Author URI: https://nrwone.in
 * License: GPL v2 or later
 * Text Domain: nrw-clean-start
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Run on plugin activation
 */
function nrw_clean_start_activate() {

    // Set permalink structure to Post Name
    global $wp_rewrite;
    $wp_rewrite->set_permalink_structure('/%postname%/');
    flush_rewrite_rules();

    // Include plugin functions
    if (!function_exists('delete_plugins')) {
        require_once ABSPATH . 'wp-admin/includes/plugin.php';
    }

    $plugins_to_delete = array(
        'akismet/akismet.php',
        'hello.php'
    );

    // Deactivate plugins if active
    foreach ($plugins_to_delete as $plugin) {
        if (is_plugin_active($plugin)) {
            deactivate_plugins($plugin);
        }
    }

    // Delete plugins
    delete_plugins($plugins_to_delete);
}

register_activation_hook(__FILE__, 'nrw_clean_start_activate');
