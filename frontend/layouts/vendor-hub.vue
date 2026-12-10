<template>
    <div
        class="vh-app"
        :dir="$dir()"
        :class="[$i18n.locale === 'ar' ? 'vh-rtl arabic-font' : 'english-font']"
    >
        <HeaderBar />

        <!-- Mobile-only sub-bar: sidebar toggle -->
        <div class="vh-mobile-bar">
            <button
                class="vh-mobile-toggle"
                :aria-label="$t('hub.toggleSidebar')"
                @click="sidebarOpen = !sidebarOpen"
            >
                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke-width="1.8"
                    stroke="currentColor"
                >
                    <path d="M4 6h16M4 12h16M4 18h16" stroke-linecap="round" />
                </svg>
            </button>
            <span class="vh-mobile-label">{{ $t('hub.dashboardTitle') }}</span>
        </div>

        <div class="vh-layout">
            <VhSidebar
                :sidebar-open="sidebarOpen"
                @navigate="sidebarOpen = false"
            />
            <main class="vh-main">
                <nuxt />
            </main>
        </div>

        <!-- Mobile overlay -->
        <transition name="vh-fade">
            <div
                v-if="sidebarOpen"
                class="vh-overlay"
                aria-hidden="true"
                @click="sidebarOpen = false"
            ></div>
        </transition>
    </div>
</template>

<script>
import { mapGetters, mapActions } from 'vuex';
import HeaderBar from '~/components/silky/HeaderBar.vue';
import VhSidebar from '~/components/vendor-hub/VhSidebar.vue';

export default {
    name: 'VendorHubLayout',
    middleware: ['route', 'locale-sync', 'vendor-auth'],
    components: { HeaderBar, VhSidebar },
    data() {
        return {
            sidebarOpen: false,
            profileLoaded: false
        };
    },
    computed: {
        ...mapGetters('home', ['getProfile']),
        userId() {
            if (process.client) {
                return localStorage.getItem('userID');
            }
            return null;
        },
        isVendor() {
            if (process.client) {
                return localStorage.getItem('companyType') === 'vendor';
            }
            return false;
        }
    },
    created() {
        // Fetch vendor profile data when layout is created
        console.log('🏗️ VendorHub Layout created, userId:', this.userId);
        if (this.userId && !this.profileLoaded) {
            console.log('📡 Fetching vendor profile...');
            this.fetchProfile(this.userId)
                .then(() => {
                    this.profileLoaded = true;
                    console.log('✅ Profile loaded:', this.getProfile);
                    console.log('🏢 Company ID:', this.getProfile?.company?.id);
                })
                .catch(error => {
                    console.error('❌ Error fetching vendor profile:', error);
                });
        } else {
            console.warn('⚠️ No userId or profile already loaded');
        }
    },
    mounted() {
        // Add body class so we can scope overflow-x:clip to this layout only
        if (process.client) {
            document.body.classList.add('vh-body');
        }
    },
    beforeDestroy() {
        if (process.client) {
            document.body.classList.remove('vh-body');
        }
    },
    methods: {
        ...mapActions('home', ['fetchProfile'])
    }
};
</script>

<style>
/* ============================================================
   VendorHub Dashboard — Global Styles (all prefixed with vh-)
   ============================================================ */

