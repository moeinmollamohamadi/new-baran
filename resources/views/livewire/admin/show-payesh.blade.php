<div>
    <div class="mx-2">

        <div class="shadow text-center font-bold text-xl bg-white py-4 rounded-lg  mb-2">
            مانیتورینگ ایستگاه ها
        </div>
        <div>

            @push('head')
                @include('components.map.style')
                <link rel="stylesheet" href="{{ asset('leafet_plugins/leaflet.css') }}"/>
                <script src="{{ asset('leafet_plugins/leafet.js') }}"></script>

                <script src='https://api.mapbox.com/mapbox.js/plugins/leaflet-fullscreen/v1.0.1/Leaflet.fullscreen.min.js'></script>
                <link href='https://api.mapbox.com/mapbox.js/plugins/leaflet-fullscreen/v1.0.1/leaflet.fullscreen.css' rel='stylesheet'/>

                <link rel="stylesheet" href="https://unpkg.com/leaflet-search@2.3.7/dist/leaflet-search.src.css" />
                <script src="https://unpkg.com/leaflet-search@2.3.7/dist/leaflet-search.src.js"></script>

            @endpush



                @php
                    $soilMarkersData = \App\Models\DevicesSoilmoisture::query()
                        ->whereNotNull('Lat')
                        ->whereNotNull('Lan')
                        ->get()
                        ->map(function ($soil) {
                            $lastSoil = $soil->GetLastSoilmOisture();

                            $moisture = (
                                $lastSoil &&
                                isset($lastSoil->value) &&
                                is_numeric($lastSoil->value)
                            ) ? (float) $lastSoil->value : null;

                            if ($moisture === null) {
                                $color = '#6b7280';
                                $status = 'نامشخص';
                            } elseif ($moisture < 20) {
                                $color = '#ef4444';
                                $status = 'رطوبت کم';
                            } elseif ($moisture <= 50) {
                                $color = '#eab308';
                                $status = 'رطوبت متوسط';
                            } else {
                                $color = '#22c55e';
                                $status = 'رطوبت مناسب';
                            }

                            return [
                                'lat' => (float) $soil->Lat,
                                'lan' => (float) $soil->Lan,
                                'name' => $soil->name ?? 'ثبت نشده',
                                'serial' => $soil->serial_number ?? 'ثبت نشده',
                                'moisture' => $moisture,
                                'color' => $color,
                                'status' => $status,
                            ];
                        })
                        ->values()
                        ->all();
                @endphp

            @push('scripts')


                    <script>

                        var map = L.map('map', {
                            fullscreenControl: true,
                            maxZoom: 18
                        }).setView([30.3999984, 56.0], 8);

                        L.tileLayer('https://api.tiles.mapbox.com/v4/{id}/{z}/{x}/{y}.png?access_token={accessToken}', {
                            attribution: '<span>Kavoshgaran</span>',
                            maxZoom: 18,
                            id: 'mapbox.satellite',
                            accessToken: 'pk.eyJ1IjoiYW1pcmlsaWRhbjc4IiwiYSI6ImNqdDBpZDJpOTBoNzczem14dHJteWkxeTEifQ.c6s_pTTmyL6HSnCj-_jNgA'
                        }).addTo(map);

                        new L.Control.Search({
                            url: 'https://nominatim.openstreetmap.org/search?format=json&q={s}',
                            jsonpParam: 'json_callback',
                            propertyName: 'display_name',
                            propertyLoc: ['lat','lon'],
                            marker: null,
                            autoCollapse: true,
                            autoType: false,
                            minLength: 2
                        }).addTo(map);




