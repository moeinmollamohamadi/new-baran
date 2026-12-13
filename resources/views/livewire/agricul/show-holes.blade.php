<div>
    <x-tailwind-list.bar class="mt-4"></x-tailwind-list.bar>

    <div class="mt-4">
        <x-tailwind-list.list>
            @foreach($holes as $hole)
{{--                    <?php--}}
{{--                    $current= $hole->currentConditions();--}}
{{--//                    $today=$hole->forecastDaily(now()->toDateTimeImmutable());--}}
{{--                    ?>--}}

                {{--                @php($obj = $this->darkApiForecast($hole))--}}
                <x-tailwind-list.item class="w-1/2">

                    <x-slot name="rslot">
                        <div class="flex justify-start items-center">
{{--                            <x-forecast-icon-accuweather class="w-24 md:w-16 h-24 md:h-16 ml-2">--}}

{{--                                <x-slot name="icon">--}}

{{--                                    {{$current['extra_accuweather']['WeatherIcon']}}--}}
{{--                                </x-slot>--}}

{{--                            </x-forecast-icon-accuweather>--}}

                            {{--                            <x-forecast-icon-open class="h-16 w-16 ">--}}

{{--                                <x-slot name="icon">--}}
{{--                                    {{$obj->current->weather[0]->icon}}--}}
{{--                                </x-slot>--}}

{{--                            </x-forecast-icon-open>--}}
                            <div class="font-bold text-lg">
                                <p>{{ $hole->Name }}</p>
                                <p class="text-xs text-gray-500">{{ $hole->township->standard_name }}</p>

                            </div>


                        </div>
                    </x-slot>

{{--                    <x-slot name="rslot">--}}
{{--                        <div class="w-full flex justify-start">--}}
{{--                            <x-forecast-icon-open class="h-16 w-16 ">--}}

{{--                                <x-slot name="icon">--}}
{{--                                    {{$obj->current->weather[0]->icon}}--}}
{{--                                </x-slot>--}}

{{--                            </x-forecast-icon-open>--}}
{{--                        </div>--}}
{{--                    </x-slot>--}}

                    <x-slot name="status">
                        @if($hole->PumpStatus)
                            <x-tailwind-status.status color="green">
                                پمپ روشن
                            </x-tailwind-status.status>
                        @else
                            <x-tailwind-status.status color="red">
                                پمپ خاموش
                            </x-tailwind-status.status>
                        @endif
                    </x-slot>

                    <x-slot name="title">
{{--                        {{ $hole->Name }}--}}
                    </x-slot>
{{--                    <p class="text-sm">--}}
{{--                        هم اکنون--}}
{{--                        در محدوده--}}
{{--                        ایستگاه--}}
{{--                        <u class="font-bold text-yellow-600 text-lg">--}}
{{--                            {{ $hole->Name }}--}}
{{--                        </u>--}}
{{--                        دمای فعلی هوا--}}
{{--                        <span class="font-bold text-lg text-blue-600 text-lg">--}}
{{--                       <x-icons.weather icon="celsius" class="w-5 h-5 inline"/>--}}
{{--                        {{ round($hole->LastTemp,0) }}--}}
{{--                            {{ $hole->LastTemp}}--}}
{{--                    </span>--}}
{{--                        میباشد.--}}


{{--                    </p>--}}

{{--                    <p class="my-1 text-xs">--}}
{{--                        {{ $hole->township->standard_name }}--}}
{{--                    </p>--}}


                    {{--                    <p class="my-1 text-sm">{{ $hole->township->standard_name }}</p>--}}

                    <x-slot name="badges">
                        <x-tailwind-badge.badge class="m-1 p-1" color="pink">
                            بروزرسانی:
                            {{ verta($hole->updated_at)->format('H:i Y/m/d ') }}
                        </x-tailwind-badge.badge>

{{--                        <x-tailwind-badge.badge class="m-1 p-1" color="red">--}}
{{--                            <x-icons.weather icon="temperature" class="w-4 h-4 ml-1"/>--}}
{{--                            {{ $obj->daily[0]->temp->max }}--}}
{{--                        </x-tailwind-badge.badge>--}}

{{--                        <x-tailwind-badge.badge class="m-1 p-1" color="blue">--}}
{{--                            <x-icons.weather icon="temperature" class="w-4 h-4 ml-1"/>--}}
{{--                            {{ $obj->daily[0]->temp->min }}--}}
{{--                        </x-tailwind-badge.badge>--}}

                        <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                            <x-icons.weather icon="wind" class="w-4 h-4 ml-1"/>
                            {{--                            {{ $obj->current->wind_speed }}--}}
                            {{ $hole->LastWindSpeed??'--' }}km/h
                        </x-tailwind-badge.badge>

                        {{--                        <x-tailwind-badge.badge class="m-1 p-1" color="blue">--}}
{{--                            <x-icons.weather icon="humidity" class="w-4 h-4 ml-1"/>--}}
{{--                            --}}{{--                            {{ $obj->current->humidity*100 }}--}}
{{--                            {{ $hole->LastRotobat }}--}}
{{--                        </x-tailwind-badge.badge>--}}
                    </x-slot>

                    <x-slot name="buttons">
                        <x-tailwind-btn.link-btn
                                href="{{ route('nAgricul.weather-hole', $hole) }}"
                                color="purple"
                                tooltip="نمایش وضعیت جوی ایستگاه"
                                class="p-1 mr-auto">
                            <x-icons.weather class="w-4 h-4"></x-icons.weather>
                        </x-tailwind-btn.link-btn>
                        <x-tailwind-btn.link-btn
                                href="{{ route('nAgricul.export-hole', $hole) }}"
                                color="blue"
                                tooltip="دریافت خروجی ایستگاه"
                                class="p-1 mr-2">
                            <x-icons.export class="w-4 h-4"></x-icons.export>
                        </x-tailwind-btn.link-btn>
                    </x-slot>
                </x-tailwind-list.item>
            @endforeach
        </x-tailwind-list.list>
    </div>

    <div class="mt-2">{{ $holes->links() }}</div>

    @push('scripts')
        <script>
            setTimeout(function () {

                window.location.href = window.location;
            }, 75000);
        </script>
    @endpush
</div>
