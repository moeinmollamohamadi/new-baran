@props(['color'=>'blue'])
<p {{ $attributes->merge(['class'=>"rounded-md p-2 bg-$color-400"]) }}>
    @isset($title)
        <span class="font-bold">
            {{ $title }}
        </span>
    @endisset

    {{ $slot }}
</p>
