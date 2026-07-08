<?php
if (!defined('ABSPATH')) {
    exit;
}

class SRCH_Plugin {
    private static $instance = null;

    public static function instance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    private function __construct() {
        add_action('admin_menu', [$this, 'admin_menu']);
    }

    public function admin_menu() {
        add_menu_page(
            'SR Content Hub',
            'SR Content Hub',
            'manage_options',
            'sr-content-hub',
            [$this, 'dashboard'],
            'dashicons-networking',
            26
        );
    }

    public function dashboard() {
        echo '<div class="wrap">';
        echo '<h1>SR Content Hub</h1>';
        echo '<p>V1.0.2 development bootstrap active.</p>';
        echo '</div>';
    }
}