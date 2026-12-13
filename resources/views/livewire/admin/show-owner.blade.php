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

                let map = createMap('map', '{{ $owner->hole->lat }}', '{{ $owner->hole->lon }}', 15);

                let place = addMarker(map, '{{ $owner->hole->lat }}', '{{ $owner->hole->lon }}', '{{ $owner->hole->Name }}', 'http://maps.google.com/mapfiles/kml/pal2/icon13.png');

                markers.push(place);

                texts['{{$owner->hole->id}}'] =
                    '#{{ $owner->hole->id }} : {{ $owner->hole->Name }}';

                infos.push(addInfo(map, place, texts['{{$owner->hole->id}}']));

                @foreach($owner->pieces as $piece)
                        @if($piece->field)

                    places['{{$owner->hole->id}}-{{$piece->id}}'] = addMarker(map, '{{ $piece->location->latitude }}', '{{ $piece->location->longitude }}', '{{ $piece->Name }}', 'http://maps.google.com/mapfiles/kml/pal2/icon12.png');

                markers.push(places['{{$owner->hole->id}}-{{$piece->id}}']);

                polygons.push(addPolygon(map, [
                    @foreach($piece->field->getGeometries()[0]->getGeometries() as $gps)
                    {{--createLatLon('{{$gps->getLat()}}', '{{$gps->getLng()}}'),--}}
                    createLatLon('{{$gps->latitude}}', '{{$gps->longitude}}'),
                    @endforeach
                ]));

                texts['{{$owner->hole->id}}-{{$piece->id}}'] =
                    '#{{ $piece->id }} : {{ $piece->Name }}'
                    + '<br>' +
                    'مساحت' + ': ' + '{{$piece->area}}'
                    + '<br>' +
                    'محصول' + ': ' + '{{$piece->product->full_name}}';

                infos.push(addInfo(map, places['{{$owner->hole->id}}-{{$piece->id}}'], texts['{{$owner->hole->id}}-{{$piece->id}}']));

                @endif
                @endforeach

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
            <x-tailwind-tab.back-link url="{{ route('nAdmin.owners') }}"/>
            <x-tailwind-tab.button index="1">کشاورز</x-tailwind-tab.button>
            <x-tailwind-tab.button index="2">نماینده کشاورز</x-tailwind-tab.button>
            <x-tailwind-tab.button index="3">اطلاع رسانی</x-tailwind-tab.button>
            <x-tailwind-tab.button index="5">بیشتر</x-tailwind-tab.button>
            <x-tailwind-tab.button index="6">
                <a href="{{ route('nAdmin.pieces', ['oid'=>$owner->id]) }}">
                    قطعات
                </a>
            </x-tailwind-tab.button>
        </x-tailwind-tab.bar>


        <x-tailwind-tab.contents>

            <x-tailwind-tab.content index="1">
                <livewire:admin.forms.edit-owner :owner="$owner"/>
            </x-tailwind-tab.content>

            <x-tailwind-tab.content index="2">
                <livewire:admin.forms.edit-owner-worker :owner="$owner"/>
            </x-tailwind-tab.content>

            <x-tailwind-tab.content index="3">
                <livewire:admin.forms.edit-owner-inform-period :owner="$owner"/>
            </x-tailwind-tab.content>

            <x-tailwind-tab.content index="5">
                <div class="block md:grid md:grid-cols-4 md:gap-2">

                    <a href="{{ route('nAdmin.pieces', ['oid'=>$owner->id]) }}"
                       class="block w-full text-center px-2 py-10 rounded-lg bg-blue-200 shadow">
                        قطعات
                    </a>
                    <a href="{{ route('nAdmin.i-sms', ['from'=>$owner->Mobile1]) }}"
                       class="block w-full text-center px-2 py-10 rounded-lg bg-blue-200 shadow">
                        پیام های دریافتی
                    </a>
                    <a href="{{ route('nAdmin.o-sms', ['to'=>$owner->Mobile1]) }}"
                       class="block w-full text-center px-2 py-10 rounded-lg bg-blue-200 shadow">
                        پیام های ارسالی
                    </a>
                    <a href="{{ route('nAdmin.o-calls', ['to'=>$owner->Mobile1]) }}"
                       class="block w-full text-center px-2 py-10 rounded-lg bg-blue-200 shadow">
                        تماس های خروجی
                    </a>

                    @if($owner->Mobile2)
                        <a href="{{ route('nAdmin.i-sms', ['from'=>$owner->Mobile2]) }}"
                           class="block w-full text-center px-2 py-10 rounded-lg bg-blue-200 shadow">
                            پیام های دریافتی نماینده کشاورز
                        </a>
                        <a href="{{ route('nAdmin.o-sms', ['to'=>$owner->Mobile2]) }}"
                           class="block w-full text-center px-2 py-10 rounded-lg bg-blue-200 shadow">
                            پیام های ارسالی نماینده کشاورز
                        </a>
                        <a href="{{ route('nAdmin.o-calls', ['to'=>$owner->Mobile2]) }}"
                           class="block w-full text-center px-2 py-10 rounded-lg bg-blue-200 shadow">
                            تماس های خروجی نماینده کشاورز
                        </a>
                    @endif
                </div>
            </x-tailwind-tab.content>
            <x-tailwind-tab.content index="6">

            </x-tailwind-tab.content>
        </x-tailwind-tab.contents>

    </x-tailwind-tab.tab>
</div>
