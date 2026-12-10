import Repository, { baseUrl } from '~/repositories/repository';

/**
 * Vendor Quotations Store Module
 *
 * Manages incoming quotation requests (RFQs) for the Vendor Hub.
 * Follows the same modular pattern as vendorWarehouses.js.
 *
 * @module store/vendorQuotations
 */

// ─── Dummy data (used as fallback while API endpoints are not yet live) ───────
const DUMMY_QUOTATIONS = [
    {
        id: 1,
        document_number: 'QT-2026-001',
        vendor_name: 'Ahmed Al-Rashid Trading Co.',
        status: 'Approved',
        issued_at: '2026-03-01T09:00:00Z',
        due_at: '2026-04-20T23:59:00Z',
        total_amount: 12500.0,
        notes:
            'Priority order for Ramadan season. Please confirm availability.',
        items: [
            {
                id: 1,
                name: {
                    'en-GB': 'Premium Dates Box 1kg',
                    'ar-SA': 'صندوق تمور فاخر 1 كجم'
                },
                sku: 'SKU-D001',
                quantity: 100,
                unit_price: 85,
                total: 8500
            },
            {
                id: 2,
                name: {
                    'en-GB': 'Rose Water 250ml',
                    'ar-SA': 'ماء ورد 250 مل'
                },
                sku: 'SKU-RW01',
                quantity: 200,
                unit_price: 20,
                total: 4000
            }
        ]
    },
    {
        id: 2,
        document_number: 'QT-2026-002',
        vendor_name: 'Gulf Supplies LLC',
        status: 'Pending',
        issued_at: '2026-03-10T11:30:00Z',
        due_at: '2026-05-01T23:59:00Z',
        total_amount: 7200.0,
        notes: '',
        items: [
            {
                id: 3,
                name: {
                    'en-GB': 'Steel Pipe 2inch',
                    'ar-SA': 'أنبوب صلب 2 بوصة'
                },
                sku: 'SKU-SP02',
                quantity: 60,
                unit_price: 80,
                total: 4800
            },
            {
                id: 4,
                name: {
                    'en-GB': 'Welding Rod Box',
                    'ar-SA': 'صندوق قضبان لحام'
                },
                sku: 'SKU-WR05',
                quantity: 24,
                unit_price: 100,
                total: 2400
            }
        ]
    },
    {
        id: 3,
        document_number: 'QT-2026-003',
        vendor_name: 'Al-Noor Electronics',
        status: 'Accepted',
        issued_at: '2026-02-20T08:00:00Z',
        due_at: '2026-03-25T23:59:00Z',
        total_amount: 31500.0,
        notes: 'Annual procurement contract items.',
        items: [
            {
                id: 5,
                name: {
                    'en-GB': 'LED Panel 60x60cm',
                    'ar-SA': 'لوحة LED 60×60 سم'
                },
                sku: 'SKU-LED60',
                quantity: 150,
                unit_price: 180,
                total: 27000
            },
            {
                id: 6,
                name: {
                    'en-GB': 'Cable Trunking 2m',
                    'ar-SA': 'قناة كابل 2 متر'
                },
                sku: 'SKU-CT02',
                quantity: 300,
                unit_price: 15,
                total: 4500
            }
        ]
    },
    {
        id: 4,
        document_number: 'QT-2026-004',
        vendor_name: 'Riyadh Food Distributors',
        status: 'Pending',
        issued_at: '2026-03-18T14:00:00Z',
        due_at: '2026-04-30T23:59:00Z',
        total_amount: 4350.0,
        notes: 'Monthly stock replenishment.',
        items: [
            {
                id: 7,
                name: {
                    'en-GB': 'Olive Oil 5L Can',
                    'ar-SA': 'عبوة زيت زيتون 5 لتر'
                },
                sku: 'SKU-OO05',
                quantity: 30,
                unit_price: 85,
                total: 2550
            },
            {
                id: 8,
                name: {
                    'en-GB': 'Tomato Paste 1kg',
                    'ar-SA': 'معجون طماطم 1 كجم'
                },
                sku: 'SKU-TP01',
                quantity: 120,
                unit_price: 15,
                total: 1800
            }
        ]
    },
    {
        id: 5,
        document_number: 'QT-2026-005',
        vendor_name: 'Jeddah Packaging Solutions',
        status: 'Rejected',
        issued_at: '2026-02-05T10:00:00Z',
        due_at: '2026-02-28T23:59:00Z',
        total_amount: 9800.0,
        notes: 'Revised pricing required.',
        items: [
            {
                id: 9,
                name: {
                    'en-GB': 'Corrugated Box 40x30x20',
                    'ar-SA': 'كرتون مموج 40×30×20'
                },
                sku: 'SKU-CB01',
                quantity: 1000,
                unit_price: 7,
                total: 7000
            },
            {
                id: 10,
                name: {
                    'en-GB': 'Bubble Wrap Roll 50m',
                    'ar-SA': 'لفة فقاعات تغليف 50 م'
                },
                sku: 'SKU-BW50',
                quantity: 28,
                unit_price: 100,
                total: 2800
            }
        ]
    },
    {
        id: 6,
        document_number: 'QT-2026-006',
        vendor_name: 'Dammam Industrial Supplies',
        status: 'Approved',
        issued_at: '2026-03-22T09:30:00Z',
        due_at: '2026-05-15T23:59:00Z',
        total_amount: 18750.0,
        notes: 'Urgent requirement for Q2 production run.',
        items: [
            {
                id: 11,
                name: {
                    'en-GB': 'Hydraulic Hose 10mm',
                    'ar-SA': 'خرطوم هيدروليكي 10 مم'
                },
                sku: 'SKU-HH10',
                quantity: 250,
                unit_price: 45,
                total: 11250
            },
            {
                id: 12,
                name: {
                    'en-GB': 'Fitting Connector 1/2"',
                    'ar-SA': 'وصلة تركيب 1/2 بوصة'
                },
                sku: 'SKU-FC12',
                quantity: 500,
                unit_price: 15,
                total: 7500
            }
        ]
    }
];

