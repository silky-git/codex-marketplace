<template>
    <main class="page">
        <!-- Page Header -->
        <div class="page__header">
            <h1 class="page__title">{{ $t('Categories') }}</h1>
            <p class="page__sub">
                {{
                    $t('ExplorePopularCategories') ||
                        'Explore our wide range of categories'
                }}
            </p>
        </div>

        <!-- Categories Grid -->
        <div class="page-content">
            <div class="container-index">
                <!-- Loading State -->
                <div v-if="categories.length === 0" class="empty-state">
                    <svg
                        width="64"
                        height="64"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.5"
                    >
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                        <path
                            d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"
                        ></path>
                    </svg>
                    <h3 class="empty-state__title">
                        {{ $t('common.noData') || 'No Categories Found' }}
                    </h3>
                    <p class="empty-state__text">
                        {{ $t('common.tryAgain') || 'Please try again later' }}
                    </p>
                </div>

                <!-- Categories Grid -->
                <div v-else class="categories-grid">
                    <div
                        v-for="(category, index) in categories"
                        :key="index"
                        class="category-card"
                    >
                        <!-- Card Image -->
                        <div class="category-card__image">
                            <img
                                v-lazy="category.image"
                                :alt="category.name"
                                class="category-image"
                            />
                            <div class="category-card__overlay"></div>
                        </div>

                        <!-- Card Content -->
                        <div class="category-card__content">
                            <h3 class="category-card__title">
                                {{ category.name }}
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</template>
<script>
import { mapGetters, mapActions } from 'vuex';
import Repository, {
    baseUrl,
    publicApiUrl
} from '~/repositories/repository.js';

export default {
    name: 'CategoriesPage',
    data() {
        return {};
    },
    computed: {
        ...mapGetters('categories', ['categories'])
    },
    created() {
        this.fetchCategories();
    },
    methods: {
        ...mapActions('categories', ['fetchCategories'])
    }
};
</script>

<style scoped>
.page {
    /* padding: 60px 0; */
    background: var(--white, #fff);
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 16px;
}

/* Page Header */
.page__header {
    text-align: center;
    /* margin-bottom: 60px; */
    padding: 40px 0;
}

.page__title {
    font-size: 40px;
    font-weight: 700;
    color: var(--text, #1a1a1a);
    margin: 0 0 12px 0;
    line-height: 1.2;
}

.page__sub {
    font-size: 16px;
    color: var(--sub, #666);
    margin: 0;
    line-height: 1.6;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 80px 20px;
    background: var(--muted, #f9f9f9);
    border-radius: 8px;
    margin: 40px 0;
}

.empty-state svg {
    color: var(--sub, #999);
    margin-bottom: 20px;
    opacity: 0.6;
}

.empty-state__title {
    font-size: 20px;
    font-weight: 700;
    color: var(--text, #1a1a1a);
    margin: 0 0 8px 0;
}

.empty-state__text {
    font-size: 14px;
    color: var(--sub, #666);
    margin: 0;
}

/* Page Content */
.page-content {
    padding: 20px 0;
}

/* Categories Grid */
.categories-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(190px, 1fr));
    gap: 24px;
}

/* Category Card */
.category-card {
    display: flex;
    flex-direction: column;
    border-radius: 8px;
    overflow: hidden;
    background: var(--white, #fff);
    border: 1px solid var(--border, #eee);
    transition: all 0.3s ease;
    text-decoration: none;
    color: inherit;
}

.category-card:hover {
    border-color: var(--primary, #245bff);
    box-shadow: 0 12px 32px rgba(36, 91, 255, 0.15);
    transform: translateY(-4px);
}

/* Card Image */
.category-card__image {
    position: relative;
    width: 100%;
    aspect-ratio: 1;
    overflow: hidden;
    background: var(--muted, #f5f5f5);
}

.category-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.category-card:hover .category-image {
    transform: scale(1.08);
}

.category-card__overlay {
    position: absolute;
    inset: 0;
    background: rgba(36, 91, 255, 0);
    transition: background 0.3s ease;
}

.category-card:hover .category-card__overlay {
    background: rgba(36, 91, 255, 0.05);
}

/* Card Content */
.category-card__content {
    padding: 20px;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.category-card__title {
    font-size: 16px;
    font-weight: 700;
    color: var(--text, #1a1a1a);
    margin: 0;
    line-height: 1.4;
    word-break: break-word;
}

/* Responsive Design */
@media (max-width: 1024px) {
    .categories-grid {
        grid-template-columns: repeat(auto-fill, minmax(190px, 1fr));
        gap: 20px;
    }

    .page__header {
        margin-bottom: 40px;
        padding: 32px 0;
    }

    .page__title {
        font-size: 32px;
    }
}

@media (max-width: 768px) {
    .page {
        padding: 40px 0;
    }

    .page__header {
        margin-bottom: 32px;
        padding: 24px 0;
    }

    .page__title {
        font-size: 28px;
    }

    .categories-grid {
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 16px;
    }

    .category-card__content {
        padding: 16px;
    }

    .category-card__title {
        font-size: 14px;
    }

    .category-card__cta {
        font-size: 12px;
    }
}

@media (max-width: 640px) {
    .page {
        padding: 24px 0;
    }

    .page__header {
        margin-bottom: 24px;
        padding: 16px 0;
    }

    .page__title {
        font-size: 24px;
    }

    .page__sub {
        font-size: 14px;
    }

    .categories-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }

    .category-card__content {
        padding: 12px;
    }

    .category-card__title {
        font-size: 13px;
    }

    .category-card__cta {
        font-size: 11px;
    }

    .empty-state {
        padding: 60px 20px;
    }

    .empty-state svg {
        width: 48px;
        height: 48px;
    }

    .empty-state__title {
        font-size: 18px;
    }
}
</style>
