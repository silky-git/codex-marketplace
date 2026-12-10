<template>
    <main class="page">
        <div v-if="isLoading" class="loader-container">
            <div class="loader-spinner"></div>
        </div>

        <div v-else class="container-index">
            <!-- Page Header -->
            <div class="page__header">
                <h1 class="page__title">
                    {{ $t('addressTitle') || 'My Addresses' }}
                </h1>
                <p class="page__sub">
                    {{ $t('subtitle') || 'Manage your delivery addresses' }}
                </p>
            </div>
            <!-- Main Content -->
            <div class="address-layout">
                <!-- Tabs Navigation -->
                <div class="tabs-nav">
                    <button
                        @click="activeTab = 'list'"
                        :class="[
                            'tab-btn',
                            { 'tab-btn--active': activeTab === 'list' }
                        ]"
                    >
                        <svg
                            width="18"
                            height="18"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path
                                d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"
                            ></path>
                            <polyline points="9 22 9 12 15 12 15 22"></polyline>
                        </svg>
                        {{ $t('addresses') || 'My Addresses' }}
                        <span
                            v-if="getAddresses.length > 0"
                            class="tab-badge"
                            >{{ getAddresses.length }}</span
                        >
                    </button>
                    <button
                        @click="activeTab = 'add'"
                        :class="[
                            'tab-btn',
                            { 'tab-btn--active': activeTab === 'add' }
                        ]"
                    >
                        <svg
                            width="18"
                            height="18"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                        {{ $t('addAddress') || 'Add Address' }}
                    </button>
                </div>

                <!-- Tab Content -->
                <div class="tab-content">
                    <!-- List Tab -->
                    <div v-if="activeTab === 'list'" class="tab-pane">
                        <div v-if="!selectedAddress.id">
                            <!-- Empty State -->
                            <div
                                v-if="getAddresses.length === 0"
                                class="empty-state"
                            >
                                <svg
                                    width="64"
                                    height="64"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.5"
                                >
                                    <path
                                        d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"
                                    ></path>
                                    <polyline
                                        points="9 22 9 12 15 12 15 22"
                                    ></polyline>
                                </svg>
                                <h3 class="empty-state__title">
                                    {{
                                        $t('noAddresses') || 'No Addresses Yet'
                                    }}
                                </h3>
                                <p class="empty-state__text">
                                    {{
                                        $t('noAddressesDesc') ||
                                            'Add your first address to get started'
                                    }}
                                </p>
                                <button
                                    @click="activeTab = 'add'"
                                    class="btn btn--primary"
                                >
                                    {{ $t('addAddress') || 'Add Address' }}
                                </button>
                            </div>

                            <!-- Addresses Table -->
                            <div v-else class="table-wrapper">
                                <table class="addresses-table">
                                    <thead>
                                        <tr>
                                            <th>{{ $t('address') }}</th>
                                            <th>{{ $t('country') }}</th>
                                            <th>{{ $t('city') }}</th>
                                            <th>{{ $t('state') }}</th>
                                            <th>{{ $t('phone') }}</th>
                                            <th>{{ $t('zip') }}</th>
                                            <th>{{ $t('type') }}</th>
                                            <th>{{ $t('hub.default') }}</th>
                                            <th>{{ $t('menu.usersEdit') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr
                                            v-for="(address,
                                            index) in getAddresses"
                                            :key="index"
                                            :class="{
                                                'tr--default': isDefaultAddress(
                                                    address
                                                )
                                            }"
                                        >
                                            <td class="td-address">
                                                {{ address.address }}
                                            </td>
                                            <td>
                                                {{
                                                    address.country_name || '—'
                                                }}
                                            </td>
                                            <td>
                                                {{ address.city_name || '—' }}
                                            </td>
                                            <td>{{ address.state || '—' }}</td>
                                            <td>{{ address.phone || '—' }}</td>
                                            <td>
                                                {{ address.zip_code || '—' }}
                                            </td>
                                            <td>
                                                <span
                                                    class="badge badge--type"
                                                    >{{
                                                        address.type || '—'
                                                    }}</span
                                                >
                                            </td>
                                            <td>
                                                <span
                                                    v-if="
                                                        isDefaultAddress(
                                                            address
                                                        )
                                                    "
                                                    class="badge badge--default"
                                                >
                                                    {{
                                                        $t('hub.default') ||
                                                            'Default'
                                                    }}
                                                </span>
                                                <span
                                                    v-else
                                                    class="badge badge--inactive"
                                                    >—</span
                                                >
                                            </td>
                                            <td class="td-actions">
                                                <button
                                                    @click="
                                                        editAddress(address)
                                                    "
                                                    class="btn-icon"
                                                    :title="
                                                        $t('menu.usersEdit')
                                                    "
                                                >
                                                    <svg
                                                        width="18"
                                                        height="18"
                                                        viewBox="0 0 24 24"
                                                        fill="none"
                                                        stroke="currentColor"
                                                        stroke-width="2"
                                                    >
                                                        <path
                                                            d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"
                                                        ></path>
                                                        <path
                                                            d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"
                                                        ></path>
                                                    </svg>
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Edit Form -->
                        <div v-if="selectedAddress.id" class="form-card">
                            <div class="form-header">
                                <h2 class="form-title">
                                    {{ $t('editAddress') || 'Edit Address' }}
                                </h2>
                                <button
                                    @click="selectedAddress = {}"
                                    class="btn-close"
                                >
                                    ✕
                                </button>
                            </div>

                            <form
                                @submit.prevent="updateAddress(selectedAddress)"
                                class="address-form"
                            >
                                <div class="form-grid">
                                    <div class="form-group">
                                        <label class="form-label"
                                            >{{ $t('address') }} *</label
                                        >
                                        <input
                                            v-model="selectedAddress.address"
                                            type="text"
                                            class="form-input"
                                            required
                                        />
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label"
                                            >{{ $t('country') }} *</label
                                        >
                                        <input
                                            v-model="
                                                selectedAddress.country_name
                                            "
                                            type="text"
                                            class="form-input"
                                            required
                                        />
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label"
                                            >{{ $t('city') }} *</label
                                        >
                                        <input
                                            v-model="selectedAddress.city_name"
                                            type="text"
                                            class="form-input"
                                            required
                                        />
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label"
                                            >{{ $t('State') }} *</label
                                        >
                                        <input
                                            v-model="selectedAddress.state"
                                            type="text"
                                            class="form-input"
                                            required
                                        />
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label"
                                            >{{ $t('phone') }} *</label
                                        >
                                        <input
                                            v-model="selectedAddress.phone"
                                            type="tel"
                                            class="form-input"
                                            required
                                        />
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label"
                                            >{{ $t('ZipCode') }} *</label
                                        >
                                        <input
                                            v-model="selectedAddress.zip_code"
                                            type="text"
                                            class="form-input"
                                            required
                                        />
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label">Type *</label>
                                        <select
                                            v-model="selectedAddress.type"
                                            class="form-input"
                                            required
                                        >
                                            <option value="" disabled
                                                >Select address type</option
                                            >
                                            <option value="billing"
                                                >Billing</option
                                            >
                                            <option value="shipping"
                                                >Shipping</option
                                            >
                                        </select>
                                    </div>
                                </div>

                                <div class="form-actions">
                                    <button
                                        type="button"
                                        @click="selectedAddress = {}"
                                        class="btn btn--secondary"
                                        :disabled="
                                            loading.update || loading.delete
                                        "
                                    >
                                        {{ $t('cancel') || 'Cancel' }}
                                    </button>
                                    <button
                                        type="button"
                                        @click="
                                            setDefaultAddress(selectedAddress)
                                        "
                                        class="btn btn--outline"
                                        v-if="
                                            !isDefaultAddress(selectedAddress)
                                        "
                                        :disabled="
                                            loading.update || loading.delete
                                        "
                                    >
                                        <span v-if="loading.update">{{
                                            $t('common.loading') || 'Loading...'
                                        }}</span>
                                        <span v-else>{{
                                            $t('setDefault') || 'Set as Default'
                                        }}</span>
                                    </button>
                                    <button
                                        type="button"
                                        @click="deleteAddress(selectedAddress)"
                                        class="btn btn--danger"
                                        :disabled="
                                            loading.update || loading.delete
                                        "
                                    >
                                        <span v-if="loading.delete">{{
                                            $t('common.loading') || 'Loading...'
                                        }}</span>
                                        <span v-else>
                                            <svg
                                                width="16"
                                                height="16"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="2"
                                            >
                                                <polyline
                                                    points="3 6 5 6 21 6"
                                                ></polyline>
                                                <path
                                                    d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"
                                                ></path>
                                                <line
                                                    x1="10"
                                                    y1="11"
                                                    x2="10"
                                                    y2="17"
                                                ></line>
                                                <line
                                                    x1="14"
                                                    y1="11"
                                                    x2="14"
                                                    y2="17"
                                                ></line>
                                            </svg>
                                            {{
                                                $t('deleteAddress') || 'Delete'
                                            }}
                                        </span>
                                    </button>
                                    <button
                                        type="submit"
                                        class="btn btn--primary"
                                        :disabled="
                                            loading.update || loading.delete
                                        "
                                    >
                                        <span v-if="loading.update">{{
                                            $t('common.loading') || 'Loading...'
                                        }}</span>
                                        <span v-else>{{
                                            $t('save') || 'Save'
                                        }}</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Add Tab -->
                    <div v-if="activeTab === 'add'" class="tab-pane">
                        <div class="form-card">
                            <div class="form-header">
                                <h2 class="form-title">
                                    {{ $t('addAddress') || 'Add New Address' }}
                                </h2>
                            </div>
                            <form
                                @submit.prevent="addAddress(newAddress)"
                                class="address-form"
                            >
                                <div class="form-grid">
                                    <div class="form-group">
                                        <label class="form-label"
                                            >{{ $t('address') }} *</label
                                        >
                                        <input
                                            v-model="newAddress.address"
                                            type="text"
                                            class="form-input"
                                            placeholder="Enter your address"
                                            required
                                        />
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label"
                                            >{{ $t('country') }} *</label
                                        >
                                        <input
                                            v-model="newAddress.country_name"
                                            type="text"
                                            class="form-input"
                                            placeholder="Enter country"
                                            required
                                        />
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label"
                                            >{{ $t('city') }} *</label
                                        >
                                        <input
                                            v-model="newAddress.city_name"
                                            type="text"
                                            class="form-input"
                                            placeholder="Enter city"
                                            required
                                        />
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label"
                                            >{{ $t('State') }} *</label
                                        >
                                        <input
                                            v-model="newAddress.state"
                                            type="text"
                                            class="form-input"
                                            placeholder="Enter state"
                                            required
                                        />
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label"
                                            >{{ $t('phone') }} *</label
                                        >
                                        <input
                                            v-model="newAddress.phone"
                                            type="tel"
                                            class="form-input"
                                            placeholder="Enter phone number"
                                            required
                                        />
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label"
                                            >{{ $t('ZipCode') }} *</label
                                        >
                                        <input
                                            v-model="newAddress.zip_code"
                                            type="text"
                                            class="form-input"
                                            placeholder="Enter zip code"
                                            required
                                        />
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label">Type *</label>
                                        <select
                                            v-model="newAddress.type"
                                            class="form-input"
                                            required
                                        >
                                            <option value="" disabled
                                                >Select address type</option
                                            >
                                            <option value="billing"
                                                >Billing</option
                                            >
                                            <option value="shipping"
                                                >Shipping</option
                                            >
                                        </select>
                                    </div>
                                </div>

                                <div class="form-actions">
                                    <button
                                        type="reset"
                                        class="btn btn--secondary"
                                        :disabled="loading.create"
                                    >
                                        {{ $t('clear') || 'Clear' }}
                                    </button>
                                    <button
                                        type="submit"
                                        class="btn btn--primary"
                                        :disabled="loading.create"
                                    >
                                        <span v-if="loading.create">{{
                                            $t('common.loading') || 'Loading...'
                                        }}</span>
                                        <span v-else>
                                            <svg
                                                width="16"
                                                height="16"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="2"
                                            >
                                                <line
                                                    x1="12"
                                                    y1="5"
                                                    x2="12"
                                                    y2="19"
                                                ></line>
                                                <line
                                                    x1="5"
                                                    y1="12"
                                                    x2="19"
                                                    y2="12"
                                                ></line>
                                            </svg>
                                            {{
                                                $t('addAddress') ||
                                                    'Add Address'
                                            }}
                                        </span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</template>

