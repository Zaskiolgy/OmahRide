function initMap() {
    const map = L.map('map').setView([-6.2088, 106.8456], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    let pickupMarker = null;
    let destinationMarker = null;

    map.on('click', function(e) {
        if (!pickupMarker) {
            pickupMarker = L.marker(e.latlng, { draggable: true }).addTo(map);
            updateLocationInput(e.latlng, 'pickup_location');
            pickupMarker.on('dragend', function(event) {
                updateLocationInput(event.target.getLatLng(), 'pickup_location');
            });
        } else if (!destinationMarker) {
            destinationMarker = L.marker(e.latlng, { draggable: true }).addTo(map);
            updateLocationInput(e.latlng, 'destination_location');
            destinationMarker.on('dragend', function(event) {
                updateLocationInput(event.target.getLatLng(), 'destination_location');
            });
        }
    });
}

function updateLocationInput(latlng, inputId) {
    // Menggunakan Nominatim untuk geocoding
    const geocodingUrl = `https://nominatim.openstreetmap.org/reverse?format=json&lat=${latlng.lat}&lon=${latlng.lng}&zoom=18&addressdetails=1`;

    fetch(geocodingUrl)
        .then(response => response.json())
        .then(data => {
            const address = data.display_name || 'Alamat tidak ditemukan';
            document.getElementById(inputId).value = address;
        })
        .catch(error => {
            console.error('Error fetching geocoding data:', error);
            document.getElementById(inputId).value = `${latlng.lat}, ${latlng.lng}`;
        });
}

// Panggil fungsi initMap saat halaman dimuat
document.addEventListener('DOMContentLoaded', initMap);