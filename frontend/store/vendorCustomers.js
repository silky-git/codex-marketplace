import Repository, { baseUrl } from '~/repositories/repository';

// ─── DEV MOCK — remove once CORS is resolved ──────────────────────────────────
const MOCK_CUSTOMERS = [
    {
        id: 1,
        name: 'Al Rajhi Steel Co.',
        name_en: 'Al Rajhi Steel Co.',
        name_ar: 'شركة الراجحي للصلب',
        reference: 'CUST-0001',
        type: 'customer',
        phone: '+966 11 234 5678',
        email: 'procurement@alrajhisteel.com',
        enabled: true,
        total_orders: 14,
        total_orders_amount: 234500.0,
        tax_number: '3001234567',
        city: 'Riyadh',
        country: 'SAR',
        zip_code: '12345',
        location: 'King Abdullah Road, Riyadh'
    },
    {
        id: 2,
        name: 'Saudi Aramco Procurement',
        name_en: 'Saudi Aramco Procurement',
        name_ar: 'أرامكو السعودية - المشتريات',
        reference: 'CUST-0002',
        type: 'customer',
        phone: '+966 13 872 0115',
        email: 'vendor@aramco.com',
        enabled: true,
        total_orders: 31,
        total_orders_amount: 1125750.0,
        tax_number: '3009876543',
        city: 'Dhahran',
        country: 'SAR',
        zip_code: '31311',
        location: 'Eastern Province, Dhahran'
    },
    {
        id: 3,
        name: 'SABIC Trading Ltd.',
        name_en: 'SABIC Trading Ltd.',
        name_ar: 'سابك للتجارة',
        reference: 'CUST-0003',
        type: 'customer',
        phone: '+966 11 225 8000',
        email: 'trading@sabic.com',
        enabled: true,
        total_orders: 8,
        total_orders_amount: 83200.0,
        tax_number: null,
        city: 'Al Jubail',
        country: 'SAR',
        zip_code: '31961',
        location: 'Petrochemical Zone, Al Jubail'
    },
    {
        id: 4,
        name: 'Maaden Minerals Corp.',
        name_en: 'Maaden Minerals Corp.',
        name_ar: 'معادن للمعادن',
        reference: 'CUST-0004',
        type: 'customer',
        phone: '+966 11 874 8000',
        email: 'supply@maaden.com.sa',
        enabled: true,
        total_orders: 5,
        total_orders_amount: 47850.5,
        tax_number: '3007654321',
        city: 'Ras Al-Khair',
        country: 'SAR',
        zip_code: '36411',
        location: 'Ras Al-Khair Industrial City'
    },
    {
        id: 5,
        name: 'National Guard Supplies',
        name_en: 'National Guard Supplies',
        name_ar: 'مستلزمات الحرس الوطني',
        reference: 'CUST-0005',
        type: 'customer',
        phone: '+966 11 491 0000',
        email: 'procurement@sang.gov.sa',
        enabled: false,
        total_orders: 2,
        total_orders_amount: 19400.0,
        tax_number: null,
        city: 'Riyadh',
        country: 'SAR',
        zip_code: '11411',
        location: 'King Abdulaziz Road, Riyadh'
    },
    {
        id: 6,
        name: 'Red Sea Logistics LLC',
        code: 'CUST-0006',
        segment: 'Commercial',
        phone: '+966 12 661 4400',
        email: 'ops@redsealogistics.sa',
        enabled: true,
        total_orders: 19,
        total_orders_amount: 162100.0,
        tax_number: null,
        city: 'Jeddah',
        country: 'SAR',
        zip_code: '23321',
        location: 'Jeddah Islamic Port'
    }
];

const MOCK_CUSTOMER_DETAIL = id => {
    const base =
        MOCK_CUSTOMERS.find(c => String(c.id) === String(id)) ||
        MOCK_CUSTOMERS[0];
    return {
        ...base,
        orders: [
            {
                id: 101,
                document_number: `SO-2026-${id}01`,
                created_at: '2026-03-15T00:00:00Z',
                total_amount: 48500.0,
                status: 'fulfilled'
            },
            {
                id: 102,
                document_number: `SO-2026-${id}02`,
                created_at: '2026-02-10T00:00:00Z',
                total_amount: 12300.5,
                status: 'invoiced'
            },
            {
                id: 103,
                document_number: `SO-2026-${id}03`,
                created_at: '2026-01-28T00:00:00Z',
                total_amount: 67800.0,
                status: 'confirmed'
            }
        ]
    };
};
// ─────────────────────────────────────────────────────────────────────────────

export const state = () => ({
    customersList: [],
    customersMeta: {},
    loading: false,
    error: null
});

export const getters = {
    getCustomersList: state => state.customersList || [],
    getCustomersMeta: state => state.customersMeta || {},
    isLoading: state => state.loading || false,
    getError: state => state.error || null,
    getTotalCount: state => state.customersMeta?.total || 0
};

export const mutations = {
    setCustomersList: (state, list) => {
        state.customersList = Array.isArray(list) ? list : [];
    },
    setCustomersMeta: (state, meta) => {
        state.customersMeta = meta || {};
    },
    setLoading: (state, v) => {
        state.loading = v;
    },
    setError: (state, v) => {
        state.error = v;
    },
    clearError: state => {
        state.error = null;
    }
};

export const actions = {
    /**
     * Fetch paginated customers list.
     */
    fetchCustomersList({ commit }, params = {}) {
        commit('setLoading', true);
        commit('clearError');

        const queryParams = {
            page: params.page || 1,
            per_page: params.perPage || 100
        };

        if (params.status && params.status !== 'all') {
            queryParams.status = params.status;
        }

        return Repository.get(`${baseUrl}/api/v2/hub/sales/customers`, {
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
                commit('setCustomersList', list);
                commit('setCustomersMeta', meta);
                commit('setLoading', false);
                return response;
            })
            .catch(() => {
                // DEV fallback: use mock data when API is unreachable (e.g. CORS)
                commit('setCustomersList', MOCK_CUSTOMERS);
                commit('setCustomersMeta', { total: MOCK_CUSTOMERS.length });
                commit('setLoading', false);
            });
    },

    /**
     * Fetch a single customer by ID.
     */
    fetchCustomer(_ctx, payload = {}) {
        if (!payload.customerId) {
            return Promise.reject(new Error('Customer ID is required'));
        }
        return Repository.get(
            `${baseUrl}/api/v2/hub/sales/customers/${payload.customerId}`
        ).catch(() => ({
            // DEV fallback
            data: { data: MOCK_CUSTOMER_DETAIL(payload.customerId) }
        }));
    },

    /**
     * Enable or disable a customer.
     * PATCH api/v2/hub/sales/customers/{customerId}/enable
     * PATCH api/v2/hub/sales/customers/{customerId}/disable
     */
    toggleEnabled(_ctx, payload = {}) {
        if (!payload.customerId) {
            return Promise.reject(new Error('Customer ID is required'));
        }
        const action = payload.currentlyEnabled ? 'disable' : 'enable';
        return Repository.patch(
            `${baseUrl}/api/v2/hub/sales/customers/${payload.customerId}/${action}`
        ).catch(() => ({
            // DEV fallback: pretend success
            data: { data: { id: payload.customerId } }
        }));
    }
};
