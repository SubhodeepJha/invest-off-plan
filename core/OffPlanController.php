<?php

namespace App;

use App\Action\OffPlanActions;
use App\Hook\OffPlanHooks;
use App\Extensions\OffPlanApiClient;
use App\Mappers\OffPlanObjectMapper;
use App\Mappers\DevelopersMapper;
use App\Mappers\LatestListingsMapper;
use App\Mappers\LocationListingMapper;

/**
 * OffPlanController
 * Plugin Controller
 */
class OffPlanController
{
    protected static $config;
    protected static $userId;
    protected static $wp_db;
    protected static $cssFiles;
    protected static $jsFiles;
    protected static $jsVars;
    protected static $shortCodes = array('OFFPLAN_LISTINGS', 'ALL_DEVELOPERS','LATEST_LISTINGS','LOCATION_LISTINGS','LOCATION_GRID_LISTINGS','OFFPLAN_SEARCH','OFFPLAN_MAP_SEARCH');
    protected static $admin_page_hook_suffix;

    /**
     * Method initialize
     *
     * @param $config $config [Defult setting]
     *
     * @return void
     */
    public static function initialize(array $config): void
    {

        global $wpdb;
        static::$wp_db = $wpdb;
        static::$config = $config;
        static::$userId = get_current_user_id();
        static::executeAdminAjax();
        static::executeSiteAjax();

        //Include script and style
        static::$cssFiles = array('offplan' => 'global.css'); //Global CSS
        static::$jsFiles = array('offplan' => 'global.js'); //Global js
        //Required varriables for script
        static::$jsVars = array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'imgpath' => static::$config['IMAGE_PATH'],
            'jspath' =>  static::$config['JS_PATH'],
            'site_url' =>  get_site_url(),
        );

        static::init();

        // Initialize actions
        OffPlanActions::initialize(static::$config);

        // Initialize hooks
        OffPlanHooks::initialize(static::$config);

        //Adding shortcodes
        if (!empty(static::$shortCodes) && is_array(static::$shortCodes)) {
            foreach (static::$shortCodes as $shortCode) {
                $method = strtolower($shortCode);
                if (method_exists(__CLASS__, $method)) {
                    add_shortcode($shortCode, array(__CLASS__, $method));		
                }
            }
        }
    }


    /**
     * Method executeAdminAjax
     *Catch all admin wordpress ajax request
     * @return void
     */
    public static function executeAdminAjax(): void
    {
        // add_action('wp_ajax_add_ajax', array(__CLASS__, 'add_ajax'));
    }

    /**
     * Method executeSiteAjax
     * Catch all wordpress ajax request
     * @return void
     */
    public static function executeSiteAjax(): void
{
    add_action('wp_ajax_load_offplan_listings', [__CLASS__, 'ajax_load_offplan_listings']);
    add_action('wp_ajax_nopriv_load_offplan_listings', [__CLASS__, 'ajax_load_offplan_listings']);

    add_action('wp_ajax_load_all_developer', [__CLASS__, 'ajax_load_all_developer']); 
    add_action('wp_ajax_nopriv_load_all_developer', [__CLASS__, 'ajax_load_all_developer']);	

    // ✅ FIXED: corrected to match your function name
    add_action('wp_ajax_load_location_grid_listings', [__CLASS__, 'ajax_load_location_grid_listings']); 
    add_action('wp_ajax_nopriv_load_location_grid_listings', [__CLASS__, 'ajax_load_location_grid_listings']);

    add_action('wp_ajax_filter_by_organization', [__CLASS__, 'ajax_load_filter_by_organization']);
    add_action('wp_ajax_nopriv_filter_by_organization', [__CLASS__, 'ajax_load_filter_by_organization']);

    // Search Ajax page
    add_action('wp_ajax_load_offplan_search', [__CLASS__, 'ajax_load_offplan_search']);
    add_action('wp_ajax_nopriv_load_offplan_search', [__CLASS__, 'ajax_load_offplan_search']);


    add_action('wp_ajax_load_offplan_map_search', [__CLASS__, 'ajax_load_offplan_map_search']);
    add_action('wp_ajax_nopriv_load_offplan_map_search', [__CLASS__, 'ajax_load_offplan_map_search']);

}



    /**
     * Method init
     * init the plugin and create menu
     *
     * @return void
     */
    public static function init(): void
    {
        $process = OffPlanOperations::checkRequest();
        if ($process) {
            add_action('admin_menu', array(__CLASS__, 'createMenu'));
            add_action('admin_enqueue_scripts', array(__CLASS__, 'enqueue_admin_assets'));
        }
    }

    /**
     * Method createMenu
     * Create the Admin menu
     *
     * @return void
     */
    public static function createMenu(): void
    {
        self::$admin_page_hook_suffix = add_menu_page(
            static::$config['Plugin_Name'], // Page title
            static::$config['Plugin_Name'], // Menu title
            'manage_options',               // Capability
            static::$config['Plugin_Prefix'] . 'admin',  // Menu slug
            array(__CLASS__, 'render_admin_pages'), // Callback function
            'dashicons-admin-site',         // Icon URL
            90                               // Position
        );
    }

    /**
     * Enqueue admin assets.
     *
     * @param string $hook
     * @return void
     */
    public static function enqueue_admin_assets(string $hook): void
    {
        if ($hook !== self::$admin_page_hook_suffix) {
            return;
        }
        wp_enqueue_script('tailwindcss', 'https://cdn.tailwindcss.com');
    }

    /**
     * Method render_admin_page
     * Render the admin pages content
     *
     * @return void
     */
    public static function render_admin_pages(): void
    {
        $action = (isset($_GET['action'])) ? $_GET['action'] : 'list';
        switch ($action) {
            case 'list':
                static::admin_page();
                break;
        }
    }

    /**
     * Method admin_page
     * Render the plugin main page
     * @return void
     */
    public static function admin_page(): void
    {
        $data = array(
            'logoimg' => static::$config['IMAGE_PATH'] . 'behomes_logo_full.png',
        );

        OffPlanOperations::loadView('admin/dashboard', $data);
    }

    


   /**
 * offplan_listings
 *
 * @param  mixed $atts
 * @param  mixed $content
 * @return string
 */
