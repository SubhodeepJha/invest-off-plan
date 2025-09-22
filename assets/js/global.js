/* Off Plan Global Js */




jQuery(document).ready(function($) {
    $(document).on('click', '#offplan-pagination-container a', function(e) {
        e.preventDefault();

        let page = $(this).attr('href').match(/page=(\d+)/);
        page = page ? page[1] : 1;

        $.ajax({
            url: offplan_vars.ajaxurl,
            type: 'POST',
            data: {
                action: 'load_offplan_listings',
                page: page
            },
            beforeSend: function() {
                $('#offplan-listings-container').css('opacity', '0.5');
            },
            success: function(response) {
                if (response.success) {
                    $('#offplan-listings-container').html(response.data.html).css('opacity', '1');
                    $('#offplan-pagination-container').html(response.data.pagination);
                } else {
                    alert('Failed to load listings.');
                }
            }
        });
    });
});


























































































