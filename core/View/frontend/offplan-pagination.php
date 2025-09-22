<?php
if ($last_page > 1) {
    echo '<div class="circle-pagination"><ul>';

    // Previous
    if ($current_page > 1) {
        echo '<li><a href="?page=' . ($current_page - 1) . '" data-page="' . ($current_page - 1) . '" class="arrow">&lsaquo;</a></li>';
    } else {
        echo '<li><span class="arrow">&lsaquo;</span></li>';
    }

    // Calculate range (always 3 numbers)
    $start = max(1, $current_page - 1);
    $end   = min($last_page, $start + 2);

    // Adjust start if we’re at the end
    if ($end - $start < 2) {
        $start = max(1, $end - 2);
    }

    for ($i = $start; $i <= $end; $i++) {
        if ($i == $current_page) {
            echo '<li><span class="current">' . $i . '</span></li>';
        } else {
            echo '<li><a href="?page=' . $i . '" data-page="' . $i . '">' . $i . '</a></li>';
        }
    }

    // Next
    if ($current_page < $last_page) {
        echo '<li><a href="?page=' . ($current_page + 1) . '" data-page="' . ($current_page + 1) . '" class="arrow">&rsaquo;</a></li>';
    } else {
        echo '<li><span class="arrow">&rsaquo;</span></li>';
    }

    echo '</ul></div>';
}
?>