public static function offplan_listings($atts, $content = null): string {
    static::$cssFiles['offplan-listings'] = 'offplan-listings.css';
    static::$jsFiles['offplan-listings'] = 'offplan-listings.js';
    static::$jsVars['ajaxurl'] = admin_url('admin-ajax.php');

    OffPlanOperations::addStyle(static::$cssFiles);
    OffPlanOperations::addScript(static::$jsFiles, static::$jsVars);

    $page = get_query_var('paged') ? get_query_var('paged') : 1;

    $atts = shortcode_atts([
        'lang'             => 'en',
        'filter'           => 'yes',
        'objects_per_page' => 6,
        'page'             => $page,
        'unit'             => 'foot',
        'object_status'    => 'active',
		'object_until'     =>  5,
    ], $atts);

    $filter = [
        'lang'             => $atts['lang'],
        'filter'           => $atts['filter'],
        'objects_per_page' => $atts['objects_per_page'],
        'page'             => $page,
        'unit'             => $atts['unit'],
        'object_status'    => $atts['object_status'],
        'launch_type'      => 'Popular', // ✅ enforced
		'object_until'     =>  $atts['object_until'],
    ];

    $response = OffPlanApiClient::getOffplanObjects($filter);
    $items = $response ? OffPlanObjectMapper::map($response) : [];
    $filter_params = $response['data']['filter_params'] ?? [];
    $current_page = $filter_params['page'] ?? 1;
    $last_page = $filter_params['max_pages'] ?? 1;

    return '
    <div id="offplan-listings-container">' .
        OffPlanOperations::loadView('frontend/offplan-listing', ['items' => $items], 'html') .
    '</div>
    <div id="offplan-pagination-container">' .
        OffPlanOperations::loadView('frontend/offplan-pagination', [
            'current_page' => $current_page,
            'last_page'    => $last_page
        ], 'html') .
    '</div>';
}

/**
 * AJAX handler for normal listings
 */
/**
 * AJAX handler for normal listings
 */
