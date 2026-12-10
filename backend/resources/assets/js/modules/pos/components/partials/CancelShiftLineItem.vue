<template>
    <div class="flex justify-between" :dir=" `${currentlang == 'ar-SA' ? 'rtl' : 'ltr'}`">
        <span class="text-schemePrimary-blue dark:text-white font-bold capitalize">{{ name }}</span>
        <span class="capitalize">{{ value }}</span>
    </div>
</template>
<script>
export default {
    props: {
        name: { type: String, required: true },
        value: { type: String|Number|Boolean, required: true },
        currentlang: { type: String, default: "" },
    },
    data() {
        return {}
    }
}
</script>
