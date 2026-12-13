@props(['color'])
<span {{ $attributes->merge(['class'=>"flex text-$color-500 border border-$color-300 text-center rounded-md"]) }}>
    {{ $slot }}
</span>
