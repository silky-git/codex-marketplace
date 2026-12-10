<template>
     <div class="h-screen w-screen flex justify-center text-white bg-gray-200">
        <div class="w-full md:w-3/6 lg:w-2/6 m-auto sm:px-6 lg:px-8">
            <div class="w-56 m-auto">
                <img src="/public/img/ss_logo_original.png" class="w-full" alt="Silky Logo" />
            </div>
            <h1 class="text-3xl md:text-5xl font-bold text-center">
                Silky Systems
            </h1>

            <p class="font-semibold mx-auto mt-4 text-center">
                Welcome to our Point-of-Sales Systems
            </p>

            <form action="" class="p-8 mt-6 space-y-12">
                <div class="space-y-4">
                    <div>
                        <div class="relative mt-1">
                            <input type="text" id="text" class="w-full p-4 pr-12 text-sm border-gray-200 rounded-md shadow-sm" placeholder="Amount of balance" />
                        </div>
                    </div>

                    <div>
                        <div class="relative mt-1">
                            <input type="text" id="password" class="w-full p-4 pr-12 text-sm border-gray-200 rounded-md shadow-sm" placeholder="Choose branch" />
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full inline-flex justify-center gap-2 px-5 py-3 font-medium text-white bg-schemePrimary-blue rounded-md">
            <span class="my-auto"> Go to POS </span>
            <span class="my-auto">
              <svg
                xmlns="http://www.w3.org/2000/svg"
                class="h-6 w-6"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="2"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M17 8l4 4m0 0l-4 4m4-4H3"
                />
              </svg>
            </span>
          </button>
            </form>
        </div>
    </div>
</template>
<script>
export default {
    data(){
        return{}
    }
}
</script>