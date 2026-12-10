<template>
    <nav class="main-nav mx-auto">
        <ul class="menu sf-arrows">
            <li class=" mx-4" :class="{active: current=='/'}">
                <nuxt-link  :to="localePath('/')">{{ $t('Home') }}</nuxt-link>   
            </li>
            <li class=" mx-4" :class="{active: current=='shop'}">
                <nuxt-link to="/pages/shop">{{ $t('Store') }}</nuxt-link>
            </li>
            <li class=" mx-4" :class="{active: current=='categories'}">
                <nuxt-link
                    to="/pages/categories"
                >{{ $t('Categories') }}</nuxt-link>
            </li>
            <li class=" mx-4" :class="{active: current=='vendors'}">
                <nuxt-link
                    to="/pages/vendors"
                >{{ $t('Vendors') }}</nuxt-link>
            </li>
            <li class=" mx-4" :class="{active: current=='contact'}">
                <nuxt-link to="/pages/contact">{{ $t('Contact') }}</nuxt-link>

            </li>
        </ul>
    </nav>
</template>
<script>
export default {
    computed: {
        current: function() {
            if (this.$route.path.includes('shop')) return 'shop';
            if (this.$route.path.includes('categories')) return 'categories';
            if (this.$route.path.includes('vendors')) return 'vendors';
            if (this.$route.path.includes('contact')) return 'contact';
            return '/';
        }
    },
    methods: {
       
    }
};
</script>