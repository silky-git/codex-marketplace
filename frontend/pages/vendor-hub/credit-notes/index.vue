<template>
    <div>
        <!-- Animated gradient accent bar -->
        <div class="vh-grad-bar vh-a1"></div>

        <!-- Page header -->
        <div class="vh-ph vh-a1">
            <div>
                <div class="vh-ph-title">{{ $t('hub.creditNotes') }}</div>
                <div class="vh-ph-sub">{{ $t('hub.creditNotesSub') }}</div>
            </div>
            <div class="vh-ph-actions"></div>
        </div>

        <!-- Credit Notes table card -->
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
                            :placeholder="$t('hub.searchCreditNotes')"
                        />
                    </div>
                    <select
                        v-model="statusFilter"
                        class="vh-sel"
                        :aria-label="$t('hub.status')"
                    >
                        <option value="all">{{ $t('hub.all') }}</option>
                        <option value="approved">{{
                            $t('hub.creditNoteStatusApproved')
                        }}</option>
                        <option value="pending">{{
                            $t('hub.creditNoteStatusPending')
                        }}</option>
                        <option value="voided">{{
                            $t('hub.creditNoteStatusVoided')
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
                <p>{{ $t('hub.loadingCreditNotes') }}</p>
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
                <div class="vh-empty-icon">📋</div>
                <p>
                    {{
                        searchQuery || statusFilter !== 'all'
                            ? $t('hub.noCreditNoteFilterResults')
                            : $t('hub.noCreditNotes')
                    }}
                </p>
            </div>

            <!-- Table -->
            <div v-else class="vh-tbl-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>{{ $t('hub.creditNoteNumber') }}</th>
                            <th>{{ $t('hub.creditNoteCustomer') }}</th>
                            <th>{{ $t('hub.creditNoteIssuedAt') }}</th>
                            <th>{{ $t('hub.creditNoteAmount') }}</th>
                            <th>{{ $t('hub.status') }}</th>
                            <th>{{ $t('hub.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="cn in paginated" :key="cn.id">
                            <!-- Credit Note # with avatar -->
                            <td>
                                <div class="vh-pc">
                                    <div class="cn-av" :style="cnAvStyle(cn)">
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
                                            <path d="M9 15l2 2 4-4" />
                                        </svg>
                                    </div>
                                    <div>
                                        <nuxt-link
                                            :to="
                                                localePath(
                                                    '/vendor-hub/credit-notes/view/' +
                                                        cn.id
                                                )
                                            "
                                            class="vh-pnm vh-pnm-link"
                                        >
                                            {{
                                                cn.document_number ||
                                                    '#' + cn.id
                                            }}
                                        </nuxt-link>
                                        <div class="vh-psk">
                                            {{ cn.reference || '—' }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <!-- Customer -->
                            <td>{{ cn.contact_name || '—' }}</td>
                            <!-- Issue date -->
                            <td class="vh-mono">
                                {{ formatDate(cn.issued_at) }}
                            </td>
                            <!-- Amount -->
                            <td class="vh-mono" style="font-weight:700;">
                                <CurrencySymbol />{{
                                    formatMoney(cn.total_amount || 0)
                                }}
                            </td>
                            <!-- Status badge -->
                            <td>
                                <span class="vh-tg" :class="badgeClass(cn)">
                                    {{ statusLabel(cn) }}
                                </span>
                            </td>
                            <!-- Actions -->
                            <td>
                                <div class="vh-row-actions">
                                    <nuxt-link
                                        :to="
                                            localePath(
                                                '/vendor-hub/credit-notes/view/' +
                                                    cn.id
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
    name: 'VendorHubCreditNotes',
    layout: 'vendor-hub',
    components: { CurrencySymbol },

    head() {
        return { title: this.$t('hub.creditNotes') + ' — Vendor Hub' };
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
        ...mapGetters('vendorCreditNotes', [
            'getCreditNotesList',
            'isLoading',
            'getError'
        ]),
        creditNotes() {
            return this.getCreditNotesList;
        },
        filtered() {
            const q = this.searchQuery.trim().toLowerCase();
            return this.creditNotes.filter(cn => {
                const matchSearch =
                    !q ||
                    [
                        cn.document_number,
                        cn.contact_name,
                        cn.reference,
                        String(cn.id)
                    ]
                        .filter(Boolean)
                        .join(' ')
                        .toLowerCase()
                        .includes(q);
                const matchStatus =
                    this.statusFilter === 'all' ||
                    (cn.status || '').toLowerCase() === this.statusFilter;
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
            this.$store.dispatch('vendorCreditNotes/fetchCreditNotesList');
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
        cnAvStyle(cn) {
            const colors = {
                approved: '#EDFAF5',
                pending: '#FFF8ED',
                voided: '#FFF0F1',
                draft: '#EAF7F8'
            };
            const s = (cn.status || 'draft').toLowerCase();
            return { background: colors[s] || '#EBEEFF', color: '#134F88' };
        },
        badgeClass(cn) {
            const s = (cn.status || '').toLowerCase();
            return (
                {
                    approved: 'up',
                    pending: 'neu',
                    voided: 'dn',
                    draft: 'neu'
                }[s] || 'neu'
            );
        },
        statusLabel(cn) {
            const s = (cn.status || '').toLowerCase();
            const map = {
                approved: this.$t('hub.creditNoteStatusApproved'),
                pending: this.$t('hub.creditNoteStatusPending'),
                voided: this.$t('hub.creditNoteStatusVoided'),
                draft: this.$t('hub.creditNoteStatusDraft')
            };
            return map[s] || cn.status || s;
        },
        formatDate(dateStr) {
            if (!dateStr) return '—';
            try {
                return new Intl.DateTimeFormat(
                    this.$i18n.locale === 'ar' ? 'ar-SA' : 'en-US',
                    { year: 'numeric', month: 'short', day: 'numeric' }
                ).format(new Date(dateStr));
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

<style scoped lang="scss">
.cn-av {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
</style>
