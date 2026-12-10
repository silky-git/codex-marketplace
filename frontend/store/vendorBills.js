import Repository, { publicApiUrl } from '~/repositories/repository';

const getCompanyID = () => localStorage.getItem('companyID');

/**
 * Vendor Bills Store Module
 *
 * Manages bill records for the Vendor Hub.
 * Follows the same pattern as vendorPurchaseOrders.js / vendorInvoices.js.
 *
 * API endpoints:
 *   GET  /{companyID}/api/v2/hub/purchases/bills          — paginated list
 *   GET  /{companyID}/api/v2/hub/purchases/bills/{id}     — single bill
 *
 * @module store/vendorBills
 */

// ─── State ────────────────────────────────────────────────────────────────────
const state = () => ({
    billsList: [],
    billsMeta: {},
    loading: false,
    error: null
});

// ─── Getters ──────────────────────────────────────────────────────────────────
const getters = {
    getBillsList: state => state.billsList || [],
    getBillsMeta: state => state.billsMeta || {},
    isLoading: state => state.loading || false,
    getError: state => state.error || null,
    getTotalCount: state => state.billsMeta?.total || 0
};

// ─── Mutations ────────────────────────────────────────────────────────────────
const mutations = {
    setBillsList: (state, list) => {
        state.billsList = Array.isArray(list) ? list : [];
    },
    setBillsMeta: (state, meta) => {
        state.billsMeta = meta || {};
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
    clearBillsData: state => {
        state.billsList = [];
        state.billsMeta = {};
        state.loading = false;
        state.error = null;
    }
};

// ─── Actions ──────────────────────────────────────────────────────────────────
const actions = {
    /**
     * Fetch paginated bills list.
     * Commits loading/error to state so the list page can react via getters.
     */
    fetchBillsList({ commit }, params = {}) {
        commit('setLoading', true);
        commit('clearError');

        const queryParams = {
            page: params.page || 1,
            per_page: params.perPage || 10
        };

        if (params.status && params.status !== 'all') {
            queryParams.status = params.status;
        }

        if (params.search) {
            queryParams.search = params.search;
        }

        return Repository.get(
            `${publicApiUrl}/${getCompanyID()}/api/v2/hub/purchases/bills`,
            { params: queryParams }
        )
            .then(response => {
                const responseData = response.data?.data || response.data || {};
                const list = Array.isArray(responseData.data)
                    ? responseData.data
                    : Array.isArray(responseData)
                    ? responseData
                    : [];

                // Extract pagination meta from Laravel paginator response
                const meta = {
                    current_page: responseData.current_page || 1,
                    last_page: responseData.last_page || 1,
                    per_page: responseData.per_page || 10,
                    total: responseData.total || list.length,
                    from: responseData.from || 0,
                    to: responseData.to || list.length
                };

                commit('setBillsList', list);
                commit('setBillsMeta', meta);
                commit('setLoading', false);
                return response;
            })
            .catch(error => {
                const msg =
                    error.response?.data?.message ||
                    error.message ||
                    'Failed to load bills';
                commit('setError', msg);
                commit('setBillsList', []);
                commit('setBillsMeta', {});
                commit('setLoading', false);
                throw error;
            });
    },

    /**
     * Fetch a single bill by ID.
     * Re-throws on failure so the page can handle errors.
     */
    fetchBill(_ctx, payload = {}) {
        if (!payload.billId) {
            return Promise.reject(new Error('Bill ID is required'));
        }

        return Repository.get(
            `${publicApiUrl}/${getCompanyID()}/api/v2/hub/purchases/bills/${payload.billId}`
        )
            .then(r => r)
            .catch(error => {
                throw error;
            });
    },

    /**
     * Clear all bills data from the store.
     */
    clearData({ commit }) {
        commit('clearBillsData');
    }
};

export default { namespaced: true, state, getters, mutations, actions };
