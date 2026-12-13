<link rel="stylesheet" href="{{ asset('leafet_plugins/leaflet.css') }}"/>
<script src="{{ asset('leafet_plugins/leafet.js') }}"></script>

<script src='https://api.mapbox.com/mapbox.js/plugins/leaflet-fullscreen/v1.0.1/Leaflet.fullscreen.min.js'></script>
<link href='https://api.mapbox.com/mapbox.js/plugins/leaflet-fullscreen/v1.0.1/leaflet.fullscreen.css'
      rel='stylesheet'/>

{{--<script src="{{ asset('leafet_plugins/esri-leaflet.js') }}"></script>--}}

{{--<link rel="stylesheet" href="{{ asset('leafet_plugins/MarkerCluster.css') }}"/>--}}
{{--<link rel="stylesheet" href="{{ asset('leafet_plugins/MarkerCluster.Default.css') }}"/>--}}
{{--<script src="{{ asset('leafet_plugins/leaflet.markercluster.js') }}"></script>--}}

<script>

    @if(!empty($map_holes))
    var map = L.map('mapid', {
        fullscreenControl: true,
        maxZoom: 18
    }).setView([{{$map_holes[0]['lat']}}, {{$map_holes[0]['lon']}}], 10);
    @else
    var map = L.map('mapid', {
        fullscreenControl: true,
        maxZoom: 18
    }).setView([30, 30], 10);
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

    holeMarker.on('mouseout', function (e) {
        document.getElementById('info-pane').innerHTML = 'قطعه یا چاهی انتخاب نشده';
    });
    holeMarker.on('mouseover', function (e) {
        document.getElementById('info-pane').innerHTML = "@include('components.map.holeComponent',['hole' => $hole , 'color' => 'text-color'])";
    });


        <?php
        $hole = \App\Models\Hole::query()->find($hole['hole']['id']);
        $today = now()->toDateString();
        $lastWeek = now()->subWeek()->toDateString();
        $hid = $hole['id'];
        $name = $hole['Name'];
        ?>
    @if( $is_admin == true )
    holeMarker.bindPopup("@include('components.map.boltonAdmin',
                    [
                        'holeName' => $name,
                        'currentYear' => verta()->year,
                        'prevYear' => verta()->subYear()->year,
                        'weeks' => farmersWeek(),
                        'currentDate' => verta()->format('Y/m/d'),
                        'currentTime' => verta()->formatTime(),
                        'sumZeroToSevenTemp' => intval( \App\Repository\TempRepository::sumSefrTaHaftTempInHours($hid) / 60 ),
                        'sumHighTemp' => intval( \App\Repository\TempRepository::sumHighTempEmsalInHours($hid)  / 60 ),
                        'sumLowTemp' => intval( \App\Repository\TempRepository::sumZirSefrTempInHours($hid) / 60 ),
                        'sumZeroToSevenTempWeek' => intval( \App\Repository\TempRepository::getSumTempSefrTaHaftInMinutes($hole_id, $today ,$lastWeek) / 60 ),
                        'sumHighTempWeek' => intval( \App\Repository\TempRepository::getSumTempHighInMinutes($hole_id, $today ,$lastWeek) / 60 ),
                        'sumLowTempWeek' => intval( \App\Repository\TempRepository::getSumTempZirSefrInMinutes($hole_id, $today ,$lastWeek) / 60 ),
                        'sumZeroToSevenTempGerminate' => 'در حال پیاده سازی',
                        'sumHighTempGerminate' => 'در حال پیاده سازی',
                        'sumLowTempGerminate' => 'در حال پیاده سازی',
                        'lastTemp' => \App\Models\HoleTemp::getTodayHoleLastTemp($hid),
                        'minTemp' => \App\Models\HoleTemp::getTodayHoleMinTemp($hid),
                        'maxTemp' => \App\Models\HoleTemp::getTodayHoleMaxTemp($hid),
                        'avgTemp' => \App\Models\HoleTemp::getTodayHoleAvgTemp($hid),
                        'humanity' => $hole['LastRotobat'],
                        'windSpeed' => $hole['LastWindSpeed'],
                        'maxWindSpeed' => 'یافت نشد',
                        'evaporation' => 'یافت نشد',
                        'sumRain' => 0,
                     ])", {autoClose: true, open: false});//.openPopup();
    @endif


    @endif

    @endforeach

    @foreach($pieces as $piece)
    // create a red polygon from an array of LatLng points

        <?php

    if (!empty($piece['piece']) && !empty($piece['owner']) && !empty($piece['hole']) && !empty($piece['device'])){
        $hole = $piece['piece']->hole;

        $today = now()->toDateString();
        $lastWeek = now()->subWeek()->toDateString();
        $hid = $hole['id'];
        $name = $hole['Name'];
        ?>

        try {
        var latlngs = [@foreach( $piece['points'] as $point) [{{ $point['lat'] }}, {{ $point['lon'] }}], @endforeach];

        @if( $piece['niaz'] < 30 )
        var polygon = L.polygon(latlngs, {color: 'green', weight: 8,}).addTo(map);
        @elseif( $piece['niaz'] < 60 )
        var polygon = L.polygon(latlngs, {color: 'yellow', weight: 8,}).addTo(map);
        @else
        var polygon = L.polygon(latlngs, {color: 'red', weight: 8,}).addTo(map);
        @endif

        polygon.setStyle({fillColor: 'transparent'});

        map.fitBounds(polygon.getBounds());

        polygon.on('mouseout', function (e) {
            document.getElementById('info-pane').innerHTML = 'قطعه یا چاهی انتخاب نشده';
        });

        polygon.on('mouseover', function (e) {
            document.getElementById('info-pane').innerHTML = "@include('components.map.pieceComponent',['piece' => $piece])";
        });

        @if( $is_admin == false )
        polygon.bindPopup("<style> .bolton > *{ text-wrap: none !important; } .card{ width: 100% }</style><div class='container mx-0 px-0 bolton'> <div class='row'> <div class='col-12'> <ul class='nav nav-tabs nav-justified md-tabs indigo' id='myTabJust' role='tablist'> <li class='nav-item'> <a class='nav-link active' id='home-tab-just' data-toggle='tab' href='#home-just' role='tab' aria-controls='home-just' aria-selected='true'>مشخصات باغ</a> </li> <li class='nav-item'> <a class='nav-link' id='profile-tab-just' data-toggle='tab' href='#profile-just' role='tab' aria-controls='profile-just' aria-selected='false'>اطلاعات هواشناسی</a> </li> <li class='nav-item'> <a class='nav-link' id='contact-tab-just' data-toggle='tab' href='#contact-just' role='tab' aria-controls='contact-just' aria-selected='false'>گذشته جوی</a> </li> </ul> <div class='tab-content card pt-5' id='myTabContentJust'> <div class='tab-pane fade show active' id='home-just' role='tabpanel' aria-labelledby='home-tab-just'> <div class='col-12 text-center py-4 text-white primary-color-dark '> <h6> ایستگاه <span class='bold font-underline h4' > {{ $name }} </span> </h6> </div> <div class='col-12 text-center py-4 text-white primary-color-dark '> <h6> باغ <span class='bold font-underline h4' > {{ $piece['piece']->Name }} </span> </h6> </div> <div class='col-12 text-center py-4 text-white primary-color-dark '> <h6> سال زراعی {{ verta()->year }} - {{ verta()->subYear()->year }} , هفته {{ farmersWeek() }} </h6> </div> <div class='col-12 text-center py-4 text-white primary-color-dark '> <h6> تاریخ {{ verta()->format('Y/m/d') }} , ساعت {{ verta()->formatTime() }} </h6> </div> </div> <div class='tab-pane fade' id='profile-just' role='tabpanel' aria-labelledby='profile-tab-just'> <table class='table table-bordered my-0 py-0'> <thead class='success-color text-white'> <tr class='text-center'> <th scope='col'>دمای هوا</th> <th scope='col'>حداکثر دما</th> <th scope='col'>متوسط دما</th> </tr> </thead> <tbody class=' text-white' > <tr class='info-color text-center'> <th scope='row'> {{ round(\App\Models\HoleTemp::getTodayHoleLastTemp($hid) ,2) }}</th> <th scope='row'> {{ round(\App\Models\HoleTemp::getTodayHoleMinTemp($hid) ,2) }}</th> <th scope='row'> {{ round(\App\Models\HoleTemp::getTodayHoleMaxTemp($hid) ,2) }}</th>  </tr> </tbody> </table> <table class='table table-bordered my-0 py-0'> <thead class='success-color text-white'> <tr class='text-center'> <th scope='col'>حداقل دما</th> <th scope='col'>رطوبت نسبی</th> {{--                        <th scope='col'>تبخیر و تعرق</th>--}} <th scope='col'>سرعت باد</th> {{--                        <th scope='col'>حداکثر سرعت باد</th>--}} <th scope='col'>مجموع باران</th> </tr> </thead> <tbody class=' text-white' > <tr class='info-color text-center'> <th scope='row'> {{ round(\App\Models\HoleTemp::getTodayHoleAvgTemp($hid) ,2) }}</th> <th scope='row'> {{ round($hole['LastRotobat'] ,2) }}</th> {{--                        <th scope='row'>{{ $evaporation }}</th>--}} <th scope='row'> {{ round($hole['LastWindSpeed'] ,2) }}</th> {{--                        <th scope='row'>{{ $maxWindSpeed }}</th>--}} <th scope='row'> {{ round(0 ,2) }}</th> </tr> </tbody> </table> </div> <div class='tab-pane fade' id='contact-just' role='tabpanel' aria-labelledby='contact-tab-just'> <table class='table table-bordered my-0 py-0'> <thead class='success-color lighten-2'> <tr class='text-center text-white'> <th scope='col'>مجموع واحد های حرارتی (درجه / روز)</th> <th scope='col'>هفتگی</th> <th scope='col'>سال زراعی</th> <th scope='col'>از جوانه زدن</th> </tr> </thead> <tbody> {{--                    <tr class='text-center text-white warning-color'>--}} {{--                        <th scope='row'>بالاتر ار صفر درجه</th>--}} {{--                        <th scope='ow'></th>--}} {{--                        <th scope='ow'></th>--}} {{--                        <th scope='row'></th>--}} {{--                    </tr>--}} <tr class='text-center text-white warning-color'> <th scope='row'>بین 0-7 درجه</th> <th scope='row'>{{ intval( \App\Repository\TempRepository::sumSefrTaHaftTempInHours($hid) / 60 ) }}</th> <th scope='row'>{{ intval( \App\Repository\TempRepository::sumSefrTaHaftTempInHours($hid) / 60 ) }}</th> <th scope='row'>{{ 0 }}</th> </tr> <tr class='text-center text-white warning-color'> <th scope='row'>بالاتر از 37 درجه</th> <th scope='row'>{{ intval( \App\Repository\TempRepository::getSumTempHighInMinutes($hid, $today ,$lastWeek) / 60 ) }}</th> <th scope='row'>{{ 0 }}</th> <th scope='row'>در حال پیاده سازی</th> </tr> {{--                    <tr class='text-center text-white warning-color'>--}} {{--                        <th scope='row'>مجموع ساعات آفتابی</th>--}} {{--                        <th scope='ow'></th>--}} {{--                        <th scope='row'></th>--}} {{--                        <th scope='row'></th>--}} {{--                    </tr>--}} <tr class='text-center text-white warning-color'> <th scope='row'>زیر صفر</th> <th scope='row'>{{ intval( \App\Repository\TempRepository::getSumTempZirSefrInMinutes($hid, $today ,$lastWeek) / 60 ) }}</th> <th scope='row'>{{ intval( \App\Repository\TempRepository::sumZirSefrTempInHours($hid) / 60 ) }}</th> <th scope='row'>در حال پیاده سازی</th> </tr> </tbody> </table> </div> </div> </div> </div> </div>", {autoClose: true});
        @endif

    } catch (e) {
        console.log(" اطلاعات gps قطعه {{ $piece['name'] }} نادرست است");
    }
    <?php }
    else{
        ?>
    toastr.error('اطلاعات نقشه کامل بارگذازی نشد کد 101', 'خطا')

    <?php }
        ?>


    @endforeach


</script>
