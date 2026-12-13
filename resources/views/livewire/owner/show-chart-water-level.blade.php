<div>


    <div class="w-full max-w-4xl mx-auto p-4 sm:p-5 mb-3 bg-white rounded-2xl shadow-lg border border-gray-100">




        <div class="flex items-center justify-center gap-2 mb-5">

            <div class="flex items-center justify-center w-9 h-9 rounded-xl bg-blue-50 text-blue-600">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-5 h-5"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <path d="M3 12h3l3-9 4 18 3-9h5"/>

                </svg>

            </div>

            <h2 class="text-base sm:text-lg font-bold text-gray-800">
                نمودار سطح آب
            </h2>

        </div>
        <div class="relative">
            <!-- input مخفی برای تقویم -->
            <input type="text" id="datePicker" style=" position:absolute; opacity:0; width:1px; height:1px; pointer-events:none; " >
            <!-- دکمه انتخاب تاریخ -->
            <button type="button" id="datePickerBtn" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition shadow flex items-center justify-center gap-2" >
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"> <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect> <line x1="16" y1="2" x2="16" y2="6"></line> <line x1="8" y1="2" x2="8" y2="6"></line> <line x1="3" y1="10" x2="21" y2="10"></line> </svg>
                <span id="btnText"> @if($selectedDate) {{ verta($selectedDate)->format('Y/m/d') }}
                    @else انتخاب تاریخ
                    @endif
                </span>
            </button>
        </div>

        <div class="relative mt-4 rounded-2xl bg-gradient-to-b from-blue-50/70 to-white p-3 sm:p-5 border border-blue-100 shadow-sm"
             style="height:350px;">

            <canvas id="waterLevelChart"></canvas>

        </div>



    </div>



    <style>
        .datepicker-plot-area {
            z-index: 99999 !important;
        }
    </style>

    @push('scripts')


        <link rel="stylesheet"
              href="https://cdn.jsdelivr.net/npm/persian-datepicker@latest/dist/css/persian-datepicker.min.css">


        <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>


        <script src="https://cdn.jsdelivr.net/npm/persian-date@latest/dist/persian-date.min.js"></script>


        <script src="https://cdn.jsdelivr.net/npm/persian-datepicker@latest/dist/js/persian-datepicker.min.js"></script>


        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>



        <script>


            let waterChart;



            $("#datePicker").persianDatepicker({

                format:'YYYY/MM/DD',

                autoClose:true,

                initialValue:false,


                onSelect:function(unix){


                    let date = new persianDate(unix)
                        .toLocale('en')
                        .toCalendar('gregorian')
                        .format('YYYY-MM-DD');

                    // تغییر متن دکمه
                    $("#btnText").text(
                        new persianDate(unix).format('YYYY/MM/DD')
                    );


                    // ارسال به Livewire
                @this.set('selectedDate',date);


                }

            });



            // باز شدن تقویم با کلیک روی دکمه

            $("#datePickerBtn").click(function () {

                $("#datePicker").focus();

                setTimeout(function () {

                    const picker = $(".datepicker-plot-area");
                    const btn = $("#datePickerBtn");

                    if (picker.length && btn.length) {

                        const rect = btn[0].getBoundingClientRect();

                        picker.css({
                            position: "fixed",
                            top: rect.top + "px",
                            left: (rect.left - picker.outerWidth() - 10) + "px",
                            right: "auto",
                            margin: "0"
                        });

                    }

                }, 0);

            });




            // ساخت نمودار

            function createChart(data) {

                const canvas = document.getElementById('waterLevelChart');

                if (!canvas) {
                    return;
                }

                const ctx = canvas.getContext('2d');

                // حذف نمودار قبلی
                if (waterChart) {
                    waterChart.destroy();
                }

                // اگر داده وجود نداشت
                if (!data || data.length === 0) {
                    return;
                }

                // ایجاد گرادیان زیر خط نمودار
                const gradient = ctx.createLinearGradient(0, 0, 0, 350);

                gradient.addColorStop(
                    0,
                    'rgba(33, 150, 243, 0.30)'
                );

                gradient.addColorStop(
                    0.6,
                    'rgba(33, 150, 243, 0.08)'
                );

                gradient.addColorStop(
                    1,
                    'rgba(33, 150, 243, 0)'
                );


                waterChart = new Chart(ctx, {

                    type: 'line',

                    data: {

                        labels: data.map(item => item.time),

                        datasets: [{

                            label: 'سطح آب',

                            data: data.map(item => item.level),

                            borderColor: '#1976D2',

                            backgroundColor: gradient,

                            fill: true,

                            tension: 0.45,

                            borderWidth: 3,

                            pointRadius: 3,

                            pointHoverRadius: 7,

                            pointBackgroundColor: '#ffffff',

                            pointBorderColor: '#1976D2',

                            pointBorderWidth: 2,

                            pointHoverBackgroundColor: '#1976D2',

                            pointHoverBorderColor: '#ffffff',

                            pointHoverBorderWidth: 3

                        }]

                    },


                    options: {

                        responsive: true,

                        maintainAspectRatio: false,


                        interaction: {

                            mode: 'index',

                            intersect: false

                        },


                        animation: {

                            duration: 900,

                            easing: 'easeOutQuart'

                        },


                        plugins: {

                            legend: {

                                display: true,

                                position: 'top',

                                align: 'center',

                                labels: {

                                    usePointStyle: true,

                                    pointStyle: 'circle',

                                    padding: 20,

                                    font: {

                                        family: 'Tahoma',

                                        size: 13,

                                        weight: 'bold'

                                    },

                                    color: '#374151'

                                }

                            },


                            tooltip: {

                                rtl: true,

                                textDirection: 'rtl',

                                backgroundColor: 'rgba(17, 24, 39, 0.92)',

                                titleColor: '#ffffff',

                                bodyColor: '#ffffff',

                                borderColor: 'rgba(255,255,255,0.15)',

                                borderWidth: 1,

                                padding: 12,

                                cornerRadius: 10,

                                displayColors: false,


                                titleFont: {

                                    family: 'Tahoma',

                                    size: 12,

                                    weight: 'bold'

                                },


                                bodyFont: {

                                    family: 'Tahoma',

                                    size: 13,

                                    weight: 'bold'

                                },


                                callbacks: {

                                    title: function (items) {

                                        return 'زمان: ' + items[0].label;

                                    },

                                    label: function (context) {

                                        return 'سطح آب: ' +
                                            context.parsed.y +
                                            '٪';

                                    }

                                }

                            }

                        },


                        scales: {

                            x: {

                                grid: {
                                    display: false
                                },

                                border: {
                                    display: false
                                },

                                ticks: {

                                    color: '#6B7280',

                                    font: {
                                        family: 'Tahoma',
                                        size: 9
                                    },

                                    maxRotation: 0,

                                    minRotation: 0,

                                    autoSkip: false,

                                    padding: 3

                                }

                            },

                            y: {

                                beginAtZero: true,

                                max: 100,

                                border: {

                                    display: false

                                },

                                grid: {

                                    color: 'rgba(107, 114, 128, 0.10)',

                                    drawTicks: false

                                },

                                ticks: {

                                    stepSize: 10,

                                    padding: 10,

                                    color: '#6B7280',

                                    font: {

                                        family: 'Tahoma',

                                        size: 11,

                                        weight: 'bold'

                                    },

                                    callback: function (value) {

                                        return value + '٪';

                                    }

                                }

                            }

                        }

                    }

                });

            }


            // بار اول

            document.addEventListener('DOMContentLoaded',function(){


                let data = @json($chartData);


                createChart(data);


            });





            // تغییر نمودار بعد از انتخاب تاریخ

            window.addEventListener('chartUpdated', function(event){

                createChart(event.detail.data);

            });



        </script>


    @endpush


</div>