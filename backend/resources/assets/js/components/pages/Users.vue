<template>
  <div>
    <div class="flex mb-4">
      <h1 class="flex items-center mb-4 font-bold w-1/4">
        <span class="text-schemePrimary-blue cursor-pointer mx-1">
          <router-link to="/kpi/Items"> Items </router-link>
        </span>
      </h1>
    </div>

    <div class="w-full">
      <transition name="slide-fade" mode="out-in">
        <UserTable v-if="getUsers" :Users="getUsers"></UserTable>
      </transition>
      <div class="w-full flex items-center justify-end p-4 gap-2">
        <span>page</span>
        <span class="w-16 h-7" v-if="getCurrent_page">
          <select
            @change="paginate()"
            v-model="selected_page"
            id="pagination"
            class="h-7 bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
          >
            <option
              v-for="(page, index) in getLast_page"
              :key="index"
              :value="page"
              :selected="getCurrent_page == page"
            >
              {{ page }}
            </option>
          </select>
        </span>
        <span>of {{ getLast_page }}</span>
      </div>
    </div>
  </div>
</template>

<script>
import UserTable from "../components/UserTable.vue";
import Loading from "../components/LoadingComponent.vue";
import { mapGetters, mapActions } from "vuex";
export default {
  name: "Users",
  props: {
    currentlang: { type: String, default: "" },
  },
  components: {
    Loading,
    UserTable,
  },
  computed: {
    ...mapGetters("Users", ["getUsers", "getCurrent_page", "getLast_page"]),
  },
  data() {
    return {
      selected_page: null,
      query: {
        page: 1,
        BASE_URL: url,
        tenant_id: this.$route.params.tenant_id,
      },
    };
  },

  mounted() {
    this.fetchUsers(this.query);
  },

  methods: {
    ...mapActions("Users", ["fetchUsers"]),

    paginate() {
      this.query.page = this.selected_page;
      this.fetchFilterdData();
    },
    fetchFilterdData() {
      this.fetchUsers(this.query);
    },
  },
  watch: {},
};
</script>

<style lang="scss" scoped></style>
