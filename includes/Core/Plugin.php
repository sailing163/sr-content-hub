<?php

namespace SRContentHub\Core;

defined('ABSPATH') || exit;

class Plugin
{
    public function run(): void
    {
        add_action('admin_menu', [$this, 'adminMenu']);
    }

    public function adminMenu(): void
    {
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

    public function dashboard(): void
    {
        echo '<div class="wrap">';
        echo '<h1>SR Content Hub</h1>';
        echo '<p>Composer bootstrap active.</p>';
        echo '</div>';
    }
}