<template>
    <div>
        <!-- Animated gradient accent bar -->
        <div class="vh-grad-bar vh-a1"></div>

        <!-- Page header -->
        <div class="vh-ph vh-a1">
            <div>
                <div class="vh-ph-title">{{ $t('hub.settings') }}</div>
                <div class="vh-ph-sub">{{ $t('hub.settingsSub') }}</div>
            </div>
        </div>

        <!-- Tab navigation -->
        <div class="vh-settings-tabs vh-a2">
            <nuxt-link
                class="vh-settings-tab"
                :to="localePath('/vendor-hub/settings/general')"
            >
                {{ $t('hub.generalSettings') }}
            </nuxt-link>
            <nuxt-link
                class="vh-settings-tab act"
                :to="localePath('/vendor-hub/settings/zatca')"
            >
                {{ $t('hub.zatca') }}
            </nuxt-link>
        </div>

        <!-- ZATCA header -->
        <div class="zatca-header vh-a2">
            <h1 class="zatca-title">{{ $t('hub.zatca') }}</h1>
            <p class="zatca-subtitle">{{ $t('hub.zatcaFormSub') }}</p>
        </div>

        <!-- Form card -->
        <div class="zh-card vh-a3">
            <div class="zatca-grid">
                <!-- Organization Name -->
                <div class="zh-field">
                    <div class="zh-label">
                        {{ $t('hub.organizationName') }}
                        <span class="zh-req">*</span>
                    </div>
                    <input
                        v-model="form.organizationName"
                        class="zh-control"
                        type="text"
                    />
                </div>

                <!-- Common Name -->
                <div class="zh-field">
                    <div class="zh-label">
                        {{ $t('hub.commonName') }} <span class="zh-req">*</span>
                    </div>
                    <input
                        v-model="form.commonName"
                        class="zh-control"
                        type="text"
                    />
                </div>

                <!-- Organizational Unit Name -->
                <div class="zh-field">
                    <div class="zh-label">
                        {{ $t('hub.orgUnitName') }}
                        <span class="zh-req">*</span>
                    </div>
                    <input
                        v-model="form.orgUnitName"
                        class="zh-control"
                        type="text"
                    />
                </div>

                <!-- Email Address -->
                <div class="zh-field">
                    <div class="zh-label">
                        {{ $t('hub.emailAddress') }}
                        <span class="zh-req">*</span>
                    </div>
                    <input
                        v-model="form.email"
                        class="zh-control"
                        type="email"
                        autocomplete="email"
                    />
                </div>

                <!-- Tax Number -->
                <div class="zh-field">
                    <div class="zh-label">
                        {{ $t('hub.taxNumber') }} <span class="zh-req">*</span>
                    </div>
                    <input
                        v-model="form.taxNumber"
                        class="zh-control"
                        type="text"
                    />
                </div>

                <!-- OTP -->
                <div class="zh-field">
                    <div class="zh-label">
                        {{ $t('hub.otp') }} <span class="zh-req">*</span>
                    </div>
                    <input
                        v-model="form.otp"
                        class="zh-control"
                        type="text"
                        autocomplete="one-time-code"
                    />
                </div>

                <!-- Business Type -->
                <div class="zh-field">
                    <div class="zh-label">{{ $t('hub.businessType') }}</div>
                    <select
                        v-model="form.businessType"
                        class="zh-control zh-select"
                    >
                        <option value="both">{{
                            $t('hub.businessTypeBoth')
                        }}</option>
                        <option value="b2b">{{
                            $t('hub.businessTypeB2B')
                        }}</option>
                        <option value="b2c">{{
                            $t('hub.businessTypeB2C')
                        }}</option>
                    </select>
                </div>

                <!-- Business Category -->
                <div class="zh-field">
                    <div class="zh-label">
                        {{ $t('hub.businessCategory') }}
                        <span class="zh-req">*</span>
                    </div>
                    <select
                        v-model="form.businessCategory"
                        class="zh-control zh-select"
                    >
                        <option value="Trading">{{
                            $t('hub.businessCategoryTrading')
                        }}</option>
                        <option value="Services">{{
                            $t('hub.businessCategoryServices')
                        }}</option>
                        <option value="Manufacturing">{{
                            $t('hub.businessCategoryManufacturing')
                        }}</option>
                        <option value="Mixed">{{
                            $t('hub.businessCategoryMixed')
                        }}</option>
                    </select>
                </div>

                <!-- Registered Address -->
                <div class="zh-field">
                    <div class="zh-label">
                        {{ $t('hub.registeredAddress') }}
                        <span class="zh-req">*</span>
                    </div>
                    <input
                        v-model="form.registeredAddress"
                        class="zh-control"
                        type="text"
                    />
                </div>

                <!-- Street Name -->
                <div class="zh-field">
                    <div class="zh-label">
                        {{ $t('hub.streetName') }} <span class="zh-req">*</span>
                    </div>
                    <input
                        v-model="form.streetName"
                        class="zh-control"
                        type="text"
                    />
                </div>

                <!-- Building Number -->
                <div class="zh-field">
                    <div class="zh-label">
                        {{ $t('hub.buildingNumber') }}
                        <span class="zh-req">*</span>
                    </div>
                    <input
                        v-model="form.buildingNumber"
                        class="zh-control"
                        type="text"
                    />
                </div>

                <!-- Postal Number -->
                <div class="zh-field">
                    <div class="zh-label">
                        {{ $t('hub.postalNumber') }}
                        <span class="zh-req">*</span>
                    </div>
                    <input
                        v-model="form.postalNumber"
                        class="zh-control"
                        type="text"
                    />
                </div>

                <!-- City -->
                <div class="zh-field">
                    <div class="zh-label">
                        {{ $t('hub.zatcaCity') }} <span class="zh-req">*</span>
                    </div>
                    <input v-model="form.city" class="zh-control" type="text" />
                </div>

                <!-- City Subdivision -->
                <div class="zh-field">
                    <div class="zh-label">
                        {{ $t('hub.citySubdivision') }}
                        <span class="zh-req">*</span>
                    </div>
                    <input
                        v-model="form.citySubdivision"
                        class="zh-control"
                        type="text"
                    />
                </div>

                <!-- Plot Identification - full width -->
                <div class="zh-field zh-field--full">
                    <div class="zh-label">
                        {{ $t('hub.plotIdentification') }}
                        <span class="zh-req">*</span>
                    </div>
                    <input
                        v-model="form.plotIdentification"
                        class="zh-control zh-control--plot"
                        type="text"
                    />
                </div>
            </div>

            <div class="zatca-actions">
                <button
                    class="zh-btn-save"
                    type="button"
                    :disabled="saving"
                    @click="save"
                >
                    <span v-if="saving">&#x23F3;</span>
                    {{ $t('hub.saveAndUpdate') }}
                </button>
            </div>
        </div>

        <!-- Company Keys card -->
        <div class="zh-card zh-keys-card vh-a3">
            <div class="zh-keys-title">{{ $t('hub.companyKeys') }}</div>
            <div class="zh-keys-table">
                <div class="zh-keys-row">
                    <div class="zh-keys-label">
                        {{ $t('hub.zatcaEnvironmentKey') }}
                    </div>
                    <div class="zh-keys-value zh-keys-value--plain">
                        {{ keys.environment || '&mdash;' }}
                    </div>
                </div>
                <div class="zh-keys-row">
                    <div class="zh-keys-label">{{ $t('hub.cnf') }}</div>
                    <div class="zh-keys-value zh-keys-value--mono">
                        {{ keys.cnf || '&mdash;' }}
                    </div>
                </div>
                <div class="zh-keys-row">
                    <div class="zh-keys-label">{{ $t('hub.publicKey') }}</div>
                    <div class="zh-keys-value zh-keys-value--mono">
                        {{ keys.publicKey || '&mdash;' }}
                    </div>
                </div>
                <div class="zh-keys-row">
                    <div class="zh-keys-label">{{ $t('hub.csr') }}</div>
                    <div class="zh-keys-value zh-keys-value--mono">
                        {{ keys.csr || '&mdash;' }}
                    </div>
                </div>
                <div class="zh-keys-row">
                    <div class="zh-keys-label">
                        {{ $t('hub.productionCsid') }}
                    </div>
                    <div class="zh-keys-value zh-keys-value--mono">
                        {{ keys.productionCsid || '&mdash;' }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    layout: 'vendor-hub',

    data() {
        const z = this.$store.state.vendorSettings.zatca;
        return {
            form: {
                organizationName: z.organizationName,
                commonName: z.commonName,
                orgUnitName: z.orgUnitName,
                email: z.email,
                taxNumber: z.taxNumber,
                otp: z.otp,
                businessType: z.businessType,
                businessCategory: z.businessCategory,
                registeredAddress: z.registeredAddress,
                streetName: z.streetName,
                buildingNumber: z.buildingNumber,
                postalNumber: z.postalNumber,
                city: z.city,
                citySubdivision: z.citySubdivision,
                plotIdentification: z.plotIdentification
            }
        };
    },

    computed: {
        saving() {
            return this.$store.state.vendorSettings.saving;
        },
        keys() {
            return this.$store.state.vendorSettings.zatca.keys;
        }
    },

    methods: {
        async save() {
            this.$store.commit('vendorSettings/setZatca', { ...this.form });
            await this.$store.dispatch('vendorSettings/saveZatca');
            if (!this.$store.state.vendorSettings.error) {
                this.$vToastify.success(this.$t('hub.saveAndUpdate') + ' ✓');
            } else {
                this.$vToastify.error(this.$store.state.vendorSettings.error);
            }
        }
    }
};
</script>

