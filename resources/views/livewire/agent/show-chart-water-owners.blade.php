<div>

    <x-select-box model="hid" class="mt-4">
        <x-slot name="options">
            <option value="0">همه چاه ها</option>
            @foreach($holes as $hole)
                <option value="{{ $hole->id }}">
                    {{$hole->id}}
                    -
                    چاه
                    {{ $hole->Name }}
                </option>
            @endforeach
        </x-slot>
    </x-select-box>
    @php
        function gregorian_to_jalali($gy,$gm,$gd){
            $g_d_m = [0,31,59,90,120,151,181,212,243,273,304,334];
            $gy2 = ($gm > 2)? ($gy + 1) : $gy;
            $days = 355666 + (365 * $gy) + floor(($gy2 + 3) / 4)
                - floor(($gy2 + 99)/100) + floor(($gy2 + 399)/400)
                + $gd + $g_d_m[$gm - 1];
            $jy = -1595 + (33 * intval($days / 12053));
            $days %= 12053;
            $jy += 4 * intval($days/1461);
            $days %= 1461;
            if($days > 365){
                $jy += intval(($days - 1) / 365);
                $days = ($days - 1) % 365;
            }
            $jm = ($days < 186)? 1 + intval($days / 31)
                 : 7 + intval(($days - 186) / 30);
            $jd = 1 + (($days < 186)? ($days % 31)
                 : (($days - 186) % 30));
            return [$jy, $jm, $jd];
        }

        $gy = date('Y');
        $gm = date('m');
        $gd = date('d');
        $time = date('H:i:s'); // ساعت فعلی

        list($jy, $jm, $jd) = gregorian_to_jalali($gy, $gm, $gd);
    @endphp
    <div   id="pdfContent" class="shadow-lg border-2 border-blue-500 bg-white pb-2 rounded-lg mt-2">
        <div class="flex items-center justify-between bg-blue-c p-2 text-white bg-green-c rounded-t-lg">
            <div wire:key="hole-name-{{ $hole_id }}" class="text-center font-bold text-lg p-2">
                مدار آبیاری کشاورزان چاه
                {{ \App\Models\Hole::find($hid)?->Name ?? 'چاهی انتخاب نشده' }}

            </div>
            <img src="{{ url('img/logo_kav.png') }}" width="40" height="40" class="mr-4">
        </div>
    <div class="w-full p-2 mx-auto bg-white" style="overflow: hidden">
        تاریخ امروز:
        <strong>{{ $jy }}/{{ $jm }}/{{ $jd }} ساعت {{ $time }}</strong>
{{--        <div wire:key="hole-name-{{ $hole_id }}" class="text-center font-bold text-lg p-2">--}}
{{--            مدار آبیاری کشاورزان ایستگاه--}}
{{--            {{ $hole ? $hole->Name : 'چاهی انتخاب نشده' }}--}}

{{--        </div>--}}
        <div  class="grid grid-cols-1 lg:grid-cols-2 gap-4 p-2">
            <div class="w-full">
        <canvas wire:ignore class="p-2 mx-auto" id="irrigationChart" style="height: 60vh;width: 80%"></canvas>
        </div>
            <div class="flex flex-col items-center justify-center">
        <div wire:ignore id="chartLegend" class="w-full lg:w-1/2 max-h-[60vh] overflow-y-auto bg-gray-50 rounded-lg p-3 ">

        </div>
            </div>
        </div>

    </div>

    </div>
    <div class="w-full mt-4 flex justify-start">
        <button id="downloadPdfBtn"
                class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg shadow-md">
            دانلود PDF
        </button>
    </div>




    {{--    <div class="">--}}
{{--        <x-form-section submit="calculateDate" class="w-full border border-2 border-dashed border-gray-900">--}}

{{--            <x-slot name="title">--}}

{{--            </x-slot>--}}

{{--            <x-slot name="description">--}}

{{--            </x-slot>--}}

{{--            <x-slot name="form" class="mt-1">--}}
{{--                <div class="col-span-6 mb-1">--}}
{{--                    <h1>--}}
{{--                        <b>--}}
{{--                            **--}}
{{--                            پیشنهاد ساعت و تاریخ آبیاری برای ثبت کشاورز جدید--}}
{{--                        </b>--}}
{{--                    </h1>--}}

