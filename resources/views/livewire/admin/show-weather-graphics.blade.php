<div>
    @push('head')
        <link rel="stylesheet" href="{{ asset('leafet_plugins/leaflet.css') }}"/>
        <link rel="stylesheet" href="{{url('leafet_plugins/Leaflet.BigImage.css')}}">
        {{--        <script src='https://api.mapbox.com/mapbox.js/plugins/leaflet-fullscreen/v1.0.1/Leaflet.fullscreen.min.js'></script>--}}
        <style>
            .bg-green-c {
                background: #20bb1b;
            }

            .bg-blue-c {
                background: #00cbef;
            }

            .bg-yellow-c {
                background: #00d0a6;
            }

            .bg-red-c {
                background: #d20000;
            }

            .eleven:hover {
                box-shadow: 0 0px 0px #bababa, inset 0 0 10px #bababa;
            }

            .eleven {
                color: #383b3a;
                border-radius: 5px;
                box-shadow: 0 3px 5px #636363, inset 0 0 0px #636363;
                transition: transform 2000ms;

            }

            .button {
                font-weight: 500;
                color: #daffd8;
                cursor: pointer;
                border: none;
            }
        </style>

    @endpush

    @push('scripts')
        <script src="{{ asset('leafet_plugins/leafet.js') }}"></script>


        <script src="{{url('leafet_plugins/Leaflet.BigImage.js')}}"></script>
        {{--            <script src="https://iosphere.github.io/Leaflet.hotline/dist/leaflet.hotline.js"></script>--}}
        {{--            <script src="https://iosphere.github.io/Leaflet.hotline/demo/js/coords.js"></script>--}}
        {{--            <script>--}}
        {{--                var map = L.map('mapid', {--}}
        {{--                    fullscreenControl: true,--}}
        {{--                    maxZoom: 18--}}
        {{--                }).setView([30, 30], 10);--}}

        {{--                L.tileLayer('https://api.tiles.mapbox.com/v4/{id}/{z}/{x}/{y}.png?access_token={accessToken}', {--}}
        {{--                    attribution: '<span>Kavoshgaran</span>',--}}
        {{--                    maxZoom: 18,--}}
        {{--                    // id: 'mapbox/streets-v11',--}}
        {{--                    id: 'mapbox.satellite',--}}
        {{--                    accessToken: 'pk.eyJ1IjoiYW1pcmlsaWRhbjc4IiwiYSI6ImNqdDBpZDJpOTBoNzczem14dHJteWkxeTEifQ.c6s_pTTmyL6HSnCj-_jNgA'--}}
        {{--                }).addTo(map);--}}
        {{--                var latlngs = [@if(isset($piece->field))@foreach( $piece->field->getGeometries()[0]->getGeometries() as $point) [{{ $point->latitude }}, {{ $point->longitude }}], @endforeach @endif];--}}


        {{--                var hotlineLayer = L.hotline(latlngs, {--}}
        {{--                    min: 100,--}}
        {{--                    max: 500,--}}
        {{--                    palette: {--}}
        {{--                        0.0: '#008800',--}}
        {{--                        0.5: '#ff0000',--}}
        {{--                        1.0: '#ffffff'--}}
        {{--                    },--}}
        {{--                    weight: 5,--}}
        {{--                    // outlineColor: '#000000',--}}
        {{--                    // outlineWidth: 1--}}
        {{--                });--}}
        {{--                var bounds = hotlineLayer.getBounds();--}}

        {{--                map.fitBounds(bounds);--}}
        {{--                hotlineLayer.addTo(map);--}}


        {{--            </script>--}}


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
            @php($piece_fields=$piece->field->getGeometries()[0]->getGeometries()->sort())

            var latlngs = [
                    @if(isset($piece->field))
                    @foreach( $piece->field->getGeometries()[0]->getGeometries() as $key =>  $point)
                [{{ $point->latitude }}, {{ $point->longitude }}],
                @endforeach
                @endif];

            {{--                            @foreach( $piece->field->getGeometries()[0]->getGeometries() as $key =>  $po)--}}
            {{--                        {{dd($po  ,   $piece->field->getGeometries()[0]->getGeometries()->pluck('latitude')->min())}}--}}
            {{--                            @endforeach--}}

            {{--                                {{dd($piece->field->getGeometries()[0]->getGeometries()->sort())}}--}}
            {{--           {{
            $piece->field->getGeometries()[0]->getGeometries()->pluck('latitude')->min())}}--}}

            @php($count=100/($key))


            let polygon = L.polygon([latlngs], {
                fillColor: 'url(#stripes)',
                color: 'rgb(4,141,0)',
                fillOpacity: 1
            }).addTo(map);
            map.fitBounds(polygon.getBounds());

            @if($filter==1)
            let fillPalette = [
                @foreach( $piece_fields as $key =>  $po)
                        @if($key==8)
                    '#f3ea008a',
                @else
                    '{{$piece->GetTempColor($po->latitude, $po->longitude)}}',
                @endif
                @endforeach


                //  '#3b82f680',
                //  '#3b82f680',
                //  '#3b82f680',
                //  '#3b82f680',
                // '#27a62499',
                // '#f3ea008a' ,
                // '#de00149e',
                // '#de00149e',
                // '#de00149e',
                // '#de00149e',
                // '#de00149e',
                // '#de00149e',
            ];

            let gradientString = `<linearGradient id="stripes" >` +
                    @for($i=0 ; $i<=100 ; $i+=$count)
                        +`<stop offset={{$i}}% stop-color=${fillPalette[{{$i?($i/$count)-1:0}}]} />`
                + `<stop offset={{$i}}% stop-color=${fillPalette[{{$i?($i/$count)-1:0}}]} />`
                    @endfor
                + `</linearGradient>`;

            @foreach( $piece_fields as $key =>  $po)
            L.circle([{{ $po->latitude }}, {{ $po->longitude }}],

                {
                    radius: 5,
                    stroke: true,
                    color: fillPalette[{{$key}}],
                    weight: 1,
                    opacity: 0.4,
                    fill: true,
                    fillOpacity: 1,

                }
            ).addTo(map);
            @endforeach

            let svg = document.getElementsByTagName('svg')[0];
            let svgDefs = document.createElementNS("http://www.w3.org/2000/svg", 'defs');
            svgDefs.insertAdjacentHTML('afterbegin', gradientString);
            svg.appendChild(svgDefs);


            @elseif($filter==2)

            @elseif($filter==3)

            @elseif($filter==4)

            @else

            @endif

            L.control.bigImage({position: 'topright'}).addTo(map);
        </script>

        {{--            <script>--}}


        {{--                var map = L.map('mapid', {--}}
        {{--                    fullscreenControl: true,--}}
        {{--                    maxZoom: 18--}}
        {{--                }).setView([30, 30], 10);--}}

        {{--                L.tileLayer('https://api.tiles.mapbox.com/v4/{id}/{z}/{x}/{y}.png?access_token={accessToken}', {--}}
        {{--                    attribution: '<span>Kavoshgaran</span>',--}}
        {{--                    maxZoom: 18,--}}
        {{--                    // id: 'mapbox/streets-v11',--}}
        {{--                    id: 'mapbox.satellite',--}}
        {{--                    accessToken: 'pk.eyJ1IjoiYW1pcmlsaWRhbjc4IiwiYSI6ImNqdDBpZDJpOTBoNzczem14dHJteWkxeTEifQ.c6s_pTTmyL6HSnCj-_jNgA'--}}
        {{--                }).addTo(map);--}}



        {{--                @if($piece)--}}
        {{--                // create a red polygon from an array of LatLng points--}}

        {{--                try {--}}

        {{--                    var latlngs = [--}}
        {{--                            @if(isset($piece->field))--}}
        {{--                        @foreach( $piece->field->getGeometries()[0]->getGeometries() as $key =>  $point) [{{ $point->latitude }}, {{ $point->longitude }}],--}}
        {{--                        @endforeach--}}
        {{--                        @endif];--}}

        {{--                    var polygon = L.polygon(latlngs, {color: '#3b82f680'}).addTo(map);--}}



        {{--                @foreach( $piece->field->getGeometries()[0]->getGeometries() as $key =>  $point)--}}
        {{--                    L.circle([{{ $point->latitude }}, {{ $point->longitude }}],--}}
        {{--                        {--}}
        {{--                            radius: 5,--}}
        {{--                            stroke: true,--}}
        {{--                            color: '#f3ea00',--}}
        {{--                            weight: 1,--}}
        {{--                            opacity: 0.4,--}}
        {{--                            fill: true,--}}
        {{--                            fillOpacity: 1,--}}

        {{--                        }--}}
        {{--                    ).addTo(map);--}}
        {{--                    @endforeach--}}


        {{--                    map.fitBounds(polygon.getBounds());--}}

        {{--                } catch (e) {--}}
        {{--                    console.log(" اطلاعات gps قطعه {{ $piece->Name }} نادرست است");--}}
        {{--                }--}}
        {{--                @endif--}}

        {{--            </script>--}}

    @endpush

    <div class="w-full text-right px-2">
        <div class="lg:flex justify-content-start gap-4">
            <select wire:loading.class="bg-gray-100" wire:target="piece_id" wire:model="piece_id"
                    class="w-full mb-1 rounded-lg shadow overflow-hidden bg-white md:w-1/3 border-0 text-gray-600 font-medium">

                @foreach($pieces as $pie)
                    <option value="{{ $pie->id }}">
                        {{ $pie->Name }}- چاه {{ $pie->hole->Name }}

                    </option>
                @endforeach

            </select>
        </div>


    </div>
    <div class="w-full p-2 my-1 text-center font-bold text-blue-600 bg-blue-100 border border-blue-700">
        <p>
            نمایش گرافیکی
            @if($filter==1)
                دما
            @elseif($filter==2)
                رطوبت
            @elseif($filter==3)
                سرعت باد
            @elseif($filter==4)
                ابرناکی
            @else
                نامشخص
            @endif

            باغ
            {{ $piece->Name }}- چاه {{ $piece->hole->Name }}
        </p>
    </div>
    @if($filter!=1)
        <div class="w-full p-2 my-1 text-center font-bold text-red-600 bg-red-100 border border-red-700">
            <p>
                باعرض پوزش این قسمت در دست تدوین میباشد.
            </p>
        </div>

    @endif

    <div class="text-center rounded-b-md" id="mapid" style="font-family: Vazir;height: 65vh;">
        <ul class=" absolute " style="z-index: 999;left: 10px;bottom: 10px;">
            <li class="eleven button px-4 text-sm py-2 bg-green-c m-1">
                <a wire:click="Filter(1)">
                    <span class="text-white">دما</span>
                </a>

            </li>
            <li class="eleven button px-4 text-sm py-2 bg-blue-c m-1">
                <a wire:click="Filter(2)">
                    <span class="text-white  ">رطوبت </span>
                </a>

            </li>
            <li class="eleven button px-4 text-sm py-2 bg-yellow-c m-1">
                <a wire:click="Filter(3)">
                    <span class="text-white ">سرعت باد</span>
                </a>

            </li>
            <li class="eleven button px-4 text-sm py-2 bg-red-c m-1">
                <a wire:click="Filter(4)">
                    <span class="text-white">ابرناکی</span>
                </a>

            </li>
        </ul>
        @if($filter==1)
            <div class=" absolute " style="z-index: 999;right: 10px;bottom: 10px;">
                <div class="bg-white rounded-lg p-3">
                    <div class="flex justify-start items-center">
                        <div style="width: 20px;height: 30px;background: #3b82f680"></div>
                        <div class="mr-2 mb-3">دمای زیر صفر</div>
                    </div>
                    <div class="flex justify-start items-center">
                        <div style="width: 20px;height: 30px;background: #27a624"></div>
                        <div class="mr-2 mb-3">دمای صفر تا ده</div>
                    </div>
                    <div class="flex justify-start items-center">
                        <div style="width: 20px;height: 30px;background: #f3ea00"></div>
                        <div class="mr-2 mb-3">دمای ده تا 25</div>
                    </div>
                    <div class="flex justify-start items-center">
                        <div style="width: 20px;height: 30px;background: #de0014"></div>
                        <div class="mr-2 mb-3">دمای بیشتر از 25</div>
                    </div>
                </div>
            </div>
        @elseif($filter==2)
            رطوبت
        @elseif($filter==3)
            سرعت باد
        @elseif($filter==4)
            ابرناکی
        @else
            نامشخص
        @endif

    </div>


</div>