var pumpIcon = L.divIcon({
    className: 'pump-custom-marker',
    html: `
                        <div style="
                        width: 46px;
                        height: 46px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        color: #0284c7;
                        background: #ffffff;
                        border: 2px solid #0284c7;
                        border-radius: 50%;
                        box-shadow: 0 3px 8px rgba(0,0,0,0.3);
                        ">
                        <svg xmlns="http://www.w3.org/2000/svg"
                        width="30"
                        height="30"
                        viewBox="0 0 24 24">
                            <path d="M0 0h24v24H0z" fill="none"/>
                            <g fill="none">
                            <path stroke="currentColor" stroke-linejoin="round"
                        stroke-width="1.5"
                        d="M12.5 5.5h-2c-.943 0-1.414 0-1.707.293S8.5 6.557 8.5 7.5v2c0 .943 0 1.414.293 1.707s.764.293 1.707.293h2c.943 0 1.414 0 1.707-.293s.293-.764.293-1.707v-2c0-.943 0-1.414-.293-1.707S13.443 5.5 12.5 5.5Z"/>
                            <path stroke="currentColor" stroke-linecap="round"
                        stroke-linejoin="round" stroke-width="1.5"
                        d="M13 11.5h-3v10h3zm-5.5 10h8"/>
                            <path stroke="currentColor" stroke-linejoin="round"
                        stroke-width="1.5"
                        d="M14.5 7h4a3 3 0 0 1 3 3v2.5h-3V10h-4z"/>
                            <path stroke="currentColor" stroke-linejoin="round"
                        stroke-width="1.5"
                        d="M14.5 2.5H9.1c-1.262 0-1.893 0-2.39.323s-.753.9-1.266 2.052L2.5 11.5"/>
                            <path fill="currentColor"
                        d="m20 15.5l.558-.5a.75.75 0 0 0-1.116 0zm.75 2.5a.75.75 0 0 1-.75.75v1.5A2.25 2.25 0 0 0 22.25 18zm-.75.75a.75.75 0 0 1-.75-.75h-1.5A2.25 2.25 0 0 0 20 20.25zm-.75-.75c0 .003 0-.031.027-.111q.037-.116.124-.286c.117-.227.281-.48.458-.726a12 12 0 0 1 .686-.862l.01-.012l.003-.002L20 15.5l-.558-.5h-.002l-.005.005l-.014.017a15 15 0 0 0-.233.273c-.148.178-.346.427-.547.706c-.198.275-.41.596-.573.915c-.152.294-.318.688-.318 1.083zm.75-2.5l-.558.5v.001l.002.002l.01.012a8 8 0 0 1 .203.238c.133.16.31.381.484.624c.177.246.34.499.458.726q.087.17.124.286c.026.08.027.114.027.111h1.5c0-.395-.166-.788-.317-1.083a7.5 7.5 0 0 0-.574-.916a13 13 0 0 0-.78-.978l-.015-.017L20.56 15z"/>
                            <path stroke="currentColor" stroke-linecap="round"
                        stroke-linejoin="round" stroke-width="1.5"
                        d="M11.5 2.5v3"/>
                            </g>
                        </svg>
                        </div>
                        `,
    iconSize: [46, 46],
    iconAnchor: [23, 23],
    popupAnchor: [0, -23]
});

                        var soilMarkers = [];
                        var allMarkers = [];


                        @foreach($devices as $device)


                        var myIcon = L.icon({
                            iconUrl: '{{ $device->getIcon() }}',
                            iconAnchor: [22, 94],
                            popupAnchor: [-3, -76],
                            shadowSize: [68, 95],
                            shadowAnchor: [22, 94]
                        });


                        @php( $device->hole? $agent=\App\Models\Agenthole::query()->where('hole_id',$device->hole->id)->first() : $agent=null)
                        @php( $device->hole? $PumpStatus=$device->hole->PumpStatus : $PumpStatus=null)
                        var circle = L.circle([{{ $device->getLat() }}, {{ $device->getLon() }}], {
                            color: 'red',      // رنگ لبه دایره
                            fillColor: 'none', // داخل دایره شفاف
                            fillOpacity: 0,    // بدون رنگ داخلی
                            radius: 1500       // شعاع به متر
                        }).addTo(map);


                        var fullPopupContent =
                            '<div class="text-xs text-center text-gray-900 py-4 px-1" style="font-family: Vazir">'
                            +'سریال دستگاه :{{$device->Serial??''}}<br/>'
                            +'چاه : {{$device->hole->Name??''}}<br/>'
                            +'متصدی : {{ $agent->agent->Name_Lname??' ثبت نشده ' }}<br/>'
                            +'<span class="font-bold"> وضعیت: {{ $device->getIconstate()??' ثبت نشده ' }}</span><br/>'
                            +'پمپ : {{ $PumpStatus ? 'روشن' : 'خاموش' }}<br/>'
                            +'باتری :  ٪{{ $device->Battry_Charge ?? '--' }}<br/>'
                            +'آنتن :  ٪{{ $device->Last_Antena_Percent ?? '--' }}<br/>'
                            +'</div>';


                        var tempPopupContent =
                            '<div class="text-center text-gray-900 py-4" style="font-family: Vazir">'
                            +'<div class="font-bold text-lg">🌡 آخرین دما: {{ $device->hole->LastTemp ?? "--" }} °C</div>'
                            +'<div class="text-xs mt-2 text-gray-600">⏱ بروزرسانی: {{ $device->hole?->updated_at ? verta($device->hole->updated_at)->format("Y/m/d H:i") : "نامشخص" }}</div>'
                            +'</div>';

                        var windSpeedPopup =
                            '<div class="text-center text-gray-900 py-4" style="font-family: Vazir">'
                            +'<div class="font-bold text-lg">💨 سرعت باد: {{ $device->hole->LastWindSpeed ?? "--" }} km/h</div>'
                            +'<div class="text-xs mt-2 text-gray-600">⏱ بروزرسانی: {{ $device->hole?->updated_at ? verta($device->hole->updated_at)->format("Y/m/d H:i") : "نامشخص" }}</div>'
                            +'</div>';

                        var rotobatPopup =
                            '<div class="text-center text-gray-900 py-4" style="font-family: Vazir">'
                            +'<div class="font-bold text-lg">🌫 رطوبت هوا: {{ $device->hole->LastRotobat ?? "--" }}</div>'
                            +'<div class="text-xs mt-2 text-gray-600">⏱ بروزرسانی: {{ $device->hole?->updated_at ? verta($device->hole->updated_at)->format("Y/m/d H:i") : "نامشخص" }}</div>'
                            +'</div>';

                        var rainPopup =
                            '<div class="text-center text-gray-900 py-4" style="font-family: Vazir">'
                            +'<div class="font-bold text-lg">🌧 بارش: {{ $device->hole->amount_rain ?? "--" }} mm</div>'
                            +'<div class="text-xs mt-2 text-gray-600">⏱ بروزرسانی: {{ $device->hole?->updated_at ? verta($device->hole->updated_at)->format("Y/m/d H:i") : "نامشخص" }}</div>'
                            +'</div>';

                        var windDirPopup =
                            '<div class="text-center text-gray-900 py-4" style="font-family: Vazir">'
                            +'<div class="font-bold text-lg">🧭 جهت باد: {{ $device->hole ? $device->hole->GetLastWindDegreesValue() : "--" }}</div>'
                            +'<div class="text-xs mt-2 text-gray-600">⏱ بروزرسانی: {{ $device->hole?->updated_at ? verta($device->hole->updated_at)->format("Y/m/d H:i") : "نامشخص" }}</div>'
                            +'</div>';

                        var pumpPopup =
                            '<div class="text-center text-gray-900 py-4" style="font-family: Vazir">'
                            +'<div class="font-bold text-lg">🚰 وضعیت پمپ: {{ $PumpStatus ? "روشن" : "خاموش" }}</div>'
                            +'<div class="text-xs mt-2 text-gray-600">⏱ بروزرسانی: {{ $device->hole?->updated_at ? verta($device->hole->updated_at)->format("Y/m/d H:i") : "نامشخص" }}</div>'
                            +'</div>';


                        var marker = L.marker(
                            [{{ $device->getLat() }}, {{ $device->getLon() }}],
                            {icon: myIcon}
                        );
                        marker.defaultIcon = myIcon;   // آیکون عادی
                        marker.pumpIsOn = {{ $PumpStatus ? 'true' : 'false' }}; // پمپ روشن/خاموش
                        marker.hasPump = {{ $PumpStatus ? 'true' : 'false' }};  // برای فیلتر
                        marker.pumpIcon = pumpIcon; // آیکون مخصوص پمپ

                        marker.fullPopup = fullPopupContent;
                        marker.tempPopup = tempPopupContent;
                        marker.windSpeedPopup = windSpeedPopup;
                        marker.rotobatPopup = rotobatPopup;
                        marker.rainPopup = rainPopup;
                        marker.winddirspeed=windDirPopup
                        marker.pumpPopup = pumpPopup;
                    //حالت پیش فرص پوپ اپ
                        marker.bindPopup(fullPopupContent);


                        marker.bindPopup(marker.fullPopup, {autoClose: false, closeOnClick: false});
                        marker.addTo(map);
                        allMarkers.push(marker);
                        @endforeach

                        var soilData = @json($soilMarkersData);

                        soilData.forEach(function (soil, index) {
                            var value = soil.moisture === null
                                ? '--'
                                : Math.round(soil.moisture);

                            var filterId = 'softGlow-' + index;

                            var markerHtml = `
        <div style="width:130px;height:130px;display:flex;align-items:center;justify-content:center;">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 500 500" width="100%" height="100%">
                <defs>
                    <filter id="${filterId}" x="-50%" y="-50%" width="200%" height="200%">
                        <feGaussianBlur stdDeviation="10" result="blur"/>
                        <feMerge>
                            <feMergeNode in="blur"/>
                            <feMergeNode in="SourceGraphic"/>
                        </feMerge>
                    </filter>
                </defs>

                <g transform="translate(250,120)">
                    <ellipse cx="0" cy="210" rx="95" ry="28"
                        fill="${soil.color}" opacity="0.4"
                        filter="url(#${filterId})"/>

                    <g transform="translate(-55,0)">
                        <rect width="110" height="140" rx="28" fill="#e5e7eb"/>
                        <rect x="12" y="10" width="86" height="116" rx="20" fill="#20263e"/>
                        <rect x="18" y="18" width="74" height="46" rx="6" fill="${soil.color}"/>

                        <text x="55" y="51" font-family="Arial" font-size="28"
                            font-weight="700" text-anchor="middle" fill="#ffffff">${value}%</text>

                        <path d="M55 73 C47 86,41 94,41 103 C41 114,49 122,55 122 C61 122,69 114,69 103 C69 94,63 86,55 73 Z"
                            fill="${soil.color}"/>

                        <rect x="28" y="138" width="10" height="70" rx="4" fill="#9aa3b3"/>
                        <rect x="72" y="138" width="10" height="70" rx="4" fill="#9aa3b3"/>
                    </g>

                    <ellipse cx="0" cy="210" rx="95" ry="22" fill="#4e3728"/>

                    <g transform="translate(72,154)">
                        <path d="M0 36 C4 24,10 14,18 6" stroke="#22c55e" stroke-width="4" fill="none"/>
                        <path d="M18 6 C23 14,25 24,23 34" stroke="#22c55e" stroke-width="4" fill="none"/>
                        <path d="M9 15 C0 8,-9 5,-18 7 C-11 16,-1 20,9 15 Z" fill="#4ade80"/>
                    </g>


                </g>
            </svg>
        </div>
    `;

                            var soilMarker = L.marker([soil.lat, soil.lan], {
                                icon: L.divIcon({
                                    className: 'soil-moisture-custom-marker',
                                    html: markerHtml,
                                    iconSize: [130, 130],
                                    iconAnchor: [65, 65],
                                    popupAnchor: [0, -60]
                                })
                            });


soilMarker.bindPopup(
    function () {
        var moistureText = soil.moisture === null
            ? 'نامشخص'
            : Math.round(Number(soil.moisture)) + '٪';

        var popupContent = `
                            <div style="
                            direction: rtl;
                            text-align: right;
                            font-family: Vazir, Tahoma, sans-serif;
                            min-width: 200px;
                            padding: 10px;
                            color: #1f2937;
                            background: #ffffff;
                            line-height: 2;
                            ">
                            <div style="
                            text-align: center;
                            font-size: 16px;
                            font-weight: bold;
                            color: ${soil.color};
                            border-bottom: 1px solid #e5e7eb;
                            padding-bottom: 8px;
                            margin-bottom: 8px;
                            ">
                    💧 سنسور رطوبت خاک
                            </div>

                            <div><strong>نام سنسور:</strong> ${soil.name || 'ثبت نشده'}</div>
                            <div><strong>شماره سریال:</strong> ${soil.serial || 'ثبت نشده'}</div>

                            <div style="
                    margin-top: 8px;
                    padding: 8px;
                    border-radius: 8px;
                    background: #f3f4f6;
                ">
                                <strong>رطوبت خاک:</strong>
                                <span style="
                        font-size: 20px;
                        font-weight: bold;
                        color: ${soil.color};
                    ">${moistureText}</span>
                                <br>
                                    <strong>وضعیت:</strong> ${soil.status || 'نامشخص'}
                            </div>
                        </div>
                            `;

        return popupContent;
    },
    {
        maxWidth: 300,
        minWidth: 220,
        autoPan: true,
        closeButton: true
    }
);



                            soilMarkers.push(soilMarker);
                        });


                        let currentMode = 'full';

                        function updateMarkersContent(mode) {
                            allMarkers.forEach(marker => {
                                if(mode === 'temp') marker.setPopupContent(marker.tempPopup);
                                else if(mode === 'windSpeed') marker.setPopupContent(marker.windSpeedPopup);
                                else if(mode === 'rotobat') marker.setPopupContent(marker.rotobatPopup);
                                else if(mode === 'rain') marker.setPopupContent(marker.rainPopup);
                                else if(mode === 'windDir') marker.setPopupContent(marker.winddirspeed);
                                else if(mode === 'pump') marker.setPopupContent(marker.pumpPopup);

                                if(marker.isPopupOpen()){
                                    marker.update();
                                }
                            });
                        }
                        function filterPumpStations(showOnlyPump) {
                            hideSoilMarkers();
                            allMarkers.forEach(marker => {
                                if (showOnlyPump) {
                                    // فقط مارکرهایی که پمپ روشن دارند
                                    if (marker.pumpIsOn) {
                                        marker.addTo(map);
                                        marker.setIcon(marker.pumpIcon);
                                    } else {
                                        map.removeLayer(marker);
                                    }
                                } else {
                                    marker.addTo(map);
                                    marker.setIcon(marker.defaultIcon);
                                }
                            });
                        }
                        function showSoilMarkers() {
                            // مخفی کردن مارکرهای ایستگاه‌ها
                            allMarkers.forEach(function(marker) {
                                map.removeLayer(marker);
                            });

                            // نمایش فقط سنسورهای رطوبت خاک
                            soilMarkers.forEach(function(marker) {
                                marker.addTo(map);
                            });

                            // تنظیم نقشه برای نمایش سنسورها
                            if (soilMarkers.length > 0) {
                                var group = L.featureGroup(soilMarkers);
                                map.fitBounds(group.getBounds(), {
                                    padding: [30, 30],
                                    maxZoom: 15
                                });
                            }
                        }

                        function hideSoilMarkers() {
                            soilMarkers.forEach(function(marker) {
                                map.removeLayer(marker);
                            });
                        }
                        allMarkers.forEach(marker => {
                            marker.on('click', function() {
                                if (currentMode === 'pump') {
                                    marker.setPopupContent(marker.pumpPopup); // فقط popup پمپ
                                } else {
                                    marker.setPopupContent(marker.fullPopup); // حالت عادی
                                }
                                marker.openPopup();
                            });
                        });
                    </script>

            @endpush

                <div class="mt-2 text-center bg-white shadow rounded-md overflow-hidden relative">


                    <div class="absolute top-2 left-1/2 transform -translate-x-1/2 p-2 rounded shadow flex  item-center justify-center gap-2 z-50">

                        <!-- ایستگاه‌ها -->
                        <div class="relative">
                            <a href="#" id="stations-btn" class="px-3 py-1  text-white font-bold rounded inline-block">ایستگاه‌ها</a>
                            <div id="stations-menu" class="absolute right-0 top-full mt-1 w-48  rounded shadow-lg hidden">
                                <a href="#" id="temp-btn" class="block px-3 py-1 text-right hover:bg-blue-100">دما</a>
                                <a href="#"  id="wind-speed-btn" class="block px-3 py-1 text-right hover:bg-blue-100 ">سرعت باد</a>
                                <a href="#" id="wind-dir-btn" class="block px-3 py-1 text-right hover:bg-blue-100 ">جهت باد</a>
                                <a href="#" id="rotobat-btn" class="block px-3 py-1 text-right hover:bg-blue-100 ">رطوبت هوا</a>
                                <a href="#" id="rain-btn" class="block px-3 py-1 text-right hover:bg-blue-100">بارش</a>

                            </div>
                        </div>

                        <!-- ردیاب‌ها -->
                        <div class="relative">
                            <a href="#" id="tracker-btn" class="px-3 py-1  text-white font-bold rounded inline-block">ردیاب‌ها</a>
                            <div id="tracker-menu" class="absolute right-0 top-full mt-1 w-48  rounded shadow-lg hidden">
                                <a href="#" class="block px-3 py-1 text-right hover:bg-green-100">سرعت تراکتور</a>
                            </div>
                        </div>

                        <!-- استخر چاه -->
                        <div class="relative">
                            <a href="#" id="pond-btn" class="px-3 py-1 0 text-white  font-bold rounded inline-block">استخر چاه</a>
                            <div id="pond-menu" class="absolute right-0 top-full mt-1 w-48   rounded shadow-lg hidden">
                                <a href="#" class="block px-3 py-1 text-right hover:bg-cyan-100">حجم موجود</a>
                            </div>
                        </div>

                        <!-- رطوبت خاک -->
                        <div class="relative">
                            <a href="#" id="soil-btn" class="px-3 py-1  text-white rounded font-bold inline-block">رطوبت خاک</a>
                            <div id="soil-menu" class="absolute right-0 top-full mt-1 w-48  rounded shadow-lg hidden">
                                <a href="#" class="block px-3 py-1 text-right hover:bg-yellow-100">نیاز آبی</a>
                            </div>
                        </div>

                        <!-- پمپ چاه -->
                        <div class="relative">
                            <a href="#" id="pump-btn" class="px-3 py-1  text-white rounded font-bold inline-block">پمپ چاه</a>
                            <div id="pump-menu" class="absolute right-0 top-full mt-1 w-48   rounded shadow-lg hidden">
                                <a href="#" id="pump-status-btn" class="block px-3 py-1 text-right hover:bg-red-100 ">وضعیت پمپ</a>

                            </div>
                        </div>

                        <!-- چاه‌ها -->
                        <div class="relative">
                            <a href="#" id="well-btn" class="px-3 py-1  text-white rounded  font-bold inline-block">چاه‌ها</a>
                            <div id="well-menu" class="absolute right-0 top-full mt-1 w-48 rounded shadow-lg hidden">
                                <a href="#" class="block px-3 py-1 text-right hover:bg-gray-100">کیفیت چاه</a>
                            </div>
                        </div>
                        <div class="relative">
                            <a href="#" class="px-3 py-1  text-white rounded font-bold inline-block">چاه ژئوفیزیک</a>
                        </div>

                    </div>
                <div wire:ignore id="map" class="z-0" style="height: 75vh">
                    نقشه!
                </div>
            </div>
                <script>

                    const menus = [
                        {btn: 'stations-btn', menu: 'stations-menu'},
                        {btn: 'tracker-btn', menu: 'tracker-menu'},
                        {btn: 'pond-btn', menu: 'pond-menu'},
                        {btn: 'soil-btn', menu: 'soil-menu'},
                        {btn: 'pump-btn', menu: 'pump-menu'},
                        {btn: 'well-btn', menu: 'well-menu'}
                    ];

                    menus.forEach(item => {
                        const btn = document.getElementById(item.btn);
                        const menu = document.getElementById(item.menu);


                        btn.addEventListener('click', (e) => {
                            e.preventDefault();
                            menu.classList.toggle('hidden');
                        });

                        document.getElementById('soil-btn').addEventListener('click', function() {
                            showSoilMarkers();
                        });
                        document.addEventListener('click', (e) => {
                            if (!btn.contains(e.target) && !menu.contains(e.target)) {
                                menu.classList.add('hidden');
                            }
                        });
                    });

                    document.getElementById('temp-btn').addEventListener('click', function(e) {
                        e.preventDefault();
                        currentMode = 'temp';
                        updateMarkersContent('temp');
                        filterPumpStations(false);
                    });
                    document.getElementById('wind-speed-btn').addEventListener('click', function(e) {
                        e.preventDefault();
                        currentMode = 'windSpeed';
                        updateMarkersContent('windSpeed');
                        filterPumpStations(false);
                    });
                    document.getElementById('rotobat-btn').addEventListener('click', function(e) {
                        e.preventDefault();
                        currentMode = 'rotobat';
                        updateMarkersContent('rotobat');
                        filterPumpStations(false);
                    });
                    document.getElementById('rain-btn').addEventListener('click', function(e) {
                        e.preventDefault();
                        currentMode = 'rain';
                        updateMarkersContent('rain');
                        filterPumpStations(false);
                    });
                    document.getElementById('wind-dir-btn').addEventListener('click', function(e) {
                        e.preventDefault();
                        currentMode = 'windDir';
                        updateMarkersContent('windDir');
                        filterPumpStations(false);
                    });
                    document.getElementById('pump-status-btn').addEventListener('click', function (e) {
                        e.preventDefault();
                        currentMode = 'pump';
                        updateMarkersContent('pump');
                        filterPumpStations(true);
                    });


                </script>

        </div>

    </div>


</div>

</div>
