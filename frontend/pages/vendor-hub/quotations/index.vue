<template>
    <div>
        <div class="vh-grad-bar vh-a1"></div>

        <!-- Page header -->
        <div class="ph vh-a1">
            <div style="display:flex;align-items:center;gap:10px;">
                <div>
                    <div class="ph-title">{{ $t('hub.quotations') }}</div>
                    <div class="ph-sub">{{ $t('hub.quotationsSub') }}</div>
                </div>
                <button
                    class="ql-star-btn"
                    :class="{ starred: isStarred }"
                    type="button"
                    @click="isStarred = !isStarred"
                >
                    <svg
                        viewBox="0 0 24 24"
                        :fill="isStarred ? '#F59E0B' : 'none'"
                        stroke-width="1.8"
                    >
                        <polygon
                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"
                            :stroke="isStarred ? '#F59E0B' : '#9BA5BC'"
                        />
                    </svg>
                </button>
            </div>
            <div style="display:flex;align-items:center;gap:8px;">
                <nuxt-link
                    :to="localePath('/vendor-hub/quotations/new')"
                    class="btn pri"
                >
                    {{ $t('hub.newQuotation') }}
                </nuxt-link>
                <div class="ql-more-wrap">
                    <button
                        class="ql-more-btn"
                        type="button"
                        @click="showMore = !showMore"
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                            <circle cx="5" cy="12" r="1.5" />
                            <circle cx="12" cy="12" r="1.5" />
                            <circle cx="19" cy="12" r="1.5" />
                        </svg>
                    </button>
                    <div v-if="showMore" class="ql-more-menu">
                        <button @click="showMore = false">Export CSV</button>
                        <button @click="showMore = false">Import</button>
                        <button @click="showMore = false">Settings</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats bar -->
        <div class="ql-stats vh-a2">
            <div
                v-for="st in statCards"
                :key="st.label"
                class="ql-stat"
                :class="{ active: statusFilter === st.label }"
                @click="
                    statusFilter = statusFilter === st.label ? 'all' : st.label
                "
            >
                <div class="ql-stat-val">
                    {{ st.val }}
                </div>
                <div class="ql-stat-label">{{ st.label }}</div>
            </div>
        </div>

        <!-- Table Card -->
        <div class="card ql-card vh-a3">
            <div class="ql-tab-row">
                <button class="ql-tab active" type="button">
                    {{ $t('hub.quotations') }}
                </button>
            </div>
            <div class="ql-search-row">
                <div class="in ql-search-in">
                    <svg viewBox="0 0 24 24" fill="none">
                        <circle cx="11" cy="11" r="7" stroke-width="2" />
                        <path d="M20 20l-3.2-3.2" stroke-width="2" />
                    </svg>
                    <input
                        v-model="searchQuery"
                        :placeholder="$t('hub.searchQuotations')"
                    />
                    <button
                        v-if="searchQuery"
                        class="ql-clr"
                        type="button"
                        @click="searchQuery = ''"
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                            <line x1="18" y1="6" x2="6" y2="18" />
                            <line x1="6" y1="6" x2="18" y2="18" />
                        </svg>
                    </button>
                </div>
            </div>
            <div class="tbl-wrap">
                <table class="ql-table">
                    <thead>
                        <tr>
                            <th class="ql-chk-col">
                                <input
                                    v-model="allChecked"
                                    type="checkbox"
                                    class="ql-checkbox"
                                    @change="toggleAll"
                                />
                            </th>
                            <th class="ql-sortable" @click="toggleSort('date')">
                                {{ $t('hub.quotationIssued') }}
                                <svg
                                    viewBox="0 0 10 14"
                                    fill="none"
                                    class="ql-sort-icon"
                                >
                                    <path
                                        d="M5 1v12M1 9l4 4 4-4"
                                        stroke="currentColor"
                                        stroke-width="1.3"
                                        stroke-linecap="round"
                                    />
                                </svg>
                            </th>
                            <th>{{ $t('hub.quotationStatus') }}</th>
                            <th>{{ $t('hub.quotationCustomer') }}</th>
                            <th class="ql-amount-col">
                                {{ $t('hub.quotationTotal') }}
                            </th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="isLoading">
                            <td colspan="6" class="ql-empty">
                                ⏳ {{ $t('hub.loadingQuotations') }}
                            </td>
                        </tr>
                        <tr v-else-if="sorted.length === 0">
                            <td colspan="6" class="ql-empty">
                                {{ $t('hub.noQuotations') }}
                            </td>
                        </tr>
                        <tr
                            v-for="q in pagedItems"
                            v-else
                            :key="q.id"
                            :class="{ checked: checkedRows.includes(q.id) }"
                        >
                            <td class="ql-chk-col">
                                <input
                                    v-model="checkedRows"
                                    type="checkbox"
                                    :value="q.id"
                                    class="ql-checkbox"
                                />
                            </td>
                            <td
                                class="ql-date-cell"
                                @click="
                                    $router.push(
                                        localePath(
                                            '/vendor-hub/quotations/view/' +
                                                q.id
                                        )
                                    )
                                "
                            >
                                {{ formatDate(q.issued_at || q.created_at) }}
                            </td>
                            <td>
                                <span
                                    class="ql-status-badge"
                                    :class="statusClass(q)"
                                >
                                    {{ statusLabel(q) }}
                                </span>
                            </td>
                            <td>
                                <div class="ql-customer-cell">
                                    <div class="ql-customer-name">
                                        {{
                                            q.contact_name ||
                                                q.vendor_name ||
                                                (q.vendor && q.vendor.name) ||
                                                '—'
                                        }}
                                    </div>
                                    <button
                                        class="ql-est-link"
                                        type="button"
                                        @click="
                                            $router.push(
                                                localePath(
                                                    '/vendor-hub/quotations/view/' +
                                                        q.id
                                                )
                                            )
                                        "
                                    >
                                        {{ q.document_number || '#' + q.id }}
                                    </button>
                                </div>
                            </td>
                            <td class="ql-amount-col mono">
                                <CurrencySymbol />{{ formatMoney(getTotal(q)) }}
                            </td>
                            <td>
                                <div class="ql-row-actions">
                                    <button
                                        class="ql-act-btn"
                                        :title="$t('hub.view')"
                                        @click="
                                            $router.push(
                                                localePath(
                                                    '/vendor-hub/quotations/view/' +
                                                        q.id
                                                )
                                            )
                                        "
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
                                    </button>
                                    <button
                                        class="ql-act-btn"
                                        :title="$t('hub.edit')"
                                        @click="
                                            $router.push(
                                                localePath(
                                                    '/vendor-hub/quotations/edit/' +
                                                        q.id
                                                )
                                            )
                                        "
                                    >
                                        <svg
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke-width="1.8"
                                        >
                                            <path d="M12 20h9" />
                                            <path
                                                d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"
                                            />
                                        </svg>
                                    </button>
                                    <button
                                        v-if="canAccept(q)"
                                        class="ql-act-btn success"
                                        type="button"
                                        :title="$t('hub.acceptQuotation')"
                                        :disabled="acceptingId === q.id"
                                        @click="doAccept(q)"
                                    >
                                        <svg
                                            v-if="acceptingId !== q.id"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke-width="1.8"
                                        >
                                            <path
                                                d="M22 11.08V12a10 10 0 1 1-5.93-9.14"
                                            />
                                            <path d="M22 4L12 14.01l-3-3" />
                                        </svg>
                                        <span v-else>⏳</span>
                                    </button>
                                    <div class="ql-more-row-wrap">
                                        <button
                                            class="ql-act-btn"
                                            @click.stop="toggleRowMenu(q.id)"
                                        >
                                            <svg
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke-width="2"
                                            >
                                                <circle
                                                    cx="5"
                                                    cy="12"
                                                    r="1.5"
                                                />
                                                <circle
                                                    cx="12"
                                                    cy="12"
                                                    r="1.5"
                                                />
                                                <circle
                                                    cx="19"
                                                    cy="12"
                                                    r="1.5"
                                                />
                                            </svg>
                                        </button>
                                        <div
                                            v-if="openRowMenu === q.id"
                                            class="ql-row-menu"
                                        >
                                            <button @click="doDuplicate(q)">
                                                {{
                                                    $t('hub.duplicate') ||
                                                        'Duplicate'
                                                }}
                                            </button>
                                            <div class="menu-div"></div>
                                            <button
                                                class="danger"
                                                @click="
                                                    confirmDelete(q);
                                                    openRowMenu = null;
                                                "
                                            >
                                                {{
                                                    $t('hub.delete') || 'Delete'
                                                }}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="ql-pagination">
                <span class="ql-pg-info">
                    {{ (currentPage - 1) * perPage + 1 }}–{{
                        Math.min(
                            currentPage * perPage,
                            filteredQuotations.length
                        )
                    }}
                    {{ $t('hub.of') }} {{ filteredQuotations.length }}
                    {{ $t('hub.itemsLabel') }}
                </span>
                <div class="ql-pg-controls">
                    <button
                        class="ql-pg-btn"
                        :disabled="currentPage === 1"
                        @click="currentPage--"
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                            <polyline points="15 18 9 12 15 6" />
                        </svg>
                    </button>
                    <template v-for="p in pageNumbers">
                        <button
                            v-if="p !== '…'"
                            :key="p"
                            class="ql-pg-btn"
                            :class="{ active: p === currentPage }"
                            @click="currentPage = p"
                        >
                            {{ p }}
                        </button>
                        <span v-else :key="'e' + p" class="ql-pg-ellipsis"
                            >…</span
                        >
                    </template>
                    <button
                        class="ql-pg-btn"
                        :disabled="currentPage === totalPages"
                        @click="currentPage++"
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                            <polyline points="9 18 15 12 9 6" />
                        </svg>
                    </button>
                </div>
            </div>
            <!-- Delete Confirmation Modal -->
            <transition name="ql-fade">
                <div
                    v-if="showDeleteModal"
                    class="ql-overlay"
                    @click.self="showDeleteModal = false"
                >
                    <div class="ql-modal">
                        <div class="ql-modal-icon">
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke-width="1.5"
                            >
                                <polyline points="3 6 5 6 21 6" />
                                <path
                                    d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"
                                />
                                <line x1="10" y1="11" x2="10" y2="17" />
                                <line x1="14" y1="11" x2="14" y2="17" />
                            </svg>
                        </div>
                        <h3 class="ql-modal-title">
                            {{ $t('hub.quotationDeleteTitle') }}
                        </h3>
                        <p class="ql-modal-sub">
                            {{ $t('hub.quotationDeleteBody') }}
                        </p>
                        <div class="ql-modal-name" v-if="deleteTarget">
                            {{
                                deleteTarget.document_number ||
                                    '#' + deleteTarget.id
                            }}
                        </div>
                        <div class="ql-modal-actions">
                            <button
                                class="vh-btn ghost"
                                type="button"
                                :disabled="deleting"
                                @click="showDeleteModal = false"
                            >
                                {{ $t('hub.cancel') }}
                            </button>
                            <button
                                class="vh-btn danger"
                                type="button"
                                :disabled="deleting"
                                @click="handleDelete"
                            >
                                <span v-if="deleting">⏳</span>
                                {{
                                    deleting
                                        ? $t('hub.deleting') || 'Deleting…'
                                        : $t('hub.quotationDeleteConfirm')
                                }}
                            </button>
                        </div>
                    </div>
                </div>
            </transition>
        </div>
    </div>
