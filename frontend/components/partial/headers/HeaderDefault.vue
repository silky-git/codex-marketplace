<template>
    <header class="header header-4 header-intro-clearance">
        <sticky-header>
            <div class="sticky-header">
                <div class="header-middle bg-grad">
                    <div :class="isFullwidth ? 'container-fluid' : 'container'">
                        <div class="header-left">
                            <button
                                class="mobile-menu-toggler"
                                @click="openMobileMenu"
                            >
                                <span class="sr-only">Toggle mobile menu</span>
                                <i class="icon-bars"></i>
                            </button>
                            <nuxt-link to="/" class="logo">
                                <img
                                    v-lazy="'./images/indeal-logo-white.png'"
                                    class="bg-transparent"
                                    alt="Indeal Logo"
                                    width="150"
                                    height="150"
                                />
                            </nuxt-link>
                        </div>
                        <div class="header-center">
                            <header-search></header-search>
                        </div>
                        <div class="header-right">
                            <!-- <compare-menu></compare-menu> -->
                            <wishlist-menu></wishlist-menu>
                            <cart-menu></cart-menu>
                            <messages-menu></messages-menu>
                            <profile-menu></profile-menu>
                        </div>
                    </div>
                </div>
                <div class="header-bottom ">
                    <div :class="isFullwidth ? 'container-fluid' : 'container'">
                        <div class="header-left">
                            <div class="dropdown category-dropdown">
                                <a
                                    href="javascript:;"
                                    class="dropdown-toggle mx-auto"
                                    title="Browse Categories"
                                >
                                    <span>
                                        {{ $t('Categories') }}
                                    </span>
                                    <i class="icon-angle-down"></i>
                                </a>
                                <div class="dropdown-menu">
                                    <nav class="side-nav">
                                        <ul class="menu-vertical sf-arrows">
                                            <li
                                                v-for="(category,
                                                index) in categories"
                                                :key="index"
                                                class="item-lead"
                                                :class="{
                                                    active:
                                                        $route.query.category ==
                                                        'electronics'
                                                }"
                                            >
                                                <nuxt-link
                                                    :to="{
                                                        path: '/pages/shop',
                                                        query: {
                                                            category_id:
                                                                category.id
                                                        }
                                                    }"
                                                    >{{
                                                        category.name
                                                    }}</nuxt-link
                                                >
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        </div>
                        <div class="header-center">
                            <main-menu></main-menu>
                        </div>
                        <div class="header-right">
                            <ul class="top-menu">
                                <li>
                                    <div class="header-dropdown">
                                        <a href="#">{{ $t('Language') }}</a>
                                        <div class="header-menu px-2">
                                            <ul>
                                                <li
                                                    @click="
                                                        changeLanguage('en')
                                                    "
                                                >
                                                    <img
                                                        src="../../../static/images/united-kingdom.png"
                                                        width="20"
                                                        alt=""
                                                    />
                                                    <span class="mx-2">
                                                        {{ $t('English') }}
                                                    </span>
                                                </li>
                                                <li
                                                    @click="
                                                        changeLanguage('ar')
                                                    "
                                                >
                                                    <img
                                                        src="../../../static/images/saudi-arabia.png"
                                                        alt=""
                                                        width="20"
                                                    />
                                                    <span class="mx-2">
                                                        {{ $t('Arabic') }}
                                                    </span>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </sticky-header>
    </header>
</template>
<script>
import CartMenu from '~/components/partial/headers/shared/CartMenu';
import CompareMenu from '~/components/partial/headers/shared/CompareMenu';
import WishlistMenu from '~/components/partial/headers/shared/WishlistMenu';
import MessagesMenu from '~/components/partial/headers/shared/MessagesMenu';
import MainMenu from '~/components/partial/headers/shared/MainMenu';
import HeaderSearch from '~/components/partial/headers/shared/HeaderSearch';
import StickyHeader from '~/components/elements/StickyHeader';
import Repository, {
    baseUrl,
    publicApiUrl
} from '~/repositories/repository.js';
import ProfileMenu from '~/components/partial/headers/shared/ProfileMenu.vue';
export default {
    components: {
        CartMenu,
        CompareMenu,
        WishlistMenu,
        MessagesMenu,
        MainMenu,
        HeaderSearch,
        StickyHeader,
        ProfileMenu
    },
    computed: {
        isFullwidth: function() {
            return this.$route.path.includes('fullwidth');
        }
    },
    data: function() {
        return {
            categories: []
        };
    },
    created() {
        this.getCategories();
    },
    methods: {
        changeLanguage(locale) {
            this.$i18n.locale = locale;
            localStorage.setItem('lang', locale);
        },
        getCategories() {
            Repository.get(`${publicApiUrl}/api/marketplace/home-page`)
                .then(response => {
                    this.categories =
                        response.data.data.popular_categories || [];
                })
                .catch(error => ({ error: JSON.stringify(error) }));
        },
        openSignInModal: function() {
            this.$modal.show(
                () => import('~/components/elements/modals/SignInModal'),
                {},
                { width: '575', height: 'auto', adaptive: true }
            );
        },
        openMobileMenu: function() {
            document.querySelector('body').classList.add('mmenu-active');
        }
    }
};
</script>
