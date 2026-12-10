<template>
    <div>
        <!-- Animated gradient accent bar -->
        <div class="vh-grad-bar vh-a1"></div>

        <!-- Page header -->
        <div class="vh-ph vh-a1">
            <div>
                <div class="vh-ph-title">{{ $t('hub.customers') }}</div>
                <div class="vh-ph-sub">{{ $t('hub.customersSub') }}</div>
            </div>
            <div class="vh-ph-actions"></div>
        </div>

        <!-- Customers table card -->
        <div class="vh-card vh-a2">
            <!-- Toolbar -->
            <div class="vh-toolbar">
                <div class="vh-tool-left">
                    <div class="vh-search-box">
                        <svg viewBox="0 0 24 24" fill="none">
                            <circle
                                cx="11"
                                cy="11"
                                r="7"
                                stroke-width="2"
                                stroke="currentColor"
                            />
                            <path
                                d="M20 20l-3.2-3.2"
                                stroke-width="2"
                                stroke="currentColor"
                            />
                        </svg>
                        <input
                            v-model="searchQuery"
                            :placeholder="$t('hub.customerSearchPlaceholder')"
                        />
                    </div>
                    <select
                        v-model="statusFilter"
                        class="vh-sel"
                        :aria-label="$t('hub.status')"
                    >
                        <option value="all">{{ $t('hub.all') }}</option>
                        <option value="active">{{
                            $t('hub.customerStatusActive')
                        }}</option>
                        <option value="inactive">{{
                            $t('hub.customerStatusInactive')
                        }}</option>
                    </select>
                </div>
                <div class="vh-tool-right">
                    <span v-if="!isLoading" class="vh-chip">
                        <span class="dot"></span>
                        {{ filtered.length }}
                        {{ $t('hub.itemsLabel') }}
                        <template v-if="totalPages > 1">
                            &nbsp;·&nbsp;{{
                                $t('hub.pageOf', {
                                    current: currentPage,
                                    total: totalPages
                                })
                            }}
                        </template>
                    </span>
                </div>
            </div>

            <!-- Loading State -->
            <div v-if="isLoading" class="vh-empty">
                <div class="vh-empty-icon">⏳</div>
                <p>{{ $t('hub.loadingCustomers') }}</p>
            </div>

            <!-- Error State -->
            <div v-else-if="getError" class="vh-empty">
                <div class="vh-empty-icon">⚠️</div>
                <p>{{ getError }}</p>
                <button class="vh-btn pri" type="button" @click="load">
                    {{ $t('hub.retryLoad') }}
                </button>
            </div>

            <!-- Empty State -->
            <div v-else-if="!filtered.length" class="vh-empty">
                <div class="vh-empty-icon">👤</div>
                <p>
                    {{
                        searchQuery || statusFilter !== 'all'
                            ? $t('hub.noCustomerFilterResults')
                            : $t('hub.noCustomers')
                    }}
                </p>
            </div>

            <!-- Table -->
            <div v-else class="vh-tbl-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>{{ $t('hub.customerCol') }}</th>
                            <th>{{ $t('hub.city') }}</th>
                            <th>{{ $t('hub.customerPhone') }}</th>
                            <th>{{ $t('hub.status') }}</th>
                            <th>{{ $t('hub.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="c in paginated" :key="c.id">
                            <!-- Customer with avatar -->
                            <td>
                                <div class="vh-pc">
                                    <div
                                        class="cust-av"
                                        :style="avatarStyle(c)"
                                    >
                                        <svg
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke-width="1.8"
                                            style="width:16px;height:16px;stroke:currentColor;"
                                        >
                                            <path
                                                d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"
                                            />
                                            <circle cx="12" cy="7" r="4" />
                                        </svg>
                                    </div>
                                    <div>
                                        <nuxt-link
                                            :to="
                                                localePath(
                                                    '/vendor-hub/customers/view/' +
                                                        c.id
                                                )
                                            "
                                            class="vh-pnm vh-pnm-link"
                                        >
                                            {{ customerName(c) }}
                                        </nuxt-link>
                                        <div class="vh-psk">
                                            {{ c.reference || '—' }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <!-- Segment -->
                            <td>{{ c.city || '—' }}</td>
                            <!-- Phone -->
                            <td class="vh-mono">{{ c.phone || '—' }}</td>
                            <!-- Status badge -->
                            <td>
                                <span class="vh-tg" :class="badgeClass(c)">
                                    {{ statusLabel(c) }}
                                </span>
                            </td>
                            <!-- Actions -->
                            <td>
                                <div class="vh-row-actions">
                                    <nuxt-link
                                        :to="
                                            localePath(
                                                '/vendor-hub/customers/view/' +
                                                    c.id
                                            )
                                        "
                                        class="vh-icon-btn"
                                        :title="$t('hub.view')"
                                    >
                                        <svg
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke-width="1.8"
                                        >
                                            <path
                                                d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"
                                            />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                    </nuxt-link>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination footer -->
            <div v-if="totalPages > 1" class="vh-pg-bar">
                <div class="vh-pg-info">
                    {{ (currentPage - 1) * perPage + 1 }}–{{
                        Math.min(currentPage * perPage, filtered.length)
                    }}
                    {{ $t('hub.of') }} {{ filtered.length }}
                    {{ $t('hub.itemsLabel') }}
                </div>
                <div class="vh-pg-controls">
                    <button
                        class="vh-pg-btn prev"
                        type="button"
                        :disabled="currentPage === 1"
                        :aria-label="$t('hub.prevPage')"
                        @click="prevPage"
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                            <path d="M15 18l-6-6 6-6" />
                        </svg>
                    </button>
                    <button
                        v-for="page in pageNumbers"
                        :key="page"
                        class="vh-pg-btn"
                        :class="{
                            active: page === currentPage,
                            ellipsis: page === '…'
                        }"
                        type="button"
                        :disabled="page === '…'"
                        @click="page !== '…' && goToPage(page)"
                    >
                        {{ page }}
                    </button>
                    <button
                        class="vh-pg-btn next"
                        type="button"
                        :disabled="currentPage === totalPages"
                        :aria-label="$t('hub.nextPage')"
                        @click="nextPage"
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                            <path d="M9 18l6-6-6-6" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { mapGetters } from 'vuex';

export default {
    name: 'VendorHubCustomers',
    layout: 'vendor-hub',

    head() {
        return { title: this.$t('hub.customers') + ' — Vendor Hub' };
    },

    data() {
        return {
            searchQuery: '',
            statusFilter: 'all',
            currentPage: 1,
            perPage: 12
        };
    },

    watch: {
        searchQuery() {
            this.currentPage = 1;
        },
        statusFilter() {
            this.currentPage = 1;
        }
    },

    computed: {
        ...mapGetters('vendorCustomers', [
            'getCustomersList',
            'isLoading',
            'getError'
        ]),
        customers() {
            return this.getCustomersList;
        },
        filtered() {
            const q = this.searchQuery.trim().toLowerCase();
            return this.customers.filter(c => {
                const matchSearch =
                    !q ||
                    [
                        c.name,
                        c.name_en,
                        c.name_ar,
                        c.reference,
                        c.phone,
                        c.email,
                        String(c.id)
                    ]
                        .filter(Boolean)
                        .join(' ')
                        .toLowerCase()
                        .includes(q);
                const isActive = c.enabled !== false;
                const matchStatus =
                    this.statusFilter === 'all' ||
                    (this.statusFilter === 'active' && isActive) ||
                    (this.statusFilter === 'inactive' && !isActive);
                return matchSearch && matchStatus;
            });
        },
        paginated() {
            const start = (this.currentPage - 1) * this.perPage;
            return this.filtered.slice(start, start + this.perPage);
        },
        totalPages() {
            return Math.max(1, Math.ceil(this.filtered.length / this.perPage));
        },
        pageNumbers() {
            const total = this.totalPages;
            const cur = this.currentPage;
            if (total <= 7)
                return Array.from({ length: total }, (_, i) => i + 1);
            const pages = [1];
            if (cur > 3) pages.push('…');
            for (
                let i = Math.max(2, cur - 1);
                i <= Math.min(total - 1, cur + 1);
                i++
            )
                pages.push(i);
            if (cur < total - 2) pages.push('…');
            pages.push(total);
            return pages;
        }
    },

    mounted() {
        this.load();
    },

    methods: {
        load() {
            this.$store.dispatch('vendorCustomers/fetchCustomersList');
        },
        goToPage(page) {
            this.currentPage = page;
        },
        prevPage() {
            if (this.currentPage > 1) this.currentPage--;
        },
        nextPage() {
            if (this.currentPage < this.totalPages) this.currentPage++;
        },
        avatarStyle(c) {
            const isActive = c.enabled !== false;
            return isActive
                ? { background: '#E5F3F8', color: '#134F88' }
                : { background: '#F3F4F6', color: '#6B7280' };
        },
        badgeClass(c) {
            return c.enabled !== false ? 'up' : 'dn';
        },
        statusLabel(c) {
            return c.enabled !== false
                ? this.$t('hub.customerStatusActive')
                : this.$t('hub.customerStatusInactive');
        },
        customerName(c) {
            if (this.$i18n.locale === 'ar' && c.name_ar) return c.name_ar;
            return c.name_en || c.name || '—';
        },
        formatDate(dateStr) {
            if (!dateStr) return '—';
            try {
                const d = new Date(dateStr);
                const months = [
                    'Jan',
                    'Feb',
                    'Mar',
                    'Apr',
                    'May',
                    'Jun',
                    'Jul',
                    'Aug',
                    'Sep',
                    'Oct',
                    'Nov',
                    'Dec'
                ];
                return `${d.getDate()} ${
                    months[d.getMonth()]
                } ${d.getFullYear()}`;
            } catch {
                return dateStr;
            }
        }
    }
};
</script>

<style scoped>
/* Customer avatar */
.cust-av {
    width: 34px;
    height: 34px;
    border-radius: 9px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
</style>