public static function ajax_load_offplan_listings() {
    $page = intval($_POST['page'] ?? 1);
    $object_until = intval($_POST['object_until'] ?? 5); // ✅ get from request

    $filter = [
        'lang'             => 'en',
        'filter'           => 'yes',
        'objects_per_page' => 6,
        'page'             => $page,
        'unit'             => 'foot',
        'object_status'    => 'active',
        'launch_type'      => 'Popular', // ✅ enforced
        'object_until'     => $object_until, // ✅ use variable, not string
    ];

    $response = OffPlanApiClient::getOffplanObjects($filter);
    $items = $response ? OffPlanObjectMapper::map($response) : [];
    $filter_params = $response['data']['filter_params'] ?? [];
    $current_page = $filter_params['page'] ?? 1;
    $last_page = $filter_params['max_pages'] ?? 1;

    wp_send_json_success([
        'html'       => OffPlanOperations::loadView('frontend/offplan-listing', ['items' => $items], 'html'),
        'pagination' => OffPlanOperations::loadView('frontend/offplan-pagination', [
            'current_page' => $current_page,
            'last_page'    => $last_page
        ], 'html')
    ]);
}



// *
//  * Shortcode: [OFFPLAN_SEARCH]
//  */
 
public static function offplan_search($atts, $content = null): string
{
    static::$cssFiles['offplan-search'] = 'offplan-search.css';
    static::$jsFiles['offplan-search'] = 'offplan-search.js';
    static::$jsVars['ajaxurl'] = admin_url('admin-ajax.php');
 
    OffPlanOperations::addStyle(static::$cssFiles);
    OffPlanOperations::addScript(static::$jsFiles, static::$jsVars);
 
    $atts = shortcode_atts([
        'lang'             => 'en',
        'unit'             => 'foot',
        'object_status'    => 'active',
        'objects_per_page' => 30,
    ], $atts);
 
    $response = OffPlanApiClient::getOffplanObjects([
        'lang'             => $atts['lang'],
        'filter'           => 'yes',
        'objects_per_page' => $atts['objects_per_page'],
        'page'             => 1,
        'unit'             => $atts['unit'],
        'object_status'    => $atts['object_status'],
    ]);
 
  if (!empty($atts['objects_per_page'])) {
        $params['objects_per_page'] = $atts['objects_per_page'];
    }

    $objects        = $response['data']['response'] ?? [];
    if (defined('WP_DEBUG') && WP_DEBUG) {
    error_log("==== Extracted Objects ====");
    error_log(print_r($objects, true));
}

    $property_types = [];
    $developers     = [];
    $beds           = [];
    $prices         = [];
    $locations      = [];
 
    foreach ($objects as $obj) {
     
 
         if (!empty($obj['Type']['id']) && !empty($obj['Type']['name'])) {
        $property_types[$obj['Type']['id']] = $obj['Type']['name'];
    }
 
        // Developers
        if (!empty($obj['Organisation']['_id'])) {
            $developers[$obj['Organisation']['_id']] = $obj['Organisation']['organizationName'];
        }
 
        // Locations / Projects
        if (!empty($obj['project_id'])) {
            $locations[$obj['project_id']] = $obj['ShortName'] ?? $obj['title'] ?? $obj['project_id'];
        }
    }
 
    $beds = array_unique($beds);
    sort($beds);
 
    $price_options = [];
    if (!empty($prices)) {
        $min_price = floor(min($prices) / 500000) * 500000;
        $max_price = ceil(max($prices) / 500000) * 500000;
 
        for ($p = $min_price; $p < $max_price; $p += 500000) {
            $price_options[] = [
                'value' => "{$p}-" . ($p + 500000),
                'label' => number_format($p) . " - " . number_format($p + 500000) . " AED"
            ];
        }
    }
 
    ob_start();
    ?>
        <div class="property-brand-wrapper">
         <form id="property-filter-form-brand" class="property-filter-bar-brand" method="GET" action="<?= esc_url(site_url('/offplan-search-listing/')) ?>">
         <div class="filter-controls-brand">
                <div class="select-options-brand">  
         
         <select id="property_type" name="property_type">
    <option value="">Property Type</option>
    <?php foreach ($property_types as $id => $label): ?>
        <option value="<?= esc_attr($id) ?>"><?= esc_html($label) ?></option>
    <?php endforeach; ?>
</select>
 
 
            <select id="property_price" name="property_price">
                <option value="">Price Range</option>
                <?php foreach ($price_options as $opt): ?>
                    <option value="<?= esc_attr($opt['value']) ?>"><?= esc_html($opt['label']) ?></option>
                <?php endforeach; ?>
            </select>
 
            <select id="beds" name="beds">
                <option value="">Beds</option>
                <?php foreach ($beds as $b): ?>
                    <option value="<?= esc_attr($b) ?>"><?= esc_html($b) ?> Beds</option>
                <?php endforeach; ?>
            </select>
 
            <select id="property_logos" name="property_logos">
                <option value="">Developers</option>
                <?php foreach ($developers as $id => $name): ?>
                    <option value="<?= esc_attr($id) ?>"><?= esc_html($name) ?></option>
                <?php endforeach; ?>
            </select>
 
                <!-- <select id="property_category" name="property_category">
                    <option value="">Location / Project</option>
                <?php foreach ($locations as $id => $title): ?>
                    <option value="<?= esc_attr($id) ?>"><?= esc_html($title) ?></option>
                <?php endforeach; ?>
            </select> -->
                </div>
                <div class="search-box-brand">
                    <input type="text" name="property_category" id="property_category" placeholder="Location/Project">
                    <button type="submit" id="search_brand" class="search-button-brand">Search <img src="https://arloproperties.ae/wp-content/uploads/2025/08/Vector.png"></button>
                    <button type="button" id="clear_filters_brand" class="search-button-brand" style="display:none;">Clear <img src="https://arloproperties.ae/wp-content/uploads/2025/08/Vector.png"></button>
                </div>
                </div>
            <!-- <button type="submit">Search</button> -->
        </form>
    </div>
    <?php
    return ob_get_clean();
}
 
 
public static function ajax_load_offplan_search() {
        
    $page   = intval($_POST['page'] ?? 1);
    $view   = sanitize_text_field($_POST['view'] ?? 'list');
    $per_page = intval($_POST['objects_per_page'] ?? 6); // fallback 6

    $allowed_views = ['list','grid','map'];
    if (!in_array($view, $allowed_views)) {
        $view = 'list';
    }

   if ($view === 'map') {
        $per_page = 15; // 👈 force 15 items for map
    }

    $filters = [
        'lang'             => 'en',
        'filter'           => 'yes',
        'objects_per_page' => $per_page,
        'page'             => $page,
        'unit'             => 'foot',
        'object_status'    => 'active',
        'launch_type'      => 'New_launch',
    ];

    if (!empty($_POST['property_type'])) {
        $filters['type_id'] = (int) $_POST['property_type'];
    }
    if (!empty($_POST['beds'])) {
        $filters['layoutBedRoomCount'] = (int) $_POST['beds'];
    }
    if (!empty($_POST['property_price'])) {
        [$min, $max] = explode('-', $_POST['property_price']);
        $filters['LayoutPriceMin'] = (int) $min;
        $filters['LayoutPriceMax'] = (int) $max;
    }
    if (!empty($_POST['property_logos'])) {
        $filters['organisation'] = sanitize_text_field($_POST['property_logos']);
    }
    if (!empty($_POST['property_category'])) {
    $filters['project_id'] = sanitize_text_field($_POST['property_category']);
}

    // ✅ Correct call
    $response = OffPlanApiClient::getOffplanObjects($filters);

    $items  = $response ? OffPlanObjectMapper::map($response) : [];
    $params = $response['data']['filter_params'] ?? [];

    $current_page = $params['page'] ?? 1;
    $last_page    = $params['max_pages'] ?? 1;

    wp_send_json_success([
        'html'       => OffPlanOperations::loadView("frontend/offplan-listing/{$view}", [
            'items' => $items
        ], 'html'),
        'pagination' => OffPlanOperations::loadView('frontend/offplan-pagination', [
            'current_page' => $current_page,
            'last_page'    => $last_page
        ], 'html'),
    ]);
}























 /**
     * Latest_launch_offplan_listings
     *
     * @param  mixed $atts
     * @param  mixed $content
     * @return string
     */