/* ---------- Design tokens ---------- */
.vh-app {
    /* Brand palette — mirrors _silky-theme.scss */
    --vh-blue: #29265f; /* brand-blue-900 / primary */
    --vh-blue-light: #eeeef6; /* light tint of primary */
    --vh-blue-mid: #3e3c6f; /* brand-blue-800 */
    --vh-red: #ef4444; /* --danger */
    --vh-mint: #10cdab; /* brand-teal-500 */
    --vh-teal: #0fb99b; /* brand-teal-600 */
    --vh-teal-blue: #0aa389; /* brand-teal-700 */
    --vh-red-bg: #fef2f2;
    --vh-green-bg: #e4fbf6; /* matches tag.verified in silky */
    --vh-bg: #f8fafc; /* --bg */
    --vh-card: #ffffff; /* --surface */
    --vh-border: #e5e7eb; /* --border */
    --vh-text1: #111827; /* --text */
    --vh-text2: #6b7280; /* --sub */
    --vh-text3: #9ca3af; /* muted sub */
    --vh-sw: 228px;
    --vh-r: 14px;

    /* Sidebar positioning — must match HeaderBar.vue responsive heights */
    --vh-header-h: 52px; /* HeaderBar default (mobile-xs) */
    --vh-mobile-bar-h: 44px; /* sub-bar shown on mobile only  */
    --vh-sidebar-top: calc(var(--vh-header-h) + var(--vh-mobile-bar-h));
    --vh-shadow-sm: 0 1px 3px rgba(41, 38, 95, 0.06),
        0 4px 14px rgba(41, 38, 95, 0.04);
    --vh-shadow-md: 0 2px 8px rgba(41, 38, 95, 0.08),
        0 8px 24px rgba(41, 38, 95, 0.06);

    min-height: 100vh;
    background: var(--vh-bg);
    color: var(--vh-text1);
    font-size: 13.5px;
    line-height: 1.5;
    -webkit-font-smoothing: antialiased;
}

.vh-app.english-font {
    font-family: 'DM Sans', 'Inter', system-ui, sans-serif;
}
.vh-app.vh-rtl {
    font-family: 'Tajawal', 'Cairo', system-ui, sans-serif;
}

/* ---------- Keyframes ---------- */
@keyframes vhFadeUp {
    from {
        opacity: 0;
        transform: translateY(14px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
@keyframes vhPulse {
    0%,
    100% {
        opacity: 1;
    }
    50% {
        opacity: 0.5;
    }
}
@keyframes vhGradShift {
    0% {
        background-position: 0% 50%;
    }
    50% {
        background-position: 100% 50%;
    }
    100% {
        background-position: 0% 50%;
    }
}

.vh-a1 {
    animation: vhFadeUp 0.5s cubic-bezier(0.22, 1, 0.36, 1) 0.05s both;
}
.vh-a2 {
    animation: vhFadeUp 0.5s cubic-bezier(0.22, 1, 0.36, 1) 0.12s both;
}
.vh-a3 {
    animation: vhFadeUp 0.5s cubic-bezier(0.22, 1, 0.36, 1) 0.19s both;
}
.vh-a4 {
    animation: vhFadeUp 0.5s cubic-bezier(0.22, 1, 0.36, 1) 0.26s both;
}

/* ---- Fade transition (overlay) ---- */
.vh-fade-enter-active,
.vh-fade-leave-active {
    transition: opacity 0.2s;
}
.vh-fade-enter,
.vh-fade-leave-to {
    opacity: 0;
}

/* ---------- Layout shell ---------- */

/*
 * Override global _base.scss  →  body / #__layout { overflow-x: hidden }
 * Setting overflow-x to hidden implicitly turns overflow-y into auto,
 * creating a scroll container that breaks position:sticky for every
 * descendant.  Using "clip" prevents horizontal overflow WITHOUT
 * establishing a new scroll context, so sticky elements work.
 */
body.vh-body {
    overflow-x: clip;
}
#__layout {
    overflow-x: clip;
}

.vh-layout {
    display: flex;
    min-height: 100vh;
}
.vh-main {
    flex: 1;
    padding: 24px 28px 56px;
    margin-left: var(--vh-sw);
    margin-right: 0;
    min-width: 0;
}

/* RTL: main content has margin on the right (where the sidebar is) */
[dir='rtl'] .vh-main {
    margin-left: 0;
    margin-right: var(--vh-sw);
}

/* ---------- Mobile overlay ---------- */
.vh-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.4);
    z-index: 199;
    cursor: pointer;
}

/* ==========================================================
   MOBILE SUB-BAR  (sidebar toggle, visible on mobile only)
   ========================================================== */
