<template>
    <div>
        <div class="vh-grad-bar vh-a1"></div>

        <!-- Page header -->
        <div class="vh-ph vh-a1">
            <div style="display:flex;align-items:center;gap:12px;">
                <nuxt-link
                    :to="localePath('/vendor-hub/products')"
                    class="vh-btn ghost"
                    style="padding:0 10px;gap:6px;"
                >
                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke-width="2"
                        class="vh-back-icon"
                        style="width:14px;height:14px;stroke:currentColor;"
                    >
                        <path d="M19 12H5" />
                        <path d="M12 19l-7-7 7-7" />
                    </svg>
                </nuxt-link>
                <div>
                    <div class="vh-ph-title">{{ $t('hub.newProduct') }}</div>
                    <div class="vh-ph-sub">{{ $t('hub.newProductSub') }}</div>
                </div>
            </div>
            <div
                style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;"
            >
                <nuxt-link
                    :to="localePath('/vendor-hub/products')"
                    class="vh-btn ghost"
                    >{{ $t('hub.cancel') }}</nuxt-link
                >
                <button
                    class="vh-btn pri"
                    type="button"
                    :disabled="saving"
                    @click="handleSave"
                >
                    <svg
                        v-if="!saving"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke-width="2"
                    >
                        <path
                            d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"
                        />
                        <path d="M17 21v-8H7v8" />
                        <path d="M7 3v5h8" />
                    </svg>
                    <span v-if="saving">⏳</span>
                    {{
                        saving
                            ? $t('hub.saving') || 'Saving...'
                            : $t('hub.saveProduct')
                    }}
                </button>
            </div>
        </div>

        <!-- Save toast -->
        <transition name="np-fade">
            <div v-if="saved" class="np-save-banner">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                    <path d="M22 4L12 14.01l-3-3" />
                </svg>
                {{ $t('hub.saved') }}
            </div>
        </transition>

        <!-- Loading state -->
        <div v-if="loadingCreationData" class="np-loader">
            <div class="np-loader-spinner"></div>
            <span>{{ $t('hub.loadingData') || 'Loading product data…' }}</span>
        </div>

        <div v-else class="np-layout vh-a2">
            <!-- LEFT MAIN COLUMN -->
            <div class="np-main">
                <!-- Basic Info Card -->
                <div class="vh-card np-card">
                    <div class="np-section-hd">
                        <div class="np-section-icon np-icon-b">
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke-width="1.8"
                            >
                                <path
                                    d="M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z"
                                />
                            </svg>
                        </div>
                        <div>
                            <div class="np-section-title">
                                {{ $t('hub.basicInfo') }}
                            </div>
                            <div class="np-section-sub">
                                {{ $t('hub.basicInfoSub') }}
                            </div>
                        </div>
                    </div>

                    <div class="np-row2">
                        <div class="np-field">
                            <label class="np-label"
                                >{{ $t('hub.name') }}
                                <span class="np-req">*</span></label
                            >
                            <input
                                v-if="uiLang === 'en'"
                                v-model="form.nameEn"
                                class="np-control"
                                :class="{ 'has-error': validationErrors.name }"
                                :placeholder="$t('hub.enterName')"
                                dir="ltr"
                                @input="clearFieldError('name')"
                            />
                            <input
                                v-else
                                v-model="form.nameAr"
                                class="np-control"
                                :class="{ 'has-error': validationErrors.name }"
                                :placeholder="
                                    $t('hub.enterNameAr') ||
                                        'مثال: شوكولاتة 100 جرام'
                                "
                                dir="rtl"
                                @input="clearFieldError('name')"
                            />
                            <div
                                v-if="uiLang === 'en' && form.nameAr"
                                class="np-lang-hint"
                                dir="rtl"
                            >
                                {{ form.nameAr }}
                            </div>
                            <div
                                v-if="uiLang === 'ar' && form.nameEn"
                                class="np-lang-hint"
                            >
                                {{ form.nameEn }}
                            </div>
                            <span
                                v-if="validationErrors.name"
                                class="field-error"
                                >{{ validationErrors.name }}</span
                            >
                        </div>
                    </div>

                    <div class="np-lang-bar">
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke-width="1.8"
                            style="width:18px;height:18px;stroke:var(--vh-text3);flex-shrink:0;"
                        >
                            <path d="M4 5h7" />
                            <path d="M9 3v2c0 4.418-2.239 8-5 8" />
                            <path d="M5 9c0 2.144 2.952 3.908 6.7 4" />
                            <rect x="13" y="5" width="9" height="14" rx="2" />
                            <path d="M17 5v4" />
                            <path d="M15 7h4" />
                        </svg>
                        <button
                            class="np-lang-seg"
                            :class="{ act: uiLang === 'en' }"
                            @click="uiLang = 'en'"
                            type="button"
                        >
                            EN
                        </button>
                        <button
                            class="np-lang-seg"
                            :class="{ act: uiLang === 'ar' }"
                            @click="uiLang = 'ar'"
                            type="button"
                        >
                            عربي
                        </button>
                    </div>

                    <div class="np-field" style="margin-bottom:16px;">
                        <label class="np-label">{{ $t('hub.enabled') }}</label>
                        <div class="np-toggle-group">
                            <button
                                class="np-toggle-btn"
                                :class="{ act: form.enabled }"
                                @click="form.enabled = true"
                                type="button"
                            >
                                {{ $t('hub.yes') }}
                            </button>
                            <button
                                class="np-toggle-btn"
                                :class="{ act: !form.enabled }"
                                @click="form.enabled = false"
                                type="button"
                            >
                                {{ $t('hub.no') }}
                            </button>
                        </div>
                    </div>

                    <div class="np-row2">
                        <div class="np-field">
                            <label class="np-label"
                                >{{ $t('hub.mainCategory') }}
                                <span class="np-req">*</span></label
                            >
                            <div class="np-sel-wrap">
                                <select
                                    v-model="form.mainCategory"
                                    class="np-control"
                                    :class="{
                                        'has-error':
                                            validationErrors.mainCategory
                                    }"
                                    @change="clearFieldError('mainCategory')"
                                >
                                    <option value=""
                                        >-
                                        {{ $t('hub.selectMainCategory') }}
                                        -</option
                                    >
                                    <option
                                        v-for="category in creationData.categories"
                                        :key="category.id"
                                        :value="category.id"
                                    >
                                        {{ category.name }}
                                    </option>
                                </select>
                                <svg
                                    class="np-sel-arrow"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke-width="2"
                                >
                                    <polyline points="6 9 12 15 18 9" />
                                </svg>
                            </div>
                            <span
                                v-if="validationErrors.mainCategory"
                                class="field-error"
                                >{{ validationErrors.mainCategory }}</span
                            >
                        </div>
                        <div class="np-field">
                            <label class="np-label"
                                >{{ $t('hub.subcategory') }}
                                <span class="np-req">*</span></label
                            >
                            <div class="np-sel-wrap">
                                <select
                                    v-model="form.subcategory"
                                    class="np-control"
                                    :disabled="!form.mainCategory"
                                >
                                    <option value=""
                                        >-
                                        {{ $t('hub.selectSubcategory') }}
                                        -</option
                                    >
                                    <option
                                        v-for="category in subcategories"
                                        :key="category.id"
                                        :value="category.id"
                                    >
                                        {{ category.name }}
                                    </option>
                                </select>
                                <svg
                                    class="np-sel-arrow"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke-width="2"
                                >
                                    <polyline points="6 9 12 15 18 9" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="np-field">
                        <label class="np-label">{{
                            $t('hub.alternativeItems')
                        }}</label>
                        <div class="np-multi-wrap">
                            <div class="np-multi-tags">
                                <span
                                    v-for="(tag, i) in form.alternativeItems"
                                    :key="i"
                                    class="np-mtag"
                                >
                                    {{ tag }}
                                    <button
                                        class="np-mtag-rm"
                                        @click="removeAltItem(i)"
                                        type="button"
                                    >
                                        ×
                                    </button>
                                </span>
                                <div
                                    class="np-sel-wrap"
                                    style="flex:1;min-width:160px;"
                                >
                                    <select
                                        @change="addAltItem"
                                        class="np-multi-sel"
                                    >
                                        <option value=""
                                            >-
                                            {{
                                                $t('hub.selectAlternativeItems')
                                            }}
                                            -</option
                                        >
                                        <option
                                            v-for="category in creationData.categories"
                                            :key="'alt-' + category.id"
                                            :value="category.name"
                                        >
                                            {{ category.name }}
                                        </option>
                                    </select>
                                    <svg
                                        class="np-sel-arrow"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke-width="2"
                                    >
                                        <polyline points="6 9 12 15 18 9" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="np-field">
                        <label class="np-label">{{
                            $t('hub.description')
                        }}</label>
                        <textarea
                            id="np-description-rte"
                            class="np-control np-textarea"
                        ></textarea>
                    </div>

                    <div class="np-field">
                        <label class="np-label">{{
                            $t('hub.shortDescription')
                        }}</label>
                        <textarea
                            v-model="form.shortDescription"
                            class="np-control np-textarea"
                            :placeholder="$t('hub.enterShortDescription')"
                        ></textarea>
                    </div>

                    <div class="np-row2">
                        <div class="np-field">
                            <label class="np-label"
                                >{{ $t('hub.minimumQuantity') }}
                                <span class="np-req">*</span></label
                            >
                            <input
                                v-model.number="form.minQty"
                                type="number"
                                class="np-control"
                                :placeholder="$t('hub.enterMinimumQuantity')"
                                min="0"
                            />
                        </div>
                        <div class="np-field">
                            <label class="np-label"
                                >{{ $t('hub.maximumQuantity') }}
                                <span class="np-req">*</span></label
                            >
                            <input
                                v-model.number="form.maxQty"
                                type="number"
                                class="np-control"
                                :placeholder="$t('hub.enterMaximumQuantity')"
                                min="0"
                            />
                        </div>
                    </div>
                </div>

                <!-- Billing Card -->
                <div class="vh-card np-card">
                    <div class="np-section-hd">
                        <div class="np-section-icon np-icon-m">
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke-width="1.8"
                            >
                                <path
                                    d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"
                                />
                            </svg>
                        </div>
                        <div>
                            <div class="np-section-title">
                                {{ $t('hub.billing') }}
                            </div>
                            <div class="np-section-sub">
                                {{ $t('hub.billingSub') }}
                            </div>
                        </div>
                    </div>

                    <div class="np-check-row" style="margin-bottom:18px;">
                        <label class="np-check">
                            <input type="checkbox" v-model="form.saleInfo" />
                            <span class="np-check-box"></span>
                            <span class="np-check-label">{{
                                $t('hub.saleInformation')
                            }}</span>
                        </label>
                        <label class="np-check">
                            <input
                                type="checkbox"
                                v-model="form.purchaseInfo"
                            />
                            <span class="np-check-box"></span>
                            <span class="np-check-label">{{
                                $t('hub.purchaseInformation')
                            }}</span>
                        </label>
                    </div>

                    <div class="np-row2">
                        <div v-if="form.saleInfo" class="np-field">
                            <label class="np-label"
                                >{{ $t('hub.salePrice') }}
                                <span class="np-req">*</span></label
                            >
                            <div class="np-input-pre">
                                <span class="np-pre-badge"
                                    ><CurrencySymbol
                                /></span>
                                <input
                                    v-model.number="form.salePrice"
                                    type="number"
                                    class="np-control np-pre-input"
                                    :placeholder="$t('hub.enterSalePrice')"
                                    step="0.01"
                                    :class="{
                                        'has-error': validationErrors.salePrice
                                    }"
                                    @input="clearFieldError('salePrice')"
                                />
                            </div>
                            <span
                                v-if="validationErrors.salePrice"
                                class="field-error"
                                >{{ validationErrors.salePrice }}</span
                            >
                        </div>
                        <div v-if="form.purchaseInfo" class="np-field">
                            <label class="np-label"
                                >{{ $t('hub.purchasePrice') }}
                                <span class="np-req">*</span></label
                            >
                            <div class="np-input-pre">
                                <span class="np-pre-badge"
                                    ><CurrencySymbol
                                /></span>
                                <input
                                    v-model.number="form.purchasePrice"
                                    type="number"
                                    class="np-control np-pre-input"
                                    :placeholder="$t('hub.enterPurchasePrice')"
                                    step="0.01"
                                    :class="{
                                        'has-error':
                                            validationErrors.purchasePrice
                                    }"
                                    @input="clearFieldError('purchasePrice')"
                                />
                            </div>
                            <span
                                v-if="validationErrors.purchasePrice"
                                class="field-error"
                                >{{ validationErrors.purchasePrice }}</span
                            >
                        </div>
                    </div>

                    <div class="np-field">
                        <label class="np-label">{{ $t('hub.vat') }}</label>
                        <div class="np-multi-wrap">
                            <div class="np-multi-tags">
                                <span
                                    v-for="(v, i) in form.vatTags"
                                    :key="i"
                                    class="np-mtag np-mtag-blue"
                                >
                                    {{ v }}
                                    <button
                                        class="np-mtag-rm"
                                        @click="removeVat(i)"
                                        type="button"
                                    >
                                        ×
                                    </button>
                                </span>
                                <div
                                    class="np-sel-wrap"
                                    style="flex:1;min-width:160px;"
                                >
                                    <select
                                        @change="addVat"
                                        class="np-multi-sel"
                                    >
                                        <option value=""
                                            >-
                                            {{ $t('hub.selectVat') }} -</option
                                        >
                                        <option
                                            v-for="tax in creationData.taxes"
                                            :key="tax.id"
                                            :value="tax.title"
                                        >
                                            {{ tax.title }}
                                        </option>
                                    </select>
                                    <svg
                                        class="np-sel-arrow"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke-width="2"
                                    >
                                        <polyline points="6 9 12 15 18 9" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="np-row2">
                        <div class="np-field">
                            <label class="np-label">{{
                                $t('hub.productionDate')
                            }}</label>
                            <input
                                v-model="form.productionDate"
                                type="date"
                                class="np-control"
                            />
                        </div>
                        <div class="np-field">
                            <label class="np-label">{{
                                $t('hub.expiredDate')
                            }}</label>
                            <input
                                v-model="form.expiredDate"
                                type="date"
                                class="np-control"
                            />
                        </div>
                    </div>
                    <div
                        class="np-field"
                        style="max-width:50%;padding-inline-end:7px;"
                    >
                        <label class="np-label">{{
                            $t('hub.receivedDate')
                        }}</label>
                        <input
                            v-model="form.receivedDate"
                            type="date"
                            class="np-control"
                        />
                    </div>
                </div>

                <!-- Additional Information Card -->
                <div class="vh-card np-card">
                    <div class="np-section-hd">
                        <div class="np-section-icon np-icon-t">
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke-width="1.8"
                            >
                                <circle cx="12" cy="12" r="10" />
                                <path d="M12 8v4" />
                                <path d="M12 16h.01" />
                            </svg>
                        </div>
                        <div>
                            <div class="np-section-title">
                                {{ $t('hub.additionalInformation') }}
                            </div>
                            <div class="np-section-sub">
                                {{ $t('hub.additionalInformationSub') }}
                            </div>
                        </div>
                    </div>
                    <div class="np-field">
                        <label class="np-label">{{
                            $t('hub.modifiersGroup')
                        }}</label>
                        <div class="np-sel-wrap">
                            <select
                                v-model="form.modifiersGroup"
                                class="np-control"
                            >
                                <option value=""
                                    >-
                                    {{ $t('hub.selectModifiersGroup') }}
                                    -</option
                                >
                                <option
                                    v-for="modifier in creationData.modifiers"
                                    :key="modifier.id"
                                    :value="modifier.id"
                                >
                                    {{ modifier.name }}
                                </option>
                            </select>
                            <svg
                                class="np-sel-arrow"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke-width="2"
                            >
                                <polyline points="6 9 12 15 18 9" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Inventory Card -->
                <div class="vh-card np-card">
                    <div class="np-section-hd">
                        <div class="np-section-icon np-icon-s">
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke-width="1.8"
                            >
                                <rect
                                    x="3"
                                    y="7"
                                    width="18"
                                    height="14"
                                    rx="2"
                                />
                                <path
                                    d="M7 7V5a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v2"
                                />
                                <path d="M7 13h4" />
                            </svg>
                        </div>
                        <div>
                            <div class="np-section-title">
                                {{ $t('hub.inventory') }}
                            </div>
                            <div class="np-section-sub">
                                {{ $t('hub.inventorySub') }}
                            </div>
                        </div>
                    </div>

                    <div class="np-check-grid">
                        <label class="np-check"
                            ><input
                                type="checkbox"
                                v-model="form.returnableItem"
                            /><span class="np-check-box"></span
                            ><span class="np-check-label">{{
                                $t('hub.returnableItem')
                            }}</span></label
                        >
                        <label class="np-check"
                            ><input
                                type="checkbox"
                                v-model="form.trackInventory"
                            /><span class="np-check-box"></span
                            ><span class="np-check-label">{{
                                $t('hub.trackInventory')
                            }}</span></label
                        >
                        <label class="np-check"
                            ><input
                                type="checkbox"
                                v-model="form.rawMaterial"
                            /><span class="np-check-box"></span
                            ><span class="np-check-label">{{
                                $t('hub.rawMaterial')
                            }}</span></label
                        >
                        <label class="np-check"
                            ><input
                                type="checkbox"
                                v-model="form.saudiMade"
                            /><span class="np-check-box"></span
                            ><span class="np-check-label">{{
                                $t('hub.saudiMade')
                            }}</span></label
                        >
                        <label class="np-check"
                            ><input
                                type="checkbox"
                                v-model="form.addVariants"
                            /><span class="np-check-box"></span
                            ><span class="np-check-label">{{
                                $t('hub.addVariants')
                            }}</span></label
                        >
                    </div>

                    <div class="np-row2" style="margin-top:20px;">
                        <div class="np-field">
                            <label class="np-label"
                                >{{ $t('hub.sku') }}
                                <span class="np-req">*</span></label
                            >
                            <input
                                v-model="form.sku"
                                class="np-control"
                                :class="{ 'has-error': validationErrors.sku }"
                                :placeholder="$t('hub.enterSku')"
                                @input="clearFieldError('sku')"
                            />
                            <span
                                v-if="validationErrors.sku"
                                class="field-error"
                                >{{ validationErrors.sku }}</span
                            >
                        </div>
                        <div class="np-field">
                            <label class="np-label"
                                >{{ $t('hub.unit') }}
                                <span class="np-req">*</span></label
                            >
                            <div class="np-sel-wrap">
                                <select
                                    v-model="form.unit"
                                    class="np-control"
                                    :class="{
                                        'has-error': validationErrors.unit
                                    }"
                                    @change="clearFieldError('unit')"
                                >
                                    <option value=""
                                        >- {{ $t('hub.selectUnit') }} -</option
                                    >
                                    <option
                                        v-for="unit in creationData.units"
                                        :key="unit"
                                        :value="unit"
                                    >
                                        {{ unit }}
                                    </option>
                                </select>
                                <svg
                                    class="np-sel-arrow"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke-width="2"
                                >
                                    <polyline points="6 9 12 15 18 9" />
                                </svg>
                            </div>
                            <span
                                v-if="validationErrors.unit"
                                class="field-error"
                                >{{ validationErrors.unit }}</span
                            >
                        </div>
                    </div>

                    <div class="np-field">
                        <label class="np-label">{{ $t('hub.barcode') }}</label>
                        <div style="display:flex;gap:8px;">
                            <input
                                v-model="form.barcode"
                                class="np-control"
                                style="flex:1;"
                                :placeholder="$t('hub.enterBarcode')"
                            />
                            <button
                                class="vh-btn ghost"
                                type="button"
                                @click="generateBarcode"
                                style="flex-shrink:0;height:40px;gap:6px;"
                            >
                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke-width="1.8"
                                >
                                    <rect x="4" y="4" width="4" height="16" />
                                    <rect x="10" y="4" width="2" height="16" />
                                    <rect x="14" y="4" width="4" height="16" />
                                    <rect x="20" y="4" width="1" height="16" />
                                </svg>
                                {{ $t('hub.generate') }}
                            </button>
                        </div>
                    </div>

                    <div style="margin-top:20px;">
                        <div style="margin-bottom:12px;">
                            <div
                                class="np-section-title"
                                style="font-size:13px;"
                            >
                                {{ $t('hub.warehouseStock') }}
                            </div>
                        </div>
                        <div class="np-wh-wrap">
                            <table class="np-wh-tbl">
                                <thead>
                                    <tr>
                                        <th>
                                            {{ $t('hub.warehouse') }}
                                            <span class="np-req">*</span>
                                        </th>
                                        <th>
                                            {{ $t('hub.openingStock') }}
                                            <span class="np-req">*</span>
                                        </th>
                                        <th>{{ $t('hub.reorderLevel') }}</th>
                                        <th>{{ $t('hub.reorderType') }}</th>
                                        <th>{{ $t('hub.vendorWarehouse') }}</th>
                                        <th>{{ $t('hub.reorderQty') }}</th>
                                        <th>{{ $t('hub.binLocation') }}</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr
                                        v-for="(row, idx) in form.warehouses"
                                        :key="idx"
                                    >
                                        <td>
                                            <div class="np-wh-name-cell">
                                                <span
                                                    class="np-wh-name-badge"
                                                    >{{ row.name }}</span
                                                >
                                                <label class="np-radio-default">
                                                    <input
                                                        type="radio"
                                                        :value="idx"
                                                        v-model="
                                                            form.defaultWarehouse
                                                        "
                                                        name="defWh"
                                                    />
                                                    <span
                                                        class="np-radio-dot"
                                                    ></span>
                                                    <span
                                                        class="np-radio-lbl"
                                                        >{{
                                                            $t('hub.default')
                                                        }}</span
                                                    >
                                                </label>
                                            </div>
                                        </td>
                                        <td>
                                            <input
                                                v-model.number="
                                                    row.openingStock
                                                "
                                                type="number"
                                                class="np-wh-input"
                                                min="0"
                                            />
                                        </td>
                                        <td>
                                            <input
                                                v-model.number="
                                                    row.reorderLevel
                                                "
                                                type="number"
                                                class="np-wh-input"
                                                min="0"
                                            />
                                        </td>
                                        <td>
                                            <div
                                                class="np-sel-wrap"
                                                style="min-width:110px;"
                                            >
                                                <select
                                                    v-model="row.reorderType"
                                                    class="np-wh-sel"
                                                >
                                                    <option value="">{{
                                                        $t('hub.reorderType')
                                                    }}</option>
                                                    <option value="PO"
                                                        >Purchase Order</option
                                                    >
                                                    <option value="Transfer"
                                                        >Transfer</option
                                                    >
                                                </select>
                                                <svg
                                                    class="np-sel-arrow"
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke-width="2"
                                                >
                                                    <polyline
                                                        points="6 9 12 15 18 9"
                                                    />
                                                </svg>
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="np-sel-wrap"
                                                style="min-width:130px;"
                                            >
                                                <select
                                                    v-model="row.vendor"
                                                    class="np-wh-sel"
                                                >
                                                    <option value=""
                                                        >×
                                                        {{
                                                            $t(
                                                                'hub.selectVendor'
                                                            )
                                                        }}
                                                        ×</option
                                                    >
                                                    <option value="vendor1"
                                                        >Vendor 1</option
                                                    >
                                                    <option value="vendor2"
                                                        >Vendor 2</option
                                                    >
                                                </select>
                                                <svg
                                                    class="np-sel-arrow"
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke-width="2"
                                                >
                                                    <polyline
                                                        points="6 9 12 15 18 9"
                                                    />
                                                </svg>
                                            </div>
                                        </td>
                                        <td>
                                            <input
                                                v-model.number="row.reorderQty"
                                                type="number"
                                                class="np-wh-input"
                                                min="0"
                                            />
                                        </td>
                                        <td>
                                            <div
                                                class="np-sel-wrap"
                                                style="min-width:130px;"
                                            >
                                                <select
                                                    v-model="row.binLocation"
                                                    class="np-wh-sel"
                                                >
                                                    <option value="">{{
                                                        $t(
                                                            'hub.selectBinLocation'
                                                        )
                                                    }}</option>
                                                    <option value="A1"
                                                        >Bin A1</option
                                                    >
                                                    <option value="A2"
                                                        >Bin A2</option
                                                    >
                                                    <option value="B1"
                                                        >Bin B1</option
                                                    >
                                                </select>
                                                <svg
                                                    class="np-sel-arrow"
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke-width="2"
                                                >
                                                    <polyline
                                                        points="6 9 12 15 18 9"
                                                    />
                                                </svg>
                                            </div>
                                        </td>
                                        <td>
                                            <button
                                                class="vh-icon-btn"
                                                type="button"
                                                @click="removeWarehouse(idx)"
                                                :disabled="
                                                    form.warehouses.length === 1
                                                "
                                                :aria-label="$t('hub.delete')"
                                                style="color:var(--vh-red);"
                                            >
                                                <svg
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke-width="1.8"
                                                >
                                                    <path d="M3 6h18" />
                                                    <path
                                                        d="M19 6l-1 14H6L5 6"
                                                    />
                                                    <path d="M8 6V4h8v2" />
                                                </svg>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <button
                            class="np-add-wh-btn"
                            type="button"
                            @click="addWarehouse"
                        >
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke-width="2"
                            >
                                <line x1="12" y1="5" x2="12" y2="19" />
                                <line x1="5" y1="12" x2="19" y2="12" />
                            </svg>
                            {{ $t('hub.addWarehouse') }}
                        </button>
                    </div>
                </div>
            </div>

            <!-- RIGHT SIDEBAR COLUMN -->
            <div class="np-side">
                <!-- Image Gallery Card -->
                <div class="vh-card np-card">
                    <div
                        class="np-card-hd"
                        style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;"
                    >
                        <div class="np-card-t">{{ $t('hub.picture') }}</div>
                        <span style="font-size:11px;color:var(--vh-text3);"
                            >{{ images.length }}/10</span
                        >
                    </div>
                    <!-- Main preview -->
                    <div
                        class="np-img-main-preview"
                        @click="triggerUpload"
                        @dragover.prevent="dragOver = true"
                        @dragleave="dragOver = false"
                        @drop.prevent="handleDrop"
                        :class="{ 'np-img-drag-over': dragOver }"
                    >
                        <img
                            v-if="images.length"
                            :src="images[activeImg]"
                            class="np-img-main-img"
                            alt="product"
                        />
                        <div v-else class="np-img-main-empty">
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke-width="1.4"
                            >
                                <rect
                                    x="3"
                                    y="3"
                                    width="18"
                                    height="18"
                                    rx="2"
                                />
                                <circle cx="8.5" cy="8.5" r="1.5" />
                                <polyline points="21 15 16 10 5 21" />
                            </svg>
                            <span>{{ $t('hub.dropFiles') }}</span>
                        </div>
                        <div v-if="images.length" class="np-img-main-overlay">
                            <button
                                class="np-img-overlay-btn"
                                @click.stop="triggerUpload"
                                type="button"
                            >
                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke-width="2"
                                >
                                    <path
                                        d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"
                                    />
                                    <polyline points="17 8 12 3 7 8" />
                                    <line x1="12" y1="3" x2="12" y2="15" />
                                </svg>
                                {{ $t('hub.replace') }}
                            </button>
                        </div>
                    </div>
                    <!-- Thumbnails -->
                    <div v-if="images.length" class="np-img-thumbs">
                        <div
                            v-for="(img, idx) in images"
                            :key="idx"
                            class="np-img-thumb"
                            :class="{ active: idx === activeImg }"
                            @click="activeImg = idx"
                        >
                            <img :src="img" :alt="'img ' + (idx + 1)" />
                            <button
                                class="np-img-thumb-rm"
                                @click.stop="removeImage(idx)"
                                type="button"
                            >
                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke-width="2.5"
                                >
                                    <line x1="18" y1="6" x2="6" y2="18" />
                                    <line x1="6" y1="6" x2="18" y2="18" />
                                </svg>
                            </button>
                        </div>
                        <div
                            v-if="images.length < 10"
                            class="np-img-thumb np-img-thumb-add"
                            @click="triggerUpload"
                        >
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke-width="2"
                            >
                                <path d="M12 5v14" />
                                <path d="M5 12h14" />
                            </svg>
                        </div>
                    </div>
                    <!-- Upload button when empty -->
                    <button
                        v-if="!images.length"
                        class="np-img-upload-btn"
                        type="button"
                        @click="triggerUpload"
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                            <path
                                d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"
                            />
                            <polyline points="17 8 12 3 7 8" />
                            <line x1="12" y1="3" x2="12" y2="15" />
                        </svg>
                        {{ $t('hub.uploadImages') }}
                    </button>
                    <div class="np-img-hint">
                        {{
                            images.length >= 10
                                ? $t('hub.maxImagesReachedHint')
                                : 'PNG, JPG, WEBP · max 10'
                        }}
                    </div>
                    <input
                        ref="fileInput"
                        type="file"
                        accept="image/*"
                        multiple
                        style="display:none"
                        @change="handleFileChange"
                    />
                </div>

                <!-- Status Card -->
                <div class="vh-card np-card">
                    <div class="np-card-hd">
                        <div class="np-card-t">
                            {{ $t('hub.productStatus') }}
                        </div>
                    </div>
                    <div
                        class="np-status-pill"
                        :class="form.enabled ? 'np-active' : 'np-inactive'"
                    >
                        <span class="np-status-dot"></span>
                        {{
                            form.enabled ? $t('hub.active') : $t('hub.inactive')
                        }}
                    </div>
                    <div class="np-field" style="margin-top:16px;">
                        <label class="np-label">{{
                            $t('hub.publishedAt')
                        }}</label>
                        <input
                            type="datetime-local"
                            v-model="form.publishedAt"
                            class="np-control"
                        />
                    </div>
                </div>

                <!-- Pricing Summary Card -->
                <div class="vh-card np-card">
                    <div class="np-card-hd">
                        <div class="np-card-t">
                            {{ $t('hub.pricingSummary') }}
                        </div>
                    </div>
                    <div class="np-summary-row">
                        <span class="np-summary-lbl">{{
                            $t('hub.salePrice')
                        }}</span
                        ><span class="np-summary-val">
                            <template v-if="form.salePrice"
                                ><CurrencySymbol />{{
                                    Number(form.salePrice).toFixed(2)
                                }}</template
                            >
                            <template v-else>—</template>
                        </span>
                    </div>
                    <div class="np-summary-row">
                        <span class="np-summary-lbl">{{
                            $t('hub.purchasePrice')
                        }}</span
                        ><span class="np-summary-val">
                            <template v-if="form.purchasePrice"
                                ><CurrencySymbol />{{
                                    Number(form.purchasePrice).toFixed(2)
                                }}</template
                            >
                            <template v-else>—</template>
                        </span>
                    </div>
                    <div class="np-summary-row">
                        <span class="np-summary-lbl">{{
                            $t('hub.margin')
                        }}</span>
                        <span
                            class="np-summary-val"
                            :class="margin >= 0 ? 'np-pos' : 'np-neg'"
                            >{{
                                form.salePrice && form.purchasePrice
                                    ? margin.toFixed(1) + '%'
                                    : '—'
                            }}</span
                        >
                    </div>
                    <div class="np-summary-divider"></div>
                    <div class="np-summary-row">
                        <span class="np-summary-lbl">{{ $t('hub.vat') }}</span
                        ><span class="np-summary-val">{{
                            form.vatTags.length ? form.vatTags.join(', ') : '—'
                        }}</span>
                    </div>
                    <div class="np-summary-row">
                        <span class="np-summary-lbl">{{ $t('hub.sku') }}</span
                        ><span class="np-summary-val np-mono">{{
                            form.sku || '—'
                        }}</span>
                    </div>
                    <div class="np-summary-row">
                        <span class="np-summary-lbl">{{
                            $t('hub.barcode')
                        }}</span
                        ><span class="np-summary-val np-mono">{{
                            form.barcode || '—'
                        }}</span>
                    </div>
                </div>

                <!-- Inventory Summary Card -->
                <div class="vh-card np-card">
                    <div class="np-card-hd">
                        <div class="np-card-t">
                            {{ $t('hub.inventorySummary') }}
                        </div>
                    </div>
                    <div class="np-summary-row">
                        <span class="np-summary-lbl">{{
                            $t('hub.totalStock')
                        }}</span
                        ><span class="np-summary-val np-mono">{{
                            totalStock.toLocaleString()
                        }}</span>
                    </div>
                    <div class="np-summary-row">
                        <span class="np-summary-lbl">{{
                            $t('hub.trackInventory')
                        }}</span>
                        <span class="np-summary-val"
                            ><span
                                class="vh-tg"
                                :class="form.trackInventory ? 'up' : 'neu'"
                                >{{
                                    form.trackInventory
                                        ? $t('hub.yes')
                                        : $t('hub.no')
                                }}</span
                            ></span
                        >
                    </div>
                    <div class="np-summary-row">
                        <span class="np-summary-lbl">{{ $t('hub.unit') }}</span
                        ><span class="np-summary-val">{{
                            form.unit || '—'
                        }}</span>
                    </div>
                    <div class="np-summary-row">
                        <span class="np-summary-lbl">{{
                            $t('hub.warehouses')
                        }}</span
                        ><span class="np-summary-val np-mono">{{
                            form.warehouses.length
                        }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { mapGetters } from 'vuex';
import CurrencySymbol from '~/components/elements/CurrencySymbol.vue';

export default {
    name: 'VendorHubNewProduct',
    layout: 'vendor-hub',
    components: { CurrencySymbol },
    head() {
        return { title: this.$t('hub.newProduct') + ' — Vendor Hub' };
    },
    data() {
        const today = new Date().toISOString().slice(0, 10);
        const now = new Date().toISOString().slice(0, 16);
        return {
            saved: false,
            saving: false,
            saveError: null,
            validationErrors: {},
            uiLang: 'en',
            loadingCreationData: false,
            creationData: {
                categories: [],
                subcategories: [],
                warehouses: [],
                taxes: [],
                modifiers: [],
                units: [
                    'Box',
                    'Dozen',
                    'Grams',
                    'Kilograms',
                    'Liters',
                    'Meters',
                    'Pairs',
                    'Pieces',
                    'Tablets',
                    'Units'
                ]
            },
            images: [],
            imageFiles: [],
            activeImg: 0,
            dragOver: false,
            form: {
                nameEn: '',
                nameAr: '',
                enabled: true,
                mainCategory: '',
                subcategory: '',
                alternativeItems: [],
                description: '',
                shortDescription: '',
                minQty: null,
                maxQty: null,
                saleInfo: true,
                purchaseInfo: true,
                salePrice: null,
                purchasePrice: null,
                vatTags: [],
                productionDate: '',
                expiredDate: '',
                receivedDate: today,
                modifiersGroup: '',
                returnableItem: false,
                trackInventory: true,
                rawMaterial: true,
                saudiMade: false,
                addVariants: false,
                sku: '',
                unit: '',
                barcode: '',
                defaultWarehouse: 0,
                publishedAt: now,
                warehouses: []
            }
        };
    },
    mounted() {
        // Try to fetch immediately if companyId is already available
        if (this.companyId) {
            this.fetchCreationData();
        }
    },
    beforeDestroy() {
        if (this._descEditor) {
            try {
                this._descEditor.destroy();
            } catch (e) {
                // ignore
            }
            this._descEditor = null;
        }
    },
    watch: {
        // Initialize RichTextEditor once the form becomes visible
        loadingCreationData(newVal) {
            if (!newVal && process.client) {
                this.$nextTick(() => {
                    if (typeof window.RichTextEditor === 'undefined') return;
                    if (this._descEditor) return;
                    this._descEditor = new window.RichTextEditor(
                        '#np-description-rte'
                    );
                    if (this.form.description) {
                        this._descEditor.setHTMLCode(this.form.description);
                    }
                });
            }
        },
        // Watch for companyId to become available
        companyId: {
            handler(newVal) {
                if (
                    newVal &&
                    !this.loadingCreationData &&
                    this.creationData.categories.length === 0
                ) {
                    console.log(
                        '🔄 CompanyId became available, fetching creation data...'
                    );
                    this.fetchCreationData();
                }
            },
            immediate: true
        }
    },
    computed: {
        ...mapGetters('home', ['getProfile']),
        margin() {
            if (!this.form.salePrice || !this.form.purchasePrice) return 0;
            return (
                ((this.form.salePrice - this.form.purchasePrice) /
                    this.form.salePrice) *
                100
            );
        },
        totalStock() {
            return this.form.warehouses.reduce(
                (s, w) => s + (Number(w.openingStock) || 0),
                0
            );
        },
        vendorId() {
            return this.getProfile?.id || null;
        },
        companyId() {
            return this.getProfile?.company?.id || null;
        },
        /**
         * Filter subcategories based on selected main category
         */
        subcategories() {
            if (!this.form.mainCategory || !this.creationData.subcategories) {
                return [];
            }
            // Filter subcategories by marketplace_category_id
            return this.creationData.subcategories.filter(
                sub => sub.marketplace_category_id === this.form.mainCategory
            );
        }
    },
    methods: {
        /**
         * Fetch creation data from API
         */
        async fetchCreationData() {
            if (!this.companyId) {
                console.error('❌ Vendor ID not found');
                console.log('Profile:', this.getProfile);
                return;
            }

            console.log(
                '🔄 Starting fetchCreationData, companyId:',
                this.companyId
            );
            this.loadingCreationData = true;

            try {
                const response = await this.$store.dispatch(
                    'vendorProducts/fetchCreationData',
                    { vendorId: this.companyId }
                );

                console.log('📦 Full Response:', response);

                // Extract data from response
                const data = response.data?.data || response.data || {};

                console.log('📦 Creation data extracted:', data);
                console.log(
                    '  - Categories:',
                    data.marketplace_categories?.length || 0
                );
                console.log(
                    '  - Subcategories:',
                    data.marketplace_categories_sub_categories?.length || 0
                );
                console.log('  - Warehouses:', data.warehouses?.length || 0);
                console.log('  - Rates/Taxes:', data.taxes?.length || 0);
                console.log(
                    '  - Modifiers:',
                    data.modifiers?.length || data.modifier_groups?.length || 0
                );
                console.log('  - Units:', data.units?.length || 0);

                console.log('📦 Creation data:', data);

                // Populate creation data
                this.creationData = {
                    ...this.creationData,
                    categories: data.marketplace_categories || [],
                    subcategories:
                        data.marketplace_categories_sub_categories || [],
                    warehouses: data.warehouses || [],
                    taxes: data.taxes || [],
                    modifiers: data.modifiers || data.modifier_groups || []
                };

                console.log('💰 Taxes/Rates data:', this.creationData.taxes);
                console.log('💰 First tax item:', this.creationData.taxes[0]);

                // Set default warehouse if available and no warehouses exist
                if (
                    this.creationData.warehouses.length > 0 &&
                    this.form.warehouses.length === 0
                ) {
                    const defaultWh = this.creationData.warehouses[0];
                    this.form.warehouses.push({
                        name: defaultWh.name,
                        warehouseId: defaultWh.id,
                        openingStock: 0,
                        reorderLevel: 0,
                        reorderType: '',
                        vendor: '',
                        reorderQty: 0,
                        binLocation: ''
                    });
                }

                console.log('✅ Creation data loaded successfully');
                console.log('  Final creationData:', this.creationData);
            } catch (error) {
                console.error('❌ Failed to fetch creation data:', error);
                console.error(
                    '  Error details:',
                    error.response?.data || error.message
                );
            } finally {
                this.loadingCreationData = false;
            }
        },

        addAltItem(e) {
            const v = e.target.value;
            if (v && !this.form.alternativeItems.includes(v))
                this.form.alternativeItems.push(v);
            e.target.value = '';
        },
        removeAltItem(i) {
            this.form.alternativeItems.splice(i, 1);
        },
        addVat(e) {
            const v = e.target.value;
            if (v && !this.form.vatTags.includes(v)) this.form.vatTags.push(v);
            e.target.value = '';
        },
        removeVat(i) {
            this.form.vatTags.splice(i, 1);
        },
        addWarehouse() {
            const defaultWarehouse = this.creationData.warehouses[0] || {};
            this.form.warehouses.push({
                name:
                    defaultWarehouse.name ||
                    'Warehouse ' + (this.form.warehouses.length + 1),
                warehouseId: defaultWarehouse.id || 1993,
                openingStock: 0,
                reorderLevel: 0,
                reorderType: '',
                vendor: '',
                reorderQty: 0,
                binLocation: ''
            });
        },
        removeWarehouse(i) {
            if (this.form.warehouses.length > 1) {
                this.form.warehouses.splice(i, 1);
                if (this.form.defaultWarehouse >= this.form.warehouses.length)
                    this.form.defaultWarehouse = 0;
            }
        },
        generateBarcode() {
            this.form.barcode = Math.floor(
                100000000000 + Math.random() * 900000000000
            ).toString();
            if (!this.form.sku) this.form.sku = this.form.barcode;
        },
        triggerUpload() {
            if (this.images.length >= 10) {
                this.$vToastify.error(this.$t('hub.maxImagesReached'));
                return;
            }
            if (this.$refs.fileInput) this.$refs.fileInput.click();
        },
        handleDrop(e) {
            this.dragOver = false;
            if (this.images.length >= 10) {
                this.$vToastify.error(this.$t('hub.maxImagesReached'));
                return;
            }
            const files = Array.from(
                (e.dataTransfer && e.dataTransfer.files) || []
            ).filter(f => f.type.startsWith('image/'));
            files.forEach(f => this.previewFile(f));
        },
        handleFileChange(e) {
            const files = Array.from(e.target.files || []).filter(f =>
                f.type.startsWith('image/')
            );
            files.forEach(f => this.previewFile(f));
            e.target.value = '';
        },
        previewFile(file) {
            if (this.images.length >= 10) return;
            const r = new FileReader();
            r.onload = ev => {
                this.images.push(ev.target.result);
                this.imageFiles.push(file);
                this.activeImg = this.images.length - 1;
            };
            r.readAsDataURL(file);
        },
        removeImage(idx) {
            this.images.splice(idx, 1);
            this.imageFiles.splice(idx, 1);
            if (this.activeImg >= this.images.length) {
                this.activeImg = Math.max(0, this.images.length - 1);
            }
        },

        /**
         * Clear validation error for a specific field
         */
        clearFieldError(field) {
            if (this.validationErrors[field]) {
                this.$delete(this.validationErrors, field);
            }
        },

        /**
         * Validate form before submitting
         */
        validateForm() {
            this.validationErrors = {};
            let isValid = true;

            // Name validation
            if (!this.form.nameEn || !this.form.nameEn.trim()) {
                this.validationErrors.name = this.$t('hub.fieldRequired');
                isValid = false;
            }

            // SKU validation
            if (!this.form.sku || !this.form.sku.trim()) {
                this.validationErrors.sku = this.$t('hub.fieldRequired');
                isValid = false;
            }

            // Unit validation
            if (!this.form.unit) {
                this.validationErrors.unit = this.$t('hub.fieldRequired');
                isValid = false;
            }

            // Main Category validation
            if (!this.form.mainCategory) {
                this.validationErrors.mainCategory = this.$t(
                    'hub.fieldRequired'
                );
                isValid = false;
            }

            // Sale Price validation
            if (
                this.form.saleInfo &&
                (!this.form.salePrice || this.form.salePrice <= 0)
            ) {
                this.validationErrors.salePrice = this.$t('hub.fieldRequired');
                isValid = false;
            }

            // Purchase Price validation
            if (
                this.form.purchaseInfo &&
                (!this.form.purchasePrice || this.form.purchasePrice <= 0)
            ) {
                this.validationErrors.purchasePrice = this.$t(
                    'hub.fieldRequired'
                );
                isValid = false;
            }

            if (!isValid) {
                // Show error toast
                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    errorDuration: 3000
                });
                this.$vToastify.error(
                    this.$t('hub.pleaseFixErrors') ||
                        'Please fix the errors in the form'
                );

                // Scroll to first error
                this.$nextTick(() => {
                    const firstError = document.querySelector('.has-error');
                    if (firstError) {
                        firstError.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                        firstError.focus();
                    }
                });
            }

            return isValid;
        },

        /**
         * Transform form data to API format
         */
        transformFormToApiData() {
            // Sync description from RichTextEditor before building payload
            if (process.client && this._descEditor) {
                this.form.description = this._descEditor.getHTMLCode();
            }

            // Map warehouses to items array
            const items = this.form.warehouses.map((wh, index) => ({
                default_warehouse: index === this.form.defaultWarehouse ? 1 : 0,
                warehouse_id: wh.warehouseId || 1993,
                opening_stock: Number(wh.openingStock) || 0,
                reorder_level: Number(wh.reorderLevel) || 0,
                reorder_quantity: Number(wh.reorderQty) || 0,
                bin_location_id: wh.binLocation || '',
                name: 0,
                variant_value_id: 0,
                sku: 0,
                barcode: 0,
                sale_price: 0,
                purchase_price: 0,
                reorder_type: wh.reorderType || '',
                vendor_id: wh.vendor || '',
                reorder_warehouse_id: ''
            }));

            // Build multipart/form-data payload
            const fd = new FormData();

            fd.append('name[en-GB]', this.form.nameEn || '');
            fd.append(
                'name[ar-SA]',
                this.form.nameAr || this.form.nameEn || ''
            );
            fd.append('unit', this.form.unit || '');
            fd.append('parent_category_id', this.form.mainCategory || '');
            fd.append(
                'marketplace_category_id',
                this.form.subcategory || this.form.mainCategory || ''
            );
            fd.append('enabled', this.form.enabled ? 1 : 0);
            fd.append(
                'minimum_quantity',
                this.form.minQty != null ? this.form.minQty : ''
            );
            fd.append(
                'maximum_quantity',
                this.form.maxQty != null ? this.form.maxQty : ''
            );
            fd.append('sale_information', this.form.saleInfo ? 1 : 0);
            fd.append('purchase_information', this.form.purchaseInfo ? 1 : 0);
            fd.append('sale_price', Number(this.form.salePrice) || 0);
            fd.append('purchase_price', Number(this.form.purchasePrice) || 0);
            fd.append('batch_number', '');
            fd.append('returnable', this.form.returnableItem ? 1 : 0);
            fd.append('track_inventory', this.form.trackInventory ? 1 : 0);
            fd.append('is_raw_material', this.form.rawMaterial ? 1 : 0);
            fd.append('is_made_in_saudi', this.form.saudiMade ? 1 : 0);
            fd.append('add_variants', this.form.addVariants ? 1 : 0);
            fd.append('sku', this.form.sku || '');
            fd.append('barcode', this.form.barcode || '');
            fd.append('description', this.form.description || '');
            fd.append('short_description', this.form.shortDescription || '');

            // Warehouse items
            items.forEach((item, i) => {
                Object.keys(item).forEach(key => {
                    fd.append(
                        `items[${i}][${key}]`,
                        item[key] !== null && item[key] !== undefined
                            ? item[key]
                            : ''
                    );
                });
            });

            // Images — only send newly-uploaded File objects
            this.imageFiles.forEach((file, i) => {
                if (file instanceof File) {
                    fd.append(`images[${i}]`, file);
                }
            });

            return fd;
        },

        /**
         * Handle save button click - create product via API
         */
        async handleSave() {
            // Validate form
            if (!this.validateForm()) {
                return;
            }

            // Check vendor ID
            if (!this.companyId) {
                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    errorDuration: 3000
                });
                this.$vToastify.error(
                    this.$t('hub.vendorIdNotFound') ||
                        'Vendor ID not found. Please refresh the page.'
                );
                return;
            }

            this.saving = true;
            this.saveError = null;

            try {
                console.log('💾 Saving product...');

                // Transform form data to API format
                const productData = this.transformFormToApiData();

                console.log('📤 Product data:', productData);

                // Call API to create product
                const response = await this.$store.dispatch(
                    'vendorProducts/createProduct',
                    {
                        vendorId: this.companyId,
                        productData
                    }
                );

                console.log('✅ Product created successfully:', response);

                // Show success toast
                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    successDuration: 2000
                });
                this.$vToastify.success(
                    this.$t('hub.productCreatedSuccess') ||
                        'Product created successfully!'
                );

                // Show success banner
                this.saved = true;
                setTimeout(() => {
                    this.saved = false;
                }, 2500);

                // Redirect to products list after short delay
                setTimeout(() => {
                    this.$router.push(this.localePath('/vendor-hub/products'));
                }, 1500);
            } catch (error) {
                console.error('❌ Failed to create product:', error);
                console.error('❌ Response data:', error.response?.data);

                const responseData = error.response?.data;
                const apiMessage =
                    responseData?.message ||
                    error.message ||
                    'Failed to create product';

                this.saveError = apiMessage;

                // Map API field names → form field names
                const fieldMap = {
                    'name.en-GB': 'name',
                    'name.ar-SA': 'name',
                    name: 'name',
                    sku: 'sku',
                    unit: 'unit',
                    sale_price: 'salePrice',
                    purchase_price: 'purchasePrice',
                    parent_category_id: 'mainCategory',
                    marketplace_category_id: 'mainCategory',
                    enabled: 'enabled',
                    barcode: 'barcode',
                    minimum_quantity: 'minQty',
                    maximum_quantity: 'maxQty',
                    batch_number: 'batchNumber'
                };

                // Flatten nested errors
                // API response: { data: { errors: { item: { sku: ["msg"] } } } }
                // or:           { errors: { sku: ["msg"] } }
                const rawErrors =
                    responseData?.data?.errors || responseData?.errors || {};
                const flatErrors = {};
                Object.keys(rawErrors).forEach(key => {
                    const val = rawErrors[key];
                    if (Array.isArray(val)) {
                        flatErrors[key] = val;
                    } else if (val && typeof val === 'object') {
                        // Nested group (e.g. "item": { "sku": [...] })
                        Object.keys(val).forEach(nestedKey => {
                            flatErrors[nestedKey] = val[nestedKey];
                        });
                    }
                });

                // Apply API validation errors to form fields
                const fieldKeys = Object.keys(flatErrors);
                const errorMessages = [];
                if (fieldKeys.length > 0) {
                    fieldKeys.forEach(apiField => {
                        const messages = flatErrors[apiField];
                        const firstMsg = Array.isArray(messages)
                            ? messages[0]
                            : messages;
                        errorMessages.push(firstMsg);
                        const formField = fieldMap[apiField];
                        if (formField) {
                            this.$set(
                                this.validationErrors,
                                formField,
                                firstMsg
                            );
                        }
                    });

                    // Scroll to first error field
                    this.$nextTick(() => {
                        const firstError = this.$el.querySelector('.has-error');
                        if (firstError) {
                            firstError.scrollIntoView({
                                behavior: 'smooth',
                                block: 'center'
                            });
                            firstError.focus();
                        }
                    });
                }

                // Build toast message: main message + up to 3 field errors
                const errorLines = errorMessages.slice(0, 3).map(m => `• ${m}`);
                const toastMsg = errorLines.length
                    ? `${apiMessage}\n${errorLines.join('\n')}`
                    : apiMessage;

                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    errorDuration: 5000
                });
                this.$vToastify.error(toastMsg);
            } finally {
                this.saving = false;
            }
        }
    }
};
</script>