</template>

<script>
import { mapGetters } from 'vuex';
import CurrencySymbol from '~/components/elements/CurrencySymbol.vue';

export default {
    name: 'VendorHubQuotations',
    layout: 'vendor-hub',
    components: { CurrencySymbol },

    data() {
        return {
            searchQuery: '',
            statusFilter: 'all',
            currentPage: 1,
            perPage: 12,
            acceptingId: null,
            isStarred: false,
            showMore: false,
            checkedRows: [],
            allChecked: false,
            openRowMenu: null,
            sortKey: 'date',
            sortDir: -1,
            showDeleteModal: false,
            deleting: false,
            deleteTarget: null
        };
    },

    computed: {
        ...mapGetters('vendorQuotations', [
            'getQuotationsList',
            'isLoading',
            'getError'
        ]),

        vendorId() {
            return (
                this.$store.getters['home/getProfile'] &&
                this.$store.getters['home/getProfile'].company &&
                this.$store.getters['home/getProfile'].company.id
            );
        },

        statCards() {
            const list = this.getQuotationsList;
            if (!Array.isArray(list)) return [];
            return [
                {
                    label: this.$t('hub.quotationStatusExpired'),
                    val: list.filter(
                        r => this.computeStatus(r).toLowerCase() === 'expired'
                    ).length
                },
                {
                    label: this.$t('hub.quotationStatusPending'),
                    val: list.filter(r => {
                        const s = (r.status || '').toLowerCase();
                        return (
                            !this.isExpired(r.due_at) &&
                            (s === 'pending' || s === 'draft')
                        );
                    }).length
                },
                {
                    label: this.$t('hub.quotationStatusAccepted'),
                    val: list.filter(r => {
                        const s = (r.status || '').toLowerCase();
                        return s === 'accepted' || s === 'approved';
                    }).length
                }
            ];
        },

        filteredQuotations() {
            const list = this.getQuotationsList;
            if (!Array.isArray(list)) return [];
            const q = this.searchQuery.trim().toLowerCase();
            return list.filter(item => {
                const matchSearch =
                    !q ||
                    [
                        item.document_number,
                        item.vendor_name,
                        item.vendor && item.vendor.name,
                        String(item.id)
                    ]
                        .filter(Boolean)
                        .join(' ')
                        .toLowerCase()
                        .includes(q);
                const matchStatus =
                    this.statusFilter === 'all' ||
                    this.statusFilter ===
                        this.$t(
                            'hub.quotationStatus' +
                                this.computeStatus(item)
                                    .charAt(0)
                                    .toUpperCase() +
                                this.computeStatus(item)
                                    .slice(1)
                                    .toLowerCase()
                        );
                return matchSearch && matchStatus;
            });
        },

        sorted() {
            return [...this.filteredQuotations].sort((a, b) => {
                const va = a.issued_at || a.created_at || '';
                const vb = b.issued_at || b.created_at || '';
                // sortDir: -1 = descending (latest first), 1 = ascending
                if (va > vb) return this.sortDir;
                if (va < vb) return -this.sortDir;
                return 0;
            });
        },

        totalPages() {
            return Math.max(
                1,
                Math.ceil(this.filteredQuotations.length / this.perPage)
            );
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
        },

        pagedItems() {
            const start = (this.currentPage - 1) * this.perPage;
            return this.sorted.slice(start, start + this.perPage);
        }
    },

    watch: {
        searchQuery() {
            this.currentPage = 1;
        },
        statusFilter() {
            this.currentPage = 1;
        },
        vendorId(newVal, oldVal) {
            if (newVal && !oldVal) this.loadQuotations();
        }
    },

    mounted() {
        if (this.vendorId) {
            this.loadQuotations();
        } else {
            setTimeout(() => {
                if (!this.getQuotationsList.length) this.loadQuotations();
            }, 500);
        }
    },

    methods: {
        loadQuotations() {
            this.$store.dispatch('vendorQuotations/fetchQuotationsList', {
                perPage: 100
            });
        },

        retryLoad() {
            this.currentPage = 1;
            this.loadQuotations();
        },

        toggleSort(key) {
            if (this.sortKey === key) this.sortDir *= -1;
            else {
                this.sortKey = key;
                this.sortDir = -1;
            }
        },

        toggleAll() {
            this.checkedRows = this.allChecked
                ? this.sorted.map(r => r.id)
                : [];
        },

        toggleRowMenu(id) {
            this.openRowMenu = this.openRowMenu === id ? null : id;
        },

        doDuplicate(q) {
            this.openRowMenu = null;
            this.$store.commit('vendorQuotations/setDuplicateData', q);
            this.$router.push(this.localePath('/vendor-hub/quotations/new'));
        },

        isExpired(dueAt) {
            return dueAt && new Date(dueAt) < new Date();
        },

        computeStatus(q) {
            if (this.isExpired(q.due_at)) return 'Expired';
            return q.status || 'Pending';
        },

        statusLabel(q) {
            const s = this.computeStatus(q).toLowerCase();
            const map = {
                draft: this.$t('hub.quotationStatusDraft'),
                pending: this.$t('hub.quotationStatusPending'),
                sent: this.$t('hub.quotationStatusSent'),
                approved: this.$t('hub.quotationStatusApproved'),
                accepted: this.$t('hub.quotationStatusAccepted'),
                expired: this.$t('hub.quotationStatusExpired'),
                rejected: this.$t('hub.quotationStatusRejected'),
                refused: this.$t('hub.quotationStatusRejected')
            };
            return map[s] || q.status || s;
        },

        statusClass(q) {
            const s = this.computeStatus(q).toLowerCase();
            return (
                {
                    draft: 'st-draft',
                    pending: 'st-draft',
                    sent: 'st-sent',
                    approved: 'st-approved',
                    accepted: 'st-approved',
                    expired: 'st-expired',
                    rejected: 'st-refused',
                    refused: 'st-refused'
                }[s] || 'st-draft'
            );
        },

        canAccept(q) {
            return this.computeStatus(q).toLowerCase() === 'approved';
        },

        formatDate(dateStr) {
            if (!dateStr) return '—';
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
            return `${d.getDate()} ${months[d.getMonth()]} ${d.getFullYear()}`;
        },

        formatMoney(v) {
            try {
                return Number(v).toLocaleString(undefined, {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            } catch {
                return String(v);
            }
        },

        getTotal(q) {
            // Try totals array from API — prefer grand_total, then sub_total, then last entry
            if (Array.isArray(q.totals) && q.totals.length) {
                const priority = ['grand_total', 'total', 'sub_total'];
                for (const code of priority) {
                    const entry = q.totals.find(t => t.code === code);
                    if (entry && entry.amount != null)
                        return Number(entry.amount);
                }
                const last = q.totals[q.totals.length - 1];
                if (last && last.amount != null) return Number(last.amount);
            }
            // Sum items
            if (Array.isArray(q.items) && q.items.length) {
                return q.items.reduce((s, i) => {
                    const qty = Number(i.quantity ?? i.qty ?? 1);
                    const price = Number(i.unit_price ?? i.price ?? 0);
                    const lineTotal = Number(i.total ?? qty * price);
                    return s + (isNaN(lineTotal) ? 0 : lineTotal);
                }, 0);
            }
            return Number(q.total_amount) || 0;
        },

        formatInt(v) {
            try {
                return Number(v).toLocaleString();
            } catch {
                return String(v);
            }
        },

        confirmDelete(q) {
            this.deleteTarget = q;
            this.showDeleteModal = true;
        },

        async handleDelete() {
            if (!this.deleteTarget) return;
            this.deleting = true;
            try {
                await this.$store.dispatch('vendorQuotations/deleteQuotation', {
                    quotationId: this.deleteTarget.id
                });
                this.showDeleteModal = false;
                this.deleteTarget = null;
                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    successDuration: 2000
                });
                this.$vToastify.success(this.$t('hub.quotationDeletedSuccess'));
                this.loadQuotations();
            } catch (err) {
                const msg =
                    err?.response?.data?.message ||
                    err?.message ||
                    this.$t('hub.quotationDeleteError');
                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    errorDuration: 4000
                });
                this.$vToastify.error(msg);
            } finally {
                this.deleting = false;
            }
        },

        async doAccept(q) {
            this.acceptingId = q.id;
            try {
                await this.$store.dispatch('vendorQuotations/acceptQuotation', {
                    quotationId: q.id
                });
                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    successDuration: 2500
                });
                this.$vToastify.success(
                    this.$t('hub.quotationAcceptedSuccess')
                );
                this.loadQuotations();
            } catch (err) {
                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    errorDuration: 3000
                });
                this.$vToastify.error(
                    (err.response &&
                        err.response.data &&
                        err.response.data.message) ||
                        this.$t('hub.quotationAcceptedError')
                );
            } finally {
                this.acceptingId = null;
            }
        }
    }
};
</script>