.vh-mobile-bar {
    display: none; /* hidden on desktop, shown via media query below */
    position: sticky;
    top: var(--vh-header-h);
    z-index: 150;
    height: var(--vh-mobile-bar-h);
    background: #29265f;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    align-items: center;
    gap: 10px;
    padding: 0 14px;
}
.vh-mobile-toggle {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border-radius: 8px;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: #fff;
    cursor: pointer;
    flex-shrink: 0;
    transition: background 0.2s;
}
.vh-mobile-toggle:hover {
    background: rgba(255, 255, 255, 0.22);
}
.vh-mobile-toggle svg {
    width: 16px;
    height: 16px;
}
.vh-mobile-label {
    font-size: 13px;
    font-weight: 600;
    color: rgba(255, 255, 255, 0.9);
    letter-spacing: 0.01em;
}

/* Responsive header-height tokens — must mirror HeaderBar.vue breakpoints */
@media (min-width: 480px) {
    .vh-app {
        --vh-header-h: 56px;
    }
}
@media (min-width: 768px) {
    /* Hide the mobile sub-bar and clear its height from the sidebar offset */
    .vh-mobile-bar {
        display: none !important;
    }
    .vh-app {
        --vh-header-h: 64px;
        --vh-mobile-bar-h: 0px;
        --vh-sidebar-top: var(--vh-header-h);
    }
}
@media (min-width: 992px) {
    .vh-app {
        --vh-header-h: 85px;
    }
}

/* ==========================================================
   SIDEBAR
   ========================================================== */
.vh-sidebar {
    width: var(--vh-sw);
    flex-shrink: 0;
    position: fixed;
    top: var(--vh-sidebar-top);
    left: 0;
    right: auto;
    height: calc(100vh - var(--vh-sidebar-top));
    background: var(--vh-card);
    border-inline-end: 1px solid var(--vh-border);
    display: flex;
    flex-direction: column;
    overflow-y: auto;
    scrollbar-width: none;
    z-index: 200;
    transition: transform 0.25s ease;
}

/* RTL: sidebar moves to the right */
[dir='rtl'] .vh-sidebar {
    left: auto;
    right: 0;
}
.vh-sidebar::-webkit-scrollbar {
    display: none;
}

.vh-sb-section {
    padding: 16px 10px 5px;
}
.vh-sb-lbl {
    font-size: 9.5px;
    font-weight: 700;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--vh-text3);
    padding: 0 10px;
    margin-bottom: 7px;
}

/* Nav items */
.vh-ni {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 9px 10px;
    border-radius: 10px;
    color: var(--vh-text2);
    cursor: pointer;
    transition: all 0.18s;
    font-size: 13px;
    font-weight: 500;
    margin-bottom: 1px;
    position: relative;
    text-decoration: none;
}
.vh-ni:hover {
    background: #f3f4f6;
    color: var(--vh-text1);
}
.vh-ni svg {
    width: 15px;
    height: 15px;
    stroke: var(--vh-text3);
    stroke-width: 1.8;
    flex-shrink: 0;
    transition: stroke 0.18s;
}

