@props(['color'=>'blue'])
<div class="inline-flex">
    <div class="relative" x-data="{ isOpen: false }">
        <button
                @click="isOpen = !isOpen"
                {{ $attributes->merge(['class' => "inline-flex items-center justify-center border border-$color-500 bg-$color-100 rounded-md font-bold text-sm text-$color-500 uppercase hover:border-$color-300 active:border-$color-700 focus:outline-none focus:border-$color-200 focus:shadow-outline-$color disabled:opacity-25 transition ease-in-out duration-150"]) }}>
            <x-icons.more class="w-4 h-4"/>
        </button>

        <!-- Dropdown card -->
        <div
                @click.away="isOpen = false"
                x-show.transition.opacity="isOpen"
                style="display: none"
                class="absolute mt-2 z-40 left-0 bg-white border rounded-md shadow-md min-w-max">
            {{ $slot }}
        </div>
    </div>
</div>
