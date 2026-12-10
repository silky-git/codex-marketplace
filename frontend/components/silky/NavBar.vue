<template>
    <nav class="navbar">
        <div class="container-index navbar__inner">
            <!-- Hamburger Button (mobile only) -->
            <button
                class="hamburger"
                @click="menuOpen = !menuOpen"
                :title="t('menu')"
            >
                <i v-if="!menuOpen" class="icon-bars"></i>
                <i v-else class="icon-times"></i>
            </button>

            <!-- Header Actions (visible on larger screens) -->
            <div class="navbar__actions">
                <button
                    v-if="!isLoggedInVendor"
                    class="seller-btn"
                    @click="handleSellOnIndeal"
                    :title="t('becomeSeller')"
                >
                    {{ t('becomeSeller') || 'Become a Seller' }}
                </button>
                <div class="lang-dropdown-container">
                    <button
                        class="iconbtn lang-toggle"
                        @click="showLangDropdown = !showLangDropdown"
                        :title="t('language')"
                    >
                        <svg
                            width="1em"
                            height="1em"
                            viewBox="0 0 24 24"
                            fill="currentColor"
                            class="lang-icon"
                        >
                            <circle
                                cx="12"
                                cy="12"
                                r="10"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                            />
                            <path
                                d="M2 12h20"
                                stroke="currentColor"
                                stroke-width="2"
                            />
                            <path
                                d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"
                                stroke="currentColor"
                                stroke-width="2"
                                fill="none"
                            />
                        </svg>
                    </button>
                    <div v-if="showLangDropdown" class="lang-dropdown-menu">
                        <button
                            class="lang-option"
                            :class="{ active: $i18n.locale === 'en' }"
                            @click="setLocale('en')"
                        >
                            English
                        </button>
                        <button
                            class="lang-option"
                            :class="{ active: $i18n.locale === 'ar' }"
                            @click="setLocale('ar')"
                        >
                            العربية
                        </button>
                    </div>
                </div>
                <nuxt-link
                    class="iconbtn"
                    to="/shop/wishlist"
                    :title="t('wishlist')"
                >
                    <i class="icon-heart-o"></i>
                    <span class="badge" v-if="wishlistCount">{{
                        wishlistCount
                    }}</span>
                </nuxt-link>
                <nuxt-link class="iconbtn" to="/pages/cart" :title="t('cart')">
                    <i class="icon-shopping-cart"></i>
                    <span class="badge" v-if="cartCount">{{ cartCount }}</span>
                </nuxt-link>
                <nuxt-link
                    class="iconbtn"
                    to="/messages"
                    :title="t('messages')"
                >
                    <i class="icon-envelope"></i>
                </nuxt-link>
                <div class="profile-dropdown-container">
                    <nuxt-link
                        v-if="isLoggedIn"
                        class="iconbtn"
                        to="/pages/profile"
                        :title="t('profile')"
                    >
                        <i class="icon-user"></i>
                    </nuxt-link>
                    <button
                        v-else
                        class="iconbtn profile-toggle"
                        :title="t('profile')"
                    >
                        <i class="icon-user"></i>
                    </button>
                    <div v-if="!isLoggedIn" class="profile-dropdown-menu">
                        <a href="/pages/login" class="profile-option">
                            {{ t('login.title') || 'Sign In' }}
                        </a>
                        <a
                            :href="signupUrl"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="profile-option"
                        >
                            {{ t('signUp') || 'Sign Up' }}
                        </a>
                    </div>
                </div>
                <button
                    class="location-btn"
                    @click="showLocationModal = true"
                    :title="locationTooltip"
                >
                    <i class="icon-map-marker"></i>
                </button>
            </div>

            <!-- Location Modal -->
            <div
                v-if="showLocationModal"
                class="modal-overlay"
                @click="showLocationModal = false"
            >
                <div class="modal-content" @click.stop>
                    <button
                        class="modal-close"
                        @click="showLocationModal = false"
                    >
                        &times;
                    </button>
                    <h2 class="modal-title">
                        📍 {{ t('location.yourLocation') }}
                    </h2>
                    <div class="location-details">
                        <div v-if="fullAddress" class="address-info">
                            <p
                                v-if="fullAddress.display_name"
                                class="address-full"
                            >
                                {{ fullAddress.display_name }}
                            </p>
                            <p v-if="locationName" class="address-main">
                                <strong>{{ locationName }}</strong>
                            </p>

                            <div class="address-fields">
                                <div class="field" v-if="fullAddress.address">
                                    <span class="label">City:</span>
                                    <span class="value">{{
                                        fullAddress.address.city ||
                                            fullAddress.address.town ||
                                            fullAddress.address.village ||
                                            'N/A'
                                    }}</span>
                                </div>
                                <div class="field" v-if="fullAddress.address">
                                    <span class="label">State:</span>
                                    <span class="value">{{
                                        fullAddress.address.state || 'N/A'
                                    }}</span>
                                </div>
                                <div class="field" v-if="fullAddress.address">
                                    <span class="label">Country:</span>
                                    <span class="value">{{
                                        fullAddress.address.country || 'N/A'
                                    }}</span>
                                </div>
                                <div class="field coordinates">
                                    <span class="label">Coordinates:</span>
                                    <span class="value"
                                        >{{ latitude.toFixed(6) }},
                                        {{ longitude.toFixed(6) }}</span
                                    >
                                </div>
                            </div>
                        </div>
                        <div v-else class="loading">
                            {{ t('location.loading') || 'Loading...' }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigation Links -->
            <div
                class="navlinks"
                :class="{ open: menuOpen }"
                ref="navlinksContainer"
            >
                <nuxt-link
                    class="nav-home"
                    :class="{ active: isActive('/') }"
                    to="/"
                    @click="menuOpen = false"
                    >{{ t('home') }}</nuxt-link
                >
                <div
                    class="dropdown"
                    @mouseenter="openDropdown"
                    @mouseleave="closeDropdown"
                    ref="categoriesDropdown"
                >
                    <button
                        class="dropdown-toggle"
                        :class="{
                            active:
                                categoriesDropdownOpen ||
                                isActive('/pages/categories')
                        }"
                        type="button"
                        ref="dropdownToggle"
                    >
                        <i class="icon-bars"></i>
                        {{ t('Categories') }}
                    </button>
                    <teleport to="body">
                        <div
                            v-if="categoriesDropdownOpen"
                            class="dropdown-menu-wrapper"
                            :style="dropdownMenuPosition"
                            @mouseenter="openDropdown"
                            @mouseleave="closeDropdown"
                        >
                            <div class="dropdown-menu" ref="dropdownMenu">
                                <div
                                    v-for="(category, index) in categories"
                                    :key="index"
                                    class="dropdown-item-wrapper"
                                    @mouseenter="
                                        updateSubmenuPosition(
                                            $event,
                                            category.id
                                        )
                                    "
                                    @mouseleave="clearSubmenu"
                                >
                                    <nuxt-link
                                        :to="
                                            `/pages/shop?category_id=${category.id}`
                                        "
                                        class="dropdown-item"
                                        @click.stop="closeDropdown"
                                    >
                                        {{ category.name }}
                                        <i
                                            v-if="
                                                category.children &&
                                                    category.children.length
                                            "
                                            class="icon-angle-right"
                                        ></i>
                                    </nuxt-link>
                                </div>
                            </div>
                            <!-- Render submenu outside the scrolling container -->
                            <div
                                v-if="
                                    hoveredCategory !== null && submenuPosition
                                "
                                class="submenu"
                                :style="submenuPosition"
                                @mouseenter="keepSubmenuOpen"
                                @mouseleave="closeDropdown"
                            >
                                <template
                                    v-for="(category, index) in categories"
                                >
                                    <template
                                        v-if="
                                            category.id === hoveredCategory &&
                                                category.children &&
                                                category.children.length
                                        "
                                    >
                                        <nuxt-link
                                            v-for="(subcat,
                                            subIndex) in category.children"
                                            :key="`${index}-${subIndex}`"
                                            :to="
                                                `/pages/shop?category_id=${subcat.id}`
                                            "
                                            class="submenu-item"
                                            @click.stop="closeDropdown"
                                        >
                                            {{ subcat.name }}
                                        </nuxt-link>
                                    </template>
                                </template>
                            </div>
                        </div>
                    </teleport>
                </div>

                <!-- Dynamic nav items (visible) -->
                <template v-for="(item, idx) in navItems">
                    <nuxt-link
                        v-if="!item.external"
                        v-show="idx < visibleNavCount || isMobile"
                        :key="item.key"
                        class="nav-item"
                        :class="{ active: isActive(item.to) }"
                        :to="item.to"
                        @click="menuOpen = false"
                        >{{ item.label }}</nuxt-link
                    >
                    <a
                        v-else
                        v-show="idx < visibleNavCount || isMobile"
                        :key="'ext-' + item.key"
                        class="nav-item"
                        :href="item.href"
                        target="_blank"
                        rel="noopener noreferrer"
                        @click="menuOpen = false"
                        >{{ item.label }}</a
                    >
                </template>

                <!-- More (overflow) dropdown — desktop only -->
                <div
                    v-if="overflowNavItems.length > 0 && !isMobile"
                    class="more-dropdown"
                    @mouseenter="openMoreMenu"
                    @mouseleave="closeMoreMenu"
                >
                    <button
                        class="more-btn"
                        @click="showMoreMenu = !showMoreMenu"
                    >
                        <svg
                            width="20"
                            height="20"
                            viewBox="0 0 20 20"
                            fill="currentColor"
                        >
                            <circle cx="4" cy="10" r="2" />
                            <circle cx="10" cy="10" r="2" />
                            <circle cx="16" cy="10" r="2" />
                        </svg>
                    </button>
                    <div v-show="showMoreMenu" class="more-dropdown-menu">
                        <template v-for="item in overflowNavItems">
                            <nuxt-link
                                v-if="!item.external"
                                :key="'more-' + item.key"
                                class="more-dropdown-item"
                                :class="{ active: isActive(item.to) }"
                                :to="item.to"
                                @click="
                                    showMoreMenu = false;
                                    menuOpen = false;
                                "
                                >{{ item.label }}</nuxt-link
                            >
                            <a
                                v-else
                                :key="'more-ext-' + item.key"
                                class="more-dropdown-item"
                                :href="item.href"
                                target="_blank"
                                rel="noopener noreferrer"
                                @click="showMoreMenu = false"
                                >{{ item.label }}</a
                            >
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</template>

