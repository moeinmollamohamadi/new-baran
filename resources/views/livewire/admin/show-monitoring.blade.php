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



@push('scripts')

            <script>

                var map = L.map('map', {
                    fullscreenControl: true,
                    maxZoom: 18
                }).setView([30.3999984, 56.0], 8);

                L.tileLayer('https://api.tiles.mapbox.com/v4/{id}/{z}/{x}/{y}.png?access_token={accessToken}', {
                    attribution: '<span>Kavoshgaran</span>',
                    maxZoom: 18,
                    // id: 'mapbox/streets-v11',
                    id: 'mapbox.satellite',
                    accessToken: 'pk.eyJ1IjoiYW1pcmlsaWRhbjc4IiwiYSI6ImNqdDBpZDJpOTBoNzczem14dHJteWkxeTEifQ.c6s_pTTmyL6HSnCj-_jNgA'
                }).addTo(map);

                new L.Control.Search({
                    url: 'https://nominatim.openstreetmap.org/search?format=json&q={s}',
                    jsonpParam: 'json_callback',
                    propertyName: 'display_name',
                    propertyLoc: ['lat','lon'],
                    marker: null,
                    // marker: L.circleMarker([0,0],{radius:30}),
                    autoCollapse: true,
                    autoType: false,
                    minLength: 2
                }).addTo(map);


                @foreach($devices as $device)
                @if($device->hole)
                @if($device->hole->HasDevice())

                var myIcon = L.icon({
                    iconUrl: '{{ $device->getIcon() }}',
                    // iconSize: [40, 40],
                    iconAnchor: [22, 94],
                    popupAnchor: [-3, -76],
                    // shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon-2x.png',
                    shadowSize: [68, 95],
                    shadowAnchor: [22, 94]
                });

                @php( $device->hole? $agent=\App\Models\Agenthole::query()->where('hole_id',$device->hole->id)->first() : $agent=null)
                @php( $device->hole? $PumpStatus=$device->hole->PumpStatus : $PumpStatus=null)

                var marker = L.marker([{{ $device->getLat() }}, {{ $device->getLon() }}], {icon: myIcon});
                marker.bindPopup(
                    '<div class="text-xs text-center text-gray-900 py-4 px-1" style="font-family: Vazir">'
                    +'سریال دستگاه :{{$device->Serial??''}} '
                    +'<br/>'
                    +'چاه : {{$device->hole->Name??''}}'
                    +'<br/>'
                    +'متصدی : {{ $agent->agent->Name_Lname??' ثبت نشده ' }}'
                    +'<br/>'
                    +'<span class="font-bold"> وضعیت: {{ $device->getIconstate()??' ثبت نشده ' }}</span>'
                    +'<br/>'
                    +'باتری :  ٪{{ $device->Battry_Charge ?? '--' }} '
                    +'<br/>'
                    +'آنتن :  ٪{{ $device->Last_Antena_Percent ?? '--' }} '
                    +'<br/>'
                    +'</div>')
                    .openPopup();

                marker.addTo(map)


                @endif
                @endif
                @endforeach


            </script>


    @endpush

    <div class="mt-2 text-center bg-white shadow rounded-md overflow-hidden">
        <div wire:ignore id="map" class="z-0" style="height: 55vh">
            نقشه!
        </div>
    </div>

        <div class="mt-2">
            <div class="w-full text-right px-2 py-2  bg-purple-200 border-2 border-dashed border-purple-500">

                <h4 class="text-sm font-bold my-2">
                    فیلتر ها:
                </h4>
                <div class="lg:flex justify-content-start gap-4">
                    <input type="search" wire:model.debounce.2s="search" wire:loading.attr="disabled" class="w-full mb-1 pl-10 pr-4 py-2 bg-transparent rounded-lg border-0 bg-white md:w-1/3 border-0 text-gray-600 font-medium" placeholder="جست و جو ..">
                    <select wire:loading.class="bg-gray-100" wire:target="hid" wire:model="hid"
                            class="w-full mb-1 rounded-lg shadow overflow-hidden bg-white md:w-1/3 border-0 text-gray-600 font-medium">

                        <option value="0">همه چاه ها</option>
                        @foreach($holes as $hole)
                            <option value="{{ $hole->id }}">
                                {{$hole->id}}
                                -
                                چاه
                                {{ $hole->Name }}
                            </option>
                        @endforeach

                    </select>
                    <select wire:loading.class="bg-gray-100" wire:target="hid" wire:model="filter"
                            class="w-full mb-1 rounded-lg shadow overflow-hidden bg-white md:w-1/3 border-0 text-gray-600 font-medium">

                        <option value="0">نمایش همه</option>
                        <option value="1">نمایش قطع ارتباط</option>
                        {{--                <option value="2">نمایش درحال ریست</option>--}}
                        {{--                <option value="3">نمایش ریست شده ها</option>--}}
                        <option value="4">نمایش کانفیگ شده</option>
                        <option value="5">نمایش راه اندازی شده</option>
                    </select>
                </div>

            </div>



            @if($hid)
                <div class="mt-4 p-2 text-center text-bold bg-blue-200 rounded text-blue-500">
                    فیلتر شده بر اساس چاه : {{ \App\Models\Hole::query()->findOrFail($hid)['Name'] }}
                </div>
            @endif
            @if($filter)
                <div class="mt-4 p-2 text-center text-bold bg-yellow-200 rounded text-yellow-500">
                    فیلتر شده بر اساس
                    @if($filter==1)
                        دستگاه هایی که ارتباطشون قطع شده است.
                    @elseif($filter==4)
                        دستگاه هایی که کانفیگ شده اند .
                    @elseif($filter==5)
                        دستگاه هایی که راه اندازی شده اند اما کانفیگ نشده اند .
                    @endif
                </div>
            @endif

            <div class="mt-4">
                <x-tailwind-list.list>
                    @foreach($devices as $device)
                        <x-tailwind-list.item>

                            <x-slot name="status">
                                @if($device->IsConfiged)
                                    <x-tailwind-status.status color="green">
                                        کانفیگ شده
                                    </x-tailwind-status.status>
                                @elseif($device->Is_Startup)
                                    <x-tailwind-status.status color="yellow">
                                        راه اندازی شده
                                    </x-tailwind-status.status>
                                @else
                                    <x-tailwind-status.status color="red">
                                        درحال راه اندازی
                                    </x-tailwind-status.status>
                                @endif
                            </x-slot>

                            <x-slot name="rslot">
                                <div class="w-full flex justify-start items-center">
                                    <div>
                                        <img src="{{ $device->getIcon() }}" class="w-16 h-16">
                                    </div>
                                    <div>

                                        دستگاه
                                        {{ $device->type->name }}
                                    </div>
                                </div>

                            </x-slot>

                            <x-slot name="title">
                            </x-slot>

                            <p class="my-1 text-sm">
                                آخرین ارتباط (دمای دریافتی)
                                :
                                @if($device->hole)
                                    {{ verta($device->getLastTempDateTime())->formatDifference() }}
                                    در
                                    {{ verta($device->getLastTempDateTime())->formatJalaliDatetime() }}
                                @endif
                            </p>
                            <p>
                              @if($device->hole)  [{{ $device->hole->lat }}, {{ $device->hole->lon }}] @endif
                            </p>

                            <x-slot name="badges">
                                <x-tailwind-badge.badge class="m-1 p-1" color="gray">
                                    چاه
                                    :
                                    @if($device->hole)
                                        {{ $device->hole->Name }}, {{ $device->Place }}
                                    @else
                                        بدون چاه
                                    @endif
                                </x-tailwind-badge.badge>
                                <x-tailwind-badge.badge class="m-1 p-1" color="green">
                                    گیاه
                                    :
                                    {{ $device->Giah }}
                                </x-tailwind-badge.badge>
                                <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                                    باتری
                                    :
                                    {{ $device->Battry_Charge ?? '--' }}٪
                                </x-tailwind-badge.badge>
                                <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                                    آنتن
                                    :
                                    {{ $device->Last_Antena_Percent ?? '--' }}٪
                                </x-tailwind-badge.badge>
                                <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                                    سریال
                                    :
                                    {{ $device->Serial ?? '' }}
                                </x-tailwind-badge.badge>
                                <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                                    کد
                                    :
                                    {{ $device->code ?? '' }}
                                </x-tailwind-badge.badge>
                                <x-tailwind-badge.badge class="m-1 p-1" color="pink">
                                    وضعیت
                                    :
                                    {{ $device->getIconstate()??'' }}
                                </x-tailwind-badge.badge>
                            </x-slot>

                            <x-slot name="buttons">
                                {{--                        <x-tailwind-btn.link-btn--}}
                                {{--                            href="{{ route('nAdmin.edit-device', $device) }}"--}}
                                {{--                            color="purple"--}}
                                {{--                            class="p-1 mr-auto">--}}
                                {{--                            <x-icons.edit class="w-4 h-4"></x-icons.edit>--}}
                                {{--                        </x-tailwind-btn.link-btn>--}}
                                <x-tailwind-btn.link-btn
                                    href="{{ route('nAdmin.show-device', $device) }}"
                                    color="purple"
                                    tooltip="نمایش  جزئیات دستگاه "
                                    class="p-1 mr-auto">
                                    <x-icons.view class="w-4 h-4"></x-icons.view>
                                </x-tailwind-btn.link-btn>
                            </x-slot>
                        </x-tailwind-list.item>
                    @endforeach
                </x-tailwind-list.list>
            </div>

{{--            <div class="mt-2">{{ $devices->links() }}</div>--}}

        </div>



</div>
