<template>
  <div>
    <div class="grad-bar a1"></div>

    <!-- Page Header -->
    <div class="ph a1">
      <div style="display:flex;align-items:center;gap:12px;">
        <RouterLink to="/products" class="btn ghost" style="padding:0 10px;gap:6px;">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2" style="width:14px;height:14px;stroke:currentColor;">
            <path d="M19 12H5"/><path d="M12 19l-7-7 7-7"/>
          </svg>
        </RouterLink>
        <div>
          <div class="ph-title">{{ tr('newProduct') }}</div>
          <div class="ph-sub">{{ tr('newProductSub') }}</div>
        </div>
      </div>
      <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
        <button class="btn ghost" type="button" @click="handleCancel">{{ tr('cancel') }}</button>
        <button class="btn pri" type="button" @click="handleSave">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><path d="M17 21v-8H7v8"/><path d="M7 3v5h8"/></svg>
          {{ tr('saveProduct') }}
        </button>
      </div>
    </div>

    <!-- Save banner -->
    <Transition name="fade">
      <div v-if="saved" class="save-banner a1">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="M22 4L12 14.01l-3-3"/></svg>
        {{ tr('saved') }}
      </div>
    </Transition>

    <div class="np-layout a2">

      <!-- ══ LEFT: MAIN FORM ══ -->
      <div class="np-main">

        <!-- Basic Info Card -->
        <div class="card np-card a2">
          <div class="np-section-hd">
            <div class="np-section-icon b">
              <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z"/></svg>
            </div>
            <div>
              <div class="np-section-title">{{ tr('basicInfo') }}</div>
              <div class="np-section-sub">{{ tr('basicInfoSub') }}</div>
            </div>
          </div>

          <div class="np-row2">
            <!-- Name -->
            <div class="field">
              <label class="label">{{ tr('name') }} <span class="req">*</span></label>
              <input v-model="form.name" class="control" :placeholder="tr('enterName')" />
            </div>
          </div>

          <!-- Language toggle bar -->
          <div class="lang-toggle-bar">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" style="width:18px;height:18px;stroke:var(--text3)"><path d="M4 5h7"/><path d="M9 3v2c0 4.418-2.239 8-5 8"/><path d="M5 9c0 2.144 2.952 3.908 6.7 4"/><rect x="13" y="5" width="9" height="14" rx="2"/><path d="M17 5v4"/><path d="M15 7h4"/></svg>
            <button class="lang-seg" :class="{ act: uiLang === 'en' }" @click="uiLang = 'en'">EN</button>
            <button class="lang-seg" :class="{ act: uiLang === 'ar' }" @click="uiLang = 'ar'">عربي</button>
          </div>

          <!-- Enabled Toggle -->
          <div class="field" style="margin-bottom:16px;">
            <label class="label">{{ tr('enabled') }}</label>
            <div class="toggle-group">
              <button class="toggle-btn" :class="{ act: form.enabled }" @click="form.enabled = true" type="button">{{ tr('yes') }}</button>
              <button class="toggle-btn" :class="{ act: !form.enabled }" @click="form.enabled = false" type="button">{{ tr('no') }}</button>
            </div>
          </div>

          <!-- Categories -->
          <div class="np-row2">
            <div class="field">
              <label class="label">{{ tr('mainCategory') }} <span class="req">*</span></label>
              <div class="sel-wrap">
                <select v-model="form.mainCategory" class="control" style="padding-inline-end:32px;">
                  <option value="">- {{ tr('selectMainCategory') }} -</option>
                  <option value="essential">Essential Foods</option>
                  <option value="beverages">Beverages</option>
                  <option value="snacks">Snacks</option>
                  <option value="electronics">Electronics</option>
                  <option value="services">Services</option>
                </select>
                <svg class="sel-arrow" viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
              </div>
            </div>
            <div class="field">
              <label class="label">{{ tr('subcategory') }} <span class="req">*</span></label>
              <div class="sel-wrap">
                <select v-model="form.subcategory" class="control" style="padding-inline-end:32px;">
                  <option value="">- {{ tr('selectSubcategory') }} -</option>
                  <option value="choc">Chocolate</option>
                  <option value="water">Water</option>
                  <option value="tea">Tea</option>
                  <option value="soft">Soft Drinks</option>
                </select>
                <svg class="sel-arrow" viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
              </div>
            </div>
          </div>

          <!-- Alternative Items -->
          <div class="field">
            <label class="label">{{ tr('alternativeItems') }} <span class="req">*</span></label>
            <div class="multi-sel-wrap">
              <div class="multi-tags">
                <span v-for="(tag, i) in form.alternativeItems" :key="i" class="mtag">
                  {{ tag }}
                  <button class="mtag-rm" @click="removeAltItem(i)" type="button">×</button>
                </span>
                <div class="sel-wrap" style="flex:1;min-width:160px;">
                  <select @change="addAltItem($event)" class="multi-add-sel">
                    <option value="">- {{ tr('selectAlternativeItems') }} -</option>
                    <option value="Big Chocolate Bar">Big Chocolate Bar</option>
                    <option value="Rode Water">Rode Water</option>
                    <option value="Ahmed Tea">Ahmed Tea</option>
                    <option value="Barcode Scan">Barcode Scan</option>
                    <option value="purplee">purplee</option>
                  </select>
                  <svg class="sel-arrow" viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                </div>
              </div>
            </div>
          </div>

          <!-- Description -->
          <div class="field">
            <label class="label">{{ tr('description') }}</label>
            <textarea v-model="form.description" class="control textarea" :placeholder="tr('enterDescription')"></textarea>
          </div>

          <!-- Short Description -->
          <div class="field">
            <label class="label">{{ tr('shortDescription') }}</label>
            <textarea v-model="form.shortDescription" class="control textarea" :placeholder="tr('enterShortDescription')"></textarea>
          </div>

          <!-- Min/Max Quantity -->
          <div class="np-row2">
            <div class="field">
              <label class="label">{{ tr('minimumQuantity') }} <span class="req">*</span></label>
              <input v-model.number="form.minQty" type="number" class="control" :placeholder="tr('enterMinimumQuantity')" min="0" />
            </div>
            <div class="field">
              <label class="label">{{ tr('maximumQuantity') }} <span class="req">*</span></label>
              <input v-model.number="form.maxQty" type="number" class="control" :placeholder="tr('enterMaximumQuantity')" min="0" />
            </div>
          </div>
        </div>

        <!-- Billing Card -->
        <div class="card np-card a3">
          <div class="np-section-hd">
            <div class="np-section-icon m">
              <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            </div>
            <div>
              <div class="np-section-title">{{ tr('billing') }}</div>
              <div class="np-section-sub">{{ tr('billingSub') }}</div>
            </div>
          </div>

          <!-- Sale / Purchase toggles -->
          <div class="check-row" style="margin-bottom:18px;">
            <label class="np-check">
              <input type="checkbox" v-model="form.saleInfo" />
              <span class="np-check-box"></span>
              <span class="np-check-label">{{ tr('saleInformation') }}</span>
            </label>
            <label class="np-check">
              <input type="checkbox" v-model="form.purchaseInfo" />
              <span class="np-check-box"></span>
              <span class="np-check-label">{{ tr('purchaseInformation') }}</span>
            </label>
          </div>

          <div class="np-row2">
            <div class="field" v-if="form.saleInfo">
              <label class="label">{{ tr('salePrice') }} <span class="req">*</span></label>
              <div class="input-pre">
                <span class="pre-badge">SR</span>
                <input v-model.number="form.salePrice" type="number" class="control" :placeholder="tr('enterSalePrice')" step="0.01" style="border-radius:0 12px 12px 0;border-inline-start:none;" />
              </div>
            </div>
            <div class="field" v-if="form.purchaseInfo">
              <label class="label">{{ tr('purchasePrice') }} <span class="req">*</span></label>
              <div class="input-pre">
                <span class="pre-badge">SR</span>
                <input v-model.number="form.purchasePrice" type="number" class="control" :placeholder="tr('enterPurchasePrice')" step="0.01" style="border-radius:0 12px 12px 0;border-inline-start:none;" />
              </div>
            </div>
          </div>

          <!-- VAT -->
          <div class="field">
            <label class="label">{{ tr('vat') }}</label>
            <div class="multi-sel-wrap">
              <div class="multi-tags">
                <span v-for="(v, i) in form.vatTags" :key="i" class="mtag mtag-blue">
                  {{ v }}
                  <button class="mtag-rm" @click="removeVat(i)" type="button">×</button>
                </span>
                <div class="sel-wrap" style="flex:1;min-width:160px;">
                  <select @change="addVat($event)" class="multi-add-sel">
                    <option value="">- {{ tr('selectVat') }} -</option>
                    <option value="VAT (15%)">VAT (15%)</option>
                    <option value="VAT (5%)">VAT (5%)</option>
                    <option value="Exempt">Exempt</option>
                    <option value="Zero-Rated">Zero-Rated</option>
                  </select>
                  <svg class="sel-arrow" viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                </div>
              </div>
            </div>
          </div>

          <!-- Dates -->
          <div class="np-row2">
            <div class="field">
              <label class="label">{{ tr('productionDate') }}</label>
              <input v-model="form.productionDate" type="date" class="control" />
            </div>
            <div class="field">
              <label class="label">{{ tr('expiredDate') }}</label>
              <input v-model="form.expiredDate" type="date" class="control" />
            </div>
          </div>
          <div class="field" style="max-width:50%;padding-inline-end:7px;">
            <label class="label">{{ tr('receivedDate') }}</label>
            <input v-model="form.receivedDate" type="date" class="control" />
          </div>
        </div>

        <!-- Additional Information Card -->
        <div class="card np-card a4">
          <div class="np-section-hd">
            <div class="np-section-icon t">
              <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><path d="M12 8v4"/><path d="M12 16h.01"/></svg>
            </div>
            <div>
              <div class="np-section-title">{{ tr('additionalInformation') }}</div>
              <div class="np-section-sub">{{ tr('additionalInformationSub') }}</div>
            </div>
          </div>

          <div class="field">
            <label class="label">{{ tr('modifiersGroup') }}</label>
            <div class="sel-wrap">
              <select v-model="form.modifiersGroup" class="control" style="padding-inline-end:32px;">
                <option value="">- {{ tr('selectModifiersGroup') }} -</option>
                <option value="size">Size Modifiers</option>
                <option value="extra">Extra Add-ons</option>
                <option value="spice">Spice Level</option>
              </select>
              <svg class="sel-arrow" viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
            </div>
          </div>
        </div>

        <!-- Inventory Card -->
        <div class="card np-card a5">
          <div class="np-section-hd">
            <div class="np-section-icon s">
              <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><rect x="3" y="7" width="18" height="14" rx="2"/><path d="M7 7V5a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v2"/><path d="M7 13h4"/></svg>
            </div>
            <div>
              <div class="np-section-title">{{ tr('inventory') }}</div>
              <div class="np-section-sub">{{ tr('inventorySub') }}</div>
            </div>
          </div>

          <!-- Checkbox grid -->
          <div class="check-grid">
            <label class="np-check">
              <input type="checkbox" v-model="form.returnableItem" />
              <span class="np-check-box"></span>
              <span class="np-check-label">{{ tr('returnableItem') }}</span>
            </label>
            <label class="np-check">
              <input type="checkbox" v-model="form.trackInventory" />
              <span class="np-check-box"></span>
              <span class="np-check-label">{{ tr('trackInventory') }}</span>
            </label>
            <label class="np-check">
              <input type="checkbox" v-model="form.rawMaterial" />
              <span class="np-check-box"></span>
              <span class="np-check-label">{{ tr('rawMaterial') }}</span>
            </label>
            <label class="np-check">
              <input type="checkbox" v-model="form.saudiMade" />
              <span class="np-check-box"></span>
              <span class="np-check-label">{{ tr('saudiMade') }}</span>
            </label>
            <label class="np-check">
              <input type="checkbox" v-model="form.addVariants" />
              <span class="np-check-box"></span>
              <span class="np-check-label">{{ tr('addVariants') }}</span>
            </label>
          </div>

          <!-- SKU + Unit -->
          <div class="np-row2" style="margin-top:20px;">
            <div class="field">
              <label class="label">{{ tr('sku') }} <span class="req">*</span></label>
              <input v-model="form.sku" class="control" :placeholder="tr('enterSku')" />
            </div>
            <div class="field">
              <label class="label">{{ tr('unit') }} <span class="req">*</span></label>
              <div class="sel-wrap">
                <select v-model="form.unit" class="control" style="padding-inline-end:32px;">
                  <option value="">- {{ tr('selectUnit') }} -</option>
                  <option value="Box">Box</option>
                  <option value="Piece">Piece</option>
                  <option value="Kg">Kg</option>
                  <option value="Liter">Liter</option>
                  <option value="Pack">Pack</option>
                </select>
                <svg class="sel-arrow" viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
              </div>
            </div>
          </div>

          <!-- Barcode -->
          <div class="field">
            <label class="label">{{ tr('barcode') }}</label>
            <div style="display:flex;gap:8px;">
              <input v-model="form.barcode" class="control" style="flex:1;" :placeholder="tr('enterBarcode')" />
              <button class="btn ghost" type="button" @click="generateBarcode" style="flex-shrink:0;gap:6px;">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><rect x="4" y="4" width="4" height="16"/><rect x="10" y="4" width="2" height="16"/><rect x="14" y="4" width="4" height="16"/><rect x="20" y="4" width="1" height="16"/></svg>
                {{ tr('generate') }}
              </button>
            </div>
          </div>

          <!-- Warehouse Table -->
          <div style="margin-top:20px;">
            <div class="wh-table-hd">
              <div class="np-section-title" style="font-size:13px;">{{ tr('warehouseStock') }}</div>
            </div>
            <div class="wh-tbl-wrap">
              <table class="wh-tbl">
                <thead>
                  <tr>
                    <th>{{ tr('warehouse') }} <span class="req">*</span></th>
                    <th>{{ tr('openingStock') }} <span class="req">*</span></th>
                    <th>{{ tr('reorderLevel') }}</th>
                    <th>{{ tr('reorderType') }}</th>
                    <th>{{ tr('vendorWarehouse') }}</th>
                    <th>{{ tr('reorderQty') }}</th>
                    <th>{{ tr('binLocation') }}</th>
                    <th></th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(row, idx) in form.warehouses" :key="idx">
                    <td>
                      <div class="wh-name-cell">
                        <span class="wh-name-badge">{{ row.name }}</span>
                        <label class="radio-default">
                          <input type="radio" :value="idx" v-model="form.defaultWarehouse" name="defWh" />
                          <span class="radio-dot"></span>
                          <span class="radio-lbl">{{ tr('default') }}</span>
                        </label>
                      </div>
                    </td>
                    <td><input v-model.number="row.openingStock" type="number" class="wh-input" min="0" /></td>
                    <td><input v-model.number="row.reorderLevel" type="number" class="wh-input" min="0" /></td>
                    <td>
                      <div class="sel-wrap" style="min-width:110px;">
                        <select v-model="row.reorderType" class="wh-sel">
                          <option value="">{{ tr('reorderType') }}</option>
                          <option value="PO">Purchase Order</option>
                          <option value="Transfer">Transfer</option>
                        </select>
                        <svg class="sel-arrow" viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                      </div>
                    </td>
                    <td>
                      <div class="sel-wrap" style="min-width:130px;">
                        <select v-model="row.vendor" class="wh-sel">
                          <option value="">× {{ tr('selectVendor') }} ×</option>
                          <option value="vendor1">Vendor 1</option>
                          <option value="vendor2">Vendor 2</option>
                        </select>
                        <svg class="sel-arrow" viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                      </div>
                    </td>
                    <td><input v-model.number="row.reorderQty" type="number" class="wh-input" min="0" /></td>
                    <td>
                      <div class="sel-wrap" style="min-width:130px;">
                        <select v-model="row.binLocation" class="wh-sel">
                          <option value="">{{ tr('selectBinLocation') }}</option>
                          <option value="A1">Bin A1</option>
                          <option value="A2">Bin A2</option>
                          <option value="B1">Bin B1</option>
                        </select>
                        <svg class="sel-arrow" viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                      </div>
                    </td>
                    <td>
                      <button class="icon-btn" type="button" @click="removeWarehouse(idx)" :disabled="form.warehouses.length === 1" style="color:var(--red);" :aria-label="tr('delete')">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M3 6h18"/><path d="M19 6l-1 14H6L5 6"/><path d="M8 6V4h8v2"/></svg>
                      </button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
            <button class="add-wh-btn" type="button" @click="addWarehouse">
              <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
              {{ tr('addWarehouse') }}
            </button>
          </div>
        </div>

      </div>

      <!-- RIGHT SIDEBAR COLUMN -->
      <div class="np-side">

        <!-- ── Image Gallery Card (top of sidebar) ── -->
        <div class="card np-card a2">
          <div class="card-hd" style="margin-bottom:12px;">
            <div class="card-t">{{ tr('picture') }}</div>
            <span style="font-size:11px;color:var(--text3);">{{ images.length }}/10</span>
          </div>

          <!-- Main preview -->
          <div class="img-main-preview"
               @click="triggerUpload()"
               @dragover.prevent="dragOver = true"
               @dragleave="dragOver = false"
               @drop.prevent="handleDrop"
               :class="{ 'img-drag-over': dragOver }">
            <img v-if="images.length" :src="images[activeImg]" class="img-main-img" alt="product" />
            <div v-else class="img-main-empty">
              <svg viewBox="0 0 24 24" fill="none" stroke-width="1.4"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
              <span>Drop or click<br/>to upload</span>
            </div>
            <div v-if="images.length" class="img-main-overlay">
              <button class="img-overlay-btn" @click.stop="triggerUpload()" type="button">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                Replace
              </button>
            </div>
          </div>

          <!-- Thumbnails -->
          <div v-if="images.length" class="img-thumbs">
            <div v-for="(img, idx) in images" :key="idx"
                 class="img-thumb" :class="{ active: idx === activeImg }"
                 @click="activeImg = idx">
              <img :src="img" :alt="'img '+(idx+1)" />
              <button class="img-thumb-rm" @click.stop="removeImage(idx)" type="button">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
              </button>
            </div>
            <div class="img-thumb img-thumb-add" @click="triggerUpload()" title="Add image">
              <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
            </div>
          </div>

          <!-- Upload button when empty -->
          <button v-if="!images.length" class="img-upload-btn" type="button" @click="triggerUpload()">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
            Upload Images
          </button>

          <div class="img-hint">PNG, JPG, WEBP · max 10 images</div>
          <input ref="fileInput" type="file" accept="image/*" multiple style="display:none" @change="handleFileChange" />
        </div>

        <!-- Status Card -->
        <div class="card np-card a2">
          <div class="card-hd" style="margin-bottom:14px;">
            <div class="card-t">{{ tr('productStatus') }}</div>
          </div>
          <div class="status-pill" :class="form.enabled ? 'active' : 'inactive'">
            <span class="status-dot"></span>
            {{ form.enabled ? tr('active') : tr('inactive') }}
          </div>
          <div class="field" style="margin-top:16px;">
            <label class="label">{{ tr('publishedAt') }}</label>
            <input type="datetime-local" v-model="form.publishedAt" class="control" />
          </div>
        </div>

        <!-- Summary Card -->
        <div class="card np-card a3">
          <div class="card-hd" style="margin-bottom:14px;">
            <div class="card-t">{{ tr('pricingSummary') }}</div>
          </div>
          <div class="summary-row">
            <span class="summary-lbl">{{ tr('salePrice') }}</span>
            <span class="summary-val">{{ form.salePrice ? 'SR ' + Number(form.salePrice).toFixed(2) : '—' }}</span>
          </div>
          <div class="summary-row">
            <span class="summary-lbl">{{ tr('purchasePrice') }}</span>
            <span class="summary-val">{{ form.purchasePrice ? 'SR ' + Number(form.purchasePrice).toFixed(2) : '—' }}</span>
          </div>
          <div class="summary-row">
            <span class="summary-lbl">{{ tr('margin') }}</span>
            <span class="summary-val" :class="margin >= 0 ? 'pos' : 'neg'">
              {{ form.salePrice && form.purchasePrice ? margin.toFixed(1) + '%' : '—' }}
            </span>
          </div>
          <div class="summary-divider"></div>
          <div class="summary-row">
            <span class="summary-lbl">{{ tr('vat') }}</span>
            <span class="summary-val">{{ form.vatTags.length ? form.vatTags.join(', ') : '—' }}</span>
          </div>
          <div class="summary-row">
            <span class="summary-lbl">{{ tr('sku') }}</span>
            <span class="summary-val mono">{{ form.sku || '—' }}</span>
          </div>
          <div class="summary-row">
            <span class="summary-lbl">{{ tr('barcode') }}</span>
            <span class="summary-val mono">{{ form.barcode || '—' }}</span>
          </div>
        </div>

        <!-- Inventory Summary -->
        <div class="card np-card a4">
          <div class="card-hd" style="margin-bottom:14px;">
            <div class="card-t">{{ tr('inventorySummary') }}</div>
          </div>
          <div class="summary-row">
            <span class="summary-lbl">{{ tr('totalStock') }}</span>
            <span class="summary-val mono">{{ totalStock.toLocaleString() }}</span>
          </div>
          <div class="summary-row">
            <span class="summary-lbl">{{ tr('trackInventory') }}</span>
            <span class="summary-val">
              <span class="tg" :class="form.trackInventory ? 'up' : 'neu'">
                {{ form.trackInventory ? tr('yes') : tr('no') }}
              </span>
            </span>
          </div>
          <div class="summary-row">
            <span class="summary-lbl">{{ tr('unit') }}</span>
            <span class="summary-val">{{ form.unit || '—' }}</span>
          </div>
          <div class="summary-row">
            <span class="summary-lbl">{{ tr('warehouses') }}</span>
            <span class="summary-val mono">{{ form.warehouses.length }}</span>
          </div>
        </div>

      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useRouter } from 'vue-router'