<script>
import { mapGetters, mapState } from 'vuex';
import { publicApiUrl } from '~/repositories/repository';

export default {
    name: 'NavBar',
    data() {
        return {
            menuOpen: false,
            categoriesDropdownOpen: false,
            closeTimeout: null,
            hoveredCategory: null,
            submenuPosition: null,
            submenuTimeout: null,
            locationName: '',
            fullAddress: null,
            showLocationModal: false,
            showLangDropdown: false,
            visibleNavCount: 999,
            showMoreMenu: false,
            moreMenuTimeout: null,
            isMobile: true,
            navItemWidths: []
        };
    },
    computed: {
        ...mapGetters('categories', ['categories']),
        ...mapGetters('wishlist2', {
            wishlistCount: 'getQty'
        }),
        ...mapGetters('cart', {
            cartCount: 'getQty'
        }),
        ...mapState('geolocation', ['latitude', 'longitude']),
        signupUrl() {
            return `${publicApiUrl}/marketplace/auth/signup`;
        },
        navItems() {
            const items = [
                { key: 'shop', label: this.t('shop'), to: '/pages/shop' },
                {
                    key: 'raw',
                    label: this.t('rawMaterials'),
                    to: '/pages/raw-materials'
                },
                {
                    key: 'services',
                    label: this.t('addedServices'),
                    to: '/pages/added-services'
                },
                {
                    key: 'saudi',
                    label: this.t('madeInSaudi'),
                    to: '/pages/made-in-saudi'
                },
                {
                    key: 'vendors',
                    label: this.t('vendors'),
                    to: '/pages/vendors'
                },
                ...(this.isLoggedIn
                    ? [{ key: 'rfq', label: this.t('rfq'), to: '/pages/rfq' }]
                    : []),
                {
                    key: 'contact',
                    label: this.t('Contact'),
                    to: '/pages/contact'
                },
                ...(this.isLoggedIn
                    ? [
                          {
                              key: 'messages',
                              label: this.t('Messages'),
                              to: '/messages'
                          }
                      ]
                    : []),
                ...(this.isLoggedIn
                    ? [
                          {
                              key: 'orders',
                              label: this.t('ecommerce.orders'),
                              to: '/pages/orders'
                          }
                      ]
                    : []),
                ...(this.isLoggedInVendor
                    ? [
                          {
                              key: 'vendorhub',
                              label: this.t('vendorHub'),
                              to: '/vendor-hub'
                          }
                      ]
                    : [])
            ];
            return items;
        },
        visibleNavItems() {
            return this.navItems.slice(0, this.visibleNavCount);
        },
        overflowNavItems() {
            if (this.visibleNavCount >= this.navItems.length) return [];
            return this.navItems.slice(this.visibleNavCount);
        },
        isLoggedIn() {
            return !!this.$store.state.login.token;
        },
        isLoggedInBusiness() {
            return (
                this.$store.state.login.token &&
                localStorage.getItem('companyType') === 'business'
            );
        },
        isLoggedInVendor() {
            // Check if user is logged in (has token) AND is a vendor (companyType === 'vendor')
            return (
                this.$store.state.login.token &&
                localStorage.getItem('companyType') === 'vendor'
            );
        },
        locationTooltip() {
            if (this.locationName) {
                return `📍 ${this.locationName}`;
            }
            return 'Location';
        },
        dropdownMenuPosition() {
            if (!this.$refs.dropdownToggle) {
                return {};
            }
            try {
                const rect = this.$refs.dropdownToggle.getBoundingClientRect();
                const viewportWidth = window.innerWidth;
                const dropdownWidth = 280; // max dropdown width

                // Calculate left position, ensuring it doesn't overflow viewport
                let left = rect.left;
                if (left + dropdownWidth > viewportWidth) {
                    left = Math.max(10, viewportWidth - dropdownWidth - 10);
                }

                return {
                    position: 'fixed',
                    top: '150px',
                    left: left + 'px',
                    zIndex: 9999
                };
            } catch (e) {
                return {};
            }
        }
    },
    watch: {
        categoriesDropdownOpen(newVal) {
            if (newVal) {
                this.$nextTick(() => {
                    this.$forceUpdate();
                });
            }
        }
    },
    mounted() {
        this.$store.dispatch('categories/fetchCategories').then(() => {
            console.log(
                'Categories structure:',
                JSON.stringify(this.categories.slice(0, 2), null, 2)
            );
        });

        this.fetchLocationName();
        this.handleClickOutside = this.handleClickOutside.bind(this);
        document.addEventListener('click', this.handleClickOutside);

        // Overflow menu: measure and calculate on mount
        this.isMobile = window.innerWidth < 768;
        this.$nextTick(() => {
            this.calculateVisibleItems();
        });
        this._resizeHandler = () => {
            this.showMoreMenu = false;
            this.calculateVisibleItems();
        };
        window.addEventListener('resize', this._resizeHandler);
    },
    beforeDestroy() {
        // Remove click outside listener
        document.removeEventListener('click', this.handleClickOutside);
        if (this.closeTimeout) {
            clearTimeout(this.closeTimeout);
        }
        window.removeEventListener('resize', this._resizeHandler);
        if (this.moreMenuTimeout) {
            clearTimeout(this.moreMenuTimeout);
        }
    },
    methods: {
        t(key) {
            return this.$i18n.t(key) || key;
        },
        isActive(path) {
            return this.$route.path === path;
        },
        handleSellOnIndeal() {
            if (!this.isLoggedIn) {
                this.$router.push(
                    this.localePath('/pages/vendor-account-register')
                );
            } else if (this.isLoggedInBusiness) {
                this.$router.push(this.localePath('/pages/vendor-register'));
            }
        },
        setLocale(newLocale) {
            const langMap = {
                en: 'en-GB',
                ar: 'ar-SA'
            };
            this.$i18n.locale = newLocale;
            localStorage.setItem('lang', langMap[newLocale] || 'en-GB');
            this.showLangDropdown = false;
            window.location.reload();
        },
        logout() {
            this.$store.commit('login/setToken', null);
            localStorage.removeItem('token');
            localStorage.removeItem('companyType');
            this.$router.push(this.localePath('/'));
        },
        async fetchLocationName() {
            const latitude = this.$store.state.geolocation.latitude;
            const longitude = this.$store.state.geolocation.longitude;
            if (!latitude || !longitude) return;

            try {
                // Fetch location in English
                const responseEn = await fetch(
                    `https://geocode.maps.co/reverse?lat=${latitude}&lon=${longitude}&api_key=6957899bd2ea3300548229njl77029a&accept-language=en`
                );
                const dataEn = await responseEn.json();
                if (dataEn.address) {
                    const {
                        city,
                        town,
                        village,
                        county,
                        state,
                        country
                    } = dataEn.address;
                    this.locationName =
                        city ||
                        town ||
                        village ||
                        county ||
                        `${state}, ${country}` ||
                        'Unknown Location';
                    this.fullAddress = dataEn;
                }
            } catch (error) {
                console.error('Failed to fetch location name:', error);
                this.locationName = `${latitude.toFixed(
                    4
                )}, ${longitude.toFixed(4)}`;
            }
        },
        toggleCategoriesDropdown() {
            this.categoriesDropdownOpen = !this.categoriesDropdownOpen;
        },
        openDropdown() {
            if (this.closeTimeout) {
                clearTimeout(this.closeTimeout);
                this.closeTimeout = null;
            }
            this.categoriesDropdownOpen = true;
        },
        closeDropdown() {
            this.closeTimeout = setTimeout(() => {
                this.categoriesDropdownOpen = false;
                this.hoveredCategory = null;
                this.submenuPosition = null;
            }, 100);
        },
        updateSubmenuPosition(event, categoryId) {
            // Clear any pending submenu close timeout
            if (this.submenuTimeout) {
                clearTimeout(this.submenuTimeout);
                this.submenuTimeout = null;
            }

            const itemElement = event.currentTarget;
            const rect = itemElement.getBoundingClientRect();
            const viewportWidth = window.innerWidth;
            const submenuWidth = 240; // submenu min-width

            this.hoveredCategory = categoryId;

            // Calculate submenu position
            let left = rect.right + 8;
            let positionRight = false;

            // Check if submenu would overflow viewport on the right
            if (left + submenuWidth > viewportWidth - 10) {
                // Position submenu on the left side instead
                left = rect.left - submenuWidth - 8;
                positionRight = false;

                // If still overflows on left, position inside viewport
                if (left < 10) {
                    left = Math.max(10, viewportWidth - submenuWidth - 10);
                }
            }

            this.submenuPosition = {
                top: `${rect.top}px`,
                left: `${left}px`
            };
        },
        clearSubmenu() {
            this.submenuTimeout = setTimeout(() => {
                this.hoveredCategory = null;
                this.submenuPosition = null;
            }, 150);
        },
        keepSubmenuOpen() {
            if (this.submenuTimeout) {
                clearTimeout(this.submenuTimeout);
                this.submenuTimeout = null;
            }
            this.openDropdown();
        },
        handleClickOutside(e) {
            if (!this.$el) return;
            const dropdown = this.$el.querySelector('.dropdown');
            if (dropdown && !dropdown.contains(e.target)) {
                this.categoriesDropdownOpen = false;
            }
            // Close more menu on outside click
            const moreDrop = this.$el.querySelector('.more-dropdown');
            if (moreDrop && !moreDrop.contains(e.target)) {
                this.showMoreMenu = false;
            }
        },
        openMoreMenu() {
            if (this.moreMenuTimeout) {
                clearTimeout(this.moreMenuTimeout);
                this.moreMenuTimeout = null;
            }
            this.showMoreMenu = true;
        },
        closeMoreMenu() {
            this.moreMenuTimeout = setTimeout(() => {
                this.showMoreMenu = false;
            }, 300);
        },
        calculateVisibleItems() {
            this.isMobile = window.innerWidth < 768;
            if (this.isMobile) {
                this.visibleNavCount = this.navItems.length;
                return;
            }

            // Temporarily show all items so we can measure
            this.visibleNavCount = this.navItems.length;

            this.$nextTick(() => {
                const container = this.$refs.navlinksContainer;
                if (!container) return;

                const containerWidth = container.offsetWidth;
                const style = getComputedStyle(container);
                const gap =
                    parseFloat(style.gap) || parseFloat(style.columnGap) || 4;

                // Measure fixed elements: Home + Categories dropdown
                const homeEl = container.querySelector('.nav-home');
                const catEl = container.querySelector('.dropdown');
                let fixedWidth = 0;
                if (homeEl) fixedWidth += homeEl.offsetWidth + gap;
                if (catEl) fixedWidth += catEl.offsetWidth + gap;

                // Measure each nav item
                const navItemEls = container.querySelectorAll('.nav-item');
                const moreButtonWidth = 48 + gap;
                let usedWidth = fixedWidth;
                let count = 0;
                const totalItems = navItemEls.length;

                for (let i = 0; i < totalItems; i++) {
                    const itemWidth = navItemEls[i].offsetWidth + gap;
                    const isLast = i === totalItems - 1;

                    if (isLast) {
                        // Last item: check if ALL items fit (no more button needed)
                        if (usedWidth + itemWidth <= containerWidth) {
                            count = totalItems;
                        }
                        break;
                    }

                    // Not last: reserve space for the more button
                    if (
                        usedWidth + itemWidth + moreButtonWidth >
                        containerWidth
                    ) {
                        break;
                    }
                    usedWidth += itemWidth;
                    count++;
                }

                this.visibleNavCount = Math.max(count, 1);
            });
        }
    }
};
</script>

