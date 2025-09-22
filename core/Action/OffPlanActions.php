<?php
 
namespace App\Action;
 
use App\Extensions\OffPlanApiClient;
use App\Mappers\OffPlanObjectMapper;
use App\Mappers\DevelopersMapper;
use App\Mappers\LocationListingMapper;
 
use Exception;
 
class OffPlanActions
{
    protected static $config, $project_id, $project_data;
 
    /**
     * Initialize plugin actions and settings
     */
    public static function initialize($config)
    {
        static::$config = $config;
 
        // OffPlanApiClient::initialize(static::$config);
 
        // Add URL endpoints and query vars
        add_action('init', array(__CLASS__, 'addUrlEndpoint'), 0);
        add_filter('query_vars', array(__CLASS__, 'addQueryVars'), 0);
 
        // Handle requests for off-plan and developer pages
        add_action('parse_request', array(__CLASS__, 'handleOffPlanRequests'), 0);
        add_action('parse_request', array(__CLASS__, 'handleDeveloperRequests'), 0);
        add_action('parse_request', array(__CLASS__, 'handleLocationRequests'), 0);
        add_action('parse_request', array(__CLASS__, 'handleSearchRequests'), 0);
 
 
        // Admin settings
        add_action('admin_init', array(__CLASS__, 'ApiSettingsInit'));
    }
 
    /**
     * Add query vars
     */
    public static function addQueryVars($vars)
    {
        $vars[] = 'off_plan_slug';
        $vars[] = 'developer_slug';
        $vars[] = 'location_slug';
        $vars[] = 'offplan_search';
        return $vars;
    }
 
    /**
     * Add custom URL endpoints
     */
    public static function addUrlEndpoint()
    {
        add_rewrite_rule('^off-plan/([^/]+)/?$', 'index.php?off_plan_slug=$matches[1]', 'top');
        add_rewrite_rule('^developer/([^/]+)/?$', 'index.php?developer_slug=$matches[1]', 'top');
        add_rewrite_rule('^location/([^/]+)/?$', 'index.php?location_slug=$matches[1]', 'top');
        add_rewrite_rule('^offplan-search-listing/?$', 'index.php?offplan_search=1', 'top');
    }
 
    /**
     * Handle OffPlan requests
     */
    public static function handleOffPlanRequests($query)
    {
        if (!isset($query->query_vars['off_plan_slug'])) {
            return $query;
        }
 
        static::$project_id = $query->query_vars['off_plan_slug'];
        static::$project_data = OffPlanApiClient::getObjectById(static::$project_id);
 
        if (empty(static::$project_data)) {
            add_action('wp', array(__CLASS__, 'set404Page'));
            return;
        }
 
        $mapped = OffPlanObjectMapper::mapSingle(static::$project_data);
        set_query_var('offplan_project', $mapped);
 
        add_filter('template_include', array(__CLASS__, 'loadOffplanSingleTemplate'));
        add_action('wp_enqueue_scripts', array(__CLASS__, 'enqueueOffPlanAssets'));
        add_filter('body_class', array(__CLASS__, 'addBodyCustomClass'));
 
        return $query;
    }

