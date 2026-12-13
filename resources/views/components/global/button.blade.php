@props(['text','subtext'=>''])
<button {{ $attributes->except(['class']) }} class="{{ $attributes['class'] }} border shadow text-right w-full rounded w-full p-2 inline-block">
    <div>
        {{ $text }}
    </div>
    @if($subtext)
        <div>
            {{ $subtext }}
        </div>
    @endif
</button>