<style>
/* ── Image Gallery (np-img- prefix) ─────────────────────────────────── */
.np-img-main-preview {
    width: 100%;
    aspect-ratio: 1 / 1;
    border-radius: 12px;
    border: 2px dashed var(--vh-border);
    background: var(--vh-bg);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    overflow: hidden;
    position: relative;
    transition: border-color 0.2s, background 0.2s;
    margin-bottom: 10px;
}
.np-img-main-preview:hover,
.np-img-drag-over {
    border-color: rgba(41, 38, 95, 0.4);
    background: var(--vh-blue-light);
}
.np-img-main-img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    padding: 8px;
    box-sizing: border-box;
}
.np-img-main-empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 9px;
    color: var(--vh-text3);
    padding: 16px;
    text-align: center;
}
.np-img-main-empty svg {
    width: 36px;
    height: 36px;
    stroke: var(--vh-text3);
}
.np-img-main-empty span {
    font-size: 12px;
    line-height: 1.5;
}
.np-img-main-overlay {
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.35);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.2s;
}
.np-img-main-preview:hover .np-img-main-overlay {
    opacity: 1;
}
.np-img-overlay-btn {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 8px 14px;
    border-radius: 8px;
    border: none;
    background: #fff;
    font-size: 12px;
    font-weight: 700;
    color: var(--vh-blue);
    cursor: pointer;
    font-family: inherit;
}
.np-img-overlay-btn svg {
    width: 13px;
    height: 13px;
    stroke: var(--vh-blue);
}
.np-img-thumbs {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-bottom: 10px;
}
.np-img-thumb {
    width: 48px;
    height: 48px;
    border-radius: 8px;
    border: 2px solid var(--vh-border);
    overflow: hidden;
    cursor: pointer;
    position: relative;
    flex-shrink: 0;
    transition: border-color 0.15s, transform 0.15s;
    background: var(--vh-bg);
    display: flex;
    align-items: center;
    justify-content: center;
}
.np-img-thumb:hover {
    border-color: rgba(41, 38, 95, 0.5);
    transform: scale(1.04);
}
.np-img-thumb.active {
    border-color: var(--vh-blue);
    box-shadow: 0 0 0 2px rgba(41, 38, 95, 0.2);
}
.np-img-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.np-img-thumb-rm {
    position: absolute;
    top: 2px;
    inset-inline-end: 2px;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    border: none;
    background: #cf1020;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.15s;
}
.np-img-thumb:hover .np-img-thumb-rm {
    opacity: 1;
}
.np-img-thumb-rm svg {
    width: 8px;
    height: 8px;
    stroke: #fff;
}
.np-img-thumb-add {
    border: 2px dashed var(--vh-border);
    color: var(--vh-text3);
}
.np-img-thumb-add:hover {
    border-color: rgba(41, 38, 95, 0.4);
    color: var(--vh-blue);
}
.np-img-thumb-add svg {
    width: 18px;
    height: 18px;
    stroke: currentColor;
}
.np-img-upload-btn {
    width: 100%;
    height: 36px;
    border-radius: 9px;
    border: 2px dashed var(--vh-border);
    background: transparent;
    font-size: 12.5px;
    font-weight: 700;
    color: var(--vh-blue);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    transition: all 0.15s;
    font-family: inherit;
    margin-bottom: 8px;
}
.np-img-upload-btn:hover {
    border-color: var(--vh-blue);
    background: var(--vh-blue-light);
}
.np-img-upload-btn svg {
    width: 13px;
    height: 13px;
    stroke: var(--vh-blue);
}
.np-img-hint {
    font-size: 11px;
    color: var(--vh-text3);
    text-align: center;
}

