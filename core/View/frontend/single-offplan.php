<?php
/**
 * Single OffPlan template
 * Expects mapped project in get_query_var('offplan_project')
 */

get_header();

$project = get_query_var('offplan_project');
if (empty($project) || !is_array($project)) {
    status_header(404);
    echo '<h1>Project not found</h1>';
    return;
}

// Payment Plan
$on_booking   = '';
$after_booking = '';
$on_handover  = '';

if (!empty($project['payment_plan'])) {
    foreach ($project['payment_plan'] as $plan) {
        if (strpos($plan['name'], 'booking') !== false && $on_booking === '') {
            $on_booking = $plan['percentage'];
        } elseif (strpos($plan['name'], 'after') !== false) {
            $after_booking = $plan['percentage'];
        } elseif (strpos($plan['name'], 'handover') !== false) {
            $on_handover = $plan['percentage'];
        }
    }
}

$title = $project['short_name'] ?? 'Off Plan Project';
?>

<?php if (!empty($project['images'][0])): ?>
<section id="property-banner" style="background-image: url('<?= esc_url($project['images'][0]) ?>');">
    <h1><?= esc_html($title) ?>.</h1>
    <?php if (!empty($project['location'])): ?>
        <div class="location">
            <img src="https://investoffplan.com/wp-content/uploads/2025/09/Vector17.png" class="l-img">
            <?= esc_html($project['location']) ?>
        </div>
    <?php endif; ?>
</section>
<?php endif; ?>

