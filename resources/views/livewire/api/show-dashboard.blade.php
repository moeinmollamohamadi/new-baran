
<section >
    <style>

        #clock, #season {
            transition: all 0.5s ease;
        }
        .season-icon {
            font-size: 6rem;
        }
    </style>
<div class="container mx-auto ">

    <!-- Clock and Season Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-1 ">
        <div class="col-span-2 h-full" >
            <div class="lg:grid xl:grid h-full grid-cols-1 h-full md:grid-cols-1 lg:grid-cols-2 gap-1 " >
                <!-- Smart Fields Area Card -->
                    <div class="flex items-center col-span-2 px-5  shadow-md rounded-sm bg-white shadow" style="border: 4px double #b7b7b7;">
                        <div style="background: #5d7430" class="p-2 rounded-full ">
                            <svg class="h-10 w-10 text-white" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 48 48"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" d="M19.42 32.46a6.017 6.017 0 1 1 6.188-8.533M12.824 12.444l5.556-1.859"/><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" d="m26.47 34.66l-7.375-7.375c-1.394-1.915.82-3.394 2.15-2.15l4.288 3.975c-.481-1.521 1.102-4.006 3.414-.952c-.589-3.147 2.233-3.566 3.514-1.383c-.3-2.408 1.818-2.83 3.208-1.335l5.826 5.827c3.074 3.067-1.274 11.289-8.034 9.957L23.086 37.62c-1.212-.302-2.749-3.36 3.073-1.988c.428.101.154-.114.311-.972"/><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" d="M29.363 22.377L24.309 7.544c-.534-1.334-1.478-2.212-3.907-1.438L7.161 10.473c-1.724.703-1.936 1.703-1.403 3.499l8.553 25.641c.965 2.895 2.58 2.832 4.308 2.254l3.633-1.4"/></svg>
                        </div>
                        <div class="mx-5">
                            <h4 class="text-2xl font-semibold text-gray-700">{{$pieces_area?round($pieces_area/10000,2):''}} هکتار</h4>
                            <div class="pt-2 text-gray-500">اراضی هوشمند</div>
                        </div>
                    </div>


                <!-- Smart Stations Count Card -->
                <div style="border: 4px double #b7b7b7;" class="bg-white shadow-md rounded-sm  border flex flex-col items-center justify-center transform hover:scale-105 transition-transform">
                    <div class="flex items-center  px-5 ">
                        <div >
                            <x-icons.hole class="h-10 w-10 text-white"></x-icons.hole>
                        </div>
                        <div class="mx-5">
                            <h4 class="text-lg font-semibold text-gray-700">{{count($holes)}} عدد</h4>
                            <div class="pt-2 text-md text-gray-500">ایستگاه‌ هوشمند</div>
                        </div>
                    </div>


                </div>

                <!-- Farmers Count Card -->
                <div style="border: 4px double #b7b7b7;" class="bg-white shadow-md rounded-sm flex border flex-col items-center justify-center transform hover:scale-105 transition-transform">
                    <div class="flex items-center  px-5 ">
                        <div  class="">
                            <x-icons.farmer class="h-10 w-10 text-white"></x-icons.farmer>
                        </div>
                        <div class="mx-5">
                            <h4 class="text-lg font-semibold text-gray-700">{{$count_owner}} نفر</h4>
                            <div class="pt-2 text-md text-gray-500">کشاورزان</div>
                        </div>
                    </div>
                </div>

                <!-- Operators Count Card -->
                <div style="border: 4px double #b7b7b7;" class="bg-white shadow-md rounded-sm border  flex flex-col items-center justify-center transform hover:scale-105 transition-transform">
                    <div class="flex items-center  px-5 ">
                        <div >
                            <x-icons.worker class="h-10 w-10 text-white"></x-icons.worker>
                        </div>
                        <div class="mx-5">
                            <h4 class="text-lg font-semibold text-gray-700">{{$count_agent}} نفر</h4>
                            <div class="pt-2 text-md text-gray-500">متصدیان</div>
                        </div>
                    </div>
                </div>

                <!-- Experts Count Card -->
                <div style="border: 4px double #b7b7b7;" class="bg-white shadow-md rounded-sm border   flex flex-col items-center justify-center transform hover:scale-105 transition-transform">
                    <div class="flex items-center  px-5 ">
                        <div >
                            <x-icons.office-worker class="h-10 w-10 text-white"></x-icons.office-worker>
                        </div>
                        <div class="mx-5">
                            <h4 class="text-lg font-semibold text-gray-700">{{$count_agricul}} نفر</h4>
                            <div class="pt-2 text-md text-gray-500">کارشناسان</div>
                        </div>
                    </div>

                </div>

            </div>

            {{--            <div id="clock" class="text-5xl font-bold text-blue-600"></div>--}}
        </div>
        <div class="bg-white h-full shadow-md rounded-sm p-8 "  style="border: 4px double #b7b7b7;">
            <div class="lg:flex justify-between items-center">
                <div>
                    <u class="font-bold text-green-700 text-lg">
                            {{verta()->format('l d %B')}}
                        </u>
                </div>

                <div>
                    <div id="clock" class="text-2xl text-left font-bold text-green-600"></div>
                </div>
            </div>


            <div >
                <div class="flex justify-center items-center my-3">
                    @php($month=verta()->month)



                    @if ($month >= 1 && $month <= 3)
                        <img class="w-48 h-48" src="{{url('img/spring.jpg')}}">

                    @elseif ($month >= 4 && $month <= 6)
                        <img class="w-48 h-48" src="{{url('img/summer.jpg')}}">
                    @elseif ($month >= 7 && $month <= 9)
                        <img class="w-48 h-48" src="{{url('img/fall.jpg')}}">
                    @else
                        <img class="w-48 h-48" src="{{url('img/winter.jpg')}}">

                    @endif


                </div>
                <div class="flex justify-center  items-center">
                    <div id="season" class="text-xl font-bold  mb-4">
                    </div>

                </div>
            </div>

        </div>
    </div>
    <div class="grid h-full grid-cols-1 md:grid-cols-1 lg:grid-cols-1 gap-1 mt-1">

        <div style="border: 4px double #b7b7b7;" class="bg-white col-span-2 shadow-md border rounded-sm py-4 flex flex-col items-center justify-center transform hover:scale-105 transition-transform">
            <div class="w-full">
                <h3 class="text-xl  font-bold text-center ">
                    توصیه های هواشناسی کشاورزی
                </h3>
                <div class="w-100 text-center my-3 px-4 py-5">
                    <div x-data="{swiper: null}"
                         x-init="swiper = new Swiper($refs.container, {
                                             loop: true,
                                                 slidesPerView: 1,
                                                 spaceBetween: 0,

                                                 breakpoints: {
                                                   640: {
                                                     slidesPerView: 1,
                                                     spaceBetween: 0,
                                                   },
                                                   768: {
                                                     slidesPerView: 1,
                                                     spaceBetween: 0,
                                                   },
                                                   1024: {
                                                     slidesPerView: 1,
                                                     spaceBetween: 0,
                                                   },
                                                   1400: {
                                                     slidesPerView: 1,
                                                     spaceBetween: 0,
                                                   },
                                                 },
                                               })"
                         class="">

                        <div class="absolute inset-y-0 right-0 z-10 flex items-center">
                            <button @click="swiper.slideNext()"
                                    class=" -mr-2 lg:-mr-4 flex justify-center items-center w-10 h-10 rounded-full  focus:outline-none">
                                <svg viewBox="0 0 20 20" fill="currentColor" class="chevron-right w-6 h-6">
                                    <path fill-rule="evenodd"
                                          d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                          clip-rule="evenodd"></path>
                                </svg>
                            </button>
                        </div>

                        <div class="swiper-container" x-ref="container">
                            <div class="swiper-wrapper">
                                <!-- Slides -->
                                @if(count($advices) > 0 || count($forecasts_t) > 0 || count($forecasts_p) > 0)

                                    @foreach( $forecasts_t as $key=>$forecastT)
                                        <div class="swiper-slide p-4 ">
                                            <div class="w-2/3 mx-auto">
                                                <p class="text-center text-sm">
                                                    {{$forecastT->type}}
                                                    @if($forecastT->getHole)
                                                        <u class="font-bold">
                                                            ( {{ 'ایستگاه'.' '.$forecastT->getHole->Name.' ' }})
                                                        </u>

                                                    @else
                                                        (چاه نامشخص)
                                                    @endif

                                                </p>
                                                <p class="text-center text-sm font-bold">
                                                    کارشناس
                                                    {{ $forecastT->agricul->Name.' '.$forecastT->agricul->Lname}}
                                                </p>
{{--                                                <p class="text-center text-sm" style="direction: ltr">--}}
{{--                                                    {{verta($forecastT->created_at)->format('Y/m/d')}}--}}
{{--                                                </p>--}}
                                            </div>
                                        </div>
                                    @endforeach
                                    @foreach( $forecasts_p as $key=>$forecastP)
                                        <div class="swiper-slide p-4 ">
                                            <div class="w-2/3 mx-auto">
                                                <p class="text-center text-sm">
                                                    {{$forecastP->text}}
                                                    @if($forecastP->getHole)
                                                        <u class="font-bold">
                                                            ( {{ 'ایستگاه'.' '.$forecastP->getHole->Name.' ' }})
                                                        </u>

                                                    @else
                                                        (چاه نامشخص)
                                                    @endif

                                                </p>
                                                <p class="text-center font-bold text-sm">
                                                    {{ $forecastP->agricul->Name.' '.$forecastP->agricul->Lname}}
                                                </p>
{{--                                                <p class="text-center text-sm" style="direction: ltr">--}}
{{--                                                    {{verta($forecastP->created_at)->format('Y/m/d')}}--}}
{{--                                                </p>--}}

                                            </div>
                                        </div>
                                    @endforeach
                                    @foreach( $advices as $key=>$advice)
                                        <div class="swiper-slide ">
                                            <div class="w-2/3 mx-auto">
                                            <p class="text-center text-sm">
                                                {{$advice->text}}
                                                @if($advice->getHole)
                                                    <u class="font-bold">
                                                         ( {{ 'ایستگاه'.' '.$advice->getHole->Name.' ' }})
                                                    </u>

                                                @else
                                                    (چاه نامشخص)
                                                @endif

                                            </p>
                                            <p class="text-center font-bold text-sm">
                                                {{ $advice->getAuthorName()}}
                                            </p>
{{--                                            <p class="text-center text-sm" style="direction: ltr">--}}
{{--                                                {{verta($advice->created_at)->format('Y/m/d')}}--}}
{{--                                            </p>--}}
                                            </div>
                                        </div>
                                    @endforeach

                                @else
                                    <h3 CLASS="py-5 w-full text-gray-900 text-center text-sm">برای این چاه هیچ توصیه ای ثبت نشده
                                        است</h3>
                                @endif
                            </div>
                        </div>

                        <div class="absolute inset-y-0 left-0 z-10 flex items-center">
                            <button @click="swiper.slidePrev()"
                                    class=" -ml-2 lg:-ml-4 flex justify-center items-center w-10 h-10 rounded-full  focus:outline-none">
                                <svg viewBox="0 0 20 20" fill="currentColor" class="chevron-left w-6 h-6">
                                    <path fill-rule="evenodd"
                                          d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z"
                                          clip-rule="evenodd"></path>
                                </svg>
                            </button>
                        </div>
                    </div>

                </div>

                <div class="flex justify-center item-center space-x-4 gap-2">
                    <a class="eleven text-xs button p-2 text-xs  bg-gray-500 mb-1"  data-bs-toggle="هواشناسی ایستگاه" title=" هواشناسی ایستگاه‌ها" href="{{url(route('company.weather-station')) }}">
                        هواشناسی ایستگاه
                    </a>
                    <!-- Monitoring Button -->
                    <a class="eleven text-xs button p-2 text-xs  bg-orange-c mb-1"  data-bs-toggle="مانیتورینگ ایستگاه‌ها" title=" مانیتورینگ ایستگاه‌ها" href="{{url(route('company.monitoring')) }}">
                        مانیتورینگ ایستگاه‌ها
                    </a>
                    <!-- Pump Status Button -->
                    <a class="eleven text-xs button p-2 text-xs  bg-blue-c mb-1"  data-bs-toggle="وضعیت پمپ" title=" وضعیت پمپ " href="{{url(route('company.holes-status')) }}">
                        پایش پمپ
                    </a>
                </div>
                    <div class="flex justify-center item-center space-x-4 gap-2">
                    <!-- Stations Button -->
                    <a class="eleven text-xs button p-2 text-xs  bg-green-c mb-1"  data-bs-toggle="ایستگاه های هواشناسی" title=" ایستگاه های هواشناسی " href="{{url(route('company.holes')) }}">
                            هوشمند سازی
                    </a>
                    <a class="eleven text-xs button p-2 text-xs  bg-green-700 mb-1"  data-bs-toggle="وضعیت بیمه " title=" وضعیت بیمه " href="{{url(route('company.pieces-bime')) }}">
                        استعلام بیمه
                    </a>
                    <a class="eleven text-xs button p-2 text-xs  bg-blue-700 mb-1"  data-bs-toggle="دستگاه سطح آب " title=" وضعیت سطح آّب " href="{{url(route('company.water-level')) }}">
                        پایش استخرآب
                    </a>
                        <a class="eleven text-xs button p-2 text-xs  bg-blue-700 mb-1"  data-bs-toggle="دستگاه رطوبت  " title=" وضعیت رطوبت خاک " href="{{url(route('company.soil-moisture-monitoring')) }}">
                            پایش رطوبت
                        </a>
                </div>
            </div>

            </div>

        </div>

    </div>

    @push('head')
        <style>


            .bg-orange-c{
                background: #ff5100;
            }
            .bg-blue-c{
                background: #007bff;
            }
            .bg-green-c{
                background: #058e00;
            }
            .bg-red-c{
                background: #d50000;
            }
            .eleven:hover {
                box-shadow: 0 0px 0px #bababa, inset 0 0 10px #bababa;
            }
            .eleven {
                box-shadow: 0 0 3px rgba(0, 0, 0, 0.4);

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
        <link href="{{url('swiper/package/swiper-bundle.min.css')}}" rel="stylesheet"/>
        <style>
            .shadow-c{
                box-shadow: 0 0 10px rgba(0,0,0,0.4);
            }

        </style>

    @endpush

    @push('scripts')
    <script src="{{url('swiper/package/swiper-bundle.min.js')}}"></script>

    <script>
        function updateClock() {

            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            document.getElementById('clock').textContent = `${hours}:${minutes}:${seconds}`;
        }

        function updateSeason() {
            const month = new Date().getMonth();
            let season = '';
            @php($year=verta()->format("Y"))
            @php($month=verta()->month)



            @if ($month >= 1 && $month <= 3)
                season = '<span style="color: deeppink">';
                season += '🌸 بهار' ;
                season +=  {{$year}}  ;
                season += '</span>';

             @elseif ($month >= 4 && $month <= 6)
                season = '<span style="color: #fad33f">';
                season += '☀️ تابستان' ;
                season +=  {{$year}}  ;
                season += '</span>';
             @elseif ($month >= 7 && $month <= 9)
                season = '<span style="color: orangered">';
                season += '🍂 پاییز' ;
                season +=  {{$year}}  ;
                season += '</span>';

             @else
                season = '<span style="color: blue">';
                season += '❄️ ️زمستان' ;
                season +=  {{$year}}  ;
                season += '</span>';



            @endif

            document.getElementById('season').innerHTML  = season;
        }

        setInterval(updateClock, 1000);
        updateClock();
        updateSeason();
    </script>
    @endpush

</section>