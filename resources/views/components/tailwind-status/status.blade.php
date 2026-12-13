@props(['color'=>'blue'])
<span {{ $attributes->merge(['class'=>"text-left text-$color-400 text-xs"]) }}>
{{ $slot }}
</span>
