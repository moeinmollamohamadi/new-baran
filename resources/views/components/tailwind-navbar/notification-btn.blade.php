<div class="relative" x-data="{ isOpen: false }">
    @if(\App\Models\Notification::query()->notSeen()->exists())
        <!-- red dot -->
        <div class="absolute left-0 p-1 bg-red-400 rounded-full animate-ping"></div>
        <div class="absolute left-0 p-1 bg-red-400 border rounded-full"></div>
    @endif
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
                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"
            />
        </svg>
    </button>

    <!-- Dropdown card -->
    <div
            @click.away="isOpen = false"
            x-show.transition.opacity="isOpen"
            style="display: none"
            class="w-48 md:w-64 lg:w-96 absolute mt-2 z-40 left-0 bg-white border rounded-md shadow-md"
    >
        <livewire:navbar.show-notification/>
        {{ $slot }}
    </div>
</div>
