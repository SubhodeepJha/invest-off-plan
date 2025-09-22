<?php

namespace App;

class OffPlanSettings
{
    private static $data = array();
    
    /**
     * Method initialize
     *
     * @param $debug_mode $debug_mode [explicite description]
     *
     * @return void
     */
    public static function initialize(bool $debug_mode = false) : void
    {
        static::$data['Plugin_Name'] = 'Invest Off Plan API ';
        static::$data['Plugin_Prefix'] = 'offplan_';
        static::$data['Plugin_Slug'] = 'offplan';
        static::$data['Plugin_Version'] = '0.2';
        static::$data['Plugin_IdentityKey'] = '07`L0vk9-k)*U';
        static::$data['Plugin_Upload_Folder'] = '';

        static::$data['ASSETS_PATH'] = plugins_url('assets/', __DIR__);
        static::$data['JS_PATH'] = plugins_url('assets/js/', __DIR__);
        static::$data['CSS_PATH'] = plugins_url('assets/css/', __DIR__);
        static::$data['IMAGE_PATH'] = plugins_url('assets/images/', __DIR__);

        static::$data['VIEW_PATH'] = plugin_dir_path(__FILE__) . 'View/';
        static::$data['ACTION_PATH'] = plugin_dir_path(__FILE__) . 'Action/';
        static::$data['HOOK_PATH'] = plugin_dir_path(__FILE__) . 'Hook/';
        static::$data['LOGS_PATH'] = plugins_url(__FILE__) . 'logs/';
        static::$data['DEBUG_MODE'] = $debug_mode;

        // Set Identity
        define('PLAN_IDKEY', static::$data['Plugin_IdentityKey']);

        if($debug_mode){
            ini_set('display_errors', 1);
            ini_set('display_startup_errors', 1);
            error_reporting(E_ALL);
        }
    }

    /**
     * Method getConfig
     *
     * @param string $key [explicite description]
     *
     * @return string
     */
    public static function getConfig(string $key): string
    {
        return static::$data[$key];
    }

    
    /**
     * Method allConfig
     *
     * @return array
     */
    public static function allConfig(): array
    {
        return static::$data;
    }
} 
