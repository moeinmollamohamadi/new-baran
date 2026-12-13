<div>
    <a
            wire:ignore
            class="block "
            style="overflow: hidden"
            href="{{ url(route('nOwner.select-piece')) }}">
        {{--
                <div class="mt-4">
                    <div class="flex flex-wrap ">
                        <div class="w-full flex-shrink mb-2 ">

                            <div class="w-full overflow-hidden text-right shadow rounded-md bg-white border border-gray-300 bg-green-50">

                                <div class="flex items-center overflow-hidden">
                                    <div class="ml-2">
                                        <div class="w-full flex-column">
                                            <div id="piece_85_map" class="lg:w-40 w-24 h-24 leaflet-container leaflet-touch leaflet-retina leaflet-fade-anim leaflet-touch-zoom" style="z-index: 0; position: relative;" >
                                                نقشه!
                                                <div class="leaflet-pane leaflet-map-pane" style="transform: translate3d(0px, 0px, 0px);">
                                                    <div class="leaflet-pane leaflet-tile-pane">
                                                        <div class="leaflet-layer " style="z-index: 1; opacity: 1;">
                                                            <div class="leaflet-tile-container leaflet-zoom-animated" style="z-index: 25; transform: translate3d(0px, 0px, 0px) scale(1);">
                                                                <img alt="" role="presentation" src="https://api.mapbox.com/styles/v1/mapbox/satellite-v9/tiles/15/21752/13040?access_token=pk.eyJ1IjoiYW1pcmlsaWRhbjc4IiwiYSI6ImNqdDBpZDJpOTBoNzczem14dHJteWkxeTEifQ.c6s_pTTmyL6HSnCj-_jNgA" class="leaflet-tile leaflet-tile-loaded" style="width: 512px; height: 512px; transform: translate3d(-319px, -101px, 0px); opacity: 1;"></div>
                                                        </div>
                                                    </div>
                                                    <div class="leaflet-pane leaflet-shadow-pane"></div>
                                                    <div class="leaflet-pane leaflet-overlay-pane">
                                                        <svg pointer-events="none" class="leaflet-zoom-animated" width="173" height="115" viewBox="-14 -10 173 115" style="transform: translate3d(-14px, -10px, 0px);"><g><path class="leaflet-interactive" stroke="darkgreen" stroke-opacity="1" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" fill="none" d="M75 2L27 60L73 93L118 39z"></path></g></svg></div><div class="leaflet-pane leaflet-marker-pane"></div><div class="leaflet-pane leaflet-tooltip-pane"></div><div class="leaflet-pane leaflet-popup-pane"></div><div class="leaflet-proxy leaflet-zoom-animated" style="transform: translate3d(1.11374e+07px, 6.67663e+06px, 0px) scale(32768);"></div></div><div class="leaflet-control-container"><div class="leaflet-top leaflet-left"></div><div class="leaflet-top leaflet-right"></div><div class="leaflet-bottom leaflet-left"></div><div class="leaflet-bottom leaflet-right"><div class="leaflet-control-attribution leaflet-control"><a href="https://leafletjs.com" title="A JS library for interactive maps">Leaflet</a> | <span>کاوشگران</span></div></div></div></div>
                                        </div>
                                    </div>

                                    <div class="mx-0 flex-grow grid gap-1 overflow-hidden">

                                        <div class="flex flex-wrap flex-row-reverse">


                                            <span class="w-full md:mx-auto md:w-auto"></span>

                                            <h3 class="w-full md:w-auto font-bold text-right">
                                                فیلترشده بر اساس باغ
                                                {{ Piece::query()->find(SessionManager::getPieceId())->Name }}، چاه {{ Piece::query()->find(SessionManager::getPieceId())->hole->Name }}
                                            </h3>

                                            <div class="w-full text-xs flex flex-wrap items-center justify-right">

                                                <span class="flex text-yellow-500 border border-yellow-300 text-center rounded-md m-1 p-1">
                                                        جنس خاک
                                                        :
                                                        {{auth()->user()->SelectedPieceOwner()->soil_name}}
                                                </span>

                                                <span class="flex text-pink-500 border border-pink-300 text-center rounded-md m-1 p-1">
                                                    مساحت باغ:
                                                    {{auth()->user()->SelectedPieceOwner()->area}}
                                                    مترمربع
                                                </span>

                                                <span class="flex text-blue-500 border border-blue-300 text-center rounded-md m-1 p-1">
                                                    سن باغ:
                                                    {{auth()->user()->SelectedPieceOwner()->tree_old}}
                                                    سال
                                                </span>

                                                <span class="flex text-green-500 border border-green-300 text-center rounded-md m-1 p-1">
                                                    نوع محصول:
                                                    {{auth()->user()->SelectedPieceOwner()->product->full_name ?? "محصول ثبت نشده است!" }}
                                                </span>

                                                <div class="w-full h-2 md:hidden"></div>

                                                <div class="mr-auto flex-row-reverse"></div>
                                            </div>

                                        </div>



                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>
        --}}

        <div class="mt-4">
            <x-tailwind-list.list>

                <x-tailwind-list.item class="bg-green-50">
                    {{--
                                        <x-slot name="rslot" >
                                            <div wire:ignore id="piece_{{ auth()->user()->SelectedPieceOwner()->id }}_map" class="w-full" style="height: 20vh">
                                                نقشه!
                                            </div>

                                        </x-slot>
                    --}}

                    <x-slot name="status">

                        {{--
                                                <x-tailwind-status.status color="green">
                                                    بروزرسانی:
                                                    {{verta(auth()->user()->SelectedPieceOwner()->updated_at)}}
                                                </x-tailwind-status.status>
                        --}}

                    </x-slot>

                    <x-slot name="title" class="text-sm">
                        درحال نشان دادن اطلاعات
                        چاه
                        {{ \App\Models\Piece::query()->find(\Kavoshgaran\Session\SessionManager::getPieceId())->hole->Name }}
                        -
                        باغ
                        {{ \App\Models\Piece::query()->find(\Kavoshgaran\Session\SessionManager::getPieceId())->Name }}
                        هستیم
                    </x-slot>

                    <p class="text-sm">

                    </p>

                    {{--
                                        <x-slot name="badges">
                                            <x-tailwind-badge.badge class="m-1 p-1" color="green">
                                                نوع محصول:
                                                {{auth()->user()->SelectedPieceOwner()->product->full_name ?? "محصول ثبت نشده است!"}}
                                            </x-tailwind-badge.badge>

                                            <x-tailwind-badge.badge class="m-1 p-1" color="gray">
                                                جنس خاک
                                                :
                                                {{auth()->user()->SelectedPieceOwner()->soil_name}}
                                            </x-tailwind-badge.badge>

                                            <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                                                @php($sen=Hekmatinasser\Verta\Verta::instance()->year - verta(auth()->user()->SelectedPieceOwner()->created_at)->format('Y'))

                                                سن باغ:
                                                {{auth()->user()->SelectedPieceOwner()->tree_old+$sen}}
                                                سال
                                            </x-tailwind-badge.badge>

                                            <x-tailwind-badge.badge class="m-1 p-1" color="pink">
                                                مساحت باغ:
                                                {{auth()->user()->SelectedPieceOwner()->area}}
                                                مترمربع
                                            </x-tailwind-badge.badge>



                                        </x-slot>
                    --}}


                </x-tailwind-list.item>

            </x-tailwind-list.list>
        </div>

    </a>

    {{--
        @push('head')
            <link rel="stylesheet" href="{{ asset('leafet_plugins/leaflet.css') }}"/>
            <script src="{{ asset('leafet_plugins/leafet.js') }}"></script>

            <script src='https://api.mapbox.com/mapbox.js/plugins/leaflet-fullscreen/v1.0.1/Leaflet.fullscreen.min.js'></script>
            <link href='https://api.mapbox.com/mapbox.js/plugins/leaflet-fullscreen/v1.0.1/leaflet.fullscreen.css' rel='stylesheet'/>

        @endpush

        <script>

            const mapper = (target, marker, polygon) => {

                let map = L.map(target, { zoomControl: false }).setView(marker, 14);

                L.tileLayer('https://api.mapbox.com/styles/v1/{id}/tiles/{z}/{x}/{y}?access_token={accessToken}', {
                    attribution: '<span>کاوشگران</span>',
                    maxZoom: 25,
                    id: 'mapbox/satellite-v9',
                    tileSize: 512,
                    zoomOffset: -1,
                    accessToken: 'pk.eyJ1IjoiYW1pcmlsaWRhbjc4IiwiYSI6ImNqdDBpZDJpOTBoNzczem14dHJteWkxeTEifQ.c6s_pTTmyL6HSnCj-_jNgA'
                }).addTo(map);

                if(false) L.marker(marker).addTo(map);

                if(polygon){

                    var field = L.polygon(polygon, {color: 'darkgreen', fill: false}).addTo(map);

                    // zoom the map to the polygon
                    map.fitBounds(field.getBounds());
                }
                map.scrollWheelZoom.disable();
                map.dragging.disable();

                return map;
            }
            let polygons = [];
            let markers = [];
            let maps = [];
            polygons[{{ auth()->user()->SelectedPieceOwner()->id }}] = [

                    @foreach(auth()->user()->SelectedPieceOwner()->field[0] as $gps)
                [
                    parseFloat("{{$gps->getLat()}}"),
                    parseFloat("{{$gps->getLng()}}"),
                ],
                @endforeach
            ];
            markers[{{ auth()->user()->SelectedPieceOwner()->id }}] = [

                parseFloat("{{auth()->user()->SelectedPieceOwner()->hole->getLat()}}"),
                parseFloat("{{auth()->user()->SelectedPieceOwner()->hole->getLon()}}"),
            ];
            maps[{{ auth()->user()->SelectedPieceOwner()->id }}] = mapper('piece_{{ auth()->user()->SelectedPieceOwner()->id }}_map', markers[{{ auth()->user()->SelectedPieceOwner()->id }}], polygons[{{ auth()->user()->SelectedPieceOwner()->id }}]);

        </script>

    --}}
</div>


