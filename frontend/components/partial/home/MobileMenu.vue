<template>
    <div class="mobile-menu-container">
        <div class="mobile-menu-wrapper">
            <span class="mobile-menu-close" @click="hideMobileMenu">
                <i class="icon-close"></i>
            </span>
            <form action="#" method="get" class="mobile-search" @submit.prevent="submitSearchForm">
                <label for="mobile-search" class="sr-only">Search</label>
                <input
                    type="text"
                    class="form-control"
                    name="mobile-search"
                    id="mobile-search"
                    v-model="keyword"
                    placeholder="Search product ..."
                    required
                />
                <button class="btn btn-primary" type="submit">
                    <i class="icon-search"></i>
                </button>
            </form>
            <tabs class="nav-pills-mobile text-center" :data="tabsData"></tabs>
            <div class="tab-content">
                <div class="tab-pane fade show active" id="mobile-nav">
                    <nav class="mobile-nav">
                        <ul class="mobile-menu">
                            <li class="active">
                                <nuxt-link to="/" class="sf-with-ul">{{ $t('Home') }}</nuxt-link>

                                
                            </li>
                            <li>
                                <nuxt-link to="/pages/shop">{{ $t('Store') }}</nuxt-link>
                            </li>
                            <li>
                                <nuxt-link
                                    to="/product/dark-yellow-lace-cut-out-swing-dress"
                                    class="sf-with-ul"
                                >{{ $t('Products') }}</nuxt-link>
                            </li>
                            <li>
                                <nuxt-link to="/pages/contact" class="sf-with-ul">{{ $t('Contact') }}</nuxt-link>
                            </li>
                        </ul>
                    </nav>
                </div>
                <div class="tab-pane fade" id="mobile-categories">
                    <nav class="mobile-cats-nav">
                        <ul class="mobile-cats-menu">
                            <li class="item-cats-lead">
                                <nuxt-link
                                    :to="'/pages/shop?category=electronics'"
                                >Electronics</nuxt-link>
                            </li>
                            <li class="item-cats-lead">
                                <nuxt-link :to="'/pages/shop?category=gift-idea'">Gift Ideas</nuxt-link>
                            </li>
                            <li>
                                <nuxt-link :to="'/pages/shop?category=beds'">Beds</nuxt-link>
                            </li>
                            <li>
                                <nuxt-link :to="'/pages/shop?category=lighting'">Lighting</nuxt-link>
                            </li>
                            <li>
                                <nuxt-link
                                    :to="'/pages/shop?category=sofas-and-sleeper-sofas'"
                                >Sofas & Sleeper sofas</nuxt-link>
                            </li>
                            <li>
                                <nuxt-link :to="'/pages/shop?category=storage'">Storage</nuxt-link>
                            </li>
                            <li>
                                <nuxt-link
                                    :to="'/pages/shop?category=armchairs-and-chaises'"
                                >Armchairs & Chaises</nuxt-link>
                            </li>
                            <li>
                                <nuxt-link
                                    :to="'/pages/shop?category=decoration'"
                                >Decoration</nuxt-link>
                            </li>
                            <li>
                                <nuxt-link
                                    :to="'/pages/shop?category=kitchen-cabinets'"
                                >Kitchen Cabinets</nuxt-link>
                            </li>
                            <li>
                                <nuxt-link
                                    :to="'/pages/shop?category=coffee-and-tables'"
                                >Coffee & Tables</nuxt-link>
                            </li>
                            <li>
                                <nuxt-link
                                    :to="'/pages/shop?category=furniture'"
                                >Outdoor Furniture</nuxt-link>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import Tabs from '~/components/elements/Tabs';
import { mobileMenu } from '~/utilities/common.js';
export default {
    components: {
        Tabs
    },
    data: function() {
        return {
            tabsData: [
                {
                    id: 'mobile-nav',
                    title: 'MENU',
                    active: true
                },
                {
                    id: 'mobile-categories',
                    title: 'CATEGORIES'
                }
            ],
            keyword: ''
        };
    },
    mounted: function() {
        mobileMenu();
    },
    methods: {
        hideMobileMenu: function() {
            document.querySelector('body').classList.remove('mmenu-active');
        },
        submitSearchForm: function() {
            this.hideMobileMenu();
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