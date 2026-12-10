<template>
    <div class="sidebar-shop" :class="isSidebar ? 'sidebar-filter' : 'sidebar'">
        <div :class="{ 'sidebar-filter-wrapper': isSidebar }">
            <div class="widget widget-clean">
                <label>{{ $t('ecommerce.filters') }}:</label>
                <a
                    href="#"
                    class="sidebar-filter-clear"
                    @click.prevent="cleanAll"
                    >{{ $t('ecommerce.cleanFilters') }}</a
                >
            </div>

            <div class="widget widget-collapsible">
                <h3 class="widget-title mb-2">
                    <a
                        href="#widget-1"
                        :class="{ collapsed: !toggleStates[0] }"
                        @click.prevent="toggleSlide(0)"
                        >{{ $t('Categories') }}</a
                    >
                </h3>

                <vue-slide-toggle
                    :open="toggleStates[0]"
                    class="show"
                    :duration="200"
                >
                    <div class="widget-body pt-0">
                        <div class="filter-items filter-items-count">
                            <div
                                class="filter-item"
                                v-for="(category, index) in categories"
                                :key="index"
                            >
                                <nuxt-link
                                    :to="{
                                        path: $route.path,
                                        query: { category_id: category.id }
                                    }"
                                    :class="{
                                        active: categorySelected(category)
                                    }"
                                    >{{ category.name }}</nuxt-link
                                >
                                <!-- <span class="item-count">{{ category.count }}</span> -->
                            </div>
                        </div>
                    </div>
                </vue-slide-toggle>
            </div>

            <!-- <div class="widget widget-collapsible">
                <h3 class="widget-title mb-2">
                    <a
                        href="#widget-2"
                        :class="{collapsed: !toggleStates[1]}"
                        @click.prevent="toggleSlide(1)"
                    >Size</a>
                </h3>

                <vue-slide-toggle :open="toggleStates[1]" class="show" :duration="200">
                    <div class="widget-body pt-0">
                        <div class="filter-items">
                            <div
                                class="filter-item"
                                v-for="(item, index) in filterData.sizes"
                                :key="index"
                            >
                                <div class="custom-control custom-checkbox">
                                    <input
                                        type="checkbox"
                                        class="custom-control-input"
                                        :id="'size-' + index"
                                        @click="setSizeFilter(item)"
                                        :checked="sizeChecked(item)"
                                    />
                                    <label
                                        class="custom-control-label"
                                        :for="'size-' + index"
                                    >{{ item.slug }}</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </vue-slide-toggle>
            </div>

            <div class="widget widget-collapsible">
                <h3 class="widget-title mb-2">
                    <a
                        href="#widget-3"
                        :class="{collapsed: !toggleStates[2]}"
                        @click.prevent="toggleSlide(2)"
                    >Colour</a>
                </h3>

                <vue-slide-toggle :open="toggleStates[2]" class="show" :duration="200">
                    <div class="widget-body pt-0">
                        <div class="filter-colors">
                            <nuxt-link
                                :to="getColorUrl(item)"
                                :style="{'background-color': item.color}"
                                v-for="(item, index) in filterData.colors"
                                :key="index"
                                :class="{selected: colorSelected(item)}"
                            >
                                <span class="sr-only">{{ item.color_name }}</span>
                            </nuxt-link>
                        </div>
                    </div>
                </vue-slide-toggle>
            </div> -->

            <div class="widget widget-collapsible">
                <h3 class="widget-title mb-2">
                    <a
                        href="#widget-4"
                        :class="{ collapsed: !toggleStates[3] }"
                        @click.prevent="toggleSlide(3)"
                    >
                        {{ $t('Vendors') }}</a
                    >
                </h3>

                <vue-slide-toggle
                    :open="toggleStates[3]"
                    class="show"
                    :duration="200"
                >
                    <div class="widget-body pt-0">
                        <div class="filter-items">
                            <div
                                class="filter-item"
                                v-for="(item, index) in vendors"
                                :key="index"
                            >
                                <div class="custom-control custom-checkbox">
                                    <input
                                        type="checkbox"
                                        class="custom-control-input"
                                        :id="item.id"
                                        @click="setBrandFilter(item)"
                                        :checked="brandChecked(item)"
                                    />
                                    <label
                                        class="custom-control-label"
                                        :for="item.id"
                                        >{{ item.name }}</label
                                    >
                                </div>
                            </div>
                        </div>
                    </div>
                </vue-slide-toggle>
            </div>

            <div class="widget widget-collapsible">
                <h3 class="widget-title mb-2">
                    <a
                        href="#widget-5"
                        :class="{ collapsed: !toggleStates[4] }"
                        @click.prevent="toggleSlide(4)"
                        >{{ $t('ecommerce.price') }}</a
                    >
                </h3>

                <vue-slide-toggle
                    :open="toggleStates[4]"
                    class="show"
                    :duration="200"
                >
                    <div class="widget-body pt-0">
                        <div class="filter-price">
                            <div
                                class="filter-price-text d-flex justify-content-between"
                            >
                                <span>
                                    {{ $t('ecommerce.priceRange') }}:
                                    <span id="filter-price-range">{{
                                        priceRangeText
                                    }}</span>
                                </span>
                                <nuxt-link
                                    :to="priceFilterRoute"
                                    class="pr-2"
                                    >{{ $t('ecommerce.filters') }}</nuxt-link
                                >
                            </div>

                            <vue-nouislider
                                :config="priceSliderConfig"
                                :values="priceValues"
                                id="price-slider"
                                v-if="loaded"
                                class="mx-2"
                            ></vue-nouislider>
                        </div>
                    </div>
                </vue-slide-toggle>
            </div>
        </div>
    </div>
