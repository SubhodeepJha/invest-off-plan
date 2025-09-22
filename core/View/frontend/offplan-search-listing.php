<?php
 
/**
 * Template Name: Offplan Search Listing
 */
 
 
if (!defined('ABSPATH')) exit;
 
use App\Extensions\OffPlanApiClient;
use App\OffPlanOperations;
use App\Mappers\OffPlanObjectMapper;
 
 
add_filter('body_class', function($classes) {
    $classes[] = 'search'; // 👈 your custom class
    return $classes;
});
 
 
get_header();
 
// ✅ Read URL parameters (IDs or names)
$selected_property_type  = sanitize_text_field($_GET['property_type'] ?? '');
$selected_property_price = sanitize_text_field($_GET['property_price'] ?? '');
$selected_beds           = sanitize_text_field($_GET['beds'] ?? '');
$selected_property_logos = sanitize_text_field($_GET['property_logos'] ?? '');
$selected_property_category = sanitize_text_field($_GET['property_category'] ?? '');
 
// ✅ Fetch all objects for filters
$filter_all = [
    'lang'             => 'en',
    'filter'           => 'yes',
    'objects_per_page' => 20,
    'page'             => 1,
    'unit'             => 'foot',
    'object_status'    => 'active',
    'launch_type'      => 'New_launch',
];
 
$response_all = OffPlanApiClient::getOffplanObjects($filter_all);
$objects_all  = $response_all['data']['response'] ?? [];
 
// ✅ Populate filter arrays (using IDs)
$property_types = $developers = $beds = $prices = $locations = [];
 
foreach ($objects_all as $obj) {
    if (!empty($obj['Type']['id'])) {
        $property_types[$obj['Type']['id']] = $obj['Type']['name'];
    }
 
    if (!empty($obj['Organisation']['_id'])) {
        $developers[$obj['Organisation']['_id']] = $obj['Organisation']['organizationName'];
    }
 
    if (!empty($obj['project_id'])) {
        $locations[$obj['project_id']] = $obj['ShortName'] ?? $obj['title'] ?? $obj['project_id'];
    }
}
 
// ✅ Prepare price ranges
$price_options = [];
if (!empty($prices)) {
    $min_price = floor(min($prices) / 500000) * 500000;
    $max_price = ceil(max($prices) / 500000) * 500000;
 
    for ($p = $min_price; $p < $max_price; $p += 500000) {
        $price_options[] = [
            'value' => "{$p}-" . ($p + 500000),
            'label' => number_format($p) . " - " . number_format($p + 500000) . " AED",
        ];
    }
}
 
// ✅ Initial filter for results
$selected_view = $_GET['view'] ?? 'list';
$allowed_views = ['list', 'grid', 'map'];
if (!in_array($selected_view, $allowed_views)) {
    $selected_view = 'list';
}
 
$filter_initial = [
    'lang'             => 'en',
    'filter'           => 'yes',
    'objects_per_page' => ($selected_view === 'map') ? 15 : 6, // 👈 map shows 15
    'page'             => 1,
    'unit'             => 'foot',
    'object_status'    => 'active',
    'launch_type'      => 'New_launch',
];
 
// ✅ Apply filters
if ($selected_property_type) {
    $filter_initial['type_id'] = (int) $selected_property_type;
}
if ($selected_beds) {
    $filter_initial['layoutBedRoomCount'] = (int) $selected_beds;
}
if ($selected_property_price) {
    [$min_price_sel, $max_price_sel] = explode('-', $selected_property_price);
    $filter_initial['LayoutPriceMin'] = (int) $min_price_sel;
    $filter_initial['LayoutPriceMax'] = (int) $max_price_sel;
}
if ($selected_property_logos) {
    $filter_initial['organisation'] = $selected_property_logos;
}
if ($selected_property_category) {
    $filter_initial['project_id'] = $selected_property_category;
}
 
$response_initial = OffPlanApiClient::getOffplanObjects($filter_initial);
$items_initial    = $response_initial ? OffPlanObjectMapper::map($response_initial) : [];
$filter_params    = $response_initial['data']['filter_params'] ?? [];
 
