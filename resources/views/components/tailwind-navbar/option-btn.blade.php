<!-- Options Button -->
<div class="relative" x-data="{ isOpen: false }">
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
                    d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"
            />
        </svg>
    </button>

    <!-- Dropdown card -->
    <div
            @click.away="isOpen = false"
            x-show.transition.opacity="isOpen"
            class="w-40 max-w-sm absolute mt-2 z-40 left-0 bg-white border rounded-md shadow-md min-w-max"
    >
        {{ $slot }}
    </div>
</div>
