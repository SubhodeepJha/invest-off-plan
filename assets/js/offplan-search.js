// jQuery(document).ready(function($) {
//     let currentView = new URLSearchParams(window.location.search).get('view') || 'list';

//     function loadOffplanResults(page = 1) {
//         const data = {
//             action: 'load_offplan_search',
//             page: page,
//             property_type: $('#property_type').val(),
//             property_price: $('#property_price').val(),
//             beds: $('#beds').val(),
//             property_logos: $('#property_logos').val(),
//             property_category: $('#property_category').val(),
//             sort_by: $('#sort_by').val(),
//             view: currentView
//         };

//         $('#property-listing-results-brand').html(
//             '<div class="loading-spinner"><img src="https://arloproperties.ae/wp-content/uploads/2025/08/spinner.gif" alt="Loading..." /></div>'
//         );

//         $.post(offplan_vars.ajaxurl, data, function(response) {
//             if (response.success) {
//                 $('#property-listing-results-brand').html(response.data.html);
//                 $('#offplan-search-pagination').html(response.data.pagination);

//                 const query = $.param(data);
//                 history.replaceState(null, null, query ? '?' + query : window.location.pathname);
//             } else {
//                 $('#property-listing-results-brand').html('<p>Error loading results</p>');
//             }
//         });
//     }

//     // Tab switching
//     $(document).on('click', '.view-tab', function() {
//         $('.view-tab').removeClass('active');
//         $(this).addClass('active');

//         currentView = $(this).data('view');
//         loadOffplanResults();
//     });

//     // Filter change reload
//     $('#property_type, #property_price, #beds, #property_logos, #property_category, #sort_by').on('change', function() {
//         loadOffplanResults();
//     });

//     // Pagination click
//     $(document).on('click', '.ajax-pagination a', function(e) {
//         e.preventDefault();
//         const page = $(this).data('page');
//         if (page) loadOffplanResults(page);
//     });

//     // On load
//     $('.view-tab').removeClass('active');
//     $(`.view-tab[data-view="${currentView}"]`).addClass('active');
// });
