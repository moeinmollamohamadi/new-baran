<div>
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var marqueeContent = document.getElementById('marqueeContent');
                var contentWidth = marqueeContent.offsetWidth;
                var marquee = document.querySelector('.marquee');
                var marqueeWidth = marquee.offsetWidth;

                // Set initial position of the marquee content
                marqueeContent.style.right = marqueeWidth + 'px';

                // Set animation
                function animateMarquee() {
                    var duration = (contentWidth + marqueeWidth) * 15; // Adjust duration to control speed
                    marqueeContent.style.transition = 'transform ' + duration + 'ms linear';
                    marqueeContent.style.transform = 'translateX(+' + contentWidth + 'px)';

                    // Reset the position and animation after the duration
                    setTimeout(function() {
                        marqueeContent.style.transition = 'none';
                        marqueeContent.style.transform = 'translateX(' + marqueeWidth + 'px)';
                        setTimeout(animateMarquee, 20); // Small delay to trigger the animation
                    }, duration);
                }

                animateMarquee();
            });
        </script>
        <script>
            setTimeout(function () {

                window.location = window.location;
            }, 10000 * 75);

            function myFunction() {
                window.location = window.location;
            }
        </script>
        <script>
            function showTime() {
                var date = new Date();
                var h = date.getHours(); // 0 - 23
                var m = date.getMinutes(); // 0 - 59
                var s = date.getSeconds(); // 0 - 59


                h = (h < 10) ? "0" + h : h;
                m = (m < 10) ? "0" + m : m;
                s = (s < 10) ? "0" + s : s;

                var time = h + ":" + m + ":" + s + " ";
                document.getElementById("MyClockDisplay").innerText = time;

                setTimeout(showTime, 1000);

            }

            showTime();
        </script>
        <script type="text/javascript">
            window.onload = function () {
                @foreach($holes_chunk as $h)<?php $hole = $h['holes']->hole ?>
                Livewire.on('refresh_sent-{{$hole['id']}}', () => {
                    var seconds = 30;
                    setInterval(function () {
                        if (seconds >= 0)
                            document.getElementById('timer-{{$hole['id']}}').innerHTML = seconds--;
                    }, 1100);
                    setTimeout(function () {

                        window.location.href = window.location;
                    }, 30000);
                })
                @endforeach
            }
        </script>

    @endpush

    @push('head')
        <script src="{{url('swiper/package/swiper-bundle.min.js')}}"></script>
        <link href="{{url('swiper/package/swiper-bundle.min.css')}}" rel="stylesheet"/>
        <link rel="stylesheet" href="{{'leaflet/leaflet.css'}}"/>
        <link rel="stylesheet" href="{{url('leaflet/leaflet.css')}}"/>
        <script src="{{url('leaflet/leaflet.js')}}"></script>
        <script src="{{url('leaflet/lottie-player.js')}}"></script>

        {{--        <link href="{{url('codehim/demo.css')}}" rel="stylesheet"/>--}}
        <link href="{{url('codehim/style.css')}}" rel="stylesheet"/>

            <style>
                .marquee {
                    width: 100%;
                    height: 6vh;
                    overflow: hidden;
                    white-space: nowrap;
                    box-sizing: border-box;
                    position: relative;
                    direction: rtl; /* اضافه شده برای پشتیبانی از متن راست به چپ */
                }

                .marquee-content {
                    display: inline-block;
                    white-space: nowrap;
                    position: absolute;
                    will-change: transform;
                }

                .font-bold {
                    font-weight: bold;
                }

                .text-right {
                    text-align: right;
                }
            </style>

            <style>

            @media (min-width: 1024px) {
                .lg-absolute {
                    position: absolute;
                    bottom: 12%;
                }
            }

            .shadow-c {
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.4);
            }

            .bg-yellow-c-2 {
                background: #ff5100;
            }

            .eleven:hover {
                box-shadow: 0 0px 0px #bababa, inset 0 0 10px #bababa;
            }

            .eleven {
                box-shadow: 0 0 3px rgba(255, 255, 255, 0.4);

                display: inline-block;
                color: #383b3a;
                border-radius: 5px;
                transition: transform 2000ms;

            }

            .button {
                font-weight: 500;
                color: #ffffff;
                cursor: pointer;
                border: none;
            }
        </style>
        <style>
            .w-94 {
                width: 94%
            }

            .scroll::-webkit-scrollbar {
                width: 11px;
            }

            .scroll {
                scrollbar-width: thin;
                scrollbar-color: var(--thumbBG) var(--scrollbarBG);
            }

            .scroll::-webkit-scrollbar-track {
                background: var(--scrollbarBG);
            }

            .scroll::-webkit-scrollbar-thumb {
                background-color: rgba(0, 0, 0, 0.48);
                border-radius: 6px;

            }

            @supports (-webkit-backdrop-filter: none) or (backdrop-filter: none) {
                .bg-blur {
                    background-color: rgba(255, 255, 255, 0.51);
                    backdrop-filter: blur(45px);
                }
            }

            /* slightly transparent fallback for Firefox (not supporting backdrop-filter) */
            @supports not ((-webkit-backdrop-filter: none) or (backdrop-filter: none)) {
                .bg-blur {
                    background-color: rgba(152, 189, 224, 0.33);
                }
            }

            .bg {
                /*background-image: url('https://havakav.ir/img/clear-night.jpg');*/
                background: url({{url('img/sky-g2f9c7e4c2_1920.jpg')}}), linear-gradient(#043c6a, #a7d1ff);
                color: #ffffff;
                background-repeat: no-repeat;
                background-attachment: fixed;
                background-position: center;
                background-size: cover;
            }
        </style>
        <style>


            :root {
                --primary-color: #f6f7fb;
                --white-color: #fff;
                --black-color: #18191a;
                --red-color: #e74c3c;
            }


            .container {

                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 10px;
                border-radius: 100%;

            }

            .container .clock {
                display: flex;
                height: 100px;
                width: 100px;
                border-radius: 100%;
                align-items: center;
                justify-content: center;
                background: var(--white-color);
                position: relative;
            }

            .clock label {
                position: absolute;
                inset: -6px;
                text-align: center;
                transform: rotate(calc(var(--i) * (360deg / 12)));
            }

            .clock label span {
                display: inline-block;
                font-size: 10px;
                font-weight: 600;
                color: var(--black-color);
                transform: rotate(calc(var(--i) * (-360deg / 12)));
            }

            .container .indicator {
                position: absolute;
                height: 5px;
                width: 5px;
                display: flex;
                justify-content: center;
            }

            .indicator::before {
                content: "";
                position: absolute;
                height: 100%;
                width: 100%;
                border-radius: 50%;
                z-index: 100;
                background: var(--black-color);
                border: 4px solid var(--red-color);
            }

            .indicator .hand {
                position: absolute;
                height: 36px;
                width: 2px;
                bottom: 0;
                border-radius: 25px;
                transform-origin: bottom;
                background: var(--red-color);
            }

            .hand.minute {
                height: 30px;
                width: 2px;
                background: var(--black-color);
            }

            .hand.hour {
                height: 33px;
                width: 2px;
                background: var(--black-color);
            }

            .shadow-c {
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.4);
            }

            .bg-blur {
                background: rgb(210 210 210 / 25%);
                box-shadow: 0 0 5px rgba(255, 255, 255, 0.6);
                backdrop-filter: blur(5px);
                -webkit-backdrop-filter: blur(5px);
            }

            #timedate {
                font: small-caps lighter 43px/150% "Segoe UI", Frutiger, "Frutiger Linotype", "Dejavu Sans", "Helvetica Neue", Arial, sans-serif;
                text-align: left;
                width: 50%;
                margin: 40px auto;
                color: #fff;
                border-left: 3px solid #ed1f24;
                padding: 20px;
            }
        </style>
        <style>

            #clock {
                text-align: center;
                color: #e5f9ff;
                text-shadow: 0 0 20px #007093, 0 0 20px rgba(10, 175, 230, 0);
            }

            #clock .time {
                letter-spacing: 0.05em;
                font-size: 35px;
                padding: 0px 0;
            }

            #clock .date {
                font-size: 14px;
            }

            #clock .text {
                font-size: 12px;
                padding: 10px 0 0;
            }

            #bg {
                background: #0f3854;
                background: radial-gradient(ellipse at center, #2e8ba47a 0%, rgba(45, 78, 131, 0) 70%);
                background-size: 100%;
            }
        </style>
    @endpush


    <div class="w-full h-screen " x-data="{full: $persist(true)}">


        <x-global.floating-button
                @click="full=!full"
                onclick="myFunction()"
                class="bg-green-600 button-7 z-30 rounded-full hover:bg-green-800"
                style="z-index: 999"

        >
            <span x-show="full==false" class="iconify w-8 h-8 inline-block p-1"
                  data-icon="ant-design:fullscreen-outlined" data-inline="false">
                <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" role="img" width="1em"
                     height="1em" preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24"><path fill="currentColor"
                                                                                                d="M21 3v6h-2V6.41l-3.29 3.3l-1.42-1.42L17.59 5H15V3zM3 3v6h2V6.41l3.29 3.3l1.42-1.42L6.41 5H9V3zm18 18v-6h-2v2.59l-3.29-3.29l-1.41 1.41L17.59 19H15v2zM9 21v-2H6.41l3.29-3.29l-1.41-1.42L5 17.59V15H3v6z"/></svg>
            </span>
            <span x-show="full==true" class="iconify w-8 h-8 inline-block p-1"
                  data-icon="ant-design:fullscreen-exit-outlined" data-inline="false">
                <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" role="img" width="1em"
                     height="1em" preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24"><path fill="currentColor"
                                                                                                d="M5 16h3v3h2v-5H5v2zm3-8H5v2h5V5H8v3zm6 11h2v-3h3v-2h-5v5zm2-11V5h-2v5h5V8h-3z"/></svg>
            </span>
        </x-global.floating-button>

        <div class="w-full"
             :class="{'bg z-20 h-screen absolute top-0 right-0 bottom-0 left-0 py-1 px-4':full,'mt-4':!full}">

            <div class="w-full  flex justify-between " style="overflow: hidden">

                <div class="text-center  font-bold ">
                    <img x-show="full" src="{{ url('img/logo2.png') }}" style="height: 7vh;" alt="کاوشگران">
                </div>
                <div>
                    <div class="px-3 py-1 rounded-lg" id="bg" style="direction: ltr;text-align: center;">
                        <div class="" id="clock">
                            <p class="time" id="MyClockDisplay"></p>
                            <p class="date">
                                {{verta()->format('%A  d  %B  Y')}}
                            </p>

                        </div>
                    </div>
                </div>

            </div>


            @if($holes_chunk)
                <div class="my-auto  w-full h-100 flex justify-center items-center">
                    <div x-data="{swiper: null}"
                         wire:ignore
                         x-init="swiper = new Swiper($refs.container, {
                                                 loop: true,
                                                  slidesPerView:1,
                                                  spaceBetween: 0,
                                                  autoplay: {
                                                        delay: 30000,
                                                        disableOnInteraction: false,
                                                    },
                                                 breakpoints: {
                                                   640: {
                                                     slidesPerView: 1,
                                                     spaceBetween: 30,
                                                   },
                                                   768: {
                                                     slidesPerView: 1,
                                                     spaceBetween: 40,
                                                   },
                                                   1024: {
                                                     slidesPerView: 1,
                                                     spaceBetween: 40,
                                                   },
                                                   1400: {
                                                     slidesPerView: 1,
                                                     spaceBetween: 50,
                                                   },
                                                 },
                                               })"
                         class="w-full h-100">


                        <div class="swiper-container" x-ref="container">
                            <div class="swiper-wrapper">
                                @foreach($holes_chunk->chunk(8) as $holes)

                                <!-- Slides -->
                                <div class="swiper-slide mx-auto">
                                    <div class="shadow rounded-lg mx-auto overflow-x-auto overflow-y-auto scroll"
                                         style="max-height: 75vh;">

                                        <div class="align-middle bg-white inline-block w-100 min-w-full overflow-hidden border-b border-gray-200">
                                            <table class="min-w-full bg-blue-200">
                                                <thead class="py-5 bg-blue-300">
                                                <tr class=" bg-blue-300">
                                                    <h1 class="p-4 font-bold text-xl text-center bg-blue-300 text-blue-900">
                                                        شبکه
                                                        پایش ایستگاه های هوشمند آب و هواشناسی کشاورزی</h1>
                                                </tr>
                                                </thead>
                                                <thead class="py-5">
                                                <tr>
                                                    <th class="px-2 py-3 border border-blue-500  text-center text-sm font-bold  text-blue-800 ">
                                                        ایستگاه
                                                    </th>
                                                    <th class="px-2 py-3 border border-blue-500  text-center text-sm font-bold   text-blue-800 ">
                                                        دمای الان
                                                    </th>
                                                    <th class="px-2 py-3 border border-blue-500  text-center text-sm font-bold text-blue-800 ">
                                                        حداقل دما
                                                    </th>
                                                    <th class="px-2 py-3 border border-blue-500 text-center text-sm font-bold  text-blue-800 ">
                                                        حداکثر دما
                                                    </th>
                                                    <th class="px-2 py-3 border border-blue-500  text-center text-sm font-bold text-blue-800 ">
                                                        سرعت و جهت باد
                                                    </th>
                                                    <th class="px-2 py-3 border border-blue-500  text-center text-sm font-bold text-blue-800 ">
                                                        نقطه شبنم
                                                    </th>

                                                    {{--                                            <th class="px-6 py-5 border-b border-purple-200  text-center text-sm font-bold leading-4 text-blue-700 uppercase tracking-wider">--}}
                                                    {{--                                                سرعت باد--}}
                                                    {{--                                            </th>--}}
                                                    <th class="px-2 py-3 border border-blue-500 text-center text-sm font-bold   text-blue-800 ">
                                                        رطوبت
                                                    </th>
{{--                                                    <th class="px-2 py-3 border border-blue-500  text-center text-sm font-bold   text-blue-800 ">--}}
{{--                                                        احتمال بارش--}}
{{--                                                    </th>--}}
                                                    <th class="px-2 py-3 border border-blue-500  text-center text-sm font-bold   text-blue-800 ">
                                                        مجموع بارندگی
                                                    </th>
                                                    <th class="px-2 py-3 border border-blue-500  text-center text-sm font-bold text-blue-800  ">
                                                        احتمال سرمازدگی
                                                    </th>
                                                    <th class="px-2 py-3 border border-blue-500  text-center text-sm font-bold text-blue-800 ">
                                                        احتمال گرمازدگی
                                                    </th>
                                                    <th class="px-2 py-3 border border-blue-500  text-center text-sm font-bold text-blue-800 ">
                                                        مجموع نیاز سرمایی
                                                    </th>
                                                    <th class="px-2 py-3 border border-blue-500  text-center text-sm font-bold  font-bold text-blue-800 ">
                                                        زمان گزارش
                                                    </th>
                                                </tr>
                                                </thead>
                                                <tbody class="">
                                                @foreach($holes as $key => $h)


                                                        <?php $hole = $h['holes']->hole ?>
                                                        <?php
                                                        $sum_zero_to_7 = \App\Repository\TempRepository::sumSefrTaHaftTempInMinutes($hole->id) / 60;
                                                        ?>

                                                        <?php
                                                        $temp = round($hole['LastTemp'], 1);
                                                        $temp_max_min = $this->MaxMinTempDevice($hole->id);
                                                        if (isset($temp_max_min)) {

                                                            $min_t = $temp_max_min->temp_min;
                                                            $max_t = $temp_max_min->temp_max;
                                                        } else {
                                                            $min_t = '--';
                                                            $max_t = '--';
                                                        }

                                                        ?>

                                                    @php
                                                        $pieces=$hole->pieces()->get();

                                                        $percentSarmazadegi = " خطا! ";
                                                        $calc = \Kavoshgaran\Frostbite\EmpiricalFrostbiteCalculator::calculate($hole, (now()->hour < 6) ? now()->subDay()->toDateString() : now()->toDateString());

                                                        try {
                                                            if($calc->hasError()){
    //                                                            $percentSarmazadegi = \App\CodeBase\Repositories\SarmaZadegi\FrostbiteCalculator::frostbitePossibilityPercentByDevPointAndMaxTemp($hole->id, $hole->forecastDaily(new DateTimeImmutable())['max_temp'], $hole->currentConditions()['extra_accuweather']['DewPoint']['Metric']['Value']);
    //                                                            $percentSarmazadegi = $percentSarmazadegi . "٪ (پیش بینی)";
                                                                $percentSarmazadegi = "منتظر داده هواشناسی";
                                                            }
                                                            else {
                                                                $percentSarmazadegi = $calc->getValue()->getPossibility() . "%";
                                                            }
                                                        }
                                                        catch (Exception $e){
                                                            $percentSarmazadegi = " خطا ";
                                                        }

                                                    @endphp



                                                    <tr class="@if($key%2 == 0) bg-blue-50 @else  bg-blue-100 @endif  ">
                                                        <td class="px-2 text-center py-3  border border-blue-300">
                                                            <div
                                                                    class="text-sm leading-3 font-bold text-gray-700">{{ $hole->Name }}</div>
                                                            <div
                                                                    class="text-sm leading-3 text-gray-500">{{ $hole->township->standard_name }}
                                                            </div>
                                                        </td>

                                                        <td class="px-2 text-center py-3 whitespace-no-wrap border border-blue-300">
                                                            <div class="text-sm text-blue-500 leading-3 font-bold "
                                                                 style="direction: ltr">

                                                                @if(isset($hole['LastTemp']))
                                                                    {{round($hole['LastTemp'],1) }}&deg;C
                                                                @else
                                                                    --
                                                                @endif
                                                            </div>
                                                        </td>

                                                        <td class="px-2 text-center py-3 whitespace-no-wrap border border-blue-300"
                                                            style="direction: ltr">
                                                            <div class="text-sm text-green-500 leading-3 font-bold ">
                                                                {{$min_t }}

                                                                <sup class="degree">°</sup>
                                                            </div>
                                                        </td>

                                                        <td class="px-2 text-center py-2 whitespace-no-wrap border border-blue-300"
                                                            style="direction: ltr">
                                                            <div class="text-sm text-red-500 leading-3 font-bold ">
                                                                {{$max_t}}

                                                                <sup class="degree">°</sup>
                                                            </div>
                                                        </td>

                                                        <td class="px-2 text-center py-2 whitespace-no-wrap border border-blue-300">
                                                            <div class="flex justify-center w-full items-center">
                                                                <div style="direction: ltr"
                                                                     class="text-sm text-blue-500 font-bold leading-3 text-gray-900">

                                                                    <p class=" text-sm"
                                                                       style="direction: ltr">{{ $hole['LastWindSpeed']??'--' }} km/h</p>

                                                                    <p class=" text-xs"
                                                                       style="direction: ltr">{{$hole->GetLastWindDegreesValue()}} </p>

                                                                </div>


                                                            </div>

                                                        </td>

                                                        <td class="px-2 text-center py-2 whitespace-no-wrap border border-blue-300">
                                                            <div class="text-sm text-blue-500 font-bold leading-3 "
                                                                 style="direction: ltr">


                                                                @php $dewpoint=$hole->GetLastDewPoint() @endphp
                                                                        <!-- علامت منفی در صورت لزوم در سمت راست قرار می‌گیرد -->
                                                                <span>{{ $dewpoint < 0 ? '-' : '' }}</span>

                                                                <span>{{ abs((float)$dewpoint) }}&deg;C</span>

                                                            </div>
                                                        </td>

                                                        <td class="px-2 text-center py-2 whitespace-no-wrap border border-blue-300">
                                                            <div class="text-sm text-blue-500 font-bold leading-3 ">

                                                                {{ round($hole['LastRotobat'], 1) ?? "-" }}%

                                                            </div>
                                                        </td>

