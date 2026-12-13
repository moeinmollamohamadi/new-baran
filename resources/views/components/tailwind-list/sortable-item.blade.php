@props(['key','title', 'color' => 'gray'])
<x-laravel-blade-sortable::sortable-item sort-key="{{$key}}" class="flex-shrink pb-2 px-2 w-full">
    <div {{ $attributes->merge(['class'=>"w-full grid gap-2 text-right px-3 py-5 shadow rounded-md bg-white border border-$color-300"]) }}>
        <div class="flex flex-wrap flex-row-reverse">

            @isset($status)
                {{ $status }}
            @endisset

            <span class="w-full md:mx-auto md:w-auto"></span>

            <h3 class="w-full md:w-auto font-bold text-right">{{ $title }}</h3>
        </div>

        {{ $slot }}

        <div class="w-full text-xs flex flex-wrap items-center justify-center">

            @isset($badges)
                {{ $badges }}
            @endisset

            <div class="w-full h-2 md:hidden"></div>

            @isset($buttons)
                {{ $buttons }}
            @endisset
        </div>
    </div>
</x-laravel-blade-sortable::sortable-item>
