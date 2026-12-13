@props(['title', 'bg' => 'white', 'border' => 'gray'])
<div class="w-full flex-shrink mb-2 ">

    <div {{ $attributes->merge(['class'=>"w-full text-right px-2 py-2 shadow rounded-md bg-$bg border border-$border"]) }}>

        <div class="flex items-center">

            <div class="mx-0 flex-grow grid gap-1">

                <div class="flex flex-wrap flex-row-reverse">

                    @isset($status)
                        {{ $status }}
                    @endisset

                    @isset($rslot)
                        <div class="w-full mb-2">
                            {{ $rslot }}
                        </div>
                    @endisset

                    <h3 class="w-full font-bold text-right">{{ $title }}</h3>
                </div>

                {{ $slot }}

            </div>
        </div>

        <div class="w-full text-xs flex mt-2 flex-wrap items-center justify-right">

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
