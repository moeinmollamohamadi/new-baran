<div>

    @push('head')
        <script src="{{ url('persian-datepicker/jquery-3.6.0.min.js') }}"></script>
        <script src="{{ url('persian-datepicker/persian-date.min.js') }}"></script>
        <script src="{{ url('persian-datepicker/persian-datepicker.min.js') }}"></script>
        <link rel="stylesheet" href="{{ url('persian-datepicker/persian-datepicker.min.css') }}">
    @endpush
    @push('scripts')
        <script>
            $(document).ready(function () {
                $("#date").pDatepicker({
                    format: 'YYYY/MM/DD',
                    initialValueType: 'gregorian',
                    onSelect: function (unix) {
                        // livewire.emit('setDate', String(unix));
                        window.location = '{{ route('nOwner.report') }}?date=' + (new persianDate(unix)).toCalendar('gregorian').format('YYYY');
                    },
                });
            });
        </script>
    @endpush
    <x-select-piece-owner></x-select-piece-owner>

    {{--
            <x-select-box model="year" class="mt-4">
                <x-slot name="options">
                    @php($count=$year-5)
                    @for($i=$year;$i>$year-5;$i--)
                        <a href="{{url('/owner/report',['year'=>$i])}}">
                        <option value="{{ $i }}">

                                سال
                                {{$i}}

                        </option>
                        </a>
                    @endfor
                </x-slot>
            </x-select-box>
    --}}

    @php($emsal = verta()->year)
    @php($y1=$emsal-1)
    @php($y2=$emsal-2)
    @php($y3=$emsal-3)
    @php($y4=$emsal-4)

    <x-tailwind-tab.tab class="mt-4">

        <x-tailwind-tab.bar>

            <x-tailwind-tab.back-link url="{{ route('nOwner.piece') }}"/>
            <x-tailwind-tab.button index="1">گزارش دما سالانه</x-tailwind-tab.button>
            <x-tailwind-tab.button index="2">نیاز گرمایی/سرمایی سالانه</x-tailwind-tab.button>
            <x-tailwind-tab.button index="3">گزارش نیاز سرمایی ماهانه</x-tailwind-tab.button>
            <x-tailwind-tab.button index="4">گزارش نیاز گرمایی ماهانه</x-tailwind-tab.button>

            {{--
                        <x-tailwind-tab.button index="3">نمودار رشد</x-tailwind-tab.button>
            --}}

        </x-tailwind-tab.bar>

        <x-tailwind-tab.contents>

            <x-tailwind-tab.content index="1">
                {{--
                                <x-select-box model="year" class="my-4">
                                    <x-slot name="options">
                                        @for($i=Hekmatinasser\Verta\Verta::instance()->year;$i>Hekmatinasser\Verta\Verta::instance()->year-4;$i--)
                                            <option value="{{ $i }}">

                                                سال
                                                {{$i}}

                                            </option>
                                        @endfor
                                    </x-slot>
                                </x-select-box>
                --}}

                <div class="w-full  text-right px-3 py-5 shadow rounded-md bg-white border">


                    <div class="w-full">
                        <canvas wire:ignore class="text-xs w-full" style="height:70vh;" id="ChartTemp"></canvas>
                    </div>

                </div>
                <x-tailwind-list.list>

                    @for($i=$emsal;$i>=1397;$i--)
                        <x-tailwind-list.item>

                            <x-slot name="title">
                                سال
                                {{$i}}

                            </x-slot>

                            <div class="grid xl:grid-cols-3 xl:gap-4">
                                <div class="text-sm text-blue-600 p-3 mt-2  rounded-lg border border-blue-600">


                                    مجموع دمای زیر صفر:

                                    <p style="direction: ltr;display: inline-block;">
                                        {{ App\Repository\TempRepository::getSumTempZirSefrInHour( \Kavoshgaran\Session\SessionManager::getHoleId() , verta()->createJalaliDate($i,7,1)->datetime() ,verta()->createJalaliDate($i+1,1,1)->datetime()) }}

                                    </p>

                                    ساعت
                                </div>
                                <div class="text-sm text-yellow-600 p-3 mt-2 rounded-lg border border-yellow-600">

                                    مجموع دمای صفرتا7:

                                    <p style="direction: ltr;display: inline-block;">
                                        {{ App\Repository\TempRepository::getSumTempSefrTaHaftInHour( \Kavoshgaran\Session\SessionManager::getHoleId() , verta()->createJalaliDate($i,8,10)->datetime() ,verta()->createJalaliDate($i+1,1,1)->datetime()) }}
                                    </p>

                                    ساعت
                                </div>
                                <div class="text-sm text-red-600 p-3 mt-2 rounded-lg border border-red-600">


                                    مجموع دمای بالای 37:

                                    <p style="direction: ltr;display: inline-block;">
                                        {{ App\Repository\TempRepository::getSumTempHighInHour( \Kavoshgaran\Session\SessionManager::getHoleId() , verta()->createJalaliDate($i,1,1)->datetime() ,verta()->createJalaliDate($i+1,7,1)->datetime()) }}

                                    </p>

                                    ساعت
                                </div>
                            </div>

                        </x-tailwind-list.item>
                    @endfor

                </x-tailwind-list.list>

            </x-tailwind-tab.content>
            <x-tailwind-tab.content index="3">
                {{--
                                <x-select-box model="year" class="my-4">
                                    <x-slot name="options">
                                        @for($i=Hekmatinasser\Verta\Verta::instance()->year;$i>Hekmatinasser\Verta\Verta::instance()->year-4;$i--)
                                            <option value="{{ $i }}">

                                                سال
                                                {{$i}}

                                            </option>
                                        @endfor
                                    </x-slot>
                                </x-select-box>
                --}}

                <div class="w-full  text-right px-3 py-5 shadow rounded-md bg-white border">


                    <div class="w-full">
                        <canvas wire:ignore class="text-xs w-full" style="height:70vh;"
                                id="NiyazsarmaChartMonts"></canvas>
                    </div>

                </div>

            </x-tailwind-tab.content>
            <x-tailwind-tab.content index="4">
                {{--
                                <x-select-box model="year" class="my-4">
                                    <x-slot name="options">
                                        @for($i=Hekmatinasser\Verta\Verta::instance()->year;$i>Hekmatinasser\Verta\Verta::instance()->year-4;$i--)
                                            <option value="{{ $i }}">

                                                سال
                                                {{$i}}

                                            </option>
                                        @endfor
                                    </x-slot>
                                </x-select-box>
                --}}

                <div class="w-full  text-right px-3 py-5 shadow rounded-md bg-white border">


                    <div class="w-full">
                        <canvas wire:ignore class="text-xs w-full" style="height:70vh;"
                                id="NiyazgarmaChartMonts"></canvas>
                    </div>

                </div>

            </x-tailwind-tab.content>

            {{--
                        <x-tailwind-tab.content index="3">
                            <div class="w-full  text-right px-3 py-5 shadow rounded-md bg-white border">
                                <div class="w-full" wire:ignore>
                                    <canvas class="mt-2 " id="myChart"></canvas>
                                </div>
                                <div>
                                    <h3 class="text-center my-4 text-xl font-bold text-green-600">
                                        «
                                        رویداد ها
                                        »
                                    </h3>
                                    <x-tailwind-list.list>
                                        @foreach($levels as $level)
                                            <x-tailwind-list.item >


                                                <x-slot name="title">
                                                    {{ $level['level'] }}
                                                </x-slot>


                                                <x-slot name="badges">
                                                    <x-tailwind-badge.badge class="m-1 p-1" color="pink">

                                                        {{$level['date']}}
                                                    </x-tailwind-badge.badge>
                                                </x-slot>


                                            </x-tailwind-list.item>
                                        @endforeach
                                    </x-tailwind-list.list>
                                </div>
                            </div>

                        </x-tailwind-tab.content>
            --}}

            <x-tailwind-tab.content index="2">

                <div class="w-full  text-right px-3 py-5 shadow rounded-md bg-white border">
                    <div class="w-full text-xs">
                        <canvas wire:ignore class="text-xs w-full" style="height:70vh;" id="NiyazChart"></canvas>
                    </div>

                    <x-tailwind-list.list>
                        <x-tailwind-list.item class="mt-2 border-none shadow-none">

                            <x-slot name="title">
                            </x-slot>

                            <div class="grid xl:grid-cols-2 xl:gap-4">
                                <div class="text-sm text-blue-600 p-3 mt-2  rounded-lg border border-blue-600">


                                    نیاز سرمایی باغ:

                                    <p style="direction: ltr;display: inline-block;">

                                        @if(isset($piece->product['coolNeed']))
                                            {{$piece->product['coolNeed']}}
                                        @else
                                            ثبت نشده
                                        @endif


                                    </p>
                                    ساعت

                                </div>
                                <div class="text-sm text-red-600 p-3 mt-2  rounded-lg border border-red-600">


                                    نیازگرمایی باغ:

                                    <p style="direction: ltr;display: inline-block;">

                                        @if(isset($piece->product['heat_need']))
                                            {{$piece->product['heat_need']}}
                                        @else
                                            ثبت نشده
                                        @endif
                                    </p>
                                    ساعت

                                </div>
                            </div>

                        </x-tailwind-list.item>

                        <x-tailwind-list.item class="mt-2 border-none shadow-none">

                            <x-slot name="title">
                                سال
                                {{Hekmatinasser\Verta\Verta::instance()->year}}

                            </x-slot>

                            <div class="grid xl:grid-cols-2 xl:gap-4">
                                <div class="text-sm text-blue-600 p-3 mt-2  rounded-lg border border-blue-600">


                                    نیاز سرمایی تامین شده:

                                    <p style="direction: ltr;display: inline-block;">
                                        @if (isNimeAvvalSaleJalali())
                                                <?php
                                                $date1 = 0;
                                                $date2 = 0;
                                                ?>
                                        @else

                                                <?php
                                                $date1 = \Hekmatinasser\Verta\Verta::createJalaliDate(Hekmatinasser\Verta\Verta::instance()->year, 8, 8)->datetime();
                                                $date2 = \Hekmatinasser\Verta\Verta::createJalaliDate(Hekmatinasser\Verta\Verta::instance()->year, 12, 25)->datetime();
                                                ?>
                                        @endif
                                        @php($NiazSarmaie=\App\Repository\TempRepository::getSumTempNiazSarmaieInHour(\Kavoshgaran\Session\SessionManager::getHoleId(), $date1, $date2))
                                        <?php
                                        $darsad = $piece ? ($NiazSarmaie / $piece->product['coolNeed']) * 100 : '0';
                                        ?>

                                        @if($darsad > 100)
                                            100
                                        @else
                                            {{round($darsad,3)}}
                                        @endif


                                    </p>
                                    درصد

                                </div>
                                <div class="text-sm text-red-600 p-3 mt-2  rounded-lg border border-red-600">


                                    نیاز گرمایی تامین شده:

                                    <p style="direction: ltr;display: inline-block;">
                                        @php($Niaz=\App\Repository\TempRepository::getSumTempHighInHour(\Kavoshgaran\Session\SessionManager::getHoleId(), \Hekmatinasser\Verta\Verta::createJalaliDate(Hekmatinasser\Verta\Verta::instance()->year,1,15)->datetime(), Hekmatinasser\Verta\Verta::createJalaliDate(Hekmatinasser\Verta\Verta::instance()->year + 1,7,1)->datetime()))
                                        <?php
                                        $darsad = $piece ? ($Niaz / $piece->product['heat_need']) * 100 : 0;
                                        ?>

                                        @if($darsad > 100)
                                            100
                                        @else
                                            {{round($darsad,3)}}
                                        @endif
                                    </p>
                                    درصد

                                </div>
                            </div>

                        </x-tailwind-list.item>
                        <x-tailwind-list.item class="mt-2 border-none shadow-none">

                            <x-slot name="title">
                                سال
                                {{$y1}}

                            </x-slot>

                            <div class="grid xl:grid-cols-2 xl:gap-4">
                                <div class="text-sm text-blue-600 p-3 mt-2  rounded-lg border border-blue-600">


                                    نیاز سرمایی تامین شده:

                                    <p style="direction: ltr;display: inline-block;">
                                        <?php
                                        $date1 = \Hekmatinasser\Verta\Verta::createJalaliDate($y1, 8, 8)->datetime();
                                        $date2 = \Hekmatinasser\Verta\Verta::createJalaliDate($y1, 12, 25)->datetime();
                                        ?>
                                        @php($NiazSarmaie=\App\Repository\TempRepository::getSumTempNiazSarmaieInHour(\Kavoshgaran\Session\SessionManager::getHoleId(), $date1, $date2))
                                        <?php
                                        $darsad = $piece ? ($NiazSarmaie / $piece->product['coolNeed']) * 100 : '0';

                                        ?>

                                        @if($darsad > 100)
                                            100
                                        @else
                                            {{round($darsad,3)}}
                                        @endif


                                    </p>
                                    درصد

                                </div>
                                <div class="text-sm text-red-600 p-3 mt-2  rounded-lg border border-red-600">


                                    نیاز گرمایی تامین شده:

                                    <p style="direction: ltr;display: inline-block;">
                                        @php($Niaz=\App\Repository\TempRepository::getSumTempHighInHour(\Kavoshgaran\Session\SessionManager::getHoleId(), \Hekmatinasser\Verta\Verta::createJalaliDate($y2,1,15)->datetime(), Hekmatinasser\Verta\Verta::createJalaliDate($y1,7,1)->datetime()))
                                        <?php
                                        $darsad = $piece ? ($Niaz / $piece->product['heat_need']) * 100 : 0;
                                        ?>

                                        @if($darsad > 100)
                                            100
                                        @else
                                            {{round($darsad,3)}}
                                        @endif
                                    </p>
                                    درصد

                                </div>
                            </div>

                        </x-tailwind-list.item>
                        <x-tailwind-list.item class="mt-2 border-none shadow-none">

                            <x-slot name="title">
                                سال
                                {{$y2}}

                            </x-slot>

                            <div class="grid xl:grid-cols-2 xl:gap-4">
                                <div class="text-sm text-blue-600 p-3 mt-2  rounded-lg border border-blue-600">


                                    نیاز سرمایی تامین شده:

                                    <p style="direction: ltr;display: inline-block;">
                                        <?php
                                        $date1 = \Hekmatinasser\Verta\Verta::createJalaliDate($y2, 8, 8)->datetime();
                                        $date2 = \Hekmatinasser\Verta\Verta::createJalaliDate($y2, 12, 25)->datetime();
                                        ?>
                                        @php($NiazSarmaie=\App\Repository\TempRepository::getSumTempNiazSarmaieInHour(\Kavoshgaran\Session\SessionManager::getHoleId(), $date1, $date2))
                                        <?php
                                        $darsad = $piece ? ($NiazSarmaie / $piece->product['coolNeed']) * 100 : 0;
                                        ?>

                                        @if($darsad > 100)
                                            100
                                        @else
                                            {{round($darsad,3)}}
                                        @endif


                                    </p>
                                    درصد

                                </div>
                                <div class="text-sm text-red-600 p-3 mt-2  rounded-lg border border-red-600">


                                    نیاز گرمایی تامین شده:

                                    <p style="direction: ltr;display: inline-block;">
                                        @php($Niaz=\App\Repository\TempRepository::getSumTempHighInHour(\Kavoshgaran\Session\SessionManager::getHoleId(), \Hekmatinasser\Verta\Verta::createJalaliDate($y3,1,15)->datetime(), Hekmatinasser\Verta\Verta::createJalaliDate($y2,7,1)->datetime()))
                                        <?php
                                        $darsad = $piece ? ($Niaz / $piece->product['heat_need']) * 100 : 0;
                                        ?>

                                        @if($darsad > 100)
                                            100
                                        @else
                                            {{round($darsad,3)}}
                                        @endif
                                    </p>
                                    درصد

                                </div>
                            </div>

                        </x-tailwind-list.item>
                        <x-tailwind-list.item class="mt-2 border-none shadow-none">

                            <x-slot name="title">
                                سال
                                {{$y3}}

                            </x-slot>

                            <div class="grid xl:grid-cols-2 xl:gap-4">
                                <div class="text-sm text-blue-600 p-3 mt-2  rounded-lg border border-blue-600">


                                    نیاز سرمایی تامین شده:

                                    <p style="direction: ltr;display: inline-block;">
                                        <?php
                                        $date1 = \Hekmatinasser\Verta\Verta::createJalaliDate($y3, 8, 8)->datetime();
                                        $date2 = \Hekmatinasser\Verta\Verta::createJalaliDate($y3, 12, 25)->datetime();
                                        ?>
                                        @php($NiazSarmaie=\App\Repository\TempRepository::getSumTempNiazSarmaieInHour(\Kavoshgaran\Session\SessionManager::getHoleId(), $date1, $date2))
                                        <?php
                                        $darsad = $piece ? ($NiazSarmaie / $piece->product['coolNeed']) * 100 : 0;
                                        ?>

                                        @if($darsad > 100)
                                            100
                                        @else
                                            {{round($darsad,3)}}
                                        @endif


                                    </p>
                                    درصد

                                </div>
                                <div class="text-sm text-red-600 p-3 mt-2  rounded-lg border border-red-600">


                                    نیاز گرمایی تامین شده:

                                    <p style="direction: ltr;display: inline-block;">
                                        @php($Niaz=\App\Repository\TempRepository::getSumTempHighInHour(\Kavoshgaran\Session\SessionManager::getHoleId(), \Hekmatinasser\Verta\Verta::createJalaliDate($y4,1,15)->datetime(), Hekmatinasser\Verta\Verta::createJalaliDate($y3,7,1)->datetime()))
                                        <?php
                                        $darsad = $piece ? ($Niaz / $piece->product['heat_need']) * 100 : 0;
                                        ?>

                                        @if($darsad > 100)
                                            100
                                        @else
                                            {{round($darsad,3)}}
                                        @endif
                                    </p>
                                    درصد

                                </div>
                            </div>

                        </x-tailwind-list.item>

                    </x-tailwind-list.list>


                </div>

            </x-tailwind-tab.content>


        </x-tailwind-tab.contents>
    </x-tailwind-tab.tab>

    @push('scripts')
        <script src="{{ url('js/Chart.bundle.min.js') }}"></script>
        <script>

            document.addEventListener("DOMContentLoaded", function () {

                Chart.defaults.global.defaultFontFamily = 'Vazir';
                Chart.defaults.global.defaultFontStyle = 'bold';

                let chart_datasets = [];
                chart_datasets.push({
                    label: 'نمودار تجمعی دمای زیرصفر',
                    borderColor: "rgba(0, 123, 255, 0.9)",
                    borderWidth: "0",
                    backgroundColor: "rgba(0, 123, 255, 0.5)",
                    data: [
                            @for($i=$emsal;$i>=1397;$i--)
                        {
                            x: '{{$i}}',
                            y: {{ App\Repository\TempRepository::getSumTempZirSefrInHour( \Kavoshgaran\Session\SessionManager::getHoleId() , verta()->createJalaliDate($i,7,1)->datetime() ,verta()->createJalaliDate($i+1,1,1)->datetime()) }},
                        },
                        @endfor
                    ],
                    fill: false,
                });
                chart_datasets.push({
                    label: 'نمودار تجمعی دمای بین صفر تا هفت',
                    borderColor: "rgba(255,221,0,0.9)",
                    borderWidth: "0",
                    backgroundColor: "rgba(255,221,0,0.5)",
                    data: [
                            @for($i=$emsal;$i>=1397;$i--)
                        {
                            x: '{{$i}}',
                            y: {{ App\Repository\TempRepository::getSumTempSefrTaHaftInHour( \Kavoshgaran\Session\SessionManager::getHoleId() , verta()->createJalaliDate($i,8,10)->datetime() ,verta()->createJalaliDate($i+1,1,1)->datetime()) }},
                        },
                        @endfor
                    ],
                    fill: false,
                });
                chart_datasets.push({
                    label: 'نمودار تجمعی دمای بالای37',
                    borderColor: "rgba(255,30,0,0.9)",
                    borderWidth: "0",
                    backgroundColor: "rgba(255,30,0,0.5)",
                    data: [
                            @for($i=$emsal;$i>=1397;$i--)
                        {
                            x: '{{$i}}',
                            y: {{ App\Repository\TempRepository::getSumTempHighInHour( \Kavoshgaran\Session\SessionManager::getHoleId() , verta()->createJalaliDate($i,1,1)->datetime() ,verta()->createJalaliDate($i+1,7,1)->datetime()) }},
                        },
                        @endfor
                    ],
                    fill: false,
                });


                let ctx = document.getElementById('ChartTemp').getContext('2d');
                window.myLine = Chart.Bar(ctx, {
                    data: {
                        datasets: chart_datasets,
                        labels: [{{Hekmatinasser\Verta\Verta::instance()->year}}, {{$y1}}, {{$y2}}, {{$y3}}],
                    },
                    options: {
                        responsive: true,
                        hoverMode: 'index',
                        stacked: false,
                        title: {
                            display: true,
                            text: 'گزاراش مجموع دماهای باغ {{session('piece_name')}}',
                        },
                        scales: {
                            yAxes: [{

                                display: true,
                                scaleLabel: {
                                    display: true,
                                    labelString: 'ساعت'
                                },
                            }]
                        }


                    }
                });
            });
        </script>
        <script>

            document.addEventListener("DOMContentLoaded", function () {

                Chart.defaults.global.defaultFontFamily = 'Vazir';
                Chart.defaults.global.defaultFontStyle = 'bold';

                let chart_datasets = [];
                chart_datasets.push({
                    label: 'نیازگرمایی',
                    borderColor: "rgba(255,0,72,0.9)",
                    borderWidth: "0",
                    type: 'bar',
                    backgroundColor: "rgba(255,0,81,0.5)",
                    data: [

                        {
                            @if (verta()->format('m')>=7)
                                    <?php
                                $date1 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y'), 1, 15)->datetime();
                                $date2 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y'), 7, 1)->datetime();
                                ?>
                                    @else

                                    <?php
                                $date1 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y') - 1, 1, 15)->datetime();
                                $date2 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y') - 1, 7, 1)->datetime();
                                ?>
                                    @endif

                            x: 'مهر',
                            y: {{\App\Repository\TempRepository::getSumTempNiazSarmaieInHour(session('hid'), $date1, $date2)}},
                        },
                        {},
                        {},
                        {},
                        {},
                        {},
                        {
                            @if (verta()->format('m')>=7)
                                    <?php
                                $date1 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y'), 1, 15)->datetime();
                                $date2 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y'), 1, 31)->datetime();
                                ?>
                                    @else

                                    <?php
                                $date1 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y') - 1, 1, 15)->datetime();
                                $date2 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y') - 1, 1, 31)->datetime();
                                ?>
                                    @endif

                            x: 'فروردین',
                            y: {{\App\Repository\TempRepository::getSumTempNiazSarmaieInHour(session('hid'), $date1, $date2)}},
                        },
                        {
                            @if (verta()->format('m')>=7)
                                    <?php
                                $date1 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y'), 1, 15)->datetime();
                                $date2 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y'), 2, 31)->datetime();
                                ?>
                                    @else

                                    <?php
                                $date1 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y') - 1, 1, 15)->datetime();
                                $date2 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y') - 1, 2, 31)->datetime();
                                ?>
                                    @endif

                            x: 'اردیبهشت',
                            y: {{\App\Repository\TempRepository::getSumTempNiazSarmaieInHour(session('hid'), $date1, $date2)}},
                        },
                        {
                            @if (verta()->format('m')>=7)
                                    <?php
                                $date1 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y'), 1, 15)->datetime();
                                $date2 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y'), 3, 31)->datetime();
                                ?>
                                    @else

                                    <?php
                                $date1 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y') - 1, 1, 15)->datetime();
                                $date2 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y') - 1, 3, 31)->datetime();
                                ?>
                                    @endif

                            x: 'خرداد',
                            y: {{\App\Repository\TempRepository::getSumTempNiazSarmaieInHour(session('hid'), $date1, $date2)}},
                        },
                        {
                            @if (verta()->format('m')>=7)
                                    <?php
                                $date1 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y'), 1, 15)->datetime();
                                $date2 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y'), 4, 31)->datetime();
                                ?>
                                    @else

                                    <?php
                                $date1 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y') - 1, 1, 15)->datetime();
                                $date2 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y') - 1, 4, 31)->datetime();
                                ?>
                                    @endif

                            x: 'تیر',
                            y: {{\App\Repository\TempRepository::getSumTempNiazSarmaieInHour(session('hid'), $date1, $date2)}},
                        },
                        {
                            @if (verta()->format('m')>=7)
                                    <?php
                                $date1 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y'), 1, 15)->datetime();
                                $date2 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y'), 5, 31)->datetime();
                                ?>
                                    @else

                                    <?php
                                $date1 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y') - 1, 1, 15)->datetime();
                                $date2 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y') - 1, 5, 31)->datetime();
                                ?>
                                    @endif

                            x: 'مرداد',
                            y: {{\App\Repository\TempRepository::getSumTempNiazSarmaieInHour(session('hid'), $date1, $date2)}},
                        },
                        {
                            @if (verta()->format('m')>=7)
                                    <?php
                                $date1 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y'), 1, 15)->datetime();
                                $date2 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y'), 6, 31)->datetime();
                                ?>
                                    @else

                                    <?php
                                $date1 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y') - 1, 1, 15)->datetime();
                                $date2 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y') - 1, 6, 31)->datetime();
                                ?>
                                    @endif

                            x: 'شهریور',
                            y: {{\App\Repository\TempRepository::getSumTempNiazSarmaieInHour(session('hid'), $date1, $date2)}},
                        },
                    ],
                    fill: false,
                });
                chart_datasets.push({
                    label: 'خط گرمازدگی',
                    borderColor: "red",
                    borderWidth: "3",
                    type: 'line',
                    backgroundColor: "red",
                    data: [
                        {
                            x: 0,
                            y: {{\App\Models\Piece::query()->find(\Kavoshgaran\Session\SessionManager::getPieceId())->product->heat_need}},
                        },
                        {
                            x: 'شهریور',
                            y: {{\App\Models\Piece::query()->find(\Kavoshgaran\Session\SessionManager::getPieceId())->product->heat_need}},
                        },
                    ],
                    fill: false,
                });


                let ctx = document.getElementById('NiyazgarmaChartMonts').getContext('2d');
                window.myLine = Chart.Bar(ctx, {
                    data: {
                        datasets: chart_datasets,
                        labels: ['مهر', 'آبان', 'آذر', 'دی', 'بهمن', 'اسفند', 'فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد', 'شهریور'],
                    },
                    options: {
                        responsive: true,
                        hoverMode: 'index',
                        stacked: false,
                        title: {
                            display: true,
                            text: 'گزاراش مجموع نیاز سرمایی ماهانه {{\App\Models\Piece::query()->find(\Kavoshgaran\Session\SessionManager::getPieceId())->Name}}',
                        },
                        scales: {
                            yAxes: [{

                                display: true,
                                scaleLabel: {
                                    display: true,
                                    labelString: 'ساعت'
                                },
                            }]
                        }


                    }
                });
            });
        </script>
        <script>

            document.addEventListener("DOMContentLoaded", function () {

                Chart.defaults.global.defaultFontFamily = 'Vazir';
                Chart.defaults.global.defaultFontStyle = 'bold';

                let chart_datasets = [];
                chart_datasets.push({
                    label: 'نیازسرمایی',
                    borderColor: "rgba(0, 123, 255, 0.9)",
                    borderWidth: "0",
                    type: 'bar',
                    backgroundColor: "rgba(0, 123, 255, 0.5)",
                    data: [
                        {},
                        {
                            @if (verta()->format('m')>=8)
                                    <?php
                                $date1 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y'), 8, 8)->datetime();
                                $date2 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y'), 8, 30)->datetime();
                                ?>
                                    @else

                                    <?php
                                $date1 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y') - 1, 8, 8)->datetime();
                                $date2 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y') - 1, 8, 30)->datetime();
                                ?>
                                    @endif

                            x: 'آبان',
                            y: {{\App\Repository\TempRepository::getSumTempNiazSarmaieInHour(session('hid'), $date1, $date2)}},
                        },
                        {
                            @if (verta()->format('m')>=8)
                                    <?php
                                $date1 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y'), 8, 8)->datetime();
                                $date2 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y'), 9, 30)->datetime();
                                ?>
                                    @else

                                    <?php
                                $date1 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y') - 1, 8, 8)->datetime();
                                $date2 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y') - 1, 9, 30)->datetime();
                                ?>
                                    @endif

                            x: 'آذر',
                            y: {{\App\Repository\TempRepository::getSumTempNiazSarmaieInHour(session('hid'), $date1, $date2)}},
                        },
                        {
                            @if (verta()->format('m')>=8)
                                    <?php
                                $date1 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y'), 8, 8)->datetime();
                                $date2 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y'), 10, 30)->datetime();
                                ?>
                                    @else

                                    <?php
                                $date1 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y') - 1, 8, 8)->datetime();
                                $date2 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y') - 1, 10, 30)->datetime();
                                ?>
                                    @endif

                            x: 'دی',
                            y: {{\App\Repository\TempRepository::getSumTempNiazSarmaieInHour(session('hid'), $date1, $date2)}},
                        },
                        {
                            @if (verta()->format('m')>=8)
                                    <?php
                                $date1 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y'), 8, 8)->datetime();
                                $date2 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y'), 11, 30)->datetime();
                                ?>
                                    @else

                                    <?php
                                $date1 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y') - 1, 8, 8)->datetime();
                                $date2 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y') - 1, 11, 30)->datetime();
                                ?>
                                    @endif

                            x: 'بهمن',
                            y: {{\App\Repository\TempRepository::getSumTempNiazSarmaieInHour(session('hid'), $date1, $date2)}},
                        },
                        {
                            @if (verta()->format('m')>=8)
                                    <?php
                                $date1 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y'), 8, 8)->datetime();
                                $date2 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y'), 12, 25)->datetime();
                                ?>
                                    @else

                                    <?php
                                $date1 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y') - 1, 8, 8)->datetime();
                                $date2 = \Hekmatinasser\Verta\Verta::createJalaliDate(verta()->format('Y') - 1, 12, 25)->datetime();
                                ?>
                                    @endif

                            x: 'اسفند',
                            y: {{\App\Repository\TempRepository::getSumTempNiazSarmaieInHour(session('hid'), $date1, $date2)}},
                        },
                    ],
                    fill: false,
                });
                chart_datasets.push({
                    label: 'خط سرمازدگی',
                    borderColor: "blue",
                    borderWidth: "3",
                    type: 'line',
                    backgroundColor: "blue",
                    data: [
                        {
                            x: 0,
                            y: {{\App\Models\Piece::query()->find(\Kavoshgaran\Session\SessionManager::getPieceId())->product->coolNeed}},
                        },
                        {
                            x: 'شهریور',
                            y: {{\App\Models\Piece::query()->find(\Kavoshgaran\Session\SessionManager::getPieceId())->product->coolNeed}},
                        },
                    ],
                    fill: false,
                });


                let ctx = document.getElementById('NiyazsarmaChartMonts').getContext('2d');
                window.myLine = Chart.Bar(ctx, {
                    data: {
                        datasets: chart_datasets,
                        labels: ['مهر', 'آبان', 'آذر', 'دی', 'بهمن', 'اسفند', 'فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد', 'شهریور'],
                    },
                    options: {
                        responsive: true,
                        hoverMode: 'index',
                        stacked: false,
                        title: {
                            display: true,
                            text: 'گزاراش مجموع نیاز سرمایی ماهانه {{\App\Models\Piece::query()->find(\Kavoshgaran\Session\SessionManager::getPieceId())->Name}}',
                        },
                        scales: {
                            yAxes: [{

                                display: true,
                                scaleLabel: {
                                    display: true,
                                    labelString: 'ساعت'
                                },
                            }]
                        }


                    }
                });
            });
        </script>

        <script>


            let chart_datasets = [];

            chart_datasets.push({
                label: 'نیازگرمایی',
                borderColor: "rgba(255,0,72,0.9)",
                borderWidth: "0",
                backgroundColor: "rgba(255,0,81,0.5)",
                data: [
                    {
                        x: '1',
                        y: {{\App\Repository\TempRepository::getSumTempHighInHour(\Kavoshgaran\Session\SessionManager::getHoleId(), \Hekmatinasser\Verta\Verta::createJalaliDate(Hekmatinasser\Verta\Verta::instance()->year,1,15)->datetime(), Hekmatinasser\Verta\Verta::createJalaliDate(Hekmatinasser\Verta\Verta::instance()->year + 1,7,1)->datetime())}},
                    },
                    {
                        x: '2',
                        y: {{\App\Repository\TempRepository::getSumTempHighInHour(\Kavoshgaran\Session\SessionManager::getHoleId(), \Hekmatinasser\Verta\Verta::createJalaliDate($y2,1,15)->datetime(), Hekmatinasser\Verta\Verta::createJalaliDate($y1,7,1)->datetime())}},
                    },
                    {
                        x: '3',
                        y: {{\App\Repository\TempRepository::getSumTempHighInHour(\Kavoshgaran\Session\SessionManager::getHoleId(), \Hekmatinasser\Verta\Verta::createJalaliDate($y3,1,15)->datetime(), Hekmatinasser\Verta\Verta::createJalaliDate($y2,7,1)->datetime())}},
                    },
                    {
                        x: '4',
                        y: {{\App\Repository\TempRepository::getSumTempHighInHour(\Kavoshgaran\Session\SessionManager::getHoleId(), \Hekmatinasser\Verta\Verta::createJalaliDate($y4,1,15)->datetime(), Hekmatinasser\Verta\Verta::createJalaliDate($y3,7,1)->datetime())}},
                    },
                ],
                fill: false,
            });
            chart_datasets.push({
                label: 'نیازسرمایی',
                borderColor: "rgba(0, 123, 255, 0.9)",
                borderWidth: "0",
                backgroundColor: "rgba(0, 123, 255, 0.5)",
                data: [
                    {
                        @if (isNimeAvvalSaleJalali())
                                <?php
                            $date1 = 0;
                            $date2 = 0;
                            ?>
                                @else

                                <?php
                            $date1 = \Hekmatinasser\Verta\Verta::createJalaliDate(Hekmatinasser\Verta\Verta::instance()->year, 8, 8)->datetime();
                            $date2 = \Hekmatinasser\Verta\Verta::createJalaliDate(Hekmatinasser\Verta\Verta::instance()->year, 12, 25)->datetime();
                            ?>
                                @endif

                        x: '1',
                        y: {{\App\Repository\TempRepository::getSumTempNiazSarmaieInHour(\Kavoshgaran\Session\SessionManager::getHoleId(), $date1, $date2)}},
                    },
                    {
                        <?php
                        $date1 = \Hekmatinasser\Verta\Verta::createJalaliDate($y1, 8, 8)->datetime();
                        $date2 = \Hekmatinasser\Verta\Verta::createJalaliDate($y1, 12, 25)->datetime();
                        ?>
                        x: '2',
                        y: {{\App\Repository\TempRepository::getSumTempNiazSarmaieInHour(\Kavoshgaran\Session\SessionManager::getHoleId(), $date1, $date2)}},
                    },
                    {
                        <?php
                        $date1 = \Hekmatinasser\Verta\Verta::createJalaliDate($y2, 8, 8)->datetime();
                        $date2 = \Hekmatinasser\Verta\Verta::createJalaliDate($y2, 12, 25)->datetime();
                        ?>

                        x: '3',
                        y: {{\App\Repository\TempRepository::getSumTempNiazSarmaieInHour(\Kavoshgaran\Session\SessionManager::getHoleId(), $date1, $date2)}},
                    },
                    {
                        <?php
                        $date1 = \Hekmatinasser\Verta\Verta::createJalaliDate($y3, 8, 8)->datetime();
                        $date2 = \Hekmatinasser\Verta\Verta::createJalaliDate($y3, 12, 25)->datetime();
                        ?>

                        x: '4',
                        y: {{\App\Repository\TempRepository::getSumTempNiazSarmaieInHour(\Kavoshgaran\Session\SessionManager::getHoleId(), $date1, $date2)}},
                    },
                ],
                fill: false,
            });


            let ctx = document.getElementById('NiyazChart').getContext('2d');
            window.myLine = Chart.Bar(ctx, {
                data: {
                    datasets: chart_datasets,

                    labels: [{{Hekmatinasser\Verta\Verta::instance()->year}}, {{$y1}}, {{$y2}}, {{$y3}}],

                },
                options: {
                    responsive: true,
                    hoverMode: 'index',
                    stacked: false,
                    title: {
                        display: true,
                        text: 'گزاراش نیازسرمایی/گرمایی باغ {{session('piece_name')}}',
                    },
                    scales: {
                        yAxes: [{

                            display: true,
                            scaleLabel: {
                                display: true,
                                labelString: 'ساعت'
                            },
                        }]
                    }


                }
            });

        </script>

    @endpush

</div>
