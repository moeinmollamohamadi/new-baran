@props(['href'])
<li>
    <span class="px-2">»</span>
    <a href="{{ $href }}" class="text-blue-500">{{ $slot }}</a>
</li>
