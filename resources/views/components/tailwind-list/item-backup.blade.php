@props(['title', 'color' => 'gray'])
<div class="w-full flex-shrink mb-2 ">

    <div {{ $attributes->merge(['class'=>"w-full flex text-right px-2 py-2 shadow rounded-md bg-white border border-$color-300"]) }}>

        @isset($rslot)
            <div class="ml-2">
                {{ $rslot }}
            </div>
        @endisset

        <div class="mx-0 flex-grow grid gap-1">

            <div class="flex flex-wrap flex-row-reverse">

                @isset($status)
                    {{ $status }}
                @endisset

                <span class="w-full md:mx-auto md:w-auto"></span>

                <h3 class="w-full md:w-auto font-bold text-right">{{ $title }}</h3>
            </div>

            {{ $slot }}

            <div class="w-full text-xs flex flex-wrap items-center justify-right">

                @isset($badges)
                    {{ $badges }}
                @endisset

                <div class="w-full h-2 md:hidden"></div>

                <div class="mr-auto flex-row-reverse">
                    @isset($buttons)
                        {{ $buttons }}
                    @endisset
                </div>
            </div>

        </div>

    </div>
</div>