    /**
     * Handle Developer requests
     */
    public static function handleDeveloperRequests($query)
{
    if (!isset($query->query_vars['developer_slug'])) {
        return $query;
    }
 
    static::$project_id = $query->query_vars['developer_slug'];
    static::$project_data = OffPlanApiClient::getDeveloperById(static::$project_id);
 
    if (empty(static::$project_data)) {
        add_action('wp', array(__CLASS__, 'set404Page'));
        return;
    }
 
    $mapped = DevelopersMapper::mapSingle(static::$project_data, static::$project_id);
    set_query_var('developer_project', $mapped);
 
    add_filter('template_include', array(__CLASS__, 'loadDeveloperSingleTemplate'));
    add_action('wp_enqueue_scripts', array(__CLASS__, 'enqueueDeveloperAssets'));
    add_filter('body_class', array(__CLASS__, 'addDeveloperBodyCustomClass'));
 
    return $query;
}
 
 
// **
//  * Handle Location requests
//  */
public static function handleLocationRequests($query)
{
    if (!isset($query->query_vars['location_slug'])) {
        return $query;
    }
 
    static::$project_id = $query->query_vars['location_slug'];
    static::$project_data = OffPlanApiClient::getObjectById(static::$project_id);
 
    if (empty(static::$project_data)) {
        add_action('wp', array(__CLASS__, 'set404Page'));
        return;
    }
 
    // Map location data (you’ll need a LocationMapper class)
    $mapped = LocationListingMapper::mapSingle(static::$project_data, static::$project_id);
    set_query_var('location_project', $mapped);
 
    add_filter('template_include', array(__CLASS__, 'loadLocationSingleTemplate'));
    add_action('wp_enqueue_scripts', array(__CLASS__, 'enqueueLocationAssets'));
    add_filter('body_class', array(__CLASS__, 'addLocationBodyCustomClass'));
 
    return $query;
}
 
 
/**
* Handle Search Listing requests
*/
public static function handleSearchRequests($query)
{
    if (!isset($query->query_vars['offplan_search'])) {
        return $query;
    }
 
    // Optional: fetch search params from URL
    $params = array(
        'property_type'   => isset($_GET['property_type']) ? sanitize_text_field($_GET['property_type']) : '',
        'property_price'  => isset($_GET['property_price']) ? sanitize_text_field($_GET['property_price']) : '',
        'beds'            => isset($_GET['beds']) ? sanitize_text_field($_GET['beds']) : '',
        'property_logos'  => isset($_GET['property_logos']) ? sanitize_text_field($_GET['property_logos']) : '',
        'property_category'  => isset($_GET['property_category']) ? sanitize_text_field($_GET['property_category']) : '',
    );
 
    // Pass params to template
    set_query_var('offplan_search_params', $params);
 
    add_filter('template_include', array(__CLASS__, 'loadSearchTemplate'));
    add_action('wp_enqueue_scripts', array(__CLASS__, 'enqueueSearchAssets'));
    add_filter('body_class', array(__CLASS__, 'addSearchBodyClass'));
	add_filter('pre_get_document_title', function() {
        return 'Search Page';
    });
 
    return $query;
}

/**
     * Set 404 page
     */
    public static function set404Page()
    {
        global $wp_query;
        $wp_query->set_404();
        status_header(404);
    }
 
 
    /**
     * Load OffPlan single template
     */
    public static function loadOffplanSingleTemplate($template)
    {
        if (!get_query_var('offplan_project') && !empty(static::$project_data)) {
            $mapped = OffPlanObjectMapper::mapSingle(static::$project_data);
            set_query_var('offplan_project', $mapped);
        }
 
        $theme_template = locate_template('invest-off-plan/single-offplan.php');
        if (!empty($theme_template)) {
            return $theme_template;
        }
 
        $default = static::$config['VIEW_PATH'] . 'frontend/single-offplan.php';
        return apply_filters('invest_offplan_single_template', $default, static::$project_id ?? null);
    }
 
 
 
