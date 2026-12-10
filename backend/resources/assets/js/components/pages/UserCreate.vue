<template>
  <div>
    <Loading v-if="is_loading" />
    <div v-else class="mb-4 px-8 w-2/3">
      <div class="text-schemePrimary-blue text-lg my-2 mx-1 font-semibold">
        Users
      </div>
      <div class="w-full m-2 p-4 bg-white rounded-lg shadow">
        <div class="flex justify-start border-b border-gray-300 pb-4">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"
            xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round"
              d="M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z">
            </path>
          </svg>
          <span class="text-lg font-semibold mx-2">{{ title }}</span>
        </div>
        <div class="grid grid-cols-12 mt-4 mx-8">
          <div id="login-form">
            <div class="form-group">
              <label for="username">Name</label>
              <input type="text" id="name" v-model="form.name" placeholder="Enter your username" />

              <label for="email">Email</label>
              <input type="email" id="email" v-model="form.email" placeholder="Enter your email" width="350px" />
            </div>

            <div class="form-group" v-if="!isEdit">
              <label for="password">Password</label>
              <input type="password" id="password" :disabled="isEdit" v-model="form.password"
                placeholder="Enter your password" />

              <label for="password">Confirm Password</label>
              <input type="password" id="password_confirmation" :disabled="isEdit" v-model="form.password_confirmation"
                placeholder="Enter your password" />
            </div>

            <div class="form-group">
              <SelectBox label="Tenants" :options="companyOptions" :isMultiple="true" :searchable="true"
                :selected_value="form.tenant_ids" v-model="form.selected_companies" />
            </div>
          </div>
        </div>
      </div>
      <div class="flex justify-end my-2 mt-4">
        <button type="button"
          class="inline-flex capitalize justify-center my-2 gap-2 px-5 py-2 font-medium text-white bg-schemeSecondary-green rounded-md"
          @click="onSubmit">
          Save
        </button>
      </div>
    </div>
  </div>
</template>

<script>
import SelectBox from "../components/SelectBox.vue";
import Loading from "../components/LoadingComponent.vue";

import { mapGetters, mapActions } from "vuex";

export default {
  name: "UserCreate",
  props: {
    currentlang: { type: String, default: "" },
  },
  components: {
    SelectBox,
    Loading,
  },
  computed: {
    ...mapGetters("Common", ["tenantsList"]),
    ...mapGetters("Users", [
      "getUserInfo",
    ]),

    form() {
      console.log(this.getUserInfo);
      return this.isEdit ? this.getUserInfo : {
        name: "",
        email: "",
        password: "",
        password_confirmation: "",
        tenant_ids: "",
        selected_companies: [],
      };
    },


  },
  data() {
    return {
      is_loading: false,
      tenant: "",
      title: "",
      time: "",
      BASE_URL: url,
      selectedCompanies: [], // To store the selected company IDs
      companyOptions: [],
      isEdit: false,
      debounceInput: _.debounce(function () {
        // Do something with the input value
      }, 500),
    };
  },

  mounted() {
    const currentURL = window.location.href;
    const pattern = /\/edit\/\d+$/;
    const isEdit = currentURL.match(pattern);
    this.isEdit = isEdit;
    if (isEdit) {
      this.is_loading = true;
      this.getUser({
        base_url: this.BASE_URL,
        id: isEdit[0].split("/")[2],
      }).then((response) => {
        this.is_loading = false;
      });
    }
    // Get the company options
    this.companyOptions = this.tenantsList.map((tenant) => {
      return {
        label: tenant.name,
        value: tenant.id,
      };
    });

    this.title = this.isEdit ? "Edit User" : "Create User";
  },

  methods: {
    ...mapActions("Users", ["saveUser", "getUser", "updateUser"]),
    onSubmit() {

      if (this.isEdit) {
        this.updateUser({
          base_url: this.BASE_URL,
          payload: {
            id: this.form.id,
            name: this.form.name,
            email: this.form.email,
            password: this.form.password,
            password_confirmation: this.form.password_confirmation,
            tenant_ids: this.form.selected_companies,
          }
        })
      } else {
        this.saveUser({
          base_url: this.BASE_URL, payload: {
            name: this.form.name,
            email: this.form.email,
            password: this.form.password,
            password_confirmation: this.form.password_confirmation,
            tenant_ids: this.form.selected_companies,
          }
        })
      }


    },
  },
  watch: {},
};
</script>
<style scoped>
.login-form {
  max-width: 400px;
  margin: 0 auto;
  padding: 20px;
  box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

.form-group {
  margin-bottom: 20px;
}

label {
  display: block;
  font-weight: bold;
}

input[type="text"],
input[type="email"],
input[type="password"] {
  width: 250%;
  padding: 10px;
  border: 1px solid #ccc;
  border-radius: 5px;
  font-size: 16px;
}

button {
  background-color: #007bff;
  color: #fff;
  border: none;
  padding: 10px 20px;
  border-radius: 5px;
  cursor: pointer;
  font-size: 16px;
}

button:hover {
  background-color: #0056b3;
}
</style>
