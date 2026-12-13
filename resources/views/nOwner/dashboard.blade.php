@extends('layouts.tailwind-owner')

@section('content')
    {{--

        @push('head')
        @endpush

        <div wire:ignore class="mt-4">
            <div id="map" class="z-0 overflow-hidden rounded" style="height: 60vh;">نقشه!</div>
        </div>

        @push('scripts')

            <script src="{{ url('js/UTMLatLngFront.js') }}"></script>
            <script async defer
                    src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAEqSfLXYO0QDIkyFA3UowAOXZiBlX5z5c&callback=showMap"></script>

            <script>

                function clearList(list) {
                    while (list.length > 0) list.pop().setMap(null);
                }
                function addKml(map,url) {
                    let kml = new google.maps.KmlLayer(url, {
                        suppressInfoWindows: true,
                        preserveViewport: false,
                        map: map
                    });
                    return kml;
                }

                function addPolygon(map,path = [], stroke = "#ffad24", fill = "#0cffc2") {
                    let poly = new google.maps.Polygon({
                        path: path,
                        strokeColor: stroke,
                        strokeOpacity: 0.9,
                        strokeWeight: 3,
                        fillColor: fill,
                        fillOpacity: 0.3,
                        map: map
                    });
                    return poly;
                }

                function addCircle(map,lat, lon, radius = 1) {
                    let cir = new google.maps.Circle({
                        strokeColor: '#FF0000',
                        strokeOpacity: 0.8,
                        strokeWeight: 3,
                        fillColor: '#FF0000',
                        fillOpacity: 0.3,
                        map: map,
                        center: new google.maps.LatLng(lat, lon),
                        radius: radius,
                    });
                    return cir;
                }

                function addMarker(map,lat, lon, title = null, icon = null) {
                    let mark = new google.maps.Marker({
                        position: new google.maps.LatLng(lat, lon),
                        title: title,
                        icon: icon,
                        map: map,
                    });
                    return mark;
                }

                function addInfo(map,marker, content = null) {
                    let inf = new google.maps.InfoWindow({
                        content: content,
                    });
                    inf.open(map, marker);
                    return inf;
                }

                function distance(lat1, lng1, lat2, lng2) {

                    var R = 6371e3; // metres

                    var φ1 = lat1 * Math.PI / 180;
                    var φ2 = lat2 * Math.PI / 180;
                    var Δφ = (lat2 - lat1) * Math.PI / 180;
                    var Δλ = (lng2 - lng1) * Math.PI / 180;

                    var a = Math.sin(Δφ / 2) * Math.sin(Δφ / 2) +
                        Math.cos(φ1) * Math.cos(φ2) *
                        Math.sin(Δλ / 2) * Math.sin(Δλ / 2);
                    var c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));

                    var d = R * c;

                    return d.toFixed(2);
                }

                function createMap(id = 'map') {

                    var mapCanvas = document.getElementById(id);
                    var mapOptions = {

                        center: new google.maps.LatLng(30.3671401, 56.1314514),
                        zoom: 5,
                        mapTypeId: google.maps.MapTypeId.HYBRID,
                        mapTypeControl: false,
                        streetViewControl: false,
                        zoomControl: true,
                        panControl: false,
                    };

                    return new google.maps.Map(mapCanvas, mapOptions);
                }

                let kmls = [];
                let polygons = [];
                let circles = [];
                let markers = [];
                let infos = [];

                function showMap() {

                    let map = createMap();

                    // Livewire.emit('requestDraw','');

                    // map.addListener('click', (event) => {
                    //
                    //     let lat = event.latLng.lat();
                    //     let lon = event.latLng.lng();
                    //
                    //     console.log('clicked:', lat, lon);
                    // });

                    // Livewire.on('reDrawMap', (data) => {
                    //    clearList(markers);
                    //         clearList(infos);
                    //         clearList(kmls);
                    //         clearList(polygons);
                    //         clearList(circles);
                    // });

    --}}
    {{--                @foreach(\App\CodeBase\SessionManager\LoginManager::get_owner()->getHolesCollection() as $i => $hole)--}}{{--


    --}}
    {{--                let placeMark{{$i}} = addMarker(map, {{ $hole->getLat() }}, {{ $hole->getLon() }}, '{{ $hole->Name }}', null);--}}{{--


    --}}
    {{--                markers.push(placeMark{{$i}});--}}{{--


    --}}
    {{--                let text{{$i}} = "چاه: " + "{{ $hole->Name }}";--}}{{--


    --}}
    {{--                infos.push(addInfo(map, placeMark{{$i}}, text{{$i}}));--}}{{--


    --}}
    {{--                @endforeach--}}{{--

                }

            </script>
        @endpush
    --}}


    {{--
    <x-breadcrumb.bar>
        <x-breadcrumb.parent href="{{ route('nOwner.dashboard') }}">
            <x-icons.home class="inline w-5 h-5" />
            پنل کشاورز
        </x-breadcrumb.parent>
        <x-breadcrumb.child href="#">
            میزکار
        </x-breadcrumb.child>
    </x-breadcrumb.bar>
    --}}


    <livewire:owner.show-dashboard/>

@endsection
