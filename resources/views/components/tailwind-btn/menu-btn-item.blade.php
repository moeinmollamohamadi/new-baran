@props(['color'=>'gray'])
<div class="flex items-center p-1 text-blue-700 border">
    <button
            type="button"
            {{ $attributes->merge(['class'=>"block w-full text-right text-$color-500 p-2 transition rounded-md hover:bg-$color-100"]) }}>
        {{ $slot }}
    </button>
</div>
