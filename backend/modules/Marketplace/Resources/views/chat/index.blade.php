<x-layouts.admin>
    <x-slot name="title">
{{--        {{ trans_choice('inventory::qualitymeasures.name', 1) }}--}}
    </x-slot>


    <x-slot name="buttons">
{{--        <x-link href="{{ route('inventory.quality-measures.create') }}" kind="custom" class="{{ theme_btn_primary() }}">--}}
{{--            {{ trans('general.title.new', ['type' => trans_choice('inventory::qualitymeasures.name', 1)]) }}--}}
{{--        </x-link>--}}
    </x-slot>

    <x-slot name="content">
        <div class="flex h-screen overflow-hidden">
            <!-- Sidebar -->
            <div class="w-1/4 bg-white border-r border-gray-300">
                <!-- Sidebar Header -->
                <header class="p-4 border-b border-gray-300 flex justify-between items-center bg-schemePrimary-blue text-white">
                    <h1 class="text-2xl font-semibold">Chat</h1>
                    <div class="relative">
                        <button id="menuButton" class="focus:outline-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-100" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                                <path d="M2 10a2 2 0 012-2h12a2 2 0 012 2 2 2 0 01-2 2H4a2 2 0 01-2-2z" />
                            </svg>
                        </button>
                        <!-- Menu Dropdown -->
                        <div id="menuDropdown" class="absolute right-0 mt-2 w-48 bg-white border border-gray-300 rounded-md shadow-lg hidden">
                            <ul class="py-2 px-3">
                                <li><a href="#" class="block px-4 py-2 text-gray-800 hover:text-gray-400">Option 1</a></li>
                                <li><a href="#" class="block px-4 py-2 text-gray-800 hover:text-gray-400">Option 2</a></li>
                                <!-- Add more menu options here -->
                            </ul>
                        </div>
                    </div>
                </header>

                <!-- Contact List -->
                <div class="overflow-y-auto h-screen p-3 mb-9 pb-20" >
                    <div v-for="message in messages">
                    <div class="flex items-center mb-4 cursor-pointer hover:bg-gray-100 p-2 rounded-md" v-on:click="fetchChat(message.chat_id)">
                        <div class="w-12 h-12 bg-gray-300 rounded-full mr-3">
                            <img src="https://placehold.co/200x/ffa8e4/ffffff.svg?text=ʕ•́ᴥ•̀ʔ&font=Lato" alt="User Avatar" class="w-12 h-12 rounded-full">
                        </div>
                        <div class="flex-1">
                            <h2 class="text-lg font-semibold" v-text="message.sender_name"></h2>
                            <p class="text-gray-600" v-text="message.last_message"></p>
                        </div>
                    </div>
                    </div>

                </div>

            </div>

            <!-- Main Chat Area -->
            <div class="flex-1"  >
                <!-- Chat Header -->
                <header class="bg-white p-4 text-gray-700">
                    <h1 class="text-2xl font-semibold"></h1>
                </header>

                <!-- Chat Messages -->
                <div class="h-screen overflow-y-auto p-4 pb-36">

                    <div v-for="chat in chats">
                    <!-- Incoming Message -->
                    <div class="flex mb-4 cursor-pointer" v-if="chat.receiver_id == {{$company_id}}">
                        <div class="w-9 h-9 rounded-full flex items-center justify-center mr-2">
                            <img src="https://placehold.co/200x/b7a8ff/ffffff.svg?text=ʕ•́ᴥ•̀ʔ&font=Lato" alt="My Avatar" class="w-8 h-8 rounded-full">
                        </div>
                        <div class="flex max-w-96 bg-white rounded-lg p-3 gap-3">
                            <p class="text-gray-700" v-text="chat.message"></p>
                        </div>
                    </div>

                    <!-- Outgoing Message -->
                    <div class="flex justify-end mb-4 cursor-pointer" v-if="chat.receiver_id !={{$company_id}}">
                        <div class="flex max-w-96 bg-indigo-500 text-white rounded-lg p-3 gap-3">
                            <p v-text="chat.message"></p>
                        </div>
                        <div class="w-9 h-9 rounded-full flex items-center justify-center ml-2">
                            <img src="https://placehold.co/200x/ffa8e4/ffffff.svg?text=ʕ•́ᴥ•̀ʔ&font=Lato" alt="User Avatar" class="w-8 h-8 rounded-full">
                        </div>
                    </div>
                    </div>

                </div>

                <!-- Chat Input -->
                <footer class="bg-white border-t border-gray-300 p-4 absolute bottom-10 w-3/4" v-if="room_id">
                    <div class="flex items-center">
                        <input type="text" v-model="message" v-on:keyup.enter="addNewMassage()" placeholder="Type a message..." class="w-full p-2 rounded-md border border-gray-400 focus:outline-none focus:border-blue-500">
                        <button class="bg-schemePrimary-blue text-white px-4 py-2 rounded-md ml-2" v-on:click="addNewMassage()">Send</button>
                    </div>
                </footer>
            </div>
        </div>
    </x-slot>
    <x-script file="marketplace/chats"/>
</x-layouts.admin>
@push('scripts')
    <script>

        // JavaScript for showing/hiding the menu
        const menuButton = document.getElementById('menuButton');
        const menuDropdown = document.getElementById('menuDropdown');

        menuButton.addEventListener('click', () => {
            if (menuDropdown.classList.contains('hidden')) {
                menuDropdown.classList.remove('hidden');
            } else {
                menuDropdown.classList.add('hidden');
            }
        });

        // Close the menu if you click outside of it
        document.addEventListener('click', (e) => {
            if (!menuDropdown.contains(e.target) && !menuButton.contains(e.target)) {
                menuDropdown.classList.add('hidden');
            }
        });

        var elementchat = document.getElementById("chatdev");
        elementchat.scrollIntoView(false);
    </script>



@endpush
