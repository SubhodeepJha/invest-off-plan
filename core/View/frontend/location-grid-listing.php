<div id="location-slider">



     <div class="filter">
    <select id="organizationSelect" name="organizationSelect">
        <option value="">All Organizations</option>
        <?php 
        $orgs_added = [];
        $list_for_dropdown = $all_items ?? $items ?? [];

        foreach ($list_for_dropdown as $item):
            $orgName = $item['organization']['organizationName'] ?? '';
            if ($orgName && !in_array($orgName, $orgs_added)):
                $orgs_added[] = $orgName;
        ?>
            <option value="<?= esc_attr($orgName) ?>" <?= ($org ?? '') === $orgName ? 'selected' : '' ?>>
                <?= esc_html($orgName) ?>
            </option>
        <?php endif; endforeach; ?>
    </select>
</div>


    <div class="location-slider location-info">

        <!-- Property Cards -->
        <?php foreach (($items ?? []) as $item): ?>
            <?php $permalink = rtrim(($site_url ?? ''), '/') . '/location/' . urlencode($item['project_id']); ?>
            <div class="property-card" data-org="<?= esc_attr($item['organization']['organizationName'] ?? '') ?>">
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
                        <div class="more-info">
                            <?php 
                                $locations = !empty($item['location']['district']) || !empty($item['location']['city']['name']) 
                                    ? [$item['location']['district'] ?? '', $item['location']['city']['name'] ?? '']
                                    : [];
                                $locations = array_filter($locations);
                            ?>
                            <?php if (!empty($locations)): ?>
                                <h3><?= esc_html(implode(', ', $locations)) ?></h3>
                            <?php endif; ?>
                            <div class="property_year">
                                <em><?= esc_html(mb_substr($item['description'] ?? '', 0, 30)) ?>...</em>
                            </div>
                        </div>
                        <div class="view-button">
                            <a href="<?= esc_url($permalink) ?>" class="btn-view">
                                View Details <img src="https://investoffplan.com/wp-content/uploads/2025/09/s-arrow.png" alt="">
                            </a>
                        </div>
                    </div>

                    <div class="property-footer locations"></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
