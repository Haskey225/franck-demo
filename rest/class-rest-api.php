<?php
/**
 * Class pour la reation des endpoint Rest dans wordpress    
 * @author Franck Kouame <kouamefranck70@yahoo.fr>
 * @version 1.0.0
 * @copyright 2025 Franck Kouame
 * @package demo-rest
 */

if (!defined("ABSPATH"))
    exit;

class API_Rest
{
    public static function init()
    {

        add_action('rest_api_init', [self::class, 'demo_register_rest_routes']);
        add_filter('rest_url_prefix', [self::class, 'demo_change_prefix']);
    }

    public static function demo_change_prefix(){
        return 'api';
    }

    public static function demo_register_rest_routes()
    {
        if (!function_exists('register_rest_route')) {
            require_once ABSPATH . '/wp-includes/rest-api.php';
        }

        register_rest_route('v1', 'getdemo', [
            'methods' => ['GET'],
            'callback' => [self::class, 'get_demo_request'],
            'permission_callback' => '__return_true',
        ]);
    }

    public static function get_demo_request()
    {
        wp_send_json(['response_code' => 200, 'status' => 'success', 'message' => 'Tous est bien passer'], 200);
    }
}

API_Rest::init();