// ─── State ────────────────────────────────────────────────────────────────────
const state = () => ({
    quotationsList: DUMMY_QUOTATIONS,
    quotationsMeta: { total: DUMMY_QUOTATIONS.length },
    loading: false,
    error: null,
    duplicateData: null
});

// ─── Getters ──────────────────────────────────────────────────────────────────
const getters = {
    getQuotationsList: state => state.quotationsList || [],
    getQuotationsMeta: state => state.quotationsMeta || {},
    isLoading: state => state.loading || false,
    getError: state => state.error || null,
    getTotalCount: state => state.quotationsMeta?.total || 0,
    getDuplicateData: state => state.duplicateData || null
};

// ─── Mutations ────────────────────────────────────────────────────────────────
const mutations = {
    setQuotationsList: (state, list) => {
        state.quotationsList = Array.isArray(list) ? list : [];
    },
    setQuotationsMeta: (state, meta) => {
        state.quotationsMeta = meta || {};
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
    clearQuotationsData: state => {
        state.quotationsList = [];
        state.quotationsMeta = {};
        state.loading = false;
        state.error = null;
    },
    setDuplicateData: (state, data) => {
        state.duplicateData = data || null;
    },
    clearDuplicateData: state => {
        state.duplicateData = null;
    }
};

// ─── Actions ──────────────────────────────────────────────────────────────────
const actions = {
    /**
     * Fetch paginated quotations list.
     * Falls back to DUMMY_QUOTATIONS when the API endpoint is not yet live.
     */
    fetchQuotationsList({ commit }, params = {}) {
        commit('setLoading', true);
        commit('clearError');

        const queryParams = {
            page: params.page || 1,
            per_page: params.perPage || 100,
            is_rfq: 1
        };

        if (params.status && params.status !== 'all') {
            queryParams.status = params.status;
        }

        return Repository.get(`${baseUrl}/api/v2/hub/estimates/quotations`, {
            params: queryParams
        })
            .then(response => {
                const responseData = response.data || {};
                const list = Array.isArray(responseData.data)
                    ? responseData.data
                    : [];
                // If API returned real data use it, otherwise keep dummy data
                if (list.length) {
                    const meta = responseData.meta || { total: list.length };
                    commit('setQuotationsList', list);
                    commit('setQuotationsMeta', meta);
                }
                commit('setLoading', false);
                return response;
            })
            .catch(() => {
                // API not live — keep / reload dummy data
                commit('setQuotationsList', DUMMY_QUOTATIONS);
                commit('setQuotationsMeta', { total: DUMMY_QUOTATIONS.length });
                commit('setLoading', false);
                return { dummy: true };
            });
    },

    /**
     * Fetch a single quotation by ID.
     * Falls back to finding the item in DUMMY_QUOTATIONS.
     */
    fetchQuotation(_ctx, payload = {}) {
        if (!payload.quotationId) {
            return Promise.reject(new Error('Quotation ID is required'));
        }

        return Repository.get(
            `${baseUrl}/api/v2/hub/estimates/quotations/${payload.quotationId}`
        )
            .then(r => r)
            .catch(() => {
                const found = DUMMY_QUOTATIONS.find(
                    q => String(q.id) === String(payload.quotationId)
                );
                if (found) {
                    return { data: { data: found }, dummy: true };
                }
                throw new Error('Quotation not found');
            });
    },

    /**
     * Create a new quotation via API.
     */
    createQuotation(_ctx, payload = {}) {
        if (!payload.quotationData) {
            return Promise.reject(new Error('Quotation data is required'));
        }

        return Repository.post(
            `${baseUrl}/api/v2/hub/estimates/quotations`,
            payload.quotationData
        );
    },

    /**
     * Fetch contacts list for customer picker.
     */
    fetchContacts(_ctx) {
        return Repository.get(`${baseUrl}/api/v2/hub/contacts`);
    },

    /**
     * Fetch creation data for new quotation (categories, contacts, etc.).
     */
    fetchQuotationCreationData(_ctx) {
        return Repository.get(
            `${baseUrl}/api/v2/hub/estimates/quotations/creation-data`
        );
    },

    /**
     * Update an existing quotation.
     * Simulates success while API is not live.
     */
    updateQuotation(_ctx, payload = {}) {
        const { quotationId, quotationData } = payload;
        if (!quotationId) {
            return Promise.reject(new Error('Quotation ID is required'));
        }
        if (!quotationData) {
            return Promise.reject(new Error('Quotation data is required'));
        }

        return Repository.put(
            `${baseUrl}/api/v2/hub/estimates/quotations/${quotationId}`,
            quotationData
        )
            .then(r => r)
            .catch(() => {
                // Simulate success
                return {
                    dummy: true,
                    data: { data: { id: quotationId, ...quotationData } }
                };
            });
    },

    /**
     * Accept a quotation — creates an order from the RFQ.
     * Simulates success while API is not live.
     */
    acceptQuotation(_ctx, payload = {}) {
        if (!payload.quotationId) {
            return Promise.reject(new Error('Quotation ID is required'));
        }

        return Repository.post(
            `${baseUrl}/api/v2/hub/estimates/quotations/${payload.quotationId}/accept`
        )
            .then(r => r)
            .catch(() => {
                // Simulate success
                return {
                    dummy: true,
                    data: {
                        success: true,
                        message: 'Quotation accepted (offline mode).'
                    }
                };
            });
    },

    /**
     * Mark a quotation as approved.
     */
    markApproved(_ctx, payload = {}) {
        if (!payload.quotationId) {
            return Promise.reject(new Error('Quotation ID is required'));
        }
        return Repository.get(
            `${baseUrl}/api/v2/hub/estimates/quotations/${payload.quotationId}/mark-approved`
        );
    },

    /**
     * Mark a quotation as refused.
     */
    markRefused(_ctx, payload = {}) {
        if (!payload.quotationId) {
            return Promise.reject(new Error('Quotation ID is required'));
        }
        return Repository.get(
            `${baseUrl}/api/v2/hub/estimates/quotations/${payload.quotationId}/mark-refused`
        );
    },

    /**
     * Mark a quotation as sent.
     */
    markSend(_ctx, payload = {}) {
        if (!payload.quotationId) {
            return Promise.reject(new Error('Quotation ID is required'));
        }
        return Repository.get(
            `${baseUrl}/api/v2/hub/estimates/quotations/${payload.quotationId}/mark-send`
        );
    },

    /**
     * Delete a quotation.
     */
    deleteQuotation(_ctx, payload = {}) {
        if (!payload.quotationId) {
            return Promise.reject(new Error('Quotation ID is required'));
        }
        return Repository.delete(
            `${baseUrl}/api/v2/hub/estimates/quotations/${payload.quotationId}`
        );
    },

    /**
     * Convert a quotation to an invoice.
     */
    convertToInvoice(_ctx, payload = {}) {
        if (!payload.quotationId) {
            return Promise.reject(new Error('Quotation ID is required'));
        }
        return Repository.get(
            `${baseUrl}/api/v2/hub/estimates/quotations/${payload.quotationId}/convert-to-invoice`
        );
    },
    /**
     * Convert a quotation to a sales order.
     */
    convertToSalesOrder(_ctx, payload = {}) {
        if (!payload.quotationId) {
            return Promise.reject(new Error('Quotation ID is required'));
        }
        return Repository.get(
            `${baseUrl}/api/v2/hub/estimates/quotations/${payload.quotationId}/convert-to-sales-order`
        );
    },
    clearData({ commit }) {
        commit('clearQuotationsData');
    }
};

export default { namespaced: true, state, getters, mutations, actions };
