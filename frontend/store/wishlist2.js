import Repository, { baseUrl } from '~/repositories/repository.js';

const state = function() {
    return {
        data: []
    };
};
const getters = {
    WishlistList: state => state.data,
    getQty: state => state.data.length
};
const mutations = {
    setWishlist: (state, data) => (state.data = data),
    updateWishlist: (state, item) => {
        const index = state.data.findIndex(object => {
            return object.id === item.id;
        });
        if (index !== -1) {
            state.data.splice(index, 1);
        } else {
            state.data.push(item);
        }
    }
};
const actions = {
    fetchWishlist({ commit }) {
        Repository.get(`${baseUrl}/api/marketplace/wish-list`)
            .then(response => {
                commit('setWishlist', response.data.data.wish_list);
            })
            .catch(error => ({ error: JSON.stringify(error) }));
    },
    addToWishlist({ commit }, product) {
        if (!product.id) return;
    
        return Repository.get(`${baseUrl}/api/marketplace/add-remove-wish-list/${product.id}`)
            .then(response => {
                commit('updateWishlist', product);
            })
            .catch((error) => {
                console.error('Wishlist add error:', error);
                this._vm?.$vToastify?.error('Could not update wishlist.');
            });
    }
    
};

export default {
    namespaced: true,
    name: 'wishlist2',
    state,
    getters,
    actions,
    mutations
};
