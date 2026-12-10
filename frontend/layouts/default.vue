<template lang="html">
    <div
        :dir="$dir()"
        :class="[$i18n.locale === 'ar' ? 'arabic-font' : 'english-font']"
    >
        <div class="page-wrapper">
            <!-- Silky Theme Components -->
            <header-bar></header-bar>
            <nav-bar></nav-bar>

            <div class="main-page">
                <nuxt></nuxt>
            </div>

            <footer-bar></footer-bar>
            <footer-default></footer-default>

            <!-- Silky Modals -->
            <address-modal ref="addressModal"></address-modal>
            <rfq-modal ref="rfqModal"></rfq-modal>
            <quote-modal ref="quoteModal"></quote-modal>

            <!-- <button
                id="scroll-top"
                ref="scrollTop"
                title="Back to Top"
                @click.prevent="scrollTop"
            >
                <i class="icon-arrow-up"></i>
            </button> -->
        </div>
        <div class="mobile-menu-overlay" @click="hideMobileMenu"></div>
        <mobile-menu></mobile-menu>
    </div>
</template>
<script>
import HeaderBar from '~/components/silky/HeaderBar';
import NavBar from '~/components/silky/NavBar';
import FooterBar from '~/components/silky/FooterBar';
import FooterDefault from '~/components/partial/footers/FooterDefault.vue';
import AddressModal from '~/components/silky/modals/AddressModal';
import RFQModal from '~/components/silky/modals/RFQModal';
import QuoteModal from '~/components/silky/modals/QuoteModal';
import { isSafariBrowser, isEdgeBrowser } from '~/utilities/common';

export default {
    middleware: ['route', 'locale-sync'],
    data() {
        return {
            defaultLocale: localStorage.getItem('lang') // Default locale
        };
    },
    components: {
        HeaderBar,
        NavBar,
        FooterBar,
        FooterDefault,
        AddressModal,
        RFQModal,
        QuoteModal,
        MobileMenu: () => import('~/components/partial/home/MobileMenu')
    },
    created() {},
    mounted: function() {
        let scrollTop = this.$refs.scrollTop;
        document.addEventListener(
            'scroll',
            function() {
                if (window.pageYOffset >= 400) {
                    scrollTop.classList.add('show');
                } else {
                    scrollTop.classList.remove('show');
                }
            },
            false
        );
    },
    methods: {
        scrollTop: function() {
            if (isSafariBrowser() || isEdgeBrowser()) {
                let pos = window.pageYOffset;
                let timerId = setInterval(() => {
                    if (pos <= 0) clearInterval(timerId);
                    window.scrollBy(0, -120);
                    pos -= 120;
                }, 1);
            } else {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }
        },
        hideMobileMenu: function() {
            document.querySelector('body').classList.remove('mmenu-active');
        }
    }
};
</script>
<style>
.main-page {
    min-height: 65vh;
}

#scroll-top {
    width: 40px;
    height: 40px;

    @media (max-width: 768px) {
        width: 36px;
        height: 36px;
        font-size: 16px;
    }

    @media (max-width: 480px) {
        width: 32px;
        height: 32px;
        font-size: 14px;
    }
}

.mobile-menu-overlay {
    display: none;

    @media (max-width: 991px) {
        display: block;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 40;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.3s ease;
    }
}

.mobile-menu-overlay.active {
    opacity: 1;
    pointer-events: auto;
}

.page-wrapper {
    @media (max-width: 768px) {
        flex-direction: column;
    }
}
</style>
