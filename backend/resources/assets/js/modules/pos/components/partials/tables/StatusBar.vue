<template>
    <div
        class="items-stretch shadow-sm bg-white flex max-w-[282px] flex-col justify-center px-4 py-3.5 rounded-3xl"
    >
        <div class="items-stretch flex justify-between gap-5">
            <div class="items-center flex justify-between gap-2">
                <div
                    class="flex bg-green-400 w-2.5 shrink-0 h-2.5 flex-col my-auto rounded-[50%]"
                ></div>
                <div class="text-zinc-600 text-sm font-semibold self-stretch">
                    Available
                </div>
            </div>
            <div class="items-center flex justify-between gap-2">
                <div
                    class="flex bg-red-400 w-2.5 shrink-0 h-2.5 flex-col my-auto rounded-[50%]"
                ></div>
                <div class="text-zinc-600 text-sm font-semibold self-stretch">
                    Reserved
                </div>
            </div>
            <div class="items-center flex justify-between gap-2">
                <div
                    class="flex bg-zinc-600 w-2.5 shrink-0 h-2.5 flex-col my-auto rounded-[50%]"
                ></div>
                <div class="text-zinc-600 text-sm font-semibold self-stretch">
                    Busy
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "Accounting2StatusBar",
};
</script>
