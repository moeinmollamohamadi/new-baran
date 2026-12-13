<div>

    @push('head')
        <script src="{{ url('persian-datepicker/jquery-3.6.0.min.js') }}"></script>
        <script src="{{ url('persian-datepicker/persian-date.min.js') }}"></script>
        <script src="{{ url('persian-datepicker/persian-datepicker.min.js') }}"></script>
        <link rel="stylesheet" href="{{ url('persian-datepicker/persian-datepicker.min.css') }}">
    @endpush


    <x-tailwind-tab.tab class="mt-4">

        <x-tailwind-tab.bar>
            <x-tailwind-tab.button index="2">تقاضای آب</x-tailwind-tab.button>
            <x-tailwind-tab.button index="1">عرضه آب</x-tailwind-tab.button>


        </x-tailwind-tab.bar>

        <x-tailwind-tab.contents>

            <x-tailwind-tab.content index="1">
                <div class="w-full  text-right px-3 py-5 shadow rounded-md bg-white border">
                    <div class="{{--lg:grid lg:grid-cols-2 gap-4 --}}">

                        @foreach($ab_histories as $ab)
                            <div class="mt-4">
                                <div class="flex flex-wrap">
                                    <x-tailwind-list.item class="">


                                        {{--
                                                                <x-slot name="rslot">
                                                                    <div class="w-full flex-column">
                                                                        <x-icons.water  class="w-14 h-14 text-blue-800" />
                                                                    </div>
                                                                </x-slot>
                                        --}}


                                        <x-slot name="badges">
                                            @if( $ab->hasDivisionedPieces() == false )
                                                <x-tailwind-badge.badge class="m-1 p-1" color="pink">
                                                    تقسیم بندی انجام نشده
                                                </x-tailwind-badge.badge>
                                            @elseif($ab->abPiece(\Kavoshgaran\Session\SessionManager::getPieceId()) == false)
                                                <x-tailwind-badge.badge class="m-1 p-1" color="pink">
                                                    برای این قطعه آبی تقسیم بندی نشده
                                                </x-tailwind-badge.badge>
                                            @elseif( $ab->recived_ab == 0)
                                                <x-tailwind-badge.badge class="m-1 p-1" color="pink">
                                                    آب دریافت نشده
                                                </x-tailwind-badge.badge>
                                            @else
                                                <x-tailwind-badge.badge class="m-1 p-1" color="green">
                                                    آب تقسیم بندی شده است
                                                </x-tailwind-badge.badge>

                                            @endif

                                            <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                                                ساعت شروع
                                                :
                                                {{ verta($ab->Updated_at)->format('H:i') }}
                                            </x-tailwind-badge.badge>

                                            <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                                                مدت زمان آبیاری
                                                :
                                                {{ $HourSum }}
                                                ساعت
                                            </x-tailwind-badge.badge>

                                        </x-slot>


                                        {{--
                                                                <x-slot name="status">

                                                                    <x-tailwind-status.status color="blue">

                                                                        آخرین بروز رسانی:
                                                                        <p style="direction: ltr;display: inline-block;">
                                                                            {{ verta($ab->Updated_at)->format('Y/m/d H:i') }}
                                                                        </p>

                                                                    </x-tailwind-status.status>

                                                                </x-slot>
                                        --}}

                                        <x-slot name="title">

                                            دوره
                                            آبیاری
                                            {{$ab->getDate()}}

                                        </x-slot>

                                        <x-tailwind-modal.javascript-modal id="view-modal-{{ $ab->id }}"
                                                                           class="h-100 w-4/5 lg:w-6/7 m-4">
                                            @if( $ab->hasDivisionedPieces() != false && $ab->abPiece(\Kavoshgaran\Session\SessionManager::getPieceId()) != false &&$ab->recived_ab != 0)

                                                <div style="width: 100%;" wire:ignore>
                                                    <canvas wire:ignore
                                                            style="width: 100%; height: 70vh;min-height: 70vh;max-height: 70vh;"
                                                            id="bar-chart{{ $ab->id }}"
                                                            class="chartjs-render-monitor"></canvas>
                                                </div>

                                            @endif

                                            <div class="flex justify-center my-2">
                                                <button class="inline text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                                                        @click="hideModal('view-modal-{{ $ab->id }}')">بستن
                                                </button>
                                            </div>
                                        </x-tailwind-modal.javascript-modal>
                                        {{--
                                                                <x-tailwind-modal.javascript-modal id="Division-modal-{{ $ab->id }}" class="h-100 w-4/5 lg:w-6/7 m-4">

                                                                        <div class="flex justify-center my-2">
                                                                            <button class="inline text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                                                                                    @click="hideModal('Division-modal-{{ $ab->id }}')">بستن
                                                                            </button>
                                                                        </div>
                                                                </x-tailwind-modal.javascript-modal>
                                        --}}

                                        <x-slot name="buttons">
                                            @if( $ab->hasDivisionedPieces() != false && $ab->abPiece(\Kavoshgaran\Session\SessionManager::getPieceId()) != false &&$ab->recived_ab != 0)
                                                <x-tailwind-btn.btn
                                                        color="blue"
                                                        x-on:click="showModal('view-modal-{{ $ab->id }}')"
                                                        class="p-1 mr-auto">
                                                    <x-icons.view class="w-4 h-4"></x-icons.view>
                                                </x-tailwind-btn.btn>
                                                {{--
                                                                            @else
                                                                                <x-tailwind-btn.btn
                                                                                    color="green"
                                                                                    x-on:click="showModal('Division-modal-{{ $ab->id }}')"
                                                                                    class="p-1 mr-auto">
                                                                                    <x-icons.plus class="w-4 h-4"></x-icons.plus>
                                                                                </x-tailwind-btn.btn>
                                                --}}

                                            @endif


                                        </x-slot>


                                    </x-tailwind-list.item>

                                </div>
                            </div>
                        @endforeach

                        <div class="mt-4">{{ $ab_histories->links() }}</div>

                    </div>
                </div>
            </x-tailwind-tab.content>

            <x-tailwind-tab.content index="2">
                <div class="w-full  text-right px-3 py-5 shadow rounded-md bg-white border">
                    <div class="mt-2">
                        <div class="flex flex-wrap ">
                            <x-tailwind-list.item class="">


                                <x-slot name="rslot">
                                    <div class="w-full flex-column">
                                        <x-icons.hole class="w-14 h-14"></x-icons.hole>
                                        {{--
                                                                <svg class="w-14 h-14" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" focusable="false" width="1em" height="1em" style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);" preserveAspectRatio="xMidYMid meet" viewBox="0 0 64 64"><g fill="#83bf4f"><ellipse cx="17.8" cy="38.3" rx="15.8" ry="15.2"/><ellipse cx="17.8" cy="21.4" rx="15" ry="14.4"/><ellipse cx="34.2" cy="16.9" rx="15.5" ry="14.9"/><ellipse cx="49" cy="28.5" rx="13" ry="12.5"/><ellipse cx="39.5" cy="40.2" rx="13" ry="12.5"/></g><g fill="#947151"><path d="M28.9 64c.3-4-.3-8.2-.9-12.6c-.6-4.4-1.4-8.9-1.4-13.5c-.1-4.6.5-9.3 2.1-13.6c1.5-4.3 3.8-8.2 6.5-11.7c-2.3 3.8-4 7.9-4.9 12.2c-.9 4.2-.9 8.6-.3 12.8c.6 4.2 1.8 8.4 3.1 12.7c1.2 4.3 2.5 8.8 2.8 13.7h-7"/><path d="M28.4 36.2c2 .2 4.2.1 6.3-.1c2.1-.2 4.2-.7 6.2-1.4s3.9-1.7 5.6-3c1.7-1.3 3.2-2.9 4.3-4.8c-1 1.9-2.3 3.7-4 5.2c-1.6 1.5-3.5 2.6-5.6 3.5c-2 .9-4.2 1.5-6.3 2c-2.2.4-4.4.7-6.7.6l.2-2"/><path d="M27.8 34.8c-1.5-.9-2.8-1.9-4-2.9c-1.2-1.1-2.4-2.3-3.4-3.5c-2-2.6-3.5-5.7-3.7-8.9c.5 3.2 2.3 6 4.5 8.2c1.1 1.1 2.3 2.1 3.6 3c1.3.9 2.7 1.7 4 2.3l-1 1.8"/><path d="M29.4 46.2c-1.7-.1-3.3-.4-4.9-.8c-1.6-.4-3.1-1-4.6-1.8c-2.9-1.6-5.4-3.9-6.9-6.8c1.8 2.7 4.4 4.7 7.3 5.8c1.4.6 3 1 4.5 1.3c1.5.3 3.1.4 4.6.3v2"/></g><g fill="#75a843"><path d="M9.8 41.9c0 2.2-1.8 4-1.8 4s-1.8-1.8-1.8-4s1.8-4 1.8-4s1.8 1.8 1.8 4"/><path d="M56.1 33.3c0 2.2-1.8 4-1.8 4s-1.8-1.8-1.8-4s1.8-4 1.8-4s1.8 1.8 1.8 4"/><path d="M14.8 47c0 2.2-1.8 4-1.8 4s-1.8-1.8-1.8-4s1.8-4 1.8-4s1.8 1.8 1.8 4"/><path d="M9.8 20.9c0 2.2-1.8 4-1.8 4s-1.8-1.8-1.8-4s1.8-4 1.8-4s1.8 1.8 1.8 4"/><path d="M14.8 15.1c0 2.2-1.8 4-1.8 4s-1.8-1.8-1.8-4s1.8-4 1.8-4s1.8 1.8 1.8 4"/><path d="M40.5 18c0 2.2-1.8 4-1.8 4S37 20.2 37 18s1.8-4 1.8-4s1.7 1.8 1.7 4"/><path d="M45.5 12.6c0 2.2-1.8 4-1.8 4s-1.8-1.8-1.8-4s1.8-4 1.8-4s1.8 1.8 1.8 4"/><path d="M22.2 35.8c0 2.2-1.8 4-1.8 4s-1.8-1.8-1.8-4s1.8-4 1.8-4s1.8 1.8 1.8 4"/><path d="M16.6 30.7c0 2.2-1.8 4-1.8 4s-1.8-1.8-1.8-4s1.8-4 1.8-4s1.8 1.8 1.8 4"/><path d="M26.1 20.9c0 2.2-1.8 4-1.8 4s-1.8-1.8-1.8-4s1.8-4 1.8-4s1.8 1.8 1.8 4"/><path d="M30 14c0 2.2-1.8 4-1.8 4s-1.8-1.8-1.8-4s1.8-4 1.8-4s1.8 1.8 1.8 4"/><path d="M35.4 30.7c0 2.2-1.8 4-1.8 4s-1.8-1.8-1.8-4s1.8-4 1.8-4s1.8 1.8 1.8 4"/><path d="M49 39.8c0 2.2-1.8 4-1.8 4s-1.8-1.8-1.8-4s1.8-4 1.8-4s1.8 1.8 1.8 4"/><path d="M45.5 23.1c0 2.2-1.8 4-1.8 4s-1.8-1.8-1.8-4s1.8-4 1.8-4s1.8 1.8 1.8 4"/><path d="M39.5 43c0 2.2-1.8 4-1.8 4s-1.8-1.8-1.8-4s1.8-4 1.8-4s1.8 1.8 1.8 4"/><path d="M44.2 47.5c0 2.2-1.8 4-1.8 4s-1.8-1.8-1.8-4s1.8-4 1.8-4s1.8 1.8 1.8 4"/></g><rect x="0" y="0" width="64" height="64" fill="rgba(0, 0, 0, 0)" /></svg>
                                        --}}
                                    </div>
                                </x-slot>

                                <x-slot name="status">

                                    <x-tailwind-status.status color="green">

                                        آخرین بروز رسانی:
                                        <p style="direction: ltr;display: inline-block;">

                                            {{ verta($HoleAtribs['updated_at'])->format('Y/m/d H:i') }}
                                        </p>

                                    </x-tailwind-status.status>


                                </x-slot>

                                <x-slot name="title">
                                    چاه
                                    {{ $HoleAtribs->Name }}

                                </x-slot>


                                <x-slot name="badges">

                                    {{--
                                                        <x-tailwind-badge.badge class="m-1 p-1" color="red">
                                    --}}
                                    {{--
                                                            <x-icons.water class="w-4 h-4 mx-2"/>
                                    --}}{{--

                                                            PH
                                                            آب چاه:
                                                            {{$HoleAtribs['PH']}}
                                                        </x-tailwind-badge.badge>
                                    --}}
                                    <x-tailwind-badge.badge class="m-1 p-1" color="gray">
                                        {{--
                                                                <x-icons.hole class="w-4 h-4 mx-2"/>
                                        --}}
                                        عمق چاه :

                                        {{$HoleAtribs['HoleDepth']}}
                                        متر
                                    </x-tailwind-badge.badge>
                                    <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                                        {{--
                                                                <x-icons.weather icon="temperature" class="w-4 h-4 mx-2"/>
                                        --}}
                                        سطح آب چاه :
                                        {{$HoleAtribs['WaterLvl']}}
                                    </x-tailwind-badge.badge>

                                    <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                                        {{--
                                                                <x-icons.weather icon="temperature" class="w-4 h-4 mx-2"/>
                                        --}}
                                        EC شوری
                                        آب چاه:
                                        {{$HoleAtribs['Quality']}}
                                    </x-tailwind-badge.badge>
                                    @php($ec=\App\Models\WaterTest::query()->where('ec',$HoleAtribs['Quality'])->first())


                                    @if($ec)
                                    <x-tailwind-badge.badge class="m-1 p-1" color="green">
                                        {{--
                                                                <x-icons.weather icon="temperature" class="w-4 h-4 mx-2"/>
                                        --}}
                                        تاریخ بروزرسانی
                                        EC
                                        :
                                        <span>
                                            {{verta($ec->create_at)->format('Y/m/d')}}
                                        </span>
                                    </x-tailwind-badge.badge>
                                    @endif

                                </x-slot>

                            </x-tailwind-list.item>

                        </div>
                    </div>
                </div>
            </x-tailwind-tab.content>


        </x-tailwind-tab.contents>
    </x-tailwind-tab.tab>


