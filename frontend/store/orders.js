import Repository, { baseUrl, baseLogin } from '~/repositories/repository.js';
const state = {
    OrdersList: [],
    OrderDetails: {},
    OrderTracking: {},
    OrdersMeta: {}
};

const getters = {
    getOrdersList: state => state.OrdersList,
    getOrderDetails: state => state.OrderDetails,
    getOrderTracking: state => state.OrderTracking,
    getOrdersMeta: state => state.OrdersMeta,
    getFilteredOrdersList: state => {
        const companyID = localStorage.getItem('companyID');
        console.log('🔍 Looking for company ID:', companyID);
        console.log('🔍 Total orders in state:', state.OrdersList.length);
        if (!companyID) {
            console.warn('⚠️ No company ID found in localStorage');
            return [];
        }
        if (!Array.isArray(state.OrdersList)) {
            console.warn('⚠️ OrdersList is not an array:', state.OrdersList);
            return [];
        }
        // Filter orders by current user's company and sort by newest first
        const filtered = state.OrdersList.filter(order => {
            console.log(
                `📊 Comparing order company_id: ${order.company_id} with user company: ${companyID}`
            );
            return order.company_id == companyID;
        });
        console.log(`🔍 Filtered orders for company ${companyID}:`, filtered);
        return filtered.sort(
            (a, b) => new Date(b.created_at) - new Date(a.created_at)
        );
    }
};

const mutations = {
    setOrdersList: (state, OrdersList) => (state.OrdersList = OrdersList),
    setOrderDetails: (state, OrderDetails) =>
        (state.OrderDetails = OrderDetails),
    setOrderTracking: (state, OrderTracking) =>
        (state.OrderTracking = OrderTracking),
    setOrdersMeta: (state, meta) => (state.OrdersMeta = meta)
};

const actions = {
    fetchOrdersList({ commit }) {
        return Repository.get(`${baseUrl}/api/marketplace/order`)
            .then(response => {
                console.log('📦 Orders List API Response:', response);
                console.log('📦 Orders Data:', response.data.data);
                console.log('📦 Orders Meta:', response.data.meta);
                commit('setOrdersList', response.data.data);
                commit('setOrdersMeta', response.data.meta);
            })
            .catch(error => {
                console.error('❌ Orders List API Error:', error);
                return { error: JSON.stringify(error) };
            });
    },
    fetchOrderDetails({ commit }, id) {
        return Repository.get(`${baseUrl}/api/marketplace/order/${id}`)
            .then(response => {
                console.log(
                    `📄 Order Details API Response (ID: ${id}):`,
                    response
                );
                console.log(
                    `📄 Order Details Data (ID: ${id}):`,
                    response.data.data
                );
                commit('setOrderDetails', response.data.data);
            })
            .catch(error => {
                console.error(`❌ Order Details API Error (ID: ${id}):`, error);
                return { error: JSON.stringify(error) };
            });
    },
    fetchOrderTracking({ commit }, id) {
        // Use the trackOrderDetails endpoint
        const decodedId = decodeURIComponent(id);
        console.log(`🔗 Fetching tracking for ID: ${decodedId}`);

        return Repository.get(
            `${baseUrl}/api/marketplace/order/${decodedId}/track-order`
        )
            .then(response => {
                console.log(
                    `📍 Order Tracking API Response (ID: ${decodedId}):`,
                    response
                );
                console.log(
                    `📍 Order Tracking Data (ID: ${decodedId}):`,
                    response.data.data
                );
                commit('setOrderTracking', response.data.data);
            })
            .catch(error => {
                console.error(
                    `❌ Order Tracking API Error (ID: ${decodedId}):`,
                    error
                );
                return { error: JSON.stringify(error) };
            });
    },
    uploadTransferProof({ commit, state }, { orderId, file }) {
        // TODO: Backend endpoint not ready yet — POST /api/marketplace/order/:id/transfer-proof
        // Uncomment the block below once the endpoint is available.
        //
        // const formData = new FormData();
        // formData.append('transfer_proof', file);
        // return Repository.post(
        //     `${baseUrl}/api/marketplace/order/${orderId}/transfer-proof`,
        //     formData
        // ).then(response => {
        //     // Re-fetch order details so the proof URL is reflected in state
        //     return Repository.get(
        //         `${baseUrl}/api/marketplace/order/${orderId}`
        //     ).then(r => {
        //         commit('setOrderDetails', r.data.data);
        //         return response;
        //     });
        // });

        // Temporary stub — resolves immediately and simulates the proof being saved
        // so the UI transitions to the "uploaded" state correctly.
        // Replace this entire block with the real API call once the endpoint is ready.
        return new Promise(resolve => {
            const currentOrder = state.OrderDetails;
            const objectUrl = file
                ? URL.createObjectURL(file)
                : 'https://placehold.co/400x300?text=Receipt';
            commit('setOrderDetails', {
                ...currentOrder,
                transfer_proof: objectUrl
            });
            resolve();
        });
    }
};

export default {
    namespaced: true,
    name: 'orders',
    state,
    getters,
    actions,
    mutations
};