public static function latest_listings($atts, $content = null): string
{
    static::$cssFiles['latest-listings'] = 'latest-listings.css';
    static::$jsFiles['latest-listings'] = 'latest-listings.js';   

    OffPlanOperations::addStyle(static::$cssFiles);
    OffPlanOperations::addScript(static::$jsFiles, static::$jsVars);
    $page = (get_query_var('paged')) ? get_query_var('paged') : 1;
 
    $atts = shortcode_atts([
        'lang' => 'en',
        'filter' => 'yes',
        'page' => $page,
		'objects_per_page' => 7,
        'unit' => 'foot',
        'object_status' => 'active',
        'launch_type' => 'New_launch'
    ], $atts);

    $filter = [
        'lang' => $atts['lang'],
        'filter' => $atts['filter'],
        'objects_per_page' => $atts['objects_per_page'],
        'page' => $atts['page'],
        'unit' => $atts['unit'],
        'object_status' => $atts['object_status'],
        'launch_type' => $atts['launch_type']
    ];

    $response = OffPlanApiClient::getOffplanObjects($filter);
// var_dump($response);
    if ($response != null) {
        $mapped_response = LatestListingsMapper::map($response);
        // var_dump($mapped_response);
        return OffPlanOperations::loadView(
            'frontend/lastest-listing',
            ['items' => $mapped_response, 'site_url' => get_site_url()],
            'html'
        );
    }

    return 'Error fetching latest listing plans';
}




