<?php
/*
 * Plugin Name: Demo franck
 * Plugin URI: https://linkedin.com/in/franckabo-kouame
 * Description: Ce plugin est un support pour le tuto "comment ajouter un menu personnalisé dans le TB wordpress.
 * Author: Franck Kouame
 * Author URI: https://linkedin.com/in/franckabo-kouame
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Version: 1.0.0
 * Requires at least: 6.6
 * Requires PHP: 7.4
 */

define('DEMO_DIR_PATH', plugin_dir_path(__DIR__) . 'franck-demo');

require_once DEMO_DIR_PATH . '/rest/class-rest-api.php';
require_once DEMO_DIR_PATH . '/options/class-demo-options.php';