import { t } from '../i18n'
import { lang } from '../store/lang'

const router = useRouter()
function tr(k){ return t(lang.value, k) }

const saved = ref(false)
const uiLang = ref('en')
const fileInput = ref(null)
const images = ref([])
const activeImg = ref(0)
const dragOver = ref(false)

const form = ref({
  name: '',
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
  vatTags: ['VAT (15%)'],
  productionDate: '',
  expiredDate: '',
  receivedDate: new Date().toISOString().slice(0, 10),
  modifiersGroup: '',
  returnableItem: false,
  trackInventory: true,
  rawMaterial: true,
  saudiMade: false,
  addVariants: false,
  sku: '',
  unit: 'Box',
  barcode: '',
  defaultWarehouse: 0,
  publishedAt: new Date().toISOString().slice(0, 16),
  warehouses: [
    { name: 'Main Warehouse', openingStock: 0, reorderLevel: 0, reorderType: '', vendor: '', reorderQty: 0, binLocation: '' }
  ]
})

const margin = computed(() => {
  if (!form.value.salePrice || !form.value.purchasePrice) return 0
  return ((form.value.salePrice - form.value.purchasePrice) / form.value.salePrice) * 100
})

const totalStock = computed(() => form.value.warehouses.reduce((s, w) => s + (Number(w.openingStock) || 0), 0))