<style scoped>
/* ── Delete Modal ── */
.ql-fade-enter-active,
.ql-fade-leave-active {
    transition: opacity 0.18s;
}
.ql-fade-enter,
.ql-fade-leave-to {
    opacity: 0;
}
.ql-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.45);
    z-index: 1000;
    display: flex;
    align-items: center;
    justify-content: center;
}
.ql-modal {
    background: var(--vh-card, #fff);
    border-radius: 16px;
    padding: 32px 28px 24px;
    max-width: 400px;
    width: 90%;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.18);
    text-align: center;
}
.ql-modal-icon svg {
    width: 44px;
    height: 44px;
    stroke: #dc2626;
    margin-bottom: 12px;
}
.ql-modal-title {
    font-size: 18px;
    font-weight: 700;
    color: var(--vh-text1, #111827);
    margin: 0 0 8px;
}
.ql-modal-sub {
    font-size: 13px;
    color: var(--vh-text2, #6b7280);
    margin: 0 0 10px;
}
.ql-modal-name {
    font-size: 14px;
    font-weight: 700;
    color: #134f88;
    background: var(--vh-surface, #f3f4f6);
    border-radius: 8px;
    padding: 6px 14px;
    display: inline-block;
    margin-bottom: 20px;
}
.ql-modal-actions {
    display: flex;
    gap: 10px;
    justify-content: center;
}

/* ── Stats ── */
.ql-stats {
    display: flex;
    justify-content: center;
    gap: 64px;
    margin-bottom: 22px;
    flex-wrap: wrap;
}
.ql-stat {
    text-align: center;
    cursor: pointer;
    padding: 6px 12px;
    border-radius: 10px;
    transition: background 0.15s;
}
.ql-stat:hover {
    background: var(--vh-surface, #f8fafc);
}
.ql-stat.active {
    background: #e8f0fb;
    outline: 1.5px solid #134f88;
}
.ql-stat-val {
    font-family: var(--font-mono, monospace);
    font-size: 32px;
    font-weight: 700;
    color: #134f88;
    letter-spacing: -0.03em;
    line-height: 1;
}
.ql-stat-label {
    font-size: 12px;
    color: var(--vh-text-muted, #6b7280);
    margin-top: 6px;
    font-weight: 500;
}

/* ── Page header ── */
.ph {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 18px 24px 14px;
    gap: 12px;
    flex-wrap: wrap;
}
.ph-title {
    font-size: 20px;
    font-weight: 700;
    color: var(--vh-text1, #111827);
}
.ph-sub {
    font-size: 13px;
    color: var(--vh-text-muted, #6b7280);
    margin-top: 2px;
}

/* ── Star ── */
.ql-star-btn {
    background: none;
    border: none;
    cursor: pointer;
    padding: 2px;
    border-radius: 6px;
}
.ql-star-btn svg {
    width: 18px;
    height: 18px;
}

/* ── Header more ── */
.ql-more-wrap {
    position: relative;
}
.ql-more-btn {
    width: 34px;
    height: 34px;
    border-radius: 9px;
    background: var(--vh-surface, #f8fafc);
    border: 1.5px solid var(--vh-border, #e5e7eb);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
}
.ql-more-btn svg {
    width: 18px;
    height: 18px;
    stroke: var(--vh-text-muted, #6b7280);
}
.ql-more-menu {
    position: absolute;
    right: 0;
    top: calc(100% + 6px);
    background: var(--vh-bg, #fff);
    border: 1px solid var(--vh-border, #e5e7eb);
    border-radius: 11px;
    box-shadow: 0 8px 24px rgba(2, 29, 165, 0.12);
    z-index: 100;
    min-width: 150px;
    overflow: hidden;
}
.ql-more-menu button {
    display: block;
    width: 100%;
    padding: 9px 15px;
    font-size: 13px;
    color: var(--vh-text, #1a202c);
    background: none;
    border: none;
    cursor: pointer;
    text-align: start;
}
.ql-more-menu button:hover {
    background: var(--vh-surface, #f8fafc);
}

/* ── Card ── */
.card {
    background: var(--vh-bg, #fff);
    border: 1px solid var(--vh-border, #e5e7eb);
    border-radius: 12px;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.06);
    overflow: hidden;
}
.ql-card {
    padding: 0;
    background: #fff;
}

/* ── Tab row ── */
.ql-tab-row {
    border-bottom: 2px solid var(--vh-border, #e5e7eb);
    padding: 0 20px;
}
.ql-tab {
    padding: 14px 20px;
    font-size: 13px;
    font-weight: 600;
    color: var(--vh-text-muted, #9ca3af);
    background: none;
    border: none;
    cursor: pointer;
    border-bottom: 2px solid transparent;
    margin-bottom: -2px;
}
.ql-tab.active {
    color: #134f88;
    border-bottom-color: #134f88;
}

/* ── Search row ── */
.ql-search-row {
    padding: 12px 20px;
    border-bottom: 1px solid var(--vh-border, #e5e7eb);
}
.in {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 0 12px;
    border: 1px solid var(--vh-border, #e2e8f0);
    border-radius: 10px;
    background: var(--vh-surface, #f8fafc);
}
.in svg {
    width: 16px;
    height: 16px;
    stroke: var(--vh-text-muted, #9ca3af);
    flex-shrink: 0;
}
.ql-search-in {
    height: 38px;
}
.ql-search-in input {
    flex: 1;
    border: none;
    background: transparent;
    outline: none;
    font-size: 13px;
    color: var(--vh-text, #1a202c);
}
.ql-clr {
    background: none;
    border: none;
    cursor: pointer;
    padding: 2px;
    color: var(--vh-text-muted, #9ca3af);
    display: flex;
    align-items: center;
}
.ql-clr svg {
    width: 13px;
    height: 13px;
    stroke: currentColor;
}

/* ── Table ── */
.tbl-wrap {
    overflow-x: auto;
}
.ql-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}
.ql-table thead tr {
    border-bottom: 1px solid var(--vh-border, #e5e7eb);
}
.ql-table th {
    font-size: 11px;
    font-weight: 700;
    color: var(--vh-text-muted, #9ca3af);
    padding: 10px 14px;
    text-align: start;
    white-space: nowrap;
    user-select: none;
}
.ql-table td {
    padding: 13px 14px;
    border-bottom: 1px solid #f2f4fc;
    vertical-align: middle;
    background: #fff;
}
.ql-table tr:last-child td {
    border-bottom: none;
}
.ql-table tr.checked td {
    background: #f5f7ff;
}
.ql-table tbody tr:hover td {
    background: #f5f7ff;
}
.ql-chk-col {
    width: 40px;
}
.ql-checkbox {
    width: 15px;
    height: 15px;
    cursor: pointer;
    accent-color: #134f88;
}
.ql-sortable {
    cursor: pointer;
}
.ql-sort-icon {
    width: 10px;
    height: 14px;
    margin-inline-start: 5px;
    vertical-align: middle;
}
.ql-amount-col {
    text-align: end;
}
.ql-date-cell {
    font-family: var(--font-mono, monospace);
    font-weight: 600;
    color: var(--vh-text, #1a202c);
    cursor: pointer;
}
.ql-date-cell:hover {
    color: #134f88;
}
.mono {
    font-family: var(--font-mono, monospace);
    font-weight: 700;
}

/* ── Status badges ── */
.ql-status-badge {
    padding: 4px 13px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
    display: inline-block;
}
.st-draft {
    background: #eaf7f8;
    color: #49b8bf;
}
.st-sent {
    background: #ebeeff;
    color: #134f88;
}
.st-approved {
    background: #edfaf5;
    color: #0db889;
}
.st-expired {
    background: #fff0f1;
    color: #cf1020;
}
.st-refused {
    background: #fff7ed;
    color: #c2410c;
}

/* ── Customer cell ── */
.ql-customer-cell {
    display: flex;
    flex-direction: column;
    gap: 2px;
}
.ql-customer-name {
    font-size: 12px;
    color: var(--vh-text-muted, #6b7280);
}
.ql-est-link {
    background: none;
    border: none;
    cursor: pointer;
    font-family: var(--font-mono, monospace);
    font-size: 12.5px;
    color: #134f88;
    font-weight: 700;
    padding: 0;
    text-align: start;
    border-bottom: 1px dotted rgba(19, 79, 136, 0.3);
}
.ql-est-link:hover {
    border-bottom-style: solid;
}

/* ── Row actions ── */
.ql-row-actions {
    display: flex;
    align-items: center;
    gap: 2px;
    justify-content: flex-end;
}
.ql-act-btn {
    width: 30px;
    height: 30px;
    border-radius: 7px;
    background: none;
    border: 1px solid var(--vh-border, #e5e7eb);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--vh-text-muted, #9ca3af);
    transition: all 0.12s;
}
.ql-act-btn svg {
    width: 14px;
    height: 14px;
    stroke: currentColor;
}
.ql-act-btn:hover {
    background: var(--vh-surface, #f8fafc);
    color: #134f88;
}
.ql-act-btn.success:hover {
    color: #0aa96a;
}
.ql-act-btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}
.ql-more-row-wrap {
    position: relative;
}
.ql-row-menu {
    position: absolute;
    right: 0;
    top: calc(100% + 4px);
    min-width: 140px;
    background: var(--vh-bg, #fff);
    border: 1px solid var(--vh-border, #e5e7eb);
    border-radius: 11px;
    box-shadow: 0 8px 24px rgba(2, 29, 165, 0.12);
    z-index: 100;
    overflow: hidden;
}
.ql-row-menu button {
    display: block;
    width: 100%;
    padding: 9px 15px;
    font-size: 13px;
    color: var(--vh-text, #1a202c);
    background: none;
    border: none;
    cursor: pointer;
    text-align: start;
}
.ql-row-menu button:hover {
    background: var(--vh-surface, #f8fafc);
}
.ql-row-menu button.danger {
    color: #cf1020;
}
.menu-div {
    height: 1px;
    background: var(--vh-border, #e5e7eb);
    margin: 4px 0;
}

/* ── Pagination ── */
.ql-pagination {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 20px;
    border-top: 1px solid var(--vh-border, #e5e7eb);
    flex-wrap: wrap;
    gap: 8px;
}
.ql-pg-info {
    font-size: 12px;
    color: var(--vh-text-muted, #9ca3af);
}
.ql-pg-controls {
    display: flex;
    align-items: center;
    gap: 4px;
}
.ql-pg-btn {
    min-width: 32px;
    height: 32px;
    padding: 0 8px;
    border-radius: 7px;
    border: 1.5px solid var(--vh-border, #e5e7eb);
    background: #fff;
    font-size: 13px;
    font-weight: 500;
    color: var(--vh-text1, #374151);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.15s, border-color 0.15s;
}
.ql-pg-btn svg {
    width: 16px;
    height: 16px;
    stroke: var(--vh-text-muted, #6b7280);
}
.ql-pg-btn:hover:not(:disabled) {
    background: #f3f7ff;
    border-color: #134f88;
}
.ql-pg-btn.active {
    background: #134f88;
    border-color: #134f88;
    color: #fff;
}
.ql-pg-btn:disabled {
    opacity: 0.35;
    cursor: not-allowed;
}
.ql-pg-ellipsis {
    font-size: 13px;
    color: var(--vh-text-muted, #9ca3af);
    padding: 0 4px;
}

/* ── Anim ── */
.vh-a1 {
    animation: fadeSlideIn 0.3s ease both;
}
.vh-a2 {
    animation: fadeSlideIn 0.35s 0.05s ease both;
}
.vh-a3 {
    animation: fadeSlideIn 0.35s 0.1s ease both;
}
@keyframes fadeSlideIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* ── Empty ── */
.ql-empty {
    text-align: center;
    padding: 40px;
    color: var(--vh-text-muted, #9ca3af);
    font-size: 13px;
}

/* ── Buttons ── */
.btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 9px 18px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    border: none;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.15s;
}
.btn.pri {
    background: linear-gradient(135deg, #134f88, #1a6bad);
    color: #fff;
}
.btn.pri:hover {
    background: linear-gradient(135deg, #0f3d6b, #134f88);
}
.btn.ghost {
    background: var(--vh-surface, #f8fafc);
    border: 1.5px solid var(--vh-border, #e5e7eb);
    color: var(--vh-text, #1a202c);
}
</style>
