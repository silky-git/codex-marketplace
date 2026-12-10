<template>
    <div class="header-search header-search-extended mr-0 header-search-visible d-none d-lg-block">
        <a href="#" class="search-toggle" role="button">
            <i class="icon-search"></i>
        </a>
        <form
            action="#"
            method="get"
            @click.stop="showSearchForm"
            @submit.prevent="submitSearchForm"
        >
            <div class="header-search-wrapper search-wrapper-wide">
                <label for="q" class="sr-only">Search</label>

                <button class="btn" type="submit">
                    <i class="icon-search"></i>
                </button>
                <input
                    type="text"
                    class="form-control"
                    :placeholder="$t('ecommerce.search')"
                    required
                    v-model="keyword"
                    @input="searchProducts"
                />
            </div>

            <div class="live-search-list">
                <div
                    class="autocomplete-suggestions"
                    v-if="suggestions.length > 0"
                    @click="goProductPage"
                >
                    <nuxt-link
                        :to="'/product/' + product.id"
                        class="autocomplete-suggestion"
                        data-index="0"
                        v-for="product in suggestions"
                        :key="product.id"
                    >
                        <img
                            :src="`${baseUrl}${product.sm_pictures[0].url}`"
                            alt="
								Product
							"
                            width="40"
                            height="40"
                            class="product-image"
                        />

                        <div class="search-name" v-html="matchEmphasize(product.name)"></div>
                        <span class="search-price">
                            <div
                                class="product-price mb-0"
                                v-if="product.minPrice == product.maxPrice"
                            >${{ product.minPrice.toFixed(2) }}</div>
                            <template v-else>
                                <div class="product-price mb-0" v-if="product.variants.length == 0">
                                    <span class="new-price">${{ product.minPrice.toFixed(2) }}</span>
                                    <span class="old-price">${{ product.maxPrice.toFixed(2) }}</span>
                                </div>
                                <div
                                    class="product-price mb-0"
                                    v-else
                                >${{product.minPrice.toFixed(2)}} - ${{product.maxPrice.toFixed(2)}}</div>
                            </template>
                        </span>
                    </nuxt-link>
                </div>
            </div>
        </form>
    </div>
</template>
<script>
import { mapGetters } from 'vuex';
import Repository, { baseUrl, publicApiUrl } from '~/repositories/repository.js';

export default {
    data: function() {
        return {
            keyword: '',
            suggestions: [],
            timeouts: [],
            baseUrl: baseUrl,
            
        };
    },
    computed: {
        ...mapGetters('demo', ['currentDemo'])
    },
    mounted: function() {
       
        document
            .querySelector('body')
            .addEventListener('click', this.closeSearchForm);
    },
    methods: {
        
        searchProducts: function() {
            if (this.keyword.length > 2) {
                var keyword = this.keyword;
                this.timeouts.map(timeout => {
                    window.clearTimeout(timeout);
                });
                this.timeouts.push(
                    setTimeout(() => {
                        Repository.get(`${publicApiUrl}/api/marketplace/products`, {
                            params: {
                                keyword: keyword,
                            }
                        })
                            .then(response => {
                                this.suggestions = response.data.reduce(
                                    (acc, cur) => {
                                        let max = 0;
                                        let min = 99999;
                                        cur.variants.map(item => {
                                            if (min > item.price)
                                                min = item.price;
                                            if (max < item.price)
                                                max = item.price;
                                        }, []);

                                        if (cur.variants.length == 0) {
                                            min = cur.sale_price
                                                ? cur.sale_price
                                                : cur.price;
                                            max = cur.price;
                                        }
                                        return [
                                            ...acc,
                                            {
                                                ...cur,
                                                minPrice: min,
                                                maxPrice: max
                                            }
                                        ];
                                    },
                                    []
                                );
                            })
                            .catch(error => {});
                    }, 500)
                );
            } else {
                this.timeouts.map(timeout => {
                    window.clearTimeout(timeout);
                });
                this.suggestions = [];
            }
        },
        matchEmphasize: function(name) {
            var regExp = new RegExp(this.keyword, 'i');
            return name.replace(
                regExp,
                match => '<strong>' + match + '</strong>'
            );
        },
        goProductPage: function() {
            this.keyword = '';
            this.suggestions = [];
        },
        searchToggle: function(e) {
            document.querySelector('.header-search').classList.toggle('show');
            e.stopPropagation();
        },

        showSearchForm: function() {
            document
                .querySelector('.header .header-search')
                .classList.add('show');
        },
        closeSearchForm: function(e) {
            document
                .querySelector('.header .header-search')
                .classList.remove('show');
        },
        submitSearchForm: function(e) {
			this.closeSearchForm();
			this.$router.push({
				path: '/pages/shop',
				query: {
					keyword: this.keyword
				}
			});
		}
    }
};
</script>