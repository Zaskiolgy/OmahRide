// Import Leaflet.js
import 'https://unpkg.com/leaflet@1.7.1/dist/leaflet.js';
import 'https://unpkg.com/leaflet@1.7.1/dist/leaflet.css';

document.addEventListener('DOMContentLoaded', () => {
    const pickupInput = document.getElementById('pickup_location');
    const destinationInput = document.getElementById('destination_location');
    const priceInput = document.getElementById('price');
    const ratePerKm = 5000; // Rp 5.000 per km

    // Fungsi untuk menghitung jarak antara dua lokasi
    async function calculateDistance(pickup, destination) {
        // Implementasi sederhana:
        // Asumsi koordinat dummy untuk demo.
        // Dalam aplikasi nyata, Anda akan menggunakan API Geocoding
        // seperti OpenStreetMap Nominatim atau Google Maps Geocoding.
        const pickupCoords = { lat: -6.175110, lng: 106.865036 }; // Contoh: Monas
        const destCoords = { lat: -6.229728, lng: 106.689405 }; // Contoh: Jakarta Barat
        
        const R = 6371; // Radius Bumi dalam km
        const dLat = (destCoords.lat - pickupCoords.lat) * (Math.PI / 180);
        const dLon = (destCoords.lng - pickupCoords.lng) * (Math.PI / 180);
        const a = 
            Math.sin(dLat / 2) * Math.sin(dLat / 2) +
            Math.cos(pickupCoords.lat * (Math.PI / 180)) * Math.cos(destCoords.lat * (Math.PI / 180)) * Math.sin(dLon / 2) * Math.sin(dLon / 2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        const distance = R * c; // Jarak dalam km
        
        return distance;
    }

    // Event listener saat input berubah
    [pickupInput, destinationInput].forEach(input => {
        input.addEventListener('change', async () => {
            if (pickupInput.value && destinationInput.value) {
                const distance = await calculateDistance(pickupInput.value, destinationInput.value);
                const price = distance * ratePerKm;
                priceInput.value = price.toFixed(2);
            }
        });
    });
});