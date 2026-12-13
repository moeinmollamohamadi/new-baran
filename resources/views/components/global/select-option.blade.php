@props(['text','subtext'=>''])
<div
        {{ $attributes->except(['class']) }}
        class="{{ $attributes['class'] }} group flex cursor-pointer border-b h-auto hover:bg-blue-500 hover:text-white"
>
    <div class="w-8 p-2">
        <span
                class="hidden group-hover:inline-block iconify w-6 h-6"
                data-icon="ant-design:check-outlined"
                data-inline="false"
        ></span>
    </div>
    <div class="w-auto p-2">
        <div class="">
            {{ $text }}
        </div>
        @if($subtext)
            <div class="text-gray-500 group-hover:text-gray-200">
                {{ $subtext }}
            </div>
        @endif
    </div>
</div>