<style scoped>
.navbar {
    background: #ffffff;
    border-bottom: 1px solid #e5e7eb;
    position: relative;
    z-index: 100;
    width: 100%;
    max-width: 100vw;
    overflow: visible;
}

.navbar__inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 6px;
    padding-left: 8px;
    padding-right: 8px;
    flex-wrap: wrap;
    row-gap: 8px;
    z-index: 7;
    width: 100%;
    max-width: 100%;
    box-sizing: border-box;

    @media (min-width: 480px) {
        gap: 8px;
        padding-left: 8px;
        padding-right: 8px;
    }

    @media (min-width: 576px) {
        gap: 8px;
        padding-left: 10px;
        padding-right: 10px;
    }

    @media (min-width: 768px) {
        gap: 8px;
        padding-left: 12px;
        padding-right: 12px;
        flex-wrap: nowrap;
    }

    @media (min-width: 992px) {
        gap: 10px;
    }

    @media (min-width: 1200px) {
        gap: 12px;
    }
}

/* Hamburger Button */
.hamburger {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    background: none;
    border: none;
    cursor: pointer;
    padding: 0;
    order: -1;
    transition: all 0.3s ease;
    font-size: 18px;
    color: #111827;

    @media (min-width: 768px) {
        display: none;
    }
}

