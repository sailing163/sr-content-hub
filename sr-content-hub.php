<?php
/**
 * Plugin Name: SR Content Hub
 * Description: SailRacer Content Hub
 * Version: 1.0.2-dev
 * Author: SailRacer
 */

defined('ABSPATH') || exit;

define('SRCH_VERSION', '1.0.2-dev');
define('SRCH_PLUGIN_FILE', __FILE__);
define('SRCH_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('SRCH_PLUGIN_URL', plugin_dir_url(__FILE__));

// Load Composer autoloader
require_once __DIR__ . '/vendor/autoload.php';

// Activation / Deactivation hooks
register_activation_hook(
    __FILE__,
    ['SRContentHub\\Core\\Activator', 'activate']
);

register_deactivation_hook(
    __FILE__,
    ['SRContentHub\\Core\\Deactivator', 'deactivate']
);

// Start the plugin
$plugin = new \SRContentHub\Core\Plugin();
$plugin->run();