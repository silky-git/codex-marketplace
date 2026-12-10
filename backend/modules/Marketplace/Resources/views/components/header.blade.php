@stack('header_start')
<nav
    class="top-0 z-100 fixed  w-full flex flex-wrap items-center justify-between py-3 bg-white text-gray-500 hover:text-gray-700 focus:text-gray-700 shadow-lg mynav">

    <div class="grid grid-cols-4 container w-full">
        <div class="flex items-center ">
            <a href="{{ route('marketplace.home') }}">
                <img class=" cursor-pointer h-5 block sm:hidden " src="{{ asset('public\images\Logo_nav.png') }}"
                    alt="logo">
                <img class=" cursor-pointer h-7 hidden sm:block " src="{{ asset('public\images\Logo_nav.png') }}"
                    alt="logo">
            </a>
        </div>
        <div class=" col-span-2 flex  items-center">


            <form class="grid grid-cols-4  w-full" method="GET" action="{{ route('marketplace.search') }}">
                <div class="search_input flex items-center col-span-4 sm:col-span-3">
                    <label for="simple-search" class="sr-only">Search</label>
                    <div class="relative w-full">
                        <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                            <svg aria-hidden="true" class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="currentColor"
                                viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd"
                                    d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <input type="text" id="simple-search" name="keyword"
                            class="bg-gray-50 border main_border_color text-gray-900 text-sm rounded focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 p-2.5  dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            placeholder="Search for products, vendors,..." required>
                    </div>
                </div>

                <button type="submit"
                    class="p-2.5 ml-2 text-sm font-medium text-white main_color_bg rounded border main_border_color hidden  sm:block    focus:ring-4 focus:outline-none focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                    Search
                </button>
            </form>

        </div>


        @unless($isVendor)
            <div class="  flex sm:hidden items-center justify-end ">
                <a href="{{ route('marketplace.orders') }}">
                    <span class="main_color_text flex justify-start items-center sm:mx-5">
                        <svg class="h-4 w-4  main_color_text mx-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>


                    </span>
                </a>
                <a href="{{ route('marketplace.cart') }}">
                    <span class="main_color_text flex justify-start items-center">
                        <span class="cart_icon_wrapper mx-2">
                            <svg class="h-4 w-4  main_color_text mx-1" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="9" cy="21" r="1" />
                            <circle cx="20" cy="21" r="1" />
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" />
                        </svg>
                        <span class='badge badge-warning' id="countItemsPhone"> 0 </span>
                        </span>

                    </span>
                </a>
            </div>
            <div class=" hidden  sm:flex items-center justify-end ">
                <a href="{{ route('marketplace.orders') }}">
                    <span class="main_color_text flex justify-start items-center mx-5">
                        <svg class="h-6 w-6 main_color_text mx-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>

                        <span class="hidden sm:text-sm md:text-base  sm:block">Orders</span>
                    </span>
                </a>
                <a href="{{ route('marketplace.cart') }}">
                    <span class="main_color_text flex justify-start items-center">
                        <span class="cart_icon_wrapper mx-2">
                            <svg class="h-6 w-6 main_color_text mx-3" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="9" cy="21" r="1" />
                            <circle cx="20" cy="21" r="1" />
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" />
                        </svg>
                        <span class='badge_md badge-warning' id="countItems"> 0 </span>
                        </span>
                        <span class="hidden sm:text-sm md:text-base sm:block">Cart</span>
                    </span>
                </a>
            </div>
        @endunless
    </div>
</nav>
@stack('header_end')