{{--                </div>--}}

{{--                @if (session()->has('error'))--}}
{{--                    <div class="col-span-6 sm:col-span-6">--}}

{{--                        <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-red-400 bg-red-100 rounded text-red-700 p-4">--}}
{{--                            {{ session('error') }}--}}
{{--                        </div>--}}

{{--                    </div>--}}
{{--                @endif--}}
{{--                @if (session()->has('success'))--}}
{{--                    <div class="col-span-6 sm:col-span-6">--}}


{{--                        <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-green-400 bg-green-100 rounded text-green-700 p-4">--}}
{{--                            {{ session('success') }}--}}
{{--                        </div>--}}


{{--                    </div>--}}
{{--                @endif--}}
{{--                <div class="col-span-3 sm:col-span-3">--}}
{{--                    <x-label for="abiari_period" value="دوره آبیاری به روز"/>--}}
{{--                    <select id="abiari_period" class="form-input rounded-md border border-gray-300 shadow-sm mt-1 block w-full"--}}
{{--                            wire:model.lazy="abiari_period">--}}
{{--                        <option value="0">انتخاب کنید</option>--}}
{{--                        @for($i=1;$i<=10;$i++)--}}
{{--                            <option value="{{ $hole->Dang*$i }}">{{ $hole->Dang*$i }} روزه</option>--}}
{{--                        @endfor--}}
{{--                    </select>--}}
{{--                    <x-input-error for="abiari_period" class="mt-2"/>--}}
{{--                </div>--}}
{{--                <div class="col-span-3 sm:col-span-3">--}}
{{--                    <x-label for="habbeh" value="تعداد حبه"/>--}}
{{--                    <x-input id="habbeh" type="number" step="0.001" class="mt-1 block w-full border-gray-400"--}}
{{--                             wire:model.lazy="habbeh"/>--}}
{{--                    <x-input-error for="habbeh" class="mt-2"/>--}}
{{--                </div>--}}



{{--            </x-slot>--}}

{{--            <x-slot name="actions">--}}

{{--                <div class="block" tabindex="0" data-bs-toggle="پیشنهاد دوره آبیاری" title="پیشنهاد دوره آبیاری">--}}
{{--                    <button wire:click="calculateDate()" data-bs-toggle="پیشنهاد دوره آبیاری" title="پیشنهاد دوره آبیاری" class="  disabled:opacity-25 transition ease-in-out duration-150 p-2 mr-2  eleven text-sm button   bg-green-c ">--}}
{{--                        <svg class="h-4 h-4 inline  " aria-hidden="true" wire:loading.remove="" wire:target="calculateDate" focusable="false" data-prefix="far" data-icon="sync-alt" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">--}}
{{--                            <path fill="currentColor" d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56-2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>--}}
{{--                        </svg>--}}
{{--                        <svg class="h-4 h-4  inline animate animate-spin" wire:loading="" wire:target="calculateDate" aria-hidden="true" focusable="false" data-prefix="far" data-icon="sync-alt" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">--}}
{{--                            <path fill="currentColor" d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56-2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>--}}
{{--                        </svg>--}}
{{--                        <span>پیشنهاد دوره آبیاری</span>--}}
{{--                    </button>--}}
{{--                </div>--}}
{{--            </x-slot>--}}

{{--        </x-form-section>--}}

{{--    </div>--}}
    @push('scripts')
{{--        <script src="{{ url('js/Chart.bundle.min.js') }}"></script>--}}
{{--        <script>--}}
{{--            Livewire.on('updateChart', (chartData) => {--}}
{{--                const { labels, data, owners } = chartData;--}}

{{--                function createChart() {--}}
{{--                    if (window.irrigationChartInstance) {--}}
{{--                        window.irrigationChartInstance.destroy();--}}
{{--                    }--}}

{{--                    const ctx = document.getElementById('irrigationChart').getContext('2d');--}}

{{--                    Chart.defaults.global.defaultFontFamily = 'Vazir';--}}
{{--                    Chart.defaults.global.defaultFontStyle = 'bold';--}}

{{--                    const blueShades = [--}}
{{--                        '#EFF6FF', '#DBEAFE', '#BFDBFE', '#93C5FD', '#60A5FA',--}}
{{--                        '#3B82F6', '#2563EB', '#1D4ED8', '#1E40AF', '#1E3A8A'--}}
{{--                    ];--}}

{{--                    const colors = labels.map((_, index) => blueShades[index % blueShades.length]);--}}

{{--                    // ساخت برچسب کامل برای legend--}}
{{--                    // const fullLabels = owners.map(owner =>--}}
{{--                    //     ` ${owner.name}\n شروع: ${owner.startDate}\n پایان: ${owner.endDate}\n مدت: ${owner.hours} ساعت`--}}
{{--                    // );--}}
{{--                    const fullLabels = owners.map((owner, index) =>--}}
{{--                        `${index + 1} - ${owner.name}\n  -  شروع: ${owner.startDate}\n  -  پایان: ${owner.endDate}  -  مدت: ${owner.hours} ساعت`--}}
{{--                    );--}}

{{--                    const legendPosition = window.innerWidth <= 768 ? 'bottom' : 'left';--}}

{{--                    window.irrigationChartInstance = new Chart(ctx, {--}}
{{--                        type: 'pie',--}}
{{--                        data: {--}}
{{--                            labels: fullLabels,--}}
{{--                            datasets: [{--}}
{{--                                data: data,--}}
{{--                                backgroundColor: colors--}}
{{--                            }]--}}
{{--                        },--}}
{{--                        options: {--}}
{{--                            responsive: true,--}}
{{--                            legend: {--}}
{{--                                position: legendPosition,--}}
{{--                                labels: {--}}
{{--                                    fontSize: 11,--}}
{{--                                    usePointStyle: true--}}
{{--                                }--}}
{{--                            },--}}
{{--                            tooltips: {--}}
{{--                                callbacks: {--}}
{{--                                    label: function (tooltipItem) {--}}
{{--                                        const index = tooltipItem.index;--}}
{{--                                        const owner = owners[index];--}}
{{--                                        return [--}}
{{--                                            'نام: ' + owner.name,--}}
{{--                                            'شروع: ' + owner.startDate,--}}
{{--                                            'پایان: ' + owner.endDate,--}}
{{--                                            'مدت: ' + owner.hours + ' ساعت'--}}
{{--                                        ];--}}
{{--                                    }--}}
{{--                                }--}}
{{--                            }--}}
{{--                        }--}}
{{--                    });--}}
{{--                }--}}

{{--                createChart();--}}
{{--                window.addEventListener('resize', () => {--}}
{{--                    createChart();--}}
{{--                });--}}
{{--            });--}}

{{--        </script>--}}







{{--            <script src="{{ url('js/Chart.bundle.min.js') }}"></script>--}}

{{--            <script>--}}
{{--                Livewire.on('updateChart', (chartData) => {--}}
{{--                    const { labels, data, owners } = chartData;--}}

{{--                    function createChart() {--}}
{{--                        if (window.irrigationChartInstance) {--}}
{{--                            window.irrigationChartInstance.destroy();--}}
{{--                        }--}}

{{--                        const ctx = document.getElementById('irrigationChart').getContext('2d');--}}
{{--                        Chart.defaults.global.defaultFontFamily = 'Vazirmatn, Tahoma, sans-serif';--}}
{{--                        Chart.defaults.global.defaultFontStyle = 'bold';--}}

{{--                        const blueShades = [--}}
{{--                            '#EFF6FF', '#DBEAFE', '#BFDBFE', '#93C5FD', '#60A5FA',--}}
{{--                            '#3B82F6', '#2563EB', '#1D4ED8', '#1E40AF', '#1E3A8A'--}}
{{--                        ];--}}
{{--                        const colors = labels.map((_, index) => blueShades[index % blueShades.length]);--}}

{{--                        window.irrigationChartInstance = new Chart(ctx, {--}}
{{--                            type: 'pie',--}}
{{--                            data: {--}}
{{--                                labels: labels,--}}
{{--                                datasets: [{--}}
{{--                                    data: data,--}}
{{--                                    backgroundColor: colors,--}}
{{--                                    borderWidth: 2,--}}
{{--                                    borderColor: '#fff'--}}
{{--                                }]--}}
{{--                            },--}}
{{--                            options: {--}}
{{--                                responsive: true,--}}
{{--                                maintainAspectRatio:false,--}}
{{--                                legend: {--}}
{{--                                    display: false--}}
{{--                                },--}}
{{--                                plugins: {--}}

{{--                                    tooltip: {--}}
{{--                                        callbacks: {--}}
{{--                                            label: function (tooltipItem) {--}}
{{--                                                const index = tooltipItem.index;--}}
{{--                                                const owner = owners[index];--}}
{{--                                                return [--}}
{{--                                                    'نام: ' + owner.name,--}}
{{--                                                    'شروع: ' + owner.startDate,--}}
{{--                                                    'پایان: ' + owner.endDate,--}}
{{--                                                    'مدت: ' + owner.hours + ' ساعت'--}}
{{--                                                ];--}}
{{--                                            }--}}
{{--                                        }--}}
{{--                                    }--}}
{{--                                }--}}
{{--                            }--}}

{{--                        });--}}

{{--                        // ساخت جدول راهنما--}}
{{--                        createLegendTable(owners, colors);--}}
{{--                    }--}}

{{--                    function createLegendTable(owners, colors) {--}}
{{--                        const legendContainer = document.getElementById('chartLegend');--}}

{{--                        const tableHTML = `--}}
{{--                <div class="text-center font-bold text-md mb-3 text-gray-700">--}}
{{--                    📋 راهنمای مدار آبیاری--}}
{{--                </div>--}}
{{--                <table class="w-full border-collapse text-xs lg:text-sm">--}}
{{--                    <thead class="sticky top-0 bg-blue-600 text-white">--}}
{{--                        <tr>--}}
{{--                            <th class="border border-gray-400 p-2 text-center w-10">ردیف</th>--}}
{{--                            <th class="border border-gray-400 p-2 text-center">نام</th>--}}
{{--                            <th class="border border-gray-400 p-2 text-center">تاریخ شروع</th>--}}
{{--                            <th class="border border-gray-400 p-2 text-center">تاریخ پایان</th>--}}
{{--                            <th class="border border-gray-400 p-2 text-center">مدت (ساعت)</th>--}}
{{--                        </tr>--}}
{{--                    </thead>--}}
{{--                                <tbody>--}}
{{--                ${owners.map((owner, index) => {--}}

{{--                            const rowNames = ['آبدار', 'دستبند'];--}}


{{--                            const rowLabel = index < rowNames.length ? rowNames[index] : (index + 1);--}}

{{--                            return `--}}
{{--                 <tr class=" ${index === 0--}}
{{--                                ? 'bg-green-100 hover:bg-green-200'--}}
{{--                                : (index % 2 === 0 ? 'bg-white' : 'bg-gray-100 hover:bg-blue-100')--}}
{{--                            }--}}
{{--    transition-colors cursor-pointer--}}
{{--"--}}
{{--onclick="highlightSlice(${index})">--}}

{{--                        <!-- نمایش نام انتخابی یا شماره -->--}}
{{--                        <td class="border border-gray-400 p-2 text-center font-bold">--}}
{{--                            ${rowLabel}--}}
{{--                        </td>--}}
{{--                        <td class="border border-gray-400 p-2">--}}
{{--                            <div class="flex items-center gap-2">--}}
{{--                                <span class="inline-block w-4 h-4 rounded flex-shrink-0"--}}
{{--                                      style="background-color: ${colors[index % colors.length]}">--}}
{{--                                </span>--}}
{{--                                <span class="truncate">${owner.name}</span>--}}
{{--                            </div>--}}
{{--                        </td>--}}
{{--                        <td class="border border-gray-400 p-2 text-center">--}}
{{--                            ${owner.startDate}--}}
{{--                        </td>--}}
{{--                        <td class="border border-gray-400 p-2 text-center">--}}
{{--                            ${owner.endDate}--}}
{{--                        </td>--}}
{{--                        <td class="border border-gray-400 p-2 text-center font-bold text-blue-700">--}}
{{--                            ${owner.hours}--}}
{{--                        </td>--}}
{{--                    </tr>--}}
{{--                    `;--}}
{{--                        }).join('')}--}}
{{--            </tbody>--}}

{{--                </table>--}}
{{--            `;--}}

{{--                        legendContainer.innerHTML = tableHTML;--}}
{{--                    }--}}

{{--                    // هایلایت کردن بخش نمودار با کلیک روی سطر جدول--}}
{{--                    window.highlightSlice = function(index) {--}}
{{--                        const chart = window.irrigationChartInstance;--}}
{{--                        if (chart) {--}}
{{--                            chart.setActiveElements([{datasetIndex: 0, index: index}]);--}}
{{--                            chart.update();--}}
{{--                        }--}}
{{--                    };--}}

{{--                    createChart();--}}

{{--                    window.addEventListener('resize', () => {--}}
{{--                        createChart();--}}
{{--                    });--}}
{{--                });--}}
{{--            </script>--}}
{{--        <script>--}}
{{--            document.addEventListener('livewire:load', function () {--}}

{{--                @if($owners && $owners->count())--}}

{{--                Livewire.emit('updateChart', {--}}
{{--                    labels: @json($this->getChartData()['labels']),--}}
{{--                    data: @json($this->getChartData()['data']),--}}
{{--                    owners: @json($this->getChartData()['owners'])--}}
{{--                });--}}

{{--                @endif--}}
{{--            });--}}
{{--        </script>--}}

        <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

        <script src="{{ url('js/Chart.bundle.min.js') }}"></script>

        <script>

            Livewire.on('updateChart', function(chartData){

                const labels = chartData.labels;
                const data = chartData.data;
                const owners = chartData.owners;

                function toPersianNumber(num){
                    return num.toString().replace(/\d/g,function(d){
                        return '۰۱۲۳۴۵۶۷۸۹'[d];
                    });
                }

                const abdarLinePlugin = {

                    afterDraw: function(chart){

                        var ctx = chart.chart.ctx;
                        var dataset = chart.getDatasetMeta(0);

                        if(!dataset.data.length) return;

                        var arc = dataset.data[0]; // آبدار
                        var model = arc._model;

                        var angle = (model.startAngle + model.endAngle) / 2;

                        var x = model.x + Math.cos(angle) * model.outerRadius;
                        var y = model.y + Math.sin(angle) * model.outerRadius;

                        var lineX = model.x + Math.cos(angle) * (model.outerRadius + 80);
                        var lineY = model.y + Math.sin(angle) * (model.outerRadius + 80);

                        ctx.save();

                        ctx.beginPath();
                        ctx.moveTo(x,y);
                        ctx.lineTo(lineX,lineY);
                        ctx.strokeStyle = "#16a34a";
                        ctx.lineWidth = 3;
                        ctx.stroke();

                        ctx.font = "bold 14px Vazirmatn";
                        ctx.fillStyle = "#16a34a";
                        ctx.textAlign = angle > Math.PI ? "right" : "left";
                        ctx.fillText("آبدار", lineX + (angle > Math.PI ? -10 : 10), lineY);

                        ctx.restore();
                    }
                };

                function createChart(){

                    if(window.irrigationChartInstance){
                        window.irrigationChartInstance.destroy();
                    }

                    const ctx = document.getElementById('irrigationChart').getContext('2d');

                    Chart.defaults.global.defaultFontFamily = 'Vazirmatn, Tahoma, sans-serif';
                    Chart.defaults.global.defaultFontStyle = 'bold';

                    const blueShades = [
                        '#EFF6FF','#DBEAFE','#BFDBFE','#93C5FD','#60A5FA',
                        '#3B82F6','#2563EB','#1D4ED8','#1E40AF','#1E3A8A'
                    ];

                    const colors = labels.map(function(_,i){
                        return blueShades[i % blueShades.length];
                    });

                    window.irrigationChartInstance = new Chart(ctx,{

                        type:'pie',

                        data:{
                            labels:labels,
                            datasets:[{
                                data:data,
                                backgroundColor:colors,
                                borderWidth:2,
                                borderColor:'#fff'
                            }]
                        },

                        options:{
                            responsive:true,
                            maintainAspectRatio:false,
                            legend:{
                                display:false
                            },
                            tooltips:{
                                callbacks:{
                                    label:function(tooltipItem,data){

                                        const index = tooltipItem.index;
                                        const owner = owners[index];

                                        return [
                                            'نام: '+owner.name,
                                            'شروع: '+toPersianNumber(owner.startDate),
                                            'پایان: '+toPersianNumber(owner.endDate),
                                            'مدت: '+toPersianNumber(owner.hours)+' ساعت'
                                        ];
                                    }
                                }
                            }
                        },

                        plugins:[abdarLinePlugin]

                    });

                    createLegendTable(owners,colors);
                }


                function createLegendTable(owners,colors){

                    const legendContainer = document.getElementById('chartLegend');

                    const tableHTML = `
<div class="text-center font-bold text-md mb-3 text-gray-700">
📋 راهنمای مدار آبیاری
</div>

<table class="w-full border-collapse text-xs lg:text-sm">

<thead class="sticky top-0 bg-blue-600 text-white">
<tr>
<th class="border border-gray-400  text-center w-10">ردیف</th>
<th class="border border-gray-400  text-center">نام</th>
<th class="border border-gray-400  text-center">تاریخ شروع</th>
<th class="border border-gray-400  text-center">تاریخ پایان</th>
<th class="border border-gray-400  text-center">مدت (ساعت)</th>
</tr>
</thead>

<tbody>

${owners.map(function(owner,index){

                        const rowNames=['آبدار','دستبند'];
                        const rowLabel=index < rowNames.length ? rowNames[index] : (index+1);

                        return `

<tr class="
${index===0
                            ?'bg-green-100 hover:bg-green-200'
                            :(index%2===0?'bg-white':'bg-gray-100 hover:bg-blue-100')}
transition-colors cursor-pointer
"
onclick="highlightSlice(${index})">

<td class="border border-gray-400 p-2 text-center font-bold">
${rowLabel}
</td>

<td class="border border-gray-400 p-2">
<div class="flex items-center gap-2">

<span class="inline-block w-4 h-4 rounded flex-shrink-0"
style="background-color:${colors[index%colors.length]}"></span>

<span class="truncate">${owner.name}</span>

</div>
</td>

<td class="border border-gray-400 p-2 text-center">
${owner.startDate}
</td>

<td class="border border-gray-400 p-2 text-center">
${owner.endDate}
</td>

<td class="border border-gray-400 p-2 text-center font-bold text-blue-700">
${owner.hours}
</td>

</tr>

`;

                    }).join('')}

</tbody>
</table>
`;

                    legendContainer.innerHTML = tableHTML;
                }


                window.highlightSlice=function(index){

                    const chart = window.irrigationChartInstance;

                    if(chart){
                        chart.tooltip._active = chart.getDatasetMeta(0).data[index]
                            ? [chart.getDatasetMeta(0).data[index]]
                            : [];
                        chart.update();
                    }

                };

                createChart();

            });

        </script>


        <script>

            document.addEventListener('livewire:load',function(){

                @if($owners && $owners->count())

                Livewire.emit('updateChart',{
                    labels:@json($this->getChartData()['labels']),
                    data:@json($this->getChartData()['data']),
                    owners:@json($this->getChartData()['owners'])
                });

                @endif

            });

        </script>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const btn = document.getElementById('downloadPdfBtn');

                btn.addEventListener('click', async function () {
                    // ۱. بررسی لود بودن کتابخانه‌ها
                    if (!window.jspdf || !window.html2canvas) {
                        alert("کتابخانه‌های لازم لود نشده‌اند. اتصال اینترنت را چک کنید.");
                        return;
                    }

                    const { jsPDF } = window.jspdf;
                    const element = document.getElementById('pdfContent');
                    const originalText = btn.innerText;

                    btn.innerText = "در حال پردازش...";
                    btn.disabled = true;

                    try {
                        // ۲. تهیه اسکرین‌شات از المان (با تنظیمات دقیق برای حفظ سایز)
                        const canvas = await html2canvas(element, {
                            scale: 2, // برای اینکه کیفیت متن‌ها در چاپ بد نشود
                            useCORS: true, // برای لود شدن لوگو در عکس
                            allowTaint: true,
                            backgroundColor: "#ffffff"
                        });

                        const imgData = canvas.toDataURL('image/png');

                        // ۳. تنظیم جهت صفحه (اگر عرض بیشتر از ارتفاع بود -> افقی)
                        const orientation = canvas.width > canvas.height ? 'l' : 'p';
                        const pdf = new jsPDF(orientation, 'mm', 'a4');

                        const pdfWidth = pdf.internal.pageSize.getWidth();
                        const pdfHeight = pdf.internal.pageSize.getHeight();

                        // ۴. محاسبه ابعاد برای جا شدن در یک صفحه A4
                        const ratio = canvas.width / canvas.height;
                        let finalWidth = pdfWidth - 20; // با حاشیه
                        let finalHeight = finalWidth / ratio;

                        // اگر ارتفاع تصویر از صفحه PDF بیشتر شد، آن را کوچک‌تر کن
                        if (finalHeight > pdfHeight - 20) {
                            finalHeight = pdfHeight - 20;
                            finalWidth = finalHeight * ratio;
                        }

                        // ۵. قراردادن تصویر در مرکز صفحه
                        const xOffset = (pdfWidth - finalWidth) / 2;
                        const yOffset = 10;

                        pdf.addImage(imgData, 'PNG', xOffset, yOffset, finalWidth, finalHeight);
                        pdf.save("گزارش-آبیاری.pdf");

                    } catch (error) {
                        console.error("PDF Error:", error);
                        alert("خطایی در تولید فایل رخ داد. کنسول مرورگر را چک کنید.");
                    } finally {
                        btn.innerText = originalText;
                        btn.disabled = false;
                    }
                });
            });
        </script>




    @endpush





{{--    @push('scripts')--}}

{{--        <script src="{{ url('js/Chart.bundle.min.js') }}"></script>--}}
{{--        <script>--}}
{{--            Livewire.on('updateChart', (chartData) => {--}}

{{--                const { labels, data, owners } = chartData;--}}


{{--                if (window.irrigationChartInstance) {--}}
{{--                    window.irrigationChartInstance.destroy();--}}
{{--                }--}}

{{--                const ctx = document.getElementById('irrigationChart').getContext('2d');--}}

{{--                Chart.defaults.global.defaultFontFamily = 'Vazir';--}}
{{--                Chart.defaults.global.defaultFontStyle = 'bold';--}}

{{--                window.irrigationChartInstance = new Chart(ctx, {--}}
{{--                    type: 'pie',--}}
{{--                    data: {--}}
{{--                        labels: labels,--}}
{{--                        datasets: [{--}}
{{--                            data: data,--}}
{{--                            backgroundColor: data.map(() => '#' + Math.floor(Math.random()*16777215).toString(16))--}}
{{--                        }]--}}
{{--                    },--}}
{{--                    options: {--}}
{{--                        responsive: true,--}}
{{--                        legend: { position: 'left' },--}}
{{--                        tooltips: {--}}
{{--                            callbacks: {--}}
{{--                                label: function (tooltipItem, chart) {--}}
{{--                                    const index = tooltipItem.index;--}}
{{--                                    const owner = owners[index];--}}
{{--                                    return [--}}
{{--                                        'نام: ' + owner.name,--}}
{{--                                        'شروع: ' + owner.startDate,--}}
{{--                                        'پایان: ' + owner.endDate,--}}
{{--                                        'مدت زمان: ' + owner.hours + ' ساعت',--}}
{{--                                    ];--}}
{{--                                }--}}
{{--                            }--}}
{{--                        }--}}
{{--                    }--}}
{{--                });--}}
{{--            });--}}

{{--        </script>--}}

{{--    @endpush--}}
</div>
