{{--    plugin for full screen leafet --}}
<script src='https://api.mapbox.com/mapbox.js/plugins/leaflet-fullscreen/v1.0.1/Leaflet.fullscreen.min.js'></script>
<link href='https://api.mapbox.com/mapbox.js/plugins/leaflet-fullscreen/v1.0.1/leaflet.fullscreen.css'
      rel='stylesheet'/>
{{--    plugin for full screen leafet --}}

<script>

    var map = L.map('mapid', {
        fullscreenControl: true,
    });

    @if(!empty($map_holes))
    map.setView([{{$map_holes[0]['lat']}}, {{$map_holes[0]['lon']}}], 13);
    @else
    map.setView([30, 30], 13);
    @endif

    L.tileLayer('https://api.tiles.mapbox.com/v4/{id}/{z}/{x}/{y}.png?access_token={accessToken}', {
        attribution: '<span>Kavoshgaran</span>',
        maxZoom: 18,
        // id: 'mapbox/streets-v11',
        id: 'mapbox.satellite',
        accessToken: 'pk.eyJ1IjoiYW1pcmlsaWRhbjc4IiwiYSI6ImNqdDBpZDJpOTBoNzczem14dHJteWkxeTEifQ.c6s_pTTmyL6HSnCj-_jNgA'
    }).addTo(map);

    const iconTree = L.icon({
        iconUrl: '{{asset('img/tree.png')}}',
        iconSize: [25, 25],
        iconAnchor: [22, 22],
        popupAnchor: [-5, -20]
    });

    @foreach($map_holes as $hole)

    var icon = L.icon({
        iconUrl: '{{ $hole['hole']->getIcon()  }}',
        iconSize: [70, 80],
        iconAnchor: [22, 22],
        popupAnchor: [13, -20]
    });

    @if( $hole['device'] == null )
    console.log('"چاه بدونه دستگاه در سیستم ثبت شده"');
    @else
    var holeMarker = L.marker([{{ $hole['lat'] }}, {{ $hole['lon'] }}], {icon: icon}).addTo(map);
    holeMarker.bindPopup("<table class='table table-bordered text-white text-nowrap'> <tbody> <tr> <th scope='row'>چاه </th> <td>{{ $hole['hole']->Name }}</td> </tr> <tr> <th scope='row'>دما  </th> <td>{{ $hole['device']->getLastTemp() }}</td> </tr> <tr> <th scope='row'>سرعت باد   </th> <td>{{ $hole['device']->getLastWind() }}</td> </tr> <tr> <th scope=='row'>رطوبت</th> <td>{{ $hole['device']->getLastRotoobat() }}</td> </tr> <tr> <th scope=='row'>{{ 'به پنل جدید مراجعه بفرمایید' }}</th> <td>{{ 'به پنل جدید مراجعه بفرمایید' }}</td> </tr> <tr> <th scope=='row'>آخرین ارتباط</th> <td>{{ str_replace('00:00:00','',str_replace('-','/',$hole['device']->getLastConnection() == 'تا به حال ارتباطی نداشته' ? $hole['device']->getLastConnection($hole['hole']->hid) : verta($hole['device']->getLastConnection($hole['hole']->hid)))) }}</td> </tr> </tbody> </table>", {autoClose: true}).openPopup();
    @endif

    @endforeach

    @foreach($pieces as $piece)

    var marker = L.marker([{{ $piece['centerLat'] }}, {{ $piece['centerLon'] }}], {icon: iconTree}).addTo(map);

    marker.bindPopup("<div style='text-align:center ; '><b style='font-size: 14px'>قطعه {{ $piece['name'] }} چاه {{ $piece['hole']->Name }}</b> ", {autoClose: true}).openPopup();

    // create a red polygon from an array of LatLng points
    try {
        var latlngs = [@foreach( $piece['points'] as $point) [{{ $point['lat'] }}, {{ $point['lon'] }}], @endforeach];
        var polygon = L.polygon(latlngs, {color: 'green', weight: 8,}).addTo(map);
        // zoom the map to the polygon
        map.fitBounds(polygon.getBounds());
    } catch (e) {
        console.log(" اطلاعات gps قطعه {{ $piece['name'] }} نادرست است");
    }

    @endforeach

</script>
