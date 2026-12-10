import Vue from "vue";
import axios from "axios";
import AkauntingSelect from "./../../../components/AkauntingSelect";
import DashboardPlugin from "./../../../plugins/dashboard-plugin";
import { mapGetters, mapActions } from "vuex";
Vue.use(DashboardPlugin);

export default {
    name: "pos-global",
    components: {
        AkauntingSelect,
    },
    data() {
        return {
            selected_location_id: "",
            categories: [],
            keyword: '',
            category_id: "",
            infiniteId: +new Date(),
            loading: false,
            query:{
                keyword: '',
                location_id: this.$store.getters.getSelectedLocationId,
                category_id: "",
            },
        };
    },
    methods: {
        ...mapActions(["fetchPosItems"]),
        checkPermissions(permission=''){
            if (this.getPermissions.hasOwnProperty(permission)){
                return this.getPermissions[permission]
            }
            return false

        },
        async getCategories(
            param = {
                location_id: this.$store.getters.getSelectedLocationId,
            }
        ) {
            await axios
                .get(url + `/pos/categories` , {params:{...param}})
                .then((response) => {
                    this.categories = response.data.data;
                    return;
                })
                .catch((error) => console.log("error", error));
        },

        // Get items
        fetchItems() {
            this.loading = true;
            this.fetchPosItems(this.query).then(()=> {
                this.loading = false;
            });
        },
        // pagination
        fetchItemsPagination() {
            let vm = this;
            axios
                .get(url + `/pos/items`, {
                    params: {
                        page: Number(vm.item_page) + 1 ,
                        keyword: vm.keyword,
                        location_id: vm.$store.getters.getSelectedLocationId,
                        category_id: vm.category_id,

                    },
                })
                .then((response) => {
                    this.$store.commit("setPaginationItems",[]);
                    this.$store.commit("setPaginationItems" , response.data.items.data);
                    this.$store.commit("setItemPage", response.data.items.current_page);
                })
                .catch((error) => console.log("error", error));
        },
        onScroll({ target: { scrollTop, clientHeight, scrollHeight } }) {
            if (scrollTop + clientHeight + 0.6 >= scrollHeight) {

                if (this.item_page < this.lastPage ) {
                    console.log("lastPage", this.lastPage);
                    this.fetchItemsPagination();
                }
            }
        },
        changeFilter() {
            this.$store.commit("setItems", []);
            this.$store.commit("setItemPage", 1);
            this.fetchItems();
            this.infiniteId += 1;

        },

        setCategoryID(cat_id) {
            this.category_id = cat_id;
            this.query.category_id = cat_id;
            this.query.location_id = this.$store.getters.getSelectedLocationId;
            this.changeFilter();
        },
    },
    computed: {
        filteredProducts: function () {
            return this.items.filter((item) =>
                item.name.toLowerCase().includes(this.searchItems.toLowerCase())
            );
        },
        ...mapGetters(['dark' ,'lastPage','item_page','items','getPermissions'])
    },
    watch: {
        searchItems(value) {
            return this.filteredProducts;
        },
        "query.keyword": {
            handler(newvalue, oldvalue) {
                if (newvalue == "" || newvalue.length >= 3) {
                    this.changeFilter();
                }
            },
        },
    },
};
