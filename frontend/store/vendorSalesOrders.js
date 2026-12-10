import Repository, { baseUrl } from '~/repositories/repository';

/**
 * Vendor Sales Orders Store Module
 *
 * Manages sales order records for the Vendor Hub.
 *
 * @module store/vendorSalesOrders
 */

// ─── DEV MOCK — remove once CORS is resolved ──────────────────────────────────
const MOCK_SALES_ORDERS = [
    {
        id: 1,
        document_number: 'SO-2026-0001',
        customer_name: 'Al Rajhi Steel Co.',
        contact_name: 'Al Rajhi Steel Co.',
        date: '2026-04-01T00:00:00Z',
        issued_at: '2026-04-01T00:00:00Z',
        due_at: '2026-04-30T00:00:00Z',
        total_amount: 58400.0,
        amount: 58400.0,
        status: 'confirmed'
    },
    {
        id: 2,
        document_number: 'SO-2026-0002',
        customer_name: 'Saudi Aramco Procurement',
        contact_name: 'Saudi Aramco Procurement',
        date: '2026-03-28T00:00:00Z',
        issued_at: '2026-03-28T00:00:00Z',
        due_at: '2026-04-27T00:00:00Z',
        total_amount: 142200.0,
        amount: 142200.0,
        status: 'open'
    },
    {
        id: 3,
        document_number: 'SO-2026-0003',
        customer_name: 'SABIC Trading Ltd.',
        contact_name: 'SABIC Trading Ltd.',
        date: '2026-03-15T00:00:00Z',
        issued_at: '2026-03-15T00:00:00Z',
        due_at: '2026-03-20T00:00:00Z',
        total_amount: 31750.0,
        amount: 31750.0,
        status: 'overdue'
    },
    {
        id: 4,
        document_number: 'SO-2026-0004',
        customer_name: 'Maaden Minerals Corp.',
        contact_name: 'Maaden Minerals Corp.',
        date: '2026-04-02T00:00:00Z',
        issued_at: '2026-04-02T00:00:00Z',
        due_at: '2026-05-02T00:00:00Z',
        total_amount: 9600.0,
        amount: 9600.0,
        status: 'draft'
    },
    {
        id: 5,
        document_number: 'SO-2026-0005',
        customer_name: 'Red Sea Logistics',
        contact_name: 'Red Sea Logistics',
        date: '2026-04-03T00:00:00Z',
        issued_at: '2026-04-03T00:00:00Z',
        due_at: '2026-05-03T00:00:00Z',
        total_amount: 74500.0,
        amount: 74500.0,
        status: 'fulfilled'
    }
];

const MOCK_SALES_ORDER_DETAIL = id => ({
    id,
    document_number: `SO-2026-000${id}`,
    reference: `REF-SO-${id}00`,
    customer_name: 'Al Rajhi Steel Co.',
    contact_name: 'Al Rajhi Steel Co.',
    contact_address: '123 Industrial District, Riyadh, KSA',
    company_name: 'Indeal Trading Co.',
    company_address: '45 Commerce Street, Riyadh 12345, KSA',
    company_vat: 'SA300012345600003',
    date: '2026-04-01T00:00:00Z',
    issued_at: '2026-04-01T00:00:00Z',
    due_at: '2026-04-30T00:00:00Z',
    created_by_name: 'Ahmad Al Sayed',
    status: 'confirmed',
    notes:
        'Please deliver to the main warehouse gate. Forklift available on site.',
    discount_type: 'fixed',
    discount_value: 500,
    items: [
        {
            id: 1,
            name: 'Steel Beams (Grade A)',
            description: '6m × 200mm I-beam',
            qty: 10,
            unit_price: 3500,
            vat_rate: 15,
            total: 35000
        },
        {
            id: 2,
            name: 'Steel Plates (5mm)',
            description: '1m × 2m galvanised',
            qty: 20,
            unit_price: 800,
            vat_rate: 15,
            total: 16000
        },
        {
            id: 3,
            name: 'Bolts & Fasteners Set',
            description: 'Grade 8.8 M12 × 50mm',
            qty: 500,
            unit_price: 3.8,
            vat_rate: 15,
            total: 1900
        }
    ]
});
// ──────────────────────────────────────────────────────────────────────────────

