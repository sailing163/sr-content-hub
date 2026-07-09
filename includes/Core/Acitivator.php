<?php

namespace SRContentHub\Core;

defined('ABSPATH') || exit;

class Activator
{
    public static function activate(): void
    {
        flush_rewrite_rules();
    }
}