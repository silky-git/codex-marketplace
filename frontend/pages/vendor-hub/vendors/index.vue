<template>
    <div>
        <div class="vh-grad-bar vn-a1"></div>

        <!-- Page header -->
        <div class="vn-ph vn-a1">
            <div>
                <div class="vn-ph-title">{{ $t('hub.vendorList') || 'Vendor List' }}</div>
                <div class="vn-ph-sub">{{ $t('hub.vendorListSub') || 'List, view mode, actions, add, edit, and full vendors workflow coverage.' }}</div>
            </div>
            <div style="display:flex;align-items:center;gap:8px;">
                <button class="vn-btn ghost" type="button">{{ $t('hub.export') || 'Export' }}</button>
                <button class="vn-btn pri" type="button" @click="openModal()">{{ $t('hub.newVendor') || 'New Vendor' }}</button>
            </div>
        </div>

        <!-- Table card -->
        <div class="card vn-card vn-a2">

            <!-- Toolbar -->
            <div class="vn-toolbar">
                <div class="vn-toolbar-left">
                    <!-- Search -->
                    <div class="in vn-search-in">
                        <svg viewBox="0 0 24 24" fill="none">
                            <circle cx="11" cy="11" r="7" stroke-width="2" />
                            <   path d="M20 20l-3.2-3.2" stroke-width="2" />
                        </svg>
                        <input v-model="searchQuery" :placeholder="$t('hub.vendorSearch') || 'Search by name, email, location…'" />
                        <button v-if="searchQuery" class="vn-clr" type="button" @click="searchQuery = ''">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                                <line x1="18" y1="6" x2="6" y2="18" />
                                <line x1="6" y1="6" x2="18" y2="18" />
                            </svg>
                        </button>
                    </div>

                    <!-- Status filter -->
                    <div class="vn-sel-wrap">
                        <select v-model="statusFilter" class="vn-sel">
                            <option value="all">{{ $t('hub.allStatus') || 'All Status' }}</option>
                            <option value="active">{{ $t('hub.vendorStatusActive') || 'Active' }}</option>
                            <option value="pending">{{ $t('hub.vendorStatusPending') || 'Pending' }}</option>
                            <option value="inactive">{{ $t('hub.vendorStatusInactive') || 'Inactive' }}</option>
                        </select>
                        <svg class="vn-sel-arrow" viewBox="0 0 24 24" fill="none" stroke-width="2">
                            <polyline points="6 9 12 15 18 9" />
                        </svg>
                    </div>

                    <!-- Type filter -->
                    <div class="vn-sel-wrap">
                        <select v-model="typeFilter" class="vn-sel">
                            <option value="all">{{ $t('hub.allTypes') || 'All Types' }}</option>
                            <option v-for="t in vendorTypes" :key="t" :value="t">{{ capitalize(t) }}</option>
                        </select>
                        <svg class="vn-sel-arrow" viewBox="0 0 24 24" fill="none" stroke-width="2">
                            <polyline points="6 9 12 15 18 9" />
                        </svg>
                    </div>
                </div>

                <div class="vn-toolbar-right">
                    <button class="vn-btn ghost sm" type="button" @click="resetFilters">
                        {{ $t('hub.reset') || 'Reset' }}
                    </button>
                    <button class="vn-btn outline sm" type="button" :disabled="!checkedRows.length">
                        {{ $t('hub.shareSelected') || 'Share Selected' }}
                        <span v-if="checkedRows.length" class="vn-sel-count">{{ checkedRows.length }}</span>
                    </button>
                </div>
            </div>

            <!-- Loading -->
            <div v-if="isLoading" class="vn-empty">
                <div class="vn-empty-icon">⏳</div>
                <p>Loading vendors…</p>
            </div>

            <!-- Error -->
            <div v-else-if="loadError" class="vn-empty">
                <div class="vn-empty-icon">⚠️</div>
                <p>{{ loadError }}</p>
                <button class="vn-btn pri" type="button" @click="load">Retry</button>
            </div>

            <!-- Table -->
            <div v-else class="tbl-wrap">
                <table class="vn-table">
                    <thead>
                        <tr>
                            <th class="vn-chk-col">
                                <input v-model="allChecked" type="checkbox" class="vn-checkbox" @change="toggleAll" />
                            </th>
                            <th>{{ $t('hub.vendorStatus') || 'Status' }}</th>
                            <th>{{ $t('hub.vendorName') || 'Vendor' }}</th>
                            <th>{{ $t('hub.vendorContact') || 'Contact' }}</th>
                            <th>{{ $t('hub.vendorCity') || 'Location' }}</th>
                            <th>{{ $t('hub.vendorType') || 'Type' }}</th>
                            <th>{{ $t('hub.vendorBills') || 'Bills' }}</th>
                            <th class="vn-th-right">{{ $t('hub.vendorTotalAmount') || 'Total Amount' }}</th>
                            <th>{{ $t('hub.vendorLastUpdate') || 'Last Bill' }}</th>
                            <th class="vn-th-actions">{{ $t('hub.actions') || 'Actions' }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="!filtered.length">
                            <td colspan="10" class="vn-empty">
                                {{ searchQuery || statusFilter !== 'all' || categoryFilter !== 'all'
                                    ? 'No vendors match your filter.'
                                    : 'No vendors yet.' }}
                            </td>
                        </tr>
                        <tr
                            v-for="v in paginated"
                            v-else
                            :key="v.id"
                            :class="{ 'vn-row-checked': checkedRows.includes(v.id) }"
                        >
                            <td class="vn-chk-col">
                                <input v-model="checkedRows" type="checkbox" :value="v.id" class="vn-checkbox" />
                            </td>
                            <td>
                                <span class="vn-status-badge" :class="statusClass(v.status)">
                                    <span class="vn-status-dot"></span>
                                    {{ statusLabel(v.status) }}
                                </span>
                            </td>
                            <td>
                                <div class="vn-vendor-cell">
                                    <div class="vn-avatar">
                                        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.5">
                                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                            <circle cx="12" cy="7" r="4" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="vn-vendor-name">{{ v.name }}</div>
                                        <div class="vn-vendor-code">{{ v.code }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="vn-contact-name">{{ v.contactName }}</div>
                                <div class="vn-contact-email">{{ v.contactEmail }}</div>
                            </td>
                            <td class="vn-city-col">{{ v.city || '—' }}</td>
                            <td class="vn-cat-col">{{ capitalize(v.type) || '—' }}</td>
                            <td class="vn-terms-col">{{ v.billsCount || 0 }}</td>
                            <td class="vn-credit-col">
                                <div class="vn-credit-val">
                                    <span class="vn-currency">{{ v.currency_code || 'SAR' }}</span>
                                    <span class="vn-credit-num">{{ formatMoney(v.totalAmount || 0) }}</span>
                                </div>
                            </td>
                            <td class="vn-date-col">{{ formatDate(v.lastUpdate) }}</td>
                            <td class="vn-td-actions">
                                <div class="vn-row-actions">
                                    <button class="vn-act-btn" type="button" title="View" @click="openViewModal(v)">
                                        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                                            <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                    </button>
                                    <button class="vn-act-btn" type="button" title="Edit" @click="openModal(v)">
                                        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                                            <path d="M12 20h9" />
                                            <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z" />
                                        </svg>
                                    </button>
                                    <button class="vn-act-btn" type="button" title="Send email">
                                        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                                            <polyline points="22,6 12,13 2,6" />
                                        </svg>
                                    </button>
                                    <button class="vn-act-btn danger" type="button" title="Delete">
                                        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                                            <polyline points="3 6 5 6 21 6" />
                                            <path d="M19 6l-1 14H6L5 6" />
                                            <path d="M10 11v6" />
                                            <path d="M14 11v6" />
                                            <path d="M9 6V4h6v2" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Footer -->
            <div class="vn-footer">
                <span class="vn-footer-info">
                    {{ filtered.length }} records shown · responsive procurement grid
                </span>
                <div class="vn-pg-controls">
                    <button class="vn-pg-btn" type="button" :disabled="currentPage === 1" @click="currentPage--">
                        Prev
                    </button>
                    <button class="vn-pg-btn" type="button" :disabled="currentPage === totalPages" @click="currentPage++">
                        Next
                    </button>
                </div>
            </div>
        </div>

        <!-- ══ Vendor View Modal ══ -->
        <transition name="vn-modal">
            <div v-if="showViewModal" class="vn-modal-backdrop" @mousedown.self="closeViewModal">
                <div class="vn-modal vn-view-modal" role="dialog" aria-modal="true">

                    <!-- Header -->
                    <div class="vn-modal-hd">
                        <div>
                            <div class="vn-modal-title">Vendor View Mode</div>
                            <div class="vn-modal-sub">Read-only preview for vendor details with quick share action.</div>
                        </div>
                        <button class="vn-modal-close" type="button" @click="closeViewModal">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                                <line x1="18" y1="6" x2="6" y2="18" /><line x1="6" y1="6" x2="18" y2="18" />
                            </svg>
                        </button>
                    </div>

                    <!-- Sub-header: vendor name + actions -->
                    <div v-if="viewVendor" class="vn-view-subhd">
                        <div>
                            <div class="vn-view-name">Vendor {{ viewVendor.code }}</div>
                            <div class="vn-view-meta">
                                {{ viewVendor.name }}
                                <template v-if="viewVendor.contactEmail">· {{ viewVendor.contactEmail }}</template>
                            </div>
                        </div>
                        <div style="display:flex;gap:8px;">
                            <button class="vn-btn ghost sm" type="button" @click="shareViewByEmail">Share by Email</button>
                            <button class="vn-btn pri sm" type="button" @click="switchToEdit">Edit Record</button>
                        </div>
                    </div>

                    <!-- Body -->
                    <div v-if="viewVendor" class="vn-view-body">

                        <!-- Row 1: Profile + Contact -->
                        <div class="vn-view-row2">
                            <!-- Vendor Profile card -->
                            <div class="vn-view-card">
                                <div class="vn-view-card-title">Vendor Profile</div>
                                <div class="vn-view-profile-name">{{ viewVendor.name }}</div>
                                <div class="vn-view-profile-line">{{ viewVendor.code }}</div>
                                <div class="vn-view-profile-line">{{ capitalize(viewVendor.type) || '—' }}</div>
                                <div class="vn-view-profile-line">
                                    <span class="vn-status-badge" :class="statusClass(viewVendor.status)" style="font-size:11px;padding:3px 10px;">
                                        <span class="vn-status-dot"></span>
                                        {{ statusLabel(viewVendor.status) }}
                                    </span>
                                </div>
                            </div>

                            <!-- Contact card -->
                            <div class="vn-view-card">
                                <div class="vn-view-card-title">Contact</div>
                                <div class="vn-view-contact-name">{{ viewVendor.contactName || '—' }}</div>
                                <div class="vn-view-contact-line">{{ viewVendor.contactEmail || viewVendor.email || '—' }}</div>
                                <div class="vn-view-contact-line">{{ viewVendor.phone || '—' }}</div>
                                <div class="vn-view-contact-line">{{ viewVendor.city || '—' }}</div>
                            </div>
                        </div>

                        <!-- Row 2: Financial Summary + Notes -->
                        <div class="vn-view-row2">
                            <!-- Financial Summary card -->
                            <div class="vn-view-card">
                                <div class="vn-view-card-title">Financial Summary</div>
                                <div class="vn-view-terms-line">Currency: {{ viewVendor.currency_code || 'SAR' }}</div>
                                <div class="vn-view-terms-line">Total Billed: {{ viewVendor.currency_code || 'SAR' }} {{ formatMoney(viewVendor.totalAmount || 0) }}</div>
                                <div class="vn-view-terms-line">Bills Count: {{ viewVendor.billsCount || 0 }}</div>
                            </div>

                            <!-- Notes card -->
                            <div class="vn-view-card">
                                <div class="vn-view-card-title">Notes</div>
                                <div class="vn-view-notes-text">{{ viewVendor.notes || viewVendor.address || '—' }}</div>
                            </div>
                        </div>

                        <!-- Details grid table -->
                        <div class="vn-view-grid-card">
                            <table class="vn-view-grid">
                                <thead>
                                    <tr>
                                        <th>Field</th>
                                        <th>Value</th>
                                        <th>Field</th>
                                        <th>Value</th>
                                        <th>Field</th>
                                        <th>Value</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="vn-grid-field">Email</td>
                                        <td class="vn-grid-val">{{ viewVendor.email || '—' }}</td>
                                        <td class="vn-grid-field">Phone</td>
                                        <td class="vn-grid-val">{{ viewVendor.phone || '—' }}</td>
                                        <td class="vn-grid-field">Location</td>
                                        <td class="vn-grid-val">{{ viewVendor.city || '—' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="vn-grid-field">Type</td>
                                        <td class="vn-grid-val">{{ capitalize(viewVendor.type) || '—' }}</td>
                                        <td class="vn-grid-field">Currency</td>
                                        <td class="vn-grid-val">{{ viewVendor.currency_code || 'SAR' }}</td>
                                        <td class="vn-grid-field">Total Billed</td>
                                        <td class="vn-grid-val">{{ viewVendor.currency_code }} {{ formatMoney(viewVendor.totalAmount || 0) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Bills table -->
                        <div v-if="viewVendor.bills && viewVendor.bills.length" class="vn-view-grid-card">
                            <div style="padding:14px 18px 10px;font-size:13px;font-weight:700;color:var(--vh-text1,#111827);">
                                Bills ({{ viewVendor.bills.length }})
                            </div>
                            <table class="vn-view-grid">
                                <thead>
                                    <tr>
                                        <th>Document #</th>
                                        <th>Status</th>
                                        <th>Amount</th>
                                        <th>Issued</th>
                                        <th>Due</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="bill in viewVendor.bills" :key="bill.id">
                                        <td class="vn-grid-val" style="font-family:var(--font-mono,monospace);font-size:12.5px;">{{ bill.document_number }}</td>
                                        <td>
                                            <span class="vn-status-badge" :class="'st-' + (bill.status || 'draft')" style="font-size:11px;padding:3px 10px;">
                                                <span class="vn-status-dot"></span>
                                                {{ capitalize(bill.status) }}
                                            </span>
                                        </td>
                                        <td class="vn-grid-val" style="font-family:var(--font-mono,monospace);">{{ bill.currency_code }} {{ formatMoney(bill.amount || 0) }}</td>
                                        <td class="vn-grid-val">{{ formatDate(bill.issued_at) }}</td>
                                        <td class="vn-grid-val">{{ formatDate(bill.due_at) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </transition>

        <!-- ══ New / Edit Vendor Modal ══ -->
        <transition name="vn-modal">
            <div v-if="showModal" class="vn-modal-backdrop" @mousedown.self="closeModal">
                <div class="vn-modal" role="dialog" aria-modal="true">

                    <!-- Modal header -->
                    <div class="vn-modal-hd">
                        <div>
                            <div class="vn-modal-title">{{ editingId ? 'Edit Vendor' : 'New Vendor' }}</div>
                            <div class="vn-modal-sub">Capture vendor information, items, notes, and share options.</div>
                        </div>
                        <button class="vn-modal-close" type="button" @click="closeModal">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                                <line x1="18" y1="6" x2="6" y2="18" /><line x1="6" y1="6" x2="18" y2="18" />
                            </svg>
                        </button>
                    </div>

                    <!-- Modal body -->
                    <div class="vn-modal-body">

                        <!-- Left: form -->
                        <div class="vn-modal-form">

                            <!-- Vendor Details -->
                            <div class="vn-form-section">
                                <div class="vn-form-section-title">Vendor Details</div>

                                <div class="vn-form-row">
                                    <div class="vn-field">
                                        <label class="vn-label">Vendor Name</label>
                                        <input v-model="form.name" class="vn-input" type="text" placeholder="" />
                                    </div>
                                    <div class="vn-field">
                                        <label class="vn-label">Vendor Code</label>
                                        <input v-model="form.code" class="vn-input" type="text" :placeholder="nextCode" readonly />
                                    </div>
                                </div>

                                <div class="vn-form-row">
                                    <div class="vn-field">
                                        <label class="vn-label">Email</label>
                                        <input v-model="form.email" class="vn-input" type="email" placeholder="" />
                                    </div>
                                    <div class="vn-field">
                                        <label class="vn-label">Phone</label>
                                        <input v-model="form.phone" class="vn-input" type="tel" placeholder="" />
                                    </div>
                                </div>

                                <div class="vn-form-row">
                                    <div class="vn-field">
                                        <label class="vn-label">Status</label>
                                        <div class="vn-input-sel-wrap">
                                            <select v-model="form.status" class="vn-input vn-input-sel">
                                                <option value="active">Active</option>
                                                <option value="inactive">Inactive</option>
                                            </select>
                                            <svg class="vn-input-arrow" viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="6 9 12 15 18 9" /></svg>
                                        </div>
                                    </div>
                                    <div class="vn-field">
                                        <label class="vn-label">Type</label>
                                        <div class="vn-input-sel-wrap">
                                            <select v-model="form.type" class="vn-input vn-input-sel">
                                                <option value="vendor">Vendor</option>
                                                <option value="customer">Customer</option>
                                            </select>
                                            <svg class="vn-input-arrow" viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="6 9 12 15 18 9" /></svg>
                                        </div>
                                    </div>
                                </div>

                                <div class="vn-form-row">
                                    <div class="vn-field">
                                        <label class="vn-label">Location</label>
                                        <input v-model="form.city" class="vn-input" type="text" placeholder="" />
                                    </div>
                                    <div class="vn-field">
                                        <label class="vn-label">Currency</label>
                                        <div class="vn-input-sel-wrap">
                                            <select v-model="form.currency_code" class="vn-input vn-input-sel">
                                                <option value="SAR">SAR</option>
                                                <option value="USD">USD</option>
                                                <option value="EUR">EUR</option>
                                                <option value="GBP">GBP</option>
                                            </select>
                                            <svg class="vn-input-arrow" viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="6 9 12 15 18 9" /></svg>
                                        </div>
                                    </div>
                                </div>

                                <div class="vn-form-row">
                                    <div class="vn-field vn-field-full">
                                        <label class="vn-label">Contact Person</label>
                                        <input v-model="form.contactName" class="vn-input" type="text" placeholder="" />
                                    </div>
                                </div>

                                <div class="vn-form-row">
                                    <div class="vn-field vn-field-full">
                                        <label class="vn-label">Address / Notes</label>
                                        <textarea v-model="form.address" class="vn-textarea" rows="3" placeholder=""></textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- Vendor Notes -->
                            <div class="vn-form-section">
                                <div class="vn-form-section-title">Vendor Notes</div>
                                <div class="vn-form-row">
                                    <div class="vn-field vn-field-full">
                                        <label class="vn-label vn-label-upper">Operational Remarks</label>
                                        <textarea v-model="form.notes" class="vn-textarea" rows="4" placeholder="Compliance, onboarding, commercial terms, banking info…"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Right: summary panel -->
                        <div class="vn-modal-summary">
                            <div class="vn-summary-title">Summary</div>
                            <div class="vn-summary-row">
                                <span class="vn-summary-lbl">Vendor Code</span>
                                <span class="vn-summary-val mono">{{ form.code || nextCode }}</span>
                            </div>
                            <div class="vn-summary-row">
                                <span class="vn-summary-lbl">Status</span>
                                <span class="vn-summary-val bold">{{ capitalize(form.status) }}</span>
                            </div>
                            <div class="vn-summary-row">
                                <span class="vn-summary-lbl">Type</span>
                                <span class="vn-summary-val bold">{{ capitalize(form.type) || '—' }}</span>
                            </div>
                            <div class="vn-summary-row">
                                <span class="vn-summary-lbl">Currency</span>
                                <span class="vn-summary-val bold">{{ form.currency_code || 'SAR' }}</span>
                            </div>
                            <div class="vn-summary-row">
                                <span class="vn-summary-lbl">Email</span>
                                <span class="vn-summary-val">{{ form.email || '—' }}</span>
                            </div>
                            <div class="vn-summary-row">
                                <span class="vn-summary-lbl">Phone</span>
                                <span class="vn-summary-val">{{ form.phone || '—' }}</span>
                            </div>

                            <div class="vn-summary-tip">
                                Every procurement document in this screen can be shared by email. Use the share action from the list or the share button inside view mode.
                            </div>
                        </div>
                    </div>

                    <!-- Modal footer -->
                    <div class="vn-modal-ft">
                        <button class="vn-btn ghost sm" type="button" @click="shareByEmail">Share by Email</button>
                        <div style="display:flex;gap:8px;">
                            <button class="vn-btn ghost sm" type="button" @click="closeModal">Close</button>
                            <button class="vn-btn outline sm" type="button" :disabled="formSaving" @click="saveRecord('inactive')">Save as Inactive</button>
                            <button class="vn-btn pri sm" type="button" :disabled="formSaving || !form.name" @click="saveRecord('active')">
                                <span v-if="formSaving">Saving…</span>
                                <span v-else>Save Record</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </transition>
    </div>
</template>

<script>
import Repository, { publicApiUrl } from '~/repositories/repository.js';

const getCompanyID = () => localStorage.getItem('companyID');

/**
 * Maps a raw API vendor object to the UI vendor structure.
 * API fields: id, name, email, phone, currency_code, enabled, type, location, bills[]
 */
function mapVendor(raw) {
    const bills = Array.isArray(raw.bills) ? raw.bills : [];
    const totalAmount = bills.reduce((sum, b) => sum + parseFloat(b.amount || 0), 0);
    const latestBill = bills.length
        ? bills.reduce((latest, b) => (b.issued_at > (latest.issued_at || '')) ? b : latest, bills[0])
        : null;
    return {
        id: raw.id,
        name: raw.name || '',
        code: 'VND-' + String(raw.id).padStart(4, '0'),
        contactName: raw.name || '',
        contactEmail: raw.email || '',
        email: raw.email || '',
        phone: raw.phone || '',
        city: raw.location || '',
        type: raw.type || '',
        currency_code: raw.currency_code || 'SAR',
        enabled: raw.enabled,
        status: raw.enabled ? 'active' : 'inactive',
        totalAmount,
        billsCount: bills.length,
        bills,
        lastUpdate: latestBill ? latestBill.issued_at : '',
    };
}

export default {
    name: 'VendorHubVendors',
    layout: 'vendor-hub',

    head() {
        return { title: (this.$t('hub.vendorList') || 'Vendor List') + ' — Vendor Hub' };
    },

    data() {
        return {
            vendors: [],
            isLoading: false,
            loadError: null,
            searchQuery: '',
            statusFilter: 'all',
            typeFilter: 'all',
            currentPage: 1,
            perPage: 25,
            checkedRows: [],
            allChecked: false,
            /* modal */
            showModal: false,
            editingId: null,
            formSaving: false,
            form: {
                name: '', code: '', email: '', phone: '',
                status: 'active', type: 'vendor', city: '',
                currency_code: 'SAR', contactName: '', enabled: 1,
                address: '', notes: '',
            },
            /* view modal */
            showViewModal: false,
            viewVendor: null,
        };
    },

    watch: {
        searchQuery()    { this.currentPage = 1; },
        statusFilter()   { this.currentPage = 1; },
        typeFilter() { this.currentPage = 1; },
    },

    computed: {
        nextCode() {
            if (!this.vendors.length) return 'VND-1000';
            const nums = this.vendors.map(v => parseInt((v.code || '0').replace(/\D/g, ''), 10)).filter(n => !isNaN(n));
            const max = Math.max(0, ...nums);
            return 'VND-' + String(max + 1).padStart(4, '0');
        },
        vendorTypes() {
            const types = this.vendors.map(v => v.type).filter(Boolean);
            return [...new Set(types)].sort();
        },
        filtered() {
            const q = this.searchQuery.trim().toLowerCase();
            return this.vendors.filter(v => {
                const matchSearch = !q || [v.name, v.code, v.contactName, v.contactEmail, v.city, v.type]
                    .filter(Boolean).join(' ').toLowerCase().includes(q);
                const matchStatus = this.statusFilter === 'all' || (v.status || '').toLowerCase() === this.statusFilter;
                const matchType   = this.typeFilter   === 'all' || (v.type   || '') === this.typeFilter;
                return matchSearch && matchStatus && matchType;
            });
        },
        paginated() {
            const start = (this.currentPage - 1) * this.perPage;
            return this.filtered.slice(start, start + this.perPage);
        },
        totalPages() {
            return Math.max(1, Math.ceil(this.filtered.length / this.perPage));
        },
    },

    mounted() { this.load(); },

    methods: {
        async load() {
            this.isLoading = true;
            this.loadError = null;
            try {
                const companyID = getCompanyID();
                const url = `${publicApiUrl}/${companyID}/api/v2/hub/purchases/vendors`;
                const response = await Repository.get(url);
                const data = response.data;
                // API returns: { success, message, data: { current_page, data: [...vendors], total, ... } }
                const paginatedData = data.data || {};
                const rawList = Array.isArray(paginatedData)
                    ? paginatedData
                    : Array.isArray(paginatedData.data)
                        ? paginatedData.data
                        : data.vendors || [];
                this.vendors = rawList.map(mapVendor);
            } catch (err) {
                console.error('Failed to load vendors:', err);
                this.loadError = 'Failed to load vendors. Please try again.';
                this.vendors = [];
            } finally {
                this.isLoading = false;
            }
        },
        resetFilters() {
            this.searchQuery  = '';
            this.statusFilter = 'all';
            this.typeFilter   = 'all';
            this.currentPage  = 1;
        },
        toggleAll() {
            this.checkedRows = this.allChecked ? this.paginated.map(v => v.id) : [];
        },
        statusClass(status) {
            return 'st-' + ((status || '').toLowerCase() || 'pending');
        },
        statusLabel(status) {
            const map = {
                active:   this.$t('hub.vendorStatusActive')   || 'Active',
                pending:  this.$t('hub.vendorStatusPending')  || 'Pending',
                inactive: this.$t('hub.vendorStatusInactive') || 'Inactive',
            };
            return map[(status || '').toLowerCase()] || status || '—';
        },
        formatDate(dateStr) {
            if (!dateStr) return '—';
            try {
                const d = new Date(dateStr);
                const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
                return `${d.getDate()} ${months[d.getMonth()]}\n${d.getFullYear()}`;
            } catch { return dateStr; }
        },
        formatMoney(v) {
            return Number(v).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        },
        capitalize(s) {
            return s ? s.charAt(0).toUpperCase() + s.slice(1) : '';
        },
        openModal(vendor = null) {
            if (vendor) {
                this.editingId = vendor.id;
                this.form = {
                    name: vendor.name || '',
                    code: vendor.code || '',
                    email: vendor.contactEmail || vendor.email || '',
                    phone: vendor.phone || '',
                    status: vendor.status || 'active',
                    type: vendor.type || 'vendor',
                    city: vendor.city || '',
                    currency_code: vendor.currency_code || 'SAR',
                    contactName: vendor.contactName || '',
                    enabled: vendor.enabled != null ? vendor.enabled : 1,
                    address: vendor.address || '',
                    notes: vendor.notes || '',
                };
            } else {
                this.editingId = null;
                this.form = {
                    name: '', code: '', email: '', phone: '',
                    status: 'active', type: 'vendor', city: '',
                    currency_code: 'SAR', contactName: '', enabled: 1,
                    address: '', notes: '',
                };
            }
            this.showModal = true;
            document.body.style.overflow = 'hidden';
        },
        closeModal() {
            this.showModal = false;
            document.body.style.overflow = '';
        },
        async saveRecord(status) {
            if (!this.form.name) return;
            this.formSaving = true;
            const payload = {
                name: this.form.name,
                email: this.form.email,
                phone: this.form.phone,
                type: this.form.type || 'vendor',
                currency_code: this.form.currency_code || 'SAR',
                enabled: status === 'active' ? 1 : 0,
                location: this.form.city,
            };
            try {
                const companyID = getCompanyID();
                const apiBase = `${publicApiUrl}/${companyID}/api/v2/hub/purchases/vendors`;
                if (this.editingId) {
                    const res = await Repository.put(`${apiBase}/${this.editingId}`, payload);
                    const updated = res.data?.data || res.data || payload;
                    const idx = this.vendors.findIndex(v => v.id === this.editingId);
                    if (idx !== -1) this.$set(this.vendors, idx, mapVendor({ ...updated, id: this.editingId }));
                } else {
                    const res = await Repository.post(apiBase, payload);
                    const newVendor = res.data?.data || res.data || { id: Date.now(), ...payload };
                    this.vendors.unshift(mapVendor(newVendor));
                }
            } catch {
                /* fallback: update local list directly */
                if (this.editingId) {
                    const idx = this.vendors.findIndex(v => v.id === this.editingId);
                    if (idx !== -1) this.$set(this.vendors, idx, mapVendor({ ...payload, id: this.editingId }));
                } else {
                    this.vendors.unshift(mapVendor({ id: Date.now(), ...payload }));
                }
            } finally {
                this.formSaving = false;
                this.closeModal();
            }
        },
        shareByEmail() {
            const subject = encodeURIComponent('Vendor: ' + (this.form.name || 'New Vendor'));
            const body = encodeURIComponent([
                'Vendor: ' + this.form.name,
                'Code: ' + (this.form.code || this.nextCode),
                'Type: ' + this.form.type,
                'City: ' + this.form.city,
                'Currency: ' + this.form.currency_code,
                'Email: ' + this.form.email,
                'Phone: ' + this.form.phone,
            ].join('\n'));
            window.open(`mailto:?subject=${subject}&body=${body}`);
        },
        openViewModal(vendor) {
            this.viewVendor = vendor;
            this.showViewModal = true;
            document.body.style.overflow = 'hidden';
        },
        closeViewModal() {
            this.showViewModal = false;
            this.viewVendor = null;
            document.body.style.overflow = '';
        },
        switchToEdit() {
            const v = this.viewVendor;
            this.closeViewModal();
            this.$nextTick(() => this.openModal(v));
        },
        shareViewByEmail() {
            if (!this.viewVendor) return;
            const v = this.viewVendor;
            const subject = encodeURIComponent('Vendor: ' + v.name);
            const body = encodeURIComponent([
                'Vendor: ' + v.name,
                'Code: ' + v.code,
                'Type: ' + (v.type || '—'),
                'City: ' + (v.city || '—'),
                'Currency: ' + (v.currency_code || 'SAR'),
                'Total Billed: ' + v.currency_code + ' ' + this.formatMoney(v.totalAmount || 0),
                'Bills: ' + (v.billsCount || 0),
                'Email: ' + (v.contactEmail || v.email || '—'),
                'Phone: ' + (v.phone || '—'),
            ].join('\n'));
            window.open(`mailto:?subject=${subject}&body=${body}`);
        },
    },
};
</script>

<style scoped>
/* Animations */
.vn-a1 { animation: vnFade .4s ease both; }
.vn-a2 { animation: vnFade .4s .08s ease both; }
@keyframes vnFade {
    from { opacity: 0; transform: translateY(10px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* Page header */
.vn-ph {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 20px 24px 16px;
    gap: 12px;
    flex-wrap: wrap;
}
.vn-ph-title {
    font-size: 22px;
    font-weight: 800;
    color: var(--vh-text1, #111827);
    letter-spacing: -.01em;
}
.vn-ph-sub {
    font-size: 12.5px;
    color: var(--vh-text-muted, #6b7280);
    margin-top: 3px;
}

/* Buttons */
.vn-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 18px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    border: none;
    cursor: pointer;
    transition: all .15s;
    white-space: nowrap;
}
.vn-btn.pri   { background: linear-gradient(135deg, #0f4c7a, #1a6bad); color: #fff; }
.vn-btn.pri:hover { background: linear-gradient(135deg, #0a3559, #0f4c7a); }
.vn-btn.ghost { background: #fff; border: 1.5px solid var(--vh-border, #e5e7eb); color: var(--vh-text1, #374151); }
.vn-btn.ghost:hover { background: var(--vh-surface, #f8fafc); }
.vn-btn.outline { background: #fff; border: 1.5px solid var(--vh-border, #e5e7eb); color: var(--vh-text1, #374151); }
.vn-btn.outline:disabled { opacity: .45; cursor: not-allowed; }
.vn-btn.sm { padding: 7px 14px; font-size: 12.5px; }
.vn-sel-count {
    background: #0f4c7a; color: #fff;
    border-radius: 10px; font-size: 11px; padding: 1px 6px; margin-left: 4px;
}

/* Card */
.card {
    background: #fff;
    border: 1px solid var(--vh-border, #e5e7eb);
    border-radius: 14px;
    box-shadow: 0 1px 4px rgba(0,0,0,.06);
    overflow: hidden;
}
.vn-card { padding: 0; }

/* Toolbar */
.vn-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 18px;
    gap: 10px;
    flex-wrap: wrap;
    border-bottom: 1px solid var(--vh-border, #f0f2f8);
}
.vn-toolbar-left  { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
.vn-toolbar-right { display: flex; align-items: center; gap: 8px; }

/* Search */
.in {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 0 12px;
    border: 1px solid var(--vh-border, #e2e8f0);
    border-radius: 10px;
    background: var(--vh-surface, #f8fafc);
}
.in svg { width: 15px; height: 15px; stroke: var(--vh-text-muted, #9ca3af); flex-shrink: 0; }
.vn-search-in { height: 36px; min-width: 260px; }
.vn-search-in input { flex: 1; border: none; background: transparent; outline: none; font-size: 13px; color: var(--vh-text, #1a202c); }
.vn-search-in input::placeholder { color: var(--vh-text-muted, #9ca3af); }
.vn-clr { background: none; border: none; cursor: pointer; padding: 2px; display: flex; align-items: center; }
.vn-clr svg { width: 13px; height: 13px; stroke: var(--vh-text-muted, #9ca3af); }

/* Selects */
.vn-sel-wrap { position: relative; display: flex; align-items: center; }
.vn-sel {
    appearance: none;
    height: 36px;
    padding: 0 34px 0 12px;
    border: 1px solid var(--vh-border, #e2e8f0);
    border-radius: 10px;
    background: #fff;
    font-size: 13px;
    font-weight: 500;
    color: var(--vh-text1, #374151);
    cursor: pointer;
    outline: none;
}
.vn-sel:focus { border-color: #0f4c7a; }
.vn-sel-arrow { position: absolute; right: 10px; width: 14px; height: 14px; stroke: var(--vh-text-muted, #9ca3af); pointer-events: none; }

/* Table */
.tbl-wrap { overflow-x: auto; }
.vn-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.vn-table th {
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .09em;
    text-transform: uppercase;
    color: var(--vh-text-muted, #9ca3af);
    padding: 10px 14px;
    text-align: start;
    border-bottom: 1.5px solid var(--vh-border, #e5e7eb);
    white-space: nowrap;
}
.vn-th-right  { text-align: end; }
.vn-th-actions { text-align: center; }
.vn-chk-col  { width: 44px; padding-inline: 16px; }
.vn-table td { padding: 14px 14px; border-bottom: 1px solid #f2f4fc; vertical-align: middle; }
.vn-table tr:last-child td { border-bottom: none; }
.vn-table tbody tr:hover td { background: #f8faff; }
.vn-row-checked td { background: #f0f5ff !important; }

/* Status badges */
.vn-status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}
.vn-status-dot { width: 7px; height: 7px; border-radius: 50%; background: currentColor; flex-shrink: 0; }
.st-active   { background: #d1fae5; color: #065f46; }
.st-pending  { background: #e0f2fe; color: #0369a1; }
.st-inactive { background: #fee2e2; color: #991b1b; }
.st-received { background: #d1fae5; color: #065f46; }
.st-paid     { background: #dbeafe; color: #1e40af; }
.st-overdue  { background: #fee2e2; color: #991b1b; }
.st-draft    { background: #f3f4f6; color: #6b7280; }
.st-partial  { background: #fef3c7; color: #92400e; }
.st-cancelled { background: #fce7f3; color: #9d174d; }

/* Vendor cell */
.vn-vendor-cell { display: flex; align-items: center; gap: 10px; }
.vn-avatar {
    width: 32px; height: 32px; border-radius: 50%;
    background: var(--vh-surface, #f0f4ff);
    border: 1.5px solid var(--vh-border, #e5e7eb);
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.vn-avatar svg { width: 16px; height: 16px; stroke: var(--vh-text-muted, #9ca3af); }
.vn-vendor-name { font-weight: 700; font-size: 13px; color: var(--vh-text1, #111827); }
.vn-vendor-code { font-family: var(--font-mono, monospace); font-size: 11px; color: var(--vh-text-muted, #9ca3af); margin-top: 1px; }

/* Contact */
.vn-contact-name  { font-size: 13px; font-weight: 500; color: var(--vh-text1, #374151); }
.vn-contact-email { font-size: 11.5px; color: var(--vh-text-muted, #9ca3af); margin-top: 1px; }

/* Columns */
.vn-city-col  { color: var(--vh-text, #374151); }
.vn-cat-col   { color: var(--vh-text, #374151); }
.vn-terms-col { color: var(--vh-text, #374151); white-space: nowrap; }
.vn-credit-col { text-align: end; }
.vn-credit-val { display: inline-flex; flex-direction: column; align-items: flex-end; }
.vn-currency   { font-size: 10px; font-weight: 600; color: var(--vh-text-muted, #6b7280); }
.vn-credit-num { font-family: var(--font-mono, monospace); font-weight: 800; font-size: 13.5px; color: var(--vh-text1, #111827); }
.vn-date-col   { font-family: var(--font-mono, monospace); font-size: 12.5px; color: var(--vh-text-muted, #6b7280); white-space: pre-line; line-height: 1.3; }

/* Row actions */
.vn-td-actions { text-align: center; }
.vn-row-actions { display: inline-flex; align-items: center; gap: 2px; }
.vn-act-btn {
    width: 28px; height: 28px; border-radius: 7px;
    background: none; border: 1px solid transparent;
    cursor: pointer; display: flex; align-items: center; justify-content: center;
    color: var(--vh-text-muted, #9ca3af); transition: all .12s;
}
.vn-act-btn svg { width: 14px; height: 14px; stroke: currentColor; }
.vn-act-btn:hover { background: var(--vh-surface, #f8fafc); border-color: var(--vh-border, #e5e7eb); color: #0f4c7a; }
.vn-act-btn.danger:hover { color: #dc2626; background: #fff5f5; border-color: #fecaca; }

/* Checkbox */
.vn-checkbox { width: 15px; height: 15px; cursor: pointer; accent-color: #0f4c7a; }

/* Footer */
.vn-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 20px;
    border-top: 1px solid var(--vh-border, #e5e7eb);
    flex-wrap: wrap;
    gap: 8px;
}
.vn-footer-info { font-size: 12px; color: var(--vh-text-muted, #9ca3af); }
.vn-pg-controls { display: flex; align-items: center; gap: 6px; }
.vn-pg-btn {
    padding: 6px 16px;
    border-radius: 8px;
    border: 1.5px solid var(--vh-border, #e5e7eb);
    background: #fff;
    font-size: 13px;
    font-weight: 600;
    color: var(--vh-text1, #374151);
    cursor: pointer;
    transition: all .15s;
}
.vn-pg-btn:hover:not(:disabled) { background: #f3f7ff; border-color: #0f4c7a; color: #0f4c7a; }
.vn-pg-btn:disabled { opacity: .35; cursor: not-allowed; }

/* Empty */
.vn-empty { text-align: center; padding: 48px 20px; color: var(--vh-text-muted, #9ca3af); font-size: 13px; }
.vn-empty-icon { font-size: 30px; margin-bottom: 10px; }

/* ══ Modal ══ */
.vn-modal-backdrop {
    position: fixed; inset: 0; z-index: 1000;
    background: rgba(15,20,40,.45);
    display: flex; align-items: center; justify-content: center;
    padding: 16px;
}
.vn-modal {
    background: #fff;
    border-radius: 18px;
    box-shadow: 0 24px 60px rgba(0,0,0,.22);
    width: 100%; max-width: 940px;
    max-height: 92vh;
    display: flex; flex-direction: column;
    overflow: hidden;
}

/* Modal header */
.vn-modal-hd {
    display: flex; align-items: flex-start; justify-content: space-between;
    padding: 22px 28px 18px;
    border-bottom: 1px solid var(--vh-border, #e5e7eb);
    flex-shrink: 0;
}
.vn-modal-title { font-size: 18px; font-weight: 800; color: var(--vh-text1, #111827); }
.vn-modal-sub   { font-size: 12.5px; color: var(--vh-text-muted, #6b7280); margin-top: 3px; }
.vn-modal-close {
    width: 30px; height: 30px; border-radius: 8px;
    background: none; border: 1px solid transparent;
    cursor: pointer; display: flex; align-items: center; justify-content: center;
    color: var(--vh-text-muted, #9ca3af); flex-shrink: 0; margin-top: 2px;
}
.vn-modal-close svg { width: 16px; height: 16px; stroke: currentColor; }
.vn-modal-close:hover { background: #f3f4f6; color: #111; }

/* Modal body */
.vn-modal-body {
    display: flex; gap: 0; flex: 1; overflow: hidden;
}
.vn-modal-form {
    flex: 1; overflow-y: auto; padding: 24px 28px;
    display: flex; flex-direction: column; gap: 24px;
}

/* Form sections */
.vn-form-section {
    background: var(--vh-surface, #f8fafc);
    border: 1px solid var(--vh-border, #e5e7eb);
    border-radius: 12px;
    padding: 20px 20px 16px;
}
.vn-form-section-title {
    font-size: 13px; font-weight: 700; color: var(--vh-text1, #111827);
    margin-bottom: 16px;
}
.vn-form-row {
    display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;
}
.vn-form-row:last-child { margin-bottom: 0; }
.vn-field { display: flex; flex-direction: column; gap: 5px; }
.vn-field-full { grid-column: 1 / -1; }
.vn-label {
    font-size: 10px; font-weight: 700; letter-spacing: .08em;
    text-transform: uppercase; color: var(--vh-text-muted, #6b7280);
}
.vn-label-upper { text-transform: uppercase; }
.vn-input {
    height: 36px; padding: 0 12px;
    border: 1px solid var(--vh-border, #d1d5db);
    border-radius: 8px; background: #fff;
    font-size: 13px; color: var(--vh-text1, #111827); outline: none;
    transition: border-color .15s;
    width: 100%;
}
.vn-input:focus { border-color: #0f4c7a; box-shadow: 0 0 0 2px rgba(15,76,122,.1); }
.vn-input-sel-wrap { position: relative; }
.vn-input-sel { appearance: none; padding-right: 34px; cursor: pointer; }
.vn-input-arrow {
    position: absolute; right: 10px; top: 50%; transform: translateY(-50%);
    width: 14px; height: 14px; stroke: var(--vh-text-muted, #9ca3af); pointer-events: none;
}
.vn-textarea {
    padding: 10px 12px;
    border: 1px solid var(--vh-border, #d1d5db);
    border-radius: 8px; background: #fff;
    font-size: 13px; color: var(--vh-text1, #111827); outline: none;
    resize: vertical; width: 100%;
    transition: border-color .15s; font-family: inherit;
}
.vn-textarea:focus { border-color: #0f4c7a; box-shadow: 0 0 0 2px rgba(15,76,122,.1); }

/* Summary panel */
.vn-modal-summary {
    width: 220px; flex-shrink: 0;
    background: var(--vh-surface, #f8fafc);
    border-left: 1px solid var(--vh-border, #e5e7eb);
    padding: 24px 20px;
    overflow-y: auto;
}
.vn-summary-title { font-size: 13px; font-weight: 700; color: var(--vh-text1, #111827); margin-bottom: 16px; }
.vn-summary-row {
    display: flex; flex-direction: column; gap: 2px;
    padding: 8px 0; border-bottom: 1px solid var(--vh-border, #e5e7eb);
}
.vn-summary-row:last-of-type { border-bottom: none; }
.vn-summary-lbl { font-size: 10px; text-transform: uppercase; letter-spacing: .07em; color: var(--vh-text-muted, #9ca3af); font-weight: 600; }
.vn-summary-val { font-size: 13px; color: var(--vh-text1, #374151); }
.vn-summary-val.mono  { font-family: var(--font-mono, monospace); font-size: 12.5px; }
.vn-summary-val.bold  { font-weight: 700; }
.vn-summary-tip {
    margin-top: 20px; padding: 12px 14px;
    background: #eff6ff; border: 1px solid #bfdbfe;
    border-radius: 10px; font-size: 12px; color: #1e40af; line-height: 1.5;
}

/* Modal footer */
.vn-modal-ft {
    display: flex; align-items: center; justify-content: space-between;
    padding: 14px 28px;
    border-top: 1px solid var(--vh-border, #e5e7eb);
    flex-shrink: 0;
    gap: 10px; flex-wrap: wrap;
}

/* Transition */
.vn-modal-enter-active, .vn-modal-leave-active { transition: opacity .2s, transform .2s; }
.vn-modal-enter, .vn-modal-leave-to { opacity: 0; }
.vn-modal-enter .vn-modal, .vn-modal-leave-to .vn-modal { transform: scale(.97) translateY(10px); }

/* ══ View Modal ══ */
.vn-view-modal { max-width: 780px; }

/* Sub-header */
.vn-view-subhd {
    display: flex; align-items: flex-start; justify-content: space-between;
    padding: 16px 28px 14px;
    border-bottom: 1px solid var(--vh-border, #e5e7eb);
    flex-wrap: wrap; gap: 10px; flex-shrink: 0;
}
.vn-view-name { font-size: 17px; font-weight: 800; color: var(--vh-text1, #111827); }
.vn-view-meta { font-size: 12.5px; color: var(--vh-text-muted, #6b7280); margin-top: 2px; }

/* View body */
.vn-view-body { flex: 1; overflow-y: auto; padding: 20px 28px 24px; display: flex; flex-direction: column; gap: 14px; }

/* 2-col row */
.vn-view-row2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }

/* Cards */
.vn-view-card {
    background: var(--vh-surface, #f8fafc);
    border: 1px solid var(--vh-border, #e5e7eb);
    border-radius: 12px;
    padding: 16px 18px;
}
.vn-view-card-title {
    font-size: 9.5px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase;
    color: var(--vh-text-muted, #9ca3af); margin-bottom: 10px;
}
.vn-view-profile-name { font-size: 14px; font-weight: 700; color: var(--vh-text1, #111827); margin-bottom: 4px; }
.vn-view-profile-line { font-size: 13px; color: var(--vh-text-muted, #6b7280); margin-bottom: 3px; }
.vn-view-contact-name { font-size: 14px; font-weight: 600; color: var(--vh-text1, #111827); margin-bottom: 4px; }
.vn-view-contact-line { font-size: 13px; color: var(--vh-text-muted, #6b7280); margin-bottom: 3px; }
.vn-view-terms-line   { font-size: 13px; color: var(--vh-text, #374151); margin-bottom: 5px; }
.vn-view-notes-text   { font-size: 13px; color: var(--vh-text, #374151); line-height: 1.6; }

/* Grid table */
.vn-view-grid-card {
    border: 1px solid var(--vh-border, #e5e7eb);
    border-radius: 12px;
    overflow: hidden;
}
.vn-view-grid { width: 100%; border-collapse: collapse; font-size: 13px; }
.vn-view-grid thead tr { background: var(--vh-surface, #f8fafc); }
.vn-view-grid th {
    font-size: 9.5px; font-weight: 700; letter-spacing: .09em; text-transform: uppercase;
    color: var(--vh-text-muted, #9ca3af); padding: 9px 16px;
    border-bottom: 1px solid var(--vh-border, #e5e7eb); text-align: start;
}
.vn-view-grid td { padding: 11px 16px; border-bottom: 1px solid #f2f4fc; vertical-align: middle; }
.vn-view-grid tbody tr:last-child td { border-bottom: none; }
.vn-grid-field { font-size: 12px; color: var(--vh-text-muted, #6b7280); font-weight: 500; width: 120px; }
.vn-grid-val   { font-size: 13px; color: var(--vh-text1, #111827); font-weight: 600; }
</style>
