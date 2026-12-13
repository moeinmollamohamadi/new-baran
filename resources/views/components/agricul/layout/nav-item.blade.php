@props(['route','text'])
<a
        style="width: 90%"
        class="flex mx-auto rounded items-center mt-1 p-1 transaction transform ease-in-out duration-200 text-white hover:bg-gray-500 hover:border-gray-200 @if( request()->routeIs($route)) border-gray-300 bg-blue-400 @else text-gray-600 hover:text-white border-gray-500 bg-gray-300 @endif"
        href="{{ route($route) }}"
>
    {{ $slot }}
    <span class="mx-2 font-bold">{{$text}}</span>
</a>
