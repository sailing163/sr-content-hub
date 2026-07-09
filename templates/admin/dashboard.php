<?php defined('ABSPATH') || exit; ?>

<div class="wrap">
    <h1>SR Content Hub</h1>

    <table class="widefat striped" style="max-width:800px;">
        <tbody>
            <tr>
                <th>Plugin Version</th>
                <td><?php echo esc_html(SRCH_VERSION); ?></td>
            </tr>
            <tr>
                <th>PHP Version</th>
                <td><?php echo esc_html(PHP_VERSION); ?></td>
            </tr>
            <tr>
                <th>WordPress Version</th>
                <td><?php echo esc_html(get_bloginfo('version')); ?></td>
            </tr>
            <tr>
                <th>Composer Autoload</th>
                <td><?php echo file_exists(SRCH_PLUGIN_DIR . 'vendor/autoload.php') ? 'OK' : 'Missing'; ?></td>
            </tr>
        </tbody>
    </table>

    <h2>Next Modules</h2>
    <ul>
        <li>Migration Wizard</li>
        <li>Legacy Scanner</li>
        <li>JSON Importer</li>
        <li>Media Importer</li>
        <li>JNews Sync</li>
    </ul>
</div>