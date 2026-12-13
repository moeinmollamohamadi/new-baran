<div>

    @push('scripts')

        <link rel="stylesheet" href="{{ asset('leafet_plugins/leaflet.css') }}"/>
        <script src="{{ asset('leafet_plugins/leafet.js') }}"></script>

        <script src='https://api.mapbox.com/mapbox.js/plugins/leaflet-fullscreen/v1.0.1/Leaflet.fullscreen.min.js'></script>
        <link href='https://api.mapbox.com/mapbox.js/plugins/leaflet-fullscreen/v1.0.1/leaflet.fullscreen.css' rel='stylesheet'/>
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
                .bg-yellow-c{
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
                    box-shadow: 0 0 10px rgba(0,0,0,0.4);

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


        <script>

            let kmls = [];
            let polygons = [];
            let circles = [];
            let markers = [];
            let infos = [];
            function createMap(elementId, lat, lon, zoom = 18) {

                var map = L.map(elementId, {
                    fullscreenControl: true,
                    zoomControl: true,
                    maxZoom: 22,
                    minZoom: 5
                }).setView(
                    [parseFloat(lat), parseFloat(lon)],
                    zoom
                );

                L.tileLayer(
                    'https://api.tiles.mapbox.com/v4/{id}/{z}/{x}/{y}.png?access_token={accessToken}',
                    {
                        attribution: '<span>Kavoshgaran</span>',
                        maxZoom: 22,
                        id: 'mapbox.satellite',
                        accessToken: 'pk.eyJ1IjoiYW1pcmlsaWRhbjc4IiwiYSI6ImNqdDBpZDJpOTBoNzczem14dHJteWkxeTEifQ.c6s_pTTmyL6HSnCj-_jNgA'
                    }
                ).addTo(map);

                document.getElementById(elementId)._leaflet_map = map;

                setTimeout(function () {
                    map.invalidateSize();
                }, 300);

                return map;
            }

            function addInfo(map, marker, html) {

                marker.bindPopup(html);

                return marker;
            }
            function addMarker(map, lat, lon, title, icon) {

                var myIcon = L.icon({
                    iconUrl: icon,
                    iconSize: [35, 45],
                    iconAnchor: [17, 45],
                    popupAnchor: [0, -45]
                });

                var marker = L.marker(
                    [parseFloat(lat), parseFloat(lon)],
                    {
                        icon: myIcon
                    }
                ).addTo(map);

                return marker;
            }
            function showMap() {

                let maps = [];
                let places = [];
                let texts = [];

                @foreach($holes as $hole)

                    maps['{{$hole->id}}'] = createMap('map{{$hole->id}}', '{{ $hole->hole->lat }}', '{{ $hole->hole->lon }}', 18);

                places['{{$hole->id}}'] = addMarker(maps['{{$hole->id}}'], '{{ $hole->hole->lat }}', '{{ $hole->hole->lon }}', '{{ $hole->hole->Name }}', '{{$hole->hole->getIcon()}}');

                markers.push(places['{{$hole->id}}']);

                @php($agent=\App\Models\Agenthole::query()->where('hole_id',$hole->hole->id)->first())



                    texts['{{$hole->id}}'] = '<div class="text-center font-bold p-3">';
                texts['{{$hole->id}}'] += '{{ $hole->hole->Name }}';
                {{--texts['{{$hole->id}}']+='<br>';--}}
                        @if(isset($agent))
                    texts['{{$hole->id}}'] += '<br>';
                {{--texts['{{$hole->id}}'] += ' متصدی  {{ $agent->agent->Name_Lname??' ثبت نشده ' }}';--}}
                {{--texts['{{$hole->id}}'] += '<br>';--}}
                {{--texts['{{$hole->id}}'] += ' موبایل {{ $agent->agent->Mobile??'ثبت نشده' }}';--}}
                @endif
                    texts['{{$hole->id}}'] += '<br>';
                texts['{{$hole->id}}'] += 'دما:{{ $hole->hole->LastTemp??'ثبت نشده' }}';
                {{--texts['{{$hole->id}}'] += '<br>';--}}
                {{--texts['{{$hole->id}}'] += '{{ $hole->hole->getIconstate($hole)??'ثبت نشده' }}';--}}
                {{--texts['{{$hole->id}}'] += '</div>';--}}

                infos.push(addInfo(maps['{{$hole->id}}'], places['{{$hole->id}}'], texts['{{$hole->id}}']));

                {{--                    @foreach($hole->hole->pieces as $piece)--}}
                {{--                    @if($piece->field)--}}

                {{--                        places['{{$hole->id}}-{{$piece->id}}'] = addMarker(maps['{{$hole->id}}'], '{{ $piece->location->latitude }}', '{{ $piece->location->longitude }}', '{{ $piece->Name }}', 'http://maps.google.com/mapfiles/kml/shapes/parks.png');--}}

                {{--                        markers.push(places['{{$hole->id}}-{{$piece->id}}']);--}}

                {{--                        polygons.push(addPolygon(maps['{{$hole->id}}'], [--}}
                {{--                            @foreach($piece->field->getGeometries()[0]->getGeometries() as $gps)--}}
                {{--                            createLatLon('{{$gps->latitude}}', '{{$gps->longitude}}'),--}}
                {{--                            @endforeach--}}
                {{--                        ]));--}}

                {{--                        texts['{{$hole->id}}-{{$piece->id}}'] =--}}
                {{--                            'مساحت'+': '+'{{$piece->area}}';--}}

                {{--                        infos.push(addInfo(maps['{{$hole->id}}'], places['{{$hole->id}}-{{$piece->id}}'], texts['{{$hole->id}}-{{$piece->id}}']));--}}

                {{--                    @endif--}}
                {{--                    @endforeach--}}

                @endforeach
            }
            function initializeAllMaps() {

                setTimeout(function () {
                    showMap();

                    // بعد از ساخت همه نقشه‌ها اندازه‌شان را دوباره محاسبه کن
                    setTimeout(function () {

                        document.querySelectorAll('[id^="map"]').forEach(function (element) {

                            if (element._leaflet_map) {
                                element._leaflet_map.invalidateSize();
                            }

                        });

                    }, 500);

                }, 100);
            }


            document.addEventListener('DOMContentLoaded', function () {
                initializeAllMaps();
            });
        </script>

    @endpush

    <div class="mt-4">
        <a
                href="{{url(route('company.dashboard'))}}"
                class="bg-red-600 curser-pointer button-7 z-30 flex justify-center items-center rounded-full  hover:bg-red-800 absolute z-10 left-4 bottom-3 text-white p-2 h-16 w-16 rounded-full active:shadow-lg mouse shadow transition ease-in duration-200 focus:outline-none"
                style="z-index: 999;cursor: pointer;">
            <svg class="w-10 h-10 " xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48"><mask id="ipSBack0"><path fill="#fff" fill-rule="evenodd" stroke="#fff" stroke-linejoin="round" stroke-width="4" d="M44 40.836c-4.893-5.973-9.238-9.362-13.036-10.168c-3.797-.805-7.412-.927-10.846-.365V41L4 23.545L20.118 7v10.167c6.349.05 11.746 2.328 16.192 6.833c4.445 4.505 7.009 10.117 7.69 16.836Z" clip-rule="evenodd"/></mask><path fill="currentColor" d="M0 0h48v48H0z" mask="url(#ipSBack0)"/></svg>

        </a>

        <div class="flex flex-wrap">
            @foreach($holes as $hole)
                <div class="flex-shrink py-2 px-2 w-full sm:w-1/2 lg:w-1/3 xl:w-1/4">
                    <div
                            class="h-full w-full text-center  shadow-c rounded overflow-hidden bg-white"
                    >
                        <div wire:ignore id="map{{ $hole->id }}" class="z-0" style="height: 15rem;">
                            نقشه!
                        </div>


                        <div class="px-3 py-5 grid gap-2 ">
                            <h3 class="text-1xl font-bold">{{ $hole->hole->Name }}</h3>
                            <p class="text-sm text-gray-500">{{ $hole->hole->township->standard_name }}</p>
                            <p class="text-sm text-gray-500" style="direction: ltr">
                                [{{$hole->hole->lat}}, {{$hole->hole->lon}}]
                            </p>

                            <div class="flex items-center justify-center">
                                @if(!$hole->is_active)
                                    <button @click="showModal('accept-modal-{{ $hole->id }}')" class="eleven text-xs button p-2 ml-1 text-xs  bg-green-c mb-1" data-bs-toggle="پذیرش ایستگاه جدید" title="پذیرش ایستگاه جدید" href="{{ route('company.export-hole', $hole->hole) }}" >
                                        پذیرش
                                    </button>

{{--                                    <x-tailwind-btn.link-btn--}}
{{--                                            @click="showModal('accept-modal-{{ $hole->id }}')"--}}
{{--                                            color="green"--}}
{{--                                            class="p-1 ml-2 pointer">--}}
{{--                                        پذیرش--}}
{{--                                    </x-tailwind-btn.link-btn>--}}
                                    {{--                                @else--}}
                                    {{--                                    <x-tailwind-btn.btn--}}
                                    {{--                                        color="green"--}}
                                    {{--                                        class="p-1 ml-2"--}}
                                    {{--                                        disabled--}}
                                    {{--                                    >--}}
                                    {{--                                        پذیرفته شده--}}
                                    {{--                                    </x-tailwind-btn.btn>--}}
                                @endif
{{--                                <x-tailwind-btn.link-btn--}}
{{--                                        href="{{ route('company.weather-hole', $hole->hole) }}"--}}
{{--                                        color="purple"--}}
{{--                                        class="p-1 ml-2"--}}
{{--                                        tooltip="هوشمندسازی باغات">--}}
{{--                                    <x-icons.weather class="w-4 h-4"></x-icons.weather>--}}
{{--                                </x-tailwind-btn.link-btn>--}}
                                    <a class="eleven text-xs button p-2 ml-1 text-xs  bg-blue-c mb-1" data-bs-toggle="هواشناسی تخصصی " title="هواشناسی تخصصی " href="{{ route('company.weather-hole', $hole->hole) }}" >
                                        <x-icons.weather class="w-4 h-4"></x-icons.weather>
                                    </a>
                                    <a class="eleven text-xs button p-2 ml-1 text-xs  bg-yellow-c mb-1" data-bs-toggle="هوشمندسازی " title="هوشمندسازی "  href="{{ route('company.details-hole', $hole->hole) }}" >
                                        <x-icons.map class="w-4 h-4"></x-icons.map>
                                    </a>
                                    <a class="eleven text-xs button p-2 ml-1 text-xs  bg-gray-600 mb-1" data-bs-toggle="ذخیره داده ها" title="ذخیره داده ها" href="{{ route('company.export-hole', $hole->hole) }}" >
                                        <x-icons.export class="w-4 h-4"></x-icons.export>
                                    </a>

{{--                                    <x-tailwind-btn.link-btn--}}
{{--                                        href="{{ route('company.details-hole', $hole->hole) }}"--}}
{{--                                        color="pink"--}}
{{--                                        class="p-1 ml-2"--}}
{{--                                        tooltip="هواشناسی تخصصی"--}}

{{--                                >--}}
{{--                                    <x-icons.map class="w-4 h-4"></x-icons.map>--}}
{{--                                </x-tailwind-btn.link-btn>--}}
{{--                                <x-tailwind-btn.link-btn--}}
{{--                                        href="{{ route('company.export-hole', $hole->hole) }}"--}}
{{--                                        color="blue"--}}
{{--                                        tooltip="ذخیره داده ها"--}}
{{--                                        class="p-1">--}}
{{--                                    <x-icons.export class="w-4 h-4"></x-icons.export>--}}
{{--                                </x-tailwind-btn.link-btn>--}}
                            </div>
                            <div>
                                <x-global.modal id="accept-modal-{{ $hole->id }}" class="w-auto sm:w-1/2 lg:w-1/3 m-4">
                                    <div class="grid gap-4">
                                        <h3 class="text-1xl font-bold">تایید پذیرش</h3>
                                        <p>آیا از پذیرش چاه <span class="text-red-500">{{ $hole->hole->Name }}</span>
                                            مطمعن هستید؟</p>
                                        <p class="text-red-500">{{ $hole->text }}</p>
                                        <div>
                                            <button
                                                    class="inline text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                                                    @click="hideModal('accept-modal-{{ $hole->id }}')">انصراف
                                            </button>
                                            <button
                                                    class="inline text-green-500 hover:bg-green-200 text-center rounded p-2"
                                                    @click="hideModal('accept-modal-{{ $hole->id }}')"
                                                    wire:click="accept({{ $hole->id }})">پذیرش
                                            </button>
                                        </div>
                                    </div>
                                </x-global.modal>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

{{--    <div class="mt-2">{{ $holes->links() }}</div>--}}
</div>
