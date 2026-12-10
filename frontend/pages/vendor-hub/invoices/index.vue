<template>
    <div>
        <!-- Animated gradient accent bar -->
        <div class="vh-grad-bar vh-a1"></div>

        <!-- Page header -->
        <div class="vh-ph vh-a1">
            <div>
                <div class="vh-ph-title">{{ $t('hub.invoices') }}</div>
                <div class="vh-ph-sub">{{ $t('hub.invoicesSub') }}</div>
            </div>
            <div class="vh-ph-actions"></div>
        </div>

        <!-- Invoices table card -->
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
                            :placeholder="$t('hub.searchInvoices')"
                        />
                    </div>
                    <select
                        v-model="statusFilter"
                        class="vh-sel"
                        :aria-label="$t('hub.status')"
                    >
                        <option value="all">{{ $t('hub.all') }}</option>
                        <option value="paid">{{
                            $t('hub.invoiceStatusPaid')
                        }}</option>
                        <option value="unpaid">{{
                            $t('hub.invoiceStatusUnpaid')
                        }}</option>
                        <option value="overdue">{{
                            $t('hub.invoiceStatusOverdue')
                        }}</option>
                        <option value="partial">{{
                            $t('hub.invoiceStatusPartial')
                        }}</option>
                        <option value="sent">{{
                            $t('hub.invoiceStatusSent')
                        }}</option>
                        <option value="draft">{{
                            $t('hub.quotationStatusDraft')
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
                <p>{{ $t('hub.loadingInvoices') }}</p>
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
                <div class="vh-empty-icon">🧾</div>
                <p>
                    {{
                        searchQuery || statusFilter !== 'all'
                            ? $t('hub.noInvoiceFilterResults')
                            : $t('hub.noInvoices')
                    }}
                </p>
            </div>

            <!-- Table -->
            <div v-else class="vh-tbl-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>{{ $t('hub.invoiceNumber') }}</th>
                            <th>{{ $t('hub.quotationCustomer') }}</th>
                            <th>{{ $t('hub.invoiceIssuedAt') }}</th>
                            <th>{{ $t('hub.invoiceDueAt') }}</th>
                            <th>{{ $t('hub.quotationTotal') }}</th>
                            <th>{{ $t('hub.status') }}</th>
                            <th>{{ $t('hub.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="inv in paginated" :key="inv.id">
                            <!-- Invoice # with avatar -->
                            <td>
                                <div class="vh-pc">
                                    <div
                                        class="inv-av"
                                        :style="invAvStyle(inv)"
                                    >
                                        <svg
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke-width="1.8"
                                            style="width:16px;height:16px;stroke:currentColor;"
                                        >
                                            <path
                                                d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"
                                            />
                                            <path d="M14 2v6h6" />
                                            <path d="M8 13h8" />
                                            <path d="M8 17h6" />
                                        </svg>
                                    </div>
                                    <div>
                                        <nuxt-link
                                            :to="
                                                localePath(
                                                    '/vendor-hub/invoices/view/' +
                                                        inv.id
                                                )
                                            "
                                            class="vh-pnm vh-pnm-link"
                                        >
                                            {{
                                                inv.document_number ||
                                                    '#' + inv.id
                                            }}
                                        </nuxt-link>
                                        <div class="vh-psk">
                                            {{ inv.reference || '—' }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <!-- Customer -->
                            <td>
                                {{ inv.contact_name || inv.vendor_name || '—' }}
                            </td>
                            <!-- Issue date -->
                            <td class="vh-mono">
                                {{ formatDate(inv.issued_at) }}
                            </td>
                            <!-- Due date -->
                            <td class="vh-mono">
                                {{ formatDate(inv.due_at) }}
                            </td>
                            <!-- Amount -->
                            <td class="vh-mono" style="font-weight:700;">
                                <CurrencySymbol />{{
                                    formatMoney(inv.total_amount || 0)
                                }}
                            </td>
                            <!-- Status badge -->
                            <td>
                                <span class="vh-tg" :class="badgeClass(inv)">
                                    {{ statusLabel(inv) }}
                                </span>
                            </td>
                            <!-- Actions -->
                            <td>
                                <div class="vh-row-actions">
                                    <nuxt-link
                                        :to="
                                            localePath(
                                                '/vendor-hub/invoices/view/' +
                                                    inv.id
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
import CurrencySymbol from '~/components/elements/CurrencySymbol.vue';

export default {
    name: 'VendorHubInvoices',
    layout: 'vendor-hub',
    components: { CurrencySymbol },

    head() {
        return { title: this.$t('hub.invoices') + ' — Vendor Hub' };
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
        ...mapGetters('vendorInvoices', [
            'getInvoicesList',
            'isLoading',
            'getError'
        ]),
        invoices() {
            return this.getInvoicesList;
        },
        filtered() {
            const q = this.searchQuery.trim().toLowerCase();
            return this.invoices.filter(inv => {
                const matchSearch =
                    !q ||
                    [
                        inv.document_number,
                        inv.contact_name,
                        inv.vendor_name,
                        String(inv.id)
                    ]
                        .filter(Boolean)
                        .join(' ')
                        .toLowerCase()
                        .includes(q);
                const matchStatus =
                    this.statusFilter === 'all' ||
                    (inv.status || '').toLowerCase() === this.statusFilter;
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
            this.$store.dispatch('vendorInvoices/fetchInvoicesList');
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
        invAvStyle(inv) {
            const colors = {
                paid: '#EDFAF5',
                overdue: '#FFF0F1',
                unpaid: '#FFF8ED',
                sent: '#EBEEFF',
                draft: '#EAF7F8',
                partial: '#FEF3C7'
            };
            const s = (inv.status || 'draft').toLowerCase();
            return { background: colors[s] || '#EBEEFF', color: '#134F88' };
        },
        badgeClass(inv) {
            const s = (inv.status || '').toLowerCase();
            return (
                {
                    paid: 'up',
                    sent: 'up',
                    partial: 'neu',
                    draft: 'neu',
                    unpaid: 'neu',
                    overdue: 'dn'
                }[s] || 'neu'
            );
        },
        statusLabel(inv) {
            const s = (inv.status || '').toLowerCase();
            const map = {
                paid: this.$t('hub.invoiceStatusPaid'),
                unpaid: this.$t('hub.invoiceStatusUnpaid'),
                partial: this.$t('hub.invoiceStatusPartial'),
                overdue: this.$t('hub.invoiceStatusOverdue'),
                draft: this.$t('hub.quotationStatusDraft'),
                sent: this.$t('hub.invoiceStatusSent')
            };
            return map[s] || inv.status || s;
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
        },
        formatMoney(v) {
            return Number(v).toLocaleString(undefined, {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }
    }
};
</script>

<style scoped>
/* Invoice number avatar */
.inv-av {
    width: 34px;
    height: 34px;
    border-radius: 9px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
</style>
position: fixed; inset: 0; background: rgba(10, 18, 36, 0.45); z-index: 9000;
display: flex; align-items: center; justify-content: center; } .whl-modal-box {
background: #fff; border-radius: 18px; padding: 36px 32px 28px; max-width:
380px; width: 90%; text-align: center; box-shadow: 0 20px 60px rgba(10, 18, 36,
0.22); } .whl-modal-icon-wrap { width: 52px; height: 52px; border-radius: 50%;
background: #fff0f1; display: flex; align-items: center; justify-content:
center; margin: 0 auto 16px; } .whl-modal-icon { width: 28px; height: 28px;
stroke: #cf1020; } .whl-modal-title { font-size: 17px; font-weight: 700; color:
#1a202c; margin: 0 0 8px; } .whl-modal-sub { font-size: 13.5px; color: #6b7280;
line-height: 1.6; margin: 0 0 24px; } .whl-modal-actions { display: flex; gap:
10px; justify-content: center; } .whl-btn-delete { padding: 9px 22px;
border-radius: 9px; background: #cf1020; color: #fff; font-size: 13.5px;
font-weight: 700; border: none; cursor: pointer; } .whl-btn-delete:disabled {
opacity: 0.6; cursor: not-allowed; } .whl-btn-cancel { padding: 9px 22px;
border-radius: 9px;
<style scoped>
/* Invoice number avatar */
.inv-av {
    width: 34px;
    height: 34px;
    border-radius: 9px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
</style>
