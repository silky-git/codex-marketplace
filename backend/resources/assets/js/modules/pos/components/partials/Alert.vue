<template>
    <div v-if="toggleState">
        <div class="">
            <!-- Alert Component -->
            <div class="flex flex-col max-w-md gap-2 p-8 rounded-md shadow-md bg-white m-auto relative">
                <button @click="$emit('alertCancel')" type="button" class="my-auto text-black absolute top-3 right-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
                <div class="text-center content-center">
                    <svg style="margin-left:auto; margin-right:auto;" width="64" height="64" xmlns="http://www.w3.org/2000/svg" enable-background="new 0 0 47.5 47.5" viewBox="0 0 47.5 47.5"><defs><clipPath id="a"><path d="M0 38h38V0H0v38Z"/></clipPath></defs><g clip-path="url(#a)" transform="matrix(1.25 0 0 -1.25 0 47.5)"><path fill="#ffcc4d" d="M0 0c-1.842 0-2.654 1.338-1.806 2.973l15.609 30.055c.848 1.635 2.238 1.635 3.087 0L32.499 2.973C33.349 1.338 32.536 0 30.693 0H0Z" transform="translate(3.653 2)"/><path fill="#231f20" d="M0 0c0 1.302.961 2.108 2.232 2.108 1.241 0 2.233-.837 2.233-2.108v-11.938c0-1.271-.992-2.108-2.233-2.108-1.271 0-2.232.807-2.232 2.108V0Zm-.187-18.293a2.422 2.422 0 0 0 2.419 2.418 2.422 2.422 0 0 0 2.419-2.418 2.422 2.422 0 0 0-2.419-2.419 2.422 2.422 0 0 0-2.419 2.419" transform="translate(16.769 26.34)"/></g></svg>
                    <h2 class="font-bold text-lg text-orange-900"> {{ translations.warning ? translations.warning : "Warning" }} </h2>
                </div>
                <p class="text-center text-md ">
                    {{ content.title }}
                </p>
                <div class="flex flex-col justify-center gap-3 mt-6 sm:flex-row">
                    <button @click="$emit('alertCancel')" class="px-6 py-2 rounded font-semibold bg-schemePrimary-blue text-white">
                        {{content.cancel}}
                    </button>
                    <button @click="$emit('alertContinue')"
                        class="px-6 py-2 rounded font-semibold shadow-sm border border-schemePrimary-red hover:text-white hover:bg-schemePrimary-red text-schemePrimary-red">
                        {{content.continue}}
                    </button>
                </div>
            </div>
            <!-- Alert Component Ends -->
        </div>
    </div>
</template>
<script>
export default {
    props:{
        toggleState: {
            type: Boolean,
            default: false
        },
        content: {
            type: Object,
            default: {
                'title': 'Are you sure of deleting this order before checking out ?',
                'cancel': 'Cancel',
                'continue': 'Yes, Continue'
            }
        },
        translations: {
            type: Object,
            default: function () {
                return {};
            },
        }
    },
    data() {
        return {

        }
    },
}
</script>