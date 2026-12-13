<div>

    @push('head')
        <script src="{{ url('persian-datepicker/jquery-3.6.0.min.js') }}"></script>
        <script src="{{ url('persian-datepicker/persian-date.min.js') }}"></script>
        <script src="{{ url('persian-datepicker/persian-datepicker.min.js') }}"></script>
        <link rel="stylesheet" href="{{ url('persian-datepicker/persian-datepicker.min.css') }}">
    @endpush

    @push('scripts')
        <script>
            $(document).ready(function () {
                $("#date").pDatepicker({
                    format: 'YYYY/MM/DD',
                    initialValueType: 'gregorian',
                    onSelect: function (unix) {
                        // livewire.emit('setDate', String(unix));
                        window.location = '{{ route('company.weather-hole', $hole) }}?date=' + (new persianDate(unix)).toCalendar('gregorian').format('YYYY-MM-DD');
                    },
                });
            });
        </script>
    @endpush

    <a
            href="{{url(route('company.holes'))}}"
            class="bg-red-600 curser-pointer button-7 z-30 flex justify-center items-center rounded-full  hover:bg-red-800 absolute z-10 left-4 bottom-3 text-white p-2 h-16 w-16 rounded-full active:shadow-lg mouse shadow transition ease-in duration-200 focus:outline-none"
            style="z-index: 999;cursor: pointer;">
        <svg class="w-10 h-10 " xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48">
            <mask id="ipSBack0">
                <path fill="#fff" fill-rule="evenodd" stroke="#fff" stroke-linejoin="round" stroke-width="4"
                      d="M44 40.836c-4.893-5.973-9.238-9.362-13.036-10.168c-3.797-.805-7.412-.927-10.846-.365V41L4 23.545L20.118 7v10.167c6.349.05 11.746 2.328 16.192 6.833c4.445 4.505 7.009 10.117 7.69 16.836Z"
                      clip-rule="evenodd"/>
            </mask>
            <path fill="currentColor" d="M0 0h48v48H0z" mask="url(#ipSBack0)"/>
        </svg>

    </a>

    <div class="my-4">
        <div class="flex flex-wrap">
            <x-tailwind-list.item>

                <x-slot name="rslot">
                    <div class="w-full flex-column">
                        {{--                            <x-forecast-icon-open class="h-16 w-16 ">--}}

                        {{--                                <x-slot name="icon">--}}
                        {{--                                    {{$obj->current->weather[0]->icon}}--}}
                        {{--                                </x-slot>--}}

                        {{--                            </x-forecast-icon-open>--}}

                        <div class="lg:flex justify-start items-center">
                            <div>
                                <x-forecast-icon-weatherapi
                                        :icon="isset($current['icon'])?$current['icon']:'--'"
                                        class="w-24 md:w-16 h-24 md:h-16 ml-2"
                                />

                            </div>
                            <div>
                                <p class="text-sm">
                                    آخرین دمای دریافتی از دستگاه درمحدوده ایستگاه

                                    <u class="font-bold text-yellow-600 text-lg">
                                        ایستگاه
                                        {{ $hole->Name }}

                                    </u>
                                    در تاریخ
                                    <span class="inline-block font-bold" style="direction: ltr">
                            {{ $hole->getLastTempDateTimeText() }}
                        </span>
                                    برابربا


                                    <span class="font-bold text-lg text-blue-600 text-lg inline-block font-bold"
                                          style="direction: ltr">


