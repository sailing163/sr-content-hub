<?php

namespace SRContentHub\Core;

defined('ABSPATH') || exit;

class Loader
{
    private array $modules = [];

    public function register(object $module): void
    {
        $this->modules[] = $module;
    }

    public function run(): void
    {
        foreach ($this->modules as $module) {
            if (method_exists($module, 'register')) {
                $module->register();
            }
        }
    }
}