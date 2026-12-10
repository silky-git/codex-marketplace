import axios from "axios";
import toastNotify from "../../modules/pos/mixins/notification.js";

const state = {
    profile: [],
    changePassword: [],
};

const getters = {
    getProfile: (state) => state.profile,
};
const mutations = {
    setProfile: (state, profile) => (state.profile = profile),
    setChangePassword: (state, changePassword) => (state.changePassword = changePassword),
};
const actions = {
    fetchProfile({ commit }, BASE_URL) {
        let url = BASE_URL;
        return axios
            .get(`${url}/kpi/user/info`)
            .then((response) => {
                console.log(response.data);
                commit("setProfile", response.data);
            })
            .catch((error) => {
                console.log(error);
            });
    }
    ,
    EditProfile({ commit }, query){
        let url = query.BASE_URL;
        axios.post(url + '/kpi/user/info', {
            name: query.name,
            email: query.email,
            language : query.language,
        }, {
            'X-CSRF-TOKEN': window.Laravel.csrfToken,
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'multipart/form-data'
        })
        .then((response)=> {
            commit("setProfile", response.data);
            window.location.replace("/kpi/profile")
            return toastNotify("Profile Updated Successfully", "success");
        }).catch(() => {
            return toastNotify("Something went wrong", "error");
        })
    },

    EditChangePassword({ commit }, query){
        let url = query.BASE_URL;
        axios.post(url + '/kpi/password', {
            current_password: query.current_password,
            new_password: query.new_password,
            new_confirm_password : query.new_confirm_password,
        }, {
            'X-CSRF-TOKEN': window.Laravel.csrfToken,
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'multipart/form-data'
        })
        .then((response)=> {
            commit("setChangePassword", response.data);
            window.location.replace("/kpi/profile")
            return toastNotify("Password Updated Successfully", "success");

        }).catch(() => {
            return toastNotify("Something went wrong", "error");
        })
    },
};

export default {
    namespaced: true,
    name: "Profile",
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
