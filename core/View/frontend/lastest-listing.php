<div class="property-slider-wrapper">
    <div class="property-slider">
        <?php foreach (($items ?? []) as $item): ?>
            <?php $permalink = rtrim(($site_url ?? ''), '/') . '/off-plan/' . urlencode($item['project_id']); ?>
            <div class="property-card">
                <div class="property-card-image" style="background-image: url('<?= esc_url($item['images'][0] ?? '') ?>');">
                    <a href="<?= esc_url($permalink) ?>" aria-label="View property <?= esc_attr($item['short_name']) ?>">
                        <img src="<?= esc_url($item['images'][0] ?? '') ?>" alt="<?= esc_attr($item['short_name']) ?>" style="display: none;">
                    </a>

                    <!-- Location -->
                    <?php 
                    $locations = !empty($item['location']['district']) || !empty($item['location']['city']['name']) 
                        ? [$item['location']['district'] ?? '', $item['location']['city']['name'] ?? '']
                        : [];
                    $locations = array_filter($locations);
                    ?>
                    <?php if (!empty($locations)): ?>
                        <div class="property-location">
                            <span>
                                <img src="https://investoffplan.com/wp-content/uploads/2025/09/Vector17.png" alt="Location Icon">
                                <?= esc_html(implode(', ', $locations)) ?>
                            </span>
                        </div>
                    <?php endif; ?>

                    <!-- Developer Logo -->
                    <?php if (!empty($item['organization']['organizationLogo'])): ?>
                        <div class="property-developer">
                            <img src="<?= esc_url($item['organization']['organizationLogo']) ?>" 
                                 alt="<?= esc_attr($item['organization']['organizationName']) ?>" 
                                 class="property-logo">
                        </div>
                    <?php endif; ?>

                    <!-- Property Info -->
                    <div class="property-info">
                        <h3><a href="<?= esc_url($permalink) ?>"><?= esc_html($item['short_name']) ?></a></h3>
                        <?php if (!empty($item['type']['name'])): ?>
                            <p class="type"><?= esc_html($item['type']['name']) ?></p>
                        <?php endif; ?>
                    </div>

                    <!-- Property Footer -->
                    <div class="property-footer">
                        <?php if (!empty($item['layoutDeliveryDate'])): ?>
                            <p class="property_year"><em>Handover in 
                                <?php
                                if (is_numeric($item['layoutDeliveryDate']) && $item['layoutDeliveryDate'] > 0) {
                                    $timestamp = (int)($item['layoutDeliveryDate'] / 1000);
                                    $month = (int)date('m', $timestamp);
                                    $year = date('Y', $timestamp);
                                    $quarter = 'Q' . ceil($month / 3);
                                    echo esc_html($quarter . ' ' . $year);
                                } else {
                                    echo esc_html($item['layoutDeliveryDate']);
                                }
                                ?>
                            </em></p>
                        <?php endif; ?>

                        <?php if (!empty($item['milestones'])): ?>
                            <?php $milestone = reset($item['milestones']); ?>
                            <p class="property_payment">
                                <?= esc_html($milestone['paymentMilestonePercentage']) ?>% <?= esc_html($milestone['paymentMilestoneName']) ?>
                            </p>
                        <?php endif; ?>

                        <?php if (!empty($item['LayoutPriceMin'])): ?>
                            <p class="property_price">
                                from <?= number_format($item['LayoutPriceMin']) ?> <?= esc_html($item['currency']['currencySymbol'] ?? 'AED') ?>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="property-slider-controls">
        <div class="property-slider-dots"></div>
        <div class="property-slider-nav">
            <button class="prev"><img src="https://investoffplan.com/wp-content/uploads/2025/09/Back-Arrow.png" alt="Previous Property"></button>
            <button class="next"><img src="https://investoffplan.com/wp-content/uploads/2025/09/Next-Arrow1.png" alt="Next Property"></button>
        </div>
    </div>
</div>