/**
     * Based_on_location_slider_offplan_listings
     *
     * @param  mixed $atts
     * @param  mixed $content
     * @return string
     */

public static function location_listings($atts, $content = null): string
{
    static::$cssFiles['location-listings'] = 'latest-listings.css';
    static::$jsFiles['location-listings'] = 'latest-listings.js';   

    OffPlanOperations::addStyle(static::$cssFiles);
    OffPlanOperations::addScript(static::$jsFiles, static::$jsVars);
    $page = (get_query_var('paged')) ? get_query_var('paged') : 1;
 
    $atts = shortcode_atts([
        'lang' => 'en',
        'filter' => 'yes',
        'page' => $page,
        'unit' => 'foot',
        'object_status' => 'active'
    ], $atts);

    $filter = [
        'lang' => $atts['lang'],
        'filter' => $atts['filter'],
        // 'objects_per_page' => $atts['objects_per_page'],
        'page' => $atts['page'],
        'unit' => $atts['unit'],
        'object_status' => $atts['object_status']
    ];

    $response = OffPlanApiClient::getOffplanObjects($filter);
// var_dump($response);
    if ($response != null) {
        $mapped_response = LocationListingMapper::map($response);
        // var_dump($mapped_response);
        return OffPlanOperations::loadView(
            'frontend/location-listing',
            ['items' => $mapped_response, 'site_url' => get_site_url()],
            'html'
        );
    }

    return 'Error fetching location listing plans';
}



/**
 * Location_grid_listings
 *
 * @param  mixed $atts
 * @param  mixed $content
 * @return string
 */
