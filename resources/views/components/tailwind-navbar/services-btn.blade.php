<!-- Services Button -->
<div class="ml-3" x-data="{ isOpen: false }">
    <button
            @click="isOpen = !isOpen"
            class="p-2 bg-white border rounded-full hover:bg-gray-200 focus:outline-none focus:ring"
    >
        <svg
                class="w-6 h-6 text-gray-500"
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
        >
            <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"
            />
        </svg>
    </button>

    <!-- Dropdown -->
    <div
            @click.away="isOpen = false"
            @keydown.escape="isOpen = false"
            x-show.transition.opacity="isOpen"
            class="absolute mt-2 z-40 left-0 bg-white border rounded-md shadow-md min-w-max"
    >

        {{ $slot }}
        {{--                        <div--}}
        {{--                            class="flex items-center justify-center p-4 text-blue-700 underline border-t">--}}
        {{--                            <a href="#">Show all apps</a>--}}
        {{--                        </div>--}}
    </div>
</div>