/* Active state */
.vh-ni.act {
    background: linear-gradient(135deg, #29265f 0%, #3e3c6f 100%);
    color: #fff;
    font-weight: 600;
    box-shadow: 0 4px 14px rgba(41, 38, 95, 0.3);
}
.vh-ni.act svg {
    stroke: #fff;
}
.vh-ni.act::before {
    content: '';
    position: absolute;
    inset-inline-start: 0;
    top: 50%;
    transform: translateY(-50%);
    width: 3px;
    height: 60%;
    background: var(--vh-mint);
    border-radius: 0 3px 3px 0;
}
[dir='rtl'] .vh-ni.act::before {
    border-radius: 3px 0 0 3px;
}

/* Disabled / coming soon */
.vh-ni--disabled {
    opacity: 0.5;
    cursor: not-allowed;
    pointer-events: none;
}

/* Soon tag */
.vh-soon-tag {
    margin-inline-start: auto;
    font-size: 9px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: var(--vh-text3);
    background: var(--vh-bg);
    border: 1px solid var(--vh-border);
    border-radius: 999px;
    padding: 2px 7px;
    white-space: nowrap;
}

.vh-sb-divider {
    height: 1px;
    background: var(--vh-border);
    margin: 4px 10px;
}

/* Sidebar footer */
.vh-sb-foot {
    margin-top: auto;
    padding: 12px 10px;
    border-top: 1px solid var(--vh-border);
}
.vh-sb-user {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px;
    border-radius: 11px;
    cursor: pointer;
    transition: background 0.15s;
}
.vh-sb-user:hover {
    background: var(--vh-bg);
}
.vh-sb-av {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    flex-shrink: 0;
    background: linear-gradient(135deg, #29265f, var(--vh-teal-blue));
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    color: #fff;
    font-size: 12px;
    border: 2px solid rgba(41, 38, 95, 0.15);
}
.vh-sb-user-info {
    flex: 1;
    min-width: 0;
}
.vh-sb-uname {
    font-size: 13px;
    font-weight: 600;
    color: var(--vh-text1);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.vh-sb-urole {
    font-size: 11px;
    color: var(--vh-text3);
    margin-top: 1px;
}
.vh-online-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--vh-mint);
    flex-shrink: 0;
    margin-inline-start: auto;
    box-shadow: 0 0 0 2px rgba(17, 227, 171, 0.25);
}

/* ==========================================================
   PAGE CONTENT UTILITIES
   ========================================================== */

/* Gradient accent bar */
.vh-grad-bar {
    height: 3px;
    border-radius: 3px;
    margin-bottom: 20px;
    background: linear-gradient(
        90deg,
        var(--vh-blue),
        var(--vh-blue-mid),
        var(--vh-teal-blue),
        var(--vh-teal),
        var(--vh-mint)
    );
    opacity: 0.7;
}

/* Page header */
.vh-ph {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
    gap: 12px;
    flex-wrap: wrap;
}
.vh-ph-title {
    font-size: 20px;
    font-weight: 700;
    color: var(--vh-text1);
    letter-spacing: -0.02em;
    text-align: start;
}
.vh-ph-sub {
    font-size: 12px;
    color: var(--vh-text3);
    margin-top: 3px;
    text-align: start;
}

/* Card */
.vh-card {
    background: var(--vh-card);
    border-radius: var(--vh-r);
    border: 1px solid var(--vh-border);
    padding: 22px;
    box-shadow: var(--vh-shadow-sm);
    transition: box-shadow 0.2s;
}
.vh-card:hover {
    box-shadow: var(--vh-shadow-md);
}

/* Buttons */
.vh-btn {
    height: 38px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 0 16px;
    border-radius: 12px;
    border: 1px solid var(--vh-border);
    background: #fff;
    color: var(--vh-text2);
    font-weight: 700;
    font-size: 13px;
    cursor: pointer;
    box-shadow: var(--vh-shadow-sm);
    text-decoration: none;
    transition: all 0.2s;
    white-space: nowrap;
    font-family: inherit;
}
.vh-btn:hover {
    box-shadow: var(--vh-shadow-md);
    transform: translateY(-1px);
}
.vh-btn svg {
    width: 14px;
    height: 14px;
    stroke: currentColor;
    stroke-width: 1.9;
}
.vh-btn.pri {
    border-color: rgba(41, 38, 95, 0.35);
    background: linear-gradient(135deg, #29265f 0%, #3e3c6f 100%);
    color: #fff;
}
.vh-btn.pri:hover {
    filter: brightness(1.05);
}
.vh-btn.ghost {
    background: #f3f4f6;
}

/* Toolbar */
.vh-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 16px;
}
.vh-tool-left,
.vh-tool-right {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

/* Search box */
.vh-search-box {
    display: flex;
    align-items: center;
    gap: 9px;
    background: #fff;
    border: 1px solid var(--vh-border);
    border-radius: 12px;
    padding: 9px 13px;
    min-width: 220px;
    box-shadow: var(--vh-shadow-sm);
    transition: all 0.2s;
}
.vh-search-box:focus-within {
    border-color: rgba(41, 38, 95, 0.4);
    box-shadow: 0 0 0 4px rgba(41, 38, 95, 0.08);
}
.vh-search-box svg {
    width: 14px;
    height: 14px;
    stroke: var(--vh-text3);
    stroke-width: 1.8;
    flex-shrink: 0;
}
.vh-search-box input {
    width: 100%;
    border: none;
    outline: none;
    font-size: 13px;
    background: transparent;
    color: var(--vh-text1);
    font-family: inherit;
}
.vh-search-box input::placeholder {
    color: var(--vh-text3);
}

/* Status select */
.vh-sel {
    height: 38px;
    padding: 0 12px;
    border-radius: 12px;
    border: 1px solid var(--vh-border);
    background: #fff;
    font-family: inherit;
    font-size: 13px;
    color: var(--vh-text2);
    box-shadow: var(--vh-shadow-sm);
    outline: none;
    cursor: pointer;
}
.vh-sel:focus {
    border-color: rgba(41, 38, 95, 0.45);
    box-shadow: 0 0 0 4px rgba(41, 38, 95, 0.1);
}

/* Count chip */
.vh-chip {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    border: 1px solid var(--vh-border);
    background: #fff;
    border-radius: 999px;
    padding: 7px 12px;
    font-size: 12px;
    color: var(--vh-text2);
}
.vh-chip .dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: var(--vh-mint);
}

/* Table */
.vh-tbl-wrap {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}
.vh-tbl-wrap table {
    width: 100%;
    border-collapse: collapse;
    min-width: 560px;
}
.vh-tbl-wrap th {
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--vh-text3);
    padding: 0 0 13px;
    text-align: start;
    border-bottom: 2px solid var(--vh-border);
    white-space: nowrap;
}
/* Non-first headers and data cells: end-aligned in LTR (right), overridden to right in RTL below */
.vh-tbl-wrap th:not(:first-child),
.vh-tbl-wrap td:not(:first-child) {
    text-align: end;
}
.vh-tbl-wrap td {
    padding: 12px 0;
    border-bottom: 1px solid #f3f4f6;
    font-size: 13px;
    vertical-align: middle;
    text-align: start; /* baseline: first-column cells align to inline-start (right in RTL) */
}
.vh-tbl-wrap tr:last-child td {
    border-bottom: none;
}
.vh-tbl-wrap tr:hover td {
    background: #f8fafc;
}