.hamburger:hover {
    opacity: 0.7;
}

.navlinks {
    display: none;
    flex-direction: column;
    gap: 6px;
    align-items: stretch;
    order: 3;
    width: 100%;
    padding: 8px 0;
    background: #ffffff;
    border-top: 1px solid #e5e7eb;
    margin: 8px -8px -8px -8px;

    @media (min-width: 480px) {
        gap: 7px;
    }

    @media (min-width: 576px) {
        gap: 8px;
    }

    @media (min-width: 768px) {
        display: flex;
        flex-direction: row;
        gap: 4px;
        align-items: center;
        order: 1;
        width: auto;
        flex: 1 1 0;
        min-width: 0;
        padding: 0;
        background: none;
        border: none;
        margin: 0;
        overflow: visible;
    }

    @media (min-width: 992px) {
        gap: 6px;
    }

    @media (min-width: 1200px) {
        gap: 10px;
    }
}

.navlinks.open {
    display: flex;

    @media (min-width: 768px) {
        display: flex;
    }
}

.navlinks a {
    padding: 8px 4px;
    border-radius: 6px;
    color: #111827;
    font-weight: 600;
    font-size: 13px;
    text-decoration: none;
    transition: background 0.2s;
    white-space: nowrap;
    flex-shrink: 0;

    @media (min-width: 480px) {
        padding: 8px 5px;
        font-size: 13px;
    }

    @media (min-width: 576px) {
        padding: 9px 6px;
        font-size: 13px;
    }

    @media (min-width: 768px) {
        padding: 8px 10px;
        font-size: 13px;
    }

    @media (min-width: 992px) {
        padding: 10px 12px;
        font-size: 13px;
    }

    @media (min-width: 1200px) {
        padding: 10px 14px;
        font-size: 14px;
    }
}

