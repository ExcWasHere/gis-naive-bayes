(function () {
    var mapElement = document.getElementById("map");
    if (!mapElement) {
        return;
    }

    var KALIMANTAN_BOUNDS = L.latLngBounds([[-4.5, 108.3], [4.5, 119.5]]);

    var map = L.map("map", {
        maxBounds: KALIMANTAN_BOUNDS,
        maxBoundsViscosity: 1.0,
        minZoom: 5,
    }).setView([-0.5, 114], 6);

    L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
        maxZoom: 19,
        attribution:
            '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>',
    }).addTo(map);

    var popup = L.popup();

    function onMapClick(e) {
        popup
            .setLatLng(e.latlng)
            .setContent("You clicked the map at " + e.latlng.toString())
            .openOn(map);
    }

    map.on("click", onMapClick);

    var url = window.mapDataUrl || "/getMap";

    $.ajax({
        url: url,
        method: "GET",
        success: function (response) {
            // Hapus marker yang telah ditambahkan sebelumnya
            map.eachLayer(function (layer) {
                if (layer instanceof L.Marker) {
                    map.removeLayer(layer);
                }
            });

            // Iterasi melalui setiap data marker
            response.forEach(function (markerData) {
                // Ambil latitude dan longitude dari data marker
                var latitude = markerData.latitude;
                var longitude = markerData.longitude;

                if (!KALIMANTAN_BOUNDS.contains([latitude, longitude])) {
                    return;
                }

                // Buat marker pada peta
                var marker = L.marker([latitude, longitude]).addTo(map);

                let colors;

                if (markerData.aqi > 0 && markerData.aqi <= 50) {
                    colors = "green";
                } else if (markerData.aqi > 50 && markerData.aqi <= 100) {
                    colors = "#ffde33";
                } else if (markerData.aqi > 100 && markerData.aqi <= 150) {
                    colors = "#ff9933";
                } else if (markerData.aqi > 150 && markerData.aqi <= 200) {
                    colors = "#cc0033";
                } else if (markerData.aqi > 200 && markerData.aqi <= 300) {
                    colors = "#660099";
                } else if (markerData.aqi > 300 && markerData.aqi <= 500) {
                    colors = "#7e0023";
                }
                var circle = L.circle([latitude, longitude], {
                    color: colors,
                    fillColor: colors,
                    fillOpacity: 0.5,
                    radius: 800,
                }).addTo(map);

                // Buat popup content untuk marker
                var popupContent = markerData.popupContent;

                // Bind popup content ke marker
                marker.bindPopup(popupContent);
            });
        },
        error: function (xhr, status, error) {
            console.error("Terjadi kesalahan saat mengambil data marker:", error);
        },
    });
})();
