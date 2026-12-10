<template>
    <div class="dropdown cart-dropdown">
        <div class="dropdown-toggle">
            <div
                class="d-flex flex-column justify-content-center align-items-center"
            >
                <svg
                    class="text-white w-6 h-6"
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="1.5"
                    stroke="currentColor"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"
                    />
                </svg>
                <p class="text-white">{{ $t('menu.profile') }}</p>
            </div>
        </div>

        <!-- Show login button when not authenticated -->
        <div class="dropdown-menu dropdown-menu-right" v-if="!isAuthenticated" key="noAuth">
            <div class="dropdown-cart-action mt-2">
                <nuxt-link to="/pages/login" class="btn btn-primary w-100">
                    <span>{{ $t('menu.login') }}</span>
                </nuxt-link>
            </div>
        </div>

        <!-- Show profile menu when authenticated -->
        <div class="dropdown-menu dropdown-menu-right" v-else key="hasAuth">
            <div class="dropdown-cart-products">
                <nuxt-link to="/pages/profile">
                    <div class="product pb-1">
                        <figure
                            class="profile-img-wrapper product-image-container"
                        >
                            <div class="profile-image">
                                <img
                                    v-lazy="getProfile.image_url"
                                    alt="Product"
                                    :width="50"
                                    :height="50"
                                    class="profile-image"
                                />
                            </div>
                        </figure>
                        <div class="product-cart-details px-2">
                            <h4 class="product-title">
                                {{ getProfile.name }}
                            </h4>
                            <div class="">
                                {{ getProfile.email }}
                            </div>
                            <div class="">
                                {{ getProfile.phone }}
                            </div>
                        </div>
                    </div>
                </nuxt-link>
            </div>
            <nuxt-link to="/pages/orders" class="product text-h5">
                <div class="  w-100 d-flex my-2 ">
                    <span class="icon">
                        <i class="icon-list"></i>
                    </span>
                    <span class="mx-2">{{ $t('usermenu.orders') }}</span>
                </div>
            </nuxt-link>
             <nuxt-link to="/vendor-messages" class="product text-h5">
                <div class="  w-100 d-flex my-2 ">
                    <span class="icon">
                        <i class="icon-envelope"></i>
                    </span>
                    <span class="mx-2">Customer Messages</span>
                </div>
            </nuxt-link>
            <div class="dropdown-cart-action mt-2 ">
                <span></span>
                <div @click="logOut" class="btn btn-outline-primary-2 ">
                    <span>{{ $t('menu.logout') }}</span>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import { mapGetters, mapActions } from 'vuex';
import Repository, { baseUrl } from '~/repositories/repository';

export default {
    data: function() {
        return {
            baseUrl: baseUrl
        };
    },
    computed: {
        ...mapGetters('home', ['getProfile']),
        ...mapGetters('login', ['isAuthenticated'])
    },
    created() {
        if (this.isAuthenticated) {
            this.fetchProfile(localStorage.getItem('userID'));
        }
    },
    methods: {
        ...mapActions('home', ['fetchProfile']),
        logOut() {
            Repository.post(`${baseUrl}/api/auth/logout`).then(() => {
                this.$vToastify.success('Loged out successfully');
                localStorage.clear();
                location.reload();
            });
        }
    },
    watch: {}
};
</script>
<style>
.profile-img-wrapper {
    margin: 4px !important;
    padding: 2px !important;
    border-radius: 50%;
    border: 1px solid #ccc;
    overflow: hidden;
}
.profile-image {
    border-radius: 50% !important;
}
.userCircle {
    width: 80px !important;
    height: 80px !important;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 50%;
    border: 1px solid #000;
}

.icon-usser {
    cursor: pointer !important;
}
.btn {
    cursor: pointer !important;
}
</style>
