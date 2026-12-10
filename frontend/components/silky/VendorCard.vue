<template>
    <div class="card">
        <div class="card__pad">
            <div style="display: flex; gap: 12px; align-items: center;">
                <div class="vendor-avatar" v-if="!vendor.image">
                    <span class="vendor-avatar__initial">{{
                        (vendor.name || 'V').slice(0, 1).toUpperCase()
                    }}</span>
                </div>
                <div class="vendor-avatar-img" v-else>
                    <img :src="vendor.image" :alt="vendor.name" />
                </div>

                <div style="flex: 1;">
                    <div
                        style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;"
                    >
                        <h3
                            style="margin: 0; font-size: 16px; font-weight: 900; color: #111827;"
                        >
                            {{ vendor.name }}
                        </h3>
                        <span v-if="vendor.verified" class="tag verified">{{
                            t('verified')
                        }}</span>
                    </div>

                    <div
                        style="color: #6B7280; font-size: 12px; margin-top: 2px;"
                    >
                        <template v-if="vendorCity"
                            >{{ vendorCity }} •
                        </template>
                        {{ vendor.company_category || 'N/A' }}
                    </div>
                </div>
            </div>

            <div style="border-top: 1px solid #E5E7EB; margin: 14px 0;"></div>

            <div
                style="display: flex; justify-content: space-between; gap: 10px; color: #6B7280; font-size: 12px;"
            >
                <div>
                    <strong
                        style="color: #111827; font-size: 12px; letter-spacing: 0.5px;"
                        >{{ t('vendorMetaMin') }}</strong
                    ><br />
                    <span style="font-size: 12px;"
                        ><CurrencySymbol />
                        {{ vendor.minimum_order_price || 0 }}</span
                    >
                </div>

                <div>
                    <strong
                        style="color: #111827; font-size: 12px; letter-spacing: 0.5px;"
                        >{{ t('vendorMetaResp') }}</strong
                    ><br />
                    <span style=" font-size: 12px;">{{
                        vendor.response_time || vendor.response || 'N/A'
                    }}</span>
                </div>
            </div>

            <div style="margin-top: 14px; display: flex; gap: 10px;">
                <nuxt-link
                    class="btn btn--primary"
                    style="flex: 1;"
                    :to="`/pages/vendor-store?vendor=${vendor.id}`"
                    >{{ t('viewStore') }}</nuxt-link
                >
                <nuxt-link
                    class="btn btn--secondary"
                    style="flex: 1;"
                    :to="
                        `/messages?vendor_id=${
                            vendor.id
                        }&vendor_name=${encodeURIComponent(
                            vendor.name || 'Vendor'
                        )}`
                    "
                    >{{ t('messageVendor') }}</nuxt-link
                >
            </div>
        </div>
    </div>
</template>

<script>
import CurrencySymbol from '~/components/elements/CurrencySymbol.vue';

export default {
    name: 'VendorCard',
    props: {
        vendor: {
            type: Object,
            required: true
        }
    },
    components: {
        CurrencySymbol
    },
    computed: {
        vendorCity() {
            if (!this.vendor.city) return '';
            let city = this.vendor.city;
            const locale = this.$i18n.locale || 'en';

            // If it's a string that looks like JSON, parse it
            if (
                typeof city === 'string' &&
                (city.startsWith('{') || city.startsWith('['))
            ) {
                try {
                    city = JSON.parse(city);
                    console.log('Parsed JSON city:', city);
                } catch (e) {
                    console.log('Failed to parse city JSON:', e);
                    return city; // Return as-is if parsing fails
                }
            }

            // If it's a string, return it as is
            if (typeof city === 'string') {
                console.log('City is plain string:', city);
                return city;
            }

            // If it's an object, get the current language version
            if (typeof city === 'object') {
                // Try with region code (en-GB, ar-SA)
                if (locale === 'en' && city['en-GB']) {
                    console.log('Returning en-GB:', city['en-GB']);
                    return city['en-GB'];
                }
                if (locale === 'ar' && city['ar-SA']) {
                    console.log('Returning ar-SA:', city['ar-SA']);
                    return city['ar-SA'];
                }
                // Try exact match
                if (city[locale]) {
                    console.log('Returning exact match:', city[locale]);
                    return city[locale];
                }
                // Fall back to first available value
                const fallback = Object.values(city)[0] || '';
                console.log('Returning fallback:', fallback);
                return fallback;
            }
            return city;
        }
    },
    methods: {
        t(key) {
            return this.$i18n.t(key) || key;
        }
    }
};
</script>

