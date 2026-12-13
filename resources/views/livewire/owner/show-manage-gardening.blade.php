
<div>
    @push('scripts')

    @if($abs)
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener("DOMContentLoaded", function () {


                Chart.defaults.font.family = 'Vazir';
                Chart.defaults.font.weight = 'bold';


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
                            {{--        @for($j = $count-1 ; $j > 0 ; $j--)--}}
                            {{--        {{intval($abs[0]['sumAb']*($j/$count))}},--}}

                            {{--    @endfor--}}
                            {{--],--}}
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
                            {{--        <?php $count = $counter + 1; ?>--}}
                            {{--            @for($j = 0 ; $j < $count ; $j++)--}}
                            {{--            {{intval($abs[0]['sumAb']*($j/$count))}},--}}
                            {{--        <?php $tabkhir2 = intval($abs[0]['sumAb'] * ($j / $count)); ?>--}}

                            {{--    @endfor--}}
                            {{--],--}}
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
                window.myLine = new Chart(ctx, {
                    type: 'bar',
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
                        responsive: true,
                        interaction: {
                            mode: 'index',
                            intersect: false,
                        },
                        plugins: {
                            title: {
                                display: true,
                                text: 'نمودار آبیاری و نیاز آبی {{ \App\Models\Piece::query()->find(\Kavoshgaran\Session\SessionManager::getPieceId())->Name }}',
                                font: {
                                    family: 'Vazir',
                                    size: 18,
                                    weight: 'bold'
                                }
                            },
                            legend: {
                                position: 'top',
                                labels: {
                                    font: {
                                        family: 'Vazir',
                                        size: 12
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                beginAtZero: true,
                                ticks: {
                                    font: {
                                        family: 'Vazir'
                                    }
                                }
                            },
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    font: {
                                        family: 'Vazir'
                                    }
                                }
                            }
                        }
                    }
                });

                window.myLine.getDatasetMeta(1).hidden = true;
                window.myLine.update();
            });
        </script>

    @endif
        @endpush
        <div class="shadow-lg border-2 border-blue-500 bg-white rounded-lg mt-2">
            <div class="flex items-center justify-between p-2 text-white bg-blue-c rounded-t-lg">
                <h3 class="text-2xl font-bold flex-1 text-center">
                    مدیریت آبیاری باغ
                    <a href="{{ route('nOwner.select-piece', ['hole_id' => $hole->id]) }}"
                       class="text-white hover:underline border-b-2 border-green-800">
                        {{$piece->Name}}
                    </a>
                </h3>
                <img src="{{ url('img/logo_kav.png') }}" width="40" height="40" class="mr-4">
            </div>

            <div class="lg:grid lg:grid-cols-5 gap-1 rounded-lg ">
                <!-- سمت راست - کارت‌ها -->
                <div class="col-span-2 flex flex-col space-y-3 mt-3 h-full">
                    <div class="grid grid-cols-2 gap-2 flex-1">
                        <!-- نیاز آبی -->
                        <div class="border-2 border-dotted border-blue-700 bg-white shadow-lg p-4 flex items-center justify-center">
                            <div class="text-center">
                                <div class="font-bold text-sm">نیاز آبی: {{ $water_need }}</div>
                                <div class="w-full text-sm flex mt-3 flex-wrap items-center justify-center">
                                    <a href="{{ route('nOwner.calendar-water') }}"
                                       class="inline-block bg-blue-500 text-white px-3 text-xs py-1 m-1 rounded">
                                        تقویم آبیاری
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- آب تبخیر شده -->
                        <div class="border-2 border-dotted border-blue-700 bg-white shadow-lg p-4 flex items-center justify-center">
                            <div class="text-center">
                                <div class="font-bold text-sm">
                                    آب تبخیرشده:
                                    {{ is_numeric($tabkhir) ? round($tabkhir / 1000, 1) : $tabkhir }} مترمکعب
                                </div>
                                <div class="font-bold text-gray-700 text-xs mt-2">
                                    حجم آب آبیاری شده:
                                    @if(!round($abs[0]['sumAb']/1000,1))
                                        آبیاری قبلی نامشخص
                                    @else
                                        {{ round($abs[0]['sumAb']/1000,1) }} مترمکعب
                                    @endif
                                </div>
                                <div class="w-full text-sm flex mt-3 flex-wrap items-center justify-center">
                                    <a href="{{ route('nOwner.water-management') }}"
                                       class="inline-block bg-blue-500 text-white px-3 text-xs py-1 m-1 rounded">
                                        مدیریت مصرف آب
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- نوبت قبلی -->
                        <div class="border-2 border-dotted border-blue-700 bg-white shadow-lg p-4 flex items-center justify-center">
                            <div class="text-center">
                                <div class="font-bold text-sm">
                                    نوبت آبیاری قبلی:
                                    @if($DateAbGhabli >= 0)
                                        <span>{{ abs(intval($DateAbGhabli)) }}</span> روز مانده
                                    @elseif($owner->AbNow)
                                        در حال آبیاری
                                    @elseif($DateAbGhabli < 0)
                                        <span>{{ abs(intval($DateAbGhabli)) }}</span> روز گذشته
                                    @else
                                        عدم اجرای تقویم هوشمند
                                    @endif
                                    @if(isset($abs[0]['DateAb']))
                                        <br>
                                        <p class="pt-3 text-gray-600 text-sm" style="direction: ltr;">
                                            {{ verta($abs[0]['DateAb'])->format('Y/m/d H:i') }}
                                        </p>
                                    @endif
                                </div>
                                <div class="w-full text-sm flex mt-3 flex-wrap items-center justify-center">
                                    <a href="{{ route('nOwner.water-transactions') }}"
                                       class="inline-block bg-blue-500 text-white px-3 text-xs py-1 m-1 rounded">
                                        بازار آب
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- نوبت بعدی -->
                        <div class="border-2 border-dotted border-blue-700 bg-white shadow-lg p-4 flex items-center justify-center">
                            <div class="text-center">
                                <div class="font-bold text-sm">
                                    نوبت آبیاری بعدی:
                                    @if($owner->AbNow)
                                        در حال آبیاری
                                    @elseif($remain >= 0)
                                        <span>{{ abs(intval($remain)) }}</span> روز مانده
                                    @elseif($remain < 0)
                                        <span>{{ abs(intval($remain)) }}</span> روز گذشته
                                    @else
                                        عدم اجرای تقویم هوشمند
                                    @endif
                                    @if(isset($abs[1]['DateAb']))
                                        <br>
                                        <p class="pt-3 text-gray-600 text-sm" style="direction: ltr;">
                                            {{ verta($abs[1]['DateAb'])->format('Y/m/d H:i') }}
                                        </p>
                                    @endif
                                </div>
                                <div class="w-full text-sm flex mt-3 flex-wrap items-center justify-center">
                                    <a href="{{ route('nOwner.division_ab') }}"
                                       class="inline-block bg-blue-500 text-white px-3 text-xs py-1 m-1 rounded">
                                        تخصیص حق آبه
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- سمت چپ - نمودار -->
                <div class="col-span-3 mt-3 h-full">
                    <div class="border-2 border-dotted border-blue-700 bg-white shadow-lg p-3 h-full flex items-center justify-center">
                        @if($abs)
                            <div style="width: 95%;" wire:ignore>
                                <canvas wire:ignore style="width: 90%; height: 80vh;" id="bar-chart"></canvas>
                            </div>
                        @else
                            <h6 class="text-center my-auto text-lg text-pink-600">
                                متاسفانه اطلاعات مربوط به نمودار آبیاری دردسترس نمی‌باشد.
                            </h6>
                        @endif
                    </div>
                </div>
            </div>

        </div>
