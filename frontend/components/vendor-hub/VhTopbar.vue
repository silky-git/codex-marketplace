<template>
    <header class="vh-topbar">
        <!-- Logo area + hamburger -->
        <div class="vh-tb-logo-area">
            <button
                class="vh-hamburger"
                :aria-label="$t('hub.toggleSidebar')"
                @click="$emit('toggle-sidebar')"
            >
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                    <path d="M4 6h16M4 12h16M4 18h16" stroke-linecap="round" />
                </svg>
            </button>

            <!-- Logo icon -->
            <div class="vh-s-logo" aria-hidden="true">
                <svg viewBox="0 0 38 38" fill="none">
                    <path
                        d="M23 4L28 4L28 11L14 19L10 19L10 12Z"
                        fill="white"
                        opacity=".95"
                    />
                    <path
                        d="M23 4L28 4L19 11L15 11Z"
                        fill="white"
                        opacity=".65"
                    />
                    <path
                        d="M28 11L28 19L10 19L10 13L23 13Z"
                        fill="white"
                        opacity=".82"
                    />
                    <path d="M10 19L28 19L28 26L15 34L10 34Z" fill="#11E3AB" />
                    <path
                        d="M10 19L28 19L19 26L15 26Z"
                        fill="#0CC99A"
                        opacity=".65"
                    />
                    <path
                        d="M10 27L19 25L28 25L28 34L15 34Z"
                        fill="#11E3AB"
                        opacity=".82"
                    />
                </svg>
            </div>
            <span class="vh-tb-brand">Vendor <span>Hub</span></span>
        </div>

        <!-- Middle: greeting -->
        <div class="vh-tb-middle">
            <span class="vh-tb-greeting">{{ $t('hub.goodMorning') }}</span>
            <span class="vh-tb-name">{{ userName }}</span>
        </div>

        <!-- Right: search + actions -->
        <div class="vh-tb-right">
            <div class="vh-tb-search" role="search">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                    <circle cx="11" cy="11" r="8" />
                    <path d="M21 21l-4.35-4.35" />
                </svg>
                <input
                    :placeholder="$t('hub.search')"
                    :aria-label="$t('hub.search')"
                    readonly
                />
            </div>

            <div class="vh-tb-actions">
                <!-- Notifications -->
                <button
                    class="vh-tb-btn"
                    type="button"
                    :aria-label="$t('hub.notifications')"
                >
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                        <path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9" />
                        <path d="M13.73 21a2 2 0 01-3.46 0" />
                    </svg>
                    <div class="vh-tb-pip" aria-hidden="true"></div>
                </button>

                <!-- Date -->
                <div class="vh-tb-date">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                        <rect x="3" y="4" width="18" height="18" rx="2" />
                        <line x1="16" y1="2" x2="16" y2="6" />
                        <line x1="8" y1="2" x2="8" y2="6" />
                        <line x1="3" y1="10" x2="21" y2="10" />
                    </svg>
                    {{ currentDate }}
                </div>

                <!-- Language toggle -->
                <button
                    class="vh-tb-lang-btn"
                    type="button"
                    :aria-label="$t('hub.toggleLang')"
                    @click="toggleLang"
                >
                    {{ $i18n.locale === 'ar' ? 'EN' : 'عربي' }}
                </button>

                <!-- Back to store -->
                <nuxt-link
                    class="vh-tb-back-btn"
                    :to="localePath('/')"
                    :title="$t('hub.backToStore')"
                >
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                        <path d="M19 12H5M12 19l-7-7 7-7" />
                    </svg>
                    <span class="vh-tb-back-label">{{
                        $t('hub.backToStore')
                    }}</span>
                </nuxt-link>

                <!-- User avatar -->
                <div class="vh-tb-av" :title="userName" aria-hidden="true">
                    {{ userInitials }}
                </div>
            </div>
        </div>
    </header>
</template>

<script>
export default {
    name: 'VhTopbar',
    computed: {
        userName() {
            if (process.client) {
                return localStorage.getItem('name') || 'Vendor';
            }
            return 'Vendor';
        },
        userInitials() {
            const name = this.userName;
            const parts = name.trim().split(' ');
            if (parts.length >= 2) {
                return (parts[0][0] + parts[1][0]).toUpperCase();
            }
            return name.slice(0, 2).toUpperCase();
        },
        currentDate() {
            const now = new Date();
            return now.toLocaleDateString(
                this.$i18n.locale === 'ar' ? 'ar-SA' : 'en-GB',
                { year: 'numeric', month: 'short', day: 'numeric' }
            );
        }
    },
    methods: {
        toggleLang() {
            const newLocale = this.$i18n.locale === 'ar' ? 'en' : 'ar';
            const langMap = { en: 'en-GB', ar: 'ar-SA' };
            this.$i18n.locale = newLocale;
            localStorage.setItem('lang', langMap[newLocale] || 'en-GB');
            window.location.reload();
        }
    }
};
</script>