{{--                        {{ round($hole->LastTemp,0) }}--}}
                                        {{ $hole->LastTemp}}
                            <x-icons.weather icon="celsius" class="w-5 h-5 inline"/>
                    </span>
                                    میباشد.


                                </p>
                                <p class="text-sm">آخرین دمای دریافتی از ماهواره
                                    در تاریخ
                                    <span class="inline-block font-bold" style="direction: ltr">
                                            @if($current)
                                            {{ $current['updated_at'] ?? false ? verta($current['updated_at'])->format('Y/m/d H:i') : '--' }}
                                        @endif
                                        </span>
                                    برابر


                                    <span class="font-bold text-lg text-blue-600 text-lg inline-block font-bold"
                                          style="direction: ltr">


                                            {{ $current['temp'] ?? '--'}}
                                                    <x-icons.weather icon="celsius" class="w-5 h-5 inline"/>
                                            </span>
                                    میباشد.


                                </p>

                            </div>


                        </div>


                    </div>
                </x-slot>

                <x-slot name="status">
                    @if($hole->PumpStatus)
                        <x-tailwind-status.status class="font-bold text-sm" color="green">
                            پمپ روشن
                        </x-tailwind-status.status>
                    @else
                        <x-tailwind-status.status class="font-bold text-sm" color="red">
                            پمپ خاموش
                        </x-tailwind-status.status>
                    @endif
                </x-slot>

                <x-slot name="title"></x-slot>


                <x-slot name="badges">
                    <x-tailwind-badge.badge class="m-1 p-1" color="blue" style="color: rgb(13 148 136);">
                        <x-icons.cloud icon="cloud" class="w-4 h-4 mx-2"/>
                        درصد ابرناکی:
                        %
                        <p style="direction: ltr;display: inline-block">
                            {{--                                {{ $obj->daily[0]->clouds }}--}}
                            {{ isset($current['cloud_cover'])?$current['cloud_cover']:'--'}}
                        </p>

                    </x-tailwind-badge.badge>
                    <x-tailwind-badge.badge class="m-1 p-1" color="red">


                        <svg class="text-red-600" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em"
                             viewBox="0 0 256 256">
                            <path fill="currentColor"
                                  d="M208.49 120.49a12 12 0 0 1-17 0L140 69v147a12 12 0 0 1-24 0V69l-51.51 51.49a12 12 0 0 1-17-17l72-72a12 12 0 0 1 17 0l72 72a12 12 0 0 1 0 17"/>
                        </svg>
                        حداکثر دماارسالی دستگاه:
                        <p style="direction: ltr;display: inline-block">
                             <span class="font-bold" style="direction: ltr">

                                {{ $max ? round($max,1) : '--' }}
                                &deg;

                            </span>
                        </p>

                    </x-tailwind-badge.badge>


                    <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                        <svg class="text-blue-600" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em"
                             viewBox="0 0 256 256">
                            <path fill="currentColor"
                                  d="m208.49 152.49l-72 72a12 12 0 0 1-17 0l-72-72a12 12 0 0 1 17-17L116 187V40a12 12 0 0 1 24 0v147l51.51-51.52a12 12 0 0 1 17 17Z"/>
                        </svg>
                        حداقل دما ارسالی دستگاه:
                        <p style="direction: ltr;display: inline-block">
                            <span class="font-bold mr-3" style="direction: ltr">

                                {{ $min ? round($min,1) : '--' }}
                                &deg;

                            </span>
                        </p>

                    </x-tailwind-badge.badge>


                    <x-tailwind-badge.badge class="m-1 p-1" color="red">

                        <x-icons.weather icon="temperature" class="w-4 h-4 mx-2"/>
                        حداکثر دما پیشبینی:
                        <p style="direction: ltr;display: inline-block">
                            {{--                                {{ $obj->daily[0]->temp->max }}--}}
                            {{isset($today['max_temp'])?$today['max_temp']: '--' }}
                            {{--                                {{$current['max_temp']}}--}}
                        </p>

                    </x-tailwind-badge.badge>

                    <x-tailwind-badge.badge class="m-1 p-1" color="blue">


                        <x-icons.weather icon="temperature" class="w-4 h-4 mx-2"/>
                        حداقل دماپیشبینی:
                        <p style="direction: ltr;display: inline-block">
                            {{isset($today['min_temp'])?$today['min_temp']: '--'}}
                        </p>

                    </x-tailwind-badge.badge>

                    <x-tailwind-badge.badge class="m-1 p-1" color="pink">

                        آخرین دمای دستگاه:
                        <x-icons.weather icon="celsius" class="w-4 h-4 ml-1"/>


                        <p style="direction: ltr;display: inline-block">
                            {{$hole->LastTemp }}
                        </p>


                    </x-tailwind-badge.badge>

                    <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                        <x-icons.weather icon="wind" class="w-4 h-4 ml-1"/>
                        سرعت باد:
                        {{--       {{ $obj->current->wind_speed }}--}}
                        {{ $hole->LastWindSpeed }}
                    </x-tailwind-badge.badge>

                    <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                        <x-icons.weather icon="humidity" class="w-4 h-4 ml-1"/>
                        رطوبت:
                        {{--                            {{ $obj->current->humidity*100 }}--}}
                        {{ $hole->LastRotobat }}
                    </x-tailwind-badge.badge>

                    @if(isNimeAvvalSaleJalali())
                        <x-tailwind-badge.badge class="m-1 p-1" color="red">
                            نیاز گرمایی تامین شده :
                            {{ App\Repository\TempRepository::sumHighTempEmsalInHours($hole->id) }}
                        </x-tailwind-badge.badge>
                    @endif
                    <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                        نیاز سرمایی تامین شده :
                        {{ App\Repository\TempRepository::sumNiazSarmaieTempInHours($hole->id) }}
                    </x-tailwind-badge.badge>

                    {{--                        <x-tailwind-badge.badge class="m-1 p-1" color="gray">--}}
                    {{--                            <x-icons.hole class="w-4 h-4 ml-1"/>--}}
                    {{--                            باغ--}}
                    {{--                            {{ \App\Models\Piece::query()->find(\Kavoshgaran\Session\SessionManager::getPieceId())->Name }}--}}

                    {{--                        </x-tailwind-badge.badge>--}}

                    <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                        <p class="my-1 text-xs">
                            {{ $hole->township->standard_name }}
                        </p>

                    </x-tailwind-badge.badge>


                </x-slot>

            </x-tailwind-list.item>


            <div
                    class="mt-2 border  bg-blue-50 text-blue-500 w-full flex-column text-sm items-center justify-center px-3 py-5 shadow rounded-md bg-white border border-blue-500">

                @php
                    //                        $date = date('Y-m-d');
                                            $percentSarmazadegi = \Kavoshgaran\Frostbite\EmpiricalFrostbiteCalculator::calculate($hole,$date);

                                                        try {
                                                        if($percentSarmazadegi->hasError()){
                                                                    $percentSarmazadegi = $percentSarmazadegi->getErrorMessage();
                                                                }
                                                                else {
                                                                    $percentSarmazadegi = round($percentSarmazadegi->getValue()->getPossibility(),2);
                                                            if ($percentSarmazadegi<=50)
                                                                $percentSarmazadegi = "احتمال سرمازدگی کم ($percentSarmazadegi%) می باشد.";
                                                            else
                                                                $percentSarmazadegi = "احتمال سرمازدگی زیاد ($percentSarmazadegi%) می باشد.";
                                                         }
                                                        }
                                                        catch (Exception $e){
                                                        $percentSarmazadegi = " خطا در محاسبه سرمازدگی";
                                                        }
                @endphp

                <svg class="w-16 h-16 inline-block" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" role="img"
                     width="1em" height="1em" preserveAspectRatio="xMidYMid meet" viewBox="0 0 128 128">
                    <path fill="#FFF"
                          d="M63.03 5.38L16.79 20.85l-6.58 3.79l-.83 24.84l5.95 43.37l30.91 16.7l19.7 7.1l14.53-5.95l34.17-15.67s3.34-.27 1.78-5.38s.42-53.34.42-53.34l.18-11.58s-.02-2.73-9.07-4.71S63.03 5.38 63.03 5.38z"
                          opacity=".5"/>
                    <path fill="#7EC8EE"
                          d="m9.31 25.82l54.45 24.9l52.26-23.8s.27 63.47-.55 63.75c-.41.14-51.16-19.7-51.16-19.7l-49.79 19.7l-4.93-54.73l-.28-10.12z"
                          opacity=".7"/>
                    <path fill="#63ABDE"
                          d="m65.95 116.65l-25.45-9.3l-25.17-14.5l-.82-2.19l47.88-21.62l53.08 21.62l-.82 4.38l-21.61 10.39z"
                          opacity=".7"/>
                    <path fill="#B0E4FF"
                          d="M62.94 5.02L15.33 21.16l-6.02 4.66l8.21 3.83L61.57 48.8l3.56-.55l50.89-24.35z"
                          opacity=".7"/>
                    <path fill="#37B4E2"
                          d="M116.84 89.59c-1.5-1.5-31.75-13.7-37.53-16.24c-5.78-2.54-8.33-4.16-9.37-6.71s-3.12-45.8-3.12-48.57s-.33-10.85-3.46-10.86c-2.57-.01-3.12 7.34-3.12 11.19c0 3.85-1.03 44.81-1.98 48.35c-1.16 4.36-12.04 7.97-21.39 12.37c-9.36 4.4-21.84 7.83-22.36 11.53c-.51 3.7 2.06 4.62 6.83 7.92c1.95 1.35 8.17 4.83 15.41 8.42c10.49 5.2 23.16 10.42 28.38 10.51c7.35.13 18.19-5.83 29.67-11.2c11.27-5.27 21.34-9.5 22.15-11.46c1.25-3.01 1.4-3.75-.11-5.25zm-22.96 12.67c-7.5 3.42-24.98 11.1-29.03 11.45c-4.05.35-18.52-6.52-24.98-9.6c-7.29-3.47-21.39-10.76-20.59-12.61c.81-1.85 9.6-4.86 21.74-9.83c12.14-4.97 23.01-9.14 23.01-9.14s7.52 2.68 20.7 8.33C97.68 86.41 112.83 93 112.83 93s-9.81 5.09-18.95 9.26z"/>
                    <path fill="#58C4FD"
                          d="M63.56 3.92c-4.11-.57-12.68 3.86-24.4 7.86c-12.51 4.27-23.06 7.12-26.74 8.96c-3.03 1.52-4.55 4-4.69 7.31c-.13 3.3-.41 12.67 2.07 36.65c.76 7.3 3.53 25.86 3.89 27.17c1.85 6.73 4.93 1.91 4.24-3.33c-.49-3.7-2.07-12.13-3.45-26.33s-2.76-32.11-1.52-35.15s9.19-5.38 14.75-7.03c17.23-5.1 32.53-11.85 35.84-11.85s25.77 8.13 29.5 9.51c3.72 1.38 19.71 5.93 20.54 8.13s.14 58.58.28 61.61c.14 3.03-.65 6.83 1.59 7.24c2.25.4 2.82-3.38 2.82-6s-.14-27.7.14-39.14c.28-11.44 2.07-22.6-1.1-26.6s-12.96-6.06-29.22-11.72C77.96 7.7 67.55 4.47 63.56 3.92z"/>
                    <radialGradient id="svgIDa" cx="61.845" cy="58.67" r="46.169"
                                    gradientTransform="matrix(-.7728 .6347 -.8463 -1.0304 159.288 79.872)"
                                    gradientUnits="userSpaceOnUse">
                        <stop offset=".1" stop-color="#FFF" stop-opacity=".9"/>
                        <stop offset="1" stop-color="#FCFCFC" stop-opacity="0"/>
                    </radialGradient>
                    <path fill="url(#svgIDa)"
                          d="m15.32 29.69l47.96 21.92l2.48 61.2l-5.36 1.23l-36.54-16.26l-8.53-4.93l-5.74-56.91l1.31-8.31z"/>
                    <radialGradient id="svgIDb" cx="69.465" cy="53.845" r="54.634"
                                    gradientTransform="matrix(.8254 .5645 -.6684 .9774 48.117 -37.996)"
                                    gradientUnits="userSpaceOnUse">
                        <stop offset=".152" stop-color="#32AFE0" stop-opacity=".9"/>
                        <stop offset=".963" stop-color="#32AFE0" stop-opacity="0"/>
                    </radialGradient>
                    <path fill="url(#svgIDb)"
                          d="m64.52 51.89l.97 63.54l43.41-17.51l6.48-4.55l-.37-5.52l2.02-63.12l-6.61 1.66z"/>
                    <radialGradient id="svgIDc" cx="63.646" cy="49.481" r="47.148"
                                    gradientTransform="matrix(-.002 -1 2.0491 -.0041 -37.616 113.33)"
                                    gradientUnits="userSpaceOnUse">
                        <stop offset=".256" stop-color="#67CCF9" stop-opacity=".9"/>
                        <stop offset=".416" stop-color="#6CCDF9" stop-opacity=".674"/>
                        <stop offset=".616" stop-color="#7CD1F9" stop-opacity=".392"/>
                        <stop offset=".837" stop-color="#95D8F9" stop-opacity=".081"/>
                        <stop offset=".895" stop-color="#9DDAF9" stop-opacity="0"/>
                    </radialGradient>
                    <path fill="url(#svgIDc)"
                          d="m15.87 31.2l25.91 11.85l21.71 8.75l51.07-25.7l1.18-1.11L62.67 6.11L13.8 21.96l-4.96 3.59l.14 3.17z"/>
                    <path fill="#37B5E1"
                          d="M7.81 102.12c.91 2.5 3.8 5.52 9.68 6.45c4.86.77 7.96-.11 10.3-1.49c2.12-1.25 2.74-4.09 2.65-5.39c-.12-1.63-1.83-4.04-3.8-5.05c-1.98-1.02-19.46 3.76-18.83 5.48z"/>
                    <path fill="#B0E3FD"
                          d="M12 93.94c-3.24 1.88-6.55 6.11-3.61 9.05s13.82 3.71 18-.1c4.19-3.8-.77-7.89-4.14-9.39s-6.93-1.49-10.25.44z"/>
                    <path fill="#FDFEFE"
                          d="M10.94 97.31c-1.22.08-3.09 2.86-.14 4.91c3.66 2.55 8.76 1.01 8.42-.53s-3.9-1.44-5.34-2.26c-1.45-.82-1.55-2.22-2.94-2.12z"/>
                    <path fill="#37B5E1"
                          d="M28.71 118.38c-1.01 2.27.05 4.89 4.66 6.03c7.22 1.78 11.83-.8 13.37-2.29c1.54-1.49 1.73-3.85.91-4.62c-.82-.76-18.94.88-18.94.88z"/>
                    <path fill="#B0E4FF"
                          d="M37.46 113.82c-5.82.3-8.46 3.15-8.7 4.5c-.24 1.35 2.58 3.95 8.99 3.64c8.71-.42 10.11-4.19 10.11-4.19s-2.07-4.38-10.4-3.95z"/>
                    <path fill="#FFF"
                          d="M35.78 116.32c-1.22-.79-3.03-.29-4.14.48c-.89.62-1.34 2.07-.72 2.84c1.01 1.25 3.03.87 4.24.1c1.19-.77 1.96-2.55.62-3.42zm-9.37-94.57c-1.74-2.56-8.72.22-11.4 1.69s-4.25 3.33-3.98 5.4s3.76 3.11 7.58 4.8c3.82 1.69 32.87 14.9 35.06 16.08c3.12 1.69 6.47 3.86 7.47 10.41c.65 4.31 2.44 45.69 2.51 47.11c.16 3.36-.13 8.23 1.9 8.15c1.78-.07 1.42-4.5 1.37-8.21c-.05-3.71.31-44.05.32-46.78c.02-3.41 1.12-7.25 3.41-9.27s6.64-4.58 11.8-7.21c6.18-3.14 19.97-9.92 25.2-12.26s8.23-3.05 8.23-5.62s-11.89-6.11-13.3-6.22c-1.42-.11-2.94.38-2.62 2.13c.33 1.74 1.66 4.71-1.01 7.05s-8.45 5.52-11.75 7.18c-5.69 2.85-19.41 10.09-24.1 9.76c-4.69-.33-7.63-1.15-14.67-4.09c-7.03-2.94-15.49-7.2-19.63-9.43c-2.94-1.59-4.96-3.93-4.8-6.38c.18-2.44 3.92-2.08 2.41-4.29zm17.34-5.89c.67 1.73 6.71-.05 9.6-.93c2.89-.87 7.85-2.45 10.8-2.62c2.94-.16 12.81 2.84 15.32 3.33c2.51.49 4.69.6 5.23-.27s-3-2.78-7.96-4.47S66 6.54 63.54 6.86c-2.54.34-7.99 2.83-12.32 4.36c-2.62.93-8.29 2.51-7.47 4.64z"/>
                </svg>
                <span class="w-full text-right pb-2 font-bold">
                        احتمال سرمازدگی امشب براساس دمای دریافتی از دستگاه
                        :
                    </span>
                {{ $percentSarmazadegi }}

            </div>

            {{--                @if($obj->daily[0]->pop > 0.04)--}}

            {{--                    <div--}}
            {{--                            class="mt-2 bg-blue-50 text-blue-500 w-full flex-column text-sm items-center justify-center px-3 py-5 shadow rounded-md bg-white border">--}}
            {{--                                    <span class="text-right ml-2 font-bold">--}}
            {{--                                        پیش بینی پدیده جوی--}}
            {{--                                        :--}}
            {{--                                    </span>--}}
            {{--                        پیش بینی--}}
            {{--                        بارش--}}
            {{--                        با ضریب اطمینان--}}
            {{--                        {{ $obj->daily[0]->pop * 100 }}%--}}
            {{--                        وجود دارد.--}}
            {{--                    </div>--}}
            {{--                @endif--}}
        </div>
    </div>
    <div class="w-full flex flex-column text-right px-3 py-5 shadow rounded-md bg-white border">
        <div class="w-full" wire:ignore>
            <canvas style="width: 100%; height: 60vh;" id="chart"></canvas>
        </div>
    </div>

    <x-tailwind-tab.tab class="mt-4">

        <x-tailwind-tab.bar>
            <x-tailwind-tab.back-link url="{{ route('company.holes') }}"/>
            <x-tailwind-tab.button index="1">گذشته</x-tailwind-tab.button>
            <x-tailwind-tab.button index="3">روز های آینده</x-tailwind-tab.button>
            <x-tailwind-tab.button index="4"> دما سال های قبل</x-tailwind-tab.button>
            <x-tailwind-tab.button index="5"> ابرناکی</x-tailwind-tab.button>

        </x-tailwind-tab.bar>

        <x-tailwind-tab.contents>


            <x-tailwind-tab.content index="1">
                <div class="flex mb-2 justify-center">
                    <x-tailwind-btn.link-btn color="gray" class="m-1 p-2"
                                             href="{{ route('company.weather-hole', ['hole'=>$hole, 'date'=>\Carbon\Carbon::parse(en_num($date))->addDay()->toDateString()]) }}">
                        «
                    </x-tailwind-btn.link-btn>
                    <input id="date"
                           class="m-1 w-full md:w-1/3 lg:w-1/4 text-center border border-gray-500 bg-gray-100 rounded-md font-bold text-sm text-gray-500 uppercase hover:border-gray-300 active:border-gray-700 focus:outline-none focus:border-gray-200 focus:shadow-outline-gray disabled:opacity-25 transition ease-in-out duration-150"
                           value="{{ $date }}" type="text">
                    <x-tailwind-btn.link-btn color="gray" class="m-1 p-2"
                                             href="{{ route('company.weather-hole', ['hole'=>$hole, 'date'=>\Carbon\Carbon::parse(en_num($date))->subDay()->toDateString()]) }}">
                        »
                    </x-tailwind-btn.link-btn>
                </div>
                <div class="w-full mb-2 flex flex-column text-right px-3 py-5 shadow rounded-md bg-white border">
                    <div class="w-full" wire:ignore>
                        <canvas style="width: 100%; height: 60vh;" id="chart_past_temp"></canvas>
                    </div>
                </div>
                <div class="w-full mb-2   px-3 py-5 shadow rounded-md bg-white border">
                    <div class="flex flex-col">
                        <div class="overflow-x-auto sm:-mx-6 lg:-mx-8">
                            <div class="py-2 inline-block min-w-full sm:px-6 lg:px-8">
                                <div class="overflow-hidden">
                                    <div class="relative  border-gray-200" x-data="{selected:null}">

                                        <div type="button" class="cursor-pointer w-full px-8 py-6 text-left"
                                             @click="selected !== 3 ? selected = 3 : selected = null">
                                            <div class="font-bold text-center">
                                                <span>نمایش جدولی دماها
                                                  {{ $hole->Name }}
                                                </span>
                                                <svg
                                                        :class="{'transform transition-transform -rotate-180' : selected == 3}"
                                                        class=" inline-block text-2xl mx-2"
                                                        xmlns="http://www.w3.org/2000/svg" aria-hidden="true" role="img"
                                                        width="1em" height="1em" preserveAspectRatio="xMidYMid meet"
                                                        viewBox="0 0 24 24">
                                                    <path fill="currentColor"
                                                          d="m12 15.586l-4.293-4.293l-1.414 1.414L12 18.414l5.707-5.707l-1.414-1.414z"/>
                                                    <path fill="currentColor"
                                                          d="m17.707 7.707l-1.414-1.414L12 10.586L7.707 6.293L6.293 7.707L12 13.414z"/>
                                                </svg>

                                            </div>
                                        </div>

                                        <div class="relative overflow-hidden  transition-all max-h-0 duration-700"
                                             style="" x-ref="container3"
                                             x-bind:style="selected == 3 ? 'max-height: ' + $refs.container3.scrollHeight + 'px' : ''">
                                            <div class="p-6">
                                                <table class="min-w-full">
                                                    <thead class="border-b">
                                                    <tr>
                                                        <th scope="col"
                                                            class="text-sm font-medium text-gray-900 px-6 py-4 text-right">
                                                            #
                                                        </th>
                                                        <th scope="col"
                                                            class="text-sm font-medium text-gray-900 px-6 py-4 text-right">
                                                            ساعت
                                                        </th>
                                                        <th scope="col"
                                                            class="text-sm font-medium text-gray-900 px-6 py-4 text-right">
                                                            دما
                                                        </th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>

                                                    @foreach($temps as $i=> $temp)
                                                        <tr class="bg-white border-b">
                                                            <td class="text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">
                                                                {{$i+1}}
                                                            </td>
                                                            <td class="text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">
                                                                {{$temp->Time}}
                                                            </td>
                                                            <td class="text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">
                                                                <sup class="degree">°</sup>
                                                                {{$temp->temp}}

                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                    </tbody>
                                                </table>

                                            </div>
                                        </div>

                                    </div>


                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="w-full mb-2 flex flex-column text-right px-3 py-5 shadow rounded-md bg-white border">
                    <div class="w-full" wire:ignore>
                        <canvas style="width: 100%; height: 60vh;" id="chart_past_wind"></canvas>
                    </div>
                </div>
                <div class="w-full mb-2 flex flex-column text-right px-3 py-5 shadow rounded-md bg-white border">
                    <div class="w-full" wire:ignore>
                        <canvas style="width: 100%; height: 60vh;" id="chart_past_rotobat"></canvas>
                    </div>
                </div>
            </x-tailwind-tab.content>

            <x-tailwind-tab.content index="3">
                <div class="flex flex-wrap">
                    @php($i=0)
                    @if(isset($dailyForecast))
                        @foreach($dailyForecast as $key=> $daily)@php($i++)
                        @if(isset($daily['updated_at'])&& verta($daily['updated_at'])->formatDifference(verta()->startDay())!='الان')
                            <div

                                class="w-full my-1 flex flex-column flex-wrap items-center justify-center md:justify-start text-right px-3 py-5 shadow rounded-md bg-white border">

                            <x-forecast-icon-weatherapi
                                    :icon="$daily['icon'] ?? null"
                                    class="w-24 md:w-16 h-24 md:h-16 ml-2"
                            />


                            <div class="text-xs flex flex-wrap items-center justify-center md:justify-start">

                            <span
                                    class="text-center md:text-right w-full pb-2 font-bold text-sm ml-2 inline-block">
{{--                                @if($i==1)--}}
{{--                                    امروز--}}
{{--                                @elseif($i==2)--}}
{{--                                    فردا--}}
{{--                                @elseif($i==3)--}}
{{--                                    دو روز آینده--}}
{{--                                @elseif($i==4)--}}
{{--                                    سه روز آینده--}}
{{--                                @elseif($i==5)--}}
{{--                                    چهار روز آینده--}}
{{--                                @elseif($i==6)--}}
{{--                                    پنج روز آینده--}}
{{--                                @elseif($i==7)--}}
{{--                                    شیش روز آینده--}}
{{--                                @endif--}}
                                    {{ isset($daily['updated_at'])? verta($daily['updated_at'])->formatDifference(verta()->startDay()):'' }}
                                ({{isset($daily['updated_at'])? verta($daily['updated_at'])->format('%d %B'):'' }})

                            </span>
                                <div class="w-full"></div>
                                <div class="text-xs flex flex-wrap items-center justify-center md:justify-start">


                            <span class="m-1 flex text-red-500 border border-red-300 text-center rounded-md p-1">
                        <x-icons.weather icon="temperature" class="w-4 h-4 ml-1 font-bold"/>
{{--                        {{ round($obj->daily[$i]->temp->max,1) }}--}}

                                <span class="font-bold">
                                    <sup class="degree">°</sup>
                                {{isset($daily['max_temp']) ? round($daily['max_temp'],1) : '--'}}

                                    </span>

                    </span>

                                    <span class="m-1 flex text-blue-500 border border-blue-300 text-center rounded-md p-1">
                        <x-icons.weather icon="temperature" class="w-4 h-4 ml-1 font-bold"/>
{{--                        {{ round($obj->daily[$i]->temp->min,1) }}--}}
                                            <span class="font-bold">
                                                <sup class="degree">°</sup>
                                            {{ isset($daily['min_temp']) ?round($daily['min_temp'],1):'--'}}

                                                </span>

                    </span>

                                    <span
                                            class="m-1 flex text-yellow-500 border border-yellow-300 text-center rounded-md p-1">
                        <x-icons.weather icon="wind" class="w-4 h-4 ml-1 font-bold"/>
                                            <span class="font-bold">
                                            {{ isset($daily['wind_speed']) ? round($daily['wind_speed'],1) : '--'}}Km/h
                                                </span>
{{--                        {{ $obj->daily[$i]->wind_speed }}--}}
                    </span>

                                    {{--                                        <span class="m-1 flex text-blue-500 border border-blue-300 text-center rounded-md p-1">--}}
                                    {{--                         رطوبت هوا:--}}
                                    {{--                        %{{ $obj->daily[$i]->humidity }}--}}
                                    {{--                    </span>--}}
                                    <span class="m-1 flex text-purple-500 border border-purple-300 text-center rounded-md p-1">
                        <x-icons.weather icon="rain" class="w-4 h-4 ml-1 font-bold"/>
                                    احتمال بارش:

