import axios from "axios";

const state = {
    top_items: [],
    quantity_items: [],
    inventory_reports: [],
    top_items_byAmount: [],
    current_page: 1,
    last_page: 1,
};

const getters = {
    getTop_items: (state) => state.top_items,
    getTop_items_byAmount: (state) => state.top_items_byAmount,
    getQuantity_items: (state) => state.quantity_items,
    getInventory_reports: (state) => state.inventory_reports,
    getCurrent_page: (state) => state.current_page,
    getLast_page: (state) => state.last_page,
};
const mutations = {
    setTop_items: (state, top_items) => (state.top_items = top_items),
    setTop_items_byAmount: (state, top_items_byAmount) => (state.top_items_byAmount = top_items_byAmount),
    setQuantity_items: (state, quantity_items) => (state.quantity_items = quantity_items),
    setInventory_reports: (state, inventory_reports) =>
        (state.inventory_reports = inventory_reports),
    setCurrent_page: (state, current_page) =>
        (state.current_page = current_page),
    setLast_page: (state, last_page) => (state.last_page = last_page),
};
const actions = {
    fetchCharts({ commit }, query) {
        let url = query.BASE_URL;
        let page = query.page ? query.page : 1;
        let tenant_id = query.tenant_id
            ? `&tenant_id[]=${query.tenant_id}`
            : "";
        let location_id = query.location_id
            ? `&location_id=${query.location_id}`
            : "";
        let start_date = query.start_date
            ? `&start_date=${query.start_date}`
            : "";
        let end_date = query.end_date ? `&end_date=${query.end_date}` : "";
        let start_time = query.start_time
            ? `&start_time=${query.start_time}`
            : "";
        let end_time = query.end_time ? `&end_time=${query.end_time}` : "";

        let category = query.category ? `&category=${query.category}` : "";
        let topCategory = query.topCategory ? `&topCategory=${encodeURIComponent(query.topCategory)}` : "";

        return axios
            .get(
                `${url}/kpi/inventory/results?page=${page}${tenant_id}${location_id}${start_date}${end_date}${start_time}${end_time}${category}${topCategory}`
            )
            .then((response) => {
                commit("setTop_items", response.data.data.top_items);
                commit("setQuantity_items", response.data.data.quantity_items);
                commit(
                    "setInventory_reports",
                    response.data.data.inventory_reports
                );
                commit(
                    "setCurrent_page",
                    response.data.data.inventory_reports.current_page
                );
                commit(
                    "setLast_page",
                    response.data.data.inventory_reports.last_page
                );

                commit(
                    "setTop_items_byAmount",
                    response.data.data.top_items_by_amount
                );
            })
            .catch((error) => {
                console.log(error);
            });
    },
};

export default {
    namespaced: true,
    name: "Inventory",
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
