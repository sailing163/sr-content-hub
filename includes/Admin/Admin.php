<?php

namespace SRContentHub\Admin;

defined('ABSPATH') || exit;

class Admin
{
    public function register(): void
    {
        add_action('admin_menu', [$this, 'menu']);
    }

    public function menu(): void
    {
        add_menu_page(
            'SR Content Hub',
            'SR Content Hub',
            'manage_options',
            'sr-content-hub',
            [$this, 'dashboard'],
            'dashicons-database',
            25
        );

        add_submenu_page(
            'sr-content-hub',
            'Dashboard',
            'Dashboard',
            'manage_options',
            'sr-content-hub',
            [$this, 'dashboard']
        );

        add_submenu_page(
            'sr-content-hub',
            'Settings',
            'Settings',
            'manage_options',
            'sr-content-hub-settings',
            [$this, 'settings']
        );
    }

    public function dashboard(): void
    {
        include SRCH_PLUGIN_DIR . 'templates/admin/dashboard.php';
    }

    public function settings(): void
    {
        include SRCH_PLUGIN_DIR . 'templates/admin/settings.php';
    }
}