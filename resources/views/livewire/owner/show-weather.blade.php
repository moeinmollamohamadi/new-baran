<div>
    {{--
        <x-tailwind-list.bar class="mt-4"></x-tailwind-list.bar>
    --}}

    <div class="mt-4">

        <x-tailwind-list.list>
            @foreach(auth()->user()->owners as $owner)
                @foreach($owner->pieces as $piece)
                    @php($obj = $this->darkApiForecast($owner->hole))

                    <x-tailwind-list.item class="w-1/2">

                        <x-slot name="rslot">
                            <div class="w-full flex-column">
                                <img src="https://openweathermap.org/img/wn/{{ $obj->current->weather[0]->icon }}@2x.png"
                                     class="w-16 h-16"/>
                                <p class="text-right font-bold">
                                    <x-icons.weather icon="celsius" class="w-4 h-4 inline"/>
                                    {{--                                {{ round($obj->currenttemp,0) }}--}}
                                    {{ round($owner->hole->LastTemp,2) }}
                                </p>
                            </div>
                        </x-slot>

                        <x-slot name="status">
                            @if($owner->hole->PumpStatus)
                                <x-tailwind-status.status color="green">
                                    پمپ چاه : روشن
                                </x-tailwind-status.status>
                            @else
                                <x-tailwind-status.status color="red">
                                    پمپ چاه : خاموش
                                </x-tailwind-status.status>
                            @endif
                        </x-slot>

                        <x-slot name="title">
                            باغ
                            {{ $piece->Name }}
                        </x-slot>

                        <p class="my-1 text-sm">{{ $owner->hole->township->standard_name }}</p>

                        <x-slot name="badges">
                            <x-tailwind-badge.badge class="m-1 p-1" color="red">
                                <x-icons.weather icon="temperature" class="w-4 h-4 ml-1"/>
                                {{ $obj->daily[0]->temp->max }}
                            </x-tailwind-badge.badge>

                            <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                                <x-icons.weather icon="temperature" class="w-4 h-4 ml-1"/>
                                {{ $obj->daily[0]->temp->min }}
                            </x-tailwind-badge.badge>

                            <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                                <x-icons.weather icon="wind" class="w-4 h-4 ml-1"/>
                                {{ $owner->hole->LastWindSpeed }}
                            </x-tailwind-badge.badge>

                            <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                                <x-icons.weather icon="humidity" class="w-4 h-4 ml-1"/>
                                {{ $owner->hole->LastRotobat }}
                            </x-tailwind-badge.badge>

                            <x-tailwind-badge.badge class="m-1 p-1" color="gray">
                                <x-icons.hole class="w-4 h-4 ml-1"/>
                                ایستگاه
                                {{ $owner->hole->Name }}
                            </x-tailwind-badge.badge>

                        </x-slot>

                        <x-slot name="buttons">

                            <x-tailwind-btn.link-btn
                                    href="{{ route('nOwner.weather-piece', ['hole'=> $owner->hole,'id'=>$piece->id]) }}"
                                    color="purple"
                                    tooltip="نمایش وضعیت جوی"
                                    class="p-1 mr-auto">
                                <x-icons.weather class="w-4 h-4"></x-icons.weather>
                            </x-tailwind-btn.link-btn>

                            {{--
                                                    <x-tailwind-btn.link-btn
                                                        href=""
                                                        color="blue"
                                                        class="p-1 mr-2">
                                                        <x-icons.export class="w-4 h-4"></x-icons.export>
                                                    </x-tailwind-btn.link-btn>
                            --}}

                        </x-slot>
                    </x-tailwind-list.item>
                @endforeach
            @endforeach
        </x-tailwind-list.list>
    </div>


    @push('scripts')
        <script>
            setTimeout(function () {

                window.location.href = window.location;
            }, 100000);
        </script>
    @endpush
</div>