/* ── New Product page (np- prefix) ──────────────────────────────────── */

/* Loader */
.np-loader {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 16px;
    padding: 80px 20px;
    color: var(--vh-text3);
    font-size: 14px;
    font-weight: 500;
}
.np-loader-spinner {
    width: 36px;
    height: 36px;
    border: 3px solid var(--vh-border);
    border-top-color: var(--vh-blue);
    border-radius: 50%;
    animation: npSpin 0.7s linear infinite;
}
@keyframes npSpin {
    to {
        transform: rotate(360deg);
    }
}

.np-layout {
    display: grid;
    grid-template-columns: 1fr 280px;
    gap: 16px;
    align-items: start;
}
.np-main {
    display: flex;
    flex-direction: column;
    gap: 16px;
}
.np-side {
    display: flex;
    flex-direction: column;
    gap: 16px;
    position: sticky;
    top: calc(var(--vh-header-h, 85px) + 12px);
    align-self: start;
}
.np-card {
    padding: 22px;
}

/* Section header */
.np-section-hd {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 20px;
    padding-bottom: 16px;
    border-bottom: 1px solid var(--vh-border);
}
.np-section-icon {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.np-section-icon svg {
    width: 16px;
    height: 16px;
    stroke-width: 1.8;
}
.np-icon-b {
    background: var(--vh-blue-light);
}
.np-icon-b svg {
    stroke: var(--vh-blue);
}
.np-icon-m {
    background: var(--vh-green-bg);
}
.np-icon-m svg {
    stroke: var(--vh-teal-blue);
}
.np-icon-t {
    background: #e8f7f8;
}
.np-icon-t svg {
    stroke: var(--vh-teal);
}
.np-icon-s {
    background: #e5f3f8;
}
.np-icon-s svg {
    stroke: var(--vh-teal-blue);
}
.np-section-title {
    font-size: 14px;
    font-weight: 700;
    color: var(--vh-text1);
    text-align: start;
}
.np-section-sub {
    font-size: 11.5px;
    color: var(--vh-text3);
    margin-top: 2px;
    text-align: start;
}

/* 2-col row */
.np-row2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
}