.navlinks a.active {
    background: #f3f4f6;
}

.navlinks a:hover {
    background: #f3f4f6;
}

/* Dropdown Styles */
.dropdown {
    position: relative;
    display: flex;
    align-items: center;
    z-index: 100;

    @media (min-width: 768px) {
        align-items: stretch;
    }
}

.dropdown-toggle {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 10px 14px;
    background: #29265f;
    border: none;
    border-radius: 8px;
    color: #ffffff;
    font-weight: 700;
    font-size: 12px;
    text-transform: uppercase;
    cursor: pointer;
    transition: background 0.2s, color 0.2s;
    white-space: nowrap;
    flex-shrink: 0;

    @media (min-width: 480px) {
        padding: 10px 16px;
        font-size: 12px;
    }

    @media (min-width: 576px) {
        padding: 12px 18px;
        font-size: 13px;
    }

    @media (min-width: 768px) {
        padding: 12px 20px;
        font-size: 13px;
        gap: 8px;
    }

    @media (min-width: 992px) {
        padding: 12px 24px;
        font-size: 14px;
    }

    i {
        font-size: 16px;
    }

    &.active {
        background: #0f1f3f;
    }

    &:hover {
        background: #0f1f3f;
    }
}

.dropdown-toggle::after {
    display: none !important;
}

