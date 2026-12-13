
<div>
    @push('scripts')
        <script src="{{'leaflet/lottie-player.js'}}"></script>
        <script src="{{url('swiper/package/swiper-bundle.min.js')}}"></script>
        <link href="{{url('swiper/package/swiper-bundle.min.css')}}" rel="stylesheet"/>
        <script src="https://cdn.jsdelivr.net/npm/canvas-gauges/gauge.min.js"></script>


    @endpush

    @push('head')
            <style>
                .bg-blur{
                    background: rgb(210 210 210 / 25%);
                    box-shadow: 0 0 5px rgba(255, 255, 255, 0.6);
                    backdrop-filter: blur(5px);
                    -webkit-backdrop-filter: blur(5px);
                }

            </style>
            <style>

                @media (min-width: 1024px) {
                    .lg-absolute{
                   position: absolute;
                        bottom: 12%;
                }
                }

                .shadow-c{
                    box-shadow: 0 0 10px rgba(0,0,0,0.4);
                }
                .bg-blue-c{
                    background: #007bff;
                }
                .bg-yellow-c {
                    background: #fbbf24;
                }
                .bg-yellow-c-2{
                    background: #ff5100;
                }
                .bg-green-c{
                    background: #20bb1b;
                }
                .border-green-c{
                    border-color: #20bb1b;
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
                    border: solid;
                }
            </style>
        @endpush
    @push('scripts')
        <script type="text/javascript">
            window.onload = function () {
                @foreach($holes as $hole)
                Livewire.on('refresh_sent-{{$hole->id}}', () => {
                    var seconds = 30;
                    setInterval(function () {
                        if (seconds >= 0)
                            document.getElementById('timer-{{$hole->id}}').innerHTML = seconds--;
                    }, 1100);
                    setTimeout(function () {

                        window.location.href = window.location;
                    }, 30000);
                })
                @endforeach
            }
        </script>

        {{--        <script>--}}
        {{--            setTimeout(function () {--}}

        {{--                window.location.href = window.location;--}}
        {{--            }, 100000);--}}
        {{--        </script>--}}

    @endpush

        @push('scripts')
            <script>
                function initRadialGauges() {
                    document.querySelectorAll("canvas[data-type='radial-gauge']").forEach(function (el) {

                        // اگر قبلاً ساخته شده، دوباره نساز
                        if (el.__gaugeInstance) return;

                        try {
                            el.__gaugeInstance = new RadialGauge(el);
                            el.__gaugeInstance.draw();
                        } catch (e) {
                            console.error('Gauge error:', e);
                        }
                    });
                }

                // بار اول
                document.addEventListener("DOMContentLoaded", function () {
                    initRadialGauges();
                });

                // برای Livewire (خیلی مهم)
                document.addEventListener("livewire:load", function () {
                    initRadialGauges();

                    Livewire.hook('message.processed', function () {
                        initRadialGauges();
                    });
                });
            </script>
        @endpush

        <div x-data="{swiper: null}"
         wire:ignore
         x-init="swiper = new Swiper($refs.container, {
              {{--loop: true,--}}
             slidesPerView: 1,
             spaceBetween: 0,

             breakpoints: {
               640: {
                 slidesPerView: 1,
                 spaceBetween: 0,
               },
               768: {
                 slidesPerView: 3,
                 spaceBetween: 10,
               },
               1024: {
                 slidesPerView: 2.10,
                 spaceBetween: 10,
               },
             },
           })"

         class="relative">
        <div class="absolute inset-y-0 right-0 z-10 flex items-center">
            <button @click="swiper.slideNext()"
                    class="text-gray-500 -mr-2 lg:-mr-4 flex justify-center items-center w-10 h-10 rounded-full  focus:outline-none">
                <svg viewBox="0 0 20 20" fill="currentColor" class="chevron-right w-12 h-12"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
            </button>
        </div>

        <div class="swiper-container " x-ref="container">
            <div class="swiper-wrapper ">

                <!-- Slides -->
                @foreach($holes as $hole)
                    <?php
                        $now=now()->toDateTimeImmutable();
                        $current= $hole->ForecastCurrent_weatherApi($now);
//                        $dailyForecast=$hole->ForecastDaily_weatherApi($now);
//                        $today= isset($dailyForecast[0])?$dailyForecast[0]:null;
                    ?>
                    <?php
                    $max = \Illuminate\Support\Facades\DB::table('holetemps')->where("hid", $hole->id)->whereDate('Date', date('Y-m-d'))->max('temp');
                    $min = \Illuminate\Support\Facades\DB::table('holetemps')->where("hid",$hole->id)->whereDate('Date', date('Y-m-d'))->min('temp');
                    ?>



                    <div class="swiper-slide "  >
                        <!-- component -->
                        <div class="">
                            <div style="background-color: #FFFBEB; border: 2px dotted #FACC15;" class="flex text-white flex-col shadow-c rounded p-3 w-full max-w-xs " >
                                <div style="background-color: #FACC15; border: 2px dotted #78350F;" class="w-full  rounded-lg flex justify-between p-2 items-center mb-2">
                                    <div>
                                        <div class="font-bold text-center text-xl text-black">
                                            ایستگاه
                                            {{ $hole->Name }}
                                        </div>
                                        <div class="text-xs text-center text-gray-900">{{ $hole->township->standard_name }}</div>
                                    </div>
                                    <div>
                                        <img src="{{ url('img/logo_kav.png') }}" width="40" height="40" class="mr-4">
{{--                                        <div class="text-sm text-center text-black">--}}
{{--                                            <div >--}}
{{--                                                @if($hole->PumpStatus)--}}
{{--                                                    <span class="mr-auto text-green-300  font-bold	 px-3 py-1 ">--}}
{{--                                                پمپ روشن--}}
{{--                                            </span>--}}
{{--                                                @else--}}
{{--                                                    <span class="mr-auto text-red-400  font-bold	 px-3 py-1 ">--}}
{{--                                                پمپ خاموش--}}
{{--                                            </span>--}}
{{--                                                @endif--}}

{{--                                            </div>--}}
{{--                                        </div>--}}
                                    </div>
                                </div>


                                <div class=" ">
                                    <div  class="lg:grid rounded-lg lg:grid-cols-1   gap-2">

                                        <div  class="flex  gap-4 rounded-lg flex-row items-right justify-right">
                                            <div class="text-xs text-black">
                                                <form class="inline" wire:submit.prevent="refresh({{$hole}})">

                                                    <div class="inline">
                                                        @if(verta($hole->getLastTempDateTimeText())->diffMinutes()<=5)
                                                            <p class="text-xs text-blue-50 p-2 text-center block">
                                                                به تازگی بروزرسانی شده .برای بروزرسانی مجدد
                                                                {{5-verta($hole->getLastTempDateTimeText())->diffMinutes()}}
                                                                دقیقه  صبر کنید.
                                                            </p>
                                                        @else
                                                            <button wire:loading.attr="disabled"
                                                                    class="eleven button px-1  text-sm  bg-yellow-c-2">
                                                                <svg class="h-3 w-3  inline  " aria-hidden="true" wire:loading.remove
                                                                     focusable="false" data-prefix="far" data-icon="sync-alt"
                                                                     role="img"
                                                                     xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                                                    <path fill="currentColor"
                                                                          d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56-2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>
                                                                </svg>
                                                                <svg class="h-3 w-3  inline animate animate-spin" wire:loading
                                                                     aria-hidden="true" focusable="false" data-prefix="far"
                                                                     data-icon="sync-alt" role="img"
                                                                     xmlns="http://www.w3.org/2000/svg"
                                                                     viewBox="0 0 512 512">
                                                                    <path fill="currentColor"
                                                                          d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56-2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>
                                                                </svg>
                                                                {{--                                                        <span class="inline">بروزرسانی</span>--}}
                                                                <span class="inline" id="timer-{{$hole->id}}"></span>
                                                            </button>
                                                        @endif
                                                    </div>
                                                </form>

                                                بروزرسانی:
                                                {{ $hole->getLastTempDateTimeText() }}
                                                {{--                                                {{verta($hole->updated_at)->formatDifference()}}--}}
                                            </div>


                                        </div>

                                    </div>
                                </div>





                                <div class="grid grid-cols-3 gap-2">

                                    <div class="grid-cols-1">

                                        <div class="flex flex-col items-center gap-2 p-1 mt-1 ml-1 ">

                                            <canvas wire:ignore style="background: none" data-type="radial-gauge"
                                                    data-major-ticks='600,700,800,900,1000,1100,1200,1300,1400'
                                                    data-color-numbers="#000"
                                                    data-title=""
                                                    data-units="Ps"
                                                    data-width="80"
                                                    data-height="80"
                                                    data-min-value="600"
                                                    data-max-value="1400"
                                                    data-highlights="true"
                                                    data-to-highlights="880"
                                                    data-color-highlights="rgba(78,   78, 76, 0.5)"
                                                    data-borders="false"

                                                    data-minor-ticks="10"
                                                    data-ticks-angle="270"
                                                    data-start-angle="45"
                                                    data-stroke-ticks="true"
                                                    data-value-int="1"
                                                    data-value="{{ isset($pressure->value) ? $pressure->value : 0 }}"
                                                    data-value-dec="0"
                                                    data-color-plate="#fff"
                                                    data-color-major-ticks="#686868"
                                                    data-color-minor-ticks="#686868"
                                                    data-value-box="true"
                                                    data-color-value-text="#000"
                                                    data-color-value-box-rect="#fff"
                                                    data-color-value-box-rect-end="#fff"
                                                    data-color-value-box-background="#fff"
                                                    data-color-value-box-shadow="false"
                                                    data-color-value-text-shadow="false"
                                                    data-color-needle-shadow-up="true"
                                                    data-color-needle-shadow-down="true"
                                                    data-color-needle="rgba(200, 50, 50, .75)"
                                                    data-color-needle-end="rgba(200, 50, 50, .75)"
                                                    data-color-needle-circle-outer="rgba(200, 200, 200, 1)"
                                                    data-color-needle-circle-outer-end="rgba(200, 200, 200, 1)"
                                                    data-needle-type="arrow"
                                                    data-needle-width="5"
                                                    data-needle-value="30"
                                                    data-needle-circle-size="10"
                                                    data-needle-circle-outer="true"
                                                    data-needle-circle-inner="false"
                                                    data-animation-duration="1500"
                                                    data-animation-rule="dequint"

                                                    data-fontTitle="Verdana"
                                                    data-font-units="Verdana"
                                                    data-font-value="Led"
                                                    data-font-value-style="italic"
                                                    data-font-numbers-size="20"
                                                    data-font-numbers-style="italic"
                                                    data-font-numbers-weight="bold"
                                                    data-font-title-size="24"
                                                    data-font-units-size="22"
                                                    data-font-value-size="50"
                                                    data-animated-value="true"

                                            ></canvas>

                                            {{--                <canvas wire:ignore--}}
                                            {{--                        width="100"--}}
                                            {{--                        height="100"--}}
                                            {{--                        data-type="radial-gauge"--}}
                                            {{--                        data-min-value="600" data-max-value="1400"--}}
                                            {{--                        data-value="{{ isset($pressure->value) ? $pressure->value : 0 }}">--}}
                                            {{--                </canvas>--}}
                                            <div class="flex flex-col sm:flex-row items-center gap-1 sm:gap-2 text-xs font-bold text-black w-full justify-center py-1"
                                                 style="direction: rtl;">

                                                <span>فشار هوا:</span>

                                                <span>{{$hole->GetLastPressureValue()}}ps</span>

                                            </div>


                                        </div>
                                    </div>

                                    <div class="grid-cols-1">
{{--                                <div  class="my-1  self-center inline-flex items-center justify-center  h-100 w-full mt-3">--}}
{{--                                    <div class="font-bold text-black mr-1 " style="font-size: 35px">{{ round($hole->LastTemp,1) }}°</div>--}}

