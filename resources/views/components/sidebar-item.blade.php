<li class="block ">
    <a
            href="{{ route($route) }}"
            class="flex items-center  border-t text-gray-800 font-medium @if(request()->routeIs($route)) bg-blue-100 border-blue-200 text-blue-500 @endif hover:bg-gray-200 px-4 py-2 space-x-2 "
            :class="{'justify-center': !isSidebarOpen}"
    >
        <span class="text-gray-800">
            {{ $slot }}
        </span>
        <span class="pr-4  text-gray-800" :class="{ 'lg:hidden': !isSidebarOpen }">{{ $name }}</span>
    </a>
</li>
