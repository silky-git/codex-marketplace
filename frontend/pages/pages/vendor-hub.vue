<template>
    <div class="vendor-hub-container">
        <div class="iframe-wrapper">
            <iframe
                v-if="erpIframeUrl"
                :src="erpIframeUrl"
                title="erpIframeUrl"
                class="erp-iframe"
            ></iframe>

            <div v-else class="p-4 text-sm">
                {{ loading ? 'Connecting to ERP...' : error }}
            </div>
        </div>
    </div>
</template>

<script>
import Repository, { publicApiUrl } from '~/repositories/repository';
const token = localStorage.getItem('token');

export default {
    name: 'VendorHub',
    layout: 'default',

    data() {
        return {
            erpIframeUrl: null,
            loading: false,
            error: null
        };
    },

    head() {
        return { title: 'Vendor Hub - ERP System' };
    },

    async mounted() {
        await this.loginAndLoadIframe();
    },

    methods: {
        loginAndLoadIframe() {
            this.loading = true;
            console.log('Attempting to log in to ERP with token:', token);
            console.log('ERP_IFRAME_URL:', publicApiUrl);
            this.erpIframeUrl = publicApiUrl;
        }
    }
};
</script>

<style scoped>
.vendor-hub-container {
    width: 100%;
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #f5f5f5;
    padding: 20px;
    box-sizing: border-box;
}

.iframe-wrapper {
    width: 100%;
    height: 100%;
    max-width: 1400px;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    overflow: hidden;
}

.erp-iframe {
    width: 100%;
    height: 100%;
    border: 1px solid #ccc;
    border-radius: 8px;
}
</style>
