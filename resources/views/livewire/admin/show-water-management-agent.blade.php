<div>
    <x-tailwind-list.bar class="mt-4"></x-tailwind-list.bar>

    <div class="mt-4">
        <p class="my-2 p-2 text-lg text-center text-blue-500 border border-blue-500 bg-blue-200 rounded">
            مدیریت آبیاری
            متصدی
            {{ $agent->getName() }}
        </p>

        <x-tailwind-list.list class="lg:grid-cols-2 grid gap-4">
            @foreach($holes as $hole)
                @php($obj = $this->darkApiForecast($hole))
                <x-tailwind-list.item>

                    <x-slot name="rslot">
                        <div class="w-full flex-column">
                            <x-forecast-icon-open class="h-16 w-16 ">

                                <x-slot name="icon">
                                    {{$obj['current']['weather'][0]['icon'] ?? ''}}
                                </x-slot>

                            </x-forecast-icon-open>
                        </div>
                    </x-slot>

                    <x-slot name="status">
                        <x-tailwind-status.status color="blue">

                            آخرین بروزرسانی
                            {{ verta($hole->updated_at)->format('Y/m/d') }}
                        </x-tailwind-status.status>
                    </x-slot>

                    <x-slot name="title">
                        چاه
                        {{ $hole->Name }}
                    </x-slot>

                    <p class="my-1 text-sm">
                        {{--
                                                {{ $hole->township->standard_name }}
                        --}}
                    </p>

                    <x-slot name="badges">
                        <x-tailwind-badge.badge class="m-1 p-1" color="green">

                            <x-icons.money class="w-4 h-4 ml-1"/>
                            قیمت آب :
                            {{number_format( $hole->UnitPrice )}}

                            تومان
                        </x-tailwind-badge.badge>
                    </x-slot>

                </x-tailwind-list.item>
            @endforeach
        </x-tailwind-list.list>
    </div>

    <div class="mt-2">{{ $holes->links() }}</div>

</div>
