<a href="{{ route($route) }}" @click="openSort=!openSort"
   class="w-full hover:bg-gray-100 @if(request()->routeIs($route))  bg-gray-100 @endif flex flex-row items-start rounded-lg bg-transparent p-2 ">

    <div class="text-xs pr-2">
        <span>
            {{ $slot }}
        </span>
        <span>{{ $name }}</span>
    </div>
</a>
