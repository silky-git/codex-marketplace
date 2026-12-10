<template>
    <div class=" w-28 h-28 flex justify-center items-center">
        <div class="flex w-12 h-12 ">
            <div class="relative">
                <!-- Outer Ring-->
                <div class="w-12 h-12 rounded-full absolute
                    border-8 border-dashed border-gray-200"></div>

                <!-- Inner Ring -->
                <div class="w-12 h-12 rounded-full animate-spin absolute
                    border-8 border-dashed border-schemePrimary-blue border-t-transparent"></div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'LoadingComponent',

};
</script>

<style lang="scss" scoped></style>