<script>
import { mapGetters, mapActions } from 'vuex';

export default {
    name: 'AddressesPage',
    data() {
        return {
            activeTab: 'list',
            selectedAddress: {},
            newAddress: {},
            isLoading: true,
            loading: {
                create: false,
                update: false,
                delete: false
            }
        };
    },
    computed: {
        ...mapGetters('addresses', ['getAddresses'])
    },
    watch: {
        getAddresses: {
            handler(newVal) {
                // Addresses updated from store
            },
            deep: true
        }
    },
    created() {
        const minLoadTime = new Promise(resolve => setTimeout(resolve, 300));

        Promise.all([this.fetchAddresses(), minLoadTime]).finally(() => {
            this.isLoading = false;
        });
    },
    methods: {
        ...mapActions('addresses', [
            'CreateAddress',
            'UpdateAddress',
            'DeleteAddress',
            'SetDefaultAddress',
            'fetchAddresses'
        ]),

        async loadAddresses() {
            this.isLoading = true;
            const minLoadTime = new Promise(resolve =>
                setTimeout(resolve, 300)
            );

            await Promise.all([this.fetchAddresses(), minLoadTime]).finally(
                () => {
                    this.isLoading = false;
                }
            );
        },

        isDefaultAddress(address) {
            // Check if this address is the default one
            if (!address || !address.default) return false;
            const defaultValue = address.default;
            return (
                defaultValue === true ||
                defaultValue === 1 ||
                defaultValue === '1' ||
                defaultValue === 'true'
            );
        },

        editAddress(address) {
            this.selectedAddress = JSON.parse(JSON.stringify(address));
        },

        addAddress(address) {
            this.loading.create = true;
            this.CreateAddress(address)
                .then(() => {
                    this.newAddress = {};
                    return this.loadAddresses();
                })
                .then(() => {
                    this.loading.create = false;
                    this.$toast.success('Address added successfully');
                    this.activeTab = 'list';
                })
                .catch(() => {
                    this.loading.create = false;
                });
        },

        updateAddress(address) {
            this.loading.update = true;
            this.UpdateAddress(address)
                .then(() => {
                    return this.loadAddresses();
                })
                .then(() => {
                    this.selectedAddress = {};
                    this.loading.update = false;
                    this.$toast.success('Address updated successfully');
                })
                .catch(() => {
                    this.loading.update = false;
                });
        },

        setDefaultAddress(address) {
            this.loading.update = true;
            this.SetDefaultAddress(address)
                .then(() => {
                    return this.loadAddresses();
                })
                .then(() => {
                    this.selectedAddress = {};
                    this.loading.update = false;
                    this.$toast.success('Default address set successfully');
                })
                .catch(() => {
                    this.loading.update = false;
                });
        },

        deleteAddress(address) {
            if (confirm('Are you sure you want to delete this address?')) {
                this.loading.delete = true;
                this.DeleteAddress(address)
                    .then(() => {
                        return this.loadAddresses();
                    })
                    .then(() => {
                        this.selectedAddress = {};
                        this.loading.delete = false;
                        this.$toast.success('Address deleted successfully');
                    })
                    .catch(() => {
                        this.loading.delete = false;
                    });
            }
        }
    }
};
</script>

