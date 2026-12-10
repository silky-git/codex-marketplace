import Vue from "vue";
import Vuex from "vuex";
import createPersistedState from "vuex-persistedstate";

Vue.use(Vuex);

const store = new Vuex.Store({
    state: {
        Reports: [],
        Report: {},
    },
    getters: {
        getReports(state) {
            return state.Reports;
        },
        getReport(state) {
            return state.Report;
        },
    },
    mutations: {
        setReports(state, payload) {
            state.Reports = payload;
        },
        setReport(state, payload) {
            state.Report = payload;
        },
    },
    actions: {
        fetchReports({ commit }) {
            return axios
                .get(url + `/common/reports-list`)
                .then((response) => {
                    commit("setReports", response.data.data);
                })
                .catch((error) => {
                    console.log(error);
                });
        },
        fetchReport({ commit }, payload) {
            let start_date = payload.start_date
                ? `&start_date=${payload.start_date}`
                : "";
            let page = payload.page ? `&page=${payload.page}` : `&page=1`;
            let per_page = payload.per_page ? `per_page=${payload.per_page}` : `per_page=10`;
            let end_date = payload.end_date
                ? `&end_date=${payload.end_date}`
                : "";
            let warehouse_id = payload.warehouse_id
                ? `&warehouse_id=${payload.warehouse_id}`
                : "";
            return axios
                .get(
                    url +
                        `/common/v2/reports/${payload.id}?${per_page}${page}${start_date}${end_date}${warehouse_id}`
                )
                .then((response) => {
                    commit("setReport", response.data.data);
                })
                .catch((error) => {
                    console.log(error);
                });
        },
    },
    plugins: [createPersistedState()],
});

export default store;
