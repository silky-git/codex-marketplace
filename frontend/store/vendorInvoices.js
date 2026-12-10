import Repository, { baseUrl } from '~/repositories/repository';

/**
 * Vendor Invoices Store Module
 * Follows the same pattern as vendorQuotations.js
 */

// ─── DEV MOCK — remove once CORS is resolved ──────────────────────────────────
const MOCK_INVOICES = [
    {
        id: 1,
        document_number: 'INV-2026-0001',
        contact_name: 'Al Rajhi Steel Co.',
        issued_at: '2026-03-01T00:00:00Z',
        due_at: '2026-03-31T00:00:00Z',
        total_amount: 48500.0,
        status: 'paid'
    },
    {
        id: 2,
        document_number: 'INV-2026-0002',
        contact_name: 'Saudi Aramco Procurement',
        issued_at: '2026-03-10T00:00:00Z',
        due_at: '2026-04-10T00:00:00Z',
        total_amount: 125750.0,
        status: 'unpaid'
    },
    {
        id: 3,
        document_number: 'INV-2026-0003',
        contact_name: 'SABIC Trading Ltd.',
        issued_at: '2026-02-15T00:00:00Z',
        due_at: '2026-03-15T00:00:00Z',
        total_amount: 33200.0,
        status: 'overdue'
    },
    {
        id: 4,
        document_number: 'INV-2026-0004',
        contact_name: 'Maaden Minerals Corp.',
        issued_at: '2026-03-20T00:00:00Z',
        due_at: '2026-04-20T00:00:00Z',
        total_amount: 7850.5,
        status: 'sent'
    },
    {
        id: 5,
        document_number: 'INV-2026-0005',
        contact_name: 'National Guard Supplies',
        issued_at: '2026-04-01T00:00:00Z',
        due_at: '2026-04-30T00:00:00Z',
        total_amount: 19400.0,
        status: 'draft'
    },
    {
        id: 6,
        document_number: 'INV-2026-0006',
        contact_name: 'Red Sea Logistics',
        issued_at: '2026-03-25T00:00:00Z',
        due_at: '2026-04-25T00:00:00Z',
        total_amount: 62100.0,
        status: 'partial'
    }
];

const MOCK_INVOICE_DETAIL = id => ({
    id,
    document_number: `INV-2026-000${id}`,
    contact_name: 'Al Rajhi Steel Co.',
    reference: `REF-${id}00`,
    issued_at: '2026-03-01T00:00:00Z',
    due_at: '2026-03-31T00:00:00Z',
    notes: 'Payment within 30 days. Bank transfer preferred.',
    status: 'unpaid',
    total_amount: 48500.0,
    items: [
        {
            name: 'Steel Beams (Grade A)',
            qty: 10,
            unit_price: 3500,
            vat_rate: 15,
            total: 40250
        },
        {
            name: 'Delivery & Handling',
            qty: 1,
            unit_price: 1500,
            vat_rate: 15,
            total: 1725
        }
    ]
});
// ─────────────────────────────────────────────────────────────────────────────

const state = () => ({
    invoicesList: [],
    invoicesMeta: {},
    loading: false,
    error: null
});

const getters = {
    getInvoicesList: state => state.invoicesList || [],
    getInvoicesMeta: state => state.invoicesMeta || {},
    isLoading: state => state.loading || false,
    getError: state => state.error || null,
    getTotalCount: state => state.invoicesMeta?.total || 0
};

const mutations = {
    setInvoicesList: (state, list) => {
        state.invoicesList = Array.isArray(list) ? list : [];
    },
    setInvoicesMeta: (state, meta) => {
        state.invoicesMeta = meta || {};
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
    clearInvoicesData: state => {
        state.invoicesList = [];
        state.invoicesMeta = {};
        state.loading = false;
        state.error = null;
    }
};

const actions = {
    /**
     * Fetch paginated invoices list.
     */
    fetchInvoicesList({ commit }, params = {}) {
        commit('setLoading', true);
        commit('clearError');

        const queryParams = {
            page: params.page || 1,
            per_page: params.perPage || 100
        };

        if (params.status && params.status !== 'all') {
            queryParams.status = params.status;
        }

        return Repository.get(`${baseUrl}/api/v2/hub/sales/invoices`, {
            params: queryParams
        })
            .then(response => {
                const responseData = response.data?.data || response.data || {};
                const list = Array.isArray(responseData.data)
                    ? responseData.data
                    : Array.isArray(responseData)
                    ? responseData
                    : [];
                const meta = responseData.meta || { total: list.length };
                commit('setInvoicesList', list);
                commit('setInvoicesMeta', meta);
                commit('setLoading', false);
                return response;
            })
            .catch(() => {
                // DEV fallback: use mock data when API is unreachable (e.g. CORS)
                commit('setInvoicesList', MOCK_INVOICES);
                commit('setInvoicesMeta', { total: MOCK_INVOICES.length });
                commit('setLoading', false);
            });
    },

    /**
     * Fetch a single invoice by ID.
     */
    fetchInvoice(_ctx, payload = {}) {
        if (!payload.invoiceId) {
            return Promise.reject(new Error('Invoice ID is required'));
        }
        return Repository.get(
            `${baseUrl}/api/v2/hub/sales/invoices/${payload.invoiceId}`
        ).catch(() => ({
            // DEV fallback
            data: { data: MOCK_INVOICE_DETAIL(payload.invoiceId) }
        }));
    },

    /**
     * Mark an invoice as sent.
     */
    markAsSent(_ctx, payload = {}) {
        if (!payload.invoiceId) {
            return Promise.reject(new Error('Invoice ID is required'));
        }
        return Repository.patch(
            `${baseUrl}/api/v2/hub/sales/invoices/${payload.invoiceId}/sent`
        ).catch(() =>
            // DEV fallback: pretend success
            ({ data: { data: { id: payload.invoiceId, status: 'sent' } } })
        );
    },

    /**
     * Cancel an invoice.
     */
    cancelInvoice(_ctx, payload = {}) {
        if (!payload.invoiceId) {
            return Promise.reject(new Error('Invoice ID is required'));
        }
        return Repository.patch(
            `${baseUrl}/api/v2/hub/sales/invoices/${payload.invoiceId}/cancelled`
        ).catch(() =>
            // DEV fallback: pretend success
            ({ data: { data: { id: payload.invoiceId, status: 'cancelled' } } })
        );
    },

    clearData({ commit }) {
        commit('clearInvoicesData');
    }
};

export default { namespaced: true, state, getters, mutations, actions };
