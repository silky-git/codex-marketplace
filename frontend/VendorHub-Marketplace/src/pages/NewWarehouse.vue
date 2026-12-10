<template>
  <div class="nw-root">
    <div class="grad-bar a1"></div>

    <!-- Page Header -->
    <div class="ph a1">
      <div style="display:flex;align-items:center;gap:12px;">
        <RouterLink :to="isEdit ? '/warehouses/'+route.params.code : '/warehouses'" class="btn ghost" style="padding:0 10px;gap:6px;">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2" style="width:14px;height:14px;stroke:currentColor;">
            <path d="M19 12H5"/><path d="M12 19l-7-7 7-7"/>
          </svg>
        </RouterLink>
        <div>
          <div class="ph-title" style="display:flex;align-items:center;gap:8px;">
            <span>{{ isEdit ? 'Edit Warehouse' : 'New Warehouse' }}</span>
            <button class="nw-star-btn" :class="{ starred: isStarred }" @click="isStarred=!isStarred" type="button">
              <svg viewBox="0 0 24 24" :fill="isStarred ? '#F59E0B':'none'" stroke-width="1.8">
                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"
                  :stroke="isStarred ? '#F59E0B':'#9BA5BC'"/>
              </svg>
            </button>
          </div>
          <div class="ph-sub">{{ isEdit ? 'Update warehouse information' : 'Create a new warehouse location' }}</div>
        </div>
      </div>
      <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
        <RouterLink :to="isEdit ? '/warehouses/'+route.params.code : '/warehouses'" class="btn ghost">Cancel</RouterLink>
        <button class="btn pri" type="button" @click="handleSave" :disabled="saving">
          <svg v-if="!saving" viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><path d="M17 21v-8H7v8"/><path d="M7 3v5h8"/></svg>
          <svg v-else viewBox="0 0 24 24" fill="none" stroke-width="2" class="spin"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg>
          {{ saving ? 'Saving…' : 'Save' }}
        </button>
      </div>
    </div>

    <!-- Save Banner -->
    <Transition name="fade">
      <div v-if="saved" class="save-banner">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="M22 4L12 14.01l-3-3"/></svg>
        Warehouse saved successfully
      </div>
    </Transition>

    <div class="nw-layout a2">
      <!-- MAIN FORM -->
      <div class="nw-main">

        <!-- General Section -->
        <div class="card nw-card">
          <div class="nw-section-hd">
            <div class="nw-section-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            </div>
            <div>
              <div class="nw-section-title">General</div>
              <div class="nw-section-sub">Basic warehouse information</div>
            </div>
          </div>
          <div class="nw-divider"></div>

          <!-- Name -->
          <div class="field">
            <label class="label">Name <span class="req">*</span></label>
            <input v-model="form.name" class="control" placeholder="Enter Name" />
          </div>

          <!-- Parent + Email -->
          <div class="nw-row2">
            <div class="field">
              <label class="label">Parent Inventory Warehouses</label>
              <div class="nw-select-wrap">
                <select v-model="form.parentWarehouse" class="nw-select">
                  <option value="">Please Select</option>
                  <option v-for="w in otherWarehouses" :key="w.code" :value="w.code">{{ w.name }}</option>
                </select>
                <svg class="nw-select-arrow" viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
              </div>
            </div>
            <div class="field">
              <label class="label">Email <span class="req">*</span></label>
              <input v-model="form.email" class="control" placeholder="Enter Email" type="email" />
            </div>
          </div>

          <!-- Phone -->
          <div class="field" style="max-width:340px;">
            <label class="label">Phone <span class="req">*</span></label>
            <div class="nw-phone-wrap">
              <div class="nw-phone-code">
                <span>🇸🇦</span><span>+966</span>
              </div>
              <input v-model="form.phone" class="nw-phone-input" placeholder="Enter Phone" />
            </div>
          </div>

          <!-- Address -->
          <div class="field">
            <label class="label">Address <span class="req">*</span></label>
            <textarea v-model="form.address" class="nw-textarea" placeholder="Enter full address" rows="3"></textarea>
          </div>

          <!-- Town + Postal -->
          <div class="nw-row2">
            <div class="field">
              <label class="label">Town / City <span class="req">*</span></label>
              <input v-model="form.city" class="control" placeholder="Enter Town / City" />
            </div>
            <div class="field">
              <label class="label">Postal / Zip Code</label>
              <input v-model="form.postalCode" class="control" placeholder="Enter Postal / Zip Code" />
            </div>
          </div>

          <!-- Province + Country -->
          <div class="nw-row2">
            <div class="field">
              <label class="label">Province / State <span class="req">*</span></label>
              <input v-model="form.province" class="control" placeholder="Enter Province / State" />
            </div>
            <div class="field">
              <label class="label">Country</label>
              <div class="nw-select-wrap">
                <select v-model="form.country" class="nw-select">
                  <option>Saudi Arabia</option>
                  <option>United Arab Emirates</option>
                  <option>Kuwait</option>
                  <option>Qatar</option>
                  <option>Bahrain</option>
                  <option>Oman</option>
                </select>
                <svg class="nw-select-arrow" viewBox="0 0 24 24" fill="none" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
              </div>
            </div>
          </div>

          <!-- Users -->
          <div class="field">
            <label class="label">Users</label>
            <div class="nw-select-wrap">
              <select v-model="form.users" class="nw-select" multiple style="height:44px;">
                <option value="">- Select Users -</option>
                <option value="Ahmed Lotfy">Ahmed Lotfy</option>
                <option value="Zahra">Zahra</option>
                <option value="Mohammed">Mohammed</option>
                <option value="Sara">Sara</option>
                <option value="Khaled">Khaled</option>
              </select>
            </div>
          </div>

          <!-- Description -->
          <div class="field">
            <label class="label">Description</label>
            <textarea v-model="form.description" class="nw-textarea" placeholder="Enter Description" rows="4"></textarea>
          </div>

          <!-- Default + Spoilage toggles -->
          <div class="nw-toggles-row">
            <div class="nw-toggle-group">
              <div class="nw-toggle-label">Default Warehouse</div>
              <div class="nw-toggle-btns">
                <button type="button" class="nw-tog-btn" :class="{ active: form.isDefault === true }" @click="form.isDefault=true">Yes</button>
                <button type="button" class="nw-tog-btn" :class="{ active: form.isDefault === false }" @click="form.isDefault=false">No</button>
              </div>
            </div>
            <div class="nw-toggle-group">
              <div class="nw-toggle-label">Spoilage Warehouse</div>
              <div class="nw-toggle-btns">
                <button type="button" class="nw-tog-btn" :class="{ active: form.isSpoilage === true }" @click="form.isSpoilage=true">Yes</button>
                <button type="button" class="nw-tog-btn" :class="{ active: form.isSpoilage === false }" @click="form.isSpoilage=false">No</button>
              </div>
            </div>
          </div>
        </div>

        <!-- Location / Map Section -->
        <div class="card nw-card">
          <div class="nw-section-hd">
            <div class="nw-section-icon teal">
              <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            </div>
            <div>
              <div class="nw-section-title">Location</div>
              <div class="nw-section-sub">Set warehouse map coordinates</div>
            </div>
          </div>
          <div class="nw-divider"></div>

          <!-- Coverage Range -->
          <div class="field">
            <label class="label">Coverage Range</label>
            <input v-model="form.coverageRange" class="control" placeholder="Enter Coverage Range" />
          </div>

          <!-- Lat / Lng -->
          <div class="nw-row2">
            <div class="field">
              <label class="label">Latitude</label>
              <input v-model="form.latitude" class="control" type="number" step="0.0001" @input="updateMapPin" />
            </div>
            <div class="field">
              <label class="label">Longitude</label>
              <input v-model="form.longitude" class="control" type="number" step="0.0001" @input="updateMapPin" />
            </div>
          </div>

          <!-- Search Address -->
          <div class="field">
            <label class="label">Search Address</label>
            <div class="nw-search-addr">
              <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.2-3.2"/></svg>
              <input v-model="searchAddr" class="nw-addr-input" placeholder="Enter address to locate on map…" @keyup.enter="geocodeAddress" />
              <button v-if="searchAddr" class="nw-addr-clear" @click="searchAddr=''" type="button">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
              </button>
            </div>
          </div>

          <!-- Map -->
          <div class="nw-map-wrap">
            <div class="nw-map" ref="mapEl">
              <!-- Static map background -->
              <img
                class="nw-map-img"
                :src="`https://maps.googleapis.com/maps/api/staticmap?center=${form.latitude},${form.longitude}&zoom=11&size=700x380&maptype=roadmap&markers=color:red%7C${form.latitude},${form.longitude}&style=feature:all|element:geometry|color:0xf5f5f5&key=`"
                alt="Map"
                @error="mapImgError=true"
              />
              <!-- Fallback: SVG map placeholder -->
              <div v-if="mapImgError" class="nw-map-fallback">
                <div class="nw-map-grid">
                  <div v-for="i in 80" :key="i" class="nw-map-cell"></div>
                </div>
                <div class="nw-map-roads">
                  <div class="nw-road nw-road-h" style="top:30%"></div>
                  <div class="nw-road nw-road-h" style="top:50%"></div>
                  <div class="nw-road nw-road-h" style="top:70%"></div>
                  <div class="nw-road nw-road-v" style="left:25%"></div>
                  <div class="nw-road nw-road-v" style="left:50%"></div>
                  <div class="nw-road nw-road-v" style="left:75%"></div>
                  <div class="nw-road nw-road-diag1"></div>
                  <div class="nw-road nw-road-diag2"></div>
                </div>
                <div class="nw-map-city-label">{{ form.city || 'Riyadh' }}</div>
                <div class="nw-map-pin" :style="pinStyle">
                  <svg viewBox="0 0 24 24" class="nw-pin-svg"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z" fill="#CF1020"/><circle cx="12" cy="9" r="2.5" fill="white"/></svg>
                </div>
                <button class="nw-map-crosshair" type="button" title="Center map" @click="centerMap">
                  <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><circle cx="12" cy="12" r="3"/><line x1="12" y1="1" x2="12" y2="5"/><line x1="12" y1="19" x2="12" y2="23"/><line x1="1" y1="12" x2="5" y2="12"/><line x1="19" y1="12" x2="23" y2="12"/></svg>
                </button>
                <div class="nw-map-attr">
                  <span class="nw-map-logo">Map</span>
                  <span>Lat: {{ Number(form.latitude).toFixed(4) }}, Lng: {{ Number(form.longitude).toFixed(4) }}</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Map action buttons -->
          <div class="nw-map-actions">
            <button class="btn ghost" type="button" @click="$router.back()">Cancel</button>
            <button class="btn pri" type="button" @click="handleSave" :disabled="saving">
              {{ saving ? 'Saving…' : 'Save' }}
            </button>
          </div>
        </div>

      </div><!-- /nw-main -->

      <!-- SIDEBAR -->
      <div class="nw-side">
        <div class="card nw-card" style="position:sticky;top:20px;">
          <div class="card-hd">
            <div class="card-t">Summary</div>
          </div>
          <div class="nw-divider" style="margin-bottom:14px;"></div>

          <div class="summary-row">
            <span class="summary-lbl">Status</span>
            <span class="status-pill active"><span class="status-dot"></span>Active</span>
          </div>
          <div class="summary-row">
            <span class="summary-lbl">Name</span>
            <span class="summary-val">{{ form.name || '—' }}</span>
          </div>
          <div class="summary-row">
            <span class="summary-lbl">City</span>
            <span class="summary-val">{{ form.city || '—' }}</span>
          </div>
          <div class="summary-row">
            <span class="summary-lbl">Country</span>
            <span class="summary-val">{{ form.country }}</span>
          </div>
          <div class="summary-row">
            <span class="summary-lbl">Default</span>
            <span class="summary-val" :style="form.isDefault ? 'color:#0AA96A' : ''">{{ form.isDefault ? 'Yes' : 'No' }}</span>
          </div>
          <div class="summary-row">
            <span class="summary-lbl">Spoilage</span>
            <span class="summary-val" :style="form.isSpoilage ? 'color:var(--red)' : ''">{{ form.isSpoilage ? 'Yes' : 'No' }}</span>
          </div>
          <div class="summary-divider"></div>
          <div class="summary-row">
            <span class="summary-lbl">Latitude</span>
            <span class="summary-val mono">{{ form.latitude }}</span>
          </div>
          <div class="summary-row">
            <span class="summary-lbl">Longitude</span>
            <span class="summary-val mono">{{ form.longitude }}</span>
          </div>
        </div>
      </div>

    </div><!-- /nw-layout -->
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { warehouses } from '../data/mock'

