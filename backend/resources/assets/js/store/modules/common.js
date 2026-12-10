import axios from "axios";

const state = {
    tenants: [],
    business_categories: [],
    locations: [],
    business_topCategories: [],
    default_options: [],
    is_admin: 0,
    pending_days_subscription: 0,
};

const getters = {
  //DASH
  tenantsList: (state) => state.tenants,
  business_categoriesList: (state) => state.business_categories,
  business_topCategoriesList: (state) => state.business_topCategories,
  default_optionsList: (state) => state.default_options,
  locationsList: (state) => state.locations,
  isAdmin: (state) => state.is_admin,
  pendingDaysSubscription: (state) => state.pending_days_subscription,
};
const mutations = {
  //DASH
  setTenants: (state, tenants) => (state.tenants = tenants),
  setBusiness_categories: (state, business_categories) => (state.business_categories = business_categories),
  business_topCategories: (state, business_topCategories) => (state.business_topCategories = business_topCategories),
  default_options: (state, default_options) => (state.default_options = default_options),
  setLocations: (state, locations) => (state.locations = locations),
  setIsAdmin: (state, is_admin) => (state.is_admin = is_admin),
  setPendingDaysSubscription: (state, pending_days_subscription) => (state.pending_days_subscription = pending_days_subscription),
};
const actions = {
  //DASH
  async fetchCommonFilters({ commit }, BASE_URL) {
    commit("setTenants", []);
    commit("setBusiness_categories", []);
    commit("setLocations", []);
    commit("business_topCategories", []);
    commit("default_options", []);
    commit("setIsAdmin", 0);
    commit("setPendingDaysSubscription", 0);

    const response = await axios.get(
      `${BASE_URL}/kpi/common`
    );
    commit("setTenants", response.data.data.tenants);
    commit("setBusiness_categories", response.data.data.business_categories);
    commit("setLocations", response.data.locations);
    commit("business_topCategories", response.data.data.business_topCategories);
    commit("default_options", response.data.data.default_options);
    commit("setIsAdmin", response.data.data.is_admin);
    commit("setPendingDaysSubscription", response.data.data.pending_days_subscription);
    console.log(response.data)
  },
};

export default {
  namespaced: true,
  name: "Common",
  state,
  getters,
  actions,
  mutations,
};

