<template>
    <div class="messages">
        <nuxt-link to="/vendor-messages" title="Messages">
            <div class="icon">
                <i class="icon-envelope"></i>
                <span v-if="unreadCount > 0" class="messages-count">{{ unreadCount }}</span>
            </div>
            <p class="text-white">{{ $t('Messages') }}</p>
        </nuxt-link>
    </div>
</template>

<script>
export default {
    data() {
        return {
            unreadCount: 0
        };
    },
    
    mounted() {
        this.fetchUnreadCount();
    },
    
    methods: {
        fetchUnreadCount() {
            this.unreadCount = 0;
        }
    }
};
</script>