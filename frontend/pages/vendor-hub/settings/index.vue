<template>
    <div></div>
</template>

<script>
export default {
    layout: 'vendor-hub',
    middleware: ['vendor-auth'],
    created() {
        this.$router.replace(this.localePath('/vendor-hub/settings/general'));
    }
};
</script>
