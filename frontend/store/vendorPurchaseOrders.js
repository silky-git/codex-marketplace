import Repository, { publicApiUrl } from '~/repositories/repository';

const getCompanyID = () => localStorage.getItem('companyID');

/**
 * Vendor Purchase Orders Store Module
 *
 * Manages purchase order records for the Vendor Hub.
 * Follows the same pattern as vendorSalesOrders.js / vendorInvoices.js.
 *
 * @module store/vendorPurchaseOrders
 */

// ─── State ────────────────────────────────────────────────────────────────────
const state = () => ({
    purchaseOrdersList: [],
    purchaseOrdersMeta: {},
    loading: false,
    error: null
});

// ─── Getters ──────────────────────────────────────────────────────────────────
const getters = {
    getPurchaseOrdersList: state => state.purchaseOrdersList || [],
    getPurchaseOrdersMeta: state => state.purchaseOrdersMeta || {},
    isLoading: state => state.loading || false,
    getError: state => state.error || null,
    getTotalCount: state => state.purchaseOrdersMeta?.total || 0
};

// ─── Mutations ────────────────────────────────────────────────────────────────
const mutations = {
    setPurchaseOrdersList: (state, list) => {
        state.purchaseOrdersList = Array.isArray(list) ? list : [];
    },
    setPurchaseOrdersMeta: (state, meta) => {
        state.purchaseOrdersMeta = meta || {};
    },
    setLoading: (state, v) => {
        state.loading = v;
    },
    setError: (state, v) => {
        state.error = v;
    },
    clearError: state => {
        state.error = null;
    },
    clearPurchaseOrdersData: state => {
        state.purchaseOrdersList = [];
        state.purchaseOrdersMeta = {};
        state.loading = false;
        state.error = null;
    }
};

// ─── Actions ──────────────────────────────────────────────────────────────────
const actions = {
    /**
     * Fetch paginated purchase orders list.
     * Commits loading/error to state so the list page can react via getters.
     */
    fetchPurchaseOrdersList({ commit }, params = {}) {
        commit('setLoading', true);
        commit('clearError');

        const queryParams = {
            page: params.page || 1,
            per_page: params.perPage || 25
        };

        if (params.status && params.status !== 'all') {
            queryParams.status = params.status;
        }

        return Repository.get(
            `${publicApiUrl}/${getCompanyID()}/api/v2/hub/sales-purchase-orders/purchase-orders`,
            {
                params: queryParams
            }
        )
            .then(response => {
                const responseData = response.data?.data || response.data || {};
                const list = Array.isArray(responseData.data)
                    ? responseData.data
                    : Array.isArray(responseData)
                    ? responseData
                    : [];
                const meta = responseData.meta || { total: list.length };

                commit('setPurchaseOrdersList', list);
                commit('setPurchaseOrdersMeta', meta);
                commit('setLoading', false);
                return response;
            })
            .catch(error => {
                const msg =
                    error.response?.data?.message ||
                    error.message ||
                    'Failed to load purchase orders';
                commit('setError', msg);
                commit('setPurchaseOrdersList', []);
                commit('setPurchaseOrdersMeta', {});
                commit('setLoading', false);
                throw error;
            });
    },

    /**
     * Fetch a single purchase order by ID.
     * Re-throws on failure so the page can handle field-level errors.
     */
    fetchPurchaseOrder(_ctx, payload = {}) {
        if (!payload.purchaseOrderId)
            return Promise.reject(new Error('Purchase order ID is required'));

        return Repository.get(
            `${publicApiUrl}/${getCompanyID()}/api/v2/hub/sales-purchase-orders/purchase-orders/${payload.purchaseOrderId}`
        )
            .then(r => r)
            .catch(error => {
                throw error;
            });
    },

    /**
     * Create a new purchase order.
     * Re-throws on failure so the form can display field-level errors.
     */
    createPurchaseOrder(_ctx, payload = {}) {
        if (!payload.purchaseOrderData)
            return Promise.reject(
                new Error('Purchase order data is required')
            );

        return Repository.post(
            `${publicApiUrl}/${getCompanyID()}/api/v2/hub/sales-purchase-orders/purchase-orders`,
            payload.purchaseOrderData
        )
            .then(r => r)
            .catch(error => {
                throw error;
            });
    },

    /**
     * Update an existing purchase order.
     * Re-throws on failure so the form can display field-level errors.
     */
    updatePurchaseOrder(_ctx, payload = {}) {
        const { purchaseOrderId, purchaseOrderData } = payload;
        if (!purchaseOrderId)
            return Promise.reject(new Error('Purchase order ID is required'));
        if (!purchaseOrderData)
            return Promise.reject(
                new Error('Purchase order data is required')
            );

        return Repository.put(
            `${publicApiUrl}/${getCompanyID()}/api/v2/hub/sales-purchase-orders/purchase-orders/${purchaseOrderId}`,
            purchaseOrderData
        )
            .then(r => r)
            .catch(error => {
                throw error;
            });
    },

    /**
     * Mark a purchase order as issued.
     */
    markIssued(_ctx, payload = {}) {
        const { purchaseOrderId } = payload;
        if (!purchaseOrderId)
            return Promise.reject(new Error('Purchase order ID is required'));

        return Repository.get(
            `${publicApiUrl}/${getCompanyID()}/api/v2/hub/sales-purchase-orders/purchase-orders/${purchaseOrderId}/mark-issued`
        )
            .then(r => r)
            .catch(error => {
                throw error;
            });
    },

    /**
     * Convert a purchase order to a bill.
     */
    convertToBill(_ctx, payload = {}) {
        const { purchaseOrderId } = payload;
        if (!purchaseOrderId)
            return Promise.reject(new Error('Purchase order ID is required'));

        return Repository.get(
            `${publicApiUrl}/${getCompanyID()}/api/v2/hub/sales-purchase-orders/purchase-orders/${purchaseOrderId}/convert-to-bill`
        )
            .then(r => r)
            .catch(error => {
                throw error;
            });
    },

    /**
     * Delete a purchase order by ID.
     * Re-throws on failure so the list page can show toast.
     */
    deletePurchaseOrder(_ctx, payload = {}) {
        if (!payload.purchaseOrderId)
            return Promise.reject(new Error('Purchase order ID is required'));

        return Repository.delete(
            `${publicApiUrl}/${getCompanyID()}/api/v2/hub/sales-purchase-orders/purchase-orders/${payload.purchaseOrderId}`
        )
            .then(r => r)
            .catch(error => {
                throw error;
            });
    },

    /**
     * Fetch contacts list for the supplier picker on the create/edit forms.
     */
    fetchContacts() {
        return Repository.get(`${publicApiUrl}/${getCompanyID()}/api/v2/hub/contacts`);
    },

    clearData({ commit }) {
        commit('clearPurchaseOrdersData');
    }
};

export default { namespaced: true, state, getters, mutations, actions };
