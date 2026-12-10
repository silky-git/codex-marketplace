<template>
    <main class="page">
        <div class="container-index">
            <h1 class="page__title">{{ $t('vendors') }}</h1>
            <p class="page__sub">
                {{
                    $i18n.locale === 'ar'
                        ? 'استعرض الموردين مع مؤشرات واضحة للحد الأدنى وزمن الرد.'
                        : 'Browse suppliers with clear min order and response time signals.'
                }}
            </p>

            <div v-if="!loading && vendors.length" class="grid grid--vendors">
                <silky-vendor-card
                    v-for="vendor in vendors"
                    :key="vendor.id"
                    :vendor="vendor"
                />
            </div>

            <div v-else-if="!loading && !vendors.length" class="card">
                <div class="empty">
                    <div class="empty__icon">∅</div>
                    <div
                        style="font-weight:900;color:var(--text);margin-bottom:6px;"
                    >
                        {{ $t('emptyTitle') }}
                    </div>
                    <div>{{ $t('emptyHint') }}</div>
                </div>
            </div>

            <div
                v-else
                style="display:flex;justify-content:center;align-items:center;min-height:400px;"
            >
                <div
                    class="spinner-border"
                    role="status"
                    style="width:3rem;height:3rem;"
                >
                    <span class="sr-only">Loading...</span>
                </div>
            </div>
        </div>
    </main>
</template>
<script>
import SilkyVendorCard from '~/components/silky/VendorCard';
import Repository, {
    baseUrl,
    publicApiUrl
} from '~/repositories/repository.js';

export default {
    components: {
        SilkyVendorCard
    },
    data: function() {
        return {
            vendors: [],
            loading: false
        };
    },
    computed: {},
    created: function() {
        this.getVendors();
    },
    methods: {
        getVendors() {
            this.loading = true;
            Repository.get(`${publicApiUrl}/api/marketplace/vendors`)
                .then(response => {
                    this.vendors = response.data.data.vendors;
                })
                .catch(error => ({ error: JSON.stringify(error) }))
                .finally(() => {
                    this.loading = false;
                });
        }
    }
};
</script>
<style scoped>
.page {
    padding: 24px 0 72px;
}
</style>
