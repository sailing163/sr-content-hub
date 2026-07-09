<?php
/**
 * Plugin Name: SR Content Hub
 * Description: SailRacer Content Hub.
 * Version: 1.0.2-dev
 * Author: SailRacer
 */

defined('ABSPATH') || exit;

define('SRCH_VERSION', '1.0.2-dev');
define('SRCH_PLUGIN_FILE', __FILE__);
define('SRCH_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('SRCH_PLUGIN_URL', plugin_dir_url(__FILE__));

require_once __DIR__ . '/vendor/autoload.php';

register_activation_hook(__FILE__, ['SRContentHub\\Activator', 'activate']);
register_deactivation_hook(__FILE__, ['SRContentHub\\Deactivator', 'deactivate']);

$plugin = new SRContentHub\Plugin();
$plugin->run();