<?php

namespace SRContentHub\Core;

use SRContentHub\Admin\Admin;

defined('ABSPATH') || exit;

class Plugin
{
    public function run(): void
    {
        $loader = new Loader();

        $loader->register(new Admin());

        $loader->run();
    }
}