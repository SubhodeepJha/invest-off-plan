<?php
if ($last_page > 1) {
    echo '<div class="circle-pagination">';

    // Previous button
    if ($current_page > 1) {
        echo '<a href="#" class="page-link prev" data-cursor="' . ($current_page - 1) . '">&lsaquo;</a>';
    } else {
        echo '<span class="page-link prev disabled">&lsaquo;</span>';
    }

    // Calculate window (strict 3 numbers)
    $start = max(1, $current_page - 1);
    $end   = min($last_page, $start + 2);

    // Adjust window if near the end
    if ($end - $start < 2) {
        $start = max(1, $end - 2);
    }

    for ($i = $start; $i <= $end; $i++) {
        $active = ($i == $current_page) ? ' active' : '';
        echo '<a href="#" class="page-link number' . $active . '" data-cursor="' . $i . '">' . $i . '</a>';
    }

    // Next button
    if ($current_page < $last_page) {
        echo '<a href="#" class="page-link next" data-cursor="' . ($current_page + 1) . '">&rsaquo;</a>';
    } else {
        echo '<span class="page-link next disabled">&rsaquo;</span>';
    }

    echo '</div>';
}
?>