<div id="primary" <?php astra_primary_class(); ?>>
<section class="sec-width details-sec">
    <div class="wp-block-cover__inner-container">
        <div class="details-grid">
            <div class="detail-info">
                <p class="pt-serif"><img src="https://investoffplan.com/wp-content/uploads/2025/09/price.png" alt=""> Starting Price</p>
                <?php if (!empty($project['price'])): ?>
                    <h5><?= esc_html($project['price']) ?></h5>
                <?php endif; ?>
            </div>

            <div class="detail-info">
                <p class="pt-serif"><img src="https://investoffplan.com/wp-content/uploads/2025/09/date.png" alt=""> Completion Date</p>
                <?php if (!empty($project['delivery_date'])): ?>
                    <h5>
                        <?php
                        $delivery = $project['delivery_date'];
                        if (is_numeric($delivery)) {
                            $timestampRaw = (int) $delivery;
                            $timestamp = ($timestampRaw > 9999999999) ? (int) ($timestampRaw / 1000) : $timestampRaw;
                        } elseif (strtotime($delivery) !== false) {
                            $timestamp = strtotime($delivery);
                        } else {
                            $timestamp = null;
                        }
                        if ($timestamp) {
                            $month   = (int) date('m', $timestamp);
                            $year    = date('Y', $timestamp);
                            $quarter = 'Q' . ceil($month / 3);
                            echo esc_html($quarter . ' ' . $year);
                        } else {
                            echo esc_html($delivery);
                        }
                        ?>
                    </h5>
                <?php endif; ?>
            </div>

            <div class="detail-info">
                <p class="pt-serif"><img src="https://investoffplan.com/wp-content/uploads/2025/09/payment.png" alt=""> Payment Plan</p>
                <?php
                $percentages = array_filter([$on_booking, $after_booking, $on_handover]);
                if (!empty($percentages)):
                ?>
                    <h5><?= esc_html(implode('/', $percentages)) ?></h5>
                <?php endif; ?>
            </div>

            <div class="detail-info">
                <p class="pt-serif"><img src="https://investoffplan.com/wp-content/uploads/2025/09/property.png" alt=""> Property Type</p>
                <?php if (!empty($project['type'])): ?>
                    <h5><?= esc_html($project['type']) ?></h5>
                <?php endif; ?>
            </div>

            <div class="detail-info">
                <p class="pt-serif"><img src="https://investoffplan.com/wp-content/uploads/2025/09/developer.png" alt=""> Developer</p>
                <?php if (!empty($project['developer'])): ?>
                    <img src="<?= esc_url($project['developer']) ?>" alt="<?= esc_attr($project['short_name']) ?>" class="dev-img">
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<section class="gallery-sec sec-width single-sec-padding">
    <div class="wp-block-cover__inner-container">
        <div class="gallery-container">
            <div class="gallery-tabs">
                <button class="tab active" data-tab="interior">Interior</button>
                <button class="tab" data-tab="exterior">Exterior</button>
            </div>

            <div class="gallery-grid" id="interior">
                <?php if (!empty($project['images']) && isset($project['images'][1])): ?>
                    <div class="main-photo">
                        <img src="<?= esc_url($project['images'][1]) ?>" alt="<?= esc_attr($title) ?>">
                    </div>
                    <?php foreach (array_slice($project['images'], 2, 4) as $img): ?>
                        <div class="small-photo">
                            <img src="<?= esc_url($img) ?>" alt="<?= esc_attr($title) ?>">
                        </div>
                    <?php endforeach; ?>
                    <button class="show-all" data-gallery="interior">Show All Photos</button>
                <?php endif; ?>
            </div>

            <div class="gallery-grid hidden" id="exterior">
                <?php if (!empty($project['images']) && isset($project['images'][0])): ?>
                    <div class="main-photo">
                        <img src="<?= esc_url($project['images'][0]) ?>" alt="<?= esc_attr($title) ?>">
                    </div>
                    <?php foreach (array_slice($project['images'], 1, 4) as $img): ?>
                        <div class="small-photo">
                            <img src="<?= esc_url($img) ?>" alt="<?= esc_attr($title) ?>">
                        </div>
                    <?php endforeach; ?>
                    <button class="show-all" data-gallery="exterior">Show All Photos</button>
                <?php endif; ?>
            </div>

            <div class="lightbox hidden" id="lightbox">
                <span class="close">&times;</span>
                <div class="lightbox-content">
                    <button class="prev">&#10094;</button>
                    <img id="lightbox-img" src="" alt="">
                    <button class="next">&#10095;</button>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="sec-width single-sec-padding">
    <div class="wp-block-cover__inner-container">
        <div class="des-btn">
            <div class="single-description">
                <div class="description-text collapsed">
                    <?= wp_kses_post(wpautop($project['description'] ?? '')) ?>
                </div>
                <a class="read-more-btn">Read More</a>
            </div>
            <div class="d-buttons">
                <a href="#">Discover More <img src="https://investoffplan.com/wp-content/uploads/2025/09/b-arrow.png" alt=""></a>
                <a href="#">Request Brochure <img src="https://investoffplan.com/wp-content/uploads/2025/09/b-arrow.png" alt=""></a>
                <a href="#">Get ROI Estimate <img src="https://investoffplan.com/wp-content/uploads/2025/09/b-arrow.png" alt=""></a>
            </div>
        </div>
    </div>
</section>


<section class="sec-width single-sec-padding"> 
    <div class="wp-block-cover__inner-container"> 
        <div class="single-payment-plan"> 
            <?php if (!empty($on_booking)): ?> 
                <div class="percentage"> 
                    <h3><em><?= esc_html($on_booking) ?>%</em></h3> 
                    <h5 class="ribbon">Down Payment</h5> 
                    <p>On Booking</p> 
                </div>
            <?php endif; ?> 
            <?php if (!empty($after_booking)): ?> 
                <div class="percentage"> 
                    <h3><em><?= esc_html($after_booking) ?>%</em></h3> 
                    <h5 class="ribbon">During Construction</h5> 
                    <p>Easy Instalments</p> 
                </div> 
            <?php endif; ?> 
            <?php if (!empty($on_handover)): ?> 
                <div class="percentage"> 
                    <h3><em><?= esc_html($on_handover) ?>%</em></h3> 
                    <h5 class="ribbon">On Handover</h5> 
                    <p>100% Completion</p> 
                </div> 
            <?php endif; ?> 
        </div> 
    </div> 
</section>