/* Fields */
.np-field {
    margin-bottom: 16px;
}
.np-field:last-child {
    margin-bottom: 0;
}
.np-label {
    display: block;
    font-size: 12px;
    font-weight: 600;
    color: var(--vh-text2);
    margin-bottom: 6px;
    text-align: start;
}
.np-req {
    color: var(--vh-red);
    margin-inline-start: 2px;
}
.np-control {
    width: 100%;
    height: 40px;
    border: 1px solid var(--vh-border);
    border-radius: 10px;
    background: #fff;
    padding: 0 12px;
    font-size: 13px;
    color: var(--vh-text1);
    font-family: inherit;
    outline: none;
    transition: border-color 0.18s, box-shadow 0.18s;
    appearance: none;
    -webkit-appearance: none;
}
.np-control:focus {
    border-color: rgba(41, 38, 95, 0.45);
    box-shadow: 0 0 0 3px rgba(41, 38, 95, 0.08);
}
.np-textarea {
    height: 90px;
    padding: 10px 12px;
    resize: vertical;
    line-height: 1.5;
}

/* Upload */
.np-upload-zone {
    border: 2px dashed var(--vh-border);
    border-radius: 12px;
    height: 90px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    background: var(--vh-bg);
    transition: border-color 0.2s;
    overflow: hidden;
}
.np-upload-zone:hover {
    border-color: rgba(41, 38, 95, 0.4);
}
.np-upload-inner {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 6px;
    color: var(--vh-text3);
}
.np-upload-inner svg {
    width: 20px;
    height: 20px;
    stroke: var(--vh-text3);
}
.np-upload-inner span {
    font-size: 12px;
}
.np-upload-preview {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Lang toggle */
.np-lang-bar {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 16px;
    background: var(--vh-bg);
    border-radius: 10px;
    padding: 6px 8px;
    width: fit-content;
}
.np-lang-hint {
    font-size: 11.5px;
    color: var(--vh-text3);
    margin-top: 5px;
    padding: 5px 10px;
    background: var(--vh-bg);
    border-radius: 6px;
    border-inline-start: 2px solid var(--vh-border);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 100%;
}
.np-lang-seg {
    height: 28px;
    padding: 0 12px;
    border-radius: 7px;
    border: none;
    background: transparent;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    color: var(--vh-text3);
    transition: all 0.15s;
    font-family: inherit;
}
.np-lang-seg.act {
    background: #fff;
    color: var(--vh-blue);
    box-shadow: 0 1px 4px rgba(41, 38, 95, 0.12);
}

/* Yes/No toggle */
.np-toggle-group {
    display: flex;
    border-radius: 10px;
    overflow: hidden;
    border: 1px solid var(--vh-border);
    width: fit-content;
}
.np-toggle-btn {
    padding: 7px 18px;
    border: none;
    background: #fff;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    color: var(--vh-text3);
    transition: all 0.15s;
    font-family: inherit;
}
.np-toggle-btn.act {
    background: linear-gradient(135deg, var(--vh-blue), var(--vh-blue-mid));
    color: #fff;
}

/* Select wrapper */
.np-sel-wrap {
    position: relative;
    display: flex;
    align-items: center;
}
.np-sel-wrap select {
    appearance: none;
    -webkit-appearance: none;
    width: 100%;
    padding-inline-end: 28px;
}
.np-sel-arrow {
    position: absolute;
    inset-inline-end: 10px;
    width: 13px;
    height: 13px;
    stroke: var(--vh-text3);
    pointer-events: none;
}

/* Multi-tag */
.np-multi-wrap {
    border: 1px solid var(--vh-border);
    border-radius: 12px;
    background: #fff;
    padding: 6px 10px;
    min-height: 42px;
}
.np-multi-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    align-items: center;
}
.np-mtag {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: var(--vh-blue-light);
    color: var(--vh-blue);
    border-radius: 20px;
    padding: 4px 10px;
    font-size: 12px;
    font-weight: 600;
}
.np-mtag-blue {
    background: linear-gradient(135deg, var(--vh-blue), var(--vh-blue-mid));
    color: #fff;
}
.np-mtag-rm {
    background: none;
    border: none;
    cursor: pointer;
    font-size: 14px;
    line-height: 1;
    padding: 0;
    color: inherit;
    opacity: 0.7;
}
.np-mtag-rm:hover {
    opacity: 1;
}
.np-multi-sel {
    border: none;
    outline: none;
    background: transparent;
    font-size: 12.5px;
    color: var(--vh-text2);
    font-family: inherit;
    cursor: pointer;
    width: 100%;
    padding: 2px 0;
}

