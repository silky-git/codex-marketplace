import Vue from "vue";
import Vuex from "vuex";
import createPersistedState from "vuex-persistedstate";

Vue.use(Vuex);

const store = new Vuex.Store({
    state: {
        currentOrderIndex: 0,
        orders: [],
        permissions: {},
        paidOrders: [],
        savedDiscountIndex: {},
        selected_location_id: "",
        dark: false,
        lastPage: 0,
        item_page: 1,
        items: [],
        shouldCloseRegister: {
            status: false,
            time_left: -1,
            shift_periods_enabled: false,
        },
        pendingOrders: [],
        pendingOrder: {},
        floors: [],
        tables: [],
        itemsManagment: [],
        ItemsManagmentCurrentPage: 1,
        ItemsManagmentLastPage: 1,
        PosOrders: [],
        PosOrdersCurrentPage: 1,
        PosOrdersLastPage: 1,
        Allow_cashier_to_override_sale_price: null,
    },
    getters: {
        getPermissions(state){
            return state.permissions;
        },
        getOrders(state) {
            return state.orders;
        },
        getCurrentOrderIndex(state) {
            return state.currentOrderIndex;
        },
        getSavedDiscountIndex(state) {
            return state.savedDiscountIndex;
        },
        getSelectedLocationId(state) {
            return state.selected_location_id;
        },
        dark(state) {
            return state.dark;
        },
        lastPage(state) {
            return state.lastPage;
        },
        item_page(state) {
            return state.item_page;
        },
        items(state) {
            return state.items;
        },
        getShouldCloseRegister(state) {
            return state.shouldCloseRegister;
        },
        getPendingOrders(state) {
            return state.pendingOrders;
        },
        getPendingOrder(state) {
            return state.pendingOrder;
        },
        getFloors(state) {
            return state.floors;
        },

        getTables(state) {
            return state.tables;
        },
        getItemsManagment(state) {
            return state.itemsManagment;
        },
        getItemsManagmentLastPage(state) {
            return state.ItemsManagmentLastPage;
        },
        getItemsManagmentCurrentPage(state) {
            return state.ItemsManagmentCurrentPage;
        },
        getPosOrders(state) {
            return state.PosOrders;
        },
        getPosOrdersLastPage(state) {
            return state.PosOrdersLastPage;
        },
        getPosOrdersCurrentPage(state) {
            return state.PosOrdersCurrentPage;
        },
        getAllow_cashier_to_override_sale_price(state) {
            return state.Allow_cashier_to_override_sale_price;
        },
    },
    mutations: {
        setPermissions(state, payload){
            state.permissions = payload;
        },
        setOrders(state, payload) {
            state.orders = payload;
        },
        setCurrentOrderIndex(state, payload) {
            state.currentOrderIndex = payload;
        },
        setSavedDiscountIndex(state, payload) {
            if (Object.keys(payload).length > 0) {
                for (const key in payload) {
                    if (Object.hasOwnProperty.call(payload, key)) {
                        state.savedDiscountIndex[key] = payload[key];
                    }
                }
            } else {
                return (state.savedDiscountIndex = {});
            }
        },
        setSelectedLocationId(state, payload) {
            state.selected_location_id = payload;
        },
        setDark(state, payload) {
            state.dark = payload;
        },
        setLastPage: (state, last_page) => (state.lastPage = last_page),
        setItems: (state, items) => (state.items = items),
        setItemPage: (state, item_page) => (state.item_page = item_page),
        setPaginationItems(state, payload) {
            let data = state.items;
            if (!payload) {
                data = [];
            }
            payload.forEach((item) => {
                const exists = data.find((product) => product.id == item.id);
                if (!exists) {
                    data.push(item);
                }
            });
            state.items = data;
        },
        setShouldCloseRegister(state, payload) {
            state.shouldCloseRegister = payload;
        },
        setPendingOrders(state, payload) {
            state.pendingOrders = payload;
        },
        setPendingOrder(state, payload) {
            state.pendingOrder = payload;
        },
        setFloors(state, payload) {
            state.floors = payload;
        },
        setFloor(state, floor) {
            state.floors.push(floor);
        },
        setTables(state, payload) {
            state.tables = payload;
        },
        setTable(state, table) {
            state.tables.push(table);
        },
        setEditTable(state, table) {
            let index = state.tables.findIndex((item) => item.id == table.id);
            state.tables[index] = table;
        },
        setDeletedTable(state, table) {
            console.log(table);
            // Find the index of the table to be deleted
            let index = state.tables.findIndex((item) => item.id === table.id);
            console.log(index);
            // If the table is found, log the index to the console and remove it from the array
            if (index !== -1) {
                console.log(index);
                state.tables.splice(index, 1);
            }
        },
        setItemsManagment(state, payload) {
            state.itemsManagment = payload;
        },
        setItemsManagmentLastPage: (state, last_page) =>
            (state.ItemsManagmentLastPage = last_page),
        setItemsManagmentCurrentPage: (state, item_page) =>
            (state.ItemsManagmentCurrentPage = item_page),
        setPushNewItem: (state, item) => state.itemsManagment.push(item),
        setUpdatedItem: (state, product) => {
            let index = state.itemsManagment.findIndex(
                (item) => item.id === product.id
            );
            state.itemsManagment[index] = product;
        },
        setDeletedItem(state, product) {
            let index = state.itemsManagment.findIndex(
                (item) => item.id === product
            );
            if (index !== -1) {
                state.itemsManagment.splice(index, 1);
            }
        },
        setPosOrders(state, payload) {
            state.PosOrders = payload;
        },
        setPosOrdersLastPage: (state, last_page) =>
            (state.PosOrdersLastPage = last_page),
        setPosOrdersCurrentPage: (state, item_page) =>
            (state.PosOrdersCurrentPage = item_page),
        setAllow_cashier_to_override_sale_price: (state, item_page) =>
            (state.Allow_cashier_to_override_sale_price = item_page),
    },
    actions: {
        createPermissions({commit},payload){
            commit("setPermissions",payload)
        },
        fetchPosItems({ commit }, query) {
            return axios
                .get(url + `/pos/items`, {
                    params: {
                        page: 1,
                        ...query,
                    },
                })
                .then((response) => {
                    commit("setItems", []);
                    commit("setLastPage", response.data.items.last_page);
                    commit("setItems", response.data.items.data);
                    // vm.loading = false;
                    // $state.complete();
                    commit("setAllow_cashier_to_override_sale_price", response.data.allow_cashier_to_override_sale_price);
                    commit("setItemPage", response.data.items.current_page);
                })
                .catch((error) => {
                    console.log(error);
                });
        },
        fetchItemsManagmen({ commit }, query) {
            return axios
                .get(url + `/pos/items`, {
                    params: {
                        ...query,
                    },
                })
                .then((response) => {
                    commit("setItemsManagment", response.data.items.data);
                    commit(
                        "setItemsManagmentLastPage",
                        response.data.items.last_page
                    );
                    commit(
                        "setItemsManagmentCurrentPage",
                        response.data.items.current_page
                    );
                })
                .catch((error) => {
                    console.log(error);
                });
        },
        fetchPosOrders({ commit }, query) {
            const params = {};

            // Loop through query object and add parameters to params object only if they have a value
            for (const key in query) {
                if (query[key] !== undefined && query[key] !== null && query[key] !== '') {
                    params[key] = query[key];
                }
            }

            return axios
                .get(url + `/pos/orders-list`, {
                    params: params,
                })
                .then((response) => {
                    commit("setPosOrders", response.data.data);
                    commit("setPosOrdersLastPage", response.data.last_page);
                    commit("setPosOrdersCurrentPage", response.data.current_page);
                })
                .catch((error) => {
                    console.log(error);
                });
        },
        CreateItem({ commit }, payload) {
            let formData = new FormData();

            formData.append("name", payload.name);
            formData.append("category_id", payload.category_id);
            formData.append("sale_price", payload.sale_price);
            formData.append("purchase_price", payload.purchase_price);
            formData.append("description", payload.description);
            formData.append("picture", payload.picture);
            formData.append("track_inventory", true);
            formData.append("sku", payload.sku);
            formData.append("barcode", payload.barcode);
            formData.append("unit", payload.unit);
            formData.append("enabled", 1);
            formData.append("returnable ", true);

            // Append each element of tax_ids array individually
            if (payload.tax_ids && Array.isArray(payload.tax_ids)) {
                payload.tax_ids.forEach((taxId, index) => {
                    formData.append(`tax_ids[${index}]`, taxId);
                });
            }

            // Append each element of items array with specific keys
            if (payload.items && Array.isArray(payload.items)) {
                payload.items.forEach((item, index) => {
                    formData.append(
                        `items[${index}][warehouse_id]`,
                        item.warehouse_id
                    );
                    formData.append(
                        `items[${index}][opening_stock]`,
                        item.opening_stock
                    );
                    formData.append(
                        `items[${index}][default_warehouse]`,
                        item.default_warehouse
                    );
                    formData.append(
                        `items[${index}][reorder_level]`,
                        item.reorder_level
                    );
                });
            }
            return new Promise((resolve, reject) => {
                axios
                    .post(url + `/pos/items`, formData)
                    .then((response) => {
                        console.log(response.data.data);
                        commit("setPushNewItem", response.data.data);
                        resolve(response.data);
                    })
                    .catch((error) => {
                        console.log(error);
                        reject(error);
                    });
            });
        },

        UpdateItem({ commit }, payload) {
            let formData = new FormData();
            formData.append("_method", "PUT");
            formData.append("name", payload.name);
            formData.append("category_id", payload.category_id);
            formData.append("sale_price", payload.sale_price);
            formData.append("purchase_price", payload.purchase_price);
            formData.append("description", payload.description);
            formData.append("picture", payload.picture);
            formData.append("track_inventory", true);
            formData.append("enabled", 1);
            formData.append("returnable ", true);
            formData.append("modifiers_group", []);
            formData.append("sku", payload.inventory_item_sku);
            formData.append("unit", 1);
            formData.append("barcode", payload.barcode);
            // Append each element of tax_ids array individually
            if (payload.tax_ids && Array.isArray(payload.tax_ids)) {
                payload.tax_ids.forEach((taxId, index) => {
                    formData.append(`tax_ids[${index}]`, taxId);
                });
            }
            // Append each element of items array with specific keys
            if (payload.items && Array.isArray(payload.items)) {
                payload.items.forEach((item, index) => {
                    formData.append(
                        `items[${index}][warehouse_id]`,
                        item.warehouse_id
                    );
                    formData.append(
                        `items[${index}][opening_stock]`,
                        item.opening_stock
                    );
                    formData.append(
                        `items[${index}][default_warehouse]`,
                        item.default_warehouse
                    );
                    formData.append(
                        `items[${index}][reorder_level]`,
                        item.reorder_level
                    );
                });
            }
            return new Promise((resolve, reject) => {
                axios
                    .post(url + `/pos/items/${payload.id}`, formData)
                    .then((response) => {
                        console.log(response.data.data);
                        commit("setUpdatedItem", response.data.data);
                        resolve(response.data); // Resolve the promise with the response data if needed
                    })
                    .catch((error) => {
                        console.log(error);
                        reject(error); // Reject the promise with the error
                    });
            });
        },
        DeleteItem({ commit }, id) {
            return new Promise((resolve, reject) => {
                axios
                    .delete(url + `/pos/items/${id}`)
                    .then((response) => {
                        commit("setDeletedItem", id);
                        resolve(response.data.data);
                    })
                    .catch((error) => {
                        console.log(error);
                        reject(error);
                    });
            });
        },
        fetchShouldCloseRegister({ commit }) {
            return axios
                .get(url + `/pos/cash-register/status`)
                .then((response) => {
                    commit("setShouldCloseRegister", {
                        status: response.data.should_close,
                        time_left: response.data.time_left,
                        shift_periods_enabled:
                            response.data.shift_periods_enabled,
                    });
                })
                .catch((error) => {
                    console.log(error);
                });
        },
        fetchPendingOrders({ commit }) {
            return axios
                .get(url + `/pos/pending-orders`)
                .then((response) => {
                    commit("setPendingOrders", response.data);
                })
                .catch((error) => {
                    console.log(error);
                });
        },
        fetchPendingOrder({ commit }, id) {
            return axios
                .get(url + `/pos/pending-orders/show/${id}`)
                .then((response) => {
                    commit("setPendingOrder", response.data);
                })
                .catch((error) => {
                    console.log(error);
                });
        },
        CreatePendingOrder({ commit }, payload) {
            return axios
                .post(url + `/pos/pending-orders`, payload)
                .then((response) => {
                    commit("setPendingOrder", response.data.data);
                })
                .catch((error) => {
                    console.log(error);
                });
        },
        UpdatePendingOrder({ commit }, payload) {},
        DeletePendingOrder({ commit, state }, id) {
            return axios
                .delete(url + `/pos/pending-orders/${id}`)
                .then((response) => {
                    const updatedPendingOrders = state.pendingOrders.filter(
                        (order) => order.id !== id
                    );

                    commit("setPendingOrders", updatedPendingOrders);
                    console.log(updatedPendingOrders);
                    return response;
                })
                .catch((error) => {
                    console.log(error);
                });
        },
        async FetchFloors({ commit }) {
            return new Promise((resolve, reject) => {
                axios
                    .get(url + `/pos/restaurant-floors`)
                    .then((response) => {
                        commit("setFloors", response.data.floors);
                        // Assuming 'floors' is a property of response.data
                        resolve(response.data); // Resolve the promise with the data
                    })
                    .catch((error) => {
                        console.log(error);
                        reject(error); // Reject the promise with the error
                    });
            });
        },
        CreateFloor({ commit }, floor_name) {
            let payload = { name: floor_name };

            return new Promise((resolve, reject) => {
                axios
                    .post(url + `/pos/restaurant-floors`, payload)
                    .then((response) => {
                        console.log(response);
                        commit("setFloor", response.data.data);
                        resolve(response.data); // Resolve the promise with the response data if needed
                    })
                    .catch((error) => {
                        console.log(error);
                        reject(error); // Reject the promise with the error
                    });
            });
        },
        async FetchTables({ commit }, id) {
            let floor = id ? `?floor_id=${id}` : "";
            return new Promise((resolve, reject) => {
                axios
                    .get(url + `/pos/restaurant-tables${floor}`)
                    .then((response) => {
                        commit("setTables", response.data.tables);

                        resolve(response.data); // Resolve the promise with the data
                    })
                    .catch((error) => {
                        console.log(error);
                        reject(error); // Reject the promise with the error
                    });
            });
        },
        CreateTable({ commit }, payload) {
            return new Promise((resolve, reject) => {
                axios
                    .post(url + `/pos/restaurant-tables`, payload)
                    .then((response) => {
                        console.log(response);
                        commit("setTable", response.data);
                        resolve(response.data); // Resolve the promise with the response data if needed
                    })
                    .catch((error) => {
                        console.log(error);
                        reject(error); // Reject the promise with the error
                    });
            });
        },
        UpdateTable({ commit }, payload) {
            let data = {
                no_of_chair: payload.no_of_chair,
                floor_id: payload.floor_id,
                code: payload.code,
            };
            return new Promise((resolve, reject) => {
                axios
                    .put(url + `/pos/restaurant-tables/${payload.id}`, data)
                    .then((response) => {
                        console.log(response.data);
                        commit("setEditTable", response.data);
                        resolve(response.data); // Resolve the promise with the response data if needed
                    })
                    .catch((error) => {
                        console.log(error);
                        reject(error); // Reject the promise with the error
                    });
            });
        },
        ReserveTableForLater({ commit }, payload) {
            let data = {
                no_of_chair: payload.no_of_chair,
                floor_id: payload.floor_id,
                code: payload.code,
                customer_name: payload.customer_name,
                reservation_time: payload.reservation_time,
                reservation_date: payload.reservation_date,
                customer_phone: payload.customer_phone,
            };
            return new Promise((resolve, reject) => {
                axios
                    .put(url + `/pos/restaurant-tables/${payload.id}`, data)
                    .then((response) => {
                        console.log(response.data);
                        commit("setEditTable", response.data);
                        resolve(response.data); // Resolve the promise with the response data if needed
                    })
                    .catch((error) => {
                        console.log(error);
                        reject(error); // Reject the promise with the error
                    });
            });
        },
        DeleteTable({ commit }, id) {
            return new Promise((resolve, reject) => {
                // Send a DELETE request to the specified URL
                axios
                    .delete(url + `/pos/restaurant-tables/${id}`)
                    .then((response) => {
                        console.log(response);
                        // Commit the "setDeletedTable" mutation with the id of the deleted table
                        commit("setDeletedTable", id);
                        // Resolve the promise with the response data if needed
                        resolve(response.data);
                    })
                    .catch((error) => {
                        console.log(error);
                        // Reject the promise with the error
                        reject(error);
                    });
            });
        },
        CreateTableReservation({ commit }, payload) {
            return new Promise((resolve, reject) => {
                axios
                    .post(url + `/pos/restaurant-tables`, payload)
                    .then((response) => {
                        console.log(response);
                        resolve(response.data); // Resolve the promise with the response data if needed
                    })
                    .catch((error) => {
                        console.log(error);
                        reject(error); // Reject the promise with the error
                    });
            });
        },
    },
    plugins: [createPersistedState()],
});

export default store;
