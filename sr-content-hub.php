<?php
/**
 * Plugin Name: SR Content Hub
 * Description: SailRacer content hub for migrated legacy content and sync.
 * Version: 1.0.2-dev
 * Author: SailRacer
 */

if (!defined('ABSPATH')) {
    exit;
}

define('SRCH_VERSION', '1.0.2-dev');
define('SRCH_PLUGIN_FILE', __FILE__);
define('SRCH_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('SRCH_PLUGIN_URL', plugin_dir_url(__FILE__));

require_once SRCH_PLUGIN_DIR . 'includes/class-plugin.php';

function srch_boot() {
    return SRCH_Plugin::instance();
}

srch_boot();