/* Currency prefix input */
.np-input-pre {
    display: flex;
    align-items: stretch;
}
.np-pre-badge {
    display: flex;
    align-items: center;
    padding: 0 12px;
    background: var(--vh-bg);
    border: 1px solid var(--vh-border);
    border-inline-end: none;
    border-radius: 10px 0 0 10px;
    font-size: 12px;
    font-weight: 700;
    color: var(--vh-text2);
    white-space: nowrap;
}
.np-pre-input {
    border-radius: 0 10px 10px 0 !important;
    border-inline-start: none !important;
}

/* Checkboxes */
.np-check-row {
    display: flex;
    gap: 24px;
    flex-wrap: wrap;
}
.np-check-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
}
.np-check {
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    user-select: none;
}
.np-check input {
    display: none;
}
.np-check-box {
    width: 18px;
    height: 18px;
    border-radius: 5px;
    border: 2px solid var(--vh-border);
    background: #fff;
    flex-shrink: 0;
    transition: all 0.15s;
    display: flex;
    align-items: center;
    justify-content: center;
}
.np-check input:checked ~ .np-check-box {
    background: linear-gradient(135deg, var(--vh-blue), var(--vh-blue-mid));
    border-color: var(--vh-blue);
}
.np-check input:checked ~ .np-check-box::after {
    content: '✓';
    font-size: 11px;
    color: #fff;
    font-weight: 700;
}
.np-check-label {
    font-size: 13px;
    color: var(--vh-text1);
}