.dropdown-menu {
    display: block !important;
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    min-width: 250px;
    overflow-y: auto;
    max-height: 500px;
    padding: 8px 0;
    pointer-events: auto !important;

    @media (min-width: 768px) {
        min-width: 280px;
    }
}

.dropdown-item-wrapper {
    position: static;
}

.dropdown-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 16px;
    color: #111827;
    text-decoration: none;
    font-size: 13px;
    transition: background 0.2s, color 0.2s;
    font-weight: 500;
    pointer-events: auto;
    cursor: pointer;
    border-left: 3px solid transparent;

    @media (min-width: 768px) {
        font-size: 14px;
    }

    @media (min-width: 992px) {
        font-size: 14px;
    }

    i {
        font-size: 14px;
        color: #9ca3af;
        margin-left: 8px;
    }

    &:hover {
        background: #f3f4f6;
        color: #1a2d5e;
        border-left-color: #1a2d5e;
    }
}

[dir='rtl'] .dropdown-item i {
    transform: scaleX(-1);
}

.submenu {
    position: fixed;
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    min-width: 240px;
    max-height: 500px;
    overflow-y: auto;
    padding: 8px 0;
    z-index: 10002;
    pointer-events: auto;
}

.submenu-item {
    display: block;
    padding: 10px 16px;
    color: #4b5563;
    text-decoration: none;
    font-size: 13px;
    transition: background 0.2s, color 0.2s;
    font-weight: 400;
    cursor: pointer;

    @media (min-width: 768px) {
        font-size: 13px;
    }

    &:hover {
        background: #f3f4f6;
        color: #1a2d5e;
    }
}

/* Navbar Actions */
.navbar__actions {
    display: flex;
    gap: 3px;
    align-items: center;
    flex-shrink: 1;
    margin-left: auto;
    flex-wrap: wrap;
    min-width: 0;

    @media (min-width: 576px) {
        display: none;
    }
}

.iconbtn {
    position: relative;
    width: 28px;
    height: 28px;
    border-radius: 6px;
    border: 1px solid rgba(41, 38, 95, 0.22);
    background: rgba(41, 38, 95, 0.08);
    color: #29265f;
    display: grid;
    place-items: center;
    cursor: pointer;
    text-decoration: none;
    font-size: 12px;
    transition: background 0.2s;
    flex-shrink: 0;

    @media (min-width: 480px) {
        width: 30px;
        height: 30px;
        font-size: 13px;
    }

    @media (min-width: 576px) {
        width: 32px;
        height: 32px;
        font-size: 14px;
    }

    @media (min-width: 768px) {
        width: 36px;
        height: 36px;
        font-size: 16px;
    }

    @media (min-width: 992px) {
        width: 40px;
        height: 40px;
        font-size: 18px;
    }
}

.iconbtn:hover {
    background: rgba(41, 38, 95, 0.14);
}

.location-btn {
    position: relative;
    width: 28px;
    height: 28px;
    border-radius: 6px;
    border: 1px solid rgba(41, 38, 95, 0.22);
    background: rgba(41, 38, 95, 0.08);
    color: #29265f;
    display: grid;
    place-items: center;
    cursor: pointer;
    text-decoration: none;
    font-size: 12px;
    transition: background 0.2s;
    flex-shrink: 0;
    padding: 0;

    @media (min-width: 480px) {
        width: 30px;
        height: 30px;
        font-size: 13px;
    }

    @media (min-width: 576px) {
        width: 32px;
        height: 32px;
        font-size: 14px;
    }

    @media (min-width: 768px) {
        width: 36px;
        height: 36px;
        font-size: 16px;
    }

    @media (min-width: 992px) {
        width: 40px;
        height: 40px;
        font-size: 18px;
    }
}

.location-btn:hover {
    background: rgba(41, 38, 95, 0.14);
}

