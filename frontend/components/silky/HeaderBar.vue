<template>
    <header class="header">
        <div class="container-index header__inner">
            <button class="ss-menu-toggle" type="button" :aria-label="$t('workspace.collapse')" aria-controls="marketplace-navigation" @click="$emit('toggle-menu')"><i class="icon-bars" aria-hidden="true" /></button>
            <nuxt-link :to="localePath('/')" aria-label="Silky Systems" class="header__logo"><img src="/silky/silky-systems.png" width="104" height="36" alt="Silky Systems"></nuxt-link>
            <div class="search" role="search">
                <i class="icon-search" aria-hidden="true" />
                <input
                    ref="globalSearch"
                    :aria-label="t('searchPlaceholder')"
                    v-model="q"
                    :placeholder="t('searchPlaceholder')"
                    @keydown.enter="submit"
                    @focus="handleFocus"
                    @blur="handleBlur"
                />
                <kbd aria-hidden="true">Ctrl K</kbd>
                <!-- Search Suggestions Dropdown -->
                <div v-if="showSuggestions" class="search-suggestions">
                    <div v-if="searchLoading" class="suggestion-loading">
                        <div class="spinner"></div>
                        <span>{{ $t('searching') || 'Searching...' }}</span>
                    </div>
                    <div
                        v-else-if="searchResults.length > 0"
                        class="suggestions-list"
                    >
                        <nuxt-link
                            v-for="product in searchResults"
                            :key="product.id"
                            :to="`/product/default/${product.id}`"
                            class="suggestion-item"
                            @click.native="selectProduct(product)"
                        >
                            <div class="suggestion-image">
                                <img
                                    :src="
                                        product.picture ||
                                            '/images/product-placeholder.png'
                                    "
                                    :alt="product.name"
                                    loading="lazy"
                                />
                            </div>
                            <div class="suggestion-details">
                                <div
                                    class="suggestion-name"
                                    v-html="highlightMatch(product.name)"
                                ></div>
                                <div
                                    class="suggestion-price"
                                    v-if="product.sale_price || product.price"
                                >
                                    <CurrencySymbol />
                                    {{
                                        formatPrice(
                                            product.sale_price || product.price
                                        )
                                    }}
                                    <span v-if="product.unit">
                                        / {{ product.unit }}</span
                                    >
                                </div>
                                <div class="suggestion-price" v-else>
                                    {{
                                        $t('priceOnRequest') ||
                                            'Price on Request'
                                    }}
                                </div>
                            </div>
                        </nuxt-link>
                    </div>
                    <div v-else-if="q.length > 0" class="no-results">
                        {{ $t('noResultsFound') || 'No results found' }}
                    </div>
                </div>
            </div>

            <div class="header__actions">
                <button
                    v-if="!isLoggedInVendor"
                    class="seller-btn"
                    @click="openSellerRegistration"
                    :title="$t('becomeSeller')"
                >
                    {{ $t('becomeSeller') || 'Become a Seller' }}
                </button>
                <div class="lang-dropdown-container">
                    <button
                        class="iconbtn lang-toggle"
                        @click="showLangDropdown = !showLangDropdown"
                        :title="$t('language')"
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
                    :title="$t('wishlist')"
                >
                    <i class="icon-heart-o"></i>
                    <span class="badge" v-if="wishlistCount">{{
                        wishlistCount
                    }}</span>
                </nuxt-link>
                <nuxt-link class="iconbtn" to="/pages/cart" :title="$t('cart')">
                    <i class="icon-shopping-cart"></i>
                    <span class="badge" v-if="cartCount">{{ cartCount }}</span>
                </nuxt-link>
                <nuxt-link
                    v-if="isLoggedIn"
                    class="iconbtn"
                    to="/messages"
                    :title="$t('messages')"
                >
                    <i class="icon-envelope"></i>
                </nuxt-link>
                <div class="profile-dropdown-container">
                    <nuxt-link
                        v-if="isLoggedIn"
                        class="iconbtn"
                        to="/pages/profile"
                        :title="$t('menu.profile')"
                    >
                        <i class="icon-user"></i>
                    </nuxt-link>
                    <button
                        v-else
                        class="iconbtn profile-toggle"
                        :title="$t('menu.profile')"
                    >
                        <i class="icon-user"></i>
                    </button>
                    <div v-if="!isLoggedIn" class="profile-dropdown-menu">
                        <a href="/pages/login" class="profile-option">
                            {{ $t('login.title') || 'Sign In' }}
                        </a>
                        <a href="/pages/signup" class="profile-option">
                            {{ $t('signUp') || 'Sign Up' }}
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
                        📍 {{ $t('location.yourLocation') }}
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
                                <div
                                    v-if="fullAddress.address.street"
                                    class="field"
                                >
                                    <span class="label"
                                        >{{ $t('location.street') }}:</span
                                    >
                                    <span class="value">{{
                                        fullAddress.address.street
                                    }}</span>
                                </div>
                                <div
                                    v-if="fullAddress.address.city"
                                    class="field"
                                >
                                    <span class="label"
                                        >{{ $t('location.city') }}:</span
                                    >
                                    <span class="value">{{
                                        fullAddress.address.city
                                    }}</span>
                                </div>
                                <div
                                    v-if="fullAddress.address.state"
                                    class="field"
                                >
                                    <span class="label"
                                        >{{ $t('location.stateRegion') }}:</span
                                    >
                                    <span class="value">{{
                                        fullAddress.address.state
                                    }}</span>
                                </div>
                                <div
                                    v-if="fullAddress.address.postcode"
                                    class="field"
                                >
                                    <span class="label"
                                        >{{ $t('location.postalCode') }}:</span
                                    >
                                    <span class="value">{{
                                        fullAddress.address.postcode
                                    }}</span>
                                </div>
                                <div
                                    v-if="fullAddress.address.country"
                                    class="field"
                                >
                                    <span class="label"
                                        >{{ $t('location.country') }}:</span
                                    >
                                    <span class="value">{{
                                        fullAddress.address.country
                                    }}</span>
                                </div>
                                <div class="field coordinates">
                                    <span class="label"
                                        >{{ $t('location.coordinates') }}:</span
                                    >
                                    <span class="value"
                                        >{{ latitude.toFixed(6) }},
                                        {{ longitude.toFixed(6) }}</span
                                    >
                                </div>
                            </div>
                        </div>
                        <div v-else-if="locationError" class="location-error">
                            <div class="error-icon">⚠️</div>
                            <p class="error-message">
                                Please make sure that location permission is
                                enabled on your browser
                            </p>
                        </div>
                        <div v-else class="loading">
                            {{ $t('location.loadingDetails') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
</template>

<script>
import { mapGetters, mapState } from 'vuex';
import CurrencySymbol from '~/components/elements/CurrencySymbol.vue';
import Repository, { publicApiUrl } from '~/repositories/repository.js';

export default {
    name: 'HeaderBar',
    data() {
        return {
            q: '',
            locationName: '',
            fullAddress: null,
            showLocationModal: false,
            showLangDropdown: false,
            searchResults: [],
            searchLoading: false,
            showSuggestions: false,
            searchTimeout: null,
            locationError: false
        };
    },
    components: {
        CurrencySymbol
    },
    computed: {
        ...mapGetters('wishlist2', {
            wishlistCount: 'getQty'
        }),
        ...mapGetters('cart', {
            cartCount: 'getQty'
        }),
        ...mapState('geolocation', ['latitude', 'longitude']),
        isLoggedIn() {
            // Check if user is logged in (has token)
            return !!this.$store.state.login.token;
        },
        isLoggedInBusiness() {
            // Check if user is logged in (has token) AND is a business (companyType === 'business')
            console.log(
                'localStorage companyType:',
                localStorage.getItem('companyType')
            );
            return (
                this.$store.state.login.token &&
                localStorage.getItem('companyType') === 'business'
            );
        },
        isLoggedInVendor() {
            // Check if user is logged in (has token) AND is a vendor (companyType === 'Vendor')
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
        }
    },
    watch: {
        latitude() {
            this.fetchLocationName();
        },
        longitude() {
            this.fetchLocationName();
        },
        q(newValue) {
            this.handleSearchInput(newValue);
        }
    },
    methods: {
        focusShortcut(event) {
            if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
                event.preventDefault();
                this.$refs.globalSearch.focus();
            }
        },
        t(key) {
            return this.$i18n.t(key) || key;
        },
        openSellerRegistration() {
            // Check if user is logged in
            if (!this.isLoggedIn) {
                // Not logged in → Create vendor account (full registration)
                this.$router.push(
                    this.localePath('/pages/vendor-account-register')
                );
            } else if (this.isLoggedInBusiness) {
                // Logged in as business/merchant → Upgrade to vendor
                this.$router.push(this.localePath('/pages/vendor-register'));
            }
            // } else {
            //     // Logged in but not a business → Full vendor account creation
            //     this.$router.push(this.localePath('/pages/vendor-account-register'));
            // }
        },
        setLocale(newLocale) {
            // Map locale to language header value
            const langMap = {
                en: 'en-GB',
                ar: 'ar-SA'
            };

            // Update both i18n and localStorage before reload
            this.$i18n.locale = newLocale;
            localStorage.setItem('lang', langMap[newLocale] || 'en-GB');
            this.showLangDropdown = false;

            // Refresh page to reload all content in the new language
            window.location.reload();
        },
        submit() {
            this.showSuggestions = false;
            this.$router.push({
                path: '/pages/shop',
                query: { keyword: this.q || '' }
            });
        },
        handleSearchInput(value) {
            // Clear previous timeout
            if (this.searchTimeout) {
                clearTimeout(this.searchTimeout);
            }

            // Don't search if query is too short
            if (!value || value.trim().length < 1) {
                this.searchResults = [];
                this.showSuggestions = false;
                return;
            }

            // Debounce search requests
            this.searchTimeout = setTimeout(() => {
                this.searchProducts(value);
            }, 300);
        },
        formatPrice(price) {
            if (!price) return '0';
            // Check if price is a whole number
            const isWholeNumber = price % 1 === 0;
            // Format with thousands separator (,) and decimal separator (.)
            return price.toLocaleString('en-US', {
                minimumFractionDigits: isWholeNumber ? 0 : 2,
                maximumFractionDigits: isWholeNumber ? 0 : 2
            });
        },
        async searchProducts(keyword) {
            this.searchLoading = true;
            this.showSuggestions = true;

            try {
                const params = {
                    keyword: keyword,
                    per_page: 8
                };

                await Repository.get(
                    `${publicApiUrl}/api/marketplace/products`,
                    {
                        params: params
                    }
                )
                    .then(response => {
                        this.searchResults =
                            response.data.data.products.data || [];
                    })
                    .catch(error => {
                        console.error('Search error:', error);
                        this.searchResults = [];
                    });
            } finally {
                this.searchLoading = false;
            }
        },
        selectProduct(product) {
            this.showSuggestions = false;
            this.q = '';
        },
        handleFocus() {
            if (this.q.length > 0 && this.searchResults.length > 0) {
                this.showSuggestions = true;
            }
        },
        handleBlur() {
            // Delay hiding to allow click events to fire
            setTimeout(() => {
                this.showSuggestions = false;
            }, 200);
        },
        highlightMatch(text) {
            if (!this.q || !text) return text;

            const regex = new RegExp(`(${this.q})`, 'gi');
            return text.replace(regex, '<mark>$1</mark>');
        },
        async fetchLocationName() {
            if (!process.env.VUE_APP_GEOCODE_KEY) return;
            if (!this.latitude || !this.longitude) {
                this.locationError = true;
                return;
            }

            try {
                this.locationError = false;
                // Fetch location in English
                const responseEn = await fetch(
                    `https://geocode.maps.co/reverse?lat=${this.latitude}&lon=${this.longitude}&api_key=${encodeURIComponent(process.env.VUE_APP_GEOCODE_KEY)}&accept-language=en`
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
                this.locationError = true;
                this.locationName = `${this.latitude.toFixed(
                    4
                )}, ${this.longitude.toFixed(4)}`;
            }
        },
        handleClickOutsideLangDropdown(event) {
            const langContainer = this.$el?.querySelector(
                '.lang-dropdown-container'
            );
            if (langContainer && !langContainer.contains(event.target)) {
                this.showLangDropdown = false;
            }
        }
    },
    mounted() {
        document.addEventListener('keydown', this.focusShortcut);
        this.fetchLocationName();
        document.addEventListener(
            'click',
            this.handleClickOutsideLangDropdown
        );
    },
    beforeDestroy() {
        document.removeEventListener('keydown', this.focusShortcut);
        clearTimeout(this.searchTimeout);
        document.removeEventListener(
            'click',
            this.handleClickOutsideLangDropdown
        );
    }
};
</script>

<style scoped>
.header {
    position: sticky;
    top: 0;
    z-index: 200;
    background: #29265f;
    color: #fff;
}

.header__inner {
    height: 52px;
    display: flex;
    align-items: center;
    gap: 6px;
    padding-left: 6px;
    padding-right: 6px;

    @media (min-width: 480px) {
        height: 56px;
        gap: 8px;
        padding-left: 8px;
        padding-right: 8px;
    }
    position: relative;

    @media (min-width: 768px) {
        gap: 12px;
        height: 64px;
        padding-left: 12px;
        padding-right: 12px;
    }

    @media (min-width: 992px) {
        gap: 16px;
        height: 85px;
        padding-left: 16px;
        padding-right: 16px;
    }
}

.header__logo {
    flex-shrink: 0;
    display: flex;
    align-items: center;
    height: 100%;
}

.header__logo img {
    width: 48px;
    height: 48px;
    object-fit: contain;

    @media (min-width: 480px) {
        width: 54px;
        height: 54px;
    }

    @media (min-width: 576px) {
        width: 64px;
        height: 64px;
    }

    @media (min-width: 768px) {
        width: 80px;
        height: 80px;
    }

    @media (min-width: 992px) {
        width: 140px;
        height: 100px;
    }
}

.search {
    position: relative;
    flex: 1;
    display: flex;
    align-items: center;
    gap: 4px;
    background: rgba(255, 255, 255, 0.95);
    border-radius: 999px;
    padding: 4px 8px;
    color: #111827;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.08);
    min-width: 0;

    @media (min-width: 480px) {
        padding: 5px 10px;
        gap: 5px;
    }

    @media (min-width: 576px) {
        padding: 6px 12px;
        gap: 6px;
    }

    @media (min-width: 768px) {
        /* flex: 0.8; */
        padding: 8px 12px;
        gap: 8px;
    }

    @media (min-width: 992px) {
        flex: 1;
        padding: 10px 14px;
    }

    @media (min-width: 1200px) {
        max-width: 700px;
        margin: 0 auto;
    }

    @media (min-width: 1620px) {
        max-width: 700px;
        margin: 0 auto;
    }
}

.search input {
    border: 0;
    outline: 0;
    width: 100%;
    background: transparent;
    color: #111827;
    font-family: inherit;
    font-size: 11px;

    @media (min-width: 480px) {
        font-size: 12px;
    }

    @media (min-width: 576px) {
        font-size: 13px;
    }

    @media (min-width: 768px) {
        font-size: 14px;
    }
}

.search input::placeholder {
    color: #999;
}

.header__actions {
    display: flex;
    gap: 3px;
    align-items: center;
    flex-shrink: 0;

    @media (max-width: 576px) {
        display: none;
    }

    @media (min-width: 576px) {
        gap: 5px;
    }

    @media (min-width: 768px) {
        gap: 6px;
    }

    @media (min-width: 992px) {
        gap: 8px;
    }
}

.iconbtn {
    position: relative;
    width: 28px;
    height: 28px;
    border-radius: 6px;
    border: 1px solid rgba(255, 255, 255, 0.22);
    background: rgba(255, 255, 255, 0.08);
    color: #fff;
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
    background: rgba(255, 255, 255, 0.14);
}

.location-btn {
    position: relative;
    width: 28px;
    height: 28px;
    border-radius: 6px;
    border: 1px solid rgba(255, 255, 255, 0.22);
    background: rgba(255, 255, 255, 0.08);
    color: #fff;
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
    background: rgba(255, 255, 255, 0.14);
}

.seller-btn {
    height: 28px;
    padding: 0 12px;
    border-radius: 6px;
    border: 1px solid rgba(255, 255, 255, 0.22);
    background: rgba(255, 255, 255, 0.08);
    color: #fff;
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
    background: rgba(255, 255, 255, 0.14);
}

.auth-btn {
    padding: 8px 12px;
    border-radius: 6px;
    border: 1px solid rgba(255, 255, 255, 0.22);
    color: #fff;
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
    background: rgba(255, 255, 255, 0.08);
}

.signin-btn:hover {
    background: rgba(255, 255, 255, 0.14);
}

.signup-btn {
    background: rgba(255, 255, 255, 0.08);
}

.signup-btn:hover {
    background: rgba(255, 255, 255, 0.14);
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

.lang-dropdown-container {
    position: relative;
}

.lang-toggle {
    position: relative;
    width: 28px;
    height: 28px;
    border-radius: 6px;
    border: 1px solid rgba(255, 255, 255, 0.22);
    background: rgba(255, 255, 255, 0.08);
    color: #fff;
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
    background: rgba(255, 255, 255, 0.14);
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
    animation: slideDown 0.2s ease-out;
}

@keyframes slideDown {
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
    animation: slideUp 0.3s ease-out;
    max-height: 90vh;
    overflow-y: auto;

    @media (min-width: 640px) {
        border-radius: 16px;
        width: 90%;
        padding: 32px;
    }
}

@keyframes slideUp {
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

.location-error {
    text-align: center;
    padding: 20px 0;

    @media (min-width: 640px) {
        padding: 32px 0;
    }
}

.error-icon {
    font-size: 32px;
    margin-bottom: 12px;

    @media (min-width: 640px) {
        font-size: 40px;
        margin-bottom: 16px;
    }
}

.error-message {
    color: #dc2626;
    font-size: 14px;
    font-weight: 500;
    line-height: 1.5;
    margin: 0;

    @media (min-width: 640px) {
        font-size: 16px;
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

/* Search Suggestions Dropdown */
.search-suggestions {
    position: absolute;
    top: calc(100% + 4px);
    left: 0;
    right: 0;
    width: 100%;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
    max-height: 300px;
    overflow-y: auto;
    z-index: 1000;
    animation: slideDown 0.2s ease-out;

    @media (min-width: 480px) {
        border-radius: 10px;
        max-height: 350px;
    }

    @media (min-width: 768px) {
        border-radius: 12px;
        max-height: 450px;
    }

    @media (min-width: 992px) {
        max-height: 500px;
    }
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-8px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.suggestion-loading {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 20px;
    color: #6b7280;
    font-size: 14px;
}

.spinner {
    width: 16px;
    height: 16px;
    border: 2px solid #e5e7eb;
    border-top-color: #0324a5;
    border-radius: 50%;
    animation: spin 0.6s linear infinite;
}

@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}

.suggestions-list {
    padding: 8px;
}

.suggestion-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px;
    border-radius: 8px;
    transition: background 0.2s;
    text-decoration: none;
    color: inherit;
    cursor: pointer;

    @media (min-width: 768px) {
        gap: 16px;
        padding: 12px;
    }
}

.suggestion-item:hover {
    background: #f9fafb;
}

.suggestion-image {
    width: 50px;
    height: 50px;
    flex-shrink: 0;
    border-radius: 6px;
    overflow: hidden;
    background: #f3f4f6;
    display: flex;
    align-items: center;
    justify-content: center;

    @media (min-width: 768px) {
        width: 60px;
        height: 60px;
    }
}

.suggestion-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.suggestion-details {
    flex: 1;
    min-width: 0;
}

[dir='rtl'] .suggestion-details {
    direction: rtl;
    text-align: right;
}

.suggestion-name {
    font-size: 13px;
    font-weight: 500;
    color: #111827;
    margin-bottom: 4px;
    line-height: 1.4;
    overflow: hidden;
    text-overflow: ellipsis;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;

    @media (min-width: 768px) {
        font-size: 14px;
    }
}

.suggestion-name :deep(mark) {
    background: #fef3c7;
    color: #92400e;
    font-weight: 600;
    padding: 0 2px;
    border-radius: 2px;
}

.suggestion-price {
    font-size: 12px;
    color: #6b7280;
    font-weight: 500;

    @media (min-width: 768px) {
        font-size: 13px;
    }
}

.suggestion-price .currency {
    font-weight: 600;
    color: #111827;
}

.no-results {
    padding: 24px;
    text-align: center;
    color: #6b7280;
    font-size: 14px;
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
</style>
