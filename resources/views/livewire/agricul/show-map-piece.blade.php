<div>


    <x-select-box model="hid" class="">
        <x-slot name="options">
            <option value="">ایستگاهی انتخاب نشده</option>
            @foreach($holes as $holeItem)
                <option value="{{ $holeItem->id }}">
                    {{ $holeItem->id }} - چاه {{ $holeItem->Name }}
                </option>
            @endforeach
        </x-slot>
    </x-select-box>


    {{--
        <div class="mx-auto w-1/3">
        <x-tailwind-tab.tab class="mt-4">

            <x-tailwind-tab.bar>
                <x-tailwind-tab.button index="1">باغبانی</x-tailwind-tab.button>
                <x-tailwind-tab.button index="2">آبیاری</x-tailwind-tab.button>
                <x-tailwind-tab.button index="3">هواشناسی</x-tailwind-tab.button>
                <x-tailwind-tab.button index="4">پمپ</x-tailwind-tab.button>
            </x-tailwind-tab.bar>

            <x-tailwind-tab.contents>

                <x-tailwind-tab.content index="1">
                    <div class="w-full text-green-700 bg-green-100 shadow rounded-md h-full">
                        <p class="text-center py-3">نام:باغ سعادتی</p>
                        <p class="text-center py-3">نام کشاورز باغ:آقای معین ملامحمدی</p>
                        <p class="text-center py-3">نام ایستگاه:ایستگاه غفاری</p>
                        <p class="text-center py-3">تعداد درختان قدیمی:45</p>
                        <p class="text-center py-3">وضعیت:فعال</p>
                        <p class="text-center py-3">مساحت:20هکتار</p>
                    </div>
                </x-tailwind-tab.content>

                <x-tailwind-tab.content index="2">
                    <div class="w-full text-blue-700 bg-blue-100 shadow rounded-md h-full">
                        <p class="text-center py-3">نام:باغ سعادتی</p>
                        <p class="text-center py-3">نام کشاورز باغ:آقای معین ملامحمدی</p>
                        <p class="text-center py-3">نام ایستگاه:ایستگاه غفاری</p>
                        <p class="text-center py-3">تعداد درختان قدیمی:45</p>
                        <p class="text-center py-3">وضعیت:فعال</p>
                        <p class="text-center py-3">مساحت:20هکتار</p>
                    </div>
                </x-tailwind-tab.content>

                <x-tailwind-tab.content index="3">
                    <div class="w-full text-yellow-700 bg-yellow-100 shadow rounded-md h-full">
                        <p class="text-center py-3">نام:باغ سعادتی</p>
                        <p class="text-center py-3">نام کشاورز باغ:آقای معین ملامحمدی</p>
                        <p class="text-center py-3">نام ایستگاه:ایستگاه غفاری</p>
                        <p class="text-center py-3">تعداد درختان قدیمی:45</p>
                        <p class="text-center py-3">وضعیت:فعال</p>
                        <p class="text-center py-3">مساحت:20هکتار</p>
                    </div>
                </x-tailwind-tab.content>

                <x-tailwind-tab.content index="4">
                    <div class="w-full text-gray-700 bg-gray-100 shadow rounded-md h-full">
                        <p class="text-center py-3">تعداد دفعات خاموشی موتور:20بار</p>
                        <hr>
                        <p class="text-center py-3">تعداد دفعات قطعی برق:20بار</p>
                        <hr>
                        <p class="text-center py-3">وضعیت پمپ:روشن</p>
                        <hr>
                        <p class="text-center py-3">وضعیت برق:روشن</p>
                        <hr>
                        <p class="text-center py-3">تعداد تماس های شما:10</p>
                        <hr>
                        <p class="text-center py-3">تعداد درخواست های شما:30</p>
                        <hr>
                        <p class="text-center py-3">ولتاژبرق:30</p>
                        <hr>
                        <p class="text-center py-3">آمپربرق:30</p>
                    </div>
                </x-tailwind-tab.content>

            </x-tailwind-tab.contents>
        </x-tailwind-tab.tab>
        </div>



        <br>
    --}}
    @if(isset($hid))
        <div class="mt-2 p-2 text-center text-bold bg-blue-200 rounded text-blue-500">
            فیلتر شده بر اساس چاه : {{ \App\Models\Hole::query()->findOrFail($hid)['Name'] }}
        </div>
    @else
        <div class="mt-4 p-2 text-center text-bold bg-pink-200 rounded text-pink-500">
            لطفایک چاه را انتخاب کنید.
        </div>
    @endif

    <x-tailwind-tab.tab class="mt-2">
        <div class="mt-2 bg-white shadow rounded-t-md overflow-hidden">
            <nav class="flex mx-2 flex-no-wrap overflow-y-auto">

                <button
                        wire:click="Garden"
                        class="@if($garden)text-green-500 border-b-2 font-medium border-green-500 bg-green-50 @endif flex-shrink-0 text-gray-600 pt-2 pb-4 mt-2 rounded-t-md px-4 block hover:text-green-500 focus:outline-none">
                    باغبانی
                </button>

                <button
                        wire:click="Water"
                        class="@if(isset($water))text-blue-500 border-b-2 font-medium border-blue-500 bg-blue-50 @endif flex-shrink-0 text-gray-600 pt-2 pb-4 mt-2 rounded-t-md px-4 block hover:text-blue-500 focus:outline-none">
                    آبیاری
                </button>

                <button
                        wire:click="Air"
                        class=" @if(isset($air))text-yellow-500 border-b-2 font-medium border-yellow-500 bg-yellow-50 @endif flex-shrink-0 text-gray-600 pt-2 pb-4 mt-2 rounded-t-md px-4 block hover:text-yellow-500 focus:outline-none ">
                    هواشناسی
                </button>

                @if($hole && $hole->Is_soilmoisture())
                    <button
                            wire:click="SoilMoisture"
                            class="text-gray-600 border-b-2 border-gray-400 bg-gray-100 flex-shrink-0 pt-2 pb-4 mt-2 rounded-t-md px-4 block
               hover:text-red-500 hover:border-red-500 hover:shadow-md focus:outline-none transition-colors duration-200">
                        رطوبت خاک
                    </button>
                @endif


                <button
                        wire:click="Pump"
                        class=" @if(isset($pump))text-gray-500 border-b-2 font-medium border-gray-500 bg-gray-50 @endif flex-shrink-0 text-gray-600 pt-2 pb-4 mt-2 rounded-t-md px-4 block hover:text-gray-500 focus:outline-none">
                    پمپ
                </button>

                <button
                        wire:click="Radar"
                        class=" @if(isset($radar))text-pink-500 border-b-2 font-medium border-pink-500 bg-pink-50 @endif flex-shrink-0 text-gray-600 pt-2 pb-4 mt-2 rounded-t-md px-4 block hover:text-gray-500 focus:outline-none">
                    نقشه رادار
                </button>

            </nav>
        </div>

        {{--
                <x-tailwind-tab.contents>

                    <x-tailwind-tab.content index="1">
                        <div class="text-center" id="mapid"></div>
                    </x-tailwind-tab.content>

                    <x-tailwind-tab.content index="2">
                        <div class="text-center" id="mapid"></div>
                    </x-tailwind-tab.content>

                    <x-tailwind-tab.content index="3">
                        <div class="text-center" id="mapid"></div>
                    </x-tailwind-tab.content>

                    <x-tailwind-tab.content index="4">
                        <div class="text-center" id="mapid"></div>
                    </x-tailwind-tab.content>

                </x-tailwind-tab.contents>
        --}}

    </x-tailwind-tab.tab>

    @if(isset($radar))
        <div class="text-center rounded-b-md">
            <div class="p-6">
                @if($hole->gif_url)
                    <div class="flex justify-center">
                        <img class="w-2/4" src="{{$hole->gif_url}}">
                    </div>
                    <p class="text-center pt-3">
                        {{$hole->gif_text}}
                    </p>
                @endif
            </div>
        </div>
    @else
        <div id="map{{ $hole->id }}" style="height:600px">
            <!-- Legends -->
            <div class="absolute" style="z-index: 999; right: 10px; bottom: 10px; font-family: Vazir">
                <div class="bg-white rounded-lg p-3">
                    <div class="flex justify-center mb-2 items-center">
                        <div class="text-center font-bold">رنگ داخل باغ</div>
                    </div>
                    <div class="flex justify-start items-center">
                        <div style="width: 20px; height: 30px; background: rgba(0,0,140,0.1)"></div>
                        <div class="mr-2 font-bold">نیاز آبی بسیار کم</div>
                    </div>
                    <div class="flex justify-start items-center">
                        <div style="width: 20px; height: 30px; background: rgba(0,0,140,0.3)"></div>
                        <div class="mr-2 font-bold">نیاز آبی کم</div>
                    </div>
                    <div class="flex justify-start items-center">
                        <div style="width: 20px; height: 30px; background: rgba(0,0,140,0.5)"></div>
                        <div class="mr-2 font-bold">نیاز آبی متوسط</div>
                    </div>
                    <div class="flex justify-start items-center">
                        <div style="width: 20px; height: 30px; background: rgba(0,0,140,0.7)"></div>
                        <div class="mr-2 font-bold">نیاز آبی زیاد</div>
                    </div>
                    <div class="flex justify-start items-center">
                        <div style="width: 20px; height: 30px; background: rgba(0,0,140,0.9)"></div>
                        <div class="mr-2 font-bold">نیاز آبی بسیار شدید</div>
                    </div>
                </div>
            </div>

            <div class="absolute" style="z-index: 999; left: 10px; bottom: 10px; font-family: Vazir">
                <div class="bg-white rounded-lg p-3">
                    <div class="flex justify-center mb-2 items-center">
                        <div class="text-center font-bold">رنگ دور باغ</div>
                    </div>
                    <div class="flex justify-start items-center">
                        <div style="width: 20px; height: 30px; background: #D21312"></div>
                        <div class="mr-2 font-bold">هشدار سرمازدگی بیشتراز45 درصد</div>
                    </div>
                    <div class="flex justify-start items-center">
                        <div style="width: 20px; height: 30px; background: #f58888"></div>
                        <div class="mr-2 font-bold">هشدار سرمازدگی بین 5 تا 45 درصد</div>
                    </div>
                    <div class="flex justify-start items-center">
                        <div style="width: 20px; height: 30px; background: #FF5F9E"></div>
                        <div class="mr-2 font-bold">هشدار آفتاب سوختگی</div>
                    </div>
                    <div class="flex justify-start items-center">
                        <div style="width: 20px; height: 30px; background: #F94C10"></div>
                        <div class="mr-2 font-bold">هشدار گرمازدگی</div>
                    </div>
                    <div class="flex justify-start items-center">
                        <div style="width: 20px; height: 30px; background: #F8DE22"></div>
                        <div class="mr-2 font-bold">نوسانات جوی</div>
                    </div>
                    <div class="flex justify-start items-center">
                        <div style="width: 20px; height: 30px; background: #27a624"></div>
                        <div class="mr-2 font-bold">شرایط مساعد</div>
                    </div>
                </div>
            </div>
        </div>

    @endif

    @push('head')
        <style>
            #info-pane {
                position: absolute;
                top: 20px;
                color: black;
                right: 30px;
                z-index: 999 !important;
                padding: 1em;
                background: white;
            }

            #mapid {
                height: 600px;
                z-index: 1 !important;
            }
        </style>
        <style>

            .container {
                width: 100%;
            }

            .leaflet-popup-content {
                width: 280px !important;
            }

            @media screen and (max-width: 1500px) {
                .leaflet-popup-content {
                    width: 200px !important;
                }
            }

            @media screen and (max-width: 1000px) {
                .leaflet-popup-content {
                    width: 150px !important;
                }
            }

            @media screen and (max-width: 500px) {
                .leaflet-popup-content {
                    width: 150px !important;
                }
            }


            .leaflet-popup-tip,
            .leaflet-popup-content-wrapper {
                color: #ffffff !important;
                width: auto !important;
            }

            .primary-color-dark {
                background: #0d47a1 !important
            }

            .success-color {
                background: #00c851 !important
            }

            h6 {
                font-size: 1rem;
                font-weight: 500;
            }

            h5 {
                font-size: 1.25rem;
                font-weight: 500;
            }

            th {
                font-size: 0.9rem;
                font-weight: 400;
            }

            .info-color {
                background: #33b5e5 !important
            }

            .warning-color {
                background: #ffbb33 !important
            }

            .pb-3 {
                padding-bottom: 1rem !important
            }

            .pt-4 {
                padding-top: 1.5rem !important;
            }

            .py-4 {
                padding-bottom: 1.5rem !important;
                padding-top: 1.5rem !important;
            }

            .h4 {
                font-size: 1.5rem;
            }

            .mx-0 {
                margin-right: 0 !important;
                margin-left: 0 !important;
            }

            .px-0 {
                padding-right: 0 !important;
                padding-left: 0 !important;
            }
        </style>

        @include('components.map.style')

        <link rel="stylesheet" href="{{ asset('leafet_plugins/leaflet.css') }}"/>
        <script src="{{ asset('leafet_plugins/leafet.js') }}"></script>

        <script src='https://api.mapbox.com/mapbox.js/plugins/leaflet-fullscreen/v1.0.1/Leaflet.fullscreen.min.js'></script>
        <link href='https://api.mapbox.com/mapbox.js/plugins/leaflet-fullscreen/v1.0.1/leaflet.fullscreen.css'
              rel='stylesheet'/>

        <link rel="stylesheet" href="https://unpkg.com/leaflet-search@2.3.7/dist/leaflet-search.src.css"/>
        <script src="https://unpkg.com/leaflet-search@2.3.7/dist/leaflet-search.src.js"></script>

    @endpush


    {{--    <script>--}}

    {{--        var map = L.map('mapid', {--}}
    {{--            fullscreenControl: true,--}}
    {{--            maxZoom: 18--}}
    {{--        }).setView([30, 30], 10);--}}

    {{--        L.tileLayer('https://api.tiles.mapbox.com/v4/{id}/{z}/{x}/{y}.png?access_token={accessToken}', {--}}
    {{--            attribution: '<span>Kavoshgaran</span>',--}}
    {{--            maxZoom: 18,--}}
    {{--            // id: 'mapbox/streets-v11',--}}
    {{--            id: 'mapbox.satellite',--}}
    {{--            accessToken: 'pk.eyJ1IjoiYW1pcmlsaWRhbjc4IiwiYSI6ImNqdDBpZDJpOTBoNzczem14dHJteWkxeTEifQ.c6s_pTTmyL6HSnCj-_jNgA'--}}
    {{--        }).addTo(map);--}}


    {{--        const iconTree = L.icon({--}}
    {{--            iconUrl: '{{asset('img/tree.png')}}',--}}
    {{--            iconSize: [25, 25],--}}
    {{--            iconAnchor: [22, 22],--}}
    {{--            popupAnchor: [-5, -20]--}}
    {{--        });--}}


    {{--        @foreach($pieces as $key => $piece)--}}
    {{--        // create a red polygon from an array of LatLng points--}}


    {{--        try {--}}

    {{--            var latlngs = [@if(isset($piece->field))@foreach( $piece->field->getGeometries()[0]->getGeometries() as $point) [{{ $point->latitude }}, {{ $point->longitude }}], @endforeach @endif];--}}

    {{--            @php($niaz=Kavoshgaran\Services\WaterNeedRepository::niaz($piece,now()->toDateString()))--}}

    {{--            @if( $niaz < 30 )--}}

    {{--            var polygon = L.polygon(latlngs, {color: 'green', weight: 8,}).addTo(map);--}}

    {{--            @elseif( $niaz < 60 )--}}

    {{--            var polygon = L.polygon(latlngs, {color: 'yellow', weight: 8,}).addTo(map);--}}

    {{--            @else--}}

    {{--            var polygon = L.polygon(latlngs, {color: 'red', weight: 8,}).addTo(map);--}}

    {{--            @endif--}}



    {{--            --}}{{----}}
    {{--                                polygon.bindPopup("@include('components.map.bolton-tailwind',[])");--}}
    {{--            --}}

    {{--            --}}{{----}}
    {{--                                const bolton = `--}}
    {{--                <x-tailwind-tab.tab class="mt-4">--}}

    {{--                    <x-tailwind-tab.bar>--}}
    {{--                        <x-tailwind-tab.button index="1">باغبانی</x-tailwind-tab.button>--}}
    {{--                        <x-tailwind-tab.button index="2">آبیاری</x-tailwind-tab.button>--}}
    {{--                        <x-tailwind-tab.button index="3">هواشناسی</x-tailwind-tab.button>--}}
    {{--                        <x-tailwind-tab.button index="4">پمپ</x-tailwind-tab.button>--}}
    {{--                    </x-tailwind-tab.bar>--}}

    {{--                    <x-tailwind-tab.contents>--}}

    {{--                        <x-tailwind-tab.content index="1">--}}
    {{--                            <div class="w-full text-green-700 bg-green-100 shadow rounded-md h-full">--}}
    {{--                                <p class="text-center py-3">نام:باغ سعادتی</p>--}}
    {{--                                <p class="text-center py-3">نام کشاورز باغ:آقای معین ملامحمدی</p>--}}
    {{--                            </div>--}}
    {{--                        </x-tailwind-tab.content>--}}

    {{--                        <x-tailwind-tab.content index="2">--}}
    {{--                            <div class="w-full text-blue-700 bg-blue-100 shadow rounded-md h-full">--}}
    {{--                                <p class="text-center py-3">نام:باغ سعادتی</p>--}}
    {{--                                <p class="text-center py-3">نام کشاورز باغ:آقای معین ملامحمدی</p>--}}
    {{--                            </div>--}}
    {{--                        </x-tailwind-tab.content>--}}

    {{--                        <x-tailwind-tab.content index="3">--}}
    {{--                            <div class="w-full text-yellow-700 bg-yellow-100 shadow rounded-md h-full">--}}
    {{--                                <p class="text-center py-3">نام:باغ سعادتی</p>--}}
    {{--                                <p class="text-center py-3">نام کشاورز باغ:آقای معین ملامحمدی</p>--}}
    {{--                            </div>--}}
    {{--                        </x-tailwind-tab.content>--}}

    {{--                        <x-tailwind-tab.content index="4">--}}
    {{--                            <div class="w-full text-gray-700 bg-gray-100 shadow rounded-md h-full">--}}
    {{--                                <p class="text-center ">تعداد دفعات خاموشی موتور:20بار</p>--}}
    {{--                                <hr>--}}
    {{--                                <p class="text-center ">تعداد دفعات قطعی برق:20بار</p>--}}
    {{--                                <hr>--}}
    {{--                                <p class="text-center ">وضعیت پمپ:روشن</p>--}}
    {{--                                <hr>--}}
    {{--                                <p class="text-center ">وضعیت برق:روشن</p>--}}
    {{--                                <hr>--}}
    {{--                                <p class="text-center ">تعداد تماس های شما:10</p>--}}
    {{--                                <hr>--}}
    {{--                                <p class="text-center ">تعداد درخواست های شما:30</p>--}}
    {{--                                <hr>--}}
    {{--                                <p class="text-center ">ولتاژبرق:30</p>--}}
    {{--                                <hr>--}}
    {{--                                <p class="text-center ">آمپربرق:30</p>--}}
    {{--                            </div>--}}
    {{--                        </x-tailwind-tab.content>--}}

    {{--                    </x-tailwind-tab.contents>--}}
    {{--                </x-tailwind-tab.tab>--}}

    {{--            `;--}}
    {{--            --}}




    {{--            @if(isset($air))--}}
    {{--            var bolton = `--}}
    {{--                    <?php--}}
    {{--                                                  $daily=$piece->hole->ForecastDaily_weatherApi(now()->toDateTimeImmutable());--}}
    {{--                                                  $today=isset($daily[0])?$daily[0]:null;--}}
    {{--                                                  ?>--}}
    {{--            <div style="font-family: 'Vazir';" class="text-yellow-500 bg-yellow-100 text-center text-sm border border-yellow-500 rounded-md">--}}

    {{--                <div class="flex items-center bg-yellow-200  border-b border-yellow-500 ">--}}
    {{--                    <div class="p-1 ">--}}
    {{--                                                        <x-forecast-icon-weatherapi--}}
    {{--                                            :icon="isset($today['icon'])?$current['icon']:'--'"--}}
    {{--                                            class="w-24 md:w-16 h-24 md:h-16 ml-2"--}}
    {{--                                    />--}}

    {{--<x-icons.weather icon="{{$obj->current->icon}}" class="h-10 w-10 text-white" />--}}
    {{--            </div>--}}
    {{--            <div class="mx-2">--}}
    {{--              <div class="text-sm m-0">--}}
    {{--                                امروز:--}}
    {{--                 <p class="inline-block" style="direction: ltr;margin: 0px;">--}}
    {{--                    {{ verta()->format('Y/m/d') }}--}}
    {{--            </p>--}}
    {{--          </div>--}}
    {{--           --}}{{--<div class="text-sm m-0">--}}
    {{--            --}}{{--                 هفته:--}}
    {{--            --}}{{--         {{ farmersWeek() }}--}}
    {{--            --}}{{-- </div>--}}
    {{--            </div>--}}

    {{--        </div>--}}

    {{--      <p class="text-center font-bold text-lg">--}}
    {{--              دمای فعلی:--}}
    {{--              <x-icons.weather icon="celsius" class="w-3 h-3 inline" />--}}
    {{--{{ round($piece->hole->LastTemp,1) }}--}}
    {{--            </p>--}}

    {{--              <div class="py-1 px-2 m-1 rounded  text-gray-500">--}}
    {{--                          <div class="w-full text-xs text-center">--}}
    {{--                          <span class="text-green-600   font-bold text-lg" >--}}
    {{--{{isset($today['min_temp'])? round($today['min_temp'],1):'--' }}--}}
    {{--            <svg class="w-4 h-4 ml-1 inline" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" focusable="false" width="1em" height="1em" style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);" preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24"><g fill="none"><path d="M12 20V4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M5 13l7 7l7-7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></g><rect x="0" y="0" width="24" height="24" fill="rgba(0, 0, 0, 0)" /></svg>--}}
    {{--            </span>--}}

    {{--            <span class=" text-red-600  font-bold text-lg" >--}}
    {{--{{isset($today['max_temp'])? round($today['max_temp'],1):'--' }}--}}
    {{--            <svg class="w-4 h-4 ml-1 inline" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" focusable="false" width="1em" height="1em" style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);" preserveAspectRatio="xMidYMid meet" viewBox="0 0 512 512"><path fill="currentColor" d="M390.624 150.625L256 16L121.376 150.625l22.628 22.627l95.997-95.998v417.982h32V77.257l95.995 95.995l22.628-22.627z"/><rect x="0" y="0" width="512" height="512" fill="rgba(0, 0, 0, 0)" /></svg>--}}
    {{--            </span>--}}
    {{--</div>--}}
    {{--<p class="text-center font-bold text-lg text-blue-500">رطوبت هوا:--}}

    {{--{{ $piece->hole->LastRotobat }}--}}

    {{--            </p>--}}
    {{--           <p class="text-center font-bold text-lg text-yellow-600">سرعت باد:--}}

    {{--{{ $piece->hole->LastWindSpeed }}Km/h--}}

    {{--                        </p>--}}
    {{--                        <p class="text-center font-bold text-lg text-yellow-600">مجموع دمای بالای 37 درجه:--}}
    {{--                               {{ \App\Repository\TempRepository::minutesToTimeString( \App\Repository\TempRepository::sumHighTempEmsalInMinutes($piece->hole->id)) }}--}}
    {{--            ساعت--}}
    {{--            </p>--}}

    {{--            <p class="text-center text-yellow-600 font-bold text-lg">مجموع دمای زیر صفر درجه:--}}
    {{--{{ \App\Repository\TempRepository::minutesToTimeString( \App\Repository\TempRepository::getSumTempZirSefrInMinutes($piece->hole->id, mehrEmsalDateTime(), farvardinSaleBaadlDateTime())) }}--}}
    {{--            ساعت--}}
    {{--        </p>--}}
    {{--       <p class="text-center text-yellow-600 font-bold text-lg">مجموع دمای بین 0 تا 7 درجه:--}}
    {{--{{ \App\Repository\TempRepository::minutesToTimeString( \App\Repository\TempRepository::getSumTempSefrTaHaftInMinutes($piece->hole->id, mehrEmsalDateTime(), farvardinSaleBaadlDateTime())) }}--}}
    {{--            ساعت--}}
    {{--    </p>--}}

    {{--</div>--}}
    {{--<div class="flex items-center bg-yellow-200 px-3  py-3  border-t border-yellow-500 ">--}}
    {{--      <h6 class="text-sm ">--}}
    {{--            سال زارعی:--}}
    {{--{{ verta()->year }} - {{ verta()->subYear()->year }}--}}
    {{--            </h6>--}}

    {{--      </div>--}}


    {{--`;--}}
    {{--            @elseif(isset($pump))--}}
    {{--            var bolton = `--}}
    {{--                    <div style="font-family: 'Vazir';" class="text-gray-500 bg-gray-100 text-center text-sm border border-gray-500 rounded-md">--}}

    {{--                          <div class="flex items-center bg-gray-200 px-3 py-3  border-b border-gray-500 ">--}}
    {{--                            <div class="p-1 rounded-full bg-gray-500  ">--}}
    {{--                               <x-icons.pump  class="h-10 w-10 text-white" />--}}
    {{--                            </div>--}}
    {{--                            <div class="mx-5">--}}
    {{--                              <div class="text-sm m-0 font-bold">--}}
    {{--                                                امروز:--}}
    {{--                                 <p class="inline-block font-bold" style="direction: ltr;margin: 0px;">--}}
    {{--                                   {{ verta()->format('Y/m/d') }}--}}
    {{--            </p>--}}
    {{--          </div>--}}
    {{--           <div class="text-sm m-0">--}}
    {{--            --}}{{--                            هفته:--}}
    {{--            --}}{{--{{ farmersWeek() }}--}}
    {{--            --}}{{--            </div>--}}
    {{--            </div>--}}

    {{--          </div>--}}


    {{--        <p class="text-center font-bold">وضعیت پمپ:@if($piece->hole->PumpStatus)<span class="text-green-500">روشن</span>@else<span class="text-red-500">خاموش</span>@endif</p>--}}
    {{--                        <p class="text-center font-bold">وضعیت برق:@if($piece->hole->AcStatus)<span class="text-green-500">روشن</span>@else<span class="text-red-500">خاموش</span>@endif</p>--}}

    {{--                        <p class="text-center font-bold ">تعداد دفعات خاموشی پمپ:--}}
    {{--                            {{$this->count_pump_off($piece->hole)}}--}}
    {{--            بار در این ماه--}}
    {{--         </p>--}}
    {{--        <p class="text-center font-bold">تعداد دفعات قطع برق :--}}
    {{--{{$this->count_ac_off($piece->hole)}}--}}
    {{--            بار در این ماه--}}
    {{--   </p>--}}

    {{--    <div class="flex items-center bg-gray-200 px-3  py-3  border-t border-gray-500 ">--}}
    {{--         <h6 class="text-sm ">--}}
    {{--               سال زارعی:--}}
    {{--{{ verta()->year }} - {{ verta()->subYear()->year }}--}}
    {{--            </h6>--}}

    {{--       </div>--}}
    {{--</div>--}}

    {{--`;--}}
    {{--            @elseif(isset($garden))--}}
    {{--            var bolton = `--}}
    {{--                    <div style="font-family: 'Vazir';"  class="text-green-500 bg-green-100 text-center border border-green-500 rounded-md">--}}
    {{--                        <div class="flex items-center bg-green-200 px-3 py-3  border-b border-green-500 ">--}}
    {{--                            <div class="p-1 rounded-full bg-green-500  ">--}}
    {{--                            <svg class="h-10 w-10 text-green-100" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" focusable="false" width="1em" height="1em" style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);" preserveAspectRatio="xMidYMid meet" viewBox="0 0 64 64"><path d="M49.669 15.595C49.212 8.019 42.468 2 34.193 2c-4.92 0-9.297 2.132-12.141 5.448a16.05 16.05 0 0 0-4.229-.571c-8.275 0-14.983 6.229-14.983 13.91c0 2.759.876 5.324 2.368 7.487C3.204 30.736 2 33.792 2 37.116c0 8.115 7.085 14.692 15.824 14.692c3.797 0 7.26-1.264 9.984-3.336c.066.435.127.88.194 1.312c.65 4.244 1.219 8.321.926 12.216l7-.075c-.285-4.349-1.395-8.418-2.517-12.267a13.697 13.697 0 0 0 6.097 1.429c7.087 0 12.84-5.255 13.015-11.796C57.99 37.854 62 33.196 62 27.661c0-6.464-5.462-11.727-12.331-12.066M51.76 36.39l-2.176.572l-.061 2.249c-.131 4.895-4.624 8.876-10.016 8.876c-2.843 0-5.528-1.105-7.438-3.029c-.773-2.71-1.469-5.396-1.912-8.114c1.6-.077 3.158-.272 4.721-.56c2.177-.409 4.314-1.022 6.337-1.896c2.02-.87 3.923-2.008 5.558-3.433a17.04 17.04 0 0 0 3.955-5.006a16.903 16.903 0 0 1-4.275 4.635c-1.695 1.264-3.611 2.217-5.61 2.906c-2.001.691-4.089 1.125-6.194 1.36a33.533 33.533 0 0 1-4.757.195c-.444-3.677-.36-7.413.438-11.088c.882-4.106 2.603-8.089 4.862-11.786c-2.738 3.379-5.041 7.168-6.548 11.331c-.875 2.399-1.447 4.914-1.767 7.467a29.608 29.608 0 0 1-2.152-1.318a24.867 24.867 0 0 1-3.592-2.924c-2.188-2.157-3.928-4.866-4.451-7.952c.184 3.122 1.66 6.118 3.699 8.591a25.828 25.828 0 0 0 3.421 3.428c.92.765 1.86 1.475 2.88 2.133a40.114 40.114 0 0 0-.104 3.684c.029 2.048.199 4.079.433 6.089a24.117 24.117 0 0 1-2.218-.254a21.16 21.16 0 0 1-4.48-1.229c-2.885-1.14-5.489-3.067-7.29-5.643c1.509 2.74 3.961 5.016 6.858 6.515a22.319 22.319 0 0 0 4.583 1.773c.914.239 1.828.433 2.764.573c.02.144.043.283.063.427c-2.436 2.443-5.866 3.847-9.465 3.847C10.753 48.809 5 43.563 5 37.116c0-2.509.876-4.911 2.535-6.947l1.421-1.745l-1.278-1.853c-1.202-1.743-1.837-3.743-1.837-5.784c0-6.016 5.376-10.91 11.983-10.91c1.15 0 2.307.157 3.439.465l1.832.5l1.235-1.441C26.728 6.604 30.323 5 34.193 5c6.634 0 12.116 4.733 12.481 10.775l.161 2.683l2.686.133c5.315.263 9.479 4.246 9.479 9.07c0 4.019-2.978 7.608-7.24 8.729" fill="currentColor"/><rect x="0" y="0" width="64" height="64" fill="rgba(0, 0, 0, 0)" /></svg>--}}
    {{--                            </div>--}}
    {{--                            <div class="mx-5">--}}
    {{--                                    <div class="text-sm m-0 font-bold">--}}
    {{--                                                امروز:--}}
    {{--                                         <p class="inline-block font-bold" style="direction: ltr;margin: 0px;">--}}
    {{--                                           {{ verta()->format('Y/m/d ') }}--}}
    {{--            </p>--}}
    {{--       </div>--}}
    {{--       <div class="text-sm m-0">--}}
    {{--            --}}{{--           هفته:--}}
    {{--            --}}{{--{{ farmersWeek() }}--}}
    {{--            --}}{{--            </div>--}}
    {{--            </div>--}}

    {{--         </div>--}}



    {{--        <!-- باکس 1: نام باغ -->--}}
    {{--        <div class="bg-white shadow-sm rounded-md p-2 m-0">--}}
    {{--            <p class="text-center text-xl  font-bold"style="font-size:12px" >نام باغ: {{ $piece->Name }}</p>--}}
    {{--</div>--}}
    {{--<div class="bg-green-200 shadow-sm rounded-md border-green-500 p-2 m-0">--}}
    {{--    <p class="text-center text-lg font-bold" style="font-size:15px">مرحله رشد: {{ $piece->level['title'] ?? 'مرحله یافت نشد!' }}</p>--}}
    {{--    <p class="text-center text-lg font-bold"style="font-size:15px">آفت رایج: {{ $piece->hole->Afat_Rayej_hole }}</p>--}}
    {{--    --}}{{--<p class="text-center text-lg font-bold">بیشترین درصد آفت: {{ $this->Drop($piece->hole) }}</p>--}}


    {{--            </div>--}}

    {{--        <!-- باکس 2: جنس خاک، نوع محصول، سن باغ، مساحت -->--}}
    {{--        <div class="bg-white shadow-sm rounded-md p-2 m-0">--}}
    {{--            <p class="text-center text-sm">جنس خاک: {{ $piece->soil_name }}</p>--}}
    {{--    <p class="text-center text-sm">نوع محصول: {{ $piece->product->full_name ?? 'محصول ثبت نشده است!' }}</p>--}}
    {{--    <p class="text-center text-sm">سن باغ: {{ $piece->tree_old }} سال</p>--}}
    {{--    <p class="text-center text-sm">مساحت باغ: {{ $piece->area }} مترمربع</p>--}}

    {{--<div class="flex items-center justify-center bg-green-200 mt-2 py-1 px-2 border-t border-green-500 rounded">--}}
    {{--        <h6 class="text-sm">--}}
    {{--            سال زراعی: {{ verta()->year }} - {{ verta()->subYear()->year }}--}}
    {{--            </h6>--}}
    {{--        </div>--}}
    {{--        </div>--}}

    {{--`;--}}



    {{--            @elseif(isset($water))--}}
    {{--            var bolton = `--}}

    {{--                    <div style="font-family: 'Vazir';" class="text-blue-500 bg-blue-100 text-center text-sm border border-blue-500 rounded-md">--}}

    {{--                        <div class="flex items-center bg-blue-200 p-3  border-b border-blue-500 ">--}}
    {{--                            <div class="p-1 rounded-full bg-blue-500  ">--}}
    {{--                               <x-icons.water  class="h-10 w-10 text-white" />--}}
    {{--                            </div>--}}
    {{--                            <div class="mx-5">--}}
    {{--                                    <div class="text-sm m-0  font-bold">--}}
    {{--                                                امروز:--}}
    {{--                                         <p class="inline-block text-sm font-bold" style="direction: ltr;margin: 0px;">--}}
    {{--                                           {{ verta()->format('Y/m/d ') }}--}}
    {{--            </p>--}}
    {{--       </div>--}}
    {{--           <div class="text-sm m-0">--}}
    {{--            --}}{{--               هفته:--}}
    {{--            --}}{{--{{ farmersWeek() }}--}}
    {{--            --}}{{--            </div>--}}
    {{--            </div>--}}

    {{--     </div>--}}


    {{--    <div class="text-center p-2 text-xs font-bold">تاریخ آبیاری قبلی:--}}
    {{--     <p class="inline-block " style="direction: ltr;margin:0px;">--}}
    {{--{{verta($piece->owner->DateAbGhabli)->formatDatetime()}}--}}
    {{--            </p>--}}
    {{--        </div>--}}

    {{--       <div class="text-center p-2 text-xs font-bold">تاریخ آبیاری بعدی :--}}
    {{--           <p class="inline-block" style="direction: ltr;margin:0px;">--}}
    {{--{{verta($piece->owner->DateAbBadi)->formatDatetime()}}--}}
    {{--            </p>--}}
    {{--        </div>--}}

    {{--        <div class="text-center p-2 text-xs font-bold">حجم آبیاری :--}}
    {{--{{$this->SumAb($piece->id)}}--}}
    {{--            لیتر--}}
    {{--    </div>--}}

    {{--    <div class="text-center p-2 text-xs font-bold">حجم آب تبخیر شده :--}}

    {{--{{$this->tabkhir($piece->id,$piece->hole_id,$piece->product)}}--}}
    {{--            لیتر--}}
    {{--    </div>--}}

    {{--    <div class="text-center p-2 text-xs font-bold">نیازآبیاری :--}}
    {{--{{\Kavoshgaran\Services\WaterNeedRepository::niazText($piece, date('Y-m-d'))}}--}}
    {{--            </div>--}}


    {{--            <div class="flex items-center bg-blue-200 px-3  py-3  border-t border-blue-500 ">--}}
    {{--                 <h6 class="text-sm ">--}}
    {{--                               سال زارعی:--}}
    {{--{{ verta()->year }} - {{ verta()->subYear()->year }}--}}
    {{--            </h6>--}}
    {{--       </div>--}}

    {{--</div>--}}

    {{--`;--}}
    {{--            @else--}}
    {{--            var bolton = `--}}
    {{--                    <p class="pr-2 py-5 text-red-500 bg-red-100">{{$piece->Name}}</p>--}}
    {{--`;--}}
    {{--            @endif--}}

    {{--            polygon.bindPopup(bolton);--}}

    {{--            polygon.setStyle({fillColor: 'transparent'});--}}

    {{--            map.fitBounds(polygon.getBounds());--}}

    {{--        } catch (e) {--}}
    {{--            console.log(" اطلاعات gps قطعه {{ $piece->Name }} نادرست است");--}}
    {{--        }--}}
    {{--        @endforeach--}}

    {{--    </script>--}}


    <script>

        document.addEventListener("DOMContentLoaded", function () {


            var map = L.map('map{{ $hole->id }}', {
                fullscreenControl: true,
                maxZoom: 50,

            }).setView([30, 30], 10);


            L.tileLayer('https://api.tiles.mapbox.com/v4/{id}/{z}/{x}/{y}.png?access_token={accessToken}', {
                attribution: '<span>Kavoshgaran</span>',
                maxZoom: 30,

                // id: 'mapbox/streets-v11',
                id: 'mapbox.satellite',
                accessToken: 'pk.eyJ1IjoiYW1pcmlsaWRhbjc4IiwiYSI6ImNqdDBpZDJpOTBoNzczem14dHJteWkxeTEifQ.c6s_pTTmyL6HSnCj-_jNgA'
            }).addTo(map);


            const iconTree = L.icon({
                iconUrl: '{{asset('img/tree.png')}}',
                iconSize: [25, 25],
                iconAnchor: [22, 22],
                popupAnchor: [-5, -20]
            });




            @if($hole->device)

            @php( $hole? $agent=\App\Models\Agenthole::query()->where('hole_id',$hole->id)->first() : $agent=null)
            @php( $hole->device? $PumpStatus=$hole->device->PumpStatus : $PumpStatus=null)

            var circle = L.circle([{{ $hole->device->getLat() }}, {{ $hole->device->getLon() }}], {
                color: 'red',      // رنگ لبه دایره
                fillColor: 'none', // رنگ داخلی خالی
                fillOpacity: 0,    // شفافیت داخلی صفر (بدون رنگ)
                radius: 1500       // شعاع به متر
            }).addTo(map);

            var myIcon = L.icon({
                iconUrl: '{{ $hole->device->getIcon() }}',
                iconSize: [44, 44], // اندازه آیکون
                iconAnchor: [22, 22], // موقعیت لنگر آیکون
                popupAnchor: [-3, -76], // موقعیت پاپ آپ
                shadowSize: [68, 95], // اندازه سایه
                shadowAnchor: [22, 94] // موقعیت لنگر سایه
            });

            var marker = L.marker([{{ $hole->device->getLat() }}, {{ $hole->device->getLon() }}], {icon: myIcon});
            marker.bindPopup(
                '<div class="text-xs text-center text-gray-900 py-4 px-1" style="font-family: Vazir">'
                + 'سریال دستگاه :{{$hole->device->Serial??''}} '
                + '<br/>'
                + 'چاه : {{$hole->Name??''}}'
                + '<br/>'
                + 'متصدی : {{ $agent->agent->Name_Lname??' ثبت نشده ' }}'
                + '<br/>'
                + '<span class="font-bold"> وضعیت: {{ $hole->device->getIconstate()??' ثبت نشده ' }}</span>'
                + '<br/>'
                + 'پمپ : {{ $PumpStatus ? 'روشن' : 'خاموش' }} '
                + '<br/>'
                + 'باتری :  ٪{{ $hole->device->Battry_Charge ?? '--' }} '
                + '<br/>'
                + 'آنتن :  ٪{{ $hole->device->Last_Antena_Percent ?? '--' }} '
                + '<br/>'
                + '</div>')
                .openPopup();

            marker.addTo(map)
            @endif

            @foreach($hole->pieces as $key => $piece)

            @php($soils=\App\Models\DevicesSoilmoisture::query()->where('piece_id',$piece->id)->get())
            var latlngs = [@if(isset($piece->field))@foreach( $piece->field->getGeometries()[0]->getGeometries() as $point) [{{ $point->latitude }}, {{ $point->longitude }}], @endforeach @endif];

            @if(($soilmoisture&&isset($soils))||!$soilmoisture)

                try {
                @foreach($soils as $soil)



                @if(isset($soilmoisture)&&isset($soil->Lat)&&isset($soil->Lan))

                var latlngs_soil = [{{ $soil->Lat }}, {{ $soil->Lan }}];
                    <?php
                    // دریافت آخرین رطوبت ثبت شده
                    $Soilmoisture = $soil ? $soil->GetLastSoilmOisture() : null;
                    $val = $Soilmoisture ? (float)$Soilmoisture->value : 0;

                    if ($val < 20) {
                        $soilColor = '#ef4444'; // قرمز
                        $statusText = 'کمتر از %20';
                    } elseif ($val <= 50) {
                        $soilColor = '#eab308'; // زرد
                        $statusText = 'بین 20% تا 50%';
                    } else {
                        $soilColor = '#3b82f6'; // آبی
                        $statusText = 'بیشتر از %50';
                    }
                    ?>

                var myIcon{{$piece->id}} = L.divIcon({
                    className: '', // کلاس‌های پیش‌فرض را حذف می‌کند
                    html: `<div style="width: 200px !important; height: 200px !important; display: flex; align-items: center; justify-content: center; background: transparent;">
 <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 500 500" width="100%" height="100%">
                      <defs>
                        <!-- برای جلوگیری از تداخل ID ها در حلقه، شناسه فیلترها را با شناسه قطعه یونیک می‌کنیم -->
                        <filter id="softGlow{{$piece->id}}" x="-50%" y="-50%" width="200%" height="200%">
                          <feGaussianBlur stdDeviation="10" result="blur"/>
                          <feMerge><feMergeNode in="blur"/><feMergeNode in="SourceGraphic"/></feMerge>
                        </filter>
                      </defs>
                      <g transform="translate(250,120)">
                        <!-- هاله نور پایین (Glow) با رنگ متغیر -->
                        <ellipse cx="0" cy="210" rx="95" ry="28" fill="{{ $soilColor }}" opacity="0.4" filter="url(#softGlow{{$piece->id}})"/>

                        <g transform="translate(-55,0)">
                          <!-- بدنه سنسور -->
                          <rect x="0" y="0" width="110" height="140" rx="28" fill="#e5e7eb" />
                          <rect x="12" y="10" width="86" height="116" rx="20" fill="#20263e"/>

                          <!-- صفحه نمایش با رنگ متغیر -->
                          <rect x="18" y="18" width="74" height="46" rx="6" fill="{{ $soilColor }}"/>
                          <text x="55" y="51" font-family="Arial" font-size="28" font-weight="700" text-anchor="middle" fill="#ffffff">{{ round($val) }}%</text>

                          <!-- قطره آب با رنگ متغیر -->
                          <path d="M55 73 C47 86, 41 94, 41 103 C41 114, 49 122, 55 122 C61 122, 69 114, 69 103 C69 94, 63 86, 55 73 Z" fill="{{ $soilColor }}"/>

                          <!-- پایه‌های سنسور -->
                          <rect x="28" y="138" width="10" height="70" rx="4" fill="#9aa3b3"/>
                          <rect x="72" y="138" width="10" height="70" rx="4" fill="#9aa3b3"/>
                        </g>

                        <!-- خاک مرطوب پایین -->
                        <ellipse cx="0" cy="210" rx="95" ry="22" fill="#4e3728"/>

                        <!-- گیاه کنار سنسور -->
                        <g transform="translate(72,154)">
                          <path d="M0 36 C4 24, 10 14, 18 6" stroke="#22c55e" stroke-width="4" fill="none"/>
                          <path d="M18 6 C23 14, 25 24, 23 34" stroke="#22c55e" stroke-width="4" fill="none"/>
                          <path d="M9 15 C0 8, -9 5, -18 7 C-11 16, -1 20, 9 15 Z" fill="#4ade80"/>
                        </g>

                        <!-- متن وضعیت با رنگ متغیر -->
                        <text x="0" y="315" font-family="Tahoma" font-size="34" font-weight="700" text-anchor="middle" fill="#ffffff">{{ $statusText }}</text>
                      </g>
                    </svg>

                              </div>`,
                    iconSize: [80, 80],
                    iconAnchor: [22, 22],
                    popupAnchor: [0, 0]
                });

                var marker{{$piece->id}} = L.marker(latlngs_soil, {icon: myIcon{{$piece->id}}});
                @php($soil?$Soilmoisture=$soil->GetLastSoilmOisture():$Soilmoisture=null)
                marker{{$piece->id}}.bindPopup(
                    '<div class="text-xs text-center text-gray-900 py-4 px-1" style="font-family: Vazir">'
                    + 'نام رطوبت خاک :{{$soil->name??''}} '
                    + '<br/>'
                    + 'شماره سریال : {{ $soil->serial_number??' ثبت نشده ' }}'
                    + '<br/>'
                    + 'نام باغ : {{ $piece->Name??' ثبت نشده ' }}'
                    + '<br/>'
                    + '<hr/>'
                    + '<br/>'
                    + 'دما باغ : {{$Soilmoisture?$Soilmoisture->temp : 'ثبت نشده'}}'
                    + '<br/>'
                    + ' رطوبت خاک : {{$Soilmoisture?$Soilmoisture->value.'%' : 'ثبت نشده'}}'
                    + '<br/>'
                    + ' تاریخ بروزرسانی: {{$Soilmoisture?verta($Soilmoisture->updated_at)->format('H:i Y/m/d'):'--'}}'
                    + '<br/>'
                    + '</div>'
                )
                    .openPopup();

                marker{{$piece->id}}.addTo(map)
                @endif
                @endforeach

                @if($hole->id==2172)
                {{--                @if($piece->id==845&&$piece->id==742&&$piece->id==713&&$piece->id==845&&$piece->id==684&&$piece->id==677)--}}
                    <?php
                    $fillColor = 'rgba(0,0,140,0.9)';
                    ?>
                {{--                @endif--}}

                @else
                @php($niaz=Kavoshgaran\Services\WaterNeedRepository::niaz($piece,now()->toDateString()))
                    <?php
                    if ($niaz <= 0.1) {
                        $fillColor = 'rgba(0,0,140,0.2)';
                    } else if ($niaz > 0.1 && $niaz <= 0.25) {
                        $fillColor = 'rgba(0,0,140,0.4)';
                    } else if ($niaz > 0.25 && $niaz <= 0.5) {
                        $fillColor = 'rgba(0,0,140,0.6)';
                    } else if ($niaz > 0.5 && $niaz <= 0.7) {
                        $fillColor = 'rgba(0,0,140,0.7)';
                    } else if ($niaz > 0.7) {
                        $fillColor = 'rgba(0,0,140,0.9)';
                    } else {
                        $fillColor = 'rgba(0,0,140,0.9)';
                    }
                    ?>
                @endif

                var polygon = L.polygon(latlngs, {
                    color: '{{$color}}',
                    weight: 8,
                    fillColor: '{{$fillColor}}',
                    // fillOpacity: 0.4,
                }).addTo(map);

                @php(
                       $task=null
//                        \App\Models\TaskUser::query()
//                            ->where('piece_id',$piece->id)
//                            ->where('done_at',1)
//                            ->where('user_id',\Kavoshgaran\Session\SessionManager::getOwnerId())
//                            ->orderBy('do_date', 'desc')
//                            ->first()

                            )


                @if(isset($air))
                var bolton = `
                    <?php
                                                      $daily = $piece->hole->ForecastDaily_weatherApi(now()->toDateTimeImmutable());
                                                      $today = isset($daily[0]) ? $daily[0] : null;
                                                      ?>
                <div style="font-family: 'Vazir';" class="text-yellow-500 bg-yellow-100 text-center text-sm border border-yellow-500 rounded-md">

                    <div class="flex items-center bg-yellow-200  border-b border-yellow-500 ">
                        <div class="p-1 ">
                                                            <x-forecast-icon-weatherapi
                                                :icon="isset($today['icon'])?$current['icon']:'--'"
                                                class="w-24 md:w-16 h-24 md:h-16 ml-2"
                                        />

{{--<x-icons.weather icon="{{$obj->current->icon}}" class="h-10 w-10 text-white" />--}}
                </div>
                <div class="mx-2">
                  <div class="text-sm m-0">
                                    امروز:
                     <p class="inline-block" style="direction: ltr;margin: 0px;">
{{ verta()->format('Y/m/d') }}
                </p>
              </div>
{{--<div class="text-sm m-0">--}}
                {{--                 هفته:--}}
                {{--         {{ farmersWeek() }}--}}
                {{-- </div>--}}
                </div>

            </div>

          <p class="text-center font-bold text-lg">
                  دمای فعلی:
                  <x-icons.weather icon="celsius" class="w-3 h-3 inline" />
{{ round($piece->hole->LastTemp,1) }}
                </p>

                  <div class="py-1 px-2 m-1 rounded  text-gray-500">
                              <div class="w-full text-xs text-center">
                              <span class="text-green-600   font-bold text-lg" >
{{isset($today['min_temp'])? round($today['min_temp'],1):'--' }}
                <svg class="w-4 h-4 ml-1 inline" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" focusable="false" width="1em" height="1em" style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);" preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24"><g fill="none"><path d="M12 20V4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M5 13l7 7l7-7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></g><rect x="0" y="0" width="24" height="24" fill="rgba(0, 0, 0, 0)" /></svg>
                </span>

                <span class=" text-red-600  font-bold text-lg" >
{{isset($today['max_temp'])? round($today['max_temp'],1):'--' }}
                <svg class="w-4 h-4 ml-1 inline" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" focusable="false" width="1em" height="1em" style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);" preserveAspectRatio="xMidYMid meet" viewBox="0 0 512 512"><path fill="currentColor" d="M390.624 150.625L256 16L121.376 150.625l22.628 22.627l95.997-95.998v417.982h32V77.257l95.995 95.995l22.628-22.627z"/><rect x="0" y="0" width="512" height="512" fill="rgba(0, 0, 0, 0)" /></svg>
                </span>
    </div>
    <p class="text-center font-bold text-lg text-blue-500">رطوبت هوا:

{{ $piece->hole->LastRotobat }}

                </p>
               <p class="text-center font-bold text-lg text-yellow-600">سرعت باد:

{{ $piece->hole->LastWindSpeed }}Km/h

                        </p>
                        <p class="text-center font-bold text-lg text-yellow-600">مجموع دمای بالای 37 درجه:
  {{ \App\Repository\TempRepository::minutesToTimeString( \App\Repository\TempRepository::sumHighTempEmsalInMinutes($piece->hole->id)) }}
                ساعت
                </p>

                <p class="text-center text-yellow-600 font-bold text-lg">مجموع دمای زیر صفر درجه:
{{ \App\Repository\TempRepository::minutesToTimeString( \App\Repository\TempRepository::getSumTempZirSefrInMinutes($piece->hole->id, mehrEmsalDateTime(), farvardinSaleBaadlDateTime())) }}
                ساعت
            </p>
           <p class="text-center text-yellow-600 font-bold text-lg">مجموع دمای بین 0 تا 7 درجه:
{{ \App\Repository\TempRepository::minutesToTimeString( \App\Repository\TempRepository::getSumTempSefrTaHaftInMinutes($piece->hole->id, mehrEmsalDateTime(), farvardinSaleBaadlDateTime())) }}
                ساعت
        </p>

    </div>
    <div class="flex items-center bg-yellow-200 px-3  py-3  border-t border-yellow-500 ">
          <h6 class="text-sm ">
                سال زارعی:
{{ verta()->year }} - {{ verta()->subYear()->year }}
                </h6>

          </div>


`;
                @elseif(isset($pump))
                var bolton = `
                    <div style="font-family: 'Vazir';" class="text-gray-500 bg-gray-100 text-center text-sm border border-gray-500 rounded-md">

                          <div class="flex items-center bg-gray-200 px-3 py-3  border-b border-gray-500 ">
                            <div class="p-1 rounded-full bg-gray-500  ">
                               <x-icons.pump  class="h-10 w-10 text-white" />
                            </div>
                            <div class="mx-5">
                              <div class="text-sm m-0 font-bold">
                                                امروز:
                                 <p class="inline-block font-bold" style="direction: ltr;margin: 0px;">
                                   {{ verta()->format('Y/m/d') }}
                </p>
              </div>
{{--           <div class="text-sm m-0">--}}
                {{--                            هفته:--}}
                {{--{{ farmersWeek() }}--}}
                {{--            </div>--}}
                </div>

              </div>


            <p class="text-center font-bold">وضعیت پمپ:@if($piece->hole->PumpStatus)<span class="text-green-500">روشن</span>@else<span class="text-red-500">خاموش</span>@endif</p>
                        <p class="text-center font-bold">وضعیت برق:@if($piece->hole->AcStatus)<span class="text-green-500">روشن</span>@else<span class="text-red-500">خاموش</span>@endif</p>

                        <p class="text-center font-bold ">تعداد دفعات خاموشی پمپ:
                            {{$this->count_pump_off($piece->hole)}}
                بار در این ماه
             </p>
            <p class="text-center font-bold">تعداد دفعات قطع برق :
{{$this->count_ac_off($piece->hole)}}
                بار در این ماه
       </p>

        <div class="flex items-center bg-gray-200 px-3  py-3  border-t border-gray-500 ">
             <h6 class="text-sm ">
                   سال زارعی:
{{ verta()->year }} - {{ verta()->subYear()->year }}
                </h6>

           </div>
    </div>

`;
                @elseif(isset($garden))
                var bolton = `
                    <div style="font-family: 'Vazir';"  class="text-green-500 bg-green-100 text-center border border-green-500 rounded-md">
                        <div class="flex items-center bg-green-200 px-3 py-3  border-b border-green-500 ">
                            <div class="p-1 rounded-full bg-green-500  ">
                            <svg class="h-10 w-10 text-green-100" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" focusable="false" width="1em" height="1em" style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);" preserveAspectRatio="xMidYMid meet" viewBox="0 0 64 64"><path d="M49.669 15.595C49.212 8.019 42.468 2 34.193 2c-4.92 0-9.297 2.132-12.141 5.448a16.05 16.05 0 0 0-4.229-.571c-8.275 0-14.983 6.229-14.983 13.91c0 2.759.876 5.324 2.368 7.487C3.204 30.736 2 33.792 2 37.116c0 8.115 7.085 14.692 15.824 14.692c3.797 0 7.26-1.264 9.984-3.336c.066.435.127.88.194 1.312c.65 4.244 1.219 8.321.926 12.216l7-.075c-.285-4.349-1.395-8.418-2.517-12.267a13.697 13.697 0 0 0 6.097 1.429c7.087 0 12.84-5.255 13.015-11.796C57.99 37.854 62 33.196 62 27.661c0-6.464-5.462-11.727-12.331-12.066M51.76 36.39l-2.176.572l-.061 2.249c-.131 4.895-4.624 8.876-10.016 8.876c-2.843 0-5.528-1.105-7.438-3.029c-.773-2.71-1.469-5.396-1.912-8.114c1.6-.077 3.158-.272 4.721-.56c2.177-.409 4.314-1.022 6.337-1.896c2.02-.87 3.923-2.008 5.558-3.433a17.04 17.04 0 0 0 3.955-5.006a16.903 16.903 0 0 1-4.275 4.635c-1.695 1.264-3.611 2.217-5.61 2.906c-2.001.691-4.089 1.125-6.194 1.36a33.533 33.533 0 0 1-4.757.195c-.444-3.677-.36-7.413.438-11.088c.882-4.106 2.603-8.089 4.862-11.786c-2.738 3.379-5.041 7.168-6.548 11.331c-.875 2.399-1.447 4.914-1.767 7.467a29.608 29.608 0 0 1-2.152-1.318a24.867 24.867 0 0 1-3.592-2.924c-2.188-2.157-3.928-4.866-4.451-7.952c.184 3.122 1.66 6.118 3.699 8.591a25.828 25.828 0 0 0 3.421 3.428c.92.765 1.86 1.475 2.88 2.133a40.114 40.114 0 0 0-.104 3.684c.029 2.048.199 4.079.433 6.089a24.117 24.117 0 0 1-2.218-.254a21.16 21.16 0 0 1-4.48-1.229c-2.885-1.14-5.489-3.067-7.29-5.643c1.509 2.74 3.961 5.016 6.858 6.515a22.319 22.319 0 0 0 4.583 1.773c.914.239 1.828.433 2.764.573c.02.144.043.283.063.427c-2.436 2.443-5.866 3.847-9.465 3.847C10.753 48.809 5 43.563 5 37.116c0-2.509.876-4.911 2.535-6.947l1.421-1.745l-1.278-1.853c-1.202-1.743-1.837-3.743-1.837-5.784c0-6.016 5.376-10.91 11.983-10.91c1.15 0 2.307.157 3.439.465l1.832.5l1.235-1.441C26.728 6.604 30.323 5 34.193 5c6.634 0 12.116 4.733 12.481 10.775l.161 2.683l2.686.133c5.315.263 9.479 4.246 9.479 9.07c0 4.019-2.978 7.608-7.24 8.729" fill="currentColor"/><rect x="0" y="0" width="64" height="64" fill="rgba(0, 0, 0, 0)" /></svg>
                            </div>
                            <div class="mx-5">
                                    <div class="text-sm m-0 font-bold">
                                                امروز:
                                         <p class="inline-block font-bold" style="direction: ltr;margin: 0px;">
                                           {{ verta()->format('Y/m/d ') }}
                </p>
           </div>
{{--       <div class="text-sm m-0">--}}
                {{--           هفته:--}}
                {{--{{ farmersWeek() }}--}}
                {{--            </div>--}}
                </div>

             </div>



            <!-- باکس 1: نام باغ -->
            <div class="bg-white shadow-sm rounded-md p-2 m-0">

                <p class="text-center text-xl  font-bold"style="font-size:12px" >نام باغ: {{ $piece->Name }}</p>
</div>
<div class="bg-green-200 shadow-sm rounded-md border-green-500 p-2 m-0">
    <p class="text-center text-lg font-bold" style="font-size:15px">مرحله رشد: {{ $piece->level['title'] ?? 'مرحله یافت نشد!' }}</p>
    <p class="text-center text-lg font-bold"style="font-size:15px">آفت رایج: {{ $piece->hole->Afat_Rayej_hole }}</p>
    {{--<p class="text-center text-lg font-bold">بیشترین درصد آفت: {{ $this->Drop($piece->hole) }}</p>--}}
                <p class="text-center text-lg font-bold"style="font-size:15px">کارهای انجام شده: {{ $task->title ?? '-' }} </p>
                </div>

            <!-- باکس 2: جنس خاک، نوع محصول، سن باغ، مساحت -->
            <div class="bg-white shadow-sm rounded-md p-2 m-0">
                <p class="text-center text-sm">جنس خاک: {{ $piece->soil_name }}</p>
    <p class="text-center text-sm">نوع محصول: {{ $piece->product->full_name ?? 'محصول ثبت نشده است!' }}</p>
    <p class="text-center text-sm">سن باغ: {{ $piece->tree_old }} سال</p>
    <p class="text-center text-sm">مساحت باغ: {{ $piece->area }} مترمربع</p>


<div class="flex items-center justify-center bg-green-200 mt-2 py-1 px-2 border-t border-green-500 rounded">
        <h6 class="text-sm">
            سال زراعی: {{ verta()->year }} - {{ verta()->subYear()->year }}
                </h6>
            </div>
            </div>

`;
                @elseif(isset($soilmoisture))
                {{--                @php($soil?$Soilmoisture=$soil->GetLastSoilmOisture():$Soilmoisture=null)--}}
                var bolton = ``;



                @elseif(isset($water))
                var bolton = `

                    <div style="font-family: 'Vazir';" class="text-blue-500 bg-blue-100 text-center text-sm border border-blue-500 rounded-md">

                        <div class="flex items-center bg-blue-200 p-3  border-b border-blue-500 ">
                            <div class="p-1 rounded-full bg-blue-500  ">
                               <x-icons.water  class="h-10 w-10 text-white" />
                            </div>
                            <div class="mx-5">
                                    <div class="text-sm m-0  font-bold">
                                                امروز:
                                         <p class="inline-block text-sm font-bold" style="direction: ltr;margin: 0px;">
                                           {{ verta()->format('Y/m/d ') }}
                </p>
           </div>
{{--           <div class="text-sm m-0">--}}
                {{--               هفته:--}}
                {{--{{ farmersWeek() }}--}}
                {{--            </div>--}}
                </div>

         </div>


        <div class="text-center p-2 text-xs font-bold">تاریخ آبیاری قبلی:
         <p class="inline-block " style="direction: ltr;margin:0px;">
{{verta($piece->owner->DateAbGhabli)->formatDatetime()}}
                </p>
            </div>

           <div class="text-center p-2 text-xs font-bold">تاریخ آبیاری بعدی :
               <p class="inline-block" style="direction: ltr;margin:0px;">
{{verta($piece->owner->DateAbBadi)->formatDatetime()}}
                </p>
            </div>

            <div class="text-center p-2 text-xs font-bold">حجم آبیاری :
{{$this->SumAb($piece->id)}}
                لیتر
        </div>

        <div class="text-center p-2 text-xs font-bold">حجم آب تبخیر شده :

{{$this->tabkhir($piece->id,$piece->hole_id,$piece->product)}}
                لیتر
        </div>

        <div class="text-center p-2 text-xs font-bold">نیازآبیاری :
{{\Kavoshgaran\Services\WaterNeedRepository::niazText($piece, date('Y-m-d'))}}
                </div>


                <div class="flex items-center bg-blue-200 px-3  py-3  border-t border-blue-500 ">
                     <h6 class="text-sm ">
                                   سال زارعی:
{{ verta()->year }} - {{ verta()->subYear()->year }}
                </h6>
           </div>

    </div>

`;
                @else
                var bolton = `
                    <p class="pr-2 py-5 text-red-500 bg-red-100">{{$piece->Name}}</p>
`;
                @endif


                polygon.bindPopup(bolton, {maxWidth: 560});

                // polygon.setStyle({fillColor: 'transparent'});

                map.fitBounds(polygon.getBounds());


            } catch (e) {
                console.log(" اطلاعات gps قطعه {{ $piece->Name }} نادرست است");
            }
            @endif
            @endforeach

        });
    </script>


</div>