<style scoped>
.page {
    padding: 60px 0;
    background: var(--white, #fff);
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 16px;
}

/* Container Index */
.container-index {
    max-width: 1500px;
    width: 100%;
    margin: 0 auto;
    padding: 0 40px;
}

@media (max-width: 768px) {
    .container-index {
        padding: 0 20px;
    }
}

@media (max-width: 480px) {
    .container-index {
        padding: 0 16px;
    }
}

/* Page Header */
.page__header {
    text-align: center;
    margin-bottom: 60px;
    padding: 40px 0;
}

.page__title {
    font-size: 40px;
    font-weight: 700;
    color: var(--text, #1a1a1a);
    margin: 0 0 12px 0;
    line-height: 1.2;
}

.page__sub {
    font-size: 16px;
    color: var(--sub, #666);
    margin: 0;
    line-height: 1.6;
}

/* Loader Container */
.loader-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 400px;
    padding: 48px 16px;
}

.loader-spinner {
    width: 48px;
    height: 48px;
    border: 4px solid #e5e7eb;
    border-top-color: #29265f;
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
}

@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}

/* Address Layout */
.address-layout {
    display: flex;
    flex-direction: column;
    gap: 32px;
}

/* Tabs Navigation */
.tabs-nav {
    display: flex;
    gap: 12px;
    border-bottom: 1px solid var(--border, #eee);
    padding-bottom: 0;
}

.tab-btn {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 12px 20px;
    background: transparent;
    border: none;
    border-bottom: 3px solid transparent;
    font-size: 14px;
    font-weight: 600;
    color: var(--sub, #666);
    cursor: pointer;
    transition: all 0.3s ease;
    position: relative;
}

.tab-btn:hover {
    color: var(--text, #1a1a1a);
}

.tab-btn--active {
    color: #29265f;
    border-bottom-color: #29265f;
}

.tab-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 24px;
    height: 24px;
    background: rgba(62, 60, 111, 0.35);
    color: #29265f;
    border-radius: 50%;
    font-size: 12px;
    font-weight: 700;
}

/* Tab Content */
.tab-content {
    min-height: 400px;
}

.tab-pane {
    display: block;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 80px 20px;
    background: var(--muted, #f9f9f9);
    border-radius: 8px;
}

.empty-state svg {
    color: var(--sub, #999);
    margin-bottom: 20px;
    opacity: 0.6;
}

.empty-state__title {
    font-size: 20px;
    font-weight: 700;
    color: var(--text, #1a1a1a);
    margin: 0 0 8px 0;
}

.empty-state__text {
    font-size: 14px;
    color: var(--sub, #666);
    margin: 0 0 24px 0;
}

/* Addresses Table */
.table-wrapper {
    overflow-x: auto;
    border: 1px solid var(--border, #eee);
    border-radius: 8px;
}

.addresses-table {
    width: 100%;
    border-collapse: collapse;
}

.addresses-table thead {
    background: var(--muted, #f9f9f9);
    border-bottom: 1px solid var(--border, #eee);
}

.addresses-table th {
    padding: 14px 16px;
    text-align: left;
    font-size: 12px;
    font-weight: 700;
    color: var(--text, #1a1a1a);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    white-space: nowrap;
}

.addresses-table tbody tr {
    border-bottom: 1px solid var(--border, #eee);
    transition: background-color 0.2s ease;
}

.addresses-table tbody tr:hover {
    background-color: var(--muted, #f9f9f9);
}

.addresses-table tbody tr:last-child {
    border-bottom: none;
}

.addresses-table tr--default {
    background: rgba(36, 91, 255, 0.02);
}

.addresses-table tbody td {
    padding: 14px 16px;
    font-size: 13px;
    color: var(--text, #1a1a1a);
}

.addresses-table tbody td.td-address {
    font-weight: 600;
    color: #29265f;
}

.addresses-table tbody td.td-actions {
    text-align: center;
}

/* Badge */
.badge {
    display: inline-flex !important;
    align-items: center;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    white-space: nowrap;
    position: static !important;
    top: auto !important;
    right: auto !important;
    min-width: auto !important;
    height: auto !important;
    border: none !important;
}

.badge--default {
    background: #29265f;
    color: var(--white, #fff);
}

.badge--inactive {
    color: var(--sub, #999);
    background: transparent;
}

.badge--type {
    background: rgba(100, 116, 139, 0.15);
    color: #334155;
}

/* Icon Button */
.btn-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    border-radius: 6px;
    background: transparent;
    border: 1px solid var(--border, #eee);
    color: #29265f;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-icon:hover {
    background: rgba(62, 60, 111, 0.35);
    border-color: #29265f;
    color: #3e3c6f;
}

.btn-icon svg {
    width: 18px;
    height: 18px;
    stroke-width: 2;
}

/* Form Card */
.form-card {
    background: var(--white, #fff);
    border: 1px solid var(--border, #eee);
    border-radius: 8px;
    padding: 32px;
}

.form-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
}

.form-title {
    font-size: 20px;
    font-weight: 700;
    color: var(--text, #1a1a1a);
    margin: 0;
}

.btn-close {
    background: transparent;
    border: none;
    font-size: 24px;
    color: var(--sub, #666);
    cursor: pointer;
    padding: 0;
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: color 0.3s ease;
}

.btn-close:hover {
    color: var(--text, #1a1a1a);
}

/* Form */
.address-form {
    display: flex;
    flex-direction: column;
    gap: 24px;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.form-label {
    font-size: 13px;
    font-weight: 700;
    color: var(--text, #1a1a1a);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.form-input {
    padding: 12px 16px;
    border: 1px solid var(--border, #eee);
    border-radius: 6px;
    font-size: 14px;
    color: var(--text, #1a1a1a);
    background: var(--white, #fff);
    transition: all 0.3s ease;
    font-family: inherit;
}

.form-input::placeholder {
    color: var(--muted, #999);
}

.form-input:focus {
    outline: none;
    border-color: #29265f;
    box-shadow: 0 0 0 3px rgba(62, 60, 111, 0.35);
}

/* Form Actions */
.form-actions {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    padding-top: 12px;
    border-top: 1px solid var(--border, #eee);
}

/* Buttons */
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 10px 20px;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    border: 1px solid transparent;
    transition: all 0.3s ease;
    cursor: pointer;
    white-space: nowrap;
}

.btn--primary {
    background: #29265f;
    color: var(--white, #fff);
}

.btn--primary:hover {
    background: #3e3c6f;
    box-shadow: 0 4px 12px rgba(62, 60, 111, 0.2);
}

.btn--secondary {
    background: var(--muted, #f5f5f5);
    color: var(--text, #1a1a1a);
    border-color: var(--border, #eee);
}

.btn--secondary:hover {
    background: var(--white, #fff);
    border-color: #29265f;
    color: #29265f;
}

.btn--outline {
    background: transparent;
    color: #29265f;
    border-color: #29265f;
}

.btn--outline:hover {
    background: rgba(62, 60, 111, 0.35);
}

.btn--danger {
    background: #fee2e2;
    color: #991b1b;
    border-color: #fca5a5;
}

.btn--danger:hover {
    background: #fca5a5;
}

.btn--sm {
    padding: 8px 16px;
    font-size: 13px;
}

/* Disabled Button States */
.btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    pointer-events: none;
}

.btn--primary:disabled {
    background: #6b7280;
}

.btn--secondary:disabled {
    background: #e5e7eb;
    color: #9ca3af;
}

.btn--outline:disabled {
    border-color: #d1d5db;
    color: #9ca3af;
}

.btn--danger:disabled {
    background: #fecaca;
    color: #dc2626;
    border-color: #fecaca;
}

/* Responsive */
@media (max-width: 1024px) {
    .addresses-table th,
    .addresses-table td {
        padding: 12px 12px;
        font-size: 12px;
    }
}

@media (max-width: 768px) {
    .page {
        padding: 40px 0;
    }

    .page__header {
        margin-bottom: 40px;
        padding: 24px 0;
    }

    .page__title {
        font-size: 28px;
    }

    .tabs-nav {
        gap: 8px;
        overflow-x: auto;
    }

    .tab-btn {
        padding: 10px 16px;
        font-size: 13px;
    }

    .form-card {
        padding: 24px;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }

    .form-actions {
        flex-direction: column;
    }

    .form-actions .btn {
        width: 100%;
    }

    /* Table responsive */
    .table-wrapper {
        overflow-x: auto;
    }

    .addresses-table {
        min-width: 600px;
    }

    .addresses-table th,
    .addresses-table td {
        padding: 10px 12px;
        font-size: 12px;
    }
}

@media (max-width: 640px) {
    .page {
        padding: 24px 0;
    }

    .page__header {
        margin-bottom: 32px;
        padding: 16px 0;
    }

    .page__title {
        font-size: 24px;
    }

    .page__sub {
        font-size: 14px;
    }

    .tab-btn {
        padding: 8px 12px;
    }

    .form-card {
        padding: 20px;
    }

    .addresses-table {
        min-width: 700px;
    }

    .addresses-table th,
    .addresses-table td {
        padding: 8px 10px;
        font-size: 11px;
    }
}

/* RTL Support */
[dir='rtl'] .page__header {
    text-align: center;
}

[dir='rtl'] .page__title {
    text-align: center;
}

[dir='rtl'] .page__sub {
    text-align: center;
}

[dir='rtl'] .tabs-nav {
    direction: rtl;
}

[dir='rtl'] .tab-btn {
    direction: rtl;
}

[dir='rtl'] .empty-state {
    direction: rtl;
}

[dir='rtl'] .addresses-table {
    direction: rtl;
}

[dir='rtl'] .addresses-table th {
    text-align: right;
}

[dir='rtl'] .addresses-table td {
    text-align: right;
}

[dir='rtl'] .addresses-table td.td-actions {
    text-align: center;
}

[dir='rtl'] .form-header {
    direction: rtl;
}

[dir='rtl'] .form-title {
    text-align: right;
}

[dir='rtl'] .form-label {
    text-align: right;
}

[dir='rtl'] .form-input {
    text-align: right;
    direction: rtl;
}

[dir='rtl'] .form-actions {
    direction: rtl;
}

[dir='rtl'] .loader-container {
    direction: rtl;
}
</style>
