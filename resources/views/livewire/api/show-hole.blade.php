<div>

    @push('head')
        <style>


            .bg-orange-c {
                background: #ff5100;
            }

            .bg-blue-c {
                background: #007bff;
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
        <style>
            .shadow-c {
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.4);
            }

        </style>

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

        <link rel="stylesheet" href="{{ asset('leafet_plugins/leaflet.css') }}"/>
        <script src="{{ asset('leafet_plugins/leafet.js') }}"></script>

        <script src='https://api.mapbox.com/mapbox.js/plugins/leaflet-fullscreen/v1.0.1/Leaflet.fullscreen.min.js'></script>
        <link href='https://api.mapbox.com/mapbox.js/plugins/leaflet-fullscreen/v1.0.1/leaflet.fullscreen.css'
              rel='stylesheet'/>

        <link rel="stylesheet" href="https://unpkg.com/leaflet-search@2.3.7/dist/leaflet-search.src.css"/>
        <script src="https://unpkg.com/leaflet-search@2.3.7/dist/leaflet-search.src.js"></script>

    @endpush

    @push('scripts')

        <script>

            document.addEventListener("DOMContentLoaded", function () {


                var map = L.map('map{{ $hole->id }}', {
                    fullscreenControl: true,
                    maxZoom: 50,

                }).setView([30, 30], 10);


                // L.tileLayer('https://api.tiles.mapbox.com/v4/{id}/{z}/{x}/{y}.png?access_token={accessToken}', {
                //     attribution: '<span>Kavoshgaran</span>',
                //     maxZoom: 30,
                //
                //     // id: 'mapbox/streets-v11',
                //     id: 'mapbox.satellite',
                //     accessToken: 'pk.eyJ1IjoiYW1pcmlsaWRhbjc4IiwiYSI6ImNqdDBpZDJpOTBoNzczem14dHJteWkxeTEifQ.c6s_pTTmyL6HSnCj-_jNgA'
                // }).addTo(map);
                // L.tileLayer('https://api.mapbox.com/styles/v1/{id}/tiles/{z}/{x}/{y}?access_token={accessToken}', {
                //     attribution: 'Map data © OpenStreetMap contributors, Imagery © Mapbox',
                //     maxZoom: 20,
                //     tileSize: 512,
                //     zoomOffset: -1,
                //     id: 'mapbox/satellite-v9',
                //     accessToken: 'pk.eyJ1IjoiYW1pcmlsaWRhbjc4IiwiYSI6ImNqdDBpZDJpOTBoNzczem14dHJteWkxeTEifQ.c6s_pTTmyL6HSnCj-_jNgA'
                // }).addTo(map);
                // L.tileLayer('https://api.mapbox.com/styles/v1/{id}/tiles/{z}/{x}/{y}?access_token={accessToken}', {
                //     attribution: 'Map data © OpenStreetMap contributors, Imagery © Mapbox',
                //     maxZoom: 20,
                //     tileSize: 512,
                //     zoomOffset: -1,
                //     id: 'mapbox/streets-v12',
                //     accessToken: 'pk.eyJ1IjoiYW1pcmlsaWRhbjc4IiwiYSI6ImNqdDBpZDJpOTBoNzczem14dHJteWkxeTEifQ.c6s_pTTmyL6HSnCj-_jNgA'
                // }).addTo(map);


                // L.tileLayer('https://api.mapbox.com/styles/v1/{id}/tiles/{z}/{x}/{y}?access_token={accessToken}', {
                //     attribution: 'Map data © OpenStreetMap contributors, Imagery © Mapbox',
                //     maxZoom: 20,
                //     tileSize: 512,
                //     zoomOffset: -1,
                //     id:'mapbox/satellite-streets-v12',
                //     accessToken: 'pk.eyJ1IjoiYW1pcmlsaWRhbjc4IiwiYSI6ImNqdDBpZDJpOTBoNzczem14dHJteWkxeTEifQ.c6s_pTTmyL6HSnCj-_jNgA'
                // }).addTo(map);
                L.tileLayer('https://api.mapbox.com/styles/v1/{id}/tiles/{z}/{x}/{y}?access_token={accessToken}', {
                    attribution: '<span>Kavoshgaran</span>',
                    maxZoom: 30,
                    tileSize: 512,
                    zoomOffset: -1,
                    id: 'mapbox/satellite-streets-v12',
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
                    color: 'red',
                    fillColor: 'none',
                    fillOpacity: 0,
                    radius: 1500
                }).addTo(map);

                var myIcon = L.icon({
                    iconUrl: '{{ $hole->device->getIcon() }}',
                    iconSize: [44, 44],
                    iconAnchor: [22, 22],
                    popupAnchor: [-3, -76],
                    shadowSize: [68, 95],
                    shadowAnchor: [22, 94]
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

                    var myIcon{{$piece->id}} = L.divIcon({
                        className: '', // کلاس‌های پیش‌فرض را حذف می‌کند
                        html: `<div style="width: 44px; height: 44px; display: flex; align-items: center; justify-content: center;">
               <svg class="text-blue-900 w-16 h-16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path fill="currentColor" d="M2.605 17.033v2.239l12.497 2.776l-.022-2.451zm12.826 2.501l.023 2.495l5.905-4.323l-.016-1.832zm5.912-3.747l-.032-3.691l-5.92 3.059l.015 1.653l5.854-3.218l.042.077l-5.895 3.241l.023 2.523l5.906-3.655zm-8.219-4.001v-.94l7.244 1.342l.509-.264l-7.753-1.436v-2.93h-.882v2.767l-.883-.164v-2.6h-.883V10l-2-.371v-.018l-5.5 2.877l.557.106l4.593-2.4l.01.923l-3.324 1.718l10.475 1.977l3.82-1.973zm-1.765-.311v-.956l.883.163v.951l-.883-.155zm0 .289l.05.031a.8.8 0 0 0 .287.118a1.1 1.1 0 0 0 .546 0v.606q-.028-.013-.063-.026a.87.87 0 0 0-.568-.005a2 2 0 0 1-.252.049v-.179a2 2 0 0 0 .206-.042a1.04 1.04 0 0 1 .675.012v-.239a1.3 1.3 0 0 1-.587-.006a1 1 0 0 1-.294-.114zm-2.541-1.716l1.658.307v.965l-1.658-.292Zm-.575 1.18h.006a.7.7 0 0 1 .618.043a1.2 1.2 0 0 0 .213.089a.7.7 0 0 0 .22.036a2 2 0 0 1 .227.025a1.1 1.1 0 0 1 .411.164a.7.7 0 0 0 .266.116a.64.64 0 0 0 .272.01v.177a.8.8 0 0 1-.313-.017a.9.9 0 0 1-.316-.138a.9.9 0 0 0-.353-.14a1 1 0 0 0-.2-.022a.8.8 0 0 1-.266-.044a1.5 1.5 0 0 1-.238-.1a.6.6 0 0 0-.226-.076a.6.6 0 0 0-.245.035a.09.09 0 0 1-.115-.045a.08.08 0 0 1 .039-.113m-.743.422a.7.7 0 0 1 .617.044a1.5 1.5 0 0 0 .214.089a.7.7 0 0 0 .219.036a1.3 1.3 0 0 1 .227.025a1.1 1.1 0 0 1 .412.163a.8.8 0 0 0 .263.116a.7.7 0 0 0 .376-.011a1.2 1.2 0 0 1 .465-.028a1 1 0 0 1 .179.04v.189a.7.7 0 0 0-.205-.056a1 1 0 0 0-.4.026a.9.9 0 0 1-.456.01a.9.9 0 0 1-.316-.137a.9.9 0 0 0-.352-.141a1.3 1.3 0 0 0-.2-.021a.9.9 0 0 1-.265-.045a1.4 1.4 0 0 1-.239-.1a.6.6 0 0 0-.224-.074a.6.6 0 0 0-.245.035a.1.1 0 0 1-.116-.049a.083.083 0 0 1 .046-.111m-.823.373h.008a.8.8 0 0 1 .33-.049a.7.7 0 0 1 .287.092a1.3 1.3 0 0 0 .214.089a.7.7 0 0 0 .219.036a1.3 1.3 0 0 1 .227.025a1.1 1.1 0 0 1 .412.164a.8.8 0 0 0 .263.116a.7.7 0 0 0 .376-.011a1.1 1.1 0 0 1 .462-.033a.8.8 0 0 1 .367.133a.8.8 0 0 0 .288.122a1 1 0 0 0 .347.029v.18a1.2 1.2 0 0 1-.386-.034a1 1 0 0 1-.339-.143a.65.65 0 0 0-.3-.109a1 1 0 0 0-.4.026a.87.87 0 0 1-.456.011a1 1 0 0 1-.316-.138a.9.9 0 0 0-.352-.14a1 1 0 0 0-.2-.022a.9.9 0 0 1-.265-.044a1.6 1.6 0 0 1-.239-.1a.6.6 0 0 0-.224-.078a.6.6 0 0 0-.245.035a.093.093 0 0 1-.116-.048a.08.08 0 0 1 .037-.109Zm8.908 2.369l-.007.01a.08.08 0 0 1-.11.018a.7.7 0 0 0-.276-.1a1.7 1.7 0 0 0-.358.025l-.178.022a.65.65 0 0 1-.315 0a.34.34 0 0 1-.136-.091a.7.7 0 0 0-.138-.1a.8.8 0 0 0-.428-.128a2 2 0 0 0-.235.048c-.086.021-.147.039-.2.053a.37.37 0 0 1-.245.022a.3.3 0 0 1-.164-.147a1 1 0 0 0-.076-.106a.84.84 0 0 0-.514-.224a.5.5 0 0 0-.251.022a1 1 0 0 1-.336.042a1.8 1.8 0 0 1-.624-.145a1.5 1.5 0 0 1-.355-.179a1 1 0 0 0-.189-.1a.87.87 0 0 0-.567 0a1.4 1.4 0 0 1-.7.02a1 1 0 0 1-.339-.143a.64.64 0 0 0-.3-.109a1 1 0 0 0-.4.026a.87.87 0 0 1-.456.011A1 1 0 0 1 7.371 13a.9.9 0 0 0-.352-.14a1 1 0 0 0-.2-.022a.8.8 0 0 1-.266-.044a1.6 1.6 0 0 1-.239-.1a.53.53 0 0 0-.469-.04a.093.093 0 0 1-.115-.048a.08.08 0 0 1 .035-.109h.01a.8.8 0 0 1 .33-.049a.7.7 0 0 1 .287.092a1.3 1.3 0 0 0 .214.089a.7.7 0 0 0 .219.036a1.3 1.3 0 0 1 .227.025a1.1 1.1 0 0 1 .412.164a.8.8 0 0 0 .263.116a.7.7 0 0 0 .376-.011a1.1 1.1 0 0 1 .465-.029a.8.8 0 0 1 .367.133a.8.8 0 0 0 .288.122a1.2 1.2 0 0 0 .621-.02a1.03 1.03 0 0 1 .632 0h.044a1 1 0 0 1 .219.115a1.4 1.4 0 0 0 .321.161a1.6 1.6 0 0 0 .567.134a.8.8 0 0 0 .277-.028a.7.7 0 0 1 .32-.027a1 1 0 0 1 .624.282a1 1 0 0 1 .1.131c.032.052.041.064.069.073s.046 0 .141-.023q.072-.022.2-.055a2 2 0 0 1 .272-.053a.97.97 0 0 1 .514.15a.8.8 0 0 1 .17.122a.2.2 0 0 0 .08.049c.05.015.073.013.24-.008l.18-.021a2 2 0 0 1 .4-.026a.9.9 0 0 1 .349.131a.08.08 0 0 1 .026.112zm.9-.473l-.007.01a.08.08 0 0 1-.11.018a.7.7 0 0 0-.276-.1a1.7 1.7 0 0 0-.358.025l-.178.022a.65.65 0 0 1-.315 0a.33.33 0 0 1-.145-.086a.7.7 0 0 0-.138-.1a.8.8 0 0 0-.423-.129a2 2 0 0 0-.235.049c-.086.02-.147.038-.2.053a.4.4 0 0 1-.245.021a.3.3 0 0 1-.148-.154a1 1 0 0 0-.076-.106a.84.84 0 0 0-.517-.225a.5.5 0 0 0-.251.022a1 1 0 0 1-.336.042a1.8 1.8 0 0 1-.624-.145a1.5 1.5 0 0 1-.355-.179a.8.8 0 0 0-.186-.1v-.184l.06.021a1 1 0 0 1 .224.117a1.4 1.4 0 0 0 .321.161a2 2 0 0 0 .278.092l.87-.021h.011a1 1 0 0 1 .624.282a1 1 0 0 1 .1.131c.032.052.041.064.069.073s.046 0 .14-.023q.073-.022.2-.055a2 2 0 0 1 .272-.053a.97.97 0 0 1 .514.15a.8.8 0 0 1 .17.122a.2.2 0 0 0 .08.049c.05.015.073.013.24-.008l.18-.021a2 2 0 0 1 .4-.026a.9.9 0 0 1 .349.131a.08.08 0 0 1 .026.112zm.827-.369l-.007.009a.08.08 0 0 1-.11.019a.7.7 0 0 0-.276-.1a1.7 1.7 0 0 0-.358.026l-.178.021a.65.65 0 0 1-.316 0a.33.33 0 0 1-.144-.087a.7.7 0 0 0-.138-.1a.8.8 0 0 0-.423-.128a2 2 0 0 0-.235.048c-.086.021-.147.039-.2.053a.37.37 0 0 1-.245.021a.3.3 0 0 1-.164-.147a1 1 0 0 0-.077-.105a.84.84 0 0 0-.516-.226a.55.55 0 0 0-.251.022a1 1 0 0 1-.336.042a1.4 1.4 0 0 1-.211-.022v-.181a1.3 1.3 0 0 0 .223.027a.8.8 0 0 0 .284-.036a.7.7 0 0 1 .32-.027a1 1 0 0 1 .624.281a1 1 0 0 1 .1.132c.032.051.041.063.069.072s.046 0 .14-.023l.2-.055a1.6 1.6 0 0 1 .271-.053a.97.97 0 0 1 .515.151a.8.8 0 0 1 .17.121a.16.16 0 0 0 .08.049c.05.016.073.014.24-.007l.179-.022a2 2 0 0 1 .4-.025a.9.9 0 0 1 .349.13a.084.084 0 0 1 .024.115zm.746-.416a.083.083 0 0 1-.111.018a.7.7 0 0 0-.275-.1a1.7 1.7 0 0 0-.359.025l-.177.022a.65.65 0 0 1-.316 0a.33.33 0 0 1-.144-.086a.7.7 0 0 0-.138-.1a.8.8 0 0 0-.423-.128a2 2 0 0 0-.235.048c-.086.02-.148.038-.2.053a.36.36 0 0 1-.245.021a.28.28 0 0 1-.163-.147a1 1 0 0 0-.077-.105a.83.83 0 0 0-.516-.226a.5.5 0 0 0-.251.022a1 1 0 0 1-.337.042a1.8 1.8 0 0 1-.623-.145a1.5 1.5 0 0 1-.341-.17v-.211q.045.027.086.054a1.4 1.4 0 0 0 .321.162a1.7 1.7 0 0 0 .568.133a.8.8 0 0 0 .283-.036a.7.7 0 0 1 .321-.026a1 1 0 0 1 .624.281a1 1 0 0 1 .1.131c.032.052.042.064.069.073s.046 0 .141-.023q.072-.022.2-.055a1.6 1.6 0 0 1 .271-.053a1 1 0 0 1 .515.15a1 1 0 0 1 .17.122a.16.16 0 0 0 .08.049c.049.016.072.014.24-.007l.179-.022a1.7 1.7 0 0 1 .4-.025a.84.84 0 0 1 .348.13a.084.084 0 0 1 .025.115v.005zm-3.016 2.033L2.667 12.851l-.062 1.613l12.442 2.422ZM9.677 6.73a.78.78 0 0 0 .729.475h2.658a.78.78 0 0 0 .73-.475l.514-1.29a.7.7 0 0 0 .049-.257v-2.4a.757.757 0 0 0-.777-.735H9.892a.755.755 0 0 0-.778.731v2.4a.7.7 0 0 0 .049.257zm2.058-4.1a1.946 1.946 0 0 1 1.893 1.993h-1.641l-.765-1.034a.234.234 0 0 0-.312-.053a.2.2 0 0 0-.069.275l.013.018l.588.794h-1.6a1.946 1.946 0 0 1 1.893-1.99zm3.325 14.824l-.011-.478l-12.444-2.422v2.389l12.474 2.565zm6.329.459l.006.002v-.005Z"/></svg>
          </div>`,
                        iconSize: [44, 44],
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

                    {{--                    @if($hole->id==2172)--}}
                    {{--                    --}}{{--                @if($piece->id==845&&$piece->id==742&&$piece->id==713&&$piece->id==845&&$piece->id==684&&$piece->id==677)--}}
                    {{--                        <?php--}}
                    {{--                        $fillColor = 'rgba(0,0,140,0.9)';--}}
                    {{--                        ?>--}}
                    {{--                    --}}{{--                @endif--}}

                    {{--                    @else--}}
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
  //                            \App\Models\TaskUser::query()
  //                                ->where('piece_id',$piece->id)
  //                                ->where('done_at',1)
  //                                ->where('user_id',\Kavoshgaran\Session\SessionManager::getOwnerId())
  //                                ->orderBy('do_date', 'desc')
  //                                ->first()


{{--                           $task_user= \App\Models\TaskUser::query()->first()--}}
{{--                                ->where('user_id',\Kavoshgaran\Session\SessionManager::getOwnerId())--}}
{{--                                ->first()--}}


{{--                            )--}}
{{--                --}}

{{--                    @if($task_user)--}}
{{--                    @php($task= $task_user->GetTask($task_user->id))--}}
{{--                    @endif--}}

            )
                    @if(isset($air))
                    var bolton = `

            @php($current= $hole->ForecastCurrent_weatherApi(now()->toDateTimeImmutable()))
                    {{--                <?php--}}
                    {{--                $min_temp = $obj['daily'][0]['temp']['min'];--}}
                    {{--                $max_temp = $obj['daily'][0]['temp']['max'];--}}

                    {{--                if (isset($min_temp) && isset($max_temp)) {--}}
                    {{--                    if ($hole->LastTemp < $min_temp) {--}}
                    {{--                        $min_temp = $hole->LastTemp - 1;--}}
                    {{--                    } elseif ($hole->LastTemp > $max_temp) {--}}
                    {{--                        $max_temp = $hole->LastTemp + 1;--}}
                    {{--                    }--}}
                    {{--                }--}}

                    {{--                ?>--}}

                    <div class="bg-white text-center text-sm border rounded-md text-blue-500" style="font-family: Vazir;font-size: 18px;">

                            <div class="flex justify-center p-3 text-blue-500 items-center font-bold border-b border-gray-500">
                            هواشناسی
                            </div>


        </div>


        <div class="py-1 px-3 m-1 rounded  text-gray-500 " >
        <div class="flex justify-center items-center ">
                                    <p class="text-center font-bold text-yellow-500" style="font-family: Vazir;font-size: 20px;">
                                        <x-icons.weather icon="celsius" class="w-4 h-4 inline" />
                                        <span style="font-family: Vazir;font-size: 25px;">{{ round($hole->LastTemp,1) }}</span>
                                 </p>

                                <x-forecast-icon-open class="h-15 w-15 ">
                                <x-slot name="icon">
{{--                                        {{$obj['current']['weather'][0]['icon']}}--}}
                    </x-slot>
           </x-forecast-icon-open>

        </div>
        <div class="text-center font-bold text-lg" style="font-family: Vazir;font-size: 15px;">
        مجموع بارش:

{{\App\Repository\TempRepository::GetSumRain($hole->id)}}mm
                          </div>

                            <div class="text-center font-bold text-lg" style="font-family: Vazir;font-size: 15px;">رطوبت هوا:
                                % {{ $hole->LastRotobat }}
                    </div>
                      <div class="text-center font-bold text-lg" style="font-family: Vazir;font-size: 15px;">سرعت باد:
{{ $hole->LastWindSpeed }}Km/h
                               </div>
                            <div class="text-center font-bold text-lg" style="font-family: Vazir;font-size: 15px;">مجموع دمای بالای 37 درجه:
                                   {{ \App\Repository\TempRepository::minutesToTimeString( \App\Repository\TempRepository::sumHighTempEmsalInMinutes($hole->id)) }}
                    ساعت
                </div>

                <div class="text-center font-bold text-lg" style="font-family: Vazir;font-size: 15px;">مجموع دمای زیر صفر درجه:
{{ \App\Repository\TempRepository::minutesToTimeString( \App\Repository\TempRepository::getSumTempZirSefrInMinutes($hole->id, mehrEmsalDateTime(), farvardinSaleBaadlDateTime())) }}
                    ساعت
        </div>
        <div class="text-center font-bold text-lg" style="font-family: Vazir;font-size: 15px;">مجموع دمای بین 0 تا 7 درجه:
{{ \App\Repository\TempRepository::minutesToTimeString( \App\Repository\TempRepository::getSumTempSefrTaHaftInMinutes($hole->id, mehrEmsalDateTime(), farvardinSaleBaadlDateTime())) }}
                    ساعت
        </div>

        </div>
        <div class="flex items-center  px-3  py-2  border-t border-gray-500 ">
        <h6 class="text-sm text-gray-500" >
        سال زارعی:
{{ verta()->year }} - {{ verta()->subYear()->year }}
                    </h6>

              </div>


`;
                    @elseif(isset($garden))
                    var bolton = `
                        <div class="text-green-500  text-center text-sm border border-green-500 rounded-md"  style="font-family: Vazir;font-size: 12px;">
                            <div class="flex items-center  px-3 py-3  border-b border-green-500 ">
                                <div class="p-1  ">
                                <svg class="h-10 w-10 text-green-500" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" focusable="false" width="1em" height="1em" style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);" preserveAspectRatio="xMidYMid meet" viewBox="0 0 64 64"><path d="M49.669 15.595C49.212 8.019 42.468 2 34.193 2c-4.92 0-9.297 2.132-12.141 5.448a16.05 16.05 0 0 0-4.229-.571c-8.275 0-14.983 6.229-14.983 13.91c0 2.759.876 5.324 2.368 7.487C3.204 30.736 2 33.792 2 37.116c0 8.115 7.085 14.692 15.824 14.692c3.797 0 7.26-1.264 9.984-3.336c.066.435.127.88.194 1.312c.65 4.244 1.219 8.321.926 12.216l7-.075c-.285-4.349-1.395-8.418-2.517-12.267a13.697 13.697 0 0 0 6.097 1.429c7.087 0 12.84-5.255 13.015-11.796C57.99 37.854 62 33.196 62 27.661c0-6.464-5.462-11.727-12.331-12.066M51.76 36.39l-2.176.572l-.061 2.249c-.131 4.895-4.624 8.876-10.016 8.876c-2.843 0-5.528-1.105-7.438-3.029c-.773-2.71-1.469-5.396-1.912-8.114c1.6-.077 3.158-.272 4.721-.56c2.177-.409 4.314-1.022 6.337-1.896c2.02-.87 3.923-2.008 5.558-3.433a17.04 17.04 0 0 0 3.955-5.006a16.903 16.903 0 0 1-4.275 4.635c-1.695 1.264-3.611 2.217-5.61 2.906c-2.001.691-4.089 1.125-6.194 1.36a33.533 33.533 0 0 1-4.757.195c-.444-3.677-.36-7.413.438-11.088c.882-4.106 2.603-8.089 4.862-11.786c-2.738 3.379-5.041 7.168-6.548 11.331c-.875 2.399-1.447 4.914-1.767 7.467a29.608 29.608 0 0 1-2.152-1.318a24.867 24.867 0 0 1-3.592-2.924c-2.188-2.157-3.928-4.866-4.451-7.952c.184 3.122 1.66 6.118 3.699 8.591a25.828 25.828 0 0 0 3.421 3.428c.92.765 1.86 1.475 2.88 2.133a40.114 40.114 0 0 0-.104 3.684c.029 2.048.199 4.079.433 6.089a24.117 24.117 0 0 1-2.218-.254a21.16 21.16 0 0 1-4.48-1.229c-2.885-1.14-5.489-3.067-7.29-5.643c1.509 2.74 3.961 5.016 6.858 6.515a22.319 22.319 0 0 0 4.583 1.773c.914.239 1.828.433 2.764.573c.02.144.043.283.063.427c-2.436 2.443-5.866 3.847-9.465 3.847C10.753 48.809 5 43.563 5 37.116c0-2.509.876-4.911 2.535-6.947l1.421-1.745l-1.278-1.853c-1.202-1.743-1.837-3.743-1.837-5.784c0-6.016 5.376-10.91 11.983-10.91c1.15 0 2.307.157 3.439.465l1.832.5l1.235-1.441C26.728 6.604 30.323 5 34.193 5c6.634 0 12.116 4.733 12.481 10.775l.161 2.683l2.686.133c5.315.263 9.479 4.246 9.479 9.07c0 4.019-2.978 7.608-7.24 8.729" fill="currentColor"/><rect x="0" y="0" width="64" height="64" fill="rgba(0, 0, 0, 0)" /></svg>
                                </div>
                                <div class="mx-2">
                                        <div class="text-lg m-0 font-bold">
                                        پرونده الکترونیکی باغ
                                        </div>

                             </div>
                             </div>



    <p class="text-center  font-bold"  style="font-family: Vazir;font-size: 15px;">نام قطعه:{{$piece->Name}}</p>
                            <p class="text-center  font-bold" style="font-family: Vazir;font-size: 15px;">مرحله رشد:{{$piece->level['title'] ?? 'مرحله یافت نشد!' }}</p>
                <p class="text-center font-bold" style="font-family: Vazir;font-size: 15px;">جنس خاک:{{$piece->soil_name}}</p>
                            <p class="text-center font-bold" style="font-family: Vazir;font-size: 15px;">نوع محصول:{{$piece->product->full_name ?? "محصول ثبت نشده است!"}}</p>
                            <p class="text-center  font-bold" style="font-family: Vazir;font-size: 15px;">سن قطعه:{{$piece->tree_old}}
                    سال
                         </p>

                                         <p class="text-center  font-bold border-green-500" style="font-family: Vazir;font-size: 15px;">کارانجام شده:
{{$task ? $task->title:'ثبت نشده'}}
                    </p>

                    <p class="text-center  font-bold" style="font-family: Vazir;font-size: 15px;">
                    مساحت :
{{$piece->area}}
                    مترمربع
               </p>
                <div class="flex items-center px-3  py-3  border-t border-green-500 ">
                      <h6 class="text-sm text-gray-500  font-bold">
                                    سال زارعی:
{{ verta()->year }} - {{ verta()->subYear()->year }}
                    </h6>
               </div>

        </div>

`;



                    @elseif(isset($water))
                    var bolton = `

                        <div class="text-gray-500 font-bold  text-center text-sm  rounded-md"  style="font-family: Vazir;font-size: 12px;">

                            <div class="flex items-center justify-center px-3 py-3  border-b border-blue-500 ">

                                <div class="mx-1">
                                        <div class="text-lg m-0">
                                                    تاریخ:
                                             <p class="inline-block" style="direction: ltr;margin: 0px;font-size: 15px;">
                                               {{ verta()->format('Y/m/d H:m') }}
                    </p>
                </div>
            <div class="text-lg m-0">
                    هفته:
{{ farmersWeek() }}
                    </div>
                </div>

               </div>


        <div class="text-center text-blue-500 text-lg py-2">تاریخ آبیاری قبلی:
        <p class="inline-block text-blue-500 font-bold" style="direction: ltr;margin:0px; font-size: 15px;" >
@if(intval($DateAbGhabli)!=0 && $DateAbGhabli>0)
                    <span>{{$DateAbGhabli?abs(intval($DateAbGhabli)):'--'}}</span>
                                                    روز مانده
                                                        @elseif($piece->owner->AbNow)
                    در حال آبیاری
@elseif($DateAbGhabli==null)
                    تاریخ آبیاری قبلی ثبت نشده
@elseif(intval($DateAbGhabli)!=0 && $DateAbGhabli<0)
                    <span>{{$DateAbGhabli?abs(intval($DateAbGhabli)):'--'}}</span>
                                                            روز گذشته

                                                        @else
                    عدم اجرای تقویم هوشمند
@endif
                    </p>
                </div>
<?php
                        $vertaDate = new \Hekmatinasser\Verta\Verta($piece->last_ab_at);
                        $daysDifference = \Hekmatinasser\Verta\Verta::now()->diffDays($vertaDate);

                        ?>
                    <div class="text-center text-blue-500 text-lg font-bold py-2">تاریخ آبیاری بعدی :
                        <p class="inline-block text-blue-500" style="direction: ltr;margin:0px; font-size: 15px;">
@if($piece->owner->AbNow)
                    در حال آبیاری
@else
                    <span class="inline-block text-blue-500" style="direction: rtl;">{{$daysDifference}}
                    روز مانده

               </span>
               <br>
{{verta($piece->owner->DateAbBadi)->formatDatetime()}}

                    @endif
                    </p>
                </div>

                <div class="text-center py-2 text-blue-500 text-md" style=" font-size: 15px;">حجم آبیاری :
{{$this->SumAb($piece->id)}}
                    مترمکعب
            </div>

{{--        <div class="text-center py-2 text-blue-500 text-md" style=" font-size: 15px;">حجم آب تبخیر شده :--}}

                    {{--{{ is_numeric($tabkhir) ? round($tabkhir / 1000, 1) : $tabkhir }}--}}
                    {{--                مترمکعب--}}
                    {{--        </div>--}}

                    <div class="text-center py-2 text-blue-500 text-md" style=" font-size: 15px;">نیازآبیاری :
{{\Kavoshgaran\Services\WaterNeedRepository::niazText($piece, date('Y-m-d'))}}
                    </div>


                    <div class="flex items-center text-gray-500 px-3  py-3  border-t border-blue-500 ">
                         <h6 class="text-md ">
                                       سال زارعی:
{{ verta()->year }} - {{ verta()->subYear()->year }}
                    </h6>
               </div>

        </div>

`;

                    @elseif(isset($neediness))

                        <?php

                        $sum_zero_to_7 = \App\Repository\TempRepository::sumSefrTaHaftTempInMinutes($hole->id);
                        $niazSarmayiHour = (int)($sum_zero_to_7 / 60);
                        $darsad_coolNeed = ($niazSarmayiHour / $piece->product['coolNeed']) * 100;
                        ?>

                    var bolton = `

                        <div class="text-blue-500  font-bold  text-center text-sm  rounded-md"  style="font-family: Vazir;font-size: 12px;">

                            <div class="flex items-center justify-center px-3 py-3  border-b border-gray-500 ">
                                <div class="mx-1">
                                        <div class="text-sm m-0" style=" font-size: 15px;">

                                             <p class="inline-block" style="direction: ltr;margin: 0px;font-size: 20px;">
                                               نیازسرمایی
                                             </p>
                                         </div>

        </div>

 </div>
           <p class="text-center text-gray-600 my-1" style=" font-size: 15px;">
        باغ:
        {{$piece->Name}}

                    </p>

                          <p class="text-center text-gray-600 my-2" style=" font-size: 15px;">
                        محصول:
{{$piece->product['Name'].' '.$piece->product['Type']}}

                    </p>

                     <p class="text-center text-gray-600 my-2" style=" font-size: 15px;">
                    نیازسرمایی موردنیاز:
{{$piece->product['coolNeed']}}
                    ساعت


        </p>
         <p class="text-center text-gray-600 my-2" style=" font-size: 15px;">
        نیازسرمایی تامین شده:

@if($darsad_coolNeed > 100)
                    100
@else
                    %{{is_numeric($darsad_coolNeed)?round($darsad_coolNeed,1):0}}

                    @endif


                    </p>




                        <div class="flex items-center px-3  py-3  border-t border-gray-500 ">
                             <h6 class="text-sm text-gray-600 font-bold">
                                           سال زارعی:
{{ verta()->year }} - {{ verta()->subYear()->year }}
                    </h6>
               </div>

        </div>

`;

                    @elseif(isset($soilmoisture))
                    {{--                @php($soil?$Soilmoisture=$soil->GetLastSoilmOisture():$Soilmoisture=null)--}}
                    var bolton = ``;

                    {{--                var bolton = `--}}

                    {{--             <div class="text-gray-500 bg-gray-100 font-bold  text-center text-sm border border-gray-500 rounded-md"  style="font-family: Vazir;font-size: 12px;">--}}
                    {{--                 <div class="  px-3 py-3  border-b border-gray-500 ">--}}
                    {{--                       <div class="mx-1">--}}

                    {{--                           <p class="text-xl inline-block text-center" style="direction: ltr;margin: 0px;font-size: 17px;"> باغ  {{$piece->Name}}</p>--}}

                    {{--                       </div>--}}
                    {{--                </div>--}}

                    {{--<div class="text-center text-md py-2">دستگاه رطوبت خاک:--}}
                    {{-- <p class="inline-block text-md font-bold" style="direction: ltr;margin:0px;">--}}
                    {{--{{$soil?  $soil->name :'' }}--}}
                    {{--                </p>--}}
                    {{--            </div>--}}
                    {{--    <div class="text-center py-2 text-md text-blue-600" style="font-size:17px;"> رطوبت خاک:--}}
                    {{--     <p class="inline-block font-bold text-blue-600 text-lg" style="direction: ltr;margin:0px;font-size:17px;">--}}
                    {{--     %{{$Soilmoisture?$Soilmoisture->value : '--'}}--}}

                    {{--                </p>--}}
                    {{--     </div>--}}
                    {{--     <div class="text-center py-2 text-md text-green-600" style="font-size:17px;"> دما باغ:--}}
                    {{--     <p class="inline-block font-bold text-green-600 text-lg" style="direction: ltr;margin:0px;font-size:17px;">--}}
                    {{--{{$Soilmoisture?$Soilmoisture->temp : '--'}}--}}

                    {{--                </p>--}}
                    {{--     </div>--}}

                    {{--            <div class="text-center py-2">تاریخ بروزرسانی:--}}
                    {{--                                        <p style="direction: ltr;display: inline-block">--}}
                    {{--{{$Soilmoisture?verta($Soilmoisture->updated_at)->format('Y/m/d H:i'):'--'}}--}}
                    {{--                </p>--}}


                    {{--    </div>--}}



                    {{--                <div class="bg-gray-200 px---}}

                    {{--                3  py-3  border-t border-gray-500 ">--}}
                    {{--                    <div class="text-center font-bold py-2">نوع سنسور :--}}
                    {{--                    <p class="inline-block" style="direction: ltr;margin:0px;">--}}
                    {{--{{$soil? $soil->type->name :''}}--}}

                    {{--                </p>--}}
                    {{--            </div>--}}

                    {{--            <div class="text-center py-2">تاریخ نصب:--}}
                    {{--{{verta($soil->Installation_date)->format('Y/m/d')}}--}}

                    {{--                </div>--}}
                    {{--                            <div class="text-center py-2">سریال:--}}
                    {{--{{$soil->serial_number}}--}}

                    {{--                </div>--}}
                    {{--                   </div>--}}

                    {{--            </div>--}}

                    {{--`;--}}

                    @else
                    var bolton = `
                        <div class="pr-2 py-5 text-center text-gray-900">{{$piece->Name}}</div>

    `;
                    @endif

                    polygon.bindPopup(bolton, {maxWidth: 560});

                    // polygon.setStyle({fillColor: 'transparent'});

                    map.fitBounds(polygon.getBounds());


                } catch (e) {
                    console.log(" اطلاعات gps قطعه {{ $piece->Name }} نادرست است");
                }
                {{--                @endif--}}
                @endforeach
            });

        </script>
    @endpush

    <x-api.breadcrumb title="جزئیات ایستگاه {{$hole?$hole->Name:' '}} و شناسنامه قطعات"/>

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

    <div class="mt-4 flex-shrink w-full text-center  shadow rounded overflow-hidden bg-white">
        <div wire:ignore id="map{{ $hole->id }}" class="z-0 relative" style="height: 80vh;">

            <ul class="flex justify-start gap-1 absolute p-2 rounded"
                style="z-index: 999;font-family: Vazir;background: rgba(255,255,255,0.6);">
                <li class="eleven text-xs button p-2 text-sm  bg-green-c ">
                    <a wire:click="Garden">
                        <span class="text-white">باغبانی</span>
                    </a>

                </li>
                <li class="eleven text-xs button p-2 text-sm  bg-blue-c ">
                    <a wire:click="Water">
                        <span class="text-white">آبیاری</span>
                    </a>

                </li>
                <li class="eleven text-xs button p-2 text-sm  bg-orange-c ">
                    <a wire:click="Air">
                        <span class="text-white">هواشناسی</span>
                    </a>

                </li>

                @if($hole->Is_soilmoisture())
                    <li class="eleven text-xs button p-2 text-sm  bg-gray-600 ">
                        <a wire:click="SoilMoisture">
                            <span class="text-white">رطوبت خاک</span>
                        </a>

                    </li>
                @endif

                <li class="eleven text-xs button p-2 text-sm  bg-purple-600 ">
                    <a wire:click="Neediness">
                        <span class="text-white">نیازسرمایی</span>
                    </a>

                </li>

            </ul>
            <div class=" absolute " style="z-index: 999;right: 10px;bottom: 10px;font-family: Vazir">
                <div class="bg-white rounded-lg p-3">
                    <div class="flex justify-center mb-2 items-center">
                        <div class="text-center font-bold">رنگ داخل باغ</div>
                    </div>

                    <div class="flex justify-start items-center">
                        <div style="width: 20px;height: 30px;background: rgba(0,0,140,0.1)"></div>
                        <div class="mr-2  font-bold">نیاز آبی بسیار کم</div>
                    </div>
                    <div class="flex justify-start items-center">
                        <div style="width: 20px;height: 30px;background: rgba(0,0,140,0.3)"></div>
                        <div class="mr-2  font-bold">نیاز آبی کم</div>
                    </div>
                    <div class="flex justify-start items-center">
                        <div style="width: 20px;height: 30px;background: rgba(0,0,140,0.5)"></div>
                        <div class="mr-2  font-bold">نیاز آبی متوسط</div>
                    </div>
                    <div class="flex justify-start items-center">
                        <div style="width: 20px;height: 30px;background: rgba(0,0,140,0.7)"></div>
                        <div class="mr-2  font-bold">نیاز آبی زیاد</div>
                    </div>
                    <div class="flex justify-start items-center">
                        <div style="width: 20px;height: 30px;background:rgba(0,0,140,0.9)"></div>
                        <div class="mr-2  font-bold">نیاز آبی بسیار شدید</div>
                    </div>
                </div>
            </div>

            <div class=" absolute " style="z-index: 999;left: 10px;bottom: 10px;font-family: Vazir">
                <div class="bg-white rounded-lg p-3">
                    <div class="flex justify-center mb-2 items-center">
                        <div class="text-center font-bold">رنگ دور باغ</div>
                    </div>

                    <div class="flex justify-start items-center">
                        <div style="width: 20px;height: 30px;background: #D21312"></div>
                        <div class="mr-2  font-bold">هشدار سرمازدگی بیشتراز45 درصد</div>
                    </div>
                    <div class="flex justify-start items-center">
                        <div style="width: 20px;height: 30px;background: #f58888"></div>
                        <div class="mr-2  font-bold">هشدار سرمازدگی بین 5 تا 45 درصد</div>
                    </div>
                    <div class="flex justify-start items-center">
                        <div style="width: 20px;height: 30px;background: #FF5F9E"></div>
                        <div class="mr-2  font-bold">هشدار آفتاب سوختگی</div>
                    </div>

                    <div class="flex justify-start items-center">
                        <div style="width: 20px;height: 30px;background: #F94C10"></div>
                        <div class="mr-2  font-bold">هشدار گرمازدگی</div>
                    </div>
                    <div class="flex justify-start items-center">
                        <div style="width: 20px;height: 30px;background: #F8DE22"></div>
                        <div class="mr-2  font-bold">نوسانات جوی</div>
                    </div>
                    <div class="flex justify-start items-center">
                        <div style="width: 20px;height: 30px;background: #27a624"></div>
                        <div class="mr-2  font-bold">شرایط مساعد</div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{--        <div class="mt-4">--}}
    {{--            <div class="flex flex-wrap">--}}
    {{--                @foreach($hole->pieces as $piece)--}}
    {{--                    @php($isLevelSet = $piece->isLevelSet())--}}
    {{--                    <div class="flex-shrink pb-2 w-full">--}}
    {{--                        <div--}}
    {{--                            class="w-full grid gap-2 text-right px-3 py-5 shadow rounded-md bg-white border @if($isLevelSet) border-green-300 @else border-yellow-300 @endif"--}}
    {{--                        >--}}
    {{--                            <div class="flex justify-between flex-row-reverse">--}}
    {{--                                @if($isLevelSet)--}}
    {{--                                    <p class="text-left text-yellow-400 text-sm">--}}

    {{--                                    </p>--}}
    {{--                                @else--}}
    {{--                                    <p class="text-left text-yellow-400 text-sm">--}}
    {{--                                        بدون مرحله--}}
    {{--                                    </p>--}}
    {{--                                @endif--}}

    {{--                                <h3 class=font-bold">نام قطعه : {{ $piece->Name }}</h3>--}}
    {{--                            </div>--}}

    {{--                            <p class="my-1 text-sm">--}}
    {{--                                مرحله رشد:--}}
    {{--                                {{ $piece->level['title'] ?? ' یافت نشد!' }}</p>--}}

    {{--                            <div class="w-full text-xs flex flex-wrap items-center justify-content-center">--}}
    {{--                            <span class="m-1 text-blue-500 border border-blue-300 text-center rounded-md p-1">--}}
    {{--                                چاه {{ $piece->hole->Name }}--}}
    {{--                            </span>--}}

    {{--                                <span class="m-1 text-purple-500 border border-purple-300 text-center rounded-md p-1">--}}
    {{--                                کشاورز:--}}
    {{--                                    {{$piece->owner->Name}} {{$piece->owner->Lname}}--}}
    {{--                            </span>--}}

    {{--                                <span class="m-1 text-green-500 border border-green-300 text-center rounded-md p-1">--}}
    {{--                                 محصول:--}}
    {{--                                    {{ $piece->product->Name }} {{ $piece->product->Type }}--}}
    {{--                            </span>--}}

    {{--                                <span class="m-1 text-yellow-500 border border-yellow-300 text-center rounded-md p-1">--}}
    {{--                                    جنس خاک:--}}
    {{--                                    {{ $piece->soil_name ?? '' }}--}}
    {{--                                </span>--}}

    {{--                                <span class="m-1 text-pink-500 border border-pink-300 text-center rounded-md p-1">--}}
    {{--                                    سن قطعه:--}}
    {{--                                    {{ $piece->tree_old ?? '' }}--}}
    {{--                                </span>--}}

    {{--                                <div class="m-1 inline-block text-gray-500 border border-gray-300 text-center rounded-md p-1">--}}
    {{--                                    آخرین آبیاری:--}}
    {{--                                    <p class="inline-block" style="direction: ltr">--}}

    {{--                                    {{verta($piece->owner->DateAbGhabli)->formatDatetime()}}--}}
    {{--                                    </p>--}}
    {{--                                </div>--}}

    {{--                                <div class="w-full h-2 md:hidden"></div>--}}

    {{--                                <x-abutton tooltip="استعلام وضعیت بیمه" href="" color="blue" class="p-2 mr-auto">--}}
    {{--                                     وضعیت بیمه--}}
    {{--                                </x-abutton>--}}
    {{--                            </div>--}}
    {{--                        </div>--}}
    {{--                    </div>--}}
    {{--                @endforeach--}}
    {{--            </div>--}}
    {{--        </div>--}}

</div>
