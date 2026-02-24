<?php
/**
 * Lógica de desactivación del plugin.
 *
 * @package Flavor\RealEstate
 */

namespace Flavor\RealEstate;

defined('ABSPATH') || exit;

class Deactivator
{
    public static function deactivate(): void
    {
        flush_rewrite_rules();
    }
}