</template>

<script>
import { VueSlideToggle } from 'vue-slide-toggle';
import { shopData } from '~/utilities/data';
import Repository, { baseUrl, publicApiUrl } from '~/repositories/repository.js';

export default {
    components: {
        VueSlideToggle
    },
    props: {
        isSidebar: Boolean
    },
    data: function() {
        return {
            loaded: true,
            priceValues: [0, 1000],
            vendors: [],
            categories: [],
            priceSliderConfig: {
                connect: true,
                step: 50,
                margin: 100,
                range: {
                    min: 0,
                    max: 1000
                }
            },
            toggleStates: [true, true, true, true, true],
            filterData: shopData
        };
    },
    computed: {
        priceRangeText: function() {
            return (
                '$' +
                parseInt(this.priceValues[0]) +
                ' — $' +
                parseInt(this.priceValues[1])
            );
        },
        priceFilterRoute: function() {
            let query = {};
            if (this.$route.query.page) {
                for (let key in this.$route.query) {
                    if (key !== 'page') {
                        query[key] = this.$route.query[key];
                    }
                }
            } else {
                query = { ...this.$route.query };
            }

            return {
                path: this.$route.path,
                query: {
                    ...query,
                    price_from: this.priceValues[0],
                    price_to: this.priceValues[1]
                }
            };
        }
    },
    created: function() {
        this.getVendors();
        this.getCategories();
        document
            .querySelector('body')
            .classList.remove('sidebar-filter-active');
        if (this.$route.query.price_from && this.$route.query.price_to) {
            this.loaded = false;
            this.priceValues = [
                this.$route.query.price_from,
                this.$route.query.price_to
            ];
            this.$nextTick(function() {
                this.loaded = true;
            });
        } else {
            this.loaded = false;
            this.$nextTick(function() {
                this.loaded = true;
            });
        }
    },
    methods: {
        getVendors() {
            Repository.get(`${publicApiUrl}/api/marketplace/vendors`)
                .then(response => {
                    this.vendors = response.data.data.vendors;
                })
                .catch(error => ({ error: JSON.stringify(error) }));
        },
        getCategories() {
            // Fetch categories from home-page endpoint instead
            Repository.get(`${publicApiUrl}/api/marketplace/home-page`)
                .then(response => {
                    this.categories = response.data.data.popular_categories || [];
                })
                .catch(error => ({ error: JSON.stringify(error) }));
        },
        cleanAll: function() {
            this.loaded = false;
            this.priceValues = [0, 1000];
            this.$nextTick(function() {
                this.orderBy = 'default';
                this.loaded = true;
                this.$router.push(this.$route.path);
            });
        },
        toggleSlide: function(index) {
            this.toggleStates = this.toggleStates.reduce((acc, cur, id) => {
                if (id == index) return [...acc, !cur];
                else return [...acc, cur];
            }, []);
        },
        sizeChecked: function(item) {
            return (
                this.$route.query.size &&
                this.$route.query.size.split(',').includes(item.slug)
            );
        },
        brandChecked: function(item) {
            return (
                this.$route.query.company_id &&
                this.$route.query.company_id
                    .split(',')
                    .includes(item.id.toString())
            );
        },
        categorySelected: function(item) {
            return (
                this.$route.query.category_id &&
                this.$route.query.category_id == item.id
            );
        },
        colorSelected: function(item) {
            return (
                this.$route.query.color &&
                this.$route.query.color.split(',').includes(item.color_name)
            );
        },
        setSizeFilter: function(item) {
            let query = {};
            if (this.$route.query.page) {
                for (let key in this.$route.query) {
                    if (key !== 'page') {
                        query[key] = this.$route.query[key];
                    }
                }
            } else {
                query = { ...this.$route.query };
            }

            if (!this.$route.query.size) {
                query = {
                    ...query,
                    size: item.slug
                };
            } else if (this.$route.query.size.split(',').includes(item.slug)) {
                query = {
                    ...query,
                    size: query.size
                        .split(',')
                        .filter(slug => slug !== item.slug)
                        .join(',')
                };
            } else {
                query = {
                    ...query,
                    size: [...query.size.split(','), item.slug].join(',')
                };
            }

            this.$router.push({
                path: this.$route.path,
                query: query
            });
        },
        setBrandFilter: function(item) {
    let query = { ...this.$route.query };
    
    if (!query.company_id) {
        // If no company_id exists, set it to the selected item's id
        query.company_id = item.id.toString();
    } else {
        const companyIdArray = query.company_id.split(',');

        if (companyIdArray.includes(item.id.toString())) {
            // If item.id is present, remove it
            query.company_id = companyIdArray
                .filter(id => id !== item.id.toString())
                .join(',');
        } else {
            // If item.id is not present, add it
            query.company_id = [...companyIdArray, item.id].join(',');
        }

        // If no company_id is left, remove it from the query
        if (query.company_id === '') {
            delete query.company_id;
        }
    }

    this.$router.replace({
        path: this.$route.path,
        query: query
    });
}
        // getColorUrl: function(item) {
        //     let query = {};

        //     if (!this.$route.query.color) {
        //         query = {
        //             ...this.$route.query,
        //             color: item.color_name
        //         };
        //     } else if (
        //         this.$route.query.color.split(',').includes(item.color_name)
        //     ) {
        //         query = {
        //             ...this.$route.query,
        //             color: this.$route.query.color
        //                 .split(',')
        //                 .filter(slug => slug !== item.color_name)
        //                 .join(',')
        //         };
        //     } else {
        //         query = {
        //             ...this.$route.query,
        //             color: [
        //                 ...this.$route.query.color.split(','),
        //                 item.color_name
        //             ].join(',')
        //         };
        //     }

        //     let temp = {};
        //     if (query.page) {
        //         for (let key in query) {
        //             if (key !== 'page') {
        //                 temp[key] = query[key];
        //             }
        //         }
        //     } else {
        //         temp = { ...query };
        //     }

        //     return {
        //         path: this.$route.path,
        //         query: temp
        //     };
        // }
    }
};
</script>
