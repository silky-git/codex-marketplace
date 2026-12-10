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
                    <div class="vh-ph-title">{{ $t('hub.editProduct') }}</div>
                    <div class="vh-ph-sub">{{ $t('hub.editProductSub') }}</div>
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
                            ? $t('hub.updating') || 'Updating...'
                            : $t('hub.updateProduct')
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
        <div v-if="loadingProduct" class="np-loader">
            <div class="np-loader-spinner"></div>
            <span>{{ $t('hub.loadingProduct') || 'Loading product…' }}</span>
        </div>

        <!-- Load error state -->
        <div v-else-if="loadError" class="np-loader">
            <span style="font-size:28px;">⚠️</span>
            <span>{{ loadError }}</span>
            <button class="vh-btn ghost" @click="fetchProduct">
                {{ $t('hub.retryLoad') }}
            </button>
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
    name: 'VendorHubEditProduct',
    layout: 'vendor-hub',
    components: { CurrencySymbol },
    head() {
        return {
            title:
                (this.form.nameEn ||
                    this.form.nameAr ||
                    this.$t('hub.editProduct')) + ' — Vendor Hub'
        };
    },
    data() {
        const today = new Date().toISOString().slice(0, 10);
        const now = new Date().toISOString().slice(0, 16);
        return {
            saved: false,
            saving: false,
            saveError: null,
            loadingProduct: true,
            loadError: null,
            validationErrors: {},
            uiLang: 'en',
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
            originalServerImages: [],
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
    computed: {
        ...mapGetters('home', ['getProfile']),
        itemId() {
            return this.$route.params.id;
        },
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
        subcategories() {
            if (!this.form.mainCategory || !this.creationData.subcategories) {
                return [];
            }
            return this.creationData.subcategories.filter(
                sub => sub.marketplace_category_id === this.form.mainCategory
            );
        }
    },
    beforeDestroy() {
        if (this._descEditor) {
            try {
                this._descEditor.destroy();
            } catch (e) {}
            this._descEditor = null;
        }
    },
    watch: {
        // Initialize RichTextEditor once the form finishes loading
        loadingProduct(newVal) {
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
        companyId: {
            handler(newVal) {
                if (newVal && this.loadingProduct) {
                    this.loadProductData();
                }
            },
            immediate: true
        }
    },
    methods: {
        /**
         * Load both creation data and product data in parallel
         */
        async loadProductData() {
            if (!this.companyId || !this.itemId) return;

            this.loadingProduct = true;
            this.loadError = null;

            try {
                // Fetch creation data and product data in parallel
                const [creationRes, productRes] = await Promise.all([
                    this.$store.dispatch('vendorProducts/fetchCreationData', {
                        vendorId: this.companyId
                    }),
                    this.$store.dispatch('vendorProducts/fetchProduct', {
                        vendorId: this.companyId,
                        itemId: this.itemId
                    })
                ]);

                // Populate creation data (dropdowns)
                const creationRaw =
                    creationRes.data?.data || creationRes.data || {};
                this.creationData = {
                    ...this.creationData,
                    categories: creationRaw.marketplace_categories || [],
                    subcategories:
                        creationRaw.marketplace_categories_sub_categories || [],
                    warehouses: creationRaw.warehouses || [],
                    taxes: creationRaw.taxes || [],
                    modifiers:
                        creationRaw.modifiers ||
                        creationRaw.modifier_groups ||
                        []
                };

                // Populate form from product data
                const product =
                    productRes.data?.data?.data || productRes.data?.data || {};
                this.populateForm(product);
            } catch (error) {
                console.error('❌ Failed to load product:', error);
                this.loadError =
                    error.response?.data?.message ||
                    error.message ||
                    'Failed to load product';
            } finally {
                this.loadingProduct = false;
            }
        },

        /**
         * Map API product data to local form fields
         */
        populateForm(product) {
            if (!product || !product.id) return;

            this.form.nameEn =
                typeof product.name === 'object'
                    ? product.name['en-GB'] || ''
                    : product.name || '';
            this.form.nameAr =
                typeof product.name === 'object'
                    ? product.name['ar-SA'] || ''
                    : '';
            const serverImages =
                Array.isArray(product.images) && product.images.length
                    ? product.images
                    : product.img
                    ? [product.img]
                    : [];
            if (serverImages.length) {
                this.images = serverImages;
                this.imageFiles = serverImages.map(() => null); // server URLs — not re-uploaded
                this.activeImg = 0;
            }
            this.originalServerImages = [...serverImages];
            this.form.enabled = Boolean(product.enabled);
            this.form.mainCategory =
                product.parent_category_id ||
                product.marketplace_category_id ||
                '';
            this.form.subcategory = product.marketplace_category_id || '';
            this.form.description = product.description || '';
            this.form.shortDescription = product.short_description || '';
            this.form.minQty = product.minimum_quantity || null;
            this.form.maxQty = product.maximum_quantity || null;
            this.form.saleInfo =
                product.sale_information !== undefined
                    ? Boolean(product.sale_information)
                    : true;
            this.form.purchaseInfo =
                product.purchase_information !== undefined
                    ? Boolean(product.purchase_information)
                    : true;
            this.form.salePrice = product.sale_price || null;
            this.form.purchasePrice = product.purchase_price || null;
            this.form.returnableItem = Boolean(product.returnable);
            this.form.trackInventory = Boolean(product.track_inventory);
            this.form.rawMaterial = Boolean(product.is_raw_material);
            this.form.saudiMade = Boolean(product.is_made_in_saudi);
            this.form.addVariants = Boolean(product.add_variants);
            this.form.sku = product.sku || '';
            this.form.unit = product.unit || '';
            this.form.barcode = product.barcode || '';

            // Map warehouse items
            const items = product.items || product.inventory || [];
            if (Array.isArray(items) && items.length > 0) {
                this.form.warehouses = items.map((item, idx) => ({
                    name:
                        item.warehouse_name ||
                        item.warehouse?.name ||
                        'Warehouse ' + (idx + 1),
                    warehouseId: item.warehouse_id || item.id,
                    openingStock: item.opening_stock || 0,
                    reorderLevel: item.reorder_level || 0,
                    reorderType: item.reorder_type || '',
                    vendor: item.vendor_id || '',
                    reorderQty: item.reorder_quantity || 0,
                    binLocation: item.bin_location_id || ''
                }));
                // Find default warehouse
                const defIdx = items.findIndex(i => i.default_warehouse);
                this.form.defaultWarehouse = defIdx >= 0 ? defIdx : 0;
            } else if (this.creationData.warehouses.length > 0) {
                const defaultWh = this.creationData.warehouses[0];
                this.form.warehouses = [
                    {
                        name: defaultWh.name,
                        warehouseId: defaultWh.id,
                        openingStock: 0,
                        reorderLevel: 0,
                        reorderType: '',
                        vendor: '',
                        reorderQty: 0,
                        binLocation: ''
                    }
                ];
            }
        },

        /**
         * Fetch product data (retry handler)
         */
        async fetchProduct() {
            await this.loadProductData();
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

        clearFieldError(field) {
            if (this.validationErrors[field]) {
                this.$delete(this.validationErrors, field);
            }
        },

        validateForm() {
            this.validationErrors = {};
            let isValid = true;

            if (!this.form.nameEn || !this.form.nameEn.trim()) {
                this.validationErrors.name = this.$t('hub.fieldRequired');
                isValid = false;
            }
            if (!this.form.sku || !this.form.sku.trim()) {
                this.validationErrors.sku = this.$t('hub.fieldRequired');
                isValid = false;
            }
            if (!this.form.unit) {
                this.validationErrors.unit = this.$t('hub.fieldRequired');
                isValid = false;
            }
            if (!this.form.mainCategory) {
                this.validationErrors.mainCategory = this.$t(
                    'hub.fieldRequired'
                );
                isValid = false;
            }
            if (
                this.form.saleInfo &&
                (!this.form.salePrice || this.form.salePrice <= 0)
            ) {
                this.validationErrors.salePrice = this.$t('hub.fieldRequired');
                isValid = false;
            }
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
                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    errorDuration: 3000
                });
                this.$vToastify.error(
                    this.$t('hub.pleaseFixErrors') ||
                        'Please fix the errors in the form'
                );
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

        transformFormToApiData() {
            // Sync description from RichTextEditor before building payload
            if (process.client && this._descEditor) {
                this.form.description = this._descEditor.getHTMLCode();
            }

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

            // Laravel method spoofing — PHP only parses multipart on POST
            fd.append('_method', 'PUT');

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

            // Images are handled separately in handleSave via a two-step process.
            // Do NOT append any images[] entries here.

            return fd;
        },

        async handleSave() {
            if (!this.validateForm()) return;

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

            // Detect image changes
            const keptServerCount = this.imageFiles.filter(f => f === null).length;
            const hasRemovals = keptServerCount < this.originalServerImages.length;
            const hasNewUploads = this.imageFiles.some(f => f instanceof File);

            // Helper: fetch a server image URL as a File blob for re-upload
            const fetchBlob = async url => {
                try {
                    const token = localStorage.getItem('token') || '';
                    console.log('[fetchBlob] fetching:', url);
                    const resp = await fetch(url, {
                        headers: { 'Authorization': `Bearer ${token}` }
                    });
                    console.log('[fetchBlob] status:', resp.status, resp.ok);
                    const blob = await resp.blob();
                    console.log('[fetchBlob] blob size:', blob.size, 'type:', blob.type);
                    const filename = url.split('/').pop() || 'image.jpg';
                    return new File([blob], filename, { type: blob.type });
                } catch (e) {
                    console.warn('[images] blob fetch failed:', url, e);
                    return null;
                }
            };

            try {
                if (!hasRemovals) {
                    // ── No removals: single request ──────────────────────────────
                    const productData = this.transformFormToApiData();
                    productData.append('images[0]', '__preserve__');
                    let imgIdx = 1;
                    this.imageFiles.forEach(file => {
                        if (file instanceof File) {
                            productData.append(`images[${imgIdx++}]`, file);
                        }
                    });

                    await this.$store.dispatch('vendorProducts/updateProduct', {
                        vendorId: this.companyId,
                        itemId: this.itemId,
                        productData
                    });
                } else {
                    // ── Removals: two requests ────────────────────────────────────
                    // IMPORTANT: fetch all kept-image blobs BEFORE request 1, because
                    // Spatie Media Library deletes the physical files from disk when
                    // the media record is deleted. After request 1 those URLs return
                    // garbage (e.g. "1"). Prefetch while the files still exist.
                    const prefetchedFiles = [];
                    for (let i = 0; i < this.imageFiles.length; i++) {
                        if (this.imageFiles[i] === null && this.images[i]) {
                            const blob = await fetchBlob(this.images[i]);
                            prefetchedFiles.push(blob || null);
                        } else if (this.imageFiles[i] instanceof File) {
                            prefetchedFiles.push(this.imageFiles[i]);
                        }
                    }

                    // Request 1: no images field → backend delete-all wipes the gallery
                    console.log('[images] prefetchedFiles:', prefetchedFiles.length, 'files. Now sending delete-all request...');
                    const productData = this.transformFormToApiData();
                    await this.$store.dispatch('vendorProducts/updateProduct', {
                        vendorId: this.companyId,
                        itemId: this.itemId,
                        productData
                    });

                    // Request 2: re-populate with the prefetched blobs
                    const validFiles = prefetchedFiles.filter(Boolean);
                    if (validFiles.length > 0) {
                        const imageFormData = this.transformFormToApiData();
                        imageFormData.append('images[0]', '__upload__');
                        validFiles.forEach((file, i) => {
                            imageFormData.append(`images[${i + 1}]`, file);
                        });
                        await this.$store.dispatch('vendorProducts/updateProduct', {
                            vendorId: this.companyId,
                            itemId: this.itemId,
                            productData: imageFormData
                        });
                    }
                }

                this.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    successDuration: 2000
                });
                this.$vToastify.success(
                    this.$t('hub.productUpdatedSuccess') ||
                        'Product updated successfully!'
                );

                this.saved = true;
                setTimeout(() => {
                    this.saved = false;
                }, 2500);

                setTimeout(() => {
                    this.$router.push(this.localePath('/vendor-hub/products'));
                }, 1500);
            } catch (error) {
                console.error('❌ Failed to update product:', error);
                console.error('❌ Response data:', error.response?.data);

                const responseData = error.response?.data;
                const apiMessage =
                    responseData?.message ||
                    error.message ||
                    'Failed to update product';

                this.saveError = apiMessage;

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

                const rawErrors =
                    responseData?.data?.errors || responseData?.errors || {};
                const flatErrors = {};
                Object.keys(rawErrors).forEach(key => {
                    const val = rawErrors[key];
                    if (Array.isArray(val)) {
                        flatErrors[key] = val;
                    } else if (val && typeof val === 'object') {
                        Object.keys(val).forEach(nestedKey => {
                            flatErrors[nestedKey] = val[nestedKey];
                        });
                    }
                });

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
</style>
