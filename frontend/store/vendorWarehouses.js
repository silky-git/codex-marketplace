import Repository, { baseUrl } from '~/repositories/repository';

/**
 * Vendor Warehouses Store Module
 *
 * Manages vendor warehouse locations for the Vendor Hub.
 * Follows the same modular pattern as vendorProducts.js.
 *
 * @module store/vendorWarehouses
 */

const state = () => ({
    warehousesList: [],
    warehousesMeta: {},
    loading: false,
    error: null
});

const getters = {
    getWarehousesList: state => state.warehousesList || [],
    getWarehousesMeta: state => state.warehousesMeta || {},
    isLoading: state => state.loading || false,
    getError: state => state.error || null,
    getTotalCount: state =>
        (state.warehousesMeta && state.warehousesMeta.total) || 0
};

const mutations = {
    setWarehousesList: (state, warehouses) => {
        state.warehousesList = Array.isArray(warehouses) ? warehouses : [];
    },

    setWarehousesMeta: (state, meta) => {
        state.warehousesMeta = meta || {};
    },

    setLoading: (state, loading) => {
        state.loading = loading;
    },

    setError: (state, error) => {
        state.error = error;
    },

    clearError: state => {
        state.error = null;
    },

    clearWarehousesData: state => {
        state.warehousesList = [];
        state.warehousesMeta = {};
        state.loading = false;
        state.error = null;
    }
};

const actions = {
    /**
     * Fetch vendor warehouses from API
     *
     * @param {Object} params - Query parameters
     * @param {Number} params.page - Page number (default: 1)
     * @param {Number} params.perPage - Items per page (default: 100)
     */
    fetchWarehousesList({ commit, rootGetters }, params = {}) {
        commit('setLoading', true);
        commit('clearError');

        const queryParams = {
            page: params.page || 1,
            per_page: params.perPage || 100
        };

        console.log('🔄 Fetching vendor warehouses...', {
            endpoint: `${baseUrl}/api/v2/hub/inventory/warehouses`,
            params: queryParams
        });

        return Repository.get(`${baseUrl}/api/v2/hub/inventory/warehouses`, {
            params: queryParams
        })
            .then(response => {
                console.log('✅ Vendor Warehouses API Response:', response);

                const responseData = response.data?.data || response.data || {};
                const warehouses = responseData.data || [];
                const meta = responseData.meta || {
                    total: Array.isArray(warehouses) ? warehouses.length : 0,
                    current_page: queryParams.page,
                    per_page: queryParams.per_page
                };

                console.log(
                    '🏭 Extracted warehouses:',
                    warehouses.length,
                    'items'
                );

                commit('setWarehousesList', warehouses);
                commit('setWarehousesMeta', meta);
                commit('setLoading', false);

                return response;
            })
            .catch(error => {
                console.error('❌ Vendor Warehouses API Error:', error);

                const errorMessage =
                    error.response?.data?.message ||
                    error.message ||
                    'Failed to load warehouses';

                commit('setError', errorMessage);
                commit('setLoading', false);
                commit('setWarehousesList', []);
                commit('setWarehousesMeta', { total: 0 });

                return { error: JSON.stringify(error) };
            });
    },

    /**
     * Create a new warehouse
     *
     * @param {Object} payload
     * @param {Object} payload.warehouseData - The warehouse payload to POST
     * @returns {Promise}
     */
    createWarehouse({ commit }, payload = {}) {
        const warehouseData = payload.warehouseData;

        if (!warehouseData) {
            const error = 'Warehouse data is required';
            console.error('❌ Create Warehouse Error:', error);
            return Promise.reject(new Error(error));
        }

        console.log('🔄 Creating warehouse...', {
            endpoint: `${baseUrl}/api/v2/hub/inventory/warehouses`,
            data: warehouseData
        });

        return Repository.post(
            `${baseUrl}/api/v2/hub/inventory/warehouses`,
            warehouseData
        )
            .then(response => {
                console.log('✅ Warehouse Created Successfully:', response);
                return response;
            })
            .catch(error => {
                console.error('❌ Create Warehouse API Error:', error);
                throw error;
            });
    },

    /**
     * Fetch a single warehouse by ID
     *
     * @param {Object} payload
     * @param {Number|String} payload.warehouseId
     */
    fetchWarehouse({ commit }, payload = {}) {
        const warehouseId = payload.warehouseId;
        return Repository.get(
            `${baseUrl}/api/v2/hub/inventory/warehouses/${warehouseId}`
        )
            .then(response => response)
            .catch(error => {
                throw error;
            });
    },

    /**
     * Update an existing warehouse
     *
     * @param {Object} payload
     * @param {Number|String} payload.warehouseId
     * @param {Object} payload.warehouseData
     */
    updateWarehouse({ commit }, payload = {}) {
        const { warehouseId, warehouseData } = payload;
        return Repository.put(
            `${baseUrl}/api/v2/hub/inventory/warehouses/${warehouseId}`,
            warehouseData
        )
            .then(response => response)
            .catch(error => {
                throw error;
            });
    },

    /**
     * Delete a warehouse by ID
     *
     * @param {Object} payload
     * @param {Number|String} payload.warehouseId
     */
    deleteWarehouse({ commit }, payload = {}) {
        const { warehouseId } = payload;
        return Repository.delete(
            `${baseUrl}/api/v2/hub/inventory/warehouses/${warehouseId}`
        )
            .then(response => response)
            .catch(error => {
                throw error;
            });
    }
};

export default {
    namespaced: true,
    state,
    getters,
    mutations,
    actions
};
