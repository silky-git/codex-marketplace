<template>
    <img :src="symbolSrc" alt="SAR" class="currency-icon" />
</template>
<script>
export default {
    name: 'CurrencySymbol',
    computed: {
        symbolSrc() {
            return '/images/icons/Saudi_Riyal_Symbol-2.svg';
        }
    }
};
</script>
<style>
.currency-icon {
    width: 14px;
    height: 14px;
    margin-right: 4px;
    vertical-align: middle;
    display: inline-block;
}
</style>
