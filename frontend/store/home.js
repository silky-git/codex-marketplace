import Repository, {
    baseUrl,
    publicApiUrl
} from '~/repositories/repository.js';
const state = function() {
    return {
        newProducts: [],
        topProducts: [],
        popular_categories: [],
        vendors: [],
        profile: {}
    };
};

const getters = {
    getNewProducts: state => state.newProducts,
    getTopProducts: state => state.topProducts,
    getPopular_categories: state => state.popular_categories,
    getVendors: state => state.vendors,
    getProfile: state => state.profile
};
const mutations = {
    setNewProducts: (state, newProducts) => (state.newProducts = newProducts),
    setTopProducts: (state, topProducts) => (state.topProducts = topProducts),
    setPopular_categories: (state, popular_categories) =>
        (state.popular_categories = popular_categories),
    setVendors: (state, vendors) => (state.vendors = vendors),
    setProfile: (state, profile) => (state.profile = profile),
    clearProfile: state => (state.profile = {}),
    setUpdate_profile: (state, update_profile) => {
        state.profile.name = update_profile.name;
        state.profile.email = update_profile.email;
        state.profile.phone = update_profile.phone;
        state.profile.image_url = update_profile.image_url;
    }
};
const actions = {
    fetchProducts({ commit }) {
        Repository.get(`${publicApiUrl}/api/marketplace/home-page`)
            .then(response => {
                commit('setNewProducts', response.data.data.new_arrival);
                commit('setTopProducts', response.data.data.recommended_items);
                commit(
                    'setPopular_categories',
                    response.data.data.popular_categories
                );
                commit('setVendors', response.data.data.vendors);
            })
            .catch(error => ({ error: JSON.stringify(error) }));
    },
    fetchProfile({ commit }, id) {
        return Repository.get(`${baseUrl}/api/auth/profile/${id}`)
            .then(response => {
                commit('setProfile', response.data.data.item);
                return response.data.data.item;
            })
            .catch(error => {
                throw error;
            });
    },
    UpdateProfile({ commit }, payload) {
        let formdata = new FormData();
        formdata.append('name', payload.name);
        formdata.append('email', payload.email);
        formdata.append('phone', payload.phone);
        formdata.append('address', payload.address);
        if (payload.change_password) {
            formdata.append('change_password', payload.change_password);
            formdata.append('current_password', payload.current_password);
            formdata.append('password', payload.password);
        }

        formdata.append('picture', payload.picture);
        Repository.post(
            `${baseUrl}/api/auth/profile/${payload.id}?_method=PUT`,
            formdata
        )
            .then(response => {
                commit('setProfile', response.data.data.item);
                this._vm.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    successDuration: 1500
                });
                this._vm.$vToastify.success(
                    'Profile info updated successfully'
                );
            })
            .catch(error => {
                this._vm.$vToastify.error(error.message);
            });
    }
};

export default {
    namespaced: true,
    name: 'home',
    state,
    getters,
    actions,
    mutations
};
