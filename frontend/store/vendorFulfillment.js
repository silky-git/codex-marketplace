import Repository, { baseUrl } from '~/repositories/repository';

/**
 * Vendor Fulfillment Store Module
 *
 * Manages fulfillment records for the Vendor Hub.
 *
 * @module store/vendorFulfillment
 */

// ─── DEV MOCK — remove once CORS is resolved ──────────────────────────────────
const MOCK_FULFILLMENTS = [
    {
        id: 16,
        name: 'hhhhh',
        status: 'fulfilled',
        created_at: '2024-02-25T14:08:40.000000Z',
        permissions: {
            can_be_picked: false,
            can_be_ready_to_pick: false,
            can_be_packed: false,
            can_be_ready_to_pack: false,
            can_be_shipped: false,
            can_be_ready_to_ship: false
        },
        document: {
            id: 30906,
            document_number: 'SO-00019',
            type: 'sales-order'
        },
        warehouse: { id: 1, name: 'Main Warehouse' }
    },
    {
        id: 1,
        name: 'SO-00002',
        status: 'ready_shipping',
        created_at: '2023-03-30T08:49:09.000000Z',
        permissions: {
            can_be_picked: false,
            can_be_ready_to_pick: false,
            can_be_packed: false,
            can_be_ready_to_pack: false,
            can_be_shipped: false,
            can_be_ready_to_ship: false
        },
        document: {
            id: 2728,
            document_number: 'SO-00002',
            type: 'sales-order'
        },
        warehouse: { id: 1, name: 'Main Warehouse' }
    },
    {
        id: 6,
        name: 'SO-00007',
        status: 'picking',
        created_at: '2023-05-16T05:21:31.000000Z',
        permissions: {
            can_be_picked: false,
            can_be_ready_to_pick: false,
            can_be_packed: false,
            can_be_ready_to_pack: false,
            can_be_shipped: false,
            can_be_ready_to_ship: false
        },
        document: {
            id: 4318,
            document_number: 'SO-00007',
            type: 'sales-order'
        },
        warehouse: { id: 1, name: 'Main Warehouse' }
    },
    {
        id: 12,
        name: 'SO-00013',
        status: 'ready_picking',
        created_at: '2023-05-16T05:28:42.000000Z',
        permissions: {
            can_be_picked: false,
            can_be_ready_to_pick: false,
            can_be_packed: false,
            can_be_ready_to_pack: false,
            can_be_shipped: false,
            can_be_ready_to_ship: false
        },
        document: {
            id: 4325,
            document_number: 'SO-00013',
            type: 'sales-order'
        },
        warehouse: { id: 1, name: 'Main Warehouse' }
    },
    {
        id: 20,
        name: 'TO-00006',
        status: 'fulfilled',
        created_at: '2024-08-20T13:44:44.000000Z',
        permissions: {
            can_be_picked: false,
            can_be_ready_to_pick: false,
            can_be_packed: false,
            can_be_ready_to_pack: false,
            can_be_shipped: false,
            can_be_ready_to_ship: false
        },
        document: null,
        warehouse: { id: 1, name: 'Main Warehouse' }
    }
];

const MOCK_FULFILLMENT_DETAIL = id => ({
    id,
    company_id: 1,
    warehouse_id: 1,
    document_id: 30906,
    document_type: 'App\\Models\\Document\\Document',
    prepare_date: '2024-02-25 17:08:40',
    name: 'hhhhh',
    assigned_user_id: 233,
    created_by: 233,
    status: 'fulfilled',
    delivery_type: null,
    carrier: null,
    tracking_number: null,
    created_at: '2024-02-25 14:08:40',
    updated_at: '2024-02-25T14:08:40.000000Z',
    permissions: {
        can_be_picked: false,
        can_be_ready_to_pick: false,
        can_be_packed: false,
        can_be_ready_to_pack: false,
        can_be_shipped: false,
        can_be_ready_to_ship: false
    },
    document: {
        id: 30906,
        type: 'sales-order',
        document_number: 'SO-00019',
        status: 'confirmed',
        issued_at: '2024-02-25T14:07:58.000000Z',
        due_at: '2024-02-25T14:07:58.000000Z',
        amount: 8,
        currency_code: 'SAR',
        contact_name: 'Del Don',
        contact_email: 'xdel1010@gmail.com',
        contact_phone: '+971 555555555',
        contact_country: 'UAE',
        totals: [
            { code: 'sub_total', name: 'invoices.sub_total', amount: 8 },
            { code: 'total', name: 'invoices.total', amount: 8 }
        ]
    },
    warehouse: {
        id: 1,
        name: 'Main Warehouse',
        email: null,
        phone: null,
        address: null,
        enabled: true
    },
    timelines: [],
    items: [
        {
            id: 37,
            document_fulfillment_id: id,
            quantity: 1,
            picked_quantity: 1,
            status: 'picked',
            issue_note: null,
            location_name: 'Main Warehouse',
            name: 'APPLE',
            barcode: null,
            description: '',
            image: null,
            quantity_that_can_be_packed: 0,
            pack_unit_items: [
                {
                    id: 23,
                    quantity: 1,
                    item_id: 1,
                    item_name: 'APPLE'
                }
            ]
        }
    ],
    pack_units: [
        {
            id: 16,
            uom: 'bag',
            height: 0,
            width: 0,
            length: 0,
            weight: 0,
            is_fragile: 0,
            is_packed: 1,
            name: 'hhhhhh',
            quantity: 1,
            items: [
                {
                    id: 23,
                    quantity: 1,
                    item_id: 1,
                    item_name: 'APPLE'
                }
            ]
        }
    ],
    comments: []
});
// ──────────────────────────────────────────────────────────────────────────────