/* Warehouse table */
.np-wh-wrap {
    overflow-x: auto;
    margin-bottom: 12px;
}
.np-wh-tbl {
    width: 100%;
    border-collapse: collapse;
}
.np-wh-tbl th {
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--vh-text3);
    padding: 0 8px 10px;
    text-align: start;
    border-bottom: 2px solid var(--vh-border);
    white-space: nowrap;
}
.np-wh-tbl td {
    padding: 8px;
    border-bottom: 1px solid var(--vh-bg);
    vertical-align: middle;
    text-align: start;
}
.np-wh-tbl td:not(:first-child) {
    text-align: end;
}
.np-wh-tbl tr:last-child td {
    border: none;
}
.np-wh-input {
    width: 70px;
    height: 34px;
    border: 1px solid var(--vh-border);
    border-radius: 8px;
    padding: 0 8px;
    font-size: 13px;
    font-family: 'DM Mono', 'Courier New', monospace;
    outline: none;
    text-align: center;
}
.np-wh-input:focus {
    border-color: rgba(41, 38, 95, 0.45);
    box-shadow: 0 0 0 3px rgba(41, 38, 95, 0.1);
}
.np-wh-sel {
    width: 100%;
    height: 34px;
    border: 1px solid var(--vh-border);
    border-radius: 8px;
    padding: 0 28px 0 8px;
    font-size: 12px;
    background: #fff;
    appearance: none;
    -webkit-appearance: none;
    outline: none;
    font-family: inherit;
}
.np-wh-sel:focus {
    border-color: rgba(41, 38, 95, 0.45);
}
.np-wh-name-cell {
    display: flex;
    flex-direction: column;
    gap: 4px;
    min-width: 110px;
}
.np-wh-name-badge {
    font-size: 12px;
    font-weight: 600;
    color: var(--vh-text1);
    white-space: nowrap;
}
.np-radio-default {
    display: flex;
    align-items: center;
    gap: 4px;
    cursor: pointer;
}
.np-radio-default input {
    display: none;
}
.np-radio-dot {
    width: 14px;
    height: 14px;
    border-radius: 50%;
    border: 2px solid var(--vh-border);
    background: #fff;
    flex-shrink: 0;
    transition: all 0.15s;
    display: flex;
    align-items: center;
    justify-content: center;
}
.np-radio-default input:checked ~ .np-radio-dot {
    border-color: var(--vh-blue);
    background: var(--vh-blue);
}
.np-radio-default input:checked ~ .np-radio-dot::after {
    content: '';
    width: 5px;
    height: 5px;
    border-radius: 50%;
    background: #fff;
}
.np-radio-lbl {
    font-size: 11px;
    color: var(--vh-text3);
}
.np-add-wh-btn {
    display: flex;
    align-items: center;
    gap: 6px;
    width: 100%;
    height: 36px;
    justify-content: center;
    border: 2px dashed var(--vh-border);
    border-radius: 10px;
    background: transparent;
    font-size: 13px;
    font-weight: 600;
    color: var(--vh-blue);
    cursor: pointer;
    transition: all 0.18s;
    font-family: inherit;
}
.np-add-wh-btn:hover {
    border-color: var(--vh-blue);
    background: var(--vh-blue-light);
}
.np-add-wh-btn svg {
    width: 14px;
    height: 14px;
    stroke: var(--vh-blue);
}

