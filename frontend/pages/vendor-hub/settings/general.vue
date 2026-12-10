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
                :class="{ act: true }"
                :to="localePath('/vendor-hub/settings/general')"
            >
                {{ $t('hub.generalSettings') }}
            </nuxt-link>
            <nuxt-link
                class="vh-settings-tab"
                :to="localePath('/vendor-hub/settings/zatca')"
            >
                {{ $t('hub.zatca') }}
            </nuxt-link>
        </div>

        <!-- General Settings card -->
        <div class="vh-card vh-a3">
            <!-- Card header -->
            <div class="vh-settings-card-hd">
                <div>
                    <div class="vh-settings-card-t">
                        {{ $t('hub.generalSettings') }}
                    </div>
                    <div class="vh-settings-card-s">
                        {{ $t('hub.generalSettingsSub') }}
                    </div>
                </div>
                <div class="vh-settings-card-actions">
                    <span v-if="saved" class="vh-tg up" role="status">
                        {{ $t('hub.saved') }}
                    </span>
                    <button
                        class="vh-btn pri"
                        type="button"
                        :disabled="saving"
                        @click="save"
                    >
                        <span v-if="saving">⏳</span>
                        {{ $t('hub.saveChanges') }}
                    </button>
                </div>
            </div>

            <!-- Form grid -->
            <div class="vh-settings-grid">
                <!-- Left column -->
                <div>
                    <div class="vh-settings-field">
                        <div class="vh-settings-label">
                            {{ $t('hub.companyNameField') }}
                        </div>
                        <input
                            v-model="form.companyName"
                            class="vh-settings-control"
                            type="text"
                            autocomplete="organization"
                        />
                    </div>

                    <div class="vh-settings-field">
                        <div class="vh-settings-label">
                            {{ $t('hub.defaultCurrency') }}
                        </div>
                        <input
                            v-model="form.currency"
                            class="vh-settings-control"
                            type="text"
                        />
                    </div>

                    <div class="vh-settings-field">
                        <div class="vh-settings-label">
                            {{ $t('hub.timezone') }}
                        </div>
                        <input
                            v-model="form.timezone"
                            class="vh-settings-control"
                            type="text"
                        />
                    </div>
                </div>

                <!-- Right column -->
                <div>
                    <div class="vh-settings-field">
                        <div class="vh-settings-label">
                            {{ $t('hub.defaultLanguage') }}
                        </div>
                        <select
                            v-model="form.defaultLanguage"
                            class="vh-settings-control"
                        >
                            <option value="en">English</option>
                            <option value="ar">العربية</option>
                        </select>
                        <div class="vh-settings-hint">
                            {{ $t('hub.defaultLanguageHint') }}
                        </div>
                    </div>

                    <div class="vh-settings-field">
                        <div class="vh-settings-label">
                            {{ $t('hub.notificationsLabel') }}
                        </div>
                        <select
                            v-model="form.notifications"
                            class="vh-settings-control"
                        >
                            <option value="important">{{
                                $t('hub.notificationsImportant')
                            }}</option>
                            <option value="all">{{
                                $t('hub.notificationsAll')
                            }}</option>
                            <option value="off">{{
                                $t('hub.notificationsOff')
                            }}</option>
                        </select>
                        <div class="vh-settings-hint">
                            {{ $t('hub.notificationsHint') }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer actions -->
            <div class="vh-settings-footer">
                <button class="vh-btn ghost" type="button">
                    {{ $t('hub.exportSettings') }}
                </button>
                <button class="vh-btn vh-btn--danger" type="button">
                    {{ $t('hub.resetToDefaults') }}
                </button>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    layout: 'vendor-hub',

    data() {
        return {
            form: {
                companyName: this.$store.state.vendorSettings.general
                    .companyName,
                currency: this.$store.state.vendorSettings.general.currency,
                timezone: this.$store.state.vendorSettings.general.timezone,
                defaultLanguage: this.$store.state.vendorSettings.general
                    .defaultLanguage,
                notifications: this.$store.state.vendorSettings.general
                    .notifications
            }
        };
    },

    computed: {
        saving() {
            return this.$store.state.vendorSettings.saving;
        },
        saved() {
            return this.$store.state.vendorSettings.saved;
        }
    },

    methods: {
        async save() {
            this.$store.commit('vendorSettings/setGeneral', { ...this.form });
            await this.$store.dispatch('vendorSettings/saveGeneral');
            if (!this.$store.state.vendorSettings.error) {
                this.$vToastify.success(this.$t('hub.saveChanges') + ' ✓');
            } else {
                this.$vToastify.error(this.$store.state.vendorSettings.error);
            }
        }
    }
};
</script>

<style lang="scss" scoped>
/* Settings tab navigation */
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

/* Card header */
.vh-settings-card-hd {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 20px;
    padding-bottom: 16px;
    border-bottom: 1px solid var(--vh-border);
}

.vh-settings-card-t {
    font-size: 15px;
    font-weight: 700;
    color: var(--vh-text1);
}

.vh-settings-card-s {
    font-size: 13px;
    color: var(--vh-text3);
    margin-top: 3px;
}

.vh-settings-card-actions {
    display: flex;
    align-items: center;
    gap: 10px;
}

/* Two-column form grid */
.vh-settings-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;

    @media (max-width: 720px) {
        grid-template-columns: 1fr;
    }
}

/* Individual field */
.vh-settings-field {
    margin-bottom: 14px;
}

.vh-settings-label {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: var(--vh-text3);
    margin-bottom: 6px;
}

.vh-settings-control {
    width: 100%;
    height: 38px;
    padding: 0 12px;
    border: 1px solid var(--vh-border);
    border-radius: 10px;
    font-size: 13px;
    color: var(--vh-text1);
    background: #fff;
    box-shadow: var(--vh-shadow-sm);
    transition: border-color 0.2s, box-shadow 0.2s;
    font-family: inherit;

    &:focus {
        outline: none;
        border-color: rgba(41, 38, 95, 0.45);
        box-shadow: 0 0 0 4px rgba(41, 38, 95, 0.1);
    }
}

.vh-settings-hint {
    font-size: 12px;
    color: var(--vh-text3);
    margin-top: 6px;
    line-height: 1.5;
}

/* Footer actions */
.vh-settings-footer {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin-top: 20px;
    padding-top: 16px;
    border-top: 1px solid var(--vh-border);
}

/* Danger button variant */
.vh-btn--danger {
    border-color: rgba(239, 68, 68, 0.35);
    color: #ef4444;

    &:hover {
        background: #fef2f2;
    }
}
</style>