.seller-btn {
    height: 28px;
    padding: 0 12px;
    border-radius: 6px;
    border: 1px solid rgba(41, 38, 95, 0.22);
    background: rgba(41, 38, 95, 0.08);
    color: #29265f;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    text-decoration: none;
    font-size: 11px;
    font-weight: 600;
    transition: background 0.2s;
    flex-shrink: 0;
    white-space: nowrap;

    @media (min-width: 480px) {
        height: 30px;
        padding: 0 14px;
        font-size: 11.5px;
    }

    @media (min-width: 576px) {
        height: 32px;
        padding: 0 16px;
        font-size: 12px;
    }

    @media (min-width: 768px) {
        height: 36px;
        padding: 0 18px;
        font-size: 13px;
    }

    @media (min-width: 992px) {
        height: 40px;
        padding: 0 20px;
        font-size: 14px;
    }
}

.seller-btn:hover {
    background: rgba(41, 38, 95, 0.14);
}

.auth-btn {
    padding: 8px 12px;
    border-radius: 6px;
    border: 1px solid rgba(41, 38, 95, 0.22);
    color: #29265f;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    text-decoration: none;
    font-size: 11px;
    font-weight: 600;
    transition: all 0.2s;
    flex-shrink: 0;
    white-space: nowrap;

    @media (min-width: 480px) {
        padding: 8px 14px;
        font-size: 11.5px;
    }

    @media (min-width: 576px) {
        padding: 9px 16px;
        font-size: 12px;
    }

    @media (min-width: 768px) {
        padding: 10px 18px;
        font-size: 13px;
    }

    @media (min-width: 992px) {
        padding: 10px 20px;
        font-size: 14px;
    }
}

.signin-btn {
    background: rgba(41, 38, 95, 0.08);
}

.signin-btn:hover {
    background: rgba(41, 38, 95, 0.14);
}

.signup-btn {
    background: rgba(41, 38, 95, 0.08);
}

.signup-btn:hover {
    background: rgba(41, 38, 95, 0.14);
}

.lang-dropdown-container {
    position: relative;
}

.profile-dropdown-container {
    position: relative;
}

.profile-dropdown-menu {
    position: absolute;
    top: calc(100% + 8px);
    right: calc(50% - 70px);
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
    z-index: 1000;
    min-width: 140px;
    overflow: hidden;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.2s ease, visibility 0.2s ease;
    transition-delay: 0.3s;
}

.profile-dropdown-container:hover .profile-dropdown-menu,
.profile-dropdown-menu:hover {
    opacity: 1;
    visibility: visible;
    transition-delay: 0s;
}

.profile-option {
    display: block;
    width: 100%;
    padding: 12px 16px;
    border: none;
    background: none;
    color: #111827;
    font-size: 14px;
    font-weight: 500;
    text-align: left;
    cursor: pointer;
    transition: background 0.2s, color 0.2s;
    font-family: inherit;
    text-decoration: none;

    &:hover {
        background: #f3f4f6;
        color: #0324a5;
    }
}

.lang-toggle {
    position: relative;
    width: 28px;
    height: 28px;
    border-radius: 6px;
    border: 1px solid rgba(41, 38, 95, 0.22);
    background: rgba(41, 38, 95, 0.08);
    color: #29265f;
    display: grid;
    place-items: center;
    cursor: pointer;
    text-decoration: none;
    font-size: 12px;
    transition: background 0.2s;
    flex-shrink: 0;
    padding: 0;

    @media (min-width: 480px) {
        width: 30px;
        height: 30px;
        font-size: 13px;
    }

    @media (min-width: 576px) {
        width: 32px;
        height: 32px;
        font-size: 14px;
    }

    @media (min-width: 768px) {
        width: 36px;
        height: 36px;
        font-size: 16px;
    }

    @media (min-width: 992px) {
        width: 40px;
        height: 40px;
        font-size: 18px;
    }
}

.lang-toggle:hover {
    background: rgba(41, 38, 95, 0.14);
}

.lang-icon {
    width: 18px;
    height: 18px;
    display: inline-block;
    vertical-align: middle;
}

.lang-dropdown-menu {
    position: absolute;
    top: calc(100% + 8px);
    right: calc(100% + -90px);
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
    z-index: 1000;
    min-width: 140px;
    overflow: hidden;
    animation: slideDownNav 0.2s ease-out;
}