/* Right sidebar */
.np-card-hd {
    margin-bottom: 14px;
}
.np-card-t {
    font-size: 14px;
    font-weight: 700;
    color: var(--vh-text1);
    text-align: start;
}
.np-status-pill {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 14px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 700;
}
.np-status-pill.np-active {
    background: var(--vh-green-bg);
    color: var(--vh-teal-blue);
}
.np-status-pill.np-active .np-status-dot {
    background: var(--vh-teal-blue);
}
.np-status-pill.np-inactive {
    background: var(--vh-bg);
    color: var(--vh-text2);
}
.np-status-pill.np-inactive .np-status-dot {
    background: var(--vh-text3);
}
.np-status-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    flex-shrink: 0;
}
.np-summary-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 7px 0;
    border-bottom: 1px solid var(--vh-bg);
    gap: 8px;
}
.np-summary-row:last-child {
    border: none;
}
.np-summary-lbl {
    font-size: 12px;
    color: var(--vh-text3);
}
.np-summary-val {
    font-size: 13px;
    font-weight: 600;
    color: var(--vh-text1);
    text-align: end;
}
.np-mono {
    font-family: 'DM Mono', 'Courier New', monospace;
    font-weight: 500;
}
.np-pos {
    color: var(--vh-teal-blue);
}
.np-neg {
    color: var(--vh-red);
}
.np-summary-divider {
    height: 1px;
    background: var(--vh-border);
    margin: 8px 0;
}

