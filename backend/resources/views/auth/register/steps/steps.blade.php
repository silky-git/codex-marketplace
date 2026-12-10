<div class="flex w-full justify-between px-2 lg:px-8">
    <div class="step flex flex-col items-center justify-center">
        <div class=" rounded-full relative  w-24 h-24 bg-schemePrimary-blue flex justify-center items-center text-white">
            <img src="{{ asset('public/img/first_step.png') }}" class=" w-12" alt="first_step">

            <span :class="[step == 1 ? 'bg-black border-4 border-white' : 'bg-schemeSecondary-green']"
                class="absolute bottom-1 left-1 rounded-full w-6 h-6 flex justify-center items-center">
                <svg v-if="step == 2 || step == 3 " class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"></path>
                </svg>
            </span>
        </div>
        <div class="my-4">
            1. Store Validate
        </div>
    </div>
    <div class="step flex flex-col items-center justify-center">
        <div class=" rounded-full relative w-24 h-24 bg-schemePrimary-blue flex justify-center items-center">
            <img src="{{ asset('public/img/second_step.png') }}" class=" w-12" alt="second_step">
            <span :class="[step == 2 ? 'bg-black border-4 border-white' : '' , step == 3 ? 'bg-schemeSecondary-green' : '']"
            class="absolute bottom-1 left-1 rounded-full w-6 h-6 flex justify-center items-center">
            <svg v-if="step == 3" class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"></path>
            </svg>
        </span>
        </div>
        <div class="my-4">
            2. Store Info
        </div>
    </div>
    <div class="step flex flex-col items-center justify-center">
        <div class=" rounded-full relative w-24 h-24 bg-schemePrimary-blue flex justify-center items-center">
            <img src="{{ asset('public/img/third_step.png') }}" class=" w-12" alt="third_step">
            <span v-if="step == 3" class=" absolute bottom-1 left-1 rounded-full w-6 h-6 bg-black border-4 border-white">
            </span>
        </div>
        <div class="my-4">
            3. Login Info
        </div>
    </div>


</div>
<div class=" h-1 w-full bg-black-200 grid grid-cols-3 gap-0 mb-4">
    <div class=" h-1 w-full bg-schemePrimary-blue"></div>
    <div class=" h-1 w-full " :class="[step == 2 || step == 3 ? 'bg-schemePrimary-blue' : 'bg-black-200']"></div>
    <div class=" h-1 w-full " :class="[step == 3 ? 'bg-schemePrimary-blue' : 'bg-black-200']"></div>
</div>
