<button
        {{ $attributes->except(['class']) }}
        class="{{ $attributes['class'] }} bg-red-600 hover:bg-red-800 absolute z-10 left-4 bottom-3 text-white p-2 h-12 w-12 rounded-full active:shadow-lg mouse shadow transition ease-in duration-200 focus:outline-none">
    {{ $slot }}
</button>
