import Repository, { publicApiUrl } from '~/repositories/repository.js';

const state = function() {
    return {
        data: []
    };
};

const getters = {
    categories: state => state.data
};

const mutations = {
    setCategories: (state, data) => (state.data = data)
};

const actions = {
    async fetchCategories({ commit }) {
        try {
            const response = await Repository.get(
                `${publicApiUrl}/api/marketplace/categories-lists`
            );

            let categoriesData = [];

            if (response.data) {
                if (Array.isArray(response.data)) {
                    categoriesData = response.data;
                } else if (response.data.data) {
                    if (Array.isArray(response.data.data)) {
                        categoriesData = response.data.data;
                    } else if (
                        response.data.data.categories &&
                        Array.isArray(response.data.data.categories)
                    ) {
                        categoriesData = response.data.data.categories;
                    } else if (
                        response.data.data.data &&
                        Array.isArray(response.data.data.data)
                    ) {
                        categoriesData = response.data.data.data;
                    }
                }
            }

            commit('setCategories', categoriesData);
            return categoriesData;
        } catch (error) {
            console.error('Error loading categories:', error);
            commit('setCategories', []);
            return [];
        }
    }
};

export default {
    namespaced: true,
    state,
    getters,
    mutations,
    actions
};
