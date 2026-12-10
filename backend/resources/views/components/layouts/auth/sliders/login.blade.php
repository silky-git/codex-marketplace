<div class="relative text-white space-y-4">
    <div id="login-slider-canva" class="transition-all ease-in-out transform translate-x-0"></div>
    <div v-if="loginSlider.elements.length > 0" class="flex justify-center gap-1 mt-2">
        <input v-for="(element, index) in loginSlider.elements.length" :key="index"
        @click="loginSlider.next(index)"
        type="radio" :checked="loginSlider.currentIndex == index" 
        class="w-4 h-4 text-schemeSecondary-green">
        {{-- <span v-for="(element, index) in loginSlider.elements.length" :key="index"
            @click="loginSlider.next(index)" class="rounded-full p-2"
            :class="{ 'bg-gray-200': loginSlider.currentIndex !== index, 'bg-primary': loginSlider.currentIndex == index }"></span> --}}
    </div>
</div>
<div class="hidden">
    <div class="text-black pt-24 login-slide carousel-item">
        {{-- <span>Welcome to Silky Systems</span> --}}
        <h2 class="text-7xl text-schemePrimary-blue font-bold">{{ trans('auth.slides.title_1') }}</h2>
        <div class="mt-3 text-black">
            {{ trans('auth.slides.desc_1') }}
        </div>
    </div>
    <div class="text-white pt-24 login-slide carousel-item">
        {{-- <span>Welcome to Silky Systems 2</span> --}}
        <h2 class="text-7xl text-schemePrimary-blue font-bold">{{ trans('auth.slides.title_2') }}</h2>
        <div class="mt-3 text-black">
            {{ trans('auth.slides.desc_2') }}
        </div>
    </div>
    {{-- <div class="text-white pt-24 login-slide carousel-item">
        <span>Welcome to Silky Systems 3</span>
        <h2 class="text-7xl text-schemePrimary-blue font-bold">Accounting</h2>
        <div class="mt-3">
            A visually attractive dashboard to
            understand business activities, Curation of various roles for users by selecting permissions on various
            modules
        </div>
    </div> --}}
</div>
