jQuery(document).ready(function($) {
    // Load Leaflet
    if (typeof L === "undefined") {
        let leafletCss = $('<link>', {
            rel: 'stylesheet',
            href: 'https://unpkg.com/leaflet/dist/leaflet.css'
        }).appendTo('head');
        let leafletJs = $('<script>', {
            src: 'https://unpkg.com/leaflet/dist/leaflet.js',
            async: false
        }).appendTo('body');
    }

    let map = L.map('map-search-map').setView([25.276987, 55.296249], 11); // Default: Dubai
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    $("#map-search-form").on("submit", function(e) {
        e.preventDefault();
        let location = $("#map-search-input").val();

        $.ajax({
            url: offplan_vars.ajaxurl,
            type: "POST",
            data: {
                action: "load_offplan_map_search",
                location: location
            },
            success: function(res) {
                if (res.success) {
                    map.eachLayer(function(layer) {
                        if (layer instanceof L.Marker) {
                            map.removeLayer(layer);
                        }
                    });

                    if (res.data.items.length === 0) {
                        alert("No results found");
                        return;
                    }

                    res.data.items.forEach(function(item) {
                        if (item.lat && item.lng) {
                            L.marker([item.lat, item.lng])
                                .addTo(map)
                                .bindPopup("<b>" + item.title + "</b><br>" + item.location);
                        }
                    });
                }
            }
        });
    });
});