public static function location_grid_listings($atts, $content = null): string
{
    // Use unique handles for grid
    static::$cssFiles['location-grid-listings'] = 'location-listings.css';
    static::$jsFiles['location-grid-listings'] = 'location-listings.js';

    // Merge vars, don’t overwrite
    static::$jsVars = array_merge(static::$jsVars, [
        'ajaxurl' => admin_url('admin-ajax.php'),
    ]);

    OffPlanOperations::addStyle(static::$cssFiles);
    OffPlanOperations::addScript(static::$jsFiles, static::$jsVars);

    $page = (get_query_var('paged')) ? get_query_var('paged') : 1;

    $atts = shortcode_atts([
        'lang'             => 'en',
        'filter'           => 'yes',
        'objects_per_page' => 6,
        'page'             => $page,
        'unit'             => 'foot',
        'object_status'    => 'active',
        'launch_type'      => 'New_launch'
    ], $atts);

    // Filter for paginated grid
    $filter = [
        'lang'             => $atts['lang'],
        'filter'           => $atts['filter'],
        'objects_per_page' => $atts['objects_per_page'],
        'page'             => $atts['page'],
        'unit'             => $atts['unit'],
        'object_status'    => $atts['object_status'],
        'launch_type'      => $atts['launch_type']
    ];

    // Filter for all items (dropdown)
    $filter_all = [
        'lang'             => $atts['lang'],
        'filter'           => 'yes',
        'objects_per_page' => 50, // Fetch all for dropdown
        'page'             => 1,
        'unit'             => $atts['unit'],
        'object_status'    => $atts['object_status'],
        'launch_type'      => $atts['launch_type']
    ];

    $response = OffPlanApiClient::getOffplanObjects($filter);
    $response_all = OffPlanApiClient::getOffplanObjects($filter_all);

    if ($response != null) {
        $mapped_response = LocationListingMapper::map($response);
        $mapped_all = LocationListingMapper::map($response_all);

        $filter_params = $response['data']['filter_params'] ?? [];
        $current_page  = $filter_params['page'] ?? 1;
        $last_page     = $filter_params['max_pages'] ?? 1;

        return '
            <div id="location-grid-listings-container">'
                . OffPlanOperations::loadView('frontend/location-grid-listing', [
                    'items' => $mapped_response,
                    'all_items' => $mapped_all, // Pass all items for dropdown
                    'site_url' => get_site_url()
                ], 'html') .
            '</div>
            <div id="location-grid-pagination-container">'
                . OffPlanOperations::loadView('frontend/location-grid-pagination', [
                    'current_page' => $current_page,
                    'last_page'    => $last_page
                ], 'html') .
            '</div>';
    }

    return '<p>Error fetching Off plans</p>';
}


    /**
     * AJAX handler for listings
     */
    public static function ajax_load_location_grid_listings()
{
    $page = isset($_POST['page']) ? intval($_POST['page']) : 1;

    $filter = [
        'lang'             => 'en',
        'filter'           => 'yes',
        'objects_per_page' => 6,
        'page'             => $page,
        'unit'             => 'foot',
        'object_status'    => 'active',
        'launch_type'      => 'New_launch'
    ];

    $response = OffPlanApiClient::getOffplanObjects($filter);

    if (!empty($response)) {
        $mapped_response = LocationListingMapper::map($response);

        $filter_params = $response['data']['filter_params'] ?? [];
        $current_page  = $filter_params['page'] ?? 1;
        $last_page     = $filter_params['max_pages'] ?? 1;

        wp_send_json_success([
            'html' => OffPlanOperations::loadView(
                'frontend/location-grid-listing',
                ['items' => $mapped_response],
                'html'
            ),
            'pagination' => OffPlanOperations::loadView(
                'frontend/location-grid-pagination',
                ['current_page' => $current_page, 'last_page' => $last_page],
                'html'
            )
        ]);
    }

    wp_send_json_error(['message' => 'Error fetching listings']);
}



public static function ajax_load_filter_by_organization() {
    $page = isset($_POST['page']) ? intval($_POST['page']) : 1;
    $org  = sanitize_text_field($_POST['org'] ?? '');

    // Fetch all objects for dropdown
    $filter_all = [
        'lang' => 'en',
        'filter' => 'yes',
        'objects_per_page' => 50, // fetch all for dropdown
        'page' => 1,
        'unit' => 'foot',
        'object_status' => 'active',
        'launch_type' => 'New_launch'
    ];

    $response_all = OffPlanApiClient::getOffplanObjects($filter_all);

    if (!empty($response_all)) {
        $mapped_all = LocationListingMapper::map($response_all);

        // Filter for grid/pagination
        $filtered_items = $mapped_all;
        if ($org) {
            $filtered_items = array_filter($mapped_all, fn($item) =>
                ($item['organization']['organizationName'] ?? '') === $org
            );
        }

        $objects_per_page = 6;
        $total_items = count($filtered_items);
        $last_page = ceil($total_items / $objects_per_page);
        $offset = ($page - 1) * $objects_per_page;
        $paged_items = array_slice($filtered_items, $offset, $objects_per_page);

        wp_send_json_success([
            'html' => OffPlanOperations::loadView(
                'frontend/location-grid-listing',
                [
                    'items' => $paged_items,
                    'all_items' => $mapped_all, // Pass all for dropdown
                    'org' => $org
                ],
                'html'
            ),
            'pagination' => OffPlanOperations::loadView(
                'frontend/location-grid-pagination',
                ['current_page' => $page, 'last_page' => $last_page],
                'html'
            )
        ]);
    }

    wp_send_json_error(['message' => 'Error fetching listings']);
}






       
    /**
     * all_developers
     *
     * @param  mixed $atts
     * @param  mixed $content
     * @return string
     */