{{--                                    <x-forecast-icon-weatherapi--}}
{{--                                            :icon="isset($current['icon'])?$current['icon']:'--'"--}}
{{--                                            class="w-16 md:w-24 h-16 md:h-24 ml-2"--}}
{{--                                    />--}}


{{--                                </div>--}}
                                        <div class="my-1 self-center inline-flex items-center justify-center h-100 w-full mt-3">

                                            <div
                                                    x-data="{
            celsius: {{ round($hole->LastTemp, 1) }},
            isFahrenheit: false,

            get temperature() {
                return this.isFahrenheit
                    ? ((this.celsius * 9 / 5) + 32).toFixed(1)
                    : this.celsius.toFixed(1);
            },

            get unit() {
                return this.isFahrenheit ? '°F' : '°C';
            }
        }"

                                                    class="flex flex-col md:flex-row items-center"
                                            > <!-- آیکون -->
                                                <x-forecast-icon-weatherapi
                                                        :icon="isset($current['icon']) ? $current['icon'] : '--'"
                                                        class="w-10 md:w-16 h-10 md:h-16 ml-2"
                                                />
                                            <!-- دما و واحد -->
                                                <div
                                                        class="font-bold text-black flex items-center text-[25px] md:text-[35px]"
                                                        style=" direction: rtl;"
                                                >
                                                    <!-- واحد سمت راست -->
                                                    <span x-text="unit" class="ml-1"></span>

                                                    <!-- عدد سمت چپ -->
                                                    <span x-text="temperature"></span>
                                                </div>



                                                <!-- دکمه تبدیل -->
                                                <button
                                                        type="button"
                                                        @click="isFahrenheit = !isFahrenheit"
                                                        class="mr-2 w-8 h-8 rounded-lg bg-gray-200
           hover:bg-gray-300 flex items-center justify-center
           shadow transition text-black"
                                                        title="تبدیل واحد"
                                                >
                                                    <svg
                                                            xmlns="http://www.w3.org/2000/svg"
                                                            width="26"
                                                            height="26"
                                                            viewBox="0 0 24 24"
                                                            fill="currentColor"
                                                            class="text-black"
                                                    >
                                                        <path d="M0 0h24v24H0z" fill="none"/>

                                                        <path d="M12.075 15.475q-.725.025-1.387-.237t-1.163-.763t-.763-1.125t-.262-1.325q0-.25.025-.487t.1-.463q.1-.3-.012-.6t-.388-.425q-.3-.125-.587 0t-.388.425q-.125.375-.187.75T7 12q0 1 .388 1.913t1.087 1.612q.675.7 1.588 1.075t1.887.4l-.425.425q-.225.225-.225.525t.225.525t.525.225t.525-.225l1.6-1.6q.3-.3.3-.7t-.3-.7l-1.6-1.6q-.225-.225-.525-.225t-.525.225t-.225.525t.225.525zM11.9 8.5q.725 0 1.4.263t1.175.762t.763 1.125t.262 1.325q0 .25-.025.487t-.1.463q-.1.3.013.612t.387.438q.3.125.588 0t.387-.425q.125-.375.188-.763T17 12q0-1-.363-1.912T15.55 8.45q-.7-.7-1.612-1.062t-1.888-.363l.45-.45q.2-.225.2-.525t-.225-.525t-.525-.225t-.525.225l-1.6 1.6q-.3.3-.3.7t.3.7l1.6 1.6q.225.225.525.225t.525-.225t.225-.525t-.225-.525zM12 22q-2.075 0-3.9-.788t-3.175-2.137T2.788 15.9T2 12t.788-3.9t2.137-3.175T8.1 2.788T12 2t3.9.788t3.175 2.137T21.213 8.1T22 12t-.788 3.9t-2.137 3.175t-3.175 2.138T12 22"/>
                                                    </svg>
                                                </button>

                                            </div>
                                        </div>

{{--                                <div class=" ">--}}
{{--                                    <div  class="lg:grid rounded-lg lg:grid-cols-1   gap-2">--}}

{{--                                        <div  class="flex  gap-4 rounded-lg flex-row items-center justify-center py-1">--}}
{{--                                            <div class="text-xs text-black">--}}
{{--                                                <form class="inline" wire:submit.prevent="refresh({{$hole}})">--}}

