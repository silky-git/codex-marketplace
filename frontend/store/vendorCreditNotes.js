import Repository, { baseUrl } from '~/repositories/repository';

/**
 * Vendor Credit Notes Store Module
 * API: /api/v2/hub/credit-debit-notes/credit-notes
 */

// ─── DEV MOCK — remove once API is reachable ──────────────────────────────────
const MOCK_CREDIT_NOTES = [
    {
        id: 1,
        document_number: 'CN-2026-0001',
        contact_name: 'Al Rajhi Steel Co.',
        reference: 'REF-101',
        issued_at: '2026-03-05T00:00:00Z',
        total_amount: 4800.0,
        status: 'approved',
        reason: 'Defective goods returned'
    },
    {
        id: 2,
        document_number: 'CN-2026-0002',
        contact_name: 'Saudi Aramco Procurement',
        reference: 'REF-102',
        issued_at: '2026-03-12T00:00:00Z',
        total_amount: 12500.0,
        status: 'pending',
        reason: 'Price adjustment'
    },
    {
        id: 3,
        document_number: 'CN-2026-0003',
        contact_name: 'SABIC Trading Ltd.',
        reference: 'REF-103',
        issued_at: '2026-02-20T00:00:00Z',
        total_amount: 3200.0,
        status: 'approved',
        reason: 'Overcharge correction'
    },
    {
        id: 4,
        document_number: 'CN-2026-0004',
        contact_name: 'Maaden Minerals Corp.',
        reference: 'REF-104',
        issued_at: '2026-03-22T00:00:00Z',
        total_amount: 950.5,
        status: 'pending',
        reason: 'Shipping damage'
    },
    {
        id: 5,
        document_number: 'CN-2026-0005',
        contact_name: 'National Guard Supplies',
        reference: 'REF-105',
        issued_at: '2026-04-01T00:00:00Z',
        total_amount: 7200.0,
        status: 'approved',
        reason: 'Duplicate invoice correction'
    },
    {
        id: 6,
        document_number: 'CN-2026-0006',
        contact_name: 'Red Sea Logistics',
        reference: 'REF-106',
        issued_at: '2026-03-28T00:00:00Z',
        total_amount: 2100.0,
        status: 'pending',
        reason: 'Partial return of goods'
    }
];

const MOCK_CREDIT_NOTE_DETAIL = id => {
    const base =
        MOCK_CREDIT_NOTES.find(cn => String(cn.id) === String(id)) ||
        MOCK_CREDIT_NOTES[0];
    return {
        ...base,
        id,
        notes:
            'Credit issued as per agreement. Please apply against outstanding balance.',
        items: [
            {
                name: 'Returned Goods (Grade A)',
                qty: 5,
                unit_price: 800,
                vat_rate: 15,
                total: 4600
            },
            {
                name: 'Restocking Fee (deducted)',
                qty: 1,
                unit_price: -200,
                vat_rate: 0,
                total: -200
            }
        ]
    };
};
// ─────────────────────────────────────────────────────────────────────────────

const state = () => ({
    creditNotesList: [],
    creditNotesMeta: {},
    loading: false,
    error: null
});

const getters = {
    getCreditNotesList: state => state.creditNotesList || [],
    getCreditNotesMeta: state => state.creditNotesMeta || {},
    isLoading: state => state.loading || false,
    getError: state => state.error || null,
    getTotalCount: state => state.creditNotesMeta?.total || 0
};

const mutations = {
    setCreditNotesList: (state, list) => {
        state.creditNotesList = Array.isArray(list) ? list : [];
    },
    setCreditNotesMeta: (state, meta) => {
        state.creditNotesMeta = meta || {};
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
    clearCreditNotesData: state => {
        state.creditNotesList = [];
        state.creditNotesMeta = {};
        state.loading = false;
        state.error = null;
    }
};

const actions = {
    /**
     * Fetch paginated credit notes list.
     * Falls back to mock data when the API is unreachable.
     */
    fetchCreditNotesList({ commit }, params = {}) {
        commit('setLoading', true);
        commit('clearError');

        const queryParams = {
            page: params.page || 1,
            per_page: params.perPage || 100
        };

        if (params.status && params.status !== 'all') {
            queryParams.status = params.status;
        }

        return Repository.get(
            `${baseUrl}/api/v2/hub/credit-debit-notes/credit-notes`,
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
                commit('setCreditNotesList', list);
                commit('setCreditNotesMeta', meta);
                commit('setLoading', false);
                return response;
            })
            .catch(() => {
                // DEV fallback: use mock data when API is unreachable (e.g. CORS)
                commit('setCreditNotesList', MOCK_CREDIT_NOTES);
                commit('setCreditNotesMeta', {
                    total: MOCK_CREDIT_NOTES.length
                });
                commit('setLoading', false);
            });
    },

    /**
     * Mark a credit note as sent.
     */
    markAsSent(_ctx, payload = {}) {
        if (!payload.creditNoteId)
            return Promise.reject(new Error('Credit Note ID is required'));

        return Repository.patch(
            `${baseUrl}/api/v2/hub/credit-debit-notes/credit-notes/${payload.creditNoteId}/sent`
        ).catch(error => {
            throw error;
        });
    },

    /**
     * Cancel a credit note.
     */
    cancelCreditNote(_ctx, payload = {}) {
        if (!payload.creditNoteId)
            return Promise.reject(new Error('Credit Note ID is required'));

        return Repository.patch(
            `${baseUrl}/api/v2/hub/credit-debit-notes/credit-notes/${payload.creditNoteId}/cancelled`
        ).catch(error => {
            throw error;
        });
    },

    /**
     * Fetch a single credit note by ID.
     */
    fetchCreditNote(_ctx, payload = {}) {
        if (!payload.creditNoteId) {
            return Promise.reject(new Error('Credit Note ID is required'));
        }
        return Repository.get(
            `${baseUrl}/api/v2/hub/credit-debit-notes/credit-notes/${payload.creditNoteId}`
        ).catch(() => ({
            // DEV fallback
            data: { data: MOCK_CREDIT_NOTE_DETAIL(payload.creditNoteId) }
        }));
    },

    clearData({ commit }) {
        commit('clearCreditNotesData');
    }
};

export default { namespaced: true, state, getters, mutations, actions };