<style scoped>
.card {
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.08);
    transition: box-shadow 0.2s;

    @media (min-width: 480px) {
        border-radius: 14px;
    }

    @media (min-width: 768px) {
        border-radius: 16px;
    }
}

.card:hover {
    box-shadow: 0 6px 16px rgba(15, 23, 42, 0.12);
}

.card__pad {
    padding: 12px 14px;

    @media (min-width: 480px) {
        padding: 14px 16px;
    }

    @media (min-width: 768px) {
        padding: 16px 18px;
    }

    @media (min-width: 992px) {
        padding: 20px;
    }
}

.vendor-avatar {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    background: linear-gradient(135deg, #e6eeff 0%, #d4e8ff 100%);
    display: grid;
    place-items: center;
    flex-shrink: 0;
    box-shadow: 0 2px 8px rgba(36, 91, 255, 0.12);

    @media (min-width: 480px) {
        width: 56px;
        height: 56px;
        border-radius: 13px;
    }

    @media (min-width: 768px) {
        width: 64px;
        height: 64px;
        border-radius: 14px;
    }
}

.vendor-avatar__initial {
    font-weight: 900;
    color: #245bff;
    font-size: 20px;
    line-height: 1;

    @media (min-width: 480px) {
        font-size: 24px;
    }

    @media (min-width: 768px) {
        font-size: 28px;
    }
}

.vendor-avatar-img {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    overflow: hidden;
    flex-shrink: 0;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.1);

    @media (min-width: 480px) {
        width: 56px;
        height: 56px;
        border-radius: 13px;
    }

    @media (min-width: 768px) {
        width: 64px;
        height: 64px;
        border-radius: 14px;
    }
}

.vendor-avatar-img img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

.avatar {
    width: 40px;
    height: 40px;
    border-radius: 12px;
    background: #e6eeff;
    display: grid;
    place-items: center;
    font-weight: 900;
    color: #245bff;
    flex-shrink: 0;
}

.avatar-img {
    width: 40px;
    height: 40px;
    border-radius: 12px;
    overflow: hidden;
    flex-shrink: 0;
}

.avatar-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.tag {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 4px 8px;
    border-radius: 999px;
    background: #e4fbf6;
    color: #0aa389;
    font-weight: 800;
    font-size: 9px;

    @media (min-width: 480px) {
        padding: 5px 9px;
        font-size: 10px;
    }

    @media (min-width: 768px) {
        padding: 6px 10px;
        font-size: 11px;
    }
}

.tag.verified {
    background: #e4fbf6;
    color: #0aa389;
}

.btn {
    height: 32px;
    padding: 0 10px;
    border-radius: 10px;
    border: 1px solid transparent;
    background: transparent;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    font-weight: 800;
    font-size: 11px;
    transition: all 0.2s;
    font-family: inherit;
    text-decoration: none;

    @media (min-width: 480px) {
        height: 36px;
        padding: 0 12px;
        font-size: 12px;
        border-radius: 11px;
    }

    @media (min-width: 768px) {
        height: 40px;
        padding: 0 14px;
        font-size: 13px;
        border-radius: 12px;
    }
}

.btn--primary {
    background: #29265f;
    color: #fff;
}

.btn--primary:hover {
    background: #3e3c6f;
}

.btn--secondary {
    border-color: rgba(62, 60, 111, 0.35);
    color: #29265f;
    background: #fff;
}

.btn--secondary:hover {
    background: #eef2ff;
}

.btn--block {
    width: 100%;
}
</style>
