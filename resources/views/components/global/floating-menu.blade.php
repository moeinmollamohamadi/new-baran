<div
        class="absolute z-10 left-0 bottom-0"
        x-data="{ dropdownOpen: false }"
>
    <button
            @click="dropdownOpen = !dropdownOpen"
            {{ $attributes->except(['class']) }}
            class="{{ $attributes['class'] }} bg-blue-600 hover:bg-blue-800 border absolute left-6 bottom-6 text-white p-2 h-12 w-12 rounded-full active:shadow-lg mouse shadow transition ease-in duration-200 focus:outline-none"
    >
        <span class="iconify w-8 h-8 inline-block" data-icon="carbon-overflow-menu-horizontal"
              data-inline="false"></span>
    </button>

    <div x-show="dropdownOpen"
         @click="dropdownOpen = false"
         style="display: none"
         class="fixed left-0 top-0 inset-0 h-full w-full z-10"></div>

    <div x-show="dropdownOpen"
         style="display: none"
         class="absolute left-6 bottom-15 mb-5 py-2 w-48 bg-white border rounded-md shadow-lg z-20">

        {{ $slot }}
    </div>
</div>