{{--                                                    <div class="inline">--}}
{{--                                                        @if(verta($hole->getLastTempDateTimeText())->diffMinutes()<=5)--}}
{{--                                                            <p class="text-xs text-blue-50 p-2 text-center block">--}}
{{--                                                                به تازگی بروزرسانی شده .برای بروزرسانی مجدد--}}
{{--                                                                {{5-verta($hole->getLastTempDateTimeText())->diffMinutes()}}--}}
{{--                                                                دقیقه  صبر کنید.--}}
{{--                                                            </p>--}}
{{--                                                        @else--}}
{{--                                                            <button wire:loading.attr="disabled"--}}
{{--                                                                    class="eleven button px-2 py-1 text-sm  bg-yellow-c-2">--}}
{{--                                                                <svg class="h-5 w-5  inline  " aria-hidden="true" wire:loading.remove--}}
{{--                                                                     focusable="false" data-prefix="far" data-icon="sync-alt"--}}
{{--                                                                     role="img"--}}
{{--                                                                     xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">--}}
{{--                                                                    <path fill="currentColor"--}}
{{--                                                                          d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56-2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>--}}
{{--                                                                </svg>--}}
{{--                                                                <svg class="h-5 w-5  inline animate animate-spin" wire:loading--}}
{{--                                                                     aria-hidden="true" focusable="false" data-prefix="far"--}}
{{--                                                                     data-icon="sync-alt" role="img"--}}
{{--                                                                     xmlns="http://www.w3.org/2000/svg"--}}
{{--                                                                     viewBox="0 0 512 512">--}}
{{--                                                                    <path fill="currentColor"--}}
{{--                                                                          d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56-2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>--}}
{{--                                                                </svg>--}}
{{--                                                                --}}{{--                                                        <span class="inline">بروزرسانی</span>--}}
{{--                                                                <span class="inline" id="timer-{{$hole->id}}"></span>--}}
{{--                                                            </button>--}}
{{--                                                        @endif--}}
{{--                                                    </div>--}}
{{--                                                </form>--}}

{{--                                                بروزرسانی:--}}
{{--                                                {{ $hole->getLastTempDateTimeText() }}--}}
{{--                                                {{verta($hole->updated_at)->formatDifference()}}--}}
{{--                                            </div>--}}


{{--                                        </div>--}}

{{--                                    </div>--}}
{{--                                </div>--}}


{{--                                <div class="text-center mt-2">--}}

{{--                                    <p class="text-xs font-bold text-gray-900 mb-4">--}}
{{--                                        دریافتی امروز تا این لحظه:--}}
{{--                                    </p>--}}


{{--                                    <div class="flex justify-center gap-8">--}}

{{--                        <span class="font-bold inline-flex items-center text-black " style="direction: ltr">--}}
{{--               <svg class="w-12 h-12" xmlns="http://www.w3.org/2000/svg" width="512" height="512" viewBox="0 0 512 512"><defs><symbol id="meteoconsThermometerSunFill0" viewBox="0 0 196 196"><circle cx="98" cy="98" r="40" fill="url(#meteoconsThermometerSunFill4)" stroke="#f8af18" stroke-miterlimit="10" stroke-width="4"/><path fill="none" stroke="#fbbf24" stroke-linecap="round" stroke-miterlimit="10" stroke-width="12" d="M98 31.4V6m0 184v-25.4M145.1 51l18-17.9M33 163l18-17.9M51 51L33 33m130.1 130.1l-18-18M6 98h25.4M190 98h-25.4"><animateTransform additive="sum" attributeName="transform" dur="6s" repeatCount="indefinite" type="rotate" values="0 98 98; 45 98 98"/></path></symbol><symbol id="meteoconsThermometerSunFill1" viewBox="0 0 72 168"><circle cx="36" cy="132" r="36" fill="#ef4444"/><path fill="none" stroke="#ef4444" stroke-linecap="round" stroke-miterlimit="10" stroke-width="24" d="M36 12v120"><animateTransform attributeName="transform" calcMode="spline" dur="1s" keySplines=".42, 0, .58, 1; .42, 0, .58, 1" repeatCount="indefinite" type="translate" values="0 0; 0 18; 0 0"/></path></symbol><symbol id="meteoconsThermometerSunFill2" viewBox="0 0 118 278"><path fill="url(#meteoconsThermometerSunFill5)" stroke="url(#meteoconsThermometerSunFill6)" stroke-linecap="round" stroke-linejoin="round" stroke-width="6" d="M115 218.2c0 31.4-25 56.8-56 56.8S3 249.6 3 218.2a57 57 0 0 1 24-46.6V35.5a32 32 0 1 1 64 0v136a57 57 0 0 1 24 46.7ZM63 83h28M63 51h28m-28 64h28"/></symbol><symbol id="meteoconsThermometerSunFill3" viewBox="0 0 118 278"><use width="72" height="168" href="#meteoconsThermometerSunFill1" transform="translate(23 87)"/><use width="118" height="278" href="#meteoconsThermometerSunFill2"/></symbol><linearGradient id="meteoconsThermometerSunFill4" x1="78" x2="118" y1="63.4" y2="132.7" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#fbbf24"/><stop offset=".5" stop-color="#fbbf24"/><stop offset="1" stop-color="#f59e0b"/></linearGradient><linearGradient id="meteoconsThermometerSunFill5" x1="-7.2" x2="116.4" y1="36.3" y2="250.4" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#515a69" stop-opacity="0.1"/><stop offset=".5" stop-color="#6b7280" stop-opacity="0.1"/><stop offset="1" stop-color="#384354" stop-opacity="0.1"/></linearGradient><linearGradient id="meteoconsThermometerSunFill6" x1="-8.7" x2="117.9" y1="33.7" y2="253" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#d4d7dd"/><stop offset=".5" stop-color="#d4d7dd"/><stop offset="1" stop-color="#bec1c6"/></linearGradient><clipPath id="meteoconsThermometerSunFill7"><path fill="none" d="M256 392c31 0 56-25.4 56-56.8a57 57 0 0 0-24-46.6V152.5a32.2 32.2 0 0 0-32-32.5V79.7h167.2V392Zm4-192h28m-28-32h28m-28 64h28"/></clipPath></defs><g clip-path="url(#meteoconsThermometerSunFill7)"><use width="196" height="196" href="#meteoconsThermometerSunFill0" transform="translate(216 108)"/></g><use width="118" height="278" href="#meteoconsThermometerSunFill3" transform="translate(197 117)"/></svg>--}}
{{--                {{ !is_null($max) ? round($max, 1) : '--' }}&deg;--}}
{{--            </span>--}}

{{--                                        <span class="font-bold inline-flex items-center mr-2 text-black " style="direction: ltr">--}}
{{--                <svg class="h-12 w-12" xmlns="http://www.w3.org/2000/svg" width="512" height="512" viewBox="0 0 512 512"><defs><symbol id="meteoconsThermometerColder0" viewBox="0 0 72 168"><circle cx="36" cy="132" r="36" fill="#2885c7"/><path fill="none" stroke="#2885c7" stroke-linecap="round" stroke-miterlimit="10" stroke-width="24" d="M36 12v120"><animateTransform attributeName="transform" calcMode="spline" dur="1s" keySplines=".42, 0, .58, 1; .42, 0, .58, 1" repeatCount="indefinite" type="translate" values="0 0; 0 18; 0 0"/></path></symbol><symbol id="meteoconsThermometerColder1" viewBox="0 0 118 278"><path fill="none" stroke="#cbd5e1" stroke-linecap="round" stroke-linejoin="round" stroke-width="6" d="M115 218.2c0 31.4-25 56.8-56 56.8S3 249.6 3 218.2a57 57 0 0 1 24-46.6V35.5a32 32 0 1 1 64 0v136a57 57 0 0 1 24 46.7ZM63 83h28M63 51h28m-28 64h28"/></symbol><symbol id="meteoconsThermometerColder2" viewBox="0 0 118 278"><use width="72" height="168" href="#meteoconsThermometerColder0" transform="translate(23 87)"/><use width="118" height="278" href="#meteoconsThermometerColder1"/></symbol></defs><use width="118" height="278" href="#meteoconsThermometerColder2" transform="translate(197 117)"/><path fill="#2a81bf" d="M372.5 271a4.6 4.6 0 0 0-3.2 1.3L350 290.7l-19.3-18.4a4.6 4.6 0 0 0-6.4 0a4.1 4.1 0 0 0 0 6l22.5 21.4a4.6 4.6 0 0 0 6.4 0l22.5-21.4a4.1 4.1 0 0 0 0-6a4.6 4.6 0 0 0-3.2-1.3Z" opacity="0"><animateTransform attributeName="transform" begin="-1.2s" calcMode="spline" dur="3s" keySplines=".55, 0, .1, 1; .55, 0, .1, 1" repeatCount="indefinite" type="translate" values="0 -30; 0 0; 0 30"/><animate attributeName="opacity" begin="-1.2s" calcMode="spline" dur="3s" keySplines=".55, 0, .1, 1; .55, 0, .1, 1" repeatCount="indefinite" values="0; 1; 0"/></path><path fill="#2a81bf" d="M372.5 244a4.6 4.6 0 0 0-3.2 1.3L350 263.7l-19.3-18.4a4.6 4.6 0 0 0-6.4 0a4.1 4.1 0 0 0 0 6l22.5 21.4a4.6 4.6 0 0 0 6.4 0l22.5-21.4a4.1 4.1 0 0 0 0-6a4.6 4.6 0 0 0-3.2-1.3Z" opacity="0"><animateTransform attributeName="transform" begin="-1.1s" calcMode="spline" dur="3s" keySplines=".55, 0, .1, 1; .55, 0, .1, 1" repeatCount="indefinite" type="translate" values="0 -30; 0 0; 0 30"/><animate attributeName="opacity" begin="-1.1s" calcMode="spline" dur="3s" keySplines=".55, 0, .1, 1; .55, 0, .1, 1" repeatCount="indefinite" values="0; 1; 0"/></path><path fill="#2a81bf" d="M372.5 217a4.6 4.6 0 0 0-3.2 1.3L350 236.7l-19.3-18.4a4.6 4.6 0 0 0-6.4 0a4.1 4.1 0 0 0 0 6l22.5 21.4a4.6 4.6 0 0 0 6.4 0l22.5-21.4a4.1 4.1 0 0 0 0-6a4.6 4.6 0 0 0-3.2-1.3Z" opacity="0"><animateTransform attributeName="transform" begin="-1s" calcMode="spline" dur="3s" keySplines=".55, 0, .1, 1; .55, 0, .1, 1" repeatCount="indefinite" type="translate" values="0 -30; 0 0; 0 30"/><animate attributeName="opacity" begin="-1s" calcMode="spline" dur="3s" keySplines=".55, 0, .1, 1; .55, 0, .1, 1" repeatCount="indefinite" values="0; 1; 0"/></path></svg>--}}
{{--                {{ !is_null($min) ? round($min, 1) : '--' }}&deg;--}}
{{--            </span>--}}
{{--                                    </div>--}}
{{--                                </div>--}}

                                    </div>


                                    <div class="grid-cols-1">
                                        <div class="flex flex-col items-center gap-2 p-1 mt-1  ">

                                            <canvas wire:ignore style="background: none" data-type="radial-gauge"
                                                    data-major-ticks='0,10,20,30,40,50,60,70,80,90,100'
                                                    data-color-numbers="#000"
                                                    data-title=""
                                                    data-units="%"
                                                    data-width="80"
                                                    data-height="80"
                                                    data-min-value="0"
                                                    data-max-value="100"
                                                    data-highlights="true"
                                                    data-color-highlights="rgba(78,   78, 76, 0.5)"
                                                    data-borders="false"

                                                    data-minor-ticks="10"
                                                    data-ticks-angle="270"
                                                    data-start-angle="45"
                                                    data-stroke-ticks="true"
                                                    data-value-int="1"
                                                    data-value="{{ $hole['LastRotobat'] ?? 0 }}"
                                                    data-value-dec="0"
                                                    data-color-plate="#fff"
                                                    data-color-major-ticks="#686868"
                                                    data-color-minor-ticks="#686868"
                                                    data-value-box="true"
                                                    data-color-value-text="#000"
                                                    data-color-value-box-rect="#fff"
                                                    data-color-value-box-rect-end="#fff"
                                                    data-color-value-box-background="#fff"
                                                    data-color-value-box-shadow="false"
                                                    data-color-value-text-shadow="false"
                                                    data-color-needle-shadow-up="true"
                                                    data-color-needle-shadow-down="true"
                                                    data-color-needle="rgba(200, 50, 50, .75)"
                                                    data-color-needle-end="rgba(200, 50, 50, .75)"
                                                    data-color-needle-circle-outer="rgba(200, 200, 200, 1)"
                                                    data-color-needle-circle-outer-end="rgba(200, 200, 200, 1)"
                                                    data-needle-type="arrow"
                                                    data-needle-width="5"
                                                    data-needle-value="30"
                                                    data-needle-circle-size="10"
                                                    data-needle-circle-outer="true"
                                                    data-needle-circle-inner="false"
                                                    data-animation-duration="1500"
                                                    data-animation-rule="dequint"

                                                    data-fontTitle="Verdana"
                                                    data-font-units="Verdana"
                                                    data-font-value="Led"
                                                    data-font-value-style="italic"
                                                    data-font-numbers-size="20"
                                                    data-font-numbers-style="italic"
                                                    data-font-numbers-weight="bold"
                                                    data-font-title-size="24"
                                                    data-font-units-size="22"
                                                    data-font-value-size="50"
                                                    data-animated-value="true"

                                            ></canvas>

                                            {{--                <canvas--}}
                                            {{--                        width="100"--}}
                                            {{--                        height="100"--}}
                                            {{--                        data-type="radial-gauge"--}}
                                            {{--                        data-min-value="1" data-max-value="100"--}}
                                            {{--                        data-value="{{ $hole['LastRotobat'] ?? 0 }}">--}}
                                            {{--                </canvas>--}}
                                            <div class="flex flex-col sm:flex-row items-center gap-1 sm:gap-2 text-xs font-bold text-black w-full justify-center py-1"
                                                 style="direction: rtl;">

                                                <span>رطوبت هوا:</span>

                                                <span>{{ round($hole['LastRotobat'], 1) ?? "قطع ارتباط" }}%</span>

                                            </div>



                                        </div>

                                    </div>



                                </div>


                                <div class="flex items-center justify-center ">
                                    <!-- متن -->
                                    <p class="text-xs font-bold text-gray-900 ">
                                        دریافتی امروز تا این لحظه:
                                    </p>

                                    <!-- دمای ماکزیمم -->
                                    <span class="font-bold inline-flex items-center text-black" style="direction: ltr">
        <svg class="w-12 h-12" xmlns="http://www.w3.org/2000/svg" width="512" height="512" viewBox="0 0 512 512">
            <defs>
                <symbol id="meteoconsThermometerSunFill0" viewBox="0 0 196 196">
                    <circle cx="98" cy="98" r="40" fill="url(#meteoconsThermometerSunFill4)" stroke="#f8af18" stroke-miterlimit="10" stroke-width="4"/>
                    <path fill="none" stroke="#fbbf24" stroke-linecap="round" stroke-miterlimit="10" stroke-width="12" d="M98 31.4V6m0 184v-25.4M145.1 51l18-17.9M33 163l18-17.9M51 51L33 33m130.1 130.1l-18-18M6 98h25.4M190 98h-25.4">
                        <animateTransform additive="sum" attributeName="transform" dur="6s" repeatCount="indefinite" type="rotate" values="0 98 98; 45 98 98"/>
                    </path>
                </symbol>
                <symbol id="meteoconsThermometerSunFill1" viewBox="0 0 72 168">
                    <circle cx="36" cy="132" r="36" fill="#ef4444"/>
                    <path fill="none" stroke="#ef4444" stroke-linecap="round" stroke-miterlimit="10" stroke-width="24" d="M36 12v120">
                        <animateTransform attributeName="transform" calcMode="spline" dur="1s" keySplines=".42, 0, .58, 1; .42, 0, .58, 1" repeatCount="indefinite" type="translate" values="0 0; 0 18; 0 0"/>
                    </path>
                </symbol>
                <symbol id="meteoconsThermometerSunFill2" viewBox="0 0 118 278">
                    <path fill="url(#meteoconsThermometerSunFill5)" stroke="url(#meteoconsThermometerSunFill6)" stroke-linecap="round" stroke-linejoin="round" stroke-width="6" d="M115 218.2c0 31.4-25 56.8-56 56.8S3 249.6 3 218.2a57 57 0 0 1 24-46.6V35.5a32 32 0 1 1 64 0v136a57 57 0 0 1 24 46.7ZM63 83h28M63 51h28m-28 64h28"/>
                </symbol>
                <symbol id="meteoconsThermometerSunFill3" viewBox="0 0 118 278">
                    <use width="72" height="168" href="#meteoconsThermometerSunFill1" transform="translate(23 87)"/>
                    <use width="118" height="278" href="#meteoconsThermometerSunFill2"/>
                </symbol>
                <linearGradient id="meteoconsThermometerSunFill4" x1="78" x2="118" y1="63.4" y2="132.7" gradientUnits="userSpaceOnUse">
                    <stop offset="0" stop-color="#fbbf24"/>
                    <stop offset=".5" stop-color="#fbbf24"/>
                    <stop offset="1" stop-color="#f59e0b"/>
                </linearGradient>
                <linearGradient id="meteoconsThermometerSunFill5" x1="-7.2" x2="116.4" y1="36.3" y2="250.4" gradientUnits="userSpaceOnUse">
                    <stop offset="0" stop-color="#515a69" stop-opacity="0.1"/>
                    <stop offset=".5" stop-color="#6b7280" stop-opacity="0.1"/>
                    <stop offset="1" stop-color="#384354" stop-opacity="0.1"/>
                </linearGradient>
                <linearGradient id="meteoconsThermometerSunFill6" x1="-8.7" x2="117.9" y1="33.7" y2="253" gradientUnits="userSpaceOnUse">
                    <stop offset="0" stop-color="#d4d7dd"/>
                    <stop offset=".5" stop-color="#d4d7dd"/>
                    <stop offset="1" stop-color="#bec1c6"/>
                </linearGradient>
                <clipPath id="meteoconsThermometerSunFill7">
                    <path fill="none" d="M256 392c31 0 56-25.4 56-56.8a57 57 0 0 0-24-46.6V152.5a32.2 32.2 0 0 0-32-32.5V79.7h167.2V392Zm4-192h28m-28-32h28m-28 64h28"/>
                </clipPath>
            </defs>
            <g clip-path="url(#meteoconsThermometerSunFill7)">
                <use width="196" height="196" href="#meteoconsThermometerSunFill0" transform="translate(216 108)"/>
            </g>
            <use width="118" height="278" href="#meteoconsThermometerSunFill3" transform="translate(197 117)"/>
        </svg>
        {{ !is_null($max) ? round($max, 1) : '--' }}&deg;
    </span>

                                    <!-- دمای مینیمم -->
                                    <span class="font-bold inline-flex items-center text-black" style="direction: ltr">
        <svg class="h-12 w-12" xmlns="http://www.w3.org/2000/svg" width="512" height="512" viewBox="0 0 512 512">
            <defs>
                <symbol id="meteoconsThermometerColder0" viewBox="0 0 72 168">
                    <circle cx="36" cy="132" r="36" fill="#2885c7"/>
                    <path fill="none" stroke="#2885c7" stroke-linecap="round" stroke-miterlimit="10" stroke-width="24" d="M36 12v120">
                        <animateTransform attributeName="transform" calcMode="spline" dur="1s" keySplines=".42, 0, .58, 1; .42, 0, .58, 1" repeatCount="indefinite" type="translate" values="0 0; 0 18; 0 0"/>
                    </path>
                </symbol>
                <symbol id="meteoconsThermometerColder1" viewBox="0 0 118 278">
                    <path fill="none" stroke="#cbd5e1" stroke-linecap="round" stroke-linejoin="round" stroke-width="6" d="M115 218.2c0 31.4-25 56.8-56 56.8S3 249.6 3 218.2a57 57 0 0 1 24-46.6V35.5a32 32 0 1 1 64 0v136a57 57 0 0 1 24 46.7ZM63 83h28M63 51h28m-28 64h28"/>
                </symbol>
                <symbol id="meteoconsThermometerColder2" viewBox="0 0 118 278">
                    <use width="72" height="168" href="#meteoconsThermometerColder0" transform="translate(23 87)"/>
                    <use width="118" height="278" href="#meteoconsThermometerColder1"/>
                </symbol>
            </defs>
            <use width="118" height="278" href="#meteoconsThermometerColder2" transform="translate(197 117)"/>
        </svg>
        {{ !is_null($min) ? round($min, 1) : '--' }}&deg;
    </span>
                                </div>



{{--                                <div class=" ">--}}
{{--                                    <div  class="lg:grid rounded-lg lg:grid-cols-1   gap-2">--}}

{{--                                        <div  class="flex  gap-4 rounded-lg flex-row items-center justify-center py-1">--}}
{{--                                            <div class="text-xs text-black">--}}
{{--                                                <form class="inline" wire:submit.prevent="refresh({{$hole}})">--}}

{{--                                                    <div class="inline">--}}
{{--                                                        @if(verta($hole->getLastTempDateTimeText())->diffMinutes()<=5)--}}
{{--                                                            <p class="text-xs text-blue-50 p-2 text-center block">--}}
{{--                                                                به تازگی بروزرسانی شده .برای بروزرسانی مجدد--}}
{{--                                                                {{5-verta($hole->getLastTempDateTimeText())->diffMinutes()}}--}}
{{--                                                                دقیقه  صبر کنید.--}}
{{--                                                            </p>--}}
{{--                                                        @else--}}
{{--                                                            <button wire:loading.attr="disabled"--}}
{{--                                                                    class="eleven button px-2 py-1 text-sm  bg-yellow-c-2">--}}
{{--                                                                <svg class="h-5 w-5  inline  " aria-hidden="true" wire:loading.remove--}}
{{--                                                                     focusable="false" data-prefix="far" data-icon="sync-alt"--}}
{{--                                                                     role="img"--}}
{{--                                                                     xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">--}}
{{--                                                                    <path fill="currentColor"--}}
{{--                                                                          d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56-2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>--}}
{{--                                                                </svg>--}}
{{--                                                                <svg class="h-5 w-5  inline animate animate-spin" wire:loading--}}
{{--                                                                     aria-hidden="true" focusable="false" data-prefix="far"--}}
{{--                                                                     data-icon="sync-alt" role="img"--}}
{{--                                                                     xmlns="http://www.w3.org/2000/svg"--}}
{{--                                                                     viewBox="0 0 512 512">--}}
{{--                                                                    <path fill="currentColor"--}}
{{--                                                                          d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56-2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>--}}
{{--                                                                </svg>--}}
{{--                                                                --}}{{--                                                        <span class="inline">بروزرسانی</span>--}}
{{--                                                                <span class="inline" id="timer-{{$hole->id}}"></span>--}}
{{--                                                            </button>--}}
{{--                                                        @endif--}}
{{--                                                    </div>--}}
{{--                                                </form>--}}

{{--                                                بروزرسانی:--}}
{{--                                                {{ $hole->getLastTempDateTimeText() }}--}}
{{--                                                --}}{{--                                                {{verta($hole->updated_at)->formatDifference()}}--}}
{{--                                            </div>--}}


{{--                                        </div>--}}

{{--                                    </div>--}}
{{--                                </div>--}}



                                <div class="flex flex-col rounded-lg  p-2">

                                    <div class="grid grid-cols-3 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-4 gap-2">
{{--                                        <div style="background-color: #eef56b4f; border: 5px dotted #FACC15;" class="h-20 gap-1 items-center p-2 text-center  shadow shadow-lg flex flex-col justify-center bg-blur">--}}
{{--                                            <p style="background-color: #f2fb44; color: black;" class="text-center p-1 font-bold text-xs w-full"> سرعت باد</p>--}}
{{--                                            <hr class="w-full border-yellow-400 my-1">--}}

{{--                                                <lottie-player--}}
{{--                                                    class=""--}}
{{--                                                    autoplay--}}
{{--                                                    loop--}}
{{--                                                    mode="normal"--}}
{{--                                                    speed="{{ $hole->LastWindSpeed }}"--}}
{{--                                                    src="{{url('json/wind.json')}}"--}}
{{--                                                    style="width: 40px;"--}}
{{--                                                >--}}
{{--                                                </lottie-player>--}}




{{--                                                <div class="flex justify-center items-center flex-grow text-black">--}}
{{--                                                    <span>Km/h</span>--}}

{{--                                                    <p class="inline-block font-bold text-xs" style="direction: ltr">--}}
{{--                                                        {{ $hole->LastWindSpeed }}--}}
{{--                                                    </p>--}}

{{--                                                </div>--}}

{{--                                            </div>--}}

                                        <div style="background-color: #eef56b4f; border: 5px dotted #FACC15;"
                                             class="h-20 gap-1 items-center p-2 text-center shadow shadow-lg flex flex-col justify-center bg-blur">

                                            <p style="background-color: #f2fb44; color: black;"
                                               class="text-center p-1 font-bold text-xs w-full">
                                                سرعت باد
                                            </p>

                                            <hr class="w-full border-yellow-400 my-1">

                                            <lottie-player
                                                    class=""
                                                    autoplay
                                                    loop
                                                    mode="normal"
                                                    speed="{{ $hole->LastWindSpeed }}"
                                                    src="{{ url('json/wind.json') }}"
                                                    style="width: 40px;">
                                            </lottie-player>

                                            <div class="flex justify-center items-center flex-grow gap-2 text-black">

                                                <div class="flex justify-center items-center gap-1">

            <span id="windUnit" class="text-xs">
                {{ $hole->LastWindSpeed ? 'm/s' : '' }}
            </span>

                                                    <p id="windValue"
                                                       class="inline-block font-bold text-xs"
                                                       style="direction: ltr">
                                                        {{ $hole->LastWindSpeed ?? '--' }}
                                                    </p>

                                                </div>

                                                <!-- دکمه تبدیل واحد -->
                                                <button
                                                        type="button"
                                                        onclick="convertWindUnit()"
                                                        class="w-5 h-5 bg-blue-300 text-blue-700 rounded-md flex items-center justify-center shadow hover:bg-blue-400 transition">

                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                         width="15"
                                                         height="15"
                                                         viewBox="0 0 24 24">

                                                        <path fill="currentColor"
                                                              d="M12.075 15.475q-.725.025-1.387-.237t-1.163-.763t-.763-1.125t-.262-1.325q0-.25.025-.487t.1-.463q.1-.3-.012-.6t-.388-.425q-.3-.125-.587 0t-.388.425q-.125.375-.187.75T7 12q0 1 .388 1.913t1.087 1.612q.675.7 1.588 1.075t1.887.4l-.425.425q-.225.225-.225.525t.225.525t.525.225t.525-.225l1.6-1.6q.3-.3.3-.7t-.3-.7l-1.6-1.6q-.225-.225-.525-.225t-.525.225t-.225.525t.225.525zM12 22q-2.075 0-3.9-.788t-3.175-2.137T2.788 15.9T2 12t.788-3.9t2.137-3.175T8.1 2.788T12 2t3.9.788t3.175 2.137T21.213 8.1T22 12t-.788 3.9t-2.137 3.175t-3.175 2.138T12 22"/>
                                                    </svg>

                                                </button>

                                            </div>

                                        </div>


                                        <script>

                                            let windUnit = "ms";

                                            let windSpeed = {{ $hole->LastWindSpeed ?? 0 }};

                                            function convertWindUnit() {

                                                let value = document.getElementById('windValue');
                                                let unit = document.getElementById('windUnit');

                                                if (windUnit === "ms") {

                                                    // متر بر ثانیه → کیلومتر بر ساعت
                                                    value.innerHTML = (windSpeed * 3.6).toFixed(1);
                                                    unit.innerHTML = "Km/h";

                                                    windUnit = "kmh";

                                                } else {

                                                    // کیلومتر بر ساعت → متر بر ثانیه
                                                    value.innerHTML = windSpeed.toFixed(1);
                                                    unit.innerHTML = "m/s";

                                                    windUnit = "ms";

                                                }

                                            }

                                        </script>


                                        <div style="background-color: #eef56b4f; border: 5px dotted #FACC15;" class="h-20 gap-1 items-center p-2 text-center  shadow shadow-lg flex flex-col justify-center bg-blur">
                                            <p style="background-color: #f2fb44; color: black;" class="text-center p-1 font-bold text-xs w-full">جهت باد</p>
                                            <hr class="w-full border-yellow-400 my-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"><path fill="currentColor" d="M12 10.9c-.61 0-1.1.49-1.1 1.1s.49 1.1 1.1 1.1c.61 0 1.1-.49 1.1-1.1s-.49-1.1-1.1-1.1zM12 2C6.48 2 2 6.48 2 12s4.48 10 10 10s10-4.48 10-10S17.52 2 12 2zm2.19 12.19L6 18l3.81-8.19L18 6l-3.81 8.19z"><animateTransform id="eosIconsCompass0" attributeName="transform" attributeType="XML" begin="0;eosIconsCompass2.end" dur="1s" from="-90 12 12" to="0 12 12" type="rotate"/><animateTransform id="eosIconsCompass1" attributeName="transform" attributeType="XML" begin="eosIconsCompass0.end" dur="1s" from="0 12 12" to="-90 12 12" type="rotate"/><animateTransform id="eosIconsCompass2" attributeName="transform" attributeType="XML" begin="eosIconsCompass1.end" dur="1s" from="-90 12 12" to="270 12 12" type="rotate"/></path></svg>



                                            <div class="flex justify-center items-center flex-grow text-black">


                                                <p class="text-center pt-2 font-bold text-xs">
                                                    {{$hole->GetLastWindDegreesValue()}}

                                                </p>

                                            </div>

                                        </div>

                                        <div style="background-color: #eef56b4f; border: 5px dotted #FACC15;" class="h-20 gap-1 items-center p-2 text-center  shadow shadow-lg flex flex-col justify-center bg-blur">
                                            <p style="background-color: #f2fb44; color: black;" class="text-center p-1 font-bold text-xs w-full">ابرناکی</p>
                                            <hr class="w-full border-yellow-400 my-1">
                                                <lottie-player
                                                    class=""
                                                    autoplay
                                                    loop
                                                    mode="normal"
                                                    speed="1"
                                                    src="{{url('json/cloud.json')}}"
                                                    style="width: 40px;"
                                                >
                                                </lottie-player>




                                                <div class="text-center pt-2 font-bold text-sm">
                                                    @if(is_numeric($current['cloud_cover'] ?? '--'))

                                                        <p style="direction: ltr;display: inline-block"
                                                           class="text-xs font-bold text-black ">

                                                            {{isset($current['cloud_cover'])?round($current['cloud_cover'] ,1):'--'}}%
                                                        </p>
                                                    @else
                                                        <p class="text-xs mt-3">--</p>
                                                    @endif

                                                </div>

                                            </div>


{{--                                        <div style="background-color: #eef56b4f; border: 5px dotted #FACC15;" class="h-20 gap-1 items-center p-2 text-center  shadow shadow-lg flex flex-col justify-center bg-blur">--}}
{{--                                            <p style="background-color: #f2fb44; color: black;" class="text-center p-1 font-bold text-xs w-full">رطوبت</p>--}}
{{--                                            <hr class="w-full border-yellow-400 my-1">--}}

{{--                                                <lottie-player--}}
{{--                                                    class=""--}}
{{--                                                    autoplay--}}
{{--                                                    loop--}}
{{--                                                    mode="normal"--}}
{{--                                                    speed="1"--}}
{{--                                                    src="{{url('json/humidity.json')}}"--}}
{{--                                                    style="width: 40px;"--}}
{{--                                                >--}}
{{--                                                </lottie-player>--}}


{{--                                            <div class="flex justify-center items-center flex-grow text-black">--}}

{{--                                                <p class="text-center pt-2 font-bold text-sm text-black">{{ $hole->LastRotobat ?? '--'}}%</p>--}}

{{--                                            </div>--}}

{{--                                        </div>--}}

                                        <div style="background-color: #eef56b4f; border: 5px dotted #FACC15;" class="h-20 gap-1 items-center p-2 text-center flex  shadow shadow-lg flex-col justify-center bg-blur">
                                            <p style="background-color: #f2fb44; color: black;" class="text-center p-1 font-bold text-xs w-full"> شبنم</p>
                                            <hr class="w-full border-yellow-400 my-1">
                                            <lottie-player
                                                    class=""
                                                    autoplay
                                                    loop
                                                    mode="normal"
                                                    speed="1"
                                                    src="{{url('json/dew.json')}}"
                                                    style="width: 40px;"
                                                >
                                                </lottie-player>




                                                <div class="flex justify-center items-center flex-grow text-black">
                                                    @if(is_numeric(isset($current['dewpoint'])?$current['dewpoint']: '--') )
                                                        <p style="direction: ltr;display: inline-block"
                                                           class="text-xs font-bold ">{{isset($current['dewpoint'])?round($current['dewpoint'] ,1):'--'}}</p>
                                                    @else
                                                        <p class="text-xs mt-3 ">--</p>
                                                    @endif

                                                </div>

                                            </div>



                                        <div style="background-color:#eef56b4f; border: 5px dotted #FACC15;" class="h-20 gap-1 items-center p-2 text-center  shadow shadow-lg flex flex-col justify-center bg-blur">
                                            <p style="background-color: #f2fb44; color: black;" class="text-center p-1 font-bold text-xs w-full"> شدت نور</p>
                                            <hr class="w-full border-yellow-400 my-1">
                                            <lottie-player
                                                        class=""
                                                        autoplay
                                                        loop
                                                        mode="normal"
                                                        speed="1"
                                                        src="{{url('json/light.json')}}"
                                                        style="width: 40px;"
                                                >
                                                </lottie-player>




                                                <div class="flex justify-center items-center flex-grow text-black">
                                                        <p class="text-xs mt-3 " style="direction: ltr">

                                                            <?php $hour = \Carbon\Carbon::now()->hour; ?>
                                                            @if ($hour >= 18 || $hour < 6)
                                                                0
                                                            @else
                                                              <?php $light = $hole->GetLastLightValue($hole['updated_at']) ?>
                                                                {{$hole->GetLastLightValue()}}
                                                                @if(isset($light->value))
                                                                    {{$light->value}}
                                                                @else
                                                                    ----
                                                                @endif

                                                            @endif




                                                        </p>
                                                </div>

                                            </div>




{{--                                        <div class="col-span-2 rounded-lg gap-1 items-center px-1 py-2 text-center flex justify-center bg-blur">--}}
{{--                                            <div>--}}
{{--                                                @if($current)--}}
{{--                                                @if($current['rain_chance']&&$current['rain_chance']>0.4)--}}
{{--                                                    <lottie-player--}}
{{--                                                            class="mx-1"--}}
{{--                                                            autoplay--}}
{{--                                                            loop--}}
{{--                                                            mode="normal"--}}
{{--                                                            speed="1"--}}
{{--                                                            src="{{'json/weather.json'}}"--}}
{{--                                                            style="width: 35px"--}}
{{--                                                    >--}}
{{--                                                    </lottie-player>--}}
{{--                                                @else--}}

{{--                                                    <lottie-player--}}
{{--                                                            class="mx-1"--}}
{{--                                                            autoplay--}}
{{--                                                            loop--}}
{{--                                                            mode="normal"--}}
{{--                                                            speed="1"--}}
{{--                                                            src="{{'json/cloud_owner.json'}}"--}}
{{--                                                            style="width: 35px"--}}
{{--                                                    >--}}
{{--                                                    </lottie-player>--}}
{{--                                                @endif--}}
{{--                                                @endif--}}

{{--                                            </div>--}}
{{--                                            <div>--}}
{{--                                                <p class="text-center pt-2 font-bold text-xs"> احتمال بارش</p>--}}

{{--                                                <div class="text-center pt-2 font-bold text-xs">--}}
{{--                                                        <p class="text-xs mt-3 ">--}}
{{--                                                            @if( !isset($today['rain_chance']) &&\App\Repository\TempRepository::GetSumRainToday($hole->id))--}}
{{--                                                                10%--}}
{{--                                                            @else--}}

{{--                                                                {{ $today['rain_chance'] ?? false ? (int) ($today['rain_chance'] ) : 0}}%--}}
{{--                                                            @endif--}}
{{--                                                        </p>--}}

{{--                                                </div>--}}

{{--                                            </div>--}}


{{--                                        </div>--}}
                                        <div style="background-color: #eef56b4f; border: 5px dotted #FACC15;" class="h-20 gap-1 items-center p-2 text-center  shadow shadow-lg flex flex-col justify-center bg-blur">
                                            <p style="background-color: #f2fb44; color: black;" class="text-center p-1 font-bold text-xs w-full"> تشعشعات</p>
                                            <hr class="w-full border-yellow-400 my-1">
                                            <x-icons.uv class="w-8 h-8 inline-block"></x-icons.uv>



                                                <div class="flex justify-center items-center flex-grow text-black">
                                                    <p class="text-xs mt-3 ">
                                                        @if(isset($current['uv']))
                                                            {{isset($current['uv'])?$current['uv']:'--'}}%
                                                        @else
                                                            --
                                                        @endif


                                                    </p>

                                                </div>

                                            </div>




{{--                                        <div style="background-color: #eef56b; border: 5px dotted #FACC15;" class="rounded-xl gap-1 items-center p-2 text-center  shadow shadow-lg flex flex-col justify-center bg-blur">--}}
{{--                                            <p style="background-color: #f2fb44; color: black;" class="text-center p-1 font-bold text-md w-full"> فشارهوا</p>--}}
{{--                                            <hr class="w-full border-yellow-400 my-1">--}}
{{--                                            <lottie-player--}}
{{--                                                        class="mx-2"--}}
{{--                                                        autoplay--}}
{{--                                                        loop--}}
{{--                                                        mode="normal"--}}
{{--                                                        speed="1"--}}
{{--                                                        src="{{url('json/pressure.json')}}"--}}
{{--                                                        style="width: 40px">--}}
{{--                                                </lottie-player>--}}




{{--                                                <div class="flex justify-center items-center flex-grow text-black">--}}
{{--                                                    --}}{{--                                                    @if(is_numeric($obj['hourly'][0]['dew_point'] ?? null) )--}}
{{--                                                    --}}{{--                                                        <p style="direction: ltr;display: inline-block"--}}
{{--                                                    --}}{{--                                                           class="text-sm font-bold ">{{round($obj['hourly'][0]['dew_point'] ?? 0,2)}}</p>--}}
{{--                                                    --}}{{--                                                    @else--}}
{{--                                                    <p class="text-xs mt-3 " style="direction: ltr">--}}
{{--                                                        {{$hole->GetLastPressureValue()}}ps--}}
{{--                                                        {{$obj['current']['pressure']}}--}}
{{--                                                    </p>--}}
{{--                                                    --}}{{--                                                    @endif--}}

{{--                                                </div>--}}

{{--                                            </div>--}}




                                        <div style="background-color: #eef56b4f; border: 5px dotted #FACC15;" class="h-20 gap-1 items-center p-2 text-center  shadow shadow-lg flex flex-col justify-center bg-blur">
                                            <p style="background-color: #f2fb44; color: black;" class="text-center p-1 font-bold text-xs w-full"> بارش امروز</p>
                                            <hr class="w-full border-yellow-400 my-1">
                                            <lottie-player
                                                        class="mx-2"
                                                        autoplay
                                                        loop
                                                        mode="normal"
                                                        speed="1"
                                                        src="{{'json/weather.json'}}"
                                                        style="width: 40px"
                                                >
                                                </lottie-player>




                                                <div class="flex justify-center items-center flex-grow text-black">
                                                    {{--                                                    @if(is_numeric($obj['hourly'][0]['dew_point'] ?? null) )--}}
                                                    {{--                                                        <p style="direction: ltr;display: inline-block"--}}
                                                    {{--                                                           class="text-sm font-bold ">{{round($obj['hourly'][0]['dew_point'] ?? 0,2)}}</p>--}}
                                                    {{--                                                    @else--}}
                                                    <p class="text-xs mt-3 ">
                                                         <span class="text-xs">
                                                                mm
                                                        </span>

                                                        <span class="text-xs">
                                                            {{\App\Repository\TempRepository::GetSumRainToday($hole->id)}}
                                                        </span>
                                                    </p>
                                                    {{--                                                    @endif--}}

                                                </div>

                                            </div>





                                        <div style="background-color: #eef56b4f; border: 5px dotted #FACC15;" class="h-20 gap-1 items-center p-2 text-center  shadow shadow-lg flex flex-col justify-center bg-blur">
                                            <p style="background-color: #f2fb44; color: black;" class="text-center p-1 font-bold text-xs w-full">احتمال بارش</p>
                                            <hr class="w-full border-yellow-400 my-1">
                                                <lottie-player
                                                        class="mx-2"
                                                        autoplay
                                                        loop
                                                        mode="normal"
                                                        speed="1"
                                                        src="{{'json/weather.json'}}"
                                                        style="width: 40px"
                                                >
                                                </lottie-player>
                                            <div class="flex justify-center items-center flex-grow text-black">

                                                    <p class="text-xs mt-3 ">


                                                        <span class="text-sm font-bold">
                @if(!isset($today['rain_chance']) && \App\Repository\TempRepository::GetSumRainToday($hole->id))
                                                                10%
                                                            @else
                                                                {{ $today['rain_chance'] ?? 0 }}%
                                                            @endif
            </span>
                                                    </p>


                                                </div>

                                        </div>

                                        <div style="background-color: #eef56b4f; border: 5px dotted #FACC15;" class="h-20 gap-1 items-center p-2 text-center  shadow shadow-lg flex flex-col justify-center bg-blur">
                                            <p style="background-color: #f2fb44; color: black;" class="text-center p-1 font-bold text-xs w-full">بارش از مهر </p>
                                            <hr class="w-full border-yellow-400 my-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" class=" text-black lg:w-8 lg:h-12 w-6 h-12" viewBox="0 0 24 24">
                                                    <path fill="currentColor" d="M4.72 11.439q-.183.084-.379.024q-.195-.061-.28-.244l-2.5-5q-.084-.182-.023-.378q.06-.195.243-.28q.183-.084.378-.023q.195.06.28.243l2.5 5q.084.183.024.378t-.244.28m3.5 7q-.182.103-.378.033q-.195-.07-.299-.253l-2-4q-.084-.182-.014-.378q.07-.195.253-.299q.183-.084.378-.014t.28.253l2.019 4q.084.183.014.368q-.07.186-.253.29m2.05-5q-.182.084-.387.024t-.29-.244l-3.5-7q-.084-.182-.024-.378q.06-.195.244-.28q.182-.103.387-.033t.29.253l3.5 7q.084.183.024.378t-.244.28m2.15-5q-.182.103-.378.043q-.195-.06-.28-.243l-.994-2.02q-.084-.182-.024-.387t.244-.29q.182-.084.384-.014t.287.253l1 2q.084.183.014.368q-.07.186-.253.29m.6 9.994q-.182.104-.387.036t-.29-.25l-1-2q-.084-.182-.014-.387t.253-.29t.368-.014t.29.253l1.019 1.98q.084.183.014.376q-.07.192-.253.296m4.65 0q-.182.104-.378.036q-.195-.067-.28-.25l-3.5-7q-.084-.182-.023-.378q.06-.195.243-.299q.183-.084.387-.014t.29.253l3.5 6.98q.084.183.014.376q-.07.192-.253.296m1.55-5.994q-.182.103-.378.033q-.195-.07-.299-.253l-3-6q-.084-.182-.014-.387t.253-.29t.378-.014t.28.253l3 6q.084.183.024.378t-.244.28m3 6q-.182.103-.378.033q-.195-.07-.299-.253l-1.5-3q-.084-.182-.014-.387t.253-.29t.378-.014t.28.253l1.5 3q.084.183.024.378t-.244.28"/>
                                                </svg>


                                            <div class="flex justify-center items-center flex-grow text-black">

                                                    <p class="text-xs mt-3 ">
                                                         <span class="text-xs">
                                                                mm
                                                        </span>

                                                        <span class="text-xs">
                                                            {{ \App\Repository\TempRepository::GetSumRain($hole->id) }}
        </span>
                                                        </span>
                                                    </p>


                                                </div>
                                        </div>

                                        <div style="background-color: #eef56b4f; border: 5px dotted #FACC15;" class="h-20 gap-1 items-center p-2 text-center  shadow shadow-lg flex flex-col justify-center bg-blur">
                                            <p style="background-color: #f2fb44; color: black;" class="text-center p-1 font-bold text-xs w-full">مجموع نیاز سرمایی</p>
                                            <hr class="w-full border-yellow-400 my-1">
                                            <svg class="w-12 h-12 inline-block" xmlns="http://www.w3.org/2000/svg" width="512" height="512" viewBox="0 0 512 512"><defs><symbol id="meteoconsThermometerColder0" viewBox="0 0 72 168"><circle cx="36" cy="132" r="36" fill="#2885c7"/><path fill="none" stroke="#2885c7" stroke-linecap="round" stroke-miterlimit="10" stroke-width="24" d="M36 12v120"><animateTransform attributeName="transform" calcMode="spline" dur="1s" keySplines=".42, 0, .58, 1; .42, 0, .58, 1" repeatCount="indefinite" type="translate" values="0 0; 0 18; 0 0"/></path></symbol><symbol id="meteoconsThermometerColder1" viewBox="0 0 118 278"><path fill="none" stroke="#cbd5e1" stroke-linecap="round" stroke-linejoin="round" stroke-width="6" d="M115 218.2c0 31.4-25 56.8-56 56.8S3 249.6 3 218.2a57 57 0 0 1 24-46.6V35.5a32 32 0 1 1 64 0v136a57 57 0 0 1 24 46.7ZM63 83h28M63 51h28m-28 64h28"/></symbol><symbol id="meteoconsThermometerColder2" viewBox="0 0 118 278"><use width="72" height="168" href="#meteoconsThermometerColder0" transform="translate(23 87)"/><use width="118" height="278" href="#meteoconsThermometerColder1"/></symbol></defs><use width="118" height="278" href="#meteoconsThermometerColder2" transform="translate(197 117)"/><path fill="#2a81bf" d="M372.5 271a4.6 4.6 0 0 0-3.2 1.3L350 290.7l-19.3-18.4a4.6 4.6 0 0 0-6.4 0a4.1 4.1 0 0 0 0 6l22.5 21.4a4.6 4.6 0 0 0 6.4 0l22.5-21.4a4.1 4.1 0 0 0 0-6a4.6 4.6 0 0 0-3.2-1.3Z" opacity="0"><animateTransform attributeName="transform" begin="-1.2s" calcMode="spline" dur="3s" keySplines=".55, 0, .1, 1; .55, 0, .1, 1" repeatCount="indefinite" type="translate" values="0 -30; 0 0; 0 30"/><animate attributeName="opacity" begin="-1.2s" calcMode="spline" dur="3s" keySplines=".55, 0, .1, 1; .55, 0, .1, 1" repeatCount="indefinite" values="0; 1; 0"/></path><path fill="#2a81bf" d="M372.5 244a4.6 4.6 0 0 0-3.2 1.3L350 263.7l-19.3-18.4a4.6 4.6 0 0 0-6.4 0a4.1 4.1 0 0 0 0 6l22.5 21.4a4.6 4.6 0 0 0 6.4 0l22.5-21.4a4.1 4.1 0 0 0 0-6a4.6 4.6 0 0 0-3.2-1.3Z" opacity="0"><animateTransform attributeName="transform" begin="-1.1s" calcMode="spline" dur="3s" keySplines=".55, 0, .1, 1; .55, 0, .1, 1" repeatCount="indefinite" type="translate" values="0 -30; 0 0; 0 30"/><animate attributeName="opacity" begin="-1.1s" calcMode="spline" dur="3s" keySplines=".55, 0, .1, 1; .55, 0, .1, 1" repeatCount="indefinite" values="0; 1; 0"/></path><path fill="#2a81bf" d="M372.5 217a4.6 4.6 0 0 0-3.2 1.3L350 236.7l-19.3-18.4a4.6 4.6 0 0 0-6.4 0a4.1 4.1 0 0 0 0 6l22.5 21.4a4.6 4.6 0 0 0 6.4 0l22.5-21.4a4.1 4.1 0 0 0 0-6a4.6 4.6 0 0 0-3.2-1.3Z" opacity="0"><animateTransform attributeName="transform" begin="-1s" calcMode="spline" dur="3s" keySplines=".55, 0, .1, 1; .55, 0, .1, 1" repeatCount="indefinite" type="translate" values="0 -30; 0 0; 0 30"/><animate attributeName="opacity" begin="-1s" calcMode="spline" dur="3s" keySplines=".55, 0, .1, 1; .55, 0, .1, 1" repeatCount="indefinite" values="0; 1; 0"/></path></svg>







                                            <?php
                                                $sum_zero=\App\Repository\TempRepository::sumZirSefrTempInHours($hole->id);
                                                $sum_high_temp_hour=\App\Repository\TempRepository::sumHighTempEmsalInHours($hole->id);
                                                $niazSarmayiHour = \App\Repository\TempRepository::sumSefrTaHaftTempInHours($hole->id);


//                                                    $selectedPiece=\App\Models\Piece::query()
//                                                        ->where('hole_id',$hole->id)
//                                                        ->first();
//
//                                                    $darsad_coolNeed = ($niazSarmayiHour / $selectedPiece->product['coolNeed']) * 100;

                                                    ?>

                                                <div class="flex justify-center items-center flex-grow text-black">
                                                    {{--                                                    @if(is_numeric($obj['hourly'][0]['dew_point'] ?? null) )--}}
                                                    {{--                                                        <p style="direction: ltr;display: inline-block"--}}
                                                    {{--                                                           class="text-sm font-bold ">{{round($obj['hourly'][0]['dew_point'] ?? 0,2)}}</p>--}}
                                                    {{--                                                    @else--}}
                                                    <p class="text-xs mt-3 ">
                                                        {{$niazSarmayiHour}}
                                                        ساعت
{{--                                                        @if($darsad_coolNeed > 100)--}}
{{--                                                            100--}}
{{--                                                        @else--}}
{{--                                                            {{is_numeric($darsad_coolNeed)?round($darsad_coolNeed,3):0}}--}}
{{--                                                            %--}}
{{--                                                        @endif--}}
                                                    </p>
                                                    {{--                                                    @endif--}}

                                                </div>

                                            </div>


                                        <div style="background-color: #eef56b4f; border: 5px dotted #FACC15;" class="h-20 gap-1 items-center p-2 text-center  shadow shadow-lg flex flex-col justify-center bg-blur">
                                            <p style="background-color: #f2fb44; color: black;" class="text-center p-1 font-bold text-xs w-full">نیاز گرمایی</p>
                                            <hr class="w-full border-yellow-400 my-1">
                                            <lottie-player
                                                    class="mx-2"
                                                    autoplay
                                                    loop
                                                    mode="normal"
                                                    speed="1"
                                                    src="{{url('json/hot.json')}}"
                                                    style="width: 40px"
                                            >
                                            </lottie-player>


                                            <div class="flex justify-center items-center flex-grow text-black">

                                                 <span class="text-xs w-full text-center  ">
                                @if(isset($sum_high_temp_hour) )

                                                            {{$sum_high_temp_hour}}
                                                            ساعت

                                                        @else
                                                            --

                                                        @endif

                            </span>



{{--                                                <p style="direction: ltr;display: inline-block"--}}
{{--                                                   class="text-sm w-full text-center font-bold  ">--}}
{{--                                                    @if($darsad_heat_need > 100)--}}
{{--                                                        100--}}
{{--                                                    @else--}}
{{--                                                        {{is_numeric($darsad_heat_need)?round($darsad_heat_need,1):0}}--}}
{{--                                                        %--}}
{{--                                                    @endif--}}
{{--                                                </p>--}}



                                            </div>
                                        </div>



                                        <div style="background-color: #eef56b4f; border: 5px dotted #FACC15;" class="h-20 gap-1 items-center p-2 text-center  shadow shadow-lg flex flex-col justify-center bg-blur">
                                            <p style="background-color: #f2fb44; color: black;" class="text-center p-1 font-bold text-xs w-full">یخبندان </p>
                                            <hr class="w-full border-yellow-400 my-1">
                                            <svg class="w-8 h-8 inline-block" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"
                                                 role="img" width="1em" height="1em" preserveAspectRatio="xMidYMid meet"
                                                 viewBox="0 0 128 128">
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


                                            <div class="flex justify-center items-center flex-grow text-black">

                                                <p class="text-xs mt-3 ">
                                                         <span class="text-xs">
                                                                mm
                                                        </span>

                                                    <span class="text-xs">
                                                           @if(isset($sum_zero) )

                                                            {{$sum_zero}}
                                                            ساعت

                                                        @else
                                                            --

                                                        @endif
        </span>
                                                    </span>
                                                </p>


                                            </div>
                                        </div>






                                    </div>
                                </div>
                                <div class="flex justify-center items-center mt-3 ">
                                    <div class=" gap-2  text-center">
                                        @permission('agricul-view-holes')
                                        <a  style="background-color: #FBBF24; color: black;border-radius: 0.75rem !important; border-color: #F59E0B;"    class="eleven button px-1 text-md py-2  m-1"  data-bs-toggle="نمایش  وضعیت جوی" title="نمایش  وضعیت جوی" href="{{ route('nAgricul.weather-hole', $hole) }}" >
                                            <x-icons.weather class="w-6 h-6 inline"></x-icons.weather>
                                             پیش بینی هواشناسی
                                        </a>
                                        @endpermission

                                        @permission('agricul-view-drops')
                                        <a  style="background-color: #FBBF24; color: black;border-radius: 0.75rem !important; border-color: #F59E0B;"    class="eleven button px-1 text-md py-2  m-1" data-bs-toggle="نمایش آفات" title="نمایش آفات" href="{{ route('nAgricul.drops', ['hid'=>$hole->id]) }}" >
                                            <x-icons.drop class="w-6 h-6 inline"/>
                                           مدیریت آفات
                                        </a>
                                        @endpermission

                                        @permission('agricul-view-pieces')
                                        <a  style="background-color: #FBBF24; color: black;border-radius: 0.75rem !important; border-color: #F59E0B;"    class="eleven button px-1 text-md py-2  m-1" data-bs-toggle="مدیریت قطعات ایستگاه" title="مدیریت قطعات ایستگاه" href="{{ route('nAgricul.pieces', ['hid'=>$hole->id]) }}" >
                                            <x-icons.piece class="w-6 h-6 inline"/>
                                            مدیریت باغات
                                        </a>
                                        @endpermission

                                        @permission('agricul-view-holes')
                                        <a style="background-color: #FBBF24; color: black; border-radius: 0.75rem !important; border-color: #F59E0B;"    class="eleven button px-1 text-md py-2  m-1" data-bs-toggle="دریافت خروجی ایستگاه" title="دریافت خروجی ایستگاه" href="{{ route('nAgricul.export-hole', $hole) }}" >
                                            <x-icons.export class="w-6 h-6 inline"></x-icons.export>
                                            گزارش هواشناسی
                                        </a>
                                        @endpermission





                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                @endforeach
            </div>
        </div>

        <div class="absolute inset-y-0 left-0 z-10 flex items-center">
            <button @click="swiper.slidePrev()"
                    class="-ml-2 lg:-ml-4 flex justify-center items-center w-10 h-10 rounded-full text-gray-500 focus:outline-none">
                <svg viewBox="0 0 20 20" fill="currentColor" class="chevron-left w-12 h-12"><path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
            </button>
        </div>
    </div>


            <div style="background-color: #F59E0B;" class="flex items-center justify-between mt-5   p-2 text-white bg-green-c rounded-lg">

                <h3 class="text-xl font-bold flex-1 text-center">
                   کارشناسی

                </h3>
                <img src="{{ url('img/logo_kav.png') }}" width="40" height="40" class="mr-4">
            </div>


  <div class="lg:grid grid-cols-2 my-3 gap-4">

                <div class="col-span-3 grid lg:grid-cols-2 gap-4">
                <div  class="h-full relative w-full border-b-4 border-yellow-600 rounded-lg shadow-c bg-white">
                    <div class="pb-3 " style="overflow-y: auto">
                        <div class="flex items-center   px-3 rounded-md py-2 ">
                            <div class="p-1 flex justify-center items-center rounded-xl bg-yellow-500 w-12 h-12" >
                                <svg  class="h-8 w-8 text-white" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" focusable="false" width="1em" height="1em" style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);" preserveAspectRatio="xMidYMid meet" viewBox="0 0 32 32"><path d="M30 4.656l-1.28.375L5.812 12H2v8h3.813l1.968.594l-.03.093v.032c-.642 2.112.547 4.46 2.75 5.124c.01.003.022-.003.03 0c2.123.645 4.473-.53 5.126-2.75l.03-.094l13.033 3.97l1.28.374V4.656zm-2 2.688v17.312L6.28 18.03L6.157 18H4v-4h2.156l.125-.03L28 7.343zM9.687 21.187l4.094 1.22l-.03.093v.03c-.344 1.17-1.586 1.742-2.656 1.407c-1.17-.343-1.772-1.554-1.438-2.625v-.03l.03-.095z" fill="currentColor"/><rect x="0" y="0" width="32" height="32" fill="rgba(0, 0, 0, 0)" /></svg>
                            </div>
                            <div class="mr-2">
                                <h4 class="text-sm font-bold text-center ">
                                    توصیه ها
                                </h4>
                            </div>

                        </div>

                        <div class="py-1  font-bold px-3 m-1 rounded text-gray-500">
                            <div class="w-full text-xs  flex flex-column  items-center justify-right">
                                <span class="ml-auto text-xs text-green-500">
                                    تایید شده:
                                </span>
                                <span class="mr-auto text-green-500  font-bold	 px-3 py-1 ">
                                         {{$advice_accept}}
                                    عدد
                                    </span>
                            </div>

                        </div>
                        <div class="py-1 font-bold px-3 m-1 rounded text-gray-500">
                            <div class="w-full text-xs  flex flex-column  items-center justify-right">
                                <span class="ml-auto text-xs text-yellow-500">
                                    در حال بررسی:
                                </span>
                                <span class="mr-auto text-yellow-500  font-bold	 px-3 py-1 ">
                                         {{$advice_wait}}
                                    عدد
                                    </span>
                            </div>

                        </div>
                        <div class="py-1 font-bold px-3 m-1 rounded text-gray-500">
                            <div class="w-full text-xs  flex flex-column  items-center justify-right">
                                <span class="ml-auto text-xs text-red-500">
                                    رد شده:
                                </span>
                                <span class="mr-auto text-red-500  font-bold	 px-3 py-1 ">
                                         {{$advice_refused}}
                                    عدد
                                    </span>
                            </div>

                        </div>
                    </div>
                    <div class="pb-3 mt-auto flex justify-end items-center w-full px-3">
                        @permission('agricul-view-advices')
                        <a href="{{route('nAgricul.advices')}}" class="eleven text-xs button p-2 text-xs  bg-yellow-500 mb-1">
                            ثبت توصیه
                        </a>
                        @endpermission
                    </div>
                </div>
                <div  class="h-full relative w-full border-b-4 border-yellow-600 rounded-lg shadow-c bg-white">
                    <div class="pb-3" style="overflow-y: auto">
                        <div class="flex items-center   px-3 rounded-md py-2  ">
                            <div class="p-1 flex justify-center items-center rounded-xl bg-yellow-500 w-12 h-12" >
                                <x-icons.learn class="h-8 w-8 text-white"/>
                            </div>
                            <div class="mr-2">
                                <h4 class="text-sm font-bold text-center">
                                    آموزش مجازی
                                    <span class="text-yellow-500"></span>
                                </h4>
                            </div>

                        </div>

                        <div class="py-1 font-bold px-3 m-1 rounded text-gray-500">
                            <div class="w-full text-xs  flex flex-column  items-center justify-right">
                                <span class="ml-auto text-xs text-green-500">
                                    تایید شده:
                                </span>
                                <span class="mr-auto text-green-500  font-bold	 px-3 py-1 ">
                                         {{$learnings_accept}}
                                    عدد
                                    </span>
                            </div>

                        </div>
                        <div class="py-1 font-bold px-3 m-1 rounded text-gray-500">
                            <div class="w-full text-xs  flex flex-column  items-center justify-right">
                                <span class="ml-auto text-xs text-yellow-500">
                                    در حال بررسی:
                                </span>
                                <span class="mr-auto text-yellow-500  font-bold	 px-3 py-1 ">
                                         {{$learnings_wait}}
                                    عدد
                                    </span>
                            </div>

                        </div>
                        <div class="py-1 font-bold px-3 m-1 rounded text-gray-500">
                            <div class="w-full text-xs  flex flex-column  items-center justify-right">
                                <span class="ml-auto text-xs text-red-500">
                                    رد شده:
                                </span>
                                <span class="mr-auto text-red-500  font-bold	 px-3 py-1 ">
                                         {{$learnings_refused}}
                                    عدد
                                    </span>
                            </div>

                        </div>
                    </div>
                    <div class="pb-3 mt-auto flex justify-end items-center w-full px-3">
                        @permission('agricul-view-online-learnings')
                        <a href="{{route('nAgricul.online-learnings')}}"  class="eleven text-xs button p-2 text-xs  bg-yellow-500 mb-1">
                            ثبت آموزش
                        </a>
                        @endpermission
                    </div>
                </div>
                <div  class="h-full relative w-full border-b-4 border-yellow-600 rounded-lg shadow-c bg-white">
                    <div class="pb-3" style="overflow-y: auto">
                        <div class="flex items-center   px-3 rounded-md py-2 ">
                            <div class="p-1 flex justify-center items-center rounded-xl bg-yellow-500  w-12 h-12" >
                                <x-icons.public-forecast class="h-8 w-8 text-white"/>
                            </div>
                            <div class="mr-2">
                                <h4 class="text-sm font-bold text-center ">
                                    پیش بینی عمومی
                                </h4>
                            </div>

                        </div>

                        <div class="py-1 font-bold px-3 m-1 rounded text-gray-500">
                            <div class="w-full text-xs  flex flex-column  items-center justify-right">
                                <span class="ml-auto text-xs text-green-500">
                                    تایید شده:
                                </span>
                                <span class="mr-auto text-green-500  font-bold	 px-3 py-1 ">
                                         {{$pforecasts_accept}}
                                    عدد
                                    </span>
                            </div>

                        </div>
                        <div class="py-1 font-bold px-3 m-1 rounded text-gray-500">
                            <div class="w-full text-xs  flex flex-column  items-center justify-right">
                                <span class="ml-auto text-xs text-yellow-500">
                                    در حال بررسی:
                                </span>
                                <span class="mr-auto text-yellow-500  font-bold	 px-3 py-1 ">
                                         {{$pforecasts_wait}}
                                    عدد
                                    </span>
                            </div>

                        </div>
                        <div class="py-1 font-bold px-3 m-1 rounded text-gray-500">
                            <div class="w-full text-xs  flex flex-column  items-center justify-right">
                                <span class="ml-auto text-xs text-red-500">
                                    رد شده:
                                </span>
                                <span class="mr-auto text-red-500  font-bold	 px-3 py-1 ">
                                         {{$pforecasts_refused}}
                                    عدد
                                    </span>
                            </div>

                        </div>
                    </div>
                    <div class="pb-3 mt-auto flex justify-end items-center w-full px-3">
                        @permission('agricul-view-public-forecasts')
                        <a href="{{route('nAgricul.public-forecasts')}}" class="eleven text-xs button p-2 text-xs  bg-yellow-500 mb-1">
                            ثبت پیش بینی عمومی
                        </a>
                        @endpermission
                    </div>
                </div>
                <div  class="h-full relative w-full border-b-4 border-yellow-600 rounded-lg shadow-c bg-white">
                    <div class="pb-3" style="overflow-y: auto">
                        <div class="flex items-center   px-3 rounded-md py-2 ">
                            <div class="p-1 flex justify-center items-center rounded-xl bg-yellow-500 w-12 h-12" >
                                <x-icons.technical-forecast class="h-8 w-8 text-white"/>
                            </div>
                            <div class="mr-2">
                                <h4 class="text-sm font-bold text-center">
                                    پیش بینی تخصصی
                                </h4>
                            </div>

                        </div>

                        <div class="py-1 font-bold px-3 m-1 rounded text-gray-500">
                            <div class="w-full text-xs  flex flex-column  items-center justify-right">
                                <span class="ml-auto text-xs text-green-500">
                                    تایید شده:
                                </span>
                                <span class="mr-auto text-green-500  font-bold	 px-3 py-1 ">
                                         {{$tforecasts_accept}}
                                    عدد
                                    </span>
                            </div>

                        </div>
                        <div class="py-1 font-bold  px-3 m-1 rounded text-gray-500">
                            <div class="w-full text-xs  flex flex-column  items-center justify-right">
                                <span class="ml-auto text-xs text-yellow-500">
                                    در حال بررسی:
                                </span>
                                <span class="mr-auto text-yellow-500  font-bold	 px-3 py-1 ">
                                         {{$tforecasts_wait}}
                                    عدد
                                    </span>
                            </div>

                        </div>
                        <div class="py-1  font-bold px-3 m-1 rounded text-gray-500">
                            <div class="w-full text-xs  flex flex-column  items-center justify-right">
                                <span class="ml-auto text-xs text-red-500">
                                    رد شده:
                                </span>
                                <span class="mr-auto text-red-500  font-bold	 px-3 py-1 ">
                                         {{$tforecasts_refused}}
                                    عدد
                                    </span>
                            </div>

                        </div>
                    </div>
                    <div class="pb-3 mt-auto flex justify-end items-center w-full px-3">
                        @permission('agricul-view-technical-forecasts')
                        <a href="{{route('nAgricul.technical-forecasts')}}" class="eleven text-xs button p-2 text-xs  bg-yellow-500 mb-1">
                            ثبت پیش بینی تخصصی
                        </a>
                        @endpermission
                    </div>
                </div>
            </div>
  </div>


                <div class="flex items-center justify-between bg-green-c mb-1 mt-1 p-2 text-white bg-green-c rounded-lg">

                    <h3 class="text-xl font-bold flex-1 text-center">
                       امور مالی

                    </h3>
                    <img src="{{ url('img/logo_kav.png') }}" width="40" height="40" class="mr-4">
                </div>

                <div  class="w-full  shadow-c relative w-full border-b-4 border-green-c rounded-lg bg-white">
                    <div class="pb-3 " style="overflow-y: auto">
                        <div class="flex items-center   px-3 rounded-md py-2 ">
                            <div class="p-1 flex justify-center items-center rounded-xl bg-green-c  w-12 h-12" >
                                <x-icons.money class="h-8 w-8 text-white"/>
                            </div>
                            <div class="mr-2">
                                <h4 class="text-sm font-bold text-center ">
                                    امور مالی
                                </h4>
                            </div>

                        </div>

                        <div class="py-1 text-sm font-bold px-3 m-1 text-center rounded text-gray-500">
                            حق مشاوره:
                            {{number_format(auth()->user()->budget)  }}
                            (ریال)
                        </div>
                        <div  class="lg-absolute  flex justify-center items-center p-4 w-full h-100">
{{--                            <lottie-player--}}
{{--                                class="w-full h-100 "--}}
{{--                                autoplay--}}
{{--                                loop--}}
{{--                                mode="normal"--}}
{{--                                speed="1"--}}
{{--                                src="{{url('json/money.json')}}"--}}
{{--                            >--}}
{{--                            </lottie-player>--}}
                        </div>


                        <x-action-message class="p-2" on="withdraw" delay="1000000">
                            <div class="w-full p-2 my-2 border rounded-md border-red-400 bg-white text-gray-800">
                                در خواست تسویه شما ثبت شد و در اولین فرصت انجام خواهد شد.
                            </div>
                            <div class="mt-4 w-full"></div>
                        </x-action-message>

                    </div>
                    <x-global.modal id="delete-modal-1" class="w-auto sm:w-1/2 lg:w-1/3 m-4">
                        <div class="grid gap-4">
                            <h3 class="text-1xl font-bold">تسویه حساب</h3>
                            <p>آیا نسبت به تسویه حساب مطمعن هستید؟
                            </p>
                            <div>
                                <button class="inline text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                                        @click="hideModal('delete-modal-1')">انصراف
                                </button>
                                <button class="inline text-green-500 hover:bg-green-200 text-center rounded p-2"
                                        @click="hideModal('delete-modal-1')"
                                        wire:click="withdraw">تسویه
                                </button>
                            </div>
                        </div>
                    </x-global.modal>

                    <div class="absolute bottom-0 pb-3 mt-auto flex justify-end items-center w-full px-3 gap-1">
                        <a href="{{ route('nAgricul.finance') }}"
                           class="eleven text-xs button p-2 text-xs  bg-green-c mb-1">
                            امور مالی
                        </a>

                        <button
                                wire:loading.attr="disabled"
                                data-bs-toggle="تسویه حساب"
                                title="تسویه حساب"
                                @click="showModal('delete-modal-1')"
                                class="eleven text-xs button p-2 text-xs bg-green-c mb-1">
                            <svg class="h-5 w-5  inline animate animate-spin" wire:loading
                                 aria-hidden="true" focusable="false" data-prefix="far"
                                 data-icon="sync-alt" role="img"
                                 xmlns="http://www.w3.org/2000/svg"
                                 viewBox="0 0 512 512">
                                <path fill="currentColor"
                                      d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56-2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>
                            </svg>
                            تسویه شود
                        </button>
                    </div>
                </div>

            </div>