const route = useRoute()
const router = useRouter()

const isEdit = computed(() => route.path.includes('/edit'))
const isStarred = ref(false)
const saving = ref(false)
const saved = ref(false)
const searchAddr = ref('')
const mapImgError = ref(true) // use fallback by default (no API key)

// Form state
const form = ref({
  name: '',
  parentWarehouse: '',
  email: '',
  phone: '',
  address: '',
  city: '',
  postalCode: '',
  province: '',
  country: 'Saudi Arabia',
  users: [],
  description: '',
  isDefault: true,
  isSpoilage: false,
  latitude: 24.7136,
  longitude: 46.6753,
  coverageRange: '',
})

// Populate form from existing data when editing
onMounted(() => {
  if (isEdit.value && route.params.code) {
    const existing = warehouses.find(w => w.code === route.params.code)
    if (existing) {
      form.value = {
        name: existing.name || '',
        parentWarehouse: existing.parentWarehouse || '',
        email: existing.email || '',
        phone: existing.phone || '',
        address: existing.address || '',
        city: existing.city || '',
        postalCode: existing.postalCode || '',
        province: existing.province || '',
        country: existing.country || 'Saudi Arabia',
        users: existing.users || [],
        description: existing.description || '',
        isDefault: existing.isDefault ?? true,
        isSpoilage: existing.isSpoilage ?? false,
        latitude: existing.latitude || 24.7136,
        longitude: existing.longitude || 46.6753,
        coverageRange: existing.coverageRange || '',
      }
    }
  }
})

