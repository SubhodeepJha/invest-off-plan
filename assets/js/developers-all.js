/* All Developers Pagination JS */

jQuery(document).ready(function($) {
    $(document).on('click', '#developers-pagination-container a', function(e) {
        e.preventDefault();

        // Get cursor from link
        let cursor = $(this).data('cursor'); // Make sure your pagination links have data-cursor
        cursor = cursor ? cursor : 1;

        $.ajax({
            url: offplan_vars.ajaxurl,
            type: 'POST',
            data: {
                action: 'load_all_developer',
                cursor: cursor
            },
            beforeSend: function() {
                $('#all-developers-container').css('opacity', '0.5');
            },
            success: function(response) {
                if (response.success) {
                    $('#all-developers-container').html(response.data.html).css('opacity', '1');
                    $('#developers-pagination-container').html(response.data.pagination);
                } else {
                    alert('Failed to load developers.');
                }
            }
        });
    });
});
