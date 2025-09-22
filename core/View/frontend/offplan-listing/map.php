<?php
if (!defined('ABSPATH')) exit;
 
if (empty($items)) {
    echo '<p>No properties found.</p>';
    return;
}
?>
 


<!-- Map container -->
<div id="property-map" style="width:100%; height:600px; border-radius:12px; overflow:hidden;"></div>
 
<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css" />
<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>
 
<style>
/* Custom popup style */
.leaflet-popup-content-wrapper {
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.2);
    border: none;
}
.map-card {
}
.map-card img {
    width: 100%;
    height: 140px;
    object-fit: cover;
    border-radius: 12px;
    margin-bottom: 8px;
}
.map-card h4 {
    margin: 0;
    font-size: 16px;
    font-weight: bold;
}
.map-card .price {
    color: #e63946;
    font-weight: bold;
    margin: 4px 0;
}
.map-card .handover {
    font-size: 13px;
    color: #555;
}
.map-card .actions {
    display: flex;
    gap: 6px;
    margin-top: 8px;
}
.map-card .actions a {
    flex: 1;
    text-align: center;
    padding: 6px 8px;
    font-size: 12px;
    border-radius: 6px;
    text-decoration: none;
    color: #fff;
}
.map-card .btn-whatsapp { background: #25d366; }
.map-card .btn-call { background: #007bff; }
.map-card .btn-enquire { background: #ff6b6b; }
</style>
 
<script>
// ✅ Function to (re)initialize Leaflet map
function initPropertyMap() {
    var mapContainer = document.getElementById('property-map');
    if (!mapContainer) return;
 
    // Reset map if already initialized
    if (mapContainer._leaflet_id) {
        mapContainer._leaflet_id = null;
    }
 
    var map = L.map('property-map').setView([25.276987, 55.296249], 11);
 
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);
 
	// ✅ Grey scale tiles instead of default OSM
    L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OSM</a> contributors &copy; <a href="https://carto.com/">CARTO</a>',
        subdomains: 'abcd',
        maxZoom: 20
    }).addTo(map);
 
    // ✅ Custom pin icon
    var customIcon = L.icon({
        iconUrl: "https://investoffplan.com/wp-content/uploads/2025/09/Vector19.png",   
        iconAnchor: [20, 40],   // bottom center
        popupAnchor: [0, -40]   // popup above pin
    });
    var bounds = [];
 
    <?php foreach ($items as $item): 
        $lat = $item['location']['lat'] ?? null;
        $lng = $item['location']['lng'] ?? null;
        if (!empty($lat) && !empty($lng)): 
            $image = !empty($item['images'][0]['url']) ? $item['images'][0]['url'] : 'https://via.placeholder.com/300x200';
            $title = $item['short_name'] ?: $item['long_name'];
            $price = $item['LayoutPriceMin'] ? 'From ' . number_format($item['LayoutPriceMin']) . ' AED' : '';
            $handover = !empty($item['layoutDeliveryDate']) ? 'Handover in ' . esc_html($item['layoutDeliveryDate']) : '';
            $whatsapp = $item['organization']['organizationPhoneNumber'] ?? '';
            $phone = $item['organization']['organizationPhoneNumber'] ?? '';
            $enquire = $item['organization']['organizationEmail'] ?? '';
    ?>
        var marker = L.marker([<?= esc_js($lat) ?>, <?= esc_js($lng) ?>], { icon: customIcon }).addTo(map);marker
        var popupContent = `
<div class="featured-property-card popup-card">
<div class="map-ribbon">
<div class="map-image">
<img src="<?= esc_url($item['images'][0]) ?>" alt="<?= esc_attr($item['short_name']) ?>">
</div>
<?php
            if (!empty($item['milestones'])) {
                $percentages = [];
                foreach ($item['milestones'] as $milestone) {
                    $percentage = $milestone['paymentMilestonePercentage'] ?? null;
                    if ($percentage !== null) {
                        $percentages[] = $percentage;
                    }
                }
                $percentages = array_unique($percentages);
                echo '<h6 class="ribbon">' . (!empty($percentages) ? esc_html(implode("/", $percentages) . " ") : "Coming Soon") . '</h6>';
            } else {
                echo '<h6 class="ribbon">Coming Soon</h6>';
            }
            ?>
<span class="map-wishlist"><img src="https://investoffplan.com/wp-content/uploads/2025/09/Group-52.png" class="wishlist"></span>
</div>
 
        
 
        <div class="f-property-info">
<div class="contact-developer">
<?php if (!empty($item['organization']['organizationLogo'])): ?>
<div class="developer">
<img src="<?= esc_url($item['organization']['organizationLogo']) ?>" 
                             alt="<?= esc_attr($item['organization']['organizationName']) ?>">
</div>
<?php endif; ?>
 
                 <?php if (!empty($item['type']['name'])): ?>
<p class="category"><?= esc_html($item['type']['name']) ?></p>
<?php endif; ?>
</div>

 
 
            <div class="featured-list-description">

 
                <?php if (!empty($item['layoutDeliveryDate'])): ?>
<p class="property_year"><em>
                        Handover in 
<?php
                        if (is_numeric($item['layoutDeliveryDate'])) {
                            $timestamp = (int)($item['layoutDeliveryDate'] / 1000);
                            $month = (int)date('m', $timestamp);
                            $year  = date('Y', $timestamp);
                            $quarter = 'Q' . ceil($month / 3);
                            echo esc_html($quarter . ' ' . $year);
                        } else {
                            echo esc_html($item['layoutDeliveryDate']);
                        }
                        ?>
</em></p>
<?php endif; ?>
 
                <h4>
<a href="<?= esc_url(site_url('/off-plan/' . urlencode($item['project_id']))) ?>">
<?= esc_html($item['short_name']) ?>
</a>
</h4>

 
                
<?php if (!empty($item['LayoutPriceMin'])): ?>
<p class="price"> from <?= number_format($item['LayoutPriceMin']) ?> <?= esc_html($item['currency']['currencySymbol']) ?></p>
<?php endif; ?>
 
 
 
                    <div class="contact-buttons">
<?php if (!empty($item['organization']['organizationPhoneNumber'])): ?>
<a href="https://wa.me/<?= preg_replace('/\D/', '', $item['organization']['organizationPhoneNumber']) ?>" 
                           target="_blank" class="btn-whatsapp">
<img src="https://investoffplan.com/wp-content/uploads/2025/09/whatsapp.png" alt=""> WhatsApp
</a>
<a href="tel:<?= esc_attr($item['organization']['organizationPhoneNumber']) ?>" 
                           class="btn-call">
<img src="https://investoffplan.com/wp-content/uploads/2025/09/phone.png" alt=""> Call
</a>
<a href="mailto:<?= esc_html($item['organization']['organizationEmail']) ?>" class="btn-enquire"><img src="https://investoffplan.com/wp-content/uploads/2025/09/sms.png"
                  alt="">Enquire</a>
<?php endif; ?>
</div>
</div>
</div>
</div>
`;
 
        marker.bindPopup(popupContent);
 
        marker.on('mouseover', function () {
    this.openPopup();
});
 
// don’t auto-close on marker mouseout
// instead, close when clicking elsewhere
map.on('click', function () {
    map.closePopup();
});
 
 
        bounds.push([<?= esc_js($lat) ?>, <?= esc_js($lng) ?>]);
<?php endif; endforeach; ?>
 
    if (bounds.length > 0) {
        map.fitBounds(bounds, { padding: [50, 50] });
    }
 
    // Force redraw if map was hidden before
    setTimeout(function() {
        map.invalidateSize();
    }, 200);
}
 
// ✅ Run once when map.php loads initially
document.addEventListener("DOMContentLoaded", function () {
    initPropertyMap();
});
</script>