const otherWarehouses = computed(() =>
  warehouses.filter(w => !isEdit.value || w.code !== route.params.code)
)

// Map pin position within the fake map (percentage)
const pinStyle = computed(() => {
  const latRange = [21, 28]  // rough SA lat range
  const lngRange = [38, 50]  // rough SA lng range
  const lat = parseFloat(form.value.latitude) || 24.7136
  const lng = parseFloat(form.value.longitude) || 46.6753
  const x = ((lng - lngRange[0]) / (lngRange[1] - lngRange[0])) * 100
  const y = 100 - ((lat - latRange[0]) / (latRange[1] - latRange[0])) * 100
  return {
    left: `${Math.max(5, Math.min(95, x))}%`,
    top: `${Math.max(5, Math.min(90, y))}%`,
  }
})

function updateMapPin() { /* reactive via computed */ }

function centerMap() {
  form.value.latitude = 24.7136
  form.value.longitude = 46.6753
}

function geocodeAddress() {
  // In production this would call a geocoding API
  // For now, just show a confirmation
  alert(`In production, "${searchAddr.value}" would be geocoded to update coordinates.`)
}

async function handleSave() {
  if (!form.value.name.trim()) { alert('Name is required'); return }
  saving.value = true
  await new Promise(r => setTimeout(r, 700))
  saving.value = false
  saved.value = true
  setTimeout(() => {
    saved.value = false
    if (isEdit.value) {
      router.push('/warehouses/' + route.params.code)
    } else {
      router.push('/warehouses')
    }
  }, 1500)
}
</script>

