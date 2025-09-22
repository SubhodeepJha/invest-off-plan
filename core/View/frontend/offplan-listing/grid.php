<?php
if (!defined('ABSPATH')) exit;

if (empty($items)) {
    echo '<p>No properties found.</p>';
    return;
}
?>

<div class="featured-grid">
       <?php foreach (($items ?? []) as $item): ?>
        <?php $permalink = rtrim(($site_url ?? ''), '/') . '/off-plan/' . urlencode($item['project_id']); ?>
        <div class="featured-property-card">
       <!-- Code for images -->
			<div class="p-image">
				
         <?php if (!empty($item['images'][0])): ?>
                <a href="<?= esc_url($permalink) ?>">
                    <img src="<?= esc_url($item['images'][0]) ?>" alt="<?= esc_attr($item['short_name']) ?>" class="featured-img">
                </a>
            <?php endif; ?>
			</div>

        <div class="location-developer">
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
          <?php if (!empty($item['organization']['organizationLogo'][0])): ?>
    <div class="developer">
    <img src="<?= esc_url($item['organization']['organizationLogo']) ?>" 
         alt="<?= esc_attr($item['organization']['organizationName']) ?>" >
</div>

<?php endif; ?>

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





        <div class="featured-content">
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


           <h5><a href="<?= esc_url($permalink) ?>"><?= esc_html($item['short_name']) ?></a></h5>
          <div class="featured-card-info">
            <div class="featured-card-description"><em> <?= esc_html(mb_substr($item['description'] ?? '', 0, 120)) ?>...</em></div>
            <div class="price-category">
              <h6 class="price">
   from <?= number_format($item['LayoutPriceMin']) ?> <?= esc_html($item['currency']['currencySymbol']) ?>

</h6>

              <p class="category"><?= esc_html($item['type']['name']) ?></p>
            </div>
 
          </div>
          <div class="featured-card-buttons">
            <div class="contact-buttons">
              <a href="https://wa.me/<?= preg_replace('/\D/', '', $item['organization']['organizationPhoneNumber']) ?>" target="_blank" class="btn-whatsapp">
    <img src="https://investoffplan.com/wp-content/uploads/2025/09/whatsapp.png" alt="">WhatsApp</a>
              <a href="tel:<?= esc_html($item['organization']['organizationPhoneNumber']) ?>" class="btn-call"><img src="https://investoffplan.com/wp-content/uploads/2025/09/phone.png"
                  alt="">Call</a>
              <a href="mailto:<?= esc_html($item['organization']['organizationEmail']) ?>" class="btn-enquire"><img src="https://investoffplan.com/wp-content/uploads/2025/09/sms.png"
                  alt="">Enquire</a>
            </div>
            <div class="view-button">
              <a href="<?= esc_url($permalink) ?>" class="btn-view">View Details <img
                  src="https://investoffplan.com/wp-content/uploads/2025/09/s-arrow.png" alt=""></a>
            </div>
          </div>
        </div>
 
        </div>
         <?php endforeach; ?>
</div>
