<?php
/**
 * Single Location template
 * Expects mapped project in get_query_var('location_project')
 */

get_header();

$project = get_query_var('location_project'); // <-- fetch the mapped project

if (!$project) {
    echo '<p>Location not found.</p>';
    get_footer();
    exit;
}

/**
 * Helper functions
 */
function trim_text($text, $limit = 70) {
    $text = trim(strip_tags($text));
    if (mb_strlen($text) <= $limit) return $text;

    $trimmed = mb_substr($text, 0, $limit);
    $lastSpace = mb_strrpos($trimmed, ' ');
    if ($lastSpace !== false) $trimmed = mb_substr($trimmed, 0, $lastSpace);

    return $trimmed;
}

function get_first_sentence($text) {
    $text = trim(strip_tags($text));
    if (preg_match('/^(.*?[.?!])\s/', $text, $matches)) {
        return $matches[1];
    }
    return $text;
}

/**
 * Location variables
 */
$title = $project['location']['district'] ?? 'Unnamed Location';
$full_description = $project['location']['description'] ?? 'Description Required';
$description = $project['location']['description'] ?? 'Description Required';
$featured_image = $project['location']['image'] ?? null;



$clean_title = preg_replace('/\bProperties\b/i', '', $title);
$clean_title = trim($clean_title);
$first_sentence = get_first_sentence($description);

?>

<section id="search-banner" style="background-image: url('<?= esc_url($featured_image) ?>');" >
    <h1 class="wp-block-heading has-text-align-center has-ast-global-color-4-color has-text-color has-link-color" style="margin-bottom:5px">
        <em><span style="font-family: 'PT Serif',serif;font-weight: 400;"><?= esc_html($clean_title) ?></span></em><span style="color: var(--ast-global-color-0);" class="stk-highlight">.</span>

    </h1>

    <p class="properties-location-name"><?= esc_html($first_sentence) ?></p>
</section>

<div id="primary" <?php astra_primary_class(); ?>>
    <div class="ast-container">
        <section class="search-page sec-width">
            <div class="property-brand-wrapper" id="search-page-form">
                <div class="filter-controls-brand">
                    <div class="developer-info-wrapper" style="background:#fff; border-radius:12px; overflow:hidden;">
                        <div class="developer-info-grid" style="display:grid; grid-template-columns:repeat(4,1fr); text-align:center; padding:20px 0;">

                            <div class="info-box">
                                <small style="display:block; font-size:12px; color:#666;" class="pt-serif">ROI Estimate</small>
                                <strong style="font-size:28px;"><?= esc_html($project['location']['total_properties'] ?? '0') ?>%</strong>
                            </div>

                            <div class="info-box">
                                <small style="display:block; font-size:12px; color:#666;" class="pt-serif">Median Price</small>
                                <strong style="font-size:28px;">AED <?= esc_html($project['location']['communities'] ?? '0') ?></strong>
                            </div>

                            <div class="info-box">
                                <small style="display:block; font-size:12px; color:#666;" class="pt-serif">Average Price Per Sqft</small>
                                 <strong style="font-size:28px;">AED <?= esc_html($project['location']['communities'] ?? '0') ?></strong>
                            </div>

                            <div class="info-box">
                                <small style="display:block; font-size:12px; color:#666;" class="pt-serif">Number of Projects</small>
                                <strong style="font-size:28px;"><?= esc_html($project['location']['total_properties'] ?? '0') ?></strong>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <section class="cat-desc">
                <?php if (!empty($full_description)) : ?>
                    <p class="properties-location-name p-f-22"><?php echo wp_kses_post($full_description); ?></p>
                <?php endif; ?>
            </section>

        </section>
    </div>
</div><!-- #primary -->

<?php
// Optional content from another page/post
$section_post = get_post(864);
if ($section_post) {
    echo apply_filters('the_content', $section_post->post_content);
}
?>

<?php get_footer(); ?>