public static function all_developers($atts, $content = null): string
{
    static::$cssFiles['developers-all'] = 'developers-all.css';
    static::$jsFiles['developers-all'] = 'developers-all.js';   

    OffPlanOperations::addStyle(static::$cssFiles);
    OffPlanOperations::addScript(static::$jsFiles, static::$jsVars);

    $cursor = (get_query_var('cursor')) ? get_query_var('cursor') : 1;

    $atts = shortcode_atts([
        'cursor' => $cursor,
        'limit'  => 6,
    ], $atts);

    $filter = [
        'cursor' => intval($atts['cursor']),
        'limit'  => intval($atts['limit']),
    ];

    $response = OffPlanApiClient::getDevelopers($filter);

    if (!empty($response['data']['response'])) {
        $mapped = DevelopersMapper::map($response);
        $current_cursor = $response['data']['cursor'] ?? $atts['cursor'];
        $totalPages     = $response['data']['totalPages'] ?? 1;

        return '
            <div id="all-developers-container">'
                . OffPlanOperations::loadView('frontend/all-developers', [
                    'items' => $mapped,
                    'site_url' => get_site_url()
                ], 'html') .
            '</div>
            <div id="developers-pagination-container">'
                . OffPlanOperations::loadView('frontend/all-developer-pagination', [
                    'current_page' => $current_cursor,
                    'last_page'    => $totalPages
                ], 'html') .
            '</div>';
    }

    return '<p>No developers found</p>'; 
}



public static function ajax_load_all_developer()
{
    $atts = wp_parse_args($_POST, [
        'cursor' => 1,
        'limit'  => 6,
    ]);

    $filter = [
        'cursor' => intval($atts['cursor']),
        'limit'  => intval($atts['limit']),
    ];

    $response = OffPlanApiClient::getDevelopers($filter);

    if (!empty($response['data']['response'])) {
        $mapped_response = DevelopersMapper::map($response);
        $current_cursor = $response['data']['cursor'] ?? $filter['cursor'];
        $totalPages     = $response['data']['totalPages'] ?? 1;

        wp_send_json_success([
            'html' => OffPlanOperations::loadView(
                'frontend/all-developers',
                ['items' => $mapped_response],
                'html'
            ),
            'pagination' => OffPlanOperations::loadView(
                'frontend/all-developer-pagination',
                ['current_page' => $current_cursor, 'last_page' => $totalPages],
                'html'
            )
        ]);
    }

    wp_send_json_error(['message' => 'Error fetching developers']);
}





/**
 * Shortcode: [OFFPLAN_MAP_SEARCH]
 * Shows a search box and a map that displays results by location
 */
public static function offplan_map_search($atts, $content = null): string
{
    static::$cssFiles['offplan-map-search'] = 'offplan-map-search.css';
    static::$jsFiles['offplan-map-search'] = 'offplan-map-search.js';
    static::$jsVars['ajaxurl'] = admin_url('admin-ajax.php');

    OffPlanOperations::addStyle(static::$cssFiles);
    OffPlanOperations::addScript(static::$jsFiles, static::$jsVars);

    ob_start(); ?>
    <div class="map-search-wrapper">
        <form id="map-search-form">
            <input type="text" id="map-search-input" name="location" placeholder="Enter Location">
            <button type="submit">Search</button>
        </form>

        <div id="map-search-results">
            <div id="map-search-map" style="height: 500px; width: 100%;"></div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}

/**
 * AJAX handler for [OFFPLAN_MAP_SEARCH]
 */
public static function ajax_load_offplan_map_search()
{
    $location = sanitize_text_field($_POST['location'] ?? '');
    $page     = intval($_POST['page'] ?? 1);

    $filters = [
        'lang'             => 'en',
        'filter'           => 'yes',
        'objects_per_page' => 20,
        'page'             => $page,
        'unit'             => 'foot',
        'object_status'    => 'active',
    ];

    // If user typed a location, filter by it
    if (!empty($location)) {
        $filters['project_id'] = $location;
    }

    $response = OffPlanApiClient::getOffplanObjects($filters);
    $items    = $response ? OffPlanObjectMapper::map($response) : [];

    wp_send_json_success([
        'items' => $items,
    ]);
}






}
add_action('init', function () { add_rewrite_rule( '^offplan-search-listing/?$', 'index.php?pagename=offplan-search-listing', 'top' ); });