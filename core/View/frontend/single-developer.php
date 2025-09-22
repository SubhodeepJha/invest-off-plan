<?php
/**
 * Single Developer template
 * Expects mapped project in get_query_var('developer_project')
 */

get_header();

$project = get_query_var('developer_project'); // <-- fetch the mapped project

if (!$project) {
    echo '<p>Developer not found.</p>';
    get_footer();
    exit;
}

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

function get_first_sentence($text) {
    $text = trim(strip_tags($text)); // remove HTML tags
    if (preg_match('/^(.*?[.?!])\s/', $text, $matches)) {
        return $matches[1]; // first sentence with punctuation
    }
    return $text; // fallback if no punctuation
}


$title = $project['organization']['name'] ?? 'Unnamed Developer';
$full_description = $project['organization']['description'] ??  'Description Required';
$description = $project['organization']['description'] ??  'Description Required';
$logo_image = $project['organization']['logo'] ?? null;
$logo_name  = $project['organization']['name'] ?? 'No Name Exists';




$clean_title = preg_replace('/\bProperties\b/i', '', $title);
$clean_title = trim($clean_title);
$first_sentence = get_first_sentence($description);


?>


<section id="search-banner">
    <h1 class="wp-block-heading has-text-align-center has-ast-global-color-4-color has-text-color has-link-color" style="margin-bottom:5px">
        <?= esc_html($clean_title) ?>
        <em><span style="font-family: 'PT Serif',serif;font-weight: 400;">Properties</span></em><span style="color: var(--ast-global-color-0);" class="stk-highlight">.</span>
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
                                    <small style="display:block; font-size:12px; color:#666;" class="pt-serif">Established</small>
                                    <strong style="font-size:28px;"><?php echo esc_html($established); ?>2002</strong>
                                </div>

                                <div class="info-box">
                                    <small style="display:block; font-size:12px; color:#666;"class="pt-serif" >Total Projects</small>
                                    <strong style="font-size:28px;"><?php echo esc_html($total_projects); ?>152+</strong>
                                </div>

                                <div class="info-box">
                                    <small style="display:block; font-size:12px; color:#666;" class="pt-serif">Communities</small>
                                    <strong style="font-size:28px;"><?php echo esc_html($communities); ?>20+</strong>
                                </div>

                                <div class="info-box">
                                    <small style="display:block; font-size:12px; color:#666; position: relative;z-index: 99;" class="pt-serif">Developer</small>
                                    <?php if (!empty($logo_image)) : ?>
                                       <img src="<?= esc_url($logo_image) ?>" alt="<?= esc_attr($logo_name) ?>" style="max-height:30px; margin-top:5px;">
                                    <?php else: ?>
                                       <span style="font-size:14px; color:#999;">No Logo Available</span>
                                    <?php endif; ?>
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
// Replace 718 with your page/post ID
$section_post = get_post(864);
if ($section_post) {
    echo apply_filters('the_content', $section_post->post_content);
}
?>

<?php get_footer(); ?>
