<template><div><CentricShell><nuxt /></CentricShell><AddressModal ref="addressModal" /><RFQModal ref="rfqModal" /><QuoteModal ref="quoteModal" /></div></template>
<script>
import CentricShell from '~/components/silky/CentricShell.vue';
import AddressModal from '~/components/silky/modals/AddressModal.vue';
import RFQModal from '~/components/silky/modals/RFQModal.vue';
import QuoteModal from '~/components/silky/modals/QuoteModal.vue';
export default { middleware: ['route','locale-sync'], components: { CentricShell, AddressModal, RFQModal, QuoteModal } };
</script>
