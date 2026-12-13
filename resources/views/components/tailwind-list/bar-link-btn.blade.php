@props(['href'])
<div class="shadow rounded-lg relative mr-2">
    <a href="{{ $href }}"
       class="rounded-lg inline-flex items-center bg-white hover:text-green-500 focus:outline-none focus:shadow-outline text-gray-500 py-2 px-2 md:px-4">
        <span class="md:ml-2">
            {{ $icon }}
        </span>
        <span class="hidden md:block">
            {{ $title }}
        </span>
    </a>
</div>