// ─── State ────────────────────────────────────────────────────────────────────
const state = () => ({
    fulfillmentList: [],
    fulfillmentMeta: {},
    loading: false,
    error: null
});

// ─── Getters ──────────────────────────────────────────────────────────────────
const getters = {
    getFulfillmentList: state => state.fulfillmentList || [],
    getFulfillmentMeta: state => state.fulfillmentMeta || {},
    isLoading: state => state.loading || false,
    getError: state => state.error || null,
    getTotalCount: state => state.fulfillmentMeta?.total || 0
};

// ─── Mutations ────────────────────────────────────────────────────────────────
const mutations = {
    setFulfillmentList(state, list) {
        state.fulfillmentList = Array.isArray(list) ? list : [];
    },
    setFulfillmentMeta(state, meta) {
        state.fulfillmentMeta = meta || {};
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
    clearFulfillmentData(state) {
        state.fulfillmentList = [];
        state.fulfillmentMeta = {};
        state.loading = false;
        state.error = null;
    }
};

// ─── Actions ──────────────────────────────────────────────────────────────────
const actions = {
    /**
     * Fetch paginated fulfillment list.
     */
    fetchFulfillmentList({ commit }, params = {}) {
        commit('setLoading', true);
        commit('clearError');

        const queryParams = {
            page: params.page || 1,
            per_page: params.perPage || 25
        };

        return Repository.get(
            `${baseUrl}/api/v2/hub/warehouse/fulfillment`,
            { params: queryParams }
        )
            .then(response => {
                const responseData = response.data?.data || response.data || {};
                const list = Array.isArray(responseData.fulfillments)
                    ? responseData.fulfillments
                    : Array.isArray(responseData.data)
                    ? responseData.data
                    : Array.isArray(responseData)
                    ? responseData
                    : [];
                const meta = responseData.meta || { total: list.length };

                commit('setFulfillmentList', list);
                commit('setFulfillmentMeta', meta);
                commit('setLoading', false);
                return response;
            })
            .catch(error => {
                // DEV fallback: use mock data when API is unreachable (e.g. CORS)
                commit('setFulfillmentList', MOCK_FULFILLMENTS);
                commit('setFulfillmentMeta', {
                    total: MOCK_FULFILLMENTS.length
                });
                commit('setLoading', false);
                return { mock: true };
            });
    },

    /**
     * Fetch a single fulfillment by ID.
     */
    fetchFulfillment(_ctx, payload = {}) {
        if (!payload.fulfillmentId)
            return Promise.reject(new Error('Fulfillment ID is required'));

        return Repository.get(
            `${baseUrl}/api/v2/hub/warehouse/fulfillment/${payload.fulfillmentId}`
        )
            .then(r => r)
            .catch(() => {
                // DEV fallback: return mock detail when API is unreachable
                return {
                    data: {
                        data: {
                            fulfillment: MOCK_FULFILLMENT_DETAIL(
                                payload.fulfillmentId
                            )
                        }
                    }
                };
            });
    },

    clearData({ commit }) {
        commit('clearFulfillmentData');
    }
};

export default { namespaced: true, state, getters, mutations, actions };