{{--                                                        <td class="px-2 text-center py-2 whitespace-no-wrap border border-blue-300">--}}
{{--                                                            <div class="text-sm text-blue-500 font-bold leading-3 text-gray-900">--}}

{{--                                                                {{isset($h['today']['rain_chance']) ?($h['today']['rain_chance']) : '-' }}%--}}


{{--                                                            </div>--}}
{{--                                                        </td>--}}
                                                        <td class="px-2 text-center py-2 whitespace-no-wrap border border-blue-300">
                                                            <div class="text-sm text-blue-500 font-bold leading-3 ">

                                                                {{\App\Repository\TempRepository::GetSumRain($hole->id)}}mm

                                                            </div>
                                                        </td>

                                                        <td class="px-2 text-center py-2 whitespace-no-wrap border border-blue-300">
                                                            <div class="text-sm text-blue-500 font-bold leading-3 text-gray-900">

                                                                {{ $percentSarmazadegi }}

                                                            </div>
                                                        </td>
                                                        <td class="px-2 text-center py-2 whitespace-no-wrap border border-blue-300">
                                                            <div class="text-sm text-blue-500 font-bold leading-3 text-gray-900">
                                                                ندارد
                                                            </div>
                                                        </td>

                                                        <td class="px-2 text-center py-2 whitespace-no-wrap border border-blue-300">
                                                            <div class="text-sm text-blue-500 font-bold leading-3 ">
                                                                {{round($sum_zero_to_7,2) }}
                                                                <span class="text-xs">ساعت</span>


                                                            </div>
                                                        </td>

                                                        <td class="px-2 text-center py-2 whitespace-no-wrap border border-blue-300">
                                                            <div class="text-sm leading-3">
                                                                <p class="text-left text-blue-700"
                                                                   style="direction: ltr;display: inline-block">
                                                                    {{ $hole->getLastTempDateTime() }}
                                                                </p>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                </div>


                                <div class="swiper-slide mx-auto ">
                                    <div class="shadow rounded-lg mx-auto overflow-x-auto overflow-y-auto scroll"
                                         style="max-height: 75vh;">
                                        <div class="align-middle bg-white inline-block w-100 min-w-full overflow-hidden border-b border-gray-200">


                                            @php
                                                $today = Hekmatinasser\Verta\Verta::today()->format('Y/m/d');

                                                // اولین ایستگاه دارای dailyForecast
                                                $forecastSource = collect($holes)
                                                    ->pluck('dailyForecast')
                                                    ->filter()
                                                    ->first() ?? [];

                                                // فیلتر و محدودیت روی 8 روز آینده
                                                $forecastDays = collect($forecastSource)
                                                    ->filter(fn($h) => !empty($h['updated_at']) && verta($h['updated_at'])->format('Y/m/d') !== $today)
                                                    ->take(8);
                                            @endphp

                                            <table class="min-w-full bg-green-200">
                                                <thead class="bg-green-300">
                                                <tr>
                                                    <th colspan="{{ $forecastDays->count() + 1 }}" class="p-4 font-bold text-lg text-center text-green-700">
                                                        پیش‌بینی آینده جوی با ماهواره هواشناسی
                                                    </th>
                                                </tr>
                                                <tr class="bg-green-200">
                                                    <th class="px-2 py-2 border-b border-green-200 text-center text-sm font-bold text-green-700">
                                                        ایستگاه‌ها
                                                    </th>
                                                    @foreach($forecastDays as $h)
                                                        <th class="px-2 py-1 border-b border-green-200 text-center text-sm font-bold text-green-700">
                                                            {{ verta($h['updated_at'])->formatWord('l') }}
                                                            <br>
                                                            {{ verta($h['updated_at'])->format('Y/m/d') }}
                                                        </th>
                                                    @endforeach
                                                </tr>
                                                </thead>

                                                <tbody>
                                                @foreach($holes as $rowIndex => $h)
                                                    @php $hole = $h['holes'] ?? null; @endphp
                                                    <tr class="{{ $rowIndex % 2 ? 'bg-green-100' : 'bg-green-50' }}">
                                                        {{-- نام ایستگاه --}}
                                                        <td class="px-3 text-center py-2 whitespace-no-wrap border border-green-300">
                                                            <div class="text-sm leading-3 font-bold text-gray-700">{{ $hole->hole->Name }}</div>
                                                            <div class="text-sm leading-3 text-gray-500">
                                                                {{ $hole->hole->township->standard_name }}
                                                            </div>
                                                        </td>

                                                        {{-- پیش‌بینی روزها --}}
                                                        @foreach($forecastDays as $day)
                                                            @php
                                                                $daily = collect($h['dailyForecast'] ?? [])
                                                                    ->firstWhere('updated_at', $day['updated_at']);
                                                            @endphp

                                                            <td class="px-3 text-center py-2 whitespace-no-wrap border border-green-300" style="direction:ltr">
                                                                @if($daily)
                                                                    <div class="text-xs lg:flex lg:justify-center items-center font-bold" style="direction:ltr">
                                                                        {{-- آیکون --}}
                                                                        <div class="flex justify-center">
                                                                            <x-forecast-icon-weatherapi
                                                                                    :icon="$daily['icon'] ?? '--'"
                                                                                    class="w-20 md:w-14 h-20 md:h-14 ml-2"
                                                                            />
                                                                        </div>

                                                                        {{-- دما بیشینه --}}
                                                                        <div class="flex justify-center text-sm font-bold text-red-600 inline-block">
                                                                            🔺 {{ isset($daily['max_temp']) ? round($daily['max_temp'],1) : '--' }}°
                                                                        </div>

                                                                        {{-- دما کمینه --}}
                                                                        <div class="flex justify-center text-sm font-bold text-blue-600 inline-block">
                                                                            🔻 {{ isset($daily['min_temp']) ? round($daily['min_temp'],1) : '--' }}°
                                                                        </div>
                                                                    </div>
                                                                @else
                                                                    --
                                                                @endif
                                                            </td>
                                                        @endforeach
                                                    </tr>
                                                @endforeach
                                                </tbody>
                                            </table>

                                        </div>
                                    </div>

                                </div>

                                <div class="swiper-slide mx-auto ">
                                    <div class="shadow rounded-lg mx-auto overflow-x-auto overflow-y-auto scroll"
                                         style="max-height: 75vh;">
                                        <div class="align-middle bg-white inline-block w-100 min-w-full overflow-hidden border-b border-gray-200">


                                            <table class="min-w-full bg-yellow-200">
                                                <thead class="py-4 bg-yellow-300">
                                                <tr class=" bg-yellow-300">
                                                    <h1 class="p-4 font-bold text-lg text-center bg-yellow-300 text-yellow-700">

                                                        پیشبینی آینده جوی با
                                                        <u>
                                                            هوش مصنوعی
                                                        </u>
                                                    </h1>
                                                </tr>
                                                </thead>
                                                <thead class="py-5">
                                                <tr>

                                                    <th class="px-2 py-2 border-b border-yellow-200  text-center text-sm font-bold  text-yellow-700 ">
                                                        ایستگاه ها
                                                    </th>
                                                        @for($i=1;$i<=6;$i++)

                                                            <th class="px-2 py-1 border-b border-yellow-200  text-center text-sm font-bold  text-yellow-700 ">
                                                                {{ verta()->addDays($i)->formatWord('l ') }}
                                                                <br>
                                                                {{ verta()->addDays($i)->format('Y/m/d') }}

                                                            </th>

                                                        @endfor

                                                </tr>
                                                </thead>
                                                <tbody class="">
                                                @foreach($holes as $key => $h)

                                                        <?php
                                                        $hole = $h['holes'];
                                                        ?>
                                                        @if(isset($h['dailyAi']) && is_array($h['dailyAi']) && count($h['dailyAi']) >= 2)

                                                    <tr class="@if($key%2) bg-yellow-100 @else bg-yellow-50 @endif">
                                                        <td class="px-3 text-center py-2 whitespace-no-wrap border border-yellow-300">
                                                            <div class="text-sm leading-3 font-bold text-gray-700">{{ $hole->hole->Name }}</div>
                                                            <div class="text-sm leading-3 text-gray-500">
                                                                {{ $hole->hole->township->standard_name }}
                                                            </div>
                                                        </td>

                                                        @php($i=0)

                                                        @foreach($h['dailyAi'] as $key=> $daily)
                                                                @if(isset($daily['date']))
                                                            @php($i++)
                                                            <td class="px-3 text-center py-2 whitespace-no-wrap border border-yellow-300"
                                                                style="direction: ltr">
                                                                <div class="text-xs lg:flex justify-between items-center  font-bold "
                                                                     style="direction: ltr">


                                    <p class="text-red-500 text-center p-1">
                                            <x-icons.weather icon="temperature" class="w-4 h-4 ml-1 font-bold"/>
                                        @if($daily)
                                            <span class="font-bold">
                                                {{isset($daily['max_temp'])?round($daily['max_temp'],1):'--'}}
                                                <sup class="degree">°</sup>c
                                            </span>
                                        @endif
                                    </p>
                                    <p class=" text-blue-500 text-center p-1">
                                        <x-icons.weather icon="temperature" class="w-4 h-4 ml-1 font-bold"/>
                                        @if($daily)
                                            <span class="font-bold">
                                                {{isset($daily['min_temp'])?round($daily['min_temp'],1):'--'}}
                                                <sup class="degree">°</sup>c
                                            </span>
                                        @endif
                                    </p>
                                    <p class="text-purple-500  text-center p-1">

                                        <x-icons.weather icon="rain" class="w-4 h-4 ml-1 font-bold"/>
                                            <span class="font-bold">
                                                @if(isset($daily['sum_rain']))
                                                    {{isset($daily['sum_rain'])}}%

                                                @endif
                                                </span>
                                    </p>


                                    </div>
                                       </td>
                                                                @endif
                                                                    @endforeach
                                                        @endif


                                                    </tr>

                                                @endforeach
                                                </tbody>
                                            </table>

                                        </div>
                                    </div>

                                </div>
                                @endforeach



                            </div>
                        </div>

                    </div>
                </div>
            @endif


        </div>

        <article x-show="full" style="z-index: 99"
                 class="bg-blue-900 border border-white fixed z-10 left-0 bottom-0 text-white h-100 w-full mouse  transition">
            <div style="z-index: 10;height: 100%" class="fixed button-0 absolute right-0 w-20 bg-red-600">
                <div style="z-index: 10;height: 100%"
                     class="flex w-full h-100 font-bold text-lg my-auto justify-center items-center">
                    <p>
                        اطلاعیه
                    </p>
                </div>
            </div>


            <div class="w-full p-4">
                <div class="marquee">
                    <div class="marquee-content text-right" id="marqueeContent">
                        <!-- محتواهای دینامیک -->
                        @foreach($advices as $advice)
                            <span class="font-bold">
                    {{ $advice->getAuthorName() }}&nbsp;
                    توصیه
                    {{ $advice->GetTitle() }}
                    برای ایستگاه
                    @if($advice->getHole)
                                    {{ $advice->getHole->Name }}
                                @else
                                    نامشخص
                                @endif
                </span>
                            {{ $advice->text }}
                            &nbsp;&nbsp;&nbsp;
                        @endforeach
                        @foreach($forecasts_t as $forecast_t)
                            <span class="font-bold">
                    کارشناس
                    {{ $forecast_t->agricul->getName() }}&nbsp;
                    پیش بینی تخصصی
                    {{ $forecast_t->type }}
                    برای ایستگاه
                    @if($forecast_t->getHoleName())
                                    {{ $forecast_t->getHoleName() }}
                                @else
                                    نامشخص
                                @endif
                </span>
                            &nbsp;&nbsp;&nbsp;
                        @endforeach
                        @foreach($forecasts_p as $forecast_p)
                            <span class="font-bold">
                    کارشناس
                    {{ $forecast_p->agricul->getName() }}&nbsp;
                    پیش بینی عمومی
                    برای ایستگاه
                    @if($forecast_p->getHoleName())
                                    {{ $forecast_p->getHoleName() }}
                                @else
                                    نامشخص
                                @endif
                                {{ $forecast_p->text }}
                </span>
                            &nbsp;&nbsp;&nbsp;
                        @endforeach
                    </div>
                </div>

            </div>
        </article>

    </div>

</div>
