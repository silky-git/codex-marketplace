import axios from "axios";
import toastNotify from "../../modules/pos/mixins/notification.js";

const state = {
    settings: [],
};

const getters = {
    getSettings: (state) => state.settings,
};
const mutations = {
    setSettings: (state, settings) => (state.settings = settings),
};
const actions = {
    EditSettings({ commit }, query){
        console.log(query);
        let obj = {
            top_categories: query.top_categories,
            categories: query.categories,
            tenant: query.tenant,
            time: query.time,
            date_range: query.date_range,
        }

        let url = query.BASE_URL;
        axios.post(url + '/kpi/settings', obj, {
            'X-CSRF-TOKEN': window.Laravel.csrfToken,
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'multipart/form-data'
        })
        .then((response)=> {
            commit("setSettings", response.data);
            window.location.replace("/kpi/settings")
            return toastNotify("Settings Updated Successfully", "success");
        }).catch(() => {
            return toastNotify("Something went wrong", "error");
        })
    },
};

export default {
    namespaced: true,
    name: "Settings",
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
