<template>
    <div>
        <div class="flex flex-col justify-end gap-2">
            <div class="flex justify-between w-full">
                <span> Ordered  </span>
                <img
                    class="w-8 h-8"
                    v-if="Order.status == 1"
                    src="/../../../../../../public/images/placed.png"
                    alt=""
                />
                <span
                    v-else
                    :class="[
                        Order.status == 2 ||
                        Order.status == 3 ||
                        Order.status == 4
                            ? 'active_circle'
                            : 'circle',
                    ]"
                >
                    <svg
                        v-if="
                            Order.status == 2 ||
                            Order.status == 3 ||
                            Order.status == 4
                        "
                        class="w-6 h-6"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M5 13l4 4L19 7"
                        ></path>
                    </svg>
                </span>
            </div>
            <div
                class="w-full flex justify-end px-3"
                :class="[
                    Order.status == 1 ||
                    Order.status == 2 ||
                    Order.status == 3 ||
                    Order.status == 4
                        ? 'active_line'
                        : 'circle_line',
                ]"
            >
                |
            </div>
            <div
                class="w-full flex justify-end px-3"
                :class="[
                    Order.status == 2 || Order.status == 3 || Order.status == 4
                        ? 'active_line'
                        : 'circle_line',
                ]"
            >
                |
            </div>
            <div class="flex justify-between w-full">
                <span> Processing </span>
                <img
                    class="w-8 h-8"
                    v-if="Order.status == 2"
                    src="/../../../../../../public/images/Prepared.png"
                    alt=""
                />
                <span
                    v-else
                    :class="[
                        Order.status == 3 || Order.status == 4
                            ? 'active_circle'
                            : 'circle',
                    ]"
                >
                    <svg
                        v-if="
                            Order.status == 2 ||
                            Order.status == 3 ||
                            Order.status == 4
                        "
                        class="w-6 h-6"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M5 13l4 4L19 7"
                        ></path>
                    </svg>
                </span>
            </div>
            <div
                class="w-full flex justify-end px-3"
                :class="[
                    Order.status == 3 || Order.status == 4
                        ? 'active_line'
                        : 'circle_line',
                ]"
            >
                |
            </div>
            <div
                class="w-full flex justify-end px-3"
                :class="[
                    Order.status == 3 || Order.status == 4
                        ? 'active_line'
                        : 'circle_line',
                ]"
            >
                |
            </div>
            <div class="flex justify-between w-full">
                <span> On its way </span>
                <img
                    class="w-8 h-8"
                    v-if="Order.status == 3"
                    src="/../../../../../../public/images/way.png"
                    alt=""
                />
                <span
                    v-else
                    :class="[Order.status == 4 ? 'active_circle' : 'circle']"
                >
                    <svg
                        v-if="Order.status == 3 || Order.status == 4"
                        class="w-6 h-6"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M5 13l4 4L19 7"
                        ></path>
                    </svg>
                </span>
            </div>
            <div
                class="w-full flex justify-end px-3"
                :class="[Order.status == 4 ? 'active_line' : 'circle_line']"
            >
                |
            </div>
            <div
                class="w-full flex justify-end px-3"
                :class="[Order.status == 4 ? 'active_line' : 'circle_line']"
            >
                |
            </div>
            <div class="flex justify-between w-full">
                <span> Delivered </span>
                <img
                    class="w-8 h-8"
                    v-if="Order.status == 4"
                    src="/../../../../../../public/images/Delivered.png"
                    alt=""
                />
                <span
                    v-else
                    :class="[Order.status == 4 ? 'active_circle' : 'circle']"
                >
                    <svg
                        v-if="Order.status == 4"
                        class="w-6 h-6"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M5 13l4 4L19 7"
                        ></path>
                    </svg>
                </span>
            </div>
        </div>
    </div>
</template>
<script>
export default {
    name: "orderStatus",
    props: {
        Order: {
            type: Object,
            default: {},
        },
    },
};
</script>
