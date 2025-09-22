<!-- This is location-grid-pagination -->


<?php if ($last_page > 1): ?>
    <div class="circle-pagination">
        <!-- Prev -->
        <?php if ($current_page > 1): ?>
            <a href="#"
               class="page-link prev"
               data-page="<?php echo $current_page - 1; ?>">&lsaquo;</a>
        <?php else: ?>
            <span class="page-link disabled">&lsaquo;</span>
        <?php endif; ?>

        <!-- Page numbers (max 3 at a time) -->
        <?php
        $start = max(1, $current_page - 1);
        $end   = min($last_page, $start + 2);

        // adjust start if near end
        if ($end - $start < 2) {
            $start = max(1, $end - 2);
        }

        for ($i = $start; $i <= $end; $i++): ?>
            <a href="#"
               class="page-link number <?php echo $i == $current_page ? 'active' : ''; ?>"
               data-page="<?php echo $i; ?>">
                <?php echo $i; ?>
            </a>
        <?php endfor; ?>

        <!-- Next -->
        <?php if ($current_page < $last_page): ?>
            <a href="#"
               class="page-link next"
               data-page="<?php echo $current_page + 1; ?>">&rsaquo;</a>
        <?php else: ?>
            <span class="page-link disabled">&rsaquo;</span>
        <?php endif; ?>
    </div>
<?php endif; ?>