$current_page = $filter_params['page'] ?? 1;
$last_page    = $filter_params['max_pages'] ?? 1;
?>
 
<section id="search-banner">
    <h1 class="wp-block-heading has-text-align-center has-ast-global-color-4-color has-text-color has-link-color wp-elements-972c51330a86eae09bbd98baa129b387" style="margin-bottom:5px">
        Search <em><span style="font-family: 'PT Serif',serif;font-weight: 400;">Results</span></em><span style="color: var(--ast-global-color-0);" class="stk-highlight">.</span>
    </h1>
 
    <p class="properties-location-name">
        <?php if ($selected_property_category && isset($locations[$selected_property_category])): ?>
    Properties in <?php echo esc_html($locations[$selected_property_category]); ?>.
<?php else: ?>
    Properties in All Locations.
<?php endif; ?>
 
    </p>
</section>
 
<div id="primary">
    <div class="ast-container">
        <section class="search-page sec-width">
            <div class="property-brand-wrapper" id="search-page-form">
                <div class="filter-controls-brand">
                    <div class="select-options-brand">
                        <div class="filter-first-part">
                            <select name="property_type" id="property_type">
                                <option value="">Property Type</option>
                                <?php foreach ($property_types as $id => $label): ?>
                                    <option value="<?= esc_attr($id) ?>" <?= selected($id, $selected_property_type, false) ?>>
                                        <?= esc_html($label) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
 
                            <select name="property_price" id="property_price">
                                <option value="">Price</option>
                                <?php foreach ($price_options as $opt): ?>
                                    <option value="<?= esc_attr($opt['value']) ?>" <?= selected($opt['value'], $selected_property_price, false) ?>>
                                        <?= esc_html($opt['label']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
 
                            <select name="beds" id="beds">
                                <option value="">Beds</option>
                                <?php foreach ($beds as $b): ?>
                                    <option value="<?= esc_attr($b) ?>" <?= selected($b, $selected_beds, false) ?>>
                                        <?= esc_html($b) ?> Beds
                                    </option>
                                <?php endforeach; ?>
                            </select>
 
                            <select name="property_logos" id="property_logos">
                                <option value="">Developers</option>
                                <?php foreach ($developers as $id => $name): ?>
                                    <option value="<?= esc_attr($id) ?>" <?= selected($id, $selected_property_logos, false) ?>>
                                        <?= esc_html($name) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
 
                            <select name="property_category" id="property_category">
    <option value="">Location</option>
    <?php foreach ($locations as $id => $title): ?>
        <option value="<?= esc_attr($id) ?>" <?= selected($id, $selected_property_category, false) ?>>
            <?= esc_html($title) ?>
        </option>
    <?php endforeach; ?>
</select>
 
                        </div>
 
                        <div class="filter_second_filter">
                            <select name="sort_by" id="sort_by">
                                <option value="">Sort By</option>
                                <option value="price_asc" <?php echo isset($_GET['sort_by']) && $_GET['sort_by'] === 'price_asc' ? 'selected' : ''; ?>>Price: Low to High</option>
                                <option value="price_desc" <?php echo isset($_GET['sort_by']) && $_GET['sort_by'] === 'price_desc' ? 'selected' : ''; ?>>Price: High to Low</option>
                                <option value="date_asc" <?php echo isset($_GET['sort_by']) && $_GET['sort_by'] === 'date_asc' ? 'selected' : ''; ?>>Date: Old to New</option>
                                <option value="date_desc" <?php echo isset($_GET['sort_by']) && $_GET['sort_by'] === 'date_desc' ? 'selected' : ''; ?>>Date: New to Old</option>
                                <option value="title_asc" <?php echo isset($_GET['sort_by']) && $_GET['sort_by'] === 'title_asc' ? 'selected' : ''; ?>>Title: A to Z</option>
                                <option value="title_desc" <?php echo isset($_GET['sort_by']) && $_GET['sort_by'] === 'title_desc' ? 'selected' : ''; ?>>Title: Z to A</option>
                            </select>
                        </div>
                    </div>
                </div>
 
                <div class="view-switcher">
                    <div class="switcher">
                        <button class="view-tab active" data-view="list">List View</button>
                        <button class="view-tab" data-view="grid">Grid View</button>
                        <button class="view-tab" data-view="map">Map View</button>
                    </div>
                </div>
 
                <!-- ✅ Results -->
                <div id="property-listing-results-brand" class="view-content active">
    <?php
    $selected_view = $_GET['view'] ?? 'list';
    $allowed_views = ['list', 'grid', 'map'];
    if (!in_array($selected_view, $allowed_views)) {
        $selected_view = 'list';
    }
 
    echo OffPlanOperations::loadView("frontend/offplan-listing/{$selected_view}", [
        'items' => $items_initial
    ], 'html');
    ?>
</div>
 
 
                <!-- ✅ Pagination -->
                <div id="offplan-search-pagination" class="ajax-pagination">
                    <?= OffPlanOperations::loadView(
                        'frontend/offplan-pagination',
                        ['current_page' => $current_page, 'last_page' => $last_page],
                        'html'
                    ); ?>
                </div>
            </div>
        </section>
    </div>
</div>
 
<?php
// Replace 718 with your page/post ID
$section_post = get_post(718);
if ($section_post) {
    echo apply_filters('the_content', $section_post->post_content);
}
?>
 
<!-- ✅ AJAX Script -->
 
 
<?php get_footer(); ?>
 
<script>
jQuery(document).ready(function($) {
    let currentView = new URLSearchParams(window.location.search).get('view') || 'list';
 
    function loadOffplanResults(page = 1) {
       
        const data = {
            action: 'load_offplan_search',
            page: page,
            objects_per_page: 6,
            property_type: $('#property_type').val(),
            property_price: $('#property_price').val(),
            beds: $('#beds').val(),
            property_logos: $('#property_logos').val(),
            property_category: $('#property_category').val(),
            sort_by: $('#sort_by').val(),
            view: currentView
        };
 
        $('#property-listing-results-brand').html(
            '<div class="loading-spinner"><img src="https://arloproperties.ae/wp-content/uploads/2025/08/spinner.gif" alt="Loading..." /></div>'
        );
 
        $.post(offplan_vars.ajaxurl, data, function(response) {
    if (response.success) {
        $('#property-listing-results-brand').html(response.data.html);
 
        // ✅ Only update pagination if not in map view
        if (currentView !== 'map') {
            $('#offplan-search-pagination').html(response.data.pagination);
        } else {
            $('#offplan-search-pagination').empty(); // clear it
        }
 
         const query = $.param(data);
        history.replaceState(null, null, query ? '?' + query : window.location.pathname);
 
 
        if (currentView === 'map' && typeof initPropertyMap === 'function') {
            initPropertyMap();
        }
    } else {
        $('#property-listing-results-brand').html('<p>Error loading results</p>');
    }
});
 
    }
 
    // Tab switching
    $(document).on('click', '.view-tab', function() {
        $('.view-tab').removeClass('active');
        $(this).addClass('active');
 
        currentView = $(this).data('view');
        loadOffplanResults();
    });
 
    // Filter change reload
    $('#property_type, #property_price, #beds, #property_logos, #property_category, #sort_by').on('change', function() {
        loadOffplanResults();
    });
 
    // Pagination click
    $(document).on('click', '.ajax-pagination a', function(e) {
        e.preventDefault();
        const page = $(this).data('page');
        if (page) loadOffplanResults(page);
    });
 
    // On load
    $('.view-tab').removeClass('active');
    $(`.view-tab[data-view="${currentView}"]`).addClass('active');
});
 
 
</script>
 
 
 
<?php
// Replace 718 with your page/post ID
$section_post = get_post(718);
if ($section_post) {
    echo apply_filters('the_content', $section_post->post_content);
}
?>