<style scoped>
.nw-root { display:flex;flex-direction:column;gap:0; }

/* Layout */
.nw-layout { display:grid;grid-template-columns:1fr 260px;gap:16px;align-items:start;margin-top:0; }
@media (max-width:1100px) { .nw-layout { grid-template-columns:1fr; } .nw-side { display:none; } }

.nw-main { display:flex;flex-direction:column;gap:16px; }
.nw-card { padding:24px; }

/* Section Header */
.nw-section-hd { display:flex;align-items:center;gap:14px;margin-bottom:16px; }
.nw-section-icon {
  width:38px;height:38px;border-radius:11px;background:var(--blue-light);
  display:flex;align-items:center;justify-content:center;flex-shrink:0;
}
.nw-section-icon svg { width:18px;height:18px;stroke:#134F88; }
.nw-section-icon.teal { background:#EAF7F8; }
.nw-section-icon.teal svg { stroke:#49B8BF; }
.nw-section-title { font-family:var(--font-display);font-size:14px;font-weight:700;color:var(--text1); }
.nw-section-sub { font-size:11.5px;color:var(--text3);margin-top:2px; }
.nw-divider { height:1px;background:var(--border);margin:0 -24px 20px; }

/* Form fields */
.req { color:var(--red); }
.nw-row2 { display:grid;grid-template-columns:1fr 1fr;gap:14px; }
@media (max-width:700px) { .nw-row2 { grid-template-columns:1fr; } }

.nw-select-wrap { position:relative; }
.nw-select {
  width:100%;height:40px;border:1px solid var(--border);border-radius:12px;
  padding:0 36px 0 12px;font-size:13px;font-family:var(--font-body);
  background:var(--card);color:var(--text1);outline:none;appearance:none;-webkit-appearance:none;cursor:pointer;
}
.nw-select:focus { border-color:rgba(19,79,136,.45);box-shadow:0 0 0 4px rgba(19,79,136,.12); }
.nw-select[multiple] { height:auto;padding:8px 12px; }
.nw-select-arrow { position:absolute;right:10px;top:50%;transform:translateY(-50%);width:15px;height:15px;stroke:var(--text3);pointer-events:none; }

.nw-phone-wrap { display:flex;height:40px;border:1px solid var(--border);border-radius:12px;overflow:hidden;transition:border-color .15s,box-shadow .15s; }
.nw-phone-wrap:focus-within { border-color:rgba(19,79,136,.45);box-shadow:0 0 0 4px rgba(19,79,136,.12); }
.nw-phone-code { display:flex;align-items:center;gap:6px;padding:0 12px;background:#F7F9FF;border-right:1px solid var(--border);font-size:13px;font-weight:600;color:var(--text1);flex-shrink:0;white-space:nowrap; }
.nw-phone-input { flex:1;border:none;outline:none;padding:0 12px;font-family:var(--font-body);font-size:13px;color:var(--text1);background:transparent; }

.nw-textarea { width:100%;border:1px solid var(--border);border-radius:12px;padding:10px 12px;font-family:var(--font-body);font-size:13px;color:var(--text1);resize:vertical;outline:none;background:var(--card);box-sizing:border-box;transition:border-color .15s,box-shadow .15s; }
.nw-textarea:focus { border-color:rgba(19,79,136,.45);box-shadow:0 0 0 4px rgba(19,79,136,.12); }

/* Toggles */
.nw-toggles-row { display:flex;gap:32px;flex-wrap:wrap;padding-top:8px; }
.nw-toggle-group { display:flex;flex-direction:column;gap:8px; }
.nw-toggle-label { font-size:11px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--text3); }
.nw-toggle-btns { display:flex;border-radius:10px;overflow:hidden;border:1.5px solid var(--border); }
.nw-tog-btn {
  padding:7px 20px;font-size:13px;font-weight:600;border:none;background:var(--bg);
  color:var(--text2);cursor:pointer;transition:all .15s;
}
.nw-tog-btn + .nw-tog-btn { border-left:1.5px solid var(--border); }
.nw-tog-btn.active { background:#134F88;color:#fff; }

/* Location search */
.nw-search-addr { display:flex;align-items:center;gap:8px;height:40px;border:1px solid var(--border);border-radius:12px;padding:0 12px;background:var(--card);transition:border-color .15s,box-shadow .15s; }
.nw-search-addr:focus-within { border-color:rgba(19,79,136,.45);box-shadow:0 0 0 4px rgba(19,79,136,.12); }
.nw-search-addr > svg { width:14px;height:14px;stroke:var(--text3);flex-shrink:0; }
.nw-addr-input { flex:1;border:none;outline:none;font-family:var(--font-body);font-size:13px;color:var(--text1);background:transparent; }
.nw-addr-input::placeholder { color:var(--text3); }
.nw-addr-clear { background:none;border:none;cursor:pointer;padding:2px;display:flex;align-items:center;color:var(--text3);border-radius:4px; }
.nw-addr-clear:hover { color:var(--text1); }
.nw-addr-clear svg { width:13px;height:13px;stroke:currentColor; }

/* Map */
.nw-map-wrap { margin:0 -24px;position:relative;height:380px;overflow:hidden;background:#e8eaed; }
.nw-map { width:100%;height:100%;position:relative;overflow:hidden; }
.nw-map-img { width:100%;height:100%;object-fit:cover;display:block; }

/* Fallback map */
.nw-map-fallback { position:absolute;inset:0;background:#e8ead0;overflow:hidden; }
.nw-map-grid { display:grid;grid-template-columns:repeat(10,1fr);grid-template-rows:repeat(8,1fr);position:absolute;inset:0; }
.nw-map-cell { border:0.5px solid rgba(200,200,170,.4); }
.nw-map-roads { position:absolute;inset:0;pointer-events:none; }
.nw-road { position:absolute;background:rgba(255,255,255,.7); }
.nw-road-h { left:0;right:0;height:3px; }
.nw-road-v { top:0;bottom:0;width:3px; }
.nw-road-diag1 { top:0;left:0;width:140%;height:3px;background:rgba(200,200,170,.8);transform:rotate(30deg);transform-origin:top left; }
.nw-road-diag2 { top:0;right:0;width:140%;height:3px;background:rgba(200,200,170,.8);transform:rotate(-20deg);transform-origin:top right; }
.nw-map-city-label { position:absolute;top:50%;left:50%;transform:translate(-50%,-60%);font-family:var(--font-display);font-size:18px;font-weight:700;color:#555;white-space:nowrap;pointer-events:none; }
.nw-map-pin { position:absolute;transform:translate(-50%,-100%);transition:left .3s,top .3s; }
.nw-pin-svg { width:32px;height:40px;filter:drop-shadow(0 3px 6px rgba(0,0,0,.3)); }
.nw-map-crosshair {
  position:absolute;bottom:12px;right:12px;width:34px;height:34px;
  background:rgba(255,255,255,.9);border:1px solid rgba(0,0,0,.12);
  border-radius:4px;display:flex;align-items:center;justify-content:center;cursor:pointer;
}
.nw-map-crosshair svg { width:18px;height:18px;stroke:#555; }
.nw-map-attr { position:absolute;bottom:0;left:0;right:0;padding:4px 8px;display:flex;align-items:center;justify-content:space-between;background:rgba(255,255,255,.85);font-size:10px;color:#555; }
.nw-map-logo { font-weight:700;color:#4285F4;margin-right:8px; }

.nw-map-actions { display:flex;align-items:center;justify-content:flex-end;gap:10px;padding-top:16px; }

/* Sidebar summary */
.summary-row { display:flex;align-items:center;justify-content:space-between;padding:8px 0;border-bottom:1px solid #F2F4FC;gap:8px; }
.summary-row:last-child { border:none; }
.summary-lbl { font-size:12px;color:var(--text3); }
.summary-val { font-size:13px;font-weight:600;color:var(--text1);text-align:end; }
.summary-val.mono { font-family:var(--font-mono);font-weight:500; }
.summary-divider { height:1px;background:var(--border);margin:8px 0; }
.status-pill { display:inline-flex;align-items:center;gap:6px;padding:4px 10px;border-radius:20px;font-size:12px;font-weight:700; }
.status-pill.active { background:#E3FDF5;color:#0AA96A; }
.status-dot { width:6px;height:6px;border-radius:50%;background:#0AA96A; }

/* Star button */
.nw-star-btn { background:none;border:none;cursor:pointer;padding:2px;border-radius:6px;transition:transform .15s; }
.nw-star-btn:hover { transform:scale(1.2); }
.nw-star-btn svg { width:18px;height:18px;display:block; }

/* Spinner */
.spin { animation:spin 0.8s linear infinite; }
@keyframes spin { to { transform:rotate(360deg); } }

/* Save banner */
.save-banner { position:fixed;bottom:24px;inset-inline-end:24px;z-index:500;display:flex;align-items:center;gap:8px;background:linear-gradient(135deg,#134F88,#1A6BAD);color:#fff;padding:12px 20px;border-radius:12px;font-size:13px;font-weight:600;box-shadow:0 8px 24px rgba(19,79,136,.3); }
.save-banner svg { width:16px;height:16px;stroke:#fff; }
.fade-enter-active,.fade-leave-active { transition:all .3s cubic-bezier(.22,1,.36,1); }
.fade-enter-from { opacity:0;transform:translateY(10px); }
.fade-leave-to { opacity:0;transform:translateY(10px); }
</style>
