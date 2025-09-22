jQuery(document).ready(function($) {

    function loadListings(page = 1, org = '') {
        $.post(offplan_vars.ajaxurl, {
            action: 'filter_by_organization',
            page: page,
            org: org
        }, function(response) {
            if (response.success) {
                $('#location-grid-listings-container').html(response.data.html);
                $('#location-grid-pagination-container').html(response.data.pagination);

                // Highlight selected option
                $('#organizationSelect').val(org);
                $('#organizationSelect option').css('color', ''); // reset colors
                $('#organizationSelect option:selected').css('color', 'red');
            } else {
                $('#location-grid-listings-container').html('<p>No properties found</p>');
                $('#location-grid-pagination-container').html('');
            }
        }, 'json');
    }

    // Pagination click
    $(document).on('click', '#location-grid-pagination-container a.page-link', function(e) {
        e.preventDefault();
        let page = $(this).data('page');
        if (!page) return;
        const selectedOrg = $('#organizationSelect').val();
        loadListings(page, selectedOrg);
    });

    // Organization dropdown change
    $(document).on('change', '#organizationSelect', function() {
        const selectedOrg = $(this).val();
        loadListings(1, selectedOrg);
    });

    // Highlight initially selected option
    $('#organizationSelect option:selected').css('color', 'red');

});
