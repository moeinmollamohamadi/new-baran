<div>

    @push('scripts')

        @include('scripts.google.map')

        <script>

            let kmls = [];
            let polygons = [];
            let circles = [];
            let markers = [];
            let infos = [];

            function showMap() {

                let texts = [];
                let places = [];

                let map = createMap('map', '{{ $device->getLat() }}', '{{ $device->getLon() }}', 15);

                let place = addMarker(map, '{{ $device->getLat() }}', '{{ $device->getLon() }}', '{{ $device->type->name }}', 'http://maps.google.com/mapfiles/kml/pal2/icon13.png');

                markers.push(place);

                {{--texts['{{$owner->hole->id}}'] =--}}
                {{--    '#{{ $owner->hole->id }} : {{ $owner->hole->Name }}';--}}

                {{--infos.push(addInfo(map, place, texts['{{$owner->hole->id}}']));--}}

                {{--@foreach($owner->pieces as $piece)--}}
                {{--    @if($piece->field)--}}

                {{--    places['{{$owner->hole->id}}-{{$piece->id}}'] = addMarker(map, '{{ $piece->location->latitude }}', '{{ $piece->location->longitude }}', '{{ $piece->Name }}', 'http://maps.google.com/mapfiles/kml/pal2/icon12.png');--}}

                {{--markers.push(places['{{$owner->hole->id}}-{{$piece->id}}']);--}}

                {{--polygons.push(addPolygon(map, [--}}
                {{--    @foreach($piece->field->getGeometries()[0]->getGeometries() as $gps)--}}
                {{--    createLatLon('{{$gps->latitude}}', '{{$gps->longitude}}'),--}}
                {{--    @endforeach--}}
                {{--]));--}}

                {{--texts['{{$owner->hole->id}}-{{$piece->id}}'] =--}}
                {{--    '#{{ $piece->id }} : {{ $piece->Name }}'--}}
                {{--    +'<br>'+--}}
                {{--    'مساحت'+': '+'{{$piece->area}}'--}}
                {{--    +'<br>'+--}}
                {{--    'محصول'+': '+'{{$piece->product->full_name}}';--}}

                {{--infos.push(addInfo(map, places['{{$owner->hole->id}}-{{$piece->id}}'], texts['{{$owner->hole->id}}-{{$piece->id}}']));--}}

                {{--@endif--}}
                {{--@endforeach--}}

            }
        </script>

    @endpush

    <div class="mt-2 text-center bg-white shadow rounded-md overflow-hidden">
        <div wire:ignore id="map" class="z-0" style="height: 55vh">
            نقشه!
        </div>
    </div>

    <x-tailwind-tab.tab class="mt-2">

        <x-tailwind-tab.bar>
            <x-tailwind-tab.back-link url="{{ route('nAgent.devices') }}"/>
            @if(!$state)
                <x-tailwind-tab.button index="1">اخرین وضعیت</x-tailwind-tab.button>
            @endif

            @if(!$alert)
                <x-tailwind-tab.button index="2">هشدارها</x-tailwind-tab.button>
            @endif

            @if(!$config&&$device->type->PIR ==1)
                <x-tailwind-tab.button index="3">کانفیگ</x-tailwind-tab.button>
            @endif
        </x-tailwind-tab.bar>


        <x-tailwind-tab.contents>

            @if(!$state)

                <x-tailwind-tab.content index="1">

                    <div class="grid gap-2 grid-cols-1 md:grid-cols-2 lg:grid-cols-3">

                        <div class="bg-white shadow rounded-md p-2">
                            <div class="flex flex-col">
                        <span class="text-gray-500 text-xs">
                            وضعیت چاه
                        </span>
                                <span class="mt-2">
                            @if($hole)
                                        {{ $hole->Status ==1 ? 'روشن' : 'خاموش' }}
                                    @else
                                        --
                                    @endif
                        </span>
                            </div>
                        </div>

                        <div class="bg-white shadow rounded-md p-2">
                            <div class="flex flex-col">
                        <span class="text-gray-500 text-xs">
                            برق چاه
                        </span>
                                <span class="mt-2">
                            @if($hole)
                                        {{ $hole->AcStatus ==1 ? 'وصل' : 'قطع' }}
                                    @else
                                        --
                                    @endif
                        </span>
                            </div>
                        </div>

                        <div class="bg-white shadow rounded-md p-2">
                            <div class="flex flex-col">
                        <span class="text-gray-500 text-xs">
                            پمپ چاه
                        </span>
                                <span class="mt-2">
                            @if($hole)
                                        {{ $hole->PumpStatus ==1 ? 'روشن' : 'خاموش' }}
                                    @else
                                        --
                                    @endif
                        </span>
                            </div>
                        </div>

                        <div class="bg-white shadow rounded-md p-2">
                            <div class="flex flex-col">
                        <span class="text-gray-500 text-xs">
                            آخرین ارتباط (دمای دریافتی)
                        </span>
                                <span class="mt-2">
                            @if($hole)
                                        {{ verta($device->getLastTempDateTime())->formatDifference() }}
                                        در
                                        {{ verta($device->getLastTempDateTime())->formatJalaliDatetime() }}
                                    @endif
                        </span>
                            </div>
                        </div>

                        <div class="bg-white shadow rounded-md p-2">
                            <div class="flex flex-col">
                        <span class="text-gray-500 text-xs">
                            آخرین هشدار شارژ سیم کارت
                        </span>
                                <span class="mt-2">
                                {{ verta($device->getLastSimChargeAlertDateTime())->formatDifference() }}
                                در
                                {{ verta($device->getLastSimChargeAlertDateTime())->formatJalaliDatetime() }}
                        </span>
                            </div>
                        </div>

                        <div class="bg-white shadow rounded-md p-2">
                            <div class="flex flex-col">
                        <span class="text-gray-500 text-xs">
                            هشدار پمپ
                        </span>
                                <span class="mt-2">
                            @if($device->Repeat1516())
                                        فعال
                                    @else
                                        غیرفعال
                                    @endif
                        </span>
                            </div>
                        </div>

                        <div class="bg-white shadow rounded-md p-2">
                            <div class="flex flex-col">
                        <span class="text-gray-500 text-xs">
                            باتری
                        </span>
                                <span class="mt-2">
                            {{ $device->Battry_Charge ?? '--' }}٪
                        </span>
                            </div>
                        </div>

                        <div class="bg-white shadow rounded-md p-2">
                            <div class="flex flex-col">
                        <span class="text-gray-500 text-xs">
                            آنتن
                        </span>
                                <span class="mt-2">
                            {{ $device->Last_Antena_Percent ?? '--' }}٪
                        </span>
                            </div>
                        </div>

                        <div class="bg-white shadow rounded-md p-2">
                            <div class="flex flex-col">
                        <span class="text-gray-500 text-xs">
                            گیاه
                        </span>
                                <span class="mt-2">
                            {{ $device->Giah }}
                        </span>
                            </div>
                        </div>

                        <div class="bg-white shadow rounded-md p-2">
                            <div class="flex flex-col">
                        <span class="text-gray-500 text-xs">
                            اپراتور سیم کارت
                        </span>
                                <span class="mt-2">
                            {{ $device->Sim_Operator }}
                        </span>
                            </div>
                        </div>

                        <div class="bg-white shadow rounded-md p-2">
                            <div class="flex flex-col">
                        <span class="text-gray-500 text-xs">
                            سریال
                        </span>
                                <span class="mt-2">
                            {{ $device->Serial }}
                        </span>
                            </div>
                        </div>

                        <div class="bg-white shadow rounded-md p-2">
                            <div class="flex flex-col">
                        <span class="text-gray-500 text-xs">
                            نوع دستگاه
                        </span>
                                <span class="mt-2">
                            {{ $device->type->name }}
                        </span>
                            </div>
                        </div>

                        <div class="bg-white shadow rounded-md p-2">
                            <div class="flex flex-col">
                        <span class="text-gray-500 text-xs">
                            نوع دستگاه
                        </span>
                                <span class="mt-2">
                            {{ $device->Place }}
                        </span>
                            </div>
                        </div>

                        <div class="bg-white shadow rounded-md p-2">
                            <div class="flex flex-col">
                        <span class="text-gray-500 text-xs">
                            چاه
                        </span>
                                <span class="mt-2">
                            @if($hole)
                                        {{ $hole->Name }}
                                    @else
                                        --
                                    @endif
                        </span>
                            </div>
                        </div>
                        <div class="bg-white shadow rounded-md p-2">
                            <div class="flex flex-col">
                        <span class="text-gray-500 text-xs">
                            آخرین به روز رسانی
                        </span>
                                <span class="mt-2">
                           @if($hole->ph_date_modify)
                                        {{str_replace('-','/',explode(' ',verta($hole->ph_date_modify))[0])}}
                                    @else
                                        تاریخ
                                        بازدیدی ثبت نشده
                                    @endif
                        </span>
                            </div>
                        </div>

                    </div>

                </x-tailwind-tab.content>

            @endif

            @if(!$alert)
                <x-tailwind-tab.content index="2">
                    <livewire:admin.show-device-alerts :device="$device"/>
                </x-tailwind-tab.content>
            @endif

            @if(!$config && $device->type->PIR ==1)
                <x-tailwind-tab.content index="3">
                    <livewire:agent.forms.edit-device-config :device="$device"/>
                </x-tailwind-tab.content>
            @endif


        </x-tailwind-tab.contents>

    </x-tailwind-tab.tab>
</div>
