<div>

    @push('head')
        <link rel="stylesheet" href="{{url('leaflet/leaflet.css')}}"/>
        <script src="{{url('leaflet/leaflet.js')}}"></script>
        <script src="{{url('leaflet/lottie-player.js')}}"></script>
        <link rel="stylesheet" href="{{ asset('leafet_plugins/leaflet.css') }}"/>
        <script src="{{ asset('leafet_plugins/leafet.js') }}"></script>

        {{--        js/Leaflet.draw-1.0.4/src--}}

        <script src="/js/Leaflet.UTM-1.0.0/L.LatLng.UTM.js"></script>

        <script src="/js/Leaflet.draw-1.0.4/src/Leaflet.draw.js"></script>
        <script src="/js/Leaflet.draw-1.0.4/src/Leaflet.Draw.Event.js"></script>
        <link rel="stylesheet" href="/js/Leaflet.draw-1.0.4/src/leaflet.draw.css"/>

        <script src="/js/Leaflet.draw-1.0.4/src/Toolbar.js"></script>
        <script src="/js/Leaflet.draw-1.0.4/src/Tooltip.js"></script>

        <script src="/js/Leaflet.draw-1.0.4/src/ext/GeometryUtil.js"></script>
        <script src="/js/Leaflet.draw-1.0.4/src/ext/LatLngUtil.js"></script>
        <script src="/js/Leaflet.draw-1.0.4/src/ext/LineUtil.Intersect.js"></script>
        <script src="/js/Leaflet.draw-1.0.4/src/ext/Polygon.Intersect.js"></script>
        <script src="/js/Leaflet.draw-1.0.4/src/ext/Polyline.Intersect.js"></script>
        <script src="/js/Leaflet.draw-1.0.4/src/ext/TouchEvents.js"></script>

        <script src="/js/Leaflet.draw-1.0.4/src/draw/DrawToolbar.js"></script>
        <script src="/js/Leaflet.draw-1.0.4/src/draw/handler/Draw.Feature.js"></script>
        <script src="/js/Leaflet.draw-1.0.4/src/draw/handler/Draw.SimpleShape.js"></script>
        <script src="/js/Leaflet.draw-1.0.4/src/draw/handler/Draw.Polyline.js"></script>
        <script src="/js/Leaflet.draw-1.0.4/src/draw/handler/Draw.Marker.js"></script>
        <script src="/js/Leaflet.draw-1.0.4/src/draw/handler/Draw.Circle.js"></script>
        <script src="/js/Leaflet.draw-1.0.4/src/draw/handler/Draw.CircleMarker.js"></script>
        <script src="/js/Leaflet.draw-1.0.4/src/draw/handler/Draw.Polygon.js"></script>
        <script src="/js/Leaflet.draw-1.0.4/src/draw/handler/Draw.Rectangle.js"></script>


        <script src="/js/Leaflet.draw-1.0.4/src/edit/EditToolbar.js"></script>
        <script src="/js/Leaflet.draw-1.0.4/src/edit/handler/EditToolbar.Edit.js"></script>
        <script src="/js/Leaflet.draw-1.0.4/src/edit/handler/EditToolbar.Delete.js"></script>

        <script src="/js/Leaflet.draw-1.0.4/src/Control.Draw.js"></script>

        <script src="/js/Leaflet.draw-1.0.4/src/edit/handler/Edit.Poly.js"></script>
        <script src="/js/Leaflet.draw-1.0.4/src/edit/handler/Edit.SimpleShape.js"></script>
        <script src="/js/Leaflet.draw-1.0.4/src/edit/handler/Edit.Rectangle.js"></script>
        <script src="/js/Leaflet.draw-1.0.4/src/edit/handler/Edit.Marker.js"></script>
        <script src="/js/Leaflet.draw-1.0.4/src/edit/handler/Edit.CircleMarker.js"></script>
        <script src="/js/Leaflet.draw-1.0.4/src/edit/handler/Edit.Circle.js"></script>

        <link rel="stylesheet" href="https://unpkg.com/leaflet-search@2.3.7/dist/leaflet-search.src.css" />
        <script src="https://unpkg.com/leaflet-search@2.3.7/dist/leaflet-search.src.js"></script>

        <script src='https://api.mapbox.com/mapbox.js/plugins/leaflet-fullscreen/v1.0.1/Leaflet.fullscreen.min.js'></script>
        <link href='https://api.mapbox.com/mapbox.js/plugins/leaflet-fullscreen/v1.0.1/leaflet.fullscreen.css' rel='stylesheet' />

    @endpush

    @push('scripts')
        <script>
            // window.onload = function () {

                const mapper = (item) => {
                    return {
                        x: item.utm().x,
                        y: item.utm().y,
                        zone: item.utm().zone,
                        band: item.utm().band,
                        southHemi: item.utm().southHemi,
                    }
                };

                let polygonLayer = null;

                const initial = () => {

                    let map = L.map('map', {
                        fullscreenControl: true,
                        maxZoom: 30,
                    }).setView([{{$owner->hole->lat}}, {{$owner->hole->lon}}], 14);

                    L.tileLayer('https://api.mapbox.com/styles/v1/{id}/tiles/{z}/{x}/{y}?access_token={accessToken}', {
                        attribution: '<span>کاوشگران</span>',
                        maxZoom: 25,
                        id: 'mapbox/satellite-v9',
                        tileSize: 512,
                        zoomOffset: -1,
                        accessToken: 'pk.eyJ1IjoiYW1pcmlsaWRhbjc4IiwiYSI6ImNqdDBpZDJpOTBoNzczem14dHJteWkxeTEifQ.c6s_pTTmyL6HSnCj-_jNgA'
                    }).addTo(map);

                    var marker = L.marker([{{$owner->hole->lat}}, {{$owner->hole->lon}}]).addTo(map);

                    drawnItems = L.featureGroup().addTo(map);

                    map.addControl(new L.Control.Draw({
                        position: 'topright',
                        edit: {
                            featureGroup: drawnItems,
                            poly: {
                                allowIntersection: false
                            },
                            polyline: false,
                            rectangle: false,
                            circle: false,
                            marker: false,
                            circlemarker: false,
                        },
                        draw: {
                            polygon: {
                                allowIntersection: false,
                                showArea: true
                            },
                            polyline: false,
                            rectangle: false,
                            circle: false,
                            marker: false,
                            circlemarker: false,
                        }
                    }));

                    map.on(L.Draw.Event.CREATED, (event) => {

                        if (polygonLayer) map.removeLayer(polygonLayer);

                        polygonLayer = event.layer;

                        let polygon = event.layer.getLatLngs()[0];

                        let area = Number(L.GeometryUtil.geodesicArea(polygon)).toFixed(2);
                        let monopolygon = polygon.map(mapper);

                        Livewire.emit('areaUpdated', area);

                        Livewire.emit('polygonUpdated', monopolygon);

                        drawnItems.addLayer(polygonLayer);
                    });

                    map.on(L.Draw.Event.EDITED, (event) => {


                        event.layers.eachLayer(function (layer) {

                            polygonLayer = layer;

                            let polygon = layer.getLatLngs()[0];

                            let area = Number(L.GeometryUtil.geodesicArea(polygon)).toFixed(2);
                            let monopolygon = polygon.map(mapper);

                            Livewire.emit('areaUpdated', area);

                            Livewire.emit('polygonUpdated', monopolygon);
                        });
                    });

                    map.on(L.Draw.Event.DELETED, (event) => {

                        event.layers.eachLayer(function (layer) {

                            polygonLayer = null;

                            Livewire.emit('areaUpdated', 0);

                            Livewire.emit('polygonUpdated', []);
                        });
                    });

                    return map;
                }

                var map = initial();

                Livewire.on('polygonStored', function (poly) {

                    if (polygonLayer) map.removeLayer(polygonLayer);

                    let latlngs = poly.map((item) => {

                        return L.utm(item.x, item.y, item.zone, item.band, item.southHemi).latLng()
                    });

                    polygonLayer = L.polygon(latlngs, {color: 'green', weight: 8,});

                    let area = Number(L.GeometryUtil.geodesicArea(latlngs)).toFixed(2);

                    Livewire.emit('areaUpdated', area);

                    drawnItems.addLayer(polygonLayer);

                });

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

            // }
        </script>
    @endpush

    <div>

        <x-form-section class="grid-cols-3" submit="store">

            <x-slot name="title">
                ثبت قطعه جدید
            </x-slot>

            <x-slot name="description">

            </x-slot>


                <x-slot   name="form">

                    <div class="col-span-3 sm:col-span-3">
                        <x-label for="hole" value="چاه"/>
                        <x-input id="hole" disabled type="text" class="mt-1 block w-full"
                                 value="{{ $hole->id }} {{ $hole->Name }} - {{ $hole->township->standard_name }}"/>
                        <x-input-error for="hole" class="mt-2"/>
                    </div>

                    <div class="col-span-3 sm:col-span-3">
                        <x-label for="owner" value="کشاورز"/>
                        <x-input id="owner" disabled type="text" class="mt-1 block w-full"
                                 value="{{ $owner->full_name }} {{ $owner->Mobile1 }}"/>
                        <x-input-error for="owner" class="mt-2"/>
                    </div>

                    <div class="col-span-3 sm:col-span-3">

                        <x-label for="product" value="محصول"/>


                        <x-global.button type="button" class="bg-white mt-2 border-1 border-gray-500"
                                         @click="showModal('product-select')" :text="$this->productTitle"/>

                        <x-global.modal id="product-select" class="w-auto sm:w-1/2 m-4">
                            <livewire:select-product modal="product-select" :pid="$product_id"/>
                        </x-global.modal>
                    </div>

                    <div class="col-span-3 sm:col-span-3">
                        <x-label for="name" value="نام قطعه"/>
                        <x-input id="name" type="text" class="mt-1 block w-full" wire:model.lazy="name"/>
                        <x-input-error for="name" class="mt-2"/>
                    </div>

                    <div class="col-span-3 sm:col-span-3">
                        <x-label for="tree_old" value="عمر درخت"/>
                        <x-input id="tree_old" type="number" class="mt-1 block w-full" wire:model.lazy="tree_old"/>
                        <x-input-error for="tree_old" class="mt-2"/>
                    </div>

                    <div class="col-span-3 sm:col-span-3">
                        <x-label for="jens_khak" value="جنس خاک"/>
                        <select
                                wire:model.lazy="soil"
                                name="soil"
                                id="soil"
                                class="form-input rounded-md shadow-sm mt-1 block w-full"
                        >
                            @foreach(\App\Models\SoilType::all() as $soil)
                                <option value="{{ $soil['id'] }}">{{ $soil['name'] }}</option>
                            @endforeach
                        </select>
                        <x-input-error for="soil" class="mt-2"/>
                    </div>

                    <div class="col-span-6 sm:col-span-6 rounded overflow-hidden">
                        <div wire:ignore id="map" class="z-0" style="height: 65vh">
                            نقشه!
                        </div>
                    </div>

                    <hr class="my-2 col-span-6 sm:col-span-4">

                    @foreach($polygon as $index => $point)
                        <div class="col-span-6">
                            <x-label for="point_{{$index}}" value="نقطه {{ $index+1 }}"/>
                            <div class="grid grid-cols-8" style="direction: ltr">
                                <span class="p-2 col-span-1 text-right">x:</span>
                                <input
                                        name="point[][x]"
                                        id="point_{{$index}}_x"
                                        class="form-input rounded-md shadow-sm text-left inline-block col-span-3"
                                        type="text"
                                        wire:model.debounce.300ms="polygon.{{ $index }}.x"
                                >
                                <span class="p-2 col-span-1 text-right">y:</span>
                                <input
                                        name="point[][y]"
                                        id="point_{{$index}}_y"
                                        class="form-input rounded-md shadow-sm text-left inline-block col-span-3"
                                        type="text"
                                        wire:model.debounce.300ms="polygon.{{ $index }}.y"
                                >
                                <span class="p-2 col-span-1 text-right">zone:</span>
                                <input
                                        name="point[][zone]"
                                        id="point_{{$index}}_zone"
                                        class="form-input rounded-md shadow-sm text-left inline-block col-span-3"
                                        type="text"
                                        wire:model.debounce.300ms="polygon.{{ $index }}.zone"
                                >
                                <span class="p-2 col-span-1 text-right">band:</span>
                                <input
                                        name="point[][band]"
                                        id="point_{{$index}}_band"
                                        class="form-input rounded-md shadow-sm text-left inline-block col-span-3"
                                        type="text"
                                        wire:model.debounce.300ms="polygon.{{ $index }}.band"
                                >
                            </div>
                        </div>
                        <hr class="my-2 col-span-6 sm:col-span-4">
                    @endforeach

                    <div class="col-span-6 sm:col-span-4">
                        <x-label for="area" value="مساحت"/>
                        <x-input id="area" type="number" step="any" class="mt-1 block w-full" wire:model.lazy="area"/>
                        <x-input-error for="area" class="mt-2"/>
                    </div>

                </x-slot>

                <x-slot name="actions">

                    <x-action-message class="ml-3" on="saved">
                        ذخیره شد.
                    </x-action-message>

                    <x-button wire:click="addPoint"
                              type="button"
                              color="yellow"
                              class="ml-2 p-2"
                    >
                        افزودن نقطه
                    </x-button>

                    <x-button color="green" class="p-2">
                        ذخیره
                    </x-button>
                </x-slot>


        </x-form-section>

    </div>
</div>
