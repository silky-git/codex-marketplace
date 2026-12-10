<template>
    <div>
        <!-- Loading -->
        <div v-if="loading" class="fd-loading">
            <div class="fd-spinner"></div>
            <span>{{ $t('hub.loadingFulfillment') || 'Loading fulfillment…' }}</span>
        </div>

        <!-- Error / not found -->
        <div v-else-if="fetchError || !fulfillment" class="fd-not-found">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.2" style="width:48px;height:48px;stroke:var(--text4,#d1d5db)">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                <path d="M14 2v6h6" />
                <path d="M8 13h8" />
                <path d="M8 17h6" />
            </svg>
            <p>{{ fetchError || ($t('hub.fulfillmentNotFound') || 'Fulfillment not found') }}</p>
            <nuxt-link :to="localePath('/vendor-hub/fulfillment')" class="fd-btn pri">
                {{ $t('hub.backToFulfillments') || 'Back to Fulfillments' }}
            </nuxt-link>
        </div>

        <!-- Detail view -->
        <div v-else class="fd-root">
            <div class="vh-grad-bar fd-a1"></div>

            <div class="fd-layout fd-a2">
                <!-- LEFT SIDEBAR -->
                <div class="fd-sidebar">
                    <!-- Head: back + title + badge -->
                    <div class="fd-head">
                        <nuxt-link :to="localePath('/vendor-hub/fulfillment')" class="fd-back">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                                <path d="M19 12H5" />
                                <path d="M12 19l-7-7 7-7" />
                            </svg>
                        </nuxt-link>
                        <div>
                            <div class="fd-title-row">
                                <h1 class="fd-title">{{ $t('hub.fulfillment') }}: {{ fulfillment.name || '#' + fulfillment.id }}</h1>
                                <span class="fd-status-badge" :class="badgeClass">{{ statusLabel }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Step: Overview -->
                    <div class="fd-step">
                        <div class="fd-step-hd" @click="toggleStep('overview')">
                            <div class="fd-step-title">{{ $t('hub.overview') || 'Overview' }}</div>
                            <svg class="fd-step-chevron" :class="{ open: openSteps.overview }" viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="18 15 12 9 6 15" /></svg>
                        </div>
                        <div v-if="openSteps.overview" class="fd-step-body">
                            <div class="fd-info-grid">
                                <div class="fd-info-item">
                                    <span class="fd-info-label">{{ $t('hub.warehouse') || 'Warehouse' }}</span>
                                    <span class="fd-info-val">{{ fulfillment.warehouse?.name || '—' }}</span>
                                </div>
                                <div class="fd-info-item">
                                    <span class="fd-info-label">{{ $t('hub.date') || 'Date' }}</span>
                                    <span class="fd-info-val">{{ formatDate(fulfillment.created_at) }}</span>
                                </div>
                                <div v-if="fulfillment.prepare_date" class="fd-info-item">
                                    <span class="fd-info-label">{{ $t('hub.prepareDate') || 'Prepare Date' }}</span>
                                    <span class="fd-info-val">{{ formatDate(fulfillment.prepare_date) }}</span>
                                </div>
                                <div v-if="fulfillment.delivery_type" class="fd-info-item">
                                    <span class="fd-info-label">{{ $t('hub.deliveryType') || 'Delivery Type' }}</span>
                                    <span class="fd-info-val">{{ fulfillment.delivery_type }}</span>
                                </div>
                                <div v-if="fulfillment.carrier" class="fd-info-item">
                                    <span class="fd-info-label">{{ $t('hub.carrier') || 'Carrier' }}</span>
                                    <span class="fd-info-val">{{ fulfillment.carrier }}</span>
                                </div>
                                <div v-if="fulfillment.tracking_number" class="fd-info-item">
                                    <span class="fd-info-label">{{ $t('hub.trackingNumber') || 'Tracking Number' }}</span>
                                    <span class="fd-info-val fd-mono">{{ fulfillment.tracking_number }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Step: Document -->
                    <div v-if="fulfillment.document" class="fd-step">
                        <div class="fd-step-hd" @click="toggleStep('document')">
                            <div class="fd-step-title">{{ $t('hub.sourceDocument') || 'Source Document' }}</div>
                            <svg class="fd-step-chevron" :class="{ open: openSteps.document }" viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="18 15 12 9 6 15" /></svg>
                        </div>
                        <div v-if="openSteps.document" class="fd-step-body">
                            <div class="fd-info-grid">
                                <div class="fd-info-item">
                                    <span class="fd-info-label">{{ $t('hub.docNumber') || 'Document #' }}</span>
                                    <span class="fd-info-val fd-mono">{{ fulfillment.document.document_number }}</span>
                                </div>
                                <div class="fd-info-item">
                                    <span class="fd-info-label">{{ $t('hub.type') || 'Type' }}</span>
                                    <span class="fd-info-val">{{ docTypePretty }}</span>
                                </div>
                                <div class="fd-info-item">
                                    <span class="fd-info-label">{{ $t('hub.status') || 'Status' }}</span>
                                    <span class="fd-info-val">{{ fulfillment.document.status }}</span>
                                </div>
                                <div v-if="fulfillment.document.contact_name" class="fd-info-item">
                                    <span class="fd-info-label">{{ $t('hub.contact') || 'Contact' }}</span>
                                    <span class="fd-info-val">{{ fulfillment.document.contact_name }}</span>
                                </div>
                                <div v-if="fulfillment.document.amount" class="fd-info-item">
                                    <span class="fd-info-label">{{ $t('hub.amount') || 'Amount' }}</span>
                                    <span class="fd-info-val fd-mono">{{ fulfillment.document.currency_code || 'SAR' }} {{ formatMoney(fulfillment.document.amount) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Step: Permissions / Actions -->
                    <div class="fd-step">
                        <div class="fd-step-hd" @click="toggleStep('actions')">
                            <div class="fd-step-title">{{ $t('hub.actions') || 'Actions' }}</div>
                            <svg class="fd-step-chevron" :class="{ open: openSteps.actions }" viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="18 15 12 9 6 15" /></svg>
                        </div>
                        <div v-if="openSteps.actions" class="fd-step-body">
                            <div v-if="noActions" class="fd-step-desc">{{ $t('hub.noActionsAvailable') || 'No actions available for this fulfillment.' }}</div>
                            <div v-else class="fd-action-btns">
                                <button v-if="fulfillment.permissions?.can_be_ready_to_pick" class="fd-btn pri" type="button">{{ $t('hub.markReadyToPick') || 'Mark Ready to Pick' }}</button>
                                <button v-if="fulfillment.permissions?.can_be_picked" class="fd-btn pri" type="button">{{ $t('hub.markPicked') || 'Mark Picked' }}</button>
                                <button v-if="fulfillment.permissions?.can_be_ready_to_pack" class="fd-btn pri" type="button">{{ $t('hub.markReadyToPack') || 'Mark Ready to Pack' }}</button>
                                <button v-if="fulfillment.permissions?.can_be_packed" class="fd-btn pri" type="button">{{ $t('hub.markPacked') || 'Mark Packed' }}</button>
                                <button v-if="fulfillment.permissions?.can_be_ready_to_ship" class="fd-btn pri" type="button">{{ $t('hub.markReadyToShip') || 'Mark Ready to Ship' }}</button>
                                <button v-if="fulfillment.permissions?.can_be_shipped" class="fd-btn pri" type="button">{{ $t('hub.markShipped') || 'Mark Shipped' }}</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT: Content cards -->
                <div class="fd-content">
                    <!-- Items Card -->
                    <div class="fd-card">
                        <div class="fd-card-hd">
                            <h2 class="fd-card-title">{{ $t('hub.items') || 'Items' }}</h2>
                            <span class="fd-chip">{{ (fulfillment.items || []).length }} {{ $t('hub.items') || 'items' }}</span>
                        </div>
                        <div class="fd-tbl-wrap">
                            <table class="fd-table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>{{ $t('hub.item') || 'Item' }}</th>
                                        <th>{{ $t('hub.location') || 'Location' }}</th>
                                        <th>{{ $t('hub.quantity') || 'Qty' }}</th>
                                        <th>{{ $t('hub.picked') || 'Picked' }}</th>
                                        <th>{{ $t('hub.status') || 'Status' }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-if="!(fulfillment.items || []).length">
                                        <td colspan="6" class="fd-empty-row">{{ $t('hub.noItems') || 'No items' }}</td>
                                    </tr>
                                    <tr v-for="(item, idx) in fulfillment.items" :key="item.id">
                                        <td class="fd-td-ctr">{{ idx + 1 }}</td>
                                        <td>
                                            <div class="fd-item-row">
                                                <img v-if="item.image" :src="item.image" :alt="item.name" class="fd-item-img" />
                                                <div>
                                                    <div class="fd-item-name">{{ item.name }}</div>
                                                    <div v-if="item.barcode" class="fd-item-bc">{{ item.barcode }}</div>
                                                    <div v-if="item.description" class="fd-item-desc">{{ item.description }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ item.location_name || '—' }}</td>
                                        <td class="fd-td-ctr fd-mono">{{ item.quantity }}</td>
                                        <td class="fd-td-ctr fd-mono">{{ item.picked_quantity }}</td>
                                        <td><span class="fd-badge-sm" :class="'st-' + (item.status || 'pending')">{{ item.status || '—' }}</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Pack Units Card -->
                    <div v-if="(fulfillment.pack_units || []).length" class="fd-card">
                        <div class="fd-card-hd">
                            <h2 class="fd-card-title">{{ $t('hub.packUnits') || 'Pack Units' }}</h2>
                            <span class="fd-chip">{{ fulfillment.pack_units.length }}</span>
                        </div>
                        <div class="fd-pack-list">
                            <div v-for="pack in fulfillment.pack_units" :key="pack.id" class="fd-pack-card">
                                <div class="fd-pack-hd">
                                    <div class="fd-pack-name">{{ pack.name || 'Pack Unit #' + pack.id }}</div>
                                    <span class="fd-badge-sm" :class="pack.is_packed ? 'st-packed' : 'st-picking'">{{ pack.is_packed ? ($t('hub.packed') || 'Packed') : ($t('hub.statusPending') || 'Pending') }}</span>
                                </div>
                                <div class="fd-pack-meta">
                                    <span>{{ $t('hub.uom') || 'UOM' }}: <strong>{{ pack.uom }}</strong></span>
                                    <span>{{ $t('hub.qty') || 'Qty' }}: <strong>{{ pack.quantity }}</strong></span>
                                    <span v-if="pack.weight">{{ $t('hub.weight') || 'Weight' }}: <strong>{{ pack.weight }}</strong></span>
                                    <span v-if="pack.is_fragile">⚠ {{ $t('hub.fragile') || 'Fragile' }}</span>
                                </div>
                                <div v-if="pack.items && pack.items.length" class="fd-pack-items">
                                    <div v-for="pi in pack.items" :key="pi.id" class="fd-pack-item">
                                        <span>{{ pi.item_name }}</span>
                                        <span class="fd-mono">× {{ pi.quantity }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Timeline Card -->
                    <div v-if="(fulfillment.timelines || []).length" class="fd-card">
                        <div class="fd-card-hd">
                            <h2 class="fd-card-title">{{ $t('hub.timeline') || 'Timeline' }}</h2>
                        </div>
                        <div class="fd-timeline">
                            <div v-for="(event, idx) in fulfillment.timelines" :key="idx" class="fd-tl-item">
                                <div class="fd-tl-dot"></div>
                                <div class="fd-tl-body">
                                    <div class="fd-tl-text">{{ event.description || event.message }}</div>
                                    <div class="fd-tl-date">{{ formatDate(event.created_at) }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Comments Card -->
                    <div v-if="(fulfillment.comments || []).length" class="fd-card">
                        <div class="fd-card-hd">
                            <h2 class="fd-card-title">{{ $t('hub.comments') || 'Comments' }}</h2>
                        </div>
                        <div class="fd-comments">
                            <div v-for="comment in fulfillment.comments" :key="comment.id" class="fd-comment">
                                <div class="fd-comment-hd">
                                    <strong>{{ comment.user_name || 'User' }}</strong>
                                    <span class="fd-comment-date">{{ formatDate(comment.created_at) }}</span>
                                </div>
                                <p class="fd-comment-body">{{ comment.body || comment.text }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'VendorHubFulfillmentDetail',
    layout: 'vendor-hub',

    head() {
        const name = this.fulfillment?.name || this.$route.params.id;
        return { title: `${this.$t('hub.fulfillment')} ${name} — Vendor Hub` };
    },

    data() {
        return {
            fulfillment: null,
            loading: false,
            fetchError: null,
            openSteps: {
                overview: true,
                document: true,
                actions: true,
            },
        };
    },

    computed: {
        fulfillmentId() {
            return this.$route.params.id;
        },
        statusLabel() {
            const map = {
                picking: this.$t('hub.picking') || 'Picking',
                ready_picking: this.$t('hub.readyPicking') || 'Ready Picking',
                packed: this.$t('hub.packed') || 'Packed',
                ready_packing: this.$t('hub.readyPacking') || 'Ready Packing',
                ready_shipping: this.$t('hub.readyShipping') || 'Ready Shipping',
                shipped: this.$t('hub.shipped') || 'Shipped',
                fulfilled: this.$t('hub.fulfilled') || 'Fulfilled',
                receiving: this.$t('hub.receiving') || 'Receiving',
            };
            const s = (this.fulfillment?.status || '').toLowerCase();
            return map[s] || this.fulfillment?.status || '—';
        },
        badgeClass() {
            const s = (this.fulfillment?.status || '').toLowerCase().replace(/\s+/g, '_');
            return 'st-' + (s || 'picking');
        },
        docTypePretty() {
            if (!this.fulfillment?.document) return '—';
            const map = {
                'sales-order': this.$t('hub.salesOrder') || 'Sales Order',
                'purchase-order': this.$t('hub.purchaseOrder') || 'Purchase Order',
                'transfer-order': this.$t('hub.transferOrder') || 'Transfer Order',
            };
            return map[this.fulfillment.document.type] || this.fulfillment.document.type || '—';
        },
        noActions() {
            const p = this.fulfillment?.permissions;
            if (!p) return true;
            return !p.can_be_picked && !p.can_be_ready_to_pick
                && !p.can_be_packed && !p.can_be_ready_to_pack
                && !p.can_be_shipped && !p.can_be_ready_to_ship;
        },
    },

    mounted() {
        this.loadFulfillment();
    },

    methods: {
        async loadFulfillment() {
            this.loading = true;
            this.fetchError = null;
            try {
                const res = await this.$store.dispatch('vendorFulfillment/fetchFulfillment', {
                    fulfillmentId: this.fulfillmentId,
                });
                const data = res.data?.data || res.data || {};
                this.fulfillment = data.fulfillment || data;
            } catch (err) {
                this.fetchError = err.message || 'Failed to load fulfillment';
            } finally {
                this.loading = false;
            }
        },
        toggleStep(key) {
            this.openSteps[key] = !this.openSteps[key];
        },
        formatDate(dateStr) {
            if (!dateStr) return '—';
            try {
                const d = new Date(dateStr);
                return d.toLocaleDateString('en-GB', { year: 'numeric', month: 'short', day: 'numeric' });
            } catch {
                return dateStr;
            }
        },
        formatMoney(v) {
            try { return Number(v).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }); }
            catch { return String(v); }
        },
    },
};
</script>

<style scoped>
/* Animations */
.fd-a1 { animation: fdFade .4s ease both; }
.fd-a2 { animation: fdFade .4s .08s ease both; }
@keyframes fdFade {
    from { opacity: 0; transform: translateY(10px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* Loading / Not-found */
.fd-loading { display: flex; flex-direction: column; align-items: center; gap: 14px; padding: 80px 20px; color: var(--vh-text-muted, #6b7280); }
.fd-spinner { width: 28px; height: 28px; border: 3px solid #e5e7eb; border-top-color: #134f88; border-radius: 50%; animation: fdSpin .7s linear infinite; }
@keyframes fdSpin { to { transform: rotate(360deg); } }
.fd-not-found { display: flex; flex-direction: column; align-items: center; gap: 16px; padding: 80px 20px; color: var(--vh-text-muted, #d1d5db); }

/* Layout */
.fd-root { display: flex; flex-direction: column; }
.fd-layout { display: grid; grid-template-columns: 300px 1fr; gap: 20px; align-items: start; padding: 0 24px 40px; }
@media(max-width: 960px) { .fd-layout { grid-template-columns: 1fr; } }

/* Sidebar */
.fd-sidebar { background: #fff; border: 1px solid var(--vh-border, #e5e7eb); border-radius: 14px; box-shadow: 0 1px 4px rgba(0,0,0,.06); overflow: hidden; position: sticky; top: 20px; }
.fd-head { display: flex; align-items: flex-start; gap: 12px; padding: 18px 18px 14px; border-bottom: 1px solid var(--vh-border, #e5e7eb); }
.fd-back { display: flex; align-items: center; justify-content: center; width: 30px; height: 30px; border-radius: 8px; background: var(--vh-surface, #f8fafc); border: 1.5px solid var(--vh-border, #e5e7eb); flex-shrink: 0; transition: all .15s; }
.fd-back:hover { border-color: #134f88; }
.fd-back svg { width: 14px; height: 14px; stroke: #134f88; }
.fd-title-row { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
.fd-title { font-size: 16px; font-weight: 800; color: var(--vh-text1, #111827); letter-spacing: -.01em; }

/* Status badges */
.fd-status-badge { display: inline-flex; align-items: center; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; white-space: nowrap; }
.st-picking        { background: #eef2ff; color: #4f46e5; }
.st-ready_picking   { background: #e0e7ff; color: #3730a3; }
.st-packed          { background: #ecfdf5; color: #059669; }
.st-ready_packing   { background: #d1fae5; color: #047857; }
.st-ready_shipping  { background: #dbeafe; color: #1d4ed8; }
.st-shipped         { background: #eff6ff; color: #1d4ed8; }
.st-fulfilled       { background: #ecfdf5; color: #0d9488; }
.st-receiving       { background: #fff7ed; color: #c2410c; }
.st-picked          { background: #ecfdf5; color: #059669; }
.st-pending         { background: #fef3c7; color: #b45309; }

/* Steps */
.fd-step { border-bottom: 1px solid var(--vh-border, #e5e7eb); }
.fd-step:last-child { border-bottom: none; }
.fd-step-hd { display: flex; align-items: center; justify-content: space-between; padding: 13px 18px; cursor: pointer; user-select: none; transition: background .12s; }
.fd-step-hd:hover { background: var(--vh-surface, #f8fafc); }
.fd-step-title { font-size: 13.5px; font-weight: 700; color: var(--vh-text1, #111827); }
.fd-step-chevron { width: 16px; height: 16px; stroke: var(--vh-text-muted, #9ca3af); transition: transform .2s; transform: rotate(180deg); }
.fd-step-chevron.open { transform: rotate(0deg); }
.fd-step-body { padding: 4px 18px 16px; }
.fd-step-desc { font-size: 12.5px; color: var(--vh-text-muted, #6b7280); }

/* Info grid */
.fd-info-grid { display: flex; flex-direction: column; gap: 8px; }
.fd-info-item { display: flex; justify-content: space-between; gap: 12px; font-size: 12.5px; }
.fd-info-label { color: var(--vh-text-muted, #6b7280); }
.fd-info-val { color: var(--vh-text1, #111827); font-weight: 600; text-align: right; }

/* Action buttons */
.fd-action-btns { display: flex; flex-wrap: wrap; gap: 8px; }

/* Buttons */
.fd-btn { display: inline-flex; align-items: center; padding: 8px 18px; border-radius: 10px; font-size: 13px; font-weight: 600; border: none; cursor: pointer; transition: all .15s; text-decoration: none; }
.fd-btn.pri { background: linear-gradient(135deg, #134f88, #1a6bad); color: #fff; }
.fd-btn.pri:hover { background: linear-gradient(135deg, #0f3d6b, #134f88); }
.fd-btn.ghost { background: #fff; border: 1.5px solid var(--vh-border, #e5e7eb); color: var(--vh-text1, #374151); }
.fd-btn.ghost:hover { background: var(--vh-surface, #f8fafc); }

/* Content area */
.fd-content { display: flex; flex-direction: column; gap: 20px; }

/* Cards */
.fd-card { background: #fff; border: 1px solid var(--vh-border, #e5e7eb); border-radius: 14px; box-shadow: 0 1px 4px rgba(0,0,0,.06); overflow: hidden; }
.fd-card-hd { display: flex; align-items: center; justify-content: space-between; padding: 16px 20px; border-bottom: 1px solid var(--vh-border, #e5e7eb); }
.fd-card-title { font-size: 15px; font-weight: 700; color: var(--vh-text1, #111827); }
.fd-chip { display: inline-flex; align-items: center; gap: 4px; font-size: 12px; font-weight: 600; color: var(--vh-text-muted, #6b7280); background: var(--vh-surface, #f1f5f9); padding: 3px 10px; border-radius: 20px; }

/* Items table */
.fd-tbl-wrap { overflow-x: auto; }
.fd-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.fd-table th { font-size: 10.5px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: var(--vh-text-muted, #9ca3af); padding: 12px 16px; text-align: start; border-bottom: 2px solid var(--vh-border, #e5e7eb); white-space: nowrap; }
.fd-table td { padding: 14px 16px; border-bottom: 1px solid #f2f4fc; vertical-align: middle; }
.fd-table tr:last-child td { border-bottom: none; }
.fd-table tbody tr:hover td { background: #f8faff; }
.fd-td-ctr { text-align: center; }
.fd-mono { font-family: var(--font-mono, monospace); }
.fd-item-row { display: flex; align-items: center; gap: 10px; }
.fd-item-img { width: 36px; height: 36px; border-radius: 8px; object-fit: cover; border: 1px solid #e5e7eb; flex-shrink: 0; }
.fd-item-name { font-weight: 600; color: var(--vh-text1, #111827); }
.fd-item-bc { font-size: 11px; color: var(--vh-text-muted, #9ca3af); font-family: var(--font-mono, monospace); }
.fd-item-desc { font-size: 11px; color: var(--vh-text-muted, #9ca3af); margin-top: 2px; }
.fd-badge-sm { display: inline-flex; padding: 2px 9px; border-radius: 20px; font-size: 11px; font-weight: 700; white-space: nowrap; }
.fd-empty-row { text-align: center; color: var(--vh-text-muted, #9ca3af); padding: 28px 16px !important; }

/* Pack Units */
.fd-pack-list { display: flex; flex-direction: column; gap: 0; }
.fd-pack-card { padding: 16px 20px; border-bottom: 1px solid #f2f4fc; }
.fd-pack-card:last-child { border-bottom: none; }
.fd-pack-hd { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 8px; }
.fd-pack-name { font-size: 13.5px; font-weight: 700; color: var(--vh-text1, #111827); }
.fd-pack-meta { display: flex; gap: 16px; flex-wrap: wrap; font-size: 12px; color: var(--vh-text-muted, #6b7280); margin-bottom: 8px; }
.fd-pack-meta strong { color: var(--vh-text1, #111827); }
.fd-pack-items { display: flex; flex-direction: column; gap: 4px; }
.fd-pack-item { display: flex; justify-content: space-between; padding: 6px 12px; background: var(--vh-surface, #f8fafc); border-radius: 8px; font-size: 12.5px; }

/* Timeline */
.fd-timeline { padding: 16px 20px; }
.fd-tl-item { display: flex; gap: 12px; padding-bottom: 16px; position: relative; }
.fd-tl-item:last-child { padding-bottom: 0; }
.fd-tl-item:not(:last-child)::before { content: ''; position: absolute; left: 5px; top: 14px; bottom: 0; width: 2px; background: #e5e7eb; }
.fd-tl-dot { width: 12px; height: 12px; border-radius: 50%; background: #134f88; flex-shrink: 0; margin-top: 2px; }
.fd-tl-body { flex: 1; }
.fd-tl-text { font-size: 13px; color: var(--vh-text1, #111827); }
.fd-tl-date { font-size: 11px; color: var(--vh-text-muted, #9ca3af); margin-top: 2px; }

/* Comments */
.fd-comments { padding: 16px 20px; display: flex; flex-direction: column; gap: 12px; }
.fd-comment { padding: 12px 14px; background: var(--vh-surface, #f8fafc); border-radius: 10px; }
.fd-comment-hd { display: flex; justify-content: space-between; margin-bottom: 6px; font-size: 12.5px; }
.fd-comment-date { color: var(--vh-text-muted, #9ca3af); font-size: 11px; }
.fd-comment-body { font-size: 13px; color: var(--vh-text1, #374151); margin: 0; line-height: 1.5; }
</style>
