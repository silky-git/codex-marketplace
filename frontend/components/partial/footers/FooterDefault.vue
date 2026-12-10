<template>
    <footer class="footer">
        <div class="footer-bottom">
            <div
                :class="isFullwidth ? 'container-fluid' : 'container'"
                class="pb-2 pt-2 d-flex justify-content-center"
            >
                <div class="row align-items-center">
                    <div
                        class="col d-flex justify-content-center justify-content-md-start"
                    >
                        <p class="footer-copyright mr-4">
                            {{ $t('copyright') || '©' }}
                            {{ new Date().getFullYear() }}
                            {{
                                $t('copyrightLabel') ||
                                    'Indeal Marketplace. All Rights Reserved.'
                            }}
                        </p>
                    </div>
                </div>

                <!-- <div
                    class="col d-flex justify-content-center justify-content-md-end"
                >
                    <figure class="footer-payments">
                        <a href="https://silkysys.com/" target="_blank">
                            <img
                                v-lazy="'./images/image-logo-white.png'"
                                alt="Payment methods"
                                class="mr-4 bg-transparent"
                                width="250"
                                height="150"
                            />
                        </a>
                    </figure>
                </div> -->
            </div>
        </div>
        <div class="mb-10" v-if="bottomSticky"></div>
    </footer>
</template>

<script>
export default {
    data: function() {
        return {
            bottomSticky: false
        };
    },
    computed: {
        isFullwidth: function() {
            return this.$route.path.includes('fullwidth');
        }
    },
    watch: {
        $route: function() {
            this.handleBottomSticky();
        }
    },
    mounted: function() {
        this.handleBottomSticky();
        window.addEventListener('resize', this.handleBottomSticky, {
            passive: true
        });
    },
    destroyed: function() {
        window.removeEventListener('resize', this.handleBottomSticky);
    },
    methods: {
        handleBottomSticky: function() {
            this.bottomSticky =
                this.$route.path.includes('/product') &&
                window.innerWidth > 991;
        }
    }
};
</script>