@keyframes slideDownNav {
    from {
        opacity: 0;
        transform: translateY(-8px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.lang-option {
    display: block;
    width: 100%;
    padding: 12px 16px;
    border: none;
    background: none;
    color: #111827;
    font-size: 14px;
    font-weight: 500;
    text-align: left;
    cursor: pointer;
    transition: background 0.2s, color 0.2s;
    font-family: inherit;

    &:hover {
        background: #f3f4f6;
        color: #0324a5;
    }

    &.active {
        background: #f0f0f0;
        color: #0324a5;
        font-weight: 600;
    }
}

.badge {
    position: absolute;
    top: -4px;
    right: -4px;
    min-width: 14px;
    height: 14px;
    padding: 0 3px;
    border-radius: 999px;
    background: #ff3b30;
    color: #fff;
    font-size: 8px;
    display: grid;
    place-items: center;
    border: 1px solid rgba(3, 36, 165, 0.8);
    font-weight: 600;

    @media (min-width: 576px) {
        min-width: 16px;
        height: 16px;
        padding: 0 4px;
        font-size: 9px;
    }

    @media (min-width: 768px) {
        min-width: 18px;
        height: 18px;
        padding: 0 5px;
        font-size: 11px;
    }
}

.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    display: flex;
    align-items: flex-end;
    justify-content: center;
    z-index: 100;

    @media (min-width: 640px) {
        align-items: center;
    }
}

.modal-content {
    background: #fff;
    border-radius: 16px 16px 0 0;
    padding: 20px;
    max-width: 500px;
    width: 100%;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    position: relative;
    animation: slideUpNav 0.3s ease-out;
    max-height: 90vh;
    overflow-y: auto;

    @media (min-width: 640px) {
        border-radius: 16px;
        width: 90%;
        padding: 32px;
    }
}

@keyframes slideUpNav {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.modal-close {
    position: absolute;
    top: 12px;
    right: 12px;
    background: none;
    border: none;
    font-size: 24px;
    cursor: pointer;
    color: #6b7280;
    width: 28px;
    height: 28px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: color 0.2s;

    @media (min-width: 640px) {
        top: 16px;
        right: 16px;
        font-size: 28px;
    }
}

.modal-close:hover {
    color: #111827;
}

.modal-title {
    margin: 0 0 16px 0;
    font-size: 18px;
    font-weight: 600;
    color: #111827;

    @media (min-width: 640px) {
        font-size: 24px;
        margin-bottom: 24px;
    }
}

.location-details {
    min-height: 100px;
}

.loading {
    text-align: center;
    color: #6b7280;
    padding: 20px 0;

    @media (min-width: 640px) {
        padding: 32px 0;
    }
}

.address-info {
    display: flex;
    flex-direction: column;
    gap: 12px;

    @media (min-width: 640px) {
        gap: 16px;
    }
}

.address-main {
    margin: 0;
    font-size: 16px;
    color: #0324a5;
    font-weight: 600;
    padding-bottom: 12px;
    border-bottom: 2px solid #f0f0f0;

    @media (min-width: 640px) {
        font-size: 18px;
        padding-bottom: 16px;
    }
}

.address-full {
    margin: 0 0 10px 0;
    font-size: 12px;
    color: #6b7280;
    line-height: 1.5;
    padding-bottom: 10px;
    border-bottom: 1px solid #e5e7eb;

    @media (min-width: 640px) {
        font-size: 14px;
        line-height: 1.6;
        padding-bottom: 12px;
        margin-bottom: 12px;
    }
}

.address-fields {
    display: flex;
    flex-direction: column;
    gap: 10px;

    @media (min-width: 640px) {
        gap: 12px;
    }
}

.field {
    display: flex;
    flex-direction: column;
    gap: 4px;
    padding: 6px 0;
    border-bottom: 1px solid #f0f0f0;

    @media (min-width: 640px) {
        flex-direction: row;
        justify-content: space-between;
        align-items: baseline;
        padding: 8px 0;
    }
}

.field:last-child {
    border-bottom: none;
}

.label {
    font-weight: 600;
    color: #6b7280;
    font-size: 12px;

    @media (min-width: 640px) {
        font-size: 14px;
        min-width: 120px;
    }
}

.value {
    color: #111827;
    font-size: 12px;
    word-break: break-word;

    @media (min-width: 640px) {
        font-size: 14px;
        text-align: right;
        flex: 1;
        margin-left: 12px;
    }
}

.field.coordinates .value {
    font-family: monospace;
    font-size: 11px;

    @media (min-width: 640px) {
        font-size: 12px;
    }
}

/* More (overflow) dropdown */
.more-dropdown {
    position: relative;
    display: none;
    align-items: center;
    flex-shrink: 0;
    z-index: 1000;

    @media (min-width: 768px) {
        display: flex;
    }
}

.more-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 36px;
    border-radius: 6px;
    border: none;
    background: rgba(41, 38, 95, 0.08);
    color: #29265f;
    cursor: pointer;
    transition: background 0.2s;
    padding: 0;
    flex-shrink: 0;

    svg {
        width: 18px;
        height: 18px;
    }
}

.more-btn:hover {
    background: rgba(41, 38, 95, 0.16);
}

.more-dropdown-menu {
    position: absolute;
    top: calc(100% + 8px);
    right: 0;
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    min-width: 200px;
    padding: 6px 0;
    z-index: 10001;
    animation: slideDownNav 0.2s ease-out;
}

[dir='rtl'] .more-dropdown-menu {
    right: auto;
    left: 0;
}

.more-dropdown-item {
    display: block;
    padding: 10px 18px;
    color: #111827;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    transition: background 0.2s, color 0.2s;
    white-space: nowrap;
    cursor: pointer;

    &:hover {
        background: #f3f4f6;
        color: #0324a5;
    }

    &.active {
        background: #f3f4f6;
        color: #0324a5;
        font-weight: 600;
    }
}
</style>