<style lang="scss" scoped>
.vh-settings-tabs {
    display: flex;
    gap: 4px;
    padding: 0 0 16px;
    border-bottom: 1px solid var(--vh-border);
    margin-bottom: 20px;
}
.vh-settings-tab {
    display: inline-flex;
    align-items: center;
    padding: 8px 16px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 500;
    color: var(--vh-text2);
    text-decoration: none;
    border: 1px solid transparent;
    transition: all 0.18s;
    &:hover {
        background: #f3f4f6;
        color: var(--vh-text1);
    }
    &.act {
        background: linear-gradient(135deg, #29265f 0%, #3e3c6f 100%);
        color: #fff;
        border-color: transparent;
        font-weight: 600;
        box-shadow: 0 4px 14px rgba(41, 38, 95, 0.25);
    }
}
.zatca-header {
    margin-bottom: 16px;
}
.zatca-title {
    font-size: 20px;
    font-weight: 700;
    color: var(--vh-text1);
    margin: 0 0 4px;
}
.zatca-subtitle {
    font-size: 13px;
    color: var(--vh-text3);
    margin: 0;
}
.zh-card {
    background: #fff;
    border: 1px solid var(--vh-border);
    border-radius: 14px;
    padding: 24px;
    box-shadow: var(--vh-shadow-sm);
    margin-bottom: 20px;
}
.zatca-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px 24px;
    @media (max-width: 720px) {
        grid-template-columns: 1fr;
    }
}
.zh-field {
    display: flex;
    flex-direction: column;
    gap: 5px;
    &--full {
        grid-column: 1 / -1;
    }
}
.zh-label {
    font-size: 12px;
    color: var(--vh-text2);
    font-weight: 600;
}
.zh-req {
    color: #e53935;
    margin-inline-start: 2px;
}
.zh-control {
    height: 40px;
    border-radius: 10px;
    border: 1px solid var(--vh-border);
    background: #f7f9fc;
    padding: 0 13px;
    font-size: 13.5px;
    color: var(--vh-text1);
    font-family: inherit;
    transition: border-color 0.18s, box-shadow 0.18s, background 0.18s;
    width: 100%;
    box-sizing: border-box;
    &:focus {
        outline: none;
        border-color: rgba(41, 38, 95, 0.45);
        background: #fff;
        box-shadow: 0 0 0 3px rgba(41, 38, 95, 0.1);
    }
    &--plot {
        max-width: 440px;
        @media (max-width: 720px) {
            max-width: 100%;
        }
    }
}
.zh-select {
    appearance: none;
    -webkit-appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23888' stroke-width='2.5'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
    background-color: #f7f9fc;
    cursor: pointer;
    padding-inline-end: 32px;
    [dir='rtl'] & {
        background-position: left 12px center;
    }
}
.zatca-actions {
    margin-top: 22px;
}
.zh-btn-save {
    background: linear-gradient(135deg, #29265f 0%, #3e3c6f 100%);
    color: #fff;
    border: none;
    border-radius: 10px;
    padding: 10px 26px;
    font-size: 13.5px;
    font-weight: 600;
    cursor: pointer;
    transition: filter 0.18s, transform 0.15s, box-shadow 0.18s;
    box-shadow: 0 2px 8px rgba(41, 38, 95, 0.25);
    font-family: inherit;
    &:hover:not(:disabled) {
        filter: brightness(1.07);
        transform: translateY(-1px);
        box-shadow: 0 4px 14px rgba(41, 38, 95, 0.3);
    }
    &:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
}
.zh-keys-card {
    padding: 20px 24px;
}
.zh-keys-title {
    font-size: 14px;
    font-weight: 700;
    color: var(--vh-text1);
    margin-bottom: 14px;
}
.zh-keys-table {
    border: 1px solid var(--vh-border);
    border-radius: 10px;
    overflow: hidden;
}
.zh-keys-row {
    display: flex;
    align-items: stretch;
    border-bottom: 1px solid #eef1f8;
    &:last-child {
        border-bottom: none;
    }
}
.zh-keys-label {
    width: 180px;
    min-width: 180px;
    padding: 11px 16px;
    font-size: 12.5px;
    font-weight: 600;
    color: var(--vh-text2);
    background: #f7f9fc;
    border-inline-end: 1px solid var(--vh-border);
    display: flex;
    align-items: center;
}
.zh-keys-value {
    padding: 11px 16px;
    flex: 1;
    display: flex;
    align-items: center;
    overflow: hidden;
    white-space: nowrap;
    text-overflow: ellipsis;
    &--plain {
        font-size: 13px;
        color: var(--vh-text2);
    }
    &--mono {
        font-size: 11.5px;
        color: #29265f;
        font-family: 'Courier New', monospace;
    }
}
</style>