function addAltItem(e) {
  const v = e.target.value
  if (v && !form.value.alternativeItems.includes(v)) form.value.alternativeItems.push(v)
  e.target.value = ''
}
function removeAltItem(i) { form.value.alternativeItems.splice(i, 1) }
function addVat(e) {
  const v = e.target.value
  if (v && !form.value.vatTags.includes(v)) form.value.vatTags.push(v)
  e.target.value = ''
}
function removeVat(i) { form.value.vatTags.splice(i, 1) }
function addWarehouse() {
  form.value.warehouses.push({ name: 'Warehouse ' + (form.value.warehouses.length + 1), openingStock: 0, reorderLevel: 0, reorderType: '', vendor: '', reorderQty: 0, binLocation: '' })
}
function removeWarehouse(i) {
  if (form.value.warehouses.length > 1) {
    form.value.warehouses.splice(i, 1)
    if (form.value.defaultWarehouse >= form.value.warehouses.length) form.value.defaultWarehouse = 0
  }
}
function generateBarcode() {
  form.value.barcode = Math.floor(100000000000 + Math.random() * 900000000000).toString()
  if (!form.value.sku) form.value.sku = form.value.barcode
}
function triggerUpload() { fileInput.value?.click() }
function handleDrop(e) {
  dragOver.value = false
  const files = Array.from(e.dataTransfer?.files || []).filter(f => f.type.startsWith('image/'))
  files.forEach(previewFile)
}
function handleFileChange(e) {
  const files = Array.from(e.target.files || []).filter(f => f.type.startsWith('image/'))
  files.forEach(previewFile)
  e.target.value = ''
}
function previewFile(file) {
  if (images.value.length >= 10) return
  const r = new FileReader()
  r.onload = (ev) => {
    images.value.push(ev.target.result)
    activeImg.value = images.value.length - 1
  }
  r.readAsDataURL(file)
}
function removeImage(idx) {
  images.value.splice(idx, 1)
  if (activeImg.value >= images.value.length) activeImg.value = Math.max(0, images.value.length - 1)
}
function handleSave() {
  saved.value = true
  setTimeout(() => { saved.value = false }, 2500)
}
function handleCancel() { router.push('/products') }
</script>

