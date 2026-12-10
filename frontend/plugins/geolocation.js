export default function ({ store, app }) {
    if (process.client) {
        // Fetch user location immediately on app load - public data, no auth required
        store.dispatch('geolocation/fetchUserLocation').then(coords => {
            if (coords) {
                console.log('User location obtained (public):', { latitude: coords.latitude, longitude: coords.longitude });
                // Location is now stored in Vuex store and sent with all API requests
                // Available publicly for both authenticated and unauthenticated users
            }
        }).catch(error => {
            console.log('Geolocation not available:', error);
            // Location not available, requests will continue without coordinates
        });
    }
}
