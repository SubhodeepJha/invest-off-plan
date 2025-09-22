<?php
/**
 * All Developers view
 * Expects $items (array) and $site_url passed by controller
 */

$items = $items ?? [];

/**
 * Helper to safely trim text without cutting words.
 *
 * @param string $text
 * @param int    $limit
 * @return string
 */
if (!function_exists('trim_text')) {
    function trim_text($text, $limit = 70) {
        $text = trim(strip_tags($text)); // remove <p> or any HTML tags
        if (mb_strlen($text) <= $limit) {
            return $text;
        }
        $trimmed = mb_substr($text, 0, $limit);
        $lastSpace = mb_strrpos($trimmed, ' ');
        if ($lastSpace !== false) {
            $trimmed = mb_substr($trimmed, 0, $lastSpace);
        }
        return $trimmed;
    }
}
?>


<div class="developers-grid">
    <?php if (empty($items)): ?>
        <p>No developers found.</p>
    <?php else: ?>
        <div class="container">
            <div class="grid">
                <?php foreach ($items as $dev): ?>
                    
                   <?php 

    $developer_id = $dev['numeric_id'] ?? $dev['project_id'] ?? null;
    if ($developer_id) {
        $permalink = rtrim(($site_url ?? ''), '/') . '/developer/' . urlencode($developer_id);
    } else {
        $permalink = '#';
    }
    ?>
                    
                    <a href="<?= esc_url($permalink) ?>">
                        <div class="card">
                            <?php if (!empty($dev['organization']['organizationLogo'])): ?>
                                <div class="developer">
                                    <img src="<?= esc_url($dev['organization']['organizationLogo']) ?>" 
                                         alt="<?= esc_attr($dev['organization']['organizationName'] ?? '') ?>">
                                </div>
                            <?php else: ?>
                                <h2><?= esc_html($dev['organization']['organizationName'] ?? 'Unnamed Developer') ?></h2>
                            <?php endif; ?>

                            <?php 
                            $desc = trim_text($dev['organization']['organizationDescription'] ?? '', 70);
                            if (!empty($desc)): ?>
                                <div class="developer-description">
                                    <?= esc_html($desc) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>
