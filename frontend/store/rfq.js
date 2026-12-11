import Repository, { baseUrl, publicApiUrl } from '~/repositories/repository';

const state = () => ({
    RFQsList: [],
    RFQDetails: {},
    RFQsMeta: {},
    VendorsList: []
});

const getters = {
    getRFQsList: state => state.RFQsList,
    getRFQDetails: state => state.RFQDetails,
    getRFQsMeta: state => state.RFQsMeta,
    getVendorsList: state => state.VendorsList
};

const mutations = {
    setRFQsList: (state, RFQsList) => (state.RFQsList = RFQsList),
    setRFQDetails: (state, RFQDetails) => (state.RFQDetails = RFQDetails),
    setRFQsMeta: (state, meta) => (state.RFQsMeta = meta),
    setVendorsList: (state, VendorsList) => (state.VendorsList = VendorsList)
};

const actions = {
    async fetchBuyerRFQs(context, params) {
        const response = await Repository.get('api/marketplace/buyer-rfqs', { params });
        return response.data;
    },
    fetchRFQsList({ commit }, params = {}) {
        const queryParams = {
            per_page: params.perPage || 12,
            page: params.page || 1,
            is_rfq: 1,
            ...params
        };

        return Repository.get(`${baseUrl}/api/marketplace/quotations`, {
            params: queryParams
        })
            .then(response => {
                console.log('📦 RFQs List API Response:', response);
                console.log('📦 RFQs Data:', response.data.data);
                commit('setRFQsList', response.data.data);
                if (response.data.meta) {
                    commit('setRFQsMeta', response.data.meta);
                }
            })
            .catch(error => {
                console.error('❌ RFQs List API Error:', error);
                return { error: JSON.stringify(error) };
            });
    },
    fetchRFQDetails({ commit }, id) {
        return Repository.get(
            `${baseUrl}/api/marketplace/quotations/${id}?is_rfq=1`
        )
            .then(response => {
                console.log(
                    `📄 RFQ Details API Response (ID: ${id}):`,
                    response
                );
                console.log(
                    `📄 RFQ Details Data (ID: ${id}):`,
                    response.data.data
                );
                commit('setRFQDetails', response.data.data);
            })
            .catch(error => {
                console.error(`❌ RFQ Details API Error (ID: ${id}):`, error);
                throw error;
            });
    },
    fetchVendorsList({ commit }) {
        return Repository.get(`${publicApiUrl}/api/marketplace/vendors`)
            .then(response => {
                console.log('📦 Vendors List API Response:', response);
                const vendors = response.data.data?.vendors || [];
                console.log('📦 Vendors Data:', vendors);
                commit('setVendorsList', vendors);
            })
            .catch(error => {
                console.error('❌ Vendors List API Error:', error);
                return { error: JSON.stringify(error) };
            });
    },
    acceptRFQ({ commit }, id) {
        return Repository.post(
            `${baseUrl}/api/marketplace/quotations/${id}/accept`
        )
            .then(response => {
                console.log(
                    `✅ RFQ Accept API Response (ID: ${id}):`,
                    response
                );
                return response.data;
            })
            .catch(error => {
                console.error(`❌ RFQ Accept API Error (ID: ${id}):`, error);
                throw error;
            });
    }
};

export default {
    namespaced: false,
    state,
    getters,
    mutations,
    actions
};
