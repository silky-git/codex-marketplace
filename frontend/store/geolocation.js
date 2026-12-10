export const state = () => ({
    latitude: null,
    longitude: null,
    loading: false,
    error: null,
    lastUpdated: null
});

export const mutations = {
    SET_COORDINATES(state, { latitude, longitude }) {
        state.latitude = latitude;
        state.longitude = longitude;
        state.lastUpdated = new Date();
        state.error = null;
    },
    SET_LOADING(state, value) {
        state.loading = value;
    },
    SET_ERROR(state, error) {
        state.error = error;
    }
};

export const actions = {
    async fetchUserLocation({ commit }) {
        commit('SET_LOADING', true);
        
        if (!navigator.geolocation) {
            commit('SET_ERROR', 'Geolocation is not supported by this browser');
            commit('SET_LOADING', false);
            return;
        }

        return new Promise((resolve) => {
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    const { latitude, longitude } = position.coords;
                    commit('SET_COORDINATES', { latitude, longitude });
                    commit('SET_LOADING', false);
                    resolve({ latitude, longitude });
                        console.log("accuracy(m)", position.coords.accuracy)

                },
                (error) => {
                    commit('SET_ERROR', error.message);
                    commit('SET_LOADING', false);
                    resolve(null);
                },
                {
                    enableHighAccuracy: true,
                    timeout: 20000,
                    maximumAge: 0 
                }
            );
        });
    }
};

export const getters = {
    hasCoordinates: (state) => state.latitude !== null && state.longitude !== null,
    coordinates: (state) => ({
        latitude: state.latitude,
        longitude: state.longitude
    })
};