<?php if (!empty($project['floorplans'])): ?>
<?php
    // Group floorplans by bedroom count
    $grouped = [];
    foreach ($project['floorplans'] as $fp) {
        $bed = $fp['bedrooms'] ?? 'Unknown';
        if (!isset($grouped[$bed])) {
            $grouped[$bed] = [
                'areas'   => [],
                'schemes' => [],
            ];
        }
        if (!empty($fp['total_area'])) {
            $grouped[$bed]['areas'][] = (float) $fp['total_area'];
        }
        if (!empty($fp['scheme'])) {
            if (is_array($fp['scheme'])) {
                $grouped[$bed]['schemes'] = array_merge($grouped[$bed]['schemes'], $fp['scheme']);
            } else {
                $grouped[$bed]['schemes'][] = $fp['scheme'];
            }
        }
    }
?>
<section class="sec-width single-sec-padding" style="background-color: #F8F8F8">
    <div class="wp-block-cover__inner-container">
        <h2 class="accordion-heading">
            The <em><span class="pt-serif" style="font-weight: 400;">Floorplans</span></em><span style="color: #EE3C3A">.</span>
        </h2>
        <div class="accordion-container">
            <?php foreach ($grouped as $bed => $data): ?>
                <?php
                    $minArea = !empty($data['areas']) ? min($data['areas']) : null;
                    $maxArea = !empty($data['areas']) ? max($data['areas']) : null;
                    $areaText = $minArea && $maxArea
                        ? $minArea . ' - ' . $maxArea
                        : ($minArea ?: 'Total Area');
                ?>
                <div class="accordion-item">
                    <div class="accordion-title">
                        <span class="accordion-left">
                            <img src="https://investoffplan.com/wp-content/uploads/2025/09/bed.png" alt="">
                            <?= esc_html($bed) ?> Beds
                        </span>
                        <span class="accordion-right">
                            <img src="https://investoffplan.com/wp-content/uploads/2025/09/sqft.png" alt="">
                            <?= esc_html($areaText) ?> Sqft
                        </span>
                        <span class="accordion-icon">
                            <img src="https://investoffplan.com/wp-content/uploads/2025/09/plus.png" alt="toggle">
                        </span>
                    </div>

                    <div class="accordion-content">
                        <div class="floorplans-grid">
                            <?php if (!empty($data['schemes'])): ?>
                                <?php foreach ($data['schemes'] as $scheme): ?>
                                    <div class="floorplan">
                                        <img src="<?= esc_url($scheme) ?>" alt="Floorplan">
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p>No floorplan available.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="wp-block-button download-brochure-btn">
            <a href="#" class="wp-block-button__link">Download All Floorplans <img src="https://investoffplan.com/wp-content/uploads/2025/09/right-arrow.png"></a>
        </div>
    </div>
</section>
<?php endif; ?>



<?php if (!empty($project['features'])): ?>
    <section class="sec-width single-sec-padding" style="background-color: #F8F8F8">
        <div class="wp-block-cover__inner-container">
            <div class="amenities">
                <h2>The <em><span class="pt-serif" style="font-weight: 400;">Amenities</span></em><span style="color: #EE3C3A">.</span></h2>
                <div class="amenities-grid">
                    <?php foreach ($project['features'] as $feature): ?>
                        <div class="amenity-item">
                            <span class="amenity-text"><?= esc_html($feature['name']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="wp-block-button download-brochure-btn">
                    <?php if (!empty($project['folder'][0]['file_url']) && $project['folder'][0]['status'] === 'Active'): ?>
                        <?php $file = $project['folder'][0]; ?>
                        <a href="<?= esc_url($file['file_url']) ?>" class="wp-block-button__link" target="_blank" download="<?= esc_attr($file['custom_name'] ?? $file['file_name']) ?>">
                            Download Brochure <img src="https://investoffplan.com/wp-content/uploads/2025/09/right-arrow.png">
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>
</div><!-- #primary -->



<?php
// Replace 718 with your page/post ID
$section_post = get_post(868);
if ($section_post) {
    echo apply_filters('the_content', $section_post->post_content);
}
?>


<?php get_footer(); ?>
