<template lang="html">
    <div
        class="page-wrapper"
        :dir="$dir()"
        :lang="$i18n.locale"
        :class="[$i18n.locale === 'ar' ? 'arabic-font' : 'english-font']"
    >
        <nuxt></nuxt>
    </div>
</template>

<script>
export default {
    mounted() {
        // Set the lang attribute on the html element for proper localization
        document.documentElement.setAttribute('lang', this.$i18n.locale);
    },
    watch: {
        '$i18n.locale'(newLocale) {
            // Update lang attribute when locale changes
            document.documentElement.setAttribute('lang', newLocale);
        }
    }
};
</script>