/* Product cell */
.vh-pc {
    display: flex;
    align-items: center;
    gap: 11px;
}
.vh-pic {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
    background: var(--vh-blue-light);
}
.vh-pnm {
    font-size: 13px;
    font-weight: 600;
    color: var(--vh-text1);
}
.vh-psk {
    font-size: 11px;
    color: var(--vh-text3);
    margin-top: 1px;
    font-family: 'DM Mono', 'Courier New', monospace;
}

/* Status badge */
.vh-tg {
    display: inline-flex;
    align-items: center;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}
.vh-tg.up {
    background: #d1fae5;
    color: #065f46;
}
.vh-tg.neu {
    background: #f3f4f6;
    color: #29265f;
}

/* Row actions */
.vh-row-actions {
    display: flex;
    justify-content: flex-end;
    gap: 6px;
}
.vh-icon-btn {
    width: 32px;
    height: 32px;
    border-radius: 9px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 1px solid var(--vh-border);
    background: #fff;
    color: var(--vh-text2);
    cursor: pointer;
    transition: background 0.2s;
}
.vh-icon-btn:hover {
    background: #f8fafc;
    color: var(--vh-blue);
}
.vh-icon-btn svg {
    width: 14px;
    height: 14px;
    stroke: currentColor;
    stroke-width: 1.8;
}

/* Dashboard welcome card */
.vh-welcome-card {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    padding: 48px 32px;
    margin-bottom: 20px;
}
.vh-welcome-icon {
    font-size: 56px;
    margin-bottom: 16px;
    line-height: 1;
}
.vh-welcome-title {
    font-size: 22px;
    font-weight: 700;
    color: var(--vh-text1);
    margin-bottom: 8px;
    letter-spacing: -0.02em;
}
.vh-welcome-sub {
    font-size: 14px;
    color: var(--vh-text2);
    margin-bottom: 24px;
    max-width: 420px;
    line-height: 1.6;
}