</div>
@push('scripts')
    <script src="{{ url('js/Chart.bundle.min.js') }}"></script>
    <script>
        @foreach($ab_histories as $ab_history)

        @php( $ab = $ab_history->abPiece(\Kavoshgaran\Session\SessionManager::getPieceId()) )


        @if($ab)
            <?php
            $dore = [];
            $dayTest = explode(' ', $ab_history->Created_at)[0];$day = explode('-', $dayTest);
            $now = now();
            $abDate = \Carbon\Carbon::createFromDate($day[0], $day[1], $day[2]);
            $pieceAbArray = [];
            $index = 0;
            while (true) {
                $index++;
                $nextDore = $abDate->addDays(5);
                if ($now->gt($nextDore) == true) {

                    array_push($pieceAbArray, $nextDore);
                } else {
                    break;
                }
                if ($index > 5) {
                    break;
                }
            }
            $dore = [
                'id' => $ab->id,
                'start' => $ab_history->Created_at,
                'sumHour' => $ab->sumHour,
                'pieceAbSumAb' => $ab->sumAb,
                'pieceAbArray' => $pieceAbArray,
                'pieceAbDate' => $ab_history->Created_at,
            ]
            ?>


        document.addEventListener("DOMContentLoaded", function () {

            Chart.defaults.global.defaultFontFamily = 'Vazir';
            Chart.defaults.global.defaultFontStyle = 'bold';

            let chart_datasets = [];


            @php($pieceAbSumAb = $dore['pieceAbSumAb'])


                <?php
                $d = explode(' ', $dore['start'])[0];$day = explode('-', $d);
                $now = Hekmatinasser\Verta\Facades\Verta::now();

                $abDate = Hekmatinasser\Verta\Facades\Verta::createDate($day[0], $day[1], $day[2]);
                $nextDore = $abDate;
                $i = 0;
                $counter = 0;

                while ($now->gt($nextDore) == true && $i < 26) {
                    $i += 5;
                    $counter++;
                }
                ?>


            chart_datasets.push({
                label: "حجم آبدهی اولیه",
                //static data
                // data: [750],
                data: [{{$pieceAbSumAb}}, 1],
                borderColor: "rgba(0,255,0,0.3)",
                borderWidth: "0",
                backgroundColor: "rgba(0,255,0,0.3)",
            });

            chart_datasets.push({
                label: "آب باقی مانده در زمین",
                //static data
                // data: [0, 500, 300, 200, 0 ],
                data: [,
                    @for($j = $counter ; $j > 0 ; $j--)

                            @if($j == $counter-0)
                            {{intval($pieceAbSumAb*(4/5))}},
                    @elseif($j == $counter-1)
                            {{intval($pieceAbSumAb*(3/5))}},
                    @elseif($j == $counter-2)
                            {{intval($pieceAbSumAb*(2/5))}},
                    @elseif($j == $counter-3)
                            {{intval($pieceAbSumAb*(1/5))}},
                    @elseif($j == $counter-4)
                        0,
                    @else
                        0,
                    @endif

                    @endfor
                ],
                borderColor: "rgba(0, 123, 255, 0.9)",
                borderWidth: "0",
                backgroundColor: "rgba(0, 123, 255, 0.5)",
            });

            chart_datasets.push({
                label: "آب تبخیر شده",
                //static data
                // data: [0, 200, 300, 500, 750],
                data: [,
                    @for($j = $counter ; $j > 0 ; $j--)

                            @if($j == $counter-0)
                            {{intval($pieceAbSumAb*(1/5))}},
                    @elseif($j == $counter-1)
                            {{intval($pieceAbSumAb*(2/5))}},
                    @elseif($j == $counter-2)
                            {{intval($pieceAbSumAb*(3/5))}},
                    @elseif($j == $counter-3)
                            {{intval($pieceAbSumAb*(4/5))}},
                    @elseif($j == $counter-4)
                            {{$pieceAbSumAb}},
                    @else
                            {{$pieceAbSumAb}},
                    @endif

                    @endfor
                ],
                borderColor: "rgba(0,0,0,0.09)",
                borderWidth: "0",
                backgroundColor: "rgba(0,0,0,0.07)",
            });


            let ctx = document.getElementById('bar-chart{{$ab_history['id']}}').getContext('2d');
            window.myLine = Chart.Bar(ctx, {
                data: {
                    labels: [

                        "{{verta($dore['start'])->format('Y/m/d')}}",

                            <?php
                            $d = explode(' ', $dore['start'])[0];$day = explode('-', $d);
                            $now = Hekmatinasser\Verta\Facades\Verta::now();

                            $abDate = Hekmatinasser\Verta\Facades\Verta::createDate($day[0], $day[1], $day[2]);
                            $nextDore = $abDate;
                            $i = 0;
                            $counter = 0;

                        while ($now->gt($nextDore) == true && $i < 26){
                            $i += 5;
                            $counter++;
                            ?>

                            " {{$nextDore->addDays(5)->format('Y/m/d')}} ",
                        <?php } ?>
                    ],
                    datasets: chart_datasets,
                },

                options: {
                    legend: {
                        position: 'top',
                        labels: {}

                    },
                    title: {
                        display: true,
                        text: 'نمودار آبیاری و نیاز آبی',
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
                    }
                }
            });
        });


        @endif

        @endforeach


    </script>
@endpush
