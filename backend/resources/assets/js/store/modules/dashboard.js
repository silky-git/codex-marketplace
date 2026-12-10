import axios from "axios";

const state = {
    invoice_numbers: [],
    total_sales: 0,
    top_sales: 0,
    top_sold_item_range: [],
    top_sellers: [],
    vendors_management: [],
    top_5_items: [],
    count_shifts: [],
    current_page: 1,
    last_page: 1,
    date: {
        start_date: moment().startOf("month").format("YYYY-MM-DD"),
        end_date: moment().endOf("month").format("YYYY-MM-DD"),
        start_time: "00:00:00",
        end_time: "23:59:59",
    },
    tenants_items: [],
    items: [],
    monthly_break_down: [],
    mn_current_page: 1,
    mn_last_page: 1,
};

const getters = {
    invoice_numbersList: (state) => state.invoice_numbers,
    getTotal_sales: (state) => state.total_sales,
    getTop_sales: (state) => state.top_sales,
    getTop_sold_item_range: (state) => state.top_sold_item_range,
    getTop_sellers: (state) => state.top_sellers,
    getVendors_management: (state) => state.vendors_management,
    getCurrent_page: (state) => state.current_page,
    getLast_page: (state) => state.last_page,
    get_date: (state) => state.date,
    getTenantsItems: (state) => state.tenants_items,
    getItems: (state) => state.items,
    getTop5Items: (state) => state.top_5_items,
    getCount_shifts: (state) => state.count_shifts,
    getMonthly_break_down: (state) => state.monthly_break_down,
    getMnCurrent_page: (state) => state.mn_current_page,
    getMnLast_page: (state) => state.mn_last_page,
};
const mutations = {
    setInvoice_numbers: (state, invoice_numbers) =>
        (state.invoice_numbers = invoice_numbers),
    setTotal_sales: (state, total_sales) => (state.total_sales = total_sales),
    setTop_sales: (state, top_sales) => (state.top_sales = top_sales),
    setTop_sold_item_range: (state, top_sold_item_range) =>
        (state.top_sold_item_range = top_sold_item_range),
    setTop_sellers: (state, top_sellers) => (state.top_sellers = top_sellers),
    setVendors_management: (state, vendors_management) =>
        (state.vendors_management = vendors_management),
    setCurrent_page: (state, current_page) =>
        (state.current_page = current_page),
    setLast_page: (state, last_page) => (state.last_page = last_page),
    set_date: (state, date) => (state.date = date),
    setTenantsItems: (state, tenants_items) =>
        (state.tenants_items = tenants_items),
    setItems: (state, items) => (state.items = items),
    setTop5Items: (state, top_5_items) => (state.top_5_items = top_5_items),
    setCount_shifts: (state, count_shifts) =>
        (state.count_shifts = count_shifts),
    setCleanUp: (state) => {
        (state.invoice_numbers = []),
            (state.total_sales = 0),
            (state.top_sales = 0),
            (state.top_sold_item_range = []),
            (state.top_sellers = []),
            (state.vendors_management = []),
            (state.top_5_items = []),
            (state.count_shifts = []),
            (state.current_page = 1),
            (state.last_page = 1),
            (state.date = {
                start_date: moment().startOf("month").format("YYYY-MM-DD"),
                end_date: moment().endOf("month").format("YYYY-MM-DD"),
                start_time: "00:00:00",
                end_time: "23:59:59",
            }),
            (state.tenants_items = []),
            (state.items = []),
            (state.monthly_break_down = []);
    },
    setMonthly_break_down: (state, monthly_break_down) =>
        (state.monthly_break_down = monthly_break_down),
        setMnCurrent_page: (state, mn_current_page) =>
        (state.mn_current_page = mn_current_page),
    setMnLast_page: (state, mn_last_page) => (state.mn_last_page = mn_last_page),
};
const actions = {
    async fetchCharts({ commit }, query) {
        commit("setCleanUp");
        let url = query.BASE_URL;
        let page = query.page ? query.page : 1;
        let mn_page = query.mn_page ? `&mn_page=${query.mn_page}` : `&mn_page=1`;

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
        let topCategory = query.topCategory
            ? `&topCategory=${encodeURIComponent(query.topCategory)}`
            : "";

        return await axios
            .get(
                `${url}/kpi/results?page=${page}${tenant_id}${location_id}${start_date}${end_date}${start_time}${end_time}${category}${topCategory}${mn_page}`
            )
            .then((response) => {
                commit("setTop_sellers", []);
                commit("setVendors_management", []);
                commit("setInvoice_numbers", []);
                commit("setTop_sold_item_range", []);
                commit("setTotal_sales", 0);
                commit("setTop_sales", 0);
                commit("setCurrent_page", 1);
                commit("setLast_page", 1);
                commit("setTop5Items", []);
                commit("setCount_shifts", []);
                commit("setMonthly_break_down", []);

                commit(
                    "setInvoice_numbers",
                    response.data.data.invoice_numbers
                );
                commit("setTotal_sales", response.data.data.total_sales);
                console.log(response.data.data.top_sold_item_range);
                commit("setTop_sales", response.data.data.top_sales);
                commit(
                    "setTop_sold_item_range",
                    response.data.data.top_sold_item_range
                );
                commit("setTop_sellers", response.data.data.top_sellers);
                commit(
                    "setVendors_management",
                    response.data.data.vendors_management
                );
                commit(
                    "setCurrent_page",
                    response.data.data.vendors_management.current_page
                );
                commit(
                    "setLast_page",
                    response.data.data.vendors_management.last_page
                );

                commit("setTop5Items", response.data.data.top_5_items);

                commit("setCount_shifts", response.data.data.count_shifts);

                commit("setMonthly_break_down", response.data.data.monthly_break_down);
                commit("setMnCurrent_page", response.data.data.monthly_break_down.current_page);
                commit("setMnLast_page", response.data.data.monthly_break_down.last_page);
            })
            .catch((error) => {
                console.log(error);
            });
    },
    set_date({ commit }, date) {
        commit("set_date", date);
    },

    fetchTenantsItems({ commit }, query) {
        let category = query.category ? `&category=${query.category}` : "";
        let topCategory = query.topCategory
            ? `&topCategory=${encodeURIComponent(query.topCategory)}`
            : "";
        let page = query.page ? query.page : 1;

        return axios
            .get(`/kpi/tenant_items?page=${page}${category}${topCategory}`)
            .then((response) => {
                commit("setTenantsItems", response.data.data.data);
                commit("setCurrent_page", response.data.data.current_page);
                commit("setLast_page", response.data.data.last_page);
            })
            .catch((error) => {
                console.log(error);
            });
    },

    fetchItems({ commit }, query) {
        let tenant_id = query.tenant_id ? query.tenant_id : "";
        let page = query.page ? query.page : 1;

        return axios
            .get(`/kpi/tenant/items/${tenant_id}?page=${page}`)
            .then((response) => {
                console.log(response.data.data.data);
                commit("setItems", response.data.data.data);
                commit("setCurrent_page", response.data.data.current_page);
                commit("setLast_page", response.data.data.last_page);
            })
            .catch((error) => {
                console.log(error);
            });
    },
};

export default {
    namespaced: true,
    name: "Dashboard",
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
