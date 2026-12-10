import axios from "axios";

const state = {
    subscriptions: [],
    current_page: 1,
    last_page: 1,
};

const getters = {
    getSubscriptions: (state) => state.subscriptions,
    getCurrent_page: (state) => state.current_page,
    getLast_page: (state) => state.last_page,
};
const mutations = {
    setSubscriptions: (state, subscriptions) => (state.subscriptions = subscriptions),
    setCurrent_page: (state, current_page) =>
        (state.current_page = current_page),
    setLast_page: (state, last_page) => (state.last_page = last_page),
};
const actions = {
    fetchSubscriptions({ commit }, query) {
        let url = query.BASE_URL;
        let page = query.page ? query.page : 1;
        let tenant_id = query.tenant_id
        ? `&tenant_id[]=${query.tenant_id}`
        : "";        
        return axios
            .get(`${url}/kpi/subscriptions_list/?page=${page}${tenant_id}`)
            .then((response) => {
                console.log(response);
                commit("setSubscriptions", response.data.data.data);
                commit(
                    "setCurrent_page",
                    response.data.data.data.current_page
                );
                commit(
                    "setLast_page",
                    response.data.data.data.last_page
                );
            })
            .catch((error) => {
                console.log(error);
            });
    },
};

export default {
    namespaced: true,
    name: "Subscriptions",
    state,
    getters,
    actions,
    mutations,
};

// parama list
// start_date  default set start day of current month
// end_date default set end day of current month
// tenant_id
// location_id
// start_time  default set start time  of 00:00:00
// end_time  default set end time of 23:59:59
