<?php
if (!defined('ABSPATH')) exit;
 
use App\Extensions\OffPlanApiClient;
use App\OffPlanOperations;
use App\Mappers\OffPlanObjectMapper;
 
if (empty($items)) {
    echo '<p>No properties found.</p>';
    return;
}
 
 
 
?>
 
<div class="featured-list">
<?php foreach ($items as $item): ?>
<?php $permalink = rtrim(($site_url ?? ''), '/') . '/off-plan/' . urlencode($item['project_id']); ?>
<div class="featured-property-card">
<div class="f-property-image-info">
<img src="<?= esc_url($item['images'][0]) ?>" alt="<?= esc_attr($item['short_name']) ?>" class="featured-img">
<div class="location-wishlist">
<span><img src="https://investoffplan.com/wp-content/uploads/2025/09/Group-52.png" class="wishlist"></span>
<span class="location">
<img src="https://investoffplan.com/wp-content/uploads/2025/09/Vector17.png" alt="" class="l-img">
 
<!-- Code For location address/names-->
 
              <?php if (!empty($item['location']['district']) || !empty($item['location']['city']['name'])): ?>
<?php
                $district = $item['location']['district'] ?? '';
                $city     = $item['location']['city']['name'] ?? '';
               $location_str = $district;
                 if (!empty($city)) {
                   $location_str .= " ($city)";
                }
 
               echo esc_html($location_str);
              ?>
<?php endif; ?>
 
            </span>
</div>
<?php
if (!empty($item['milestones'])):
    $percentages = [];
    foreach ($item['milestones'] as $milestone) {
        $percentage = $milestone['paymentMilestonePercentage'] ?? null;
        if ($percentage !== null) {
            $percentages[] = $percentage;
        }
    }
 
    // Remove duplicate values
    $percentages = array_unique($percentages);
    ?>
<h6 class="ribbon">
<?= !empty($percentages) ? esc_html(implode('/', $percentages) . ' Payment Plan') : 'Coming Soon'; ?>
</h6>
<?php
else:
?>
<h6 class="ribbon">Coming Soon</h6>
<?php
endif;
?>
</div>
 
        <div class="f-property-info">
<div class="contact-developer">
<div class="contact-buttons">
<?php if (!empty($item['organization']['organizationPhoneNumber'])): ?>
<a href="https://wa.me/<?= preg_replace('/\D/', '', $item['organization']['organizationPhoneNumber']) ?>" target="_blank" class="btn-whatsapp">
<img src="https://investoffplan.com/wp-content/uploads/2025/09/whatsapp.png" alt="">WhatsApp</a>
<?php endif; ?>
<?php if (!empty($item['organization']['organizationPhoneNumber'])): ?>
<a href="tel:<?= esc_html($item['organization']['organizationPhoneNumber']) ?>" class="btn-call"><img src="https://investoffplan.com/wp-content/uploads/2025/09/phone.png"
                  alt="">Call</a>
<?php endif; ?>
</div>
 
            <?php if (!empty($item['organization']['organizationLogo'][0])): ?>
<div class="developer">
<img src="<?= esc_url($item['organization']['organizationLogo']) ?>" 
         alt="<?= esc_attr($item['organization']['organizationName']) ?>" >
</div>
 
<?php endif; ?>
</div>
 
            <div class="featured-list-description">
<?php if (!empty($item['type']['name'])): ?>
<p class="category"><?= esc_html($item['type']['name']) ?></p>
<?php endif; ?>
 
                <?php if (!empty($item['layoutDeliveryDate'])): ?>
<p class="property_year p-f-22 pt-serif"><em>Handover in 
<?php
            // Check if it's numeric (timestamp) or already string
            if (is_numeric($item['layoutDeliveryDate'])) {
                // Convert milliseconds to quarter/year
                $timestamp = (int)($item['layoutDeliveryDate'] / 1000);
                $month = (int)date('m', $timestamp);
                $year  = date('Y', $timestamp);
                $quarter = 'Q' . ceil($month / 3);
                echo esc_html($quarter . ' ' . $year);
            } else {
                // Already human-readable
                echo esc_html($item['layoutDeliveryDate']);
            }
        ?>
</em></p>
<?php endif; ?>
 
                <h4><a href="<?= esc_url($permalink) ?>"><?= esc_html($item['short_name']) ?></a></h4>
<div class="featured-card-description"><?= esc_html(wp_trim_words($item['description'], 20)) ?></div>
 
                <div class="price-view">
<h6 class="price">from <?= number_format($item['LayoutPriceMin']) ?> <?= esc_html($item['currency']['currencySymbol']) ?></h6>
<div class="view-button">
<a href="<?= esc_url($permalink) ?>" class="btn-view">View Details <img
                  src="https://investoffplan.com/wp-content/uploads/2025/09/w-small-arrow.png" alt=""></a>
</div>
</div>
</div>
</div>
</div>
<?php endforeach; ?>
</div>