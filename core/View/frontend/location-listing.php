<div class="property-slider-wrapper" id="location-slider">
    <div class="property-slider location-slider">
        <?php foreach (($items ?? []) as $item): ?>
            <?php 
                $permalink = rtrim(($site_url ?? ''), '/') . '/off-plan/' . urlencode($item['project_id']); 
            ?>
            <div class="property-card">
                <div class="property-card-image" 
                     style="background-image: url('<?= esc_url($item['images'][0] ?? '') ?>');">

                    <a href="<?= esc_url($permalink) ?>" 
                       aria-label="View property <?= esc_attr($item['short_name']) ?>">
                        <img src="<?= esc_url($item['images'][0] ?? '') ?>" 
                             alt="<?= esc_attr($item['short_name']) ?>" 
                             style="display: none;">
                    </a>

                    <!-- Property Info -->
                    <div class="property-info">
                        <?php 
                            $locations = !empty($item['location']['district']) || !empty($item['location']['city']['name']) 
                                ? [$item['location']['district'] ?? '', $item['location']['city']['name'] ?? '']
                                : [];
                            $locations = array_filter($locations);
                        ?>

                        <?php if (!empty($locations)): ?>
                            <h3>
                                <img src="https://investoffplan.com/wp-content/uploads/2025/09/Vector18.png" alt="Location Icon">
                                <?= esc_html(implode(', ', $locations)) ?>
                            </h3>
                        <?php endif; ?>

                        <div class="property_year">
                            <em><?= esc_html(mb_substr($item['description'] ?? '', 0, 30)) ?>...</em>
                        </div>
                    </div>

                    <!-- Footer (future use) -->
                    <div class="property-footer locations"></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Slider Controls -->
    <div class="property-slider-controls">
        <div class="property-slider-dots"></div>
        <div class="property-slider-nav">
            <button class="prev">
                <img src="https://investoffplan.com/wp-content/uploads/2025/09/Back-Arrow.png" alt="Previous Property">
            </button>
            <button class="next">
                <img src="https://investoffplan.com/wp-content/uploads/2025/09/Next-Arrow1.png" alt="Next Property">
            </button>
        </div>
    </div>
</div>
