<template>
    <div class="product-gallery product-gallery-vertical" v-if="product">
        <!-- Slider (shown when there are images) -->
        <div v-if="galleryImages.length" class="pgv-slider">
            <!-- Main image -->
            <div class="pgv-main">
                <!-- Skeleton loader -->
                <div v-show="imageLoading" class="pgv-loader">
                    <div class="pgv-spinner"></div>
                </div>
                <img
                    :src="galleryImages[currentIndex]"
                    :alt="product.name || 'product'"
                    class="pgv-main-img"
                    :class="{ 'pgv-img-hidden': imageLoading }"
                    @load="imageLoading = false"
                    @error="imageLoading = false"
                />
                <!-- Prev -->
                <button
                    v-if="galleryImages.length > 1"
                    class="pgv-nav pgv-prev"
                    type="button"
                    @click="prev"
                >
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5">
                        <path d="M15 18l-6-6 6-6" />
                    </svg>
                </button>
                <!-- Next -->
                <button
                    v-if="galleryImages.length > 1"
                    class="pgv-nav pgv-next"
                    type="button"
                    @click="next"
                >
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5">
                        <path d="M9 18l6-6-6-6" />
                    </svg>
                </button>
                <!-- Counter -->
                <div v-if="galleryImages.length > 1" class="pgv-counter">
                    {{ currentIndex + 1 }} / {{ galleryImages.length }}
                </div>
            </div>

            <!-- Thumbnails -->
            <div v-if="galleryImages.length > 1" class="pgv-thumbs">
                <div
                    v-for="(img, i) in galleryImages"
                    :key="i"
                    class="pgv-thumb"
                    :class="{ active: i === currentIndex }"
                    @click="currentIndex = i"
                >
                    <img :src="img" :alt="'img ' + (i + 1)" />
                </div>
            </div>
        </div>

        <!-- No image placeholder -->
        <div v-else class="pgv-empty">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1">
                <rect x="3" y="3" width="18" height="18" rx="2" />
                <circle cx="8.5" cy="8.5" r="1.5" />
                <polyline points="21 15 16 10 5 21" />
            </svg>
            <span>{{ $t('noImage') || 'No Image' }}</span>
        </div>
    </div>
</template>

<script>
export default {
    name: 'GalleryVertical',
    props: {
        product: {
            type: Object,
            default: () => ({})
        }
    },
    data() {
        return {
            currentIndex: 0,
            imageLoading: true
        };
    },
    computed: {
        galleryImages() {
            if (!this.product) return [];
            const imgs = this.product.images;
            if (Array.isArray(imgs) && imgs.length) return imgs;
            const single = this.product.picture || this.product.img || null;
            return single ? [single] : [];
        }
    },
    watch: {
        // Reset to first slide when product changes
        'product.id'() {
            this.currentIndex = 0;
            this.imageLoading = true;
        },
        // Show loader on every slide change
        currentIndex() {
            this.imageLoading = true;
        }
    },
    methods: {
        prev() {
            this.currentIndex =
                (this.currentIndex - 1 + this.galleryImages.length) %
                this.galleryImages.length;
        },
        next() {
            this.currentIndex =
                (this.currentIndex + 1) % this.galleryImages.length;
        }
    }
};
</script>

<style scoped>
.product-gallery {
    width: 100%;
}

/* ── Slider ──────────────────────────────────────────────────── */
.pgv-slider {
    display: flex;
    flex-direction: column;
}

.pgv-main {
    position: relative;
    width: 100%;
    aspect-ratio: 4 / 3;
    background: #f4f4f8;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
}

.pgv-main-img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    display: block;
    transition: opacity 0.2s;
}
.pgv-img-hidden {
    opacity: 0;
}

/* Loader skeleton */
.pgv-loader {
    position: absolute;
    top: 0;
    right: 0;
    bottom: 0;
    left: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f4f4f8;
    z-index: 1;
}
.pgv-spinner {
    width: 36px;
    height: 36px;
    border: 3px solid #e0e0e8;
    border-top-color: #29265f;
    border-radius: 50%;
    animation: pgv-spin 0.7s linear infinite;
}
@keyframes pgv-spin {
    to {
        transform: rotate(360deg);
    }
}

/* Prev / Next arrows */
.pgv-nav {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 36px;
    height: 36px;
    border-radius: 50%;
    border: none;
    background: rgba(255, 255, 255, 0.88);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    transition: background 0.15s;
    z-index: 2;
}
.pgv-nav:hover {
    background: #fff;
}
.pgv-nav svg {
    width: 18px;
    height: 18px;
    stroke: #29265f;
}
.pgv-prev {
    left: 10px;
}
.pgv-next {
    right: 10px;
}

/* Counter badge */
.pgv-counter {
    position: absolute;
    bottom: 10px;
    right: 10px;
    background: rgba(0, 0, 0, 0.45);
    color: #fff;
    font-size: 11px;
    font-weight: 700;
    padding: 3px 9px;
    border-radius: 20px;
}

/* Thumbnails strip */
.pgv-thumbs {
    display: flex;
    gap: 6px;
    padding: 8px 10px;
    overflow-x: auto;
    background: #f9f9fb;
    border-top: 1px solid #e8e8ee;
}
.pgv-thumbs::-webkit-scrollbar {
    height: 4px;
}
.pgv-thumbs::-webkit-scrollbar-thumb {
    background: #d0d0d8;
    border-radius: 4px;
}

.pgv-thumb {
    width: 52px;
    height: 52px;
    border-radius: 7px;
    border: 2px solid #e0e0e8;
    overflow: hidden;
    cursor: pointer;
    flex-shrink: 0;
    transition: border-color 0.15s, transform 0.15s;
    background: #fff;
}
.pgv-thumb:hover {
    border-color: #29265f66;
    transform: scale(1.04);
}
.pgv-thumb.active {
    border-color: #29265f;
}
.pgv-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* ── Placeholder ─────────────────────────────────────────────── */
.pgv-empty {
    width: 100%;
    aspect-ratio: 4 / 3;
    background: #f4f4f8;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 10px;
    color: #aaa;
}
.pgv-empty svg {
    width: 56px;
    height: 56px;
    stroke: #ccc;
}
.pgv-empty span {
    font-size: 13px;
    font-weight: 500;
}

/* RTL */
[dir='rtl'] .pgv-prev {
    left: auto;
    right: 10px;
}
[dir='rtl'] .pgv-next {
    right: auto;
    left: 10px;
}
[dir='rtl'] .pgv-counter {
    right: auto;
    left: 10px;
}
</style>
