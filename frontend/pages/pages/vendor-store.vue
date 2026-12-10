<template>
    <main class="page">
        <div class="container-index">
            <div v-if="vendor" class="card">
                <div
                    class="card__pad"
                    style="display:flex;gap:14px;align-items:center;justify-content:space-between;flex-wrap:wrap;"
                >
                    <div style="display:flex;gap:12px;align-items:center;">
                        <div
                            class="vendor-avatar"
                            v-if="!vendor.image && !vendor.picture"
                        >
                            <span class="vendor-avatar__initial">{{
                                (vendor.name || 'V').slice(0, 1).toUpperCase()
                            }}</span>
                        </div>
                        <div class="vendor-avatar-img" v-else>
                            <img
                                :src="vendor.image || vendor.picture"
                                :alt="vendor.name"
                            />
                        </div>
                        <div style="flex: 1;">
                            <div
                                style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;"
                            >
                                <h1
                                    style="margin:0;font-size:22px;font-weight:900;"
                                >
                                    {{ vendor.name }}
                                </h1>
                                <span
                                    v-if="vendor.verified"
                                    class="tag verified"
                                    >{{ $t('verified') }}</span
                                >
                            </div>
                            <div
                                style="color:#6B7280;font-size:13px;margin-top:4px;"
                            >
                                {{ vendorCity }} • {{ $t('vendorMetaMin') }} SAR
                                {{ vendor.minimum_order_price || 0 }} •
                                {{ $t('vendorMetaResp') }}
                                {{ vendor.response_time || 'N/A' }}
                            </div>
                        </div>
                    </div>
                    <div style="display:flex;gap:10px;flex-wrap:wrap;">
                        <nuxt-link
                            class="btn btn--secondary"
                            :to="`/chat-vendor?vendor=${vendor.id}`"
                            >{{ $t('messageVendor') }}</nuxt-link
                        >
                        <nuxt-link
                            class="btn btn--primary"
                            :to="`/pages/shop?vendor=${vendor.id}`"
                            >{{ $t('shop') }}</nuxt-link
                        >
                    </div>
                </div>
            </div>

            <div style="height:14px"></div>
            <h2 style="margin:0;font-size:18px;font-weight:900;">
                {{ $t('storeProducts') }}
            </h2>
            <div style="height:12px"></div>

            <div
                v-if="!loading && products && products.length"
                class="grid grid--products"
            >
                <silky-product-card
                    v-for="product in products"
                    :key="product.id"
                    :product="product"
                    :vendors="vendor ? [vendor] : []"
                    :show-vendor="false"
                />
            </div>

            <div
                v-else-if="!loading && (!products || !products.length)"
                class="card"
            >
                <div class="empty">
                    <div class="empty__icon">∅</div>
                    <div style="font-weight:900;margin-bottom:6px;">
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

            <div v-if="totalCount > perPage" style="margin-top:24px;">
                <pagination
                    :per-page="perPage"
                    :total="totalCount"
                ></pagination>
            </div>
        </div>
    </main>
</template>

<script>
import SilkyProductCard from '~/components/silky/ProductCard.vue';
import Pagination from '~/components/elements/Pagination';
import Repository, { publicApiUrl } from '~/repositories/repository.js';

export default {
    name: 'VendorStorePage',
    components: {
        SilkyProductCard,
        Pagination
    },
    data() {
        return {
            vendor: null,
            products: [],
            loading: true,
            perPage: 12,
            totalCount: 0
        };
    },
    computed: {
        vendorCity() {
            if (!this.vendor || !this.vendor.city) return '';
            let city = this.vendor.city;
            const locale = this.$i18n.locale || 'en';

            // If it's a string that looks like JSON, parse it
            if (
                typeof city === 'string' &&
                (city.startsWith('{') || city.startsWith('['))
            ) {
                try {
                    city = JSON.parse(city);
                } catch (e) {
                    return city;
                }
            }

            // If it's a string, return it as is
            if (typeof city === 'string') {
                return city;
            }

            // If it's an object, get the current language version
            if (typeof city === 'object') {
                if (locale === 'en' && city['en-GB']) return city['en-GB'];
                if (locale === 'ar' && city['ar-SA']) return city['ar-SA'];
                if (city[locale]) return city[locale];
                return Object.values(city)[0] || '';
            }
            return city;
        }
    },
    created() {
        this.getVendor();
    },
    watch: {
        $route: function() {
            // Reload products when route changes (including page parameter)
            if (this.vendor) {
                this.getVendorProducts();
            }
        }
    },
    methods: {
        getVendor() {
            const vendorId = this.$route.query.vendor;

            if (!vendorId) return;

            Repository.get(`${publicApiUrl}/api/marketplace/vendors`)
                .then(response => {
                    const vendors = response.data.data.vendors;
                    this.vendor = vendors.find(v => v.id == vendorId);

                    if (this.vendor) {
                        this.getVendorProducts();
                    }
                })
                .catch(error => {
                    console.error('Error fetching vendor:', error);
                });
        },
        getVendorProducts() {
            this.loading = true;
            const params = {
                'company_id[]': this.vendor.id,
                page: this.$route.query.page
                    ? parseInt(this.$route.query.page)
                    : 1
            };

            Repository.get(`${publicApiUrl}/api/marketplace/products`, {
                params: params
            })
                .then(response => {
                    let productsData = [];

                    if (
                        response.data.data.products &&
                        Array.isArray(response.data.data.products.data)
                    ) {
                        productsData = response.data.data.products.data;
                        this.totalCount =
                            response.data.data.products.total || 0;
                        this.perPage =
                            response.data.data.products.per_page || 12;
                    } else if (
                        response.data.data.products &&
                        Array.isArray(response.data.data.products)
                    ) {
                        productsData = response.data.data.products;
                        this.totalCount = productsData.length;
                    } else if (Array.isArray(response.data.data.products)) {
                        productsData = response.data.data.products;
                        this.totalCount = productsData.length;
                    }

                    this.products = productsData || [];
                })
                .catch(error => {
                    console.error('Error fetching vendor products:', error);
                })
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

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 16px;
}

.vendor-avatar {
    width: 56px;
    height: 56px;
    border-radius: 12px;
    background: linear-gradient(135deg, #e6eeff 0%, #d4e8ff 100%);
    display: grid;
    place-items: center;
    flex-shrink: 0;
    box-shadow: 0 2px 8px rgba(36, 91, 255, 0.12);
}

.vendor-avatar__initial {
    font-weight: 900;
    color: #245bff;
    font-size: 24px;
    line-height: 1;
}

.vendor-avatar-img {
    width: 56px;
    height: 56px;
    border-radius: 12px;
    overflow: hidden;
    flex-shrink: 0;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.1);
}

.vendor-avatar-img img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

.btn:hover {
    color: rgb(1.3892215569, 20.1437125749, 114.6107784431) !important;
}

.grid--products {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 20px;
}

@media (max-width: 1100px) {
    .grid--products {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 640px) {
    .grid--products {
        grid-template-columns: repeat(1, minmax(0, 1fr));
    }
}
</style>
