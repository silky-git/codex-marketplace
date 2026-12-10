import axios from "axios";

const state = {
    vendor: [],
    current_page: 1,
    last_page: 1,
};

const getters = {
    getVendor: (state) => state.vendor,
    getCurrent_page: (state) => state.current_page,
    getLast_page: (state) => state.last_page,
};
const mutations = {
    setVendor: (state, vendor) => (state.vendor = vendor),
    setCurrent_page: (state, current_page) =>
        (state.current_page = current_page),
    setLast_page: (state, last_page) => (state.last_page = last_page),
};
const actions = {
    fetchVendor({ commit }, query) {
        let url = query.BASE_URL;
        let page = query.page ? query.page : 1;
        let tenant_id = query.tenant_id;
        let start_date = query.start_date ? `&start_date=${query.start_date}` : "";
        let end_date = query.end_date ? `&end_date=${query.end_date}` : "";
        let start_time = query.start_time ? `&start_time=${query.start_time}` : "";
        let end_time = query.end_time ? `&end_time=${query.end_time}` : "";
        let category = query.category ? `&category=${query.category}` : "";
        let topCategory = query.topCategory ? `&topCategory=${encodeURIComponent(query.topCategory)}` : "";
        return axios
            .get(`${url}/kpi/vendor/${tenant_id}/0?page=${page}${start_date}${end_date}${start_time}${end_time}${category}${topCategory}`)
            .then((response) => {
                commit("setVendor", response.data.data.documents.data);
                commit(
                    "setCurrent_page",
                    response.data.data.documents.current_page
                );
                commit(
                    "setLast_page",
                    response.data.data.documents.last_page
                );
            })
            .catch((error) => {
                console.log(error);
            });
    },
};

export default {
    namespaced: true,
    name: "Vendor",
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