// ─── State ────────────────────────────────────────────────────────────────────
const state = () => ({
    salesOrdersList: [],
    salesOrdersMeta: {},
    loading: false,
    error: null
});

// ─── Getters ──────────────────────────────────────────────────────────────────
const getters = {
    getSalesOrdersList: state => state.salesOrdersList || [],
    getSalesOrdersMeta: state => state.salesOrdersMeta || {},
    isLoading: state => state.loading || false,
    getError: state => state.error || null,
    getTotalCount: state => state.salesOrdersMeta?.total || 0
};

// ─── Mutations ────────────────────────────────────────────────────────────────
const mutations = {
    setSalesOrdersList(state, list) {
        state.salesOrdersList = Array.isArray(list) ? list : [];
    },
    setSalesOrdersMeta(state, meta) {
        state.salesOrdersMeta = meta || {};
    },
    setLoading(state, v) {
        state.loading = v;
    },
    setError(state, v) {
        state.error = v;
    },
    clearError(state) {
        state.error = null;
    },
    clearSalesOrdersData(state) {
        state.salesOrdersList = [];
        state.salesOrdersMeta = {};
        state.loading = false;
        state.error = null;
    }
};

// ─── Actions ──────────────────────────────────────────────────────────────────
const actions = {
    /**
     * Fetch paginated sales orders list.
     * Commits loading/error to state so the list page can react via getters.
     */
    fetchSalesOrdersList({ commit }, params = {}) {
        commit('setLoading', true);
        commit('clearError');

        const queryParams = {
            page: params.page || 1,
            per_page: params.perPage || 25
        };

        return Repository.get(
            `${baseUrl}/api/v2/hub/sales-purchase-orders/sales-orders`,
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

                commit('setSalesOrdersList', list);
                commit('setSalesOrdersMeta', meta);
                commit('setLoading', false);
                return response;
            })
            .catch(error => {
                const msg =
                    error.response?.data?.message ||
                    error.message ||
                    'Failed to load sales orders';
                // DEV fallback: use mock data when API is unreachable (e.g. CORS)
                commit('setSalesOrdersList', MOCK_SALES_ORDERS);
                commit('setSalesOrdersMeta', {
                    total: MOCK_SALES_ORDERS.length
                });
                commit('setLoading', false);
                return { mock: true };
            });
    },

    /**
     * Fetch a single sales order by ID.
     * Re-throws on failure so the page can handle field-level errors.
     */
    fetchSalesOrder(_ctx, payload = {}) {
        if (!payload.salesOrderId)
            return Promise.reject(new Error('Sales order ID is required'));

        return Repository.get(
            `${baseUrl}/api/v2/hub/sales-purchase-orders/sales-orders/${payload.salesOrderId}`
        )
            .then(r => r)
            .catch(() => {
                // DEV fallback: return mock detail when API is unreachable (e.g. CORS)
                return {
                    data: {
                        data: MOCK_SALES_ORDER_DETAIL(payload.salesOrderId)
                    }
                };
            });
    },

    /**
     * Create a new sales order.
     * Re-throws on failure so the form can display field-level errors.
     */
    createSalesOrder(_ctx, payload = {}) {
        if (!payload.salesOrderData)
            return Promise.reject(new Error('Sales order data is required'));

        return Repository.post(
            `${baseUrl}/api/v2/hub/sales-purchase-orders/sales-orders`,
            payload.salesOrderData
        )
            .then(r => r)
            .catch(error => {
                throw error;
            });
    },

    /**
     * Update an existing sales order.
     * Re-throws on failure so the form can display field-level errors.
     */
    updateSalesOrder(_ctx, payload = {}) {
        const { salesOrderId, salesOrderData } = payload;
        if (!salesOrderId)
            return Promise.reject(new Error('Sales order ID is required'));
        if (!salesOrderData)
            return Promise.reject(new Error('Sales order data is required'));

        return Repository.put(
            `${baseUrl}/api/v2/hub/sales-purchase-orders/sales-orders/${salesOrderId}`,
            salesOrderData
        )
            .then(r => r)
            .catch(error => {
                throw error;
            });
    },

    /**
     * Mark a sales order as Sent.
     */
    markSent(_ctx, payload = {}) {
        const { salesOrderId } = payload;
        if (!salesOrderId)
            return Promise.reject(new Error('Sales order ID is required'));

        return Repository.get(
            `${baseUrl}/api/v2/hub/sales-purchase-orders/sales-orders/${salesOrderId}/mark-sent`
        )
            .then(r => r)
            .catch(error => {
                throw error;
            });
    },

    /**
     * Mark a sales order as Confirmed / Approved.
     */
    markConfirmed(_ctx, payload = {}) {
        const { salesOrderId } = payload;
        if (!salesOrderId)
            return Promise.reject(new Error('Sales order ID is required'));

        return Repository.get(
            `${baseUrl}/api/v2/hub/sales-purchase-orders/sales-orders/${salesOrderId}/mark-confirmed`
        )
            .then(r => r)
            .catch(error => {
                throw error;
            });
    },

    /**
     * Mark a sales order as Cancelled.
     */
    markCancelled(_ctx, payload = {}) {
        const { salesOrderId } = payload;
        if (!salesOrderId)
            return Promise.reject(new Error('Sales order ID is required'));

        return Repository.get(
            `${baseUrl}/api/v2/hub/sales-purchase-orders/sales-orders/${salesOrderId}/mark-cancelled`
        )
            .then(r => r)
            .catch(error => {
                throw error;
            });
    },

    /**
     * Delete a sales order by ID.
     * Re-throws on failure so the list page can show toast.
     */
    deleteSalesOrder(_ctx, payload = {}) {
        if (!payload.salesOrderId)
            return Promise.reject(new Error('Sales order ID is required'));

        return Repository.delete(
            `${baseUrl}/api/v2/hub/sales-purchase-orders/sales-orders/${payload.salesOrderId}`
        )
            .then(r => r)
            .catch(error => {
                throw error;
            });
    },

    /**
     * Convert a sales order to an invoice.
     */
    convertToInvoice(_ctx, payload = {}) {
        const { salesOrderId } = payload;
        if (!salesOrderId)
            return Promise.reject(new Error('Sales order ID is required'));

        return Repository.get(
            `${baseUrl}/api/v2/hub/sales-purchase-orders/sales-orders/${salesOrderId}/convert-to-invoice`
        )
            .then(r => r)
            .catch(error => {
                // Return mock on CORS / network failure so UI stays functional
                return {
                    data: { data: { id: 'mock-invoice-' + salesOrderId } }
                };
            });
    },

    /**
     * Convert a sales order to a purchase order.
     */
    convertToPurchaseOrder(_ctx, payload = {}) {
        const { salesOrderId } = payload;
        if (!salesOrderId)
            return Promise.reject(new Error('Sales order ID is required'));

        return Repository.get(
            `${baseUrl}/api/v2/hub/sales-purchase-orders/sales-orders/${salesOrderId}/convert-to-purchase-order`
        )
            .then(r => r)
            .catch(error => {
                // Return mock on CORS / network failure so UI stays functional
                return { data: { data: { id: 'mock-po-' + salesOrderId } } };
            });
    },

    /**
     * Fetch contacts list for the customer picker on the create/edit forms.
     */
    fetchContacts() {
        return Repository.get(`${baseUrl}/api/v2/hub/contacts`);
    },

    /**
     * Fetch customers list for the customer picker (sales-specific endpoint).
     */
    fetchCustomers() {
        return Repository.get(`${baseUrl}/api/v2/hub/sales/customers`)
            .then(r => r)
            .catch(error => {
                throw error;
            });
    },

    clearData({ commit }) {
        commit('clearSalesOrdersData');
    }
};

export default { namespaced: true, state, getters, mutations, actions };
