@props(['title'])
<nav>
    <ul class="inline-flex flex-wrap text-gray-700 p-2">
        {{ $slot }}
    </ul>
</nav>