{{--                                            {{ $obj->daily[$i]->pop * 100 }}--}}
                                            <span class="font-bold">
                                            {{isset($daily['rain_chance'])?$daily['rain_chance']:'--'}}%
                                                </span>
                    </span>
                                </div>

                                @if($daily['rain_chance'] ?? 0 > 0.4)
                                    <div class="w-full"></div>
                                    <div class="text-blue-500">
                                    <span class="text-right ml-2 font-bold">
                                        پیش بینی پدیده جوی
                                        :
                                    </span>
                                        پیش بینی
                                        بارش
                                        با ضریب اطمینان
                                        {{--                                            {{ $obj->daily[$i]->pop * 100 }}--}}
                                        {{$daily['rain_chance'] ?? false? (int) ($daily['rain_chance'] ) : '--'}}%

                                        وجود دارد.
                                    </div>
                                @endif
                            </div>
                        </div>
                        @endif
                    @endforeach
                    @endif
                </div>
            </x-tailwind-tab.content>

            <x-tailwind-tab.content index="4">

                @for($i=verta()->year;$i>=1396;$i--)
                    <x-tailwind-list.list>
                        <x-tailwind-list.item>

                            <x-slot name="title">
                                سال
                                {{$i}}

                            </x-slot>

                            <div class="grid xl:grid-cols-3 xl:gap-4">
                                <div class="text-sm text-blue-600 p-3 mt-2  rounded-lg border border-blue-600">


                                    مجموع دمای زیر صفر:

                                    <p style="direction: ltr;display: inline-block;">
                                        {{ App\Repository\TempRepository::getSumTempZirSefrInHour( $hole->id , verta()->createJalaliDate($i,7,1)->datetime() ,verta()->createJalaliDate($i+1,1,1)->datetime()) }}

                                    </p>

                                    ساعت
                                </div>
                                <div class="text-sm text-yellow-600 p-3 mt-2 rounded-lg border border-yellow-600">

                                    مجموع دمای صفرتا7:

                                    <p style="direction: ltr;display: inline-block;">
                                        {{ App\Repository\TempRepository::getSumTempSefrTaHaftInHour( $hole->id , verta()->createJalaliDate($i,8,10)->datetime() ,verta()->createJalaliDate($i+1,1,1)->datetime()) }}
                                    </p>

                                    ساعت
                                </div>
                                <div class="text-sm text-red-600 p-3 mt-2 rounded-lg border border-red-600">


                                    مجموع دمای بالای 37:

                                    <p style="direction: ltr;display: inline-block;">
                                        {{ App\Repository\TempRepository::getSumTempHighInHour( $hole->id , verta()->createJalaliDate($i,1,1)->datetime() ,verta()->createJalaliDate($i+1,7,1)->datetime()) }}

                                    </p>

                                    ساعت
                                </div>
                            </div>


                            {{--
                                                        <x-slot name="badges">
                                                            <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                                                                مجموع دمای بین صفر تا هفت:

                                                            </x-tailwind-badge.badge>
                                                            <x-tailwind-badge.badge class="m-1 p-1" color="pink">
                                                                مجموع دمای بالای 37:

                                                            </x-tailwind-badge.badge>
                                                            <x-tailwind-badge.badge class="m-1 p-1" color="blue">

                                                                مجموع دمای زیر صفر

                                                                :
                                                            </x-tailwind-badge.badge>


                                                        </x-slot>
                            --}}
                        </x-tailwind-list.item>
                    </x-tailwind-list.list>
                @endfor


            </x-tailwind-tab.content>

            <x-tailwind-tab.content index="5">
                <div class="w-full mb-2   px-3 py-5 shadow rounded-md bg-white border">
                    <div class="flex flex-col">
                        <div class="overflow-x-auto sm:-mx-6 lg:-mx-8">
                            <div class="py-2 inline-block min-w-full sm:px-6 lg:px-8">
                                <div class="overflow-hidden">
                                    <div class="relative  border-gray-200">

                                        <div class="cursor-pointer w-full px-8 py-6 text-left">
                                            <div class="font-bold text-center">
                                                <span>نمایش جدولی درصد ابرناکی</span>
                                            </div>
                                        </div>

                                        <div class="relative overflow-hidden  transition-all ">
                                            <div class="p-6 lg:w-1/2 mx-auto">
                                                <table class="min-w-full">
                                                    <thead class="border-b">
                                                    <tr>
                                                        <th scope="col"
                                                            class="text-sm font-medium text-gray-900 px-6 py-4 text-right">
                                                            #
                                                        </th>
                                                        <th scope="col"
                                                            class="text-sm font-medium text-gray-900 px-6 py-4 text-right">
                                                            تاریخ
                                                        </th>
                                                        <th scope="col"
                                                            class="text-sm font-medium text-gray-900 px-6 py-4 text-right">
                                                            درصد
                                                        </th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    @foreach($cloudcovers as $key=> $cloudcover)
                                                        @if($cloudcover->cloudcover>=5)
                                                            <tr>
                                                                <td class="text-sm font-medium text-gray-900 px-6 py-4 text-right">
                                                                    {{$key}}
                                                                </td>
                                                                <td class="text-sm font-medium text-gray-900 px-6 py-4 text-right"
                                                                    style="direction: ltr;">
                                                                    {{verta($cloudcover->created_at)->format('Y/m/d H:i')}}
                                                                </td>
                                                                <td class="text-sm font-medium text-gray-900 px-6 py-4 text-right">
                                                                    {{ round($cloudcover->cloudcover,0) }}
                                                                    %
                                                                </td>
                                                            </tr>
                                                        @endif
                                                    @endforeach
                                                    </tbody>
                                                </table>

                                            </div>
                                        </div>

                                    </div>


                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </x-tailwind-tab.content>

        </x-tailwind-tab.contents>
    </x-tailwind-tab.tab>


    @push('scripts')
        <script src="{{ url('js/Chart.bundle.min.js') }}"></script>
        <script>

            document.addEventListener("DOMContentLoaded", function () {

                Chart.defaults.global.defaultFontFamily = 'Vazir';
                Chart.defaults.global.defaultFontStyle = 'bold';


                let chart_datasets = [];

                window.chart_past_temp = Chart.Line(document.getElementById('chart_past_temp').getContext('2d'), {
                    data: {
                        datasets: [{
                            label: 'دما',
                            backgroundColor: 'darkorange',
                            borderColor: 'orange',
                            data: [
                                    @foreach($temps as $temp)
                                {
                                    x: "{{$temp->Date.' '.$temp->Time}}",
                                    y: {{ $temp->temp ?? 0 }}
                                },
                                @endforeach
                            ],
                            fill: false,
                        }],
                    },
                    options: {
                        responsive: true,
                        hoverMode: 'index',
                        stacked: false,
                        title: {
                            display: true,
                            text: 'وضعیت جوی {{ $hole->Name .' '.verta($date)->formatJalaliDate()}}'
                        },
                        scales: {
                            xAxes: [{
                                type: 'time',
                                time: {
                                    displayFormats: {
                                        quarter: 'HH:mm',
                                    }
                                }
                            }]
                        }
                    }

                });
                window.chart_past_wind = Chart.Line(document.getElementById('chart_past_wind').getContext('2d'), {
                    data: {
                        datasets: [{
                            label: 'سرعت باد',
                            backgroundColor: 'hotpink',
                            borderColor: 'pink',
                            data: [
                                    @foreach($winds as $temp)
                                {
                                    x: "{{$temp->Date.' '.$temp->Time}}",
                                    y: {{ $temp->windspeed ?? 0 }}
                                },
                                @endforeach
                            ],
                            fill: false,
                        }],
                    },
                    options: {
                        responsive: true,
                        hoverMode: 'index',
                        stacked: false,
                        title: {
                            display: true,
                            text: 'وضعیت جوی {{ $hole->Name .' '.verta($date)->formatJalaliDate()}}'
                        },
                        scales: {
                            xAxes: [{
                                type: 'time',
                                time: {
                                    displayFormats: {
                                        quarter: 'HH:mm',
                                    }
                                }
                            }]
                        }
                    }
                });
                window.chart_past_rotobat = Chart.Line(document.getElementById('chart_past_rotobat').getContext('2d'), {
                    data: {
                        datasets: [{
                            label: 'رطوبت',
                            backgroundColor: 'deepskyblue',
                            borderColor: 'lightblue',
                            data: [
                                    @foreach($rotobats as $temp)
                                {
                                    x: "{{$temp->Date.' '.$temp->Time}}",
                                    y: {{ $temp->rotobat ?? 0 }}
                                },
                                @endforeach
                            ],
                            fill: false,
                        }],
                    },
                    options: {
                        responsive: true,
                        hoverMode: 'index',
                        stacked: false,
                        title: {
                            display: true,
                            text: 'وضعیت جوی {{ $hole->Name .' '.verta($date)->formatJalaliDate()}}'
                        },
                        scales: {
                            xAxes: [{
                                type: 'time',
                                time: {
                                    displayFormats: {
                                        quarter: 'HH:mm',
                                    }
                                }
                            }]
                        }
                    }
                });


                Chart.defaults.global.defaultFontFamily = 'Vazir';
                Chart.defaults.global.defaultFontStyle = 'bold';

                let chart_labels = [
                    @if(isset($hourlyForecast))
                    @foreach($hourlyForecast as $key => $hour)
                            @if(isset($hour['time']))
                        '{{ verta($hour['time'])->format('H:i') }}',
                    @endif
                    @endforeach
                    @endif
                ];

                chart_datasets.push({
                    label: 'دما',
                    backgroundColor: 'darkorange',
                    borderColor: 'orange',
                    data: [
                        @if(isset($hourlyForecast))
                        @foreach($hourlyForecast as $key => $hour)
                                @if(isset($hour['temp']))
                            '{{ $hour['temp'] ?? '--' }}',
                        @endif
                        @endforeach
                        @endif
                    ],
                    fill: false,
                });


                chart_datasets.push({
                    label: 'سرعت باد',
                    backgroundColor: 'green',
                    borderColor: 'green',
                    color: 'white',
                    data: [
                        @if(isset($hourlyForecast))
                        @foreach($hourlyForecast as $key => $hour)
                                @if(isset($hour['wind_speed']))
                            '{{ $hour['wind_speed'] ?? '--' }}',
                        @endif
                        @endforeach
                        @endif
                    ],
                    fill: false,
                });

                chart_datasets.push({
                    label: 'نقطه شبنم',
                    backgroundColor: 'mediumblue',
                    borderColor: 'mediumblue',
                    data: [
                        @if(isset($hourlyForecast))
                        @foreach($hourlyForecast as $key => $hour)
                                @if(isset($hour['dewpoint']))
                            '{{ $hour['dewpoint'] ?? '--' }}',
                        @endif
                        @endforeach
                        @endif
                    ],
                    fill: false,
                });

                chart_datasets.push({
                    label: 'رطوبت',
                    backgroundColor: 'deepskyblue',
                    borderColor: 'lightblue',
                    data: [
                        @if(isset($hourlyForecast))
                        @foreach($hourlyForecast as $key => $hour)
                                @if(isset($hour['humidity']))
                            '{{ $hour['humidity'] ?? '--' }}',

                            @endif
                        @endforeach
                        @endif
                    ],
                    fill: false,
                });

                let ctx = document.getElementById('chart');
                window.myLine = Chart.Line(ctx, {
                    data: {
                        labels: chart_labels,
                        datasets: chart_datasets,
                        pointRadius: 0,
                    },
                    options: {
                        responsive: true,
                        hoverMode: 'index',
                        stacked: false,

                        title: {
                            color: 'white',
                            display: true,
                            text: 'وضعیت جوی 24 ساعت ',
                        },
                    }
                });


            });

        </script>

    @endpush

</div>
