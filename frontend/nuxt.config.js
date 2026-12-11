export default {
    head: {
        titleTemplate: 'Silky Marketplace',
        title: 'Silky Marketplace',
        meta: [
            { charset: 'utf-8' },
            {
                name: 'viewport',
                content: 'width=device-width, initial-scale=1'
            },
            {
                hid: 'description',
                name: 'description',
                content: 'Silky Marketplace'
            },
            {
                name: 'author',
                content: 'Silky Systems'
            },
            {
                name: 'keywords',
                content: 'Silky Marketplace'
            },
            {
                name: 'app-mobile-web-app-title',
                content: 'Silky Marketplace'
            },
            {
                name: 'application-name',
                content: 'Silky Marketplace'
            },
            {
                name: 'msapplication-TileColor',
                content: '#021DA5'
            },
            {
                name: 'msapplication-config',
                content: '/images/icons/browserconfig.xml'
            },
            {
                'http-equiv': 'Cache-Control',
                content: 'no-cache, no-store, must-revalidate'
            },
            {
                'http-equiv': 'Pragma',
                content: 'no-cache'
            },
            {
                'http-equiv': 'Expires',
                content: '0'
            },
            {
                name: 'robots',
                content: 'noindex, nofollow'
            }
        ],

        link: [
            {
                rel: 'dns-prefetch',
                href: '//fonts.googleapis.com'
            },
            {
                rel: 'icon',
                // type: 'image/png',
                sizes: '32x32',
                href: '/silky/mark.png'
            },
            {
                rel: 'icon',
                // type: 'image/png',
                sizes: '16x16',
                href: '/silky/mark.png'
            },
            {
                rel: 'shortcut icon',
                href: '/silky/mark.png'
            },
            {
                rel: 'apple-touch-icon',
                sizes: '180x180',
                href: '/silky/mark.png'
            },
            {
                rel: 'manifest',
                href: './images/icons/site.webmanifest'
            },
            {
                rel: 'mask-icon',
                color: '#666666',
                href: './images/icons/safari-pinned-tab.svg'
            },
            {
                rel: 'stylesheet',
                href:
                    'https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700%7CPoppins:300,400,500,600,700',
                defer: true
            }
        ]
    },
    css: [
        '~/static/vendor/line-awesome/css/line-awesome.min.css',
        'swiper/dist/css/swiper.css',
        '~/static/css/fonts-molla.min.css',
        '~/static/css/bootstrap.min.css',
        '~/assets/scss/style.scss',
        '~/assets/scss/rtl-modal-fix.scss',
        '~/assets/scss/centric.css'
    ],

    plugins: [
        { src: '~/plugins/locale-restore.js', ssr: false },
        { src: '~/plugins/direction-control.js', ssr: false },
        { src: '~/plugins/language-persist.js', ssr: false },
        { src: '~/plugins/swiper.js', ssr: false },
        { src: '~/plugins/localStorage.js', ssr: false },
        { src: '~/plugins/modal.js', ssr: false },
        { src: '~/plugins/axios.js', ssr: false },
        { src: '~/plugins/lazyLoad.js', ssr: false },
        { src: '~/plugins/toastify.js', ssr: false },
        { src: '~/plugins/nouislider.js', ssr: false },
        { src: '~/plugins/runtime-config.client.js', ssr: false },
        { src: '~/plugins/geolocation.js', ssr: false }
        // { src: '~/plugins/image-bom-fix.js', ssr: false }
    ],

    modules: ['@nuxtjs/axios', '@nuxtjs/i18n'],
    i18n: {
        strategy: 'no_prefix',
        locales: [
            {
                code: 'en',
                file: 'en.js',
                dir: 'ltr'
            },
            {
                code: 'ar',
                file: 'ar.js',
                dir: 'rtl'
            }
        ],
        langDir: 'lang/',
        defaultLocale: 'en',
        vueI18n: {
            fallbackLocale: 'en'
        }
    },
    router: {
        base: '/',
        linkActiveClass: 'link-active',
        linkExactActiveClass: 'active'
    },

    pageTransition: 'page',

    layout: 'error',

    generate: {
        // ... other generate options
        fallback: true // Required for dynamic routes
    },

    ssr: false,

    server: {
        host: process.env.NUXT_HOST,
        port: 3000
    },

    buildModules: ['@nuxtjs/dotenv'],

    build: {
        transpile: ['jspdf', 'fast-png', 'iobuffer', 'fflate']
    },

    target: 'static'
};
