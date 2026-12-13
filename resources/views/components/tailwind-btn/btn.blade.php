@props(['color'=>'blue','tooltip'=>''])
<span class="inline-block" tabindex="0" data-bs-toggle="{{$tooltip}}" title="{{$tooltip}}">
    <button {{ $attributes->merge(['class' => "inline-flex items-center justify-center border border-$color-500 bg-$color-100 rounded-md font-bold text-sm text-$color-500 uppercase hover:border-$color-300 active:border-$color-700 focus:outline-none focus:border-$color-200 focus:shadow-outline-$color disabled:opacity-25 transition ease-in-out duration-150"]) }}>
        {{ $slot }}
    </button>
</span>
