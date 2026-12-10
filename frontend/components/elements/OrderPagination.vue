<template>
    <nav
        aria-label="Page navigation"
        v-if="shouldRender"
        class="order-pagination"
    >
        <ul class="pagination-list justify-content-center">
            <li class="page-item" :class="{ disabled: currentPage < 2 }">
                <a
                    href="#"
                    class="page-link page-link-prev"
                    @click.prevent="emitPage(currentPage - 1)"
                >
                    <span aria-hidden="true">
                        <i class="icon-long-arrow-left"></i>
                    </span>
                    {{ $t('prev') || 'Prev' }}
                </a>
            </li>

            <li class="page-item" v-for="page in pagesToBeShown" :key="page">
                <a
                    href="#"
                    class="page-link"
                    :class="{ active: page === currentPage }"
                    @click.prevent="emitPage(page)"
                >
                    {{ toArabicNumber(page) }}
                </a>
            </li>

            <li class="page-item-total pl-3">
                {{ $t('of') || 'of' }} {{ toArabicNumber(totalPages) }}
            </li>

            <li
                class="page-item"
                :class="{ disabled: currentPage === totalPages }"
            >
                <a
                    href="#"
                    class="page-link page-link-next"
                    @click.prevent="emitPage(currentPage + 1)"
                >
                    {{ $t('next') || 'Next' }}
                    <span aria-hidden="true">
                        <i class="icon-long-arrow-right"></i>
                    </span>
                </a>
            </li>
        </ul>
    </nav>
</template>

<script>
export default {
    props: {
        currentPage: Number,
        totalPages: Number
    },
    computed: {
        shouldRender() {
            return this.totalPages > 1;
        },
        pagesToBeShown() {
            const pages = [];
            const maxVisible = 3;
            let start = Math.max(this.currentPage - 1, 1);
            let end = Math.min(start + maxVisible - 1, this.totalPages);

            if (end - start < maxVisible - 1) {
                start = Math.max(end - maxVisible + 1, 1);
            }

            for (let i = start; i <= end; i++) {
                pages.push(i);
            }

            return pages;
        }
    },
    methods: {
        toArabicNumber(num) {
            if (this.$i18n.locale === 'ar') {
                const arabicNumbers = [
                    '٠',
                    '١',
                    '٢',
                    '٣',
                    '٤',
                    '٥',
                    '٦',
                    '٧',
                    '٨',
                    '٩'
                ];
                return String(num).replace(/\d/g, d => arabicNumbers[d]);
            }
            return num;
        },
        emitPage(page) {
            if (
                page >= 1 &&
                page <= this.totalPages &&
                page !== this.currentPage
            ) {
                this.$emit('page-changed', page);
            }
        }
    }
};
</script>

<style scoped>
.order-pagination {
    display: flex;
    justify-content: center;
    margin-top: 40px;
    padding: 20px 0;
}

.pagination-list {
    display: flex;
    align-items: center;
    gap: 8px;
    list-style: none;
    padding: 0;
    margin: 0;
}

.page-item {
    display: inline-flex;
}

.page-item.disabled .page-link {
    opacity: 0.5;
    cursor: not-allowed;
    background: var(--muted, #f5f5f5);
    color: var(--sub, #999);
}

.page-item.disabled .page-link:hover {
    background: var(--muted, #f5f5f5);
    color: var(--sub, #999);
}

.page-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 40px;
    height: 40px;
    padding: 8px 12px;
    border: 1px solid var(--border, #ddd);
    border-radius: 6px;
    background: var(--white, #fff);
    color: var(--text, #1a1a1a);
    font-size: 14px;
    font-weight: 500;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.3s ease;
    gap: 6px;
}

.page-link:hover:not(.disabled) {
    background: var(--muted, #f5f5f5);
    border-color: #29265f;
    color: #29265f;
}

.page-link.active {
    background: #29265f;
    border-color: #29265f;
    color: var(--white, #fff);
    font-weight: 600;
}

.page-link.active:hover {
    background: #29265f;
    border-color: #29265f;
    box-shadow: 0 4px 12px rgba(62, 60, 111, 0.2);
}

.page-link-prev,
.page-link-next {
    min-width: auto;
    padding: 8px 14px;
}

.page-item-total {
    display: inline-flex;
    align-items: center;
    padding: 0 12px;
    font-size: 13px;
    color: var(--sub, #666);
    font-weight: 500;
    margin-left: 8px;
    margin-right: 8px;
}

.page-item-total::before {
    content: '';
    display: inline-block;
    width: 1px;
    height: 20px;
    background: var(--border, #ddd);
    margin-right: 12px;
}

@media (max-width: 768px) {
    .pagination-list {
        gap: 6px;
    }

    .page-link {
        min-width: 36px;
        height: 36px;
        padding: 6px 10px;
        font-size: 13px;
    }

    .page-item-total {
        font-size: 12px;
        padding: 0 8px;
        margin-left: 6px;
        margin-right: 6px;
    }

    .page-item-total::before {
        margin-right: 8px;
    }

    .page-link-prev,
    .page-link-next {
        padding: 6px 10px;
    }
}

@media (max-width: 640px) {
    .page-item-total {
        display: none;
    }

    .pagination-list {
        gap: 4px;
    }

    .page-link {
        min-width: 32px;
        height: 32px;
        padding: 5px 8px;
        font-size: 12px;
    }
}
</style>