/* Quick stats grid */
.vh-quick-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
}
.vh-quick-card {
    background: var(--vh-card);
    border: 1px solid var(--vh-border);
    border-radius: var(--vh-r);
    padding: 22px 18px;
    text-align: center;
    box-shadow: var(--vh-shadow-sm);
    transition: all 0.25s;
}
.vh-quick-card:hover {
    box-shadow: var(--vh-shadow-md);
    transform: translateY(-3px);
}
.vh-quick-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    margin: 0 auto 12px;
}
.vh-quick-label {
    font-size: 13px;
    font-weight: 600;
    color: var(--vh-text1);
    margin-bottom: 6px;
}
.vh-quick-soon {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: var(--vh-text3);
    background: var(--vh-bg);
    border: 1px solid var(--vh-border);
    border-radius: 999px;
    padding: 3px 10px;
    display: inline-block;
}

/* No results row */
.vh-tbl-wrap .vh-empty-row td {
    text-align: center !important;
    padding: 40px 0;
    color: var(--vh-text3);
    font-size: 14px;
}

/* ==========================================================
   RESPONSIVE
   ========================================================== */
@media (max-width: 1100px) {
    .vh-quick-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

/* Show mobile sub-bar below HeaderBar on mobile */
@media (max-width: 767px) {
    .vh-mobile-bar {
        display: flex;
    }

    /* Sidebar slides out on mobile */
    .vh-sidebar {
        transform: translateX(-110%);
        box-shadow: 0 10px 30px rgba(41, 38, 95, 0.1);
    }
    [dir='rtl'] .vh-sidebar {
        transform: translateX(110%);
    }
    .vh-sidebar.open {
        transform: translateX(0);
    }

    /* Main content fills full width on mobile */
    .vh-main {
        margin-left: 0 !important;
        margin-right: 0 !important;
        padding: 16px;
    }
}

@media (max-width: 600px) {
    .vh-quick-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }
    .vh-ph {
        flex-direction: column;
        align-items: flex-start;
    }
    .vh-search-box {
        min-width: 0;
        flex: 1;
    }
    .vh-toolbar {
        flex-direction: column;
        align-items: stretch;
    }
    .vh-tool-left {
        flex-wrap: wrap;
    }
    .vh-welcome-card {
        padding: 32px 16px;
    }
    .vh-welcome-icon {
        font-size: 42px;
    }
    .vh-welcome-title {
        font-size: 18px;
    }
    .vh-tb-actions {
        gap: 5px;
    }
}

@media (max-width: 400px) {
    .vh-quick-grid {
        grid-template-columns: 1fr 1fr;
    }
}

/* ==========================================================
   RTL OVERRIDES  — all logical-property gaps & directional
   elements that CSS can't flip automatically
   ========================================================== */

/* Back-navigation arrows: scaleX(-1) in RTL so they point →  */
[dir='rtl'] .vh-back-icon {
    transform: scaleX(-1);
}

/* Pagination prev/next chevrons */
[dir='rtl'] .vh-pg-btn.prev svg,
[dir='rtl'] .vh-pg-btn.next svg {
    transform: scaleX(-1);
}

/* Toggle-button group separator: swap the border side */
[dir='rtl'] .wf-toggle-btn + .wf-toggle-btn {
    border-left: none;
    border-right: 1px solid #e5e7eb;
}

/* Capacity-bar fill: always grow from the inline-start edge */
[dir='rtl'] .wh-cap-bar {
    direction: ltr; /* keep fill LTR inside RTL layout */
}

/* Select element: account for arrow position in RTL */
[dir='rtl'] .vh-sel {
    padding-inline-start: 12px;
    padding-inline-end: 28px;
    direction: rtl;
}

/* Page header titles */
[dir='rtl'] .vh-ph-title,
[dir='rtl'] .vh-ph-sub {
    text-align: right;
}

/* Table — mirror the LTR pattern (first col = start, rest = end).
   RTL: first-child → right, non-first-child → left.
   letter-spacing: 0 on th so Arabic connected script renders correctly. */
[dir='rtl'] .vh-tbl-wrap th {
    text-align: right;
    letter-spacing: 0;
}
[dir='rtl'] .vh-tbl-wrap th:not(:first-child) {
    text-align: left;
}
[dir='rtl'] .vh-tbl-wrap td {
    text-align: right;
}
[dir='rtl'] .vh-tbl-wrap td:not(:first-child) {
    text-align: left;
}
</style>
