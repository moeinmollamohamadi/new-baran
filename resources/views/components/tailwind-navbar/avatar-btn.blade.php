<!-- avatar button -->
<div class="relative" x-data="{ isOpen: false }">
    <button @click="isOpen = !isOpen"
            class="p-1 bg-white border rounded-full focus:outline-none focus:ring">
        <img
                class="object-cover w-10 h-10 rounded-full"
                src="{{ auth()->user()->photo_url }}"
        />
    </button>
    <!-- green dot -->
    <div class="absolute left-0 p-1 bg-green-400 rounded-full bottom-3 animate-ping"></div>
    <div class="absolute left-0 p-1 bg-green-400 border border-white rounded-full bottom-3"></div>

    <!-- Dropdown card -->
    <div
            @click.away="isOpen = false"
            x-show.transition.opacity="isOpen"
            style="display: none"
            class="absolute mt-2 z-40 left-0 bg-white border rounded-md shadow-md min-w-max"
    >
        <div class="flex flex-col p-2 px-4 text-center space-y-1 font-medium border-b">
            <span class="text-gray-800">{{ auth()->user()->name }}</span>
            <span class="text-xs text-gray-400">{{ auth()->user()->mobile }}</span>
        </div>

        <div class="flex p-2 px-4 space-y-1 font-medium border-b">
            <span class="ml-auto text-gray-800">اعتبار</span>
            <span class="w-12"></span>
            <span class="text-sm text-gray-400">{{number_format( auth()->user()->budget )}} (ریال)</span>
        </div>

        {{ $slot }}

        <form method="post" action="{{ route('logout') }}" class="flex items-center p-2 text-blue-700 border-t">
            @csrf
            <button type="submit"
                    class="block w-full text-right text-red-500 px-2 py-1 transition rounded-md hover:bg-red-100">خروج
            </button>
        </form>
    </div>
</div>
