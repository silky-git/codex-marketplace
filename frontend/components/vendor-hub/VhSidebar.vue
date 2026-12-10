<template>
    <aside class="vh-sidebar" :class="{ open: sidebarOpen }">
        <!-- Dashboard Section -->
        <div class="vh-sb-section">
            <div class="vh-sb-lbl">{{ $t('hub.dashboard') }}</div>

            <nuxt-link
                class="vh-ni"
                :class="{ act: isActiveRoute('/vendor-hub', true) }"
                :to="localePath('/vendor-hub')"
                @click.native="$emit('navigate')"
            >
                <svg viewBox="0 0 24 24" fill="none">
                    <rect x="3" y="3" width="7" height="7" rx="1.5" />
                    <rect x="14" y="3" width="7" height="7" rx="1.5" />
                    <rect x="3" y="14" width="7" height="7" rx="1.5" />
                    <rect x="14" y="14" width="7" height="7" rx="1.5" />
                </svg>
                <span>{{ $t('hub.dashboard') }}</span>
            </nuxt-link>

            <nuxt-link
                class="vh-ni"
                :class="{ act: isActiveRoute('/vendor-hub/products') }"
                :to="localePath('/vendor-hub/products')"
                @click.native="$emit('navigate')"
            >
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                    <path
                        d="M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z"
                    />
                </svg>
                <span>{{ $t('hub.products') }}</span>
            </nuxt-link>

            <nuxt-link
                class="vh-ni"
                :class="{
                    act: isActiveRoute('/vendor-hub/warehouses')
                }"
                :to="localePath('/vendor-hub/warehouses')"
                @click.native="$emit('navigate')"
            >
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                    <rect x="3" y="7" width="18" height="14" rx="2" />
                    <path d="M7 7V5a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v2" />
                    <path d="M7 13h4" />
                </svg>
                <span>{{ $t('hub.warehouses') }}</span>
            </nuxt-link>
        </div>

        <div class="vh-sb-divider"></div>

        <!-- Sales Section -->
        <div class="vh-sb-section">
            <div class="vh-sb-lbl">{{ $t('hub.sales') }}</div>

            <nuxt-link
                class="vh-ni"
                :class="{ act: isActiveRoute('/vendor-hub/quotations') }"
                :to="localePath('/vendor-hub/quotations')"
                @click.native="$emit('navigate')"
            >
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                    <path
                        d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"
                    />
                    <path d="M14 2v6h6" />
                    <path d="M8 13h8" />
                    <path d="M8 17h6" />
                </svg>
                <span>{{ $t('hub.quotations') }}</span>
            </nuxt-link>

            <nuxt-link
                class="vh-ni"
                :class="{ act: isActiveRoute('/vendor-hub/sales-orders') }"
                :to="localePath('/vendor-hub/sales-orders')"
                @click.native="$emit('navigate')"
            >
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                    <path d="M21 8v13a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8" />
                    <path d="M7 3h10a2 2 0 0 1 2 2v3H5V5a2 2 0 0 1 2-2z" />
                    <path d="M8 13h8" />
                </svg>
                <span>{{ $t('hub.salesOrders') }}</span>
            </nuxt-link>

            <nuxt-link
                class="vh-ni"
                :class="{ act: isActiveRoute('/vendor-hub/invoices') }"
                :to="localePath('/vendor-hub/invoices')"
                @click.native="$emit('navigate')"
            >
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                    <path d="M6 2h12v20l-3-2-3 2-3-2-3 2V2z" />
                    <path d="M8 7h8" />
                    <path d="M8 11h8" />
                    <path d="M8 15h5" />
                </svg>
                <span>{{ $t('hub.invoices') }}</span>
            </nuxt-link>

            <nuxt-link
                class="vh-ni"
                :class="{ act: isActiveRoute('/vendor-hub/credit-notes') }"
                :to="localePath('/vendor-hub/credit-notes')"
                @click.native="$emit('navigate')"
            >
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                    <path
                        d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"
                    />
                    <path d="M14 2v6h6" />
                    <path d="M9 15l2 2 4-4" />
                </svg>
                <span>{{ $t('hub.creditNotes') }}</span>
            </nuxt-link>

            <nuxt-link
                class="vh-ni"
                :class="{ act: isActiveRoute('/vendor-hub/customers') }"
                :to="localePath('/vendor-hub/customers')"
                @click.native="$emit('navigate')"
            >
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                </svg>
                <span>{{ $t('hub.customers') }}</span>
            </nuxt-link>
        </div>

        <div class="vh-sb-divider"></div>

        <!-- Procurement Section -->
        <div class="vh-sb-section">
            <div class="vh-sb-lbl">{{ $t('hub.procurement') }}</div>

            <nuxt-link
                class="vh-ni"
                :class="{ act: isActiveRoute('/vendor-hub/purchase-orders') }"
                :to="localePath('/vendor-hub/purchase-orders')"
                @click.native="$emit('navigate')"
            >
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                    <path d="M9 6h11" />
                    <path d="M9 12h11" />
                    <path d="M9 18h11" />
                    <path d="M4 6h.01" />
                    <path d="M4 12h.01" />
                    <path d="M4 18h.01" />
                </svg>
                <span>{{ $t('hub.purchaseOrders') }}</span>
            </nuxt-link>

            <nuxt-link
                class="vh-ni"
                :class="{ act: isActiveRoute('/vendor-hub/fulfillment') }"
                :to="localePath('/vendor-hub/fulfillment')"
                @click.native="$emit('navigate')"
            >
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                    <path d="M3 7h18" />
                    <path d="M6 7v14a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V7" />
                    <path d="M9 11h6" />
                    <path d="M9 15h6" />
                </svg>
                <span>{{ $t('hub.fulfillment') }}</span>
            </nuxt-link>

            <nuxt-link
                class="vh-ni"
                :class="{ act: isActiveRoute('/vendor-hub/bills') }"
                :to="localePath('/vendor-hub/bills')"
                @click.native="$emit('navigate')"
            >
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                    <rect x="3" y="3" width="18" height="18" rx="2" />
                    <line x1="3" y1="9" x2="21" y2="9" />
                    <line x1="9" y1="3" x2="9" y2="9" />
                    <line x1="8" y1="14" x2="16" y2="14" />
                    <line x1="8" y1="18" x2="13" y2="18" />
                </svg>
                <span>{{ $t('hub.bills') }}</span>
            </nuxt-link>


            <nuxt-link
                class="vh-ni"
                :class="{ act: isActiveRoute('/vendor-hub/vendors') }"
                :to="localePath('/vendor-hub/vendors')"
                @click.native="$emit('navigate')"
            >
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                </svg>
                <span>{{ $t('hub.vendors') }}</span>
            </nuxt-link>

            <nuxt-link
                class="vh-ni"
                :class="{ act: isActiveRoute('/vendor-hub/debit-notes') }"
                :to="localePath('/vendor-hub/debit-notes')"
                @click.native="$emit('navigate')"
            >
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                    <path d="M14 2v6h6" />
                    <path d="M9 13h6" />
                    <path d="M9 17h4" />
                    <path d="M9 9h1" />
                </svg>
                <span>{{ $t('hub.debitNotes') }}</span>
            </nuxt-link>

        </div>

        <div class="vh-sb-divider"></div>

        <!-- Support Section -->
        <div class="vh-sb-section">
            <div class="vh-sb-lbl">{{ $t('hub.support') }}</div>

            <span class="vh-ni vh-ni--disabled">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                    <path
                        d="M21 15a4 4 0 0 1-4 4H7l-4 4V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4z"
                    />
                    <path d="M8 8h8" />
                    <path d="M8 12h6" />
                </svg>
                <span>{{ $t('hub.tickets') }}</span>
            </span>
        </div>

        <div class="vh-sb-divider"></div>

        <!-- AI Section -->
        <div class="vh-sb-section">
            <div class="vh-sb-lbl">{{ $t('hub.ai') }}</div>

            <nuxt-link
                class="vh-ni"
                :class="{ act: isActiveRoute('/vendor-hub/ai-suggestions') }"
                :to="localePath('/vendor-hub/ai-suggestions')"
                @click.native="$emit('navigate')"
            >
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                    <path d="M12 2L2 7l10 5 10-5-10-5z" />
                    <path d="M2 17l10 5 10-5" />
                    <path d="M2 12l10 5 10-5" />
                </svg>
                <span>{{ $t('hub.aiSuggestions') }}</span>
            </nuxt-link>
        </div>

        <div class="vh-sb-divider"></div>

        <!-- Settings Section -->
        <div class="vh-sb-section">
            <div class="vh-sb-lbl">{{ $t('hub.settings') }}</div>

            <nuxt-link
                class="vh-ni"
                :class="{ act: isActiveRoute('/vendor-hub/settings') }"
                :to="localePath('/vendor-hub/settings/general')"
                @click.native="$emit('navigate')"
            >
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                    <circle cx="12" cy="12" r="3" />
                    <path
                        d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"
                    />
                </svg>
                <span>{{ $t('hub.settings') }}</span>
            </nuxt-link>

            <!-- Sub-items: visible when in the settings section -->
            <template v-if="isActiveRoute('/vendor-hub/settings')">
                <nuxt-link
                    class="vh-ni vh-ni--sub"
                    :class="{
                        act: isActiveRoute('/vendor-hub/settings/general', true)
                    }"
                    :to="localePath('/vendor-hub/settings/general')"
                    @click.native="$emit('navigate')"
                >
                    <span>{{ $t('hub.generalSettings') }}</span>
                </nuxt-link>
                <nuxt-link
                    class="vh-ni vh-ni--sub"
                    :class="{
                        act: isActiveRoute('/vendor-hub/settings/zatca', true)
                    }"
                    :to="localePath('/vendor-hub/settings/zatca')"
                    @click.native="$emit('navigate')"
                >
                    <span>{{ $t('hub.zatca') }}</span>
                </nuxt-link>
            </template>
        </div>

        <!-- Footer: user info -->
        <div class="vh-sb-foot">
            <div class="vh-sb-user" role="button" tabindex="0">
                <div class="vh-sb-av">{{ userInitials }}</div>
                <div class="vh-sb-user-info">
                    <div class="vh-sb-uname">{{ userName }}</div>
                    <div class="vh-sb-urole">{{ $t('hub.vendorRole') }}</div>
                </div>
                <div class="vh-online-dot" aria-hidden="true"></div>
            </div>
        </div>
    </aside>
</template>

<script>
export default {
    name: 'VhSidebar',
    props: {
        sidebarOpen: { type: Boolean, default: false }
    },
    computed: {
        userName() {
            if (process.client) {
                return localStorage.getItem('name') || 'Vendor';
            }
            return 'Vendor';
        },
        userInitials() {
            const name = this.userName;
            const parts = name.trim().split(' ');
            if (parts.length >= 2) {
                return (parts[0][0] + parts[1][0]).toUpperCase();
            }
            return name.slice(0, 2).toUpperCase();
        }
    },
    methods: {
        isActiveRoute(path, exact = false) {
            // Remove language prefix from current route for comparison
            const currentPath = this.$route.path.replace(/^\/ar/, '');
            if (exact) return currentPath === path;
            // Check if exact match or starts with path (for sub-routes)
            return currentPath === path || currentPath.startsWith(path + '/');
        }
    }
};
</script>

<style lang="scss" scoped>
/* Sub-navigation items under Settings */
.vh-ni--sub {
    padding-inline-start: 36px;
    font-size: 12px;
    font-weight: 500;

    &::before {
        display: none !important;
    }
}
</style>
