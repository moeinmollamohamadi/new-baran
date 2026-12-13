@props(['index'])
<div {{ $attributes }} x-show="index==='{{$index}}'">
    {{ $slot }}
</div>