<style scoped>
/* Layout — 2 columns: main form | right sidebar */
.np-layout{display:grid;grid-template-columns:1fr 280px;gap:16px;align-items:start;}
.np-main{display:flex;flex-direction:column;gap:16px;}
.np-side{display:flex;flex-direction:column;gap:16px;position:sticky;top:calc(var(--hh) + 22px);}
.np-card{padding:22px;}

/* ── Image Gallery Panel ── */
.img-main-preview{
  width:100%;aspect-ratio:1/1;border-radius:12px;border:2px dashed var(--border);
  background:#F7F9FC;display:flex;align-items:center;justify-content:center;
  cursor:pointer;overflow:hidden;position:relative;transition:border-color .2s;
  margin-bottom:10px;
}
.img-main-preview:hover,.img-main-preview.img-drag-over{border-color:rgba(19,79,136,.4);background:#EBF4FF;}
.img-main-img{width:100%;height:100%;object-fit:contain;padding:8px;box-sizing:border-box;}
.img-main-empty{display:flex;flex-direction:column;align-items:center;gap:9px;color:var(--text3);padding:16px;text-align:center;}
.img-main-empty svg{width:36px;height:36px;stroke:var(--text3);}
.img-main-empty span{font-size:12px;line-height:1.5;}
.img-main-overlay{position:absolute;inset:0;background:rgba(0,0,0,.35);display:flex;align-items:center;justify-content:center;opacity:0;transition:opacity .2s;}
.img-main-preview:hover .img-main-overlay{opacity:1;}
.img-overlay-btn{display:flex;align-items:center;gap:6px;padding:8px 14px;border-radius:8px;border:none;background:#fff;font-size:12px;font-weight:700;color:#134F88;cursor:pointer;font-family:var(--font-body);}
.img-overlay-btn svg{width:13px;height:13px;stroke:#134F88;}

/* Thumbnails */
.img-thumbs{display:flex;flex-wrap:wrap;gap:6px;margin-bottom:10px;}
.img-thumb{
  width:48px;height:48px;border-radius:8px;border:2px solid var(--border);
  overflow:hidden;cursor:pointer;position:relative;flex-shrink:0;
  transition:border-color .15s,transform .15s;background:#F7F9FC;
  display:flex;align-items:center;justify-content:center;
}
.img-thumb:hover{border-color:rgba(19,79,136,.5);transform:scale(1.04);}
.img-thumb.active{border-color:#134F88;box-shadow:0 0 0 2px rgba(19,79,136,.2);}
.img-thumb img{width:100%;height:100%;object-fit:cover;}
.img-thumb-rm{
  position:absolute;top:2px;right:2px;width:16px;height:16px;border-radius:50%;
  border:none;background:#CF1020;cursor:pointer;display:flex;align-items:center;justify-content:center;
  opacity:0;transition:opacity .15s;
}
.img-thumb:hover .img-thumb-rm{opacity:1;}
.img-thumb-rm svg{width:8px;height:8px;stroke:#fff;}
.img-thumb-add{border:2px dashed var(--border);color:var(--text3);}
.img-thumb-add:hover{border-color:rgba(19,79,136,.4);color:#134F88;}
.img-thumb-add svg{width:18px;height:18px;stroke:currentColor;}

/* Upload button & hint */
.img-upload-btn{
  width:100%;height:36px;border-radius:9px;border:2px dashed var(--border);
  background:transparent;font-size:12.5px;font-weight:700;color:#134F88;
  cursor:pointer;display:flex;align-items:center;justify-content:center;gap:6px;
  transition:all .15s;font-family:var(--font-body);margin-bottom:8px;
}
.img-upload-btn:hover{border-color:#134F88;background:var(--blue-light);}
.img-upload-btn svg{width:13px;height:13px;stroke:#134F88;}
.img-hint{font-size:11px;color:var(--text3);text-align:center;}

/* Section header */
.np-section-hd{display:flex;align-items:flex-start;gap:12px;margin-bottom:20px;padding-bottom:16px;border-bottom:1px solid var(--border);}
.np-section-icon{width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.np-section-icon svg{width:16px;height:16px;stroke-width:1.8;}
.np-section-icon.b{background:var(--blue-light);} .np-section-icon.b svg{stroke:#134F88;}
.np-section-icon.m{background:#E3FDF5;} .np-section-icon.m svg{stroke:#0DB889;}
.np-section-icon.t{background:#EAF7F8;} .np-section-icon.t svg{stroke:var(--teal);}
.np-section-icon.s{background:#E5F3F8;} .np-section-icon.s svg{stroke:var(--teal-blue);}
.np-section-title{font-family:var(--font-display);font-size:14px;font-weight:700;color:var(--text1);}
.np-section-sub{font-size:11.5px;color:var(--text3);margin-top:2px;}

/* 2-column row */
.np-row2{display:grid;grid-template-columns:1fr 1fr;gap:14px;}

/* Required star */
.req{color:var(--red);margin-inline-start:2px;}

/* Upload zone — keep for legacy compat */
.upload-zone{border:2px dashed var(--border);border-radius:12px;height:90px;display:flex;align-items:center;justify-content:center;cursor:pointer;background:#FAFBFF;transition:border-color .2s;overflow:hidden;}
.upload-zone:hover{border-color:rgba(19,79,136,.4);}
.upload-inner{display:flex;flex-direction:column;align-items:center;gap:6px;color:var(--text3);}
.upload-inner svg{width:20px;height:20px;stroke:var(--text3);}
.upload-inner span{font-size:12px;}
.upload-preview{width:100%;height:100%;object-fit:cover;}

/* Lang toggle bar */
.lang-toggle-bar{display:flex;align-items:center;gap:6px;margin-bottom:16px;background:#F2F4FB;border-radius:10px;padding:6px 8px;width:fit-content;}
.lang-seg{height:28px;padding:0 12px;border-radius:7px;border:none;background:transparent;font-size:12px;font-weight:700;cursor:pointer;color:var(--text3);transition:all .15s;}
.lang-seg.act{background:#fff;color:#134F88;box-shadow:0 1px 4px rgba(2,29,165,.12);}

/* Toggle group (Yes/No) */
.toggle-group{display:flex;border-radius:10px;overflow:hidden;border:1px solid var(--border);width:fit-content;}
.toggle-btn{padding:7px 18px;border:none;background:#fff;font-size:13px;font-weight:600;cursor:pointer;color:var(--text3);transition:all .15s;}
.toggle-btn.act{background:linear-gradient(135deg,#134F88,#1A6BAD);color:#fff;}

/* Multi-tag select */
.multi-sel-wrap{border:1px solid var(--border);border-radius:12px;background:#fff;padding:6px 10px;min-height:42px;}
.multi-tags{display:flex;flex-wrap:wrap;gap:6px;align-items:center;}
.mtag{display:inline-flex;align-items:center;gap:5px;background:var(--blue-light);color:#134F88;border-radius:20px;padding:4px 10px;font-size:12px;font-weight:600;}
.mtag-blue{background:linear-gradient(135deg,#134F88,#1A6BAD);color:#fff;}
.mtag-rm{background:none;border:none;cursor:pointer;font-size:14px;line-height:1;padding:0;color:inherit;opacity:.7;}
.mtag-rm:hover{opacity:1;}
.multi-add-sel{border:none;outline:none;background:transparent;font-size:12.5px;color:var(--text2);font-family:var(--font-body);cursor:pointer;width:100%;padding:2px 0;}

/* Select wrapper */
.sel-wrap{position:relative;display:flex;align-items:center;}
.sel-wrap select{appearance:none;-webkit-appearance:none;width:100%;}
.sel-arrow{position:absolute;inset-inline-end:10px;width:13px;height:13px;stroke:var(--text3);pointer-events:none;}

/* Textarea */
.textarea{height:90px;padding:10px 12px;resize:vertical;line-height:1.5;}

/* Input prefix (currency) */
.input-pre{display:flex;align-items:stretch;}
.pre-badge{display:flex;align-items:center;padding:0 12px;background:#F2F4FB;border:1px solid var(--border);border-inline-end:none;border-radius:12px 0 0 12px;font-size:12px;font-weight:700;color:var(--text2);white-space:nowrap;}

/* Checkbox */
.check-row{display:flex;gap:24px;flex-wrap:wrap;}
.check-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;}
.np-check{display:flex;align-items:center;gap:8px;cursor:pointer;user-select:none;}
.np-check input{display:none;}
.np-check-box{width:18px;height:18px;border-radius:5px;border:2px solid var(--border);background:#fff;flex-shrink:0;transition:all .15s;display:flex;align-items:center;justify-content:center;}
.np-check input:checked ~ .np-check-box{background:linear-gradient(135deg,#134F88,#1A6BAD);border-color:#134F88;}
.np-check input:checked ~ .np-check-box::after{content:'✓';font-size:11px;color:#fff;font-weight:700;}
.np-check-label{font-size:13px;color:var(--text1);}

/* Warehouse table */
.wh-tbl-wrap{overflow-x:auto;margin-bottom:12px;}
.wh-tbl{width:100%;border-collapse:collapse;}
.wh-tbl th{font-size:10px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--text3);padding:0 8px 10px;text-align:start;border-bottom:2px solid var(--border);white-space:nowrap;}
.wh-tbl td{padding:8px 8px;border-bottom:1px solid #F2F4FC;vertical-align:middle;}
.wh-tbl tr:last-child td{border:none;}
.wh-input{width:70px;height:34px;border:1px solid var(--border);border-radius:8px;padding:0 8px;font-size:13px;font-family:var(--font-mono);outline:none;text-align:center;}
.wh-input:focus{border-color:rgba(19,79,136,.45);box-shadow:0 0 0 3px rgba(19,79,136,.1);}
.wh-sel{width:100%;height:34px;border:1px solid var(--border);border-radius:8px;padding:0 28px 0 8px;font-size:12px;background:#fff;appearance:none;-webkit-appearance:none;outline:none;font-family:var(--font-body);}
.wh-sel:focus{border-color:rgba(19,79,136,.45);}
.wh-name-cell{display:flex;flex-direction:column;gap:4px;min-width:110px;}
.wh-name-badge{font-size:12px;font-weight:600;color:var(--text1);white-space:nowrap;}
.radio-default{display:flex;align-items:center;gap:4px;cursor:pointer;}
.radio-default input{display:none;}
.radio-dot{width:14px;height:14px;border-radius:50%;border:2px solid var(--border);background:#fff;flex-shrink:0;transition:all .15s;display:flex;align-items:center;justify-content:center;}
.radio-default input:checked ~ .radio-dot{border-color:#134F88;background:#134F88;}
.radio-default input:checked ~ .radio-dot::after{content:'';width:5px;height:5px;border-radius:50%;background:#fff;}
.radio-lbl{font-size:11px;color:var(--text3);}
.add-wh-btn{display:flex;align-items:center;gap:6px;width:100%;height:36px;justify-content:center;border:2px dashed var(--border);border-radius:10px;background:transparent;font-size:13px;font-weight:600;color:#134F88;cursor:pointer;transition:all .18s;}
.add-wh-btn:hover{border-color:#134F88;background:var(--blue-light);}
.add-wh-btn svg{width:14px;height:14px;stroke:#134F88;}
.wh-table-hd{margin-bottom:12px;}

/* Right sidebar summary */
.status-pill{display:inline-flex;align-items:center;gap:7px;padding:7px 14px;border-radius:20px;font-size:13px;font-weight:700;}
.status-pill.active{background:#E3FDF5;color:#0AA96A;}
.status-pill.active .status-dot{background:#0AA96A;}
.status-pill.inactive{background:#F2F4FB;color:var(--text2);}
.status-pill.inactive .status-dot{background:var(--text3);}
.status-dot{width:7px;height:7px;border-radius:50%;}

.summary-row{display:flex;align-items:center;justify-content:space-between;padding:7px 0;border-bottom:1px solid #F2F4FC;gap:8px;}
.summary-row:last-child{border:none;}
.summary-lbl{font-size:12px;color:var(--text3);}
.summary-val{font-size:13px;font-weight:600;color:var(--text1);text-align:end;}
.summary-val.mono{font-family:var(--font-mono);font-weight:500;}
.summary-val.pos{color:#0AA96A;}
.summary-val.neg{color:var(--red);}
.summary-divider{height:1px;background:var(--border);margin:8px 0;}

/* Save banner */
.save-banner{position:fixed;bottom:24px;inset-inline-end:24px;z-index:500;display:flex;align-items:center;gap:8px;background:linear-gradient(135deg,#134F88,#1A6BAD);color:#fff;padding:12px 20px;border-radius:12px;font-size:13px;font-weight:600;box-shadow:0 8px 24px rgba(19,79,136,.3);}
.save-banner svg{width:16px;height:16px;stroke:#fff;}
.fade-enter-active,.fade-leave-active{transition:all .3s cubic-bezier(.22,1,.36,1);}
.fade-enter-from{opacity:0;transform:translateY(10px);}
.fade-leave-to{opacity:0;transform:translateY(10px);}

@media (max-width:1200px){
  .np-layout{grid-template-columns:1fr 260px;}
}
@media (max-width:900px){
  .np-layout{grid-template-columns:1fr;}
  .np-side{position:static;}
  .check-grid{grid-template-columns:repeat(2,1fr);}
}
@media (max-width:700px){
  .np-row2{grid-template-columns:1fr;}
  .check-grid{grid-template-columns:1fr 1fr;}
}
</style>
