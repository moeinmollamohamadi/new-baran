<div id="scroll">

    @push('scripts')
        <script src="{{url('leaflet/leaflet.js')}}"></script>
    <script src="{{url('leaflet/lottie-player.js')}}"></script>
    <script src="{{url('swiper/package/swiper-bundle.min.js')}}"></script>
    <script src="{{url('gauge/gauge.js')}}"></script>
    <script src="{{url('gauge/gauge.min.js')}}"></script>


    <script type="text/javascript">

            Livewire.on('refresh_sent', () => {
                var seconds = 30;
                setInterval(function () {
                    if (seconds >= 0)
                        document.getElementById('timer').innerHTML = seconds--;
                }, 1100);
                setTimeout(function () {

                    window.location.href = window.location;
                }, 30000);
            })

        </script>
        <script type="text/javascript">
            Livewire.on('refresh_Soil', () => {
                var seconds = 30;
                setInterval(function () {
                    if (seconds >= 0)
                        document.getElementById('refreshSoil').innerHTML = seconds--;
                }, 1100);
                setTimeout(function () {

                    window.location.href = window.location;
                }, 30000);
            })
        </script>
        <script type="text/javascript">

            Livewire.on('refresh_sent3', () => {
                var seconds = 30;
                setInterval(function () {
                    if (seconds >= 0)
                        document.getElementById('timer3').innerHTML = seconds--;
                }, 1100);
                setTimeout(function () {

                    window.location.href = window.location;
                }, 30000);
            })

        </script>






        <script type="text/javascript">
            var opts = {

                colorStop: void 0,
                gradientType: 0,
                generateGradient: true,
                // customize pointer
                pointer: {
                    length: 0.5,
                    strokeWidth: 0.035,
                    iconScale: 1.0
                },

                // static labels
                staticLabels: {
                    labels: [0, 20, 40, 60, 80, 100],
                    fractionDigits: 0
                },

                // static zones
                staticZones: [
                    {strokeStyle: "#fff", min: 0, max: 20},
                    {strokeStyle: "#fff", min: 20, max: 40},
                    {strokeStyle: "#fff", min: 40, max: 60},
                    {strokeStyle: "#fff", min: 60, max: 80},
                    {strokeStyle: "#fff", min: 80, max: 100},
                ],

                // render ticks
                renderTicks: {
                    divisions: 7,
                    divWidth: 1.1,
                    divLength: 0.7,
                    divColor: '#333333',
                    subDivisions: 3,
                    subLength: 0.5,
                    subWidth: 0.6,
                    subColor: '#666666'
                },

                // the span of the gauge arc
                angle: 0.1,


                // line thickness
                lineWidth: 0.24,

                // radius scale
                radiusScale: 0.7,

                // font size
                fontSize: 40,

                // if false, max value increases automatically if value > maxValue
                limitMax: false,

                // if true, the min value of the gauge will be fixed
                limitMin: false,

                // High resolution support
                highDpiSupport: true
            };
            var target = document.getElementById('rotobat'); // your canvas element
            var gauge = new Gauge(target).setOptions(opts); // create sexy gauge!
            gauge.maxValue = 100; // set max gauge value
            gauge.setMinValue(0);  // set min value
            gauge.set({{$rotobat??0}}); // set actual value
        </script>



        <script>

            const mapper = (target, marker, polygon) => {

                let map = L.map(target, {zoomControl: false}).setView(marker, 14);

                L.tileLayer('https://api.mapbox.com/styles/v1/{id}/tiles/{z}/{x}/{y}?access_token={accessToken}', {
                    attribution: '<span>کاوشگران</span>',
                    maxZoom: 25,
                    id: 'mapbox/satellite-v9',
                    tileSize: 512,
                    zoomOffset: -1,
                    accessToken: 'pk.eyJ1IjoiYW1pcmlsaWRhbjc4IiwiYSI6ImNqdDBpZDJpOTBoNzczem14dHJteWkxeTEifQ.c6s_pTTmyL6HSnCj-_jNgA'
                }).addTo(map);

                if (false) L.marker(marker).addTo(map);

                if (polygon) {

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


            polygons[{{ $piece->id }}] = [

                    @foreach($piece->field->getGeometries()[0]->getGeometries() as $gps)
                [
                    parseFloat("{{$gps->latitude}}"),
                    parseFloat("{{$gps->longitude}}"),
                ],
                @endforeach
            ];

            markers[{{ $piece->id }}] = [

                parseFloat("{{$hole->lat}}"),
                parseFloat("{{$hole->lon}}"),
            ];

            maps[{{ $piece->id }}] = mapper('piece_{{ $piece->id }}_map', markers[{{ $piece->id }}], polygons[{{ $piece->id }}]);


        </script>



    @endpush
    @push('head')
            <link rel="stylesheet" href="{{'leaflet/leaflet.css'}}"/>
            <link rel="stylesheet" href="{{url('leaflet/leaflet.css')}}"/>
            <link href="{{url('swiper/package/swiper-bundle.min.css')}}" rel="stylesheet"/>

            <style>
            .card {
                transition: all 0.3s ease-in-out;
            }
            .card:hover {
                transform: scale(1.05);
                box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            }
            .update-text {
                color: #6B7280; /* Gray color */
            }
            .refresh-btn {
                background: linear-gradient(90deg, #1DB954, #1DB954);
            }
        </style>

        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">

        <style>
            .border-dotted {
                border: 2px dotted #00c0c3
            }

            .bg-cav {
                {{--background-image:url('{{url('img/logo23.png')}}');--}}

background: #1e671c;
                color: #fff;
                /*background-position: center;*/
                /*background-size: 30%;*/
                /*background-color: #fff;*/
                /*background-repeat: no-repeat;*/
            }

            #chartdiv {
                width: 2000%;
                height: 0px;
            }

        </style>
        <style>
            .button-91 {
                color: #fff;
                padding: 5px 8px;
                background-color: #0027b9;
                background-image: radial-gradient(93% 87% at 87% 89%, rgba(0, 0, 0, 0.23) 0%, transparent 86.18%), radial-gradient(66% 66% at 26% 20%, rgba(255, 255, 255, 0.55) 0%, rgba(255, 255, 255, 0) 69.79%, rgba(255, 255, 255, 0) 100%);
                box-shadow: inset -3px -3px 9px rgba(255, 255, 255, 0.25), inset 0px 3px 9px rgba(255, 255, 255, 0.3), inset 0px 1px 1px rgba(255, 255, 255, 0.6), inset 0px -8px 36px rgba(0, 0, 0, 0.3), inset 0px 1px 5px rgba(255, 255, 255, 0.6), 2px 19px 31px rgba(0, 0, 0, 0.2);
                border-radius: 14px;
                font-weight: bold;
                font-size: 12px;

                border: 0;

                user-select: none;
                -webkit-user-select: none;
                touch-action: manipulation;

                cursor: pointer;
            }

            .button-41 {
                background-color: initial;
                background-image: linear-gradient(-180deg, #00D775, #00BD68);
                box-shadow: rgba(0, 0, 0, 0.1) 0 2px 4px;
                color: #FFFFFF;
                cursor: pointer;
                display: inline-block;
                font-size: 13px;
                line-height: 100%;
                outline: 0;
                overflow: hidden;
                padding: 10px 12px 10px;
                pointer-events: auto;
                position: relative;
                text-align: center;
                touch-action: manipulation;
                user-select: none;
                -webkit-user-select: none;
                vertical-align: top;
                white-space: nowrap;
                z-index: 9;
                border: 1px solid #2A8387;
                border-radius: 4px;

            }

            .button-41:hover {
                background: #00bd68;
            }
            /* CSS */
            .button-25 {
                background-color: #36A9AE;
                background-image: linear-gradient(#37ADB2, #329CA0);
                border: 1px solid #2A8387;
                border-radius: 4px;
                box-shadow: rgba(0, 0, 0, 0.12) 0 1px 1px;
                color: #FFFFFF;
                cursor: pointer;
                display: block;
                font-size: 13px;
                line-height: 100%;
                margin: 0;
                outline: 0;
                padding: 10px 12px 10px;
                text-align: center;
                transition: box-shadow .05s ease-in-out,opacity .05s ease-in-out;
                user-select: none;
                -webkit-user-select: none;
                touch-action: manipulation;
            }

            .button-25:hover {
                box-shadow: rgba(255, 255, 255, 0.3) 0 0 2px inset, rgba(0, 0, 0, 0.4) 0 1px 2px;
                text-decoration: none;
                transition-duration: .15s, .15s;
            }
            .button-91:hover {
                box-shadow: rgba(255, 255, 255, 0.3) 0 0 2px inset, rgba(0, 0, 0, 0.4) 0 1px 2px;
                text-decoration: none;
                transition-duration: .15s, .15s;
            }

            .button-25:active {
                box-shadow: rgba(0, 0, 0, 0.15) 0 2px 4px inset, rgba(0, 0, 0, 0.4) 0 1px 1px;
            }

            .button-25:disabled {
                cursor: not-allowed;
                opacity: .6;
            }

            .button-25:disabled:active {
                pointer-events: none;
            }

            .button-25:disabled:hover {
                box-shadow: none;
            }
        </style>

        <style>
            .timeline {
                margin: 50px 0;
                list-style-type: none;
                display: flex;
                padding: 0;
                text-align: center;
            }

            .timeline li {
                transition: all 200ms ease-in;
            }

            .timestamp {
                width: 100%;
            / / for flexible width margin-bottom: 20 px;
                padding: 0px 40px;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                font-weight: 100;
            }

            .status {
                padding: 0px 40px;
                display: flex;
                justify-content: center;
                border-top: 4px solid #3e70ff;
                position: relative;
                transition: all 200ms ease-in;
            }

            .status span {
                font-weight: 600;
                padding-top: 20px;
            }

            .status span:before {
                content: '';
                width: 25px;
                height: 25px;
                background-color: #e8eeff;
                border-radius: 25px;
                border: 4px solid #3e70ff;
                position: absolute;
                top: -15px;
                left: calc(50% - 12px);
            / / align circle to center transition: all 200 ms ease-in;
            }

        </style>
        <style>
            .r ol {
                margin: 0;
                list-style: none;
                padding: 0;
                --hue: 1;
                --unit: 1rem;
            }

            .r h1 {
                text-align: center;
            }

            .r p {
                line-height: 1.3;
            }

            .r .event-date {
                margin: 0 0 0.25rem;
                font-weight: bold;
            }

            .r .event-description {
                margin: 0;
            }

            .r .old {
                background-color: rgba(105, 124, 255, 0.4);
                border-color: rgba(105, 124, 255, 0.4);
            }

            .r .now {
                background-color: rgba(82, 229, 89, 0.4);
                border-color: rgba(82, 229, 89, 0.4);
            }

            .r .next {
                background-color: rgba(204, 204, 204, 0.5);
                border-color: rgba(204, 204, 204, 0.5);
            }

            .r li {
                --height: 10rem;
                position: relative;
                display: block;
                /*background-color: hsl(calc(var(--hue) * 360 / 20), 90%, 75%);*/
                /*border-color: hsl(calc(var(--hue) * 360 / 20), 90%, 75%);*/
                border-radius: 15px;
                padding: 1rem;
                margin: 2rem 0;
            }

            .r li::before {
                content: "";
                background-color: inherit;
                position: absolute;
                display: block;
                width: var(--unit);
                height: var(--unit);
                top: 100%;
                left: calc(50% - (var(--unit) / 2));
            }

            .r li::after {
                content: "";
                position: absolute;
                display: block;
                top: calc(100% + var(--unit));
                left: calc(50% - (var(--unit)));
                border: var(--unit) solid transparent;
                border-top-color: inherit;
            }

            .r li:last-child::before,
            .r li:last-child::after {
                content: none;
            }

            .r li:nth-child(20n + 1) {
                --hue: 1;
            }

            .r li:nth-child(20n + 2) {
                --hue: 2;
            }

            .r li:nth-child(20n + 3) {
                --hue: 3;
            }

            .r li:nth-child(20n + 4) {
                --hue: 4;
            }

            .r li:nth-child(20n + 5) {
                --hue: 5;
            }

            .r li:nth-child(20n + 6) {
                --hue: 6;
            }

            .r li:nth-child(20n + 7) {
                --hue: 7;
            }

            .r li:nth-child(20n + 8) {
                --hue: 8;
            }

            .r li:nth-child(20n + 9) {
                --hue: 9;
            }

            .r li:nth-child(20n + 10) {
                --hue: 10;
            }

            .r li:nth-child(20n + 11) {
                --hue: 11;
            }

            .r li:nth-child(20n + 12) {
                --hue: 12;
            }

            .r li:nth-child(20n + 13) {
                --hue: 13;
            }

            .r li:nth-child(20n + 14) {
                --hue: 14;
            }

            .r li:nth-child(20n + 15) {
                --hue: 15;
            }

            .r li:nth-child(20n + 16) {
                --hue: 16;
            }

            .r li:nth-child(20n + 17) {
                --hue: 17;
            }

            .r li:nth-child(20n + 18) {
                --hue: 18;
            }

            .r li:nth-child(20n + 19) {
                --hue: 19;
            }

            .r li:nth-child(20n + 20) {
                --hue: 20;
            }

            @media (min-width: 550px) and (max-width: 899px) {
                .r li {
                    margin: 1rem;
                    width: calc(50% - 2rem);
                    float: left;
                    min-height: var(--height);
                }

                .r li:nth-child(4n + 3),
                .r li:nth-child(4n + 4) {
                    float: right;
                }

                .r li:nth-child(4n + 1)::before {
                    top: calc(var(--height) / 2 + var(--unit) / 2);
                    left: 100%;
                }

                .r li:nth-child(4n + 1)::after {
                    top: calc(var(--height) / 2);
                    left: calc(100% + (var(--unit)));
                    border: var(--unit) solid transparent;
                    border-left-color: inherit;
                }

                .r li:nth-child(4n + 3)::before {
                    top: calc(var(--height) / 2 + var(--unit) / 2);
                    left: -1rem;
                }

                .r li:nth-child(4n + 3)::after {
                    top: calc(var(--height) / 2);
                    left: -3rem;
                    border: var(--unit) solid transparent;
                    border-right-color: inherit;
                }
            }

            @media (min-width: 900px) and (max-width: 1199px) {
                .r li {
                    margin: 1rem;
                    width: calc(33.33% - 2rem);
                    float: left;
                    min-height: 10rem;
                }

                .r li:nth-child(6n + 4),
                .r li:nth-child(6n + 5),
                .r li:nth-child(6n + 6) {
                    float: right;
                }

                .r li:nth-child(6n + 1)::before,
                .r li:nth-child(6n + 2)::before {
                    top: calc(var(--height) / 2 + var(--unit) / 2);
                    left: 100%;
                }

                .r li:nth-child(6n + 1)::after,
                .r li:nth-child(6n + 2)::after {
                    top: 1.5rem;
                    left: calc(100% + (var(--unit)));
                    border: var(--unit) solid transparent;
                    border-left-color: inherit;
                }

                .r li:nth-child(6n + 4)::before,
                .r li:nth-child(6n + 5)::before {
                    top: calc(var(--height) / 2 + var(--unit) / 2);
                    left: -1rem;
                }

                .r li:nth-child(6n + 4)::after,
                .r li:nth-child(6n + 5)::after {
                    top: calc(var(--height) / 2);
                    left: -3rem;
                    border: var(--unit) solid transparent;
                    border-right-color: inherit;
                }
            }

            @media (min-width: 1200px) {
                .r ol {
                    max-width: 1600px;
                    margin: 0 auto;
                }

                .r li {
                    margin: 1rem;
                    width: calc(20% - 2rem);
                    float: right;
                    min-height: 10rem;
                }

                .r li:nth-child(10n + 9),
                .r li:nth-child(10n + 10),
                .r li:nth-child(10n + 6),
                .r li:nth-child(10n + 7),
                .r li:nth-child(10n + 8) {
                    float: left;
                }

                .r li:nth-child(10n + 8)::before,
                .r li:nth-child(10n + 6)::before,
                .r li:nth-child(10n + 9)::before,
                .r li:nth-child(10n + 7)::before {

                    top: calc(var(--height) / 2 + var(--unit) / 2);
                    left: 100%;
                }

                .r li:nth-child(10n + 8)::after,
                .r li:nth-child(10n + 9)::after,
                .r li:nth-child(10n + 6)::after,
                .r li:nth-child(10n + 7)::after {
                    top: calc(var(--height) / 2);
                    left: calc(100% + (var(--unit)));
                    border: var(--unit) solid transparent;
                    border-left-color: inherit;
                }

                .r li:nth-child(10n + 1)::before,
                .r li:nth-child(10n + 2)::before,
                .r li:nth-child(10n + 4)::before,
                .r li:nth-child(10n + 3)::before {
                    top: calc(var(--height) / 2 + var(--unit) / 2);
                    left: -1rem;
                }

                .r li:nth-child(10n + 1)::after,
                .r li:nth-child(10n + 2)::after,
                .r li:nth-child(10n + 4)::after,
                .r li:nth-child(10n + 3)::after {

                    top: calc(var(--height) / 2);
                    left: -3rem;
                    border: var(--unit) solid transparent;
                    border-right-color: inherit;
                }
            }

            .bg-weather {
                background-color: #0f234b;
            }
        </style>
        <style>
            .bg-green-c {
                background: #20bb1b;
            }

            .bg-blue-c {
                background: #1b53bb;
            }

            .bg-yellow-c {
                background: #fbbf24;
            }
            .bg-yellow-c-2 {
                background: #eccc29;
            }

            .bg-blue-c-2 {
                background: #4d8bfd;
            }

            .eleven:hover {
                box-shadow: 0 0px 0px #bababa, inset 0 0 10px #bababa;
            }

            .eleven {
                display: inline-block;
                color: #383b3a;
                border-radius: 5px;
                box-shadow: 0 3px 5px #bababa, inset 0 0 0px #bababa;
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

            .shadow-box{
                box-shadow: rgba(0, 0, 0, 0.19) 0px 10px 20px, rgba(0, 0, 0, 0.23) 0px 6px 6px;
                border: 4px double darkblue;
                border-radius: 25px;

            }
            @media (min-width: 1024px) {
                .lg-absolute {
                    position: absolute
                }
            }
        </style>

    @endpush
    @push('scripts')

        <?php $tabkhir2 = 0; ?>

        <script src="{{ url('js/Chart.bundle.min.js') }}"></script>

        <script>
            {{--            @for($j=0 ;$j<24  ;$j++)--}}
            {{--            @if (date('H',$obj['hourly'][$j]['dt']) >= now()->hour)--}}
            {{--            @break--}}
            {{--            @endif--}}
            {{--            @endfor--}}

            document.addEventListener("DOMContentLoaded", function () {

                Chart.defaults.global.defaultFontFamily = 'Vazir';
                Chart.defaults.global.defaultFontStyle = 'bold';

                let chart_datasets = [];

                let chart_labels = [
                    @if(isset($hourlyForecast))
                            @foreach($hourlyForecast as $key => $hour)

                        '{{isset($hour['time'])? verta($hour['time'])->format('H:i'):'--' }}',

                    @endforeach
                    @endif

                ];

                chart_datasets.push({
                    label: 'دما',
                    backgroundColor: 'darkorange',
                    borderColor: 'orange',
                    data: [
                        @if(isset($hourlyForecast))
                                @foreach($hourlyForecast as $key => $hour)
                                @if(!empty($hour['temp']))
                            '{{ $hour['temp'] ?? '--' }}',
                        @endif
                        @endforeach
                        @endif

                    ],
                    fill: false,
                });


                chart_datasets.push({
                    label: 'سرعت باد',
                    backgroundColor: 'green',
                    borderColor: 'green',
                    color: 'white',
                    data: [
                        @if(isset($hourlyForecast))
                                @foreach($hourlyForecast as $key => $hour)
                                @if(!empty($hour['wind_speed']))
                            '{{ isset($hour['wind_speed'])? $hour['wind_speed'] : '--' }}',

                        @endif
                        @endforeach
                        @endif

                    ],
                    fill: false,
                });

                chart_datasets.push({
                    label: 'نقطه شبنم',
                    backgroundColor: 'mediumblue',
                    borderColor: 'mediumblue',
                    data: [
                        @if(isset($hourlyForecast))
                                @foreach($hourlyForecast as $key => $hour)
                                @if(!empty($hour['dewpoint']))
                            '{{ $hour['dewpoint'] ?? '--'}}',

                        @endif
                        @endforeach
                        @endif

                    ],
                    fill: false,
                });

                chart_datasets.push({
                    label: 'رطوبت',
                    backgroundColor: 'deepskyblue',
                    borderColor: 'lightblue',
                    data: [
                        @if(isset($hourlyForecast))
                                @foreach($hourlyForecast as $key => $hour)
                                @if(!empty($hour['humidity']))
                            '{{ $hour['humidity'] ?? '--'}}',
                        @endif
                        @endforeach
                        @endif

                    ],
                    fill: false,
                });


                let ctx = document.getElementById('ChartAfter');
                window.myLine = Chart.Line(ctx, {
                    data: {
                        labels: chart_labels,
                        datasets: chart_datasets,
                        pointRadius: 0,
                    },
                    options: {
                        plugins: {
                            legend: {
                                labels: {
                                    // This more specific font property overrides the global property
                                    font: {
                                        color: 'white',

                                    }
                                }
                            }
                        },

                        elements: {
                            point:{
                                radius: 0
                            }
                        },

                        title: {
                            color: 'white',
                            display: true,
                            text: 'وضعیت جوی 24 ساعت  باغ  {{\App\Models\Piece::query()->find(\Kavoshgaran\Session\SessionManager::getPieceId())->Name}}',
                        },
                    }
                });

                window.myLine.getDatasetMeta(1).hidden = true;
                window.myLine.getDatasetMeta(2).hidden = true;
                window.myLine.getDatasetMeta(3).hidden = true;
                window.myLine.update();

            });

            {{--document.addEventListener("DOMContentLoaded", function () {--}}

            {{--    Chart.defaults.global.defaultFontFamily = 'Vazir';--}}
            {{--    Chart.defaults.global.defaultFontStyle = 'bold';--}}

            {{--    let chart_datasets = [];--}}

            {{--    let chart_labels = [--}}
            {{--        @for($i=$j ;$i<=$j+24  ;$i++)--}}
            {{--            '{{ verta($obj['hourly'][$i]['dt'])->format('H:i') }}',--}}
            {{--        @endfor--}}
            {{--    ];--}}
            {{--    chart_datasets.push({--}}
            {{--        label: 'دما',--}}
            {{--        backgroundColor: 'darkorange',--}}
            {{--        borderColor: 'orange',--}}
            {{--        data: [--}}
            {{--            @for($i=$j ;$i<=$j+24  ;$i++)--}}
            {{--                '{{ $obj['hourly'][$i]['temp'] }}',--}}
            {{--            @endfor--}}
            {{--        ],--}}
            {{--        fill: false,--}}
            {{--    });--}}



            {{--    chart_datasets.push({--}}
            {{--        label: 'سرعت باد',--}}
            {{--        backgroundColor: 'green',--}}
            {{--        borderColor: 'green',--}}
            {{--        color: 'white',--}}
            {{--        data: [--}}
            {{--            @for($i=$j ;$i<=$j+24  ;$i++)--}}
            {{--                '{{ $obj['hourly'][$i]['wind_speed'] }}',--}}
            {{--            @endfor--}}
            {{--        ],--}}
            {{--        fill: false,--}}
            {{--    });--}}

            {{--    chart_datasets.push({--}}
            {{--        label: 'نقطه شبنم',--}}
            {{--        backgroundColor: 'mediumblue',--}}
            {{--        borderColor: 'mediumblue',--}}
            {{--        data: [--}}
            {{--            @for($i=$j ;$i<=$j+24  ;$i++)--}}
            {{--                '{{ $obj['hourly'][$i]['dew_point'] }}',--}}
            {{--            @endfor--}}
            {{--        ],--}}
            {{--        fill: false,--}}
            {{--    });--}}

            {{--    chart_datasets.push({--}}
            {{--        label: 'رطوبت',--}}
            {{--        backgroundColor: 'deepskyblue',--}}
            {{--        borderColor: 'lightblue',--}}
            {{--        data: [--}}
            {{--            @for($i=$j ;$i<=$j+24  ;$i++)--}}
            {{--                '{{ $obj['hourly'][$i]['humidity'] }}',--}}
            {{--            @endfor--}}
            {{--        ],--}}
            {{--        fill: false,--}}
            {{--    });--}}


            {{--    let ctx = document.getElementById('ChartAfter');--}}
            {{--    window.myLine = Chart.Line(ctx, {--}}
            {{--        data: {--}}
            {{--            labels: chart_labels,--}}
            {{--            datasets: chart_datasets,--}}
            {{--            pointRadius: 0,--}}
            {{--        },--}}
            {{--        options: {--}}
            {{--            responsive: true,--}}
            {{--            hoverMode: 'index',--}}
            {{--            stacked: false,--}}
            {{--            // legend: {position: 'bottom',},--}}

            {{--            title: {--}}
            {{--                position: 'bottom',--}}
            {{--                color: 'white',--}}
            {{--                display: true,--}}
            {{--                --}}{{--text: 'وضعیت جوی 24 ساعت آینده باغ  {{\App\Models\Piece::query()->find(\Kavoshgaran\Session\SessionManager::getPieceId())->Name}}',--}}
            {{--            },--}}

            {{--        }--}}
            {{--    });--}}

            {{--    window.myLine.getDatasetMeta(1).hidden = true;--}}
            {{--    window.myLine.getDatasetMeta(2).hidden = true;--}}
            {{--    window.myLine.getDatasetMeta(3).hidden = true;--}}
            {{--    window.myLine.update();--}}
            {{--});--}}


            {{--document.addEventListener("DOMContentLoaded", function () {--}}

            {{--    Chart.defaults.global.defaultFontFamily = 'Vazir';--}}
            {{--    Chart.defaults.global.defaultFontStyle = 'bold';--}}

            {{--    let chart_datasets2 = [];--}}

            {{--    chart_datasets2.push({--}}
            {{--        label: 'دما',--}}
            {{--        backgroundColor: 'darkorange',--}}
            {{--        borderColor: 'orange',--}}
            {{--        data: [--}}
            {{--                @for($i=0;$i<48 ;$i++)--}}
            {{--            {--}}
            {{--                x: new Date({{$obj->hourly[$i]->dt}} * 1000),--}}
            {{--                y: {{$obj->hourly[$i]->temp }},--}}
            {{--            },--}}
            {{--            @endfor--}}
            {{--        ],--}}
            {{--        fill: false,--}}
            {{--    });--}}

            {{--    chart_datasets2.push({--}}
            {{--        label: 'سرعت باد',--}}
            {{--        backgroundColor: 'hotpink',--}}
            {{--        borderColor: 'pink',--}}
            {{--        data: [--}}
            {{--                @for($i=0;$i<48 ;$i++)--}}
            {{--            {--}}
            {{--                x: new Date({{$obj->hourly[$i]->dt}} * 1000),--}}
            {{--                y: {{$obj->hourly[$i]->wind_speed }},--}}
            {{--            },--}}
            {{--            @endfor--}}
            {{--        ],--}}
            {{--        fill: false,--}}
            {{--    });--}}

            {{--    chart_datasets2.push({--}}
            {{--        label: 'رطوبت',--}}
            {{--        backgroundColor: 'deepskyblue',--}}
            {{--        borderColor: 'lightblue',--}}

            {{--        data: [--}}
            {{--                @for($i=0;$i<48 ;$i++)--}}
            {{--            {--}}
            {{--                x: new Date({{$obj->hourly[$i]->dt}} * 1000),--}}
            {{--                y: {{$obj->hourly[$i]->humidity }},--}}
            {{--            },--}}
            {{--            @endfor--}}
            {{--        ],--}}
            {{--        fill: false,--}}
            {{--    });--}}

            {{--    chart_datasets2.push({--}}
            {{--        label: 'نقطه شبنم',--}}
            {{--        backgroundColor: 'mediumpurple',--}}
            {{--        borderColor: 'purple',--}}
            {{--        data: [--}}
            {{--                @for($i=0;$i<48 ;$i++)--}}
            {{--            {--}}
            {{--                x: new Date({{$obj->hourly[$i]->dt}} * 1000),--}}
            {{--                y: {{$obj->hourly[$i]->dew_point }},--}}
            {{--            },--}}
            {{--            @endfor--}}
            {{--        ],--}}
            {{--        fill: false,--}}
            {{--    });--}}


            {{--    let ctx = document.getElementById('chart');--}}
            {{--    window.myLine = Chart.Line(ctx, {--}}
            {{--        data: {--}}
            {{--            datasets: chart_datasets2,--}}
            {{--        },--}}
            {{--        options: {--}}
            {{--            responsive: true,--}}
            {{--            hoverMode: 'index',--}}
            {{--            stacked: false,--}}
            {{--            title: {--}}
            {{--                display: true,--}}
            {{--                text: 'وضعیت جوی 48 ساعت آینده  {{auth()->user()->SelectedPieceOwner()->Name}}',--}}
            {{--            },--}}
            {{--            scales: {--}}
            {{--                xAxes: [{--}}
            {{--                    type: 'time',--}}
            {{--                    time: {--}}
            {{--                        displayFormats: {--}}
            {{--                            quarter: 'HH:mm',--}}
            {{--                        }--}}
            {{--                    }--}}
            {{--                }]--}}
            {{--            }--}}
            {{--        }--}}
            {{--    });--}}
            {{--});--}}

        </script>


       @if($abs)

            <script>
                document.addEventListener("DOMContentLoaded", function () {


                    Chart.defaults.global.defaultFontFamily = 'Vazir';
                    Chart.defaults.global.defaultFontStyle = 'bold';

                    let chart_datasets = [];

                    chart_datasets.push({
                        label: "حجم آب آبیاری شده(مترمکعب)",
                        //static data
                        // data: [750],
                        data: [
                            {{$abs[0]['sumAb']/1000}},0
                        ],

                        borderColor: "rgba(0,255,0,0.3)",
                        borderWidth: "0",
                        backgroundColor: "rgba(0,255,0,0.3)",
                        fill: false,
                    });


                    chart_datasets.push({
                        borderColor: "rgba(0, 123, 255, 0.9)",
                        borderWidth: "0",
                        backgroundColor: "rgba(0, 123, 255, 0.5)",
                        label: "آب باقی مانده در زمین",

                        data: [ {{$abs[0]['sumAb']/1000}},
                            @foreach($tabkhirValues as $key => $value)
                                    @if(!$abs[0]['sumAb'])0,

                            @else
                                    {{(($abs[0]['sumAb']-$value)/1000)<0??0}},
                            @endif
                            @endforeach


                        ],
                        {{--data: [0, <?php $count = $counter + 1; ?>--}}
                        {{--                @for($j = $count-1 ; $j > 0 ; $j--)--}}
                        {{--                {{intval($abs[0]['sumAb']*($j/$count))}},--}}

                        {{--            @endfor--}}
                        {{--        ],--}}
                        fill: false,
                    });

                    chart_datasets.push({
                        label: "تبخیروتعرق",
                        borderColor: "rgba(255,183,0,0.9)",
                        borderWidth: "0",
                        backgroundColor: "rgba(255,153,0,0.5)",

                        data: [0,
                            @foreach($tabkhirValues as $key => $value)
                                    {{$value/1000}},
                            @endforeach


                        ],

                        {{--data: [--}}
                        {{--                <?php $count = $counter + 1; ?>--}}
                        {{--                    @for($j = 0 ; $j < $count ; $j++)--}}
                        {{--                    {{intval($abs[0]['sumAb']*($j/$count))}},--}}
                        {{--                <?php $tabkhir2 = intval($abs[0]['sumAb'] * ($j / $count)); ?>--}}

                        {{--            @endfor--}}
                        {{--        ],--}}
                        fill: false,
                    });

                    chart_datasets.push({
                        label: "زمان آبیاری بعدی",
                        //static data
                        data: [
                                @foreach($tabkhirValues as $key => $value)
                            {},
                                @endforeach
                            {
                                x: " {{verta($abs[1]['DateAb'])->format('Y/m/d')}} ",
                                y: {{$abs[1]['sumAb']/1000}},
                            }],
                        borderColor: "red",
                        borderWidth: "3",
                        backgroundColor: "red",
                        type: 'scatter',
                        options: {
                            tooltips: {
                                callbacks: {
                                    title: function () {
                                        return '2';
                                    },
                                    label: function () {
                                        return 1;
                                    },
                                    afterLabel: function () {
                                        return '&';
                                    }
                                },
                                backgroundColor: '#FFF',
                                titleFontSize: 16,
                                titleFontColor: '#0066ff',
                                bodyFontColor: '#000',
                                bodyFontSize: 14,
                                displayColors: false,
                                responsive: true,
                                hoverMode: 'index',
                                color:'white',
                                stacked: false,


                            },

                        }
                    });

                    chart_datasets.push({
                        label: "زمان آبیاری قبلی",
                        //static data
                        // data: [0, 200, 300, 500, 750],
                        data: [{
                            x: " {{verta($abs[0]['DateAb'])->format('Y/m/d')}} ",
                            y: {{$abs[0]['sumAb']/1000}},
                        }],
                        borderColor: "yellow",
                        borderWidth: "3",
                        backgroundColor: "yellow",
                        type: 'scatter',
                        options: {
                            scales: {
                                xAxes: [{
                                    ticks: {}
                                }],
                                yAxes: [{
                                    ticks: {
                                        beginAtZero: true,
                                    }
                                }]
                            },
                            elements: {
                                point:{
                                    radius: 0
                                }
                            },
                            responsive: true,
                            hoverMode: 'index',
                            color:'white',
                            stacked: false,

                        }
                    });


                    let ctx = document.getElementById('bar-chart');
                    window.myLine = Chart.Bar(ctx, {
                        data: {

                            labels: [

                                " {{verta($abs[0]['DateAb'])->format('Y/m/d')}} ",
                                @foreach($tabkhirValues as $key => $value)
                                    " {{verta($key)->format('Y/m/d')}} ",

                                @endforeach
                                    " {{verta($abs[1]['DateAb'])->format('Y/m/d')}} ",


                            ],
                            {{--labels: [--}}


                                    {{--        <?php--}}
                                    {{--        $now = Hekmatinasser\Verta\Facades\Verta::now();--}}
                                    {{--        $abDate = verta($abs[0]['DateAb']);--}}
                                    {{--        $nextDore = $abDate;--}}
                                    {{--        $counter = 0;--}}
                                    {{--        $i = 0;--}}
                                    {{--        ?>--}}

                                    {{--            @while(verta($abs[0]['DateAb'])->addDays($i) < verta($abs[1]['DateAb']))--}}

                                    {{--        " {{verta($abs[0]['DateAb'])->addDays($i)->format('Y/m/d')}} ",--}}
                                    {{--        <?php--}}
                                    {{--        $counter++;--}}
                                    {{--        $i += 5;--}}
                                    {{--        ?>--}}


                                    {{--            @endwhile--}}

                                    {{--        " {{verta($abs[1]['DateAb'])->format('Y/m/d')}} ",--}}


                                    {{--],--}}
                            datasets: chart_datasets,
                        },


                        options: {
                            legend: {
                                position: 'top',
                                labels: {}

                            },
                            title: {
                                display: true,
                                text: 'نمودار آبیاری و نیاز آبی {{\App\Models\Piece::query()->find(\Kavoshgaran\Session\SessionManager::getPieceId())->Name}}',
                            },
                            scales: {
                                xAxes: [{

                                    ticks: {}
                                }],
                                yAxes: [{
                                    ticks: {

                                        beginAtZero: true,
                                    }
                                }]
                            },
                            elements: {
                                point:{
                                    radius: 0
                                }
                            },
                            responsive: true,
                            hoverMode: 'index',
                            color:'white',
                            stacked: false,

                        }
                    });
                    window.myLine.getDatasetMeta(1).hidden = true;
                    window.myLine.update();
                });
            </script>

        @endif


    @endpush

     @extends('layouts.style-water-level')
    <?php isset($soil)?$Soilmoisture=$soil->GetLastSoilmOisture():$Soilmoisture=null ?>

    @push('scripts')
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                const ctx = document.getElementById('sunChart').getContext('2d');
                const currentHour = {{verta()->format('H')}};

                const data = [0, 0.5, 1.5, 3, 5, 7.5, 10, 12.5, 15, 17.5, 19, 20, 19, 17.5, 15, 12.5, 10, 7.5, 5, 3, 1.5, 0.5, 0, 0]; // Example data

                const sunIcon = new Image();
                sunIcon.src = "{{ url('img/sun-emoji.png') }}"; // URL of the sun icon

                sunIcon.onload = function () {
                    const sunChart = new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: Array.from({ length: 24 }, (_, i) => i), // Hours of the day from 0 to 23
                            datasets: [{
                                label: 'Sun Position',
                                data: data,
                                borderColor: 'orange',
                                backgroundColor: 'rgba(255, 165, 0, 0.2)',
                                fill: true,
                                lineTension: 0.4, // Use lineTension for curvature in version 2
                                pointRadius: function (ctx) {
                                    const index = ctx.dataIndex;
                                    if (index === currentHour) {
                                        return 15; // Larger radius for the sun icon
                                    }
                                    return 5; // Default radius for other points
                                },
                                pointHoverRadius: function (ctx) {
                                    const index = ctx.dataIndex;
                                    if (index === currentHour) {
                                        return 15; // Larger hover radius for the sun icon
                                    }
                                    return 5; // Default hover radius for other points
                                }
                            }]
                        },
                        options: {
                            scales: {
                                xAxes: [{
                                    scaleLabel: {
                                        display: true,
                                        labelString: 'موقعیت خورشید',
                                        fontFamily: 'Vazir',
                                        fontSize: 14,
                                        fontStyle: 'bold'
                                    },
                                    gridLines: {
                                        display: false // Hide x-axis grid lines
                                    },
                                    ticks: {
                                        fontFamily: 'Vazir',
                                        fontSize: 12
                                    }
                                }],
                                yAxes: [{
                                    display: false, // Hide y-axis
                                    ticks: {
                                        beginAtZero: true,
                                        max: 20 // Adjust according to your data
                                    }
                                }]
                            },
                            tooltips: {
                                callbacks: {
                                    label: function (tooltipItem, data) {
                                        let label = data.datasets[tooltipItem.datasetIndex].label || '';
                                        if (label) {
                                            label += ': ';
                                        }
                                        if (tooltipItem.yLabel !== null) {
                                            label += tooltipItem.yLabel + ' units';
                                        }
                                        return label;
                                    }
                                },
                                titleFontFamily: 'Vazir',
                                titleFontSize: 14,
                                titleFontStyle: 'bold',
                                bodyFontFamily: 'Vazir',
                                bodyFontSize: 12
                            },
                            legend: {
                                display: false // Hide the legend
                            },
                            animation: {
                                onComplete: function () {
                                    const chart = this.chart;
                                    const ctx = chart.ctx;
                                    const iconSize = 50;
                                    // Draw sun icon on the current hour
                                    const index = currentHour;
                                    const meta = chart.getDatasetMeta(0);
                                    const x = meta.data[index]._model.x;
                                    const y = meta.data[index]._model.y;

                                    ctx.drawImage(sunIcon,  x - iconSize / 2, y - iconSize / 2, iconSize, iconSize); // Draw image with center (x, y) and size 30x30
                                }
                            }
                        }
                    });
                };
            });
        </script>

    @endpush

    @if(isset($soil))
        @push('scripts')
            <script>
                !function (e) {
                    "use strict";

                    function t(e) {
                        if (Array.isArray(e)) {
                            for (var t = 0, i = Array(e.length); t < e.length; t++) i[t] = e[t];
                            return i
                        }
                        return Array.from(e)
                    }

                    function i(e, t) {
                        if (!e) throw new ReferenceError("this hasn't been initialised - super() hasn't been called");
                        return !t || "object" != typeof t && "function" != typeof t ? e : t
                    }

                    function r(e, t) {
                        if ("function" != typeof t && null !== t) throw new TypeError("Super expression must either be null or a function, not " + typeof t);
                        e.prototype = Object.create(t && t.prototype, {
                            constructor: {
                                value: e,
                                enumerable: !1,
                                writable: !0,
                                configurable: !0
                            }
                        }), t && (Object.setPrototypeOf ? Object.setPrototypeOf(e, t) : e.__proto__ = t)
                    }

                    function o(e, t) {
                        if (!(e instanceof t)) throw new TypeError("Cannot call a class as a function")
                    }

                    function n(e, t) {
                        if (t || (t = "undefined" == typeof window ? global : window), void 0 !== t[e]) return t[e];
                        for (var i = ["webkit", "moz", "ms", "o"], r = 0, o = i.length, n = e.charAt(0).toUpperCase() + e.substr(1); r < o; r++) {
                            var a = t[i[r] + n];
                            if (void 0 !== a) return a
                        }
                        return null
                    }

                    function a(e, t, i, r, o, n, l) {
                        if ("function" != typeof r) throw new TypeError("Invalid animation rule:", r);
                        var s = e - i, d = s / o, c = 0;
                        d > 1 && (d = 1), 1 !== d && (c = r(d), isFinite(c) && !isNaN(c) && (d = c)), t && t(d), s < o ? l.frame = me(function (e) {
                            return a(e, t, i, r, o, n, l)
                        }) : (n && n(), l.inProgress = !1)
                    }

                    function l() {
                        Array.prototype.constructor.apply(this, arguments)
                    }

                    function s(e) {
                        if (!(e instanceof DOMException && 2152923147 === e.result)) throw e
                    }

                    function d(e, t) {
                        return t.replace(Ve, function (t, i) {
                            var r = e[i];
                            return void 0 !== r ? r : t
                        })
                    }

                    function c(e) {
                        return e.majorTicks instanceof Array || (e.majorTicks = e.majorTicks ? [e.majorTicks] : []), e.majorTicks.length || (e.majorTicks.push(We.formatMajorTickNumber(e.minValue, e)), e.majorTicks.push(We.formatMajorTickNumber(e.maxValue, e))), ["right" !== e.tickSide, "left" !== e.tickSide]
                    }

                    function h(e, t, i, r, o, n) {
                        e.beginPath(), e.moveTo(t + n, i), e.lineTo(t + r - n, i), e.quadraticCurveTo(t + r, i, t + r, i + n), e.lineTo(t + r, i + o - n), e.quadraticCurveTo(t + r, i + o, t + r - n, i + o), e.lineTo(t + n, i + o), e.quadraticCurveTo(t, i + o, t, i + o - n), e.lineTo(t, i + n), e.quadraticCurveTo(t, i, t + n, i), e.closePath()
                    }

                    function u(e, t) {
                        var i = t.valueDec, r = t.valueInt, o = 0, n = void 0, a = void 0, l = void 0;
                        if (e = parseFloat(e), l = e < 0, e = Math.abs(e), i > 0) {
                            for (a = e.toFixed(i).toString().split("."), n = r - a[0].length; o < n; ++o) a[0] = "0" + a[0];
                            a = (l ? "-" : "") + a[0] + "." + a[1]
                        } else {
                            for (a = Math.round(e).toString(), n = r - a.length; o < n; ++o) a = "0" + a;
                            a = (l ? "-" : "") + a
                        }
                        return a
                    }

                    function f(e, t) {
                        var i = void 0, r = !1;
                        return i = 0 === t.majorTicksDec ? Math.round(e).toString() : e.toFixed(t.majorTicksDec), t.majorTicksInt > 1 ? (r = ~i.indexOf("."), ~i.indexOf("-") ? "-" + [t.majorTicksInt + t.majorTicksDec + 2 + (r ? 1 : 0) - i.length].join("0") + i.replace("-", "") : [t.majorTicksInt + t.majorTicksDec + 1 + (r ? 1 : 0) - i.length].join("0") + i) : i
                    }

                    function m(e) {
                        return e * Math.PI / 180
                    }

                    function v(e, t) {
                        return {x: -e * Math.sin(t), y: e * Math.cos(t)}
                    }

                    function g(e, t, i, r) {
                        var o = !(arguments.length > 4 && void 0 !== arguments[4]) || arguments[4],
                            n = arguments.length > 5 && void 0 !== arguments[5] ? arguments[5] : 0,
                            a = e.createLinearGradient(o ? 0 : n, o ? n : 0, o ? 0 : r, o ? r : 0);
                        return a.addColorStop(0, t), a.addColorStop(1, i), a
                    }

                    function b(e, t) {
                        if (arguments.length > 2 && void 0 !== arguments[2] && arguments[2]) return e.restore(), !0;
                        e.save();
                        var i = t.borderShadowWidth;
                        return i && (e.shadowBlur = i, e.shadowColor = t.colorBorderShadow), !0
                    }

                    function p(e, t) {
                        t.needleShadow && (e.shadowOffsetX = 2, e.shadowOffsetY = 2, e.shadowBlur = 10, e.shadowColor = t.colorNeedleShadowDown)
                    }

                    function w(e, t, i) {
                        return e["font" + t + "Style"] + " " + e["font" + t + "Weight"] + " " + e["font" + t + "Size"] * i + "px " + e["font" + t]
                    }

                    function k(e) {
                        e.shadowOffsetX = null, e.shadowOffsetY = null, e.shadowBlur = null, e.shadowColor = "", e.strokeStyle = null, e.lineWidth = 0, e.save()
                    }

                    function y(e, t, i, r) {
                        t.valueTextShadow && (e.shadowOffsetX = i, e.shadowOffsetY = i, e.shadowBlur = r, e.shadowColor = t.colorValueTextShadow)
                    }

                    function x(e, t, i, r, o, n) {
                        if (t.valueBox) {
                            k(e);
                            var a = t.valueDec ? 1 + t.valueDec : 0,
                                l = "9".repeat(Math.max.apply(null, [String(parseInt(i)).length + a].concat(t.majorTicks.map(function (e) {
                                    return String(parseInt(e, 10)).length + a
                                })))), s = t.valueText || u(i, t), d = n / 200, c = n / 100, f = .4 * c,
                                m = 1.2 * c;
                            e.font = w(t, "Value", d), y(e, t, f, m);
                            var v = e.measureText(t.valueText ? s : "-" + u(Number(l), t)).width;
                            k(e);
                            var g = parseFloat(t.fontValueSize) * d + f + m,
                                b = c * parseFloat(t.valueBoxStroke), p = 2 * n - 2 * b, x = v + 10 * c,
                                T = 1.1 * g + f + m, S = c * t.valueBoxBorderRadius,
                                V = (parseFloat(t.valueBoxWidth) || 0) / 100 * p;
                            V > x && (x = V), x > p && (x = p);
                            var W = r - x / 2, O = o - T / 2, A = o - 5.75 * c;
                            if (e.beginPath(), S ? h(e, W, O, x, T, S) : e.rect(W, O, x, T), b) {
                                var P = e.createRadialGradient(r, A, 10 * c, r, A, 20 * c);
                                P.addColorStop(0, t.colorValueBoxRect), P.addColorStop(1, t.colorValueBoxRectEnd), e.strokeStyle = P, e.lineWidth = b, e.stroke()
                            }
                            t.colorValueBoxShadow && (e.shadowBlur = 1.2 * c, e.shadowColor = t.colorValueBoxShadow), t.colorValueBoxBackground && (e.fillStyle = t.colorValueBoxBackground, e.fill()), e.closePath(), e.restore(), y(e, t, f, m), e.fillStyle = t.colorValueText, e.textAlign = "center", e.textBaseline = "alphabetic", e.fillText(s, W + x / 2, o + T / 2 - g / 3), e.restore()
                        }
                    }

                    function T(e) {
                        var t = e.value, i = e.minValue, r = e.maxValue, o = .01 * (r - i);
                        return {
                            normal: t < i ? i : t > r ? r : t,
                            indented: t < i ? i - o : t > r ? r + o : t
                        }
                    }

                    function S(e, t, i, r, o) {
                        i.beginPath(), i.arc(0, 0, xe(e), 0, 2 * Oe, !0), i.lineWidth = t, i.strokeStyle = o ? We.linearGradient(i, r, o, e) : r, i.stroke(), i.closePath()
                    }

                    function V(e, t) {
                        var i = pe.pixelRatio;
                        return e.maxRadius || (e.maxRadius = e.max - t.borderShadowWidth - t.borderOuterWidth * i - t.borderMiddleWidth * i - t.borderInnerWidth * i + (t.borderOuterWidth ? .5 : 0) + (t.borderMiddleWidth ? .5 : 0) + (t.borderInnerWidth ? .5 : 0)), e.maxRadius
                    }

                    function W(e, t) {
                        var i = pe.pixelRatio, r = t.borderShadowWidth * i,
                            o = e.max - r - t.borderOuterWidth * i / 2,
                            n = o - t.borderOuterWidth * i / 2 - t.borderMiddleWidth * i / 2 + .5,
                            a = n - t.borderMiddleWidth * i / 2 - t.borderInnerWidth * i / 2 + .5,
                            l = V(e, t), s = void 0, d = !1;
                        e.save(), t.borderOuterWidth && (d = We.drawShadow(e, t, d), S(o, t.borderOuterWidth * i, e, t.colorBorderOuter, t.colorBorderOuterEnd)), t.borderMiddleWidth && (d = We.drawShadow(e, t, d), S(n, t.borderMiddleWidth * i, e, t.colorBorderMiddle, t.colorBorderMiddleEnd)), t.borderInnerWidth && (d = We.drawShadow(e, t, d), S(a, t.borderInnerWidth * i, e, t.colorBorderInner, t.colorBorderInnerEnd)), We.drawShadow(e, t, d), e.beginPath(), e.arc(0, 0, xe(l), 0, 2 * Oe, !0), t.colorPlateEnd ? (s = e.createRadialGradient(0, 0, l / 2, 0, 0, l), s.addColorStop(0, t.colorPlate), s.addColorStop(1, t.colorPlateEnd)) : s = t.colorPlate, e.fillStyle = s, e.fill(), e.closePath(), e.restore()
                    }

                    function O(e, t) {
                        var i = e.max * (parseFloat(t.highlightsWidth) || 0) / 100;
                        if (i) {
                            var r = xe(P(e, t) - i / 2), o = 0, n = t.highlights.length,
                                a = (t.maxValue - t.minValue) / t.ticksAngle;
                            for (e.save(); o < n; o++) {
                                var l = t.highlights[o];
                                e.beginPath(), e.rotate(Ae), e.arc(0, 0, r, We.radians(t.startAngle + (l.from - t.minValue) / a), We.radians(t.startAngle + (l.to - t.minValue) / a), !1), e.strokeStyle = l.color, e.lineWidth = i, e.lineCap = t.highlightsLineCap, e.stroke(), e.closePath(), e.restore(), e.save()
                            }
                        }
                    }

                    function A(e, t) {
                        var i = P(e, t), r = void 0, o = void 0, n = void 0, a = 0, l = 0,
                            s = Math.abs(t.minorTicks) || 0, d = t.ticksAngle / (t.maxValue - t.minValue);
                        for (e.lineWidth = pe.pixelRatio, e.strokeStyle = t.colorMinorTicks || t.colorStrokeTicks, e.save(), t.exactTicks ? (o = t.maxValue - t.minValue, r = s ? o / s : 0, l = (Se.mod(t.majorTicks[0], s) || 0) * d) : r = s * (t.majorTicks.length - 1); a < r; ++a) (n = t.startAngle + l + a * (t.ticksAngle / r)) <= t.ticksAngle + t.startAngle && (e.rotate(We.radians(n)), e.beginPath(), e.moveTo(0, i), e.lineTo(0, i - .075 * e.max), C(e))
                    }

                    function P(e, t) {
                        var i = e.max / 100;
                        return V(e, t) - 5 * i - (t.barWidth ? 2 * (parseFloat(t.barStrokeWidth) || 0) + ((parseFloat(t.barWidth) || 0) + 5) * i : 0)
                    }

                    function M(e, t) {
                        We.prepareTicks(t);
                        var i = xe(P(e, t)), r = void 0, o = void 0, n = t.majorTicks.length,
                            a = pe.pixelRatio;
                        for (e.lineWidth = 2 * a, e.save(), o = t.colorMajorTicks instanceof Array ? t.colorMajorTicks : new Array(n).fill(t.colorStrokeTicks || t.colorMajorTicks), r = 0; r < n; ++r) e.strokeStyle = o[r], e.rotate(We.radians(B(t, t.exactTicks ? t.majorTicks[r] : r, n))), e.beginPath(), e.moveTo(0, i), e.lineTo(0, i - .15 * e.max), C(e);
                        t.strokeTicks && (e.strokeStyle = t.colorStrokeTicks || o[0], e.rotate(Ae), e.beginPath(), e.arc(0, 0, i, We.radians(t.startAngle), We.radians(t.startAngle + t.ticksAngle), !1), C(e))
                    }

                    function B(e, t, i) {
                        if (e.exactTicks) {
                            var r = e.ticksAngle / (e.maxValue - e.minValue);
                            return e.startAngle + r * (t - e.minValue)
                        }
                        return e.startAngle + t * (e.ticksAngle / (i - 1))
                    }

                    function C(e) {
                        e.stroke(), e.restore(), e.closePath(), e.save()
                    }

                    function j(e, t) {
                        var i = P(e, t) - .15 * e.max, r = {}, o = 0, n = t.majorTicks.length,
                            a = "needle" !== t.animationTarget,
                            l = t.colorNumbers instanceof Array ? t.colorNumbers : new Array(n).fill(t.colorNumbers),
                            s = a ? -(t.value - t.minValue) / (t.maxValue - t.minValue) * t.ticksAngle : 0;
                        for (a && (e.save(), e.rotate(-We.radians(s))), e.font = We.font(t, "Numbers", e.max / 200), e.lineWidth = 0, e.textAlign = "center", e.textBaseline = "middle"; o < n; ++o) {
                            var d = s + B(t, t.exactTicks ? t.majorTicks[o] : o, n),
                                c = e.measureText(t.majorTicks[o]).width, h = t.fontNumbersSize,
                                u = Math.sqrt(c * c + h * h) / 2,
                                f = We.radialPoint(i - u - t.numbersMargin / 100 * e.max, We.radians(d));
                            360 === d && (d = 0), r[d] || (r[d] = !0, e.fillStyle = l[o], e.fillText(t.majorTicks[o], f.x, f.y))
                        }
                        a && e.restore()
                    }

                    function N(e, t) {
                        t.title && (e.save(), e.font = We.font(t, "Title", e.max / 200), e.fillStyle = t.colorTitle, e.textAlign = "center", e.fillText(t.title, 0, -e.max / 4.25, .8 * e.max), e.restore())
                    }

                    function E(e, t) {
                        t.units && (e.save(), e.font = We.font(t, "Units", e.max / 200), e.fillStyle = t.colorUnits, e.textAlign = "center", e.fillText(We.formatContext(t, t.units), 0, e.max / 3.25, .8 * e.max), e.restore())
                    }

                    function _(e, t) {
                        if (t.needle) {
                            var i = t.ticksAngle < 360 ? We.normalizedValue(t).indented : t.value,
                                r = u ? t.startAngle : t.startAngle + (i - t.minValue) / (t.maxValue - t.minValue) * t.ticksAngle;
                            "right" === t.barStartPosition && (r = t.startAngle + t.ticksAngle - (i - t.minValue) / (t.maxValue - t.minValue) * t.ticksAngle);
                            var o = V(e, t), n = xe(o / 100 * t.needleCircleSize),
                                a = xe(o / 100 * t.needleCircleSize * .75), l = xe(o / 100 * t.needleEnd),
                                s = xe(t.needleStart ? o / 100 * t.needleStart : 0),
                                d = o / 100 * t.needleWidth, c = o / 100 * t.needleWidth / 2,
                                h = pe.pixelRatio, u = "needle" !== t.animationTarget;
                            e.save(), We.drawNeedleShadow(e, t), e.rotate(We.radians(r)), e.fillStyle = We.linearGradient(e, t.colorNeedle, t.colorNeedleEnd, l - s), "arrow" === t.needleType ? (e.beginPath(), e.moveTo(-c, -s), e.lineTo(-d, 0), e.lineTo(-1 * h, l), e.lineTo(h, l), e.lineTo(d, 0), e.lineTo(c, -s), e.closePath(), e.fill(), e.beginPath(), e.lineTo(-.5 * h, l), e.lineTo(-1 * h, l), e.lineTo(-d, 0), e.lineTo(-c, -s), e.lineTo(c / 2 * h - 2 * h, -s), e.closePath(), e.fillStyle = t.colorNeedleShadowUp, e.fill()) : (e.beginPath(), e.moveTo(-c, l), e.lineTo(-c, s), e.lineTo(c, s), e.lineTo(c, l), e.closePath(), e.fill()), t.needleCircleSize && (e.restore(), We.drawNeedleShadow(e, t), t.needleCircleOuter && (e.beginPath(), e.arc(0, 0, n, 0, 2 * Oe, !0), e.fillStyle = We.linearGradient(e, t.colorNeedleCircleOuter, t.colorNeedleCircleOuterEnd, n), e.fill(), e.closePath()), t.needleCircleInner && (e.beginPath(), e.arc(0, 0, a, 0, 2 * Oe, !0), e.fillStyle = We.linearGradient(e, t.colorNeedleCircleInner, t.colorNeedleCircleInnerEnd, a), e.fill(), e.closePath()), e.restore())
                        }
                    }

                    function R(e, t, i) {
                        We.drawValueBox(e, t, i, 0, e.max - .33 * e.max, e.max)
                    }

                    function I(e) {
                        var t = e.startAngle, i = e.startAngle + e.ticksAngle, r = t,
                            o = t + (We.normalizedValue(e).normal - e.minValue) / (e.maxValue - e.minValue) * e.ticksAngle;
                        if ("middle" === e.barStartPosition) {
                            var n = .5 * (e.minValue + e.maxValue);
                            e.value < n ? (r = 180 - (n - We.normalizedValue(e).normal) / (e.maxValue - e.minValue) * e.ticksAngle, o = 180) : (r = 180, o = 180 + (We.normalizedValue(e).normal - n) / (e.maxValue - e.minValue) * e.ticksAngle)
                        } else "right" === e.barStartPosition && (r = i - o + t, o = i);
                        return {startAngle: r, endAngle: o}
                    }

                    function D(e, t) {
                        var i = e.max / 100, r = V(e, t) - 5 * i,
                            o = parseFloat(t.barStrokeWidth + "") || 0,
                            n = (parseFloat(t.barWidth + "") || 0) * i, a = r - 2 * o - n, l = (r - a) / 2,
                            s = a + l, d = o / s, c = t.startAngle, h = t.startAngle + t.ticksAngle;
                        if (e.save(), e.rotate(Ae), o && (e.beginPath(), e.arc(0, 0, s, We.radians(c) - d, We.radians(h) + d, !1), e.strokeStyle = t.colorBarStroke, e.lineWidth = 2 * l, e.stroke(), e.closePath()), n && (e.beginPath(), e.arc(0, 0, s, We.radians(c), We.radians(h), !1), e.strokeStyle = t.colorBar, e.lineWidth = n, e.stroke(), e.closePath(), t.barShadow && (e.beginPath(), e.arc(0, 0, r, We.radians(c), We.radians(h), !1), e.clip(), e.beginPath(), e.strokeStyle = t.colorBar, e.lineWidth = 1, e.shadowBlur = t.barShadow, e.shadowColor = t.colorBarShadow, e.shadowOffsetX = 0, e.shadowOffsetY = 0, e.arc(0, 0, r, We.radians(t.startAngle), We.radians(t.startAngle + t.ticksAngle), !1), e.stroke(), e.closePath(), e.restore(), e.rotate(Ae)), t.barProgress)) {
                            var u = I(t), f = u.startAngle, m = u.endAngle;
                            e.beginPath(), e.arc(0, 0, s, We.radians(f), We.radians(m), !1), e.strokeStyle = t.colorBarProgress, e.lineWidth = n, e.stroke(), e.closePath()
                        }
                        e.restore()
                    }

                    function z(e) {
                        return e.options.animatedValue ? e.options.value : e.value
                    }

                    function L(e, t, i, r, o, n, a, l) {
                        e.beginPath(), e.fillStyle = l ? We.linearGradient(e, a, l, o > n ? o : n, n > o, o > n ? i : r) : a, t > 0 ? We.roundRect(e, i, r, o, n, t) : e.rect(i, r, o, n), e.fill(), e.closePath()
                    }

                    function G(e, t, i, r, o, n, a, l, s) {
                        e.beginPath(), e.lineWidth = t, e.strokeStyle = s ? We.linearGradient(e, l, s, a, !0, o) : l, i > 0 ? We.roundRect(e, r, o, n, a, i) : e.rect(r, o, n, a), e.stroke(), e.closePath()
                    }

                    function F(e, t, i, r, o, n) {
                        var a = pe.pixelRatio;
                        e.save();
                        var l = t.borderRadius * a, s = o - t.borderShadowWidth - t.borderOuterWidth * a,
                            d = s - t.borderOuterWidth * a - t.borderMiddleWidth * a,
                            c = d - t.borderMiddleWidth * a - t.borderInnerWidth * a,
                            h = c - t.borderInnerWidth * a,
                            u = n - t.borderShadowWidth - t.borderOuterWidth * a,
                            f = u - t.borderOuterWidth * a - t.borderMiddleWidth * a,
                            m = f - t.borderMiddleWidth * a - t.borderInnerWidth * a,
                            v = m - t.borderInnerWidth * a, g = i - (d - s) / 2, b = g - (c - d) / 2,
                            p = b - (h - c) / 2, w = r - (f - u) / 2, k = w - (m - f) / 2,
                            y = k - (v - m) / 2, x = 0, T = !1;
                        return t.borderOuterWidth && (T = We.drawShadow(e, t, T), G(e, t.borderOuterWidth * a, l, i + t.borderOuterWidth * a / 2 - x, r + t.borderOuterWidth * a / 2 - x, s, u, t.colorBorderOuter, t.colorBorderOuterEnd), x += .5 * a), t.borderMiddleWidth && (T = We.drawShadow(e, t, T), G(e, t.borderMiddleWidth * a, l -= 1 + 2 * x, g + t.borderMiddleWidth * a / 2 - x, w + t.borderMiddleWidth * a / 2 - x, d + 2 * x, f + 2 * x, t.colorBorderMiddle, t.colorBorderMiddleEnd), x += .5 * a), t.borderInnerWidth && (T = We.drawShadow(e, t, T), G(e, t.borderInnerWidth * a, l -= 1 + 2 * x, b + t.borderInnerWidth * a / 2 - x, k + t.borderInnerWidth * a / 2 - x, c + 2 * x, m + 2 * x, t.colorBorderInner, t.colorBorderInnerEnd), x += .5 * a), We.drawShadow(e, t, T), L(e, l, p, y, h + 2 * x, v + 2 * x, t.colorPlate, t.colorPlateEnd), e.restore(), [p, y, h, v]
                    }

                    function X(e, t, i, r, o, n) {
                        var a = pe.pixelRatio, l = n >= o, s = l ? .85 * o : n, d = l ? n : o;
                        i = l ? ye(i + (o - s) / 2) : i;
                        var c = !!t.title, h = !!t.units, u = !!t.valueBox, f = void 0, m = void 0,
                            v = void 0;
                        l ? (m = ye(.05 * d), f = ye(.075 * d), v = ye(.11 * d), c && (d -= f, r += f), h && (d -= m), u && (d -= v)) : (m = f = ye(.15 * s), c && (s -= f, r += f), h && (s -= m));
                        var g = 2 * t.barStrokeWidth,
                            b = t.barBeginCircle ? ye(s * t.barBeginCircle / 200 - g / 2) : 0,
                            p = ye(s * t.barWidth / 100 - g), w = ye(d * t.barLength / 100 - g),
                            k = ye((d - w) / 2), y = ye(i + (l ? s / 2 : k + b)),
                            x = ye(r + (l ? d - k - b + g / 2 : s / 2)),
                            T = !l || t.hasLeft && t.hasRight ? 0 : (t.hasRight ? -1 : 1) * t.ticksWidth / 100 * s,
                            S = l || t.hasLeft && t.hasRight ? 0 : (t.hasRight ? -1 : 1) * t.ticksWidth / 100 * s;
                        return e.barDimensions = {
                            isVertical: l,
                            width: s,
                            length: d,
                            barWidth: p,
                            barLength: w,
                            strokeWidth: g,
                            barMargin: k,
                            radius: b,
                            pixelRatio: a,
                            barOffset: null,
                            titleMargin: c ? f : 0,
                            unitsMargin: h ? m : 0,
                            get ticksLength() {
                                return this.barLength - this.barOffset - this.strokeWidth
                            },
                            X: i + T,
                            Y: r + S,
                            x0: y + T,
                            y0: x + S,
                            baseX: i,
                            baseY: r,
                            ticksPadding: t.ticksPadding / 100
                        }, e.barDimensions
                    }

                    function Y(e, t, i, r, o, n, a) {
                        var l = X(e, t, r, o, n, a), s = l.isVertical, d = l.width, c = l.barWidth,
                            h = l.barLength, u = l.strokeWidth, f = l.barMargin, m = l.radius, v = l.x0,
                            g = l.y0, b = l.X, p = l.Y, w = h;
                        if (e.save(), e.beginPath(), t.barBeginCircle) {
                            var k = We.radians(s ? 270 : 0), y = Math.asin(c / 2 / m), x = Math.cos(y),
                                T = Math.sin(y), S = v + (s ? m * T : m * x - u / 2),
                                V = s ? g - m * x : g + m * T, W = xe(s ? V - g : S - v);
                            e.barDimensions.barOffset = ye(W + m);
                            var O = s ? ye(v - m * T) : S, A = s ? V : ye(g - m * T);
                            "progress" === i && (h = e.barDimensions.barOffset + (h - e.barDimensions.barOffset) * (We.normalizedValue(t).normal - t.minValue) / (t.maxValue - t.minValue));
                            var P = ye(S + h - e.barDimensions.barOffset + u / 2),
                                M = ye(V - h + e.barDimensions.barOffset - u / 2);
                            e.arc(v, g, m, k + y, k - y), s ? (e.moveTo(S, A), e.lineTo(S, M), e.lineTo(O, M), e.lineTo(O, A)) : (e.moveTo(S, A), e.lineTo(P, A), e.lineTo(P, V), e.lineTo(S, V))
                        } else {
                            var B = ye(s ? b + (d - c) / 2 : b + f),
                                C = ye(s ? p + h + f : p + (d - c) / 2);
                            "progress" === i && (h *= (t.value - t.minValue) / (t.maxValue - t.minValue)), s ? e.rect(B, C, c, -h) : e.rect(B, C, h, c)
                        }
                        "progress" !== i && t.barStrokeWidth && (e.lineWidth = u, e.strokeStyle = t.colorBarStroke, e.stroke()), "progress" !== i && t.colorBar ? (e.fillStyle = t.colorBarEnd ? We.linearGradient(e, t.colorBar, t.colorBarEnd, h, s, s ? p : b) : t.colorBar, e.fill()) : "progress" === i && t.colorBarProgress && (e.fillStyle = t.colorBarProgressEnd ? We.linearGradient(e, t.colorBarProgress, t.colorBarProgressEnd, w, s, s ? p : b) : t.colorBarProgress, e.fill()), e.closePath(), t.barBeginCircle && (e.barDimensions.radius += u), e.barDimensions.barWidth += u, e.barDimensions.barLength += u
                    }

                    function U(e, t, i, r, o, n) {
                        Y(e, t, "", i, r, o, n)
                    }

                    function q(e, t) {
                        return t.needleSide !== e || t.tickSide !== e || t.numberSide !== e
                    }

                    function H(e, t, i, r, o, n) {
                        t.barProgress && Y(e, t, "progress", i, r, o, n)
                    }

                    function J(e, t) {
                        var i = e.barDimensions, r = i.isVertical, o = i.width, n = i.length,
                            a = i.barWidth, l = i.barOffset, s = i.barMargin, d = i.X, c = i.Y,
                            h = i.ticksLength, u = i.ticksPadding,
                            f = o * (parseFloat(t.highlightsWidth) || 0) / 100;
                        if (t.highlights && f) {
                            var m = "right" !== t.tickSide, v = "left" !== t.tickSide, g = 0,
                                b = t.highlights.length, p = (o - a) / 2, w = t.maxValue - t.minValue,
                                k = ye(r ? d + p : d + s + l), y = f, x = r ? c + n - s - l : c + p,
                                T = ye((t.ticksWidth / 100 + u) * o) + (f - t.ticksWidth / 100 * o),
                                S = ye(a + u * o);
                            for (e.save(); g < b; g++) {
                                var V = t.highlights[g], W = h * xe(t.minValue - V.from) / w,
                                    O = h * xe((V.to - V.from) / w);
                                e.beginPath(), e.fillStyle = V.color, r ? (m && e.rect(k - T, x - W, y, -O), v && e.rect(k + S, x - W, y, -O)) : (m && e.rect(k + W, x - T, O, y), v && e.rect(k + W, x + S, O, y)), e.fill(), e.closePath()
                            }
                        }
                    }

                    function Z(e, t, i, r, o) {
                        e.beginPath(), e.moveTo(t, i), e.lineTo(r, o), e.stroke(), e.closePath(), e.save()
                    }

                    function $(e, t, i, r, o, n, a, l, s) {
                        var d = e.barDimensions, c = d.isVertical, h = d.length, u = d.barWidth,
                            f = d.barOffset, m = d.barMargin, v = d.pixelRatio, g = d.width, b = d.X,
                            p = d.Y, w = d.ticksLength, k = d.ticksPadding, y = (g - u) / 2, x = void 0,
                            T = void 0, S = 0, V = i.length, W = void 0, O = s * g, A = y - k * g,
                            P = y + u + O + k * g, M = t instanceof Array ? t : new Array(i.length).fill(t);
                        e.lineWidth = l * v, e.save();
                        for (var B = w / (o - r); S < V; S++) W = i[S], e.strokeStyle = M[S], c ? (T = p + h - m - f + (r - W) * B, n && (x = b + A, Z(e, x, T, ye(x - O), T)), a && (x = b + P, Z(e, x, T, ye(x - O), T))) : (x = b + m + f - (r - W) * B, n && (T = p + A, Z(e, x, T, x, ye(T - O))), a && (T = p + P, Z(e, x, ye(T), x, T - O)))
                    }

                    function K(e, t) {
                        var i = We.prepareTicks(t), r = de(i, 2), o = r[0], n = r[1], a = 2,
                            l = (t.maxValue - t.minValue) / (t.majorTicks.length - 1),
                            s = t.colorMajorTicks instanceof Array ? t.colorMajorTicks : new Array(t.majorTicks.length).fill(t.colorStrokeTicks || t.colorMajorTicks);
                        if ($(e, s, t.exactTicks ? t.majorTicks : t.majorTicks.map(function (e, i) {
                            return t.minValue + l * i
                        }), t.minValue, t.maxValue, o, n, a, t.ticksWidth / 100), t.strokeTicks) {
                            var d = e.barDimensions, c = d.isVertical, h = d.length, u = d.width,
                                f = d.barWidth, m = d.barMargin, v = d.barOffset, g = d.X, b = d.Y,
                                p = d.ticksLength, w = d.pixelRatio, k = d.ticksPadding,
                                y = (u - f) / 2 + f + k * u, x = (u - f) / 2 - k * u, T = void 0,
                                S = void 0, V = void 0, W = void 0;
                            e.strokeStyle = t.colorStrokeTicks || s[0], a *= w, c ? (S = b + h - m - v + a / 2, W = S - p - a, o && (V = T = ye(g + x), Q(e, T, S, V, W)), n && (V = T = ye(g + y), Q(e, T, S, V, W))) : (T = g + m + v - a / 2, V = T + p + a, o && (W = S = ye(b + x), Q(e, T, S, V, W)), n && (W = S = ye(b + y), Q(e, T, S, V, W)))
                        }
                    }

                    function Q(e, t, i, r, o) {
                        e.beginPath(), e.moveTo(t, i), e.lineTo(r, o), e.stroke(), e.closePath()
                    }

                    function ee(e, t) {
                        var i = We.prepareTicks(t), r = de(i, 2), o = r[0], n = r[1], a = [],
                            l = t.minValue, s = Math.abs(t.minorTicks) || 0,
                            d = s ? (t.maxValue - t.minValue) / (s * (t.majorTicks.length - 1)) : 0;
                        if (s) if (t.exactTicks) for (var c = Se.mod(t.majorTicks[0], s) || 0; l < t.maxValue; l += s) c + l < t.maxValue && a.push(c + l); else for (; l < t.maxValue; l += d) a.push(l);
                        $(e, t.colorMinorTicks || t.colorStrokeTicks, a, t.minValue, t.maxValue, o, n, 1, t.ticksWidthMinor / 100)
                    }

                    function te(e, t) {
                        var i = e.barDimensions, r = i.isVertical, o = i.length, n = i.width,
                            a = i.barWidth, l = i.barMargin, s = i.barOffset, d = i.X, c = i.Y,
                            h = i.ticksLength, u = i.ticksPadding, f = t.maxValue - t.minValue,
                            m = f / (t.majorTicks.length - 1),
                            v = t.exactTicks ? t.majorTicks : t.majorTicks.map(function (e, i) {
                                return t.minValue + m * i
                            }), g = v.length, b = "right" !== t.numberSide, p = "left" !== t.numberSide,
                            w = t.fontNumbersSize * n / 200, k = 0, y = (t.ticksWidth / 100 + 2 * u) * n,
                            x = (n - a) / 2 - y, T = (n - a) / 2 + a + y, S = void 0, V = void 0,
                            W = void 0, O = void 0,
                            A = t.colorNumbers instanceof Array ? t.colorNumbers : new Array(g).fill(t.colorNumbers),
                            P = t.numbersMargin / 100 * n;
                        for (e.font = We.font(t, "Numbers", n / 200), e.lineWidth = 0, e.textAlign = "center"; k < g; k++) e.fillStyle = A[k], O = t.majorTicks[k], W = t.exactTicks ? h * ((v[k] - t.minValue) / f) : k * h / (g - 1), r ? (V = c + o - l - s - W + w / 3, b && (e.textAlign = "right", e.fillText(O, d + x - P, V)), p && (e.textAlign = "left", e.fillText(O, d + T + P, V))) : (e.measureText(O).width, S = d + l + s + W, b && e.fillText(O, S, c + x - P), p && e.fillText(O, S, c + T + w + P))
                    }

                    function ie(e, t) {
                        if (t.title) {
                            var i = e.barDimensions, r = i.isVertical, o = i.width, n = i.length,
                                a = i.baseX, l = i.baseY, s = i.titleMargin, d = t.fontTitleSize * o / 200,
                                c = ye(a + (r ? o : n) / 2),
                                h = ye(l + s / 2 - (r ? d : d / 2) - .025 * (r ? n : o));
                            e.save(), e.textAlign = "center", e.fillStyle = t.colorTitle, e.font = We.font(t, "Title", o / 200), e.lineWidth = 0, e.fillText(t.title, c, h, r ? o : n)
                        }
                    }

                    function re(e, t) {
                        if (t.units) {
                            var i = e.barDimensions, r = i.isVertical, o = i.width, n = i.length,
                                a = i.baseX, l = i.baseY, s = i.unitsMargin, d = t.fontUnitsSize * o / 200,
                                c = ye(a + (r ? o : n) / 2), h = ye(l + (r ? n : o) + s / 2 - d / 2);
                            e.save(), e.textAlign = "center", e.fillStyle = t.colorUnits, e.font = We.font(t, "Units", o / 200), e.lineWidth = 0, e.fillText(We.formatContext(t, t.units), c, h, r ? o : n)
                        }
                    }

                    function oe(e, t) {
                        if (t.needle) {
                            var i = e.barDimensions, r = i.isVertical, o = i.width, n = i.length,
                                a = i.barWidth, l = i.barOffset, s = i.barMargin, d = i.ticksLength,
                                c = i.X, h = i.Y, u = i.ticksPadding, f = "right" !== t.needleSide,
                                m = "left" !== t.needleSide,
                                v = d * (We.normalizedValue(t).indented - t.minValue) / (t.maxValue - t.minValue),
                                g = (t.ticksWidth / 100 + u) * o, b = a / 2 + g,
                                p = b * (t.needleEnd / 100), w = void 0, k = void 0, y = void 0, x = void 0,
                                T = "arrow" === t.needleType.toLowerCase() ? le : ae, S = (o - a) / 2,
                                V = b * (t.needleStart / 100), W = S - g - V, O = S + a + g + V;
                            e.save(), We.drawNeedleShadow(e, t), r ? (y = ye(h + n - s - l - v), f && (w = ye(c + W), k = w + p, T(e, t, w, y, k, y, p)), m && (w = ye(c + O), k = w - p, T(e, t, w, y, k, y, p, !0))) : (w = ye(c + s + l + v), f && (y = ye(h + W), x = y + p, T(e, t, w, y, w, x, p)), m && (y = ye(h + O), x = y - p, T(e, t, w, y, w, x, p, !0))), e.restore()
                        }
                    }

                    function ne(e, t, i, r) {
                        return t.colorNeedleEnd ? We.linearGradient(e, r ? t.colorNeedleEnd : t.colorNeedle, r ? t.colorNeedle : t.colorNeedleEnd, i, !e.barDimensions.isVertical) : t.colorNeedle
                    }

                    function ae(e, t, i, r, o, n, a, l) {
                        e.lineWidth = t.needleWidth, e.strokeStyle = ne(e, t, a, l), e.beginPath(), e.moveTo(i, r), e.lineTo(o, n), e.stroke(), e.closePath()
                    }

                    function le(e, t, i, r, o, n, a, l) {
                        var s = ye(.4 * a), d = a - s, c = i === o, h = t.needleWidth / 2;
                        e.fillStyle = ne(e, t, a, l), e.beginPath(), c ? (r > n && (d *= -1), e.moveTo(i - h, r), e.lineTo(i + h, r), e.lineTo(i + h, r + d), e.lineTo(i, n), e.lineTo(i - h, r + d), e.lineTo(i - h, r)) : (i > o && (d *= -1), e.moveTo(i, r - h), e.lineTo(i, r + h), e.lineTo(i + d, r + h), e.lineTo(o, r), e.lineTo(i + d, r - h), e.lineTo(i, r - h)), e.fill(), e.closePath()
                    }

                    function se(e, t, i, r, o, n, a) {
                        var l = (parseFloat(t.fontValueSize) || 0) * n / 200, s = (.11 * a - l) / 2;
                        e.barDimensions.isVertical && We.drawValueBox(e, t, i, r + n / 2, o + a - l - s, n)
                    }

                    var de = function () {
                        function e(e, t) {
                            var i = [], r = !0, o = !1, n = void 0;
                            try {
                                for (var a, l = e[Symbol.iterator](); !(r = (a = l.next()).done) && (i.push(a.value), !t || i.length !== t); r = !0) ;
                            } catch (e) {
                                o = !0, n = e
                            } finally {
                                try {
                                    !r && l.return && l.return()
                                } finally {
                                    if (o) throw n
                                }
                            }
                            return i
                        }

                        return function (t, i) {
                            if (Array.isArray(t)) return t;
                            if (Symbol.iterator in Object(t)) return e(t, i);
                            throw new TypeError("Invalid attempt to destructure non-iterable instance")
                        }
                    }(), ce = function e(t, i, r) {
                        null === t && (t = Function.prototype);
                        var o = Object.getOwnPropertyDescriptor(t, i);
                        if (void 0 === o) {
                            var n = Object.getPrototypeOf(t);
                            return null === n ? void 0 : e(n, i, r)
                        }
                        if ("value" in o) return o.value;
                        var a = o.get;
                        if (void 0 !== a) return a.call(r)
                    }, he = function e(t, i, r, o) {
                        var n = Object.getOwnPropertyDescriptor(t, i);
                        if (void 0 === n) {
                            var a = Object.getPrototypeOf(t);
                            null !== a && e(a, i, r, o)
                        } else if ("value" in n && n.writable) n.value = r; else {
                            var l = n.set;
                            void 0 !== l && l.call(o, r)
                        }
                        return r
                    }, ue = function () {
                        function e(e, t) {
                            for (var i = 0; i < t.length; i++) {
                                var r = t[i];
                                r.enumerable = r.enumerable || !1, r.configurable = !0, "value" in r && (r.writable = !0), Object.defineProperty(e, r.key, r)
                            }
                        }

                        return function (t, i, r) {
                            return i && e(t.prototype, i), r && e(t, r), t
                        }
                    }();
                    Object.assign || Object.defineProperty(Object, "assign", {
                        enumerable: !1,
                        configurable: !0,
                        writable: !0,
                        value: function (e, t) {
                            if (void 0 === e || null === e) throw new TypeError("Cannot convert first argument to object");
                            for (var i = Object(e), r = 1; r < arguments.length; r++) {
                                var o = arguments[r];
                                if (void 0 !== o && null !== o) for (var n = Object.keys(Object(o)), a = 0, l = n.length; a < l; a++) {
                                    var s = n[a], d = Object.getOwnPropertyDescriptor(o, s);
                                    void 0 !== d && d.enumerable && (i[s] = o[s])
                                }
                            }
                            return i
                        }
                    }), Array.prototype.indexOf || Object.defineProperty(Array.prototype, "indexOf", {
                        value: function (e, t) {
                            var i;
                            if (null === this) throw new TypeError('"this" is null or not defined');
                            var r = Object(this), o = r.length >>> 0;
                            if (0 === o) return -1;
                            var n = +t || 0;
                            if (Math.abs(n) === 1 / 0 && (n = 0), n >= o) return -1;
                            for (i = Math.max(n >= 0 ? n : o - Math.abs(n), 0); i < o;) {
                                if (i in r && r[i] === e) return i;
                                i++
                            }
                            return -1
                        }
                    }), Array.prototype.fill || Object.defineProperty(Array.prototype, "fill", {
                        value: function (e) {
                            if (null === this) throw new TypeError("this is null or not defined");
                            for (var t = Object(this), i = t.length >>> 0, r = arguments[1], o = r >> 0, n = o < 0 ? Math.max(i + o, 0) : Math.min(o, i), a = arguments[2], l = void 0 === a ? i : a >> 0, s = l < 0 ? Math.max(i + l, 0) : Math.min(l, i); n < s;) t[n] = e, n++;
                            return t
                        }
                    }), "undefined" == typeof window && (window = "undefined" == typeof global ? {} : global);
                    var fe = function () {
                        function e() {
                            o(this, e), this._events = {}, this.addListener = this.on, this.removeListener = this.off
                        }

                        return ue(e, [{
                            key: "emit", value: function (e) {
                                if (this._events[e]) {
                                    for (var t = 0, i = this._events[e].length, r = arguments.length, o = Array(r > 1 ? r - 1 : 0), n = 1; n < r; n++) o[n - 1] = arguments[n];
                                    for (; t < i; t++) this._events[e][t] && this._events[e][t].apply(this, o)
                                }
                            }
                        }, {
                            key: "once", value: function (e) {
                                for (var t = arguments.length, i = Array(t > 1 ? t - 1 : 0), r = 1; r < t; r++) i[r - 1] = arguments[r];
                                for (var o = 0, n = i.length, a = this; o < n; o++) !function () {
                                    var t = i[o], r = function i() {
                                        a.off(e, i), t.apply(a, arguments)
                                    };
                                    i[o] = r
                                }();
                                this.on.apply(this, [e].concat(i))
                            }
                        }, {
                            key: "on", value: function (e) {
                                this._events[e] || (this._events[e] = []);
                                for (var t = 0, i = arguments.length <= 1 ? 0 : arguments.length - 1; t < i; t++) this._events[e].push(arguments.length <= t + 1 ? void 0 : arguments[t + 1])
                            }
                        }, {
                            key: "off", value: function (e) {
                                if (this._events[e]) for (var t = 0, i = arguments.length <= 1 ? 0 : arguments.length - 1; t < i; t++) for (var r = arguments.length <= t + 1 ? void 0 : arguments[t + 1], o = void 0; ~(o = this._events[e].indexOf(r));) this._events[e].splice(o, 1)
                            }
                        }, {
                            key: "removeAllListeners", value: function (e) {
                                delete this._events[e]
                            }
                        }, {
                            key: "listeners", get: function () {
                                return this._events
                            }
                        }]), e
                    }(), me = n("requestAnimationFrame") || function (e) {
                        return setTimeout(function () {
                            return e((new Date).getTime())
                        }, 1e3 / 60)
                    }, ve = {
                        linear: function (e) {
                            return e
                        }, quad: function (e) {
                            return Math.pow(e, 2)
                        }, dequad: function (e) {
                            return 1 - ve.quad(1 - e)
                        }, quint: function (e) {
                            return Math.pow(e, 5)
                        }, dequint: function (e) {
                            return 1 - Math.pow(1 - e, 5)
                        }, cycle: function (e) {
                            return 1 - Math.sin(Math.acos(e))
                        }, decycle: function (e) {
                            return Math.sin(Math.acos(1 - e))
                        }, bounce: function (e) {
                            return 1 - ve.debounce(1 - e)
                        }, debounce: function (e) {
                            for (var t = 0, i = 1; 1; t += i, i /= 2) if (e >= (7 - 4 * t) / 11) return -Math.pow((11 - 6 * t - 11 * e) / 4, 2) + Math.pow(i, 2)
                        }, elastic: function (e) {
                            return 1 - ve.delastic(1 - e)
                        }, delastic: function (e) {
                            return Math.pow(2, 10 * (e - 1)) * Math.cos(20 * Math.PI * 1.5 / 3 * e)
                        }
                    }, ge = function () {
                        function e() {
                            var t = arguments.length > 0 && void 0 !== arguments[0] ? arguments[0] : "linear",
                                i = arguments.length > 1 && void 0 !== arguments[1] ? arguments[1] : 250,
                                r = arguments.length > 2 && void 0 !== arguments[2] ? arguments[2] : function () {
                                },
                                n = arguments.length > 3 && void 0 !== arguments[3] ? arguments[3] : function () {
                                };
                            if (o(this, e), this.duration = i, this.rule = t, this.draw = r, this.end = n, "function" != typeof this.draw) throw new TypeError("Invalid animation draw callback:", r);
                            if ("function" != typeof this.end) throw new TypeError("Invalid animation end callback:", n)
                        }

                        return ue(e, [{
                            key: "animate", value: function (e, t) {
                                var i = this;
                                this.frame && this.cancel();
                                var r = window.performance && window.performance.now ? window.performance.now() : n("animationStartTime") || Date.now();
                                e = e || this.draw, t = t || this.end, this.draw = e, this.end = t, this.frame = me(function (o) {
                                    return a(o, e, r, ve[i.rule] || i.rule, i.duration, t, i)
                                })
                            }
                        }, {
                            key: "cancel", value: function () {
                                if (this.frame) {
                                    (n("cancelAnimationFrame") || function (e) {
                                    })(this.frame), this.frame = null
                                }
                            }
                        }, {
                            key: "destroy", value: function () {
                                this.cancel(), this.draw = null, this.end = null
                            }
                        }]), e
                    }();
                    ge.rules = ve;
                    var be = function () {
                        function t(i, r, n) {
                            o(this, t), this.options = i, this.element = r.toLowerCase(), this.type = t.toDashed(n), this.Type = e[n], this.mutationsObserved = !1, this.isObservable = !!window.MutationObserver, window.GAUGES_NO_AUTO_INIT || t.domReady(this.traverse.bind(this))
                        }

                        return ue(t, [{
                            key: "isValidNode", value: function (e) {
                                return !(!e.tagName || e.tagName.toLowerCase() !== this.element || e.getAttribute("data-type") !== this.type)
                            }
                        }, {
                            key: "traverse", value: function () {
                                for (var e = document.getElementsByTagName(this.element), t = 0, i = e.length; t < i; t++) this.process(e[t]);
                                this.isObservable && !this.mutationsObserved && (new MutationObserver(this.observe.bind(this)).observe(document.body, {
                                    childList: !0,
                                    subtree: !0,
                                    attributes: !0,
                                    characterData: !0,
                                    attributeOldValue: !0,
                                    characterDataOldValue: !0
                                }), this.mutationsObserved = !0)
                            }
                        }, {
                            key: "observe", value: function (e) {
                                for (var t = 0, i = e.length; t < i; t++) {
                                    var r = e[t];
                                    if ("attributes" === r.type && "data-type" === r.attributeName && this.isValidNode(r.target) && r.oldValue !== this.type) setTimeout(this.process.bind(this, r.target)); else if (r.addedNodes && r.addedNodes.length) for (var o = 0, n = r.addedNodes.length; o < n; o++) setTimeout(this.process.bind(this, r.addedNodes[o]))
                                }
                            }
                        }, {
                            key: "process", value: function (e) {
                                var i = this;
                                if (!this.isValidNode(e)) return null;
                                var r = void 0, o = JSON.parse(JSON.stringify(this.options)), n = null;
                                for (r in o) if (o.hasOwnProperty(r)) {
                                    var a = t.toAttributeName(r), l = t.parse(e.getAttribute(a));
                                    null !== l && void 0 !== l && (o[r] = l)
                                }
                                return o.renderTo = e, n = new this.Type(o), n.draw && n.draw(), this.isObservable ? (n.observer = new MutationObserver(function (r) {
                                    r.forEach(function (r) {
                                        if ("attributes" === r.type) {
                                            var o = r.attributeName.toLowerCase(),
                                                a = e.getAttribute(o).toLowerCase();
                                            if ("data-type" === o && a && a !== i.type) n.observer.disconnect(), delete n.observer, n.destroy && n.destroy(); else if ("data-" === o.substr(0, 5)) {
                                                var l = o.substr(5).split("-").map(function (e, t) {
                                                    return t ? e.charAt(0).toUpperCase() + e.substr(1) : e
                                                }).join(""), s = {};
                                                s[l] = t.parse(e.getAttribute(r.attributeName)), "value" === l ? n && (n.value = s[l]) : n.update && n.update(s)
                                            }
                                        }
                                    })
                                }), n.observer.observe(e, {attributes: !0}), n) : n
                            }
                        }], [{
                            key: "parse", value: function (e) {
                                if ("true" === e) return !0;
                                if ("false" === e) return !1;
                                if ("undefined" !== e) {
                                    if ("null" === e) return null;
                                    if (/^[-+#.\w\d\s]+(?:,[-+#.\w\d\s]*)+$/.test(e)) return e.split(",");
                                    try {
                                        return JSON.parse(e)
                                    } catch (e) {
                                    }
                                    return e
                                }
                            }
                        }, {
                            key: "toDashed", value: function (e) {
                                for (var t = e.split(/(?=[A-Z])/), i = 1, r = t.length, o = t[0].toLowerCase(); i < r; i++) o += "-" + t[i].toLowerCase();
                                return o
                            }
                        }, {
                            key: "toCamelCase", value: function (e) {
                                for (var t = !(arguments.length > 1 && void 0 !== arguments[1]) || arguments[1], i = e.split(/-/), r = 0, o = i.length, n = ""; r < o; r++) n += r || t ? i[r][0].toUpperCase() + i[r].substr(1).toLowerCase() : i[r].toLowerCase();
                                return n
                            }
                        }, {
                            key: "toAttributeName", value: function (e) {
                                return "data-" + t.toDashed(e)
                            }
                        }, {
                            key: "domReady", value: function (e) {
                                if (/comp|inter|loaded/.test((window.document || {}).readyState + "")) return e();
                                window.addEventListener ? window.addEventListener("DOMContentLoaded", e, !1) : window.attachEvent && window.attachEvent("onload", e)
                            }
                        }]), t
                    }(), pe = function () {
                        function e(t, i, r) {
                            o(this, e), e.collection.push(this), this.width = i || 0, this.height = r || 0, this.element = t, this.init()
                        }

                        return ue(e, [{
                            key: "init", value: function () {
                                var t = e.pixelRatio;
                                this.element.width = this.width * t, this.element.height = this.height * t, this.element.style.width = this.width + "px", this.element.style.height = this.height + "px", this.elementClone = this.element.cloneNode(!0), this.context = this.element.getContext("2d"), this.contextClone = this.elementClone.getContext("2d"), this.drawWidth = this.element.width, this.drawHeight = this.element.height, this.drawX = this.drawWidth / 2, this.drawY = this.drawHeight / 2, this.minSide = this.drawX < this.drawY ? this.drawX : this.drawY, this.elementClone.initialized = !1, this.contextClone.translate(this.drawX, this.drawY), this.contextClone.save(), this.context.translate(this.drawX, this.drawY), this.context.save(), this.context.max = this.contextClone.max = this.minSide, this.context.maxRadius = this.contextClone.maxRadius = null
                            }
                        }, {
                            key: "destroy", value: function () {
                                var t = e.collection.indexOf(this);
                                ~t && e.collection.splice(t, 1), this.context.clearRect(-this.drawX, -this.drawY, this.drawWidth, this.drawHeight), this.context.max = null, delete this.context.max, this.context.maxRadius = null, delete this.context.maxRadius, this.context = null, this.contextClone = null, this.elementClone = null, this.element = null, this.onRedraw = null
                            }
                        }, {
                            key: "commit", value: function () {
                                var t = e.pixelRatio;
                                return 1 !== t && (this.contextClone.scale(t, t), this.contextClone.save()), this
                            }
                        }, {
                            key: "redraw", value: function () {
                                return this.init(), this.onRedraw && this.onRedraw(), this
                            }
                        }], [{
                            key: "redraw", value: function () {
                                for (var t = 0, i = e.collection.length; t < i; t++) e.collection[t].redraw()
                            }
                        }, {
                            key: "pixelRatio", get: function () {
                                return window.devicePixelRatio || 1
                            }
                        }]), e
                    }();
                    pe.collection = [], window.matchMedia && window.matchMedia("screen and (min-resolution: 2dppx)").addListener(pe.redraw);
                    var we = {
                        renderTo: null,
                        width: 0,
                        height: 0,
                        minValue: 0,
                        maxValue: 100,
                        value: 0,
                        units: !1,
                        exactTicks: !1,
                        majorTicks: [0, 20, 40, 60, 80, 100],
                        minorTicks: 10,
                        strokeTicks: !0,
                        animatedValue: !1,
                        animateOnInit: !1,
                        title: !1,
                        borders: !0,
                        numbersMargin: 1,
                        listeners: null,
                        valueInt: 3,
                        valueDec: 2,
                        majorTicksInt: 1,
                        majorTicksDec: 0,
                        animation: !0,
                        animationDuration: 500,
                        animationRule: "cycle",
                        colorPlate: "#fff",
                        colorPlateEnd: "",
                        colorMajorTicks: "#444",
                        colorMinorTicks: "#666",
                        colorStrokeTicks: "",
                        colorTitle: "#888",
                        colorUnits: "#888",
                        colorNumbers: "#444",
                        colorNeedle: "rgba(240,128,128,1)",
                        colorNeedleEnd: "rgba(255,160,122,.9)",
                        colorValueText: "#444",
                        colorValueTextShadow: "rgba(0,0,0,0.3)",
                        colorBorderShadow: "rgba(0,0,0,0.5)",
                        colorBorderOuter: "#ddd",
                        colorBorderOuterEnd: "#aaa",
                        colorBorderMiddle: "#eee",
                        colorBorderMiddleEnd: "#f0f0f0",
                        colorBorderInner: "#fafafa",
                        colorBorderInnerEnd: "#ccc",
                        colorValueBoxRect: "#888",
                        colorValueBoxRectEnd: "#666",
                        colorValueBoxBackground: "#babab2",
                        colorValueBoxShadow: "rgba(0,0,0,1)",
                        colorNeedleShadowUp: "rgba(2,255,255,0.2)",
                        colorNeedleShadowDown: "rgba(188,143,143,0.45)",
                        colorBarStroke: "#222",
                        colorBar: "#ccc",
                        colorBarProgress: "#888",
                        colorBarShadow: "#000",
                        fontNumbers: "Arial",
                        fontTitle: "Arial",
                        fontUnits: "Arial",
                        fontValue: "Arial",
                        fontNumbersSize: 20,
                        fontTitleSize: 24,
                        fontUnitsSize: 22,
                        fontValueSize: 26,
                        fontNumbersStyle: "normal",
                        fontTitleStyle: "normal",
                        fontUnitsStyle: "normal",
                        fontValueStyle: "normal",
                        fontNumbersWeight: "normal",
                        fontTitleWeight: "normal",
                        fontUnitsWeight: "normal",
                        fontValueWeight: "normal",
                        needle: !0,
                        needleShadow: !0,
                        needleType: "arrow",
                        needleStart: 5,
                        needleEnd: 85,
                        needleWidth: 4,
                        borderOuterWidth: 3,
                        borderMiddleWidth: 3,
                        borderInnerWidth: 3,
                        borderShadowWidth: 3,
                        valueBox: !0,
                        valueBoxStroke: 5,
                        valueBoxWidth: 0,
                        valueText: "",
                        valueTextShadow: !0,
                        valueBoxBorderRadius: 2.5,
                        highlights: [{from: 20, to: 60, color: "#eee"}, {
                            from: 60,
                            to: 80,
                            color: "#ccc"
                        }, {from: 80, to: 100, color: "#999"}],
                        highlightsWidth: 15,
                        highlightsLineCap: "butt",
                        barWidth: 20,
                        barStrokeWidth: 0,
                        barProgress: !0,
                        barShadow: 0
                    };
                    l.prototype = Object.create(Array.prototype), l.prototype.constructor = l, l.prototype.get = function (e) {
                        if ("string" == typeof e) for (var t = 0, i = this.length; t < i; t++) {
                            var r = this[t].options.renderTo.tagName ? this[t].options.renderTo : document.getElementById(this[t].options.renderTo || "");
                            if (r.getAttribute("id") === e) return this[t]
                        } else if ("number" == typeof e) return this[e];
                        return null
                    };
                    var ke = "2.1.7", ye = Math.round, xe = Math.abs, Te = new l;
                    Te.version = ke;
                    var Se = function (t) {
                        function n(t) {
                            o(this, n);
                            var r = i(this, (n.__proto__ || Object.getPrototypeOf(n)).call(this)),
                                a = r.constructor.name;
                            if ("BaseGauge" === a) throw new TypeError("Attempt to instantiate abstract class!");
                            if (Te.push(r), t.listeners && Object.keys(t.listeners).forEach(function (e) {
                                (t.listeners[e] instanceof Array ? t.listeners[e] : [t.listeners[e]]).forEach(function (t) {
                                    r.on(e, t)
                                })
                            }), r.version = ke, r.type = e[a] || n, r.initialized = !1, t.minValue = parseFloat(t.minValue), t.maxValue = parseFloat(t.maxValue), t.value = parseFloat(t.value) || 0, t.borders || (t.borderInnerWidth = t.borderMiddleWidth = t.borderOuterWidth = 0), !t.renderTo) throw TypeError("Canvas element was not specified when creating the Gauge object!");
                            var l = t.renderTo.tagName ? t.renderTo : document.getElementById(t.renderTo);
                            if (!(l instanceof HTMLCanvasElement)) throw TypeError("Given gauge canvas element is invalid!");
                            return t.width = parseFloat(t.width) || 0, t.height = parseFloat(t.height) || 0, t.width && t.height || (t.width || (t.width = l.parentNode ? l.parentNode.offsetWidth : l.offsetWidth), t.height || (t.height = l.parentNode ? l.parentNode.offsetHeight : l.offsetHeight)), r.options = t || {}, r.options.animateOnInit && (r._value = r.options.value, r.options.value = r.options.minValue), r.canvas = new pe(l, t.width, t.height), r.canvas.onRedraw = r.draw.bind(r), r.animation = new ge(t.animationRule, t.animationDuration), r
                        }

                        return r(n, t), ue(n, [{
                            key: "update", value: function (e) {
                                return Object.assign(this.options, this.type.configure(e || {})), this.canvas.width = this.options.width, this.canvas.height = this.options.height, this.animation.rule = this.options.animationRule, this.animation.duration = this.options.animationDuration, this.canvas.redraw(), this
                            }
                        }, {
                            key: "destroy", value: function () {
                                var e = Te.indexOf(this);
                                ~e && Te.splice(e, 1), this.canvas.destroy(), this.canvas = null, this.animation.destroy(), this.animation = null, this.emit("destroy")
                            }
                        }, {
                            key: "draw", value: function () {
                                return this.options.animateOnInit && !this.initialized && (this.value = this._value, this.initialized = !0, this.emit("init")), this.emit("render"), this
                            }
                        }, {
                            key: "value", set: function (e) {
                                var t = this;
                                e = n.ensureValue(e, this.options.minValue);
                                var i = this.options.value;
                                if (e !== i) if (this.options.animation) {
                                    if (this.animation.frame && (this.options.value = this._value, this._value === e)) return this.animation.cancel(), void delete this._value;
                                    void 0 === this._value && (this._value = e), this.emit("animationStart"), this.animation.animate(function (r) {
                                        var o = i + (e - i) * r;
                                        t.options.animatedValue && t.emit("value", o, t.value), t.options.value = o, t.draw(), t.emit("animate", r, t.options.value)
                                    }, function () {
                                        void 0 !== t._value && (t.emit("value", t._value, t.value), t.options.value = t._value, delete t._value), t.draw(), t.emit("animationEnd")
                                    })
                                } else this.emit("value", e, this.value), this.options.value = e, this.draw()
                            }, get: function () {
                                return void 0 === this._value ? this.options.value : this._value
                            }
                        }], [{
                            key: "configure", value: function (e) {
                                return e
                            }
                        }, {
                            key: "initialize", value: function (e, t) {
                                return new be(t, "canvas", e)
                            }
                        }, {
                            key: "fromElement", value: function (e) {
                                var t = be.toCamelCase(e.getAttribute("data-type")), i = e.attributes,
                                    r = 0, o = i.length, n = {};
                                if (t) {
                                    for (/Gauge$/.test(t) || (t += "Gauge"); r < o; r++) n[be.toCamelCase(i[r].name.replace(/^data-/, ""), !1)] = be.parse(i[r].value);
                                    new be(n, e.tagName, t).process(e)
                                }
                            }
                        }, {
                            key: "ensureValue", value: function (e) {
                                var t = arguments.length > 1 && void 0 !== arguments[1] ? arguments[1] : 0;
                                return e = parseFloat(e), !isNaN(e) && isFinite(e) || (e = parseFloat(t) || 0), e
                            }
                        }, {
                            key: "mod", value: function (e, t) {
                                return (e % t + t) % t
                            }
                        }, {
                            key: "version", get: function () {
                                return ke
                            }
                        }]), n
                    }(fe);
                    void 0 !== e && (e.BaseGauge = Se, e.gauges = (window.document || {}).gauges = Te);
                    var Ve = /{([_a-zA-Z]+[_a-zA-Z0-9]*)}/g, We = {
                        roundRect: h,
                        padValue: u,
                        formatMajorTickNumber: f,
                        radians: m,
                        radialPoint: v,
                        linearGradient: g,
                        drawNeedleShadow: p,
                        drawValueBox: x,
                        verifyError: s,
                        prepareTicks: c,
                        drawShadow: b,
                        font: w,
                        normalizedValue: T,
                        formatContext: d
                    }, Oe = Math.PI, Ae = Oe / 2, Pe = Object.assign({}, we, {
                        ticksAngle: 270,
                        startAngle: 45,
                        colorNeedleCircleOuter: "#f0f0f0",
                        colorNeedleCircleOuterEnd: "#ccc",
                        colorNeedleCircleInner: "#e8e8e8",
                        colorNeedleCircleInnerEnd: "#f5f5f5",
                        needleCircleSize: 10,
                        needleCircleInner: !0,
                        needleCircleOuter: !0,
                        needleStart: 20,
                        animationTarget: "needle",
                        useMinPath: !1,
                        barWidth: 0,
                        barStartPosition: "left"
                    }), Me = function (e) {
                        function t(e) {
                            return o(this, t), e = Object.assign({}, Pe, e || {}), i(this, (t.__proto__ || Object.getPrototypeOf(t)).call(this, t.configure(e)))
                        }

                        return r(t, e), ue(t, [{
                            key: "draw", value: function () {
                                try {
                                    var e = this.canvas,
                                        i = [-e.drawX, -e.drawY, e.drawWidth, e.drawHeight], r = i[0],
                                        o = i[1], n = i[2], a = i[3], l = this.options;
                                    if ("needle" === l.animationTarget) {
                                        if (!e.elementClone.initialized) {
                                            var s = e.contextClone;
                                            s.clearRect(r, o, n, a), s.save(), this.emit("beforePlate"), W(s, l), this.emit("beforeHighlights"), O(s, l), this.emit("beforeMinorTicks"), A(s, l), this.emit("beforeMajorTicks"), M(s, l), this.emit("beforeNumbers"), j(s, l), this.emit("beforeTitle"), N(s, l), this.emit("beforeUnits"), E(s, l), e.elementClone.initialized = !0
                                        }
                                        this.canvas.commit(), e.context.clearRect(r, o, n, a), e.context.save(), e.context.drawImage(e.elementClone, r, o, n, a), e.context.save(), this.emit("beforeProgressBar"), D(e.context, l), this.emit("beforeValueBox"), R(e.context, l, z(this)), this.emit("beforeNeedle"), _(e.context, l)
                                    } else {
                                        var d = -We.radians((l.value - l.minValue) / (l.maxValue - l.minValue) * l.ticksAngle);
                                        if (e.context.clearRect(r, o, n, a), e.context.save(), this.emit("beforePlate"), W(e.context, l), e.context.rotate(d), this.emit("beforeHighlights"), O(e.context, l), this.emit("beforeMinorTicks"), A(e.context, l), this.emit("beforeMajorTicks"), M(e.context, l), this.emit("beforeNumbers"), j(e.context, l), this.emit("beforeProgressBar"), D(e.context, l), e.context.rotate(-d), e.context.save(), !e.elementClone.initialized) {
                                            var c = e.contextClone;
                                            c.clearRect(r, o, n, a), c.save(), this.emit("beforeTitle"), N(c, l), this.emit("beforeUnits"), E(c, l), this.emit("beforeNeedle"), _(c, l), e.elementClone.initialized = !0
                                        }
                                        e.context.drawImage(e.elementClone, r, o, n, a)
                                    }
                                    this.emit("beforeValueBox"), R(e.context, l, z(this)), ce(t.prototype.__proto__ || Object.getPrototypeOf(t.prototype), "draw", this).call(this)
                                } catch (e) {
                                    We.verifyError(e)
                                }
                                return this
                            }
                        }, {
                            key: "value", set: function (e) {
                                e = Se.ensureValue(e, this.options.minValue), this.options.animation && 360 === this.options.ticksAngle && this.options.useMinPath && (this._value = e, e = this.options.value + ((e - this.options.value) % 360 + 540) % 360 - 180), he(t.prototype.__proto__ || Object.getPrototypeOf(t.prototype), "value", e, this)
                            }, get: function () {
                                return ce(t.prototype.__proto__ || Object.getPrototypeOf(t.prototype), "value", this)
                            }
                        }], [{
                            key: "configure", value: function (e) {
                                return e.barWidth > 50 && (e.barWidth = 50), isNaN(e.startAngle) && (e.startAngle = 45), isNaN(e.ticksAngle) && (e.ticksAngle = 270), e.ticksAngle > 360 && (e.ticksAngle = 360), e.ticksAngle < 0 && (e.ticksAngle = 0), e.startAngle < 0 && (e.startAngle = 0), e.startAngle > 360 && (e.startAngle = 360), e
                            }
                        }]), t
                    }(Se);
                    void 0 !== e && (e.RadialGauge = Me), Se.initialize("RadialGauge", Pe);
                    var Be = Object.assign({}, we, {
                        borderRadius: 0,
                        barBeginCircle: 30,
                        colorBarEnd: "",
                        colorBarProgressEnd: "",
                        needleWidth: 6,
                        tickSide: "both",
                        needleSide: "both",
                        numberSide: "both",
                        ticksWidth: 10,
                        ticksWidthMinor: 5,
                        ticksPadding: 5,
                        barLength: 85,
                        fontTitleSize: 26,
                        highlightsWidth: 10
                    }), Ce = function (e) {
                        function n(e) {
                            return o(this, n), e = Object.assign({}, Be, e || {}), i(this, (n.__proto__ || Object.getPrototypeOf(n)).call(this, n.configure(e)))
                        }

                        return r(n, e), ue(n, [{
                            key: "draw", value: function () {
                                try {
                                    var e = this.canvas,
                                        i = [-e.drawX, -e.drawY, e.drawWidth, e.drawHeight], r = i[0],
                                        o = i[1], a = i[2], l = i[3], s = this.options;
                                    if (!e.elementClone.initialized) {
                                        var d = e.contextClone;
                                        d.clearRect(r, o, a, l), d.save(), this.emit("beforePlate"), this.drawBox = F(d, s, r, o, a, l), this.emit("beforeBar"), U.apply(void 0, [d, s].concat(t(this.drawBox))), e.context.barDimensions = d.barDimensions, this.emit("beforeHighlights"), J(d, s), this.emit("beforeMinorTicks"), ee(d, s), this.emit("beforeMajorTicks"), K(d, s), this.emit("beforeNumbers"), te(d, s), this.emit("beforeTitle"), ie(d, s), this.emit("beforeUnits"), re(d, s), e.elementClone.initialized = !0
                                    }
                                    this.canvas.commit(), e.context.clearRect(r, o, a, l), e.context.save(), e.context.drawImage(e.elementClone, r, o, a, l), e.context.save(), this.emit("beforeProgressBar"), H.apply(void 0, [e.context, s].concat(t(this.drawBox))), this.emit("beforeNeedle"), oe(e.context, s), this.emit("beforeValueBox"), se.apply(void 0, [e.context, s, s.animatedValue ? this.options.value : this.value].concat(t(this.drawBox))), ce(n.prototype.__proto__ || Object.getPrototypeOf(n.prototype), "draw", this).call(this)
                                } catch (e) {
                                    We.verifyError(e)
                                }
                                return this
                            }
                        }], [{
                            key: "configure", value: function (e) {
                                return e.barStrokeWidth >= e.barWidth && (e.barStrokeWidth = ye(e.barWidth / 2)), e.hasLeft = q("right", e), e.hasRight = q("left", e), e.value > e.maxValue && (e.value = e.maxValue), e.value < e.minValue && (e.value = e.minValue), Se.configure(e)
                            }
                        }]), n
                    }(Se);
                    void 0 !== e && (e.LinearGauge = Ce), Se.initialize("LinearGauge", Be), "undefined" != typeof module && Object.assign(e, {
                        Collection: l,
                        GenericOptions: we,
                        Animation: ge,
                        BaseGauge: Se,
                        drawings: We,
                        SmartCanvas: pe,
                        DomObserver: be,
                        vendorize: n
                    })
                }("undefined" != typeof module ? module.exports : window);
                //# sourceMappingURL=gauge.min.js.map


                var gaugePressure = new RadialGauge({
                    renderTo: 'canvasPressure',
                    width: 160,
                    height: 160,
                    units: "{{isset($Soilmoisture->value)?$Soilmoisture->value : 0}}%",
                    startAngle: 50,
                    ticksAngle: 260,
                    colorPlate: "#ffffff",
                    colorUnits: "#3CA7DB",
                    colorNumbers: "#3CA7DB",
                    needleType: "arrow",
                    needleStart: 0,
                    needleEnd: 50,
                    needleWidth: 4,
                    needleCircleSize: 10,
                    needleCircleInner: false,
                    needleCircleOuter: true,
                    needleShadow: true,
                    colorNeedle: "#3CA7DB",
                    colorNeedleEnd: "#2698CE",
                    colorNeedleCircleOuter: "#3CA7DB",
                    colorNeedleCircleOuterEnd: "#3CA7DB",
//        barWidth: 5,
//        colorBarProgress: '#3CA7DB',
//        colorBar: '#A8D3D5',

                    colorMajorTicks: ["#339ea2", "#ffffff", "#ffffff", "#ffffff", "#ffffff",
                        "#ffffff", "#ffffff", "#ffffff", "#ffffff", "#ffffff", "#ffffff", "#ffffff", "#ffffff", "#ffffff", "#339ea2"],
                    colorMinorTicks: "#ffffff",

                    // Вопрос в мин и макс значениях, при этих значениях анимация не работает
                    minValue: 0,
                    maxValue: 100,

                    majorTicks: ["0", "", "10", "", "20", "", "30", "", "40", "", "50", "", "60", "", "70", "", "80", "", "90", "", "100"],
                    minorTicks: "10",
                    strokeTicks: true,

                    highlights: [
                        {
                            "from": 0,
                            "to": 100,
                            "color": "#339ea2"
                        }
                    ],
                    //
                    highlightsWidth: 25,
                    numbersMargin: 12,
                    animation: true,
                    animationRule: "linear",
                    valueBox: true,
                    borders: false,
                    borderShadowWidth: 8,
                    value: {{isset($Soilmoisture->value)?$Soilmoisture->value : 0}},
                    animateOnInit: true,
                    animatedValue: true,
                    listeners: {
                        value: function (value) {
                            this.update({units: {{isset($Soilmoisture->value)?$Soilmoisture->value : 0}} + ' %'});
                        }
                    }

                }).draw();

            </script>
        @endpush
    @endif

    <div class="shadow-lg  border-2 border-green-500 bg-white rounded-lg mt-2">
        <div class="flex items-center justify-between bg-green-c p-2 text-white bg-green-c rounded-t-lg">
            <svg class="font-bold @if(!$hole->AcStatus) text-red-600 @endif" xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.953 5.25a9 9 0 1 1-11.906 0M12 3v9"/></svg>
{{--            <span class="text-sm font-bold"> برق ایستگاه وصل است</span>--}}
            <h3 class="text-xl font-bold flex-1 text-center">
                هواشناسی چاه
                <a href="{{ route('nOwner.select-piece', ['hole_id' => $hole->id]) }}"
                   class="text-white hover:underline border-b-2 border-green-800">
                    {{$hole->Name}}
                </a>
            </h3>
            <img src="{{ url('img/logo_kav.png') }}" width="40" height="40" class="mr-4">
        </div>

        <!--
    <div class="lg:flex justify-between">
        <h3 class="font-bold text-xs my-2 px-2 text-gray-600">
            اخرین بروزرسانی دما:
        </h3>
        <h3 class="font-bold text-xs my-2 px-2 text-gray-600" style="direction: ltr">
            {{ $hole->getLastTempDateTime() }}
        </h3>
    </div>
    -->

        <!-- بخش بروزرسانی -->
        <div class="flex flex-row items-center justify-between w-full mr-3">
            <!-- بخش تاریخ -->
            <div class="flex items-center space-x-2">
                <div class="text-green-600 text-lg">
                    بروزرسانی:
                    <p class="text-lg" style="direction: ltr; display: inline-block; text-align: left;">
                        {{$hole->getLastTempDateTimeText()}}
                    </p>
                </div>
            </div>

            <!-- دکمه بروزرسانی -->
            <form wire:submit.prevent="refresh" class="flex items-center mt-2">
                <div class="flex items-center pl-4">
                    @if(verta($hole->getLastTempDateTimeText())->diffMinutes() <= 5)
                        <p class="text-xs text-blue-400 text-center">
                            اطلاعات به تازگی بروزرسانی شده است. برای بروزرسانی مجدد
                            {{ 5 - verta($hole->getLastTempDateTimeText())->diffMinutes() }}
                            دقیقه و چندثانیه صبر کنید.
                        </p>
                    @else

                        <button wire:loading.attr="disabled"
                                style="background: linear-gradient(90deg, #1DB954, #1DB954);"
                                class="button-91 h-8 px-3 hover:shadow-lg @if(isset($now_update)) bg-blue-500 @endif">
                            <svg class="h-4 h-4 inline  " aria-hidden="true" wire:loading.remove
                                 focusable="false" data-prefix="far" data-icon="sync-alt"
                                 role="img"
                                 xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                <path fill="currentColor"
                                      d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56-2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>
                            </svg>
                            <svg class="h-3 h-3  inline animate animate-spin" wire:loading
                                 aria-hidden="true" focusable="false" data-prefix="far"
                                 data-icon="sync-alt" role="img"
                                 xmlns="http://www.w3.org/2000/svg"
                                 viewBox="0 0 512 512">
                                <path fill="currentColor"
                                      d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56-2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>
                            </svg>
                            <span class="inline text-sm">
                                                        بروزرسانی
                                                    </span>
                            <span class="inline" id="timer"></span>
                        </button>
                    @endif
                </div>
            </form>
        </div>
        

{{--        <div class="flex justify-center items-center mt-2">--}}
{{--            <div class="flex items-center space-x-2">--}}
{{--                <p class="text-2xl text-center font-bold">--}}
{{--                    @if(isset($hole['LastTemp']))--}}
{{--                        {{ round($hole['LastTemp'], 1) }}&deg;c--}}
{{--                    @else--}}
{{--                        --&deg;C--}}
{{--                    @endif--}}

{{--                </p>--}}
{{--                <x-forecast-icon-weatherapi class="lg:w-28 w-20">--}}
{{--                    <x-slot name="icon">--}}
{{--                        {{ $current['icon'] ?? '--' }}--}}
{{--                    </x-slot>--}}
{{--                </x-forecast-icon-weatherapi>--}}
{{--            </div>--}}
{{--        </div>--}}

{{--        <div class="mb-2 text-center mt-2">--}}
{{--            <div class="lg:flex justify-center items-center">--}}
{{--                <p class="block text-xs leading-normal font-bold text-gray-700 flex justify-center items-center space-x-4">--}}
{{--                    دریافتی امروز تا این لحظه:--}}

{{--                    <span class="font-bold inline-flex items-center " style="direction: ltr">--}}
{{--               <svg class="w-12 h-12" xmlns="http://www.w3.org/2000/svg" width="512" height="512" viewBox="0 0 512 512"><defs><symbol id="meteoconsThermometerSunFill0" viewBox="0 0 196 196"><circle cx="98" cy="98" r="40" fill="url(#meteoconsThermometerSunFill4)" stroke="#f8af18" stroke-miterlimit="10" stroke-width="4"/><path fill="none" stroke="#fbbf24" stroke-linecap="round" stroke-miterlimit="10" stroke-width="12" d="M98 31.4V6m0 184v-25.4M145.1 51l18-17.9M33 163l18-17.9M51 51L33 33m130.1 130.1l-18-18M6 98h25.4M190 98h-25.4"><animateTransform additive="sum" attributeName="transform" dur="6s" repeatCount="indefinite" type="rotate" values="0 98 98; 45 98 98"/></path></symbol><symbol id="meteoconsThermometerSunFill1" viewBox="0 0 72 168"><circle cx="36" cy="132" r="36" fill="#ef4444"/><path fill="none" stroke="#ef4444" stroke-linecap="round" stroke-miterlimit="10" stroke-width="24" d="M36 12v120"><animateTransform attributeName="transform" calcMode="spline" dur="1s" keySplines=".42, 0, .58, 1; .42, 0, .58, 1" repeatCount="indefinite" type="translate" values="0 0; 0 18; 0 0"/></path></symbol><symbol id="meteoconsThermometerSunFill2" viewBox="0 0 118 278"><path fill="url(#meteoconsThermometerSunFill5)" stroke="url(#meteoconsThermometerSunFill6)" stroke-linecap="round" stroke-linejoin="round" stroke-width="6" d="M115 218.2c0 31.4-25 56.8-56 56.8S3 249.6 3 218.2a57 57 0 0 1 24-46.6V35.5a32 32 0 1 1 64 0v136a57 57 0 0 1 24 46.7ZM63 83h28M63 51h28m-28 64h28"/></symbol><symbol id="meteoconsThermometerSunFill3" viewBox="0 0 118 278"><use width="72" height="168" href="#meteoconsThermometerSunFill1" transform="translate(23 87)"/><use width="118" height="278" href="#meteoconsThermometerSunFill2"/></symbol><linearGradient id="meteoconsThermometerSunFill4" x1="78" x2="118" y1="63.4" y2="132.7" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#fbbf24"/><stop offset=".5" stop-color="#fbbf24"/><stop offset="1" stop-color="#f59e0b"/></linearGradient><linearGradient id="meteoconsThermometerSunFill5" x1="-7.2" x2="116.4" y1="36.3" y2="250.4" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#515a69" stop-opacity="0.1"/><stop offset=".5" stop-color="#6b7280" stop-opacity="0.1"/><stop offset="1" stop-color="#384354" stop-opacity="0.1"/></linearGradient><linearGradient id="meteoconsThermometerSunFill6" x1="-8.7" x2="117.9" y1="33.7" y2="253" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#d4d7dd"/><stop offset=".5" stop-color="#d4d7dd"/><stop offset="1" stop-color="#bec1c6"/></linearGradient><clipPath id="meteoconsThermometerSunFill7"><path fill="none" d="M256 392c31 0 56-25.4 56-56.8a57 57 0 0 0-24-46.6V152.5a32.2 32.2 0 0 0-32-32.5V79.7h167.2V392Zm4-192h28m-28-32h28m-28 64h28"/></clipPath></defs><g clip-path="url(#meteoconsThermometerSunFill7)"><use width="196" height="196" href="#meteoconsThermometerSunFill0" transform="translate(216 108)"/></g><use width="118" height="278" href="#meteoconsThermometerSunFill3" transform="translate(197 117)"/></svg>--}}
{{--                {{ $max ? round($max, 1) : '--' }}&deg;--}}
{{--            </span>--}}

{{--                    <span class="font-bold inline-flex items-center mr-2 " style="direction: ltr">--}}
{{--                <svg class="h-12 w-12" xmlns="http://www.w3.org/2000/svg" width="512" height="512" viewBox="0 0 512 512"><defs><symbol id="meteoconsThermometerColder0" viewBox="0 0 72 168"><circle cx="36" cy="132" r="36" fill="#2885c7"/><path fill="none" stroke="#2885c7" stroke-linecap="round" stroke-miterlimit="10" stroke-width="24" d="M36 12v120"><animateTransform attributeName="transform" calcMode="spline" dur="1s" keySplines=".42, 0, .58, 1; .42, 0, .58, 1" repeatCount="indefinite" type="translate" values="0 0; 0 18; 0 0"/></path></symbol><symbol id="meteoconsThermometerColder1" viewBox="0 0 118 278"><path fill="none" stroke="#cbd5e1" stroke-linecap="round" stroke-linejoin="round" stroke-width="6" d="M115 218.2c0 31.4-25 56.8-56 56.8S3 249.6 3 218.2a57 57 0 0 1 24-46.6V35.5a32 32 0 1 1 64 0v136a57 57 0 0 1 24 46.7ZM63 83h28M63 51h28m-28 64h28"/></symbol><symbol id="meteoconsThermometerColder2" viewBox="0 0 118 278"><use width="72" height="168" href="#meteoconsThermometerColder0" transform="translate(23 87)"/><use width="118" height="278" href="#meteoconsThermometerColder1"/></symbol></defs><use width="118" height="278" href="#meteoconsThermometerColder2" transform="translate(197 117)"/><path fill="#2a81bf" d="M372.5 271a4.6 4.6 0 0 0-3.2 1.3L350 290.7l-19.3-18.4a4.6 4.6 0 0 0-6.4 0a4.1 4.1 0 0 0 0 6l22.5 21.4a4.6 4.6 0 0 0 6.4 0l22.5-21.4a4.1 4.1 0 0 0 0-6a4.6 4.6 0 0 0-3.2-1.3Z" opacity="0"><animateTransform attributeName="transform" begin="-1.2s" calcMode="spline" dur="3s" keySplines=".55, 0, .1, 1; .55, 0, .1, 1" repeatCount="indefinite" type="translate" values="0 -30; 0 0; 0 30"/><animate attributeName="opacity" begin="-1.2s" calcMode="spline" dur="3s" keySplines=".55, 0, .1, 1; .55, 0, .1, 1" repeatCount="indefinite" values="0; 1; 0"/></path><path fill="#2a81bf" d="M372.5 244a4.6 4.6 0 0 0-3.2 1.3L350 263.7l-19.3-18.4a4.6 4.6 0 0 0-6.4 0a4.1 4.1 0 0 0 0 6l22.5 21.4a4.6 4.6 0 0 0 6.4 0l22.5-21.4a4.1 4.1 0 0 0 0-6a4.6 4.6 0 0 0-3.2-1.3Z" opacity="0"><animateTransform attributeName="transform" begin="-1.1s" calcMode="spline" dur="3s" keySplines=".55, 0, .1, 1; .55, 0, .1, 1" repeatCount="indefinite" type="translate" values="0 -30; 0 0; 0 30"/><animate attributeName="opacity" begin="-1.1s" calcMode="spline" dur="3s" keySplines=".55, 0, .1, 1; .55, 0, .1, 1" repeatCount="indefinite" values="0; 1; 0"/></path><path fill="#2a81bf" d="M372.5 217a4.6 4.6 0 0 0-3.2 1.3L350 236.7l-19.3-18.4a4.6 4.6 0 0 0-6.4 0a4.1 4.1 0 0 0 0 6l22.5 21.4a4.6 4.6 0 0 0 6.4 0l22.5-21.4a4.1 4.1 0 0 0 0-6a4.6 4.6 0 0 0-3.2-1.3Z" opacity="0"><animateTransform attributeName="transform" begin="-1s" calcMode="spline" dur="3s" keySplines=".55, 0, .1, 1; .55, 0, .1, 1" repeatCount="indefinite" type="translate" values="0 -30; 0 0; 0 30"/><animate attributeName="opacity" begin="-1s" calcMode="spline" dur="3s" keySplines=".55, 0, .1, 1; .55, 0, .1, 1" repeatCount="indefinite" values="0; 1; 0"/></path></svg>--}}
{{--                {{ $min ? round($min, 1) : '--' }}&deg;--}}
{{--            </span>--}}
{{--                </p>--}}
{{--            </div>--}}
{{--        </div>--}}
        <div class="grid grid-cols-3 gap-1 sm:gap-3 items-center w-full min-w-0">
            <div class="grid-cols-1">

                <div class="flex flex-col items-center gap-2 p-1 ">

                    <canvas wire:ignore  class="block w-[76px] sm:w-[100px] h-auto max-w-full" style="background: none" data-type="radial-gauge"
                            data-width="100"
                            data-height="100"
                            data-major-ticks='600,700,800,900,1000,1100,1200,1300,1400'
                            data-color-numbers="#000"
                            data-title=""
                            data-units="Ps"
                            data-width="80"
                            data-height="80"
                            data-min-value="600"
                            data-max-value="1400"
                            data-highlights="true"
                            data-to-highlights="880"
                            data-color-highlights="rgba(78,   78, 76, 0.5)"
                            data-borders="false"

                            data-minor-ticks="10"
                            data-ticks-angle="270"
                            data-start-angle="45"
                            data-stroke-ticks="true"
                            data-value-int="1"
                            data-value="{{ isset($pressure->value) ? $pressure->value : 0 }}"
                            data-value-dec="0"
                            data-color-plate="#fff"
                            data-color-major-ticks="#686868"
                            data-color-minor-ticks="#686868"
                            data-value-box="true"
                            data-color-value-text="#000"
                            data-color-value-box-rect="#fff"
                            data-color-value-box-rect-end="#fff"
                            data-color-value-box-background="#fff"
                            data-color-value-box-shadow="false"
                            data-color-value-text-shadow="false"
                            data-color-needle-shadow-up="true"
                            data-color-needle-shadow-down="true"
                            data-color-needle="rgba(200, 50, 50, .75)"
                            data-color-needle-end="rgba(200, 50, 50, .75)"
                            data-color-needle-circle-outer="rgba(200, 200, 200, 1)"
                            data-color-needle-circle-outer-end="rgba(200, 200, 200, 1)"
                            data-needle-type="arrow"
                            data-needle-width="5"
                            data-needle-value="30"
                            data-needle-circle-size="10"
                            data-needle-circle-outer="true"
                            data-needle-circle-inner="false"
                            data-animation-duration="1500"
                            data-animation-rule="dequint"

                            data-fontTitle="Verdana"
                            data-font-units="Verdana"
                            data-font-value="Led"
                            data-font-value-style="italic"
                            data-font-numbers-size="16"
                            data-font-numbers-style="italic"
                            data-font-numbers-weight="bold"
                            data-font-title-size="24"
                            data-font-units-size="16"
                            data-font-value-size="30"
                            data-animated-value="true"

                    ></canvas>

                    {{--                <canvas wire:ignore--}}
                    {{--                        width="100"--}}
                    {{--                        height="100"--}}
                    {{--                        data-type="radial-gauge"--}}
                    {{--                        data-min-value="600" data-max-value="1400"--}}
                    {{--                        data-value="{{ isset($pressure->value) ? $pressure->value : 0 }}">--}}
                    {{--                </canvas>--}}

                    <div class="flex flex-col items-center justify-center text-xs font-bold text-blue-700 w-full py-1"
                         style="direction: rtl;">

                        <span>فشار هوا:</span>

                        <span class="mt-1">
        @if(isset($pressure->value))
                                {{ $pressure->value }} ps
                            @else
                                --
                            @endif
    </span>

                    </div>




                </div>
            </div>
            <div class="grid-cols-1">
                <div class="flex justify-center items-center mt-2">
                    <div class="flex items-center space-x-2">
                        <p class="text-2xl text-center font-bold">
                            @if(isset($hole['LastTemp']))
                                {{ round($hole['LastTemp'], 1) }}&deg;c
                            @else
                                --&deg;C
                            @endif

                        </p>
                        <x-forecast-icon-weatherapi
                                :icon="$current['icon'] ?? null"
                                class="w-10 md:w-16 h-10 md:h-16 ml-2"
                        />

                    </div>
                </div>

                <div class="text-center mt-2">

                    <p class="text-xs font-bold text-gray-700 mb-4">
                        دریافتی تااین لحظه:
                    </p>


                    <div class="flex justify-center gap-8">

                        <span class="font-bold inline-flex items-center " style="direction: ltr">
               <svg class="w-12 h-12" xmlns="http://www.w3.org/2000/svg" width="512" height="512" viewBox="0 0 512 512"><defs><symbol id="meteoconsThermometerSunFill0" viewBox="0 0 196 196"><circle cx="98" cy="98" r="40" fill="url(#meteoconsThermometerSunFill4)" stroke="#f8af18" stroke-miterlimit="10" stroke-width="4"/><path fill="none" stroke="#fbbf24" stroke-linecap="round" stroke-miterlimit="10" stroke-width="12" d="M98 31.4V6m0 184v-25.4M145.1 51l18-17.9M33 163l18-17.9M51 51L33 33m130.1 130.1l-18-18M6 98h25.4M190 98h-25.4"><animateTransform additive="sum" attributeName="transform" dur="6s" repeatCount="indefinite" type="rotate" values="0 98 98; 45 98 98"/></path></symbol><symbol id="meteoconsThermometerSunFill1" viewBox="0 0 72 168"><circle cx="36" cy="132" r="36" fill="#ef4444"/><path fill="none" stroke="#ef4444" stroke-linecap="round" stroke-miterlimit="10" stroke-width="24" d="M36 12v120"><animateTransform attributeName="transform" calcMode="spline" dur="1s" keySplines=".42, 0, .58, 1; .42, 0, .58, 1" repeatCount="indefinite" type="translate" values="0 0; 0 18; 0 0"/></path></symbol><symbol id="meteoconsThermometerSunFill2" viewBox="0 0 118 278"><path fill="url(#meteoconsThermometerSunFill5)" stroke="url(#meteoconsThermometerSunFill6)" stroke-linecap="round" stroke-linejoin="round" stroke-width="6" d="M115 218.2c0 31.4-25 56.8-56 56.8S3 249.6 3 218.2a57 57 0 0 1 24-46.6V35.5a32 32 0 1 1 64 0v136a57 57 0 0 1 24 46.7ZM63 83h28M63 51h28m-28 64h28"/></symbol><symbol id="meteoconsThermometerSunFill3" viewBox="0 0 118 278"><use width="72" height="168" href="#meteoconsThermometerSunFill1" transform="translate(23 87)"/><use width="118" height="278" href="#meteoconsThermometerSunFill2"/></symbol><linearGradient id="meteoconsThermometerSunFill4" x1="78" x2="118" y1="63.4" y2="132.7" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#fbbf24"/><stop offset=".5" stop-color="#fbbf24"/><stop offset="1" stop-color="#f59e0b"/></linearGradient><linearGradient id="meteoconsThermometerSunFill5" x1="-7.2" x2="116.4" y1="36.3" y2="250.4" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#515a69" stop-opacity="0.1"/><stop offset=".5" stop-color="#6b7280" stop-opacity="0.1"/><stop offset="1" stop-color="#384354" stop-opacity="0.1"/></linearGradient><linearGradient id="meteoconsThermometerSunFill6" x1="-8.7" x2="117.9" y1="33.7" y2="253" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#d4d7dd"/><stop offset=".5" stop-color="#d4d7dd"/><stop offset="1" stop-color="#bec1c6"/></linearGradient><clipPath id="meteoconsThermometerSunFill7"><path fill="none" d="M256 392c31 0 56-25.4 56-56.8a57 57 0 0 0-24-46.6V152.5a32.2 32.2 0 0 0-32-32.5V79.7h167.2V392Zm4-192h28m-28-32h28m-28 64h28"/></clipPath></defs><g clip-path="url(#meteoconsThermometerSunFill7)"><use width="196" height="196" href="#meteoconsThermometerSunFill0" transform="translate(216 108)"/></g><use width="118" height="278" href="#meteoconsThermometerSunFill3" transform="translate(197 117)"/></svg>
                {{ !is_null($max) ? round($max, 1) : '--' }}&deg;
            </span>

                        <span class="font-bold inline-flex items-center mr-2 " style="direction: ltr">
                <svg class="h-12 w-12" xmlns="http://www.w3.org/2000/svg" width="512" height="512" viewBox="0 0 512 512"><defs><symbol id="meteoconsThermometerColder0" viewBox="0 0 72 168"><circle cx="36" cy="132" r="36" fill="#2885c7"/><path fill="none" stroke="#2885c7" stroke-linecap="round" stroke-miterlimit="10" stroke-width="24" d="M36 12v120"><animateTransform attributeName="transform" calcMode="spline" dur="1s" keySplines=".42, 0, .58, 1; .42, 0, .58, 1" repeatCount="indefinite" type="translate" values="0 0; 0 18; 0 0"/></path></symbol><symbol id="meteoconsThermometerColder1" viewBox="0 0 118 278"><path fill="none" stroke="#cbd5e1" stroke-linecap="round" stroke-linejoin="round" stroke-width="6" d="M115 218.2c0 31.4-25 56.8-56 56.8S3 249.6 3 218.2a57 57 0 0 1 24-46.6V35.5a32 32 0 1 1 64 0v136a57 57 0 0 1 24 46.7ZM63 83h28M63 51h28m-28 64h28"/></symbol><symbol id="meteoconsThermometerColder2" viewBox="0 0 118 278"><use width="72" height="168" href="#meteoconsThermometerColder0" transform="translate(23 87)"/><use width="118" height="278" href="#meteoconsThermometerColder1"/></symbol></defs><use width="118" height="278" href="#meteoconsThermometerColder2" transform="translate(197 117)"/><path fill="#2a81bf" d="M372.5 271a4.6 4.6 0 0 0-3.2 1.3L350 290.7l-19.3-18.4a4.6 4.6 0 0 0-6.4 0a4.1 4.1 0 0 0 0 6l22.5 21.4a4.6 4.6 0 0 0 6.4 0l22.5-21.4a4.1 4.1 0 0 0 0-6a4.6 4.6 0 0 0-3.2-1.3Z" opacity="0"><animateTransform attributeName="transform" begin="-1.2s" calcMode="spline" dur="3s" keySplines=".55, 0, .1, 1; .55, 0, .1, 1" repeatCount="indefinite" type="translate" values="0 -30; 0 0; 0 30"/><animate attributeName="opacity" begin="-1.2s" calcMode="spline" dur="3s" keySplines=".55, 0, .1, 1; .55, 0, .1, 1" repeatCount="indefinite" values="0; 1; 0"/></path><path fill="#2a81bf" d="M372.5 244a4.6 4.6 0 0 0-3.2 1.3L350 263.7l-19.3-18.4a4.6 4.6 0 0 0-6.4 0a4.1 4.1 0 0 0 0 6l22.5 21.4a4.6 4.6 0 0 0 6.4 0l22.5-21.4a4.1 4.1 0 0 0 0-6a4.6 4.6 0 0 0-3.2-1.3Z" opacity="0"><animateTransform attributeName="transform" begin="-1.1s" calcMode="spline" dur="3s" keySplines=".55, 0, .1, 1; .55, 0, .1, 1" repeatCount="indefinite" type="translate" values="0 -30; 0 0; 0 30"/><animate attributeName="opacity" begin="-1.1s" calcMode="spline" dur="3s" keySplines=".55, 0, .1, 1; .55, 0, .1, 1" repeatCount="indefinite" values="0; 1; 0"/></path><path fill="#2a81bf" d="M372.5 217a4.6 4.6 0 0 0-3.2 1.3L350 236.7l-19.3-18.4a4.6 4.6 0 0 0-6.4 0a4.1 4.1 0 0 0 0 6l22.5 21.4a4.6 4.6 0 0 0 6.4 0l22.5-21.4a4.1 4.1 0 0 0 0-6a4.6 4.6 0 0 0-3.2-1.3Z" opacity="0"><animateTransform attributeName="transform" begin="-1s" calcMode="spline" dur="3s" keySplines=".55, 0, .1, 1; .55, 0, .1, 1" repeatCount="indefinite" type="translate" values="0 -30; 0 0; 0 30"/><animate attributeName="opacity" begin="-1s" calcMode="spline" dur="3s" keySplines=".55, 0, .1, 1; .55, 0, .1, 1" repeatCount="indefinite" values="0; 1; 0"/></path></svg>
                {{ !is_null($min) ? round($min, 1) : '--' }}&deg;
            </span>
                    </div>
                </div>
            </div>


                <div class="grid-cols-1">
                <div class="flex flex-col items-center gap-2 p-1 ">

                    <canvas wire:ignore  class="block w-[76px] sm:w-[100px] h-auto max-w-full" style="background: none" data-type="radial-gauge"
                            data-width="100"
                            data-height="100"
                            data-major-ticks='0,10,20,30,40,50,60,70,80,90,100'
                            data-color-numbers="#000"
                            data-title=""
                            data-units="%"
                            data-width="80"
                            data-height="80"
                            data-min-value="0"
                            data-max-value="100"
                            data-highlights="true"
                            data-color-highlights="rgba(78,   78, 76, 0.5)"
                            data-borders="false"

                            data-minor-ticks="10"
                            data-ticks-angle="270"
                            data-start-angle="45"
                            data-stroke-ticks="true"
                            data-value-int="1"
                            data-value="{{ $hole['LastRotobat'] ?? 0 }}"
                            data-value-dec="0"
                            data-color-plate="#fff"
                            data-color-major-ticks="#686868"
                            data-color-minor-ticks="#686868"
                            data-value-box="true"
                            data-color-value-text="#000"
                            data-color-value-box-rect="#fff"
                            data-color-value-box-rect-end="#fff"
                            data-color-value-box-background="#fff"
                            data-color-value-box-shadow="false"
                            data-color-value-text-shadow="false"
                            data-color-needle-shadow-up="true"
                            data-color-needle-shadow-down="true"
                            data-color-needle="rgba(200, 50, 50, .75)"
                            data-color-needle-end="rgba(200, 50, 50, .75)"
                            data-color-needle-circle-outer="rgba(200, 200, 200, 1)"
                            data-color-needle-circle-outer-end="rgba(200, 200, 200, 1)"
                            data-needle-type="arrow"
                            data-needle-width="5"
                            data-needle-value="30"
                            data-needle-circle-size="10"
                            data-needle-circle-outer="true"
                            data-needle-circle-inner="false"
                            data-animation-duration="1500"
                            data-animation-rule="dequint"

                            data-fontTitle="Verdana"
                            data-font-units="Verdana"
                            data-font-value="Led"
                            data-font-value-style="italic"
                            data-font-numbers-size="16"
                            data-font-numbers-style="italic"
                            data-font-numbers-weight="bold"
                            data-font-title-size="24"
                            data-font-units-size="16"
                            data-font-value-size="30"
                            data-animated-value="true"

                    ></canvas>

                    {{--                <canvas--}}
                    {{--                        width="100"--}}
                    {{--                        height="100"--}}
                    {{--                        data-type="radial-gauge"--}}
                    {{--                        data-min-value="1" data-max-value="100"--}}
                    {{--                        data-value="{{ $hole['LastRotobat'] ?? 0 }}">--}}
                    {{--                </canvas>--}}

                    <div class="flex flex-col items-center justify-center text-xs font-bold text-blue-700 w-full py-1"
                         style="direction: rtl;">

                        <span>رطوبت هوا:</span>

                        <span class="mt-1">
        {{ round($hole['LastRotobat'], 1) ?? "قطع ارتباط" }}%
    </span>

                    </div>




                </div>

            </div>

        </div>






        <div class="grid grid-cols-3 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 px-2 gap-2">
            <!-- Box 1 -->
{{--            <div class="bg-green-50 border-dotted border-green-300 shadow-lg text-xs flex flex-col items-center justify-center lg:h-24 h-20">--}}
{{--                <h3 class="bg-green-500 text-white text-center font-bold py-1 w-full">سرعت باد</h3>--}}


{{--                <lottie-player--}}
{{--                        class="mx-2"--}}
{{--                        autoplay--}}
{{--                        loop--}}
{{--                        mode="normal"--}}
{{--                        speed="{{ round($wind, 1) }}"--}}
{{--                        src="{{ url('json/wind.json') }}"--}}
{{--                        style="width: 40px;">--}}
{{--                </lottie-player>--}}


{{--                <div class="flex justify-center items-center flex-grow">--}}
{{--    <span class="text-sm font-bold flex">--}}
{{--        <span class="mr-1">{{ $hole['LastWindSpeed'] ? 'm/s' : '' }}</span>--}}
{{--        {{ $hole['LastWindSpeed'] ? $hole['LastWindSpeed'] : '--' }}--}}
{{--    </span>--}}
{{--                </div>--}}
{{--            </div>--}}
            <div class="bg-green-50 border-dotted border-green-300 shadow-lg text-xs flex flex-col items-center justify-center lg:h-24 h-20">

                <h3 class="bg-green-500 text-white text-center font-bold py-1 w-full">
                    سرعت باد
                </h3>


                <lottie-player
                        class="mx-2"
                        autoplay
                        loop
                        mode="normal"
                        speed="{{ round($wind, 1) }}"
                        src="{{ url('json/wind.json') }}"
                        style="width: 40px;">
                </lottie-player>


                <div class="flex justify-center items-center flex-grow gap-2">

        <span class="text-sm font-bold flex items-center gap-1">


        <span id="windUnit" class="text-gray-600">
        {{ $hole['LastWindSpeed'] ? 'm/s' : '' }}

    </span>

   <span id="windValue">
       {{ $hole['LastWindSpeed'] ? $hole['LastWindSpeed'] : '--' }}
    </span>

</span>


                    <!-- دکمه تبدیل واحد -->
                    <button
                            onclick="convertWindUnit()"
                            class="w-5 h-5 bg-blue-300 text-blue-700  m -1 rounded-md flex items-center justify-center shadow hover:bg-blue-300 transition">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             width="18"
                             height="18"
                             viewBox="0 0 24 24">

                            <path fill="currentColor"
                                  d="M12.075 15.475q-.725.025-1.387-.237t-1.163-.763t-.763-1.125t-.262-1.325q0-.25.025-.487t.1-.463q.1-.3-.012-.6t-.388-.425q-.3-.125-.587 0t-.388.425q-.125.375-.187.75T7 12q0 1 .388 1.913t1.087 1.612q.675.7 1.588 1.075t1.887.4l-.425.425q-.225.225-.225.525t.225.525t.525.225t.525-.225l1.6-1.6q.3-.3.3-.7t-.3-.7l-1.6-1.6q-.225-.225-.525-.225t-.525.225t-.225.525t.225.525zM12 22q-2.075 0-3.9-.788t-3.175-2.137T2.788 15.9T2 12t.788-3.9t2.137-3.175T8.1 2.788T12 2t3.9.788t3.175 2.137T21.213 8.1T22 12t-.788 3.9t-2.137 3.175t-3.175 2.138T12 22"/>
                        </svg>

                    </button>

                </div>

            </div>


            <script>

                let windUnit = "ms";

                let windSpeed = {{ $hole['LastWindSpeed'] ?? 0 }};


                function convertWindUnit() {

                    let value = document.getElementById('windValue');
                    let unit = document.getElementById('windUnit');


                    if (windUnit === "ms") {

                        // تبدیل متر بر ثانیه به کیلومتر بر ساعت
                        value.innerHTML = (windSpeed * 3.6).toFixed(1);
                        unit.innerHTML = "km/h";

                        windUnit = "kmh";

                    } else {

                        // برگشت به متر بر ثانیه
                        value.innerHTML = windSpeed.toFixed(1);
                        unit.innerHTML = "m/s";

                        windUnit = "ms";

                    }

                }

            </script>

            <!-- Box 2 -->
            <div class="bg-green-50 border-dotted border-green-300 shadow-lg  text-xs flex flex-col items-center justify-center lg:h-24 h-20">
                <h3 class="bg-green-500 text-white text-center font-bold py-1 w-full">جهت باد</h3>
                <svg xmlns="http://www.w3.org/2000/svg" width="56" height="56" class="lg:w-8 lg:h-8 w-6 h-6" viewBox="0 0 30 30"><path fill="currentColor" d="M3.74 14.5c0-2.04.51-3.93 1.52-5.66s2.38-3.1 4.11-4.11s3.61-1.51 5.64-1.51c1.52 0 2.98.3 4.37.89s2.58 1.4 3.59 2.4s1.81 2.2 2.4 3.6s.89 2.85.89 4.39c0 1.52-.3 2.98-.89 4.37s-1.4 2.59-2.4 3.59s-2.2 1.8-3.59 2.39s-2.84.89-4.37.89s-3-.3-4.39-.89s-2.59-1.4-3.6-2.4s-1.8-2.2-2.4-3.58s-.88-2.84-.88-4.37m2.48 0c0 2.37.86 4.43 2.59 6.18c1.73 1.73 3.79 2.59 6.2 2.59c1.58 0 3.05-.39 4.39-1.18s2.42-1.85 3.21-3.2s1.19-2.81 1.19-4.39s-.4-3.05-1.19-4.4s-1.86-2.42-3.21-3.21s-2.81-1.18-4.39-1.18s-3.05.39-4.39 1.18S8.2 8.75 7.4 10.1s-1.18 2.82-1.18 4.4m4.89 5.85l3.75-13.11q.015-.15.15-.15c.135 0 .14.05.15.15l3.74 13.11c.04.11.03.19-.02.25s-.13.06-.24 0l-3.47-1.3c-.1-.04-.2-.04-.29 0l-3.5 1.3q-.15.09-.21 0c-.06-.09-.08-.15-.06-.25"/></svg>
                <div class="flex justify-center items-center flex-grow">
            <span class="text-sm font-bold">
                {{$hole->GetLastWindDegreesValue()}}
            </span>
                </div>
            </div>



            <!-- Box 3 -->
            <div class="bg-green-50 border-dotted border-green-300 shadow-lg text-xs flex flex-col items-center justify-center lg:h-24 h-20">
                <h3 class="bg-green-500 text-white text-center font-bold py-1 w-full">ابرناکی</h3>
                <lottie-player
                        class="mx-2"
                        autoplay
                        loop--}}mode="normal"
                        speed="1"
                        src="{{'json/cloud_owner.json'}}"
                        style="width: 40px"
                >
                </lottie-player>

                <div class="flex justify-center items-center flex-grow">
            <span class="text-sm font-bold">
                {{ isset($current['cloud_cover']) ? round($current['cloud_cover'], 1) : '--' }}%
            </span>
                </div>
            </div>


            <!-- Box 4 -->
{{--            <div class="bg-green-50 border-dotted border-green-300 shadow-lg text-xs flex flex-col items-center justify-center lg:h-24 h-20">--}}
{{--                <h3 class="bg-green-500 text-white text-center font-bold py-1 w-full"> بارش امروز</h3>--}}



{{--                <lottie-player--}}
{{--                        class="mx-2"--}}
{{--                        autoplay--}}
{{--                        loop--}}
{{--                        mode="normal"--}}
{{--                        speed="1"--}}
{{--                        src="{{'json/weather.json'}}"--}}
{{--                        style="width: 40px"--}}
{{--                >--}}
{{--                </lottie-player>--}}

{{--                <div class="flex justify-center items-center flex-grow">--}}
{{--    <span class="text-sm font-bold flex">--}}
{{--        <span class="mr-1">mm</span>--}}
{{--        {{ \App\Repository\TempRepository::GetSumRainToday($hole->id) }}--}}
{{--    </span>--}}
{{--                </div>--}}
{{--            </div>--}}
            @php
                $rainToday = \App\Repository\TempRepository::GetSumRainToday($hole->id);
            @endphp

            <div class="{{ $rainToday > 0 ? 'bg-blue-100 border-blue-400' : 'bg-green-50 border-green-300' }}
            border-dotted shadow-lg text-xs flex flex-col items-center justify-center lg:h-24 h-20">

                <h3 class="{{ $rainToday > 0 ? 'bg-blue-500' : 'bg-green-500' }}
                text-white text-center font-bold py-1 w-full">
                    بارش امروز
                </h3>

                <lottie-player
                        class="mx-2"
                        autoplay
                        loop
                        mode="normal"
                        speed="1"
                        src="{{ 'json/weather.json' }}"
                        style="width: 40px">
                </lottie-player>

                <div class="flex justify-center items-center flex-grow">
        <span class="text-sm font-bold flex">
            <span class="mr-1">mm</span>
            {{ $rainToday }}
        </span>
                </div>
            </div>


            <!-- Box5  -->
            <div class="bg-green-50 border-dotted border-green-300 shadow-lg text-xs flex flex-col items-center justify-center lg:h-24 h-20">
                <h3 class="bg-green-500 text-white text-center font-bold py-1 w-full">بارش از مهر</h3>
                <svg xmlns="http://www.w3.org/2000/svg" width="56" height="56" class="lg:w-8 lg:h-8 w-6 h-6" viewBox="0 0 24 24">
                    <path fill="currentColor" d="M4.72 11.439q-.183.084-.379.024q-.195-.061-.28-.244l-2.5-5q-.084-.182-.023-.378q.06-.195.243-.28q.183-.084.378-.023q.195.06.28.243l2.5 5q.084.183.024.378t-.244.28m3.5 7q-.182.103-.378.033q-.195-.07-.299-.253l-2-4q-.084-.182-.014-.378q.07-.195.253-.299q.183-.084.378-.014t.28.253l2.019 4q.084.183.014.368q-.07.186-.253.29m2.05-5q-.182.084-.387.024t-.29-.244l-3.5-7q-.084-.182-.024-.378q.06-.195.244-.28q.182-.103.387-.033t.29.253l3.5 7q.084.183.024.378t-.244.28m2.15-5q-.182.103-.378.043q-.195-.06-.28-.243l-.994-2.02q-.084-.182-.024-.387t.244-.29q.182-.084.384-.014t.287.253l1 2q.084.183.014.368q-.07.186-.253.29m.6 9.994q-.182.104-.387.036t-.29-.25l-1-2q-.084-.182-.014-.387t.253-.29t.368-.014t.29.253l1.019 1.98q.084.183.014.376q-.07.192-.253.296m4.65 0q-.182.104-.378.036q-.195-.067-.28-.25l-3.5-7q-.084-.182-.023-.378q.06-.195.243-.299q.183-.084.387-.014t.29.253l3.5 6.98q.084.183.014.376q-.07.192-.253.296m1.55-5.994q-.182.103-.378.033q-.195-.07-.299-.253l-3-6q-.084-.182-.014-.387t.253-.29t.378-.014t.28.253l3 6q.084.183.024.378t-.244.28m3 6q-.182.103-.378.033q-.195-.07-.299-.253l-1.5-3q-.084-.182-.014-.387t.253-.29t.378-.014t.28.253l1.5 3q.084.183.024.378t-.244.28"/>
                </svg>
                <div class="flex justify-center items-center flex-grow">
        <span class="text-sm font-bold flex">
            <span class="mr-1">mm</span>
            {{ \App\Repository\TempRepository::GetSumRain($hole->id) }}
        </span>
                </div>
            </div>

            <!-- Box 6 -->
            <div class="bg-green-50 border-dotted border-green-300 shadow-lg text-xs flex flex-col items-center justify-center lg:h-24 h-20">
                <h3 class="bg-green-500 text-white text-center font-bold py-1 w-full">احتمال بارش </h3>
                <lottie-player
                        class="mx-2"
                        autoplay
                        loop
                        mode="normal"
                        speed="1"
                        src="{{'json/weather.json'}}"
                        style="width: 40px"
                >
                </lottie-player>
                <div class="flex justify-center items-center flex-grow">
            <span class="text-sm font-bold">
                @if(!isset($today['rain_chance']) && \App\Repository\TempRepository::GetSumRainToday($hole->id))
                    10%
                @else
                    {{ $today['rain_chance'] ?? 0 }}%
                @endif
            </span>
                </div>
            </div>


            <!-- Box 7 -->
            <div class="bg-green-50 border-dotted border-green-300 shadow-lg text-xs flex flex-col items-center justify-center min-h-16 lg:h-20">
                <h3 class="bg-green-500 text-white text-center py-1 w-full text-[10px] lg:text-xs">شدت نور</h3>
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" class="lg:w-8 lg:h-8 w-6 h-6" viewBox="0 0 24 24">
                    <g fill="none" stroke="currentColor" stroke-width="1">
                        <circle cx="12" cy="12" r="3.5"/>
                        <path stroke-linecap="round" d="M12 5V3m0 18v-2m4.95-11.95l1.414-1.414M5.636 18.364L7.05 16.95M19 12h2M3 12h2m11.95 4.95l1.414 1.414M5.636 5.636L7.05 7.05"/>
                    </g>
                </svg>
                <div class="flex justify-center items-center flex-grow">
        <span class="text-[10px] lg:text-xs font-bold">
                    <?php $hour = \Carbon\Carbon::now()->hour; ?>
            @if ($hour >= 18 || $hour < 6)
                0
            @else
                @if(isset($light->value))
                    {{$light->value}}
                @else
                    ----
                @endif

            @endif

        </span>
                </div>


                {{--                <hr class="border-yellow-300 my-1 w-full">--}}
                {{--                <div class="flex justify-center items-center">--}}
                {{--            <span class="text-xs text-left font-bold">--}}
                {{--                @if(isset($light->created_at))--}}
                {{--                    {{verta($light->created_at)->format('Y/m/d H:i')}}--}}
                {{--                @else--}}
                {{--                    ------}}
                {{--                @endif--}}
                {{--            </span>--}}
                {{--                </div>--}}
            </div>

            <!-- Box 8 -->
            <div class="bg-green-50 border-dotted border-green-300 shadow-lg text-xs flex flex-col items-center justify-center lg:h-24 h-20">
                <h3 class="bg-green-500 text-white text-center font-bold py-1 w-full">اشعه UV</h3>
                <svg xmlns="http://www.w3.org/2000/svg" width="56" height="56"class="lg:w-8 lg:h-8 w-6 h-6" viewBox="0 0 512 512"><defs><linearGradient id="meteoconsUvIndexFill0" x1="150" x2="234" y1="119.2" y2="264.8" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#fbbf24"/><stop offset=".5" stop-color="#fbbf24"/><stop offset="1" stop-color="#f59e0b"/></linearGradient><clipPath id="meteoconsUvIndexFill1"><path fill="none" d="M64 64h384v192H328a72 72 0 0 0-72 72v120H64Z"/></clipPath><symbol id="meteoconsUvIndexFill2" viewBox="0 0 384 384"><circle cx="192" cy="192" r="84" fill="url(#meteoconsUvIndexFill0)" stroke="#f8af18" stroke-miterlimit="10" stroke-width="6"/><path fill="none" stroke="#fbbf24" stroke-linecap="round" stroke-miterlimit="10" stroke-width="24" d="M192 61.7V12m0 360v-49.7m92.2-222.5l35-35M64.8 319.2l35.1-35.1m0-184.4l-35-35m254.5 254.5l-35.1-35.1M61.7 192H12m360 0h-49.7"><animateTransform additive="sum" attributeName="transform" dur="6s" repeatCount="indefinite" type="rotate" values="0 192 192; 45 192 192"/></path></symbol></defs><g clip-path="url(#meteoconsUvIndexFill1)"><use width="384" height="384" href="#meteoconsUvIndexFill2" transform="translate(64 64)"/><path fill="none" stroke="#f8af18" stroke-miterlimit="10" stroke-width="6" d="M254 338v-10a74 74 0 0 1 74-74h10"/></g><path fill="#374251" d="M337.7 388q-14.4 0-22.1-6.8t-7.8-19.3V316h18.3v46q0 11 11.7 11t11.6-11v-46h18.3v45.9q0 12.7-7.8 19.4t-22.2 6.7Zm75.7-43.5l8.2-28.5h18.6l-22.6 69.8h-19.4L375.8 316h18.8l8.2 28.4l5.4 22Z"/></svg>

                <div class="flex justify-center items-center flex-grow">
            <span class="text-sm font-bold">
                {{ isset($current['uv']) ? $current['uv'] : '--' }}
            </span>
                </div>
            </div>
            <!-- Box 9 -->
            <div class="bg-green-50 md:col-span-2 border-dotted border-green-300 shadow-lg text-xs flex flex-col items-center justify-center lg:h-24 h-20">
                <h3 class="bg-green-500 text-white text-center font-bold py-1 w-full">نقطه شبنم</h3>
                <lottie-player
                        class="mx-2"
                        autoplay
                        loop
                        mode="normal"
                        speed="1"
                        src="{{url('json/dew.json')}}"
                        style="width: 40px"
                >
                </lottie-player>
                <div class="flex justify-center items-center flex-grow">
        <span class="text-sm font-bold flex items-center">
            <?php $dewPoint=$hole->GetLastDewPoint() ?>
            <span>{{is_numeric($dewPoint)? abs($dewPoint): $dewPoint }}&deg;C</span>
            <!-- علامت منفی در صورت لزوم در سمت راست قرار می‌گیرد -->
            <span>{{ $hole->GetLastDewPoint() < 0 ? '-' : '' }}</span>
        </span>
                </div>
            </div>
        </div>


{{--        <div class="mt-2 grid lg:grid-cols-2 px-2 gap-2 w-full">--}}

{{--            <div class="flex flex-col items-center gap-2 p-1 border-2 border-blue-300 rounded-lg shadow-md h-auto md:h-[200px]">--}}
{{--                <p class="text-lg font-bold text-blue-700 text-center bg-blue-300 py-1 w-full ">--}}
{{--                    فشار هوا--}}

{{--                </p>--}}
{{--                <canvas wire:ignore style="background: none" data-type="radial-gauge"--}}
{{--                        data-major-ticks='600,700,800,900,1000,1100,1200,1300,1400'--}}
{{--                        data-color-numbers="#000"--}}
{{--                        data-title=""--}}
{{--                        data-units="Ps"--}}
{{--                        data-width="150"--}}
{{--                        data-height="150"--}}
{{--                        data-min-value="600"--}}
{{--                        data-max-value="1400"--}}
{{--                        data-highlights="true"--}}
{{--                        data-to-highlights="880"--}}
{{--                        data-color-highlights="rgba(78,   78, 76, 0.5)"--}}
{{--                        data-borders="false"--}}

{{--                        data-minor-ticks="10"--}}
{{--                        data-ticks-angle="270"--}}
{{--                        data-start-angle="45"--}}
{{--                        data-stroke-ticks="true"--}}
{{--                        data-value-int="1"--}}
{{--                        data-value="{{ isset($pressure->value) ? $pressure->value : 0 }}"--}}
{{--                        data-value-dec="0"--}}
{{--                        data-color-plate="#fff"--}}
{{--                        data-color-major-ticks="#686868"--}}
{{--                        data-color-minor-ticks="#686868"--}}
{{--                        data-value-box="true"--}}
{{--                        data-color-value-text="#000"--}}
{{--                        data-color-value-box-rect="#fff"--}}
{{--                        data-color-value-box-rect-end="#fff"--}}
{{--                        data-color-value-box-background="#fff"--}}
{{--                        data-color-value-box-shadow="false"--}}
{{--                        data-color-value-text-shadow="false"--}}
{{--                        data-color-needle-shadow-up="true"--}}
{{--                        data-color-needle-shadow-down="true"--}}
{{--                        data-color-needle="rgba(200, 50, 50, .75)"--}}
{{--                        data-color-needle-end="rgba(200, 50, 50, .75)"--}}
{{--                        data-color-needle-circle-outer="rgba(200, 200, 200, 1)"--}}
{{--                        data-color-needle-circle-outer-end="rgba(200, 200, 200, 1)"--}}
{{--                        data-needle-type="arrow"--}}
{{--                        data-needle-width="5"--}}
{{--                        data-needle-value="30"--}}
{{--                        data-needle-circle-size="10"--}}
{{--                        data-needle-circle-outer="true"--}}
{{--                        data-needle-circle-inner="false"--}}
{{--                        data-animation-duration="1500"--}}
{{--                        data-animation-rule="dequint"--}}

{{--                        data-fontTitle="Verdana"--}}
{{--                        data-font-units="Verdana"--}}
{{--                        data-font-value="Led"--}}
{{--                        data-font-value-style="italic"--}}
{{--                        data-font-numbers-size="20"--}}
{{--                        data-font-numbers-style="italic"--}}
{{--                        data-font-numbers-weight="bold"--}}
{{--                        data-font-title-size="24"--}}
{{--                        data-font-units-size="22"--}}
{{--                        data-font-value-size="50"--}}
{{--                        data-animated-value="true"--}}

{{--                ></canvas>--}}

{{--                <canvas wire:ignore--}}
{{--                        width="100"--}}
{{--                        height="100"--}}
{{--                        data-type="radial-gauge"--}}
{{--                        data-min-value="600" data-max-value="1400"--}}
{{--                        data-value="{{ isset($pressure->value) ? $pressure->value : 0 }}">--}}
{{--                </canvas>--}}
{{--                <p class="text- lg font-bold text-gray-700 text-center" style="direction: ltr">--}}
{{--                    @if(isset($pressure->value))--}}


{{--                        {{ $pressure->value }}--}}
{{--                        ps--}}
{{--                    @else--}}
{{--                        ----}}
{{--                    @endif</p>--}}

{{--            </div>--}}


{{--            <div class="flex flex-col items-center gap-2 p-1 border-2 border-blue-300 rounded-lg shadow-md h-auto md:h-[200px]">--}}
{{--                <p class="text-lg font-bold text-blue-700 text-center bg-blue-300 py-1 w-full">--}}

{{--                    رطوبت هوا--}}

{{--                </p>--}}
{{--                <canvas wire:ignore style="background: none" data-type="radial-gauge"--}}
{{--                        data-major-ticks='0,10,20,30,40,50,60,70,80,90,100'--}}
{{--                        data-color-numbers="#000"--}}
{{--                        data-title=""--}}
{{--                        data-units="%"--}}
{{--                        data-width="150"--}}
{{--                        data-height="150"--}}
{{--                        data-min-value="0"--}}
{{--                        data-max-value="100"--}}
{{--                        data-highlights="true"--}}
{{--                        data-color-highlights="rgba(78,   78, 76, 0.5)"--}}
{{--                        data-borders="false"--}}

{{--                        data-minor-ticks="10"--}}
{{--                        data-ticks-angle="270"--}}
{{--                        data-start-angle="45"--}}
{{--                        data-stroke-ticks="true"--}}
{{--                        data-value-int="1"--}}
{{--                        data-value="{{ $hole['LastRotobat'] ?? 0 }}"--}}
{{--                        data-value-dec="0"--}}
{{--                        data-color-plate="#fff"--}}
{{--                        data-color-major-ticks="#686868"--}}
{{--                        data-color-minor-ticks="#686868"--}}
{{--                        data-value-box="true"--}}
{{--                        data-color-value-text="#000"--}}
{{--                        data-color-value-box-rect="#fff"--}}
{{--                        data-color-value-box-rect-end="#fff"--}}
{{--                        data-color-value-box-background="#fff"--}}
{{--                        data-color-value-box-shadow="false"--}}
{{--                        data-color-value-text-shadow="false"--}}
{{--                        data-color-needle-shadow-up="true"--}}
{{--                        data-color-needle-shadow-down="true"--}}
{{--                        data-color-needle="rgba(200, 50, 50, .75)"--}}
{{--                        data-color-needle-end="rgba(200, 50, 50, .75)"--}}
{{--                        data-color-needle-circle-outer="rgba(200, 200, 200, 1)"--}}
{{--                        data-color-needle-circle-outer-end="rgba(200, 200, 200, 1)"--}}
{{--                        data-needle-type="arrow"--}}
{{--                        data-needle-width="5"--}}
{{--                        data-needle-value="30"--}}
{{--                        data-needle-circle-size="10"--}}
{{--                        data-needle-circle-outer="true"--}}
{{--                        data-needle-circle-inner="false"--}}
{{--                        data-animation-duration="1500"--}}
{{--                        data-animation-rule="dequint"--}}

{{--                        data-fontTitle="Verdana"--}}
{{--                        data-font-units="Verdana"--}}
{{--                        data-font-value="Led"--}}
{{--                        data-font-value-style="italic"--}}
{{--                        data-font-numbers-size="20"--}}
{{--                        data-font-numbers-style="italic"--}}
{{--                        data-font-numbers-weight="bold"--}}
{{--                        data-font-title-size="24"--}}
{{--                        data-font-units-size="22"--}}
{{--                        data-font-value-size="50"--}}
{{--                        data-animated-value="true"--}}

{{--                ></canvas>--}}

{{--                <canvas--}}
{{--                        width="100"--}}
{{--                        height="100"--}}
{{--                        data-type="radial-gauge"--}}
{{--                        data-min-value="1" data-max-value="100"--}}
{{--                        data-value="{{ $hole['LastRotobat'] ?? 0 }}">--}}
{{--                </canvas>--}}
{{--                <p class="text-lg font-bold text-gray-700 text-center">--}}
{{--                {{ $hole['LastRotobat'] ?? "قطع ارتباط" }}%--}}
{{--                </p>--}}


{{--            </div>--}}

{{--        </div>--}}

{{--        <!-- بخش بروزرسانی فشار/رطوبت (کامنت شده) -->--}}
{{--        <!----}}
{{--<div class="lg:flex my-3 justify-between items-center">--}}
{{--    <p class="block text-xs leading-normal font-bold text-gray-700">--}}
{{--        بروزرسانی:--}}
{{--    </p>--}}
{{--    <p class="block text-xs leading-normal text-left font-bold text-gray-700" style="direction: ltr">--}}
{{--        @if(isset($pressure->created_at))--}}
{{--            {{verta($pressure->created_at)->format('Y/m/d H:i')}}--}}
{{--        @else--}}
{{--            ------}}
{{--        @endif--}}
{{--        </p>--}}
{{--    </div>--}}
{{---->--}}


        <div class="mt-4 text-center mb-4">
            <a href="{{route('nOwner.weather-piece',['future'=>true])}}"
               class="eleven button px-1 text-sm py-2 bg-green-c m-1">
                آینده جوی ماهواره ای
            </a>
            <a href="{{route('nOwner.ai-weather')}}"
               class="eleven button text-center px-1 text-sm py-2 bg-green-c m-1">
                آینده جوی هوش مصنوعی
            </a>
{{--            <a href="{{route('nOwner.weather-piece')}}"--}}
{{--               class="eleven button px-4 text-sm py-2 bg-green-c m-1">--}}
{{--                هواشناسی هوشمند--}}
{{--            </a>--}}
            <a href="{{route('nOwner.weather-piece',['old'=>true])}}"
               class="eleven button px-1 text-sm py-2 bg-green-c m-1">
                گذشته جوی
            </a>
            <a href="{{url('/owner/report')}}"
               class="eleven button px-1 text-sm py-2 bg-green-c m-1">
                گزارش ها
            </a>



        </div>
    </div>

    <div class="lg:grid @if($date_control_pump)  lg:grid-cols-2 @endif gap-4 grid-cols-1">

        <div class="shadow-lg border-2 border-green-500  border-green-500 bg-white rounded-lg mt-2">
            <div  class="flex items-center justify-between bg-green-c p-2 text-white bg-green-c rounded-t-lg">
                <h3 class="text-xl font-bold flex-1 text-center">هواشناسی کشاورزی باغ

                    <a href="{{ route('nOwner.select-piece', ['hole_id' => $hole->id]) }}" class="text-white hover:underline border-b-2 border-green-800">
                        {{$piece->Name}}
                    </a>
                </h3>
                <div>
                    <img src="{{ url('img/logo_kav.png') }}" width="40" height="40">
                </div>
            </div>



            @php
                $percentSarmazadegi = null;

                try {
                    $calc = \Kavoshgaran\Frostbite\EmpiricalFrostbiteCalculator::calculate(
                        $this->hole,
                        (now()->hour < 6)
                            ? now()->subDay()->toDateString()
                            : now()->toDateString()
                    );

                    if (! $calc->hasError()) {
                        $percentSarmazadegi = $calc->getValue()->getPossibility();
                    }
                } catch (\Exception $e) {
                    $percentSarmazadegi = null;
                }


                // =========================
                // رنگ دور باغ - سرمازدگی
                // =========================
                if ($percentSarmazadegi !== null) {

                    if ($percentSarmazadegi >= 45) {
                        $color = '#D21312';

                    } elseif ($percentSarmazadegi >= 5) {
                        $color = '#f58888';

                    } else {
                        $color = '#27a624';
                    }

                } else {
                    $color = '#27a624';
                }


                // =========================
                // نیاز آبی باغ
                // =========================
                $niaz = \Kavoshgaran\Services\WaterNeedRepository::niaz(
                    $piece,
                    now()->toDateString()
                );


                // =========================
                // رنگ داخل باغ - نیاز آبی
                // =========================
                if ($niaz <= 0.1) {

                    $fillColor = 'rgba(0,0,140,0.2)';

                } elseif ($niaz <= 0.25) {

                    $fillColor = 'rgba(0,0,140,0.4)';

                } elseif ($niaz <= 0.5) {

                    $fillColor = 'rgba(0,0,140,0.6)';

                } elseif ($niaz <= 0.7) {

                    $fillColor = 'rgba(0,0,140,0.7)';

                } else {

                    $fillColor = 'rgba(0,0,140,0.9)';
                }

            @endphp

<div class="grid lg:grid-cols-2">
    <div class="grid-col-1">
        <div class="grid-col-1">

            <div style="
    position: relative;
    height: 300px;
    overflow: hidden;
">

                <div id="mapPolygon" style="height:300px;"></div>

                <!-- 🔶 Legend پایین نقشه -->
                <div style="
    position: absolute;
    bottom: 5px;
    left: 5px;
    z-index: 10;
    font-family: Vazir;
    pointer-events: none;
">
                    <div style="
    background: rgba(255,255,255,0.95);
    border-radius: 5px;
    padding: 5px 7px;
    height: 290px;
    box-sizing: border-box;
    box-shadow: 0 1px 5px rgba(0,0,0,0.25);
    font-size: 8px;
    line-height: 1.5;
">

                        <div style="
            text-align: center;
            font-weight: bold;
            margin-bottom: 30px;
            font-size: 12px;
        ">
                            رنگ دور باغ
                        </div>

                        <div style="display:flex;align-items:center;margin-bottom:20px;">
                            <div style="width:18px;height:10px;background:#D21312;margin-left:6px;"></div>
                            <span>سرمازدگی بیش از 45%</span>
                        </div>

                        <div style="display:flex;align-items:center;margin-bottom:20px;">
                            <div style="width:18px;height:10px;background:#f58888;margin-left:6px;"></div>
                            <span>سرمازدگی 5 تا 45%</span>
                        </div>

                        <div style="display:flex;align-items:center;margin-bottom:20px;">
                            <div style="width:18px;height:10px;background:#FF5F9E;margin-left:6px;"></div>
                            <span>آفتاب‌سوختگی</span>
                        </div>

                        <div style="display:flex;align-items:center;margin-bottom:20px;">
                            <div style="width:18px;height:10px;background:#F94C10;margin-left:6px;"></div>
                            <span>گرمازدگی</span>
                        </div>

                        <div style="display:flex;align-items:center;margin-bottom:20px;">
                            <div style="width:18px;height:10px;background:#F8DE22;margin-left:6px;"></div>
                            <span>نوسانات جوی</span>
                        </div>

                        <div style="display:flex;align-items:center;">
                            <div style="width:18px;height:10px;background:#27a624;margin-left:6px;"></div>
                            <span>شرایط مساعد</span>
                        </div>

                    </div>


                </div>
                <div style="
                position: absolute;
                bottom: 5px;
                right: 5px;
                z-index: 10;
                font-family: Vazir;
                pointer-events: none;
            ">
                    <div style="
    background: rgba(255,255,255,0.95);
    border-radius: 5px;
    padding: 5px 7px;
    height: 290px;
    box-sizing: border-box;
    box-shadow: 0 1px 5px rgba(0,0,0,0.25);
    font-size: 8px;
    line-height: 1.5;
">

                        <div style="
                        text-align: center;
                        font-weight: bold;
                        margin-bottom: 30px;
                        font-size: 12px;
                    ">
                            رنگ داخل باغ
                        </div>

                        <div style="display:flex;align-items:center;margin-bottom:20px;">
                            <div style="width:18px;height:10px;background:rgba(0,0,140,0.1);margin-left:6px;"></div>
                            <span>نیاز آبی بسیار کم</span>
                        </div>

                        <div style="display:flex;align-items:center;margin-bottom:20px;">
                            <div style="width:18px;height:10px;background:rgba(0,0,140,0.3);margin-left:6px;"></div>
                            <span>نیاز آبی کم</span>
                        </div>

                        <div style="display:flex;align-items:center;margin-bottom:20px;">
                            <div style="width:18px;height:10px;background:rgba(0,0,140,0.5);margin-left:6px;"></div>
                            <span>نیاز آبی متوسط</span>
                        </div>

                        <div style="display:flex;align-items:center;margin-bottom:20px;">
                            <div style="width:18px;height:10px;background:rgba(0,0,140,0.7);margin-left:6px;"></div>
                            <span>نیاز آبی زیاد</span>
                        </div>

                        <div style="display:flex;align-items:center;">
                            <div style="width:18px;height:10px;background:rgba(0,0,140,0.9);margin-left:6px;"></div>
                            <span>نیاز آبی بسیار شدید</span>
                        </div>

                    </div>
                </div>

            </div>


        </div>

    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {

            var map = L.map('mapPolygon', {
                zoomControl: false,
                attributionControl: false,
                scrollWheelZoom: false,
                doubleClickZoom: false,
                touchZoom: false,
                boxZoom: false,
                keyboard: false,
                dragging: false
            });



            var bounds = [];

            @if(isset($piece) && isset($piece->field))

            var latlngs = [
                    @foreach($piece->field->getGeometries()[0]->getGeometries() as $point)
                [{{ $point->latitude }}, {{ $point->longitude }}],
                @endforeach
            ];

            if (latlngs.length > 0) {

                var polygon = L.polygon(latlngs, {
                    color: '{{ $color }}',
                    weight: 4,
                    fillColor: '{{ $fillColor }}',
                    fillOpacity: 1
                }).addTo(map);
                bounds.push(...latlngs);
            }

            @endif
            if (bounds.length > 0) {
                map.fitBounds(bounds, {
                    padding: [100, 100]
                });
            }

        });
    </script>

        <div class="grid-col-1">
            <div class="px-4">
                <div class="flex justify-between items-center w-100">
                    <div>

                        <svg class="w-24 h-24  inline-block" xmlns="http://www.w3.org/2000/svg" width="512" height="512" viewBox="0 0 512 512"><defs><symbol id="meteoconsThermometerColder0" viewBox="0 0 72 168"><circle cx="36" cy="132" r="36" fill="#2885c7"/><path fill="none" stroke="#2885c7" stroke-linecap="round" stroke-miterlimit="10" stroke-width="24" d="M36 12v120"><animateTransform attributeName="transform" calcMode="spline" dur="1s" keySplines=".42, 0, .58, 1; .42, 0, .58, 1" repeatCount="indefinite" type="translate" values="0 0; 0 18; 0 0"/></path></symbol><symbol id="meteoconsThermometerColder1" viewBox="0 0 118 278"><path fill="none" stroke="#cbd5e1" stroke-linecap="round" stroke-linejoin="round" stroke-width="6" d="M115 218.2c0 31.4-25 56.8-56 56.8S3 249.6 3 218.2a57 57 0 0 1 24-46.6V35.5a32 32 0 1 1 64 0v136a57 57 0 0 1 24 46.7ZM63 83h28M63 51h28m-28 64h28"/></symbol><symbol id="meteoconsThermometerColder2" viewBox="0 0 118 278"><use width="72" height="168" href="#meteoconsThermometerColder0" transform="translate(23 87)"/><use width="118" height="278" href="#meteoconsThermometerColder1"/></symbol></defs><use width="118" height="278" href="#meteoconsThermometerColder2" transform="translate(197 117)"/><path fill="#2a81bf" d="M372.5 271a4.6 4.6 0 0 0-3.2 1.3L350 290.7l-19.3-18.4a4.6 4.6 0 0 0-6.4 0a4.1 4.1 0 0 0 0 6l22.5 21.4a4.6 4.6 0 0 0 6.4 0l22.5-21.4a4.1 4.1 0 0 0 0-6a4.6 4.6 0 0 0-3.2-1.3Z" opacity="0"><animateTransform attributeName="transform" begin="-1.2s" calcMode="spline" dur="3s" keySplines=".55, 0, .1, 1; .55, 0, .1, 1" repeatCount="indefinite" type="translate" values="0 -30; 0 0; 0 30"/><animate attributeName="opacity" begin="-1.2s" calcMode="spline" dur="3s" keySplines=".55, 0, .1, 1; .55, 0, .1, 1" repeatCount="indefinite" values="0; 1; 0"/></path><path fill="#2a81bf" d="M372.5 244a4.6 4.6 0 0 0-3.2 1.3L350 263.7l-19.3-18.4a4.6 4.6 0 0 0-6.4 0a4.1 4.1 0 0 0 0 6l22.5 21.4a4.6 4.6 0 0 0 6.4 0l22.5-21.4a4.1 4.1 0 0 0 0-6a4.6 4.6 0 0 0-3.2-1.3Z" opacity="0"><animateTransform attributeName="transform" begin="-1.1s" calcMode="spline" dur="3s" keySplines=".55, 0, .1, 1; .55, 0, .1, 1" repeatCount="indefinite" type="translate" values="0 -30; 0 0; 0 30"/><animate attributeName="opacity" begin="-1.1s" calcMode="spline" dur="3s" keySplines=".55, 0, .1, 1; .55, 0, .1, 1" repeatCount="indefinite" values="0; 1; 0"/></path><path fill="#2a81bf" d="M372.5 217a4.6 4.6 0 0 0-3.2 1.3L350 236.7l-19.3-18.4a4.6 4.6 0 0 0-6.4 0a4.1 4.1 0 0 0 0 6l22.5 21.4a4.6 4.6 0 0 0 6.4 0l22.5-21.4a4.1 4.1 0 0 0 0-6a4.6 4.6 0 0 0-3.2-1.3Z" opacity="0"><animateTransform attributeName="transform" begin="-1s" calcMode="spline" dur="3s" keySplines=".55, 0, .1, 1; .55, 0, .1, 1" repeatCount="indefinite" type="translate" values="0 -30; 0 0; 0 30"/><animate attributeName="opacity" begin="-1s" calcMode="spline" dur="3s" keySplines=".55, 0, .1, 1; .55, 0, .1, 1" repeatCount="indefinite" values="0; 1; 0"/></path></svg>

                    </div>
                    <div>
                        @if(!empty($selectedPiece->product))
                                <?php

                                $darsad_heat_need = ($sum_high_temp_hour / $selectedPiece->product['heat_need']) * 100;

                                $darsad_coolNeed = ($niazSarmayiHour / $selectedPiece->product['coolNeed']) * 100;
                                $darsad_very_cool = ($sum_zero / $selectedPiece->product['rizesh']) * 100;
                                ?>



                            <p class="text-sm  ">
                                نیاز سرمایی تامین شده:     <span class="text-sm w-full text-center  ">
                                    @if($niazSarmayiHour )

                                        {{$niazSarmayiHour}}
                                        ساعت

                                    @else
                                        --

                                    @endif

                                </span></p>


                            <p style="direction: ltr;display: inline-block"
                               class="text-sm w-full text-center font-bold  ">
                                @if($darsad_coolNeed > 100)
                                    100%
                                @else
                                    {{is_numeric($darsad_coolNeed)?round($darsad_coolNeed,1):0}}
                                    %
                                @endif

                            </p>


                        @else
                            محصول باغ ثبت نشده
                        @endif

                    </div>

                </div>

            </div>
            <hr class="my-2  ">

            <div class="px-4">
                <div class="flex justify-between items-center w-100">
                    <div>

                        <lottie-player
                                class="mx-2"
                                autoplay
                                loop
                                mode="normal"
                                speed="1"
                                src="{{url('json/hot.json')}}"
                                style="width: 80px"
                        >
                        </lottie-player>

                    </div>
                    <div>
                        <p class="text-sm  ">    نیاز گرمایی تامین شده:    <span class="text-sm w-full text-center  ">
                                @if(isset($sum_high_temp_hour) )

                                    {{$sum_high_temp_hour}}
                                    ساعت

                                @else
                                    --

                                @endif

                            </span></p>


                        <p style="direction: ltr;display: inline-block"
                           class="text-sm w-full text-center font-bold  ">
                            @if($darsad_heat_need > 100)
                                100
                            @else
                                {{is_numeric($darsad_heat_need)?round($darsad_heat_need,1):0}}
                                %
                            @endif
                        </p>





                    </div>

                </div>

            </div>
            <hr class="my-2  ">
            <div class="px-4">
                <div class="flex justify-between items-center w-100">
                    <div>

                        <svg class="w-16 h-16 inline-block" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"
                             role="img" width="1em" height="1em" preserveAspectRatio="xMidYMid meet"
                             viewBox="0 0 128 128">
                            <path fill="#FFF"
                                  d="M63.03 5.38L16.79 20.85l-6.58 3.79l-.83 24.84l5.95 43.37l30.91 16.7l19.7 7.1l14.53-5.95l34.17-15.67s3.34-.27 1.78-5.38s.42-53.34.42-53.34l.18-11.58s-.02-2.73-9.07-4.71S63.03 5.38 63.03 5.38z"
                                  opacity=".5"/>
                            <path fill="#7EC8EE"
                                  d="m9.31 25.82l54.45 24.9l52.26-23.8s.27 63.47-.55 63.75c-.41.14-51.16-19.7-51.16-19.7l-49.79 19.7l-4.93-54.73l-.28-10.12z"
                                  opacity=".7"/>
                            <path fill="#63ABDE"
                                  d="m65.95 116.65l-25.45-9.3l-25.17-14.5l-.82-2.19l47.88-21.62l53.08 21.62l-.82 4.38l-21.61 10.39z"
                                  opacity=".7"/>
                            <path fill="#B0E4FF"
                                  d="M62.94 5.02L15.33 21.16l-6.02 4.66l8.21 3.83L61.57 48.8l3.56-.55l50.89-24.35z"
                                  opacity=".7"/>
                            <path fill="#37B4E2"
                                  d="M116.84 89.59c-1.5-1.5-31.75-13.7-37.53-16.24c-5.78-2.54-8.33-4.16-9.37-6.71s-3.12-45.8-3.12-48.57s-.33-10.85-3.46-10.86c-2.57-.01-3.12 7.34-3.12 11.19c0 3.85-1.03 44.81-1.98 48.35c-1.16 4.36-12.04 7.97-21.39 12.37c-9.36 4.4-21.84 7.83-22.36 11.53c-.51 3.7 2.06 4.62 6.83 7.92c1.95 1.35 8.17 4.83 15.41 8.42c10.49 5.2 23.16 10.42 28.38 10.51c7.35.13 18.19-5.83 29.67-11.2c11.27-5.27 21.34-9.5 22.15-11.46c1.25-3.01 1.4-3.75-.11-5.25zm-22.96 12.67c-7.5 3.42-24.98 11.1-29.03 11.45c-4.05.35-18.52-6.52-24.98-9.6c-7.29-3.47-21.39-10.76-20.59-12.61c.81-1.85 9.6-4.86 21.74-9.83c12.14-4.97 23.01-9.14 23.01-9.14s7.52 2.68 20.7 8.33C97.68 86.41 112.83 93 112.83 93s-9.81 5.09-18.95 9.26z"/>
                            <path fill="#58C4FD"
                                  d="M63.56 3.92c-4.11-.57-12.68 3.86-24.4 7.86c-12.51 4.27-23.06 7.12-26.74 8.96c-3.03 1.52-4.55 4-4.69 7.31c-.13 3.3-.41 12.67 2.07 36.65c.76 7.3 3.53 25.86 3.89 27.17c1.85 6.73 4.93 1.91 4.24-3.33c-.49-3.7-2.07-12.13-3.45-26.33s-2.76-32.11-1.52-35.15s9.19-5.38 14.75-7.03c17.23-5.1 32.53-11.85 35.84-11.85s25.77 8.13 29.5 9.51c3.72 1.38 19.71 5.93 20.54 8.13s.14 58.58.28 61.61c.14 3.03-.65 6.83 1.59 7.24c2.25.4 2.82-3.38 2.82-6s-.14-27.7.14-39.14c.28-11.44 2.07-22.6-1.1-26.6s-12.96-6.06-29.22-11.72C77.96 7.7 67.55 4.47 63.56 3.92z"/>
                            <radialGradient id="svgIDa" cx="61.845" cy="58.67" r="46.169"
                                            gradientTransform="matrix(-.7728 .6347 -.8463 -1.0304 159.288 79.872)"
                                            gradientUnits="userSpaceOnUse">
                                <stop offset=".1" stop-color="#FFF" stop-opacity=".9"/>
                                <stop offset="1" stop-color="#FCFCFC" stop-opacity="0"/>
                            </radialGradient>
                            <path fill="url(#svgIDa)"
                                  d="m15.32 29.69l47.96 21.92l2.48 61.2l-5.36 1.23l-36.54-16.26l-8.53-4.93l-5.74-56.91l1.31-8.31z"/>
                            <radialGradient id="svgIDb" cx="69.465" cy="53.845" r="54.634"
                                            gradientTransform="matrix(.8254 .5645 -.6684 .9774 48.117 -37.996)"
                                            gradientUnits="userSpaceOnUse">
                                <stop offset=".152" stop-color="#32AFE0" stop-opacity=".9"/>
                                <stop offset=".963" stop-color="#32AFE0" stop-opacity="0"/>
                            </radialGradient>
                            <path fill="url(#svgIDb)"
                                  d="m64.52 51.89l.97 63.54l43.41-17.51l6.48-4.55l-.37-5.52l2.02-63.12l-6.61 1.66z"/>
                            <radialGradient id="svgIDc" cx="63.646" cy="49.481" r="47.148"
                                            gradientTransform="matrix(-.002 -1 2.0491 -.0041 -37.616 113.33)"
                                            gradientUnits="userSpaceOnUse">
                                <stop offset=".256" stop-color="#67CCF9" stop-opacity=".9"/>
                                <stop offset=".416" stop-color="#6CCDF9" stop-opacity=".674"/>
                                <stop offset=".616" stop-color="#7CD1F9" stop-opacity=".392"/>
                                <stop offset=".837" stop-color="#95D8F9" stop-opacity=".081"/>
                                <stop offset=".895" stop-color="#9DDAF9" stop-opacity="0"/>
                            </radialGradient>
                            <path fill="url(#svgIDc)"
                                  d="m15.87 31.2l25.91 11.85l21.71 8.75l51.07-25.7l1.18-1.11L62.67 6.11L13.8 21.96l-4.96 3.59l.14 3.17z"/>
                            <path fill="#37B5E1"
                                  d="M7.81 102.12c.91 2.5 3.8 5.52 9.68 6.45c4.86.77 7.96-.11 10.3-1.49c2.12-1.25 2.74-4.09 2.65-5.39c-.12-1.63-1.83-4.04-3.8-5.05c-1.98-1.02-19.46 3.76-18.83 5.48z"/>
                            <path fill="#B0E3FD"
                                  d="M12 93.94c-3.24 1.88-6.55 6.11-3.61 9.05s13.82 3.71 18-.1c4.19-3.8-.77-7.89-4.14-9.39s-6.93-1.49-10.25.44z"/>
                            <path fill="#FDFEFE"
                                  d="M10.94 97.31c-1.22.08-3.09 2.86-.14 4.91c3.66 2.55 8.76 1.01 8.42-.53s-3.9-1.44-5.34-2.26c-1.45-.82-1.55-2.22-2.94-2.12z"/>
                            <path fill="#37B5E1"
                                  d="M28.71 118.38c-1.01 2.27.05 4.89 4.66 6.03c7.22 1.78 11.83-.8 13.37-2.29c1.54-1.49 1.73-3.85.91-4.62c-.82-.76-18.94.88-18.94.88z"/>
                            <path fill="#B0E4FF"
                                  d="M37.46 113.82c-5.82.3-8.46 3.15-8.7 4.5c-.24 1.35 2.58 3.95 8.99 3.64c8.71-.42 10.11-4.19 10.11-4.19s-2.07-4.38-10.4-3.95z"/>
                            <path fill="#FFF"
                                  d="M35.78 116.32c-1.22-.79-3.03-.29-4.14.48c-.89.62-1.34 2.07-.72 2.84c1.01 1.25 3.03.87 4.24.1c1.19-.77 1.96-2.55.62-3.42zm-9.37-94.57c-1.74-2.56-8.72.22-11.4 1.69s-4.25 3.33-3.98 5.4s3.76 3.11 7.58 4.8c3.82 1.69 32.87 14.9 35.06 16.08c3.12 1.69 6.47 3.86 7.47 10.41c.65 4.31 2.44 45.69 2.51 47.11c.16 3.36-.13 8.23 1.9 8.15c1.78-.07 1.42-4.5 1.37-8.21c-.05-3.71.31-44.05.32-46.78c.02-3.41 1.12-7.25 3.41-9.27s6.64-4.58 11.8-7.21c6.18-3.14 19.97-9.92 25.2-12.26s8.23-3.05 8.23-5.62s-11.89-6.11-13.3-6.22c-1.42-.11-2.94.38-2.62 2.13c.33 1.74 1.66 4.71-1.01 7.05s-8.45 5.52-11.75 7.18c-5.69 2.85-19.41 10.09-24.1 9.76c-4.69-.33-7.63-1.15-14.67-4.09c-7.03-2.94-15.49-7.2-19.63-9.43c-2.94-1.59-4.96-3.93-4.8-6.38c.18-2.44 3.92-2.08 2.41-4.29zm17.34-5.89c.67 1.73 6.71-.05 9.6-.93c2.89-.87 7.85-2.45 10.8-2.62c2.94-.16 12.81 2.84 15.32 3.33c2.51.49 4.69.6 5.23-.27s-3-2.78-7.96-4.47S66 6.54 63.54 6.86c-2.54.34-7.99 2.83-12.32 4.36c-2.62.93-8.29 2.51-7.47 4.64z"/>
                        </svg>

                    </div>
                    <div>
                        <p class="text-sm "> یخبندان:

                            <span class="text-sm w-full text-center  ">
                                @if(isset($sum_zero) )

                                    {{$sum_zero}}
                                    ساعت

                                @else
                                    --

                                @endif

                            </span> </p>


                        <p style="direction: ltr;display: inline-block"
                           class="text-sm w-full text-center font-bold  ">
                            @if($darsad_very_cool > 100)
                                100
                            @else
                                {{is_numeric($darsad_very_cool)?round($darsad_very_cool,1):0}}
                                %
                            @endif
                        </p>





                    </div>

                </div>

            </div>
</div>
</div>
            <hr class="my-2  ">
            <div >

                <?php
                $sunrise = $sunset = $day_length = null;
                if (isset($hole->lon) && isset($hole->lat)) {
                    $date = strtotime('today');
                    $latitude = $hole->lat;
                    $longitude = $hole->lon;
                    $sun_info = date_sun_info($date, $latitude, $longitude);
                    $sunrise = date("H:i", $sun_info['sunrise']);
                    $sunset = date("H:i", $sun_info['sunset']);
                    $day_length = $sun_info['sunset'] - $sun_info['sunrise'];
                }
                ?>




                <canvas wire:ignore style="width:1884px; height:400px;" id="sunChart"></canvas>

                <div class="flex justify-between w-full text-xs mb-2">
                    <div class="text-gray-500 m-2">
                        غروب خورشید: {{$sunset}}
                    </div>
                    <div class="text-yellow-600 m-2">
                        طلوع خورشید: {{$sunrise}}
                    </div>

                </div>

                <div class="  flex justify-center item-center text-green-800 font-bold text-xs mt-2">
                    ساعات رشد گیاه: {{ gmdate("H:i", $day_length) }}
                </div>
            </div>




            {{--                <div class="px-4">--}}
            {{--                    <div class="flex justify-center items-center py-4 w-100">--}}
            {{--                        <div>--}}

            {{--                            <p class="text-sm font-bold my-1 text-center text-green-600">--}}
            {{--                                @if(true || isBetween15FarvardinAnd8Aban())--}}
            {{--                                    @php--}}
            {{--                                        $hole = \App\Models\Hole::query()->find(\Kavoshgaran\Session\SessionManager::getHoleId());--}}
            {{--                                                $date = (intval(date('H'))<6) ? now()->subDay()->toDateString() : date('Y-m-d');--}}
            {{--                                                $sunsetTimeStamp = \Kavoshgaran\Sun\Sun::getSunsetTimeStamp($date, $hole->lat, $hole->lon);--}}
            {{--                                    @endphp--}}
            {{--                                    @if(\Kavoshgaran\Services\HoleTempService::inexactDateTime($hole->id, $sunsetTimeStamp + 3600 + 3600, 45*60))--}}

            {{--                                        @php--}}
            {{--                                            $percentSarmazadegi = \Kavoshgaran\Frostbite\EmpiricalFrostbiteCalculator::calculate($hole,$date);--}}
            {{--                                                                try {--}}
            {{--                                                                    if($percentSarmazadegi->hasError()){--}}
            {{--                                                    $percentSarmazadegi = $percentSarmazadegi->getErrorMessage();--}}
            {{--                                                }--}}
            {{--                                                else {--}}
            {{--                                                    $percentSarmazadegi = round($percentSarmazadegi->getValue()->getPossibility(),2);--}}
            {{--                                                                        if ($percentSarmazadegi<=50)--}}
            {{--                                                                            $percentSarmazadegi = "احتمال سرمازدگی کم ($percentSarmazadegi%) می باشد.";--}}
            {{--                                                                        else--}}
            {{--                                                                            $percentSarmazadegi = "احتمال سرمازدگی زیاد ($percentSarmazadegi%) می باشد.";--}}
            {{--                                                                     }--}}
            {{--                                                                }--}}
            {{--                                                                catch (Exception $e){--}}
            {{--                                                                    $percentSarmazadegi = " خطا در محاسبه سرمازدگی";--}}
            {{--                                                                }--}}
            {{--                                        @endphp--}}
            {{--                                        {{ $percentSarmazadegi }}--}}
            {{--                                    @else--}}
            {{--                                        در حال دریافت اطلاعات سرمازدگی از دستگاه--}}
            {{--                                    @endif--}}
            {{--                                @else--}}
            {{--                                    در این فصل احتمال سرمازدگی نداریم.--}}
            {{--                                @endif--}}
            {{--                            </p>--}}

            {{--                        </div>--}}

            {{--                    </div>--}}

            {{--                </div>--}}
            <hr class="my-2  ">


            <x-tailwind-modal.javascript-modal id="view-modal-sarma" class="w-auto sm:w-3/5 lg:w-1/3 m-4">
                <div class="grid gap-4">
                    <h3 class="text-center font-bold">
                        احتمال سرمازدگی امشب
                    </h3>
                    @if(true || isBetween15FarvardinAnd8Aban())
                        @php
                            $hole = \App\Models\Hole::query()->find(\Kavoshgaran\Session\SessionManager::getHoleId());
                                    $date = (intval(date('H'))<6) ? now()->subDay()->toDateString() : date('Y-m-d');
                                    $timeSunset=date('H:00:00', \Kavoshgaran\Sun\Sun::getSunsetTimeStamp($date, $hole->lat, $hole->lon) + 3600 + 3600);
                        @endphp
                        @if(true || \App\Models\HoleTemp::query()->where('hid',\Kavoshgaran\Session\SessionManager::getHoleId())->where('Date',$date)->whereTime('Time','>=',$timeSunset)->first())
                            @php
                                $percentSarmazadegi = \Kavoshgaran\Frostbite\EmpiricalFrostbiteCalculator::calculate($hole,$date);
        ;
                                        try {
                                            if($percentSarmazadegi->hasError()){
                                            $percentSarmazadegi = $percentSarmazadegi->getErrorMessage();
                                        }
                                        else {
                                            $percentSarmazadegi = round($percentSarmazadegi->getValue()->getPossibility(),2);
                                                if ($percentSarmazadegi<=50)
                                                    $percentSarmazadegi = "احتمال سرمازدگی کم ($percentSarmazadegi%) می باشد.";
                                                else
                                                    $percentSarmazadegi = "احتمال سرمازدگی زیاد ($percentSarmazadegi%) می باشد.";
                                             }
                                            }
                                         catch (Exception $e){
                                            $percentSarmazadegi = "متاسفانه خطایی در محاسبه میزان سرمازدگی بوجود امد :(";
                                         }
                            @endphp
                            {{ $percentSarmazadegi }}
                        @else
                            متاسفانه هنوز اطلاعات هواشناسی ساعت {{$timeSunset}}  از دستگاه دریافت نشده است. <br>
                            لطفا تا
                            دریافت اطلاعات از دستگاه منتظر بمانید. سپس صفحه را بارگذاری مجدد کنید.
                        @endif
                    @else
                        در این فصل احتمال سرمازدگی نداریم.
                    @endif

                    <div class="flex justify-center my-2">
                        <button class="inline text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                                @click="hideModal('view-modal-sarma')">بستن
                        </button>
                    </div>
                </div>
            </x-tailwind-modal.javascript-modal>
{{--            <x-tailwind-modal.javascript-modal id="view-modal-garma" class="w-auto sm:w-3/5 lg:w-1/3 m-4">--}}
{{--                <div class="grid gap-4">--}}
{{--                    <h3 class="text-center font-bold">--}}
{{--                        احتمال گرمازدگی امشب--}}
{{--                    </h3>--}}

{{--                    @if(isBetween15FarvardinAnd8Aban())--}}
{{--                        در دست تدوین--}}
{{--                    @else--}}
{{--                        در این فصل احتمال گرمازدگی نداریم.--}}
{{--                    @endif--}}
{{--                    <div class="flex justify-center my-2">--}}
{{--                        <button class="inline text-blue-500 hover:bg-blue-200 text-center rounded p-2"--}}
{{--                                @click="hideModal('view-modal-garma')">بستن--}}
{{--                        </button>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </x-tailwind-modal.javascript-modal>--}}
            <x-tailwind-modal.javascript-modal id="view-modal-garma" class="w-auto sm:w-3/5 lg:w-1/3 m-4">
                <div
                        class="grid gap-4 p-6 rounded-2xl shadow-xl ring-1 ring-green-200"
                        style="background-color:#e8f5e9; background-image:linear-gradient(135deg,#f0fdf4 0%, #dcfce7 45%, #bbf7d0 100%);"
                >
                    <h3 class="text-center font-extrabold text-xl text-green-900">
                        احتمال گرمازدگی امشب
                    </h3>

                    @if(isBetween15FarvardinAnd8Aban())
                        <p class="text-center text-green-800 leading-relaxed">
                            گرمازدگی زمانی اتفاق می‌افتد که به مدت <span class="font-bold">۴ ساعت</span>
                            در دمای <span class="font-bold">۳۸ درجه یا بالاتر</span> باشیم و محاسبه آن بعد از ساعت <span class="font-bold">۱۷</span> انجام شود.
                        </p>
                    @else
                        <p class="text-center text-gray-700 leading-relaxed">
                            در این فصل احتمال گرمازدگی نداریم.
                        </p>
                    @endif

                    <div class="flex justify-center my-2">
                        <button
                                class="inline px-5 py-2 bg-green-300 text-green-900 rounded-full font-semibold shadow hover:bg-green-400 hover:shadow-lg transition-all duration-200"
                                @click="hideModal('view-modal-garma')"
                        >
                            بستن
                        </button>
                    </div>
                </div>
           </x-tailwind-modal.javascript-modal>


{{--            <x-tailwind-modal.javascript-modal id="view-modal-atmosphere" class="w-auto sm:w-3/5 lg:w-2/5 m-4">--}}
{{--                <div class="relative grid gap-4">--}}
{{--                    <!-- دکمه ضربدر بالای مودال -->--}}
{{--                    <button @click="hideModal('view-modal-atmosphere')"--}}
{{--                            class="absolute px-2 py-1 top-2 right-2 text-gray-500 rounded-lg hover:bg-red-300 text-xl font-bold">--}}
{{--                        &times;--}}
{{--                    </button>--}}

{{--                    <h3 class="text-center text-xl font-bold">--}}
{{--                        گزارش نوسانات جوی--}}
{{--                    </h3>--}}

{{--                    @push('scripts')--}}
{{--                        <script>--}}
{{--                            const ctx = document.getElementById('navasan').getContext('2d');--}}

{{--                            new Chart(ctx, {--}}
{{--                                type: 'line',--}}
{{--                                data: {--}}
{{--                                    labels: Array.from({ length: 24 }, (_, i) => i),--}}
{{--                                    datasets: [--}}
{{--                                        {--}}
{{--                                            label: ' کمترین دمای امروز',--}}
{{--                                            data: [--}}
{{--                                                { x: 3, y: {!! $min ?? 'null' !!} },   // نقطه اول--}}
{{--                                            ],--}}
{{--                                            backgroundColor: 'rgba(255,0,0,0.9)', // رنگ نقاط--}}
{{--                                            borderColor: 'rgba(161,0,38,0.9)', // رنگ خط برای legend--}}
{{--                                            pointRadius: 6,  // اندازه نقاط--}}
{{--                                            showLine: false, // خط بین نقاط رسم نشود--}}
{{--                                            fill: false--}}
{{--                                        },--}}
{{--                                        {--}}
{{--                                            label: 'بیشترین دمای امروز',--}}
{{--                                            data: [--}}
{{--                                                { x: 20, y: {!! $max ?? 'null' !!} }   // نقطه آخر--}}
{{--                                            ],--}}
{{--                                            backgroundColor: 'rgba(0,234,255,0.9)', // رنگ نقاط--}}
{{--                                            borderColor: 'rgba(0,118,161,0.9)', // رنگ خط برای legend--}}
{{--                                            pointRadius: 6,  // اندازه نقاط--}}
{{--                                            showLine: false, // خط بین نقاط رسم نشود--}}
{{--                                            fill: false--}}
{{--                                        },--}}
{{--                                        {--}}
{{--                                            label: 'آستانه حداقل دما',--}}
{{--                                            data: Array(24).fill({{$minlevel}}),--}}
{{--                                            borderColor: 'rgba(154,0,0,0.9)',--}}
{{--                                            backgroundColor: 'rgba(255,0,0,0.2)',--}}
{{--                                            borderWidth: 2,--}}
{{--                                            fill: false,--}}
{{--                                            tension: 0,--}}
{{--                                            pointRadius: 0--}}
{{--                                        },--}}
{{--                                        {--}}
{{--                                            label: 'آستانه حداکثری دما',--}}
{{--                                            data: Array(24).fill({{$maxlevel}}),--}}
{{--                                            borderColor: 'rgba(2,91,164,0.9)',--}}
{{--                                            backgroundColor: 'rgba(0,140,255,0.2)',--}}
{{--                                            borderWidth: 2,--}}
{{--                                            fill: false,--}}
{{--                                            tension: 0,--}}
{{--                                            pointRadius: 0--}}
{{--                                        }--}}
{{--                                    ]--}}
{{--                                },--}}
{{--                                options: {--}}
{{--                                    scales: {--}}
{{--                                        xAxes: [{--}}
{{--                                            scaleLabel: {--}}
{{--                                                display: true,--}}
{{--                                                labelString: '',--}}
{{--                                                fontFamily: 'Vazir',--}}
{{--                                                fontSize: 8,--}}
{{--                                                fontStyle: 'bold'--}}
{{--                                            },--}}
{{--                                            gridLines: {--}}
{{--                                                display: false--}}
{{--                                            },--}}
{{--                                            ticks: {--}}
{{--                                                fontFamily: 'Vazir',--}}
{{--                                                fontSize: 0--}}
{{--                                            }--}}
{{--                                        }],--}}
{{--                                        yAxes: [{--}}
{{--                                            display: true,--}}
{{--                                            ticks: {--}}
{{--                                                beginAtZero: true,--}}
{{--                                                max: {{ max($max, $maxlevel) }}+10,--}}
{{--                                                min: {{ min($min, $minlevel) }}-10,--}}
{{--                                            }--}}
{{--                                        }]--}}
{{--                                    },--}}
{{--                                }--}}
{{--                            });--}}
{{--                        </script>--}}
{{--                    @endpush--}}

{{--                    @if($hole->NavasanJave($piece))--}}
{{--                        <p class="rounded shadow-lg font-bold text-center px-2 py-1 border text-red-700 border-red-700 bg-red-200">امروز نوسان جوی رخ داده است.</p>--}}
{{--                    @else--}}
{{--                        <p class="rounded shadow-lg font-bold text-center px-2 py-1 border text-green-700 border-green-700 bg-green-200">تااین لحظه نوسان جوی نداریم.</p>--}}
{{--                    @endif--}}

{{--                    <div class="relative w-full h-[280px] sm:h-[350px]">--}}
{{--                        <canvas id="navasan"></canvas>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </x-tailwind-modal.javascript-modal>--}}
            <x-tailwind-modal.javascript-modal
                    id="view-modal-atmosphere"
                    class="w-auto sm:w-3/5 lg:w-2/5 m-4"
            >

                <div class="relative grid gap-4">

                    <!-- دکمه بستن -->
                    <button
                            @click="hideModal('view-modal-atmosphere')"
                            class="absolute px-2 py-1 top-2 right-2 text-gray-500 rounded-lg hover:bg-red-300 text-xl font-bold"
                    >
                        &times;
                    </button>


                    <!-- عنوان -->
                    <h3 class="text-center text-xl font-bold">
                        گزارش نوسانات جوی
                    </h3>


                    <!-- وضعیت -->
                    @if($hole->NavasanJave($piece))

                        <p class="rounded shadow-lg font-bold text-center px-2 py-1 border text-red-700 border-red-700 bg-red-200">
                            امروز نوسان جوی رخ داده است.
                        </p>

                    @else

                        <p class="rounded shadow-lg font-bold text-center px-2 py-1 border text-green-700 border-green-700 bg-green-200">
                            تااین لحظه نوسان جوی نداریم.
                        </p>

                    @endif


                    <!-- نمودار -->
                    <div class="w-full" style="height: 300px; position: relative;">

                        <canvas
                                id="navasan"
                                style="width: 100% !important; height: 100% !important;"
                        ></canvas>

                    </div>


                    @push('scripts')

                        <script>

                            let navasanChart = null;


                            function createNavasanChart() {

                                const canvas = document.getElementById('navasan');

                                if (!canvas) {
                                    return;
                                }


                                const ctx = canvas.getContext('2d');


                                // اگر قبلاً نمودار ساخته شده، حذف شود
                                if (navasanChart) {
                                    navasanChart.destroy();
                                }


                                navasanChart = new Chart(ctx, {

                                    type: 'line',

                                    data: {

                                        labels: Array.from(
                                            { length: 24 },
                                            (_, i) => i
                                        ),

                                        datasets: [

                                            {
                                                label: 'کمترین دمای امروز',

                                                data: [
                                                    {
                                                        x: 3,
                                                        y: {!! $min ?? 'null' !!}
                                                    }
                                                ],

                                                backgroundColor: 'rgba(255,0,0,0.9)',

                                                borderColor: 'rgba(161,0,38,0.9)',

                                                pointRadius: 6,

                                                showLine: false,

                                                fill: false
                                            },


                                            {
                                                label: 'بیشترین دمای امروز',

                                                data: [
                                                    {
                                                        x: 20,
                                                        y: {!! $max ?? 'null' !!}
                                                    }
                                                ],

                                                backgroundColor: 'rgba(0,234,255,0.9)',

                                                borderColor: 'rgba(0,118,161,0.9)',

                                                pointRadius: 6,

                                                showLine: false,

                                                fill: false
                                            },


                                            {
                                                label: 'آستانه حداقل دما',

                                                data: Array(24).fill({{ $minlevel }}),

                                                borderColor: 'rgba(154,0,0,0.9)',

                                                backgroundColor: 'rgba(255,0,0,0.2)',

                                                borderWidth: 2,

                                                fill: false,

                                                tension: 0,

                                                pointRadius: 0
                                            },


                                            {
                                                label: 'آستانه حداکثری دما',

                                                data: Array(24).fill({{ $maxlevel }}),

                                                borderColor: 'rgba(2,91,164,0.9)',

                                                backgroundColor: 'rgba(0,140,255,0.2)',

                                                borderWidth: 2,

                                                fill: false,

                                                tension: 0,

                                                pointRadius: 0
                                            }

                                        ]

                                    },


                                    options: {

                                        responsive: true,

                                        maintainAspectRatio: false,


                                        scales: {

                                            xAxes: [

                                                {

                                                    gridLines: {
                                                        display: false
                                                    },

                                                    ticks: {

                                                        fontFamily: 'Vazir',

                                                        fontSize: 9,

                                                        autoSkip: true,

                                                        maxTicksLimit: 8

                                                    }

                                                }

                                            ],


                                            yAxes: [

                                                {

                                                    display: true,

                                                    ticks: {

                                                        beginAtZero: true,

                                                        max: {{ max($max, $maxlevel) }} + 10,

                                                        min: {{ min($min, $minlevel) }} - 10,

                                                        fontFamily: 'Vazir',

                                                        fontSize: 9

                                                    }

                                                }

                                            ]

                                        },


                                        legend: {

                                            display: true,

                                            labels: {

                                                fontFamily: 'Vazir',

                                                fontSize: 10,

                                                boxWidth: 12

                                            }

                                        }

                                    }

                                });

                            }


                            /*
                             * بعد از لود کامل صفحه
                             */
                            document.addEventListener(
                                'DOMContentLoaded',
                                function () {

                                    setTimeout(function () {

                                        createNavasanChart();

                                    }, 300);

                                }
                            );


                        </script>

                    @endpush

                </div>

            </x-tailwind-modal.javascript-modal>



            <x-tailwind-modal.javascript-modal id="view-modal-sun" class="w-auto sm:w-3/5 lg:w-1/3 m-4">
                <div class="grid gap-4">
                    <h3 class="text-center font-bold">
                        گزارش آفتاب سوختگی
                    </h3>
                    دردست تدوین

                    <div class="flex justify-center my-2">
                        <button class="inline text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                                @click="hideModal('view-modal-sun')">بستن
                        </button>
                    </div>
                </div>
            </x-tailwind-modal.javascript-modal>

            <div class="lg:absolute lg:bottom-0 w-full items-center lg:flex lg:justify-center py-3">
                <a x-on:click="showModal('view-modal-sarma')" href="#"
                   class="eleven button px-1 text-sm py-2 bg-green-c m-1">
                    سرمازدگی
                </a>
                <a x-on:click="showModal('view-modal-garma')"
                   class="eleven button px-1 text-sm py-2 bg-green-c m-1">
                    گرمازدگی
                </a>
                <a x-on:click="showModal('view-modal-sun')"
                   class="eleven button px-1 text-sm py-2 bg-green-c m-1">
                    آفتاب سوختگی
                </a>
                <a x-on:click="showModal('view-modal-atmosphere')"
                   class="eleven button px-1 text-sm py-2 bg-green-c m-1">
                    نوسانات جوی
                </a>
                <a href="{{route('nOwner.weather-piece')}}"
                   class="eleven button px-1 text-sm py-2 bg-green-c m-1">
                    هواشناسی هوشمند
                </a>

            </div>
        </div>





            @if($date_control_pump)
                    <?php
                    $status_control_pump=$control_pump->GetLastStatus();
                    $voltazh_control_pump=$control_pump->GetLastVoltazh();
                    $power_control_pump=$control_pump->GetLastPower();

                    ?>
            @push('scripts')

                <script type="text/javascript">
                    var opts = {

                        colorStop: void 0,
                        gradientType: 0,
                        generateGradient: true,
                        // customize pointer
                        pointer: {
                            length: 0.5,
                            strokeWidth: 0.035,
                            iconScale: 1.0
                        },

                        // static labels
                        staticLabels: {
                            font: "10px sans-serif",
                            labels: [0, 50, 100, 150, 200, 250, 300],
                            fractionDigits: 0
                        },

                        // static zones
                        staticZones: [
                            {strokeStyle: "#fff", min: 0, max: 50},
                            {strokeStyle: "#fff", min: 50, max: 100},
                            {strokeStyle: "#fff", min: 100, max: 150},
                            {strokeStyle: "#fff", min: 150, max: 200},
                            {strokeStyle: "#fff", min: 200, max: 250},
                            {strokeStyle: "#fff", min: 250, max: 300},
                        ],

                        // render ticks
                        renderTicks: {
                            divisions: 7,
                            divWidth: 1.1,
                            divLength: 0.7,
                            divColor: '#333333',
                            subDivisions: 2,
                            subLength: 0.5,
                            subWidth: 0.6,
                            subColor: '#666666'
                        },

                        // the span of the gauge arc
                        angle: 0.009,


                        // line thickness
                        lineWidth: 0.24,

                        // radius scale
                        radiusScale: 0.7,

                        // font size
                        fontSize: 40,

                        // if false, max value increases automatically if value > maxValue
                        limitMax: false,

                        // if true, the min value of the gauge will be fixed
                        limitMin: false,

                        // High resolution support
                        highDpiSupport: true
                    };
                    var target = document.getElementById('v3'); // your canvas element
                    var gauge = new Gauge(target).setOptions(opts); // create sexy gauge!
                    gauge.maxValue = 300; // set max gauge value
                    gauge.setMinValue(0);  // set min value
                    gauge.set({{$voltazh_control_pump?$voltazh_control_pump->v3:0}}); // set actual value
                </script>
                <script type="text/javascript">
                    var opts = {

                        colorStop: void 0,
                        gradientType: 0,
                        generateGradient: true,
                        // customize pointer
                        pointer: {
                            length: 0.5,
                            strokeWidth: 0.035,
                            iconScale: 1.0
                        },

                        // static labels
                        staticLabels: {
                            font: "10px sans-serif",
                            labels: [0, 50, 100, 150, 200, 250, 300],
                            fractionDigits: 0
                        },

                        // static zones
                        staticZones: [
                            {strokeStyle: "#fff", min: 0, max: 50},
                            {strokeStyle: "#fff", min: 50, max: 100},
                            {strokeStyle: "#fff", min: 100, max: 150},
                            {strokeStyle: "#fff", min: 150, max: 200},
                            {strokeStyle: "#fff", min: 200, max: 250},
                            {strokeStyle: "#fff", min: 250, max: 300},
                        ],

                        // render ticks
                        renderTicks: {
                            divisions: 7,
                            divWidth: 1.1,
                            divLength: 0.7,
                            divColor: '#333333',
                            subDivisions: 3,
                            subLength: 0.5,
                            subWidth: 0.6,
                            subColor: '#666666'
                        },

                        // the span of the gauge arc
                        angle: 0.1,


                        // line thickness
                        lineWidth: 0.24,

                        // radius scale
                        radiusScale: 0.7,

                        // font size
                        fontSize: 40,

                        // if false, max value increases automatically if value > maxValue
                        limitMax: false,

                        // if true, the min value of the gauge will be fixed
                        limitMin: false,

                        // High resolution support
                        highDpiSupport: true
                    };
                    var target = document.getElementById('v1'); // your canvas element
                    var gauge = new Gauge(target).setOptions(opts); // create sexy gauge!
                    gauge.maxValue = 300; // set max gauge value
                    gauge.setMinValue(0);  // set min value
                    gauge.set({{$voltazh_control_pump?$voltazh_control_pump->v1:0}}); // set actual value
                </script>
                <script type="text/javascript">
                    var opts = {

                        colorStop: void 0,
                        gradientType: 0,
                        generateGradient: true,
                        // customize pointer
                        pointer: {
                            length: 0.5,
                            strokeWidth: 0.035,
                            iconScale: 1.0
                        },

                        // static labels
                        staticLabels: {
                            font: "10px sans-serif",
                            labels: [0, 50, 100, 150, 200, 250, 300],
                            fractionDigits: 0
                        },

                        // static zones
                        staticZones: [
                            {strokeStyle: "#fff", min: 0, max: 50},
                            {strokeStyle: "#fff", min: 50, max: 100},
                            {strokeStyle: "#fff", min: 100, max: 150},
                            {strokeStyle: "#fff", min: 150, max: 200},
                            {strokeStyle: "#fff", min: 200, max: 250},
                            {strokeStyle: "#fff", min: 250, max: 300},
                        ],

                        // render ticks
                        renderTicks: {
                            divisions: 7,
                            divWidth: 1.1,
                            divLength: 0.7,
                            divColor: '#333333',
                            subDivisions: 3,
                            subLength: 0.5,
                            subWidth: 0.6,
                            subColor: '#666666'
                        },

                        // the span of the gauge arc
                        angle: 0.1,


                        // line thickness
                        lineWidth: 0.24,

                        // radius scale
                        radiusScale: 0.7,

                        // font size
                        fontSize: 40,

                        // if false, max value increases automatically if value > maxValue
                        limitMax: false,

                        // if true, the min value of the gauge will be fixed
                        limitMin: false,
                        // High resolution support
                        highDpiSupport: true
                    };
                    var target = document.getElementById('v2'); // your canvas element
                    var gauge = new Gauge(target).setOptions(opts); // create sexy gauge!
                    gauge.maxValue = 300; // set max gauge value
                    gauge.setMinValue(0);  // set min value
                    gauge.set({{$voltazh_control_pump?$voltazh_control_pump->v2:0}}); // set actual value
                </script>

            @endpush


        <div class="shadow-lg border-2 border-blue-500 bg-white rounded-lg mt-2">
            <div class="flex items-center justify-between bg-blue-c p-2 text-white bg-green-c rounded-t-lg">
                <h3 class="text-xl font-bold flex-1 text-center">
                 عملکرد پمپ

                </h3>
                <img src="{{ url('img/logo_kav.png') }}" width="40" height="40" class="mr-4">


            </div>
{{--            <div class="flex justify-between items-center">--}}
{{--                <div class="text-xs text-right pb-2 m-5 font-bold update-text">--}}
{{--                    <span>بروزرسانی:</span>--}}
{{--                    <p style="direction: ltr; display: inline-block">--}}
{{--                        {{$date_control_pump ? verta($date_control_pump->updated_at)->format('Y/m/d H:i') : '--'}}--}}
{{--                    </p>--}}
{{--                </div>--}}
{{--                <div>--}}
{{--                    <div class="flex items-center justify-center text-center text-white text-lg ">--}}
{{--                        @if(isset($date_control_pump->updated_at)&&verta($date_control_pump->updated_at)->diffMinutes()<=5)--}}
{{--                            <p class="text-xs text-blue-500  pb-1 text-center" style="display:block;">--}}
{{--                                اطلاعات--}}
{{--                                کنترل پمپ--}}
{{--                                به تازگی بروزرسانی شده است.برای بروزرسانی مجدد--}}
{{--                                {{5-verta($date_control_pump->updated_at)->diffMinutes()}}--}}
{{--                                دقیقه و چندثانیه صبر کنید.--}}
{{--                            </p>--}}
{{--                        @else--}}
{{--                            <button wire:loading.attr="disabled"--}}
{{--                                    wire:click="refresh_control_pump({{$date_control_pump->pump_id}})"--}}

{{--                                    class="eleven button px-4 text-sm py-2 bg-blue-500 rounded-20px m-1"--}}
{{--                                    style="background: linear-gradient(90deg, #1E40AF, #3B82F6);border-radius: 10px;">--}}
{{--                                <svg class="h-4 h-4 inline  " aria-hidden="true" wire:loading.remove--}}

{{--                                     focusable="false" data-prefix="far" data-icon="sync-alt"--}}
{{--                                     role="img"--}}
{{--                                     xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">--}}
{{--                                    <path fill="currentColor"--}}
{{--                                          d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56-2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>--}}
{{--                                </svg>--}}
{{--                                <svg class="h-4 h-4  inline animate animate-spin" wire:loading--}}

{{--                                     aria-hidden="true" focusable="false" data-prefix="far"--}}
{{--                                     data-icon="sync-alt" role="img"--}}
{{--                                     xmlns="http://www.w3.org/2000/svg"--}}
{{--                                     viewBox="0 0 512 512">--}}
{{--                                    <path fill="currentColor"--}}
{{--                                          d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56-2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>--}}
{{--                                </svg>--}}
{{--                                <span class="inline">--}}
{{--                                                        بروزرسانی--}}
{{--                                                    </span>--}}
{{--                                <span class="inline" id="timer3"></span>--}}
{{--                            </button>--}}
{{--                        @endif--}}
{{--                    </div>--}}

{{--                </div>--}}

{{--            </div>--}}
            <div class="flex justify-between items-center m-2">

                @if($date_control_pump)

                    <!-- تاریخ بروزرسانی (سمت راست) -->
                    <div class="text-right">
                        <span class="text-gray-600">بروزرسانی:</span>
                        <p class="font-bold text-purple-700 inline-block ml-2" style="direction: ltr;">
                            {{ verta($date_control_pump->updated_at)->format(' Y/m/d H:i') }}
                        </p>
                    </div>

                    <!-- دکمه بروزرسانی (سمت چپ) -->
                    <div class="flex items-center">
                        @if(isset($date_control_pump->updated_at) && verta($date_control_pump->updated_at)->diffMinutes() <= 5)

                            <p class="text-xs text-blue-500">
                                اطلاعات کنترل پمپ به‌تازگی بروزرسانی شده است.
                                لطفاً {{ 5 - verta($date_control_pump->updated_at)->diffMinutes() }} دقیقه صبر کنید.
                            </p>

                        @else

                            <button
                                    wire:loading.attr="disabled"
                                    wire:click="refresh_control_pump({{ $date_control_pump->pump_id }})"
                                    class="bg-blue-600 hover:bg-blue-700 text-white text-sm py-2 px-4 rounded-full flex items-center"
                                    style="background: linear-gradient(90deg, #1E40AF, #3B82F6);">

                                <!-- آیکون بروزرسانی -->
                                <svg class="h-5 w-5"
                                     wire:loading.remove
                                     xmlns="http://www.w3.org/2000/svg"
                                     fill="currentColor"
                                     viewBox="0 0 512 512">
                                    <path d="M370.5 133.5C349.5 112.5 322.4 100 293 100c-57.9 0-105 47.1-105 105h48l-80 80-80-80h48c0-84.7 69.3-153 154-153 41 0 78.6 15.9 107 41.9l-24.5 24.6zM142 378.5C162.5 399 189.6 411 219 411c57.9 0 105-47.1 105-105h-48l80-80 80 80h-48c0 84.7-69.3 153-154 153-41 0-78.6-15.9-107-41.9l24.5-24.6z"/>
                                </svg>

                                <!-- آیکون هنگام لودینگ -->
                                <svg class="h-5 w-5 animate-spin mr-2"
                                     wire:loading
                                     xmlns="http://www.w3.org/2000/svg"
                                     fill="currentColor"
                                     viewBox="0 0 512 512">
                                    <path d="M370.5 133.5C349.5 112.5 322.4 100 293 100c-57.9 0-105 47.1-105 105h48l-80 80-80-80h48c0-84.7 69.3-153 154-153 41 0 78.6 15.9 107 41.9l-24.5 24.6zM142 378.5C162.5 399 189.6 411 219 411c57.9 0 105-47.1 105-105h-48l80-80 80 80h-48c0 84.7-69.3 153-154 153-41 0-78.6-15.9-107-41.9l24.5-24.6z"/>
                                </svg>

                                <span>بروزرسانی</span>
                            </button>

                        @endif
                    </div>

                @endif

            </div>
            <div class="row-span-2">
                <div class="grid grid-cols-3 h-full grid mt-3  gap-1">
                    <div >
                        <div class="w-100 flex justify-center">
                            <div class=" ">
                                    <canvas wire:ignore style="background: none;box-shadow: none"
                                        data-type="radial-gauge"
                                        data-title="V1"
                                        data-units=""
                                        data-width="130"
                                        data-height="90"
                                        data-min-value="0"
                                        data-max-value="300"
                                        data-major-ticks="0,50,100,150,200,250,300"
                                        data-minor-ticks="2"
                                        data-value="{{$voltazh_control_pump?$voltazh_control_pump->v1:0}}"
                                        data-ticks-angle="276"
                                        data-start-angle="38"
                                        data-color-plate="#fff"
                                        data-color-major-ticks="#2885c7"
                                        data-color-minor-ticks="#666"
                                        data-color-numbers="#000"
                                        data-color-needle="#6dc5eb"
                                        data-color-needle-end="#449abf"
                                        data-needle-type="arrow"
                                        data-needle-width="4"
                                        data-needle-circle-size="18"
                                        data-needle-circle-outer="true"
                                        data-needle-circle-inner="true"
                                        data-value-box="true"
                                        data-color-value-box-background="#fff"
                                        data-color-value-text="#000"
                                        data-font-title-size="30"
                                        data-font-numbers-size="25"
                                        data-font-value-size="26"
                                        data-borders="false"
                                        data-animation-duration="1000"
                                        data-animation-rule="linear"
                                        data-color-value-box-shadow="false"
                                        data-color-value-text-shadow="false"
                                        data-value-int="1"
                                        data-value-dec="0"
                                        data-font-numbers-weight="bold"
                                        data-highlights="[]"
                                ></canvas>

                                {{--                                <canvas width="200" height="100" id="v1" style="background: none; width: 200px; height: 100px;"></canvas>--}}
                            </div>
                        </div>
                        <p class="text-center text-sm text-gray-500 ">v1
                            :
                            {{$voltazh_control_pump?$voltazh_control_pump->v1:0}}
                        </p>
                    </div>

                    <div >
                        <div class="w-full flex justify-center">
                            <div class="">
                                <canvas wire:ignore style="background: none;box-shadow: none"
                                        data-type="radial-gauge"
                                        data-title="V2"
                                        data-units=""
                                        data-width="130"
                                        data-height="90"
                                        data-min-value="0"
                                        data-max-value="300"
                                        data-major-ticks="0,50,100,150,200,250,300"
                                        data-minor-ticks="2"
                                        data-value="{{$voltazh_control_pump?$voltazh_control_pump->v2:0}}"
                                        data-ticks-angle="276"
                                        data-start-angle="38"
                                        data-color-plate="#fff"
                                        data-color-major-ticks="#2885c7"
                                        data-color-minor-ticks="#666"
                                        data-color-numbers="#000"
                                        data-color-needle="#6dc5eb"
                                        data-color-needle-end="#449abf"
                                        data-needle-type="arrow"
                                        data-needle-width="4"
                                        data-needle-circle-size="18"
                                        data-needle-circle-outer="true"
                                        data-needle-circle-inner="true"
                                        data-value-box="true"
                                        data-color-value-box-background="#fff"
                                        data-color-value-text="#000"
                                        data-font-title-size="30"
                                        data-font-numbers-size="25"
                                        data-font-value-size="26"
                                        data-borders="false"
                                        data-animation-duration="1000"
                                        data-animation-rule="linear"
                                        data-color-value-box-shadow="false"
                                        data-color-value-text-shadow="false"
                                        data-value-int="1"
                                        data-value-dec="0"
                                        data-font-numbers-weight="bold"
                                        data-highlights="[]"
                                ></canvas>
                            </div>
                        </div>
                        <p class="text-center text-sm text-gray-500 ">v2
                            :
                            {{$voltazh_control_pump?$voltazh_control_pump->v2:0}}
                        </p>
                    </div>

                    <div >
                        <div class="w-100 flex justify-center">
                            <div class="">
                                <canvas wire:ignore style="background: none;box-shadow: none"
                                        data-type="radial-gauge"
                                        data-title="V3"
                                        data-units=""
                                        data-width="130"
                                        data-height="90"
                                        data-min-value="0"
                                        data-max-value="300"
                                        data-major-ticks="0,50,100,150,200,250,300"
                                        data-minor-ticks="2"
                                        data-value="{{$voltazh_control_pump?$voltazh_control_pump->v3:0}}"
                                        data-ticks-angle="276"
                                        data-start-angle="38"
                                        data-color-plate="#fff"
                                        data-color-major-ticks="#2885c7"
                                        data-color-minor-ticks="#666"
                                        data-color-numbers="#000"
                                        data-color-needle="#6dc5eb"
                                        data-color-needle-end="#449abf"
                                        data-needle-type="arrow"
                                        data-needle-width="4"
                                        data-needle-circle-size="18"
                                        data-needle-circle-outer="true"
                                        data-needle-circle-inner="true"
                                        data-value-box="true"
                                        data-color-value-box-background="#fff"
                                        data-color-value-box-border="#fff"
                                        data-color-value-text="#000"
                                        data-font-title-size="30"
                                        data-font-numbers-size="25"
                                        data-font-value-size="26"
                                        data-borders="false"
                                        data-animation-duration="1000"
                                        data-animation-rule="linear"
                                        data-color-value-box-shadow="false"
                                        data-color-value-text-shadow="false"
                                        data-value-int="1"
                                        data-value-dec="0"
                                        data-font-numbers-weight="bold"
                                        data-highlights="[]"
                                ></canvas>
                            </div>
                        </div>
                        <p class="text-center text-sm text-gray-500">v3
                            :
                            {{$voltazh_control_pump?$voltazh_control_pump->v3:0}}
                        </p>
                    </div>

                </div>
            </div>
{{--            <div class="w-full mt-12">--}}
{{--                <p class="text-center py-2">--}}
{{--                    وضعیت موتور پمپ :--}}
{{--                    @if($status_control_pump)--}}
{{--                        @if($status_control_pump->status)--}}
{{--                            <span class="font-bold text-green-600">--}}
{{--                                روشن--}}
{{--                                </span>--}}
{{--                        @else--}}
{{--                            <span class="font-bold text-red-600">--}}
{{--                                    خاموش--}}
{{--                                </span>--}}
{{--                        @endif--}}
{{--                    @else--}}
{{--                        <span class="font-bold text-gray-600">--}}
{{--                                    ----}}
{{--                                </span>--}}

{{--                    @endif--}}
{{--                </p>--}}
{{--                <div class="py-1 font-bold m-1 rounded text-gray-500">--}}
{{--                <div class="w-full text-lg font-bold flex items-center justify-center gap-4">--}}
{{--    <span class="text-green-800">--}}
{{--        دفعات خاموشی پمپ چاه:--}}
{{--    </span>--}}
{{--                    <span class="px-3 py-1 font-bold">--}}
{{--                         {{$count_pump_off_day}}--}}

{{--        بار در امروز--}}
{{--    </span>--}}
{{--                </div>--}}
{{--                </div>--}}
{{--                <p class="text-center py-2">--}}
{{--                    وضعیت برق چاه :--}}
{{--                    @if($power_control_pump)--}}
{{--                        @if($power_control_pump->power)--}}
{{--                            <span class="font-bold text-green-800">--}}
{{--                                روشن--}}
{{--                                </span>--}}
{{--                        @else--}}
{{--                            <span class="font-bold text-red-600">--}}
{{--                                    خاموش--}}
{{--                                </span>--}}
{{--                        @endif--}}
{{--                    @else--}}
{{--                        <span class="font-bold text-gray-600">--}}
{{--                                    ----}}
{{--                                </span>--}}

{{--                    @endif--}}


{{--                </p>--}}
{{--            </div>--}}

{{--            <div class="py-1 font-bold m-1 rounded text-gray-500">--}}
{{--                <div class="w-full text-lg font-bold flex items-center justify-center gap-4">--}}
{{--                                    <span class="text-green-800">--}}
{{--                                            دفعات  قطع برق:--}}
{{--                                    </span>--}}
{{--                    <span class="px-3 py-1 font-bold">--}}
{{--  {{$count_ac_off}}--}}
{{--                                        بار در امروز--}}
{{--                                    </span>--}}
{{--                </div>--}}

{{--            </div>--}}
            <div class="w-full mt-12 px-4 md:px-8">
                <div class="grid grid-cols-2 gap-6">
                    <!-- باکس وضعیت موتور پمپ -->
                    <div class="bg-white border border-blue-200 rounded-xl shadow-md overflow-hidden">
                        <div class="bg-blue-500 text-white py-2 px-4 text-center font-bold text-sm">
                            وضعیت موتور پمپ
                        </div>
                        <div class="p-5 text-center">
                            @if($status_control_pump)
                                @if($status_control_pump->status)
                                    <span class="font-bold text-green-600">
                                روشن
                                </span>
                                @else
                                    <span class="font-bold text-red-600">
                                    خاموش
                                </span>
                                @endif
                            @else
                                <span class="font-bold text-gray-600">
                                    --
                                </span>

                            @endif

                        </div>
                    </div>

                    <!-- باکس دفعات خاموشی پمپ -->
{{--                    <div class="bg-white border border-blue-200 rounded-xl shadow-md overflow-hidden">--}}
{{--                        <div class="bg-blue-500 text-white py-2 px-4 text-center font-bold text-sm">--}}
{{--                            دفعات خاموشی پمپ چاه--}}
{{--                        </div>--}}
{{--                        <div class="p-5 text-center">--}}
{{--                <span class="text-gray-700 font-bold text-xl">----}}

{{--                </span>--}}
{{--                        </div>--}}
{{--                    </div>--}}

                    <!-- باکس وضعیت برق چاه -->
                    <div class="bg-white border border-blue-200 rounded-xl shadow-md overflow-hidden">
                        <div class="bg-blue-500 text-white py-2 px-4 text-center font-bold text-sm">
                            وضعیت برق چاه
                        </div>
                        <div class="p-5 text-center">

                            @if($power_control_pump)
                                @if($power_control_pump->power)
                                    <span class="font-bold text-green-800">
                                روشن
                                </span>
                                @else
                                    <span class="font-bold text-red-600">
                                    خاموش
                                </span>
                                @endif
                            @else
                                <span class="font-bold text-gray-600">
                                    --
                                </span>

                            @endif

                        </div>
                    </div>

                    <!-- باکس دفعات قطع برق -->
{{--                    <div class="bg-white border border-blue-200 rounded-xl shadow-md overflow-hidden">--}}
{{--                        <div class="bg-blue-500 text-white py-2 px-4 text-center font-bold text-sm">--}}
{{--                            دفعات قطع برق--}}
{{--                        </div>--}}
{{--                        <div class="p-5 text-center">--}}
{{--                <span class="text-gray-700 font-bold text-xl">----}}
{{--                    --}}
{{--                </span>--}}
{{--                        </div>--}}
{{--                    </div>--}}
                </div>
            </div>


            <div class=" h-full mt-12 ">
                <div class="lg:absolute lg:bottom-0 w-full items-center flex justify-center py-3">
                    <a href="{{route('nOwner.nafaghe')}}"
                       class="eleven button px-4 text-sm py-2 bg-blue-c m-1"> نفقه
                    </a>
                    <a href="{{route('nOwner.pump-events')}}"
                       class="eleven button px-4 text-sm py-2 bg-blue-c m-1">
                        عملکرد پمپ
                    </a>
                    <a href="{{route('nOwner.electrical-events')}}"
                       class="eleven button px-4 text-sm py-2 bg-blue-c m-1">
                        عملکرد برق
                    </a>

{{--                    <div class="inline-block">--}}


{{--                        <div class="flex items-center justify-center text-center text-white text-lg ">--}}
{{--                            @if(isset($date_control_pump->updated_at)&&verta($date_control_pump->updated_at)->diffMinutes()<=5)--}}
{{--                                <p class="text-xs text-blue-500  pb-1 text-center" style="display:block;">--}}
{{--                                    اطلاعات--}}
{{--                                    کنترل پمپ--}}
{{--                                    به تازگی بروزرسانی شده است.برای بروزرسانی مجدد--}}
{{--                                    {{5-verta($date_control_pump->updated_at)->diffMinutes()}}--}}
{{--                                    دقیقه و چندثانیه صبر کنید.--}}
{{--                                </p>--}}
{{--                            @else--}}
{{--                                <button wire:loading.attr="disabled"--}}
{{--                                        wire:click="refresh_control_pump({{$date_control_pump->pump_id}})"--}}
{{--                                        class="eleven button px-4 text-sm py-2 bg-blue-c m-1"--}}
{{--                                        style="background: #0abeaf;">--}}
{{--                                    <svg class="h-4 h-4 inline  " aria-hidden="true" wire:loading.remove--}}
{{--                                         focusable="false" data-prefix="far" data-icon="sync-alt"--}}
{{--                                         role="img"--}}
{{--                                         xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">--}}
{{--                                        <path fill="currentColor"--}}
{{--                                              d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56-2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>--}}
{{--                                    </svg>--}}
{{--                                    <svg class="h-4 h-4  inline animate animate-spin" wire:loading--}}
{{--                                         aria-hidden="true" focusable="false" data-prefix="far"--}}
{{--                                         data-icon="sync-alt" role="img"--}}
{{--                                         xmlns="http://www.w3.org/2000/svg"--}}
{{--                                         viewBox="0 0 512 512">--}}
{{--                                        <path fill="currentColor"--}}
{{--                                              d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56-2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>--}}
{{--                                    </svg>--}}
{{--                                    <span class="inline">--}}
{{--                                                        بروزرسانی کنترل پمپ--}}
{{--                                                    </span>--}}
{{--                                    <span class="inline" id="timer3"></span>--}}
{{--                                </button>--}}
{{--                            @endif--}}
{{--                        </div>--}}
{{--                    </div>--}}


                </div>

            </div>


        </div>

        @endif

    </div>

{{--    <div class="shadow-lg  border-2 border-blue-500 bg-white rounded-lg mt-2">--}}
{{--        <div class="flex items-center justify-between  p-2 text-white  bg-blue-c rounded-t-lg">--}}
{{--            <h3 class="text-2xl font-bold flex-1 text-center">--}}
{{--                مدیریت آبیاری باغ--}}
{{--                <a href="{{ route('nOwner.select-piece', ['hole_id' => $hole->id]) }}" class="text-white hover:underline border-b-2 border-green-800">--}}
{{--                    {{$piece->Name}}--}}
{{--                </a>--}}

{{--            </h3>--}}
{{--            <img src="{{ url('img/logo_kav.png') }}" width="40" height="40" class="mr-4">--}}
{{--        </div>--}}


{{--    <div class="lg:grid grid-cols-2 gap-1 rounded-lg  " style="min-height: 365px;">--}}


{{--        <div class="mt-3 w-100 col-span-2 lg:relative lg:inline-grid">--}}
{{--            <div class="grid grid-rows-5 grid-flow-col gap-2">--}}
{{--                <div class="row-span-2">--}}
{{--                    <div class="grid grid-cols-2 h-full grid  gap-1">--}}
{{--                        <div class="border-2 row-span-2 border-dotted border-blue-700 bg-white shadow-lg   p-4">--}}
{{--                            <div class="flex h-full items-center justify-center">--}}
{{--                                <div>--}}
{{--                                    <div class="font-bold text-center text-sm ">--}}
{{--                                        نیاز آبی--}}
{{--                                        :--}}
{{--                                        {{ $water_need }}--}}
{{--                                    </div>--}}
{{--                                    <div class="w-full  text-sm flex mt-3 flex-wrap items-center justify-center">--}}
{{--                                        <a href="{{route('nOwner.calendar-water')}}"--}}
{{--                                           class="inline-block  bg-blue-500 eleven button px-3 text-xs py-1 m-1">--}}
{{--                                            تقویم آبیاری--}}
{{--                                        </a>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}

{{--                        </div>--}}
{{--                        <div class="border-2 row-span-2 border-dotted border-blue-700 bg-white shadow-lg   p-4">--}}
{{--                            <div class="flex h-full items-center justify-center">--}}
{{--                                <div>--}}
{{--                                    <div class="font-bold text-center text-sm ">--}}
{{--                                        آب تبخیرشده:--}}
{{--                                        {{ is_numeric($tabkhir) ? round($tabkhir / 1000, 1) : $tabkhir }}--}}

{{--                                        مترمکعب--}}
{{--                                    </div>--}}
{{--                                    <div class="font-bold text-gray-700 text-center text-xs mt-2">--}}
{{--                                        حجم آب آبیاری شده:--}}
{{--                                        @if(!round($abs[0]['sumAb']/1000,1))--}}
{{--                                            آبیاری قبلی نامشخص--}}
{{--                                        @else--}}
{{--                                        {{round($abs[0]['sumAb']/1000,1)}}--}}
{{--                                        مترمکعب--}}
{{--                                        @endif--}}
{{--                                    </div>--}}
{{--                                    <div class="w-full  text-sm flex mt-3 flex-wrap items-center justify-center">--}}
{{--                                        <a href="{{route('nOwner.water-management')}}"--}}
{{--                                           class="inline-block  bg-blue-500 eleven button px-3 text-xs py-1 m-1">--}}
{{--                                            مدیریت مصرف آب--}}
{{--                                        </a>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}

{{--                        </div>--}}

{{--                    </div>--}}
{{--                </div>--}}
{{--                <div class="row-span-2">--}}
{{--                    <div class="grid grid-cols-2 h-full grid  gap-2">--}}
{{--                        <div class="border-2 row-span-2 border-dotted border-blue-700 bg-white shadow-lg p-4">--}}
{{--                            <div class="flex h-full items-center justify-center">--}}
{{--                                <div>--}}
{{--                                    <div>--}}
{{--                                        <div class="font-bold text-center text-sm ">--}}
{{--                                            نوبت آبیاری قبلی--}}

{{--                                            :--}}
{{--                                                @if($DateAbGhabli>=0)--}}
{{--                                                    <span>{{abs(intval($DateAbGhabli))}}</span>--}}
{{--                                                    روز مانده--}}
{{--                                                @elseif($owner->AbNow)--}}
{{--                                                    در حال آبیاری--}}
{{--                                                @elseif( $DateAbGhabli<0)--}}
{{--                                                    <span>{{abs(intval($DateAbGhabli))}}</span>--}}
{{--                                                    روز گذشته--}}

{{--                                                @else--}}
{{--                                                    عدم اجرای تقویم هوشمند--}}
{{--                                                @endif--}}
{{--                                            @if($abs)--}}
{{--                                                <br/>--}}
{{--                                                <p class="pt-3 text-gray-600 text-sm" style="direction: ltr;">--}}
{{--                                                    {{$abs[0]['DateAb']?verta($abs[0]['DateAb'])->format('Y/m/d H:i'):'--'}}--}}
{{--                                                </p>--}}
{{--                                            @endif--}}

{{--                                        </div>--}}

{{--                                    </div>--}}
{{--                                    <div class="w-full  text-sm flex mt-3 flex-wrap items-center justify-center">--}}
{{--                                        <a href="{{route('nOwner.water-transactions')}}"--}}
{{--                                           class="inline-block  bg-blue-500 eleven button px-3 text-xs py-1 m-1">--}}
{{--                                            بازار آب--}}
{{--                                        </a>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <div class="border-2 row-span-2 border-dotted border-blue-700 bg-white shadow-lg p-4">--}}
{{--                            <div class="flex h-full items-center justify-center">--}}
{{--                                <div>--}}
{{--                                    <div>--}}
{{--                                        <div class="font-bold text-center text-sm ">--}}
{{--                                            نوبت آبیاری بعدی--}}

{{--                                            :--}}
{{--                                            @if($owner->AbNow)--}}
{{--                                                درحال آبیاری--}}
{{--                                            @elseif( $remain>=0)--}}
{{--                                                <span>{{abs(intval($remain))}}</span>--}}
{{--                                                روز مانده--}}

{{--                                            @elseif( $remain<0)--}}
{{--                                                <span>{{abs(intval($remain))}}</span>--}}
{{--                                                روز گذشته--}}

{{--                                            @else--}}
{{--                                                عدم اجرای تقویم هوشمند--}}
{{--                                            @endif--}}
{{--                                            @if($abs)--}}
{{--                                                <br/>--}}
{{--                                                <p class="pt-3 text-gray-600 text-sm" style="direction: ltr;">--}}
{{--                                                    {{$abs[1]['DateAb']?verta($abs[1]['DateAb'])->format('Y/m/d H:i'):'--'}}--}}
{{--                                                </p>--}}
{{--                                            @endif--}}
{{--                                        </div>--}}

{{--                                    </div>--}}
{{--                                    <div class="w-full  text-sm flex mt-3 flex-wrap items-center justify-center">--}}
{{--                                        <a href="{{route('nOwner.division_ab')}}"--}}
{{--                                           class="inline-block  bg-blue-500 eleven button px-3 text-xs py-1 m-1">--}}
{{--                                            تخصیص حق آبه--}}
{{--                                        </a>--}}
{{--                                    </div>--}}

{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}

{{--                    </div>--}}


{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--    </div>--}}
        <div class="shadow-lg border-2 border-blue-500 bg-white rounded-lg mt-2">
            <div class="flex items-center justify-between p-2 text-white bg-blue-c rounded-t-lg">
                <h3 class="text-2xl font-bold flex-1 text-center">
                    مدیریت آبیاری باغ
                    <a href="{{ route('nOwner.select-piece', ['hole_id' => $hole->id]) }}"
                       class="text-white hover:underline border-b-2 border-green-800">
                        {{ $piece->Name }}
                    </a>
                </h3>
                <img src="{{ url('img/logo_kav.png') }}" width="40" height="40" class="mr-4">
            </div>

            <div class="p-4 grid grid-cols-1 lg:grid-cols-2 gap-3 " style="min-height: 365px;">

                <!-- باکس 1: نیاز آبی -->
                <div class="border-2 border-dotted border-blue-700 bg-white shadow-lg p-4">
                    <div class="flex h-full items-center justify-center">
                        <div>
                            <div class="font-bold text-center text-sm">
                                نیاز آبی:
                                {{ $water_need }}
                            </div>
                            <div class="w-full text-sm flex mt-3 flex-wrap items-center justify-center">
                                <a href="{{ route('nOwner.calendar-water') }}"
                                   class="inline-block bg-blue-500 px-3 text-xs py-1 m-1 text-white rounded">
                                    تقویم آبیاری
                                </a>

                                <a href="{{ route('nOwner.manage-gardening') }}"
                                   class="inline-block bg-blue-500 px-3 text-xs py-1 m-1 text-white rounded">
                                    نمودار آبیاری
                                </a>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- باکس 2: آب تبخیر شده -->
{{--                <div class="border-2 border-dotted border-blue-700 bg-white shadow-lg p-4">--}}
{{--                    <div class="flex h-full items-center justify-center">--}}
{{--                        <div>--}}
{{--                            <div class="font-bold text-center text-sm">--}}
{{--                                آب تبخیرشده:--}}
{{--                                {{ is_numeric($tabkhir) ? round($tabkhir / 1000, 1) : $tabkhir }}--}}
{{--                                مترمکعب--}}
{{--                            </div>--}}
{{--                            <div class="font-bold text-gray-700 text-center text-xs mt-2">--}}
{{--                                حجم آب آبیاری شده:--}}
{{--                                @if (!round($abs[0]['sumAb'] / 1000, 1))--}}
{{--                                    آبیاری قبلی نامشخص--}}
{{--                                @else--}}
{{--                                    {{ round($abs[0]['sumAb'] / 1000, 1) }} مترمکعب--}}
{{--                                @endif--}}
{{--                            </div>--}}
{{--                            <div class="w-full text-sm flex mt-3 flex-wrap items-center justify-center">--}}
{{--                                <a href="{{ route('nOwner.water-management') }}"--}}
{{--                                   class="inline-block bg-blue-500 px-3 text-xs py-1 m-1 text-white rounded">--}}
{{--                                    مدیریت مصرف آب--}}
{{--                                </a>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
                <div class="border-2 border-dotted border-blue-700 bg-white shadow-lg p-4 rounded-lg">
                    <div class="flex h-full items-center justify-center">
                        <div class="text-center">
                            {{-- نمایش آب تبخیرشده --}}
                            <div class="font-bold text-sm" >
                                آب تبخیرشده: <span>
                                    {{$tabkhir}}
                                </span> مترمکعب
                            </div>

                            {{-- حجم آب آبیاری شده --}}
                            <div class="font-bold text-gray-700 text-xs mt-2">
                                حجم آب آبیاری شده:
                                @if (!round($abs[0]['sumAb'] / 1000, 1))
                                    آبیاری قبلی نامشخص
                                @else
                                    {{ round($abs[0]['sumAb'] / 1000, 1) }} مترمکعب
                                @endif
                            </div>

                            {{-- دکمه محاسبه تبخیر --}}
                            <div class="w-full flex mt-3 flex-wrap items-center justify-center">
                                <button
                                        wire:click="calculateEvaporation()"
                                        wire:loading.attr="disabled"
                                        wire:target="calculateEvaporation()"
                                        class="bg-green-500 hover:bg-green-600 px-3 py-1 m-1 text-xs text-white rounded transition">
                                    <svg class="h-4 w-4 inline-block" aria-hidden="true" wire:loading.remove   focusable="false" data-prefix="far" data-icon="sync-alt" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                        <path fill="currentColor" d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56-2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>
                                    </svg>
                                    <svg class="h-4 w-4 inline-block animate-spin"  wire:loading aria-hidden="true" focusable="false" data-prefix="far" data-icon="sync-alt" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                        <path fill="currentColor" d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56-2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>
                                    </svg>

                                    محاسبه تبخیر


                                </button>


                                {{-- دکمه مدیریت آب --}}
                                <a href="{{ route('nOwner.water-management') }}"
                                   class="bg-blue-500 hover:bg-blue-600 px-3 py-1 m-1 text-xs text-white rounded transition">
                                    مدیریت مصرف آب
                                </a>
                            </div>
                        </div>
                    </div>
                </div>



                <!-- باکس 3: نوبت آبیاری قبلی -->
                <div class="border-2 border-dotted border-blue-700 bg-white shadow-lg p-4">
                    <div class="flex h-full items-center justify-center">
                        <div>
                            <div class="font-bold text-center text-sm">
                                نوبت آبیاری قبلی:
                                @if ($DateAbGhabli >= 0)
                                    <span>{{ abs(intval($DateAbGhabli)) }}</span> روز مانده
                                @elseif ($owner->AbNow)
                                    در حال آبیاری
                                @elseif ($DateAbGhabli < 0)
                                    <span>{{ abs(intval($DateAbGhabli)) }}</span> روز گذشته
                                @else
                                    عدم اجرای تقویم هوشمند
                                @endif

                                @if ($abs)
                                    <p class="pt-3 text-gray-600 text-sm" style="direction: ltr;">
                                        {{ $abs[0]['DateAb'] ? verta($abs[0]['DateAb'])->format('Y/m/d H:i') : '--' }}
                                    </p>
                                @endif
                            </div>
                            <div class="w-full text-sm flex mt-3 flex-wrap items-center justify-center">
                                <a href="{{ route('nOwner.water-transactions') }}"
                                   class="inline-block bg-blue-500 px-3 text-xs py-1 m-1 text-white rounded">
                                    بازار آب
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- باکس 4: نوبت آبیاری بعدی -->
                <div class="border-2 border-dotted border-blue-700 bg-white shadow-lg p-4">
                    <div class="flex h-full items-center justify-center">
                        <div>
                            <div class="font-bold text-center text-sm">
                                نوبت آبیاری بعدی:
                                @if ($owner->AbNow)
                                    در حال آبیاری
                                @elseif ($remain >= 0)
                                    <span>{{ abs(intval($remain)) }}</span> روز مانده
                                @elseif ($remain < 0)
                                    <span>{{ abs(intval($remain)) }}</span> روز گذشته
                                @else
                                    عدم اجرای تقویم هوشمند
                                @endif

                                @if ($abs)
                                    <p class="pt-3 text-gray-600 text-sm" style="direction: ltr;">
                                        {{ $abs[1]['DateAb'] ? verta($abs[1]['DateAb'])->format('Y/m/d H:i') : '--' }}
                                    </p>
                                @endif
                            </div>
                            <div class="w-full text-sm flex mt-3 flex-wrap items-center justify-center">
                                <a href="{{ route('nOwner.division_ab') }}"
                                   class="inline-block bg-blue-500 px-3 text-xs py-1 m-1 text-white rounded">
                                    تخصیص حق آبه
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @php(isset($soil)?$Soilmoisture=$soil->GetLastSoilmOisture():$Soilmoisture=null)
        @if(isset($soil))

        <div class="shadow-lg  border-2 border-blue-500 bg-white rounded-lg mt-2">
                <div class="flex items-center justify-between  p-2 text-white  bg-blue-c rounded-t-lg">
                    <h3 class="text-2xl font-bold flex-1 text-center">

                        مدیریت رطوبت خاک شماره
                        {{$soil ? $soil->serial_number : '--'}}
                        باغ
                        <a href="{{ route('nOwner.select-piece', ['hole_id' => $hole->id]) }}" class="text-white hover:underline border-b-2 border-green-800">
                            {{$piece->Name}}
                        </a>

                    </h3>
                    <img src="{{ url('img/logo_kav.png') }}" width="40" height="40" class="mr-4">
                </div>


                    <div class="row-span-1">
                        <div class="grid grid-cols-1 h-full grid  gap-2">

                            <div style="background:linear-gradient(135deg,rgba(42, 245, 152, 1) ,rgba(0, 158, 253, 1) 50%,rgba(42, 245, 152, 1));box-shadow: rgba(14, 30, 37, 0.12) 0px 2px 4px 0px, rgba(14, 30, 37, 0.32) 0px 2px 16px 0px;" class="flex items-center justify-center rounded-lg p-1">
                                <div style="box-shadow: rgb(204, 219, 232) 3px 3px 6px 0px inset, rgba(255, 255, 255, 0.5) -3px -3px 6px 1px inset;" class="bg-white rounded-lg p-3 w-full max-w-lg">

{{--                                    <div style="" class="font-bold text-gray-700 text-center text-sm">--}}
{{--                                        رطوبت خاک--}}
{{--                                        شماره--}}
{{--                                        {{$soil ? $soil->serial_number : '--'باغ--}}
{{--                                        <a href="{{ route('nOwner.select-piece', ['hole_id' => $hole->id]) }}" class=" hover:underline border-b-2 border-green-800">--}}
{{--                                            {{$piece->Name}}--}}
{{--                                        </a>--}}
{{--                                    </div>--}}
                                    <!-- Header مخصوص موبایل -->
{{--                                    <div class="block sm:hidden bg-blue-500 text-white text-center py-2 rounded-md mb-2">--}}
{{--                                        <div class="font-bold text-gray-700 text-center text-sm">--}}
{{--                                            رطوبت خاک--}}
{{--                                            شماره--}}
{{--                                            {{$soil ? $soil->serial_number : '--'}}--}}
{{--                                            باغ--}}
{{--                                            <a href="{{ route('nOwner.select-piece', ['hole_id' => $hole->id]) }}"--}}
{{--                                               class="hover:underline border-b-2 border-green-800">--}}
{{--                                                {{$piece->Name}}--}}
{{--                                            </a>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}



                                    <!-- بلوک اصلی - فقط در نمایش کامل (دسکتاپ/تبلت) نشان داده شود -->
{{--                                    <div class="hidden sm:block p-3 ">--}}
{{--                                        <div class="font-bold text-gray-700 text-center text-sm">--}}
{{--                                            رطوبت خاک--}}
{{--                                            شماره--}}
{{--                                            {{$soil ? $soil->serial_number : '--'}}--}}
{{--                                            باغ--}}
{{--                                            <a href="{{ route('nOwner.select-piece', ['hole_id' => $hole->id]) }}"--}}
{{--                                               class="hover:underline border-b-2 border-green-800">--}}
{{--                                                {{$piece->Name}}--}}
{{--                                            </a>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}


                                    <div class="flex justify-between items-center">
                                        <div class="text-xl text-right pb-2 font-bold update-text">
                                            <span>بروزرسانی:</span>
                                            <p style="direction: ltr; display: inline-block">
                                                {{$Soilmoisture ? verta($Soilmoisture->updated_at)->format('Y/m/d H:i') : '--'}}
                                            </p>
                                        </div>
                                        <div>
                                                <form wire:submit.prevent="refreshSoil"  wire:target="refreshSoil" >
                                                    <div class="flex items-center justify-center text-center text-white text-lg">
                                                        @if(isset($Soilmoisture->updated_at) && verta($Soilmoisture->updated_at)->diffMinutes() <= 5)
                                                            <p class="text-xl text-red-700 pb-1 text-right">
                                                                بروزرسانی مجدد {{5 - verta($Soilmoisture->updated_at)->diffMinutes()}} دقیقه و چند ثانیه .
                                                            </p>
                                                        @else

                                                            <button wire:loading.attr="disabled"
                                                                    wire:target="refreshSoil"
                                                                    class="refresh-btn button-91">
                                                                <svg class="h-4 w-4 inline-block" aria-hidden="true" wire:loading.remove   focusable="false" data-prefix="far" data-icon="sync-alt" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                                                    <path fill="currentColor" d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56-2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>
                                                                </svg>
                                                                <svg class="h-4 w-4 inline-block animate-spin" wire:loading aria-hidden="true" focusable="false" data-prefix="far" data-icon="sync-alt" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                                                    <path fill="currentColor" d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56-2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>
                                                                </svg>
                                                                <span class="inline">بروزرسانی</span>
                                                                <span class="inline" id="refreshSoil"></span>
                                                            </button>

                                                        @endif

                                                </form>

                                            </div>
                                    </div>

                                    </div>
                                    <div class=" ">
                                        <div class="lg:grid grid-cols-1 gap-3 items-center my-4">
                                            <div class="w-full text-sm">
                                                <div class="lg:grid grid-cols-2 gap-1 items-center">

                                                    <div class="w-full flex justify-center items-center">
                                                        <div class="flex flex-col items-start mr-4 space-y-2">
                                                            <div class="flex items-center space-x-2">
                                                                <div class="w-3 h-3 rounded-full" style="background-color: rgba(255, 0, 0, 1);"></div>
                                                                <span style="font-size: 8px;" class="p-1 font-bold">نیاز آبی بسیار زیاد</span>
                                                            </div>
                                                            <div class="flex items-center space-x-2">
                                                                <div class="w-3 h-3 rounded-full" style="background-color: rgba(255, 0, 0, 0.6);"></div>
                                                                <span style="font-size: 8px;" class="p-1 font-bold">نیاز آبی زیاد</span>
                                                            </div>
                                                            <div class="flex items-center space-x-2">
                                                                <div class="w-3 h-3 rounded-full" style="background-color: rgba(255, 100, 100, 0.4);"></div>
                                                                <span style="font-size: 8px;" class="p-1 font-bold">نیاز آبی متوسط</span>
                                                            </div>
                                                            <div class="flex items-center space-x-2">
                                                                <div class="w-3 h-3 rounded-full" style="background-color: rgba(100, 100, 255, 0.3);"></div>
                                                                <span style="font-size: 8px;" class="p-1 font-bold">نیاز آبی کم</span>
                                                            </div>
                                                            <div class="flex items-center space-x-2">
                                                                <div class="w-3 h-3 rounded-full" style="background-color: rgba(0, 0, 255, 0.5);"></div>
                                                                <span style="font-size: 8px;"  class="p-1 font-bold">نیاز آبی بسیار کم</span>
                                                            </div>
                                                        </div>



                                                        <canvas wire:ignore style="background: none" data-type="radial-gauge"
                                                                data-major-ticks="0,10,20,30,40,50,60,70,80,90,100"
                                                                data-color-numbers="#000"
                                                                data-title="رطوبت خاک"
                                                                data-units=""
                                                                data-width="150"
                                                                data-height="150"
                                                                data-min-value="0"
                                                                data-max-value="100"
                                                                data-highlights='[
                                                                    {"from": 0, "to": 12, "color": "rgba(255, 0, 0, 1)"},
                                                                    {"from": 13, "to": 33, "color": "rgba(255, 0, 0, 0.6)"},
                                                                    {"from": 34, "to": 50, "color": "rgba(255, 100, 100, 0.4)"},
                                                                    {"from": 51, "to": 75, "color": "rgba(100, 100, 255, 0.3)"},
                                                                    {"from": 76, "to": 100, "color": "rgba(0, 0, 255, 0.5)"}
                                                                ]'

                                                                data-borders="false"
                                                                data-minor-ticks="2"
                                                                data-ticks-angle="270"
                                                                data-start-angle="45"
                                                                data-stroke-ticks="true"
                                                                data-value-int="1"
                                                                data-value="{{$Soilmoisture ? $Soilmoisture->value.'%' : 0}}"
                                                                data-value-dec="0"
                                                                data-color-plate="#fff"
                                                                data-color-major-ticks="#686868"
                                                                data-color-minor-ticks="#686868"
                                                                data-value-box="false"
                                                                data-color-value-text="#000"
                                                                data-color-value-box-rect="#000"
                                                                data-color-value-box-rect-end="#000"
                                                                data-color-value-box-background="#ccc"
                                                                data-color-value-box-shadow="false"
                                                                data-color-value-text-shadow="false"
                                                                data-color-needle-shadow-up="true"
                                                                data-color-needle-shadow-down="true"
                                                                data-color-needle="rgba(200, 50, 50, .75)"
                                                                data-color-needle-end="rgba(200, 50, 50, .75)"
                                                                data-color-needle-circle-outer="rgba(200, 200, 200, 1)"
                                                                data-color-needle-circle-outer-end="rgba(200, 200, 200, 1)"
                                                                data-needle-type="arrow"
                                                                data-needle-width="5"
                                                                data-needle-value="30"
                                                                data-needle-circle-size="10"
                                                                data-needle-circle-outer="true"
                                                                data-needle-circle-inner="true"
                                                                data-animation-duration="1500"
                                                                data-animation-rule="dequint"
                                                                data-fontTitle="Verdana"
                                                                data-font-units="Verdana"
                                                                data-font-value="Led"
                                                                data-font-value-style="italic"
                                                                data-font-numbers-size="30"
                                                                data-font-numbers-style="italic"
                                                                data-font-numbers-weight="bold"
                                                                data-font-title-size="30"
                                                                data-font-units-size="30"
                                                                data-font-value-size="40"
                                                                data-animated-value="true"
                                                        ></canvas>

                                                    </div>

                                                    <div class="w-full flex justify-center items-center">
                                                        <canvas wire:ignore style="background: none; margin: 5px;" data-type="linear-gauge"
                                                                data-title="دمای خاک"
                                                                data-units="°C"
                                                                data-width="80"
                                                                data-height="200"
                                                                data-min-value="-10"
                                                                data-max-value="50"
                                                                data-major-ticks="-10,0,10,20,30,40,50"
                                                                data-minor-ticks="1"
                                                                data-highlights="[]"
                                                                data-borders="false"
                                                                data-value="{{$Soilmoisture ? $Soilmoisture->temp : '--'}}"
                                                                data-bar-width="5"
                                                                data-color-bar="#f0f0f0"
                                                                data-color-title="#555"
                                                                data-color-numbers="#555"
                                                                data-color-plate="#fff"
                                                                data-color-needle="#dc3545"
                                                                data-needle-circle-size="3"
                                                                data-needle-width="3"
                                                                data-animation-duration="800"
                                                                data-font-title="Arial"
                                                                data-font-numbers-size="30"
                                                                data-font-units-size="30"
                                                                data-font-value-size="30"
                                                                data-value-box="true"
                                                                data-animated-value="true"
                                                                data-fontTitle="Verdana"
                                                                data-font-units="Verdana"
                                                                data-font-value="Led"
                                                                data-font-value-style="bold"
                                                                data-font-title-size="30"
                                                                data-font-title-style="bold"
                                                                data-font-numbers-style="italic"
                                                                data-font-numbers-weight="bold"
                                                                data-color-value-box-shadow="false"
                                                                data-color-value-text-shadow="false"
                                                        ></canvas>

                                                    </div>
                                                </div>


                                                {{--                                            <canvas   wire:ignore style="background: none;" id="canvasPressure"></canvas>--}}
                                            </div>

                                            <div class="lg:grid grid-cols-2 gap-3 items-center">
                                                <div style="" class="font-bold text-center text-sm mt-1">
                                                    رطوبت :
                                                    %
                                                    {{$Soilmoisture ? $Soilmoisture->value : '--'}}
                                                </div>
                                                <div class="font-bold text-center text-sm mt-1">
                                                    دما باغ:
                                                    &deg;c
                                                    {{$Soilmoisture ? $Soilmoisture->temp : '--'}}
                                                </div>

                                            </div>
                                        </div>
                                        <div class="w-full gap-2 text-sm lg:flex mt-1 items-center justify-center">

                                            <a href="{{url(route('nOwner.alert-sarmazadegi'))}}"  class="button-25 inline-block ">
                                                هشدار سرمازدگی
                                            </a>
                                            <a href="{{url(route('nOwner.export'))}}" style="background-color: initial;background-image: linear-gradient(-180deg, #FF7E31, #E62C03);" class="button-25 inline-block ">
                                                <svg  class="h-4 w-4 inline-block "  xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 20 20"><path fill="currentColor" d="M9 6c0-1.6.8-3 2-4h-1c-3.9 0-7 .9-7 2c0 1 2.6 1.8 6 2m1 9c-3.9 0-7-.9-7-2v3c0 1.1 3.1 2 7 2s7-.9 7-2v-3c0 1.1-3.1 2-7 2m2.8-4.2c-.9.1-1.9.2-2.8.2c-3.9 0-7-.9-7-2v3c0 1.1 3.1 2 7 2s7-.9 7-2v-2c-.9.7-1.9 1-3 1c-.4 0-.8-.1-1.2-.2M10 10h1c-1-.7-1.7-1.8-1.9-3C5.7 6.9 3 6 3 5v3c0 1.1 3.1 2 7 2m4 0c2.2 0 4-1.8 4-4s-1.8-4-4-4s-4 1.8-4 4s1.8 4 4 4m0-7l3 3h-2v3h-2V6h-2z"/></svg>

                                                دریافت گزارش
                                            </a>
                                            <a href="{{url(route('nOwner.alert-cold-demand'))}}" style="background-color: initial; background-image: radial-gradient(100% 100% at 100% 0, #5adaff 0, #5468ff 100%);;"  class="button-25 inline-block ">
                                                هشدار رطوبت خاک
                                            </a>
                                            <!-- HTML !-->
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>



                            {{--                            <div class="border row-span-2 border-dashed border-blue-700 bg-white shadow-md  rounded-lg p-4">--}}
                            {{--                                <div class="text-xs text-right pb-1 font-bold ">--}}
                            {{--                                    <span>بروزرسانی:</span>--}}
                            {{--                                    <p style="direction: ltr;display: inline-block">--}}
                            {{--                                        {{$Soilmoisture?verta($Soilmoisture->updated_at)->format('Y/m/d H:i'):'--'}}--}}
                            {{--                                    </p>--}}
                            {{--                                </div>--}}

                            {{--                                <div class="flex h-full items-center justify-center">--}}
                            {{--                                    <div>--}}

                            {{--                                        <div class="w-full  text-sm flex mt-2 flex-wrap items-center justify-center">--}}

                            {{--                                            <canvas wire:ignore style="background: none;" id="canvasPressure"></canvas>--}}

                            {{--                                        </div>--}}
                            {{--                                        <div class="font-bold text-center text-sm ">--}}
                            {{--                                            رطوبت خاک--}}
                            {{--                                            :--}}
                            {{--                                            %{{$Soilmoisture?$Soilmoisture->value : '--'}}--}}
                            {{--                                        </div>--}}
                            {{--                                        <div class="font-bold text-center mt-1 text-sm ">--}}
                            {{--                                            دما باغ--}}
                            {{--                                            :--}}
                            {{--                                            {{$Soilmoisture?$Soilmoisture->temp : '--'}}--}}
                            {{--                                        </div>--}}
                            {{--                                        <div class="w-full  text-sm flex mt-3 flex-wrap items-center justify-center">--}}
                            {{--                                            <form wire:submit.prevent="refresh_soil">--}}

                            {{--                                                <div class="">--}}


                            {{--                                                    <div class="flex items-center justify-center text-center text-white text-lg ">--}}
                            {{--                                                        @if(isset($Soilmoisture->updated_at)&&verta($Soilmoisture->updated_at)->diffMinutes()<=5)--}}
                            {{--                                                            <p class="text-xs text-pink-400 pb-1 text-right">--}}
                            {{--                                                                اطلاعات به تازگی بروزرسانی شده است.برای بروزرسانی مجدد--}}
                            {{--                                                                {{5-verta($Soilmoisture->updated_at)->diffMinutes()}}--}}
                            {{--                                                                دقیقه و چندثانیه صبر کنید.--}}
                            {{--                                                            </p>--}}
                            {{--                                                        @else--}}
                            {{--                                                            <button wire:loading.attr="disabled"--}}
                            {{--                                                                    class="inline-block  bg-green-c eleven button px-3 text-xs py-1 m-1">--}}
                            {{--                                                                <svg class="h-4 h-4 inline  " aria-hidden="true"--}}
                            {{--                                                                     wire:loading.remove--}}
                            {{--                                                                     focusable="false" data-prefix="far"--}}
                            {{--                                                                     data-icon="sync-alt"--}}
                            {{--                                                                     role="img"--}}
                            {{--                                                                     xmlns="http://www.w3.org/2000/svg"--}}
                            {{--                                                                     viewBox="0 0 512 512">--}}
                            {{--                                                                    <path fill="currentColor"--}}
                            {{--                                                                          d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56-2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>--}}
                            {{--                                                                </svg>--}}
                            {{--                                                                <svg class="h-4 h-4  inline animate animate-spin"--}}
                            {{--                                                                     wire:loading--}}
                            {{--                                                                     aria-hidden="true" focusable="false"--}}
                            {{--                                                                     data-prefix="far"--}}
                            {{--                                                                     data-icon="sync-alt" role="img"--}}
                            {{--                                                                     xmlns="http://www.w3.org/2000/svg"--}}
                            {{--                                                                     viewBox="0 0 512 512">--}}
                            {{--                                                                    <path fill="currentColor"--}}
                            {{--                                                                          d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56-2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>--}}
                            {{--                                                                </svg>--}}
                            {{--                                                                <span class="inline">بروزرسانی</span>--}}
                            {{--                                                                <span class="inline" id="timer2"></span>--}}
                            {{--                                                            </button>--}}
                            {{--                                                        @endif--}}
                            {{--                                                    </div>--}}
                            {{--                                                </div>--}}

                            {{--                                            </form>--}}

                            {{--                                        </div>--}}


                            {{--                                    </div>--}}
                            {{--                                </div>--}}

                            {{--                            </div>--}}

                        </div>
                    </div>
                @endif



{{--            </div>--}}
{{--        </div>--}}
{{--        <div class="mt-3 col-span-3 ">--}}
{{--            <div class="border-2 border-dotted border-blue-700  bg-white h-full shadow-lg p-3">--}}
{{--                <div class="flex items-center  justify-center w-100">--}}
{{--                    @if($abs)--}}
{{--                        <div style="width: 95%;" wire:ignore>--}}
{{--                            <canvas wire:ignore style="width: 90%; height: 80vh;" id="bar-chart"></canvas>--}}
{{--                        </div>--}}
{{--                    @else--}}
{{--                        <h6 class="text-center my-auto text-lg text-pink-600 ">--}}
{{--                            متاسفانه اطلاعات مربوط به نمودار آبیاری دردسترس نمیباشد.--}}
{{--                        </h6>--}}
{{--                    @endif--}}

{{--                </div>--}}

{{--            </div>--}}


{{--        </div>--}}


{{--    </div>--}}
{{--    </div>--}}
    @if($hole->IsWaterLevel($owner->id))
        @push('scripts')

            <script type="text/javascript">

                Livewire.on('refresh', ($id) => {
                    var seconds = 30;
                    setInterval(function () {
                        if (seconds >= 0)
                            document.getElementById($id).innerHTML = seconds--;
                    }, 1100);
                    setTimeout(function () {

                        window.location.href = window.location;
                    }, 30000);
                })

            </script>

        @endpush

        <?php $device=$hole->GetWaterLevel($owner->id) ?>
        @php($date=$device->LasteData())
        @php($astane=$device->CalculateMinMax())
        @if(isset($date['volume'])&&$date['volume']!='--')
            @php($darsad=($date['volume']/$device->volume)*100)
        @else
            @php($darsad=5)
        @endif



    <div class="shadow-lg border-2 border-blue-500 bg-white pb-2 rounded-lg mt-2">
        <div class="flex items-center justify-between bg-blue-c p-2 text-white bg-green-c rounded-t-lg">
            <h3 class="text-xl font-bold flex-1 text-center">
               پایش سطح آب

                {{$device->name}}
                استخر
            </h3>
            <img src="{{ url('img/logo_kav.png') }}" width="40" height="40" class="mr-4">
        </div>


        <div class="flex flex-col">
            <!-- تاریخ بروز رسانی و دکمه بروز رسانی -->
            <div class="flex justify-between m-2">
                <div class="">
                    بروزرسانی:
                    <p class="font-bold text-purple-700" style="direction: ltr;text-align: left; display: inline-block;">

                        {{$date['update_at']}}
                    </p>
                </div>
                <div class="flex gap-2">

                <button
{{--                        wire:click="refreshwater('{{ $device->id }}')"--}}
{{--                        wire:loading.attr="disabled"--}}
{{--                        wire:target="refreshwater('{{ $device->id }}')"--}}
                        style="background: linear-gradient(90deg, #1E40AF, #3B82F6); border-radius: 20px;"
                        class="eleven button text-sm py-2 px-4 bg-blue-500!">
                    <svg class="h-4 h-4 inline" aria-hidden="true"
{{--                         wire:loading.remove--}}
{{--                         wire:target="refreshwater('{{ $device->id }}')"--}}
                         focusable="false" data-prefix="far"
                         data-icon="sync-alt"
                         role="img"
                         xmlns="http://www.w3.org/2000/svg"
                         viewBox="0 0 512 512">
                        <path fill="currentColor"
                              d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56 2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>
                    </svg>
                    <svg class="h-4 h-4 inline animate animate-spin"
                         wire:loading
                         wire:target="refreshwater('{{ $device->id }}')"
                         aria-hidden="true" focusable="false" data-prefix="far"
                         data-icon="sync-alt" role="img"
                         xmlns="http://www.w3.org/2000/svg"
                         viewBox="0 0 512 512">
                        <path fill="currentColor"
                              d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56 2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>
                    </svg>
                    <span class="inline">بروزرسانی پیامکی</span>
                    <span class="inline" id="{{$device->id}}"></span>
                </button>
                    <button wire:click="SendCommandsWaterLevel('{{ $device->id }}','+ST5',1)" wire:target="SendCommandsWaterLevel('{{ $device->id }}','+ST5',1)" style="background-color: initial;background-image: linear-gradient(-180deg, #008d7c, #88fadf);" class="button-25 inline-block action-btn">
                        بروزرسانی اینترنتی
                        <span class="inline" id="timerconnand1"></span>

                    </button>

                </div>
            </div>

        </div>


        <div class="my-2">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 justify-center items-center">


                <div class="mx-auto md:col-span-1 pr-8 flex justify-center relative">
                    <!-- Pool container -->
                    <div class="pool-container relative">
                        <!-- Pool with border and water level -->
                        <div class="@if($device->type==1) pool1 @elseif($device->type==2) pool2 @endif relative border-2 border-gray-500 w-40 h-60">
                            <!-- Water level (50% height of pool) -->
                            <div style="height: {{$darsad}}%;" class="water bg-blue-400"></div>
                            <span style="font-size: 10px;bottom: {{$darsad}}%; border-bottom: 2px solid red;" class="absolute text-white font-bold right-0 bg-blue-900 p-1  mr-3 rounded-md opacity-80">
                                            {{$date['height']??'--'}}m

                                        </span>
                        </div>

                        @if($device->type==1)

                            <!-- Right double arrow for water level -->
                            <div class="absolute flex items-center justify-center" style="left: -40px; bottom: 0; height: 100%;">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-full w-8" viewBox="0 0 24 24">
                                    <path fill="currentColor" d="M11.3 19.5v-15h2.4v15H17L12.5 24L8 19.5zM12.5 0L17 4.5H8z"/>
                                </svg>
                                <span class="absolute text-blue-800 font-bold bg-gray-800 px-2 py-1 ml-3 rounded-md opacity-80" style="left:-30px; bottom: 42%;font-size: 8px">{{$device->depth??'--'}}m</span>
                            </div>

                            <!-- Bottom double arrow for width -->
                            <div class="absolute  w-full flex justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-full" viewBox="0 0 24 24">
                                    <path fill="currentColor" d="M19.235 13.234H4.765v3.494L0 11.964l4.765-4.765v3.494h14.47V7.199L24 11.964l-4.765 4.765z"/>
                                </svg>
                                <span style="font-size: 8px; bottom: 5px; height: 100%;" class="absolute text-blue-800 text-xs font-bold bg-gray-800 px-2 py-1 rounded-md opacity-80 ">{{$device->width??'--'}}m</span>
                            </div>
                        @elseif($device->type==2)
                            <!-- Left double arrow for height -->
                            <div class="absolute flex items-center justify-center" style="right:-30px; top: 0; height: 100%;">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-full w-8" viewBox="0 0 24 24">
                                    <path fill="currentColor" d="M11.3 19.5v-15h2.4v15H17L12.5 24L8 19.5zM12.5 0L17 4.5H8z"/>
                                </svg>
                                <span class="absolute text-blue-800 font-bold bg-gray-800 px-2 py-1 mr-3 rounded-md opacity-80" style="right:-30px; top: 42%;font-size: 8px">{{$device->small_width??'--'}}m</span>
                            </div>

                            <!-- Right double arrow for water level -->
                            <div class="absolute flex items-center justify-center" style="left: -40px; bottom: 0; height: 100%;">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-full w-8" viewBox="0 0 24 24">
                                    <path fill="currentColor" d="M11.3 19.5v-15h2.4v15H17L12.5 24L8 19.5zM12.5 0L17 4.5H8z"/>
                                </svg>
                                <span class="absolute text-blue-800 font-bold bg-gray-800 px-2 py-1 ml-3 rounded-md opacity-80" style="left:-30px; bottom: 42%;font-size: 8px">{{$device->big_width??'--'}}m</span>
                            </div>

                            <!-- Bottom double arrow for width -->
                            <div class="absolute  w-full flex justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-full" viewBox="0 0 24 24">
                                    <path fill="currentColor" d="M19.235 13.234H4.765v3.494L0 11.964l4.765-4.765v3.494h14.47V7.199L24 11.964l-4.765 4.765z"/>
                                </svg>
                                <span style="font-size: 8px; bottom: 2px; height: 100%;" class="absolute text-blue-800 text-xs font-bold bg-gray-800 px-2 py-1 rounded-md opacity-80 ">{{$device->big_length??'--'}}m</span>
                            </div>
                            <!-- Bottom double arrow for width -->

                            <div class="absolute flex items-center justify-center" style="left: 70px; top: -25px; ">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-full" viewBox="0 0 24 24">
                                    <path fill="currentColor" d="M19.235 13.234H4.765v3.494L0 11.964l4.765-4.765v3.494h14.47V7.199L24 11.964l-4.765 4.765z"/>
                                </svg>
                                <span style="bottom: 42%;font-size: 8px" class="absolute  text-blue-800 text-xs font-bold bg-gray-800 px-2 py-1 rounded-md opacity-80 ">{{$device->small_length??'--'}}m</span>
                            </div>
                        @endif
                    </div>
                </div>


                <!-- نمودار دایره‌ای -->

                <div class="relative flex items-center justify-center mt-8">


                        <?php
                        if ($darsad>100)$darsad=100;
                        $radius = 45;
                        $circumference = 2 * M_PI * $radius; // محیط دایره
                        $redPercent = max(5, 100 - $darsad); // حداقل ۵٪ برای نمایش بهتر
                        $bluePercent = 100 - $redPercent;

                        $redDash = 100 * $circumference;
                        $blueDash = ($bluePercent / 100) * $circumference;
                        ?>

                    <svg class="w-40 h-40 transform -rotate-90" viewBox="0 0 100 100">
                        <!-- دایره پس‌زمینه -->
                        <circle cx="50" cy="50" r="45" stroke="#E0E0E0" stroke-width="10" fill="transparent"></circle>

                        <!-- دایره قرمز (حداقل 5٪) -->
                        <circle cx="50" cy="50" r="45" stroke="red" stroke-width="10" fill="transparent"
                                stroke-dasharray="{{ $redDash }} {{ $circumference - $redDash }}" stroke-linecap="round"></circle>

                        <!-- دایره آبی (80٪ یا مقدار $darsad) -->
                        <circle cx="50" cy="50" r="45" stroke="#00AAFF" stroke-width="10" fill="transparent"
                                stroke-dasharray="{{ $blueDash }} {{ $circumference - $blueDash }}"
                                stroke-dashoffset="{{ $redDash }}" stroke-linecap="round"></circle>
                    </svg>

                    <span class="absolute text-center text-2xl font-bold text-blue-700">{{round($darsad,1)}}%</span>
                </div>
            </div>

        </div>




        <div class="mt-20 px-2">

            <div class="grid  lg:grid-cols-3 grid-cols-2 gap-2 ">
                <div class="p-1 bg-blue-100 rounded-lg shadow-md h-20 flex ">

                    <div class="w-1/2 px-1 flex flex-col justify-between  rounded-lg shadow-md border-dotted border-blue-300">
                        <p class="text-sm font-semibold text-white text-center bg-blue-700 p-1 rounded-t-lg">آستانه حداکثر</p>
                        <span class="text-blue-700 font-bold text-center text-xs">{{$astane['max']??'--'}}m</span>
                    </div>


                    <div class="w-1/2 px-1 flex flex-col justify-between   rounded-lg shadow-md border-dotted border-blue-300">
                        <p class="text-sm font-semibold text-white text-center bg-blue-700 p-1 rounded-t-lg">آستانه حداقل</p>
                        <span class="text-blue-700 font-bold text-center text-xs">{{$astane['min']*100??'--'}}cm</span>
                </div>
            </div>


                <div class="p-1 bg-blue-100 rounded-lg shadow-md flex flex-col justify-between h-20 border-dotted border-blue-300">
                    <p class="text-sm lg:text-xs font-semibold text-white text-center bg-blue-700 p-1 rounded-t-lg">سطح آب</p>
                    <span class="block text-blue-700 font-bold text-center">{{$date['height']??'--'}}m</span>
                </div>

                <div class="p-1 bg-blue-100 rounded-lg shadow-md flex flex-col justify-between h-20 border-dotted border-blue-300 ">
                    <p class="text-sm lg:text-xs font-semibold text-white text-center bg-blue-700 p-1 rounded-t-lg">حجم کل آب استخر</p>
                   <span class="block text-blue-700 font-bold text-center">     {{$device->volume}} مترمکعب</span>
                </div>


                <div class="p-1 bg-blue-100 rounded-lg shadow-md flex flex-col justify-between h-20 border-dotted border-blue-300">
                   <p class="text-sm lg:text-xs font-semibold text-white text-center bg-blue-700 p-1 rounded-t-lg">حجم آب استخر</p>
                   <span class="block text-blue-700 font-bold text-center">{{$date['volume']??'--'}} مترمکعب</span>
                </div>
                <div class="p-1 bg-blue-100 rounded-lg shadow-md flex flex-col justify-between h-20 border-dotted border-blue-300">
                    <p class="text-sm lg:text-xs font-semibold text-white text-center bg-blue-700 p-1 rounded-t-lg">شوری آب</p>
                    <span class="block text-blue-700 font-bold text-center">{{$date['saltiness']}}</span>
                </div>

                <div class="p-1 bg-blue-100 rounded-lg shadow-md flex flex-col justify-between h-20 border-dotted border-blue-300">
                    <p class="text-sm lg:text-xs font-semibold text-white text-center bg-blue-700 p-1 rounded-t-lg">اکسیژن آب</p>
                    <span class="block text-blue-700 font-bold text-center">{{$date['oxygen']??'--'}}%</span>
                </div>




            </div>

        </div>
        <div class="w-full gap-2 text-sm lg:flex  mt-5 mb-5   items-center justify-center">


                <a href="{{url(route('nOwner.export-device-water-level',['water_level_id'=>$device->id]))}}" style="background-color: initial;background-image: linear-gradient(-180deg, #FF7E31, #E62C03);" class="button-25 inline-block ">
                    <svg  class="h-4 w-4 inline-block "  xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 20 20"><path fill="currentColor" d="M9 6c0-1.6.8-3 2-4h-1c-3.9 0-7 .9-7 2c0 1 2.6 1.8 6 2m1 9c-3.9 0-7-.9-7-2v3c0 1.1 3.1 2 7 2s7-.9 7-2v-3c0 1.1-3.1 2-7 2m2.8-4.2c-.9.1-1.9.2-2.8.2c-3.9 0-7-.9-7-2v3c0 1.1 3.1 2 7 2s7-.9 7-2v-2c-.9.7-1.9 1-3 1c-.4 0-.8-.1-1.2-.2M10 10h1c-1-.7-1.7-1.8-1.9-3C5.7 6.9 3 6 3 5v3c0 1.1 3.1 2 7 2m4 0c2.2 0 4-1.8 4-4s-1.8-4-4-4s-4 1.8-4 4s1.8 4 4 4m0-7l3 3h-2v3h-2V6h-2z"/></svg>

                    دریافت گزارش
                </a>
                <a href="#" style="background-color: initial; background-image: radial-gradient(100% 100% at 100% 0, #a10094 0, #ff54c3 100%);;" class="button-25 inline-block ">
                    هشدارپروخالی
                </a>
            <a href="{{url(route('nOwner.show-chart-water-level',['water_level_id'=>$device->id]))}}" style="background-color: initial; background-image: radial-gradient(100% 100% at 100% 0, #5adaff 0, #5468ff 100%);;"  class="button-25 inline-block ">
                نمودار دستگاه سطح آب
            </a>
            </div>
{{--        <hr>--}}
{{--        <h2 class="text-lg font-bold font-semibold text-center"><u>پیام‌های اینترنتی</u></h2>--}}

{{--        <div class="w-full gap-2 text-sm lg:flex  mt-5 mb-5   items-center justify-center">--}}

                <?php
                $command_date='ctc:'.now()->format('y-m-d-H-i');
                $command_mobile='sim:'.$device->sim_number;
                ?>

{{--                <button wire:click="SendCommandsWaterLevel('{{ $device->id }}','+ST5',1)" wire:target="SendCommandsWaterLevel('{{ $device->id }}','+ST5',1)" style="background-color: initial;background-image: linear-gradient(-180deg, #008d7c, #88fadf);" class="button-25 inline-block action-btn">--}}
{{--                    بروزرسانی--}}
{{--                    <span class="inline" id="timerconnand1"></span>--}}

{{--                </button>--}}
{{--                <button wire:click="SendCommandsWaterLevel('{{ $device->id }}','+ST2',2)" wire:target="SendCommandsWaterLevel('{{ $device->id }}','+ST2',2)" style="background-color: initial; background-image: radial-gradient(100% 100% at 100% 0, #eccc29 0, #e76600 100%);;" class="button-25 inline-block action-btn">--}}
{{--                    ریست--}}
{{--                    <span class="inline" id="timerconnand2"></span>--}}

{{--                </button>--}}

{{--            <button wire:click="SendCommandsWaterLevel('{{ $device->id }}','{{$command_date}}',3)" wire:target="SendCommandsWaterLevel('{{ $device->id }}','{{$command_date}}',3)"  style="background-color: initial; background-image: radial-gradient(100% 100% at 100% 0, #5a68ff 0, #5490ff 100%);;" class="button-25 inline-block action-btn">--}}
{{--                تنظیم تاریخ--}}
{{--                <span class="inline" id="timerconnand3"></span>--}}

{{--            </button>--}}
{{--            <button wire:click="SendCommandsWaterLevel('{{ $device->id }}','{{$command_mobile}}',4)" wire:target="SendCommandsWaterLevel('{{ $device->id }}','{{$command_mobile}}',4)"  style="background-color: initial; background-image: radial-gradient(100% 100% at 100% 0, #33d095 0, #007549 100%);;" class="button-25 inline-block action-btn">--}}
{{--                تنظیم شماره تلفن--}}
{{--                <span class="inline" id="timerconnand4"></span>--}}

{{--            </button>--}}
            @push('scripts')
            <script type="text/javascript">

                Livewire.on('timerconnand1', () => {
                    var seconds = 300
                    ;
                    setInterval(function () {
                        if (seconds >= 0)
                            document.getElementById('timerconnand1').innerHTML = seconds--;
                    }, 1100);
                })
                Livewire.on('timerconnand2', () => {
                    var seconds = 300;
                    setInterval(function () {
                        if (seconds >= 0)
                            document.getElementById('timerconnand2').innerHTML = seconds--;
                    }, 1100);
                })
                Livewire.on('timerconnand3', () => {
                    var seconds = 300;
                    setInterval(function () {
                        if (seconds >= 0)
                            document.getElementById('timerconnand3').innerHTML = seconds--;
                    }, 1100);
                })
                Livewire.on('timerconnand4', () => {
                    var seconds = 300;
                    setInterval(function () {
                        if (seconds >= 0)
                            document.getElementById('timerconnand4').innerHTML = seconds--;
                    }, 1100);
                })

            </script>
            @endpush

{{--        </div>--}}

       </div>

    @endif

<div class="lg:grid lg:grid-cols-2 gap-4  ">
<div class="shadow-lg  border-2 border-yellow-500 bg-white rounded-lg mt-2">
    <div class="flex items-center justify-between bg-green-c p-2  bg-yellow-c rounded-t-lg">
        <h3 class="text-2xl font-bold flex-1 text-center">
            توصیه های هواشناسی کشاورزی باغ
            <a href="{{ route('nOwner.select-piece', ['hole_id' => $hole->id]) }}" class="hover:underline hover:decoration-black">
                {{ $piece->Name }}
            </a>


        </h3>
        <img src="{{ url('img/logo_kav.png') }}" width="40" height="40" class="mr-4">
    </div>
            <div class="w-100 text-center  my-5 px-4 py-5">
                <div x-data="{swiper: null}"
                     x-init="swiper = new Swiper($refs.container, {
                                             loop: true,
                                                 slidesPerView: 1,
                                                 spaceBetween: 0,

                                                 breakpoints: {
                                                   640: {
                                                     slidesPerView: 1,
                                                     spaceBetween: 0,
                                                   },
                                                   768: {
                                                     slidesPerView: 1,
                                                     spaceBetween: 0,
                                                   },
                                                   1024: {
                                                     slidesPerView: 1,
                                                     spaceBetween: 0,
                                                   },
                                                   1400: {
                                                     slidesPerView: 1,
                                                     spaceBetween: 0,
                                                   },
                                                 },
                                               })"
                     class="relative w-full mx-auto flex flex-row">

                    <div class="absolute inset-y-0 right-0 z-10 flex items-center">
                        <button @click="swiper.slideNext()"
                                class=" -mr-2 lg:-mr-4 flex justify-center items-center w-10 h-10 rounded-full  focus:outline-none">
                            <svg viewBox="0 0 20 20" fill="currentColor" class="chevron-right w-6 h-6">
                                <path fill-rule="evenodd"
                                      d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                      clip-rule="evenodd"></path>
                            </svg>
                        </button>
                    </div>

                    <div class="swiper-container" x-ref="container">
                        <div class="swiper-wrapper">
                            <!-- Slides -->
                            @if(count($advices) > 0 || count($forecastsTechnical) > 0 || count($forecastsPublic) > 0)

                                @foreach( $forecastsTechnical as $key=>$forecastT)
                                    <div class="swiper-slide p-4 ">
                                        <div class="w-2/3 mx-auto">
                                            <x-tailwind-list.item class="shadow-none border-none">

                                                <x-slot name="status">
                                                    <x-tailwind-status.status color="green">
                                                        {{--
                                                                                                                                بروزرسانی:
                                                                                                                                <p style="direction: ltr;display: inline-block">
                                                                                                                                    {{verta($forecastT->updated_at)}}
                                                                                                                                </p>
                                                                --}}
                                                    </x-tailwind-status.status>
                                                </x-slot>

                                                <x-slot name="title">
                                                    @php($string = ( mb_strlen($forecastT->type) > 80) ? mb_substr($forecastT->type,0,75).'...' :$forecastT->type )

                                                    {{ $string }}
                                                </x-slot>


                                                <x-slot name="badges">
                                                    <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                                                        تاریخ ثبت:
                                                        <p style="direction: ltr;display: inline-block">
                                                            {{verta($forecastT->created_at)}}
                                                        </p>
                                                    </x-tailwind-badge.badge>
                                                    <x-tailwind-badge.badge class="m-1 p-1" color="pink">
                                                        کارشناس
                                                        {{ $forecastT->agricul->Name.' '.$forecastT->agricul->Lname}}
                                                    </x-tailwind-badge.badge>
                                                    {{--
                                                                                                                        <x-tailwind-badge.badge class="m-1 p-1" color="purple">
                                                                                                                            چاه
                                                                                                                            {{ $forecastT->getHoleName()}}
                                                                                                                        </x-tailwind-badge.badge>
                                                            --}}
                                                    <x-tailwind-badge.badge class="m-1 p-1" color="green">
                                                        پیشبینی تخصصی
                                                    </x-tailwind-badge.badge>

                                                </x-slot>

                                                <x-slot name="buttons">
                                                        <?php
                                                        $ownerAccepted = $forecastT->ownerAccepted();
                                                        ?>

                                                    @if($ownerAccepted)
                                                        <x-tailwind-btn.btn
                                                                color="white"
                                                                class="p-1 mr-auto border-white text-gray-500">
                                                            @if($ownerAccepted->like)

                                                                {{$forecastT->LikeNumber()}}
                                                                <x-icons.new-like-done
                                                                        wire:click="$emit( 'Delete_like_forecast_technical', {{$forecastT->id}}  )"
                                                                        class="w-5 h-5 text-red-600 mx-1">
                                                                </x-icons.new-like-done>

                                                                {{$forecastT->DislikeNumber()}}
                                                                <x-icons.new-dislike
                                                                        wire:click="$emit( 'Dis_like_forecast_technical', {{$forecastT->id}}  )"
                                                                        class="w-5 h-5 text-red-600 mx-1">
                                                                </x-icons.new-dislike>

                                                            @else
                                                                {{$forecastT->LikeNumber()}}
                                                                <x-icons.new-like
                                                                        wire:click="$emit( 'like_forecast_technical', {{$forecastT->id}}  )"
                                                                        class="w-5 h-5 text-red-600 mx-1">
                                                                </x-icons.new-like>

                                                                {{$forecastT->DislikeNumber()}}
                                                                <x-icons.new-dislike-done
                                                                        wire:click="$emit( 'Delete_like_forecast_technical', {{$forecastT->id}}  )"
                                                                        class="w-5 h-5 text-red-600 mx-1">
                                                                </x-icons.new-dislike-done>

                                                            @endif

                                                        </x-tailwind-btn.btn>
                                                    @else
                                                        <x-tailwind-btn.btn
                                                                color="white"
                                                                class="p-1 mr-auto border-white text-gray-500">

                                                            {{$forecastT->LikeNumber()}}
                                                            <x-icons.new-like
                                                                    wire:click="$emit( 'like_forecast_technical', {{$forecastT->id}}  )"
                                                                    class="w-5 h-5 text-red-600 mx-1">
                                                            </x-icons.new-like>

                                                            {{$forecastT->DislikeNumber()}}
                                                            <x-icons.new-dislike
                                                                    wire:click="$emit( 'Dis_like_forecast_technical', {{$forecastT->id}}  )"
                                                                    class="w-5 h-5 text-red-600 mx-1">
                                                            </x-icons.new-dislike>

                                                        </x-tailwind-btn.btn>
                                                    @endif


                                                    <x-tailwind-btn.link-btn
                                                            href="{{ route('nOwner.advices') }}"
                                                            color="purple"
                                                            class="p-1 mr-auto">
                                                        نمایش کامل

                                                    </x-tailwind-btn.link-btn>

                                                </x-slot>


                                            </x-tailwind-list.item>
                                        </div>
                                    </div>
                                @endforeach
                                @foreach( $forecastsPublic as $key=>$forecastP)
                                    <div class="swiper-slide p-4 ">
                                        <div class="w-2/3 mx-auto">
                                            <x-tailwind-list.item class="shadow-none border-none">

                                                <x-slot name="status">
                                                    <x-tailwind-status.status color="green">
                                                        {{--
                                                                                                                            بروزرسانی:
                                                                                                                            <p style="direction: ltr;display: inline-block">
                                                                                                                                {{verta($forecastP->updated_at)}}
                                                                                                                            </p>
                                                                --}}
                                                    </x-tailwind-status.status>
                                                </x-slot>

                                                <x-slot name="title">
                                                    @php($string = ( mb_strlen($forecastP->text) > 80) ? mb_substr($forecastP->text,0,75).'...' :$forecastP->text )

                                                    {{ $string }}


                                                </x-slot>


                                                <x-slot name="badges">
                                                    <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                                                        تاریخ ثبت:
                                                        <p style="direction: ltr;display: inline-block">
                                                            {{verta($forecastP->created_at)}}
                                                        </p>
                                                    </x-tailwind-badge.badge>
                                                    <x-tailwind-badge.badge class="m-1 p-1" color="pink">
                                                        کارشناس
                                                        {{ $forecastP->agricul->Name.' '.$forecastP->agricul->Lname}}
                                                    </x-tailwind-badge.badge>
                                                    {{--
                                                                                                                    <x-tailwind-badge.badge class="m-1 p-1" color="purple">
                                                                                                                        چاه
                                                                                                                        {{ $forecastP->getHoleName()}}
                                                                                                                    </x-tailwind-badge.badge>
                                                            --}}
                                                    <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                                                        پیشبینی عمومی
                                                    </x-tailwind-badge.badge>

                                                </x-slot>

                                                <x-slot name="buttons">
                                                        <?php
                                                        $ownerAccepted = $forecastP->ownerAccepted();
                                                        ?>

                                                    @if($ownerAccepted)
                                                        <x-tailwind-btn.btn
                                                                color="white"
                                                                class="p-1 mr-auto border-white text-gray-500">
                                                            @if($ownerAccepted->like)

                                                                {{$forecastP->LikeNumber()}}
                                                                <x-icons.new-like-done
                                                                        wire:click="$emit( 'Delete_like_forecast_public', {{$forecastP->id}}  )"
                                                                        class="w-5 h-5 text-red-600 mx-1">
                                                                </x-icons.new-like-done>

                                                                {{$forecastP->DislikeNumber()}}
                                                                <x-icons.new-dislike
                                                                        wire:click="$emit( 'Dis_like_forecast_public', {{$forecastP->id}}  )"
                                                                        class="w-5 h-5 text-red-600 mx-1">
                                                                </x-icons.new-dislike>

                                                            @else
                                                                {{$forecastP->LikeNumber()}}
                                                                <x-icons.new-like
                                                                        wire:click="$emit( 'like_forecast_public', {{$forecastP->id}}  )"
                                                                        class="w-5 h-5 text-red-600 mx-1">
                                                                </x-icons.new-like>

                                                                {{$forecastP->DislikeNumber()}}
                                                                <x-icons.new-dislike-done
                                                                        wire:click="$emit( 'Delete_like_forecast_public', {{$forecastP->id}}  )"
                                                                        class="w-5 h-5 text-red-600 mx-1">
                                                                </x-icons.new-dislike-done>

                                                            @endif

                                                        </x-tailwind-btn.btn>
                                                    @else
                                                        <x-tailwind-btn.btn
                                                                color="white"
                                                                class="p-1 mr-auto border-white text-gray-500">

                                                            {{$forecastP->LikeNumber()}}
                                                            <x-icons.new-like
                                                                    wire:click="$emit( 'like_forecast_public', {{$forecastP->id}}  )"
                                                                    class="w-5 h-5 text-red-600 mx-1">
                                                            </x-icons.new-like>

                                                            {{$forecastP->DislikeNumber()}}
                                                            <x-icons.new-dislike
                                                                    wire:click="$emit( 'Dis_like_forecast_public', {{$forecastP->id}}  )"
                                                                    class="w-5 h-5 text-red-600 mx-1">
                                                            </x-icons.new-dislike>

                                                        </x-tailwind-btn.btn>
                                                    @endif

                                                    <x-tailwind-btn.link-btn
                                                            href="{{ route('nOwner.advices') }}"
                                                            color="purple"
                                                            class="p-1 mr-auto">
                                                        نمایش کامل
                                                        {{--
                                                                                                                                <x-icons.view class="w-4 h-4"></x-icons.view>
                                                                --}}
                                                    </x-tailwind-btn.link-btn>

                                                </x-slot>


                                            </x-tailwind-list.item>
                                        </div>
                                    </div>
                                @endforeach
                                @foreach( $advices as $key=>$advice)
                                    <div class="swiper-slide p-4 ">
                                        <div class="w-2/3 mx-auto">
                                            <x-tailwind-list.item class="shadow-none border-none">

                                                <x-slot name="status">
                                                    <x-tailwind-status.status color="green">
                                                    </x-tailwind-status.status>
                                                </x-slot>

                                                <x-slot name="title">
                                                    @php($string = ( mb_strlen($advice->text) > 80) ? mb_substr($advice->text,0,75).'...' :$advice->text )

                                                    {{ $string }}
                                                </x-slot>

                                                <x-slot name="badges">
                                                    <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                                                        تاریخ ثبت:
                                                        <p style="direction: ltr;display: inline-block">
                                                            {{verta($advice->created_at)}}
                                                        </p>
                                                    </x-tailwind-badge.badge>
                                                    <x-tailwind-badge.badge class="m-1 p-1" color="pink">
                                                        {{ $advice->getAuthorName()}}
                                                    </x-tailwind-badge.badge>
                                                    {{--
                                                                                                                            @if(isset($advice->hole_id))
                                                                                                                                <x-tailwind-badge.badge class="m-1 p-1" color="purple">
                                                                                                                                    چاه
                                                                                                                                    {{ $advice->getNameHole($advice->hole_id)}}
                                                                                                                                </x-tailwind-badge.badge>
                                                                                                                            @else
                                                                                                                                <x-tailwind-badge.badge class="m-1 p-1" color="purple">
                                                                                                                                    {{ $advice->getCity()}}
                                                                                                                                </x-tailwind-badge.badge>
                                                                                                                            @endif
                                                            --}}
                                                    <x-tailwind-badge.badge class="m-1 p-1" color="indigo">
                                                        توصیه
                                                    </x-tailwind-badge.badge>

                                                </x-slot>


                                            </x-tailwind-list.item>
                                            <x-slot name="buttons">

                                                    <?php
                                                    $ownerAccepted = null;
                                                    if(isset($advice))
                                                        $ownerAccepted = $advice->ownerAccepted();
                                                    ?>

                                                @if($ownerAccepted)
                                                    <x-tailwind-btn.btn
                                                            color="white"
                                                            class="p-1 mr-auto border-white text-gray-500">
                                                        @if($ownerAccepted->like)

                                                            {{$advice->LikeNumber()}}
                                                            <x-icons.new-like-done
                                                                    wire:click="$emit( 'Delete_like_advice', {{$advice->id}}  )"
                                                                    class="w-5 h-5 text-red-600 mx-1">
                                                            </x-icons.new-like-done>

                                                            {{$advice->DislikeNumber()}}
                                                            <x-icons.new-dislike
                                                                    wire:click="$emit( 'Dis_like_advice', {{$advice->id}}  )"
                                                                    class="w-5 h-5 text-red-600 mx-1">
                                                            </x-icons.new-dislike>

                                                        @else
                                                            {{$advice->LikeNumber()}}
                                                            <x-icons.new-like
                                                                    wire:click="$emit( 'like_advice', {{$advice->id}}  )"
                                                                    class="w-5 h-5 text-red-600 mx-1">
                                                            </x-icons.new-like>

                                                            {{$advice->DislikeNumber()}}
                                                            <x-icons.new-dislike-done
                                                                    wire:click="$emit( 'Delete_like_advice', {{$advice->id}}  )"
                                                                    class="w-5 h-5 text-red-600 mx-1">
                                                            </x-icons.new-dislike-done>

                                                        @endif

                                                    </x-tailwind-btn.btn>
                                                @else
                                                    <x-tailwind-btn.btn
                                                            color="white"
                                                            class="p-1 mr-auto border-white text-gray-500">

                                                        {{$advice->LikeNumber()}}
                                                        <x-icons.new-like
                                                                wire:click="$emit( 'like_advice', {{$advice->id}}  )"
                                                                class="w-5 h-5 text-red-600 mx-1">
                                                        </x-icons.new-like>

                                                        {{$advice->DislikeNumber()}}
                                                        <x-icons.new-dislike
                                                                wire:click="$emit( 'Dis_like_advice', {{$advice->id}}  )"
                                                                class="w-5 h-5 text-red-600 mx-1">
                                                        </x-icons.new-dislike>

                                                    </x-tailwind-btn.btn>
                                                @endif
                                                <x-tailwind-btn.link-btn
                                                        href="{{ route('nOwner.advices') }}"
                                                        color="purple"
                                                        class="p-1 mr-auto">
                                                    <x-icons.view class="w-4 h-4"></x-icons.view>
                                                    نمایش کامل
                                                </x-tailwind-btn.link-btn>

                                                @if($link)
                                                    <x-tailwind-btn.link-btn
                                                            href="{{ $link }}"
                                                            color="purple"
                                                            class="p-1 mr-auto"
                                                            target="_blank"
                                                    >

                                                        خرید از فروشگاه
                                                    </x-tailwind-btn.link-btn>
                                                @endif

                                            </x-slot>




                                        </div>
                                    </div>
                                @endforeach

                            @else
                                <h3 CLASS="py-5 text-gray-900 text-center text-sm">برای این چاه هیچ توصیه ای ثبت نشده
                                    است</h3>



                            @endif
                            {{--
                                                                                            @if(count($advices) > 0)
                                                                                                @foreach( $advices as $key=>$advice)
                                                                                                    <div class="swiper-slide p-4 "  >
                                                                                                        <div class="w-full h-full ">

                                                                                                            <div class=" my-auto h-auto w-auto">

                                                                                                                @if ($advice!=null)
                                                                                                                    <span>{{ $advice->text }}</span>
                                                                                                                    <br><br>
                                                                                                                    <span> کارشناس:</span>
                                                                                                                    <span>{{ $advice->getNameAgri($advice->agri_id)}}</span>
                                                                                                                    <br>
                                                                                                                @else
                                                                                                                    <span style="font-size:  1.50rem">
                                                                                                                        توصیه ای ثبت نشده است
                                                                                                                    </span>
                                                                                                                    <br>
                                                                                                                @endif

                                                                                                            </div>


                                                                                                        </div>
                                                                                                    </div>

                                                                                                @endforeach

                                                                                            @else
                                                                                                <h6 class="text-center">توصیه ای ثبت نشده</h6>
                                                                                            @endif
                                    --}}
                        </div>
                    </div>

                    <div class="absolute inset-y-0 left-0 z-10 flex items-center">
                        <button @click="swiper.slidePrev()"
                                class=" -ml-2 lg:-ml-4 flex justify-center items-center w-10 h-10 rounded-full  focus:outline-none">
                            <svg viewBox="0 0 20 20" fill="currentColor" class="chevron-left w-6 h-6">
                                <path fill-rule="evenodd"
                                      d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z"
                                      clip-rule="evenodd"></path>
                            </svg>
                        </button>
                    </div>
                </div>

            </div>

        </div>
                <div class="shadow-lg  border-2 border-yellow-500 bg-white rounded-lg mt-2">
                    <div class="flex items-center justify-between bg-green-c p-2  bg-yellow-c rounded-t-lg">
                        <h3 class="text-2xl font-bold flex-1 text-center">
                            مدیریت آفات باغ
                            <a href="{{ route('nOwner.select-piece', ['hole_id' => $hole->id]) }}" class="hover:underline hover:decoration-black">
                                {{ $piece->Name }}
                            </a>


                        </h3>
                        <img src="{{ url('img/logo_kav.png') }}" width="40" height="40" class="mr-4">
                    </div>

            <div class="w-100 text-center  my-5  px-4 py-5">
                <div  x-data="{swiper: null}"
                      x-init="swiper = new Swiper($refs.container, {
{{--                                             loop: true,--}}
                                                 slidesPerView: 1,
                                                 spaceBetween: 0,

                                                 breakpoints: {
                                                   640: {
                                                     slidesPerView: 1,
                                                     spaceBetween: 10,
                                                   },
                                                   768: {
                                                     slidesPerView: 1,
                                                     spaceBetween: 10,
                                                   },
                                                   1024: {
                                                     slidesPerView: 1,
                                                     spaceBetween: 10,
                                                   },
                                                   1400: {
                                                     slidesPerView: 1,
                                                     spaceBetween: 10,
                                                   },
                                                 },
                                               })"
                      class="relative p-4 w-full">

                    <div wire:ignore class="absolute inset-y-0 right-0 z-10 flex items-center">
                        <button wire:ignore @click="swiper.slideNext()"
                                class=" -mr-2 lg:-mr-4 flex justify-center items-center w-10 h-10 rounded-full  focus:outline-none">
                            <svg viewBox="0 0 20 20" fill="currentColor" class="chevron-right w-6 h-6">
                                <path fill-rule="evenodd"
                                      d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                      clip-rule="evenodd"></path>
                            </svg>
                        </button>
                    </div>

                    <div class="swiper-container" x-ref="container">
                        <div class="swiper-wrapper">

                            <!-- Slides -->

                            @if(isset($pests))

                                @foreach( $pests as $key=>$pest)

                                        <div class="swiper-slide ">
                                            <div class="h-full w-full  ">

                                                <p class="text-center">
                                                    آفت
                                                    {{ $pest['pest']['name'] }}
                                                    ({{$pest['possibility']*100}}%)
                                                </p>
                                                    <?php
                                                    $count_like = 0;
                                                    $data = [
                                                        'piece_id' => $piece->id,
                                                        'owner_id' => $owner->id,
                                                        'hole_id' => $piece->hole->id,
                                                    ];
                                                    $like = \App\Models\PestReport::query()
                                                        ->where('object_type', 'OWNER_REPORT_PIECE')
                                                        ->where('pest_id', $pest['pest']['id'])
                                                        ->where('object_details', json_encode($data))
                                                        ->first();
                                                    $pestReport = new App\Models\PestReport();
                                                    $count_like = $pestReport->GetLikeCount(now(), $piece['product_id'], $pest['pest']['id'], $piece);

                                                    ?>

                                                <div class="w-full px-8 flex gap-2 justify-end">
                                                    <x-tailwind-btn.link-btn
                                                            href="{{ route('nOwner.specialist-drop',) }}"
                                                            color="green"
                                                            tooltip='مشاهده آفات'
                                                            class="p-1 mr-auto border-white text-gray-500">
                                                        مشاهده
                                                    </x-tailwind-btn.link-btn>

{{--                                                    <x-tailwind-btn.btn--}}

{{--                                                            color="white"--}}
{{--                                                            tooltip='22'--}}
{{--                                                            class="p-1 mr-auto border-white text-gray-500">--}}
{{--                                                        @if($like)--}}
{{--                                                            <x-icons.new-like-done--}}
{{--                                                                    wire:click="remOwnerReport({{$like->id}})"--}}
{{--                                                                    class="w-5 h-5 text-red-600 mx-1"></x-icons.new-like-done>--}}
{{--                                                        @else--}}
{{--                                                            <x-icons.new-like--}}
{{--                                                                    wire:click="addOwnerReport({{$pest['pest']['id']}},{{$piece}})"--}}
{{--                                                                    class="w-5 h-5 text-red-600 mx-1"></x-icons.new-like>--}}
{{--                                                        @endif--}}
{{--                                                        {{$count_like}}--}}
{{--                                                    </x-tailwind-btn.btn>--}}
                                                    @if($like)
                                                        <button
                                                                wire:click="remOwnerReport({{ $like->id }})"
                                                                class="inline-flex items-center justify-center border border-green-500 bg-green-100 rounded-md font-bold text-sm text-green-500 uppercase hover:border-green-300 active:border-green-700 focus:outline-none focus:border-green-200 focus:shadow-outline-green disabled:opacity-25 transition ease-in-out duration-150 p-1 mr-2" bg-green-600 transition">
                                                        <svg class="w-4 h-4" stroke="currentColor" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false" width="1em" height="1em" style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);" preserveAspectRatio="xMidYMid meet" viewBox="0 0 1024 1024">
                                                            <path d="M512 64C264.6 64 64 264.6 64 512s200.6 448 448 448s448-200.6 448-448S759.4 64 512 64zm193.5 301.7l-210.6 292a31.8 31.8 0 0 1-51.7 0L318.5 484.9c-3.8-5.3 0-12.7 6.5-12.7h46.9c10.2 0 19.9 4.9 25.9 13.3l71.2 98.8l157.2-218c6-8.3 15.6-13.3 25.9-13.3H699c6.5 0 10.3 7.4 6.5 12.7z" fill="currentColor"></path>
                                                        </svg>
                                                            تایید
                                                        </button>
                                                    @else
                                                        <button
                                                                wire:click="addOwnerReport({{ $pest['pest']['id'] }}, {{ $piece }})"
                                                                class="inline-flex items-center justify-center border border-gray-400 bg-gray-100 rounded-md font-bold text-sm text-gray-500 uppercase hover:border-gray-600 active:border-gray-700 focus:outline-none focus:border-gray-200 focus:shadow-outline-gray disabled:opacity-25 transition ease-in-out duration-150 p-1 mr-2" bg-gray-600 transition">
                                                            <svg class="w-4 h-4" stroke="currentColor" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false" width="1em" height="1em" style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);" preserveAspectRatio="xMidYMid meet" viewBox="0 0 1024 1024">
                                                                <path d="M512 64C264.6 64 64 264.6 64 512s200.6 448 448 448s448-200.6 448-448S759.4 64 512 64zm193.5 301.7l-210.6 292a31.8 31.8 0 0 1-51.7 0L318.5 484.9c-3.8-5.3 0-12.7 6.5-12.7h46.9c10.2 0 19.9 4.9 25.9 13.3l71.2 98.8l157.2-218c6-8.3 15.6-13.3 25.9-13.3H699c6.5 0 10.3 7.4 6.5 12.7z" fill="currentColor"></path>
                                                            </svg>
                                                            تایید
                                                        </button>
                                                    @endif

                                                    <span class="ml-2">{{ $count_like }}</span>




                                                </div>


                                            </div>
                                        </div>


                                @endforeach

                            @else
                                <h3 CLASS="py-5 text-gray-900 text-center text-sm">آفتی ثبت نشده</h3>
                            @endif
                        </div>
                    </div>

                    <div wire:ignore class="absolute inset-y-0 left-0 z-10 flex items-center">
                        <button wire:ignore @click="swiper.slidePrev()"
                                class=" -ml-2 lg:-ml-4 flex justify-center items-center w-10 h-10 rounded-full  focus:outline-none">
                            <svg viewBox="0 0 20 20" fill="currentColor" class="chevron-left w-6 h-6">
                                <path fill-rule="evenodd"
                                      d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z"
                                      clip-rule="evenodd"></path>
                            </svg>
                        </button>
                    </div>
                </div>

            </div>
            <div class="w-full text-xs flex mt-2 p-4 items-center justify-center">
                <div class="">
                </div>
            </div>


        </div>



</div>
<div class="grid grid-cols-1 gap-4">
<div class="shadow-lg  border-2 border-green-500 bg-white rounded-lg mt-2">
    <div class="flex items-center justify-between bg-green-c p-2 text-white bg-green-c rounded-t-lg">
        <h3 class="text-xl font-bold flex-1 text-center">
             مدیریت باغبانی باغ
            <a href="{{ route('nOwner.select-piece', ['hole_id' => $hole->id]) }}" class="text-white hover:underline border-b-2 border-green-800">
                {{$piece->Name}}
            </a>

        </h3>
        <img src="{{ url('img/logo_kav.png') }}" width="40" height="40" class="mr-4">
    </div>





        <div class="relative mb-3 px-4 py-6">
            <div x-data="{ swiper: null }"
                 x-init="
                    swiper = new Swiper($refs.container, {
                        slidesPerView: 1,
                        spaceBetween: 10,
                        direction: 'horizontal',
                        initialSlide: document.querySelector('.current').dataset.index,
                        navigation: {
                            nextEl: '.custom-next',
                            prevEl: '.custom-prev',
                        },
                       breakpoints: {
    640: { slidesPerView: 2, spaceBetween: 10 },
    768: { slidesPerView: 3, spaceBetween: 10 },

},
                    })
                ">

                <!-- دکمه قبلی -->
                <div class="custom-prev absolute right-0 top-1/2 transform -translate-y-1/2 p-4 z-10 cursor-pointer  rounded-full ">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-width="2" d="M9 18l6-6-6-6" />
                    </svg>
                </div>

                <!-- دکمه بعدی -->
                <div class="custom-next absolute left-0 top-1/2 transform -translate-y-1/2 p-4 z-10 cursor-pointer  rounded-full ">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-width="2" d="M15 6l-6 6 6 6" />
                    </svg>
                </div>

                <div class="swiper-container h-96" x-ref="container">
                    <div class="swiper-wrapper h-96">
                        @foreach($growLevels as $index => $growLevel)
                            <div class="swiper-slide h-full flex items-center justify-center">
                                <div class="shadow-lg p-6 rounded-lg w-full h-full border-dotted border-green-300 shadow-lg relative
                                    @if($growLevel == $grow_level) current bg-green-200 @else bg-green-50 @endif"
                                     data-index="{{ $index }}">
                        <span class="absolute top-2 right-2">
                            @if($growLevel == $grow_level)
         <!-- ستاره توپر برای مرحله فعلی -->
                                <button class="w-8 h-8 rounded-full bg-yellow-400 border-2 border-green-800 text-white text-sm font-bold flex items-center justify-center shadow">
    ✓
</button>
                                <span class="block text-xs text-gray-600 mt-1 text-center">
    در این مرحله می‌باشد.
</span>
     @else
         <!-- ستاره توخالی برای سایر مراحل -->
                                <button class="w-8 h-8 rounded-full border border-yellow-400 text-yellow-400 text-sm font-bold flex items-center justify-center hover:bg-yellow-50 transition">

</button>
                                <span class="block text-xs text-green-700 mt-1 text-center">تایید مرحله فعلی</span>
     @endif


                        </span>



                                    <p class="event-date text-center text-lg  font-bold">
                                        @if($loop->index == 0)
                                            مرحله شروع
                                        @elseif($growLevel == $grow_level)
                                            مرحله فعلی
                                        @elseif($loop->index + 1 == $growLevels->count())
                                            مرحله پایان
                                        @else
                                            مرحله {{ $loop->index + 1 }}
                                        @endif
                                    </p>

                                    <div class="event-description text-center text-lg">
                                        <p class="mt-8">{{ $growLevel }}</p>

                                        @if($growLevel == $grow_level)
                                            <div class="my-2 text-right">
                                                <div class="border border-green-500 rounded-lg p-2 bg-green-50 shadow-sm">
                                                    <p class="font-bold text-xl text-green-700 mb-1 text-center">تعمیرات باغ:</p>
                                                    <ul class="list-disc p-3 text-sm text-green-600">
                                                        <li>
                                                            {{$task->title ?? 'ثبت نشده'}}
                                                        </li>
                                                    </ul>
                                                    <div class="text-left mt-4">
                                                        <a data-toggle="tooltip" title="مشاهده کامل" href="#" style="background: linear-gradient(90deg, #1DB954, #1DB954);" class="button-91 h-8 px-3 hover:shadow-lg bg-blue-500">
                                                            مشاهده کامل
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>

                                    <div class="flex justify-center">
                                                <a href="{{ route('nOwner.notes') }}"
                                                   class="inline-block bg-green-500 eleven button px-3 text-sm py-1 m-1">
                                                    ثبت تعمیرات باغبانی
                                                </a>
                                                <a href="{{ url(route('nOwner.online-learnings')) }}"
                                                   class="inline-block bg-green-500 eleven button px-3 text-sm py-1 m-1">
                                                     آموزش کشاورزی
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <!-- پایان اسلایدر Swiper -->
    </div>
</div>
</div>