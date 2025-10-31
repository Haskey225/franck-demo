<?php
/**
 * Implement de la class options de Franck Demo
 * @author Franck Kouame <kouamefranck70@yahoo.fr>
 * @version 1.0.0
 * @copyright 2025 Franck Kouame
 * @package franck-core
 */

if (!defined("ABSPATH"))
    exit;

class Demo_Options
{
    public static function init()
    {
        add_action('admin_menu', [self::class, 'demo_add_menu_page']);
    }


    public static function demo_add_menu_page()
    {
        add_menu_page(
            'Demo menu',
            'Demo menu',
            'manage_options',
            'demo-franck.php',
            [self::class, 'demo_menu_page_render'],
            '',
            5
        );
    }
}

Demo_Options::init();