    /**
     * Load Developer single template
     */
    public static function loadDeveloperSingleTemplate($template)
{
    // Only map if developer_project is not already set
    if (!get_query_var('developer_project') && !empty(static::$project_data)) {
        $mapped = DevelopersMapper::mapSingle(static::$project_data, static::$project_id);
        set_query_var('developer_project', $mapped);
    }
 
    $theme_template = locate_template('invest-off-plan/single-developer.php');
    if (!empty($theme_template)) {
        return $theme_template;
    }
 
    $default = static::$config['VIEW_PATH'] . 'frontend/single-developer.php';
    return apply_filters('invest_developer_single_template', $default, static::$project_id ?? null);
}
 
 
/**
* Load Location single template
*/
public static function loadLocationSingleTemplate($template)
{
    if (!get_query_var('location_project') && !empty(static::$project_data)) {
        $mapped = LocationListingMapper::mapSingle(static::$project_data, static::$project_id);
        set_query_var('location_project', $mapped);
    }
 
    $theme_template = locate_template('invest-off-plan/single-location.php');
    if (!empty($theme_template)) {
        return $theme_template;
    }
 
    $default = static::$config['VIEW_PATH'] . 'frontend/single-location.php';
    return apply_filters('invest_location_single_template', $default, static::$project_id ?? null);
}
 
 
/**
* Load Search Listing Template
*/
public static function loadSearchTemplate($template)
{
    $theme_template = locate_template('invest-off-plan/offplan-search-listing.php');
    if (!empty($theme_template)) {
        return $theme_template;
    }
 
    $default = static::$config['VIEW_PATH'] . 'frontend/offplan-search-listing.php';
    return apply_filters('invest_offplan_search_template', $default);
}
 
 
    /**
     * Enqueue OffPlan assets
     */
    public static function enqueueOffPlanAssets()
    {
        wp_enqueue_style('offplan-single', static::$config['ASSETS_PATH'] . 'css/offplan-single.css');
 
        wp_enqueue_script(
            'offplan-single',
            static::$config['ASSETS_PATH'] . 'js/offplan-single.js',
            array('jquery'),
            null,
            true
        );
 
        wp_localize_script('offplan-single', 'offplan_vars', array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'site_url' => get_site_url(),
            'imgpath' => static::$config['IMAGE_PATH'],
            'jspath' => static::$config['JS_PATH'],
        ));
    }
 
    /**
     * Enqueue Developer assets
     */
    public static function enqueueDeveloperAssets()
    {
        wp_enqueue_style('developer-single', static::$config['ASSETS_PATH'] . 'css/developer-single.css');
 
        wp_enqueue_script(
            'developer-single',
            static::$config['ASSETS_PATH'] . 'js/developer-single.js',
            array('jquery'),
            null,
            true
        );
 
        wp_localize_script('developer-single', 'developer_vars', array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'site_url' => get_site_url(),
            'imgpath' => static::$config['IMAGE_PATH'],
            'jspath' => static::$config['JS_PATH'],
        ));
    }
 
 
     /**
* Enqueue location assets
*/
public static function enqueueLocationAssets()
{
    wp_enqueue_style('location-single', static::$config['ASSETS_PATH'] . 'css/location-single.css');
 
    wp_enqueue_script(
        'location-single',
        static::$config['ASSETS_PATH'] . 'js/location-single.js',
        array('jquery'),
        null,
        true
    );
 
    wp_localize_script('location-single', 'location_vars', array(
        'ajaxurl' => admin_url('admin-ajax.php'),
        'site_url' => get_site_url(),
        'imgpath' => static::$config['IMAGE_PATH'],
        'jspath' => static::$config['JS_PATH'],
    ));
}

 
/**
* Enqueue Search Page Assets
*/
public static function enqueueSearchAssets()
{
    wp_enqueue_style('offplan-search', static::$config['ASSETS_PATH'] . 'css/offplan-search.css');
 
    wp_enqueue_script(
        'offplan-search',
        static::$config['ASSETS_PATH'] . 'js/offplan-search.js',
        array('jquery'),
        null,
        true
    );
 
    wp_localize_script('offplan-search', 'offplan_search_vars', array(
        'ajaxurl' => admin_url('admin-ajax.php'),
        'site_url' => get_site_url(),
    ));
}
 
 
 
    /**
     * Admin API settings
     */
    public static function ApiSettingsInit()
    {
        register_setting('off_plan_settings_group', 'off_plan_public_key');
 
        add_settings_section(
            'off_plan_api_settings_section',
            '',
            array(__CLASS__, 'off_plan_api_settings_section_callback'),
            'off_plan_settings_page'
        );
 
        add_settings_field(
            'off_plan_public_key',
            'Client Id',
            array(__CLASS__, 'public_key_field_callback'),
            'off_plan_settings_page',
            'off_plan_api_settings_section'
        );
    }
 
    public static function off_plan_api_settings_section_callback()
    {
        echo '<p>Enter your API keys below. You can find these keys in your Invest Off Plan account dashboard.</p>';
    }
 
    public static function public_key_field_callback()
    {
        $public_key = get_option('off_plan_public_key');
        $input_classes = empty($public_key)
            ? 'w-full px-4 py-2 border border-red-500 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-400'
            : 'w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400';
 
        echo '<input type="text" name="off_plan_public_key" value="' . esc_attr($public_key) . '" class="' . esc_attr($input_classes) . '" />';
        if (empty($public_key)) {
            echo '<p class="text-red-500 text-sm mt-1">Public Key is required.</p>';
        }
    }
 
    /**
     * Add custom body classes
     */
    public static function addBodyCustomClass($classes)
    {
        $classes[] = 'single-offplan';
        $classes[] = 'offplan-template';
        return $classes;
    }
 
    public static function addDeveloperBodyCustomClass($classes)
    {
        $classes[] = 'single-developer';
        $classes[] = 'developer-template';
        return $classes;
    }
 
public static function addLocationBodyCustomClass($classes)
{
    $classes[] = 'single-location';
    $classes[] = 'location-template';
    return $classes;
}
 
public static function addSearchBodyClass($classes)
{
    $classes[] = 'offplan-search-listing';
    $classes[] = 'search-template';
    return $classes;
}
 
 
}