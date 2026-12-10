import axios from "axios";
import toastNotify from "../../modules/pos/mixins/notification.js";

const state = {
    users: [],
    current_page: 1,
    last_page: 1,
    user_info: {},
};

const getters = {
    getUsers: (state) => state.users,
    getCurrent_page: (state) => state.current_page,
    getLast_page: (state) => state.last_page,
    getUserInfo: (state) => state.user_info,
};
const mutations = {
    setUsers: (state, users) => (state.users = users),
    setCurrent_page: (state, current_page) =>
        (state.current_page = current_page),
    setLast_page: (state, last_page) => (state.last_page = last_page),
    setUser: (state, user) => (state.user = user),
    setUserInfo: (state, user_info) => (state.user_info = user_info),
};
const actions = {
    fetchUsers({ commit }, query) {
        let url = query.BASE_URL;
        let page = query.page ? query.page : 1;
        return axios
            .get(`${url}/kpi/users_list`)
            .then((response) => {
                commit("setUsers", response.data.data.users.data);
                commit(
                    "setCurrent_page",
                    response.data.data.users.current_page
                );
                commit("setLast_page", response.data.data.users.last_page);
            })
            .catch((error) => {
                console.log(error);
            });
    },

    saveUser({ commit }, query) {
        let url = query.base_url;
        let data = query.payload;
        return axios
            .post(`${url}/kpi/save_user`, data)
            .then((response) => {
                console.log(response.data);
                commit("setUserInfo", []);
                let status = response.data.status;
                if (status) {
                    commit("setUserInfo", response.data.data.user);
                    window.location.replace("/kpi/users");
                    return toastNotify(response.data.message, "success");
                } else {
                    return toastNotify(response.data.message, "error");
                }
            })
            .catch((error) => {
                console.log(error.response.status);
                if (error.response.status == 422) {
                    let errors = error.response.data.errors;
                    //loop through the errors and display the message
                    for (var key in errors) {
                        var value = errors[key];
                        toastNotify(value[0], "error");
                    }
                }
            });
    },
    deleteUser({ commit }, query) {
        let url = query.base_url;
        let id = query.id;
        //axios delete request
        return axios
            .delete(`${url}/kpi/delete_user/${id}`)
            .then((response) => {
                let status = response.data.status;
                if (status) {
                    window.location.replace("/kpi/users");
                    return toastNotify(response.data.message, "success");
                } else {
                    return toastNotify(response.data.message, "error");
                }
            })
            .catch((error) => {
                console.log(error);
            });
    },

    getUser({ commit }, query) {
        let url = query.base_url;
        let id = query.id;
        return axios
            .get(`${url}/kpi/get_user/${id}`)
            .then((response) => {
                console.log(response);
                commit("setUserInfo", response.data.data);
            })
            .catch((error) => {
                console.log(error);
            });
    },
    updateUser({ commit },query) {
        let url = query.base_url;
        let data = query.payload;
        let id = data.id;
        delete data.id;
        return axios
            .put(`${url}/kpi/update_user/${id}`, data)
            .then((response) => {
                commit("setUserInfo", []);
                let status = response.data.status;
                if (status) {
                    // commit("setUserInfo", response.data.data.user);
                    window.location.replace("/kpi/users");
                    return toastNotify(response.data.message, "success");
                } else {
                    return toastNotify(response.data.message, "error");
                }
            })
            .catch((error) => {
                if (error.response !== undefined && error.response.status == 422) {
                    let errors = error.response.data.errors;
                    for (var key in errors) {
                        var value = errors[key];
                        toastNotify(value[0], "error");
                    }
                }
            });
    },
};

export default {
    namespaced: true,
    name: "Users",
    state,
    getters,
    actions,
    mutations,
};