/* Save toast */
.np-save-banner {
    position: fixed;
    bottom: 24px;
    inset-inline-end: 24px;
    z-index: 500;
    display: flex;
    align-items: center;
    gap: 8px;
    background: linear-gradient(135deg, var(--vh-blue), var(--vh-blue-mid));
    color: #fff;
    padding: 12px 20px;
    border-radius: 12px;
    font-size: 13px;
    font-weight: 600;
    box-shadow: 0 8px 24px rgba(41, 38, 95, 0.3);
}
.np-save-banner svg {
    width: 16px;
    height: 16px;
    stroke: #fff;
}
.np-fade-enter-active,
.np-fade-leave-active {
    transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
}
.np-fade-enter,
.np-fade-leave-to {
    opacity: 0;
    transform: translateY(10px);
}

/* Validation styles */
.field-error {
    display: block;
    color: #e53e3e;
    font-size: 11px;
    margin-top: 4px;
    font-weight: 500;
    animation: np-shake 0.3s ease-in-out;
}

.has-error {
    border-color: #e53e3e !important;
}

.has-error:focus {
    border-color: #e53e3e !important;
    box-shadow: 0 0 0 3px rgba(229, 62, 62, 0.15) !important;
}

@keyframes np-shake {
    0%,
    100% {
        transform: translateX(0);
    }
    25% {
        transform: translateX(-4px);
    }
    75% {
        transform: translateX(4px);
    }
}

/* Responsive */
@media (max-width: 1200px) {
    .np-layout {
        grid-template-columns: 1fr;
    }
    .np-side {
        position: relative;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        top: auto;
    }
}
@media (max-width: 900px) {
    .np-side {
        grid-template-columns: 1fr 1fr;
    }
    .np-check-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
@media (max-width: 700px) {
    .np-row2 {
        grid-template-columns: 1fr;
    }
    .np-side {
        grid-template-columns: 1fr;
    }
    .np-check-grid {
        grid-template-columns: 1fr 1fr;
    }
}

/* ── old page-specific overrides (kept for compat) ── */
.vh-ph-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}
.vh-mono {
    font-family: 'DM Mono', 'Courier New', monospace;
    font-weight: 700;
}
.vh-empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
    padding: 48px 0;
    color: var(--vh-text3);
}
.vh-empty-icon {
    font-size: 32px;
    line-height: 1;
}
.vh-empty p {
    font-size: 14px;
    color: var(--vh-text3);
}

/* ── RTL overrides (np- prefix) ─────────────────────────────────────
   text-align: start on individual rules relies on direction inheritance
   which Bootstrap can break. These [dir='rtl'] physical overrides are
   guaranteed regardless of direction cascade.
   ─────────────────────────────────────────────────────────────────── */
[dir='rtl'] .np-label,
[dir='rtl'] .np-section-title,
[dir='rtl'] .np-section-sub,
[dir='rtl'] .np-card-t,
[dir='rtl'] .np-check-label,
[dir='rtl'] .np-wh-name-badge,
[dir='rtl'] .np-radio-lbl {
    text-align: right;
}

[dir='rtl'] .np-wh-tbl th,
[dir='rtl'] .np-wh-tbl td {
    text-align: right;
    letter-spacing: 0;
}
</style>
