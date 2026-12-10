import Repository, { baseUrl } from '~/repositories/repository';

/**
 * Vendor Products Store Module
 *
 * Manages vendor products/inventory items for the Vendor Hub.
 * Separated from other vendor modules for better maintainability.
 *
 * @module store/vendorProducts
 */

const state = () => ({
    productsList: [],
    productsMeta: {},
    loading: false,
    error: null
});

const getters = {
    /**
     * Get all vendor products - always returns an array
     */
    getProductsList: state => state.productsList || [],

    /**
     * Get products metadata (pagination, totals)
     */
    getProductsMeta: state => state.productsMeta || {},

    /**
     * Get loading state
     */
    isLoading: state => state.loading || false,

    /**
     * Get error state
     */
    getError: state => state.error || null,

    /**
     * Get total products count
     */
    getTotalCount: state =>
        (state.productsMeta && state.productsMeta.total) || 0
};

const mutations = {
    setProductsList: (state, products) => {
        // Always ensure we're setting an array
        state.productsList = Array.isArray(products) ? products : [];
    },

    setProductsMeta: (state, meta) => {
        state.productsMeta = meta || {};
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

    clearProductsData: state => {
        state.productsList = [];
        state.productsMeta = {};
        state.loading = false;
        state.error = null;
    }
};

const actions = {
    /**
     * Fetch vendor products from API
     *
     * @param {Object} params - Query parameters
     * @param {Number} params.vendorId - Vendor ID (required)
     * @param {Number} params.page - Page number (default: 1)
     * @param {Number} params.perPage - Items per page (default: 15)
     */
    fetchProductsList({ commit, rootGetters }, params = {}) {
        // Get vendorId from params or root state
        const vendorId =
            params.vendorId || rootGetters['home/getProfile']?.company?.id;

        if (!vendorId) {
            const error = 'Vendor ID is required to fetch products';
            commit('setError', error);
            console.error('❌ Vendor Products Error:', error);
            return Promise.reject(new Error(error));
        }

        commit('setLoading', true);
        commit('clearError');

        const queryParams = {
            page: params.page || 1,
            per_page: params.perPage || 100
        };

        console.log('🔄 Fetching vendor products...', {
            vendorId,
            endpoint: `${baseUrl}/api/v2/hub/inventory/items`,
            params: queryParams
        });

        return Repository.get(`${baseUrl}/api/v2/hub/inventory/items`, {
            params: queryParams
        })
            .then(response => {
                console.log('✅ Vendor Products API Response:', response);

                // Handle nested data structure: response.data.data.data
                const responseData = response.data?.data || response.data || {};
                const products = responseData.data || [];
                const meta = responseData.meta || {
                    total: Array.isArray(products) ? products.length : 0,
                    current_page: queryParams.page,
                    per_page: queryParams.per_page
                };

                console.log('📦 Extracted products:', products.length, 'items');
                console.log('📊 Meta:', meta);

                commit('setProductsList', products);
                commit('setProductsMeta', meta);
                commit('setLoading', false);

                return response;
            })
            .catch(error => {
                console.error('❌ Vendor Products API Error:', error);

                const errorMessage =
                    error.response?.data?.message ||
                    error.message ||
                    'Failed to load products';

                commit('setError', errorMessage);
                commit('setLoading', false);
                commit('setProductsList', []);
                commit('setProductsMeta', { total: 0 });

                return { error: JSON.stringify(error) };
            });
    },

    /**
     * Create a new vendor product
     *
     * @param {Object} payload - Product data
     * @param {Number} payload.vendorId - Vendor ID (required)
     * @param {Object} payload.productData - Product details
     * @returns {Promise}
     */
    createProduct({ commit, rootGetters }, payload = {}) {
        const vendorId =
            payload.vendorId || rootGetters['home/getProfile']?.company?.id;

        if (!vendorId) {
            const error = 'Vendor ID is required to create product';
            console.error('❌ Create Product Error:', error);
            return Promise.reject(new Error(error));
        }

        const productData = payload.productData;

        if (!productData) {
            const error = 'Product data is required';
            console.error('❌ Create Product Error:', error);
            return Promise.reject(new Error(error));
        }

        console.log('🔄 Creating vendor product...', {
            vendorId,
            endpoint: `${baseUrl}/api/v2/hub/inventory/items`,
            data: productData
        });

        return Repository.post(
            `${baseUrl}/api/v2/hub/inventory/items`,
            productData,
            {
                headers: {
                    'Content-Type':
                        productData instanceof FormData
                            ? undefined
                            : 'application/json'
                }
            }
        )
            .then(response => {
                console.log('✅ Product Created Successfully:', response);
                return response;
            })
            .catch(error => {
                console.error('❌ Create Product API Error:', error);
                throw error;
            });
    },

    /**
     * Fetch a single product by ID
     *
     * @param {Object} payload
     * @param {Number} payload.itemId - Product ID (required)
     * @returns {Promise}
     */
    fetchProduct({ rootGetters }, payload = {}) {
        const vendorId =
            payload.vendorId || rootGetters['home/getProfile']?.company?.id;
        const itemId = payload.itemId;

        if (!vendorId) {
            return Promise.reject(new Error('Vendor ID is required'));
        }
        if (!itemId) {
            return Promise.reject(new Error('Product ID is required'));
        }

        return Repository.get(`${baseUrl}/api/v2/hub/inventory/items/${itemId}`)
            .then(response => {
                console.log('✅ Product fetched:', response);
                return response;
            })
            .catch(error => {
                console.error('❌ Fetch Product Error:', error);
                throw error;
            });
    },

    /**
     * Update an existing vendor product
     *
     * @param {Object} payload
     * @param {Number} payload.itemId - Product ID (required)
     * @param {Object} payload.productData - Updated product data
     * @returns {Promise}
     */
    updateProduct({ rootGetters }, payload = {}) {
        const vendorId =
            payload.vendorId || rootGetters['home/getProfile']?.company?.id;
        const itemId = payload.itemId;
        const productData = payload.productData;

        if (!vendorId) {
            return Promise.reject(new Error('Vendor ID is required'));
        }
        if (!itemId) {
            return Promise.reject(new Error('Product ID is required'));
        }
        if (!productData) {
            return Promise.reject(new Error('Product data is required'));
        }

        return Repository.post(
            `${baseUrl}/api/v2/hub/inventory/items/${itemId}`,
            productData,
            {
                headers: {
                    'Content-Type':
                        productData instanceof FormData
                            ? undefined
                            : 'application/json'
                }
            }
        )
            .then(response => {
                console.log('✅ Product Updated:', response);
                return response;
            })
            .catch(error => {
                console.error('❌ Update Product Error:', error);
                throw error;
            });
    },

    /**
     * Delete a vendor product
     *
     * @param {Object} payload
     * @param {Number} payload.itemId - Product ID (required)
     * @returns {Promise}
     */
    deleteProduct({ rootGetters }, payload = {}) {
        const vendorId =
            payload.vendorId || rootGetters['home/getProfile']?.company?.id;
        const itemId = payload.itemId;

        if (!vendorId) {
            return Promise.reject(new Error('Vendor ID is required'));
        }
        if (!itemId) {
            return Promise.reject(new Error('Product ID is required'));
        }

        return Repository.delete(
            `${baseUrl}/api/v2/hub/inventory/items/${itemId}`
        )
            .then(response => {
                console.log('✅ Product Deleted:', response);
                return response;
            })
            .catch(error => {
                console.error('❌ Delete Product Error:', error);
                throw error;
            });
    },

    clearData({ commit }) {
        commit('clearProductsData');
    },

    /**
     * Import products from a CSV/XLSX file.
     *
     * @param {Object} payload
     * @param {File}   payload.file - The file to upload
     * @returns {Promise}
     */
    importProducts({ rootGetters }, payload = {}) {
        const vendorId =
            payload.vendorId || rootGetters['home/getProfile']?.company?.id;

        if (!vendorId) {
            return Promise.reject(new Error('Vendor ID is required'));
        }

        const file = payload.file;
        if (!file) {
            return Promise.reject(new Error('File is required'));
        }

        const formData = new FormData();
        formData.append('import', file);

        return Repository.post(
            `${baseUrl}/api/v2/hub/inventory/items/import`,
            formData,
            { headers: { 'Content-Type': 'multipart/form-data' } }
        )
            .then(response => response)
            .catch(error => {
                throw error;
            });
    },

    /**
     * Fetch creation data (categories, warehouses, taxes, etc.)
     *
     * @param {Object} payload - Request parameters
     * @param {Number} payload.vendorId - Vendor ID (optional)
     * @returns {Promise}
     */
    fetchCreationData({ commit, rootGetters }, payload = {}) {
        const vendorId =
            payload.vendorId || rootGetters['home/getProfile']?.company?.id;

        if (!vendorId) {
            const error = 'Vendor ID is required to fetch creation data';
            console.error('❌ Fetch Creation Data Error:', error);
            return Promise.reject(new Error(error));
        }

        console.log('🔄 Fetching creation data...', {
            vendorId,
            endpoint: `${baseUrl}/api/v2/hub/inventory/items/creation-data`,
            baseUrl: baseUrl
        });

        return Repository.get(
            `${baseUrl}/api/v2/hub/inventory/items/creation-data`
        )
            .then(response => {
                console.log('✅ Creation Data Response:', response);
                console.log('✅ Creation Data:', response.data);
                return response;
            })
            .catch(error => {
                console.error('❌ Fetch Creation Data Error:', error);

                const errorMessage =
                    error.response?.data?.message ||
                    error.message ||
                    'Failed to fetch creation data';

                throw new Error(errorMessage);
            });
    }
};

export default {
    namespaced: true,
    state,
    getters,
    actions,
    mutations
};
