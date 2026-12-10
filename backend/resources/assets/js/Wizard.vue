<template>
    <router-view
      :translations="translations"
      :currencies="currencies"
      :taxes="taxes"
      :modules="modules.data"
      :currency_codes="currency_codes"
      :company="company"
      :countries="countries"
      :categories="categories"
      :main_company_category="main_company_category"
      :pageLoad="page_loaded"
    ></router-view>
</template>

<script>
    export default {
        name: "Wizard",

        created() {
            this.translations = wizard_translations;
            this.company = wizard_company;
            this.countries = wizard_countries;
            this.categories = wizard_categories;
            this.main_company_category = wizard_main_company_category;
            this.currencies = wizard_currencies;
            this.currency_codes = wizard_currency_codes;
            this.taxes = wizard_taxes;
            this.modules = wizard_modules;

            Object.keys(this.currency_codes).map((key) => {
              return this.currency_codes[key];
            });

            this.page_loaded = false;
        },

        data() {
            return {
                translations: {
                  company: {},
                  currencies: {},
                  taxes: {},
                  finish: {},
                },
                company: {},
                countries: {},
                categories: {},
                main_company_category: {},
                currencies: [],
                currency_codes: [],
                taxes: [],
                modules: {},
                page_loaded: true
            };
        },
    };
</script>
