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


                                    <span class="font-bold text-lg text-blue-600 text-lg inline-block font-bold" style="direction: ltr">


{{--                        {{ round($hole->LastTemp,0) }}--}}
                                        {{ $hole->LastTemp}}
                            <x-icons.weather icon="celsius" class="w-5 h-5 inline"/>
                    </span>
                                    میباشد.


                                </p>
                                {{--                                <p class="text-sm">آخرین دمای دریافتی از ماهواره--}}
                                {{--                                    در تاریخ--}}
                                {{--                                    <span class="inline-block font-bold" style="direction: ltr">--}}
                                {{--                                            @if($current)--}}
                                {{--                                            {{ $current['updated_at'] ?? false ? verta($current['updated_at'])->format('Y/m/d H:i') : '--' }}--}}
                                {{--                                        @endif--}}
                                {{--                                        </span>--}}
                                {{--                                    برابر--}}


                                {{--                                    <span class="font-bold text-lg text-blue-600 text-lg inline-block font-bold" style="direction: ltr">--}}


                                {{--                                            {{ $current['temp']??'--'}}--}}
                                {{--                                                    <x-icons.weather icon="celsius" class="w-5 h-5 inline"/>--}}
                                {{--                                            </span>--}}
                                {{--                                    میباشد.--}}


                                {{--                                </p>--}}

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
                            {{isset($current['cloud_cover'])?$current['cloud_cover']:'--'}}
                        </p>

                    </x-tailwind-badge.badge>
                    <x-tailwind-badge.badge class="m-1 p-1" color="red">


                        <svg class="text-red-600" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 256 256"><path fill="currentColor" d="M208.49 120.49a12 12 0 0 1-17 0L140 69v147a12 12 0 0 1-24 0V69l-51.51 51.49a12 12 0 0 1-17-17l72-72a12 12 0 0 1 17 0l72 72a12 12 0 0 1 0 17"/></svg>
                        حداکثر دماارسالی دستگاه:
                        <p style="direction: ltr;display: inline-block">
                             <span class="font-bold" style="direction: ltr">

                                {{ $max ? round($max,1) : '--' }}
                                &deg;

                            </span>
                        </p>

                    </x-tailwind-badge.badge>


                    <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                        <svg class="text-blue-600" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 256 256"><path fill="currentColor" d="m208.49 152.49l-72 72a12 12 0 0 1-17 0l-72-72a12 12 0 0 1 17-17L116 187V40a12 12 0 0 1 24 0v147l51.51-51.52a12 12 0 0 1 17 17Z"/></svg>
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
                            @if(isset($today['max_temp']))
                                {{$today['max_temp']??'--' }}
                            @endif
                            {{--                                {{$current['max_temp']}}--}}
                        </p>

                    </x-tailwind-badge.badge>

                    <x-tailwind-badge.badge class="m-1 p-1" color="blue">


                        <x-icons.weather icon="temperature" class="w-4 h-4 mx-2"/>
                        حداقل دماپیشبینی:
                        <p style="direction: ltr;display: inline-block">
                            @if(isset($today['min_temp']))
                                {{$today['min_temp']??'--'}}
                            @endif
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

                    {{--                    <x-tailwind-badge.badge class="m-1 p-1" color="gray">--}}
                    {{--                        <x-icons.hole class="w-4 h-4 ml-1"/>--}}
                    {{--                        باغ--}}
                    {{--                        {{ \App\Models\Piece::query()->find(\Kavoshgaran\Session\SessionManager::getPieceId())->Name }}--}}

                    {{--                    </x-tailwind-badge.badge>--}}

                    <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                        <p class="my-1 text-xs">
                            {{ $hole->township->standard_name }}
                        </p>

                    </x-tailwind-badge.badge>


                </x-slot>

            </x-tailwind-list.item>


            <div class="mt-2 border  bg-blue-50 text-blue-500 w-full flex-column text-sm items-center justify-center px-3 py-5 shadow rounded-md bg-white border border-blue-500">

                @php
                    //                    $date = date('Y-m-d');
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

                <svg class="w-24 h-24  inline-block" xmlns="http://www.w3.org/2000/svg" width="512" height="512" viewBox="0 0 512 512"><defs><symbol id="meteoconsThermometerColder0" viewBox="0 0 72 168"><circle cx="36" cy="132" r="36" fill="#2885c7"/><path fill="none" stroke="#2885c7" stroke-linecap="round" stroke-miterlimit="10" stroke-width="24" d="M36 12v120"><animateTransform attributeName="transform" calcMode="spline" dur="1s" keySplines=".42, 0, .58, 1; .42, 0, .58, 1" repeatCount="indefinite" type="translate" values="0 0; 0 18; 0 0"/></path></symbol><symbol id="meteoconsThermometerColder1" viewBox="0 0 118 278"><path fill="none" stroke="#cbd5e1" stroke-linecap="round" stroke-linejoin="round" stroke-width="6" d="M115 218.2c0 31.4-25 56.8-56 56.8S3 249.6 3 218.2a57 57 0 0 1 24-46.6V35.5a32 32 0 1 1 64 0v136a57 57 0 0 1 24 46.7ZM63 83h28M63 51h28m-28 64h28"/></symbol><symbol id="meteoconsThermometerColder2" viewBox="0 0 118 278"><use width="72" height="168" href="#meteoconsThermometerColder0" transform="translate(23 87)"/><use width="118" height="278" href="#meteoconsThermometerColder1"/></symbol></defs><use width="118" height="278" href="#meteoconsThermometerColder2" transform="translate(197 117)"/><path fill="#2a81bf" d="M372.5 271a4.6 4.6 0 0 0-3.2 1.3L350 290.7l-19.3-18.4a4.6 4.6 0 0 0-6.4 0a4.1 4.1 0 0 0 0 6l22.5 21.4a4.6 4.6 0 0 0 6.4 0l22.5-21.4a4.1 4.1 0 0 0 0-6a4.6 4.6 0 0 0-3.2-1.3Z" opacity="0"><animateTransform attributeName="transform" begin="-1.2s" calcMode="spline" dur="3s" keySplines=".55, 0, .1, 1; .55, 0, .1, 1" repeatCount="indefinite" type="translate" values="0 -30; 0 0; 0 30"/><animate attributeName="opacity" begin="-1.2s" calcMode="spline" dur="3s" keySplines=".55, 0, .1, 1; .55, 0, .1, 1" repeatCount="indefinite" values="0; 1; 0"/></path><path fill="#2a81bf" d="M372.5 244a4.6 4.6 0 0 0-3.2 1.3L350 263.7l-19.3-18.4a4.6 4.6 0 0 0-6.4 0a4.1 4.1 0 0 0 0 6l22.5 21.4a4.6 4.6 0 0 0 6.4 0l22.5-21.4a4.1 4.1 0 0 0 0-6a4.6 4.6 0 0 0-3.2-1.3Z" opacity="0"><animateTransform attributeName="transform" begin="-1.1s" calcMode="spline" dur="3s" keySplines=".55, 0, .1, 1; .55, 0, .1, 1" repeatCount="indefinite" type="translate" values="0 -30; 0 0; 0 30"/><animate attributeName="opacity" begin="-1.1s" calcMode="spline" dur="3s" keySplines=".55, 0, .1, 1; .55, 0, .1, 1" repeatCount="indefinite" values="0; 1; 0"/></path><path fill="#2a81bf" d="M372.5 217a4.6 4.6 0 0 0-3.2 1.3L350 236.7l-19.3-18.4a4.6 4.6 0 0 0-6.4 0a4.1 4.1 0 0 0 0 6l22.5 21.4a4.6 4.6 0 0 0 6.4 0l22.5-21.4a4.1 4.1 0 0 0 0-6a4.6 4.6 0 0 0-3.2-1.3Z" opacity="0"><animateTransform attributeName="transform" begin="-1s" calcMode="spline" dur="3s" keySplines=".55, 0, .1, 1; .55, 0, .1, 1" repeatCount="indefinite" type="translate" values="0 -30; 0 0; 0 30"/><animate attributeName="opacity" begin="-1s" calcMode="spline" dur="3s" keySplines=".55, 0, .1, 1; .55, 0, .1, 1" repeatCount="indefinite" values="0; 1; 0"/></path></svg>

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


    <div class="mt-2  mb-2 border  bg-red-100 text-red-500 w-full flex-column text-sm items-center justify-center px-3 py-5 shadow rounded-md bg-white border border-red-500">

        <svg class="w-24 h-24 inline-block" xmlns="http://www.w3.org/2000/svg" width="512" height="512" viewBox="0 0 512 512">

            <defs>

                <symbol id="meteoconsThermometerHot0" viewBox="0 0 72 168">
                    <circle cx="36" cy="132" r="36" fill="#ef4444"/>

                    <path
                            fill="none"
                            stroke="#ef4444"
                            stroke-linecap="round"
                            stroke-miterlimit="10"
                            stroke-width="24"
                            d="M36 12v120">

                        <animateTransform
                                attributeName="transform"
                                calcMode="spline"
                                dur="1s"
                                keySplines=".42, 0, .58, 1; .42, 0, .58, 1"
                                repeatCount="indefinite"
                                type="translate"
                                values="0 0; 0 -12; 0 0"/>
                    </path>
                </symbol>

                <symbol id="meteoconsThermometerHot1" viewBox="0 0 118 278">
                    <path
                            fill="none"
                            stroke="#fca5a5"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="6"
                            d="M115 218.2c0 31.4-25 56.8-56 56.8S3 249.6 3 218.2a57 57 0 0 1 24-46.6V35.5a32 32 0 1 1 64 0v136a57 57 0 0 1 24 46.7ZM63 83h28M63 51h28m-28 64h28"/>
                </symbol>

                <symbol id="meteoconsThermometerHot2" viewBox="0 0 118 278">
                    <use width="72" height="168" href="#meteoconsThermometerHot0" transform="translate(23 87)"/>
                    <use width="118" height="278" href="#meteoconsThermometerHot1"/>
                </symbol>

            </defs>

            <use
                    width="118"
                    height="278"
                    href="#meteoconsThermometerHot2"
                    transform="translate(197 117)"/>

            <!-- فلش‌های رو به بالا -->

            <path fill="#ef4444"
                  d="M350 210l-22 22a4 4 0 0 0 0 6a4 4 0 0 0 6 0l16-16l16 16a4 4 0 0 0 6 0a4 4 0 0 0 0-6Z"
                  opacity="0">

                <animateTransform
                        attributeName="transform"
                        begin="-1.2s"
                        calcMode="spline"
                        dur="3s"
                        keySplines=".55, 0, .1, 1; .55, 0, .1, 1"
                        repeatCount="indefinite"
                        type="translate"
                        values="0 30; 0 0; 0 -30"/>

                <animate
                        attributeName="opacity"
                        begin="-1.2s"
                        calcMode="spline"
                        dur="3s"
                        keySplines=".55, 0, .1, 1; .55, 0, .1, 1"
                        repeatCount="indefinite"
                        values="0;1;0"/>
            </path>

            <path fill="#ef4444"
                  d="M350 180l-22 22a4 4 0 0 0 0 6a4 4 0 0 0 6 0l16-16l16 16a4 4 0 0 0 6 0a4 4 0 0 0 0-6Z"
                  opacity="0">

                <animateTransform
                        attributeName="transform"
                        begin="-1s"
                        calcMode="spline"
                        dur="3s"
                        keySplines=".55, 0, .1, 1; .55, 0, .1, 1"
                        repeatCount="indefinite"
                        type="translate"
                        values="0 30; 0 0; 0 -30"/>

                <animate
                        attributeName="opacity"
                        begin="-1s"
                        calcMode="spline"
                        dur="3s"
                        keySplines=".55, 0, .1, 1; .55, 0, .1, 1"
                        repeatCount="indefinite"
                        values="0;1;0"/>
            </path>

        </svg>

        <span class="w-full text-right pb-2 font-bold">
                         احتمال گرمازدگی روزانه براساس دمای دریافتی از دستگاه
                        :
                    </span>
        سامانه منتظر دریافت دمای هوا دو ساعت قبل از طلوع آفتاب  می باشد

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
                    @if($dailyForecast)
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

                                @if(isset($daily['max_temp']))
                                    <span class="font-bold">
                                    <sup class="degree">°</sup>
                                {{$daily['max_temp']?round($daily['max_temp'],1):'--'}}

                                    </span>
                                @endif

                    </span>

                                        <span class="m-1 flex text-blue-500 border border-blue-300 text-center rounded-md p-1">
                        <x-icons.weather icon="temperature" class="w-4 h-4 ml-1 font-bold"/>
{{--                        {{ round($obj->daily[$i]->temp->min,1) }}--}}
                                            @if($daily)
                                                <span class="font-bold">
                                        <sup class="degree">°</sup>

                                        {{isset($daily['min_temp'])?round($daily['min_temp'],1):'--'}}

                                                </span>
                                            @endif

                    </span>

                                        <span
                                                class="m-1 flex text-yellow-500 border border-yellow-300 text-center rounded-md p-1">
                        <x-icons.weather icon="wind" class="w-4 h-4 ml-1 font-bold"/>
                                            <span class="font-bold">
                                                @if(isset($daily['wind_speed']))
                                                    {{$daily['wind_speed']??'--'}}Km/h
                                                @endif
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
                                                @if($daily)
                                                    {{isset($daily['rain_chance'])?$daily['rain_chance']:'--'}}%
                                                @endif
                                                </span>
                    </span>
                                    </div>

                                    @if($daily)
                                        @if(isset($daily['rain_chance']))
                                            @if($daily['rain_chance'] > 0.4)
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
                                                    {{(int) ($daily['rain_chance'] )}}%

                                                    وجود دارد.
                                                </div>
                                            @endif
                                        @endif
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
