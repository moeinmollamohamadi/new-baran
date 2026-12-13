<div>

    @push('head')

        @include('components.map.style')
        <link rel="stylesheet" href="{{ asset('leafet_plugins/leaflet.css') }}"/>
        <script src="{{ asset('leafet_plugins/leafet.js') }}"></script>

        <script src='https://api.mapbox.com/mapbox.js/plugins/leaflet-fullscreen/v1.0.1/Leaflet.fullscreen.min.js'></script>
        <link href='https://api.mapbox.com/mapbox.js/plugins/leaflet-fullscreen/v1.0.1/leaflet.fullscreen.css'
              rel='stylesheet'/>

        <style>


            .bg-blue-c {
                background: #ff5100;
            }

            .bg-green-c {
                background: #058e00;
            }

            .bg-red-c {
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

    @endpush


    <x-tailwind-tab.tab class="mt-2">
        <div class="mt-2 bg-white shadow rounded-t-md overflow-hidden">
            <nav class="flex mx-2 flex-no-wrap overflow-y-auto">
                <button
                        wire:click="BaghMap"
                        class="@if(isset($BaghMap))text-green-500 border-b-2 font-medium border-green-500 bg-green-50 @endif flex-shrink-0 text-gray-600 pt-2 pb-4 mt-2 rounded-t-md px-4 block hover:text-green-500 focus:outline-none">
                    نقشه باغات
                </button>

                <button
                        wire:click="RadarMap"
                        class="@if(isset($RadarMap))text-blue-500 border-b-2 font-medium border-blue-500 bg-blue-50 @endif flex-shrink-0 text-gray-600 pt-2 pb-4 mt-2 rounded-t-md px-4 block hover:text-blue-500 focus:outline-none">
                    نقشه رادار
                </button>

                <button
                        wire:click="MahvareMap"
                        class=" @if(isset($MahvareMap))text-yellow-500 border-b-2 font-medium border-yellow-500 bg-yellow-50 @endif flex-shrink-0 text-gray-600 pt-2 pb-4 mt-2 rounded-t-md px-4 block hover:text-yellow-500 focus:outline-none ">
                    نقشه ماهواره
                </button>
                <button
                        wire:click="Barg"
                        class=" @if(isset($barg))text-purple-500 border-b-2 font-medium border-purple-500 bg-purple-50 @endif flex-shrink-0 text-gray-600 pt-2 pb-4 mt-2 rounded-t-md px-4 block hover:text-purple-500 focus:outline-none ">
                    پردازش برگ
                </button>


            </nav>
        </div>


    </x-tailwind-tab.tab>

    @if(isset($BaghMap))
        <div class="text-center rounded-b-md" id="mapid" style="font-family: Vazir;">
            <ul class=" absolute " style="z-index: 999;right: 10px;top: 10px;">
                <li class="bg-green-50  border-b-2  border-green-500 text-green-500 rounded p-2 text-sm mb-2 cursor-pointer">
                    <a wire:click="Garden">
                        <span class="text-green-500">باغبانی</span>
                    </a>

                </li>
                <li class="bg-blue-50 border-b-2  border-blue-500  rounded p-2 text-sm mb-2 cursor-pointer">
                    <a wire:click="Water">
                        <span class="text-blue-500  ">آبیاری </span>
                    </a>

                </li>
                <li class="bg-gray-100 border-b-2  border-gray-500  rounded p-2 text-sm mb-2 cursor-pointer">
                    <a wire:click="Pump">
                        <span class="text-gray-500  ">پمپ</span>
                    </a>

                </li>
                <li class="bg-yellow-50 border-b-2  border-yellow-500  rounded p-2 text-sm mb-2 cursor-pointer">
                    <a wire:click="Air">
                        <span class="text-yellow-500  ">هواشناسی</span>
                    </a>

                </li>


            </ul>
        </div>

    @elseif(isset($MahvareMap))
        <div class="text-center rounded-b-md" id="mapid" style="font-family: Vazir;">
            <ul class=" absolute " style="z-index: 999;right: 10px;top: 10px;">
                <li class="bg-green-50  border-b-2  border-green-500 text-green-500 rounded p-2 text-sm mb-2 cursor-pointer">
                    <a wire:click="NDVI">
                        <span class="text-green-500">سلامتی و تراکم گیاه</span>
                    </a>

                </li>
                <li class="bg-blue-50 border-b-2  border-blue-500  rounded p-2 text-sm mb-2 cursor-pointer">
                    <a wire:click="NDWI">
                        <span class="text-blue-500  ">محتوای آبی گیاه </span>
                    </a>

                </li>
                <li class="bg-gray-50 border-b-2  border-gray-500  rounded p-2 text-sm mb-2 cursor-pointer">
                    <a>
                        <span class="text-gray-500  ">آبیاری مجازی</span>
                    </a>

                </li>
            </ul>
        </div>

    @elseif(isset($RadarMap))
        <div class="text-center rounded-b-md" style="font-family: Vazir;">
            @if(\App\Models\File::getFileUrl($piece->hole->gif_file_id)!=null)
                <div class="flex justify-center my-3">
                    <img class="lg:w-2/4 w-full" src="{{\App\Models\File::getFileUrl($piece->hole->gif_file_id)}}">
                </div>
                <p class="text-center pt-3">
                    {{$piece->hole->gif_text}}
                </p>

            @else
                <h1 class="text-center text-red-700">
                    باعرض پوزش هنوز نقشه
                    باغ
                    @if($piece->hole_id)
                        {{ \App\Models\Hole::findOrFail($piece->hole_id)['Name'] }}
                    @endif

                    توسط کارشناسان ما ثبت نشده
                </h1>
            @endif

        </div>
    @elseif($barg)
        <div class="text-center rounded-b-md" style="font-family: Vazir;">
            <div class="w-full my-5 h-100 rounded p-4">
                <div class="gap-3 grid lg:grid-cols-2">
                    <div class="border-2 border-white border-dashed p-4">
                        <h1 class="text-center mb-4 font-bold ">
                            تشخیص بیماری
                        </h1>
                        <p class="text-sm text-center">
                            برای تشخصی بیماری درختان خود میتوانید از قسمت زیر اقدام کنید.

                        </p>
                        <x-button class="p-2 mt-3" color="yellow">
                            <a href="{{url(route('nOwner.add-illness'))}}">تشخیص بیماری</a>
                        </x-button>

                    </div>
                    <div class="border-2 border-white border-dashed p-4">
                        <h1 class="text-center mb-4 font-bold pt-3">
                            ثبت
                            گزارش بیماری
                        </h1>
                        <p class="text-sm text-center">
                            درصورت مشاهده هر گونه بیماری روی درختان با کلیک روی دکمه زیر میتوانید به ما اطلاع دهید.
                        </p>

                        <x-button class="p-2 mt-3" color="blue">
                            <a href="{{url(route('nOwner.add-report-illness'))}}">گزارش بیماری</a>

                        </x-button>

                    </div>
                </div>

                <div class="bg-white w-full my-5 h-100 rounded p-4">
                    <h3 class="text-center font-bold text-lg my-3 py-2">
                        بیماری های گزارش شده

                    </h3>


                    <div class="lg:grid lg:grid-cols-3 gap-2 my-2">

                        @foreach($illnessreports as $key => $illnessreport)

                            <div class="rounded-lg p-3 shadow-lg border bg-white">
                                <div>
                                    <h3 class="text-center font-bold text-md py-2">
                                        بیماری
                                        {{$illnessreport->title}}

                                    </h3>
                                </div>
                                <div class="flex justify-center items-center ">
                                    <img class="w-64" src="{{url($illnessreport->file_path)}}">

                                </div>
                                <div class="my-3">
                                <span class="p-1 border border-yellow-700 rounded-lg text-xs font-bold text-yellow-700">
                                    گزارش شده توسط کشاورز

                                </span>

                                </div>
                                <div class="flex justify-end items-center mt-3 ">
                                    <div class="">
                                        <button class="eleven text-xs button p-2 text-xs  bg-red-c mb-1" type="button"
                                                @click="showModal('delete-modal-{{$illnessreport->id}}')">
                                            حذف
                                        </button>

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


@if(isset($MahvareMap))
    <script>


        var map = L.map('mapid', {
            fullscreenControl: true,
            maxZoom: 18
        }).setView([30, 30], 10);

        L.tileLayer('https://api.tiles.mapbox.com/v4/{id}/{z}/{x}/{y}.png?access_token={accessToken}', {
            attribution: '<span>Kavoshgaran</span>',
            maxZoom: 18,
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


        @if($piece)
        // create a red polygon from an array of LatLng points

        try {

            var latlngs = [@if(isset($piece->field))@foreach( $piece->field->getGeometries()[0]->getGeometries() as $point) [{{ $point->latitude }}, {{ $point->longitude }}], @endforeach @endif];

            var polygon = L.polygon(latlngs, {color: 'gray'}).addTo(map);

            @if($ndwi)
            @foreach($latest_ndwi ??[] as $point)
            L.circle([{{$point['lat']}}, {{$point['lng']}}], 5, {color: '{{ hslRed2Blue($point['value']) }}'}).addTo(map);
            @endforeach
            @endif
            @if($ndvi)
            @foreach($latest_ndvi ??[] as $point)
            L.circle([{{$point['lat']}}, {{$point['lng']}}], 5, {color: '{{ hslRed2Green($point['value']) }}'}).addTo(map);
            @endforeach
            @endif

            map.fitBounds(polygon.getBounds());

        } catch (e) {
            console.log(" اطلاعات gps قطعه {{ $piece->Name }} نادرست است");
        }
        @endif

    </script>
@elseif(isset($BaghMap))
    <script>


        var map = L.map('mapid', {
            fullscreenControl: true,
            maxZoom: 18
        }).setView([30, 30], 10);

        L.tileLayer('https://api.tiles.mapbox.com/v4/{id}/{z}/{x}/{y}.png?access_token={accessToken}', {
            attribution: '<span>Kavoshgaran</span>',
            maxZoom: 18,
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


        @if($piece)
        // create a red polygon from an array of LatLng points

        try {

            var latlngs = [@if(isset($piece->field))@foreach( $piece->field->getGeometries()[0]->getGeometries() as $point) [{{ $point->latitude }}, {{ $point->longitude }}], @endforeach @endif];

            @php($niaz= Kavoshgaran\Services\WaterNeedRepository::niazColor($piece, now()->toDateString()))


            var polygon = L.polygon(latlngs, {color: '{{ $niaz }}'}).addTo(map);


            @if(isset($air))
            var bolton = `
                    <?php
                                                  $daily = $piece->hole->ForecastDaily_weatherApi(now()->toDateTimeImmutable());
                                                  $today = isset($daily[0]) ? $daily[0] : null;
                                                  ?>
            <div class="text-yellow-500 bg-yellow-100 text-center text-sm border border-yellow-500 rounded-md">
            <p class="text-center border-b font-bold border-yellow-500" style="font-size: 15px;">
                        دمای فعلی:
                        <x-icons.weather icon="celsius" class="w-2 h-2 inline" />
{{ round($piece->hole->LastTemp,2) }}
            </p>
            <div class="py-1 rounded  text-gray-500 border-b border-yellow-500">
                        <div class="w-full  text-center  border-b border-yellow-500" style="font-size: 14px;">
                        <span class="text-green-500	" >
                        @if(isset($today['min_temp'])){{ $today['min_temp']??'--' }}@endif

            <svg class="w-3 h-3 ml-1 inline" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" focusable="false" width="1em" height="1em" style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);" preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24"><g fill="none"><path d="M12 20V4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M5 13l7 7l7-7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></g><rect x="0" y="0" width="24" height="24" fill="rgba(0, 0, 0, 0)" /></svg>
          </span>

            <span class=" text-red-500  " >
            @if(isset($today['max_temp'])){{ $today['max_temp']??'--' }}@endif

            <svg class="w-3 h-3 ml-1 inline" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" focusable="false" width="1em" height="1em" style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);" preserveAspectRatio="xMidYMid meet" viewBox="0 0 512 512"><path fill="currentColor" d="M390.624 150.625L256 16L121.376 150.625l22.628 22.627l95.997-95.998v417.982h32V77.257l95.995 95.995l22.628-22.627z"/><rect x="0" y="0" width="512" height="512" fill="rgba(0, 0, 0, 0)" /></svg>
        </span>
</div>
<p class="text-center text-blue-500 border-b border-yellow-500" >رطوبت:
{{--<x-icons.weather icon="humidity" class="w-3 h-3 ml-1 inline" />--}}
            {{ $piece->hole->LastRotobat }}
            </p>
           <p class="text-center text-yellow-500 border-b border-yellow-500">سرعت باد:
{{ $piece->hole->LastWindSpeed }}Km/h
                       </p>
                        <p class="text-center text-yellow-500 border-b border-yellow-500">مجموع دمای بالای 37 درجه:
                                                                    {{ App\Repository\TempRepository::getSumTempHighInHour( $piece->hole->id , mehrEmsalDateTime() ,farvardinSaleBaadlDateTime() ) }}


            {{--
                            {{ \App\Repository\TempRepository::minutesToTimeString( \App\Repository\TempRepository::sumHighTempEmsalInMinutes($piece->hole->id)) }}
            --}}
            ساعت
        </p>

        <p class="text-center text-yellow-500 border-b border-yellow-500">مجموع دمای زیر صفر درجه:
{{ App\Repository\TempRepository::getSumTempZirSefrInHour( $piece->hole->id ,  mehrEmsalDateTime() ,farvardinSaleBaadlDateTime() ) }}

            {{--
                            {{ \App\Repository\TempRepository::minutesToTimeString( \App\Repository\TempRepository::getSumTempZirSefrInMinutes($piece->hole->id, mehrEmsalDateTime(), farvardinSaleBaadlDateTime())) }}
            --}}
            ساعت
        </p>
       <p class="text-center text-yellow-500 ">مجموع دمای بین 0 تا 7 درجه:
{{ App\Repository\TempRepository::getSumTempSefrTaHaftInHour( \Kavoshgaran\Session\SessionManager::getHoleId() , verta()->createJalaliDate(jYear(),8,10)->datetime() ,verta()->createJalaliDate(jYear()+1,1,1)->datetime()) }}


            {{--
                            {{ \App\Repository\TempRepository::minutesToTimeString( \App\Repository\TempRepository::getSumTempSefrTaHaftInMinutes($piece->hole->id, mehrEmsalDateTime(), farvardinSaleBaadlDateTime())) }}
            --}}
            ساعت
        </p>

</div>
<div class="flex items-center bg-yellow-200 px-1  py-1  rounded-b-lg border-t border-yellow-500 ">
<h6 class="font-bold" style="font-size: 11px;">
سال زارعی:
{{ verta()->year }} - {{ verta()->subYear()->year }}
            </h6>
      </div>
`;
            @elseif(isset($pump))
            var bolton = `
                    <div class="text-gray-500 bg-gray-100 text-center text-sm border border-gray-500 rounded-md">

{{--                          <div class="flex items-center bg-gray-200 px-3 py-3  border-b border-gray-500 ">--}}
            {{--                            <div class="p-1 rounded-full bg-gray-500  ">--}}
            {{--                               <x-icons.pump  class="h-10 w-10 text-white" />--}}
            {{--                            </div>--}}
            {{--                            <div class="mx-5">--}}
            {{--                              <div class="text-sm m-0">--}}
            {{--                                                تاریخ:--}}
            {{--                                 <p class="inline-block" style="direction: ltr;margin: 0px;">--}}
            {{--                                   {{ verta()->format('Y/m/d H:m') }}--}}
            {{--            </p>--}}
            {{--          </div>--}}
            {{--           <div class="text-xs m-0">--}}
            {{--                            هفته:--}}
            {{--{{ farmersWeek() }}--}}
            {{--            </div>--}}
            {{--         </div>--}}

            {{--       </div>--}}


            <p class="text-center border-b border-gray-500">وضعیت پمپ:@if($piece->hole->PumpStatus)<span class="text-green-500">روشن</span>@else<span class="text-red-500">خاموش</span>@endif</p>
                        <p class="text-center border-b border-gray-500">وضعیت برق:@if($piece->hole->AcStatus)<span class="text-green-500">روشن</span>@else<span class="text-red-500">خاموش</span>@endif</p>

                        <p class="text-center border-b border-gray-500">تعداد دفعات خاموشی پمپ:
                            {{$this->count_pump_off($piece->hole)}}
            بار در این ماه
         </p>
        <p class="text-center ">تعداد دفعات قطع برق :
{{$this->count_ac_off($piece->hole)}}
            بار در این ماه
   </p>

    <div class="flex items-center bg-gray-200 px-1  py-1 rounded-b-lg  border-t border-gray-500 ">
         <h6 class="font-bold"style="font-size: 11px;">
               سال زارعی:
{{ verta()->year }} - {{ verta()->subYear()->year }}
            </h6>

       </div>
</div>

`;
            @elseif(isset($garden))
            var bolton = `
                    <div class="text-green-500 bg-green-100 text-center text-sm border border-green-500 rounded-lg">
{{--                        <div class="flex items-center bg-green-200 px-3 py-3  border-b border-green-500 ">--}}
            {{--                            <div class="p-1 rounded-full bg-green-500  ">--}}
            {{--                            <svg class="h-10 w-10 text-green-100" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" focusable="false" width="1em" height="1em" style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);" preserveAspectRatio="xMidYMid meet" viewBox="0 0 64 64"><path d="M49.669 15.595C49.212 8.019 42.468 2 34.193 2c-4.92 0-9.297 2.132-12.141 5.448a16.05 16.05 0 0 0-4.229-.571c-8.275 0-14.983 6.229-14.983 13.91c0 2.759.876 5.324 2.368 7.487C3.204 30.736 2 33.792 2 37.116c0 8.115 7.085 14.692 15.824 14.692c3.797 0 7.26-1.264 9.984-3.336c.066.435.127.88.194 1.312c.65 4.244 1.219 8.321.926 12.216l7-.075c-.285-4.349-1.395-8.418-2.517-12.267a13.697 13.697 0 0 0 6.097 1.429c7.087 0 12.84-5.255 13.015-11.796C57.99 37.854 62 33.196 62 27.661c0-6.464-5.462-11.727-12.331-12.066M51.76 36.39l-2.176.572l-.061 2.249c-.131 4.895-4.624 8.876-10.016 8.876c-2.843 0-5.528-1.105-7.438-3.029c-.773-2.71-1.469-5.396-1.912-8.114c1.6-.077 3.158-.272 4.721-.56c2.177-.409 4.314-1.022 6.337-1.896c2.02-.87 3.923-2.008 5.558-3.433a17.04 17.04 0 0 0 3.955-5.006a16.903 16.903 0 0 1-4.275 4.635c-1.695 1.264-3.611 2.217-5.61 2.906c-2.001.691-4.089 1.125-6.194 1.36a33.533 33.533 0 0 1-4.757.195c-.444-3.677-.36-7.413.438-11.088c.882-4.106 2.603-8.089 4.862-11.786c-2.738 3.379-5.041 7.168-6.548 11.331c-.875 2.399-1.447 4.914-1.767 7.467a29.608 29.608 0 0 1-2.152-1.318a24.867 24.867 0 0 1-3.592-2.924c-2.188-2.157-3.928-4.866-4.451-7.952c.184 3.122 1.66 6.118 3.699 8.591a25.828 25.828 0 0 0 3.421 3.428c.92.765 1.86 1.475 2.88 2.133a40.114 40.114 0 0 0-.104 3.684c.029 2.048.199 4.079.433 6.089a24.117 24.117 0 0 1-2.218-.254a21.16 21.16 0 0 1-4.48-1.229c-2.885-1.14-5.489-3.067-7.29-5.643c1.509 2.74 3.961 5.016 6.858 6.515a22.319 22.319 0 0 0 4.583 1.773c.914.239 1.828.433 2.764.573c.02.144.043.283.063.427c-2.436 2.443-5.866 3.847-9.465 3.847C10.753 48.809 5 43.563 5 37.116c0-2.509.876-4.911 2.535-6.947l1.421-1.745l-1.278-1.853c-1.202-1.743-1.837-3.743-1.837-5.784c0-6.016 5.376-10.91 11.983-10.91c1.15 0 2.307.157 3.439.465l1.832.5l1.235-1.441C26.728 6.604 30.323 5 34.193 5c6.634 0 12.116 4.733 12.481 10.775l.161 2.683l2.686.133c5.315.263 9.479 4.246 9.479 9.07c0 4.019-2.978 7.608-7.24 8.729" fill="currentColor"/><rect x="0" y="0" width="64" height="64" fill="rgba(0, 0, 0, 0)" /></svg>--}}
            {{--                            </div>--}}
            {{--                            <div class="mx-5">--}}
            {{--                                    <div class="text-sm m-0">--}}
            {{--                                                تاریخ:--}}
            {{--                                         <p class="inline-block" style="direction: ltr;margin: 0px;">--}}
            {{--                                           {{ verta()->format('Y/m/d H:m') }}--}}
            {{--            </p>--}}
            {{--       </div>--}}
            {{--       <div class="text-xs m-0">--}}
            {{--           هفته:--}}
            {{--{{ farmersWeek() }}--}}
            {{--            </div>--}}
            {{--    </div>--}}

            {{-- </div>--}}


            @php(
                   $task= null
//                    \App\Models\TaskUser::query()
//                        ->where('piece_id',$piece->id)
//                        ->where('done_at',1)
//                        ->where('user_id',\Kavoshgaran\Session\SessionManager::getOwnerId())
//                        ->orderBy('do_date', 'desc')
//                        ->first()

)


            {{--            <p class="text-center font-bold text-lg">نام باغ:{{$piece->Name}}</p>--}}
            {{--                        <p class="text-center border-t border-green-500">مرحله رشد:{{$piece->level['title'] ?? 'مرحله یافت نشد!' }}</p>--}}
            {{--            --}}{{--            <p class="text-center border-t border-green-500">بیشترین درصد آفت:--}}
            {{--            --}}{{--            {{$this->Drop($piece->hole)}}--}}
            {{--            --}}{{--</p>--}}
            {{--            <p class="text-center border-t border-green-500">آفت رایج:--}}
            {{--{{$piece->hole->Afat_Rayej_hole}}--}}
            {{--            </p>--}}
            {{--            <p class="text-center border-t border-green-500">جنس خاک:{{$piece->soil_name}}</p>--}}
            {{--                <p class="text-center border-t border-green-500">کارانجام شده:--}}
            {{--                {{$task ? $task->title:'ثبت نشده'}}--}}
            {{--            </p>--}}
            {{--                    <p class="text-center border-t border-green-500">نوع محصول:{{$piece->product->full_name ?? "محصول ثبت نشده است!"}}</p>--}}
            {{--                        <p class="text-center border-t border-green-500">سن باغ:{{$piece->tree_old}}--}}
            {{--            سال--}}
            {{--                 </p>--}}
            {{--                <p class="text-center border-t border-green-500">--}}
            {{--                مساحت باغ:--}}
            {{--{{$piece->area}}--}}
            {{--            مترمربع--}}
            {{--       </p>--}}
            {{--        <div class="flex items-center bg-green-200 px-1  py-1  border-t border-green-500 rounded-b-lg">--}}
            {{--              <h6 class="font-bold" style="font-size: 11px;">--}}
            {{--                            سال زارعی:--}}
            {{--{{ verta()->year }} - {{ verta()->subYear()->year }}--}}
            {{--       </div>--}}


            <p class="text-center font-bold text-xl mb-2" style="margin: 0";>نام باغ: {{$piece->Name}}</p>


<div class="bg-white border-2 border-green-500 rounded-xl m-2 shadow-md overflow-hidden">
<div class="p-2">

        <p class="text-center text-green-800 font-bold text-lg mb-2 text-xl" style="margin: 0";>
            مرحله رشد: {{$piece->level['title'] ?? 'مرحله یافت نشد!'}}
            </p>


            <p class="text-center text-green-800 border-t border-green-400 pt-1 font-bold text-xl" style="margin: 0";>
                آفت: {{$piece->hole->Afat_Rayej_hole}}
            </p>





        <div class=" ">
         <p class="text-center text-green-800 border-t border-green-400 pt-1 font-bold text-2xl" style="margin: 0";>تعمیرات باغ: </p>

                                    <svg  class="w-7 h-7 text-green-600 inline" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21.86 5.392c.428 1.104-.171 1.86-1.33 2.606c-.935.6-2.126 1.252-3.388 2.365c-1.238 1.091-2.445 2.406-3.518 3.7a55 55 0 0 0-2.62 3.437c-.414.591-.993 1.473-.993 1.473A2.25 2.25 0 0 1 8.082 20a2.24 2.24 0 0 1-1.9-1.075c-.999-1.677-1.769-2.34-2.123-2.577C3.112 15.71 2 15.618 2 14.134C2 12.955 2.995 12 4.222 12c.867.032 1.672.373 2.386.853c.456.306.939.712 1.441 1.245a58 58 0 0 1 2.098-2.693c1.157-1.395 2.523-2.892 3.988-4.184c1.44-1.27 3.105-2.459 4.87-3.087c1.15-.41 2.429.153 2.856 1.258" color="currentColor"/></svg>
                                    <span class="text-sm text-green-600 font-bold black">

{{$task ? $task->title : 'ثبت نشده'}}
            </span>




<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-2 lg:grid-cols-4  m-2">

<div class="bg-green-100 border border-green-600   text-center shadow-sm h-16">
<p class="text-sm font-bold mb-1"style="margin: 0"; >جنس خاک</p>
<p style="margin: 0";>{{$piece->soil_name}}</p>
        </div>


        <div class="bg-green-100 border border-green-600   text-center shadow-sm h-16">
            <p class="text-sm font-bold mb-1 " style="margin: 0";>نوع محصول</p>
            <p style="margin: 0";>{{$piece->product->full_name ?? "محصول ثبت نشده است!"}}</p>
        </div>


        <div class="bg-green-100 border border-green-600  text-center shadow-sm h-16">
            <p class="text-sm font-bold mb-1 " style="margin: 0";>سن باغ</p>
            <p style="margin: 0";>{{$piece->tree_old}} سال</p>
        </div>


        <div class="bg-green-100 border border-green-600  text-center shadow-sm h-16">
            <p class="text-sm font-bold mb-1" style="margin: 0";>مساحت باغ</p>
            <p style="margin: 0";>{{$piece->area}} مترمربع</p>
        </div>
    </div>




        <div class="flex items-center justify-center bg-green-200 px-1 py-1 border-t border-green-500 rounded-b-lg">
            <h6 class="font-bold text-xs">
                سال زراعی: {{ verta()->year }} - {{ verta()->subYear()->year }}
            </h6>
        </div>

    </div>



                        </div>

`;



            @elseif(isset($water))
            var bolton = `

                    <div style="font-size: 14px;" class="text-blue-500 bg-blue-100 text-center text-sm border border-blue-500 rounded-md">

{{--                        <div class="flex items-center bg-blue-200 px-3 py-3  border-b border-blue-500 ">--}}
            {{--                            <div class="p-1 rounded-full bg-blue-500  ">--}}
            {{--                               <x-icons.water  class="h-10 w-10 text-white" />--}}
            {{--                            </div>--}}
            {{--                            <div class="mx-5">--}}
            {{--                                    <div class="text-sm m-0">--}}
            {{--                                                تاریخ:--}}
            {{--                                         <p class="inline-block" style="direction: ltr;margin: 0px;">--}}
            {{--                                           {{ verta()->format('Y/m/d H:m') }}--}}
            {{--            </p>--}}
            {{--       </div>--}}
            {{--           <div class="text-sm m-0">--}}
            {{--               هفته:--}}
            {{--{{ farmersWeek() }}--}}
            {{--            </div>--}}
            {{--        </div>--}}

            {{-- </div>--}}


            <div class="text-center py-2 border-b border-blue-500">تاریخ آبیاری قبلی:
             <p class="inline-block " style="direction: ltr;margin:0px;">
{{verta($piece->owner->DateAbGhabli)->formatDatetime()}}
            </p>
        </div>

       <div class="text-center py-2 border-b border-blue-500">تاریخ آبیاری بعدی :
           <p class="inline-block" style="direction: ltr;margin:0px;">
{{verta($piece->owner->DateAbBadi)->formatDatetime()}}
            </p>
        </div>

        <div class="text-center py-2 border-b border-blue-500">حجم آبیاری :
{{$this->SumAb($piece->id)}}
            لیتر
    </div>

    <div class="text-center py-2 border-b border-blue-500">حجم آب تبخیر شده :

{{$this->tabkhir($piece->id,$piece->hole_id,$piece->product)}}
            لیتر
    </div>

    <div class="text-center py-2 border-b border-blue-500">نیازآبیاری :
{{\Kavoshgaran\Services\WaterNeedRepository::niazText($piece, date('Y-m-d'))}}
            </div>


            <div class="flex items-center bg-blue-200 px-1  py-1  border-t border-blue-500 rounded-b-lg">
                 <h6 class="font-bold" style="font-size: 11px;">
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

            polygon.bindPopup(bolton);

            polygon.setStyle({fillColor: 'transparent'});

            map.fitBounds(polygon.getBounds());

        } catch (e) {
            console.log(" اطلاعات gps قطعه {{ $piece->Name }} نادرست است");
        }
        @endif

    </script>
    @endif


    </div>

